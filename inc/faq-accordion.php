<?php
/**
 * inc/faq-accordion.php: the Rank Math FAQ as an accordion, from the theme (3.0.100).
 *
 * The plugin "Convert Rank Math FAQ to Accordion" did this before. On
 * 27 November 2026 its script on the live site (assets/js/
 * inb-rm-faq-accordion.min.js) was found to carry an obfuscated loader
 * appended after the plugin's own 1,701 bytes, which fetched a script from
 * latoem.biz. The theme no longer loads the plugin's files: it removes the
 * plugin's script, its two stylesheets and their inline settings, and does
 * the same work with its own script (assets/js/faq-accordion.js, no jQuery)
 * and styles (assets/css/faq-accordion.css) in the active colour scheme.
 * Deactivate and delete the plugin; nothing here depends on it.
 *
 * @package Bismika_Allahuma
 * @since   3.0.100
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', static function () {
	foreach ( array( 'inb-rm-faq-accordion-scriptjs', 'inb-rm-faq-accordion-script', 'inb-rm-faq-accordion' ) as $handle ) {
		wp_dequeue_script( $handle );
		wp_deregister_script( $handle );
	}
	foreach ( array( 'inb-rm-faq-accordion', 'inb-rm-faq-accordion-counter' ) as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}
	if ( ! is_singular() || false === strpos( (string) get_post_field( 'post_content', get_queried_object_id() ), 'rank-math/faq-block' ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-faq-accordion', BISMIKA_URI . '/assets/css/faq-accordion.css', array(), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-faq-accordion', BISMIKA_URI . '/assets/js/faq-accordion.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 100 );

/* Any copy of the plugin's script printed some other way is refused too. */
add_filter( 'script_loader_src', static function ( $src ) {
	return false !== strpos( (string) $src, 'convert-rank-math-faq-to-accordion' ) ? false : $src;
}, 100 );

