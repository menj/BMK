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
 * 3.0.296: the ligature that fits the sentence (owner's ruling, 2026-12-09).
 * ﷾ answers a denial of any lack or likeness (a son, a partner, hunger,
 * regret); ﷿ fits might, judgement and decree; ﷻ fits majesty, oneness and
 * transcendence; ﵎ fits creation, blessing, mercy, revelation and provision.
 * Returns '' when the sentence names none of these.
 */
function bismika_god_ligature_for( $sentence ) {
	$lig   = bismika_god_ligatures();
	$cues  = array(
		0 => '/\b(son|sons|begot|begotten|offspring|partners?|trinity|incarnat\w*|associat\w*|likeness|equals?|hunger\w*|eat|eats|ate|tired|weary|weariness|repent\w*|regret\w*|ignoran\w*|dies|died|death|sleeps?|needs?)\b/i',
		1 => '/\b(might|mighty|power|powerful|punish\w*|wrath|judg\w+|decree\w*|ordain\w*|vengeance|justice|dominion|sovereign\w*|overcame|overcome|command\w*)\b/i',
		2 => '/\b(one|oneness|unique|unlike|greatness|majesty|majestic|transcend\w*|exalted|throne|self-sufficient|eternal|absolute|glory|singular|worship\w*)\b/i',
		3 => '/\b(creat\w+|bless\w*|mercy|merciful|forgiv\w+|provid\w+|sent down|reveal\w*|guid\w+|favou?r\w*|bount\w+|sustain\w*|signs?)\b/i',
	);
	$best  = -1;
	$score = 0;
	foreach ( $cues as $k => $re ) {
		$n = (int) preg_match_all( $re, $sentence );
		if ( $n > $score ) {
			$score = $n;
			$best  = $k;
		}
	}
	return $best >= 0 ? $lig[ $best ] : '';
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
		/* The sentence round this "Allah", to choose the ligature by its sense. */
		$s = $i;
		while ( $s > 0 && ! preg_match( '/^[.!?]$/', $parts[ $s - 1 ] ) ) {
			$s--;
		}
		$e = $i;
		while ( $e < $n - 1 && ! preg_match( '/^[.!?]$/', $parts[ $e + 1 ] ) ) {
			$e++;
		}
		$fit = bismika_god_ligature_for( wp_strip_all_tags( implode( '', array_slice( $parts, $s, $e - $s + 1 ) ) ) );
		if ( ! empty( $st['faq'] ) ) {
			/* FAQ: sparing. One mark to an answer, and only where the sense calls for it. */
			if ( '' === $fit || ! empty( $st['used'] ) ) {
				continue;
			}
			$st['used'] = true;
		} elseif ( '' === $fit ) {
			$fit = $lig[ $st['turn'] % 4 ];
			$st['turn']++;
		}
		$out       .= ' ' . $fit;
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
				$st['used'] = false;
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
		$a = array_merge( $st, array( 'turn' => $turn, 'q' => 0, 'done' => false, 'skip' => 0, 'faq' => true, 'used' => false ) );
		foreach ( $attrs['questions'] as &$q ) {
			/* The question is a heading, left as it is; the answer is marked. */
			if ( isset( $q['content'] ) && is_string( $q['content'] ) ) {
				$a['q']       = 0;
				$a['done']    = false;
				$a['used']    = false;
				$q['content'] = bismika_reference_links_whole( bismika_god_honorifics_html( $q['content'], $a ) );
			}
		}
		unset( $q );
		$h    = array_merge( $st, array( 'turn' => $turn, 'q' => 0, 'done' => false, 'skip' => 0, 'faq' => true, 'used' => false ) );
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
 * 3.0.200: every external reference linked whole, the way a Bible reference
 * is (owner's rule, 2026-12-04): "<a>al-Bukhari, no. 2542</a>", never
 * "al-Bukhari, no. <a>2542</a>"; "<a>Revelation 3:9</a>", never "<a>3:9</a>"
 * alone; a video by its title, linked, with the time after it as text.
 */
function bismika_reference_links_whole( $html ) {
	$ap   = "(?:['’]|&#8217;|&#039;|&rsquo;)";
	$coll = "(?:(?:Sahih|Sunan|Musnad|Jamiʿ|Jami['’]?) )?(?:[Aa]l-Bukh[aā]r[iī]|Muslim|Ab[uū] D[aā]w[uū]d|[Aa]l-Tirmidh[iī]|[Aa]t-Tirmidhi|[Aa]l-Nas[aā]" . $ap . "?[iī]|[Aa]n-Nasa" . $ap . "?i|Ibn M[aā]jah|Ahmad|M[aā]lik|[Aa]l-H[aā]kim|[Aa]l-Tabar[aā]n[iī]|[Aa]l-Bayhaq[iī]|[Aa]l-D[aā]rim[iī]|Ibn Hibb[aā]n|[Aa]l-Tabar[iī]|Ibn Kath[iī]r|Ibn Hish[aā]m|Ibn Sa['’]?d)";
	$a    = '<a ([^>]*href="https?://[^"]+"[^>]*)>';
	$num  = '((?:nos?\.|pp?\.|vol\.) ?[0-9][0-9:–\-, ]*|[0-9][0-9:–\-, ]*)';
	// Collection[, <em>Title</em>][, Book of x], <a>no. 30</a>  /  Collection, no. <a>30</a>
	$html = preg_replace( '~(' . $coll . '(?:, <em>[^<]{1,80}</em>)?(?:, [A-Z][^,<]{2,40})?), ' . $a . $num . '</a>~u', '<a $2>$1, $3</a>', $html );
	$html = preg_replace( '~(' . $coll . '(?:, <em>[^<]{1,80}</em>)?), (nos?\.|pp?\.|vol\.) ' . $a . '([0-9][0-9:–\-, ]*)</a>~u', '<a $3>$1, $2 $4</a>', $html );
	// Book (<a>44:6</a>  ->  (<a>Book 44:6</a>
	$book = '((?:[1-3] )?[A-Z][a-z]+(?: of [A-Z][a-z]+)?)';
	$html = preg_replace( '~\b' . $book . ' \(<a ([^>]*href="https?://thebible\.exposed/[^"]+"[^>]*)>([0-9]+:[0-9][0-9:–\-, ]*)</a>~u', '(<a $2>$1 $3</a>', $html );
	// <a>Revelation 2:9</a>; <a>3:9</a>  ->  ...; <a>Revelation 3:9</a>
	do {
		$before = $html;
		$html   = preg_replace( '~(<a [^>]*href="https?://thebible\.exposed/[^"]+"[^>]*>' . $book . ' [0-9]+:[^<]*</a>)((?:;|,) ?)<a ([^>]*href="https?://thebible\.exposed/[^"]+"[^>]*)>([0-9]+:[0-9][^<]*)</a>~u', '$1$3<a $4>$2 $5</a>', $html );
	} while ( $html !== $before );
	// “Title”, at <a>12:34</a>[–<a>12:50</a>]  ->  “<a>Title</a>”, at 12:34–12:50
	$html = preg_replace_callback(
		'~“([^“”<]{4,200})”((?:, [^<“”]{1,80})?, at )<a ([^>]*href="(https?://(?:www\.)?(?:youtube\.com|youtu\.be)/[^"]+)"[^>]*)>([0-9:]+)</a>((?:–|-|, )<a [^>]*>[0-9:]+</a>)*~u',
		function ( $m ) {
			$times = $m[5] . ( isset( $m[6] ) ? preg_replace( '~<a [^>]*>([0-9:]+)</a>~', '$1', substr( $m[0], strpos( $m[0], $m[5] . '</a>' ) + strlen( $m[5] . '</a>' ) ) ) : '' );
			return '“<a ' . $m[3] . '>' . $m[1] . '</a>”' . $m[2] . $times;
		},
		$html
	);
	// <em>Sahih Sunan al-Nasa'i</em>, no. <a>3020</a>
	$html = preg_replace( '~(<em>[^<]{3,80}</em>), (nos?\.) ' . $a . '([0-9][0-9:–\-, ]*)</a>~u', '<a $3>$1, $2 $4</a>', $html );
	// <a>al-Bukhari, nos. 4788</a> and <a>5228</a>  /  <a>Abu Dawud, no. 2178</a>, from X, and no. <a>2177</a>
	do {
		$before = $html;
		$html   = preg_replace( '~(<a [^>]*>(' . $coll . '(?:, <em>[^<]{1,80}</em>)?), nos?\. [0-9]+</a>([^<]{0,60}?)(?:and|,) (?:no\. )?)' . $a . '([0-9]+)</a>~u', '$1<a $4>$2, no. $5</a>', $html );
		$html   = preg_replace( '~(<a [^>]*>' . $coll . '(?:, <em>[^<]{1,80}</em>)?, )nos\. ~u', '$1no. ', $html );
		$html   = preg_replace( '~(</a>[^<]{0,60}?and )(no\. )(<a [^>]*>' . $coll . ')~u', '$1$3', $html );
	} while ( $html !== $before );
	// A Bible verse linked by its numbers alone takes its book from its address.
	$html = preg_replace_callback(
		'~<a ([^>]*href="https?://thebible\.exposed/bible/([a-z0-9-]+)/[^"]*"[^>]*)>([0-9]+:[0-9][0-9:–\-, ]*)</a>~u',
		function ( $m ) {
			$name = ucwords( str_replace( '-', ' ', $m[2] ) );
			$name = str_replace( array( ' Of ', ' The ' ), array( ' of ', ' the ' ), $name );
			if ( 'Psalms' === $name ) {
				$name = 'Psalm';
			}
			return '<a ' . $m[1] . '>' . $name . ' ' . $m[3] . '</a>';
		},
		$html
	);
	// A Qur'an verse linked by its numbers alone.
	$html = preg_replace( '~<a ([^>]*href="https?://(?:[a-z]+\.)?quran\.com/[^"]*"[^>]*)>([0-9]+:[0-9][0-9:–\-, ]*)</a>~u', "<a $1>Qur'an $2</a>", $html );
	// A hadith linked by its number alone, at a collection known by its address.
	$html = preg_replace_callback(
		'~<a ([^>]*href="https?://shamela\.ws/book/(1681|1727)/[^"]*"[^>]*)>((?:no\. )?)([0-9]+)</a>~u',
		function ( $m ) {
			return '<a ' . $m[1] . '>' . ( '1681' === $m[2] ? 'al-Bukhari' : 'Muslim' ) . ', no. ' . $m[4] . '</a>';
		},
		$html
	);
	// "Muslim, no. <a>Muslim, no. 2922</a>"-style doubles left by the above.
	$html = preg_replace( '~(' . $coll . '),? (?:no\. )?(<a [^>]*>)\1, no\. ~u', '$2$1, no. ', $html );
	$html = preg_replace( '~\(no\. (<a [^>]*>(?:al-Bukhari|Muslim), no\. )~u', '($1', $html );
	// Any work named before a bare number: "Sunan Abi Dawud,&nbsp;<a>4512</a>", "Al-Bukh&#257;r&#299;, nos. <a>7361</a>".
	$html = preg_replace( '~((?:^|[>{(;]|\{\{|; )\s*)((?:[Aa]l-|[A-Z])(?:[^<>{};,()&]|&#?[a-z0-9]+;){2,50}),(?: |&nbsp;|\x{00A0})(?:nos?\. )?<a ([^>]*)>([0-9]+)</a>~u', '$1<a $3>$2, no. $4</a>', $html );
	do {
		$before = $html;
		$html   = preg_replace( '~(<a [^>]*>([^<]{2,60}), no\. [0-9]+</a>(?:,| and| or) (?:no\. )?)<a ([^>]*)>([0-9]+)</a>~u', '$1<a $3>$2, no. $4</a>', $html );
	} while ( $html !== $before );
	$html = preg_replace( '~(<a [^>]*>(?:Sahih|Sunan|Jami|Musnad)[^<,]{2,40}), ([0-9]+</a>)~u', '$1, no. $2', $html );
	// A video time still linked after times given as text.
	$html = preg_replace( '~([0-9]+:[0-9]{2}(?:–[0-9:]+)?,? (?:and )?)<a [^>]*href="https?://(?:www\.)?youtu[^"]*"[^>]*>([0-9:–]+)</a>~u', '$1$2', $html );
	// A web page cited by a bare number, [<a>1</a>]: the address's site.
	$html = preg_replace_callback(
		'~\[<a ([^>]*href="https?://(?:www\.)?([^/"]+)[^"]*"[^>]*)>[0-9]{1,2}</a>\]~u',
		function ( $m ) {
			return '[<a ' . $m[1] . '>' . $m[2] . '</a>]';
		},
		$html
	);
	// A video time still linked on its own, after a linked title: the time as text.
	$html = preg_replace( '~(</a>”[^<]{0,120}?(?:at|,|–|-) ?)<a [^>]*href="https?://(?:www\.)?(?:youtube\.com|youtu\.be)/[^"]+"[^>]*>([0-9:]+)</a>~u', '$1$2', $html );
	return $html;
}

/** The same, for a whole post: its HTML and the FAQ block's stored answers. */
function bismika_reference_links_content( $content ) {
	$content = bismika_reference_links_whole( $content );
	return preg_replace_callback(
		'#(<!-- wp:rank-math/faq-block )(\{.*?\})( -->)#s',
		function ( $m ) {
			$attrs = json_decode( $m[2], true );
			if ( ! is_array( $attrs ) || empty( $attrs['questions'] ) || ! function_exists( 'serialize_block_attributes' ) ) {
				return $m[0];
			}
			foreach ( $attrs['questions'] as &$q ) {
				if ( isset( $q['content'] ) && is_string( $q['content'] ) ) {
					$q['content'] = bismika_reference_links_whole( $q['content'] );
				}
			}
			unset( $q );
			return $m[1] . serialize_block_attributes( $attrs ) . $m[3];
		},
		$content
	);
}
