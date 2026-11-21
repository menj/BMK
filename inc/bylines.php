<?php
/**
 * inc/bylines.php: the writer's name on each article (3.0.1).
 *
 * Articles on this site are posted from one account; the writer is named in
 * the article's "guest-author" field (or "BS_guest_author_name", from the
 * plugin the site used before). The byline block, the_author() and the
 * author name WordPress gives to feeds and templates show that name; an
 * article without one keeps the account's display name.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/**
 * The writer named on an article, or '' when none is set.
 *
 * @param int|WP_Post|null $post Post, ID, or the current post.
 * @return string
 */
function bismika_byline_name( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	foreach ( array( 'guest-author', 'BS_guest_author_name' ) as $key ) {
		$name = trim( wp_strip_all_tags( (string) get_post_meta( $post->ID, $key, true ) ) );
		if ( '' !== $name ) {
			return $name;
		}
	}
	return '';
}

/* The byline block: core reads the account's display name, so its text is replaced. */
add_filter( 'render_block_core/post-author-name', static function ( $html, $block, $instance ) {
	$id   = isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : get_the_ID();
	$name = bismika_byline_name( $id );
	if ( '' === $name || '' === (string) $html ) {
		return $html;
	}
	$done = false;
	$out  = preg_replace_callback( '#(<a\b[^>]*>)(.*?)(</a>)#s', static function ( $m ) use ( $name, &$done ) {
		$done = true;
		return $m[1] . esc_html( $name ) . $m[3];
	}, $html, 1 );
	if ( ! $done ) {
		$out = preg_replace( '#(<div\b[^>]*>)(.*?)(</div>\s*)$#s', '$1' . str_replace( '$', '\$', esc_html( $name ) ) . '$3', $html, 1 );
	}
	return $out;
}, 10, 3 );

/* the_author() and get_the_author(), inside the loop and on single articles. */
add_filter( 'the_author', static function ( $name ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $name;
	}
	$guest = bismika_byline_name();
	return '' !== $guest ? $guest : $name;
} );
