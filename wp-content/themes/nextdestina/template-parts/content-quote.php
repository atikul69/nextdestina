<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-format-quote' );?>>
    <div class="service-details-content">
        <?php the_content(); ?>
    </div>
</article>