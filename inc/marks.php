<?php
/**
 * inc/marks.php: the key line of an article, marked where it stands.
 *
 * An article with a <mark> of its own keeps its own. In any other, the
 * sentence chosen for its pull quote (inc/data/pull-quotes.json) is marked
 * as the page is shown, or only its key phrase when the sentence is long.
 * The stored article, guest articles included, is never changed, and an
 * article with no chosen sentence shows no mark.
 *
 * Styles: "Marked words" in assets/css/article.css.
 *
 * @package Bismika_Allahuma
 * @since   3.0.402
 */

defined( 'ABSPATH' ) || exit;

/** A longer sentence has only its key phrase marked. */
const BISMIKA_MARK_MAX_WORDS = 22;

/** The words to mark: the whole sentence, or its key phrase when it is long. */
function bismika_mark_phrase( $sentence ) {
	$plain = str_replace( '**', '', $sentence );
	if ( count( preg_split( '/\s+/u', trim( $plain ) ) ) <= BISMIKA_MARK_MAX_WORDS ) {
		return $plain;
	}
	return preg_match( '~<strong>(.+?)</strong>~u', bismika_pullquote_emphasis( $sentence ), $m )
		? html_entity_decode( $m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' )
		: '';
}

/**
 * Wrap a phrase in <mark> inside one paragraph's HTML. Tags and note
 * numbers stay outside the marks, so the markup remains well formed.
 *
 * @return string The marked HTML, or an empty string when the phrase is not there.
 */
function bismika_mark_wrap( $html, $phrase ) {
	$needle = bismika_pullquote_key( $phrase );
	if ( '' === $needle ) {
		return '';
	}
	preg_match_all( '~<sup\b.*?</sup>|<[^>]+>|&[^;\s]{1,10};|.~isu', $html, $units );
	$units = $units[0];
	$key   = '';
	$owner = array();
	foreach ( $units as $i => $unit ) {
		if ( '<' === $unit[0] && strlen( $unit ) > 1 ) {
			continue;
		}
		$letters = bismika_pullquote_key( $unit );
		$key    .= $letters;
		for ( $n = strlen( $letters ); $n > 0; $n-- ) {
			$owner[] = $i;
		}
	}
	$at = strpos( $key, $needle );
	if ( false === $at ) {
		return '';
	}
	$first = $owner[ $at ];
	$last  = $owner[ $at + strlen( $needle ) - 1 ];
	$out   = '';
	$open  = false;
	foreach ( $units as $i => $unit ) {
		$text = $i >= $first && $i <= $last && ! ( '<' === $unit[0] && strlen( $unit ) > 1 );
		if ( $text !== $open ) {
			$out .= $text ? '<mark>' : '</mark>';
			$open = $text;
		}
		$out .= $unit;
	}
	return $out . ( $open ? '</mark>' : '' );
}

/* Just before the pull quote (24), which repeats the sentence. */
add_filter( 'the_content', 'bismika_mark_key_line', 23 );
function bismika_mark_key_line( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || false !== stripos( $content, '<mark' ) ) {
		return $content;
	}
	$post = get_post();
	if ( ! $post || get_queried_object_id() !== $post->ID || post_password_required( $post ) ) {
		return $content;
	}
	$sentence = bismika_pullquote_chosen( $post->post_name );
	$phrase   = '' === $sentence ? '' : bismika_mark_phrase( $sentence );
	if ( '' === $phrase ) {
		return $content;
	}
	$key = bismika_pullquote_key( $sentence );
	foreach ( bismika_pullquote_paragraphs( $content ) as $p ) {
		if ( $p['quote'] || false === strpos( bismika_pullquote_key( $p['text'] ), $key ) ) {
			continue;
		}
		$start  = strripos( substr( $content, 0, $p['offset'] ), '<p' );
		$length = $p['offset'] - $start;
		$marked = bismika_mark_wrap( substr( $content, $start, $length ), $phrase );
		return '' === $marked ? $content : substr_replace( $content, $marked, $start, $length );
	}
	return $content;
}
