<?php
/**
 * The template for displaying Comments
 *
 * The area of the page that contains comments and the comment form.
 */
?>
<?php
// If the current post is protected by a password and the visitor has not yet 
// entered the password we will return early without loading the comments.
// ----------------------------------------------------------------------------------------
if ( post_password_required() ) {
    return;
}
?>

<?php if ( have_comments() || comments_open()) : ?>


    <?php if ( get_comments_number() >= 1 ): ?>

        <div class="daily-reviews">
            <div class="daily-reviews-title">
                <?php
                    $comment_no = number_format_i18n( get_comments_number() );
                    $comment_text = ( !empty( $comment_no ) AND ( $comment_no > 1 ) ) ? esc_html__( ' Comments', 'nextdestina' ) : esc_html__( ' Comment ', 'nextdestina' );
                    $comment_no = ( !empty( $comment_no ) AND ( $comment_no > 0 ) ) ? '<h3>' . esc_html( $comment_no . $comment_text ) . '</h3>' : ' ';
                    print sprintf( "%s", $comment_no );
                ?>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <ul>
                        <?php
                        wp_list_comments( [
                            'style'       => 'ul',
                            'callback'    => 'nextdestina_comment',
                            'avatar_size' => 90,
                            'short_ping'  => true,
                        ] );
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif;?>


    <div class="leave-comments">
        <div class="leave-comments-form">
            <div class="form">
                <?php
                $post_id = '';
                if ( null === $post_id )
                    $post_id = get_the_ID();
                else
                    $id      = $post_id;

                $commenter       = wp_get_current_commenter();
                $user            = wp_get_current_user();
                $user_identity   = $user->exists() ? $user->display_name : '';


                $req         = get_option( 'require_name_email' );
                $aria_req    = ( $req ? " aria-required='true'" : '' );

                $fields = array(
                    'author' => '<div class="row"><div class="col-lg-6"><div class="leave-comments-input"><input placeholder="'.  esc_attr__('Your Name', 'nextdestina').'" id="author" name="author" class="cmn-input" type="text" value="' . esc_attr( $commenter[ 'comment_author' ] ) . '" size="30"' . $aria_req . ' /></div></div>',
                    'email'  => '<div class="col-lg-6"><div class="leave-comments-input"><input placeholder="'.  esc_attr__('Your Email', 'nextdestina').'" id="email" name="email" class="cmn-input" type="email" value="' . esc_attr( $commenter[ 'comment_author_email' ] ) . '" size="30"' . $aria_req . ' /></div></div>',
                    'url'    => '<div class="col-lg-6"><div class="leave-comments-input"><input placeholder="'.  esc_attr__('Your Website', 'nextdestina').'" id="url" name="url" class="cmn-input" type="url" value="' . esc_attr( $commenter[ 'comment_author_url' ] ) . '" size="30" /></div></div></div>'
                );

                if ( is_user_logged_in() ) {
                    $cl = 'loginformuser';
                } else {
                    $cl = '';
                }
                $defaults = [
                    'fields'             => $fields,
                    'comment_field'      => '<textarea placeholder="'.  esc_attr__('Write your Message here', 'nextdestina').'" name="comment" cols="45" rows="8" aria-required="true"></textarea>',
                    'submit_button'    => '<button class="btn-1" type="submit">' . esc_html__( 'Post Comment', 'nextdestina' ) . ' </button>',
                    /** This filter is documented in wp-includes/link-template.php */
                    'must_log_in'        => '
                        <p class="must-log-in">
                        '.esc_html__('You must be','nextdestina').' <a href="'.esc_url(wp_login_url( apply_filters( 'the_permalink', get_permalink( $post_id ) ) )).'">'.esc_html__('logged in','nextdestina').'</a> '.esc_html__('to post a comment.','nextdestina').'
                        </p>',
                    /** This filter is documented in wp-includes/link-template.php */
                    'logged_in_as'       => '
                        <p class="logged-in-as">
                        '.esc_html__('Logged in as','nextdestina').' <a href="'.esc_url(get_edit_user_link()).'">'.esc_html($user_identity).'</a>. <a href="'.esc_url(wp_logout_url( apply_filters( 'the_permalink', get_permalink( $post_id ) ) )).'" title="'.esc_attr__('Log out of this account','nextdestina').'">'.esc_html__('Log out?','nextdestina').'</a>
                        </p>',
                    'id_form'            => 'commentform',
                    'id_submit'          => 'submit',
                    'class_submit'       => 'btn-1',
                    'title_reply'        => esc_html__( 'Leave a Comment', 'nextdestina' ),
                    'title_reply_to'     => __( 'Leave a Reply to %s', 'nextdestina' ),
                    'cancel_reply_link'  => esc_html__( 'Cancel reply', 'nextdestina' ),
                    'label_submit'       => esc_html__( 'Post Comment', 'nextdestina' ),
                    'format'             => 'xhtml',
                ];

                comment_form( $defaults );
                ?>
            </div><!--form-->
        </div>
    </div>

<?php endif;