# The article standard

Source: `docs/ssot.md` section 11b (article standards), section 11 (writing rules), 9e-ii (featured photographs), "Links in the running text" (3.0.46), and `.claude/CLAUDE.md`. It applies to the site's own articles (the editor's and the team's). Guest articles, with another writer named in the Writer field, are left as their authors wrote them, apart from the site's own formatting (notes, credit lines, heading order, drop cap).

## What every own article has

1. **Sources checked.** Islamic texts checked in the Arabic (shamela, dorar, sunnah.com, hawramani); the Qur'an in A. Yusuf Ali with the King Fahd Uthmani Arabic; the Bible in the ESV, each verse linked to its page; every citation checked before use. A hadith or tafsir is cited as the work (al-Bukhari, no. 3), the number linked to the page, and the site where it was read is never named.
2. **Images.** One featured photograph, unique across the site, and at least one more in the text; two or more over 1,500 words. Credit, creator, source page and licence stored with the image and printed in the caption. No picture of the Prophet, no devotional figure, nothing immodest.
3. **Rank Math.** A focus keyword; an SEO title that starts with it; a meta description of 130 characters or fewer with a call to action; the keyword in the first tenth of the text, in a subheading and in an image's alt text; density above 1 per cent; an internal and an external link; no paragraph over 120 words (Site Setup step `long_paragraphs` cuts them at a sentence end).
4. **Structure.** An opening paragraph that says what the article answers; headings h2, h3, h4 in order and none skipped; the notes as footnotes in the theme's form; a closing that ends the argument; the Bismika seal.
5. **Voice.** The archive's editorial "we"; the allegation stated first; honorifics as ligatures (ﷺ and the rest, never in brackets); Arabic terms transliterated and translated on first use; titles of works in the notes; Bible verse numbers in the notes; no em-dashes, contractions, "not X but Y" or banned words; no commentary of our own; no concession to critics; dates plain, with CE or BCE only where needed; a short slug.

## How it is measured

`python3 .claude/tools/article_standard.py` reads the stored articles (seed, `inc/data/articles`, optimise and revision files), leaves out guest articles, and prints how many of the own articles meet each measurable point. `--list "<point>"` names the ones that do not. It reads the stored text, the stored SEO titles, the editor's featured picks and the Further reading lists: what Site Setup adds when it runs (a featured photograph for every article, honorific ligatures) is not counted.
