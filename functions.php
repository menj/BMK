<?php
/**
 * Bismika Allahuma: functions.php
 *
 * Bootstrap for the Bismika Allahuma block child theme of Twenty Twenty-Five.
 * From 3.0.0 the front end is built from block templates (templates/),
 * template parts (parts/) and PHP patterns (patterns/). This file defines
 * constants and loads the modules in inc/ in dependency order.
 *
 * Load order matters:
 *   security.php      must load first (plugin suppression runs early).
 *   theme-options.php defines bismika_opt(), used by every other module.
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   3.0.0 Block theme rebuild. Classic PHP templates removed.
 * @since   3.0.1 Citations, justified text and the closing mark built in.
 */

defined( 'ABSPATH' ) || exit;

define( 'BISMIKA_VERSION', '3.0.410' );
define( 'BISMIKA_URI', get_stylesheet_directory_uri() );
define( 'BISMIKA_DIR', get_stylesheet_directory() );

define( 'BISMIKA_LOGO_URL', BISMIKA_URI . '/assets/images/logo-header.avif' );
define( 'BISMIKA_LOGO_CIRCLE_URL', BISMIKA_URI . '/assets/images/logo-circle-white-128.webp' );
define( 'BISMIKA_LOGO_NAVY_URL', BISMIKA_URI . '/assets/images/logo-circle-navy.webp' );
define( 'BISMIKA_HEADER_BG', BISMIKA_URI . '/assets/images/bg-site.avif' );
define( 'BISMIKA_PLACEHOLDER', BISMIKA_URI . '/assets/images/placeholder.svg' );

/* 3.0.407: nothing loads from a half-uploaded theme; visitors get the maintenance page until every file is in. */
if ( ! is_readable( BISMIKA_DIR . '/inc/upload-guard.php' ) ) {
	status_header( 503 );
	nocache_headers();
	header( 'Retry-After: 300' );
	defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
	if ( is_readable( WP_CONTENT_DIR . '/bismika-notices/503.html' ) ) {
		readfile( WP_CONTENT_DIR . '/bismika-notices/503.html' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
	exit( '<!DOCTYPE html><meta charset="utf-8"><title>Maintenance</title><h1>The site is being updated</h1><p>It will be back in a few minutes.</p>' );
}
require BISMIKA_DIR . '/inc/upload-guard.php';      // MUST be first: closes the site while files are arriving (3.0.407).

/* Core modules carried from 2.16.0 */
require BISMIKA_DIR . '/inc/security.php';          // Malware suppression. MUST be first.
require BISMIKA_DIR . '/inc/security-headers.php';  // Conservative security header fallbacks.
require BISMIKA_DIR . '/inc/privacy.php';           // User accounts kept out of public view (3.0.1).
require BISMIKA_DIR . '/inc/theme-options.php';     // Defaults, bismika_opt(), tabbed Theme Options screen.
require BISMIKA_DIR . '/inc/colours.php';           // Colour schemes and palette sync into theme.json.
require BISMIKA_DIR . '/inc/setup.php';             // Theme supports, image sizes, excerpt, body classes.
require BISMIKA_DIR . '/inc/helpers.php';           // Category resolution, reading time, primary category.
require BISMIKA_DIR . '/inc/patterns.php';
require BISMIKA_DIR . '/inc/icons.php';             // Duotone icons for sections, subjects and menus (3.0.1).          // Builders shared by the PHP patterns.
require BISMIKA_DIR . '/inc/assets.php';            // Front-end and editor assets.
require BISMIKA_DIR . '/inc/redirects.php';         // Redirects through Rank Math; spam answers 410 (3.0.1).
require BISMIKA_DIR . '/inc/feed-redirector.php';   // Feed suppression and robots.txt.
require BISMIKA_DIR . '/inc/arabic-fonts.php';      // Qur'an and hadith blocks and shortcodes.
require BISMIKA_DIR . '/inc/honorifics.php';        // Salutations and honorifics as ligatures, shown as WebP (3.0.26).
require BISMIKA_DIR . '/inc/shortcodes.php';        // pullquote, polemical, bismika_ad.
require BISMIKA_DIR . '/inc/pullquotes.php';        // a pull quote in every article.
require BISMIKA_DIR . '/inc/marks.php';             // the key line of each article, marked (3.0.402).
require BISMIKA_DIR . '/inc/graphic-media.php';     // graphic pictures behind a button (3.0.399).
require BISMIKA_DIR . '/inc/missed-schedule.php';   // scheduled articles WordPress missed (3.0.397).
require BISMIKA_DIR . '/inc/request-blocks.php';    // Junk requests refused in .htaccess (3.0.407).
require BISMIKA_DIR . '/inc/pending-links.php';     // Links to articles not published yet shown as text until they are out (3.0.406).
require BISMIKA_DIR . '/inc/glossary-linker.php';   // Opt-in glossary linking.
require BISMIKA_DIR . '/inc/ads.php';               // Fixed AdSense slots.
require BISMIKA_DIR . '/inc/schema.php';            // schema.org graph, with or without Rank Math (3.0.1).
require BISMIKA_DIR . '/inc/schema-more.php';       // FAQPage, abstract, Table, DefinedTerm, glossary and index lists, ContactPoint (3.0.358).
require BISMIKA_DIR . '/inc/seo-worklist.php';      // Targeted subject-hub and related-article links.
require BISMIKA_DIR . '/inc/head.php';              // Analytics, canonical, meta description, Open Graph.
require BISMIKA_DIR . '/inc/seo-defaults.php';      // Search defaults after Google's starter guide; Rank Math decides where it has a value (3.0.317).

/* Block theme integration (3.0.0) */
require BISMIKA_DIR . '/inc/links.php';             // Internal links always on the site's permalinks (3.0.1).
require BISMIKA_DIR . '/inc/content-fixes.php';     // Older articles: BCE/CE, stored tags, ʿayn backticks, code blocks as quotations (3.0.1).
require BISMIKA_DIR . '/inc/names.php';            // One spelling for Isma’il Raji al Faruqi, as pages are shown (3.0.5).
require BISMIKA_DIR . '/inc/article.php';          // Reading column, contents rail, subtitles, share links (3.0.6).
require BISMIKA_DIR . '/inc/article-meta.php';     // Level, verses, critics, views, references, video reply (3.0.82).
require BISMIKA_DIR . '/inc/login.php';             // The sign-in screen in the site's dress (3.0.1).
require BISMIKA_DIR . '/inc/blocks.php';            // Block filters: query extensions, primary term, navigation refs.
require BISMIKA_DIR . '/inc/block-bindings.php';    // bismika/option binding source.

/* Built-in features that once were separate add-ons (3.0.1). The theme's
   version waits while the add-on still runs; Site Setup takes over. */
require BISMIKA_DIR . '/inc/compat/absorbed.php';      // Detection and take-over.
require BISMIKA_DIR . '/inc/citations/settings.php';   // Citation settings, always available.
add_action( 'after_setup_theme', function () {
	if ( ! bismika_absorbed_loaded( 'justify' ) ) {
		require BISMIKA_DIR . '/inc/justify.php';      // Justified article text.
	}
	if ( ! bismika_absorbed_loaded( 'mark' ) ) {
		require BISMIKA_DIR . '/inc/closing-mark.php'; // Closing mark at the end of articles.
	}
	if ( ! bismika_absorbed_loaded( 'citations' ) ) {
		require BISMIKA_DIR . '/inc/citations/citations.php'; // Citation box, block, metadata, statistics.
	}
}, 1 );

/* First-visit site setup and reader guides (3.0.0) */
require BISMIKA_DIR . '/inc/start-here/start-here.php';
require BISMIKA_DIR . '/inc/authors/authors.php';           // Writers' names, from Theme Options, Authors (3.0.1).
require BISMIKA_DIR . '/inc/abstract/abstract.php';         // Abstract box (3.0.1).
require BISMIKA_DIR . '/inc/further-reading.php';         // One Further reading list, no announced lines (3.0.49).
require BISMIKA_DIR . '/inc/footnotes/footnotes.php';       // Footnotes, from Theme Options, Footnotes (3.0.1).
require BISMIKA_DIR . '/inc/footnotes/notes-unify.php';    // Every article's notes in one form (3.0.40).
require BISMIKA_DIR . '/inc/footnotes/hand-notes.php';     // Notes numbered by hand become notes (3.0.162).
require BISMIKA_DIR . '/inc/footnotes/notes-merge.php';    // One list of notes per article, numbered in reading order (3.0.378).
require BISMIKA_DIR . '/inc/headings.php';                  // One heading order in every article (3.0.162).
require BISMIKA_DIR . '/inc/credits.php';                   // Credit and byline lines in one block (3.0.162).
require BISMIKA_DIR . '/inc/videos/videos.php';             // Videos section: hub, topic pages, video pages (3.0.1).
require BISMIKA_DIR . '/inc/series/series.php';             // Response indexes: one page per argument or critic (3.0.1).
require BISMIKA_DIR . '/inc/wiki-preview/wiki-preview.php'; // Wikipedia previews in articles (3.0.1).
require BISMIKA_DIR . '/inc/web-vitals/web-vitals.php';       // Web Vitals: measures real visits, report under Appearance (3.0.389).
require BISMIKA_DIR . '/inc/preferred-source.php';         // Add as a preferred source on Google (3.0.17).
require BISMIKA_DIR . '/inc/print.php';                    // An article printed like a journal article (3.0.15).
require BISMIKA_DIR . '/inc/contact/contact.php';           // Contact form and Messages (3.0.1).
require BISMIKA_DIR . '/inc/toc.php';                     // Table of contents: WP TOC, built in (3.0.1).
require BISMIKA_DIR . '/inc/images/images.php';         // Images in WebP and AVIF, pictures of words as text (3.0.1).
require BISMIKA_DIR . '/inc/lightbox.php';              // Pictures in articles open full size over the page (3.0.1).
require BISMIKA_DIR . '/inc/languages/languages.php';     // Translations told to search engines, hreflang (3.0.2).
require BISMIKA_DIR . '/inc/unlisted/unlisted.php';       // Articles kept off every list, open by link (3.0.2).
require BISMIKA_DIR . '/inc/post-order/post-order.php';   // Articles in a hand-set order within a subject (3.0.345).
require BISMIKA_DIR . '/inc/consent/consent.php';         // Cookie consent: the shared consent interface and the reader's bar (3.0.2).
require BISMIKA_DIR . '/inc/sign-in/sign-in.php';         // A private sign-in address (3.0.2).
require BISMIKA_DIR . '/inc/ads-delay.php';            // Google's ad scripts load on the first interaction (3.0.146).
require BISMIKA_DIR . '/inc/performance.php';           // The largest picture loads first (3.0.100).
require BISMIKA_DIR . '/inc/faq-accordion.php';         // The FAQ accordion, replacing a compromised plugin's files (3.0.100).
require BISMIKA_DIR . '/inc/hardening.php';               // WordPress core advisories: pingbacks, XML-RPC, stale sign-up keys (3.0.2).
require BISMIKA_DIR . '/inc/reader.php';                  // Reader tools: progress bar, text size, search addresses, contributors, What's New (3.0.282).
require BISMIKA_DIR . '/inc/author-panel.php';            // The writer's own note drawn as a panel on guest articles (3.0.282).
require BISMIKA_DIR . '/inc/site-setup/site-setup.php';
require BISMIKA_DIR . '/inc/integrity.php';               // Read-only check for the 2026 infection (3.0.1).
require BISMIKA_DIR . '/inc/notices/notices.php';         // Branded 404, 500, 503 and server error pages (3.0.1).
