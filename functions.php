<?php
/**
 * Bismika Allahuma — functions.php
 *
 * Main bootstrap file for the Bismika Allahuma child theme.
 * This is a classical PHP child theme of Twenty Twenty-Five (TT25).
 * It was developed from a comprehensive database export.
 *
 * This file performs the following:
 *   1. Defines theme constants (version, URIs, image paths)
 *   2. Loads all inc/ modules in dependency order
 *   3. Suppresses TT25 block output on the front-end (3 layers)
 *   4. Forces PHP template resolution via template_include filter
 *   5. Registers runtime hooks (analytics, copy protection, head code, MyWOT)
 *
 * IMPORTANT: theme-options.php MUST load first because it defines
 * bismika_opt() which is used by assets.php, queries.php, and hooks below.
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.4.0 Added TT25 block suppression layers
 * @since   1.5.0 Category assignments via Theme Options
 * @since   1.5.1 Full code annotation pass; applied v1.4.1/v1.4.2 fixes
 * @since   1.8.0 JSON-LD, OG meta, font preloading, dark mode, share bar, progress bar
 */

/* Security: prevent direct file access */
if ( ! defined( 'ABSPATH' ) ) exit;

/* ─────────────────────────────────────────────────────────────
   CONSTANTS
   Used throughout the theme for versioned asset loading and
   image path references. Change BISMIKA_VERSION when releasing.
   ───────────────────────────────────────────────────────────── */
define( 'BISMIKA_VERSION', '2.0.3' );
define( 'BISMIKA_URI',     get_stylesheet_directory_uri() );
define( 'BISMIKA_DIR',     get_stylesheet_directory() );

/*
 * Asset path constants — all images bundled inside the theme folder.
 * No external CDN or /wp-content/uploads/ dependency.
 *
 * Logo (header):  assets/images/logo-header.avif
 * Logo (footer):  assets/images/logo-footer.avif
 * Background:     assets/images/bg-site.avif
 * Placeholder:    assets/images/placeholder.svg (fallback for posts without featured image)
 */
define( 'BISMIKA_LOGO_URL',        BISMIKA_URI . '/assets/images/logo-header.avif' );
define( 'BISMIKA_FOOTER_LOGO_URL', BISMIKA_URI . '/assets/images/logo-footer.avif' );
define( 'BISMIKA_HEADER_BG',       BISMIKA_URI . '/assets/images/bg-site.avif' );
define( 'BISMIKA_PLACEHOLDER',     BISMIKA_URI . '/assets/images/placeholder.svg' );

/* ─────────────────────────────────────────────────────────────
   MODULE LOADING (inc/ files)
   Order matters: theme-options.php defines bismika_opt() used by all others.
   ───────────────────────────────────────────────────────────── */
require BISMIKA_DIR . '/inc/theme-options.php';  // Option defaults + admin page + bismika_opt()
require BISMIKA_DIR . '/inc/setup.php';          // Theme supports, menus, image sizes, widgets
require BISMIKA_DIR . '/inc/assets.php';         // Enqueue styles, scripts, @font-face
require BISMIKA_DIR . '/inc/template-tags.php';  // Thumbnail, post meta, post card, section title
require BISMIKA_DIR . '/inc/queries.php';        // WP_Query helpers for homepage sections
require BISMIKA_DIR . '/inc/helpers.php';        // Pagination, archive header, section labels
require BISMIKA_DIR . '/inc/customizer.php';     // Theme Customizer panels, controls, live preview

/* ─────────────────────────────────────────────────────────────
   ONE-TIME MIGRATION: v1.9.14
   v1.9.1 had a broken save handler that overwrote bismika_cat_polemics
   with the wrong default (12 instead of 25). This corrects the stored
   value once, then sets a flag so it never runs again.
   ───────────────────────────────────────────────────────────── */
add_action( 'admin_init', function () {
    if ( get_option( 'bismika_migrated_193' ) ) {
        return;
    }
    // Fix Polemics category: was incorrectly stored as 12, correct ID is 25.
    $current = get_theme_mod( 'bismika_cat_polemics' );
    if ( (int) $current === 12 || $current === '' || $current === false ) {
        set_theme_mod( 'bismika_cat_polemics', 25 );
    }
    update_option( 'bismika_migrated_193', true );
}, 5 );

/* ─────────────────────────────────────────────────────────────
   TT25 BLOCK OUTPUT SUPPRESSION — NUCLEAR CSS
   Hides any block output (logo, title, tagline, header, footer)
   that TT25 might inject alongside our PHP templates.
   Front-end only — never inject in wp-admin.
   ───────────────────────────────────────────────────────────── */
if ( ! is_admin() ) {
    add_action( 'wp_head', function() {
        echo '<style>
/* Nuclear hide: TT25 block elements that leak through to front-end */
.wp-block-site-logo{display:none!important;}
figure.wp-block-site-logo{display:none!important;}
.wp-site-blocks .wp-block-site-logo{display:none!important;}
.wp-site-blocks .wp-block-site-title{display:none!important;}
.wp-site-blocks .wp-block-site-tagline{display:none!important;}
.wp-site-blocks > .wp-block-template-part{display:none!important;}
/* Hide TT25 block header/footer but NOT our PHP header/footer */
.wp-site-blocks > header:not(.bismika-header){display:none!important;}
.wp-site-blocks > footer:not(.bismika-footer){display:none!important;}
.wp-block-template-part header:not(.bismika-header){display:none!important;}
.wp-block-template-part footer:not(.bismika-footer){display:none!important;}
/* Ensure our header is never hidden and always clickable */
.bismika-header{display:block!important;visibility:visible!important;position:relative;z-index:100;}
.bismika-primary-nav{position:relative;z-index:101;}
.bismika-footer{display:block!important;visibility:visible!important;}
/* Prevent any TT25 block overlay from intercepting clicks */
.wp-site-blocks{position:relative;}
.wp-site-blocks>.wp-block-group:empty{display:none!important;}
</style>' . "\n";
    }, 1 );
}

/* ─────────────────────────────────────────────────────────────
   TEMPLATE RESOLUTION — FORCE PHP TEMPLATES
   template_include fires after ALL template hierarchy resolution.
   At priority 99, this guarantees our PHP files win regardless
   of block_template_hierarchy or any other TT25 interference.
   ───────────────────────────────────────────────────────────── */
add_filter( 'template_include', function( $template ) {
    $dir = BISMIKA_DIR;

    // Map WordPress template conditions to our PHP template files.
    // Order matters: is_front_page() must come before is_home().
    if      ( is_front_page() && ! is_home() )  $file = 'front-page.php';
    elseif  ( is_home() )                       $file = 'home.php';
    elseif  ( is_singular( 'post' ) )           $file = 'single.php';
    elseif  ( is_page() ) {
        // Check for custom page template first (Template Name header)
        $custom_template = get_page_template_slug();
        if ( $custom_template ) {
            $file = $custom_template;
        } else {
            // Try page-{slug}.php convention
            $page = get_queried_object();
            $slug_template = 'page-' . $page->post_name . '.php';
            if ( file_exists( $dir . '/' . $slug_template ) ) {
                $file = $slug_template;
            } else {
                $file = 'page.php';
            }
        }
    }
    elseif  ( is_category() )                   $file = 'category.php';
    elseif  ( is_tag() )                        $file = 'tag.php';
    elseif  ( is_author() )                     $file = 'author.php';
    elseif  ( is_date() )                       $file = 'date.php';
    elseif  ( is_search() )                     $file = 'search.php';
    elseif  ( is_404() )                        $file = '404.php';
    elseif  ( is_archive() )                    $file = 'archive.php';
    else                                        $file = 'index.php';

    $path = $dir . '/' . $file;
    return file_exists( $path ) ? $path : $template;
}, 99 );

/* ─────────────────────────────────────────────────────────────
   RUNTIME HOOKS — Features controlled by Theme Options
   Each hook checks its option before executing.
   ───────────────────────────────────────────────────────────── */

/*
 * MyWOT Trust Badge
 * Loads the external MyWOT script in the footer when enabled.
 * Toggle: Theme Options → Advanced → "Show MyWOT badge"
 */
add_action( 'wp_footer', function() {
    if ( bismika_opt( 'bismika_show_mywot' ) ) {
        echo '<script async src="https://static.mywot.com/website_owners_badges/websiteOwnersBadge.js"></script>' . "\n";
    }
} );

/*
 * Google Analytics / GTM injection
 * Supports both GA4 (G-XXXX) and GTM (GTM-XXXX) IDs.
 * Fires at priority 20 in wp_head.
 * Toggle: Theme Options → Advanced → "Analytics/GTM ID"
 */
add_action( 'wp_head', function() {
    $id = trim( bismika_opt( 'bismika_analytics_id' ) );
    if ( ! $id ) return;

    if ( strpos( $id, 'GTM-' ) === 0 ) {
        // Google Tag Manager — container snippet
        echo "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','" . esc_js( $id ) . "');</script>\n";
    } elseif ( strpos( $id, 'G-' ) === 0 ) {
        // GA4 — gtag.js global site tag
        echo "<script async src=\"https://www.googletagmanager.com/gtag/js?id=" . esc_attr( $id ) . "\"></script>\n";
        echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . esc_js( $id ) . "');</script>\n";
    }
}, 20 );

/*
 * Custom head code injection
 * Outputs raw HTML/JS/CSS saved by an admin in Theme Options → Advanced.
 * The value is sanitized with bismika_sanitize_head_code() on SAVE
 * (in theme-options.php), not on output — wp_kses_post strips <script>/<style>.
 * Priority 99 = runs last in wp_head.
 */
add_action( 'wp_head', function() {
    $code = bismika_opt( 'bismika_head_code' );
    if ( $code ) echo $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}, 99 );

/*
 * Copy protection — prevents text selection and right-click
 * Only active for non-admin visitors when enabled in Theme Options.
 * Disabled for logged-in users who can edit posts.
 */
add_action( 'wp_head', function() {
    if ( ! bismika_opt( 'bismika_copy_protect' ) ) return;
    if ( current_user_can( 'edit_posts' ) ) return;
    echo '<style>body{-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;}</style>' . "\n";
    echo '<script>document.addEventListener("contextmenu",function(e){e.preventDefault();});document.addEventListener("copy",function(e){e.preventDefault();});</script>' . "\n";
}, 50 );

/*
 * JSON-LD Structured Data — NewsArticle schema
 * Outputs a dynamically generated JSON-LD block on single posts
 * for Google rich results and News indexing.
 * Skipped if RankMath, Yoast, or AIOSEO has schema for this post.
 *
 * @since 1.8.0
 * @since 2.0.3 Added RankMath per-post schema detection
 */
add_action( 'wp_head', function() {
    if ( ! is_singular( 'post' ) ) return;

    $post_id = get_queried_object_id();

    // Check if RankMath has schema for this specific post
    if ( defined( 'RANK_MATH_VERSION' ) ) {
        $rank_math_schema = get_post_meta( $post_id, 'rank_math_schema', true );
        if ( ! empty( $rank_math_schema ) ) return;
    }

    // Skip if Yoast or AIOSEO is active (they handle schema globally)
    if ( defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) return;

    $post   = get_queried_object();
    $schema = [
        '@context'         => 'https://schema.org',
        '@type'            => 'NewsArticle',
        'headline'         => get_the_title( $post ),
        'datePublished'    => get_the_date( 'c', $post ),
        'dateModified'     => get_the_modified_date( 'c', $post ),
        'author'           => [
            '@type' => 'Person',
            'name'  => get_the_author_meta( 'display_name', $post->post_author ),
        ],
        'publisher'        => [
            '@type' => 'Organization',
            'name'  => get_bloginfo( 'name' ),
            'logo'  => [
                '@type' => 'ImageObject',
                'url'   => BISMIKA_LOGO_URL,
            ],
        ],
        'mainEntityOfPage' => get_permalink( $post ),
    ];

    if ( has_post_thumbnail( $post ) ) {
        $schema['image'] = get_the_post_thumbnail_url( $post, 'bismika-featured-large' );
    }

    // Word count for article body
    $content = get_post_field( 'post_content', $post );
    $schema['wordCount'] = str_word_count( wp_strip_all_tags( $content ) );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 5 );

/*
 * Open Graph & Twitter Card meta tags
 * Provides proper link previews when articles are shared on
 * Facebook, X/Twitter, Telegram, WhatsApp, LinkedIn, etc.
 * Skipped if Yoast, RankMath, or AIOSEO is active.
 *
 * @since 1.8.0
 */
add_action( 'wp_head', function() {
    // Don't output if a major SEO plugin is handling OG tags
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) return;

    $title = wp_get_document_title();
    $desc  = get_bloginfo( 'description' );
    $url   = home_url( $_SERVER['REQUEST_URI'] ?? '/' );
    $image = BISMIKA_LOGO_URL;
    $type  = 'website';

    if ( is_singular( 'post' ) ) {
        $post  = get_queried_object();
        $type  = 'article';
        $desc  = wp_strip_all_tags( get_the_excerpt( $post ) );
        $url   = get_permalink( $post );
        if ( has_post_thumbnail( $post ) ) {
            $image = get_the_post_thumbnail_url( $post, 'bismika-featured-large' );
        }
    }

    echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
}, 6 );

/* ─────────────────────────────────────────────────────────────
   TT25 BLOCK SUPPRESSION — FILTERS (front-end only)
   Three layers of defence to prevent TT25 block templates
   from injecting content alongside our PHP templates:
     1. pre_render_block / render_block — suppress specific blocks
     2. block_template_hierarchy — return empty array
     3. get_block_template — null out header/footer templates
   ───────────────────────────────────────────────────────────── */
if ( ! is_admin() ) {

    /*
     * Layer 1: Block render filters
     * Suppress specific TT25 blocks that inject site branding,
     * and suppress header/footer template parts entirely.
     */
    add_filter( 'pre_render_block', 'bismika_suppress_tt25_site_blocks', 10, 2 );
    add_filter( 'render_block',     'bismika_suppress_tt25_site_blocks', 10, 2 );
    function bismika_suppress_tt25_site_blocks( $pre_render, $block ) {
        // Blocks to suppress entirely
        $suppress = [
            'core/site-tagline',
            'core/site-description',
            'core/site-title',
            'core/site-logo',
        ];
        if ( in_array( $block['blockName'], $suppress, true ) ) {
            return '';
        }
        // Suppress header/footer template parts
        if ( $block['blockName'] === 'core/template-part' ) {
            $slug = $block['attrs']['slug'] ?? '';
            if ( in_array( $slug, [ 'header', 'footer' ], true ) ) {
                return '';
            }
        }
        return $pre_render;
    }

    /*
     * Layer 2: Block template hierarchy
     * Return empty array so WP skips block template resolution
     * and falls back to our classic PHP templates.
     */
    add_filter( 'block_template_hierarchy', fn() => [] );

    /*
     * Layer 3: Null out header/footer block templates
     * Prevents any remaining TT25 template lookups from finding
     * header or footer block templates.
     */
    add_filter( 'get_block_template', function( $tpl, $id, $type ) {
        if ( $tpl && in_array( $tpl->slug, [ 'header', 'footer' ], true ) ) {
            return null;
        }
        return $tpl;
    }, 10, 3 );

}

/* ═══════════════════════════════════════════════════════════════
   DISCOVER MORE FEATURES
   - Random Article redirect
   - Most Commented sorting
   - Glossary Custom Post Type
   ═══════════════════════════════════════════════════════════════ */

/**
 * Random Article redirect
 * URL: ?random=1 redirects to random published post
 */
add_action( 'init', function() {
    if ( isset( $_GET['random'] ) && '1' === $_GET['random'] ) {
        $args = [
            'post_type'      => 'post',
            'posts_per_page' => 1,
            'orderby'        => 'rand',
            'post_status'    => 'publish',
        ];
        $random_post = get_posts( $args );
        if ( ! empty( $random_post ) ) {
            wp_redirect( get_permalink( $random_post[0]->ID ), 302 );
            exit;
        }
    }
} );

/**
 * Most Discussed sorting
 * URL: ?sort=most-commented sorts posts by comment count
 */
add_action( 'pre_get_posts', function( $query ) {
    if ( ! is_admin() && $query->is_main_query() && isset( $_GET['sort'] ) && 'most-commented' === $_GET['sort'] ) {
        $query->set( 'orderby', 'comment_count' );
        $query->set( 'order', 'DESC' );
    }
} );

/**
 * Register Glossary Custom Post Type
 */
add_action( 'init', function() {
    register_post_type( 'glossary', [
        'labels' => [
            'name'               => __( 'Glossary Terms', 'bismika' ),
            'singular_name'      => __( 'Glossary Term', 'bismika' ),
            'add_new'           => __( 'Add New Term', 'bismika' ),
            'add_new_item'      => __( 'Add New Term', 'bismika' ),
            'edit_item'         => __( 'Edit Term', 'bismika' ),
            'new_item'          => __( 'New Term', 'bismika' ),
            'view_item'         => __( 'View Term', 'bismika' ),
            'search_items'      => __( 'Search Terms', 'bismika' ),
            'not_found'         => __( 'No terms found', 'bismika' ),
            'not_found_in_trash'=> __( 'No terms found in trash', 'bismika' ),
        ],
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => [ 'slug' => 'glossary', 'with_front' => false ],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-book-alt',
        'supports'           => [ 'title', 'editor', 'revisions' ],
        'show_in_rest'       => true,
    ] );
} );
