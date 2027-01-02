<?php
/**
 * inc/upload-guard.php: a maintenance page while the theme is being uploaded (3.0.407).
 *
 * Over FTP the files of a release arrive one by one, so for some minutes the
 * theme is half old and half new and a page may end in an error 500. Before
 * anything else loads, the theme's code is compared with the release's own
 * list (integrity.json). Until every file is in, each request is answered
 * with the maintenance page and status 503, which tells search engines to
 * come back later. The site opens by itself when the last file arrives.
 *
 * The files are read only when one of them has changed; an ordinary request
 * looks at their times and sizes alone. One or two files changed by hand,
 * with no new release, never close the site. A difference that stays after
 * 30 quiet minutes, with no file missing, is accepted.
 *
 * Runs before every other module, so it uses nothing from them.
 *
 * @package Bismika_Allahuma
 * @since   3.0.407
 */

defined( 'ABSPATH' ) || exit;

/** Quiet time after which a difference counts as meant (seconds). */
const BISMIKA_UPLOAD_QUIET = 1800;

/** The release's code files: path => sha256. Empty when the list is unreadable. */
function bismika_upload_manifest( $dir ) {
	$list = is_readable( $dir . '/integrity.json' ) ? json_decode( (string) file_get_contents( $dir . '/integrity.json' ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
	$out  = array();
	foreach ( is_array( $list ) ? $list : array() as $path => $hash ) {
		if ( is_string( $hash ) && preg_match( '~^(?:functions\.php|theme\.json|(?:inc|patterns|parts|templates)/.+)$~', $path ) ) {
			$out[ $path ] = $hash;
		}
	}
	return $out;
}

/** Times and sizes of those files and of the list, as one short mark. */
function bismika_upload_mark( $dir, array $manifest ) {
	$mark = '';
	foreach ( array_merge( array( 'integrity.json' ), array_keys( $manifest ) ) as $path ) {
		$s     = @stat( $dir . '/' . $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- a missing file is an answer.
		$mark .= $s ? $s['ctime'] . ',' . $s['mtime'] . ',' . $s['size'] . ';' : '-;';
	}
	return md5( $mark );
}

/** What differs from the list: missing and changed paths. A file saved with Windows line endings counts as the same. */
function bismika_upload_compare( $dir, array $manifest ) {
	$out = array( 'missing' => array(), 'changed' => array() );
	foreach ( $manifest as $path => $hash ) {
		$body = is_file( $dir . '/' . $path ) ? file_get_contents( $dir . '/' . $path ) : false; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( false === $body ) {
			$out['missing'][] = $path;
		} elseif ( hash( 'sha256', $body ) !== $hash && hash( 'sha256', str_replace( "\r\n", "\n", $body ) ) !== $hash ) {
			$out['changed'][] = $path;
		}
	}
	return $out;
}

/**
 * Whether the theme is half uploaded.
 *
 * @param string $dir     Theme folder.
 * @param string $version The version functions.php states.
 * @param int    $now     Time.
 */
function bismika_upload_in_progress( $dir, $version, $now ) {
	$manifest = bismika_upload_manifest( $dir );
	$known    = get_option( 'bismika_upload_ok', array() );
	$known    = is_array( $known ) ? $known : array();
	if ( ! $manifest ) {
		/* The list itself is arriving, or was never shipped. A site already running this version stays open. */
		return file_exists( $dir . '/integrity.json' ) && ( $known['version'] ?? '' ) !== $version;
	}
	$mark = bismika_upload_mark( $dir, $manifest );
	if ( ( $known['mark'] ?? '' ) === $mark ) {
		return false;
	}
	$list  = md5( (string) wp_json_encode( $manifest ) );
	$wait  = get_option( 'bismika_upload_wait', array() );
	$wait  = is_array( $wait ) ? $wait : array();
	$fresh = ( $wait['mark'] ?? '' ) !== $mark;
	if ( $fresh ) {
		$diff = bismika_upload_compare( $dir, $manifest );
		$n    = count( $diff['changed'] );
		$wait = array(
			'mark'    => $mark,
			'since'   => $now,
			'missing' => count( $diff['missing'] ),
			'closed'  => $diff['missing'] || $n > 2 || ( $n && $known && ( ( $known['version'] ?? '' ) !== $version || ( $known['list'] ?? '' ) !== $list ) )
				/* The first upload that brings this guard: nothing is on record, and functions.php is newer than the list. */
				|| ( ! $known && in_array( 'functions.php', $diff['changed'], true ) ),
		);
	}
	if ( $wait['closed'] && ( $wait['missing'] || $now - (int) $wait['since'] < BISMIKA_UPLOAD_QUIET ) ) {
		if ( $fresh ) {
			update_option( 'bismika_upload_wait', $wait, false );
		}
		return true;
	}
	update_option( 'bismika_upload_ok', array( 'mark' => $mark, 'version' => $version, 'list' => $list ), true );
	delete_option( 'bismika_upload_wait' );
	return false;
}

/** The maintenance page: the saved 503 page, or a plain one where it is not saved yet. */
function bismika_upload_page() {
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	if ( ! headers_sent() ) {
		status_header( 503 );
		nocache_headers();
		header( 'Retry-After: 300' );
		header( 'Content-Type: text/html; charset=utf-8' );
	}
	$saved = WP_CONTENT_DIR . '/bismika-notices/503.html';
	if ( is_readable( $saved ) && filesize( $saved ) ) {
		readfile( $saved ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	} else {
		echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Maintenance | Bismika Allahuma</title></head><body style="margin:0;min-height:100vh;display:grid;place-items:center;background:#14233b;color:#fff;font-family:Georgia,serif;text-align:center"><main style="padding:24px"><h1>The site is being updated</h1><p>It will be back in a few minutes.</p></main></body></html>';
	}
	exit;
}

if ( ! ( defined( 'WP_CLI' ) && WP_CLI ) && bismika_upload_in_progress( BISMIKA_DIR, BISMIKA_VERSION, time() ) ) {
	bismika_upload_page();
}
