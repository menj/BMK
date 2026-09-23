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
define( 'BISMIKA_VERSION', '2.14.0' );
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
   Order matters: security.php MUST load first — its option_active_plugins
   filter must fire before WordPress requires any plugin files.
   theme-options.php defines bismika_opt() used by all others.
   ───────────────────────────────────────────────────────────── */
require BISMIKA_DIR . '/inc/security.php';         // Malware suppression — MUST be first
require BISMIKA_DIR . '/inc/security-headers.php'; // Conservative security header fallbacks
require BISMIKA_DIR . '/inc/theme-options.php';    // Option defaults + admin page + bismika_opt()
require BISMIKA_DIR . '/inc/setup.php';            // Theme supports, menus, image sizes, widgets
require BISMIKA_DIR . '/inc/assets.php';            // Enqueue styles, scripts, @font-face
require BISMIKA_DIR . '/inc/feed-redirector.php';   // Feed suppression, 301 redirect, robots.txt, sitemap
require BISMIKA_DIR . '/inc/arabic-fonts.php';     // Arabic font system: Quranic, Hadith, blocks, shortcodes
require BISMIKA_DIR . '/inc/footnotes.php';        // [fn] / [footnotes] shortcodes
require BISMIKA_DIR . '/inc/blocks-editorial.php'; // Gutenberg editor integrations for editorial shortcodes
require BISMIKA_DIR . '/inc/glossary-linker.php';  // Auto-link glossary terms in post content (opt-in)
require BISMIKA_DIR . '/inc/template-tags.php';    // Thumbnail, post meta, post card, section title
require BISMIKA_DIR . '/inc/queries.php';          // WP_Query helpers for homepage sections
require BISMIKA_DIR . '/inc/helpers.php';          // Pagination, archive header, section labels
require BISMIKA_DIR . '/inc/customizer.php';       // Theme Customizer panels, controls, live preview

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
/* Force full-width layout — override TT25 content-size constraints @since 2.3.1 */
:root{--wp--style--global--content-size:100%!important;--wp--style--global--wide-size:100%!important;}
.is-layout-constrained>:where(:not(.alignleft):not(.alignright):not(.alignfull)){max-width:none!important;}
.is-layout-constrained>.alignwide{max-width:none!important;}
.is-layout-flow>*{max-width:none!important;}
.has-global-padding{padding-left:0!important;padding-right:0!important;}
.wp-block-post-content{max-width:none!important;padding:0!important;margin:0!important;}
</style>' . "\n";
    }, 1 );
}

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
        $custom_template = sanitize_file_name( get_page_template_slug() );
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
    if ( ! bismika_opt( 'bismika_show_mywot' ) ) {
        return;
    }
    /**
     * Optional Subresource Integrity hash for the MyWOT badge script.
     * Set via filter, environment variable, or wp-config — empty default
     * preserves existing behaviour. When set, crossorigin is also emitted
     * (required for SRI to work with CORS-served scripts).
     *
     * @since 2.14.0
     */
    $integrity = (string) apply_filters( 'bismika_mywot_integrity', '' );
    $extra     = '';
    if ( '' !== $integrity ) {
        $extra = ' integrity="' . esc_attr( $integrity ) . '" crossorigin="anonymous"';
    }
    echo '<script async src="https://static.mywot.com/website_owners_badges/websiteOwnersBadge.js"' . $extra . '></script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $extra escaped above; static URL.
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
    if ( $code ) {
        // Re-sanitize on output as defense-in-depth (already sanitized on save).
        echo bismika_sanitize_head_code( $code ) . "\n";
    }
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

/* NewsArticle schema removed in v2.1.0 — consolidated into ScholarlyArticle in single.php */

/*
 * Enhancement: Suppress WordPress version fingerprint from <head>.
 * Removes <meta name="generator" content="WordPress X.X"> for basic hardening.
 * @since 2.6.0
 */
remove_action( 'wp_head', 'wp_generator' );

/*
 * Enhancement: Conditional preconnect for Google Tag Manager / GA4.
 * Only emitted when an analytics ID is configured in Theme Options → Advanced.
 * Establishes the TCP+TLS connection to googletagmanager.com ~200ms earlier.
 * @since 2.6.0
 */
add_action( 'wp_head', function() {
    if ( bismika_opt( 'bismika_analytics_id' ) ) {
        echo '<link rel="preconnect" href="https://www.googletagmanager.com">' . "\n";
        echo '<link rel="preconnect" href="https://www.google-analytics.com">' . "\n";
    }
}, 1 );

/*
 * Enhancement: theme-color meta for mobile browser chrome.
 * Matches the active dark/light header colour so Android Chrome colours its UI bar.
 * Two tags — one per prefers-color-scheme — so the browser picks the right one
 * before JavaScript sets data-theme.
 * @since 2.6.0
 */
add_action( 'wp_head', function() {
    echo '<meta name="theme-color" media="(prefers-color-scheme: light)" content="#4267b2">' . "\n";
    echo '<meta name="theme-color" media="(prefers-color-scheme: dark)"  content="#151515">' . "\n";
}, 3 );

/*
 * Enhancement: canonical URL tag.
 * WordPress outputs no canonical by default (leaving it to SEO plugins).
 * This adds one when no SEO plugin is active, resolving duplicate-URL issues
 * on paginated archives, multi-category posts, and query-string variations.
 * @since 2.6.0
 */
add_action( 'wp_head', function() {
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
        return; // SEO plugin handles it.
    }

    if ( is_singular() ) {
        $canonical = get_permalink();
    } elseif ( is_category() ) {
        $canonical = get_category_link( get_queried_object_id() );
    } elseif ( is_tag() ) {
        $canonical = get_tag_link( get_queried_object_id() );
    } elseif ( is_author() ) {
        $canonical = get_author_posts_url( get_queried_object_id() );
    } elseif ( is_front_page() ) {
        $canonical = home_url( '/' );
    } elseif ( is_home() ) {
        $canonical = get_permalink( get_option( 'page_for_posts' ) );
    } elseif ( is_search() ) {
        $canonical = get_search_link();
    } else {
        return; // Let date/archive/tax pages go without rather than guess.
    }

    // On paginated pages point to the paginated URL, not page 1, to avoid
    // consolidating paginated archives into a single thin page.
    $paged = get_query_var( 'paged' );
    if ( $paged > 1 && ! is_singular() ) {
        $canonical = user_trailingslashit( trailingslashit( $canonical ) . 'page/' . $paged );
    }

    echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
}, 5 );

/*
 * Meta Description + Open Graph & Twitter Card meta tags
 * Context-aware descriptions for SERP snippets and social sharing.
 * Skipped if Yoast, RankMath, or AIOSEO is active.
 *
 * @since 1.8.0
 * @since 2.1.0 Added <meta name="description">, context-aware descriptions,
 *              replaced $_SERVER['REQUEST_URI'] with canonical URL functions.
 */
add_action( 'wp_head', function() {
    // Don't output if a major SEO plugin is handling these tags
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) return;

    $title = wp_get_document_title();
    $image   = BISMIKA_LOGO_URL;
    $image_w = 600;
    $image_h = 200;
    $type  = 'website';

    // Context-aware description and canonical URL
    if ( is_singular( 'post' ) ) {
        $post  = get_queried_object();
        $type  = 'article';
        $desc  = wp_strip_all_tags( get_the_excerpt( $post ) );
        $url   = get_permalink( $post );
        if ( has_post_thumbnail( $post ) ) {
            $thumb = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'bismika-featured-large' );
            if ( $thumb ) { $image = $thumb[0]; $image_w = $thumb[1]; $image_h = $thumb[2]; }
        }
    } elseif ( is_singular() ) {
        $desc = wp_strip_all_tags( get_the_excerpt() ) ?: wp_trim_words( wp_strip_all_tags( get_the_content() ), 30 );
        $url  = get_permalink();
    } elseif ( is_category() ) {
        $cat  = get_queried_object();
        $desc = $cat->description ?: sprintf( 'Articles about %s on %s', $cat->name, get_bloginfo( 'name' ) );
        $url  = get_category_link( $cat->term_id );
    } elseif ( is_tag() ) {
        $tag  = get_queried_object();
        $desc = $tag->description ?: sprintf( 'Posts tagged "%s" on %s', $tag->name, get_bloginfo( 'name' ) );
        $url  = get_tag_link( $tag->term_id );
    } elseif ( is_author() ) {
        $author = get_queried_object();
        $desc   = $author->description ?: sprintf( 'Articles by %s on %s', $author->display_name, get_bloginfo( 'name' ) );
        $url    = get_author_posts_url( $author->ID );
    } elseif ( is_search() ) {
        $desc = sprintf( 'Search results for "%s" on %s', esc_html( get_search_query() ), get_bloginfo( 'name' ) );
        $url  = get_search_link();
    } elseif ( is_front_page() ) {
        $desc = get_bloginfo( 'description' );
        $url  = home_url( '/' );
    } else {
        $desc = get_the_archive_description() ?: get_bloginfo( 'description' );
        $url  = home_url( add_query_arg( [] ) );
    }

    // Truncate description to ~160 chars for SERP
    if ( mb_strlen( $desc ) > 160 ) {
        $desc = wp_trim_words( $desc, 25, '…' );
    }

    // Standard meta description tag
    echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";

    // Open Graph
    echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
    echo '<meta property="og:image:width" content="' . absint( $image_w ) . '">' . "\n";
    echo '<meta property="og:image:height" content="' . absint( $image_h ) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
    // Twitter Card
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
}, 6 );

/*
 * Heading ID injection for Table of Contents and passage indexing.
 * Adds unique anchor IDs to h2/h3 headings in single post content
 * for deep linking, TOC generation, and Google passage indexing.
 *
 * @since 2.1.0
 */
add_filter( 'the_content', function( $content ) {
    if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
        return $content;
    }
    return preg_replace_callback(
        '/<(h[23])([^>]*)>(.*?)<\/\1>/is',
        function( $matches ) {
            $tag   = $matches[1];
            $attrs = $matches[2];
            $text  = $matches[3];
            if ( preg_match( '/\bid=["\']/', $attrs ) ) {
                return $matches[0];
            }
            $id = sanitize_title( wp_strip_all_tags( $text ) );
            return sprintf( '<%s%s id="%s">%s</%s>', $tag, $attrs, esc_attr( $id ), $text, $tag );
        },
        $content
    );
}, 15 );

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
    if ( isset( $_GET['random'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['random'] ) ) ) {
        $args = [
            'post_type'      => 'post',
            'posts_per_page' => 1,
            // Intentional unseeded ORDER BY RAND() — this is a one-off redirect,
            // not a repeated page render, so a full table-scan is acceptable here.
            // The seeded-RAND optimisation in single.php is for cached related posts.
            'orderby'        => 'rand',
            'post_status'    => 'publish',
        ];
        $random_post = get_posts( $args );
        if ( ! empty( $random_post ) ) {
            wp_safe_redirect( get_permalink( $random_post[0]->ID ), 302 );
            exit;
        }
    }
} );

/**
 * Most Discussed sorting
 * URL: ?sort=most-commented sorts posts by comment count
 */
add_action( 'pre_get_posts', function( $query ) {
    if ( ! is_admin() && $query->is_main_query() && isset( $_GET['sort'] ) && 'most-commented' === sanitize_text_field( wp_unslash( $_GET['sort'] ) ) ) {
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

/*
 * Related-posts transient invalidation.
 * Deletes the cached related-post IDs for a post whenever it is saved,
 * so updated or newly categorised posts appear in related sections promptly.
 * The transient key mirrors the pattern in single.php.
 *
 * @since 2.5.2
 */
add_action( 'save_post', function( $post_id ) {
    if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
        return;
    }
    // Clear this post's own related cache for every possible count value (2–6).
    for ( $n = 2; $n <= 6; $n++ ) {
        delete_transient( 'bismika_related_' . $post_id . '_' . $n );
    }
} );

/*
 * Performance admin notice — server-side optimisations the theme cannot apply.
 * Displayed once to admins on the Dashboard; dismissed via transient.
 * Surfaces the three biggest wins identified in the April 2026 Lighthouse audit:
 *   1. Browser cache headers (all assets serving Cache-Control: no-store)
 *   2. Invasion.gif → <video> conversion (saves 382 KiB on front page)
 *   3. Font format upgrade (.woff → .woff2 for Bell MT and Adobe Arabic)
 *
 * @since 2.10.0
 */
add_action( 'admin_notices', function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    if ( get_transient( 'bismika_perf_notice_dismissed' ) ) {
        return;
    }
    // Only show on Dashboard and Themes screens.
    $screen = get_current_screen();
    if ( ! $screen || ! in_array( $screen->id, [ 'dashboard', 'themes', 'toplevel_page_bismika-options' ], true ) ) {
        return;
    }
    ?>
    <div class="notice notice-info is-dismissible" id="bismika-perf-notice">
        <p><strong>Bismika Allahuma — Server Performance Recommendations</strong></p>
        <p>The April 2026 Lighthouse audit identified the following improvements that require server-level changes (outside the theme):</p>
        <ol>
            <li><strong>Browser caching</strong> — All assets are served with no Cache-Control header (0 bytes cached on repeat visits). Add <code>mod_expires</code> or equivalent Nginx rules. Potential saving: 2,177&nbsp;KiB per repeat visitor.</li>
            <li><strong>Invasion.gif → video</strong> — The animated GIF used as a featured image on the front page is 571&nbsp;KiB. Converting it to an MP4/WebM <code>&lt;video&gt;</code> in the WordPress media library saves ~382&nbsp;KiB (67%) with better quality.</li>
            <li><strong>Font format upgrade</strong> — Bell MT and Adobe Arabic are served as .woff (uncompressed). Converting to .woff2 saves ~40% per font file. Use <code>fonttools</code> or an online converter, then replace the files in <code>assets/fonts/</code>.</li>
        </ol>
        <p><em>Mobile Performance score at baseline (v2.5.2): 52. Desktop: 92. These server fixes could raise mobile to 65–75.</em></p>
        <p><a href="<?php echo esc_url( admin_url( 'admin-post.php?action=bismika_dismiss_perf_notice&_wpnonce=' . wp_create_nonce( 'bismika_dismiss_perf' ) ) ); ?>" class="button">Dismiss</a></p>
    </div>
    <?php
} );

add_action( 'admin_post_bismika_dismiss_perf_notice', function () {
    check_admin_referer( 'bismika_dismiss_perf' );
    if ( current_user_can( 'manage_options' ) ) {
        set_transient( 'bismika_perf_notice_dismissed', 1, 30 * DAY_IN_SECONDS );
    }
    wp_safe_redirect( wp_get_referer() ?: admin_url() );
    exit;
} );
