<?php
/**
 * inc/site-setup/reference-links.php: Qur'an and Bible references linked to their verses (3.0.270).
 *
 * bismika_reference_links() links "Qur'an 4:1", "Qur'an, Surah Maryam 19:16" and the
 * Bible references the Bible linker knows ("Genesis 16:3"), outside links and tags. A
 * Qur'an verse that does not exist (chapter above 114, verse beyond the chapter) is left as text.
 *
 * @package Bismika_Allahuma
 * @since   3.0.270
 */

defined( 'ABSPATH' ) || exit;

/** Verses in each of the 114 chapters. */
function bismika_quran_verse_counts() {
	return array( 7,286,200,176,120,165,206,75,129,109,123,111,43,52,99,128,111,110,98,135,112,78,118,64,77,227,93,88,69,60,34,30,73,54,45,83,182,88,75,85,54,53,89,59,37,35,38,29,18,45,60,49,62,55,78,96,29,22,24,13,14,11,11,18,12,12,30,52,52,44,28,28,20,56,40,31,50,40,46,42,29,19,36,25,22,17,19,26,30,20,15,21,11,8,8,19,5,8,8,11,11,8,3,9,5,4,7,3,6,3,5,4,5,6 );
}

/** Link the Qur'an references in a run of text that holds no tags. */
function bismika_quran_link_text( $text ) {
	$counts = bismika_quran_verse_counts();
	return (string) preg_replace_callback(
		"~(?<![\\w/#-])(?:Qur[’']an|Quran|Surah|Sura),? (?:[A-Z][\\w’'-]*(?: [A-Z][\\w’'-]*)?,? )?(\\d{1,3}):(\\d{1,3})(?:[–-](\\d{1,3}))?(?![\\d:])~u",
		static function ( $m ) use ( $counts ) {
			$s = (int) $m[1];
			$a = (int) $m[2];
			if ( $s < 1 || $s > 114 || $a < 1 || $a > $counts[ $s - 1 ] ) {
				return $m[0];
			}
			return '<a href="https://quran.com/' . $s . '/' . $a . '" rel="noopener" target="_blank">' . $m[0] . '</a>';
		},
		$text
	);
}

/** Link the Qur'an and Bible references in markup, outside existing links and inside no tag. */
function bismika_reference_links( $html ) {
	require_once __DIR__ . '/bible-esv.php';
	$parts = preg_split( '~(<a\b[^>]*>.*?</a>|<h[1-6]\b[^>]*>.*?</h[1-6]>|<[^>]+>)~s', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$out   = '';
	foreach ( $parts as $p ) {
		if ( '' === $p || '<' === $p[0] ) {
			$out .= $p;
			continue;
		}
		$out .= bismika_quran_link_text( bismika_bible_link_text( $p ) );
	}
	return (string) preg_replace( '~<a href="(https://thebible\.exposed/[^"]*)">~', '<a href="$1" rel="noopener" target="_blank">', $out );
}
