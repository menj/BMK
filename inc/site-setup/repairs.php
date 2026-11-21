<?php
/**
 * inc/site-setup/repairs.php: link and image repairs in article text.
 *
 * Run by the Site Setup step "links" after categories and tags settle, so
 * every internal link points at an article's final address. Fixes, from a
 * full crawl of the live site:
 *
 *   - images served through the old Jetpack image proxy (i0 to i3.wp.com),
 *     which answers 400 or 404, now load from this site;
 *   - addresses under the misspelt /wp-content/upload/ folder use whichever
 *     of upload/ and uploads/ holds the file on this server;
 *   - links to this site written with http://, with or without www, or to an
 *     address that now redirects (old /archives/ and /index.php/ paths,
 *     shortened or renamed slugs, ?p= links) point straight at the article;
 *   - outside links that no longer answer point to the Internet Archive
 *     copy nearest the article's publication year; typing slips are fixed.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/** Host names this site has used. */
function bismika_repair_hosts() {
	$host  = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$bare  = preg_replace( '/^www\./', '', $host );
	$hosts = array( $host, $bare, 'www.' . $bare, 'bismikaallahuma.org', 'www.bismikaallahuma.org' );
	return array_values( array_unique( (array) apply_filters( 'bismika_repair_hosts', $hosts ) ) );
}

/** Regex alternation of the site's host names. */
function bismika_repair_host_re() {
	return implode( '|', array_map( static function ( $h ) {
		return preg_quote( $h, '#' );
	}, bismika_repair_hosts() ) );
}

/**
 * A path under /wp-content/upload/ or /wp-content/uploads/: the one that
 * exists on this server, or the uploads/ form when neither does.
 */
function bismika_repair_upload_path( $path ) {
	if ( ! preg_match( '#^/wp-content/uploads?/(.+)$#i', $path, $m ) ) {
		return $path;
	}
	$rest = rawurldecode( $m[1] );
	foreach ( array( '/wp-content/upload/', '/wp-content/uploads/' ) as $base ) {
		if ( file_exists( untrailingslashit( ABSPATH ) . $base . $rest ) || file_exists( WP_CONTENT_DIR . substr( $base, 11 ) . $rest ) ) {
			return $base . $m[1];
		}
	}
	return '/wp-content/uploads/' . $m[1];
}

/**
 * The current address of the article a path once pointed to, or '' when
 * the path is not an article or already current.
 *
 * @param string $path  Path with query, no host.
 * @return string Permalink, or ''.
 */
function bismika_repair_resolve( $path ) {
	global $wpdb;
	static $cache = array();
	if ( isset( $cache[ $path ] ) ) {
		return $cache[ $path ];
	}
	$cache[ $path ] = '';
	$parts = wp_parse_url( $path );
	$p     = isset( $parts['path'] ) ? $parts['path'] : '/';
	if ( preg_match( '#^/(wp-content|wp-admin|wp-includes|wp-json|feed|tag|category|author|page)/#', $p ) || preg_match( '#\.[a-z0-9]{2,4}$#i', $p ) && ! preg_match( '#\.(html?|php)$#i', $p ) ) {
		return '';
	}
	$id = 0;
	if ( isset( $parts['query'] ) && preg_match( '/(?:^|&)(?:p|page_id)=(\d+)/', $parts['query'], $q ) ) {
		$id = (int) $q[1];
	}
	if ( ! $id ) {
		$id = url_to_postid( home_url( $p ) );
	}
	/* Subject and archive pages keep their own addresses. */
	if ( ! $id && ( '/' === $p || get_category_by_path( $p, false ) || substr_count( trim( $p, '/' ), '/' ) < 1 ) ) {
		return '';
	}
	if ( ! $id ) {
		$seg = basename( untrailingslashit( preg_replace( '#\.(html?|php)$#i', '', $p ) ) );
		$seg = sanitize_title( rawurldecode( $seg ) );
		if ( strlen( $seg ) >= 4 && ! in_array( $seg, array( 'index', 'archives', 'articles' ), true ) ) {
			// phpcs:disable WordPress.DB.DirectDatabaseQuery
			$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_name = %s AND post_type IN ('post','page') AND post_status = 'publish' LIMIT 1", $seg ) );
			if ( ! $id ) {
				$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT p.ID FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_wp_old_slug' AND m.meta_value = %s AND p.post_status = 'publish' LIMIT 1", $seg ) );
			}
			if ( ! $id && strlen( $seg ) >= 20 ) {
				/* Old /archives/ addresses cut slugs short. Accept a single match only. */
				$hits = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_name LIKE %s AND post_type = 'post' AND post_status = 'publish' LIMIT 2", $wpdb->esc_like( $seg ) . '%' ) );
				$id   = 1 === count( $hits ) ? (int) $hits[0] : 0;
			}
			// phpcs:enable
		}
	}
	if ( ! $id || 'publish' !== get_post_status( $id ) ) {
		return '';
	}
	$link = get_permalink( $id );
	if ( untrailingslashit( (string) wp_parse_url( $link, PHP_URL_PATH ) ) === untrailingslashit( $p ) && empty( $parts['query'] ) ) {
		return '';
	}
	$cache[ $path ] = $link;
	return $link;
}

/** The dead-address list, loaded once. */
function bismika_repair_dead_links() {
	static $data = null;
	if ( null === $data ) {
		$data = require __DIR__ . '/dead-links.php';
	}
	return $data;
}

/**
 * Repair one article's text.
 *
 * @param string  $content Article text.
 * @param WP_Post $post    The article.
 * @param array   $stats   Counts by kind, added to.
 * @return string
 */
function bismika_repair_content( $content, $post, array &$stats ) {
	$hosts = bismika_repair_host_re();

	/* 1. Images through the old image proxy. */
	$content = preg_replace_callback(
		'#https?://i[0-3]\.wp\.com/(?:' . $hosts . ')(/[^"\'\s?<>]+)(?:\?[^"\'\s<>]*)?#i',
		static function ( $m ) use ( &$stats ) {
			$stats['proxy'] = ( $stats['proxy'] ?? 0 ) + 1;
			return home_url( bismika_repair_upload_path( $m[1] ) );
		},
		$content
	);

	/* 2. The site's own addresses, in href and src. */
	$content = preg_replace_callback(
		'#\b(href|src)=(["\'])(?:https?:)?//(?:' . $hosts . ')(/[^"\']*)?\2#i',
		static function ( $m ) use ( &$stats ) {
			$path = isset( $m[3] ) && '' !== $m[3] ? html_entity_decode( $m[3], ENT_QUOTES ) : '/';
			$frag = '';
			if ( false !== ( $h = strpos( $path, '#' ) ) ) {
				$frag = substr( $path, $h );
				$path = substr( $path, 0, $h );
			}
			$new = home_url( bismika_repair_upload_path( $path ) );
			if ( 'href' === strtolower( $m[1] ) ) {
				$current = bismika_repair_resolve( $path );
				if ( $current ) {
					$new = $current;
					$stats['moved'] = ( $stats['moved'] ?? 0 ) + 1;
				}
			}
			$out = $m[1] . '=' . $m[2] . esc_url( $new . $frag ) . $m[2];
			if ( $out !== $m[0] ) {
				$stats['own'] = ( $stats['own'] ?? 0 ) + 1;
			}
			return $out;
		},
		$content
	);

	/* Root-relative links to addresses that now redirect. */
	$content = preg_replace_callback(
		'#\bhref=(["\'])(/(?!/)[^"\'\#]*)(\#[^"\']*)?\1#i',
		static function ( $m ) use ( &$stats ) {
			$current = bismika_repair_resolve( html_entity_decode( $m[2], ENT_QUOTES ) );
			if ( ! $current ) {
				return $m[0];
			}
			$stats['moved'] = ( $stats['moved'] ?? 0 ) + 1;
			return 'href=' . $m[1] . esc_url( $current . ( $m[3] ?? '' ) ) . $m[1];
		},
		$content
	);

	/* Flash video players (<object>/<embed> with youtube.com/v/ID) play nowhere since 2021: the YouTube embed block. */
	$content = preg_replace_callback(
		'#(?:<object\b[^>]*>(?:(?!</object>).)*?youtube\.com/v/([\w-]{11})(?:(?!</object>).)*</object>|<embed\b[^>]*youtube\.com/v/([\w-]{11})[^>]*>(?:\s*</embed>)?)#is',
		static function ( $m ) use ( &$stats ) {
			$id  = '' !== $m[1] ? $m[1] : $m[2];
			$url = 'https://www.youtube.com/watch?v=' . $id;
			$stats['video'] = ( $stats['video'] ?? 0 ) + 1;
			return "\n<!-- wp:embed {\"url\":\"" . $url . "\",\"type\":\"video\",\"providerNameSlug\":\"youtube\",\"responsive\":true} -->\n"
				. "<figure class=\"wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube\"><div class=\"wp-block-embed__wrapper\">\n"
				. $url . "\n</div></figure>\n<!-- /wp:embed -->\n";
		},
		$content
	);

	/* Google Custom Search links (retired by Google, and carrying the old AdSense publisher ID): the site's own search. */
	$content = preg_replace_callback(
		'#\bhref=(["\'])https?://(?:www\.)?google\.com/custom\?[^"\']*\1#i',
		static function ( $m ) use ( &$stats ) {
			$query = array();
			wp_parse_str( (string) wp_parse_url( html_entity_decode( substr( $m[0], 6, -1 ), ENT_QUOTES ), PHP_URL_QUERY ), $query );
			if ( empty( $query['q'] ) ) {
				return $m[0];
			}
			$stats['search'] = ( $stats['search'] ?? 0 ) + 1;
			return 'href=' . $m[1] . esc_url( add_query_arg( 's', rawurlencode( (string) $query['q'] ), home_url( '/' ) ) ) . $m[1];
		},
		$content
	);

	/* 3. Outside addresses that no longer answer. */
	$dead = bismika_repair_dead_links();
	$year = (int) get_the_date( 'Y', $post );
	foreach ( $dead['replace'] as $from => $to ) {
		foreach ( array_unique( array( $from, esc_attr( $from ) ) ) as $needle ) {
			$n = 0;
			$content = str_replace( array( 'href="' . $needle . '"', "href='" . $needle . "'" ), array( 'href="' . $to . '"', "href='" . $to . "'" ), $content, $n );
			$stats['slip'] = ( $stats['slip'] ?? 0 ) + $n;
		}
	}
	foreach ( $dead['archive'] as $url ) {
		$to = 'https://web.archive.org/web/' . ( $year ? $year : '2' ) . '/' . $url;
		foreach ( array_unique( array( $url, esc_attr( $url ), str_replace( '&', '&amp;', $url ), str_replace( ' ', '%20', $url ) ) ) as $needle ) {
			$n = 0;
			$content = str_replace( array( 'href="' . $needle . '"', "href='" . $needle . "'" ), array( 'href="' . esc_attr( $to ) . '"', "href='" . esc_attr( $to ) . "'" ), $content, $n );
			$stats['archived'] = ( $stats['archived'] ?? 0 ) + $n;
		}
	}
	return $content;
}
