<?php
/**
 * Graphic pictures, shown only when the reader asks.
 *
 * A set from inc/data/graphic-media.json stands under the paragraph it
 * illustrates, closed, with a content warning. Nothing is loaded or played
 * until the reader opens an item (assets/js/graphic-media.js); closing it stops
 * the footage. It is drawn as the page is shown, so the stored article is
 * unchanged. The pictures stay out of print, search snippets and social cards.
 *
 * @package Bismika_Allahuma
 * @since   3.0.399
 */

defined( 'ABSPATH' ) || exit;

/** The sets, by name. */
function bismika_graphic_sets() {
	static $sets = null;
	if ( null === $sets ) {
		$file = BISMIKA_DIR . '/inc/data/graphic-media.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$sets = (array) ( $data['sets'] ?? array() );
	}
	return $sets;
}

/**
 * The set for an article or a response index, or null.
 *
 * @param string $kind "posts" or "series".
 * @param string $key  Slug or index key.
 */
function bismika_graphic_set( $kind, $key ) {
	foreach ( bismika_graphic_sets() as $set ) {
		if ( in_array( $key, (array) ( $set[ $kind ] ?? array() ), true ) ) {
			return $set;
		}
	}
	return null;
}

/** A set's HTML. */
function bismika_graphic_html( array $set ) {
	$base = BISMIKA_URI . '/assets/images/graphic/';
	$out  = '<aside class="bismika-graphic" aria-label="' . esc_attr__( 'Graphic pictures', 'bismika' ) . '" data-nosnippet>';
	$out .= '<p class="bismika-graphic__warning"><strong>' . esc_html__( 'Content warning', 'bismika' ) . '</strong> ' . esc_html( $set['warning'] ) . '</p>';
	foreach ( (array) $set['items'] as $item ) {
		$out .= '<details class="bismika-graphic__item" data-webp="' . esc_url( $base . $item['webp'] ) . '" data-fallback="' . esc_url( $base . $item['fallback'] ) . '" data-alt="' . esc_attr( $item['alt'] ) . '" data-width="' . (int) $item['width'] . '" data-height="' . (int) $item['height'] . '">';
		$out .= '<summary class="bismika-graphic__button"><span class="bismika-graphic__show">' . esc_html( $item['show'] ) . '</span><span class="bismika-graphic__hide">' . esc_html( $item['hide'] ) . '</span></summary>';
		$out .= '<figure class="bismika-graphic__figure"><div class="bismika-graphic__frame" style="--bm-graphic-width:' . (int) $item['width'] . 'px;aspect-ratio:' . (int) $item['width'] . '/' . (int) $item['height'] . '"><noscript><a href="' . esc_url( $base . $item['fallback'] ) . '" rel="nofollow">' . esc_html( $item['show'] ) . '</a></noscript></div>';
		$out .= '<figcaption>' . esc_html( $item['caption'] ) . '</figcaption></figure></details>';
	}
	return $out . '</aside>';
}

/** Whether the page being shown carries a set. */
function bismika_graphic_here() {
	if ( ! is_singular() ) {
		return false;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return false;
	}
	if ( 'post' === $post->post_type ) {
		return (bool) bismika_graphic_set( 'posts', $post->post_name );
	}
	return (bool) ( preg_match( '~\[bismika_series\s+key="([^"]+)"~', $post->post_content, $m ) && bismika_graphic_set( 'series', $m[1] ) );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( bismika_graphic_here() ) {
		bismika_style( 'graphic-media', 'graphic-media.css', array( 'bismika-single' ) );
		wp_enqueue_script( 'bismika-graphic-media', BISMIKA_URI . '/assets/js/graphic-media.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}, 30 );

/* Before the pull quote (24) and the advertisements (25), which find their own places. */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$post = get_post();
	$set  = $post && get_queried_object_id() === $post->ID && ! post_password_required( $post ) ? bismika_graphic_set( 'posts', $post->post_name ) : null;
	if ( ! $set || ! preg_match_all( '~<p\b[^>]*>.*?</p>~s', $content, $m, PREG_OFFSET_CAPTURE ) ) {
		return $content;
	}
	foreach ( $m[0] as $p ) {
		if ( 0 === strpos( trim( wp_strip_all_tags( $p[0] ) ), $set['after'] ) ) {
			return substr_replace( $content, bismika_graphic_html( $set ), $p[1] + strlen( $p[0] ), 0 );
		}
	}
	return $content;
}, 23 );
