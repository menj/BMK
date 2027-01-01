<?php
/**
 * inc/pullquotes.php: every article carries a pull quote.
 *
 * An article with a Pullquote block or a [pullquote] of its own shows that
 * one. Any other shows a sentence of its own text, drawn as the page is
 * shown; the stored article is never changed. The sentence is the one
 * chosen for the article in inc/data/pull-quotes.json, as long as the
 * article still contains it, or else the best that can be read from the text.
 *
 * It repeats words already on the page, so it is hidden from screen
 * readers, from search snippets and from the printed article.
 *
 * @package Bismika_Allahuma
 * @since   3.0.384
 */

defined( 'ABSPATH' ) || exit;

/** Letters and figures only, so tags, marks and typographic quotes do not count when two texts are compared. */
function bismika_pullquote_key( $text ) {
	$text = html_entity_decode( wp_strip_all_tags( preg_replace( '~<sup\b.*?</sup>~is', '', (string) $text ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return (string) preg_replace( '/[^a-z0-9]+/', '', strtolower( remove_accents( $text ) ) );
}

/**
 * The article's top-level paragraphs before its notes, sources and FAQ.
 *
 * @return array<int, array{offset:int, between:bool, quote:bool, text:string}>
 */
function bismika_pullquote_paragraphs( $html ) {
	$end = strlen( $html );
	if ( preg_match( '~<h[2-4]\b[^>]*>\s*(?:<[^>]+>\s*)*(?:frequently asked|notes?\b|foot ?notes|endnotes|references|bibliography|sources\b|works cited|further reading|related|appendix)~i', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		$end = $m[0][1];
	}
	$out = array();
	foreach ( bismika_ads_paragraph_ends( $html ) as $p ) {
		if ( $p['offset'] > $end ) {
			break;
		}
		$start = strripos( substr( $html, 0, $p['offset'] ), '<p' );
		$inner = substr( $html, $start, $p['offset'] - $start );
		$inner = preg_replace( array( '~<sup\b.*?</sup>~is', '~<br\s*/?>~i' ), array( '', ' ' ), $inner );
		$text  = html_entity_decode( wp_strip_all_tags( $inner ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$out[] = $p + array( 'text' => trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', $text ) ) );
	}
	return $out;
}

/**
 * Sentences fit to stand alone, best first.
 *
 * @return array<int, array{text:string, score:float}>
 */
function bismika_pullquote_candidates( array $paragraphs, $keywords = '' ) {
	$out   = array();
	$count = max( 1, count( $paragraphs ) );
	$keys  = array_filter( array_map( 'trim', explode( ',', strtolower( (string) $keywords ) ) ) );
	foreach ( $paragraphs as $i => $p ) {
		if ( $p['quote'] ) {
			continue;
		}
		$sentences = preg_split( '/(?<![A-Z]\.)(?<!\b(?:no|pp|cf|St|Dr|Mr|vs|ed|ch)\.)(?<!\b(?:vol|Mrs|viz|Rev)\.)(?<!\bProf\.)(?<=[.!?])\s+(?=[A-Z])/u', $p['text'] ) ?: array();
		foreach ( $sentences as $s ) {
			$words = count( preg_split( '/\s+/u', $s ) );
			if ( $words < 9 || $words > 42 || ! preg_match( '/^\p{Lu}.*[.!?]$/u', $s ) || preg_match( '/[“”"\[\]\x{0600}-\x{06FF}]|\bhttps?:|\.\.\.|…/u', $s ) ) {
				continue;
			}
			$score  = 10 - abs( $words - 22 ) / 4;
			$score += 3 * ( $i / $count );
			$score -= 4 * preg_match( '/^(?:This|That|These|Those|It|He|She|They|His|Her|Its|Their|But|And|Yet|So|Thus|Hence|However|Moreover|Furthermore|Also|Here|There|Then|Such|In fact|For example|First|Second|Third|Finally|Another|Both|Neither|As)\b/', $s );
			$score -= 5 * preg_match( '/\b(?:claim|alleg|argu|accus|critic|missionar|polemic|according to|supposed|Shamoun|Wood|Aydemir|Kirk|Spencer|Botros|Katz|Smith|objection|charge)/i', $s );
			$score -= 3 * preg_match( '/\b(?:I|we|our|us|my|you|your|below|above|following|article|paper|section|chapter|page)\b/i', $s );
			$score -= 2 * preg_match( '/[():;?]|\d/', $s );
			foreach ( $keys as $k ) {
				if ( '' !== $k && false !== strpos( strtolower( $s ), $k ) ) {
					$score += 2;
					break;
				}
			}
			$score += 1.5 * preg_match( '/\b(?:Qur.an|Allah|God|Prophet|Islam|Muslims?|Bible|Jesus|gospels?)\b/u', $s );
			$out[]  = array( 'text' => $s, 'score' => $score );
		}
	}
	usort( $out, static function ( $a, $b ) { return $b['score'] <=> $a['score']; } );
	return $out;
}

/** The sentence chosen for an article in inc/data/pull-quotes.json, or nothing. */
function bismika_pullquote_chosen( $slug ) {
	static $chosen = null;
	if ( null === $chosen ) {
		$file   = BISMIKA_DIR . '/inc/data/pull-quotes.json';
		$data   = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$chosen = (array) ( $data['quotes'] ?? array() );
	}
	return (string) ( $chosen[ $slug ] ?? '' );
}

/** The sentence chosen for an article, or the best its text offers. */
function bismika_pullquote_text( WP_Post $post, array $paragraphs ) {
	$text = bismika_pullquote_chosen( $post->post_name );
	if ( '' !== $text ) {
		/* As stored, or as shown: a note's mark can stand in the middle of the stored sentence. */
		$key = bismika_pullquote_key( $text );
		foreach ( array_merge( array( $post->post_content ), array_column( $paragraphs, 'text' ) ) as $source ) {
			if ( false !== strpos( bismika_pullquote_key( $source ), $key ) ) {
				return $text;
			}
		}
	}
	$best = bismika_pullquote_candidates( $paragraphs, get_post_meta( $post->ID, 'rank_math_focus_keyword', true ) );
	return $best ? $best[0]['text'] : '';
}

/**
 * The key phrase of a pull quote in bold: its closing clause, or the words
 * after its last joining word when it has no comma. A phrase marked **so**
 * in inc/data/pull-quotes.json is used as marked.
 *
 * @param string $text Plain text.
 * @return string Escaped HTML.
 */
function bismika_pullquote_emphasis( $text ) {
	$html = esc_html( $text );
	if ( false !== strpos( $html, '**' ) ) {
		return (string) preg_replace( '/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html );
	}
	$patterns = array(
		'/^(.{12,}[,;:]\s+(?:(?:and|but|or|that|which|who|because|as)\s+)?)((?:\S+\s+){2,9}\S+)$/u',
		'/^(.{12,}\s(?:because|but|than|that|which|who|when|until|without|and|as|by|for|to|in|is|are|was)\s+)((?:\S+\s+){2,8}\S+)$/u',
	);
	foreach ( $patterns as $pattern ) {
		if ( preg_match( $pattern, $html, $m ) ) {
			return $m[1] . '<strong>' . $m[2] . '</strong>';
		}
	}
	return $html;
}

/**
 * Where the quote stands: between two plain paragraphs, near its sentence
 * but never against it.
 */
function bismika_pullquote_offset( array $paragraphs, $text ) {
	if ( ! $paragraphs ) {
		return null;
	}
	$key  = bismika_pullquote_key( $text );
	$from = intdiv( count( $paragraphs ), 2 );
	foreach ( $paragraphs as $i => $p ) {
		if ( false !== strpos( bismika_pullquote_key( $p['text'] ), $key ) ) {
			$from = $i;
			break;
		}
	}
	$best = null;
	foreach ( $paragraphs as $i => $p ) {
		/* After paragraph $i; beside the sentence when $i is $from or the one before it. */
		if ( 0 === $i || ! $p['between'] ) {
			continue;
		}
		$gap = $i < $from ? $from - $i : $i - $from + 1;
		$far = abs( $gap - 2 ) + ( 1 === $gap ? 50 : 0 );
		if ( null === $best || $far < $best[0] ) {
			$best = array( $far, $p['offset'] );
		}
	}
	return $best ? $best[1] : $paragraphs[ count( $paragraphs ) - 1 ]['offset'];
}

/* Before the advertisements (25), which then keep clear of it. */
add_filter( 'the_content', 'bismika_pullquote_insert', 24 );
function bismika_pullquote_insert( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || preg_match( '~class="[^"]*\b(?:wp-block|bismika)-pullquote\b~', $content ) ) {
		return $content;
	}
	$post = get_post();
	if ( ! $post || get_queried_object_id() !== $post->ID || post_password_required( $post ) ) {
		return $content;
	}
	$paragraphs = bismika_pullquote_paragraphs( $content );
	$text       = bismika_pullquote_text( $post, $paragraphs );
	$offset     = '' === $text ? null : bismika_pullquote_offset( $paragraphs, $text );
	if ( null === $offset ) {
		return $content;
	}
	$quote = '<figure class="bismika-pullquote bismika-pullquote--auto" aria-hidden="true" data-nosnippet><blockquote><p>' . bismika_honorifics_render( bismika_pullquote_emphasis( $text ) ) . '</p></blockquote></figure>';
	return substr_replace( $content, $quote, $offset, 0 );
}
