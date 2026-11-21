# Bismika Allahuma Theme

Block child theme of Twenty Twenty-Five for
[Bismika Allahuma: Muslim Responses to Anti-Islam Polemics](https://bismikaallahuma.org).

Version 3.0.1. Requires WordPress 6.9 or later (tested on 7.1) and PHP 7.4
or later; the built-in table of contents needs PHP 8.4. The folder name is
`BMK`. Works with Rank Math, with or without a connected account.

## Install

1. Keep Twenty Twenty-Five installed.
2. Upload `BMK-3.0.1.zip` and activate it. When replacing 2.x, choose
   "Replace current with uploaded" and read `upgrading.md` first.
3. Visit the Dashboard as an administrator. Site Setup runs once and
   reports what it changed in Appearance, Site Setup, where Undo lives.

## Where things are edited

| What | Where |
|---|---|
| DONATE link, footer text, editor card, book panel | Appearance, Theme Options |
| Colour scheme and text sizes | Theme Options, Colours & Type (or Editor, Styles) |
| Section menu and footer menus | Appearance, Editor, Navigation |
| Templates and template parts | Appearance, Editor, Templates |
| Editor's Picks | make a post sticky |
| Reader guide selections | tags "Start here: Muslims" and "Start here: Christians" |
| Ads | Theme Options, Ads; per post: "Hide ads on this post" |
| Citation box, styles, export files, search engine tags | Theme Options, Citations |
| Citation figures | Appearance, Citation Statistics |
| Justified article text | Theme Options, Articles, Text alignment |
| Closing mark (the Bismika seal after the last word) | Theme Options, Articles, Closing mark; per article: "Hide the closing mark" |
| Table of contents | Theme Options, Articles, Table of contents; `[toc]` in an article places it by hand |
| Error and maintenance pages | Theme Options, Notice Pages |
| Security scan: last result, Scan now | Theme Options, Advanced; alerts in the admin banner and Site Health |
| Structured data and meta tags | automatic: added to Rank Math's when it is connected, printed by the theme when it is not |
| Image credits and licences | the image's custom fields `_bismika_credit`, `_bismika_creator`, `_bismika_source`, `_bismika_license` |

## Building blocks

- Templates: `templates/*.html`
- Parts: `parts/header.html`, `parts/footer.html`
- Patterns: `patterns/*.php` (PHP, rendered with the page)
- Styles: `assets/css/` (one file per area, loaded per view);
  `kapitan.css` carries the ornament drawn from the Masjid Kapitan Keling
- Scripts: `assets/js/theme.js` (search overlay, back to top); one file per
  feature beside it (ads, citations, closing mark, notice pages)
- Fonts for scripts set as text: `assets/css/scripts.css` (Hebrew, Greek,
  inline Arabic); the Qur'an and hadith faces load from `inc/arabic-fonts.php`

Everything is a core block. Small PHP filters in `inc/blocks.php` add the
primary category pill, the "Next in" panel, the image fallback, initials
avatars, de-duplication between home sections and the archive ad row.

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

- `changelog.md`: every release
- `upgrading.md`: upgrade steps, what Site Setup changes, Undo
- `ssot.md`: architecture, decisions, option keys, filters, ads rules,
  images, structured data, the table of contents, article standards
- `../SECURITY.md`: the malware layers, the security scan and how to
  recover an infected site
- `../readme.txt`: the WordPress.org-style summary and credits for bundled
  fonts and code
