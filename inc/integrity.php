<?php
/**
 * Security scan: read-only malware detection with alerts.
 *
 * What it looks for:
 *  - this theme's own files against integrity.json (anything added or changed);
 *  - the persistence left by the 2026 infection of bismikaallahuma.org: the
 *    attacker's map and timer options (_track_xxxxxx, _sched_xxxxxx) and every
 *    file they name, wp-xxxxxx.php loaders and the include line that loads them;
 *  - decoy theme folders named like config_1791852300;
 *  - web shells (Tiny File Manager, WSO, b374k, c99/r57, FilesMan and kin);
 *  - code signatures common to PHP malware (eval of decoded strings, request
 *    data passed to eval, assert or system calls, /e regex execution);
 *  - files whose names imitate WordPress or theme files with swapped letters
 *    (functlons.php, lndex.php, paqe.php), and wp-config.php copies outside
 *    the site root;
 *  - PHP files and PHP handlers inside uploads;
 *  - administrator accounts created in the last 30 days.
 *
 * How it alerts: a red banner on every admin screen, a red item in the admin
 * toolbar, a critical Site Health result, and an email to the site address
 * whenever the list of findings changes. It deletes nothing.
 *
 * Runs twice a day by WP-Cron, after a theme switch and on demand (Theme
 * Options, Advanced, Security scan). Page loads only read the stored result.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/** Largest slice of a file read for signatures (bytes). */
const BISMIKA_SCAN_READ = 524288;

/**
 * Code signatures. Each is narrow enough that ordinary plugins do not match it.
 *
 * @return array<string, string> label => regex
 */
function bismika_scan_signatures() {
	// 3.0.1: the patterns live in inc/data/dropper-iocs.json ("scan_signatures"), never as PHP literals:
	// a file holding them reads to other scanners (and to Theme Check) as malware.
	$labels   = array(
		'tiny_file_manager' => __( 'Web shell (Tiny File Manager)', 'bismika' ),
		'named_web_shells'  => __( 'Web shell (WSO, b374k, c99, r57, FilesMan)', 'bismika' ),
		'decoded_code'      => __( 'Runs decoded or decompressed code', 'bismika' ),
		'request_code'      => __( 'Runs code sent in a web request', 'bismika' ),
		'request_function'  => __( 'Calls a function named by a web request', 'bismika' ),
		'regex_e'           => __( 'Regex /e execution', 'bismika' ),
		'encoded_payload'   => __( 'Large encoded payload', 'bismika' ),
		'loader_line'       => __( 'Loader line for a planted file', 'bismika' ),
		'marked_shell'      => __( 'Marked web shell (eight-character comment on line one)', 'bismika' ),
	);
	$patterns = function_exists( 'bismika_security_iocs' ) ? bismika_security_iocs( 'scan_signatures' ) : array();
	$out      = array();
	foreach ( $labels as $key => $label ) {
		if ( ! empty( $patterns[ $key ] ) && is_string( $patterns[ $key ] ) ) {
			$out[ $label ] = $patterns[ $key ];
		}
	}
	return $out;
}

/** Names that imitate real WordPress and theme files with swapped letters. */
function bismika_scan_is_impostor_name( $name ) {
	$name = strtolower( $name );
	$real = array( 'functions.php', 'index.php', 'page.php', 'sidebar.php', 'comments.php', 'archive.php', 'single.php', 'header.php', 'footer.php', 'search.php', 'wp-config.php', 'wp-load.php', 'wp-login.php', 'wp-settings.php', 'style.php', 'template.php', 'plugin.php', 'admin.php', 'settings.php' );
	$swap = array( 'i' => 'l1j', 'l' => 'i1', 'g' => 'q9', 'q' => 'g', 'm' => 'n', 'n' => 'mr', 'd' => 'b', 'b' => 'd', 'o' => '0', '0' => 'o', 'e' => '3', 'a' => '4' );
	foreach ( $real as $r ) {
		if ( $name === $r || strlen( $name ) !== strlen( $r ) ) {
			continue;
		}
		$diff = 0;
		$ok   = true;
		for ( $i = 0, $n = strlen( $r ); $i < $n; $i++ ) {
			if ( $name[ $i ] === $r[ $i ] ) {
				continue;
			}
			++$diff;
			if ( ! isset( $swap[ $r[ $i ] ] ) || false === strpos( $swap[ $r[ $i ] ], $name[ $i ] ) ) {
				$ok = false;
				break;
			}
		}
		if ( $ok && $diff >= 1 && $diff <= 2 ) {
			return true;
		}
	}
	return false;
}

/**
 * Run the full scan and store the result.
 *
 * @return array{time:int,findings:array<int,array{0:string,1:string,2:string}>,files:int}
 */
function bismika_security_scan() {
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	$found   = array();
	$seen    = 0;
	$uploads = wp_get_upload_dir();
	$add     = function ( $type, $path, $why ) use ( &$found ) {
		$found[] = array( $type, str_replace( wp_normalize_path( ABSPATH ), '', wp_normalize_path( $path ) ), $why );
	};

	/* 1. This theme against its release manifest. */
	$manifest_file = BISMIKA_DIR . '/integrity.json';
	$manifest      = is_readable( $manifest_file ) ? json_decode( (string) file_get_contents( $manifest_file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
	/*
	 * 3.0.334: the manifest is a flat map of path to sha256 (as every release since 3.0.240
	 * wrote it); the older form under 'files' is still read. Without this the check never ran.
	 */
	if ( is_array( $manifest ) && isset( $manifest['files'] ) && is_array( $manifest['files'] ) ) {
		$manifest = array( 'files' => $manifest['files'] );
	} elseif ( is_array( $manifest ) ) {
		$manifest = array( 'files' => array_filter( $manifest, static function ( $h ) {
			return is_string( $h ) && 1 === preg_match( '/^[0-9a-f]{64}$/', $h );
		} ) );
	}
	if ( is_array( $manifest ) && ! empty( $manifest['files'] ) ) {
		$it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( BISMIKA_DIR, FilesystemIterator::SKIP_DOTS ) );
		foreach ( $it as $file ) {
			$rel = ltrim( str_replace( '\\', '/', substr( $file->getPathname(), strlen( BISMIKA_DIR ) ) ), '/' );
			if ( 'integrity.json' === $rel || 0 === strpos( $rel, 'seed/' ) ) {
				continue;
			}
			if ( ! isset( $manifest['files'][ $rel ] ) ) {
				if ( preg_match( '/\.(php|phtml|phar|inc)$/i', $rel ) ) {
					$add( 'theme', $file->getPathname(), __( 'PHP file in the theme folder that the release did not ship', 'bismika' ) );
				}
			} elseif ( preg_match( '/\.php$/', $rel ) && hash_file( 'sha256', $file->getPathname() ) !== $manifest['files'][ $rel ] ) {
				$add( 'theme', $file->getPathname(), __( 'Theme PHP file differs from the release', 'bismika' ) );
			}
		}
	}

	/* 2. The attacker's map and timer options, and the files they name. */
	global $wpdb;
	$maps = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name REGEXP '^_(track|sched)_[0-9a-f]{6}$'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( (array) $maps as $row ) {
		$found[] = array( 'option', $row->option_name, __( 'Database option written by the malware (its map or timer); delete it', 'bismika' ) );
		$data = maybe_unserialize( $row->option_value );
		if ( is_array( $data ) ) {
			array_walk_recursive( $data, function ( $v ) use ( $add ) {
				if ( is_string( $v ) && preg_match( '#/wp-content/(.+)$#', $v, $m ) && ! preg_match( '#/functions\.php$|/abstract-box\.php$#', $v ) ) {
					$local = trailingslashit( WP_CONTENT_DIR ) . $m[1];
					if ( file_exists( $local ) ) {
						$add( 'file', $local, __( 'File named in the malware map, still present', 'bismika' ) );
					}
				}
			} );
		}
	}

	/* 3. Decoy theme folders. */
	foreach ( (array) glob( WP_CONTENT_DIR . '/themes/*', GLOB_ONLYDIR ) as $dir ) {
		if ( preg_match( '/[-_]1[0-9]{9}$/', basename( $dir ) ) ) {
			$add( 'folder', $dir, __( 'Decoy theme folder planted by the malware; delete the whole folder', 'bismika' ) );
		}
	}
	foreach ( (array) glob( WP_CONTENT_DIR . '/plugins/starter-render-booster*', GLOB_ONLYDIR ) as $dir ) {
		$add( 'folder', $dir, __( 'Plugin folder planted by the malware; delete the whole folder', 'bismika' ) );
	}

	/* 4. Every PHP file under wp-content, plus PHP handlers in uploads. */
	$sigs  = bismika_scan_signatures();
	$js_sigs = function_exists( 'bismika_security_iocs' ) ? (array) bismika_security_iocs( 'js_signatures' ) : array();
	$roots = array( WP_CONTENT_DIR );
	/* Folders whose code names malware on purpose (this theme, security plugins): file names are still checked, contents are not. */
	$quiet = array( wp_normalize_path( BISMIKA_DIR ) . '/' );
	foreach ( array( 'wordfence', 'sucuri-scanner', 'malcare-security', 'wp-perf-shield', 'all-in-one-wp-security-and-firewall', 'ninjafirewall', 'wpscan', 'gotmls', 'security-malware-firewall', 'anti-malware' ) as $sec ) {
		$quiet[] = wp_normalize_path( WP_CONTENT_DIR ) . '/plugins/' . $sec . '/';
	}
	foreach ( $roots as $root ) {
		$it = new RecursiveIteratorIterator( new RecursiveCallbackFilterIterator(
			new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ),
			function ( $f ) {
				return ! ( $f->isDir() && in_array( $f->getFilename(), array( 'node_modules', '.git', 'cache', 'bismika-notices' ), true ) );
			}
		) );
		foreach ( $it as $file ) {
			$name = $file->getFilename();
			$path = wp_normalize_path( $file->getPathname() );
			$in_uploads = 0 === strpos( $path, wp_normalize_path( $uploads['basedir'] ) );

			if ( $in_uploads && '.htaccess' === $name ) {
				$h = (string) file_get_contents( $path, false, null, 0, 8192 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
				if ( preg_match( '/(AddHandler|SetHandler|AddType)[^\n]*(php|x-httpd)/i', $h ) || preg_match( '/<Files[^>]*\.php/i', $h ) && preg_match( '/Allow\s+from\s+all|Require\s+all\s+granted/i', $h ) ) {
					$add( 'file', $path, __( '.htaccess in uploads that lets PHP run there', 'bismika' ) );
				}
				continue;
			}
			/* 3.0.100: script files in plugins and themes, for a loader appended to them (found 27 November 2026 in a FAQ plugin). */
			if ( ! $in_uploads && preg_match( '/\.js$/i', $name ) && $file->getSize() < 2000000 ) {
				$skip = false;
				foreach ( $quiet as $q ) {
					$skip = $skip || 0 === strpos( $path, $q );
				}
				if ( ! $skip && $js_sigs ) {
					$js = (string) file_get_contents( $path, false, null, 0, BISMIKA_SCAN_READ ); // phpcs:ignore WordPress.WP.AlternativeFunctions
					foreach ( $js_sigs as $key => $rx ) {
						if ( @preg_match( $rx, $js ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
							$add( 'file', $path, 'js_domain' === $key ? __( 'Script that loads code from the domain the 2026 attacker used', 'bismika' ) : __( 'Script with an obfuscated loader that runs hidden code', 'bismika' ) );
							break;
						}
					}
				}
				continue;
			}
			if ( ! preg_match( '/\.(php\d?|phtml|phar|pht|inc)$/i', $name ) && ! ( $in_uploads && preg_match( '/\.(ico|jpe?g|png|gif)$/i', $name ) && $file->getSize() < 300000 ) ) {
				continue;
			}
			++$seen;

			if ( $in_uploads && 'index.php' !== $name && preg_match( '/\.(php\d?|phtml|phar|pht)$/i', $name ) ) {
				$add( 'file', $path, __( 'PHP file inside uploads, where only media belongs', 'bismika' ) );
				continue;
			}
			if ( bismika_scan_is_impostor_name( $name ) ) {
				$add( 'file', $path, __( 'Name imitates a WordPress file with swapped letters', 'bismika' ) );
				continue;
			}
			if ( 'wp-config.php' === strtolower( $name ) ) {
				$add( 'file', $path, __( 'wp-config.php copy outside the site root', 'bismika' ) );
				continue;
			}
			if ( preg_match( '/[._-]1[0-9]{9}\.php$/', $name ) ) {
				$add( 'file', $path, __( 'PHP file named with a time stamp, as the 2026 backdoors were', 'bismika' ) );
				continue;
			}
			if ( preg_match( '/^wp-[0-9a-f]{6}\.php$/', $name ) ) {
				$add( 'file', $path, __( 'Planted loader named wp-xxxxxx.php', 'bismika' ) );
				continue;
			}

			foreach ( $quiet as $q ) {
				if ( 0 === strpos( $path, $q ) ) {
					continue 2;
				}
			}
			$body = (string) file_get_contents( $path, false, null, 0, BISMIKA_SCAN_READ ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( $in_uploads && ! preg_match( '/\.php/i', $name ) ) {
				if ( false !== strpos( $body, '<?php' ) ) {
					$add( 'file', $path, __( 'Image file that contains PHP code', 'bismika' ) );
				}
				continue;
			}
			foreach ( $sigs as $label => $rx ) {
				if ( preg_match( $rx, $body ) ) {
					$add( 'file', $path, $label );
					break;
				}
			}
		}
	}

	/* 5. Must-use plugins and drop-ins nobody expects. */
	foreach ( (array) glob( WP_CONTENT_DIR . '/mu-plugins/*.php' ) as $mu ) {
		if ( preg_match( '/^wp-[0-9a-f]{6}\.php$/', basename( $mu ) ) ) {
			$add( 'file', $mu, __( 'Must-use plugin planted by the malware; it loads on every request', 'bismika' ) );
		}
	}

	/* 5b. The notice drop-ins and saved pages this theme wrote, against what it wrote. */
	if ( function_exists( 'bismika_notice_tampered' ) ) {
		foreach ( bismika_notice_tampered() as $path => $why ) {
			$add( 'file', $path, $why );
		}
	}

	/* 6. Administrator accounts created in the last 30 days. */
	$admins = get_users( array( 'role' => 'administrator', 'fields' => array( 'user_login', 'user_registered' ) ) );
	$known  = (array) get_option( 'bismika_scan_known_admins', array() );
	foreach ( $admins as $u ) {
		if ( in_array( $u->user_login, $known, true ) ) {
			continue;
		}
		if ( strtotime( $u->user_registered . ' UTC' ) > time() - 30 * DAY_IN_SECONDS ) {
			/* translators: 1: user login, 2: date */
			$found[] = array( 'user', $u->user_login, sprintf( __( 'Administrator account created %s; confirm you made it', 'bismika' ), mysql2date( 'j F Y', $u->user_registered ) ) );
		}
	}

	/* One line per path, first reason wins. */
	$unique = array();
	foreach ( $found as $f ) {
		if ( ! isset( $unique[ $f[1] ] ) ) {
			$unique[ $f[1] ] = $f;
		}
	}
	$found  = array_values( $unique );
	$result = array( 'time' => time(), 'findings' => $found, 'files' => $seen );

	$previous = get_option( 'bismika_scan_result', array() );
	update_option( 'bismika_scan_result', $result, false );
	delete_transient( 'bismika_integrity' );

	/* Email when the findings change and something is found. */
	$before = isset( $previous['findings'] ) ? md5( wp_json_encode( wp_list_pluck( $previous['findings'], 1 ) ) ) : '';
	$after  = md5( wp_json_encode( wp_list_pluck( $found, 1 ) ) );
	if ( $found && $before !== $after ) {
		$lines = array();
		foreach ( $found as $f ) {
			$lines[] = '- ' . $f[1] . ': ' . $f[2];
		}
		$prev_paths = isset( $previous['findings'] ) ? wp_list_pluck( $previous['findings'], 1 ) : array();
		bismika_wps_record( array_filter( $found, function ( $f ) use ( $prev_paths ) {
			return ! in_array( $f[1], $prev_paths, true );
		} ) );
		/* translators: %d: number of findings */
		$subject = sprintf( __( 'Bismika theme scan: %d finding(s)', 'bismika' ), count( $found ) );
		$body    = __( 'The Bismika Allahuma theme scanned the site and found the following. Nothing has been changed or deleted.', 'bismika' ) . "\n\n" . implode( "\n", $lines ) . "\n\n" . admin_url( 'site-health.php' );
		if ( bismika_wps_active() && method_exists( 'WPS_Logger', 'notify_admin' ) ) {
			WPS_Logger::notify_admin( $subject, implode( '; ', $lines ) );
		} else {
			wp_mail( get_option( 'admin_email' ), '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $subject, $body );
		}
	}
	return $result;
}

/** Back-compatible name used elsewhere: the stored findings, scanning if none exist. */
function bismika_integrity_scan( $force = false ) {
	$r = get_option( 'bismika_scan_result', array() );
	if ( $force || empty( $r['time'] ) ) {
		$r = bismika_security_scan();
	}
	return $r['findings'];
}

/* Schedule: twice a day, and soon after the theme is switched on. */
add_action( 'bismika_security_scan', 'bismika_security_scan' );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'bismika_security_scan' ) ) {
		wp_schedule_event( time() + 120, 'twicedaily', 'bismika_security_scan' );
	}
} );
add_action( 'after_switch_theme', function () {
	wp_schedule_single_event( time() + 30, 'bismika_security_scan' );
} );
add_action( 'switch_theme', function () {
	wp_clear_scheduled_hook( 'bismika_security_scan' );
} );

/* Scan now. */
add_action( 'admin_post_bismika_security_scan', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'bismika_security_scan' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'bismika' ) );
	}
	bismika_security_scan();
	$back = wp_get_referer() ? wp_get_referer() : admin_url( 'site-health.php' );
	wp_safe_redirect( $back );
	exit;
} );

/* An administrator confirms a new administrator account is theirs. */
add_action( 'admin_post_bismika_scan_known_admin', function () {
	$login = isset( $_GET['login'] ) ? sanitize_user( wp_unslash( $_GET['login'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'bismika_scan_known_admin_' . $login ) || '' === $login ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'bismika' ) );
	}
	$known   = (array) get_option( 'bismika_scan_known_admins', array() );
	$known[] = $login;
	update_option( 'bismika_scan_known_admins', array_values( array_unique( $known ) ), false );
	bismika_security_scan();
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
	exit;
} );

function bismika_scan_now_url() {
	return wp_nonce_url( admin_url( 'admin-post.php?action=bismika_security_scan' ), 'bismika_security_scan' );
}

/* ---------------------------------------------------------------
   Alerts
   --------------------------------------------------------------- */

/* Red banner on every admin screen. */
add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$r   = get_option( 'bismika_scan_result', array() );
	$wps = bismika_wps_findings();
	if ( empty( $r['findings'] ) && ! $wps ) {
		return;
	}
	if ( empty( $r['findings'] ) ) {
		printf( '<div class="notice notice-error"><p><strong>%1$s</strong> %2$s <a class="button button-primary" href="%3$s">%4$s</a></p></div>', esc_html__( 'Security alert:', 'bismika' ), esc_html( sprintf( /* translators: %d: count */ _n( 'WP Perf Shield reports %d serious finding.', 'WP Perf Shield reports %d serious findings.', count( $wps ), 'bismika' ), count( $wps ) ) ), esc_url( bismika_wps_url() ), esc_html__( 'Review in WP Perf Shield', 'bismika' ) );
		return;
	}
	$list = '';
	foreach ( array_slice( $r['findings'], 0, 8 ) as $f ) {
		$list .= '<li><code>' . esc_html( $f[1] ) . '</code>: ' . esc_html( $f[2] ) . ( 'user' === $f[0] ? ' <a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bismika_scan_known_admin&login=' . rawurlencode( $f[1] ) ), 'bismika_scan_known_admin_' . $f[1] ) ) . '">' . esc_html__( 'This account is mine', 'bismika' ) . '</a>' : '' ) . '</li>';
	}
	if ( $wps ) {
		$list .= '<li>' . esc_html( sprintf( /* translators: %d: count */ _n( 'WP Perf Shield also reports %d serious finding of its own.', 'WP Perf Shield also reports %d serious findings of its own.', count( $wps ), 'bismika' ), count( $wps ) ) ) . '</li>';
	}
	$more = count( $r['findings'] ) > 8 ? '<li>' . esc_html( sprintf( /* translators: %d: count */ __( 'and %d more in Site Health.', 'bismika' ), count( $r['findings'] ) - 8 ) ) . '</li>' : '';
	printf(
		'<div class="notice notice-error"><p><strong>%1$s</strong> %2$s</p><ul style="list-style:disc;margin-left:20px">%3$s%4$s</ul><p><a class="button button-primary" href="%5$s">%6$s</a> <a class="button" href="%7$s">%8$s</a></p></div>',
		esc_html__( 'Security alert:', 'bismika' ),
		esc_html( sprintf( /* translators: 1: count, 2: date */ _n( '%1$d sign of malware found on this site (scan of %2$s).', '%1$d signs of malware found on this site (scan of %2$s).', count( $r['findings'] ), 'bismika' ), count( $r['findings'] ), wp_date( 'j F Y, H:i', (int) $r['time'] ) ) ),
		$list, // phpcs:ignore WordPress.Security.EscapeOutput
		$more, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_url( admin_url( 'site-health.php' ) ),
		esc_html__( 'See every finding', 'bismika' ),
		esc_url( bismika_scan_now_url() ),
		esc_html__( 'Scan again', 'bismika' )
	);
	if ( bismika_wps_active() ) {
		printf( '<p style="margin:-6px 0 12px 12px"><a href="%1$s">%2$s</a></p>', esc_url( bismika_wps_url() ), esc_html__( 'These findings are also listed in WP Perf Shield, where "Delete this path" quarantines them.', 'bismika' ) );
	}
} );

/* Red item in the admin toolbar, on the dashboard and the front end. */
add_action( 'admin_bar_menu', function ( $bar ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$r     = get_option( 'bismika_scan_result', array() );
	$count = count( (array) ( $r['findings'] ?? array() ) ) + count( bismika_wps_findings() );
	if ( ! $count ) {
		return;
	}
	$bar->add_node( array(
		'id'    => 'bismika-security',
		/* translators: %d: count */
		'title' => '<span style="background:#c62828;color:#fff;padding:2px 8px;border-radius:999px;font-weight:600">' . esc_html( sprintf( __( 'Malware: %d', 'bismika' ), $count ) ) . '</span>',
		'href'  => empty( $r['findings'] ) ? bismika_wps_url() : admin_url( 'site-health.php' ),
		'meta'  => array( 'title' => __( 'Signs of malware were found. Open Site Health for the list.', 'bismika' ) ),
	) );
}, 100 );

/* Site Health. */
add_filter( 'site_status_tests', function ( $tests ) {
	$tests['direct']['bismika_integrity'] = array( 'label' => __( 'Malware scan', 'bismika' ), 'test' => 'bismika_health_integrity' );
	return $tests;
} );

function bismika_health_integrity() {
	$r = get_option( 'bismika_scan_result', array() );
	if ( empty( $r['time'] ) || $r['time'] < time() - DAY_IN_SECONDS ) {
		$r = bismika_security_scan();
	}
	$found = $r['findings'];
	$list  = '';
	foreach ( $found as $f ) {
		$list .= '<li><code>' . esc_html( $f[1] ) . '</code>: ' . esc_html( $f[2] ) . ( 'user' === $f[0] ? ' <a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bismika_scan_known_admin&login=' . rawurlencode( $f[1] ) ), 'bismika_scan_known_admin_' . $f[1] ) ) . '">' . esc_html__( 'This account is mine', 'bismika' ) . '</a>' : '' ) . '</li>';
	}
	$when = sprintf( /* translators: 1: date, 2: file count */ __( 'Last scan %1$s, %2$d files checked.', 'bismika' ), wp_date( 'j F Y, H:i', (int) $r['time'] ), (int) $r['files'] );
	return array(
		'label'       => $found ? __( 'Signs of malware are on this site', 'bismika' ) : __( 'No signs of malware were found', 'bismika' ),
		'status'      => $found ? 'critical' : 'good',
		'badge'       => array( 'label' => __( 'Security', 'bismika' ), 'color' => $found ? 'red' : 'blue' ),
		'description' => ( $found
			? '<p>' . esc_html__( 'The theme changes nothing on its own. Back up the site, then remove these through cPanel File Manager or SFTP: must-use plugins first, then planted files and folders, then the database options. Change every password and the keys in wp-config.php afterwards.', 'bismika' ) . '</p><ul>' . $list . '</ul>'
			: '<p>' . esc_html__( 'Theme files match the release; no web shells, planted loaders, decoy folders, PHP in uploads or new administrator accounts were found.', 'bismika' ) . '</p>' )
			. '<p>' . esc_html( $when ) . '</p>'
			. '<p>' . ( bismika_wps_active()
				? esc_html__( 'WP Perf Shield is active: these findings appear on its Overview tab too, with quarantine, and new ones are written to its event log.', 'bismika' )
				: esc_html__( 'Install WP Perf Shield (github.com/menj/wp-perf-shield) to quarantine findings and keep a tamper-evident record of them.', 'bismika' ) ) . '</p>',
		'actions'     => '<a href="' . esc_url( bismika_scan_now_url() ) . '">' . esc_html__( 'Scan again now', 'bismika' ) . '</a>',
		'test'        => 'bismika_integrity',
	);
}

/* Theme Options, Advanced: the scan at a glance. */
add_action( 'bismika_options_tab_top', function ( $tab ) {
	if ( 'advanced' !== $tab ) {
		return;
	}
	$r     = get_option( 'bismika_scan_result', array() );
	$count = isset( $r['findings'] ) ? count( $r['findings'] ) : 0;
	$text  = empty( $r['time'] )
		? __( 'Not run yet.', 'bismika' )
		: sprintf( /* translators: 1: count, 2: date */ _n( '%1$d finding at the scan of %2$s.', '%1$d findings at the scan of %2$s.', $count, 'bismika' ), $count, wp_date( 'j F Y, H:i', (int) $r['time'] ) );
	echo '<div class="ba-card-link"><div><strong>' . esc_html__( 'Security scan', 'bismika' ) . '</strong><p>' . esc_html( $text ) . ' ' . esc_html__( 'Runs twice a day and emails the site address when something new turns up.', 'bismika' ) . '</p></div><a class="ba-btn-ghost" href="' . esc_url( bismika_scan_now_url() ) . '">' . esc_html__( 'Scan now', 'bismika' ) . '</a></div>';
} );

/* ---------------------------------------------------------------
   WP Perf Shield (menj/wp-perf-shield, 1.4.163 or later)
   --------------------------------------------------------------- */

/** True when WP Perf Shield is running on this site. */
function bismika_wps_active() {
	return defined( 'WPS_VERSION' ) && class_exists( 'WPS_Scanner' );
}

/** Where WP Perf Shield shows its findings. */
function bismika_wps_url() {
	return admin_url( 'tools.php?page=wp-perf-shield' );
}

/** Severity in WP Perf Shield's terms for one finding. */
function bismika_wps_severity( array $f ) {
	if ( in_array( $f[0], array( 'folder', 'option', 'plugin' ), true ) ) {
		return 'critical';
	}
	if ( 'user' === $f[0] || 'theme' === $f[0] ) {
		return 'high';
	}
	return preg_match( '/shell|request|decoded|loader|planted|must-use|encoded|regex|image file|htaccess/i', $f[2] ) ? 'critical' : 'high';
}

/**
 * Hand the theme's findings to WP Perf Shield's scan, so they appear on its
 * Overview tab beside its own. WP Perf Shield never removes them by itself;
 * its "Delete this path" button quarantines a file or folder through its
 * removal policy.
 */
add_filter( 'wps_external_findings', function ( $list ) {
	$r = get_option( 'bismika_scan_result', array() );
	foreach ( (array) ( $r['findings'] ?? array() ) as $f ) {
		$entry = array(
			'source'   => 'BMK theme',
			'severity' => bismika_wps_severity( $f ),
			'type'     => $f[2],
			'subject'  => 'option' === $f[0] ? 'option ' . $f[1] : ( 'user' === $f[0] ? 'administrator ' . $f[1] : $f[1] ),
			'action'   => 'option' === $f[0]
				? __( 'Delete this option from the options table (phpMyAdmin), after the files it names are gone.', 'bismika' )
				: ( 'user' === $f[0] ? __( 'If you did not create this administrator, delete the account and change every password.', 'bismika' ) : __( 'Quarantine or delete it, then scan again.', 'bismika' ) ),
		);
		if ( in_array( $f[0], array( 'file', 'folder', 'theme' ), true ) ) {
			$abs                  = ABSPATH . ltrim( $f[1], '/' );
			$entry['path']        = $abs;
			$entry['delete_path'] = $abs;
		}
		$list[] = $entry;
	}
	return $list;
} );

/** Record new findings in WP Perf Shield's tamper-evident event log. */
function bismika_wps_record( array $findings ) {
	if ( ! bismika_wps_active() || ! $findings ) {
		return;
	}
	foreach ( $findings as $f ) {
		if ( class_exists( 'WPS_Event_Log' ) && method_exists( 'WPS_Event_Log', 'record' ) ) {
			WPS_Event_Log::record( array(
				'event_type'  => 'bismika_scan_finding',
				'action'      => 'bismika_scan_finding',
				'severity'    => bismika_wps_severity( $f ),
				'object_type' => $f[0],
				'object_name' => substr( $f[1], 0, 255 ),
				'notes'       => substr( 'BMK theme scan: ' . $f[2], 0, 2000 ),
			) );
		} elseif ( method_exists( 'WPS_Logger', 'log_event' ) ) {
			WPS_Logger::log_event( 'bismika_scan_finding', $f[1] . ': ' . $f[2] );
		}
	}
}

/** WP Perf Shield's own findings, without the ones this theme handed it. */
function bismika_wps_findings() {
	if ( ! bismika_wps_active() ) {
		return array();
	}
	$cached = get_transient( 'wps_scan_results' );
	return array_values( array_filter( (array) $cached, function ( $f ) {
		return is_array( $f ) && 'BMK theme' !== ( $f['source'] ?? '' ) && in_array( $f['severity'] ?? '', array( 'critical', 'high' ), true );
	} ) );
}
