<?php
/**
 * inc/security.php — Malware suppression and plugin integrity checks.
 *
 * Loaded first in functions.php. A theme loads after every plugin, so the
 * plugin layers clean the stored lists for the next request (see below).
 *
 * Three-layer defence:
 *
 *   Layer 1 — slug/path pattern blocklist, checked when the theme loads;
 *             a match is removed from the stored active plugin lists.
 *             Catches re-installs of the same payload under the same name.
 *
 *   Layer 2 — Content-based file scan (obfuscation signature detection),
 *             same removal
 *             Scans each active plugin's main file for the specific XOR/
 *             atob/new Function obfuscation pattern used by this dropper.
 *             Catches renames and repackaged variants that change folder name
 *             but keep the same payload structure.
 *
 *   Layer 3 — wp_footer output buffer (last-resort contract address strip)
 *             Buffers wp_footer output and strips any <script> block containing
 *             the known Polygon contract address hard-coded into this dropper.
 *             Covers the request on which layers 1 and 2 first find a plugin,
 *             and any variant they miss.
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
   LAYERS 1 AND 2: REMOVE THE DROPPER FROM THE ACTIVE PLUGIN LISTS
   3.0.1: WordPress loads every plugin before it loads the theme, so a
   theme cannot stop a plugin running on the request in progress. Up to
   3.0.0 these layers were an option_active_plugins filter (which only
   hid the plugin from later reads, after it had run, and let it load
   again on every request) and a plugins_loaded action (which never ran,
   because that hook fires before the theme is included). They now run
   when the theme loads and write the cleaned list back to the database,
   so a matched plugin stops loading from the next request. Layer 3
   covers the request in progress.
   ============================================================= */

add_action( 'after_setup_theme', 'bismika_security_enforce', 0 );

function bismika_malicious_plugin_slug_patterns() {
    return [
        // Confirmed dropper: original folder name.
        'wp-perf-analytics',
        // Rename patterns observed in the wild.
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

/** Layer 1: the plugin path matches a known dropper folder or file name. */
function bismika_is_malicious_plugin_path( $plugin_path ) {
    $slug_patterns = bismika_malicious_plugin_slug_patterns();
    $regex = implode( '|', array_map( 'preg_quote', $slug_patterns, array_fill( 0, count( $slug_patterns ), '/' ) ) );

    return (bool) preg_match( '/' . $regex . '/i', (string) $plugin_path );
}

/**
 * Layer 2: the plugin's main file carries every string of one signature set
 * (see inc/data/dropper-iocs.json). Requiring the whole set keeps minified
 * but honest plugins clear. Reads the first 64 KB only: the dropper's
 * payload sits near the top.
 *
 * @return int Signature set number (1-based), or 0.
 */
function bismika_plugin_matches_dropper( $plugin_path ) {
    $full_path = WP_PLUGIN_DIR . '/' . $plugin_path;
    if ( ! is_file( $full_path ) || ! is_readable( $full_path ) ) {
        return 0;
    }
    $contents = file_get_contents( $full_path, false, null, 0, 65536 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
    if ( false === $contents || '' === $contents ) {
        return 0;
    }
    foreach ( bismika_security_iocs( 'plugin_signature_sets' ) as $i => $signatures ) {
        if ( ! is_array( $signatures ) || ! $signatures ) {
            continue;
        }
        foreach ( $signatures as $sig ) {
            if ( false === strpos( $contents, (string) $sig ) ) {
                continue 2;
            }
        }
        return $i + 1;
    }
    return 0;
}

/**
 * Why a plugin must go, or '' when it may stay.
 */
function bismika_plugin_block_reason( $plugin_path ) {
    if ( bismika_is_malicious_plugin_path( $plugin_path ) ) {
        return 'known dropper name';
    }
    $set = bismika_plugin_matches_dropper( $plugin_path );
    return $set ? 'dropper code (signature set ' . $set . ')' : '';
}

/**
 * Check the active plugin lists and remove any dropper from them.
 *
 * The content check reads files, so it runs only when the lists or a listed
 * plugin's main file changed since the last clean check (option
 * bismika_security_plugin_sig holds a hash of paths, sizes and times). The
 * name check is a regex and runs on every request, because the dropper puts
 * itself back into the list.
 */
function bismika_security_enforce() {
    $active   = get_option( 'active_plugins', [] );
    $active   = is_array( $active ) ? array_values( $active ) : [];
    $network  = is_multisite() ? get_site_option( 'active_sitewide_plugins', [] ) : [];
    $network  = is_array( $network ) ? $network : [];
    $all      = array_unique( array_merge( $active, array_keys( $network ) ) );

    $sig_parts = [];
    foreach ( $all as $plugin_path ) {
        $f = WP_PLUGIN_DIR . '/' . $plugin_path;
        $sig_parts[] = $plugin_path . ':' . ( is_file( $f ) ? filesize( $f ) . ':' . filemtime( $f ) : '-' );
    }
    $sig           = md5( implode( '|', $sig_parts ) );
    $content_check = get_option( 'bismika_security_plugin_sig' ) !== $sig;

    $blocked = [];
    foreach ( $all as $plugin_path ) {
        $reason = bismika_is_malicious_plugin_path( $plugin_path ) ? 'known dropper name' : '';
        if ( '' === $reason && $content_check ) {
            $reason = bismika_plugin_block_reason( $plugin_path );
        }
        if ( '' !== $reason ) {
            $blocked[ $plugin_path ] = $reason;
        }
    }

    if ( $blocked ) {
        $kept = array_values( array_diff( $active, array_keys( $blocked ) ) );
        if ( $kept !== $active ) {
            update_option( 'active_plugins', $kept );
        }
        if ( $network && array_intersect_key( $network, $blocked ) ) {
            update_site_option( 'active_sitewide_plugins', array_diff_key( $network, $blocked ) );
        }
        $req_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
        $names   = [];
        foreach ( $blocked as $plugin_path => $reason ) {
            error_log( '[Bismika Security] Deactivated plugin (' . $reason . '): ' . $plugin_path . ' on ' . $req_uri ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
            $names[] = $plugin_path . ' (' . $reason . ')';
        }
        bismika_security_set_alert(
            'A malicious plugin was deactivated: ' . implode( ', ', $names ) . '. It may have run once on the request that found it. Delete its folder from wp-content/plugins/.'
        );
        if ( function_exists( 'bismika_wps_record' ) ) {
            $events = [];
            foreach ( $blocked as $plugin_path => $reason ) {
                $events[] = [ 'plugin', 'wp-content/plugins/' . $plugin_path, 'Deactivated by the theme: ' . $reason ];
            }
            bismika_wps_record( $events );
        }
        // Lists changed: hash the cleaned state so the next request skips the file reads.
        $content_check = true;
        $sig_parts     = [];
        foreach ( array_diff( $all, array_keys( $blocked ) ) as $plugin_path ) {
            $f = WP_PLUGIN_DIR . '/' . $plugin_path;
            $sig_parts[] = $plugin_path . ':' . ( is_file( $f ) ? filesize( $f ) . ':' . filemtime( $f ) : '-' );
        }
        $sig = md5( implode( '|', $sig_parts ) );
    }

    if ( $content_check ) {
        update_option( 'bismika_security_plugin_sig', $sig, false );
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
