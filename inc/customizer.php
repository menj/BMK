<?php
/**
 * Bismika Allahuma — Customizer
 *
 * Intentionally minimal. The Customizer is limited to two things that
 * genuinely benefit from live preview — brand colours and font sizes.
 * All other theme settings live in Theme Options (Appearance → Theme Options).
 *
 * Loaded via functions.php: require BISMIKA_DIR . '/inc/customizer.php';
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   2.6.1 Stripped Header and Footer sections — those settings belong
 *                in Theme Options, not the Customizer.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'customize_register', 'bismika_customizer_register' );
function bismika_customizer_register( WP_Customize_Manager $wp_customize ) {

    // ── Panel ──────────────────────────────────────────────
    $wp_customize->add_panel( 'bismika_panel', [
        'title'    => __( 'Bismika Theme', 'bismika' ),
        'priority' => 130,
    ] );

    // ── Section: Brand Colors ──────────────────────────────
    // Live-preview via postMessage — CSS variables are updated
    // instantly in customizer-preview.js without a page reload.
    $wp_customize->add_section( 'bismika_colors', [
        'title'    => __( 'Brand Colors', 'bismika' ),
        'panel'    => 'bismika_panel',
        'priority' => 10,
    ] );

    $color_settings = [
        'bismika_color_primary'  => [ '#4267b2', __( 'Primary blue (links, nav, buttons, category labels)', 'bismika' ) ],
        'bismika_color_dark'     => [ '#15274c', __( 'Dark navy (header, headings, footer bar)', 'bismika' ) ],
        'bismika_color_light_bg' => [ '#f0f3f9', __( 'Light background (nav row, section backgrounds)', 'bismika' ) ],
        'bismika_color_text'     => [ '#5d6983', __( 'Body text', 'bismika' ) ],
        'bismika_color_border'   => [ '#dce3f1', __( 'Borders and separators', 'bismika' ) ],
    ];

    foreach ( $color_settings as $id => [ $default, $label ] ) {
        $wp_customize->add_setting( $id, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ] );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, [
            'label'   => $label,
            'section' => 'bismika_colors',
        ] ) );
    }

    // ── Section: Typography ────────────────────────────────
    // Live-preview via postMessage — font sizes update instantly.
    $wp_customize->add_section( 'bismika_typography', [
        'title'    => __( 'Typography', 'bismika' ),
        'panel'    => 'bismika_panel',
        'priority' => 20,
    ] );

    $wp_customize->add_setting( 'bismika_body_font_size', [
        'default'           => '16',
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'bismika_body_font_size', [
        'type'        => 'number',
        'label'       => __( 'Body font size (px)', 'bismika' ),
        'section'     => 'bismika_typography',
        'input_attrs' => [ 'min' => 12, 'max' => 24, 'step' => 1 ],
    ] );

    $wp_customize->add_setting( 'bismika_single_font_size', [
        'default'           => '17',
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'bismika_single_font_size', [
        'type'        => 'number',
        'label'       => __( 'Single post content font size (px)', 'bismika' ),
        'section'     => 'bismika_typography',
        'input_attrs' => [ 'min' => 14, 'max' => 22, 'step' => 1 ],
    ] );
}

// ── Live-preview postMessage JS ────────────────────────────
add_action( 'customize_preview_init', 'bismika_customizer_preview_js' );
function bismika_customizer_preview_js() {
    wp_enqueue_script(
        'bismika-customizer-preview',
        BISMIKA_URI . '/assets/js/customizer-preview.js',
        [ 'customize-preview' ],
        BISMIKA_VERSION,
        true
    );
}

// ── Output CSS variables driven by Customizer values ───────
add_action( 'wp_head', 'bismika_customizer_css', 99 );
function bismika_customizer_css() {
    $primary  = get_theme_mod( 'bismika_color_primary',  '#4267b2' );
    $dark     = get_theme_mod( 'bismika_color_dark',     '#15274c' );
    $light_bg = get_theme_mod( 'bismika_color_light_bg', '#f0f3f9' );
    $text     = get_theme_mod( 'bismika_color_text',     '#5d6983' );
    $border   = get_theme_mod( 'bismika_color_border',   '#dce3f1' );
    $body_fs  = max( 12, min( 24, absint( get_theme_mod( 'bismika_body_font_size',   '16' ) ) ) );
    $post_fs  = max( 14, min( 22, absint( get_theme_mod( 'bismika_single_font_size', '17' ) ) ) );

    echo '<style id="bismika-customizer-css">
:root {
    --bm-primary:   ' . sanitize_hex_color( $primary )  . ';
    --bm-dark:      ' . sanitize_hex_color( $dark )      . ';
    --bm-light-bg:  ' . sanitize_hex_color( $light_bg )  . ';
    --bm-text:      ' . sanitize_hex_color( $text )      . ';
    --bm-border:    ' . sanitize_hex_color( $border )    . ';
}
body { font-size: ' . $body_fs . 'px; }
.bismika-single-content { font-size: ' . $post_fs . 'px; }
</style>' . "\n";
}

/*
 * Sync Customizer brand colours into the theme.json palette, so the block
 * editor's colour picker and the front-end preset classes
 * (.has-bismika-accent-color etc.) follow whatever is set under
 * Appearance → Customize → Bismika Theme → Brand Colors.
 * @since 2.15.0
 */
add_filter( 'wp_theme_json_data_theme', 'bismika_sync_palette_with_customizer' );
function bismika_sync_palette_with_customizer( $theme_json ) {
    $map = [
        'bismika-accent' => [ 'bismika_color_primary',  '#4267b2', __( 'Accent blue', 'bismika' ) ],
        'bismika-dark'   => [ 'bismika_color_dark',     '#15274c', __( 'Dark navy', 'bismika' ) ],
        'bismika-light'  => [ 'bismika_color_light_bg', '#f0f3f9', __( 'Light', 'bismika' ) ],
        'bismika-text'   => [ 'bismika_color_text',     '#5d6983', __( 'Body text', 'bismika' ) ],
    ];
    $palette = [];
    foreach ( $map as $slug => [ $mod, $default, $name ] ) {
        $color     = sanitize_hex_color( get_theme_mod( $mod, $default ) ) ?: $default;
        $palette[] = [ 'slug' => $slug, 'name' => $name, 'color' => $color ];
    }
    $palette[] = [ 'slug' => 'bismika-white', 'name' => __( 'White', 'bismika' ),       'color' => '#ffffff' ];
    $palette[] = [ 'slug' => 'bismika-red',   'name' => __( 'Polemic red', 'bismika' ), 'color' => '#be1622' ];

    return $theme_json->update_with( [
        'version'  => 3,
        'settings' => [ 'color' => [ 'palette' => $palette ] ],
    ] );
}
