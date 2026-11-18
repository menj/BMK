<?php
/**
 * Title: Discussion
 * Slug: bismika/comments
 * Categories: bismika
 * Description: Comment cards with initials and threaded replies beside the comment form.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$policy = (string) bismika_opt( 'bismika_comment_policy_url' );
?>
<!-- wp:comments {"className":"bismika-discussion"} -->
<div class="wp-block-comments bismika-discussion">
<!-- wp:group {"className":"bismika-discussion__head","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-discussion__head">
<!-- wp:heading {"className":"bismika-discussion__title"} --><h2 class="wp-block-heading bismika-discussion__title"><?php esc_html_e( 'Discussion', 'bismika' ); ?></h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"bismika-count-pill","metadata":{"bindings":{"content":{"source":"bismika/post","args":{"key":"comments_count"}}}}} --><p class="bismika-count-pill"></p><!-- /wp:paragraph -->
<?php if ( $policy ) : ?>
<!-- wp:paragraph {"className":"bismika-discussion__policy"} --><p class="bismika-discussion__policy"><a href="<?php echo esc_url( $policy ); ?>"><?php esc_html_e( 'Read the comment policy', 'bismika' ); ?></a></p><!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-discussion__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-discussion__grid">
<!-- wp:group {"className":"bismika-discussion__thread","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-discussion__thread">
<!-- wp:comment-template {"className":"bismika-comments"} -->
<!-- wp:group {"className":"bismika-comment","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-comment">
<!-- wp:group {"className":"bismika-comment__head","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group bismika-comment__head">
<!-- wp:avatar {"size":44,"className":"bismika-comment__avatar"} /-->
<!-- wp:group {"className":"bismika-comment__who","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-comment__who"><!-- wp:comment-author-name {"className":"bismika-comment__name"} /--><!-- wp:comment-date {"className":"bismika-comment__date"} /--></div>
<!-- /wp:group -->
<!-- wp:comment-reply-link {"className":"bismika-comment__reply"} /-->
</div>
<!-- /wp:group -->
<!-- wp:comment-content {"className":"bismika-comment__text"} /-->
<!-- wp:comment-edit-link {"className":"bismika-comment__edit"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:comment-template -->
<!-- wp:comments-pagination {"className":"bismika-comments-nav","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:comments-pagination-previous {"label":"<?php esc_attr_e( 'Older comments', 'bismika' ); ?>"} /-->
<!-- wp:comments-pagination-next {"label":"<?php esc_attr_e( 'Newer comments', 'bismika' ); ?>"} /-->
<!-- /wp:comments-pagination -->
<!-- wp:group {"className":"bismika-note","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-note"><!-- wp:paragraph {"className":"bismika-kicker"} --><p class="bismika-kicker"><?php esc_html_e( 'Before you comment', 'bismika' ); ?></p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><?php echo esc_html( bismika_opt( 'bismika_comment_note' ) ); ?></p><!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:post-comments-form {"className":"bismika-comment-form"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:comments -->
