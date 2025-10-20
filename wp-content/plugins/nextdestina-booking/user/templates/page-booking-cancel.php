<?php
/**
 * Template for Booking Cancel Page
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class('booking-cancel-page'); ?>>

    <div class="booking-success">
        <div class="container">
            <h2 class="title"><?php esc_html_e('Booking Cancelled', 'nextdestina-booking'); ?></h2>
            <p class="description"><?php esc_html_e('Your booking was not completed. If you believe this is an error, please try again or contact us for help.', 'nextdestina-booking'); ?></p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="button" style="background-color: #0073aa; color: #fff; padding: 10px 20px; text-decoration: none; display: inline-block; margin-top: 20px;">
                <?php esc_html_e('Go back to Home', 'nextdestina-booking'); ?>
            </a>
        </div>
    </div>

<?php wp_footer(); ?>
</body>
</html>