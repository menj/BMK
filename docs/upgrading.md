# Bismika Allahuma — Upgrade Guide

---

## General procedure

1. Back up `wp-content/themes/bismikaallahuma/` before any upgrade
2. Note any direct edits to PHP template files — they will be overwritten
3. Custom CSS via Appearance → Customize → Additional CSS is stored in the DB and survives upgrades
4. Theme Options settings are stored as `theme_mods` in the DB — they survive upgrades
5. The `bismika_menus_assigned` and `bismika_logo_cleaned` options in `wp_options` reset automatically on theme switch

---

## From 2.0.2 → 2.0.3

1. Follow the general procedure above
2. Clear browser cache after upgrade to ensure fresh CSS/JS assets
3. No database migration required

**What changed:**
- **Branded placeholder** — New fallback image with site branding, blue primary with gold accents.
- **RankMath compatibility** — Theme yields to RankMath for SEO features when active.
- **All category labels** — Multi-category posts now display all category labels.
- **Button hover fix** — Read more buttons now correct hover state (blue → outline).
- **Topic alignment fix** — Featured topic items align properly with consistent heights.

---

## From 2.0.1 → 2.0.2

1. Follow the general procedure above
2. If using custom page templates (Glossary, Popular Topics), verify they load correctly
3. Clear browser cache after upgrade to ensure fresh CSS/JS assets

**What changed:**
- **Version sync fix** — `BISMIKA_VERSION` and Stable Tag now match style.css. Prevents stale cache issues.
- **Page template loading fix** — Custom templates with Template Name headers (page-glossary.php, page-popular-topics.php) now load correctly.
- **Duplicate print CSS removed** — 49-line @media print block removed from main.css (print.css already handles this).
- **Op-Ed section layout** — 3-column grid below hero reverted to simple list without card borders.
- **THE LATEST section** — Card styling removed, now uses clean list layout.
- **Topic columns** — Only the last post in each column shows a thumbnail (4:3 aspect ratio). Preceding posts are text-only.
- **Print source metadata** — Added screen CSS styling (gray background, gold left border).

**No database migration required.**

---

## From 2.0.0 → 2.0.1

1. Follow the general procedure above
2. No manual steps required — print optimization loads automatically

**What changed:**
- **Print optimization** — Articles now print beautifully with dedicated print.css stylesheet. Source attribution, clean typography, and page break controls included.
- **Article icon in metabar** — Visual document icon added to single post metadata.

**No database migration required.**

---

## From 1.9.9 → 2.0.0

1. Follow the general procedure above
2. Create WordPress pages for "Popular Topics" and "Glossary" (assign respective templates)
3. Add glossary terms via WP Admin → Glossary Terms

**What changed:**
- **Discover More footer section** — Replaced Contact with 4-item interactive grid: Random Article, Most Discussed, Popular Topics, Glossary
- **Glossary system** — Custom Post Type for scholarly terms with A-Z navigation and modal popup
- **Popular Topics template** — Shows categories sorted by post count
- **Comprehensive Schema.org markup** — ScholarlyArticle, Organization, Breadcrumb, DefinedTermSet, Speakable
- **Random Article feature** — `?random=1` redirects to random post
- **Most Discussed sorting** — `?sort=most-commented` sorts by comment count
- **Post schema type** — Changed from Article to ScholarlyArticle

**No database migration required.**

---

## From 1.9.2 → 1.9.9

1. Follow the general procedure above
2. Upload and activate. No manual steps required — a one-time migration automatically corrects the Polemics category assignment.

**What changed (1.9.3–1.9.9):**
- **Dark mode fully implemented** — 82 CSS rules added. The toggle button and JS existed since v1.8.0 but the CSS had zero dark mode rules. Now covers all page elements via CSS variable overrides and targeted selectors.
- **Opinions section** — restored featured side-by-side layout (was plain 4-col grid).
- **Polemics section** — restored split featured+sidebar layout; corrected category default from 12 to 25; one-time migration fixes the stored database value automatically.
- **The Latest section** — fixed from non-existent `.bismika-grid--4col` to working `.bismika-grid--3col`.
- **Header title font** — Bell MT bold (`bell-mt-grassetto.woff`) now correctly registered under `"Bell MT"` at `font-weight: 700`. Font declarations hardened with `!important` to prevent TT25 override.
- **Footer branding** — site name uses Bell MT bold, tagline normal weight, both non-italic with `!important`.
- **Footer column alignment** — Contact and Quick Links titles now aligned with About title (social icons moved below links grid).
- **Tagline styling** — no longer italic; moved closer to site title.
- **Version requirements** — WordPress 6.7+, PHP 7.4+, tested up to WP 6.9.

**No manual database migration required.** The `bismika_migrated_193` flag auto-corrects the Polemics category on first admin page load.

---

## From 1.9.1 → 1.9.2

1. Follow the general procedure above
2. After uploading, go to **Appearance → Theme Options → Homepage** and verify your post counts and category assignments are correct — previous values for section counts and title overrides may not have been saved due to the bug in 1.9.1.

**What changed:**
- **CRITICAL: Theme Options fields now save correctly** — 12+ fields had broken `name` attributes (`bismika_options[key]` instead of flat `key`). Affected: permanent section post counts, category section counts, title overrides, and seasonal icon.
- **CRITICAL: Homepage layout restored** — missing `<main>` and `<div class="bismika-container">` opening tags caused all homepage content to render outside the layout container.
- **Topic rows now render posts** — `bismika_opt()` now supports an optional second fallback argument. Missing count defaults for category sections (Islam, Christianity, etc.) added with default of 5.
- **Opinions and Polemics category dropdowns** — now visible in Theme Options → Homepage → Category assignments.
- **Polemics title override** — now editable in the title overrides section.
- **Duplicate fields removed** — Support URL and Seasonal Icon no longer appear in both Header and Advanced tabs.

**No database migration required.** Existing `theme_mod` values are preserved.

---

## From 1.9.0 → 1.9.1

1. Follow the general procedure above
2. No settings changes required

**What changed:**
- **PHP syntax error fixed** — footer description apostrophes escaped properly
- **Section categories reorganized** — removed Polemics from row sections, added Allah (God) and Hadith
- **Bible moved** — now in Row 1 next to History
- **Rich text editors** — footer description, copyright, and legal notice now use TinyMCE
- **Theme Options** — sections now organized by row position (Row 1/Row 2)

**No database migration required.**

---

## From 1.8.7 → 1.8.8

1. Follow the general procedure above
2. No settings changes required — documentation-only update

**What changed:**
- **Stable Tag fixed** — was `1.8.4`, now `1.8.8` to match the actual theme version.
- **Complete changelog restored** — versions 1.5.1, 1.5.2, 1.5.3, 1.5.4, 1.5.5, 1.5.6, 1.4.0–1.4.2, and 1.2.0–1.2.4 were missing from `docs/changelog.md`. All entries restored with full descriptions.
- **Upgrade paths added** — `upgrading.md` now covers every version jump from 1.4.x through 1.8.8.
- **readme.txt rewritten** — complete feature list, FAQ, and upgrade notices for all versions.

**No database migration required.**

---

## From 1.8.0–1.8.6 → 1.8.7

1. Follow the general procedure above
2. No settings changes required

**What changed:**
- Newspaper-style featured post layout on category archive pages.
- Full-screen search overlay with keyboard shortcut and backdrop blur (1.8.5).
- Schema.org breadcrumbs on all templates (1.8.4).
- Dark mode fixes (1.8.1, 1.8.2, 1.8.6).
- Print style scoping fixes (1.8.2).
- UTF-8 corruption fixes (1.8.4).

**No database migration required.**

---

## From 1.5.6 → 1.8.0

This is the largest upgrade jump. v1.8.0 is a merge release combining v1.5.7 features with v1.7.0 structural changes.

1. Follow the general procedure above
2. After activation, go to **Appearance → Theme Options**:
   - A new **Header** tab exists — the Support Button URL has moved here from Advanced
   - A new **Seasonal Icon** selector is available (Ramadan Lantern, Eid Ketupat, or None)
3. Go to **Appearance → Menus** and verify your footer menu assignment — the footer is now 3-column
4. Review the single post template — it now includes reading time, progress bar, social share buttons, and back-to-top

**What changed:**
- **Dark mode** — toggle-based with localStorage persistence. Covers all template elements.
- **JSON-LD structured data** — `NewsArticle` schema on single posts.
- **Open Graph & Twitter Card meta** — auto-skipped when SEO plugins active.
- **Reading time indicator** — 200 WPM calculation shown in post meta.
- **Reading progress bar** — gradient bar fills on scroll.
- **Social share buttons** — X, Facebook, WhatsApp, Telegram, Copy link.
- **Back-to-top button** — floating circle in bottom-right.
- **Seasonal header icons** — Ramadan Lantern and Eid Ketupat images.
- **Font preloading** — `<link rel="preload">` for bundled fonts.
- **Hero image fetchpriority** — `fetchpriority="high"` on single post images.
- **Footer redesigned** from 2-column to 3-column grid (Branding | About | Connect).
- **Theme Options** — new Header tab; 6 tabs total (was 5).

**No database migration required.** Existing theme_mods continue to work. New options use defaults until changed.

---

## From 1.5.5 → 1.5.6

1. Follow the general procedure above
2. No settings changes required — CSS-only update

**What changed:**
- **Islamic gold accent colour** (`--bm-gold: #c09a3e`) for decorative accents: section bars, borders, dividers, accent bars, blockquote borders. Blue retained for interactive elements.
- **Header tagline resized** — `clamp(0.9rem, 1.6vw, 1.35rem)` with `2.5px` letter-spacing and italic Bell MT.
- **Footer tagline resized** — `11px` italic Bell MT with matching letter-spacing.

**No database migration required.**

---

## From 1.5.4 → 1.5.5

1. Follow the general procedure above
2. No settings changes required — CSS-only update

**What changed:**
- **Dropdown sub-menus fixed** — the CSS hover trigger was completely missing. All first-level dropdowns now work.
- **Nav hover colours improved** — white text on solid blue background on hover.
- **Sub-menu hover** — left accent bar on hover.

**No database migration required.**

---

## From 1.5.3 → 1.5.4

1. Follow the general procedure above
2. After activation, go to **Appearance → Theme Options → Homepage**:
   - New **"Opinions | Editorial category"** dropdown — controls which category the Opinions section pulls from (default: ID 23).
   - New **"Posts per topic column (2–10)"** field — controls category column post counts (default: 5).
   - **"Excerpt length"** now actually works (was saved but ignored in prior versions).
3. If you had a menu assigned to **"Footer Navigation (category links)"**, that location has been removed.

**What changed:**
- **Featured image fallback** — `bismika_image_fallback()` serves best available crop when originals are missing.
- **CSS `content: ;` fix** — branding row gradient overlay now renders.
- **Orphaned `footer_primary` removed** from menu registration.
- **Excerpt length wired up** — reads from Theme Options instead of hardcoded 30.
- **Topic row count configurable** — new `bismika_topic_row_count` option.
- **Opinions category assignment** — new `bismika_cat_opinions` option.
- **Hint text corrections** across Theme Options.

**No database migration required.**

---

## From 1.5.2 → 1.5.3

1. Follow the general procedure above
2. After activation, go to **Appearance → Menus**:
   - The **"Footer Pages Nav"** location now renders as a horizontal bar above the copyright
3. Review the footer — layout changed from 4 columns to 2 columns

**What changed:**
- **Montserrat font** — imported via Google Fonts for UI elements.
- **Branding row gradient overlay** — `::before` pseudo-element.
- **Single post title** — fluid `clamp()` sizing.
- **Footer redesigned** to 2-column grid with pages nav bar.
- **Copyright bar** — split left/right layout.

**No database migration required.**

---

## From 1.5.0/1.5.1 → 1.5.2

1. Follow the general procedure above
2. No settings changes required — CSS and PHP template corrections

**What changed:**
- **`display:flex` added** to `.bismika-featured-editorial`.
- **Card image `aspect-ratio: 16/10`** for uniform height.
- **"The Latest"** now shows excerpts.
- **Polemics sidebar** shows author + date + category.
- **Topic columns** increased to 5 posts with author/category/thumbnail.
- **Mobile padding** fix for featured editorial.

**No database migration required.**

---

## From 1.4.x → 1.5.0

1. Follow the general procedure above
2. After activation, go to **Appearance → Theme Options → Homepage**:
   - Verify **"Category assignments"** — each section maps to the correct category
   - Defaults match original IDs (Polemics=25, Islam=15, Christianity=9, etc.)
3. Verify **Social Media** tab — LinkedIn and Reddit URLs now visible
4. Verify **Advanced** tab — Support Button URL now visible

**What changed:**
- Category IDs no longer hardcoded — all read from Theme Options.
- LinkedIn, Reddit, Support URL fields now rendered in admin.
- Nonce sanitization improved.

**No database migration required.**

---

## From 1.3.x → 1.4.0

1. Follow the general procedure above
2. Go to **Appearance → Menus** and assign footer menus
3. Configure Social Media and Support URL in Theme Options

**What changed:** 4-column footer with SVG social icons. Support button. Search in nav bar. Side-by-side Opinions layout. Nine WPCS fixes.

---

## Rollback procedure

1. Via FTP rename `/wp-content/themes/bismikaallahuma/` to `/bismikaallahuma-broken/`
2. Upload the previous version zip and extract as `/wp-content/themes/bismikaallahuma/`
3. WordPress continues using the active theme — no reactivation needed
4. If menus disappear: `DELETE FROM wp_options WHERE option_name = 'bismika_menus_assigned';`

---

## Planned Future Enhancements

### v2.1.0 — Content Features
- [ ] Table of contents for long articles
- [ ] Footnotes/endnotes support
- [ ] Citation formatter (Chicago/Turabian style)
- [ ] Print stylesheet optimization

### v2.2.0 — Community & Engagement
- [ ] Newsletter signup widget
- [ ] Related articles by tag intersection
- [ ] Popular posts widget (view-count based)
