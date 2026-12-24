<?php
/**
 * inc/footnotes/notes-merge.php: one list of notes per article, numbered in reading order (3.0.378).
 *
 * The archive's articles hold notes in several forms, and some hold two at
 * once: WordPress's Footnotes block beside {{note}}, or "[5] ..." paragraphs
 * beside <footnote>. Each form then drew its own list from 1, or its "[5]"
 * stayed plain text. Here, as a page is shown:
 *
 * - text left without paragraphs (a classic article that was given a block,
 *   for which WordPress stops making them) gets its paragraphs back;
 * - "[n]" numbers with a list of "[n] ..." paragraphs become real notes;
 * - an article with more than one form is brought to one, so its numbers run
 *   1, 2, 3 ... and each leads to its note;
 * - note numbers that stand together become one (owner's rule, 2026-12-12);
 * - an article with only the Footnotes block is checked: its list is added
 *   where the block is missing, notes nothing cites are left out, numbers
 *   follow the order of the text, and no address in the page is used twice.
 *
 * Stored articles, guest articles included, are not changed.
 *
 * @package Bismika_Allahuma
 * @since   3.0.378
 */

defined( 'ABSPATH' ) || exit;

/**
 * Paragraphs for classic text that stands beside blocks. WordPress skips
 * wpautop for a whole article once it holds one block.
 */
add_filter( 'render_block', static function ( $html, $block ) {
	if ( null !== ( $block['blockName'] ?? null ) || '' === trim( (string) $html ) ) {
		return $html;
	}
	$plain = preg_replace( '~<!--.*?-->~s', '', (string) $html );
	/* Only where a line of running text opens after a blank line: text already in paragraphs is left alone. */
	$inline = '(?:<(?:a|em|strong|b|i|u|span|sup|sub|mark|img|small|cite|q|footnote)\b[^>]*>\s*)*';
	if ( ! preg_match( '~(?:\A|\n[ \t\r]*\n)\s*' . $inline . '[^\s<]~i', $plain ) ) {
		return $html;
	}
	return wpautop( $html );
}, 5, 2 );

/** Plain words of a note, for telling whether two notes are the same. */
function bismika_notes_key( $html ) {
	return preg_replace( '~[^\p{L}\p{N}]+~u', '', mb_strtolower( html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES, 'UTF-8' ) ) );
}

/** A note's text, safe to stand inside <footnote>: no note inside a note. */
function bismika_notes_inner( $html ) {
	return trim( preg_replace( '~</?footnote>~', '', (string) $html ) );
}

/**
 * Put notes in place of "[n]" in running text; tags, links and notes already
 * there are left alone.
 *
 * @param string $html  Text.
 * @param array  $notes n => note.
 * @param array  $seen  Filled with the numbers found.
 */
function bismika_notes_place( $html, array $notes, array &$seen ) {
	$parts = preg_split( '~(<footnote>.*?</footnote>|<a\b[^>]*>.*?</a>|<(?:script|style|svg)\b.*?</(?:script|style|svg)>|<!--.*?-->|<[^>]+>)~s', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
	foreach ( $parts as $i => $p ) {
		if ( '<' === $p[0] && ! preg_match( '~^<a\b[^>]*>\s*(?:<sup[^>]*>\s*)?\[\d{1,3}\]\s*(?:</sup>\s*)?</a>$~', $p ) ) {
			continue;
		}
		$p           = '<' === $p[0] ? trim( wp_strip_all_tags( $p ) ) : $p;
		$new         = preg_replace_callback( '~[ \t]?\[(\d{1,3})\]~', static function ( $m ) use ( $notes, &$seen ) {
			$n = (int) $m[1];
			if ( ! isset( $notes[ $n ] ) ) {
				return $m[0];
			}
			$seen[ $n ] = true;
			return '<footnote>' . $notes[ $n ] . '</footnote>';
		}, $p );
		$parts[ $i ] = $new === $p ? $parts[ $i ] : $new;
	}
	return preg_replace( '~<sup\b[^>]*>\s*(<footnote>(?:(?!</footnote>).)*</footnote>)\s*</sup>~s', '$1', implode( '', $parts ) );
}

/**
 * Small lists of notes set right after a quotation, each starting again at
 * its own number: <ul> with "[1] ..." lines and no list items.
 */
function bismika_notes_local( $html ) {
	$tags = '(?:<(?:p|small|font|strong|b|em|i|span|br)\b[^>]*>\s*)*';
	if ( ! preg_match_all( '~(?:<p>\s*)?<ul\b[^>]*>\s*' . $tags . '\[\d{1,2}\](?:(?!<li\b|</ul>).)*</ul>(?:\s*</p>)?~s', $html, $lists, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	$out = '';
	$pos = 0;
	foreach ( $lists[0] as $l ) {
		$before = substr( $html, $pos, $l[1] - $pos );
		$pos    = $l[1] + strlen( $l[0] );
		$text   = strip_tags( str_replace( array( '<br />', '<br/>', '<br>' ), "\n", $l[0] ), '<em><i><a>' );
		$parts  = preg_split( '~\[(\d{1,2})\]~', $text, -1, PREG_SPLIT_DELIM_CAPTURE );
		$notes  = array();
		for ( $i = 1; $i + 1 < count( $parts ); $i += 2 ) {
			$notes[ (int) $parts[ $i ] ] = bismika_notes_inner( force_balance_tags( trim( preg_replace( '~\s+~u', ' ', $parts[ $i + 1 ] ) ) ) );
		}
		$seen = array();
		$with = bismika_notes_place( $before, $notes, $seen );
		$out .= count( $seen ) === count( $notes ) ? $with : $before . $l[0];
	}
	return $out . substr( $html, $pos );
}

/**
 * The list of "[n] ..." paragraphs at the foot of an article, whatever number
 * it starts from, becomes notes at their numbers in the text.
 */
function bismika_notes_foot( $html ) {
	$tags = '(?:<(?:a|sup|span|strong|b|em|i)\b[^>]*>\s*)*';
	if ( ! preg_match_all( '~<p\b[^>]*>\s*(' . $tags . ')\[(\d{1,3})\]~', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	/* The last run of numbers that rise by one. */
	$k   = count( $m[0] ) - 1;
	$run = array( $k );
	while ( $k > 0 && (int) $m[2][ $k - 1 ][0] === (int) $m[2][ $k ][0] - 1 ) {
		array_unshift( $run, --$k );
	}
	$start = $m[0][ $run[0] ][1];
	$body  = substr( $html, 0, $start );
	$words = '(?:Notes?(?:\s*(?:&amp;|&\#0?38;|&|and)\s*References?)?|References?|End[\s-]?notes|Foot[\s-]?notes?|Sources)';
	$head  = '~<(p|h[2-6])\b[^>]*>\s*(?:<(?:strong|b|em|span|u)\b[^>]*>\s*)*' . $words . '\s*:?\s*(?:</(?:strong|b|em|span|u)>\s*)*(?:\([^)]{0,80}\)\s*)?</\1>\s*$~i';
	$has   = preg_match( $head, $body, $h, PREG_OFFSET_CAPTURE );
	if ( ! $has && count( $run ) < 3 ) {
		return $html;
	}
	$body  = $has ? substr( $body, 0, $h[0][1] ) : $body;
	$notes = array();
	$end   = $start;
	foreach ( $run as $i => $r ) {
		$from = $m[0][ $r ][1];
		if ( isset( $run[ $i + 1 ] ) ) {
			$end = $m[0][ $run[ $i + 1 ] ][1];
		} else {
			$end = strpos( $html, '</p>', $from );
			$end = false === $end ? strlen( $html ) : $end + 4;
			/* "Lammens writes:" and the quotation after it are one note. */
			while ( preg_match( '~:\s*(?:</\w+>\s*)*</p>\s*$~', substr( $html, $from, $end - $from ) ) && preg_match( '~\G\s*<(blockquote|p)\b.*?</\1>~s', $html, $x, 0, $end ) ) {
				$end += strlen( $x[0] );
			}
		}
		$note = substr( $html, $from, $end - $from );
		$note = preg_replace( '~^(<p\b[^>]*>\s*' . $tags . ')\[\d{1,3}\]\s*~', '$1', $note );
		$note = trim( preg_replace( '~^<p\b[^>]*>(.*?)</p>~s', '$1', $note, 1 ) );
		$notes[ (int) $m[2][ $r ][0] ] = bismika_notes_inner( force_balance_tags( $note ) );
	}
	$tail = substr( $html, $end );
	$seen = array();
	bismika_notes_place( $body, $notes, $seen );
	if ( ! $seen ) {
		/* A list of sources that no number in the text cites stays a list, without the numbers. */
		return $has ? substr( $html, 0, $start ) . '<ul class="bismika-sources"><li>' . implode( '</li><li>', $notes ) . '</li></ul>' . $tail : $html;
	}
	if ( count( $seen ) < count( $notes ) * 0.6 ) {
		return $html;
	}
	/* A note no number cites: gone where the text already holds it as a note, else joined to the one before it (the first one, to the one after). */
	preg_match_all( '~<footnote>(.*?)</footnote>~s', $body, $have );
	$have = implode( '|', array_map( 'bismika_notes_key', $have[1] ) );
	$prev = null;
	foreach ( $notes as $n => $text ) {
		if ( isset( $seen[ $n ] ) ) {
			$prev = $n;
			continue;
		}
		if ( false === strpos( $have, bismika_notes_key( $text ) ) ) {
			$to           = null !== $prev ? $prev : min( array_keys( $seen ) );
			$notes[ $to ] = null !== $prev ? $notes[ $to ] . ' ' . $text : $text . ' ' . $notes[ $to ];
		}
		unset( $notes[ $n ] );
	}
	return rtrim( bismika_notes_place( $body, $notes, $seen ) ) . "\n" . $tail;
}

/** Note numbers that stand together are one number, with the notes joined. */
function bismika_notes_join( $html ) {
	if ( false !== strpos( $html, '{{ref:' ) ) {
		return $html;
	}
	$pair = '~<footnote>((?:(?!</footnote>).)*)</footnote>(?:\s|,|;|&nbsp;)*<footnote>((?:(?!</footnote>).)*)</footnote>~s';
	do {
		$html = preg_replace_callback( $pair, static function ( $m ) {
			$a = trim( $m[1] );
			$b = trim( $m[2] );
			if ( bismika_notes_key( $a ) === bismika_notes_key( $b ) ) {
				return '<footnote>' . $a . '</footnote>';
			}
			$gap = preg_match( '~[.;:,!?…][”"’\')\]]*$~u', wp_strip_all_tags( $a ) ) ? ' ' : '; ';
			return '<footnote>' . $a . $gap . $b . '</footnote>';
		}, $html, -1, $n );
	} while ( $n );
	return $html;
}

/** The notes of the Footnotes block: id => text, from its list or, where the block is missing, from the article's field. */
function bismika_notes_core( $html ) {
	$notes = array();
	if ( preg_match( '~<section class="bismika-notes"[^>]*>.*?</section>~s', $html, $s ) && preg_match_all( '~<li id="([^"]+)"[^>]*>(.*?)</li>(?=\s*(?:<li id=|</ol>))~s', $s[0], $li, PREG_SET_ORDER ) ) {
		foreach ( $li as $l ) {
			$notes[ $l[1] ] = trim( preg_replace( '~\s*<span class="bismika-fn-back-wrap">.*?</span>~s', '', $l[2] ) );
		}
	}
	foreach ( (array) json_decode( (string) get_post_meta( get_the_ID(), 'footnotes', true ), true ) as $n ) {
		if ( isset( $n['id'], $n['content'] ) && ! isset( $notes[ $n['id'] ] ) ) {
			$notes[ $n['id'] ] = (string) $n['content'];
		}
	}
	return $notes;
}

/** An article whose notes are all in the Footnotes block: list, order and addresses put right. */
function bismika_notes_core_tidy( $html, array $notes ) {
	$order = array();
	$html  = preg_replace_callback( '~<sup\b[^>]*data-fn="([^"]+)"[^>]*>\s*<a\b[^>]*>.*?</a>\s*</sup>~s', static function ( $m ) use ( $notes, &$order ) {
		$id = $m[1];
		if ( ! isset( $notes[ $id ] ) ) {
			return ''; // A number whose note is gone leads nowhere.
		}
		$first = ! isset( $order[ $id ] );
		if ( $first ) {
			$order[ $id ] = count( $order ) + 1;
		}
		return '<sup data-fn="' . esc_attr( $id ) . '" class="fn"><a href="#' . esc_attr( $id ) . '"' . ( $first ? ' id="' . esc_attr( $id ) . '-link"' : '' ) . '>' . $order[ $id ] . '</a></sup>';
	}, $html );
	if ( ! $order ) {
		return $html;
	}
	$list = bismika_notes_open() . '<ol class="footnotes bismika-notes__list">';
	foreach ( array_keys( $order ) as $id ) {
		$list .= '<li id="' . esc_attr( $id ) . '">' . wp_kses_post( $notes[ $id ] ) . bismika_notes_back( $id . '-link' ) . '</li>';
	}
	$list .= '</ol></section>';
	$n     = 0;
	$html  = preg_replace_callback( '~<section class="bismika-notes"[^>]*>.*?</section>~s', static function () use ( $list, &$n ) {
		return $n++ ? '' : $list;
	}, $html );
	return $n ? $html : rtrim( $html ) . "\n" . $list;
}

/**
 * One form, one list.
 *
 * @param string $html Article HTML, after its blocks and paragraphs are made.
 */
function bismika_notes_merge( $html ) {
	$open  = (string) bismika_opt( 'bismika_fn_open' );
	$close = (string) bismika_opt( 'bismika_fn_close' );
	if ( '' !== $open && '' !== $close && false !== strpos( $html, $open ) ) {
		$o    = preg_quote( $open, '~' );
		$c    = preg_quote( $close, '~' );
		$html = preg_replace( array( '~<footnote>\s*' . $o . '~', '~' . $o . '\s*<footnote>~', '~</footnote>\s*' . $c . '~', '~' . $c . '\s*</footnote>~' ), array( '<footnote>', '<footnote>', '</footnote>', '</footnote>' ), $html );
		$html = preg_replace( '~' . $o . '(?!\s*ref:)((?:(?!' . $o . '|</?footnote>).)*?)' . $c . '~s', '<footnote>$1</footnote>', $html );
	}
	if ( false !== strpos( $html, '[' ) ) {
		$html = bismika_notes_foot( bismika_notes_local( $html ) );
	}
	if ( false !== strpos( $html, 'data-fn="' ) ) {
		$notes = bismika_notes_core( $html );
		if ( false === strpos( $html, '<footnote>' ) ) {
			return bismika_notes_core_tidy( $html, $notes );
		}
		$html = preg_replace( '~<section class="bismika-notes"[^>]*>.*?</section>~s', '', $html );
		$html = preg_replace_callback( '~<sup\b[^>]*data-fn="([^"]+)"[^>]*>\s*<a\b[^>]*>.*?</a>\s*</sup>~s', static function ( $m ) use ( $notes ) {
			return isset( $notes[ $m[1] ] ) ? '<footnote>' . bismika_notes_inner( $notes[ $m[1] ] ) . '</footnote>' : '';
		}, $html );
	}
	return bismika_notes_join( $html );
}

add_filter( 'the_content', static function ( $html ) {
	return is_singular() && ! is_feed() && bismika_fn_on() ? bismika_notes_merge( $html ) : $html;
}, 11 );
