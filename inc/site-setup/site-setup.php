<?php
/**
 * inc/site-setup/site-setup.php: runs the site reorganisation once, on the
 * first admin dashboard visit after the theme is activated, and offers the
 * report and an Undo at Appearance, Site Setup.
 *
 * The run happens for an administrator only (never on a visitor's
 * request), behind a ten-minute lock so two tabs cannot run it twice.
 * After an Undo it does not run again until "Run setup again" is pressed.
 * Raise BISMIKA_SETUP_VERSION in a later release to run new steps once.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_SETUP_VERSION = '266';

/* Steps added after a version, run alone on sites that already ran that version. */
const BISMIKA_SETUP_ADDED = array(
	'1' => array( 'site_icon', 'permalinks', 'seed', 'spam', 'absorbed', 'closing_marks', 'tag_case', 'links', 'documents', 'images', 'image_dupes', 'captions', 'garbled', 'bylines', 'series', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'articles', 'writers', 'contribute_form', 'contact_pages', 'revisions', 'dates', 'videos', 'optimise', 'abstracts', 'nav_links', 'yoast', 'staging', 'newspaper', 'html_sitemap', 'redirects', 'category_base', 'bible_esv', 'photos', 'salutations', 'retitles', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'seo_titles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'2' => array( 'site_icon', 'image_dupes', 'captions', 'permalinks', 'spam', 'absorbed', 'tag_case', 'documents', 'garbled', 'bylines', 'series', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'articles', 'writers', 'contribute_form', 'contact_pages', 'revisions', 'dates', 'optimise', 'abstracts', 'nav_links', 'yoast', 'staging', 'newspaper', 'html_sitemap', 'redirects', 'category_base', 'bible_esv', 'photos', 'salutations', 'retitles', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'seo_titles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'3' => array( 'site_icon', 'image_dupes', 'captions', 'spam', 'absorbed', 'tag_case', 'documents', 'garbled', 'bylines', 'series', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'articles', 'writers', 'contribute_form', 'contact_pages', 'revisions', 'dates', 'abstracts', 'staging', 'newspaper', 'html_sitemap', 'redirects', 'category_base', 'bible_esv', 'photos', 'salutations', 'retitles', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'seo_titles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'4' => array( 'site_icon', 'absorbed', 'image_dupes', 'captions', 'documents', 'garbled', 'bylines', 'series', 'revisions', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'articles', 'writers', 'contribute_form', 'contact_pages', 'staging', 'newspaper', 'html_sitemap', 'redirects', 'category_base', 'bible_esv', 'photos', 'salutations', 'retitles', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'seo_titles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'5' => array( 'site_icon', 'absorbed', 'image_dupes', 'captions', 'documents', 'garbled', 'bylines', 'series', 'revisions', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'articles', 'writers', 'contribute_form', 'contact_pages', 'newspaper', 'html_sitemap', 'redirects', 'category_base', 'bible_esv', 'photos', 'salutations', 'retitles', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'seo_titles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'6' => array( 'site_icon', 'absorbed', 'image_dupes', 'captions', 'documents', 'garbled', 'bylines', 'series', 'revisions', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'articles', 'writers', 'contribute_form', 'contact_pages', 'html_sitemap', 'redirects', 'category_base', 'bible_esv', 'photos', 'salutations', 'retitles', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'seo_titles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'7' => array( 'site_icon', 'absorbed', 'image_dupes', 'captions', 'garbled', 'bylines', 'series', 'revisions', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'articles', 'writers', 'contribute_form', 'contact_pages', 'html_sitemap', 'redirects', 'category_base', 'bible_esv', 'photos', 'salutations', 'retitles', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'8' => array( 'site_icon', 'absorbed', 'image_dupes', 'captions', 'revisions', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'articles', 'writers', 'contribute_form', 'contact_pages', 'html_sitemap', 'redirects', 'category_base', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'9' => array( 'site_icon', 'absorbed', 'revisions', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'articles', 'writers', 'contribute_form', 'contact_pages', 'html_sitemap', 'redirects', 'category_base', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'10' => array( 'site_icon', 'domains', 'glossary', 'featured', 'articles', 'writers', 'contribute_form', 'contact_pages', 'html_sitemap', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'11' => array( 'site_icon', 'featured', 'articles', 'writers', 'contribute_form', 'contact_pages', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'12' => array( 'featured', 'articles', 'writers', 'contribute_form', 'contact_pages', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'13' => array( 'featured', 'articles', 'writers', 'contribute_form', 'contact_pages', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'14' => array( 'featured', 'writers', 'contribute_form', 'contact_pages', 'articles', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'15' => array( 'featured', 'contact_pages', 'articles', 'writers', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'16' => array( 'featured', 'writers', 'contact_pages', 'articles', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'17' => array( 'stored_templates', 'writers', 'contact_pages', 'articles', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'18' => array( 'contact_pages', 'articles', 'writers', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'19' => array( 'articles', 'writers', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'20' => array( 'articles', 'writers', 'category_base', 'redirects', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'21' => array( 'category_base', 'redirects', 'articles', 'writers', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'22' => array( 'articles', 'writers', 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'23' => array( 'bible_esv', 'photos', 'salutations', 'retitles', 'series', 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'articles', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'24' => array( 'photos', 'salutations', 'retitles', 'series', 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'articles', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes' ),
	'25' => array( 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'articles', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'26' => array( 'revisions', 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'articles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'27' => array( 'featured', 'footer_glossary', 'link_wording', 'note_dupes', 'articles', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'28' => array( 'footer_glossary', 'link_wording', 'note_dupes', 'articles', 'featured', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'29' => array( 'bible_esv', 'link_wording', 'note_dupes', 'articles', 'featured', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'30' => array( 'images', 'revisions', 'link_wording', 'note_dupes', 'articles', 'featured', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'31' => array( 'images', 'link_wording', 'note_dupes', 'articles', 'featured', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'32' => array( 'link_wording', 'note_dupes', 'articles', 'featured', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'33' => array( 'articles', 'featured', 'withdrawn', 'slugs', 'link_wording', 'note_dupes', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'34' => array( 'articles', 'featured', 'withdrawn', 'slugs', 'link_wording', 'note_dupes', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes' ),
	'35' => array( 'site_icon', 'revisions', 'salutations', 'articles', 'featured', 'redirects', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'36' => array( 'site_icon', 'revisions', 'salutations', 'articles', 'featured', 'redirects', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'37' => array( 'site_icon', 'revisions', 'salutations', 'articles', 'featured', 'redirects', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'38' => array( 'site_icon', 'revisions', 'salutations', 'articles', 'featured', 'redirects', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'39' => array( 'site_icon', 'revisions', 'salutations', 'articles', 'featured', 'redirects', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'40' => array( 'site_icon', 'revisions', 'salutations', 'articles', 'featured', 'redirects', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'41' => array( 'site_icon', 'revisions', 'salutations', 'articles', 'featured', 'redirects', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'42' => array( 'site_icon', 'revisions', 'salutations', 'articles', 'featured', 'redirects', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'43' => array( 'revisions', 'salutations', 'articles', 'featured', 'redirects', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'44' => array( 'revisions', 'salutations', 'articles', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'45' => array( 'revisions', 'salutations', 'articles', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'46' => array( 'revisions', 'articles', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'47' => array( 'revisions', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'48' => array( 'revisions', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'49' => array( 'revisions', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'50' => array( 'revisions', 'link_wording', 'note_dupes', 'garbled', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'51' => array( 'revisions', 'garbled', 'link_wording', 'note_dupes', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'52' => array( 'revisions', 'garbled', 'link_wording', 'note_dupes', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'53' => array( 'revisions', 'garbled', 'link_wording', 'note_dupes', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'54' => array( 'revisions', 'link_wording', 'note_dupes', 'retitles', 'withdrawn', 'slugs', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'55' => array( 'retitles', 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'56' => array( 'link_wording', 'note_dupes', 'withdrawn', 'slugs', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'57' => array( 'withdrawn', 'slugs', 'link_wording', 'note_dupes', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'58' => array( 'slugs', 'link_wording', 'note_dupes', 'revisions', 'seo_titles', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'59' => array( 'link_wording', 'note_dupes', 'revisions', 'seo_titles', 'slugs', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'60' => array( 'revisions', 'seo_titles', 'slugs', 'link_wording', 'note_dupes', 'documents', 'retitles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'redirects', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'61' => array( 'link_wording', 'note_dupes', 'documents', 'retitles', 'seo_titles', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'bible_links', 'salutations', 'articles', 'image_sizes', 'slugs', 'redirects', 'revisions', 'optimise', 'glossary', 'schedule', 'source_names' ),
	'62' => array( 'documents_page', 'difficulty', 'retitles', 'ledes', 'article_fixes', 'bible_links', 'link_wording', 'salutations', 'articles', 'image_sizes', 'slugs', 'redirects', 'revisions', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'64' => array( 'difficulty', 'note_dupes', 'retitles', 'ledes', 'article_fixes', 'bible_links', 'link_wording', 'salutations', 'articles', 'image_sizes', 'slugs', 'redirects', 'revisions', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'65' => array( 'note_dupes', 'retitles', 'ledes', 'article_fixes', 'bible_links', 'link_wording', 'salutations', 'articles', 'image_sizes', 'slugs', 'redirects', 'revisions', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'66' => array( 'retitles', 'ledes', 'article_fixes', 'bible_links', 'link_wording', 'salutations', 'articles', 'image_sizes', 'slugs', 'redirects', 'revisions', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'67' => array( 'article_fixes', 'bible_links', 'salutations', 'link_wording', 'articles', 'image_sizes', 'slugs', 'redirects', 'revisions', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'68' => array( 'bible_links', 'salutations', 'link_wording', 'articles', 'image_sizes', 'article_fixes', 'slugs', 'redirects', 'revisions', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'69' => array( 'link_wording', 'salutations', 'articles', 'image_sizes', 'article_fixes', 'slugs', 'redirects', 'revisions', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'70' => array( 'articles', 'image_sizes', 'salutations', 'article_fixes', 'slugs', 'redirects', 'revisions', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'71' => array( 'article_fixes', 'salutations', 'slugs', 'redirects', 'revisions', 'articles', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'72' => array( 'slugs', 'redirects', 'article_fixes', 'revisions', 'salutations', 'articles', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'73' => array( 'revisions', 'salutations', 'articles', 'optimise', 'seo_titles', 'glossary', 'schedule', 'source_names' ),
	'74' => array( 'articles', 'optimise', 'seo_titles', 'glossary', 'salutations', 'schedule', 'source_names' ),
	'75' => array( 'schedule', 'articles', 'source_names' ),
	'76' => array( 'photos', 'source_names' ),
	'77' => array( 'articles', 'photos', 'salutations', 'source_names' ),
	'78' => array( 'link_wording', 'salutations', 'articles', 'photos', 'source_names' ),
	'79' => array( 'revisions', 'photos', 'salutations', 'articles', 'source_names' ),
	'80' => array( 'revisions', 'salutations', 'articles', 'photos', 'source_names' ),
	'81' => array( 'revisions', 'salutations', 'articles', 'photos', 'source_names' ),
	'82' => array( 'revisions', 'salutations', 'articles', 'photos', 'source_names' ),
	'83' => array( 'articles', 'photos', 'salutations', 'source_names' ),
	'84' => array( 'articles', 'photos', 'salutations', 'source_names' ),
	'85' => array( 'revisions', 'salutations', 'source_names' ),
	'86' => array( 'revisions', 'source_names', 'salutations' ),
	'87' => array( 'revisions', 'salutations' ),
	'88' => array( 'revisions', 'link_wording', 'salutations' ),
	'89' => array( 'link_wording', 'salutations' ),
	'90' => array( 'article_fixes', 'source_names', 'salutations' ),
	'91' => array( 'article_fixes', 'source_names', 'salutations' ),
	'92' => array( 'articles', 'photos', 'link_wording', 'article_fixes', 'source_names', 'salutations' ),
	'93' => array( 'revisions', 'salutations' ),
	'94' => array( 'revisions', 'salutations' ),
	'95' => array( 'link_wording', 'article_fixes', 'salutations' ),
	'96' => array( 'revisions', 'salutations' ),
	'97' => array( 'revisions', 'salutations' ),
	'98' => array( 'modern_years', 'salutations' ),
	'99' => array( 'link_wording', 'revisions', 'salutations' ),
	'100' => array( 'link_wording', 'salutations' ),
	'101' => array( 'link_wording', 'salutations' ),
	'102' => array( 'link_wording', 'salutations' ),
	'103' => array( 'link_wording', 'salutations' ),
	'104' => array( 'revisions', 'salutations' ),
	'105' => array( 'revisions', 'salutations' ),
	'106' => array( 'redirects' ),
	'107' => array( 'revisions', 'salutations' ),
	'108' => array( 'slugs', 'redirects' ),
	'109' => array( 'slugs', 'redirects' ),
	'110' => array( 'image_sizes', 'cache_rules' ),
	'111' => array( 'stream_source' ),
	'112' => array( 'article_fixes', 'salutations' ),
	'113' => array( 'article_fixes', 'salutations' ),
	'114' => array( 'link_wording', 'note_dupes', 'salutations' ),
	'115' => array( 'link_wording', 'note_dupes', 'salutations' ),
	'116' => array( 'link_wording', 'note_dupes', 'salutations' ),
	'117' => array( 'slugs', 'redirects', 'salutations' ),
	'118' => array( 'article_fixes', 'salutations' ),
	'119' => array( 'article_fixes', 'salutations' ),
	'120' => array( 'article_fixes', 'salutations' ),
	'121' => array( 'writers', 'article_fixes', 'salutations' ),
	'122' => array( 'article_fixes', 'salutations' ),
	'123' => array( 'article_fixes', 'salutations' ),
	'124' => array( 'link_wording', 'note_dupes', 'salutations' ),
	'125' => array( 'link_wording', 'note_dupes', 'salutations' ),
	'126' => array( 'long_paragraphs' ),
	'127' => array( 'articles', 'photos', 'link_wording', 'long_paragraphs', 'revisions', 'hadith_grades', 'salutations' ),
	'128' => array( 'faq_blocks', 'article_fixes', 'salutations' ),
	'129' => array( 'faq_blocks', 'salutations' ),
	'130' => array( 'salutations' ),
	'131' => array( 'articles', 'photos', 'faq_blocks', 'alts', 'salutations' ),
	'132' => array( 'articles', 'photos', 'faq_blocks', 'salutations' ),
	'133' => array( 'articles', 'photos', 'faq_blocks', 'salutations' ),
	'134' => array( 'faq_blocks', 'notes_repair', 'salutations' ),
	'135' => array( 'slugs', 'redirects', 'series_faqs', 'salutations' ),
	'136' => array( 'slugs', 'articles', 'photos', 'faq_blocks', 'redirects', 'salutations' ),
	'137' => array( 'articles', 'faq_blocks', 'salutations' ),
	'138' => array( 'articles', 'stream_source', 'salutations' ),
	'139' => array( 'articles', 'salutations' ),
	'140' => array( 'article_fixes', 'hadith_grades', 'source_names', 'salutations' ),
	'141' => array( 'article_fixes', 'salutations' ),
	'142' => array( 'article_fixes', 'note_marks', 'salutations' ),
	'143' => array( 'article_fixes', 'salutations' ),
	'144' => array( 'series', 'series_faqs', 'articles', 'photos', 'faq_blocks', 'salutations', 'god_honorifics', 'schedule', 'retitles', 'seo_titles', 'article_fixes' ),
	'145' => array( 'articles', 'photos', 'faq_blocks', 'schedule', 'article_fixes', 'salutations', 'god_honorifics' ),
	'146' => array( 'articles', 'article_fixes', 'series', 'writers', 'salutations', 'god_honorifics', 'faq_last' ),
	'147' => array( 'faq_last' ),
	'148' => array( 'slugs', 'redirects', 'writers', 'god_honorifics' ),
	'149' => array( 'articles', 'salutations', 'god_honorifics', 'faq_last' ),
	'150' => array( 'articles', 'source_names', 'note_marks' ),
	'151' => array( 'articles', 'photos', 'salutations', 'god_honorifics', 'note_marks' ),
	'152' => array( 'optimise', 'link_wording', 'note_dupes', 'salutations' ),
	'153' => array( 'article_images' ),
	'154' => array( 'optimise', 'reference_links', 'heading_cues', 'salutations' ),
	'155' => array( 'optimise', 'article_fixes', 'salutations' ),
	'156' => array( 'optimise', 'article_fixes', 'salutations' ),
	'157' => array( 'source_links', 'article_fixes', 'salutations' ),
	'158' => array( 'article_fixes', 'long_paragraphs', 'salutations' ),
	'159' => array( 'schedule', 'series' ),
	'160' => array( 'retitles', 'optimise' ),
	'161' => array( 'schedule', 'series' ),
	'165' => array( 'article_fixes', 'salutations' ),
	'166' => array( 'pages' ),
	'167' => array( 'slugs', 'redirects', 'schedule' ),
	'168' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'171' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'172' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'173' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'174' => array( 'article_fixes', 'retitles', 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'175' => array( 'article_fixes', 'salutations', 'god_honorifics' ),
	'176' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'177' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'178' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'179' => array( 'article_fixes', 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'180' => array( 'article_fixes', 'salutations' ),
	'181' => array( 'slugs', 'own_addresses', 'articles', 'photos', 'article_images', 'salutations', 'schedule', 'redirects', 'god_honorifics' ),
	'182' => array( 'slugs', 'own_addresses', 'articles', 'photos', 'article_images', 'salutations', 'schedule', 'redirects', 'god_honorifics' ),
	'184' => array( 'salutations', 'keyword_density' ),
	'185' => array( 'optimise', 'articles', 'photos', 'article_images', 'retitles', 'article_fixes', 'salutations', 'schedule', 'god_honorifics', 'keyword_density' ),
	'186' => array( 'article_fixes', 'reference_links' ),
	'187' => array( 'article_fixes', 'salutations' ),
	'188' => array( 'article_fixes', 'salutations' ),
	'189' => array( 'revisions', 'articles', 'photos', 'salutations', 'god_honorifics', 'schedule', 'article_fixes' ),
	'190' => array( 'schedule', 'article_fixes' ),
	'191' => array( 'article_fixes' ),
	'192' => array( 'article_fixes' ),
	'193' => array( 'revisions', 'faq_new', 'salutations', 'god_honorifics' ),
	'194' => array( 'articles', 'photos', 'faq_new', 'salutations', 'god_honorifics' ),
	'208' => array( 'articles', 'footnote_order', 'salutations' ),
	'209' => array( 'articles', 'footnote_order', 'salutations' ),
	'210' => array( 'articles', 'footnote_order', 'salutations' ),
	'211' => array( 'articles', 'footnote_order', 'salutations' ),
	'212' => array( 'articles', 'footnote_order', 'salutations' ),
	'213' => array( 'articles', 'footnote_order', 'salutations' ),
	'214' => array( 'retitles', 'seo_titles', 'salutations', 'footnote_order', 'redirects' ),
	'215' => array( 'article_fixes' ),
	'216' => array( 'series' ),
	'217' => array( 'articles', 'merges', 'redirects', 'article_fixes', 'salutations', 'retitles', 'note_style', 'footnote_order' ),
	'218' => array( 'note_style', 'salutations', 'footnote_order' ),
	'219' => array( 'articles', 'photos', 'salutations', 'footnote_order' ),
	'220' => array( 'articles', 'photos', 'salutations', 'footnote_order' ),
	'221' => array( 'avif_prune' ),
	'222' => array( 'slugs', 'own_addresses', 'articles', 'redirects', 'salutations', 'footnote_order' ),
	'223' => array( 'absorbed' ),
	'224' => array( 'articles', 'footnote_order', 'salutations' ),
	'225' => array( 'glossary_fixes', 'salutations' ),
	'226' => array( 'glossary_expand', 'salutations' ),
	'227' => array( 'glossary_expand', 'salutations' ),
	'228' => array( 'article_tags' ),
	'229' => array( 'article_fixes', 'faq_blocks', 'footnote_order', 'salutations' ),
	'230' => array( 'article_fixes', 'footnote_order', 'note_style', 'salutations' ),
	'231' => array( 'articles', 'footnote_order', 'salutations' ),
	'232' => array( 'glossary_expand', 'salutations' ),
	'233' => array( 'glossary_expand', 'salutations' ),
	'234' => array( 'glossary_fixes', 'salutations' ),
	'235' => array( 'glossary_expand', 'salutations' ),
	'236' => array( 'glossary_expand', 'salutations' ),
	'237' => array( 'glossary_expand', 'salutations' ),
	'238' => array( 'glossary_expand', 'salutations' ),
	'239' => array( 'glossary_fixes', 'salutations' ),
	'240' => array( 'schedule' ),
	'241' => array( 'articles', 'photos', 'article_tags', 'glossary_expand', 'footnote_order', 'salutations' ),
	'242' => array( 'article_fixes', 'glossary_fixes', 'note_style', 'footnote_order', 'salutations' ),
	'243' => array( 'note_style', 'footnote_order', 'salutations' ),
	'244' => array( 'redirects' ),
	'245' => array( 'schedule' ),
	'246' => array( 'articles', 'article_images', 'note_style', 'footnote_order', 'salutations', 'god_honorifics' ),
	'247' => array( 'schedule' ),
	'248' => array( 'articles', 'photos', 'article_tags', 'article_fixes', 'note_style', 'footnote_order', 'salutations', 'god_honorifics' ),
	'249' => array( 'articles', 'photos', 'article_tags', 'note_style', 'footnote_order', 'salutations', 'god_honorifics' ),
	'250' => array( 'articles', 'photos', 'article_tags', 'note_style', 'footnote_order', 'salutations', 'god_honorifics' ),
	'265' => array( 'article_categories' ),
	'264' => array( 'article_categories' ),
	'263' => array( 'article_categories' ),
	'262' => array( 'redirects' ),
	'261' => array( 'cache_rules', 'redirects' ),
	'260' => array( 'title_case', 'article_fixes', 'seo_titles', 'salutations', 'footnote_order', 'redirects' ),
	'259' => array( 'article_fixes', 'footnote_order', 'salutations', 'god_honorifics' ),
	'258' => array( 'article_fixes', 'footnote_order', 'salutations' ),
	'257' => array( 'schedule' ),
	'256' => array( 'articles', 'photos', 'article_tags', 'note_style', 'footnote_order', 'salutations', 'god_honorifics' ),
	'255' => array( 'article_fixes', 'footnote_order', 'salutations' ),
	'254' => array( 'article_fixes', 'footnote_order', 'salutations' ),
	'253' => array( 'schedule', 'footnote_order', 'salutations' ),
	'252' => array( 'articles', 'schedule', 'note_style', 'footnote_order', 'salutations', 'god_honorifics' ),
	'251' => array( 'articles', 'photos', 'article_tags', 'schedule', 'note_style', 'footnote_order', 'salutations', 'god_honorifics' ),
	'207' => array( 'glossary_expand', 'salutations' ),
	'206' => array( 'glossary_expand', 'salutations' ),
	'205' => array( 'glossary_expand', 'salutations' ),
	'204' => array( 'image_sizes' ),
	'203' => array( 'glossary_expand', 'salutations' ),
	'202' => array( 'seo_titles', 'salutations' ),
	'201' => array( 'slugs', 'own_addresses', 'articles', 'schedule', 'redirects', 'footnote_order', 'salutations' ),
	'200' => array( 'seo_titles', 'salutations' ),
	'199' => array( 'article_fixes', 'salutations' ),
	'198' => array( 'article_fixes', 'salutations' ),
	'197' => array( 'articles', 'schedule', 'salutations' ),
	'196' => array( 'articles', 'article_fixes', 'footnote_order', 'salutations' ),
	'195' => array( 'articles', 'photos', 'schedule', 'series', 'footnote_order', 'salutations' ),
	'183' => array( 'articles', 'photos', 'article_images', 'salutations', 'schedule', 'redirects', 'god_honorifics' ),
	'170' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'169' => array( 'retitles', 'photos', 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'164' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'163' => array( 'faq_new', 'faq_last', 'salutations', 'god_honorifics' ),
	'162' => array( 'articles', 'photos', 'article_images', 'article_fixes', 'reference_links', 'schedule', 'series', 'long_paragraphs', 'salutations', 'god_honorifics' ),
);

require __DIR__ . '/data.php';
require __DIR__ . '/bible-esv.php';
require __DIR__ . '/god-honorifics.php';
require __DIR__ . '/footnote-order.php';
require __DIR__ . '/class-bismika-journal.php';
require __DIR__ . '/class-bismika-setup.php';
require __DIR__ . '/class-bismika-seed.php';

add_filter( 'cron_schedules', function ( $schedules ) {
	$schedules['bismika_minute'] = array( 'interval' => 60, 'display' => __( 'Every minute', 'bismika' ) );
	return $schedules;
} );
add_action( 'bismika_setup_images', array( 'Bismika_Setup', 'import_images' ) );

/**
 * Run the setup if it has not run for this version.
 *
 * 3.0.192: the steps no longer run inside the Dashboard request, which left
 * the screen blank until they finished. A pending setup shows a progress
 * screen instead (inc/site-setup/progress.php), which starts the run over
 * admin-ajax and reports when it is done.
 */
function bismika_setup_pending() {
	$state = get_option( 'bismika_setup_state', '' );
	return BISMIKA_SETUP_VERSION !== $state && 'undone' !== $state;
}

function bismika_setup_running() {
	$lock = (int) get_option( 'bismika_setup_lock', 0 );
	return $lock && time() - $lock < 6 * MINUTE_IN_SECONDS; // 3.0.254: a run the host killed is retried sooner
}

/**
 * 3.0.299: the steps a site on Setup $state runs: those listed for its own
 * version and for every later one, so a site that skips releases still runs
 * the steps of the ones it skipped. Before, only the list for its own version
 * ran, and the renames of `slugs` (among others) never reached a site that
 * was not on exactly the version before them. Null means the full run: a
 * site never set up, or one on a version with no list.
 *
 * @param string $state The Setup version the site last finished.
 * @return array|null
 */
function bismika_setup_steps_since( $state ) {
	$added = BISMIKA_SETUP_ADDED;
	if ( ! isset( $added[ $state ] ) ) {
		return null;
	}
	$steps = array();
	foreach ( $added as $v => $list ) {
		if ( (int) $v >= (int) $state && (int) $v < (int) BISMIKA_SETUP_VERSION ) {
			$steps = array_merge( $steps, (array) $list );
		}
	}
	return array_values( array_unique( $steps ) );
}

/** The run itself: called by the progress screen's request, by "Run again" and by WP-CLI. */
function bismika_setup_maybe_run() {
	if ( ! current_user_can( 'manage_options' ) && ! wp_doing_cron() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return false;
	}
	if ( ! bismika_setup_pending() || bismika_setup_running() ) {
		return false;
	}
	$state = get_option( 'bismika_setup_state', '' );
	update_option( 'bismika_setup_lock', time(), false );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	ignore_user_abort( true );
	Bismika_Setup::run( bismika_setup_steps_since( $state ) );
	update_option( 'bismika_setup_state', BISMIKA_SETUP_VERSION, false );
	update_option( 'bismika_setup_seen', 0, false );
	delete_option( 'bismika_setup_lock' );
	return true;
}

require __DIR__ . '/progress.php';

/* Screen */
add_action( 'admin_menu', function () {
	add_theme_page( __( 'Site Setup', 'bismika' ), __( 'Site Setup', 'bismika' ), 'manage_options', 'bismika-site-setup', 'bismika_setup_screen' );
} );

/* Undo and Run again */
add_action( 'admin_init', function () {
	if ( empty( $_POST['bismika_setup_action'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	check_admin_referer( 'bismika_setup' );
	$action = sanitize_key( wp_unslash( $_POST['bismika_setup_action'] ) );
	if ( 'undo' === $action ) {
		$n = Bismika_Setup::undo();
		update_option( 'bismika_setup_state', 'undone', false );
		update_option( Bismika_Setup::REPORT, array( 'time' => time(), 'rows' => array( array( 'Undo', __( 'Site Setup', 'bismika' ), sprintf( '%d changes reversed', $n ) ) ) ), false );
	} elseif ( 'run' === $action ) {
		delete_option( 'bismika_setup_state' );
		delete_option( 'bismika_setup_lock' );
		// 3.0.192: the progress screen runs it on the next page load.
	}
	wp_safe_redirect( admin_url( 'themes.php?page=bismika-site-setup&done=' . $action ) );
	exit;
}, 5 );

function bismika_setup_screen() {
	$report = (array) get_option( Bismika_Setup::REPORT, array() );
	$state  = get_option( 'bismika_setup_state', '' );
	$queue  = count( (array) get_option( Bismika_Setup::QUEUE, array() ) );
	$failed = (int) get_option( Bismika_Setup::FAILED, 0 );
	update_option( 'bismika_setup_seen', 1, false );
	?>
	<div class="wrap ba-options-wrap">
		<div class="ba-options-header">
			<div class="ba-options-brand">
				<img src="<?php echo esc_url( BISMIKA_LOGO_URL ); ?>" alt="" width="40" height="40">
				<div><h1><?php esc_html_e( 'Site Setup', 'bismika' ); ?></h1><p><?php esc_html_e( 'What the theme changed on its first visit, and how to undo it.', 'bismika' ); ?></p></div>
			</div>
			<span class="ba-options-version">v<?php echo esc_html( BISMIKA_VERSION ); ?></span>
		</div>
		<hr class="wp-header-end">
		<div class="ba-options-body ba-setup">
			<?php if ( 'undone' === $state ) : ?>
				<div class="ba-status ba-status--warning"><p><?php esc_html_e( 'The setup has been undone. The site is as it was before the theme reorganised it.', 'bismika' ); ?></p></div>
			<?php elseif ( $state ) : ?>
				<div class="ba-status ba-status--ok"><p>
					<?php
					/* translators: %s: date */
					echo esc_html( sprintf( __( 'Setup ran on %s.', 'bismika' ), isset( $report['time'] ) ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $report['time'] ) : '' ) );
					if ( $queue ) {
						/* translators: %d: images */
						echo ' ' . esc_html( sprintf( __( '%d featured images are still being imported in the background.', 'bismika' ), $queue ) );
					}
					if ( $failed ) {
						/* translators: %d: images */
						echo ' ' . esc_html( sprintf( __( '%d images could not be fetched.', 'bismika' ), $failed ) );
					}
					?>
				</p></div>
			<?php endif; ?>
			<?php if ( ! empty( $report['rows'] ) ) : ?>
				<table class="ba-report">
					<thead><tr><th><?php esc_html_e( 'Step', 'bismika' ); ?></th><th><?php esc_html_e( 'Item', 'bismika' ); ?></th><th><?php esc_html_e( 'Result', 'bismika' ); ?></th></tr></thead>
					<tbody>
					<?php foreach ( $report['rows'] as $row ) : ?>
						<tr class="<?php echo 0 === strpos( (string) $row[2], 'ACTION NEEDED' ) || 0 === strpos( (string) $row[2], 'error' ) ? 'is-attention' : ''; ?>"><td><?php echo esc_html( $row[0] ); ?></td><td><?php echo esc_html( $row[1] ); ?></td><td><?php echo esc_html( $row[2] ); ?></td></tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
			<?php
			/* 3.0.262: the site log, kept by the site after every run. */
			$site_log = (array) get_option( 'bismika_site_log', array() );
			if ( $site_log ) :
				?>
				<details class="ba-setup__history" open>
					<summary><?php esc_html_e( 'Site log', 'bismika' ); ?> · <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bismika_site_log' ), 'bismika_site_log' ) ); ?>"><?php esc_html_e( 'Download', 'bismika' ); ?></a></summary>
					<?php foreach ( array_slice( $site_log, 0, 10 ) as $e ) : ?>
						<h3><?php echo esc_html( sprintf( '%1$s · Site Setup %2$s · %3$d changes', wp_date( get_option( 'date_format' ), (int) $e['time'] ), $e['v'], (int) $e['changes'] ) ); ?></h3>
						<ul>
						<?php foreach ( (array) $e['lines'] as $l ) : ?><li><?php echo esc_html( $l ); ?></li><?php endforeach; ?>
						<?php if ( ! empty( $e['more'] ) ) : ?><li><?php echo esc_html( sprintf( 'and %d more kinds of change', (int) $e['more'] ) ); ?></li><?php endif; ?>
						<?php foreach ( (array) $e['errors'] as $l ) : ?><li class="is-attention"><strong><?php esc_html_e( 'Error:', 'bismika' ); ?></strong> <?php echo esc_html( $l ); ?></li><?php endforeach; ?>
						</ul>
					<?php endforeach; ?>
				</details>
			<?php endif; ?>
			<?php
			/* 3.0.260: earlier runs, folded away. */
			$hist = (array) get_option( 'bismika_setup_history', array() );
			if ( $hist ) :
				?>
				<details class="ba-setup__history">
					<summary><?php echo esc_html( sprintf( /* translators: %d: runs */ _n( 'Earlier run (%d)', 'Earlier runs (%d)', count( $hist ), 'bismika' ), count( $hist ) ) ); ?></summary>
					<?php foreach ( $hist as $h ) : ?>
						<h3><?php echo esc_html( $h['time'] ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $h['time'] ) : '' ); ?></h3>
						<table class="ba-report"><tbody>
						<?php foreach ( (array) $h['rows'] as $row ) : ?>
							<tr><td><?php echo esc_html( $row[0] ); ?></td><td><?php echo esc_html( $row[1] ); ?></td><td><?php echo esc_html( $row[2] ); ?></td></tr>
						<?php endforeach; ?>
						</tbody></table>
					<?php endforeach; ?>
				</details>
			<?php endif; ?>
			<form method="post" class="ba-setup__actions">
				<?php wp_nonce_field( 'bismika_setup' ); ?>
				<?php if ( 'undone' === $state || '' === $state ) : ?>
					<input type="hidden" name="bismika_setup_action" value="run">
					<button type="submit" class="ba-btn-save"><?php esc_html_e( 'Run setup again', 'bismika' ); ?></button>
				<?php else : ?>
					<input type="hidden" name="bismika_setup_action" value="undo">
					<button type="submit" class="ba-btn-danger" onclick="return confirm('<?php echo esc_js( __( 'Undo every change the setup made? Pages, menus, tags and categories go back to how they were.', 'bismika' ) ); ?>');"><?php esc_html_e( 'Undo setup', 'bismika' ); ?></button>
				<?php endif; ?>
			</form>
		</div>
	</div>
	<?php
}

/* Theme Options, Advanced: revised articles the setup left alone, with a button to apply them anyway (3.0.52). */
add_action( 'admin_post_bismika_force_revisions', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'bismika_force_revisions' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'bismika' ) );
	}
	$n = Bismika_Setup::force_revisions();
	set_transient( 'bismika_forced_' . get_current_user_id(), $n, 60 );
	wp_safe_redirect( admin_url( 'themes.php?page=bismika-theme-options&tab=advanced' ) );
	exit;
} );

add_action( 'bismika_options_tab_top', function ( $tab ) {
	if ( 'advanced' !== $tab || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$forced = get_transient( 'bismika_forced_' . get_current_user_id() );
	if ( false !== $forced ) {
		delete_transient( 'bismika_forced_' . get_current_user_id() );
		/* translators: %d: articles */
		echo '<div class="ba-notice ba-notice-success" role="status"><p>' . esc_html( sprintf( _n( '%d article updated. The text it had before is kept in its revisions.', '%d articles updated. The text they had before is kept in their revisions.', (int) $forced, 'bismika' ), (int) $forced ) ) . '</p></div>';
	}
	$waiting = (array) get_option( Bismika_Setup::WAITING, array() );
	if ( ! $waiting ) {
		echo '<div class="ba-card-link"><div><strong>' . esc_html__( 'Revised articles', 'bismika' ) . '</strong><p>' . esc_html__( 'None waiting. Every revised article the theme ships has been applied or does not exist on this site.', 'bismika' ) . '</p></div></div>';
		return;
	}
	$url     = wp_nonce_url( admin_url( 'admin-post.php?action=bismika_force_revisions' ), 'bismika_force_revisions' );
	$confirm = __( 'Replace these articles with the theme’s revised text? Anything changed on the site since the export is overwritten; the old text stays in each article’s revisions.', 'bismika' );
	echo '<div class="ba-card-link"><div><strong>' . esc_html__( 'Revised articles waiting', 'bismika' ) . '</strong><p>' . esc_html__( 'The theme left these alone because their text or modified time was not what the revision expected:', 'bismika' ) . ' ' . esc_html( implode( '; ', $waiting ) ) . '.</p></div>';
	echo '<a class="ba-btn-ghost" href="' . esc_url( $url ) . '" onclick="return confirm(' . esc_attr( wp_json_encode( $confirm ) ) . ');">' . esc_html__( 'Force update', 'bismika' ) . '</a></div>';
} );

/* One-time notice after the setup ran. */
add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'bismika_setup_seen' ) || BISMIKA_SETUP_VERSION !== get_option( 'bismika_setup_state' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'appearance_page_bismika-site-setup' === $screen->id ) {
		return;
	}
	echo '<div class="notice notice-success"><p>' . esc_html__( 'Bismika Allahuma 3.0 has reorganised the site: reader guides, menus, categories and articles.', 'bismika' ) . ' <a href="' . esc_url( admin_url( 'themes.php?page=bismika-site-setup' ) ) . '">' . esc_html__( 'See what changed, or undo it', 'bismika' ) . '</a></p></div>';
} );

/* 3.0.262: the site log as a Markdown file. */
add_action( 'admin_post_bismika_site_log', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '', 403 );
	}
	check_admin_referer( 'bismika_site_log' );
	nocache_headers();
	header( 'Content-Type: text/markdown; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="site-log.md"' );
	echo Bismika_Setup::site_log_md(); // phpcs:ignore WordPress.Security.EscapeOutput -- a Markdown download
	exit;
} );
