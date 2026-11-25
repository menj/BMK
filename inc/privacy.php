<?php
/**
 * inc/privacy.php: keeps the site's user accounts out of public view (3.0.1).
 *
 * Bylines on this site name the writer from the article (guest-author), so
 * WordPress's author archives serve no reader and only reveal login names.
 * For visitors who are not logged in:
 *
 *   - /author/{name}/ and ?author=N answer 404 (WordPress would redirect
 *     ?author=N to the login name);
 *   - the users sitemap is not offered;
 *   - the REST routes /wp/v2/users are not offered (404);
 *   - links to an author archive (the "Written by" byline, Open Graph,
 *     structured data) point to the About page.
 *
 * Editors and the block editor keep every route.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/** Where a byline leads: the About page, or the home page. */
function bismika_author_target() {
	static $url = null;
	if ( null === $url ) {
		$about = function_exists( 'bismika_page_by_slug' ) ? bismika_page_by_slug( 'about-bismikaallahuma' ) : get_page_by_path( 'about-bismikaallahuma' );
		$url   = ( $about && 'publish' === $about->post_status ) ? get_permalink( $about ) : home_url( '/' );
	}
	return $url;
}

add_filter( 'author_link', static function () {
	return bismika_author_target();
}, 99 );

/* No user sitemap. */
add_filter( 'wp_sitemaps_add_provider', static function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

/* Author archives and ?author=N: not found, before WordPress redirects to the login name. */
add_action( 'template_redirect', static function () {
	if ( is_user_logged_in() ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check of a public query var.
	if ( is_author() || isset( $_GET['author'] ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}, 0 );
add_filter( 'redirect_canonical', static function ( $to, $from ) {
	if ( ! is_user_logged_in() && ( is_author() || false !== strpos( (string) $from, 'author=' ) ) ) {
		return false;
	}
	return $to;
}, 10, 2 );

/* REST users routes for visitors. */
add_filter( 'rest_endpoints', static function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );
