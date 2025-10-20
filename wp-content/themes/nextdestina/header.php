<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package nextdestina
 */
?>

<!doctype html>
<html <?php language_attributes();?>>
<head>
	<meta charset="<?php bloginfo( 'charset' );?>">
    <?php if ( is_singular() && pings_open( get_queried_object() ) ): ?>
    <?php endif;?>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head();?>
</head>

<body <?php body_class();?>>

    <?php wp_body_open();?>  

    <div class="page-wrapper">

      <?php
        $nextdestina_preloader = get_theme_mod( 'nextdestina_preloader', false );
        $nextdestina_preloader_html = get_theme_mod( 'nextdestina_preloader_html', '' );
      ?>
        <!-- pre loader area start -->
        <?php if ( !empty( $nextdestina_preloader ) ): ?>
            <div class="loader-wrap">
                <div class="preloader">
                    <div class="preloader-close">x</div>
                    <div id="handle-preloader" class="handle-preloader">
                        <div class="animation-preloader">
                            <div class="spinner"></div>
                            <div class="txt-loading">
                                <?php echo wp_kses_post(get_theme_mod( 'nextdestina_preloader_html', '' )); ?>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        <?php endif;?>
        <!-- pre loader area end -->

    <!-- header start -->
    <?php do_action( 'nextdestina_header_style' );?>
    <!-- header end -->
    <!-- wrapper-box start -->
    <?php do_action( 'nextdestina_before_main_content' );?>