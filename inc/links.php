<?php
/**
 * inc/links.php: internal links always use the site's permalinks (3.0.1).
 *
 * A link saved while the site had plain permalinks keeps its plain address
 * (?cat=9, ?page_id=57, ?p=123, ?post_type=bismika_video) after the
 * permalinks change: menus built by Site Setup on a new install were the
 * case on the live site. bismika_pretty_links() turns each such address,
 * where it is the link's whole query, into the item's permalink. It runs on
 * every rendered block and on article text, and Site Setup's "nav_links"
 * step uses it to repair the stored menus and templates.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/**
 * The permalink for one plain query, or '' when there is none to give.
 *
 * @param string $key   p, page_id, cat, tag_id or post_type.
 * @param string $value Its value.
 * @return string
 */
function bismika_pretty_target( $key, $value ) {
	switch ( $key ) {
		case 'p':
		case 'page_id':
			$post = get_post( (int) $value );
			return ( $post && 'publish' === $post->post_status ) ? (string) get_permalink( $post ) : '';
		case 'cat':
		case 'tag_id':
			$link = get_term_link( (int) $value, 'cat' === $key ? 'category' : 'post_tag' );
			return is_wp_error( $link ) ? '' : (string) $link;
		case 'post_type':
			$link = post_type_exists( $value ) ? get_post_type_archive_link( $value ) : false;
			return $link ? (string) $link : '';
	}
	return '';
}

/**
 * Rewrite plain internal addresses in HTML or serialized block markup:
 * href="…" attributes and the "url" of navigation links.
 *
 * @param string $html Markup.
 * @return string
 */
function bismika_pretty_links( $html ) {
	$html = (string) $html;
	if ( '' === (string) get_option( 'permalink_structure' ) || false === strpos( $html, '?' ) || ! preg_match( '/[?](?:p|page_id|cat|tag_id|post_type)=/', $html ) ) {
		return $html;
	}
	$host = preg_quote( (string) wp_parse_url( home_url(), PHP_URL_HOST ), '#' );
	$path = preg_quote( untrailingslashit( (string) wp_parse_url( home_url(), PHP_URL_PATH ) ), '#' );
	$base = '(?:https?:(?:\\\\?/){2}(?:www\.)?' . $host . '(?::\d+)?)?' . $path . '(?:\\\\?/)?(?:index\.php)?';
	return preg_replace_callback(
		'#(href=["\']|"url":")(' . $base . '\?(p|page_id|cat|tag_id|post_type)=([A-Za-z0-9_-]+))(\#[^"\'\s]*)?(?=["\'])#',
		static function ( $m ) {
			$to = bismika_pretty_target( $m[3], $m[4] );
			if ( '' === $to ) {
				return $m[0];
			}
			if ( 0 === strpos( $m[1], '"url"' ) && false !== strpos( $m[2], '\\/' ) ) {
				$to = str_replace( '/', '\\/', $to ); // Keep JSON's escaped slashes as they were.
			}
			return $m[1] . $to . ( $m[5] ?? '' );
		},
		$html
	);
}

/**
 * Links to this site written without https:// ("bismikaallahuma.org/…")
 * resolve against the page they sit on and break; they get the scheme back.
 *
 * @param string $html Markup.
 * @return string
 */
function bismika_schemeless_links( $html ) {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	if ( '' === $host || false === strpos( (string) $html, $host ) ) {
		return $html;
	}
	$scheme = (string) wp_parse_url( home_url(), PHP_URL_SCHEME );
	/* Also the site's own links written with http:// or www. (old files and articles): the current address. */
	return preg_replace( '#(href=["\'])(?:https?://)?(?:www\.)?' . preg_quote( $host, '#' ) . '(?=[/"\'])#i', '$1' . $scheme . '://' . $host, (string) $html );
}
add_filter( 'the_content', 'bismika_schemeless_links', 19 );

/**
 * Links to subject pages written with the /category/ base, when the site
 * strips it (3.0.23): /category/christianity/christian-doctrines/ becomes
 * /christianity/christian-doctrines/, so menus and articles saved before
 * the base was stripped do not send readers through a redirect. Only paths
 * whose first part is a subject are changed; feeds and other suffixes are
 * kept. Handles href="…" and the "url" of navigation links (JSON).
 *
 * @param string $html Markup.
 * @return string
 */
function bismika_category_base_links( $html ) {
	$html = (string) $html;
	if ( false === strpos( $html, 'category' ) || ! function_exists( 'bismika_category_base_stripped' ) ) {
		return $html;
	}
	static $re = null;
	if ( null === $re ) {
		$re = '';
		if ( bismika_category_base_stripped() ) {
			$cats = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false, 'fields' => 'slugs' ) );
			if ( $cats && ! is_wp_error( $cats ) ) {
				$base = trim( (string) get_option( 'category_base' ), '/' );
				$base = preg_quote( '' !== $base ? $base : 'category', '#' );
				$host = preg_quote( (string) wp_parse_url( home_url(), PHP_URL_HOST ), '#' );
				$path = preg_quote( untrailingslashit( (string) wp_parse_url( home_url(), PHP_URL_PATH ) ), '#' );
				$alt  = implode( '|', array_map( static function ( $s ) {
					return preg_quote( $s, '#' );
				}, $cats ) );
				$re   = '#((?:href=["\']|"url":")(?:https?:(?:\\\\?/){2}(?:www\.)?' . $host . '(?::\d+)?)?' . $path . '(\\\\?/))' . $base . '\\\\?/(?=(?:' . $alt . ')(?:\\\\?/|["\'\#?]))#';
			}
		}
	}
	return '' === $re ? $html : (string) preg_replace( $re, '$1', $html );
}

add_filter( 'render_block', static function ( $content, $block ) {
	if ( empty( $block['blockName'] ) ) {
		return $content;
	}
	$content = bismika_category_base_links( $content );
	if ( false === strpos( (string) $content, '?' ) ) {
		return $content;
	}
	return bismika_pretty_links( $content );
}, 20, 2 );
add_filter( 'the_content', 'bismika_category_base_links', 20 );
add_filter( 'widget_text', 'bismika_category_base_links', 20 );
add_filter( 'the_content', 'bismika_pretty_links', 20 );
add_filter( 'widget_text', 'bismika_pretty_links', 20 );
