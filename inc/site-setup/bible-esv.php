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
 * note ("; 20:5", "compare 13:13", "and 6:15–16"), and never touches text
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
	if ( preg_match_all( '~(?<=[;,] |compare |and |in |at )(\d+):(\d+)(?:[–-](\d+))?(?![\d:])~u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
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
		return $a[0] === $b[0] ? ( ( 'reset' === $a[5] ? 0 : 1 ) - ( 'reset' === $b[5] ? 0 : 1 ) ) : $a[0] - $b[0];
	} );
	$out  = '';
	$pos  = 0;
	$last = null;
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
		} else {
			$book = $last;
		}
		$out .= substr( $text, $pos, $start - $pos ) . '<a href="' . bismika_bible_url( $book, $chapter, $verse ) . '">' . substr( $text, $start, $end - $start ) . '</a>';
		$pos  = $end;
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
