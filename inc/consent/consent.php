<?php
/**
 * inc/consent/consent.php: cookie consent, built in (3.0.2).
 *
 * Two parts:
 *
 * 1. The shared consent interface that WordPress plugins ask before they
 *    set a cookie (Site Kit, WooCommerce, Jetpack and others): the PHP
 *    functions wp_has_consent(), wp_set_consent(), wp_get_consent_type(),
 *    wp_has_service_consent(), wp_set_service_consent(),
 *    wp_is_service_denied(), wp_add_cookie_info(), wp_get_cookie_info()
 *    and their JavaScript twins, with the standard consent categories
 *    (functional, preferences, statistics, statistics-anonymous,
 *    marketing), the standard wp_consent_* cookies and the standard
 *    filters and events. The names are the interface's own, so any plugin
 *    written for it works unchanged; they are defined here only when
 *    nothing else defines them.
 *
 * 2. The reader's side, set in Theme Options, Privacy: a quiet bar at the
 *    foot of the page asking once, a panel to choose by category, and a
 *    "Cookie settings" link in the footer to change one's mind. With
 *    consent switched on, the theme's own Google tags start in Google's
 *    consent mode with storage denied and follow the reader's choice;
 *    AdSense honours the same signal.
 *
 * With "Ask for consent" off (the default) nothing is shown and every
 * category reads as allowed, which is what the interface specifies for a
 * site without consent management.
 *
 * If a separate plugin provides the interface, the theme leaves it to that
 * plugin and inc/compat/absorbed.php takes over from it.
 *
 * Styles: assets/css/consent.css. Script: assets/js/consent.js.
 *
 * @package Bismika_Allahuma
 * @since   3.0.2
 */

defined( 'ABSPATH' ) || exit;

/** Whether the theme provides the interface on this request. */
function bismika_consent_provides() {
	static $on = null;
	if ( null === $on ) {
		$on = ! ( function_exists( 'bismika_absorbed_loaded' ) && bismika_absorbed_loaded( 'consent' ) );
	}
	return $on;
}

/** The site's consent mode: '' (none), optin or optout. */
function bismika_consent_mode() {
	$mode = (string) bismika_opt( 'bismika_consent_mode', '' );
	return in_array( $mode, array( 'optin', 'optout' ), true ) ? $mode : '';
}

/**
 * Settings and the cookie register.
 */
final class Bismika_Consent {

	/** @var array<string, array> Cookies registered with wp_add_cookie_info(). */
	public static $cookies = array();

	public static function types() {
		return (array) apply_filters( 'wp_consent_types', array( 'optin', 'optout' ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- the interface's own hook.
	}

	public static function categories() {
		return (array) apply_filters( 'wp_consent_categories', array( 'functional', 'preferences', 'statistics', 'statistics-anonymous', 'marketing' ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	}

	public static function values() {
		return (array) apply_filters( 'wp_consent_values', array( 'allow', 'deny' ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	}

	public static function prefix() {
		return (string) apply_filters( 'wp_consent_cookie_prefix', 'wp_consent' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	}

	public static function days() {
		return (int) apply_filters( 'wp_cookie_expiration', (int) bismika_opt( 'bismika_consent_days', 180 ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	}

	/** The services cookie as an array. */
	public static function services_cookie() {
		$name = self::prefix() . '_consented_services';
		if ( ! isset( $_COOKIE[ $name ] ) ) {
			return array();
		}
		$list = json_decode( sanitize_text_field( wp_unslash( $_COOKIE[ $name ] ) ), true );
		return is_array( $list ) ? $list : array();
	}

	public static function add( $name, $service, $category, $expires, $function, $data = '', $member = false, $admin = false, $type = 'HTTP', $domain = '' ) {
		self::$cookies[ $name ] = array(
			'plugin_or_service'     => sanitize_text_field( $service ),
			'category'              => wp_validate_consent_category( $category ),
			'expires'               => sanitize_text_field( $expires ),
			'function'              => sanitize_text_field( $function ),
			'collectedPersonalData' => sanitize_text_field( $data ),
			'memberCookie'          => (bool) $member,
			'administratorCookie'   => (bool) $admin,
			'domain'                => esc_url_raw( $domain ? $domain : site_url() ),
			'type'                  => sanitize_text_field( $type ),
		);
	}

	/** Services that registered cookies. */
	public static function services( $skip_admin = false ) {
		$out = array();
		foreach ( self::$cookies as $c ) {
			if ( $skip_admin && $c['administratorCookie'] ) {
				continue;
			}
			$out[] = $c['plugin_or_service'] ? $c['plugin_or_service'] : 'general';
		}
		return array_values( array_unique( $out ) );
	}

	/** A service's strictest category (marketing when unknown). */
	public static function service_category( $service ) {
		$found = array();
		foreach ( self::$cookies as $c ) {
			if ( $c['plugin_or_service'] === $service ) {
				$found[] = $c['category'];
			}
		}
		foreach ( array_reverse( self::categories() ) as $cat ) {
			if ( in_array( $cat, $found, true ) ) {
				return $cat;
			}
		}
		return 'marketing';
	}

	/** Services and their categories, for the script. */
	public static function service_info() {
		$out = array();
		foreach ( self::services( true ) as $s ) {
			$out[] = array( 'name' => $s, 'category' => self::service_category( $s ) );
		}
		return $out;
	}
}

/* ---------------------------------------------------------------
   The interface (defined only when nothing else defines it)
   --------------------------------------------------------------- */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- these names are the shared interface's.
if ( bismika_consent_provides() && ! function_exists( 'wp_has_consent' ) ) {

	if ( ! defined( 'WP_CONSENT_API_VERSION' ) ) {
		/* Plugins check this constant to know the interface is present. */
		define( 'WP_CONSENT_API_VERSION', '2.1.0' );
	}

	function wp_validate_consent_type( string $consent_type ): string {
		return in_array( $consent_type, Bismika_Consent::types(), true ) ? $consent_type : '';
	}

	function wp_validate_consent_value( string $value ): string {
		return in_array( $value, Bismika_Consent::values(), true ) ? $value : '';
	}

	function wp_validate_consent_category( string $category ): string {
		return in_array( $category, Bismika_Consent::categories(), true ) ? $category : 'functional';
	}

	function wp_validate_consent_service( string $service ): string {
		return in_array( $service, Bismika_Consent::services(), true ) ? $service : sanitize_text_field( $service );
	}

	function wp_get_consent_type(): string {
		return (string) apply_filters( 'wp_get_consent_type', bismika_consent_mode() );
	}

	function wp_has_consent( string $category, ?string $requested_by = null ): bool {
		$type     = wp_get_consent_type();
		$category = wp_validate_consent_category( $category );
		$cookie   = Bismika_Consent::prefix() . '_' . $category;
		$value    = isset( $_COOKIE[ $cookie ] ) ? sanitize_key( wp_unslash( $_COOKIE[ $cookie ] ) ) : null;
		if ( ! $type ) {
			$has = true;
		} elseif ( false !== strpos( $type, 'optout' ) && null === $value ) {
			$has = true;
		} else {
			$has = 'allow' === $value;
		}
		return (bool) apply_filters( 'wp_has_consent', $has, $category, $requested_by );
	}

	function wp_has_service_consent( string $service, ?string $requested_by = null ): bool {
		$service = wp_validate_consent_service( $service );
		if ( '' === $service ) {
			return false;
		}
		$list = Bismika_Consent::services_cookie();
		if ( ! isset( $list[ $service ] ) ) {
			return wp_has_consent( Bismika_Consent::service_category( $service ), $requested_by );
		}
		return (bool) apply_filters( 'wp_has_service_consent', (bool) $list[ $service ], $service, $requested_by );
	}

	function wp_is_service_denied( string $service, ?string $requested_by = null ): bool {
		$service = wp_validate_consent_service( $service );
		$list    = Bismika_Consent::services_cookie();
		if ( '' === $service || ! isset( $list[ $service ] ) ) {
			return false;
		}
		return (bool) apply_filters( 'wp_is_service_denied', ! $list[ $service ], $service, $requested_by );
	}

	function wp_set_service_consent( string $service, bool $consented ): void {
		$service = wp_validate_consent_service( $service );
		if ( '' === $service || headers_sent() ) {
			return;
		}
		$list             = Bismika_Consent::services_cookie();
		$before           = $list[ $service ] ?? null;
		$list[ $service ] = $consented;
		setcookie( Bismika_Consent::prefix() . '_consented_services', (string) wp_json_encode( $list ), array( 'expires' => time() + wp_consent_api_cookie_expiration() * DAY_IN_SECONDS, 'path' => '/', 'secure' => is_ssl(), 'samesite' => 'Lax' ) );
		if ( $before !== $consented ) {
			do_action( 'wp_consent_api_status_change_service', $service, $consented );
		}
	}

	function wp_consent_api_cookie_expiration(): int {
		return (int) apply_filters( 'wp_consent_api_cookie_expiration', Bismika_Consent::days() );
	}

	function wp_set_consent( string $category, string $value ): void {
		$value    = wp_validate_consent_value( (string) apply_filters( 'wp_set_consent_value', $value ) );
		$category = wp_validate_consent_category( $category );
		if ( headers_sent() ) {
			return;
		}
		setcookie( Bismika_Consent::prefix() . '_' . $category, $value, array( 'expires' => time() + wp_consent_api_cookie_expiration() * DAY_IN_SECONDS, 'path' => '/', 'secure' => is_ssl(), 'samesite' => 'Lax' ) );
	}

	function consent_api_registered( $plugin ) {
		return (bool) apply_filters( "wp_consent_api_registered_{$plugin}", false );
	}

	function wp_add_cookie_info( string $name, string $plugin_or_service, string $category, string $expires, string $cookie_function, string $collected_personal_data = '', bool $member_cookie = false, bool $administrator_cookie = false, string $type = 'HTTP', string $domain = '' ): void {
		Bismika_Consent::add( $name, $plugin_or_service, $category, $expires, $cookie_function, $collected_personal_data, $member_cookie, $administrator_cookie, $type, $domain );
	}

	function wp_get_cookie_info( $name = false ) {
		return ( $name && isset( Bismika_Consent::$cookies[ $name ] ) ) ? Bismika_Consent::$cookies[ $name ] : Bismika_Consent::$cookies;
	}
}
// phpcs:enable

/* The theme's own cookies, so the register is complete. */
add_action( 'init', static function () {
	if ( ! function_exists( 'wp_add_cookie_info' ) ) {
		return;
	}
	wp_add_cookie_info( 'comment_author', 'WordPress comments', 'preferences', __( 'One year', 'bismika' ), __( 'Remembers your name, email and website for the next comment', 'bismika' ), __( 'Name, email, website', 'bismika' ) );
	wp_add_cookie_info( Bismika_Consent::prefix() . '_*', 'Cookie consent', 'functional', sprintf( /* translators: %d: days */ __( '%d days', 'bismika' ), Bismika_Consent::days() ), __( 'Remembers your cookie choices', 'bismika' ) );
	if ( bismika_opt( 'bismika_analytics_id' ) ) {
		wp_add_cookie_info( '_ga', 'Google Analytics', 'statistics', __( 'Two years', 'bismika' ), __( 'Counts visits and pages read', 'bismika' ), __( 'A random visitor ID', 'bismika' ), false, false, 'HTTP', 'google.com' );
	}
	if ( bismika_opt( 'bismika_ads_enabled' ) ) {
		wp_add_cookie_info( '__gads', 'Google AdSense', 'marketing', __( 'Thirteen months', 'bismika' ), __( 'Chooses and measures the ads shown', 'bismika' ), __( 'A random visitor ID', 'bismika' ), false, false, 'HTTP', 'google.com' );
	}
}, 20 );

/* Comment cookies follow the reader's preference choice instead of a checkbox (only while consent is asked for). */
add_action( 'init', static function () {
	if ( ! bismika_consent_provides() || '' === bismika_consent_mode() ) {
		return;
	}
	remove_action( 'set_comment_cookies', 'wp_set_comment_cookies', 10 );
	add_action( 'set_comment_cookies', static function ( $comment, $user ) {
		wp_set_comment_cookies( $comment, $user, wp_has_consent( 'preferences' ) );
	}, 10, 2 );
	add_filter( 'comment_form_default_fields', static function ( $fields ) {
		unset( $fields['cookies'] );
		return $fields;
	} );
} );

/* Google consent mode: before any Google tag, storage starts denied (opt-in) or granted (opt-out) and follows the choice. */
add_action( 'wp_head', static function () {
	$mode = bismika_consent_mode();
	if ( ! bismika_consent_provides() || '' === $mode ) {
		return;
	}
	$state = 'optin' === $mode ? 'denied' : 'granted';
	$map   = array(
		'ad_storage'         => 'marketing',
		'ad_user_data'       => 'marketing',
		'ad_personalization' => 'marketing',
		'analytics_storage'  => 'statistics',
	);
	$js    = 'window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}';
	$js   .= 'gtag("consent","default",' . wp_json_encode( array_merge( array_fill_keys( array_keys( $map ), $state ), array( 'functionality_storage' => 'granted', 'security_storage' => 'granted', 'wait_for_update' => 500 ) ) ) . ');';
	/* A returning reader's choice applies before the tags load. */
	$js .= '(function(m,p){var u={},c=document.cookie,k,v;for(k in m){v=(new RegExp("(?:^|; )"+p+"_"+m[k]+"=([^;]*)")).exec(c);if(v){u[k]=v[1]==="allow"?"granted":"denied";}}if(Object.keys(u).length){gtag("consent","update",u);}})(' . wp_json_encode( $map ) . ',' . wp_json_encode( Bismika_Consent::prefix() ) . ');';
	echo '<script id="bismika-consent-default">' . $js . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from JSON above.
}, 0 );

/* The script (the interface's browser half) and, when consent is asked for, the bar. */
add_action( 'wp_enqueue_scripts', static function () {
	if ( ! bismika_consent_provides() ) {
		return;
	}
	$mode = bismika_consent_mode();
	wp_enqueue_script( 'bismika-consent', BISMIKA_URI . '/assets/js/consent.js', array(), BISMIKA_VERSION, array( 'in_footer' => false, 'strategy' => 'defer' ) );
	wp_localize_script( 'bismika-consent', 'consent_api', array(
		'consent_type'         => function_exists( 'wp_get_consent_type' ) ? wp_get_consent_type() : $mode,
		'waitfor_consent_hook' => (bool) apply_filters( 'wp_consent_api_waitfor_consent_hook', false ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
		'cookie_expiration'    => function_exists( 'wp_consent_api_cookie_expiration' ) ? wp_consent_api_cookie_expiration() : Bismika_Consent::days(),
		'cookie_prefix'        => Bismika_Consent::prefix(),
		'services'             => Bismika_Consent::service_info(),
	) );
	if ( '' === $mode ) {
		return;
	}
	wp_enqueue_style( 'bismika-consent', BISMIKA_URI . '/assets/css/consent.css', array( 'bismika-base' ), BISMIKA_VERSION );
	$policy = (int) get_option( 'wp_page_for_privacy_policy' );
	wp_localize_script( 'bismika-consent', 'bismikaConsent', array(
		'mode'       => $mode,
		'title'      => (string) bismika_opt( 'bismika_consent_title' ),
		'text'       => (string) bismika_opt( 'bismika_consent_text' ),
		'policyUrl'  => $policy && 'publish' === get_post_status( $policy ) ? get_permalink( $policy ) : '',
		'policyText' => __( 'Privacy policy', 'bismika' ),
		'accept'     => __( 'Accept all', 'bismika' ),
		'reject'     => __( 'Necessary only', 'bismika' ),
		'choose'     => __( 'Choose', 'bismika' ),
		'save'       => __( 'Save my choices', 'bismika' ),
		'close'      => __( 'Close', 'bismika' ),
		'categories' => array(
			'functional'  => array( __( 'Necessary', 'bismika' ), __( 'Keeps the site working and remembers these choices. Always on.', 'bismika' ) ),
			'preferences' => array( __( 'Preferences', 'bismika' ), __( 'Remembers your name and email for comments.', 'bismika' ) ),
			'statistics'  => array( __( 'Statistics', 'bismika' ), __( 'Counts visits and pages read, so we know which answers readers need.', 'bismika' ) ),
			'marketing'   => array( __( 'Advertising', 'bismika' ), __( 'Lets the ads that support the site be chosen and measured.', 'bismika' ) ),
		),
	) );
}, 1 );

/* The theme's citation statistics ask the interface too. */
add_filter( 'bismika_cite_analytics_consent_granted', static function ( $granted ) {
	if ( null !== $granted || '' === bismika_consent_mode() || ! function_exists( 'wp_has_consent' ) ) {
		return $granted;
	}
	return wp_has_consent( 'statistics' ) || wp_has_consent( 'statistics-anonymous' );
} );

/* Site Health: whether the interface is present and what it is set to. */
add_filter( 'site_status_tests', static function ( $tests ) {
	$tests['direct']['bismika_consent'] = array(
		'label' => __( 'Cookie consent', 'bismika' ),
		'test'  => static function () {
			$mode = bismika_consent_mode();
			return array(
				'label'       => '' !== $mode ? __( 'Readers are asked before cookies are set', 'bismika' ) : __( 'Cookie consent is not asked for', 'bismika' ),
				'status'      => '' !== $mode ? 'good' : 'recommended',
				'badge'       => array( 'label' => __( 'Privacy', 'bismika' ), 'color' => 'blue' ),
				'description' => '<p>' . esc_html( '' !== $mode
					? ( 'optin' === $mode ? __( 'Statistics and advertising cookies wait for the reader’s agreement.', 'bismika' ) : __( 'Cookies are set until the reader declines them.', 'bismika' ) )
					: __( 'Plugins that ask the consent interface are told every category is allowed. Turn on “Ask for consent” in Appearance, Theme Options, Privacy if readers in the EU or UK visit.', 'bismika' ) ) . '</p>',
				'test'        => 'bismika_consent',
			);
		},
	);
	return $tests;
} );
