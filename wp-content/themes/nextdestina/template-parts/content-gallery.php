<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */

$gallery_image_ids = get_post_meta( get_the_ID(), '_nextdestina_gallery_images', true );

// Normalize data: if saved as CSV string, convert to array
if ( is_string( $gallery_image_ids ) ) {
    $gallery_image_ids = explode( ',', $gallery_image_ids );
}

// Remove empty or invalid entries and cast to ints
$gallery_image_ids = array_filter( array_map( 'intval', (array) $gallery_image_ids ) );

// Build array of image info for template use
$gallery_images = [];

if ( ! empty( $gallery_image_ids ) ) {
    foreach ( $gallery_image_ids as $image_id ) {
        $gallery_images[] = [
            'id'             => $image_id,
            'full_image_url' => wp_get_attachment_url( $image_id ),
            'title'          => get_the_title( $image_id ),
            'url'            => wp_get_attachment_url( $image_id ),
            'alt'            => get_post_meta( $image_id, '_wp_attachment_image_alt', true ),
        ];
    }
}

if (is_single()) : ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-format-gallery' );?>>
        <div class="blog-details-top-image">
            <?php if( !empty($gallery_images) ): ?>
                <div class="blog-single-image image">
                    <div class="single-item-carousel swiper-container testimonial-slider">
                        <div class="swiper-wrapper">
                        <?php
                                foreach($gallery_images as $image):
                                    $id = $image['id'];
                                    $title = $image['title'];
                                    $full_image_url= $image['full_image_url'];
                                    $url= $image['url'];
                                    $alt = $image['alt'];
                                    ?>
                                        <div class="swiper-slide">
                                            <a href="<?php echo esc_url($full_image_url); ?>"><img src="<?php echo esc_url($full_image_url); ?>" alt="<?php echo esc_attr($alt ? $alt : $title); ?>"></a>
                                        </div>
                            <?php
                                endforeach; 
                            ?>
                        </div>
                    </div>
                    <div class="swiper-button-next custom-next swiper-navigetions">
                        <i class="fa-regular fa-arrow-right"></i>
                    </div>
                    <div class="swiper-button-prev custom-prev swiper-navigetions">
                        <i class="fa-regular fa-arrow-left"></i>
                    </div>
                </div>
            <?php endif; ?>
            <div class="blog-details-image-info">
                <?php get_template_part('template-parts/blog/blog-meta'); ?>
            </div>
            <hr>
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
    <article id="post-<?php the_ID(); ?>" <?php post_class('post-format-gallery'); ?>>
        <div class="blog-single">
            <div class="blog-single-image blog-single-image-two">
                <div class="single-item-carousel swiper-container testimonial-slider">
                    <div class="swiper-wrapper">
                        <?php
                        if( !empty($gallery_images) ):
                            foreach($gallery_images as $image):
                                $id = $image['id'];
                                $title = $image['title'];
                                $full_image_url= $image['full_image_url'];
                                $url= $image['url'];
                                $alt = $image['alt'];
                                ?>
                                <div class="swiper-slide">
                                    <a href="<?php echo esc_url($full_image_url); ?>"><img src="<?php echo esc_url($full_image_url); ?>" alt="<?php echo esc_attr($alt ? $alt : $title); ?>"></a>
                                </div>
                            <?php
                            endforeach; 
                        endif;
                        ?>
                    </div>
                </div>
                <div class="swiper-button-next custom-next swiper-navigetions">
                    <i class="fa-regular fa-arrow-right"></i>
                </div>
                <div class="swiper-button-prev custom-prev swiper-navigetions">
                    <i class="fa-regular fa-arrow-left"></i>
                </div>
            </div>
            <div class="blog-single-content blog-single-content-two">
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
<?php
endif;
