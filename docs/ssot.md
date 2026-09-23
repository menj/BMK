# Bismika Allahuma — Single Source of Truth

**Version:** 2.14.0  
**Last updated:** 2026-05-09  
**Status:** Active development — v3.0.0 targets post-deployment Phase 8 audit

This document is the canonical reference for every architectural decision,
naming convention, and system boundary in the theme. When any other document
conflicts with this one, this one is correct. Update it whenever a decision
changes.

## Security Audit Snapshot - 2026-05-09 (v2.14.0)

```yaml
current-version: "2.14.0"
previous-version: "2.13.1"
audit-date: "2026-05-09"
release-type: "minor"
scope-reviewed: "WordPress theme source code in bismikaallahuma/"
security-summary:
  confirmed-findings: 0
  fixed-findings: 0
  proposed-fixes: 0
  false-positives: 3
  residual-risks: 3
hardening-additions:
  - "inc/security-headers.php (X-Content-Type-Options, Referrer-Policy, Permissions-Policy)"
  - "MyWOT Subresource Integrity filter"
  - "Theme Options audit log"
  - "SECURITY.md disclosure policy and runbook"
  - "phpcs.xml.dist coding-standards ruleset"
editorial-additions:
  - "[fn] / [footnotes] shortcodes"
  - "bismika/footnotes block"
  - "bismika/footnote rich-text format"
  - "core/pullquote 'Bismika' style variation"
  - "Glossary auto-linker (opt-in)"
changed-files:
  code:
    - "functions.php"
    - "inc/theme-options.php"
    - "inc/security-headers.php (new)"
    - "inc/footnotes.php (new)"
    - "inc/blocks-editorial.php (new)"
    - "inc/glossary-linker.php (new)"
    - "assets/js/blocks-editorial.js (new)"
    - "assets/css/print.css"
    - "style.css"
  documentation:
    - "readme.txt"
    - "docs/upgrading.md"
    - "docs/changelog.md"
    - "docs/ssot.md"
    - "SECURITY.md (new)"
    - "phpcs.xml.dist (new)"
release-readiness:
  version-bumped: true
  changelog-updated: true
  upgrade-notes-updated: true
  readme-updated: true
  tests-run: "static checks only; PHP CLI unavailable locally"
  residual-risk-reviewed: true
```

Audit verdict: clean. The 2.14.0 release adds defence-in-depth and editorial
features only; no vulnerabilities were identified in the 2.13.1 codebase.

Residual risks (unchanged, outside code scope):

- Site-wide CSP, HSTS, and frame-ancestors should still be configured at
  server, CDN, or security-plugin layer. The theme deliberately does not
  emit these — they are too site-specific to ship from a child theme.
- XML-RPC restriction remains a server/security-plugin concern.
- Browser cache headers and asset compression remain server concerns
  (already surfaced via the in-admin performance notice).

## Security Audit Snapshot - 2026-05-09 (v2.13.1)

```yaml
current-version: "2.13.1"
previous-version: "2.13.0"
audit-date: "2026-05-09"
release-type: "patch"
scope-reviewed: "WordPress theme source code in bismikaallahuma/"
security-summary:
  confirmed-findings: 3
  fixed-findings: 3
  proposed-fixes: 2
  false-positives: 8
  residual-risks: 2
```

Confirmed and fixed:

- `SEC-20260509-001` - feed redirect canonicalization now preserves non-feed
  query variables.
- `SEC-20260509-002` - malicious plugin suppression now preserves multisite
  network-active plugin option structure.
- `SEC-20260509-003` - feed redirector no longer disables WordPress core post
  sitemaps.

---

## Table of Contents

1. [Identity and boundaries](#1-identity-and-boundaries)
2. [Version and release conventions](#2-version-and-release-conventions)
3. [File structure and naming](#3-file-structure-and-naming)
4. [PHP architecture](#4-php-architecture)
5. [CSS architecture](#5-css-architecture)
6. [JavaScript architecture](#6-javascript-architecture)
7. [Font system](#7-font-system)
8. [Arabic content system](#8-arabic-content-system)
9. [Theme Options](#9-theme-options)
10. [Customizer](#10-customizer)
11. [Navigation menus](#11-navigation-menus)
12. [Image sizes](#12-image-sizes)
13. [Shortcodes](#13-shortcodes)
14. [Gutenberg blocks](#14-gutenberg-blocks)
15. [Schema and SEO](#15-schema-and-seo)
16. [Security](#16-security)
17. [Performance contracts](#17-performance-contracts)
18. [Accessibility standards](#18-accessibility-standards)
19. [Decisions log](#19-decisions-log)
20. [Documentation map](#20-documentation-map)
21. [Versioning and documentation policy](#21-versioning-and-documentation-policy)

---

## 1. Identity and boundaries

| Property | Value |
|----------|-------|
| Theme name | Bismika Allahuma |
| Theme slug | `bismikaallahuma` |
| Text domain | `bismika` |
| Type | Classical PHP child theme |
| Parent | `twentytwentyfive` |
| WordPress required | 6.7+ |
| WordPress tested | 6.8 |
| PHP required | 7.4+ |
| Licence | GPLv2 or later |
| Site | bismikaallahuma.org |
| Subject | Islamic apologetics — scholarly Muslim responses to anti-Islam polemics |

**Origin:** Reconstructed from a Newspaper/tagDiv v12.7.1 installation via direct
database analysis. Every tagDiv runtime dependency has been eliminated. The theme
uses WordPress core template hierarchy, `WP_Query`, and standard template tags
exclusively. No page builders, no block plugins, no external APIs.

**Parent theme suppression:** The parent theme's block template system is suppressed
on the front-end via three independent layers so that TT25's block output never
leaks through:

1. `block_template_hierarchy` filter returns `[]`
2. `template_include` filter forces PHP files at priority 99
3. Nuclear CSS rule in `wp_head` hides any leaked TT25 block output

---

## 2. Version and release conventions

**Version source of truth:** `style.css` header `Version:` field.  
All other version references (`BISMIKA_VERSION` constant, `Stable Tag` in
`readme.txt`, `**Version:**` in `docs/readme.md`) must be kept in sync with
`style.css` as part of every release.

**Versioning scheme:** Semantic — `MAJOR.MINOR.PATCH`

| Increment | When |
|-----------|------|
| MAJOR | Breaking changes requiring manual migration; major feature systems |
| MINOR | New features, significant additions, all new shortcodes/blocks |
| PATCH | Bug fixes, contrast corrections, copy fixes, minor CSS adjustments |

**Release checklist:**
1. Update `Version:` in `style.css`
2. Update `BISMIKA_VERSION` in `functions.php`
3. Update `Stable Tag:` in `readme.txt`
4. Update `**Version:**` in `docs/readme.md`
5. Update `**Version:**` and `**Last updated:**` in `docs/ssot.md`
6. Add entry to `docs/changelog.md` (newest first)
7. Add upgrade path to `docs/upgrading.md` (newest first)
8. Add upgrade notice to `readme.txt` `== Upgrade Notice ==` section
9. Update `docs/ssot.md` §19 Decisions log if any architectural decision changed
10. `zip` from parent directory: `zip -r bismikaallahuma-X.Y.Z.zip bismikaallahuma/ -x "*.DS_Store" -x "__MACOSX/*" -x "*.git/*"`

---

## 3. File structure and naming

```
bismikaallahuma/
├── assets/
│   ├── css/                    ← All stylesheets (see §5)
│   ├── fonts/                  ← All self-hosted fonts (see §7)
│   ├── images/                 ← Theme images (logos, bg, seasonal, placeholder)
│   └── js/                     ← All scripts (see §6)
├── docs/
│   ├── ssot.md                 ← THIS FILE — canonical reference
│   ├── readme.md               ← Technical reference for developers
│   ├── upgrading.md            ← Upgrade paths + Mobile-First roadmap
│   └── changelog.md            ← Full version history (75 entries as of v2.12.0)
├── inc/
│   ├── security.php            ← MUST be first require — malware suppression
│   ├── security-headers.php    ← X-Content-Type-Options, Referrer-Policy, Permissions-Policy (@since 2.14.0)
│   ├── theme-options.php       ← Admin page, bismika_opt(), sanitization, audit log
│   ├── setup.php               ← Theme supports, menus, image sizes, widgets
│   ├── assets.php              ← Enqueue styles/scripts, @font-face, noindex
│   ├── feed-redirector.php     ← Suppress RSS/Atom, 301 to canonical, robots.txt rules
│   ├── arabic-fonts.php        ← Arabic font system: @font-face, classes, shortcodes, blocks
│   ├── footnotes.php           ← [fn] / [footnotes] shortcodes (@since 2.14.0)
│   ├── blocks-editorial.php    ← Gutenberg integrations: pullquote style, footnote format, footnotes block (@since 2.14.0)
│   ├── glossary-linker.php     ← Opt-in glossary CPT auto-linker (@since 2.14.0)
│   ├── template-tags.php       ← Post cards, thumbnails, meta, reading time
│   ├── queries.php             ← WP_Query helpers for homepage sections
│   ├── helpers.php             ← Pagination, archive header, breadcrumbs, section labels
│   └── customizer.php          ← Minimal Customizer: colours + typography only
├── template-parts/             ← Partials called via get_template_part()
├── functions.php               ← Bootstrap: constants, require order, hooks, schema, OG
├── style.css                   ← Theme metadata (version source of truth)
├── readme.txt                  ← WordPress.org / FTP readme
└── [page templates]            ← front-page.php, single.php, etc.
```

**Naming conventions:**

| Thing | Convention | Example |
|-------|-----------|---------|
| PHP functions | `bismika_` prefix | `bismika_opt()` |
| CSS classes | `bismika-` prefix | `.bismika-card` |
| JS global object | `bismika` prefix | `bismikaI18n` |
| JS script handles | `bismika-` prefix | `bismika-theme` |
| CSS style handles | `bismika-` prefix | `bismika-main` |
| Block namespaces | `bismika/` | `bismika/quran-verse` |
| Block category slug | `bismika-arabic` | — |
| Constants | `BISMIKA_` prefix, UPPER_CASE | `BISMIKA_VERSION` |
| Options/mods | `bismika_` prefix | `bismika_footer_description` |

---

## 4. PHP architecture

### Module load order in `functions.php`

The order is fixed and mandatory. `security.php` MUST be first.

```php
require inc/security.php          //  1 — malware suppression before any plugin loads
require inc/security-headers.php  //  2 — conservative security header fallbacks (@since 2.14.0)
require inc/theme-options.php     //  3 — bismika_opt() must be available to all modules
require inc/setup.php             //  4 — theme supports, menus, image sizes
require inc/assets.php            //  5 — enqueue hooks
require inc/feed-redirector.php   //  6 — feed suppression, redirect, robots.txt, sitemap
require inc/arabic-fonts.php      //  7 — Arabic @font-face, shortcodes, blocks
require inc/footnotes.php         //  8 — [fn] / [footnotes] shortcodes (@since 2.14.0)
require inc/blocks-editorial.php  //  9 — Gutenberg editor integrations (@since 2.14.0)
require inc/glossary-linker.php   // 10 — glossary CPT auto-linker (@since 2.14.0)
require inc/template-tags.php     // 11 — card/meta output functions
require inc/queries.php           // 12 — homepage query helpers
require inc/helpers.php           // 13 — pagination, breadcrumbs
require inc/customizer.php        // 14 — Customizer (no early dependencies)
```

### Constants defined in `functions.php`

| Constant | Value | Purpose |
|----------|-------|---------|
| `BISMIKA_VERSION` | `'2.14.0'` | Cache-busting string for all enqueued assets |
| `BISMIKA_DIR` | `get_stylesheet_directory()` | Absolute path to theme root |
| `BISMIKA_URI` | `get_stylesheet_directory_uri()` | URL to theme root |
| `BISMIKA_LOGO_URL` | `BISMIKA_URI . '/assets/images/logo-header.avif'` | Header logo |
| `BISMIKA_FOOTER_LOGO_URL` | `BISMIKA_URI . '/assets/images/logo-footer.avif'` | Footer logo |

### `bismika_opt()` — the settings accessor

All theme option reads go through this function. Never read from `get_theme_mod()`
or `get_option()` directly in templates.

```php
bismika_opt( string $key, mixed $default = '' ) : mixed
```

Reads from the `bismika_theme_options` option array stored in `wp_options`.

### Reading time

`reading_time()` in `inc/template-tags.php` uses `preg_match_all('/\S+/u')` for
word counting. The `u` flag makes it Unicode-aware, correctly counting Arabic
words (each whitespace-separated token is one word regardless of script).
Arabic reading speed: 200 wpm. Latin reading speed: 200 wpm.

### Random article redirect

`?random=1` query var triggers a redirect to a random published post.
Uses `wp_safe_redirect()` — never bare `wp_redirect()`.

---

## 5. CSS architecture

### Load strategy

| File | Handle | Condition | Size |
|------|--------|-----------|------|
| `main.css` | `bismika-main` | Always | ~130 KB |
| `mobile-fixes.css` | `bismika-mobile` | Always | ~18 KB |
| `footer.css` | `bismika-footer` | Always | ~8 KB |
| `archive.css` | `bismika-archive` | Archives, home, front page, search | ~9 KB |
| `single.css` | `bismika-single` | `is_singular()` only | ~17 KB |
| `print.css` | `bismika-print` | Always (media="print") | ~2 KB |
| `editor.css` | `bismika-editor` | Block editor only | ~3 KB |
| `admin-options.css` | `bismika-admin` | Admin only | ~5 KB |
| `blocks-arabic.css` | `bismika-blocks-arabic-style` | When Arabic blocks present | ~3 KB |

**`main.css` is intentionally monolithic.** A modular split was incomplete in
v2.2.x and the partially-split files caused ordering bugs. It remains as one
file. The conditional `archive.css` and `single.css` supplement it.

### CSS custom properties (design tokens)

All tokens live in `:root` in `main.css`. The Customizer can override
`--bm-primary`, `--bm-dark`, `--bm-light`, `--bm-text` via `wp_add_inline_style`.

| Token | Default | Role |
|-------|---------|------|
| `--bm-primary` | `#4267b2` | Brand blue — buttons, links, accents |
| `--bm-dark` | `#15274c` | Dark navy — headings, dark surfaces |
| `--bm-light` | `#f0f3f9` | Page background |
| `--bm-text` | `#5d6983` | Body text |
| `--bm-gold-accent` | `#c09a3e` | Gold — section bars, meta separators |
| `--bm-card-bg` | gradient `#fafbfc→#f0f3f7` | Card backgrounds |
| `--bm-border` | `#dce3f1` | Border colour |
| `--bm-radius-md` | `6px` | Standard border radius |
| `--bm-radius-pill` | `999px` | Pill-shaped elements |
| `--bm-font-sans` | `'Montserrat', sans-serif` | UI / meta text |
| `--bm-font-primary` | `'Bell MT', serif` | Body headings |
| `--bm-font-meta` | `'Montserrat', sans-serif` | Small labels |

### Dark mode

Activated by `html[data-theme="dark"]`. Toggled by `theme.js` on a button click,
stored in `localStorage`. Dark mode CSS rules are in `main.css` and `single.css`
as `html[data-theme="dark"] .selector { }` blocks — never in a separate file.

**Contrast standard:** All foreground/background pairs must meet WCAG AA (4.5:1
for normal text, 3:1 for large text ≥18px or ≥14px bold). Opacity must not be
applied to text colour — use opaque equivalents instead (opacity composites down
to a rendered colour that may fail contrast even if the base colour passes).

### Touch targets

All interactive elements: 44×44px minimum on mobile (≤767px). Lighthouse Best
Practices threshold: 24×24px. Secondary decorative navigation (category chips):
24px minimum acceptable.

### `prefers-reduced-motion`

All CSS animations (`@keyframes` float, pulse, bounce, heartbeat, bismika-float,
bismika-pulse, bismika-bounce) must have a `@media (prefers-reduced-motion: reduce)`
guard that sets `animation: none`.

---

## 6. JavaScript architecture

### Script handles and load strategy

| Handle | File | Strategy | Condition |
|--------|------|----------|-----------|
| `bismika-theme` | `theme.js` | `defer`, in footer | Always |
| `bismika-imagesloaded` | `imagesloaded.min.js` | `defer`, in footer | Infinite scroll pages |
| `bismika-infinitescroll` | `infinite-scroll.min.js` | `defer`, in footer | Infinite scroll pages |
| `bismika-scroll` | `bismika-scroll.js` | `defer`, in footer | Infinite scroll pages |
| `bismika-blocks-arabic` | `blocks-arabic.js` | Standard | Block editor only |

**Defer strategy:** All theme scripts use the native WP 6.3 `strategy: 'defer'`
argument. Never use the `script_loader_tag` filter to inject `defer` as a string.

**No build pipeline.** All JS is vanilla ES5-compatible. `blocks-arabic.js` uses
`window.wp.*` globals from WordPress core. No npm, webpack, Babel, or TypeScript.

### i18n

All JS UI strings come from PHP via `wp_localize_script`. Never hardcode UI text
in JS files.

```php
wp_localize_script( 'bismika-theme', 'bismikaI18n', [
    'backToTop'       => __( 'Back to top', 'bismika' ),
    'mastodonPrompt'  => __( '...', 'bismika' ),
    'closeGlossary'   => __( '...', 'bismika' ),
    'loadingGlossary' => __( '...', 'bismika' ),
    'errorGlossary'   => __( '...', 'bismika' ),
    'viewFullPage'    => __( '...', 'bismika' ),
] );
```

### Burger menu / sticky header

Two burger buttons exist: one in the main header (`.bismika-menu-toggle`) and one
in the sticky header (`.bismika-sticky-burger`). Both control `#primary-menu`.
`theme.js` uses `querySelectorAll('.bismika-menu-toggle')` (`allToggles`) so
`aria-expanded` stays in sync across both buttons.

Focus trap pattern: on menu open, focus moves to first focusable menu item; Tab
and Shift+Tab cycle within the open menu; Escape closes.

### Sticky header accessibility

`#bismika-sticky-header` carries `aria-hidden="true" inert` in the static HTML.
On scroll past the main header height, JS removes both attributes. On scroll back,
both are restored. The `inert` attribute is required in addition to `aria-hidden`
because `aria-hidden` alone does not prevent keyboard focus.

---

## 7. Font system

### Self-hosted fonts

All fonts are self-hosted. No CDN, no Google Fonts, no external font APIs.

| File | Format | Family | Weight | Role |
|------|--------|--------|--------|------|
| `bell-mt.woff` | woff | Bell MT | 400 | Body headings |
| `bell-mt-grassetto.woff` | woff | Bell MT | 700 | Bold headings |
| `adobe-arabic-regular.woff` | woff | Adobe Arabic | 400 | General Arabic (legacy — see §8) |
| `montserrat-regular.woff2` | woff2 | Montserrat | 400 | UI / meta |
| `montserrat-semibold.woff2` | woff2 | Montserrat | 600 | UI semibold |
| `montserrat-bold.woff2` | woff2 | Montserrat | 700 | UI bold |
| `kfgqpc-hafs-uthmanic-script-regular.woff2` | woff2 | BismikaQuran / BismikaAyahMarker | 400 | Quranic text + ayah marker |
| `noto-naskh-arabic-regular.woff2` | woff2 | BismikaHadith | 400 | Hadith / citations |
| `noto-naskh-arabic-medium.woff2` | woff2 | BismikaHadith | 500 | Hadith medium |
| `noto-naskh-arabic-semibold.woff2` | woff2 | BismikaHadith | 600 | Hadith semibold |
| `noto-naskh-arabic-bold.woff2` | woff2 | BismikaHadith | 700 | Hadith bold |

### Preload policy

| Font | Preloaded | Reason |
|------|-----------|--------|
| `bell-mt.woff` | Yes | LCP font — appears in header on every page |
| `bell-mt-grassetto.woff` | Yes | LCP font — appears in header on every page |
| `montserrat-regular.woff2` | Yes | UI font — appears above fold |
| `montserrat-bold.woff2` | Yes | UI font — appears above fold |
| `montserrat-semibold.woff2` | No | Secondary use only |
| `adobe-arabic-regular.woff` | No | unicode-range restricts download to Arabic pages only — preloading would defeat this |
| `kfgqpc-hafs-uthmanic-script-regular.woff2` | No | unicode-range restricts download — preloading defeats it |
| `noto-naskh-arabic-*.woff2` | No | unicode-range restricts download |

**Rule:** Never preload a font that has a `unicode-range` in its `@font-face`.
Preloading forces the download regardless of page content, defeating the purpose
of the unicode-range.

### Bell MT and Adobe Arabic

These are the only remaining `.woff` (not `.woff2`) files. Converting them requires
`fonttools` with Brotli support on a server with network access — not possible in
the offline development environment. Conversion is a Phase 8 (post-deployment) task.
Estimated savings: ~40% per file.

---

## 8. Arabic content system

Implemented in `inc/arabic-fonts.php`. Three roles, three font families:

### BismikaQuran — Quranic text

**Font:** KFGQPC Hafs Uthmanic Script (King Fahd Qur'an Printing Complex)  
**File:** `kfgqpc-hafs-uthmanic-script-regular.woff2` (104 KB)  
**Glyphs:** 1,572 — full Uthmanic calligraphic coverage, tajweed marks, all Quranic diacritics  
**unicode-range:** U+0600–06FF, U+0750–077F, U+08A0–08FF, U+FB50–FDFF, U+FE70–FEFF  
**CSS class:** `.bismika-quran` / `.bismika-quran-verse__text`  
**Shortcode:** `[quran ref="..."]…[/quran]`  
**Block:** `bismika/quran-verse`  
**Sizing:** 1.8em, line-height 2.4 (generous for tajweed marks above/below baseline)

### BismikaAyahMarker — end-of-ayah marker

**Character:** U+06DD ۝ ARABIC END OF AYAH  
**Arabic term:** فاصلة (*fāṣila*) — the verse-boundary marker  
**Font:** Same KFGQPC woff2 file, declared as a separate `@font-face` scoped to `unicode-range: U+06DD` only  
**Applied at:** `body` level, so ۝ always renders in the Uthmanic calligraphic style regardless of surrounding font context  
**Rationale:** The Othmany fonts provided use pre-Unicode legacy PUA encoding and cannot be web-embedded. KFGQPC's U+06DD glyph is the Unicode-standard Uthmanic marker.

### BismikaHadith — hadith and Arabic citations

**Font:** Noto Naskh Arabic (Google Fonts / OFL)  
**Files:** regular (69 KB), medium (73 KB), semibold (73 KB), bold (69 KB) — all woff2  
**Glyphs:** 1,712 — full Unicode Arabic + 772 Presentation Forms  
**unicode-range:** U+0600–06FF, U+0750–077F, U+08A0–08FF, U+FB50–FDFF, U+FE70–FEFF, U+200C–200F, U+25CC  
**CSS class:** `.bismika-hadith` / `.bismika-citation`  
**Shortcode:** `[hadith source="..."]…[/hadith]` or `[citation source="..."]…[/citation]`  
**Block:** `bismika/hadith-text`  
**Sizing:** 1.3em, line-height 2.0

### On the Othmany fonts

The Othmany font package (HQPB1–7, MSHQ, PageQ1–3, PageD1–2) uses a pre-Unicode
legacy encoding: codepoints at PUA 0xF020+ accessed by typing Latin keyboard
characters through a remapping system. None of the 16 files contain any Unicode
Arabic codepoints (U+0600+). They cannot be used as web fonts in any
standards-compliant way. They are pre-2003 artifacts designed for Arabic desktop
publishing software. Do not add them to the theme.

---

## 9. Theme Options

**Storage:** Single serialized array in `wp_options` under the key `bismika_theme_options`.  
**Access:** Always via `bismika_opt( $key, $default )` — never read the raw option directly.  
**Admin page:** Appearance → Theme Options. Six tabs.

| Tab | Option keys (partial) |
|-----|-----------------------|
| Footer | `bismika_footer_description`, `bismika_copyright`, `bismika_copyright_legal` |
| Social Media | `bismika_social_youtube`, `bismika_social_facebook`, `bismika_social_twitter`, `bismika_social_telegram`, `bismika_social_whatsapp`, `bismika_social_linkedin`, `bismika_social_reddit`, `bismika_social_pinterest`, `bismika_social_threads`, `bismika_social_mastodon`, `bismika_social_truth` |
| Header | `bismika_support_url`, `bismika_seasonal_icon` |
| Homepage | `bismika_cat_opinions`, `bismika_cat_polemics`, `bismika_cat_latest`, `bismika_cat_topics`, `bismika_posts_per_section`, `bismika_count_polemics`, `bismika_show_topics` |
| Single Posts | `bismika_related_articles`, `bismika_related_count`, `bismika_post_nav` |
| Advanced | `bismika_infinite_scroll`, `bismika_mywot`, `bismika_analytics_id`, `bismika_head_code`, `bismika_copy_protection` |

---

## 10. Customizer

**Intentionally minimal.** Restricted to two sections only. All other settings belong in Theme Options. The rule: Customizer is only appropriate for settings that benefit from live preview.

| Section | Controls | CSS custom property |
|---------|----------|---------------------|
| Brand Colors | Primary blue, dark navy, light bg, body text, border | `--bm-primary`, `--bm-dark`, `--bm-light`, `--bm-text`, `--bm-border` |
| Typography | Body font size (12–24px), single post font size (14–22px) | `font-size` on `body` / `.bismika-single-content` |

`assets/js/customizer-preview.js` handles live preview. It binds only to the above
controls. Any other controls added to the Customizer by plugins are not the theme's
responsibility.

**Removed options (do not re-add to Customizer):**
- `bismika_show_topbar` — removed in v2.6.1; topbar is unconditional
- `bismika_branding_bg_image` — removed in v2.6.1
- `bismika_footer_about` — removed in v2.6.1; belongs in Theme Options
- `bismika_copyright_text` — removed in v2.6.1; belongs in Theme Options

---

## 11. Navigation menus

Five locations. `footer_categories` was removed in v2.6.1 — do not re-add.

| Slug | Label | Used in |
|------|-------|---------|
| `primary` | Primary Navigation | `template-parts/primary-nav.php` |
| `topbar` | Top Bar | `header.php` topbar strip |
| `sticky` | Sticky Header Navigation | `header.php` sticky header |
| `footer_secondary` | Footer Pages Bar | `footer.php` copyright bar |
| `footer_pages` | Footer Pages Column | `template-parts/footer-widgets.php` col 3 |

---

## 12. Image sizes

| Slug | Width | Height | Crop | Primary usage |
|------|-------|--------|------|---------------|
| `bismika-featured-large` | 1920 | auto | No | Single post hero; featured editorial card |
| `bismika-card` | 600 | 400 | Yes | Grid post cards (3-column, 2-column) |
| `bismika-thumb` | 300 | 200 | Yes | Mini sidebar thumbnails |
| `bismika-square` | 200 | 200 | Yes | Reserved — square avatars / icons |

**`sizes` attribute corrections** (in `bismika_thumbnail_filter`):

| Size slug | `sizes` value |
|-----------|--------------|
| `bismika-card` | `(max-width: 479px) calc(100vw - 40px), (max-width: 767px) calc(50vw - 32px), 600px` |
| `bismika-thumb` | `(max-width: 767px) calc(100vw - 40px), 300px` |

---

## 13. Shortcodes

| Shortcode | Alias | Output | Font / module |
|-----------|-------|--------|----------------|
| `[quran ref="..."]` | — | `<blockquote class="bismika-quran-verse">` | BismikaQuran |
| `[hadith source="..."]` | `[citation source="..."]` | `<blockquote class="bismika-hadith-text">` | BismikaHadith |
| `[pullquote align="left\|right" cite="..."]` | — | `<figure class="bismika-pullquote">` | Bell MT |
| `[polemical cite="..." source="url"]` | `[blockquote-polemical]` | `<figure class="bismika-polemical">` | Monospace |
| `[fn]…[/fn]` | — | `<sup class="bismika-fn">[n]</sup>` | `inc/footnotes.php` (@since 2.14.0) |
| `[footnotes]` | — | `<aside class="bismika-footnotes" role="doc-endnotes">` | `inc/footnotes.php` (@since 2.14.0) |

**Output contracts:**
- All shortcode output is passed through `wp_kses_post()` for user content
- All attribute values are escaped with `esc_html()` / `esc_attr()` / `esc_url()`
- Arabic shortcodes always emit `dir="rtl" lang="ar"` on the wrapper element
- Footnote counter is per-post, reset by the `the_content` filter at priority 1
- `[footnotes]` is idempotent: emits the empty string when no `[fn]` was seen

---

## 14. Gutenberg blocks

All blocks are server-side rendered (`save: null`, PHP `render_callback`).
No build step. JS uses `window.wp.*` globals.

| Block | Category | Attributes | Render |
|-------|----------|-----------|--------|
| `bismika/quran-verse` | `bismika-arabic` | `arabicText`, `verseRef`, `fontSize` | server (`bismika_render_quran_verse_block()`) |
| `bismika/hadith-text` | `bismika-arabic` | `arabicText`, `sourceText`, `fontWeight` | server (`bismika_render_hadith_text_block()`) |
| `bismika/footnotes` | `text` | none | static — `save()` returns `[footnotes]` (@since 2.14.0) |

**Block category:** `bismika-arabic` ("Arabic Content") — inserted after the
standard "Text" category in the block inserter.

**Editor assets:**
- Script: `bismika-blocks-arabic` → `assets/js/blocks-arabic.js`
- Style: `bismika-blocks-arabic-editor` → `assets/css/blocks-arabic.css`
- Inline `@font-face` injected into editor iframe via `wp_add_inline_style`
  so live preview uses the actual Arabic fonts.
- Editorial integrations: `bismika-blocks-editorial` → `assets/js/blocks-editorial.js`
  (@since 2.14.0). Hosts the pullquote style variation, the footnote
  rich-text format, and the `bismika/footnotes` block.

### Block style variations

| Block | Style name | Defined in |
|-------|-----------|------------|
| `core/quote` | `polemical` | `assets/js/editor.js` |
| `core/pullquote` | `bismika` | `assets/js/blocks-editorial.js` (@since 2.14.0) |

### Rich-text formats

| Format | Defined in | Behaviour |
|--------|-----------|-----------|
| `bismika/footnote` | `assets/js/blocks-editorial.js` (@since 2.14.0) | Toolbar button. On click, wraps the current selection in `[fn]…[/fn]`. The format itself is never applied — the click handler inserts shortcode markers directly so the existing `inc/footnotes.php` rendering pipeline handles the rest. |

**Render-order contract for the footnotes block** — the `bismika/footnotes`
block's `save()` returns the literal string `[footnotes]`. This matters
because `do_blocks` runs at `the_content` priority 9 and `do_shortcode` at
priority 11. By the time `[footnotes]` is expanded, the per-post `[fn]`
storage has already been populated by earlier shortcode calls in the same
content. Do not change the priorities of either filter.

---

## 15. Schema and SEO

### JSON-LD output

| Page type | Schema type | Condition |
|-----------|-------------|-----------|
| All pages | `Organization`, `WebSite` with `SearchAction` | Always |
| Single posts | `ScholarlyArticle` | `is_singular( 'post' )` |
| Category / archive | `CollectionPage` | `is_archive()` |
| Author archive | `ProfilePage` | `is_author()` |
| Glossary CPT | `DefinedTermSet` | `is_singular( 'bismika_glossary' )` |
| Static pages | `WebPage` | `is_page()` |

**SEO plugin detection:** All canonical, Open Graph, and JSON-LD output is
suppressed when Yoast SEO, RankMath, or AIOSEO is active. Detection uses
`defined( 'WPSEO_VERSION' )`, `class_exists( 'RankMath' )`,
`class_exists( 'AIOSEO\Plugin\AIOSEO' )`.

### Open Graph

`og:image:width` and `og:image:height` are emitted alongside `og:image` using
`wp_get_attachment_image_src()` — the dimensions come from WordPress's stored
attachment metadata, not hardcoded values.

### Noindex on paged infinite scroll

When infinite scroll is active in Theme Options, pages with `?paged=N` where
`N > 1` on archives, home, and search emit `<meta name="robots" content="noindex, follow">`.
This prevents thin paginated pages from being indexed while keeping them crawlable.

---

## 16. Security

### Input sanitization rules

| Input source | Function |
|-------------|----------|
| Integer values | `absint()` |
| URLs | `esc_url_raw()` |
| Plain text | `sanitize_text_field()` |
| Textarea | `sanitize_textarea_field()` |
| HTML (controlled) | `wp_kses_post()` |
| Head code | `bismika_sanitize_head_code()` — `wp_kses()` + explicit `<script>`/`<style>` allowlist |

**Never use `isset()` on a function call.** This was the cause of fatal errors in
v2.4.3–v2.4.5. Always check `isset( $_GET['key'] )` first, then sanitize separately.

**Always use `wp_safe_redirect()`** — never bare `wp_redirect()`.

**Never echo unsanitized `get_the_title()`.** Always wrap in `esc_html()`.

### Nonces

All admin form submissions verified with `wp_verify_nonce()`. All admin-post
action handlers check `current_user_can( 'edit_theme_options' )`.

### Glossary modal

Fetched HTML inserted via `document.importNode( fragment, true )` — never via
raw `innerHTML` assignment.

### Mastodon share

Instance domain from `prompt()` input is stripped to `[a-zA-Z0-9.\-]+` before
being used in URL construction.

### Security header fallbacks (`inc/security-headers.php`, @since 2.14.0)

Emitted on `send_headers` for front-end requests only (skipped in admin and REST).
Each header is suppressed if a server, CDN, or security plugin has already set it.

| Header | Value |
|--------|-------|
| `X-Content-Type-Options` | `nosniff` |
| `Referrer-Policy` | `strict-origin-when-cross-origin` |
| `Permissions-Policy` | denies `camera`, `microphone`, `geolocation`, `payment`, `usb`, `magnetometer`, `gyroscope`, `accelerometer` |

Filterable via `bismika_security_headers`. CSP, HSTS, and `frame-ancestors`
are intentionally **not** emitted from a theme — too site-specific.

### Theme Options audit log (@since 2.14.0)

Saving the Theme Options form writes one line per save to the PHP error log
when at least one option changed. Format:

```
[Bismika Audit] Theme Options changed by <login> (id=<n>); keys=<csv>; sensitive=<csv>
```

Sensitive fields (`bismika_head_code`, `bismika_analytics_id`) are recorded by
key only — never by value.

### Malware suppression (`inc/security.php`)

Three independent layers, loaded before any plugin code runs:

| Layer | Hook | Action |
|-------|------|--------|
| 1 | `option_active_plugins` priority 0 | Slug/path blocklist — known dropper variants |
| 2 | `plugins_loaded` priority 0 | File content scan — XOR+atob+`new Function`+`wp_footer` signature |
| 3 | `wp_footer` ob_start buffer | Strips inline `<script>` containing known contract address |

Admin notice transient fires on any layer trigger. All events written to error log.

---

## 17. Performance contracts

### Core Web Vitals baseline (19 April 2026, v2.5.2 live)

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
| Speed Index | 2.4s | 7.2s |

Mobile TBT 920ms is driven by jQuery + GTM + the WordPress
`optimization-detective → web-vitals → image-prioritizer` plugin chain
(critical path 9,948ms). This is not caused by the theme.

### Theme performance rules

- `no_found_rows => true` on all homepage `WP_Query` calls
- Related posts cached in transients (12h TTL, invalidated on `save_post`)
- Lazy loading (`loading="lazy"`) on all images that are not the LCP element
- LCP image on single posts has `fetchpriority="high"` and no `loading="lazy"`
- Infinite scroll threshold: 600px on mobile (≤767px), 400px on desktop
- `prefers-reduced-motion` guards on all CSS animations — no exceptions
- Adobe Arabic and KFGQPC/NotoNaskh fonts use `unicode-range` — never preload them
- GTM/GA4 `<link rel="preconnect">` emitted only when an analytics ID is set

### Server-side recommendations (not in theme scope)

1. **Cache-Control headers** — all assets currently serve with no TTL (2,177 KiB
   uncached per visit). Configure `mod_expires` or Nginx `expires` directives.
2. **`Invasion.gif` → `<video>`** — 571 KB animated GIF on front page; conversion
   to MP4/WebM saves ~382 KB. Must be done in the media library.
3. **Bell MT + Adobe Arabic `.woff` → `.woff2`** — ~40% size reduction per file.
   Requires `fonttools` with Brotli. Do on server post-deployment.
4. **HSTS** — `Strict-Transport-Security` header absent. Server configuration.
5. **CSP** — No `Content-Security-Policy`. Requires careful policy design around
   GTM, inline styles, and the glossary Ajax fetch.

---

## 18. Accessibility standards

**Target:** WCAG 2.1 AA throughout.

### Contrast ratios

All text/background pairs must be ≥4.5:1 (normal text) or ≥3:1 (large text,
≥18px or ≥14px bold).

**Opacity rule:** Do not apply `opacity` to text colour. `opacity` composites
the declared colour against the background at render time — the resulting pixel
colour may fail contrast even if the declared colour passes. Use opaque equivalents.

Verified passing pairs (dark mode on `#121318`):
- Body text: 15.4:1
- Meta dates: 8.2:1
- TOC links: 11.5:1
- Author bio: 7.5:1
- Caption text: 4.6:1
- Comment labels: 11.0:1

### Touch targets

- Primary interactive elements: 44×44px minimum on mobile (≤767px)
- Secondary/decorative navigation (category chips): 24px minimum height
- Lighthouse Best Practices threshold: 24×24px

### ARIA

- `aria-hidden` on hidden interactive containers must be paired with `inert`
- `aria-expanded` must be kept in sync across all controls that affect the same
  region (burger menu has two buttons — both must reflect state)
- Focus must move to the first menu item when the burger menu opens
- Full Tab/Shift+Tab focus trap within an open modal or menu

### Heading hierarchy

No heading levels may be skipped. The front page section title is `h2`; cards
within that section use `h3` (standard cards) or `h2` (featured card, which is
a peer of the section title, not a child).

### RTL content

All Arabic shortcode and block output emits `dir="rtl" lang="ar"` on the wrapper.
Do not rely on the CSS `direction` property alone — the `dir` attribute affects
bidi algorithm in the browser's text rendering engine.

---

## 19. Decisions log

Architectural decisions that must not be revisited without updating this document.

| Decision | Made in | Rationale |
|----------|---------|-----------|
| Customizer limited to colours + typography only | v2.6.1 | All other settings require no live preview; Customizer clutter harms UX |
| `footer_categories` menu location removed | v2.6.1 | Unused; was confusing admins |
| `topbar` renders unconditionally | v2.6.1 | A hidden topbar creates empty space; use menu to control content |
| `main.css` kept monolithic | v2.2.x | Modular split left ordering bugs; split was never completed |
| No CDN for fonts | All versions | Zero external dependencies policy |
| Adobe Arabic not preloaded | v2.9.0 | Preloading defeats the `unicode-range` that prevents the 152KB download on non-Arabic pages |
| KFGQPC not preloaded | v2.12.0 | Same reason as Adobe Arabic |
| Othmany fonts not used | v2.12.0 | Pre-Unicode PUA encoding; cannot be web-embedded in any standards-compliant way |
| `inert` required alongside `aria-hidden` | v2.10.0 | `aria-hidden` alone does not prevent keyboard focus |
| `opacity` removed from `.bismika-post-meta` | v2.11.0 | Composited colour failed WCAG AA; base colour passes without opacity |
| All scripts use WP 6.3 `strategy:defer` | v2.10.0 | Cleaner than `script_loader_tag` filter; respects WP dependency resolution |
| Arabic blocks are server-side rendered | v2.12.0 | No build pipeline; `save: null` simplifies updates |
| `bismika_opt()` is the only Theme Options accessor | All versions | Centralises defaults, prevents scattered raw `get_option()` calls |
| Feed URLs suppressed via `Bismika_Feed_Redirector` | v2.13.0 | Feeds serve no purpose on an editorial apologetics site; redirect to canonical removes crawl waste and eliminates duplicate content signals |
| `wp_safe_redirect()` only | v2.6.1 | `wp_redirect()` allows open redirects |
| Reading time uses `preg_match_all('/\S+/u')` | v2.6.0 | `u` flag makes it Unicode-aware; correctly counts Arabic words |

---

## 20. Documentation map

| File | Purpose | Audience |
|------|---------|----------|
| `readme.txt` | WordPress.org / FTP installer readme | Site administrators installing the theme |
| `docs/readme.md` | Technical reference — architecture, file structure, features | Developers working on the theme |
| `docs/upgrading.md` | Step-by-step upgrade paths + Mobile-First roadmap | Developers upgrading the live site |
| `docs/changelog.md` | Full version history (75 entries, all versions from 1.0.0) | Anyone tracking changes |
| `docs/ssot.md` | **This file** — canonical reference for all decisions and systems | Primary working document for development sessions |

**Conflict resolution:** When documents disagree, `ssot.md` is authoritative.
Update `ssot.md` first, then propagate corrections to other docs.

---

## 21. Versioning and documentation policy

### Purpose

After any implemented security fix, version bump the theme and catalogue all
relevant changes in the project documentation files.

### Trigger conditions

**Version bump required when:**

- Any security vulnerability is fixed in code.
- Any behaviour changes due to stricter validation, escaping, permissions, uploads, redirects, REST access, AJAX access, or filesystem handling.
- Any dependency is updated for security reasons.
- Any server, deployment, or configuration requirement changes.
- Any backwards compatibility risk is introduced.

**Documentation update required when:**

- A user-facing behaviour changes.
- An admin-facing setting changes.
- An API, shortcode, REST route, hook, filter, template function, or configuration option changes.
- A migration step is required.
- A deprecated pattern is removed.
- A security risk is fixed or mitigated.
- A known limitation remains after the fix.

### Version bump policy

#### Semantic versioning

| Bump | Use when | Example |
|------|----------|---------|
| **Patch** | Security fix with no intended public API break. Escaping, sanitisation, nonce, capability, SQL preparation, upload validation, redirect validation, or header hardening fix. | `1.2.3` → `1.2.4` |
| **Minor** | Security fix introduces new settings, new compatibility layer, new migration routine, or changed defaults. New safer API replaces an older insecure API while maintaining compatibility. | `1.2.3` → `1.3.0` |
| **Major** | Security fix intentionally breaks old behaviour, removes unsafe features, changes public APIs, or requires manual migration. | `1.2.3` → `2.0.0` |

#### WordPress theme version fields

Check and update wherever present:

- `style.css` header: `Version`
- Theme constants (`BISMIKA_VERSION`)
- Asset version references
- `package.json` version
- `composer.json` version
- Build or release metadata

#### Asset versioning rules

- Use the bumped theme version for CSS and JS enqueue versions where suitable.
- Use `filemtime` only in development workflows where already established.
- Avoid stale asset versions after security-related JavaScript or CSS changes.

### Documentation files

#### `readme.txt`

Update when:

- WordPress.org-style plugin/theme documentation exists.
- Stable tag changes.
- Tested up to, Requires at least, Requires PHP, or compatibility details change.
- Security fix affects installation, configuration, usage, FAQ, or upgrade behaviour.

Required updates:

- Update `Stable tag` to match the release version.
- Add security fix summary to Changelog.
- Update Upgrade Notice if user action is required.
- Update FAQ if behaviour changed.
- Update installation or configuration notes where needed.

Changelog entry format:

- `Security: Fixed [brief issue category] in [component], affecting [role/scope].`
- `Changed: Hardened [feature] by adding [nonce/capability/sanitisation/escaping/validation].`
- `Fixed: Prevented [unsafe behaviour] in [endpoint/action/template].`

#### `readme.md`

Update when:

- Repository-level documentation exists.
- Setup, usage, developer API, security model, or configuration changes.

Required updates:

- Update version reference if present.
- Update usage examples affected by the fix.
- Update security notes.
- Update development or testing instructions.
- Add migration guidance or link to `upgrading.md` where needed.

#### `upgrading.md`

Update when:

- The fix requires admin action, developer action, database migration, settings review, cache clear, permission change, server rule, or manual verification.
- A function, hook, shortcode, template, option, endpoint, or behaviour changed.

Required updates:

- Add upgrade path from previous version to new version.
- List manual actions required after update.
- List backwards compatibility notes.
- List deprecated or removed behaviours.
- List rollback considerations if relevant.

Entry template:

```
Version: x.y.z
Date: YYYY-MM-DD
Security-related: true
Required actions:
  - Review affected settings.
  - Clear cache if frontend assets changed.
  - Retest affected forms, REST routes, AJAX actions, uploads, redirects, or admin screens.
Compatibility notes:
  - Describe changed behaviour.
Developer notes:
  - Describe affected hooks, filters, functions, templates, endpoints, or options.
```

#### `changelog.md`

Update for every release with implemented or proposed security fixes.

Required updates:

- Add new version heading.
- Add date.
- Group changes by type.
- Clearly mark security changes.
- Mention affected component without publishing exploit instructions.

Recommended sections: `Security`, `Fixed`, `Changed`, `Added`, `Deprecated`, `Removed`, `Compatibility`, `Developer notes`.

Entry template:

```
Version: x.y.z
Date: YYYY-MM-DD
Security:
  - Fixed missing nonce verification in [component].
  - Added capability checks to [admin action/AJAX action/REST route].
  - Escaped output in [template/admin page/shortcode].
  - Prepared SQL query in [function].
  - Restricted uploads in [handler].
Fixed:
  - Describe bug fixes related to the security patch.
Changed:
  - Describe behaviour changes caused by hardening.
Compatibility:
  - Describe any impact on existing installs.
```

#### `ssot.md` (this file)

Update when:

- Security posture changes.
- A decision is made about implementing, deferring, or proposing a fix.
- A vulnerability is confirmed, fixed, accepted as residual risk, or rejected as a false positive.
- A new version is prepared.

Required updates:

- Record current version.
- Record security audit date.
- Record scope reviewed.
- Record confirmed findings.
- Record implemented fixes.
- Record proposed fixes.
- Record false positives.
- Record residual risks.
- Record test status.
- Record release readiness.

Entry template:

```yaml
current-version: "x.y.z"
previous-version: "x.y.z"
audit-date: "YYYY-MM-DD"
release-type: "patch | minor | major"
security-summary:
  confirmed-findings: 0
  fixed-findings: 0
  proposed-fixes: 0
  false-positives: 0
  residual-risks: 0
changed-files:
  code:
    - "relative/path.php"
  documentation:
    - "readme.txt"
    - "readme.md"
    - "upgrading.md"
    - "changelog.md"
    - "ssot.md"
release-readiness:
  version-bumped: true
  changelog-updated: true
  upgrade-notes-updated: true
  readme-updated: true
  tests-run: true
  residual-risk-reviewed: true
```

### Change catalogue requirements

For each change, record:

| Field | Description |
|-------|-------------|
| Change ID | See format below |
| Affected vulnerability category | e.g., XSS, CSRF, SQLi, unauthorized access |
| Affected file | Relative path |
| Affected function, hook, REST route, AJAX action, shortcode, template, or setting | Specific target |
| Reason for change | Why the change was made |
| Security control added | e.g., nonce, capability check, `wp_kses_post()`, prepared statement |
| User-facing impact | Visible behaviour change, if any |
| Developer-facing impact | API or hook changes |
| Documentation files updated | List of docs modified |
| Test performed | What was tested |
| Result | Pass / fail / pending |

Change ID format:

| Type | Prefix | Example |
|------|--------|---------|
| Security fix | `SEC-YYYYMMDD-###` | `SEC-20260507-001` |
| Hardening | `HARDEN-YYYYMMDD-###` | `HARDEN-20260507-001` |
| Documentation | `DOC-YYYYMMDD-###` | `DOC-20260507-001` |
| Compatibility | `COMPAT-YYYYMMDD-###` | `COMPAT-20260507-001` |

### Release checklist

#### Before release

- [ ] Confirm version bump is applied consistently across theme headers, constants, package files, asset versions, and documentation.
- [ ] Confirm `readme.txt` Stable tag matches the intended release version.
- [ ] Confirm `changelog.md` contains the new version entry.
- [ ] Confirm `readme.md` reflects changed usage, configuration, or developer instructions.
- [ ] Confirm `upgrading.md` explains all required upgrade actions.
- [ ] Confirm `ssot.md` records the final audit and release state.
- [ ] Confirm no sensitive exploit details are published in public documentation.
- [ ] Confirm regression tests pass.
- [ ] Confirm the build package excludes backups, logs, `.env` files, local config files, test artifacts, and temporary files.
- [ ] Confirm release archive contains the corrected version.

#### After release

- [ ] Tag the release in version control.
- [ ] Attach changelog summary to release notes.
- [ ] Monitor error logs and security logs after deployment.
- [ ] Verify the fixed vulnerability remains blocked in staging or production.
- [ ] Record post-release observations in `ssot.md` where relevant.

### Public disclosure guidance

**Safe to include in public docs:**

- General vulnerability category.
- Affected component name.
- Fixed version.
- Upgrade recommendation.
- High-level impact.
- Credit if applicable and approved.

**Avoid in public docs:**

- Step-by-step exploit instructions.
- Payloads.
- Sensitive endpoint abuse details.
- Private file paths from production.
- Credentials, keys, tokens, salts, or customer data.
- Unpatched third-party details beyond responsible disclosure requirements.
