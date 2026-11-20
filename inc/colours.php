<?php
/**
 * inc/colours.php: colour schemes.
 *
 * Theme Options, Colours and Type, offers named schemes and four custom
 * colours (accent, navy, light band, body text). The chosen values are
 * written into the theme.json palette, so every block, pattern and
 * stylesheet that uses var(--wp--preset--color--bismika-*) follows them.
 * Shades the design needs (surface, border, link, footer band) are
 * derived from the accent and navy so a scheme stays coherent.
 *
 * The 2.x Customizer keys (bismika_color_primary, bismika_color_dark,
 * bismika_color_light_bg, bismika_color_text) are kept, so colours set
 * before 3.0.0 carry over.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Named schemes: accent, navy, light band, body text, donate red.
 *
 * @return array<string, array>
 */
function bismika_colour_schemes() {
	return array(
		'classic'  => array( 'label' => __( 'Bismika blue (original)', 'bismika' ), 'accent' => '#4267b2', 'dark' => '#15274c', 'light' => '#f0f3f9', 'text' => '#4a5570', 'red' => '#c62828' ),
		'emerald'  => array( 'label' => __( 'Emerald', 'bismika' ), 'accent' => '#1f7a5a', 'dark' => '#0f3328', 'light' => '#eef6f2', 'text' => '#43544d', 'red' => '#b3261e' ),
		'burgundy' => array( 'label' => __( 'Burgundy', 'bismika' ), 'accent' => '#8c2f39', 'dark' => '#3a1218', 'light' => '#f8f0f1', 'text' => '#5a4a4d', 'red' => '#b3261e' ),
		'slate'    => array( 'label' => __( 'Slate', 'bismika' ), 'accent' => '#3d5a80', 'dark' => '#1b263b', 'light' => '#f1f4f8', 'text' => '#4d5566', 'red' => '#c62828' ),
		'custom'   => array( 'label' => __( 'Custom (use the colours below)', 'bismika' ) ),
	);
}

/** Mix two hex colours. $weight is the share of $a (0 to 1). */
function bismika_mix( $a, $b, $weight ) {
	$a = sanitize_hex_color( $a ) ?: '#000000';
	$b = sanitize_hex_color( $b ) ?: '#ffffff';
	$out = '#';
	for ( $i = 1; $i <= 5; $i += 2 ) {
		$va   = hexdec( substr( $a, $i, 2 ) );
		$vb   = hexdec( substr( $b, $i, 2 ) );
		$out .= str_pad( dechex( (int) round( $va * $weight + $vb * ( 1 - $weight ) ) ), 2, '0', STR_PAD_LEFT );
	}
	return $out;
}

/**
 * The active colours.
 *
 * @return array{accent:string,dark:string,light:string,text:string,red:string}
 */
function bismika_colours() {
	$schemes = bismika_colour_schemes();
	$scheme  = (string) get_theme_mod( 'bismika_color_scheme', 'classic' );
	if ( 'custom' === $scheme || ! isset( $schemes[ $scheme ] ) ) {
		$base = $schemes['classic'];
		return array(
			'accent' => sanitize_hex_color( get_theme_mod( 'bismika_color_primary', $base['accent'] ) ) ?: $base['accent'],
			'dark'   => sanitize_hex_color( get_theme_mod( 'bismika_color_dark', $base['dark'] ) ) ?: $base['dark'],
			'light'  => sanitize_hex_color( get_theme_mod( 'bismika_color_light_bg', $base['light'] ) ) ?: $base['light'],
			'text'   => sanitize_hex_color( get_theme_mod( 'bismika_color_text', $base['text'] ) ) ?: $base['text'],
			'red'    => sanitize_hex_color( get_theme_mod( 'bismika_color_donate', $base['red'] ) ) ?: $base['red'],
		);
	}
	$s = $schemes[ $scheme ];
	return array( 'accent' => $s['accent'], 'dark' => $s['dark'], 'light' => $s['light'], 'text' => $s['text'], 'red' => $s['red'] );
}

add_filter( 'wp_theme_json_data_theme', 'bismika_sync_palette' );
function bismika_sync_palette( $theme_json ) {
	$c = bismika_colours();
	if ( '#4267b2' === $c['accent'] && '#15274c' === $c['dark'] && '#f0f3f9' === $c['light'] && '#4a5570' === $c['text'] && '#c62828' === $c['red'] ) {
		return $theme_json; // theme.json already holds the original scheme.
	}
	$palette = array(
		array( 'slug' => 'bismika-accent', 'name' => __( 'Accent', 'bismika' ), 'color' => $c['accent'] ),
		array( 'slug' => 'bismika-dark', 'name' => __( 'Navy', 'bismika' ), 'color' => $c['dark'] ),
		array( 'slug' => 'bismika-light', 'name' => __( 'Light band', 'bismika' ), 'color' => $c['light'] ),
		array( 'slug' => 'bismika-surface', 'name' => __( 'Pale surface', 'bismika' ), 'color' => bismika_mix( $c['accent'], '#ffffff', 0.13 ) ),
		array( 'slug' => 'bismika-border', 'name' => __( 'Border', 'bismika' ), 'color' => bismika_mix( $c['accent'], '#ffffff', 0.18 ) ),
		array( 'slug' => 'bismika-ink', 'name' => __( 'Ink', 'bismika' ), 'color' => bismika_mix( $c['dark'], '#1f2a44', 0.5 ) ),
		array( 'slug' => 'bismika-text', 'name' => __( 'Muted text', 'bismika' ), 'color' => $c['text'] ),
		array( 'slug' => 'bismika-meta', 'name' => __( 'Meta text', 'bismika' ), 'color' => bismika_mix( $c['text'], '#ffffff', 0.85 ) ),
		array( 'slug' => 'bismika-link', 'name' => __( 'Link and kicker', 'bismika' ), 'color' => bismika_mix( $c['accent'], $c['dark'], 0.55 ) ),
		array( 'slug' => 'bismika-footer', 'name' => __( 'Footer band', 'bismika' ), 'color' => bismika_mix( $c['accent'], $c['dark'], 0.75 ) ),
		array( 'slug' => 'bismika-red', 'name' => __( 'Donate red', 'bismika' ), 'color' => $c['red'] ),
		array( 'slug' => 'bismika-gold', 'name' => __( 'Finial gold', 'bismika' ), 'color' => '#b8913a' ),
		array( 'slug' => 'bismika-ivory', 'name' => __( 'Lime-wash ivory', 'bismika' ), 'color' => '#fbf9f3' ),
		array( 'slug' => 'bismika-terracotta', 'name' => __( 'Roof terracotta', 'bismika' ), 'color' => '#a9482a' ),
		array( 'slug' => 'bismika-white', 'name' => __( 'White', 'bismika' ), 'color' => '#ffffff' ),
	);
	return $theme_json->update_with( array(
		'version'  => 3,
		'settings' => array( 'color' => array( 'palette' => $palette ) ),
	) );
}

/* theme.json data is cached; clear it when colours change. */
add_action( 'customize_save_after', 'bismika_flush_theme_json_cache' );
add_action( 'bismika_options_saved', 'bismika_flush_theme_json_cache' );
function bismika_flush_theme_json_cache() {
	if ( function_exists( 'wp_clean_theme_json_cache' ) ) {
		wp_clean_theme_json_cache();
	}
}
