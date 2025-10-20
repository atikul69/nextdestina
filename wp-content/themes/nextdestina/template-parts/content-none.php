<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */
?>

<div class="error">
    <div class="container">
        <div class="error-container w-100 d-flex justify-content-center text-center">
            <div class="error-container-inner">
                <div class="error-content">
                    <h3><?php esc_html_e( 'Nothing Found', 'nextdestina' );?></h3>
                    <?php
                        if ( is_home() && current_user_can( 'publish_posts' ) ):
                            printf(
                                '<p>' . wp_kses(
                                    /* translators: 1: link to WP admin new post page. */
                                    __( 'Ready to publish your first post? <a href="%1$s" class="admin-post">Get started here</a>.', 'nextdestina' ),
                                    [
                                        'a' => [
                                            'href' => [],
                                        ],
                                    ]
                                ) . '</p>',
                                esc_url( admin_url( 'post-new.php' ) )
                            );
                        elseif ( is_search() ): ?>
                            <p class="mt-2 mb-2">
                                <?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'nextdestina' );?>
                            </p>
                            <?php
                                get_search_form();
                        else: ?>
                            <p class="mb-2">
                                <?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'nextdestina' );?>
                            </p>
                            <?php
                            get_search_form();
                        endif;
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

