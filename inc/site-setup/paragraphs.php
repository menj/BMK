<?php
/**
 * inc/site-setup/paragraphs.php: paragraphs of more than 120 words (3.0.168).
 *
 * Rank Math flags a paragraph over 120 words, and a long block is hard to
 * read. A longer one is cut at a sentence end near its middle, so that both
 * halves are at least 25 words, again until none is over the limit. The
 * words are not changed, only the paragraph break added. A cut is never made
 * inside a tag or a note ("<footnote>" or "{{ }}") or after an abbreviation
 * or an initial; a note marker (the sup after a sentence end) is carried with its sentence (3.0.274). Lists, tables and headings are not paragraphs and are not
 * touched; a long paragraph inside a quotation becomes two paragraphs of it.
 *
 * @package Bismika
 */

defined( 'ABSPATH' ) || exit;

/** Words in the text of a piece of HTML. */
function bismika_para_words( $html ) {
	$t = preg_replace( '#<footnote>.*?</footnote>|\{\{.*?\}\}#s', ' ', $html );
	$t = html_entity_decode( strip_tags( $t ), ENT_QUOTES, 'UTF-8' );
	return preg_match_all( '/\S+/u', $t );
}

/**
 * Cut one paragraph's HTML into pieces of 120 words or fewer where it can.
 *
 * @param string $inner Paragraph inner HTML.
 * @param int    $limit Longest piece allowed.
 * @return string[] Pieces (one if it cannot be cut).
 */
function bismika_para_split( $inner, $limit = 120 ) {
	$total = bismika_para_words( $inner );
	if ( $total <= $limit ) {
		return array( $inner );
	}
	/* Mask tags and notes so a full stop inside one is never taken for a sentence end. */
	$mask = array();
	$m    = preg_replace_callback( '#<footnote>.*?</footnote>|\{\{.*?\}\}|<sup\b[^>]*>.*?</sup>|<[^>]*>#s', static function ( $x ) use ( &$mask ) {
		$mask[] = $x[0];
		return "\x02" . ( count( $mask ) - 1 ) . "\x03";
	}, $inner );
	$abbr  = '(?:Dr|Mr|Mrs|Ms|St|Sr|Jr|Prof|Fr|Rev|Gen|Col|vs|No|Nos|Vol|vol|pp|p|ch|v|vv|cf|ibid|ca|c|Ed|ed|eds|trans|tr|fol|ff|etc|viz|Lk|Mt|Mk|Jn|Ps|Gen|Ex|Dt|Is|Jer|Ezek|Dan|Hos|Rom|Cor|Gal|Eph|Phil|Col|Thess|Tim|Heb|Pet|Rev)';
	$best = null;
	$mid  = $total / 2;
	if ( preg_match_all( '#(?:(?<![A-Z])|(?<=CE)|(?<=AH))([.?!])((?:["\x{201D}\x{2019}\')\]]|\x02\d+\x03)*)(\s+)(?=["\x{201C}\x{2018}\(\[]?(?:\x02\d+\x03)*[A-Z0-9])#u', $m, $hits, PREG_OFFSET_CAPTURE | PREG_SET_ORDER ) ) {
		foreach ( $hits as $h ) {
			$cut    = $h[3][1];
			$before = substr( $m, 0, $h[1][1] );
			if ( '.' === $h[1][0] && preg_match( '#(?:^|[\s(\[\x{201C}"])' . $abbr . '$#u', $before ) ) {
				continue;
			}
			if ( '.' === $h[1][0] && preg_match( '#(?:^|[\s(])[A-Za-z]$#u', $before ) ) {
				continue; /* an initial or "e" of "e.g." */
			}
			$left  = preg_replace_callback( '#\x02(\d+)\x03#', static function ( $y ) use ( $mask ) {
				return $mask[ (int) $y[1] ];
			}, substr( $m, 0, $cut ) );
			$lw    = bismika_para_words( $left );
			$rw    = $total - $lw;
			if ( $lw < 25 || $rw < 25 ) {
				continue;
			}
			$gap = abs( $lw - $mid );
			if ( null === $best || $gap < $best[0] ) {
				$best = array( $gap, $cut );
			}
		}
	}
	if ( ! $best ) {
		return array( $inner );
	}
	$un = static function ( $s ) use ( $mask ) {
		return preg_replace_callback( '#\x02(\d+)\x03#', static function ( $y ) use ( $mask ) {
			return $mask[ (int) $y[1] ];
		}, $s );
	};
	$left  = rtrim( $un( substr( $m, 0, $best[1] ) ) );
	$right = ltrim( $un( substr( $m, $best[1] ) ) );
	return array_merge( bismika_para_split( $left, $limit ), bismika_para_split( $right, $limit ) );
}

/**
 * The article's paragraphs, cut where over the limit: block paragraphs and
 * the plain paragraphs of an older article.
 *
 * @param string $html Post content.
 * @return string
 */
function bismika_split_long_paragraphs( $html ) {
	/* 3.0.274: a paragraph block with attributes (a lead set large) is cut too, each piece keeping them. */
	$html = preg_replace_callback( '~<!-- wp:paragraph( \{[^}]*\})? -->\n<p( [^>]*)?>(.*?)</p>\n<!-- /wp:paragraph -->~s', static function ( $m ) {
		$pieces = bismika_para_split( $m[3] );
		if ( count( $pieces ) < 2 ) {
			return $m[0];
		}
		$out = array();
		foreach ( $pieces as $p ) {
			$out[] = '<!-- wp:paragraph' . $m[1] . " -->\n<p" . $m[2] . '>' . $p . "</p>\n<!-- /wp:paragraph -->";
		}
		return implode( "\n\n", $out );
	}, $html );
	/* Plain paragraphs: chunks between blank lines that start with text or an inline tag. */
	$parts = preg_split( '~(\r?\n\s*\r?\n)~', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $k => $part ) {
		if ( $k % 2 || '' === trim( $part ) || preg_match( '~^\s*<(?:p|div|ul|ol|li|h[1-6]|blockquote|figure|table|hr|section|img|pre|aside|nav|details|form|iframe|script|style)\b|<!--|^\s*\[|^\s*&lt;~i', $part ) ) {
			continue;
		}
		$pieces = bismika_para_split( $part );
		if ( count( $pieces ) > 1 ) {
			$parts[ $k ] = implode( "\n\n", $pieces );
		}
	}
	return implode( '', $parts );
}
