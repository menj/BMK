<?php
/**
 * Integrity check: read-only. Finds the persistence the 2026 infection of
 * bismikaallahuma.org left behind, and any file in this theme's folder that
 * the release did not ship.
 *
 * Evidence (live database of 20 November 2026): the option `_track_a764e5`
 * maps the attacker's footholds: an include line added to this theme's
 * functions.php for wp-200f4d.php, a must-use plugin, three droppers inside
 * plugins, a copy inside abstract-box, and a PHP file with its own .htaccess
 * in uploads. `_sched_b5ee73` is its timer.
 *
 * Nothing here deletes or changes a file. Findings appear in Site Health
 * (critical) and as an admin notice for administrators.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/** Run the scan, at most once an hour unless forced. */
function bismika_integrity_scan( $force = false ) {
	$cached = get_transient( 'bismika_integrity' );
	if ( ! $force && is_array( $cached ) ) {
		return $cached;
	}
	$found = array();

	/* 1. Files in the theme folder that the release did not ship, or changed. */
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
					$found[] = array( 'theme-extra', $rel, __( 'PHP file in the theme folder that the release did not ship', 'bismika' ) );
				}
				continue;
			}
			if ( preg_match( '/\.php$/', $rel ) && hash_file( 'sha256', $file->getPathname() ) !== $manifest['files'][ $rel ] ) {
				$found[] = array( 'theme-changed', $rel, __( 'Theme PHP file differs from the release', 'bismika' ) );
			}
		}
	}

	/* 2. Footholds recorded by the attacker's own map, and its known names. */
	global $wpdb;
	$maps = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name REGEXP '^_(track|sched)_[0-9a-f]{6}$'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$paths = array();
	foreach ( (array) $maps as $row ) {
		$found[] = array( 'option', $row->option_name, __( 'Option written by the malware (map or timer)', 'bismika' ) );
		$data = maybe_unserialize( $row->option_value );
		array_walk_recursive( $data, function ( $v, $k ) use ( &$paths ) {
			if ( is_string( $v ) && in_array( $k, array( 'file', 'php', 'jpg', 'htaccess', 0, 1, 2 ), true ) && preg_match( '#/wp-content/.+#', $v ) ) {
				$paths[] = $v;
			}
		} );
	}
	foreach ( array_unique( $paths ) as $p ) {
		$local = preg_replace( '#^.*?/wp-content/#', trailingslashit( WP_CONTENT_DIR ), $p );
		if ( file_exists( $local ) ) {
			$found[] = array( 'file', str_replace( ABSPATH, '', $local ), __( 'File named in the malware map, still present', 'bismika' ) );
		}
	}

	/* 3. Patterns the infection used elsewhere: wp-xxxxxx.php files and PHP in uploads. */
	$globs = array(
		WP_CONTENT_DIR . '/mu-plugins/wp-*.php',
		WP_CONTENT_DIR . '/plugins/*/wp-??????.php',
		WP_CONTENT_DIR . '/plugins/*/includes/wp-??????.php',
		WP_CONTENT_DIR . '/themes/*/wp-??????.php',
		WP_CONTENT_DIR . '/plugins/starter-render-booster*',
		WP_CONTENT_DIR . '/easypost',
		WP_CONTENT_DIR . '/upgrade-temp-backup/*.php',
		WP_CONTENT_DIR . '/upgrade/*.php',
		WP_CONTENT_DIR . '/languages/worksec.php',
	);
	$uploads = wp_get_upload_dir();
	$globs[] = $uploads['basedir'] . '/*.php';
	$globs[] = $uploads['basedir'] . '/*/*.php';
	$globs[] = $uploads['basedir'] . '/*/*/*.php';
	foreach ( $globs as $g ) {
		foreach ( (array) glob( $g ) as $hit ) {
			if ( $hit && 'index.php' !== basename( $hit ) ) {
				$found[] = array( 'file', str_replace( ABSPATH, '', $hit ), __( 'Matches a file pattern this infection used', 'bismika' ) );
			}
		}
	}
	/* Decoy themes: copies of a real theme renamed name-1791852298 or name_1792360830. */
	foreach ( (array) glob( WP_CONTENT_DIR . '/themes/*', GLOB_ONLYDIR ) as $dir ) {
		if ( preg_match( '/[-_]1[0-9]{9}$/', basename( $dir ) ) ) {
			$found[] = array( 'file', str_replace( ABSPATH, '', $dir ), __( 'Decoy theme folder planted by the infection; delete the whole folder', 'bismika' ) );
		}
	}

	/* Web shells: Tiny File Manager copies, marked by an eight-character comment on the first line. */
	foreach ( array( WP_CONTENT_DIR . '/themes', WP_CONTENT_DIR . '/plugins', WP_CONTENT_DIR . '/mu-plugins', $uploads['basedir'] ) as $root ) {
		if ( ! is_dir( $root ) ) {
			continue;
		}
		$it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) );
		foreach ( $it as $file ) {
			if ( ! preg_match( '/\.(php|phtml|phar)$/i', $file->getFilename() ) || $file->getSize() < 1000 ) {
				continue;
			}
			$head = (string) file_get_contents( $file->getPathname(), false, null, 0, 2048 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( preg_match( '/^<!--[A-Za-z0-9]{8}-->/', $head ) || false !== stripos( $head, 'Tiny File Manager' ) ) {
				$found[] = array( 'file', str_replace( ABSPATH, '', $file->getPathname() ), __( 'Web shell (Tiny File Manager)', 'bismika' ) );
			}
		}
	}

	foreach ( (array) glob( WP_CONTENT_DIR . '/themes/*/functions.php' ) as $fn ) {
		$head = (string) file_get_contents( $fn, false, null, 0, 200000 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( preg_match( "#@include_once\s+dirname\(__FILE__\)\s*\.\s*'/wp-[0-9a-f]{6}\.php'#", $head ) ) {
			$found[] = array( 'file', str_replace( ABSPATH, '', $fn ), __( 'functions.php carries the malware include line', 'bismika' ) );
		}
	}

	$seen = array();
	foreach ( $found as $i => $f ) {
		if ( isset( $seen[ $f[1] ] ) ) {
			unset( $found[ $i ] );
		}
		$seen[ $f[1] ] = true;
	}
	$found = array_values( $found );
	set_transient( 'bismika_integrity', $found, HOUR_IN_SECONDS );
	return $found;
}

add_filter( 'site_status_tests', function ( $tests ) {
	$tests['direct']['bismika_integrity'] = array( 'label' => __( 'Theme and site integrity', 'bismika' ), 'test' => 'bismika_health_integrity' );
	return $tests;
} );

function bismika_health_integrity() {
	$found = bismika_integrity_scan( true );
	$list  = '';
	foreach ( $found as $f ) {
		$list .= '<li><code>' . esc_html( $f[1] ) . '</code>: ' . esc_html( $f[2] ) . '</li>';
	}
	return array(
		'label'       => $found ? __( 'Signs of the 2026 infection are still on this site', 'bismika' ) : __( 'No signs of the 2026 infection were found', 'bismika' ),
		'status'      => $found ? 'critical' : 'good',
		'badge'       => array( 'label' => __( 'Security', 'bismika' ), 'color' => $found ? 'red' : 'blue' ),
		'description' => $found
			? '<p>' . esc_html__( 'These files and options match the infection recorded in this site’s database. The theme changes nothing on its own. Remove them through cPanel File Manager or SFTP in this order: the must-use plugin, the droppers, the files in uploads, then the options; then change every password and the keys in wp-config.php.', 'bismika' ) . '</p><ul>' . $list . '</ul>'
			: '<p>' . esc_html__( 'The theme folder matches the release, and none of the known files or options are present.', 'bismika' ) . '</p>',
		'test'        => 'bismika_integrity',
	);
}

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$found = bismika_integrity_scan();
	if ( ! $found ) {
		return;
	}
	printf(
		'<div class="notice notice-error"><p><strong>%1$s</strong> %2$s <a href="%3$s">%4$s</a></p></div>',
		esc_html__( 'Security:', 'bismika' ),
		esc_html( sprintf( /* translators: %d: number of findings */ _n( '%d sign of the 2026 infection is still on this site.', '%d signs of the 2026 infection are still on this site.', count( $found ), 'bismika' ), count( $found ) ) ),
		esc_url( admin_url( 'site-health.php' ) ),
		esc_html__( 'See the list in Site Health', 'bismika' )
	);
} );
