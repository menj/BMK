<?php
/**
 * Bismika Allahuma — Theme Options (admin page)
 *
 * Tabbed admin page under Appearance → Theme Options.
 * All settings stored as theme_mods so they travel with the theme on export.
 *
 * Tabs:
 *   1. Footer       — description, copyright, legal notice
 *   2. Social Media — YouTube, Facebook, X (Twitter), Telegram, WhatsApp, LinkedIn, Reddit
 *   3. Header       — support button URL
 *   4. Homepage     — post counts (permanent + category sections), category assignments, title overrides
 *   5. Single Posts — related posts, post navigation
 *   6. Advanced     — infinite scroll, MyWOT, copy protection, analytics, custom head code
 *
 * @since 1.3.0
 * @since 1.4.0  Added LinkedIn, Reddit, Support URL fields; design alignment fixes.
 * @since 1.5.0  Added category assignment dropdowns; completed missing social/advanced fields.
 * @since 1.5.5 Fixed excerpt length not consumed; added topic row count; updated hint text.
 * @since 2.0.3  Added RankMath detection and fixed alignment issues.
 */

defined( 'ABSPATH' ) || exit;

/* =============================================================
   DEFAULTS
   ============================================================= */
function bismika_option_defaults() {
    return [
        // Footer
        'bismika_footer_description' => 'Enter your site description in Theme Options.',
        'bismika_copyright'          => '&copy; 2003&ndash;' . gmdate( 'Y' ) . ' Bismika Allahuma: Muslim Responses to Anti-Islam Polemics. All rights reserved.',
        'bismika_legal_notice'       => 'Independent and non-sponsored.',

        // Social
        'bismika_social_youtube'   => '',
        'bismika_social_facebook'  => '',
        'bismika_social_twitter'   => '',
        'bismika_social_telegram'  => '',
        'bismika_social_whatsapp'  => '',
        'bismika_social_linkedin'  => '',
        'bismika_social_reddit'    => '',
        'bismika_social_pinterest'  => '',
        'bismika_social_threads'   => '',
        'bismika_social_mastodon'  => '',
        'bismika_social_truth'    => '',

        // Homepage — permanent sections post counts
        'bismika_count_opinions'     => 4,
        'bismika_count_polemics'     => 4,
        'bismika_count_latest'       => 4,

        // Homepage — category section post counts
        'bismika_count_islam'        => 5,
        'bismika_count_christianity' => 5,
        'bismika_count_history'      => 5,
        'bismika_count_bible'        => 5,
        'bismika_count_allah'        => 5,
        'bismika_count_muhammad'     => 5,
        'bismika_count_quran'        => 5,
        'bismika_count_hadith'       => 5,

        // Homepage — category assignments (term IDs)
        'bismika_cat_opinions'     => 23,
        'bismika_cat_polemics'     => 25,
        'bismika_cat_islam'        => 15,
        'bismika_cat_christianity' => 9,
        'bismika_cat_history'      => 13,
        'bismika_cat_allah'        => 14,
        'bismika_cat_muhammad'     => 21,
        'bismika_cat_quran'        => 57,
        'bismika_cat_hadith'       => 16,
        'bismika_cat_bible'        => 4,

        // Homepage — section title overrides (empty = use default)
        'bismika_title_opinions'     => '',
        'bismika_title_polemics'     => '',
        'bismika_title_latest'       => '',
        'bismika_title_islam'        => '',
        'bismika_title_christianity' => '',
        'bismika_title_history'      => '',
        'bismika_title_allah'        => '',
        'bismika_title_muhammad'     => '',
        'bismika_title_quran'        => '',
        'bismika_title_hadith'       => '',
        'bismika_title_bible'        => '',

        // Homepage — counts
        'bismika_posts_per_section' => 4,
        'bismika_topic_row_count'   => 5,
        'bismika_excerpt_length'    => 25,

        // Single posts
        'bismika_show_related'   => 1,
        'bismika_related_count'  => 3,
        'bismika_show_post_nav'  => 1,

        // Advanced
        'bismika_support_url'     => '',
        'bismika_infinite_scroll' => 1,
        'bismika_show_mywot'      => 1,
        'bismika_analytics_id'    => '',
        'bismika_head_code'       => '',
        'bismika_copy_protect'    => 0,

        // Glossary auto-linking (opt-in, default off — see inc/glossary-linker.php)
        'bismika_glossary_autolink' => 0,

        // Seasonal icon (none, ramadan, eid-fitri, hijri)
        'bismika_seasonal_icon'   => '',
    ];
}

/* =============================================================
   HELPER: get option with default fallback
   ============================================================= */
function bismika_opt( $key, $fallback = null ) {
    $defaults = bismika_option_defaults();
    $default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : ( $fallback !== null ? $fallback : '' );
    return get_theme_mod( $key, $default );
}

/* =============================================================
   HELPER: sanitize custom head code
   ============================================================= */
function bismika_sanitize_head_code( $code ) {
    $allowed = array_merge( wp_kses_allowed_html( 'post' ), [
        'script'   => [ 'type' => true, 'src' => true, 'async' => true, 'defer' => true, 'id' => true ],
        'style'    => [ 'type' => true, 'id' => true ],
        'meta'     => [ 'name' => true, 'content' => true, 'property' => true, 'charset' => true, 'http-equiv' => true ],
        'link'     => [ 'rel' => true, 'href' => true, 'type' => true, 'media' => true ],
        'noscript' => [],
    ] );
    return wp_kses( $code, $allowed );
}

/* =============================================================
   HELPER: render a category <select> dropdown
   ============================================================= */
function bismika_category_dropdown( $field_name, $selected_id ) {
    $cats = get_categories( [
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ] );
    ?>
    <select id="<?php echo esc_attr( $field_name ); ?>" name="<?php echo esc_attr( $field_name ); ?>">
        <option value="0"><?php esc_html_e( '— None (disable) —', 'bismika' ); ?></option>
        <?php foreach ( $cats as $cat ) : ?>
        <option value="<?php echo esc_attr( $cat->term_id ); ?>" <?php selected( $selected_id, $cat->term_id ); ?>>
            <?php echo esc_html( $cat->name ); ?> (<?php echo esc_html( $cat->count ); ?>)
        </option>
        <?php endforeach; ?>
    </select>
    <?php
}

/* =============================================================
   REGISTER ADMIN PAGE
   ============================================================= */
add_action( 'admin_menu', function () {
    add_theme_page(
        __( 'Theme Options', 'bismika' ),
        __( 'Theme Options', 'bismika' ),
        'edit_theme_options',
        'bismika-theme-options',
        'bismika_render_options_page'
    );
} );

/* =============================================================
   ENQUEUE ADMIN ASSETS (this page only)
   ============================================================= */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( 'appearance_page_bismika-theme-options' !== $hook ) {
        return;
    }

    wp_enqueue_style(
        'bismika-admin-options',
        BISMIKA_URI . '/assets/css/admin-options.css',
        [],
        BISMIKA_VERSION
    );
    wp_enqueue_script(
        'bismika-admin-options',
        BISMIKA_URI . '/assets/js/admin-options.js',
        [],
        BISMIKA_VERSION,
        true
    );
} );

/* =============================================================
   SAVE HANDLER
   ============================================================= */
add_action( 'admin_init', function () {
    if ( ! isset( $_POST['bismika_options_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_options_nonce'] ) ), 'bismika_save_options' ) ) {
        return;
    }
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        return;
    }

    $defaults   = bismika_option_defaults();
    $sanitizers = [
        // Footer
        'bismika_footer_description' => 'wp_kses_post',
        'bismika_copyright'          => 'wp_kses_post',
        'bismika_legal_notice'       => 'wp_kses_post',
        // Social
        'bismika_social_youtube'   => 'esc_url_raw',
        'bismika_social_facebook'  => 'esc_url_raw',
        'bismika_social_twitter'   => 'esc_url_raw',
        'bismika_social_telegram'  => 'esc_url_raw',
        'bismika_social_whatsapp'  => 'esc_url_raw',
        'bismika_social_linkedin'  => 'esc_url_raw',
        'bismika_social_reddit'    => 'esc_url_raw',
        'bismika_social_pinterest'  => 'esc_url_raw',
        'bismika_social_threads'   => 'esc_url_raw',
        'bismika_social_mastodon'  => 'esc_url_raw',
        'bismika_social_truth'    => 'esc_url_raw',

        // Section post counts
        'bismika_count_opinions'     => 'absint',
        'bismika_count_polemics'     => 'absint',
        'bismika_count_latest'       => 'absint',
        'bismika_count_islam'        => 'absint',
        'bismika_count_christianity' => 'absint',
        'bismika_count_history'      => 'absint',
        'bismika_count_allah'        => 'absint',
        'bismika_count_muhammad'     => 'absint',
        'bismika_count_quran'        => 'absint',
        'bismika_count_hadith'       => 'absint',
        'bismika_count_bible'        => 'absint',

        // Category assignments
        'bismika_cat_opinions'     => 'absint',
        'bismika_cat_polemics'     => 'absint',
        'bismika_cat_islam'        => 'absint',
        'bismika_cat_christianity' => 'absint',
        'bismika_cat_history'      => 'absint',
        'bismika_cat_allah'        => 'absint',
        'bismika_cat_muhammad'     => 'absint',
        'bismika_cat_quran'        => 'absint',
        'bismika_cat_hadith'       => 'absint',
        'bismika_cat_bible'        => 'absint',

        // Section title overrides
        'bismika_title_opinions'     => 'sanitize_text_field',
        'bismika_title_polemics'     => 'sanitize_text_field',
        'bismika_title_latest'       => 'sanitize_text_field',
        'bismika_title_islam'        => 'sanitize_text_field',
        'bismika_title_christianity' => 'sanitize_text_field',
        'bismika_title_history'      => 'sanitize_text_field',
        'bismika_title_allah'        => 'sanitize_text_field',
        'bismika_title_muhammad'     => 'sanitize_text_field',
        'bismika_title_quran'        => 'sanitize_text_field',
        'bismika_title_hadith'       => 'sanitize_text_field',
        'bismika_title_bible'        => 'sanitize_text_field',
        // Counts
        'bismika_posts_per_section' => 'absint',
        'bismika_topic_row_count'   => 'absint',
        'bismika_excerpt_length'    => 'absint',
        // Single posts
        'bismika_show_related'  => 'absint',
        'bismika_related_count' => 'absint',
        'bismika_show_post_nav' => 'absint',
        // Advanced
        'bismika_support_url'     => 'esc_url_raw',
        'bismika_infinite_scroll' => 'absint',
        'bismika_show_mywot'      => 'absint',
        'bismika_analytics_id'    => 'sanitize_text_field',
        'bismika_head_code'       => 'bismika_sanitize_head_code',
        'bismika_copy_protect'    => 'absint',
        'bismika_glossary_autolink' => 'absint',
        'bismika_seasonal_icon'   => 'sanitize_text_field',
    ];

    // Checkbox keys — absent from POST means unchecked (0).
    $checkboxes = [
        'bismika_show_related', 'bismika_show_post_nav',
        'bismika_infinite_scroll', 'bismika_show_mywot', 'bismika_copy_protect',
        'bismika_glossary_autolink',
    ];

    /*
     * Track changes for the audit log (@since 2.14.0). Sensitive fields
     * are recorded as "changed" without their values; everything else is
     * not logged at all unless changed. The log line is a single
     * error_log() entry summarising who changed which keys.
     */
    $sensitive_keys = [ 'bismika_head_code', 'bismika_analytics_id' ];
    $changed_keys   = [];

    foreach ( $sanitizers as $key => $callback ) {
        if ( in_array( $key, $checkboxes, true ) ) {
            $value = isset( $_POST[ $key ] ) ? 1 : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.
        } else {
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized via $callback.
            $value = isset( $_POST[ $key ] ) ? call_user_func( $callback, wp_unslash( $_POST[ $key ] ) ) : ( $defaults[ $key ] ?? '' );
        }

        // Clamp numeric fields.
        if ( 'bismika_posts_per_section' === $key ) {
            $value = max( 2, min( 8, (int) $value ) );
        }
        if ( 'bismika_topic_row_count' === $key ) {
            $value = max( 2, min( 10, (int) $value ) );
        }
        if ( 'bismika_excerpt_length' === $key ) {
            $value = max( 10, min( 80, (int) $value ) );
        }
        if ( 'bismika_related_count' === $key ) {
            $value = max( 2, min( 6, (int) $value ) );
        }

        $previous = get_theme_mod( $key, $defaults[ $key ] ?? '' );
        if ( $previous !== $value ) {
            $changed_keys[] = $key;
        }

        set_theme_mod( $key, $value );
    }

    if ( ! empty( $changed_keys ) ) {
        $user      = wp_get_current_user();
        $user_desc = $user && $user->ID ? ( $user->user_login . ' (id=' . $user->ID . ')' ) : 'unknown';
        $sensitive = array_values( array_intersect( $changed_keys, $sensitive_keys ) );
        $regular   = array_values( array_diff( $changed_keys, $sensitive_keys ) );
        $summary   = '[Bismika Audit] Theme Options changed by ' . $user_desc
            . '; keys=' . implode( ',', $regular );
        if ( ! empty( $sensitive ) ) {
            $summary .= '; sensitive=' . implode( ',', $sensitive );
        }
        error_log( $summary );
    }

    $tab = isset( $_POST['ba_active_tab'] ) ? sanitize_key( wp_unslash( $_POST['ba_active_tab'] ) ) : 'footer';
    set_transient( 'bismika_options_saved_' . get_current_user_id(), 1, 30 );
    wp_safe_redirect( add_query_arg( [
        'page' => 'bismika-theme-options',
        'tab'  => $tab,
    ], admin_url( 'themes.php' ) ) );
    exit;
} );

/* =============================================================
   RENDER PAGE
   ============================================================= */
function bismika_render_options_page() {
    $active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'footer'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $tabs = [
        'footer'   => __( 'Footer',       'bismika' ),
        'social'   => __( 'Social Media', 'bismika' ),
        'header'   => __( 'Header',       'bismika' ),
        'homepage' => __( 'Homepage',     'bismika' ),
        'single'   => __( 'Single Posts', 'bismika' ),
        'advanced' => __( 'Advanced',     'bismika' ),
    ];

    // Default section labels.
    $section_defaults = [
        'opinions'     => __( 'Opinions | Editorial', 'bismika' ),
        'polemics'     => __( 'Polemics',              'bismika' ),
        'latest'       => __( 'The Latest',            'bismika' ),
        'islam'        => __( 'Islam (Row 1)',         'bismika' ),
        'christianity' => __( 'Christianity (Row 1)',  'bismika' ),
        'history'      => __( 'History (Row 1)',       'bismika' ),
        'bible'        => __( 'Bible (Row 1)',         'bismika' ),
        'allah'        => __( 'Allah (God) (Row 2)',   'bismika' ),
        'muhammad'     => __( 'Muhammad (Row 2)',      'bismika' ),
        'quran'        => __( "Qur'an (Row 2)",        'bismika' ),
        'hadith'       => __( 'Hadith (Row 2)',        'bismika' ),
    ];

    // Category sections for assignment dropdowns
    $category_sections = [
        'opinions'     => __( 'Opinions | Editorial', 'bismika' ),
        'polemics'     => __( 'Polemics', 'bismika' ),
        'islam'        => __( 'Islam', 'bismika' ),
        'christianity' => __( 'Christianity', 'bismika' ),
        'history'      => __( 'History', 'bismika' ),
        'bible'        => __( 'Bible', 'bismika' ),
        'allah'        => __( 'Allah (God)', 'bismika' ),
        'muhammad'     => __( 'Muhammad', 'bismika' ),
        'quran'        => __( "Qur'an", 'bismika' ),
        'hadith'       => __( 'Hadith', 'bismika' ),
    ];
    ?>
    <div class="wrap ba-options-wrap">

        <div class="ba-options-header">
            <div class="ba-options-brand">
                <span class="ba-options-dot"></span>
                <h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?> &mdash; <?php esc_html_e( 'Theme Options', 'bismika' ); ?></h1>
            </div>
            <span class="ba-options-version">v<?php echo esc_html( BISMIKA_VERSION ); ?></span>
        </div>

        <?php
        $saved = get_transient( 'bismika_options_saved_' . get_current_user_id() );
        if ( $saved ) {
            delete_transient( 'bismika_options_saved_' . get_current_user_id() );
            ?>
        <div class="ba-notice ba-notice-success"><p><?php esc_html_e( 'Settings saved.', 'bismika' ); ?></p></div>
            <?php
        }
        ?>

        <div class="ba-options-body">

            <nav class="ba-tabs" role="tablist">
                <?php foreach ( $tabs as $slug => $label ) : ?>
                <button type="button"
                        class="ba-tab<?php echo esc_attr( $slug === $active_tab ? ' is-active' : '' ); ?>"
                        role="tab"
                        aria-selected="<?php echo esc_attr( $slug === $active_tab ? 'true' : 'false' ); ?>"
                        data-tab="<?php echo esc_attr( $slug ); ?>">
                    <?php echo esc_html( $label ); ?>
                </button>
                <?php endforeach; ?>
            </nav>

            <form method="post" action="">
                <?php wp_nonce_field( 'bismika_save_options', 'bismika_options_nonce' ); ?>
                <input type="hidden" name="ba_active_tab" id="ba_active_tab" value="<?php echo esc_attr( $active_tab ); ?>">

                <!-- ═══ TAB: FOOTER ═══ -->
                <div class="ba-tab-panel<?php echo ( 'footer' === $active_tab ) ? ' is-active' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static string ?>" id="tab-footer" role="tabpanel">

                    <div class="ba-field">
                        <label for="bismika_footer_description"><?php esc_html_e( 'Footer Description', 'bismika' ); ?></label>
                        <?php wp_editor( bismika_opt( 'bismika_footer_description' ), 'bismika_footer_description', [ 'textarea_name' => 'bismika_footer_description', 'textarea_rows' => 6, 'teeny' => true, 'quicktags' => true ] ); ?>
                        <p class="ba-field-hint"><?php esc_html_e( 'Shown in the "About" column in the footer. Use the toolbar to format text and add links.', 'bismika' ); ?></p>
                    </div>

                    <div class="ba-field">
                        <label for="bismika_copyright"><?php esc_html_e( 'Copyright Line', 'bismika' ); ?></label>
                        <?php wp_editor( bismika_opt( 'bismika_copyright' ), 'bismika_copyright', [ 'textarea_name' => 'bismika_copyright', 'textarea_rows' => 3, 'teeny' => true, 'quicktags' => true ] ); ?>
                        <p class="ba-field-hint"><?php esc_html_e( 'Shown in the dark footer bar. Use the toolbar to format text.', 'bismika' ); ?></p>
                    </div>

                    <div class="ba-field">
                        <label for="bismika_legal_notice"><?php esc_html_e( 'Legal / Ownership Notice', 'bismika' ); ?></label>
                        <?php wp_editor( bismika_opt( 'bismika_legal_notice' ), 'bismika_legal_notice', [ 'textarea_name' => 'bismika_legal_notice', 'textarea_rows' => 3, 'teeny' => true, 'quicktags' => true ] ); ?>
                        <p class="ba-field-hint"><?php esc_html_e( 'Short notice shown on the right side of the copyright bar.', 'bismika' ); ?></p>
                    </div>

                </div>

                <!-- ═══ TAB: SOCIAL MEDIA ═══ -->
                <div class="ba-tab-panel<?php echo ( 'social' === $active_tab ) ? ' is-active' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static string ?>" id="tab-social" role="tabpanel">

                    <p class="ba-field-hint" style="margin-bottom:1.5rem;"><?php esc_html_e( 'Social icons appear in the footer only when a URL is provided. Leave blank to hide.', 'bismika' ); ?></p>

                    <div class="ba-field-row">
                        <div class="ba-field">
                            <label for="bismika_social_youtube"><?php esc_html_e( 'YouTube URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_youtube" name="bismika_social_youtube" value="<?php echo esc_attr( bismika_opt( 'bismika_social_youtube' ) ); ?>" placeholder="https://youtube.com/...">
                        </div>
                        <div class="ba-field">
                            <label for="bismika_social_facebook"><?php esc_html_e( 'Facebook URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_facebook" name="bismika_social_facebook" value="<?php echo esc_attr( bismika_opt( 'bismika_social_facebook' ) ); ?>" placeholder="https://facebook.com/...">
                        </div>
                    </div>

                    <div class="ba-field-row">
                        <div class="ba-field">
                            <label for="bismika_social_twitter"><?php esc_html_e( 'X (Twitter) URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_twitter" name="bismika_social_twitter" value="<?php echo esc_attr( bismika_opt( 'bismika_social_twitter' ) ); ?>" placeholder="https://x.com/...">
                        </div>
                        <div class="ba-field">
                            <label for="bismika_social_telegram"><?php esc_html_e( 'Telegram URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_telegram" name="bismika_social_telegram" value="<?php echo esc_attr( bismika_opt( 'bismika_social_telegram' ) ); ?>" placeholder="https://t.me/...">
                        </div>
                    </div>

                    <div class="ba-field-row">
                        <div class="ba-field">
                            <label for="bismika_social_whatsapp"><?php esc_html_e( 'WhatsApp URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_whatsapp" name="bismika_social_whatsapp" value="<?php echo esc_attr( bismika_opt( 'bismika_social_whatsapp' ) ); ?>" placeholder="https://wa.me/...">
                        </div>
                        <div class="ba-field">
                            <label for="bismika_social_linkedin"><?php esc_html_e( 'LinkedIn URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_linkedin" name="bismika_social_linkedin" value="<?php echo esc_attr( bismika_opt( 'bismika_social_linkedin' ) ); ?>" placeholder="https://linkedin.com/...">
                        </div>
                    </div>

                    <div class="ba-field-row">
                        <div class="ba-field">
                            <label for="bismika_social_reddit"><?php esc_html_e( 'Reddit URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_reddit" name="bismika_social_reddit" value="<?php echo esc_attr( bismika_opt( 'bismika_social_reddit' ) ); ?>" placeholder="https://reddit.com/r/...">
                        </div>
                        <div class="ba-field">
                            <label for="bismika_social_pinterest"><?php esc_html_e( 'Pinterest URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_pinterest" name="bismika_social_pinterest" value="<?php echo esc_attr( bismika_opt( 'bismika_social_pinterest' ) ); ?>" placeholder="https://pinterest.com/...">
                        </div>
                    </div>
                    <div class="ba-field-row">
                        <div class="ba-field">
                            <label for="bismika_social_threads"><?php esc_html_e( 'Threads URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_threads" name="bismika_social_threads" value="<?php echo esc_attr( bismika_opt( 'bismika_social_threads' ) ); ?>" placeholder="https://threads.net/...">
                        </div>
                        <div class="ba-field">
                            <label for="bismika_social_mastodon"><?php esc_html_e( 'Mastodon URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_mastodon" name="bismika_social_mastodon" value="<?php echo esc_attr( bismika_opt( 'bismika_social_mastodon' ) ); ?>" placeholder="https://mastodon.social/...">
                        </div>
                    </div>
                    <div class="ba-field-row">
                        <div class="ba-field">
                            <label for="bismika_social_truth"><?php esc_html_e( 'Truth Social URL', 'bismika' ); ?></label>
                            <input type="url" id="bismika_social_truth" name="bismika_social_truth" value="<?php echo esc_attr( bismika_opt( 'bismika_social_truth' ) ); ?>" placeholder="https://truthsocial.com/...">
                        </div>
                        <div class="ba-field">&nbsp;</div>
                    </div>

                </div>


                <!-- ═══ TAB: HEADER ═══ -->
                <div class="ba-tab-panel<?php echo ( 'header' === $active_tab ) ? ' is-active' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static string ?>" id="tab-header" role="tabpanel">

                    <div class="ba-field">
                        <label for="bismika_support_url"><?php esc_html_e( 'Support Button URL', 'bismika' ); ?></label>
                        <input type="url" id="bismika_support_url" name="bismika_support_url" value="<?php echo esc_url( bismika_opt( 'bismika_support_url' ) ); ?>" class="widefat">
                        <p class="ba-field-hint"><?php esc_html_e( 'URL for the red "Support" button in the header topbar. Leave empty to hide the button.', 'bismika' ); ?></p>
                    </div>

                    <div class="ba-field">
                        <label for="bismika_seasonal_icon"><?php esc_html_e( 'Seasonal Header Icon', 'bismika' ); ?></label>
                        <select id="bismika_seasonal_icon" name="bismika_seasonal_icon">
                            <option value="" <?php selected( bismika_opt( 'bismika_seasonal_icon' ), '' ); ?>><?php esc_html_e( 'None', 'bismika' ); ?></option>
                            <option value="ramadan" <?php selected( bismika_opt( 'bismika_seasonal_icon' ), 'ramadan' ); ?>><?php esc_html_e( 'Ramadan Lantern', 'bismika' ); ?></option>
                            <option value="eid-fitri" <?php selected( bismika_opt( 'bismika_seasonal_icon' ), 'eid-fitri' ); ?>><?php esc_html_e( 'Eid Fitri', 'bismika' ); ?></option>
                            <option value="hijri" <?php selected( bismika_opt( 'bismika_seasonal_icon' ), 'hijri' ); ?>><?php esc_html_e( 'Hijri New Year', 'bismika' ); ?></option>
                        </select>
                        <p class="ba-field-hint"><?php esc_html_e( 'Display a seasonal icon next to the site name (like a Google Doodle for Islamic occasions).', 'bismika' ); ?></p>
                    </div>

                </div>

                <!-- ═══ TAB: HOMEPAGE ═══ -->
                <div class="ba-tab-panel<?php echo ( 'homepage' === $active_tab ) ? ' is-active' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static string ?>" id="tab-homepage" role="tabpanel">

                    <div class="ba-section-title"><?php esc_html_e( 'Post counts', 'bismika' ); ?></div>

                    <div class="ba-field-row">
                        <div class="ba-field">
                            <label for="bismika_posts_per_section"><?php esc_html_e( 'Posts per section grid (2–8)', 'bismika' ); ?></label>
                            <input type="number" id="bismika_posts_per_section" name="bismika_posts_per_section" value="<?php echo esc_attr( bismika_opt( 'bismika_posts_per_section' ) ); ?>" min="2" max="8">
                            <p class="ba-field-hint"><?php esc_html_e( 'Grid card count for the Opinions | Editorial and The Latest sections. The first post is always featured; the rest appear as cards.', 'bismika' ); ?></p>
                        </div>
                        <div class="ba-field">
                            <label for="bismika_topic_row_count"><?php esc_html_e( 'Posts per topic column (2–10)', 'bismika' ); ?></label>
                            <input type="number" id="bismika_topic_row_count" name="bismika_topic_row_count" value="<?php echo esc_attr( bismika_opt( 'bismika_topic_row_count' ) ); ?>" min="2" max="10">
                            <p class="ba-field-hint"><?php esc_html_e( 'Number of posts in each category column (Islam, Christianity, History, etc.). Only the LAST post in each column shows a thumbnail.', 'bismika' ); ?></p>
                        </div>
                    </div>
                    <div class="ba-field-row">
                        <div class="ba-field">
                            <label for="bismika_excerpt_length"><?php esc_html_e( 'Excerpt length (words, 10–80)', 'bismika' ); ?></label>
                            <input type="number" id="bismika_excerpt_length" name="bismika_excerpt_length" value="<?php echo esc_attr( bismika_opt( 'bismika_excerpt_length' ) ); ?>" min="10" max="80">
                            <p class="ba-field-hint"><?php esc_html_e( 'Words shown in featured post excerpts on the homepage.', 'bismika' ); ?></p>
                        </div>
                        <div class="ba-field">&nbsp;</div>
                    </div>

                    <div class="ba-section-title"><?php esc_html_e( 'Permanent Sections (Always Visible)', 'bismika' ); ?></div>
                    <p class="ba-field-hint" style="margin-bottom:1rem;"><?php esc_html_e( 'These sections always appear on the homepage. Control the number of posts displayed in each.', 'bismika' ); ?></p>

                    <div class="ba-field-row">
                        <div class="ba-field">
                            <label for="bismika_count_opinions"><?php esc_html_e( 'Opinions | Editorial - Number of posts', 'bismika' ); ?></label>
                            <input type="number" id="bismika_count_opinions" name="bismika_count_opinions" value="<?php echo esc_attr( bismika_opt( 'bismika_count_opinions' ) ); ?>" min="1" max="12" class="small-text">
                        </div>
                        <div class="ba-field">
                            <label for="bismika_count_polemics"><?php esc_html_e( 'Polemics - Number of posts', 'bismika' ); ?></label>
                            <input type="number" id="bismika_count_polemics" name="bismika_count_polemics" value="<?php echo esc_attr( bismika_opt( 'bismika_count_polemics' ) ); ?>" min="1" max="12" class="small-text">
                        </div>
                        <div class="ba-field">
                            <label for="bismika_count_latest"><?php esc_html_e( 'The Latest - Number of posts', 'bismika' ); ?></label>
                            <input type="number" id="bismika_count_latest" name="bismika_count_latest" value="<?php echo esc_attr( bismika_opt( 'bismika_count_latest' ) ); ?>" min="1" max="12" class="small-text">
                        </div>
                    </div>

                    <div class="ba-section-title"><?php esc_html_e( 'Category assignments', 'bismika' ); ?></div>
                    <p class="ba-field-hint" style="margin-bottom:1rem;"><?php esc_html_e( 'Assign a WordPress category to each homepage section. "The Latest" pulls from all categories (most recent posts) and cannot be reassigned.', 'bismika' ); ?></p>

                    <div class="ba-field-row">
                        <?php foreach ( $category_sections as $key => $label ) :
                            $opt_key = 'bismika_cat_' . $key;
                        ?>
                        <div class="ba-field">
                            <label for="<?php echo esc_attr( $opt_key ); ?>"><?php echo esc_html( $label ); ?></label>
                            <?php bismika_category_dropdown( $opt_key, (int) bismika_opt( $opt_key ) ); ?>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="ba-section-title"><?php esc_html_e( 'Post Counts per Category Section', 'bismika' ); ?></div>
                    <p class="ba-field-hint" style="margin-bottom:1rem;"><?php esc_html_e( 'Control how many posts appear in each category section.', 'bismika' ); ?></p>

                    <div class="ba-field-row">
                        <?php foreach ( $category_sections as $key => $label ) :
                            $count_key = 'bismika_count_' . $key;
                            if ( in_array( $key, [ 'opinions', 'polemics', 'latest' ], true ) ) continue; // Already above
                        ?>
                        <div class="ba-field">
                            <label for="<?php echo esc_attr( $count_key ); ?>"><?php echo esc_html( $label ); ?> - <?php esc_html_e( 'Posts', 'bismika' ); ?></label>
                            <input type="number" id="<?php echo esc_attr( $count_key ); ?>" name="<?php echo esc_attr( $count_key ); ?>" value="<?php echo esc_attr( bismika_opt( $count_key ) ); ?>" min="1" max="12" class="small-text">
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="ba-section-title"><?php esc_html_e( 'Section title overrides', 'bismika' ); ?></div>
                    <p class="ba-field-hint" style="margin-bottom:1rem;"><?php esc_html_e( 'Leave blank to use the default title shown above. Fill in to rename a section.', 'bismika' ); ?></p>

                    <div class="ba-field-row">
                        <?php foreach ( $section_defaults as $key => $default_label ) :
                            $opt_key = 'bismika_title_' . $key;
                        ?>
                        <div class="ba-field">
                            <label for="<?php echo esc_attr( $opt_key ); ?>"><?php echo esc_html( $default_label ); ?></label>
                            <input type="text" id="<?php echo esc_attr( $opt_key ); ?>" name="<?php echo esc_attr( $opt_key ); ?>" value="<?php echo esc_attr( bismika_opt( $opt_key ) ); ?>" placeholder="<?php echo esc_attr( $default_label ); ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>

                </div>

                <!-- ═══ TAB: SINGLE POSTS ═══ -->
                <div class="ba-tab-panel<?php echo ( 'single' === $active_tab ) ? ' is-active' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static string ?>" id="tab-single" role="tabpanel">

                    <div class="ba-field">
                        <label class="ba-checkbox-label">
                            <input type="checkbox" name="bismika_show_related" value="1" <?php checked( bismika_opt( 'bismika_show_related' ), 1 ); ?>>
                            <?php esc_html_e( 'Show related posts section at the bottom of each post', 'bismika' ); ?>
                        </label>
                    </div>

                    <div class="ba-field">
                        <label for="bismika_related_count"><?php esc_html_e( 'Number of related posts (2–6)', 'bismika' ); ?></label>
                        <input type="number" id="bismika_related_count" name="bismika_related_count" value="<?php echo esc_attr( bismika_opt( 'bismika_related_count' ) ); ?>" min="2" max="6">
                    </div>

                    <div class="ba-field">
                        <label class="ba-checkbox-label">
                            <input type="checkbox" name="bismika_show_post_nav" value="1" <?php checked( bismika_opt( 'bismika_show_post_nav' ), 1 ); ?>>
                            <?php esc_html_e( 'Show previous / next post navigation at the bottom of each post', 'bismika' ); ?>
                        </label>
                    </div>

                </div>

                <!-- ═══ TAB: ADVANCED ═══ -->
                <div class="ba-tab-panel<?php echo ( 'advanced' === $active_tab ) ? ' is-active' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static string ?>" id="tab-advanced" role="tabpanel">

                    <div class="ba-section-title"><?php esc_html_e( 'Features', 'bismika' ); ?></div>

                    <div class="ba-field">
                        <label class="ba-checkbox-label">
                            <input type="checkbox" name="bismika_infinite_scroll" value="1" <?php checked( bismika_opt( 'bismika_infinite_scroll' ), 1 ); ?>>
                            <?php esc_html_e( 'Enable infinite scroll on archive, category, tag, author, and search pages', 'bismika' ); ?>
                        </label>
                        <p class="ba-field-hint"><?php esc_html_e( 'When disabled, traditional numbered pagination is shown instead.', 'bismika' ); ?></p>
                    </div>

                    <div class="ba-field">
                        <label class="ba-checkbox-label">
                            <input type="checkbox" name="bismika_show_mywot" value="1" <?php checked( bismika_opt( 'bismika_show_mywot' ), 1 ); ?>>
                            <?php esc_html_e( 'Show MyWOT website trust badge', 'bismika' ); ?>
                        </label>
                        <p class="ba-field-hint"><?php esc_html_e( 'Loads the MyWOT badge script in the footer on every page.', 'bismika' ); ?></p>
                    </div>

                    <div class="ba-field">
                        <label class="ba-checkbox-label">
                            <input type="checkbox" name="bismika_copy_protect" value="1" <?php checked( bismika_opt( 'bismika_copy_protect' ), 1 ); ?>>
                            <?php esc_html_e( 'Enable content copy protection', 'bismika' ); ?>
                        </label>
                        <p class="ba-field-hint"><?php esc_html_e( 'Disables right-click, text selection, and copy shortcuts for non-admin visitors. Does not affect logged-in editors or administrators. This is a deterrent only — it cannot prevent determined copying.', 'bismika' ); ?></p>
                    </div>

                    <div class="ba-field">
                        <label class="ba-checkbox-label">
                            <input type="checkbox" name="bismika_glossary_autolink" value="1" <?php checked( bismika_opt( 'bismika_glossary_autolink' ), 1 ); ?>>
                            <?php esc_html_e( 'Auto-link glossary terms in post content', 'bismika' ); ?>
                        </label>
                        <p class="ba-field-hint"><?php esc_html_e( 'When enabled, the first occurrence of each glossary term in a post body is automatically linked to its glossary entry. Skips matches inside existing links and headings. Per-post opt-out is available in the post editor sidebar.', 'bismika' ); ?></p>
                    </div>

                    <div class="ba-section-title"><?php esc_html_e( 'Analytics & tracking', 'bismika' ); ?></div>

                    <div class="ba-field">
                        <label for="bismika_analytics_id"><?php esc_html_e( 'Google Analytics 4 / GTM ID', 'bismika' ); ?></label>
                        <input type="text" id="bismika_analytics_id" name="bismika_analytics_id" value="<?php echo esc_attr( bismika_opt( 'bismika_analytics_id' ) ); ?>" placeholder="G-XXXXXXXXXX or GTM-XXXXXXX" style="max-width:340px;">
                        <p class="ba-field-hint"><?php esc_html_e( 'Enter a GA4 Measurement ID (G-...) or a GTM Container ID (GTM-...). The appropriate tracking snippet is injected into <head> automatically. Leave blank to disable.', 'bismika' ); ?></p>
                    </div>

                    <div class="ba-section-title"><?php esc_html_e( 'Custom &lt;head&gt; code', 'bismika' ); ?></div>

                    <div class="ba-field">
                        <label for="bismika_head_code"><?php esc_html_e( 'Additional &lt;head&gt; code', 'bismika' ); ?></label>
                        <div class="ba-field-warning" style="display:flex;align-items:flex-start;gap:8px;background:#fff8e1;border:1px solid #f9a825;border-radius:3px;padding:10px 12px;margin-bottom:10px;font-size:0.8rem;color:#5d4037;">
                            <span style="flex-shrink:0;font-size:1rem;" aria-hidden="true">⚠️</span>
                            <span><?php esc_html_e( 'This field injects raw HTML directly into every page. Only administrators with the edit_theme_options capability can save here. Do not paste code from untrusted sources — malicious scripts entered here will execute for all visitors.', 'bismika' ); ?></span>
                        </div>
                        <textarea id="bismika_head_code" name="bismika_head_code" rows="5" style="font-family:monospace;font-size:0.75rem;"><?php echo esc_textarea( bismika_opt( 'bismika_head_code' ) ); ?></textarea>
                        <p class="ba-field-hint"><?php esc_html_e( 'Accepts &lt;script&gt;, &lt;style&gt;, &lt;meta&gt;, and &lt;link&gt; tags. Use for site verification tags, custom meta tags, or third-party snippets. Leave blank if not needed.', 'bismika' ); ?></p>
                    </div>

                    <div class="ba-section-title"><?php esc_html_e( 'Reset', 'bismika' ); ?></div>
                    <p class="ba-field-hint"><?php esc_html_e( 'To reset all settings to their defaults, go to Appearance → Customize → click the gear icon → "Reset" in the Customizer. Theme mods are stored per-theme, so switching themes and back will also reset them.', 'bismika' ); ?></p>

                </div>

                <div class="ba-options-footer">
                    <button type="submit" class="ba-btn-save"><?php esc_html_e( 'Save Changes', 'bismika' ); ?></button>
                </div>

            </form>

        </div><!-- .ba-options-body -->
    </div><!-- .ba-options-wrap -->
    <?php
}
