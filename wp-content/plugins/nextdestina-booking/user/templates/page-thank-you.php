<?php

get_header();

?>

<?php
/**
 * Breadcrumb
 */
$_id = get_the_ID();
$breadcrumb_switch = get_theme_mod( 'breadcrumb_switch', true );
$nextdestina_breadcumb_static_bg = get_template_directory_uri() . '/assets/img/banner/common-banner-bg.jpg';
$nextdestina_breadcumb_from_customizer = get_theme_mod( 'breadcrumb_bg_img', $nextdestina_breadcumb_static_bg );
$bg_img_from_page = function_exists('get_field') ? get_field('breadcrumb_background_image',$_id) : '';
$bg_img = !empty($bg_img_from_page['url']) ? $bg_img_from_page['url'] : $nextdestina_breadcumb_from_customizer;
$hide_bg_img = function_exists('get_field') ? get_field('hide_breadcrumb_background_image',$_id) : '';

if ( $hide_bg_img ) {
    $bg_img = '';
} else {
    $bg_img = !empty( $bg_img_from_page ) ? $bg_img_from_page['url'] : $bg_img;
}

?>

    <?php if(!empty($breadcrumb_switch)) : ?>
        <section class="common-banner">
            <div class="bg-layer" style="background: url(<?php print esc_attr($bg_img);?>);"></div>
            <div class="common-banner-content">
                <div class="common-banner-content-inner">
                    <h2><?php esc_html_e('Thank You', 'nextdestina-booking'); ?></h2>
                    <div class="common-banner-btn">
                        <?php esc_html_e('Thank You', 'nextdestina-booking'); ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php get_footer(); ?>