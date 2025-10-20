<?php

/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */

get_header();
$blog_column = is_active_sidebar( 'blog-sidebar' ) ? 8 : 12;
?>

<section class="nextdestina-blog blog-page standard-blog">
	<div class="container">
		<div class="row">
			<div class="col-lg-<?php print esc_attr( $blog_column );?>">
				<div class="row">
					<?php
					if (have_posts()) :
						if (is_home() && !is_front_page()) : ?>
							<header>
								<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
							</header>
						<?php endif; ?>
						<?php
						/* Start the Loop */
						while (have_posts()) : the_post(); ?>
							<div class="col-lg-12">
								<?php
								/*
								* Include the Post-Type-specific template for the content.
								* If you want to override this in a child theme, then include a file
								* called content-___.php (where ___ is the Post Type name) and that will be used instead.
								*/
								get_template_part('template-parts/content', get_post_format()); ?>
							</div>
						<?php
						endwhile;
						?>
					<?php
					else :
						get_template_part('template-parts/content', 'none');
					endif;
					?>
				</div>
				<div class="paigination">     
					<?php nextdestina_pagination('<i class="fa-light fa-angles-left"></i>', '<i class="fa-light fa-angles-right"></i>', '', ['class' => 'red']); ?>
				</div>
			</div>
			<?php if ( is_active_sidebar( 'blog-sidebar' ) ): ?>
				<div class="col-lg-4">
					<div class="blog-details-right-container">
						<div class="sidebar">
							<?php get_sidebar();?>	
						</div>
					</div>
				</div>
			<?php endif;?>
		</div>
	</div>
</section>
<?php
get_footer();
