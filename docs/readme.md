# Bismika Allahuma — Technical Reference

**Version:** 2.14.0
**Type:** Classical PHP child theme of Twenty Twenty-Five
**Parent:** `twentytwentyfive`
**Text domain:** `bismika`
**Function prefix:** `bismika_`
**CSS class prefix:** `bismika-`
**Requires WordPress:** 6.7+
**Tested up to:** 6.8
**Requires PHP:** 7.4+
**Licence:** GPLv2 or later
**Site:** bismikaallahuma.org

---

## Table of Contents

1. [Overview](#overview)
2. [System requirements](#system-requirements)
3. [File structure](#file-structure)
4. [PHP architecture](#php-architecture)
5. [CSS architecture](#css-architecture)
6. [JavaScript architecture](#javascript-architecture)
7. [Font system](#font-system)
8. [Arabic content system](#arabic-content-system)
9. [Theme Options](#theme-options)
10. [Customizer](#customizer)
11. [Navigation menus](#navigation-menus)
12. [Image sizes](#image-sizes)
13. [Shortcodes](#shortcodes)
14. [Gutenberg blocks](#gutenberg-blocks)
15. [Schema and SEO](#schema-and-seo)
16. [Security](#security)
17. [Performance](#performance)
18. [Accessibility](#accessibility)
19. [i18n](#i18n)
20. [Development notes](#development-notes)

---

## Overview

Bismika Allahuma is a classical PHP child theme of Twenty Twenty-Five, reconstructed
from a Newspaper/tagDiv v12.7.1 installation via direct database analysis. All tagDiv
runtime dependencies have been eliminated. The theme uses WordPress core template
hierarchy, `WP_Query`, and standard template tags exclusively. No page builders, block
plugins, or external APIs are required or used.

### Parent theme suppression

The parent theme's block template system is suppressed on the front end via three
independent layers:

1. `block_template_hierarchy` filter returns `[]` — no block template is proposed
2. `template_include` filter forces PHP template files at priority 99
3. `wp_head` nuclear CSS rule hides any leaked TT25 block output as a failsafe

The block editor is fully available for content authoring within posts and pages.

---

## System requirements

| Requirement | Minimum |
|-------------|---------|
| WordPress | 6.7 |
| PHP | 7.4 |
| Parent theme | Twenty Twenty-Five (any version) |
| MySQL | 8.0 |

No required plugins. Optional SEO integrations: Yoast SEO, RankMath, All-in-One SEO.
When any of these is active, the theme yields its own canonical, Open Graph, and
JSON-LD output automatically.

---

## File structure

```
bismikaallahuma/
├── assets/
│   ├── css/
│   │   ├── main.css              # Primary stylesheet — always loaded (~130KB)
│   │   ├── mobile-fixes.css      # Touch targets, overflow, iOS font floors (~18KB)
│   │   ├── archive.css           # Archive and grid layouts — conditional (~9KB)
│   │   ├── single.css            # Single post, comments, dark mode — conditional (~17KB)
│   │   ├── footer.css            # Footer, 404, glossary modal (~8KB)
│   │   ├── blocks-arabic.css     # Arabic block styles — editor + front end (~3KB)
│   │   ├── print.css             # Print-optimised article styles (~2KB)
│   │   ├── editor.css            # Block editor preview styles (~3KB)
│   │   └── admin-options.css     # Theme Options admin styles (~5KB)
│   ├── fonts/
│   │   ├── bell-mt.woff                              # Heading font (preloaded)
│   │   ├── bell-mt-grassetto.woff                    # Bold heading font (preloaded)
│   │   ├── adobe-arabic-regular.woff                 # General Arabic (conditional via unicode-range)
│   │   ├── montserrat-regular.woff2                  # UI font 400 (preloaded)
│   │   ├── montserrat-semibold.woff2                 # UI font 600 (not preloaded)
│   │   ├── montserrat-bold.woff2                     # UI font 700 (preloaded)
│   │   ├── kfgqpc-hafs-uthmanic-script-regular.woff2 # Quranic Arabic + ayah marker (conditional)
│   │   ├── noto-naskh-arabic-regular.woff2           # Hadith / citation Arabic 400 (conditional)
│   │   ├── noto-naskh-arabic-medium.woff2            # Hadith / citation Arabic 500 (conditional)
│   │   ├── noto-naskh-arabic-semibold.woff2          # Hadith / citation Arabic 600 (conditional)
│   │   └── noto-naskh-arabic-bold.woff2              # Hadith / citation Arabic 700 (conditional)
│   ├── images/
│   │   ├── logo-header.avif
│   │   ├── logo-footer.avif
│   │   ├── bg-site.avif
│   │   ├── placeholder.svg
│   │   └── seasonal/
│   │       ├── ramadan.png
│   │       ├── eid-fitri.png
│   │       └── hijri.png
│   └── js/
│       ├── theme.js              # Sticky header, mobile nav, progress bar, share, glossary modal
│       ├── bismika-scroll.js     # Infinite scroll handler
│       ├── blocks-arabic.js      # Gutenberg block editor UI (no build step)
│       ├── editor.js             # Block editor style registration and Polemical variation
│       ├── admin-options.js      # Theme Options tab switching
│       ├── customizer-preview.js # Live Customizer preview (colours + typography only)
│       ├── imagesloaded.min.js   # Bundled: imagesLoaded v5.0.0
│       └── infinite-scroll.min.js # Bundled: Infinite Scroll v5.0.0
├── docs/
│   ├── ssot.md                   # Single Source of Truth — canonical reference
│   ├── readme.md                 # This file — technical reference
│   ├── upgrading.md              # Upgrade paths + Mobile-First roadmap
│   └── changelog.md              # Full version history (75 entries)
├── inc/
│   ├── security.php              # Malware suppression — MUST be first require
│   ├── security-headers.php      # X-Content-Type-Options, Referrer-Policy, Permissions-Policy
│   ├── theme-options.php         # Admin page, bismika_opt(), sanitization, audit log
│   ├── setup.php                 # Theme supports, menus, image sizes, widgets
│   ├── assets.php                # Enqueue styles/scripts, @font-face, noindex
│   ├── feed-redirector.php       # Suppress RSS/Atom feeds, 301 to canonical
│   ├── arabic-fonts.php          # Arabic @font-face, CSS classes, shortcodes, blocks
│   ├── footnotes.php             # [fn] / [footnotes] shortcodes with back-references
│   ├── blocks-editorial.php      # Gutenberg integrations: pullquote style, footnote format, footnotes block
│   ├── glossary-linker.php       # Opt-in auto-linking of glossary CPT terms
│   ├── template-tags.php         # Post cards, thumbnails, meta, reading time
│   ├── queries.php               # WP_Query helpers for homepage sections
│   ├── helpers.php               # Pagination, breadcrumbs, section labels
│   └── customizer.php            # Minimal Customizer: colours + typography only
├── template-parts/
│   ├── site-branding.php         # Logo, site name, seasonal icon
│   ├── primary-nav.php           # Main navigation bar
│   ├── post-card.php             # Standard post card
│   ├── post-card-featured.php    # Large featured post card
│   ├── post-meta.php             # Inline meta: author, date, reading time
│   ├── archive-grid.php          # Reusable 3-column archive grid
│   ├── footer-widgets.php        # 3-column footer layout
│   ├── section-header.php        # Section title with gold underline accent
│   ├── topic-item.php            # Topic column list item
│   └── topic-item-featured.php   # Topic column featured item
├── functions.php                 # Bootstrap: constants, load order, hooks, schema, OG
├── style.css                     # Theme metadata (version source of truth)
├── theme.json                    # Block editor design tokens
├── readme.txt                    # WordPress.org plain-text readme
├── front-page.php                # Portal homepage
├── single.php                    # Single post
├── header.php                    # Site header (topbar, branding row, nav row, sticky)
├── footer.php                    # Site footer
├── category.php                  # Category archive
├── archive.php                   # General archive fallback
├── author.php                    # Author archive
├── date.php                      # Date archive
├── tag.php                       # Tag archive
├── search.php                    # Search results
├── page.php                      # Static pages
├── page-glossary.php             # Glossary page (Template Name: Glossary)
├── page-popular-topics.php       # Popular Topics page template
├── home.php                      # Blog posts index
├── 404.php                       # Not found
├── comments.php                  # Comment list and form
├── searchform.php                # Search form partial
├── sidebar.php                   # Sidebar partial
└── index.php                     # Required fallback
```

---

## PHP architecture

### Module load order in `functions.php`

The order is fixed. `security.php` must be first.

```php
require inc/security.php          //  1 — malware suppression before any plugin loads
require inc/security-headers.php  //  2 — conservative header fallbacks (front-end only)
require inc/theme-options.php     //  3 — bismika_opt() must be available to all modules
require inc/setup.php             //  4 — theme supports, menus, image sizes
require inc/assets.php            //  5 — enqueue hooks
require inc/feed-redirector.php   //  6 — feed suppression, 301 redirects, robots.txt
require inc/arabic-fonts.php      //  7 — Arabic @font-face, shortcodes, blocks
require inc/footnotes.php         //  8 — [fn] / [footnotes] shortcodes
require inc/blocks-editorial.php  //  9 — Gutenberg integrations for editorial shortcodes
require inc/glossary-linker.php   // 10 — glossary CPT auto-linker (opt-in)
require inc/template-tags.php     // 11 — card/meta output functions
require inc/queries.php           // 12 — homepage query helpers
require inc/helpers.php           // 13 — pagination, breadcrumbs
require inc/customizer.php        // 14 — Customizer (no early dependencies)
```

### Constants

| Constant | Value | Purpose |
|----------|-------|---------|
| `BISMIKA_VERSION` | `'2.14.0'` | Asset cache-busting string |
| `BISMIKA_DIR` | `get_stylesheet_directory()` | Absolute path to theme root |
| `BISMIKA_URI` | `get_stylesheet_directory_uri()` | URL to theme root |
| `BISMIKA_LOGO_URL` | `BISMIKA_URI . '/assets/images/logo-header.avif'` | Header logo |
| `BISMIKA_FOOTER_LOGO_URL` | `BISMIKA_URI . '/assets/images/logo-footer.avif'` | Footer logo |

### `bismika_opt()`

```php
bismika_opt( string $key, mixed $default = '' ) : mixed
```

Single accessor for all theme options. Never read from `get_option( 'bismika_theme_options' )`
directly in templates or modules.

---

## CSS architecture

### Load strategy

| Handle | File | Condition | Size |
|--------|------|-----------|------|
| `bismika-main` | `main.css` | Always | ~130KB |
| `bismika-mobile` | `mobile-fixes.css` | Always | ~18KB |
| `bismika-archive` | `archive.css` | Archives, home, front page, search | ~9KB |
| `bismika-single` | `single.css` | `is_singular()` | ~17KB |
| `bismika-footer` | `footer.css` | Always | ~8KB |
| `bismika-print` | `print.css` | Always (media="print") | ~2KB |
| `bismika-editor` | `editor.css` | Block editor only | ~3KB |
| `bismika-admin` | `admin-options.css` | Admin only | ~5KB |
| `bismika-blocks-arabic-style` | `blocks-arabic.css` | When Arabic blocks registered | ~3KB |

`main.css` is intentionally monolithic. The modular split attempted in v2.2.x was
incomplete and caused ordering bugs. It remains as one file.

### CSS custom properties (design tokens)

All design tokens are declared in `:root` in `main.css`:

| Token | Default | Role |
|-------|---------|------|
| `--bm-primary` | `#4267b2` | Brand blue — buttons, links, accents |
| `--bm-dark` | `#15274c` | Dark navy — headings |
| `--bm-light` | `#f0f3f9` | Page background |
| `--bm-text` | `#5d6983` | Body text |
| `--bm-gold-accent` | `#c09a3e` | Gold — section bars, meta separators |
| `--bm-card-bg` | gradient `#fafbfc→#f0f3f7` | Card backgrounds |
| `--bm-border` | `#dce3f1` | Border colour |
| `--bm-radius-md` | `6px` | Standard border radius |
| `--bm-radius-pill` | `999px` | Pill-shaped elements |
| `--bm-font-sans` | `'Montserrat', sans-serif` | UI / meta |
| `--bm-font-primary` | `'Bell MT', serif` | Body headings |

### Dark mode

Activated by `html[data-theme="dark"]`. Toggled by `theme.js`, stored in
`localStorage`. Rules use `html[data-theme="dark"] .selector { }` co-located with
their light-mode counterparts.

---

## JavaScript architecture

### Script handles and load strategy

| Handle | File | Strategy | Condition |
|--------|------|----------|-----------|
| `bismika-theme` | `theme.js` | `defer`, in footer | Always |
| `bismika-imagesloaded` | `imagesloaded.min.js` | `defer`, in footer | Infinite scroll pages |
| `bismika-infinitescroll` | `infinite-scroll.min.js` | `defer`, in footer | Infinite scroll pages |
| `bismika-scroll` | `bismika-scroll.js` | `defer`, in footer | Infinite scroll pages |
| `bismika-blocks-arabic` | `blocks-arabic.js` | Standard | Block editor only |

All theme scripts use the WP 6.3 native `strategy: 'defer'` argument. The old
`script_loader_tag` filter hack was removed in v2.10.0.

No build pipeline is required. All JavaScript is ES5-compatible. `blocks-arabic.js`
uses `window.wp.*` globals from WordPress core — no npm, webpack, or Babel.

### i18n in JavaScript

All UI strings come from PHP via `wp_localize_script( 'bismika-theme', 'bismikaI18n', [...] )`.
No UI text is hardcoded in JS files.

| Key | Default value |
|-----|---------------|
| `backToTop` | Back to top |
| `mastodonPrompt` | Enter your Mastodon instance (e.g., mastodon.social): |
| `closeGlossary` | Close glossary |
| `loadingGlossary` | Loading glossary… |
| `errorGlossary` | Error loading glossary. |
| `viewFullPage` | View full page |

---

## Font system

All fonts are self-hosted. No external font CDN is used at runtime.

### Font inventory

| File | Format | Family name in CSS | Weight | Preloaded | Condition |
|------|--------|-------------------|--------|-----------|-----------|
| `bell-mt.woff` | woff | Bell MT | 400 | Yes | Always |
| `bell-mt-grassetto.woff` | woff | Bell MT | 700 | Yes | Always |
| `adobe-arabic-regular.woff` | woff | Adobe Arabic | 400 | No | Arabic pages (unicode-range) |
| `montserrat-regular.woff2` | woff2 | Montserrat | 400 | Yes | Always |
| `montserrat-semibold.woff2` | woff2 | Montserrat | 600 | No | Secondary only |
| `montserrat-bold.woff2` | woff2 | Montserrat | 700 | Yes | Always |
| `kfgqpc-hafs-uthmanic-script-regular.woff2` | woff2 | BismikaQuran / BismikaAyahMarker | 400 | No | Arabic pages (unicode-range) |
| `noto-naskh-arabic-regular.woff2` | woff2 | BismikaHadith | 400 | No | Arabic pages (unicode-range) |
| `noto-naskh-arabic-medium.woff2` | woff2 | BismikaHadith | 500 | No | Arabic pages (unicode-range) |
| `noto-naskh-arabic-semibold.woff2` | woff2 | BismikaHadith | 600 | No | Arabic pages (unicode-range) |
| `noto-naskh-arabic-bold.woff2` | woff2 | BismikaHadith | 700 | No | Arabic pages (unicode-range) |

**Rule:** Never preload a font that has a `unicode-range` in its `@font-face`.
Preloading forces the download regardless of page content, defeating the purpose
of the `unicode-range` which prevents unnecessary downloads on pages without
Arabic-script characters.

---

## Arabic content system

Implemented in `inc/arabic-fonts.php`. Three font roles, two font families.

### BismikaQuran — Quranic text

**Font:** KFGQPC Hafs Uthmanic Script (King Fahd Qur'an Printing Complex, Madinah)
**File:** `kfgqpc-hafs-uthmanic-script-regular.woff2` (104KB after woff2 conversion)
**Glyphs:** 1,572 — full Uthmanic calligraphic coverage, tajweed diacritics, all Quranic marks
**CSS class:** `.bismika-quran`, `.bismika-quran-verse__text`
**Shortcode:** `[quran ref="Surah:Ayah"]…[/quran]`
**Block:** `bismika/quran-verse`
**Sizing:** 1.8em, line-height 2.4

### BismikaAyahMarker — end-of-ayah marker

**Character:** U+06DD ۝ — ARABIC END OF AYAH (فاصلة, *fāṣila*)
**Implementation:** Separate `@font-face` declaration using the same KFGQPC woff2 file,
scoped to `unicode-range: U+06DD` only. Applied at `body` level so the character renders
in the Uthmanic calligraphic style regardless of the surrounding font context.
**No markup required** — any ۝ character in post content uses this font automatically.

### BismikaHadith — hadith and Arabic citations

**Font:** Noto Naskh Arabic v2.021
**Files:** regular (69KB), medium (73KB), semibold (73KB), bold (69KB) — all woff2
**Glyphs:** 1,712 — full Unicode Arabic + 772 Presentation Forms
**CSS class:** `.bismika-hadith`, `.bismika-citation`
**Shortcode:** `[hadith source="…"]…[/hadith]` or `[citation source="…"]…[/citation]`
**Block:** `bismika/hadith-text`
**Sizing:** 1.3em, line-height 2.0

### Shortcode reference

Arabic content (`inc/arabic-fonts.php`):

```
[quran ref="Al-Baqarah 2:255"]Arabic verse text[/quran]
[hadith source="Sahih al-Bukhari 1"]Arabic hadith text[/hadith]
[citation source="Ibn Kathir, Tafsir al-Quran al-Azim"]Arabic text[/citation]
```

Editorial shortcodes:

```
[pullquote align="left|right" cite="Author"]Pulled-out emphasis text[/pullquote]
[polemical cite="Source title (year)" source="https://..."]Disputed claim[/polemical]
[blockquote-polemical ...]…[/blockquote-polemical]   (alias for [polemical])
```

Footnotes (`inc/footnotes.php`, @since 2.14.0):

```
Inline reference [fn]Footnote text here.[/fn] in a sentence.
…
[footnotes]   <!-- once near the end of the post -->
```

`[fn]` numbers per-post and resets at the start of each `the_content` render.
`[footnotes]` outputs an `<aside role="doc-endnotes">` containing an ordered
list with back-reference arrows. Content is passed through `wp_kses_post()`.

All Arabic shortcodes output `dir="rtl" lang="ar"` on the wrapper element.
Content is passed through `wp_kses_post()`; the `ref` / `source` attribute is
escaped with `esc_html()`.

### Othmany fonts

The Othmany font package provided (HQPB1–7, MSHQ, PageQ1–3, PageD1–2) uses a
pre-Unicode legacy PUA encoding (codepoints at 0xF020+). None of the 16 files
contain Unicode Arabic codepoints (U+0600+). They cannot be web-embedded in a
standards-compliant way and are not included in the theme. The KFGQPC U+06DD glyph
is the correct Unicode-standard equivalent of the Uthmanic end-of-ayah marker.

---

## Theme Options

**Location:** Appearance → Theme Options
**Storage:** `wp_options` key `bismika_theme_options` (serialized array)
**Accessor:** `bismika_opt( $key, $default )` — never read the raw option directly

| Tab | Representative settings |
|-----|------------------------|
| Footer | `bismika_footer_description`, `bismika_copyright`, `bismika_copyright_legal` |
| Social Media | `bismika_social_youtube`, `bismika_social_facebook`, `bismika_social_twitter`, `bismika_social_telegram`, `bismika_social_whatsapp`, `bismika_social_linkedin`, `bismika_social_reddit`, `bismika_social_pinterest`, `bismika_social_threads`, `bismika_social_mastodon`, `bismika_social_truth` |
| Header | `bismika_support_url`, `bismika_seasonal_icon` |
| Homepage | `bismika_cat_opinions`, `bismika_cat_polemics`, `bismika_cat_latest`, `bismika_cat_topics`, `bismika_posts_per_section`, `bismika_count_polemics`, `bismika_show_topics` |
| Single Posts | `bismika_related_articles`, `bismika_related_count`, `bismika_post_nav` |
| Advanced | `bismika_infinite_scroll`, `bismika_mywot`, `bismika_analytics_id`, `bismika_head_code`, `bismika_copy_protection`, `bismika_glossary_autolink` |

---

## Customizer

Intentionally restricted to two sections. All other settings belong in Theme Options.

| Section | Controls | CSS custom property affected |
|---------|----------|------------------------------|
| Brand Colors | Primary blue, dark navy, light bg, body text, borders | `--bm-primary`, `--bm-dark`, `--bm-light`, `--bm-text`, `--bm-border` |
| Typography | Body font size (12–24px), single post font size (14–22px) | `font-size` on `body` / `.bismika-single-content` |

**Removed Customizer settings (do not re-add):**
`bismika_show_topbar` (v2.6.1), `bismika_branding_bg_image` (v2.6.1),
`bismika_footer_about` (v2.6.1), `bismika_copyright_text` (v2.6.1).

---

## Navigation menus

| Slug | Location | Template |
|------|----------|----------|
| `primary` | Main navigation bar | `template-parts/primary-nav.php` |
| `topbar` | Top bar strip | `header.php` |
| `sticky` | Sticky header | `header.php` |
| `footer_secondary` | Footer pages nav bar | `footer.php` |
| `footer_pages` | Footer right column | `template-parts/footer-widgets.php` |

`footer_categories` was removed in v2.6.1. Do not re-add it.

---

## Image sizes

| Slug | Width | Height | Crop | `sizes` attribute |
|------|-------|--------|------|-------------------|
| `bismika-featured-large` | 1920 | auto | No | `100vw` |
| `bismika-card` | 600 | 400 | Yes | `(max-width: 479px) calc(100vw - 40px), (max-width: 767px) calc(50vw - 32px), 600px` |
| `bismika-thumb` | 300 | 200 | Yes | `(max-width: 767px) calc(100vw - 40px), 300px` |
| `bismika-square` | 200 | 200 | Yes | `200px` |

`bismika_thumbnail_filter` in `inc/template-tags.php` injects the `sizes` values.

---

## Shortcodes

| Shortcode | Alias | Output element | Font |
|-----------|-------|----------------|------|
| `[pullquote align cite]` | — | `<aside class="bismika-pullquote">` | Bell MT |
| `[polemical cite source]` | `[blockquote-polemical]` | `<blockquote class="bismika-polemical">` | Monospace |
| `[quran ref]` | — | `<blockquote class="bismika-quran-verse" dir="rtl" lang="ar">` | BismikaQuran |
| `[hadith source]` | `[citation source]` | `<blockquote class="bismika-hadith-text" dir="rtl" lang="ar">` | BismikaHadith |

---

## Gutenberg blocks

All blocks are server-side rendered (`save: null`, PHP `render_callback`). No build
step required. Editor UI uses `window.wp.*` globals from WordPress core.

| Block | Category | Attributes | Render |
|-------|----------|-----------|--------|
| `bismika/quran-verse` | `bismika-arabic` | `arabicText`, `verseRef`, `fontSize` | `bismika_render_quran_verse_block()` (server) |
| `bismika/hadith-text` | `bismika-arabic` | `arabicText`, `sourceText`, `fontWeight` | `bismika_render_hadith_text_block()` (server) |
| `bismika/footnotes` | `text` | none | static block — `save()` returns `[footnotes]` (@since 2.14.0) |

**Block category:** `bismika-arabic` ("Arabic Content") inserted after the "Text"
category in the block inserter.

**Editor assets:**
- Script handle: `bismika-blocks-arabic` → `assets/js/blocks-arabic.js`
- Style handle: `bismika-blocks-arabic-editor` → `assets/css/blocks-arabic.css`
- Arabic `@font-face` is injected into the editor iframe via `wp_add_inline_style`
  so live preview in the editor uses the actual fonts.
- Editorial integrations (pullquote style, footnote format, footnotes block):
  `bismika-blocks-editorial` → `assets/js/blocks-editorial.js` (@since 2.14.0).

### Block style variations

| Block | Style name | Source | Effect |
|-------|------------|--------|--------|
| `core/quote` | `polemical` | `assets/js/editor.js` | Red left border, monospace, warm pink background — for polemicist citations |
| `core/pullquote` | `bismika` | `assets/js/blocks-editorial.js` (@since 2.14.0) | UX marker — front-end CSS already styles every pullquote identically to `[pullquote]` shortcode |

### Rich-text formats

| Format | Source | Toolbar action |
|--------|--------|----------------|
| `bismika/footnote` | `assets/js/blocks-editorial.js` (@since 2.14.0) | Wraps the rich-text selection in `[fn]…[/fn]`. The existing footnote shortcode handler renders the inline marker and accumulates the per-post numbered list. |

---

## Schema and SEO

### JSON-LD by page type

| Page type | Schema type | Detection |
|-----------|-------------|-----------|
| All pages | `Organization`, `WebSite` + `SearchAction` | Always |
| Single posts | `ScholarlyArticle` | `is_singular( 'post' )` |
| Category / archive | `CollectionPage` | `is_archive()` |
| Author archive | `ProfilePage` | `is_author()` |
| Glossary CPT | `DefinedTermSet` | `is_singular( 'bismika_glossary' )` |
| Static pages | `WebPage` | `is_page()` |

### SEO plugin detection

All canonical, Open Graph, and JSON-LD output is suppressed when detected:
```php
defined( 'WPSEO_VERSION' )                // Yoast SEO
class_exists( 'RankMath' )               // RankMath
class_exists( 'AIOSEO\Plugin\AIOSEO' )   // All-in-One SEO
```

### Open Graph

`og:image:width` and `og:image:height` are populated from `wp_get_attachment_image_src()`
metadata — never hardcoded. `og:image:type`, `og:image:alt` are also emitted.

### Noindex on paged archives

When infinite scroll is active, archives at `?paged=N` (N > 1) emit
`<meta name="robots" content="noindex, follow">` to prevent thin paginated pages
from being indexed while preserving link equity crawlability.

---

## Security

### Input sanitization

| Input type | Save | Output |
|------------|------|--------|
| Integer | `absint()` | `absint()` |
| URL | `esc_url_raw()` | `esc_url()` |
| Plain text | `sanitize_text_field()` | `esc_html()` |
| Textarea | `sanitize_textarea_field()` | `esc_html()` |
| Controlled HTML | `wp_kses_post()` | `wp_kses_post()` |
| Head code | `bismika_sanitize_head_code()` | echo (sanitized on save) |

### Security rules

- `wp_safe_redirect()` always — never bare `wp_redirect()`
- `wp_verify_nonce()` on all form submissions
- `current_user_can( 'edit_theme_options' )` on all admin actions
- `get_search_query()` always wrapped in `esc_html()`
- `get_the_title()` always wrapped in `esc_html()` in non-template contexts
- Glossary modal HTML inserted via `document.importNode()` — never `innerHTML`
- Mastodon instance from `prompt()` stripped to `[a-zA-Z0-9.\-]+` before use in URLs

### Malware suppression (`inc/security.php`)

Loaded as the first `require` in `functions.php`, before any plugin code runs.

| Layer | Hook | Mechanism |
|-------|------|-----------|
| 1 | `option_active_plugins` priority 0 | Slug/path blocklist — known dropper variants |
| 2 | `plugins_loaded` priority 0 | File content scan — XOR+atob+`new Function`+`wp_footer` signature |
| 3 | `wp_footer` ob_start buffer | Strips inline `<script>` blocks containing the known Polygon contract address |

Admin notice transient fires on any layer trigger. All events written to error log.
Disclosure policy and runbook live in `SECURITY.md` at the repo root.

### Security header fallbacks (`inc/security-headers.php`, @since 2.14.0)

Emitted on `send_headers` for front-end requests only (skipped in admin and REST).
Each header is suppressed if a server, CDN, or security plugin has already set it.

| Header | Default value |
|--------|---------------|
| `X-Content-Type-Options` | `nosniff` |
| `Referrer-Policy` | `strict-origin-when-cross-origin` |
| `Permissions-Policy` | denies `camera`, `microphone`, `geolocation`, `payment`, `usb`, `magnetometer`, `gyroscope`, `accelerometer` |

Filterable via `bismika_security_headers` (return `[]` to disable; set a value
to `''` to skip an individual header). CSP, HSTS, and `frame-ancestors` are
intentionally **not** emitted from a theme — too site-specific.

### Theme Options audit log (@since 2.14.0)

Saving the Theme Options form writes a single line to the PHP error log:

```
[Bismika Audit] Theme Options changed by <login> (id=<n>); keys=<csv>; sensitive=<csv>
```

Sensitive fields (`bismika_head_code`, `bismika_analytics_id`) are recorded by
key only — never by value.

### MyWOT Subresource Integrity (@since 2.14.0)

The MyWOT badge `<script>` accepts an optional SRI hash via the
`bismika_mywot_integrity` filter. When non-empty, `integrity=` and
`crossorigin="anonymous"` are emitted. Default empty preserves prior behaviour.

```php
add_filter( 'bismika_mywot_integrity', static fn() => 'sha384-…' );
```

---

## Performance

### Lighthouse baseline (19 April 2026, live site on v2.5.2)

| Metric | Desktop | Mobile |
|--------|---------|--------|
| Performance | 92 | 52 |
| Accessibility | 85 | 88 |
| Best Practices | 100 | 100 |
| SEO | 92 | 92 |
| FCP | 0.5s | 2.1s |
| LCP | 1.2s | 5.0s |
| TBT | 50ms | 920ms |
| CLS | 0 | 0 |

Mobile TBT 920ms is driven by jQuery + GTM + the WordPress
`optimization-detective → web-vitals → image-prioritizer` plugin chain
(critical path 9,948ms). This is not caused by the theme.

### Theme performance rules

- `no_found_rows: true` on all homepage `WP_Query` calls
- Related posts cached in transients (12h TTL, invalidated on `save_post`)
- Non-LCP images: `loading="lazy"` via `bismika_lazy_load_images()`
- LCP image on single posts: `fetchpriority="high"`, no `loading="lazy"`
- `sizes` attribute injected by `bismika_thumbnail_filter` reflects actual column widths
- Infinite scroll threshold: 600px on mobile (≤767px), 400px on desktop
- All theme scripts use `strategy: 'defer'` (WP 6.3 native API)
- `prefers-reduced-motion` guards on every CSS animation
- `unicode-range` on all Arabic fonts — browser downloads only on Arabic-content pages

---

## Accessibility

WCAG 2.1 AA is the conformance target.

- All primary interactive elements: 44 × 44px minimum on mobile (≤767px)
- Category chip links: 24px minimum height (Lighthouse threshold)
- `aria-hidden` on hidden interactive containers always paired with `inert`
- `aria-expanded` kept in sync across all controls targeting the same region
- On burger menu open, focus moves to the first focusable menu item
- Full Tab / Shift+Tab focus trap within open menus and modals
- Arabic content shortcodes and blocks emit `dir="rtl" lang="ar"` on the wrapper

**Contrast:** All text/background pairs verified at WCAG 2.1 AA (4.5:1 normal,
3:1 large). `opacity` must not be applied to text colour — opacity composites the
declared colour against the background, producing a rendered pixel colour that may
fail contrast even when the declared colour passes in isolation.

---

## i18n

All PHP strings are wrapped in `__()`, `_e()`, `esc_html__()`, `esc_html_e()`, or
`esc_attr_e()` with the `bismika` text domain. JavaScript UI strings are localised
via `wp_localize_script()`.

---

## Development notes

### `isset()` — known fatal error pattern

**Never pass a function call to `isset()`.** This caused fatal errors in v2.4.3–v2.4.5.

```php
// ❌ Fatal on PHP 8.0
if ( isset( sanitize_text_field( wp_unslash( $_GET['updated'] ) ) ) ) { ... }

// ✅ Correct
if ( isset( $_GET['updated'] ) ) {
    $val = sanitize_text_field( wp_unslash( $_GET['updated'] ) );
}
```

### Intentional phpcs:ignore annotations

| File | Annotation reason |
|------|------------------|
| `front-page.php` | `implode()` of pre-escaped `ob_start()` output is safe |
| `functions.php` | `bismika_head_code` echoed raw; sanitized with `bismika_sanitize_head_code()` on save |
| `single.php` | `the_content()` already sanitized by WP core pipeline |
| `template-parts/footer-widgets.php` | `$icon` is a static SVG string defined in the same file |

### Reading time

`reading_time()` uses `preg_match_all('/\S+/u')` for word counting. The `u` flag
enables Unicode mode, correctly counting Arabic words (each whitespace-delimited
token is one word regardless of script). Reading speed: 200 wpm for both Arabic
and Latin text.
