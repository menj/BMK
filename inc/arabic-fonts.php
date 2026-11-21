<?php
/**
 * inc/arabic-fonts.php
 *
 * Arabic font system for Bismika Allahuma.
 *
 * THREE FONTS, THREE ROLES
 * ──────────────────────────────────────────────────────────────────────────
 *
 * 1. KFGQPC Hafs Uthmanic Script  (kfgqpc-hafs-uthmanic-script-regular.woff2)
 *    Role:     Quranic text — the primary calligraphic font for Qur'an verses.
 *    Covers:   Full Unicode Uthmanic Arabic (1,572 glyphs, 255 Arabic codepoints,
 *              332 Arabic Presentation Forms, tajweed marks, Uthmanic diacritics).
 *    CSS class: .bismika-quran
 *    Block:    bismika/quran-verse
 *    Shortcode: [quran]...[/quran]
 *
 * 2. KFGQPC — scoped to U+06DD (end-of-ayah marker ۝)
 *    Role:     The Arabic end-of-verse circle marker (۝). Declared as a
 *              SEPARATE @font-face named "BismikaAyahMarker" scoped to
 *              unicode-range: U+06DD only, so this single glyph always
 *              renders in the Uthmanic calligraphic style regardless of
 *              surrounding font context.
 *    Note:     The Othmany TTFs provided use a pre-Unicode legacy encoding
 *              (PUA codepoints 0xF020+, no Unicode Arabic glyphs) and cannot
 *              be web-embedded in a standards-compliant manner. The end-of-ayah
 *              U+06DD glyph from KFGQPC is the correct Unicode equivalent of
 *              the Uthmanic marker style.
 *
 * 3. Noto Naskh Arabic  (noto-naskh-arabic-regular/bold/medium/semibold.woff2)
 *    Role:     Hadith, scholarly citations, and non-Quranic Arabic text.
 *              A clean Naskh typeface suitable for narrative Arabic prose.
 *    CSS class: .bismika-hadith
 *    Block:    bismika/hadith-text
 *    Shortcode: [hadith]...[/hadith]
 *              [citation]...[/citation]  (alias for non-hadith Arabic citations)
 *
 * FONT LOADING STRATEGY
 * ──────────────────────────────────────────────────────────────────────────
 * Fonts are registered but NOT preloaded — all three are loaded on-demand
 * by the browser when it encounters a page containing the relevant classes.
 * The KFGQPC @font-face has a unicode-range so the browser only downloads it
 * when the page contains Arabic-script codepoints in that range.
 *
 * GUTENBERG BLOCKS
 * ──────────────────────────────────────────────────────────────────────────
 * Two server-side-rendered blocks registered in PHP (no build step required):
 *   bismika/quran-verse  — Quranic verse with verse reference
 *   bismika/hadith-text  — Hadith or Arabic citation with isnad/source
 *
 * Block categories, attributes, and edit/save behaviour are defined in
 *   assets/js/blocks-arabic.js  (enqueued in the block editor only)
 *   assets/css/blocks-arabic.css  (editor + front-end styles)
 *
 * @package  Bismika_Allahuma
 * @since    2.12.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ============================================================
   1. @FONT-FACE DECLARATIONS
   Injected via wp_head so they appear before any content that
   might use the fonts. Using wp_add_inline_style on bismika-main
   keeps them in the stylesheet cascade rather than blocking <head>.
   ============================================================ */

add_action( 'wp_enqueue_scripts', 'bismika_arabic_fonts_styles' );

function bismika_arabic_fonts_styles() {
    $f = BISMIKA_URI . '/assets/fonts';

    $css = '
/* ── KFGQPC Hafs Uthmanic Script — Quranic Arabic ────────────────────────
   1,572 glyphs. Full Uthmanic calligraphic coverage including tajweed marks.
   unicode-range scopes download to pages with Arabic-script content only.
   ─────────────────────────────────────────────────────────────────────── */
@font-face {
    font-family: "BismikaQuran";
    src: url("' . esc_url( $f . '/kfgqpc-hafs-uthmanic-script-regular.woff2' ) . '") format("woff2");
    font-weight: normal;
    font-style:  normal;
    font-display: swap;
    unicode-range:
        U+0600-06FF,   /* Arabic */
        U+0750-077F,   /* Arabic Supplement */
        U+08A0-08FF,   /* Arabic Extended-A */
        U+FB50-FDFF,   /* Arabic Presentation Forms-A */
        U+FE70-FEFF;   /* Arabic Presentation Forms-B */
}

/* ── End-of-ayah marker (U+06DD) — scoped KFGQPC instance ────────────────
   The ۝ character (ARABIC END OF AYAH) uses a dedicated @font-face
   limited to exactly this one codepoint. This ensures the Uthmanic
   calligraphic circle marker renders correctly even in plain-text Naskh
   or system-font contexts (e.g., inside a .bismika-hadith block).
   ─────────────────────────────────────────────────────────────────────── */
@font-face {
    font-family: "BismikaAyahMarker";
    src: url("' . esc_url( $f . '/kfgqpc-hafs-uthmanic-script-regular.woff2' ) . '") format("woff2");
    font-weight: normal;
    font-style:  normal;
    font-display: swap;
    unicode-range: U+06DD; /* Arabic End of Ayah ۝ */
}

/* ── Noto Naskh Arabic — Hadith and citation Arabic ──────────────────────
   1,712 glyphs. Regular (400) and Bold (700) weights for running text.
   Medium (500) and SemiBold (600) available for emphasis.
   ─────────────────────────────────────────────────────────────────────── */
@font-face {
    font-family: "BismikaHadith";
    src: url("' . esc_url( $f . '/noto-naskh-arabic-regular.woff2' ) . '") format("woff2");
    font-weight: 400;
    font-style:  normal;
    font-display: swap;
    unicode-range:
        U+0600-06FF,
        U+0750-077F,
        U+08A0-08FF,
        U+FB50-FDFF,
        U+FE70-FEFF,
        U+200C-200F,
        U+25CC;
}
@font-face {
    font-family: "BismikaHadith";
    src: url("' . esc_url( $f . '/noto-naskh-arabic-medium.woff2' ) . '") format("woff2");
    font-weight: 500;
    font-style:  normal;
    font-display: swap;
    unicode-range:
        U+0600-06FF, U+0750-077F, U+08A0-08FF,
        U+FB50-FDFF, U+FE70-FEFF, U+200C-200F, U+25CC;
}
@font-face {
    font-family: "BismikaHadith";
    src: url("' . esc_url( $f . '/noto-naskh-arabic-semibold.woff2' ) . '") format("woff2");
    font-weight: 600;
    font-style:  normal;
    font-display: swap;
    unicode-range:
        U+0600-06FF, U+0750-077F, U+08A0-08FF,
        U+FB50-FDFF, U+FE70-FEFF, U+200C-200F, U+25CC;
}
@font-face {
    font-family: "BismikaHadith";
    src: url("' . esc_url( $f . '/noto-naskh-arabic-bold.woff2' ) . '") format("woff2");
    font-weight: 700;
    font-style:  normal;
    font-display: swap;
    unicode-range:
        U+0600-06FF, U+0750-077F, U+08A0-08FF,
        U+FB50-FDFF, U+FE70-FEFF, U+200C-200F, U+25CC;
}

/* ── Ayah marker inheritance ─────────────────────────────────────────────
   Apply BismikaAyahMarker globally so U+06DD always renders in
   Uthmanic style regardless of what font the surrounding text uses.
   ─────────────────────────────────────────────────────────────────────── */
body {
    font-family: "BismikaAyahMarker", inherit;
}
';

    wp_add_inline_style( 'bismika-base', $css );
}


/* ============================================================
   2. FRONT-END CSS CLASSES
   Injected as inline style on bismika-main so specificity and
   load order are predictable relative to main.css.
   ============================================================ */

add_action( 'wp_enqueue_scripts', 'bismika_arabic_class_styles' );

function bismika_arabic_class_styles() {
    $css = '
/* ──────────────────────────────────────────────────────────────────────────
   QURANIC ARABIC — .bismika-quran
   Uses KFGQPC Hafs Uthmanic Script. Right-to-left, generous line-height
   for tajweed marks above/below baseline.
   ────────────────────────────────────────────────────────────────────────── */
.bismika-quran,
.bismika-quran-verse__text {
    font-family: "BismikaQuran", "KFGQPC HAFS Uthmanic Script", serif;
    font-size:   1.8em;
    line-height: 2.4;
    direction:   rtl;
    text-align:  right;
    font-weight: normal;
    color:       var(--bm-text);
}

/* Verse reference number — smaller, de-emphasised */
.bismika-quran-verse__ref {
    display:     block;
    font-family: "BismikaHadith", serif;
    font-size:   0.8em;
    line-height: 1.6;
    direction:   rtl;
    text-align:  right;
    color:       var(--bm-text);
    opacity:     0.7;
    margin-top:  0.5em;
}

/* Full verse block wrapper */
.bismika-quran-verse {
    margin:      1.5em 0;
    padding:     1.2em 1.6em;
    border-inline-end: 4px solid var(--bm-primary);
    background:  var(--bm-card-bg);
    border-radius: var(--bm-radius-md);
    direction:   rtl;
    text-align:  right;
}

/* ──────────────────────────────────────────────────────────────────────────
   HADITH / CITATION ARABIC — .bismika-hadith / .bismika-citation
   Uses Noto Naskh Arabic. Naskh style for scholarly prose.
   ────────────────────────────────────────────────────────────────────────── */
.bismika-hadith,
.bismika-citation,
.bismika-hadith-text__arabic {
    font-family: "BismikaHadith", "Noto Naskh Arabic", serif;
    font-size:   1.3em;
    line-height: 2.0;
    direction:   rtl;
    text-align:  right;
    font-weight: 400;
    color:       var(--bm-text);
}

/* Source / isnad line */
.bismika-hadith-text__source {
    display:     block;
    font-family: var(--bm-font-sans);
    font-size:   0.8em;
    line-height: 1.5;
    direction:   ltr;
    text-align:  left;
    color:       var(--bm-text);
    opacity:     0.7;
    margin-top:  0.6em;
    font-style:  italic;
}

/* Full hadith block wrapper */
.bismika-hadith-text {
    margin:      1.5em 0;
    padding:     1.2em 1.6em;
    border-inline-end: 4px solid var(--bm-gold-accent);
    background:  var(--bm-card-bg);
    border-radius: var(--bm-radius-md);
}

/* ──────────────────────────────────────────────────────────────────────────
   DARK MODE OVERRIDES
   ────────────────────────────────────────────────────────────────────────── */
html[data-theme="dark"] .bismika-quran-verse,
html[data-theme="dark"] .bismika-hadith-text {
    background: var(--bm-card-bg);
    border-color: var(--bm-primary);
}

html[data-theme="dark"] .bismika-quran,
html[data-theme="dark"] .bismika-quran-verse__text,
html[data-theme="dark"] .bismika-hadith,
html[data-theme="dark"] .bismika-citation,
html[data-theme="dark"] .bismika-hadith-text__arabic {
    color: var(--bm-text);
}
';

    wp_add_inline_style( 'bismika-base', $css );
}


/* ============================================================
   3. SHORTCODES
   Classic editor / raw HTML use.

   Usage examples:
     [quran ref="Al-Baqarah 2:255"]بِسْمِ ٱللَّهِ...[/quran]
     [hadith source="Sahih al-Bukhari 1"]...[/hadith]
     [citation source="Ibn Kathir, Tafsir"]...[/citation]
   ============================================================ */

add_shortcode( 'quran',    'bismika_shortcode_quran' );
add_shortcode( 'hadith',   'bismika_shortcode_hadith' );
add_shortcode( 'citation', 'bismika_shortcode_hadith' ); // alias

/**
 * [quran ref="Surah:Ayah"] Arabic text [/quran]
 *
 * @param array  $atts  ref — verse reference (e.g. "Al-Fatiha 1:1–7")
 * @param string $content  The Arabic verse text.
 * @return string  HTML.
 */
function bismika_shortcode_quran( $atts, $content = '' ) {
    $atts = shortcode_atts( [
        'ref'   => '',
        'class' => '',
    ], $atts, 'quran' );

    $text     = wp_kses_post( do_shortcode( $content ) );
    $ref_html = '';

    if ( $atts['ref'] ) {
        $ref_html = '<span class="bismika-quran-verse__ref">'
            . esc_html( $atts['ref'] ) . '</span>';
    }

    $extra_class = $atts['class'] ? ' ' . sanitize_html_class( $atts['class'] ) : '';

    return '<blockquote class="bismika-quran-verse' . $extra_class . '" '
        . 'dir="rtl" lang="ar">'
        . '<p class="bismika-quran-verse__text">' . $text . '</p>'
        . $ref_html
        . '</blockquote>';
}

/**
 * [hadith source="..."] Arabic text [/hadith]
 * [citation source="..."] Arabic text [/citation]
 *
 * @param array  $atts  source — hadith collection + number / book reference
 * @param string $content  The Arabic hadith / citation text.
 * @return string  HTML.
 */
function bismika_shortcode_hadith( $atts, $content = '' ) {
    $atts = shortcode_atts( [
        'source' => '',
        'class'  => '',
    ], $atts, 'hadith' );

    $text        = wp_kses_post( do_shortcode( $content ) );
    $source_html = '';

    if ( $atts['source'] ) {
        $source_html = '<cite class="bismika-hadith-text__source">'
            . esc_html( $atts['source'] ) . '</cite>';
    }

    $extra_class = $atts['class'] ? ' ' . sanitize_html_class( $atts['class'] ) : '';

    return '<blockquote class="bismika-hadith-text' . $extra_class . '" '
        . 'dir="rtl" lang="ar">'
        . '<p class="bismika-hadith-text__arabic bismika-hadith">' . $text . '</p>'
        . $source_html
        . '</blockquote>';
}


/* ============================================================
   4. GUTENBERG BLOCKS — server-side rendering
   Both blocks are registered in PHP. The editor UI (edit function,
   icons, inspector controls) is handled by assets/js/blocks-arabic.js.
   No build step required — the JS uses wp.blocks / wp.element APIs
   loaded from WordPress core.
   ============================================================ */

add_action( 'init', 'bismika_register_arabic_blocks' );

function bismika_register_arabic_blocks() {
    if ( ! function_exists( 'register_block_type' ) ) {
        return;
    }

    /* ── Quran Verse block ───────────────────────────────────── */
    register_block_type( 'bismika/quran-verse', [
        'api_version'     => 3,
        'title'           => __( 'Quranic Verse', 'bismika' ),
        'description'     => __( 'A Quranic verse in the KFGQPC Hafs Uthmanic Script font, with optional verse reference.', 'bismika' ),
        'category'        => 'bismika-arabic',
        'icon'            => 'format-quote',
        'keywords'        => [ 'quran', 'arabic', 'verse', 'ayah', 'uthmanic' ],
        'supports'        => [
            'html'       => false,
            'align'      => [ 'wide', 'full' ],
            'className'  => true,
        ],
        'attributes'      => [
            'arabicText' => [
                'type'    => 'string',
                'default' => '',
            ],
            'verseRef'   => [
                'type'    => 'string',
                'default' => '',
            ],
            'fontSize'   => [
                'type'    => 'number',
                'default' => 1.8,
            ],
        ],
        'render_callback' => 'bismika_render_quran_verse_block',
        'editor_script'   => 'bismika-blocks-arabic',
        'editor_style'    => 'bismika-blocks-arabic-editor',
        'style'           => 'bismika-blocks-arabic-style',
    ] );

    /* ── Hadith / Citation block ─────────────────────────────── */
    register_block_type( 'bismika/hadith-text', [
        'api_version'     => 3,
        'title'           => __( 'Hadith / Arabic Citation', 'bismika' ),
        'description'     => __( 'A hadith or scholarly Arabic citation in Noto Naskh Arabic, with optional source reference.', 'bismika' ),
        'category'        => 'bismika-arabic',
        'icon'            => 'book',
        'keywords'        => [ 'hadith', 'arabic', 'citation', 'naskh', 'reference' ],
        'supports'        => [
            'html'       => false,
            'align'      => [ 'wide', 'full' ],
            'className'  => true,
        ],
        'attributes'      => [
            'arabicText'   => [
                'type'    => 'string',
                'default' => '',
            ],
            'sourceText'   => [
                'type'    => 'string',
                'default' => '',
            ],
            'fontWeight'   => [
                'type'    => 'string',
                'default' => '400',
                'enum'    => [ '400', '500', '600', '700' ],
            ],
        ],
        'render_callback' => 'bismika_render_hadith_text_block',
        'editor_script'   => 'bismika-blocks-arabic',
        'editor_style'    => 'bismika-blocks-arabic-editor',
        'style'           => 'bismika-blocks-arabic-style',
    ] );
}


/* ── Block render callbacks ──────────────────────────────────────────────── */

/**
 * Server-side render for bismika/quran-verse.
 */
function bismika_render_quran_verse_block( $attributes, $content, $block ) {
    $arabic_text = isset( $attributes['arabicText'] ) ? $attributes['arabicText'] : '';
    $verse_ref   = isset( $attributes['verseRef'] )   ? $attributes['verseRef']   : '';
    $font_size   = isset( $attributes['fontSize'] )   ? (float) $attributes['fontSize'] : 1.8;

    if ( empty( trim( $arabic_text ) ) ) {
        return '';
    }

    $extra_class = isset( $attributes['className'] ) ? ' ' . esc_attr( $attributes['className'] ) : '';
    $style       = $font_size !== 1.8 ? ' style="font-size:' . esc_attr( $font_size ) . 'em"' : '';

    $ref_html = '';
    if ( $verse_ref ) {
        $ref_html = '<span class="bismika-quran-verse__ref">'
            . esc_html( $verse_ref ) . '</span>';
    }

    return '<blockquote class="bismika-quran-verse wp-block-bismika-quran-verse'
        . $extra_class . '" dir="rtl" lang="ar">'
        . '<p class="bismika-quran-verse__text"' . $style . '>'
        . wp_kses_post( $arabic_text )
        . '</p>'
        . $ref_html
        . '</blockquote>';
}

/**
 * Server-side render for bismika/hadith-text.
 */
function bismika_render_hadith_text_block( $attributes, $content, $block ) {
    $arabic_text = isset( $attributes['arabicText'] ) ? $attributes['arabicText'] : '';
    $source_text = isset( $attributes['sourceText'] ) ? $attributes['sourceText'] : '';
    $font_weight = isset( $attributes['fontWeight'] ) ? $attributes['fontWeight'] : '400';

    if ( empty( trim( $arabic_text ) ) ) {
        return '';
    }

    $extra_class = isset( $attributes['className'] ) ? ' ' . esc_attr( $attributes['className'] ) : '';
    $style       = $font_weight !== '400' ? ' style="font-weight:' . esc_attr( $font_weight ) . '"' : '';

    $source_html = '';
    if ( $source_text ) {
        $source_html = '<cite class="bismika-hadith-text__source">'
            . esc_html( $source_text ) . '</cite>';
    }

    return '<blockquote class="bismika-hadith-text wp-block-bismika-hadith-text'
        . $extra_class . '" dir="rtl" lang="ar">'
        . '<p class="bismika-hadith-text__arabic bismika-hadith"' . $style . '>'
        . wp_kses_post( $arabic_text )
        . '</p>'
        . $source_html
        . '</blockquote>';
}


/* ============================================================
   5. BLOCK EDITOR ASSETS
   ============================================================ */

add_action( 'enqueue_block_editor_assets', 'bismika_enqueue_arabic_block_assets' );

function bismika_enqueue_arabic_block_assets() {
    /* Register the block category "Arabic Content" */
    // (Category registration moved to block_categories_all filter below)

    wp_enqueue_script(
        'bismika-blocks-arabic',
        BISMIKA_URI . '/assets/js/blocks-arabic.js',
        [ 'wp-blocks', 'wp-element', 'wp-components', 'wp-i18n', 'wp-block-editor' ],
        BISMIKA_VERSION,
        true
    );

    // Pass font family names to JS for live preview in editor
    wp_localize_script( 'bismika-blocks-arabic', 'bismikaArabicFonts', [
        'quranFont'  => 'BismikaQuran, "KFGQPC HAFS Uthmanic Script", serif',
        'hadithFont' => 'BismikaHadith, "Noto Naskh Arabic", serif',
        'i18n'       => [
            'quranPlaceholder'  => __( 'Enter Quranic Arabic text…', 'bismika' ),
            'hadithPlaceholder' => __( 'Enter Arabic hadith or citation text…', 'bismika' ),
            'verseRefLabel'     => __( 'Verse reference', 'bismika' ),
            'verseRefPlacehold' => __( 'e.g. Al-Baqarah 2:255', 'bismika' ),
            'sourceLabel'       => __( 'Source / Isnad', 'bismika' ),
            'sourcePlacehold'   => __( 'e.g. Sahih al-Bukhari, hadith 1', 'bismika' ),
            'fontSizeLabel'     => __( 'Font size (em)', 'bismika' ),
            'fontWeightLabel'   => __( 'Font weight', 'bismika' ),
        ],
    ] );
}

/*
 * Arabic block styles + fonts inside the (iframed) editor canvas.
 * Previously enqueued on enqueue_block_editor_assets with a dependency on
 * the front-end-only 'bismika-base' handle, so it silently never loaded.
 * @since 2.15.0
 */
add_action( 'enqueue_block_assets', 'bismika_enqueue_arabic_editor_canvas_styles' );
function bismika_enqueue_arabic_editor_canvas_styles() {
    if ( ! is_admin() ) {
        return;
    }
    wp_enqueue_style(
        'bismika-blocks-arabic-editor',
        BISMIKA_URI . '/assets/css/blocks-arabic.css',
        [],
        BISMIKA_VERSION
    );
    wp_add_inline_style( 'bismika-blocks-arabic-editor', bismika_arabic_font_face_css() );
}

add_action( 'wp_enqueue_scripts', 'bismika_register_arabic_block_style' );

function bismika_register_arabic_block_style() {
    wp_register_style(
        'bismika-blocks-arabic-style',
        false,
        [ 'bismika-base' ],
        BISMIKA_VERSION
    );
}


/* ============================================================
   6. BLOCK CATEGORY
   Adds "Arabic Content" category to the block inserter.
   ============================================================ */

add_filter( 'block_categories_all', 'bismika_arabic_block_category', 10, 2 );

function bismika_arabic_block_category( $categories, $post ) {
    // Insert after the "text" category
    $insert_after = 'text';
    $new_category = [
        'slug'  => 'bismika-arabic',
        'title' => __( 'Arabic Content', 'bismika' ),
        'icon'  => null,
    ];

    $index = array_search( $insert_after, array_column( $categories, 'slug' ), true );
    if ( $index !== false ) {
        array_splice( $categories, $index + 1, 0, [ $new_category ] );
    } else {
        array_unshift( $categories, $new_category );
    }

    return $categories;
}


/* ============================================================
   7. HELPER — @font-face CSS string (reused for editor iframe)
   ============================================================ */

function bismika_arabic_font_face_css() {
    $f = BISMIKA_URI . '/assets/fonts';
    return '
@font-face {
    font-family: "BismikaQuran";
    src: url("' . esc_url( $f . '/kfgqpc-hafs-uthmanic-script-regular.woff2' ) . '") format("woff2");
    font-weight: normal; font-style: normal; font-display: swap;
}
@font-face {
    font-family: "BismikaAyahMarker";
    src: url("' . esc_url( $f . '/kfgqpc-hafs-uthmanic-script-regular.woff2' ) . '") format("woff2");
    font-weight: normal; font-style: normal; font-display: swap;
    unicode-range: U+06DD;
}
@font-face {
    font-family: "BismikaHadith";
    src: url("' . esc_url( $f . '/noto-naskh-arabic-regular.woff2' ) . '") format("woff2");
    font-weight: 400; font-style: normal; font-display: swap;
}
@font-face {
    font-family: "BismikaHadith";
    src: url("' . esc_url( $f . '/noto-naskh-arabic-bold.woff2' ) . '") format("woff2");
    font-weight: 700; font-style: normal; font-display: swap;
}';
}


/* ============================================================
   QUR'AN IN ARTICLE TEXT (3.0.1)
   Every Qur'anic verse quoted in Arabic is set in KFGQPC Hafs,
   whether or not it sits in a Quranic Verse block. A run of
   Arabic in an article counts as Qur'an when it carries the
   Uthmani script's own signs (alef wasla, the small high marks,
   the end-of-ayah sign, the ornate brackets), or when it is
   introduced as the Qur'an or a verse and its reference (Surah,
   Qur'an, a chapter:verse number) follows before any other
   Arabic. A run carrying a hadith's signs (an isnad, the
   salutation, "may Allah be pleased with") never counts.
   The run is wrapped in <span class="bismika-ayah" lang="ar"
   dir="rtl">; hadith and other Arabic keep Noto Naskh.
   ============================================================ */

/**
 * Wrap the Qur'anic Arabic in an article's HTML.
 *
 * @param string $html Article HTML.
 * @return string
 */
function bismika_mark_ayat( $html ) {
	$html = (string) $html;
	if ( ! preg_match( '/[\x{0600}-\x{06FF}]/u', $html ) || ! is_singular() ) {
		return $html;
	}
	/* Quranic Verse blocks, scripts and styles are left as they are. */
	$kept = array();
	$html = preg_replace_callback( '~<(script|style)\b.*?</\1>|<(blockquote|div|p)\b[^>]*class="[^"]*bismika-(?:quran|hadith)[^"]*"[^>]*>.*?</\2>|<span class="bismika-ayah"[^>]*>.*?</span>~is', static function ( $m ) use ( &$kept ) {
		$kept[] = $m[0];
		return '<!--bismika-ayah-kept-' . ( count( $kept ) - 1 ) . '-->';
	}, $html );

	$arabic  = '\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}';
	$run     = '/[' . $arabic . '](?:[' . $arabic . '\s\x{200C}-\x{200F}.,:;!()\[\]0-9]*[' . $arabic . '])?/u';
	$uthmani = '/[\x{06D6}-\x{06ED}\x{08F0}-\x{08F3}\x{FD3E}\x{FD3F}]/u';
	$hadith  = '/حدثنا|حَدَّثَنَا|أَخْبَرَنَا|أخبرنا|\x{FDFA}|صلى الله عليه|صَلَّى اللَّهُ|رضي الله|رَضِيَ اللَّهُ|قال رسول|قَالَ رَسُولُ/u';
	$intro   = '/\b(?:qur[\'ʾ’]?[aā]n|surah|sūrah|sura|verses?|ayah|āyah|ayat|āyāt)\b/iu';
	$ref     = '/(?:\b(?:qur[\'ʾ’]?[aā]n|surah|sūrah|sura)\b[^0-9\x{0600}-\x{06FF}]{0,60}|\bQ\.?\s*)\d{1,3}\s*:\s*\d{1,3}/iu';
	$clean   = static function ( $text ) {
		return str_replace( array( "\u{00AD}", "\u{00A0}" ), array( '', ' ' ), html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	};

	$parts = preg_split( '/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$plain = '';
	$map   = array(); // part index => offset of its text in $plain
	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 ) {
			$plain .= ' ';
			continue;
		}
		$map[ $i ] = strlen( $plain );
		$plain    .= $part;
	}
	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 || '' === trim( $part ) || ! preg_match_all( $run, $part, $runs, PREG_OFFSET_CAPTURE ) ) {
			continue;
		}
		$out  = '';
		$last = 0;
		foreach ( $runs[0] as $r ) {
			list( $text, $at ) = $r;
			$words = preg_split( '/\s+/u', trim( $text ) );
			$ayah  = false;
			if ( count( $words ) >= 2 && ! preg_match( $hadith, $text ) ) {
				if ( preg_match( $uthmani, $text ) ) {
					$ayah = true;
				} else {
					$pos    = $map[ $i ] + $at;
					$before = substr( $plain, max( 0, $pos - 240 ), min( 240, $pos ) );
					$after  = substr( $plain, $pos + strlen( $text ), 600 );
					$next   = preg_match( '/[' . $arabic . ']/u', $after, $n, PREG_OFFSET_CAPTURE ) ? $n[0][1] : strlen( $after );
					$ayah   = preg_match( $intro, $clean( $before ) ) && preg_match( $ref, $clean( substr( $after, 0, $next ) ) );
				}
			}
			$out .= substr( $part, $last, $at - $last );
			$out .= $ayah ? '<span class="bismika-ayah" lang="ar" dir="rtl">' . $text . '</span>' : $text;
			$last = $at + strlen( $text );
		}
		$parts[ $i ] = $out . substr( $part, $last );
	}
	$html = implode( '', $parts );
	foreach ( $kept as $k => $chunk ) {
		$html = str_replace( '<!--bismika-ayah-kept-' . $k . '-->', $chunk, $html );
	}
	return $html;
}
add_filter( 'the_content', 'bismika_mark_ayat', 11 );
