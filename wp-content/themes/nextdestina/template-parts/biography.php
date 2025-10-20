
<?php
    $author_nickname = get_the_author_meta( 'nickname', get_query_var( 'author' ) );
    $author_description = get_the_author_meta( 'description', get_query_var( 'author' ) );
    $author_write_by = get_the_author_meta( 'nextdestina_write_by');
    $facebook_url = get_the_author_meta( 'nextdestina_facebook' );
    $twitter_url = get_the_author_meta( 'nextdestina_twitter' );
    $linkedin_url = get_the_author_meta( 'nextdestina_linkedin' );
    $instagram_url = get_the_author_meta( 'nextdestina_instagram' );
    $nextdestina_url = get_the_author_meta( 'nextdestina_youtube' );
    $nextdestina_write_by = get_the_author_meta( 'nextdestina_write_by' );
    $author_bio_avatar_size = 180;

    if ( $author_nickname != '' ): ?>
        <div class="blog-details-author">
            <div class="blog-details-author-image">
                <a href="<?php print esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) )?>">
                    <?php print get_avatar( get_the_author_meta( 'user_email' ), $author_bio_avatar_size, '', '', [ 'class' => 'media-object img-circle' ] );?>
                </a>
            </div>
            <div class="blog-details-author-deatils">
                <?php if (!empty($author_nickname)) : ?>
                    <h6><?php print esc_html($author_nickname);?></h6>
                <?php endif;?>
                <?php if (!empty($author_description)) : ?>
                    <p><?php print esc_html($author_description); ?></p>
                <?php endif;?>
            </div>
        </div>
    <?php endif;?>
