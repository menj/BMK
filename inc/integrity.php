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
	return array(
		__( 'Web shell (Tiny File Manager)', 'bismika' )            => '/Tiny File Manager|tinyfilemanager|H3K\s*~\s*Tiny/i',
		__( 'Web shell (WSO, b374k, c99, r57, FilesMan)', 'bismika' ) => '/\b(?:WSO\s+[0-9.]+|b374k|c99shell|r57shell|FilesMan|IndoXploit|AnonymousFox|Alfa\s*Shell|marijuana\s*shell)\b/i',
		__( 'Runs decoded or decompressed code', 'bismika' )         => '/\b(?:eval|assert)\s*\(\s*(?:@\s*)?(?:base64_decode|gzinflate|gzuncompress|gzdecode|str_rot13|strrev|rawurldecode|hex2bin|convert_uudecode)\s*\(/i',
		__( 'Runs code sent in a web request', 'bismika' )           => '/\b(?:eval|assert|system|shell_exec|passthru|exec|popen|proc_open|create_function)\s*\(\s*(?:@\s*)?(?:stripslashes\s*\(\s*)?\$_(?:POST|GET|REQUEST|COOKIE|SERVER|FILES)\b/i',
		__( 'Calls a function named by a web request', 'bismika' )   => '/\$_(?:POST|GET|REQUEST|COOKIE)\s*\[[^\]]+\]\s*\(\s*\$_(?:POST|GET|REQUEST|COOKIE)/i',
		__( 'Regex /e execution', 'bismika' )                        => '/preg_replace\s*\(\s*([\'"])(.).{0,200}?\2[imsxuADSUXJ]*e[imsxuADSUXJ]*\1/s',
		__( 'Large encoded payload', 'bismika' )                     => '/(?:base64_decode|gzinflate|str_rot13)\s*\(\s*[\'"][A-Za-z0-9+\/=\s]{2000,}[\'"]/',
		__( 'Loader line for a planted file', 'bismika' )            => "#@include(?:_once)?\s*\(?\s*dirname\s*\(\s*__FILE__\s*\)\s*\.\s*'/wp-[0-9a-f]{6}\.php'#",
		__( 'Marked web shell (eight-character comment on line one)', 'bismika' ) => '/\A<!--[A-Za-z0-9]{8}-->\s*<\?php/',
	);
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
		wp_mail(
			get_option( 'admin_email' ),
			/* translators: 1: site name, 2: number of findings */
			sprintf( __( '[%1$s] Security scan: %2$d finding(s)', 'bismika' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), count( $found ) ),
			__( 'The Bismika Allahuma theme scanned the site and found the following. Nothing has been changed or deleted.', 'bismika' ) . "\n\n" . implode( "\n", $lines ) . "\n\n" . admin_url( 'site-health.php' )
		);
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
	$r = get_option( 'bismika_scan_result', array() );
	if ( empty( $r['findings'] ) ) {
		return;
	}
	$list = '';
	foreach ( array_slice( $r['findings'], 0, 8 ) as $f ) {
		$list .= '<li><code>' . esc_html( $f[1] ) . '</code>: ' . esc_html( $f[2] ) . ( 'user' === $f[0] ? ' <a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bismika_scan_known_admin&login=' . rawurlencode( $f[1] ) ), 'bismika_scan_known_admin_' . $f[1] ) ) . '">' . esc_html__( 'This account is mine', 'bismika' ) . '</a>' : '' ) . '</li>';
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
} );

/* Red item in the admin toolbar, on the dashboard and the front end. */
add_action( 'admin_bar_menu', function ( $bar ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$r = get_option( 'bismika_scan_result', array() );
	if ( empty( $r['findings'] ) ) {
		return;
	}
	$bar->add_node( array(
		'id'    => 'bismika-security',
		/* translators: %d: count */
		'title' => '<span style="background:#c62828;color:#fff;padding:2px 8px;border-radius:999px;font-weight:600">' . esc_html( sprintf( __( 'Malware: %d', 'bismika' ), count( $r['findings'] ) ) ) . '</span>',
		'href'  => admin_url( 'site-health.php' ),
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
			. '<p>' . esc_html( $when ) . '</p>',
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
