<?php

defined( 'ABSPATH' ) || exit;
$title	= get_field('recipe_title');
$subtitle	= get_field('recipe_subtitle');
$badge_id	= wp_unique_id('recipe-badge-');

?>

<section class="cbo-recipe" itemscope itemtype="https://schema.org/Menu">
	<div class="recipe-inner cbo-container container--medium">
		<div class="recipe-sheet slide-up">

			<div class="recipe-badge" aria-hidden="true">
				<svg class="badge-text" viewBox="0 0 120 120" width="120" height="120" focusable="false">
					<defs>
						<path id="<?php echo esc_attr($badge_id); ?>" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"></path>
					</defs>
					<circle class="badge-ring" cx="60" cy="60" r="58"></circle>
					<circle class="badge-ring" cx="60" cy="60" r="39"></circle>
					<text> 
						<textPath href="#<?php echo esc_attr($badge_id); ?>">WEEKLY MENU · WEEKLY MENU · WEEKLY MENU · </textPath>
					</text>
				</svg>
				<span class="badge-center"></span>
			</div>

			<div class="recipe-head">
				<?php if($title): ?>
					<h2 class="recipe-title cbo-title-1" itemprop="name">
						<?php echo esc_html($title); ?>
					</h2>
				<?php endif; ?>

				<div class="recipe-picture">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/library/img/cabbage.svg' ); ?>" alt="" width="292" height="294" loading="lazy" decoding="async">
				</div>

				<?php if($subtitle): ?>
					<p class="recipe-subtitle">
						<?php echo esc_html($subtitle); ?>
					</p>
				<?php endif; ?>
			</div>

			<div class="recipe-list">
				<?php
					if( have_rows('recipe_courses') ):
					while ( have_rows('recipe_courses') ) : the_row();
					$el_title	= get_sub_field('course');
					$el_price	= get_sub_field('price');
				?>
					<div class="list-el" itemprop="hasMenuSection" itemscope itemtype="https://schema.org/MenuSection">
						<?php if($el_title): ?>
							<h3 class="el-title cbo-title-3" itemprop="name">
								<?php echo esc_html($el_title); ?>
							</h3>
						<?php endif; ?>

						<?php if($el_price): ?>
							<p class="el-price">
								<?php echo esc_html($el_price); ?>
							</p>
						<?php endif; ?>

						<?php if( have_rows('dishes') ): ?>
							<ul class="el-dishes">
								<?php
									while ( have_rows('dishes') ) : the_row();
									$dish_name	= get_sub_field('name');
									$dish_desc	= get_sub_field('description');
								?>
									<li class="dish" itemprop="hasMenuItem" itemscope itemtype="https://schema.org/MenuItem">
										<?php if($dish_name): ?>
											<span class="dish-name" itemprop="name"><?php echo esc_html($dish_name); ?></span>
										<?php endif; ?>

										<?php if($dish_desc): ?>
											<span class="dish-desc" itemprop="description"><?php echo esc_html($dish_desc); ?></span>
										<?php endif; ?>
									</li>
								<?php endwhile; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php
					endwhile;
					endif;
				?>
			</div>
		</div>
	</div>
</section>
