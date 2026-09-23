<?php
/**
 * Comments template — classical PHP.
 * Styled to match the site's bell-mt typography and #4267b2 / #15274c palette.
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="bismika-comments-area">

    <?php if ( have_comments() ) : ?>

    <h3 class="bismika-comments-title">
        <?php
        $count = get_comments_number();
        if ( '1' === $count ) {
            printf(
                /* translators: %s: post title */
                esc_html__( 'One comment on &ldquo;%s&rdquo;', 'bismika' ),
                '<span>' . esc_html( get_the_title() ) . '</span>'
            );
        } else {
            printf(
                /* translators: 1: number of comments, 2: post title */
                esc_html__( '%1$s comments on &ldquo;%2$s&rdquo;', 'bismika' ),
                number_format_i18n( $count ),
                '<span>' . esc_html( get_the_title() ) . '</span>'
            );
        }
        ?>
    </h3>

    <ol class="bismika-comment-list">
        <?php
        wp_list_comments( [
            'style'       => 'ol',
            'short_ping'  => true,
            'avatar_size' => 48,
            'callback'    => 'bismika_comment_callback',
        ] );
        ?>
    </ol>

    <?php the_comments_pagination( [
        'prev_text' => '&larr; ' . __( 'Older comments', 'bismika' ),
        'next_text' => __( 'Newer comments', 'bismika' ) . ' &rarr;',
    ] ); ?>

    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
    <p class="bismika-no-comments"><?php esc_html_e( 'Comments are closed.', 'bismika' ); ?></p>
    <?php endif; ?>

    <?php
    comment_form( [
        'title_reply_before' => '<h3 id="reply-title" class="bismika-comment-reply-title">',
        'title_reply_after'  => '</h3>',
        'title_reply'        => __( 'Leave a comment', 'bismika' ),
        'label_submit'       => __( 'Post comment', 'bismika' ),
        'class_submit'       => 'bismika-btn bismika-btn--primary',
    ] );
    ?>

</div><!-- #comments -->
