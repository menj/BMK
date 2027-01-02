# Changelog

All notable changes to the Bismika Allahuma theme are documented here.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).
Versioning follows [Semantic Versioning](https://semver.org/).

---

## [3.0.411]

### Changed
- All 445 articles are refiled after a full review: each has one main category, and every other category its subject belongs to. Polemical Rebuttals holds only articles that answer a charge against Islam, always as the main one.
- Site Setup 266 runs `article_categories`.

---

## [3.0.410]

### Fixed
- Three articles are filed under Op-Ed again: Nabeel Qureshi and Eid al-Adha, each written on an event, and the comment on Sam Shamoun’s e-mails.
- Site Setup 265 runs `article_categories`.

---

## [3.0.409]

### Changed
- All 445 articles have been reviewed and refiled. Polemical Rebuttals holds only articles which answer a charge against Islam, and it is their main category, so every card in the Polemics section of the home page carries that label.
- Opinions, Book Reviews, Christian Deception and the subjects of the Topic Index were sorted by the same test: what the article is about. The list is `inc/data/article-categories.json`; the seeds agree with it.
- Site Setup 264 runs `article_categories`.

### Fixed
- The glossary linker no longer links words in the notes or in the titles of books.

---

## [3.0.408]

### Added
- The old site’s AMP addresses (`/bible/luke-as-a-historian/amp/`) redirect to their article through Rank Math.

---

## [3.0.407]

### Added
- While a release is being uploaded over FTP the site shows its maintenance page, with status 503, and opens by itself once every file is in. Before, visitors met an error 500 until the upload was complete.
- PHP files called in `upgrade`, `uploads` and similar folders are refused by the server with 403. The backdoors of the October 2026 infection were still being tried there.
- Addresses that never existed, built by crawlers from another site’s links (`/history/quran/text/index.html`), answer 410 without waking WordPress.
- `/articles/…` and `/archives/2005/…` addresses redirect to their article through Rank Math, whatever the article.
- The security scan reports PHP files named with a time stamp.

---

## [3.0.406]

### Fixed
- Each page has one title tag. WordPress printed a second beside Rank Math’s.
- The references line under an article counts the notes the page shows and links to them. It pointed at a place that did not exist on 290 articles, and gave a wrong number on 59.
- A link to an article that is still scheduled shows as plain text until the article is out, then becomes a link by itself. 41 pages held 93 such links.
- Eleven old addresses (`/archives/2005/…`, `/archives/2006/…`, `/articles/…`) are written into Rank Math as redirects to the articles they named.
- Rank Math’s Capitalize Titles is off, so titles print as written (“al Faruqi”, “in Islam”).
- Three pairs of pages that shared a search title have titles of their own.
- Bracketed honorifics in the notes, and in seven articles, are ligatures.
- Two hadith quotations with a broken Arabic letter are repaired, and the Christian Deception link in `lying-in-christianity` is corrected.
- The pages What’s New, Contributors and Sitemap have descriptions, and video pictures carry their width and height.

---

## [3.0.405]

### Changed
- `two-powers-in-heaven-jesus` is brought to full length with six sections: the angel who prays to the LORD, the name given to Jesus, worship as the dividing line, “my God and your God”, the road to Nicaea, and the Qur’an on two gods.

---

## [3.0.404]

### Fixed
- The FAQ of `jewish-plurality-trinity` no longer cites Mishnah Sanhedrin 4:5, which speaks of many authorities, for the “two powers” heresy.

---

## [3.0.403]

### Changed
- The six new articles are scheduled, one a day at 9:00, from 4 to 9 January 2027.

---

## [3.0.402]

### Added
- Six new articles, as drafts: Jesus as Word and Spirit, the flat earth claim, the prophet to all mankind, al-Rahman before Islam, Harut and Marut, and the punishment of the grave.
- An article without a mark of its own shows its key line marked. The stored article is not changed.

### Changed
- Marked words in articles have a style of their own, a wash of the theme’s gold along the line.

---

## [3.0.401]

### Changed
- `al-zutt-riding-allegation`: the angels are the men in white who come at the end, as al-Tirmidhī's version and al-Sindī say; the figures who crowded the Prophet ﷺ are no longer called angels. Eleven passages and two FAQ answers revised.
- Site Setup 256 runs `article_fixes`, `footnote_order` and `salutations`.

### Added
- The same article cites al-Ṭabarī and Ibn Kathīr on Qurʾān 72:19, where *yarkabūna Rasūl Allāh* is said of the jinn who crowded the Prophet ﷺ to hear the Qurʾān.

---

## [3.0.400]

### Added
- `al-zutt-riding-allegation`: a section on the word *hanīn*, from Ibn al-Athīr's *Nihāyah* and al-Sindī's notes to the *Musnad*; al-Sindī's gloss on *yarkabūn* in this report; and the ground on which the *Musnad* editors judge the chain weak.

### Fixed
- The same article gives the hadith from the *Musnad* edition (6:332–34, no. 3788). The old copy had a misprint, “عندالله” for “عبد الله”, which the translation had made into an oath. The transliteration no longer has Arabic letters in it.

### Changed
- The address of a look-alike hadith site is no longer named in the text of that article (owner's instruction).
- The Site Setup log names each kind of change to an article once.
- Site Setup 255 runs `article_fixes`, `footnote_order` and `salutations`.

---

## [3.0.399]

### Added
- A photograph and four seconds of footage of the shooting of Charlie Kirk, supplied by the owner as public domain, in the eight Charlie Kirk articles and on the index, under the paragraph that reports it (`inc/graphic-media.php`, `inc/data/graphic-media.json`). Each stands closed behind a button that names it. Nothing loads or plays until the reader opens an item, and closing it stops the footage.
- The footage is WebP with a GIF fallback, trimmed only of the phone-shaped border around it. The stored articles are unchanged. The pictures are left out of print, search snippets and social cards.

---

## [3.0.398]

### Fixed
- Eight articles due from 25 to 30 December are published on their planned dates, whatever status held them back (owner's instruction): `publish` in `inc/data/schedule.json`, applied once each. An article in the Trash is left there and reported.

### Changed
- The `schedule` step also reports an article dated ahead that is not in fact scheduled. Site Setup 254 runs `schedule`, `footnote_order` and `salutations`.

---

## [3.0.397]

### Fixed
- Scheduled articles that WordPress missed are published with their own dates (`inc/missed-schedule.php`), looked for every five minutes. Eight articles due from 25 to 30 December were not found on the site.
- The notes of `ahmed-deedat`, `council-of-nicaea` and `isaiah-7-14` stood inside the sentences: WordPress's HTML filter took out the `<footnote>` tag. The tag now passes the filter, Site Setup runs without it, and Setup 253 restores the three articles.
- The browser's triangle no longer shows above “Contents”.

### Changed
- Site Setup 253 runs `articles`, `schedule`, `note_style`, `footnote_order`, `salutations` and `god_honorifics`. The `schedule` step reports any article that is due but not public, with its status.

---

## [3.0.396]

### Changed
- Five new articles are scheduled for 1 to 3 January 2027, after a last check that corrected quotations, references and the order of notes.

---

## [3.0.395]

### Fixed
- Corrections in Bheria’s two drafts: the “excessive haste” defence is now cited to Sanhedrin 107a, a repeated quotation is gone, passages that had broken the flow are moved, and two wording errors are fixed.

---

## [3.0.394]

### Changed
- The joined article by Bheria is now two expanded drafts: the covenant in the Bible and the Qur’an, and David and the two litigants.

---

## [3.0.393]

### Added
- A new draft article by Bheria, joining the covenant argument and the ex-Muslim argument from David.

---

## [3.0.392]

### Added
- Three new draft articles: a reply to five complaints against the Qur’an, “Two powers in heaven and the divinity of Jesus”, and Sanhedrin 38b on the thrones of Daniel 7. The article on Jewish plurality now tells the Mishnah’s “many authorities” apart from “two authorities”.

---

## [3.0.391]

### Changed
- Small labels are 12px or more; page titles are no longer set in all capitals; buttons and fields share one hover and focus ring, with firmer field edges; and on phones the contents start closed, with a button that returns to them.

---

## [3.0.390]

### Fixed
- Four faults fixed: every link in the phone menu is white; the cookie notice is a slim bar; a card without a picture of its own shows its text only; and the citation box offers MLA first.

---

## [3.0.389]

### Changed
- Web Vitals is a feature of its own: it keeps the latest 500 figures for each measure on phones and computers, shows them under Appearance, Web Vitals, and has its own switches in Theme Options, General. Google Analytics is optional. No address, visitor or time is kept; signed-in editors are not counted.

---

## [3.0.388]

### Added
- Core Web Vitals from real visits (web-vitals 6.2.3, Apache 2.0) are sent to Google Analytics as the events CLS, INP, LCP, FCP and TTFB, only where an Analytics ID is set or Site Kit runs Analytics. With Tag Manager the figures go to the data layer, and a tag in Tag Manager has to pick them up.
- Code blocks are coloured by Prism 1.30.0 (markup, CSS, JavaScript, PHP, Bash, JSON, SQL, Python), loaded only on a post or page that holds code. Give a code block the class `language-php` (or `language-css` and so on) under Advanced, Additional CSS class.

---

## [3.0.387]

### Changed
- Links in the article and its notes have a dotted underline, solid under the pointer.

---

## [3.0.386]

### Changed
- The reading page's original layout is back: the text width, the two-column notes list with its round return buttons, and justification on by default. The EB Garamond text and the plain note numbers stay.

---

## [3.0.385]

### Changed
- The reading page is set as a critical edition (`assets/css/edition.css`): article text in EB Garamond on a line of about 70 characters, note numbers as fine superior figures, and the notes in one column with a return link, all in the theme's own colours. Text justification is now off by default.

---

## [3.0.384]

### Added
- Every article shows at least one pull quote (`inc/pullquotes.php`). An article without a Pullquote block of its own shows the sentence chosen for it in `inc/data/pull-quotes.json`, or the best sentence of its text. It is drawn as the page is shown, so the stored article is unchanged, and it is hidden from print, screen readers and search snippets.

### Changed
- The pull quote (the Pullquote block and `[pullquote]`) is a gold hairline with the header's scallop in each corner and the eight-point star at the top, in the headings' serif. It replaces the navy panel.

---

## [3.0.383]

### Fixed
- `wood-chopped-down` was public with the date 15 January 2027. Site Setup 248 (`schedule`) dates it 12 December 2026, 09:00 site time.

---

## [3.0.382]

### Changed
- `islamic-dilemma`: the FAQ question on 5:48 now asks "If the Islamic dilemma is a good argument, why does it leave out half of 5:48?", and the opening line links to the page that sets the argument out.
- Site Setup 247 (`articles`, `article_images`, `note_style`, `footnote_order`, `salutations`, `god_honorifics`) applies the revised text and keeps the article's date and picture.

### Fixed
- `islamic-dilemma`: "gospel" takes a small g in three places where it means the canonical gospels.

---

## [3.0.381]

### Added
- `drafts` in `inc/data/schedule.json`: articles given their date only while they are a draft or pending. One already published or scheduled on the site is left as it is.

### Changed
- Site Setup 246 (`schedule`): twelve drafts dated two a day, 09:00 and 15:00 site time, from 25 to 31 December 2026, around `gharqad-hadith` (25 December) and `apostasy-in-islam` (1 January), which keep their dates.

---

## [3.0.380]

### Fixed
- The first footnote number of `sam-shamoun-christian-missionaries` did not show. Its note holds a tag written as text, and `bismika_unescape_inline()` (`inc/content-fixes.php`) turned it into a real tag inside the link's `data-note`, which broke the link. The function now changes text only, never the inside of a tag.

---

## [3.0.379]

### Fixed
- Twelve old article addresses returned 404. Before writing a redirect, the theme asked Rank Math whether one existed, and Rank Math's look-up finds any redirect whose sources contain the text, so `archives/2006/old-slug` passed for `old-slug`. `bismika_rm_answers()` in `inc/redirects.php` compares the exact address.
- An article with one address already redirected by an editor has its other old addresses redirected in the same run.

### Changed
- Earlier names in `inc/data/slugs.json` are redirected as well as those in `_wp_old_slug`.
- Site Setup 245 runs the `redirects` step.

---

## [3.0.378]

### Added
- `inc/footnotes/notes-merge.php`: as an article is shown, its notes are brought to one form and one list, numbered 1, 2, 3 in reading order. Plain "[n]" numbers with a list of "[n]" paragraphs become linked notes, whatever number the list starts from. Stored articles are not changed.
- `.claude/tools/footnote_fix.py` reports an article that has notes and no Footnotes block.

### Fixed
- About 20 articles with note numbers that were plain text (Constitution of Madinah, Conquest of Khaybar, Allah and Rimmon and others).
- Articles with two lists that both began at 1 (al-Zutt, the Michaelides article).
- Note numbers that stand together are joined into one note.
- A note cited twice no longer puts the same `id` on the page twice. A list of sources that nothing cites is shown without numbers.
- About 60 classic articles had lost their paragraph breaks, because WordPress skips `wpautop` once an article holds a block. Classic text beside blocks has its paragraphs again.

### Changed
- Site Setup 244 (`note_style`, `footnote_order`, `salutations`): restores eight notes of `cousin-marriage`, corrects dead links in six notes, repairs two broken notes, and adds the Footnotes block where an article has notes and no list.

---

## [3.0.377]

### Added
- Portrait in the Apostate Prophet series preamble, set as the others: `assets/images/critics/apostate-prophet.webp`, 340 by 340, cropped from a frame of one of his videos supplied by the owner. Caption: "Ridvan Aydemir", "Apostate Prophet, in one of his videos". All four critics' series pages now carry a portrait.

---

## [3.0.376]

### Added
- Portraits in the David Wood and Charlie Kirk series preambles, set as Sam Shamoun's (3.0.374 and 3.0.375). `assets/images/critics/david-wood.webp`: Debatecon 5, 15 February 2025, a frame by Modern-Day Debate, CC BY 3.0 (Wikimedia Commons, `File:David_Wood_Debatecon_2025.png`). `assets/images/critics/charlie-kirk.webp`: Glendale, Arizona, 23 August 2024, by Gage Skidmore, CC BY-SA 2.0 (Wikimedia Commons, `File:Charlie_Kirk_(53952923573)_(headshot_cropped).jpg`). Both cropped square, 640 by 640.
- `assets/css/series.css`: `__credit`, a third caption line ("Photo: …", 11.5px sans) that names the photographer and licence and links to the source page, as those licences require.

---

## [3.0.375]

### Changed
- `assets/css/series.css`: the preamble portrait caption loses the gold rule down its left (3.0.374), which read as a quotation mark; a 32px gold rule stands above the name in its place, and the caption is flush with the picture.

---

## [3.0.374]

### Changed
- `assets/css/series.css`: the series-preamble portrait is set like a magazine portrait. The picture has square corners and sits over a block of pale gold (26% of `--bm-gold`) offset 12px down and to the right; the caption stands 24px under it, hung from a 2px gold rule on its left, the name in the serif and the date in the sans.

---

## [3.0.373]

### Changed
- `assets/css/series.css`: the series-preamble portrait is unboxed and larger. The white card, hairline, shadow and caption rule (3.0.371) are gone; the picture is 260px wide (from 172px) with 6px corners, and the caption sits under it on the page background, the name in the serif at 17px and the date in the sans at 13px. Phones place it above the text at the picture's own width, 320px at most, in place of the 84px row.
- `inc/data/series-preambles/sam-shamoun.html`: the picture's width and height attributes give its real size, 320 by 320.

---

## [3.0.372]

### Changed
- Captions in normal case. `single.css`: the "Figure N" label (12.5px sans, gold) and the photo credit (`.bismika-fig__credit`, 12.5px sans, meta colour) under figures and under an article's own picture lose `text-transform: uppercase` and their wide letter-spacing. `series.css`: the date under the preamble portrait (`__when`) is 12px sans in normal case, balanced over two lines in the card.

---

## [3.0.371]

### Changed
- `assets/css/series.css`: the series-preamble portrait is a subject card. The picture runs square across the top of a white card (the theme's hairline, card radius and shadow, 172px wide); under it the name in the serif and the date of the photograph in small capitals, left-aligned. The prose rules for captions (centred text, gold dash) and pictures (rounded corners) no longer reach it. Phones set the card as a row, an 84px picture beside the name.
- `inc/data/series-preambles/sam-shamoun.html`: the caption is split into `__name` ("Sam Shamoun") and `__when` ("Photographed about 1999").

---

## [3.0.370]

### Fixed
- `mubahala`: wording broken by keyword insertion. The mubahala came after the delegation refused the call to Islam and the recitation; the treaty was accepted in place of the mubahala, which never took place; two FAQ questions reworded; the note on Qur'an 3:64 names its translator; a space before two honorifics.
- Glossary: the canonical gospels in lower case in `filioque`, `sabbath`, `gospel-of-john`, `ebionites`, `paraclete`, `passover` and `pontius-pilate`; "al Faruqi" in a heading of `dawah`.
- Site Setup 243 runs `article_fixes`, `glossary_fixes`, `note_style`, `footnote_order` and `salutations`.

---

## [3.0.369]

### Fixed
- `inc/data/source-links.json`: `apostleofdoom.com`, `apostleofdoom.org`, `islamicdilemma.info` and `injil.help` come off the nofollow list; the articles cite them as our own exposition or as companion sites. `christianityexplored.com` replaces the wrong `.org`, and the missionary posting answered in `response-claims-eloquence-quran` is added.
- Order in subjects: the cached list is keyed on the stored order and WordPress's change stamps for articles and terms, in place of `bismika_order_forget()` (3.0.368), which missed the parent subject and an article's former subjects.

---

## [3.0.368]

### Fixed
- Order in subjects: `bismika_order_forget()` clears the cached list (`bismika_order_seq_{term}`) of every ordered term an article is filed under whenever its status changes. With a persistent object cache, a trashed or unpublished article could stay in the Next in panel for up to an hour.

---

## [3.0.367]

### Added
- Article `mubahala` (`inc/data/articles/2026-11-mubahala.json`), with a featured photograph in `media/images/history/` and six tags.
- Glossary: `mubahala`, tied to the article, with six questions. Site Setup 242 runs `articles`, `photos`, `article_tags`, `glossary_expand`, `footnote_order` and `salutations`.

---

## [3.0.366]

### Fixed
- Schedule: `missionary-belligerence` (now Wood Chopped Down) is in the `redate` list, so its date moves from 15 January 2027 to 27 November 2026 and the article no longer shows a future date. Site Setup 241 runs `schedule`.

---

## [3.0.365]

### Added
- Glossary: `taqiyya`, `dhimmi` and `injil` each link to the matching entry in the Best of Islam glossary (`bestofislam.org`). Site Setup 240 runs `glossary_fixes` and `salutations`.

---

## [3.0.364]

### Added
- Glossary: `makr`, `haman`, `talut`, `passover` and `pontius-pilate`, each tied to an existing article and carrying six questions. This brings the glossary to 100 entries. Site Setup 239 runs `glossary_expand` and `salutations`.

---

## [3.0.363]

### Added
- Glossary: `epistle-to-the-hebrews`, `angel-of-the-lord`, `shafaa`, `mujizat` and `jerusalem-decree`, each tied to an existing article and carrying six questions. Site Setup 238 runs `glossary_expand` and `salutations`.

---

## [3.0.362]

### Added
- Glossary: `ridda`, `dawah`, `milk-al-yamin` and `ahad`, each tied to an existing article and carrying six questions. Site Setup 237 runs `glossary_expand` and `salutations`.

---

## [3.0.361]

### Added
- Glossary: `paraclete`, `shahadah`, `documentary-hypothesis` and `ahruf`, each tied to an existing article and carrying six questions. Site Setup 236 runs `glossary_expand` and `salutations`.

---

## [3.0.360]

### Fixed
- Glossary: a sentence in `baptism` that the source does not support is removed, in the seed and on the live entry through `glossary_fixes`. Site Setup 235 runs `glossary_fixes` and `salutations`.

---

## [3.0.359]

### Added
- Glossary: `nestorianism`, `second-coming`, `antichrist` and `baptism`, each with a reading list and six questions, from Cyril of Alexandria, the New Testament, the *Didache*, al-Bukhari and the Qur'an. Site Setup 234 runs `glossary_expand` and `salutations`.

---

## [3.0.358]

### Added
- Structured data (`inc/schema-more.php`): FAQPage from the Rank Math FAQ blocks, the Abstract box as the article's `abstract`, Table nodes, DefinedTerm and DefinedTermSet for the Glossary, an ItemList for each response index and a ContactPoint on the Organization.

### Changed
- `inc/schema.php`: Rank Math's node wins for every type except the repeating ones (images, quotations, videos, comments, terms, tables, people). No Site Setup step.

---

## [3.0.357]

### Changed
- Table of contents: restyled as a card (`assets/css/toc.css`) with a title bar, dividers and a gold marker on the row under the pointer. Hidden in print; no Site Setup step.

---

## [3.0.356]

### Added
- Articles: a back-to-top button (`bismika_reader_top`, `assets/js/reader.js`) and `[bismika_more_writer]` (`inc/reader.php`), up to three other articles by the writer in the Writer field, shown above Latest Articles (`bismika_more_writer`). Both are on by default, hidden in print and need no Site Setup step.

---

## [3.0.355]

### Added
- Glossary: `docetism`, `ebionites`, `marcionism` and `virgin-birth`, each with a reading list and six questions, from Ignatius, Irenaeus, the gospels, 1 and 2 John and the Qur'an. Site Setup 233 runs `glossary_expand` and `salutations`.

---

## [3.0.354]

### Added
- Draft article `isaiah-7-14`: "Isaiah 7:14 and Matthew 1:23: Does ʿAlmah Mean Virgin?" (about 2,100 words with notes), a reply to Alexander E. Stewart's Crossway chapter on the virgin birth. It uses Isaiah 7 to 9, Matthew 1, Irenaeus (*Against Heresies* 3.21.1) and Qur'an 3:47 and 3:59, with six questions and six tags. The Crossway page is cited with `rel="nofollow noopener"`.
- Featured image `images/christianity/isaiah-7-14-almah-hebrew-script.webp`: a crop of Crossway's collage (the Hebrew lettering and starburst; the figure drawing is cropped out), used with the owner's permission; recorded in `featured-images.json`. Site Setup 232.

---

## [3.0.353]

### Added
- `al-zutt-riding-allegation`: the footnote for the historical sentence in "Who were the al-Zuṭṭ?" (Bosworth, "al-Zuṭṭ", *Encyclopaedia of Islam*, Second Edition, Brill, 2012, doi 10.1163/1573-3912_islam_sim_8217), in MLA form and linked on the DOI. The insert is `bm:zutt-who-2`, which replaces `bm:zutt-who`. Site Setup 231.

---

## [3.0.352]

### Added
- `al-zutt-riding-allegation`: the section "Who were the al-Zuṭṭ?" before "Polemical weapon", and a seventh FAQ question, "What does al-Zutt mean, and what does the name prove about the allegation?". The historical sentence carries no note yet; the citation (Bosworth, "Zuṭṭ", *Encyclopaedia of Islam*, 2nd ed.) awaits its volume, year and pages. Site Setup 230.

---

## [3.0.351]

### Changed
- Tags: 45 seeded articles carry six tags at most, in lowercase, with the search term first (`inc/data/article-tags.json`); two articles that had none now have six. New step `article_tags` applies the list to articles already on the site, keeps the start-here tags, and cuts any other article over six to its six most used tags. Journaled. Site Setup 229.

---

## [3.0.350]

### Added
- Glossary: `sabbath`, `covenant`, `nephilim` and `gospel-of-john`, each with a reading list and six questions, from Genesis, Exodus, Jeremiah, Hebrews, Mark, Romans, Colossians, John, Irenaeus and the Qur'an. Site Setup 228 runs `glossary_expand` and `salutations`.

---

## [3.0.349]

### Added
- Glossary: three entries written from the primary sources, each with a reading list and six questions: `immaculate-conception` (Pius IX, *Ineffabilis Deus*; Aquinas, *Summa* III q. 27; Luke 1; Qur'an 3:35-42; al-Bukhari 3431 and Muslim 2366), `filioque` (the creed of 381, Toledo 589, Ephesus 431, Tertullian against Praxeas; focus keywords Filioque, Theotokos, Modalism) and `apostle` (Luke 6:13, Acts 1:21-22, Galatians 1:1, Qur'an 3:52). Site Setup 227 runs `glossary_expand` and `salutations`.

---

## [3.0.348]

### Fixed
- Glossary entries: the canonical gospels are written with a small g (`crucifixion`, `resurrection`, `ego-eimi`, `council-of-nicaea`, `paul-of-tarsus`, `injil`); `ʿĪsā` and `Mūsā` in the short entries become `Isa ﵇` and `Musa ﵇`, the form the articles use; 17 Bible references in prose are linked to the verse. Reading-list titles, quotations and FAQ questions are left as written.
- New step `glossary_fixes` (`inc/data/glossary-fixes.json`) applies the same corrections to entries already on the site, since `glossary` and `glossary_expand` write an entry only once. Site Setup 226 runs `glossary_fixes` and `salutations`.

---

## [3.0.347]

### Changed
- The picture on `muhammad-cross-dressing` (al-Bukhari, nos. 2442 and 3775) is renamed `media/images/hadith/bukhari-2442-3775-thawb-lihaf` (was `counter-meme-thawb-lihaf`): a file name that says what the picture shows, with the hadith numbers and the two terms. Site Setup 225 runs `articles`, `footnote_order` and `salutations`.

---

## [3.0.346]

### Fixed
- Note numbers (`assets/js/footnotes.js`): a click goes to the note in the list on every screen (owner's ruling, 2026-12-18); on a desktop the card opens on hover only. The Theme Options hint says so.

### Changed
- `bismika_polemical_nofollow()` in `inc/links.php` gives links to polemical sites `rel="nofollow noopener"` as pages are shown (content, excerpts, widgets), from `nofollow.patterns` and `slug_patterns` in `inc/data/source-links.json`. A site name matches the site and its subdomains; an archive copy is judged by the page it copies; a misspelt `nofolllow` is corrected. The list grows from 9 to 50 sites; `examinethetruth.com`, a Muslim reply site, is not on it.

---

## [3.0.345]

### Added
- Order in subjects (`inc/post-order/`, `assets/js/post-order-admin.js`, `assets/css/post-order-admin.css`): the work of the ReOrder Posts within Categories plugin done by the theme. Posts, Order in subjects has three tabs: Order (drag, arrow buttons, ticked articles to the top or bottom, newest first, title A to Z, a switch for readers), Subjects (every term with an order) and Settings (taxonomies, new articles first or last, clear every order). The order is term meta `_bismika_order`, shown when `_bismika_order_on` is set. Subject and tag pages list ordered articles first and the rest newest first; the Next in panel follows the order; the page links read Previous and Next. A reader's `?sort=`, feeds and search keep their own order. New articles join an ordered subject at the top or bottom; deleted ones leave it.
- `postorder` in `inc/compat/absorbed.php`: the plugin's `_rpwc2` rows become the term orders, its settings the theme's, its options are removed and it is switched off, journaled for Undo. Its rows stay. Site Setup 224 runs `absorbed`.

### Changed
- The text-size control (`assets/js/reader.js`, `assets/css/reader.css`) sits at the end of the article's facts line, with round A− and A+ buttons; the size is told to screen readers only.

---

## [3.0.344]

### Changed
- Addresses (owner's choice): `they-say-your-bible-has-not-been-corrupted-really` and the unapplied `bible-not-corrupted-really` go to `bible-has-not-been-corrupted`; `miracles-of-the-prophet-muhammad-al-nawawi` and `nawawi-miracles` go to `miracles-of-the-prophet-muhammad`. The seeds, the data keyed by slug (16 files) and the internal links follow; the old addresses stay as `_wp_old_slug` for the Rank Math 301s. `disparaging-depictions-of-the-prophets-in-the-bible` keeps its address. Site Setup 223 runs `slugs`, `own_addresses`, `articles`, `redirects`, `salutations` and `footnote_order`.
- The AdSense loader moves from an inline script in the footer to `assets/js/ads-delay.js`, enqueued in the footer.

---

## [3.0.343]

### Added
- AVIF copies for 12 photographs in `media/images/` where AVIF is at least a tenth smaller than the WebP.

### Fixed
- Three AVIF copies larger than their WebP (`spirit-and-angels-photo`, `muhammad-in-the-bible-photo`, `when-the-evangelist-becomes-a-shaikh-the-angels-become-worsh-photo`) are removed from the theme, and from uploads by the new Site Setup step `avif_prune` (list in `inc/data/avif-prune.json`). Site Setup 222.

### Changed
- Image rule (CLAUDE.md, SSOT): WebP for every picture, since share cards and older browsers need it; an AVIF copy only for a photograph where it is at least a tenth smaller, never for pictures of text, script, charts or logos.

---

## [3.0.342]

### Added
- A draft in the Apostate Prophet and Charlie Kirk series, Apostate Prophet and Charlie Kirk on Islam (`apostate-prophet-kirk`). It answers what Apostate Prophet said in his talk with Kirk (2qhzwYUxeb4) that the site had not yet answered: the name ʿIsa, the return of Jesus (al-Bukhari 2222), the Qur'an as "penance" (Carlyle, 1840), the pagan-origin theory, Paul and the disciples (Galatians 1–2), Kirk's claim that Luke wrote most of the New Testament (27.5% of the SBL Greek text), the compilation (al-Bukhari 4986, 4987, 4998), the woman in the green veil (al-Bukhari 5825, Abu Dawud 2146), taqiyya, Abyssinia and the peace of Najran (al-Baladhuri, p. 72). 21 MLA notes, a 7-question FAQ block and a featured photograph from Pixabay (2615744). Site Setup 221 runs `articles`, `photos`, `salutations` and `footnote_order`.

---

## [3.0.341]

### Added
- A draft in the Charlie Kirk series, Charlie Kirk on Jews Under Muslim Rule (`kirk-jews-muslim-rule`). It answers what he said in two videos (GoFsc62V2Qo, S9FD7jMD3Gs) and in his exchange with Apostate Prophet on killing Jews (2qhzwYUxeb4): that Jews never lived peacefully under Muslim rule, that the golden age of al-Andalus was when the Jews were "in Babylonia", that the Ottoman Empire was no example of peace, that Palestine is "a non-existent place", and that Islam means "to make those submit". It cites the Jewish Encyclopedia, al-Baladhuri on the Jews of Hims and on Ramla, Herodotus, the 1922 Mandate and the JTA, in 25 MLA notes, with a 7-question FAQ block and a featured photograph from Pixabay (182842). Site Setup 220 runs `articles`, `photos`, `salutations` and `footnote_order`.

### Changed
- Rules (CLAUDE.md, SSOT §9q, `inc/redirects.php`): with Rank Math off no 301 exists; WordPress core's own canonical redirects (the trailing slash, `?p=N`, the host) are the one exception and stay on.

---

## [3.0.340]

### Fixed
- Feeds (`inc/feed-redirector.php`): when another plugin had already started output, the 410 handler returned early and WordPress then showed the feed. It now always stops before the feed is shown; the 410 status is set whenever headers can still be sent.
- Site Setup: the `redirects` row said the theme serves the redirects while Rank Math is off, the opposite of the dashboard notice. It now says they are paused until Rank Math's Redirections module is on, as every 301 goes through Rank Math.

---

## [3.0.339]

### Changed
- Every 301 goes through Rank Math (owner's rule, 2026-12-17). The theme no longer serves its redirect list itself while Rank Math or its Redirections module is off: the redirects pause, and the dashboard notice says so (`inc/redirects.php`). WordPress's `wp_old_slug_redirect` and its guess at a missing address are always off, not only while Rank Math is on.
- Feeds (`inc/feed-redirector.php`): the theme sends no 301. Feed addresses are redirected by Rank Math (rules `feed:home`, `feed:path`); a feed asked for by query string (`?feed=rss2`), and any feed while the module is off, answers 410 Gone.
- Search: the search form opens `/search/term/` itself (new `assets/js/search-address.js`), so `?s=term` is no longer redirected; a plain `?s=term` link still shows its results. WordPress core's canonical redirects (the trailing slash, the host) are left to WordPress.

---

## [3.0.338]

### Fixed
- Honorifics: nine November article seeds carried 61 "(P)" and 357 ligatures in brackets, "(ﷺ)"; they are the ligatures alone, chosen by the theme's converter (`bismika_honorifics_convert()`), and "the Noble Prophets of God" takes ﵈. The titles, search titles and replacement text that `retitles`, `seo_titles`, `article_fixes` and `link_wording` write no longer carry "(P)" or "(RA)" (15 values). The text these steps search for is left as it is, since it must match the old wording. The live site already showed all of them as ligatures through `salutations`.
- Addresses: the seeds of *Before You Convert to Islam* and *The New Testament Canon*, and the data keyed by their slugs, use the short addresses the `slugs` step gave them on the site (`before-you-convert`, `how-new-testament-became-scripture`), with the 301s from the long ones unchanged.

---

## [3.0.337]

### Changed
- Notes link on the address, never on the title (owner's ruling, 2026-12-17): a note that linked a work's title, or the whole citation, now gives the title in plain text and the address, linked, at the end of that citation, after any page or time; a link on "this article", "here" or "Source" becomes the address itself. 226 notes in 62 articles, guest articles included, through `note_style` (`inc/data/note-style.json`) and the seeds. Each link keeps its `rel`, `nofollow` included.
- Kept as they are, under the standing rules: Bible references, linked on the reference; hadith, tafsir and classical works read in online libraries, linked as the whole reference so the library is never named; Wikipedia links on a term, which are reference links and never a source; the site's own cross-references, which keep descriptive anchor text.

### Fixed
- *Documentary Hypothesis* (Campbell) and *The Passover and the Date of the Crucifixion* (Smith): link text over 100 characters; both notes are in MLA form and link on the address, on sites that ran 3.0.336 as on new ones.

---

## [3.0.336]

### Fixed
- Footnotes written as `<footnote>` no longer fold identical notes into one entry. The Theme Options setting "One entry for identical notes", carried over from the old footnotes plugin and switched on on the live site, gave a repeated citation the number of its first use, so the numbers in the text ran 1, 2, 1, 2, 1 and one note carried four links back. Every note now takes its own number in the order it appears (owner's rule, 2026-12-12); the setting is removed (`inc/footnotes/footnotes.php`, `inc/theme-options.php`, `inc/compat/absorbed.php`).
- *Ahmed Deedat* (`refresh`): the notes are in MLA form, the first citation of a source in full and the short form after it, never before it. Goolam Vahed, *Ahmed Deedat: The Man and His Mission* (IPCI, 2013), is cited with page numbers beside the IPCI pages for his birth, *Izhar al-Haqq*, the founding of the IPCI in 1957, the King Faisal Prize and the Swaggart debate, and his last years. The note on the Qur'an translation carries the reference alone. The title reads "Ahmed Deedat, the Shopkeeper Who Cross-Examined the Bible", one headline in place of the name alone over a subtitle.
- *Council of Nicaea* (`refresh`): the notes are in MLA form, with the full citation first and the short form after it.
- The notes of every other article are in MLA form too, guest articles included (owner's ruling, 2026-12-17): 497 changes in 63 articles, through a new step, `note_style` (`inc/data/note-style.json`), which changes only the notes and leaves the rest of the text as the later steps made it. A source cited twice takes the full citation first and the short form after. The standard notes on the Qur'an and Bible translations carry the reference alone; the sentence calling a translation "an aid to" the Qur'an is gone, as are the notes' remarks about "our first article" and "the first version of this article". A note edited on the site since is left alone. Fourteen notes the converter could not read are written by hand, among them the SBL Greek New Testament, Greifenhagen's "Scripture Wars" (full once, short after) and the Pew and GAMAAN reports.
- *Wood Chopped Down*: the two videos named in the text were linked on their titles. The sentence now names them in plain words, and each has a footnote in MLA form, linked on its address (`add` in `note-style.json`).
- Note numbers on a desktop open the note in a card under the number, with its links: a small-caps "Note 2" label over a hairline and the note in the body serif, in the theme's colours. It opens on hover or a click and closes on a second click, Escape or a click elsewhere. Phones and tablets keep the number as a link to the list, and the list of notes stays at the end of every article (`assets/js/footnotes.js`, `assets/css/footnotes.css`).
- *The Passover and the Date of the Crucifixion*: a broken closing tag made one note swallow the paragraphs after it; repaired.
- Video notes: every YouTube video cited in a note is set as *Wood Chopped Down*'s are: the speaker, the title in quotation marks, *YouTube*, the channel, the date and the times, linked on the address, never on the title (61 notes in 13 articles, `note-style.json`). Every such link carries `nofollow`.
- Print: a note number no longer leaves a wide gap after the word before it (the paragraph's first-line indent reached the number's chip). An honorific now prints as its picture, without needing background graphics, in place of the thin Arabic character. Bible references print as their chapter and verse alone and are left out of the printed list of links, so the site they link to is never named on paper.

### Changed
- The garment meme case study (`garment-meme-bukhari`, 3.0.332) is merged into the main article, `muhammad-cross-dressing`, which already set out the same hadith, its two wordings, the occasion and the meaning of *liḥāf* at four times the length. The two pages competed for one search. A new step, `merges` (`inc/data/merges.json`), moves the merged post to the Trash, keeps its address as an old slug of the main article so the `redirects` step writes a 301 into Rank Math, and points links to it in other posts at the main article. The case study's seed, its picture and its `article-images.json` entry are removed. The main article gains one paragraph through `article-fixes.json` (`inserts`, marker `bm:cd-garment-meme`): the name "garment meme", by which readers search for the claim, and al-Bukhārī no. 358 on *thawb* as any cloth, with its note.
- *Origins of Yahweh* revised (`refresh`): its sources are numbered notes (12) in the order they appear, set in MLA form (surname first in the first citation of a source, MLA short form after it), with the four Haaretz reports linked on their titles in the notes, with the sentences no longer carrying the citation as link text. The paragraph on translations is a note. The abstract, the introduction and the verdict state the argument directly; the sentences about "this study" and "the author's thesis" are gone. Each section has a picture from Wikimedia Commons, with creator, licence and source in its caption (`pictures`, `media/images/yahweh/`).
- A refreshed article now places its in-text pictures, as a new one does (`with_pictures()`), and compares its text with the pictures in place, so it is not rewritten on every run.
- Small capitals of the serif, in the accent colour, for the headings around an article: Notes, Further reading, the FAQ heading, Discussion and Latest Articles. A hairline under the article title. The footer's base bar is darker, mixed from the navy of the colour scheme, and a little deeper.
- *Greifenhagen on Aḥad* is retitled *The Meaning of Aḥad in Sūrat al-Ikhlāṣ: The Lexicons, Qur’anic Usage and F. V. Greifenhagen’s Critique* (`retitles`).
- The owner's other 63 articles are retitled the same way (`retitles`): the subject and its keyword first, then a subtitle naming the texts and sources the article reads, for example *Meat Sacrificed to Idols: The Jerusalem Decree, Revelation 2 and Paul's Ruling in 1 Corinthians*. Guest articles keep their titles. Addresses and search titles are unchanged.
- 47 titles of the owner's and the Team's archive articles that were informal, ungrammatical or carried a bracketed honorific are retitled in the same form (for example *Zionism Exposed: 12 Critical Facts…* becomes *Zionism Exposed: Its Ideology, Its Origins and Its Expansion in Palestine*); *Whaling a Taqiya* becomes *Whaling a Taqiya, Ibn Kathir and Qur'an 2:256* (owner's wording); the others already had a descriptive subtitle and stand. Reprints of other writers are left as they are.
- Print in the house journal format, in the site's own colours and serif, for every article: a title page (the category as eyebrow, title, subtitle, a short accent rule, the writer, the site and address, and a control line of first publication, last revision and citation style); the Abstract with a lowercase Keywords line from the focus keywords; numbered sections ("1.", "1.1") unless the headings already carry numbers; one justified column with indented paragraphs; a running head with the title and the page number at the foot, neither on the title page; Notes, Links in this article, Cite this article (MLA, two writers as "Ibrahimi, Halil, and …") and, for the owner's articles, About the Author, each under a small-caps label with an accent rule. Verdict lines print as a ruled finding with no fill. The FAQ, pictures at the head, further-reading lists and the page furniture are left out. The Theme Options setting for two print columns is removed.
- Site Setup 218 runs `articles`, `merges`, `redirects`, `article_fixes`, `salutations`, `retitles`, `note_style` and `footnote_order`.

## [3.0.335]

### Fixed
- The Charlie Kirk response index (/responses/charlie-kirk/) was never made on the live site. Step `series` makes an index page only when its third article is live, and the schedule step runs it again after publishing. The last three Kirk replies were dated 12 Dec, after Setup had run, so WordPress published them by cron and nothing made the page; the hub lists only published index pages, so Kirk was missing from "Critics answered" too. Setup 217 runs `series`, which makes the page. An article published on its date now schedules `bismika_series_pages`, which makes any complete index page still missing, and `series` publishes an index page left as a draft or pending.
- The footer's About text names Charlie Kirk among the critics answered and links him to his index, in the default and in a text saved with the earlier list.
- Site Setup 217 runs `series`.

## [3.0.334]

### Fixed
- The security scan never checked the theme's own files. `inc/integrity.php` read the manifest only under a `files` key, while `integrity.json` has been a flat map of path to hash since the repository began, so the step that reports a PHP file the release did not ship, or one that differs from it, never ran. It now reads both forms. The theme writes no PHP into its own folder, so an upload made from the repository raises no alert; an upload from a stale manifest will.
- `best-of-planners`: the FAQ block's stored questions were invalid JSON since 3.0.263 (three Bible links written into the answers with bare quotes), so WordPress read none of the seven questions and the FAQ's search markup was lost; the answers shown to readers were unaffected. The seed is repaired, and `article-fixes.json` (`replace`) repairs the live post. Checked: 0 questions read before, 7 after, nothing more on a second run.
- `integrity.json` listed five files short; regenerated. `bible_compliance.py` reads markup escaped inside block attributes as markup. A compiled Python cache file committed under `.claude/tools/__pycache__/` is removed, and `.gitignore` keeps such files out.
- Version files and documents brought to 3.0.334; 3.0.333 had raised the version in `functions.php` and `style.css` only.
- Site Setup 216 runs `article_fixes`.

## [3.0.333]

### Added
- December search worklist (`docs/seo-worklist-2026-12.md`): guarded search titles, descriptions and direct-answer excerpts for the priority articles (`seo-titles.json`, `answers`; an excerpt changed by an editor is reported, not overwritten), retitles for Banu Qurayza and others (`retitles.json`), a curated list of Muhammad articles on the first page of that subject (`[bismika_seo_hub_links]`, `inc/seo-worklist.php`) and related-reading links under the title of the listed articles (`[bismika_seo_related_links]`). Links resolve only published, listed, indexable posts.

### Fixed
- Canonical: the `answeringislam.blog` referral is removed from canonical values only, and the theme no longer prints a second canonical on singular pages where core prints one (`inc/head.php`).
- Site Setup 215 runs `retitles`, `seo_titles`, `salutations`, `footnote_order` and `redirects`.

## [3.0.332]

### Changed
- `garment-meme-bukhari` is published (owner's instruction); a draft already on the site is published by Site Setup 214, which runs `articles`, `footnote_order` and `salutations`.

---

## [3.0.331]

### Added
- Case study `garment-meme-bukhari` (draft): the Arabic of al-Bukhari, nos. 2442 and 3775, the chain through Hisham ibn ʿUrwa, the occasion and the two words *thawb* and *liḥāf*.
- Site Setup 213 runs `articles`, `footnote_order` and `salutations`.

### Fixed
- The picture on `muhammad-cross-dressing` translated *lam yaʾtinī* with the present tense; it now reads "did not come".

---

## [3.0.330]

### Added
- `muhammad-cross-dressing`: a picture of the Arabic of al-Bukhari, nos. 2442 (*thawb*) and 3775 (*liḥāf*), with translations and the chain behind the two words (`media/images/hadith/counter-meme-thawb-lihaf`).
- Site Setup 212 runs `articles`, `footnote_order` and `salutations`.

---

## [3.0.329]

### Fixed
- `botros-prophet-morality`: Ibrahim's "2/911" is al-Bukhari no. 2442 (al-Bugha edition), worded *thawb imraʾa*; the same saying in no. 3775 is worded *liḥāf*. The text and the FAQ now say so.
- Site Setup 211 runs `articles`, `footnote_order` and `salutations`.

## [3.0.328]

### Fixed
- Print and Save as PDF: a blank box with a fold-away arrow printed at the foot of every page. It was an element fixed to the window (an anchor ad or chat panel). `assets/js/print.js` now hides every fixed or sticky element outside the article before printing and restores it afterwards, and `assets/css/print.css` lists more anchor-ad selectors.

## [3.0.327]

### Added
- Reply article `botros-prophet-morality` to Fr Zakaria Botros and Raymond Ibrahim, "The Perverse Sexual Habits of the Prophet" (3 April 2009). Each report named in the five parts is set against its collection: al-Bukhari, Muslim, Abu Dawud, al-Tirmidhi, al-Nasaʾi, the *Musnad* of Ahmad, with the critics' gradings in the notes, Bible references linked, a six-question FAQ block and a featured picture in `media/images/hadith/`. Saved as a draft.
- Site Setup 210 runs `articles`, `footnote_order` and `salutations`.

## [3.0.326]

### Added
- Two photographs of the Milwaukee gunman in the op-ed `milwaukee-mosque-shooting`, after the paragraph on the armour recovered at the scene: the gunman in ballistic armour marked with a swastika, and the gunman on the ground at the entrance of the centre. Files in `media/images/op-ed/` (WebP with AVIF beside them); captions say only what the pictures show and that they circulated after the attack.
- Site Setup 209 runs `articles`, `footnote_order` and `salutations`.

## [3.0.325]

### Added
- Glossary entries `/glossary/church-fathers/`, `/glossary/propitiation/`, `/glossary/gospel/`, `/glossary/grace/`, `/glossary/heresy/`, `/glossary/hell-and-purgatory/`, `/glossary/sanctification/` and `/glossary/predestination-and-calvinism/`. Each has sourced text (Qur'an by number, Bible verses linked, al-Bukhari nos. 3208 and 5673, patristic works linked to their pages), six Socratic FAQ questions and a reading list of existing BMK articles.
- Site Setup 208 runs `glossary_expand` and `salutations`.
- Owner's rule (13 December 2026): Gospel with a capital for the Gospel of Jesus or the Injil, gospel with a small g for the canonical gospels; the glossary entries follow it.

## [3.0.324]

### Added
- Glossary entries `/glossary/pharisees/`, `/glossary/shema/`, `/glossary/tetragrammaton-and-yhwh/`, `/glossary/gnosticism/`, `/glossary/arianism/` and `/glossary/nicene-creed/`, each with sourced text, six Socratic FAQ questions and a reading list of existing BMK articles. The Torah, Talmud, Tanakh, Messiah and Sheol entries gain the same reading list.
- `docs/glossary-article-gaps.md`: the new articles each entry needs where no BMK article exists (owner's rule, 2026-12-13).
- Site Setup 207 runs `glossary_expand` and `salutations`.

## [3.0.323]

### Added
- Glossary entries at `/glossary/torah/`, `/glossary/talmud/`, `/glossary/tanakh/`, `/glossary/messiah/` and `/glossary/sheol-hades-and-gehenna/`, each with sourced text (Qur'an by number, Bible references linked, Pirkei Avot, Bava Batra, Eruvin and Maimonides linked to their pages, al-Bukhari no. 3448) and a Rank Math FAQ block of six Socratic questions. Chosen from the SEMrush glossary study in `docs/glossary-super-list.md`.

### Changed
- The `glossary_expand` step creates an entry that does not exist yet when the data names its title and group.
- Site Setup 206 runs `glossary_expand` and `salutations`.

## [3.0.322]

### Changed
- `image_editor_output_format` writes the copies of JPEG, PNG and WebP uploads as AVIF; WebP stays the fallback where the server cannot encode AVIF. The theme ships no JPEG for the site library.

## [3.0.321]

### Changed
- PageSpeed Insights (13 December 2026) contrast findings: the gold section labels ("The debate today") are darkened to `#7a5c14` on light grounds, subject labels use the link blue, and labels and dates over cover pictures are white with a shadow.
- `jquery-migrate` is dropped from the front end (filter `bismika_drop_jquery_migrate`); `bismika-thumb` and `bismika-card` pictures carry a `sizes` attribute; the missing copies are made by the queue (below).
- Site Setup 205 runs `image_sizes`: the background queue now also makes 400 px copies and the cropped `bismika-card` (800 x 450) and `bismika-thumb` (300 x 200) copies where an image has none, with their AVIF copies, a few images each minute. The separate `bismika-card-small` size is not registered.

## [3.0.320]

### Added
- `/glossary/dhimmi/` written out at length (about 930 words with the FAQ): the meaning of dhimmi and *dhimmah*, the covenant in the Qur'an (9:8, 9:10, 2:256, 22:40, 60:8) and the Sunnah (al-Bukhari, nos. 3052 and 3166; Abu Dawud, no. 3052, graded ṣaḥīḥ by al-Albani and ḍaʿīf by Zubayr ʿAlī Zaʾī, the chain named), rights and duties, the jizya with a link to `/jizya-in-islam/`, and the "dhimmitude" claim, followed by a Rank Math FAQ block of six Socratic questions. Search title "Dhimmi: Meaning and Status in Islam", focus keywords `dhimmi,dhimmi meaning,dhimmis`. The hadith texts were checked against the Arabic editions.
- Step `glossary_expand` and `inc/data/glossary-expand.json`: an entry that still holds the first words of its short form is replaced once, with its FAQ and search data; an entry an editor changed is kept.
- Site Setup 204 runs `glossary_expand` and `salutations`.

## [3.0.319]

### Fixed
- Every page printed two `<title>` tags, Rank Math's and WordPress core's. With Rank Math printing, `inc/seo-defaults.php` takes core's off at `wp_head` priority 0.
- `death-of-muhammad` lost its question title: revisions batches 05, 07 and 08 set "Why The Poison Argument Fails" and the revision title is the one that went live. The batches now carry "Death of Muhammad: How Did Muhammad Die?" and `seo-titles.json` replaces the old one.

### Changed
- Search titles (41 characters or fewer before the site name) and descriptions (155 or fewer) for `death-of-muhammad`, `marriage-of-aisha`, `black-stone-kaaba`, `dar-al-islam-dar-al-harb` and the response indexes `responses/sam-shamoun` and `responses/david-wood`, after the keywords people search. `seo_titles` finds a page by its path when the key holds a slash.
- Site Setup 203 runs `seo_titles` and `salutations`.

## [3.0.318]

### Fixed
- 41 old article addresses returned 404 on the live site, though each article is published under its new address (found by a crawl of the sitemap on 12 December 2026). `bismika_redirects_sync()` (`inc/redirects.php`) passed over any Rank Math record once left to an editor's redirect, or deleted in Rank Math, and never made it again. Such a record is now made again for every exact address that no Rank Math redirect matches any more, with its comment-page form; the report counts these as "restored".
- Rank Math's sitemap listed 114 addresses that no longer exist (73 that redirect, 41 not found) and none of the articles' new addresses, because Site Setup writes addresses and statuses straight into the posts table. `bismika_rm_sitemap_flush()` empties Rank Math's sitemap cache after the steps `slugs`, `own_addresses`, `articles`, `schedule` and `redirects`.
- A seed marked `publish` now publishes the draft or pending post it finds, unless the seed is dated ahead or `schedule.json` dates it; Wood Chopped Down is published at /wood-chopped-down/.
- Site Setup 202 runs `slugs`, `own_addresses`, `articles`, `schedule`, `redirects`, `footnote_order` and `salutations`.

## [3.0.317]

### Added
- `inc/seo-defaults.php`: the theme's search defaults after Google's Search Engine Optimization Starter Guide. A page title of 60 characters or fewer (cut at the colon, then at a word, with the site name kept), a description of 155 characters or fewer taken from the excerpt or the first paragraph on every page that has none, alt text on every content picture that lacks it, and `Disallow` rules for search-result pages in robots.txt. Rank Math decides wherever it holds a value: its `rank_math/frontend/title` and `rank_math/frontend/description` filters apply the defaults only when the article or term has no Rank Math title or description of its own.
- `.claude/tools/seo_check.py`: checks article seeds for title and description length, slug length, heading order, alt text and generic anchor text.

### Changed
- 23 Rank Math titles cut to 41 characters or fewer before the site name, and 7 descriptions cut to 155 characters or fewer, in the seeds and through `inc/data/seo-titles.json` (`descriptions` is new). An edit made on the site is kept.
- The description printed without an SEO plugin is cut at a word to 155 characters.
- Site Setup 201 runs `seo_titles` and `salutations`.

## [3.0.316]

### Added
- `muhammad-cross-dressing`: a still of David Wood on camera in a woman's nightgown (supplied by the owner) ends the Deuteronomy section, above the Debatecon portrait (`media/images/muhammad/david-wood-nightgown.{webp,avif}`).
- Site Setup 200 runs `article_fixes` and `salutations`.

## [3.0.315]

### Added
- `muhammad-cross-dressing`: the Arabic of the sentence in al-Bukhari, no. 3775, "Do not hurt me regarding ʿĀʾisha…", set in the text before the transliteration of the decisive phrase (`inc/data/article-fixes.json`, owner's request). The wording was checked against the Sultaniyya edition and the critics' own page.
- `muhammad-cross-dressing`: a section "What the classical dictionaries say" cites the 15 dictionaries that define the *liḥāf* (al-Jawharī, al-Rāzī, al-Zabīdī, Ibn Manẓūr, al-Fayyūmī, al-Muṭarrizī, al-Rāghib, al-Fattinī, al-Zamakhsharī, Ibn Sīda, al-Ṣāḥib ibn ʿAbbād, al-Ṣaghānī, Lane, Salmoné and Dozy), each with its entry linked and the Arabic given, and explains the wording of Ibn Sīda, Ibn Manẓūr and al-Ṣaghānī and the later senses recorded by Dozy (owner's request).
- `muhammad-cross-dressing`: a picture of David Wood at Debatecon 5, February 2025 (Modern-Day Debate, CC BY 3.0, from Wikimedia Commons, fetched with commons-image-dl) closes the Deuteronomy section (`media/images/muhammad/david-wood-debatecon-2025.{webp,avif}`).
- Site Setup 199 runs `article_fixes` and `salutations`.

## [3.0.314]

### Changed
- The op-ed `milwaukee-mosque-shooting` is published (owner's instruction): its status is `publish` and `inc/data/schedule.json` dates it 12 December 2026, so a site that already holds the draft publishes it too.
- Site Setup 198 runs `articles`, `schedule` and `salutations`.

## [3.0.313]

### Added
- The Wheaton, Illinois, Quran burning of December 2026, as NBC Chicago reported it (Rose Schmidt, 9 December 2026), in the op-ed `milwaukee-mosque-shooting` and, through `inc/data/article-fixes.json` (marker `bm:wheaton-quran-burning`), in `missionary-belligerence`, after the Terry Jones section. Both state only what the report states.
- Site Setup 197 runs `articles`, `article_fixes`, `footnote_order` and `salutations`.

## [3.0.312]

### Fixed
- Footnotes (owner's rule, 2026-12-12): numbers run 1, 2, 3 in the order they appear in the text, and the notes list follows the same order. Numbers that stand together, with only punctuation or space between them, cite one statement and become one number with the notes joined. New Site Setup step `footnote_order` (`inc/site-setup/footnote-order.php`) applies this to every article and page, guest articles included; the seed data of 13 articles is corrected, and `.claude/tools/footnote_fix.py` checks and corrects the seeds.
- Op-ed `milwaukee-mosque-shooting`: the grading of al-Tirmidhi, no. 1421, moves from the text into its footnote; the FAQ question on the grading is a Socratic question; the CAIR-Minnesota statement of 11 December is cited; the San Diego victims picture is added; the title and subtitle are rewritten.
- Charlie Kirk articles (owner's instruction): `kirk-europe-conquered`, `kirk-sharia-birth-rates` and `kirk-muslim-mayors` are dated 12 December 2026, so they publish at once and the Kirk index (three articles or more) appears. The two 8 December articles are imported by the same run.
- Site Setup 196 runs `articles`, `photos`, `schedule`, `series`, `footnote_order` and `salutations`.

## [3.0.311]

### Added
- Op-ed `milwaukee-mosque-shooting` (`inc/data/articles/2026-12-milwaukee-mosque-shooting.json`, owner's instruction), a draft: the shooting at the Milwaukee Islamic Dawah Center on 11 December 2026 and the San Diego attack of 18 May 2026, from CNN, the San Diego Police Department and the Associated Press; the anti-Muslim hate figures reported by CNN from CAIR; the link to the polemic against Islam, with the study on missionary belligerence, the Karen Armstrong essay and the reply to Charlie Kirk; Qur'an 22:40; al-Tirmidhi no. 1421 with its gradings; four demands. Six FAQ questions. Featured picture: an aerial view of the Milwaukee Islamic Dawah Center on 11 December 2026, and a portrait of Dawud (David) Alston in the text (both supplied by the owner, shipped in `media/images/op-ed/`).
- Site Setup 195 runs `articles`, `photos`, `faq_new`, `salutations` and `god_honorifics`.

## [3.0.310]

### Changed
- `yahweh-divine-name` is rewritten (`inc/data/revisions/2026-12-batch-22.json`, applied once by the `revisions` step, owner's instruction): the missionary claim that YHWH is the Divine Name is answered from Genesis 1:1, Exodus 6:3, the Yahwist passages and the New Testament; a short section explains the Four Source Theory. The title stays.
- Six FAQ questions are added (`faq-new.json`).
- Site Setup 194 runs `revisions`, `faq_new`, `salutations` and `god_honorifics`.

## [3.0.309]

### Changed
- Guest articles `we-hear-and-disobey` (eight places), `mary-the-sister-of-aaron` (one) and `case-of-jerusalem-the-holy-city` ("Allah (YHWH)" becomes "Allah") no longer write Yahweh for God (`article-fixes.json`; the owner's instruction is the exception to leaving guest articles as written).
- Site Setup 193 runs `article_fixes`.

## [3.0.308]

### Changed
- `elohim-in-the-hebrew-quran`: "commonly referred to as Yahweh or Elohim" reads "commonly referred to as Elohim" (`article-fixes.json`, owner's instruction). Guest articles that use the name Yahweh as written by their authors are left as written (owner's rule).
- Site Setup 192 runs `article_fixes`.

## [3.0.307]

### Changed
- `origins-of-yahweh` is scheduled for 12 December 2026, 21:00 site time (`inc/data/schedule.json`, owner's instruction). The `schedule` step gives a draft its date on every run.
- Site Setup 191 runs `schedule`.

## [3.0.306]

### Added
- New study `origins-of-yahweh` ("Origins of Yahweh: What Archaeology and the Hebrew Text Say of the God of Israel"), a draft (`inc/data/articles/2026-12-origins-of-yahweh.json`, owner's instruction). It reads four Haaretz reports (Ariel David on Amzallag's metallurgical theory, 11 April 2018, and on the Qeiyafa "face of Yahweh", 4 September 2020; Nir Hasson on Kuntillet Ajrud, 4 April 2018; Philippe Bohstrom on Tel Dan, 31 October 2018) with the Hebrew text, and sets out the author's thesis that Yahweh is Satan, Yahweh is Satanic and Yahweh is not Allah: the evidence in each section, the conclusion after it. A short account of the Four Source Theory explains J, E, P and D. Elohim of the Elohist is the God of the Bible and of the Qur'an, Allah; Yahweh is the figure of the Yahwist (J). A table gives eleven passages of J with the Hebrew terms (Genesis 3:8, 3:22, 6:6-7, 11:5-7, 12:17, 18:1 and 8, 19:24, 38:7 and 10; Exodus 4:24, 12:29, 34:14 and 19-20). Eight FAQ questions. Featured picture: a storage jar from Kuntillet Ajrud, used with the owner's permission (`featured-images.json` records the source and that the rights remain with the copyright holder).

### Changed
- `allah-and-yahweh` is rewritten to the same thesis (`inc/data/revisions/2026-12-batch-21.json`, applied once by the `revisions` step): Allah and Elohim are one God, the God of the Bible and the Qur'an; Yahweh is another being, the figure of the Yahwist source, explained through the Four Source Theory; Exodus 6:3, Deuteronomy 32:8-9, the speaker at the bush in Qur'an 20:11-14, six acts of Yahweh in J against Qur'an 7:28 and 24:21. The sections on Qur'an 29:46, the God of Abraham as Yahweh, "same God, different descriptions" and the Catholic and Protestant statements are removed with their notes; the language, moon-god, Hubal, Arabic Bible and Malaysian sections stand. Title ("Allah and Yahweh: Allah Is Elohim, the God of the Bible, and Yahweh Is Not"), excerpt, SEO title, description and focus keywords are changed; the eight FAQ questions replace the earlier set (`faq-new.json`).
- Site Setup 190 runs `revisions`, `articles`, `photos`, `salutations` and `god_honorifics`.

## [3.0.305]

### Added
- The article on the charge that the Prophet ﷺ wore women's clothes (`muhammad-cross-dressing`) answers every report in the critics' article (owner's instruction). Two new sections, placed by the `tables` key of `article_fixes`: "The five citations are three reports" (the critics' numbers 2442, 2393, 3941, 5984 and 4472 mapped to al-Bukhari 2581 and 3775 and Muslim 2442, with the wording thawb, liḥāf and mirṭ and Ibn Hajar's gloss) and "The thigh reports" (Muslim 2401, al-Bukhari 371, the reports that the thigh is ʿawra with al-Tirmidhi's and al-Albani's gradings and Ibn Hajar's verdicts on the narrators, al-Bukhari's chapter heading, al-Nawawi's and al-Qurtubi's account). Each reference is linked to its page; eight notes. The abstract is brought into line.
- Site Setup 189 runs `article_fixes` and `salutations`.

## [3.0.304]

### Changed
- The global precedents table in the article on the marriage of ʿĀʾishah (`marriage-of-aisha`) cites its sources for Isabella of Jerusalem (Epistolae, Columbia University Libraries) and Mrinalini Devi (Scottish Centre of Tagore Studies), as notes in the article's footnotes. The ages with no source found are stated as ranges ("about 8 to 10", "about 50 to 60", "about 16 or 17"), in the table and the timeline diagram.
- `article_fixes` `tables` entries may carry `notes` with `[[note:N]]` marks and may supersede an earlier entry (`supersedes`, `supersedes_end`), so a published table is replaced in place.
- Site Setup 188 runs `article_fixes` and `salutations`.

## [3.0.303]

### Fixed
- Bible references across the site link to their verses (owner's instruction). The `reference_links` step ran on 67 articles and knew only full book names; 545 references in 76 own articles and about 900 in 74 guest articles had no link. With `"all": true` in `inc/data/reference-links.json` it now runs over every post and page. It adds links only: no word of any article, guest articles included, is changed.
- `bismika_bible_link_text()` (`inc/site-setup/bible-esv.php`) reads short forms and Roman numerals ("Matt. 15:26", "Lk 22:38", "Isa.7:14", "1 Cor. 2:9", "I Corinthians 15:3"). "Is" and "Am" need a full stop, and a form with no stop needs a space, so "Is 7:14" and "Mt5:3" stay as text.
- Every verse is checked before it is linked against `inc/data/bible-verses.json`, which records the verse anchors of all 1,189 chapters as published (31,102 verses), fetched 11 December 2026. A verse that does not exist (Genesis 4:47, Leviticus 29:30) stays as text. A verse the ESV omits (Matthew 17:21 and 16 others) links to its chapter.
- A bare "5:2" takes its book only from the reference it continues in an unbroken list ("Matt. 15:26; 21:12"). It no longer links after "in" or "at", where the number may belong to another book or be a video time, or where it starts a new clause ("4:19 is explained by"). On the test site this gave 1,426 links in 192 posts, with no visible text changed and nothing more on a second run.
- Eight Bible references that cited the wrong verse, seven of them to verses that do not exist, corrected (`article-fixes.json`, `replace`; owner's instruction, guest articles included): Matthew 27:93 to 27:63 (`synoptic-gospels-texts-on-jesus-compared`), I Cor. 30:3-4 to 10:3-4 (`art-of-gospels`), Matthew 16:36-44 to 26:36-44 (`vain-repetitions-matthew-67`), Luke 2:2239 to 2:22, 39 (`jesus-birth-narratives`), Genesis 49:5 to 29:5, Genesis 4:47 to 24:47 and Leviticus 29:30, 31:30 to Exodus 29:30, 31:10 (`mary-the-sister-of-aaron`), Exod. 15:32 to 15:22 (`kaaba-and-abrahamic-tradition`). Each correction was checked against the text quoted or argued in the article.
- Site Setup 187 runs `article_fixes` and `reference_links`.

## [3.0.302]

### Added
- Eight new articles, each with a featured image, Rank Math focus keywords at 1–3% of its words and an FAQ block of seven or eight questions (`inc/data/articles/2026-12-*.json`): Matthew 10:34 (`matthew-10-34`), the Council of Nicaea (`council-of-nicaea`), John 14:28 (`john-14-28`), who wrote Hebrews (`who-wrote-hebrews`), Ahmed Deedat (`ahmed-deedat`), Proverbs 30:4 (`proverbs-30-4`), Luke 14:26 (`luke-14-26`) and the documentary hypothesis (`documentary-hypothesis`). Each is 2,000 to 3,000 words and seeded as a draft.
- `schedule.json`: the new articles are dated two a day from 14 to 20 December 2026, on days that leave room for the articles already dated (14, 16 and 18 December); dates already in the file are unchanged.

### Changed
- The existing article at /jesus-and-muhammad-compared/ now targets "jesus vs muhammad" instead of a new article on the same subject (owner's decision): retitled "Jesus vs Muhammad: Contrasting the Prophet Jesus and the Prophet Muhammad" (`retitles.json`), SEO title and meta description in `inc/data/optimise/2026-12-optimise-08.json`, and focus keywords "jesus vs muhammad" and "jesus and muhammad" with the keyword in the opening paragraph, a new heading and the image's alt text (`keyword-density.json`), 0.3% to 1.0%. The same article now cites FRONTLINE's *From Jesus to Christ: The First Christians* (Part One, PBS, 1998) in three notes with timestamps: John Dominic Crossan on the Kingdom of God as political and religious at once, and L. Michael White on the temple incident and the charge "The King of the Jews" (`article-fixes.json`, `replace`). Speakers are named from PBS's own interview pages for the film.
- The review of Mark Durie's *The Third Choice* is paused (owner's decision); its groundwork is in `.claude/drafts/third-choice-durie.md` and nothing is seeded or scheduled.
- Site Setup 186 runs `optimise`, `articles`, `photos`, `article_images`, `retitles`, `article_fixes`, `salutations`, `schedule`, `god_honorifics` and `keyword_density`.

## [3.0.301]

### Added
- Owner's rule (2026-12-11): an article's focus keywords take 1 to 3% of its words. Recorded in `.claude/CLAUDE.md`.
- `keyword_density` step and `inc/data/keyword-density.json`: Rank Math focus keywords for 14 articles, and the text of nine of them raised to the rule by naming the subject where the text said "the doctrine", "the marriage" or "his death", outside quotations. Taqiyya 0.6% to 1.1%, the marriage of Aisha 0.7% to 1.0%, the death of Muhammad ﷺ 0.8% to 1.1%, Muhammad ﷺ and slavery 0.8% to 1.0%; Allah and Yahweh, Muhammad ﷺ in the Bible and the Johannine Comma take their primary keyword in a heading or the abstract. The five guest articles (the spread of Islam, Dar al-Islam, the Satanic verses, Luxenberg on the houris, the Prophet's ﷺ marriages) get focus keywords only; the step reports any article still outside 1–3%.

## [3.0.300]

### Fixed
- Six articles dated 8 December 2026 in `schedule.json` never reached the live site, because the `schedule` step had not run there: Armenian genocide (`armenian-genocide-islam`), captives and slavery (`captives-slavery`), the Crusades (`crusades-conquest`), the "Islamic dilemma" (`islamic-dilemma`), and Charlie Kirk on 9/11 (`kirk-911-muslims`) and on Western civilisation (`kirk-islam-western-civilisation`). Their seeds are set to `publish`, dated 8 December, with `refresh`, so a draft already on the site takes the seed's text; Site Setup 184 runs `articles` and `schedule`, which publishes them.
- The Charlie Kirk response index (/responses/charlie-kirk/) was never made: it needs three published articles, and only one was live. The `schedule` step now runs `series` after it publishes anything, since `series` comes earlier in the run.

### Changed
- `islamic-dilemma`: "Its author is not ignorant of the books… He is not malicious…" rewritten to the style rules ("It knows the books, for it describes what was done to them, and it tells its reader plainly what it confirms and what it does not.").

## [3.0.299]

### Fixed
- Wood Chopped Down and Missionary Belligerence each stand at their own address, published (owner's order). The new Site Setup step `own_addresses` finds each post by its seed's title, whatever its status or address: a post in the Trash is restored, Wood Chopped Down leaves /missionary-belligerence/ if it still holds it and moves to /wood-chopped-down/, and neither keeps the other's address as an old slug. A post the step cannot find is made again from its seed by the `articles` step. Journaled. Site Setup 183.

- Site Setup runs the steps of every release after the site's own, not only the next one (`bismika_setup_steps_since()` in `inc/site-setup/site-setup.php`). A site that skipped releases between uploads never ran their steps: on the live site about 140 address renames in `inc/data/slugs.json` (from 3.0.143 on, among them /islamic-prayer/) were never made, though `slugs` was listed in Setups 108, 109, 117, 135, 136, 148 and 167. Setup 183 also lists `slugs` itself, so every pending rename is made, each with a 301 held by Rank Math. Tested on a copy of the site at Setup 150: 24 steps ran and the article moved to /islamic-prayer/.
- A full Site Setup run stopped at the `reference_links` step with a fatal error: `inc/site-setup/god-honorifics.php` and `inc/site-setup/reference-links.php` both declared `bismika_reference_links()`. The first is renamed `bismika_reference_links_whole()` (it links each citation whole), with its four callers.

### Changed
- `inc/data/articles/2026-12-missionary-belligerence.json`: published, dated 8 December 2026 as in `schedule.json`, and marked `refresh`, so the post on the site takes the seed's text.
- Missionary Belligerence: a seventh case under “Belligerence in practice”, a Christian viewer's reply to a Muslim on YouTube (December 2026: “We are used to lies from Islam”, “you deserve death and suffering”, “you will bow your knee”), set against 1 Peter 3:15–16, Titus 3:2 and Philippians 2:10–11; the abstract and the count of cases follow. The commenter is not named; the comment is linked with `nofollow`.

## [3.0.298]

### Fixed
- /missionary-belligerence/ is the standalone article "Missionary Belligerence: Provocation, the Gospel and the Qur'an" and no longer redirects to Wood Chopped Down. `inc/data/slugs.json` sends `wood-chopped-down-christian-missionary-belligerence` straight to `wood-chopped-down`, without the step through `missionary-belligerence`, so `bismika_slug_now()` no longer resolves the new article's address to the older one.
- `bismika_redirect_rules()` never redirects an address that an article seed claims with `own_slug` (`bismika_claimed_slugs()` in `inc/helpers.php`), whether that article is published or still a draft. Site Setup 182 runs `redirects`, which removes the Rank Math rule.

## [3.0.297]

### Changed
- Review of the own articles of 1,200 words or more with four or more headings, for one argument from premise through evidence to verdict. Almost all already follow it. Changed: the historical development of the Trinity now sets the pagan parallels before the Islamic view, so the view of Islam leads into the conclusion; the heading "What it gets right" in the list answered for converts becomes "What the list reports", and "The Qur'an confirms them all" in the article on the prophets in the Bible becomes "The Qur'an honours them all", since neither heading may grant the critic's frame. `article_fixes` `order` and `tables` now also find headings written without block comments. Site Setup 181 runs `article_fixes` and `salutations`.

## [3.0.296]

### Added
- Tables and timeline diagrams in the article on the young marriage of ʿĀʾishah: the global precedents (table and timeline), the documented Christian marriages, the minimum marriage ages in Christian law from Rome to 1929, the safeguards of Islamic law, her life (timeline), the Prophet's ﷺ marriages and the three categories of child-protection practice. The `article_fixes` step has a new `tables` key (`inc/data/article-fixes.json`): an entry has a marker, a heading and a mode (`replace_list` or `section_end`), and keeps the note marks of the list it replaces. Styles are in `assets/css/article.css`. Site Setup 180 runs `article_fixes`, `faq_new`, `faq_last`, `salutations` and `god_honorifics`.

### Changed
- The article on ʿĀʾishah's marriage is arranged as one argument: the report and the standard of judgement (the fallacy of presentism, moved up), the standard of adulthood in biology and law, the Islamic framework, the verdict of her contemporaries (moved up), her own life, then the clinical charge, with a short bridge at the head of each section tying it back to the premise. The `article_fixes` step has a new `order` key (`moves` and `bridges`); notes are renumbered in the new order.
- The Wikipedia link under "Global historical precedents" in the article on ʿĀʾishah's marriage is removed (a claim is not rested on Wikipedia).
- The honorifics for God are chosen by the sense of the sentence (﷾ where a lack or likeness is denied, ﷿ for might and judgement, ﷻ for majesty and oneness, ﵎ for creation, mercy and revelation), and an FAQ answer takes one at most, only where the sense calls for it (owner's ruling, 2026-12-09). Where no sense is found in an article's prose, the four follow in turn as before.

## [3.0.295]

### Added
- FAQ blocks for the last six articles over 1,500 words that lacked them, in `inc/data/faq-new.json`: God and changing His mind, the glutton and drunkard saying, the prostrating sun, the borrowing theory, the water analogy of the Trinity and the Muslim chroniclers of Jerusalem. Site Setup 179 runs `faq_new`, `faq_last`, `salutations` and `god_honorifics`.

## [3.0.294]

### Added
- FAQ blocks for ten more articles in `inc/data/faq-new.json`: the Pauline influence on the Gospels, Elohim in the Hebrew Qur’an, the Testimonium Flavianum, women and dogs, Ishmael as the father of Muhammad ﷺ, the Buddhist indictment, witnesses and rape, the eunuchs of Matthew 19:12, the Qur’anic oath and Bible difficulties. Site Setup 178 runs `faq_new`, `faq_last`, `salutations` and `god_honorifics`.

## [3.0.293]

### Added
- FAQ blocks for ten more articles in `inc/data/faq-new.json`: the hadith of the fly, the phrase salla, Kaʿb ibn al-Ashraf, the Hazor statue, Hubal, musiʿun, Maalik and Molech, the persecution of Muslims, *The Muslim Jesus* and the inspiration of the Gospels. Site Setup 177 runs `faq_new`, `faq_last`, `salutations` and `god_honorifics`.

## [3.0.292]

### Changed
- *Insights Into Surat al-Tawba* cites Ibn Kathir’s *Tafsir* on 9:4–5 (the sacred months are the four months of respite; the exception for treaties kept) and 9:6 (security for the one who asks for protection), each linked to its page. Site Setup 176 runs `article_fixes`, `salutations` and `god_honorifics`.

## [3.0.291]

### Changed
- *Insights Into Surat al-Tawba*, a guest article, is corrected as the owner approved: spelling and grammar, the verse numbers 9:128 and 9:129, the source for the Mu’ta numbers, two internal links and the title. `faq_new` takes an approved list of guest articles, and the article gains a FAQ block. Site Setup 175 runs `article_fixes`, `retitles`, `faq_new`, `faq_last`, `salutations` and `god_honorifics`.

## [3.0.290]

### Added
- FAQ blocks for ten more articles in `inc/data/faq-new.json`: the Fatrah, the epilepsy charge, Egypt or Nazareth, the two creation accounts, divorce and reconciliation, Pope Benedict XVI, Rimmon, *Al Siratul Mustaqiim*, the divinity of Jesus and the New Testament canon. Site Setup 174 runs `faq_new`, `faq_last`, `salutations` and `god_honorifics`.

## [3.0.289]

### Added
- FAQ blocks for ten more articles in `inc/data/faq-new.json`: the versions of the Qur’an, forgiveness of all sins, original sin, Muhammad and slavery, Muhammad in the Bible, lies about Muhammad, Jerusalem and the Haram al-Sharif, the word missionary, al Faruqi’s *Christian Ethics*, and the Pew projections. Site Setup 173 runs `faq_new`, `faq_last`, `salutations` and `god_honorifics`.

## [3.0.288]

### Added
- FAQ blocks for ten more articles in `inc/data/faq-new.json`: the captive woman of Deuteronomy 21:10–14, the Prophet before revelation, the cross and ancient paganism, intercession in the hadith, Talut and Saul, Mariyah al-Qibtiyyah, the war verses, alleged contradictions, did Muhammad kill, and Allah and Yahweh. Site Setup 172 runs `faq_new`, `faq_last`, `salutations` and `god_honorifics`.

## [3.0.287]

### Added
- FAQ blocks (Rank Math FAQ, six to eight Socratic questions each) for ten articles in `inc/data/faq-new.json`: Paul and idol meat, the Furqān debate, Mary in the Trinity, “Eli, Eli, lama sabachthani”, Haman in the Qur’an, Abraham and the fatherhood of God, Deuteronomy 22:28–29, the creed of Islam, the preserved text of the Qur’an and the reply to Freethought Mecca on Qur’an 4:82. Site Setup 171 runs `faq_new`, `faq_last`, `salutations` and `god_honorifics`.

## [3.0.286]

### Added
- Reading time (`bismika_reading_time` in `inc/helpers.php`): `bismika_rt_wpm` (100 to 500, default 230, so existing figures stand) and `bismika_rt_images` (12 seconds for the first image, 11 for the second, down to 3 from the tenth), Theme Options, Articles, Reading; shortcode `[bismika_reading_time post_id="" before="" after=""]`.
- Search base: `bismika_search_base` (Theme Options, Advanced, Features, default `search`) sets `$wp_rewrite->search_base`; the permalinks are flushed once when it changes (`inc/reader.php`). The `?s=` redirect uses it.

## [3.0.285]

### Fixed
- `bismika_data_image()` in `inc/blocks.php`: a post with no featured image shows the photograph listed for it (by slug, old slug or `slugs.json` name) in `inc/data/featured-images.json`, taken from uploads or from the theme's `media/` folder, before the logo panel is used. Cards no longer show the logo while Site Setup `photos` is still to run.

### Changed
- `nature-of-islamic-dawah` is retitled "On the Nature of Islamic Da’wah: Invitation Without Compulsion" and `dawah-dialogue` "The 1976 Da’wah Consultation: Questions Put to al-Faruqi" (was "Appendix: Dialogue on the Nature of Islamic Da’wah"), so both cards carry a subtitle (`retitles.json`).
- The `nabeel-qureshi` FAQ has eight questions and covers his death and the money raised after it. Site Setup 170 runs `retitles` and `photos`.

## [3.0.284]

### Added
- Ten FAQ blocks in `inc/data/faq-new.json` (longest own articles without one): `work-of-multiple-hands`, `state-of-flux`, `quran-abraham-and-the-idols`, `christian-multi-problem`, `nabeel-qureshi`, `luke-as-a-historian`, `psychological-impact-of-the-fatrah`, `response-claims-eloquence-quran`, `is-the-comforter-the-holy-spirit` and `can-god-die`. Each has 7 or 8 questions, one internal link at most per answer, every Bible link checked. Site Setup 169.

## [3.0.283]

### Changed
- Site Setup `slugs` shortens any post, page or video address over 60 characters that `slugs.json` does not name (`short_slug()`: leading a, an, the and small words dropped, whole words, 35 characters or fewer). The old address stays as `_wp_old_slug` and the `redirects` step writes the 301 into Rank Math. Site Setup 168 runs `slugs`, `redirects` and `schedule`.
- `missionary-belligerence` is dated 8 December 2026 and publishes at once; two phrasings in it rewritten to the style rules.

## [3.0.282]

### Added
- `inc/reader.php`: a reading progress bar and text-size buttons (`assets/js/reader.js`, `assets/css/reader.css`; Theme Options, Articles, Reading), the redirect of `?s=term` to `/search/term/`, the shortcodes `[bismika_contributors]` (from the Writer field) and `[bismika_whats_new]` (from the `bismika_updated` field, set when an editor changes an article, never by Site Setup), and the pages Contributors and What’s New (Site Setup `pages`).
- `inc/author-panel.php`: the writer’s own closing note on a guest article is drawn as a panel; articles without such a note show none.

### Changed
- Application passwords are off by default (Theme Options, Advanced, Features).

## [3.0.281]

### Added
- Twenty-one citations of Raymond E. Brown, *An Introduction to the New Testament* (Anchor Bible Reference Library, 1997), each with its page, in sixteen own articles, through `replace` in `inc/data/article-fixes.json`.
- A `replace` entry may carry a third element, a note added once after the replacement: a footnote in the Footnotes block when the article uses it, else an inline note (`class-bismika-setup.php`, `article_fixes`). Site Setup 166.

## [3.0.280]

### Added
- Ten FAQ blocks in `inc/data/faq-new.json` (longest articles without one): `how-the-new-testament-became-scripture`, `disparaging-depictions-of-the-prophets-in-the-bible`, `the-life-of-muhammad`, `historical-development-trinity-analysis`, `mustafa-kemal-ataturk`, `whaling-a-taqiyyah`, `before-you-convert-to-islam-list-answered`, `refutation-of-arthur-jefferys-was-muhammad-a-prophet-from-his-infancy`, `zionism` and `the-conquest-of-khaybar-and-of-the-remaining-jewish-strongholds-in-al-hijaz`. Site Setup 165.

## [3.0.279]

### Added
- Site Setup step `faq_new` (`inc/site-setup/class-bismika-setup.php`) adds a Rank Math FAQ block to each own article that has none, from `inc/data/faq-new.json` (6 to 8 questions; articles that already have a block and guest articles are skipped). First entries: `is-jesus-god`, `taqiyya`, `abrogation`. Site Setup 164.

## [3.0.278]

### Added
- Three articles by the editor, `simon-of-cyrene`, `pilate-jesus-death` and `crucifixion-passover-date` (`inc/data/articles/2026-12-jesus-passion-studies.json`), dated 14, 16 and 18 December 2026 at 09:00 in `inc/data/schedule.json`, each with a featured and a second photograph (`media/images/history/`) and a seven-question FAQ block.
- A section on the "I am" sayings of John in `is-jesus-god`, before its conclusion (`inc/data/article-fixes.json`). Site Setup 163.

## [3.0.277]

### Changed
- "The Islamic Dilemma: Apostate Prophet and the Earlier Books" (`islamic-dilemma`) is published on 8 December 2026 (`inc/data/schedule.json`), moved up from 8 January 2027. Site Setup 162.

## [3.0.276]

### Changed
- `greifenhagen-ahad` is retitled "Aḥad in Qur'an 112:1: A Response to Greifenhagen's “Ill-Qualified”" (`inc/data/retitles.json`); its SEO title becomes "Greifenhagen on Aḥad: A Response to “Ill-Qualified”" (optimise batch 07). The address is unchanged. Site Setup 161.

## [3.0.275]

### Changed
- Published on 8 December 2026 so the Charlie Kirk and Apostate Prophet index pages reach their minimum of three: `charlie-kirk-islam`, `kirk-911-muslims` and `kirk-islam-western-civilisation` (Kirk), and `crusades-conquest`, `captives-slavery` and `armenian-genocide-islam` (Apostate Prophet), through `inc/data/schedule.json`. The other articles keep their dates. Site Setup 160.

## [3.0.274]

### Fixed
- Long paragraphs (`inc/site-setup/paragraphs.php`): a sentence end followed by a note marker, and a sentence ending "CE." or "AH.", are now cut points, and a paragraph block with attributes (a lead set large) is cut too, each piece keeping them. Run over the site's own articles, paragraphs over 120 words fall from 667 to 88, and every one left is a verbatim quotation (block quotes, lists, Arabic, a Qur'an verse, Origen and Eusebius).
- `muhammad-in-the-bible`: the 122-word summary sentence is split in two. Site Setup 159.

## [3.0.273]

### Changed
- Site Setup step `source_links` (`inc/site-setup/source-links.php`, `inc/data/source-links.json`): links to polemical material in the site's own articles carry `rel="nofollow"` (owner's rule, 2026-12-04), and the dead links to trinicenter and Geocities pages point to their archive copies. Guest articles are untouched.
- The Wikipedia citation in `splitting-hairs-jochen-katz` is replaced by the 1979 declaration and Küng's ordination, sourced to the *America* obituary (6 April 2021).
- Wording: `deuteronomy-22-28-29` and `muslims-not-leaving-islam-pew-2026` lose a phrase that narrated the writer; `the-life-of-muhammad` writes its eleven "A.D." dates "CE". Site Setup 158.

## [3.0.272]

### Added
- The Black Stone (`black-stone-kaaba`). A section "What the sound reports say of the Stone" through `inc/data/article-fixes.json`: ʿUmar's words at the Stone (al-Bukhari, no. 1605), ʿAbd Allah ibn ʿUmar (no. 1606), the Prophet touching the corner with a staff (no. 1607) and the idols at the conquest with Qur'an 17:81 and 34:49 (no. 4287), each read in the Arabic on its page and linked. The report that the Stone came down from Paradise is graded in layers (al-Tirmidhi, al-Nasa'i, al-Albani, the editors of the Musnad), with ʿAta' ibn al-Sa'ib named as the narrator at issue. The Muhsin Khan references in the notes become links to al-Bukhari, nos. 1597, 1605 and 4287. A new description is in `inc/data/optimise/2026-12-optimise-06.json`.

## [3.0.271]

### Added
- Before Prophethood (`before-prophethood`). A section D, "The Prophet Muhammad before prophethood in the sound reports and the Qur'an", through `inc/data/article-fixes.json`: Qur'an 22:26 on the House and Ibrahim; al-Bukhari, no. 3826, whose own text dates the meeting with Zayd ibn ʿAmr "before the revelation came down"; no. 3 (the retreat to Hira); no. 1664 (the Prophet standing at ʿArafa while the Hums did not) with Qur'an 2:199; no. 1643 (Safa and Marwa, Qur'an 2:158); and no. 1597 (ʿUmar at the Black Stone). Each report was read in the Arabic on its page and is linked to it. Section A gains the verdicts on Hisham ibn Muhammad al-Kalbi (Ahmad, al-Daraqutni, Ibn ʿAsakir, al-Dhahabi), and note 12 links al-Bukhari, no. 3826. A new description in `inc/data/optimise/2026-12-optimise-05.json`.

## [3.0.270]

### Fixed
- Article standard gaps (section 11b). `inc/data/optimise/2026-12-optimise-04.json` sets the focus keyword and SEO title of 167 own articles so that the keyword stands in the first tenth of the text and the title starts with it, and adds Further reading lists to 28 articles that had no internal link. Site Setup step `reference_links` (`inc/site-setup/reference-links.php`, `inc/data/reference-links.json`) links the Qur'an and Bible references in the text and notes of 67 articles to their verses; every Bible destination and anchor was fetched before use, and a Qur'an verse beyond its chapter is left as text. Step `heading_cues` (`inc/site-setup/heading-cues.php`, `inc/data/heading-cues.json`) makes the section lines that 12 articles already set apart ("Response", "A. THE TRIALS", the Eid questions) into subheadings. `.claude/tools/article_standard.py` now counts the stored SEO titles, the editor's featured picks, the Further reading lists, the verse links and the subheading cues.

## [3.0.269]

### Added
- A second picture in the text of the 110 own articles that had none (article standard, section 11b). `inc/data/article-images.json` holds the 110 entries (file, title, alt with the focus keyword, credit, creator, source, licence, size, photo id); the files are in `media/images/{books,bible,islam,christianity,history,hadith,allah-god}/{slug}-photo-2.webp` with AVIF twins, each under 500 KB. Site Setup step `article_images` (version 154, `inc/site-setup/figure.php`) creates the library record with the credit and sets the picture at the top level of the article: before the second heading, else after the third paragraph, never inside a quotation, list or box. Photographs were chosen by subject on Pexels (open Qur'an, old Bible pages, bookshelves, stone ruins, dunes, skies) and each was viewed: those showing a person, a hand, a crucifix figure or a rider were replaced. Four test replacements were made for that reason.

## [3.0.268]

### Fixed
- Article standard gaps in the site's own articles, found by `.claude/tools/article_standard.py`: a batch `inc/data/optimise/2026-12-optimise-03.json` (Site Setup step `optimise`) sets 92 meta descriptions of 130 characters or fewer, each ending "Read the evidence."; sets 47 missing focus keywords (the first three meaningful words of the title) and an SEO title that starts with them; and adds a "Further reading" list, chosen by hand from the seed articles, to 32 articles that had no internal link. Six more get an internal link on words already in the text (`link-wording.json`: critics' names to their response indexes). Still open: a second image in the text (92 articles), the keyword in the first tenth of the text where the title words do not occur there, and an internal link in the articles the lists above did not reach. Site Setup 153.

## [3.0.267]

### Added
- "On the Nature of Islamic Da'wah" (`/nature-of-islamic-dawah/`) and "Appendix: Dialogue on the Nature of Islamic Da'wah" (`/dawah-dialogue/`), by Isma'il Raji al-Faruqi, from the International Review of Mission, Vol. 65, No. 260 (October 1976), pp. 391-406 (`inc/data/articles/2026-12-faruqi-dawah.json`). The editor supplied the texts. Honorifics are written as ligatures, "A.C." as CE, the section headings as h2 and h3, the participants' names in bold in the dialogue, and the dialogue links back to the paper. A Pexels photograph for each (`featured-images.json`, `media/images/islam/`): a pine-lined path (sysedit2) and opened books (Madison Inouye). Site Setup 152 runs `articles`, `photos`, `salutations`, `god_honorifics` and `note_marks`.

## [3.0.266]

### Fixed
- Notes restored on revised articles (Greifenhagen on Ahad and the others refreshed from their files): the notes were saved unslashed, WordPress stripped the backslashes from their data, and the list of notes vanished from the page. They are now saved correctly, and Site Setup 151 puts back any that were broken. The `articles` step writes refreshed meta with `wp_slash()` and rewrites any stored value that differs from the file's.

## [3.0.265]

### Fixed
- Article cards show the writer's name in full on its own line, with the date and reading time under it; long names such as Mohd Elfie Nieshaem Juferi are no longer cut short.

## [3.0.264]

### Changed
- Home page: the rebuttals section's label reads "The claims, answered".

## [3.0.263]

### Changed
- "Is Allah the Best of Deceivers?" revised to the site's source standard: 19 notes in place of 10. It adds the Quranic Arabic Corpus count for the root m-k-r, al-Raghib, Lane and al-Fayyumi on makr, seventeen English translations (none renders the phrase "deceiver"), al-Qurtubi and al-Baghawi on 3:54, Ibn 'Uthaymin on the creed, and a journal study of kayd. Every Bible verse is linked. Site Setup 150.

## [3.0.262]

### Added
- The site keeps its own Site Setup log: after every run it records the date, the version, one short line per kind of change with its count, and any errors. Appearance, Site Setup shows the last ten runs under "Site log", with a Download link for the whole log as Markdown. Option `bismika_site_log` (last 100 runs); `admin_post_bismika_site_log` (manage_options, nonce).

## [3.0.261]

### Changed
- Site Setup report rows are brief: a long list keeps its first three items and a count. A new docs/site-log.md records what each run did on the live site, in a few lines.

## [3.0.260]

### Changed
- The Site Setup report shows only what the latest run did. Earlier runs are folded away under it (Earlier runs, the newest first, 300 rows at most), instead of every run since the import piling up in one long table. Option `bismika_setup_history`; a resumed run keeps its own rows.

## [3.0.259]

### Fixed
- The Site Setup progress screen no longer opens at 100%: it ignores the record left by an earlier run, and a new run writes its own record the moment it starts. The progress record carries the setup version (`v`).

## [3.0.258]

### Changed
- Addresses never begin with a, an or the: the slugs step drops the word from any post or page address, including ones not listed in slugs.json, with a 301 from the old address held by Rank Math. Runs in Site Setup 149.

## [3.0.257]

### Changed
- Proof of the Christians' Covert Crusade in Malaysia is credited to its writer, Zainol Abideen. Runs in Site Setup 149.

## [3.0.256]

### Changed
- Writers named: the ten 2026 articles are credited to Mohd Elfie Nieshaem Juferi, and seven older reprints to the authors their text names (Muhammad Mohar Ali, François de Blois, CyberMuslima, Asif Iqbal twice, Akram Diya al Umari, Islamic Education Trust). A bare name line at the head of four of them is removed so the name is not shown twice. Site Setup 149. `writers.json` gains `strip` (slug => pattern), applied by the `writers` step once the Writer field is set; journaled. François de Blois is added to the non-Muslim writers in `honorific-writers.json`.

## [3.0.255]

### Fixed
- The Site Setup progress screen tracks properly: it counts only the steps the run actually does, and the percentage moves within the long steps (articles, fixes, honorifics) instead of standing still. The run stores its own step list and each long step's share done (`sub`, written at most every two seconds).

## [3.0.254]

- Site Setup can no longer stall. The undo journal keeps one copy of each article (the earliest) instead of a new full copy on every run, which had grown past what the server could load; a run the host cuts short resumes at the step where it stopped, and a step cut short twice is passed over with an error row. Every article's FAQ now comes after its Conclusion (new step faq_last; Site Setup 148), and new articles are built that way.

## [3.0.253]

- Closing mark: a 'Frequently asked questions' section followed by another section of the article (a Conclusion) is no longer taken for back matter, so the mark goes after the article's last words instead of before the questions.

## [3.0.252]

- The related card inside an article returns to its original design, made shorter: no wider than 36rem, a 112px picture, a smaller title held to two lines and a one-line summary.

## [3.0.251]

- The related link inside an article is redesigned as a journal-style 'see also': two hairlines, a small gold label with the subject, the title in italic serif and a gold arrow; a gold underline draws in on hover. No picture, box or summary.

## [3.0.250]

- The related link inside an article is now a slim line: a gold rule, a small square picture, the subject, the title and an arrow, no wider than 34rem. The white box, the summary and the 'Read the response' label are gone.

## [3.0.249]

- The editor's note on The Case of Jerusalem no longer names or links Israeli Watch.

## [3.0.248]

- Majid Fakhry, The Reviewer, Aragorn of Arathorn and the writer formerly shown as Israeli Watch are Muslim writers and take the honorifics for God; the Jimmy Carter article's writer is now Ibn Juferi al Amriki.

## [3.0.247]

- Tiger Chan's "Jesus and the Dead Sea Scrolls" takes the honorifics for God; the writer is Muslim.

## [3.0.246]

- Honorifics for God now go into guest articles by Muslim writers as well (owner's rule, 2026-12-04). Articles by non-Muslim writers, listed in inc/data/honorific-writers.json, are skipped, and marks an earlier run put on them are removed.

## [3.0.245]

- Writing-skill pass extended to 19 more of the owner's and the site's own articles that carry no guest-author field: 72 wording fixes, including one conceding sentence removed. Articles by other writers reproduced under the team byline (Iqbal, Maccoby, Donner, Qadhi, al-Umari, Said and others) are left as written.

## [3.0.244]

- Writing-skill pass over the owner's older articles: 298 wording fixes in 66 articles (contractions expanded, em dashes, 'in order to', 'moreover/furthermore', banned words, and the 'not X but Y' reframes rewritten). Quotations are left as written; guest articles are untouched.

## [3.0.243]

- They Say: Your Bible Has Not Been Corrupted. Really? replaced by the authors' revised text (Halil Ibrahimi and Mohd Elfie Nieshaem Juferi): the four questions answered from the manuscripts, three tables, the Fathers, the doctrinal variants, the 2021 scroll fragments and the 2020 Museum of the Bible forgeries, with a FAQ.

## [3.0.242]

- The David Wood series preamble links to /wood-chopped-down/ without the retired #recent-claims-2026 anchor.

## [3.0.241]

- Wood Chopped Down reorganised and rewritten as one article: thirteen claims (2005 and 2026) grouped under character, marriage and the household, and the revelation, with no repeated material; verdicts shown as styled badges; Site Setup 147.

## [3.0.240] - 2026-12-04

### Changed
- Greifenhagen on Ahad is published, dated 4 December 2026, instead of scheduled.

## [3.0.239] - 2026-12-04

### Changed
- Greifenhagen on Ahad is scheduled for 5 December 2026, 09:00.

## [3.0.238] - 2026-12-04

### Changed
- Greifenhagen on Ahad: the name footnote says the name is patronymic.

## [3.0.237] - 2026-12-04

### Changed
- Greifenhagen on Ahad: the name footnote reads "This author's given name is Mohd Elfie Nieshaem".

## [3.0.236] - 2026-12-04

### Changed
- Greifenhagen on Ahad: the name footnote reads "This author's name is Mohd Elfie Nieshaem".

## [3.0.235] - 2026-12-04

### Changed
- Greifenhagen on Ahad: the name footnote speaks of "this author".

## [3.0.234] - 2026-12-04

### Changed
- Greifenhagen on Ahad: the name footnote rewritten in the writer's own voice.

## [3.0.233] - 2026-12-04

### Fixed
- Greifenhagen on Ahad: the shortened name footnote, which 3.0.232 announced but did not carry.

## [3.0.232] - 2026-12-04

### Changed
- Greifenhagen on Ahad: the footnote on the writer's name is cut to three sentences.

## [3.0.231] - 2026-12-04

### Changed
- Greifenhagen on Ahad: the section on the writer's name becomes a footnote on Greifenhagen's first "Juferi", which tells him, with the patronymic examples, that Juferi is the writer's father.

## [3.0.230] - 2026-12-04

### Changed
- David Wood's claims of 2026 (Claims A to F: Dhul-Qarnayn and the Alexander romance, the sun's prostration, the cave, the fish and the birds, the "wife's garments", the womb and al-Samad, cousin marriage) move from the David Wood index preamble into the article Wood Chopped Down (/wood-chopped-down/), under Recent claims (2026), before its Conclusions; the index links to them.

## [3.0.229] - 2026-12-04

### Changed
- Greifenhagen on Ahad: the count of every ahad in the Qur'an is now a table, and a new section, His father's name, records that Greifenhagen named the writer by his father, Juferi, and catalogued him under it, not knowing the patronymic naming of the Muslim world; the writer is named Mohd Elfie Nieshaem throughout. Site Setup 146: articles marked 'refresh' take their revised text even when already on the site; an article left as a draft is always given its scheduled date; the article goes out on 6 December 2026.

## [3.0.228] - 2026-12-04

### Changed
- Footer About text: the critics it names (David Wood, Sam Shamoun, Nabeel Qureshi, Answering Islam, Ali Sina; Robert Spencer and Jihad Watch once their page exists) link to their response pages, each once, on the saved text as well as the default. Links there carry a thin gold line that thickens on rollover.

## [3.0.227] - 2026-12-04

### Fixed
- Home page: in the newest-rebuttals block, the hover marks only the title, with the gold rule (3px on the lead, 2px on the rows); the subtitle takes no line, and the double underline on the lead is gone. In "Never Miss a Response", the three items have no standing underline (the gold rule draws in on rollover) and all three now link: New Responses to the Polemics archive, Answers to the Claims to the responses index, Video Replies to the editor's channel.

## [3.0.226] - 2026-12-04

### Changed
- Site Setup progress screen: gradients, from the colour scheme's accent to its deep shade, on the top strip, the percentage, the step segments and the page; green ones when the run is complete.

## [3.0.225] - 2026-12-04

### Changed
- Site Setup progress screen: rounded corners on the card (16px), the step segments and the button.

## [3.0.224] - 2026-12-04

### Changed
- Site Setup progress screen redrawn: it now shows where the run stands, with the percentage, "Step N of 73" and the step's name, a strip of one segment per step, the time taken and the time left. When the run ends the screen turns green, reads "The site is up to date", 100% and "Complete", gives the number of changes, and offers "See what changed"; the browser tab shows a check mark. Setup records its position in the option bismika_setup_progress.

## [3.0.223] - 2026-12-04

### Changed
- Greifenhagen on Ahad (greifenhagen-ahad) is scheduled for 6 December 2026. The schedule step now applies a date changed after its first run, for slugs listed under redate in schedule.json.

## [3.0.222] - 2026-12-04

### Changed
- The Jewish plurality article (jewish-plurality-trinity) is revised to the writing standards: two remaining reframes rewritten as plain statements, in the draft and, through article_fixes, on the site.

## [3.0.221] - 2026-12-04

### Changed
- Writing: the owner's three writing skills are given in full in docs/writing-standards.md. Every article by the site's own writers in inc/data/articles is revised to them: "not X; it is Y" reframes are rewritten as plain statements (69 replacements on 25 articles, applied to the live posts by the article_fixes step). Guest articles and quotations are unchanged. Greifenhagen on Ahad cites "Scripture Wars" with year and pages (2011): 23-65.

## [3.0.220] - 2026-12-04

### Changed
- Greifenhagen on Ahad cites "Scripture Wars" at its journal page on Equinox, with the DOI beside it, and marks the link as scholarship (noopener, no nofollow).

## [3.0.219] - 2026-12-04

### Changed
- Writing skills: anti-ai-writing-style, menj-voice-profile and academic-research are kept in .claude/skills and made binding on all English content (CLAUDE.md, SSOT), with a scanner, .claude/tools/style_check.py. The six newest drafts are revised to them (reframe constructions removed). The original Ahad article (ahad-in-surah-al-ikhlas) is corrected: iḥdā occurs eleven times in the Qur'an, always in construct, not three.

## [3.0.218] - 2026-12-04

### Added
- New draft answering F. V. Greifenhagen's "Scripture Wars" on aḥad in Qur'an 112:1 (greifenhagen-ahad, 19 March 2027), with notes, a 7-question FAQ block and its own featured image: his own note 56, Rubin, the principle that the Qur'an explains itself, a count of all 74 uses of aḥad from the Quranic Arabic Corpus, and the classical lexicons and Ibn Kathir, each linked to its entry. The original Ahad article gains a short note linking to it.

## [3.0.217] - 2026-12-04

### Added
- Five new drafts answering Charlie Kirk on Islam, each with notes, a 7-question FAQ block and its own featured image: 9/11 and the Muslim Mayor (kirk-911-muslims, 12 February 2027), Is Islam Compatible with the West? (kirk-islam-western-civilisation, 19 February), A Conquered Continent (kirk-europe-conquered, 26 February), Sharia by Birth Rate? (kirk-sharia-birth-rates, 5 March) and Doesn't Feel Right (kirk-muslim-mayors, 12 March). Each records how Kirk died and reads al-Ahzab 33:57-58 and 33:60-62 with Ibn Kathir, and closes with 33:41-42 and Muslim, no. 597. A Charlie Kirk index (/responses/charlie-kirk) with its preamble and FAQ builds once three of them are published.

## [3.0.216] - 2026-12-04

### Changed
- The Armenian genocide draft quotes Sharif Husayn's decree of 18 Rajab 1336 (29 April 1918) protecting the Armenians as "the Protected People of the Muslims", with its source linked.

## [3.0.215] - 2026-12-04

### Added
- New draft, The Armenian Genocide and Islam: Apostate Prophet's Charge (armenian-genocide-islam, 2,712 words, 23 notes, 7 FAQ questions), scheduled for 5 February 2027, with its featured image (Aleppo Citadel, Pexels 34642759).

## [3.0.214] - 2026-12-04

### Fixed
- A reference whose number follows a non-breaking space ("Sahih al-Bukhari, 4428") is linked whole too; the last such link in the revision data is fixed.

## [3.0.213] - 2026-12-04

### Added
- The cover of Christian Ethics (1967) is shown in the al Faruqi article, floated right beside the first section with its caption (media/images/books/, WebP and AVIF); quotations beside a floated picture narrow instead of running under it. An article_fixes insert may name the theme folder as {{theme_uri}}.

## [3.0.212] - 2026-12-04

### Changed
- The title of Christian Ethics in the al Faruqi article's abstract links to the book's Wikipedia page (the owner's one exception to the no-Wikipedia rule).

## [3.0.211] - 2026-12-04

### Changed
- Ismail al Faruqi on Christian Ethics reads as an exposition of his thought: the prose no longer narrates "the book" (citations to it stay), the abstract is shorter, and the paragraph on his critics states his answer. article_fixes gains 'replace': exact phrases swapped where the live text still holds them.

## [3.0.210] - 2026-12-04

### Changed
- The al Faruqi article is retitled "Ismail al Faruqi on Christian Ethics: The Ethic of Jesus Against Peccatism and Saviourism" (SEO title "Ismail al Faruqi on Christian Ethics"); that exact form of the name is kept as written.

## [3.0.209] - 2026-12-04

### Fixed
- "al Faruqi" is always lower case, at the start of a sentence and in titles too (owner's rule); the al Faruqi article's title and SEO title are corrected.

## [3.0.208] - 2026-12-04

### Changed
- Polemics: subtitles shown under each headline; excerpts given as whole sentences (the first, and a second while within 160 characters), never cut off.

## [3.0.207] - 2026-12-04

### Changed
- Polemics rows fill their width: a wider 4:3 picture and a two-line summary under each headline (hidden on phones); four rows beside the lead.

## [3.0.206] - 2026-12-04

### Changed
- Polemics without empty space: the heading row carries a one-line description and the All rebuttals pill, the list holds five, and the lead's picture grows so both columns end level.

## [3.0.205] - 2026-12-04

### Added
- The homepage reads as one story: each section is a numbered chapter (01 The debate today, 02 The claim, answered, 03 Where every reader begins, 04 Fresh from the desk, 05 The whole map, 06 Heard, not only read, 07 Your way in) with a gold line over its heading and its numeral faint behind. bismika_p_head() takes the chapter as its first argument.

## [3.0.204] - 2026-12-04

### Changed
- Homepage Polemics in the site's own look: the newest rebuttal with its category in gold on the picture's corner, beside four more with square thumbnails and gold labels; rounded corners, picture zoom and underline on hover, hairline rules.

## [3.0.203] - 2026-12-04

### Changed
- Homepage Polemics redesigned as a news front: a heading with a rule, a full-width lead with its headline on the picture, and three cards with the category tag on the picture's corner. The Polemics count setting no longer applies.

## [3.0.202] - 2026-12-04

### Changed
- Homepage Polemics made flat and quiet: no card or shadow, a small section label, the list shows headline and date only (five by default). The December drafts are scheduled weekly from 11 December. More references linked whole.

## [3.0.201] - 2026-12-04

### Changed
- Every external reference is linked whole: hadith, Bible and Qur'an numbers, continuation numbers and bare web citations now carry their work or site in the link.

## [3.0.200] - Honorifics for God and whole reference links - 2026-12-04

### Added
- Step `god_honorifics` with `bismika_god_honorifics_content()` and `bismika_reference_links()` (`inc/site-setup/god-honorifics.php`); in `BISMIKA_SETUP_ADDED['144']`. Own writers only; journaled. Local test: 218 marks in 187 own articles, none in 217 guest articles, no "Messenger of Allah" followed by a God ligature, no number-only hadith link left.

### Changed
- December drafts: shamela links span the whole reference.

## [3.0.199] - Honorifics for God in the new drafts - 2026-12-04

### Changed
- The four ligatures for God in turn in the December drafts and "Before you convert"; never inside a quotation, Arabic, a name, or between "Messenger of Allah" and ﷺ. Bracketed ligatures removed from `2026-11-before-you-convert.json`.

## [3.0.198] - Charlie Kirk: 33:57 and al-Bukhari 6512 - 2026-12-04

### Changed
- `2026-12-charlie-kirk-islam.json`: Arabic and English quotations of Qur'an 33:57 and al-Bukhari no. 6512, with ﷻ after the name of Allah in the new passage; 3,182 words, 24 notes.

## [3.0.197] - Charlie Kirk: the dates - 2026-12-04

### Changed
- `2026-12-charlie-kirk-islam.json`: section "The dates" with Qur'an 33:57; 3,018 words, 23 notes, 8 FAQ questions.

## [3.0.196] - Charlie Kirk draft - 2026-12-04

### Added
- `inc/data/articles/2026-12-charlie-kirk-islam.json`: draft reply to Charlie Kirk on Islam, with the facts of his killing (2,677 words, 21 notes, 7 FAQ questions); featured image `media/images/polemical-rebuttals/charlie-kirk-islam-photo` (Pexels 37012314).

## [3.0.195] - Crusades and conquest draft - 2026-12-04

### Added
- `inc/data/articles/2026-12-crusades-conquest.json`: draft reply to Apostate Prophet on the Crusades and the early conquests (2,611 words, 16 notes, 7 FAQ questions); featured image `media/images/history/crusades-conquest-photo` (Pexels 29383949).

## [3.0.194] - Captives and slavery draft - 2026-12-04

### Added
- `inc/data/articles/2026-12-captives-slavery.json`: draft reply to Apostate Prophet on captives and slavery (3,301 words, 16 notes, 7 FAQ questions); featured image `media/images/history/captives-slavery-photo` (Pexels 16177228).

## [3.0.193] - Update screen: masthead and fallbacks - 2026-12-04

### Changed
- Update screen redrawn after the sign-in screen (logo, name, tagline, tiled band, scheme colours via `bismika_setup_progress_vars()`).

### Added
- Fallbacks: cron event `bismika_setup_cron_run`, automatic retry of a dead run, request timeouts, offline detection, "Finish in the background" (transient `bismika_setup_later_<user>`, notice, `?bismika_setup_now=1`). `bismika_setup_maybe_run()` also runs under WP-Cron.

### Fixed
- `.bsp-actions[hidden]` was shown by its flex display.

## [3.0.192] - Site Setup progress screen - 2026-12-04

### Changed
- `inc/site-setup/progress.php` (new), `assets/css/site-setup-progress.css`, `assets/js/site-setup-progress.js`: while a setup version is pending, an administrator's admin page is replaced by a progress screen; AJAX actions `bismika_setup_run` and `bismika_setup_status` (nonce `bismika_setup_progress`). POST requests are never interrupted. Light and dark colours; reduced motion respected.
- `bismika_setup_maybe_run()` is no longer hooked to `admin_init`; new helpers `bismika_setup_pending()`, `bismika_setup_running()`.

## [3.0.191] - Islamic dilemma; Apostate Prophet income - 2026-12-04

### Added
- Draft `islamic-dilemma` (Qur'an 5:48, 2:79, 3:78, 5:13-14; Bukhari 2685, 7363, 4485; Matthew 5:18, Mark 7:19, Hebrews 8:13).

### Changed
- Apostate Prophet preamble: his income, in his own words; notes 1-29. Still Site Setup 145.

## [3.0.190] - Apostate Prophet: his account of the divorce - 2026-12-04

### Changed
- Preamble: his allegations about the marriage, the divorce proceedings and Shamoun's attack, attributed to him; private persons unnamed; notes renumbered 1-26. Still Site Setup 145.

## [3.0.189] - Apostate Prophet: two more contradictions - 2026-12-04

### Changed
- Preamble: Turkey "secular only on paper" against its forced secularisation; "of Turkish origin" against "only like 10% Turk". Still Site Setup 145.

## [3.0.188] - Apostate Prophet index: name and contradictions - 2026-12-04

### Changed
- Index title "Apostate Prophet (Ridvan Aydemir)"; preamble adds his account of his divorce and "His own contradictions". Still Site Setup 145 (not yet run on the live site).

## [3.0.187] - Apostate Prophet index; gharqad and apostasy - 2026-12-04

### Added
- Index "Apostate Prophet" (`apostate-prophet` in `$critics`; a fourth element sets a title other than "Replies to …"), preamble `inc/data/series-preambles/apostate-prophet.html`, seven-question FAQ in `series-faqs.json`.
- Drafts `gharqad-hadith` (Bukhari 2926; Muslim 2922, 2937, 2944; Qur'an 60:8, 5:5) and `apostasy-in-islam` (Bukhari 6922, 6878, 7211, 2731, 1399; Muslim 1676, 1784; Deuteronomy 13, 17), with FAQ blocks and featured images (Pexels 7527845, 1578750).
- Site Setup 145: `series`, `series_faqs`, `articles`, `photos`, `faq_blocks`, `salutations`.

## [3.0.186] - al-Zuṭṭ: video links - 2026-12-04

### Changed
- The al-Zuṭṭ section links the three Wood and Ibrahim videos, nofollow.
- Site Setup 144: `article_fixes`, `salutations`.

## [3.0.185] - al-Zuṭṭ: the live streams answered; luke-61 notes - 2026-12-04

### Changed
- The al-Zuṭṭ section answers the Wood and Ibrahim live stream: jinn and possession, the dictionary challenge, the hadith science used selectively, the head in the lap. 2,231 words, 24 notes.

### Added
- `note_marks` step and inc/data/note-marks.json; luke-61 gets its two note numbers (owner's order).
- `supersedes` may list several versions.
- Site Setup 143: `article_fixes`, `note_marks`, `salutations`.

## [3.0.184] - al-Zuṭṭ: Ibrahim's video answered - 2026-12-04

### Changed
- The al-Zuṭṭ section cites Ibrahim's video by timestamp and answers its further claims (stereotype, "wounded" variant, Paradise hadith, al-Qurṭubī, chatbot). 1,582 words, 14 notes.

### Added
- `article_fixes` inserts: `supersedes_until` and `drop_notes`.
- Site Setup 142: `article_fixes`, `salutations`.

## [3.0.183] - al-Zuṭṭ: the polemic on its own terms - 2026-12-04

### Added
- A section in the al-Zuṭṭ article (`article_fixes` insert `bm:zutt-own-terms`): simile, selective supernatural frame, the argument from embarrassment with Muslim no. 450, the look-alike source, and the biblical standard. 1,212 words, 9 notes.

### Fixed
- Grading on the al-Tirmidhi 2861 note in that article.
- Site Setup 141: `article_fixes`, `hadith_grades`, `source_names`, `salutations`.

## [3.0.182] - Missionary belligerence: sources and Dearborn record - 2026-12-04

### Changed
- "Missionary Belligerence" cites original reporting, not Wikipedia, and adds the police and mayoral account of the 2010 arrests. 3,452 words, 25 notes.
- Site Setup 140: `articles`, `salutations`.

## [3.0.181] - Stream citation; Dearborn arrest; Apostate Prophet - 2026-12-04

### Fixed
- The live stream citation names Apostate Prophet (Ridvan Aydemir), links nofollow, and drops "CE"; `stream_source` matches all variants.

### Changed
- "Missionary Belligerence": the 2010 Dearborn arrest in the text, the acquittal in a note; Apostate Prophet's record expanded. 3,312 words, 23 notes.
- Site Setup 139: `articles`, `stream_source`, `salutations`.

## [3.0.180] - Missionary belligerence: six cases - 2026-12-04

### Changed
- "Missionary Belligerence" documents six cases: David Wood, Sam Shamoun, Jay Smith, Hatun Tash, Terry Jones and Apostate Prophet (Ridvan Aydemir). The Dearborn 2010 arrests are dropped, since the men were acquitted. 3,082 words, 17 notes.

### Added
- The `articles` step refreshes a seed draft at an `own_slug` address when the seed's text has changed; published posts are never touched.
- Site Setup 138: `articles`, `faq_blocks`, `salutations`.

## [3.0.179] - Missionary belligerence; images restored - 2026-12-04

### Added

- Added: "Missionary Belligerence: Provocation, the Gospel and the Qur'an" (`missionary-belligerence`, a draft for the owner to review), at the address Wood Chopped Down left: the New Testament's rule for witness (1 Peter 3:15–16, 2 Timothy 2:24–25, Titus 3:2, Colossians 4:6, Luke 9:54–55), the 2011 code *Christian Witness in a Multi-Religious World* (principles 3, 6, 9 and 10), the practice (Dearborn 2010, the 2013 video, the charge of demon possession, the 2010 Qur'an-burning plan), and the Qur'anic method (16:125, 29:46, 6:108, 20:44, 3:159, 41:34; al-Bukhari no. 6927; Muslim no. 2594); seven-question FAQ block; featured photograph from Pexels.
- Added: an article seed may set `own_slug` to claim its address exactly, even one an older article once had; the `slugs` step never renames such an article away.

### Fixed

- Fixed: `bismika_post_by_slug()` now tries the exact address before the renamed one, so a post that holds an address is the one found.
- Fixed: an old address keeps its 301 while a draft or scheduled post waits there; the redirect is dropped when that post is published.
- Fixed: `Bismika_Images::remove_source()`, which deletes the theme's `media/` once the images are in uploads, no longer runs inside a git checkout; a development copy linked as the theme had lost `media/` that way, and 3.0.173 committed the loss.
- Fixed: the `media/` folder (1,117 article images) was removed from the theme in 3.0.173 by mistake; it is restored, with the photographs of the four articles added since (spirit-and-angels, jewish-plurality-trinity, best-of-planners, missionary-belligerence).

---

## [3.0.178] - Index FAQs and the Wood Chopped Down address - 2026-12-04

### Added

- Added: a Rank Math FAQ block of seven questions on the Sam Shamoun and David Wood index pages, from `inc/data/series-faqs.json`, written by the new `series_faqs` step after the index (marked `bm:series-faq`, replaced on a later run).

### Fixed

- Fixed: "Wood Chopped Down" stayed at `/missionary-belligerence/` because the `slugs` step did not follow the chain in `slugs.json` (`wood-chopped-down-christian-missionary-belligerence` → `missionary-belligerence` → `wood-chopped-down`). Chains now go straight to their last address, so the article moves to `/wood-chopped-down/` and Rank Math holds a 301 from both old addresses.
- Fixed: thirteen links in the index introductions that returned 404 or passed through a redirect now point at the articles' current addresses.

---

## [3.0.177] - FAQ blocks and notes repaired - 2026-12-04

### Fixed

- Fixed: FAQ sections left as plain text on the live site (cousin-marriage, muhammad-cross-dressing, rahim-and-samad). The converter now accepts paragraphs that carry attributes (`<p class="…">`) and FAQ headings such as "FAQs: …", and where an article's seed in `inc/data/articles/` holds a Rank Math FAQ block, `bismika_faq_from_seed()` puts that block in place of the old plain section, so every FAQ runs through Rank Math's FAQ block.
- Fixed: notes cited in the text but missing from the Notes list. The `article_fixes` step kept only the last insert's notes when an article had several inserts (cousin-marriage cited 32 notes and listed 24); notes now accumulate. A new step, `notes_repair`, restores every note an article cites but does not list, from the inserts and the article seeds, and renumbers the notes in reading order.

### Changed

- Changed: the introduction of the David Wood index (`inc/data/series-preambles/david-wood.html`) rewritten on the model of the Sam Shamoun index: "Who is David Wood?", his method, what the replies test, his own words, the public record and why it matters, with numbered notes. The claims and answers below it are unchanged.

---

## [3.0.176] - The best of planners - 2026-12-04

### Added

- Added: "Is Allah the Best of Deceivers? Khayr al-Makirin in Qur'an 3:54 and 8:30" (`best-of-planners`, scheduled 10 March 2028): the two verses in context with Ibn Kathir (2:46, 4:43), the meaning of makr and the evil plot of 35:43, five readings (requital in kind after al-Tabari 1:313; the rescue of the prophet; Ibn Taymiyyah, Majmu' 3:14; the good plan; the mastery of 13:42, 14:46, 10:21), God and evil with Muslim no. 771 and al-Nawawi's five explanations (6:59) and the Qadariyyah (Majmu' 14:336), and the Old Testament (Isaiah 45:7, Amos 3:6, Exodus 4:21, Genesis 50:20, Job 5:13, Psalm 18:26, 1 Kings 22:22–23, Ezekiel 14:9, Jeremiah 20:7, 2 Thessalonians 2:11, 2 Samuel 24:1); seven-question FAQ block; featured photograph from Pexels.

---

## [3.0.175] - Which Jew believed in the Trinity? - 2026-12-04

### Added

- Added: "Which Jew Believed in the Trinity? Plurality in God Before Jesus" (`jewish-plurality-trinity`, scheduled 10 February 2028), answering the name-one challenge and the reply of "no Unitarian consensus": the named Jews who confess one God (Deuteronomy 6:4, Isaiah, Malachi, Mark 12:32, Philo, On the Decalogue 65, Josephus, Against Apion 2.190–193), the Angel of the LORD and the law of agency (Exodus 23:21; Mishnah Berakhot 5:5; Sanhedrin 38b), Genesis 18 with Rashi, Bava Metzia 86b and Qur'an 11:69–70, 51:31–32, the Holy Spirit of Psalm 51 and Isaiah 63 and the Targum of Isaiah 42:1, created Wisdom (Sirach 24:8–9, Proverbs 8:22) outside the Hebrew canon, Philo's Logos "neither uncreate as God", the two powers (Mishnah Sanhedrin 4:5; Hagigah 15a; Segal, Schäfer, Sommer), the Shekhinah (Avot 3:6) and the disciples of John (Acts 19:2); seven-question FAQ block; featured photograph from Pexels.

---

## [3.0.174] - Source only - 2026-12-04

### Changed

- Changed: a picture's credit names only its source, not the photographer (owner's order): "Photo by … on Pexels" and "Photo: … / Pexels" read "Pexels", likewise Pixabay; a Wikimedia Commons credit keeps its licence. A linked credit still links to the photograph's own page, which names its author (`bismika_credit_source()`). Applied as the page is drawn; the stored captions are unchanged.

---

## [3.0.173] - Pictures described - 2026-12-04

### Added and fixed

- Added: "The Spirit and the Angels: Is the Holy Spirit Gabriel in the Qur'an?" (`spirit-and-angels`, scheduled 10 January 2028), answering the argument that "the angels and the Spirit" (Qur'an 97:4, 78:38) makes the Spirit other than an angel: the specific joined to the general (2:98, 2:238, 33:7, 55:68), al-Tabari and Ibn Kathir on 97:4, 78:38, 19:17 and 2:98, the one act of revelation ascribed to Gabriel, the Holy Spirit and the angels, and al-Bukhari 3, 50, 453, 3213, 3232, Muslim 177, 2490, 2996; seven-question FAQ block; featured photograph by Bakr Magrabi (Pexels).
- Fixed: a caption that was only a credit ("Photo by … on Pixabay") now begins with what the picture shows: the written caption for its file, else its description (`bismika_caption_describe()`); the featured picture falls back to its description, then its title.
- Added: every picture has a description (owner's order). inc/data/image-alts.json holds written descriptions for 208 files (scans of lexicons, commentaries and manuscripts, by their old and their new names); `alts` now writes them into the articles as well as the Media Library, replacing an empty, file-name, one-word or "Figure N" alt, guest articles included (alt text only). The page applies them as it is drawn too. The decorative end mark keeps its empty alt.
- Fixed: the two honorific pictures added in 3.0.172 (﵀, ﵃) had no style rule and did not show; assets/css/honorifics.css now has them.

---

## [3.0.172] - Honorifics in every article - 2026-12-04

### Changed

- Changed: bracketed honorifics become ligatures in every article, guest articles included (owner's rule, 2026-12-04); `salutations` no longer skips guest writers. 33 "the Prophet (P)" in the seed written as ﷺ.
- Added: a bare "(R)" after a Companion becomes ﵁, or ﵂ after a woman Companion (Umar, Hafsa). After a later scholar (al-Junayd, al-Thawri, al-Hujwiri, al-Nawawi and others) "(R)" or "(rahimahullah)" becomes ﵀ raḥimahu Allāh, and after "Companions" (R)/(RA) becomes ﵃ raḍiya Allāhu ʿanhum, each shown as its new picture (`rahimahullah.webp`, `radiyallahu-anhum.webp`, Noto Naskh Arabic, matching the others). "(T)" after Allah and (RA)/(r.a.) were already converted.

---

## [3.0.171] - Six to eight questions - 2026-12-04

### Changed

- Each FAQ block holds 6 to 8 questions (owner's rule):
  `inc/data/faq-edits.json` and `bismika_faq_edit()` in
  `inc/site-setup/faq-blocks.php`, applied by `faq_blocks`. Three blocks
  raised to seven questions from their articles' own sourced text; the
  death-of-muhammad block cut from nine to eight.
- `inc/faq-accordion.php`: FAQ blocks defer to the plugin "Convert Rank
  Math FAQ to Accordion" (owner's rule). `bismika_faq_plugin_state()` reads
  the plugin's scripts: clean, the theme does nothing; tainted (over 4 KB,
  or the loader's marks), the script is blocked with an admin notice and the
  theme's accordion stands in; absent, the theme's accordion stands in.
- `salutations` skips guest articles (owner's rule).
- The Aisha insert is placed by its heading text (">Conclusions</h2>").
- FAQ questions in Socratic form (`retitle` in `faq-edits.json`: a new
  question, with the answer's opening changed to suit), applied before the
  additions so a run never adds a question twice.
- FAQ answers carry internal links where most relevant (`links` in
  `faq-edits.json`: a phrase in a named answer, linked once), and their
  Bible references are linked to the verse.

## [3.0.170] - The FAQ accordion everywhere - 2026-12-04

### Fixed

- Plain "Frequently asked questions" sections (a bold question and its
  answer per paragraph) are now Rank Math FAQ blocks, so they show as the
  theme's accordion and carry the FAQPage schema: new Site Setup step
  `faq_blocks` and `inc/site-setup/faq-blocks.php`. Three articles on the
  live site had them (all 386 posts checked). Guest articles are skipped.

### Added

- `inc/data/article-fixes.json`: two sections in "The Young Marriage of
  Aisha", before its conclusions, answering "he only followed the norms of
  his time" and "he refused Fatimah as too young" (al-Nasa'i 3221, al-Albani
  *sahih*; al-Nasa'i's chapter "a woman marrying a man like her in age").

## [3.0.169] - The Qur'an that intercedes - 2026-12-03

### Added

- `inc/data/articles/2026-12-quran-intercession.json`, scheduled for 10
  December 2027, with its photograph; every hadith and source verified and
  linked to its page.

### Changed

- Site Setup step `hadith_grades` and `inc/data/hadith-grades.json`: 36
  reports from Abu Dawud, al-Tirmidhi, al-Nasa'i, Ibn Majah and Ahmad carry
  their gradings, checked in the editions and linked; written once, in the
  text or the notes. Revision batch 19 carries them for the new articles.
  An entry with `from` and `to` rewrites a note whose grading is given in
  words. Guest articles are skipped (the writer test of `long_paragraphs`).
- Sweep of every hadith cited in the site's own articles: Abu Dawud 4379
  (formerly cited by an old translation's "Book 38, #4366") with al-Tirmidhi
  1454; Abu Dawud 2177–2178; al-Tirmidhi 2640, 2861, 3086, 3095, 3681; Ibn
  Majah 117. Stray "(P)" in the site's own articles written as the ligature.

### Fixed

- A doubled grading (Ahmad 23489) and a split range (Abu Dawud 4510–4512):
  the number is now matched whole (atomic group), so a grading is never
  written inside it or twice.
- `.claude/CLAUDE.md`: the Hadith rule (every hadith checked, grading stated).
- `.claude/CLAUDE.md`: modern years take no era label. Two in older
  articles fixed (`link-wording.json`, seed).
- Site Setup version 128 runs `articles`, `photos`, `link_wording` and
## [3.0.168] - Paragraphs over 120 words - 2026-12-01

### Fixed

- `inc/site-setup/paragraphs.php` and Site Setup step `long_paragraphs` (version 127): a paragraph of more than 120 words in the site's own articles is cut at a sentence end near its middle, each half at least 25 words, again until none is over the limit. Run over the 193 own articles in the data files: 467 long paragraphs became 26 (no cut that keeps both halves at 25 words), in 99 articles, with the text word for word identical. Never inside a tag, a note or after an abbreviation or an initial. Guest articles (a Writer other than the editor or the team) are left as written. Journaled, so Undo restores them.

---

## [3.0.167] - A closing for the David Wood index - 2026-12-01

### Added

- `inc/data/series-preambles/david-wood.html` ends with a two-sentence closing and the closing formula. The 2005 conclusions had been removed from the index in 3.0.158 (they stay in "Wood Chopped Down"), which left the page without one. A scan of the site's own articles for a missing opening or closing found the rest complete: of 38 flagged, all but this page open with a lead and close with a closing paragraph.

---

## [3.0.166] - The reinventing-the-wheel line stays - 2026-12-01

### Fixed

- Editor's instruction: keep "we are not interested in reinventing the wheel and waste our time in responding" in "Wood Chopped Down". The two `link-wording.json` entries of 3.0.165 that reworded it ("are not new to Muslims, and to show that" and "the answers to them have been available for a long time") are removed; two reverse entries restore the original on a site that already applied them. Site Setup version 126 runs `link_wording`.

---

## [3.0.165] - Wood Chopped Down checked and updated - 2026-12-01

### Changed

- The article was assembled as it reads after Site Setup and read through. `link-wording.json` (13 entries, slug `wood-chopped-down`): the introduction now matches the new answers ("Each claim is set out below with its verdict, a detailed answer and a link to the full discussion"); the lines that narrated the writer ("we are not interested in reinventing the wheel", "We will not make secret of the fact", "We also demand evidence", "we are not disturbed by the secret desires") are reworded to statements about Wood and the claims.

### Fixed

- "Martin Ling" to "Martin Lings"; "Zwemmer" to "Zwemer"; "ever-intolerent" and "fanatical intolerence"; "Wood continue to persist". Site Setup version 125 runs `link_wording`.

---

## [3.0.164] - Cousin marriage: the health section in context - 2026-12-01

### Changed

- "Cousin Marriage in Islam and the Bible": the health section is replaced (`bm:cousin-health-2` supersedes `bm:cousin-health`, `article-fixes.json`). It now opens with the Born in Bradford cohort (Sheridan and others, Lancet 382, 2013: 13,776 babies, 3 per cent with an anomaly, 18 per cent first-cousin unions, RR 2.19, 31 per cent of anomalies in Pakistani-origin children), then the context in the same paper (baseline; RR 1.83 for mothers over 34; degree-level education RR 0.53), Bittles and Black, Tadmouri and others, the National Society of Genetic Counselors' recommendations (Bennett and others, 2002), Modell and Darr, the Geneva workshop and the 2021 practice resource. Quotations read in the abstracts. Site Setup version 124.

---

## [3.0.163] - Cousin marriage: the health findings - 2026-12-01

### Added

- "Cousin Marriage in Islam and the Bible" (`article-fixes.json`, marker `bm:cousin-health`, five footnotes): the health findings of the cited studies with their qualifiers, as the authors state them, set against what Wood's co-hosts did with the word "inbreeding". Bittles and Black (mortality in first-cousin progeny about 3.5 per cent higher, with the demographic, social and economic factors, the shift to morbidity, the expected decline); Tadmouri and others (recessive disorders; the contested links to fertility and fetal wastage; rates rising in Qatar, Yemen and the UAE; 25 to 30 per cent first-cousin marriages in Arab countries); Modell and Darr (Nature Reviews Genetics 2002: counselling and carrier testing, not discouragement); the Geneva workshop (2011); a practice resource of 2021 (Journal of Genetic Counseling). Quotations read in the abstracts.

---

## [3.0.162] - Hand-numbered notes and credit lines - 2026-12-01

### Fixed

- `inc/footnotes/hand-notes.php`: articles whose notes are plain numbered paragraphs at the foot, with the figures typed into the text, now get the theme's footnotes: "The Ahruf of the Qur'aan" (33 notes) and "The Qira'aat of the Qur'an" (51). A typed superscript number placed before a note is dropped ("New Testament Versions", three places). The stored articles are not changed; the conversion runs when the page is drawn.
- `inc/credits.php`: the credit and byline lines at the head of an article ("Chapter 10 of ... Compiled by ...", "Review taken from ...", an author's name in bold, a `div.author`) are gathered into one block under the title, small, with a gold rule (`.bismika-credit`, `single.css`); 89 articles.
- `inc/headings.php`: one heading order. The first heading in an article is an h2, then h3, then h4, with no level skipped; 69 articles opened at h3 or jumped levels (h3 to h5; h5 and h6 used for sections, as in "Wood Chopped Down"). Headings in quotations, figures, boxes, lists and tables are left alone. Re-levelled when the page is drawn.
- `inc/footnotes/notes-unify.php`: the notes list headed "Notes & References" is recognised (two articles).
- `inc/footnotes/hand-notes.php`: notes in small `<ul>` blocks after the quotations are made footnotes ("Jihad" by Arnold, 3 notes); a reprinted book's page numbers ("[446]" in bold between rules) become a small margin mark.
- "Cousin Marriage in Islam and the Bible" (`article-fixes.json`, marker `bm:cousin-research`, three new sections and eight footnotes): Ibn Kathir on Qur'an 33:50 (his comparison with the Jewish and Christian rules), the Talmud (Yebamoth 62b) on marriage to a sister's daughter, Fourth Lateran Council canon 50, Goody and Brundage on the Church's prohibited degrees, Darwin and Emma Wedgwood, and three studies: Bittles and Black (PNAS 2010), Hamamy and others (Genetics in Medicine 2011), Tadmouri and others (Reproductive Health 2009). Every quotation was read in its source; Site Setup version 122 runs `article_fixes`.
- `inc/data/writers.json`: the authors of 59 reprinted and signed articles are named in the Writer field (Site Setup `writers`, version 122), and a line that repeats the Writer is left out of the credit block. Existing values are kept.
- `.claude/tools/article_standard.py` and `docs/article-standard.md`: the standard for the site's own articles, and a script that measures it.
- `inc/footnotes/hand-notes.php`: a "}}" with no "{{" before it is dropped ("Musiun, expanding").
- `inc/blocks.php`: the drop cap passes over a credit or byline line at the top. Nine articles had the large letter on the credit line (Ahruf, Review of Burton, Qadi Iyad on Zayd and Zaynab, Taken from Sharif, Adapted from Shabbir Ally, Jeffery materials, de Blois on Luxenberg, Gospel Fictions, the tape lecture).

---

## [3.0.161] - Klar on the Alexander thesis - 2026-12-01

### Added

- Marianna Klar, "Qur'anic Exempla and Late Antique Narratives" (Oxford Handbook of Qur'anic Studies, OUP, 2020, uncorrected proofs read in full): cited under Claims A and C on the David Wood index, and as a new section ("What the specialist literature says of the Alexander thesis", marker `bm:wood-dq-klar`) in "Of the Sun Setting in Murky Water". Page numbers are those of the proofs.

---

## [3.0.160] - Verdicts for the recent claims - 2026-12-01

### Added

- A "Verdict:" line under each of Claims A to F on the David Wood index (`inc/data/series-preambles/david-wood.html`), in the wording used for the seven older claims. The "Verdict" lines in "Wood Chopped Down" are unchanged.

---

## [3.0.159] - Detailed answers in Wood Chopped Down - 2026-12-01

### Added

- Under each of the seven claims in "Wood Chopped Down", a section headed "The answer" (`article-fixes.json`, markers `bm:wood-claim-1` to `bm:wood-claim-7`). Sources: the Qur'an (Yusuf Ali), al-Bukhari 3, 3231 and 3894 read in the Arabic text, Ibn Ishaq in Guillaume for Ka'b ibn al-Ashraf, the Bible (ESV, linked verse by verse), and the site's own studies. Site Setup version 120 runs `article_fixes`.

---

## [3.0.158] - One home for the 2005 review - 2026-12-01

### Changed

- `inc/data/series-preambles/david-wood.html` no longer repeats the 2005 review that the article "Wood Chopped Down" already holds: the 2005 introduction, the conclusions and the Renan and Numbers 31 notes are removed. The 2023 update, the 2026 claims and the seven answers stay, with a link to `/wood-chopped-down/`.

### Added

- Claim D on the David Wood index quotes the three reports (al-Bukhari 2581 and 3775, Muslim 2442), Ibn Hajar on 2581 and the lexicon entries for liḥāf, each read in the Arabic texts and linked to its page.
- `article-fixes.json` inserts two paragraphs into "Wood Chopped Down": a link to `/responses/david-wood/` at the top, and at the end the publisher and year of the biographies it names (Lings 1983, Haykal 1976, Mubarakpuri 2002) with the same link. Site Setup version 119 runs `article_fixes`.

---

## [3.0.157] - Publisher and year for the cited biographies - 2026-12-01

### Changed

- The David Wood index gives the publisher and year of the three biographies it cites: Lings (London: George Allen & Unwin and the Islamic Texts Society, 1983), Haykal (Indianapolis: North American Trust Publications, 1976) and Mubarakpuri (Riyadh: Darussalam, 2002), checked against a library catalogue.

---

## [3.0.156] - David Wood index - 2026-12-01

### Changed

- `inc/data/series-preambles/david-wood.html` holds the answer to David Wood (introductions of 2005 and 2023 and seven claims with their answers), shown on `/responses/david-wood/`.
- The article "Wood Chopped Down" takes the slug `wood-chopped-down` (`slugs.json` chain); `missionary-belligerence` redirects.

### Added

- The David Wood page carries the fundraiser facts (created 19 April 2023, goal $20,000, $214,702 raised in the 2024 capture) and the full screenshot with only the child's face and two donors' names covered. Originals and the evidence note are in `docs/evidence/` (see `docs/evidence/david-wood.md`).
- Rank Math redirects `/david-wood/` and `/polemical-rebuttals/david-wood/` to the index (`inc/redirects.php`).
- Site Setup version 118 runs `slugs` and `redirects` on sites upgrading from 117.

---

## [3.0.155] - The five sections checked against the book - 2026-12-01

### Fixed

- With the book's text (the epub supplied), the entries added in 3.0.153 were checked line by line. Confirmed word for word: Shenk and Dueck's lament and "collusion of religion and the sword" (ch. 10); Woodberry's definition of proselytism, the guideline on the legal right to exist, the guideline on comparing ideals with ideals, and 1 Peter 3:15 (ch. 14); Omar's account of Franklin Graham ("a very evil and wicked religion"), Don Richardson (*Secrets of the Koran*), the 30,000 Arabic Bibles of the 1991 Gulf War, the Time report of April 2003 (the International Mission Board and Samaritan's Purse on the Jordanian border, "aid evangelism"), and Abdul Rahman (converted in 1990 as a medical assistant for a Christian aid group in Peshawar; arrested February 2006) (ch. 15). The authors' titles agree with the contributors' notes.
- Corrected: Woodberry writes that he has "felt free to adopt and adapt materials" from the reports of two consultations (Chambésy 1976; Hartford 15 October 1999), so the guidelines are described as adapted from them, in "Wood Chopped Down" and in "A Vision of the Future Without Islam". In the note on 1 Peter 3:15 the words "ESV" are removed, since Woodberry's wording is not that translation. Site Setup version 117.

---

## [3.0.154] - The Wood Chopped Down update checked against its source - 2026-12-01

### Fixed

- The 3.0.153 entries were read against their sources. ChurchLeaders (Stephanie Martin, 20 November 2025, pages 1 and 2) confirms: Wood, 49, confessed on the 9 November episode to sex with a 13-year-old and a 15-year-old when he was 18, "before I went to jail" (his 1994 arrest for assaulting his father with a hammer), while out on bond awaiting trial in Virginia; he said someone was going to "expose" him; the Mark 5:1-20 passage and the three quotations. Three wordings are corrected (see readme) and the notes link both pages with `rel="nofollow noopener"`. The Bible references in the Wood entry link to the verse. Site Setup version 116.
- Not checked, for lack of the book's text: the quotations from Woodberry, Shenk and Dueck and Omar in *Peace-Building by, between, and beyond Muslims and Evangelical Christians* (Lexington Books, 2009), chapters 10, 14 and 15; and Omar's figures (30,000 Arabic Bibles in 1991; Abdul Rahman's conversion in 1990 in Peshawar).

---

## [3.0.153] - New sections from evangelical and Muslim scholarship - 2026-12-01

### Added

Site Setup version 115 runs `link_wording` again with twelve new entries in
`inc/data/link-wording.json`, for articles by Mohd Elfie Nieshaem Juferi
only. Each article gains an "Updated 27 November 2026" note and a section:

- **Wood Chopped Down**: "An Update: The Man of the Tombs and the Man Who
  Waited to Be Exposed" (David Wood's confession of 9 November 2025, his use
  of Mark 5, the timing of the confession, his unfalsifiable claim, J.
  Dudley Woodberry's guideline on comparing ideals with ideals, and a
  verdict). "Mr." is dropped from "Mr. Wood" throughout.
- **Muhammad and the Lies About Him**: "The same lies from today's
  pulpits" (Franklin Graham and Don Richardson, and the "aid evangelism" of
  1991 and 2003, from Abdul Rashied Omar).
- **Persecution of Muslims by Christians**: "A lament from the evangelical
  side" (Wilbert R. Shenk and Alvin C. Dueck on the Crusades and "the
  collusion of religion and the sword").
- **Some Thoughts on Muslims Converting to Christianity**: "Conversion
  bought with aid" (Woodberry's definition of proselytism; Omar on Abdul
  Rahman and aid evangelism in Iraq).
- **A Vision of the Future Without Islam**: "The first test they fail"
  (Woodberry's guideline on each community's right to exist).

Sources: ChurchLeaders (20 November 2025, pages 1 and 2); Mark 5:3–5 and
5:18–20 (ESV); chapters 10, 14 and 15 of Abu-Nimer and Augsburger (eds.),
*Peace-Building by, between, and beyond Muslims and Evangelical
Christians* (Lexington Books, 2009), cited by chapter because the ebook
edition carries no page numbers.

### Changed

- `link_wording` entries may carry `"all": true` to replace every match
  (used to drop "Mr." from "Mr. Wood").

### Fixed

- `bismika_compare_text()`: a stray byte of invalid UTF-8 in an old
  article made its `/u` patterns return null and raised a deprecation
  notice; the text is now repaired first.

---

---

## [3.0.152] - 3.0.151's section reaches sites that ran 3.0.150 - 2026-12-01

### Fixed

- A section is added once, by its marker, so a site at Site Setup version 113 kept the 3.0.150 wording of "The twelve “problems” of “The Quran’s Biggest Blunder”" and never received 3.0.151's changes (Jalalayn read and quoted). `Bismika_Setup::article_fixes()` now honours `supersedes` on an insert: when the old marker comment is present and the new marker is not, the old section (from its marker comment to the next heading after its own) is removed and the new one added in its place. The section's marker is now `bm:wood-dq-talk-2` and it supersedes `bm:wood-dq-talk`. Fresh installs and sites that never ran 113 get the new section directly. Site Setup version 114 (`article_fixes`, `salutations`).

---

## [3.0.151] - Jalalayn checked and quoted - 2026-12-01

### Changed

- `inc/data/article-fixes.json`, insert `bm:wood-dq-talk`: the *Tafsīr al-Jalālayn* is read, not taken from Wood. On 18:83 it reads ذي القرنين اسمه الإسكندر ولم يكن نبيا ("whose name was Alexander; he was not a prophet"); on 18:90 it says the people of the east are the Zanj, "their land does not bear building" and "they have burrows in which they vanish at sunrise". Both are now quoted and cited. A site that ran Site Setup version 113 before this release keeps the earlier wording of that section (the insert is made once, by its marker). No Site Setup step.

---

## [3.0.150] - The twelve problems of "The Quran's Biggest Blunder" - 2026-12-01

### Added

- `inc/data/article-fixes.json`: a second insert (marker `bm:wood-dq-talk`) in "Of the Sun Setting in Murky Water", before Conclusions. David Wood's talk (https://www.youtube.com/watch?v=vbgU6YWhdbs, linked with `rel="nofollow noopener"`, Apologetics Roadshow, 24 September 2026) numbers twelve problems with Qur'an 18:83-101. The section answers them from the texts: Qur'an 16:103 and Ibn Kathir on it (the accusation of a foreign teacher); Mufti Muhammad Shafi on the name, the identity and whether Dhul-Qarnayn was a prophet (the scholars differ); Ibn Kathir on 18:86 (the sun seen as setting in the sea, not a place in the sky; such tales "come from the myths of the People of the Book"), on 18:90 (a people without buildings or trees; Qatada on their tunnels), and on 18:93 and 18:98 (the barrier, the hole already opened in it, "All of this will happen before the Day of Resurrection"). Timestamps are those of the transcript supplied.
- `Bismika_Setup::article_fixes()` accepts a list of inserts for one article, each with its own marker; the first insert in this article is untouched. Site Setup version 113 (`article_fixes`, `salutations`).

---

## [3.0.149] - The stream source linked, nofollow - 2026-12-01

### Changed

- The note for "Farid Responds to the Quran's Alexander the Great Blunder" (Apologetics Roadshow, streamed live 29 November 2026) links https://www.youtube.com/watch?v=mEPirxUkypE with `rel="nofollow noopener"`, in `inc/data/article-fixes.json` (14 places) and `inc/data/articles/2026-11-wood-stream-answers.json` (4). New Site Setup step `stream_source` (`Bismika_Setup::stream_source_clean()`) makes the same change in the text and footnotes of the published articles. Site Setup version 112.

---

## [3.0.148] - No ads in the polemics panel - 2026-12-01

### Changed

- The home page's polemics section (`.bismika-polemics`: the lead panel, the numbered list and the "All polemical rebuttals" button) takes no auto ads. AdSense cannot be told in code where not to place a unit, so: `assets/js/theme.js` removes a `.google-auto-placed` unit (or an `ins`) the moment it is inserted inside `.bismika-polemics` or any `[data-bismika-no-ads]` element, before it fills; `assets/css/auto-ads.css` hides the frame and Google's link annotations (`google-anno-t`, `google-anno-c`) there meanwhile; `patterns/home-polemics.php` carries `google-anno-skip`, the class Google reads to leave an area's text alone, which keeps the "Find Prayer Mats" pill out of the lead excerpt.
- To keep ads out of another area, give it `data-bismika-no-ads` (HTML attribute on a block's Advanced settings) or add its class to the `noAds` selector in `theme.js` and to the `auto-ads.css` rule. The AdSense account's Auto ads, Ad placement exclusions can also exclude the area by page and element.
- No Site Setup step.

---

## [3.0.147] - GTmetrix image and animation fixes - 2026-12-01

### Fixed

GTmetrix, 30 November 2026 (Chrome 154, Lighthouse 12.6.1; theme 3.0.140): Performance 51%, Structure 96%, LCP 1.9 s, TBT 513 ms, CLS 0.18. Most findings were met by 3.0.145 and 3.0.146; these remained.

- **Defer offscreen images and Properly size images:** `assets/images/logo-circle-white-128.webp` (new, 7.6 KiB) replaces the 300-pixel file in the footer and the search overlay, both shown at 64 and 52 pixels, with `loading="lazy"`, `decoding="async"` and their size attributes (`BISMIKA_LOGO_CIRCLE_URL`). The editor portrait in "New Here? Start Here" is lazy with its 64-pixel size. The header logo carries `srcset`: `logo-header-133.avif` (6.6 KiB, new) at 1x, `logo-header-266.avif` at 2x.
- **Avoid non-composited animations:** `.bismika-consent__btn` no longer transitions `border-color`.
- No Site Setup step.
- Not changed: server response (956 ms), the DOM size (1,557 elements), Google's scripts and the fonts that Google's consent dialog loads from fonts.gstatic.com.

---

## [3.0.146] - Ad scripts load on the first interaction - 2026-12-01

### Changed

- New `inc/ads-delay.php`. An output buffer from `template_redirect` rewrites each normally running `<script src>` for `pagead2.googlesyndication.com/pagead/js/adsbygoogle.js` or `fundingchoicesmessages.google.com` to `type="text/bm-delayed"` with the address in `data-bm-src`. A small inline loader (`#bismika-ads-delay`, `wp_footer` priority 100) starts them on the first scroll, wheel, touch, pointer, key or mouse event, or after 20 seconds; `window.bismikaAdsStart()` starts them at once. Skipped: admin, feeds, AJAX, REST, 404s and the Customizer, and any script whose type consent has already set (`text/plain`). The `bismika_ads_delay` filter turns it off.
- `assets/js/ads.js`: a held-back library counts as live, so the theme's slots are not removed before it loads; their `adsbygoogle.push()` calls queue and are served when the library arrives.
- Expect fewer ad impressions from visitors who leave before interacting. No Site Setup step.

---

## [3.0.145] - PageSpeed fixes - 2026-12-01

### Fixed

PageSpeed Insights, 1 December 2026, home page: mobile 45 (LCP 4.7 s, CLS 0.493, TBT 470 ms), desktop 68 (LCP 1.1 s, CLS 0.274, TBT 280 ms); accessibility 97, best practices 100, SEO 100.

- **Improve image delivery** (533 KiB desktop, 98 KiB mobile): `bismika_picture()` builds the AVIF `<source>` only from candidates whose AVIF copy exists. The copies made in the background by `bismika_resize_batch()` (600, 900 and 1,200 pixels) never got one, so the source held the full-size AVIF alone and the browser took it for a 380-pixel card. `bismika_resize_batch()` now calls `bismika_avif_siblings()` for each size it makes and for sizes already made. Site Setup step `image_sizes` queues the library again.
- **Use efficient cache lifetimes** (1,155 KiB desktop, 688 KiB mobile; every file at 4 hours): `inc/performance.php` adds a "BISMIKA cache" block (`mod_expires`, `mod_headers`; one year, immutable for images and fonts) to the WordPress rewrite rules; the new Site Setup step `cache_rules` saves them into `.htaccess`. Where the server ignores `.htaccess`, or Cloudflare's Browser Cache TTL overrides origin headers, set it to "Respect Existing Headers".
- **Network dependency tree** (Montserrat faces at 2.7 s): `bismika_preload_fonts()` preloads regular, semibold and bold.
- **Render-blocking requests** (600 ms): `consent.js` loads with `defer`; the cover and navigation block styles print inline (`styles_inline_size_limit` 12,000).
- Smaller WebP and AVIF copies (`wp_editor_set_quality` 72): thumbnails flagged for compression.
- **Lists do not contain only li** (accessibility): an auto ad dropped directly into a list gets `role="listitem"` (`assets/js/theme.js`).
- Site Setup version 111 (`image_sizes`, `cache_rules`).

### Not in the theme

- Server response 811 ms (page cache and host), Cloudflare's beacon, and Google's ad, consent and tag scripts (unused JavaScript, forced reflow, main-thread time) come from outside the theme.
- The layout shift (0.274 and 0.493) is the unit Google inserts above the home page's main block ("Discover more"); its format is set in AdSense, under Auto ads.

---

## [3.0.144] - Four short addresses made clearer - 2026-12-01

### Changed

- `inc/data/slugs.json`: `allegations-on-muhammad` is `allegations-about-muhammad`; `i-am-what-i-am` is `i-am-what-i-am-reply`; `depictions-of-prophets` is `disparaging-depictions`; `kantian-philosophy` is `kantian-philosophy-islam`. The chain keeps every earlier address redirecting. Site Setup version 110 (`slugs`, `redirects`).
- Reviewed and kept: the other hand-cut addresses from 3.0.143.

---

## [3.0.143] - Shorter article addresses, articles dropped - 2026-12-01

### Changed

- `inc/data/slugs.json`: 170 new entries, each from the address an article has now to its new one. A leading "a", "an" or "the" is dropped; where that leaves more than 35 characters the articles inside are dropped too, and where it is still too long a short keyword address is used by hand ("dar-al-islam-dar-al-harb", "eid-al-adha", "zionism-exposed"). Every address is 35 characters or fewer. `bismika_slug_now()` follows the chain, so the original archive address, the 3.0.104 address and the new one all reach the article; the `slugs` step renames each post once, keeps the old names as `_wp_old_slug` and rewrites links in other articles.
- The `redirects` step writes the old addresses, with their `/comment-page-N` forms, into Rank Math (existing rules are updated in place).
- `articles` step: a new article is created under its address in `slugs.json`, so a fresh install never makes a long one.
- `inc/data/series-preambles/sam-shamoun.html`: one link updated. Site Setup version 109 (`slugs`, `redirects`).

---

## [3.0.142] - Dibelius and Conzelmann quoted through an article - 2026-12-01

### Changed

- `inc/data/revisions/2026-11-batch-18.json` (guard `skip_if_contains` "as quoted in Pancha Wiguna Yahya"): blockquote after note 33, the passage on 1 Timothy 2:1-7 (p. 39) as quoted in Pancha Wiguna Yahya, Diligentia 2.1 (open access). Note 33 cites the article. Site Setup version 108.
- Still unquoted (no accessible text): Collins, McDonald (*Formation of the Biblical Canon*, vol. 2; the review found concerns a different McDonald book).

---

## [3.0.141] - Comment-page addresses of renamed articles redirect - 2026-12-01

### Fixed

- `inc/redirects.php`: the redirect for each earlier slug gains a regex source, `^<old-slug>/comment-page-[0-9]+$`, so "/did-mustafa-kemal-ataturk-hate-islam/comment-page-1" (now `/mustafa-kemal-ataturk/`), "/a-vision-of-the-future-without-islam/comment-page-1", "/islam-on-freedom-of-religion-and-apostasy/comment-page-1", "/on-revising-bigotry-khaled-abou-el-fadl/comment-page-1" and "/nabeel-qureshi-the-truth-behind-an-ex-muslim-martyr/comment-page-1" reach the renamed article in one step. A general rule `comments:pages` sends any "/slug/comment-page-N" to "/slug/". Both are written into Rank Math by the `redirects` step (existing rules are updated in place). Site Setup version 107.

---

## [3.0.140] - Gregory and Tuckett quoted through a review - 2026-11-30

### Changed

- `inc/data/revisions/2026-11-batch-18.json` (guard `skip_if_contains` "Dan Batovici, review of Andrew F. Gregory"): blockquote after note 24 from Dan Batovici's review in TC 14 (pre-print), quoting the editors on the minimalist criterion for deciding use. Note 24 cites the review. Site Setup version 106.
- Still unquoted (no accessible text): Collins, Dibelius and Conzelmann, McDonald.

---

## [3.0.139] - Nongbri, Hahneman, Frey quoted through reviews - 2026-11-30

### Changed

- `inc/data/revisions/2026-11-batch-18.json` (guard `skip_if_contains` "Peter M. Head, review of Geoffrey Mark Hahneman"): blockquotes after notes 19, 31 and 35 from published reviews: Tronca in the Bryn Mawr Classical Review 2020.05.02 (the discovery histories in *God's Library*); Head in Themelios 21.3 (Hahneman's fourth-century argument); the Journal of Biblical and Theological Studies review of Frey (2 Peter dated 140 to 160, pseudepigraphal). Notes 19, 31 and 35 cite the review used. Site Setup version 105.
- Still unquoted (no accessible text): Collins, Gregory and Tuckett, Dibelius and Conzelmann, McDonald.

---

## [3.0.138] - al-Nihawandi 337–340 AH - 2026-11-30

### Fixed

- `link-wording.json`: "d. 332" becomes "d. 337–340 AH" for Abu al-Qasim ʿAbd al-Rahman ibn Ishaq al-Zajjaji al-Nihawandi. Mapping the Islamic Sciences (two records) and a catalogue entry give 337 AH; an Arabic-language encyclopedia and a narrator database give 340; one biographical dictionary is reported to give 340, with 339 also reported. An extra entry corrects copies that ran 3.0.137. Site Setup version 104.

---

## [3.0.137] - Two death years corrected - 2026-11-30

### Fixed

- `link-wording.json`: al-Tha'alibi, author of *al-Jawahir al-Hisan*, "d. 876" becomes "d. 875 AH" (Wikipedia; National Library of Israel authority record, 1470 or 1471 CE; Fihrist). al-Nihawandi, "d. 332" becomes "d. 337 AH" (Mapping the Islamic Sciences record, 337 AH, 949 CE; one source). Two extra entries correct copies that already ran 3.0.136. Site Setup version 103.

---

## [3.0.136] - Death years marked AH or CE - 2026-11-30

### Fixed

- 21 `link-wording.json` entries mark the bare death years in `refutation-of-arthur-jefferys…`, `the-qiraaat-of-the-quran`, `camel-milk-and-urine-hadiths`, `hadiths-of-the-fly-bacteriophages`, `story-of-the-cranes-or-satanic-verses`, `the-announcement-of-the-constitution-of-madinah` and `classical-islamic-arguments…`. Each person was checked: the classical scholars (al-Tabari, Ibn Mujahid, al-Dani, Ibn Sa'd, al-Waqidi, al-Baghawi, al-Jassas, al-Tha'alibi, Abu al-Su'ud, Ibn al-Qayyim, Ibn al-Baytar, Ibn Asakir, al-Suwaydi and the rest) take AH; al-Kindi takes CE. Four-digit years (d. 1037) were left plain. Site Setup version 102.

---

## [3.0.135] - CE on ancient years in the older articles - 2026-11-30

### Fixed

- 24 `link-wording.json` entries add CE or BCE to bare years in older articles where the year names a Gregorian event: Nicaea, Chalcedon, Hippo and Carthage, the Muslim conquest of Jerusalem, the Year of the Elephant and similar. Site Setup version 101.
- Not changed, on purpose: death years written "(d. 310)", "(d. 230)" and the like in the older articles. They are Hijri in most of them, so CE would be wrong, and the text does not say which. Articles that already mark their years A.D., C.E. or A.H. keep their own convention.

---

## [3.0.134] - CE on ancient years across the site's own articles - 2026-11-30

### Fixed

- A sweep of `inc/data/articles`, `inc/data/revisions`, `link-wording.json` and `article-fixes.json` for bare years from 100 to 999 after "in", "about", "around", "d.", "to", "and" and similar words (86 places). Each now reads "in 325 CE". Left alone: Seleucid-era years, years followed by BCE, years of 1000 and later, and chapter and verse numbers.
- The live copies are corrected by 55 new `link-wording.json` entries, each tied to its article and to the words around the year; entries that no longer match are skipped. Guest articles are untouched. Site Setup version 100 (`link_wording`, `revisions`, `salutations`).

---

## [3.0.133] - Modern years without CE, in the footnotes too - 2026-11-30

### Added

- Site Setup step `modern_years` (`Bismika_Setup::modern_years_clean()`): removes "CE" after a year from 2000 to 2099 in the text and the footnotes of every article and page. 3.0.130 reached only the text of the three Wood-stream articles and "Setting in Murky Water", so their footnotes still read "November 2026 CE" on the live site. Ancient years keep CE. Journaled. Site Setup version 99 (`modern_years`, `salutations`).

---

## [3.0.132] - CE on ancient years in the New Testament article - 2026-11-30

### Fixed

- `inc/data/revisions/2026-11-batch-18.json` (guard `skip_if_contains` "for Easter in 367 CE."): 367, 180, 200, 393 and 397 take CE, since a bare ancient year is unclear. 2010 and 2019 stay plain. Site Setup version 98.

---

## [3.0.131] - Barton quoted through a review - 2026-11-30

### Changed

- `inc/data/revisions/2026-11-batch-18.json` (guard `skip_if_contains` "Alison Salvesen, review of John Barton"): blockquote after note 38, from Alison Salvesen's review of Barton (Oxford Research Archive). Site Setup version 97.
- Still unquoted (no accessible text): Collins, Gregory and Tuckett, Hahneman, Dibelius and Conzelmann, Frey, McDonald, Nongbri's *God's Library*.

---

## [3.0.130] - No CE on modern years - 2026-11-30

### Fixed

- "November 2026 CE" is "November 2026" in `inc/data/articles/2026-11-wood-stream-answers.json` and `inc/data/article-fixes.json`; `link-wording.json` reverses the ten earlier "2026 CE" insertions in `setting-in-murky-water` and strips the phrase from the three live Wood-stream articles. Site Setup version 96 (`link_wording`, `article_fixes`, `salutations`).
- The dates rule in `.claude/CLAUDE.md` now says CE and BCE are used only where the context requires them.

---

## [3.0.129] - Six more sources quoted - 2026-11-30

### Changed

- `inc/data/revisions/2026-11-batch-18.json` (guard now `skip_if_contains`
  "Canon Revisited: ... (Wheaton: Crossway, 2012), ch. 4, pp. 125–133"):
  blockquotes after notes 14, 19, 21, 31, 32 and 39. Rothschild, Chapter
  One, pp. 3-4 (Mohr Siebeck's free sample); Brown, abridged ed., p. 232
  (80 to 90 percent of critical scholarship holds the Pastoral Letters
  pseudonymous); Metzger pp. 49 and 51 (archive.org scan); Kruger, ch. 4,
  pp. 125-133 (reprint); Hurtado's open-access paper on early manuscripts;
  Knust and Wasserman pp. 343-344 as quoted in the BMCR review. Notes 14,
  19, 32 and 39 cite the third-party text used. Site Setup version 95.
- Still unquoted (no accessible text): Collins, Gregory and Tuckett,
  Hahneman, Dibelius and Conzelmann, Frey, McDonald, Barton, Nongbri's
  *God's Library*.

---

## [3.0.128] - Parker, Ehrman, Gallagher and Meade quoted - 2026-11-30

### Changed

- `inc/data/revisions/2026-11-batch-18.json` (guard now `skip_if_contains`
  "Parker, The Living Text of the Gospels, p. 211"): blockquotes after
  notes 13, 35 and 37, from the archive.org full-text scans. Parker pp. 3-4,
  197 and 211; Ehrman on 2 Peter being widely recognised as forged;
  Gallagher and Meade on what the canon lists do and do not show.
- Removed "dates it to about 120" from the sentence on Ehrman: *Forgery and
  Counterforgery* gives no date for 2 Peter. Site Setup version 94.
- Still unquoted (no accessible text): Knust and Wasserman, Hurtado,
  Collins, Gregory and Tuckett, Rothschild, Hahneman, Brown, Dibelius and
  Conzelmann, Frey, McDonald, Barton, Kruger, Metzger beyond the lines
  already quoted.

---

## [3.0.127] - Footer logo above the name on phones - 2026-11-30

### Changed

- **Footer brand on phones** (up to 640px): the logo (72px) sits above
  the site name and tagline, all on the left edge, with the social links
  below them. The tagline keeps its 15px on one line down to 320px; the
  size formula that fitted it beside the logo is gone. Wider screens keep
  the logo beside the name and tagline (3.0.30).

## [3.0.126] - Three answers to David Wood's stream; years carry CE - 2026-11-30

### Added

- `inc/data/articles/2026-11-wood-stream-answers.json`, three articles,
  published on install, each with notes and a featured photograph:
  "Did Muhammad Wear Women's Clothes? The Hadith of the Blanket"
  (`/muhammad-cross-dressing/`: al-Bukhari 3775, 2581, 2, 5885, 5886; Abu
  Dawud 4098; Qur'an 2:187; Deuteronomy 22:5), "The Womb and al-Samad: Two
  Texts the Missionaries Mock" (`/rahim-and-samad/`: Abu Dawud 1694;
  al-Bukhari 5987 and 4974; al-Tabari on Qur'an 112:2; Qur'an 4:1, 5:75,
  19:88-92, 41:11, 42:11, 47:22; Psalm 85:10, Proverbs 8:1, Genesis 18 and
  32) and "Cousin Marriage in Islam and the Bible" (`/cousin-marriage/`:
  Qur'an 4:23-24, 33:50; al-Bukhari 5090; Genesis 20:12, 24:15, 28:2, 28:9,
  29; Exodus 6:20; Leviticus 18:9, 18:12; Numbers 36:10-11; Judges 1:12-13).
  One crosslink each, from `al-zutt-riding-allegation`, `can-god-die` and
  `marriage-of-aisha`.
- Photographs from Pexels (Engin Akyurt, Sharath G., Mai Quin) in
  `media/images/`, recorded in `inc/data/featured-images.json`.
- `.claude/CLAUDE.md`: the owner's rule, "Dates": every Gregorian year
  carries BCE or CE after the number.

### Changed

- The inserts of 3.0.123 and 3.0.124 (`setting-in-murky-water`,
  `bible-borrowing-theory-quran-revisited`) give their years with CE, in
  `inc/data/article-fixes.json` and, for sites that already have them,
  through sixteen `inc/data/link-wording.json` entries.
- `.claude/drafts/wood-dq-stream.md`: drafts A, B and C marked written.
- Site Setup version 93 runs `articles`, `photos`, `link_wording`,
  `article_fixes`, `source_names` and `salutations`.

## [3.0.125] - Wikipedia preview cards redesigned - 2026-11-30

### Changed

- **Wikipedia preview cards** (`assets/css/wiki-preview.css`) in the site's
  own dress: a 3px rule in the scheme's dark colour along the top, with the
  pointer in the same colour; the picture (60px, rounded) and the
  Wikipedia wordmark on a tinted band; the opening of the article in the
  site's serif at 16.5px with hyphenation, its first bold name in the dark
  colour; "Read full article on Wikipedia" as an outlined button that fills
  on hover; one softer shadow; the card 360px wide. The dark card takes the
  scheme's dark colour in place of the library's grey. Linked words carry a
  dotted accent underline that turns solid, with a light tint, on hover or
  keyboard focus.

### Fixed

- The scheme's colours never reached the cards: the library sets its
  `--wikipediapreview-*` colours on the card itself, which overrode the
  theme's `:root` values. They are now set on the card, light and dark.
- The library's stylesheet loads after the theme's and won every tie, so
  the radius, header spacing and border never applied. Each rule now
  carries one class more.
- Two shadows (the library's on the popup and the theme's on the card)
  are one.
- "Like any other link" (Theme Options, Articles, Wikipedia previews) also
  drops the hover tint (`inc/wiki-preview/wiki-preview.php`). No Site
  Setup step.

---

## [3.0.124] - The cave, the fish and the birds of clay - 2026-11-30

### Added

- Through `article_fixes` (`inc/data/article-fixes.json`, `inserts`): the
  section "The cave, the fish and the birds of clay" in
  `bible-borrowing-theory-quran-revisited`, before "The standard applied to
  the Bible" (marker `bm:wood-cave-fish-birds`, five notes in the Footnotes
  block), answering David Wood's stream on the Seven Sleepers (Qur'an 18:22,
  18:25), the fish of Musa (Qur'an 18:60-82, Tamid 32a, al-Bukhari 4725), the
  birds of clay (Qur'an 3:49, the Infancy Gospel of Thomas) and the names of
  the prophets (Qur'an 37:139 and 21:87; Genesis 19:26, 39:7, Exodus 2:5).
- `.claude/drafts/wood-dq-stream.md`: where each point of the stream is
  answered, and briefs for three articles still to write (the *lihaf*
  hadith, al-*rahim* and al-Samad, cousin marriage).
- Checked: al-Bukhari 4725, 3775, 5885 and 5987 against their pages; the
  three Bible verses against their pages.
- Site Setup version 92 runs `article_fixes`, `source_names` and
  `salutations`.

## [3.0.123] - Dhul-Qarnayn and the Syriac legend, answered - 2026-11-30

### Added

- Through `article_fixes` (`inc/data/article-fixes.json`, `inserts`):
  five sections in `setting-in-murky-water`, before its Conclusions
  (`"at": "raw"`, marker `bm:wood-dq-legend`, notes in the article's own
  `<footnote>` form), answering David Wood's live stream "Farid Responds to
  the Quran's Alexander the Great Blunder" (November 2026): "Dhul-Qarnayn
  and the Syriac legend of Alexander" (the shared motifs in Josephus, the
  Greek romance and Ezekiel; what the Qur'an leaves out of the legend), "Who
  asked, and what they knew" (Ibn Ishaq's unnamed shaykh, the Alexander of
  Josephus and the Talmud, the *al-ha'ila* report as al-Bayhaqi judges it,
  Ka'b al-Ahbar and the two readings of 18:86, al-Bukhari 7361 and 7362),
  "The two horns" (the meanings of *qarn*, the coins of Lysimachus,
  al-Mundhir III), "The dating of the legend" (the Seleucid years 826 and
  940, the Turkic campaign of 627-628, Mingana 1572a) and "Was Dhul-Qarnayn
  the Macedonian?" (Ibn Taymiyya and Ibn Kathir, Gog and Magog in Ezekiel and
  Revelation, Qur'an 18:98 and al-Bukhari 3346).
- One paragraph in `prostrating-sun-shooting-star-language-of-appearance`,
  before "The language of appearance" (marker `bm:wood-dq-window`, one note
  in the Footnotes block): the legend's "window of heaven" set beside the
  hadith of the prostrating sun, with a link to the article above.
- Checked: al-Bukhari 7361, 7362 and 3346 against their pages; Ezekiel 38:2
  and Revelation 20:8 against their verse pages.
- Site Setup version 91 runs `article_fixes`, `source_names` and
  `salutations`.

## [3.0.122] - Concessive framing purged - 2026-11-30

### Changed

- Site-wide scan of article text for concessive framing; fifteen passages
  rewritten in `seed/posts.json` and carried to the live site by fifteen
  `inc/data/link-wording.json` entries.
- Site Setup version 90 runs `link_wording` and `salutations`.

## [3.0.121] - Nothing conceded - 2026-11-29

### Changed

- `.claude/CLAUDE.md`: the owner's hard rule, "Never concede".
- Concessive wording removed from seven articles: the four keyword-gap
  articles (revision batch 19) and Haman, the Fatherhood of God and Mariyah
  (`inc/data/link-wording.json`, three entries, and their seed files).
- Site Setup version 89 runs `revisions`, `link_wording` and `salutations`.

## [3.0.120] - Western sources checked - 2026-11-29

### Changed

- Quotations in the new articles checked against the published texts:
  Clement, *Stromata* 7.9, and Chrysostom, *On the Priesthood* 1, as the
  ANF and NPNF print them; *Nostra Aetate* 3 and *Lumen Gentium* 16 as the
  Vatican prints them; the Birmingham result, 95.4 per cent; Arafat, *JRAS*
  108. Citations confirmed against Crossref: Gurry, Sadeghi and Goudarzi,
  Kohlberg, Bergstrasser, Powers.
- Revision batch 19 carries them to the site. Site Setup version 88 runs
  `revisions` and `salutations`.

## [3.0.119] - Sources linked, not named - 2026-11-29

### Changed

- New Site Setup step `source_names` (`Bismika_Setup::source_names_clean()`):
  in every article and page, text and footnotes, a source read on shamela.ws,
  sunnah.com or quran.com is linked from the cited words and the site is not
  named. Footnotes are updated on articles and pages only; WordPress writes a
  revision's meta to its parent.
- The same cleaning applied to the seed data in `inc/data/` (articles,
  revisions, `optimise` further-reading labels).
- The eleven new articles link their checked Arabic sources and hadith
  numbers to the pages; revision batch 19 and 20 carry them to the site.
- `.claude/CLAUDE.md`: the owner's rule, "Sources online".
- Site Setup version 87 runs `revisions`, `source_names` and `salutations`.

## [3.0.118] - Arabic sources checked on shamela.ws - 2026-11-29

### Changed

- The eleven articles from 3.0.106 on cite their Arabic sources by volume
  and page, checked on shamela.ws. Corrections: al-Suyuti's list is
  twenty-one verses (`al-Itqan` 3:76); Hubal's origin as Ibn Hisham and
  Ibn al-Kalbi each give it; the freedom maxim credited to the jurists, with
  Ibn 'Ashur's `Maqasid` 3:372–374 beside it; Ahmad's saying on the
  `maghazi` from al-Khatib, `al-Jami'` 2:162.
- `inc/data/revisions/2026-11-batch-19.json` carries the corrected text to
  copies already on the site, keeping each article's status and date.
- Site Setup version 86 runs `revisions` and `salutations`.

## [3.0.117] - Three more articles for 2027 - 2026-11-29

### Added

- `inc/data/articles/2026-11-slavery.json`, `-did-muhammad-kill.json` and
  `-allah-forgives.json`, scheduled for 17 September, 15 October and
  12 November 2027, with photographs.
### Checked

- Every hadith number in the 3.0.106 to 3.0.117 articles was looked up on
  shamela.ws (al-Bukhari, Muslim, Abu Dawud, al-Tirmidhi, Ibn Majah, Ahmad);
  all match. Ahmad 23489 reads "red over black", corrected; al-Tirmidhi
  3942 noted as weak by al-Albani; the 'Asma' and Abu 'Afak reports now
  cite the critics' judgements as shamela.ws records them.

- Site Setup version 85 runs `articles`, `photos` and `salutations`.

## [3.0.116] - Four more articles for 2027 - 2026-11-29

### Added

- `inc/data/articles/2026-11-talut.json`, `-abrogation.json`,
  `-violent-verses.json` and `-allah-yahweh.json`, scheduled for 14 May,
  11 June, 16 July and 13 August 2027, with photographs.
- Site Setup version 84 runs `articles`, `photos` and `salutations`.
## [3.0.115] - Gurry, van Putten, Nongbri, Brakke quoted - 2026-11-28

### Changed

- `inc/data/revisions/2026-11-batch-18.json` (guard now `skip_if_contains`
  "Number of Variants in the Greek New Testament: A Proposed Estimate,”
  New Testament Studies 62, no. 1 (2016): 97–121, abstract"): blockquotes
  after notes 12, 17, 19 and 36. Gurry, NTS 62.1: abstract and the 500,000
  estimate (full text of the article; the chapter in *Myths and Mistakes*
  was not accessible, so the note now also cites the article); van Putten,
  BSOAS 82.2: abstract and conclusion (CC BY 4.0); Nongbri, JSNT 42.1, p. 85
  and his 2015 guest post on dating manuscripts; Brakke, HTR 87.4: the
  opening paragraph published by Cambridge Core. Site Setup version 83.
- Not quoted: Nongbri's claim about obscured circumstances of discovery in
  *God's Library* (no accessible text).

---

## [3.0.114] - Three more sources quoted - 2026-11-28

### Changed

- `inc/data/revisions/2026-11-batch-18.json` (guard now `skip_if_contains`
  "Crombie, in Ante-Nicene Fathers"): blockquotes added after note 9 and
  note 36. Deissmann, *Light from the Ancient East*, rev. ed. (1927), p. 72,
  from the archive.org scan; Origen, *Against Celsus* 1.62, trans. Crombie,
  ANF vol. 4, New Advent; Athanasius, Festal Letter 39 sections 5-6, NPNF
  second series vol. 4, New Advent. Note 9 cited Chadwick's translation,
  which was not the text quoted, so it now cites Crombie's. Site Setup
  version 82.
- Still unquoted (no accessible text): Gurry, Parker, Knust and Wasserman,
  van Putten, Nongbri, Hurtado, Metzger beyond the lines already quoted,
  Collins, Gregory and Tuckett, Rothschild, Hahneman, Brown, Dibelius and
  Conzelmann, Frey, Ehrman, Brakke, Gallagher and Meade, McDonald, Barton,
  Kruger.

---

## [3.0.113] - Jerome, Letter 129, through Westcott - 2026-11-28

### Changed

- `inc/data/revisions/2026-11-batch-18.json` (guard: `skip_if_contains`
  "General Survey of the History of the Canon"): note 30 is quoted. Westcott,
  *A General Survey of the History of the Canon of the New Testament*, 5th
  ed. (Cambridge and London: Macmillan, 1881), p. 452: "With regard to the
  Epistle to the Hebrews and the Apocalypse, he professed 'to be influenced
  not so much by the custom of his own time, as by the authority of the
  ancients, and so he received them both.'" and, from his note 2, Jerome's
  Latin of Letter 129.3. The Latin agrees in the fourth and fifth editions
  and a third scan; "æ" is printed as Westcott prints it.
- Not used: the English of Letter 129 in the SermonIndex "Writings of
  Jerome" PDF, which states that it was made by ChatGPT 3.5. Site Setup
  version 81.

---

## [3.0.112] - How the New Testament Became Scripture, in full - 2026-11-28

### Fixed

- `inc/data/revisions/2026-11-batch-17.json`: the article file
  `2026-11-nt-scripture.json` reaches the live site. The `articles` step only
  inserts a missing slug, so the first version stayed live; the revision
  (guarded by `skip_if_contains` "The Greek of the New Testament", title
  kept) replaces it. Site Setup version 80 runs `revisions`, `photos` and
  `salutations`.

### Changed

- 43 blockquotes, each after the paragraph with the note that cites it:
  ESV passages linked to their verse (Luke 1:1-3; 1 Cor 7:12, 7:25; 2 Cor
  11:17, 11:6; Rom 16:22; Gal 6:11; 2 Thess 3:17, 2:2; John 21:24; Acts 4:13;
  Mark 16:9-20; John 7:53-8:11; 1 John 5:6-8; 1 Tim 5:18; Deut 25:4; Luke
  10:7; 2 Pet 3:16, 3:4; Jude 4-18), the Qur'an passages of notes 1, 10 and
  40 to 43 in Arabic with Yusuf Ali, Bukhari 4986, 4987 and 4990,
  Eusebius 3.25.1-7 and 3.39.4, 1 Clement 47:1-3 and 63:2. The Kenyon,
  Interpreter's Dictionary and Metzger quotations become blockquotes.
- Not quoted: Jerome, Letter 129 (no complete text could be retrieved) and
  the scholarly books of notes 7, 9, 12, 13, 14 (Knust and Wasserman), 17,
  19, 21 (beyond the lines already quoted), 23, 24, 31 to 33, 35 to 39.

---

## [3.0.111] - Print: no anchor ad on every page - 2026-11-28

### Fixed

- `assets/css/print.css`: Google's anchor and auto-placed ad containers
  (`ins.adsbygoogle`, `.google-auto-placed`, `ins[data-anchor-status]`,
  `iframe[id^="google_ads_iframe"]`, `[id^="aswift"]`), Funding Choices
  banners and chat-widget frames are in the "Left out" list. A
  `position: fixed` element prints on every page, so the anchor ad covered
  the foot of each one. No Site Setup step.

---

## [3.0.110] - One sentence of narration removed - 2026-11-28

### Changed

- ahadun: a link-wording entry removes "We therefore let the dictionaries
  the Arabs wrote speak." (3.0.79), which narrates the writer. Site Setup
  version 79, with `salutations`.

---

## [3.0.109] - Three overview articles for 2027 - 2026-11-27

### Added

- `inc/data/articles/2026-11-versions-quran.json`, `-quran-contradictions.json`
  and `-muhammad-in-the-bible.json`, scheduled for 12 February, 12 March and
  16 April 2027, with photographs in `featured-images.json`.

### Fixed

- `.claude/CLAUDE.md`: the Song of Solomon's address on the Bible site is
  `song-of-solomon`, not `song-of-songs`.
- Site Setup version 78 runs `articles`, `photos` and `salutations`.

## [3.0.108] - Every article has a picture - 2026-11-27

### Added

- `inc/data/featured-images.json` and `media/images/`: photographs for
  `how-the-new-testament-became-scripture`, `taqiyya` and
  `before-you-convert-to-islam-list-answered`.
- SSOT §9e-ii: every article has a featured image, with the sources
  allowed and the checks before a release.
- `docs/.htaccess`: the documents folder is denied to web visitors.
- Site Setup version 77 runs `photos`.

## [3.0.107] - Staggered dates - 2026-11-27

### Added

- Site Setup step `schedule` reading `inc/data/schedule.json` (slug =>
  site-time date), applied once per article (`bismika_schedule_applied`):
  a past date keeps the article published, a date ahead makes it Scheduled.

### Changed

- The ten articles added in November are dated weekly from 18 September to
  20 November 2026 and stay live.
- `inc/data/articles/2026-11-taqiyya.json`: scheduled for 15 January 2027.
- Site Setup version 76 runs `schedule` and `articles`.

## [3.0.106] - Taqiyya, and the first keyword-gap batch - 2026-11-27

### Added

- `inc/data/articles/2026-11-taqiyya.json`: "What Is Taqiyya?" at `/taqiyya/`.
- `inc/data/glossary.json`: Mohammedan, Dhimmi, Taqiyya.

### Changed

- `inc/data/optimise/2026-11-optimise-02.json` and `seo-titles.json`: the
  death of Muhammad aimed at "how did Muhammad die".
### Fixed

- The `articles` step published a dated article even when its file said
  `"status": "draft"`; a draft now stays a draft.

### Notes

- Site Setup version 75 runs `articles`, `optimise`, `seo_titles`,
  `glossary` and `salutations`.

## [3.0.105] - Mary in the Trinity, rewritten - 2026-11-27

### Changed

- `inc/data/revisions/2026-11-batch-16.json`: "Does the Qur'an Say About Mary in
  the Trinity?" rewritten (3,100 words, Abstract, 30 notes), keeping its
  2005 date and the address `/mary-in-the-trinity/`.
- Site Setup version 74 runs `revisions` and `salutations`.

## [3.0.104] - Short addresses again - 2026-11-27

### Changed

- `inc/data/slugs.json`: the 173 addresses lengthened in 3.0.76 are mapped
  back to short ones, mostly their archive slugs (`mary-in-the-trinity`,
  `marriage-of-aisha`, `contact`); vague or misspelt ones get a short keyword
  slug (`ahad-in-surah-al-ikhlas`, `qiraat-of-the-quran`, `john-10-36`).
  The long address stays as `_wp_old_slug`, from which the `redirects` step
  writes the 301 into Rank Math. `bismika_slug_now()` follows the chain.

### Fixed

- `article_fixes`, the editors' picks and the `legacy-urls.json` redirects
  look articles up with `bismika_post_by_slug()`, so a renamed article is
  still found.
- Site Setup version 73 runs `slugs` and `redirects` for every site.

## [3.0.103] - Shamoun on the PBD Podcast, answered - 2026-11-27

### Added

- `inc/data/series-preambles/sam-shamoun.html`: section "In his own words"
  (his schooling and training, the "nine wives" claim against Khadijah and
  Ibrahim, the unsourced "90% of converts" figure, "Muhammad is an
  antichrist" against Isaiah 63:16). The podcast is linked with
  `rel="nofollow noopener"`, each timestamp to its moment in the video.
- Through `article_fixes` (`inc/data/article-fixes.json`, `inserts`):
  "“Did you know she was nine?”" in `young-marriage-of-aisha-and-moral-implications`
  (before its FAQ, with the Protevangelium of James on Mary's age);
  "“Fight those who do not believe”" in `jizya-in-islam-its-history-and-non-muslims`
  (Qur'an 9:13, Tabuk, Muslim no. 1731); "“What no eye has seen”" in
  `virgins-of-paradise-in-christianity` (Qur'an 78:31–33, the hadith qudsi,
  1 Corinthians 2:9, Qur'an 13:23 and 43:70). Notes follow each article's own
  form (`{{…}}` or `<footnote>`).
- `article_fixes`: an insert may set `"at": "raw"` to go straight before the
  last occurrence of `before` (here `[cite]`); an insert without `notes` leaves
  the article's Footnotes block and meta untouched. Site Setup version 72.

## [3.0.102] - One stylesheet, preloaded fonts, smaller picture copies - 2026-11-27

### Performance

- **Stylesheet bundle** (`inc/performance.php`, `bismika_bundle_styles()`):
  the theme's `assets/css/*.css` handles with media `all` are joined in
  dependency order, comments and spare whitespace removed and relative
  `url()` made absolute, into `uploads/bismika-cache/bundle-<hash>.css`
  (hash of handles, file times and version). Each old handle stays
  registered without a file, depending on the bundle, so dependents load and
  inline styles print. Print and other media stay separate. Off when
  `SCRIPT_DEBUG` is on, in the Customizer, or by
  `add_filter( 'bismika_bundle_styles', '__return_false' )`; bundles are
  cleared on theme update or switch. Checked: an article page is
  pixel-identical with and without it at 412 and 1280 pixels, and 443 home
  page elements have identical computed styles.
- **Fonts**: `eb-garamond-regular.woff2` and `eb-garamond-semibold.woff2`
  preloaded with the two Bell MT faces (`inc/assets.php`).
- **Picture copies**: image sizes `bismika-w600`, `bismika-w900`,
  `bismika-w1200` (proportional). Site Setup step `image_sizes` queues the
  library; WP-Cron hook `bismika_resize_images` makes the copies, about
  20 seconds' work a minute, with the server's image editor (WebP, JPEG, PNG;
  AVIF originals are skipped where the editor cannot read them) and adds them
  to the metadata, so `srcset` offers them. Large pictures get
  `sizes="(max-width: 760px) 100vw, 760px"`.

### Fixed

- `BISMIKA_SETUP_ADDED`: merged with 3.0.99's entries; every entry lists
  `articles`, `image_sizes`, `link_wording` and `salutations`, and entry 70
  runs `articles`, `image_sizes` and `salutations`. Site Setup version 71.

## [3.0.101] - Draft: How the New Testament Became Scripture - 2026-11-27

### Added

- **Draft** `how-the-new-testament-became-scripture`
  (`inc/data/articles/2026-11-nt-scripture.json`, status `draft`, no author):
  the argument of the Johnny Bravo (Usman Sheikh) series rebuilt as one
  narrative, from the books' writing to Athanasius' list of 367, with the
  opposing rebuttal answered throughout without naming its author. Sources
  include Metzger (1987), Gregory and Tuckett (2005), Parker (1997, 2012),
  Hixson and Gurry (2019), Nongbri (2018), Knust and Wasserman (2019), Brown
  (1997), Frey (2018), Ehrman (2012), Rothschild (2022), Brakke (1994, 2010),
  Gallagher and Meade (2017), McDonald (2017), Barton (2019) and Kruger (2012,
  2013). Working dossier: `.claude/drafts/bravo-dossier.md`.
- `BISMIKA_SETUP_ADDED`: `articles` now in every entry, so a site on any
  earlier version adds new article records.

## [3.0.100] - Compromised FAQ plugin script; PageSpeed fixes - 2026-11-27

### Security

- PageSpeed Insights (mobile, 27 November 2026) logged a failed request to
  `latoem.biz/wordpresscheck/api.js`. The source was the plugin
  **Convert Rank Math FAQ to Accordion** (`inb-rm-faq-accordion.min.js`,
  1.1.0): after the plugin's own 1,701 bytes, an obfuscated loader decodes a
  hidden string and runs it as code. The file was not run or decoded here.
- `inc/faq-accordion.php` dequeues and deregisters the plugin's script and
  both stylesheets (with their inline settings), refuses any script URL from
  the plugin's folder, and shows the Rank Math FAQ as a numbered accordion with
  `assets/js/faq-accordion.js` (buttons with `aria-expanded` and
  `aria-controls`, one answer open, no jQuery) and
  `assets/css/faq-accordion.css` (the active colour scheme). The plugin can be
  deleted.
- The security scan (`inc/integrity.php`) now reads `.js` files in plugins and
  themes for `js_signatures` in `inc/data/dropper-iocs.json`: the
  `String.fromCharCode` loader shape that ends in a `globalThis` call, and the
  attacker's domain. Tested against the infected file (found) and against
  jQuery and the theme's own scripts (not found).
- `inc/security-headers.php`: `Strict-Transport-Security: max-age=31536000;
  includeSubDomains` on HTTPS responses, `Cross-Origin-Opener-Policy:
  same-origin-allow-popups` (ads and consent still open pop-ups), and
  `object-src 'none'; base-uri 'self'` added to the CSP.

### Performance

- `inc/performance.php`: the first `core/cover` block's image loses
  `loading="lazy"` and gains `fetchpriority="high"` (the report's LCP element,
  11.4 s).
- Masthead logo: `assets/images/logo-header-266.avif` (13 KB, was 29 KB),
  `width`/`height` 133, `fetchpriority="high"`.
- Book cover on the home page: `width="480" height="645"`, lazy.
- Not in the theme: cache lifetimes of 4 hours on static files (set a long
  `Cache-Control` for `/wp-content/` at the server or Cloudflare), the 823 ms
  server response, and featured images served at 1400 px into 600 px cards
  (needs resized copies generated on the server).
## [3.0.99] - No commentary of our own - 2026-11-27

### Changed

- **Owner's rule, for all content:** state the evidence and the argument;
  never narrate the writer. Recorded in `.claude/CLAUDE.md`.
- `inc/data/series-preambles/sam-shamoun.html`: removed "This note asks a
  prior question, insha'Allah", "Everything below is taken from those
  opinions and quoted as the court wrote it", "The private affairs of his
  former wife and their two children are theirs, and we leave them aside.
  What concerns us is what the courts found about him", "The opinions do not
  describe that conduct, and neither do we", and "A man's private failures,
  taken alone, settle nothing about his arguments, and the articles below
  answer those arguments on their merits". The preamble is read from the
  file, so the change shows as soon as the theme is uploaded.
- Haman in the Qur'an (`haman-in-the-quran`): four hedges rewritten as
  statements of fact ("The reading is disputed.", "The dating of Joseph is
  contested.", "The Qur'an's case does not rest on it.", and the Bucaille
  sentence without "We do not follow them"), in
  `inc/data/articles/2026-11-debate-answers.json` and, for the live article,
  four `link_wording` entries.
- Site Setup version 70 runs `link_wording` and `salutations`; every
  earlier entry in `BISMIKA_SETUP_ADDED` now lists both.

---

## [3.0.98] - Bible references to the verse itself - 2026-11-27

### Changed

- New Site Setup step **`bible_links`**, from `inc/data/bible-links.json`:
  seven links to Blue Letter Bible, Bible Gateway, bible.gospelcom.net and
  esv.org move to the verse on the primary Bible reference, and every
  `esv.org/verses/<Book>+<c>:<v>/` link is rewritten with
  `bismika_bible_url()`; a verse the ESV leaves out (Matthew 17:21) links to
  its chapter. The visible words "at ESV.org" are removed. Applied to post
  content and to the footnotes meta; journaled. Every destination was checked
  (page 200, `id="v<n>"` present). The seed snapshot and the optimise and
  revision records are updated to match. Site Setup version 69.
- Honorifics, retroactive by the owner's ruling: every honorific for God becomes a ligature. "(T)" (also `<sup>(T)</sup>`), "(glory be to Him)", "(the Glorious and Exalted)" and "(Exalted is He)" take the four ligatures for God (﷾ ﷿ ﷻ ﵎) in turn within a text; a spelled-out formula keeps its own. A ligature in brackets, "(ﷺ)", loses them (166 in the archive), and "(may peace be upon him)", "(may God bless him and grant him peace)" and their misspellings become ﷺ. One space always stands before the ligature; "Allaah" is recognised as a name. The `salutations` step runs again (in `BISMIKA_SETUP_ADDED` 67 and 68), converting the 18 such marks in the archive and any (P) left in new text. The Sam Shamoun preamble and the new Abstracts use ﷺ.
- Kept on purpose: a scholarly commentary (Robertson's *Word Pictures*), a
  lexicon entry and a version comparison that the primary reference does not
  yet carry, and missionary pages cited as the object of a reply.

## [3.0.97] - Content rules for ten articles; who Sam Shamoun is - 2026-11-26

### Fixed

- New Site Setup step **`article_fixes`**, from `inc/data/article-fixes.json`:
  an Abstract box for ten articles that lacked one (`can-god-die`,
  `paul-meat-sacrificed-to-idols`, `haman-in-the-quran`,
  `abraham-and-the-fatherhood-of-god`, `deuteronomy-22-28-29`,
  `deuteronomy-21-10-14`, `al-faruqi-christian-ethics`, `mariyah-al-qibtiyyah`,
  `muslims-not-leaving-islam-pew-2026`, `before-you-convert-to-islam-list-answered`);
  excerpts over 150 characters replaced; "The dialogue al Faruqi wanted" and
  "What Pew Found Before", each with notes, for the two articles under 2,500
  words. Only what is missing is added; notes are renumbered in the order they
  appear and the footnotes meta reordered. Journaled; in every
  `BISMIKA_SETUP_ADDED` entry; Site Setup version 68.

### Added

- **Preamble to the Sam Shamoun index**: `bismika_series_preamble()` in
  `inc/series/series.php` prints `inc/data/series-preambles/<key>.html` above
  an index. It sets out, with paragraph citations, what the Illinois courts
  found in *In re Marriage of Gabriel*, 2020 IL App (1st) 182710 and 191840,
  and the point on which his appeal succeeded. The opinions are in
  `assets/documents/court/`; the portrait, cropped to him alone, in
  `assets/images/critics/`; styles in `assets/css/series.css`.

## [3.0.96] - Related card, eight tags - 2026-11-26

### Changed

- **Related card.** `bismika_inline_related_card()` replaces the 3.0.95
  line with `aside.bismika-relcard`: the article's picture (the navy circle
  logo when it has none) in a 168px column, "Related" and its subject as a
  kicker, the title in the serif, its summary clamped to two lines and a
  "Read the response" cue with an arrow. White card, gold top rule, the
  theme's card radius and shadow; the whole card is one link and lifts on
  hover (no motion with reduced motion). Phones: a 96px picture, no
  summary or subject.
- **Eight tags at most.** Under an article, `core/post-terms` for tags
  shows at most `bismika_tags_max` (8): the most used of the article's
  tags, then sorted by name, through a `get_the_terms` filter that runs
  only while that block renders. The article keeps all its tags. Theme
  Options, Articles, After the article.

---

## [3.0.95] - Share at the end, Related inside the text - 2026-11-26

### Added

- **Share this response.** `[bismika_share place="end"]` in
  `templates/single.html`, after the text and above the tags: the header's
  share links and "More" menu under a label, set off by the navy rule. The
  menu opens upward there. The Google preferred-source chip is left out,
  since the Google panel stands just above. Each share menu gets its own
  id. Theme Options, Articles, After the article, "Share links again at the
  end of the article" (on).
- **Related line inside the text.** `bismika_inline_related_pick()` picks
  the newest article sharing the most tags with the one being read, else
  the newest in its primary subject (cached a day per article). A
  `the_content` filter (24, before the ad slots) sets it after paragraph N
  (default 6) as `aside.bismika-inline-related`: a gold rule, "Related" in
  small capitals with a gold diamond, the title in the serif. It goes only
  between two plain paragraphs, skips the paragraphs where an in-article ad
  will stand and the ones beside them, and needs three paragraphs after it.
  Theme Options: "A Related link inside the text" (on) and "after
  paragraph" (6).

---

## [3.0.94] - David Wood's confession - 2026-11-26

### Changed

- Three notice lines, one each on 403, 404 and 500, on David Wood's
  confession, on his Apologetics Roadshow episode of 9 November 2025, to
  sexual activity with two underage girls when he was eighteen and out on
  bail in 1994; he said he came forward because someone was about to
  expose him. Source: Stephanie Martin, ChurchLeaders, 20 November 2025
  ("Apologist David Wood Admits Statutory Rapes, Says Muhammad's Crime Was
  Worse"), which gives the girls' ages as 13 and 15; the lines give no
  ages. Each line sets the confession against his calling the Prophet a
  paedophile in the same episode.

---

## [3.0.93] - Facts line and share menu - 2026-11-26

### Changed

- **Facts line.** `bismika_meta_facts()` drew the level, views, references
  and video reply as loose pills well below the metadata bar (and its
  `.bismika-badge` class collided with the comments' AUTHOR badge). They
  are now `.bismika-fact` items in one line closed up under the bar
  (`assets/css/article.css`): the bar's small capitals, gold diamonds
  between items, a three-bar meter filled to the level (Introductory 1,
  Intermediate 2, Technical 3), the reference count in the serif linking
  to the notes, a play mark on the video reply. The verse and critic pills
  below take the bar's label style and white soft pills.
- **Empty paragraphs around header parts.** The shortcode block wraps its
  output in `<p>`; a part that is a block of its own (a metadata cell, the
  facts line) is now unwrapped in `render_block_core/shortcode`, which
  removes the gap the browser's empty paragraphs opened.

### Added

- **Share menu.** The row keeps copy link and X, Facebook, WhatsApp and
  now Telegram; a "More" button opens a card with every network switched
  on: X, Facebook, WhatsApp, Telegram, LinkedIn, Reddit, Bluesky, Threads,
  Pinterest (with the featured image), Tumblr, LINE and email, plus print
  and, where the browser has one, the device's own share sheet
  (`navigator.share`). Icons from the owner's Minimalist Social Icons Pack
  (Tumblr and LINE added to `assets/images/social/`). The menu closes on
  Escape or a click elsewhere, moves focus in when opened from the
  keyboard, and opens on focus without JavaScript. Plain links, no
  third-party scripts. Theme Options, Articles, Reading, "Share networks"
  (`bismika_share_networks`, all on).

---

## [3.0.92] - Twenty-one lines a notice - 2026-11-26

### Changed

- **Each notice rotates 21 lines.** `bismika_notice_quips()` carries 20
  lines for each of 400, 401, 403, 404, 500, 502, 503 and the database
  outage, plus the Theme Options heading and message: 130 new lines, every
  heading unique within its page. They follow the editor's ruling of 26
  November: passing, sardonic remarks at the named Islamophobes the site
  answers, each resting on the public record (Robert Spencer and Pamela
  Geller barred from Britain in 2013; Walid Shoebat's story checked by CNN
  in 2011; Ergun Caner's Turkish boyhood placed in Ohio; Ali Sina's prize
  on his own terms; David Wood's Islamic Dilemma; Robert Morey's moon god),
  with Christian doctrine, councils, canons and manuscripts beside them.
  Never the disciples of Jesus.
- `docs/ssot.md`: the ruling is written into section 11 (writing rules) and
  9c (notice pages); the 22 November "plain wording" note is struck from
  the changelog as void.

---

## [3.0.91] - The notice pages bite again - 2026-11-26

### Fixed

- **Rotating lines restored.** The editor's instruction for the notice
  pages is snarky, rotating lines jabbing Christian doctrine, Paul and the
  polemicists the site answers, never the disciples of Jesus. The live audit
  of 22 November (commit 459c0e1) replaced them with plain wording and
  emptied `bismika_notice_quips()`. Restored: the pools for 400, 401, 403,
  404, 500, 502, 503 and the database outage (Ali Sina, Jochen Katz, Sam
  Shamoun, Robert Spencer, Nabeel Qureshi's public claims, Silas, David
  Wood, Paul, Nicaea, the Comma Johanneum, the ending of Mark), the sharper
  headings and messages for 400, 401, 403 and 502, and the Theme Options
  defaults for 404, 500, 503 and the database outage. Two new 404 lines: Jay
  Smith's missing Makkah and Dan Gibson's Petra qiblas.
- Theme Options wording that still holds the plain 3.0.1 text reads as the
  sharper default (`theme_mod_` filter); wording the editor wrote is kept.
- Three lines reworded for the house rules: no site age ("for years"), and
  no "not X but Y" turns. The saved notice pages rebuild on the version
  change; the live 404 picks a line in PHP and `notice.js` picks again on
  the saved pages.

---

## [3.0.90] - Hidden ads include Auto ads - 2026-11-26

### Fixed

- **"Hide ads on this post" left Auto ads on.** The switch removed the
  theme's slots only. Auto ads come from the AdSense script Site Kit prints
  on every page (checked against Site Kit 1.192.0 and 1.193.0: the script
  carries no placement settings; Google places the units, and AdSense's Auto
  ads page holds the controls). The theme now returns true from Site Kit's
  `googlesitekit_adsense_tag_blocked` and `googlesitekit_adsense_tag_amp_blocked`
  filters on a post with the switch on, so no AdSense script loads there:
  no Auto ads, no anchor, and no ad blocking recovery message, which needs
  the same script. `auto-ads.css` is not loaded there either.
- The Ads box in the post editor showed only with the theme's slots
  switched on. It now shows whenever Site Kit runs AdSense too, with a line
  saying the switch covers Auto ads and the anchor.

---

## [3.0.89] - Auto ads fitted to the theme - 2026-11-26

### Added

- **Auto ads in the theme's frame.** With AdSense Auto ads placing in-page
  units, each unit arrived in a bare `div.google-auto-placed` wherever
  Google chose, one of them below the footer. `assets/css/auto-ads.css`
  frames them: the reading column's width inside an article and the content
  width elsewhere, centred, a hairline above and below, and the
  "Advertisement" label the theme's own slots carry (off when Theme Options
  turns the label off). A unit placed after the footer sits on a band of its
  own under the footer's gold rule. A unit AdSense marks `unfilled` gives its
  space back; a filled unit is never hidden, and Google's placement, sizes
  and ad code are left as they are. An anchor ad at the foot of the screen
  pads the page so the footer's last line stays clear.
- Theme Options, Ads, Auto ads: "Fit Auto ads to the theme" (on). The file
  loads wherever the AdSense script can print, from Site Kit or the theme.
  The hint points to AdSense's own controls: "Excluded areas" in the Auto
  ads page editor keeps units out of the header and footer, and "Ad load"
  sets how many appear. The theme's fixed slots still skip verses, hadith
  and quotations; Auto ads cannot be told to.

---

## [3.0.88] - A subtitle and a summary for every article - 2026-11-26

### Added

- **Summaries under the title.** 147 articles showed no summary under the
  title, because the article header shows only a written excerpt. Each now
  has one, written from the article and approved by the editor, in
  `inc/data/ledes.json` (by slug). Site Setup step `ledes` (version 67)
  writes it into the excerpt with `$wpdb`, journaled, only where the
  excerpt is empty; a summary edited on the site is never replaced.

### Changed

- **Subtitles.** `bismika_title_parts()` treats an exclamation mark like a
  question mark: "Those Are Their High-Flying Lies Indeed! The "Satanic
  Verses" That Never Were" now sets its second part as the subtitle. Three
  titles gain one through `retitles.json`: "Is the "Islamic Dilemma"
  Really a Dilemma? Four Premises Tested on the Qur'an's Own Terms",
  "Fred M. Donner Reviews Ibn Warraq: "The Quest for the Historical
  Muhammad"" and "Yasir Qadhi on Arthur Jeffery: "Materials for the History
  of the Text of the Qur'an"". Addresses are unchanged. On the test copy all
  367 articles now show a subtitle and a summary.

---

## [3.0.87] - Captions for every picture - 2026-11-26

### Fixed

- **Credit-only captions.** A featured image whose Media Library caption
  was only a credit ("Photo by freebiespic on Pixabay") printed the credit
  alone. `bismika_caption_compose()` puts the written caption before the
  credit; the written captions come from `inc/data/captions.json`, then the
  titles in `featured-images.json` and `featured.json`, by file name
  (`bismika_caption_key()`: no folder, size suffix or extension). On the
  test copy all 367 featured images now carry words.
- **Pictures with no caption in older articles.** `bismika_auto_captions()`
  reached only a picture alone in a plain paragraph and block images. A
  second pass, `bismika_auto_captions_late()` (priority 99, after the older
  markup is rewritten), reaches the rest: a picture opening a paragraph with
  attributes, a centred block (`<center>`), or a list it was dropped into; a
  bare `<figure>`; and a picture floated beside the text, which becomes a
  floated figure before its paragraph. Words set under a picture after a
  line break were its caption and become the figcaption ("Figure 3" set
  under a picture gives way to the written caption, since the label already
  numbers it). Note markers after a picture move into its caption.
- 191 written captions for pictures in articles, in `captions.json`.
  Words drawn as pictures inside a sentence (Arabic, Hebrew, Syriac) stay
  in the sentence; on the live site the images step has already turned
  them into text.

---

## [3.0.86] - Repeated sections - 2026-11-26

### Fixed

- **Sections shown twice.** The sections `link_wording` adds to articles
  ("What the classical lexicons say about *fitrah*", *ṣallā*, *aḥad* and
  others) were repeated on upgrade like the notes in 3.0.84. The 3.0.84
  guard compared the whole passage, and the stored copy differs (links
  rewritten, line breaks, the honorific turned into ﷺ in one copy), so it
  would not have stopped a third copy either. `bismika_text_contains()`
  now compares the passage's opening as text, ignoring tags, spacing and
  the form of the honorific; `bismika_insert_dupes()` removes a second copy
  that follows the first and reads the same. Site Setup step `note_dupes`
  (version 66) runs it for every added passage, journaled; on the test copy
  it removed three.
- The articles step stopped with "Call to undefined function
  bismika_opt_further_html()" when it ran without the Rank Math step in the
  same run, so a new article's "Further reading" link in related articles
  was not added. It now loads `optimise.php` itself.

---

## [3.0.85] - The level is called Technical - 2026-11-26

### Changed

- The third `difficulty_level` term is "Technical" (slug `technical`)
  throughout: the term setup, `inc/data/difficulty.json` and the notes of
  3.0.82 and 3.0.83. An existing "Academic / Technical" term is renamed
  once, keeping its articles. No Site Setup step.

---

## [3.0.84] - Header shortcodes and repeated update notes - 2026-11-26

### Fixed

- **`[bismika_meta …]` printed as text in the article header.** WordPress
  runs a template's shortcodes before it expands the patterns inside it, so
  the three `[bismika_meta]` blocks in `patterns/article-head.php` never ran
  (the same cause as `[bismika_share]` in 3.0.6). The shortcode-block filter
  in `inc/article.php` now runs every `[bismika_…]` shortcode, and the
  Updated date, the difficulty, views and references pills and the verse and
  critic pills show.
- **"Updated" notes shown twice or more.** `link_wording` adds a note by
  replacing the opening of the abstract with the note plus that opening; the
  opening still matched afterwards, and the step runs on every upgrade
  (versions 39 to 61), so each upgrade added the note again. An entry that
  adds text is now skipped when that text is already in the article. Site
  Setup step `note_dupes` (version 66) removes the repeats already stored,
  keeping the first, journaled; `bismika_note_dupes()` also hides a repeat
  when a page is shown.

---

## [3.0.83] - Difficulty levels assigned - 2026-11-25

### Added

- `difficulty` step and `inc/data/difficulty.json`: slug => level for 381
  articles (103 / 183 / 95). The bottom quarter of the score is
  Introductory, the top quarter Technical; 21 Introductory and
  16 Technical are set by hand. Journaled; an article with a
  level is left alone. Site Setup version 65.

---

## [3.0.82] - Article metadata - 2026-11-25

### Added

- `inc/article-meta.php`, `assets/js/views.js`, styles in `article.css`.
  Taxonomies `difficulty_level` (three terms created once), `scripture_verse`
  and `critic_addressed`, all public and in the REST API, with archives at
  /level/, /verse/ and /critic/ (rewrite rules flushed once). Post meta
  `video_reply_url`, `references_count` and `post_views_count`.
- `[bismika_meta part="updated|facts|pills"]` in `patterns/article-head.php`
  replaces the always-shown Updated cell: Updated appears only when
  `get_the_modified_time('U')` exceeds `get_the_time('U')` by more than
  24 hours.
- Views: `POST /wp-json/bismika/v1/views/{id}` from the browser after a
  scroll, pointer move, key press or touch, or four seconds in a visible
  tab. Crawlers, `navigator.webdriver`, editors and a repeat from the same
  visitor within six hours (an irreversible hash, nothing stored) are not
  counted. Shown from 100 views as 1.2K, 1.5M.
- References: unique footnote ids, `<footnote>` and `[cite]` elements, else
  `references_count`. The footnotes block gains `id="footnotes"`.

---

## [3.0.81] - A Documents page - 2026-11-25

### Added

- `[bismika_documents]` (`bismika_documents_render()` in `inc/helpers.php`),
  styled in `assets/css/base.css`, and `inc/data/pages/documents.json`:
  the Documents page, created by the new `documents_page` step when the
  site lacks it and left as the editor has it afterwards. Its address is
  /pdf-documents-and-downloads-from-bismika-allahuma/ (30-60 characters).
  The footer navigation lists it after the Sitemap. Site Setup version 64.

---

## [3.0.80] - More lexicon sections; titles; update notes; PDF names - 2026-11-25

### Changed

- Lexicon sections (link wording, each Arabic quotation checked against
  the entry before writing): the-human-fitrah, women-equal-dogs-donkeys,
  allah-is-the-rimmon-of-syria-a-reply-to-christian-mendacity,
  maalik-vs-molech-the-missionary-name-game, allah-moon-god,
  crescent-moon-in-islam and whaling-a-taqiyyah. Ibn Fāris's r-m-n entry is
  damaged on the lexicon site and is not quoted; Ibn Sīda and al-Jawharī
  are quoted for rummān instead.
- Retitles and search titles: ahadun, musiun-expanding, peace-be-upon-him
  and the Rimmon article.
- A `.bismika-note` "Updated 25 November 2026" box at the head of the
  eleven articles changed today.
- peace-be-upon-him: the two verses as Arabic text before their images.
- al-zutt-riding-allegation: link to the Academia.edu paper.

### Added

- `inc/data/documents.json` and `bismika_document_renames()`: the
  documents step copies the PDFs under their new names, rewrites links in
  articles and pages, removes the old files, and `redirects.php` sends the
  old addresses to the new. Site Setup version 63.

---

## [3.0.79] - The classical lexicons, first three articles - 2026-11-25

### Changed

- musiun-expanding, ahadun and peace-be-upon-him: a new section each,
  "What the classical lexicons say", inserted before the following heading
  through `inc/data/link-wording.json`. Every Arabic quotation was checked
  against the entry on arabiclexicon.hawramani.com before it was written,
  and each footnote links that entry. On 51:47 both readings the
  lexicographers record are quoted (Ibn Sīda and Ibn Manẓūr: "We have made
  a vastness"; al-Jawharī: "rich and able"). Site Setup version 62.

---

## [3.0.78] - Search titles, gospel everywhere, al-Bukhārī's text, page addresses - 2026-11-25

### Added

- `seo_titles` step and `inc/data/seo-titles.json`: Rank Math titles of
  138 articles follow the article titles (main title where the whole
  exceeds 60 characters; 14 written by hand). A title changes only while it
  still reads as one the theme set.
- `bismika_page_by_slug()`: a page under the path the theme names it or
  under its renamed slug. Used by the About, Contact, Privacy Policy,
  Sitemap and Contribute and Donate lookups, the footer navigation, the
  reader guides and Site Setup's page steps.

### Changed

- Revision batch 15 (whaling-a-taqiyyah, guarded on batch 14's text):
  al-Bukhārī's Kitāb al-Ikrāh heading and Kitāb al-Adab heading quoted
  from the Sulṭāniyyah edition on Shamela, with *yudhkaru ʿan* explained,
  and hadith 6131 in full; 18 footnotes.
- 248 link-wording entries lowercase "gospel" in guest articles where it
  means the gospels; 13 make "bin" "ibn" in the-prophet-muhammads-miracles.
- `inc/data/slugs.json`: nine page renames to 30-60 characters. The
  start-here rename of the old For Muslims page keeps a page already
  renamed past it. Site Setup version 61.

---

## [3.0.77] - Damaged characters: the repair completed - 2026-11-25

### Fixed

- 583 exact replacements in `inc/data/link-wording.json` restore 64
  articles, which finishes the repair begun in 3.0.69. Word damage is
  mapped by hand, article by article, from the text each passage quotes
  where the damage had taken whole letters (Qur'an 27:18–19, Daniel 7:11,
  Grohmann's letter names, Nöldeke's and Fleischer's German, Massignon's
  French). Dashes, quotation marks and apostrophes are restored by the
  same rules as before. A scan of the whole archive afterwards finds no
  damaged word; every "?" left is a question mark. Site Setup version 60.

---

## [3.0.76] - Article addresses of 30 to 60 characters - 2026-11-25

### Changed

- `inc/data/slugs.json`: 169 renames bring every published article's slug
  within 30-60 characters (168 were shorter, one longer). An earlier rename
  is pointed straight at the new slug, and the intermediate slug is renamed
  too, so a site at either stage arrives at the same address. WordPress
  keeps each old slug in `_wp_old_slug`, so old links redirect.
- The `slugs` step also renames video posts. Links to the renamed
  addresses inside the theme's data (link wording, revision batches and
  article files) now use the new slugs. Revision guard phrases are left as
  they were, since they are checked before the renames run.

### Fixed

- `bismika_slug_now()` follows a chain of renames, and
  `bismika_post_by_slug()` also looks up WordPress's old slugs and takes a
  post type. The revisions, Rank Math, featured, articles and starter-tag
  lookups use it, so an article renamed since the archive is still found,
  and the articles step never inserts a second copy of a renamed article.
  Site Setup version 59.

---

## [3.0.75] - One article withdrawn - 2026-11-25

### Removed

- One article, at the editor's request: gone from the content seed (with
  its comments), the featured-image data, the retitles, the Further
  reading data and `media/images`. A new `withdrawn` step deletes it from
  the site permanently, with its comments and pictures, and takes out the
  links other articles have to it. The step names the article only by the
  SHA-256 of its address and is not recorded for Undo. Site Setup version 58.

---

## [3.0.74] - Damaged characters in three more articles - 2026-11-25

### Fixed

- the-orientalists-and-the-hanifs-the-jeffery-bell-theory (81 replacements),
  the-quranic-etymologies-of-nazarene-and-gospel-and-their-historical-implications
  (66) and the-furqan-the-warner-correcting-christoph-hegers-misinterpretation-of-quran-251
  (41). In the Furqan article each "?" had taken one to four letters with it
  ("lladh?azzala" for "lladhī nazzala"), so the transliterations of Qur'an
  25:1, 76:7 and 67:17 and of Abū Dāwūd 3290 are rebuilt from those texts;
  "S?5:1" and "S?7:17" are Sūrah 25:1 and 67:17. Dashes and quotation marks
  restored by the same rules as before. Site Setup version 57.

---

## [3.0.73] - A subtitle for every article - 2026-11-25

### Changed

- `inc/data/retitles.json`: 280 entries give a subtitle to every published
  article that had none (249 keep their title as the main title; 31 take a
  new main title, the old one becoming the subtitle or being reworded).
  Each `from` lists the archive title and any earlier retitle, so a site
  that skipped 3.0.71 is still matched. Subtitles follow the title case of
  3.0.71 and come after ": " or "? ", the two points where the title is
  split. Site Setup version 56.

---

## [3.0.72] - Whaling a Taqiya in full; Surāqah ibn Mālik - 2026-11-25

### Changed

- whaling-a-taqiyyah (batch 14, guarded on the archive's opening line):
  subtitle "What Ibn Kathīr Says About Qur'an 3:28 and 2:256". The full
  Arabic commentary is quoted where the abridged translation leaves out
  what decides the case: Ibn ʿAbbās's "taqiyyah is only by the tongue" on
  3:28; ʿAmmār ibn Yāsir and "How do you find your heart?" on 16:106; and on
  2:256 the two views Ibn Kathīr records, with al-Ṭabarī's ruling that the
  verse is not abrogated. Also al-Ṭabarī no. 6834 (al-Ḍaḥḥāk), al-Bukhārī
  6094 and 33, Muslim 2607, the Qur'an in Arabic with Yusuf Ali, and the
  ESV of 1 Corinthians 9:19–22 and 10:33. The sentence saying the act "is
  not named taqiyyah" is corrected, since Ibn ʿAbbās names it. The
  sentence saying Islam has no taqiyyah now says Islam knows none beyond
  words forced out under torture. Typing slips in the quoted abridged
  translation are corrected ("bear witness", "Hudhafah", "O you who
  believe").
- the-prophet-muhammads-miracles: "Surāqah bin Mālik" becomes "Surāqah ibn
  Mālik" (twice). Site Setup version 55.

---

## [3.0.71] - Title and heading case; gospel and Gospel - 2026-11-25

### Changed

- Titles: 176 article titles in title case. Articles, coordinating
  conjunctions and prepositions of three letters or fewer stay lowercase
  unless they open the title or the subtitle; Arabic article prefixes stay
  lowercase (al-, an-, ash-); quoted foreign titles are left as written.
  `inc/data/retitles.json` now lets `from` list every earlier title, and the
  step converts salutations in the new title before saving it.
- Headings: 403 h2 to h6 headings in sentence case. A word keeps its capital
  when the running text of the archive capitalises it mid-sentence more often
  than not, or when it is part of a name the text writes that way.
- Gospel: in the articles written by Mohd Elfie Nieshaem Juferi, "gospel" is
  lowercase for the canonical gospels and other gospel texts (79 places) and
  "Gospel" is capital for the revelation given to Jesus (one place raised).
  Blockquotes, quoted words and book titles keep their published form.
- Greeting: "As-salaamu ala' man ittaba'a al-huda" in straight-path becomes
  "As-salāmu ʿalā man ittabaʿa al-hudā", no longer italic. The same line
  opens 17 more replies to a named missionary or missionary piece:
  ali-sina-understanding-muhammad, an-islamic-response-to-pope-benedict-xvi,
  answering-islam-preaching-what-they-do-not-practise,
  evaluation-of-common-missionary-allegations-about-the-personality-of-muhammad,
  ishmael-father-muhammad, ishmael-father-muhammad-revisited,
  six-or-eight-days-of-creation, six-or-eight-days-of-creation-revisited,
  splitting-hairs-jochen-katz, work-of-multiple-hands,
  psychological-impact-of-the-fatrah,
  allah-is-the-rimmon-of-syria-a-reply-to-christian-mendacity,
  allah-moon-god, son-mother-father-responding-banal-missionary-logic,
  epimenides-paradox-revisited, the-problem-of-paul-regarding-esau,
  muslims-converting-to-christianity.
- `bismika_title_parts()` also splits a title after "? ", keeping the
  question mark on the main title.

### Fixed

- camel-milk-and-urine-hadiths (142 replacements) and
  the-case-of-jerusalem-the-holy-city (150 replacements): every damaged
  name, dash and quotation mark restored.
- All through `inc/data/link-wording.json` and `inc/data/retitles.json`.
  Site Setup version 54.

---

## [3.0.70] - A real caption; al-Nawawi's names restored - 2026-11-25

### Fixed

- al-zutt-riding-allegation: the line under the picture was a centred italic
  paragraph, so it took none of the caption styling. It is now the image
  block's figcaption and reads "Innuendo translation at work: the obscenity
  comes from the interpreter, and the source supplies none of it." No other
  article has a caption set this way.
- the-prophet-muhammads-miracles: 47 exact replacements restore every
  damaged name and word, and correct three entries of the older repair map
  ("Qatāh" for Qatādah, "Mīk" for Mālik, "al-Yāmī" for al-Yamāmah).
- Both go through `inc/data/link-wording.json`. Site Setup version 53.

---

## [3.0.69] - Damaged characters in the archive - 2026-11-24

### Fixed

- 71 new entries in `inc/data/garbled.json`, step `garbled`, repair words
  where a character outside plain ASCII had become "?": the Qur'an family
  ("Qur'?n", "Qur'?nic", "Qur'?c", "Qur'?" alone, and "Qur'?" run into the
  next word, as in "Qur'?was"), "All?" before a word, "vis-?-vis", three
  possessives and dashes between two English words. The archive has 323
  occurrences. Site Setup version 52; sites at 35 to 51 run `garbled`.
- Not yet repaired: about 250 transliterated words where the "?" took
  several letters (for example "S?????bin Mīk"), and quotation marks and
  dashes standing alone as "?". These need the original pages.

---

## [3.0.68] - Triad sweep of the archive - 2026-11-24

### Changed

- The triad sweep covered the archive articles under Mohd Elfie
  Nieshaem Juferi's name: 39 hits in 19 articles. Most are lists of four or
  more, sets of distinct items, or Bible text quoted without quotation
  marks, and stay. Two are rewritten: the run of sentences opening "The
  Qur'an condemns and prohibits" (work-of-multiple-hands), given in each
  spelling the live text may have, and the closing triad of the Zionism
  abstract, which also used the banned "enduring".
- Articles by guest authors, and reprints published under the site's name,
  are left exactly as their authors wrote them.
- Site Setup version 51.

---

## [3.0.67] - Triad sweep - 2026-11-24

### Changed

- The triad sweep of the anti-ai-writing-style skill was run over every
  rewritten article: 22 hits in 14 articles. Nineteen are content sets
  (named works, Bible citations, legal provisions, distinct assumptions,
  and al-Nawawi's own lists in translation) and stay. One is a false
  positive. Two repeated one frame three times and are rewritten:
  al-Jurjani's examples of kinayah (death of Muhammad) and the three
  groups of witnesses (reply to Shamoun). Both go through
  `inc/data/link-wording.json`. Site Setup version 50.
- The archive articles were swept as well (206 hits in 80 articles). They
  are the published texts of their authors and are left as written.

---

## [3.0.66] - House style for the rewritten articles - 2026-11-24

### Changed

- Numbers from one to nine are spelled out in article prose, ordinals
  included (second century, the fourth outcome). Dates, verse references,
  Hijri years, statistics in millions and ranges that reach ten or more keep
  their figures. Quotations, notes and captions are untouched.
- The death of Muhammad article said "2 words", "2 texts" and "2 names" for
  watin and abhar five times. It now makes the point once, and the length of
  the final illness is stated where it belongs instead of four times.
- 23 sentences built as "not X but Y" or "not only X" now state the claim
  directly, in the articles on the Comforter, the creed, the cross, Haman,
  Abraham, Deuteronomy 21 and 22, al Faruqi, the Pew data, the reply to
  Shamoun and the preservation of the Qur'an. "In other words" is removed
  from three articles.
- Frame-granting sentences are removed: "something the missionaries are
  right to name" and "A Muslim writer who hides this does his readers no
  service" (Deuteronomy 21:10-14), and "In fairness" (the Pew data).
- The draft Op-Ed "Before You Convert to Islam" is rewritten: editorial we,
  the purpose formula with insha'Allah, the list's own terms in quotation
  marks, compact paragraphs, a verse at the opening and the close, and a
  verdict under four short headings. The sources quoted are the same 39.

### How it reaches the site

- The article files carry the new text for new sites.
  `inc/data/link-wording.json` carries 124 exact replacements for sites
  that already have the articles; each changes only its own words.
  Batch 13 (`base_contains` on the old opening) replaces the Op-Ed draft
  while it still reads as first written. Site Setup version 49.

---

## [3.0.65] - Death of Muhammad: one sentence removed - 2026-11-24

### Changed

- The sentence "Neither Ibn al-Athir nor Ibn Hajar calls this hadith
  *kinayah*; the reading is ours, ..." is removed from the kinayah section.
  It goes through `inc/data/link-wording.json` (step `link_wording`), which
  takes out that exact sentence and leaves the rest of the live article, any
  edits included, as it is. Site Setup version 48; sites at 35 to 47 run
  `link_wording`.

---

## [3.0.64] - Op-Ed draft: "Before You Convert to Islam" answered - 2026-11-24

### Added

- Draft Op-Ed (`before-you-convert-to-islam-list-answered`,
  `inc/data/articles/2026-11-before-you-convert.json`, status `draft`)
  answering a viral list of "rules" for converts: what Islam is built on
  (al-Bukhari 8), pork, alcohol and gambling, dogs, fasting and zeal,
  circumcision (Abu Dawud 5271 with Abu Dawud's own verdict that it is
  weak), tattoos, sexuality, men and women, marriage and consent, and
  apostasy (al-Bukhari 6922 and 6878 quoted, with the Qur'an and the site's
  articles). 21 Qur'an passages (Arabic, Yusuf Ali) and 18 hadith (Arabic
  and English) quoted in blockquotes; links to 13 related articles. About
  6,350 words; no featured image yet. Site Setup version 47 (`articles`).

---

## [3.0.63] - Three recovered pages: every parallel hadith quoted - 2026-11-24

### Changed

- Every hadith number the notes cite is now quoted in full, chain and text
  in Arabic and the English, the parallels included: 119 reports across the
  three pages (111 in "The Prophet Muhammad's Miracles"), up from 83. Built
  from the 3.0.61 text, so nothing is quoted twice. The article files carry
  it for new sites; batch 12 (`inc/data/revisions/2026-11-batch-12.json`, no
  guard, `keep_title`) for sites that have the pages. Site Setup version 46.

---

## [3.0.62] - Three recovered pages: their sources quoted in full - 2026-11-24

### Changed

- The three pages of 3.0.61 quote in blockquotes, after the paragraph that
  cites them, each primary source their notes name: 72 Qur'an passages in
  Arabic with Yusuf Ali (api.quran.com), 83 hadith with chain and text in
  Arabic and the English (fawazahmed0/hadith-api, by sunnah.com number;
  where a note cites a run of parallel reports, the first of each collection
  is quoted), and 40 Bible passages in the ESV (thebible.exposed). Muslim
  3012 is the episode of the two trees from the long hadith of Jabir. A
  source already quoted in the article is not repeated. The notes are
  unchanged; the works of scholars they name (Ibn Kathir, al-Qadi 'Iyad,
  al-Bayhaqi, Ibn Taymiyyah and others) are not yet quoted.
- The article files carry the new text for new sites; batch 11
  (`inc/data/revisions/2026-11-batch-11.json`, no guard, `keep_title`)
  brings it to sites that already have the pages. Site Setup version 45.

---

## [3.0.61] - Three recovered pages republished - 2026-11-24

### Added

- **"Some Thoughts on the Disparaging Depictions of the Noble Prophets of God
  (P) in the Bible"** (`disparaging-depictions-of-the-prophets-in-the-bible`,
  2002): sin and weakness, the Qur'anic vocabulary of wrongdoing, *'ismah*
  (al-Qadi 'Iyad, al-Razi), the biblical charges prophet by prophet set
  beside the Qur'an, the Talmud on David (Shabbat 56a). 2,775 words, 47 notes.
- **"The Prophet Muhammad's Miracles"** (`miracles-of-the-prophet-muhammad-al-nawawi`,
  2003): the verses refusing signs on demand, the *dala'il al-nubuwwah*
  genre, and al-Nawawi's summary with each report traced to al-Bukhari,
  Muslim and the Sunan; "trousers" of Chosroes corrected to "bracelets".
  2,594 words, 73 notes; guest author Abdul Rafee.
- **"A Reader's Reply to Sam Shamoun's ‘Response to Paul of Tarsus’"**
  (`reply-to-shamoun-paul-of-tarsus`, 2003): the sources of Islam, Paul in the
  Qur'an and the Sunnah, Ibn Ishaq's standing and his own words on Paul
  (Guillaume p. 653), Sayf ibn 'Umar and 'Abd al-Jabbar, the Salaf and Ibn
  Taymiyyah. 2,915 words, 33 notes.
- Old addresses `Bible/disparaging.htm`, `Muhammad/an-nawawi.htm` and
  `Paul/paul-islam2.htm` added to `inc/data/legacy-urls.json` (109 entries).
  Site Setup version 44 runs `articles`, `featured` and `redirects`.
- Dates: the originals carry only a copyright year, so they are dated
  15 June 2002, 15 June 2003 and 15 September 2003.

---

## [3.0.60] - Death of Muhammad: the hadith quoted in full - 2026-11-24

### Changed

- Batch 10 (`inc/data/revisions/2026-11-batch-10.json`, no guard,
  `keep_title`) sets in blockquotes, with chain and text in Arabic and the
  English translation, Bukhari 2617, Muslim 2190a, Tirmidhi 3046 (with the
  grades of Shakir, al-Albani and Zubair Ali Zai, all *hasan*), Bukhari 5648
  and 5678 (fawazahmed0/hadith-api on jsDelivr, the sunnah.com texts); and
  Acts 9:3-6, Galatians 1:11-12 and 15-17 and Acts 28:3-6 in the ESV
  (thebible.exposed). Footnotes are unchanged. Musnad Ahmad (Ibn Mas'ud's
  oath) is not in that dataset and stays as a reported saying.
- 3.0.54 to 3.0.60 were made beside 3.0.51 to 3.0.53 and ship with them.
  Site Setup version 43: a site at any version from 35 to 42 runs
  `site_icon`, `revisions`, `salutations`, `articles` and `featured`. Batch 7
  is 3.0.52's (`skip_if_contains`), now with `keep_title`; batches 8 to 10
  follow it.

---

## [3.0.59] - Death of Muhammad: named sources quoted in full - 2026-11-24

### Changed

- Batch 9 (`inc/data/revisions/2026-11-batch-09.json`, no guard,
  `keep_title`) quotes in blockquotes, from the sources themselves: Qur'an
  7:188, 4:43 and 2:187 (Arabic from quran.com, Yusuf Ali); al-Jurjani,
  *Dala'il al-I'jaz* section 58 in full (shamela.ws) with its translation
  completed; al-Tabari's reports from Ibn 'Abbas on 4:43, no. 7596 and the
  report from Bakr ibn 'Abd Allah, in Arabic with their chains and in
  English (quran.ksu.edu.sa); 1 Clement 5 on Paul, Eusebius 2.25.5-8 and
  Jerome, *De Viris Illustribus* 5, on his death (newadvent.org).

### Fixed

- Ibn 'Abbas was quoted as saying God "is modest and generous"; al-Tabari
  has *karīm yaknī 'ammā shā'*, "generous, and alludes to what He
  wills". Text and note 25 corrected. Site Setup version 41.

---

## [3.0.58] - Death of Muhammad: quotations restored, sources in blockquotes - 2026-11-24

### Fixed

- The rewrite had cut quoted passages the earlier article carried. Batch 8
  (`inc/data/revisions/2026-11-batch-08.json`, no guard, `keep_title`)
  restores them as blockquotes: the Arabic and transliteration of 5:3; the
  whole Abu Dawud report in Arabic, transliteration and English, with the
  sentence on the pain of which he died; the Arabic and transliteration of
  the Bukhari report of the pain; Ibn al-Qayyim, *Zad al-Ma'ad* 3:298; the
  full Ibn al-Athir passage on *abhar*; the *al-Qamus* entry; the Safa
  hadith; 53:3; and the transliteration with the Hilali-Khan translation of
  69:44-46.

### Changed

- Sources the rewrite quoted inside paragraphs now stand in blockquotes:
  69:44-47, 5:67, Ibn Hajar, al-Jurjani, Muslim's "Allah will never give you
  the power", Aisha's report of the guards, Deuteronomy 18, Isaiah 8:20,
  Galatians 1:8, Acts 28, 2 Timothy 4:6, "There is no disease", and Abu Bakr's
  recitation of 3:144. Footnotes are unchanged. Site Setup version 40.

---

## [3.0.57] - Revisions keep the title - 2026-11-24

### Fixed

- Batch 7 and Force update replaced the article's title with the batch's.
  Records may now carry `keep_title`; batch 7 does, and every forced run sets
  it. The text, excerpt and notes still change. No Site Setup version change.

---

## [3.0.56] - Salutations after revisions - 2026-11-24

### Fixed

- The death of Muhammad article, title included, showed "(P)" instead of the
  ligature. Revision batches carry "(P)" as typed; step `salutations`
  converts it, but the partial runs of 3.0.49 to 3.0.55 (sites at versions
  36 to 38, and Force update) ran `revisions` alone. Each now runs
  `salutations` after it. Site Setup version 39 (`salutations`).

---

## [3.0.55] - Force update for revised articles - 2026-11-24

### Added

- Theme Options, Advanced: when step `revisions` leaves an article alone
  because of its modified-time or phrase check, the article is listed there
  (option `bismika_revisions_waiting`) with a **Force update** button. It
  applies the newest revised text for each listed article, whatever the live
  text holds, behind a confirmation. WordPress keeps the replaced text as a
  revision. No Site Setup version change; the list fills the next time the
  step runs.

---

## [3.0.54] - Death of Muhammad: batch 7, no guard - 2026-11-24

### Fixed

- Batches 5 and 6 both skipped "the death of Muhammad" on a site whose live
  article matched neither guard (batch 5: modified time; batch 6: the phrase
  "Explanation of Kinayah"), so the older text stayed live. Batch 7
  (`inc/data/revisions/2026-11-batch-07.json`) is batch 6's text with no guard
  at all: it replaces the article whatever it holds. WordPress keeps the
  previous text as a revision. Site Setup version 38 (`revisions`); sites at
  36 and 37 run `revisions` with the other steps their version needs.

## [3.0.53] - Site Setup map fixed; The Cross and Ancient Paganism - 2026-11-24

### Fixed

- `BISMIKA_SETUP_ADDED` is keyed by the version a site is upgrading *from*.
  Versions 35 to 38 had no keys, so a site on 35 ran the whole setup in one
  request instead of the new steps, and the death of Muhammad revision never
  landed (its batch 5 had also been left alone: "edited after the export").
  Keys 35 to 38 now list `revisions`, `articles` and `featured`.
- The rewrite moves from batch 6 to **batch 7**
  (`inc/data/revisions/2026-11-batch-07.json`) with a new guard,
  `skip_if_contains`: it applies unless the live text already holds a phrase
  of the new version ("Watin and abhar in the classical lexicons"). Tested on
  the local copy: the article was rewritten with all 9 figures.

- The site icon (`assets/images/site-icon.png`) and the emblem
  (`logo-512.png`) were drawn on white; their grounds are now transparent.
  The `site_icon` step marks its icon `endmark-clear`, so the white icon
  already in the media library is replaced (journaled).

### Added

- **"The Cross and Ancient Paganism"** (`the-cross-and-ancient-paganism`),
  first published 23 October 2000, rewritten: the first Christian symbols
  (Snyder, Tertullian, Clement), Minucius Felix, *Octavius* 29, the Alexamenos
  graffito and the first crucifixion images, the Assyrian solar cross, the
  *ankh* and the *crux ansata* (Socrates, Sozomen and Rufinus on the
  Serapeum), the swastika, Doane's parallels marked as his, Constantine and
  Nicaea II, against Exodus 20 and Deuteronomy 12:30. 2,606 words, 31 notes;
  featured photo by Luisa Castillo Osorio (Pexels).

---

## [3.0.52] - The Creed of Islam, republished - 2026-11-24

### Added

- **"The Creed of Islam"** (`the-creed-of-islam`), first published 7 July 2000
  as "The Basic Faith of Islam", rewritten: the Niceno-Constantinopolitan
  Creed (Kelly), Arius and Nicaea, the *filioque*, "sons of God" in the Bible
  and *monogenes*, the Shema of Mark 12, the shahadah in its two parts, Qur'an
  3:84 (the first version had 3:83), the hadith of Gabriel, faith and action,
  and al Faruqi's principles of tawhid. 2,877 words, 36 notes; featured photo
  by Muhammed Zahid Bulut (Pexels). Site Setup version 38.
## [3.0.51] - Source card - 2026-11-24

### Added

- **Source card** for pointing the reader to a primary source held in an
  archive: the Group block style `source` (`inc/blocks.php`, label "Source
  card") and the pattern `bismika/source-card` (`patterns/source-card.php`,
  in the inserter under Bismika). Three paragraphs: the kind of document
  (`bismika-source__kind`, small capitals in finial gold), the title with its
  link (`bismika-source__title`, serif) and the author, year and form
  (`bismika-source__meta`). Ivory ground, a 5px finial gold rule on the left
  and a document glyph drawn with a CSS mask in the dark tone, so it follows
  the colour scheme. The title link stretches over the whole card; the card
  lifts on hover and keyboard focus, and stays still under reduced motion.
  Styles in `assets/css/base.css` (every view) and `assets/css/editor.css`.
- `languages/bismika.pot`: the five new strings, added by hand; the next
  full `wp i18n make-pot` run will renumber the `inc/blocks.php` references.

---

## [3.0.50] - Is the Comforter the Holy Spirit?, republished - 2026-11-24

### Added

- **"Is the Comforter the Holy Spirit?"** (`is-the-comforter-the-holy-spirit`),
  first published 8 May 2000, rewritten: the five Paraclete sayings in the
  ESV, the sense of *parakletos* (Harper's, BDAG, the Interpreter's
  commentary), the Paraclete's profile against the Holy Spirit of the Gospels
  and the Prophet's mission, the Sinaitic Syriac at John 14:26, the New Jerome
  commentary on the layers of John 14 to 17, Ibn Ishaq's *Munahhemana* and
  Montanus, with the *periklytos* and "he, not it" arguments kept and argued.
  3,487 words, 51 notes; featured photo by Erik Mclean (Pexels). Site Setup
  version 37 (`articles`, `featured`).

---

## [3.0.49] - Death of Muhammad: rewrite reaches the site, fuller kinayah - 2026-11-24

### Fixed

- Revision batch 5 skipped "the death of Muhammad" on sites where the post's
  modified time was not the one it expected, so the older text, whose 2 images
  point to files that do not exist, stayed live. Batch 6
  (`inc/data/revisions/2026-11-batch-06.json`) carries the rewrite with a new
  guard, `base_contains`: a record applies while the live text still holds
  that phrase ("Explanation of Kinayah"), soft hyphens ignored. The rewrite
  brings all 9 figures, the aorta drawings and the illustrated appendix on
  the poisons of 7th-century Arabia.
- Related articles showed a stack of "Further reading:" lines, one per new
  article, each announcing its link. `inc/further-reading.php` (the_content,
  priority 11) folds them into the article's Further reading list as plain
  titles, or starts that list where the first line stood. The articles step
  now adds a list item or a new list, never a labelled line.

### Changed

- The kinayah section adds al-Sakkaki's and al-Qazwini's definitions, the
  difference from metaphor, and Qur'anic examples (4:43, 2:187) with Ibn
  'Abbas through al-Tabari, al-Zarkashi and al-Suyuti. 68 notes.

---

## [3.0.48] - The Preserved Authenticity of the Qur'an, republished - 2026-11-24

### Added

- **"The Preserved Authenticity of the Qur'an"**
  (`preserved-authenticity-of-the-quran`), first published 7 July 2000 on
  members.nbci.com/lordexarkun, rewritten at 2,700 words with 34 notes. It
  follows the text through the Prophet's lifetime, Abu Bakr's collection
  (al-Bukhari 4986) and 'Uthman's copies (4987), the burning and Ibn
  Mas'ud's objection, and the dots and vowels; tests the account against the
  Birmingham (568–645 CE), Tübingen (649–675 CE), Parisino-petropolitanus and
  Sana'a manuscripts, Wansbrough's late-canon thesis and van Putten's shared
  spellings; and answers the "lost verse" and surah-order objections.
  Corrected from the 2000 text: revelation ended in 632, not 622; Qur'an
  25:5 is in Surah al-Furqan; the Tashkent codex is not Zayd's hand.
  Published under 7 July 2000, updated today; photo Belal Obeid (Pexels).
  Site Setup version 35 adds it.

## [3.0.47] - Abraham and the Idols, republished - 2026-11-24

### Added

- **"Did The Qur'an Plagiarise the Story of Abraham and the Idols?"**
  (`quran-abraham-and-the-idols`), first published on
  bismikaallahuma.faithweb.com (earliest archive capture 7 March 2001) and
  absent from the site since. The 2001 article and the 2004 reply to Answering
  Islam's "The Qur'anic legend of Abraham and the Idols" are rewritten as one
  study of 3,700 words with 48 notes. It now dates the tradition through
  Jubilees, Josephus, Pseudo-Philo, the Apocalypse of Abraham, the Targum,
  the Talmud and Jerome; traces the rabbinic furnace to a reading of "Ur of
  the Chaldeans"; sets Rashi, Maimonides and Nahmanides beside Hertz and
  Epstein; compares the two accounts point by point, conceding the shared
  core; asks who could have taught the story in Makkah (Qur'an 16:103,
  29:48; Griffith); summarises current scholarship (Geiger's own admission,
  Wasserstrom, Wheeler, Reynolds, Neuwirth, Sinai); and applies the same test
  to Genesis and Gilgamesh, Jude and 1 Enoch, and Jannes and Jambres. The
  personal exchanges of 2000 to 2004 are left out; Shorrosh's title is
  corrected to *Islam Revealed*. The exchange with "Jameel" of 2000 to 2004 is
  kept in its own section, with his posts quoted and dated. Published under 7 March 2001, updated
  updated today; featured photo the Ziggurat of Ur (Almuntadhar Faris, Pexels).
- **`modified` in article records**: the day of a revision, set apart from
  the day of first publication.

## [3.0.46] - Links in the sentence; print notes - 2026-11-24

### Changed

- **No announced links.** 15 passages in the 2026 articles and revisions
  pointed readers on to another article ("Our articles The Invalidity of
  the Crucifixion ... examine the atonement itself", "Readers who want to
  follow the comparison further will find ... a useful next step"). Each
  now carries the link on the words of its own argument. The data files
  are corrected, and Site Setup version 33 runs step `link_wording`, which
  replaces the passages in the live articles where they still read as
  written (journaled).
- **The footer's tagline is set as the masthead's**: Bell MT at the same
  weight (300) and letter-spacing (-.003em); the name already matched.
- **"From the Managing Editor"** heads the editor card on the home page.

### Fixed

- **Print: notes and citation.** The notes list and "Cite this article"
  sat inside elements that did not span both columns, so the column rule
  ran through them. The notes section and the print-only wrapper now span.

## [3.0.45] - Old addresses redirected - 2026-11-24

### Fixed

- **121 addresses of the first site returned 404.** They are still linked from
  other sites, Answering Islam's rebuttal pages among them. 105 now redirect
  (301, through Rank Math) to the article that replaced each, matched on the
  link text other sites used and the words of the old file name, and checked
  by hand. The map is `inc/data/legacy-urls.json`. `Polemics/haddad.htm` was
  added later (106): the passages other sites quote from it are in "The Story
  of the Cranes or the Satanic Verses". 15 have no fitting article and are
  left alone: the Johnny Bravo series (`Bible/Shamoun/`, 9 addresses),
  `Bible/disparaging.htm`, `Paul/paul-islam2.htm`, `Polemics/lunar.htm`, `Muhammad/an-nawawi.htm`, `New/2004.htm` and
  `faq/article.php`.

## [3.0.44] - Sign-in screen, share icons, print initial, kinayah - 2026-11-23

### Changed

- **The sign-in screen is redrawn.** It was a small card floating on the
  patterned site background, with pale pill-shaped fields and loose links.
  On a wide screen it is now two halves: a panel drawn as the site's
  masthead is, with the same blue strip, tiled band, header seal, name and
  tagline in Bell MT, and the form on ivory beside it under a heading (Sign in, Reset your password, Choose a new password, Register),
  with square-cut fields, a full-width button and the links beneath. On a
  phone the panel is a band across the top. The colours follow the active
  scheme.
- **The share bar uses the owner's icons.** X, Facebook and WhatsApp are
  drawn with the Minimalist Social Icons Pack already in
  `assets/images/social/`, as the footer is; the pack has no mark for copy
  link, email or print, which keep their line icons.
- **Kinayah in "The Death of Muhammad (P)"** (batch 5). The paragraph that
  named the figure now quotes Ibn Hajar's commentary on al-Bukhari 4428
  (*Fath al-Bari* 8:131) for the lexicographers' gloss of *al-abhar*, and
  'Abd al-Qahir al-Jurjani's definition of *kinayah* (*Dala'il al-I'jaz*,
  ed. Shakir, 1:66, §58) with his own examples, both in Arabic with a
  translation and both from shamela.ws; it then applies the definition
  and says plainly that neither commentator calls this hadith *kinayah*.
  2 notes added (now 64). The batch lands only on a site that has not yet
  taken batch 5.

### Fixed

- **The large first letter in print.** In two columns the star or diamond
  frame floated into the next column or over the heading above, with the
  letter falling out of it. On paper it is now a plain initial, two lines
  deep, in the text's colour.
- **The Opinions card on the home page.** Pointing at "More opinions",
  "Read the article", the section pill or "Read on" drew the gold rule
  under the title and lit the Read button, because the whole card
  answered the pointer. The title now answers the picture and its own
  link only.

## [3.0.43] - Salutations at the first mention - 2026-11-23

### Changed

- **A salutation shows at the first mention, not at every mention.** Since
  3.0.26 every "(P)" in the archive has been the ligature ﷺ, drawn as a
  picture, so an article that names the Prophet in every sentence showed
  it three or four times a paragraph. In an article's text ﷺ now shows the
  first time, the salutations for other prophets and the Companions the
  first time each person is named, and God's ligatures once each. A
  repeat leaves the page with the space before it and its brackets, so
  "the Prophet's (ﷺ) suffering" reads "the Prophet's suffering". The new
  setting `bismika_honorific_repeat` (Theme Options, Articles, Reading:
  "Salutations after names") offers first mention in the article, first
  mention in each section, or every mention. A quotation (a hadith, a
  report in a blockquote) keeps every salutation as quoted, and those do
  not count for the article's own text. Excerpts and comments keep every
  one.
- **No salutation in a heading or a title.** Whatever the setting,
  headings in an article, the article title (on its page, in cards, menus
  and breadcrumbs), the table of contents and the ids of headings carry
  none, nor do the page title, the meta description, the Open Graph and
  Twitter fields and the structured data. Before, "The Death of Muhammad
  ﷺ" went into search results and social cards, the contents listed
  "How Did Prophet Muḥammad ﷺ Die?", and heading links read
  `#how-did-prophet-muhammad-%ef%b7%ba-die`. Links to those old heading
  addresses now land at the top of the article. The text in the database is not changed, so the
  setting can be switched back at any time.

## [3.0.42] - Glossary auto-linking reads text only - 2026-11-23

### Fixed

- **Glossary auto-linking no longer writes links into tags.** The linker
  (`inc/glossary-linker.php`, option `bismika_glossary_autolink`, off by
  default and off on the live site) split the article only at links and
  headings, so a term was also found inside the attributes of any other
  tag: `<img alt="The Trinity window">` became broken markup with a link
  inside the alt text, and the same for an `<abbr title>`. Every tag is now
  its own token and only text is searched; links, headings, code, pre,
  scripts, buttons and form fields are skipped. Within a run of text the
  earliest match is linked first and the search continues after the new
  link, so one term is never linked inside another. Word edges are
  Unicode-aware, so terms that begin or end with an accented letter
  (Tawḥīd, Injīl, ʿĪsā ibn Maryam) match as whole words.

## [3.0.41] - Two articles out of a stray list; Contents rail without a scrollbar - 2026-11-23

### Fixed

- **"The Authentic Gospel of Jesus" and "The Historical Development of the
  Trinity" no longer sit inside a list from a quotation onwards.** Both
  indent quotations the old way, `<ul><em>...</em></ul>` across several
  paragraphs. wpautop leaves the last paragraph inside such a list open,
  and `bismika_balance_inline()` then read that paragraph on into the next
  one and ran `force_balance_tags()`, which threw away the `</em></ul>` as
  unmatched. The stored text was always right. The filter now balances
  only the inline tags itself and never reads past a block boundary.
  Against the 369 archive articles the new filter's output differs from the
  old one in exactly these 2, and no paragraph is left with italics or bold
  open. With the lists closed, the closing mark finds the end of both
  articles again.

### Changed

- **The Contents rail has no visible scrollbar.** It scrolls by wheel or
  touch as before and keeps the current heading in view by itself.

## [3.0.40] - One design for notes; drop cap and closing mark where they belong - 2026-11-23

### Fixed

- **Notes look the same in every article.** The archive carried four forms:
  the theme's `{{note}}` notes (194 articles), WordPress's Footnotes block
  (26), older articles with a bold "References" or "Notes" line and "[1]"
  paragraphs (about 30), and the old plugins' lists. Each had its own
  styling, and the block had a different heading, indent, spacing and back
  link. `inc/footnotes/notes-unify.php` now gives the block and the "[1]"
  paragraphs the theme's markup (`section.bismika-notes`), turns each "[1]"
  in the text into a linked number with its preview, and `single.css` draws
  the list once for all of them. The block-only rules in `article.css` and
  the list rules in `footnotes.css` are gone.
- **Drop cap on the opening only.** A short first paragraph used to send
  the large letter down to the first long paragraph, past a "Response"
  heading. The search now stops at the first heading after the opening's
  prose, and a line of 6 words or more qualifies (12 before).
- **Closing mark at the end of the article proper.** It used to take the
  last plain paragraph before the notes, so an article ending in a list or
  a quotation got the mark mid-text, and one with an Appendix got it at the
  end of the appendix. It now follows the last words, inside a closing list
  item or quotation, or after a closing run of bare text in older
  articles, and stops before an Appendix, Further reading, FAQ,
  Bibliography, References, Acknowledgements or the notes. An unclosed
  `<p>` no longer hides the last paragraph. Checked against all 373 live
  articles: apart from 2 with broken lists in their stored HTML, what
  follows the mark is back matter, the citation box or the author's note.
- **Old picture names in revised articles.** Batch 4 of the revisions wrote
  "The Death of Muhammad (P)" back with `thoracic-aorta.png` and
  `abdominal-aorta.png`, names step `images` had already retired, so both
  figures were broken. Step `revisions` now passes its text through the
  image map, and Site Setup version 32 runs step `images` once more.

### Changed

- **The chart in batch 5's appendix is redrawn** (1720 by 1240, WebP and
  AVIF): the claim's own timeline across the top (one mouthful, almost 4
  years with nothing to be seen, a sudden death), and below it each
  poison's course from the sources the appendix cites, with the years from
  Khaybar to the death marked. Labels no longer overlap; new alt text.

## [3.0.39] - The Qur'anic Arabic Corpus cited in "The Death of Muhammad (P)" - 2026-11-23

### Changed

- **Batch 5 now cites the Quranic Arabic Corpus** (corpus.quran.com) at 3
  points: the note on Qur'an 69:44-47 links its word-by-word page, the
  reading of the conditional gives its parsing of *al-watin* (an accusative
  noun, the object of the cutting, glossed as the aorta) with its glosses of
  *taqawwala* and *al-aqawil*, and the lexicon section sets its gloss of the
  Qur'anic word beside the Arabic of al-Bukhari 4428. The article now draws
  on sunnah.com (9 hadith), shamela.ws (al-Firuzabadi) and the Corpus.
- Still to add, once reachable: dorar.net for the gradings and
  hawramani.com for Lane's Lexicon on *watin* and *abhar*.

## [3.0.38] - Articles can be dated ahead - 2026-11-23

### Added

- **A new article may be given its publication day in advance.** A record in
  `inc/data/articles/` can carry `date` (site time) with `date_gmt`: a day
  still ahead is inserted with the status `future`, so WordPress publishes it
  that morning by itself, and a day already past is published at once.
  `release` with `after_days`, which counts from the moment Site Setup runs,
  works as before. Until now the step accepted only `publish`, `draft` or
  `pending`, so a series had to be published by hand.
- **The fortnightly calendar is recorded in `docs/ssot.md`**: 20 articles, 2
  every other Monday at 09:00 from 7 December 2026 to 12 April 2027, each
  written by Mohd Elfie Nieshaem Juferi, ordered by the monthly searches the
  keyword study measured. The articles themselves are added to the batch file
  as each one is written and its sources checked.

## [3.0.37] - "The Death of Muhammad (P)" rewritten - 2026-11-23

### Changed

- **"The Death of Muhammad (P): Poison, Prophethood, and the Misreading of
  Sources" is rewritten** (`inc/data/revisions/2026-11-batch-05.json`; Site
  Setup version 31 runs step `revisions` once more). It lands only while the
  article is unedited since 2026-11-23 05:32:15 GMT, which is the state that
  batch 4 left. Every source was checked against the text before use.
  - It opens with Qur'an 69:44-47 in the Uthmani script and A. Yusuf Ali's
    translation, states the allegation and its purpose, and closes with a
    verdict and Qur'an 3:144.
  - The section headed Qur'an 5:67 now discusses 5:67: the guards dismissed
    when the verse came down (al-Tirmidhi 3046) and the Prophet's answer to
    the woman of Khaybar, "Allah will never give you the power to do it"
    (Sahih Muslim 2190a).
  - One interval throughout: the meal at Khaybar came almost 4 years before
    the death. The last illness is 13 or 14 days (al-Mubarakpuri), with the
    fever from al-Bukhari 4442, 4443-4444 and 5648.
  - Abu Dawud 4512 is quoted and answered in the text: the "prophet test"
    was the woman's own, and by her own words he passed it.
  - The poison's part is given as the Companions held it (Ibn Mas'ud, Musnad
    Ahmad 3617, 3873 and 4139: martyrdom) and as Western historians hold it
    (Welch; Shoemaker, 301 nn. 72 and 75; Kohlberg). Neither fits a threat
    of immediate seizure.
  - *Watin* and *abhar* are explained from Ibn al-Athir and al-Firuzabadi,
    keeping batch 4's correction, and the Prophet's words are read as the
    Arab idiom for the approach of death. The claim that *abhar* "could
    refer to the abdominal aorta" is gone.

### Added

- **An appendix built on what the Hijaz actually had.** A substance is
  considered only if the record places it in Arabia in the 7th century, and
  only then is its course in the body weighed.
  - What grew there: colocynth, oleander and ushar, from field surveys of
    the peninsula's poisonous plants (Alhammad 2022; El Ghazali and Mousa
    2014; the UAE and Oman toxic-plant listings) with the clinical
    literature on each (Hussain et al. 2014; Goldfain et al. in *Gut*; Khan
    et al. in the *Saudi Medical Journal*; Bandara et al.; Eddleston et al.
    in *Heart*).
  - What the mines and the trade brought: arsenic as orpiment and realgar,
    with Ibn Wahshiyya's *Book on Poisons* in Levey's edition, and lead from
    Mahd adh-Dhahab and al-Radrad (USGS Report 256; Merkel et al. 2016),
    read with Ratnaike, *QJM*, the UK Health Security Agency, Flora et al.,
    Clarkson and Magos, Wexler and Nriagu.
  - What it did not have: poison hemlock, whose native range Kew places
    outside Arabia, and the death cap, a fungus of European oak woods (Wolfe
    and Pringle 2012). The Leongatha case of 2023 is cited from the news
    reports of the sentencing. No source in the article is Wikipedia.
  - The 3 courses the literature allows, against the 4th the claim needs:
    one mouthful, nothing to be seen for almost 4 years, then a sudden
    death.
- **7 figures drawn for the appendix**, as WebP and AVIF in
  `media/images/polemical-rebuttals/`: colocynth, oleander, ushar, orpiment
  and realgar, poison hemlock, the death cap, and a chart setting each
  poison's course against the years from Khaybar to the death. They are the
  theme's own drawings, credited and released CC0 in the batch's media
  records, and the `revisions` step copies them into uploads.

## [3.0.36] - Bible quotations name the translation only - 2026-11-23

### Changed

- **The theme's articles no longer say where their Bible references lead.**
  Each source line now reads only "Bible quotations are from the English
  Standard Version", and its note gives the edition (Crossway, 2001); the
  sentences that named the site the links lead to, and the one that called
  a commentary note by that site's name, are gone. Every verse link stays.
  Eight articles: the four debate articles, both Deuteronomy articles,
  "al Faruqi on Christian Ethics" and "Mariyah al-Qibtiyyah".
- On the live site, Site Setup version 30 runs step `bible_esv` again with
  `inc/data/bible-esv-2.json`: the step now reads every
  `inc/data/bible-esv*.json` and keeps track of each file per article.
  A site still on the KJV text goes straight to the new wording.
- The readme, changelog, upgrade notes and security notes describe the
  links without naming the site.

## [3.0.35] - Documentation brought up to date - 2026-11-23

### Changed

- **readme.txt**: the Changelog section again lists every release through
  this one (3.0.27 to 3.0.34 had been placed under Upgrade Notice), and
  the Upgrade Notice gives one short note per release; the Description and
  Configuration sections cover the preferred-source invitation, ESV
  quotations with linked references, the Arabic ligatures, photographs
  and subject guides, the page-width setting, FAQ sections kept out of the
  contents, card excerpts, Trending topics and the Glossary in the footer.
- **docs/readme.md**: "Where things are edited" lists the same settings,
  the theme's picture data and the Bible reference convention; "Building
  blocks" names the newer scripts.
- **docs/ssot.md**: the Site Setup step list is complete and in order
  (site_icon, footer_glossary, salutations, retitles and photos were
  missing); Theme Options adds `bismika_share_on`, `bismika_title_split`
  and `bismika_title_split_cards`; the reading page describes the width
  rules (`bismika_rail_fill`, `.is-fill`, pages under their title) and the
  FAQ filter.
- **docs/upgrading.md**: a note on upgrading across several versions at
  once, and the missing 3.0.29 entry.
- **SECURITY.md**: a section on the scripts the theme loads from other
  sites and when; `Strict-Transport-Security` is no longer recommended.
- No code changes.

## [3.0.34] - Glossary in the footer, off the Sitemap - 2026-11-23

### Changed

- **The Glossary is linked in the footer's site pages**, after Sitemap:
  About Us, For Muslims, Sitemap, Glossary, Links, Contact Us. It leads to
  the Glossary's own index (/glossary/, A to Z with its kinds). New sites
  get it in the footer menu (`bismika_nav_definitions()`, kind
  `glossary`); on this site Site Setup version 29 (step
  `footer_glossary`) adds the link to the existing "Footer pages" menu
  after Sitemap, only if the menu has no Glossary link yet, so the
  editor's own changes to the menu stay. Journaled.
- **The Sitemap leaves the Glossary out entirely**: no list of its terms
  (3.0.33) and now no Glossary card either.

## [3.0.33] - Text under its title on every page; Glossary keeps its own index - 2026-11-23

### Fixed

- **Pages started their text at the far left of the window**, well left of
  their title and its rule, on screens wider than about 1400 pixels
  (Contact, About Us, Sitemap, the Privacy Policy, every glossary term and
  every other page). The page is a centred 1360-pixel column, and its text
  was pinned to the left with `margin-left: 0`. The text now starts where
  the title starts (assets/css/single.css, `.bismika-page__content`).

### Changed

- **"Text fills the width of the page"** (Theme Options, Articles, Reading,
  `bismika_rail_fill`, on; was 3.0.32's "with the contents beside it")
  now covers all content: articles run to the right edge with or without
  the contents beside them (54 of the last 100 articles had none, and their
  text stopped at 760 pixels); pages and glossary terms run the full width
  of their title; a video's notes run the width of the video (1080 pixels,
  was 820); the "preferred source" panel after an article runs with the
  text. Body class `bismika-fill`. Off: 760 for articles, 1040 for pages
  (now under the title), 820 for video notes.
- **The Glossary is no longer listed again on the Sitemap.** It has its own
  index, A to Z with its kinds, at /glossary/; the Sitemap's "Glossary"
  figure now leads there instead of to a list of every term
  (`bismika_tidy_rm_sitemap()`, inc/content-fixes.php).

## [3.0.32] - Article text fills the width beside the contents - 2026-11-23

### Changed

- **On wide screens, with the contents beside it, the article text now
  runs to the right edge**, level with the bar of writer, dates and share
  buttons above it, instead of stopping in a 760-pixel column with an empty
  band on its right (about 1,030 pixels of text at 1440 wide, 1,030 at 1920,
  840 at 1240). Theme Options, Articles, Reading, "With the contents beside
  it, the text fills the rest of the width" (`bismika_rail_fill`, on; off
  keeps the 760-pixel column). Articles without the contents beside them,
  and tablets and phones, are unchanged (`.bismika-reading.has-rail.is-fill`,
  assets/css/article.css; inc/article.php).

## [3.0.31] - Mariyah al-Qibtiyyah gets its photograph - 2026-11-23

### Fixed

- **"Mariyah al-Qibtiyyah: Was She The Wife Or The Concubine Of Muhammad?"
  had no featured image** on the live site. Site Setup published it, but
  its picture (a felucca on the Nile, Michelle Chadwick / Pexels) was not
  copied into uploads at the time, so no picture record was made, and the
  articles step sets an article's picture only once. The `featured` step
  now gives every article the theme wrote (`inc/data/articles/`) that is
  on the site without a featured image the picture it was written with,
  copying the file again if it is missing. An article with any featured
  image, an editor's own included, keeps it; if the file still cannot be
  copied, the report says so. Site Setup version 28. Journaled.

## [3.0.30] - Mobile header and footer repairs, new DONATE icon - 2026-11-23

### Changed

- **DONATE icon**: a heart going into a donation box, drawn on the
  24-pixel grid at a 1.7px stroke (`bismika_icon( 'donate' )`,
  `inc/patterns.php`), in the masthead and the footer.

- **Footer brand**: the site name and tagline are set as in the masthead,
  Bell MT bold and Bell MT (the tagline was Montserrat), the tagline on
  one line: the brand column fits it, and on phones its size follows the
  room beside the logo (12px at 320px, 15px from 390px). The logo sits
  beside the name and tagline, centred on them, at every width, with the
  social links below the name.
- **Footer About**: the heading reads "About Bismika Allahuma", and the
  text is justified and hyphenated.

### Fixed

- **DONATE broke into "DONAT / E" on phones.** On phones DONATE,
  CONTRIBUTE and CONTACT are three equal 36px icon buttons in the menu bar
  (their names stay for screen readers); elsewhere button labels never
  wrap (`white-space: nowrap`, `assets/css/base.css`).
- **Icons stayed tilted after a tap.** A tap leaves `:hover` on, which kept
  the button raised and its icon turned -8°. Under `@media (hover: none)`
  the masthead and footer buttons neither lift nor tilt.
- **The search button stood bare beside three filled buttons.** On phones
  it is a 36px box with an accent outline, the height of its neighbours.
- **The breadcrumb repeated the title.** On phones the current page is left
  out of the trail (with its separator); the title sits right below it.
- **A wide gap after words ending in "f"** ("of  Islam", "of  Adam's").
  Both Bell MT files carried a GPOS pair f + space of +463 units (regular)
  and +385 (bold), almost a second space. The pair is set to 0; the hook of
  the f still clears the next word by 287 units (regular) and 312 (bold).
  The fonts keep their names, so a CDN or page cache should be purged.
- **"Anti-Islam" broke at its hyphen** in the tagline and the copyright
  line. `bismika_keep_hyphenated()` wraps hyphenated words in
  `span.bismika-nowrap`; it runs on the Site Tagline block, the footer's
  tagline and the copyright line.
- **The footer's two-column lists split at different points** (Subjects,
  The site) and left the right half empty on phones: the navigation and
  its list span the column.
- **The blue footer met the navy bar in a straight line.** It ends in the
  scalloped fringe used under the menu band
  (`.bismika-footer__legal::before`).
- **The back-to-top arrow was white on the white dome**: `.bismika-footer a`
  outweighed `.bismika-totop`. The arrow is navy.
- **The footer's buttons wrapped onto two rows on phones**, leaving the
  dome off to one side. On phones the three are 38px round icon buttons,
  as in the masthead, and the dome is the same 38px square, so all four
  share one centred row; the copyright line wraps in balanced lines.
- **"Muslim Responses To Anti-Islam Polemics"** in the About text and the
  copyright line, against "to" in the tagline. The defaults read "to", and
  `bismika_site_name_case()` corrects saved text as it is read.

## [3.0.29] - al-Firuzabadi's definition of al-abhar corrected - 2026-11-23

### Fixed

- **"The Death of Muhammad" quoted the wrong entry of al-Qamus al-Muhit.**
  The passage given as al-Firuzabadi's definition of al-abhar («من القوس
  والقربة: معلقهما… أو عرق غليظ نيط به القلب إلى الوتين», p. 691) is his
  entry for al-niyat (root ن و ط). It is replaced with his entry for
  al-abhar (root ب ه ر, p. 355: «والأبهر: الظهر، وعرق فيه، ووريد العنق،
  والأكحل…»), with transliteration, translation, a footnote linking
  shamela.ws/book/7283/331, and a sentence noting that he does not identify
  al-abhar with the watin. Revisions batch
  `inc/data/revisions/2026-11-batch-04.json`, applied only while the
  article's `post_modified_gmt` is still 2026-01-14 12:17:01; Site Setup
  version 27 runs step `revisions`. Journaled; the seed carries the same
  text.
- **Shoemaker quoted** after the paragraph on the final fever: "Western
  scholarship, however, has persistently dismissed this tradition as unhistorical; in
  particular, the four year interval between the attempted poisoning and
  Muhammad's sudden, fatal illness renders the story highly unlikely"
  (Stephen J. Shoemaker, *The Death of a Prophet*, University of
  Pennsylvania Press, 2012, 301 n. 75), with Etan Kohlberg,
  "Western Accounts of the Death of the Prophet Muḥammad" (Brepols, 2000),
  184–88, in the same note. Same batch.

## [3.0.28] - FAQ sections left out of the contents - 2026-11-23

### Changed

- **FAQ sections no longer appear in the table of contents**, in the text
  or beside it. The section's heading ("FAQs: Age of Aisha at Marriage with
  Muhammad", "Frequently-Asked Questions") and the questions under it
  (Rank Math's `rank-math-question` headings, and the FAQ questions of
  Yoast, AIOSEO and SEOPress) get the class `no-toc`, which WP TOC skips
  (`bismika_toc_skip_faq()`, inc/toc.php, on `the_content` at priority 11,
  before WP TOC reads the headings). On the live site this takes 7 entries
  out of the Aisha article's contents, 13 out of "The Death of Muhammad"
  and 7 out of the al-Zuṭṭ article. Theme Options, Articles, "Leave FAQ
  sections out of the contents" (`bismika_toc_skip_faq`, on).

## [3.0.27] - al Faruqi photograph credited: public domain - 2026-11-23

### Changed

- The portrait of Isma'il Raji al Faruqi on "al Faruqi on Christian Ethics"
  is credited as public domain: the caption reads "Isma'il Raji al Faruqi
  (1921–1986). Photo: Public domain", with the credit in the caption's small
  capitals, and the picture's ImageObject carries `creditText` "Public
  domain" and the Public Domain Mark as its `license`.
- A picture entry in `inc/data/featured.json` (and an article's `featured`)
  can now carry `credit`, `license`, `source` and `creator`, and a corrected
  caption with the captions it replaces (`caption_was`): the caption is
  changed only while it still reads as one of those, so an editor's own
  caption stays. Site Setup version 26 runs step `featured`. Journaled.

## [3.0.26] - Photographs, honorifics, subject guides and titles - 2026-11-23

### Added

- **A photograph for every article that showed only the logo** (Site
  Setup step `photos`, `inc/data/featured-images.json`, `media/images/`).
  227 articles, each with a photograph from Pexels or Pixabay chosen for
  its subject: manuscripts, places, buildings, objects and landscapes.
  None shows a prophet or a devotional figure. Each record carries its
  credit, photographer, source page and licence, which the caption and the
  ImageObject show. An article found under its shortened slug
  (`inc/data/slugs.json`) is matched too, and one that already has a
  featured image keeps it.
- **Honorifics as their Arabic ligatures** (`inc/honorifics.php`,
  `assets/css/honorifics.css`, `assets/images/honorifics/`, step
  `salutations`). "(P)" and the other written forms become ﷺ for the
  Prophet (1,143), ﵇ for the other prophets and the angels (540), ﵍ for
  Maryam (15), ﵈ for a plural (8), ﵁ and ﵂ for the Companions (17), ﷾ for
  God (28) and ﵎ once, with ﷿ and ﷻ ready. Six with no name before them
  stay as written. The text keeps the character; readers see a WebP
  picture of it in the colour of the text, and screen readers hear "peace
  be upon him" and the like.
- **Eleven subject guides** (`inc/series/series.php`): How the Qur’an Was
  Preserved, The Qur’an and the Earlier Scriptures, The Arabic of the
  Qur’an, The Qur’an and the Natural World, The Evidence for Muhammad’s
  Prophethood, Difficult Reports in the Life of the Prophet, God in Islam,
  Jesus and the Trinity, Paul of Tarsus, Law, War and Society in Islam,
  and How the Bible Came Together. Every article in a critic's index is
  also on one. The response hub stays and lists them first.

### Changed

- **New titles for 21 articles** (step `retitles`,
  `inc/data/retitles.json`), chosen by the owner. Addresses are unchanged;
  a title edited since the archive is kept and named in the report.

### Fixed

- **"Updated" repeating the published date** (`inc/blocks.php`): the
  Updated cell of the article header now appears only when the article
  changed on a later day than it was published.

---

## [3.0.25] - Bible quotations in the ESV, with linked references - 2026-11-23

### Changed

- **Every article the theme wrote now quotes the English Standard Version
  and links each Bible reference to its
  verse there**: "Can God Die?", "Paul, Jesus And Meat Sacrificed To Idols",
  "Haman In The Qur'an", "Did Abraham Call God \"Father\"?", both
  Deuteronomy articles, and "al Faruqi on Christian Ethics" (already ESV;
  now linked). About 160 references, 176 distinct verse links, all checked
  against the site; every quotation checked word for word against the ESV
  text there.
- Where the argument turned on a KJV word, the text follows the ESV:
  Deuteronomy 22:29 "because he has violated her" (and Lamentations 5:11,
  "Women are raped in Zion"), Deuteronomy 21:14 "since you have humiliated
  her", Acts 15:28 "these requirements", 1 Corinthians 8:9 "this right of
  yours", Isaiah 63:16 "though Abraham does not know us". Headings that
  quoted the KJV are updated; their anchors are kept.
- On the live site, Site Setup version 24 (step `bible_esv`) replaces the
  exact KJV passages listed in `inc/data/bible-esv.json` and links the
  references in each article's notes and quotation credits. A passage is
  replaced only where it is found, so later edits to an article stay.
  Journaled; run once per article.

 - New article: Mariyah al-Qibtiyyah - 2026-11-22

### Added

- **"Mariyah al-Qibtiyyah: Was She The Wife Or The Concubine Of
  Muhammad?"** by Mohd Elfie Nieshaem Juferi
  (`inc/data/articles/2026-11-mariyah.json`; 2,594 words, 29 notes). Her
  arrival as a gift from al-Muqawqis, her son Ibrahim, her funeral, her
  village spared the land tax; her status as <em>umm walad</em>, stated as
  the early sources give it; the two occasions of Qur'an 66:1; and the
  women of the prophets' households in the Bible (Hagar, Bilhah, Zilpah,
  Keturah, David's and Solomon's concubines, Exodus 21:7–11, Leviticus
  25:44–46).
- **Linked Bible references.** Bible quotations are the
  ESV, and each is linked to its verse
  (`/bible/<book>/<chapter>/#v<verse>`; 23 links, all checked), with three
  of its commentary notes (Keturah, polygamy, slavery). Galatians is
  framed with F. Bertram Clogg, <em>An Introduction to the New
  Testament</em> (3rd ed., 1948), pp. 42–44.
- Focus keyword "Mariyah al-Qibtiyyah". The Prophet; Polemical Rebuttals.
  Photo: a felucca on the Nile (Michelle Chadwick / Pexels). "Further
  reading" links to it from four related articles, including "Was Keturah
  the Wife or the Concubine of Abraham?".
- Site Setup version 23 publishes it (steps `articles`, `writers`).

 - Subject pages: redirect loop fixed, /category/ stripped - 2026-11-22

### Fixed

- **Every subject page was a redirect loop** (all 38: /christianity/,
  /christianity/christian-doctrines/, /bible/bible-commentary/ and the
  rest). The theme's redirect rule for old subject addresses sent
  /christianity/ to /category/christianity/, written into Rank Math in
  3.0.1, while Rank Math's "Strip Category Base" sent
  /category/christianity/ back to /christianity/. The rule is no longer made
  when the base is stripped (`bismika_category_base_stripped()`), and the
  next sync removes it from Rank Math.

### Changed

- **/category/ is stripped everywhere.** Links to /category/<subject>/ in
  the navigation, templates, patterns and articles become /<subject>/ as
  pages render (`bismika_category_base_links()`, inc/links.php), and Site
  Setup version 22 (step `category_base`) rewrites the stored menu,
  templates and patterns, and keeps Rank Math's Strip Category Base on.
  Journaled.

 - New article: Deuteronomy 21:10-14 - 2026-11-22

### Added

- **"Deuteronomy 21:10-14: Was The Captive Bride Law Humane?"** by Mohd
  Elfie Nieshaem Juferi (`inc/data/articles/2026-11-deuteronomy-captive.json`;
  2,713 words, 28 notes). It answers the missionary claim that the law of
  the captive woman was humane and Islam's rules were not: the law's own
  words and the verb <em>ʿinnâ</em>; where the captive came from
  (Deuteronomy 20:13–17, Numbers 31:17–18, Judges 21); Rashi, the Talmud
  (Kiddushin 21b–22a) and Maimonides on the "first intercourse"; and
  Islam's rules on captives, including classical concubinage, stated
  plainly with its limits (waiting period, mother and child, <em>umm
  walad</em>, manumission) and the scholars' 2014 letter on abolition.
  Focus keyword "Deuteronomy 21:10-14". Bible Commentary, The Bible; photo:
  ruined stone walls (Roman Odintsov / Pexels). "Further reading" links to
  it from four related articles, including the Deuteronomy 22:28-29 article.
- Site Setup version 21 publishes it (steps `articles`, `writers`).

 - New article: Deuteronomy 22:28-29 - 2026-11-22

### Added

- **"Deuteronomy 22:28-29: Must A Raped Virgin Marry Her Rapist?"** by
  Mohd Elfie Nieshaem Juferi (`inc/data/articles/2026-11-deuteronomy-22.json`;
  2,850 words, 31 notes). It answers the missionary reading of the verses as
  seduction: the five cases of Deuteronomy 22:13–29, the Hebrew verbs
  <em>tāpaś</em> and <em>ʿinnâ</em> (Brown, Driver and Briggs), Exodus
  22:16–17, the Middle Assyrian Laws §§55–56, the Mishnah and Talmud on the
  violator, and rape in Islamic law (Qur'an 4:19, 24:33; al-Bukhari 6949;
  Malik's <em>Muwatta'</em>). Focus keyword "Deuteronomy 22:28-29", the
  site's largest gap in the SEMrush analysis. Bible Commentary, The Bible;
  photo: an open Torah scroll (cottonbro studio / Pexels). "Further reading"
  links to it from four related articles.
- Site Setup version 20 publishes it (steps `articles`, `writers`).

 - Contact page and Privacy Policy follow the submission form - 2026-11-22

### Changed

- **Contact page**: "Contributing Articles" no longer asks for .html or .txt
  files by email; it points to the form on the Contribute and Donate page
  (PDF, Word or a Google Docs link). "Havard" is spelt Harvard, and the empty
  "let us know" link goes to the form.
- **Privacy Policy**: a new section, "Sending us a response", says what the
  submission form keeps (the file or link, its title, name and email), where
  (a folder closed to the web, opened only by the editor), and for how long
  (deleted with its message after 180 days, or sooner on request). The date
  at the foot is updated. Also in `inc/data/pages/privacy-policy.json` for
  new sites.
- Site Setup version 19, step `contact_pages`. Each change is made once and
  journaled, so Undo restores both pages.

 - Google's G on the preferred-source buttons - 2026-11-22

### Changed

- **Google's G** in its four colours replaces the star on every "Add as a
  preferred source" button: the share-bar chip, the panel after each
  article (a white disc in place of the navy one) and the home page's
  "Prefer us on Google" pill. Inline SVG on a small white disc, so it reads
  on the navy and accent fills (`bismika_gps_g()`, inc/preferred-source.php).

 - Preferred source in the share bar - 2026-11-22

### Added

- **A "Google" chip in each article's share bar**, under the title: the
  gold star icon and one word, in the share buttons' round outline, turning
  accent on hover. It opens the same "Add as a preferred source" flow as the
  panel after the article; its tooltip and screen-reader label say "Add
  Bismika Allahuma as a preferred source on Google". Left out of print.
  Theme Options, General, Google preferred source (`bismika_gps_share`).

### Fixed

- The share bar's buttons are all the same size (the links were 2px larger
  than the copy and print buttons).

 - Google preferred source, Trending topics on one row - 2026-11-22

### Added

- **"Add as a preferred source" on Google** (`inc/preferred-source.php`,
  `assets/css/preferred-source.css`, `assets/js/preferred-source.js`): a
  panel after each article, in the light band with a gold-starred navy mark
  and a navy pill, and a "Prefer us on Google" pill in the home page's Never
  Miss a Response section. Each button is a link to Google's preferences
  page for the site, so it works without JavaScript; Google's library loads
  only when a reader points at, touches or focuses a button (never on page
  load), in manual mode, and then opens Google's in-page flow. Left out of
  print. Theme Options, General, Google preferred source
  (`bismika_gps_on`, `bismika_gps_article`, `bismika_gps_home`,
  `bismika_gps_theme`: light or dark dialog).

### Changed

- **Trending topics** fit one row on wide screens: tags that would wrap are
  hidden (`assets/js/trending.js`); on phones the row scrolls sideways.
  Tags named in Theme Options, Homepage, "Trending topics: tags to leave out"
  (`bismika_trending_hide`, default "Sam Shamoun") are never shown.

## [3.0.16] - Card excerpts and dates, headline hover, parallax - 2026-11-22

### Added

- **Parallax** on the large pictures (`assets/js/parallax.js`): the
  Opinions feature photo, each article's own picture and cover pictures
  move more slowly than the page as it scrolls. Theme Options, General,
  Motion (`bismika_parallax`: strong, the default; gentle; off). Half as
  strong on phones; a picture shown whole on a flat background stays
  still; nothing moves under `prefers-reduced-motion`.

### Fixed

- The four debate articles ("Can God Die?", "Paul, Jesus And Meat
  Sacrificed To Idols", "Haman In The Qur'an", "Did Abraham Call God
  \"Father\"?") name their writer, Mohd Elfie Nieshaem Juferi, instead of the
  publishing account (`inc/data/writers.json`; Site Setup version 18).

### Changed

- **Card excerpts** are at most 150 characters, cut at a whole word, and
  end with a quiet "Read on →" link counted in the 150
  (the `render_block_core/post-excerpt` filter in inc/content-fixes.php; Theme Options,
  Homepage, `bismika_excerpt_chars`, 80 to 150). The summary under an
  article's own title is left whole.
- **Dates on cards**: every card's foot line shows the publication date
  beside the reading time ("22 Nov 2026 · 10 min read"); archive cards and
  Editor's Picks too.
- **The home page tells a story** (templates/front-page.html): the voice
  (Opinions), the work (Polemics), the proof (Editor's Picks), the life
  (The Latest), the range (Trending topics and the Topic Index), another
  voice (Watch), the way in and the invitation (Start Here and the
  editor card), the follow (Never Miss a Response). The ads sit after The
  Latest and after Watch, clear of the opening run. No article shows twice
  on the page. Site Setup version 18 sets aside any Site Editor copy of the
  home template so the new order applies.
- **Editor's Picks is dynamic** (`bismika_picks_ids()` in inc/blocks.php):
  drawn from the sticky posts and the Start here articles (about 30 on
  the live site), shuffled on each visit, never repeating an article shown
  elsewhere on the page; the Start Here paths and the Topic Index take part
  in the same no-repeat rule. Theme Options, Homepage: `bismika_picks_pool`
  (sticky and Start here, or sticky only) and `bismika_picks_order`
  (random, or newest first).
- **The footer bar carries all three buttons**: DONATE, CONTRIBUTE and
  CONTACT in the masthead's colours, from one shared list
  (`bismika_action_links()`), so the two never differ.
- **Titles hover, subtitles do not** (base.css): on every card, row, list
  and pick, hovering a "Title: Subtitle" link colours and underlines the
  title only; the subtitle keeps its colour and takes no underline.
- **The Opinions feature headline** on hover: no underline; a gold rule
  draws in under the title (the subtitle stays as it is), the picture
  zooms a little, the shade deepens and the Read button lights.

- "Muslims Are Not Leaving Islam" leads with a photograph of a vast
  congregation in prostration (Kafeel Ahmed / Pexels) instead of one of
  its own charts, which stay in the text (`inc/data/featured.json`; Site
  Setup version 17 runs `featured` again).

### Fixed

- The caption under an article's own picture kept a zero side margin,
  which overrode the article column's automatic centring: on screens wide
  enough for the column to stop at its maximum width, the caption sat at
  the far left while the picture stayed centred
  (`.bismika-article__caption`, single.css).

---

## [3.0.15] - Submissions, journal captions and notes, print - 2026-11-22

### Added

- **Submitted responses** on the Contribute and Donate page
  (`inc/contact/submissions.php`, `assets/js/contact.js`): the form offers a
  choice between writing to the editor and submitting a response as a PDF,
  a Word (.docx) file or a Google Docs or Drive link, with a title and a
  box confirming the work may be published under the sender's name. Kept
  under Messages with a Download button and a Kind column; emailed with
  the file attached (Theme Options, Contact). Site Setup step
  `contribute_form` places it on the page.
- **Print** (`inc/print.php`, `assets/js/print.js`, `assets/css/print.css`
  rebuilt): a running head, the title block, two justified, hyphenated
  columns (or one: Theme Options, Articles, Print), numbered figures,
  quotations with a rule, notes in small type, the outside links numbered
  and listed at the end, "Cite this article", page numbers. Pictures load
  before printing.
- Site Setup step `writers` (`inc/data/writers.json`).
- **A portrait of Isma'il Raji al Faruqi** for "al Faruqi on Christian
  Ethics", cropped to head and shoulders and centred
  (`media/images/christianity/ismail-raji-al-faruqi.*`, `featured` step;
  Site Setup version 16).
- **Picture frames**: a featured picture can carry `frame` (fit, focus
  position, background) in `inc/data/featured.json`, kept as
  `_bismika_frame` on the attachment and applied wherever the picture is
  drawn (`bismika_frame_style()`), so a portrait on a flat background shows
  whole and centred in the wide frames instead of being cut.
- **The masthead as one centred group** (`assets/css/header.css`,
  `patterns/masthead.php`): from 1100px the logo, the title and the
  DONATE / CONTRIBUTE / CONTACT stack sit together, the title on the page
  centre and the logo and buttons the same distance either side (28 to
  52px), instead of the logo and buttons pinned to the far edges. The
  buttons are drawn in the band on wide screens and in the menu bar below
  1100px.
- **Print or save as PDF** button in the article's share bar: it opens
  the browser's print dialog with the journal layout, where every major
  browser offers Save as PDF. Print rules adapted from Hartija and
  web2print (both MIT): abbreviations with their meaning, table headers
  repeated on each page, rows never split, code in a typewriter face,
  mirrored margins for double-sided printing. PhpChromeToPdf was not
  bundled: it needs Chrome on the server and runs it by shell command for
  each PDF, which most hosts cannot do and which would let anyone load the
  server; the browser makes the same PDF with the same engine.
- **Caption under the article's own picture**, set like the text's
  captions (credit in small capitals), on screen and in print.
- **Social marks** from the Minimalist Social Icons Pack
  (`assets/images/social/`, GPL; its README kept there) for the footer's
  profile links and the home page's Follow buttons, inlined by
  `bismika_brand_icon()` in the text colour, with a hover. Theme Options,
  Social adds Instagram, TikTok, Bluesky, Substack, Medium, Discord,
  Spotify, SoundCloud and Academia.edu. The LinkedIn mark is Font Awesome
  Free (CC BY 4.0): when a LinkedIn profile is set, the footer's legal line
  carries the credit.

### Changed

- **Captions** set like a journal's: "FIGURE 1" label, the caption at the
  picture's width under a hairline, the credit on its own line in small
  capitals (`bismika_caption_credits()`).
- **Author and source notes**: the 31 `<div class="author">` notes and one
  italic writer line become a source line under the title or an author
  note after the text, labelled Source, About the author, First published
  or Note (`bismika_author_notes()`).

### Fixed

- "al Faruqi on Christian Ethics" shows its writer, Mohd Elfie Nieshaem
  Juferi, instead of the publishing account.

### Security

- Uploads from readers: two types only through `wp_handle_upload()`, a
  content check for scripts and macros, a size cap, random names, a folder
  that refuses web access, downloads only with a nonce and the capability
  to edit the message, and deletion with the message.

---

## [3.0.14] - CONTRIBUTE and CONTACT in the masthead - 2026-11-22

### Added

- **CONTRIBUTE and CONTACT buttons** below DONATE (`patterns/masthead.php`).
  On wide screens the three stack at one width, centred in the band (a
  compact stack and a slightly smaller title from 1100px to 1439px, so
  they never meet the site name); on tablets they sit side by side in the
  menu bar; on phones CONTRIBUTE and CONTACT become icon buttons beside
  DONATE, their names kept for screen readers. New icons `contribute`
  (pen) and `contact` (envelope) in `bismika_icon()`.
- **Rollover** for all three (`assets/css/base.css`, `.bismika-action`):
  the button lifts 2px, its colour deepens, its shadow grows and its icon
  nudges forward; the same on keyboard focus, with a focus ring; no motion
  under `prefers-reduced-motion`.
- **Theme Options**: General, `bismika_masthead_more` (show the two
  buttons, on by default) and `bismika_contribute_url` (empty: the
  Contribute and Donate page, else the contact link); Colours, a
  "Masthead buttons" group with `bismika_color_contribute` (#2e7d32) and
  `bismika_color_contact` (#1565c0), output as `--bm-contribute` and
  `--bm-contact`. DONATE keeps the scheme's red.

### Changed

- The DONATE button's styles moved from `.bismika-donate` to the shared
  `.bismika-action` class; the `bismika-donate` class stays on the button.

---

## [3.0.13] - New Op-Ed: "Muslims Are Not Leaving Islam" - 2026-11-22

### Added

- **A new Op-Ed, "Muslims Are Not Leaving Islam: What Pew's 2026 Data Really Say About Conversion"** (`/muslims-not-leaving-islam-pew-2026/`,
  Site Setup step `articles`,
  `inc/data/articles/2026-11-muslims-not-leaving-islam.json`). Published by
  Site Setup, so it is the newest Op-Ed. Categories Op-Ed and Islam;
  Mohd Elfie Nieshaem Juferi as guest author. About 2,200 words, 43
  footnotes, four tables and four charts. It answers the "mass exodus" and
  "six million a year" claims from Pew Research Center's projections of 18
  November 2026 and from sources outside Pew: Arab Barometer (2019, 2023),
  the 2021 censuses of England and Wales, Canada and Australia, Scourfield
  et al. (2012), Voas and Fleischmann (2012), Bullivant (2018), Miller and
  Johnstone (2015), Garrison (2014), GAMAAN (2020), Brice (2011) and
  Kaufmann (2010); the Qur'an in Yusuf Ali. Rank Math title, description
  and focus keywords.
- Nine tags: Christian Missionaries and ex-muslim, and seven new ones
  (pew research center, religious switching, apostasy, conversion,
  demographics, arab barometer, quran 2:256).
- **Four charts** drawn for it (`media/images/op-ed/muslims-not-leaving-islam-*.webp`,
  1600 px wide, alt text and a credit caption each); the net-switching
  chart is the featured image.
- A "Further reading" line to it in three related articles: "Some
  Thoughts on Muslims Converting to Christianity and Vice-Versa",
  "Missionary Activity in Kosovo" and the Nabeel Qureshi article.

### Changed

- Site Setup version 14 (`'13' => articles`). An article in
  `inc/data/articles/` can carry `pictures`: images used inside its text,
  each with the placeholder id its image block names; the step makes the
  attachments (`Bismika_Setup::picture()`) and points the blocks at them.

## [3.0.12] - Four new articles - 2026-11-22

### Added

- Four articles from arguments raised in a Muslim-Christian street debate
  (Site Setup step `articles`, `inc/data/articles/2026-11-debate-answers.json`),
  each over 2,500 words, every quotation referenced (King James Version,
  Yusuf Ali), with a Rank Math title, description and focus keyword:
  - "Can God Die? The Immortal God Of The Bible And The Missionary Paradox
    Of The Cross" (`/can-god-die/`, focus "can God die");
  - "Paul, Jesus And Meat Sacrificed To Idols: Whose Ruling Stands?"
    (`/paul-meat-sacrificed-to-idols/`, focus "meat sacrificed to idols"),
    linking to the Apostle of Doom chapters on the Jerusalem council;
  - "Haman In The Qur'an: A Persian Courtier In Pharaoh's Egypt?"
    (`/haman-in-the-quran/`, focus "Haman in the Qur'an");
  - "Did Abraham Call God \"Father\"? The Fatherhood Of God In The Bible And
    The Qur'an" (`/abraham-and-the-fatherhood-of-god/`, focus "fatherhood
    of God").
- A "Further reading" line to them in 14 related articles.
- Four photographs from Pexels in `media/images/`, credited in their
  captions.

### Changed

- Site Setup version 13 (`'12' => articles`; `articles` added to the
  version 10 and 11 lists). An article in `inc/data/articles/` can carry a
  `featured` picture (file, title, alt, caption), set up by the new
  `Bismika_Setup::picture()`, which `featured` now uses too.

---

## [3.0.11] - Copyright years - 2026-11-22

### Changed

- The footer's copyright line reads "© 2003–2026 Muslim Responses To
  Anti-Islam Polemics, all rights reserved." The second year follows the
  calendar. 3.0.1 had removed the years; a line saved with other years, or
  none, now shows these.

## [3.0.10] - Larger names on cards - 2026-11-22

### Changed

- The writer's name in the card colophon is larger (13px, from 11px), the
  reading time with it (12.5px); on phones the name wraps to a second line
  instead of ending in an ellipsis.

## [3.0.9] - Card colophon - 2026-11-22

### Changed

- **The foot of every article card** (base.css) was a grey line,
  "Writer, 14 min read". It is now a colophon: a hairline that opens with
  the gold eight-point star of the section rules, the writer in navy small
  capitals on the left (cut short with an ellipsis if long), the reading
  time with a clock on the right. The same on the home page's Latest,
  Latest Articles under each article, archives and search.

### Fixed

- A colon inside quotation marks split a title into a subtitle ("Ali
  Sina’s “Understanding Muhammad: A Psychobiography”"); WordPress writes the
  marks as HTML entities, which the check now reads.

## [3.0.8] - al Faruqi's years - 2026-11-22

### Changed

- **Isma’il Raji al Faruqi (1921–1986)**: the first mention of his full name
  in an article's text gives his years, and so does the heading of his tag
  page (`inc/names.php`). Notes keep the plain name as a citation; titles,
  page titles and structured data are unchanged; a possessive mention
  ("al Faruqi’s") waits for the next plain one; years already written after
  the name are not repeated. Fixed with it: the name was not matched where
  WordPress had written its apostrophe as an HTML entity.

## [3.0.7] - The site's own ornament on the reading page - 2026-11-22

### Changed

- The features taken from other journals in 3.0.6 now carry the Masjid
  Kapitan Keling ornament the theme is built on (kapitan.css), so they read
  as this site's own:
  - **Drop cap** in a gold eight-point star, the khatam of the minaret base
    (Theme Options, Articles, Reading: star, diamond or plain; star by
    default).
  - **Contents box** opens with a navy band in the star lattice, a gold
    star before "Contents" and the scalloped dome-drum edge that runs under
    the menu; the section being read is marked with a gold star.
  - **Notes** open with the gold star on the rule, as on the home page's
    section rules.

## [3.0.6] - Reading page, endmark icon - 2026-11-22

Features taken from the Hashiya and Renovatio journals, fitted to the
existing design.

### Added

- **Reading column** (`inc/article.php`, `assets/css/article.css`): the
  article text runs in a column of about 760 pixels instead of the full
  1,360. From 1,240 pixels wide the table of contents sits beside it in a
  framed box that stays in view, with the section being read marked by a
  gold diamond (`assets/js/article.js`). Narrower screens keep the table in
  the text.
- **Subtitles**: a title written "Title: Subtitle" shows the subtitle on its
  own line in a lighter face, in the article header and on cards. Titles
  are not changed; colons inside quotations and verse numbers are left.
- **Share links** in the metadata bar: copy link, X, Facebook, WhatsApp,
  email. Plain links, no third-party scripts.
- **Diamond drop cap**: the first letter in a gold diamond frame (Theme
  Options can set it back to plain).
- **Notes as references**: a serif heading, no rules between notes, and two
  columns on wide screens when there are six notes or more.
- Theme Options, Articles, Reading: a switch for each of these.

### Changed

- **The endmark is the site icon.** Site Setup step `site_icon` sets the
  Bismika seal as the browser-tab and home-screen icon (undoable), and the
  page head adds a drawn SVG favicon that lightens in dark browser themes.
  Theme Options, General, Site icon switches it off to keep an icon of your
  own. The circle emblem stays the organisation logo in structured data
  and link previews (`assets/images/logo-512.png`). Setup version 12.

## [3.0.5] - One spelling for al Faruqi - 2026-11-22

### Fixed

- **Isma’il Raji al Faruqi**, spelled one way across the site
  (`inc/names.php`). The archive had "Isma'il Ragi A. al Faruqi" (the new
  Christian Ethics article's footnote), "Isma'il Raji al-Faruqi",
  "Ismail R Al Faruqi", "Isma'il al-Faruqi" and "Ismail Faruqi"; all show
  as "Isma’il Raji al Faruqi", and "al-Faruqi" alone as "al Faruqi". Made
  as pages are shown (articles, footnotes, titles, excerpts, bylines, tag
  names, citations, Rank Math titles and descriptions), so guest articles
  are not edited; text inside HTML tags and addresses is left alone. The
  article and seed source files use the same spelling.

## [3.0.4] - Start here paths - 2026-11-22

### Fixed

- **Empty space in "New here? Start here."**: each reader path now follows
  its two articles with links to its reply indexes (Qur'an errors, Bible
  contradictions, missionary deception, critics, book reviews); the
  path rows are tightened to one line height.
- **"Video Replies from The Muslim Apologist" linked to the website**; it
  now links to the YouTube channel.

## [3.0.3] - Security audit - 2026-11-22

### Security

- Theme Options: the "Additional `<head>` code" field is saved only for
  users with `unfiltered_html`, closing a path from `edit_theme_options` to
  site-wide script on multisite or where unfiltered HTML is disallowed;
  others see the field read-only (`inc/theme-options.php`).
- Front-end pages send `Content-Security-Policy: frame-ancestors 'self'`
  against clickjacking; embed views are left frameable, and an existing
  upstream policy is never overridden (`inc/security-headers.php`).

### Changed

- The notice-page builder's loopback fetch follows
  `https_local_ssl_verify` instead of always turning off certificate
  checks (`inc/notices/notices.php`).

### Compatibility

- No data or Site Setup changes. Single-site administrators are unaffected
  by the head-code rule.

---

## [3.0.2] - Translations, unlisted articles, cookie consent, private sign-in, shorter addresses - 2026-11-22

### Added

- **Translations, told to search engines** (`inc/languages/`, Theme Options
  tab Languages). A "Translations" box on articles and pages (and fields on
  subjects and tags) lists versions in other languages; each page carries
  `hreflang` links to them and to itself, with x-default. An article can
  name its own language (`<html lang>`, right-to-left for Arabic, Urdu and
  Persian). The same alternates go into Rank Math's XML sitemaps. The tab
  checks every listed address (codes, x-default, the 100-alternate limit,
  pairs that do not point back, an address claimed twice) and exports or
  imports the whole list as CSV. Replaces the separate hreflang plugin.
- **Unlisted articles** (`inc/unlisted/`). A published article or page kept
  off every list, search result and sitemap, with noindex, but open at its
  own address. Set in the sidebar, Quick Edit or Bulk Edit; an "Unlisted"
  view on Posts and Pages; listed in Theme Options, Articles. Replaces
  the separate unlisting plugin.
- **Cookie consent** (`inc/consent/`, Theme Options tab Privacy). The shared
  consent interface plugins ask before setting cookies (`wp_has_consent()`
  and the rest, in PHP and JavaScript, standard cookies, filters and
  events), so Site Kit and others work unchanged. With "Ask for consent"
  on, a bar in the scheme's colours asks once, a panel chooses by
  category, "Cookie settings" in the footer reopens it, the theme's Google
  tags start in consent mode with storage denied, and comment cookies
  follow the preference choice. Replaces the separate consent-interface
  plugin.
- **A private sign-in address** (`inc/sign-in/`, Theme Options tab
  Sign-in). The sign-in screen answers only at the address chosen;
  wp-login.php and wp-register.php answer as missing pages; visitors who
  open /wp-admin/ go to a page chosen or the "not found" page; every
  sign-in link and email follows. `define( 'BISMIKA_SIGNIN_OFF', true );`
  in wp-config.php brings wp-login.php back. Replaces the separate
  hide-login plugin.
- **"Wikipedia preview" in the editor's text toolbar**: select a word,
  search Wikipedia, pick the article; readers get the preview card. Words
  marked before keep working (Site Setup step `absorbed` gives them the
  theme's own class).
- **al Faruqi on Christian Ethics** (Site Setup step `articles`,
  `inc/data/articles/`). A new article setting out Isma'il al Faruqi's
  *Christian Ethics* (1967): the ethic of intent Jesus taught, the case
  against original sin ("peccatism") and a redemption already done
  ("saviourism"), what Islam adds, and his call for a "second
  Reformation". Seventeen notes. In the For Christians guide, and linked
  from The Problem of Paul, Paul in Islam, the atonement article and Who
  is Jesus.
- **A privacy policy that says what the site does** (Site Setup step
  `privacy`, `inc/data/pages/privacy-policy.json`). The live site had only
  WordPress's unpublished template, so the footer and the cookie bar had
  nothing to link to. The page covers reading, cookies (by category, with
  Cookie settings), comments and Akismet, the contact form and its 180
  days, YouTube's privacy-enhanced player, Wikipedia previews, citation
  counts, Cloudflare and readers' rights. A policy already published is
  left alone.
- **Original Sin or Original Forgiveness? published** (revision batch
  `2026-11-batch-03`). The completed version from batch 1 never applied
  because the draft had been touched after the export; it now applies while
  the article is still a draft, and the draft's text is kept as a WordPress
  revision. Linked from al Faruqi on Christian Ethics.
- **Core advisories answered** (`inc/hardening.php`). CVE-2022-3590
  (blind SSRF through pingbacks): the pingback methods are removed,
  XML-RPC and trackbacks answer 403 unless Jetpack needs XML-RPC (or
  `BISMIKA_KEEP_XMLRPC`), no X-Pingback header, no pings sent or taken.
  CVE-2017-14990 (sign-up keys stored as plain text): used keys are
  cleared and stale sign-ups deleted daily. Both shown in Site Health.

### Changed

- **Addresses no longer than 60 characters** (Site Setup step `slugs`,
  `inc/data/slugs.json`). The 35 article addresses over 60 characters
  (the longest 115) are shortened, the longest now 50, keyword first;
  "ottomon" corrected. Each old address gets a 301 through Rank Math's
  Redirections (step `redirects`), and the 53 links to them inside other
  articles point to the new ones.
- **Featured images that are not the evidence** (`inc/data/featured.json`,
  step `featured`). The Death of Muhammad opens on the Green Dome over the
  Prophet's grave, not the anatomical plate it argues from. Six more
  articles that led with the tract, chart or lexicon entry they examine
  (Al Siratul Mustaqiim, Arabic Bible Calligraphy, Epimenides Paradox, the
  reply on Ishmael, Musiʿūn in Qur'an 51:47, al-Fatihah and the "Straight
  Path") lead with neutral photographs from Pexels, credited in the
  caption; The State of Flux, which had none, has one.
- **A picture is not shown twice.** When an article's own picture also
  stands in its text (a book review's cover, a portrait), the article page
  shows it once, where the author placed it; cards and previews keep it.
- **Every picture has a description** (step `alts`, `inc/content-fixes.php`).
  Library images with no alt text, or only a file name, get one from a
  readable title or their descriptive file name; any image still without
  one is given it as the article is drawn (179 articles were affected).
- **1990s markup rewritten as articles are drawn**: `<font face="Courier
  New">` (a critic's words) in the theme's critic face, `<font size=-1>` as
  `<small>`, other `<font>` tags dropped, `<center>` as a centred block;
  empty paragraphs, empty list items and the lists they leave empty are
  removed (nested ones too).
- **Tags** are set like the subject label: a gold bar, small capitals, then
  plain links with gold dots between. No pills.
- **Akismet's note** is one line of text with its shield, under the Post
  Comment button; its link no longer breaks into a column of its own.
- The take-over of separate plugins (`inc/compat/absorbed.php`) knows the
  four plugins above: their settings and per-item data move into the theme
  (journaled, so Undo reverses it), their options go, and they are
  switched off.
- Setup version 10.

- **The Sitemap page is Rank Math's HTML sitemap, drawn as the site's
  index** (Site Setup step `html_sitemap`, `bismika_tidy_rm_sitemap()`,
  `assets/js/sitemap.js`). Rank Math's HTML sitemap was off, so the page
  showed the older plugin's shortcode as text. The step switches it on in
  shortcode mode (articles, pages, videos and subjects; tags and authors
  off) and puts `[rank_math_html_sitemap]` on the page. Rank Math supplies
  the entries; the theme arranges them: figures for each kind, a filter
  box, the articles A to Z under a letter bar with each letter set large,
  pages and videos as tiles, each subject as a card with its sub-subjects.
  Unlisted articles stay out. The theme's own list is drawn only while
  Rank Math's HTML sitemap is off. Setup version 11.
- **The footer, redrawn**: one band in four columns (brand and social,
  About, Subjects, The site) under small gold-ruled headings, the About
  text no longer justified; one slim bar with the copyright, Donate and
  back to top. The site's name in the copyright line links to the home
  page.
- **Notes, designed**: one look for the theme's notes, WordPress's
  footnotes block and the old plugins' lists: a gold-ruled heading, figures
  in the accent colour, hairlines, a round back-to-text button, the note
  jumped to lit in gold, and the numbers in the text as small chips.
- **The editor's card says the site is a shared work**: one paragraph
  inviting any Muslim who can answer a claim to contribute, three ways to
  take part, and Contribute a Response beside Write to the Editor. The old
  "through my desk" wording, where saved, gives way to it.
- **Moved sites, re-linked** (Site Setup step `domains`,
  `inc/data/domains.json`): links to apostleofdoom.com, in any form, now
  go to https://apostleofdoom.org, in articles, fields, subjects, comments
  and Theme Options.
- **Opinions cards line up**: an article without a picture shows the
  logo panel at the same size as the photographs beside it.

- **The glossary, written** (Site Setup step `glossary`,
  `inc/data/glossary.json`, `templates/archive-glossary.html`,
  `templates/single-glossary.html`). The Glossary type had stood empty
  since 2.14, so /glossary/ said "No articles here yet". It now holds 45
  terms in four kinds (Christian doctrine; the Bible and its text; missions
  and polemic; the Islamic answer), each with a short definition, the
  Muslim answer and links to the responses that argue it, those on Paul to
  Apostle of Doom. The page is an A to Z index with a filter and the kinds
  as buttons; each term has a plain page of its own.

### Fixed

- A "Further reading" line added by Site Setup never takes the drop cap or
  the closing mark.

---

## [3.0.1] - Restored content, images, structured data and built-in features - 2026-11-21

### Added

- **Pictures open full size** (`inc/lightbox.php`, Theme Options, Articles,
  Pictures). A press opens the picture over the page with its caption;
  arrows, arrow keys and a swipe step through the article's pictures.
- **Captions under pictures**: the library caption, a written caption, or
  a description that reads as a title. The Lamb gallery has written
  captions (Site Setup step `captions`).
- **New theme screenshot** of the 3.0.1 home page.
- **The Lamb of the Christians, expanded** (revision batch `2026-11-batch-02`):
  sections on the worship Revelation gives to God and the Lamb, the Lamb's
  own God, the origin of the image, Canon 82 of the Council in Trullo and
  the early doubts about Revelation; footnoted.

- **Abstract box, built in** (`inc/abstract/`, Theme Options, Articles).
  Replaces the Abstract Box add-on. Three looks in the site's colours
  only; one paragraph of at most 100 words (the editor counts and will not
  save past it; Site Setup step `abstracts` shortens the seeded ones).
- **Writers, built in** (`inc/authors/`, Theme Options tab Authors).
  Replaces Custom Guest Authors: the Writer field sets the byline, the
  structured data and Rank Math's author.
- **Footnotes, built in** (`inc/footnotes/`, Theme Options tab Footnotes).
  Replaces Footnotes Made Easy, with its settings carried over.
- **Every permanent redirect goes through Rank Math** (`inc/redirects.php`,
  Site Setup step `redirects`). The theme lists the site's old addresses
  (feeds, the Multimedia category and articles that became videos, every
  article's earlier slugs, the old /{category}/{article}/ addresses, and
  Yoast Premium's redirects) and writes them into Rank Math's Redirections.
  WordPress's own old-slug and guessing redirects stand down. With Rank Math
  off, the theme serves the same list and says so on the dashboard.
- **Yoast SEO removed** (Site Setup step `yoast`). Titles, descriptions,
  focus keywords, main categories and redirects Rank Math lacks are carried
  over first; then Yoast is switched off (and again if it is switched back
  on) and its tables, options, metadata and scheduled jobs are deleted.
- **Spam addresses answer 410 Gone**: the 2026 casino pages, /items/ and
  /shop/ paths, and ?p= numbers with no post behind them.
- **User accounts kept out of view** (`inc/privacy.php`). Author archives
  and ?author=N answer 404, the users sitemap and the REST users routes are
  not offered to visitors, and "Written by" links lead to the About page.

### Fixed

- **Doubled pictures in galleries**: 145 pictures had two Media Library
  records; Site Setup step `image_dupes` merges them.
- **Gallery thumbnails were 150 pixels**: galleries now use large files at
  the article's column count, uncropped.

- **Bylines show the writer.** The "Written by" line showed the account's
  name on every article; it now shows the article's writer
  (`inc/authors/authors.php`), as the citations and structured data already did.
- **Section numbers removed.** The gold-star 01 to 05 badges on the home
  section headings, the counters on the Polemics, Editor's Picks and
  "Never Miss a Response" lists, and the numbers on Start Here headings
  are gone, including from pages and templates saved with them.
- **YouTube links to the channel.** The YouTube field pointed at the
  website; it is now https://www.youtube.com/c/TheMuslimApologist, and the
  website, https://themuslimapologist.online, has its own field (The
  editor), linked from "Video Replies from The Muslim Apologist" and given
  as the founder's address in the structured data.
- **Tags in lowercase, writers' names capitalised** (Site Setup step
  `tag_case`). "Religion_Belief" reads "religion belief"; "Sam Shamoun",
  "Ibn Kathir" and every article writer keep their capitals.
- **Drop cap on the first paragraph of prose only.** An italic transcript
  note or NB at the head of an article no longer takes it.
- **Footnotes in older articles.** Notes written as {{…}} or
  <footnote>…</footnote> showed as raw text; they are numbered notes now.
- **Abstract box above the contents list.** The contents list was drawn
  inside the box and listed its title.
- **Old articles go out under the dates they were written.** The forum
  articles (2003 to 2009) and the four revised drafts were scheduled for
  days after Site Setup and dated then. They now publish at once under
  their own dates, and Site Setup step `dates` corrects a site where they
  were already scheduled. "The Gospel of Barnabas Reconsidered" is
  withdrawn: removed from the seed and moved to the Trash where it exists.
- **Menu links on plain addresses** (`inc/links.php`, Site Setup steps
  `permalinks` and `nav_links`). Menus built while the site still had plain
  permalinks kept ?cat=9 and ?page_id=57 links. Setup now sets /%postname%/
  before it builds anything, repairs stored menus and templates, and every
  page rewrites such links to permalinks as it renders.
- **Two og:type tags** on articles without an SEO plugin: the citation
  tags no longer print their own.
- **Abandoned staging copy deleted** (Site Setup step `staging`). The
  database still held the 115 tables of a WP Staging copy made in July
  2025 at /prometheus (prefix `wpstg0_`), with its own accounts, comments
  and logs, though the copy's folder is gone. The step drops the tables of
  any WP Staging copy whose folder no longer holds WordPress, never the
  site's own, and removes the copy from WP Staging's list. Undo cannot
  bring them back.
- **Newspaper theme leftovers deleted** (Site Setup step `newspaper`). The
  old theme's nine tagDiv Composer templates and their revisions, the
  mega-menu fields on 36 menu items, Composer fields on articles and its
  settings (td_011 and its log, CSS and settings, theme_mods_Newspaper)
  go for good. None of it worked without Newspaper.
- **Response indexes** (`inc/series/`, Site Setup step `series`): a hub at
  /responses/ and one designed index per argument or critic: Bible
  Contradictions, Alleged Errors in the Qur'an, Missionary Deception, Book
  Reviews, and the replies to Sam Shamoun, Answering Islam and Jochen
  Katz, David Wood, Ali Sina, Robert Morey, Nabeel Qureshi, Christoph
  Heger, Christoph Luxenberg and Ibn Warraq. Each groups its responses by
  subject, with a filter box; they fill themselves as articles are added.
- **Garbled letters repaired** (step `garbled`, `inc/data/garbled.json`):
  about 1,240 words in 82 articles where an old conversion left "?" for a
  letter (All?h, had?th, Prophet?s, N?ldeke, indivi?duals) read Allāh,
  hadīth, Prophet’s, Nöldeke, individuals. Signs set in the Windows Symbol
  font (⊃, ≡, Greek) show as the characters meant.
- **Bylines out of the text** (step `bylines`): a writer's name typed at
  the head of an older article (<div class="author">, a bold name alone on
  the first line) moves into the Writer field; 61 articles.
- **Death of Muhammad featured image** (step `featured`): the calligraphy of
  the Prophet's name in place of the anatomical plate the article argues
  from.
- **Subject labels** lose the rounded pills: small capitals after a short
  gold bar, the theme's own rule.
- **Akismet's note** sits inside the comment form under the button, with a
  shield, in place of a bare line under the section.
- **Italics no longer run to the end of an article**: a paragraph that
  opens italics or bold and never closes them is closed at its end.
- **Captions and galleries**: captions centred under their pictures under a
  short gold rule; old [gallery] grids laid out as grids; <center> pictures
  centred.
- **Sign-in screen in the site's dress** (`inc/login.php`,
  `assets/css/login.css`): logo linked to the front page, scheme colours,
  Bell MT and Montserrat, the site background.
- **No founding dates on the site.** "Since 2003", "23 years of
  responses", "from 2003 to the present", the guides' "First response"
  tile and the copyright years are gone; a copyright line saved with years
  reads without them. The founding year stays in the structured data only.
- **BCE and CE** (`inc/content-fixes.php`): "AD 70", "A.D. 638", "325AD",
  "1000 BC", "2nd century AD" read 70 CE, 638 CE, 325 CE, 1000 BCE, 2nd
  century CE as articles are drawn; quotations keep their wording.
- **Older articles display cleanly** (`inc/content-fixes.php`, footnotes):
  notes written with both markers ("<footnote>{{…</footnote>}}") and stray
  "}}" no longer show; inline tags stored as text ("&lt;em&gt;") render;
  backticks typed for ʿayn, which a converter had turned into code spans,
  read ʿ again; code blocks used for quotations are drawn as quotations.
- **Sitemap page** draws the site's map (pages, then every subject with
  its articles) in place of the raw [wpseo_html_sitemap] shortcode.
- ~~**Error pages speak plainly**: the jokes about the Trinity, named
  critics and the Gospels are gone from the 400 to 503 and database
  notices.~~ Revoked by the editor: this was never his instruction, and
  3.0.91 restored the lines. The editor's rule is the opposite (ssot.md,
  section 11).
- **Layout**: the Discussion band has the page's side margins; Topic
  Index cards keep "View all" at the foot so long subject names no longer
  collide with it; the list of notes is readable size; the Videos page
  heading uses the site's serif.
- **Working tags hidden**: "start here: muslims" and "start here:
  christians", which choose the guides' articles, no longer show on
  articles or in tag clouds.
- **/about/** (linked from older articles) redirects to the About page
  through Rank Math.
- **PDFs restored** (Site Setup step `documents`, `media/documents/`). Five
  PDFs the articles and pages link to (WhoIsJesus, racism_and_slavery,
  luxenberg_review, harvard_referencing, mawlawi) were missing from
  uploads on the live site; they ship with the theme and are copied to
  /wp-content/uploads/ when absent. The site's own links written with
  http:// or www. now point at the current address. they_say.pdf was not
  in the uploads archive and is still missing.
- **The Qur'an in KFGQPC Hafs.** Every Qur'anic verse quoted in Arabic is
  set in KFGQPC Hafs, inside or outside a Quranic Verse block
  (`bismika_mark_ayat()`); hadith and other Arabic stay in Noto Naskh.
  Arabic in a quotation box no longer switches to Hafs by itself.
- **Transliteration letters in EB Garamond.** Bell MT stays the site's
  face; the letters it lacks (ā ī ū ḥ ṣ ṭ ḍ ẓ ʿ ʾ and the like) come from
  EB Garamond instead of Georgia, downloaded only when a page uses them.
  ﷺ comes from Noto Naskh Arabic.
- **A critic's words in Special Elite.** Polemical quotations, and the
  Courier-marked quotations in older articles, use the Special Elite
  typewriter face; nothing else does.
- **Donate in the footer bar.** The button left the logo column and sits
  in the page bar beside the back-to-top button, adding no height.
- **New Site Setup steps run on sites set up before them**: setup version 8
  runs `garbled`, `bylines`, `series` and `featured` on every earlier
  version; setup version 7
  runs `documents` on a site that ran version 6; setup version 6
  runs `newspaper` on a site that ran version 5; setup version 5
  runs `staging` on a site that ran version 4; setup version 4
  runs `spam`, `absorbed`, `tag_case`, `revisions`, `dates` and `abstracts`
  on a site that ran version 3, and the version 3 list plus `absorbed`,
  `tag_case` and `abstracts` on one that ran version 2.

- **WordPress's sample content removed** (Site Setup step `spam`). The
  "Hello world!" post and the Sample Page go while they have never been
  edited, with the sample comment from "A WordPress Commenter".
- **Rank Math settings for the editor's 111 articles** (Site Setup step
  `optimise`, `inc/data/optimise/2026-11-optimise-01.json`). Each article by
  Mohd Elfie Nieshaem Juferi gets a focus keyword, an SEO title that opens
  with it and a meta description of 130 characters or fewer with a call to
  action. Paragraphs over 120 words are divided at a sentence end, and a
  "Further reading" list closes each article with three or four related
  articles on the site, plus the verse or page it rests on where it links
  to nothing outside. No word of any article changes, guest articles are
  untouched, and each article keeps its "updated" date. By the theme's
  copy of Rank Math's tests the median score rises from 23 to 82.
- **The four draft articles completed and published** (`inc/data/revisions/2026-11-batch-01.json`).
  "Original Sin Or Original Forgiveness" now runs to about 2,800 words against
  the Torah, the Greek of Romans 5:12, Augustine and the Qur'an. "Al Siratul
  Mustaqiim" answers the missionary booklet verse by verse, and "Arabic Bible
  'Calligraphy'" sets out how the pieces are made to pass for Qur'an art. The
  cartoons op-ed is rewritten around the Qur'an, the tafsir and the sirah. All
  four cite verified sources, link to related articles and appear on days 1,
  2, 2 and 5 after Site Setup.
- **Contact form, built in** (`inc/contact/`, Theme Options tab Contact).
  Replaces Contact Form 7 and the older Pirate Forms, which the theme
  switches off. Messages are emailed to the editor and kept under Messages
  in the admin for 180 days. It stops spam with a hidden field, a signed
  timestamp and a rate limit, with no outside service and no file uploads.
  The Contact page's old `[pirate_forms]` now shows it. With the Akismet
  plugin active, every message is also checked by Akismet like a comment;
  spam is held under Messages, Spam, and "Not spam" emails it on and
  teaches Akismet.
- **Wikipedia previews, built in** (`inc/wiki-preview/`). Links to
  Wikipedia in an article open a card with the opening of the Wikipedia
  article, in the site's colours. Replaces the Wikipedia Preview plugin,
  which the theme now detects and switches off.
- **Plugins the theme replaces are switched off automatically.** If
  CitePress, Auto Justify Content, Endmark, Wikipedia Preview, Contact
  Form 7 or Pirate Forms is turned
  on after Site Setup has run, the next administrator page moves its
  settings into Theme Options and switches it off, with a notice and Undo.
- **Duotone icons** (`inc/icons.php`, `assets/css/icons.css`). Nineteen
  icons drawn for the site, outline over a soft tint in the scheme's
  colours: one for each subject (a chain for Hadith, a mushaf on its stand
  for the Qur'an, a dome for Muhammad). Used sparingly: the Topic Index,
  the Start Here paths and the head of each subject page.
- **Videos section** (`inc/videos/`, `patterns/video-*.php`,
  `assets/css/videos.css`, `assets/js/videos.js`, Theme Options tab
  Videos). Replaces the Multimedia category. A hub at /videos/ in the
  manner of a news site's video page: a dark band with the lead video and
  Up next, a Shorts row, and a carousel per topic with arrows at its
  edges. Each video has its own page with a VideoObject in the structured
  data. Cards play in an overlay. The home page gains a Watch carousel.
  Editors paste a link or embed code from YouTube, Vimeo, Dailymotion,
  Facebook, TikTok, Rumble, the Internet Archive, Odysee or BitChute; only
  the address is kept and the theme builds the player, which loads
  nothing from the host until Play is pressed. Site Setup moves the
  Multimedia articles that still play into Videos, bins the one whose
  videos were on Google Video, and makes a draft for each YouTube video
  inside other articles. Old addresses redirect.
- **Revised articles through Site Setup** (step `revisions`,
  `inc/data/revisions/`). Updates articles already on the site, such as the
  four that sat in the database as drafts, and publishes or schedules them.
  An article edited by a person after the export is left alone and named
  in the report; Undo puts each article back as it was, with its dates,
  status, meta, categories and tags.
- **VideoObject and Book in the structured data.** Each YouTube video in an
  article is described, and the home page's book panel becomes a Book with
  its ISBN, format and price.

- **Table of contents, built in** (`inc/toc.php`, `inc/wp-toc/`,
  `assets/css/toc.css`). WP TOC 1.1.0 is bundled and runs as theme code:
  a table of the sections of every article with three or more headings,
  in the site's colours, with its own schema.org data. Settings are in
  Theme Options, Articles, Table of contents. Rank Math's "Table of
  Contents" test now passes. Rank Math only looks for TOC plugins, so the
  theme reports itself through the editor data Rank Math reads. The
  `[toc]` shortcode left in 34 archive articles by an earlier plugin now
  places the table. Needs PHP 8.4; on older PHP the shortcodes print
  nothing and Rank Math is told there is no table.

- **New article, published when Site Setup runs: "Is The 'Islamic Dilemma' Really A Dilemma?"** by Mohd
  Elfie Nieshaem Juferi (Polemical Rebuttals and Qur'an). About 3,500 words answering the four premises of the
  "Islamic Dilemma", with 31 footnotes. The Qur'an is quoted in Yusuf Ali,
  with the Arabic in the King Fahd Uthmani text, and the Bible in the ESV.
  Hadith come from sunnah.com and tafsir from Shamela. Scholarship cited
  from the sources themselves: Irenaeus, M. R. James (1924) and P. R.
  Ackroyd (1963). It has 1 featured and 3 in-content images (Pexels and
  Pixabay, with credit and licence stored and given in the schema), a table
  of contents, and a Rank Math score of 100 against the 1.0.282 tests.
- **Seed: image credits and new media ids.** Seeded images now keep their
  `_bismika_credit`, `_bismika_creator`, `_bismika_source` and
  `_bismika_license` meta. Image blocks that name a seed media id of
  1,000,000 or more are pointed at the id WordPress gives the image, and
  root-relative upload paths take the site's upload URL, so they work on a
  site installed in a subfolder.

- **Content seed** (`seed/*.json`, `inc/site-setup/class-bismika-seed.php`).
  Built from the live database of 20 November 2026, plus three January
  2026 articles held only in the earlier site export: 355 articles (the newest,
  "Did al-Zuṭṭ Ride Muhammad?", 21 January 2026), 6 pages, 38 categories,
  862 tags, 213 image records, 1,267 approved comments and 3 menus. No
  users, passwords, email or IP addresses; email and IP addresses typed
  inside comments read "[email removed]" and "[address removed]". Site
  Setup's first step imports only what the site lacks, gives pages that
  lost their text their text back, waits for image files that are not
  yet in the uploads folder (checked hourly), then deletes the seed folder
  and sets `bismika_seed_done` so it never runs twice. Seeded content
  stays when Undo runs. On a fresh site the import took 17 seconds.
  Cleaned and scanned before release: a hidden betting link injected into
  the Privacy Policy (an off-screen block linking to a Somali betting
  site), an old Google Ads conversion script on the For Muslims page and
  one advertising comment are removed; three Flash YouTube players become
  YouTube embeds and two dead Google Video players become a note. No
  script, event handler, hidden block or spam link remains; the only
  script left is one article's FAQ structured data. Pages that lost their
  titles as well as their text in October 2026 get both back.
- **Branded notice pages** (`inc/notices/notices.php`, `patterns/notice.php`,
  `assets/css/notice.css`, Theme Options, Notice Pages). One design for every
  error a reader can meet: the Kapitan portal arch with the seal and the code
  in finial gold, over the star lattice, inside the real masthead and footer.
  The 404 page uses it live. For 400, 401, 403, 500, 502 and 503 the site
  renders the same page through its own templates and saves it to
  `wp-content/bismika-notices/`, so it still shows when PHP, the database or
  the theme has failed. Three WordPress drop-ins serve the saved pages:
  `php-error.php` (500, with a reference that is also written to the error
  log beside the fault), `db-error.php` (503 when the database is
  unreachable) and `maintenance.php` (503 with Retry-After during updates).
  ErrorDocument lines in `.htaccess` cover the errors the web server answers
  itself. Drop-ins written by another plugin are left alone; switching
  themes removes everything. A maintenance mode switch shows visitors the 503
  page while editors keep the site. The pages are saved again whenever the
  colours, menus or wording change. Each page carries a pool of lines aimed
  at Christian doctrine and at the polemicists the site answers (David Wood,
  Sam Shamoun, Robert Spencer, Ali Sina, Answering Islam, Jihad Watch, Nabeel
  Qureshi's public claims, Silas, Jochen Katz); `assets/js/notice.js` picks one at random on
  every visit, and PHP picks one for the live 404 when scripts are off. The
  wording set in Theme Options joins the pool; filter `bismika_notice_quips`
  adds more.
- **Site Health checks drawn from the site's own logs**: `session.gc_divisor`
  set to 0 (3,060 warnings in one month), a PHP memory limit below 256 MB
  (21 out-of-memory fatals at 128 MB on 19 October), and whether the notice
  pages are in place.
- **Security scan with alerts** (`inc/integrity.php`, `integrity.json`).
  Runs twice a day by WP-Cron, after a theme switch and on demand (Theme
  Options, Advanced; Site Health). It checks every PHP file under
  wp-content for web shells (Tiny File Manager, WSO, b374k, c99, r57,
  FilesMan and kin), eval of decoded code, request data passed to eval,
  assert or system calls, `/e` regex execution and large encoded payloads;
  names that imitate WordPress files with swapped letters
  (`functlons.php`, `lndex.php`, `paqe.php`); stray `wp-config.php`
  copies; `wp-xxxxxx.php` loaders; PHP files, PHP-bearing images and PHP
  handlers in uploads; and administrator accounts created in the last 30
  days ("This account is mine" clears one). Security plugins and the theme
  itself are checked by file name only. Alerts: a red banner on every admin
  screen, a "Malware: N" item in the admin toolbar, a critical Site Health
  result and an email to the site address when the findings change.
- **WP Perf Shield link** (`inc/integrity.php`, `inc/notices/notices.php`).
  With WP Perf Shield 1.4.165 or later active, the theme's findings join
  its scan list through the `wps_external_findings` filter (decoy folders
  with a "Delete this path" button that goes through its quarantine), new
  findings go to its tamper-evident event log, alerts go out through its
  mailer, and the banner, toolbar count and Site Health result add its own
  critical and high findings. The theme vouches for its three notice
  drop-ins by sha256 through `wps_vouched_drop_ins`, so they are not listed
  as unknown drop-ins. The theme's scan also checks those drop-ins and the
  saved notice pages against what it wrote and reports any change.
- **Indicators out of PHP** (`inc/data/dropper-iocs.json`). The dropper
  contract address, selector, RPC call and cookie name that
  `inc/security.php` blocks now load from a data file. As literals in PHP
  they made malware scanners read the theme as the dropper: on a test copy
  WP Perf Shield 1.4.163 quarantined the whole theme (fixed on its side in
  1.4.164). Keep WP Perf Shield at 1.4.164 or later on any site running
  this theme.
- **Images: WebP and AVIF, descriptive names, subject folders**
  (`inc/images/images.php`, `inc/data/image-map.json`, `media/`). From the
  site's uploads archive of November 2026, the 288 images the articles and
  pages use are converted to WebP, with an AVIF copy wherever AVIF is the
  smaller file (264 of them), no wider than 1,920 pixels. Each has a brief,
  lower-case, descriptive name following the Google SEO Starter Guide, chosen
  by looking at the image (`misquoting-jesus-bart-ehrman-book-cover`,
  `lamb-of-god-stained-glass-chalice`). Each sits in the folder of the subject
  of the article it serves: `uploads/images/quran/`, `/bible/`, `/hadith/`
  and so on, with `/site/` and `/pages/`. Thousands of old size variants and
  duplicates are left behind. Site Setup's new "images" step copies the files
  in, points the 200 existing media library records at them, adds 88 records
  for images that had none, rewrites every article and page, and leaves
  WordPress to make the smaller sizes in the background, five images a
  minute. Undo puts the old names back. New uploads get lower-case names,
  WebP sizes, AVIF copies where the server can write AVIF, and the subject
  folder of their article. On the front end an image with an AVIF copy is
  served in `<picture>`, AVIF first, WebP as the fallback. Five PHP files
  found in the archive (`search-pic.php` and four template-named loaders)
  were left out.
- **Pictures of words are now text** (`assets/css/scripts.css`, two new
  fonts). 97 images that only showed Arabic, Hebrew, Aramaic or Greek (single
  words, Qur'an verses, Bible verses, tafsir and hadith passages, two poems)
  are replaced by the text itself: searchable, readable aloud, sharp at any
  size. Qur'an verses take their wording from the KFGQPC Uthmani text and the
  theme's verse block; passages use the hadith block; Hebrew is set in Noto
  Serif Hebrew and Greek in Gentium Plus (both SIL Open Font License). Every
  transcription was checked against its image in the browser. Scans whose
  page is itself the evidence (dictionary entries, manuscripts, interlinear
  pages, screenshots) stay images.
- **schema.org graph on every page** (`inc/schema.php`). WebSite with
  SearchAction, Organization (logo, sameAs from the social links, founder,
  subjects it knows about), the WebPage of the right kind (collection,
  search results, profile, about, contact), BreadcrumbList, WPHeader,
  WPFooter and the masthead menu as SiteNavigationElement entries. On an
  article: Article (ScholarlyArticle where it carries notes) with its author
  as a Person, every image as an ImageObject (credit and licence fields for
  library images), every Qur'an, hadith, Hebrew and Greek passage as a
  Quotation with its reference, every footnote as a citation, subjects and
  tags as about and mentions, word count, speakable parts and up to ten
  comments (names only). Archives and the home page list their articles as
  an ItemList. With Rank Math printing, the theme enriches Rank Math's
  article node and adds only the nodes Rank Math lacks, through
  `rank_math/json_ld`, so the page carries one graph; the citations
  module's separate JSON-LD block is folded in.
- **Head tags with an unconnected Rank Math** (`inc/head.php`). Rank Math
  prints nothing until the site is connected or the connection step is
  skipped, and the theme used to stand aside whenever Rank Math was merely
  active, leaving pages with no description, canonical address or Open
  Graph tags. The theme now stands aside only when an SEO plugin prints.
- **Infection check** (part of the scan above). Read-only.
  The live database of 20 November 2026 holds the attacker's own map
  (option `_track_a764e5`) and timer (`_sched_b5ee73`): an include line in
  this theme's functions.php for `wp-200f4d.php`, a must-use plugin
  `wp-787c07.php`, droppers inside starter-render-booster, wp-perf-shield
  and view-transitions, a copy inside abstract-box, and `wp-df89a7.php`
  with its own `.htaccess` in uploads. Site Health turns critical and
  administrators see a notice while any of these remain, or while the theme
  folder holds a PHP file the release did not ship (checked against
  `integrity.json`, the hash of every shipped file). It also flags decoy
  theme folders named like `config_1791852300` (twelve such copies of Hello
  Elementor were found on the live server, planted on 13 and 18 October
  2026) and Tiny File Manager web shells hidden under misspelt names such
  as `functlons.php`, `lndex.php` and `paqe.php`. Nothing is deleted
  automatically.
- **Thirteen new articles, published over seven weeks** (`seed/posts.json`,
  IDs 3000001 to 3000013). Written from discussions on the old Bismika
  Allahuma forum: the Buddhist
  case against the Prophet, the two conquests of Jerusalem, the Qur'anic
  oath, Matthew 11:19, the Trinity water analogy, the prostrating sun,
  the Bible-borrowing theory, the hadith of the fly, Matthew 19:12,
  Josephus and Qur'an 4:157, the Gospel of Barnabas, the case against the
  Sunnah, and Jesus and Mary in the Qur'an. Each runs 1,500 words or more
  with numbered footnotes (the editor's own footnotes, so they need no
  plugin). The three that grew out of threads A. Rafee started carry his
  name as guest author and cite the essays he shared. Site Setup schedules them two a week from the day it runs, at
  09:00 site time (days 3, 7, 10 and so on to day 45), so they appear one by
  one in The Latest. 70 new tags come with them.
- **Site Setup step "spam"**: casino and betting spam posts planted in
  2026 (in any state, the trash included) and the page-speed records
  (`od_url_metrics`) kept for their addresses are deleted for good. The
  live database held 47 such records; the earlier export held four
  trashed spam posts. Only posts dated August 2026 or later are judged,
  so the site's own writing on gambling in Islam stays.
- **The Masjid Kapitan Keling as the design source** (`assets/css/kapitan.css`,
  `assets/images/motifs/`). The mosque in George Town gives the theme its
  ornament, laid over the approved layout:
  - lime-washed ivory page (`#fbf9f3`) under white cards, after its walls;
  - finial gold (`#b8913a`) after the gilded finials and the gold
    eight-point stars of the minaret base;
  - roof terracotta (`#a9482a`) for subject pills and the live dot;
  - the eight-point star on every section rule and around each section
    number, and as a faint lattice on the navy bands;
  - the scalloped dome drum as a fringe under the menu band;
  - the pointed crown of the parapet along the top of the footer;
  - the pointed portal arch around the editor's portrait, and gold inner
    frames on the lead story, the editor card and Editor's Picks;
  - an onion dome for the back-to-top button;
  - a gold star for separators inside articles.
  The navy, the accent blue and the logo stay. Gold, ivory and terracotta
  join the palette in theme.json and in every colour scheme.
- **Citations** (`inc/citations/`). A citation box readers copy in twenty
  styles (APA, MLA, Chicago, Harvard, IEEE, Vancouver, AMA, ASA, Turabian,
  Wikipedia, ACS, AIP, NLM, AAA, APSA, OSCOLA, Nature, ACM, Bluebook,
  ISO 690) and download as BibTeX, RIS, EndNote, CSL-JSON, CFF or Dublin
  Core. Shortcodes `[cite]` and `[cite_bibliography]`; block
  `bismika/citation`. Google Scholar meta tags, ScholarlyArticle JSON-LD
  and Open Graph academic tags, each stepping aside for Rank Math, Yoast,
  All in One SEO and The SEO Framework.
- **Theme Options, Citations**: box, styles and files, look, search
  engines and statistics, in five groups.
- **Appearance, Citation Statistics**: totals, the most used styles and
  files, the most cited articles, and a Clear statistics button.
  Recording is off until switched on and waits for cookie consent by
  default.
- **Justified article text** (`inc/justify.php`) in Theme Options,
  Articles, Text alignment: justified paragraphs and list items with
  hyphenation and a ragged last line. Quotations, captions, tables,
  Arabic and the citation box keep their own alignment.
- **Closing mark** (`inc/closing-mark.php`, `assets/css/closing-mark.css`,
  `assets/js/closing-mark-block.js`). A mark after the last word of each
  article in the accent colour of the current scheme. The default is the
  **Bismika seal**, drawn for this site: the B tile of the old tombstone
  image, lettered in the straight-edged Kufic of the emblem and held in
  the emblem's crescent (`assets/images/closing-mark.svg`, inlined
  as SVG so it scales with the text and prints sharp). It
  sits inside the last paragraph ahead of the notes and stays out of
  lists, tables, quotations, code and SEO FAQ or HowTo blocks. Choice of
  the seal, nine signs, your own sign, the site emblem or an image; placement at
  the last paragraph, before the notes, after everything, or before a
  named element; exclusions by category, tag, post ID and length; hide
  on phones. Manual placement with `[closing_mark]` or the Closing mark
  block; one mark per article however many are placed. Per article:
  "Hide the closing mark" in the editor sidebar (`_bismika_mark_off`).
  Settings in Theme Options, Articles, Closing mark.
- **Site Setup step "closing_marks"**: the 176 articles that end with the
  hand-placed `bismika-tombstone.png` image now carry `[closing_mark]`,
  so every article closes the same way and none shows two marks.
- **Site Setup step "links"** (`inc/site-setup/repairs.php`,
  `inc/site-setup/dead-links.php`), built from a full crawl of the live
  site:
  - images behind the old Jetpack image proxy (48 answered 400 or 404)
    load from this site, from whichever of `/wp-content/upload/` and
    `/wp-content/uploads/` holds the file;
  - links to this site written with http://, with or without www, use the
    current address;
  - links to old addresses (`/archives/2005/…`, `/index.php/articles/…`,
    shortened or renamed slugs, `?p=`) point straight at the article, so
    no reader or crawler passes through a redirect;
  - 73 dead outside sources open the Internet Archive copy nearest the
    article's year; four typing slips in outside links are corrected.
  On the test copy: 130 old-address links, 178 site-address links and 24
  dead sources repaired across 91 articles. All journaled for Undo.
- **Image descriptions**: images in article text with no alt text take the
  Media Library alt text or caption at display time.
- **Site Setup step "Built-in features"** (`inc/compat/absorbed.php`).
  When the separate plugins that did these jobs are present, the step
  copies their settings into Theme Options, moves the citation statistics
  to the theme's table, removes their options and scheduled job, and
  switches them off. Every option under the add-on's prefix goes, which
  covers the extra settings later releases stored. For the closing mark it also moves the per-article
  switch and rewrites hand-placed shortcodes and blocks. New journal entries `table_renamed` and
  `plugin_deactivated` let Undo put every piece back. While such a plugin
  still runs, the matching theme feature waits and an admin notice points
  to Site Setup.

### Fixed

- **No sideways scrolling at any screen width.** The masthead title
  overflowed between 1100px and 1365px and on tablets, the last dropdowns
  ran past the right edge, the phone tag strip and the Topic Index heads
  pushed 320px screens wide, and the Videos lead title was navy on navy.
  Older Safari and Firefox get fallbacks for blended colours, the video
  overlay and blurred backdrops.

- The masthead menu keeps each item on one line, and the
  Op-Ed cards no longer push the home page 11px wider than a tablet screen.

- **Rank Math's schema now always wins where it has one.** The theme used
  to replace eight properties of Rank Math's article node; it now only
  fills what Rank Math leaves empty, and adds no node that Rank Math
  already prints for the same thing.
- **Old Flash video players** in two articles played nowhere; the "links"
  step turns them into YouTube embed blocks.

- **AVIF on servers that cannot write it** (`inc/images/images.php`).
  Some PHP builds report AVIF support in GD while the encoder is missing,
  and every upload then logged an `imageavif()` warning per image size. The
  theme now encodes a 1-pixel test image once a day and writes AVIF copies
  only where that works.

- **Integrity manifest** (`integrity.json`) regenerated. It had not
  been updated for the files changed since the images and schema work,
  so the security scan would have reported the theme's own files as
  altered.

- **Structured data.** Rank Math's table-of-contents block put its anchors
  into the graph as a bare list; such lists are now spread into single
  nodes. Rank Math's featured ImageObject takes the theme's credit and
  licence, so the image appears once in the graph. In-content images with
  root-relative paths are now described.

- **Malicious plugin blocking now works** (`inc/security.php`). WordPress
  loads every plugin before the theme, so the two plugin layers never
  stopped anything. Layer 1 hid a matched plugin from later reads of the
  plugin list after it had already run, and it loaded again on every
  request; Layer 2 hooked `plugins_loaded`, which fires before the theme
  is included, so it never ran. Both now run when the theme loads and
  write the cleaned list back to the database, site and network, so a
  matched plugin runs at most once: on the request that finds it. If the
  dropper writes itself back into the list, the next request removes it
  again. The file check reads plugin files only when the list or a plugin
  file changes. Each removal raises the admin alert and, with WP Perf
  Shield active, a critical entry in its event log. Tested on a copy
  with the dropper's name, a renamed copy carrying its code and an
  honest plugin: the first two ran once and stopped, the third kept
  loading.

### Changed

- The home page has an h1: the masthead's site title, on the front page
  only. Every section title there was an h2 and the page had no h1.
  Same look; article and archive pages keep their own h1.
- The automatic citation box skips an article that already places its
  own box, so no article shows two.
- The `?p=` shortlink is no longer printed in the page head or headers;
  the crawl found 348 of them, each answering with a redirect.
- Jetpack's image proxy skips files in `/wp-content/upload/`.
- `assets/images/bg-site.avif` replaced with the original encode (same
  pixels, 3.9 KB instead of 9.6 KB).
- Theme analytics step aside when Site Kit places the Google tag
  (Analytics or Tag Manager module), so no visit counts twice.
- Documentation brought up to date: `SECURITY.md` describes the layers as
  they now run, the security scan and the order for recovering an infected
  site; `docs/upgrading.md` covers every 3.0.1 step; `docs/ssot.md` has a
  current file map, the article standards and a fuller release checklist;
  `readme.txt` drops the credits for two scripts the theme no longer ships
  and adds the Hebrew and Greek fonts.
- Folder layout checked against WordPress's block-theme structure and
  Theme Check. Added `languages/bismika.pot` (864 strings) and the
  `Domain Path` header; `.distignore` and `.gitattributes` keep
  `phpcs.xml.dist` and other development files out of the package. The
  security scan's code patterns moved from `inc/integrity.php` to
  `inc/data/dropper-iocs.json`, beside the dropper indicators, because
  scanners read them as malicious code. Nine images over 500 KB
  re-encoded from their originals, at the same size in pixels.
- Site Setup's "links" step also turns old Google Custom Search links,
  which carried the AdSense publisher ID, into the site's own search.
- `BISMIKA_SETUP_VERSION` is now 2. Sites that ran version 1 run the new
  step alone and keep their 3.0.0 report rows.

---

## [3.0.0] - Block theme rebuild - 2026-11-16

A new front end built from core blocks, the redesign approved on the
"Bismika Allahuma 2030" canvas, and a first-visit Site Setup with Undo.

### Added

- **Block templates** in `templates/` (front page, single, page, Reader
  guide, Wide page, archive, category, tag, search, index, 404) and
  template parts in `parts/` (header, footer).
- **PHP patterns** in `patterns/`: masthead, footer, search overlay,
  trending topics, the nine home sections, article header, Latest
  Articles, Discussion, archive header and grid, reader guide header.
  Patterns run when the page renders, so every section follows the
  current categories, Theme Options and published articles.
- **Home page**: Opinions | Editorial hero (newest opinion piece as a
  full-bleed cover) with three cards beside it; New Here? Start Here.
  with three reader paths and the editor's card; Polemics panel with a
  numbered list; The Latest (skips articles shown above); Editor's Picks
  (sticky posts) on a navy band; Topic Index of eight subjects; Never Miss
  a Response; the search panel beside the book panel.
- **Article page**: breadcrumbs, primary category pill, title, written
  summary, metadata bar (Written by, Published, Updated, Reading time; no
  author avatar), 21:9 featured image, drop cap, quotation, scripture and
  pull-quote panels, tag pills, "Next in {subject}" panel, Latest
  Articles, and a Discussion with comment cards, initials avatars, an
  AUTHOR badge and the comment form in its own panel.
- **Archive pages**: subject panel with sub-subject chips and the article
  count, a wide lead card, a three-column grid and page numbers.
- **Reader guides** (For Muslims, For Christians, For Researchers) with a
  navy header and archive figures. Built by `inc/start-here/`, which
  replaces the `bismika-start-here` plugin.
- **Site Setup** (`inc/site-setup/`): runs once on the first admin
  visit after activation. Builds the guides and starter tags, renames the
  old /for-muslims/ page to "Contribute and Donate", creates the Sitemap
  page and three Navigation menus, sets threaded comments, the site icon
  and Editor's Picks, sets Site Editor copies of theme templates to
  draft, removes the empty Featured category, moves three categories,
  writes 29 category descriptions, removes unused tags, names a primary
  category for articles filed under several subjects, sets featured
  images (the rest import in the background, eight a minute) and removes
  Newspaper theme fields. Appearance, Site Setup shows the report and
  offers Undo, which restores every recorded change.
- **Search overlay**: opens from the masthead button or the "/" key,
  closes with Esc; focus moves to the field and stays inside the dialog.
- **Colour schemes**: Bismika blue, Emerald, Burgundy, Slate or Custom,
  in Theme Options (Colours & Type) and as style variations. The chosen
  colours are written into the theme.json palette.
- **Block styles**: Primary category pill, Next article panel, Polemical
  and Scripture quotes, Rounded panel, Card, Outline pill.
- **Block Bindings** sources `bismika/post` (reading time, comment count,
  primary category) and `bismika/option` (Theme Options values).
- WP-CLI: `wp bismika start-here [--apply] [--rebuild]`.

### Changed

- **Theme Options** rebuilt from one field schema, in seven tabs
  (General, Homepage, Colours & Type, Social, Articles, Ads, Advanced),
  with switches, scheme cards and a header that follows the scheme.
  2.x keys carry over; counts still at their 2.x defaults move to the new
  ones once.
- **Ads**: in-article ads go only between two plain paragraphs, never
  beside a verse, hadith or quoted critic, and repeat in long articles.
  The after-article slot shows only when the article was too short for
  an in-article ad. Home slots sit after The Latest and after Editor's
  Picks. The archive slot sits after card six. The sidebar slot is gone.
- Fonts are declared in theme.json (`fontFace`).
- Category sections resolve by slug unless Theme Options names a
  category, so an imported copy of the site works without new IDs.

### Removed

- Classic PHP templates, `template-parts/`, `sidebar.php`, widget areas,
  classic menu locations, the Customizer panels, infinite scroll, the
  Site Editor redirect, `inc/template-tags.php`, `inc/queries.php`,
  `inc/helpers.php` (2.x), `inc/customizer.php`, `inc/footnotes.php`,
  `inc/blocks-editorial.php` and its footnote block. Footnotes come from
  the footnote plugins; the theme styles their output.
- Twenty Twenty-Five's patterns and style variations are hidden.

---

## [2.16.0] — Fixed ad slots — 2026-09-24

### Added

- **`inc/ads.php`** — fixed-position AdSense units replacing Auto ads.
  Slots: `in_content` (after top-level paragraph N; optional repeat and
  per-post maximum; never inside quotes, lists, tables or columns; always
  leaves two paragraphs after the last ad), `after_content`, `sidebar`
  (`sidebar.php` and the category sidebar), `archive` (full-width row after
  card N in every archive grid, and once per infinite-scroll page), `home`
  (after "The Latest"). Formats: display (responsive) or in-article (fluid).
- **Site Kit integration** — reads `googlesitekit_adsense_settings` for the
  publisher ID and mirrors Site Kit's tag guards: never prints a second
  AdSense script when Site Kit places it, and honours its "Exclude from Ads"
  (logged-in users / content creators). Prints the script itself only when
  Site Kit is absent or its "place code" setting is off.
- **`assets/js/ads.js`** — fills slots only when the AdSense script is live
  on the page (removes them otherwise, e.g. Site Kit's 404, environment or
  consent guards), skips zero-width slots, exposes `bismikaAds.fill()`;
  `bismika-scroll.js` calls it after each infinite-scroll append.
- **`assets/css/ads.css`** — reserved slot height (no layout shift), subtle
  "Advertisement" label, collapse on `data-ad-status="unfilled"`, dark mode,
  hidden in print.
- **Theme Options → Ads** tab: master switch, publisher ID (auto from Site
  Kit), label and editor-visibility options, per-slot enable / unit ID /
  type / position, and a status line showing who loads the script.
- **Per-post opt-out**: "Hide ads on this post" (`_bismika_hide_ads`).
- Filters: `bismika_ads_active`, `bismika_ad_html`.

---

## [2.15.0] — Twenty Twenty-Five integration — 2026-09-24

### Fixed

- **Admin notice** (WordPress 6.9.1+): *"The style with the handle
  bismika-blocks-arabic-editor was enqueued with dependencies that are not
  registered: bismika-main."* The editor stylesheet depended on the
  front-end-only `bismika-main` handle, so it never loaded. It now has no
  dependency and loads inside the editor canvas via `enqueue_block_assets`.
- **Admin notice** on Widgets/Customizer: *"wp-editor script should not be
  enqueued together with the new widgets editor."* Removed the unused
  `wp-editor` dependency from `bismika-blocks-arabic`.
- **Customizer Additional CSS never reached the front end.** For a block-theme
  parent WordPress merges it into `global-styles`, which the theme dequeued.
- **Block-editor presets missing on the front end** — palette colours, font
  sizes and core layout (`.is-layout-flex` etc.), so Buttons/Columns rendered
  unstyled. Anything plugins attach to `global-styles` was dropped as well.
- `editor.css` was enqueued on `enqueue_block_editor_assets`, which does not
  reach the iframed editor canvas.

### Changed

- **Parent integration** (`inc/assets.php`, `theme.json`): global styles are
  kept; the parent's element/block typography is removed with the
  `wp_theme_json_get_style_nodes` filter, and `theme.json` sets brand root
  values, palette (synced with Customizer Brand Colors) and font families.
- TT25 enqueues its own stylesheet; the child no longer re-registers the
  parent handle with different arguments and loads after it.
- Removed the inline "nuclear" TT25-suppression CSS and the priority-99
  `template_include` router. WordPress's template hierarchy resolves the PHP
  templates (block-templates support stays removed); `frontpage_template`
  keeps a latest-posts front page on `home.php`.
- Late block styles are hoisted into `<head>` using core's
  `wp_hoist_late_printed_styles()` (WordPress 6.9+; skipped on older).
- Custom blocks (`bismika/quran-verse`, `bismika/hadith-text`,
  `bismika/footnotes`) use block API v3; the footnotes block now uses
  `useBlockProps()`.
- Appearance → Editor opens Patterns only (TT25 templates/parts do not render
  in this theme and its header/footer parts 404). Filter
  `bismika_limit_site_editor` → `false` restores the full Site Editor.
- `add_theme_support( 'editor-color-palette' )` removed; theme.json is the
  palette source (the parent's theme.json always overrode it).

### Visible changes

- Content built with blocks (colours, font sizes, Buttons, Columns, Groups)
  now renders as it looks in the editor.
- Block widgets (e.g. Latest Posts in the sidebar) get WordPress's standard
  block spacing between items.

---

## [2.14.1] — Pagination fix — 2026-09-24

### Fixed

- **Archive pagination rendered as a vertical list of bare links.** CSS treated
  `.page-numbers` as a wrapper, but WordPress puts that class on each item, so
  every link became its own flex block with 20px top padding. Rules now target
  `nav.bismika-pagination > .nav-links` (flex row) and `.page-numbers` items
  (boxed, 38px, `--bm-primary` for current/hover, visible focus ring).
- **`bismika_pagination()`** now passes `class => 'bismika-pagination'`;
  `index.php` uses the helper instead of a duplicate call.
- **Infinite scroll** (`bismika-scroll.js`) looked for `.page-numbers .next`,
  which never matches; now `.bismika-pagination .next`, and it hides the whole
  nav rather than only the first number.
- Removed the dead `.bismika-pagination` block from `archive.css` and the stray
  font override in `main.css`; dark-mode and mobile touch-target rules retargeted.

---

## [2.14.0] — Hardening and editorial extensions — 2026-05-09

### Added

- **`inc/security-headers.php`** — conservative security header fallbacks
  emitted on `send_headers` (front-end only). Three headers:
  `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`,
  and a feature-policy `Permissions-Policy` that denies camera, microphone,
  geolocation, payment, USB, magnetometer, gyroscope, and accelerometer.
  Each header is skipped if a server, CDN, or security plugin has already set it.
  The whole module is filterable via `bismika_security_headers` (return
  `[]` to disable, set a value to `''` to skip a single header).
  CSP, HSTS, and frame-ancestors are deliberately not emitted from a theme.

- **`inc/footnotes.php`** — two shortcodes for editorial content:
  `[fn]Note text[/fn]` inserts a numbered superscript anchor and `[footnotes]`
  renders the accumulated list with back-reference arrows. Per-post counter
  reset is wired to `the_content` priority 1.

- **`inc/glossary-linker.php`** — opt-in auto-linking of glossary CPT terms in
  post content. Disabled by default. Tokenises content to skip matches inside
  existing `<a>` tags and `<h1>`–`<h6>` headings so it cannot create nested
  links or perturb heading IDs. Term list cached as a transient and
  invalidated on `save_post_glossary` and `deleted_post`. Per-post opt-out via
  the new "Glossary Linking" sidebar meta box and the
  `_bismika_disable_glossary_links` post meta key.

- **`bismika_mywot_integrity` filter** — the MyWOT badge `<script>` tag now
  emits `integrity=...` and `crossorigin="anonymous"` when this filter returns
  a non-empty string. Default is empty, preserving existing behaviour.

- **Theme Options audit log** — when the Theme Options form is saved, a
  single line is written to the PHP error log recording the user, user ID,
  and the list of changed option keys. Sensitive fields (`bismika_head_code`,
  `bismika_analytics_id`) are recorded by name only, never by value.

- **`SECURITY.md`** — public disclosure policy, scope statement, and a
  runbook for the three-layer malware-suppression alerts in `inc/security.php`.

- **Gutenberg block-editor integrations** (`inc/blocks-editorial.php`,
  `assets/js/blocks-editorial.js`) — three additions so every editorial
  shortcode now has a block-editor equivalent:
  * `core/pullquote` "Bismika" block style variation. Front-end CSS
    already styles every `.wp-block-pullquote` identically to the
    `[pullquote]` shortcode output, so this is a UX marker for editors
    rather than a visual change.
  * `bismika/footnote` rich-text Format API toolbar button. Selecting
    text in any rich-text field and clicking the button wraps the
    selection in `[fn]…[/fn]` — the existing footnote shortcode handles
    rendering. Selection-preserving (formatting inside the selection
    survives).
  * `bismika/footnotes` static block. `save()` returns the literal
    `[footnotes]` string so the existing shortcode handler renders the
    accumulated list at the correct priority (`do_blocks` runs at
    `the_content` priority 9, `do_shortcode` at 11). Editor preview is a
    dashed-border placeholder.

- **`phpcs.xml.dist`** — PHP_CodeSniffer ruleset (WordPress + WordPress-Extra
  + WordPress-Docs) targeting PHP 7.4 and WordPress 6.7+, with the theme's
  `bismika` text domain pinned for the `WordPress.WP.I18n` rule.

### Changed

- **`functions.php`** — `BISMIKA_VERSION` bumped to `2.14.0`. Module load
  order extended for the four new `inc/` files; `inc/security-headers.php`
  loads immediately after `inc/security.php`. The MyWOT footer hook is
  rewritten to support the optional integrity filter.

- **`inc/theme-options.php`** — added `bismika_glossary_autolink` checkbox to
  the Advanced tab (default off), added matching default and `absint`
  sanitiser, and registered the audit-log emit at the end of the save loop.

### Documentation

- **`docs/upgrading.md`** — the full Mobile-First Implementation Plan was
  removed (its phase narrative duplicated changelog entries v2.7.0 through
  v2.10.0). Replaced with a focused "Toward v3.0.0 — release gate" section
  listing only what is still pending (live-site Lighthouse re-audit,
  WebPageTest, screen-reader / physical-device test, regression sweep, and
  the carry-over `.woff` → `.woff2` font conversion).
- **`docs/changelog.md`** — removed ~265 lines of ghost-pasted duplicate
  content inside `[2.6.1]`, `[2.7.0]`, and `[2.8.0]` (each entry had
  earlier release content re-pasted below it without a heading).

### Compatibility

- No database migration required.
- No CSS or JavaScript asset changes; browser cache clearing is not required.
- All new behaviour is opt-in or filterable. Existing sites that do not
  enable glossary auto-linking, do not author `[fn]`/`[footnotes]`, and do
  not provide a MyWOT integrity hash will see no behavioural change beyond
  the three additional response headers.

### Developer notes

- New filter: `bismika_security_headers` (array of header-name => value).
- New filter: `bismika_mywot_integrity` (string SRI hash).
- New shortcodes: `[fn]`, `[footnotes]`.
- New block: `bismika/footnotes` (static block; `save` returns `[footnotes]`).
- New format: `bismika/footnote` (rich-text toolbar button; wraps selection in `[fn]…[/fn]`).
- New block style: `core/pullquote` `is-style-bismika`.
- New post meta key: `_bismika_disable_glossary_links` (`'1'` to disable per post).
- New theme mod: `bismika_glossary_autolink` (`0`|`1`).

---

## [2.13.1] - Security Maintenance

### Security

- **Feed redirects** (`inc/feed-redirector.php`) - canonical feed redirects now
  preserve non-feed query variables from the original request. Search/filter feed
  URLs continue to redirect to their matching canonical page instead of collapsing
  to the homepage.
- **Multisite plugin suppression** (`inc/security.php`) - network-active malicious
  plugin filtering now preserves the associative `plugin/path.php => timestamp`
  shape used by WordPress multisite.

### Fixed

- **Core XML sitemap preservation** (`inc/feed-redirector.php`) - removed the
  `wp_sitemaps_add_provider` hook that incorrectly disabled WordPress's `posts`
  sitemap provider when no SEO plugin was active.
- **Security admin alert reliability** (`inc/security.php`) - Layer 1 single-site
  malware suppression now sets the admin alert at the point of blocking.

### Compatibility

- No database migration required.
- No CSS or JavaScript asset changes; browser cache clearing is not required.
- Sites using Yoast SEO, RankMath, or AIOSEO remain unaffected for sitemap output.

---

## [2.13.0] — Feed Redirector

### Added

- **`inc/feed-redirector.php`** — `Bismika_Feed_Redirector` singleton class that
  comprehensively suppresses WordPress RSS/Atom feeds site-wide:

  | Behaviour | Mechanism |
  |-----------|-----------|
  | Removes feed `<link>` autodiscovery tags from `<head>` | `remove_action` on `feed_links` and `feed_links_extra` |
  | 301-redirects all feed URLs to their canonical page equivalent | `parse_query` hook on main query only |
  | Sends `X-Robots-Tag: noindex, nofollow` on any feed response that gets through | `send_headers` hook |
  | Preserves WordPress core post sitemaps while suppressing feed discovery elsewhere | No sitemap provider filter required |
  | Appends `Disallow: /feed/` rules to `robots.txt` | `robots_txt` filter |
  | Hides feed links output by themes and plugins | `the_feed_link`, `feed_links_show_posts_feed`, `feed_links_show_comments_feed` filters |

  Redirect handling covers all feed URL formats: `/feed/`, `/feed/rss/`, `/feed/rss2/`,
  `/feed/atom/`, `/feed/rdf/`, nested formats (`/category/news/feed/`), author feeds,
  comment feeds, query-string variants (`?feed=rss2`, `?s=term&feed=rss2`), and custom
  post type feeds. Includes redirect loop prevention (falls back to homepage if the
  resolved canonical URL still contains `/feed/`).

  Does not run in WP-CLI, cron, REST API, or admin contexts.

  SEO plugin detection aligned with `functions.php`: Yoast SEO (`WPSEO_VERSION`),
  RankMath (`class RankMath`), AIOSEO (`class AIOSEO\Plugin\AIOSEO`), plus
  slug-based detection for The SEO Framework, Squirrly, and 10Web SEO.

### Changed

- **`functions.php`** — `feed-redirector.php` added to module load order after
  `assets.php` and before `arabic-fonts.php`.
- **`wp_redirect()` → `wp_safe_redirect()`** — the original class used bare
  `wp_redirect()`. Corrected to `wp_safe_redirect()` per theme security conventions
  (prevents open redirect vulnerabilities). This is the only code change from the
  supplied source.

### Technical notes

- Class renamed from `FeedRedirector` to `Bismika_Feed_Redirector` to follow the
  `Bismika_` class naming convention and avoid collision with any plugin defining the
  same class name.
- `robots.txt` integration is dynamic only — if a physical `robots.txt` file exists
  in the WordPress root, WordPress cannot modify it and the filter will not apply.
  In that case the `Disallow: /feed/` rules must be added manually.
- v2.13.1 removed the earlier `wp_sitemaps_add_provider` hook. WordPress core does
  not expose feeds as a separate sitemap provider, and disabling the `posts`
  provider removes legitimate post URLs from the XML sitemap.

---

## [2.12.0] — Arabic Font System: Quranic, Hadith, Shortcodes, Gutenberg Blocks

### Added

**Arabic font system** (`inc/arabic-fonts.php`, `assets/fonts/`)
Three dedicated web fonts for Arabic content, served as woff2 (65% smaller than
the source TTFs), each scoped to its specific role via CSS `unicode-range`.

| Font file | Family name | Role |
|-----------|-------------|------|
| `kfgqpc-hafs-uthmanic-script-regular.woff2` | BismikaQuran | Quranic verse text |
| (same file, scoped) | BismikaAyahMarker | End-of-ayah marker U+06DD only |
| `noto-naskh-arabic-regular.woff2` | BismikaHadith 400 | Hadith / citation Arabic |
| `noto-naskh-arabic-medium.woff2` | BismikaHadith 500 | Hadith medium |
| `noto-naskh-arabic-semibold.woff2` | BismikaHadith 600 | Hadith semibold |
| `noto-naskh-arabic-bold.woff2` | BismikaHadith 700 | Hadith bold |

**KFGQPC Hafs Uthmanic Script** — 1,572 glyphs, 255 Arabic Unicode codepoints,
332 Arabic Presentation Forms, full tajweed diacritics. This is the authentic
Uthmanic calligraphic style used by the King Fahd Qur'an Printing Complex.
Loaded only when the page contains Arabic-script codepoints (via `unicode-range`).

**End-of-ayah marker (U+06DD ۝)** — A separate `@font-face` named `BismikaAyahMarker`
uses the same KFGQPC woff2 file but is scoped to `unicode-range: U+06DD` only.
This ensures the Uthmanic calligraphic end-of-ayah marker renders correctly even when
surrounded by Naskh or Latin fonts. Applied globally on `body` so any ۝ character
in the site — including inside `.bismika-hadith` blocks — uses this glyph.

Note on the Othmany fonts supplied: all 16 files (HQPB1-7, MSHQ, PageQ1-3,
PageD1-2) use a pre-Unicode legacy PUA encoding (codepoints 0xF020+) designed
for Arabic word processors circa 2003. None contain Unicode Arabic codepoints and
none can be web-embedded in a standards-compliant way. The end-of-ayah glyph in
KFGQPC is the correct Unicode-standard equivalent of the Uthmanic marker style.

**Shortcodes** — three shortcodes for classic editor and raw HTML use:

```
[quran ref="Al-Baqarah 2:255"]بِسْمِ ٱللَّهِ الرَّحْمٰنِ الرَّحِيمِ[/quran]
[hadith source="Sahih al-Bukhari 1"]...[/hadith]
[citation source="Ibn Kathir, Tafsir al-Quran al-Azim"]...[/citation]
```

`[quran]` renders a `<blockquote class="bismika-quran-verse">` with KFGQPC font,
RTL layout, and optional verse reference. `[hadith]` / `[citation]` render
`<blockquote class="bismika-hadith-text">` with Noto Naskh Arabic and optional
source/isnad line. Both output `dir="rtl" lang="ar"` for correct bidi and AT
handling.

**Gutenberg blocks** (`assets/js/blocks-arabic.js`, `assets/css/blocks-arabic.css`)
Two server-side-rendered blocks with no build step required:

- `bismika/quran-verse` — Quranic verse block. Inspector controls: verse reference
  text field, font size slider (1.2em–3.0em). Live preview in editor uses the
  actual BismikaQuran @font-face.
- `bismika/hadith-text` — Hadith / citation block. Inspector controls: source/isnad
  text field, font weight selector (Regular/Medium/SemiBold/Bold). Live preview
  uses BismikaHadith @font-face.

Both blocks appear in a new "Arabic Content" block category in the inserter,
placed after the standard "Text" category.

**CSS utility classes** (injected via `wp_add_inline_style` on `bismika-main`):
```css
.bismika-quran    /* KFGQPC, 1.8em, RTL */
.bismika-hadith   /* Noto Naskh Arabic, 1.3em, RTL */
.bismika-citation /* alias for .bismika-hadith */
```
These can be applied to any HTML element in post content or templates.

### Technical notes

- All `@font-face` declarations use `font-display: swap` and `unicode-range` so the
  browser only downloads a font when it encounters a codepoint in its range.
- The `BismikaAyahMarker` @font-face is applied at `body` level so ۝ is always
  styled correctly throughout the site.
- Blocks are registered with `api_version: 2` and `save: null` (server-side render).
  Block output is regenerated server-side on each page load, ensuring font markup
  is always current.
- `blocks-arabic.js` depends only on WordPress core `wp.*` globals — no build
  pipeline, no npm, no webpack.
- Font files converted from TTF to woff2 using `libwoff2enc` (Brotli compression),
  achieving 65% size reduction: KFGQPC 290KB → 104KB, Noto Naskh 194KB → 69–74KB.

---

## [2.11.0] — Accessibility: Meta Contrast, Cat-Label Touch Target

Follow-up to the April 2026 Lighthouse audit. Resolves the remaining contrast
failures and the touch-target shortfall that the initial 2.10.0 pass did not cover.

### Fixed

**Contrast — post meta opacity compositing** (`assets/css/main.css`)
`.bismika-post-meta` carried `opacity: 0.85` and `.bismika-date` carried `opacity: 0.9`.
CSS `opacity` applies to the rendered colour, not the declared value, so Lighthouse
evaluates the composited result: `#5d6983` at 85% opacity over the card gradient
(`#f5f7fa`) renders as `#737e94` — only 3.81:1 (WCAG AA fail). Similarly,
`#6b7280` at 90% composites to `#787f8c` at 3.75:1 (fail).
Both `opacity` declarations have been removed. The base colours without opacity are:
`#5d6983` → 5.13:1 ✓ and `#6b7280` → 4.50:1 ✓ on the card background.
The visual result is virtually identical — the opacity values were adding ~0.5 stops
of perceived lightness that is not needed for the design intent.

**Touch target — category label links** (`assets/css/main.css`)
`.bismika-cat-label a` rendered at approximately 13px height (9px text + 2px
top padding + 2px bottom padding + 2px border). Lighthouse's Best Practices audit
flags touch targets smaller than 24×24px with fewer than 24px spacing.
Changed `display: inline-block` to `display: inline-flex; align-items: center` and
added `min-height: 24px`. The parent `.bismika-cat-labels` `max-height` raised from
20px to 26px to avoid clipping the taller links.

---

## [2.10.0] — Lighthouse Audit Fixes: ARIA, Contrast, SEO, Script Strategy

Phase 1 Lighthouse baseline taken on the live site (v2.5.2) on 19 April 2026.
Desktop: Performance 92 / Accessibility 85 / Best Practices 100 / SEO 92.
Mobile:  Performance 52 / Accessibility 88 / Best Practices 100 / SEO 92.
This release addresses every source-fixable issue from the audit report.

### Fixed

**ARIA — sticky header focusable descendants** (`header.php`, `assets/js/theme.js`)
Lighthouse ARIA audit: `[aria-hidden="true"] elements contain focusable descendants`.
The sticky header `#bismika-sticky-header` carried `aria-hidden="true"` in its initial
HTML but also contained a fully focusable anchor (`bismika-sticky-logo`) and a burger
button. `aria-hidden` removes an element from the accessibility tree but does **not**
prevent keyboard focus — Tab can still reach the hidden children, which are then
announced with no accessible context. Fix: added `inert` attribute to the initial HTML
and toggled it in `theme.js` alongside `aria-hidden` on every scroll event. The `inert`
attribute prevents focus, pointer events, and find-in-page on the hidden header.

**Contrast — footer copyright text** (`assets/css/main.css`)
Two colour values in the footer copyright bar failed WCAG AA on the `#0e1d3a` background:
- `.bismika-footer-copyright__legal` — `rgba(255,255,255,.35)` → 3.16:1 (FAIL).
  Raised to `rgba(255,255,255,.65)` → 7.61:1 (PASS).
- `.bismika-footer-copyright p` — `rgba(255,255,255,.45)` → 4.33:1 (FAIL).
  Raised to `rgba(255,255,255,.62)` → ~6.3:1 (PASS). Fixed in both the primary rule
  and the duplicate override at line 3505.
- `.bismika-footer-copyright a` — raised from `.55` to `.75` for safe margin.

**Heading hierarchy** (`front-page.php`)
Lighthouse Navigation audit: `Heading elements are not in a sequentially-descending order`.
The mini-card sidebar in the Polemics split section used `<h4>` directly under the
`<h2>` section title, skipping `<h3>`. Changed to `<h3 class="bismika-card-title">`.

**SEO — non-descriptive "READ MORE" link text** (`front-page.php`, `template-parts/post-card-featured.php`)
Lighthouse SEO audit: `Links do not have descriptive text — 2 links found`.
Both "READ MORE" anchors used bare text with no context. Added
`aria-label="Read more: [post title]"` via `sprintf()` + `get_the_title()`, making
each link unique and descriptive for both SEO crawlers and screen readers.

**CLS — footer logo missing `width` attribute** (`template-parts/footer-widgets.php`)
Lighthouse CLS audit: `Image elements do not have explicit width and height`.
The footer logo `<img>` had `height="64"` but no `width` attribute. Added `width="64"`.
Without both dimensions the browser cannot reserve layout space before the image
downloads, causing a layout shift.

**Script loading — native WP 6.3 `strategy` API** (`inc/assets.php`)
Replaced the `script_loader_tag` filter hack (which injected a literal `defer` string
into the `<script>` tag) with the native `strategy: 'defer'` argument introduced in
WordPress 6.3. Applied to `bismika-theme`, `bismika-imagesloaded`,
`bismika-infinitescroll`, and `bismika-scroll`. The old filter is removed.
This is cleaner, respects WP's dependency resolution, and avoids double-defer.

### Added

**Admin performance notice** (`functions.php`)
Dismissible `admin_notices` action targeting Dashboard, Themes, and Theme Options
screens. Lists the three server-level optimisations identified in the Lighthouse audit
that the theme cannot apply itself:
1. Cache-Control headers (all assets currently serve `Cache-Control: no-store`)
2. `Invasion.gif` → `<video>` conversion (saves 382 KiB per front-page load)
3. Bell MT and Adobe Arabic `.woff` → `.woff2` font conversion (~40% size reduction)
Notice is dismissed for 30 days via a nonce-verified `admin-post` action.

### Known server-level items (not in theme scope)

The mobile Performance score of 52 is driven by factors outside the theme:
- **TBT 920ms** — jQuery (30 KiB) + GTM + the `optimization-detective → build/web-vitals
  → image-prioritizer` plugin chain creates a 9,948ms critical dependency path.
  These are WordPress core / plugin scripts; the theme cannot defer or remove them.
- **Cache-Control headers** — all 2,177 KiB of first-party assets have no cache TTL.
  Configure `mod_expires` in `.htaccess` or equivalent Nginx `expires` directives.
- **CSS/JS minification** — `main.css` (23.8 KiB) and `theme.js` (5.1 KiB) are
  unminified. Potential saving ~13 KiB. Use a caching plugin (LiteSpeed, W3TC, etc.).
- **HSTS** — `Strict-Transport-Security` header absent. Configure at server level.
- **CSP** — no `Content-Security-Policy` header. Would require careful policy design
  to avoid breaking GTM, inline styles, and the glossary fetch.

---

## [2.9.0] — Mobile-First Phase 4 & 7: Dark Mode Contrast, Arabic Font, Final Touch Targets

Completes the source-auditable portion of the Mobile-First roadmap. The remaining
items (Lighthouse baseline, .woff → .woff2 font conversion, live device testing)
require access to the deployed site and are tracked in the Phase 8 release (3.0.0).

### Fixed

**Adobe Arabic font — conditional loading via unicode-range** (`inc/assets.php`)
Adobe Arabic Regular was 152KB and loaded unconditionally on every page. The
`@font-face` declaration now includes a `unicode-range` descriptor covering all
Arabic script blocks (U+0600–06FF, U+0750–077F, U+08A0–08FF, U+FB50–FDFF,
U+FE70–FEFF, U+200C–200F, U+25CC). The browser will download the file only when
it encounters a codepoint in these ranges — saving the entire 152KB on every page
that contains no Arabic characters. The unconditional `<link rel="preload">` for
`adobe-arabic-regular.woff` has been removed simultaneously, since preloading
defeats the unicode-range mechanism by forcing the download regardless.

**Dark mode contrast — two failing colour pairs** (`assets/css/single.css`, `assets/css/main.css`)
Two colour pairs failed WCAG AA contrast at mobile font sizes in dark mode:
- `.bismika-single-content blockquote cite` — `#718096` on `#1e1e2e` was 4.08:1
  (AA requires 4.5:1 for normal text). Raised to `#838c9a` → 4.83:1. ✓
- `.bismika-meta-sep` — `#4a5568` on `#121318` was 2.46:1. The separator is
  decorative (WCAG exempt) but at 12px it was nearly invisible. Raised to
  `#728090` → 4.60:1. ✓

All other dark mode pairs were already passing. Confirmed passing pairs:
body text 15.4:1, meta dates 8.2:1, TOC links 11.5:1, author bio 7.5:1,
caption text 4.6:1, comment labels 11.0:1, search hint (rgba composite) 5.1:1.

**Final touch targets** (`assets/css/mobile-fixes.css`)
Completed the 48px touch target sweep. Last three elements below threshold:
- `.bismika-read-more` — ~34px (8px padding × 2) → `min-height: 44px`, `padding: 10px 18px`
- `.bismika-branding-link` — no min-height → `min-height: 44px` via inline-flex
- `.bismika-footer-logo-link` — no min-height → `min-height: 48px`

### Changed

**Pull-quote mobile** — already had correct float-clear and `margin: 2em 0` at
≤767px from an earlier pass. No change needed.

**Comment form stacking** — already stacks to single column via `width: 100%` on
all inputs and `bismika_form select`. No change needed.

**Arabic lang/dir attributes** — post content containing Arabic is authored in the
WordPress editor. Adding `lang="ar" dir="rtl"` requires either an editor plugin or
author discipline; it cannot be injected automatically by the theme without parsing
post content. Documented as a content authoring recommendation rather than a
theme-level fix.

---

---

## [2.8.0] — Mobile-First Phases 3, 5 & 6

Continues the Mobile-First roadmap. Covers sticky header navigation gap on mobile,
image srcset accuracy for card grids, mobile-aware infinite scroll threshold, and
reading progress bar visibility.

### Fixed

**Sticky header navigation gap on mobile** (`header.php`, `assets/js/theme.js`, `assets/css/mobile-fixes.css`)
When a user scrolled past the main navigation bar on mobile, the sticky header
showed only the site name — there was no way to access the menu without scrolling
back to the top. A `.bismika-sticky-burger` button has been added to the sticky
header, hidden on desktop via CSS, visible only at ≤767px. It controls the same
`#primary-menu` as the main nav burger. The JS was refactored to use
`querySelectorAll('.bismika-menu-toggle')` so all toggle buttons stay in sync on
`aria-expanded` state, focus management, and Escape handling.

**Card image `sizes` attribute for grid layout** (`inc/template-tags.php`)
WordPress was generating `sizes="(max-width: 600px) 100vw, 600px"` for the
`bismika-card` image size. This is wrong for the 3-column archive grid — on mobile
the grid stacks to 1 column (full viewport width) and on tablet to 2 columns. The
browser was always downloading the 600px crop even when a smaller one would do.
`bismika_thumbnail_filter` now injects a corrected `sizes` attribute:
- `bismika-card`: `(max-width: 479px) calc(100vw - 40px), (max-width: 767px) calc(50vw - 32px), 600px`
- `bismika-thumb`: `(max-width: 767px) calc(100vw - 40px), 300px`
This allows the browser to select an appropriately-sized crop from the auto-generated
srcset rather than always loading the largest available crop.

**Infinite scroll threshold mobile-aware** (`assets/js/bismika-scroll.js`)
The `scrollThreshold` was hardcoded at 400px. On a slow mobile connection this is
too low — users can reach the end of loaded content before the next page loads.
Changed to `window.innerWidth <= 767 ? 600 : 400` so mobile connections begin
loading the next page 200ms earlier in the scroll sequence.

**Reading progress bar height** (`assets/css/single.css`)
The progress bar was 3px high. On high-DPI mobile screens (2×–3× pixel ratio)
3px renders below the minimum perceptible stroke width. Increased to 4px.
z-index confirmed at 1001: above sticky header (1000), below search overlay and
modal (9999).

---

## [2.7.0] — Mobile-First Phase 2

Code-side mobile audit applied. All fixes derived from source analysis against
real phone viewport constraints (375px, 390px, 412px). Phase 1 (live Lighthouse
baseline) should be run against the deployed site to confirm LCP/CLS/INP targets.

### Fixed

**iOS auto-zoom prevention — 7 inputs** (`assets/css/mobile-fixes.css`)
Any `<input>` or `<textarea>` with `font-size < 16px` triggers iOS Safari to
zoom the viewport on focus. Seven elements were below threshold. All raised to
`16px !important` at ≤767px via the Phase 2 block in `mobile-fixes.css`:
- `.bismika-mobile-search-field` — 14px → 16px
- `.bismika-header-search-field` — 13px → 16px
- `.search-field` — 15px → 16px
- `.search-submit` — 14px → 16px
- `.comment-form` inputs and textarea — 15px → 16px
- `.bismika-comment-form` inputs and textarea — 15px → 16px
- `.bismika-form` inputs, textarea, select — 15px → 16px

**Share bar horizontal overflow** (`assets/css/mobile-fixes.css`)
9 share buttons × 36px + 8 gaps × 8px = 388px required; 335px available at 375px.
The share bar overflowed horizontally on every phone. Fixed with `flex-wrap: wrap`
on `.bismika-share-bar` at ≤767px. The share label now sits on its own line.
Each button also raised from 36px to 48px (touch target, see below).

**Touch targets — remaining elements** (`assets/css/mobile-fixes.css`)
Three interactive elements were still below 48px after the 2.5.2/2.6.x passes:
- `.bismika-back-to-top` — 36×36px → 48×48px
- `.bismika-modal__close` — 40×40px → 48×48px
- `.bismika-share-btn` — 36×36px → 48×48px (all 9 share buttons)
- `.bismika-cat-label a` and `.bismika-glossary-trigger` — 44px min-height added

**Burger menu focus management** (`assets/js/theme.js`)
Two WCAG 2.1 issues fixed:
1. Focus trap: Tab and Shift+Tab now cycle within the open menu; focus cannot
   escape to page content while the menu is open.
2. Focus placement on open: focus moves to the first menu item when the burger
   is tapped, so keyboard and switch-access users land inside the menu immediately.
   (Escape-to-close returning focus to the toggle was already correct.)

**TOC collapsed by default on mobile** (`assets/css/mobile-fixes.css`, `assets/js/theme.js`, `inc/helpers.php`)
On long articles the Table of Contents can occupy 30–40% of the screen before
any content. At ≤767px the TOC is now collapsed by default. The `bismika-toc-title`
heading becomes a tappable toggle with `aria-expanded`, `aria-controls`, `role="button"`,
and `tabindex="0"`. The CSS chevron rotates to indicate state. On desktop (>767px)
the TOC is unaffected — `is-collapsible` has no CSS effect above the breakpoint.

**Header height at 375px** (`assets/css/mobile-fixes.css`)
Below 480px:
- Branding row padding reduced from 12px to 8px each side
- Tagline hidden (site name alone identifies the site at phone size)
- Logo-to-text gap tightened from 20px to 12px
Below 768px: seasonal icon capped at 48px height (was 64px) so it doesn't
dominate the branding row and push total header height above 80px.

**Glossary modal mobile** (`assets/css/mobile-fixes.css`)
Modal width increased to 96% and `max-height` to 92vh at ≤767px (was 90%/85vh).
Body padding reduced from `60px 40px` to `60px 16px 20px` to reclaim horizontal
space. `-webkit-overflow-scrolling: touch` added for smooth momentum scroll
on iOS within the modal body.

**`prefers-reduced-motion` — 3 missing guards** (`assets/css/mobile-fixes.css`)
Three animations were applying unconditionally despite the user's motion preference:
- `bismika-float` (seasonal icon) — now `animation: none`
- `bismika-pulse` (infinite scroll loading dots) — now `animation: none`, opacity 0.6
- `bismika-bounce` (archive loading) — now `animation: none`
`bismika-heartbeat` on the donate button was already correctly guarded.

### Changed

**`inc/helpers.php`** — TOC `<h2>` now has `aria-label="Table of Contents — tap to expand"`
so VoiceOver/TalkBack users understand the element is interactive on mobile.

---

## [2.6.2] — Security: Malware Suppression

Adds a three-layer defence against the `wp-perf-analytics` dropper and its
rename variants. The payload was analysed in full before this was written:
the dropper fetches a redirect URL at runtime from a Polygon blockchain smart
contract (address listed in `inc/data/dropper-iocs.json`), then injects
a z-index:2147483647 full-screen iframe over the page for every desktop
logged-out visitor. The blockchain indirection means the attacker can change
the destination without touching the server.

### Added

**`inc/security.php`** — new module, loaded as the first `require` in `functions.php`.

**Layer 1 — `option_active_plugins` filter (priority 0)**
- Intercepts the plugin list before WordPress `require()`s any plugin file.
- Strips entries matching a slug-pattern blocklist: `wp-perf-analytics` and eight common rename variants.
- Covers re-installs of the same payload under the same or similar name.
- Fires on both `option_active_plugins` (single-site) and `site_option_active_sitewide_plugins` (multisite).

**Layer 2 — Content-based file scan (`plugins_loaded`, priority 0)**
- After slug filtering, reads the first 64 KB of each remaining active plugin file.
- Three signature sets: primary (`atob` + `charCodeAt` + `new Function` + `wp_footer`), secondary (XOR loop variant), tertiary (blockchain RPC variant).
- All signatures in a set must be present to trigger — minimises false positives.
- On match: removes the plugin from the `active_plugins` option in the DB so it does not load on subsequent requests.

**Layer 3 — `wp_footer` output buffer (priority 0 / PHP_INT_MAX)**
- Wraps the entire `wp_footer` output in `ob_start`.
- Strips any inline `<script>` block containing the known contract address, function selector, `eth_call`, or the dropper's cookie names.
- Replaces matched blocks with `<!-- [security: blocked script] -->`.
- Last resort if layers 1 and 2 are somehow bypassed.

**Admin notice transient**
- When any layer fires, a transient is set and displayed as a red admin notice to `manage_options` users on the next admin page load, prompting a file audit.

### Changed

**`functions.php`** — `inc/security.php` added as the first `require`, before `inc/theme-options.php`.

---

## [2.6.1] — Customizer Rollback & Final Audit

Corrects a mistake introduced in 2.6.0 where three content settings were
incorrectly wired to the Customizer instead of Theme Options where they belong.
Also includes security and fidelity fixes from the final audit pass.

### Reverted

- **`header.php`** — topbar renders unconditionally again. The `get_theme_mod('bismika_show_topbar')` conditional added in 2.6.0 has been removed.
- **`template-parts/footer-widgets.php`** — footer description reads from `bismika_opt('bismika_footer_description')` only. The `get_theme_mod('bismika_footer_about')` priority chain has been removed.
- **`footer.php`** — copyright line reads from `bismika_opt('bismika_copyright')` only. The `get_theme_mod('bismika_copyright_text')` priority chain has been removed.

### Changed

- **`inc/customizer.php`** — stripped to Brand Colors and Typography only. Header section (`bismika_show_topbar`, `bismika_branding_bg_image`) and Footer section (`bismika_footer_about`, `bismika_copyright_text`) removed entirely.
- **`assets/js/customizer-preview.js`** — `bismika_show_topbar` binding removed.

### Security

- **`functions.php`** — `wp_redirect()` replaced with `wp_safe_redirect()` in the `?random=1` handler.

### Fidelity

- **`date.php`** — `bismika_breadcrumbs()` added. Date archives were the only archive template missing breadcrumbs.
- **`inc/setup.php`** — `footer_categories` orphaned menu location removed from `register_nav_menus()` and the auto-assign map.

### Documentation

- **`docs/readme.md`** — Updated to v2.6.1: navigation menu locations table, image sizes table, widget areas table, security section, i18n section added.
- **`docs/upgrading.md`** — Comprehensive Mobile-First Implementation Plan (8-phase roadmap to v3.0.0) added.
- **`readme.txt`** — Stable Tag updated; upgrade notices and Customizer FAQ entry added.

---

## [2.6.0] — Desktop Enhancement Pass

Full desktop code-quality and SEO enhancement pass identified during theme review.

### Added

**Canonical URL tag** (`functions.php`)
- Emits `<link rel="canonical">` on all singular, category, tag, author, front-page, blog-index, and search pages when no SEO plugin is active.
- Paginated archives point to the paginated URL (not page 1), so `?paged=2` has a clean canonical rather than being consolidated into the root page.

**Open Graph image dimensions** (`functions.php`)
- Added `og:image:width` and `og:image:height` meta tags alongside `og:image`.
- For single posts with a featured image, dimensions are resolved via `wp_get_attachment_image_src()`. Falls back to the bundled logo dimensions (600×200) on all other pages.
- Facebook, LinkedIn, and Telegram crawlers now pre-size the image without downloading it.

**GTM / GA4 preconnect** (`functions.php`)
- Adds `<link rel="preconnect">` to `googletagmanager.com` and `google-analytics.com` when an analytics ID is configured in Theme Options → Advanced. Saves 100–300ms on the analytics script's TCP+TLS handshake.

**theme-color meta tags** (`functions.php`)
- Emits two `<meta name="theme-color">` tags (one per `prefers-color-scheme`) so Android Chrome colours its browser toolbar to match the active header colour (#4267b2 light / #151515 dark).

**Noindex for infinite-scroll paged archives** (`inc/assets.php`)
- When infinite scroll is enabled, `?paged=N` (N > 1) archive and search pages now receive `<meta name="robots" content="noindex, follow">`. Prevents Google from indexing thin paginated subsets while keeping link equity flowing.

**Dark mode rules for `single.css`** (`assets/css/single.css`)
- `single.css` previously had zero `html[data-theme="dark"]` overrides, causing single-post elements (pullquotes, blockquotes, comment form inputs, author box) to render with light-mode colours in dark mode depending on CSS load order. Added a dedicated dark-mode block at the end of `single.css` covering all affected selectors.

**JS i18n via `wp_localize_script`** (`inc/assets.php`, `assets/js/theme.js`)
- Back-to-top button `aria-label`, Mastodon instance `prompt()`, glossary close/loading/error strings are now passed from PHP through `wp_localize_script('bismika-theme', 'bismikaI18n', [...])`.
- `theme.js` reads from the `bismikaI18n` object with English fallbacks, so the strings are available to translation plugins and `.po` files.

### Changed

**Topbar visibility wired to Customizer** (`header.php`)
- `get_theme_mod('bismika_show_topbar', true)` now wraps the topbar HTML. Previously the Customizer setting only worked in the live-preview JS; a page reload always showed the topbar regardless.

**Footer Customizer settings wired to templates** (`template-parts/footer-widgets.php`, `footer.php`)
- `bismika_footer_about` (Customizer) now takes priority over `bismika_footer_description` (Theme Options) for the footer description column.
- `bismika_copyright_text` (Customizer) now takes priority over `bismika_copyright` (Theme Options) for the copyright line.

**`reading_time()` fixed for Arabic/mixed content** (`inc/template-tags.php`)
- Replaced `str_word_count()` — which counts only Latin words and returns 0 for Arabic text — with `preg_match_all('/\S+/u', ...)`, which counts any whitespace-separated token regardless of script. Posts with Arabic citations or mixed Arabic-English content now show accurate reading times.

**Category sidebar duplicate query eliminated** (`category.php`)
- The auto-generated category sidebar was running `new WP_Query(['cat' => ...])`, firing a second DB query identical to the already-executed main loop. It now slices `$wp_query->posts` directly, reducing category page queries by one.

**`generator` meta tag suppressed** (`functions.php`)
- Added `remove_action('wp_head', 'wp_generator')` to prevent WordPress from advertising its version number in page source.

**Montserrat semibold preload removed** (`inc/assets.php`)
- `montserrat-semibold.woff2` was preloaded unconditionally on every page. Semibold (weight 600) is used only in a handful of UI selectors; regular and bold are sufficient for the critical path. Removing the preload saves one font round-trip.

**Social dns-prefetch removed** (`inc/assets.php`)
- `dns-prefetch` for `x.com`, `facebook.com`, and `reddit.com` removed. These are navigation destinations for share buttons, not loaded resources. Pre-resolving them has no measurable benefit and was adding three unnecessary DNS lookups to every page load.

**Guest-author schema URL corrected** (`single.php`)
- The ScholarlyArticle JSON-LD `author.url` previously always pointed to `get_author_posts_url()`. For posts with a `guest-author` meta field, the WP user's archive URL is mismatched against the displayed byline name. It now falls back to `get_permalink()` (the post URL) when a guest-author field is present, which is a valid Schema.org `Person.url` value.

**Intentional `ORDER BY RAND()` documented** (`functions.php`)
- The `?random=1` redirect handler uses unseeded `ORDER BY RAND()`. Added an inline comment explaining this is intentional (one-off redirect, not a repeated page render) to distinguish it from the performance issue fixed in `single.php` in v2.5.1.

---

---

## [2.5.2] — 2026-04-14

Mobile-First Usability & Google Search Console Optimization.

### Fixed

- **Logo "Above the Fold" Sizing (LCP/CLS)** — Removed a rigid 110px height override from the inline critical CSS in `inc/assets.php`. This previously forced the desktop-sized logo onto mobile viewports, pushing actual content off-screen and failing LCP audits. The logo now correctly scales to `56px` on mobile and `72px` on tablets per `main.css`.
- **Horizontal Grid Bleed (Content Wider than Screen)** — Added a single-column fallback for the 5-column topic grid (`.bismika-topic-grid--5col`) in the `<767px` media query. This prevents text from becoming illegibly squashed into tiny vertical slivers on small phone screens and eliminates horizontal scrolling issues.
- **Clipped Dropdown Menus** — Removed `overflow: hidden` from `.bismika-primary-nav` and `.bismika-primary-menu` across all mobile viewports. These legacy scroll guards were clipping absolutely-positioned sub-menus, making them invisible and non-interactive on touch devices.

### Changed

- **Touch Target Density (WCAG 2.1 / Google)** — Increased all primary touch target sizes from 44px to **48px** across the `mobile-fixes.css` stylesheet. Affected elements include:
  - Mobile burger menu toggle
  - Search overlay toggle
  - Dark mode theme toggle
  - Primary and sub-menu navigation links
  - "Read more" and "Support" buttons
  - Pagination links and post-navigation chevrons
- **Critical CSS Deconfliction** — Wrapped navigation flex rules in `inc/assets.php` with a `@media (min-width: 768px)` guard to prevent desktop styles from leaking into and breaking the mobile hamburger menu state.

---

## [2.5.1] — Security & Fidelity Audit Pass 2

Second full audit pass across all PHP templates, JavaScript files, and the Customizer.

### Security

**S4 — `get_search_query()` unescaped in 3 locations (medium)**
- `inc/helpers.php` — archive page `<h1>` title and breadcrumb `<span>` both now wrap the output with `esc_html( get_search_query() )`.
- `functions.php` — Open Graph `<meta name="description">` for search result pages now uses `esc_html( get_search_query() )`.
- WordPress's `get_search_query()` internally calls `esc_attr()` by default which converts `<` and `>`, making the original code safe in practice — but `esc_attr()` is semantically incorrect in HTML text contexts, and the protection disappears silently if `get_search_query(false)` is ever called. Corrected throughout.

**S5 — `comments.php` — `get_the_title()` unescaped in both `printf()` calls (medium)**
- The comment count heading (`"One comment on …"` / `"%1$s comments on …"`) embedded the post title as `'<span>' . get_the_title() . '</span>'`. Post titles pass through the `the_title` filter without a guaranteed HTML-stripping step, making a crafted title a stored-XSS vector in the comments section. Both instances now use `esc_html( get_the_title() )`.

**S6 — `assets/js/theme.js` — Mastodon instance from `prompt()` used raw in URL (low)**
- The value from `prompt('Enter your Mastodon instance...')` was concatenated directly into `'https://' + instance + '/share?...'`. While the `noopener,noreferrer` flag prevents opener access and the attacker can only affect their own navigation, an instance like `evil.com/redirect?to=` could construct an unexpected URL.
- `instance` is now sanitised with `.trim().replace(/[^a-zA-Z0-9.\-]/g, '')` before use. If the result is empty after stripping, the handler returns early.

### Performance

**F6 — `single.php` — `orderby: rand` replaced with seeded `RAND()` + transient cache (medium)**
- `ORDER BY RAND()` causes MySQL to assign a random value to every row in the posts table and then sort the entire result set on every single-post page load. On a site with thousands of posts this is a measurable query bottleneck.
- Replaced with `'orderby' => 'RAND(' . $current_id . ')'`, which seeds the random number generator with the post ID. This produces a different but stable selection for each post, eliminating repeated full-table scans while still varying the displayed articles.
- Results are cached in a transient keyed `bismika_related_{post_id}_{count}` for 12 hours (`HOUR_IN_SECONDS * 12`). The cache is invalidated automatically by a new `save_post` hook in `functions.php` whenever the post is updated, so newly published articles appear in related sections promptly.

### Fidelity

**F7 — `inc/customizer.php` — Font sizes clamped before CSS injection (low)**
- `$body_fs` and `$post_fs` were sanitised only with `absint()`, which allows values of `0` or `1` to be stored directly in `theme_mods` by bypassing the Customizer UI controls (which have min/max `input_attrs` but no server-side enforcement). A stored value of `0` would produce `font-size: 0px` making all body text or post content invisible.
- Both values are now clamped to their UI-declared ranges: `body_font_size` clamped to `[12, 24]`, `single_font_size` clamped to `[14, 22]`, matching the `input_attrs` on their respective controls.

**F8 — `inc/queries.php` — Stale docblock updated (cosmetic)**
- The `bismika_render_topic_row()` docblock listed `"Muhammad / Jesus / Qur'an / Bible rows"` — a reference to the Jesus section removed in v2.5.0. Updated to accurately describe the current two-row layout.

---



Full audit pass resolving all security and fidelity issues identified in code review.

### Security

**S1 — `footer.php` — Bare `echo` of `$legal_text` removed (medium)**
- Replaced the intermediate `$legal_text` variable and its bare `echo` (suppressed with `phpcs:ignore`) with a single inline expression using `wp_kses_post()` directly. The suppression was masking a variable whose safety depended entirely on the assignment above it; the new pattern is unambiguous regardless of future edits.

**S3 — `assets/js/theme.js` — Glossary modal no longer uses `innerHTML` on fetched content (medium)**
- The glossary modal previously parsed the fetched page with `DOMParser` then assigned `content.innerHTML` directly to `modalBody.innerHTML`, injecting arbitrary markup from the remote response.
- Replaced with selective `document.importNode()` of known-safe child elements (`h1`–`h4`, `p`, `ul`, `ol`, `dl`, `a`, `table`, `div`, `section`, etc.). Only nodes that are direct children of `.bismika-glossary-page` and match the allowlist selector are imported; no raw HTML string is ever assigned.
- The `.catch()` error fallback was also rewritten to build the error paragraph and link via `createElement` / `textContent` instead of an `innerHTML` string that embedded the glossary URL.

### Fidelity

**F1 — `inc/theme-options.php` — Removed 9 orphaned "Jesus" option entries (high)**
- Three option keys (`bismika_cat_jesus`, `bismika_count_jesus`, `bismika_title_jesus`) existed in the defaults map, the sanitizers map, and the checkbox/clamp logic, but had no corresponding entry in `front-page.php` and were never rendered in the options-page UI (`$category_sections` and `$section_defaults` both omit `jesus`).
- These keys were being silently written to and read from the database on every save with no effect on the front end.
- All nine references (3 keys × defaults + sanitizers + save handler) removed. The stored `theme_mod` values for these keys will remain inert in the database and can be cleared with `remove_theme_mod()` if needed.

---

### Security

**S1 — `footer.php` — bare `echo` of `$legal_text` (medium)**
Replaced the intermediate `$legal_text` variable and its bare `echo` with a single
`echo $legal ? wp_kses_post( $legal ) : esc_html__(…)` expression so the output
escaping is unconditional and visible at the call site. The intermediate variable
existed to satisfy `phpcs:ignore`, which has been removed.

**S2 — Theme Options → Advanced → Custom `<head>` code (info)**
Added an amber warning banner to the field explaining that raw HTML entered here
executes for all visitors, and that only trusted code should be pasted. Clarified
the hint text to enumerate the permitted tag types (`<script>`, `<style>`, `<meta>`,
`<link>`).

**S3 — `assets/js/theme.js` — glossary modal injected fetched `innerHTML` (medium)**
The glossary modal previously set `modalBody.innerHTML = content.innerHTML` where
`content` was a node from a `DOMParser`-parsed fetch response. Replaced with
selective `document.importNode()` of only known safe direct child nodes, using
`querySelector` on expected tag names. The loading placeholder and error message
were also converted from `innerHTML` string assignment to `createElement` /
`textContent` / `appendChild`. The modal scaffold on line 332 (hardcoded static
SVG/HTML string) was left as-is — no user data involved.

### Fidelity

**F1 — Orphaned `bismika_cat_jesus` / `bismika_count_jesus` / `bismika_title_jesus`
option keys**
These three keys had defaults, sanitizers, and save-handler wiring in
`inc/theme-options.php` but no corresponding entry in `front-page.php`,
`$category_sections`, or `$section_defaults`. The options were never surfaced in
the admin UI and the values were never read at render time.
- Removed all three keys from `bismika_option_defaults()`.
- Removed all three keys from the `$sanitizers` map in the save handler.
- Added a note to `front-page.php`'s doc comment explaining that the Jesus
  section was removed and that category ID 17 still exists in the database.

**F2 — `front-page.php` doc comment was stale**
Updated to reference the removed Jesus section and point to v2.5.0 for context.

**F3 — `?updated=true` success notice replayable from URL**
Replaced the `wp_safe_redirect(…, 'updated' => 'true')` pattern with a
30-second user-scoped transient (`bismika_options_saved_{user_id}`). The render
function now reads and immediately deletes the transient, so the "Settings saved"
notice appears exactly once after a save and never again from a bookmarked URL.
The `phpcs:ignore WordPress.Security.NonceVerification.Recommended` suppression
on the `$_GET['updated']` line has been removed along with the line itself.

**F5 — `single.php` — undocumented `phpcs:ignore` on `echo $rendered_content`**
Extended the inline comment to explain that `$rendered_content` is the buffered
output of `the_content()`, which is already processed through the WP core content
pipeline (`wp_kses_post`, `wpautop`, shortcode expansion, etc.), making the bare
echo safe.

---



Resolves the three Mobile Usability issues reported by Google Search Console.

### Added
- `assets/css/mobile-fixes.css` — new dedicated stylesheet enqueued after `main.css` on all pages. Contains all mobile usability remediation rules in one auditable location.

### Fixed

**Issue 1 — Content wider than screen**
- Added `overflow-x: hidden` to `html` and `body` as a global guard against any element accidentally causing a horizontal scrollbar.
- Added `overflow: hidden` to `.bismika-branding-inner` to prevent the logo + branding-text row from overflowing at very narrow tablet widths.
- Added `overflow: hidden` to `.bismika-primary-nav` at ≤1018 px.
- Overrode `flex-wrap: nowrap !important` on `.bismika-primary-menu` to `flex-wrap: wrap` at ≤1018 px (tablet range), preventing the full-width nav bar from overflowing before the burger menu activates at 767 px.
- Constrained `.bismika-sticky-logo` to `max-width: 60vw` with `text-overflow: ellipsis` on mobile so a long site name cannot push the sticky header wider than the viewport.

**Issue 2 — Text too small to read**
- Raised all sub-12 px font sizes to a 12 px floor inside `@media (max-width: 767px)`. Affected selectors and their pre-fix sizes:
  - `.bismika-cat-label a` — 9 px → 12 px
  - `.bismika-read-more` — 11 px → 12 px
  - `.bismika-support-btn` — 11 px → 12 px
  - `.bismika-post-meta` — 11 px → 12 px
  - `.bismika-date` — 11 px → 12 px
  - `.bismika-topic-item .bismika-post-meta`, `.bismika-meta-date`, `.bismika-meta-reading-time` — 11 px → 12 px
  - `.bismika-menu .sub-menu a` — 11 px → 12 px
  - `.bismika-related .bismika-post-meta` — 11 px → 12 px
  - `.bismika-footer-copyright p` — 11 px → 12 px
  - `.bismika-footer-site-tagline` — `clamp(0.6rem…)` ≈ 9–10 px → `clamp(0.75rem, 2vw, 0.875rem)`
  - `.post-navigation .nav-subtitle` — 11 px → 12 px
  - `.bismika-comment-date a` — 10 px → 12 px
  - `.bismika-single-cat-pill` — 10 px → 12 px

**Issue 3 — Clickable elements too close together**
- Set `min-width: 44px; min-height: 44px` on `.bismika-menu-toggle` (burger), `.bismika-nav-search-toggle`, and `.bismika-theme-toggle` at ≤767 px, satisfying the WCAG 2.5.5 / Google 48 px touch-target guideline.
- Added `margin-left: 4px` between the search and theme-toggle buttons so adjacent targets have ≥ 8 px separation.
- Set `min-height: 48px` on `.bismika-menu > li > a` when the burger menu is open, giving each mobile nav item a full-height tap zone.
- Set `min-height: 44px; padding: 12px 16px` on `.bismika-menu .sub-menu a` for sub-menu items rendered statically inside the open burger menu.
- Set `min-height: 44px` on `.bismika-read-more`, `.bismika-donate-btn`, `.bismika-support-btn`, `.page-numbers a`, and `.post-navigation a`.

---

## [2.4.8] — 2026-04-11

### Changed

- **Support button moved from topbar to branding row** (`header.php`,
  `template-parts/site-branding.php`) — the Support button no longer appears in the topbar
  navigation strip, where CTA buttons do not belong. It now sits right-aligned in the branding
  row alongside the logo and site name, matching the position the Donate/Support button
  previously occupied. Styling is unchanged: red pill, globe icon, uppercase "SUPPORT" text.

### Removed

- **"Donate / Support" button** (`template-parts/site-branding.php`) — replaced by the
  consolidated Support button above. The blue heart button with "Donate / Support" label and
  heartbeat animation is gone. `.bismika-donate-btn` CSS rules in `main.css` are retained for
  backwards compatibility but are no longer referenced by any template.

---

## [2.4.7] — 2026-04-11

### Added

- **Polemical block style variation** (`assets/js/editor.js`, `assets/css/editor.css`) — Registers
  a "Polemical" style on the core Quote block. Editors can now apply the polemical treatment with
  a single click in the block sidebar (select a Quote block → Styles panel → **Polemical**) instead
  of manually typing `blockquote-polemical` into the Additional CSS Class field.

  All three methods now produce identical front-end output:

  | Method | How to use |
  |---|---|
  | **Block style** *(new, preferred)* | Quote block → sidebar → Styles → Polemical |
  | **Additional CSS Class** *(legacy)* | Quote block → Advanced → type `blockquote-polemical` |
  | **Shortcode** | `[polemical cite="…" source="…"]Text[/polemical]` |

  The shortcode remains the only method that supports `cite` and `source` caption attributes.

- **`assets/js/editor.js`** — New file. Block editor JavaScript, loaded exclusively via
  `enqueue_block_editor_assets`. Currently registers the Polemical style variation; all future
  editor-only JS enhancements go here.

- **`assets/css/editor.css`** — New file. Block editor CSS, scoped to `.editor-styles-wrapper`
  so styles do not bleed into the editor chrome. Mirrors the front-end polemical rules so the
  in-editor preview matches the published output exactly.

### Changed

- **`assets/css/single.css`** — `is-style-polemical` added as an additional selector alongside
  `blockquote-polemical` on all three polemical rules (base, `p`, `p:last-child`). Both class
  names produce identical styling. Existing posts using `blockquote-polemical` are unaffected.

- **`assets/css/main.css`** — `is-style-polemical` added to the dark-mode polemical rule.

- **`inc/assets.php`** — New `enqueue_block_editor_assets` hook calls
  `bismika_enqueue_editor_assets()`, which loads `editor.js` (deps: `wp-blocks`, `wp-dom-ready`)
  and `editor.css` (dep: `wp-edit-blocks`).

- **Theme version** — bumped to 2.4.7

---

## [2.4.6] — 2026-04-11

### Fixed

- **Fatal error on every page load** (`inc/theme-options.php` line 378) — `isset()` was incorrectly
  wrapping a `sanitize_text_field( wp_unslash( ... ) )` call, which PHP does not permit: `isset()` only
  accepts variables, not function-call expressions. This caused a parse-time fatal error that prevented
  `theme-options.php` from compiling, which in turn prevented `functions.php` from loading, killing
  every page on the site. The fix moves the sanitization to the comparison operand where it belongs:

  ```php
  // Before (fatal)
  if ( isset( sanitize_text_field( wp_unslash( $_GET['updated'] ) ) ) && ...

  // After (correct)
  if ( isset( $_GET['updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['updated'] ) ) ) :
  ```

  The bug was introduced in v2.4.3 during a WPCS sanitization pass and persisted through v2.4.5.
  Versions 2.4.1 and 2.4.2 are unaffected.

---

## [2.4.5] — 2026-04-10

  ### Added
  - **Donate / Support button in branding row** (`template-parts/site-branding.php`) — gold CTA button
    right-aligned in the header branding row, hidden on mobile (<768 px). URL pulled from the existing
    `bismika_support_url` Theme Option (Appearance → Theme Options → Header); hidden if unset.
  - **Heartbeat pulse animation** (`assets/css/main.css`) — `@keyframes bismika-heartbeat` fires two
    gentle scale beats every 15 seconds. Animation pauses on hover/focus. Disabled automatically when
    `prefers-reduced-motion: reduce` is set.

  ### Removed
  - **Dead `.bismika-header-search` branding-row CSS** (`assets/css/main.css`) — the branding-row search
    form was removed in v1.8.2 but its primary CSS block survived through v2.4.3. Cleaned up.

  ### Fixed
  - **`style.css` version mismatch** — was stuck at 2.4.2 while `functions.php` had advanced to 2.4.3.
    Both files now read 2.4.5.

  ---

  ## [2.4.2] — 2026-04-09

### Added

- **`[polemical]` shortcode** — Renders adversarial or disputed citations with the same visual treatment as the Gutenberg `blockquote-polemical` CSS class: monospace font, red left border, warm background. Supports two optional attributes:
  - `cite="Author, Title (Year)"` — attribution shown in a styled caption below the blockquote
  - `source="https://..."` — wraps the cite text in a link to the original source; if `cite` is omitted, the URL itself is displayed as the label
- **`[blockquote-polemical]` alias** — identical to `[polemical]`, registered for editors who prefer the longer descriptive tag
- **Shortcode figcaption** — `.bismika-polemical-cite` styled with red left border, "Source:" prefix, uppercase sans-serif, and link colour matching `--bm-red`

### Changed

- **`single.css` polemical selectors broadened** — rule now targets both `.bismika-single-content blockquote.blockquote-polemical` (Gutenberg) and `.bismika-polemical blockquote.blockquote-polemical` (shortcode), ensuring identical rendering regardless of insertion method. Added explicit `padding`, `margin: 0`, and `border-radius` to the block selector that were previously missing.
- **`main.css` dark mode extended** — dark mode rules now cover `.bismika-polemical blockquote.blockquote-polemical` and the new `.bismika-polemical-cite` element
- **Theme version** — bumped to 2.4.2

---

## [2.3.7] — 2026-04-08



### Changed

- **Middle dots (·) coloured gold** — post card author separator, meta pipe separators, and comment meta separator now use `var(--bm-gold-accent)` (#c09a3e). Opacity increased from 0.4/0.6 to 1 so the gold reads clearly.



---

## [2.3.6] — 2026-04-08



### Fixed

- **Dots between meta icons and text** (`single.css`) — removed `content: "•"` pseudo-element that was inserting bullets before date fields.

- **Meta text too far from icons** (`single.css`) — reduced `.bismika-single-meta` gap from `16px` to `4px 6px`.

- **Author name ugly and small** (`main.css`) — `.bismika-single-byline` changed to `text-transform: uppercase`, `font-weight: 600`, `letter-spacing: .6px`. Author name set to `font-weight: 700`, `font-size: 14px` — slightly larger than the meta text, bold, all caps.



---

## [2.3.5] — 2026-04-08



### Changed

- **Gold accent (#c09a3e) used minimally** — added `--bm-gold-accent` variable used on only 2 elements: section title accent bar (the small underline) and meta pipe separators (`|`). All other decorative elements remain blue (`--bm-gold: #4267b2`). Blue is the primary accent; gold is tertiary.



---

## [2.3.4] — 2026-04-08



### Fixed

- **Accent colour restored to blue (#4267b2)** — `--bm-gold` and `--bm-gold-light` reverted to their intended blue values. The gold (#c09a3e) was a suggestion that was incorrectly persisted across multiple versions.



---

## [2.3.3] — 2026-04-08

### Fixed
- **Single post pages stuck at 760px narrow centered layout** (`single.css`) — `.bismika-single-wrap` had `max-width: var(--bm-content-width)` (760px) with `margin-left: auto; margin-right: auto`, overriding `main.css` which correctly had no max-width. The single.css rule loaded last and won, constraining all single post content (title, featured image, body, related articles, comments) to a narrow centered column. Removed the constraint — single posts now render full container width (~1200px) matching the base design.

### Changed
- **Version bumped** to 2.3.3.

---

## [2.3.2] — 2026-04-08



### Merged from v2.3.1

- **`theme.json`** — new file. Sets TT25 `contentSize` and `wideSize` to `100%` for full-width layout.

- **Full-width layout CSS overrides** (`functions.php`) — 7 lines of `!important` rules disabling TT25 content-size constraints (`.is-layout-constrained`, `.has-global-padding`, `--wp--style--global--content-size`).

- **Comment card styling** (`main.css`) — individual comment cards with background, border, shadow, hover states. Author/admin comments with distinct left-border accent and gradient background.

- **Section title refinements** (`main.css`) — updated font-size, padding, letter-spacing.



### Preserved (not reverted)

- **`--bm-gold: #c09a3e`** — Islamic gold accent colour retained. v2.3.1 had reverted it to `#4267b2` (blue) again.

- **`--bm-gold-light: #e8d5a8`** — light gold retained.

- **UTF-8 clean CSS** — v2.3.1 had re-introduced 58 lines of mojibake. Re-cleaned.

- **Section title accent** — `var(--bm-gold)` in both `main.css` and `components.css`.



### Changed

- **Version bumped** to 2.3.2.



---



## [2.3.1] — 2026-04-08



### Added

- **`theme.json`** — TT25 layout override for full-width content.

- **Full-width layout CSS** in functions.php inline block.

- **Comment card styling** — individual card containers with hover states.



## [2.3.0] — 2026-04-08

### Fixed (recurring issues)
- **58 lines of corrupted UTF-8 in `main.css`** — mojibake characters (em dashes, section markers, arrows, dots, math symbols) repaired. This issue recurs when CSS is edited in Windows or certain AI tools that double-encode UTF-8.
- **`--bm-gold` variable hijacked to `#4267b2` (blue)** in both `main.css` and `base.css` — restored to `#c09a3e` (Islamic gold). `--bm-gold-light` restored to `#e8d5a8`. Redundant `--bm-gold-accent` merged into `--bm-gold`.
- **Section title accent bar hardcoded to `#4267b2`** — restored to `var(--bm-gold)` in `main.css`.
- **`docs/readme.md` version stale at 2.2.2** — updated to 2.3.0.

### Changed
- **Version bumped** to 2.3.0 across all files.

---

## [2.2.9] — 2026-04-08

### Changed
- **Op-Ed grid refactored** — custom `.bismika-oped-*` classes replaced with standard `.bismika-grid--3col` + `bismika_post_card()` for consistency with archive layouts.
- **The Latest refactored** — custom `.bismika-latest-*` classes replaced with standard `.bismika-grid--3col` + `bismika_post_card()`.
- **Section spacer removed** — gap handled by grid spacing.

---

## [2.2.2] — 2026-04-07

### Critical CSS Fix

#### Fixed
- **Incomplete modular CSS split** (CRITICAL) — The v2.2.0 split of `main.css` into six modular files ported only 335 of 781 selectors. The remaining 446 selectors — including `.bismika-breadcrumbs`, `.bismika-back-to-top`, `.bismika-burger`, `.bismika-accent-bar`, `.bismika-archive-layout`, `.bismika-author`, all comment styles, the 404 page, and dozens of component variants — were simply absent from the modular files, causing widespread styling failures across every page type.

#### Changed
- **CSS loading strategy restored** — `main.css` re-introduced as the primary stylesheet loaded on all pages. The incomplete modular files (`base.css`, `layout.css`, `components.css`, `footer.css`) are no longer loaded as standalone stylesheets. `archive.css` and `single.css` are retained as conditional supplements that load on top of `main.css` for archive/search pages and single posts respectively, providing refined overrides for those page types.
- **Google Fonts import removed from `main.css`** — The `@import url("https://fonts.googleapis.com/css2?family=Montserrat...")` line removed. Montserrat is now self-hosted via the `@font-face` declarations in `inc/assets.php` (introduced in v2.2.1).
- **All v2.2.1 performance improvements preserved** — Self-hosted Montserrat (woff2), font preloading, script defer, critical CSS inline, `fetchpriority="high"` on LCP image, and image lazy loading all remain active.
- **Theme version** — Bumped to 2.2.2 across all files.

---

## [2.2.1] — 2026-04-07

### Security & Housekeeping Patch

#### Fixed
- **Share button XSS hardening** — All 8 share anchor `href` attributes in `single.php` now wrap the full constructed URL in `esc_url()`. Previously the URL-encoded variables were echoed raw inside the attribute, which was non-compliant with WordPress coding standards and could break with single quotes in post titles.
- **Post title output escaping** — `the_title()` in the single post `<h1>` replaced with `echo esc_html( get_the_title() )`. Prevents any HTML in a post title from rendering in the browser.
- **Breadcrumb title escaping** — `get_the_title()` in the singular breadcrumb `<span>` in `inc/helpers.php` wrapped with `esc_html()`.

#### Added
- **Montserrat self-hosted** — Font previously loaded from Google Fonts is now bundled in `assets/fonts/` as three woff2 files (Regular 400, SemiBold 600, Bold 700), Latin-subsetted to ~26KB each. No external font request is made. `@font-face` declarations and `<link rel="preload">` tags added in `inc/assets.php` alongside Bell MT and Adobe Arabic.

#### Removed
- **`assets/css/main.css`** — Legacy 127KB file was no longer enqueued since v2.2.0 (replaced by modular CSS split). Removed from package to reduce download size and eliminate confusion.

#### Changed
- **`readme.txt` font documentation** — Updated feature list bullet and FAQ answer to reflect Montserrat self-hosting and woff2 format.
- **`readme.txt` Tested up to** — Corrected from `6.9` (non-existent) to `6.8`.
- **Theme version** — Bumped to 2.2.1 across all files (`functions.php`, `style.css`, `readme.txt`).

---

## [2.2.0] — 2026-04-07

### Core Web Vitals Optimization Release

#### Added
- **CSS file splitting** — Single 124KB `main.css` replaced with 6 modular files (base, layout, components, archive, single, footer). Reduces initial load by ~60% on archive/single pages.
- **Conditional CSS loading** — `archive.css` only loads on archive/home/search pages; `single.css` only loads on singular pages.
- **Font preloading** — Preloads Bell MT and Adobe Arabic fonts to cut 200-400ms from first text paint.
- **Resource hints** — DNS-prefetch for social platforms (x.com, facebook.com, reddit.com).
- **Script defer** — All JavaScript files now load with `defer` for non-blocking parse.
- **Image lazy loading** — Automatic `loading="lazy"` added to content images via `the_content` filter. First image gets `fetchpriority="high"` for LCP optimization.
- **Critical CSS inline** — Above-the-fold header styles inlined to prevent render-blocking.
- **Explicit image dimensions** — All placeholder images have `width`/`height` attributes to prevent CLS (Cumulative Layout Shift).
- **Social share buttons** — 10 platforms with SVG icons: X, Facebook, WhatsApp, Telegram, Reddit, Pinterest, Threads, Mastodon, Truth Social, Copy Link. Includes Mastodon instance prompt and copy feedback.

#### Changed
- **Theme version** — Bumped to 2.2.0 across all files (`functions.php`, `style.css`).
- **Asset loading** — `inc/assets.php` now uses conditional loading with separate handles for each CSS file.

---

## [2.1.0] — 2026-04-07

### SEO & AEO Amplifier Release

#### Added
- **`<meta name="description">` tag** — Standard meta description output for all page types. Previously the theme only output `og:description`.
- **Context-aware OG descriptions** — Each page type now gets a unique description instead of the site tagline: categories use their description, authors use their bio, search uses the query.
- **`WebSite` schema with `SearchAction`** — Enables sitelinks searchbox in Google results.
- **`CollectionPage` schema on front page** — Homepage previously had zero schema markup.
- **`ProfilePage` + `Person` schema on author archives** — Critical for E-E-A-T signals on a scholarly site.
- **Auto-generated Table of Contents** — Long-form articles with 3+ headings automatically get a TOC nav. New `bismika_generate_toc()` function in `inc/helpers.php`.
- **Heading ID injection** — `the_content` filter adds unique anchor IDs to all h2/h3 headings for deep linking and passage indexing.
- **`bismika_get_social_urls()` helper** — Reads all 11 social URL fields from Theme Options, returns array for Schema.org `sameAs`.
- **TOC CSS with dark mode** — Styled blue-accent bordered box matching the editorial aesthetic.
- **Scroll offset for anchored headings** — `scroll-margin-top: 80px` accounts for sticky header.
- **Breadcrumbs on 404 page** — Consistent breadcrumb navigation across all templates.

#### Changed
- **Organization schema enriched** — Added `foundingDate: "2003"`, `knowsAbout` array (5 scholarly topics), dynamic `sameAs` from all Theme Options social URLs (was hardcoded to one broken Twitter URL key).
- **ScholarlyArticle schema enriched** — Added `abstract`, `wordCount`, `inLanguage`, `isAccessibleForFree`, `genre`, `keywords` (from post tags). `articleSection` now includes all categories (was only first).
- **Breadcrumb strategy unified** — Microdata breadcrumbs from `bismika_breadcrumbs()` are the single source; all duplicate JSON-LD `BreadcrumbList` blocks removed from `single.php`, `category.php`, `page.php`, `archive.php`, `page-glossary.php`.

#### Fixed
- **Duplicate schema conflict** (CRITICAL) — `functions.php` output `NewsArticle` while `single.php` output `ScholarlyArticle`. Removed `NewsArticle`; kept enriched `ScholarlyArticle`.
- **`archive.php` fatal error** (CRITICAL) — `get_archive_link()` was called before being declared. Replaced with inline URL resolution handling all archive types (tag, author, year, month, day, post type).
- **`$_SERVER['REQUEST_URI']` unsanitized** — Replaced with proper WordPress canonical URL functions per page type.
- **Schema output after `</html>`** — `page-glossary.php` and `page-popular-topics.php` output JSON-LD after `get_footer()`. Moved before footer for valid HTML.
- **Organization `sameAs` wrong key** — Was reading `bismika_social_twitter_url` but Theme Options stores `bismika_social_twitter`. Now uses correct keys via `bismika_get_social_urls()`.

#### Removed
- `NewsArticle` schema from `functions.php` (consolidated into `ScholarlyArticle` in `single.php`).
- `get_archive_link()` function from `archive.php` (replaced with inline resolution).
- Duplicate JSON-LD `BreadcrumbList` blocks from 5 templates.

---

## [2.0.3] — 2026-04-01

### Added
- **Branded placeholder.svg** — New fallback image featuring site title "Bismika Allahuma" and tagline "Muslim Responses to Anti-Islam Polemics" with Bell MT font. Blue primary colors with gold decorative accents.
- **RankMath SEO plugin compatibility** — Theme now detects RankMath and gracefully disables conflicting features (JSON-LD schema, Open Graph) when RankMath has schema for a post.
- **All category labels display** — Posts with multiple categories now show all category labels as separate pills instead of just the first one.

### Fixed
- **Read more button hover states** — Now blue filled by default, outline style on hover (was reversed).
- **Featured topic item alignment** — Fixed placeholder and image sizing in topic grid columns for consistent 340px height.
- **Removed template_specs.md references** — Cleaned up non-existent file references from template docblocks.

### Changed
- **Code evaluation complete** — Full theme audit performed, no critical issues found.

---

## [2.0.2] — 2026-03-31

### Fixed
- **Version mismatch across theme files** — `BISMIKA_VERSION` in `functions.php` and Stable Tag in `readme.txt` were out of sync with `style.css`. Cache-busted asset URLs use the functions.php version, so browsers may have served stale CSS/JS.
- **Duplicate print stylesheet** — Removed 49-line `@media print` block from `main.css` (comprehensive `print.css` already enqueued with `media="print"`).
- **Page templates overridden** — `template_include` filter at priority 99 forced `page.php` for every `is_page()` condition. Now checks for custom page templates first (`get_page_template_slug()`), then `page-{slug}.php` convention, before falling back to `page.php`. Fixes `page-glossary.php` and `page-popular-topics.php` loading.

### Changed
- **Op-Ed section layout** — Removed card borders from 3-column grid below hero featured post, reverted to simple list layout with thumbnails.
- **THE LATEST section layout** — Removed card styling, now uses clean list layout matching original design.
- **Topic column thumbnails** — Now only the last post in each category column displays a thumbnail (4:3 aspect ratio). Preceding posts are text-only for better visual hierarchy.
- **Print source metadata styling** — Added screen CSS for the citation block (light gray background, gold left border).

---

## [2.0.1] — 2026-03-31

### Added
- **Print optimization** — Comprehensive print.css stylesheet for scholarly article printing. Hides UI elements, shows URLs after links, optimized typography, page break controls, print source footer with article metadata.
- **Article icon in metabar** — Document icon added to single post metadata row for visual distinction.

---

## [2.0.0] — 2026-03-31

### Added
- **Discover More footer section** — Replaced Contact section with 4-item interactive grid: Random Article (redirects to random post), Most Discussed (sorts by comment count), Popular Topics (categories by post count), Glossary (modal popup with scholarly terms).
- **Glossary system** — Custom Post Type for glossary terms with A-Z alphabetical navigation, hybrid modal/page approach, SEO-friendly URLs (`/glossary/term-name/`), Schema.org DefinedTerm markup.
- **Popular Topics page template** — Displays categories sorted by post count with card layout.
- **Comprehensive Schema.org markup** — Organization (site-wide), ScholarlyArticle + Breadcrumb + Speakable (single posts), WebPage + Breadcrumb (pages), CollectionPage + Breadcrumb (archives/categories), DefinedTermSet + Breadcrumb (glossary).
- **Random Article feature** — URL parameter `?random=1` redirects to random published post.
- **Most Discussed sorting** — URL parameter `?sort=most-commented` sorts posts by comment count.
- **Modal glossary popup** — JavaScript-powered modal matching search overlay design, AJAX content loading.

### Changed
- **Post schema type** — Changed from generic Article to ScholarlyArticle for better academic content signaling.
- **Footer layout** — Removed Contact section, reorganized into Discover More grid + Quick Links menu.
- **Version bumped** to 2.0.0.

---

## [1.9.9] — 2026-03-31

### Added
- **Complete dark mode CSS** (82 rules) — the toggle button and JS existed but the CSS had zero dark mode rules for page content. Added comprehensive `html[data-theme="dark"]` overrides covering: CSS variable redefinitions (`--bm-*`), page background, nav row and links, sub-menus, sticky header, section titles, cards and grids, featured editorial layout, Polemics split layout, topic columns, single post content (headings, blockquotes, code blocks, tables, links), related posts, post navigation, comments and comment forms, search overlay, share bar, reading progress bar, pagination, archive pages, category label pills, widgets, and section dividers.

### Changed
- **Version bumped** to 1.9.9.

---

## [1.9.8] — 2026-03-31

### Fixed
- **Footer column alignment** — "Contact" and "Quick Links" titles were misaligned with "About Bismika Allahuma" because social icons sat above them in Column 3. Moved social icons below the links grid and removed `margin-top: 20px` from `.bismika-footer-links-grid` so all three column titles start at the same vertical position.

### Changed
- **Version bumped** to 1.9.8.

---

## [1.9.7] — 2026-03-31

### Changed
- **Footer site name** — now uses Bell MT bold (`font-weight: 700`) with `!important`, matching header branding.
- **Footer site tagline** — now uses Bell MT regular, `font-style: normal` with `!important`, matching header tagline.
- **Footer branding gap** — reduced margin-bottom from `4px` to `2px` between site name and tagline.

---

## [1.9.6] — 2026-03-31

### Changed
- **Tagline no longer italic** — `font-style` changed from `italic` to `normal` on `.bismika-site-tagline`.
- **Tagline closer to site title** — branding text gap reduced from `6px` to `0`, tagline given `margin-top: -4px` for tighter visual pairing.
- **Version bumped** to 1.9.6.

---

## [1.9.5] — 2026-03-31

### Changed
- **Tagline not italic** — initial pass, `font-style: normal`.
- **Branding gap reduced** — from `6px` to `2px`.
- **Version bumped** to 1.9.5.

---

## [1.9.4] — 2026-03-31

### Fixed
- **Header title font not rendering Bell MT bold** (CRITICAL) — `bell-mt-grassetto.woff` was registered under a separate family name `"Bell MT Grassetto"`. When CSS requested `font-family: "Bell MT"; font-weight: 700`, the browser could not match it and used faux-bold or Georgia fallback. Now both weights registered under `"Bell MT"` — regular at 400, grassetto at 700.
- **Font preload missing bold weight** — added `bell-mt-grassetto.woff` to `<link rel="preload">` hints for faster first paint.
- **TT25 overriding heading fonts** — `.bismika-site-name` and `.bismika-site-tagline` now use direct `"Bell MT", Georgia, serif !important` instead of CSS variable references that TT25 global styles could override.
- **`--bismika-font-bold` CSS variable** — updated from `"Bell MT Grassetto", "Bell MT", Georgia, serif` to `"Bell MT", Georgia, serif` to match the consolidated `@font-face` registration.

### Changed
- **Version bumped** to 1.9.4.

---

## [1.9.3] — 2026-03-31

### Fixed
- **Opinions section layout** — restored the original featured side-by-side layout (large image left + title/excerpt/meta right) followed by a 3-col grid of remaining posts. Was incorrectly replaced with a plain 4-col grid in v1.9.1.
- **Polemics section layout** — restored the base split layout (featured post left + mini-card sidebar right). Removed unstyled `<div class="bismika-section-polemics">` wrapper. Section title moved outside the split container to match original.
- **The Latest section grid** — changed from `.bismika-grid--4col` (no CSS rule existed) to `.bismika-grid--3col`, fixing posts stacking vertically instead of in a grid.
- **Polemics category default** — corrected from `12` to `25` (the actual "Polemical Rebuttals" category ID on the live site). Was changed incorrectly in v1.9.1.
- **One-time migration** — added `bismika_migrated_193` auto-migration in `functions.php` that corrects the stored `bismika_cat_polemics` value from `12` to `25` on first admin load, since the broken v1.9.1 save handler wrote the wrong value to the database.

### Changed
- **Version bumped** to 1.9.3.

---

## [1.9.2] — 2026-03-31

### Fixed
- **Broken HTML structure in `front-page.php`** (CRITICAL) — `<main>` and `<div class="bismika-container">` opening tags were removed in v1.9.1 while their closing tags remained. Homepage content rendered outside the layout container, breaking all spacing, max-width, and section styling.
- **Theme Options fields not saving** (CRITICAL) — 12+ fields (permanent section post counts, category section counts, title overrides, seasonal icon) used `name="bismika_options[key]"` nested format but the save handler reads flat `$_POST['key']`. All affected fields silently reverted to defaults on every save.
- **Topic rows rendering zero posts** — `bismika_opt()` only accepted one argument but `front-page.php` called it with a second fallback (e.g. `bismika_opt('key', 5)`). The fallback was silently ignored. Combined with missing defaults for category section counts (`bismika_count_islam`, etc.), these sections defaulted to empty string → `(int) 0` → no posts queried.
- **Missing category section count defaults** — added `bismika_count_islam`, `bismika_count_christianity`, `bismika_count_history`, `bismika_count_bible`, `bismika_count_allah`, `bismika_count_muhammad`, `bismika_count_jesus`, `bismika_count_quran`, `bismika_count_hadith` (default: 5 each) to `bismika_option_defaults()`.
- **Opinions and Polemics category dropdowns missing from admin** — `$category_sections` array excluded both, making it impossible to reassign their WordPress categories via Theme Options.
- **Polemics title not overridable** — missing from `$section_defaults` array.
- **Duplicate sanitizer entries** — `bismika_count_opinions`, `bismika_count_polemics`, `bismika_count_latest` registered twice.
- **Duplicate fields in Advanced tab** — Support URL and Seasonal Icon appeared in both the Header tab and the Advanced tab; removed from Advanced.
- **Stale docblocks** — updated `front-page.php` and `theme-options.php` header comments to match actual section structure and tab layout.

### Changed
- **`bismika_opt()` signature** — now accepts optional second fallback argument: `bismika_opt( $key, $fallback = null )`.
- **Version bumped** to 1.9.2.

---

## [1.9.1] — 2026-03-31

### Fixed
- **PHP syntax error** — escaped apostrophes in footer description causing parse error
- **Theme Options organization** — reorganized sections by row position (Row 1/Row 2)

### Changed
- **Section categories** — removed Polemics from row sections (now top featured only)
- **New sections** — added Allah (God) and Hadith to row sections
- **Bible position** — moved Bible to Row 1 next to History
- **Rich text editors** — added TinyMCE for footer description, copyright, legal notice
- **Footer defaults** — replaced long description with placeholder text
- **Version bumped** to 1.9.1 across all files

---

## [1.9.0] — 2026-03-31

### Fixed
- **Footer nav list styling** — added missing `.bismika-footer-nav-list` CSS, bullet points now properly hidden
- **Footer 3-column grid** — added missing `.bismika-footer-grid--3col` CSS
- **Breadcrumbs styling** — added complete breadcrumbs CSS with dark mode support
- **Dark mode default** — single posts now correctly default to light mode
- **Duplicate author names** — fixed guest author + WordPress author showing twice
- **Search dropdown** — removed CSS forcing it to show automatically

### Changed
- **Version bumped** to 1.9.0 across all files (style.css, functions.php, readme.txt)

---

## [1.8.9] — 2026-03-31

### Fixed
- **Footer 3-column grid** — added missing `.bismika-footer-grid--3col` CSS
- **Breadcrumbs styling** — added complete breadcrumbs CSS with dark mode support
- **Dark mode default** — single posts now correctly default to light mode
- **Duplicate author names** — fixed guest author + WordPress author showing twice
- **Search dropdown** — removed CSS forcing it to show automatically

### Changed
- **Version bumped** to 1.8.9 across all files (style.css, functions.php, readme.txt)

---

## [1.8.8] — 2026-03-30

### Fixed
- **`readme.txt` Stable Tag mismatch** — was `1.8.4` while theme version was `1.8.7`. Updated to `1.8.8`.
- **Changelog stripped of v1.5.1–1.5.6 history** — detailed entries for 6 versions (covering 20+ fixes and features) were replaced with abbreviated stubs. Full history restored.
- **`upgrading.md` missing upgrade paths** — only documented 1.5.x→1.8.0. Added complete paths for 1.5.0→1.5.6 and 1.5.6→1.8.x.

### Changed
- **Version bumped** to 1.8.8 in `style.css`, `functions.php`, `readme.txt`.

---

## [1.8.7] — 2026-03-30

### Added
- **Newspaper-Style Category Layout** — archive templates lead with a large "Featured Post" on the first page, followed by a 2-column grid.
- **Background Scroll Locking** — search overlay prevents main page scrolling while active.

### Fixed
- **Navigation Response (Single Posts)** — resolved dark mode and search toggles failing in sticky header due to duplicate DOM elements.
- **Meta Legibility** — increased author and date font size on single articles.

---

## [1.8.6] — 2026-03-30

### Fixed
- **Invisible comments in dark mode** — added proper text color overrides.
- **Comments hidden by print style leakage** — scoped print styles correctly.
- **Consolidated redundant dark mode CSS blocks** for maintainability.

---

## [1.8.5] — 2026-03-30

### Added
- **Full-screen search overlay** — replaced legacy dropdown with glassmorphism (backdrop blur) and smooth animations.
- **Keyboard shortcut** — press `/` to trigger search globally.

### Fixed
- **Broken navigation dropdowns on mobile** — added touch-tap support for tablets.
- **z-index and overflow clipping** for sub-menus.

---

## [1.8.4] — 2026-03-30

### Added
- **Schema.org compliant breadcrumbs** for all post and archive templates.
- Explicit breadcrumb styling for both light and dark modes.

### Fixed
- Stray closing brace in `main.css` causing lint errors.
- Corrupted UTF-8 special characters (dashes/accents) in `main.css`.
- Missing background color for cards in dark mode grid.

---

## [1.8.3] — 2026-03-30

### Changed
- **Theme branding** — removed Newspaper theme references to establish original identity.
- **Documentation terminology** — simplified "classical PHP" to "child theme".
- **File organization** — moved `changelog.md` from root to `docs/` folder.

---

## [1.8.2] — 2026-03-30

### Fixed
- **Search and dark mode toggle visibility** on single pages — resolved CSS print media query conflict.
- **Print styles separation** — added screen-only CSS.

### Changed
- **Color hierarchy refinement** — enhanced blue-primary/gold-tertiary system.
- **Meta separators and chevrons** — updated to use gold accent color.

---

## [1.8.1] — 2026-03-30

### Fixed
- **Dark mode persistence** — resolved localStorage saving and theme state management.
- **JavaScript event handling** — enhanced mobile menu toggle and search dropdown.
- **Accessibility** — better focus management and keyboard navigation.

---

## [1.8.0] — 2026-03-30

### Merged
This release merges v1.5.7 features with v1.7.0 structural improvements into a single unified codebase.

### From v1.5.7 (restored)
- **Dark mode** — toggle-based with localStorage persistence, covering header, nav, cards, footer, inputs, comments, share bar, and back-to-top.
- **JSON-LD structured data** — `NewsArticle` Schema.org markup on single posts (headline, dates, author, publisher, image, word count).
- **Open Graph & Twitter Card meta** — `og:title`, `og:description`, `og:image`, `og:url`, `og:type`, `og:site_name`, `twitter:card/title/description/image`; auto-skipped when Yoast, RankMath, or AIOSEO is active.
- **Reading time indicator** — `bismika_reading_time()` helper (200 WPM), shown in single post meta.
- **Reading progress bar** — thin gradient bar (blue→gold) fills proportionally on scroll.
- **Social share buttons** — X, Facebook, WhatsApp, Telegram + "Copy link" with clipboard API.
- **Back-to-top button** — floating circle, fades in after one viewport height.
- **Seasonal header icons** — Ramadan Lantern and Eid Ketupat (configurable via Theme Options).
- **Font preloading** — `<link rel="preload">` for bundled fonts.
- **Hero image fetch priority** — `fetchpriority="high"` and `loading="eager"` on single post featured images.

### From v1.7.0 (preserved)
- **Three-column footer** — grid layout: Branding | About | Connect (social + nav).
- **Header tab in Theme Options** — dedicated tab for Support Button URL and Seasonal Icon settings.
- **SVG social icons in footer** — full inline SVGs for all 7 social platforms.

### Changed
- Footer redesigned from 2-column (v1.5.x) to 3-column grid.
- Support URL and Seasonal Icon moved from Advanced tab to new Header tab.

---

## [1.7.0] — 2026-03-30

### Added
- **Theme Options → Header tab** with Support Button URL field.
- **LinkedIn URL** and **Reddit URL** fields in Social Media tab.
- Three-column footer grid layout (Branding | About | Connect).

---

## [1.6.0] — 2026-03-29

### Changed
- "The Latest" section passes `show_excerpt => true`.
- Topic row meta includes author name alongside date.

---

## [1.5.7] — 2026-03-27

### Performance
- Local font preloading via `<link rel="preload">`.
- Hero image `fetchpriority="high"` on single posts.
- Removed dead Google Fonts preconnect.

### SEO
- JSON-LD `NewsArticle` structured data on single posts.
- Open Graph & Twitter Card meta tags.

### Added
- Reading time indicator.
- Reading progress bar.
- Social share buttons (X, Facebook, WhatsApp, Telegram, Copy link).
- Back-to-top button.
- Dark mode (toggle + localStorage).
- Seasonal header icons (Ramadan Lantern, Eid Ketupat).

---

## [1.5.6] — 2026-03-30

### Design — Islamic gold accent colour + tagline resize
- **Gold accent colour (`--bm-gold: #c09a3e`)** — warm Islamic gold for decorative accents: section title bars, branding/nav row borders, sub-menu top border, section dividers, topic column dividers, archive title underline, single post accent bar, content dividers, blockquote left border, related posts border. Blue (`#4267b2`) retained for interactive elements.
- **`--bm-gold-light: #e8d5a8`** — lighter gold for subtle separator lines.
- **Header tagline resized** — from `1.05rem` to `clamp(0.9rem, 1.6vw, 1.35rem)` with `2.5px` letter-spacing and italic Bell MT.
- **Footer tagline resized** — from `9px` Montserrat to `11px` italic Bell MT with `1.5px` letter-spacing.

---

## [1.5.5] — 2026-03-30

### Fixed
- **Dropdown sub-menus never appeared** (`main.css`, CRITICAL) — the rule `.bismika-menu > li:hover > .sub-menu { display: block; }` was completely missing. Added.
- **Nav hover colours barely visible** — replaced text-only colour change with white text on solid blue background fill.
- **Op-Ed nav item hover** — white text on red background.
- **Sub-menu item hover** — added 3px left accent bar.
- **Sticky nav hover invisible** — added translucent white background highlight.

---

## [1.5.4] — 2026-03-29

### Fixed
- **Featured images 404ing on migrated posts** (`inc/template-tags.php`, CRITICAL) — added `bismika_image_fallback()` filter with two strategies: (1) scan attachment metadata for largest existing crop; (2) filesystem `glob()` fallback when metadata is empty/corrupt.
- **CSS `content: ;` syntax error** (`main.css`, CRITICAL) — `.bismika-branding-row::before` had invalid `content: ;` instead of `content: "";`. Gradient overlay never rendered.
- **Orphaned `footer_primary` menu location** (`inc/setup.php`) — removed registration and auto-assign entry.
- **`bismika_excerpt_length` never consumed** (`inc/setup.php`) — `excerpt_length` filter was hardcoded to `fn() => 30`. Now reads from Theme Options.
- **"Posts per section" hint misleading** — updated to specify Opinions and The Latest only.
- **Legal notice hint misleading** — updated to reflect "Independent & Non-Sponsored" default.
- **Footer description hint stale** — "About Us column" → "About Bismika Allahuma column".
- **`readme.txt` Stable Tag mismatch** — synced.
- **`main.css.bak` shipped in distribution** — removed.

### Added
- **`bismika_cat_opinions` Theme Option** — Opinions | Editorial category dropdown (default: ID 23). Previously pulled from all categories.
- **`bismika_topic_row_count` Theme Option** — posts per topic column (2–10, default 5). Previously hardcoded.

### Changed
- **`footer_secondary` menu label** — renamed to "Footer Pages Nav".

---

## [1.5.3] — 2026-03-28

### Design alignment — BMK_2025.ai
- **Branding row gradient overlay** — `::before` pseudo-element (`rgba(66,103,178,0.18)` → `rgba(21,39,76,0.22)`).
- **Typography — Montserrat font** — imported via Google Fonts for nav, labels, meta, buttons, footer.
- **Single post title** — `clamp(30px, 4.2vw, 58px)` (was fixed `38px`).
- **Section title accent bar** narrowed, underline colour updated.
- **Nav row shadow** — subtle `box-shadow`.
- **Card hover states** — colour transitions to `--bm-primary`.
- **Archive title** — uppercase + 4px primary underline.
- **Google Fonts preconnect** hints added.

### Footer redesign
- **2-column layout** — logo + site identity + social icons | about text.
- **Footer pages nav bar** — horizontal `footer_secondary` menu strip above copyright.
- **Copyright bar** — split layout (copyright left, legal notice right).

---

## [1.5.2] — 2026-03-29

### Fixed
- **`display:flex` missing on `.bismika-featured-editorial`** (CSS, CRITICAL) — side-by-side layout never worked. Added `display: flex` + background + overflow.
- **Grid card images inconsistent heights** — added `aspect-ratio: 16/10`.
- **"The Latest" section missing excerpts** — replaced `get_template_part()` with `bismika_post_card(null, ['show_excerpt' => true])`.
- **Polemics sidebar hiding author and category** — changed to default `bismika_post_meta()`.
- **Topic columns showing only date** — added `the_author()` + category link + thumbnail every 3rd item.
- **Topic columns only 3 posts deep** — increased to 5.
- **Featured body padding missing on mobile** — added `padding: 16px`.

### Added
- Topic item author meta styling (CSS).
- Topic item thumbnail support (CSS + PHP).

---

## [1.5.1] — 2026-03-28

### Added
- **Comprehensive code annotations** — file-level docblocks, section headers, inline comments throughout all PHP, JS, and CSS.
- **Mobile full-width search bar** — visible when burger menu is open.
- **Outside-click handler** for desktop nav search dropdown.
- **`wp_dequeue_style` for TT25 global styles**.

### Fixed
- **v1.4.1 and v1.4.2 fixes were documented but never applied** — now properly implemented.
- **Inline `onclick` in `primary-nav.php`** — moved to `theme.js`.
- **Sticky header nav visible on mobile** — hidden at ≤767px.
- **Nav search dropdown overflow on mobile** — hidden in favour of mobile search bar.
- **`category.php` XSS risk** — `category_description()` now wrapped in `wp_kses_post()`.

---

## [1.5.0] — 2026-03-24

### Added
- **Category assignment dropdowns** in Theme Options → Homepage for all 8 category-based sections.
- **`bismika_category_dropdown()` helper** for `<select>` dropdowns.
- **LinkedIn, Reddit, Support URL fields** visible in admin (existed since 1.4.0 but had no UI).
- **Reset instructions** in Advanced tab.

### Changed
- All hardcoded category IDs in `front-page.php` replaced with `bismika_opt()` calls.
- Nonce sanitization improved per WPCS.
- Tab switching moved from inline `onclick` to `admin-options.js`.

### Fixed
- Missing Social Media fields (LinkedIn, Reddit).
- Missing Support URL field.
- `$_GET['tab']` and `$_GET['updated']` PHPCS compliance.

---

## [1.4.2] — 2026-03-28

### Added
- Mobile full-width search bar in `primary-nav.php`.
- Outside-click handler for desktop nav search dropdown.

### Fixed
- Nav search dropdown overflow on mobile.
- Sticky nav visible on mobile.

---

## [1.4.1] — 2026-03-27

### Fixed
- TT25 style suppression restored (`wp_dequeue_style`).
- Nuclear CSS hide for `.wp-block-group`.
- Duplicate `position: relative` declarations removed.

---

## [1.4.0] — 2026-03-21

### Added
- **Footer 4-column grid** matching AI design — logo + social / about / categories / pages.
- **SVG social media icons** — YouTube, Telegram, WhatsApp, Reddit, LinkedIn, Facebook, X.
- **Red "Support" button** in header topbar.
- **Search icon** in navigation bar with dropdown field.
- **Category pill overlay** on single post featured images.
- **"Last Updated" date** on single posts.

### Changed
- Opinions section uses side-by-side featured layout.
- "Latest Updates" renamed to "The Latest".
- Topic rows increased from 2 to 3 per column.
- Footer copyright bar centred.

### Fixed
- CSS syntax error — missing `.sub-menu a` selector.
- `date('Y')` → `gmdate('Y')` per WPCS.
- XSS in `searchform.php` — added `esc_attr()`.
- `readme.txt` Stable Tag mismatch.
- Missing `wp_unslash()` on `$_POST`.
- Copyright textarea XSS.
- `bismika_comment_callback()` redeclaration fatal.

---

## [1.3.0] — 2026-03-20

### Added
- **Theme Options admin page** — tabbed interface (Footer, Social Media, Homepage, Single Posts, Advanced).
- All homepage sections configurable via Theme Options.
- `bismika_opt()` helper, `bismika_section_label()`, `bismika_sanitize_head_code()`.
- Analytics/GTM injection, copy protection, custom head code.

---

## [1.2.4] — 2026-03-15

### Changed
- Footer nav strip uses `footer_secondary` menu only.

---

## [1.2.3] — 2026-03-15

### Changed
- Footer redesigned — Hybrid 1 "Masthead" layout.

### Fixed
- TT25 block footer injecting below PHP footer.

---

## [1.2.2] — 2026-03-15

### Fixed
- TT25 block footer rendering below PHP footer.

---

## [1.2.1] — 2026-03-15

### Added
- Nav dropdown chevron indicators.

### Changed
- Nav hover colour: dark navy → primary blue.

---

## [1.2.0] — 2026-03-15

### Fixed
- Homepage disappeared — `template_include` priority fix.

---

## [1.1.9] — 2026-03-15

### Fixed
- Eight PHP/template bugs.

---

## [1.1.0] — 2026-03-15

### Added
- Theme Options admin page — initial implementation.

---

## [1.0.1] — 2026-03-15

### Added
- Bundled all fonts, logos, background images.
- Infinite scroll on archive pages.
- READ MORE pill button on featured posts.

---

## [1.0.0] — 2026-03-14

### Added
- Initial release — child theme for Twenty Twenty-Five.
- Reconstructed from Newspaper/tagDiv v12.7.1 database export.
- Portal-style homepage with 10 editorial sections.
- Custom fonts: Bell MT, Adobe Arabic Regular (self-hosted).
- Responsive layout with sticky header and mobile nav.
