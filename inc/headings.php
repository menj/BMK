<?php
/**
 * inc/headings.php: one heading order in every article (3.0.162).
 *
 * The page title is the h1. In the article the first heading is an h2, a
 * subsection of it an h3 and one under that an h4, with no level skipped.
 * Archive articles open at h3 (69 of them), jump from h3 to h5, or use h5
 * and h6 for ordinary sections. The headings are re-levelled when the page
 * is drawn; the stored article is untouched. Headings inside quotations,
 * figures, boxes, lists and tables are left as they are.
 *
 * @package Bismika
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param string $html Article HTML.
 * @return string
 */
function bismika_heading_levels( $html ) {
	if ( ! preg_match_all( '#<(/?)(h[1-6]|blockquote|figure|aside|details|table|ul|ol|section|nav)\b[^>]*>#i', $html, $m, PREG_OFFSET_CAPTURE | PREG_SET_ORDER ) ) {
		return $html;
	}
	$depth   = 0;
	$heads   = array();
	$skipper = array( 'blockquote', 'figure', 'aside', 'details', 'table', 'ul', 'ol', 'section', 'nav' );
	foreach ( $m as $t ) {
		$name = strtolower( $t[2][0] );
		if ( in_array( $name, $skipper, true ) ) {
			$depth += '/' === $t[1][0] ? -1 : 1;
			$depth  = max( 0, $depth );
			continue;
		}
		if ( 0 === $depth && '' === $t[1][0] ) {
			$heads[] = array( $t[0][1], strlen( $t[0][0] ), (int) $name[1] );
		}
	}
	if ( ! $heads ) {
		return $html;
	}
	/* The level each one should have, from a stack of the levels it follows. */
	$stack = array();
	$new   = array();
	foreach ( $heads as $h ) {
		$level = $h[2];
		while ( $stack && $stack[ count( $stack ) - 1 ][0] > $level ) {
			array_pop( $stack );
		}
		if ( $stack && $stack[ count( $stack ) - 1 ][0] === $level ) {
			$to = $stack[ count( $stack ) - 1 ][1];
		} elseif ( $stack ) {
			$to      = min( $stack[ count( $stack ) - 1 ][1] + 1, 4 );
			$stack[] = array( $level, $to );
		} else {
			$to      = 2;
			$stack[] = array( $level, $to );
		}
		$new[] = $to;
	}
	/* Change the opening tags, then the closing ones, last to first. */
	for ( $i = count( $heads ) - 1; $i >= 0; $i-- ) {
		if ( $new[ $i ] === $heads[ $i ][2] ) {
			continue;
		}
		$open  = $heads[ $i ][0];
		$close = stripos( $html, '</h' . $heads[ $i ][2] . '>', $open );
		if ( false === $close ) {
			continue;
		}
		$html = substr_replace( $html, '</h' . $new[ $i ] . '>', $close, 5 );
		$html = substr_replace( $html, '<h' . $new[ $i ], $open, 3 );
	}
	return $html;
}

add_filter( 'the_content', static function ( $html ) {
	if ( ! is_singular( 'post' ) || is_feed() || ! apply_filters( 'bismika_heading_levels', true ) ) {
		return $html;
	}
	return bismika_heading_levels( $html );
}, 10 );
