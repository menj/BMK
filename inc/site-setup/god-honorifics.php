<?php
/**
 * The four honorifics for God, in turn (3.0.200; owner's ruling, 2026-11-27).
 *
 * After "Allah" in an article's own prose the four ligatures follow in turn:
 * ﷾ subḥānahu wa-taʿālā, ﷿ ʿazza wa-jall, ﷻ jalla jalāluhu, ﵎ tabāraka
 * wa-taʿālā. Once a sentence. Never inside a quotation (“…”, a blockquote, a
 * cite), in Arabic, in a heading, in a name (ʿAbd Allah), in "Allah's",
 * "Allahu" or insha'Allah, and never in "Messenger of Allah ﷺ" or "Prophet of
 * Allah ﷺ", where only ﷺ follows. A sentence that already has one is left.
 * The FAQ block's stored questions get the same marks as its HTML.
 *
 * @package Bismika_Allahuma
 * @since   3.0.200
 */

defined( 'ABSPATH' ) || exit;

/** The four, in the order they are used. */
function bismika_god_ligatures() {
	return array( "\u{FDFE}", "\u{FDFF}", "\u{FDFB}", "\u{FD4E}" );
}

/**
 * Marks one run of text. $st carries the quote depth, whether the sentence has
 * its mark, whether the text is in a skipped element, and the turn.
 */
function bismika_god_honorifics_text( $text, &$st ) {
	$lig   = bismika_god_ligatures();
	$any   = implode( '', $lig );
	$parts = preg_split( '/(“|”|&#8220;|&#8221;|&ldquo;|&rdquo;|"|&quot;|[.!?](?=\s|$)|\bAllah\b)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $parts ) {
		return $text;
	}
	$out = '';
	$n   = count( $parts );
	for ( $i = 0; $i < $n; $i++ ) {
		$tok = $parts[ $i ];
		$out .= $tok;
		if ( '"' === $tok || '&quot;' === $tok ) {
			$st['sq'] = empty( $st['sq'] );
			continue;
		}
		if ( '“' === $tok || '&#8220;' === $tok || '&ldquo;' === $tok ) {
			$st['q']++;
			continue;
		}
		if ( '”' === $tok || '&#8221;' === $tok || '&rdquo;' === $tok ) {
			$st['q'] = max( 0, $st['q'] - 1 );
			continue;
		}
		if ( '.' === $tok || '!' === $tok || '?' === $tok ) {
			$st['done'] = false;
			continue;
		}
		if ( 'Allah' !== $tok ) {
			continue;
		}
		$before = ( isset( $st['prev'] ) ? $st['prev'] : '' ) . substr( $out, 0, -5 );
		$after  = isset( $parts[ $i + 1 ] ) ? $parts[ $i + 1 ] : '';
		if ( preg_match( '/^\s*[' . $any . ']/u', $after ) ) {
			$st['done'] = true;
			continue;
		}
		if ( $st['q'] || ! empty( $st['sq'] ) || $st['skip'] || $st['done'] ) {
			continue;
		}
		if ( preg_match( "/^\\s*\u{FDFA}/u", $after ) || preg_match( '/^(\'s|’s|&#8217;s|&#039;s|&rsquo;s|u\b|ul|uh)/u', $after ) ) {
			continue;
		}
		if ( preg_match( '/((Messenger|Prophet|Apostle)s?|[Bb]lessings?|[Pp]eace|[Pp]rayers?) (and blessings )?of\s*$/ui', $before ) ) {
			continue;
		}
		/* A name or a title: Shah Wali Allah, Sirat Rasul Allah, Sayf Allah, Hizb Allah. */
		if ( preg_match( "/\\b(Wali|Waliy|Rasul|Rasool|Sayf|Saif|Habib|Hizb|Nasr|Fath|Fadl|Khalil|Kalim|Ruh|Abdul|Ubayd|Ubaid|Ata|Hibat|Amat|Dhikr|Sirat|Bayt|Bait|Kalam|Kitab|Dar|Sunnat|Fi Sabil|Sabil|Jar|Asad|Nur|Hujjat|Shaykh|ni['ʿ’]?mat|nimat|illa|word|name|term|called|named|instead of|Moon-?[Gg]od|[Mm]oon [Gg]od|Arabic|Syriac|Hebrew|Seeking)\\s?$/ui", $before ) ) {
			continue;
		}
		if ( preg_match( "/(ʿ|'|‘)?Abd\\s?$|[Ii]n ?sha['’]?\\s?$|[Mm]a ?sha['’]?\\s?$/u", $before ) ) {
			continue;
		}
		$out       .= ' ' . $lig[ $st['turn'] % 4 ];
		$st['turn']++;
		$st['done'] = true;
	}
	$st['prev'] = mb_substr( ( isset( $st['prev'] ) ? $st['prev'] : '' ) . $out, -60 );
	return $out;
}

/** Marks an HTML fragment, outside tags and comments. */
function bismika_god_honorifics_html( $html, &$st ) {
	$parts = preg_split( '/(<!--.*?-->|<[^>]+>)/s', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $parts ) {
		return $html;
	}
	$skip = array( 'blockquote', 'cite', 'script', 'style', 'sup', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'code', 'pre' );
	$out  = '';
	foreach ( $parts as $part ) {
		if ( '' === $part ) {
			continue;
		}
		if ( 0 === strpos( $part, '<!--' ) ) {
			$out .= $part;
			continue;
		}
		if ( '<' === $part[0] ) {
			$closing = 0 === strpos( $part, '</' );
			$tag     = preg_match( '#^</?\s*([a-zA-Z0-9]+)#', $part, $m ) ? strtolower( $m[1] ) : '';
			$arabic  = false !== strpos( $part, 'lang="ar"' ) || false !== strpos( $part, 'dir="rtl"' );
			if ( in_array( $tag, $skip, true ) || $arabic ) {
				if ( $closing ) {
					$st['skip'] = max( 0, $st['skip'] - 1 );
				} elseif ( '/>' !== substr( $part, -2 ) ) {
					$st['skip']++;
				}
			} elseif ( $closing && 'p' === $tag && $st['arabic_p'] ) {
				$st['skip']     = max( 0, $st['skip'] - 1 );
				$st['arabic_p'] = false;
			}
			if ( $arabic && 'p' === $tag && ! $closing ) {
				$st['skip']--; /* counted above; closed by its </p> */
				$st['skip']++;
				$st['arabic_p'] = true;
			}
			if ( in_array( $tag, array( 'p', 'li', 'div', 'td' ), true ) ) {
				$st['q']    = 0;
				$st['sq']   = false;
				$st['prev'] = '';
				$st['done'] = false;
			}
			$out .= $part;
			continue;
		}
		$out .= bismika_god_honorifics_text( $part, $st );
	}
	return $out;
}

/** Marks a post's content; the FAQ block's attributes follow its HTML. */
function bismika_god_honorifics_content( $content ) {
	$st  = array( 'q' => 0, 'done' => false, 'skip' => 0, 'turn' => 0, 'arabic_p' => false );
	$re  = '#(<!-- wp:rank-math/faq-block )(\{.*?\})( -->\n?)(.*?)(\n?<!-- /wp:rank-math/faq-block -->)#s';
	if ( ! preg_match( $re, $content, $m, PREG_OFFSET_CAPTURE ) ) {
		return bismika_god_honorifics_html( $content, $st );
	}
	$start = $m[0][1];
	$end   = $start + strlen( $m[0][0] );
	$head  = bismika_god_honorifics_html( substr( $content, 0, $start ), $st );
	$turn  = $st['turn'];
	$attrs = json_decode( $m[2][0], true );
	$block = $m[0][0];
	if ( is_array( $attrs ) && ! empty( $attrs['questions'] ) && function_exists( 'serialize_block_attributes' ) ) {
		$a = array_merge( $st, array( 'turn' => $turn, 'q' => 0, 'done' => false, 'skip' => 0 ) );
		foreach ( $attrs['questions'] as &$q ) {
			/* The question is a heading, left as it is; the answer is marked. */
			if ( isset( $q['content'] ) && is_string( $q['content'] ) ) {
				$a['q']       = 0;
				$a['done']    = false;
				$q['content'] = bismika_reference_links( bismika_god_honorifics_html( $q['content'], $a ) );
			}
		}
		unset( $q );
		$h    = array_merge( $st, array( 'turn' => $turn, 'q' => 0, 'done' => false, 'skip' => 0 ) );
		$html = bismika_god_honorifics_html( $m[4][0], $h );
		$block = $m[1][0] . serialize_block_attributes( $attrs ) . $m[3][0] . $html . $m[5][0];
		$st['turn'] = $h['turn'];
	}
	$st['q']    = 0;
	$st['done'] = false;
	$st['skip'] = 0;
	$tail       = bismika_god_honorifics_html( substr( $content, $end ), $st );
	return $head . $block . $tail;
}

/**
 * 3.0.200: hadith and classical references linked whole, the way a Bible
 * reference is ("<a>al-Bukhari, no. 2542</a>"), never the number alone
 * ("al-Bukhari, no. <a>2542</a>"). Only shamela.ws and other source links
 * whose text is a bare number are widened.
 */
function bismika_reference_links( $html ) {
	$coll = "(?:[Aa]l-Bukhari|Muslim|Abu Dawud|[Aa]l-Tirmidhi|[Aa]l-Nasa['’]i|Ibn Majah|Ahmad|Malik|[Aa]l-Hakim|[Aa]l-Tabarani|[Aa]l-Bayhaqi|[Aa]l-Darimi|Ibn Hibban)";
	$link = '<a ([^>]*href="https?://(?:www\.)?(?:shamela\.ws|sunnah\.com|dorar\.net)[^"]*"[^>]*)>';
	// Al-Bukhari, <em>al-Jamiʿ al-Sahih</em>, <a>no. 30</a>
	$html = preg_replace( '#(' . $coll . '(?:, <em>[^<]{1,80}</em>)?(?:, [A-Z][^,<]{2,40})?), ' . $link . '((?:no\.|p\.|vol\.) ?[0-9:–\-]+)</a>#u', '<a $2>$1, $3</a>', $html );
	// al-Bukhari, no. <a>2685</a>
	$html = preg_replace( '#(' . $coll . '(?:, <em>[^<]{1,80}</em>)?), no\. ' . $link . '([0-9]+)</a>#u', '<a $2>$1, no. $3</a>', $html );
	return $html;
}
