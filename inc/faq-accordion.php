<?php
/**
 * inc/faq-accordion.php: the Rank Math FAQ accordion defers to the plugin (3.0.171).
 *
 * The owner's rule (2026-12-04): every Rank Math FAQ block is shown as an
 * accordion by the plugin "Convert Rank Math FAQ to Accordion"; the theme
 * does not handle the block alone. While the plugin is active and its
 * script is clean, the theme leaves its files, settings and output alone.
 *
 * On 27 November 2026 the plugin's script on the live site
 * (assets/js/inb-rm-faq-accordion.min.js) was found to carry an obfuscated
 * loader appended after the plugin's own 1,701 bytes, which fetched a script
 * from latoem.biz (3.0.100). So the theme checks that file: a copy over
 * 4 KB, or one holding the loader's marks, is refused and the plugin is
 * flagged to administrators for a fresh install from WordPress.org. Only
 * then, or when the plugin is not active, does the theme's own accordion
 * (assets/js/faq-accordion.js, assets/css/faq-accordion.css) stand in, so no
 * FAQ is ever left as plain text.
 *
 * @package Bismika_Allahuma
 * @since   3.0.100
 */

defined( 'ABSPATH' ) || exit;

/**
 * State of the FAQ accordion plugin: 'clean', 'tainted' or 'absent'.
 *
 * @return string
 */
function bismika_faq_plugin_state() {
	static $state = null;
	if ( null !== $state ) {
		return $state;
	}
	$main = 'convert-rank-math-faq-to-accordion/convert-rank-math-faq-to-accordion.php';
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	$active = is_plugin_active( $main );
	if ( ! $active ) {
		foreach ( (array) get_option( 'active_plugins', array() ) as $p ) {
			if ( 0 === strpos( (string) $p, 'convert-rank-math-faq-to-accordion/' ) ) {
				$active = true;
				break;
			}
		}
	}
	if ( ! $active ) {
		$state = 'absent';
		return $state;
	}
	$state = 'clean';
	$dir   = WP_PLUGIN_DIR . '/convert-rank-math-faq-to-accordion';
	$files = is_dir( $dir ) ? (array) glob( $dir . '/assets/js/*.js' ) : array();
	foreach ( $files as $file ) {
		$size = (int) filesize( $file );
		$body = $size > 0 && $size < 262144 ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( $size > 4096 || preg_match( '~latoem|atob\(|new Function\(|eval\(|fromCharCode~i', $body ) ) {
			$state = 'tainted';
			break;
		}
	}
	return $state;
}

add_action( 'wp_enqueue_scripts', static function () {
	$state = bismika_faq_plugin_state();
	if ( 'clean' === $state ) {
		return; // The plugin handles every FAQ block.
	}
	if ( 'tainted' === $state ) {
		foreach ( array( 'inb-rm-faq-accordion-scriptjs', 'inb-rm-faq-accordion-script', 'inb-rm-faq-accordion' ) as $handle ) {
			wp_dequeue_script( $handle );
			wp_deregister_script( $handle );
		}
		foreach ( array( 'inb-rm-faq-accordion', 'inb-rm-faq-accordion-counter' ) as $handle ) {
			wp_dequeue_style( $handle );
			wp_deregister_style( $handle );
		}
	}
	if ( ! is_singular() || false === strpos( (string) get_post_field( 'post_content', get_queried_object_id() ), 'rank-math/faq-block' ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-faq-accordion', BISMIKA_URI . '/assets/css/faq-accordion.css', array(), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-faq-accordion', BISMIKA_URI . '/assets/js/faq-accordion.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 100 );

/* A tainted copy of the plugin's script is refused however it is printed. */
add_filter( 'script_loader_src', static function ( $src ) {
	return ( 'tainted' === bismika_faq_plugin_state() && false !== strpos( (string) $src, 'convert-rank-math-faq-to-accordion' ) ) ? false : $src;
}, 100 );

/* Administrators are told when the plugin's script must be reinstalled. */
add_action( 'admin_notices', static function () {
	if ( ! current_user_can( 'activate_plugins' ) || 'tainted' !== bismika_faq_plugin_state() ) {
		return;
	}
	echo '<div class="notice notice-error"><p>' . esc_html__( 'Convert Rank Math FAQ to Accordion: its script holds code the plugin does not ship (the loader found on 27 November 2026). The theme has blocked it and shows the FAQ itself. Delete the plugin and install it fresh from WordPress.org; the FAQ blocks then go back to the plugin.', 'bismika' ) . '</p></div>';
} );
