<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package nextdestina
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function nextdestina_body_classes( $classes ) {
    // Adds a class of hfeed to non-singular pages.
    if ( !is_singular() ) {
        $classes[] = 'hfeed';
    }
    // Adds a class of no-sidebar when there is no sidebar present.
    if ( !is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'no-sidebar';
    }

    if ( !empty($get_user) ) {
        $classes[] = 'profile-breadcrumb';
    }

    return $classes;
}
add_filter( 'body_class', 'nextdestina_body_classes' );

/**
 * Get tags.
 */

function nextdestina_get_tag() {
    $html = '';
    if ( has_tag() ) {
        
        $html .= '<h6>' . esc_html__( 'Tags: ', 'nextdestina' ) . '</h6>';
        $html .= get_the_tag_list( '<div class="tag">', ' ', '</div>' );
    }
    return $html;
                                
}

/**
 * Get categories.
 */
function nextdestina_get_category() {

    $categories = get_the_category( get_the_ID() );
    $x = 0;
    foreach ( $categories as $category ) {

        if ( $x == 2 ) {
            break;
        }
        $x++;
        print '<a class="news-tag" href="' . get_category_link( $category->term_id ) . '">' . $category->cat_name . '</a>';

    }
}

/** img alt-text **/
function nextdestina_img_alt_text( $img_er_id = null ) {
    $image_id = $img_er_id;
    $image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', false );
    $image_title = get_the_title( $image_id );

    if ( !empty( $image_id ) ) {
        if ( $image_alt ) {
            $alt_text = get_post_meta( $image_id, '_wp_attachment_image_alt', false );
        } else {
            $alt_text = get_the_title( $image_id );
        }
    } else {
        $alt_text = esc_html__( 'Image Alt Text', 'nextdestina' );
    }

    return $alt_text;
}

// nextdestina_ofer_sidebar_func
function nextdestina_offer_sidebar_func() {
    if ( is_active_sidebar( 'offer-sidebar' ) ) {

        dynamic_sidebar( 'offer-sidebar' );
    }
}
add_action( 'nextdestina_offer_sidebar', 'nextdestina_offer_sidebar_func', 20 );

// nextdestina_service_sidebar
function nextdestina_service_sidebar_func() {
    if ( is_active_sidebar( 'services-sidebar' ) ) {

        dynamic_sidebar( 'services-sidebar' );
    }
}
add_action( 'nextdestina_service_sidebar', 'nextdestina_service_sidebar_func', 20 );

// nextdestina_portfolio_sidebar
function nextdestina_portfolio_sidebar_func() {
    if ( is_active_sidebar( 'portfolio-sidebar' ) ) {

        dynamic_sidebar( 'portfolio-sidebar' );
    }
}
add_action( 'nextdestina_portfolio_sidebar', 'nextdestina_portfolio_sidebar_func', 20 );

// nextdestina_faq_sidebar
function nextdestina_faq_sidebar_func() {
    if ( is_active_sidebar( 'faq-sidebar' ) ) {

        dynamic_sidebar( 'faq-sidebar' );
    }
}
add_action( 'nextdestina_faq_sidebar', 'nextdestina_faq_sidebar_func', 20 );