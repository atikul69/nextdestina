<?php

/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package nextdestina
 */

get_header();
$blog_column = is_active_sidebar( 'blog-sidebar' ) ? 8 : 12;
?>
<section class="nextdestina-blog blog-page">
	<div class="container">
		<div class="row">
			<div class="col-lg-<?php print esc_attr( $blog_column );?>">
				<div class="row">
					<?php
					if (have_posts()) : ?>
						<?php
						while (have_posts()) : the_post(); ?>
							<div class="col-lg-6">
								<?php
								get_template_part('template-parts/content', 'search');
								?>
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
