<?php
/**
 * inc/footnotes/notes-unify.php: one form of notes in every article (3.0.40).
 *
 * The archive carries notes in three forms besides the theme's own
 * ({{note}} and <footnote>, see footnotes.php):
 *
 * - WordPress's Footnotes block (an <ol class="wp-block-footnotes"> with no
 *   heading, and numbers in <sup class="fn">);
 * - older articles: a bold "Notes", "References" or "Footnotes" line and
 *   then one paragraph per note, "[1] ...", with "[1]" in the text.
 *
 * Both are rewritten here into the markup footnotes.php writes: a section
 * .bismika-notes with its heading, an ol.bismika-notes__list, the round
 * "back to the text" link, and numbers in the text that show their note on
 * hover. One stylesheet then draws every article's notes the same way.
 *
 * @package Bismika_Allahuma
 * @since   3.0.40
 */

defined( 'ABSPATH' ) || exit;

/** The opening of the notes section, with its heading from Theme Options. */
function bismika_notes_open() {
	$heading = trim( (string) bismika_opt( 'bismika_fn_heading' ) );
	$label   = '' !== $heading ? $heading : __( 'Notes', 'bismika' );
	$out     = '<section class="bismika-notes" aria-label="' . esc_attr( $label ) . '">';
	if ( '' !== $heading ) {
		$out .= '<h2 class="bismika-notes__title no-toc">' . esc_html( $heading ) . '</h2>';
	}
	return $out;
}

/** The link from a note back to its number in the text. */
function bismika_notes_back( $target ) {
	$sign = (string) bismika_opt( 'bismika_fn_backlink' );
	if ( '' === $sign || is_feed() ) {
		return '';
	}
	return ' <span class="bismika-fn-back-wrap"><a href="#' . esc_attr( $target ) . '" class="bismika-fn-back" aria-label="' . esc_attr__( 'Back to the text', 'bismika' ) . '">' . esc_html( $sign ) . '</a></span>';
}

/** A note's words on one line, for the preview over its number. */
function bismika_notes_plain( $html ) {
	return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES, 'UTF-8' ) ) );
}

/**
 * WordPress's Footnotes block, in the theme's markup.
 */
add_filter( 'render_block_core/footnotes', static function ( $html ) {
	if ( '' === trim( (string) $html ) || false !== strpos( $html, 'bismika-notes__list' ) ) {
		return $html;
	}
	$html = preg_replace_callback( '~<a\b[^>]*href="#([^"]+-link)"[^>]*>.*?</a>(\s*</li>)~s', static function ( $m ) {
		return bismika_notes_back( $m[1] ) . $m[2];
	}, $html );
	$html = preg_replace( '~<ol\b[^>]*>~', '<ol class="footnotes bismika-notes__list">', $html, 1 );
	return bismika_notes_open() . $html . '</section>';
} );

/**
 * The numbers the Footnotes block puts in the text take the theme's class
 * and the note's words, so they look and behave like the theme's own.
 */
function bismika_notes_block_refs( $html ) {
	if ( false === strpos( $html, 'class="fn"' ) || ! preg_match_all( '~<li id="([^"]+)">(.*?)</li>~s', $html, $li, PREG_SET_ORDER ) ) {
		return $html;
	}
	$notes = array();
	foreach ( $li as $l ) {
		$notes[ $l[1] ] = bismika_notes_plain( preg_replace( '~<span class="bismika-fn-back-wrap">.*?</span>~s', '', $l[2] ) );
	}
	return preg_replace_callback( '~<sup\b([^>]*)\bclass="fn"([^>]*)>\s*<a\b([^>]*)>(.*?)</a>\s*</sup>~s', static function ( $m ) use ( $notes ) {
		$note = preg_match( '~href="#([^"]+)"~', $m[3], $h ) && isset( $notes[ $h[1] ] ) ? $notes[ $h[1] ] : '';
		return '<sup' . $m[1] . 'class="fn bismika-fn"' . $m[2] . '><a' . $m[3] . ' class="bismika-fn-ref" data-note="' . esc_attr( $note ) . '">' . $m[4] . '</a></sup>';
	}, $html );
}

/**
 * Older articles: "Notes" (or References, Footnotes, Endnotes, Sources) on
 * a line of its own, then "[1] ..." paragraphs. The list becomes the notes
 * section; each "[1]" before it becomes a number that links to its note.
 */
function bismika_notes_bracketed( $html ) {
	if ( false === strpos( $html, '[1]' ) ) {
		return $html;
	}
	$words = '(?:Notes?(?:\s*(?:&amp;|&|and)\s*References?)?|References?|End\s?notes|Foot\s?notes?|Sources)';
	$head  = '~<(p|h[2-6])\b[^>]*>\s*(?:<(?:strong|b|em|span|u)\b[^>]*>\s*)*' . $words . '\s*:?\s*(?:</(?:strong|b|em|span|u)>\s*)*</\1>\s*~i';
	$item  = '~\G\s*<p\b[^>]*>\s*(?:<(?:a|sup|span|strong|b)\b[^>]*>\s*)*\[(\d{1,3})\]\s*(?:</(?:a|sup|span|strong|b)>\s*)*(.*?)</p>~s';
	if ( ! preg_match_all( $head, $html, $heads, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	/* The last such heading that a run of "[n]" paragraphs follows. */
	$found = null;
	foreach ( array_reverse( $heads[0] ) as $h ) {
		$at    = $h[1] + strlen( $h[0] );
		$notes = array();
		$pos   = $at;
		while ( preg_match( $item, $html, $m, PREG_OFFSET_CAPTURE, $pos ) ) {
			$notes[] = array( (int) $m[1][0], $m[2][0] );
			$pos     = $m[0][1] + strlen( $m[0][0] );
		}
		if ( $notes && 1 === $notes[0][0] ) {
			$found = array( $h[1], $pos, $notes );
			break;
		}
	}
	if ( ! $found ) {
		return $html;
	}
	list( $start, $end, $notes ) = $found;
	$pid  = (int) get_the_ID();
	$body = substr( $html, 0, $start );
	$text = array();
	foreach ( $notes as $n ) {
		$text[ $n[0] ] = $n[1];
	}

	/* The numbers in the text, outside tags and links; a number with no note stays as it is. */
	$seen  = array();
	$ref   = static function ( $n ) use ( $pid, $text, &$seen ) {
		if ( ! isset( $text[ $n ] ) ) {
			return null;
		}
		$id         = isset( $seen[ $n ] ) ? '' : ' id="fnref-' . $pid . '-' . $n . '"';
		$seen[ $n ] = true;
		return '<sup class="bismika-fn"><a href="#fn-' . $pid . '-' . $n . '"' . $id . ' class="bismika-fn-ref" aria-describedby="fn-' . $pid . '-' . $n . '" data-note="' . esc_attr( bismika_notes_plain( $text[ $n ] ) ) . '">' . $n . '</a></sup>';
	};
	$body = preg_replace_callback( '~<sup\b[^>]*>\s*(?:<a\b[^>]*>\s*)?\[(\d{1,3})\]\s*(?:</a>\s*)?</sup>|<a\b[^>]*>\s*(?:<sup\b[^>]*>\s*)?\[(\d{1,3})\]\s*(?:</sup>\s*)?</a>~i', static function ( $m ) use ( $ref ) {
		$r = $ref( (int) ( '' !== $m[1] ? $m[1] : $m[2] ) );
		return null === $r ? $m[0] : $r;
	}, $body );
	$parts = preg_split( '~(<a\b[^>]*>.*?</a>|<sup class="bismika-fn">.*?</sup>|<script\b.*?</script>|<style\b.*?</style>|<[^>]+>)~s', $body, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
	$body  = '';
	foreach ( $parts as $p ) {
		if ( '<' === $p[0] ) {
			$body .= $p;
			continue;
		}
		$body .= preg_replace_callback( '~\s?\[(\d{1,3})\]~', static function ( $m ) use ( $ref ) {
			$r = $ref( (int) $m[1] );
			return null === $r ? $m[0] : $r;
		}, $p );
	}

	$list = bismika_notes_open() . '<ol class="footnotes bismika-notes__list">';
	$prev = 0;
	foreach ( $notes as $n ) {
		$value = $n[0] !== $prev + 1 ? ' value="' . $n[0] . '"' : '';
		$back  = isset( $seen[ $n[0] ] ) ? bismika_notes_back( 'fnref-' . $pid . '-' . $n[0] ) : '';
		$list .= '<li id="fn-' . $pid . '-' . $n[0] . '"' . $value . '>' . trim( $n[1] ) . $back . '</li>';
		$prev  = $n[0];
	}
	$list .= '</ol></section>';
	return $body . $list . substr( $html, $end );
}

add_filter( 'the_content', static function ( $html ) {
	if ( ! is_singular() || is_feed() ) {
		return $html;
	}
	return bismika_notes_block_refs( bismika_notes_bracketed( $html ) );
}, 13 );

/* The stylesheet and the previews wherever an article has notes in any form. */
add_action( 'wp_enqueue_scripts', static function () {
	if ( ! is_singular() ) {
		return;
	}
	wp_enqueue_style( 'bismika-footnotes', BISMIKA_URI . '/assets/css/footnotes.css', array(), BISMIKA_VERSION );
	if ( bismika_opt( 'bismika_fn_tooltips' ) ) {
		wp_enqueue_script( 'bismika-footnotes', BISMIKA_URI . '/assets/js/footnotes.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}, 11 );
