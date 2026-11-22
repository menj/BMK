<?php
/**
 * inc/preferred-source.php: "Add as a preferred source" on Google (3.0.17).
 *
 * Google Search lets readers choose preferred sources: a site they choose
 * appears more in their Top Stories, AI Mode and AI Overviews, marked
 * "Preferred" (developers.google.com, "Guide to Preferred Sources").
 *
 * The theme draws its own button (Google's "advanced" method), in the
 * site's colours: a small starred "Google" chip in the share bar under
 * each article's title (3.0.18), a panel after each article, and a pill in
 * the home page's Never Miss a Response section. Each button is a plain link to Google's preferences
 * page for this site (the "deeplink" method), so it works without
 * JavaScript. assets/js/preferred-source.js loads Google's library only when
 * a reader points at or focuses a button (never on page load) and then
 * opens Google's in-page flow on click.
 *
 * Theme Options, General, Google preferred source: on or off, where, and the
 * look of Google's dialog. The site must be listed in Google's source
 * preferences tool (search for it at google.com/preferences/source).
 *
 * @package Bismika_Allahuma
 * @since   3.0.17
 */

defined( 'ABSPATH' ) || exit;

/** The site's address as Google's tool takes it: the host, without www. */
function bismika_gps_host() {
	return preg_replace( '~^www\.~i', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
}

/** Google's preferences page for this site. */
function bismika_gps_url() {
	return 'https://www.google.com/preferences/source?q=' . rawurlencode( bismika_gps_host() );
}

/** Whether the invitation is shown in a place: "share", "article" or "home". */
function bismika_gps_on( $where ) {
	return (bool) bismika_opt( 'bismika_gps_on' ) && (bool) bismika_opt( 'bismika_gps_' . $where );
}

/** The button: a link to Google's page, which the script turns into the in-page flow. */
function bismika_gps_button( $label = '', $class = '' ) {
	$label = '' !== $label ? $label : __( 'Add as a preferred source', 'bismika' );
	return '<a class="bismika-gps__btn ' . esc_attr( $class ) . '" href="' . esc_url( bismika_gps_url() ) . '" target="_blank" rel="noopener" data-bismika-gps>'
		. bismika_icon( 'preferred', 18 ) . '<span>' . esc_html( $label ) . '</span></a>';
}

/** The chip in the share bar under the title: the icon and one word (3.0.18). */
function bismika_gps_chip() {
	/* translators: %s: site name */
	$tip = sprintf( __( 'Add %s as a preferred source on Google', 'bismika' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
	return '<a class="bismika-share__btn bismika-gps__chip" href="' . esc_url( bismika_gps_url() ) . '" target="_blank" rel="noopener" data-bismika-gps aria-label="' . esc_attr( $tip ) . '" title="' . esc_attr( $tip ) . '">'
		. bismika_icon( 'preferred', 15 ) . '<span aria-hidden="true">' . esc_html__( 'Google', 'bismika' ) . '</span></a>';
}

/** The panel after an article. */
function bismika_gps_panel() {
	$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	return '<aside class="bismika-gps" aria-labelledby="bismika-gps-title">'
		. '<div class="bismika-gps__mark" aria-hidden="true">' . bismika_icon( 'preferred', 26 ) . '</div>'
		. '<div class="bismika-gps__text">'
		. '<p class="bismika-gps__kicker">' . esc_html__( 'On Google', 'bismika' ) . '</p>'
		. '<p class="bismika-gps__title" id="bismika-gps-title">' . esc_html__( 'See our responses first in Google Search', 'bismika' ) . '</p>'
		/* translators: %s: site name */
		. '<p class="bismika-gps__desc">' . esc_html( sprintf( __( 'Choose %s as a preferred source, and our articles show up more in your Top Stories.', 'bismika' ), $site ) ) . '</p>'
		. '</div>'
		. bismika_gps_button()
		. '</aside>';
}

/* After the text of an article, before the tags. */
add_filter( 'render_block_core/post-content', static function ( $html, $block ) {
	if ( ! is_singular( 'post' ) || ! bismika_gps_on( 'article' ) || false === strpos( (string) ( $block['attrs']['className'] ?? '' ), 'bismika-prose' ) ) {
		return $html;
	}
	return $html . bismika_gps_panel();
}, 20, 2 );

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! bismika_opt( 'bismika_gps_on' ) || ! ( ( is_singular( 'post' ) && ( bismika_gps_on( 'article' ) || bismika_gps_on( 'share' ) ) ) || ( is_front_page() && bismika_gps_on( 'home' ) ) ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-gps', BISMIKA_URI . '/assets/css/preferred-source.css', array( 'bismika-base' ), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-gps', BISMIKA_URI . '/assets/js/preferred-source.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'bismika-gps', 'bismikaGps', array(
		'theme' => 'dark' === bismika_opt( 'bismika_gps_theme' ) ? 'dark' : 'light',
		'lang'  => substr( (string) get_locale(), 0, 2 ),
	) );
}, 30 );
