<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */

$categories = get_the_terms($post->ID, 'category');

if (is_single()) : ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-format-search' );?>>
        <div class="blog-details-top-image">
            <?php if (has_post_thumbnail()) : ?>
                <div class="image">
                    <?php the_post_thumbnail('full'); ?>
                </div>
            <?php endif; ?>
            <div class="blog-details-image-info">
                <?php get_template_part('template-parts/blog/blog-meta'); ?>
            </div>
        </div>
        <div class="service-details-content">
            <h3><?php the_title(); ?></h3>
            <?php the_content(); ?>
        </div>
        <div class="blog-details-left-tag">
            <?php print nextdestina_get_tag(); ?>
        </div>
    </article>
<?php else : ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-format-search' );?>>
        <div class="blog-single">
            <div class="blog-single-content">
                <div class="blog-single-info">
                    <?php if(!empty($categories)): ?>
                        <p><?php echo esc_html($categories[0]->name);?></p>
                    <?php endif;?>
                    <h6><?php the_time(get_option('date_format')); ?></h6>
                </div>
                <div class="blog-single-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </div>
            </div>
            <?php if (has_post_thumbnail()) : ?>
                <div class="blog-single-image">
                    <a href="<?php the_permalink() ?>">
                        <?php the_post_thumbnail('full', ['class' => 'img-responsive']); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </article>
<?php endif; ?>