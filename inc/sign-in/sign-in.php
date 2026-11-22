<?php
/**
 * inc/sign-in/sign-in.php: a private sign-in address (3.0.2).
 *
 * With an address set in Theme Options, Sign-in, the sign-in screen answers
 * only at that address (for example /desk/). wp-login.php and wp-register.php
 * answer as missing pages, and a visitor who is not signed in and opens
 * /wp-admin/ is sent to the page chosen there (the 404 page by default).
 * Every link WordPress prints to wp-login.php (lost password, the admin
 * bar, password-reset and new-user emails, the privacy request
 * confirmation) is rewritten to the private address.
 *
 * Left empty, the sign-in screen stays at wp-login.php and nothing here
 * runs.
 *
 * A site that loses its address can switch the feature off by adding
 * define( 'BISMIKA_SIGNIN_OFF', true ); to wp-config.php.
 *
 * A theme is loaded after plugins, so the request is recognised as this
 * file loads (inside functions.php), which is still before WordPress
 * routes it.
 *
 * If a separate plugin with the same job is active, the theme waits and
 * inc/compat/absorbed.php takes over from it.
 *
 * @package Bismika_Allahuma
 * @since   3.0.2
 */

defined( 'ABSPATH' ) || exit;

/** Words that cannot be the address: WordPress's own query names and paths. */
function bismika_signin_reserved() {
	$wp = new WP();
	return array_merge(
		$wp->public_query_vars,
		$wp->private_query_vars,
		array( 'wp-admin', 'wp-content', 'wp-includes', 'wp-json', 'wp-login', 'wp-login.php', 'admin', 'login', 'feed', 'category', 'tag', 'search', 'page', 'videos', 'responses' )
	);
}

/**
 * Whether a published item already answers at that address. Read straight
 * from the table: this runs as the theme loads, before post types exist.
 */
function bismika_signin_taken( $slug ) {
	global $wpdb;
	return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT 1 FROM {$wpdb->posts} WHERE post_name = %s AND post_status = 'publish' AND post_type IN ('post','page','bismika_video') LIMIT 1", $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
}

/** The private sign-in address (a slug), or '' when the feature is off. */
function bismika_signin_slug() {
	static $slug = null;
	if ( null !== $slug ) {
		return $slug;
	}
	$slug = '';
	if ( defined( 'BISMIKA_SIGNIN_OFF' ) && BISMIKA_SIGNIN_OFF ) {
		return $slug;
	}
	$value = sanitize_title( (string) get_theme_mod( 'bismika_signin_slug', '' ) );
	if ( '' === $value || ( function_exists( 'bismika_absorbed_signin_running' ) && bismika_absorbed_signin_running() ) ) {
		return $slug;
	}
	if ( in_array( $value, bismika_signin_reserved(), true ) || bismika_signin_taken( $value ) ) {
		return $slug;
	}
	$slug = $value;
	return $slug;
}

/** Whether the site's addresses end in a slash. */
function bismika_signin_slashed( $path ) {
	return '/' === substr( (string) get_option( 'permalink_structure' ), -1 ) ? trailingslashit( $path ) : untrailingslashit( $path );
}

/** The private sign-in URL. */
function bismika_signin_url( $scheme = null ) {
	$slug = bismika_signin_slug();
	if ( get_option( 'permalink_structure' ) ) {
		return bismika_signin_slashed( home_url( '/', $scheme ) . $slug );
	}
	return home_url( '/', $scheme ) . '?' . $slug;
}

/** Where a visitor who is not signed in goes from /wp-admin/. */
function bismika_signin_away_url() {
	$to = sanitize_title( (string) get_theme_mod( 'bismika_signin_away', '' ) );
	if ( '' === $to || '404' === $to ) {
		return home_url( '/404/' );
	}
	return bismika_signin_slashed( home_url( '/' . $to ) );
}

/*
 * Recognise the request. $GLOBALS['bismika_signin_request'] is:
 *   'private' for the private address (the sign-in screen is served),
 *   'blocked' for wp-login.php / wp-register.php (answered as missing),
 *   ''        for anything else.
 */
$GLOBALS['bismika_signin_request'] = '';
if ( '' !== bismika_signin_slug() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	$bismika_uri  = isset( $_SERVER['REQUEST_URI'] ) ? rawurldecode( (string) wp_unslash( $_SERVER['REQUEST_URI'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared, never printed.
	$bismika_path = untrailingslashit( (string) wp_parse_url( $bismika_uri, PHP_URL_PATH ) );
	if ( ! is_admin() && ( false !== strpos( $bismika_uri, 'wp-login.php' ) || $bismika_path === site_url( 'wp-login', 'relative' )
		|| false !== strpos( $bismika_uri, 'wp-register.php' ) || $bismika_path === site_url( 'wp-register', 'relative' ) ) ) {
		$GLOBALS['bismika_signin_request'] = 'blocked';
		$GLOBALS['pagenow']                = 'index.php'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the request is served as a front-end page.
	} elseif ( $bismika_path === untrailingslashit( home_url( bismika_signin_slug(), 'relative' ) )
		|| ( ! get_option( 'permalink_structure' ) && isset( $_GET[ bismika_signin_slug() ] ) && '' === $_GET[ bismika_signin_slug() ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$GLOBALS['bismika_signin_request'] = 'private';
		$GLOBALS['pagenow']                = 'wp-login.php'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	}
	unset( $bismika_uri, $bismika_path );
}

/* The Customizer asks for a sign-in; with a private address it is closed to visitors. */
add_action( 'after_setup_theme', static function () {
	global $pagenow;
	if ( '' !== bismika_signin_slug() && 'customize.php' === $pagenow && ! is_user_logged_in() ) {
		wp_die( esc_html__( 'This page is not available.', 'bismika' ), 403 );
	}
}, 1 );

add_action( 'wp_loaded', static function () {
	if ( '' === bismika_signin_slug() ) {
		return;
	}
	global $pagenow;
	$request = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? rawurldecode( (string) wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	/* Password-protected posts post their password to wp-login.php?action=postpass: left alone. */
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing
	if ( isset( $_REQUEST['action'], $_POST['post_password'] ) && 'postpass' === wp_unslash( $_REQUEST['action'] ) ) {
		return;
	}

	/* /wp-admin/ for visitors who are not signed in. */
	if ( is_admin() && ! is_user_logged_in() && ! wp_doing_ajax() && ! wp_doing_cron() && 'admin-post.php' !== $pagenow ) {
		wp_safe_redirect( bismika_signin_away_url() );
		exit;
	}

	if ( 'private' === $GLOBALS['bismika_signin_request'] ) {
		/* The address without its closing slash gets it, keeping the query. */
		if ( get_option( 'permalink_structure' ) && $request !== bismika_signin_slashed( $request ) ) {
			$query = isset( $_SERVER['QUERY_STRING'] ) ? (string) wp_unslash( $_SERVER['QUERY_STRING'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			wp_safe_redirect( bismika_signin_url() . ( '' !== $query ? '?' . $query : '' ) );
			exit;
		}
		if ( is_user_logged_in() && ! isset( $_REQUEST['action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect( admin_url() );
			exit;
		}
		/* wp-login.php reads these globals; it is included here as WordPress would run it. */
		global $error, $interim_login, $action, $user_login, $user, $redirect_to; // phpcs:ignore
		require_once ABSPATH . 'wp-login.php';
		exit;
	}

	if ( 'blocked' === $GLOBALS['bismika_signin_request'] ) {
		/* Served as the site's own "not found" page. */
		$_SERVER['REQUEST_URI'] = bismika_signin_slashed( '/' . str_repeat( '-/', 10 ) );
		if ( ! defined( 'WP_USE_THEMES' ) ) {
			define( 'WP_USE_THEMES', true );
		}
		wp();
		status_header( 404 );
		nocache_headers();
		require_once ABSPATH . WPINC . '/template-loader.php';
		exit;
	}
}, 1 );

/** Every wp-login.php link becomes the private address. */
function bismika_signin_filter_url( $url, $scheme = null ) {
	if ( '' === bismika_signin_slug() || false === strpos( (string) $url, 'wp-login.php' ) || false !== strpos( (string) $url, 'wp-login.php?action=postpass' ) ) {
		return $url;
	}
	if ( is_ssl() ) {
		$scheme = 'https';
	}
	$parts = explode( '?', (string) $url, 2 );
	if ( isset( $parts[1] ) ) {
		parse_str( $parts[1], $args );
		if ( isset( $args['login'] ) ) {
			$args['login'] = rawurlencode( $args['login'] );
		}
		return add_query_arg( $args, bismika_signin_url( $scheme ) );
	}
	return bismika_signin_url( $scheme );
}
add_filter( 'site_url', static function ( $url, $path, $scheme ) {
	return bismika_signin_filter_url( $url, $scheme );
}, 10, 3 );
add_filter( 'network_site_url', static function ( $url, $path, $scheme ) {
	return bismika_signin_filter_url( $url, $scheme );
}, 10, 3 );
add_filter( 'wp_redirect', static function ( $location ) {
	return bismika_signin_filter_url( $location );
}, 10, 1 );
add_filter( 'login_url', static function ( $url ) {
	return bismika_signin_filter_url( $url );
}, 10, 1 );
add_filter( 'site_option_welcome_email', static function ( $text ) {
	return '' === bismika_signin_slug() ? $text : str_replace( 'wp-login.php', trailingslashit( bismika_signin_slug() ), (string) $text );
} );
/* A privacy request confirmation sent to the old address finds the new one. */
add_action( 'template_redirect', static function () {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- the request key is the check.
	if ( '' === bismika_signin_slug() || ! isset( $_GET['action'], $_GET['request_id'], $_GET['confirm_key'] ) || 'confirmaction' !== $_GET['action'] ) {
		return;
	}
	$id  = (int) $_GET['request_id'];
	$key = sanitize_text_field( wp_unslash( $_GET['confirm_key'] ) );
	// phpcs:enable
	if ( ! is_wp_error( wp_validate_user_request_key( $id, $key ) ) ) {
		wp_safe_redirect( add_query_arg( array( 'action' => 'confirmaction', 'request_id' => $id, 'confirm_key' => $key ), bismika_signin_url() ) );
		exit;
	}
} );

/* Theme Options, Sign-in: the address in use, above the fields. */
add_action( 'bismika_options_tab_top', static function ( $tab ) {
	if ( 'signin' !== $tab ) {
		return;
	}
	$slug = bismika_signin_slug();
	echo '<div class="ba-callout">';
	if ( '' !== $slug ) {
		printf(
			'<p><strong>%1$s</strong> <a href="%2$s"><code>%2$s</code></a></p><p>%3$s</p>',
			esc_html__( 'Sign in at:', 'bismika' ),
			esc_url( bismika_signin_url() ),
			esc_html__( 'Bookmark it. wp-login.php now answers as a missing page. If the address is ever lost, add define( \'BISMIKA_SIGNIN_OFF\', true ); to wp-config.php to bring wp-login.php back.', 'bismika' )
		);
	} else {
		$typed = sanitize_title( (string) get_theme_mod( 'bismika_signin_slug', '' ) );
		echo '<p>' . esc_html( '' !== $typed
			? sprintf( /* translators: %s: address */ __( '“%s” cannot be used: it is one of WordPress’s own addresses or a page’s. The sign-in screen stays at wp-login.php.', 'bismika' ), $typed )
			: __( 'The sign-in screen is at wp-login.php, where every automated attack looks for it. Give it an address of your own below.', 'bismika' ) ) . '</p>';
	}
	echo '</div>';
} );

/* Site Health: say where the sign-in screen is. */
add_filter( 'site_status_tests', static function ( $tests ) {
	$tests['direct']['bismika_signin'] = array(
		'label' => __( 'Sign-in address', 'bismika' ),
		'test'  => static function () {
			$on = '' !== bismika_signin_slug();
			return array(
				'label'       => $on ? __( 'The sign-in screen has a private address', 'bismika' ) : __( 'The sign-in screen is at the usual address', 'bismika' ),
				'status'      => $on ? 'good' : 'recommended',
				'badge'       => array( 'label' => __( 'Security', 'bismika' ), 'color' => 'blue' ),
				'description' => '<p>' . ( $on
					? sprintf( /* translators: %s: URL */ esc_html__( 'Sign in at %s.', 'bismika' ), '<code>' . esc_html( bismika_signin_url() ) . '</code>' )
					: esc_html__( 'Set one in Appearance, Theme Options, Sign-in.', 'bismika' ) ) . '</p>',
				'test'        => 'bismika_signin',
			);
		},
	);
	return $tests;
} );
