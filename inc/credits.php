<?php
/**
 * inc/credits.php: credit and byline lines at the head of an article (3.0.162).
 *
 * Reprinted articles open with lines such as "Chapter 10 of ..., Compiled by
 * ...", "Review taken from ...", "Translated by ..." or just the author's
 * name in bold. They sat among the prose, took the drop cap and showed in
 * three different ways. They are gathered into one block under the title,
 * set small with a gold rule, and the drop cap passes over them.
 *
 * @package Bismika
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a paragraph is a credit or byline line rather than prose.
 *
 * @param string $inner The paragraph's HTML.
 * @return bool
 */
function bismika_is_credit_line( $inner ) {
	$text = trim( html_entity_decode( wp_strip_all_tags( $inner ), ENT_QUOTES, 'UTF-8' ) );
	if ( '' === $text ) {
		return false;
	}
	if ( preg_match( '#^(?:Review taken from|Chapter\s+\d+\s+of\b|Compiled by|Translated by|Adapted from|Edited by|Taken from|Excerpts?\s+from|Excerpted from|Written by|Source:|Originally\s+(?:published|appeared)|Courtesy of|Reproduced from|By\s+[A-Z]|Author.s note\b|The following (?:extract|is a (?:video )?lecture)|From a tape lecture)#u', $text )
		|| ( preg_match( '#\b(?:Compiled|Edited|Translated) by\b#u', $text ) && str_word_count( $text ) < 40 ) ) {
		return true;
	}
	/* A line made wholly of bold and italic runs, short, that is no label or list marker: the author's name. */
	if ( preg_match( '#^<(em|i|strong|b)\b#i', trim( $inner ) )
		&& '' === trim( wp_strip_all_tags( preg_replace( '#<(em|i|strong|b)\b[^>]*>.*?</\1>#is', '', $inner ) ), " \t\n\r\0\x0B.,;:\xc2\xa0" )
		&& str_word_count( $text ) <= 20
		&& ! preg_match( '#[:;?]\s*$#', $text )
		&& ! preg_match( '#^(?:\(?[IVXLC]+[.)]|\d+[.)]|\(\w+\)|As-salaam|Question\b)#iu', $text )
		&& ! ( strtoupper( $text ) === $text && str_word_count( $text ) < 3 ) ) {
		return true;
	}
	return false;
}

/** The writers named in the Writer field of the article being drawn, lower case. */
function bismika_credit_names() {
	$meta = defined( 'BISMIKA_AUTHOR_META' ) ? (string) get_post_meta( (int) get_the_ID(), BISMIKA_AUTHOR_META, true ) : '';
	return array_filter( array_map( static function ( $n ) {
		return strtolower( trim( $n ) );
	}, explode( ',', str_replace( array( ' & ', ' and ' ), ', ', $meta ) ) ) );
}

/**
 * Gather the credit lines at the head of the article into one block.
 *
 * @param string $html Article HTML.
 * @return string
 */
function bismika_credit_block( $html ) {
	$pos   = 0;
	$lines = array();
	$re    = '#\G(?:\s|<!--.*?-->)*(<div\b[^>]*class="[^"]*\bauthor\b[^"]*"[^>]*>(.*?)</div>|<p\b[^>]*>(.*?)</p>)#is';
	while ( count( $lines ) < 6 && preg_match( $re, $html, $m, PREG_OFFSET_CAPTURE, $pos ) ) {
		$inner = '' !== $m[2][0] ? $m[2][0] : $m[3][0];
		if ( '' === trim( wp_strip_all_tags( $inner ) ) ) {
			$pos = $m[0][1] + strlen( $m[0][0] );
			continue;
		}
		if ( '' === $m[2][0] && ! bismika_is_credit_line( $inner ) ) {
			break;
		}
		$author = function_exists( 'bismika_credit_names' ) ? bismika_credit_names() : array();
		$plain  = strtolower( trim( preg_replace( '#\s+#', ' ', str_replace( array( ' & ', ' and ' ), ', ', html_entity_decode( wp_strip_all_tags( $inner ), ENT_QUOTES, 'UTF-8' ) ) ) ) );
		$names  = array_filter( array_map( 'trim', explode( ',', $plain ) ) );
		if ( $author && $names && ! array_diff( $names, $author ) ) {
			$pos = $m[0][1] + strlen( $m[0][0] );
			continue; /* The name is in the Writer field and shows in the byline. */
		}
		$lines[] = '<p class="bismika-credit__line">' . trim( $inner ) . '</p>';
		$pos     = $m[0][1] + strlen( $m[0][0] );
	}
	if ( ! $lines ) {
		return $html;
	}
	return '<div class="bismika-credit" role="note">' . implode( '', $lines ) . '</div>' . substr( $html, $pos );
}

add_filter( 'the_content', static function ( $html ) {
	if ( ! is_singular( 'post' ) || is_feed() || false !== strpos( $html, 'bismika-credit' ) ) {
		return $html;
	}
	return bismika_credit_block( ltrim( $html ) );
}, 14 );
