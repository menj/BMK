# Bismika Allahuma Theme: Single Source of Truth

Version 3.0.411. This file records how the theme is built and the decisions
behind it. When the code and this file disagree, fix one of them in the
same release.

---

## 1. What the theme is

- Block child theme of Twenty Twenty-Five (Template: `twentytwentyfive`).
- Folder name `BMK`. Theme Options are theme mods in `theme_mods_BMK`, so
  the folder name must stay the same across releases. A package must unpack
  to `BMK/`: GitHub's "Download ZIP" unpacks to `BMK-main/`, which WordPress
  installs as a second theme beside the live one (section 12).
- Every front-end view is core blocks: templates in `templates/`, parts in
  `parts/`, PHP patterns in `patterns/`. PHP outside patterns is limited to
  what core blocks cannot do: ads, Theme Options, Site Setup, a few block
  filters, two Block Bindings sources, shortcodes kept for older content.
- Readers are English speakers. Arabic appears only in quoted sources,
  never as headings.

## 2. Binding design decisions

| Decision | Where it lives |
|---|---|
| Original masthead and original footer | `patterns/masthead.php`, `patterns/footer.php` |
| No sidebars anywhere | templates have one column of panels |
| Rounded panels (16px), cards (12px), pills (999px), card shadow `0 2px 5px rgba(0,0,0,.2)` | `assets/css/base.css` tokens |
| Section headers and labels in capitals; article titles in title case as written | CSS `text-transform` on section heads only |
| No fixed lists of articles on the home page; every section is a query | `patterns/home-*.php` |
| Opinions is the hero; Polemics uses the lead panel plus numbered list | `home-oped.php`, `home-polemics.php` |
| The Latest keeps the original card: pill, image, title, excerpt, author and reading time | `bismika_p_card()` |
| Start Here panel and the book panel stay | `home-start.php`, `home-closing.php` |
| "Write to the Editor" goes to the Contact page | `bismika_contact_url()` |
| No author avatar on the article page; metadata bar with clear spacing | `patterns/article-head.php`, `single.css` |
| No empty or underused space: grids stretch cards to equal height, mobile hides extras | `home.css` |
| Footnotes: every article's notes look the same. New articles use WordPress's own Footnotes block; it, the theme's `{{note}}` notes and the older "[1]" reference paragraphs all reach the page as one section `.bismika-notes` (3.0.40) | `inc/footnotes/notes-unify.php`, `single.css` (list of notes) |
| No 301 redirects for renamed pages | Site Setup renames and moves on |
| Words and passages in Arabic, Hebrew and Greek are text, never pictures. One exception, the owner's decision of 23 November 2026: the honorific ligatures (ﷺ and the rest) show as WebP pictures over the text character (section 9y) | `inc/images/images.php`, `assets/css/scripts.css`, `inc/honorifics.php` |
| One schema.org graph per page, merged into Rank Math's when Rank Math prints | `inc/schema.php` |
| A table of contents on long articles, built in | `inc/toc.php`, `inc/wp-toc/` |
| The Masjid Kapitan Keling, George Town, is the design source: ivory lime-wash, finial gold, roof terracotta, the eight-point star, scalloped dome drum, parapet crown, portal arch, onion dome | `assets/css/kapitan.css`, `assets/images/motifs/` |
| A primary source in an archive is cited with the Source card: Group style `source` or pattern `bismika/source-card`; ivory ground, finial gold rule, document glyph, the whole card is the link (3.0.51) | `inc/blocks.php`, `patterns/source-card.php`, `assets/css/base.css` |
| Every article closes with one mark, the Bismika seal (the tombstone's B tile in the emblem's crescent), as in Renovatio | `inc/closing-mark.php`, `assets/images/closing-mark.svg` |

## 3. File map

Updated for 3.0.2. Every file is listed by folder; a module's section in
this document is named after it.

```
BMK/
  style.css            theme header only (Version, Text Domain bismika, Domain Path /languages)
  theme.json           palette, fonts (fontFace), sizes, spacing, element styles, custom templates
  functions.php        constants (BISMIKA_VERSION) and the module loader, in load order
  integrity.json       sha256 of every shipped file except itself and seed/ (section 9d)
  screenshot.png       1200 x 900, shown in Appearance, Themes
  readme.txt, SECURITY.md   summary and credits; malware layers, hardening, scan and recovery
  .distignore, .gitattributes   development files left out of the package (section 12)
  languages/           bismika.pot, the translation template; translations go beside it
  templates/           front-page, single, page, page-guide, page-wide, archive, category, tag,
                       search, index, 404, archive-bismika_video, single-bismika_video,
                       archive-glossary, single-glossary (3.0.2)
  parts/               header.html, footer.html (each one pattern block)
  patterns/            masthead, footer, search-overlay, trending, notice,
                       home-oped, home-start, home-polemics, home-latest, home-picks, home-videos,
                       home-topics, home-follow, home-closing,
                       article-head, related, comments, archive-head, archive-loop, guide-head,
                       video-hub, video-theatre, video-more,
                       glossary-index, glossary-term (3.0.2), source-card (3.0.51)
  styles/              emerald.json, burgundy.json, slate.json; parent-hidden/ (see its README)
  inc/
    security.php, security-headers.php   loaded first; malware suppression, header fallbacks
                                         (nosniff, Referrer-Policy, Permissions-Policy, frame-ancestors 'self')
    privacy.php        user accounts kept out of public view
    theme-options.php  field schema, bismika_opt(), the tabbed screen, save handler, old-wording map
    colours.php        schemes, palette sync into theme.json
    setup.php          supports, image sizes, the Glossary type, excerpt, 3.0.0 settings move
    helpers.php        section terms, primary category, reading time, archive figures
    patterns.php       markup builders shared by the patterns
    icons.php          duotone icons for sections, subjects and menus
    assets.php         per-view stylesheets and scripts, editor styles
    redirects.php      every 301 through Rank Math's Redirections (section 9q)
    feed-redirector.php  feeds off, robots.txt
    arabic-fonts.php   Qur'an and hadith blocks and shortcodes
    shortcodes.php     pullquote, polemical, bismika_ad
    pullquotes.php     a pull quote in every article, from inc/data/pull-quotes.json or the text
    graphic-media.php  graphic pictures behind a button, from inc/data/graphic-media.json
    upload-guard.php     loaded before all else; maintenance page (503) while a release is arriving over FTP, read from integrity.json (3.0.407)
    request-blocks.php   .htaccess rules: 403 for PHP called in upgrade, uploads and kin, 410 for addresses that never existed (3.0.407)
    pending-links.php    links to articles not out yet shown as text until they are (3.0.406)
    missed-schedule.php  publishes scheduled articles whose time has passed
                       itself, as the page is drawn; hidden from print and screen readers (3.0.384)
    glossary-linker.php  opt-in linking of glossary terms in articles: text only, never in a tag's
                       attributes, a link, a heading, code or a script (3.0.42)
    ads.php            AdSense slots (section 7)
    schema.php         schema.org graph, merged into Rank Math's (sections 9f, 9h)
    schema-more.php    FAQPage, abstract, Table, DefinedTerm, glossary and index lists (3.0.358)
    head.php           analytics, head code, canonical, meta description, Open Graph
    links.php          internal links on the site's permalinks
    content-fixes.php  repairs as articles are drawn: BCE/CE, stored tags, ʿayn backticks, code as
                       quotations, the HTML sitemap (Rank Math's, drawn as an index), working tags,
                       the Akismet note, unclosed italics, Symbol-font signs, alt text, 1990s markup,
                       a picture shown once
    login.php          the sign-in screen in the site's dress
    blocks.php         block filters (section 6)
    block-bindings.php bismika/post and bismika/option
    justify.php, closing-mark.php   justified text; the closing mark
    toc.php, wp-toc/   table of contents (bundled WP TOC, BUNDLED.txt names the commit)
    lightbox.php       pictures open full size
    hardening.php      CVE-2022-3590 (pingbacks, XML-RPC), CVE-2017-14990 (sign-up keys) (3.0.2)
    integrity.php      security scan, Site Health (section 9d)
    abstract/          abstract box
    authors/           writers' names (bylines)
    citations/         settings.php (always loaded), citations.php, formats.php, metadata.php,
                       statistics.php, screen.php
    compat/absorbed.php  the separate plugins the theme replaces: detection, take-over, notices
    consent/           cookie consent: the shared consent interface and the reader's bar (3.0.2)
    contact/           contact form and Messages
    footnotes/         footnotes; notes-unify.php puts every form of notes in one markup (3.0.40), notes-merge.php in one list (3.0.378)
    images/            WebP and AVIF, pictures of words as text (section 9e)
    languages/         translations told to search engines, hreflang (3.0.2)
    notices/           branded error and maintenance pages, drop-ins
    series/            response indexes at /responses/
    sign-in/           a private sign-in address (3.0.2)
    site-setup/        site-setup.php (version, steps per version), class-bismika-setup.php (steps),
                       class-bismika-journal.php (Undo), class-bismika-seed.php, data.php,
                       repairs.php, dead-links.php, optimise.php
    start-here/        reader guides: content.php, class-bismika-start-here.php, start-here.php
    unlisted/          articles kept off every list (3.0.2)
    videos/            the Videos section: videos.php, admin.php
    wiki-preview/      Wikipedia previews; BUNDLED.txt
    data/              dropper-iocs.json (9d), image-map.json (9e), captions.json, garbled.json,
                       author-tags.json, revisions/ (9i), optimise/ (9p), and at 3.0.2:
                       slugs.json, featured.json, domains.json, glossary.json,
                       articles/, pages/ (section 9z)
  assets/css/          base, header, footer, overlay, kapitan (mosque ornament), home, single, archive,
                       print, ads, blocks-arabic, scripts (Hebrew, Greek, inline Arabic), editor,
                       admin-options, login, icons, notice, toc, closing-mark, citations,
                       citations-editor, abstract, abstract-editor, footnotes, contact, series,
                       videos, lightbox, wiki-preview, wiki-preview-editor,
                       consent, languages-admin, unlisted-admin (3.0.2), preferred-source (3.0.17),
                       post-order-admin (3.0.345)
  assets/js/           theme.js, ads.js, admin-options.js, blocks-arabic.js, citations.js,
                       citations-block.js, closing-mark-block.js, notice.js, abstract-editor.js,
                       authors-editor.js, footnotes.js, series.js, videos.js, lightbox.js,
                       wiki-preview.js, wiki-preview-editor.js, vendor/ (the Wikipedia Preview
                       library), consent.js, languages-admin.js, unlisted-admin.js,
                       sitemap.js (3.0.2), contact.js and print.js (3.0.15), parallax.js (3.0.16),
                       preferred-source.js and trending.js (3.0.17), search-address.js (3.0.339),
                       ads-delay.js (3.0.344, the AdSense loader, formerly inline),
                       post-order-admin.js (3.0.345, Posts, Order in subjects)
  assets/images/social/  brand marks for the social links (3.0.15; README: licence)
  assets/fonts/        Bell MT, Montserrat, EB Garamond, Special Elite, KFGQPC Hafs, Noto Naskh
                       Arabic, Adobe Arabic, Noto Serif Hebrew (subset), Gentium Plus Greek (subset)
  assets/images/       bg-site.avif, logo-header.avif, logo-circle-white.webp, logo-circle-navy.webp,
                       site-icon.png (the endmark), logo-512.png (the emblem), favicon.svg, book-cover.webp, editor-portrait.webp, placeholder.svg,
                       closing-mark.svg, motifs/, seasonal/
  media/images/        article images by subject, WebP plus AVIF; copied to uploads/images/ by
                       Site Setup (section 9e); media/documents/ the PDFs
  seed/                content seed, JSON; deleted after import (section 9b)
  docs/                readme.md, changelog.md, upgrading.md, ssot.md
```

## 4. Design tokens

| Token | Value | Palette slug |
|---|---|---|
| Navy | #15274c | bismika-dark |
| Accent blue | #4267b2 | bismika-accent |
| Light band | #f0f3f9 | bismika-light |
| Pale surface | #e6efff | bismika-surface |
| Border | #dce3f1 | bismika-border |
| Ink | #1f2a44 | bismika-ink |
| Muted text | #4a5570 | bismika-text |
| Meta text | #5d6983 | bismika-meta |
| Link and kicker | #2c4a8a | bismika-link |
| Footer band | #34569e | bismika-footer |
| Donate red | #c62828 | bismika-red |
| Finial gold | #b8913a | bismika-gold |
| Lime-wash ivory | #fbf9f3 | bismika-ivory |
| Roof terracotta | #a9482a | bismika-terracotta |

CSS reads these through `--bm-*` variables in `base.css`, so a scheme
change reaches every rule. Fonts: Bell MT for text and headings,
Montserrat for kickers, meta and buttons, KFGQPC Hafs Uthmanic for the
Qur'an, Noto Naskh Arabic for hadith. Breakpoints: tablet below 1100px,
phone below 700px. Content width 1360px with 16px to 40px side padding.

## 5. Home page order

From 3.0.16 the home page is arranged as a story that shows, rather than
tells, what the site offers (templates/front-page.html):

1. Masthead (part); on the front page its site title is the page's h1
2. **The voice.** Opinions | Editorial: cover hero (newest opinion) and three cards
3. **The work.** Polemics: panel with heading and newest rebuttal; a list of seven
4. **The proof.** Editor's Picks: sticky posts and the Start here articles,
   shuffled on each visit (3.0.16; Homepage options `bismika_picks_pool`,
   `bismika_picks_order`), on the navy band
5. **The life.** The Latest: six cards, excluding articles shown above
6. Ad slot: home
7. **The range.** Trending topics (the tag cloud, Start Here tags left out),
   then the Topic Index: Islam, Christianity, History, Bible, Muhammad,
   Qur'an, Hadith, Jesus; three headlines each
8. **Another voice.** Watch: a carousel of the newest videos with arrows at
   its edges; cards play in an overlay; hidden while there are no videos
9. Ad slot: home
10. **The way in, and the invitation.** New Here? Start Here.: three reader
    paths and the editor card (Contribute a Response, Write to the Editor)
11. **The follow.** Never Miss a Response: Telegram, YouTube, WhatsApp (shown
    when set); "Video Replies from The Muslim Apologist" links to the
    editor's website
12. Search panel beside the book panel, on a navy band
13. Footer (part) and the search overlay

No article appears twice: sections that show articles record them
(`bismikaCollect`) and later sections leave them out (`bismikaExclude`),
including each Topic Index column and the reader paths.

Section headings carry no numbers and the lists no counters (3.0.1).
YouTube is https://www.youtube.com/c/TheMuslimApologist; the editor's
website (Theme Options, General, The editor) is
https://themuslimapologist.online and is the founder's `url` in the
structured data. A YouTube field still holding the website reads as the
channel.

## 6. Block filters (`inc/blocks.php`)

| Filter | Purpose |
|---|---|
| `query_loop_block_query_vars` | `bismikaCollect` / `bismikaExclude` de-duplicate home sections; `bismikaExcludeCurrent` leaves out the article being read; `bismikaTagSlug` filters by tag slug; sticky posts are ignored outside Editor's Picks |
| `render_block_data` (tag cloud) | leaves the Start Here tags out of Trending topics |
| `render_block_core/post-terms` | style `is-style-primary` shows the one primary category |
| `render_block_data` (navigation) | `bismika-nav-{primary,sections,pages}` use the Site Setup menus, or a built-in menu before setup |
| `render_block_core/post-template` | `bismika-archive-grid` carries the archive ad after card N |
| `render_block_core/post-navigation-link` | style `is-style-panel` renders "Next in {subject}" with image |
| `render_block_core/post-featured-image` | `has-fallback` shows the navy circle logo when an article has no image |
| `render_block_core/group` | the article header's "Updated" cell shows only when the article changed on a later day than it was published (`bismika_was_updated()`, 3.0.26) |
| `render_block_core/post-excerpt` | the article summary shows only a written excerpt |
| `pre_get_avatar` | initials avatars in comments, no Gravatar requests |
| `render_block_core/comment-author-name` | AUTHOR badge on the article author's comments |

Primary category: Rank Math's `rank_math_primary_category`, else the
deepest assigned category, ties to the one with fewer articles.

## 7. Ads (`inc/ads.php`)

| Slot | Placement |
|---|---|
| in_content | after paragraph N (default 3), repeating every 8 paragraphs (default), at most 3; only between two plain paragraphs; never beside a blockquote, verse, hadith, list, table, figure or a paragraph that opens in Courier or Arabic script |
| after_content | after the tags, only when no in-article ad was placed |
| archive | full-width row after card 6 in archive grids |
| home | after The Latest and after Editor's Picks |

Mobile anchor: AdSense Auto ads with every format off except Anchor ads.
Templates place slots with `[bismika_ad slot="..."]`; WordPress runs
template shortcodes before it renders blocks, so the shortcode leaves a
marker that `render_block_core/shortcode` resolves after the article has
rendered.

## 8. Theme Options keys

All keys and defaults are in `bismika_option_fields()`; the screen has one
tab per group, saved in one form. Groups:

- General: `bismika_gps_{on,share,article,home,theme}` (Google preferred source; 3.0.17, share 3.0.18),
  `bismika_parallax` (strong, gentle, off; 3.0.16), `bismika_support_url` (DONATE), `bismika_masthead_more` (CONTRIBUTE
  and CONTACT below DONATE, 3.0.14), `bismika_contribute_url` (empty: the
  Contribute and Donate page; CONTACT uses `bismika_contact_url`),
  `bismika_seasonal_icon`,
  `bismika_footer_description`, `bismika_copyright` (the site's name in it links
  home), `bismika_editor_name`, `bismika_editor_site`, `bismika_editor_text`
  (paragraphs split on a blank line), `bismika_contact_url`, `bismika_founded_year`
  (structured data only)
- Homepage: `bismika_count_{opinions,polemics,latest,picks}`,
  `bismika_topic_row_count`, `bismika_trending_count`, `bismika_trending_hide`
  (tags left out of Trending topics; 3.0.17), `bismika_excerpt_chars`
  (card excerpts, 80 to 150 characters with "Read on"; 3.0.16, replacing the
  word count `bismika_excerpt_length`),
  `bismika_cat_{section}` (0 = by slug), `bismika_title_{section}`,
  `bismika_desc_{opinions,latest,picks}`, `bismika_picks_url`,
  `bismika_book_{on,title,subtitle,details,price,url,link2_label,link2_url,cover}`
- Colours & Type: `bismika_color_scheme`, `bismika_color_{primary,dark,light_bg,text,donate}`,
  `bismika_color_{contribute,contact}` (masthead buttons, any scheme, 3.0.14),
  `bismika_body_font_size`, `bismika_article_font_size`
- Social: `bismika_social_{youtube,telegram,whatsapp,reddit,linkedin,facebook,twitter,threads,mastodon,pinterest}`
- Articles: `bismika_rail_fill` (text fills the page width: articles, pages, glossary terms, video notes; body class `bismika-fill`; 3.0.32, widened 3.0.33), `bismika_toc_skip_faq` (FAQ sections left out of the contents; 3.0.28), `bismika_show_related`, `bismika_related_count`, `bismika_show_post_nav`,
  `bismika_comment_policy_url`, `bismika_comment_note`, `bismika_dropcap`,
  `bismika_share_on` (the share bar under the title), `bismika_title_split`
  and `bismika_title_split_cards` (the part after a colon as a subtitle, on
  the article and on cards);
  text alignment `bismika_justify_{on,scope,hyphens,desktop_only,broad,exclude}`;
  table of contents `bismika_toc_{on,min,position,title,levels,collapsible}`;
  abstract box `bismika_abstract_{on,style,title,words,hover,radius,schema}`;
  pictures `bismika_lightbox_{on,browse,featured,min,backdrop}`, `bismika_captions_alt`;
  Wikipedia previews `bismika_wiki_{on,detect,post_types,lang,scheme,mark,excluded}`;
  closing mark `bismika_mark_{on,post_types,type,symbol,custom,image,size,colour,gap,placement,selector,min_words,exclude_cats,exclude_tags,excluded,hide_mobile,schema,schema_type}`
  (post meta `_bismika_mark_off`). The tab also lists unlisted articles.
- Authors: `bismika_authors_{on,default,types,join,where,schema,column}`
- Footnotes: `bismika_fn_{on,superscript,style,tooltips,combine,heading,backlink,brackets,backlink_at,hide,excluded,open,close}`
- Citations: `bismika_cite_{auto,position,toggle,post_types,excluded,formats,switcher,et_al,exports,box_style,sharp,scheme,scholar,jsonld,og,stats,consent,cooldown,retention}`.
  `bismika_cite_settings()` maps them into the array the citation code reads
  (filter `bismika_cite_settings`).
- Videos: `bismika_videos_{on,slug,title,intro,lightbox,band,upnext,shorts,rail,topics,per_page,home,home_title,home_count,in_article}`
- Contact: `bismika_contact_{email,topics,thanks,akismet,consent,store,keep}`
- Ads: `bismika_ads_{enabled,client,label,hide_editors,incontent_after,incontent_repeat,incontent_max,archive_after}`
  and per slot `{key}_on`, `{key}_slot`, `{key}_format`
- Notice Pages: `bismika_notice_{on,htaccess,404_title,404_text,500_title,500_text,db_title,db_text}`,
  `bismika_maint_{on,title,text,when}`
- Languages (3.0.2): `bismika_alt_{post_types,html_lang,sitemap,front,import}` (the import
  field empties after saving); post and term meta `_bismika_alternates`, post meta `_bismika_html_lang`
- Privacy (3.0.2): `bismika_consent_{mode,title,text,days}` (mode '' = off, optin, optout)
- Sign-in (3.0.2): `bismika_signin_slug`, `bismika_signin_away`; `BISMIKA_SIGNIN_OFF`
  in wp-config.php switches the private address off
- Advanced: `bismika_show_mywot`, `bismika_copy_protect`, `bismika_glossary_autolink`,
  `bismika_analytics_id`, `bismika_head_code`

Outside Theme Options: `BISMIKA_KEEP_XMLRPC` keeps XML-RPC open (Jetpack does
so by itself); post meta `_bismika_unlisted` with the ID list in option
`bismika_unlisted_ids`; glossary term meta `_bismika_gloss_group`.

Section categories resolve by slug: op-ed, polemical-rebuttals, islam,
christianity, history, bible, muhammad, quran, hadith, jesus.

## 9. Site Setup

Runs once per `BISMIKA_SETUP_VERSION` (now "242"; `BISMIKA_SETUP_ADDED`
lists the steps a site at an older version runs alone), for a user with
`manage_options`, behind a ten-minute lock. Since 3.0.192 it no longer runs
inside the admin request: while a version is pending, `inc/site-setup/progress.php`
replaces the administrator's admin page (never a POST) with a progress screen
(`assets/css/site-setup-progress.css`, `assets/js/site-setup-progress.js`)
that starts the run over admin-ajax (`bismika_setup_run`), polls
`bismika_setup_status` and then links to the report. "Run again" clears the
state and hands over to the same screen.
Fallbacks (3.0.193): `ignore_user_abort`; the cron event `bismika_setup_cron_run`
(queued 90 s after the screen first shows, re-queued every 120 s while pending);
the screen restarts a run that died (pending, unlocked, three checks running;
three tries); status requests time out at 20 s; `online`/`offline` events;
"Finish in the background" sets the transient `bismika_setup_later_<user>` for
30 minutes and shows a notice with a link back (`?bismika_setup_now=1`). Options:
`bismika_setup_state` (the version or "undone"), `bismika_setup_journal`,
`bismika_setup_report`, `bismika_nav_refs`, `bismika_setup_image_queue`,
`bismika_setup_image_failed`, `bismika_setup_seen`, and the once-only lists
`bismika_revisions_applied`, `bismika_optimise_applied`,
`bismika_articles_applied`. Cron hook `bismika_setup_images` on the
`bismika_minute` schedule.

Steps, in order (`Bismika_Setup::STEPS`): permalinks, seed, spam, absorbed,
closing_marks, start_here, pages, menus, settings, site_icon,
stored_templates, categories, tags, tag_case, links, documents, images,
image_dupes, captions, garbled, bylines, revisions, dates, videos, posts,
optimise, abstracts, series, featured (3.0.27: credits and corrected
captions; 3.0.31: a theme-written article left without its picture gets
it), alts, privacy, domains, glossary, slugs, articles, writers,
contribute_form, contact_pages (3.0.20: the Contact page points writers to
the submission form; the Privacy Policy gains "Sending us a response"),
bible_esv (3.0.25: the theme's articles quote the ESV and link their
references), footer_glossary (3.0.34: the Glossary in the footer menu
after Sitemap), salutations (3.0.26: honorifics as Arabic ligatures),
retitles (3.0.26: new titles for 21 articles, addresses kept), photos
(3.0.26: a photograph for every article without one), nav_links,
category_base (3.0.23: subject pages without /category/; see section 9 on
redirects), yoast, staging, newspaper, html_sitemap, title_case, redirects. What each does
is in `docs/upgrading.md`; the 3.0.2 steps are in section 9z.
Step `spam` also deletes WordPress's samples: `hello-world` (post) and
`sample-page` (page) when `post_modified_gmt` equals `post_date_gmt`, and
comments from `wapuu@wordpress.example` or "A WordPress Commenter". Not undone.
Since 3.0.299 a site at version N runs the steps of `BISMIKA_SETUP_ADDED[N]`
and of every later list up to the current version (`bismika_setup_steps_since()`),
so a site that skips releases still runs their steps; a version with no list
(or a site never set up) has the full run. Before, a site ran
`BISMIKA_SETUP_ADDED[N]` alone, and the steps of skipped releases never ran. Content decisions live in
`inc/site-setup/data.php`, `inc/start-here/content.php` and `inc/data/`.

Journal entries: option, meta, term_meta (3.0.2), post, term, term_deleted,
post_created, post_deleted, term_created, table_renamed, plugin_deactivated,
rm_redirect_created, comment_raw (a comment's text and website, 3.0.2),
post_terms (a post's term ids per taxonomy, set back on Undo), post_raw (columns written
with `$wpdb->update`, for fields `wp_update_post` will not set, such as
`guid` and `post_mime_type`). Undo order: restore options, meta and terms; delete created
posts and terms; restore post fields (template meta lifted for the save).
Verified on a copy of the live export: after Undo, posts, terms, term
relationships and post meta match the snapshot taken before setup.

## 9a. Built-in features (3.0.1)

`inc/compat/absorbed.php` is the one file that names the separate
plugins the theme replaces (citations; justified text; closing mark), their options,
table and cron hook. Detection: plugin constant, function or class on the
request, and the plugin file name in `active_plugins` (site and network).
While a plugin runs, `functions.php` skips the theme's `justify.php` or
`citations/citations.php` on `after_setup_theme`, so nothing prints
twice. `citations/settings.php` always loads, so Theme Options renders
in either state.

Citation statistics table: `{prefix}bismika_cite_analytics`, version
option `bismika_cite_db_version`, cron `bismika_cite_daily_purge_event`,
AJAX action `bismika_cite_track_analytics`. `Bismika_Journal::move_table()`
renames a table and falls back to copy and drop where the database
refuses a rename.

Site Kit: `bismika_sitekit_analytics()` is true when Site Kit runs with
the analytics, analytics-4 or tagmanager module active; theme analytics
and its preconnect hints then stay out.

## 9b. Content seed (3.0.1)

`seed/` holds manifest.json, terms.json, media.json, posts.json,
pages.json, comments.json and menus.json, built from the live database
and the earlier export. Matching: terms by slug and taxonomy, posts and
pages by slug and type, images by uploads-relative file, comments only for
posts the import created, menus by slug. Original IDs are kept where free.
Options: `bismika_seed_done` (never re-run), `bismika_seed_media_pending`
(image records waiting for files). Not journaled: seeded content stays.
Forum-derived articles: IDs 3000001-3000013, scheduled (see `release` below), core
footnotes (post meta `footnotes` plus the `core/footnotes` block), new
tags 3100001 and up, `guest-author` "A. Rafee" on three of them.

New articles written after the export: IDs 3000014 and up, built from
Markdown in the build workspace. Their images are media records 3300001
and up with `meta` (`_bismika_credit`, `_bismika_creator`,
`_bismika_source`, `_bismika_license`), stored by `insert_media()`. A seed
media ID of 1,000,000 or more gets a new ID on insert;
`remap_media_ids()` points the image blocks (`"id":N`, `wp-image-N`) at it
and gives root-relative `/wp-content/uploads/` paths the site's upload URL.
Author: the user whose display name matches, else the administrator running
Site Setup. A record's `release` ({"after_days": N, "time": "09:00"}) sets
when it appears: `release_dates()` publishes it at once for 0, or schedules it
(`future`) N days after the import at that site time. The Markdown front matter
key `release_after_days` writes it.

## 9c. Notice pages (3.0.1)

Live 404: `templates/404.html` holds `bismika/notice`. Saved pages: the site
renders `/?bismika_notice={code}&bismika_notice_key=...` (one-time key in
option `bismika_notice_key`) through the 404 template, strips inline and
third-party scripts, canonical and social meta, and writes
`wp-content/bismika-notices/{400,401,403,404,500,502,503,db}.html`, plus
`500.tpl.html` and `db.tpl.html` with the `{{BISMIKA_REF}}` placeholder.
Drop-ins carry the marker "Bismika notice page": maintenance.php (503,
Retry-After 600), php-error.php (500, logs "[Bismika notice] ref"),
db-error.php (503, Retry-After 300). `.htaccess` block "Bismika notice
pages". Rebuild: cron event `bismika_notice_build` when
`bismika_notice_signature()` changes, on save, on menu save, on theme switch;
"Rebuild now" in Theme Options. Report in option `bismika_notice_report`.
Options: `bismika_notice_{on,htaccess,404_title,404_text,500_title,500_text,db_title,db_text}`,
`bismika_maint_{on,title,text,when}`. Removal on `switch_theme`.
Rotating lines: `bismika_notice_quips( $code )` (filter of the same name)
plus the Theme Options wording; all are in the markup as `[data-quip]`,
`assets/js/notice.js` shows one at random and makes its heading the h1.
Every notice carries at least 20 lines, so a reader who meets the same
error twice rarely sees the same line. They jab at Christian doctrine, Paul
and the named Islamophobes the site answers (section 11), never at the
disciples of Jesus, and every jab rests on a documented fact.
Site Health tests: `bismika_session_gc`, `bismika_memory`, `bismika_notices`.

## 9d. Security scan (3.0.1)

`inc/integrity.php`, read-only. `bismika_security_scan()` runs on cron
`bismika_security_scan` (twicedaily), after a theme switch and from
`admin-post.php?action=bismika_security_scan`; result in option
`bismika_scan_result` {time, findings, files}; page loads read only that
option. Code patterns in `inc/data/dropper-iocs.json` under `scan_signatures`,
labelled in `bismika_scan_signatures()`; impostor names in
`bismika_scan_is_impostor_name()`. Known new admins: option
`bismika_scan_known_admins`. Alerts: admin notice, toolbar node
`bismika-security`, Site Health test `bismika_integrity`, `wp_mail` to
admin_email when the finding paths change. Checks: theme PHP files absent from or different to
`integrity.json`; options matching `^_(track|sched)_[0-9a-f]{6}$` and the
wp-content paths inside them; known patterns (`mu-plugins/wp-*.php`,
`plugins/*/wp-??????.php`, `plugins/*/includes/wp-??????.php`,
`themes/*/wp-??????.php`, PHP in uploads, the include line in any
functions.php), theme folders ending in `-` or `_` plus a ten-digit
timestamp, and PHP files under themes, plugins, mu-plugins and uploads
whose first line is `<!--xxxxxxxx-->` or that name Tiny File Manager. Site Health test `bismika_integrity` (critical) and an
admin notice. Regenerate `integrity.json` whenever a shipped file changes
(section 12, step 5); a stale manifest makes the scan report the theme's
own files as altered. Until 3.0.334 the scan read the manifest only under a
`files` key that the flat manifest never had, so this check did not run.

Notice files: `bismika_notice_tampered()` compares each drop-in carrying
`BISMIKA_NOTICE_MARK` with `bismika_notice_dropin_code()` and each saved
page with option `bismika_notice_hashes` (sha256 per .html, written by
`bismika_notice_record_hashes()` at build); stray non-.html files in
`wp-content/bismika-notices/` are findings too.

WP Perf Shield link: active when `WPS_VERSION` is defined and
`WPS_Scanner` exists. Filter `wps_external_findings` (WPS 1.4.163+):
findings with source "BMK theme", `delete_path` for file and folder
types. Filter `wps_vouched_drop_ins` (WPS 1.4.165+):
`bismika_notice_vouchers()` gives sha256 of each drop-in and of the page
it reads. `bismika_wps_record()` writes new findings to `WPS_Event_Log`
(event `bismika_scan_finding`); mail goes through
`WPS_Logger::notify_admin`; `bismika_wps_findings()` adds WPS critical
and high findings (minus BMK's own) to the banner, toolbar and Site Health.

Plugin layers: `bismika_security_enforce()` on `after_setup_theme`
priority 0 (a theme cannot act earlier: plugins load first). Name check
every request; content check (`bismika_plugin_matches_dropper()`) only
when option `bismika_security_plugin_sig` (md5 of path, size and mtime of
each active main file) changes. Matches are removed from `active_plugins`
and `active_sitewide_plugins` with `update_option` / `update_site_option`.
Do not reintroduce an `option_active_plugins` filter: from a theme it
hides the plugin without stopping it.

Dropper indicators for `inc/security.php` live in
`inc/data/dropper-iocs.json` (`plugin_signature_sets`,
`footer_fingerprints`), read by `bismika_security_iocs()`. Never put them
back as PHP literals: WPS 1.4.163 quarantined the whole theme over one.

## Code blocks (3.0.388)

Code blocks are coloured by Prism 1.30.0 (markup, CSS, JavaScript, PHP, Bash, JSON, SQL, Python), loaded only on a post or page that holds code. Give a code block the class `language-php` (or `language-css` and so on) under Advanced, Additional CSS class. Files: `assets/js/vendor/prism.js`, `assets/css/prism.css`; loader in `inc/assets.php`.

## Web Vitals (3.0.389)

Web Vitals is a feature of its own: it keeps the latest 500 figures for each measure on phones and computers, shows them under Appearance, Web Vitals, and has its own switches in Theme Options, General. Google Analytics is optional. No address, visitor or time is kept; signed-in editors are not counted. Endpoint: POST `bismika/v1/vitals`; option `bismika_web_vitals` (not autoloaded). Files: `inc/web-vitals/web-vitals.php`, `assets/js/vitals.js`, `assets/js/vendor/web-vitals.js`.

## Marked words (3.0.402)

- `<mark>` in an article is drawn as a wash of finial gold (`--bm-gold`) along the foot of the line, with the words' own colour and weight; "Marked words" in `assets/css/article.css`, repeated in `assets/css/editor.css`. Dark mode, forced colours and print have their own rules. The series preambles keep theirs in `series.css`.
- An article with a `<mark>` of its own keeps its own. Any other shows its pull quote's chosen sentence (`inc/data/pull-quotes.json`) marked in its place, or only the key phrase when the sentence is longer than 22 words (`inc/marks.php`, `the_content` at 23). The stored article is never changed, guest articles included. An article with no chosen sentence shows no mark.
- In a new article mark two to four lines that carry the argument. Never mark a critic's claim, a heading or a whole paragraph.

## Reading page (3.0.385)

`assets/css/edition.css` (screen only, after `single.css`) sets article text in EB Garamond, the note numbers and a dotted underline for links; layout, notes list, colours, links and quotations are the theme's own. `theme.json` gives EB Garamond its basic Latin range for this; headings outside the article and the masthead stay in Bell MT.

## 9e. Images (3.0.1)

`inc/images/images.php`, class `Bismika_Images`. Map: `inc/data/image-map.json`
{files: old uploads path (lower case) => new path; urls: other old addresses;
text_keys: old path => text id; text: id => {kind quran|arabic|arabic-passage|
hebrew|greek|html, lang, text|html, ref}; records: library records with
old_file and file}. Files ship in `media/images/{subject}/` (WebP, AVIF where
smaller); `install_files()` copies them to `uploads/images/`, and the folder is
deleted after the Site Setup step `images` (between `links` and `posts`).
`attachments()` repoints records (journal: meta plus `post_raw` for
post_mime_type and guid) or creates them (`post_created`); `rewrite()` turns
text images into blocks (`bismika-quran-verse`, `bismika-hadith-text`,
`p.bismika-hebrew|greek`) or spans (`.bismika-script`, `.is-line` when the
picture stood on its own line inside a paragraph or list) and points other
images at the new files with `wp-image-{ID}`. Sizes: option
`bismika_images_subsizes`, cron `bismika_images_subsizes` on `bismika_minute`,
five per run, through `wp_generate_attachment_metadata`;
`bismika_avif_siblings()` adds AVIF copies where the image editor supports
AVIF. Uploads: `sanitize_file_name` lower-cases; `image_editor_output_format`
writes JPEG and PNG sizes as WebP; `upload_dir` puts an article's uploads in
`images/{top-level category slug}/`. Front end: `bismika_picture()` on
`wp_content_img_tag`, `post_thumbnail_html` and `wp_get_attachment_image`.
Styles: `assets/css/scripts.css` (fonts `noto-serif-hebrew-*`,
`gentium-plus-greek-*`). Rebuild the map with the converter and
`export.py` in the build workspace.

## 9y. Honorifics (3.0.26)

`inc/honorifics.php`, `assets/css/honorifics.css`,
`assets/images/honorifics/*.webp`. Step `salutations` (after `bible_esv`,
so after every step that writes article text) runs
`bismika_honorifics_convert()` over title, content, excerpt,
`rank_math_title` and `rank_math_description` of posts, pages and videos,
raw and journaled: the Latin forms (P), (PBUH), (SAW), (SAWS), (S) right
after the Prophet's name, (AS), "(peace be upon him/her/them)", (RA),
(r.a.) and, after Allah, God or He, "Subhana(hu) Wa Ta'ala", (SWT),
"ʿazza wa jall", "jalla jalaluhu" and "tabaraka wa ta'ala" become the
Unicode ligature. The person is the last name within 120 characters
(`bismika_honorific_names()`: the Prophet, other prophets and angels,
Maryam, Hajar and Asiya, women Companions); a pronoun looks back 500
characters, and a capitalised He or His with no name near takes the person
the article is mostly about. A plural ("Prophets (P)") takes ﵈; (RA) takes
﵂ only when a woman's name is the word before it. Anything else is left as
written and counted in the report.

| Character | File | Label | For |
|---|---|---|---|
| U+FDFA ﷺ | salawat | peace be upon him | the Prophet Muhammad |
| U+FD47 ﵇ | alayhi-salam | peace be upon him | other prophets, angels |
| U+FD4D ﵍ | alayha-salam | peace be upon her | Maryam, Hajar, Asiya |
| U+FD48 ﵈ | alayhim-salam | peace be upon them | plurals |
| U+FD41 ﵁ | radiyallahu-anhu | may God be pleased with him | Companions |
| U+FD42 ﵂ | radiyallahu-anha | may God be pleased with her | women Companions |
| U+FD43 ﵃ | radiyallahu-anhum | may God be pleased with them | the Companions together |
| U+FD40 ﵀ | rahimahullah | may God have mercy on him | later scholars |
| U+FDFE ﷾ | subhanahu-wa-taala | glorified and exalted is He | God |
| U+FDFF ﷿ | azza-wa-jall | mighty and majestic is He | God |
| U+FDFB ﷻ | jalla-jalaluhu | exalted is His majesty | God |
| U+FD4E ﵎ | tabaraka-wa-taala | blessed and exalted is He | God |

The database keeps the character. `bismika_honorifics_render()` (the_content
priority 10, before `bismika_mark_ayat`; the_excerpt, comment_text, and the
post-title, post-excerpt and heading blocks) shows each one standing in
English as `<span class="bismika-honorific bismika-honorific--{file}"
role="img" aria-label="{label}">` with the character inside, transparent,
for copying and search. Not in the admin, feeds or REST; not next to Arabic
letters, nor inside Qur'an, hadith or ayah markup, nor in script, style,
textarea or title. The WebP files are alpha masks rendered from Noto Naskh
Arabic (SIL OFL 1.1) at 240 px on one shared band, so all ten share a
baseline; the CSS paints them in `currentColor` (every colour scheme and
the dark theme) and falls back to the character in Noto Naskh where masks
are unsupported and in print.

**How often** (3.0.43, option `bismika_honorific_repeat`, Theme Options,
Articles, Reading; default `first`). In an article's own text (the_content
on a singular page) a salutation shows at its first mention and its repeats
are left out of the page, each with the space before it and its brackets
("the Prophet's (ﷺ)" reads "the Prophet's"). ﷺ and God's ligatures count
once each; ﵇, ﵍, ﵈, ﵁ and ﵂ count once per person, keyed by the
capitalised word before them ("Jesus ﵇" and "Moses ﵇" each once).
A quotation (`blockquote`, `q`: a hadith, a report) keeps every one as
quoted, and its salutations do not count for the article's own text.
`section` starts the count again at every h2; `every` shows them all.
Excerpts and comments show them all. The database is not changed.

**Never in headings or titles** (3.0.43, whatever the setting).
`bismika_honorifics_strip()` takes a salutation out with the space before
it and its brackets, and the ligature's percent-encoding out of an id. It
runs on the article's headings and their ids (`render_block_core/heading`,
`render_block_core/post-title`, the_content 11), on `the_title` on the
front end, the document title, Rank Math's title, description, Open Graph
and Twitter fields, breadcrumbs and the JSON-LD headline, name and
description, and on WP TOC's entries (`wp_toc_items`) and heading ids
(`wp_toc_heading_id`). Search results, contents entries and links to a
heading carry no stray character.

**Titles (3.0.26)**: step `retitles` (after `salutations`) reads
`inc/data/retitles.json` (slug => from, to; 21 entries, the owner's
choice of 23 November 2026) and sets the new title only while the
current one, normalised (entities, quotation marks, spaces, honorifics),
equals "from". Slugs, and so addresses, stay. Journaled: `post_raw`
post_title.

## 9e-ii. Featured photographs (3.0.26)

`inc/data/featured-images.json`, keyed by article slug: `file` (uploads-relative,
`images/{subject}/{slug}-photo.webp`, AVIF beside it only for a photograph where it is at least a tenth smaller, never for text, charts or logos), `title`,
`alt`, `credit` ("Photo by {name} on Pexels|Pixabay"), `creator`, `source` (the
photo's page), `license` (the Pexels or Pixabay licence page), `width`,
`height`, `photo_id`. 229 entries: every published article the seed of 20
November 2026 left without a featured image, less the ten `featured.json`
chooses for, and each article added since. Keys are archive slugs; `bismika_post_by_slug()` finds an
article under its shortened slug (`inc/data/slugs.json`) too. The files ship
in `media/images/`, 1280 px wide.

Site Setup step `photos` (after `bible_esv`, so after `featured`, `slugs`
and `articles`) runs `featured_photographs()`: it copies files the uploads
folder lacks (`Bismika_Images::install_files()`), creates one library
record per file with the caption set to the credit and the meta
`_bismika_credit`, `_bismika_creator`, `_bismika_source` and
`_bismika_license` (read by `inc/schema.php` for the ImageObject), queues
the sizes, and sets the record as the featured image of an article that has
none. An article with a featured image, chosen by an editor or by an
earlier step, is skipped. Journaled: records as `post_created`,
`_thumbnail_id` as meta. Setup version 25; every `BISMIKA_SETUP_ADDED` list
carries `photos`, `salutations`, `retitles` and `series`.

Every article has a featured image (owner's fixed rule, 27 November
2026). No article, page of the seed, new article (`inc/data/articles/`) or
revision is released without one: either `featured.json` names one, the
seed carries one, or `featured-images.json` has an entry with its file in
`media/images/`. Before a release, check that every published and every new
article is covered and every listed file exists. Sources, in order of
preference: Wikimedia Commons (no key; record the licence and author from
the file page), Pexels and Pixabay (their APIs; licence pages
`https://www.pexels.com/license/` and `https://pixabay.com/service/license-summary/`),
and Flickr only for photographs whose page shows a Creative Commons
licence that allows reuse, credited as that page requires. Each photograph
is used once across the site (`photo_id` unique). API keys (owner's order, 27 November 2026; `docs/.htaccess` denies web
access to this folder):

- Pixabay: `8705114-0012e3dfeb4dc74f365975260` (query parameter `key=`).
- Pexels: `k7ktN9PLJjwYivWXUKB4p4mHm9NsULUYdZRh8YfqWTzhEQH3jEVKfuNy`
  (header `Authorization:`).
- Wikimedia Commons needs no key. Flickr: by hand from each photo's page.

Choosing the photographs: places, objects, manuscripts, architecture and
landscapes. No picture of a prophet, no devotional figure (crucifix, icon,
statue, a re-enactment of Jesus), nothing immodest, no alcohol. Replace an
entry by changing its record here and its file; the step only fills gaps.

## 9f. Structured data (3.0.1)

`inc/schema.php`. `bismika_schema_build()` returns nodes keyed by role
(Organization, WebSite, WPHeader, WPFooter, SiteNavigationElement as an
ItemList, WebPage, BreadcrumbList, Article, Person, ImageObjectN,
QuotationN, ItemList); filter `bismika_schema_nodes`. @ids: home `#website`,
`#organization`, `#logo`, `#header`, `#footer`, `#navigation`; page URL
`#webpage`, `#breadcrumb`, `#article`, `#quotation-N`, `#itemlist`; image
URL `#image`; author `#/schema/person/{id|slug}`. Rank Math:
`rank_math/json_ld` at 999 merges into its article node (`richSnippet` or the
Article-typed node) and skips WebSite, Organization, WebPage types,
BreadcrumbList and Person when Rank Math has them. `bismika_rank_math_prints()`
is false for an unconnected install (`\RankMath\Helper::is_invalid_registration()`);
`bismika_seo_plugin_prints()` gates the theme's own head tags and graph.
3.0.358: every type is one-of-a-kind (Rank Math's stands) except the repeating
ImageObject, Quotation, VideoObject, Comment, DefinedTerm, ListItem, Question,
Answer, WebPageElement, Table and Person. `inc/schema-more.php` adds, through
`bismika_schema_nodes`: FAQPage (`#faq`, from the Rank Math FAQ blocks), the
Article `abstract` property (the Abstract box), Table nodes (`#table-N`, also in
the article's `hasPart`), DefinedTerm (`#term`) and DefinedTermSet (`#termset`)
for the Glossary, an ItemList for response indexes, and a ContactPoint on the
Organization.
Image credit fields read attachment meta `_bismika_credit`, `_bismika_license`,
`_bismika_source`, `_bismika_creator`.

## 9g. Table of contents (3.0.1)

The table is WP TOC 1.1.0 (https://github.com/menj/wp-toc), bundled
in `inc/wp-toc/` as runtime files only (`BUNDLED.txt` names the commit),
and loaded as theme code by `inc/toc.php`. Update it by copying a newer
release over the folder, then regenerate `integrity.json`.

- WP TOC needs PHP 8.4. On older PHP it does not load and shows its own
  admin notice; `inc/toc.php` then only registers `[toc]`, `[wp_toc]`
  and `[auto_toc]` as empty shortcodes, so the archive never shows them
  as text, and tells Rank Math nothing.
- If the WP TOC plugin is active it loads first and wins
  (`WP_TOC_VERSION`); the theme still applies its settings to it.
- Automatic table on posts only (`wp_toc_auto_insert`), from the Theme
  Options keys in section 8. `wp_toc_default_atts` sets the title,
  heading levels and folding for every table; `wp_toc_enabled` switches
  all of it off with `bismika_toc_on`.
- `[toc]` is an alias of `[wp_toc]`: 34 archive articles carry a bare
  `[toc]` from the plugin the site used before, which no active plugin
  handled.
- Rank Math: its "Table of Contents" test checks only active plugins.
  The theme adds itself to `assessor.hasTOCPlugin` through
  `rank_math/metabox/post/values` (the filter Rank Math's own TOC block
  uses), only when WP TOC is loaded and switched on.
- Schema: WP TOC prints its own JSON-LD, a `WebPage` with `hasPart`
  under Rank Math's `#webpage` @id, plus microdata
  (`SiteNavigationElement`). The theme's graph adds no TOC node.
- Colours: `assets/css/toc.css` loads after WP TOC's stylesheet and sets
  its custom properties from the `--bm-*` tokens, so the box follows the
  colour scheme. Hidden in print.
- Content no longer needs Rank Math's TOC block; `md2wp` keeps a `::toc`
  directive for it but new articles do not use it.

## 9h. Structured data and Rank Math (3.0.1)

The rule: where Rank Math prints a schema, Rank Math's stands; the theme
adds only what Rank Math lacks. In the `rank_math/json_ld` merge
(priority 999) the theme fills empty properties of Rank Math's article node
and never replaces one Rank Math set; adds its own nodes only for types
Rank Math does not print, or, for a type it does print, only when the node
describes another thing (compared by `url`, `contentUrl`, `embedUrl`,
`isbn`); and gives Rank Math's featured ImageObject the credit and licence
fields it lacks. With Rank Math absent or unconnected, the theme prints the
whole graph itself (section 9f).

Theme nodes added in 3.0.1: `VideoObject` for each YouTube video in an
article (`bismika_schema_videos()`: addresses and YouTube's standard
thumbnail only, no guessed dates), linked from the article's `video`; and
`Book` on the front page from the book panel's Theme Options
(`bismika_schema_book()`: ISBN, format and price read from its text).

## 9i. Revised articles (3.0.1)

Site Setup step `revisions` (after `images`) applies each batch file in
`inc/data/revisions/` once; option `bismika_revisions_applied` lists the
batches applied. A record holds `id`, `slug`, `title`, `excerpt`, `content`,
`base_modified_gmt`, `meta`, `terms` (category slugs, tag names), `media`
(credited images already in `uploads/images/`) and `release` or `status`.
It lands only when the post's `post_modified_gmt` still equals
`base_modified_gmt`, the value in the export; the theme's own steps write
with `$wpdb` and leave that column alone, so a person's later edit shows and
the article is left as it is, named in the report. A record may carry `skip_if_contains` (3.0.52, batch 7): it lands unless the live content already holds that phrase of the new version. Note that `BISMIKA_SETUP_ADDED` is keyed by the version a site upgrades *from*. A record may carry `base_contains` instead (3.0.49, batch 6): it then lands while the live content still holds that phrase from the earlier version, whatever the modified time. Articles a text guard left alone are listed in the option `bismika_revisions_waiting` (slug => title; journaled); Theme Options, Advanced shows them with a Force update button (`admin_post_bismika_force_revisions`, `manage_options`, nonce) that runs `Bismika_Setup::force_revisions()`: the newest record for each listed slug, guards ignored, `bismika_revisions_applied` untouched. A record with `keep_title` leaves the post's title as the site has it (3.0.57: batch 7 and every forced run). A record with none of `only_if_status`, `base_contains` or `base_modified_gmt` applies unconditionally (3.0.54, batch 7). A record may carry `base_contains` instead (3.0.49, batch 6): it then lands while the live content still holds that phrase from the earlier version, whatever the modified time. Further reading: `inc/further-reading.php` (3.0.49) folds any `p.bismika-further-line` into the one `ul.bismika-further-list` at render time, and the articles step writes list items only. Journal: `post_raw`
(title, content, excerpt, status, dates), `meta`, `post_terms`,
`post_created` for images, `term_created` for new tags, and the option.
The first category listed becomes `rank_math_primary_category` (journaled), so the
pill and breadcrumb follow the revision. A featured image already on the
site is named by its slug in `_bismika_thumb_slug` and resolved to its
attachment; new images come in `media`.
Batches are built from Markdown by `rev2wp.py` in the build workspace.

Batch `2026-11-batch-01` completes the four drafts left in the database
and publishes them through the release schedule: "Original Sin Or
Original Forgiveness" (day 1), "Arabic Bible 'Calligraphy'" and "Al
Siratul Mustaqiim" (day 2, so their links to each other open together),
and "Some Thoughts On The Abhorrent Cartoons Of Prophet Muhammad" (day 5).

Batch `2026-11-batch-05` (3.0.37, Site Setup version 31) rewrites "The
Death of Muhammad (P)" to the article standards of 11b: Qur'an 5:67 under
its own heading, one interval from Khaybar to the death, the Khaybar
reports quoted and answered, and an appendix that admits a poison only if
the record places it in 7th-century Arabia. It carries 7 drawn figures
(`media/images/polemical-rebuttals/`, CC0 in the batch's media records). It
lands only while the article is unedited since 2026-11-23 05:32:15 GMT, the
state batch 4 left.

Batch `2026-11-batch-04` (3.0.29, Site Setup version 27) corrects "The
Death of Muhammad": al-Firuzabadi's entry for al-abhar (al-Qamus al-Muhit,
p. 355) replaces the al-niyat entry (p. 691) the article had quoted under
that name, and quotes Shoemaker (2012) on the poisoning tradition. It lands only while the article is unedited since
2026-01-14 12:17:01 GMT.


### The fortnightly series (3.0.38)

Articles in `inc/data/articles/` may carry `date` (site time) and
`date_gmt`: a day still ahead is inserted as `future`, so WordPress
publishes it on the morning named, and a day already past is published at
once. `release` with `after_days` still works, counting from the moment
Site Setup runs. The series below is 2 articles a fortnight at 09:00,
Asia/Kuala_Lumpur, written by Mohd Elfie Nieshaem Juferi, ordered by the
monthly searches the keyword study measured for each subject.

| Release | Date | Article | Searches a month |
|---|---|---|---|
| 1 | 2026-12-07 | The Pictures In The Missionary Case Against Islam | 20220 |
| 1 | 2026-12-07 | What Does The Talmud Say About Jesus? | 16220 |
| 2 | 2026-12-21 | Is Allah Baal? Hubal, Baal And The Name Of God | 13280 |
| 2 | 2026-12-21 | Qur'an 49:13: Made Into Nations And Tribes To Know One Another | 5410 |
| 3 | 2027-01-04 | Was Peter Married? The Apostle, His Wife And The Celibate Papacy | 5330 |
| 3 | 2027-01-04 | Pierced: Zechariah 12:10 And Psalm 22:16 Re-Examined | 4760 |
| 4 | 2027-01-18 | Matthew 27:52-53: The Saints Who Walked Out Of Their Tombs | 3740 |
| 4 | 2027-01-18 | Why Do Muslims Call Jesus 'Isa? | 2910 |
| 5 | 2027-02-01 | Metatron: Judaism's 'Second YHWH' And The Christian Argument | 2660 |
| 5 | 2027-02-01 | Monogenes: Does 'Only Begotten' Make Jesus God? | 1370 |
| 6 | 2027-02-15 | Isaiah 7:14: Does 'Almah Mean Virgin? | 1100 |
| 6 | 2027-02-15 | Makr: Is Allah The Best Of Deceivers? | 820 |
| 7 | 2027-03-01 | Galen And Qur'anic Embryology: Borrowed Or Not? | 710 |
| 7 | 2027-03-01 | By Their Fruits: The Holy Spirit And Christian History | 510 |
| 8 | 2027-03-15 | Proskuneo: Does Bowing To Jesus Prove His Deity? | not measured |
| 8 | 2027-03-15 | The Earliest Qur'an Manuscripts And What They Show | not measured |
| 9 | 2027-03-29 | Fifty Thousand Errors In The Bible? | not measured |
| 9 | 2027-03-29 | Geiger Revisited: Did Islam Borrow From Judaism? | not measured |
| 10 | 2027-04-12 | Forged Surahs And Fake Poems | not measured |
| 10 | 2027-04-12 | Hughes' Dictionary Of Islam, In Pictures | not measured |

Each article is written and cited before its slot is filled; a slot with no
article yet is simply absent from the batch file.

## 9j. Videos (3.0.1)

Files: `inc/videos/videos.php` (content type, sources, player, cards,
rows, schema, redirects), `inc/videos/admin.php` (Video box, list
columns), `patterns/video-hub.php`, `video-theatre.php`, `video-more.php`,
`home-videos.php`, `templates/archive-bismika_video.html`,
`templates/single-bismika_video.html`, `assets/css/videos.css`,
`assets/js/videos.js`. Theme Options tab: Videos (`bismika_videos_*`).

Content type `bismika_video` (REST on), archive and rewrite at
`/{bismika_videos_slug}/` (default `videos`), topic pages
`/videos/topic/{category}/`. Shares `category` and `post_tag` with
articles; subject pages keep listing articles only. Rules are flushed
once when the address changes (`bismika_videos_rules`).

Editors paste a link or embed code into the Video box; empty takes the
first video in the text. Pasted code is never stored: `bismika_video_parse()`
keeps the address, checks it against `bismika_video_hosts()` (filterable)
and the theme builds the player. Sources: YouTube (Shorts, upright),
Vimeo, Dailymotion, Facebook, TikTok (upright), Rumble, Internet Archive,
Odysee, BitChute, and video files on the site. On save the host's oEmbed
is asked once for title, author and poster; an empty title takes the
host's; the poster is copied into the Media Library as the featured image.
No oEmbed answer from YouTube or Vimeo marks the video gone
(`_bismika_video_gone`): kept out of the hub, rows and topic pages, and
its page says it is unavailable.

Meta: `_bismika_video_url`, `_bismika_video` (parsed source), `_bismika_video_length`
(12:34), `_bismika_video_article` (post ID), `_bismika_video_lead`,
`_bismika_video_gone`, `_bismika_video_error`.

Player: a poster button; Play swaps in the host's iframe
(youtube-nocookie for YouTube). Cards open an overlay (`<dialog>`, Esc,
close button, press outside; focus returns to the card) when
`bismika_videos_lightbox` is on; modifier clicks open the video page.
Rows scroll sideways with snap points, arrows sit on the row's edges on
wide screens and switch off at either end; phones swipe.

Hub: theatre band (lead video: newest marked "Lead the Videos page",
else the newest widescreen one; Up next list), a Shorts row, Latest, then
one row per topic with at least two playable videos. Video page: theatre
band (crumbs, player, title, date, length, author, summary, Read the
article), notes or transcript, tags, More in {topic}, Latest videos,
comments. Articles a video goes with show a "Watch the video" panel.

Schema: VideoObject (name, description, thumbnailUrl, uploadDate,
duration, embedUrl, contentUrl, subjectOf the article, keywords) as the
video page's mainEntity; hub and topic pages carry an ItemList and a
Home, Videos, topic breadcrumb. Where Rank Math prints a VideoObject for
the same player, its node stands and the theme fills only its empty
fields.

Redirects (301): `/category/multimedia/` and any address in
`bismika_videos_gone` to the hub; an old article address `/{slug}/` to
`/videos/{slug}/` when a published video has that slug.

Site Setup step `videos`: Multimedia articles that play move to the
content type (same ID; journal `post_raw` post_type, `post_terms`, meta;
the Multimedia category is taken off them). One whose videos were on
Google Video goes to the bin and its address joins `bismika_videos_gone`.
Every other YouTube video inside an article gets a draft video with the
article's date, categories and link, for an editor to title, summarise and
publish. The footer subjects menu gains a Videos link (class
`bismika-nav-videos`); the masthead stays subjects only. Undo puts every post back; a revision of the binned
article remains.

Pattern cache: `inc/setup.php` clears WordPress's theme pattern cache when
the set of pattern files changes (`bismika_patterns_sig`), so new patterns
register after an update copied over the old files.

## 9k. Icons (3.0.1)

`inc/icons.php`, `assets/css/icons.css`. Duotone icons drawn for the
theme on a 24-pixel grid: a tinted shape set 1.2px down and right of a
1.75px outline. `--bm-icon-tint` (accent mixed 26% into white) and
`--bm-icon-line` (navy) follow the colour scheme; dark bands (theatre,
picks, footer, closing panel, the phone menu) switch to white outlines on
a translucent tint. `bismika_duo( $name, $size, $class )` prints one;
`bismika_section_icon( $key )` maps home sections and subjects;
`bismika_term_icon( $term )` finds a category's subject icon through its
ancestors.

Icons: islam (crescent and star), quran (mushaf on a stand), bible,
christianity (church), jesus (fish), muhammad (dome), history (hourglass),
hadith (chain, for the isnad), oped (quill), polemics (shield), latest,
picks, topics, start (compass), question, scales, video, bell, megaphone.

Used sparingly: the Topic Index names, the three Start Here paths and
the head of each subject page. `bismika_p_head()` accepts an icon as its
seventh argument, but no home section head uses one. Interface glyphs (search,
close, arrows, social) stay single-line in `bismika_icon()`. DONATE
(3.0.30) is a heart going into a donation box, its paths in a group at a
1.7px stroke so the box's detail holds at 18px.

## 9l. Wikipedia previews (3.0.1)

`inc/wiki-preview/wiki-preview.php`, `assets/js/wiki-preview.js`,
`assets/css/wiki-preview.css`, library in
`assets/js/vendor/wikipedia-preview.js` (1.12.5, MIT; notice in
`inc/wiki-preview/BUNDLED.txt`). Replaces the Wikipedia Preview plugin; its
admin screens, banners, intro pages, images and editor button are left
out. Theme Options, Articles, Wikipedia previews: `bismika_wiki_on`,
`bismika_wiki_detect` (every Wikipedia link), `bismika_wiki_post_types`,
`bismika_wiki_lang`, `bismika_wiki_scheme`, `bismika_wiki_mark`,
`bismika_wiki_excluded`; per article `_bismika_wiki_off` (editor sidebar).

Loads only on a singular page whose text has a `wikipedia.org/wiki/` link
or a `data-wikipedia-preview` word, and only while the plugin is not
running. Card colours come from the scheme through the library's
`--wikipediapreview-*` properties, set on `.wikipediapreview` with its
light or dark theme class: the library sets them there itself, so a
`:root` value never reaches the card. The library injects its own
stylesheet after the theme's, so every rule in `wiki-preview.css` carries
one class more than the library's. The card (3.0.125): a 3px rule in the
scheme's dark colour at the top, the pointer in the same colour, the
picture and wordmark on a tinted band, the text in the site's serif, the
first bold name in the dark colour, the link to the full article as an
outlined button, one shadow (on `.wp-popup`). Linked words carry a dotted
accent underline and a tint on hover; `bismika_wiki_mark` "plain" removes
both. The cards carry Wikipedia's name and licence, which its content
licence requires.

## 9m. Absorbed plugins taken over automatically (3.0.1)

`inc/compat/absorbed.php` covers the add-ons the theme replaces: CitePress,
Auto Justify Content, Endmark, Wikipedia Preview, Contact Form 7, Pirate
Forms, Abstract Box, Custom Guest Authors and Footnotes Made Easy (3.0.1),
and from 3.0.2 the hreflang, unlisting, consent-interface and hide-login
plugins (keys `languages`, `unlisted`, `consent`, `signin`; it is the only
file that names them). Besides the Site Setup step, an
administrator page load after setup runs the `absorbed` step alone when
any of them is active again (priority 1 on `admin_init`, five-minute
lock): settings move into Theme Options, per-article switches move to the
theme's fields (`wikipediapreview_detectlinks` false becomes
`_bismika_wiki_off`), the add-on's options go and it is switched off, all
journaled. The administrator sees one notice; Undo stays in Appearance,
Site Setup.

## 9n. Contact form (3.0.1)

`inc/contact/contact.php`, `assets/css/contact.css`, Theme Options tab
Contact (`bismika_contact_email`, `_topics`, `_thanks`, `_consent`,
`_store`, `_keep`). Replaces Contact Form 7 and Pirate Forms (both in
`inc/compat/absorbed.php`, switched off automatically). Placed by
`[contact_form]` or the Contact Form block; `[pirate_forms]`,
`[contact-form-7 …]` and `[contact-form]` show it too while those plugins
are off, so the live Contact page needs no edit.

Posts back to its own page, then redirects (`?sent=1` or `?cf_error=`
fields, long, links, consent, expired, busy, mail). No JavaScript and no
uploads in the message form (submissions with files: section 9zb), plain-text email with Reply-To. Defences: honeypot `bm_website`
(bots are told it worked), HMAC-signed timestamp `bm_t` (refused under 4
seconds or over a day; stands in for a nonce, which page caches would
break), three messages per ten minutes per hashed address, at most three
links. Pages with the form send no-cache headers.

Akismet (`bismika_contact_akismet`, on): the theme does not bundle
Akismet; when the Akismet plugin is active with a key, each message goes
to Akismet's `comment-check` as `comment_type` `contact-form`, through
`Akismet::http_post()` and the `akismet_request_args` filter, like a
comment. Spam is stored with `_bismika_msg_akismet` = spam and not
emailed (Messages, Spam view); a `discard` pro-tip drops it unstored;
Akismet unreachable counts as unchecked and the message goes through.
Row actions "Not spam: email it to me" (submit-ham, then emails it) and
"Spam" (submit-spam) use the fields kept in `_bismika_msg_akismet_args`.
The sender sees the same thanks in every case.

Messages: private content type `bismika_message` (menu Messages, no "Add
New"), meta `_bismika_msg_email`, `_bismika_msg_mailed`; deleted after
`bismika_contact_keep` days by the daily `bismika_contact_purge` event.

## 9o. Browsers and screen sizes (3.0.1)

Supported: the current and previous two major versions of Chrome, Edge,
Firefox, Safari (macOS and iOS) and Samsung Internet. Older browsers get
a working page with plainer finishes:

- `color-mix()` (Safari 16.2+, Firefox 113+, Chrome 111+): every use has
  a fixed-colour fallback before it or sits inside `@supports`.
- `<dialog>` with `showModal()` (Safari 15.4+): without it the video
  overlay gets `.is-fallback` and draws its own backdrop.
- `backdrop-filter`: written with the `-webkit-` prefix too; the search
  overlay falls back to a solid band.
- `:has()`: used only for refinements (empty ad slots, typewriter
  paragraphs) whose absence changes nothing else.

Checked with no horizontal scroll at 320, 360, 375, 414, 700, 768, 1024,
1099, 1100, 1180, 1280, 1366, 1440, 1600, 1920 and 2560 pixels on the
home page, an article, a subject page, search, 404, the Videos hub,
Contact and About. Rules that came out of that check: the masthead title,
tagline and padding scale with `clamp()` from 1100px up and on tablets;
the masthead menu tightens between 1100px and 1365px; the last two
dropdowns open leftwards (a hidden dropdown still widens the page); the
phone tag strip scrolls inside the column with a fade at its edge; the
Topic Index head lets "View all" shrink; iOS text inflation is off.

## 9p. Rank Math settings for the editor's articles (3.0.1)

Site Setup step `optimise` (last) applies each batch file in
`inc/data/optimise/` once; option `bismika_optimise_applied` lists the
batches applied. It covers the articles whose `guest-author` names Mohd
Elfie Nieshaem Juferi, joint pieces included; guest articles and the
articles in `inc/data/revisions/` are left out. A record holds `id`, `slug`,
`title`, `base_modified_gmt`, `meta` (`rank_math_focus_keyword`,
`rank_math_title`, `rank_math_description`; only `rank_math_` keys are
written), `heading`, `links` (post IDs) and `external` (URL and label, or
empty).

The article's words never change. `inc/site-setup/optimise.php` holds the
two changes to the text, free of WordPress calls:

- `bismika_opt_split_paragraphs()` divides a paragraph over 120 words into
  parts of about 95, at a sentence end where no quotation, bracket,
  footnote (`<footnote>`, `{{ }}`) or inline tag is open. Never inside an
  ellipsis, after an abbreviation or initial, or before a bracket. Works on
  `<p>` elements (a block paragraph becomes two blocks) and on the classic
  editor's blank-line paragraphs, with headings, lists, tables and
  quotations set apart as wpautop sets them. Paragraphs that are one long
  quotation, verse, Arabic text or mostly a footnote stay whole.
- `bismika_opt_further_html()` appends an H2 "Further reading on ..." (class
  `bismika-further no-toc`, so the table of contents leaves it out; the
  heading carries the focus keyword) and a list of three or four published
  articles, with `get_permalink()` addresses, then the external source:
  the central verse at Quran.com or ESV.org (`/verses/`), a Sahih
  al-Bukhari narration at Sunnah.com, or a Wikipedia page. The external
  link is added only where the article's outside links are missing or all
  `nofollow` (they point at the critics answered). `bismika_opt_has_further()`
  stops a second list.

It lands only when `post_modified_gmt` equals `base_modified_gmt`, and the
content is written and journaled raw (`post_raw`, `post_content`), so the
article keeps its "updated" date through the step and through Undo. Meta is
journaled per key.

Settings chosen per article: the keyword is the phrase a reader searches
for, preferred where it already stands in the text, the address or the
opening; SEO titles open with it and carry a power word and a sentiment
word, and a number only where the number is true (a verse, a count the
article makes). Titles with a scare-quoted term keep it. The batch is built
by `opt/build.py` from `opt/spec.py` in the build workspace and checked
with `audit/rmscore.py`, the theme's model of Rank Math's tests. The tests
left open need the text changed (keyword density and the first tenth),
the address changed, or images (alt text and asset count), which a later
image batch covers.

## 9q. Redirects, links and accounts (3.0.1)

**Redirects** (`inc/redirects.php`). Rank Math's Redirections module serves
every permanent redirect. `bismika_redirect_rules()` lists them by key:
`feed:home` (exact feed paths to /), `feed:path` (regex
`^(.+?)/(?:comments/)?feed(?:/(?:rss|rss2|atom|rdf))?$` to `/$1/`),
`videos:multimedia`, `videos:gone:*`, `videos:moved:{slug}`, `slug:{id}`
(each article's `_wp_old_slug` values, unless another item lives at that
address or an article seed claims it with `own_slug`, published or not), `yoast:{from}` (option `bismika_yoast_redirects`) and
`category-paths` (regex of all category slugs, `/$1/`, made only under
`/%postname%/`; addresses another rule names exactly are excluded with a
negative lookahead, as Rank Math tries matching rules in no fixed order), and
`category-bases` (paths made only of category slugs, the old subject pages
without a /category/ base, to `/category/$1/`; a slug that is also a live
address is excluded).
`bismika_redirects_sync()` writes them with `RankMath\Redirections\Redirection`
and keeps key to id in `bismika_rm_redirects` (0 where an editor's own
redirect for the address was found); a record an editor deletes is not made
again. It runs in step `redirects` (journal `rm_redirect_created`, deleted
on Undo) and on `admin_init` once an hour when the list's hash
(`bismika_rm_redirects_sig`) changes. Every 301 goes through Rank Math
(owner's rule, 2026-12-17; 3.0.339): WordPress's `wp_old_slug_redirect` and
`redirect_guess_404_permalink` are always off, and the theme sends no 301 of
its own. The feed redirector leaves feed addresses to Rank Math and answers
`?feed=` with 410; with the module off, every feed answers 410, the list is
not served by anyone, and a dashboard notice says the redirects are paused.
The search form opens `/search/term/` itself (`assets/js/search-address.js`),
so `?s=term` is answered where it is, never redirected. WordPress core's
canonical redirects (the trailing slash, `?p=N`, the host) are the one
exception the owner allows (2026-12-17) and stay on; with Rank Math off,
every other 301 does not exist.

**410 Gone.** A request that ends in 404 answers 410 when
`bismika_is_spam_address()` matches: /items/ or /shop/ paths, casino and
lottery words in the path, or `?p=N` with no post N.

**Yoast.** Step `yoast` carries `_yoast_wpseo_title`, `_metadesc`, `_focuskw`
and `_primary_category`, the `wpseo_taxonomy_meta` titles and descriptions,
and `wpseo-premium-redirects-base` into Rank Math where Rank Math has none
(Yoast variables converted), then deletes `{prefix}yoast_*` tables, `wpseo*`
and `yoast*` options and transients, `_yoast_*` post, term and user meta and
`wpseo`/`yoast` cron hooks. Not undone. Yoast switched on again is switched
off on `admin_init`, with a notice.

**Plain links** (`inc/links.php`). `bismika_pretty_links()` rewrites
`href` and navigation `"url"` values whose whole query is `p`, `page_id`,
`cat`, `tag_id` or `post_type` to the permalink, on `render_block`,
`the_content` and `widget_text`; `bismika_schemeless_links()` gives links
written as "bismikaallahuma.org/…" their scheme back. Step `permalinks` sets `/%postname%/` on a
site with plain permalinks before anything else is built (journaled); step
`nav_links` rewrites stored `wp_navigation`, `wp_template`,
`wp_template_part` and `wp_block` content (journaled raw).

**Accounts** (`inc/privacy.php`). For visitors: author archives and
`?author=` answer 404 (and `redirect_canonical` does not send them to the
login name), the users sitemap is removed, `/wp/v2/users` routes are not
registered; `author_link` returns the About page, which also serves
structured data and Open Graph. The citation Open Graph tags no longer
print `og:type`.

**Bylines** (`inc/authors/authors.php`, Theme Options tab Authors). See 9s.

**Dates.** Seed records and revision records for articles that existed
before carry no `release`: they publish under their own `date`/`date_gmt`
(the revisions step passes them to `wp_update_post`, which would otherwise
date a published draft today). Step `dates` (after `revisions`) publishes,
with those dates, any such post still `future` or published by an earlier
3.0.1 build with a November 2026 date; it trashes every
`gospel-of-barnabas-reconsidered(-N)` post (journaled `post_raw` status) and
sets the Islamic Dilemma byline. Only new writing (the Islamic Dilemma
article) uses `release`.

## 9r. Abstract box (3.0.1)

`inc/abstract/abstract.php`, `assets/css/abstract.css`,
`assets/js/abstract-editor.js`. Block `bismika/abstract` (the add-on's
`abstract-box/abstract` renders the same; step `absorbed` renames it) and
`[abstract]`. Three looks: Panel (`summary`), Card, Ruled; the add-on's
other looks map onto them. Colours are the scheme's only. The title gets
`no-toc`, so the contents list starts after the box.

An abstract is one paragraph of at most `bismika_abstract_words` words
(100). The editor allows one paragraph, shows the count and locks saving
over the limit; a box saved with more paragraphs is drawn as one
(`bismika_abstract_paragraph()`). Step `abstracts` (after `optimise`)
replaces a box over the limit with the seed's text where the seed has a
compliant one, straight in the table, journaled, and lists the rest. The
`optimise` paragraph splitter leaves abstract boxes alone.

## 9s. Writers, footnotes, tags, drop cap (3.0.1)

**Writers** (`inc/authors/authors.php`, tab Authors). Meta `guest-author`
(comma-separated for two or more), then `BS_guest_author_name`, then the
default writer. Shown by `core/post-author-name`, `the_author` and
`get_the_author_display_name`; Rank Math's article author becomes the
writer's Person. Editor panel, classic meta box, list column.

**Footnotes** (`inc/footnotes/footnotes.php`, tab Footnotes). `{{note}}`
(markers configurable) and `<footnote>note</footnote>` become numbered
links and a Notes list before Further reading; `{{ref:N}}`,
`<!--startnum=N-->`, per-article `footnote_style`.

**Note style** (`note_style`, `inc/data/note-style.json`, 3.0.336; 3.0.337). Notes are in MLA form, the full citation first and the short form after, in every article, guest articles included. A note links on the address, never on the title: the title stands in plain text and the address, linked, ends that citation (226 notes in 62 articles moved in 3.0.337). Bible references, works read in online libraries (linked as the whole reference, the library never named), Wikipedia reference links and the site's own cross-references keep their links. The step changes the notes alone and leaves a note edited since.

**Notes numbered by hand** (`inc/footnotes/hand-notes.php`, 3.0.162). A run of five or more plain numbered paragraphs at the foot of an article ("382 as-Suyootee, vol. 1, p. 45.") whose numbers are typed into the text becomes `<footnote>` notes (the Ahruf and Qira'aat chapters, 33 and 51 notes). Nothing changes unless every number is found in order (up to three the source never printed are joined to the note before), and the line "Notes and References" that headed the list goes with it. A typed superscript number right before a `<footnote>` is dropped (three in "New Testament Versions"). Priority 11.

**Headings** (`inc/headings.php`, 3.0.162). The title is the h1; in the article the first heading is an h2, then h3 and h4, none skipped, never deeper than h4. Archive articles that opened at h3 or jumped levels are re-levelled as the page is drawn; headings inside quotations, figures, boxes, lists and tables are left alone. **Credit lines** (`inc/credits.php`): the lines at the head of a reprinted article (author, "Compiled by", "Review taken from", "Chapter N of") become one `.bismika-credit` block; the drop cap passes over it.

**One list of notes** (`inc/footnotes/notes-merge.php`, 3.0.378). As an
article is shown, notes held in more than one form (the Footnotes block,
`{{note}}`, `<footnote>`, "[n]" paragraphs) are brought to one, numbered in
reading order, with numbers that stand together joined. Classic text beside
blocks is given its paragraphs, which WordPress omits. Stored text is not
changed.

**One form of notes** (`inc/footnotes/notes-unify.php`, 3.0.40). The
Footnotes block (`render_block_core/footnotes`) and the older articles'
bold "Notes", "References", "Footnotes", "Endnotes" or "Sources" line
followed by "[1] ..." paragraphs (the_content, priority 13) are rewritten
into the markup `footnotes.php` writes: `section.bismika-notes`, its
`h2.bismika-notes__title no-toc` (Theme Options heading), an
`ol.footnotes.bismika-notes__list`, the round `a.bismika-fn-back`, and
numbers `sup.bismika-fn > a.bismika-fn-ref[data-note]` with the preview.
A "[n]" in the text becomes a number only when a note n exists.
`footnotes.css` and `footnotes.js` load on every singular page. The list
is drawn once, in `single.css`: rule with the gold star, the heading set
like the article's h2, figures in the accent colour, two columns from 6
notes at 900 pixels and up.

**Tags.** `bismika_tag_name()`: lowercase, underscores to spaces, except
writers' names, which keep their capitals: `inc/data/author-tags.json`
plus every Writer name (option `bismika_author_tags`, saved by step
`tag_case`). New and renamed tags follow it.

**Drop cap.** `bismika_dropcap()` marks the first paragraph of prose with
`bismika-dropcap`; notes in italics or bold, NB/Note/Editor/Update lines
and lines under six words are passed over. 3.0.40: the letter opens the
article or nowhere. Once the opening has had its prose (a paragraph that
is not a note, or a list), the search stops at the next heading outside
boxes, so a short opening never sends the letter down past "Response".

**Closing mark placement** (`inc/closing-mark.php`, 3.0.40). The mark
follows the last words of the article proper: the end of the last
paragraph, or of the last item of a list or last line of a quotation that
ends the article, or a closing run of text that stands outside any
paragraph in older articles. It stops before the notes and before the
matter after the article (`bismika_mark_back_matter_at()`): a heading, or a
paragraph that is one bold line, reading Appendix, Annex, Further reading,
Frequently asked or FAQ (with anything after), or Bibliography, Works
cited, References, Sources, Notes, Endnotes, Footnotes, About the author,
Acknowledgements or Read more (alone). A paragraph match never runs past
the next block tag, so an unclosed `<p>` no longer hides the last
paragraph. Tables, figures, code and asides are passed over as before.

## 9t. Old staging copies (3.0.1)

Step `staging` (after `yoast`). Candidates: each prefix in WP Staging's
`wpstg_staging_sites`, plus any `wpstgN_options` table. A prefix is
dropped only when it is not the site's own, its options table says
`wpstg_is_staging_site` = true, and its folder (the clone's
`directoryName`, else the path of its `siteurl`) has no `wp-config.php`
under ABSPATH. Only tables starting with that prefix go; the clone's entry
leaves `wpstg_staging_sites` (journaled). Dropped tables are not
journaled.

## 9u. Newspaper theme leftovers (3.0.1)

Step `newspaper` (after `staging`), skipped while Newspaper is the
template or stylesheet. Deletes for good, by direct query: posts of type
`tdb_templates` and their revisions, with their fields and term links;
post fields `tdc_%`, `tdb_%`, `td_mega_menu_%`, `td_post_theme_settings`,
`td_page`, `td_homepage_loop`; options matching `^td_[0-9]+(_|$)`,
`td_live_css_local_storage`, `theme_mods_Newspaper`. Not journaled.

## 9v. Type: Qur'an, transliteration, critics (3.0.1)

- Bell MT is the site's face (text and headings). Its kerning pair
  f + space is 0 in both files (3.0.30); the shipped value, about a quarter
  of an em, opened a second space after every word ending in f.
  Hyphenated words in the tagline and copyright line stay whole
  (`bismika_keep_hyphenated()`, `span.bismika-nowrap`).
- theme.json family
  `transliteration` registers EB Garamond (OFL, `assets/fonts/eb-garamond-*`,
  licence `eb-garamond-OFL.txt`) with unicode-ranges limited to Latin
  Extended, modifier letters, combining marks and Latin Extended
  Additional; it follows Bell MT in the body, heading and `--bm-serif`
  stacks, then Noto Naskh Arabic (for ﷺ), then Georgia.
- KFGQPC Hafs is for the Qur'an only: the Quranic Verse block and
  `span.bismika-ayah`, which `bismika_mark_ayat()` (the_content, priority
  11, `inc/arabic-fonts.php`) wraps around an Arabic run with Uthmani
  signs (U+06D6 to U+06ED, U+08F0 to U+08F3, ﴿ ﴾), or one introduced as
  the Qur'an, a surah or a verse whose Surah/Qur'an/Q reference follows
  before any other Arabic. Runs with an isnad, ﷺ or the salutations are
  never marked. A verse opening its paragraph is set on its own line.
- Special Elite (Apache 2.0, `special-elite-LICENSE.txt`), theme.json
  family `critic`: the polemical quote style, `.blockquote-polemical`,
  `[polemical]` and Courier-marked spans in older articles, and nothing
  else; the citation line stays in Montserrat.

## 9w. Display repairs and the sign-in screen (3.0.1)

`inc/content-fixes.php`, the_content priority 15 (after footnotes at 12):
`bismika_unescape_inline()` (&lt;em&gt; etc. to tags),
`bismika_code_as_quote()` (`<pre>` blocks to blockquote.bismika-was-code),
`bismika_ayn_backticks()` (inline `<code>` to ʿ…ʿ; the site has no program
code), `bismika_bce_ce_html()` (BC/AD to BCE/CE outside blockquote, q,
pre, code). Also on excerpts and titles. `[wpseo_html_sitemap]` and
`[bismika_sitemap]` draw `bismika_html_sitemap()` unless Rank Math's HTML
sitemap has content. Tags whose name starts "start here" are dropped from
`get_the_terms` and list queries on the front end (lookups by slug stay).
Footnotes: mixed markers collapse, stray markers are removed.

`inc/login.php` + `assets/css/login.css`: login_enqueue_scripts with the
scheme's colours as variables, `login_headerurl` = home,
`login_headertext` = site name, no language switcher. 3.0.44: from 900
pixels a panel (`--bm-panel`, 42vw, 320 to 620 pixels) drawn as the
masthead is: the 14-pixel accent strip, the tiled band (`bg-site.avif` at
140 pixels), the header seal (`BISMIKA_LOGO_URL`), the name in Bell MT
bold and the tagline in Bell MT, both navy; the form on ivory beside
it under a heading `login_message` writes for each screen (Sign in, Reset
your password, Choose a new password, Register), with square-cut fields, a
full-width button and the links beneath. Below 900 pixels the panel is a
band across the top, as the masthead is. The interim login (a session timing out in
the editor) keeps the plain form.

No founding years on the site: home patterns, guide head and guide
excerpts (filter in start-here.php), copyright (theme_mod filter).
`bismika_founded_year` feeds schema `foundingDate` only. Notices: one
plain message per code; `bismika_notice_quips()` returns only what the
filter adds.

## 9x. Response indexes, repairs, bylines (3.0.1)

**Response indexes** (`inc/series/series.php`, `assets/css/series.css`,
`assets/js/series.js`). `bismika_series_defs()` (filterable): subject
indexes by category slug (with child categories), critic indexes by names
(tag, title, or at least two mentions in the text; David Wood one).
`[bismika_series key]` draws header, count, filter, jump links and groups
(child category, or top category for critics); `[bismika_series_hub]` the
cards (indexes with fewer than their minimum stay off). Step `series`
creates /responses/ and its children; existing pages keep their wording,
and one left as a draft or pending is published once its index is complete
(3.0.335). An article WordPress publishes on its date (cron, after Setup
has run) schedules `bismika_series_pages`, which makes any complete index
page still missing (3.0.335). Lists are
cached in transients keyed to `bismika_series_rev`, bumped on save_post
and at the start of step `series`.

**Subject guides (3.0.26)**: subject definitions with `guide => true` and
a `slugs` list besides `cats`. Eleven: quran-preservation,
quran-and-earlier-scripture, quran-arabic, quran-natural-world,
prophethood-of-muhammad, difficult-reports, god-in-islam,
jesus-and-the-trinity, paul-of-tarsus, law-and-society,
bible-text-and-canon. They are titled by subject, never by a critic; their
kicker reads "Subject guide" and their count "articles"; the hub lists them
first under "Subjects". Every article a critic index gathers is also on a
subject page (the op-ed pieces about critics' conduct through the
`christian-deception` slugs), so a reader reaches it by subject. Nothing is
noindexed (owner's rule).

**Garbled letters**: step `garbled` applies `inc/data/garbled.json`
(token → word, longest first, outside tags and addresses) to title,
content and excerpt, raw and journaled. Tokens whose lost letters ate the
text after them (Arabic verse transliterations in a few articles) are not
in the map and stay for hand repair. `bismika_symbol_font()` (the_content
priority 9) maps <font face=Symbol> to Unicode.

**Bylines**: `bismika_byline_in_text()` (authors.php) recognises
`<div class|id="author">Name` and a bold name alone at the head; step
`bylines` sets the Writer field (unless another writer is set) and removes
the line, raw and journaled.

**Display**: `bismika_balance_inline()` (the_content 99) closes inline tags
per block element. 3.0.41: it touches only `em`, `i`, `strong`, `b` and `u`
(`bismika_balance_inline_tags()`), never block tags, and a paragraph match
never runs past the start or end of a block, so an old `<ul><em>`
quotation spread over several paragraphs keeps its `</em></ul>`; Akismet's privacy note moves into
`comment_form_submit_field`; subject labels (`.is-style-primary`) are
text with a gold bar; figures centre with captions under a gold rule.

## 9y. Pictures: viewer, galleries, captions (3.0.1)

**Viewer** (`inc/lightbox.php`, `assets/css/lightbox.css`,
`assets/js/lightbox.js`; Theme Options, Articles, Pictures): pictures in
articles at least `bismika_lightbox_min` pixels wide open in a modal
dialog with caption, count, arrows, arrow keys and swipe; Esc, the close
button or a press outside closes and returns focus. Pictures linking to a
page keep their link; links to an image file open the viewer. The full
file comes from `data-bm-full` (added by `wp_content_img_tag` priority 30
and `wp_get_attachment_image_attributes`), else the link, else srcset.
Small files are enlarged up to 2.5 times to fill the screen. Backdrop:
the scheme's dark colour, black or the page colour.

**Galleries**: `[gallery]` asks for the large size and links to the file;
single.css lays them out at the article's own column count (two at most
on phones), whole pictures, never cropped.

**Doubled library records**: 205 records in inc/data/image-map.json name
their old file without its year/month folder. `Bismika_Images::old_attachment()`
matches those on the record's ID or the one file of that name; before it,
the images step created a second record. Step `image_dupes`
(`Bismika_Images::merge_duplicates()`) merges them, repointing featured
images, `wp-image-N` classes, block `id`/`ids` and gallery `ids`; the
journal's `post_deleted` entry restores a removed row on Undo.

**Captions**: `bismika_auto_captions()` (the_content 13) gives a picture
with none, in this order, the library caption, a written caption from
inc/data/captions.json (by file name), or its alt text when that reads as
a title (three words or more, capitalised; keyword-style alt text is
passed over). Step `captions` writes the captions file into the library.

## 9z. 3.0.2: built-in features, content steps, the sitemap and the glossary

| Feature | Files | Stored as | Theme Options |
|---|---|---|---|
| Translations (hreflang) | `inc/languages/languages.php`, `assets/js/languages-admin.js`, `assets/css/languages-admin.css` | `_bismika_alternates` (code => URL) on posts and terms; `_bismika_html_lang` on posts | Languages |
| Unlisted articles | `inc/unlisted/unlisted.php`, `assets/js/unlisted-admin.js`, `assets/css/unlisted-admin.css` | `_bismika_unlisted`; ID list in `bismika_unlisted_ids` | Articles (the list) |
| Order in subjects (3.0.345, replaces ReOrder Posts within Categories) | `inc/post-order/post-order.php`, `inc/post-order/screen.php`, `assets/js/post-order-admin.js`, `assets/css/post-order-admin.css` | term meta `_bismika_order` (article IDs in order) and `_bismika_order_on`; option `bismika_post_order` (taxonomies, new articles first or last). Take-over in `inc/compat/absorbed.php` (`postorder`) reads the plugin's `_rpwc2` rows and leaves them | Posts, Order in subjects (Order, Subjects, Settings tabs) |
| Cookie consent | `inc/consent/consent.php`, `assets/js/consent.js`, `assets/css/consent.css` | the standard `wp_consent_{category}` and `wp_consent_consented_services` cookies | Privacy |
| Private sign-in address | `inc/sign-in/sign-in.php` | theme mods `bismika_signin_slug`, `bismika_signin_away` | Sign-in |
| Wikipedia preview button | `assets/js/wiki-preview-editor.js`, `assets/css/wiki-preview-editor.css` | `<span class="bismika-wiki-word" data-wikipedia-preview data-wp-title data-wp-lang>` | Articles |
| Core advisories | `inc/hardening.php` | cron `bismika_signups_tidy` | none (Site Health) |
| Sitemap page | `bismika_tidy_rm_sitemap()` in `inc/content-fixes.php`, `assets/js/sitemap.js` | Rank Math's `rank-math-options-sitemap` (`html_sitemap*`, `pt_*_html_sitemap`, `tax_*_html_sitemap`) | Rank Math, Sitemap Settings |
| Glossary | `inc/data/glossary.json`, `templates/archive-glossary.html`, `templates/single-glossary.html`, `patterns/glossary-index.php`, `patterns/glossary-term.php` | posts of type `glossary`, meta `_bismika_gloss_group` (doctrine, scripture, mission, islam) | Posts, Glossary |

- The consent functions keep the shared interface's own names
  (`wp_has_consent()`, `wp_set_consent()` and the rest, `WP_CONSENT_API_VERSION`,
  the `wp_consent` cookie prefix, the `wp_listen_for_consent_change` event):
  they are a contract other plugins read. They are defined only when nothing
  else defines them.
- The sign-in request is recognised while `functions.php` loads (a theme
  loads after `plugins_loaded`) and served on `wp_loaded`; taken addresses
  are read straight from the posts table because post types do not exist yet.
- XML-RPC stays open with Jetpack or `BISMIKA_KEEP_XMLRPC`.
- The Sitemap page: Rank Math builds its HTML sitemap only with
  `sitemap.html_sitemap` on, and registers `[rank_math_html_sitemap]` only in
  shortcode mode; it reads these as it loads, so a change shows from the next
  page view. Its module check is `Helper::is_module_active( 'sitemap', false )`
  (the option alone). The theme keeps Rank Math's entries and redraws them;
  unlisted articles leave through `rank_math/html_sitemap/get_posts/where`.
- The glossary page loads `single.css` (the index styles) though it is an
  archive.

Site Setup at 3.0.2 (version 11):

| Step | Data | Does |
|---|---|---|
| `featured` | `inc/data/featured.json` | featured images that are not the evidence an article argues from; creates the library record and copies the file from `media/` |
| `alts` | (none) | a description for every library image with none or only a file name |
| `privacy` | `inc/data/pages/privacy-policy.json` | publishes the Privacy Policy unless one is published; sets Settings, Privacy |
| `domains` | `inc/data/domains.json` | links to moved sites rewritten in posts, fields, terms, comments, Theme Options |
| `glossary` | `inc/data/glossary.json` | publishes the glossary terms the site lacks |
| `article_tags` | `inc/data/article-tags.json` | six tags at most per article, lowercase, keyword first; articles in the file take exactly those tags, others over six keep the six most used; start-here tags stay (3.0.351) |
| `glossary_fixes` | `inc/data/glossary-fixes.json` | corrects glossary entries already on the site by exact phrase (canonical gospels, Isa and Musa, linked Bible references); excerpts take the plain words (3.0.348) |
| `source_names` | (code) | source sites linked from the cited words, never named, in text and footnotes |
| `source_links` | `source-links.json` | links to polemical material (answering-islam, Faithfreedom, Freethought Mecca and the like, and the missionary sources of the Qureshi article) get `rel="nofollow"`; links to dead hosts point to their archive copy; regex edits to a note. Own articles only, content and notes. From 3.0.346 `bismika_polemical_nofollow()` in `inc/links.php` also applies the same list as every page is shown (all articles, notes, excerpts and widgets; an archive copy is judged by the page it copies) |
| `hadith_grades` | `hadith-grades.json` | the critics' grading written once after each hadith cited outside al-Bukhari and Muslim (al-Tirmidhi's own, al-Albani's, the *Musnad* editors'), in text and footnotes; `from`/`to` entries rewrite a note graded in words; guest articles skipped |
| `faq_blocks` | `faq-blocks.php` | a plain FAQ section (heading, then a bold question and its answer per paragraph) becomes Rank Math's FAQ block, shown as the theme's accordion; `faq-edits.json` adds or removes questions so each block holds 6 to 8, and links phrases in answers to the site's own articles; guest articles skipped |
| (front end) | `inc/faq-accordion.php` | FAQ blocks defer to Convert Rank Math FAQ to Accordion; a tainted plugin script (over 4 KB or the loader's marks) is blocked with an admin notice and the theme's accordion stands in |
| `modern_years` | (code) | "CE" removed from modern years (2000 to 2099) in text and footnotes; ancient years keep it |
| `schedule` | `inc/data/schedule.json` | articles redated once each; a past date stays published, a date ahead is Scheduled |
| `slugs` | `inc/data/slugs.json` | addresses kept short and keyword-led (3.0.104 undid the long 3.0.76 ones); old ones kept as `_wp_old_slug` for the Rank Math 301s; internal links updated |
| `merges` | `inc/data/merges.json` | an article merged into another (3.0.336): the merged post to the Trash, its address an old slug of the main article (Rank Math 301 via `redirects`), links to it pointed at the main article; journaled |
| `own_addresses` | `inc/data/articles/` (two seeds) | Wood Chopped Down at /wood-chopped-down/ and Missionary Belligerence at /missionary-belligerence/, both published; found by title, restored from the Trash, neither keeping the other's address as an old slug (3.0.299) |
| `keyword_density` | `inc/data/keyword-density.json` | Rank Math focus keywords set on the listed articles, and their text raised to a keyword share of 1–3% by the listed replacements, outside quotations, stopping at 1% and passing over any that would exceed 3%; guest articles get keywords only (3.0.301) |
| `articles` | `inc/data/articles/*.json` | new articles, once per file, with "Further reading" in related articles; from 3.0.12 an article may carry a `featured` picture from `media/` (`Bismika_Setup::picture()`, shared with `featured`) |
| `article_categories` | `inc/data/article-categories.json` | Each article’s categories, the main one first (Rank Math’s primary category, shown on cards); each entry applied once, so a later change in the editor stays (3.0.409) |
| `title_case` | (Rank Math options) | Rank Math's Capitalize Titles off, so titles print as written (3.0.406) |
| `html_sitemap` | (Rank Math options) | Rank Math's HTML sitemap on, its shortcode on the Sitemap page |
| `revisions` batch 3 | `inc/data/revisions/2026-11-batch-03.json` | `only_if_status`: applied while the article is still a draft; the draft kept as a revision |
| `revisions` batch 4 | `inc/data/revisions/2026-11-batch-04.json` | "The Death of Muhammad": al-Firuzabadi's al-abhar entry corrected (3.0.29, Site Setup version 27) |
| `revisions` batch 5 | `inc/data/revisions/2026-11-batch-05.json` | "The Death of Muhammad (P)" rewritten, with the appendix on the poisons of 7th-century Arabia and 7 figures (3.0.37, Site Setup version 31) |

Site Setup at 3.0.12 (version 13) runs `articles` again for
`inc/data/articles/2026-11-debate-answers.json`: four articles ("Can God
Die?", "Paul, Jesus And Meat Sacrificed To Idols", "Haman In The Qur'an",
"Did Abraham Call God \"Father\"?"), sources in KJV and Yusuf Ali, each
with its own Pexels picture and Rank Math focus keyword.

Site Setup at 3.0.13 (version 14) runs `articles` again for
`inc/data/articles/2026-11-muslims-not-leaving-islam.json`: the Op-Ed
"Muslims Are Not Leaving Islam" (Op-Ed and Islam, `guest-author`), its
featured chart and three charts in the text. An article's `pictures` list
names each image block's placeholder id (`"id":N`, `wp-image-N`); the step
makes the attachment and replaces the id and the `/wp-content/uploads/`
address. Each citation is its own core footnote: the first gives the full
reference, later ones a short form, a repeat of the note before it "Ibid.".

## 9zb. Submissions, captions, author notes, print (3.0.15)

**Submitted responses** (`inc/contact/submissions.php`, `assets/js/contact.js`,
contact.css). `[contact_form mode="contribute"]` (or the Contact Form block
with `mode`) offers a choice: write to the editor, or submit a response
(title, a PDF or .docx file or a Google Docs or Drive link, a few words,
and a box confirming the work is the sender's and may be edited and
published under their name). The choice switches the fields with CSS
`:has()`; contact.js only checks the file's type and size before sending.
The handler shares every defence of the message form (honeypot, signed
timestamp, rate limit, Akismet). Files: `wp_handle_upload()` with only
`application/pdf` and the .docx type; then by bytes (`%PDF-` and no
`/JavaScript`, `/JS`, `/Launch`, `/RichMedia`, `/XFA`, `#xx` escapes undone;
a .docx must be a zip with `word/document.xml` and no `vbaProject`,
`activeX`, `.bin` part or `macroEnabled` type); capped by
`bismika_contact_max_mb` and `wp_max_upload_size()`; saved as 32 random
characters in `uploads/bismika-submissions/` (index.php, .htaccess deny,
web.config deny). Meta on the message: `_bismika_msg_kind` (message, submit),
`_bismika_msg_file` (file, name, type, size), `_bismika_msg_doc`. The editor
downloads through `admin-post.php?action=bismika_msg_file` (nonce
`bismika_msg_file_{id}`, `edit_post`), sent as an attachment with
`nosniff` and a sandbox CSP. `before_delete_post` deletes the file; the
daily clean-up does the same through it. Errors: `title`, `author`,
`nothing`, `doc`, `size`, `type`, `unsafe`, `upload`. Options (Contact):
`bismika_contact_files`, `bismika_contact_max_mb` (10), `bismika_contact_attach`.
Site Setup step `contribute_form` puts the form on /contribute-and-donate/
under "Contributing Articles" (left alone if a form is there).

**Writers** (`inc/data/writers.json`, step `writers`): slug → name, set in
the `guest-author` field. First entry: al Faruqi on Christian Ethics, Mohd
Elfie Nieshaem Juferi.

**Captions** (`bismika_caption_credits()` in inc/content-fixes.php, the_content
30; single.css): a captioned picture is a numbered figure ("FIGURE 1"), the
caption at the picture's width (`width: 0; min-width: 100%`), the credit
("Photo by", "Source:", "Courtesy of", a CC or public-domain licence) split
into `.bismika-fig__credit` in small capitals. Never split inside a tag or
a link. Block-gallery pictures are left out of the numbering.

**Author and source notes** (`bismika_author_notes()`, the_content 8):
`<div class="author">` (31 articles) and an italic writer line after
`[closing_mark]` become `<aside class="bismika-note-card --source|--author">`
with a label: Source, About the author, First published or Note.

**Bible references** (from 3.0.24): the theme's articles quote the ESV and
link each passage to its verse (the address pattern is in
`bismika_bible_url()`, inc/site-setup/bible-esv.php; book slugs such as
`genesis`, `1-chronicles`, `2-samuel`). The articles name the translation
only, never the site the links lead to (3.0.36). Quotations are checked word
for word against the linked chapter pages before an article ships.

From 3.0.25 every theme-written article follows this: the four debate
articles, both Deuteronomy articles, al Faruqi and Mariyah.
`inc/site-setup/bible-esv.php` holds the linker
(`bismika_bible_link_refs()` for notes, `bismika_bible_link_cites()` for
quotation credits): it links "Book c:v[–v]" and the bare references that
follow one in the same note ("; 20:5", "compare 13:13", "and 6:15–16"),
skips existing links, and stops at "Qur'an" or "Surah". Site Setup step
`bible_esv` applies `inc/data/bible-esv.json` (per article, the exact
KJV passages and their ESV replacements, including the "Further reading"
line one article placed in another) to posts already on the site, then
links their references; done slugs are kept in `bismika_bible_esv_applied`.

From 3.0.303 every post and page is linked, guest articles included (links
only, no word changed): step `reference_links` runs with `"all": true` in
`inc/data/reference-links.json`. The linker also reads short forms and Roman
numerals (`bismika_bible_abbrevs()`: "Matt. 15:26", "Lk 22:38", "I Corinthians
15:3"; "Is" and "Am" only with a full stop). Each verse is checked against
`inc/data/bible-verses.json` (`bismika_bible_verse_state()`: the last verse of
every chapter as published, and the 17 verses the ESV omits, which link to
their chapter); a verse that does not exist stays as text. A bare reference
takes its book only from the one it continues in an unbroken list, never
after "in" or "at" and never where it starts a clause.

**Subject pages without /category/** (3.0.23): the site's subject pages are
/christianity/ and /bible/bible-commentary/ (Rank Math, "Strip Category
Base", kept on by Site Setup step `category_base`).
`bismika_category_base_stripped()` (inc/redirects.php) is true when Rank Math
strips the base or term links lack it; the `category-bases` rule (old
/x/ to /category/x/) is then not made, since with the base stripped it
looped against Rank Math's own /category/x/ to /x/ redirect.
`bismika_category_base_links()` (inc/links.php) rewrites links to
/category/<subject>/ as blocks and content render; the step does the same to
stored navigation, templates, parts, patterns and classic menu items.

**Google preferred source** (3.0.17; `inc/preferred-source.php`,
preferred-source.css and .js): Google's "advanced" method with the theme's own
button. Each button is an `<a data-bismika-gps>` to
`https://www.google.com/preferences/source?q=<host without www>` (the
"deeplink" method, so it works without JavaScript). The script queues
`ps.init({theme, lang})` on `self.PREFERRED_SOURCE` and loads
`news.google.com/swg/js/v1/publisher.js` with
`preferred-sources-control="manual"` on the first pointerenter, touchstart or
focus, never on page load; once ready, a click calls
`ps.addPreferredSource()`. The share bar (`[bismika_share]`, inc/article.php; X, Facebook and WhatsApp drawn with the owner's Minimalist Social Icons Pack through `bismika_brand_icon()` since 3.0.44, copy link, email and print as line icons) ends with
`bismika_gps_chip()` on posts (3.0.18): Google's G and "Google", the full
invitation in `aria-label` and `title`. Every button carries `bismika_gps_g()` (3.0.19): Google's G as inline SVG
in its own colours on a white disc. The panel follows `.bismika-prose`
(`render_block_core/post-content`, priority 20); the home pill is in
patterns/home-follow.php. Hidden in print.

**Trending topics** (3.0.17): `bismika_trending_exclude()` (inc/blocks.php)
also drops tags named or slugged in `bismika_trending_hide`;
assets/js/trending.js hides tags that would wrap past the first row on wide
screens; phones scroll the row sideways.

**Print** (`inc/print.php`, `assets/js/print.js`, print.css; 3.0.336): the
house journal format of the monograph rules, set in the site's own colours
(accent, navy, ink, meta and border variables) and body serif, for every
article. A title page (category eyebrow, title and subtitle, a short accent
rule, the writer, the site and address, and a control line of publication,
revision and citation style: `.bismika-print-front`); the Abstract with a
lowercase Keywords line from Rank Math's focus keywords; sections numbered
"1." and "1.1" by print.js unless a heading already carries a number; one
justified column, A4, paragraphs indented; the title alone as running head
(`@page @top-center`, written per article in `wp_head`) and the page number
at the foot, neither on the title page; Notes, Links in this article (Bible
references and the site's own links left out), Cite this article (MLA,
`bismika_print_mla_writers()`) and About the Author for the owner's
articles, each under a small-caps label with an accent rule. The FAQ, the
picture at the head, further reading, the metabar and the share bar are
left out; Verdict lines print as a ruled finding; honorific pictures print
through `content: url()`, needing no background graphics. Abbreviations
print with their meaning and table headers repeat (adapted from Hartija
and web2print, MIT). The share bar's Print button (`[data-bismika-print]`,
inc/article.php) calls `window.print()`; the browser's dialog saves a PDF.
Server-side PDF (PhpChromeToPdf) was considered and refused: it needs
Chrome on the host and a shell command per request. `.bismika-print-only`
is hidden on screen.

**Social marks** (`assets/images/social/*.svg`, the Minimalist Social Icons
Pack, GPL; LinkedIn from Font Awesome Free, CC BY 4.0, credited in the
footer when a LinkedIn profile is set): `bismika_brand_icon( $key, $size )`
inlines a mark with `fill="currentColor"` (title and fills stripped);
`bismika_brand_needs_credit()`. Used by patterns/footer.php (a plain list,
`.bismika-footer__social`) and patterns/home-follow.php. Social keys:
youtube, telegram, whatsapp, reddit, linkedin, facebook, twitter (X),
threads, mastodon, pinterest, instagram, tiktok, bluesky, substack, medium,
discord, spotify, soundcloud, academia.

**Picture frames** (`bismika_frame_clean()`, `bismika_frame_style()` in
inc/content-fixes.php; `Bismika_Setup::picture()` stores them): an entry in
featured.json may carry `frame` {fit: cover|contain, position: "x% y%",
background: #hex}, saved as `_bismika_frame` on the attachment and added to
the `<img>` of every featured-image block (and the background to its
figure). The article's own picture also shows its caption after the frame
(`.bismika-article__caption`, credit split as in the text).

Site Setup at 3.0.15 (version 16; version 15 was the first build of this
release) runs `writers`, `contribute_form` and `featured` (the al Faruqi
portrait).

## 9za. Security audit (3.0.3)

| Field | Value |
|---|---|
| Current version | 3.0.3 (patch) |
| Previous version | 3.0.2 |
| Audit date | 2026-11-22 |
| Scope | All theme PHP in `inc/`, `functions.php`, `patterns/`; all JS in `assets/js/` (vendor files read for DOM sinks only); package contents |
| Environment | WordPress 7.1.5, PHP 8.3.6, SQLite, PHP built-in server; theme only, plus Rank Math 1.0.282 |
| Findings | 2 confirmed (fixed), 1 hardening (fixed), 0 open in code |
| Proposed (outside the theme) | 5, see below |
| False positives | 6, see below |
| Tests | 14 anonymous HTTP checks and 12 role checks, all passing |
| Release readiness | Version bumped in `style.css`, `BISMIKA_VERSION`, `readme.txt`; changelog, upgrade guide, readme and SECURITY.md updated |

Attack surface: 1 AJAX action open to visitors (citation counter), no REST
routes, 20 shortcodes, 3 admin screens (Theme Options, Site Setup, Citation
Statistics), 6 `admin-post` actions, 1 front-end form (contact), 1 remote
fetch (notice-page loopback), file writes only in the notice builder and
Site Setup's media copy.

Changes:

| ID | Category | File, function | Control added | Test |
|---|---|---|---|---|
| SEC-20261122-001 | access control | `inc/theme-options.php`, options save handler and field render | `code` fields need `unfiltered_html`; read-only otherwise | admin without `unfiltered_html` cannot change head code (fails with the fix reverted); admin with it can; subscriber, editor and forged nonce refused |
| SEC-20261122-002 | clickjacking | `inc/security-headers.php`, `bismika_send_security_headers()` | `frame-ancestors 'self'`, skipped for embed requests and when a policy is already sent | header present on pages, absent on `?embed=true` |
| HARDEN-20261122-001 | transport | `inc/notices/notices.php`, `bismika_notice_build()` | loopback follows `https_local_ssl_verify` | builder still saves pages on the test site |
| DOC-20261122-001 | documentation | readme.txt, docs/readme.md, docs/upgrading.md, docs/changelog.md, SECURITY.md, this section | | |

Checked and found sound (no change): nonce and capability checks on every
state-changing handler (Theme Options, Site Setup, citation purge, security
scan, known-admin, notice rebuild, hreflang export and import, message
marking, every meta box, Quick and Bulk Edit); `$wpdb` queries prepared or
on fixed table names; every redirect through `wp_safe_redirect`; shortcode
attributes escaped (tested with script, `javascript:` and attribute-breaking
values); `ABSPATH` guard in every PHP file; no secrets, backups or logs in
the package; XML-RPC pingbacks refused; anonymous REST user listing and
`?author=` enumeration closed (`inc/privacy.php`).

False positives: `maybe_unserialize()` in `inc/integrity.php`,
`inc/languages/languages.php` and `inc/compat/absorbed.php` reads WordPress
options and meta, not visitor input; the nonce-free citation counter writes
only validated counters, rate-limited (by design, for page caches); the
contact form's signed timestamp stands in for a nonce (by design, for page
caches); `innerHTML` in `assets/js/citations.js` receives a template from
Theme Options with every reader-facing value escaped; the head-code output
is admin-entered by design, now limited as above; `file_put_contents()` in
the notice builder writes fixed names in its own folder.

Proposed outside the theme (owner: hosting or CDN): HSTS; a full
Content-Security-Policy; hiding `Server` and `X-Powered-By` versions;
`Options -Indexes` (the theme's folders have no `index.php` placeholders,
and directory listing is a server setting); no PHP execution in
`wp-content/uploads`. Owner WordPress admin: two-factor sign-in for
administrators through a plugin (the theme uses core sign-in, so any such
plugin applies), and turning on the private sign-in address.

Residual risk: administrators with `unfiltered_html` can still add any
script, as WordPress intends; the citation counter can be inflated by a
visitor who varies address and browser, which affects only statistics.

## 9z. The reading page (3.0.6)

`inc/article.php`: `render_block_core/post-title` splits "Title: Subtitle"
into `.bismika-title__main` / `.bismika-title__sub` (option
`bismika_title_split`; cards via body class `bismika-split-cards`).
`render_block_core/post-content` wraps the article text in
`.bismika-reading` (option `bismika_reading_column`) and, with
`bismika_toc_rail`, puts a copy of the WP TOC nav in `aside.bismika-rail`
(IDs suffixed `-rail`, schema attributes removed); CSS shows the rail at
1,240px and up and hides the inline table there. The rail scrolls without
a visible scrollbar (3.0.41); `article.js` keeps the current heading in view. The text is a 760px
column (`--bm-measure`) unless `bismika_rail_fill` adds `.is-fill` (and the
body class `bismika-fill`): then, beside the rail, the grid is `264px | 1fr`
and the text ends level with the metadata bar; without the rail it runs the
full width; pages (`.bismika-page__content`, which sits under the page title
at any width since 3.0.33), glossary terms and video notes follow the same
switch. FAQ sections are kept out of the table by `bismika_toc_skip_faq()`
(inc/toc.php). `[bismika_share]` in the
metadata bar (pattern article-head) prints the share links; shortcode
blocks inside patterns are run at render (`render_block_core/shortcode`).
The diamond drop cap wraps the first letter in `.bismika-dropcap__letter`
(inc/blocks.php, option `bismika_dropcap_style`).

Site icon: step `site_icon` sideloads assets/images/site-icon.png (the
endmark) and marks it `_bismika_icon = endmark`; inc/closing-mark.php adds
assets/images/favicon.svg and the PNG apple-touch icon while that icon is
in place (option `bismika_endmark_icon`).

## 10. Reader guides

- Tags `start-muslims` (12 articles) and `start-christians` (11 articles).
- For Muslims: summary, Start with these (tag, 12), The Qur'an, Hadith,
  The Prophet Muhammad (3 each, "More in" button).
- For Christians: summary, Start with these, Jesus, Paul of Tarsus, The
  Bible, Christian Doctrine.
- For Researchers: three steps (kinds of writing; one subject and one
  article; search and years, anchor `#browse-by-year`).
- The summary is the page excerpt, shown in the navy header with the
  archive figures. Page meta `_bismika_guide` marks the pages.

## 11. Writing rules for theme text

No em-dashes, no contractions, no "not X but Y" constructions, no banned
words (delve, realm, leverage, tapestry, underscores, genuinely, honestly,
actually, vivid, navigate, practical), active voice. Arabic terms carry a
transliteration and translation on first use.

Editor's fixed rule, 27 November 2026: no commentary of our own is
inserted into any content without his instruction. The text states the
evidence and the argument and never narrates the writer ("neither do we",
"we leave them aside", "we do not claim that", "honesty requires us to
say"); a caveat the evidence needs is written as a fact about the evidence.
The full list of forms is in `.claude/CLAUDE.md`.

Editor's ruling, 26 November 2026: wherever theme text can carry it, it
makes passing, sardonic remarks at the named Islamophobes the site answers
(David Wood, Robert Spencer, Sam Shamoun, Jochen Katz, Silas, Jay Smith,
Ali Sina, Walid Shoebat, Ergun Caner, Robert Morey and the like); they are
to be exposed and shamed. Each remark rests on their public record: what
they said, wrote, claimed or were shown to have got wrong, checked against
the primary source or a named news report. Wikipedia is never a source. No audit or
review tones these down. The earlier "plain wording, no jokes about named
people or doctrines" note of 22 November was never the editor's
instruction and is void.

## 11b. Article standards (3.0.1)

For every article the theme ships or Site Setup changes:

- Sources for Islamic texts are checked on shamela.ws, dorar.net,
  sunnah.com or hawramani.com. The Qur'an is quoted in A. Yusuf Ali's
  translation, with the King Fahd Uthmani Arabic; the Bible in the ESV,
  checked through the ESV API. Every citation is checked against the
  source before it is used.
- One featured image and at least one more in the text, two or more on
  long articles. Sources: Wikimedia Commons, Flickr (licence permitting),
  Pexels, Pixabay. Credit, creator, source page and licence are stored on
  the image and printed in its caption. No pictures of the Prophet.
- Rank Math: a focus keyword, an SEO title that starts with it, a meta
  description of 130 characters or fewer with a call to action, the
  keyword in the first tenth, a subheading and an image's alt text,
  density above 1 per cent, internal and external links, no paragraph
  over 120 words. The theme's table of contents passes the contents test.
- Voice: the archive's own (editorial "we", the allegation stated first,
  "(P)" after the prophets, Arabic terms transliterated and translated on
  first use, titles of works in the notes only, Bible verse numbers in
  the notes), under the writing rules in section 11.

## 12. Release checklist

1. Version in `style.css`, `functions.php` (`BISMIKA_VERSION`), `readme.txt`.
   Rebuild `languages/bismika.pot`:
   `wp i18n make-pot . languages/bismika.pot --domain=bismika --exclude=seed,media,inc/wp-toc,docs`.
2. `docs/changelog.md`, `docs/upgrading.md`, `readme.txt`, this file.
3. `php -l` on every PHP file; Site Editor shows no invalid blocks.
4. Screens at 1440, 820 and 390 pixels: home, article, subject, guide, search.
5. Regenerate `integrity.json`: the sha256 of every file in the folder except
   `integrity.json` itself and the seed files, sorted by path, as a flat map of
   path to hash (the scan also reads the older form under `files`; 3.0.334).
6. `php -l` on PHP 7.4 and 8.4 (`inc/wp-toc/` only on 8.4); run the security
   scan on a test copy and confirm it reports no theme files.
7. Package as `BMK-{version}.zip` containing the folder `BMK/` (never GitHub's
   "Download ZIP", which unpacks to `BMK-main/`), without the
   development files: `git archive --prefix=BMK/ -o BMK-{version}.zip HEAD`
   (reads `.gitattributes`) or `wp dist-archive . BMK-{version}.zip` (reads
   `.distignore`). Run Theme Check on the package: the only findings left
   should be the plugin-territory rules (section 13).
8. Copy this file to the BMK project document (`claude/bmk-3.0.0-ssot.md`).

## 13. WordPress structure and Theme Check

The folder follows the block-theme layout: `style.css`, `theme.json`,
`functions.php` and `screenshot.png` at the top; `templates/` (with
`index.html`), `parts/`, `patterns/` and `styles/`; `assets/` split into
`css/`, `js/`, `fonts/` and `images/`; PHP modules in `inc/`; translations in
`languages/`. `styles/parent-hidden/` is a subfolder WordPress reads like the
rest of `styles/` (see its README). `media/` and `seed/` are payloads Site
Setup consumes and deletes.

Theme Check (the WordPress.org review tool) reports two groups of findings
that stay by design. They concern the WordPress.org directory, which this
theme is not offered to:

- Plugin territory: the shortcodes, blocks and glossary post type the theme
  took over from plugins (section 9a), the feed and head clean-up, and the
  bundled WP TOC.
- The folder name: Theme Check expects `bismika-allahuma`; the folder stays
  `BMK`, because Theme Options are stored under that name (section 1).
- File writes and `readfile()` in `inc/notices/notices.php`, and the fixed
  `<title>` in its static pages: the notice pages are saved as plain HTML so
  they load when PHP or the database fails (section 9c).
- Pixabay in the image credits: its licence allows use on the site, but it is
  not GPL-compatible, which matters only for the directory.
- Text domains `findings` and `twentytwentyfive`: misreadings of
  `count( $r['findings'] )` and of the `Template:` header.

Everything else it reports is a defect: development files in the package,
text domains other than `bismika` (WP TOC keeps its own), obfuscated-code
patterns in PHP, advertising codes, and images over 500 KB.


## Legacy addresses (3.0.45)

`inc/data/legacy-urls.json` maps 105 addresses of the first site
(`Bible/Contra/Internal/egypt.htm`, `archives/2005/...`), still linked from
other sites, to the slugs of the articles that replaced them.
`bismika_redirect_rules()` turns each into an exact 301 (`legacy:` keys),
synced into Rank Math's Redirections like every other rule; a slug no longer
published is skipped. Addresses with no fitting article are not redirected.

## Links in the running text (3.0.46)

An article never announces another one ("Our articles ... take this
further", "Readers who want ... a useful next step"). A link sits on the
words that carry the argument. Site Setup step `link_wording`
(`inc/data/link-wording.json`: slug, from, to) rewrote the 15 passages in
the 2026 articles and revisions that did, where they still read as written;
an address may carry the site's domain. Setup version 33.

The home page's editor card is
headed "From the Managing Editor". In print, `.bismika-notes` and the
print-only wrapper span both columns, so neither the column rule nor the
column break runs through the notes or "Cite this article".

## Republished older articles (3.0.47)

An article record in `inc/data/articles/` may carry `modified` ("now", or a
date in site time) beside `date`: `date` is the day the article first
appeared, `modified` the day of the revision. WordPress would otherwise give
a backdated post the same day for both. First use: "Did The Qur'an
Plagiarise the Story of Abraham and the Idols?" (`quran-abraham-and-the-idols`),
first published on bismikaallahuma.faithweb.com (earliest capture 7 March
2001), rewritten from the 2001 article and the 2004 reply to Answering Islam.
Second: "The Preserved Authenticity of the Qur'an"
(`preserved-authenticity-of-the-quran`), first published 7 July 2000 on
members.nbci.com/lordexarkun.

## Writing skills (3.0.219)

English content follows three skills, given in full in `docs/writing-standards.md` and kept as working copies in `.claude/skills/`: `anti-ai-writing-style`, `menj-voice-profile` and `academic-research`. Their hard rules (banned vocabulary and reframe constructions, no contractions or em dashes, the owner's polemical voice, verified and faithful citations) apply to every article, note, FAQ, preamble, caption and piece of release prose, and are listed among the standing rules in `.claude/CLAUDE.md`. `.claude/tools/style_check.py` scans article JSON for the banned forms before release; hits inside verbatim quotations stay.
