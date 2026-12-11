<?php
/**
 * inc/site-setup/bible-esv.php: Bible references linked to their verses (3.0.25).
 *
 * The theme's own articles quote the English Standard Version, and each
 * reference in their notes and quotation credits links to its verse
 * (bismika_bible_url() holds the address pattern). The articles name the
 * translation only, never the site the links lead to (3.0.36).
 *
 * bismika_bible_link_refs() links "Genesis 16:3", "1 Kings 11:3",
 * "Psalm 102:25–27", and the bare references that follow one in the same
 * note ("; 20:5", "compare 13:13", "and 6:15–16"; since 3.0.303 not after "in" or
 * "at", where the number may belong to another book or be a time), and never touches text
 * that is already a link or a Qur'an reference. Site Setup step bible_esv
 * (class-bismika-setup.php) uses it with inc/data/bible-esv.json to bring
 * the articles already on the site into line with the theme's copies.
 *
 * @package Bismika_Allahuma
 * @since   3.0.25
 */

defined( 'ABSPATH' ) || exit;

/** The book names the linker knows, longest first so "1 John" wins over "John". */
function bismika_bible_books() {
	static $books = null;
	if ( null === $books ) {
		$books = array( 'Genesis', 'Exodus', 'Leviticus', 'Numbers', 'Deuteronomy', 'Joshua', 'Judges', 'Ruth', '1 Samuel', '2 Samuel',
			'1 Kings', '2 Kings', '1 Chronicles', '2 Chronicles', 'Ezra', 'Nehemiah', 'Esther', 'Job', 'Psalms', 'Psalm', 'Proverbs',
			'Ecclesiastes', 'Song of Solomon', 'Isaiah', 'Jeremiah', 'Lamentations', 'Ezekiel', 'Daniel', 'Hosea', 'Joel', 'Amos',
			'Obadiah', 'Jonah', 'Micah', 'Nahum', 'Habakkuk', 'Zephaniah', 'Haggai', 'Zechariah', 'Malachi', 'Matthew', 'Mark',
			'Luke', 'John', 'Acts', 'Romans', '1 Corinthians', '2 Corinthians', 'Galatians', 'Ephesians', 'Philippians',
			'Colossians', '1 Thessalonians', '2 Thessalonians', '1 Timothy', '2 Timothy', 'Titus', 'Philemon', 'Hebrews', 'James',
			'1 Peter', '2 Peter', '1 John', '2 John', '3 John', 'Jude', 'Revelation' );
		usort( $books, static function ( $a, $b ) {
			return strlen( $b ) - strlen( $a );
		} );
	}
	return $books;
}

/**
 * 3.0.303: the short forms the articles use for a book ("Matt.", "Lk", "1 Cor.",
 * "I Corinthians"), each mapped to its name. A short form without a full stop is
 * read only where it cannot be an English word ("Is" and "Am" need the stop).
 */
function bismika_bible_abbrevs() {
	static $map = null;
	if ( null === $map ) {
		$plain = array(
			'Genesis' => 'Gen|Gn', 'Exodus' => 'Exod|Ex', 'Leviticus' => 'Lev|Lv', 'Numbers' => 'Num|Nm', 'Deuteronomy' => 'Deut|Dt',
			'Joshua' => 'Josh', 'Judges' => 'Judg|Jdg', 'Nehemiah' => 'Neh', 'Esther' => 'Esth', 'Psalms' => 'Pss|Psa|Ps',
			'Proverbs' => 'Prov|Prv', 'Ecclesiastes' => 'Eccles|Eccl|Qoh', 'Song of Solomon' => 'Song of Songs|Song', 'Isaiah' => 'Isa',
			'Jeremiah' => 'Jer', 'Lamentations' => 'Lam', 'Ezekiel' => 'Ezek|Eze', 'Daniel' => 'Dan', 'Hosea' => 'Hos', 'Obadiah' => 'Obad',
			'Micah' => 'Mic', 'Nahum' => 'Nah', 'Habakkuk' => 'Hab', 'Zephaniah' => 'Zeph', 'Haggai' => 'Hag', 'Zechariah' => 'Zech',
			'Malachi' => 'Mal', 'Matthew' => 'Matt|Mt', 'Mark' => 'Mk|Mrk', 'Luke' => 'Lk', 'John' => 'Jn|Jhn', 'Romans' => 'Rom',
			'Galatians' => 'Gal', 'Ephesians' => 'Eph', 'Philippians' => 'Phil|Php', 'Colossians' => 'Col', 'Titus' => 'Tit',
			'Philemon' => 'Philem|Phlm', 'Hebrews' => 'Heb', 'James' => 'Jas', 'Revelation' => 'Rev|Apoc',
		);
		$stop     = array( 'Isaiah' => 'Is', 'Amos' => 'Am', 'Joel' => 'Jl', 'Ruth' => 'Ru', 'Job' => 'Jb', 'Acts' => 'Ac', 'Jude' => 'Jud' );
		$numbered = array( 'Samuel' => 'Sam|Sm|Samuel', 'Kings' => 'Kgs|Kings|Kin', 'Chronicles' => 'Chron|Chr|Chronicles', 'Corinthians' => 'Cor|Corinthians',
			'Thessalonians' => 'Thess|Th|Thessalonians', 'Timothy' => 'Tim|Timothy', 'Peter' => 'Pet|Pt|Peter', 'John' => 'Jn|Jhn|John' );
		$max      = array( 'Samuel' => 2, 'Kings' => 2, 'Chronicles' => 2, 'Corinthians' => 2, 'Thessalonians' => 2, 'Timothy' => 2, 'Peter' => 2, 'John' => 3 );
		$roman    = array( 1 => 'I', 2 => 'II', 3 => 'III' );
		$map      = array();
		foreach ( $plain as $book => $forms ) {
			foreach ( explode( '|', $forms ) as $a ) {
				$map[ $a ] = array( $book, false );
			}
		}
		foreach ( $stop as $book => $a ) {
			$map[ $a ] = array( $book, true );
		}
		foreach ( $numbered as $name => $forms ) {
			for ( $n = 1; $n <= $max[ $name ]; $n++ ) {
				foreach ( explode( '|', $forms ) as $a ) {
					$map[ $n . ' ' . $a ]          = array( $n . ' ' . $name, false );
					$map[ $n . $a ]                = array( $n . ' ' . $name, false );
					$map[ $roman[ $n ] . ' ' . $a ] = array( $n . ' ' . $name, false );
				}
			}
		}
		uksort( $map, static function ( $a, $b ) {
			return strlen( $b ) - strlen( $a );
		} );
	}
	return $map;
}

/**
 * 3.0.303: whether a verse exists at its address, from inc/data/bible-verses.json
 * (every chapter's verse anchors as published). 'verse' links the verse, 'chapter'
 * links its chapter (a verse the ESV omits, such as Matthew 17:21), false leaves the
 * reference as text. With no table every reference is taken as it stands.
 */
function bismika_bible_verse_state( $book, $chapter, $verse ) {
	static $table = null;
	if ( null === $table ) {
		$file  = dirname( __DIR__ ) . '/data/bible-verses.json';
		$table = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$table = is_array( $table ) ? $table : array();
	}
	if ( empty( $table['books'] ) ) {
		return 'verse';
	}
	$name   = 'Psalm' === $book ? 'Psalms' : $book;
	$counts = $table['books'][ $name ] ?? null;
	$c      = (int) $chapter;
	$v      = (int) $verse;
	if ( ! is_array( $counts ) || $c < 1 || $c > count( $counts ) || $v < 1 || $v > (int) $counts[ $c - 1 ] ) {
		return false;
	}
	return in_array( $v, (array) ( $table['gaps'][ $name . ' ' . $c ] ?? array() ), true ) ? 'chapter' : 'verse';
}

/** A verse's address. */
function bismika_bible_url( $book, $chapter, $verse ) {
	$slug = in_array( $book, array( 'Psalm', 'Psalms' ), true ) ? 'psalms' : strtolower( str_replace( ' ', '-', $book ) );
	return 'https://thebible.exposed/bible/' . $slug . '/' . (int) $chapter . '/#v' . (int) $verse;
}

/** Link the references in a run of text that holds no tags. */
function bismika_bible_link_text( $text ) {
	$books  = implode( '|', array_map( static function ( $b ) {
		return preg_quote( $b, '~' );
	}, bismika_bible_books() ) );
	$tokens = array();
	if ( preg_match_all( '~(?<![\w/>#-])(' . $books . ') (\d+):(\d+)(?:[–-](\d+))?~u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m as $x ) {
			$tokens[] = array( $x[0][1], $x[0][1] + strlen( $x[0][0] ), $x[1][0], $x[2][0], $x[3][0], 'full' );
		}
	}
	/* 3.0.303: short forms and Roman numerals ("Matt. 15:26", "Lk 22:38", "Isa.7:14", "I Corinthians 15:3"). */
	$abbr  = bismika_bible_abbrevs();
	$forms = implode( '|', array_map( static function ( $a ) {
		return preg_quote( $a, '~' );
	}, array_keys( $abbr ) ) );
	if ( preg_match_all( '~(?<![\w/>#.-])(' . $forms . ')(\.?)( |&nbsp;|\x{00A0})?(\d+):(\d+)(?:[–-](\d+))?(?!\d|:\d)~u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m as $x ) {
			list( $book, $needs_stop ) = $abbr[ $x[1][0] ];
			$stopped = '.' === $x[2][0];
			$spaced  = isset( $x[3] ) && '' !== $x[3][0];
			/* "Is. 7:14" and "Isa.7:14" are read; "Is 7:14" and "Mt5:3" are not. */
			if ( ( $needs_stop && ! $stopped ) || ( ! $stopped && ! $spaced ) ) {
				continue;
			}
			$tokens[] = array( $x[0][1], $x[0][1] + strlen( $x[0][0] ), $book, $x[4][0], $x[5][0], 'full' );
		}
	}
	if ( preg_match_all( '~(?<![\w/>#-])(I{1,3}) (' . $books . ') (\d+):(\d+)(?:[–-](\d+))?~u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m as $x ) {
			$name = strlen( $x[1][0] ) . ' ' . $x[2][0];
			if ( in_array( $name, bismika_bible_books(), true ) ) {
				$tokens[] = array( $x[0][1], $x[0][1] + strlen( $x[0][0] ), $name, $x[3][0], $x[4][0], 'full' );
			}
		}
	}
	if ( preg_match_all( '~(?<=[;,] |compare |and )(\d+):(\d+)(?:[–-](\d+))?(?![\d:])(?!\s+(?!and\b|cf\b|compare\b)[a-z])~u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m as $x ) {
			$tokens[] = array( $x[0][1], $x[0][1] + strlen( $x[0][0] ), null, $x[1][0], $x[2][0], 'bare' );
		}
	}
	if ( preg_match_all( "~Qur'an|Qur’an|Surah|Sura ~u", $text, $m, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m[0] as $x ) {
			$tokens[] = array( $x[1], $x[1], null, null, null, 'reset' );
		}
	}
	usort( $tokens, static function ( $a, $b ) {
		if ( $a[0] !== $b[0] ) {
			return $a[0] - $b[0];
		}
		if ( 'reset' === $a[5] || 'reset' === $b[5] ) {
			return ( 'reset' === $a[5] ? 0 : 1 ) - ( 'reset' === $b[5] ? 0 : 1 );
		}
		return ( $b[1] - $b[0] ) - ( $a[1] - $a[0] ); // The longer match first: "I Corinthians 15:3" over "Corinthians 15:3".
	} );
	$out   = '';
	$pos   = 0;
	$last  = null;
	$chain = -1;
	foreach ( $tokens as $t ) {
		list( $start, $end, $book, $chapter, $verse, $kind ) = $t;
		if ( $start < $pos ) {
			continue;
		}
		if ( 'reset' === $kind ) {
			$last = null;
			continue;
		}
		if ( 'full' === $kind ) {
			$last = $book;
		} elseif ( null === $last ) {
			continue;
		} elseif ( $chain < 0 || ! preg_match( '~^\s*(?:[;,]\s*)?(?:(?:and|compare)\s+)?$~u', substr( $text, $chain, $start - $chain ) ) ) {
			/* 3.0.303: a bare "5:2" takes the book of the reference it continues ("Matt. 15:26; 21:12"), never one named further back. */
			continue;
		} else {
			$book = $last;
		}
		$state = bismika_bible_verse_state( $book, $chapter, $verse );
		if ( false === $state ) {
			continue; // No such verse: the reference stays as text.
		}
		$url   = bismika_bible_url( $book, $chapter, $verse );
		$url   = 'chapter' === $state ? preg_replace( '~#v\d+$~', '', $url ) : $url;
		$out  .= substr( $text, $pos, $start - $pos ) . '<a href="' . $url . '">' . substr( $text, $start, $end - $start ) . '</a>';
		$pos   = $end;
		$chain = $end;
	}
	return $out . substr( $text, $pos );
}

/** Link the references in markup, outside existing links and inside no tag. */
function bismika_bible_link_refs( $html ) {
	$parts = preg_split( '~(<a\b[^>]*>.*?</a>|<[^>]+>)~s', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$out   = '';
	foreach ( $parts as $p ) {
		$out .= ( '' !== $p && '<' === $p[0] ) ? $p : bismika_bible_link_text( $p );
	}
	return $out;
}

/** Link the references in the credits of quotations (<cite>). */
function bismika_bible_link_cites( $content ) {
	return (string) preg_replace_callback( '~(<cite>)(.*?)(</cite>)~s', static function ( $m ) {
		return $m[1] . bismika_bible_link_refs( $m[2] ) . $m[3];
	}, (string) $content );
}
