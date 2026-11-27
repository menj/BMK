<?php
/**
 * inc/performance.php: loading order for the largest picture (3.0.99).
 *
 * PageSpeed Insights (mobile, 27 November 2026) measured a Largest Contentful
 * Paint of 11.4 s on the home page: the picture was the cover image of the
 * Opinions block, marked loading="lazy". The first cover image a page renders
 * now loads at once and with high priority.
 *
 * @package Bismika_Allahuma
 * @since   3.0.99
 */

defined( 'ABSPATH' ) || exit;

/*
 * 3.0.99: the first cover image of a page is its largest picture; it loads at
 * once and first, never lazily (PageSpeed, 27 November 2026: LCP 11.4 s on a
 * lazy cover image).
 */
add_filter( 'render_block_core/cover', static function ( $html ) {
	static $done = false;
	if ( $done || is_admin() || false === strpos( (string) $html, '<img' ) ) {
		return $html;
	}
	$done = true;
	return (string) preg_replace_callback( '~<img\b[^>]*>~', static function ( $m ) {
		$tag = str_replace( array( ' loading="lazy"', " loading='lazy'" ), '', $m[0] );
		return false === strpos( $tag, 'fetchpriority' ) ? str_replace( '<img ', '<img fetchpriority="high" ', $tag ) : $tag;
	}, (string) $html, 1 );
}, 20 );
