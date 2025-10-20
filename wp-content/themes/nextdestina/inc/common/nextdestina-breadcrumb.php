<?php
/**
 * Breadcrumbs for nextdestina theme.
 *
 * @package     nextdestina
 * @author      Trends-Bird
 * @copyright   Copyright (c) 2025, bug-finder
 * @since       nextdestina 1.0.0
 */


function nextdestina_breadcrumb_func() {

    if ( is_page_template('login-template.php') || get_query_var('nextdestina_login_page') == '1' ) {
        return;
    }
    if ( is_page_template('page-forgot-password.php') || get_query_var('nd_forget_password_page') == '1' ) {
        return;
    }
    if ( is_page_template('reset-password-template.php') || get_query_var('ndb_reset_password') == '1' ) {
        return;
    }
    if ( is_page_template('register-template.php') || get_query_var('nextdestina_register_page') == '1' ) {
        return;
    }

    if ( is_page_template('tour-booking-form.php') || get_query_var('nextdestina_booking_page') == '1' ) {
        return;
    }

    if ( is_page_template('page-thank-you.php') || get_query_var('nextdestina_thank_you_page') == '1' ) {
        return;
    }
    
    global $post;  
    $breadcrumb_class = '';
    $breadcrumb_show = 1;


    if ( is_front_page() && is_home() ) {
        $title = get_theme_mod('breadcrumb_blog_title', __('Blog','nextdestina'));
        $breadcrumb_class = 'home_front_page';
    }
    elseif ( is_front_page() ) {
        $title = get_theme_mod('breadcrumb_blog_title', __('Blog','nextdestina'));
        $breadcrumb_show = 0;
    }
    elseif ( is_home() ) {
        if ( get_option( 'page_for_posts' ) ) {
            $title = get_the_title( get_option( 'page_for_posts') );
        }
    }

    elseif ( is_single() && 'post' == get_post_type() ) {
      $title = get_the_title();
    } 
    elseif ( is_single() && 'product' == get_post_type() ) {
        $title = get_theme_mod( 'breadcrumb_product_details', __( 'Shop', 'nextdestina' ) );
    } 
    elseif ( is_search() ) {
        $title = esc_html__( 'Search Results for : ', 'nextdestina' ) . get_search_query();
    } 
    elseif ( is_404() ) {
        $title = esc_html__( 'Page not Found', 'nextdestina' );
    } 
    elseif ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
        $title = get_theme_mod( 'breadcrumb_shop', __( 'Shop', 'nextdestina' ) );
    } 
    elseif ( is_archive() ) {
        $title = get_the_archive_title();
    } 
    else {
        $title = get_the_title();
    }
 


    $_id = get_the_ID();

    if ( is_single() && 'product' == get_post_type() ) { 
        $_id = $post->ID;
    } 
    elseif ( function_exists("is_shop") AND is_shop()  ) { 
        $_id = wc_get_page_id('shop');
    } 
    elseif ( is_home() && get_option( 'page_for_posts' ) ) {
        $_id = get_option( 'page_for_posts' );
    }

    $is_breadcrumb = function_exists( 'get_field' ) ? get_field( 'is_it_invisible_breadcrumb', $_id ) : '';
    if( !empty($_GET['s']) ) {
      $is_breadcrumb = null;
    }

      if ( empty( $is_breadcrumb ) && $breadcrumb_show == 1 ) {


        $nextdestina_breadcumb_static_bg = get_template_directory_uri() . '/assets/img/banner/common-banner-bg.jpg';
        // $bg_img = get_theme_mod( 'breadcrumb_bg_img' );
        $nextdestina_breadcumb_from_customizer = get_theme_mod( 'breadcrumb_bg_img', $nextdestina_breadcumb_static_bg );
        // $nextdestina_breadcumb_url_from_page = function_exists('get_field') ? get_field('nextdestina_header_logo') : '';
        $bg_img_from_page = function_exists('get_field') ? get_field('breadcrumb_background_image',$_id) : '';

        $hide_bg_img = function_exists('get_field') ? get_field('hide_breadcrumb_background_image',$_id) : '';


        $bg_img = !empty($bg_img_from_page['url']) ? $bg_img_from_page['url'] : $nextdestina_breadcumb_from_customizer;
        
        $breadcrumb_info_switch = get_theme_mod( 'breadcrumb_info_switch', true );
        $breadcrumb_switch = get_theme_mod( 'breadcrumb_switch', true );

        if ( $hide_bg_img ) {
            $bg_img = '';
        } else {
            $bg_img = !empty( $bg_img_from_page ) ? $bg_img_from_page['url'] : $bg_img;
        }
        ?>

         <!-- page title area start -->
        <?php if(!empty($breadcrumb_switch)) : ?>

            <!-- Breadcum Start -->

            <section class="common-banner">
                <div class="bg-layer" style="background: url(<?php print esc_attr($bg_img);?>);"></div>
                <div class="common-banner-content">
                    <div class="common-banner-content-inner">
                        <h2><?php echo nextdestina_kses( $title ?? '' ); ?></h2>
                        <div class="common-banner-btn">
                            <?php
                                if(function_exists('bcn_display')) {
                                    bcn_display();
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </section>

        <!-- Breadcum End -->
         <?php endif; ?>
         <!-- page title area end -->
        <?php
      }
}

add_action( 'nextdestina_before_main_content', 'nextdestina_breadcrumb_func' );

