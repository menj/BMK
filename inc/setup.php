<?php
/**
 * inc/setup.php — Theme setup: supports, menus, image sizes, widgets.
 *
 * This file configures the WordPress environment for the Bismika theme:
 *   1. after_setup_theme — registers theme supports, nav menus, image sizes
 *   2. widgets_init — registers sidebar and footer widget areas
 *   3. Auto-assign menus — maps legacy menu IDs on first activation
 *   4. Theme switch cleanup — removes stale custom_logo on reactivation
 *   5. Misc filters — excerpt length, excerpt "more" link, title separator, body classes
 *
 * CRITICAL: remove_theme_support('block-templates') is the canonical way to
 * make a classical PHP child theme of an FSE/block parent like TT25.
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.5.1 Full annotation pass
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ─────────────────────────────────────────────────────────────
   THEME SETUP — after_setup_theme hook
   ───────────────────────────────────────────────────────────── */
add_action( 'after_setup_theme', 'bismika_setup' );
function bismika_setup() {

    /* Load text domain for translations (not currently used but future-proof) */
    load_theme_textdomain( 'bismika', BISMIKA_DIR . '/languages' );

    /* ── CRITICAL: Disable block/FSE templates from parent TT25 ──
     * WordPress then resolves this theme's PHP templates through the normal
     * template hierarchy, and a template saved in the Site Editor can never
     * shadow them. TT25's theme.json settings (presets, layout) still apply. */
    remove_theme_support( 'block-templates' );

    /* ── Standard WordPress theme supports ──────────────────── */
    add_theme_support( 'title-tag' );         // <title> managed by WP
    add_theme_support( 'post-thumbnails' );   // Featured images
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'align-wide' );        // Block editor wide/full alignment
    add_theme_support( 'responsive-embeds' ); // Responsive oEmbed
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ] );

    /*
     * NOTE: custom-logo support intentionally NOT registered.
     * All logos are bundled in assets/images/ and referenced via BISMIKA_LOGO_URL.
     * Registering custom-logo causes WordPress to use the DB-stored attachment
     * URL (Bismika-Allahuma-New-Logo.jpg) instead of the bundled files.
     */

    /* ── Custom image sizes ─────────────────────────────────── */
    add_image_size( 'bismika-featured-large', 1920, 0,   false ); // Full-width featured (proportional)
    add_image_size( 'bismika-card',            600,  400, true  ); // Card grid thumbnails (hard crop)
    add_image_size( 'bismika-thumb',           300,  200, true  ); // Mini sidebar thumbs (hard crop)
    add_image_size( 'bismika-square',          200,  200, true  ); // Square avatars/icons (hard crop)

    /* ── Navigation menu locations ──────────────────────────── */
    register_nav_menus( [
        'primary'          => __( 'Primary Navigation',       'bismika' ),
        'topbar'           => __( 'Top Bar',                  'bismika' ),
        'sticky'           => __( 'Sticky Header Navigation', 'bismika' ),
        'footer_secondary' => __( 'Footer Pages Nav (About, Policies, etc.)', 'bismika' ),
        'footer_pages'     => __( 'Footer Pages (Right Column)', 'bismika' ),
    ] );

    /* Editor colour palette, font families and root styles live in theme.json
     * (a parent theme.json overrides add_theme_support( 'editor-color-palette' )).
     * Customizer brand colours are synced into it — see inc/customizer.php. */
}

/* ─────────────────────────────────────────────────────────────
   WIDGET AREAS — used in sidebar.php and footer-widgets.php
   ───────────────────────────────────────────────────────────── */
add_action( 'widgets_init', 'bismika_widgets_init' );
function bismika_widgets_init() {
    $cfg = [
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ];
    register_sidebar( $cfg + [ 'name' => __( 'Main Sidebar',      'bismika' ), 'id' => 'sidebar-main'     ] );
    register_sidebar( $cfg + [ 'name' => __( 'Category Sidebar',  'bismika' ), 'id' => 'sidebar-category' ] );
    register_sidebar( $cfg + [ 'name' => __( 'Footer Column 1',   'bismika' ), 'id' => 'footer-1' ] );
    register_sidebar( $cfg + [ 'name' => __( 'Footer Column 2',   'bismika' ), 'id' => 'footer-2' ] );
    register_sidebar( $cfg + [ 'name' => __( 'Footer Column 3',   'bismika' ), 'id' => 'footer-3' ] );
    register_sidebar( $cfg + [ 'name' => __( 'Footer Column 4',   'bismika' ), 'id' => 'footer-4' ] );
}

/* ─────────────────────────────────────────────────────────────
   AUTO-ASSIGN MENUS — runs once on first page load after activation
   Maps legacy theme menu IDs to our menu locations.
   Stores a flag in wp_options so it only runs once.
   ───────────────────────────────────────────────────────────── */
add_action( 'init', 'bismika_auto_assign_menus' );
function bismika_auto_assign_menus() {
    if ( get_option( 'bismika_menus_assigned' ) ) return;

    // Legacy menu IDs from the database export
    $map = [
        'primary'           => [ 'id' => 479,  'slug' => 'primary-menu'    ],
        'sticky'            => [ 'id' => 1261, 'slug' => 'sticky-menu'     ],
        'footer_secondary'  => [ 'id' => 477,  'slug' => 'footer-menu-2'   ],
        'footer_pages'      => [ 'id' => 0,    'slug' => 'pages'           ],
    ];
    $locations = (array) get_theme_mod( 'nav_menu_locations', [] );
    $assigned  = 0;

    foreach ( $map as $location => $meta ) {
        if ( ! empty( $locations[ $location ] ) ) { $assigned++; continue; }
        $menu = wp_get_nav_menu_object( $meta['id'] ) ?: wp_get_nav_menu_object( $meta['slug'] );
        // Fallback: use the first available menu for primary
        if ( ! $menu && $location === 'primary' ) {
            $all = wp_get_nav_menus();
            if ( ! empty( $all ) ) $menu = $all[0];
        }
        if ( $menu ) { $locations[ $location ] = $menu->term_id; $assigned++; }
    }

    if ( $assigned > 0 ) set_theme_mod( 'nav_menu_locations', $locations );
    if ( $assigned === count( $map ) ) update_option( 'bismika_menus_assigned', 1 );
}

/* ── Theme switch cleanup ──────────────────────────────────────
 * When switching away and back to this theme, clear stale logo
 * theme_mods so the bundled logos are used instead of old uploads. */
add_action( 'after_switch_theme', function() {
    delete_option( 'bismika_menus_assigned' );
    remove_theme_mod( 'custom_logo' );
    remove_theme_mod( 'header_image' );
    remove_theme_mod( 'header_image_data' );
} );

/* ── One-time logo cleanup ─────────────────────────────────────
 * The DB may still have the old attachment URL from the legacy theme.
 * This runs once and then sets a flag so it never runs again. */
add_action( 'init', function() {
    if ( get_option( 'bismika_logo_cleaned' ) ) return;
    remove_theme_mod( 'custom_logo' );
    remove_theme_mod( 'header_image' );
    remove_theme_mod( 'header_image_data' );
    update_option( 'bismika_logo_cleaned', 1 );
}, 1 );

/* ─────────────────────────────────────────────────────────────
   MISCELLANEOUS FILTERS
   ───────────────────────────────────────────────────────────── */

/* Excerpt length: reads from Theme Options (default 25, range 10–80).
 * FIXED v1.5.5: Was hardcoded to 30, ignoring the bismika_excerpt_length
 * theme_mod that users configure in Appearance → Theme Options → Homepage. */
add_filter( 'excerpt_length', function() {
    return max( 10, min( 80, (int) bismika_opt( 'bismika_excerpt_length' ) ) );
}, 999 );

/* Excerpt "more" link: &hellip; Read more */
add_filter( 'excerpt_more', function() {
    return '&hellip; <a class="read-more" href="' . esc_url( get_permalink() ) . '">' . __( 'Read more', 'bismika' ) . '</a>';
} );

/* Title separator: middle dot instead of default dash */
add_filter( 'document_title_separator', fn() => '·' );

/* Body classes: add context-specific classes for CSS targeting */
add_filter( 'body_class', function( $c ) {
    if ( is_singular( 'post' ) ) $c[] = 'bismika-single';
    if ( is_archive() || is_home() ) $c[] = 'bismika-archive';
    if ( is_front_page() ) $c[] = 'bismika-home';
    return $c;
} );

/* ─────────────────────────────────────────────────────────────
   SITE EDITOR SCOPE
   TT25 makes WordPress treat this as a block theme, so Appearance → Editor
   offers TT25's templates and template parts. None of them render here (the
   PHP templates are authoritative and block-templates support is removed),
   and the header/footer parts 404. Point the menu at the part that does
   apply — synced patterns — and route other Site Editor screens there.
   Return false from 'bismika_limit_site_editor' to restore the full editor.
   @since 2.15.0
   ───────────────────────────────────────────────────────────── */
add_action( 'admin_menu', 'bismika_site_editor_menu', 99 );
function bismika_site_editor_menu() {
    global $submenu;
    if ( ! apply_filters( 'bismika_limit_site_editor', true ) || empty( $submenu['themes.php'] ) ) {
        return;
    }
    foreach ( $submenu['themes.php'] as $i => $item ) {
        if ( isset( $item[2] ) && 'site-editor.php' === $item[2] ) {
            $submenu['themes.php'][ $i ][0] = _x( 'Patterns', 'patterns menu item' );
            $submenu['themes.php'][ $i ][2] = 'site-editor.php?p=/pattern';
        }
    }
}

add_action( 'load-site-editor.php', 'bismika_site_editor_redirect' );
function bismika_site_editor_redirect() {
    if ( ! apply_filters( 'bismika_limit_site_editor', true ) ) {
        return;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only routing.
    $path = isset( $_GET['p'] ) ? sanitize_text_field( wp_unslash( $_GET['p'] ) ) : '';
    if ( 0 === strpos( $path, '/pattern' ) || 0 === strpos( $path, '/wp_block' ) ) {
        return;
    }
    wp_safe_redirect( admin_url( 'site-editor.php?p=/pattern' ) );
    exit;
}
