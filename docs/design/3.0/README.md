# Bismika Allahuma 3.0 — design direction

**Status:** proposal, 10 November 2026. No theme code has been written against this yet.
The theme in this branch is still v2.15.0.

These mockups show the "Bismika Allahuma 2030" base design with a small set of additions.
Yellow tags and dashed outlines mark everything that is not in the 2030 design.
Layout widths and spacing follow the Twenty Twenty-Five 1.5 parent (1340px wide size, its spacing scale).

| File | Page |
|------|------|
| `homepage.jpg` | Homepage |
| `article.jpg` | Single article |
| `archive.jpg` | Category archive |
| `contributors.jpg` | Contributors page (new) |
| `theme-options.jpg` | Theme Options admin screen |

Photos, logo and fonts in the mockups are cropped from the 2030 PDF and this repo, so images are
low resolution. Bracketed text is placeholder copy.

## Additions to the 2030 design

Taken from the IDI reference site, only where the 2030 design has no equivalent:

- Author panel at the end of each article, with ORCID / Academia / Wikidata / X profile links
  (also output as `sameAs` in the author's `Person` schema)
- Contributors page: circular portraits, name and role
- Subject chips on archive pages
- Announcement strip (optional start and end dates) and newsletter strip
- Share row and footer icons drawn from the minimalist social icon pack, replacing the
  malformed Pinterest, Threads, Mastodon and Truth Social icons in v2.15.0

## Plugins to build into the theme

| Plugin replaced | Where it lives |
|-----------------|----------------|
| Reading Progress Bar 1.3.1 | Theme Options → Reading |
| Unlist Posts & Pages 1.2.1 | Checkbox in the post editor |
| Pretty Search Permalinks 1.3 | Theme Options → Search |
| WPS Hide Login 1.9.18 | Theme Options → Security |

## Theme Options

New tabs: Bands, Authors, Reading, Search, Security. Every addition gets an on/off switch and its
own settings, read through `bismika_opt()`. Colours go through CSS custom properties.

## Open decisions

- Whether the 2030 homepage sections get per-section on/off switches and reordering
- Which social networks appear in the footer and share rows
- Truth Social: the icon pack has no icon for it
- LinkedIn icon is Font Awesome (CC BY 4.0) and needs a credit line on the site
