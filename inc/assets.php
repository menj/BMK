<?php
/**
 * inc/assets.php: front-end and editor assets.
 *
 * Stylesheets live in assets/css/, one file per area, and load only where
 * they apply:
 *   base.css     tokens, typography, buttons, pills, section heads, cards (all pages)
 *   header.css   masthead, section menu, dropdowns, mobile menu (all pages)
 *   footer.css   footer bands (all pages)
 *   overlay.css  search overlay (all pages)
 *   home.css     home page sections (front page)
 *   single.css   article page and discussion (posts and pages)
 *   archive.css  subject, tag, search, guide and 404 pages
 *   print.css    print only
 * Scripts live in assets/js/: theme.js opens the search overlay (button,
 * "/" key, Esc to close) and handles the back-to-top link.
 *
 * Fonts are declared in theme.json (fontFace), so WordPress prints the
 * @font-face rules; this file only preloads the faces used above the fold
 * (Bell MT for the masthead, EB Garamond regular and semibold, 3.0.102).
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   3.0.0 Rewritten for the block theme.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', 'bismika_preload_fonts', 1 );
function bismika_preload_fonts() {
	$f = BISMIKA_URI . '/assets/fonts';
	echo '<link rel="preload" href="' . esc_url( $f . '/bell-mt-grassetto.woff' ) . '" as="font" type="font/woff" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( $f . '/bell-mt.woff' ) . '" as="font" type="font/woff" crossorigin>' . "\n";
	/* 3.0.102: the text faces above the fold, found late in the critical path (PageSpeed, 27 November 2026). */
	echo '<link rel="preload" href="' . esc_url( $f . '/eb-garamond-regular.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( $f . '/eb-garamond-semibold.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	/* 3.0.145: the sans faces were last in the critical path, 2.7 s in (PageSpeed, 1 December 2026). */
	foreach ( array( 'regular', 'semibold', 'bold' ) as $w ) {
		echo '<link rel="preload" href="' . esc_url( $f . '/montserrat-' . $w . '.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}

/** Register a theme stylesheet from assets/css/. */
function bismika_style( $handle, $file, $deps = array(), $media = 'all' ) {
	wp_enqueue_style( 'bismika-' . $handle, BISMIKA_URI . '/assets/css/' . $file, $deps, BISMIKA_VERSION, $media );
}

add_action( 'wp_enqueue_scripts', 'bismika_enqueue_assets', 20 );
function bismika_enqueue_assets() {
	/* TT25's style.css only resets a few things; the theme's own CSS follows it. */
	bismika_style( 'base', 'base.css', array( 'global-styles' ) );
	bismika_style( 'header', 'header.css', array( 'bismika-base' ) );
	bismika_style( 'footer', 'footer.css', array( 'bismika-base' ) );
	bismika_style( 'overlay', 'overlay.css', array( 'bismika-base' ) );
	bismika_style( 'kapitan', 'kapitan.css', array( 'bismika-base', 'bismika-header', 'bismika-footer' ) ); // Masjid Kapitan Keling ornament (3.0.1).

	if ( is_front_page() ) {
		bismika_style( 'home', 'home.css', array( 'bismika-base' ) );
		wp_enqueue_script( 'bismika-trending', BISMIKA_URI . '/assets/js/trending.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) ); // One line of tags (3.0.17).
	}
	if ( is_singular() || is_404() || is_post_type_archive( 'glossary' ) ) { // The glossary page uses the index styles (3.0.2).
		bismika_style( 'single', 'single.css', array( 'bismika-base' ) );
		bismika_style( 'scripts', 'scripts.css', array( 'bismika-single' ) ); // Hebrew, Greek and inline Arabic text (3.0.1).
	}
	if ( is_archive() || is_search() || ( is_home() && ! is_front_page() ) || is_404() || bismika_is_guide() ) {
		bismika_style( 'archive', 'archive.css', array( 'bismika-base' ) );
	}
	bismika_style( 'print', 'print.css', array( 'bismika-base' ), 'print' );

	/* Font sizes from Theme Options, Colours and Type. */
	$body    = (int) bismika_opt( 'bismika_body_font_size' );
	$article = (int) bismika_opt( 'bismika_article_font_size' );
	wp_add_inline_style( 'bismika-base', sprintf( ':root{--bismika-body-size:%dpx;--bismika-article-size:%dpx}', max( 15, min( 22, $body ) ), max( 16, min( 24, $article ) ) ) );
	/* Masthead buttons (3.0.14): CONTRIBUTE and CONTACT colours from Theme Options, Colours. */
	$contribute = sanitize_hex_color( (string) bismika_opt( 'bismika_color_contribute' ) );
	$contact    = sanitize_hex_color( (string) bismika_opt( 'bismika_color_contact' ) );
	wp_add_inline_style( 'bismika-base', ':root{--bm-contribute:' . ( $contribute ? $contribute : '#2e7d32' ) . ';--bm-contact:' . ( $contact ? $contact : '#1565c0' ) . '}' );

	wp_enqueue_script( 'bismika-theme', BISMIKA_URI . '/assets/js/theme.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	/* Parallax on the large pictures (3.0.16; Theme Options, General, Motion). */
	$depth = array( 'strong' => 0.16, 'gentle' => 0.08 );
	$level = (string) bismika_opt( 'bismika_parallax' );
	if ( isset( $depth[ $level ] ) && ( is_front_page() || is_singular() || is_archive() ) ) {
		wp_enqueue_script( 'bismika-parallax', BISMIKA_URI . '/assets/js/parallax.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_localize_script( 'bismika-parallax', 'bismikaParallax', array( 'strength' => $depth[ $level ] ) );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

/** Whether the current page uses the Reader guide template. */
function bismika_is_guide() {
	if ( ! is_page() ) {
		return false;
	}
	$slug = get_page_template_slug( get_queried_object_id() );
	return 'page-guide' === $slug;
}

/* Editor: the same base styles inside the canvas, plus editor-only rules. */
add_action( 'after_setup_theme', function () {
	add_editor_style( array( 'assets/css/base.css', 'assets/css/header.css', 'assets/css/footer.css', 'assets/css/overlay.css', 'assets/css/home.css', 'assets/css/single.css', 'assets/css/archive.css', 'assets/css/scripts.css', 'assets/css/editor.css' ) );
} );

/* Lazy-load content images below the first one (older posts carry raw <img>). */
add_filter( 'the_content', 'bismika_lazy_load_images', 20 );
function bismika_lazy_load_images( $content ) {
	if ( ! is_singular() ) {
		return $content;
	}
	$first = true;
	return preg_replace_callback(
		'/<img\b(?![^>]*\bloading=)([^>]*)>/i',
		static function ( $m ) use ( &$first ) {
			if ( $first ) {
				$first = false;
				return $m[0];
			}
			return '<img loading="lazy"' . ( preg_match( '/\bdecoding=/i', $m[1] ) ? '' : ' decoding="async"' ) . $m[1] . '>';
		},
		$content
	);
}
