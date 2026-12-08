<?php
/**
 * inc/author-panel.php: the writer's own note at the end of a guest article (3.0.282).
 *
 * Some reprinted articles close with a line about their author ("Karen
 * Armstrong is the author of ..."). On a guest article that line is drawn as
 * a panel after the text. Nothing is written or moved from elsewhere: the
 * panel is the paragraph already in the article, and articles without such a
 * line show no panel.
 *
 * @package Bismika_Allahuma
 * @since   3.0.282
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'the_content', static function ( $html ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || false !== strpos( $html, 'bismika-bio' ) ) {
		return $html;
	}
	$names = function_exists( 'bismika_byline_names' ) ? bismika_byline_names() : array();
	$guest = array_filter( $names, static function ( $n ) {
		return ! in_array( $n, array( 'Mohd Elfie Nieshaem Juferi', 'Bismika Allahuma Team' ), true );
	} );
	if ( ! $guest || ! preg_match_all( '#<p\b[^>]*>(.*?)</p>#is', $html, $m, PREG_OFFSET_CAPTURE | PREG_SET_ORDER ) ) {
		return $html;
	}
	$tail = array_slice( $m, -3 );
	foreach ( array_reverse( $tail ) as $hit ) {
		$text = trim( html_entity_decode( wp_strip_all_tags( $hit[1][0] ), ENT_QUOTES, 'UTF-8' ) );
		if ( '' === $text || str_word_count( $text ) > 70 ) {
			continue;
		}
		$is_bio = preg_match( '#^(?:The (?:writer|author) is\b|Professor of\b|Ph\.?D\b)#u', $text );
		foreach ( $guest as $name ) {
			$parts = preg_split( '#\s+#', trim( $name ) );
			$last  = strtolower( (string) end( $parts ) );
			if ( ! $is_bio && '' !== $last && preg_match( '#^(?:(?:Dr|Prof|Professor|Sheikh|Imam)\.?\s+)?(?:[\w.\'’-]+\s+){0,3}' . preg_quote( $last, '#' ) . '\s+(?:is|was)\b#iu', $text ) ) {
				$is_bio = true;
			}
		}
		if ( ! $is_bio ) {
			continue;
		}
		$panel = '<aside class="bismika-bio" aria-label="' . esc_attr__( 'The writer', 'bismika' ) . '">' . $hit[0][0] . '</aside>';
		return substr_replace( $html, $panel, $hit[0][1], strlen( $hit[0][0] ) );
	}
	return $html;
}, 30 );

add_action( 'wp_enqueue_scripts', static function () {
	if ( is_singular( 'post' ) ) {
		wp_add_inline_style( 'bismika-single', '.bismika-bio{margin:2.5rem 0 1rem;padding:1rem 1.25rem;border-top:2px solid var(--wp--preset--color--accent-1,#8a6d1d);background:rgba(128,128,128,.07);font-size:.9em;line-height:1.55}.bismika-bio p{margin:0}.bismika-bio::before{content:"' . esc_js( __( 'The writer', 'bismika' ) ) . '";display:block;font-size:.75em;letter-spacing:.08em;text-transform:uppercase;opacity:.65;margin-bottom:.35rem}' );
	}
}, 27 );
