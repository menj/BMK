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
	$head = '~(<!-- wp:heading[^>]*-->\s*<h([23])[^>]*>\s*(?:Frequently[- ]asked questions|FAQs?(?::[^<]*)?|Questions and answers|Common questions)\s*</h\2>\s*<!-- /wp:heading -->\s*)~iu';
	if ( ! preg_match( $head, $content, $m, PREG_OFFSET_CAPTURE ) ) {
		return $content;
	}
	$start = $m[0][1] + strlen( $m[0][0] );
	/* 3.0.177: a paragraph may carry a class or other attributes (<p class="…">), as the live posts do. */
	$para  = '~\G<!-- wp:paragraph(?: \{[^>]*\})? -->\s*<p(?:\s[^>]*)?>\s*<strong>(.+?)</strong>\s*(.+?)</p>\s*<!-- /wp:paragraph -->\s*~su';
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

/**
 * 3.0.177: the article's own FAQ block from inc/data/articles/*.json.
 *
 * A post written before its seed gained a Rank Math FAQ block keeps its old
 * plain section, because the articles step never overwrites an existing
 * post. This returns the block the seed holds for the slug, or ''.
 *
 * @param string $slug Post slug.
 * @return string
 */
function bismika_faq_seed_block( $slug ) {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		foreach ( (array) glob( BISMIKA_DIR . '/inc/data/articles/*.json' ) as $file ) {
			$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			$recs = isset( $data['posts'] ) ? (array) $data['posts'] : ( isset( $data[0] ) ? (array) $data : array() );
			foreach ( $recs as $r ) {
				if ( is_array( $r ) && ! empty( $r['slug'] ) && preg_match( '~<!-- wp:rank-math/faq-block .*?<!-- /wp:rank-math/faq-block -->~s', (string) ( $r['content'] ?? '' ), $m ) ) {
					$map[ (string) $r['slug'] ] = $m[0];
				}
			}
		}
	}
	return (string) ( $map[ $slug ] ?? '' );
}

/**
 * 3.0.177: replaces a plain FAQ section with the seed's Rank Math block.
 *
 * The section is the run of paragraphs after the FAQ heading, up to the next
 * heading, the footnotes or the end of the text.
 *
 * @param string $content Post content.
 * @param string $slug    Post slug.
 * @return string
 */
function bismika_faq_from_seed( $content, $slug ) {
	$content = (string) $content;
	if ( false !== strpos( $content, 'wp:rank-math/faq-block' ) ) {
		return $content;
	}
	$block = bismika_faq_seed_block( $slug );
	$head  = '~<!-- wp:heading[^>]*-->\s*<h([23])[^>]*>\s*(?:Frequently[- ]asked questions|FAQs?(?::[^<]*)?|Questions and answers|Common questions)\s*</h\1>\s*<!-- /wp:heading -->\s*~iu';
	if ( '' === $block || ! preg_match( $head, $content, $m, PREG_OFFSET_CAPTURE ) ) {
		return $content;
	}
	$start = $m[0][1] + strlen( $m[0][0] );
	$ends  = array( strlen( $content ) );
	foreach ( array( '<!-- wp:heading', '<!-- wp:footnotes', '<!-- wp:separator', '<!-- wp:group' ) as $mark ) {
		$at = strpos( $content, $mark, $start );
		if ( false !== $at ) {
			$ends[] = $at;
		}
	}
	$end = min( $ends );
	if ( ! preg_match( '~<strong>[^<]*\?\s*</strong>~u', substr( $content, $start, $end - $start ) ) ) {
		return $content;
	}
	return substr( $content, 0, $start ) . $block . "\n\n" . substr( $content, $end );
}

/**
 * 3.0.254: the FAQ comes after the Conclusion (owner's decision,
 * 2026-12-05). The FAQ block, with the heading set just before it, is
 * moved to the end of the article, before the footnotes block. An
 * article whose FAQ already ends it is returned unchanged.
 */
function bismika_faq_last( $content ) {
	$open = strpos( $content, '<!-- wp:rank-math/faq-block' );
	if ( false === $open ) {
		return $content;
	}
	$close = strpos( $content, '<!-- /wp:rank-math/faq-block -->', $open );
	if ( false === $close ) {
		return $content;
	}
	$end   = $close + strlen( '<!-- /wp:rank-math/faq-block -->' );
	$start = $open;
	$head  = substr( $content, 0, $open );
	if ( preg_match( '~<!-- wp:heading\b[^>]*-->\s*<h[2-4]\b[^>]*>(?:(?!</h).)*(?:Frequently|FAQ|Questions)(?:(?!</h).)*</h[2-4]>\s*<!-- /wp:heading -->\s*$~is', $head, $m, PREG_OFFSET_CAPTURE ) ) {
		$start = $m[0][1];
	}
	$tail = substr( $content, $end );
	$rest = trim( wp_strip_all_tags( preg_replace( '~<!--.*?-->~s', '', $tail ) ) );
	if ( '' === $rest ) {
		return $content;
	}
	$section = trim( substr( $content, $start, $end - $start ) );
	$body    = rtrim( substr( $content, 0, $start ) ) . "\n\n" . ltrim( $tail );
	$notes   = strpos( $body, '<!-- wp:footnotes' );
	if ( false !== $notes ) {
		return rtrim( substr( $body, 0, $notes ) ) . "\n\n" . $section . "\n\n" . substr( $body, $notes );
	}
	return rtrim( $body ) . "\n\n" . $section;
}
