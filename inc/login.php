<?php
/**
 * inc/login.php: the sign-in screen in the site's own dress (3.0.1).
 *
 * wp-login.php (sign in, lost password, reset, register) shows the
 * Bismika Allahuma logo linked to the front page, the site's colours from
 * the active scheme, Bell MT and Montserrat, and the site's background.
 * Styles: assets/css/login.css.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

add_action( 'login_enqueue_scripts', static function () {
	wp_enqueue_style( 'bismika-login', BISMIKA_URI . '/assets/css/login.css', array( 'login' ), BISMIKA_VERSION );
	$c     = function_exists( 'bismika_colours' ) ? bismika_colours() : array( 'accent' => '#4267b2', 'dark' => '#15274c', 'light' => '#f0f3f9', 'text' => '#333333', 'red' => '#c62828' );
	$fonts = BISMIKA_URI . '/assets/fonts';
	$css   = '@font-face{font-family:"Bell MT";src:url(' . esc_url( $fonts . '/bell-mt.woff' ) . ') format("woff");font-weight:400;font-display:swap}'
		. '@font-face{font-family:"Bell MT";src:url(' . esc_url( $fonts . '/bell-mt-grassetto.woff' ) . ') format("woff");font-weight:700;font-display:swap}'
		. ':root{--bm-accent:' . $c['accent'] . ';--bm-navy:' . $c['dark'] . ';--bm-light:' . $c['light'] . ';--bm-text:' . $c['text'] . ';--bm-red:' . $c['red'] . ';'
		. '--bm-logo:url(' . esc_url( BISMIKA_URI . '/assets/images/logo-circle-navy.webp' ) . ');--bm-bg:url(' . esc_url( BISMIKA_URI . '/assets/images/bg-site.avif' ) . ')}';
	wp_add_inline_style( 'bismika-login', $css );
	foreach ( array( 400 => 'regular', 600 => 'semibold', 700 => 'bold' ) as $weight => $file ) {
		wp_add_inline_style( 'bismika-login', '@font-face{font-family:Montserrat;src:url(' . esc_url( $fonts . '/montserrat-' . $file . '.woff2' ) . ') format("woff2");font-weight:' . $weight . ';font-display:swap}' );
	}
} );

add_filter( 'login_headerurl', static function () {
	return home_url( '/' );
} );

add_filter( 'login_headertext', static function () {
	return get_bloginfo( 'name' );
} );

/* The language switcher adds nothing on a one-language site. */
add_filter( 'login_display_language_dropdown', '__return_false' );
