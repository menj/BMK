<?php
/**
 * inc/article.php: the article page as a reading page (3.0.6).
 *
 * Four additions, none of which changes stored content:
 *
 * 1. Title and subtitle. A title written "Title: Subtitle" is marked up as
 *    two parts. By default the parts read as before; the article header,
 *    and the cards Theme Options names, set the subtitle on its own line
 *    in a lighter face.
 * 2. Reading column. The article text runs in a column of about 760
 *    pixels. On wide screens the table of contents moves beside it, kept
 *    in view while reading, with the current section marked
 *    (assets/js/article.js). Narrower screens keep it in the text.
 * 3. Share links in the metadata bar: copy link, X, Facebook, WhatsApp,
 *    email. Plain links; no third-party scripts.
 * 4. The diamond drop cap (inc/blocks.php marks the letter; single.css).
 *
 * Settings: Theme Options, Articles, Reading.
 * Files: assets/css/article.css, assets/js/article.js.
 *
 * @package Bismika_Allahuma
 * @since   3.0.6
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------
   1. Title and subtitle
   --------------------------------------------------------------- */

/**
 * Split "Title: Subtitle" markup. Leaves the title alone when the colon
 * sits inside quotation marks, after a number (Matthew 19:12 has no
 * space), or when either part is too short to stand alone.
 *
 * @param string $html Title markup (the heading, possibly with a link).
 */
function bismika_title_parts( $html ) {
	if ( ( false === strpos( $html, ': ' ) && false === strpos( $html, '? ' ) && false === strpos( $html, '! ' ) ) || false !== strpos( $html, 'bismika-title__sub' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'/>([^<>]*?\S)([:?!])\s+([^<>]+)</u',
		static function ( $m ) {
			$main = $m[1];
			$sub  = $m[3];
			$open = preg_match_all( '/["“”]/u', html_entity_decode( $main, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) % 2; // wptexturize writes the marks as entities.
			if ( $open || str_word_count( wp_strip_all_tags( $sub ) ) < 2 || mb_strlen( trim( $main ) ) < 3 ) {
				return $m[0];
			}
			// A question or an exclamation keeps its mark on the main title; a colon is set apart so the stylesheet can hide it.
			$mark = ':' !== $m[2] ? $m[2] : '<span class="bismika-title__colon">:</span>';
			return '><span class="bismika-title__main">' . $main . $mark . '</span> <span class="bismika-title__sub">' . $sub . '</span><';
		},
		$html,
		1
	);
}

add_filter( 'render_block_core/post-title', static function ( $html, $block ) {
	if ( is_admin() || ! bismika_opt( 'bismika_title_split' ) ) {
		return $html;
	}
	return bismika_title_parts( $html );
}, 20, 2 );

/* ---------------------------------------------------------------
   2. Reading column and the contents beside it
   --------------------------------------------------------------- */

/**
 * Wrap the article text in the reading column. With a table of contents
 * and the rail switched on, a copy of the table goes beside the text; the
 * one in the text stays for narrower screens, and CSS shows one of the
 * two. The copy's IDs are suffixed and its schema attributes dropped, so
 * the page keeps one table in its structured data.
 */
add_filter( 'render_block_core/post-content', static function ( $html, $block ) {
	if ( is_admin() || ! is_singular( 'post' ) || ! bismika_opt( 'bismika_reading_column' ) ) {
		return $html;
	}
	$class = (string) ( $block['attrs']['className'] ?? '' );
	if ( false === strpos( $class, 'bismika-prose' ) || (int) get_the_ID() !== (int) get_queried_object_id() ) {
		return $html;
	}
	$rail = '';
	if ( bismika_opt( 'bismika_toc_rail' ) && preg_match( '#<nav\b[^>]*class="[^"]*\bwp-toc\b[^"]*"[^>]*>.*?</nav>#is', $html, $m ) ) {
		$copy = $m[0];
		$copy = preg_replace( '#<link\b[^>]*itemprop[^>]*>#i', '', $copy );
		$copy = preg_replace( '#\s(?:itemscope|itemprop|itemtype|itemid)(?:="[^"]*")?#i', '', $copy );
		$copy = preg_replace( '#\b(id|aria-labelledby|aria-controls)="([^"]+)"#i', '$1="$2-rail"', $copy );
		$rail = '<aside class="bismika-rail" aria-label="' . esc_attr__( 'Contents', 'bismika' ) . '">' . $copy . '</aside>';
	}
	$mod = ( $rail ? ' has-rail' : '' ) . ( bismika_opt( 'bismika_rail_fill' ) ? ' is-fill' : '' );
	return '<div class="bismika-reading' . $mod . '">' . $rail . $html . '</div>';
}, 20, 2 );

/* ---------------------------------------------------------------
   3. Share links
   --------------------------------------------------------------- */

/**
 * The share links' icons. X, Facebook and WhatsApp are the owner's
 * Minimalist Social Icons Pack (assets/images/social/, 3.0.43), as in the
 * footer; copy link, email and print, which the pack has no mark for, are
 * small line icons drawn to sit with them.
 */
function bismika_share_icon( $name ) {
	if ( in_array( $name, array( 'x', 'facebook', 'whatsapp' ), true ) && function_exists( 'bismika_brand_icon' ) ) {
		$mark = bismika_brand_icon( $name, 16 );
		if ( '' !== $mark ) {
			return $mark;
		}
	}
	$paths = array(
		'link'     => '<path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1 1"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1-1"/>',
		'email'    => '<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>',
		'print'    => '<path d="M7 9V3.5h10V9"/><rect x="3.5" y="9" width="17" height="7.5" rx="1.5"/><path d="M7 14h10v6.5H7z"/><path d="M17 11.5h.01"/>',
	);
	return '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . ( $paths[ $name ] ?? '' ) . '</svg>';
}

add_shortcode( 'bismika_share', static function () {
	if ( ! bismika_opt( 'bismika_share_on' ) || ! is_singular() ) {
		return '';
	}
	$url   = get_permalink();
	$title = wp_strip_all_tags( get_the_title() );
	$u     = rawurlencode( $url );
	$t     = rawurlencode( $title );
	$links = array(
		array( 'x', __( 'Share on X', 'bismika' ), 'https://x.com/intent/post?url=' . $u . '&text=' . $t ),
		array( 'facebook', __( 'Share on Facebook', 'bismika' ), 'https://www.facebook.com/sharer/sharer.php?u=' . $u ),
		array( 'whatsapp', __( 'Share on WhatsApp', 'bismika' ), 'https://wa.me/?text=' . rawurlencode( $title . ' ' . $url ) ),
		array( 'email', __( 'Share by email', 'bismika' ), 'mailto:?subject=' . $t . '&body=' . $u ),
	);
	$out  = '<span class="bismika-share">';
	$out .= '<button type="button" class="bismika-share__btn bismika-share__copy" data-url="' . esc_attr( $url ) . '" data-done="' . esc_attr__( 'Link copied', 'bismika' ) . '" aria-label="' . esc_attr__( 'Copy the link', 'bismika' ) . '" title="' . esc_attr__( 'Copy the link', 'bismika' ) . '">' . bismika_share_icon( 'link' ) . '</button>';
	foreach ( $links as $l ) {
		$out .= '<a class="bismika-share__btn" href="' . esc_url( $l[2] ) . '" target="_blank" rel="noopener nofollow" aria-label="' . esc_attr( $l[1] ) . '" title="' . esc_attr( $l[1] ) . '">' . bismika_share_icon( $l[0] ) . '</a>';
	}
	/* Print, or Save as PDF from the browser's print dialog, in the journal layout (3.0.15). */
	$out .= '<button type="button" class="bismika-share__btn bismika-share__print" data-bismika-print aria-label="' . esc_attr__( 'Print or save as PDF', 'bismika' ) . '" title="' . esc_attr__( 'Print or save as PDF', 'bismika' ) . '">' . bismika_share_icon( 'print' ) . '</button>';
	/* Add as a preferred source on Google: the icon and one word (3.0.18, inc/preferred-source.php). */
	if ( is_singular( 'post' ) && function_exists( 'bismika_gps_on' ) && bismika_gps_on( 'share' ) ) {
		$out .= bismika_gps_chip();
	}
	return $out . '</span>';
} );

/* ---------------------------------------------------------------
   Files
   --------------------------------------------------------------- */

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-article', BISMIKA_URI . '/assets/css/article.css', array( 'bismika-single' ), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-article', BISMIKA_URI . '/assets/js/article.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 25 );

/* 3.0.33: text fills the width of the page (Theme Options, Articles, Reading): articles, pages and video notes. */
add_filter( 'body_class', static function ( $classes ) {
	if ( bismika_opt( 'bismika_rail_fill' ) ) {
		$classes[] = 'bismika-fill';
	}
	return $classes;
} );

/* The subtitle on its own line where Theme Options asks for it. */
add_filter( 'body_class', static function ( $classes ) {
	if ( bismika_opt( 'bismika_title_split' ) && bismika_opt( 'bismika_title_split_cards' ) ) {
		$classes[] = 'bismika-split-cards';
	}
	return $classes;
} );

/*
 * Shortcode blocks inside patterns: WordPress runs a template's shortcodes
 * before it expands its patterns, so [bismika_share] in the article header
 * pattern would print as text. Run it when the block renders.
 */
add_filter( 'render_block_core/shortcode', static function ( $html ) {
	/* 3.0.84: every theme shortcode, [bismika_meta] in the header included. */
	return preg_match( '/\[bismika_[a-z_]+/', $html ) ? do_shortcode( $html ) : $html;
}, 10 );

/**
 * Remove repeats of an "Updated" note (div.bismika-note) already in the
 * markup, keeping the first, with the HTML block comments around a repeat
 * (3.0.84). Used by Site Setup's note_dupes step and when pages are shown.
 *
 * @param string $html Article markup.
 */
function bismika_note_dupes( $html ) {
	if ( substr_count( (string) $html, 'bismika-note' ) < 2 ) {
		return $html;
	}
	$seen = array();
	return preg_replace_callback(
		'#(?:<!-- wp:html -->\s*)?(<div class="bismika-note">.*?</div>)(?:\s*<!-- /wp:html -->)?\s*#s',
		static function ( $m ) use ( &$seen ) {
			$key = preg_replace( '/\s+/', ' ', $m[1] );
			if ( isset( $seen[ $key ] ) ) {
				return '';
			}
			$seen[ $key ] = true;
			return $m[0];
		},
		(string) $html
	);
}
add_filter( 'the_content', 'bismika_note_dupes', 8 );

/**
 * Plain text for comparing two copies of a passage: no tags, no
 * honorific in any of its forms, single spaces (3.0.86).
 *
 * @param string $html Markup.
 */
function bismika_compare_text( $html ) {
	$t = html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$t = preg_replace( '/\x{FDFA}|\((?:P|p|pbuh|PBUH|SAW|saw|SAWS|s\.a\.w\.)\)|\(peace be upon him\)|peace be upon him/u', '', $t );
	return trim( preg_replace( '/\s+/u', ' ', $t ) );
}

/** Whether markup already holds a passage, compared as text (3.0.86). */
function bismika_text_contains( $html, $passage ) {
	$needle = bismika_compare_text( $passage );
	if ( '' === $needle ) {
		return false;
	}
	/* The opening of the passage is enough, and survives later edits further in. */
	$needle = mb_substr( $needle, 0, 160 );
	return false !== mb_strpos( bismika_compare_text( $html ), $needle );
}

/**
 * Remove a second copy of an inserted passage that follows the first and
 * reads the same (3.0.86). The passage is found by its opening markup up
 * to the first link or line break; the copies are compared as text.
 *
 * @param string $html  Article markup.
 * @param string $added The inserted passage as the data file has it.
 */
function bismika_insert_dupes( $html, $added ) {
	$marker = preg_split( '/href=|\r|\n/', (string) $added )[0];
	$marker = trim( mb_substr( $marker, 0, 160 ) );
	if ( mb_strlen( $marker ) < 12 ) {
		return $html;
	}
	$a = strpos( $html, $marker );
	while ( false !== $a ) {
		$b = strpos( $html, $marker, $a + strlen( $marker ) );
		if ( false === $b ) {
			break;
		}
		$first  = substr( $html, $a, $b - $a );
		$second = substr( $html, $b, strlen( $first ) );
		/* The second copy may differ in length (honorific forms): take it up to where the first's ending text recurs. */
		$tail = mb_substr( bismika_compare_text( $first ), -60 );
		if ( bismika_compare_text( $second ) !== bismika_compare_text( $first ) ) {
			$len = strlen( $first );
			$found = false;
			for ( $d = -12; $d <= 12; $d++ ) {
				$try = substr( $html, $b, $len + $d );
				if ( bismika_compare_text( $try ) === bismika_compare_text( $first ) ) {
					$second = $try;
					$found  = true;
					break;
				}
			}
			if ( ! $found ) {
				$a = $b;
				continue;
			}
		}
		unset( $tail );
		$html = substr( $html, 0, $b ) . substr( $html, $b + strlen( $second ) );
		$a    = strpos( $html, $marker );
		$a    = false === $a ? false : $a; // look again from the first copy for a third
		if ( false !== $a && false === strpos( $html, $marker, $a + strlen( $marker ) ) ) {
			break;
		}
	}
	return $html;
}
