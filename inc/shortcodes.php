<?php
/**
 * inc/shortcodes.php: editorial shortcodes kept for older content, and the
 * [bismika_ad] shortcode that templates use to place fixed ad slots.
 *
 * @package Bismika_Allahuma
 * @since   2.4.1
 * @since   3.0.0 Moved from functions.php; [bismika_ad] added.
 */

defined( 'ABSPATH' ) || exit;

/* ─────────────────────────────────────────────────────────────
   PULLQUOTE SHORTCODE
   Usage: [pullquote]Text here[/pullquote]
          [pullquote align="left"]Float left[/pullquote]
          [pullquote align="right" cite="Author"]With citation[/pullquote]
   @since 2.4.1
   ───────────────────────────────────────────────────────────── */
add_shortcode( 'pullquote', function( $atts, $content = '' ) {
    $atts = shortcode_atts( [
        'align' => '',
        'cite'  => '',
    ], $atts, 'pullquote' );

    $class = 'bismika-pullquote';
    if ( in_array( $atts['align'], [ 'left', 'right' ], true ) ) {
        $class .= ' bismika-pullquote--' . $atts['align'];
    }

    $html  = '<figure class="' . esc_attr( $class ) . '">';
    $html .= '<blockquote><p>' . wp_kses_post( $content ) . '</p></blockquote>';
    if ( $atts['cite'] ) {
        $html .= '<figcaption>' . esc_html( $atts['cite'] ) . '</figcaption>';
    }
    $html .= '</figure>';

    return $html;
} );

/* ─────────────────────────────────────────────────────────────
   POLEMICAL BLOCKQUOTE SHORTCODE
   Marks adversarial or disputed citations for the reader.
   Renders with red left border, monospace type, warm background.
   Mirrors the Gutenberg "blockquote-polemical" Additional CSS
   Class so editors can use whichever method they prefer.

   Usage:
     [polemical]The claim being cited or refuted.[/polemical]
     [polemical cite="Polemicist, Polemic Title (2019)" source="https://example.com"]Text[/polemical]

   The [blockquote-polemical] tag is registered as an alias.

   @since 2.4.2
   ───────────────────────────────────────────────────────────── */
$bismika_polemical_cb = function( $atts, $content = '' ) {
    $atts = shortcode_atts( [
        'cite'   => '',   // Author / title of the source being cited
        'source' => '',   // Optional URL to the original source
    ], $atts, 'polemical' );

    $html  = '<figure class="bismika-polemical">';
    $html .= '<blockquote class="blockquote-polemical">';
    $html .= wp_kses_post( do_shortcode( $content ) );
    $html .= '</blockquote>';

    if ( $atts['cite'] || $atts['source'] ) {
        $html .= '<figcaption class="bismika-polemical-cite">';
        if ( $atts['source'] ) {
            $html .= '<a href="' . esc_url( $atts['source'] ) . '" target="_blank" rel="noopener noreferrer nofollow">';
            $html .= esc_html( $atts['cite'] ?: $atts['source'] );
            $html .= '</a>';
        } else {
            $html .= esc_html( $atts['cite'] );
        }
        $html .= '</figcaption>';
    }

    $html .= '</figure>';
    return $html;
};
add_shortcode( 'polemical',            $bismika_polemical_cb );
add_shortcode( 'blockquote-polemical', $bismika_polemical_cb );  // alias

/*
 * Fixed ad slot for templates and patterns.
 * Usage: [bismika_ad slot="home"] (home, after_content, archive).
 * after_content renders only when no in-article ad was placed, so short
 * articles carry one ad at the end and long ones carry theirs inside.
 * @since 3.0.0
 */
add_shortcode( 'bismika_ad', function ( $atts ) {
	$atts = shortcode_atts( array( 'slot' => 'home' ), $atts, 'bismika_ad' );
	$slot = sanitize_key( $atts['slot'] );
	if ( ! function_exists( 'bismika_get_ad' ) ) {
		return '';
	}
	/* Inside article text the ad is placed directly. */
	if ( doing_filter( 'the_content' ) ) {
		return bismika_get_ad( $slot );
	}
	/* In templates WordPress runs shortcodes before it renders the blocks,
	 * so leave a marker and decide once the article itself has rendered. */
	return '<!--bismika-ad:' . $slot . '-->';
} );

add_filter( 'render_block_core/shortcode', function ( $html ) {
	if ( false === strpos( $html, '<!--bismika-ad:' ) ) {
		return $html;
	}
	return preg_replace_callback( '/<!--bismika-ad:([a-z_]+)-->/', function ( $m ) {
		if ( 'after_content' === $m[1] && ! empty( $GLOBALS['bismika_incontent_ads_placed'] ) ) {
			return '';
		}
		return bismika_get_ad( $m[1] );
	}, $html );
} );
