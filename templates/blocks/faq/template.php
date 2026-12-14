<?php

defined( 'ABSPATH' ) || exit;
$title	= get_field('faq_title');
$intro	= get_field('faq_intro');
$contact_text	= get_field('faq_contact_text');
$contact	= get_field('faq_contact');
$uid	= wp_unique_id('faq-');

$terms	= get_terms(array(
	'taxonomy'		=> 'faq_category',
	'hide_empty'	=> true,
	'orderby'		=> 'name',
));
$terms	= is_wp_error($terms) ? array() : $terms;

$groups	= array();
foreach ( $terms as $term ) :
	$groups[$term->term_id] = array(
		'slug'	=> $term->slug,
		'name'	=> $term->name,
		'items'	=> array(),
	);
endforeach;
$groups['other'] = array(
	'slug'	=> 'other',
	'name'	=> 'Other questions',
	'items'	=> array(),
);

$faqs	= get_posts(array(
	'post_type'			=> 'faq',
	'post_status'		=> 'publish',
	'posts_per_page'	=> -1,
	'orderby'			=> 'date',
	'order'				=> 'DESC',
	'no_found_rows'		=> true,
));

foreach ( $faqs as $faq ) :
	$faq_terms	= get_the_terms($faq, 'faq_category');
	$key		= ( $faq_terms && ! is_wp_error($faq_terms) && isset($groups[$faq_terms[0]->term_id]) ) ? $faq_terms[0]->term_id : 'other';
	$groups[$key]['items'][] = $faq;
endforeach;

$groups	= array_filter($groups, function($group) {
	return ! empty($group['items']);
});

?>

<section class="cbo-faq" itemscope itemtype="https://schema.org/FAQPage" data-faq>
	<div class="faq-inner cbo-container container--small">

		<div class="faq-head">
			<?php if($title): ?>
				<h2 class="faq-title cbo-title-2 slide-up">
					<?php echo esc_html($title); ?>
				</h2>
			<?php endif; ?>

			<?php if($intro): ?>
				<p class="faq-intro cbo-chapo slide-up">
					<?php echo esc_html($intro); ?>
				</p>
			<?php endif; ?>
		</div>

		<div class="faq-body<?php echo count($groups) > 1 ? ' body--aside' : ''; ?>">
			<div class="tools-search">
				<i class="search-icon icon icon--search" aria-hidden="true"></i>
				<input class="search-input" id="<?php echo esc_attr($uid); ?>-search" type="search" placeholder="Search a question…" aria-label="Search a question" autocomplete="off" data-faq-search>
			</div>

			<div class="faq-content">
				<?php
					if( count($groups) > 1 ):
					$total	= array_sum(array_map(function($group) { return count($group['items']); }, $groups));
				?>
					<div class="faq-aside">
						<p class="aside-title cbo-title-3" aria-hidden="true">
							Categories
						</p>

						<div class="categories-list" role="group" aria-label="Filter by category">
							<button class="list-el el--active" type="button" aria-pressed="true" data-faq-chip="all">
								<span class="el-name">All</span>
								<span class="el-count"><?php echo (int) $total; ?></span>
							</button>
							<?php foreach ( $groups as $group ) : ?>
								<button class="list-el" type="button" aria-pressed="false" data-faq-chip="<?php echo esc_attr($group['slug']); ?>">
									<span class="el-name"><?php echo esc_html($group['name']); ?></span>
									<span class="el-count"><?php echo (int) count($group['items']); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="faq-results">
					<div class="faq-groups">
						<?php
							foreach ( $groups as $group ) :
							$items	= array();
							foreach ( $group['items'] as $faq ) :
								$items[] = array(
									'question'	=> esc_html(get_the_title($faq)),
									'answer'	=> wpautop($faq->post_content),
								);
							endforeach;
						?>
							<div class="faq-group" data-faq-group="<?php echo esc_attr($group['slug']); ?>">
								<h3 class="group-title cbo-title-3">
									<span><?php echo esc_html($group['name']); ?></span>
								</h3>

								<?php get_template_part('templates/parts/accordion/template', null, array('items' => $items, 'animate' => false)); ?>
							</div>
						<?php endforeach; ?>
					</div>

					<div class="faq-empty" data-faq-empty hidden>
						<p class="empty-title cbo-title-3">No question matches your search</p>
						<p class="empty-text">Try another word, or ask us directly.</p>
					</div>
				</div>
			</div>
		</div>

		<?php if( ! empty($contact['url']) ):
			$is_blank = ! empty($contact['target']) && '_blank' === $contact['target'];
		?>
			<div class="faq-foot slide-up">
				<p class="foot-text">
					<?php echo esc_html($contact_text ?: 'Didn’t find your answer?'); ?>
				</p>
				<a class="cbo-button button--borderblue" href="<?php echo esc_url($contact['url']); ?>"<?php if($is_blank): ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>>
					<?php echo esc_html($contact['title'] ?: 'Contact us'); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
