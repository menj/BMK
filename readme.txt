=== Bismika Allahuma ===
Contributors: bismikaallahuma
Tags: news, magazine, editorial, custom-colors, custom-menu, featured-images, rtl-language-support, dark-mode, islamic, apologetics, arabic, scholarly
Requires at least: 6.7
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 2.15.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A classical PHP child theme of Twenty Twenty-Five built for the Bismika Allahuma Islamic apologetics portal at bismikaallahuma.org.


== Description ==

Bismika Allahuma is a custom WordPress child theme for bismikaallahuma.org, a long-running scholarly site dedicated to Muslim responses to anti-Islam polemics.

The theme uses the standard WordPress template hierarchy, WP_Query, and standard template tags. It does not depend on page builders, block plugins, or external APIs or CDNs. All fonts are self-hosted.

The parent theme's block template system is suppressed on the front end so that classical PHP templates handle all page routing. The block editor is used for content authoring only.

Key capabilities:

* Portal-style homepage with configurable editorial sections (Opinions, Polemics, The Latest) and two rows of topic columns
* Arabic content system — dedicated Quranic (KFGQPC Hafs Uthmanic Script) and hadith (Noto Naskh Arabic) fonts with shortcodes and Gutenberg blocks
* End-of-ayah marker (U+06DD) rendered site-wide in Uthmanic calligraphic style via a scoped @font-face
* Comprehensive JSON-LD schema: ScholarlyArticle, Organization, WebSite, CollectionPage, ProfilePage, DefinedTermSet
* Dark mode with localStorage persistence and manual toggle
* Malware suppression — three-layer defence in inc/security.php loaded before any plugin code
* Three-column footer with SVG social icons (11 platforms), site description, and pages navigation
* Glossary custom post type with A-Z navigation and modal popup
* Social share bar with 10 platforms on single posts
* Reading progress bar and reading time estimate on single posts
* Related articles with transient caching on single posts
* Sticky header with mobile burger toggle (WCAG 2.1 focus trap and focus management)
* Full-screen search overlay
* Six-tab Theme Options admin page — no code editing required
* Intentionally minimal Customizer — brand colours and font sizes only


== Installation ==

1. Install the Twenty Twenty-Five parent theme (Appearance > Themes > Add New if not already present).
2. Download bismikaallahuma.zip.
3. Go to Appearance > Themes > Add New > Upload Theme.
4. Upload the zip and click Install Now, then Activate.
5. Navigation menus auto-assign on the first front-end page load. If they do not appear, go to Appearance > Menus and assign manually to the Primary, Topbar, Sticky, Footer Pages Nav, and Footer Pages locations.
6. Go to Appearance > Theme Options to configure all site settings.

Manual installation via FTP:
1. Extract bismikaallahuma.zip to obtain the bismikaallahuma/ folder.
2. Upload bismikaallahuma/ to /wp-content/themes/ via FTP.
3. Activate from Appearance > Themes.


== Configuration ==

Appearance > Theme Options covers:
- Footer: description, copyright text, legal notice
- Social Media: YouTube, Facebook, X, Telegram, WhatsApp, LinkedIn, Reddit, Pinterest, Threads, Mastodon, Truth Social
- Header: support button URL, seasonal icon (Ramadan, Eid al-Fitr, Islamic New Year)
- Homepage: category assignments for each section, post counts, title overrides
- Single Posts: related articles toggle and count, post navigation toggle
- Advanced: infinite scroll, MyWOT badge, Google Analytics/GTM ID, custom head code, copy protection

Appearance > Customize covers (intentionally limited):
- Brand Colors: primary blue, dark navy, light background, body text, borders
- Typography: body font size (12-24px), single post content font size (14-22px)

All other settings belong in Theme Options, not the Customizer.


== Arabic Content ==

Three shortcodes are available immediately for all editors:

  [quran ref="Al-Baqarah 2:255"]Arabic verse here[/quran]
  [hadith source="Sahih al-Bukhari 1"]Arabic hadith here[/hadith]
  [citation source="Ibn Kathir, Tafsir"]Arabic citation here[/citation]

Two Gutenberg blocks are available in the "Arabic Content" block inserter category:
- Quranic Verse (bismika/quran-verse) -- KFGQPC Hafs Uthmanic Script, with verse reference control
- Hadith / Arabic Citation (bismika/hadith-text) -- Noto Naskh Arabic, with source/isnad control

Both blocks output dir="rtl" lang="ar" automatically. CSS utility classes .bismika-quran,
.bismika-hadith, and .bismika-citation are also available for direct use in templates.

The end-of-ayah marker character (U+06DD) is rendered site-wide in the Uthmanic
calligraphic style from KFGQPC via a dedicated @font-face scoped to that single
codepoint. No special markup is needed -- any occurrence of this character in post
content will use the correct glyph automatically.


== Frequently Asked Questions ==

= Do I need the Newspaper (tagDiv) theme? =

No. This theme is a child of Twenty Twenty-Five only. The Newspaper theme is not
installed, used, or required in any way.

= My navigation menus are not showing after activation. =

Load any front-end page once. Menus auto-assign on first load via the
bismika_auto_assign_menus() function. If they still do not appear, go to
Appearance > Menus and assign manually to: Primary, Topbar, Sticky, Footer
Pages Nav, and Footer Pages.

= Some featured images are not displaying. =

This occurs with posts migrated from the previous Newspaper/tagDiv installation where
full-size originals are missing but cropped thumbnails survive in wp-content/uploads/.
The theme automatically detects this and serves the best available crop. If an image
still does not appear, check that at least one size exists for that post in the
uploads directory.

= How do I change which category feeds each homepage section? =

Go to Appearance > Theme Options > Homepage. Each editorial section and topic column
has a category selector dropdown. "The Latest" section pulls from all categories and
cannot be reassigned.

= How do I activate the seasonal header icon? =

Go to Appearance > Theme Options > Header > Seasonal Icon. Options: Ramadan Lantern,
Eid Ketupat, Hijri New Year, None.

= Why is the Customizer so limited? =

By design. Appearance > Customize is restricted to brand colours and font sizes --
the only settings that benefit from live preview. All content and layout configuration
belongs in Appearance > Theme Options.

= The fonts look wrong or are not loading. =

All fonts are self-hosted in assets/fonts/. Ensure your server serves .woff and
.woff2 files with the correct MIME types (font/woff and font/woff2). Most current
web servers handle this automatically. The Arabic fonts (KFGQPC and Noto Naskh)
only download on pages that contain Arabic-script characters -- this is intentional.

= Is there an active security threat I should know about? =

Inc/security.php provides three-layer suppression of the wp-perf-analytics malware
dropper and its rename variants. If this dropper is present on the server, remove it
from disk immediately. The theme suppresses it from loading but physical removal from
the filesystem is required for full remediation.


== Upgrade Notice ==

= 2.15.0 =
Twenty Twenty-Five integration. Fixes the "bismika-blocks-arabic-editor ... dependencies that are not registered" notice (WordPress 6.9.1+) and the "wp-editor" notice on the Widgets screen. Customizer Additional CSS and block-editor colours/font sizes now reach the front end. Appearance → Editor becomes Appearance → Patterns. No database migration required; clear any page cache after updating.

= 2.14.0 =
Hardening + editorial extensions. Adds conservative security headers (skipped if your server already sets them), [fn]/[footnotes] shortcodes, opt-in glossary auto-linker, MyWOT Subresource Integrity filter, Theme Options audit log, SECURITY.md, and a phpcs ruleset. No database migration or cache clear required.

= 2.13.1 =
Security maintenance release. Preserves core post sitemaps, hardens feed canonical redirects, and fixes multisite-safe malicious plugin suppression. No database migration required.

= 2.13.0 =
Feed Redirector. All WordPress feed URLs now 301-redirect to their canonical page equivalents. Feed autodiscovery links removed from <head>. Disallow rules added to robots.txt. No database migration or browser cache clear required.

= 2.12.0 =
Arabic font system. Six new woff2 font files added. Three new shortcodes: [quran],
[hadith], [citation]. Two new Gutenberg blocks in the Arabic Content inserter category.
No database migration required.

= 2.11.0 =
Accessibility follow-up. Clear browser cache after upgrading. Removes opacity from
post meta and date colour rules (composited values failed WCAG AA at 3.81:1 and
3.75:1). Raises category chip touch targets to 24px minimum height.

= 2.10.0 =
Lighthouse audit fixes. Clear browser cache after upgrading. Fixes sticky header ARIA
violation, footer copyright contrast failures, heading hierarchy skip, non-descriptive
READ MORE links, footer logo missing width attribute. Migrates script defer to native
WP 6.3 strategy API. Adds dismissible admin performance notice.

= 2.9.0 =
Mobile-First Phases 4 and 7. Clear browser cache. Adobe Arabic now loads via
unicode-range only, saving 152KB on non-Arabic pages. Dark mode contrast fixes.
Final touch targets completed (read-more, branding link, footer logo).

= 2.8.0 =
Mobile-First Phases 3, 5, and 6. Clear browser cache. Sticky header now has a mobile
burger toggle. Card image sizes attribute corrected. Infinite scroll threshold is
viewport-aware. Reading progress bar raised to 4px.

= 2.7.0 =
Mobile-First Phase 2. Clear browser cache -- mobile-fixes.css has been substantially
extended. Fixes iOS input auto-zoom, share bar overflow, touch targets, burger menu
focus trap and focus placement, TOC collapsed on mobile, reduced-motion guards.

= 2.6.2 =
Security release. Three-layer malware suppression added in inc/security.php. If
wp-perf-analytics or any rename variant is present on the server, remove it from disk
immediately after upgrading.

= 2.6.1 =
Customizer rollback. Header and Footer sections removed from the Customizer --
these settings belong exclusively in Appearance > Theme Options. No migration needed.

= 2.4.6 =
Critical fix. Versions 2.4.3 through 2.4.5 had a fatal isset() error preventing all
pages from loading on PHP 8. Upgrade immediately if running those versions.


== Changelog ==

See docs/changelog.md for the full version history.

= 2.15.0 =
* Fixed: "bismika-blocks-arabic-editor was enqueued with dependencies that are not registered: bismika-main" notice; the Arabic block styles now actually load in the editor.
* Fixed: "wp-editor script should not be enqueued together with the new widgets editor" notice.
* Fixed: Customizer Additional CSS and block-editor presets (palette colours, font sizes, Buttons/Columns layout) were dropped on the front end.
* Changed: parent theme integration via theme.json and WordPress's own hooks instead of dequeuing global styles, override CSS and a forced template router.
* Changed: block CSS is output in <head> (WordPress 6.9+), editor styles load inside the editor canvas, custom blocks use block API v3.
* Changed: Appearance → Editor now opens Patterns (filter bismika_limit_site_editor to restore).

= 2.14.0 =
* Added: inc/security-headers.php -- conservative security header fallbacks (X-Content-Type-Options, Referrer-Policy, Permissions-Policy). Skipped if upstream already sets the header.
* Added: inc/footnotes.php -- [fn]...[/fn] inline footnote shortcode and [footnotes] list shortcode with back-references.
* Added: inc/blocks-editorial.php and assets/js/blocks-editorial.js -- Gutenberg block-editor integrations: bismika/footnotes block, bismika/footnote rich-text format, and core/pullquote "Bismika" style variation.
* Added: inc/glossary-linker.php -- opt-in auto-linking of glossary terms in post content. Per-post opt-out in the editor sidebar.
* Added: bismika_mywot_integrity filter so the MyWOT badge can be pinned with Subresource Integrity.
* Added: audit log line in the PHP error log when Theme Options are saved (records user and changed keys).
* Added: SECURITY.md disclosure policy and runbook for security.php alerts.
* Added: phpcs.xml.dist for WordPress coding-standards linting.

= 2.13.1 =
* Security: Fixed feed redirect canonicalization so non-feed query variables are preserved during RSS/Atom feed redirects.
* Security: Fixed multisite network-active plugin filtering so the sitewide active plugins option keeps its associative structure.
* Fixed: Stopped removing the WordPress core posts sitemap provider when no SEO plugin is active.

= 2.13.0 =
* Added: inc/feed-redirector.php -- Bismika_Feed_Redirector singleton class
* Added: 301 redirect all feed URLs to canonical page equivalents
* Added: X-Robots-Tag: noindex, nofollow on any feed response
* Added: Disallow: /feed/ rules appended to dynamic robots.txt
* Added: feed autodiscovery links removed from <head>
* Added: feed link and robots.txt suppression while preserving WordPress core post sitemaps
* Changed: wp_redirect() corrected to wp_safe_redirect() per theme security conventions

= 2.12.0 =
* Added: KFGQPC Hafs Uthmanic Script woff2 font for Quranic text
* Added: Noto Naskh Arabic woff2 font (Regular/Medium/SemiBold/Bold) for hadith and citations
* Added: BismikaAyahMarker @font-face scoped to U+06DD, applied at body level site-wide
* Added: inc/arabic-fonts.php -- @font-face declarations, CSS classes, shortcodes, Gutenberg blocks
* Added: [quran ref=""], [hadith source=""], [citation source=""] shortcodes
* Added: bismika/quran-verse and bismika/hadith-text Gutenberg blocks (server-side rendered)
* Added: "Arabic Content" block category in the Gutenberg block inserter
* Added: assets/js/blocks-arabic.js and assets/css/blocks-arabic.css

= 2.11.0 =
* Fixed: opacity:0.85 on .bismika-post-meta composited to 3.81:1 contrast (WCAG AA fail)
* Fixed: opacity:0.9 on .bismika-date composited to 3.75:1 contrast (WCAG AA fail)
* Fixed: .bismika-cat-label a rendered at ~13px; raised to min-height:24px

= 2.10.0 =
* Fixed: sticky header aria-hidden with focusable descendants -- inert attribute added
* Fixed: footer copyright rgba(.35) at 3.16:1 and rgba(.45) at 4.33:1 on dark bg
* Fixed: front-page mini-card h4 under h2 section title -- corrected to h3
* Fixed: READ MORE links had no descriptive text -- aria-label="Read more: [title]" added
* Fixed: footer logo img missing width="64" attribute
* Changed: script defer migrated from script_loader_tag filter to WP 6.3 strategy API
* Added: dismissible admin notice for server-level performance actions


== Licence ==

Bismika Allahuma is licensed under the GNU General Public Licence v2 or later.

Bundled resources:

KFGQPC Hafs Uthmanic Script
  Licence:   SIL Open Font Licence 1.1 (per KFGQPC distribution terms)
  Source:    King Fahd Qur'an Printing Complex, Madinah
  Usage:     Quranic verse text; end-of-ayah marker (U+06DD)

Noto Naskh Arabic
  Licence:   SIL Open Font Licence 1.1
  Source:    https://fonts.google.com/noto/specimen/Noto+Naskh+Arabic
  Copyright: Copyright 2022 The Noto Project Authors
  Usage:     Hadith and Arabic citation text

Montserrat
  Licence:   SIL Open Font Licence 1.1
  Source:    https://fonts.google.com/specimen/Montserrat
  Copyright: Copyright 2011 The Montserrat Project Authors
  Usage:     UI and meta text (Latin subset, self-hosted, woff2)

imagesLoaded v5.0.0
  Licence:   MIT
  Source:    https://imagesloaded.desandro.com

Infinite Scroll v5.0.0
  Licence:   GPL-3.0
  Source:    https://infinite-scroll.com
