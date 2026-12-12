<?php
/**
 * inc/site-setup/footnote-order.php: footnote numbers in order, one per statement (3.0.312).
 *
 * Owner's rule (2026-12-12): footnote numbers that stand together (only
 * punctuation or space between them) cite one statement and become one
 * number, with the notes' texts joined; the numbers run 1, 2, 3 ... in the
 * order they appear in the text, and the notes list follows the same order.
 * The same algorithm is in .claude/tools/footnote_fix.py; keep them in step.
 *
 * @package Bismika
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Applies the footnote rules to one text.
 *
 * @param string $content Post content.
 * @param array  $notes   The notes list (each: id, content).
 * @return array array( content, notes, merged ).
 */
function bismika_footnote_order( $content, $notes ) {
	$ref = '~<sup data-fn="([^"]+)"[^>]*><a[^>]*>(\d+)</a></sup>~u';
	if ( ! preg_match_all( $ref, $content, $m, PREG_OFFSET_CAPTURE | PREG_SET_ORDER ) ) {
		return array( $content, $notes, 0 );
	}
	$by = array();
	foreach ( (array) $notes as $n ) {
		if ( is_array( $n ) && isset( $n['id'] ) ) {
			$by[ (string) $n['id'] ] = $n;
		}
	}
	$toks   = $m;
	$groups = array();
	$cur    = array( $toks[0] );
	for ( $i = 1; $i < count( $toks ); $i++ ) {
		$a       = $toks[ $i - 1 ];
		$b       = $toks[ $i ];
		$from    = $a[0][1] + strlen( $a[0][0] );
		$between = substr( $content, $from, $b[0][1] - $from );
		$joined  = ! preg_match( '~</(?:p|li|td|th|h[1-6]|blockquote|figcaption|ul|ol|table|tr)>|<br\s*/?>|<!--~', $between )
			&& ! preg_match( '~\w~u', wp_strip_all_tags( $between ) );
		if ( $joined ) {
			$cur[] = $b;
		} else {
			$groups[] = $cur;
			$cur      = array( $b );
		}
	}
	$groups[] = $cur;
	$merged   = 0;
	$drop     = array();
	foreach ( $groups as $g ) {
		$ids = array();
		foreach ( $g as $t ) {
			if ( ! in_array( $t[1][0], $ids, true ) ) {
				$ids[] = $t[1][0];
			}
		}
		$last = $g[ count( $g ) - 1 ];
		foreach ( array_slice( $g, 0, -1 ) as $t ) {
			$drop[] = array( $t[0][1], strlen( $t[0][0] ) );
		}
		if ( count( $ids ) < 2 ) {
			continue;
		}
		$keep  = $last[1][0];
		$parts = array();
		foreach ( $ids as $id ) {
			if ( isset( $by[ $id ] ) ) {
				$parts[] = trim( (string) $by[ $id ]['content'] );
			}
		}
		if ( isset( $by[ $keep ] ) ) {
			$by[ $keep ]['content'] = implode( ' ', $parts );
		}
		foreach ( $ids as $id ) {
			if ( $id !== $keep ) {
				unset( $by[ $id ] );
			}
		}
		$merged += count( $ids ) - 1;
	}
	usort(
		$drop,
		static function ( $x, $y ) {
			return $x[0] <=> $y[0];
		}
	);
	$out = '';
	$pos = 0;
	foreach ( $drop as $d ) {
		$out .= substr( $content, $pos, $d[0] - $pos );
		$pos  = $d[0] + $d[1];
	}
	$content = $out . substr( $content, $pos );
	$order   = array();
	$content = preg_replace_callback(
		$ref,
		static function ( $x ) use ( &$order ) {
			if ( ! in_array( $x[1], $order, true ) ) {
				$order[] = $x[1];
			}
			$n = array_search( $x[1], $order, true ) + 1;
			return preg_replace( '~>' . $x[2] . '</a>~', '>' . $n . '</a>', $x[0], 1 );
		},
		$content
	);
	$sorted = array();
	foreach ( $order as $id ) {
		if ( isset( $by[ $id ] ) ) {
			$sorted[] = $by[ $id ];
			unset( $by[ $id ] );
		}
	}
	return array( $content, array_merge( $sorted, array_values( $by ) ), $merged );
}
