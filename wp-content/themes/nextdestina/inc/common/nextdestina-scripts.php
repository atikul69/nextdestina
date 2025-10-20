<?php

/**
 * nextdestina_scripts description
 * @return [type] [description]
 */
function nextdestina_scripts() {

    $fonts_url = nextdestina_fonts_url();

    if ( ! empty( $fonts_url ) ) {
        wp_enqueue_style( 'nextdestina-google-fonts', $fonts_url, array(), null );
    }

    // google fonts
    wp_enqueue_style('googlFonts', 'https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&family=Space+Grotesk:wght@300..700&display=swap', array(), null);

    // all css

    wp_enqueue_style( 'bootstrap', NEXTDESTINA_THEME_CSS_DIR. 'bootstrap.css', array() );
    wp_enqueue_style( 'all-min', NEXTDESTINA_THEME_CSS_DIR. 'all.min.css', array() );
    wp_enqueue_style( 'animate', NEXTDESTINA_THEME_CSS_DIR. 'animate.css', array() );
    wp_enqueue_style( 'search-popup', NEXTDESTINA_THEME_CSS_DIR. 'search-popup.css', array() );
    wp_enqueue_style( 'icomoon', NEXTDESTINA_THEME_CSS_DIR. 'icomoon.css', array() );
    wp_enqueue_style( 'swiper-min', NEXTDESTINA_THEME_CSS_DIR. 'swiper.min.css', array() );
    wp_enqueue_style( 'elpath', NEXTDESTINA_THEME_CSS_DIR. 'elpath.css', array() );
    wp_enqueue_style( 'select2-min', NEXTDESTINA_THEME_CSS_DIR. 'select2.min.css', array() );
    wp_enqueue_style( 'nice-select', NEXTDESTINA_THEME_CSS_DIR. 'nice-select.css', array() );
    wp_enqueue_style( 'odometer-theme-default', NEXTDESTINA_THEME_CSS_DIR. 'odometer-theme-default.css', array() );
    wp_enqueue_style( 'jquery-animatedheadline', NEXTDESTINA_THEME_CSS_DIR. 'jquery.animatedheadline.css', array() );
    wp_enqueue_style( 'magnific-popup', NEXTDESTINA_THEME_CSS_DIR. 'magnific-popup.css', array() );
    wp_enqueue_style( 'nextdestina-core', NEXTDESTINA_THEME_CSS_DIR . 'nextdestina-core.css', [], time() );
    wp_enqueue_style( 'responsive', NEXTDESTINA_THEME_CSS_DIR . 'responsive.css', [], time() );
    wp_enqueue_style( 'nextdestina-unit', NEXTDESTINA_THEME_CSS_DIR . 'nextdestina-unit.css', [], time() );
    wp_enqueue_style( 'nextdestina-custom', NEXTDESTINA_THEME_CSS_DIR . 'nextdestina-custom.css', [] );
    wp_enqueue_style( 'nextdestina-style', get_stylesheet_uri() );

    // all js
    //wp_enqueue_script( 'bootstrap', NEXTDESTINA_THEME_JS_DIR . 'bootstrap.min.js', [ 'jquery' ], '', true );

    wp_enqueue_script( 'select2', NEXTDESTINA_THEME_JS_DIR . 'select2.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'jquery-nice-select', NEXTDESTINA_THEME_JS_DIR . 'jquery.nice-select.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'appear', NEXTDESTINA_THEME_JS_DIR . 'appear.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'wow', NEXTDESTINA_THEME_JS_DIR . 'wow.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'TweenMax', NEXTDESTINA_THEME_JS_DIR . 'TweenMax.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'odometer', NEXTDESTINA_THEME_JS_DIR . 'odometer.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'swiper', NEXTDESTINA_THEME_JS_DIR . 'swiper.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'parallax-scroll', NEXTDESTINA_THEME_JS_DIR . 'parallax-scroll.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'jarallax', NEXTDESTINA_THEME_JS_DIR . 'jarallax.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'jquery-paroller', NEXTDESTINA_THEME_JS_DIR . 'jquery.paroller.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'jquery-magnific-popup', NEXTDESTINA_THEME_JS_DIR . 'jquery.magnific-popup.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'jquery-animatedheadline', NEXTDESTINA_THEME_JS_DIR . 'jquery.animatedheadline.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'booking-form', NEXTDESTINA_THEME_JS_DIR . 'booking-form-script.js', [], false, true );
    wp_enqueue_script( 'script', NEXTDESTINA_THEME_JS_DIR . 'script.js', [ 'jquery' ], time(), true );


    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'nextdestina_scripts' );

/**
 * Admin script
 */
function nextdestina_admin_scripts( $hook ) {
    if ( in_array( $hook, ['post.php', 'post-new.php'], true ) ) {
        wp_enqueue_media();
        wp_enqueue_script( 'metabox-script', NEXTDESTINA_THEME_JS_DIR . 'metabox-script.js', [ 'jquery' ], '1.0', true );
        wp_enqueue_style( 'metabox-style', NEXTDESTINA_THEME_CSS_DIR. 'metabox-style.css', [], '1.0' );

        wp_localize_script( 'metabox-script', 'nextdestinaL10n', array(
            'selectTitle' => __( 'Select Gallery Images', 'nextdestina' ),
            'useImages'   => __( 'Use These Images', 'nextdestina' ),
        ) );
    }
}
add_action( 'admin_enqueue_scripts', 'nextdestina_admin_scripts' );


/*
Register Fonts
 */
function nextdestina_fonts_url() {
    $font_url = '';

    /*
    Translators: If there are characters in your language that are not supported
    by chosen font(s), translate this to 'off'. Do not translate into your own language.
     */
    if ( 'off' !== _x( 'on', 'Google font: on or off', 'nextdestina' ) ) {
        $font_url = 'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&family=Inter:wght@300;400;500;600;700;800;900&family=Dancing+Script:wght@400;500;600;700&display=swap';
    }
    return $font_url;
}