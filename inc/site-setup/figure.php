<?php
/**
 * inc/site-setup/figure.php: where a second picture goes in an article (3.0.269).
 *
 * The standard asks for a picture in the text as well as the featured one.
 * It is set between sections: before the second heading when there is one,
 * else after the third paragraph, always at the top level of the article
 * (never inside a quotation, list, box or table).
 *
 * @package Bismika
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param string $content Post content (blocks or plain HTML).
 * @param string $figure  The picture, as a block (blocks) or a figure element.
 * @return string The content with the picture in it, or unchanged when no place is found.
 */
function bismika_insert_figure( $content, $figure_block, $figure_plain ) {
	if ( false !== strpos( $content, '<!-- wp:' ) ) {
		/* Top-level block boundaries. */
		if ( ! preg_match_all( '#<!-- (/?)wp:([a-z0-9/-]+)(?: \{.*?\})? (/?)-->#s', $content, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
			return $content;
		}
		$depth    = 0;
		$tops     = array(); // each: array( start, end, name )
		$open     = null;
		foreach ( $m as $t ) {
			$closing = '/' === $t[1][0];
			$self    = '/' === $t[3][0];
			$name    = $t[2][0];
			if ( $self ) {
				if ( 0 === $depth ) {
					$tops[] = array( $t[0][1], $t[0][1] + strlen( $t[0][0] ), $name );
				}
				continue;
			}
			if ( ! $closing ) {
				if ( 0 === $depth ) {
					$open = array( $t[0][1], $name );
				}
				$depth++;
			} else {
				$depth--;
				if ( 0 === $depth && $open ) {
					$tops[] = array( $open[0], $t[0][1] + strlen( $t[0][0] ), $open[1] );
					$open   = null;
				}
			}
		}
		$heads = 0;
		$paras = 0;
		foreach ( $tops as $i => $b ) {
			if ( 'heading' === $b[2] ) {
				$heads++;
				if ( 2 === $heads && $paras >= 1 ) {
					return substr( $content, 0, $b[0] ) . $figure_block . "\n\n" . substr( $content, $b[0] );
				}
			} elseif ( 'paragraph' === $b[2] ) {
				$paras++;
				if ( $paras >= 4 && $heads < 2 ) {
					return substr( $content, 0, $b[1] ) . "\n\n" . $figure_block . substr( $content, $b[1] );
				}
			}
		}
		return $content;
	}
	/* Plain article: blank-line paragraphs. */
	$parts = preg_split( '~(\r?\n\s*\r?\n)~', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	$heads = 0;
	$paras = 0;
	foreach ( $parts as $k => $p ) {
		if ( $k % 2 || '' === trim( $p ) ) {
			continue;
		}
		if ( preg_match( '~^\s*<h[1-6]\b~i', $p ) ) {
			$heads++;
			if ( 2 === $heads && $paras >= 1 ) {
				array_splice( $parts, $k, 0, array( $figure_plain, "\n\n" ) );
				return implode( '', $parts );
			}
		} elseif ( ! preg_match( '~^\s*<(?:ul|ol|blockquote|figure|table|div|hr|img|pre|section|aside)\b~i', $p ) ) {
			$paras++;
			if ( $paras >= 4 && $heads < 2 ) {
				array_splice( $parts, $k + 1, 0, array( "\n\n", $figure_plain ) );
				return implode( '', $parts );
			}
		}
	}
	return $content;
}
