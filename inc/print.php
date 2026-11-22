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
 * Theme Options, Articles, Print: one or two columns.
 *
 * @package Bismika_Allahuma
 * @since   3.0.15
 */

defined( 'ABSPATH' ) || exit;

/** Whether this request prints as an article. */
function bismika_print_on() {
	return is_singular( 'post' ) && ! is_admin();
}

/* The running head, first in the page so it prints at the top. */
add_action( 'wp_body_open', static function () {
	if ( ! bismika_print_on() ) {
		return;
	}
	$url = (string) get_permalink();
	printf(
		'<div class="bismika-print-only bismika-print-head" aria-hidden="true"><span class="bismika-print-head__site"><strong>%1$s</strong> %2$s</span><span class="bismika-print-head__url">%3$s</span></div>',
		esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
		esc_html( wp_specialchars_decode( get_bloginfo( 'description' ), ENT_QUOTES ) ),
		esc_html( preg_replace( '~^https?://(www\.)?~', '', untrailingslashit( $url ) ) )
	);
} );

/* "Cite this article", after the notes. */
add_filter( 'the_content', static function ( $html ) {
	if ( ! bismika_print_on() || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	$post   = get_post();
	$writer = function_exists( 'bismika_byline_name' ) ? bismika_byline_name( $post ) : '';
	if ( '' === $writer ) {
		$writer = get_the_author_meta( 'display_name', (int) $post->post_author );
	}
	$cite = sprintf(
		/* translators: 1: writer, 2: title, 3: site name, 4: date, 5: address */
		__( '%1$s, “%2$s”, %3$s, %4$s, %5$s.', 'bismika' ),
		esc_html( $writer ),
		esc_html( wp_strip_all_tags( get_the_title( $post ) ) ),
		'<em>' . esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ) . '</em>',
		esc_html( get_the_date( 'j F Y', $post ) ),
		esc_html( (string) get_permalink( $post ) )
	);
	return $html . '<div class="bismika-print-only bismika-print-cite" aria-hidden="true"><p class="bismika-print-cite__label">' . esc_html__( 'Cite this article', 'bismika' ) . '</p><p>' . $cite . '</p></div>';
}, 1000 );

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! bismika_print_on() ) {
		return;
	}
	wp_enqueue_script( 'bismika-print', BISMIKA_URI . '/assets/js/print.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'bismika-print', 'bismikaPrint', array( 'links' => __( 'Links in this article', 'bismika' ) ) );
	if ( '1' === (string) bismika_opt( 'bismika_print_columns' ) ) {
		wp_add_inline_style( 'bismika-print', '@media print{.bismika-prose{column-count:1 !important}}' );
	}
}, 30 );
