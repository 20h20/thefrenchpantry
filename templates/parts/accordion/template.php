<?php
	/*
	 * Liste accordéon partagée (bloc Accordéon, bloc FAQ).
	 * $args['items']	: tableau de array('question' => ..., 'answer' => ...)
	 * $args['animate']	: animation slide-up à l'apparition (true par défaut)
	 */
	$items	= ! empty($args['items']) ? $args['items'] : array();
	$animate	= isset($args['animate']) ? (bool) $args['animate'] : true;
?>
<?php if($items): ?>
	<div class="accordion-list">
		<?php foreach ( $items as $item ) : ?>
			<div class="list-el<?php echo $animate ? ' slide-up' : ''; ?>" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question" data-faq-item>
				<span class="el-title" role="button" tabindex="0" aria-expanded="false" itemprop="name">
					<i class="icon icon--more" aria-hidden="true"></i>
					<span class="title-inner" data-faq-question>
						<?php echo wp_kses_post($item['question']); ?>
					</span>
				</span>
				<div class="el-content cbo-cms" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
					<div itemprop="text" data-faq-answer>
						<?php echo wp_kses_post($item['answer']); ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
