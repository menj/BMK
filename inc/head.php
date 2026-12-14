<?php
/**
 * inc/head.php: document head output and small runtime features.
 *
 * Analytics or GTM, custom head code, copy protection, MyWOT badge,
 * theme-color, canonical URL, meta description and Open Graph tags,
 * heading anchors for deep links. Moved out of functions.php in 3.0.0.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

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
    if ( ! $id || bismika_sitekit_analytics() ) return;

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
remove_action( 'wp_head', 'wp_generator' );

/*
 * Enhancement: Conditional preconnect for Google Tag Manager / GA4.
 * Only emitted when an analytics ID is configured in Theme Options → Advanced.
 * Establishes the TCP+TLS connection to googletagmanager.com ~200ms earlier.
 * @since 2.6.0
 */
add_action( 'wp_head', function() {
    if ( bismika_opt( 'bismika_analytics_id' ) && ! bismika_sitekit_analytics() ) {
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
    echo '<meta name="theme-color" media="(prefers-color-scheme: light)" content="#15274c">' . "\n";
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
    // 3.0.1: step aside only when an SEO plugin prints (an unconnected Rank Math prints nothing).
    if ( bismika_seo_plugin_prints() ) {
        return; // SEO plugin handles it.
    }

    if ( is_singular() ) {
        // Core already prints a canonical for singular content, including split pages.
        if ( false !== has_action( 'wp_head', 'rel_canonical' ) ) {
            return;
        }
        $canonical = wp_get_canonical_url( get_queried_object_id() );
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

    if ( ! $canonical || is_wp_error( $canonical ) ) {
        return;
    }

    // On paginated pages point to the paginated URL, not page 1, to avoid
    // consolidating paginated archives into a single thin page.
    $paged = get_query_var( 'paged' );
    if ( $paged > 1 && ! is_singular() ) {
        $canonical = user_trailingslashit( trailingslashit( $canonical ) . 'page/' . $paged );
    }

    echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
}, 5 );

/**
 * Keep the known Answering Islam referral out of canonical URLs only.
 * Do not redirect visits or strip unrelated query arguments.
 */
function bismika_clean_referral_canonical( $canonical ) {
    if ( ! is_string( $canonical ) || '' === $canonical ) {
        return $canonical;
    }
    $query = wp_parse_url( $canonical, PHP_URL_QUERY );
    if ( ! is_string( $query ) ) {
        return $canonical;
    }
    parse_str( $query, $args );
    if ( isset( $args['ref'] ) && 'answeringislam.blog' === $args['ref'] ) {
        return remove_query_arg( 'ref', $canonical );
    }
    return $canonical;
}
add_filter( 'rank_math/frontend/canonical', 'bismika_clean_referral_canonical', 20 );
add_filter( 'get_canonical_url', 'bismika_clean_referral_canonical', 20 );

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
    // 3.0.1: step aside only when an SEO plugin prints (an unconnected Rank Math prints nothing).
    if ( bismika_seo_plugin_prints() ) return;

    $title = wp_get_document_title();
    $image   = BISMIKA_URI . "/assets/images/logo-512.png";
    $image_w = 512;
    $image_h = 512;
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

    // 3.0.317: a description fits a results line (155 characters), cut at a word.
    $desc = bismika_seo_cut( $desc, BISMIKA_SEO_DESC_MAX );
    if ( '' === $desc ) {
        $desc = bismika_seo_cut( get_bloginfo( 'description' ), BISMIKA_SEO_DESC_MAX );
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

/*
 * No shortlink. The ?p= address it prints answers with a redirect, which
 * site crawlers report on every article. The article's own address is the
 * canonical one.
 *
 * @since 3.0.1
 */
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

