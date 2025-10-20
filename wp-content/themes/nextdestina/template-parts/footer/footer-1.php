<?php

/**
 * Template part for displaying footer layout two
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */

$enabled            = get_theme_mod( 'enable_newsletter_section', false );
$newsletter_title   = get_theme_mod( 'newsletter_title' );
$newsletter_descriptiom   = get_theme_mod( 'newsletter_descriptiom' );
$mailchimp_shortcode = get_theme_mod( 'mailchimp_shortcode' );

?>

<?php if ( $enabled ) : ?>
    <section class="sabscribe-2 wow fadeInUp" data-wow-delay="100ms">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="sabscribe-2-container">
                        <div class="bg-layer"></div>
                        <div class="sabscribe-content">
                            <div class="sabscribe-title">
                                <?php
                                if ( ! empty( $newsletter_title ) ) {
                                    echo '<h4>' . esc_html( $newsletter_title ) . '</h4>';
                                }
                                if ( ! empty( $newsletter_descriptiom ) ) {
                                    echo '<h6>' . esc_html( $newsletter_descriptiom ) . '</h6>';
                                }
                                ?>
                            </div>
                            <div class="sabscribe-form">
                                <?php
                                if( function_exists('nd_render_newsletter_form') ){
                                    echo nd_render_newsletter_form();
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- footer -->
<footer id="footer" class="main-footer footer-two">
    <div class="container">
        <?php if (is_active_sidebar('footer-1') or is_active_sidebar('footer-2') or is_active_sidebar('footer-3') or is_active_sidebar('footer-4')) : ?>
            <div class="footer-bottom">
                <div class="row">  
                    <div class="col-xl-2 col-lg-3 col-md-6">
                        <?php dynamic_sidebar('footer-1'); ?>
                    </div>
                    <div class="col-lg-2 col-md-6 pl-90 second-column">
                        <?php dynamic_sidebar('footer-2'); ?>
                    </div>
                    <div class="col-xl-2 offset-xl-1 col-lg-2 col-md-4">
                        <?php dynamic_sidebar('footer-3'); ?>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <?php dynamic_sidebar('footer-4'); ?>
                    </div>
                    <div class="col-lg-3 col-md-4 pl-70">
                        <?php dynamic_sidebar('footer-5'); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div class="container">
        <div class="footer-copyright text-center">
            <p><?php print nextdestina_copyright_text(); ?></p>
        </div>
    </div>
</footer>

<!--Scroll to top-->
<div class="scroll-to-top">
    <div>
        <div class="scroll-top-inner">
            <div class="scroll-bar">
                <div class="bar-inner"></div>
            </div>
            <div class="scroll-bar-text"><?php esc_html_e('Go To Top', 'nextdestina'); ?></div>
        </div>
    </div>
</div>

