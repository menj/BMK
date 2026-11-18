<?php
/**
 * inc/start-here/start-here.php: reader guides (For Muslims, For
 * Christians, For Researchers) and their starter tags.
 *
 * Built once by Site Setup on the first admin visit after activation, and
 * on demand with WP-CLI:
 *   wp bismika start-here            dry run: shows what would change
 *   wp bismika start-here --apply    carry it out
 *   wp bismika start-here --apply --rebuild   rewrite guide pages made earlier
 *
 * @package Bismika_Allahuma
 * @since   3.0.0 Replaces the bismika-start-here plugin.
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/content.php';
require __DIR__ . '/class-bismika-start-here.php';

/* Guide pages carry their summary as an excerpt, shown in the navy header. */
add_action( 'init', function () {
	add_post_type_support( 'page', 'excerpt' );
} );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'bismika start-here', function ( $args, $assoc ) {
		$report = Bismika_Start_Here::run( array(
			'apply'   => ! empty( $assoc['apply'] ),
			'rebuild' => ! empty( $assoc['rebuild'] ),
		) );
		$rows = array();
		foreach ( $report as $row ) {
			$rows[] = array( 'step' => $row[0], 'item' => $row[1], 'result' => $row[2] );
		}
		WP_CLI\Utils\format_items( 'table', $rows, array( 'step', 'item', 'result' ) );
		if ( empty( $assoc['apply'] ) ) {
			WP_CLI::log( 'Dry run. Add --apply to make these changes.' );
		}
	}, array( 'shortdesc' => 'Build the reader guide pages and starter tags.' ) );
}
