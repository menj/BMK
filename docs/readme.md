# Bismika Allahuma Theme

Block child theme of Twenty Twenty-Five for
[Bismika Allahuma: Muslim Responses to Anti-Islam Polemics](https://bismikaallahuma.org).

Version 3.0.382. Requires WordPress 6.9 or later (tested on 7.1) and PHP 7.4
or later; the built-in table of contents needs PHP 8.4. The folder name is
`BMK`. Works with Rank Math (tested with 1.0.282), with or without a
connected account.

## Install

1. Keep Twenty Twenty-Five installed.
2. Upload a zip whose folder is `BMK/` and choose "Replace current with
   uploaded". GitHub's "Download ZIP" unpacks to `BMK-main/`: rename the
   folder inside to `BMK` and zip it again first, or WordPress installs it
   beside the live theme and nothing changes. Read `upgrading.md` first.
3. Visit the Dashboard as an administrator. Site Setup runs the steps new
   to the site once and reports what it changed in Appearance, Site Setup,
   where Undo lives.

## Where things are edited

| What | Where |
|---|---|
| DONATE, CONTRIBUTE and CONTACT links and colours, footer text, editor card, book panel | Appearance, Theme Options |
| "Add as a preferred source" on Google (after articles, share bar, home page) | Theme Options, General, Google preferred source |
| Parallax on large pictures | Theme Options, General, Motion |
| Card excerpt length; tags left out of Trending topics | Theme Options, Homepage |
| Colour scheme and text sizes | Theme Options, Colours & Type (or Editor, Styles) |
| Section menu and footer menus | Appearance, Editor, Navigation |
| Templates and template parts | Appearance, Editor, Templates |
| Editor's Picks | make a post sticky, or tag it "Start here: Muslims" or "Start here: Christians" (shuffled on each visit) |
| Reader guide selections | tags "Start here: Muslims" and "Start here: Christians" |
| Ads | Theme Options, Ads; per post: "Hide ads on this post" |
| Citation box, styles, export files, search engine tags | Theme Options, Citations |
| Citation figures | Appearance, Citation Statistics |
| Justified article text | Theme Options, Articles, Text alignment |
| Closing mark (the Bismika seal after the last word) | Theme Options, Articles, Closing mark; per article: "Hide the closing mark" |
| Table of contents | Theme Options, Articles, Table of contents (FAQ sections are left out); `[toc]` in an article places it by hand |
| FAQ accordion | the plugin Convert Rank Math FAQ to Accordion; the theme's own (`inc/faq-accordion.php`) stands in only while the plugin is off or its script fails the check |
| Text width: the contents beside the text, text filling the page width | Theme Options, Articles, Reading |
| Error and maintenance pages | Theme Options, Notice Pages |
| Security scan: last result, Scan now | Theme Options, Advanced; alerts in the admin banner and Site Health |
| Structured data and meta tags | automatic: added to Rank Math's when it is connected, printed by the theme when it is not |
| Image credits and licences | the image's custom fields `_bismika_credit`, `_bismika_creator`, `_bismika_source`, `_bismika_license`; the theme's own pictures in `inc/data/featured.json` and `inc/data/featured-images.json` |
| Bible quotations in the theme's articles | the ESV, each reference linked to its verse (`inc/site-setup/bible-esv.php`, `inc/data/bible-esv.json`) |
| Hadith gradings in the theme's own articles | `inc/data/hadith-grades.json`, written by the Site Setup step `hadith_grades` (guest articles are left as written) |
| Translations of an article (hreflang) | the article's "Translations" box; subjects and tags on their edit screens; Theme Options, Languages (check, CSV) |
| Unlisted articles | the article's "Unlisted" box, Quick Edit or Bulk Edit; the list in Theme Options, Articles |
| Cookie consent bar | Theme Options, Privacy |
| Private sign-in address | Theme Options, Sign-in; `define( 'BISMIKA_SIGNIN_OFF', true );` in wp-config.php to undo |
| XML-RPC for the mobile apps | `define( 'BISMIKA_KEEP_XMLRPC', true );` in wp-config.php (Jetpack keeps it open by itself) |
| Wikipedia preview on a word | the "Wikipedia preview" button in the editor's text toolbar |
| The Sitemap page | Rank Math, Sitemap Settings, HTML Sitemap (the theme draws it as an index) |
| Glossary terms | Glossary in the admin menu; the index is /glossary/, linked in the footer (not on the Sitemap) |
| Contact form, Messages | Theme Options, Contact; Messages in the admin menu |
| Videos | Theme Options, Videos; Videos in the admin menu |
| Writers' names, footnotes, abstract box | Theme Options, Authors, Footnotes, Articles |

## Building blocks

- Templates: `templates/*.html`
- Parts: `parts/header.html`, `parts/footer.html`
- Patterns: `patterns/*.php` (PHP, rendered with the page)
- Styles: `assets/css/` (one file per area, loaded per view);
  `kapitan.css` carries the ornament drawn from the Masjid Kapitan Keling
- Scripts: `assets/js/theme.js` (search overlay, back to top); one file per
  feature beside it (ads, citations, closing mark, notice pages, footnotes,
  lightbox, videos, response indexes, Wikipedia previews, consent, the
  sitemap and glossary filter, parallax, the Google preferred source
  button, the one-row Trending topics, print, the contact form, the admin
  editors)
- Fonts for scripts set as text: `assets/css/scripts.css` (Hebrew, Greek,
  inline Arabic); the Qur'an and hadith faces load from `inc/arabic-fonts.php`

Everything is a core block. Small PHP filters in `inc/blocks.php` add the
primary subject label, the "Next in" panel, the image fallback, initials
avatars, de-duplication between home sections and the archive ad row;
`inc/content-fixes.php` repairs older articles as they are drawn.

## Citations

Place `[cite]` in an article, or the Citation block, for a citation box.
`[cite_bibliography]` lists every article cited on the page. Switch on
"Add a citation box to every article automatically" in Theme Options,
Citations, to give every article a box; articles that place their own box
keep just that one.

## WP-CLI

```
wp bismika start-here              # dry run of the reader guides build
wp bismika start-here --apply      # build them
wp bismika start-here --apply --rebuild
```

## Documentation

- [UI and reading experience review](ux-review-2026-12.md) (17 December 2026)
- `changelog.md`: every release
- `upgrading.md`: upgrade steps, what Site Setup changes, Undo
- `ssot.md`: architecture, decisions, option keys, filters, ads rules,
  images, structured data, the table of contents, article standards
- `writing-standards.md`: the owner's three writing skills in full
  (anti-AI style, voice profile, academic research), binding on all
  English content
- `../SECURITY.md`: the malware layers, the security scan and how to
  recover an infected site
- `../readme.txt`: the WordPress.org-style summary and credits for bundled
  fonts and code
