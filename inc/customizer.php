<?php
/**
 * Bismika Allahuma — Customizer
 *
 * Exposes the key brand variables from td_011 as live-preview Customizer
 * controls so the client can tweak colors without editing CSS.
 *
 * Loaded via functions.php: require BISMIKA_DIR . '/inc/customizer.php';
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'customize_register', 'bismika_customizer_register' );
function bismika_customizer_register( WP_Customize_Manager $wp_customize ) {

    // ── Panel ──────────────────────────────────────────────
    $wp_customize->add_panel( 'bismika_panel', [
        'title'    => __( 'Bismika Theme', 'bismika' ),
        'priority' => 130,
    ] );

    // ── Section: Colors ────────────────────────────────────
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

    // ── Section: Header ────────────────────────────────────
    $wp_customize->add_section( 'bismika_header', [
        'title'    => __( 'Header', 'bismika' ),
        'panel'    => 'bismika_panel',
        'priority' => 20,
    ] );

    $wp_customize->add_setting( 'bismika_show_topbar', [
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'bismika_show_topbar', [
        'type'    => 'checkbox',
        'label'   => __( 'Show top bar', 'bismika' ),
        'section' => 'bismika_header',
    ] );

    $wp_customize->add_setting( 'bismika_branding_bg_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'bismika_branding_bg_image', [
        'type'        => 'url',
        'label'       => __( 'Branding row background image URL', 'bismika' ),
        'description' => __( 'Leave blank for solid dark navy. Original: bg-site.avif', 'bismika' ),
        'section'     => 'bismika_header',
    ] );

    // ── Section: Footer ────────────────────────────────────
    $wp_customize->add_section( 'bismika_footer', [
        'title'    => __( 'Footer', 'bismika' ),
        'panel'    => 'bismika_panel',
        'priority' => 30,
    ] );

    $wp_customize->add_setting( 'bismika_footer_about', [
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'bismika_footer_about', [
        'type'        => 'textarea',
        'label'       => __( 'About text (footer column 2)', 'bismika' ),
        'description' => __( 'Overrides the default about paragraph. HTML allowed.', 'bismika' ),
        'section'     => 'bismika_footer',
    ] );

    $wp_customize->add_setting( 'bismika_copyright_text', [
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'bismika_copyright_text', [
        'type'        => 'textarea',
        'label'       => __( 'Copyright text override', 'bismika' ),
        'description' => __( 'Leave blank to use the auto-generated copyright line.', 'bismika' ),
        'section'     => 'bismika_footer',
    ] );

    // ── Section: Typography ────────────────────────────────
    $wp_customize->add_section( 'bismika_typography', [
        'title'    => __( 'Typography', 'bismika' ),
        'panel'    => 'bismika_panel',
        'priority' => 40,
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
    $body_fs  = absint( get_theme_mod( 'bismika_body_font_size',   '16' ) );
    $post_fs  = absint( get_theme_mod( 'bismika_single_font_size', '17' ) );
    $bg_img   = esc_url( get_theme_mod( 'bismika_branding_bg_image',
        get_stylesheet_directory_uri() . '/assets/images/bg-site.avif' ) );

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
' . ( $bg_img ? '.bismika-branding-row { background-image: url("' . $bg_img . '"); }' : '' ) . '
</style>' . "\n";
}
