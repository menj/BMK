<?php
/**
 * inc/site-setup/heading-cues.php: section titles the article already sets apart (3.0.270).
 *
 * bismika_heading_cues() turns a paragraph that holds only the listed text (a line such as
 * "Response" or "A. THE TRIALS", often in bold) into an h2. The text is the article's own,
 * kept as written except for a closing colon.
 *
 * @package Bismika_Allahuma
 * @since   3.0.270
 */

defined( 'ABSPATH' ) || exit;

/** The visible text of a chunk of markup, spaces collapsed. */
function bismika_cue_plain( $chunk ) {
	return trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( strip_tags( (string) $chunk ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
}

/** Make each listed line an h2; returns the markup and the number changed. */
function bismika_heading_cues( $content, array $texts, &$count = 0 ) {
	$count  = 0;
	$blocks = false !== strpos( (string) $content, '<!-- wp:' );
	$parts  = preg_split( '/(\n\s*\n)/', (string) $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	$want   = array();
	foreach ( $texts as $t ) {
		$want[ bismika_cue_plain( $t ) ] = true;
	}
	foreach ( $parts as $i => $chunk ) {
		if ( 0 !== $i % 2 || '' === trim( $chunk ) || preg_match( '/^\s*(<h[1-6]\b|<!-- wp:heading)/', $chunk ) ) {
			continue;
		}
		$text = bismika_cue_plain( $chunk );
		if ( ! isset( $want[ $text ] ) || preg_match( '/<(?:ul|ol|blockquote|table|img)\b/', $chunk ) ) {
			continue;
		}
		$text  = rtrim( $text, ':' );
		$title = esc_html( $text );
		$parts[ $i ] = $blocks
			? "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $title . "</h2>\n<!-- /wp:heading -->"
			: '<h2>' . $title . '</h2>';
		$count++;
	}
	return implode( '', $parts );
}
