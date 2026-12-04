<?php
/**
 * inc/honorifics.php: honorifics as Arabic ligatures, shown as WebP (3.0.26).
 *
 * The archive writes honorifics in Latin letters: "(P)" most often, also
 * (PBUH), (SAW), (S), (AS), "(peace be upon him)", (RA), (r.a.) and "Allah
 * Subhana Wa Ta'ala". Site Setup step `salutations` replaces each, in the
 * database, with its Unicode ligature, judged from the name before it:
 *
 *   the Prophet Muhammad            U+FDFA  ṣallā Allāhu ʿalayhi wa-sallam
 *   another prophet, or an angel    U+FD47  ʿalayhi al-salām
 *   Maryam, Hajar, Asiya            U+FD4D  ʿalayhā al-salām
 *   "(peace be upon them)", plurals U+FD48  ʿalayhim al-salām
 *   a Companion                     U+FD41  raḍiya Allāhu ʿanhu
 *   a woman Companion               U+FD42  raḍiya Allāhu ʿanhā
 *   God                             U+FDFE  subḥānahu wa-taʿālā
 *                                   U+FDFF  ʿazza wa-jall
 *                                   U+FDFB  jalla jalāluhu
 *                                   U+FD4E  tabāraka wa-taʿālā
 *
 * A salutation with no name before it is left as written. The text stays
 * text in the database, so it can be searched, copied and moved. On the
 * front end bismika_honorifics_render() shows each ligature standing in
 * English text as its picture: a WebP mask in assets/images/honorifics/,
 * painted in the colour of the text around it (assets/css/honorifics.css),
 * with the character kept underneath for copying and an English label for
 * screen readers. Ligatures inside Arabic stay text. The owner chose
 * pictures for these marks on 23 November 2026, an exception to the rule
 * that Arabic is text (docs/ssot.md, section 9y).
 *
 * @package Bismika_Allahuma
 * @since   3.0.26
 */

defined( 'ABSPATH' ) || exit;

/**
 * The ligatures: character => file slug, English label.
 *
 * @return array<string,array{0:string,1:string}>
 */
function bismika_honorifics() {
	return array(
		"\u{FDFA}" => array( 'salawat', 'peace be upon him' ),
		"\u{FD47}" => array( 'alayhi-salam', 'peace be upon him' ),
		"\u{FD4D}" => array( 'alayha-salam', 'peace be upon her' ),
		"\u{FD48}" => array( 'alayhim-salam', 'peace be upon them' ),
		"\u{FD41}" => array( 'radiyallahu-anhu', 'may God be pleased with him' ),
		"\u{FD42}" => array( 'radiyallahu-anha', 'may God be pleased with her' ),
		"\u{FD43}" => array( 'radiyallahu-anhum', 'may God be pleased with them' ),
		"\u{FD40}" => array( 'rahimahullah', 'may God have mercy on him' ),
		"\u{FDFE}" => array( 'subhanahu-wa-taala', 'glorified and exalted is He' ),
		"\u{FDFF}" => array( 'azza-wa-jall', 'mighty and majestic is He' ),
		"\u{FDFB}" => array( 'jalla-jalaluhu', 'exalted is His majesty' ),
		"\u{FD4E}" => array( 'tabaraka-wa-taala', 'blessed and exalted is He' ),
	);
}

/** The names that decide the ligature, by kind: regex alternations, matched whole-word, case-sensitive. */
function bismika_honorific_names() {
	return array(
		'prophet' => 'Allah\'s Apostle|Allah’s Apostle|Muhammad|Muḥammad|Mohammed|Mohammad|Muhammed|Prophet|Messenger|Rasul|Rasulullah|Rasool|Ahmad|Mustafa',
		'her'     => 'Mary|Maryam|Mariam|Marium|Hagar|Hajar|Hājar|Asiya|Asiyah|Āsiya',
		'him'     => 'Jesus|Isa|Eesa|Eesho|ʿĪsā|ʿIsa|Christ|Messiah|Moses|Musa|Mūsā|Abraham|Ibrahim|Ibrāhīm|Aaron|Harun|Hārūn|Adam|Ādam|Noah|Nuh|Nūḥ|David|Dawud|Dāwūd|Solomon|Sulayman|Sulaymān|Ishmael|Isma\'il|Ismaʿil|Ismāʿīl|Isma’il|Ismail|Isaac|Ishaq|Isḥāq|Jacob|Yaqub|Yaʿqūb|Ya\'qub|Joseph|Yusuf|Yūsuf|John|Yahya|Yaḥyā|Zechariah|Zachariah|Zakariya|Zakariyya|Zakariyyā|Elijah|Ilyas|Ilyās|Elisha|Jonah|Yunus|Yūnus|Job|Ayyub|Ayyūb|Lot|Lut|Lūṭ|Hud|Hūd|Salih|Ṣāliḥ|Shu\'ayb|Shuʿayb|Shuaib|Idris|Idrīs|Enoch|Ezekiel|Gabriel|Jibril|Jibrīl|Jibreel|Michael|Mikail|Ezra|Uzair|Daniel|Isaiah|Jeremiah|Samuel|Saul|Talut|Ṭālūt|Dhul-Kifl|Luqman',
		'woman'   => 'Khadijah|Khadija|Khadīja|Khadījah|Khad\?jah|Aisha|Aishah|A\'isha|A’isha|A’ishah|ʿĀʾisha|ʿĀʾishah|ʿAʾisha|Ayesha|Fatimah|Fatima|Fāṭima|Fāṭimah|Hafsa|Hafsah|Ḥafṣa|Umm Salama|Umm Salamah|Zaynab|Zainab|Sawda|Sawdah|Safiyya|Safiyyah|Ṣafiyya|Maymuna|Maymunah|Juwayriyya|Juwayriyyah|Asma|Asmaʾ|Sumayya|Sumayyah|Umm Habiba|Umm Ḥabība|Ruqayya|Ruqayyah|Umm Kulthum|Halima|Halimah|Umm Sulaym|Umm Ayman|Nusayba|Nusaybah',
	);
}

/**
 * The last name of each kind in a stretch of text: kind and offset of the latest.
 *
 * @param string $text Plain text.
 * @param array  $kinds Kinds to look for.
 * @return array{0:string,1:int} Kind ('' for none) and offset.
 */
function bismika_honorific_last_name( $text, array $kinds ) {
	$names = bismika_honorific_names();
	$kind  = '';
	$at    = -1;
	foreach ( $kinds as $k ) {
		if ( preg_match_all( '/(?<![\p{L}\p{M}])(?:' . $names[ $k ] . ')(?![\p{L}\p{M}])/u', $text, $m, PREG_OFFSET_CAPTURE ) ) {
			$last = end( $m[0] );
			if ( $last[1] > $at ) {
				$at   = $last[1];
				$kind = $k;
			}
		}
	}
	return array( $kind, $at );
}

/**
 * The ligature for a salutation, judged from the plain text before it.
 *
 * @param string $form   The salutation as written, without brackets.
 * @param string $before Plain text before it, nearest last.
 * @param string $main   The kind the whole text is mostly about ('' if none clearly is), for "He (P)" with no name near.
 * @return string Ligature, or '' to leave it.
 */
function bismika_honorific_for( $form, $before, $main = '' ) {
	$f = strtolower( rtrim( $form, '.' ) );
	if ( 'peace be upon them' === $f ) {
		return "\u{FD48}";
	}
	if ( 'peace be upon her' === $f ) {
		return "\u{FD4D}";
	}
	$near = mb_substr( $before, -120 );
	$end  = mb_strlen( $near );
	$word = preg_match( '/([\p{L}\p{M}\'’?]+?)(?:[\'’?]s?)?[\s\x{00A0}]*$/u', $near, $w ) ? $w[1] : '';

	/* The Companions: raḍiya Allāhu ʿanhu, or ʿanhā for a woman. */
	/* 3.0.172: after "Companions" (R) or (RA) is the plural, raḍiya Allāhu ʿanhum; after a later scholar a bare (R) is raḥimahu Allāh. */
	if ( ( 'r' === $f || 'ra' === $f || 'r.a' === $f ) && preg_match( '/^(?:Companions|companions|Sahabah|Sahaba)$/u', $word ) ) {
		return "\u{FD43}";
	}
	if ( ( 'r' === $f || 'rahimahullah' === $f ) && ( 'rahimahullah' === $f || preg_match( '/^(?:Junayd|Junaid|Thawri|Hujwiri|Bukhari|Muslim|Nawawi|Shafi\'i|Shafii|Taymiyyah|Qayyim|Ghazali|Hanbal|Malik|Hanifa|Kathir|Tabari|Qurtubi|Dhahabi|Hajar|Albani)$/u', $word ) ) ) {
		return "\u{FD40}";
	}
	if ( 'r' === $f ) {
		$f = 'ra';
	}
	if ( in_array( $f, array( 'ra', 'r.a', 'radiyallahu anhu', 'radiyallahu anha', 'radi allahu anhu', 'radi allahu anha' ), true ) ) {
		if ( false !== strpos( $f, 'anha' ) || preg_match( '/^(?:she|her|She|Her)$/', $word ) ) {
			return "\u{FD42}";
		}
		$names = bismika_honorific_names();
		$tail  = '(?![\p{L}\p{M}])[\'’?]?s?[\s\x{00A0}]*(?:\([A-Za-z.]{1,4}\)[\s\x{00A0}]*)?$/u';
		if ( preg_match( '/(?<![\p{L}\p{M}])(?:' . $names['her'] . ')' . $tail, $near ) ) {
			return "\u{FD4D}"; // Maryam is ʿalayhā al-salām, whatever the writer abbreviated
		}
		/* A woman only when her name is the one right before the mark: "A’isha (RA) 67, Abbas (RA)" is ʿanhu for Abbas. */
		return preg_match( '/(?<![\p{L}\p{M}])(?:' . $names['woman'] . ')' . $tail, $near ) ? "\u{FD42}" : "\u{FD41}";
	}

	/* "the past Prophets (P)", "His messengers (P)": the plural takes ʿalayhim al-salām. */
	if ( preg_match( '/(?<![\p{L}])(?:[Pp]rophets|[Mm]essengers|[Aa]postles|[Aa]ngels)[\s\x{00A0}]*$/u', $near ) ) {
		return "\u{FD48}";
	}
	list( $kind, $at ) = bismika_honorific_last_name( $near, array( 'prophet', 'her', 'him' ) );
	if ( preg_match( '/^(?:he|him|his|He|Him|His)$/', $word ) && ( '' === $kind || $at < $end - 40 ) ) {
		list( $kind ) = bismika_honorific_last_name( mb_substr( $before, -500 ), array( 'prophet', 'her', 'him' ) );
		if ( '' === $kind && '' !== $main && preg_match( '/^(?:He|Him|His)$/', $word ) ) {
			$kind = $main; // the capitalised pronoun of the person the article is about
		}
	} elseif ( $at < $end - 40 ) {
		$kind = ''; // the name is too far back to be the one meant
	}
	/* (S) and (s) are a salutation only straight after the Prophet's name or title. */
	if ( 's' === $f && ( 'prophet' !== $kind || ! preg_match( '/(?:' . bismika_honorific_names()['prophet'] . ')[\'’?s]*[\s\x{00A0}]*$/u', $near ) ) ) {
		return '';
	}
	$lig = array( 'prophet' => "\u{FDFA}", 'her' => "\u{FD4D}", 'him' => "\u{FD47}" );
	return $lig[ $kind ] ?? '';
}

/**
 * The kind of person a text is mostly about: 'prophet' or 'him' when its
 * names count at least twice the other's, else ''.
 *
 * @param string $text HTML or plain text.
 * @return string
 */
function bismika_honorific_main( $text ) {
	$plain = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$n     = array();
	foreach ( array( 'prophet', 'him' ) as $k ) {
		$n[ $k ] = preg_match_all( '/(?<![\p{L}\p{M}])(?:' . bismika_honorific_names()[ $k ] . ')(?![\p{L}\p{M}])/u', $plain );
	}
	if ( $n['prophet'] >= 3 && $n['prophet'] >= 2 * $n['him'] ) {
		return 'prophet';
	}
	if ( $n['him'] >= 3 && $n['him'] >= 2 * $n['prophet'] ) {
		return 'him';
	}
	return '';
}

/**
 * Replace the Latin honorifics in a piece of text with their ligatures.
 *
 * @param string $text  HTML or plain text.
 * @param array  $stats Counts: done, left.
 * @return string
 */
function bismika_honorifics_convert( $text, array &$stats ) {
	$stats += array( 'done' => 0, 'left' => 0 );
	$text   = (string) $text;

	/* 3.0.98: a ligature already written in brackets, "(ﷺ)", loses its brackets. */
	$text = (string) preg_replace_callback( '~\((?:[\s\x{00A0}]*)([\x{FD40}-\x{FDFF}])(?:[\s\x{00A0}]*)\)~u', static function ( $m ) use ( &$stats ) {
		$stats['done']++;
		return $m[1];
	}, $text );

	/* God: "Allah Subhana Wa Ta'ala", "(SWT)", "(T)" (3.0.98, also as <sup>(T)</sup>), "ʿazza wa jall" and the rest, after His name or "He". */
	$god  = '(?:Allaah|Allah|Allāh|God|Lord|He|Him|His)[\s\x{00A0}]*(?:<(?:em|i)>[\s\x{00A0}]*)?';
	$divine = array(
		"\u{FDFE}" => '\(?(?:[Ss]ubh?ana(?:hu)?|[Ss]ubhan)[\s\x{00A0}-]*[Ww]a[\s\x{00A0}-]*[Tt]a[\'’`]?[Aa]laa?\)?|\(?(?:SWT|S\.W\.T\.?|swt|s\.w\.t\.?)\)?',
		"\u{FDFF}" => '\(?[`ʿ\']?[Aa]zza[\s\x{00A0}-]*[Ww]a[\s\x{00A0}-]*[Jj]all?\)?|\(AWJ\)',
		"\u{FDFB}" => '\(?[Jj]alla[\s\x{00A0}-]*[Jj]alaa?luhu\)?|\(JJ\)',
		"\u{FD4E}" => '\(?[Tt]abaraka?[\s\x{00A0}-]*[Ww]a[\s\x{00A0}-]*[Tt]a[\'’`]?[Aa]laa?\)?',
	);
	/*
	 * 3.0.98: a mark that names no particular formula ("(T)", "(glory be to
	 * Him)", "(the Glorious and Exalted)", "(Exalted is He)") takes the four
	 * ligatures for God in turn, so a text does not repeat one throughout.
	 */
	$turns = array( "\u{FDFE}", "\u{FDFF}", "\u{FDFB}", "\u{FD4E}" );
	$turn  = 0;
	$text  = (string) preg_replace_callback(
		'/(' . $god . ')(?:(?:<sup\b[^>]*>[\s\x{00A0}]*)?\(T\)(?:[\s\x{00A0}]*<\/sup>)?|\((?:[Tt]he )?[Gg]lorious and [Ee]xalted\)|\([Gg]lory be to [Hh]im\)|\((?:[Gg]lorified and )?[Ee]xalted is [Hh]e\))(?:[\s\x{00A0}]*<\/(?:em|i)>)?/u',
		static function ( $m ) use ( $turns, &$turn, &$stats ) {
			$stats['done']++;
			$name = preg_replace( '/[\s\x{00A0}]*<(?:em|i)>[\s\x{00A0}]*$/u', ' ', $m[1] );
			$lig  = $turns[ $turn++ % 4 ];
			return ( preg_match( '/[\s\x{00A0}]$/u', $name ) ? $name : $name . ' ' ) . $lig;
		},
		$text
	);
	foreach ( $divine as $lig => $re ) {
		$text = (string) preg_replace_callback( '/(' . $god . ')(?:' . $re . ')(?![\p{L}])(?:[\s\x{00A0}]*<\/(?:em|i)>)?/u', static function ( $m ) use ( $lig, &$stats ) {
			$stats['done']++;
			/* The italic tag that held the transliteration goes with it. */
			$name = preg_replace( '/[\s\x{00A0}]*<(?:em|i)>[\s\x{00A0}]*$/u', ' ', $m[1] );
			/* One space between the name and its ligature (3.0.98: "Allah(T)" had none). */
			return ( preg_match( '/[\s\x{00A0}]$/u', $name ) ? $name : $name . ' ' ) . $lig;
		}, $text );
	}

	if ( false === strpos( $text, '(' ) ) {
		return $text;
	}
	$main  = bismika_honorific_main( $text );
	$forms = 'P|p|PBUH|pbuh|Pbuh|SAW|saw|SAWS|saws|S\.A\.W\.?|s\.a\.w\.?|S\.A\.W\.S\.?|AS|A\.S\.?|S|s|RA|ra|Ra|R|[Rr]ahimahullah|[Rr]ahimahu [Aa]llah|R\.A\.?|r\.a\.?|[Mm]ay (?:[Aa]llah|God) bless him and grant him peace|[Mm]ay (?:peace|pface) be (?:upon )?him|[Pp]eace be upon him|[Pp]eace be upon her|[Pp]eace be upon them|[Rr]adi(?:y?a)?[\s-]?[Aa]llahu? [Aa]nh[ua]';
	$re    = '~(?<=[\s\x{00A0}>;\p{L}\'’`?])(?:<sup\b[^>]*>\s*)?\((' . $forms . ')\)(?:\s*</sup>)?~u';
	return (string) preg_replace_callback( $re, static function ( $m ) use ( $text, $main, &$stats ) {
		$start = $m[0][1];
		$prev  = $start > 0 ? $text[ $start - 1 ] : ' ';
		/* "(s)" straight after a word is a plural, as in "incident(s)". */
		if ( 's' === strtolower( $m[1][0] ) && ! preg_match( '/[\s>;]/', $prev ) && "\xA0" !== $prev ) {
			return $m[0][0];
		}
		$before = html_entity_decode( wp_strip_all_tags( substr( $text, max( 0, $start - 2000 ), min( 2000, $start ) ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$lig    = bismika_honorific_for( $m[1][0], $before, $main );
		if ( '' === $lig ) {
			$stats['left']++;
			return $m[0][0];
		}
		$stats['done']++;
		/* Keep one space between the name and the mark. */
		return ( preg_match( '/[\s>;]/', $prev ) || "\xA0" === $prev ? '' : ' ' ) . $lig;
	}, $text, -1, $count, PREG_OFFSET_CAPTURE );
}

/* ------------------------------------------------------------------ */
/* Front end: the ligatures as pictures.                              */
/* ------------------------------------------------------------------ */

/**
 * Show each ligature in running English as its WebP mask. A ligature next
 * to Arabic letters, or inside a tag, a script, a style or a Qur'an or
 * hadith block, stays text.
 *
 * @param string $html HTML.
 * @return string
 */
function bismika_honorifics_render( $html ) {
	$html = (string) $html;
	$map  = bismika_honorifics();
	if ( ! preg_match( '/[' . implode( '', array_keys( $map ) ) . ']/u', $html ) || is_admin() || is_feed() || ( function_exists( 'wp_is_json_request' ) && wp_is_json_request() ) ) {
		return $html;
	}
	$kept = array();
	$html = preg_replace_callback( '~<(script|style|textarea|title)\b.*?</\1>|<(blockquote|div|p|span)\b[^>]*class="[^"]*bismika-(?:quran|hadith|ayah)[^"]*"[^>]*>.*?</\2>~is', static function ( $m ) use ( &$kept ) {
		$kept[] = $m[0];
		return '<!--bismika-honorific-kept-' . ( count( $kept ) - 1 ) . '-->';
	}, $html );
	$chars  = implode( '', array_keys( $map ) );
	$arabic = '\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDF9}\x{FE70}-\x{FEFF}';
	$parts  = preg_split( '/(<[^>]*>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	/*
	 * 3.0.43: how often a salutation shows (Theme Options, Articles,
	 * bismika_honorific_repeat). In an article's text, by default, only at
	 * the first mention: ﷺ once, the others once for each person they
	 * follow ("Jesus ﵇" and "Moses ﵇" each once), God's once each. A
	 * quotation (blockquote, q) keeps every one, as quoted, and does not
	 * count. The character stays in the database; only the page leaves the
	 * repeats out.
	 */
	$repeat = 'the_content' === current_filter() && is_singular() ? (string) bismika_opt( 'bismika_honorific_repeat' ) : 'every';
	$seen   = array();
	$person = array( "\u{FD47}", "\u{FD4D}", "\u{FD48}", "\u{FD41}", "\u{FD42}", "\u{FD43}", "\u{FD40}" );
	$head   = false;
	$quote  = 0; // a quotation (a hadith, a report) keeps its wording: every salutation shows, and none counts for the article's own text
	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 ) {
			if ( 'section' === $repeat && preg_match( '/^<h2\b/i', $part ) ) {
				$seen = array();
			}
			if ( preg_match( '/^<(\/?)(?:blockquote|q)\b/i', $part, $q ) ) {
				$quote = '/' === $q[1] ? max( 0, $quote - 1 ) : $quote + 1;
			}
			if ( preg_match( '/^<(\/?)h[1-6]\b/i', $part, $h ) ) {
				$head = '' === $h[1];
			}
			continue;
		}
		if ( $head ) {
			continue; // headings were cleared by bismika_honorifics_strip_headings()
		}
		if ( ! preg_match( '/[' . $chars . ']/u', $part ) ) {
			continue;
		}
		$parts[ $i ] = (string) preg_replace_callback( '/(?<![' . $arabic . '])(?<![' . $arabic . '][\s\x{00A0}])([\s\x{00A0}]*)(\([\s\x{00A0}]*)?([' . $chars . '])((?(2)[\s\x{00A0}]*\)|))(?![\s\x{00A0}]?[' . $arabic . '])/u', static function ( $m ) use ( $map, $repeat, &$seen, $person, $part, $quote ) {
			$char = $m[3][0];
			if ( 'every' !== $repeat && 0 === $quote ) {
				$key = $char;
				if ( in_array( $char, $person, true ) ) {
					$before = substr( $part, 0, $m[0][1] );
					$key   .= preg_match( '/([\p{Lu}][\p{L}’\'-]*)[^\p{L}]*$/u', $before, $n ) ? '|' . $n[1] : '';
				}
				/* A repeat is left out with the space before it, and its brackets: "the Prophet's (ﷺ)" reads "the Prophet's". */
				if ( isset( $seen[ $key ] ) ) {
					return '';
				}
				$seen[ $key ] = true;
			}
			list( $slug, $label ) = $map[ $char ];
			return $m[1][0] . ( isset( $m[2] ) && -1 !== $m[2][1] ? $m[2][0] : '' ) . '<span class="bismika-honorific bismika-honorific--' . esc_attr( $slug ) . '" role="img" aria-label="' . esc_attr( $label ) . '"><span class="bismika-honorific__text" aria-hidden="true">' . $char . '</span></span>' . ( isset( $m[4] ) && -1 !== $m[4][1] ? $m[4][0] : '' );
		}, $part, -1, $count, PREG_OFFSET_CAPTURE );
	}
	$html = implode( '', $parts );
	foreach ( $kept as $k => $chunk ) {
		$html = str_replace( '<!--bismika-honorific-kept-' . $k . '-->', $chunk, $html );
	}
	return $html;
}
add_filter( 'the_content', 'bismika_honorifics_render', 10 );
add_filter( 'the_excerpt', 'bismika_honorifics_render', 20 );
add_filter( 'comment_text', 'bismika_honorifics_render', 20 );
foreach ( array( 'core/post-excerpt' ) as $bismika_block ) {
	add_filter( 'render_block_' . $bismika_block, 'bismika_honorifics_render', 20 );
}
unset( $bismika_block );

/*
 * 3.0.43: salutations stay in the running text and never stand in a
 * heading or a title. Headings in an article, the article title (on its
 * page, in cards and lists), the table of contents, the ids of headings,
 * the document title, the meta and social descriptions and the structured
 * data all read "The Death of Muhammad: ..." and "How Did Prophet Muhammad
 * Die?". A search result, a link to a heading and a contents entry then
 * carry no stray character, and a heading is not crowded with a picture.
 * The database keeps the character.
 */

/** A text or HTML with its salutations taken out, each with the space before it and its brackets. */
function bismika_honorifics_strip( $text ) {
	$text = (string) $text;
	$map  = bismika_honorifics();
	if ( '' === $text || ! preg_match( '/[' . implode( '', array_keys( $map ) ) . ']|bismika-honorific/u', $text ) ) {
		return $text;
	}
	/* Already drawn as a picture. */
	$text   = (string) preg_replace( '~[\s\x{00A0}]*(\([\s\x{00A0}]*)?<span class="bismika-honorific\b[^"]*"[^>]*><span class="bismika-honorific__text"[^>]*>[^<]*</span></span>((?(1)[\s\x{00A0}]*\)|))~u', '', $text );
	$chars  = implode( '', array_keys( $map ) );
	$arabic = '\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDF9}\x{FE70}-\x{FEFF}';
	$text   = (string) preg_replace( '/(?<![' . $arabic . '])(?<![' . $arabic . '][\s\x{00A0}])[\s\x{00A0}]*(\([\s\x{00A0}]*)?[' . $chars . ']((?(1)[\s\x{00A0}]*\)|))(?![\s\x{00A0}]?[' . $arabic . '])/u', '', $text );
	/* Encoded in an id or address. */
	$text   = (string) preg_replace( '/-?%ef%b7%b[ab]|-?%ef%b7%b[e-f]|-?%ef%b5%8[1-8de]/i', '', $text );
	return $text;
}

/** Headings in an article, with their ids, carry no salutation. */
function bismika_honorifics_strip_headings( $html ) {
	if ( ! preg_match( '/<h[1-6]\b/i', (string) $html ) ) {
		return $html;
	}
	return (string) preg_replace_callback( '~(<(h[1-6])\b)([^>]*)(>)(.*?)(</\2>)~is', static function ( $m ) {
		$attrs = preg_replace_callback( '~\bid=(["\'])(.*?)\1~i', static function ( $a ) {
			return 'id=' . $a[1] . preg_replace( '/-{2,}/', '-', bismika_honorifics_strip( $a[2] ) ) . $a[1];
		}, $m[3] );
		return $m[1] . $attrs . $m[4] . bismika_honorifics_strip( $m[5] ) . $m[6];
	}, (string) $html );
}
add_filter( 'the_content', 'bismika_honorifics_strip_headings', 11 ); // after the blocks are drawn and the text's salutations (10)

foreach ( array( 'core/heading', 'core/post-title' ) as $bismika_block ) {
	add_filter( 'render_block_' . $bismika_block, 'bismika_honorifics_strip_headings', 30 );
}
unset( $bismika_block );

/* Titles wherever the front end prints them: menus, breadcrumbs, lists. */
add_filter( 'the_title', static function ( $title ) {
	return is_admin() ? $title : bismika_honorifics_strip( $title );
}, 20 );
add_filter( 'single_post_title', 'bismika_honorifics_strip', 20 );
add_filter( 'pre_get_document_title', 'bismika_honorifics_strip', 99 );
add_filter( 'document_title_parts', static function ( $parts ) {
	return array_map( 'bismika_honorifics_strip', (array) $parts );
}, 99 );

/* Rank Math: the title, the descriptions, the social cards and the structured data. */
foreach ( array( 'rank_math/frontend/title', 'rank_math/frontend/description', 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_title', 'rank_math/opengraph/twitter/twitter_description', 'rank_math/frontend/breadcrumb/items' ) as $bismika_hook ) {
	add_filter( $bismika_hook, static function ( $value ) {
		if ( is_array( $value ) ) {
			array_walk_recursive( $value, static function ( &$v ) {
				$v = is_string( $v ) ? bismika_honorifics_strip( $v ) : $v;
			} );
			return $value;
		}
		return bismika_honorifics_strip( $value );
	}, 99 );
}
unset( $bismika_hook );
add_filter( 'rank_math/json_ld', static function ( $data ) {
	array_walk_recursive( $data, static function ( &$v, $k ) {
		if ( is_string( $v ) && in_array( $k, array( 'headline', 'name', 'description', 'alternativeHeadline' ), true ) ) {
			$v = bismika_honorifics_strip( $v );
		}
	} );
	return $data;
}, 99 );

/* The table of contents: its entries and the ids it gives headings. */
add_filter( 'wp_toc_items', static function ( $items ) {
	foreach ( (array) $items as $i => $item ) {
		if ( isset( $item['text'] ) ) {
			$items[ $i ]['text'] = trim( bismika_honorifics_strip( $item['text'] ) );
		}
	}
	return $items;
}, 20 );
add_filter( 'wp_toc_heading_id', static function ( $slug ) {
	return trim( (string) preg_replace( '/-{2,}/', '-', bismika_honorifics_strip( $slug ) ), '-' );
}, 20 );

/* The styles, on every front-end page: articles, cards and lists all carry titles. */
add_action( 'wp_enqueue_scripts', static function () {
	wp_enqueue_style( 'bismika-honorifics', BISMIKA_URI . '/assets/css/honorifics.css', array(), BISMIKA_VERSION );
} );
