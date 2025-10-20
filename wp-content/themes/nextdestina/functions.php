<?php

/**
 * nextdestina functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package nextdestina
 */

if ( !function_exists( 'nextdestina_setup' ) ):
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     *
     * Note that this function is hooked into the after_setup_theme hook, which
     * runs before the init hook. The init hook is too late for some features, such
     * as indicating support for post thumbnails.
     */
    function nextdestina_setup() {
        /*
         * Make theme available for translation.
         * Translations can be filed in the /languages/ directory.
         * If you're building a theme based on nextdestina, use a find and replace
         * to change 'nextdestina' to the name of your theme in all the template files.
         */
        load_theme_textdomain( 'nextdestina', get_template_directory() . '/languages' );

        // Add default posts and comments RSS feed links to head.
        add_theme_support( 'automatic-feed-links' );

        /*
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and expect WordPress to
         * provide it for us.
         */
        add_theme_support( 'title-tag' );

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support( 'post-thumbnails' );

        // This theme uses wp_nav_menu() in one location.
        register_nav_menus( [
            'main-menu' => esc_html__( 'Main Menu', 'nextdestina' ),
            'service-menu' => esc_html__( 'Service Menu', 'nextdestina' ),
            'footer-menu' => esc_html__( 'Footer Menu', 'nextdestina' ),
        ] );

        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support( 'html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ] );

        // Set up the WordPress core custom background feature.
        add_theme_support( 'custom-background', apply_filters( 'nextdestina_custom_background_args', [
            'default-color' => 'ffffff',
            'default-image' => '',
        ] ) );

        // Add theme support for selective refresh for widgets.
        add_theme_support( 'customize-selective-refresh-widgets' );

        //Enable custom header
        add_theme_support( 'custom-header' );

        /**
         * Add support for core custom logo.
         *
         * @link https://codex.wordpress.org/Theme_Logo
         */
        add_theme_support( 'custom-logo', [
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        ] );

        /**
         * Enable suporrt for Post Formats
         *
         * see: https://codex.wordpress.org/Post_Formats
         */
        add_theme_support( 'post-formats', [
            'image',
            'audio',
            'video',
            'gallery',
            'quote',
        ] );

        // Add support for Block Styles.
        add_theme_support( 'wp-block-styles' );

        // Add support for full and wide align images.
        add_theme_support( 'align-wide' );

        // Add support for editor styles.
        add_theme_support( 'editor-styles' );

        // Add support for responsive embedded content.
        add_theme_support( 'responsive-embeds' );

        remove_theme_support( 'widgets-block-editor' );

        add_image_size( 'protine-case-details', 1170, 600, [ 'center', 'center' ] );

        add_image_size( 'product-grid-thumb', 398, 509, false );
    }
endif;
add_action( 'after_setup_theme', 'nextdestina_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function nextdestina_content_width() {
    // This variable is intended to be overruled from themes.
    // Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
    $GLOBALS['content_width'] = apply_filters( 'nextdestina_content_width', 640 );
}
add_action( 'after_setup_theme', 'nextdestina_content_width', 0 );



/**
 * Enqueue scripts and styles.
 */

define( 'NEXTDESTINA_THEME_DIR', get_template_directory() );
define( 'NEXTDESTINA_THEME_URI', get_template_directory_uri() );
define( 'NEXTDESTINA_THEME_CSS_DIR', NEXTDESTINA_THEME_URI . '/assets/css/' );
define( 'NEXTDESTINA_THEME_ICON_DIR', NEXTDESTINA_THEME_URI . '/assets/all-icons/' );
define( 'NEXTDESTINA_THEME_JS_DIR', NEXTDESTINA_THEME_URI . '/assets/js/' );
define( 'NEXTDESTINA_THEME_INC', NEXTDESTINA_THEME_DIR . '/inc/' );



// wp_body_open
if ( !function_exists( 'wp_body_open' ) ) {
    function wp_body_open() {
        do_action( 'wp_body_open' );
    }
}

/**
 * Implement the Custom Header feature.
 */
require NEXTDESTINA_THEME_INC . 'custom-header.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require NEXTDESTINA_THEME_INC . 'template-functions.php';

/**
 * Custom template helper function for this theme.
 */
require NEXTDESTINA_THEME_INC . 'template-helper.php';

/**
 * initialize kirki customizer class.
 */
include_once NEXTDESTINA_THEME_INC . 'kirki-customizer.php';
include_once NEXTDESTINA_THEME_INC . 'class-nextdestina-kirki.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
    require NEXTDESTINA_THEME_INC . 'jetpack.php';
}

/**
 * include nextdestina functions file
 */
require_once NEXTDESTINA_THEME_INC . 'class-navwalker.php';
require_once NEXTDESTINA_THEME_INC . 'class-tgm-plugin-activation.php';
require_once NEXTDESTINA_THEME_INC . 'add_plugin.php';
require_once NEXTDESTINA_THEME_INC . '/common/nextdestina-breadcrumb.php';
require_once NEXTDESTINA_THEME_INC . '/common/nextdestina-scripts.php';
require_once NEXTDESTINA_THEME_INC . '/common/nextdestina-widgets.php';

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function nextdestina_pingback_header() {
    if ( is_singular() && pings_open() ) {
        printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
    }
}
add_action( 'wp_head', 'nextdestina_pingback_header' );

// change textarea position in comment form
// ----------------------------------------------------------------------------------------
function nextdestina_move_comment_textarea_to_bottom( $fields ) {
    $comment_field       = $fields[ 'comment' ];
    unset( $fields[ 'comment' ] );
    $fields[ 'comment' ] = $comment_field;
    return $fields;
}
add_filter( 'comment_form_fields', 'nextdestina_move_comment_textarea_to_bottom' );


// nextdestina_comment 
if ( !function_exists( 'nextdestina_comment' ) ) {
    function nextdestina_comment( $comment, $args, $depth ) {
        $GLOBAL['comment'] = $comment;
        extract( $args, EXTR_SKIP );
        $args['reply_text'] = 'Reply';
        $replayClass = 'comment-depth-' . esc_attr( $depth );
        ?>
            <li id="comment-<?php comment_ID();?>">
                <div class="comment-wrapper">
                    <div class="daily-reviews-image">
                        <?php print get_avatar( $comment, 102, null, null, [ 'class' => [] ] );?>
                    </div>
                    <div class="daily-reviews-content">
                        <div class="daily-reviews-content-info">
                            <div class="daily-reviews-content-info-inner">
                                <h6><?php print get_comment_author_link();?></h6>
                                <span class="daily-reviews-time"><?php comment_time( get_option( 'date_format' ) );?></span>
                            </div>
                            <div class="reply">
                                <?php comment_reply_link( array_merge( $args, [ 'depth' => $depth, 'max_depth' => $args['max_depth'] ] ) );?>
                            </div>
                        </div>
                        <p><?php comment_text();?></p>
                    </div>
                </div>
            <!-- </li> -->
        <?php
    }
}


/**
 * shortcode supports for removing extra p, spance etc
 *
 */
add_filter( 'the_content', 'nextdestina_shortcode_extra_content_remove' );
/**
 * Filters the content to remove any extra paragraph or break tags
 * caused by shortcodes.
 *
 * @since 1.0.0
 *
 * @param string $content  String of HTML content.
 * @return string $content Amended string of HTML content.
 */
function nextdestina_shortcode_extra_content_remove( $content ) {

    $array = [
        '<p>['    => '[',
        ']</p>'   => ']',
        ']<br />' => ']',
    ];
    return strtr( $content, $array );

}

// nextdestina_search_filter_form
if ( !function_exists( 'nextdestina_search_filter_form' ) ) {
    function nextdestina_search_filter_form( $form ) {

        $form = sprintf(
            '<div class="sidebar-content">
                <div class="sidebar-earch">
                    <form action="%s" method="get">
                        <input type="text" value="%s" required name="s" class="search" placeholder="%s">
                        <div class="search-btn">
                            <button type="submit"><i class="fa-light fa-magnifying-glass"></i></button>
                        </div>
                    </form>
                </div>
            </div>',
            esc_url( home_url( '/' ) ),
            esc_attr( get_search_query() ),
            esc_html__( 'Search', 'nextdestina' )
        );

        return $form;
    }
    add_filter( 'get_search_form', 'nextdestina_search_filter_form' );
}

add_action( 'admin_enqueue_scripts', 'nextdestina_admin_custom_scripts' );

function nextdestina_admin_custom_scripts() {
    wp_enqueue_media();
    wp_enqueue_style( 'customizer-style', get_template_directory_uri() . '/inc/css/customizer-style.css',array());
    wp_register_script( 'nextdestina-admin-custom', get_template_directory_uri() . '/inc/js/admin_custom.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'nextdestina-admin-custom' );
}

/** Load custom CSS */
function nextdestina_custom_css() {
        $nextdestina_primary_color_option = get_theme_mod( 'nextdestina_primary_color_option', '#ff8e3f' );
        $nextdestina_text_color_option = get_theme_mod( 'nextdestina_text_color_option', '#0d2416' );
        $nextdestina_black_color_option = get_theme_mod( 'nextdestina_black_color_option', '#1A1A1A' );
        $nextdestina_white_color_option = get_theme_mod( 'nextdestina_white_color_option', '#ffffff' );
    ?>
    <style type="text/css">
        :root {
            --primary-color: <?php echo esc_attr($nextdestina_primary_color_option);?>;
            --text-color-1: <?php echo esc_attr($nextdestina_text_color_option);?>;
            --black-color: <?php echo esc_attr($nextdestina_black_color_option);?>;
            --white-color: <?php echo esc_attr($nextdestina_white_color_option);?>;
        }
        .banner-two {
	        background: url(<?php echo esc_url(get_template_directory_uri()."/assets/img/banner/banner-bg-02.jpg");?>) no-repeat;
        }
        .banner-section {
	        background: url(<?php echo esc_url(get_template_directory_uri()."/assets/img/banner/banner-bg-01.jpg");?>) no-repeat;
        }
        .main-menu .navigation>li>ul {
	        background: url(<?php echo esc_url(get_template_directory_uri()."/assets/img/banner/banner-bg-01.jpg");?>) no-repeat;
        }
        .testimonial-single {
	        background: url(<?php echo esc_url(get_template_directory_uri()."/assets/img/shape/testimonial-shape-01.png");?>) no-repeat;
        }
    </style>
    <?php
}
add_action('wp_head', 'nextdestina_custom_css');

/** Plugin register for ocdi */
function ocdi_register_plugins( $plugins ) {
    $theme_plugins = [
        [
            'name'         => esc_html__( 'Nextdestina Core', 'nextdestina' ),
            'slug'         => 'nextdestina-core',
            'source'       => esc_url( 'https://docs.bugfinder.net/assets/wp/nextdestina-core.zip' ),
            'required'     => true,
            'external_url' => esc_url( 'https://docs.bugfinder.net/assets/wp/nextdestina-core.zip' ),
        ],
        [
            'name'         => esc_html__( 'Nextdestina Booking', 'nextdestina' ),
            'slug'         => 'nextdestina-booking',
            'source'       => esc_url( 'https://docs.bugfinder.net/assets/wp/nextdestina-core.zip' ),
            'required'     => true,
            'external_url' => esc_url( 'https://docs.bugfinder.net/assets/wp/nextdestina-core.zip' ),
        ],
        [
            'name'     => esc_html__( 'Elementor Page Builder', 'nextdestina' ),
            'slug'     => 'elementor',
            'required' => true,
        ],
        [
            'name'     => 'Secure Custom Fields', // Name of the plugin.
            'slug'     => 'advanced-custom-fields', // Plugin slug - the same as on WordPress.org plugin repository.
            'required' => true,                     // If the plugin is required or not.
        ],
        [
            'name'     => esc_html__( 'WP Classic Editor', 'nextdestina' ),
            'slug'     => 'classic-editor',
            'required' => false,
        ],
        [
            'name'     => esc_html__( 'Contact Form 7', 'nextdestina' ),
            'slug'     => 'contact-form-7',
            'required' => true,
        ],
        [
            'name'     => esc_html__( 'One Click Demo Import', 'nextdestina' ),
            'slug'     => 'one-click-demo-import',
            'required' => false,
        ],
        [
            'name'     =>  esc_html__('Kirki Customizer Framework','nextdestina'),
            'slug'     => 'kirki',
            'required' => true,
        ],
        [
            'name'     =>  esc_html__('Breadcrumb NavXT','nextdestina'),
            'slug'     => 'breadcrumb-navxt',
            'required' => true,
        ],
        [
            'name'     =>  esc_html__('WP Mail SMTP','nextdestina'),
            'slug'     => 'wp-mail-smtp',
            'required' => true,
        ],
    ];
   
    return array_merge( $plugins, $theme_plugins );
  }
  add_filter( 'ocdi/register_plugins', 'ocdi_register_plugins' );


