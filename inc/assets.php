<?php
/**
 * inc/assets.php — Enqueue styles, scripts, and inject @font-face declarations.
 *
 * This file handles all front-end asset loading:
 *   1. TT25 integration (global styles filter, late block-style hoisting)
 *   2. Child theme main.css (after the parent's own stylesheet)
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
 * @since   2.15.0 Plays with TT25 instead of dequeuing its global styles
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
    // Adobe Arabic preload intentionally omitted — the @font-face unicode-range descriptor
    // (U+0600-06FF etc.) tells the browser to download this 152KB font only when a page
    // contains Arabic characters. An unconditional preload would force the download on
    // every page regardless, completely defeating the purpose of unicode-range.
    // Montserrat — self-hosted, Latin subset, weights 400/700
    echo '<link rel="preload" href="' . esc_url( $f . '/montserrat-regular.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    echo '<link rel="preload" href="' . esc_url( $f . '/montserrat-bold.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}

/*
 * Resource hints — preconnect to external domains for faster third-party requests
 * Improves LCP by establishing connections early
 */
add_action( 'wp_head', 'bismika_resource_hints', 2 );
function bismika_resource_hints() {
    // dns-prefetch for WordPress.org update checks (admin-only benefit, minimal cost).
    echo '<link rel="dns-prefetch" href="//wordpress.org">' . "\n";
    // Note: social share domains (x.com, facebook.com, reddit.com) removed — dns-prefetch
    // on navigation link targets has no measurable benefit and adds three unnecessary DNS
    // lookups to every page load regardless of whether the user shares anything.
}

/*
 * ── Twenty Twenty-Five integration ───────────────────────────
 * This is a classic (PHP-template) child of a block parent. Rather than
 * dequeuing the parent's global styles wholesale — which also dropped the
 * block-editor presets (colours, font sizes), core layout rules
 * (.is-layout-flex etc.), Customizer "Additional CSS" (merged into
 * global-styles for block-parent themes) and anything plugins attach to the
 * `global-styles` handle — we keep WordPress's pipeline intact and only
 * remove the parent's *visual* element/block styling. Root-level values are
 * set to the brand in theme.json.
 *
 * @since 2.15.0
 */
add_filter( 'wp_theme_json_get_style_nodes', 'bismika_filter_parent_style_nodes' );
function bismika_filter_parent_style_nodes( $nodes ) {
    // Keep the root node: it carries layout rules, block gap and the brand
    // root values from theme.json. Drop element (h1, link, button…) and
    // block nodes, which would otherwise impose TT25's typography.
    return array_values( array_filter( $nodes, static function ( $node ) {
        return isset( $node['selector'] ) && 'body' === $node['selector'];
    } ) );
}

/*
 * Late block styles → <head>.
 * Our templates are PHP, so blocks render after wp_head and WordPress prints
 * their CSS mid-body (a flash of unstyled content). WordPress 6.9+ solves this
 * for classic themes by buffering the template and hoisting those styles into
 * <head>; because TT25 makes WordPress treat this theme as a block theme, that
 * mechanism is not switched on automatically, so opt in with core's own hooks.
 *
 * @since 2.15.0
 */
add_action( 'after_setup_theme', 'bismika_hoist_block_styles' );
function bismika_hoist_block_styles() {
    if ( is_admin() || ! function_exists( 'wp_hoist_late_printed_styles' ) ) {
        return;
    }
    add_filter( 'wp_should_output_buffer_template_for_enhancement', '__return_true', 0 );
    add_action( 'wp_template_enhancement_output_buffer_started', 'wp_hoist_late_printed_styles' );
}

add_action( 'wp_enqueue_scripts', 'bismika_enqueue_assets' );
function bismika_enqueue_assets() {

    /* ── Parent stylesheet ───────────────────────────────────
     * TT25 enqueues its own style (minified, inlined, via the pluggable
     * twentytwentyfive_enqueue_styles()). Let it do so first rather than
     * re-registering its handle with different arguments, then load after it.
     * No hard dependency is declared if the parent's handle is absent, so a
     * site that unplugs the parent function never loses main.css.
     */
    if ( function_exists( 'twentytwentyfive_enqueue_styles' ) && ! wp_style_is( 'twentytwentyfive-style', 'registered' ) ) {
        twentytwentyfive_enqueue_styles();
    }
    $parent = wp_style_is( 'twentytwentyfive-style', 'registered' ) ? [ 'twentytwentyfive-style' ] : [];

    /* ── Main theme stylesheet ────────────────────────────────
     * @since 1.0.0
     * @since 2.2.2 Restored after incomplete modular split in 2.2.0
     */
    wp_enqueue_style(
        'bismika-main',
        BISMIKA_URI . '/assets/css/main.css',
        $parent,
        BISMIKA_VERSION
    );

    /* ── Mobile usability fixes (v2.4.9) ─────────────────────
     * Resolves three Google Search Console Mobile Usability issues:
     *   1. Content wider than screen   — overflow-x guards, flex-wrap fix
     *   2. Text too small to read      — 12 px floor for sub-12 px selectors
     *   3. Clickable elements too close — 44–48 px touch-target minimums
     * Loaded after main.css on every page so overrides apply site-wide.
     * @since 2.4.9
     */
    wp_enqueue_style(
        'bismika-mobile-fixes',
        BISMIKA_URI . '/assets/css/mobile-fixes.css',
        [ 'bismika-main' ],
        BISMIKA_VERSION
    );

    /* ── Page-specific CSS supplements ───────────────────────
     * These files contain refined/updated rules that override or
     * extend specific sections of main.css. Loaded conditionally
     * so only relevant pages pay the cost.
     */

    /* Archive supplement — refined grid and archive layouts */
    if ( is_archive() || is_home() || is_front_page() || is_search() ) {
        wp_enqueue_style(
            'bismika-archive',
            BISMIKA_URI . '/assets/css/archive.css',
            [ 'bismika-main' ],
            BISMIKA_VERSION
        );
    }

    /* Single post supplement — refined article, share bar, TOC, comments */
    if ( is_singular() ) {
        wp_enqueue_style(
            'bismika-single',
            BISMIKA_URI . '/assets/css/single.css',
            [ 'bismika-main' ],
            BISMIKA_VERSION
        );
    }

    /* Main stylesheet handle for inline styles compatibility */
    wp_register_style( 'bismika-style', false, [ 'bismika-main' ], BISMIKA_VERSION );
    wp_enqueue_style( 'bismika-style' );

    /* ── Inline: Logo transparency overrides ──────────────────
     * TT25/WP Core sometimes adds white backgrounds to logo wrappers.
     * This inline style beats block library CSS due to specificity.
     */
    wp_add_inline_style( 'bismika-style',
        '.bismika-logo,.bismika-logo *,.bismika-footer-logo,.bismika-footer-logo img{' .
        'background:transparent!important;background-color:transparent!important;' .
        'border:none!important;box-shadow:none!important;}'
    );

    /* ── Inline: Critical Above-the-Fold CSS ─────────────────
     * Core Web Vitals optimization: Inline critical styles for header,
     * branding, and primary navigation to prevent render-blocking.
     * This improves LCP by ~100-300ms on slow connections.
     */
    $critical_css = '
        /* Critical: Header and navigation layout */
        .bismika-header{position:relative;background:#fff;border-bottom:1px solid #e5e7eb;}
        .bismika-site-name{font-family:"Bell MT",serif;font-size:28px;font-weight:700;color:#15274c;text-decoration:none;}
        @media (min-width: 768px) {
            .bismika-primary-nav{display:flex;align-items:center;}
            .bismika-menu{display:flex;list-style:none;margin:0;padding:0;gap:8px;}
            .bismika-menu a{display:block;padding:12px 16px;font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.4px;color:#15274c;text-decoration:none;}
        }
        /* Critical: Prevent layout shifts */
        img{max-width:100%;height:auto;}
        .bismika-seasonal-icon{width:64px;height:64px;display:inline-block;vertical-align:middle;margin-left:8px;}
    ';
    wp_add_inline_style( 'bismika-style', $critical_css );

    /* ── Inline: @font-face declarations ──────────────────────
     * Injected inline so URLs resolve via get_stylesheet_directory_uri().
     * Fonts live in /assets/fonts/ — bundled inside the theme, no CDN.
     * font-display: swap ensures text remains visible during font load.
     */
    $f = BISMIKA_URI . '/assets/fonts';
    wp_add_inline_style( 'bismika-style',
        "@font-face{font-family:\"Bell MT\";src:url(\"{$f}/bell-mt.woff\")format(\"woff\");font-weight:400;font-style:normal;font-display:swap;}" .
        "@font-face{font-family:\"Bell MT\";src:url(\"{$f}/bell-mt-grassetto.woff\")format(\"woff\");font-weight:700;font-style:normal;font-display:swap;}" .
        // unicode-range restricts this 152KB font to pages containing Arabic characters.
        // The browser will download it only when it encounters a codepoint in these ranges,
        // saving the full download on every page that has no Arabic content.
        "@font-face{font-family:\"Adobe Arabic Regular\";src:url(\"{$f}/adobe-arabic-regular.woff\")format(\"woff\");font-weight:400;font-style:normal;font-display:swap;" .
        "unicode-range:U+0600-06FF,U+0750-077F,U+08A0-08FF,U+FB50-FDFF,U+FE70-FEFF,U+200C-200F,U+25CC;}" .
        // Montserrat — self-hosted Latin subset (converted from OFL-licensed TTF, SIL OFL 1.1)
        "@font-face{font-family:\"Montserrat\";src:url(\"{$f}/montserrat-regular.woff2\")format(\"woff2\");font-weight:400;font-style:normal;font-display:swap;}" .
        "@font-face{font-family:\"Montserrat\";src:url(\"{$f}/montserrat-semibold.woff2\")format(\"woff2\");font-weight:600;font-style:normal;font-display:swap;}" .
        "@font-face{font-family:\"Montserrat\";src:url(\"{$f}/montserrat-bold.woff2\")format(\"woff2\");font-weight:700;font-style:normal;font-display:swap;}"
    );

    /* ── Main theme JavaScript ────────────────────────────────
     * Handles: sticky header, mobile nav toggle, outside-click
     * handlers, category-into-meta-row DOM transform.
     * Loaded in footer (last param = true) with defer for non-blocking parse.
     */
    wp_enqueue_script( 'bismika-theme', BISMIKA_URI . '/assets/js/theme.js', [], BISMIKA_VERSION, [
        'in_footer' => true,
        'strategy'  => 'defer',  // WP 6.3+ native defer — no render-blocking
    ] );
    // Pass translatable UI strings so JS-injected elements are translation-ready.
    wp_localize_script( 'bismika-theme', 'bismikaI18n', [
        'backToTop'       => __( 'Back to top', 'bismika' ),
        'mastodonPrompt'  => __( 'Enter your Mastodon instance (e.g., mastodon.social):', 'bismika' ),
        'closeGlossary'   => __( 'Close glossary', 'bismika' ),
        'loadingGlossary' => __( 'Loading glossary\u2026', 'bismika' ),
        'errorGlossary'   => __( 'Error loading glossary.', 'bismika' ),
        'viewFullPage'    => __( 'View full page', 'bismika' ),
    ] );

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
     * All scripts deferred for non-blocking parse.
     */
    if ( bismika_opt( 'bismika_infinite_scroll' ) && ( is_archive() || is_search() || is_front_page() || is_home() ) ) {
        wp_enqueue_script(
            'bismika-imagesloaded',
            BISMIKA_URI . '/assets/js/imagesloaded.min.js',
            [],
            '5.0.0',
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
        wp_enqueue_script(
            'bismika-infinitescroll',
            BISMIKA_URI . '/assets/js/infinite-scroll.min.js',
            [],
            '5.0.0',
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
        wp_enqueue_script(
            'bismika-scroll',
            BISMIKA_URI . '/assets/js/bismika-scroll.js',
            [ 'bismika-imagesloaded', 'bismika-infinitescroll' ],
            BISMIKA_VERSION,
            [ 'in_footer' => true, 'strategy' => 'defer' ]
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

/*
 * Enhancement: Noindex paginated archive pages when infinite scroll is enabled.
 * When infinite scroll is active, ?paged=N URLs still exist but show thin
 * subsets of content — Google may index these as low-quality pages.
 * Emitting noindex on paged > 1 prevents them from appearing in search results
 * while keeping them crawlable for link equity flow.
 * Only applies when infinite scroll is actually enabled in Theme Options.
 * @since 2.6.0
 */
add_action( 'wp_head', function() {
    if ( ! bismika_opt( 'bismika_infinite_scroll' ) ) {
        return;
    }
    $paged = get_query_var( 'paged' );
    if ( $paged > 1 && ( is_archive() || is_home() || is_search() ) ) {
        echo '<meta name="robots" content="noindex, follow">' . "\n";
    }
}, 1 );

/*
 * Block editor assets — JS and CSS loaded only inside the Gutenberg editor.
 *
 * editor.js  — registers block style variations (e.g. Polemical quote)
 * editor.css — mirrors front-end styles so previews match published output
 *
 * @since 2.4.7
 */
add_action( 'enqueue_block_editor_assets', 'bismika_enqueue_editor_assets' );
function bismika_enqueue_editor_assets() {
    wp_enqueue_script(
        'bismika-editor',
        BISMIKA_URI . '/assets/js/editor.js',
        [ 'wp-blocks', 'wp-dom-ready' ],
        BISMIKA_VERSION,
        true
    );
}

/*
 * Editor canvas CSS. The post editor renders content in an iframe; styles
 * enqueued on enqueue_block_editor_assets only reach the outer admin frame,
 * so canvas styles belong on enqueue_block_assets (admin side only here —
 * the front end already has main.css/single.css).
 * @since 2.15.0
 */
add_action( 'enqueue_block_assets', 'bismika_enqueue_editor_canvas_styles' );
function bismika_enqueue_editor_canvas_styles() {
    if ( ! is_admin() ) {
        return;
    }
    wp_enqueue_style(
        'bismika-editor',
        BISMIKA_URI . '/assets/css/editor.css',
        [],
        BISMIKA_VERSION
    );
}

/**
 * Add loading="lazy" to images in post content (below the fold optimization)
 * Core Web Vitals: Improves LCP by deferring offscreen images
 *
 * @since 2.2.0 Added for Core Web Vitals optimization
 */
add_filter( 'the_content', 'bismika_lazy_load_images', 20 );
function bismika_lazy_load_images( $content ) {
    if ( is_admin() || empty( $content ) ) {
        return $content;
    }
    // Add loading="lazy" to images that don't already have it
    $content = preg_replace_callback(
        '/<img([^>]+)>/i',
        function( $matches ) {
            $img = $matches[0];
            // Skip if already has loading attribute
            if ( preg_match( '/loading=["\']/', $img ) ) {
                return $img;
            }
            // Skip if it's the first image (likely LCP - add fetchpriority instead)
            if ( ! isset( $GLOBALS['bismika_first_img_done'] ) ) {
                $GLOBALS['bismika_first_img_done'] = true;
                return str_replace( '<img', '<img fetchpriority="high"', $img );
            }
            return str_replace( '<img', '<img loading="lazy"', $img );
        },
        $content
    );
    return $content;
}

/**
 * Reset first image flag at the start of each post
 */
add_action( 'loop_start', function() {
    unset( $GLOBALS['bismika_first_img_done'] );
} );
