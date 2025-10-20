<?php

/**
 * Template part for displaying footer layout two
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */

// social link
$nextdestina_footer_social_switch = get_theme_mod( 'nextdestina_footer_social_switch', false );
$nextdestina_facebook_url = get_theme_mod( 'nextdestina_facebook_url', __( 'https://facebook.com', 'nextdestina' ) );
$nextdestina_dribble_url = get_theme_mod( 'nextdestina_dribble_url', __( 'https://dribble.com', 'nextdestina' ) );
$nextdestina_instagram_url = get_theme_mod( 'nextdestina_instagram_url', __( 'https://instagram.com', 'nextdestina' ) );
$nextdestina_youtube_url = get_theme_mod( 'nextdestina_youtube_url', __( 'https://youtube.com', 'nextdestina' ) );
?>

<!-- footer -->
<footer class="main-footer footer-style-1">
    <div class="container">
        <div class="footer-top">
            <div class="footer-logo">
                <?php nextdestina_footer_logo(); ?>
            </div>
            <div class="footer-media"> 
                <?php if ( !empty( $nextdestina_footer_social_switch ) ): ?>
                    <ul>
                        <?php if ( !empty( $nextdestina_facebook_url ) OR !empty( $nextdestina_dribble_url ) OR !empty( $nextdestina_instagram_url ) OR !empty( $nextdestina_youtube_url )): ?>
                            <?php if ( !empty( $nextdestina_facebook_url ) ): ?>
                                <li><a href="<?php echo esc_url($nextdestina_facebook_url); ?>"><i class="fa-brands fa-facebook-f"></i> Facebook</a></li>
                            <?php endif;?>
                            <?php if ( !empty( $nextdestina_dribble_url ) ): ?>
                                <li><a href="<?php echo esc_url($nextdestina_dribble_url); ?>"><i class="fa-brands fa-dribbble"></i> Dribble</a></li>
                            <?php endif;?>
                            <?php if ( !empty( $nextdestina_instagram_url ) ): ?>
                                <li><a href="<?php echo esc_url($nextdestina_instagram_url); ?>"><i class="fa-brands fa-instagram"></i> Instagram</a></li>
                            <?php endif;?>
                            <?php if ( !empty( $nextdestina_youtube_url ) ): ?>
                                <li><a href="<?php echo esc_url($nextdestina_youtube_url); ?>"><i class="icon-youtube"></i> Youtube</a></a></li>
                            <?php endif;?>
                        <?php endif;?>
                    </ul>
                <?php endif;?>
            </div>
        </div>
        <?php if (is_active_sidebar('footer-2-1') or is_active_sidebar('footer-2-2') or is_active_sidebar('footer-2-3') or is_active_sidebar('footer-2-4')) : ?>
            <div class="footer-bottom">
                <div class="row">  
                    <div class="col-xl-3 col-lg-4 col-md-8">
                        <div class="footer-bottom-left">
                            <div class="link-widget-box">
                                <div class="footer-widget link-widget">
                                    <div class="link-widget-inner">
                                        <?php dynamic_sidebar('footer-2-1'); ?>
                                    </div>
                                </div>
                                <div class="footer-widget link-widget">
                                    <div class="link-widget-inner">
                                        <?php dynamic_sidebar('footer-2-2'); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="footer-form">
                                <?php dynamic_sidebar('footer-2-3'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8 offset-xl-1 col-lg-8">
                        <div class="footer-bottom-right">
                            <?php dynamic_sidebar('footer-2-4'); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif;?>
    </div>
    <div class="container">
        <div class="footer-copyright text-center">
            <p><?php print nextdestina_copyright_text(); ?></p>
        </div>
    </div>
</footer>
<!-- footer -->
<!--Scroll to top-->
<div class="scroll-to-top">
    <div>
        <div class="scroll-top-inner">
            <div class="scroll-bar">
                <div class="bar-inner"></div>
            </div>
            <div class="scroll-bar-text">Go To Top</div>
        </div>
    </div>
</div>
<!-- Scroll to top end -->
