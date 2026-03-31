<?php
/**
 * inc/assets.php — Enqueue styles, scripts, and inject @font-face declarations.
 *
 * This file handles all front-end asset loading:
 *   1. Parent (TT25) stylesheet
 *   2. Child theme main.css
 *   3. @font-face declarations for bundled fonts (Bell MT, Adobe Arabic)
 *   4. Logo transparency inline styles (prevents TT25 white bg)
 *   5. Theme JavaScript (sticky header, mobile nav, etc.)
 *   6. Infinite Scroll + imagesLoaded (conditional — archive pages only)
 *   7. Comment reply script
 *   8. Editor styles for block editor
 *
 * Fonts are bundled in /assets/fonts/ — no CDN or uploads dependency.
 * Files: bell-mt.woff, bell-mt-grassetto.woff, adobe-arabic-regular.woff
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.4.1 Added wp_dequeue_style for TT25 global styles
 * @since   1.5.1 Full annotation pass
 */

if ( ! defined( 'ABSPATH' ) ) exit;


/*
 * Font preloading — tells the browser to start fetching bundled fonts
 * immediately, before it parses the inline @font-face declarations.
 * Cuts ~200–400ms from first text paint on cold loads.
 *
 * @since 1.5.7 Replaced dead Google Fonts preconnect with local preloads
 */
add_action( 'wp_head', 'bismika_preload_fonts', 1 );
function bismika_preload_fonts() {
    $f = BISMIKA_URI . '/assets/fonts';
    echo '<link rel="preload" href="' . esc_url( $f . '/bell-mt.woff' ) . '" as="font" type="font/woff" crossorigin>' . "\n";
    echo '<link rel="preload" href="' . esc_url( $f . '/bell-mt-grassetto.woff' ) . '" as="font" type="font/woff" crossorigin>' . "\n";
    echo '<link rel="preload" href="' . esc_url( $f . '/adobe-arabic-regular.woff' ) . '" as="font" type="font/woff" crossorigin>' . "\n";
}

add_action( 'wp_enqueue_scripts', 'bismika_enqueue_assets' );
function bismika_enqueue_assets() {

    /* ── Dequeue TT25 global styles ─────────────────────────────
     * TT25 injects wp-global-styles and global-styles which override
     * our CSS variables and font declarations. Removing them ensures
     * our main.css has full control over the front-end appearance.
     * Added in v1.4.1 to fix style leakage issues.
     */
    wp_dequeue_style( 'wp-global-styles' );
    wp_dequeue_style( 'global-styles' );

    /* ── Parent theme stylesheet ──────────────────────────────── */
    wp_enqueue_style(
        'twentytwentyfive-style',
        get_template_directory_uri() . '/style.css',
        [],
        wp_get_theme( 'twentytwentyfive' )->get( 'Version' )
    );

    /* ── Child theme main stylesheet ──────────────────────────── */
    wp_enqueue_style(
        'bismika-style',
        BISMIKA_URI . '/assets/css/main.css',
        [ 'twentytwentyfive-style' ],
        BISMIKA_VERSION
    );

    /* ── Inline: Logo transparency overrides ──────────────────
     * TT25/WP Core sometimes adds white backgrounds to logo wrappers.
     * This inline style beats block library CSS due to specificity.
     */
    wp_add_inline_style( 'bismika-style',
        '.bismika-logo,.bismika-logo *,.bismika-footer-logo,.bismika-footer-logo img{' .
        'background:transparent!important;background-color:transparent!important;' .
        'border:none!important;box-shadow:none!important;}' .
        '.bismika-logo-img{height:110px;width:auto;object-fit:contain;display:block;}'
    );

    /* ── Inline: @font-face declarations ──────────────────────
     * Injected inline so URLs resolve via get_stylesheet_directory_uri().
     * Fonts live in /assets/fonts/ — bundled inside the theme, no CDN.
     * font-display: swap ensures text remains visible during font load.
     */
    $f = BISMIKA_URI . '/assets/fonts';
    wp_add_inline_style( 'bismika-style',
        "@font-face{font-family:\"Bell MT\";src:url(\"{$f}/bell-mt.woff\")format(\"woff\");font-weight:400;font-style:normal;font-display:swap;}" .
        "@font-face{font-family:\"Bell MT\";src:url(\"{$f}/bell-mt-grassetto.woff\")format(\"woff\");font-weight:700;font-style:normal;font-display:swap;}" .
        "@font-face{font-family:\"Adobe Arabic Regular\";src:url(\"{$f}/adobe-arabic-regular.woff\")format(\"woff\");font-weight:400;font-style:normal;font-display:swap;}"
    );

    /* ── Main theme JavaScript ────────────────────────────────
     * Handles: sticky header, mobile nav toggle, outside-click
     * handlers, category-into-meta-row DOM transform.
     * Loaded in footer (last param = true).
     */
    wp_enqueue_script( 'bismika-theme', BISMIKA_URI . '/assets/js/theme.js', [], BISMIKA_VERSION, true );

    /* ── Print stylesheet ─────────────────────────────────────
     * Optimized for scholarly article printing.
     * Only loads for print media, saves bandwidth on screen views.
     */
    wp_enqueue_style(
        'bismika-print',
        BISMIKA_URI . '/assets/css/print.css',
        [],
        BISMIKA_VERSION,
        'print'
    );

    /* ── Infinite Scroll + imagesLoaded (conditional) ─────────
     * Only enqueued when:
     *   1. Infinite scroll is enabled in Theme Options
     *   2. Current page is an archive, search, front page, or posts index
     * Both libraries are bundled (no CDN dependency).
     */
    if ( bismika_opt( 'bismika_infinite_scroll' ) && ( is_archive() || is_search() || is_front_page() || is_home() ) ) {
        wp_enqueue_script(
            'bismika-imagesloaded',
            BISMIKA_URI . '/assets/js/imagesloaded.min.js',
            [],
            '5.0.0',
            true
        );
        wp_enqueue_script(
            'bismika-infinitescroll',
            BISMIKA_URI . '/assets/js/infinite-scroll.min.js',
            [],
            '5.0.0',
            true
        );
        wp_enqueue_script(
            'bismika-scroll',
            BISMIKA_URI . '/assets/js/bismika-scroll.js',
            [ 'bismika-imagesloaded', 'bismika-infinitescroll' ],
            BISMIKA_VERSION,
            true
        );
    }

    /* ── Comment reply script ─────────────────────────────────
     * WordPress core script for threaded comment reply forms.
     * Only loaded when comments are open and threading is enabled.
     */
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}

/* ── Editor styles ─────────────────────────────────────────────
 * Load main.css in the block editor so content styling matches
 * the front-end appearance while editing posts/pages.
 */
add_action( 'enqueue_block_editor_assets', function() {
    wp_enqueue_style( 'bismika-editor', BISMIKA_URI . '/assets/css/main.css', [], BISMIKA_VERSION );
} );
