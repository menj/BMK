<?php
/**
 * inc/footnotes/footnotes.php: footnotes (3.0.1).
 *
 * Every footnote on the site comes through here, in either form the
 * archive uses: {{the note}} (the markers are set in Theme Options) and
 * <footnote>the note</footnote>. Each becomes a numbered link in the text
 * and an entry in the list of notes after the article, with a link back.
 * Theme Options, Footnotes, controls all of it.
 *
 * Also understood, as before: {{ref:3}} repeats note 3; <!--startnum=5-->
 * starts the count at 5; an article's "footnote_style" field picks its own
 * numbering. Notes in an Abstract box or a quotation count like any other.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/** Whether the theme turns notes into footnotes on this request. */
function bismika_fn_on() {
	if ( ! bismika_opt( 'bismika_fn_on' ) ) {
		return false;
	}
	return ! ( function_exists( 'bismika_absorbed_loaded' ) && bismika_absorbed_loaded( 'footnotes' ) );
}

/** Whether the list of notes and the numbers show on this page. */
function bismika_fn_display( $post ) {
	$hide = (array) bismika_opt( 'bismika_fn_hide' );
	$off  = array(
		'home'    => is_home() || is_front_page(),
		'archive' => is_archive(),
		'search'  => is_search(),
		'feed'    => is_feed(),
		'preview' => is_preview(),
	);
	foreach ( $off as $where => $is ) {
		if ( $is && in_array( $where, $hide, true ) ) {
			return false;
		}
	}
	$skip = array_filter( array_map( 'absint', explode( ',', (string) bismika_opt( 'bismika_fn_excluded' ) ) ) );
	return ! in_array( (int) $post->ID, $skip, true );
}

/** A number in the chosen style. */
function bismika_fn_label( $n, $style ) {
	switch ( $style ) {
		case 'lower-alpha':
		case 'upper-alpha':
			$s = '';
			while ( $n > 0 ) {
				$n--;
				$s = chr( 97 + $n % 26 ) . $s;
				$n = intdiv( $n, 26 );
			}
			return 'upper-alpha' === $style ? strtoupper( $s ) : $s;
		case 'lower-roman':
		case 'upper-roman':
			$map = array( 'm' => 1000, 'cm' => 900, 'd' => 500, 'cd' => 400, 'c' => 100, 'xc' => 90, 'l' => 50, 'xl' => 40, 'x' => 10, 'ix' => 9, 'v' => 5, 'iv' => 4, 'i' => 1 );
			$s   = '';
			foreach ( $map as $r => $v ) {
				while ( $n >= $v ) {
					$s .= $r;
					$n -= $v;
				}
			}
			return 'upper-roman' === $style ? strtoupper( $s ) : $s;
		case 'symbol':
			$signs = array( '*', '†', '‡', '§', '‖', '¶' );
			$i     = ( $n - 1 ) % count( $signs );
			return str_repeat( $signs[ $i ], intdiv( $n - 1, count( $signs ) ) + 1 );
	}
	return (string) $n;
}

/*
 * 3.0.397: <footnote> passes WordPress's HTML filter. Text saved without a
 * signed-in administrator (Site Setup finishing in the background, an editor's
 * save) lost the tag, and the note was left standing inside the sentence.
 */
add_filter( 'wp_kses_allowed_html', function ( $tags, $context ) {
	if ( 'post' === $context && is_array( $tags ) ) {
		$tags['footnote'] = array();
	}
	return $tags;
}, 10, 2 );

/**
 * Turn the notes in an article's HTML into footnotes.
 *
 * @param string $html Article HTML.
 * @return string
 */
function bismika_footnotes( $html ) {
	$post = get_post();
	if ( ! $post || ! bismika_fn_on() || ( false === strpos( $html, '<footnote' ) && false === strpos( $html, (string) bismika_opt( 'bismika_fn_open' ) ) ) ) {
		return $html;
	}
	$open  = (string) bismika_opt( 'bismika_fn_open' );
	$close = (string) bismika_opt( 'bismika_fn_close' );
	$alts  = array( '<footnote>(.*?)</footnote>' );
	if ( '' !== $open && '' !== $close ) {
		$alts[] = preg_quote( $open, '~' ) . '(.*?)' . preg_quote( $close, '~' );
	}

	/* Scripts and styles stay as they are. */
	$kept = array();
	$html = preg_replace_callback( '~<(script|style)\b.*?</\1>~is', static function ( $m ) use ( &$kept ) {
		$kept[] = $m[0];
		return '<!--bismika-fn-kept-' . ( count( $kept ) - 1 ) . '-->';
	}, $html );

	/* Notes written with both markers ("<footnote>{{note</footnote>}}") count once. */
	if ( '' !== $open && '' !== $close ) {
		$o    = preg_quote( $open, '~' );
		$c    = preg_quote( $close, '~' );
		$html = preg_replace( array( '~<footnote>\s*' . $o . '~', '~' . $o . '\s*<footnote>~', '~</footnote>\s*' . $c . '~', '~' . $c . '\s*</footnote>~' ), array( '<footnote>', '<footnote>', '</footnote>', '</footnote>' ), $html );
	}

	if ( ! preg_match_all( '~' . implode( '|', $alts ) . '~s', $html, $found, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		return bismika_fn_restore( $html, $kept );
	}

	$style   = (string) get_post_meta( $post->ID, 'footnote_style', true );
	$styles  = array( 'decimal', 'decimal-leading-zero', 'lower-alpha', 'upper-alpha', 'lower-roman', 'upper-roman', 'symbol' );
	$style   = in_array( $style, $styles, true ) ? $style : (string) bismika_opt( 'bismika_fn_style' );
	$start   = preg_match( '~<!--startnum=(\d+)-->~', $html, $sn ) ? max( 1, (int) $sn[1] ) : 1;
	/* Every note takes its own number, in text order (owner's rule, 2026-12-12): identical notes are never folded into one. */
	$combine = false;
	$show    = bismika_fn_display( $post );
	$sup     = (bool) bismika_opt( 'bismika_fn_superscript' );
	$pid     = (int) $post->ID;

	$notes = array(); // n => array( text, refs[] )
	$marks = array(); // each match => note index
	foreach ( $found as $i => $m ) {
		$text = '';
		for ( $g = 1; $g < count( $m ); $g++ ) {
			if ( isset( $m[ $g ] ) && -1 !== $m[ $g ][1] && '' !== $m[ $g ][0] ) {
				$text = $m[ $g ][0];
			}
		}
		$text = trim( $text );
		if ( preg_match( '~^ref:(\d+)$~', $text, $r ) && isset( $marks[ (int) $r[1] - 1 ] ) ) {
			$n = $marks[ (int) $r[1] - 1 ];
		} else {
			$n = null;
			if ( $combine ) {
				foreach ( $notes as $k => $note ) {
					if ( $note['text'] === $text ) {
						$n = $k;
						break;
					}
				}
			}
			if ( null === $n ) {
				$n           = count( $notes );
				$notes[ $n ] = array( 'text' => $text, 'refs' => array() );
			}
		}
		$marks[ $i ]           = $n;
		$notes[ $n ]['refs'][] = $i;
	}

	/* The numbers in the text, replaced from the end so offsets hold. */
	for ( $i = count( $found ) - 1; $i >= 0; $i-- ) {
		$n     = $marks[ $i ];
		$label = 'decimal-leading-zero' === $style ? sprintf( '%02d', $n + $start ) : bismika_fn_label( $n + $start, $style );
		$plain = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $notes[ $n ]['text'] ) ) );
		$link  = '<a href="#fn-' . $pid . '-' . ( $n + $start ) . '" id="fnref-' . $pid . '-' . ( $i + 1 ) . '" class="bismika-fn-ref" aria-describedby="fn-' . $pid . '-' . ( $n + $start ) . '" data-note="' . esc_attr( $plain ) . '">' . esc_html( $label ) . '</a>';
		$mark  = $show ? ( $sup ? '<sup class="bismika-fn">' . $link . '</sup>' : '<span class="bismika-fn">[' . $link . ']</span>' ) : '';
		$html  = substr_replace( $html, $mark, $found[ $i ][0][1], strlen( $found[ $i ][0][0] ) );
	}
	$html = preg_replace( '~\s+(<sup class="bismika-fn">)~', '$1', $html ); // A note marker sits against its word.

	if ( $show ) {
		$back     = (string) bismika_opt( 'bismika_fn_backlink' );
		$brackets = (bool) bismika_opt( 'bismika_fn_brackets' );
		$first    = 'start' === bismika_opt( 'bismika_fn_backlink_at' );
		$list     = '<section class="bismika-notes" aria-label="' . esc_attr( (string) bismika_opt( 'bismika_fn_heading' ) ) . '">';
		if ( '' !== trim( (string) bismika_opt( 'bismika_fn_heading' ) ) ) {
			$list .= '<h2 class="bismika-notes__title no-toc">' . esc_html( (string) bismika_opt( 'bismika_fn_heading' ) ) . '</h2>';
		}
		$list .= '<ol class="footnotes bismika-notes__list" style="list-style-type:' . esc_attr( 'symbol' === $style ? 'none' : $style ) . '"' . ( 1 !== $start ? ' start="' . (int) $start . '"' : '' ) . '>';
		foreach ( $notes as $n => $note ) {
			$backs = '';
			if ( '' !== $back && ! is_feed() ) {
				foreach ( $note['refs'] as $ref ) {
					$a      = '<a href="#fnref-' . $pid . '-' . ( $ref + 1 ) . '" class="bismika-fn-back" aria-label="' . esc_attr__( 'Back to the text', 'bismika' ) . '">' . esc_html( $back ) . '</a>';
					$backs .= ' <span class="bismika-fn-back-wrap">' . ( $brackets ? '[' . $a . ']' : $a ) . '</span>';
				}
			}
			$sign  = 'symbol' === $style ? '<span class="bismika-fn-sign">' . esc_html( bismika_fn_label( $n + $start, 'symbol' ) ) . '</span> ' : '';
			$text  = wp_kses_post( $note['text'] );
			$list .= '<li id="fn-' . $pid . '-' . ( $n + $start ) . '">' . $sign . ( $first ? trim( $backs ) . ' ' . $text : $text . $backs ) . '</li>';
		}
		$list .= '</ol></section>';

		/* Before the Further reading section where there is one; else at the end. */
		$at = strpos( $html, '<h2 class="bismika-further' );
		if ( false === $at ) {
			$at = strpos( $html, '<h2 class="wp-block-heading bismika-further' );
		}
		$html = false === $at ? $html . $list : substr_replace( $html, $list, $at, 0 );
	}
	/* A marker left with no partner (a stray "}}" in an older article) is dropped. */
	if ( '' !== $open && '' !== $close ) {
		$html = str_replace( array( $open, $close ), '', $html );
	}
	return bismika_fn_restore( $html, $kept );
}

/** Put back the scripts and styles set aside. */
function bismika_fn_restore( $html, array $kept ) {
	foreach ( $kept as $i => $chunk ) {
		$html = str_replace( '<!--bismika-fn-kept-' . $i . '-->', $chunk, $html );
	}
	return $html;
}

add_filter( 'the_content', 'bismika_footnotes', 12 );

/* Excerpts and descriptions leave the notes out. */
add_filter( 'get_the_excerpt', static function ( $text ) {
	if ( ! bismika_fn_on() ) {
		return $text;
	}
	$open  = (string) bismika_opt( 'bismika_fn_open' );
	$close = (string) bismika_opt( 'bismika_fn_close' );
	$text  = preg_replace( '~<footnote>.*?</footnote>~s', '', (string) $text );
	if ( '' !== $open && '' !== $close ) {
		$text = preg_replace( '~' . preg_quote( $open, '~' ) . '.*?' . preg_quote( $close, '~' ) . '~s', '', $text );
	}
	return $text;
}, 5 );

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! bismika_fn_on() || ! is_singular() ) {
		return;
	}
	$post = get_post();
	if ( ! $post || ( false === strpos( $post->post_content, '<footnote' ) && false === strpos( $post->post_content, (string) bismika_opt( 'bismika_fn_open' ) ) ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-footnotes', BISMIKA_URI . '/assets/css/footnotes.css', array(), BISMIKA_VERSION );
	if ( bismika_opt( 'bismika_fn_tooltips' ) ) {
		wp_enqueue_script( 'bismika-footnotes', BISMIKA_URI . '/assets/js/footnotes.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
} );
