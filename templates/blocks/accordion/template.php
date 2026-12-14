<?php

defined( 'ABSPATH' ) || exit;
$title	= get_field('accordion_title');
$content	= get_field('accordion_content');
$source	= get_field('accordion_source');
$category	= get_field('accordion_category');
$selection	= get_field('accordion_faqs');
global $flexible_count;
$flexible_count++;

$items	= array();

if( ! $source && have_rows('accordion_list') ):
	while ( have_rows('accordion_list') ) : the_row();
		$items[] = array(
			'question'	=> get_sub_field('title'),
			'answer'	=> get_sub_field('content'),
		);
	endwhile;
else:
	$args = array(
		'post_type'			=> 'faq',
		'post_status'		=> 'publish',
		'posts_per_page'	=> 5,
		'orderby'			=> 'date',
		'order'				=> 'DESC',
		'no_found_rows'		=> true,
	);

	if( 'category' === $source && $category ):
		$args['tax_query'] = array(
			array(
				'taxonomy'	=> 'faq_category',
				'field'		=> 'term_id',
				'terms'		=> (int) $category,
			),
		);
	elseif( 'manual' === $source ):
		$args['post__in']		= $selection ? array_map('intval', (array) $selection) : array(0);
		$args['orderby']		= 'post__in';
		$args['posts_per_page']	= -1;
	endif;

	$faqs = get_posts($args);
	foreach ( $faqs as $faq ) :
		$items[] = array(
			'question'	=> get_the_title($faq),
			'answer'	=> wpautop($faq->post_content),
		);
	endforeach;
endif;

?>

<section id="section-<?php echo (int) $flexible_count; ?>" class="cbo-accordion">
	<div class="accordion-inner cbo-container container--medium">

		<div class="accordion-content">
			<?php if($title): ?>
				<div class="content-title cbo-title-2 slide-up" itemprop="headline">
					<?php echo wp_kses_post($title); ?>
				</div>
			<?php endif; ?>

			<?php if($content): ?>
				<div class="content-text cbo-cms slide-up" itemprop="description">
					<?php echo wp_kses_post($content); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php get_template_part('templates/parts/accordion/template', null, array('items' => $items)); ?>
	</div>
</section>