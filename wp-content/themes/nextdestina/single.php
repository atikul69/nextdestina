<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package nextdestina
 */

get_header();

$blog_column = is_active_sidebar( 'blog-sidebar' ) ? 8 : 12;
?>
    <!-- blog details -->
    <section class="blog-details nextdestina-section-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-<?php echo esc_attr($blog_column);?>">
                    <div class="blog-details-left-container">
                        <?php
                        while ( have_posts() ): the_post();
                            get_template_part( 'template-parts/content', get_post_format() );
                            get_template_part( 'template-parts/biography' );
                            if ( comments_open() || get_comments_number() ):
                                comments_template();
                            endif;
                        endwhile; // End of the loop.
                        ?>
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
    <!-- blog details -->
<?php
get_footer();
