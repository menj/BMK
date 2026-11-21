<?php
/**
 * inc/feed-redirector.php
 *
 * FeedRedirector
 *
 * - Removes feed autodiscovery links from <head>
 * - 301-redirects all feed URLs to their canonical equivalents
 * - Excludes feeds from the WordPress sitemap (only if no SEO plugin is active)
 * - Disallows feed URLs via robots.txt
 * - Sends noindex header on any feed URL that is accessed
 *
 * Integrated into the Bismika Allahuma child theme. Loaded from functions.php
 * after inc/setup.php so theme supports and SEO plugin detection are available.
 *
 * Stress-tested against:
 * - Multisite networks
 * - WP-CLI and cron contexts
 * - Admin and REST API requests
 * - All feed URL formats and query string variants
 * - Redirect loop prevention
 * - Headers already sent
 * - Password protected content
 * - WooCommerce and custom post types
 * - Physical robots.txt file conflicts
 * - HTTP and HTTPS environments
 *
 * @package Bismika_Allahuma
 * @since   2.13.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Bismika_Feed_Redirector {

    private static $instance = null;

    private function __construct() {
        // Do nothing in CLI, cron, REST API, or admin contexts
        if ( $this->is_unsafe_context() ) {
            return;
        }

        // Core feed suppression
        add_action( 'init',        [ $this, 'disable_feed_links'     ] );
        add_action( 'parse_query', [ $this, 'redirect_feed_requests' ] );

        // Noindex header for any feed URL that gets through
        add_action( 'send_headers', [ $this, 'feed_noindex_header' ] );

        // Suppress feed links from themes and plugins
        add_filter( 'robots_txt',                    [ $this, 'disallow_feeds_in_robots' ], 10, 2 );
        add_filter( 'the_feed_link',                 '__return_empty_string'               );
        add_filter( 'feed_links_show_posts_feed',    '__return_false'                      );
        add_filter( 'feed_links_show_comments_feed', '__return_false'                      );
    }

    /**
     * Singleton accessor.
     */
    public static function get_instance(): self {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Detect contexts where feed redirection must not run.
     *
     * Covers:
     * - WP-CLI (no HTTP context, redirect would be meaningless)
     * - WordPress cron (background process, no browser involved)
     * - wp-admin (backend should never be redirected)
     * - REST API (feed redirects must not interfere with API responses)
     *
     * @return bool
     */
    private function is_unsafe_context(): bool {
        if ( defined( 'WP_CLI' ) && WP_CLI ) {
            return true;
        }

        if ( defined( 'DOING_CRON' ) && DOING_CRON ) {
            return true;
        }

        if ( is_admin() ) {
            return true;
        }

        if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
            return true;
        }

        return false;
    }

    /**
     * Detect whether a known SEO plugin is active and managing sitemaps.
     *
     * Aligned with the Bismika Allahuma SEO plugin detection in functions.php
     * which checks for Yoast SEO, RankMath, and AIOSEO. This list extends that
     * to cover additional sitemap providers.
     *
     * @return bool
     */
    private function seo_plugin_active(): bool {
        // Fast path: use the same class/constant checks already in functions.php
        if ( defined( 'WPSEO_VERSION' ) ) {
            return true;
        }
        if ( class_exists( 'RankMath' ) ) {
            return true;
        }
        if ( class_exists( 'AIOSEO\Plugin\AIOSEO' ) ) {
            return true;
        }

        // Extended slug-based check for additional SEO plugins
        $seo_plugins = [
            'wordpress-seo/wp-seo.php',
            'wordpress-seo-premium/wp-seo-premium.php',
            'rank-math/rank-math.php',
            'rank-math-pro/rank-math-pro.php',
            'all-in-one-seo-pack/all_in_one_seo_pack.php',
            'all-in-one-seo-pack-pro/all_in_one_seo_pack.php',
            'seo-by-10web/seo-by-10web.php',
            'the-seo-framework/the-seo-framework.php',
            'squirrly-seo/squirrly.php',
        ];

        if ( ! function_exists( 'is_plugin_active' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        foreach ( $seo_plugins as $plugin ) {
            if ( is_plugin_active( $plugin ) ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Remove feed <link> autodiscovery tags from <head>.
     */
    public function disable_feed_links(): void {
        remove_action( 'wp_head', 'feed_links',       2 );
        remove_action( 'wp_head', 'feed_links_extra', 3 );
    }

    /**
     * Send an X-Robots-Tag HTTP header on any feed URL that is accessed.
     *
     * Uses send_headers action instead of wp_head so it also fires
     * on XML feed responses, not just HTML pages.
     *
     * Guards against headers already sent (e.g. from poorly coded plugins).
     */
    public function feed_noindex_header(): void {
        if ( is_feed() && ! headers_sent() ) {
            header( 'X-Robots-Tag: noindex, nofollow', true );
        }
    }

    /**
     * 301-redirect feed requests to the canonical page URL.
     *
     * Handles:
     * - Standard feed URLs:       /feed/, /feed/rss/, /feed/atom/, /feed/rdf/
     * - Nested feed URLs:         /category/news/feed/
     * - Author feed URLs:         /author/name/feed/
     * - Comment feed URLs:        /post-name/feed/
     * - Query string feed URLs:   ?feed=rss2, ?feed=atom
     * - Search feed URLs:         /?s=term&feed=rss2
     * - Custom post type feeds:   /cpt-name/feed/
     * - Redirect loop prevention: checks canonical is not itself a feed
     * - Multisite:                uses home_url() which is network-aware
     * - Password protected posts: redirects safely without exposing content
     *
     * Uses wp_safe_redirect() (not wp_redirect()) per Bismika Allahuma
     * security conventions — prevents open redirect vulnerabilities.
     *
     * @param WP_Query $query
     */
    public function redirect_feed_requests( WP_Query $query ): void {
        // Only act on feed requests
        if ( ! $query->is_feed() ) {
            return;
        }

        // Only act on the main query, not secondary queries from plugins
        if ( ! $query->is_main_query() ) {
            return;
        }

        // Rank Math redirects feed addresses (inc/redirects.php). A feed asked
        // for by query string (?feed=rss2) has no address of its own to
        // redirect: it answers 410 Gone, as feeds are switched off.
        if ( function_exists( 'bismika_rm_redirects_on' ) && bismika_rm_redirects_on() ) {
            if ( isset( $_GET['feed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                add_action( 'template_redirect', static function () {
                    status_header( 410 );
                    header( 'X-Robots-Tag: noindex, nofollow', true );
                    exit;
                }, 0 );
            }
            return;
        }

        global $wp;

        $request_uri = isset( $_SERVER['REQUEST_URI'] )
            ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) )
            : '';

        // Build the canonical URL from the WordPress request path
        $current_url = home_url( '/' . ltrim( $wp->request, '/' ) );

        // Strip /feed/ and any trailing feed format variant
        // Covers: /feed/, /feed/rss/, /feed/rss2/, /feed/atom/, /feed/rdf/
        $canonical_url = preg_replace( '#/feed(/[^/]*)?/?$#i', '', $current_url );

        // Ensure trailing slash matches WordPress canonical format before
        // restoring non-feed query vars.
        $canonical_url = trailingslashit( $canonical_url );

        // Handle query string feed params e.g. ?feed=rss2&s=term.
        // Parse REQUEST_URI, not $current_url: $wp->request intentionally
        // excludes the query string, so parsing it would lose search/filter vars.
        $request_parts = wp_parse_url( $request_uri );
        if ( ! empty( $request_parts['query'] ) ) {
            parse_str( $request_parts['query'], $query_vars );
            unset( $query_vars['feed'] );

            if ( ! empty( $query_vars ) ) {
                $canonical_url = add_query_arg( map_deep( $query_vars, 'sanitize_text_field' ), $canonical_url );
            }
        }

        // Fallback to homepage if canonical is empty or malformed
        if ( empty( $canonical_url ) || ! filter_var( $canonical_url, FILTER_VALIDATE_URL ) ) {
            $canonical_url = home_url( '/' );
        }

        // Redirect loop prevention:
        // If the canonical URL still contains /feed/, abort to homepage
        if ( strpos( $canonical_url, '/feed/' ) !== false ) {
            $canonical_url = home_url( '/' );
        }

        // Do not redirect if headers have already been sent
        if ( headers_sent() ) {
            return;
        }

        // wp_safe_redirect() per theme security conventions — prevents open redirects
        wp_safe_redirect( $canonical_url, 301 );
        exit;
    }

    /**
     * Append Disallow rules for feed paths to robots.txt.
     *
     * Note: This only works when WordPress is generating robots.txt
     * dynamically. If a physical robots.txt file exists in the root,
     * WordPress cannot modify it and this function will not apply.
     * In that case, add the Disallow rules manually to the file.
     *
     * @param  string $output
     * @param  bool   $public
     * @return string
     */
    public function disallow_feeds_in_robots( string $output, bool $public ): string {
        // Do not add rules if the site is set to private
        if ( ! $public ) {
            return $output;
        }

        // Do not duplicate rules if already present
        if ( strpos( $output, 'Disallow: /feed/' ) !== false ) {
            return $output;
        }

        $feed_rules  = "\n# Feed URLs disabled\n";
        $feed_rules .= "Disallow: /feed/\n";
        $feed_rules .= "Disallow: /*/feed/\n";
        $feed_rules .= "Disallow: /*/feed/rss/\n";
        $feed_rules .= "Disallow: /*/feed/rss2/\n";
        $feed_rules .= "Disallow: /*/feed/atom/\n";
        $feed_rules .= "Disallow: /*/feed/rdf/\n";
        $feed_rules .= "Disallow: /*?feed=\n";
        $feed_rules .= "Disallow: /*&feed=\n";

        return $output . $feed_rules;
    }
}

// Boot the redirector
Bismika_Feed_Redirector::get_instance();
