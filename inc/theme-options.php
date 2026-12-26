<?php
/**
 * inc/theme-options.php: Appearance, Theme Options.
 *
 * One schema (bismika_option_fields()) drives the defaults, the sanitizing
 * save handler and the tabbed screen, so a new option is one array entry.
 * Values are theme mods, read with bismika_opt(). Keys from 2.x are kept,
 * so settings carry over when 3.0.0 replaces 2.16.0 in the same folder.
 *
 * Tabs: General, Homepage, Colours and Type, Social, Articles, Authors,
 * Footnotes, Citations, Videos, Contact, Ads, Notice Pages, Advanced.
 * Site Setup (first-visit reorganisation and Undo) has its own screen.
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   3.0.0 Schema-driven; Colours and Type tab replaces the Customizer.
 */

defined( 'ABSPATH' ) || exit;

/** Tabs, in order. */
function bismika_option_tabs() {
	return array(
		'general'  => __( 'General', 'bismika' ),
		'homepage' => __( 'Homepage', 'bismika' ),
		'colours'  => __( 'Colours & Type', 'bismika' ),
		'social'   => __( 'Social', 'bismika' ),
		'single'    => __( 'Articles', 'bismika' ),
		'authors'   => __( 'Authors', 'bismika' ),
		'footnotes' => __( 'Footnotes', 'bismika' ),
		'citations' => __( 'Citations', 'bismika' ),
		'videos'    => __( 'Videos', 'bismika' ),
		'contact'   => __( 'Contact', 'bismika' ),
		'ads'       => __( 'Ads', 'bismika' ),
		'notices'   => __( 'Notice Pages', 'bismika' ),
		'languages' => __( 'Languages', 'bismika' ),
		'privacy'   => __( 'Privacy', 'bismika' ),
		'signin'    => __( 'Sign-in', 'bismika' ),
		'advanced' => __( 'Advanced', 'bismika' ),
	);
}

/**
 * Every option: key => [ tab, group, type, label, default, hint, args ].
 * Types: text, url, html, textarea, number, checkbox, select, color, category, code.
 *
 * @return array<string, array>
 */
/** Signs offered for the closing mark (Articles tab). @since 3.0.1 */
function bismika_mark_symbols() {
	return array(
		'∎' => __( '∎ Solid square (tombstone)', 'bismika' ),
		'■' => __( '■ Black square', 'bismika' ),
		'◆' => __( '◆ Black diamond', 'bismika' ),
		'●' => __( '● Black circle', 'bismika' ),
		'۞' => __( '۞ Rub el Hizb', 'bismika' ),
		'❧' => __( '❧ Floral heart', 'bismika' ),
		'☙' => __( '☙ Reversed floral heart', 'bismika' ),
		'✦' => __( '✦ Four-pointed star', 'bismika' ),
		'§'  => __( '§ Section sign', 'bismika' ),
		'custom' => __( 'My own sign (below)', 'bismika' ),
	);
}

/**
 * Networks the share menu offers (3.0.93): key => label. Theme Options,
 * Articles, Reading, "Share networks" switches each one.
 */
function bismika_share_networks() {
	return array(
		'x'         => 'X',
		'facebook'  => 'Facebook',
		'whatsapp'  => 'WhatsApp',
		'telegram'  => 'Telegram',
		'linkedin'  => 'LinkedIn',
		'reddit'    => 'Reddit',
		'bluesky'   => 'Bluesky',
		'threads'   => 'Threads',
		'pinterest' => 'Pinterest',
		'tumblr'    => 'Tumblr',
		'line'      => 'LINE',
		'email'     => __( 'Email', 'bismika' ),
	);
}

/** Looks for the abstract box (Articles tab; inc/abstract/abstract.php). @since 3.0.1 */
function bismika_abstract_styles() {
	return array(
		'summary' => __( 'Panel: soft tint, rounded, no frame', 'bismika' ),
		'card'    => __( 'Card: raised, like the site’s cards', 'bismika' ),
		'ruled'   => __( 'Ruled: accent bar, rule under the title', 'bismika' ),
	);
}

function bismika_option_fields() {
	static $fields = null;
	if ( null !== $fields ) {
		return $fields;
	}
	$f = array();

	/* General */
	$f['bismika_support_url']        = array( 'general', __( 'Masthead and footer', 'bismika' ), 'url', __( 'DONATE button link', 'bismika' ), 'https://www.paypal.com/paypalme/menj', __( 'Leave empty to hide the DONATE buttons.', 'bismika' ) );
	$f['bismika_masthead_more']      = array( 'general', __( 'Masthead and footer', 'bismika' ), 'checkbox', __( 'Show CONTRIBUTE and CONTACT below DONATE', 'bismika' ), 1, __( 'Stacked in the masthead on wide screens, side by side in the menu bar on smaller ones.', 'bismika' ) );
	$f['bismika_contribute_url']     = array( 'general', __( 'Masthead and footer', 'bismika' ), 'url', __( 'CONTRIBUTE button link', 'bismika' ), '', __( 'Leave empty to use the Contribute and Donate page. CONTACT uses the “Write to the Editor” link below.', 'bismika' ) );
	$f['bismika_seasonal_icon']      = array( 'general', __( 'Masthead and footer', 'bismika' ), 'select', __( 'Seasonal icon beside the site name', 'bismika' ), '', '', array( '' => __( 'None', 'bismika' ), 'ramadan' => __( 'Ramadan lantern', 'bismika' ), 'eid-fitri' => __( 'Eid al-Fitr', 'bismika' ), 'hijri' => __( 'Hijri New Year', 'bismika' ) ) );
	$f['bismika_footer_description'] = array( 'general', __( 'Masthead and footer', 'bismika' ), 'html', __( 'Footer: About text', 'bismika' ), '<strong>Bismika Allahuma: Muslim Responses to Anti-Islam Polemics</strong> is dedicated to Muslim apologetics and responses to Christian missionary efforts. We address common misrepresentations of Islam through scholarly analysis and well-reasoned arguments. We respond to attacks on Islam by figures such as David Wood, Sam Shamoun, Nabeel Qureshi, Robert Spencer and Charlie Kirk, along with anti-Islamic platforms like Answering Islam, Ali Sina and Jihad Watch.', '' );
	$f['bismika_copyright']          = array( 'general', __( 'Masthead and footer', 'bismika' ), 'html', __( 'Footer: copyright line', 'bismika' ), '&copy; Muslim Responses to Anti-Islam Polemics, all rights reserved.', '' );
	$f['bismika_editor_name']        = array( 'general', __( 'The editor', 'bismika' ), 'text', __( 'Editor’s name', 'bismika' ), 'Mohd Elfie Nieshaem Juferi', __( 'Shown on the home page editor card.', 'bismika' ) );
	$gp = __( 'Google preferred source', 'bismika' );
	$f['bismika_gps_on']      = array( 'general', $gp, 'checkbox', __( 'Invite readers to add the site as a preferred source on Google', 'bismika' ), 1, __( 'Readers who choose the site see more of its articles in Google’s Top Stories, AI Mode and AI Overviews. The site must be listed in Google’s source preferences tool: search for it at google.com/preferences/source.', 'bismika' ) );
	$f['bismika_gps_share']   = array( 'general', $gp, 'checkbox', __( 'In the share bar under each article’s title (Google’s G and “Google”)', 'bismika' ), 1, '' );
	$f['bismika_gps_article'] = array( 'general', $gp, 'checkbox', __( 'After each article', 'bismika' ), 1, '' );
	$f['bismika_gps_home']    = array( 'general', $gp, 'checkbox', __( 'In the home page’s Never Miss a Response section', 'bismika' ), 1, '' );
	$f['bismika_gps_theme']   = array( 'general', $gp, 'select', __( 'Google’s dialog', 'bismika' ), 'light', __( 'Google’s library loads only when a reader points at or focuses the button.', 'bismika' ), array( 'light' => __( 'Light', 'bismika' ), 'dark' => __( 'Dark', 'bismika' ) ) );
	$f['bismika_parallax']           = array( 'general', __( 'Motion', 'bismika' ), 'select', __( 'Parallax on large pictures', 'bismika' ), 'strong', __( 'As the page scrolls, the Opinions feature photo and each article’s own picture move more slowly than the page. Never for readers who ask their device for reduced motion.', 'bismika' ), array( 'strong' => __( 'Strong', 'bismika' ), 'gentle' => __( 'Gentle', 'bismika' ), 'off' => __( 'Off', 'bismika' ) ) );
	$f['bismika_vitals_on']          = array( 'general', __( 'Web Vitals', 'bismika' ), 'checkbox', __( 'Measure page speed on real visits', 'bismika' ), 1, __( 'The report is under Appearance, Web Vitals.', 'bismika' ) );
	$f['bismika_vitals_ga']          = array( 'general', __( 'Web Vitals', 'bismika' ), 'checkbox', __( 'Also send the figures to Google Analytics', 'bismika' ), 1, __( 'Needs Analytics set up on the site.', 'bismika' ) );
	$f['bismika_endmark_icon']       = array( 'general', __( 'Site icon', 'bismika' ), 'checkbox', __( 'Use the endmark as the site icon', 'bismika' ), 1, __( 'The Bismika seal that closes every article becomes the browser-tab icon and the phone home-screen icon (set by Site Setup). Switch off to keep an icon chosen under Appearance, Customise, Site Identity.', 'bismika' ) );
	$f['bismika_editor_site']        = array( 'general', __( 'The editor', 'bismika' ), 'url', __( 'Editor’s website', 'bismika' ), 'https://themuslimapologist.online', __( 'The Muslim Apologist. Linked from the home page and named in the structured data.', 'bismika' ) );
	$f['bismika_editor_text']        = array( 'general', __( 'The editor', 'bismika' ), 'textarea', __( 'Editor card text', 'bismika' ), "Bismika Allahuma is not one person's project: it is open to every Muslim who can answer a claim against Islam. Met a claim we have not answered, or written a response of your own? Send it in, and it is published under your name.", '' );
	$f['bismika_contact_url']        = array( 'general', __( 'The editor', 'bismika' ), 'url', __( '“Write to the Editor” link', 'bismika' ), '', __( 'Leave empty to use the Contact page.', 'bismika' ) );
	$f['bismika_founded_year']       = array( 'general', __( 'The editor', 'bismika' ), 'number', __( 'Year of the first response', 'bismika' ), 2003, __( 'Given to search engines only (structured data); not shown on the site.', 'bismika' ), array( 1990, 2100 ) );

	/* Homepage */
	$f['bismika_count_opinions']   = array( 'homepage', __( 'How many articles', 'bismika' ), 'number', __( 'Opinions: cards beside the hero', 'bismika' ), 3, '', array( 1, 6 ) );
	$f['bismika_count_polemics']   = array( 'homepage', __( 'How many articles', 'bismika' ), 'number', __( 'Polemics: numbered list', 'bismika' ), 5, '', array( 3, 10 ) );
	$f['bismika_count_latest']     = array( 'homepage', __( 'How many articles', 'bismika' ), 'number', __( 'The Latest: cards', 'bismika' ), 6, __( 'Use a multiple of three for full rows.', 'bismika' ), array( 3, 12 ) );
	$f['bismika_count_picks']      = array( 'homepage', __( 'How many articles', 'bismika' ), 'number', __( 'Editor’s Picks: sticky posts shown', 'bismika' ), 6, __( 'Stick a post (Quick Edit, “Make this post sticky”) to add it to the picks.', 'bismika' ), array( 3, 9 ) );
	$f['bismika_topic_row_count']  = array( 'homepage', __( 'How many articles', 'bismika' ), 'number', __( 'Topic Index: headlines per subject', 'bismika' ), 3, '', array( 2, 6 ) );
	$f['bismika_trending_count']   = array( 'homepage', __( 'How many articles', 'bismika' ), 'number', __( 'Trending topics: tags shown', 'bismika' ), 13, '', array( 5, 30 ) );
	$f['bismika_trending_hide']    = array( 'homepage', __( 'How many articles', 'bismika' ), 'text', __( 'Trending topics: tags to leave out', 'bismika' ), 'Sam Shamoun', __( 'Tag names or slugs, separated by commas. The row shows only as many tags as fit on one line.', 'bismika' ) );
	$f['bismika_excerpt_chars']    = array( 'homepage', __( 'How many articles', 'bismika' ), 'number', __( 'Excerpt length (characters)', 'bismika' ), 150, __( 'At most 150 characters on every card, cut at a whole word, including the “Read on” link that ends it.', 'bismika' ), array( 80, 150 ) );
	foreach ( bismika_sections() as $key => $section ) {
		$f[ 'bismika_cat_' . $key ] = array( 'homepage', __( 'Subjects', 'bismika' ), 'category', $section[1], 0, '' );
	}
	foreach ( array( 'opinions', 'polemics', 'latest', 'picks', 'topics', 'islam', 'christianity', 'history', 'bible', 'muhammad', 'quran', 'hadith', 'jesus' ) as $key ) {
		$f[ 'bismika_title_' . $key ] = array( 'homepage', __( 'Section titles', 'bismika' ), 'text', bismika_section_title_default( $key ), '', '' );
	}
	$f['bismika_desc_opinions'] = array( 'homepage', __( 'Section descriptions', 'bismika' ), 'text', __( 'Opinions | Editorial', 'bismika' ), 'Commentary on the news and on what is said about Islam and Muslims.', '' );
	$f['bismika_desc_latest']   = array( 'homepage', __( 'Section descriptions', 'bismika' ), 'text', __( 'The Latest', 'bismika' ), 'Every new response, newest first, across all eight subjects.', '' );
	$f['bismika_desc_picks']    = array( 'homepage', __( 'Section descriptions', 'bismika' ), 'text', __( 'Editor’s Picks', 'bismika' ), 'Chosen by the editor: the responses every new reader should know.', '' );
	$f['bismika_picks_pool']    = array( 'homepage', __( 'Section descriptions', 'bismika' ), 'select', __( 'Editor’s Picks: draw from', 'bismika' ), 'sticky_start', __( 'Articles already shown higher on the home page are left out.', 'bismika' ), array( 'sticky_start' => __( 'Sticky posts and the Start here articles', 'bismika' ), 'sticky' => __( 'Sticky posts only', 'bismika' ) ) );
	$f['bismika_picks_order']   = array( 'homepage', __( 'Section descriptions', 'bismika' ), 'select', __( 'Editor’s Picks: order', 'bismika' ), 'random', __( 'Random shows a different selection on each visit (with a page cache, on each refresh of the cache).', 'bismika' ), array( 'random' => __( 'Random', 'bismika' ), 'newest' => __( 'Newest first', 'bismika' ) ) );
	$f['bismika_picks_url']     = array( 'homepage', __( 'Section descriptions', 'bismika' ), 'url', __( '“About the picks” link', 'bismika' ), '', __( 'Leave empty to hide the pill.', 'bismika' ) );
	$f['bismika_book_on']       = array( 'homepage', __( 'Book panel', 'bismika' ), 'checkbox', __( 'Show the book panel beside the search panel', 'bismika' ), 1, '' );
	$f['bismika_book_title']    = array( 'homepage', __( 'Book panel', 'bismika' ), 'text', __( 'Title', 'bismika' ), 'Paulus: Perosak Risalah al-Masih', '' );
	$f['bismika_book_subtitle'] = array( 'homepage', __( 'Book panel', 'bismika' ), 'text', __( 'Subtitle', 'bismika' ), 'Sejarah Bagaimana Ajaran Kristian Dicipta Sepenuhnya', '' );
	$f['bismika_book_details']  = array( 'homepage', __( 'Book panel', 'bismika' ), 'text', __( 'Details', 'bismika' ), 'Paperback, xxvi + 195 pages. Langgam Fikir, second printing, October 2025. ISBN 978-629-96135-0-3.', '' );
	$f['bismika_book_price']    = array( 'homepage', __( 'Book panel', 'bismika' ), 'text', __( 'Price', 'bismika' ), 'RM 45.00', '' );
	$f['bismika_book_url']      = array( 'homepage', __( 'Book panel', 'bismika' ), 'url', __( '“Order the Book” link', 'bismika' ), 'https://langgamfikir.my/publications/paulus-perosak-risalah-al-masih/', '' );
	$f['bismika_book_link2_label'] = array( 'homepage', __( 'Book panel', 'bismika' ), 'text', __( 'Second button label', 'bismika' ), 'Apostle of Doom', '' );
	$f['bismika_book_link2_url']   = array( 'homepage', __( 'Book panel', 'bismika' ), 'url', __( 'Second button link', 'bismika' ), 'https://apostleofdoom.org', __( 'Leave empty to hide the second button.', 'bismika' ) );
	$f['bismika_book_cover']       = array( 'homepage', __( 'Book panel', 'bismika' ), 'url', __( 'Cover image URL', 'bismika' ), '', __( 'Leave empty to use the cover bundled with the theme.', 'bismika' ) );

	/* Colours and type */
	$schemes = array();
	foreach ( bismika_colour_schemes() as $slug => $scheme ) {
		$schemes[ $slug ] = $scheme['label'];
	}
	$f['bismika_color_scheme']      = array( 'colours', __( 'Colour scheme', 'bismika' ), 'scheme', __( 'Scheme', 'bismika' ), 'classic', __( 'Every block, panel and button follows the scheme. Choose Custom to set the colours yourself.', 'bismika' ), $schemes );
	$f['bismika_color_primary']     = array( 'colours', __( 'Custom colours', 'bismika' ), 'color', __( 'Accent', 'bismika' ), '#4267b2', '' );
	$f['bismika_color_dark']        = array( 'colours', __( 'Custom colours', 'bismika' ), 'color', __( 'Navy (headings, dark panels)', 'bismika' ), '#15274c', '' );
	$f['bismika_color_light_bg']    = array( 'colours', __( 'Custom colours', 'bismika' ), 'color', __( 'Light band', 'bismika' ), '#f0f3f9', '' );
	$f['bismika_color_text']        = array( 'colours', __( 'Custom colours', 'bismika' ), 'color', __( 'Muted text', 'bismika' ), '#4a5570', '' );
	$f['bismika_color_donate']      = array( 'colours', __( 'Custom colours', 'bismika' ), 'color', __( 'DONATE button', 'bismika' ), '#c62828', '' );
	$f['bismika_color_contribute']  = array( 'colours', __( 'Masthead buttons', 'bismika' ), 'color', __( 'CONTRIBUTE button', 'bismika' ), '#2e7d32', __( 'DONATE takes the scheme’s red (or the custom one above).', 'bismika' ) );
	$f['bismika_color_contact']     = array( 'colours', __( 'Masthead buttons', 'bismika' ), 'color', __( 'CONTACT button', 'bismika' ), '#1565c0', '' );
	$f['bismika_body_font_size']    = array( 'colours', __( 'Type', 'bismika' ), 'number', __( 'Body text size (px)', 'bismika' ), 18, '', array( 15, 22 ) );
	$f['bismika_article_font_size'] = array( 'colours', __( 'Type', 'bismika' ), 'number', __( 'Article text size (px)', 'bismika' ), 20, '', array( 16, 24 ) );

	/* Social */
	$networks = array(
		'youtube'   => 'YouTube',
		'telegram'  => 'Telegram',
		'whatsapp'  => 'WhatsApp',
		'reddit'    => 'Reddit',
		'linkedin'  => 'LinkedIn',
		'facebook'  => 'Facebook',
		'twitter'   => 'X (Twitter)',
		'threads'   => 'Threads',
		'mastodon'  => 'Mastodon',
		'pinterest' => 'Pinterest',
		'instagram' => 'Instagram',
		'tiktok'    => 'TikTok',
		'bluesky'   => 'Bluesky',
		'substack'  => 'Substack',
		'medium'    => 'Medium',
		'discord'   => 'Discord',
		'spotify'   => 'Spotify',
		'soundcloud' => 'SoundCloud',
		'academia'  => 'Academia.edu',
	);
	foreach ( $networks as $key => $label ) {
		$f[ 'bismika_social_' . $key ] = array( 'social', __( 'Profiles', 'bismika' ), 'url', $label, 'youtube' === $key ? 'https://www.youtube.com/c/TheMuslimApologist' : '', '' );
	}

	/* Articles */
	$f['bismika_tags_max']           = array( 'single', __( 'After the article', 'bismika' ), 'number', __( 'Tags shown under an article, at most', 'bismika' ), 8, __( 'The most used of its tags, in alphabetical order. The article keeps all its tags.', 'bismika' ), array( 1, 30 ) );
	$f['bismika_show_related']       = array( 'single', __( 'After the article', 'bismika' ), 'checkbox', __( 'Show Latest Articles after each article', 'bismika' ), 1, '' );
	$f['bismika_related_count']      = array( 'single', __( 'After the article', 'bismika' ), 'number', __( 'Latest Articles: how many', 'bismika' ), 3, '', array( 2, 6 ) );
	$f['bismika_share_end']          = array( 'single', __( 'After the article', 'bismika' ), 'checkbox', __( 'Share links again at the end of the article', 'bismika' ), 1, __( '“Share this response”, above the tags: the same links and menu as the header.', 'bismika' ) );
	$f['bismika_related_inline']     = array( 'single', __( 'After the article', 'bismika' ), 'checkbox', __( 'A “Related” link inside the text', 'bismika' ), 1, __( 'One article on the same ground (most tags shared, else the same subject), set between two plain paragraphs, never beside a verse, hadith, quotation or ad.', 'bismika' ) );
	$f['bismika_related_inline_after'] = array( 'single', __( 'After the article', 'bismika' ), 'number', __( '“Related” link: after paragraph', 'bismika' ), 6, __( 'Moves on to the next plain paragraph where needed; left out of articles too short to carry it.', 'bismika' ), array( 2, 20 ) );
	$f['bismika_show_post_nav']      = array( 'single', __( 'After the article', 'bismika' ), 'checkbox', __( 'Show the “Next in {subject}” panel', 'bismika' ), 1, '' );
	$f['bismika_comment_policy_url'] = array( 'single', __( 'Discussion', 'bismika' ), 'url', __( 'Comment policy link', 'bismika' ), '', __( 'Leave empty to hide the link.', 'bismika' ) );
	$f['bismika_comment_note']       = array( 'single', __( 'Discussion', 'bismika' ), 'textarea', __( '“Before you comment” note', 'bismika' ), 'Keep to the argument of the article and cite your sources where you can. Comments that contain links wait for approval, and abusive comments are not published.', '' );

	/* Articles: text alignment */
	$ta = __( 'Text alignment', 'bismika' );
	$f['bismika_justify_on']           = array( 'single', $ta, 'checkbox', __( 'Justify article text', 'bismika' ), 1, __( 'Paragraphs and list items line up on both edges; the last line of each paragraph stays ragged. Quotations, captions, tables and Arabic keep their own alignment.', 'bismika' ) );
	$f['bismika_justify_scope']        = array( 'single', $ta, 'select', __( 'Where', 'bismika' ), 'articles', '', array( 'articles' => __( 'Articles only', 'bismika' ), 'site' => __( 'Articles and pages', 'bismika' ) ) );
	$f['bismika_justify_hyphens']      = array( 'single', $ta, 'checkbox', __( 'Hyphenate long words', 'bismika' ), 1, __( 'Keeps the spacing between words even.', 'bismika' ) );
	$f['bismika_justify_desktop_only'] = array( 'single', $ta, 'checkbox', __( 'Justify on tablets and desktops only', 'bismika' ), 0, __( 'Narrow phone columns stay left-aligned.', 'bismika' ) );
	$f['bismika_justify_broad']        = array( 'single', $ta, 'checkbox', __( 'Also justify text in other article layouts', 'bismika' ), 0, __( 'For content built outside the block editor.', 'bismika' ) );
	$f['bismika_justify_exclude']      = array( 'single', $ta, 'selectors', __( 'Leave these alone (CSS selectors)', 'bismika' ), '', __( 'Comma-separated, for example .my-notice, .wp-block-verse', 'bismika' ) );

	/* Articles: table of contents (WP TOC, built in; needs PHP 8.4) */
	$toc = __( 'Table of contents', 'bismika' );
	$f['bismika_toc_on']          = array( 'single', $toc, 'checkbox', __( 'Add a table of contents to long articles', 'bismika' ), 1, __( 'Built from the article’s headings, with a link to each section. A [toc] or [wp_toc] in an article puts it there instead. Needs PHP 8.4 or later.', 'bismika' ) );
	$f['bismika_toc_min']         = array( 'single', $toc, 'number', __( 'Only when an article has at least this many headings', 'bismika' ), 3, '', array( 2, 20 ) );
	$f['bismika_toc_position']    = array( 'single', $toc, 'select', __( 'Position', 'bismika' ), 'before_first_heading', '', array( 'before_first_heading' => __( 'Before the first heading', 'bismika' ), 'after_first_paragraph' => __( 'After the first paragraph', 'bismika' ), 'top' => __( 'At the top of the article', 'bismika' ) ) );
	$f['bismika_toc_title']       = array( 'single', $toc, 'text', __( 'Title', 'bismika' ), 'Contents', '' );
	$f['bismika_toc_levels']      = array( 'single', $toc, 'select', __( 'Headings listed', 'bismika' ), 'h2,h3', '', array( 'h2,h3' => __( 'Sections and subsections', 'bismika' ), 'h2' => __( 'Sections only', 'bismika' ) ) );
	$f['bismika_toc_collapsible'] = array( 'single', $toc, 'checkbox', __( 'Readers can fold it away', 'bismika' ), 0, '' );
	$f['bismika_toc_skip_faq']    = array( 'single', $toc, 'checkbox', __( 'Leave FAQ sections out of the contents', 'bismika' ), 1, __( 'The “FAQs” or “Frequently Asked Questions” heading and the questions under it (Rank Math’s and Yoast’s FAQ blocks included) are left out of the table, beside the text too.', 'bismika' ) );

	$rd = __( 'Reading', 'bismika' );
	$f['bismika_reading_column']    = array( 'single', $rd, 'checkbox', __( 'Set the article text in a reading column', 'bismika' ), 1, __( 'About 760 pixels wide, the measure of a printed page. Off: the text runs the full width of the page.', 'bismika' ) );
	$f['bismika_toc_rail']          = array( 'single', $rd, 'checkbox', __( 'Show the table of contents beside the text on wide screens', 'bismika' ), 1, __( 'It stays in view while reading and marks the section being read. Phones and tablets keep it in the text.', 'bismika' ) );
	$f['bismika_rail_fill']         = array( 'single', $rd, 'checkbox', __( 'Text fills the width of the page', 'bismika' ), 1, __( 'Articles run to the right edge, level with the bar above them, beside the contents or without them; pages run the full width; a video’s notes run the width of the video. Off: articles keep the 760-pixel reading column, pages 1040 pixels and video notes 820.', 'bismika' ) );
	$f['bismika_title_split']       = array( 'single', $rd, 'checkbox', __( 'Set the part of a title after a colon as a subtitle', 'bismika' ), 1, __( '“Title: Subtitle” shows the subtitle on its own line, in a lighter face, under the article title.', 'bismika' ) );
	$f['bismika_title_split_cards'] = array( 'single', $rd, 'checkbox', __( 'Do the same on article cards', 'bismika' ), 1, __( 'Cards on the home page, in archives and in search results.', 'bismika' ) );
	$f['bismika_share_on']          = array( 'single', $rd, 'checkbox', __( 'Share links in the article header', 'bismika' ), 1, __( 'Copy link and the four networks most used (X, Facebook, WhatsApp, Telegram) in the row; “More” opens every network below, print and the device’s own share sheet. Plain links: no third-party scripts or tracking.', 'bismika' ) );
	$f['bismika_share_networks']    = array( 'single', $rd, 'multicheck', __( 'Share networks', 'bismika' ), array_keys( bismika_share_networks() ), __( 'Icons from the Minimalist Social Icons Pack. Pinterest takes the featured image.', 'bismika' ), bismika_share_networks() );
	$f['bismika_dropcap_style']     = array( 'single', $rd, 'select', __( 'Large first letter', 'bismika' ), 'star', __( 'The eight-point star is the one on the Kapitan Keling minaret base, used across the site’s rules and bands.', 'bismika' ), array( 'star' => __( 'In a gold eight-point star', 'bismika' ), 'diamond' => __( 'In a diamond', 'bismika' ), 'plain' => __( 'Plain', 'bismika' ) ) );
	$f['bismika_honorific_repeat']  = array( 'single', $rd, 'select', __( 'Salutations after names', 'bismika' ), 'first', __( 'ﷺ and the other salutations stay in the text as written; this decides how often they are shown in an article.', 'bismika' ), array( 'first' => __( 'At the first mention of each person in the article', 'bismika' ), 'section' => __( 'At the first mention in each section', 'bismika' ), 'every' => __( 'At every mention', 'bismika' ) ) );
	$f['bismika_dropcap'] = array( 'single', __( 'Discussion', 'bismika' ), 'checkbox', __( 'Large first letter on the first paragraph', 'bismika' ), 1, __( 'Goes on the article’s first paragraph of prose; a note at the top (in italics, or starting NB, Note or Editor’s note) is passed over.', 'bismika' ) );

	/* Articles: abstract box (3.0.1) */
	$ab = __( 'Abstract box', 'bismika' );
	$f['bismika_abstract_on']           = array( 'single', $ab, 'checkbox', __( 'Show abstract boxes', 'bismika' ), 1, __( 'The Abstract block, or [abstract]…[/abstract], draws a boxed summary. Off: the summary shows as plain text.', 'bismika' ) );
	$f['bismika_abstract_style']        = array( 'single', $ab, 'select', __( 'Look', 'bismika' ), 'summary', __( 'Each box can choose its own.', 'bismika' ), bismika_abstract_styles() );
	$f['bismika_abstract_title']        = array( 'single', $ab, 'text', __( 'Title', 'bismika' ), 'Abstract', '' );
	$f['bismika_abstract_words']        = array( 'single', $ab, 'number', __( 'Most words in an abstract', 'bismika' ), 100, __( 'An abstract is one paragraph. The editor counts the words and will not save an article whose abstract runs over.', 'bismika' ), array( 40, 200 ) );
	$f['bismika_abstract_hover']        = array( 'single', $ab, 'checkbox', __( 'Lift the box when the pointer is over it', 'bismika' ), 1, '' );
	$f['bismika_abstract_radius']       = array( 'single', $ab, 'number', __( 'Corner radius (px)', 'bismika' ), 12, '', array( 0, 40 ) );
	$f['bismika_abstract_schema']       = array( 'single', $ab, 'checkbox', __( 'Give search engines the abstract', 'bismika' ), 1, __( 'Adds the text as the article’s "abstract" in its structured data; with Rank Math, to Rank Math’s article.', 'bismika' ) );

	/* Authors (3.0.1) */
	$au = __( 'Writers’ names', 'bismika' );
	$f['bismika_authors_on']      = array( 'authors', $au, 'checkbox', __( 'Name the writer from each article’s Writer field', 'bismika' ), 1, __( 'Articles are posted from one account; the Writer field (in the editor sidebar) names who wrote each. Off: bylines show the account’s name.', 'bismika' ) );
	$f['bismika_authors_default'] = array( 'authors', $au, 'text', __( 'Writer for articles with none named', 'bismika' ), '', __( 'Empty: the account’s name.', 'bismika' ) );
	$f['bismika_authors_types']   = array( 'authors', $au, 'posttypes', __( 'Content with a Writer field', 'bismika' ), array( 'post' ), '' );
	$f['bismika_authors_join']    = array( 'authors', $au, 'select', __( 'Two or more writers', 'bismika' ), 'natural', __( 'Separate the names with commas in the Writer field.', 'bismika' ), array( 'natural' => __( 'A, B and C', 'bismika' ), 'comma' => __( 'A, B, C', 'bismika' ), 'ampersand' => __( 'A & B & C', 'bismika' ) ) );
	$f['bismika_authors_where']   = array( 'authors', $au, 'select', __( 'Where the Writer field is used', 'bismika' ), 'all', '', array( 'all' => __( 'Everywhere: articles, lists, the home page, feeds', 'bismika' ), 'singular' => __( 'On the article itself only', 'bismika' ) ) );
	$f['bismika_authors_schema']  = array( 'authors', $au, 'checkbox', __( 'Name the writer in search-engine data', 'bismika' ), 1, __( 'The article’s structured data (Rank Math’s too) names the writer, not the account.', 'bismika' ) );
	$f['bismika_authors_column']  = array( 'authors', $au, 'checkbox', __( 'Show a Writer column in the Posts list', 'bismika' ), 1, '' );

	/* Footnotes (3.0.1) */
	$fn  = __( 'Footnotes', 'bismika' );
	$fnl = __( 'The list of notes', 'bismika' );
	$fnm = __( 'Markers', 'bismika' );
	$f['bismika_fn_on']          = array( 'footnotes', $fn, 'checkbox', __( 'Turn notes into footnotes', 'bismika' ), 1, __( 'A note written {{like this}} or <footnote>like this</footnote> becomes a number in the text and an entry in the list of notes after the article.', 'bismika' ) );
	$f['bismika_fn_superscript'] = array( 'footnotes', $fn, 'checkbox', __( 'Raise the numbers', 'bismika' ), 1, __( 'Off: numbers sit on the line, in brackets.', 'bismika' ) );
	$f['bismika_fn_style']       = array( 'footnotes', $fn, 'select', __( 'Numbering', 'bismika' ), 'decimal', __( 'An article’s footnote_style field can choose its own.', 'bismika' ), array( 'decimal' => '1, 2, 3', 'lower-roman' => 'i, ii, iii', 'lower-alpha' => 'a, b, c', 'symbol' => '*, †, ‡' ) );
	$f['bismika_fn_tooltips']    = array( 'footnotes', $fn, 'checkbox', __( 'Open the note in a card at its number', 'bismika' ), 1, __( 'On a desktop hovering opens it, with its links; a click on the number goes to the note in the list on every screen. Off: no card.', 'bismika' ) );
	$f['bismika_fn_heading']     = array( 'footnotes', $fnl, 'text', __( 'Heading', 'bismika' ), 'Notes', __( 'Empty: no heading.', 'bismika' ) );
	$f['bismika_fn_backlink']    = array( 'footnotes', $fnl, 'text', __( 'Link back to the text', 'bismika' ), '⤶', __( 'Empty: no link back.', 'bismika' ) );
	$f['bismika_fn_brackets']    = array( 'footnotes', $fnl, 'checkbox', __( 'In square brackets', 'bismika' ), 1, '' );
	$f['bismika_fn_backlink_at'] = array( 'footnotes', $fnl, 'select', __( 'Where the link back goes', 'bismika' ), 'end', '', array( 'end' => __( 'After the note', 'bismika' ), 'start' => __( 'Before the note', 'bismika' ) ) );
	$f['bismika_fn_hide']        = array( 'footnotes', $fnl, 'multicheck', __( 'Leave notes out on', 'bismika' ), array( 'home', 'archive', 'search', 'feed', 'preview' ), __( 'Where articles show in full outside their own page.', 'bismika' ), array( 'home' => __( 'The home page', 'bismika' ), 'archive' => __( 'Subject, tag and date pages', 'bismika' ), 'search' => __( 'Search results', 'bismika' ), 'feed' => __( 'Feeds', 'bismika' ), 'preview' => __( 'Previews', 'bismika' ) ) );
	$f['bismika_fn_excluded']    = array( 'footnotes', $fnl, 'idlist', __( 'No footnotes on these post IDs', 'bismika' ), '', '' );
	$f['bismika_fn_open']        = array( 'footnotes', $fnm, 'text', __( 'A note opens with', 'bismika' ), '{{', __( 'The archive’s notes use {{ and }}. Changing these leaves notes written with the old markers as plain text.', 'bismika' ) );
	$f['bismika_fn_close']       = array( 'footnotes', $fnm, 'text', __( 'and closes with', 'bismika' ), '}}', '' );

	/* Articles: Wikipedia previews (3.0.1) */
	$lb = __( 'Pictures', 'bismika' );
	$f['bismika_lightbox_on']       = array( 'single', $lb, 'checkbox', __( 'Open pictures full size when pressed', 'bismika' ), 1, __( 'A picture in an article opens over the page with its caption; Esc, the close button or a press outside it returns to the article. Pictures that link to another page keep their link.', 'bismika' ) );
	$f['bismika_lightbox_browse']   = array( 'single', $lb, 'checkbox', __( 'Step through all the article’s pictures', 'bismika' ), 1, __( 'Arrows, the arrow keys and a swipe move to the next or previous picture.', 'bismika' ) );
	$f['bismika_lightbox_featured'] = array( 'single', $lb, 'checkbox', __( 'The picture at the head of the article opens too', 'bismika' ), 1, '' );
	$f['bismika_lightbox_min']      = array( 'single', $lb, 'number', __( 'Smallest picture that opens (pixels wide)', 'bismika' ), 200, __( 'Icons and badges narrower than this stay as they are.', 'bismika' ), array( 40, 1200 ) );
	$f['bismika_captions_alt']      = array( 'single', $lb, 'checkbox', __( 'Give pictures without a caption one', 'bismika' ), 1, __( 'From the Media Library caption, else the theme’s written captions, else the description (alt text) when it reads as a title. Descriptions written as search keywords are passed over.', 'bismika' ) );
	$f['bismika_lightbox_backdrop'] = array( 'single', $lb, 'select', __( 'Behind the picture', 'bismika' ), 'navy', '', array( 'navy' => __( 'The scheme’s dark colour', 'bismika' ), 'black' => __( 'Black', 'bismika' ), 'paper' => __( 'The page colour', 'bismika' ) ) );

	$wk = __( 'Wikipedia previews', 'bismika' );
	$f['bismika_wiki_on']         = array( 'single', $wk, 'checkbox', __( 'Preview Wikipedia articles in place', 'bismika' ), 1, __( 'Hovering over (or, on a phone, tapping) a link to Wikipedia shows the opening of the Wikipedia article and its picture, without leaving the page. Loads only on articles that have such a link.', 'bismika' ) );
	$f['bismika_wiki_detect']     = array( 'single', $wk, 'checkbox', __( 'Every link to Wikipedia opens a preview', 'bismika' ), 1, __( 'Off: only words marked with data-wikipedia-preview do.', 'bismika' ) );
	$f['bismika_wiki_post_types'] = array( 'single', $wk, 'posttypes', __( 'Content with previews', 'bismika' ), array( 'post', 'page' ), '' );
	$f['bismika_wiki_lang']       = array( 'single', $wk, 'text', __( 'Wikipedia language for marked words', 'bismika' ), 'en', __( 'A language code, for example en, ar or ms. Links keep the language of their own address.', 'bismika' ) );
	$f['bismika_wiki_scheme']     = array( 'single', $wk, 'select', __( 'Card colours', 'bismika' ), 'light', '', array( 'light' => __( 'Light, like the site', 'bismika' ), 'detect' => __( 'Follow the reader’s device', 'bismika' ), 'dark' => __( 'Dark', 'bismika' ) ) );
	$f['bismika_wiki_mark']       = array( 'single', $wk, 'select', __( 'How a link with a preview looks', 'bismika' ), 'dotted', '', array( 'dotted' => __( 'Dotted underline', 'bismika' ), 'plain' => __( 'Like any other link', 'bismika' ) ) );
	$f['bismika_wiki_excluded']   = array( 'single', $wk, 'idlist', __( 'Leave out these post IDs', 'bismika' ), '', __( 'Each article also has "No previews on this article" in the editor sidebar.', 'bismika' ) );

	/* Articles: closing mark */
	$cm = __( 'Closing mark', 'bismika' );
	$f['bismika_mark_on']            = array( 'single', $cm, 'checkbox', __( 'Close each article with a mark', 'bismika' ), 1, __( 'A small sign after the last word, as printed journals do. It sits ahead of the notes and stays out of lists, tables and quotations.', 'bismika' ) );
	$f['bismika_mark_post_types']    = array( 'single', $cm, 'posttypes', __( 'Content that gets the mark', 'bismika' ), array( 'post' ), '' );
	$f['bismika_mark_type']          = array( 'single', $cm, 'select', __( 'Mark', 'bismika' ), 'seal', __( 'The Bismika seal is drawn for this site: the B tile of the old tombstone, lettered like the emblem and held in its crescent.', 'bismika' ), array( 'seal' => __( 'The Bismika seal', 'bismika' ), 'symbol' => __( 'A sign', 'bismika' ), 'logo' => __( 'The site emblem', 'bismika' ), 'image' => __( 'An image of my own', 'bismika' ) ) );
	$f['bismika_mark_symbol']        = array( 'single', $cm, 'select', __( 'Sign', 'bismika' ), '∎', __( 'Used when Mark is "A sign".', 'bismika' ), bismika_mark_symbols() );
	$f['bismika_mark_custom']        = array( 'single', $cm, 'text', __( 'My own sign', 'bismika' ), '', __( 'One or two characters. Used when Sign is "My own sign".', 'bismika' ) );
	$f['bismika_mark_image']         = array( 'single', $cm, 'url', __( 'Image address', 'bismika' ), '', __( 'Used when Mark is "An image of my own". Copy the address from the Media Library.', 'bismika' ) );
	$f['bismika_mark_size']          = array( 'single', $cm, 'number', __( 'Image size (pixels)', 'bismika' ), 16, '', array( 8, 64 ) );
	$f['bismika_mark_colour']        = array( 'single', $cm, 'select', __( 'Colour', 'bismika' ), 'accent', __( 'Follows the colour scheme.', 'bismika' ), array( 'accent' => __( 'Accent', 'bismika' ), 'navy' => __( 'Deep', 'bismika' ), 'text' => __( 'Same as the text', 'bismika' ) ) );
	$f['bismika_mark_gap']           = array( 'single', $cm, 'text', __( 'Space before the mark', 'bismika' ), '.3em', __( 'In em, rem or px, for example .3em', 'bismika' ) );
	$f['bismika_mark_placement']     = array( 'single', $cm, 'select', __( 'Placement', 'bismika' ), 'last_paragraph', '', array( 'last_paragraph' => __( 'End of the last paragraph', 'bismika' ), 'before_notes' => __( 'Just before the notes', 'bismika' ), 'append' => __( 'After everything, notes included', 'bismika' ), 'selector' => __( 'Before an element I name', 'bismika' ) ) );
	$f['bismika_mark_selector']      = array( 'single', $cm, 'text', __( 'Element (one class or ID)', 'bismika' ), '', __( 'For example .article-end or #closing', 'bismika' ) );
	$f['bismika_mark_min_words']     = array( 'single', $cm, 'number', __( 'Only on articles longer than (words)', 'bismika' ), 0, __( '0 marks every article.', 'bismika' ), array( 0, 10000 ) );
	$f['bismika_mark_exclude_cats']  = array( 'single', $cm, 'idlist', __( 'Leave out these category IDs', 'bismika' ), '', '' );
	$f['bismika_mark_exclude_tags']  = array( 'single', $cm, 'idlist', __( 'Leave out these tag IDs', 'bismika' ), '', '' );
	$f['bismika_mark_excluded']      = array( 'single', $cm, 'idlist', __( 'Leave out these post IDs', 'bismika' ), '', __( 'Each article also has "Hide the closing mark" in the editor sidebar.', 'bismika' ) );
	$f['bismika_mark_hide_mobile']   = array( 'single', $cm, 'checkbox', __( 'Hide on phones', 'bismika' ), 0, '' );
	$f['bismika_mark_schema']        = array( 'single', $cm, 'checkbox', __( 'Describe the mark in structured data', 'bismika' ), 0, __( 'Rarely needed. Rank Math already describes the article.', 'bismika' ) );
	$f['bismika_mark_schema_type']   = array( 'single', $cm, 'select', __( 'Structured data type', 'bismika' ), 'WebPageElement', '', array( 'WebPageElement' => 'WebPageElement', 'CreativeWork' => 'CreativeWork' ) );

	/* Citations */
	$box = __( 'Citation box', 'bismika' );
	$f['bismika_cite_auto']       = array( 'citations', $box, 'checkbox', __( 'Add a citation box to every article automatically', 'bismika' ), 0, __( 'Off: the box appears only where an article has the [cite] shortcode or the Citation block.', 'bismika' ) );
	$f['bismika_cite_position']   = array( 'citations', $box, 'select', __( 'Position of the automatic box', 'bismika' ), 'bottom', '', array( 'bottom' => __( 'After the article', 'bismika' ), 'top' => __( 'Before the article', 'bismika' ) ) );
	$f['bismika_cite_toggle']     = array( 'citations', $box, 'checkbox', __( 'Let readers fold the box away', 'bismika' ), 1, '' );
	$f['bismika_cite_post_types'] = array( 'citations', $box, 'posttypes', __( 'Content that gets the automatic box', 'bismika' ), array( 'post' ), '' );
	$f['bismika_cite_excluded']   = array( 'citations', $box, 'idlist', __( 'Leave out these post IDs', 'bismika' ), '', __( 'Comma-separated, for example 12, 48, 305', 'bismika' ) );

	$fmt    = __( 'Styles and files', 'bismika' );
	$styles = array();
	$m      = function_exists( 'bismika_cite_get_format_metadata' ) ? bismika_cite_get_format_metadata() : array();
	foreach ( bismika_cite_style_keys() as $key ) {
		$styles[ $key ] = isset( $m[ $key ] ) ? $m[ $key ]['name'] . ' · ' . $m[ $key ]['full_name'] : strtoupper( $key );
	}
	$f['bismika_cite_formats']  = array( 'citations', $fmt, 'multicheck', __( 'Citation styles offered to readers', 'bismika' ), bismika_cite_style_keys(), __( 'At least one stays on: APA if every box is cleared.', 'bismika' ), $styles );
	$f['bismika_cite_switcher'] = array( 'citations', $fmt, 'select', __( 'How readers switch styles', 'bismika' ), 'dropdown', '', array( 'dropdown' => __( 'Drop-down list', 'bismika' ), 'tabs' => __( 'Tabs', 'bismika' ), 'buttons' => __( 'Buttons', 'bismika' ) ) );
	$f['bismika_cite_et_al']    = array( 'citations', $fmt, 'number', __( 'Shorten to “et al.” after this many authors', 'bismika' ), 3, '', array( 1, 999 ) );
	$f['bismika_cite_exports']  = array( 'citations', $fmt, 'multicheck', __( 'Files readers can download', 'bismika' ), array_keys( bismika_cite_export_labels() ), __( 'At least one stays on: BibTeX if every box is cleared.', 'bismika' ), bismika_cite_export_labels() );

	$look = __( 'Look', 'bismika' );
	$f['bismika_cite_box_style'] = array( 'citations', $look, 'select', __( 'Box style', 'bismika' ), 'classic', '', array( 'classic' => __( 'Classic: accent bar and tinted header', 'bismika' ), 'academic' => __( 'Academic: ruled, journal look', 'bismika' ), 'minimal' => __( 'Minimal: text and a hairline', 'bismika' ) ) );
	$f['bismika_cite_sharp']     = array( 'citations', $look, 'checkbox', __( 'Square corners', 'bismika' ), 0, __( 'Off: the box takes the rounded panel corners used across the site.', 'bismika' ) );
	$f['bismika_cite_scheme']    = array( 'citations', $look, 'select', __( 'Colour mode', 'bismika' ), 'light', __( 'Light matches the site. Auto follows the reader’s device setting.', 'bismika' ), array( 'light' => __( 'Light', 'bismika' ), 'auto' => __( 'Auto', 'bismika' ), 'dark' => __( 'Dark', 'bismika' ) ) );

	$seo = __( 'Search engines', 'bismika' );
	$f['bismika_cite_scholar'] = array( 'citations', $seo, 'checkbox', __( 'Google Scholar meta tags', 'bismika' ), 1, __( 'When Rank Math, Yoast or a similar SEO plugin prints its own tags, these three step aside so no tag appears twice.', 'bismika' ) );
	$f['bismika_cite_jsonld']  = array( 'citations', $seo, 'checkbox', __( 'ScholarlyArticle structured data (JSON-LD)', 'bismika' ), 1, '' );
	$f['bismika_cite_og']      = array( 'citations', $seo, 'checkbox', __( 'Open Graph academic article tags', 'bismika' ), 1, '' );

	$st = __( 'Statistics', 'bismika' );
	$f['bismika_cite_stats']     = array( 'citations', $st, 'checkbox', __( 'Record views, copies and exports', 'bismika' ), 0, __( 'Figures appear in Appearance, Citation Statistics. Only the article, the style and the action are stored.', 'bismika' ) );
	$f['bismika_cite_consent']   = array( 'citations', $st, 'checkbox', __( 'Record only after cookie consent', 'bismika' ), 1, __( 'Reads the major cookie banners (Complianz, CookieYes, Cookiebot, Borlabs and others).', 'bismika' ) );
	$f['bismika_cite_cooldown']  = array( 'citations', $st, 'select', __( 'Count repeat actions from one reader', 'bismika' ), 'session', '', array( 'session' => __( 'Once per browser session', 'bismika' ), 'ip_hash' => __( 'Once per hour by anonymised address', 'bismika' ), 'none' => __( 'Every time', 'bismika' ) ) );
	$f['bismika_cite_retention'] = array( 'citations', $st, 'select', __( 'Keep records for', 'bismika' ), '90', '', array( '30' => __( '30 days', 'bismika' ), '90' => __( '90 days', 'bismika' ), '180' => __( '180 days', 'bismika' ), '365' => __( 'One year', 'bismika' ), '0' => __( 'Indefinitely', 'bismika' ) ) );

	/* Videos (3.0.1) */
	$vs = __( 'The section', 'bismika' );
	$f['bismika_videos_on']       = array( 'videos', $vs, 'checkbox', __( 'Keep a Videos section', 'bismika' ), 1, __( 'Adds Videos to the admin menu, with a hub page, a page for each topic and a page for each video. Switching it off hides them; the videos are kept.', 'bismika' ) );
	$f['bismika_videos_slug']     = array( 'videos', $vs, 'text', __( 'Address', 'bismika' ), 'videos', __( 'The hub lives at /videos/ and topic pages at /videos/topic/{subject}/. Change with care: old links stop working.', 'bismika' ) );
	$f['bismika_videos_title']    = array( 'videos', $vs, 'text', __( 'Title', 'bismika' ), 'Videos', '' );
	$f['bismika_videos_intro']    = array( 'videos', $vs, 'textarea', __( 'Introduction', 'bismika' ), 'Our responses in spoken form: lectures, debates and short answers, each linked to the written article behind it.', __( 'Shown under the title on the hub and used as its search description.', 'bismika' ) );
	$vl = __( 'Layout', 'bismika' );
	$f['bismika_videos_lightbox'] = array( 'videos', $vl, 'checkbox', __( 'Play in an overlay when a video card is pressed', 'bismika' ), 1, __( 'The video opens over the page, which stays where it was; Esc or the close button returns to it. Each video keeps its own page for search engines and shared links.', 'bismika' ) );
	$f['bismika_videos_band']     = array( 'videos', $vl, 'select', __( 'Theatre band behind the player', 'bismika' ), 'deep', __( 'Follows the colour scheme.', 'bismika' ), array( 'deep' => __( 'Deep (the scheme’s dark colour)', 'bismika' ), 'black' => __( 'Black', 'bismika' ), 'light' => __( 'Light band', 'bismika' ) ) );
	$f['bismika_videos_upnext']   = array( 'videos', $vl, 'number', __( '“Up next” beside the lead video', 'bismika' ), 4, '', array( 0, 6 ) );
	$f['bismika_videos_shorts']   = array( 'videos', $vl, 'text', __( 'Row for upright videos (Shorts, TikTok)', 'bismika' ), 'Shorts', __( 'Leave empty to mix them into the topic rows.', 'bismika' ) );
	$f['bismika_videos_rail']     = array( 'videos', $vl, 'number', __( 'Videos in each row', 'bismika' ), 12, '', array( 4, 24 ) );
	$f['bismika_videos_topics']   = array( 'videos', $vl, 'number', __( 'Topic rows on the hub', 'bismika' ), 8, __( 'The topics with the most videos come first.', 'bismika' ), array( 1, 20 ) );
	$f['bismika_videos_per_page'] = array( 'videos', $vl, 'number', __( 'Videos per topic page', 'bismika' ), 24, '', array( 6, 48 ) );
	$vh = __( 'Elsewhere on the site', 'bismika' );
	$f['bismika_videos_home']       = array( 'videos', $vh, 'checkbox', __( 'Show a row of videos on the home page', 'bismika' ), 1, __( 'After Editor’s Picks. Hidden while there are no videos.', 'bismika' ) );
	$f['bismika_videos_home_title'] = array( 'videos', $vh, 'text', __( 'Home page row: title', 'bismika' ), 'Watch', '' );
	$f['bismika_videos_home_count'] = array( 'videos', $vh, 'number', __( 'Home page row: videos', 'bismika' ), 8, '', array( 3, 16 ) );
	$f['bismika_videos_in_article'] = array( 'videos', $vh, 'checkbox', __( 'Show “Watch the video” on the article a video goes with', 'bismika' ), 1, '' );

	/* Contact form (3.0.1) */
	$cf = __( 'Contact form', 'bismika' );
	$f['bismika_contact_email']   = array( 'contact', $cf, 'text', __( 'Send messages to', 'bismika' ), '', __( 'An email address. Leave empty to use the site’s administration email.', 'bismika' ) );
	$f['bismika_contact_topics']  = array( 'contact', $cf, 'textarea', __( 'Topics readers choose from', 'bismika' ), "A question about an article\nA correction or a criticism\nA claim you would like answered\nOffering an article\nSomething else", __( 'One per line. Leave empty to hide the choice.', 'bismika' ) );
	$f['bismika_contact_thanks']  = array( 'contact', $cf, 'textarea', __( 'Message after sending', 'bismika' ), 'Thank you. Your message has reached the editor, and we reply to every message that asks for one, insha’Allah.', '' );
	$f['bismika_contact_akismet'] = array( 'contact', $cf, 'checkbox', __( 'Check each message with Akismet', 'bismika' ), 1, __( 'Uses the Akismet plugin and its key, as the comments do. Spam is kept under Messages, Spam, and not emailed; mark a message "Not spam" to have it emailed and to teach Akismet. Without Akismet the form’s own defences still apply.', 'bismika' ) );
	$f['bismika_contact_consent'] = array( 'contact', $cf, 'checkbox', __( 'Ask readers to agree to how messages are handled', 'bismika' ), 1, __( 'Links to the privacy policy page when one is set.', 'bismika' ) );
	$ck = __( 'Keeping messages', 'bismika' );
	$cs = __( 'Submitted responses', 'bismika' );
	$f['bismika_contact_files']   = array( 'contact', $cs, 'checkbox', __( 'Let readers submit a response on the Contribute and Donate page', 'bismika' ), 1, __( 'The form there offers a choice: write to the editor, or send a response as a PDF or Word (.docx) file or a Google Docs link. Files are checked for type, scripts and macros, and kept privately under Messages.', 'bismika' ) );
	$f['bismika_contact_max_mb']  = array( 'contact', $cs, 'number', __( 'Largest file (MB)', 'bismika' ), 10, __( 'Never more than the server accepts for an upload.', 'bismika' ), array( 1, 20 ) );
	$f['bismika_contact_attach']  = array( 'contact', $cs, 'checkbox', __( 'Attach the file to the email', 'bismika' ), 1, __( 'Off: the email says a file came, and you download it from Messages.', 'bismika' ) );
	$f['bismika_contact_store']   = array( 'contact', $ck, 'checkbox', __( 'Keep a copy of each message in the admin (Messages)', 'bismika' ), 1, __( 'So nothing is lost if the site’s email fails.', 'bismika' ) );
	$f['bismika_contact_keep']    = array( 'contact', $ck, 'number', __( 'Delete kept messages after (days)', 'bismika' ), 180, __( '0 keeps them until you delete them.', 'bismika' ), array( 0, 3650 ) );

	/* Ads */
	$f['bismika_ads_enabled']      = array( 'ads', __( 'General', 'bismika' ), 'checkbox', __( 'Show ads in the slots switched on below', 'bismika' ), 0, __( 'Master switch. Turning it off removes every slot and keeps the settings.', 'bismika' ) );
	$f['bismika_ads_client']       = array( 'ads', __( 'General', 'bismika' ), 'adclient', __( 'AdSense publisher ID', 'bismika' ), '', __( 'Leave empty to use the ID from Site Kit.', 'bismika' ) );
	$f['bismika_ads_label']        = array( 'ads', __( 'General', 'bismika' ), 'checkbox', __( 'Show an “Advertisement” label above each ad', 'bismika' ), 1, '' );
	$f['bismika_ads_hide_editors'] = array( 'ads', __( 'General', 'bismika' ), 'checkbox', __( 'Hide ads from logged-in editors and administrators', 'bismika' ), 1, '' );
	$slot_hints = array(
		'in_content'    => __( 'Inside the article, only between two plain paragraphs, never beside a verse, hadith or quotation. Repeats in long articles.', 'bismika' ),
		'after_content' => __( 'After the tags, only on articles too short to carry an in-article ad.', 'bismika' ),
		'archive'       => __( 'A full-width row inside subject, tag, search and archive grids.', 'bismika' ),
		'home'          => __( 'Home page: after The Latest and after Editor’s Picks.', 'bismika' ),
	);
	foreach ( bismika_ad_slots_schema() as $slot => $slot_def ) {
		$k     = $slot_def['key'];
		$group = $slot_def['label'];
		$f[ $k . '_on' ]   = array( 'ads', $group, 'checkbox', __( 'Enable this slot', 'bismika' ), 0, $slot_hints[ $slot ] ?? '' );
		$f[ $k . '_slot' ] = array( 'ads', $group, 'adslot', __( 'Ad unit ID', 'bismika' ), '', '' );
		if ( count( $slot_def['formats'] ) > 1 ) {
			$f[ $k . '_format' ] = array( 'ads', $group, 'select', __( 'Ad unit type', 'bismika' ), $slot_def['formats'][0], '', array( 'in-article' => __( 'In-article (fluid)', 'bismika' ), 'display' => __( 'Display (responsive)', 'bismika' ) ) );
		}
	}
	/* 3.0.89: Auto ads placed by Google, framed to match the theme (assets/css/auto-ads.css). */
	$f['bismika_ads_auto_fit'] = array( 'ads', __( 'Auto ads', 'bismika' ), 'checkbox', __( 'Fit Auto ads to the theme', 'bismika' ), 1, __( 'Units Google places itself take the column width, a hairline frame and the label; one placed after the footer gets a band of its own; unfilled units give their space back. Works whether Site Kit or the theme prints the AdSense script. In AdSense, Auto ads, the page editor\'s “Excluded areas” keeps units out of the header or footer, and “Ad load” sets how many appear.', 'bismika' ) );
	$in = __( 'Inside the article', 'bismika' );
	$f['bismika_ads_incontent_after']  = array( 'ads', $in, 'number', __( 'First ad after paragraph', 'bismika' ), 3, '', array( 1, 20 ) );
	$f['bismika_ads_incontent_repeat'] = array( 'ads', $in, 'number', __( 'Repeat every (paragraphs, 0 = once)', 'bismika' ), 8, '', array( 0, 30 ) );
	$f['bismika_ads_incontent_max']    = array( 'ads', $in, 'number', __( 'Most ads per article', 'bismika' ), 3, '', array( 1, 5 ) );
	$f['bismika_ads_archive_after']    = array( 'ads', __( 'Archive grids', 'bismika' ), 'number', __( 'Show after card number', 'bismika' ), 6, '', array( 1, 12 ) );

	/* Notice pages (3.0.1) */
	$np = __( 'Serving the pages', 'bismika' );
	$f['bismika_notice_on']       = array( 'notices', $np, 'checkbox', __( 'Serve the theme’s pages for server errors, maintenance and database outages', 'bismika' ), 1, __( 'Saves each page to wp-content/bismika-notices/ and adds maintenance.php, php-error.php and db-error.php to wp-content. Files another plugin wrote are left alone.', 'bismika' ) );
	$f['bismika_notice_htaccess'] = array( 'notices', $np, 'checkbox', __( 'Use them for errors the web server answers itself (400, 401, 403, 500, 502, 503)', 'bismika' ), 1, __( 'Adds ErrorDocument lines to .htaccess, between “Bismika notice pages” markers. Apache and LiteSpeed only.', 'bismika' ) );
	$mm = __( 'Maintenance mode', 'bismika' );
	$f['bismika_maint_on']    = array( 'notices', $mm, 'checkbox', __( 'Show visitors the maintenance page', 'bismika' ), 0, __( 'Signed-in editors keep seeing the site. Search engines receive 503 with Retry-After, so rankings hold. WordPress shows the same page during its own updates.', 'bismika' ) );
	$f['bismika_maint_title'] = array( 'notices', $mm, 'text', __( 'Heading', 'bismika' ), 'Back after three days, at most', '' );
	$f['bismika_maint_text']  = array( 'notices', $mm, 'textarea', __( 'Message', 'bismika' ), 'Bismika Allahuma is closed for scheduled work. We hear three days is the traditional interval for a comeback, and we intend to beat it. Every response will be back where you left it, with its footnotes intact.', '' );
	$f['bismika_maint_when']  = array( 'notices', $mm, 'text', __( 'Expected return', 'bismika' ), 'We expect to reopen within the hour.', __( 'Leave empty to hide.', 'bismika' ) );
	$nw = __( 'Wording', 'bismika' );
	$f['bismika_notice_404_title'] = array( 'notices', $nw, 'text', __( '404: heading', 'bismika' ), 'Lost, like the original Gospels', '' );
	$f['bismika_notice_404_text']  = array( 'notices', $nw, 'textarea', __( '404: message', 'bismika' ), 'No original manuscript of any Gospel survives, and neither does this page. Unlike the Gospels, our archive has an index: search it, or start from the newest responses below.', '' );
	$f['bismika_notice_500_title'] = array( 'notices', $nw, 'text', __( '500: heading', 'bismika' ), 'An error, and we admit it', '' );
	$f['bismika_notice_500_text']  = array( 'notices', $nw, 'textarea', __( '500: message', 'bismika' ), 'The page broke while it was being built. Unlike David Wood, we own our mistakes the moment they happen: this one is recorded under the reference below. Try again in a moment.', '' );
	$f['bismika_notice_db_title']  = array( 'notices', $nw, 'text', __( 'Database outage: heading', 'bismika' ), 'The archive is out of reach', '' );
	$f['bismika_notice_db_text']   = array( 'notices', $nw, 'textarea', __( 'Database outage: message', 'bismika' ), 'Our server cannot reach the database that holds the articles. The sources are missing for now, which makes this page read like a Jihad Watch article, except that ours will be back. Please try again in a few minutes.', '' );

	/* Languages: translations told to search engines (3.0.2, inc/languages/languages.php) */
	$lg = __( 'Translations', 'bismika' );
	$f['bismika_alt_post_types'] = array( 'languages', $lg, 'posttypes', __( 'Show the Translations box on', 'bismika' ), array( 'post', 'page' ), __( 'Subjects and tags have the same fields on their edit screens.', 'bismika' ) );
	$f['bismika_alt_html_lang']  = array( 'languages', $lg, 'checkbox', __( 'Let an article name its own language', 'bismika' ), 1, __( 'For an article written in another language than the site’s: sets the page’s language (and right-to-left for Arabic, Urdu and Persian).', 'bismika' ) );
	$f['bismika_alt_sitemap']    = array( 'languages', $lg, 'checkbox', __( 'List translations in the XML sitemaps', 'bismika' ), 1, __( 'Adds the same alternates to Rank Math’s sitemaps.', 'bismika' ) );
	$f['bismika_alt_front']      = array( 'languages', __( 'Front page', 'bismika' ), 'textarea', __( 'Translations of the home page', 'bismika' ), '', __( 'One per line: a language code, a space, the address. For example: ms https://example.my/ — and x-default for everyone else.', 'bismika' ) );
	$f['bismika_alt_import']     = array( 'languages', __( 'Import', 'bismika' ), 'textarea', __( 'Paste CSV to import', 'bismika' ), '', __( 'The columns of the download above: kind, id, page, language, translation. Each item named gets exactly the rows given; the field empties after saving.', 'bismika' ) );

	/* Privacy: cookie consent (3.0.2, inc/consent/consent.php) */
	$pc = __( 'Cookie consent', 'bismika' );
	$f['bismika_consent_mode']  = array( 'privacy', $pc, 'select', __( 'Ask for consent', 'bismika' ), '', __( 'Off: no bar, and plugins are told every cookie is allowed. Ask first: statistics and advertising wait for the reader (required for readers in the EU and UK). Until declined: cookies are set unless the reader says no.', 'bismika' ), array( '' => __( 'Off', 'bismika' ), 'optin' => __( 'Ask first (opt-in)', 'bismika' ), 'optout' => __( 'Until declined (opt-out)', 'bismika' ) ) );
	$f['bismika_consent_title'] = array( 'privacy', $pc, 'text', __( 'Bar: heading', 'bismika' ), 'Cookies on this site', '' );
	$f['bismika_consent_text']  = array( 'privacy', $pc, 'textarea', __( 'Bar: message', 'bismika' ), 'We use a few cookies to count our readers and to show the ads that keep these answers free. Choose what you allow; you can change it at any time from the link at the foot of each page.', __( 'The privacy policy page (Settings, Privacy) is linked after it.', 'bismika' ) );
	$f['bismika_consent_days']  = array( 'privacy', $pc, 'number', __( 'Remember a choice for (days)', 'bismika' ), 180, '', array( 1, 395 ) );

	/* Sign-in: a private address (3.0.2, inc/sign-in/sign-in.php) */
	$si = __( 'Sign-in address', 'bismika' );
	$f['bismika_signin_slug'] = array( 'signin', $si, 'text', __( 'Sign in at', 'bismika' ), '', __( 'One word or a few joined by hyphens, for example “editors-desk”. The sign-in screen moves there and wp-login.php answers as a missing page. Leave empty to keep wp-login.php.', 'bismika' ) );
	$f['bismika_signin_away'] = array( 'signin', $si, 'text', __( 'Visitors who open /wp-admin/ go to', 'bismika' ), '', __( 'A page’s address (for example “contact”). Leave empty for the “not found” page.', 'bismika' ) );

	/* Advanced */
	$f['bismika_app_passwords']     = array( 'advanced', __( 'Features', 'bismika' ), 'checkbox', __( 'Allow application passwords', 'bismika' ), 0, __( 'Off: the REST API and apps cannot sign in with an application password. Turn on only for an app that needs one.', 'bismika' ) );
	$f['bismika_reader_progress']   = array( 'single', __( 'Reading', 'bismika' ), 'checkbox', __( 'Reading progress bar', 'bismika' ), 1, __( 'A thin bar at the top of the screen shows how far down the article the reader is.', 'bismika' ) );
	$f['bismika_reader_top']        = array( 'single', __( 'Reading', 'bismika' ), 'checkbox', __( 'Back-to-top button', 'bismika' ), 1, __( 'A round button appears at the corner after the reader has scrolled about a screen.', 'bismika' ) );
	$f['bismika_more_writer']       = array( 'single', __( 'Reading', 'bismika' ), 'checkbox', __( 'More from the writer', 'bismika' ), 1, __( 'Up to three other articles by the same writer, under the article, where the Writer field names one.', 'bismika' ) );
	$f['bismika_rt_wpm']            = array( 'single', __( 'Reading', 'bismika' ), 'number', __( 'Reading speed (words a minute)', 'bismika' ), 230, __( 'Sets the reading time shown on articles and cards. Average adult reading speed is 200 to 250.', 'bismika' ), array( 100, 500 ) );
	$f['bismika_rt_images']         = array( 'single', __( 'Reading', 'bismika' ), 'checkbox', __( 'Add time for images', 'bismika' ), 0, __( 'The first image adds 12 seconds, the second 11, and so on down to 3 seconds from the tenth (the method Medium published).', 'bismika' ) );
	$f['bismika_search_base']       = array( 'advanced', __( 'Features', 'bismika' ), 'text', __( 'Search address word', 'bismika' ), 'search', __( 'Search results live at /word/term/. Letters, numbers and hyphens only; the permalinks refresh by themselves when it changes.', 'bismika' ) );
	$f['bismika_reader_size']       = array( 'single', __( 'Reading', 'bismika' ), 'checkbox', __( 'Text-size buttons in the article header', 'bismika' ), 1, __( 'The reader’s choice stays in their browser; the size above is the starting point.', 'bismika' ) );
	$f['bismika_show_mywot']        = array( 'advanced', __( 'Features', 'bismika' ), 'checkbox', __( 'Show the MyWOT trust badge', 'bismika' ), 1, '' );
	$f['bismika_copy_protect']      = array( 'advanced', __( 'Features', 'bismika' ), 'checkbox', __( 'Discourage copying (visitors only)', 'bismika' ), 0, __( 'Disables right-click and selection for visitors. A deterrent only.', 'bismika' ) );
	$f['bismika_glossary_autolink'] = array( 'advanced', __( 'Features', 'bismika' ), 'checkbox', __( 'Link glossary terms in articles', 'bismika' ), 0, __( 'Links the first use of each glossary term to its entry.', 'bismika' ) );
	$f['bismika_analytics_id']      = array( 'advanced', __( 'Analytics and head code', 'bismika' ), 'text', __( 'Google Analytics 4 or GTM ID', 'bismika' ), '', __( 'G-XXXXXXXXXX or GTM-XXXXXXX. Leave empty to disable.', 'bismika' ) );
	$f['bismika_head_code']         = array( 'advanced', __( 'Analytics and head code', 'bismika' ), 'code', __( 'Additional <head> code', 'bismika' ), '', __( 'Accepts script, style, meta and link tags. Only paste code you trust: it runs on every page.', 'bismika' ) );

	$fields = $f;
	return $fields;
}

/** Default labels for section title overrides. */
function bismika_section_title_default( $key ) {
	$labels = array(
		'latest' => __( 'The Latest', 'bismika' ),
		'picks'  => __( 'Editor’s Picks', 'bismika' ),
		'topics' => __( 'Topic Index', 'bismika' ),
	);
	if ( isset( $labels[ $key ] ) ) {
		return $labels[ $key ];
	}
	$sections = bismika_sections();
	return isset( $sections[ $key ] ) ? $sections[ $key ][1] : $key;
}

/** Ad slot schema without loading inc/ads.php first. */
function bismika_ad_slots_schema() {
	return array(
		'in_content'    => array( 'key' => 'bismika_ads_incontent', 'label' => __( 'Inside the article', 'bismika' ), 'formats' => array( 'in-article', 'display' ) ),
		'after_content' => array( 'key' => 'bismika_ads_aftercontent', 'label' => __( 'After the article', 'bismika' ), 'formats' => array( 'display', 'in-article' ) ),
		'archive'       => array( 'key' => 'bismika_ads_archive', 'label' => __( 'Archive grids', 'bismika' ), 'formats' => array( 'display' ) ),
		'home'          => array( 'key' => 'bismika_ads_home', 'label' => __( 'Home page', 'bismika' ), 'formats' => array( 'display' ) ),
	);
}

/** Defaults derived from the schema. */
function bismika_option_defaults() {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( bismika_option_fields() as $key => $field ) {
			$defaults[ $key ] = $field[4];
		}
	}
	return $defaults;
}

/**
 * Read an option (theme mod) with its schema default.
 *
 * @param string $key      Option key.
 * @param mixed  $fallback Used when the key has no default.
 * @return mixed
 */
function bismika_opt( $key, $fallback = null ) {
	$defaults = bismika_option_defaults();
	$default  = array_key_exists( $key, $defaults ) ? $defaults[ $key ] : ( null !== $fallback ? $fallback : '' );
	return get_theme_mod( $key, $default );
}

/* Sanitizers */
function bismika_sanitize_ad_client( $value ) {
	$value = strtolower( trim( (string) $value ) );
	return preg_match( '/^(?:ca-)?pub-(\d{10,20})$/', $value, $m ) ? 'ca-pub-' . $m[1] : '';
}
function bismika_sanitize_ad_slot( $value ) {
	return preg_replace( '/\D/', '', (string) $value );
}
function bismika_sanitize_head_code( $code ) {
	$allowed = array_merge( wp_kses_allowed_html( 'post' ), array(
		'script'   => array( 'type' => true, 'src' => true, 'async' => true, 'defer' => true, 'id' => true ),
		'style'    => array( 'type' => true, 'id' => true ),
		'meta'     => array( 'name' => true, 'content' => true, 'property' => true, 'charset' => true, 'http-equiv' => true ),
		'link'     => array( 'rel' => true, 'href' => true, 'type' => true, 'media' => true ),
		'noscript' => array(),
	) );
	return wp_kses( $code, $allowed );
}

/**
 * Sanitize one submitted value according to its field type.
 *
 * @param array $field Schema row.
 * @param mixed $raw   Unslashed submitted value (null when absent).
 * @return mixed
 */
/**
 * Sanitize a comma-separated list of CSS selectors.
 *
 * @param string $value Raw input.
 * @return string
 * @since 3.0.1
 */
function bismika_sanitize_selectors( $value ) {
	$value = preg_replace( '/\s+/', ' ', str_replace( array( "\r", "\n", "\t" ), ' ', (string) $value ) );
	$value = preg_replace( '/[^a-zA-Z0-9\.\#\-\_\s\,\:\[\]\=\(\)\"\'>~+*]/', '', trim( $value ) );
	return implode( ', ', array_filter( array_map( 'trim', explode( ',', $value ) ) ) );
}

function bismika_sanitize_field( array $field, $raw ) {
	$type = $field[2];
	switch ( $type ) {
		case 'checkbox':
			return null === $raw ? 0 : 1;
		case 'url':
			return esc_url_raw( (string) $raw );
		case 'html':
			return wp_kses_post( (string) $raw );
		case 'textarea':
			return sanitize_textarea_field( (string) $raw );
		case 'number':
			$range = isset( $field[6] ) ? $field[6] : array( 0, 9999 );
			return max( $range[0], min( $range[1], (int) $raw ) );
		case 'category':
			return absint( $raw );
		case 'color':
			return sanitize_hex_color( (string) $raw ) ?: $field[4];
		case 'select':
		case 'scheme':
			return array_key_exists( (string) $raw, (array) $field[6] ) ? (string) $raw : $field[4];
		case 'multicheck':
			$picked = array_values( array_intersect( array_keys( (array) $field[6] ), array_map( 'strval', (array) $raw ) ) );
			if ( ! $picked && is_array( $field[4] ) && $field[4] ) {
				$picked = array( reset( $field[4] ) );
			}
			return $picked;
		case 'posttypes':
			$picked = array_values( array_intersect( get_post_types( array( 'public' => true ) ), array_map( 'sanitize_key', (array) $raw ) ) );
			return $picked ? $picked : array( 'post' );
		case 'idlist':
			return implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
		case 'selectors':
			return bismika_sanitize_selectors( $raw );
		case 'adclient':
			return bismika_sanitize_ad_client( $raw );
		case 'adslot':
			return bismika_sanitize_ad_slot( $raw );
		case 'code':
			return bismika_sanitize_head_code( (string) $raw );
		default:
			return sanitize_text_field( (string) $raw );
	}
}

/* Screen */
add_action( 'admin_menu', function () {
	add_theme_page( __( 'Theme Options', 'bismika' ), __( 'Theme Options', 'bismika' ), 'edit_theme_options', 'bismika-theme-options', 'bismika_render_options_page' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'appearance_page_bismika-theme-options', 'appearance_page_bismika-site-setup' ), true ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-admin-options', BISMIKA_URI . '/assets/css/admin-options.css', array(), BISMIKA_VERSION );
	$c = bismika_colours();
	wp_add_inline_style( 'bismika-admin-options', sprintf( '.ba-options-wrap{--ba-deep:%1$s;--ba-accent:%2$s;--ba-light:%3$s;--ba-text:%4$s}', $c['dark'], $c['accent'], $c['light'], $c['text'] ) );
	wp_enqueue_script( 'bismika-admin-options', BISMIKA_URI . '/assets/js/admin-options.js', array(), BISMIKA_VERSION, true );
	wp_add_inline_script( 'bismika-admin-options', 'window.bismikaSchemes=' . wp_json_encode( bismika_colour_schemes() ) . ';', 'before' );
} );

/* Save */
add_action( 'admin_init', function () {
	if ( ! isset( $_POST['bismika_options_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_options_nonce'] ) ), 'bismika_save_options' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$tab     = isset( $_POST['ba_active_tab'] ) ? sanitize_key( wp_unslash( $_POST['ba_active_tab'] ) ) : 'general';
	$changed = array();
	foreach ( bismika_option_fields() as $key => $field ) {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized by type below.
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : null;
		/* Script fields run on every page: only users trusted with unfiltered HTML may change them. */
		if ( 'code' === $field[2] && ! current_user_can( 'unfiltered_html' ) ) {
			continue;
		}
		$value = bismika_sanitize_field( $field, $raw );
		if ( get_theme_mod( $key, $field[4] ) !== $value ) {
			$changed[] = $key;
		}
		set_theme_mod( $key, $value );
	}
	if ( $changed ) {
		$user = wp_get_current_user();
		$keys = array_diff( $changed, array( 'bismika_head_code', 'bismika_analytics_id' ) );
		error_log( '[Bismika Audit] Theme Options changed by ' . ( $user->ID ? $user->user_login . ' (id=' . $user->ID . ')' : 'unknown' ) . '; keys=' . implode( ',', $keys ) . ( count( $keys ) !== count( $changed ) ? '; sensitive=changed' : '' ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		delete_transient( 'bismika_stats' );
		do_action( 'bismika_options_saved', $changed );
	}
	set_transient( 'bismika_options_saved_' . get_current_user_id(), 1, 30 );
	wp_safe_redirect( add_query_arg( array( 'page' => 'bismika-theme-options', 'tab' => $tab ), admin_url( 'themes.php' ) ) );
	exit;
} );

/**
 * Render one field.
 *
 * @param string $key   Option key.
 * @param array  $field Schema row.
 */
function bismika_render_field( $key, array $field ) {
	list( , , $type, $label, $default, $hint ) = $field;
	$args  = isset( $field[6] ) ? $field[6] : array();
	$value = bismika_opt( $key );
	$id    = esc_attr( $key );
	$wide  = in_array( $type, array( 'html', 'textarea', 'code', 'scheme', 'multicheck', 'posttypes' ), true ) ? ' ba-field--wide' : '';
	echo '<div class="ba-field ba-field--' . esc_attr( $type ) . $wide . '">'; // phpcs:ignore WordPress.Security.EscapeOutput
	switch ( $type ) {
		case 'checkbox':
			echo '<label class="ba-switch"><input type="checkbox" id="' . $id . '" name="' . $id . '" value="1" ' . checked( (int) $value, 1, false ) . '><span class="ba-switch__track" aria-hidden="true"></span><span>' . esc_html( $label ) . '</span></label>'; // phpcs:ignore WordPress.Security.EscapeOutput
			break;
		case 'html':
			echo '<label for="' . $id . '">' . esc_html( $label ) . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput
			wp_editor( (string) $value, $key, array( 'textarea_name' => $key, 'textarea_rows' => 4, 'teeny' => true, 'media_buttons' => false ) );
			break;
		case 'textarea':
		case 'code':
			echo '<label for="' . $id . '">' . esc_html( $label ) . '</label><textarea id="' . $id . '" name="' . $id . '" rows="' . ( 'code' === $type ? 6 : 3 ) . '"' . ( 'code' === $type ? ' class="ba-code" spellcheck="false"' . ( current_user_can( 'unfiltered_html' ) ? '' : ' readonly' ) : '' ) . '>' . esc_textarea( (string) $value ) . '</textarea>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( 'code' === $type && ! current_user_can( 'unfiltered_html' ) ) {
				echo '<p class="description">' . esc_html__( 'Only an administrator allowed to post unfiltered HTML can change this.', 'bismika' ) . '</p>';
			}
			break;
		case 'number':
			$range = $args ? $args : array( 0, 9999 );
			echo '<label for="' . $id . '">' . esc_html( $label ) . '</label><input type="number" id="' . $id . '" name="' . $id . '" value="' . esc_attr( (string) $value ) . '" min="' . (int) $range[0] . '" max="' . (int) $range[1] . '">'; // phpcs:ignore WordPress.Security.EscapeOutput
			break;
		case 'select':
			echo '<label for="' . $id . '">' . esc_html( $label ) . '</label><select id="' . $id . '" name="' . $id . '">'; // phpcs:ignore WordPress.Security.EscapeOutput
			foreach ( $args as $opt => $opt_label ) {
				echo '<option value="' . esc_attr( $opt ) . '" ' . selected( (string) $value, (string) $opt, false ) . '>' . esc_html( $opt_label ) . '</option>';
			}
			echo '</select>';
			break;
		case 'multicheck':
		case 'posttypes':
			$options = 'posttypes' === $type ? array() : $args;
			if ( 'posttypes' === $type ) {
				foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $pt ) {
					if ( 'attachment' !== $pt->name ) {
						$options[ $pt->name ] = $pt->labels->singular_name;
					}
				}
			}
			echo '<span class="ba-label">' . esc_html( $label ) . '</span><div class="ba-checks">';
			foreach ( $options as $opt => $opt_label ) {
				echo '<label class="ba-check"><input type="checkbox" name="' . $id . '[]" value="' . esc_attr( $opt ) . '" ' . checked( in_array( (string) $opt, array_map( 'strval', (array) $value ), true ), true, false ) . '><span>' . esc_html( $opt_label ) . '</span></label>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div>';
			break;
		case 'scheme':
			echo '<span class="ba-label">' . esc_html( $label ) . '</span><div class="ba-schemes" role="radiogroup">';
			foreach ( bismika_colour_schemes() as $slug => $scheme ) {
				$swatch = isset( $scheme['accent'] ) ? '<span class="ba-scheme__sw" style="background:' . esc_attr( $scheme['dark'] ) . '"></span><span class="ba-scheme__sw" style="background:' . esc_attr( $scheme['accent'] ) . '"></span><span class="ba-scheme__sw" style="background:' . esc_attr( $scheme['light'] ) . '"></span>' : '<span class="ba-scheme__sw ba-scheme__sw--custom"></span>';
				echo '<label class="ba-scheme"><input type="radio" name="' . $id . '" value="' . esc_attr( $slug ) . '" ' . checked( (string) $value, $slug, false ) . '><span class="ba-scheme__card">' . $swatch . '<span class="ba-scheme__name">' . esc_html( $scheme['label'] ) . '</span></span></label>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div>';
			break;
		case 'color':
			echo '<label for="' . $id . '">' . esc_html( $label ) . '</label><span class="ba-color"><input type="color" id="' . $id . '" name="' . $id . '" value="' . esc_attr( (string) $value ) . '"><code>' . esc_html( (string) $value ) . '</code></span>'; // phpcs:ignore WordPress.Security.EscapeOutput
			break;
		case 'category':
			echo '<label for="' . $id . '">' . esc_html( $label ) . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput
			$term = bismika_section_term( substr( $key, strlen( 'bismika_cat_' ) ) );
			wp_dropdown_categories( array(
				'name'              => $key,
				'id'                => $key,
				'selected'          => (int) $value,
				'hide_empty'        => false,
				'hierarchical'      => true,
				'show_count'        => true,
				'show_option_none'  => $term ? sprintf( /* translators: %s: category */ __( 'Automatic (%s)', 'bismika' ), html_entity_decode( $term->name ) ) : __( 'Automatic', 'bismika' ),
				'option_none_value' => 0,
			) );
			break;
		case 'adclient':
			$sk = function_exists( 'bismika_ads_sitekit_settings' ) ? bismika_ads_sitekit_settings() : null;
			echo '<label for="' . $id . '">' . esc_html( $label ) . '</label><input type="text" id="' . $id . '" name="' . $id . '" value="' . esc_attr( (string) $value ) . '" placeholder="' . esc_attr( $sk && ! empty( $sk['clientID'] ) ? $sk['clientID'] : 'ca-pub-XXXXXXXXXXXXXXXX' ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput
			break;
		case 'url':
			echo '<label for="' . $id . '">' . esc_html( $label ) . '</label><input type="url" id="' . $id . '" name="' . $id . '" value="' . esc_attr( (string) $value ) . '" placeholder="https://">'; // phpcs:ignore WordPress.Security.EscapeOutput
			break;
		default:
			echo '<label for="' . $id . '">' . esc_html( $label ) . '</label><input type="text" id="' . $id . '" name="' . $id . '" value="' . esc_attr( (string) $value ) . '"' . ( 'adslot' === $type ? ' inputmode="numeric" placeholder="1234567890"' : '' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	if ( $hint ) {
		echo '<p class="ba-field-hint">' . esc_html( $hint ) . '</p>';
	}
	echo '</div>';
}

function bismika_render_options_page() {
	$tabs   = bismika_option_tabs();
	$active = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$active = isset( $tabs[ $active ] ) ? $active : 'general';

	$grouped = array();
	foreach ( bismika_option_fields() as $key => $field ) {
		$grouped[ $field[0] ][ $field[1] ][ $key ] = $field;
	}
	?>
	<div class="wrap ba-options-wrap">
		<div class="ba-options-header">
			<div class="ba-options-brand">
				<img src="<?php echo esc_url( BISMIKA_LOGO_URL ); ?>" alt="" width="40" height="40">
				<div>
					<h1><?php esc_html_e( 'Theme Options', 'bismika' ); ?></h1>
					<p><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
				</div>
			</div>
			<span class="ba-options-version">v<?php echo esc_html( BISMIKA_VERSION ); ?></span>
		</div>
		<hr class="wp-header-end">
		<?php if ( get_transient( 'bismika_options_saved_' . get_current_user_id() ) ) : delete_transient( 'bismika_options_saved_' . get_current_user_id() ); ?>
			<div class="ba-notice ba-notice-success" role="status"><p><?php esc_html_e( 'Settings saved.', 'bismika' ); ?></p></div>
		<?php endif; ?>
		<div class="ba-options-body">
			<nav class="ba-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Option groups', 'bismika' ); ?>">
				<?php foreach ( $tabs as $slug => $label ) : ?>
					<button type="button" class="ba-tab<?php echo $slug === $active ? ' is-active' : ''; ?>" role="tab" id="ba-tab-<?php echo esc_attr( $slug ); ?>" aria-controls="tab-<?php echo esc_attr( $slug ); ?>" aria-selected="<?php echo $slug === $active ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			</nav>
			<form method="post" action="">
				<?php wp_nonce_field( 'bismika_save_options', 'bismika_options_nonce' ); ?>
				<input type="hidden" name="ba_active_tab" id="ba_active_tab" value="<?php echo esc_attr( $active ); ?>">
				<?php foreach ( $tabs as $slug => $label ) : ?>
					<div class="ba-tab-panel<?php echo $slug === $active ? ' is-active' : ''; ?>" id="tab-<?php echo esc_attr( $slug ); ?>" role="tabpanel" aria-labelledby="ba-tab-<?php echo esc_attr( $slug ); ?>">
						<?php if ( 'ads' === $slug && function_exists( 'bismika_ads_status' ) ) : $status = bismika_ads_status(); ?>
							<div class="ba-status ba-status--<?php echo esc_attr( $status['type'] ); ?>"><p><?php echo esc_html( $status['message'] ); ?></p></div>
							<p class="ba-field-hint"><?php esc_html_e( 'Create one ad unit per slot in AdSense (Ads, By ad unit) and paste its ID below. For the mobile anchor, keep Auto ads on with every format off except Anchor ads.', 'bismika' ); ?></p>
						<?php endif; ?>
						<?php do_action( 'bismika_options_tab_top', $slug ); ?>
						<?php if ( 'advanced' === $slug ) : ?>
							<div class="ba-card-link"><div><strong><?php esc_html_e( 'Site Setup', 'bismika' ); ?></strong><p><?php esc_html_e( 'See what the first-visit setup changed, or undo it.', 'bismika' ); ?></p></div><a class="ba-btn-ghost" href="<?php echo esc_url( admin_url( 'themes.php?page=bismika-site-setup' ) ); ?>"><?php esc_html_e( 'Open Site Setup', 'bismika' ); ?></a></div>
						<?php endif; ?>
						<?php foreach ( $grouped[ $slug ] ?? array() as $group => $fields ) : ?>
							<fieldset class="ba-group">
								<legend class="ba-section-title"><?php echo esc_html( $group ); ?></legend>
								<div class="ba-grid">
									<?php foreach ( $fields as $key => $field ) { bismika_render_field( $key, $field ); } ?>
								</div>
							</fieldset>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
				<div class="ba-options-footer">
					<button type="submit" class="ba-btn-save"><?php esc_html_e( 'Save Changes', 'bismika' ); ?></button>
				</div>
			</form>
		</div>
	</div>
	<?php
}

/*
 * Builds before 3.0.1 put the editor's website in the YouTube field. A saved
 * value pointing there now reads as the channel; the website has a field of
 * its own (The editor).
 */
add_filter( 'theme_mod_bismika_social_youtube', static function ( $url ) {
	$host = (string) wp_parse_url( (string) $url, PHP_URL_HOST );
	return preg_match( '/(^|\.)themuslimapologist\.online$/i', $host ) ? 'https://www.youtube.com/c/TheMuslimApologist' : $url;
} );

/*
 * The copyright line carries the site's years (3.0.11): "© 2003–2026",
 * the second year following the calendar. A line saved with other years,
 * or with none, reads this way; a line without © is left as written.
 */
/*
 * The site's name is written "Muslim Responses to Anti-Islam Polemics",
 * as the tagline has it (3.0.30): About text and copyright lines saved
 * with "To" read that way.
 */
function bismika_site_name_case( $text ) {
	return str_replace( 'Muslim Responses To Anti-Islam Polemics', 'Muslim Responses to Anti-Islam Polemics', (string) $text );
}
add_filter( 'theme_mod_bismika_footer_description', 'bismika_site_name_case' );

/* 3.0.335: Charlie Kirk joins the critics the About text names, in a text saved with the earlier list too. */
add_filter( 'theme_mod_bismika_footer_description', static function ( $text ) {
	$text = (string) $text;
	return false === strpos( $text, 'Charlie Kirk' ) ? str_replace( 'Nabeel Qureshi and Robert Spencer', 'Nabeel Qureshi, Robert Spencer and Charlie Kirk', $text ) : $text;
}, 5 );

add_filter( 'theme_mod_bismika_copyright', static function ( $text ) {
	$text  = bismika_site_name_case( $text );
	$years = '2003–' . wp_date( 'Y' );
	$text  = preg_replace( '/(?:&copy;|©)\s*(?:(?:19|20)\d{2}\s*(?:&ndash;|&#8211;|–|-)\s*)?(?:(?:19|20)\d{2}\s*)?/u', '&copy; ' . $years . ' ', (string) $text, 1 );
	/* 3.0.2: the site's name links to the home page, unless the line already links it. */
	if ( is_admin() || false !== stripos( $text, '<a ' ) ) {
		return $text;
	}
	return preg_replace( '/Muslim Responses To Anti-Islam Polemics/i', '<a class="bismika-footer__home" href="' . esc_url( home_url( '/' ) ) . '">$0</a>', $text, 1 );
} );

/*
 * Earlier wording saved in Theme Options reads as the current wording: the
 * editor's note from the first build, and the plain notice wording 3.0.1
 * used before the sharper lines came back in 3.0.91. Wording the editor
 * wrote is kept.
 */
foreach ( array(
	'bismika_editor_text' => 'Every response on this site passes through my desk. If you have met a claim we have not yet answered, write to me.',
	'bismika_maint_title' => 'Closed for scheduled work',
	'bismika_maint_text' => 'Bismika Allahuma is closed for scheduled work. Every response will be back where you left it shortly.',
	'bismika_notice_404_title' => 'This page could not be found',
	'bismika_notice_404_text' => 'The address may have changed or been mistyped. Search the archive below, or start from the newest responses.',
	'bismika_notice_500_title' => 'Something went wrong',
	'bismika_notice_500_text' => 'The page could not be built. The fault is recorded under the reference below. Please try again in a moment.',
	'bismika_notice_db_text' => 'Our server cannot reach the database that holds the articles. Please try again in a few minutes.',
	) as $bismika_mod => $bismika_old ) {
	add_filter( 'theme_mod_' . $bismika_mod, static function ( $value ) use ( $bismika_mod, $bismika_old ) {
		if ( (string) $value !== $bismika_old ) {
			return $value;
		}
		$fields = bismika_option_fields();
		return isset( $fields[ $bismika_mod ] ) ? $fields[ $bismika_mod ][4] : $value;
	} );
}

/**
 * 3.0.228: the critics named in the footer's About text link to their
 * response pages (/responses/<key>/), each once, where the page exists and
 * the name is not already a link. Works on a saved text as well as the default.
 */
add_filter( 'theme_mod_bismika_footer_description', function ( $html ) {
	if ( ! is_string( $html ) || '' === $html || is_admin() ) {
		return $html;
	}
	$names = array(
		'David Wood'      => 'david-wood',
		'Sam Shamoun'     => 'sam-shamoun',
		'Nabeel Qureshi'  => 'nabeel-qureshi',
		'Robert Spencer'  => 'robert-spencer',
		'Answering Islam' => 'answering-islam',
		'Ali Sina'        => 'ali-sina',
		'Jihad Watch'     => 'robert-spencer',
		'Charlie Kirk'    => 'charlie-kirk',
	);
	$used = array();
	foreach ( $names as $name => $key ) {
		if ( isset( $used[ $key ] ) ) {
			continue;
		}
		$page = get_page_by_path( 'responses/' . $key );
		if ( ! $page || 'publish' !== $page->post_status ) {
			continue;
		}
		$url  = get_permalink( $page );
		$new  = preg_replace( '~(?<![>\w])' . preg_quote( $name, '~' ) . '(?![^<]*</a>)~u', '<a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a>', $html, 1, $n );
		if ( $n ) {
			$html          = $new;
			$used[ $key ] = true;
		}
	}
	return $html;
}, 20 );
