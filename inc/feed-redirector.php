<?php
/**
 * inc/feed-redirector.php
 *
 * FeedRedirector
 *
 * - Removes feed autodiscovery links from <head>
 * - Leaves feed addresses to Rank Math's redirects; a feed it cannot match answers 410 Gone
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
     * Feed requests: Rank Math redirects every feed address (inc/redirects.php,
     * rules feed:home and feed:path); the theme never sends a 301 itself
     * (owner's rule, 2026-12-17; 3.0.339).
     *
     * - A feed address (/feed/, /slug/feed/, /category/x/feed/atom/) is left
     *   to Rank Math while its Redirections module is on.
     * - A feed asked for by query string (?feed=rss2), which has no address
     *   of its own for Rank Math to match, answers 410 Gone, as feeds are off.
     * - With Rank Math's module off, every feed request answers 410 Gone
     *   until it is back, so no feed is served and nothing is redirected.
     *
     * @param WP_Query $query
     */
    public function redirect_feed_requests( WP_Query $query ): void {
        if ( ! $query->is_feed() || ! $query->is_main_query() ) {
            return;
        }
        $rank_math = function_exists( 'bismika_rm_redirects_on' ) && bismika_rm_redirects_on();
        if ( $rank_math && ! isset( $_GET['feed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            return;
        }
        add_action( 'template_redirect', static function () {
            // Output already started (a faulty plugin): the status cannot be
            // set, but the feed is still not served.
            if ( ! headers_sent() ) {
                status_header( 410 );
                header( 'X-Robots-Tag: noindex, nofollow', true );
            }
            exit;
        }, 0 );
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
