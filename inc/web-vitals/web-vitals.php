<?php
/**
 * inc/web-vitals/web-vitals.php: the Web Vitals feature (3.0.389).
 * Measures Core Web Vitals on real visits (web-vitals 6.2.3, Apache 2.0), keeps the latest
 * figures on the site and shows them under Appearance, Web Vitals. Google Analytics is optional.
 * Only the figure and the screen class (phone or computer) are kept: no address, visitor or time.
 *
 * @package Bismika_Allahuma
 * @since   3.0.389
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_VITALS_OPTION = 'bismika_web_vitals';
const BISMIKA_VITALS_KEEP   = 500; // Latest figures kept for each metric and screen class.

/** Metric => array( good up to, poor above, largest accepted ), by Google's thresholds. */
function bismika_vitals_metrics(): array {
	return array(
		'LCP'  => array( 2500, 4000, 120000 ),
		'INP'  => array( 200, 500, 60000 ),
		'CLS'  => array( 0.1, 0.25, 50 ),
		'FCP'  => array( 1800, 3000, 120000 ),
		'TTFB' => array( 800, 1800, 120000 ),
	);
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! bismika_opt( 'bismika_vitals_on' ) || current_user_can( 'edit_posts' ) || is_preview() ) {
		return;
	}
	$args = array( 'in_footer' => true, 'strategy' => 'defer' );
	wp_enqueue_script( 'bismika-web-vitals', BISMIKA_URI . '/assets/js/vendor/web-vitals.js', array(), '6.2.3', $args );
	wp_enqueue_script( 'bismika-vitals', BISMIKA_URI . '/assets/js/vitals.js', array( 'bismika-web-vitals' ), BISMIKA_VERSION, $args );
	wp_add_inline_script(
		'bismika-vitals',
		'window.bismikaVitals=' . wp_json_encode( array(
			'url'       => esc_url_raw( rest_url( 'bismika/v1/vitals' ) ),
			'analytics' => (bool) bismika_opt( 'bismika_vitals_ga' ),
		) ) . ';',
		'before'
	);
}, 30 );

add_action( 'rest_api_init', function () {
	register_rest_route( 'bismika/v1', '/vitals', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true', // Visitors are not signed in; input is checked and capped below.
		'callback'            => 'bismika_vitals_collect',
	) );
} );

function bismika_vitals_collect( WP_REST_Request $request ): WP_REST_Response {
	$body = json_decode( substr( (string) $request->get_body(), 0, 2000 ), true );
	if ( ! bismika_opt( 'bismika_vitals_on' ) || ! is_array( $body ) || ! is_array( $body['m'] ?? null ) ) {
		return new WP_REST_Response( null, 204 );
	}
	$device = 'phone' === ( $body['d'] ?? '' ) ? 'phone' : 'computer';
	$store  = (array) get_option( BISMIKA_VITALS_OPTION, array() );
	foreach ( bismika_vitals_metrics() as $name => $limit ) {
		$value = $body['m'][ $name ] ?? null;
		if ( ! is_numeric( $value ) || $value < 0 || $value > $limit[2] ) {
			continue;
		}
		$list   = (array) ( $store[ $device ][ $name ] ?? array() );
		$list[] = round( (float) $value, 'CLS' === $name ? 3 : 0 );

		$store[ $device ][ $name ] = array_slice( $list, -BISMIKA_VITALS_KEEP );
	}
	update_option( BISMIKA_VITALS_OPTION, $store, false );
	return new WP_REST_Response( null, 204 );
}

add_action( 'admin_menu', function () {
	add_theme_page( __( 'Web Vitals', 'bismika' ), __( 'Web Vitals', 'bismika' ), 'manage_options', 'bismika-web-vitals', 'bismika_vitals_screen' );
} );

/** The report: the 75th percentile of the kept figures, which is the one Google judges a page by. */
function bismika_vitals_screen(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['bismika_vitals_clear'] ) && check_admin_referer( 'bismika_vitals_clear' ) ) {
		delete_option( BISMIKA_VITALS_OPTION );
	}
	$store = (array) get_option( BISMIKA_VITALS_OPTION, array() );
	echo '<div class="wrap"><h1>' . esc_html__( 'Web Vitals', 'bismika' ) . '</h1>';
	if ( ! bismika_opt( 'bismika_vitals_on' ) ) {
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Measuring is switched off (Theme Options, General, Web Vitals).', 'bismika' ) . '</p></div>';
	}
	echo '<p>' . esc_html__( 'Figures from real visits: three visits in four were at or below the figure shown. Signed-in editors are not counted.', 'bismika' ) . '</p>';
	foreach ( array( 'phone' => __( 'Phones', 'bismika' ), 'computer' => __( 'Computers', 'bismika' ) ) as $device => $label ) {
		echo '<h2>' . esc_html( $label ) . '</h2><table class="widefat striped" style="max-width:42em"><thead><tr><th>' . esc_html__( 'Measure', 'bismika' ) . '</th><th>' . esc_html__( 'Figure', 'bismika' ) . '</th><th>' . esc_html__( 'Rating', 'bismika' ) . '</th><th>' . esc_html__( 'Visits', 'bismika' ) . '</th></tr></thead><tbody>';
		foreach ( bismika_vitals_metrics() as $name => $limit ) {
			$list = array_values( (array) ( $store[ $device ][ $name ] ?? array() ) );
			$n    = count( $list );
			$show = '–';
			$rate = '–';
			if ( $n ) {
				sort( $list );
				$p75  = $list[ (int) ceil( 0.75 * $n ) - 1 ];
				$show = 'CLS' === $name ? number_format_i18n( $p75, 3 ) : number_format_i18n( $p75 ) . ' ms';
				$rate = $p75 <= $limit[0] ? __( 'Good', 'bismika' ) : ( $p75 <= $limit[1] ? __( 'Needs improvement', 'bismika' ) : __( 'Poor', 'bismika' ) );
			}
			echo '<tr><td>' . esc_html( $name ) . '</td><td>' . esc_html( $show ) . '</td><td>' . esc_html( $rate ) . '</td><td>' . (int) $n . '</td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'bismika_vitals_clear' );
	submit_button( __( 'Clear the figures', 'bismika' ), 'secondary', 'bismika_vitals_clear' );
	echo '</form></div>';
}
