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

/*
 * Guide pages built before 3.0.1 kept the site's age in their summaries
 * ("since 2003", "More than twenty years of responses"); they read
 * without it.
 */
add_filter( 'get_the_excerpt', static function ( $text, $post = null ) {
	$post = get_post( $post );
	if ( ! $post || 'page' !== $post->post_type || ! in_array( $post->post_name, function_exists( 'bismika_slug_now' ) ? array_merge( array( 'for-muslims', 'for-christians', 'for-researchers' ), array_map( 'bismika_slug_now', array( 'for-muslims', 'for-christians', 'for-researchers', 'contribute-and-donate' ) ) ) : array( 'for-muslims', 'for-christians', 'for-researchers' ), true ) ) {
		return $text;
	}
	$text = preg_replace( '/\s+since\s+(?:19|20)\d{2}(?=[.,;])/', '', (string) $text );
	$text = str_replace( 'has answered the claims made against Islam.', 'answers the claims made against Islam.', $text );
	return str_replace( 'More than twenty years of responses are open to you.', 'The whole archive is open to you.', $text );
}, 20, 2 );
