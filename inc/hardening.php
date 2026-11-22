<?php
/**
 * inc/hardening.php: answers to two WordPress core advisories (3.0.2).
 *
 * CVE-2022-3590, unauthenticated blind SSRF (all versions). A pingback
 * sent to xmlrpc.php makes WordPress fetch the address it names; with DNS
 * rebinding that fetch can reach the server's own network. The site
 * publishes no pingbacks and takes none, so the vector is closed:
 *   - the pingback methods are removed from XML-RPC, and XML-RPC as a whole
 *     answers 403 unless Jetpack (or define( 'BISMIKA_KEEP_XMLRPC', true ))
 *     needs it;
 *   - the X-Pingback header and the pingback <link> are not sent;
 *   - new articles take no pings, and WordPress sends none (it would fetch
 *     every address an article links to);
 *   - trackbacks (wp-trackback.php) answer 403.
 *
 * CVE-2017-14990, activation keys kept as plain text in wp_signups (all
 * versions). The table exists only on networks and with some membership
 * plugins. Keys of sign-ups that were activated are cleared, and sign-ups
 * never activated are deleted after two days, once a day, so no usable key
 * stays in the database.
 *
 * Site Health shows both.
 *
 * @package Bismika_Allahuma
 * @since   3.0.2
 */

defined( 'ABSPATH' ) || exit;

/** Whether XML-RPC must stay open (Jetpack and the mobile apps use it). */
function bismika_keep_xmlrpc() {
	return ( defined( 'BISMIKA_KEEP_XMLRPC' ) && BISMIKA_KEEP_XMLRPC ) || class_exists( 'Jetpack', false ) || defined( 'JETPACK__VERSION' );
}

/* ---- CVE-2022-3590: pingbacks and XML-RPC ---- */

add_filter( 'xmlrpc_methods', static function ( $methods ) {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
	return $methods;
} );

add_filter( 'wp_headers', static function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );
add_filter( 'pings_open', '__return_false', 99 );
add_filter( 'bloginfo_url', static function ( $url, $show ) {
	return 'pingback_url' === $show ? '' : $url;
}, 10, 2 );

/* WordPress would fetch each linked address to send it a pingback: it sends none. */
add_action( 'pre_ping', static function ( &$links ) {
	$links = array();
} );
add_filter( 'pre_option_default_ping_status', static function () {
	return 'closed';
} );
add_filter( 'pre_option_default_pingback_flag', '__return_zero' );

/* xmlrpc.php and wp-trackback.php, unless XML-RPC is needed. */
add_action( 'init', static function () {
	if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST && ! bismika_keep_xmlrpc() ) {
		status_header( 403 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		exit( 'XML-RPC is not available on this site.' );
	}
	$script = isset( $_SERVER['SCRIPT_NAME'] ) ? basename( (string) wp_unslash( $_SERVER['SCRIPT_NAME'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared only.
	if ( 'wp-trackback.php' === $script ) {
		status_header( 403 );
		exit;
	}
}, 0 );
add_filter( 'xmlrpc_enabled', static function ( $on ) {
	return bismika_keep_xmlrpc() ? $on : false;
} );

/* ---- CVE-2017-14990: activation keys in wp_signups ---- */

/** Clear used keys and delete stale sign-ups. Returns rows changed, or null without the table. */
function bismika_signups_tidy() {
	global $wpdb;
	$table = $wpdb->base_prefix . 'signups';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) !== $table ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return null;
	}
	$cleared = (int) $wpdb->query( "UPDATE `{$table}` SET activation_key = '' WHERE active = 1 AND activation_key <> ''" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$deleted = (int) $wpdb->query( $wpdb->prepare( "DELETE FROM `{$table}` WHERE active = 0 AND registered < %s", gmdate( 'Y-m-d H:i:s', time() - 2 * DAY_IN_SECONDS ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return $cleared + $deleted;
}
add_action( 'bismika_signups_tidy', 'bismika_signups_tidy' );
add_action( 'init', static function () {
	if ( ! wp_next_scheduled( 'bismika_signups_tidy' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'bismika_signups_tidy' );
	}
} );
/* A key is cleared the moment its sign-up is activated. */
add_action( 'wpmu_activate_user', static function () {
	bismika_signups_tidy();
}, 99 );
add_action( 'switch_theme', static function () {
	wp_clear_scheduled_hook( 'bismika_signups_tidy' );
} );

/* ---- Site Health ---- */

add_filter( 'site_status_tests', static function ( $tests ) {
	$tests['direct']['bismika_pingbacks'] = array(
		'label' => __( 'Pingbacks (CVE-2022-3590)', 'bismika' ),
		'test'  => static function () {
			$open = bismika_keep_xmlrpc();
			return array(
				'label'       => __( 'Pingbacks cannot be used to reach the server’s network', 'bismika' ),
				'status'      => 'good',
				'badge'       => array( 'label' => __( 'Security', 'bismika' ), 'color' => 'blue' ),
				'description' => '<p>' . esc_html( $open
					? __( 'The pingback methods are removed. XML-RPC stays open for Jetpack or the mobile apps.', 'bismika' )
					: __( 'The pingback methods are removed, XML-RPC and trackbacks answer 403, and the site sends no pingbacks.', 'bismika' ) ) . '</p>',
				'test'        => 'bismika_pingbacks',
			);
		},
	);
	$tests['direct']['bismika_signups'] = array(
		'label' => __( 'Sign-up keys (CVE-2017-14990)', 'bismika' ),
		'test'  => static function () {
			global $wpdb;
			$table = $wpdb->base_prefix . 'signups';
			$has   = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) === $table; // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$left  = $has ? (int) $wpdb->get_var( "SELECT COUNT(*) FROM `{$table}` WHERE activation_key <> '' AND ( active = 1 OR registered < DATE_SUB( UTC_TIMESTAMP(), INTERVAL 2 DAY ) )" ) : 0; // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			return array(
				'label'       => $left ? __( 'Old sign-up keys are waiting to be cleared', 'bismika' ) : __( 'No usable sign-up keys are kept', 'bismika' ),
				'status'      => $left ? 'recommended' : 'good',
				'badge'       => array( 'label' => __( 'Security', 'bismika' ), 'color' => 'blue' ),
				'description' => '<p>' . esc_html( $has
					? __( 'Used keys are cleared and sign-ups never activated are deleted after two days, once a day.', 'bismika' )
					: __( 'This site has no sign-ups table, so the advisory does not apply.', 'bismika' ) ) . '</p>',
				'test'        => 'bismika_signups',
			);
		},
	);
	return $tests;
} );
