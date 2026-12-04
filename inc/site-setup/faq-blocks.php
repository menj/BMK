<?php
/**
 * inc/site-setup/faq-blocks.php: plain FAQ sections become Rank Math FAQ blocks (3.0.170).
 *
 * Many of the site's own articles end with a heading "Frequently asked
 * questions" followed by paragraphs written as
 * "<p><strong>Question?</strong> Answer</p>". Rank Math reads only its own
 * FAQ block for the FAQPage schema, and the theme's accordion
 * (inc/faq-accordion.php) styles only that block, so these sections showed
 * as plain text. This turns each run of such paragraphs after the heading
 * into one rank-math/faq-block with the same words. Paragraphs that are not
 * a bold question followed by its answer end the run and stay as they are.
 *
 * @package Bismika_Allahuma
 * @since   3.0.170
 */

defined( 'ABSPATH' ) || exit;

/**
 * Converts the plain FAQ section(s) of a post's content.
 *
 * @param string $content Post content (block markup).
 * @param string $slug    Post slug, used for the question ids.
 * @return string The content, unchanged when there is nothing to convert.
 */
function bismika_faq_to_block( $content, $slug ) {
	$content = (string) $content;
	if ( false !== strpos( $content, 'wp:rank-math/faq-block' ) ) {
		return $content;
	}
	$head = '~(<!-- wp:heading[^>]*-->\s*<h([23])[^>]*>\s*(?:Frequently[- ]asked questions|Questions and answers|Common questions)\s*</h\2>\s*<!-- /wp:heading -->\s*)~iu';
	if ( ! preg_match( $head, $content, $m, PREG_OFFSET_CAPTURE ) ) {
		return $content;
	}
	$start = $m[0][1] + strlen( $m[0][0] );
	$para  = '~\G<!-- wp:paragraph(?: \{[^>]*\})? -->\s*<p>\s*<strong>(.+?)</strong>\s*(.+?)</p>\s*<!-- /wp:paragraph -->\s*~su';
	$pos   = $start;
	$items = array();
	while ( preg_match( $para, $content, $p, 0, $pos ) ) {
		$q = trim( wp_strip_all_tags( $p[1] ) );
		$a = trim( $p[2] );
		if ( '' === $q || '' === $a || ! preg_match( '~\?\s*$~u', $q ) ) {
			break;
		}
		$items[] = array( html_entity_decode( $q, ENT_QUOTES | ENT_HTML5, 'UTF-8' ), $a );
		$pos    += strlen( $p[0] );
	}
	if ( count( $items ) < 2 ) {
		return $content;
	}
	$base  = 'faq-question-' . sanitize_title( $slug );
	$attrs = array();
	$html  = '';
	foreach ( $items as $i => $it ) {
		$id      = $base . '-' . ( $i + 1 );
		$attrs[] = array(
			'id'      => $id,
			'title'   => $it[0],
			'content' => $it[1],
			'visible' => true,
		);
		$html .= '<div id="' . esc_attr( $id ) . '" class="rank-math-faq-item"><h3 class="rank-math-question">' . esc_html( $it[0] ) . '</h3><div class="rank-math-answer">' . $it[1] . '</div></div>';
	}
	$block = '<!-- wp:rank-math/faq-block ' . wp_json_encode( array( 'questions' => $attrs ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . " -->\n"
		. '<div class="wp-block-rank-math-faq-block">' . $html . "</div>\n<!-- /wp:rank-math/faq-block -->\n\n";
	return substr( $content, 0, $start ) . $block . substr( $content, $pos );
}

/**
 * Adds and removes questions in a post's Rank Math FAQ block (3.0.171), so
 * each block holds 6 to 8 questions (owner's rule). Idempotent: a question
 * already present is not added again, and a removed one is simply absent.
 *
 * @param string $content Post content.
 * @param array  $edit    { add: [ {title, content} ], remove: [ title ] }.
 * @param string $slug    Post slug, for new question ids.
 * @return string
 */
function bismika_faq_edit( $content, array $edit, $slug ) {
	$content = (string) $content;
	if ( ! preg_match( '~<!-- wp:rank-math/faq-block (\{.*?\}) -->.*?<!-- /wp:rank-math/faq-block -->~s', $content, $m, PREG_OFFSET_CAPTURE ) ) {
		return $content;
	}
	$attrs = json_decode( $m[1][0], true );
	if ( ! is_array( $attrs ) || ! isset( $attrs['questions'] ) ) {
		return $content;
	}
	$qs     = (array) $attrs['questions'];
	$remove = array_map( 'strval', (array) ( $edit['remove'] ?? array() ) );
	$qs     = array_values( array_filter( $qs, static function ( $q ) use ( $remove ) {
		return ! in_array( (string) $q['title'], $remove, true );
	} ) );
	/* 3.0.171: questions rewritten (Socratic form), with an optional change to the answer: { q, title, from, to, content }. */
	foreach ( (array) ( $edit['retitle'] ?? array() ) as $r ) {
		if ( in_array( (string) $r['title'], array_map( static function ( $q ) {
			return (string) $q['title'];
		}, $qs ), true ) ) {
			continue;
		}
		foreach ( $qs as $k => $q ) {
			if ( false === strpos( (string) $q['title'], (string) $r['q'] ) ) {
				continue;
			}
			$qs[ $k ]['title'] = (string) $r['title'];
			if ( isset( $r['content'] ) ) {
				$qs[ $k ]['content'] = (string) $r['content'];
			} elseif ( isset( $r['from'], $r['to'] ) ) {
				$qs[ $k ]['content'] = str_replace( (array) $r['from'], (array) $r['to'], (string) $q['content'] );
			}
			break;
		}
	}
	$titles = array_map( static function ( $q ) {
		return (string) $q['title'];
	}, $qs );
	$base   = 'faq-question-' . sanitize_title( $slug ) . '-x';
	foreach ( (array) ( $edit['add'] ?? array() ) as $i => $a ) {
		if ( in_array( (string) $a['title'], $titles, true ) ) {
			continue;
		}
		$qs[] = array(
			'id'      => $base . ( $i + 1 ),
			'title'   => (string) $a['title'],
			'content' => (string) $a['content'],
			'visible' => true,
		);
	}
	/* 3.0.171: internal links (and verse links) inside answers, once each: { q: part of the question, find, href }. */
	foreach ( (array) ( $edit['links'] ?? array() ) as $l ) {
		foreach ( $qs as $k => $q ) {
			if ( false === strpos( (string) $q['title'], (string) $l['q'] ) ) {
				continue;
			}
			$c = (string) $q['content'];
			if ( false !== strpos( $c, 'href="' . $l['href'] . '"' ) ) {
				continue;
			}
			$at = strpos( $c, (string) $l['find'] );
			if ( false !== $at && strrpos( substr( $c, 0, $at ), '<a ' ) <= (int) strrpos( substr( $c, 0, $at ), '</a>' ) ) {
				$qs[ $k ]['content'] = substr( $c, 0, $at ) . '<a href="' . esc_attr( $l['href'] ) . '">' . $l['find'] . '</a>' . substr( $c, $at + strlen( $l['find'] ) );
			}
		}
	}
	if ( $qs === $attrs['questions'] ) {
		return $content;
	}
	$attrs['questions'] = $qs;
	$html               = '';
	foreach ( $qs as $q ) {
		$html .= '<div id="' . esc_attr( $q['id'] ) . '" class="rank-math-faq-item"><h3 class="rank-math-question">' . esc_html( $q['title'] ) . '</h3><div class="rank-math-answer">' . $q['content'] . '</div></div>';
	}
	$block = '<!-- wp:rank-math/faq-block ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . " -->\n"
		. '<div class="wp-block-rank-math-faq-block">' . $html . "</div>\n<!-- /wp:rank-math/faq-block -->";
	return substr( $content, 0, $m[0][1] ) . $block . substr( $content, $m[0][1] + strlen( $m[0][0] ) );
}
