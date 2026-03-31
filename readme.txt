=== Bismika Allahuma ===
Contributors: bismikaallahuma
Tags: news, magazine, editorial, custom-colors, custom-menu, featured-images, Islamic, apologetics
Requires at least: 6.7
Tested up to: 6.9
Requires PHP: 7.4
Stable Tag: 2.0.3
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A sophisticated editorial child theme of Twenty Twenty-Five, built for the Bismika Allahuma Islamic apologetics portal.

== Description ==

Bismika Allahuma is a custom WordPress child theme designed for bismikaallahuma.org — a long-running Muslim apologetics website dedicated to scholarly responses to anti-Islam polemics.

The theme provides a professional editorial platform with a classic news-magazine layout. Built as a high-performance child theme of Twenty Twenty-Five, it uses a block suppression strategy to replace block templates with responsive, custom-coded PHP components while maintaining parent theme stability.

All fonts, logos, and background images are bundled inside the theme — the site works out of the box without external dependencies.

Key features:

* Print optimized articles — Beautiful printing with source attribution and clean typography
* Discover More footer section with Random Article, Most Discussed, Popular Topics, and Glossary
* Glossary system with Custom Post Type and modal popup
* Popular Topics page template
* Comprehensive Schema.org markup (ScholarlyArticle, Organization, Breadcrumb, DefinedTermSet, Speakable)
* Portal-style homepage with editorial sections (Opinions, Polemics, The Latest) plus two rows of category topic columns (Islam, Christianity, History, Bible, Allah, Muhammad, Qur'an, Hadith)
* Opinions section with side-by-side featured layout and excerpt cards below
* Bell MT, Adobe Arabic Regular, and Montserrat fonts — Bell MT and Adobe Arabic self-hosted, Montserrat via Google Fonts
* Dark mode with manual toggle and localStorage persistence
* JSON-LD structured data (NewsArticle schema) on single posts
* Open Graph and Twitter Card meta tags (auto-skipped when Yoast/RankMath/AIOSEO active)
* Reading time indicator and reading progress bar on single posts
* Social share buttons (X, Facebook, WhatsApp, Telegram, Copy link)
* Schema.org compliant breadcrumbs on all archive and post templates
* Back-to-top floating button and sticky navigation header
* Seasonal header icons (Ramadan Lantern, Eid Ketupat) configurable via Theme Options
* Newspaper-style featured post layout on category archive pages
* Full-screen search overlay with keyboard shortcut (/) and backdrop blur
* Three-column footer with site identity, SVG social icons, and pages nav bar
* Red "Support" button in header (configurable URL via Theme Options)
* Theme Options admin page with six tabs — no code editing needed
* Category assignments configurable via Theme Options — no hardcoded category IDs
* Automatic featured image fallback — serves best available crop when originals are missing
* Infinite scroll on archive and category pages (optional)
* Local font preloading and hero image fetchpriority optimization
* Copy protection for non-admin visitors (optional)
* Google Analytics / GTM injection via Theme Options
* Islamic gold accent colour (#c09a3e) for decorative UI elements
* No page builder required — pure PHP templates

== Installation ==

1. Make sure the Twenty Twenty-Five theme is installed (Appearance > Themes > Add New).
2. Download the bismikaallahuma.zip file.
3. Go to Appearance > Themes > Add New > Upload Theme.
4. Choose the zip file and click Install Now.
5. Click Activate.
6. Navigation menus assign themselves automatically on first page load.
7. Go to Appearance > Theme Options to configure all settings.

== Frequently Asked Questions ==

= Do I need the Newspaper theme installed? =

No. This theme is a child of Twenty Twenty-Five only.

= My navigation menus are not showing. =

Load any page on the front end once after activating. The menus assign themselves automatically. If they still do not appear, go to Appearance > Menus and assign manually to the Primary, Sticky, and Footer Pages Nav locations.

= Some featured images are not showing up. =

This happens with posts migrated from the old Newspaper theme where full-size originals are missing but cropped thumbnails survive. The theme automatically detects this and serves the best available crop. If an image still does not appear, check that at least one version exists in wp-content/uploads/.

= How do I change which category each homepage section pulls from? =

Go to Appearance > Theme Options > Homepage > Category assignments. Each section has a dropdown. "The Latest" pulls from all categories and cannot be reassigned.

= How do I enable dark mode? =

Click the toggle icon in the navigation bar. The preference is saved in localStorage.

= How do I set up seasonal icons? =

Go to Appearance > Theme Options > Header and select Ramadan Lantern or Eid Ketupat. Select "None" to hide.

= The fonts look different. =

Bell MT and Adobe Arabic are self-hosted in assets/fonts/. Montserrat is loaded via Google Fonts. Check your server's MIME type for font/woff if fonts fail to load.

== Change Log ==

See docs/changelog.md for the full version history.

== Upgrade Notice ==

= 2.0.3 =
Branded placeholder.svg with site title/tagline, blue primary colors with gold accents. Fixed read more button hover states (blue default, outline on hover). All category labels now show on posts. Removed template_specs.md references. Fixed featured topic item alignment. Added RankMath detection for SEO conflicts. Code evaluation complete - no issues found.

= 2.0.2 =
Version numbers synced across all files. Op-Ed and The Latest sections reverted to list layout (removed card borders). Topic columns now show thumbnail only on last post. Custom page templates (Glossary, Popular Topics) now load correctly.

= 2.0.1 =
Print optimization added. Articles now print beautifully with source URLs, clean typography, and page break controls.

= 2.0.0 =
Major release: Discover More footer section replaces Contact. New Glossary system with Custom Post Type. Popular Topics template. Comprehensive Schema.org markup (ScholarlyArticle, Breadcrumb, DefinedTermSet, Speakable). Random Article and Most Discussed features. Create pages for Popular Topics and Glossary after upgrading.

= 1.9.14 =
Dark mode fully implemented (82 CSS rules — toggle existed but CSS was missing). Footer columns aligned. Bell MT bold font fixed for header and footer. Opinions/Polemics/Latest section layouts restored. Polemics category auto-migration. Tagline styling refined.

= 1.8.8 =
Documentation update. Restored complete version history (1.5.1-1.5.6 entries were missing). Fixed Stable Tag mismatch. Updated upgrade paths.

= 1.8.7 =
Newspaper-style category archives. Search overlay scroll locking. Fixed dark mode/search toggles on single posts.

= 1.8.4 =
Schema.org breadcrumbs. Fixed corrupted UTF-8 and stray CSS brace.

= 1.8.0 =
Major merge. Dark mode, JSON-LD, OG meta, reading time, progress bar, share buttons, back-to-top, seasonal icons, font preloading, 3-column footer, Header tab.

= 1.5.6 =
Islamic gold accent colour. Tagline resize for consistent branding.

= 1.5.5 =
Fixed broken dropdown sub-menus. Improved nav hover colours.

= 1.5.4 =
Fixed broken featured images. Excerpt length wired up. Opinions category assignment. Topic row count option. CSS content fix. Removed orphaned footer_primary.

= 1.5.3 =
Montserrat font. Branding gradient overlay. Footer redesigned to 2 columns. Fluid single post title.

= 1.5.2 =
Fixed display:flex on editorial. Card aspect ratios. Excerpts on The Latest. Topic columns expanded.

= 1.5.0 =
Category assignment dropdowns in Theme Options.

= 1.4.0 =
4-column footer with SVG social icons. Support button. Search in nav bar.
