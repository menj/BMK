<?php
/**
 * Ad slots — fixed-position AdSense units
 *
 * Replaces AdSense Auto ads with ad units the theme places in known spots:
 *
 *   in_content     Single posts, after paragraph N, repeating in long
 *                  articles; only between two plain paragraphs, never
 *                  beside a Qur'an verse, hadith or quotation
 *   after_content  Single posts, after the tags, only on articles too
 *                  short to carry an in-article ad
 *   archive        Archive and search grids, a full-width row after card N
 *   home           Home page, after The Latest and after Editor's Picks
 *
 * Mobile anchor: turn on Auto ads in AdSense with every format off except
 * "Anchor ads". The theme slots and the anchor then work together.
 *
 * Auto ads (3.0.89): when Auto ads place in-page units too, Theme Options,
 * Ads, Auto ads, "Fit Auto ads to the theme" frames each unit Google
 * places (assets/css/auto-ads.css): the column width, a hairline frame and
 * the label, a band of its own after the footer, unfilled units collapsed.
 * Google's own placement, sizes and ad code are left as they are.
 *
 * Script loading
 *   Google Site Kit normally prints the AdSense script (adsbygoogle.js). The
 *   theme reuses Site Kit's publisher ID and never prints a second copy. If
 *   Site Kit is absent or its "place AdSense code" setting is off, the theme
 *   prints the script itself using the publisher ID from Theme Options.
 *
 * Layout stability
 *   Each slot reserves its height up front (assets/css/ads.css) so the page
 *   does not jump when an ad arrives. assets/js/ads.js only fills slots when
 *   the AdSense script is actually on the page — Site Kit omits it on 404s,
 *   in non-production environments, for excluded users, or when consent
 *   blocks it — and removes the slots otherwise. Unfilled slots collapse.
 *
 * Settings: Appearance → Theme Options → Ads.
 * Per post: "Hide ads on this post" in the post editor sidebar.
 *
 * @package Bismika_Allahuma
 * @since   2.16.0
 * @since   3.0.0 Quote-aware placement, sidebar slot removed, block theme slots.
 */

defined( 'ABSPATH' ) || exit;

/* =============================================================
   1. SLOT DEFINITIONS
   ============================================================= */

/**
 * Slot registry: option-key prefix, label, and which formats it offers.
 *
 * @return array<string, array>
 */
function bismika_ad_slots() {
    return bismika_ad_slots_schema();
}

/* =============================================================
   2. SITE KIT DETECTION
   Mirrors Site Kit's own tag guards (includes/Modules/AdSense/*_Guard.php)
   so server-side decisions match whether its script will print.
   ============================================================= */

/**
 * Site Kit's AdSense settings, or null when Site Kit / its AdSense module is inactive.
 *
 * @return array|null
 */
function bismika_ads_sitekit_settings() {
    if ( ! defined( 'GOOGLESITEKIT_VERSION' ) ) {
        return null;
    }
    $active = (array) get_option( 'googlesitekit_active_modules', [] );
    if ( ! in_array( 'adsense', $active, true ) ) {
        return null;
    }
    $settings = get_option( 'googlesitekit_adsense_settings', [] );
    return is_array( $settings ) ? $settings : null;
}

/**
 * Whether Site Kit is configured to print the AdSense script.
 */
function bismika_ads_sitekit_places_script() {
    $s = bismika_ads_sitekit_settings();
    return $s && ! empty( $s['useSnippet'] ) && ! empty( $s['clientID'] );
}

/**
 * Publisher ID (ca-pub-…): Theme Options value, else Site Kit's.
 */
function bismika_ads_client() {
    $client = (string) bismika_opt( 'bismika_ads_client' );
    if ( '' === $client ) {
        $s      = bismika_ads_sitekit_settings();
        $client = $s && ! empty( $s['clientID'] ) ? (string) $s['clientID'] : '';
    }
    return bismika_sanitize_ad_client( $client );
}

/* =============================================================
   3. SHOULD ADS SHOW ON THIS REQUEST?
   ============================================================= */

/**
 * Whether ad slots may render for this request and viewer.
 */
function bismika_ads_active() {
    static $active = null;
    if ( null !== $active ) {
        return $active;
    }
    $active = false;

    if ( ! bismika_opt( 'bismika_ads_enabled' ) || '' === bismika_ads_client() ) {
        return false;
    }
    if ( is_admin() || is_feed() || is_404() || is_embed() || is_customize_preview() ) {
        return false;
    }
    // Theme option: keep editors' view ad-free.
    if ( bismika_opt( 'bismika_ads_hide_editors' ) && current_user_can( 'edit_posts' ) ) {
        return false;
    }
    // Honour Site Kit's "Exclude from Ads" choices when it supplies the script.
    $sk = bismika_ads_sitekit_settings();
    if ( $sk && bismika_ads_sitekit_places_script() && ! empty( $sk['autoAdsDisabled'] ) ) {
        $excluded = (array) $sk['autoAdsDisabled'];
        if ( ( in_array( 'loggedinUsers', $excluded, true ) && is_user_logged_in() )
            || ( in_array( 'contentCreators', $excluded, true ) && current_user_can( 'edit_posts' ) ) ) {
            return false;
        }
    }
    // Per-post opt-out.
    if ( is_singular() && get_post_meta( get_queried_object_id(), '_bismika_hide_ads', true ) ) {
        return false;
    }

    /**
     * Filters whether theme ad slots render on this request.
     *
     * @param bool $active
     */
    $active = (bool) apply_filters( 'bismika_ads_active', true );
    return $active;
}

/**
 * Whether a given slot is switched on and has an ad unit ID.
 */
function bismika_ad_slot_enabled( $name ) {
    $slots = bismika_ad_slots();
    if ( ! isset( $slots[ $name ] ) ) {
        return false;
    }
    $key = $slots[ $name ]['key'];
    return (bool) bismika_opt( $key . '_on' ) && '' !== (string) bismika_opt( $key . '_slot' );
}

/**
 * Whether any slot is configured (used to decide on loading ads.css/js).
 */
function bismika_ads_any_slot_enabled() {
    foreach ( array_keys( bismika_ad_slots() ) as $name ) {
        if ( bismika_ad_slot_enabled( $name ) ) {
            return true;
        }
    }
    return false;
}

/* =============================================================
   4. MARKUP
   ============================================================= */

/**
 * HTML for one ad slot, or '' when it should not render.
 *
 * @param string $name Slot name from bismika_ad_slots().
 * @return string
 */
function bismika_get_ad( $name ) {
    if ( ! bismika_ads_active() || ! bismika_ad_slot_enabled( $name ) ) {
        return '';
    }
    $slots   = bismika_ad_slots();
    $key     = $slots[ $name ]['key'];
    $unit    = preg_replace( '/\D/', '', (string) bismika_opt( $key . '_slot' ) );
    $format  = (string) bismika_opt( $key . '_format', $slots[ $name ]['formats'][0] );
    $format  = in_array( $format, $slots[ $name ]['formats'], true ) ? $format : $slots[ $name ]['formats'][0];

    $attrs = [
        'class'          => 'adsbygoogle',
        'style'          => 'display:block' . ( 'in-article' === $format ? ';text-align:center' : '' ),
        'data-ad-client' => bismika_ads_client(),
        'data-ad-slot'   => $unit,
    ];
    if ( 'in-article' === $format ) {
        $attrs['data-ad-layout'] = 'in-article';
        $attrs['data-ad-format'] = 'fluid';
    } else {
        $attrs['data-ad-format']             = 'auto';
        $attrs['data-full-width-responsive'] = 'true';
    }

    $ins = '<ins';
    foreach ( $attrs as $attr => $value ) {
        $ins .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
    }
    $ins .= '></ins>';

    $label = bismika_opt( 'bismika_ads_label' )
        ? '<span class="bismika-ad__label">' . esc_html__( 'Advertisement', 'bismika' ) . '</span>'
        : '';

    $html = sprintf(
        '<div class="bismika-ad bismika-ad--%1$s" data-ad-slot-name="%2$s">%3$s%4$s</div>',
        esc_attr( str_replace( '_', '-', $name ) ),
        esc_attr( $name ),
        $label,
        $ins
    );

    /**
     * Filters the markup of a theme ad slot.
     *
     * @param string $html
     * @param string $name Slot name.
     */
    return (string) apply_filters( 'bismika_ad_html', $html, $name );
}

/**
 * Echo an ad slot.
 */
function bismika_the_ad( $name ) {
    echo bismika_get_ad( $name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above.
}

/**
 * Archive grids: call after each card with the 1-based card count.
 * Renders the archive slot once, after card N.
 */
function bismika_ad_after_card( $count ) {
    $after = max( 1, (int) bismika_opt( 'bismika_ads_archive_after' ) );
    if ( (int) $count === $after ) {
        bismika_the_ad( 'archive' );
    }
}

/* =============================================================
   5. IN-CONTENT PLACEMENT
   Counts only top-level paragraphs, so ads never land inside quotes,
   lists, tables, columns or other nested blocks, and always leaves at
   least two paragraphs after the last ad.
   ============================================================= */

add_filter( 'the_content', 'bismika_ads_insert_in_content', 25 );
function bismika_ads_insert_in_content( $content ) {
    if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
        return $content;
    }
    $unit = bismika_get_ad( 'in_content' );
    if ( '' === $unit ) {
        return $content;
    }

    $ends   = bismika_ads_paragraph_ends( $content );
    $total  = count( $ends );
    $after  = max( 1, (int) bismika_opt( 'bismika_ads_incontent_after' ) );
    $repeat = max( 0, (int) bismika_opt( 'bismika_ads_incontent_repeat' ) );
    $max    = max( 1, (int) bismika_opt( 'bismika_ads_incontent_max' ) );

    $at   = [];
    $last = -1;
    for ( $n = $after; $n <= $total - 2 && count( $at ) < $max; $n++ ) {
        // Only between two plain paragraphs: never beside a quote, verse or hadith.
        if ( ! $ends[ $n - 1 ]['between'] ) {
            continue;
        }
        if ( $last > 0 && ( 0 === $repeat || $n - $last < $repeat ) ) {
            if ( 0 === $repeat ) {
                break;
            }
            continue;
        }
        $at[] = $ends[ $n - 1 ]['offset'];
        $last = $n;
    }
    foreach ( array_reverse( $at ) as $offset ) {
        $content = substr_replace( $content, $unit, $offset, 0 );
    }
    if ( $at ) {
        $GLOBALS['bismika_incontent_ads_placed'] = count( $at );
    }
    return $content;
}

/**
 * Byte offsets just after each top-level </p> in rendered HTML.
 *
 * @param string $html
 * @return int[]
 */
function bismika_ads_paragraph_ends( $html ) {
    $ends  = [];
    $depth = 0;
    $containers = 'blockquote|ul|ol|table|figure|div|aside|details|section|pre|nav|form|h[1-6]|hr';
    if ( ! preg_match_all( '#<(/?)(' . $containers . '|p)\b[^>]*>#i', $html, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
        return $ends;
    }
    $pending = null; // Index in $ends of the last top-level </p>, waiting for its next sibling.
    $open_q  = false; // Whether the top-level paragraph being read quotes a critic.
    foreach ( $m as $tag ) {
        $closing = '/' === $tag[1][0];
        $name    = strtolower( $tag[2][0] );
        if ( 0 === $depth && ! $closing ) {
            $is_quote = 'p' === $name && bismika_ads_is_quote_paragraph( substr( $html, $tag[0][1] + strlen( $tag[0][0] ), 120 ) );
            if ( null !== $pending ) {
                // An ad may sit here only between two plain paragraphs.
                $ends[ $pending ]['between'] = ( 'p' === $name && ! $is_quote && ! $ends[ $pending ]['quote'] );
                $pending = null;
            }
            if ( 'p' === $name ) {
                $open_q = $is_quote;
            }
        }
        if ( 'p' === $name ) {
            if ( $closing && 0 === $depth ) {
                $ends[]  = [ 'offset' => $tag[0][1] + strlen( $tag[0][0] ), 'between' => false, 'quote' => $open_q ];
                $pending = count( $ends ) - 1;
            }
            continue;
        }
        if ( 'hr' === $name ) {
            continue;
        }
        $depth = $closing ? max( 0, $depth - 1 ) : $depth + 1;
    }
    return $ends;
}

/**
 * Whether a paragraph's opening text marks it as a quotation: older
 * articles set a critic's words in Courier spans, and some paragraphs
 * open with Arabic script (a verse or hadith).
 *
 * @param string $start First characters after the opening <p> tag.
 * @return bool
 */
function bismika_ads_is_quote_paragraph( $start ) {
    if ( preg_match( '#^\s*<(span|em|code)\b[^>]*(courier|monospace)#i', $start ) ) {
        return true;
    }
    if ( preg_match( '#^\s*<(span|q)\b[^>]*(lang="ar"|bismika-quran|bismika-hadith|class="arabic)#i', $start ) ) {
        return true;
    }
    return (bool) preg_match( '#^\s*(<[^>]+>\s*)*[\x{0600}-\x{06FF}]#u', $start );
}

/* =============================================================
   6. ASSETS
   ============================================================= */

add_action( 'wp_enqueue_scripts', 'bismika_ads_enqueue', 20 );
function bismika_ads_enqueue() {
    if ( ! bismika_ads_active() || ! bismika_ads_any_slot_enabled() ) {
        return;
    }
    wp_enqueue_style( 'bismika-ads', BISMIKA_URI . '/assets/css/ads.css', [], BISMIKA_VERSION );
    wp_enqueue_script( 'bismika-ads', BISMIKA_URI . '/assets/js/ads.js', [], BISMIKA_VERSION, [ 'in_footer' => true, 'strategy' => 'defer' ] );
}

/*
 * "Hide ads on this post" stops Site Kit's AdSense script on that post
 * (3.0.90). The theme's own slots already honoured the switch, but Auto
 * ads come from the script Site Kit prints on every page, so they kept
 * appearing. Site Kit's own filters block its tag on a page; its ad
 * blocking recovery message, which needs the AdSense script, goes with it.
 */
function bismika_ads_post_hidden() {
    return is_singular() && (bool) get_post_meta( get_queried_object_id(), '_bismika_hide_ads', true );
}
add_filter( 'googlesitekit_adsense_tag_blocked', static function ( $blocked ) {
    return $blocked || bismika_ads_post_hidden();
} );
add_filter( 'googlesitekit_adsense_tag_amp_blocked', static function ( $blocked ) {
    return $blocked || bismika_ads_post_hidden();
} );

/*
 * Auto ads framed to fit the theme (3.0.89). Loads wherever the AdSense
 * script can be on the page: printed by Site Kit, or by the theme.
 */
add_action( 'wp_enqueue_scripts', 'bismika_ads_auto_enqueue', 21 );
function bismika_ads_auto_enqueue() {
    if ( ! bismika_opt( 'bismika_ads_auto_fit' ) || is_admin() || is_feed() || is_embed() || bismika_ads_post_hidden() ) {
        return;
    }
    if ( ! bismika_ads_sitekit_places_script() && ! ( bismika_ads_active() && bismika_ads_any_slot_enabled() ) ) {
        return;
    }
    wp_enqueue_style( 'bismika-auto-ads', BISMIKA_URI . '/assets/css/auto-ads.css', [], BISMIKA_VERSION );
    $label = bismika_opt( 'bismika_ads_label' ) ? __( 'Advertisement', 'bismika' ) : '';
    wp_add_inline_style( 'bismika-auto-ads', ':root{--bm-ad-label:' . ( '' === $label ? 'none' : wp_json_encode( $label ) ) . ';}' );
}

/*
 * Print the AdSense script only when Site Kit will not.
 */
add_action( 'wp_head', 'bismika_ads_print_script', 5 );
function bismika_ads_print_script() {
    if ( bismika_ads_sitekit_places_script() || ! bismika_ads_active() || ! bismika_ads_any_slot_enabled() ) {
        return;
    }
    wp_print_script_tag( [
        'async'       => true,
        'src'         => 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . rawurlencode( bismika_ads_client() ),
        'crossorigin' => 'anonymous',
    ] );
}

/* =============================================================
   7. PER-POST OPT-OUT
   ============================================================= */

add_action( 'init', function () {
    register_post_meta( 'post', '_bismika_hide_ads', [
        'type'          => 'boolean',
        'single'        => true,
        'show_in_rest'  => true,
        'default'       => false,
        'auth_callback' => static function () {
            return current_user_can( 'edit_posts' );
        },
    ] );
} );

add_action( 'add_meta_boxes_post', function () {
    // 3.0.90: also when only Site Kit's Auto ads run, since the switch now stops those too.
    if ( ! bismika_opt( 'bismika_ads_enabled' ) && ! bismika_ads_sitekit_places_script() ) {
        return;
    }
    add_meta_box( 'bismika_ads', __( 'Ads', 'bismika' ), 'bismika_ads_meta_box_render', 'post', 'side', 'low' );
} );

function bismika_ads_meta_box_render( $post ) {
    wp_nonce_field( 'bismika_ads_meta_' . $post->ID, 'bismika_ads_meta_nonce' );
    $hidden = (bool) get_post_meta( $post->ID, '_bismika_hide_ads', true );
    ?>
    <label>
        <input type="checkbox" name="bismika_hide_ads" value="1" <?php checked( $hidden ); ?>>
        <?php esc_html_e( 'Hide ads on this post', 'bismika' ); ?>
    </label>
    <p class="description"><?php esc_html_e( 'The theme’s ad slots and Google’s Auto ads, the anchor ad included.', 'bismika' ); ?></p>
    <?php
}

add_action( 'save_post_post', function ( $post_id ) {
    if ( ! isset( $_POST['bismika_ads_meta_nonce'] )
        || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_ads_meta_nonce'] ) ), 'bismika_ads_meta_' . $post_id )
        || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
        || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    if ( ! empty( $_POST['bismika_hide_ads'] ) ) {
        update_post_meta( $post_id, '_bismika_hide_ads', true );
    } else {
        delete_post_meta( $post_id, '_bismika_hide_ads' );
    }
} );

/* =============================================================
   8. ADMIN STATUS (shown on the Ads tab)
   ============================================================= */

/**
 * Human-readable setup status for Theme Options → Ads.
 *
 * @return array{type:string,message:string}
 */
function bismika_ads_status() {
    $client = bismika_ads_client();
    if ( bismika_ads_sitekit_places_script() ) {
        return [
            'type'    => 'ok',
            /* translators: %s: AdSense publisher ID */
            'message' => sprintf( __( 'Site Kit is loading the AdSense script for %s. The theme will use it and will not load a second copy.', 'bismika' ), $client ),
        ];
    }
    if ( '' === $client ) {
        return [
            'type'    => 'warn',
            'message' => __( 'No AdSense publisher ID found. Connect AdSense in Site Kit, or enter your publisher ID below.', 'bismika' ),
        ];
    }
    if ( bismika_ads_sitekit_settings() ) {
        return [
            'type'    => 'info',
            /* translators: %s: AdSense publisher ID */
            'message' => sprintf( __( 'Site Kit\'s "Place AdSense code" setting is off, so the theme will load the AdSense script for %s itself.', 'bismika' ), $client ),
        ];
    }
    return [
        'type'    => 'info',
        /* translators: %s: AdSense publisher ID */
        'message' => sprintf( __( 'Site Kit not detected. The theme will load the AdSense script for %s itself.', 'bismika' ), $client ),
    ];
}
