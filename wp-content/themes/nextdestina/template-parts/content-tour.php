<?php

/**
 * Template part for displaying packages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */

$duration = get_field('duration');
$price = get_field('price');

$post_id = get_the_ID();

$location = get_post_meta($post_id, '_package_location', true);
$discount = get_post_meta($post_id, '_package_discount', true);

$is_fav = false;
if ( class_exists( 'Nextdestina_Favorites' ) ) {
    $favorites = Nextdestina_Favorites::get_user_favorites();
    $is_fav = in_array( $post_id, $favorites );
}

// Allow filtering currency symbol (defaults to USD)
$currency_symbol = apply_filters( 'nextdestina_currency_symbol', '$' );
?>

    <div class="package-item">
        <div class="package-right-image">
            <?php the_post_thumbnail(); ?>
            <div class="icon">
                <a href="#" class="favorite-toggle" data-post-id="<?php echo esc_attr( $post_id ); ?>">
                    <i class="fa<?php echo esc_attr( $is_fav ? '-solid' : '-light' ); ?> fa-heart"></i>
                </a>
            </div>
        </div>
        <div class="destination-single-content">
            <?php if ( $location ) : ?>
                <h6 class="location"><?php echo esc_html( $location ); ?></h6>
            <?php endif; ?>

            <?php
            $query_string = http_build_query([
                'travel_date' => $_GET['travel_date'] ?? '',
                'adults'      => $_GET['adults'] ?? '',
                'children'    => $_GET['children'] ?? '',
                'infants'     => $_GET['infants'] ?? '',
            ]);

            $tour_url = get_permalink( get_the_ID() ) . '?' . $query_string;
            ?>
            
            <h4 class="title">
                <a href="<?php echo esc_url($tour_url); ?>"><?php the_title(); ?></a>
            </h4>
            <p><?php echo esc_html( wp_trim_words( get_the_content(), 20, '' ) ); ?></p>
            <div class="destination-single-review">
                <div class="destination-single-review-inner">
                    <?php
                        if ( class_exists( 'Traveler_Dashboard' ) ) {
                            $instance = Traveler_Dashboard::get_instance();
                            $instance->global_functions->render_rating_summary();
                        }
                    ?>

                    <?php if ( $price ) : ?>
                        <div class="destination-single-price">
                            <p>
                                <?php esc_html_e('Starting From', 'nextdestina'); ?>
                                <span><?php echo esc_html( $currency_symbol . $price ); ?></span>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="duration-discount">
                    <?php if ( $duration ) : ?>
                        <div class="destination-single-date">
                            <p><i class="fa-light fa-clock"></i> <?php echo esc_html($duration); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ( $discount ) : ?>
                        <div class="destination-single-discount">
                            <?php echo esc_html($discount); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>




        
    
