<?php
/**
 * Source links (3.0.273): archive copies for dead hosts, rel="nofollow" on links to
 * polemical material (owner's rule, 2026-12-04), and the regex edits in
 * inc/data/source-links.json. Pure string work, used by the source_links step.
 *
 * @package Bismika
 */

defined( 'ABSPATH' ) || exit;

/**
 * Apply the source-links rules to one piece of HTML.
 *
 * @param string $html Post content or note HTML.
 * @param array  $cfg  Decoded inc/data/source-links.json.
 * @param string $slug Post slug.
 * @return string
 */
function bismika_source_links( $html, $cfg, $slug = '' ) {
	$html = (string) $html;
	if ( '' === $html ) {
		return $html;
	}
	foreach ( (array) ( $cfg['archive'] ?? array() ) as $from => $to ) {
		$html = str_replace( 'href="' . $from . '"', 'href="' . $to . '"', $html );
	}
	foreach ( (array) ( $cfg['regex'][ $slug ] ?? array() ) as $pair ) {
		if ( is_array( $pair ) && 2 === count( $pair ) ) {
			$out  = @preg_replace( $pair[0], $pair[1], $html ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			$html = null === $out ? $html : $out;
		}
	}
	$patterns = array_map( 'strtolower', (array) ( $cfg['nofollow']['patterns'] ?? array() ) );
	$patterns = array_merge( $patterns, array_map( 'strtolower', (array) ( $cfg['nofollow']['slug_patterns'][ $slug ] ?? array() ) ) );
	return (string) preg_replace_callback(
		'~<a\s[^>]*\bhref="(https?://[^"]+)"[^>]*>~i',
		static function ( $m ) use ( $patterns ) {
			$href = strtolower( html_entity_decode( $m[1] ) );
			$hit  = false;
			foreach ( $patterns as $p ) {
				if ( '' !== $p && false !== strpos( $href, $p ) ) {
					$hit = true;
					break;
				}
			}
			if ( ! $hit ) {
				return $m[0];
			}
			if ( preg_match( '~\brel="([^"]*)"~i', $m[0], $r ) ) {
				if ( false !== stripos( $r[1], 'nofollow' ) ) {
					return $m[0];
				}
				return str_replace( $r[0], 'rel="nofollow ' . trim( $r[1] ) . '"', $m[0] );
			}
			return preg_replace( '~^<a\s~i', '<a rel="nofollow noopener" ', $m[0], 1 );
		},
		$html
	);
}
