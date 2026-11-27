<?php
/**
 * inc/security-headers.php — Conservative security header fallbacks.
 *
 * Emits a minimal set of well-supported security headers from the theme
 * for sites without a server/CDN/security-plugin layer setting them.
 * If a header is already present (set by Apache/Nginx/CDN/plugin) this
 * module leaves it alone — it never overrides upstream policy.
 *
 * Headers emitted (front-end only, never wp-admin or REST):
 *   - X-Content-Type-Options: nosniff
 *   - Referrer-Policy: strict-origin-when-cross-origin
 *   - Permissions-Policy: a small deny-list of features the theme does not use
 *   - Strict-Transport-Security (3.0.100, HTTPS only, one year, no preload)
 *   - Cross-Origin-Opener-Policy: same-origin-allow-popups (3.0.100)
 *   - Content-Security-Policy: frame-ancestors 'self' (3.0.3), so other sites
 *     cannot frame the pages; WordPress's own /embed/ views stay frameable.
 *     It limits who frames this site, not what this site embeds.
 *
 * Deliberately NOT emitted from a theme (too site-specific, too easy to break):
 *   - A full Content-Security-Policy (scripts, styles, images)
 *
 * Each emission can be filtered or disabled:
 *   add_filter( 'bismika_security_headers', '__return_empty_array' );
 *
 * @package Bismika_Allahuma
 * @since   2.14.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'send_headers', 'bismika_send_security_headers' );

/**
 * @param WP|null $wp The request, parsed (send_headers runs before the query).
 */
function bismika_send_security_headers( $wp = null ) {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	if ( headers_sent() ) {
		return;
	}

	$defaults = [
		'X-Content-Type-Options' => 'nosniff',
		'Referrer-Policy'        => 'strict-origin-when-cross-origin',
		'Permissions-Policy'     => 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), magnetometer=(), gyroscope=(), accelerometer=()',
	];
	/* Embeds of this site's posts on other sites must stay frameable. */
	$is_embed = $wp instanceof WP && ! empty( $wp->query_vars['embed'] );
	if ( ! $is_embed ) {
		$defaults['Content-Security-Policy'] = "frame-ancestors 'self'; object-src 'none'; base-uri 'self'";
	}
	/* 3.0.100: HSTS on HTTPS responses (one year, no preload), and window isolation that still lets ads and consent open their pop-ups. */
	if ( is_ssl() ) {
		$defaults['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
	}
	$defaults['Cross-Origin-Opener-Policy'] = 'same-origin-allow-popups';

	/**
	 * Filter the headers emitted by the theme.
	 * Return an empty array to disable. Set a value to '' to skip a single header.
	 */
	$headers = apply_filters( 'bismika_security_headers', $defaults );

	$already_set = array_change_key_case(
		array_fill_keys(
			array_map(
				static function ( $h ) {
					return trim( strtolower( strtok( $h, ':' ) ) );
				},
				headers_list()
			),
			true
		),
		CASE_LOWER
	);

	foreach ( $headers as $name => $value ) {
		if ( '' === $value ) {
			continue;
		}
		if ( isset( $already_set[ strtolower( $name ) ] ) ) {
			continue; // Upstream already set it; do not override.
		}
		header( $name . ': ' . $value, true );
	}
}
