<?php
/**
 * inc/further-reading.php: one Further reading list per article (3.0.49).
 *
 * Site Setup used to add each related article as its own paragraph,
 * "Further reading: <sentence with a link>", so an article linked from
 * several new ones showed a stack of announced lines. Before the notes are
 * placed (priority 12), every such line is taken out and its link joins the
 * article's Further reading list as a plain title; where the article has no
 * list, one is made where the first line stood. The stored text is untouched.
 *
 * @package Bismika_Allahuma
 * @since   3.0.49
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fold "Further reading:" lines into the Further reading list.
 *
 * @param string $html The content.
 * @return string
 */
function bismika_further_merge( $html ) {
	if ( false === strpos( (string) $html, 'bismika-further-line' ) ) {
		return $html;
	}
	if ( ! preg_match_all( '~<p[^>]*class="[^"]*bismika-further-line[^"]*"[^>]*>(.*?)</p>~s', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	$items = array();
	$seen  = array();
	foreach ( $m[1] as $i => $inner ) {
		if ( ! preg_match_all( '~<a\s[^>]*href="([^"]+)"[^>]*>(.*?)</a>~s', $inner[0], $a, PREG_SET_ORDER ) ) {
			continue;
		}
		$last = end( $a );
		$href = html_entity_decode( $last[1] );
		$key  = untrailingslashit( (string) wp_parse_url( $href, PHP_URL_PATH ) );
		if ( isset( $seen[ $key ] ) ) {
			continue;
		}
		$seen[ $key ] = true;
		$id           = url_to_postid( $href );
		$title        = $id ? get_the_title( $id ) : wp_strip_all_tags( $last[2] );
		$items[]      = '<li><a href="' . esc_url( $href ) . '">' . esc_html( wp_strip_all_tags( $title ) ) . '</a></li>';
	}
	$first = $m[0][0][1];
	foreach ( array_reverse( $m[0] ) as $p ) {
		$html = substr_replace( $html, '', $p[1], strlen( $p[0] ) );
	}
	if ( ! $items ) {
		return $html;
	}

	/* Links the list already carries are not repeated. */
	$list_at = strrpos( $html, 'bismika-further-list' );
	$end     = false !== $list_at ? strpos( $html, '</ul>', $list_at ) : false;
	if ( false !== $end ) {
		$list  = substr( $html, $list_at, $end - $list_at );
		$items = array_filter(
			$items,
			static function ( $li ) use ( $list ) {
				preg_match( '~href="([^"]+)"~', $li, $h );
				$path = untrailingslashit( (string) wp_parse_url( html_entity_decode( $h[1] ), PHP_URL_PATH ) );
				return '' === $path || false === strpos( $list, $path );
			}
		);
		return substr( $html, 0, $end ) . implode( '', $items ) . substr( $html, $end );
	}
	$section = '<h2 class="wp-block-heading bismika-further no-toc">' . esc_html__( 'Further reading', 'bismika' ) . '</h2><ul class="wp-block-list bismika-further-list">' . implode( '', $items ) . '</ul>';
	return substr_replace( $html, $section, min( $first, strlen( $html ) ), 0 );
}
add_filter( 'the_content', 'bismika_further_merge', 11 );
