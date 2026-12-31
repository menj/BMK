<?php
/**
 * Scheduled articles whose time has passed.
 *
 * WordPress publishes a scheduled article through a one-off event in its cron
 * list. When that event is lost (two requests writing the list at once, a host
 * that kills the request), the article stays "Missed schedule" and its address
 * is not found. This publishes such articles, keeping their dates.
 *
 * @package Bismika_Allahuma
 * @since   3.0.397
 */

defined( 'ABSPATH' ) || exit;

/**
 * Publish every scheduled article whose date has passed.
 *
 * @param int $grace Seconds past the date before an article counts as missed.
 * @return int[] Posts published.
 */
function bismika_publish_missed( $grace = 0 ) {
	global $wpdb;
	$ids = $wpdb->get_col( $wpdb->prepare( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'future' AND post_date_gmt > '1970-01-01 00:00:00' AND post_date_gmt <= %s ORDER BY post_date_gmt LIMIT 20",
		gmdate( 'Y-m-d H:i:s', time() - (int) $grace )
	) );
	$done = array();
	foreach ( array_map( 'intval', $ids ) as $id ) {
		clean_post_cache( $id );
		if ( 'future' !== get_post_status( $id ) ) {
			continue;
		}
		wp_clear_scheduled_hook( 'publish_future_post', array( $id ) );
		wp_publish_post( $id );
		$done[] = $id;
	}
	return $done;
}

/* Looked for at most every five minutes; two minutes' grace leaves WordPress its own turn. */
add_action( 'wp_loaded', function () {
	if ( wp_installing() || get_transient( 'bismika_missed_check' ) ) {
		return;
	}
	set_transient( 'bismika_missed_check', 1, 5 * MINUTE_IN_SECONDS );
	if ( bismika_publish_missed( 2 * MINUTE_IN_SECONDS ) && function_exists( 'bismika_rm_sitemap_flush' ) ) {
		bismika_rm_sitemap_flush();
	}
} );
