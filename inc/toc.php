<?php
/**
 * inc/toc.php: the table of contents, built into the theme (3.0.1).
 *
 * The table itself is WP TOC (https://github.com/menj/wp-toc), bundled in
 * inc/wp-toc/ and loaded here as theme code. This file sets it up for the
 * site: Theme Options settings (Articles tab), the [toc] shortcode the
 * archive already uses, the site's colours, and Rank Math.
 *
 * WP TOC needs PHP 8.4. On older PHP it does not load and shows its own
 * notice to administrators; everything below then stays switched off, so
 * Rank Math is never told a table of contents exists when it does not.
 *
 * If the WP TOC plugin is active, it loads before the theme and its copy
 * wins (WP TOC checks WP_TOC_VERSION); this file then only adds the
 * settings, the shortcode alias and the colours to it.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

require_once BISMIKA_DIR . '/inc/wp-toc/wp-toc.php';

if ( ! defined( 'WP_TOC_VERSION' ) || ! class_exists( 'WP_TOC', false ) ) {
	// No WP TOC on this PHP: the archive's [toc] and its kin print nothing rather than their own text.
	add_action( 'init', function () {
		foreach ( array( 'toc', 'wp_toc', 'auto_toc' ) as $tag ) {
			if ( ! shortcode_exists( $tag ) ) {
				add_shortcode( $tag, '__return_empty_string' );
			}
		}
	}, 20 );
	return;
}

/** Whether the table of contents is switched on in Theme Options. */
function bismika_toc_on() {
	return (bool) bismika_opt( 'bismika_toc_on' );
}

/* Automatic table: only articles, from Theme Options. */
add_filter( 'wp_toc_auto_insert', function ( $settings ) {
	$settings['enabled']    = bismika_toc_on();
	$settings['post_types'] = array( 'post' );
	$settings['position']   = (string) bismika_opt( 'bismika_toc_position' );
	$settings['atts']       = array_merge( (array) ( $settings['atts'] ?? array() ), array( 'min' => (string) max( 2, (int) bismika_opt( 'bismika_toc_min' ) ) ) );
	return $settings;
} );

/* Defaults for every table, automatic or placed by shortcode. */
add_filter( 'wp_toc_default_atts', function ( $atts ) {
	$atts['title']       = (string) bismika_opt( 'bismika_toc_title' );
	$atts['tags']        = (string) bismika_opt( 'bismika_toc_levels' );
	$atts['collapsible'] = bismika_opt( 'bismika_toc_collapsible' ) ? 'true' : 'false';
	return $atts;
} );

/* Switched off: shortcodes print nothing and headings are left alone. */
add_filter( 'wp_toc_enabled', function ( $enabled ) {
	return $enabled && bismika_toc_on();
} );

/*
 * 34 archive articles carry a bare [toc] from the plugin the site used
 * before. Without a handler it printed as text; it now places the table
 * where the author put it.
 */
add_action( 'init', function () {
	if ( ! shortcode_exists( 'toc' ) ) {
		add_shortcode( 'toc', array( 'WP_TOC', 'shortcode' ) );
	}
}, 20 );

/* The site's colours, after WP TOC's own stylesheet. */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_singular() && bismika_toc_on() ) {
		wp_enqueue_style( 'bismika-toc', BISMIKA_URI . '/assets/css/toc.css', array( 'wp-toc' ), BISMIKA_VERSION );
	}
}, 20 );

/*
 * Rank Math's "Table of Contents" test looks only at active plugins, so a
 * table built into a theme fails it. Its editor reads the answer from
 * assessor.hasTOCPlugin, which reaches the page through this filter (the
 * one Rank Math's own TOC block uses); the theme adds itself there.
 */
add_filter( 'rank_math/metabox/post/values', function ( $values ) {
	if ( ! bismika_toc_on() || ! is_array( $values ) ) {
		return $values;
	}
	$found = $values['assessor']['hasTOCPlugin'] ?? array();
	$found = is_array( $found ) ? $found : array();
	$found['bismika/wp-toc'] = __( 'WP TOC (built into the Bismika Allahuma theme)', 'bismika' );
	$values['assessor']['hasTOCPlugin'] = $found;
	return $values;
} );

/**
 * FAQ sections stay out of the table (3.0.28): the section's heading
 * ("FAQs: Age of Aisha …", "Frequently-Asked Questions") and every heading
 * inside an FAQ block (Rank Math's h3 questions, and those of Yoast, AIOSEO
 * and SEOPress) get the class "no-toc", which WP TOC skips. Runs on
 * the_content before WP TOC (priority 12 or later) reads the headings, so
 * the copy of the table beside the text (inc/article.php) loses them too.
 * Theme Options, Articles, bismika_toc_skip_faq.
 */
function bismika_toc_skip_faq( $html ) {
	$html = (string) $html;
	if ( ! bismika_opt( 'bismika_toc_skip_faq' ) || ! preg_match( '~faq|frequently|questions~i', $html ) ) {
		return $html;
	}
	$mark = static function ( $tag ) {
		if ( preg_match( '~\bno-toc\b~', $tag ) ) {
			return $tag;
		}
		if ( preg_match( '~\bclass\s*=\s*(["\'])~i', $tag ) ) {
			return preg_replace( '~\bclass\s*=\s*(["\'])~i', 'class=$1no-toc ', $tag, 1 );
		}
		return preg_replace( '~^<(h[1-6])\b~i', '<$1 class="no-toc"', $tag, 1 );
	};
	/* The section's own heading: "FAQ", "FAQs", "Frequently Asked Questions", with or without a hyphen. */
	$html = preg_replace_callback(
		'~(<h([1-6])\b[^>]*>)(\s*(?:<[^>]+>\s*)*(?:FAQs?\b|Frequently[\s\x{2010}-]+Asked\s+Questions\b))~iu',
		static function ( $m ) use ( $mark ) {
			return $mark( $m[1] ) . $m[3];
		},
		$html
	);
	/* Questions inside FAQ blocks, by the class each plugin gives them. */
	$html = preg_replace_callback(
		'~<h[1-6]\b[^>]*\bclass\s*=\s*(["\'])[^"\']*\b(?:rank-math-question|schema-faq-question|aioseo-faq-block-question|wpseopress-faq-question)\b[^>]*>~i',
		static function ( $m ) use ( $mark ) {
			return $mark( $m[0] );
		},
		$html
	);
	return $html;
}
add_filter( 'the_content', 'bismika_toc_skip_faq', 11 );
