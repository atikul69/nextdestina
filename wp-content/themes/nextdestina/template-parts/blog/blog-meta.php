<?php

/**
 * Template part for displaying post meta
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nextdestina
 */

$nextdestina_blog_date = get_theme_mod('nextdestina_blog_date', true);
$nextdestina_blog_comments = get_theme_mod('nextdestina_blog_comments', true);
$nextdestina_blog_author = get_theme_mod('nextdestina_blog_author', true);
?>

<ul>
    <?php if (!empty($nextdestina_blog_author)) : ?>
        <li><i class="fa-light fa-user"></i> <a href="<?php print esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php print get_the_author(); ?></a></li>
    <?php endif; ?>
    <?php if (!empty($nextdestina_blog_date)) : ?>
        <li><i class="fa-light fa-calendar-days"></i> <?php the_time(get_option('date_format')); ?></li>
    <?php endif; ?>
    <?php if (!empty($nextdestina_blog_comments)) : ?>
        <li><i class="fa-light fa-comments"></i> <a href="<?php comments_link(); ?>"> <?php comments_number(); ?></a></li>
    <?php endif;?>
</ul>