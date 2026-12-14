<?php

defined( 'ABSPATH' ) || exit;
$title		= get_field('order_title');
$intro		= get_field('order_intro');
$note		= get_field('order_note');
$success	= get_field('order_success');
$config		= cbo_order_config();
$json		= wp_json_encode($config);
$uid		= wp_unique_id('order-');
$state		= isset($_GET['order']) ? sanitize_key(wp_unslash($_GET['order'])) : '';
$steps		= $config['courses'] ? array('Your meals', 'Your menu', 'Your details', 'Review') : array('Your meals', 'Your details', 'Review');
$panel		= 1;

?>

<?php if( ! $config['formulas'] ): ?>
	<?php if( is_admin() ): ?>
		<p class="cbo-order-empty">Ajoutez au moins une formule avec son prix pour afficher le formulaire de commande.</p>
	<?php endif; ?>
<?php else: ?>

<section class="cbo-order" id="order" data-order>
	<div class="order-inner cbo-container container--medium">

		<div class="order-head slide-up">
			<?php if($title): ?>
				<h2 class="head-title cbo-title-2"><?php echo esc_html($title); ?></h2>
			<?php endif; ?>
			<?php if($intro): ?>
				<p class="head-intro cbo-chapo"><?php echo esc_html($intro); ?></p>
			<?php endif; ?>
		</div>

		<?php if( $state === 'sent' ): ?>
			<div class="order-done" role="status">
				<p class="done-title cbo-title-3">Thank you, your order is in!</p>
				<p class="done-text"><?php echo esc_html($success ?: 'We will confirm it by email shortly.'); ?></p>
			</div>
		<?php else: ?>

		<form class="order-form cbo-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" data-ajax="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" novalidate>
			<input type="hidden" name="action" value="cbo_order">
			<input type="hidden" name="order_config" value="<?php echo esc_attr($json); ?>" data-order-config>
			<input type="hidden" name="order_sig" value="<?php echo esc_attr(cbo_order_sign($json)); ?>">
			<?php wp_nonce_field('cbo_order', 'order_nonce', false); ?>
			<div class="form-trap" aria-hidden="true">
				<label for="<?php echo esc_attr($uid); ?>-website">Website</label>
				<input id="<?php echo esc_attr($uid); ?>-website" type="text" name="order_website" tabindex="-1" autocomplete="off">
			</div>

			<div class="order-steps">
				<ol class="order-progress" aria-label="Order steps" data-order-progress hidden>
					<?php foreach ( $steps as $i => $step ) : ?>
						<li class="progress-el" data-order-goto="<?php echo (int) $i + 1; ?>">
							<button class="el-button" type="button"><span class="el-num"><?php echo (int) $i + 1; ?></span><?php echo esc_html($step); ?></button>
						</li>
					<?php endforeach; ?>
				</ol>

				<div class="order-panel" data-order-panel="<?php echo $panel++; ?>">
					<fieldset class="order-step slide-up">
						<legend class="step-legend" tabindex="-1">How many people?</legend>
						<div class="step-choices choices--people">
							<?php for ( $n = 1; $n <= $config['people']; $n++ ) : ?>
								<label class="choice choice--small choice--number">
									<input class="choice-input" type="radio" name="order_people" value="<?php echo (int) $n; ?>" <?php checked($n, 1); ?>>
									<span class="choice-body">
										<span class="choice-name"><?php echo (int) $n; ?></span>
									</span>
								</label>
							<?php endfor; ?>
						</div>
					</fieldset>

					<fieldset class="order-step slide-up">
						<legend class="step-legend">Choose a formula for each person</legend>
						<?php for ( $p = 0; $p < $config['people']; $p++ ) : ?>
							<div class="formula-person" data-order-person="<?php echo (int) $p; ?>">
								<p class="person-name" id="<?php echo esc_attr($uid . '-person-' . $p); ?>">Person <?php echo (int) $p + 1; ?></p>
								<div class="step-choices choices--formulas" role="radiogroup" aria-labelledby="<?php echo esc_attr($uid . '-person-' . $p); ?>">
									<?php foreach ( $config['formulas'] as $f => $formula ) : ?>
										<label class="choice choice--small">
											<input class="choice-input" type="radio" name="order_formula[<?php echo (int) $p; ?>]" value="<?php echo (int) $f; ?>" <?php checked($f, 0); ?>>
											<span class="choice-body">
												<span class="choice-name"><?php echo esc_html($formula['name']); ?></span>
												<span class="choice-price"><?php echo esc_html(cbo_order_price($formula['price'])); ?></span>
											</span>
										</label>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endfor; ?>
					</fieldset>
				</div>

				<?php if( $config['courses'] ): ?>
					<!-- Étape : choix des plats, construit en JS selon la formule de chaque personne -->
					<div class="order-panel" data-order-panel="<?php echo $panel++; ?>" data-order-menu-panel>
						<fieldset class="order-step">
							<legend class="step-legend" tabindex="-1">Choose your dishes</legend>
							<p class="step-hint" data-order-menu-hint></p>

							<div class="menu-people" role="group" aria-label="Choose a person" data-order-people></div>
							<div class="menu-body" data-order-menu></div>

							<noscript>
								<p class="step-hint">Tell us your choice of dishes in the notes of the next step.</p>
							</noscript>
						</fieldset>
					</div>
				<?php endif; ?>

				<!-- Étape : coordonnées -->
				<div class="order-panel" data-order-panel="<?php echo $panel++; ?>">
					<fieldset class="order-step slide-up">
						<legend class="step-legend" tabindex="-1">Your details</legend>
						<div class="step-fields">
							<div class="form-field">
								<label for="<?php echo esc_attr($uid); ?>-name">Full name</label>
								<input id="<?php echo esc_attr($uid); ?>-name" type="text" name="order_name" autocomplete="name" required>
							</div>
							<div class="form-field">
								<label for="<?php echo esc_attr($uid); ?>-phone">Phone</label>
								<input id="<?php echo esc_attr($uid); ?>-phone" type="tel" name="order_phone" autocomplete="tel" required>
							</div>
							<div class="form-field field--full">
								<label for="<?php echo esc_attr($uid); ?>-email">Email</label>
								<input id="<?php echo esc_attr($uid); ?>-email" type="email" name="order_email" autocomplete="email" required>
							</div>
							<div class="form-field field--full">
								<label for="<?php echo esc_attr($uid); ?>-notes">Allergies or notes <span class="label-optional">(optional)</span></label>
								<textarea id="<?php echo esc_attr($uid); ?>-notes" name="order_notes" rows="3" placeholder="e.g. one of us is gluten-free"></textarea>
							</div>
						</div>
					</fieldset>
				</div>

				<!-- Étape : récapitulatif avant envoi, construit en JS (sans JS, l'étape reste masquée) -->
				<div class="order-panel" data-order-panel="<?php echo $panel++; ?>" data-order-review-panel hidden>
					<div class="order-step">
						<h3 class="step-legend" tabindex="-1">Review your order</h3>
						<div class="order-review" data-order-review></div>
					</div>
				</div>

				<div class="order-actions">
					<button class="order-back" type="button" data-order-back hidden>
						<i class="back-icon icon icon--arrow-next" aria-hidden="true"></i>Back
					</button>
					<button class="order-next cbo-button" type="submit" data-order-submit>Send my order</button>

					<p class="order-status<?php echo $state === 'error' ? ' status--error' : ''; ?>" role="status" data-order-status><?php echo $state === 'error' ? 'Your order could not be sent. Please check the form and try again.' : ''; ?></p>
				</div>
			</div>

			<aside class="order-ticket slide-up" aria-labelledby="<?php echo esc_attr($uid); ?>-ticket">
				<div class="ticket-inner">
					<p class="ticket-title cbo-title-3" id="<?php echo esc_attr($uid); ?>-ticket">Your order</p>

					<ul class="ticket-lines" data-order-lines>
						<li class="lines-el"><span class="el-label">Choose your formulas</span><span class="el-value">—</span></li>
					</ul>

					<div class="ticket-total">
						<span class="total-label">Total</span>
						<output class="total-value cbo-title-2" data-order-total aria-live="polite">—</output>
					</div>

					<?php if($note): ?>
						<p class="ticket-note"><?php echo esc_html($note); ?></p>
					<?php endif; ?>
				</div>
			</aside>
		</form>

		<div class="order-done" data-order-done hidden tabindex="-1">
			<p class="done-title cbo-title-3">Thank you, your order is in!</p>
			<p class="done-text"><?php echo esc_html($success ?: 'We will confirm it by email shortly.'); ?></p>
		</div>

		<?php endif; ?>
	</div>
</section>

<?php endif; ?>