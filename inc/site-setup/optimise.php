<?php
/**
 * inc/site-setup/optimise.php: the article changes behind the Site Setup
 * step "optimise" (3.0.1), kept free of WordPress calls so the same code
 * can be checked outside a site.
 *
 * Two changes to an article's text, and nothing else in it moves:
 *
 *   Paragraphs over 120 words are divided at a sentence end, where no
 *   quotation, bracket, footnote or inline tag is open. No word changes.
 *
 *   A "Further reading" heading and list goes at the end: three or four
 *   articles on the site, and where the article cites no outside source
 *   online, the verse or page it rests on. The heading carries the
 *   class no-toc, so the table of contents leaves it out.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_OPT_MAX_WORDS = 120;
const BISMIKA_OPT_AIM_WORDS = 95;

/** Words as Rank Math counts them: the text between spaces, tags removed. */
function bismika_opt_words( $html ) {
	$text = preg_replace( '/<[^>]*>/', ' ', (string) $html );
	$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = trim( preg_replace( '/[\s\x{00A0}]+/u', ' ', $text ) );
	return '' === $text ? 0 : count( explode( ' ', $text ) );
}

/**
 * Byte offsets in $html where a new paragraph may start: after a full
 * stop, question or exclamation mark (and any closing quotation mark,
 * bracket or note marker), before a capital, digit or opening quotation
 * mark, with nothing open. Never inside an ellipsis, and never before a
 * bracket, which belongs to the sentence before it.
 *
 * @param string   $html  A paragraph's inner HTML.
 * @param string[] $outer Tags allowed to stay open (a quotation around the text).
 * @return int[]
 */
function bismika_opt_boundaries( $html, array $outer = array() ) {
	static $abbr = null;
	if ( null === $abbr ) {
		$abbr = array_flip( explode( ' ', 'cf vol vols no nos p pp ed eds edn trans tr st dr mr mrs ms prof rev fr eg ie viz etc ibid op cit al ca c v vs ch chap chaps sec n nn ff f b bt jr sr gen ex exod lev num deut josh judg sam kgs chron neh esth ps pss prov eccl isa jer lam ezek dan hos obad mic nah hab zeph hag zech mal matt mt mk lk jn rom cor gal eph phil col thess tim tit philem heb jas pet jud rev ad bc ah bce ce sura suras q art arts fig figs repr impr pt pts bk bks esp approx dept univ inc co ltd no' ) );
	}
	$out   = array();
	$stack = array();
	$quote = 0;  // straight double quotes seen
	$curly = 0;  // “ opened minus ” closed
	$paren = 0;
	$brace = 0;
	$len   = strlen( $html );
	// A bracket left open by a slip in the text would block every cut after it.
	$plain = preg_replace( '/<[^>]*>/', '', $html );
	$parens = substr_count( $plain, '(' ) + substr_count( $plain, '[' ) === substr_count( $plain, ')' ) + substr_count( $plain, ']' );
	$curls  = substr_count( $plain, "\u{201C}" ) === substr_count( $plain, "\u{201D}" );
	for ( $i = 0; $i < $len; $i++ ) {
		$ch = $html[ $i ];
		if ( '<' === $ch ) {
			$end = strpos( $html, '>', $i );
			if ( false === $end ) {
				break;
			}
			$tag = substr( $html, $i, $end - $i + 1 );
			if ( preg_match( '#^</\s*([a-z0-9]+)#i', $tag, $m ) ) {
				$name = strtolower( $m[1] );
				$at   = array_search( $name, array_reverse( $stack, true ), true );
				if ( false !== $at ) {
					array_splice( $stack, $at );
				}
			} elseif ( preg_match( '#^<\s*([a-z0-9]+)#i', $tag, $m ) && '/' !== substr( $tag, -2, 1 ) && ! in_array( strtolower( $m[1] ), array( 'br', 'img', 'hr', 'wbr', 'input' ), true ) ) {
				$stack[] = strtolower( $m[1] );
			}
			$i = $end;
			continue;
		}
		if ( '{' === $ch && '{' === ( $html[ $i + 1 ] ?? '' ) ) {
			$brace++;
			$i++;
			continue;
		}
		if ( '}' === $ch && '}' === ( $html[ $i + 1 ] ?? '' ) ) {
			$brace = max( 0, $brace - 1 );
			$i++;
			continue;
		}
		if ( '"' === $ch ) {
			$quote++;
		} elseif ( '(' === $ch || '[' === $ch ) {
			$paren++;
		} elseif ( ')' === $ch || ']' === $ch ) {
			$paren = max( 0, $paren - 1 );
		} elseif ( "\xE2" === $ch && "\x80" === ( $html[ $i + 1 ] ?? '' ) ) {
			$cb = $html[ $i + 2 ] ?? '';
			if ( "\x9C" === $cb ) {
				$curly++;
			} elseif ( "\x9D" === $cb ) {
				$curly = max( 0, $curly - 1 );
			}
		}
		if ( '.' !== $ch && '?' !== $ch && '!' !== $ch ) {
			continue;
		}
		// Past any closing marks right after the stop; they count only for this test.
		$q = $quote;
		$c = $curly;
		$b = $paren;
		$j = $i + 1;
		while ( $j < $len ) {
			if ( '"' === $html[ $j ] ) {
				$q++;
				$j++;
			} elseif ( ')' === $html[ $j ] || ']' === $html[ $j ] ) {
				$b = max( 0, $b - 1 );
				$j++;
			} elseif ( "'" === $html[ $j ] || "\xE2\x80\x99" === substr( $html, $j, 3 ) ) {
				$j += "'" === $html[ $j ] ? 1 : 3;
			} elseif ( "\xE2\x80\x9D" === substr( $html, $j, 3 ) ) {
				$c = max( 0, $c - 1 );
				$j += 3;
			} elseif ( preg_match( '#\G(?:\{\{.*?\}\}|<footnote\b.*?</footnote>|<sup\b.*?</sup>|\[\d{1,3}\])#s', $html, $ref, 0, $j ) ) {
				// A note marker belongs to the sentence it follows.
				$j += strlen( $ref[0] );
			} else {
				break;
			}
		}
		if ( ! preg_match( '/\G(?:\s|&nbsp;|\xC2\xA0)+/', $html, $sp, 0, $j ) ) {
			continue;
		}
		$next = $j + strlen( $sp[0] );
		if ( $next >= $len || ! preg_match( '/\G(?:[A-Z0-9"\']|\xE2\x80[\x9C\x98]|<(?:a|em|strong|i|b|span|sup)\b)/', $html, $nx, 0, $next ) ) {
			continue;
		}
		// Not inside an ellipsis, where text was left out of a sentence.
		if ( '.' === $ch && ( '.' === ( $html[ $i - 1 ] ?? '' ) || ' ' === ( $html[ $i - 1 ] ?? '' ) && '.' === ( $html[ $i - 2 ] ?? '' ) ) ) {
			continue;
		}
		// Not after an abbreviation, an initial or a verse number like "5.".
		$before = substr( $html, max( 0, $i - 24 ), $i - max( 0, $i - 24 ) );
		if ( '.' === $ch && preg_match( '/(?:^|[\s(>"\'])([A-Za-z]{1,6}|[A-Za-z](?:\.[A-Za-z])+|\d{1,3})$/', $before, $w ) ) {
			$word = strtolower( str_replace( '.', '', $w[1] ) );
			if ( isset( $abbr[ $word ] ) || 1 === strlen( $w[1] ) && ctype_upper( $w[1] ) || false !== strpos( $w[1], '.' ) || ctype_digit( $w[1] ) ) {
				continue;
			}
		}
		$open = array_diff( $stack, $outer );
		if ( $open || $brace || ( $parens && $b ) || ( $curls && $c ) || $q % 2 ) {
			continue;
		}
		$out[] = $next;
	}
	return $out;
}

/**
 * Cut points that leave every part at or under the limit, as even as the
 * sentences allow. Empty when the paragraph cannot be divided that way.
 *
 * @return int[] Offsets where each new part begins.
 */
function bismika_opt_cuts( $html, array $outer = array() ) {
	$total = bismika_opt_words( $html );
	if ( $total <= BISMIKA_OPT_MAX_WORDS ) {
		return array();
	}
	$cands = array();
	foreach ( bismika_opt_boundaries( $html, $outer ) as $off ) {
		$cands[ $off ] = bismika_opt_words( substr( $html, 0, $off ) );
	}
	$cuts = array();
	$from = 0;      // Words before the current part.
	$at   = 0;
	while ( $total - $from > BISMIKA_OPT_MAX_WORDS ) {
		$left  = $total - $from;
		$parts = (int) ceil( $left / BISMIKA_OPT_AIM_WORDS );
		$aim   = $from + $left / max( 2, $parts );
		$best  = null;
		foreach ( $cands as $off => $w ) {
			if ( $off <= $at || $w - $from < 20 || $w - $from > BISMIKA_OPT_MAX_WORDS || $total - $w < 20 ) {
				continue;
			}
			if ( null === $best || abs( $w - $aim ) < abs( $cands[ $best ] - $aim ) ) {
				$best = $off;
			}
		}
		if ( null === $best ) {
			break;
		}
		$cuts[] = $best;
		$at     = $best;
		$from   = $cands[ $best ];
	}
	return $cuts;
}

/** Split $inner at $cuts, trimming the space left at each join. */
function bismika_opt_pieces( $inner, array $cuts ) {
	$pieces = array();
	$from   = 0;
	foreach ( $cuts as $c ) {
		$pieces[] = rtrim( substr( $inner, $from, $c - $from ) );
		$from     = $c;
	}
	$pieces[] = substr( $inner, $from );
	return $pieces;
}

/**
 * Divide long paragraphs. Handles <p> elements (block paragraphs become
 * two blocks) and the classic editor's paragraphs, which are runs of text
 * between blank lines.
 *
 * @param string $content Post content.
 * @param int    $count   Set to the number of paragraphs divided.
 * @return string
 */
function bismika_opt_split_paragraphs( $content, &$count = 0 ) {
	$count = 0;

	// An abstract is one paragraph: abstract boxes are set aside and put back as they were.
	$kept    = array();
	$content = preg_replace_callback(
		'#<!-- wp:(bismika/abstract|abstract-box/abstract)\b.*?<!-- /wp:\1 -->|\[abstract\b.*?\[/abstract\]#s',
		static function ( $m ) use ( &$kept ) {
			$kept[] = $m[0];
			return '<!--bismika-opt-abstract-' . ( count( $kept ) - 1 ) . '-->';
		},
		$content
	);
	if ( $kept ) {
		$content = bismika_opt_split_paragraphs( $content, $count );
		foreach ( $kept as $i => $chunk ) {
			$content = str_replace( '<!--bismika-opt-abstract-' . $i . '-->', $chunk, $content );
		}
		return $content;
	}

	// <p> elements.
	$content = preg_replace_callback(
		'#(<!-- wp:paragraph(?: [^>]*)? -->\s*)?<p(\s[^>]*)?>(.*?)</p>#s',
		static function ( $m ) use ( &$count ) {
			$cuts = bismika_opt_cuts( $m[3] );
			if ( ! $cuts ) {
				return $m[0];
			}
			$count++;
			$open   = '<p' . ( $m[2] ?? '' ) . '>';
			$pieces = bismika_opt_pieces( $m[3], $cuts );
			$glue   = '' !== $m[1] ? "</p>\n<!-- /wp:paragraph -->\n\n" . trim( $m[1] ) . "\n" . $open : "</p>\n\n" . $open;
			return $m[1] . $open . implode( $glue, $pieces ) . '</p>';
		},
		$content
	);

	// Classic paragraphs: blocks of text between blank lines, outside any block markup.
	if ( false !== strpos( $content, '<!-- wp:' ) ) {
		return $content;
	}
	$parts = preg_split( '/(\r?\n[ \t]*\r?\n)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	$depth = 0; // Inside an element that spans blank lines (a list, table or pre).
	foreach ( $parts as $k => $chunk ) {
		if ( 1 === $k % 2 ) {
			continue;
		}
		$was    = $depth;
		$depth += preg_match_all( '#<(ul|ol|table|pre|div|figure|dl)\b#i', $chunk ) - preg_match_all( '#</(ul|ol|table|pre|div|figure|dl)>#i', $chunk );
		if ( $was > 0 || $depth > 0 || false !== strpos( $chunk, '<p' ) ) {
			continue;
		}
		// wpautop sets headings, lists, tables and quotations apart from the text around them.
		$segs = preg_split( '#(<blockquote\b[^>]*>|</blockquote>|<(?:ul|ol|table|pre|figure|dl)\b.*?</(?:ul|ol|table|pre|figure|dl)>|<h[1-6]\b.*?</h[1-6]>)#is', $chunk, -1, PREG_SPLIT_DELIM_CAPTURE );
		$hit  = false;
		foreach ( $segs as $j => $seg ) {
			if ( 1 === $j % 2 || preg_match( '#^\s*(?:<(?:li|div|hr|!--|iframe|script|style)\b|\[/?[a-z][a-z0-9_-]+(?:[\s/][^\]]*)?\](?![a-z]))#i', $seg ) ) {
				continue;
			}
			$cuts = bismika_opt_cuts( $seg );
			if ( $cuts ) {
				$segs[ $j ] = implode( "\n\n", bismika_opt_pieces( $seg, $cuts ) );
				$hit        = true;
				$count++;
			}
		}
		if ( $hit ) {
			$parts[ $k ] = implode( '', $segs );
		}
	}
	return implode( '', $parts );
}

/**
 * The "Further reading" heading and list.
 *
 * @param string  $heading  Heading text.
 * @param array[] $links    Each array( url, title ): articles on the site.
 * @param array   $external array( url, label ) or empty.
 * @param bool    $blocks   Write block markup (the article is in blocks).
 * @return string
 */
function bismika_opt_further_html( $heading, array $links, array $external, $blocks ) {
	$items = array();
	foreach ( $links as $l ) {
		$items[] = '<a href="' . esc_url( $l[0] ) . '">' . esc_html( $l[1] ) . '</a>';
	}
	if ( ! empty( $external[0] ) ) {
		$items[] = '<a href="' . esc_url( $external[0] ) . '">' . esc_html( $external[1] ) . '</a>';
	}
	if ( ! $items ) {
		return '';
	}
	if ( $blocks ) {
		$html  = "\n\n<!-- wp:heading {\"className\":\"bismika-further no-toc\"} -->\n<h2 class=\"wp-block-heading bismika-further no-toc\">" . esc_html( $heading ) . "</h2>\n<!-- /wp:heading -->\n\n<!-- wp:list {\"className\":\"bismika-further-list\"} -->\n<ul class=\"wp-block-list bismika-further-list\">";
		foreach ( $items as $item ) {
			$html .= "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->";
		}
		return $html . "</ul>\n<!-- /wp:list -->";
	}
	return "\n\n<h2 class=\"bismika-further no-toc\">" . esc_html( $heading ) . "</h2>\n<ul class=\"bismika-further-list\">\n<li>" . implode( "</li>\n<li>", $items ) . "</li>\n</ul>";
}

/** Whether the article already has the theme's Further reading section. */
function bismika_opt_has_further( $content ) {
	return false !== strpos( (string) $content, 'bismika-further' );
}
