<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package nextdestina
 */

/** 
 *
 * nextdestina header
 */

function nextdestina_check_header() {

    $nextdestina_header_style = function_exists( 'get_field' ) ? get_field( 'header_style' ) : NULL;
    $nextdestina_default_header_style = get_theme_mod( 'choose_default_header', 'header-style-1' );
    
    if ( $nextdestina_header_style == 'header-style-1' && empty($_GET['s']) ) {
        get_template_part( 'template-parts/header/header-1' );
    } 
    elseif ( $nextdestina_header_style == 'header-style-2' && empty($_GET['s']) ) {
        get_template_part( 'template-parts/header/header-2' );
    }
    
    else {

        /** default header style **/
        if ( $nextdestina_default_header_style == 'header-style-2' ) {
            get_template_part( 'template-parts/header/header-2' );
        }
        else {
            get_template_part( 'template-parts/header/header-1' );
        }
    }

}
add_action( 'nextdestina_header_style', 'nextdestina_check_header', 10 );


// header logo
function nextdestina_header_logo() { ?>
    <?php
    
    //$nextdestina_static_logo = get_template_directory_uri() . '/assets/img//logo.png';
    $nextdestina_static_logo = get_template_directory_uri() . '/assets/img//logo.webp';
    $nextdestina_site_logo_from_customizer = get_theme_mod( 'logo', $nextdestina_static_logo );
    $nextdestina_site_logo_url_from_page = function_exists('get_field') ? get_field('nextdestina_header_logo') : '';

    $nextdestina_site_logo = !empty($nextdestina_site_logo_url_from_page['url']) ? $nextdestina_site_logo_url_from_page['url'] : $nextdestina_site_logo_from_customizer;
    
    if ( !empty( $nextdestina_site_logo ) ): ?>
        <a href="<?php print esc_url( home_url( '/' ) );?>">
            <img src="<?php print esc_url( $nextdestina_site_logo );?>" alt="<?php print esc_attr__( 'logo', 'nextdestina' );?>" />
        </a>
    <?php endif;
}

// header sticky logo
function nextdestina_header_sticky_logo() {?>
    <?php
        $nextdestina_logo_black = get_template_directory_uri() . '/assets/img/logo/logo-black.png';
        $nextdestina_secondary_logo = get_theme_mod( 'seconday_logo', $nextdestina_logo_black );
    ?>
      <a class="sticky-logo" href="<?php print esc_url( home_url( '/' ) );?>">
          <img src="<?php print esc_url( $nextdestina_secondary_logo );?>" alt="<?php print esc_attr__( 'logo', 'nextdestina' );?>" />
      </a>
    <?php
}

function nextdestina_mobile_logo() {
    // side info
    $nextdestina_mobile_logo_hide = get_theme_mod( 'nextdestina_mobile_logo_hide', false );

    $nextdestina_site_logo = get_theme_mod( 'logo', get_template_directory_uri() . '/assets/img/logo/logo.svg' );
    ?>

    <?php if ( !empty( $nextdestina_mobile_logo_hide ) ): ?>
    <div class="side__logo mb-25">
        <a class="sideinfo-logo" href="<?php print esc_url( home_url( '/' ) );?>">
            <img src="<?php print esc_url( $nextdestina_site_logo );?>" alt="<?php print esc_attr__( 'logo', 'nextdestina' );?>" />
        </a>
    </div>
    <?php endif;?>

<?php }

// footer logo
function nextdestina_footer_logo() { ?>
    <?php
    
    $nextdestina_site_logo_from_customizer = get_theme_mod( 'footer-logo', false );

    $nextdestina_site_logo_url_from_page = function_exists('get_field') ? get_field('nextdestina_footer_logo') : '';

    $nextdestina_site_logo = !empty($nextdestina_site_logo_url_from_page['url']) ? $nextdestina_site_logo_url_from_page['url'] : $nextdestina_site_logo_from_customizer;
    
    if ( !empty( $nextdestina_site_logo ) ): ?>
        <a href="<?php print esc_url( home_url( '/' ) );?>">
            <img src="<?php print esc_url( $nextdestina_site_logo );?>" alt="<?php print esc_attr__( 'Footer logo', 'nextdestina' );?>" />
        </a>
    <?php endif;
}

// favicon logo
function nextdestina_favicon_logo_func() {
    $nextdestina_static_favicon = get_template_directory_uri() . '/assets/img/favicon.png';
    $nextdestina_favicon_url_from_customizer = get_theme_mod( 'favicon_url', $nextdestina_static_favicon );
    $nextdestina_favicon_url_from_page = function_exists('get_field') ? get_field('nextdestina_custom_favicon') : '';

    $nextdestina_favicon = !empty($nextdestina_favicon_url_from_page['url']) ? $nextdestina_favicon_url_from_page['url'] : $nextdestina_favicon_url_from_customizer;
?>

<link rel="shortcut icon" type="image/x-icon" href="<?php print esc_url( $nextdestina_favicon );?>">

<?php
}
add_action( 'wp_head', 'nextdestina_favicon_logo_func' );


/**
 * [nextdestina_header_social_profiles description]
 * @return [type] [description]
 */
function nextdestina_header_social_profiles() {
    $nextdestina_topbar_fb_url = get_theme_mod( 'nextdestina_topbar_fb_url', __( '#', 'nextdestina' ) );
    $nextdestina_topbar_twitter_url = get_theme_mod( 'nextdestina_topbar_twitter_url', __( '#', 'nextdestina' ) );
    $nextdestina_topbar_instagram_url = get_theme_mod( 'nextdestina_topbar_instagram_url', __( '#', 'nextdestina' ) );
    $nextdestina_topbar_linkedin_url = get_theme_mod( 'nextdestina_topbar_linkedin_url', __( '#', 'nextdestina' ) );
    $nextdestina_topbar_youtube_url = get_theme_mod( 'nextdestina_topbar_youtube_url', __( '#', 'nextdestina' ) );
    ?>
        <ul>
        <?php if ( !empty( $nextdestina_topbar_fb_url ) ): ?>
          <li><a href="<?php print esc_url( $nextdestina_topbar_fb_url );?>"><span><i class="fab fa-facebook-f"></i></span></a></li>
        <?php endif;?>

        <?php if ( !empty( $nextdestina_topbar_twitter_url ) ): ?>
            <li><a href="<?php print esc_url( $nextdestina_topbar_twitter_url );?>"><span><i class="fab fa-twitter"></i></span></a></li>
        <?php endif;?>

        <?php if ( !empty( $nextdestina_topbar_instagram_url ) ): ?>
            <li><a href="<?php print esc_url( $nextdestina_topbar_instagram_url );?>"><span><i class="fab fa-instagram"></i></span></a></li>
        <?php endif;?>

        <?php if ( !empty( $nextdestina_topbar_linkedin_url ) ): ?>
            <li><a href="<?php print esc_url( $nextdestina_topbar_linkedin_url );?>"><span><i class="fab fa-linkedin"></i></span></a></li>
        <?php endif;?>

        <?php if ( !empty( $nextdestina_topbar_youtube_url ) ): ?>
            <li><a href="<?php print esc_url( $nextdestina_topbar_youtube_url );?>"><span><i class="fab fa-youtube"></i></span></a></li>
        <?php endif;?>
        </ul>

<?php
}

function nextdestina_footer_social_profiles() {
    $nextdestina_footer_fb_url = get_theme_mod( 'nextdestina_footer_fb_url', __( '#', 'nextdestina' ) );
    $nextdestina_footer_twitter_url = get_theme_mod( 'nextdestina_footer_twitter_url', __( '#', 'nextdestina' ) );
    $nextdestina_footer_instagram_url = get_theme_mod( 'nextdestina_footer_instagram_url', __( '#', 'nextdestina' ) );
    $nextdestina_footer_linkedin_url = get_theme_mod( 'nextdestina_footer_linkedin_url', __( '#', 'nextdestina' ) );
    $nextdestina_footer_youtube_url = get_theme_mod( 'nextdestina_footer_youtube_url', __( '#', 'nextdestina' ) );
    ?>

        <ul>
        <?php if ( !empty( $nextdestina_footer_fb_url ) ): ?>
            <li>
                <a href="<?php print esc_url( $nextdestina_footer_fb_url );?>">
                    <i class="fab fa-facebook-f"></i>
                </a>
            </li>
        <?php endif;?>

        <?php if ( !empty( $nextdestina_footer_twitter_url ) ): ?>
            <li>
                <a href="<?php print esc_url( $nextdestina_footer_twitter_url );?>">
                    <i class="fab fa-twitter"></i>
                </a>
            </li>
        <?php endif;?>

        <?php if ( !empty( $nextdestina_footer_instagram_url ) ): ?>
            <li>
                <a href="<?php print esc_url( $nextdestina_footer_instagram_url );?>">
                    <i class="fab fa-instagram"></i>
                </a>
            </li>
        <?php endif;?>

        <?php if ( !empty( $nextdestina_footer_linkedin_url ) ): ?>
            <li>
                <a href="<?php print esc_url( $nextdestina_footer_linkedin_url );?>">
                    <i class="fab fa-linkedin"></i>
                </a>
            </li>
        <?php endif;?>

        <?php if ( !empty( $nextdestina_footer_youtube_url ) ): ?>
            <li>
                <a href="<?php print esc_url( $nextdestina_footer_youtube_url );?>">
                    <i class="fab fa-youtube"></i>
                </a>
            </li>
        <?php endif;?>
        </ul>
<?php
}

/**
 * [nextdestina_header_menu description]
 * @return [type] [description]
 */
function nextdestina_header_menu() {
    ?>
    <?php
        wp_nav_menu( [
            'theme_location' => 'main-menu',
            'menu_class'     => 'navigation',
            'container'      => '',
            'fallback_cb'    => 'nextdestina_Navwalker_Class::fallback',
            'walker'         => new nextdestina_Navwalker_Class,
        ] );
    ?>
    <?php
}

/**
 * [nextdestina_footer_menu description]
 * @return [type] [description]
 */
function nextdestina_footer_menu() {
    wp_nav_menu( [
        'theme_location' => 'footer-menu',
        'menu_class'     => 'link-list',
        'container'      => '',
        'fallback_cb'    => 'nextdestina_Navwalker_Class::fallback',
        'walker'         => new nextdestina_Navwalker_Class,
    ] );
}

/**
 *
 * nextdestina footer
 */
add_action( 'nextdestina_footer_style', 'nextdestina_check_footer', 10 );

function nextdestina_check_footer() {
    $nextdestina_footer_style = function_exists( 'get_field' ) ? get_field( 'footer_style' ) : NULL;
    $nextdestina_default_footer_style = get_theme_mod( 'choose_default_footer', 'footer-style-1' );

    if ( $nextdestina_footer_style == 'footer-style-1' ) {
        get_template_part( 'template-parts/footer/footer-1' );
    } 
    elseif ( $nextdestina_footer_style == 'footer-style-2' ) {
        get_template_part( 'template-parts/footer/footer-2' );
    }
    else {

        /** default footer style **/
        if ( $nextdestina_default_footer_style == 'footer-style-2' ) {
            get_template_part( 'template-parts/footer/footer-2' );
        }
        else {
            get_template_part( 'template-parts/footer/footer-1' );
        }

    }
}

// nextdestina_copyright_text
function nextdestina_copyright_text() {
    if ( !empty(get_theme_mod( 'nextdestina_copyright')) ) {
        print 'Copyright &copy; '.date('Y'). ' '.get_theme_mod( 'nextdestina_copyright');
    } else {
    print 'Copyright &copy; '.date('Y'). ' Nextdestina, All Rights Reserved';
    }
}


/**
 *
 * pagination
 */
if ( !function_exists( 'nextdestina_pagination' ) ) {

    function _nextdestina_pagi_callback( $pagination ) {
        return $pagination;
    }

    //page navegation
    function nextdestina_pagination( $prev, $next, $pages, $args ) {
        global $wp_query, $wp_rewrite;
        $menu = '';
        $wp_query->query_vars['paged'] > 1 ? $current = $wp_query->query_vars['paged'] : $current = 1;

        if ( $pages == '' ) {
            global $wp_query;
            $pages = $wp_query->max_num_pages;

            if ( !$pages ) {
                $pages = 1;
            }

        }

        $pagination = [
            'base'      => add_query_arg( 'paged', '%#%' ),
            'format'    => '',
            'total'     => $pages,
            'current'   => $current,
            'prev_text' => $prev,
            'next_text' => $next,
            'type'      => 'array',
        ];

        //rewrite permalinks
        if ( $wp_rewrite->using_permalinks() ) {
            $pagination['base'] = user_trailingslashit( trailingslashit( remove_query_arg( 's', get_pagenum_link( 1 ) ) ) . 'page/%#%/', 'paged' );
        }

        if ( !empty( $wp_query->query_vars['s'] ) ) {
            $pagination['add_args'] = ['s' => get_query_var( 's' )];
        }

        $pagi = '';
        if ( paginate_links( $pagination ) != '' ) {
            $paginations = paginate_links( $pagination );
            $pagi .= '<ul>';
            foreach ( $paginations as $key => $pg ) {
                $pagi .= '<li>' . $pg . '</li>';
            }
            $pagi .= '</ul>';
        }

        print _nextdestina_pagi_callback( $pagi );
    }
}


// header top bg color
function nextdestina_breadcrumb_bg_color() {
    $color_code = get_theme_mod( 'nextdestina_breadcrumb_bg_color', '#222' );
    wp_enqueue_style( 'nextdestina-custom', NEXTDESTINA_THEME_CSS_DIR . 'nextdestina-custom.css', [] );
    if ( $color_code != '' ) {
        $custom_css = '';
        $custom_css .= ".breadcrumb-bg.gray-bg{ background: " . $color_code . "}";

        wp_add_inline_style( 'nextdestina-breadcrumb-bg', $custom_css );
    }
}
add_action( 'wp_enqueue_scripts', 'nextdestina_breadcrumb_bg_color' );



// nextdestina_kses_intermediate
function nextdestina_kses_intermediate( $string = '' ) {
    return wp_kses( $string, nextdestina_get_allowed_html_tags( 'intermediate' ) );
}

function nextdestina_get_allowed_html_tags( $level = 'basic' ) {
    $allowed_html = [
        'b'      => [],
        'i'      => [],
        'u'      => [],
        'em'     => [],
        'br'     => [],
        'abbr'   => [
            'title' => [],
        ],
        'span'   => [
            'class' => [],
        ],
        'strong' => [],
        'a'      => [
            'href'  => [],
            'title' => [],
            'class' => [],
            'id'    => [],
        ],
    ];

    if ($level === 'intermediate') {
        $allowed_html['a'] = [
            'href' => [],
            'title' => [],
            'class' => [],
            'id' => [],
        ];
        $allowed_html['div'] = [
            'class' => [],
            'id' => [],
        ];
        $allowed_html['img'] = [
            'src' => [],
            'class' => [],
            'alt' => [],
        ];
        $allowed_html['del'] = [
            'class' => [],
        ];
        $allowed_html['ins'] = [
            'class' => [],
        ];
        $allowed_html['bdi'] = [
            'class' => [],
        ];
        $allowed_html['i'] = [
            'class' => [],
            'data-rating-value' => [],
        ];
    }

    return $allowed_html;
}


// WP kses allowed tags
function nextdestina_kses($raw){

   $allowed_tags = array(
      'a'                         => array(
         'class'   => array(),
         'href'    => array(),
         'rel'  => array(),
         'title'   => array(),
         'target' => array(),
      ),
      'abbr'                      => array(
         'title' => array(),
      ),
      'b'                         => array(),
      'blockquote'                => array(
         'cite' => array(),
      ),
      'cite'                      => array(
         'title' => array(),
      ),
      'code'                      => array(),
      'del'                    => array(
         'datetime'   => array(),
         'title'      => array(),
      ),
      'dd'                     => array(),
      'div'                    => array(
         'class'   => array(),
         'title'   => array(),
         'style'   => array(),
      ),
      'dl'                     => array(),
      'dt'                     => array(),
      'em'                     => array(),
      'h1'                     => array(),
      'h2'                     => array(),
      'h3'                     => array(),
      'h4'                     => array(),
      'h5'                     => array(),
      'h6'                     => array(),
      'i'                         => array(
         'class' => array(),
      ),
      'img'                    => array(
         'alt'  => array(),
         'class'   => array(),
         'height' => array(),
         'src'  => array(),
         'width'   => array(),
      ),
      'li'                     => array(
         'class' => array(),
      ),
      'ol'                     => array(
         'class' => array(),
      ),
      'p'                         => array(
         'class' => array(),
      ),
      'q'                         => array(
         'cite'    => array(),
         'title'   => array(),
      ),
      'span'                      => array(
         'class'   => array(),
         'title'   => array(),
         'style'   => array(),
      ),
      'iframe'                 => array(
         'width'         => array(),
         'height'     => array(),
         'scrolling'     => array(),
         'frameborder'   => array(),
         'allow'         => array(),
         'src'        => array(),
      ),
      'strike'                 => array(),
      'br'                     => array(),
      'strong'                 => array(),
      'data-wow-duration'            => array(),
      'data-wow-delay'            => array(),
      'data-wallpaper-options'       => array(),
      'data-stellar-background-ratio'   => array(),
      'ul'                     => array(
         'class' => array(),
      ),
      'svg' => array(
           'class' => true,
           'aria-hidden' => true,
           'aria-labelledby' => true,
           'role' => true,
           'xmlns' => true,
           'width' => true,
           'height' => true,
           'viewbox' => true, // <= Must be lower case!
       ),
       'g'     => array( 'fill' => true ),
       'title' => array( 'title' => true ),
       'path'  => array( 'd' => true, 'fill' => true,  ),
      );

   if (function_exists('wp_kses')) { // WP is here
      $allowed = wp_kses($raw, $allowed_tags);
   } else {
      $allowed = $raw;
   }

   return $allowed;
}