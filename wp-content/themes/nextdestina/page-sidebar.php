<?php

/**
 * Template Name: Page Sidebar
 * @package nextdestina
 */

get_header();

$blog_column = is_active_sidebar( 'blog-sidebar' ) ? 8 : 12;
?>

<section class="blog-details v1 nextdestina-section-wrapper">
    <div class="container">
        <div class="row">
			<div class="col-lg-7 col-xl-<?php print esc_attr( $blog_column );?>">
				<div class="blog-details-left">
					<?php
						if ( have_posts() ):
							while ( have_posts() ): the_post();
								get_template_part( 'template-parts/content', 'page' );
							endwhile;
						else:
						get_template_part( 'template-parts/content', 'none' );
						endif;
					?>
				</div>
			</div>
			<?php if ( is_active_sidebar( 'blog-sidebar' ) ): ?>
				<div class="col-lg-5 col-xl-4">
					<div class="blog-sidebar__wrapper">
						<?php get_sidebar();?>
					</div>
				</div>
			<?php endif;?>
		</div>
    </div>
</section>

<?php
get_footer();
