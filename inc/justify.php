<?php
/**
 * inc/justify.php: justified article text.
 *
 * Justifies paragraphs and list items in article text, with automatic
 * hyphenation so the spacing between words stays even, and a ragged last
 * line. Settings: Appearance, Theme Options, Articles, Text alignment.
 *
 * Scope "Articles" covers single posts; "Every page" covers every page
 * that shows post content. Selectors listed under "Leave these alone"
 * keep their own alignment.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/**
 * The justification stylesheet for the current settings.
 *
 * @return string
 */
function bismika_justify_css() {
	$targets = array(
		'.bismika-prose p',
		'.bismika-prose li',
		'.wp-block-post-content p',
		'.wp-block-post-content li',
		'.entry-content p',
		'.entry-content li',
	);
	if ( bismika_opt( 'bismika_justify_broad' ) ) {
		$targets[] = 'article p';
		$targets[] = 'article li';
	}
	$all  = implode( ', ', $targets );
	$last = implode( ', ', array_filter( $targets, static function ( $t ) {
		return ' p' === substr( $t, -2 );
	} ) );

	$css = $all . '{text-align:justify;text-justify:inter-word}' . $last . '{text-align-last:left}';
	if ( bismika_opt( 'bismika_justify_hyphens' ) ) {
		$css .= $all . '{-webkit-hyphens:auto;hyphens:auto;overflow-wrap:break-word}';
	}

	/* Quotations, captions, tables and Arabic text keep their own alignment. */
	$keep = array( '.bismika-prose blockquote p', '.bismika-prose .wp-block-pullquote p', '.bismika-prose .bismika-pullquote p', '.bismika-prose figcaption', '.bismika-prose td', '.bismika-prose th', '.bismika-prose [lang="ar"]', '.bismika-prose [dir="rtl"]', '.bismika-cite-citation-box p', '.bismika-cite-citation-box li' );
	$own  = trim( (string) bismika_opt( 'bismika_justify_exclude' ) );
	if ( '' !== $own ) {
		foreach ( array_map( 'trim', explode( ',', $own ) ) as $sel ) {
			$keep[] = $sel;
			$keep[] = $sel . ' p';
			$keep[] = $sel . ' li';
		}
	}
	$css .= implode( ', ', $keep ) . '{text-align:inherit;text-align-last:auto;-webkit-hyphens:manual;hyphens:manual}';
	$css .= '.bismika-prose [lang="ar"], .bismika-prose [dir="rtl"]{text-align:right}';

	if ( bismika_opt( 'bismika_justify_desktop_only' ) ) {
		$css = '@media (min-width:768px){' . $css . '}';
	}
	return $css;
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! bismika_opt( 'bismika_justify_on' ) ) {
		return;
	}
	if ( 'site' !== bismika_opt( 'bismika_justify_scope' ) && ! is_singular( 'post' ) ) {
		return;
	}
	wp_add_inline_style( 'bismika-base', bismika_justify_css() );
}, 30 );
