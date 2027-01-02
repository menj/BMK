<?php
/**
 * inc/pending-links.php: links to articles that are not published yet (3.0.406).
 *
 * Articles are written ahead and link to one another, so a page already out
 * may point to one scheduled for later, and its reader met a "not found"
 * page. Until the article is out its name is shown as plain text, and a line
 * of a reading list that holds nothing else is left off. The link comes back
 * by itself once the article is published; the stored text is not changed.
 *
 * @package Bismika_Allahuma
 * @since   3.0.406
 */

defined( 'ABSPATH' ) || exit;

/** Articles and pages not out yet: address => true and "id:N" => true. Read once a page. */
function bismika_pending_targets() {
	static $list = null;
	if ( null === $list ) {
		global $wpdb;
		$list = array();
		$rows = $wpdb->get_results( "SELECT ID, post_name FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('future','draft','pending','private')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( (array) $rows as $row ) {
			$list[ 'id:' . $row->ID ] = true;
			if ( '' !== $row->post_name && ! bismika_pending_is_out( $row->post_name ) ) {
				$list[ $row->post_name ] = true;
			}
		}
	}
	return $list;
}

/** Whether something published already answers this address (a draft copy of a live article shares its name). */
function bismika_pending_is_out( $slug ) {
	static $out = null;
	if ( null === $out ) {
		global $wpdb;
		$out = array_flip( (array) $wpdb->get_col( "SELECT post_name FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status = 'publish'" ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	return isset( $out[ $slug ] );
}

/**
 * Page markup with links to unpublished articles as plain text.
 *
 * @param string $html    Markup.
 * @param array  $pending From bismika_pending_targets().
 * @param string $host    The site's host, without "www.".
 */
function bismika_pending_unlink( $html, array $pending, $host ) {
	$own  = '(?:https?://(?:www\.)?' . preg_quote( $host, '~' ) . '(?::\d+)?)?';
	$link = '<a\b(?=[^>]*\shref="' . $own . '/(?:\?p=(\d+)|([a-z0-9\-]+)/?)(?:\#[^"]*)?")[^>]*>((?:(?!</?a\b).)*+)</a>';
	$is   = static function ( $id, $slug ) use ( $pending ) {
		return isset( $pending[ '' !== $id ? 'id:' . $id : $slug ] );
	};
	/* A reading-list line that is the link alone. */
	$new = preg_replace_callback( '~<li\b[^>]*>\s*' . $link . '\s*</li>\s*~su', static function ( $m ) use ( $is ) {
		return $is( $m[1], $m[2] ) ? '' : $m[0];
	}, $html );
	/* A list left empty would stand as a heading with nothing under it: its lines stay, as text. */
	if ( null !== $new && $new !== $html && preg_match( '~<(ul|ol)\b[^>]*>\s*</\1>~', $new ) && ! preg_match( '~<(ul|ol)\b[^>]*>\s*</\1>~', $html ) ) {
		$new = $html;
	}
	$new = null === $new ? null : preg_replace_callback( '~' . $link . '~su', static function ( $m ) use ( $is ) {
		return $is( $m[1], $m[2] ) ? $m[3] : $m[0];
	}, $new );
	return null === $new ? $html : $new;
}

add_filter( 'render_block_core/group', static function ( $html, $block ) {
	if ( is_admin() || false === strpos( (string) ( $block['attrs']['className'] ?? '' ), 'bismika-main' ) ) {
		return $html;
	}
	$pending = bismika_pending_targets();
	return $pending ? bismika_pending_unlink( (string) $html, $pending, preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) ) : $html;
}, 30, 2 );
