<?php
/**
 * inc/site-setup/faq-blocks.php: plain FAQ sections become Rank Math FAQ blocks (3.0.170).
 *
 * Many of the site's own articles end with a heading "Frequently asked
 * questions" followed by paragraphs written as
 * "<p><strong>Question?</strong> Answer</p>". Rank Math reads only its own
 * FAQ block for the FAQPage schema, and the theme's accordion
 * (inc/faq-accordion.php) styles only that block, so these sections showed
 * as plain text. This turns each run of such paragraphs after the heading
 * into one rank-math/faq-block with the same words. Paragraphs that are not
 * a bold question followed by its answer end the run and stay as they are.
 *
 * @package Bismika_Allahuma
 * @since   3.0.170
 */

defined( 'ABSPATH' ) || exit;

/**
 * Converts the plain FAQ section(s) of a post's content.
 *
 * @param string $content Post content (block markup).
 * @param string $slug    Post slug, used for the question ids.
 * @return string The content, unchanged when there is nothing to convert.
 */
function bismika_faq_to_block( $content, $slug ) {
	$content = (string) $content;
	if ( false !== strpos( $content, 'wp:rank-math/faq-block' ) ) {
		return $content;
	}
	$head = '~(<!-- wp:heading[^>]*-->\s*<h([23])[^>]*>\s*(?:Frequently[- ]asked questions|Questions and answers|Common questions)\s*</h\2>\s*<!-- /wp:heading -->\s*)~iu';
	if ( ! preg_match( $head, $content, $m, PREG_OFFSET_CAPTURE ) ) {
		return $content;
	}
	$start = $m[0][1] + strlen( $m[0][0] );
	$para  = '~\G<!-- wp:paragraph(?: \{[^>]*\})? -->\s*<p>\s*<strong>(.+?)</strong>\s*(.+?)</p>\s*<!-- /wp:paragraph -->\s*~su';
	$pos   = $start;
	$items = array();
	while ( preg_match( $para, $content, $p, 0, $pos ) ) {
		$q = trim( wp_strip_all_tags( $p[1] ) );
		$a = trim( $p[2] );
		if ( '' === $q || '' === $a || ! preg_match( '~\?\s*$~u', $q ) ) {
			break;
		}
		$items[] = array( html_entity_decode( $q, ENT_QUOTES | ENT_HTML5, 'UTF-8' ), $a );
		$pos    += strlen( $p[0] );
	}
	if ( count( $items ) < 2 ) {
		return $content;
	}
	$base  = 'faq-question-' . sanitize_title( $slug );
	$attrs = array();
	$html  = '';
	foreach ( $items as $i => $it ) {
		$id      = $base . '-' . ( $i + 1 );
		$attrs[] = array(
			'id'      => $id,
			'title'   => $it[0],
			'content' => $it[1],
			'visible' => true,
		);
		$html .= '<div id="' . esc_attr( $id ) . '" class="rank-math-faq-item"><h3 class="rank-math-question">' . esc_html( $it[0] ) . '</h3><div class="rank-math-answer">' . $it[1] . '</div></div>';
	}
	$block = '<!-- wp:rank-math/faq-block ' . wp_json_encode( array( 'questions' => $attrs ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . " -->\n"
		. '<div class="wp-block-rank-math-faq-block">' . $html . "</div>\n<!-- /wp:rank-math/faq-block -->\n\n";
	return substr( $content, 0, $start ) . $block . substr( $content, $pos );
}
