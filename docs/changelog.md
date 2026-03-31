# Changelog

All notable changes to the Bismika Allahuma theme are documented here.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).
Versioning follows [Semantic Versioning](https://semver.org/).

---

## [2.0.3] — 2026-04-01

### Added
- **Branded placeholder.svg** — New fallback image featuring site title "Bismika Allahuma" and tagline "Muslim Responses to Anti-Islam Polemics" with Bell MT font. Blue primary colors with gold decorative accents.
- **RankMath SEO plugin compatibility** — Theme now detects RankMath and gracefully disables conflicting features (JSON-LD schema, Open Graph) when RankMath has schema for a post.
- **All category labels display** — Posts with multiple categories now show all category labels as separate pills instead of just the first one.

### Fixed
- **Read more button hover states** — Now blue filled by default, outline style on hover (was reversed).
- **Featured topic item alignment** — Fixed placeholder and image sizing in topic grid columns for consistent 340px height.
- **Removed template_specs.md references** — Cleaned up non-existent file references from template docblocks.

### Changed
- **Code evaluation complete** — Full theme audit performed, no critical issues found.

---

## [2.0.2] — 2026-03-31

### Fixed
- **Version mismatch across theme files** — `BISMIKA_VERSION` in `functions.php` and Stable Tag in `readme.txt` were out of sync with `style.css`. Cache-busted asset URLs use the functions.php version, so browsers may have served stale CSS/JS.
- **Duplicate print stylesheet** — Removed 49-line `@media print` block from `main.css` (comprehensive `print.css` already enqueued with `media="print"`).
- **Page templates overridden** — `template_include` filter at priority 99 forced `page.php` for every `is_page()` condition. Now checks for custom page templates first (`get_page_template_slug()`), then `page-{slug}.php` convention, before falling back to `page.php`. Fixes `page-glossary.php` and `page-popular-topics.php` loading.

### Changed
- **Op-Ed section layout** — Removed card borders from 3-column grid below hero featured post, reverted to simple list layout with thumbnails.
- **THE LATEST section layout** — Removed card styling, now uses clean list layout matching original design.
- **Topic column thumbnails** — Now only the last post in each category column displays a thumbnail (4:3 aspect ratio). Preceding posts are text-only for better visual hierarchy.
- **Print source metadata styling** — Added screen CSS for the citation block (light gray background, gold left border).

---

## [2.0.1] — 2026-03-31

### Added
- **Print optimization** — Comprehensive print.css stylesheet for scholarly article printing. Hides UI elements, shows URLs after links, optimized typography, page break controls, print source footer with article metadata.
- **Article icon in metabar** — Document icon added to single post metadata row for visual distinction.

---

## [2.0.0] — 2026-03-31

### Added
- **Discover More footer section** — Replaced Contact section with 4-item interactive grid: Random Article (redirects to random post), Most Discussed (sorts by comment count), Popular Topics (categories by post count), Glossary (modal popup with scholarly terms).
- **Glossary system** — Custom Post Type for glossary terms with A-Z alphabetical navigation, hybrid modal/page approach, SEO-friendly URLs (`/glossary/term-name/`), Schema.org DefinedTerm markup.
- **Popular Topics page template** — Displays categories sorted by post count with card layout.
- **Comprehensive Schema.org markup** — Organization (site-wide), ScholarlyArticle + Breadcrumb + Speakable (single posts), WebPage + Breadcrumb (pages), CollectionPage + Breadcrumb (archives/categories), DefinedTermSet + Breadcrumb (glossary).
- **Random Article feature** — URL parameter `?random=1` redirects to random published post.
- **Most Discussed sorting** — URL parameter `?sort=most-commented` sorts posts by comment count.
- **Modal glossary popup** — JavaScript-powered modal matching search overlay design, AJAX content loading.

### Changed
- **Post schema type** — Changed from generic Article to ScholarlyArticle for better academic content signaling.
- **Footer layout** — Removed Contact section, reorganized into Discover More grid + Quick Links menu.
- **Version bumped** to 2.0.0.

---

## [1.9.9] — 2026-03-31

### Added
- **Complete dark mode CSS** (82 rules) — the toggle button and JS existed but the CSS had zero dark mode rules for page content. Added comprehensive `html[data-theme="dark"]` overrides covering: CSS variable redefinitions (`--bm-*`), page background, nav row and links, sub-menus, sticky header, section titles, cards and grids, featured editorial layout, Polemics split layout, topic columns, single post content (headings, blockquotes, code blocks, tables, links), related posts, post navigation, comments and comment forms, search overlay, share bar, reading progress bar, pagination, archive pages, category label pills, widgets, and section dividers.

### Changed
- **Version bumped** to 1.9.9.

---

## [1.9.8] — 2026-03-31

### Fixed
- **Footer column alignment** — "Contact" and "Quick Links" titles were misaligned with "About Bismika Allahuma" because social icons sat above them in Column 3. Moved social icons below the links grid and removed `margin-top: 20px` from `.bismika-footer-links-grid` so all three column titles start at the same vertical position.

### Changed
- **Version bumped** to 1.9.8.

---

## [1.9.7] — 2026-03-31

### Changed
- **Footer site name** — now uses Bell MT bold (`font-weight: 700`) with `!important`, matching header branding.
- **Footer site tagline** — now uses Bell MT regular, `font-style: normal` with `!important`, matching header tagline.
- **Footer branding gap** — reduced margin-bottom from `4px` to `2px` between site name and tagline.

---

## [1.9.6] — 2026-03-31

### Changed
- **Tagline no longer italic** — `font-style` changed from `italic` to `normal` on `.bismika-site-tagline`.
- **Tagline closer to site title** — branding text gap reduced from `6px` to `0`, tagline given `margin-top: -4px` for tighter visual pairing.
- **Version bumped** to 1.9.6.

---

## [1.9.5] — 2026-03-31

### Changed
- **Tagline not italic** — initial pass, `font-style: normal`.
- **Branding gap reduced** — from `6px` to `2px`.
- **Version bumped** to 1.9.5.

---

## [1.9.4] — 2026-03-31

### Fixed
- **Header title font not rendering Bell MT bold** (CRITICAL) — `bell-mt-grassetto.woff` was registered under a separate family name `"Bell MT Grassetto"`. When CSS requested `font-family: "Bell MT"; font-weight: 700`, the browser could not match it and used faux-bold or Georgia fallback. Now both weights registered under `"Bell MT"` — regular at 400, grassetto at 700.
- **Font preload missing bold weight** — added `bell-mt-grassetto.woff` to `<link rel="preload">` hints for faster first paint.
- **TT25 overriding heading fonts** — `.bismika-site-name` and `.bismika-site-tagline` now use direct `"Bell MT", Georgia, serif !important` instead of CSS variable references that TT25 global styles could override.
- **`--bismika-font-bold` CSS variable** — updated from `"Bell MT Grassetto", "Bell MT", Georgia, serif` to `"Bell MT", Georgia, serif` to match the consolidated `@font-face` registration.

### Changed
- **Version bumped** to 1.9.4.

---

## [1.9.3] — 2026-03-31

### Fixed
- **Opinions section layout** — restored the original featured side-by-side layout (large image left + title/excerpt/meta right) followed by a 3-col grid of remaining posts. Was incorrectly replaced with a plain 4-col grid in v1.9.1.
- **Polemics section layout** — restored the base split layout (featured post left + mini-card sidebar right). Removed unstyled `<div class="bismika-section-polemics">` wrapper. Section title moved outside the split container to match original.
- **The Latest section grid** — changed from `.bismika-grid--4col` (no CSS rule existed) to `.bismika-grid--3col`, fixing posts stacking vertically instead of in a grid.
- **Polemics category default** — corrected from `12` to `25` (the actual "Polemical Rebuttals" category ID on the live site). Was changed incorrectly in v1.9.1.
- **One-time migration** — added `bismika_migrated_193` auto-migration in `functions.php` that corrects the stored `bismika_cat_polemics` value from `12` to `25` on first admin load, since the broken v1.9.1 save handler wrote the wrong value to the database.

### Changed
- **Version bumped** to 1.9.3.

---

## [1.9.2] — 2026-03-31

### Fixed
- **Broken HTML structure in `front-page.php`** (CRITICAL) — `<main>` and `<div class="bismika-container">` opening tags were removed in v1.9.1 while their closing tags remained. Homepage content rendered outside the layout container, breaking all spacing, max-width, and section styling.
- **Theme Options fields not saving** (CRITICAL) — 12+ fields (permanent section post counts, category section counts, title overrides, seasonal icon) used `name="bismika_options[key]"` nested format but the save handler reads flat `$_POST['key']`. All affected fields silently reverted to defaults on every save.
- **Topic rows rendering zero posts** — `bismika_opt()` only accepted one argument but `front-page.php` called it with a second fallback (e.g. `bismika_opt('key', 5)`). The fallback was silently ignored. Combined with missing defaults for category section counts (`bismika_count_islam`, etc.), these sections defaulted to empty string → `(int) 0` → no posts queried.
- **Missing category section count defaults** — added `bismika_count_islam`, `bismika_count_christianity`, `bismika_count_history`, `bismika_count_bible`, `bismika_count_allah`, `bismika_count_muhammad`, `bismika_count_jesus`, `bismika_count_quran`, `bismika_count_hadith` (default: 5 each) to `bismika_option_defaults()`.
- **Opinions and Polemics category dropdowns missing from admin** — `$category_sections` array excluded both, making it impossible to reassign their WordPress categories via Theme Options.
- **Polemics title not overridable** — missing from `$section_defaults` array.
- **Duplicate sanitizer entries** — `bismika_count_opinions`, `bismika_count_polemics`, `bismika_count_latest` registered twice.
- **Duplicate fields in Advanced tab** — Support URL and Seasonal Icon appeared in both the Header tab and the Advanced tab; removed from Advanced.
- **Stale docblocks** — updated `front-page.php` and `theme-options.php` header comments to match actual section structure and tab layout.

### Changed
- **`bismika_opt()` signature** — now accepts optional second fallback argument: `bismika_opt( $key, $fallback = null )`.
- **Version bumped** to 1.9.2.

---

## [1.9.1] — 2026-03-31

### Fixed
- **PHP syntax error** — escaped apostrophes in footer description causing parse error
- **Theme Options organization** — reorganized sections by row position (Row 1/Row 2)

### Changed
- **Section categories** — removed Polemics from row sections (now top featured only)
- **New sections** — added Allah (God) and Hadith to row sections
- **Bible position** — moved Bible to Row 1 next to History
- **Rich text editors** — added TinyMCE for footer description, copyright, legal notice
- **Footer defaults** — replaced long description with placeholder text
- **Version bumped** to 1.9.1 across all files

---

## [1.9.0] — 2026-03-31

### Fixed
- **Footer nav list styling** — added missing `.bismika-footer-nav-list` CSS, bullet points now properly hidden
- **Footer 3-column grid** — added missing `.bismika-footer-grid--3col` CSS
- **Breadcrumbs styling** — added complete breadcrumbs CSS with dark mode support
- **Dark mode default** — single posts now correctly default to light mode
- **Duplicate author names** — fixed guest author + WordPress author showing twice
- **Search dropdown** — removed CSS forcing it to show automatically

### Changed
- **Version bumped** to 1.9.0 across all files (style.css, functions.php, readme.txt)

---

## [1.8.9] — 2026-03-31

### Fixed
- **Footer 3-column grid** — added missing `.bismika-footer-grid--3col` CSS
- **Breadcrumbs styling** — added complete breadcrumbs CSS with dark mode support
- **Dark mode default** — single posts now correctly default to light mode
- **Duplicate author names** — fixed guest author + WordPress author showing twice
- **Search dropdown** — removed CSS forcing it to show automatically

### Changed
- **Version bumped** to 1.8.9 across all files (style.css, functions.php, readme.txt)

---

## [1.8.8] — 2026-03-30

### Fixed
- **`readme.txt` Stable Tag mismatch** — was `1.8.4` while theme version was `1.8.7`. Updated to `1.8.8`.
- **Changelog stripped of v1.5.1–1.5.6 history** — detailed entries for 6 versions (covering 20+ fixes and features) were replaced with abbreviated stubs. Full history restored.
- **`upgrading.md` missing upgrade paths** — only documented 1.5.x→1.8.0. Added complete paths for 1.5.0→1.5.6 and 1.5.6→1.8.x.

### Changed
- **Version bumped** to 1.8.8 in `style.css`, `functions.php`, `readme.txt`.

---

## [1.8.7] — 2026-03-30

### Added
- **Newspaper-Style Category Layout** — archive templates lead with a large "Featured Post" on the first page, followed by a 2-column grid.
- **Background Scroll Locking** — search overlay prevents main page scrolling while active.

### Fixed
- **Navigation Response (Single Posts)** — resolved dark mode and search toggles failing in sticky header due to duplicate DOM elements.
- **Meta Legibility** — increased author and date font size on single articles.

---

## [1.8.6] — 2026-03-30

### Fixed
- **Invisible comments in dark mode** — added proper text color overrides.
- **Comments hidden by print style leakage** — scoped print styles correctly.
- **Consolidated redundant dark mode CSS blocks** for maintainability.

---

## [1.8.5] — 2026-03-30

### Added
- **Full-screen search overlay** — replaced legacy dropdown with glassmorphism (backdrop blur) and smooth animations.
- **Keyboard shortcut** — press `/` to trigger search globally.

### Fixed
- **Broken navigation dropdowns on mobile** — added touch-tap support for tablets.
- **z-index and overflow clipping** for sub-menus.

---

## [1.8.4] — 2026-03-30

### Added
- **Schema.org compliant breadcrumbs** for all post and archive templates.
- Explicit breadcrumb styling for both light and dark modes.

### Fixed
- Stray closing brace in `main.css` causing lint errors.
- Corrupted UTF-8 special characters (dashes/accents) in `main.css`.
- Missing background color for cards in dark mode grid.

---

## [1.8.3] — 2026-03-30

### Changed
- **Theme branding** — removed Newspaper theme references to establish original identity.
- **Documentation terminology** — simplified "classical PHP" to "child theme".
- **File organization** — moved `changelog.md` from root to `docs/` folder.

---

## [1.8.2] — 2026-03-30

### Fixed
- **Search and dark mode toggle visibility** on single pages — resolved CSS print media query conflict.
- **Print styles separation** — added screen-only CSS.

### Changed
- **Color hierarchy refinement** — enhanced blue-primary/gold-tertiary system.
- **Meta separators and chevrons** — updated to use gold accent color.

---

## [1.8.1] — 2026-03-30

### Fixed
- **Dark mode persistence** — resolved localStorage saving and theme state management.
- **JavaScript event handling** — enhanced mobile menu toggle and search dropdown.
- **Accessibility** — better focus management and keyboard navigation.

---

## [1.8.0] — 2026-03-30

### Merged
This release merges v1.5.7 features with v1.7.0 structural improvements into a single unified codebase.

### From v1.5.7 (restored)
- **Dark mode** — toggle-based with localStorage persistence, covering header, nav, cards, footer, inputs, comments, share bar, and back-to-top.
- **JSON-LD structured data** — `NewsArticle` Schema.org markup on single posts (headline, dates, author, publisher, image, word count).
- **Open Graph & Twitter Card meta** — `og:title`, `og:description`, `og:image`, `og:url`, `og:type`, `og:site_name`, `twitter:card/title/description/image`; auto-skipped when Yoast, RankMath, or AIOSEO is active.
- **Reading time indicator** — `bismika_reading_time()` helper (200 WPM), shown in single post meta.
- **Reading progress bar** — thin gradient bar (blue→gold) fills proportionally on scroll.
- **Social share buttons** — X, Facebook, WhatsApp, Telegram + "Copy link" with clipboard API.
- **Back-to-top button** — floating circle, fades in after one viewport height.
- **Seasonal header icons** — Ramadan Lantern and Eid Ketupat (configurable via Theme Options).
- **Font preloading** — `<link rel="preload">` for bundled fonts.
- **Hero image fetch priority** — `fetchpriority="high"` and `loading="eager"` on single post featured images.

### From v1.7.0 (preserved)
- **Three-column footer** — grid layout: Branding | About | Connect (social + nav).
- **Header tab in Theme Options** — dedicated tab for Support Button URL and Seasonal Icon settings.
- **SVG social icons in footer** — full inline SVGs for all 7 social platforms.

### Changed
- Footer redesigned from 2-column (v1.5.x) to 3-column grid.
- Support URL and Seasonal Icon moved from Advanced tab to new Header tab.

---

## [1.7.0] — 2026-03-30

### Added
- **Theme Options → Header tab** with Support Button URL field.
- **LinkedIn URL** and **Reddit URL** fields in Social Media tab.
- Three-column footer grid layout (Branding | About | Connect).

---

## [1.6.0] — 2026-03-29

### Changed
- "The Latest" section passes `show_excerpt => true`.
- Topic row meta includes author name alongside date.

---

## [1.5.7] — 2026-03-27

### Performance
- Local font preloading via `<link rel="preload">`.
- Hero image `fetchpriority="high"` on single posts.
- Removed dead Google Fonts preconnect.

### SEO
- JSON-LD `NewsArticle` structured data on single posts.
- Open Graph & Twitter Card meta tags.

### Added
- Reading time indicator.
- Reading progress bar.
- Social share buttons (X, Facebook, WhatsApp, Telegram, Copy link).
- Back-to-top button.
- Dark mode (toggle + localStorage).
- Seasonal header icons (Ramadan Lantern, Eid Ketupat).

---

## [1.5.6] — 2026-03-30

### Design — Islamic gold accent colour + tagline resize
- **Gold accent colour (`--bm-gold: #c09a3e`)** — warm Islamic gold for decorative accents: section title bars, branding/nav row borders, sub-menu top border, section dividers, topic column dividers, archive title underline, single post accent bar, content dividers, blockquote left border, related posts border. Blue (`#4267b2`) retained for interactive elements.
- **`--bm-gold-light: #e8d5a8`** — lighter gold for subtle separator lines.
- **Header tagline resized** — from `1.05rem` to `clamp(0.9rem, 1.6vw, 1.35rem)` with `2.5px` letter-spacing and italic Bell MT.
- **Footer tagline resized** — from `9px` Montserrat to `11px` italic Bell MT with `1.5px` letter-spacing.

---

## [1.5.5] — 2026-03-30

### Fixed
- **Dropdown sub-menus never appeared** (`main.css`, CRITICAL) — the rule `.bismika-menu > li:hover > .sub-menu { display: block; }` was completely missing. Added.
- **Nav hover colours barely visible** — replaced text-only colour change with white text on solid blue background fill.
- **Op-Ed nav item hover** — white text on red background.
- **Sub-menu item hover** — added 3px left accent bar.
- **Sticky nav hover invisible** — added translucent white background highlight.

---

## [1.5.4] — 2026-03-29

### Fixed
- **Featured images 404ing on migrated posts** (`inc/template-tags.php`, CRITICAL) — added `bismika_image_fallback()` filter with two strategies: (1) scan attachment metadata for largest existing crop; (2) filesystem `glob()` fallback when metadata is empty/corrupt.
- **CSS `content: ;` syntax error** (`main.css`, CRITICAL) — `.bismika-branding-row::before` had invalid `content: ;` instead of `content: "";`. Gradient overlay never rendered.
- **Orphaned `footer_primary` menu location** (`inc/setup.php`) — removed registration and auto-assign entry.
- **`bismika_excerpt_length` never consumed** (`inc/setup.php`) — `excerpt_length` filter was hardcoded to `fn() => 30`. Now reads from Theme Options.
- **"Posts per section" hint misleading** — updated to specify Opinions and The Latest only.
- **Legal notice hint misleading** — updated to reflect "Independent & Non-Sponsored" default.
- **Footer description hint stale** — "About Us column" → "About Bismika Allahuma column".
- **`readme.txt` Stable Tag mismatch** — synced.
- **`main.css.bak` shipped in distribution** — removed.

### Added
- **`bismika_cat_opinions` Theme Option** — Opinions | Editorial category dropdown (default: ID 23). Previously pulled from all categories.
- **`bismika_topic_row_count` Theme Option** — posts per topic column (2–10, default 5). Previously hardcoded.

### Changed
- **`footer_secondary` menu label** — renamed to "Footer Pages Nav".

---

## [1.5.3] — 2026-03-28

### Design alignment — BMK_2025.ai
- **Branding row gradient overlay** — `::before` pseudo-element (`rgba(66,103,178,0.18)` → `rgba(21,39,76,0.22)`).
- **Typography — Montserrat font** — imported via Google Fonts for nav, labels, meta, buttons, footer.
- **Single post title** — `clamp(30px, 4.2vw, 58px)` (was fixed `38px`).
- **Section title accent bar** narrowed, underline colour updated.
- **Nav row shadow** — subtle `box-shadow`.
- **Card hover states** — colour transitions to `--bm-primary`.
- **Archive title** — uppercase + 4px primary underline.
- **Google Fonts preconnect** hints added.

### Footer redesign
- **2-column layout** — logo + site identity + social icons | about text.
- **Footer pages nav bar** — horizontal `footer_secondary` menu strip above copyright.
- **Copyright bar** — split layout (copyright left, legal notice right).

---

## [1.5.2] — 2026-03-29

### Fixed
- **`display:flex` missing on `.bismika-featured-editorial`** (CSS, CRITICAL) — side-by-side layout never worked. Added `display: flex` + background + overflow.
- **Grid card images inconsistent heights** — added `aspect-ratio: 16/10`.
- **"The Latest" section missing excerpts** — replaced `get_template_part()` with `bismika_post_card(null, ['show_excerpt' => true])`.
- **Polemics sidebar hiding author and category** — changed to default `bismika_post_meta()`.
- **Topic columns showing only date** — added `the_author()` + category link + thumbnail every 3rd item.
- **Topic columns only 3 posts deep** — increased to 5.
- **Featured body padding missing on mobile** — added `padding: 16px`.

### Added
- Topic item author meta styling (CSS).
- Topic item thumbnail support (CSS + PHP).

---

## [1.5.1] — 2026-03-28

### Added
- **Comprehensive code annotations** — file-level docblocks, section headers, inline comments throughout all PHP, JS, and CSS.
- **Mobile full-width search bar** — visible when burger menu is open.
- **Outside-click handler** for desktop nav search dropdown.
- **`wp_dequeue_style` for TT25 global styles**.

### Fixed
- **v1.4.1 and v1.4.2 fixes were documented but never applied** — now properly implemented.
- **Inline `onclick` in `primary-nav.php`** — moved to `theme.js`.
- **Sticky header nav visible on mobile** — hidden at ≤767px.
- **Nav search dropdown overflow on mobile** — hidden in favour of mobile search bar.
- **`category.php` XSS risk** — `category_description()` now wrapped in `wp_kses_post()`.

---

## [1.5.0] — 2026-03-24

### Added
- **Category assignment dropdowns** in Theme Options → Homepage for all 8 category-based sections.
- **`bismika_category_dropdown()` helper** for `<select>` dropdowns.
- **LinkedIn, Reddit, Support URL fields** visible in admin (existed since 1.4.0 but had no UI).
- **Reset instructions** in Advanced tab.

### Changed
- All hardcoded category IDs in `front-page.php` replaced with `bismika_opt()` calls.
- Nonce sanitization improved per WPCS.
- Tab switching moved from inline `onclick` to `admin-options.js`.

### Fixed
- Missing Social Media fields (LinkedIn, Reddit).
- Missing Support URL field.
- `$_GET['tab']` and `$_GET['updated']` PHPCS compliance.

---

## [1.4.2] — 2026-03-28

### Added
- Mobile full-width search bar in `primary-nav.php`.
- Outside-click handler for desktop nav search dropdown.

### Fixed
- Nav search dropdown overflow on mobile.
- Sticky nav visible on mobile.

---

## [1.4.1] — 2026-03-27

### Fixed
- TT25 style suppression restored (`wp_dequeue_style`).
- Nuclear CSS hide for `.wp-block-group`.
- Duplicate `position: relative` declarations removed.

---

## [1.4.0] — 2026-03-21

### Added
- **Footer 4-column grid** matching AI design — logo + social / about / categories / pages.
- **SVG social media icons** — YouTube, Telegram, WhatsApp, Reddit, LinkedIn, Facebook, X.
- **Red "Support" button** in header topbar.
- **Search icon** in navigation bar with dropdown field.
- **Category pill overlay** on single post featured images.
- **"Last Updated" date** on single posts.

### Changed
- Opinions section uses side-by-side featured layout.
- "Latest Updates" renamed to "The Latest".
- Topic rows increased from 2 to 3 per column.
- Footer copyright bar centred.

### Fixed
- CSS syntax error — missing `.sub-menu a` selector.
- `date('Y')` → `gmdate('Y')` per WPCS.
- XSS in `searchform.php` — added `esc_attr()`.
- `readme.txt` Stable Tag mismatch.
- Missing `wp_unslash()` on `$_POST`.
- Copyright textarea XSS.
- `bismika_comment_callback()` redeclaration fatal.

---

## [1.3.0] — 2026-03-20

### Added
- **Theme Options admin page** — tabbed interface (Footer, Social Media, Homepage, Single Posts, Advanced).
- All homepage sections configurable via Theme Options.
- `bismika_opt()` helper, `bismika_section_label()`, `bismika_sanitize_head_code()`.
- Analytics/GTM injection, copy protection, custom head code.

---

## [1.2.4] — 2026-03-15

### Changed
- Footer nav strip uses `footer_secondary` menu only.

---

## [1.2.3] — 2026-03-15

### Changed
- Footer redesigned — Hybrid 1 "Masthead" layout.

### Fixed
- TT25 block footer injecting below PHP footer.

---

## [1.2.2] — 2026-03-15

### Fixed
- TT25 block footer rendering below PHP footer.

---

## [1.2.1] — 2026-03-15

### Added
- Nav dropdown chevron indicators.

### Changed
- Nav hover colour: dark navy → primary blue.

---

## [1.2.0] — 2026-03-15

### Fixed
- Homepage disappeared — `template_include` priority fix.

---

## [1.1.9] — 2026-03-15

### Fixed
- Eight PHP/template bugs.

---

## [1.1.0] — 2026-03-15

### Added
- Theme Options admin page — initial implementation.

---

## [1.0.1] — 2026-03-15

### Added
- Bundled all fonts, logos, background images.
- Infinite scroll on archive pages.
- READ MORE pill button on featured posts.

---

## [1.0.0] — 2026-03-14

### Added
- Initial release — child theme for Twenty Twenty-Five.
- Reconstructed from Newspaper/tagDiv v12.7.1 database export.
- Portal-style homepage with 10 editorial sections.
- Custom fonts: Bell MT, Adobe Arabic Regular (self-hosted).
- Responsive layout with sticky header and mobile nav.
