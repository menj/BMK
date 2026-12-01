<?php
/**
 * inc/footnotes/hand-notes.php: notes numbered by hand (3.0.162).
 *
 * Some reprinted chapters carry their notes as plain numbered paragraphs at
 * the foot ("382 as-Suyootee, vol. 1, p. 45.") with the same bare number
 * typed into the text ("... in seven ahruf. 382 Some of these ..."). Those
 * numbers are turned into the theme's own notes, so every article's notes
 * look the same. A hand-typed superscript number placed right before a note
 * is dropped: the note supplies the number.
 *
 * Nothing is changed unless every number in the run of notes is found in the
 * text, in order. Priority 11: after wpautop, before footnotes.php (12).
 *
 * @package Bismika
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param string $html Article HTML (paragraphs as <p>…</p>).
 * @return string
 */
function bismika_handnotes_convert( $html ) {
	/* A typed superscript number right before a note: the note numbers itself. */
	$html = preg_replace( '#<sup[^>]*>\s*\[?\d{1,3}\]?\s*</sup>((?:\s|</?(?:strong|em|b|i)>)*)(?=<footnote>)#i', '$1', $html );
	if ( false !== strpos( $html, '<footnote' ) || false !== strpos( $html, '{{' ) || false !== strpos( $html, 'wp:footnotes' ) ) {
		return $html;
	}
	if ( ! preg_match_all( '#<p(?:\s[^>]*)?>(.*?)</p>#is', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	$run = array();
	for ( $i = count( $m[0] ) - 1; $i >= 0; $i-- ) {
		$t = trim( html_entity_decode( strip_tags( $m[1][ $i ][0] ), ENT_QUOTES, 'UTF-8' ) );
		if ( '' === $t || '[cite]' === $t ) {
			if ( $run ) {
				break;
			}
			continue;
		}
		if ( ! preg_match( '#^(\d{1,3})\s+\S#u', $t, $mm ) ) {
			break;
		}
		$n = (int) $mm[1];
		if ( $run && $n !== $run[0]['n'] - 1 ) {
			break;
		}
		array_unshift( $run, array( 'i' => $i, 'n' => $n ) );
	}
	if ( count( $run ) < 5 ) {
		return $html;
	}
	$start = $m[0][ $run[0]['i'] ][1];
	/* The line that headed the list of notes goes with them. */
	if ( $run[0]['i'] > 0 && preg_match( '#^(?:Notes(?: and References)?|References|Footnotes|Endnotes)[\s.:]*$#i', trim( html_entity_decode( strip_tags( $m[1][ $run[0]['i'] - 1 ][0] ), ENT_QUOTES, 'UTF-8' ) ) ) ) {
		$start = $m[0][ $run[0]['i'] - 1 ][1];
	}
	$body = substr( $html, 0, $start );
	/* Each number, in order, as a bare figure after the sentence it belongs to. */
	$marks = array();
	$from  = 0;
	$gaps  = 0;
	foreach ( $run as $r ) {
		$re    = '#(?<=[^\d\s>])([ \t\x{00a0}]*)(?<!\d)' . $r['n'] . '(?!\d)(?=[\s<"\x{0027}\x{201D}\x{2019})\]]|$)#u';
		$found = false;
		$off   = $from;
		while ( preg_match( $re, $body, $x, PREG_OFFSET_CAPTURE, $off ) ) {
			$at     = $x[0][1];
			$before = substr( $body, max( 0, $at - 8 ), 8 );
			if ( preg_match( '#(?:\bpp?\.|\bno\.|\bvol\.|\bv\.|\#|\bch\.|\bsura|\bverse|\bAH|\bA\.H\.)\s*$#i', $before ) || preg_match( '#\d[,.]$#', substr( $body, max( 0, $at - 2 ), 2 ) ) ) {
				$off = $at + 1;
				continue;
			}
			$found = array( $at, strlen( $x[0][0] ) );
			break;
		}
		if ( ! $found ) {
			/* A figure the source never printed in the text: its note joins the one before. */
			if ( ! $marks || ++$gaps > 3 ) {
				return $html;
			}
			$marks[] = null;
			continue;
		}
		$marks[] = $found;
		$from    = $found[0] + $found[1];
	}
	/* A last figure whose note the source dropped goes too. */
	$next = $run[ count( $run ) - 1 ]['n'] + 1;
	if ( preg_match( '#(?<=[^\d\s>])[ \t\x{00a0}]*(?<!\d)' . $next . '(?!\d)(?=\s*(?:</p>|$))#u', $body, $x, PREG_OFFSET_CAPTURE, $from ) ) {
		$drop = array( $x[0][1], strlen( $x[0][0] ) );
	}
	/* Build the notes, then swap the numbers for them, last first. */
	$notes = array();
	foreach ( $run as $k => $r ) {
		$inner       = $m[1][ $r['i'] ][0];
		$notes[ $k ] = trim( preg_replace( '#^\s*(?:<[^>]+>\s*)*' . $r['n'] . '\s*#', '', $inner, 1 ) );
		if ( '' === trim( strip_tags( $notes[ $k ] ) ) ) {
			return $html;
		}
	}
	if ( ! empty( $drop ) ) {
		$body = substr_replace( $body, '', $drop[0], $drop[1] );
	}
	for ( $k = count( $marks ) - 1; $k > 0; $k-- ) {
		if ( null === $marks[ $k ] ) {
			$j = $k - 1;
			while ( $j > 0 && null === $marks[ $j ] ) {
				$j--;
			}
			$notes[ $j ] .= ' ' . $notes[ $k ];
		}
	}
	for ( $k = count( $marks ) - 1; $k >= 0; $k-- ) {
		if ( null === $marks[ $k ] ) {
			continue;
		}
		$body = substr_replace( $body, '<footnote>' . $notes[ $k ] . '</footnote>', $marks[ $k ][0], $marks[ $k ][1] );
	}
	$tail = substr( $html, $m[0][ end( $run )['i'] ][1] + strlen( $m[0][ end( $run )['i'] ][0] ) );
	return rtrim( $body ) . ( '' !== trim( strip_tags( $tail ) ) ? "\n" . ltrim( preg_replace( '#^(?:\s*<p>\s*</p>)*#i', '', $tail ) ) : '' );
}

/**
 * A "}}" with no "{{" before it (a note closed twice by the writer) shows on
 * the page as two stray braces. It is dropped; text inside tags, comments and
 * code is left alone.
 *
 * @param string $html Article HTML.
 * @return string
 */
function bismika_stray_note_closers( $html ) {
	if ( false === strpos( $html, '}}' ) || false === strpos( $html, '{{' ) ) {
		return $html;
	}
	$parts = preg_split( '#(<!--.*?-->|<(?:script|style|pre|code)\b.*?</(?:script|style|pre|code)>|<[^>]+>)#s', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$depth = 0;
	foreach ( $parts as $k => $p ) {
		if ( '' === $p || '<' === $p[0] ) {
			continue;
		}
		$parts[ $k ] = preg_replace_callback( '#\{\{|\}\}#', static function ( $x ) use ( &$depth ) {
			if ( '{{' === $x[0] ) {
				$depth++;
				return $x[0];
			}
			if ( $depth > 0 ) {
				$depth--;
				return $x[0];
			}
			return '';
		}, $p );
	}
	return implode( '', $parts );
}

/**
 * Notes set in small <ul> blocks after the quotations ("[1] i.e., throughout
 * the book ..."), with "[1]" in the text and numbering that starts again
 * (Arnold, "Jihad"). Each "[n]" in the text takes the next note, in order,
 * when the counts are equal; the blocks are removed.
 *
 * @param string $html Article HTML.
 * @return string
 */
function bismika_ul_notes( $html ) {
	if ( false !== strpos( $html, '<footnote' ) || false !== strpos( $html, '{{' ) || ! preg_match_all( '#<ul>\s*(?:<p[^>]*>\s*)?(\[\d{1,2}\].*?)</ul>#is', $html, $blocks ) ) {
		return $html;
	}
	$notes = array();
	foreach ( $blocks[1] as $inner ) {
		$inner = preg_replace( '#</?p\b[^>]*>#i', "\n", $inner );
		$parts = preg_split( '#(?:^|\n|<br\s*/?>)\s*\[\d{1,2}\]\s*#', $inner );
		foreach ( $parts as $part ) {
			$part = trim( preg_replace( '#\s*(?:<br\s*/?>|\n)+\s*#', ' ', $part ) );
			if ( '' !== $part ) {
				$notes[] = $part;
			}
		}
	}
	$without = preg_replace( '#<ul>\s*(?:<p[^>]*>\s*)?\[\d{1,2}\].*?</ul>(?:\s*</p>)?#is', "\x01", $html );
	if ( ! $notes || ! preg_match_all( '#\[(\d{1,2})\]#', $without, $marks ) || count( $marks[0] ) !== count( $notes ) ) {
		return $html;
	}
	$k       = 0;
	$without = preg_replace_callback( '#\[(\d{1,2})\]#', static function () use ( &$k, $notes ) {
		return '<footnote>' . $notes[ $k++ ] . '</footnote>';
	}, $without );
	return preg_replace( '#\s*\x01\s*#', "\n", $without );
}

/**
 * The page numbers of a reprinted book, set as a rule and a bold "[446]" in
 * the middle of the running text, become a small marginal page mark.
 *
 * @param string $html Article HTML.
 * @return string
 */
function bismika_page_marks( $html ) {
	return preg_replace( '#(?:<hr\s*/?>\s*)?<p>\s*<strong>\s*\[(\d{2,4})\]\s*</strong>\s*</p>#i', '<p class="bismika-pagemark" aria-label="Page $1"><span>$1</span></p>', $html );
}

add_filter( 'the_content', static function ( $html ) {
	if ( ! is_singular( 'post' ) || is_feed() || ! bismika_fn_on() ) {
		return $html;
	}
	return bismika_handnotes_convert( bismika_ul_notes( bismika_page_marks( bismika_stray_note_closers( $html ) ) ) );
}, 11 );
