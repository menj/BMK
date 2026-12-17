<?php
/**
 * inc/print.php: an article printed like a journal article (3.0.15).
 *
 * The page itself does the work in assets/css/print.css. This adds the
 * parts only paper needs, hidden on screen:
 *   - a running head: the site's name and tagline, and the article's
 *     address;
 *   - at the end, "Cite this article" with the writer, title, site, date
 *     and address;
 *   - assets/js/print.js, which numbers the links in the text and lists
 *     their addresses at the end (as a journal lists its references), and
 *     loads every picture before the page is printed.
 * 3.0.336: one column, in the house journal format (see below).
 *
 * @package Bismika_Allahuma
 * @since   3.0.15
 */

defined( 'ABSPATH' ) || exit;

/** Whether this request prints as an article. */
function bismika_print_on() {
	return is_singular( 'post' ) && ! is_admin();
}

/*
 * 3.0.336: the house journal format (the owner's monograph rules, adapted to
 * the web). A title page: subject, title and subtitle, a short rule, the
 * writer, the site, a control line with the dates and the citation style.
 * Then the abstract with a keywords line, the text in one column with
 * numbered sections, and the notes, links, "Cite this article" and, for the
 * owner's articles, "About the Author". The running header carries the
 * title only and the folio sits at the foot; both are left off the title page.
 */

/** The writer's name as the byline gives it. */
function bismika_print_writer( $post ) {
	$writer = function_exists( 'bismika_byline_name' ) ? bismika_byline_name( $post ) : '';
	return '' !== $writer ? $writer : (string) get_the_author_meta( 'display_name', (int) $post->post_author );
}

/* The title page's lower half and the keywords, first in the text: print.js moves them into place. */
add_filter( 'the_content', static function ( $html ) {
	if ( ! bismika_print_on() || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	$post    = get_post();
	$writer  = bismika_print_writer( $post );
	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$url     = preg_replace( '~^https?://(www\.)?~', '', untrailingslashit( (string) get_permalink( $post ) ) );
	$control = array( sprintf( /* translators: %s: date */ __( 'Published %s', 'bismika' ), get_the_date( 'j F Y', $post ) ) );
	if ( get_the_modified_date( 'Ymd', $post ) > get_the_date( 'Ymd', $post ) ) {
		$control[] = sprintf( /* translators: %s: date */ __( 'Revised %s', 'bismika' ), get_the_modified_date( 'j F Y', $post ) );
	}
	$control[] = __( 'Citation style: MLA (notes)', 'bismika' );
	$front     = '<div class="bismika-print-only bismika-print-front" aria-hidden="true">'
		. '<p class="bismika-print-front__author">' . esc_html( $writer ) . '</p>'
		. '<p class="bismika-print-front__site"><em>' . esc_html( $site ) . '</em> · ' . esc_html( $url ) . '</p>'
		. '<p class="bismika-print-front__control">' . esc_html( implode( '  ·  ', $control ) ) . '</p>'
		. '</div>';
	$keys = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $post->ID, 'rank_math_focus_keyword', true ) ) ) );
	if ( $keys ) {
		$front .= '<p class="bismika-print-only bismika-print-keywords" aria-hidden="true"><span class="bismika-print-keywords__label">' . esc_html__( 'Keywords', 'bismika' ) . '</span> <em>' . esc_html( implode( '; ', array_unique( array_map( 'mb_strtolower', $keys ) ) ) ) . '</em></p>';
	}
	return $front . $html;
}, 999 );

/* The running header: the article's title without its subtitle, on every page but the first. */
add_action( 'wp_head', static function () {
	if ( ! bismika_print_on() ) {
		return;
	}
	$title = wp_strip_all_tags( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
	$title = (string) preg_replace( '~\s*:\s.*$~u', '', $title );
	$title = str_replace( array( '\\', '"', '<', '>' ), array( '\\\\', '\\"', '', '' ), $title );
	echo '<style media="print">@page{@top-center{content:"' . $title . '"}}@page :first{@top-center{content:none}@bottom-center{content:none}}</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- quotes, backslashes and angle brackets are taken out above.
}, 99 );

/**
 * The writers in MLA order: the first surname first, a second as written
 * ("Ibrahimi, Halil, and Mohd Elfie Nieshaem Juferi"), three or more as
 * "et al.". A team or a reader's name stays as it is.
 *
 * @param string $writer Byline, with writers joined by "&" or "and".
 * @return string
 */
function bismika_print_mla_writers( $writer ) {
	$names = array_values( array_filter( array_map( 'trim', preg_split( '/\s*(?:&|\band\b)\s*/u', trim( $writer ) ) ) ) );
	if ( ! $names ) {
		return $writer;
	}
	$first = $names[0];
	$parts = explode( ' ', $first );
	if ( count( $parts ) > 1 && false === stripos( $first, 'team' ) && false === stripos( $first, 'reader' ) ) {
		$last  = array_pop( $parts );
		$first = $last . ', ' . implode( ' ', $parts );
	}
	if ( 1 === count( $names ) ) {
		return rtrim( $first, '.' );
	}
	if ( 2 === count( $names ) ) {
		return $first . ', and ' . rtrim( $names[1], '.' );
	}
	return $first . ', et al';
}

/* "Cite this article", after the notes. */
add_filter( 'the_content', static function ( $html ) {
	if ( ! bismika_print_on() || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	$post   = get_post();
	$writer = bismika_print_writer( $post );
	$mla    = bismika_print_mla_writers( $writer );
	/* MLA: quotation marks inside the title turn single; a title ending in ? or ! takes no period. */
	$title  = wp_specialchars_decode( html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' ), ENT_QUOTES );
	$title  = strtr( $title, array( '“' => '‘', '”' => '’' ) );
	$stop   = preg_match( '/[?!.]$/u', $title ) ? '' : '.';
	$cite   = sprintf(
		/* translators: 1: writer, surname first, 2: title, 3: stop after the title, 4: site name, 5: date, 6: address (MLA) */
		__( '%1$s. “%2$s%3$s” %4$s, %5$s, %6$s.', 'bismika' ),
		esc_html( $mla ),
		esc_html( $title ),
		$stop,
		'<em>' . esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ) . '</em>',
		esc_html( get_the_date( 'j M. Y', $post ) ),
		esc_html( preg_replace( '~^https?://(www\.)?~', '', untrailingslashit( (string) get_permalink( $post ) ) ) )
	);
	$about = '';
	/* About the Author, for the owner's own articles (monograph rules). */
	if ( false !== strpos( $writer, 'Mohd Elfie Nieshaem Juferi' ) ) {
		$about = '<div class="bismika-print-only bismika-print-cite bismika-print-about" aria-hidden="true"><p class="bismika-print-cite__label">' . esc_html__( 'About the Author', 'bismika' ) . '</p><p>' . esc_html__( 'Mohd Elfie Nieshaem Juferi is The Muslim Apologist and the author of the monograph', 'bismika' ) . ' <em>Paulus Perosak Risalah Al-Masih</em> (Langgam Fikir, 2025).</p></div>';
	}
	return $html . '<div class="bismika-print-only bismika-print-cite" aria-hidden="true"><p class="bismika-print-cite__label">' . esc_html__( 'Cite this article', 'bismika' ) . '</p><p>' . $cite . '</p></div>' . $about;
}, 1000 );

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! bismika_print_on() ) {
		return;
	}
	wp_enqueue_script( 'bismika-print', BISMIKA_URI . '/assets/js/print.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'bismika-print', 'bismikaPrint', array( 'links' => __( 'Links in this article', 'bismika' ) ) );
}, 30 );
