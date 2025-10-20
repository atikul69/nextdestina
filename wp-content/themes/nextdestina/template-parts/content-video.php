<?php

/**
 * Template part for displaying video posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */

// Get video URL from custom metabox meta
$nextdestina_video_url = get_post_meta( get_the_ID(), '_nextdestina_video_url', true );

if ( is_single() ) : ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-format-video' ); ?>>
        <div class="blog-details-top-image">
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="image">
                    <?php the_post_thumbnail( 'full' ); ?>
                    <?php if ( ! empty( $nextdestina_video_url ) ) : ?>
                        <div class="video-formet-btn">
                            <a class="play_btn hv-popup-link" href="<?php echo esc_url( $nextdestina_video_url ); ?>">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="blog-details-image-info">
                <?php get_template_part( 'template-parts/blog/blog-meta' ); ?>
            </div>
            <hr>
        </div>
        <div class="service-details-content">
            <h3><?php the_title(); ?></h3>
            <?php the_content(); ?>
        </div>
        <div class="blog-details-left-tag">
            <?php echo wp_kses_post( nextdestina_get_tag() ); ?>
        </div>
    </article>
<?php else : ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-format-video' ); ?>>
        <div class="blog-single">
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="blog-single-image">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail( 'full', ['class' => 'img-responsive'] ); ?>
                    </a>
                    <?php if ( ! empty( $nextdestina_video_url ) ) : ?>
                        <div class="video-formet-btn">
                            <a class="play_btn hv-popup-link" href="<?php echo esc_url( $nextdestina_video_url ); ?>">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="blog-single-content">
                <div class="post-meta">
                    <div class="author">
                        <?php
                        $author_id   = get_the_author_meta( 'ID' );
                        $author_name = get_the_author();
                        $author_avatar = get_avatar( $author_id, 30, '', esc_attr( $author_name ) );

                        // Output avatar and author name linked to author archive
                        
                        echo wp_kses_post( $author_avatar );
                        echo '<span class="author-name">' . esc_html( $author_name ) . '</span>';
                        
                        ?>
                    </div>
                    <span class="date"><i class="fa-light fa-calendar-days"></i><?php the_time(get_option('date_format')); ?></span>
                </div>
                <div class="blog-single-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </div>
                <p class="excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 45, '' ) ); ?></p>
                <a class="read-more btn-2" href="<?php the_permalink(); ?>">
                    <?php esc_html_e('Read More', 'nextdestina'); ?>
                </a>
            </div>
        </div>
    </article>
<?php endif; ?>
