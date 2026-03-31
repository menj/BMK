# Bismika Allahuma — Theme Technical Reference

**Version:** 2.0.3
**Type:** Classical PHP child theme
**Parent:** `twentytwentyfive`
**Text domain:** `bismika`
**Requires WordPress:** 6.7+
**Tested up to:** 6.9
**PHP:** 7.4+
**License:** GPLv2 or later

---

## Overview

A classical PHP child theme of Twenty Twenty-Five, reconstructed from a Newspaper/tagDiv v12.7.1 installation via direct database analysis. All tagDiv runtime dependencies have been eliminated. The theme uses WordPress core template hierarchy, `WP_Query`, and standard template tags exclusively.

The parent theme's block template system is suppressed on the front-end via three layers: `block_template_hierarchy` returns `[]`, `template_include` forces PHP files at priority 99, and a `wp_head` nuclear CSS rule hides any leaked TT25 block output.

### Key Features (v2.0.2)
- **Print optimized** — Articles formatted beautifully when printed with source attribution
- **Discover More footer section** — Interactive grid with Random Article, Most Discussed, Popular Topics, and Glossary
- **Glossary system** — Custom Post Type for scholarly terms with A-Z navigation and modal popup
- **Comprehensive Schema.org markup** — ScholarlyArticle, Organization, Breadcrumb, DefinedTermSet, Speakable
- **SEO enhancements** — Full structured data coverage across all page types
- **Dark mode support** — Complete CSS coverage for all components

---

## Architecture

### File Structure

```
bismikaallahuma/
├── assets/
│   ├── css/
│   │   ├── main.css            # All front-end styles + dark mode
│   │   └── admin-options.css   # Theme Options admin page styles
│   ├── fonts/
│   │   ├── bell-mt.woff
│   │   ├── bell-mt-grassetto.woff
│   │   └── adobe-arabic-regular.woff
│   ├── images/
│   │   ├── bg-site.avif
│   │   ├── logo-header.avif
│   │   ├── logo-footer.avif
│   │   └── seasonal/
│   │       ├── eid-ketupat.png
│   │       └── ramadan-lantern.png
│   └── js/
│       ├── theme.js            # Sticky header, mobile nav, progress bar, back-to-top, share copy
│       ├── admin-options.js    # Theme Options tab switching
│       ├── bismika-scroll.js   # Infinite scroll handler
│       ├── imagesloaded.min.js
│       ├── infinite-scroll.min.js
│       └── customizer-preview.js
├── docs/
│   ├── readme.md               # This file
│   └── upgrading.md            # Upgrade path documentation
├── inc/
│   ├── theme-options.php       # Admin page + bismika_opt() + defaults
│   ├── setup.php               # Theme supports, menus, image sizes, widgets
│   ├── assets.php              # Enqueue styles/scripts, font preloading, @font-face
│   ├── template-tags.php       # Post cards, thumbnails, meta, reading time
│   ├── queries.php             # WP_Query helpers for homepage sections
│   ├── helpers.php             # Pagination, archive layout, section labels
│   └── customizer.php          # Theme Customizer (legacy)
├── template-parts/
│   ├── footer-widgets.php      # 3-column footer grid
│   ├── post-card.php           # Standard post card
│   ├── post-card-featured.php  # Large featured post card
│   ├── post-meta.php           # Inline meta line
│   ├── primary-nav.php         # Main navigation bar
│   ├── section-header.php      # Section title with underline
│   └── site-branding.php       # Logo + site name + seasonal icon
├── languages/                  # Reserved for .pot file
├── functions.php               # Bootstrap: constants, module loading, hooks, JSON-LD, OG meta
├── style.css                   # Theme metadata header
├── front-page.php              # Portal homepage
├── single.php                  # Single post (share bar, progress bar, fetchpriority)
├── header.php                  # Site header (topbar, branding, nav)
├── footer.php                  # Site footer (3-col, pages nav, copyright)
└── [archive|category|tag|author|date|search|page|home|404|index|sidebar|comments|searchform].php
```

### Key Design Decisions

1. **No block templates** — `remove_theme_support('block-templates')` in `setup.php` forces WP to use classical PHP templates
2. **Three-layer TT25 suppression** — `block_template_hierarchy`, `pre_render_block`/`render_block`, and nuclear CSS
3. **Self-hosted fonts** — Bell MT, Adobe Arabic Regular bundled as .woff with preload hints
4. **All config via `theme_mod`** — portable with theme export; no custom DB tables
5. **Image fallback system** — `bismika_image_fallback()` recovers missing originals from available crops

### Theme Options (6 tabs)

| Tab | Settings |
|-----|----------|
| Footer | Description, copyright, legal notice |
| Social Media | YouTube, Facebook, X, Telegram, WhatsApp, LinkedIn, Reddit URLs |
| Header | Support button URL, seasonal icon selector |
| Homepage | Section visibility, category assignments, post counts, title overrides, excerpt length, topic row count |
| Single Posts | Related articles toggle/count, post navigation toggle |
| Advanced | Infinite scroll, MyWOT badge, Analytics/GTM ID, custom head code, copy protection |

### SEO Features

- **JSON-LD** — `NewsArticle` schema on single posts (headline, dates, author, publisher, image, word count)
- **Open Graph** — `og:type`, `og:title`, `og:description`, `og:url`, `og:image`, `og:site_name`
- **Twitter Cards** — `summary_large_image` with title, description, image
- **Semantic HTML** — `<time datetime>` tags, `<article>`, `<nav>`, `<main>`, ARIA labels
- **SEO plugin aware** — OG/Twitter meta auto-disabled when Yoast, RankMath, or AIOSEO detected

### Performance Features

- Font preloading (`<link rel="preload">`)
- Hero image `fetchpriority="high"` on single posts
- `no_found_rows => true` on all homepage queries
- Lazy loading on all non-LCP images
- No external font CDN dependencies

### UX Features

- Dark mode (OS `prefers-color-scheme` aware)
- Reading progress bar on single posts
- Reading time indicator (200 WPM)
- Social share buttons (X, Facebook, WhatsApp, Telegram, Copy link)
- Back-to-top floating button
- Seasonal header icons (Ramadan/Eid)
- Sticky header on scroll
- Mobile-responsive hamburger menu with Escape key support

---

## Development

### Requirements
- WordPress 6.4+
- PHP 8.0+
- Twenty Twenty-Five parent theme installed

### WPCS Compliance
- All `$_POST`/`$_GET` data unslashed with `wp_unslash()` before sanitization
- `gmdate()` used instead of `date()`
- Proper escaping: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`
- Nonces verified with `wp_verify_nonce()` on all form submissions
- Capability checks with `current_user_can( 'edit_theme_options' )`
