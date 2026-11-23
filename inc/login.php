<?php
/**
 * inc/login.php: the sign-in screen in the site's own dress (3.0.1).
 *
 * wp-login.php (sign in, lost password, reset, register) shows the
 * Bismika Allahuma logo linked to the front page, the site's colours from
 * the active scheme, Bell MT and Montserrat. 3.0.44: a navy panel with the
 * gold star lattice, the white seal, the name and the tagline beside the
 * form, and a heading over the form for each screen.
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
		. '--bm-gold:#b8913a;--bm-logo:url(' . esc_url( BISMIKA_URI . '/assets/images/logo-circle-navy.webp' ) . ');--bm-logo-white:url(' . esc_url( BISMIKA_URI . '/assets/images/logo-circle-white.webp' ) . ');'
		. '--bm-lattice:url(' . esc_url( BISMIKA_URI . '/assets/images/motifs/lattice.svg' ) . ')}';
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

/* A heading over the form, for each screen (3.0.44). */
add_filter( 'login_message', static function ( $message ) {
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$titles = array(
		'login'        => array( __( 'Sign in', 'bismika' ), __( 'The editors’ desk of Bismika Allahuma.', 'bismika' ) ),
		'lostpassword' => array( __( 'Reset your password', 'bismika' ), __( 'Enter your username or email address and a link to choose a new password will be sent to you.', 'bismika' ) ),
		'rp'           => array( __( 'Choose a new password', 'bismika' ), __( 'Use at least 12 characters, or the strong password suggested.', 'bismika' ) ),
		'resetpass'    => array( __( 'Choose a new password', 'bismika' ), __( 'Use at least 12 characters, or the strong password suggested.', 'bismika' ) ),
		'register'     => array( __( 'Register', 'bismika' ), __( 'Create an account on Bismika Allahuma.', 'bismika' ) ),
	);
	if ( ! isset( $titles[ $action ] ) ) {
		return $message;
	}
	/* WordPress's own line on the lost-password screen says the same as the lead. */
	if ( 'lostpassword' === $action ) {
		$message = '';
	}
	return '<h2 class="bismika-login__title">' . esc_html( $titles[ $action ][0] ) . '</h2><p class="bismika-login__lead">' . esc_html( $titles[ $action ][1] ) . '</p>' . $message;
} );

/* The language switcher adds nothing on a one-language site. */
add_filter( 'login_display_language_dropdown', '__return_false' );
