<?php
/**
 * inc/footnotes.php — Inline footnotes with back-references.
 *
 * Two shortcodes:
 *
 *   [fn]Note text here.[/fn]
 *     Inserts a numbered superscript link [1] anchored to the
 *     matching entry in the footnotes list. Numbering is per-post
 *     and resets at the start of each post's the_content render.
 *
 *   [footnotes]
 *     Renders the accumulated list as an ordered list with
 *     back-reference arrows linking each entry to its inline marker.
 *     Place once near the end of a post.
 *
 * @package Bismika_Allahuma
 * @since   2.14.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Per-post footnote storage. Static by post ID.
 *
 * @param int    $post_id Post being rendered.
 * @param string|null $note Note content to append (null = read).
 * @param bool   $reset Reset storage for $post_id.
 * @return int|array Index of appended note, or full list when $note is null.
 */
function bismika_footnotes_storage( $post_id, $note = null, $reset = false ) {
	static $store = [];

	if ( $reset ) {
		$store[ $post_id ] = [];
		return 0;
	}
	if ( null !== $note ) {
		if ( ! isset( $store[ $post_id ] ) ) {
			$store[ $post_id ] = [];
		}
		$store[ $post_id ][] = $note;
		return count( $store[ $post_id ] );
	}
	return isset( $store[ $post_id ] ) ? $store[ $post_id ] : [];
}

/* Reset the per-post footnote counter at the very start of every the_content render. */
add_filter( 'the_content', 'bismika_footnotes_reset_counter', 1 );

function bismika_footnotes_reset_counter( $content ) {
	if ( ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$post_id = get_the_ID();
	if ( $post_id ) {
		bismika_footnotes_storage( $post_id, null, true );
	}
	return $content;
}

add_shortcode( 'fn',        'bismika_shortcode_fn' );
add_shortcode( 'footnotes', 'bismika_shortcode_footnotes_list' );

function bismika_shortcode_fn( $atts, $content = '' ) {
	$post_id = get_the_ID();
	if ( ! $post_id || '' === trim( $content ) ) {
		return '';
	}
	$note  = wp_kses_post( do_shortcode( $content ) );
	$index = bismika_footnotes_storage( $post_id, $note );
	return sprintf(
		'<sup class="bismika-fn"><a href="#bismika-fn-%1$d" id="bismika-fnref-%1$d" aria-describedby="bismika-fn-%1$d">[%1$d]</a></sup>',
		(int) $index
	);
}

function bismika_shortcode_footnotes_list() {
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return '';
	}
	$notes = bismika_footnotes_storage( $post_id );
	if ( empty( $notes ) ) {
		return '';
	}

	$out = '<aside class="bismika-footnotes" role="doc-endnotes" aria-label="' . esc_attr__( 'Footnotes', 'bismika' ) . '">';
	$out .= '<h2 class="bismika-footnotes__title">' . esc_html__( 'Footnotes', 'bismika' ) . '</h2>';
	$out .= '<ol class="bismika-footnotes__list">';
	foreach ( $notes as $i => $note ) {
		$n   = $i + 1;
		$out .= sprintf(
			'<li id="bismika-fn-%1$d" class="bismika-footnotes__item">%2$s <a href="#bismika-fnref-%1$d" class="bismika-fn-back" role="doc-backlink" aria-label="%3$s">&#8617;</a></li>',
			$n,
			$note,
			esc_attr__( 'Back to text', 'bismika' )
		);
	}
	$out .= '</ol></aside>';
	return $out;
}

/* Front-end style — minimal, dark-mode aware via existing CSS variables. */
add_action( 'wp_enqueue_scripts', 'bismika_footnotes_inline_style' );

function bismika_footnotes_inline_style() {
	$css = '
.bismika-fn{font-size:0.85em;line-height:0;}
.bismika-fn a{text-decoration:none;color:var(--bm-primary,#4267b2);padding:0 0.15em;}
.bismika-fn a:hover,.bismika-fn a:focus{text-decoration:underline;}
.bismika-footnotes{margin:2.5em 0 1em;padding-top:1.5em;border-top:1px solid var(--bm-border,#ddd);font-size:0.92em;}
.bismika-footnotes__title{font-size:1.1em;margin:0 0 0.75em;}
.bismika-footnotes__list{padding-left:1.5em;}
.bismika-footnotes__item{margin-bottom:0.5em;}
.bismika-fn-back{margin-left:0.4em;text-decoration:none;color:var(--bm-primary,#4267b2);}
.bismika-fn-back:hover,.bismika-fn-back:focus{text-decoration:underline;}
.bismika-footnotes__item:target,.bismika-fn a:target{background:rgba(66,103,178,0.1);border-radius:3px;}';
	wp_add_inline_style( 'bismika-main', $css );
}
