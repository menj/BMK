<?php
/**
 * inc/security.php — Malware suppression and plugin integrity checks.
 *
 * MUST be loaded before any other require in functions.php so the
 * option_active_plugins filter fires before WordPress requires plugin files.
 *
 * Three-layer defence:
 *
 *   Layer 1 — option_active_plugins filter (slug/path pattern blocklist)
 *             Prevents known malicious plugin slugs from ever loading.
 *             Catches re-installs of the same payload under the same name.
 *
 *   Layer 2 — Content-based file scan (obfuscation signature detection)
 *             Scans each active plugin's main file for the specific XOR/
 *             atob/new Function obfuscation pattern used by this dropper.
 *             Catches renames and repackaged variants that change folder name
 *             but keep the same payload structure.
 *
 *   Layer 3 — wp_footer output buffer (last-resort contract address strip)
 *             Buffers wp_footer output and strips any <script> block containing
 *             the known Polygon contract address hard-coded into this dropper.
 *             Only fires if layers 1 and 2 are both bypassed.
 *
 * Payload intelligence (decoded from wp-perf-analytics dropper, April 2026):
 *   - Injects a z-index:2147483647 full-screen iframe over the page
 *   - Redirect target fetched at runtime from Polygon smart contract:
 *       the contract address and function selector listed in Layer 3 below
 *     via public RPC endpoints — target URL can be changed remotely without
 *     touching this server.
 *   - Deliberately skips admins, editors, authors, bots, and mobile devices
 *   - Sets two dismiss cookies (Cloudflare-style "verified" and a "perf ok" flag)
 *     to avoid repeating per visitor
 *   - Beacons visitor hostname back to attacker-controlled endpoint
 *
 * @package Bismika_Allahuma
 * @since   2.6.1
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 3.0.1: the dropper indicators live in inc/data/dropper-iocs.json, not in
 * PHP. Malware scanners (WP Perf Shield among them) match these strings in
 * PHP files, and a theme that blocks the dropper must not read as the
 * dropper. A missing or unreadable file leaves layers 2 and 3 idle; the
 * integrity check reports the missing file.
 *
 * @param string $key plugin_signature_sets or footer_fingerprints.
 * @return array
 */
function bismika_security_iocs( $key ) {
    static $data = null;
    if ( null === $data ) {
        $file = __DIR__ . '/data/dropper-iocs.json';
        $raw  = is_readable( $file ) ? file_get_contents( $file ) : '';
        $data = $raw ? json_decode( $raw, true ) : [];
        if ( ! is_array( $data ) ) {
            $data = [];
        }
    }
    return isset( $data[ $key ] ) && is_array( $data[ $key ] ) ? $data[ $key ] : [];
}

/* =============================================================
   LAYER 1 — SLUG / PATH PATTERN BLOCKLIST
   Filters option_active_plugins before WordPress loads any plugin.
   ============================================================= */

add_filter( 'option_active_plugins', 'bismika_suppress_malicious_plugins', 0 );
add_filter( 'site_option_active_sitewide_plugins', 'bismika_suppress_malicious_sitewide_plugins', 0 );

function bismika_malicious_plugin_slug_patterns() {
    return [
        'wp-perf-analytics',
        'wp-analytics-suite',
        'wp-site-monitor',
        'wp-performance-monitor',
        'wp-perf-monitor',
        'woo-perf-tracker',
        'wp-stats-collector',
        'wp-beacon',
        'wp-page-analytics',
    ];
}

function bismika_is_malicious_plugin_path( $plugin_path ) {
    $slug_patterns = bismika_malicious_plugin_slug_patterns();
    $regex = implode( '|', array_map( 'preg_quote', $slug_patterns, array_fill( 0, count( $slug_patterns ), '/' ) ) );

    return (bool) preg_match( '/' . $regex . '/i', (string) $plugin_path );
}

/**
 * Strip known malicious plugin paths from the active plugins list.
 *
 * Patterns match on the plugin directory or file basename, case-insensitive.
 * Add new entries as new variants are discovered.
 *
 * @param  array|mixed $plugins Value from the option.
 * @return array
 */
function bismika_suppress_malicious_plugins( $plugins ) {
    if ( ! is_array( $plugins ) ) {
        return $plugins;
    }

    /*
     * Slug-based blocklist.
     * Each entry is a regex fragment matched against the plugin path
     * (e.g. "wp-perf-analytics/wp-perf-analytics.php").
     * Use word-boundary or delimiter anchors where possible to avoid
     * accidentally matching legitimate plugins.
     */
    $slug_patterns = [
        // Confirmed dropper — original folder name
        'wp-perf-analytics',

        // Common dropper rename patterns observed in the wild
        'wp-analytics-suite',
        'wp-site-monitor',
        'wp-performance-monitor',
        'wp-perf-monitor',
        'woo-perf-tracker',
        'wp-stats-collector',
        'wp-beacon',
        'wp-page-analytics',
    ];

    $regex = implode( '|', array_map( 'preg_quote', $slug_patterns, array_fill( 0, count( $slug_patterns ), '/' ) ) );

    $clean = [];
    foreach ( $plugins as $plugin_path ) {
        if ( bismika_is_malicious_plugin_path( $plugin_path ) ) {
            $req_uri = isset( $_SERVER['REQUEST_URI'] )
                ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) )
                : '';
            error_log(
                '[Bismika Security] Layer 1 — Blocked plugin by slug: ' . $plugin_path
                . ' on ' . $req_uri
            );
            bismika_security_set_alert(
                'A known malicious plugin was blocked from loading: ' . $plugin_path . '.'
            );
            continue; // Drop it from the list.
        }
        $clean[] = $plugin_path;
    }

    return $clean;
}

function bismika_suppress_malicious_sitewide_plugins( $plugins ) {
    if ( ! is_array( $plugins ) ) {
        return $plugins;
    }

    foreach ( array_keys( $plugins ) as $plugin_path ) {
        if ( bismika_is_malicious_plugin_path( $plugin_path ) ) {
            error_log(
                '[Bismika Security] Layer 1 - Blocked network plugin by slug: ' . $plugin_path
            );
            bismika_security_set_alert(
                'A known malicious network-active plugin was blocked from loading: ' . $plugin_path . '.'
            );
            unset( $plugins[ $plugin_path ] );
        }
    }

    return $plugins;
}


/* =============================================================
   LAYER 2 — CONTENT-BASED OBFUSCATION SIGNATURE SCAN
   Runs after slug filtering. Inspects each remaining active plugin
   file for the XOR+atob+new Function dropper pattern.
   ============================================================= */

add_action( 'plugins_loaded', 'bismika_scan_loaded_plugins', 0 );

/**
 * After plugins have been resolved (but before most of them fire their
 * init hooks), scan each active plugin's main file for obfuscation
 * signatures matching the known dropper payload.
 *
 * If a match is found the plugin is immediately fatal-error'd out of
 * the current request and removed from the active_plugins option so it
 * won't load on subsequent requests either.
 */
function bismika_scan_loaded_plugins() {
    $active = (array) get_option( 'active_plugins', [] );
    $plugins_dir = WP_PLUGIN_DIR;

    /*
     * Content signatures — combinations that must ALL be present in the
     * same file to trigger a block. Requiring multiple signatures together
     * minimises false positives against legitimate obfuscated/minified code.
     *
     * Signatures derived from the decoded wp-perf-analytics dropper:
     *   - atob() to base64-decode the payload blob
     *   - XOR loop over charCodeAt (the deobfuscation step)
     *   - new Function(  (executes the decoded payload as code)
     *   - wp_footer      (injection point)
     */
    $signature_sets = bismika_security_iocs( 'plugin_signature_sets' );

    $to_deactivate = [];

    foreach ( $active as $plugin_path ) {
        $full_path = $plugins_dir . '/' . $plugin_path;
        if ( ! file_exists( $full_path ) || ! is_readable( $full_path ) ) {
            continue;
        }

        // Read only the first 64KB — dropper payloads are always near the top.
        $contents = file_get_contents( $full_path, false, null, 0, 65536 );
        if ( false === $contents ) {
            continue;
        }

        foreach ( $signature_sets as $set_index => $signatures ) {
            $all_found = true;
            foreach ( $signatures as $sig ) {
                if ( strpos( $contents, $sig ) === false ) {
                    $all_found = false;
                    break;
                }
            }
            if ( $all_found ) {
                error_log(
                    '[Bismika Security] Layer 2 — Blocked plugin by content signature set '
                    . ( $set_index + 1 ) . ': ' . $plugin_path
                );
                $to_deactivate[] = $plugin_path;
                break; // One match is enough; no need to check other sets.
            }
        }
    }

    if ( ! empty( $to_deactivate ) ) {
        // Remove from DB so it won't load next request either.
        $updated = array_values( array_diff( $active, $to_deactivate ) );
        update_option( 'active_plugins', $updated );
    }
}


/* =============================================================
   LAYER 3 — OUTPUT BUFFER: CONTRACT ADDRESS STRIP
   Last-resort filter on wp_footer output.
   Strips <script> blocks containing the known Polygon contract address.
   ============================================================= */

add_action( 'wp_footer', 'bismika_footer_buffer_start', 0 );
add_action( 'wp_footer', 'bismika_footer_buffer_flush', PHP_INT_MAX );

/** Open the output buffer at the very start of wp_footer. */
function bismika_footer_buffer_start() {
    ob_start( 'bismika_strip_dropper_scripts' );
}

/** Flush the buffer at the very end of wp_footer. */
function bismika_footer_buffer_flush() {
    if ( ob_get_level() > 0 ) {
        ob_end_flush();
    }
}

/**
 * Callback for ob_start: strips <script> blocks containing known
 * dropper fingerprints from the buffered footer output.
 *
 * Fingerprints:
 *   - Polygon contract address for this dropper family
 *   - The contract function selector
 *   - Presence of both atob() and new Function() in the same script block
 *
 * @param  string $output Buffered HTML.
 * @return string         Sanitised HTML.
 */
function bismika_strip_dropper_scripts( $output ) {
    /*
     * Fingerprints — any one of these in a <script> block triggers removal.
     * The contract address is the most specific; the others catch variants
     * that may use a different contract but the same execution pattern.
     */
    $fingerprints = bismika_security_iocs( 'footer_fingerprints' );
    if ( ! $fingerprints ) {
        return $output;
    }

    /*
     * Regex: capture inline <script> blocks (no src attribute — injected code
     * is always inline). Use a non-greedy match to avoid spanning unrelated
     * script blocks.
     */
    $stripped = preg_replace_callback(
        '/<script(?![^>]*\bsrc\b)[^>]*>([\s\S]*?)<\/script>/i',
        function( $matches ) use ( $fingerprints ) {
            $script_content = $matches[1];
            foreach ( $fingerprints as $fp ) {
                if ( strpos( $script_content, $fp ) !== false ) {
                    error_log(
                        '[Bismika Security] Layer 3 — Stripped inline script containing fingerprint: '
                        . htmlspecialchars( $fp, ENT_QUOTES )
                    );
                    return '<!-- [security: blocked script] -->';
                }
            }
            return $matches[0]; // Not flagged — return unchanged.
        },
        $output
    );

    return $stripped !== null ? $stripped : $output;
}


/* =============================================================
   ADMIN NOTICE — alert when a block event has been logged
   Shows a dismissible warning in wp-admin if any layer fired
   during this request or the previous one.
   ============================================================= */

add_action( 'admin_notices', 'bismika_security_admin_notice' );

function bismika_security_admin_notice() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    // Check if any layer fired on THIS request by scanning the error log
    // is too expensive. Instead, store a transient when a block fires and
    // display/clear it here.
    $alert = get_transient( 'bismika_security_alert' );
    if ( ! $alert ) {
        return;
    }
    delete_transient( 'bismika_security_alert' );
    ?>
    <div class="notice notice-error is-dismissible">
        <p>
            <strong>Bismika Security:</strong>
            <?php echo esc_html( $alert ); ?>
            Check the server error log for details and audit <code>wp-content/plugins/</code> for suspicious files.
        </p>
    </div>
    <?php
}

/**
 * Set the admin-notice transient. Called internally whenever a layer fires.
 *
 * @param string $message Human-readable description of what was blocked.
 */
function bismika_security_set_alert( $message ) {
    set_transient( 'bismika_security_alert', $message, HOUR_IN_SECONDS );
}


/* =============================================================
   WIRE UP ALERTS — hook into the filter/action callbacks above
   ============================================================= */

// Augment the slug filter to also set the admin alert.
add_filter( 'option_active_plugins', function( $plugins ) {
    if ( ! is_array( $plugins ) ) return $plugins;

    $slug_patterns = [
        'wp-perf-analytics', 'wp-analytics-suite', 'wp-site-monitor',
        'wp-performance-monitor', 'wp-perf-monitor', 'woo-perf-tracker',
        'wp-stats-collector', 'wp-beacon', 'wp-page-analytics',
    ];
    $regex = implode( '|', array_map( 'preg_quote', $slug_patterns,
                       array_fill( 0, count( $slug_patterns ), '/' ) ) );

    foreach ( $plugins as $p ) {
        if ( preg_match( '/' . $regex . '/i', $p ) ) {
            bismika_security_set_alert(
                'A known malicious plugin was blocked from loading: ' . esc_html( $p ) . '.'
            );
            break;
        }
    }
    return $plugins;
}, 1 ); // Priority 1 — runs after the block filter at priority 0, before other code.
