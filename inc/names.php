<?php
/**
 * inc/names.php: one spelling for names the archive writes several ways (3.0.5).
 *
 * The archive spells the scholar's name a dozen ways: "Isma'il Raji
 * al-Faruqi", "Ismail R Al Faruqi", "Isma'il al-Faruqi", "Ismail Faruqi",
 * and the title-page form "Isma'il Ragi A. al Faruqi". All are shown as
 * "Isma’il Raji al Faruqi", and "al-Faruqi" on its own as "al Faruqi"
 * (no hyphen; "Al Faruqi" at the start of a sentence). The same holds for
 * the diacritic spelling, al Fārūqī.
 *
 * His first full-name mention in an article's text adds his years,
 * (1921–1986); notes, titles and structured data are left without them.
 *
 * The change is made as pages are shown: articles (guest articles too),
 * their footnotes, titles, excerpts, bylines, tag names, citations and SEO
 * titles and descriptions. Stored articles are not changed, and nothing
 * inside an HTML tag (addresses, attributes) is touched.
 *
 * @package Bismika_Allahuma
 * @since   3.0.5
 */

defined( 'ABSPATH' ) || exit;

/** The spelling the site uses. */
const BISMIKA_FARUQI = 'Isma’il Raji al Faruqi';

/** His years, given at the first mention of his full name (3.0.8). */
const BISMIKA_FARUQI_YEARS = '1921–1986';

/**
 * Plain text with the name in the site's spelling.
 *
 * @param string $text Text without HTML tags.
 */
function bismika_faruqi_text( $text ) {
	if ( false === stripos( $text, 'ruq' ) && false === stripos( $text, 'rūq' ) ) {
		return $text;
	}
	$apos = '(?:[’\'‘`ʿʼ]|&#8217;|&#8216;|&#039;|&#39;|&rsquo;|&lsquo;)?'; // wptexturize writes the apostrophe as an entity.
	$fam  = '(?:[Aa]l[\-\x{2010}\x{2011} ]?)?F[aā]r[uū]q[iī]';

	/* Full name: Isma'il, Raji or Ragi or R., optional A., al-Faruqi. */
	$text = preg_replace( '/\bIsm[aā]' . $apos . '[iī]l\s+(?:R[aā][jg][iī]|R\.?)\s+(?:A\.?\s+)?' . $fam . '\b/u', BISMIKA_FARUQI, $text );
	/* Given name and family name only. */
	$text = preg_replace( '/\bIsm[aā]' . $apos . '[iī]l\s+' . $fam . '\b/u', BISMIKA_FARUQI, $text );

	/* "al-Faruqi" on its own: no hyphen; capital only where a sentence starts. */
	return preg_replace_callback(
		'/(^|.{0,3})\b([Aa])l[\-\x{2010}\x{2011}](F[aā]r[uū]q[iī])\b/u',
		static function ( $m ) {
			/* At the very start of a text run the case is kept: it may follow a tag mid-sentence. */
			if ( '' === $m[1] ) {
				return $m[2] . 'l ' . $m[3];
			}
			$start = preg_match( '/([.!?:]\s+|["“(\[]\s*)$/u', $m[1] );
			return $m[1] . ( $start ? 'Al' : 'al' ) . ' ' . $m[3];
		},
		$text
	);
}

/**
 * HTML with the name in the site's spelling, text between tags only.
 *
 * @param string $html Markup.
 */
function bismika_faruqi_html( $html ) {
	if ( ! is_string( $html ) || ( false === stripos( $html, 'ruq' ) && false === stripos( $html, 'rūq' ) ) ) {
		return $html;
	}
	$parts = preg_split( '/(<[^>]*>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $i => $part ) {
		if ( '' !== $part && '<' !== $part[0] ) {
			$parts[ $i ] = bismika_faruqi_text( $part );
		}
	}
	return implode( '', $parts );
}

/**
 * The first mention of the full name in an article's text gains his years:
 * "Isma’il Raji al Faruqi (1921–1986)". Notes are left as citations, a
 * possessive ("al Faruqi’s") waits for the next plain mention, and a name
 * already followed by years is left alone.
 *
 * @param string $html Article markup, after bismika_faruqi_html().
 */
function bismika_faruqi_years( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, BISMIKA_FARUQI ) || false !== strpos( $html, BISMIKA_FARUQI . ' (' . BISMIKA_FARUQI_YEARS ) ) {
		return $html;
	}
	/* Only the text before the notes. */
	$cut   = preg_match( '#<(?:ol|div|section)\b[^>]*class="[^"]*\b(?:wp-block-footnotes|footnotes|easy-footnotes-wrapper|modern-footnotes-list|footnote-list|bismika-notes)\b#i', $html, $m, PREG_OFFSET_CAPTURE ) ? $m[0][1] : strlen( $html );
	$body  = substr( $html, 0, $cut );
	$parts = preg_split( '/(<[^>]*>)/', $body, -1, PREG_SPLIT_DELIM_CAPTURE );
	$skip  = 0; // inside a heading, a link to elsewhere's title, a citation or a footnote marker
	foreach ( $parts as $i => $part ) {
		if ( '' === $part ) {
			continue;
		}
		if ( '<' === $part[0] ) {
			if ( preg_match( '#^<(h[1-6]|cite|sup|figcaption|nav)\b#i', $part ) ) {
				$skip++;
			} elseif ( preg_match( '#^</(h[1-6]|cite|sup|figcaption|nav)>#i', $part ) ) {
				$skip = max( 0, $skip - 1 );
			}
			continue;
		}
		if ( $skip ) {
			continue;
		}
		$done = false;
		$parts[ $i ] = preg_replace_callback(
			'/' . preg_quote( BISMIKA_FARUQI, '/' ) . '(?!(?:[’\']|&#8217;|&rsquo;|&#039;|&#39;)s\b)(?!\s*\(\s*\d)/u',
			static function ( $m ) use ( &$done ) {
				if ( $done ) {
					return $m[0];
				}
				$done = true;
				return $m[0] . ' (' . BISMIKA_FARUQI_YEARS . ')';
			},
			$part,
			1
		);
		if ( $done ) {
			return implode( '', $parts ) . substr( $html, $cut );
		}
	}
	return $html;
}

if ( ! is_admin() ) {
	add_filter( 'the_content', 'bismika_faruqi_html', 100 );
	add_filter( 'the_content', 'bismika_faruqi_years', 101 );
	add_filter( 'the_excerpt', 'bismika_faruqi_html', 100 );
	add_filter( 'get_the_excerpt', 'bismika_faruqi_html', 100 );
	add_filter( 'the_title', 'bismika_faruqi_html', 100 );
	add_filter( 'single_post_title', 'bismika_faruqi_text', 100 );
	add_filter( 'single_tag_title', 'bismika_faruqi_text', 100 );
	/* His tag page names him with his years. */
	add_filter( 'single_tag_title', static function ( $title ) {
		return BISMIKA_FARUQI === $title ? $title . ' (' . BISMIKA_FARUQI_YEARS . ')' : $title;
	}, 101 );
	add_filter( 'single_term_title', 'bismika_faruqi_text', 100 );
	add_filter( 'render_block_core/footnotes', 'bismika_faruqi_html', 100 );
	add_filter( 'rank_math/frontend/title', 'bismika_faruqi_text', 100 );
	add_filter( 'rank_math/frontend/description', 'bismika_faruqi_text', 100 );
	add_filter( 'rank_math/opengraph/facebook/og_title', 'bismika_faruqi_text', 100 );
	add_filter( 'rank_math/opengraph/facebook/og_description', 'bismika_faruqi_text', 100 );
	add_filter( 'document_title_parts', static function ( $parts ) {
		return array_map( static function ( $p ) {
			return is_string( $p ) ? bismika_faruqi_text( $p ) : $p;
		}, (array) $parts );
	}, 100 );

	/* Tag and category names as shown (lookups by name read the database and are unaffected). */
	add_filter( 'get_term', static function ( $term ) {
		if ( $term instanceof WP_Term && in_array( $term->taxonomy, array( 'post_tag', 'category' ), true ) ) {
			$term->name = bismika_faruqi_text( $term->name );
		}
		return $term;
	}, 100 );
}
