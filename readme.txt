=== Bismika Allahuma ===
Contributors: bismikaallahuma
Tags: blog, news, full-site-editing, block-patterns, custom-colors, editor-style, featured-images, threaded-comments, wide-blocks
Requires at least: 6.9
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 3.0.411
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block child theme of Twenty Twenty-Five for Bismika Allahuma: Muslim Responses to Anti-Islam Polemics (bismikaallahuma.org).


== Description ==

Bismika Allahuma answers the claims made against Islam. The theme presents
the archive of responses for English-speaking readers: Muslims
with questions, Christians and the curious, and researchers.

Every page is built from core blocks:

* The original masthead and footer, with DONATE, CONTRIBUTE and CONTACT and the section menu.
* A home page that updates itself as articles are published: Opinions |
  Editorial hero, New Here? Start Here., Polemics, The Latest, Editor's
  Picks, Topic Index, Never Miss a Response, and the search and book
  panels.
* An article page with a clear metadata bar, scripture and quotation
  panels, a "Next in" panel, Latest Articles and a Discussion.
* Subject, topic and search pages with a lead card and a card grid.
* Three reader guides: For Muslims, For Christians, For Researchers.
* A full-screen search overlay (press / on any page).
* Fixed AdSense slots that never sit beside a verse, hadith or quotation.
* Colour schemes in Theme Options and as style variations.
* Site Setup: a one-time reorganisation on the first admin visit, with a
  report and a full Undo.
* Citations, justified text, a closing mark and a table of contents, built
  in and set in Theme Options.
* Qur'an, hadith, Hebrew and Greek set as text in their own fonts, never
  as pictures; images in WebP and AVIF.
* A schema.org graph on every page, merged into Rank Math's.
* Branded error and maintenance pages, and a security scan with alerts.
* Footnotes, an abstract box, writers' names, a contact form with
  Messages, a Videos section and response indexes, built in.
* Pictures that open full size, with captions and a description for every
  image.
* Wikipedia previews on links and on words marked in the editor.
* Translations told to search engines (hreflang), unlisted articles,
  cookie consent with the shared consent interface, and a private sign-in
  address, built in; the separate plugins for these are taken over.
* The Sitemap page drawn as an index of Rank Math's HTML sitemap, and a
  glossary of the terms of the debate at /glossary/, linked in the footer.
* Bible quotations in the theme's articles from the English Standard
  Version, each reference linked to its verse.
* Salutations as their Arabic ligatures (ﷺ and the others), a photograph
  for every article, and subject guides at /responses/.
* An "Add as a preferred source" invitation for Google, in the theme's
  colours, after each article, in the share bar and on the home page.
* Text that fills the page width on wide screens, beside the contents or
  without them, and FAQ sections kept out of the contents.
* Answers to two WordPress core advisories (pingback SSRF, sign-up keys).

== Installation ==

1. Install and keep Twenty Twenty-Five (the parent theme).
2. Upload a zip whose folder is BMK in Appearance, Themes, Add New, and
   choose "Replace current with uploaded". GitHub's "Download ZIP" unpacks
   to BMK-main: rename that folder to BMK and zip it again, or WordPress
   installs it as a second theme and the live site does not change.
3. Visit the Dashboard as an administrator. Site Setup runs the new steps
   once.
4. Review Appearance, Site Setup and Appearance, Theme Options.

See docs/upgrading.md before upgrading from 2.x.

== Configuration ==

Appearance, Theme Options:

* General: DONATE and CONTRIBUTE links (CONTACT uses the editor's contact link), seasonal icon, footer About text, copyright,
  the editor's card, Google preferred source (on or off, where, dialog
  colour), parallax (strong, gentle, off).
* Homepage: article counts, subject categories, section titles and
  descriptions, card excerpt length, tags left out of Trending topics,
  the book panel.
* Colours & Type: colour scheme, custom colours, text sizes.
* Social: profile links (footer icons and the Never Miss a Response band).
* Articles: Latest Articles, the "Next in" panel, comment policy and note,
  text alignment, table of contents (FAQ sections left out), the contents
  beside the text, text that fills the page width, the share bar, titles
  split into title and subtitle, drop cap, abstract box, pictures,
  Wikipedia previews, closing mark, and the list of unlisted articles.
* Authors: writers' names and bylines.
* Footnotes: numbers, the list of notes, previews.
* Citations: the citation box, styles, export files, search engine tags.
* Videos: the Videos section and the home page row.
* Contact: the contact form, Akismet and kept messages.
* Ads: master switch, publisher ID, one ad unit per slot.
* Notice Pages: error pages, maintenance mode and their wording.
* Languages: translations of articles told to search engines (hreflang),
  their check, CSV export and import.
* Privacy: cookie consent (the shared consent interface and the bar).
* Sign-in: a private sign-in address in place of wp-login.php.
* Advanced: MyWOT badge, copy protection, glossary links, analytics,
  head code, the security scan and a link to Site Setup.

Menus: Appearance, Editor, Navigation (the footer's site pages include
the Glossary). Templates: Appearance, Editor. Editor's Picks: make a post
sticky, or tag it "Start here: Muslims" or "Start here: Christians".

== Arabic, Hebrew and Greek ==

Qur'an verses use KFGQPC Hafs Uthmanic; hadith and other Arabic use Noto
Naskh Arabic; Hebrew uses Noto Serif Hebrew and Greek uses Gentium Plus,
both cut down to their own letters. Each font downloads only on pages that
contain its script. The Qur'an Verse and Hadith Text blocks and the
[quran], [hadith] and [citation] shortcodes remain available.

== Frequently Asked Questions ==

= Where did the sidebar go? =
3.0.0 has no sidebar. Each page uses the full width for its own panels.

= How do I undo the reorganisation? =
Appearance, Site Setup, Undo setup.

= How do I add an article to Editor's Picks? =
Make it sticky (Quick Edit, "Make this post sticky").

= How do I add an article to a reader guide? =
Add the tag "Start here: Muslims" or "Start here: Christians".

= Footnotes? =
New articles use WordPress's own Footnotes block. Older articles keep the
footnote plugin's markup, which the theme styles.

= Where is the table of contents set? =
Appearance, Theme Options, Articles, Table of contents. It appears on
articles with three or more headings and needs PHP 8.4. Rank Math's
"Table of Contents" check recognises it.

= The admin shows a security alert. What now? =
Follow "Recovering an infected site" in SECURITY.md, in its order.

= How do I change the colours? =
Appearance, Theme Options, Colours & Type, or Appearance, Editor, Styles.

== Upgrade Notice ==

= 3.0.411 =
Upload the theme, open the Dashboard so Site Setup 266 runs, and clear the page cache. All 445 articles are refiled after a full review: each has one main category, and every other category its subject belongs to. Polemical Rebuttals holds only articles that answer a charge against Islam, always as the main one.

= 3.0.410 =
Upload the theme, open the Dashboard so Site Setup 265 runs, and clear the page cache. Three articles are filed under Op-Ed again: Nabeel Qureshi and Eid al-Adha, each written on an event, and the comment on Sam Shamoun’s e-mails.

= 3.0.409 =
Upload the theme, open the Dashboard so Site Setup 264 runs, and clear the page cache. All 445 articles have been reviewed and refiled. Polemical Rebuttals holds only articles which answer a charge against Islam, and it is their main category, so every card in the Polemics section of the home page carries that label.

= 3.0.408 =
Upload the theme, open the Dashboard so Site Setup 263 runs, and clear the page cache. The old site’s AMP addresses (`/bible/luke-as-a-historian/amp/`) redirect to their article through Rank Math.

= 3.0.407 =
Upload the theme, open the Dashboard so Site Setup 262 runs, and clear the page cache. From this version on, visitors see the maintenance page while files are being uploaded.

= 3.0.406 =
Upload the theme, open the Dashboard so Site Setup 261 runs, and clear the page cache. It corrects titles, notes, links and redirects found in the site audit.

= 3.0.405 =
Upload the theme, open the Dashboard so Site Setup 260 runs, and clear the page cache. It adds six sections to `two-powers-in-heaven-jesus`.

= 3.0.404 =
Upload the theme, open the Dashboard so Site Setup 259 runs, and clear the page cache. It corrects one reference in the FAQ of `jewish-plurality-trinity`.

= 3.0.403 =
Upload the theme, open the Dashboard so Site Setup 258 runs, and clear the page cache. The six new articles are scheduled, one a day at 9:00, from 4 to 9 January 2027.

= 3.0.402 =
Upload the theme, open the Dashboard so Site Setup 257 runs, and clear the page cache. Six new articles are added as drafts, and each article shows its key line marked in gold.

= 3.0.401 =
Revises the al-Zutt article on who the angels were. Let Site Setup 256 run, then clear the page cache.

= 3.0.400 =
Revises the article on the al-Zutt hadith. Let Site Setup 255 run, then clear the page cache.

= 3.0.399 =
Pictures of the shooting of Charlie Kirk, opened by a button, in the eight articles and the index. No new Site Setup; clear the page cache.

= 3.0.398 =
Publishes eight articles that were due and not public. Let Site Setup 254 run, then clear the page cache.

= 3.0.397 =
Publishes scheduled articles that were missed and restores the notes of three articles. Let Site Setup 253 run, then clear the page cache.

= 3.0.396 =
Upload the theme, open the Dashboard so Site Setup 252 runs, and clear the page cache. Five new articles are scheduled for 1 to 3 January 2027.

= 3.0.395 =
Upload the theme and clear the page cache. Nothing new for Site Setup beyond 251.

= 3.0.394 =
Upload the theme, open the Dashboard so Site Setup 251 runs, and clear the page cache. Two articles arrive as drafts; if a draft of the joined article is on the site, delete it.

= 3.0.393 =
Upload the theme, open the Dashboard so Site Setup 250 runs, and clear the page cache. One new article arrives as a draft.

= 3.0.392 =
Upload the theme, open the Dashboard so Site Setup 249 runs, and clear the page cache. Three new articles arrive as drafts.

= 3.0.391 =
Upload the theme and clear the page cache. No Site Setup run is needed for this release alone.

= 3.0.390 =
Upload the theme and clear the page cache. No Site Setup run is needed.

= 3.0.389 =
Upload the theme and clear the page cache. No Site Setup run is needed.

= 3.0.388 =
Upload the theme and clear the page cache. No Site Setup run is needed.

= 3.0.387 =
Upload the theme and clear the page cache. No Site Setup run is needed.

= 3.0.386 =
Upload the theme and clear the page cache. No Site Setup run is needed.

= 3.0.385 =
Upload the theme and clear the page cache. No Site Setup run is needed.

= 3.0.384 =
Every article shows a pull quote, in a new design. No Site Setup is needed from 3.0.383; clear the page cache.

= 3.0.383 =
The date on Wood Chopped Down is corrected. Run Site Setup 248 once (Appearance, Site Setup), then clear the page cache.

= 3.0.382 =
The article on the Islamic dilemma is revised. Run Site Setup 247 once (Appearance, Site Setup), then clear the page cache.

= 3.0.381 =
Twelve draft articles are scheduled, two a day from 25 December 2026. Run Site Setup 246 once (Appearance, Site Setup), then clear the page cache.

= 3.0.380 =
A footnote number that did not show in one article shows again. No Site Setup run is needed; clear the page cache.

= 3.0.379 =
Twelve old article addresses that returned 404 redirect again, through Rank Math. Run Site Setup 245 once (Appearance, Site Setup), then clear the page cache.

= 3.0.378 =
Footnotes run 1, 2, 3 in one list per article, and every number leads to its note. Run Site Setup 244 once (Appearance, Site Setup), then clear the page cache.

= 3.0.377 =
The Apostate Prophet series page carries a portrait in the preamble, like the other three. No Site Setup run is needed.

= 3.0.376 =
The David Wood and Charlie Kirk series pages carry a portrait in the preamble, set like the Sam Shamoun one. No Site Setup run is needed.

= 3.0.375 =
The preamble portrait caption sits under a short gold rule. No Site Setup run is needed.

= 3.0.374 =
The preamble portrait is set like a magazine portrait. No Site Setup run is needed.

= 3.0.373 =
The preamble portrait is larger and no longer boxed. No Site Setup run is needed.

= 3.0.372 =
Captions are set in normal case: the figure label, the photo credit and the date under the preamble portrait. No Site Setup run is needed.

= 3.0.371 =
The portrait in a series preamble is set as a small card with the name and the date of the photograph. No Site Setup run is needed.

= 3.0.370 =
Corrections to the Mubahala article and eight glossary entries. Site Setup 243 runs once after updating.

= 3.0.369 =
Three friendly sites are followed again, and a subject's order refreshes with any change to its articles. No Site Setup run is needed.

= 3.0.368 =
A trashed or unpublished article leaves the Next in panel at once. No Site Setup run is needed.

= 3.0.367 =
A new article, Mubahala: The Curse of Allah on the Liars in Qur'an 3:61, with a Mubahala glossary entry. Site Setup version 242.

= 3.0.366 =
Wood Chopped Down no longer shows 15 January 2027: its date is reset to 27 November 2026. Site Setup version 241.

= 3.0.365 =
The Taqiyya, Dhimmi and Injil glossary entries now link to the matching entries in the Best of Islam glossary. Site Setup version 240.

= 3.0.364 =
Five new glossary entries: Makr, Haman, Talut, Passover and Pontius Pilate, each tied to an article on the site. Site Setup version 239.

= 3.0.363 =
Five new glossary entries: Epistle to the Hebrews, Angel of the LORD, Shafa'a, Mu'jizat and Jerusalem Decree, each tied to an article on the site. Site Setup version 238.

= 3.0.362 =
Four new glossary entries: Ridda, Da'wah, Milk al-Yamin and Ahad, each tied to an article on the site. Site Setup version 237.

= 3.0.361 =
Four new glossary entries: Paraclete, Shahadah, Documentary Hypothesis and Ahruf, each tied to an article on the site. Site Setup version 236.

= 3.0.360 =
One sentence removed from the Baptism glossary entry. Site Setup version 235.

= 3.0.359 =
Four new glossary entries: Nestorianism, Second Coming, Antichrist and Baptism. Site Setup version 234.

= 3.0.358 =
Structured data now covers FAQ pages, the abstract, tables, the Glossary and the response indexes; Rank Math's own nodes still win. Clear the cache afterwards.

= 3.0.357 =
The table of contents takes a card look: title bar, dividers and a gold marker under the pointer. Clear the cache afterwards.

= 3.0.356 =
A back-to-top button and a short list of more articles by the same writer under each article. Both can be turned off in Theme Options, Single Posts. Clear the cache afterwards.

= 3.0.355 =
Four new glossary entries: Docetism, Ebionites, Marcionism and Virgin Birth. Site Setup version 233.

= 3.0.354 =
New draft article: Isaiah 7:14 and Matthew 1:23, a reply to the Crossway chapter on the virgin birth, with its featured image. Site Setup version 232.

= 3.0.353 =
The al-Zutt section on the al-Zuṭṭ carries its note (Bosworth, Encyclopaedia of Islam). Site Setup version 231.

= 3.0.352 =
The al-Zutt article gains a section on who the al-Zuṭṭ were and a FAQ question on the name. Site Setup version 230.

= 3.0.351 =
Articles carry six tags at most, all in lowercase and keyword first. Site Setup version 229.

= 3.0.350 =
Four new glossary entries: Sabbath, Covenant, Nephilim and Gospel of John. Site Setup version 228.

= 3.0.349 =
Three new glossary entries: Immaculate Conception, Filioque, Theotokos and Modalism, and Apostle. Site Setup version 227.

= 3.0.348 =
Glossary entries are corrected: canonical gospels in lower case, Isa and Musa as elsewhere on the site, and Bible references linked to the verse. Site Setup version 226.

= 3.0.347 =
The picture of the Arabic of al-Bukhari, nos. 2442 and 3775, on the article about the Prophet and his wife's cover has a descriptive file name. Site Setup version 225.

= 3.0.346 =
A click on a note number goes to the note; links to polemical sites are nofollow on every page. No Site Setup run is needed.

= 3.0.345 =
Articles can be set in a hand-set order within a subject, under Posts, Order in subjects; the ReOrder Posts within Categories plugin is taken over and switched off. Site Setup runs as version 224.

= 3.0.344 =
Two articles move to shorter addresses, each with a Rank Math 301 from the old ones. Site Setup runs as version 223.

= 3.0.343 =
AVIF copies are kept only for photographs where they are smaller. Site Setup runs as version 222.

= 3.0.342 =
A new draft in the Apostate Prophet and Charlie Kirk series answers Apostate Prophet's claims in his talk with Kirk. Site Setup runs as version 221.

= 3.0.341 =
A new draft in the Charlie Kirk series answers his claims about Jews under Muslim rule. Site Setup runs as version 220.

= 3.0.340 =
A feed is never shown when another plugin has started output; the Site Setup report says the redirects pause while Rank Math is off. Site Setup stays at version 219.

= 3.0.339 =
Every 301 goes through Rank Math: the theme and WordPress no longer redirect on their own, and the search form opens /search/term/ itself. Keep Rank Math's Redirections module on. Site Setup stays at version 219.

= 3.0.338 =
No bracketed honorific is left in the article seeds or in the text the steps write; two seeds take the short addresses the site already uses. Nothing runs on the site; Site Setup stays at version 219.

= 3.0.337 =
Every note that linked a work's title now links its address: 226 notes in 62 articles, guest articles included. Site Setup version 219.

= 3.0.336 =
The garment meme case study is merged into the article on the Prophet and his wife’s cover; Origins of Yahweh revised with notes and pictures; footnotes numbered in order, never folded; every article's notes in MLA form; on a desktop a note opens in a card at its number; small-caps section labels, a hairline under the article title and a darker footer bar; every article prints in the house journal format; the owner's articles retitled. Site Setup version 218.

= 3.0.335 =
The Charlie Kirk response index is published and listed among the critics answered. Site Setup version 217.

= 3.0.334 =
The security scan checks the theme's own files again; one article's FAQ data repaired. Site Setup version 216.

= 3.0.333 =
December search worklist: titles, descriptions, summaries and subject links. Site Setup version 215.

= 3.0.332 =
The case study on the garment meme is published. Site Setup version 214.

= 3.0.331 =
New case-study article on the garment meme and the Arabic of al-Bukhari, nos. 2442 and 3775, saved as a draft. Site Setup version 213.

= 3.0.330 =
The article on the Prophet and his wife's cover now carries a picture that sets the Arabic of al-Bukhari, nos. 2442 and 3775, beside the skit that mistranslates it. Site Setup version 212.

= 3.0.329 =
The Botros reply now cites the saying about ʿĀʾisha's cover in both wordings (Bukhari 2442 and 3775). Site Setup version 211.

= 3.0.328 =
Printing and Save as PDF no longer show blank boxes at the foot of each page. No Site Setup step.

= 3.0.327 =
New reply article to Zakaria Botros on the Prophet, saved as a draft. Site Setup version 210.

= 3.0.326 =
Two photographs of the gunman added to the Milwaukee op-ed. Site Setup version 209.

= 3.0.325 =
Eight more glossary entries (Church Fathers, Propitiation, Gospel, Grace, Heresy, Hell and Purgatory, Sanctification, Predestination and Calvinism). Site Setup version 208.

= 3.0.324 =
Six more glossary entries (Pharisees, Shema, Tetragrammaton and YHWH, Gnosticism, Arianism, Nicene Creed). Site Setup version 207.

= 3.0.323 =
Five new glossary entries (Torah, Talmud, Tanakh, Messiah, Sheol, Hades and Gehenna), each with a FAQ. Site Setup version 206.

= 3.0.322 =
New image copies are written as AVIF, not JPEG or WebP. No Site Setup change.

= 3.0.321 =
Darker section labels, smaller card pictures made in the background. Site Setup version 205.

= 3.0.320 =
The glossary entry for the dhimmi is written out at length, with a FAQ and a link to the article on jizya. Site Setup version 204.

= 3.0.319 =
One title tag per page; six search titles and descriptions follow the names people search for. Site Setup version 203.

= 3.0.318 =
41 old addresses that returned 404 redirect again, Wood Chopped Down is published and the sitemap lists current addresses. Site Setup version 202.

= 3.0.317 =
Every page follows Google's search guide: a title of 60 characters or fewer, a description of 155 or fewer, alt text on content pictures, search pages out of the crawl. Rank Math decides wherever it holds a value. Site Setup version 201.

= 3.0.316 =
The article on the charge of cross-dressing shows the video still of David Wood in the nightgown. Site Setup version 200.

= 3.0.315 =
The Arabic of al-Bukhari, no. 3775, is added to the article on the charge of cross-dressing. Site Setup version 199.

= 3.0.314 =
The op-ed on the Milwaukee mosque shooting is published. Site Setup version 198.

= 3.0.313 =
The Wheaton Quran burning, reported by NBC Chicago, is added to the Milwaukee op-ed and to the Missionary Belligerence article. Site Setup version 197.

= 3.0.312 =
Footnote numbers now run 1, 2, 3 in order, and numbers that stand together become one. Site Setup version 196.

= 3.0.311 =
New op-ed on the Milwaukee mosque shooting, saved as a draft with its featured image. Site Setup version 195.

= 3.0.310 =
The article "Is Yahweh Divine Name for God?" is rewritten and gains six FAQ questions. Site Setup version 194.

= 3.0.309 =
Three guest articles no longer write "Yahweh" for God. Site Setup version 193.

= 3.0.308 =
The article on the Hebrew Qur'an no longer calls God "Yahweh". Site Setup version 192.

= 3.0.307 =
The study "Origins of Yahweh" is scheduled for 12 December 2026, 21:00. Site Setup version 191.

= 3.0.306 =
New study "Origins of Yahweh" (draft) and a rewritten article on Allah and Yahweh. Site Setup version 190.

= 3.0.305 =
The cross-dressing article now answers every hadith in the critics’ article, with sources and gradings. Site Setup version 189.

= 3.0.304 =
The Aisha precedents table cites its sources and gives softer ages where none was found. Site Setup version 188.

= 3.0.303 =
Bible references across the site linked to their verses, short forms such as "Matt. 15:26" included. Site Setup version 187.

= 3.0.302 =
Eight new articles, saved as drafts and scheduled two a day from 14 December; the Jesus and Muhammad article retargeted to "jesus vs muhammad" and cited to FRONTLINE's From Jesus to Christ. Site Setup version 186.

= 3.0.301 =
Focus keywords at 1–3% of each article's words, applied to 14 articles. Site Setup version 185.

= 3.0.300 =
Six articles dated 8 December are published, and the Charlie Kirk response index appears once his three articles are out. Site Setup version 184.

= 3.0.299 =
Missionary Belligerence is published at /missionary-belligerence/ and Wood Chopped Down is restored at /wood-chopped-down/. Site Setup now runs the steps of releases a site skipped, so about 140 pending address renames are made. Site Setup version 183.

= 3.0.298 =
The address /missionary-belligerence/ is its own article again; the redirect from it to Wood Chopped Down is removed. Site Setup version 182.

= 3.0.297 =
Sections of the historical development of the Trinity reordered, and two headings that granted the critic's frame reworded. Site Setup version 181.

= 3.0.296 =
Tables and timeline diagrams in the article on the young marriage of ʿĀʾishah, and honorifics for God chosen by the sense of the sentence, sparingly in FAQ answers. Site Setup version 180.

= 3.0.295 =
FAQ sections for the last six long articles on God and changing His mind, the glutton and drunkard saying, the prostrating sun, the borrowing theory, the water analogy of the Trinity and the Muslim chroniclers of Jerusalem. Site Setup version 179.

= 3.0.294 =
FAQ sections for ten more articles on the Pauline influence on the Gospels, Elohim in the Hebrew Qur’an, the Testimonium Flavianum, women and dogs, Ishmael as the father of Muhammad ﷺ, the Buddhist indictment, witnesses and rape, the eunuchs of Matthew 19:12, the Qur’anic oath and Bible difficulties. Site Setup version 178.

= 3.0.293 =
FAQ sections for ten more articles on the hadith of the fly, the phrase salla, Kaʿb ibn al-Ashraf, the Hazor statue, Hubal, musiʿun, Maalik and Molech, the persecution of Muslims, The Muslim Jesus and the inspiration of the Gospels. Site Setup version 177.

= 3.0.292 =
Ibn Kathir’s commentary on Qur’an 9:4–6 added to the article on Surat al-Tawba. Site Setup version 176.

= 3.0.291 =
Corrections, sources and a FAQ section for the guest article on Surat al-Tawba, approved by the owner. Site Setup version 175.

= 3.0.290 =
FAQ sections for ten more articles on the Fatrah, the epilepsy charge, Egypt or Nazareth, the two creation accounts, divorce and reconciliation, Pope Benedict XVI, Rimmon, the booklet Al Siratul Mustaqiim, the divinity of Jesus and the New Testament canon. Site Setup version 174.

= 3.0.289 =
FAQ sections for ten more articles on the versions of the Qur’an, forgiveness of all sins, original sin, Muhammad and slavery, Muhammad in the Bible, lies about Muhammad, Jerusalem, the word missionary, al Faruqi’s Christian Ethics and the Pew projections. Site Setup version 173.

= 3.0.288 =
FAQ sections for ten more articles on the captive woman of Deuteronomy 21, the Prophet before revelation, the cross, intercession in the hadith, Talut, Mariyah, the war verses, alleged contradictions, killing, and Allah and Yahweh. Site Setup version 172.

= 3.0.287 =
FAQ sections for ten more articles on the Qur’an, Paul, Mary, Haman, Abraham and Deuteronomy. Site Setup version 171.

= 3.0.286 =
Reading speed and image time for the reading time, a [bismika_reading_time] shortcode, and a setting for the search address word. No Site Setup change (version 170).

= 3.0.285 =
Cards and article headers show the listed photograph when Site Setup has not yet attached it; the two al-Faruqi da’wah articles are retitled with subtitles; the Nabeel Qureshi FAQ covers his death and the money raised. Site Setup version 170.

= 3.0.284 =
FAQ sections for ten more articles. Site Setup version 169.

= 3.0.283 =
Every address is held to 60 characters or fewer, with its 301 in Rank Math; Missionary Belligerence is published. Site Setup version 168.

= 3.0.282 =
Reader tools, search addresses, Contributors and What’s New pages, a panel for the writer’s note on guest articles, and application passwords off by default. Site Setup version 167.

= 3.0.281 =
Citations from Raymond Brown's Introduction to the New Testament in sixteen articles. Site Setup version 166.

= 3.0.280 =
FAQ sections for ten more articles. Site Setup version 165.

= 3.0.279 =
FAQ sections for Is Jesus God?, Taqiyya and Abrogation. Site Setup version 164.

= 3.0.278 =
Three studies of the crucifixion narratives, scheduled for 14, 16 and 18 December 2026, and a section on the “I am” sayings in the Is Jesus God article. Site Setup version 163.

= 3.0.277 =
The Islamic Dilemma reply published today. Site Setup version 162.

= 3.0.276 =
New title for the Greifenhagen reply. Site Setup version 161.

= 3.0.275 =
Six Kirk and Apostate Prophet replies published today. Site Setup version 160.

= 3.0.274 =
Long paragraphs cut after note markers and attribute paragraphs. Site Setup version 159.

= 3.0.273 =
Nofollow on links to polemical sources, archive copies for dead links, and three wording fixes. Site Setup version 158.

= 3.0.272 =
The Black Stone article: a section from al-Bukhari with the graded report on the Stone's origin. Site Setup version 157.

= 3.0.271 =
Before Prophethood: new section D from al-Bukhari and the Qur'an, and the verdicts on Hisham al-Kalbi. Site Setup version 156.

= 3.0.270 =
The remaining article standard gaps closed where the text allows: keywords, SEO titles, verse links, subheadings and Further reading. Site Setup version 155.

= 3.0.269 =
A second picture in the text of 110 of the site's own articles. Site Setup version 154.

= 3.0.268 =
Standard gaps in the site's own articles: 92 meta descriptions of 130 characters or fewer, 47 focus keywords, internal links for 38 articles. Site Setup version 153.

= 3.0.267 =
Isma'il al-Faruqi's "On the Nature of Islamic Da'wah" and its appendix dialogue (International Review of Mission, 1976) are added. Site Setup version 152.

= 3.0.266 =
Notes restored on revised articles (Greifenhagen on Ahad and the others refreshed from their files): the notes were saved unslashed, WordPress stripped the backslashes from their data, and the list of notes vanished from the page. They are now saved correctly, and Site Setup 151 puts back any that were broken.

= 3.0.265 =
Article cards show the writer's name in full on its own line, with the date and reading time under it; long names such as Mohd Elfie Nieshaem Juferi are no longer cut short.

= 3.0.264 =
Home page: the rebuttals section's label reads "The claims, answered".

= 3.0.263 =
"Is Allah the Best of Deceivers?" revised to the site's source standard: 19 notes in place of 10. It adds the Quranic Arabic Corpus count for the root m-k-r, al-Raghib, Lane and al-Fayyumi on makr, seventeen English translations (none renders the phrase "deceiver"), al-Qurtubi and al-Baghawi on 3:54, Ibn 'Uthaymin on the creed, and a journal study of kayd. Every Bible verse is linked. Site Setup 150.

= 3.0.262 =
The site keeps its own Site Setup log: after every run it records the date, the version, one short line per kind of change with its count, and any errors. Appearance, Site Setup shows the last ten runs under "Site log", with a Download link for the whole log as Markdown.

= 3.0.261 =
Site Setup report rows are brief: a long list keeps its first three items and a count. A new docs/site-log.md records what each run did on the live site, in a few lines.

= 3.0.260 =
The Site Setup report shows only what the latest run did. Earlier runs are folded away under it (Earlier runs, the newest first, 300 rows at most), instead of every run since the import piling up in one long table.

= 3.0.259 =
The Site Setup progress screen no longer opens at 100%: it ignores the record left by an earlier run, and a new run writes its own record the moment it starts.

= 3.0.258 =
Addresses never begin with a, an or the: the slugs step drops the word from any post or page address, including ones not listed in slugs.json, with a 301 from the old address held by Rank Math. Runs in Site Setup 149.

= 3.0.257 =
Proof of the Christians' Covert Crusade in Malaysia is credited to its writer, Zainol Abideen. Runs in Site Setup 149.

= 3.0.256 =
Writers named: the ten 2026 articles are credited to Mohd Elfie Nieshaem Juferi, and seven older reprints to the authors their text names (Muhammad Mohar Ali, François de Blois, CyberMuslima, Asif Iqbal twice, Akram Diya al Umari, Islamic Education Trust). A bare name line at the head of four of them is removed so the name is not shown twice. Site Setup 149.

= 3.0.255 =
The Site Setup progress screen tracks properly: it counts only the steps the run actually does, and the percentage moves within the long steps (articles, fixes, honorifics) instead of standing still.

= 3.0.254 =
Site Setup can no longer stall. The undo journal keeps one copy of each article (the earliest) instead of a new full copy on every run, which had grown past what the server could load; a run the host cuts short resumes at the step where it stopped, and a step cut short twice is passed over with an error row. Every article's FAQ now comes after its Conclusion (new step faq_last; Site Setup 148), and new articles are built that way. Run Site Setup.

= 3.0.253 =
Closing mark: a 'Frequently asked questions' section followed by another section of the article (a Conclusion) is no longer taken for back matter, so the mark goes after the article's last words instead of before the questions.

= 3.0.252 =
The related card inside an article returns to its original design, made shorter: no wider than 36rem, a 112px picture, a smaller title held to two lines and a one-line summary.

= 3.0.251 =
The related link inside an article is redesigned as a journal-style 'see also': two hairlines, a small gold label with the subject, the title in italic serif and a gold arrow; a gold underline draws in on hover. No picture, box or summary.

= 3.0.250 =
The related link inside an article is now a slim line: a gold rule, a small square picture, the subject, the title and an arrow, no wider than 34rem. The white box, the summary and the 'Read the response' label are gone.

= 3.0.249 =
The editor's note on The Case of Jerusalem no longer names or links Israeli Watch. Run Site Setup.

= 3.0.248 =
Majid Fakhry, The Reviewer, Aragorn of Arathorn and the writer formerly shown as Israeli Watch are Muslim writers and take the honorifics for God; the Jimmy Carter article's writer is now Ibn Juferi al Amriki. Run Site Setup.

= 3.0.247 =
Tiger Chan's "Jesus and the Dead Sea Scrolls" takes the honorifics for God; the writer is Muslim. Run Site Setup.

= 3.0.246 =
Honorifics for God now go into guest articles by Muslim writers as well (owner's rule, 2026-12-04). Articles by non-Muslim writers, listed in inc/data/honorific-writers.json, are skipped, and marks an earlier run put on them are removed. Run Site Setup.

= 3.0.245 =
Writing-skill pass extended to 19 more of the owner's and the site's own articles that carry no guest-author field: 72 wording fixes, including one conceding sentence removed. Articles by other writers reproduced under the team byline (Iqbal, Maccoby, Donner, Qadhi, al-Umari, Said and others) are left as written. Run Site Setup.

= 3.0.244 =
Writing-skill pass over the owner's older articles: 298 wording fixes in 66 articles (contractions expanded, em dashes, 'in order to', 'moreover/furthermore', banned words, and the 'not X but Y' reframes rewritten). Quotations are left as written; guest articles are untouched. Run Site Setup.

= 3.0.243 =
They Say: Your Bible Has Not Been Corrupted. Really? replaced by the authors' revised text (Halil Ibrahimi and Mohd Elfie Nieshaem Juferi): the four questions answered from the manuscripts, three tables, the Fathers, the doctrinal variants, the 2021 scroll fragments and the 2020 Museum of the Bible forgeries, with a FAQ. Run Site Setup.

= 3.0.242 =
The David Wood series preamble links to /wood-chopped-down/ without the retired #recent-claims-2026 anchor. Run Site Setup.

= 3.0.241 =
Wood Chopped Down reorganised and rewritten as one article: thirteen claims (2005 and 2026) grouped under character, marriage and the household, and the revelation, with no repeated material; verdicts shown as styled badges; Site Setup 147. Run Site Setup.

= 3.0.240 =
Greifenhagen on Ahad is published, dated 4 December 2026, instead of scheduled.

= 3.0.239 =
Greifenhagen on Ahad is scheduled for 5 December 2026, 09:00.

= 3.0.238 =
Greifenhagen on Ahad: the name footnote says the name is patronymic.

= 3.0.237 =
Greifenhagen on Ahad: the name footnote reads "This author's given name is Mohd Elfie Nieshaem".

= 3.0.236 =
Greifenhagen on Ahad: the name footnote reads "This author's name is Mohd Elfie Nieshaem".

= 3.0.235 =
Greifenhagen on Ahad: the name footnote speaks of "this author".

= 3.0.234 =
Greifenhagen on Ahad: the name footnote rewritten in the writer's own voice.

= 3.0.233 =
Greifenhagen on Ahad: the shortened name footnote, which 3.0.232 announced but did not carry.

= 3.0.232 =
Greifenhagen on Ahad: the footnote on the writer's name is cut to three sentences.

= 3.0.231 =
Greifenhagen on Ahad: the section on the writer's name becomes a footnote on Greifenhagen's first "Juferi", which tells him, with the patronymic examples, that Juferi is the writer's father.

= 3.0.230 =
David Wood's claims of 2026 (Claims A to F: Dhul-Qarnayn and the Alexander romance, the sun's prostration, the cave, the fish and the birds, the "wife's garments", the womb and al-Samad, cousin marriage) move from the David Wood index preamble into the article Wood Chopped Down (/wood-chopped-down/), under Recent claims (2026), before its Conclusions; the index links to them.

= 3.0.229 =
Greifenhagen on Ahad: the count of every ahad in the Qur'an is now a table, and a new section, His father's name, records that Greifenhagen named the writer by his father, Juferi, and catalogued him under it, not knowing the patronymic naming of the Muslim world; the writer is named Mohd Elfie Nieshaem throughout. Site Setup 146: articles marked 'refresh' take their revised text even when already on the site; an article left as a draft is always given its scheduled date; the article goes out on 6 December 2026.

= 3.0.228 =
Footer About text: the critics it names (David Wood, Sam Shamoun, Nabeel Qureshi, Answering Islam, Ali Sina; Robert Spencer and Jihad Watch once their page exists) link to their response pages, each once, on the saved text as well as the default. Links there carry a thin gold line that thickens on rollover.

= 3.0.227 =
Home page: in the newest-rebuttals block, the hover marks only the title, with the gold rule (3px on the lead, 2px on the rows); the subtitle takes no line, and the double underline on the lead is gone. In "Never Miss a Response", the three items have no standing underline (the gold rule draws in on rollover) and all three now link: New Responses to the Polemics archive, Answers to the Claims to the responses index, Video Replies to the editor's channel.

= 3.0.226 =
Site Setup progress screen: gradients, from the colour scheme's accent to its deep shade, on the top strip, the percentage, the step segments and the page; green ones when the run is complete.

= 3.0.225 =
Site Setup progress screen: rounded corners on the card (16px), the step segments and the button.

= 3.0.224 =
Site Setup progress screen redrawn: it now shows where the run stands, with the percentage, "Step N of 73" and the step's name, a strip of one segment per step, the time taken and the time left. When the run ends the screen turns green, reads "The site is up to date", 100% and "Complete", gives the number of changes, and offers "See what changed"; the browser tab shows a check mark. Setup records its position in the option bismika_setup_progress.

= 3.0.223 =
Greifenhagen on Ahad (greifenhagen-ahad) is scheduled for 6 December 2026. The schedule step now applies a date changed after its first run, for slugs listed under redate in schedule.json.

= 3.0.222 =
The Jewish plurality article (jewish-plurality-trinity) is revised to the writing standards: two remaining reframes rewritten as plain statements, in the draft and, through article_fixes, on the site.

= 3.0.221 =
Writing: the owner's three writing skills are given in full in docs/writing-standards.md. Every article by the site's own writers in inc/data/articles is revised to them: "not X; it is Y" reframes are rewritten as plain statements (69 replacements on 25 articles, applied to the live posts by the article_fixes step). Guest articles and quotations are unchanged. Greifenhagen on Ahad cites "Scripture Wars" with year and pages (2011): 23-65.

= 3.0.220 =
Greifenhagen on Ahad cites "Scripture Wars" at its journal page on Equinox, with the DOI beside it, and marks the link as scholarship (noopener, no nofollow).

= 3.0.219 =
Writing skills: anti-ai-writing-style, menj-voice-profile and academic-research are kept in .claude/skills and made binding on all English content (CLAUDE.md, SSOT), with a scanner, .claude/tools/style_check.py. The six newest drafts are revised to them (reframe constructions removed). The original Ahad article (ahad-in-surah-al-ikhlas) is corrected: iḥdā occurs eleven times in the Qur'an, always in construct, not three.

= 3.0.218 =
New draft answering F. V. Greifenhagen's "Scripture Wars" on aḥad in Qur'an 112:1 (greifenhagen-ahad, 19 March 2027), with notes, a 7-question FAQ block and its own featured image: his own note 56, Rubin, the principle that the Qur'an explains itself, a count of all 74 uses of aḥad from the Quranic Arabic Corpus, and the classical lexicons and Ibn Kathir, each linked to its entry. The original Ahad article gains a short note linking to it.

= 3.0.217 =
Five new drafts answering Charlie Kirk on Islam, each with notes, a 7-question FAQ block and its own featured image: 9/11 and the Muslim Mayor (kirk-911-muslims, 12 February 2027), Is Islam Compatible with the West? (kirk-islam-western-civilisation, 19 February), A Conquered Continent (kirk-europe-conquered, 26 February), Sharia by Birth Rate? (kirk-sharia-birth-rates, 5 March) and Doesn't Feel Right (kirk-muslim-mayors, 12 March). Each records how Kirk died and reads al-Ahzab 33:57-58 and 33:60-62 with Ibn Kathir, and closes with 33:41-42 and Muslim, no. 597. A Charlie Kirk index (/responses/charlie-kirk) with its preamble and FAQ builds once three of them are published.

= 3.0.216 =
The Armenian genocide draft quotes Sharif Husayn's decree of 18 Rajab 1336 (29 April 1918) protecting the Armenians as "the Protected People of the Muslims", with its source linked.

= 3.0.215 =
New draft, The Armenian Genocide and Islam: Apostate Prophet's Charge (armenian-genocide-islam, 2,712 words, 23 notes, 7 FAQ questions), scheduled for 5 February 2027, with its featured image (Aleppo Citadel, Pexels 34642759).

= 3.0.214 =
A reference whose number follows a non-breaking space ("Sahih al-Bukhari, 4428") is linked whole too; the last such link in the revision data is fixed.

= 3.0.213 =
The cover of Christian Ethics (1967) is shown in the al Faruqi article, floated right beside the first section with its caption (media/images/books/, WebP and AVIF); quotations beside a floated picture narrow instead of running under it. An article_fixes insert may name the theme folder as {{theme_uri}}.

= 3.0.212 =
The title of Christian Ethics in the al Faruqi article's abstract links to the book's Wikipedia page (the owner's one exception to the no-Wikipedia rule).

= 3.0.211 =
Ismail al Faruqi on Christian Ethics reads as an exposition of his thought: the prose no longer narrates "the book" (citations to it stay), the abstract is shorter, and the paragraph on his critics states his answer. article_fixes gains 'replace': exact phrases swapped where the live text still holds them.

= 3.0.210 =
The al Faruqi article is retitled "Ismail al Faruqi on Christian Ethics: The Ethic of Jesus Against Peccatism and Saviourism" (SEO title "Ismail al Faruqi on Christian Ethics"); that exact form of the name is kept as written.

= 3.0.209 =
"al Faruqi" is always lower case, at the start of a sentence and in titles too (owner's rule); the al Faruqi article's title and SEO title are corrected.

= 3.0.208 =
Polemics: subtitles shown under each headline; excerpts given as whole sentences (the first, and a second while within 160 characters), never cut off.

= 3.0.207 =
Polemics rows fill their width: a wider 4:3 picture and a two-line summary under each headline (hidden on phones); four rows beside the lead.

= 3.0.206 =
Polemics without empty space: the heading row carries a one-line description and the All rebuttals pill, the list holds five, and the lead's picture grows so both columns end level.

= 3.0.205 =
The homepage reads as one story: each section is a numbered chapter (01 The debate today, 02 The claim, answered, 03 Where every reader begins, 04 Fresh from the desk, 05 The whole map, 06 Heard, not only read, 07 Your way in) with a gold line over its heading and its numeral faint behind. bismika_p_head() takes the chapter as its first argument.

= 3.0.204 =
Homepage Polemics in the site's own look: the newest rebuttal with its category in gold on the picture's corner, beside four more with square thumbnails and gold labels; rounded corners, picture zoom and underline on hover, hairline rules.

= 3.0.203 =
Homepage Polemics redesigned as a news front: a heading with a rule, a full-width lead with its headline on the picture, and three cards with the category tag on the picture's corner. The Polemics count setting no longer applies.

= 3.0.202 =
Homepage Polemics made flat and quiet: no card or shadow, a small section label, the list shows headline and date only (five by default). The December drafts are scheduled weekly from 11 December. More references linked whole.

= 3.0.201 =
Every external reference is linked whole: hadith, Bible and Qur'an numbers, continuation numbers and bare web citations now carry their work or site in the link.

= 3.0.200 =
The site's own articles get the four honorifics for God in turn, and hadith references are linked whole. Site Setup version 145.

= 3.0.199 =
The four honorifics for God, in turn, in the new drafts. Site Setup version 145.

= 3.0.198 =
"Charlie Kirk on Islam" quotes Qur'an 33:57 and al-Bukhari 6512 in Arabic. Site Setup version 145.

= 3.0.197 =
"Charlie Kirk on Islam" gains the dates of his statements and his death, with Qur'an 33:57. Site Setup version 145.

= 3.0.196 =
New draft: "Charlie Kirk on Islam: A Reply". Site Setup version 145.

= 3.0.195 =
New draft: "The Crusades and Conquest: Apostate Prophet's History". Site Setup version 145.

= 3.0.194 =
New draft: "Captives and Slavery: Apostate Prophet's Three Texts". Site Setup version 145.

= 3.0.193 =
The update screen carries the site's logo and masthead, and finishes the update on the server if the connection drops. Site Setup version 145.

= 3.0.192 =
Site Setup now shows a progress screen while it runs, instead of a blank Dashboard. Site Setup version 145.

= 3.0.191 =
A draft reply on the "Islamic dilemma"; the Apostate Prophet preamble adds his income. Site Setup version 145.

= 3.0.190 =
The Apostate Prophet preamble adds his account of his marriage and of Shamoun's attack, attributed to him. Site Setup version 145.

= 3.0.189 =
Two more contradictions on the Apostate Prophet index. Site Setup version 145.

= 3.0.188 =
The Apostate Prophet index names Ridvan Aydemir and lists his contradictions. Site Setup version 145.

= 3.0.187 =
An "Apostate Prophet" index, and two draft replies to him: the gharqad hadith and apostasy. Site Setup version 145.

= 3.0.186 =
The al-Zuṭṭ section links the Wood and Ibrahim videos it answers, nofollow. Site Setup version 144.

= 3.0.185 =
The al-Zuṭṭ section answers the David Wood live stream with Raymond Ibrahim, and luke-61 gets its two note numbers. Site Setup version 143.

= 3.0.184 =
The al-Zuṭṭ section now cites Raymond Ibrahim's video by timestamp and answers its further claims. Site Setup version 142.

= 3.0.183 =
The al-Zuṭṭ article gains a section examining the polemic on its own terms. Site Setup version 141.

= 3.0.182 =
The missionary belligerence draft cites no Wikipedia and records the police and mayoral account of the 2010 Dearborn arrests. Site Setup version 140.

= 3.0.181 =
The live stream with Apostate Prophet is cited in full and linked nofollow everywhere; the missionary belligerence draft gains the Dearborn arrest and Apostate Prophet's record. Site Setup version 139.

= 3.0.180 =
The missionary belligerence draft now gives six cases, Apostate Prophet among them, and refreshes itself on the site. Site Setup version 138.

= 3.0.179 =
The article images are back in the theme, and a draft article on missionary belligerence at /missionary-belligerence/. Site Setup version 137.

= 3.0.178 =
FAQ blocks on the Sam Shamoun and David Wood indexes, and Wood Chopped Down at /wood-chopped-down/. Site Setup version 136.

= 3.0.177 =
FAQ sections become Rank Math FAQ blocks everywhere, missing notes restored, and a new David Wood introduction. Site Setup version 135.

= 3.0.176 =
A new article on khayr al-makirin, "the best of planners". Site Setup version 134.

= 3.0.175 =
A new article on Jewish plurality and the Trinity. Site Setup version 133.

= 3.0.174 =
Captions credit the source only (Pexels, Pixabay, Wikimedia Commons). No Site Setup step.

= 3.0.173 =
The Holy Spirit article, captions that describe the picture, and a description for every picture. Site Setup version 132.

= 3.0.172 =
Bracketed honorifics become ligatures in every article, guest articles included; bare (R) handled. Site Setup version 131.

= 3.0.171 =
Every FAQ block holds 6 to 8 questions. Site Setup version 130.

= 3.0.170 =
Every "Frequently asked questions" section in the site's own articles shows as the FAQ accordion; "The Young Marriage of Aisha" answers two more objections. Site Setup version 129.

= 3.0.169 =
New article "Does the Qur'an Intercede?", scheduled for 10 December 2027; modern years lose their era label; every hadith outside al-Bukhari and Muslim carries its grading. Site Setup version 128.
= 3.0.168 =
Paragraphs over 120 words in the site's own articles are cut at a sentence end. Site Setup version 127.

= 3.0.167 =
The David Wood index ends with a closing. No Site Setup change: version 126.

= 3.0.166 =
"Wood Chopped Down" keeps its line "we are not interested in reinventing the wheel and waste our time in responding". Site Setup version 126.

= 3.0.165 =
Wood Chopped Down: the introduction matches the new answers, four slips are corrected and the writer-narrating lines are reworded. Site Setup version 125.

= 3.0.164 =
The health section of the cousin marriage article now sets the Born in Bradford findings and the genetic counsellors' recommendations in their context. Site Setup version 124.

= 3.0.163 =
"Cousin Marriage in Islam and the Bible" gives the health findings of the studies it cites, in full. Site Setup version 123.

= 3.0.162 =
Notes numbered by hand become real footnotes, and a credit line at the top of an article no longer takes the drop cap. Site Setup version 122.

= 3.0.161 =
Marianna Klar's review of the Alexander thesis is cited on the David Wood index and in the Dhul-Qarnayn article. Site Setup version 121.

= 3.0.160 =
The six recent claims on the David Wood index carry verdict ratings. Site Setup version 120.

= 3.0.159 =
Wood Chopped Down gives a detailed answer to each of Wood's seven claims. Site Setup version 120.

= 3.0.158 =
The David Wood index no longer repeats the 2005 review, which stays in Wood Chopped Down; the article links to the index. Site Setup version 119.

= 3.0.157 =
The three biographies cited on the David Wood index now carry publisher and year. Site Setup version 118.

= 3.0.156 =
The David Wood index carries the answer to his claims, and the Wood Chopped Down article moves to /wood-chopped-down/. Site Setup version 118.

= 3.0.155 =
The five new sections are checked against the book they cite. Site Setup version 117.

= 3.0.154 =
The Wood Chopped Down update is made exact to its source and its Bible references are linked. Site Setup version 116.

= 3.0.153 =
Site Setup version 115 adds new sections to five of the editor's articles.

= 3.0.152 =
Sites that ran 3.0.150 get the corrected reply to "The Quran's Biggest Blunder" in place of the first. Site Setup version 114.

= 3.0.151 =
The reply to "The Quran's Biggest Blunder" quotes the Tafsir al-Jalalayn. No Site Setup step.

= 3.0.150 =
"Of the Sun Setting in Murky Water" answers the twelve problems of David Wood's talk "The Quran's Biggest Blunder". Site Setup version 113.

= 3.0.149 =
The note on the "Alexander the Great Blunder" live stream links its source (nofollow). Site Setup version 112.

= 3.0.148 =
No auto ads or link ads in the home page's polemics panel and list. No Site Setup step.

= 3.0.147 =
Smaller logos, lazy footer and portrait images, no animated border on the consent button. No Site Setup step.

= 3.0.146 =
Google's ad and funding-choices scripts load on the first interaction, not with the page. No Site Setup step.

= 3.0.145 =
PageSpeed fixes: AVIF copies of every image size, long browser caching, fonts preloaded, consent script deferred, small block styles inline. Site Setup version 111.

= 3.0.144 =
Four of the new short addresses are made clearer. Site Setup version 110.

= 3.0.143 =
Article addresses lose a leading "a", "an" or "the" and are cut to 35 characters or fewer; every old address redirects. Site Setup version 109.

= 3.0.142 =
Dibelius and Conzelmann are quoted through an open-access article in "How the New Testament Became Scripture". Site Setup version 108.

= 3.0.141 =
An earlier address with "/comment-page-1" now redirects to the article. Site Setup version 107.

= 3.0.140 =
Gregory and Tuckett are quoted through Dan Batovici's review in "How the New Testament Became Scripture". Site Setup version 106.

= 3.0.139 =
Nongbri, Hahneman and Frey are quoted through published reviews in "How the New Testament Became Scripture". Site Setup version 105.

= 3.0.138 =
al-Nihawandi's death year reads 337–340 AH. Site Setup version 104.

= 3.0.137 =
Two death years corrected: al-Tha'alibi 875 AH, al-Nihawandi 337 AH. Site Setup version 103.

= 3.0.136 =
Death years in the older articles are marked AH or CE. Site Setup version 102.

= 3.0.135 =
Unambiguous ancient years in older articles carry CE or BCE. Site Setup version 101.

= 3.0.134 =
Ancient years in the site's own articles carry CE. Site Setup version 100.

= 3.0.133 =
"CE" is removed from modern years in the footnotes as well as the text. Site Setup version 99.

= 3.0.132 =
Ancient years in "How the New Testament Became Scripture" carry CE (367 CE, 393 CE). Site Setup version 98.

= 3.0.131 =
Barton on the canon councils is quoted through a published review. Site Setup version 97.

= 3.0.130 =
Modern years no longer carry "CE" (November 2026, not November 2026 CE). Site Setup version 96.

= 3.0.129 =
Six more sources are quoted in "How the New Testament Became Scripture": Rothschild, Brown, Metzger, Kruger, Hurtado, Knust and Wasserman. Site Setup version 95.

= 3.0.128 =
Parker, Ehrman and Gallagher and Meade are quoted in "How the New Testament Became Scripture". Site Setup version 94.

= 3.0.127 =
On phones the footer's logo sits above the site name and tagline. No Site Setup step.

= 3.0.126 =
Three answers to David Wood's stream: Did Muhammad Wear Women's Clothes?, The Womb and al-Samad, and Cousin Marriage in Islam and the Bible. Years now carry CE. Site Setup version 93.

= 3.0.125 =
Wikipedia preview cards redesigned in the site's colours and type. No Site Setup step.

= 3.0.124 =
The Seven Sleepers, the fish of Musa, the birds of clay and the names of the prophets are answered in "Shared Source, Corrected Testimony". Site Setup version 92.

= 3.0.123 =
David Wood's case that Dhul-Qarnayn was copied from a Syriac Alexander legend is answered in "Of the Sun Setting in Murky Water", with a paragraph in "Where Does the Sun Go?". Site Setup version 91.

= 3.0.122 =
Concessive framing purged from the rest of the site: fifteen passages in fifteen older articles rewritten. Site Setup version 90.

= 3.0.121 =
No point conceded to the critics: concessive sentences removed from seven articles. Site Setup version 89.

= 3.0.120 =
The Western and church sources of the new articles checked against their texts; five quotations corrected. Site Setup version 88.

= 3.0.119 =
Sources are linked, never named: no more "via sunnah.com" or "at Quran.com"; the Arabic sources and hadith of the new articles link to their pages. Site Setup version 87.

= 3.0.118 =
The Arabic sources of the eleven new articles checked on shamela.ws, with page references added and four corrections. Site Setup version 86.

= 3.0.117 =
Three more articles scheduled for 2027: Did Muhammad Have Slaves? (September), Did Muhammad Kill Anyone? (October) and Does Allah Forgive All Sins? (November). Site Setup version 85.

= 3.0.116 =
Four more articles scheduled for 2027: Saul in the Qur'an (May), Abrogation (June), Violent Verses in the Qur'an (July) and Is Allah the Same God as Yahweh? (August). Site Setup version 84.
= 3.0.115 =
Gurry, van Putten, Nongbri and Brakke are quoted in "How the New Testament Became Scripture". Site Setup version 83.

= 3.0.114 =
Three more sources are quoted in "How the New Testament Became Scripture": Deissmann, Origen and Athanasius. Site Setup version 82.

= 3.0.113 =
Jerome on Hebrews and the Apocalypse is quoted in "How the New Testament Became Scripture", through Westcott. Site Setup version 81.

= 3.0.112 =
"How the New Testament Became Scripture" is replaced by its full text, with every Bible, Qur'an, hadith and Church Father source quoted in a blockquote; its photograph is attached. Site Setup version 80.

= 3.0.111 =
Printed articles no longer carry Google's anchor ad on every page. No Site Setup step.

= 3.0.110 =
One sentence of ours removed from the Aḥad article under the no-commentary rule. Site Setup version 79.

= 3.0.109 =
Three new articles scheduled for 2027: How Many Versions of the Qur'an Are There? (February), Contradictions in the Qur'an? (March) and Is Muhammad in the Bible? (April). Site Setup version 78.

= 3.0.108 =
Featured photographs for How the New Testament Became Scripture, What Is Taqiyya? and the Before You Convert draft; every article now has one. Site Setup version 77.

= 3.0.107 =
The ten recent articles stay live with their dates staggered weekly from 18 September to 20 November 2026; What Is Taqiyya? is scheduled for 15 January 2027. Site Setup version 76.

= 3.0.106 =
New article "What Is Taqiyya?"; the death of Muhammad aimed at "how did Muhammad die"; glossary entries for Mohammedan, dhimmi and taqiyya. Site Setup version 75.

= 3.0.105 =
"Does the Qur'an Say About Mary in the Trinity?" rewritten on Qur'an 5:116 and the worship of Mary. Site Setup version 74.

= 3.0.104 =
Short article addresses again: the keyword addresses of 3.0.76 shortened (for example /mary-in-the-trinity/), each with a Rank Math 301 from the long one. Site Setup version 73.

= 3.0.103 =
Sam Shamoun's claims on the PBD Podcast answered in the articles on Aisha, the jizya and the virgins of paradise, and in his index preamble. Site Setup version 72.

= 3.0.102 =
Faster pages: one stylesheet request, the text fonts preloaded, and smaller copies of large pictures made in the background. Site Setup version 71.

= 3.0.101 =
Adds the draft "How the New Testament Became Scripture" for review. Site Setup version 71.

= 3.0.100 =
Security: the plugin "Convert Rank Math FAQ to Accordion" was found carrying an injected loader; the theme no longer loads its files and does the accordion itself. Deactivate and delete the plugin. Also faster first paint and stronger security headers.
= 3.0.99 =
The writer's own commentary removed from the Sam Shamoun preamble and the Haman article. Site Setup version 70.

= 3.0.98 =
Bible references point to the verse on the primary Bible reference, with no source named in the text. Site Setup version 69.

= 3.0.97 =
Ten articles get the Abstract, excerpt and length the content rules require, and the Sam Shamoun index gains a preamble from the Illinois court record. Site Setup version 68.

= 3.0.96 =
A Related card inside the text, and at most eight tags under an article. No Site Setup step.

= 3.0.95 =
Share links at the end of each article and a Related link inside the text. No Site Setup step.

= 3.0.94 =
Three more notice lines on David Wood. No Site Setup step.

= 3.0.93 =
A fuller share menu and a facts line under the article header. No Site Setup step.

= 3.0.92 =
Every notice page rotates 21 lines. No Site Setup step.

= 3.0.91 =
The notice pages rotate their sharper lines again. No Site Setup step.

= 3.0.90 =
"Hide ads on this post" now stops Google's Auto ads on that post too. No Site Setup step.

= 3.0.89 =
AdSense Auto ads take the theme's frame and label. No Site Setup step.

= 3.0.88 =
Site Setup version 67 gives every article a subtitle and a summary under the title.

= 3.0.87 =
Every picture in an article now carries a caption with words. No Site Setup step.

= 3.0.86 =
Site Setup version 66 also removes whole sections that appeared twice (the "What the classical lexicons say" sections among them).

= 3.0.85 =
The top difficulty level is called Technical. No Site Setup step.

= 3.0.84 =
Fixes the article header showing [bismika_meta] as text, and "Updated" notes shown twice. Site Setup version 66 removes the repeated notes.

= 3.0.83 =
Every article gets a first-pass difficulty level. Site Setup version 65.

= 3.0.82 =
The article header gains Updated (only after a day), a difficulty badge, view count, references link, video reply badge, and verse and critic pills. No Site Setup step.

= 3.0.81 =
A Documents page lists every PDF file on the site. Site Setup version 64.

= 3.0.80 =
Seven more articles quote the classical Arabic dictionaries; new titles for four; dated update notes; the PDF files renamed with descriptive names. Site Setup version 63.

= 3.0.79 =
Three articles gain a section quoting the classical Arabic dictionaries in full. Site Setup version 62.

= 3.0.78 =
Search titles follow the article titles; gospel and Gospel in every article; al-Bukhārī quoted from his own text in "Whaling a Taqiya"; page addresses of 30 to 60 characters. Site Setup version 61.

= 3.0.77 =
The repair of damaged characters is complete: 64 more articles restored. Site Setup version 60.

= 3.0.76 =
Every article address is now 30 to 60 characters long: 169 addresses change, and the old ones keep working. Site Setup version 59.

= 3.0.75 =
One article withdrawn and deleted for good. Site Setup version 58.

= 3.0.74 =
Three more articles cleared of damaged characters, including the Arabic transliterations of "The Furqan & the Warner". Site Setup version 57.

= 3.0.73 =
Every article now has a subtitle: 280 titles gain one, 31 of them under a new main title. Site Setup version 56.

= 3.0.72 =
"Whaling a Taqiya" gets its subtitle and its sources quoted in full; Surāqah ibn Mālik. Site Setup version 55.

= 3.0.71 =
Article titles in title case, section headings in sentence case, "gospel" written lowercase for the four gospels and capital only for the Gospel given to Jesus, the greeting "As-salāmu ʿalā man ittabaʿa al-hudā" set right and opening 17 more replies to missionaries, and two more articles cleared of damaged characters. Site Setup version 54.

= 3.0.70 =
The al-Zutt article's picture gets a real caption, and al-Nawawi's list of miracles has its damaged names restored. Site Setup version 53.

= 3.0.69 =
Repairs more of the archive's damaged characters: "Qur'?n" and its forms, "All?", vis-à-vis, possessives and dashes. Site Setup version 52.

= 3.0.68 =
Two passages in your own archive articles rewritten after the triad sweep. Guest authors' texts are untouched. Site Setup version 51.

= 3.0.67 =
Rewrites two passages that ran three parallel clauses in a row. Site Setup version 50.

= 3.0.66 =
Brings the rewritten articles and the draft Op-Ed into the house style. Only the changed words are replaced, so later edits on the site stay. Site Setup version 49.

= 3.0.65 =
Removes one sentence from the death of Muhammad article. Site Setup version 48.

= 3.0.64 =
Adds a draft Op-Ed answering the viral "Before you convert to Islam" list. It arrives unpublished for review. Site Setup version 47.

= 3.0.63 =
The three recovered pages now quote every parallel hadith their notes cite, not only the first of each collection. Site Setup version 46 applies it; the titles are kept.

= 3.0.62 =
The three recovered pages now quote in full every Qur'an verse, hadith and Bible passage they cite. Site Setup version 45 applies it; the titles are kept.

= 3.0.61 =
Republishes three recovered pages: the disparaging depictions of the prophets (2002), al-Nawawi on the Prophet's miracles (2003) and a reader's reply to Sam Shamoun on Paul (2003), with their old addresses redirected. Site Setup version 44.

= 3.0.60 =
Quotes in full, in Arabic and English, the hadith the death of Muhammad article had only named, and Acts and Galatians on Paul. Site Setup version 43 applies it, with batches 7 to 9 where they have not run; the title is kept.

= 3.0.59 =
Quotes in full, in blockquotes, the sources the death of Muhammad article had only named: Qur'an 7:188, 4:43 and 2:187, al-Jurjani, al-Tabari's reports from Ibn 'Abbas, 1 Clement, Eusebius and Jerome. Site Setup version 41 applies it; the title is kept.

= 3.0.58 =
Restores the hadith, Qur'anic and lexicon quotations the death of Muhammad rewrite had cut, and sets the sources it quotes in blockquotes. Site Setup version 40 applies it; the article's title is kept.

= 3.0.57 =
Batch 7 and Force update no longer replace an article's title. No Site Setup change.

= 3.0.56 =
Fixes "(P)" left as typed in the death of Muhammad article, title included: Site Setup version 39 turns it into the ligature.

= 3.0.55 =
Adds a Force update button in Theme Options, Advanced, for revised articles the setup left alone. No Site Setup change.

= 3.0.54 =
Puts the rewritten "Death of Muhammad" article on sites where it still shows the older text, even where batches 5 and 6 left it alone. Site Setup version 38 applies it.

= 3.0.53 =
Fixes Site Setup so the death of Muhammad rewrite, with its images and kinayah section, really lands, and republishes "The Cross and Ancient Paganism" under its October 2000 date. Site Setup version 39.

= 3.0.52 =
Republishes "The Creed of Islam" under its July 2000 date, rewritten with 36 notes. Site Setup version 38 adds it.
= 3.0.51 =
Adds a Source card: a Group block style and a pattern that point readers to a primary source in an archive. No Site Setup step.

= 3.0.50 =
Republishes "Is the Comforter the Holy Spirit?" under its May 2000 date, rewritten with 51 notes. Site Setup version 37 adds it.

= 3.0.49 =
Puts the rewritten "Death of Muhammad" article, with its anatomical figures and a fuller section on kinayah, on sites that kept the older text. Site Setup version 36 applies it.

= 3.0.48 =
Republishes "The Preserved Authenticity of the Qur'an" under its 2000 date, rewritten with the dated manuscripts. Site Setup version 35 adds it.

= 3.0.47 =
Republishes "Did The Qur'an Plagiarise the Story of Abraham and the Idols?" under its 2001 date, rewritten with 48 notes. Site Setup version 34 adds it.

= 3.0.46 =
Links to other articles sit in the sentence instead of being announced; cleaner notes in print. Site Setup version 33 updates the live articles.

= 3.0.45 =
105 old addresses of the first site now redirect, through Rank Math, to the articles that replaced them.

= 3.0.44 =
A new sign-in screen, the owner's icons in the share bar, a plain initial in print, and a fuller account of kinayah in "The Death of Muhammad (P)" for sites that have not yet taken its revision. No new Site Setup steps.

= 3.0.43 =
Salutations such as ﷺ now show at the first mention in an article, not at every mention, and never in headings, titles, the table of contents or search results. Theme Options, Articles, Reading, "Salutations after names" brings back every mention. No Site Setup steps.

= 3.0.42 =
Glossary auto-linking, when switched on, no longer writes links into image descriptions or tooltips. No Site Setup steps.

= 3.0.41 =
Two older articles no longer sit inside a list from a quotation onwards, and the Contents rail has no scrollbar. No Site Setup steps.

= 3.0.40 =
Every article's notes now look the same, the drop cap stays on the opening and the closing mark follows the last words of the article. Open the Dashboard once: Site Setup version 32 points old picture names at their new files.

= 3.0.39 =
The Death of Muhammad (P) cites the Quranic Arabic Corpus for the grammar of 69:44-47. No new Site Setup steps.

= 3.0.38 =
No Site Setup steps. Groundwork for the fortnightly article series: a new article can now be given its publication day in advance.

= 3.0.37 =
Site Setup replaces the text of "The Death of Muhammad (P)" with the rewritten article and adds its 7 figures, unless the article was edited after 2026-11-23. Undo puts the previous text back.

= 3.0.36 =
Site Setup rewords the source line of the Bible quotations in eight articles. Clear the page cache.

= 3.0.35 =
Documentation only; nothing changes on the site.

= 3.0.34 =
Site Setup adds the Glossary to the footer menu after Sitemap; the Sitemap page leaves the Glossary out. Clear the page cache.

= 3.0.33 =
Pages line up under their titles on wide screens, and text fills the page width on articles, pages, glossary terms and video notes (Theme Options, Articles, Reading). No Site Setup step.

= 3.0.32 =
Beside the contents, article text runs to the right edge on wide screens. No Site Setup step.

= 3.0.31 =
Site Setup gives "Mariyah al-Qibtiyyah", and any theme-written article left without one, its featured photograph.

= 3.0.30 =
Mobile header and footer repairs and a new DONATE icon. Clear the page cache, including Cloudflare's.

= 3.0.29 =
Site Setup corrects one quotation in "The Death of Muhammad" (revisions batch 4); Undo restores the old text.

= 3.0.28 =
FAQ sections drop out of the table of contents (Theme Options, Articles). No Site Setup step.

= 3.0.27 =
Site Setup credits the al Faruqi portrait as public domain.

= 3.0.26 =
Site Setup adds photographs to the 227 articles without one, turns the written salutations into Arabic ligatures, renames 21 articles (addresses stay) and adds eleven subject guides. Undo reverses all of it. See docs/upgrading.md.

= 3.0.15 =
The Contribute and Donate page gets a form that takes a message or a submitted response (a PDF or Word file, or a Google Docs link), kept privately under Messages. On Nginx, add the rule in docs/upgrading.md so the submissions folder is closed to the web. Captions, author notes and printed articles are set like a journal's.

= 3.0.14 =
The masthead gains CONTRIBUTE and CONTACT buttons below DONATE. Turn them off, or change their links and colours, in Theme Options (General; Colours). No Site Setup steps.

= 3.0.13 =
Site Setup publishes the new Op-Ed "Muslims Are Not Leaving Islam", with its featured image, four charts and tags, and adds a "Further reading" line to three related articles. Undo removes them.

= 3.0.12 =
Site Setup publishes four new articles (Can God Die?; Paul, Jesus And Meat Sacrificed To Idols; Haman In The Qur'an; Did Abraham Call God "Father"?), each with its own picture, and adds a "Further reading" line to 14 related articles. Undo removes them.

= 3.0.9 =
No setup needed. Article cards end with a new colophon: the writer in small capitals, the reading time, and a gold star on the rule.

= 3.0.8 =
No setup needed. The first mention of Isma’il Raji al Faruqi in an article gives his years, 1921–1986.

= 3.0.7 =
The article's new reading features take the Kapitan Keling ornament: star drop cap, lattice band on the contents, gold star over the notes.

= 3.0.6 =
Articles get a reading column with the contents beside it, subtitles, share links and a diamond drop cap. Site Setup makes the endmark the site icon (Theme Options, General, to keep your own).

= 3.0.5 =
No setup needed. Pages show the scholar's name as Isma’il Raji al Faruqi wherever the archive spells it otherwise.

= 3.0.4 =
Home page only: the "New here? Start here." cards list each path's reply indexes, so they no longer stand half empty.

= 3.0.3 =
Security release. If the site is still on 3.0.1, this also carries everything in 3.0.2: back up first and see docs/upgrading.md. Additional head code in Theme Options can now be changed only by administrators allowed to post unfiltered HTML.

= 3.0.2 =
Back up first. Site Setup shortens 35 long addresses (each with a 301 through Rank Math), publishes "al Faruqi on Christian Ethics", and takes over from separate plugins for hreflang, unlisting, consent and a hidden sign-in page if they are installed (bookmark your sign-in address first). Undo reverses it all. See docs/upgrading.md.

= 3.0.1 =
Clean an infected server first (SECURITY.md), back up, and update WP Perf Shield to 1.4.165 before the theme. Site Setup restores missing content, removes 2026 spam, takes over from the citation, justification and closing-mark plugins, and moves the images to WebP and AVIF; Undo reverses all but the restored content and the deleted spam. The table of contents needs PHP 8.4. See docs/upgrading.md.

= 3.0.0 =
Block theme rebuild. Back up first and keep the folder name BMK. Site Setup runs once on the first admin visit and can be undone in Appearance, Site Setup. See docs/upgrading.md.

= 2.16.0 =
Fixed-position AdSense slots (Appearance → Theme Options → Ads). Off until you switch them on. Works with Site Kit's AdSense script. Turn off Auto ads in AdSense before enabling slots. No database migration required.

= 2.15.0 =
Twenty Twenty-Five integration. Fixes the "bismika-blocks-arabic-editor ... dependencies that are not registered" notice (WordPress 6.9.1+) and the "wp-editor" notice on the Widgets screen. Customizer Additional CSS and block-editor colours/font sizes now reach the front end. Appearance → Editor becomes Appearance → Patterns. No database migration required; clear any page cache after updating.

= 2.14.0 =
Hardening + editorial extensions. Adds conservative security headers (skipped if your server already sets them), [fn]/[footnotes] shortcodes, opt-in glossary auto-linker, MyWOT Subresource Integrity filter, Theme Options audit log, SECURITY.md, and a phpcs ruleset. No database migration or cache clear required.

= 2.13.1 =
Security maintenance release. Preserves core post sitemaps, hardens feed canonical redirects, and fixes multisite-safe malicious plugin suppression. No database migration required.

= 2.13.0 =
Feed Redirector. All WordPress feed URLs now 301-redirect to their canonical page equivalents. Feed autodiscovery links removed from <head>. Disallow rules added to robots.txt. No database migration or browser cache clear required.

= 2.12.0 =
Arabic font system. Six new woff2 font files added. Three new shortcodes: [quran],
[hadith], [citation]. Two new Gutenberg blocks in the Arabic Content inserter category.
No database migration required.

= 2.11.0 =
Accessibility follow-up. Clear browser cache after upgrading. Removes opacity from
post meta and date colour rules (composited values failed WCAG AA at 3.81:1 and
3.75:1). Raises category chip touch targets to 24px minimum height.

= 2.10.0 =
Lighthouse audit fixes. Clear browser cache after upgrading. Fixes sticky header ARIA
violation, footer copyright contrast failures, heading hierarchy skip, non-descriptive
READ MORE links, footer logo missing width attribute. Migrates script defer to native
WP 6.3 strategy API. Adds dismissible admin performance notice.

= 2.9.0 =
Mobile-First Phases 4 and 7. Clear browser cache. Adobe Arabic now loads via
unicode-range only, saving 152KB on non-Arabic pages. Dark mode contrast fixes.
Final touch targets completed (read-more, branding link, footer logo).

= 2.8.0 =
Mobile-First Phases 3, 5, and 6. Clear browser cache. Sticky header now has a mobile
burger toggle. Card image sizes attribute corrected. Infinite scroll threshold is
viewport-aware. Reading progress bar raised to 4px.

= 2.7.0 =
Mobile-First Phase 2. Clear browser cache -- mobile-fixes.css has been substantially
extended. Fixes iOS input auto-zoom, share bar overflow, touch targets, burger menu
focus trap and focus placement, TOC collapsed on mobile, reduced-motion guards.

= 2.6.2 =
Security release. Three-layer malware suppression added in inc/security.php. If
wp-perf-analytics or any rename variant is present on the server, remove it from disk
immediately after upgrading.

= 2.6.1 =
Customizer rollback. Header and Footer sections removed from the Customizer --
these settings belong exclusively in Appearance > Theme Options. No migration needed.

= 2.4.6 =
Critical fix. Versions 2.4.3 through 2.4.5 had a fatal isset() error preventing all
pages from loading on PHP 8. Upgrade immediately if running those versions.


== Changelog ==

See docs/changelog.md for the full version history.

= 3.0.411 =
* All 445 articles are refiled after a full review: each has one main category, and every other category its subject belongs to. Polemical Rebuttals holds only articles that answer a charge against Islam, always as the main one.

= 3.0.410 =
* Three articles are filed under Op-Ed again: Nabeel Qureshi and Eid al-Adha, each written on an event, and the comment on Sam Shamoun’s e-mails.

= 3.0.409 =
* All 445 articles have been reviewed and refiled. Polemical Rebuttals holds only articles which answer a charge against Islam, and it is their main category, so every card in the Polemics section of the home page carries that label.
* Opinions, Book Reviews, Christian Deception and the subjects of the Topic Index were sorted by the same test: what the article is about.
* The glossary linker no longer links words in the notes or in the titles of books.

= 3.0.408 =
* The old site’s AMP addresses (`/bible/luke-as-a-historian/amp/`) redirect to their article through Rank Math.

= 3.0.407 =
* While a release is being uploaded over FTP the site shows its maintenance page, with status 503, and opens by itself once every file is in. Before, visitors met an error 500 until the upload was complete.
* PHP files called in `upgrade`, `uploads` and similar folders are refused by the server with 403. The backdoors of the October 2026 infection were still being tried there.
* Addresses that never existed, built by crawlers from another site’s links (`/history/quran/text/index.html`), answer 410 without waking WordPress.
* `/articles/…` and `/archives/2005/…` addresses redirect to their article through Rank Math, whatever the article.
* The security scan reports PHP files named with a time stamp.

= 3.0.406 =
* Each page has one title tag. WordPress printed a second beside Rank Math’s.
* The references line under an article counts the notes the page shows and links to them. It pointed at a place that did not exist on 290 articles, and gave a wrong number on 59.
* A link to an article that is still scheduled shows as plain text until the article is out, then becomes a link by itself. 41 pages held 93 such links.
* Eleven old addresses (`/archives/2005/…`, `/archives/2006/…`, `/articles/…`) are written into Rank Math as redirects to the articles they named.
* Rank Math’s Capitalize Titles is off, so titles print as written (“al Faruqi”, “in Islam”).
* Three pairs of pages that shared a search title have titles of their own.
* Bracketed honorifics in the notes, and in seven articles, are ligatures.
* Two hadith quotations with a broken Arabic letter are repaired, and the Christian Deception link in `lying-in-christianity` is corrected.
* The pages What’s New, Contributors and Sitemap have descriptions, and video pictures carry their width and height.

= 3.0.405 =
* `two-powers-in-heaven-jesus` is brought to full length with six sections: the angel who prays to the LORD, the name given to Jesus, worship as the dividing line, “my God and your God”, the road to Nicaea, and the Qur’an on two gods.

= 3.0.404 =
* The FAQ of `jewish-plurality-trinity` no longer cites Mishnah Sanhedrin 4:5, which speaks of many authorities, for the “two powers” heresy.

= 3.0.403 =
* The six new articles are scheduled, one a day at 9:00, from 4 to 9 January 2027.

= 3.0.402 =
* Six new articles, as drafts: Jesus as Word and Spirit, the flat earth claim, the prophet to all mankind, al-Rahman before Islam, Harut and Marut, and the punishment of the grave.
* Marked words in articles have a style of their own, a wash of the theme’s gold along the line.
* An article without a mark of its own shows its key line marked. The stored article is not changed.

= 3.0.401 =
* Changed: the al-Zutt article names the men in white as the angels, and cites the commentaries that use the same verb of the jinn who crowded to hear the Quran.

= 3.0.400 =
* Changed: the al-Zutt article gives the hadith from the Musnad edition, explains the word hanin and states why the chain is judged weak.

= 3.0.399 =
* Added: pictures of the shooting, loaded only when the reader opens them, in the Charlie Kirk articles and index.

= 3.0.398 =
* Fixed: eight due articles are published on their planned dates, Private ones included.

= 3.0.397 =
* Fixed: scheduled articles whose time has passed are published.
* Fixed: notes no longer stand inside the sentences after a background Site Setup.
* Fixed: no stray triangle above Contents.

= 3.0.396 =
* Five new articles are scheduled for 1 to 3 January 2027, after a last check that corrected quotations, references and the order of notes.

= 3.0.395 =
* Corrections in Bheria’s two drafts: the “excessive haste” defence is now cited to Sanhedrin 107a, a repeated quotation is gone, passages that had broken the flow are moved, and two wording errors are fixed.

= 3.0.394 =
* The joined article by Bheria is now two expanded drafts: the covenant in the Bible and the Qur’an, and David and the two litigants.

= 3.0.393 =
* A new draft article by Bheria, joining the covenant argument and the ex-Muslim argument from David.

= 3.0.392 =
* Three new draft articles: a reply to five complaints against the Qur’an, “Two powers in heaven and the divinity of Jesus”, and Sanhedrin 38b on the thrones of Daniel 7. The article on Jewish plurality now tells the Mishnah’s “many authorities” apart from “two authorities”.

= 3.0.391 =
* Small labels are 12px or more; page titles are no longer set in all capitals; buttons and fields share one hover and focus ring, with firmer field edges; and on phones the contents start closed, with a button that returns to them.

= 3.0.390 =
* Four faults fixed: every link in the phone menu is white; the cookie notice is a slim bar; a card without a picture of its own shows its text only; and the citation box offers MLA first.

= 3.0.389 =
* Web Vitals is a feature of its own: it keeps the latest 500 figures for each measure on phones and computers, shows them under Appearance, Web Vitals, and has its own switches in Theme Options, General. Google Analytics is optional. No address, visitor or time is kept; signed-in editors are not counted.

= 3.0.388 =
* Core Web Vitals from real visits (web-vitals 6.2.3, Apache 2.0) are sent to Google Analytics as the events CLS, INP, LCP, FCP and TTFB, only where an Analytics ID is set or Site Kit runs Analytics. With Tag Manager the figures go to the data layer, and a tag in Tag Manager has to pick them up.
* Code blocks are coloured by Prism 1.30.0 (markup, CSS, JavaScript, PHP, Bash, JSON, SQL, Python), loaded only on a post or page that holds code. Give a code block the class language-php (or language-css and so on) under Advanced, Additional CSS class.

= 3.0.387 =
* Links in the article and its notes have a dotted underline, solid under the pointer.

= 3.0.386 =
* The reading page's original layout is back: the text width, the two-column notes list with its round return buttons, and justification on by default. The EB Garamond text and the plain note numbers stay.

= 3.0.385 =
* The reading page is set as a critical edition (assets/css/edition.css): article text in EB Garamond on a line of about 70 characters, note numbers as fine superior figures, and the notes in one column with a return link, all in the theme's own colours. Text justification is now off by default.

= 3.0.384 =
* Added: every article shows a pull quote drawn from its own text.
* Changed: the pull quote is a gold cartouche with the theme's scalloped corners and eight-point star.

= 3.0.383 =
* Fixed: Wood Chopped Down was public with a date in January 2027. It is dated 12 December 2026.

= 3.0.382 =
* Changed: the article on the Islamic dilemma answers a question readers search for and links to the page that sets the argument out.

= 3.0.381 =
* Changed: twelve draft articles are scheduled, two a day from 25 to 31 December 2026.

= 3.0.380 =
* Fixed: the first footnote number of the article on Sam Shamoun and Christian missionaries shows and leads to its note.

= 3.0.379 =
* Fixed: twelve old article addresses that returned 404 redirect to their articles, through Rank Math.

= 3.0.378 =
* Fixed: plain "[5]" numbers in about 20 older articles are linked notes; articles with two lists of notes have one, numbered in reading order.
* Fixed: numbers that stand together are one note; notes missing from the cousin marriage and Milwaukee mosque articles are shown again.
* Fixed: older articles that had lost their paragraph breaks after an FAQ block was added have them back.
* Changed: dead links in six notes point to working pages.

= 3.0.377 =
* Added: a portrait of Ridvan Aydemir in the Apostate Prophet series preamble, so all four critics' pages carry one.

= 3.0.376 =
* Added: portraits in the David Wood and Charlie Kirk series preambles, in the same magazine setting as Sam Shamoun's, each with a credit line for its Creative Commons licence.

= 3.0.375 =
* Changed: the gold rule down the left of the preamble portrait caption, which could pass for a quotation, becomes a short gold rule above it.

= 3.0.374 =
* Changed: the portrait beside a series preamble has square corners over an offset block of pale gold, and its caption hangs from a short gold rule.

= 3.0.373 =
* Changed: the portrait beside a series preamble (Sam Shamoun) loses its card: the picture is 260px wide with softly rounded corners, the name and the date of the photograph under it on the page background. On phones it sits above the text at up to 320px.

= 3.0.372 =
* Changed: captions drop their capitals. "Figure 1", the photo credit under a picture and "Photographed about 1999" under the preamble portrait are in normal case, in the sans.

= 3.0.371 =
* Changed: the portrait beside a series preamble (Sam Shamoun) is a white card: the picture square at the top, the name in the serif and "Photographed about 1999" in small capitals under it. On phones it is a row, the picture beside the name. The gold dash of prose captions no longer shows there.

= 3.0.370 =
* Fixed: sentences, a heading and two FAQ questions in the Mubahala article that said the mubahala took place, or repeated the word.
* Fixed: the canonical gospels are in lower case in seven glossary entries.

= 3.0.369 =
* Fixed: links to apostleofdoom.com, islamicdilemma.info and injil.help no longer carry nofollow; they are not polemical sites.
* Fixed: Order in subjects refreshes the lists of a subject and its parent when an article is trashed, restored or moved.

= 3.0.368 =
* Fixed: Order in subjects refreshes a subject's cached list when an article's status changes, so a trashed or unpublished article leaves the Next in panel at once.

= 3.0.367 =
* Added: the article *Mubahala* (Qur'an 3:61, Ibn Kathir, al-Tabari, al-Bukhari no. 4380, Muslim no. 2404) with a featured photograph and six tags, and a Mubahala glossary entry with six questions. Site Setup 242 runs `articles`, `photos`, `article_tags`, `glossary_expand`, `footnote_order` and `salutations`.

= 3.0.366 =
* Fixed: Wood Chopped Down (once Christian Missionary Belligerence) kept its first date of 15 January 2027 on the live site, because the redate to an earlier date was skipped for an article already redated. It is now in the `redate` list. Site Setup 241 runs `schedule`.

= 3.0.365 =
* Added: a link from each of the Taqiyya, Dhimmi and Injil glossary entries to the matching entry in the Best of Islam glossary. Site Setup 240 runs `glossary_fixes` and `salutations`.

= 3.0.364 =
* Added: five glossary entries with six questions each, drawn from the site's own articles: Makr (*Best of Planners*), Haman (*Haman in the Qur'an*), Talut (*Talut and Saul*), Passover (*The Crucifixion and the Passover Date*) and Pontius Pilate (*Pilate and the Death of Jesus*). Site Setup 239 runs `glossary_expand` and `salutations`.

= 3.0.363 =
* Added: five glossary entries with six questions each, drawn from the site's own articles: Epistle to the Hebrews (*Who Wrote Hebrews?*), Angel of the LORD (*A Jewish Trinity Before Jesus?*), Shafa'a (*Does the Qur'an Intercede?*), Mu'jizat (*The Prophet Muhammad's Miracles*) and Jerusalem Decree (*Meat Sacrificed to Idols*). Site Setup 238 runs `glossary_expand` and `salutations`.

= 3.0.362 =
* Added: four glossary entries with six questions each, drawn from the site's own articles: Ridda (*Apostasy in Islam*), Da'wah (*On the Nature of Islamic Da'wah*), Milk al-Yamin (*Slavery in Islam*) and Ahad (*The Meaning of Aḥad in Sūrat al-Ikhlāṣ*). Site Setup 237 runs `glossary_expand` and `salutations`.

= 3.0.361 =
* Added: four glossary entries with six questions each, drawn from the site's own articles: Paraclete (*The Paraclete in John 14 to 16*), Shahadah (*The Shahadah and the Nicene Creed*), Documentary Hypothesis and Ahruf (*How Many Versions of the Qur'an?*). Site Setup 236 runs `glossary_expand` and `salutations`.

= 3.0.360 =
* Fixed: the Baptism glossary entry no longer carries a sentence the source does not support. Site Setup 235 runs `glossary_fixes` and `salutations`.

= 3.0.359 =
* Added: four glossary entries with sources and six questions each: Nestorianism (Cyril of Alexandria at Ephesus), Second Coming (Acts, Paul, al-Bukhari no. 3448), Antichrist (1 John, 2 Thessalonians, al-Bukhari nos. 7131, 7123, 3441) and Baptism (Matthew 28:19, Acts 2:38, *Didache* 7). Site Setup 234 runs `glossary_expand` and `salutations`.

= 3.0.358 =
* Added: structured data the graph lacked, in `inc/schema-more.php`: FAQPage, the article's abstract, Table, DefinedTerm and DefinedTermSet for the Glossary, an ItemList for each response index, and a ContactPoint on the Organization. Rank Math's node of the same type is kept and the theme's dropped. No Site Setup step.
* Changed: the merge with Rank Math now treats every type as one-of-a-kind except those a page repeats (images, quotations, videos, comments, terms, tables).

= 3.0.357 =
* Changed: the table of contents (`assets/css/toc.css`) is restyled as a card with a title bar, dividers and a gold marker on the row under the pointer. No Site Setup step.

= 3.0.356 =
* Added: a back-to-top button on articles (Theme Options, Single Posts, Reading) and a `[bismika_more_writer]` list of up to three other articles by the writer named in the Writer field, set under the article before Latest Articles. No Site Setup step.

= 3.0.355 =
* Added: four glossary entries with sources and six questions each: Docetism (Ignatius, *Trallians* 10 and *Smyrnaeans* 2), Ebionites (Irenaeus 1.26.2), Marcionism (Irenaeus 1.27.2) and Virgin Birth (Matthew 1, Luke 1, Irenaeus 3.21.1, Qur'an 3:47 and 3:59). Site Setup 233 runs `glossary_expand` and `salutations`.

= 3.0.354 =
* Added: draft article `isaiah-7-14` ("Isaiah 7:14 and Matthew 1:23: Does ʿAlmah Mean Virgin?"), a reply to Stewart's Crossway chapter from Isaiah 7 to 9, Matthew 1, Irenaeus 3.21.1 and the Qur'an, with six questions, six tags and a featured image used with the owner's permission. Site Setup 232 runs `articles`, `footnote_order` and `salutations`.

= 3.0.353 =
* Added: the note for "Who were the al-Zuṭṭ?": Bosworth, "al-Zuṭṭ", *Encyclopaedia of Islam*, Second Edition, Brill, 2012, linked on its DOI (insert `bm:zutt-who-2` replaces `bm:zutt-who`). Site Setup 231.

= 3.0.352 =
* Added: al-Zutt article: section "Who were the al-Zuṭṭ?" before "Polemical weapon" (`inserts`, marker `bm:zutt-who`) and a seventh FAQ question on the name (`faq-edits.json`). Site Setup 230 runs `article_fixes`, `faq_blocks`, `footnote_order` and `salutations`.

= 3.0.351 =
* Changed: 45 articles take a set of six tags at most, lowercase and keyword first, from `inc/data/article-tags.json` (seeds updated); any other article over six keeps its six most used tags. New step `article_tags`; Site Setup 229.

= 3.0.350 =
* Added: four glossary entries with sources and six questions each: Sabbath, Covenant, Nephilim and Gospel of John (Irenaeus, *Against Heresies* 3.1.1). Site Setup 228 runs `glossary_expand` and `salutations`.

= 3.0.349 =
* Added: three glossary entries with sources and six questions each: Immaculate Conception (Ineffabilis Deus, Aquinas, Luke 1, 3:35-36, al-Bukhari 3431), Filioque, Theotokos and Modalism (the creed of 381, Ephesus 431, Tertullian against Praxeas), and Apostle (Acts 1:21-22, Paul, 3:52). Site Setup 227 runs `glossary_expand` and `salutations`.

= 3.0.348 =
* Fixed: glossary entries (seed and live) write the canonical gospels in lower case (owner's rule, 2026-12-13), name Isa and Musa with the ligature as the articles do, and link 17 Bible references to the verse. New step `glossary_fixes` (`inc/data/glossary-fixes.json`) corrects entries already on the site.

= 3.0.347 =
* Changed: the picture on `muhammad-cross-dressing` is renamed `bukhari-2442-3775-thawb-lihaf` (was `counter-meme-thawb-lihaf`), so the file name carries the hadith and the two terms; the article text points to it.

= 3.0.346 =
* Fixed: a click on a note number goes to the note in the list on every screen; on a desktop the card opens on hover.
* Changed: links to polemical sites carry rel="nofollow noopener" as pages are shown, from a list of 50 sites; an archive copy is judged by the page it copies.

= 3.0.345 =
* Added: Posts, Order in subjects, with Order, Subjects and Settings tabs: a hand-set order of articles for a subject or tag, followed by its page and the Next in panel.
* Added: the take-over of ReOrder Posts within Categories: its orders and settings are copied and the plugin switched off.
* Changed: the text-size control sits on the article's facts line, with round A− and A+ buttons and no number shown.

= 3.0.344 =
* Changed: the addresses bible-has-not-been-corrupted and miracles-of-the-prophet-muhammad, with 301s through Rank Math from the old ones and the links in other articles updated.
* Changed: the ad loader is its own file, assets/js/ads-delay.js, in place of an inline script.

= 3.0.343 =
* Added: AVIF copies for 12 photographs where AVIF is at least a tenth smaller than the WebP.
* Fixed: three AVIF copies larger than their WebP are removed from the theme and from uploads (Site Setup step avif_prune).
* Changed: the image rule keeps WebP for every picture and an AVIF copy only for a photograph where it is at least a tenth smaller, never for text, script, charts or logos.

= 3.0.342 =
* Added: a draft, Apostate Prophet and Charlie Kirk on Islam (apostate-prophet-kirk), with 21 notes, a 7-question FAQ block and its own featured photograph.

= 3.0.341 =
* Added: a draft, Charlie Kirk on Jews Under Muslim Rule (kirk-jews-muslim-rule), with 25 notes, a 7-question FAQ block and its own featured photograph.
* Changed: the rules record that WordPress core's canonical redirects are the one exception to every 301 going through Rank Math.

= 3.0.340 =
* Fixed: a feed answering 410 is never shown, even after another plugin has started output; the Site Setup redirects row says the redirects pause while Rank Math is off.

= 3.0.339 =
* Changed: every 301 goes through Rank Math; the theme no longer serves the redirect list while Rank Math is off, WordPress's old-slug redirect and 404 guess are always off, feeds Rank Math cannot redirect answer 410, and the search form opens /search/term/ without a redirect.

= 3.0.338 =
* Fixed: bracketed honorifics in nine article seeds and in the titles and text the steps write are their ligatures; the Before You Convert and New Testament Canon seeds use the addresses the site already has.

= 3.0.337 =
* Changed: notes link on the address, never on the title (226 notes in 62 articles, guest articles included); Bible references, works read in online libraries, Wikipedia reference links and the site's own cross-references keep their links.

= 3.0.336 =
* Fixed: identical footnotes no longer folded into one number; Ahmed Deedat (with Vahed's biography), Council of Nicaea and 63 other articles' notes, guest articles included, in MLA form (new step note_style); Wood Chopped Down's video titles moved into footnotes; Ahmed Deedat retitled.
* Changed: on a desktop a note number opens the note in a card; phones and tablets keep the link to the list.
* Changed: print in the house journal format, in the site's colours: title page, abstract with keywords, numbered sections, running head, notes, links, MLA citation and About the Author; FAQ left out; the print-columns option removed.
* Changed: video notes in MLA form, linked on the address (61 notes); the owner's 64 articles and 47 archive articles retitled in a scholarly form, guest articles unchanged.
* Changed: the garment meme case study merged into muhammad-cross-dressing, with a 301; Origins of Yahweh revised with numbered notes and a picture for each section; small-caps section labels, a hairline under the article title, a darker footer bar.

= 3.0.335 =
* Fixed: the Charlie Kirk response index is made and published; Charlie Kirk is named in the footer list of critics.

= 3.0.334 =
* Fixed: the security scan checks the theme's own files; FAQ data of one article repaired.

= 3.0.333 =
* Added: search titles, descriptions, summaries and subject links from the December worklist.

= 3.0.332 =
* Changed: `garment-meme-bukhari` is published (owner's instruction); a draft already on the site is published by Site Setup 214.

= 3.0.331 =
* Added: case study `garment-meme-bukhari` (draft): the meme quotes al-Bukhari no. 2442 (*thawb*), and the Arabic, the second wording in no. 3775 (*liḥāf*), the chain and the occasion are set out. The picture on `muhammad-cross-dressing` now reads "did not come" for no. 2442.

= 3.0.330 =
* Added: `muhammad-cross-dressing` carries a picture of the Arabic of al-Bukhari, nos. 2442 (*thawb*) and 3775 (*liḥāf*), with English translations and the chain that explains the two words.

= 3.0.329 =
* Fixed: the reply `botros-prophet-morality` named only al-Bukhari no. 3775 for the saying that Ibrahim cites as 2/911; both wordings (no. 2442, *thawb*, and no. 3775, *liḥāf*) are now given.

= 3.0.328 =
* Fixed: print and Save as PDF showed a blank box with a fold-away arrow at the foot of every page (a fixed anchor ad or panel); such elements are now hidden while printing.

= 3.0.327 =
* Added: the reply article `botros-prophet-morality` to Zakaria Botros and Raymond Ibrahim, with every report checked against its collection and its grading, as a draft.

= 3.0.326 =
* Added: two photographs of the Milwaukee gunman (the swastika-marked armour and the entrance of the centre) in the op-ed `milwaukee-mosque-shooting`.

= 3.0.325 =
* Added: eight glossary entries, each with six FAQ questions and a reading list of BMK articles.

= 3.0.324 =
* Added: glossary entries for the Pharisees, the Shema, the Tetragrammaton, Gnosticism, Arianism and the Nicene Creed, each with six FAQ questions and a reading list of BMK articles.

= 3.0.323 =
* Added: glossary entries for the Torah, the Talmud, the Tanakh, the Messiah, and Sheol, Hades and Gehenna, each with six FAQ questions.
* Changed: the `glossary_expand` step makes an entry that does not exist yet.

= 3.0.322 =
* Changed: new copies of JPEG, PNG and WebP uploads are written as AVIF (WebP where the server cannot encode AVIF).

= 3.0.321 =
* Changed: section and subject labels reach 4.5:1 contrast; labels and dates over cover pictures carry a shadow.
* Changed: jquery-migrate is no longer loaded on the front end; cards and thumbnails carry a sizes attribute; Site Setup 205 queues 400 px, card and thumbnail copies for images that lack them.

= 3.0.320 =
* Added: the glossary entry for the dhimmi in full (meaning, the dhimmah in the Qur'an and the Sunnah, rights and duties, jizya, the "dhimmitude" claim) with six FAQ questions, linked to the article on jizya.
* Added: the `glossary_expand` step and `inc/data/glossary-expand.json`.

= 3.0.319 =
* Fixed: every page printed two title tags; with Rank Math printing, the second is removed.
* Fixed: the death of Muhammad article keeps its question title; revisions batches 05, 07 and 08 no longer set the old one.
* Changed: search titles and descriptions for the death of Muhammad, Aisha, Black Stone and Dar al-Islam articles and the Sam Shamoun and David Wood response indexes.

= 3.0.318 =
* Fixed: 41 old article addresses that returned 404 redirect again; Rank Math records left to an editor or deleted are made again when no redirect answers their addresses.
* Fixed: Rank Math's sitemap is emptied after Site Setup changes addresses, so it lists the current ones.
* Fixed: a seed marked publish publishes the draft it finds; Wood Chopped Down is published at /wood-chopped-down/.

= 3.0.317 =
* Added: search defaults after Google's Search Engine Optimization Starter Guide (`inc/seo-defaults.php`): a brief page title, a description of 155 characters or fewer on every page, alt text on content pictures, search-result pages disallowed in robots.txt. Rank Math decides wherever it holds a value.
* Changed: 23 search titles and 7 descriptions cut to a results line.

= 3.0.316 =
* Added: a still of David Wood in a woman's nightgown in the article on the charge of cross-dressing.

= 3.0.315 =
* Added: the Arabic text of al-Bukhari, no. 3775, and the classical dictionary entries for the word liḥāf, in the article on the charge of cross-dressing.

= 3.0.314 =
* Added: the op-ed on the Milwaukee mosque shooting is published.

= 3.0.313 =
* Added: the Wheaton Quran burning of December 2026, from NBC Chicago, in the Milwaukee op-ed and in the Missionary Belligerence article.

= 3.0.312 =
* Fixed: footnote numbers run 1, 2, 3 in the order they appear, in every article; numbers that stand together are one number with the notes joined.

= 3.0.311 =
* Added: the op-ed "Milwaukee Mosque Shooting: The Guard Who Stood at the Door", saved as a draft with an aerial picture of the centre, a portrait of Dawud Alston and six FAQ questions.

= 3.0.310 =
* Changed: the article on the Divine Name is rewritten: Elohim is the God of the Bible and Yahweh is the figure of the Yahwist, with a short account of the Four Source Theory.
* Added: six FAQ questions on that article.

= 3.0.309 =
* Changed: "Yahweh" reads "God" in the guest articles on "We hear and we disobey" and on Mary the sister of Aaron, and "Allah (YHWH)" reads "Allah" in the article on Jerusalem.

= 3.0.308 =
* Changed: the sentence in "The Word Elohim in the Hebrew Qur'an" that names God "Yahweh or Elohim" now reads "Elohim".

= 3.0.307 =
* Changed: the study "Origins of Yahweh" is scheduled for 12 December 2026 at 21:00.

= 3.0.306 =
* Added: the study "Origins of Yahweh", built on four Haaretz reports and the Yahwist passages of the Hebrew text, with a short account of the Four Source Theory, saved as a draft with its featured image.
* Changed: the article on Allah and Yahweh states that Allah and Elohim are one God and that Yahweh, the figure of the Yahwist source, is Satan, Satanic and not Allah.

= 3.0.305 =
* Added: the article on the charge of cross-dressing answers each report in the critics’ article (al-Bukhārī 2581 and 3775, Muslim 2442 and 2401, al-Bukhārī 371) with sources, wording and gradings.

= 3.0.304 =
* Changed: the global precedents table in the marriage of ʿĀʾishah article cites two scholarly sources and states the other ages as ranges.

= 3.0.303 =
* Fixed: Bible references in every article and page linked to their verses, short forms included; eight wrong verse references corrected.

= 3.0.302 =
* Added: eight new articles, scheduled two a day from 14 December.
* Changed: the Jesus and Muhammad article retitled and retargeted to "jesus vs muhammad", with three notes citing FRONTLINE's From Jesus to Christ.

= 3.0.301 =
* Added: focus keywords and a 1–3% keyword share on 14 articles.

= 3.0.300 =
* Fixed: six articles dated 8 December published; the Charlie Kirk index created.

= 3.0.299 =
* Fixed: Wood Chopped Down restored at its own address; Missionary Belligerence published.
* Fixed: Site Setup runs the steps of skipped releases; pending address renames are made.
* Fixed: a fatal error in the reference_links step.

= 3.0.298 =
* Fixed: /missionary-belligerence/ no longer redirects to Wood Chopped Down.

= 3.0.297 =
* Changed: article section order and headings reviewed.

= 3.0.296 =
* Added: tables and timeline diagrams in the article on the marriage of ʿĀʾishah.
* Changed: the honorifics for God follow the sense of the sentence; one at most in an FAQ answer.

= 3.0.295 =
* Added: FAQ sections (six questions each) for six more articles.

= 3.0.294 =
* Added: FAQ sections (six to eight questions each) for ten more articles.

= 3.0.293 =
* Added: FAQ sections (six to eight questions each) for ten more articles.

= 3.0.292 =
* Changed: the article on Surat al-Tawba cites Ibn Kathir on 9:4–6, each reference linked to its page.

= 3.0.291 =
* Changed: the article on Surat al-Tawba is corrected (spelling, grammar, the verse numbers 9:128 and 9:129, the source for the Mu’ta numbers, two internal links) and gains a FAQ section.

= 3.0.290 =
* Added: FAQ sections (six to eight questions each) for ten more articles.

= 3.0.289 =
* Added: FAQ sections (six to eight questions each) for ten more articles.

= 3.0.288 =
* Added: FAQ sections (six to eight questions each) for ten more articles; the Haman FAQ cites the Encyclopaedia of the Qur’an.

= 3.0.287 =
* Added: FAQ sections (eight or seven questions each) for Paul and idol meat, the Furqān debate, Mary in the Trinity, “Eli, Eli, lama sabachthani”, Haman in the Qur’an, Abraham and the fatherhood of God, Deuteronomy 22:28–29, the creed of Islam, the preserved text of the Qur’an, and the Freethought Mecca reply to Qur’an 4:82.

= 3.0.286 =
* Added: Theme Options, Articles, Reading: reading speed (words a minute) and optional time for images; shortcode [bismika_reading_time]; Theme Options, Advanced: the word in search addresses (default search), with the permalinks refreshed on change.

= 3.0.285 =
* Fixed: an article with no featured image shows the photograph listed for it in featured-images.json (from uploads, or the theme’s media folder) instead of the logo panel.
* Changed: “On the Nature of Islamic Da’wah: Invitation Without Compulsion” and “The 1976 Da’wah Consultation: Questions Put to al-Faruqi” (was “Appendix: …”).
* Changed: the Nabeel Qureshi FAQ has eight questions, including his death and the funds raised.

= 3.0.284 =
* Added: FAQ blocks (7 to 8 Socratic questions) for ten more articles: multiple hands of the Qur’an, the state of flux of early Christianity, Abraham and the idols, the Christian multi-problem, Nabeel Qureshi, Luke as a historian, the Fatrah, the eloquence of the Qur’an, the Comforter and Can God Die.

= 3.0.283 =
* Changed: the slugs step cuts any address over 60 characters to its keywords (35 or fewer), keeps the old one for Rank Math’s 301, and runs again on sites at Setup 167.
* Added: Missionary Belligerence is published.

= 3.0.282 =
* Added: reading progress bar and text-size buttons on articles (Theme Options, Articles, Reading); search addresses of the form /search/term/ (the old ?s= address redirects); Contributors and What’s New pages; a panel for the writer’s own note at the end of guest articles.
* Changed: application passwords are off unless Theme Options, Advanced, Features allows them.

= 3.0.281 =
* Added: 21 citations of Raymond E. Brown, <em>An Introduction to the New Testament</em> (1997), each with its page, in sixteen own articles (canon, autographs, anonymity of the Gospels, 2 Timothy 3:16, the census of Luke, Paraclete, Titus 1:12, Josephus and others). An entry in `replace` in `inc/data/article-fixes.json` may now carry a third element, a note added once after the replacement in the article's own note form. Site Setup 166.

= 3.0.280 =
* Added: FAQ blocks (6 to 8 Socratic questions) for ten longer articles: the New Testament canon, the prophets in the Bible, the life of Muhammad, the Trinity, Atatürk, taqiyya (Whaling), Before You Convert, the Jeffery refutation, Zionism and Khaybar. Site Setup 165.

= 3.0.279 =
* Added: a new Site Setup step, `faq_new`, adds a Rank Math FAQ block (6 to 8 Socratic questions, `inc/data/faq-new.json`) to own articles that have none; first three: Is Jesus God?, Taqiyya, Abrogation. Site Setup 164.

= 3.0.278 =
* Added: "Simon of Cyrene and the Cross: Who Carried It?" (14 December 2026), "Pilate Was Surprised: Mark 15:44 and the Death of Jesus" (16 December) and "Crucifixion Date: Passover or the Eve of Passover?" (18 December), each with a featured and a second photograph and seven FAQ questions.
* Added: a section on John's "I am" sayings in "Is Jesus God?". Site Setup 163.

= 3.0.277 =
* Changed: "The Islamic Dilemma: Apostate Prophet and the Earlier Books" is published on 8 December 2026. Site Setup 162.

= 3.0.276 =
* Changed: the Greifenhagen reply is retitled "Aḥad in Qur'an 112:1: A Response to Greifenhagen's “Ill-Qualified”"; the address is unchanged. Site Setup 161.

= 3.0.275 =
* Changed: six replies published on 8 December 2026 (three on Charlie Kirk, three on Apostate Prophet) so both index pages show. Site Setup 160.

= 3.0.274 =
* Fixed: paragraphs over 120 words are now cut where a note marker follows the sentence end, after "CE." and in lead paragraphs; 667 become 88, all verbatim quotations. One summary sentence in the Muhammad-in-the-Bible article is split. Site Setup 159.

= 3.0.273 =
* Changed: links to polemical sources in our own articles carry nofollow; dead links to trinicenter and Geocities point to their archive copies; the Wikipedia citation in the Katz reply is replaced by a sourced note; two phrases that narrated the writer are removed and the 11 "A.D." dates in the Life of Muhammad read CE. Site Setup 158.

= 3.0.272 =
* Added: a section "What the sound reports say of the Stone" in "Do Muslims Worship the Black Stone of the Kaaba?" (al-Bukhari, nos. 1605, 1606, 1607 and 4287, read in the Arabic and linked, with Qur’an 17:81 and 34:49), the gradings of the report that the Stone came down from Paradise (al-Tirmidhi, al-Nasa’i, al-Albani, the editors of the Musnad, with the narrator at issue), linked notes for the Muhsin Khan references, and a new description. Site Setup 157.

= 3.0.271 =
* Added: section D in "The State of Prophet Muhammad’s Religious Beliefs Before the Advent of Prophethood" (al-Bukhari, nos. 3, 1597, 1643, 1664 and 3826, each read in the Arabic and linked, with Qur’an 2:158, 2:199 and 22:26), the verdicts of Ahmad, al-Daraqutni, Ibn ʿAsakir and al-Dhahabi on Hisham al-Kalbi, a linked note for al-Bukhari, no. 3826, and a new description. Site Setup 156.

= 3.0.270 =
* Fixed: the focus keyword and SEO title of 167 own articles (a keyword that stands in the first tenth of the text, a title that starts with it), 67 articles with their Qur'an and Bible references in the text and notes linked to the verse, 12 articles with their own section lines made subheadings, and Further reading lists for 28 articles that had no internal link. Site Setup 155.

= 3.0.269 =
* Added: a second picture in the text of the 110 own articles that had none (`inc/data/article-images.json`, Site Setup step `article_images`): a Pexels photograph for each, 1280 pixels wide in WebP with an AVIF twin, set before the second heading (or after the third paragraph) with its credit as the caption. Every photograph was looked at; none shows a person, a prophet or a devotional figure, and each photo id is new to the site.

= 3.0.268 =
* Fixed: article standard (docs/article-standard.md). `inc/data/optimise/2026-12-optimise-03.json` sets 92 Rank Math descriptions of 130 characters or fewer (each ends "Read the evidence."), 47 missing focus keywords with an SEO title that starts with them, and a Further reading list on 32 articles that had no internal link; six more gain an internal link on words already in the text (`link-wording.json`).

= 3.0.267 =
* Added: "On the Nature of Islamic Da'wah" and "Appendix: Dialogue on the Nature of Islamic Da'wah" by Isma'il Raji al-Faruqi, reprinted from the International Review of Mission, Vol. 65, No. 260 (October 1976), pp. 391-406, with a Pexels photograph for each (Writer field set; categories Islam and Introducing Islam).

= 3.0.266 =
* Notes restored on revised articles (Greifenhagen on Ahad and the others refreshed from their files): the notes were saved unslashed, WordPress stripped the backslashes from their data, and the list of notes vanished from the page. They are now saved correctly, and Site Setup 151 puts back any that were broken.

= 3.0.265 =
* Article cards show the writer's name in full on its own line, with the date and reading time under it; long names such as Mohd Elfie Nieshaem Juferi are no longer cut short.

= 3.0.264 =
* Home page: the rebuttals section's label reads "The claims, answered".

= 3.0.263 =
* "Is Allah the Best of Deceivers?" revised to the site's source standard: 19 notes in place of 10. It adds the Quranic Arabic Corpus count for the root m-k-r, al-Raghib, Lane and al-Fayyumi on makr, seventeen English translations (none renders the phrase "deceiver"), al-Qurtubi and al-Baghawi on 3:54, Ibn 'Uthaymin on the creed, and a journal study of kayd. Every Bible verse is linked. Site Setup 150.

= 3.0.262 =
* The site keeps its own Site Setup log: after every run it records the date, the version, one short line per kind of change with its count, and any errors. Appearance, Site Setup shows the last ten runs under "Site log", with a Download link for the whole log as Markdown.

= 3.0.261 =
* Site Setup report rows are brief: a long list keeps its first three items and a count. A new docs/site-log.md records what each run did on the live site, in a few lines.

= 3.0.260 =
* The Site Setup report shows only what the latest run did. Earlier runs are folded away under it (Earlier runs, the newest first, 300 rows at most), instead of every run since the import piling up in one long table.

= 3.0.259 =
* The Site Setup progress screen no longer opens at 100%: it ignores the record left by an earlier run, and a new run writes its own record the moment it starts.

= 3.0.258 =
* Addresses never begin with a, an or the: the slugs step drops the word from any post or page address, including ones not listed in slugs.json, with a 301 from the old address held by Rank Math. Runs in Site Setup 149.

= 3.0.257 =
* Proof of the Christians' Covert Crusade in Malaysia is credited to its writer, Zainol Abideen. Runs in Site Setup 149.

= 3.0.256 =
* Writers named: the ten 2026 articles are credited to Mohd Elfie Nieshaem Juferi, and seven older reprints to the authors their text names (Muhammad Mohar Ali, François de Blois, CyberMuslima, Asif Iqbal twice, Akram Diya al Umari, Islamic Education Trust). A bare name line at the head of four of them is removed so the name is not shown twice. Site Setup 149.

= 3.0.255 =
* The Site Setup progress screen tracks properly: it counts only the steps the run actually does, and the percentage moves within the long steps (articles, fixes, honorifics) instead of standing still.

= 3.0.254 =
* Site Setup can no longer stall. The undo journal keeps one copy of each article (the earliest) instead of a new full copy on every run, which had grown past what the server could load; a run the host cuts short resumes at the step where it stopped, and a step cut short twice is passed over with an error row. Every article's FAQ now comes after its Conclusion (new step faq_last; Site Setup 148), and new articles are built that way.

= 3.0.253 =
* Closing mark: a 'Frequently asked questions' section followed by another section of the article (a Conclusion) is no longer taken for back matter, so the mark goes after the article's last words instead of before the questions.

= 3.0.252 =
* The related card inside an article returns to its original design, made shorter: no wider than 36rem, a 112px picture, a smaller title held to two lines and a one-line summary.

= 3.0.251 =
* The related link inside an article is redesigned as a journal-style 'see also': two hairlines, a small gold label with the subject, the title in italic serif and a gold arrow; a gold underline draws in on hover. No picture, box or summary.

= 3.0.250 =
* The related link inside an article is now a slim line: a gold rule, a small square picture, the subject, the title and an arrow, no wider than 34rem. The white box, the summary and the 'Read the response' label are gone.

= 3.0.249 =
* The editor's note on The Case of Jerusalem no longer names or links Israeli Watch.

= 3.0.248 =
* Majid Fakhry, The Reviewer, Aragorn of Arathorn and the writer formerly shown as Israeli Watch are Muslim writers and take the honorifics for God; the Jimmy Carter article's writer is now Ibn Juferi al Amriki.

= 3.0.247 =
* Tiger Chan's "Jesus and the Dead Sea Scrolls" takes the honorifics for God; the writer is Muslim.

= 3.0.246 =
* Honorifics for God now go into guest articles by Muslim writers as well (owner's rule, 2026-12-04). Articles by non-Muslim writers, listed in inc/data/honorific-writers.json, are skipped, and marks an earlier run put on them are removed.

= 3.0.245 =
* Writing-skill pass extended to 19 more of the owner's and the site's own articles that carry no guest-author field: 72 wording fixes, including one conceding sentence removed. Articles by other writers reproduced under the team byline (Iqbal, Maccoby, Donner, Qadhi, al-Umari, Said and others) are left as written.

= 3.0.244 =
* Writing-skill pass over the owner's older articles: 298 wording fixes in 66 articles (contractions expanded, em dashes, 'in order to', 'moreover/furthermore', banned words, and the 'not X but Y' reframes rewritten). Quotations are left as written; guest articles are untouched.

= 3.0.243 =
* They Say: Your Bible Has Not Been Corrupted. Really? replaced by the authors' revised text (Halil Ibrahimi and Mohd Elfie Nieshaem Juferi): the four questions answered from the manuscripts, three tables, the Fathers, the doctrinal variants, the 2021 scroll fragments and the 2020 Museum of the Bible forgeries, with a FAQ.

= 3.0.242 =
* The David Wood series preamble links to /wood-chopped-down/ without the retired #recent-claims-2026 anchor.

= 3.0.241 =
* Wood Chopped Down reorganised and rewritten as one article: thirteen claims (2005 and 2026) grouped under character, marriage and the household, and the revelation, with no repeated material; verdicts shown as styled badges; Site Setup 147.

= 3.0.240 =
* Greifenhagen on Ahad is published, dated 4 December 2026, instead of scheduled.
= 3.0.239 =
* Greifenhagen on Ahad is scheduled for 5 December 2026, 09:00.
= 3.0.238 =
* Greifenhagen on Ahad: the name footnote says the name is patronymic.
= 3.0.237 =
* Greifenhagen on Ahad: the name footnote reads "This author's given name is Mohd Elfie Nieshaem".
= 3.0.236 =
* Greifenhagen on Ahad: the name footnote reads "This author's name is Mohd Elfie Nieshaem".
= 3.0.235 =
* Greifenhagen on Ahad: the name footnote speaks of "this author".
= 3.0.234 =
* Greifenhagen on Ahad: the name footnote rewritten in the writer's own voice.
= 3.0.233 =
* Greifenhagen on Ahad: the shortened name footnote, which 3.0.232 announced but did not carry.
= 3.0.232 =
* Greifenhagen on Ahad: the footnote on the writer's name is cut to three sentences.
= 3.0.231 =
* Greifenhagen on Ahad: the section on the writer's name becomes a footnote on Greifenhagen's first "Juferi", which tells him, with the patronymic examples, that Juferi is the writer's father.
= 3.0.230 =
* David Wood's claims of 2026 (Claims A to F: Dhul-Qarnayn and the Alexander romance, the sun's prostration, the cave, the fish and the birds, the "wife's garments", the womb and al-Samad, cousin marriage) move from the David Wood index preamble into the article Wood Chopped Down (/wood-chopped-down/), under Recent claims (2026), before its Conclusions; the index links to them.
= 3.0.229 =
* Greifenhagen on Ahad: the count of every ahad in the Qur'an is now a table, and a new section, His father's name, records that Greifenhagen named the writer by his father, Juferi, and catalogued him under it, not knowing the patronymic naming of the Muslim world; the writer is named Mohd Elfie Nieshaem throughout. Site Setup 146: articles marked 'refresh' take their revised text even when already on the site; an article left as a draft is always given its scheduled date; the article goes out on 6 December 2026.
= 3.0.228 =
* Footer About text: the critics it names (David Wood, Sam Shamoun, Nabeel Qureshi, Answering Islam, Ali Sina; Robert Spencer and Jihad Watch once their page exists) link to their response pages, each once, on the saved text as well as the default. Links there carry a thin gold line that thickens on rollover.
= 3.0.227 =
* Home page: in the newest-rebuttals block, the hover marks only the title, with the gold rule (3px on the lead, 2px on the rows); the subtitle takes no line, and the double underline on the lead is gone. In "Never Miss a Response", the three items have no standing underline (the gold rule draws in on rollover) and all three now link: New Responses to the Polemics archive, Answers to the Claims to the responses index, Video Replies to the editor's channel.
= 3.0.226 =
* Site Setup progress screen: gradients, from the colour scheme's accent to its deep shade, on the top strip, the percentage, the step segments and the page; green ones when the run is complete.
= 3.0.225 =
* Site Setup progress screen: rounded corners on the card (16px), the step segments and the button.
= 3.0.224 =
* Site Setup progress screen redrawn: it now shows where the run stands, with the percentage, "Step N of 73" and the step's name, a strip of one segment per step, the time taken and the time left. When the run ends the screen turns green, reads "The site is up to date", 100% and "Complete", gives the number of changes, and offers "See what changed"; the browser tab shows a check mark. Setup records its position in the option bismika_setup_progress.
= 3.0.223 =
* Greifenhagen on Ahad (greifenhagen-ahad) is scheduled for 6 December 2026. The schedule step now applies a date changed after its first run, for slugs listed under redate in schedule.json.
= 3.0.222 =
* The Jewish plurality article (jewish-plurality-trinity) is revised to the writing standards: two remaining reframes rewritten as plain statements, in the draft and, through article_fixes, on the site.
= 3.0.221 =
* Writing: the owner's three writing skills are given in full in docs/writing-standards.md. Every article by the site's own writers in inc/data/articles is revised to them: "not X; it is Y" reframes are rewritten as plain statements (69 replacements on 25 articles, applied to the live posts by the article_fixes step). Guest articles and quotations are unchanged. Greifenhagen on Ahad cites "Scripture Wars" with year and pages (2011): 23-65.
= 3.0.220 =
* Greifenhagen on Ahad cites "Scripture Wars" at its journal page on Equinox, with the DOI beside it, and marks the link as scholarship (noopener, no nofollow).
= 3.0.219 =
* Writing skills: anti-ai-writing-style, menj-voice-profile and academic-research are kept in .claude/skills and made binding on all English content (CLAUDE.md, SSOT), with a scanner, .claude/tools/style_check.py. The six newest drafts are revised to them (reframe constructions removed). The original Ahad article (ahad-in-surah-al-ikhlas) is corrected: iḥdā occurs eleven times in the Qur'an, always in construct, not three.
= 3.0.218 =
* New draft answering F. V. Greifenhagen's "Scripture Wars" on aḥad in Qur'an 112:1 (greifenhagen-ahad, 19 March 2027), with notes, a 7-question FAQ block and its own featured image: his own note 56, Rubin, the principle that the Qur'an explains itself, a count of all 74 uses of aḥad from the Quranic Arabic Corpus, and the classical lexicons and Ibn Kathir, each linked to its entry. The original Ahad article gains a short note linking to it.
= 3.0.217 =
* Five new drafts answering Charlie Kirk on Islam, each with notes, a 7-question FAQ block and its own featured image: 9/11 and the Muslim Mayor (kirk-911-muslims, 12 February 2027), Is Islam Compatible with the West? (kirk-islam-western-civilisation, 19 February), A Conquered Continent (kirk-europe-conquered, 26 February), Sharia by Birth Rate? (kirk-sharia-birth-rates, 5 March) and Doesn't Feel Right (kirk-muslim-mayors, 12 March). Each records how Kirk died and reads al-Ahzab 33:57-58 and 33:60-62 with Ibn Kathir, and closes with 33:41-42 and Muslim, no. 597. A Charlie Kirk index (/responses/charlie-kirk) with its preamble and FAQ builds once three of them are published.

= 3.0.216 =
* The Armenian genocide draft quotes Sharif Husayn's decree of 18 Rajab 1336 (29 April 1918) protecting the Armenians as "the Protected People of the Muslims", with its source linked.

= 3.0.215 =
* New draft, The Armenian Genocide and Islam: Apostate Prophet's Charge (armenian-genocide-islam, 2,712 words, 23 notes, 7 FAQ questions), scheduled for 5 February 2027, with its featured image (Aleppo Citadel, Pexels 34642759).

= 3.0.214 =
* A reference whose number follows a non-breaking space ("Sahih al-Bukhari, 4428") is linked whole too; the last such link in the revision data is fixed.

= 3.0.213 =
* The cover of Christian Ethics (1967) is shown in the al Faruqi article, floated right beside the first section with its caption (media/images/books/, WebP and AVIF); quotations beside a floated picture narrow instead of running under it. An article_fixes insert may name the theme folder as {{theme_uri}}.

= 3.0.212 =
* The title of Christian Ethics in the al Faruqi article's abstract links to the book's Wikipedia page (the owner's one exception to the no-Wikipedia rule).

= 3.0.211 =
* Ismail al Faruqi on Christian Ethics reads as an exposition of his thought: the prose no longer narrates "the book" (citations to it stay), the abstract is shorter, and the paragraph on his critics states his answer. article_fixes gains 'replace': exact phrases swapped where the live text still holds them.

= 3.0.210 =
* The al Faruqi article is retitled "Ismail al Faruqi on Christian Ethics: The Ethic of Jesus Against Peccatism and Saviourism" (SEO title "Ismail al Faruqi on Christian Ethics"); that exact form of the name is kept as written.

= 3.0.209 =
* "al Faruqi" is always lower case, at the start of a sentence and in titles too (owner's rule); the al Faruqi article's title and SEO title are corrected.

= 3.0.208 =
* Polemics: subtitles shown under each headline; excerpts given as whole sentences (the first, and a second while within 160 characters), never cut off.

= 3.0.207 =
* Polemics rows fill their width: a wider 4:3 picture and a two-line summary under each headline (hidden on phones); four rows beside the lead.

= 3.0.206 =
* Polemics without empty space: the heading row carries a one-line description and the All rebuttals pill, the list holds five, and the lead's picture grows so both columns end level.

= 3.0.205 =
* The homepage reads as one story: each section is a numbered chapter (01 The debate today, 02 The claim, answered, 03 Where every reader begins, 04 Fresh from the desk, 05 The whole map, 06 Heard, not only read, 07 Your way in) with a gold line over its heading and its numeral faint behind. bismika_p_head() takes the chapter as its first argument.

= 3.0.204 =
* Homepage Polemics in the site's own look: the newest rebuttal with its category in gold on the picture's corner, beside four more with square thumbnails and gold labels; rounded corners, picture zoom and underline on hover, hairline rules.

= 3.0.203 =
* Homepage Polemics redesigned as a news front: a heading with a rule, a full-width lead with its headline on the picture, and three cards with the category tag on the picture's corner. The Polemics count setting no longer applies.

= 3.0.202 =
* Homepage Polemics made flat and quiet: no card or shadow, a small section label, the list shows headline and date only (five by default). The December drafts are scheduled weekly from 11 December. More references linked whole.

= 3.0.201 =
* Every external reference is linked whole: hadith, Bible and Qur'an numbers, continuation numbers and bare web citations now carry their work or site in the link.

= 3.0.200 =
* Added: Site Setup step `god_honorifics` (inc/site-setup/god-honorifics.php). In articles by Mohd Elfie Nieshaem Juferi or the Bismika Allahuma Team, "Allah" in the article's own prose takes ﷾ ﷿ ﷻ ﵎ in turn, once a sentence; never in quotations, Arabic, headings, names and titles (ʿAbd Allah, Shah Wali Allah, Sirat Rasul Allah), the word itself ("the word Allah"), "Allah's", the shahada, or "Messenger of Allah ﷺ". Guest articles are left as written.
* Changed: hadith references are linked whole, like a Bible reference ("al-Bukhari, no. 2542" as one link), in the drafts and, through the same step, in the published articles and their notes.

= 3.0.199 =
* Changed: the drafts not yet on the site carry the four honorifics for God in turn (﷾ ﷿ ﷻ ﵎) after "Allah" in the article's own prose, once a sentence; none inside quotations, in Arabic, in names such as ʿAbd Allah, or in "Messenger of Allah ﷺ". "Before you convert" loses its bracketed ligatures.

= 3.0.198 =
* Changed: draft "Charlie Kirk on Islam": Qur'an 33:57 and al-Bukhari no. 6512 ("relieved, or relieved of") quoted in Arabic and English in "The dates"; Allah ﷻ (jalla jalaluhu) in the new passage.

= 3.0.197 =
* Changed: draft "Charlie Kirk on Islam": new section "The dates" (the interview released 30 July 2025; the post of 8 September; his death on 10 September), with Qur'an 33:57, and an eighth FAQ question.

= 3.0.196 =
* Added: draft "Charlie Kirk on Islam: A Reply" (`charlie-kirk-islam`), with how he died, its featured image and FAQ.

= 3.0.195 =
* Added: draft "The Crusades and Conquest: Apostate Prophet's History" (`crusades-conquest`), with its featured image and FAQ.

= 3.0.194 =
* Added: draft "Captives and Slavery: Apostate Prophet's Three Texts" (`captives-slavery`), a reply to Apostate Prophet on Qur'an 4:24, Muslim 1456 and al-Bukhari 2542, with its featured image and FAQ.

= 3.0.193 =
* Changed: the update screen is drawn like the sign-in screen: the seal, "Bismika Allahuma" and the tagline in Bell MT on the tiled band under the blue strip, in the active colour scheme.
* Added: fallbacks for a slow or broken connection. The run finishes on the server if the page is closed; a WP-Cron event runs it if no browser request reached the server; a run that dies is restarted (three tries) once its lock expires; requests time out and the screen says when the connection is lost and resumes when it returns; "Finish in the background" opens the Dashboard for 30 minutes with a notice linking back.
* Fixed: the finish buttons showed before the update was done.

= 3.0.192 =
* Changed: a pending Site Setup no longer runs inside the Dashboard request. The first admin page shows "Updating Bismika Allahuma" with the theme and setup versions, a progress bar and a timer; it starts the run over admin-ajax, polls it, and on completion shows the number of changes with links to the report and the Dashboard. "Run again" hands over to the same screen.

= 3.0.191 =
* Added: draft "The Islamic Dilemma: Apostate Prophet and the Earlier Books" (islamic-dilemma; 2,812 words, 11 notes), with FAQ block and featured image (Pexels 2355408).
* Changed: the Apostate Prophet preamble adds his statements on his income (super chats, memberships, GoFundMe, debt).

= 3.0.190 =
* Changed: the Apostate Prophet preamble adds his own allegations about his marriage, divorce and Sam Shamoun's attack, each attributed to him with timestamps; the two women are not named.

= 3.0.189 =
* Changed: the Apostate Prophet preamble adds his contradictions on Turkish secularism and on his Turkish origin, cited nofollow with timestamps.

= 3.0.188 =
* Changed: the index is titled "Apostate Prophet (Ridvan Aydemir)"; its preamble adds his own account of his divorce and a list of his contradictions, each cited to the video and timestamp, nofollow.

= 3.0.187 =
* Added: the index "Apostate Prophet" (responses/apostate-prophet) with its preamble and a seven-question FAQ; replies to Ridvan Aydemir are gathered there.
* Added: two drafts, "The Gharqad Hadith: Apostate Prophet and the Stones and Trees" (gharqad-hadith; 3,201 words, 20 notes) and "Apostasy in Islam: Apostate Prophet and the Law of Ridda" (apostasy-in-islam; 3,401 words, 15 notes), each with a Rank Math FAQ block and a featured image.

= 3.0.186 =
* Changed: the al-Zuṭṭ section's notes link "What Did They Do To Muhammad? (LIVE with Raymond Ibrahim)" (also published by Raymond Ibrahim as "Did Men Ride Muhammad, or Did Jinn Ride and POSSESS Him?") and "Can Muslims Explain the Weirdest Story About Muhammad Ever?", rel="nofollow noopener"; the section replaces any earlier version in place.

= 3.0.185 =
* Changed: "The polemic on its own terms" in the al-Zuṭṭ article answers David Wood's live stream with Raymond Ibrahim and his video on the report: the turn to jinn and possession (Muslim no. 450; Qur'an 72:1–2), the "no dictionary gives crowd" challenge (Lane; the <em>izdaḥamū</em> gloss), the hadith science invoked for Ibn Masʿūd and set aside for his own word, and the head in the lap (John 13:23–25). 2,231 words, 24 notes; it replaces either earlier version in place.
* Added: the `note_marks` step (inc/data/note-marks.json) places note numbers an article lacks; luke-61 gets [1] and [2], by the owner's order.
* Added: `supersedes` in an `article_fixes` insert may list several earlier versions.

= 3.0.184 =
* Changed: "The polemic on its own terms" in the al-Zuṭṭ article cites Raymond Ibrahim's video (29 April 2025, nofollow) by timestamp, and gains "What the report does not say": the later stereotype of al-Zuṭṭ laid over a narrator who saw no nakedness, the "wounded me" variant, the join to the Paradise hadith and to al-Qurṭubī by one phrase, and the chatbot cited as a source. 1,582 words, 14 notes; it replaces the 3.0.183 version in place.
* Added: an `article_fixes` insert may set `supersedes_until` (cut a superseded section with sub-headings up to a given heading) and `drop_notes` (remove the superseded version's notes).

= 3.0.183 =
* Added: "Did al-Zuṭṭ Ride Muhammad?" gains "The polemic on its own terms" (before the Conclusion, 1,212 words, 9 notes): the simile <em>ka-annahum al-Zuṭṭ</em>; the supernatural frame taken in part, and the narrator's own words on his fear and on seeing no nakedness; the argument from embarrassment turned (sound, it ends with angels; weak, it proves nothing), with Muslim no. 450 on Ibn Masʿūd and the Night of the Jinn; the look-alike address Raymond Ibrahim gave as his source; and the standard applied to 2 Samuel 1:26 and Mark 5:12–13.
* Fixed: the al-Tirmidhi 2861 note in that article carries its grading (the earlier entry missed its curly apostrophe).

= 3.0.182 =
* Changed: "Missionary Belligerence" cites the original reporting in place of Wikipedia (Christianity Today, Baptist Press, Apologetics315, ABC, Hope not Hate, Atheist Alliance International, The Wall Street Journal, The Washington Post), and gives the 2010 arrests as the police and the mayor described them (The Arab American News, 16 July 2010): complaints including a Christian volunteer's, "aggressively engaging passers-by", "a history of confrontation"; the 2013 apology's own statement that the arrests rested on information from attendees, workers and volunteers is in the note. 3,452 words, 25 notes.

= 3.0.181 =
* Fixed: every note citing "Farid Responds to the Quran's Alexander the Great Blunder!" now names David Wood, Apostate Prophet (Ridvan Aydemir) and Mary, links the stream rel="nofollow noopener", and gives Apologetics Roadshow and 29 November 2026; the live notes had no link and read "November 2026 CE". The `stream_source` step now matches every variant.
* Changed: "Missionary Belligerence": the 2010 arrest at the Dearborn Arab festival is in the text, the acquittal and the 2013 settlement in its note; the Park51 rally and the counter-jihad classification are added; the Apostate Prophet case now sets out his work with David Wood (the 2024 Israel and Gaza border tour, the 2025 Turning Point USA speech, the November 2026 stream). 3,312 words, 23 notes.

= 3.0.180 =
* Changed: "Missionary Belligerence" now documents six cases under their own headings: David Wood (the 2009 ejection at Dearborn, the 2013 video), Sam Shamoun ("demon-possessed", "Muhammad is an antichrist"), Jay Smith (polemics at Speakers' Corner since 1983), Hatun Tash (the cartoons and the drilled Qur'an), Terry Jones (the 2010 plan and the 2011 burning) and Apostate Prophet (Ridvan Aydemir, on David Wood's platform). The Dearborn 2010 arrests are dropped: the court acquitted the men and the city paid and apologised. 3,082 words, 17 notes.
* Added: the `articles` step refreshes a seed draft at an `own_slug` address when the seed's text has changed, so a revised draft reaches the site; a published post is never touched.

= 3.0.179 =
* Added: "Missionary Belligerence: Provocation, the Gospel and the Qur'an" (`missionary-belligerence`, a draft for the owner to review), at the address Wood Chopped Down left: the New Testament's rule for witness (1 Peter 3:15–16, 2 Timothy 2:24–25, Titus 3:2, Colossians 4:6, Luke 9:54–55), the 2011 code *Christian Witness in a Multi-Religious World* (principles 3, 6, 9 and 10), the practice (Dearborn 2010, the 2013 video, the charge of demon possession, the 2010 Qur'an-burning plan), and the Qur'anic method (16:125, 29:46, 6:108, 20:44, 3:159, 41:34; al-Bukhari no. 6927; Muslim no. 2594); seven-question FAQ block; featured photograph from Pexels.
* Added: an article seed may set `own_slug` to claim its address exactly, even one an older article once had; the `slugs` step never renames such an article away.
* Fixed: `bismika_post_by_slug()` now tries the exact address before the renamed one, so a post that holds an address is the one found.
* Fixed: an old address keeps its 301 while a draft or scheduled post waits there; the redirect is dropped when that post is published.
* Fixed: `Bismika_Images::remove_source()`, which deletes the theme's `media/` once the images are in uploads, no longer runs inside a git checkout; a development copy linked as the theme had lost `media/` that way, and 3.0.173 committed the loss.
* Fixed: the `media/` folder (1,117 article images) was removed from the theme in 3.0.173 by mistake; it is restored, with the photographs of the four articles added since (spirit-and-angels, jewish-plurality-trinity, best-of-planners, missionary-belligerence).

= 3.0.178 =
* Added: a Rank Math FAQ block of seven questions on the Sam Shamoun and David Wood index pages, from `inc/data/series-faqs.json`, written by the new `series_faqs` step after the index (marked `bm:series-faq`, replaced on a later run).
* Fixed: "Wood Chopped Down" stayed at `/missionary-belligerence/` because the `slugs` step did not follow the chain in `slugs.json` (`wood-chopped-down-christian-missionary-belligerence` → `missionary-belligerence` → `wood-chopped-down`). Chains now go straight to their last address, so the article moves to `/wood-chopped-down/` and Rank Math holds a 301 from both old addresses.
* Fixed: thirteen links in the index introductions that returned 404 or passed through a redirect now point at the articles' current addresses.

= 3.0.177 =
* Fixed: FAQ sections left as plain text on the live site (cousin-marriage, muhammad-cross-dressing, rahim-and-samad). The converter now accepts paragraphs that carry attributes (`<p class="…">`) and FAQ headings such as "FAQs: …", and where an article's seed in `inc/data/articles/` holds a Rank Math FAQ block, `bismika_faq_from_seed()` puts that block in place of the old plain section, so every FAQ runs through Rank Math's FAQ block.
* Fixed: notes cited in the text but missing from the Notes list. The `article_fixes` step kept only the last insert's notes when an article had several inserts (cousin-marriage cited 32 notes and listed 24); notes now accumulate. A new step, `notes_repair`, restores every note an article cites but does not list, from the inserts and the article seeds, and renumbers the notes in reading order.
* Changed: the introduction of the David Wood index (`inc/data/series-preambles/david-wood.html`) rewritten on the model of the Sam Shamoun index: "Who is David Wood?", his method, what the replies test, his own words, the public record and why it matters, with numbered notes. The claims and answers below it are unchanged.

= 3.0.176 =
* Added: "Is Allah the Best of Deceivers? Khayr al-Makirin in Qur'an 3:54 and 8:30" (`best-of-planners`, scheduled 10 March 2028): the two verses in context with Ibn Kathir (2:46, 4:43), the meaning of makr and the evil plot of 35:43, five readings (requital in kind after al-Tabari 1:313; the rescue of the prophet; Ibn Taymiyyah, Majmu' 3:14; the good plan; the mastery of 13:42, 14:46, 10:21), God and evil with Muslim no. 771 and al-Nawawi's five explanations (6:59) and the Qadariyyah (Majmu' 14:336), and the Old Testament (Isaiah 45:7, Amos 3:6, Exodus 4:21, Genesis 50:20, Job 5:13, Psalm 18:26, 1 Kings 22:22–23, Ezekiel 14:9, Jeremiah 20:7, 2 Thessalonians 2:11, 2 Samuel 24:1); seven-question FAQ block; featured photograph from Pexels.

= 3.0.175 =
* Added: "Which Jew Believed in the Trinity? Plurality in God Before Jesus" (`jewish-plurality-trinity`, scheduled 10 February 2028), answering the name-one challenge and the reply of "no Unitarian consensus": the named Jews who confess one God (Deuteronomy 6:4, Isaiah, Malachi, Mark 12:32, Philo, On the Decalogue 65, Josephus, Against Apion 2.190–193), the Angel of the LORD and the law of agency (Exodus 23:21; Mishnah Berakhot 5:5; Sanhedrin 38b), Genesis 18 with Rashi, Bava Metzia 86b and Qur'an 11:69–70, 51:31–32, the Holy Spirit of Psalm 51 and Isaiah 63 and the Targum of Isaiah 42:1, created Wisdom (Sirach 24:8–9, Proverbs 8:22) outside the Hebrew canon, Philo's Logos "neither uncreate as God", the two powers (Mishnah Sanhedrin 4:5; Hagigah 15a; Segal, Schäfer, Sommer), the Shekhinah (Avot 3:6) and the disciples of John (Acts 19:2); seven-question FAQ block; featured photograph from Pexels.

= 3.0.174 =
* Changed: a picture's credit names only its source, not the photographer (owner's order): "Photo by … on Pexels" and "Photo: … / Pexels" read "Pexels", likewise Pixabay; a Wikimedia Commons credit keeps its licence. A linked credit still links to the photograph's own page, which names its author (`bismika_credit_source()`). Applied as the page is drawn; the stored captions are unchanged.

= 3.0.173 =
* Added: "The Spirit and the Angels: Is the Holy Spirit Gabriel in the Qur'an?" (`spirit-and-angels`, scheduled 10 January 2028), answering the argument that "the angels and the Spirit" (Qur'an 97:4, 78:38) makes the Spirit other than an angel: the specific joined to the general (2:98, 2:238, 33:7, 55:68), al-Tabari and Ibn Kathir on 97:4, 78:38, 19:17 and 2:98, the one act of revelation ascribed to Gabriel, the Holy Spirit and the angels, and al-Bukhari 3, 50, 453, 3213, 3232, Muslim 177, 2490, 2996; seven-question FAQ block; featured photograph by Bakr Magrabi (Pexels).
* Fixed: a caption that was only a credit ("Photo by … on Pixabay") now begins with what the picture shows: the written caption for its file, else its description (`bismika_caption_describe()`); the featured picture falls back to its description, then its title.
* Added: every picture has a description (owner's order). inc/data/image-alts.json holds written descriptions for 208 files (scans of lexicons, commentaries and manuscripts, by their old and their new names); `alts` now writes them into the articles as well as the Media Library, replacing an empty, file-name, one-word or "Figure N" alt, guest articles included (alt text only). The page applies them as it is drawn too. The decorative end mark keeps its empty alt.
* Fixed: the two honorific pictures added in 3.0.172 (﵀, ﵃) had no style rule and did not show; assets/css/honorifics.css now has them.

= 3.0.172 =
* Changed: bracketed honorifics become ligatures in every article, guest articles included (owner's rule, 2026-12-04); `salutations` no longer skips guest writers. 33 "the Prophet (P)" in the seed written as ﷺ.
* Added: a bare "(R)" after a Companion becomes ﵁, or ﵂ after a woman Companion (Umar, Hafsa). After a later scholar (al-Junayd, al-Thawri, al-Hujwiri, al-Nawawi and others) "(R)" or "(rahimahullah)" becomes ﵀ raḥimahu Allāh, and after "Companions" (R)/(RA) becomes ﵃ raḍiya Allāhu ʿanhum, each shown as its new picture (`rahimahullah.webp`, `radiyallahu-anhum.webp`, Noto Naskh Arabic, matching the others). "(T)" after Allah and (RA)/(r.a.) were already converted.

= 3.0.171 =
* Changed: every FAQ block holds 6 to 8 questions (owner's rule). inc/data/faq-edits.json adds questions drawn from each article's own sourced text (cousin-marriage, muhammad-cross-dressing, rahim-and-samad: 7 each) and takes "Did Muhammad die suddenly?" from death-of-muhammad (9 to 8, already answered in its first question). Applied by `faq_blocks` through `bismika_faq_edit()`.
* Changed: FAQ questions rewritten in Socratic form (clarification, assumptions, evidence, implications) across all six FAQ blocks, answers adjusted to suit; bracketed honorifics in the death-of-muhammad FAQ written as ligatures; the Aisha FAQ answers rewritten with their sources (al-Bukhari 4788, 5077, 5081, 5133, 5228; Muslim 1422; Qur'an 51:52, 52:29–30).
* Changed: FAQ blocks defer to the plugin "Convert Rank Math FAQ to Accordion" (owner's rule). The theme leaves the plugin's files alone while its script is clean; a script over 4 KB or holding the 27 November loader's marks is blocked, administrators are told to reinstall the plugin from WordPress.org, and only then, or with the plugin off, does the theme's own accordion stand in.
* Changed: `salutations` leaves guest articles as written (owner's rule).
* Added: internal links in FAQ answers where most relevant (22 across six FAQ blocks), and the five unlinked Bible references in FAQ answers linked to their verses.
= 3.0.170 =
* Added: "The Young Marriage of Aisha" gains two sections before its conclusions: "The best example and the custom of his time" (Qur'an 33:21, 68:4, 81:8–9, 4:3, 4:7) and "Fāṭimah and 'she is young'" (al-Nasa'i 3221, al-Albani sahih, read by al-Nasa'i's own chapter heading on matching ages). Site Setup step `article_fixes`.
* Fixed: three articles (cousin-marriage, muhammad-cross-dressing, rahim-and-samad) had their FAQ as plain paragraphs, so they showed without the accordion and gave Rank Math no FAQ schema. Site Setup step `faq_blocks` (inc/site-setup/faq-blocks.php) turns a plain FAQ section (bold question, answer) into Rank Math's FAQ block, same words. Guest articles are left as written.
= 3.0.169 =
* Added: "Does the Qur'an Intercede? The Clouds, the Pale Man and the Ransom Hadith" (/quran-intercession-hadith/, 10 Dec 2027): Muslim 804 and 2767, Ibn Majah 3781 and 4341, Ahmad 6626 and 18534, al-Tirmidhi 961 and 2883 with al-Tirmidhi's explanation, al-Bukhari's Khalq Af'al al-'Ibad, al-Nawawi on 2767, Ibn Kathir on 5:29; every source checked and linked.
* Changed: modern years written without CE or AD ("1599", "1900"), the owner's rule.
* Added: Site Setup step `hadith_grades` (inc/data/hadith-grades.json, 36 reports across the site's own articles; guest articles are left as written): each hadith cited from Abu Dawud, al-Tirmidhi, al-Nasa'i, Ibn Majah or Ahmad carries the critics' grading (al-Tirmidhi's own, al-Albani's, the Musnad editors'), checked in the editions and linked. Notes that gave a grading in words are rewritten with both verdicts (Abu Dawud 4379 with al-Tirmidhi 1454, Abu Dawud 2177–2178, al-Tirmidhi 3086, 3095, 2861; Ibn Majah 117), and an old translation's number ("Book 38, #4366") is replaced by the standard one. Fixed: a doubled grading on Ahmad 23489 and a split range on Abu Dawud 4510–4512; the step now matches a number whole. The pale man report (Ibn Majah 3781) now gives its chain: Bashir ibn al-Muhajir, with the verdicts on both sides.
= 3.0.168 =
* Fixed: Rank Math's 120-word paragraph limit. Site Setup step `long_paragraphs` cuts each longer paragraph of the site's own articles at a sentence end near its middle, again until none is over the limit (467 paragraphs in 99 of 193 articles; 26 have no sentence end to cut at). Guest articles are left as written. The words are unchanged.

= 3.0.167 =
* Added: a closing paragraph on the David Wood index (the 3.0.158 cut of the 2005 conclusions had left the page without one).

= 3.0.166 =
* Fixed: the editor's sentence "we are not interested in reinventing the wheel and waste our time in responding" stays in "Wood Chopped Down". The two entries of 3.0.165 that reworded it are removed, and entries that put the original wording back are added for any site that already ran them.

= 3.0.165 =
* Changed: "Wood Chopped Down" (`link-wording.json`, 13 entries): the paragraph that promised only links now says each claim has its verdict, a detailed answer and a link; "we are not interested in reinventing the wheel" and "We will not make secret of the fact" are reworded; "We also demand evidence from" becomes "Evidence is owed by".
* Fixed: "Martin Ling" to "Martin Lings", "Zwemmer" to "Zwemer", "intolerent" and "intolerence", "continue to persist".

= 3.0.164 =
* Changed: the health section of "Cousin Marriage in Islam and the Bible" (marker `bm:cousin-health-2`, replacing `bm:cousin-health`) adds the Born in Bradford cohort (Lancet 2013) and the National Society of Genetic Counselors' recommendations (2002), with the baseline, the same relative risk for maternal age over 34 and the protective effect of education.

= 3.0.163 =
* Added: a section on the health findings in "Cousin Marriage in Islam and the Bible": Bittles and Black (mortality, 3.5 per cent, and its qualifiers), Tadmouri and others, Modell and Darr (genetic counselling), the Geneva workshop and a 2021 practice resource, with five more sources.

= 3.0.162 =
* Fixed: the Ahruf and Qira'aat chapters (Yasir Qadhi) and any article built like them: plain numbered paragraphs at the foot, with the same figures typed into the text, now show as the theme's footnotes. A hand-typed number placed before a note (three places in "New Testament Versions") is dropped.
* Added: "Cousin Marriage in Islam and the Bible" gains three sections with eight sources: Ibn Kathir, the Talmud, the Fourth Lateran Council, Goody, Brundage, Darwin and three journal studies.
* Fixed: the authors of 59 reprinted and signed articles are named in the Writer field.
* Fixed: credit and byline lines at the head of an article are gathered into one styled block under the title (89 articles).
* Fixed: headings keep one order in every article: h2, then h3, then h4, no level skipped (69 articles).
* Fixed: the notes list headed "Notes & References" is recognised; a stray "}}" is dropped.
* Fixed: a credit or byline line at the top ("Chapter 10 of ... Compiled by ...", "Review taken from ...", "Translated by ...", "Taken from ...", a line of bold and italic runs) no longer takes the drop cap; nine articles had it on the credit line.

= 3.0.161 =
* Added: Klar, "Qur'anic Exempla and Late Antique Narratives" (Oxford Handbook of Qur'anic Studies, 2020), cited under Claims A and C on the David Wood index and in a new section of the Dhul-Qarnayn article.

= 3.0.160 =
* Added: a verdict rating under each of the six recent claims (A to F) on the David Wood index, in the same wording as the seven older claims.

= 3.0.159 =
* Added: a detailed answer under each of the seven claims in Wood Chopped Down, from the Qur'an, al-Bukhari 3, 3231 and 3894, the Ibn Ishaq account, the Bible and the site's own studies.

= 3.0.158 =
* Changed: the David Wood index keeps the 2023 update, the 2026 claims and the seven answers, and links to the 2005 review; the 2005 introduction, conclusions and their notes are removed from it.
* Added: Claim D on the David Wood index quotes al-Bukhari 2581 and 3775, Muslim 2442, Ibn Hajar and the lexicons on liḥāf.
* Added: Wood Chopped Down links to the David Wood response index at the top and the end, and gives the publisher and year of the three biographies it names.

= 3.0.157 =
* Changed: the biographies by Lings, Haykal and Mubarakpuri cited on the David Wood index carry their publisher and year.

= 3.0.156 =
* Changed: the David Wood index (/responses/david-wood/) now opens with the seven-claim answer to him from the old rebuttal page, with the 2023 update.
* Changed: the article at /missionary-belligerence/ takes the address /wood-chopped-down/; the old address redirects.
* Added: Rank Math redirects from /david-wood/ and /polemical-rebuttals/david-wood/ to the index.

= 3.0.155 =
* Fixed: the five sections added in 3.0.153 were read against *Peace-Building by, between, and beyond Muslims and Evangelical Christians* (Lexington Books, 2009). Every quotation and figure agrees with the book. Woodberry's guidelines are described as he describes them, adapted from two Christian–Muslim consultations (Chambésy 1976, Hartford 1999), not drawn up by him with Muslim colleagues, and the note on 1 Peter 3:15 no longer calls his wording the ESV.

= 3.0.154 =
* Fixed: the update to "Wood Chopped Down" now follows its source (ChurchLeaders, 20 November 2025, read in full): the two incidents were before he went to jail and while he was out on bond awaiting trial in Virginia, not "in the months before"; the quotation reads "Whenever you attack [me], it points people to the power of the gospel to transform lives"; "twentieth-century Virginia" is dropped from the press's description of his conduct; the notes link the two pages, nofollow; Mark 5:3–5, Mark 5:18–20 and 1 Peter 3:15 are linked.

= 3.0.153 =
* Added: new sections, each with an "Updated" note, in five articles by Mohd Elfie Nieshaem Juferi: Wood Chopped Down (David Wood's 2025 confession and Mark 5; "Mr." dropped throughout), Muhammad and the Lies About Him, Persecution of Muslims by Christians, Some Thoughts on Muslims Converting to Christianity, and A Vision of the Future Without Islam. Sources: ChurchLeaders, the ESV, and chapters by J. Dudley Woodberry, Abdul Rashied Omar, and Wilbert R. Shenk with Alvin C. Dueck in Peace-Building by, between, and beyond Muslims and Evangelical Christians (Lexington, 2009).
* Fixed: a stray byte in an old article no longer stops the text comparison used by Site Setup.

= 3.0.152 =
* Fixed: a site that already ran 3.0.150 now has its earlier section on David Wood's talk replaced by the version with the Tafsir al-Jalalayn quoted (3.0.151), not left with the first wording. An insert in `article-fixes.json` can name the earlier marker it supersedes.

= 3.0.151 =
* Changed: the reply to David Wood's talk "The Quran's Biggest Blunder" quotes the Tafsir al-Jalalayn itself on 18:83 ("whose name was Alexander; he was not a prophet") and 18:90 (the people of the east and their burrows), checked against its text.

= 3.0.150 =
* Added: a section in "Of the Sun Setting in Murky Water" answers David Wood's talk "The Quran's Biggest Blunder: Dhul-Qarnayn" (Apologetics Roadshow, 24 September 2026; linked, nofollow) problem by problem, from Ibn Kathir's Tafsir and Mufti Muhammad Shafi's Ma'ariful Qur'an.

= 3.0.149 =
* Changed: every note citing David Wood's live stream "Farid Responds to the Quran's Alexander the Great Blunder" now links the stream on YouTube (rel="nofollow noopener") and names the channel, Apologetics Roadshow, and the date it was streamed, 29 November 2026.

= 3.0.148 =
* Changed: no AdSense auto ad ("Discover more") and no Google link ad ("Find Prayer Mats") in the home page's polemics panel and list. Any element carrying `data-bismika-no-ads` is kept clear of them too.

= 3.0.147 =
* Fixed (GTmetrix, 30 November 2026): the footer logo, the search overlay logo and the editor portrait load lazily; the footer and overlay logo is a 128-pixel file (7.6 KiB, was 24 KiB at 300 pixels, shown at 64); the header logo offers a 133-pixel file at 1x and the 266-pixel file at 2x; the consent button no longer transitions its border colour, which could not be composited.

= 3.0.146 =
* Changed: the AdSense library and the funding-choices script are held back and loaded on the first scroll, wheel, touch, click, key press or mouse move (or after 20 seconds for a visitor who only reads). PageSpeed (1 December 2026) counted about 420 KiB of Google ad scripts in the first load, with most of the main-thread time and the layout shift from units inserted above the page. Ad slots and Auto ads code stay in the page and are filled when the library arrives. A script that consent has blocked is left alone. Filter `bismika_ads_delay` turns it off.

= 3.0.145 =
* Fixed (PageSpeed, 1 December 2026: mobile 45, desktop 68): the AVIF source of each picture offered only the full-size file, so cards of 380 pixels downloaded 1,880-pixel images (533 KiB wasted); every size made in the background now gets an AVIF copy. Long browser caching for images, fonts, stylesheets and scripts (the report showed 4 hours). The three Montserrat faces are preloaded. consent.js is deferred, no longer blocking the first paint. Small block stylesheets print inline. Smaller WebP and AVIF copies. Auto ads placed straight inside a list get the role of a list item. Site Setup version 111.

= 3.0.144 =
* Changed: four of the 3.0.143 addresses are clearer: "allegations-about-muhammad", "i-am-what-i-am-reply" (the plain "i-am-what-i-am" could be taken for the article it answers), "disparaging-depictions" and "kantian-philosophy-islam". Each earlier address redirects.

= 3.0.143 =
* Changed: 170 article addresses shortened under the shorter-addresses rule. A leading "a", "an" or "the" is dropped ("a-vision-of-the-future" is "vision-of-the-future"), a few-word keyword address replaces anything over 35 characters, and a slug that still needs it loses the articles inside it. Every earlier address, including the original long ones, redirects to the new one through Rank Math.

= 3.0.142 =
* Changed: "How the New Testament Became Scripture" quotes Dibelius and Conzelmann's *The Pastoral Epistles* (p. 39) as quoted in an open-access article in *Diligentia*.

= 3.0.141 =
* Fixed: "/did-mustafa-kemal-ataturk-hate-islam/comment-page-1" and the same address of four other renamed articles ended in a 404. Each earlier address now redirects with its comment pages, held by Rank Math, and any other "/slug/comment-page-N" goes to its article.

= 3.0.140 =
* Changed: "How the New Testament Became Scripture" quotes Dan Batovici's review of Gregory and Tuckett's *The Reception of the New Testament in the Apostolic Fathers* on the method for deciding that an Apostolic Father used a New Testament writing.

= 3.0.139 =
* Changed: "How the New Testament Became Scripture" quotes Donatella Tronca's review of Nongbri's *God's Library*, Peter M. Head's review of Hahneman's *The Muratorian Fragment*, and the *Journal of Biblical and Theological Studies* review of Frey's commentary.

= 3.0.138 =
* Fixed: al-Nihawandi's death year in "The Qira'at of the Qur'an" reads "337–340 AH", since the sources give 337 and 340 (and 339).

= 3.0.137 =
* Fixed: al-Tha'alibi's death year reads 875 AH (was 876) in "Story of the Cranes", and al-Nihawandi's reads 337 AH (was 332) in "The Qira'at of the Qur'an".

= 3.0.136 =
* Fixed: 21 bare death years in the older articles are marked: Hijri for the classical scholars ("al-Tabari (d. 310 AH)", "Ibn Sa'd (d. 230 AH)", "Ibn al-Qayyim (d. 751 AH)") and CE for al-Kindi.

= 3.0.135 =
* Fixed: 24 bare ancient years in older articles that name a Gregorian event ("Council of Nicaea in 325 CE", "the Syro-Ephraimite war of 734 BCE", "Jerusalem in 638 CE") carry CE or BCE.

= 3.0.134 =
* Fixed: bare ancient years in the site's own articles carry CE ("Council of Nicaea in 325 CE", "Ibn Ishaq (d. 767 CE)", "about 200 CE"), in the stored articles, the revisions and, through 55 `link-wording.json` entries, the live copies. Years of the Seleucid era and years already followed by BCE are left alone; guest articles are not touched.

= 3.0.133 =
* Fixed: "2026 CE" and any other modern year with CE is now plain in the footnotes as well as the text of every article. New Site Setup step `modern_years`.

= 3.0.132 =
* Fixed: ancient years in "How the New Testament Became Scripture" carry CE (367 CE, 180 CE, 200 CE, 393 CE, 397 CE); modern years stay plain.

= 3.0.131 =
* Changed: "How the New Testament Became Scripture" quotes Alison Salvesen's review of Barton's *A History of the Bible* for his position that the councils did not decide the canon.

= 3.0.130 =
* Fixed: "CE" removed from modern years ("November 2026 CE" is now "November 2026") in the three Wood-stream articles, the Alexander the Great citations and "Setting in Murky Water". CE and BCE are kept only where the context needs them.

= 3.0.129 =
* Changed: "How the New Testament Became Scripture" quotes Rothschild (publisher's sample of *The Muratorian Fragment*), Brown (abridged *Introduction*, on the Pastoral Letters), Metzger (Ignatius and the Didache), Kruger (*Canon Revisited*, chapter 4), Hurtado (open-access paper on early manuscripts) and Knust and Wasserman (their conclusions, as quoted in a published review).

= 3.0.128 =
* Changed: "How the New Testament Became Scripture" quotes Parker (*The Living Text of the Gospels*, pp. 3-4, 197, 211), Ehrman (*Forgery and Counterforgery* on 2 Peter) and Gallagher and Meade (*The Biblical Canon Lists*, Introduction). The statement that Ehrman dates 2 Peter to about 120 is removed: the book gives no such date.

= 3.0.127 =
* Changed: on phones the footer's logo sits above the site name and tagline, all on the left edge, with the social links below; the tagline keeps its 15px on one line down to 320px.

= 3.0.126 =
* Added: "Did Muhammad Wear Women's Clothes? The Hadith of the Blanket" (/muhammad-cross-dressing/), "The Womb and al-Samad: Two Texts the Missionaries Mock" (/rahim-and-samad/) and "Cousin Marriage in Islam and the Bible" (/cousin-marriage/), each with notes and a featured photograph.
* Changed: years in the Dhul-Qarnayn and borrowing sections carry CE.

= 3.0.125 =
* Changed: Wikipedia preview cards in the site's colours and type, with a rule at the top, a tinted header, the text in the serif and the full-article link as a button.
* Fixed: the scheme's colours, the radius and the header spacing now reach the cards; one shadow in place of two.

= 3.0.124 =
* Added: the section "The cave, the fish and the birds of clay" in "Shared Source, Corrected Testimony" (/bible-borrowing-theory-quran-revisited/), through Site Setup step `article_fixes`.

= 3.0.123 =
* Added: five sections in "Of the Sun Setting in Murky Water" (/setting-in-murky-water/) on Dhul-Qarnayn and the Syriac legend of Alexander, and one paragraph in "Where Does the Sun Go?", through Site Setup step `article_fixes`.

= 3.0.122 =
* Changed: the whole site scanned for concessive framing (397 articles); fifteen passages that granted a critic's point rewritten, among them "That's a valid point" (eloquence of the Qur'an), "While we concede that…" (the monkeys report), "It is true that many Muslim scholars claim…" (the myth of moderate Islam), "It cannot be denied that…" (Islam spread by the sword) and "Whilst it is true that… he has gathered a large following" (Ali Sina). Texts by named authors quoted in full (al Faruqi, Edward Said) are left as they wrote them.

= 3.0.121 =
* Changed: concessive wording removed, the owner's hard rule: Muhammad in the Bible (the paragraph marking Muslim readings as weak, the periklytos and mahmadim remarks, "more contested"), Abrogation and Allah and Yahweh ("whatever one thinks"), Did Muhammad Have Slaves? ("remained an evil"), Haman in the Qur'an and the Fatherhood of God ("it is true that"), Mariyah al-Qibtiyyah ("even if every detail were granted").

= 3.0.120 =
* Changed: quotations checked against the published texts and corrected: Clement of Alexandria ("tell an untruth"), John Chrysostom on deception (his own words, "stratagem"), Nostra Aetate 3 and Lumen Gentium 16 as the Vatican prints them, the Birmingham radiocarbon result (95.4 per cent); Arafat's article given its volume. Confirmed: Lumen Gentium 62, Catechism 971, John Paul II at Casablanca, Gurry, Sadeghi and Goudarzi, Kohlberg, Bergstrasser, Powers, and the Herald case dates.

= 3.0.119 =
* Changed: across the site, the library or hadith site a source was read on is linked, never named; "via sunnah.com", "at Quran.com" and "Hadith numbers follow sunnah.com" are gone, the cited words carrying the link instead (Site Setup step `source_names`, article text and footnotes).
* Changed: the eleven new articles link each checked Arabic source to its page and each hadith number to its place in the collection; Talut's tribe stated as the cited edition of Ibn Kathir gives it.

= 3.0.118 =
* Changed: the eleven articles added from 3.0.106 cite their Arabic sources by volume and page as shamela.ws prints them (Ibn al-Jazari, Ibn Mujahid, al-Dani, al-Suyuti, al-Zarkashi, Ibn Salamah, al-Razi, Ibn Qudamah, Ibn Sa'd, Ibn Qayyim, Ibn 'Ashur, al-Nawawi, Ibn al-Kalbi, al-Khatib). Corrected: al-Suyuti lists twenty-one abrogated verses, not twenty; Hubal's origin as Ibn Hisham and Ibn al-Kalbi each give it; the maxim on freedom is the jurists', with Ibn 'Ashur's own wording beside it; Ahmad's saying on the maghazi cited from al-Khatib. Copies already on the site are updated by revision batch 19.

= 3.0.117 =
* Added: "Did Muhammad Have Slaves?" (/muhammad-and-slavery/, 17 Sep 2027), "Did Muhammad Kill Anyone?" (/did-muhammad-kill/, 15 Oct 2027) and "Does Allah Forgive All Sins?" (/allah-forgives-all-sins/, 12 Nov 2027), each over 2,500 words with notes and a featured photograph, scheduled.

= 3.0.116 =
* Added: "Who Is Saul in the Qur'an?" (/talut-and-saul/, 14 May 2027), "Abrogation in the Qur'an" (/abrogation/, 11 June), "Violent Verses in the Qur'an?" (/violent-verses-quran/, 16 July) and "Is Allah the Same God as Yahweh?" (/allah-and-yahweh/, 13 August), each over 2,500 words with notes and a featured photograph, scheduled.
= 3.0.115 =
* Changed: "How the New Testament Became Scripture" quotes Gurry (*New Testament Studies* 2016, the estimate behind the chapter cited), van Putten (*BSOAS* 2019, open access), Nongbri (*JSNT* 2019 and a 2015 guest post) and the published opening of Brakke's 1994 article.

= 3.0.114 =
* Changed: "How the New Testament Became Scripture" quotes Deissmann (*Light from the Ancient East*, 1927, p. 72), Origen (*Against Celsus* 1.62, Crombie's translation) and Athanasius (Festal Letter 39, sections 5 and 6), from public-domain texts. Note 9 now cites Crombie's translation, which is the one quoted.

= 3.0.113 =
* Changed: "How the New Testament Became Scripture" now quotes Jerome's statement on the Epistle to the Hebrews and the Apocalypse (Letter 129 to Dardanus, section 3). The quotation is B. F. Westcott's own sentence from *A General Survey of the History of the Canon of the New Testament*, 5th edition (1881), p. 452, followed by the Latin of the letter as Westcott prints it in his note 2. No English translation of Letter 129 could be quoted: the standard Nicene and Post-Nicene Fathers volume only summarises it.

= 3.0.112 =
* Fixed: "How the New Testament Became Scripture" on the site was the first version inserted, shorter than the article in the theme, because Site Setup never replaces an article that exists. A revision now replaces it with the full text: six sections it lacked, and 44 notes.
* Changed: every primary source the article cites is quoted in full in a blockquote after the paragraph that cites it: the ESV for each Bible passage (linked to the verse), the Qur'an in Arabic with Yusuf Ali, Bukhārī 4986, 4987 and 4990 in Arabic and English, Eusebius, *Ecclesiastical History* 3.25 and 3.39.4 (McGiffert) and 1 Clement 47 and 63 (Keith). The Kenyon, Interpreter's Dictionary and Metzger quotations move from the running text into blockquotes. The Clement quotations in the text follow the translation now quoted.
* Fixed: the article's photograph is attached when Site Setup runs, so the home page card shows it in place of the site seal.

= 3.0.111 =
* Fixed: a printed article (or a PDF saved from the print dialog) showed a grey box with a small arrow over the foot of every page, covering the last lines and the figure captions. It was Google's anchor ad, which sits fixed at the bottom of the window and so repeats on every printed page. The print stylesheet now leaves out Google's ad containers and chat-widget frames.

= 3.0.110 =
* Changed: the Aḥad article no longer says "We therefore let the dictionaries the Arabs wrote speak", a sentence of narration added in 3.0.79 that the no-commentary rule does not allow.

= 3.0.109 =
* Added: "How Many Versions of the Qur'an Are There?" (/versions-of-the-quran/, 12 Feb 2027), "Contradictions in the Qur'an?" (/quran-contradictions/, 12 Mar 2027) and "Is Muhammad in the Bible?" (/muhammad-in-the-bible/, 16 Apr 2027), each over 2,500 words with notes and a featured photograph, scheduled.

= 3.0.108 =
* Added: featured photographs (Pexels) for the three articles that had none; every published, scheduled and draft article now has one, a fixed rule recorded in SSOT.

= 3.0.107 =
* Added: Site Setup step `schedule` (inc/data/schedule.json) redates articles once each: a past date keeps an article published, a date ahead schedules it.
* Changed: the ten articles added in November are dated a week apart, 18 September to 20 November 2026, and stay live; "What Is Taqiyya?" is scheduled for 15 January 2027.

= 3.0.106 =
* Added: "What Is Taqiyya? The Doctrine, the Sources and the Myth" (/taqiyya/), 2,600 words, 26 notes: Qur'an 3:28 and 16:106 in Ibn Kathir (checked on shamela.ws), 'Ammar ibn Yasir, the three cases hadith, Imami taqiyya, and deception in the Bible and the Church Fathers.
* Added: glossary entries Mohammedan, Dhimmi and Taqiyya.
* Fixed: a new article marked as a draft was published if it carried a date; it now stays a draft.
* Changed: "The Death of Muhammad" focus keyword, SEO title and description aimed at "how did Muhammad die".

= 3.0.105 =
* Changed: "Does the Qur'an Say About Mary in the Trinity?" (/mary-in-the-trinity/) rewritten, 3,100 words with an Abstract and 30 notes: Qur'an 4:171, 5:73, 5:75 and 5:116 read together; the Sub tuum praesidium, the Collyridians, Theotokos, the Hail Mary, the Salve Regina, Liguori and Lumen Gentium 62; latria and hyperdulia weighed against Qur'an 35:13-14.

= 3.0.104 =
* Changed: the 173 article and page addresses lengthened in 3.0.76 are short again, mostly their archive slugs (/mary-in-the-trinity/, /marriage-of-aisha/, /contact/); a few vague or misspelt ones get a short keyword slug instead. Each long address is kept as an old slug, so Rank Math holds its 301; links inside articles are rewritten.
* Fixed: `article_fixes`, the editors' picks and the archive-address redirects find an article by any slug it has had.

= 3.0.103 =
* Added: sections answering Sam Shamoun's claims on the PBD Podcast (episode 684) in "The Young Marriage of Aisha", "Jizya in Islam" and "'Virgins of Paradise' in Christianity", and "In his own words" in the preamble to his index; the podcast linked with rel="nofollow noopener", each citation at its timestamp.

= 3.0.102 =
* Performance: the theme's stylesheets for a page are joined into one cached file in uploads/bismika-cache/ (about ten blocking requests become one; 16.5 KB compressed on the home page); EB Garamond regular and semibold are preloaded; pictures wider than 650 pixels get 600, 900 and 1,200-pixel copies, made a few each minute, so cards no longer download 1,400-pixel files.
* Fixed: every Site Setup entry adds new articles and picture copies, so the new draft is added on every site.

= 3.0.101 =
* Added (draft, not published): "How the New Testament Became Scripture: What Christian Scholars Record", the Johnny Bravo series rebuilt as one argument with current scholarship, 3,535 words and 44 notes, no author.

= 3.0.100 =
* Security: the live copy of the plugin "Convert Rank Math FAQ to Accordion" had an obfuscated loader appended to its script, which pulled code from latoem.biz. The theme removes the plugin's script and stylesheets and shows the Rank Math FAQ as an accordion with its own (inc/faq-accordion.php, no jQuery). The security scan now reads scripts in plugins and themes for such loaders.
* Performance: the first cover image of a page loads at once and first (it was lazy, LCP 11.4 s); the masthead logo is a 266-pixel copy with its size given; the book cover has its size.
* Security headers: HSTS on HTTPS, Cross-Origin-Opener-Policy, and object-src 'none' and base-uri 'self' in the Content-Security-Policy.
= 3.0.99 =
* Changed: sentences in which the writer comments on the text itself ("neither do we", "we leave them aside", "we do not claim that", "honesty requires us to say") are removed from the Sam Shamoun preamble and the article on Haman in the Qur'an; caveats the evidence needs are kept as statements of fact. Site Setup version 70 makes the change on the live article.

= 3.0.98 =
* Changed: every honorific for God becomes a ligature, the four (﷾ ﷿ ﷻ ﵎) taken in turn where the original names no formula; bracketed ligatures such as "(ﷺ)" lose their brackets, and spelled-out blessings in brackets become ﷺ. Site Setup converts the archive.
* Changed: links to other Bible sites (Blue Letter Bible, Bible Gateway, gospelcom, esv.org) now go to the verse itself on the primary Bible reference, each destination checked; the visible words "at ESV.org" are gone from the Further reading entries. New Site Setup step bible_links (inc/data/bible-links.json), applied to the text and the notes.

= 3.0.97 =
* Fixed: ten articles that lacked an Abstract get one; excerpts over 150 characters are shortened; "al Faruqi on Christian Ethics" and "Muslims Are Not Leaving Islam" gain a referenced section each to pass 2,500 words. New Site Setup step article_fixes (inc/data/article-fixes.json) adds only what is missing and renumbers the notes.
* Added: a preamble above the Sam Shamoun response index, "Who is Sam Shamoun?", drawn from In re Marriage of Gabriel, 2020 IL App (1st) 182710 and 191840, with the two opinions hosted in assets/documents/court/.

= 3.0.96 =
* Changed: the Related line inside the text is now a card: the article's picture, its subject, the title, its summary and "Read the response", under a gold rule; the whole card is the link.
* Changed: at most eight tags show under an article, the most used of them in alphabetical order (Theme Options, Articles, After the article). Articles keep all their tags.

= 3.0.95 =
* Added: "Share this response" at the end of each article, above the tags, with the header's links and menu (Theme Options, Articles, After the article).
* Added: a "Related" line inside the text: one article sharing the most tags (else the same subject), after paragraph 6 by default, only between two plain paragraphs and never beside a verse, hadith, quotation or in-article ad. Switch and paragraph in Theme Options.

= 3.0.94 =
* Changed: three notice lines (403, 404, 500) on David Wood's 2025 confession to sex with two underage girls when he was eighteen, set against his calling the Prophet a paedophile. Source: ChurchLeaders, 20 November 2025, reporting his Apologetics Roadshow episode of 9 November 2025.

= 3.0.93 =
* Changed: the level, references, views and video reply pills under the article header are now a facts line set as the metadata bar's last row: small capitals, gold diamonds between, a three-step meter beside the level, the reference count linking to the notes.
* Added: Telegram joins the share row, and a "More" button opens a menu with twelve networks from the owner's icon pack (X, Facebook, WhatsApp, Telegram, LinkedIn, Reddit, Bluesky, Threads, Pinterest, Tumblr, LINE, email), print, and the phone's own share sheet. Theme Options, Articles, Reading, "Share networks" switches each network.
* Fixed: theme parts placed in the header by shortcode no longer sit inside empty paragraphs that opened gaps around them.

= 3.0.92 =
* Changed: every notice page (400, 401, 403, 404, 500, 502, 503 and the database outage) now rotates 21 lines, 130 of them new, so a reader who meets the same error twice rarely sees the same line. More of them name the Islamophobes the site answers: David Wood, Robert Spencer, Pamela Geller, Sam Shamoun, Jochen Katz, Ali Sina, Walid Shoebat, Ergun Caner and Robert Morey.
* Docs: the 22 November note "plain wording, no jokes about named people or doctrines" is void; the editor's ruling (ssot.md, section 11) is to expose and shame the named Islamophobes wherever theme text allows.

= 3.0.91 =
* Restored: the rotating lines on the error and maintenance pages (404, 500, 502, 503, 400, 401, 403 and the database outage), aimed at Christian doctrine, Paul and the polemicists the site answers. An audit on 22 November had replaced them with plain wording against the editor's instruction. Two new 404 lines, on Jay Smith and Dan Gibson. Theme Options wording still holding the plain text reads as the sharper default; wording the editor wrote is kept.

= 3.0.90 =
* Fixed: "Hide ads on this post" removed only the theme's own slots; Auto ads from the script Site Kit prints kept appearing. The theme now blocks Site Kit's AdSense script on that post (googlesitekit_adsense_tag_blocked), and the Ads box shows in the post editor whenever Site Kit runs AdSense, even with the theme's slots off.

= 3.0.89 =
* Added: Theme Options, Ads, Auto ads, "Fit Auto ads to the theme" (on by default). Units AdSense Auto ads place themselves take the column width, a hairline frame and the Advertisement label; a unit placed after the footer gets a band of its own under a gold rule; units Google cannot fill give their space back; an anchor ad keeps the footer clear. Google's placement, sizes and ad code are untouched.

= 3.0.88 =
* Added: a summary under the title for the 147 articles that had none. Site Setup step ledes writes it into the excerpt (journaled); an excerpt already written is kept.
* Changed: three titles gain a subtitle (the Islamic Dilemma, the Donner and the Yasir Qadhi reviews), and a title whose first part ends in an exclamation mark sets the rest as its subtitle, as a question mark already did.

= 3.0.87 =
* Fixed: featured images whose Media Library caption was only a credit ("Photo by … on Pixabay") showed the credit alone. A written caption now comes before the credit: all 367 featured images carry words.
* Fixed: pictures in older articles showed no caption when they sat in a centred block, a paragraph with its own alignment, a bare figure, a list, or floated beside the text. They now take a figure and a caption: the words set under the picture where the article has them, otherwise a written caption (191 written for pictures in articles, in inc/data/captions.json).

= 3.0.86 =
* Fixed: sections added to articles ("What the classical lexicons say about fitrah" and others) appeared twice, for the same reason as the update notes in 3.0.84. Site Setup's note_dupes step removes the second copy (journaled), and link_wording now recognises an added passage even where links, line breaks or the honorific differ, so it is not added again.
* Fixed: the step that publishes new articles stopped with "Call to undefined function bismika_opt_further_html()" when it ran on its own.

= 3.0.85 =
* Changed: the third difficulty level is called Technical, in place of "Academic / Technical". A site that already created the old term has it renamed, with its articles, so no second term appears.

= 3.0.84 =
* Fixed: the article header printed [bismika_meta part="updated"], [bismika_meta part="facts"] and [bismika_meta part="pills"] as text; shortcodes inside the header pattern now run, so the Updated date, the difficulty, views and references pills and the verse and critic pills show.
* Fixed: "Updated" notes appeared two or more times at the top of an article. Site Setup's link_wording step added them again on every upgrade; it now adds each once, and a new step, note_dupes, removes the repeats already stored (journaled). Pages also show a repeated note only once.

= 3.0.83 =
* Added: a difficulty level for all 381 published articles: 103 Introductory, 183 Intermediate, 95 Technical. It is a first pass: each article is scored on length, number of notes, Arabic, Hebrew and Greek text and technical vocabulary, and about forty are set by hand (the lexicon and manuscript studies are Technical; the basics of Islam are Introductory). An article that already has a level keeps it. Change any of them in the post editor under Difficulty levels.

= 3.0.82 =
* Added: the article header keeps Category, Written by, Published and Reading time, and gains: **Updated**, shown only when the article was last edited more than 24 hours after it was published; a **difficulty badge** (taxonomy difficulty_level: Introductory, Intermediate, Technical) linking to /level/ archives; a **view count** (post_views_count), counted from the browser through a REST route so cached pages still count and bots do not, shown as 1.2K views once an article has 100; a **[X] References** link to #footnotes (or #references) counting the article's footnotes, or the references_count field when it has none; a **Video Reply** badge from the video_reply_url field; and **verse** and **critic** pills (taxonomies scripture_verse and critic_addressed, archives at /verse/ and /critic/) under the byline.

= 3.0.81 =
* Added: a Documents page, an index of the site's five PDF files with each one's author, length, size and a link to its article, built by the new [bismika_documents] shortcode from inc/data/documents.json. It is linked in the footer after the Sitemap. A file is listed only when it is in uploads.

= 3.0.80 =
* Changed: seven more articles gain a section that quotes the classical Arabic dictionaries in full, footnoted to Hawramani's Arabic Lexicon: fiṭrah, "cutting" the prayer (al-Nawawī and al-Ṭībī through al-Fattinī), al-Raḥmān and rummān, Malik, the name Allāh, hilāl, and tuqāt and taqiyyah in "Whaling a Taqiya".
* Changed: new titles for four articles: "Allah Is Aḥad", "We Are Making It Vast", "When Allah Blesses the Prophet (P)" and "The Merciful and the Pomegranate", each with a subtitle and a matching search title.
* Changed: every article updated with new material today opens with a dated note saying so.
* Changed: the verses of al-Aʿshā and ʿAntarah in the article on ṣallā are given as Arabic text above their original images.
* Changed: the al-Zuṭṭ article links the paper "The al-Zuṭṭ Ḥadīth, the Night of the Jinn and the Manufacture of Innuendo".
* Changed: the five PDF files have descriptive names (for example who-is-jesus-did-he-die-for-the-sins-of-mankind.pdf). Links are updated and the old addresses redirect.

= 3.0.79 =
* Changed: three articles whose argument turns on an Arabic word now quote the classical dictionaries in full, in Arabic with an English translation, each footnoted to its entry in Hawramani's Arabic Lexicon. "What Does Mūsiʿūn Mean in Qur'an 51:47?" quotes Ibn Fāris, al-Rāghib, al-Jawharī, Ibn Sīda and Ibn Manẓūr, who read the verse as God making a vastness between heaven and earth. "Aḥad in Sura al-Ikhlāṣ" quotes Ibn Manẓūr, al-Rāghib, Abū Ḥayyān and Lane: aḥad as a description is said of God alone. "What Does 'Peace Be Upon Him' Mean?" quotes Abū ʿUbayd (d. 838), al-Jawharī, Ibn Fāris and Ibn Manẓūr: ṣalāh from God is mercy.

= 3.0.78 =
* Changed: the 138 articles with their own Rank Math search title now use the article title, or its main title where the whole is longer than 60 characters, in place of the earlier keyword titles ("Honest", "Clear", "Powerful" and the like). A search title you edited on the site is kept and listed.
* Changed: the gospel/Gospel rule now covers guest authors' articles too (248 places): lowercase for the four gospels and other gospel texts, capital only for the Gospel given to Jesus. Quotations and book titles are untouched.
* Changed: "Whaling a Taqiya" quotes al-Bukhārī's own text, from the Sulṭāniyyah edition: the opening of Kitāb al-Ikrāh, where he calls the concession of Qur'an 3:28 taqiyyah and records al-Ḥasan's saying; and the chapter heading in Kitāb al-Adab with Abū al-Dardāʾ's saying, which al-Bukhārī gives with his weaker form "it is mentioned from". Hadith 6131, which follows that heading, is quoted in full.
* Changed: "The Prophet Muhammad's Miracles" writes ibn throughout (Sa`d ibn Abī Waqqās, `Umar ibn al-Khattāb and the rest); bint is unchanged.
* Changed: the nine site pages with short addresses (About, Contact, Privacy Policy, Sitemap, Links, Contribute and Donate and the two reader guides) now have addresses of 30 to 60 characters. Old addresses redirect, and the theme finds each page under its new address.

= 3.0.77 =
* Fixed: the last 64 articles with damaged characters are restored, which completes the repair across the archive. Damaged names and terms are restored (Abū Lahab, Sa'īd ibn Abī 'Urubah, al-Shawkānī, Ibn Qutaybah, the 'ayn in 'Urwah, 'Uthmān and 'Umar). The Arabic, Aramaic, German and French are rebuilt where whole letters had gone: Qur'an 27:18–19 in "Talking Ants", Daniel 7:11, the letter names in Grohmann's papyrus study, Nöldeke and Fleischer. Dashes, quotation marks and ranges are put back (45–55, 1857–1936), and the logic symbols in "On the Qur'an, Logic and the FTMecca" (→ and ≡). The question marks that remain in the archive are real questions.

= 3.0.76 =
* Changed: every article's address (slug) is now between 30 and 60 characters. 168 short addresses such as /zionism/ and /ahadun/ become descriptive ones built from the title's keywords (/zionism-ideology-origins-and-impact-in-palestine/, /ahad-in-surah-al-ikhlas-is-the-word-misused/), and the one longer than 60 is shortened. The old addresses redirect to the new ones, and links inside the articles are rewritten.
* Fixed: Site Setup finds an article whose address was changed under any earlier address, so later steps never miss it or add it twice.

= 3.0.75 =
* Removed: one article, deleted permanently with its comments and its picture, at the editor's request. Links to it in other articles are taken out. Site Setup does not record this for Undo.

= 3.0.74 =
* Fixed: every damaged character in "The Orientalists and the Hanifs" (Ismā'īl, Ibrāhīm, 'Īsā, Dāwūd, hunafā', āyah and the dashes), "The Qur'anic Etymologies of 'Nazarene' and 'Gospel'" ('Īsā, 60 times) and "The Furqan & the Warner". In the last, the damage had swallowed whole letters, so the transliterations are rebuilt from the texts they quote: Qur'an 25:1, 8:29, 76:7 and 67:17, Sunan Abī Dāwūd 3290 and al-Bukhārī's Kitāb ar-Riqāq.

= 3.0.73 =
* Changed: the 280 published articles that had no subtitle now have one, written from each article's own content. In 249 the title stays and the subtitle follows it after a colon or a question mark. In 31 the old title reads better as the subtitle, or needed rewording, and the article has a new main title (for example "Burned for Denying the Trinity: Michael Servetus and "On the Errors of the Trinity""). Spelling slips in three titles are corrected (Ottoman, Allegiance, Mother-in-Law). A title you edited yourself is left alone and listed.

= 3.0.72 =
* Changed: "Whaling a Taqiya" is now "Whaling a Taqiya: What Ibn Kathīr Says About Qur'an 3:28 and 2:256". It quotes Ibn Kathīr's Arabic original on 3:28, 16:106 and 2:256 beside the abridged translation, al-Ṭabarī on 3:28 and 2:256, the story of ʿAmmār ibn Yāsir, al-Bukhārī 6094 and 33 and Muslim 2607 on truthfulness, the Qur'an in Arabic with Yusuf Ali throughout, and 1 Corinthians 9:19–22 and 10:33 in full. It has 15 footnotes and opens with the greeting.
* Changed: "Surāqah ibn Mālik" in "The Prophet Muhammad's Miracles".

= 3.0.71 =
* Changed: 176 article titles set in title case (articles, conjunctions and short prepositions lowercase; everything else capitalised).
* Changed: 403 section headings set in sentence case. Names, places, books and terms such as the Battle of the Camel, the Black Stone and the Standard Model keep their capitals.
* Changed: in your own articles, "gospel" is lowercase where it means one of the four gospels or another gospel text, and "Gospel" keeps its capital where it means the Gospel (Injil) given to Jesus. Quotations, book titles and guest authors' texts are untouched.
* Changed: a title of the form "Question? Subtitle" now splits into title and subtitle the same way "Title: Subtitle" does, so "Did al-Zuṭṭ Ride Muhammad?" shows "A Critical Philological Reassessment of a Modern Anti-Islam Polemic" as its subtitle.
* Changed: the greeting that opens "The Straight Path" reads "As-salāmu ʿalā man ittabaʿa al-hudā" with its diacritics, in roman type. The same greeting now opens 17 more of your replies to named missionaries or missionary pieces (Sam Shamoun, Jochen Katz, Answering Islam, Robert Morey, Denis Giron, Pope Benedict XVI and others).
* Fixed: every damaged character in "Camel Milk and Urine Hadiths" and "The Case of Jerusalem: The Holy City", including the names, the dashes and the quotation marks.

= 3.0.70 =
* Fixed: the caption under the picture in the al-Zutt article was an italic paragraph set apart from the picture. It is now the picture's own caption, styled as a numbered figure, and reworded without "rather than".
* Fixed: in "The Prophet Muhammad's Miracles" every damaged name is restored (Surāqah bin Mālik, Sa`d bin Abī Waqqās, Ruwayfi` bin Thābit, Zaynab bint Jahsh and others), including three that the earlier repair map had made wrong: Qatādah, Mālik and al-Yamāmah.

= 3.0.69 =
* Fixed: 71 more damaged words in the archive, where a character outside plain ASCII had become "?": "Qur'?n" (161 times) and "Qur'?nic", "Qur'?" run into the next word, "All?" before a word, "vis-?-vis", three possessives, and dashes between two words.

= 3.0.68 =
* Changed: in "The Qur'an: A Work of Multiple Hands?", three sentences that each opened "The Qur'an condemns and prohibits" are joined; the facts are the same.
* Changed: the abstract of the article on Zionism ends "raising legal and moral questions that remain open" in place of a three-adjective list.

= 3.0.67 =
* Changed: al-Jurjani's examples of kinayah in the death of Muhammad article, and the witnesses to the Prophet's truthfulness in the reply to Shamoun, no longer repeat one sentence frame three times. The examples and the witnesses are unchanged.

= 3.0.66 =
* Changed: numbers from one to nine are spelled out in the prose of the rewritten articles. Dates, verse references, Hijri years, statistics in millions and ranges that reach ten or more keep their figures.
* Changed: the death of Muhammad article states once that watin and abhar are separate words, where it had said "2 words" five times.
* Changed: 23 sentences built as "not X but Y" are rewritten to state the claim directly, in eleven articles.
* Removed: sentences that granted the opponent's frame, in the articles on Deuteronomy 21:10-14 and the Pew data.
* Changed: the draft Op-Ed answering "Before you convert to Islam" is rewritten in the editorial we, with the purpose stated at the start, the list's own terms in quotation marks and a closing verdict.

= 3.0.65 =
* Changed: the death of Muhammad article no longer says that Ibn al-Athir and Ibn Hajar do not call the hadith kinayah and that "the reading is ours". Only that sentence is removed; the rest of the article, edits included, is left as it is.

= 3.0.64 =
* Added (draft): Op-Ed "'Before You Convert to Islam': A Viral List of Rules Set Against the Qur'an and Sunnah", answering the list's points on food, dogs, fasting, circumcision, tattoos, sexuality, women, marriage and apostasy, with 39 sources quoted in full. It arrives as a draft for review.

= 3.0.63 =
* Changed: where a note cites a run of parallel hadith (for example al-Bukhari, nos. 3636-3638 and 4864-4868), every report in it is now quoted in full, in Arabic and English: 119 hadith across the three recovered pages, up from 83.

= 3.0.62 =
* Changed: "Some Thoughts on the Disparaging Depictions of the Noble Prophets of God (P) in the Bible", "The Prophet Muhammad's Miracles" and "A Reader's Reply to Sam Shamoun" quote in blockquotes, beside the sentence that cites them, every Qur'an verse (Arabic and Yusuf Ali), hadith (chain and text in Arabic, and English) and Bible passage (ESV) their notes name.

= 3.0.61 =
* Added: three recovered pages, rewritten and referenced: "Some Thoughts on the Disparaging Depictions of the Noble Prophets of God (P) in the Bible" (47 notes), "The Prophet Muhammad's Miracles" by al-Nawawi with every report traced to its source (73 notes), and "A Reader's Reply to Sam Shamoun" on Paul (33 notes). Bible/disparaging.htm, Muhammad/an-nawawi.htm and Paul/paul-islam2.htm now 301 to them through Rank Math.

= 3.0.60 =
* Changed: the death of Muhammad article quotes in full, in Arabic and English, Bukhari 2617 (Anas and the mark of the poison), Muslim 2190a ("Allah will never give you the power"), Tirmidhi 3046 (the guards dismissed), Bukhari 5648 (the fever) and 5678 ("no disease without its cure"), and in the ESV Acts 9:3-6, Galatians 1:11-12 and 15-17, and Acts 28:3-6.

= 3.0.59 =
* Changed: the death of Muhammad article quotes in full, in blockquotes, Qur'an 7:188, 4:43 and 2:187 (Arabic and Yusuf Ali), the whole of al-Jurjani's definition of kinayah with its examples, al-Tabari's reports from Ibn 'Abbas on 4:43 with their chains, 1 Clement 5 on Paul, Eusebius 2.25.5-8 and Jerome on Paul's death.
* Fixed: Ibn 'Abbas's words were given as God "is modest and generous"; al-Tabari has "God is generous, and alludes to what He wills". Text and note 25 corrected.

= 3.0.58 =
* Fixed: the death of Muhammad rewrite had dropped quoted passages the earlier article carried: the Arabic and transliteration of Qur'an 5:3, the Arabic of the Abu Dawud and Bukhari reports and the end of the Abu Dawud report, the whole Ibn al-Athir passage on abhar, the entry in al-Qamus, Ibn al-Qayyim, the Safa hadith and Qur'an 53:3. All are back.
* Changed: sources the rewrite quoted in the running text (Qur'an 69:44-47 and 5:67, Ibn Hajar, al-Jurjani, Deuteronomy, Isaiah, Galatians, Acts, 2 Timothy, Abu Bakr's recitation) now stand in blockquotes. Batch 8 keeps the article's title.

= 3.0.57 =
* Fixed: batch 7 and Force update overwrote the article's title with the one in the batch. A record may carry `keep_title`, and both now do.

= 3.0.56 =
* Fixed: revision batches write "(P)" as typed, and the runs that applied only `revisions` never converted it, so the death of Muhammad title and text showed "(P)" instead of the ligature. `salutations` now follows `revisions` in every partial run, including Force update, and runs once on sites already at version 38.

= 3.0.55 =
* Added: Theme Options, Advanced lists revised articles the setup left alone and offers a Force update button that applies the newest revised text to them; the previous text stays in each article's revisions.

= 3.0.54 =
* Fixed: the death of Muhammad article is replaced by the rewrite (with the fuller kinayah section) on sites where batches 5 and 6 skipped it. Batch 7 carries no guard: it applies whatever the live text holds, and WordPress keeps the previous text as a revision.

= 3.0.53 =
* Fixed: Site Setup looks up new steps by the version a site was on, and versions 35 to 38 had no entry there, so the revisions step never ran on its own and the death of Muhammad rewrite never landed. The map now covers them, and the rewrite moves to batch 7, which applies wherever its new text is not yet in place.
* Fixed: the site icon (favicon) and the emblem used in search results had a white square behind them; both are now transparent, and Site Setup replaces the icon in the media library.
* Added: "The Cross and Ancient Paganism", first published 23 October 2000, rewritten with 31 notes. Published under its original date and updated today.

= 3.0.52 =
* Added: "The Creed of Islam", first published 7 July 2000 as "The Basic Faith of Islam", rewritten: the Nicene Creed and its history, monogenes, the Shema of Jesus, the shahadah, faith in all the prophets, and al Faruqi on tawhid (36 notes). Published under its original date and updated today.
= 3.0.51 =
* Added: Source card, a Group block style and the pattern "Source card" (Patterns, Bismika) for pointing readers to a primary source held in an archive: kind of document, title, author and date. Ivory ground, finial gold rule and a document glyph; the whole card is the link.

= 3.0.50 =
* Added: "Is the Comforter the Holy Spirit?", first published 8 May 2000, rewritten on the five Paraclete sayings of John with the Greek lexicons, the Sinaitic Syriac, Ibn Ishaq and the early church (51 notes), keeping and strengthening the periklytos and pronoun arguments. Published under its original date and updated today.

= 3.0.49 =
* Fixed: the death of Muhammad article still showed the older text, with missing images, where its modified time differed from what revision batch 5 expected. Batch 6 applies the rewrite wherever the older text is still in place.
* Changed: the kinayah section now adds al-Sakkaki, al-Qazwini, Ibn 'Abbas through al-Tabari, al-Zarkashi and al-Suyuti, with Qur'anic examples (68 notes).
* Fixed: the stacked "Further reading:" lines Site Setup added to related articles now show as one Further reading list of plain titles (inc/further-reading.php); new articles add a list item, never a labelled line.
* Fixed: the illustrated appendix on the poisons of Khaybar comes with batch 6; the guard ignores soft hyphens.

= 3.0.48 =
* Added: "The Preserved Authenticity of the Qur'an", first published in July 2000, rewritten with 34 notes and the evidence of the Birmingham, Tübingen, Paris and Sana'a manuscripts; published under its original date and updated today.

= 3.0.47 =
* Added: "Did The Qur'an Plagiarise the Story of Abraham and the Idols?", the 2001 article and its 2004 sequel rewritten as one study with 48 notes, published under its original date and updated today.
* Added: an article record can carry its own update date beside its publication date.

= 3.0.46 =
* Changed: 15 passages that announced another article ("Our articles ... take this further") now carry the link in the sentence itself; Site Setup updates the live copies.
* Changed: the home page's editor card is headed "From the Managing Editor".
* Fixed: in print, the column rule no longer runs through the notes or "Cite this article".

= 3.0.45 =
* Fixed: 105 addresses of the first site that other sites still link to (such as /Bible/Contra/Internal/egypt.htm) returned 404; each now redirects to the article that replaced it, through Rank Math.

= 3.0.44 =
* Changed: the sign-in screen is redrawn: the site's masthead (its seal, name and tagline on the tiled band) beside a clean form with a heading.
* Changed: the share bar draws X, Facebook and WhatsApp with the owner's Minimalist Social Icons Pack.
* Fixed: in print, the large first letter no longer jumps out of its column or over the heading; it is a plain two-line initial.
* Fixed: on the home page's Opinions card, pointing at a button no longer draws the gold rule under the title.
* Changed: "The Death of Muhammad (P)" explains kinayah with al-Jurjani's definition and Ibn Hajar's commentary on the hadith, both quoted from shamela.ws.

= 3.0.43 =
* Changed: a salutation after a name (ﷺ, ﵇, ﵁ and the others) shows at the first mention of that person in an article; repeats are left out, with their brackets. Quotations such as hadith keep every one as quoted. Headings, titles, the table of contents, the page title, the meta description and social cards carry none. A new setting chooses first mention, first mention in each section, or every mention. The text itself is unchanged.

= 3.0.42 =
* Fixed: glossary auto-linking (Theme Options, Advanced, off by default) looked for terms inside tags too, so it could write a link into an image's alt text or a tooltip and break the page. It now links terms in the text only, never inside a link, heading, code or script, and treats accented letters as part of a word.

= 3.0.41 =
* Fixed: "The Authentic Gospel of Jesus" and "The Historical Development of the Trinity" no longer have their text from a quotation onwards trapped inside a list. The filter that closes stray italics had been throwing away the end of the quotation's list.
* Changed: the Contents rail beside an article scrolls without a visible scrollbar; it still follows the reader to the current heading.

= 3.0.40 =
* Fixed: notes look the same in every article. WordPress's Footnotes block and the older "[1]" reference paragraphs now take the theme's notes markup and its single design, with the Notes heading, the back links and the preview over each number.
* Fixed: the drop cap goes on the opening paragraph or nowhere, never on the first paragraph after a later heading.
* Fixed: the closing mark follows the last words of the article, also when it ends on a list or a quotation, and stops before an Appendix, Further reading, a Bibliography or the notes.
* Fixed: pictures in a revised article that still used their old file names point at the renamed files; Site Setup runs step images once more.
* Changed: the chart in the appendix of "The Death of Muhammad (P)" is redrawn, with the claim's own timeline (one mouthful, almost 4 years with nothing to be seen, a sudden death) above the poisons' courses.

= 3.0.39 =
* Changed: "The Death of Muhammad (P)" cites corpus.quran.com for the word-by-word grammar of Qur'an 69:44-47, alongside sunnah.com and shamela.ws.

= 3.0.38 =
* Added: an article in inc/data/articles/ can carry its own publication day, so a series is scheduled instead of published by hand.
* Added: the fortnightly calendar for the next 20 articles is recorded in docs/ssot.md.

= 3.0.37 =
* Changed: "The Death of Muhammad (P)" is rewritten: Qur'an 5:67 under its own heading, one interval of almost 4 years from Khaybar to the death, Abu Dawud 4512 quoted and answered, and the Companions' reading of the poison as martyrdom set beside the historians' reading of a fever.
* Added: an appendix on the poisons the Hijaz had in the 7th century, with 7 drawn figures and a chart of how long each poison takes.

= 3.0.36 =
* Changed: the theme's articles name the Bible translation only, not the site their verse links lead to; Site Setup updates the copies already on the site.

= 3.0.35 =
* Changed: the theme's documentation is brought up to date (readme, changelog, upgrade notes, architecture notes, security notes). No code changes.

= 3.0.34 =
* Changed: the Glossary is linked in the footer after Sitemap, and left off the Sitemap page.

= 3.0.33 =
* Fixed: on wide screens a page's text starts under its title instead of at the far left of the window.
* Changed: text fills the page width on articles (with or without the contents beside them), pages, glossary terms and video notes (Theme Options, Articles, Reading).
* Changed: the Sitemap's Glossary card leads to the Glossary's own index instead of listing every term.

= 3.0.32 =
* Changed: on wide screens the article text fills the width beside the contents, up to the right edge of the page (Theme Options, Articles, Reading).

= 3.0.31 =
* Fixed: "Mariyah al-Qibtiyyah" shows its featured photograph; any article the theme wrote that is missing its picture gets it back.

= 3.0.30 =
* Changed: a new DONATE icon (a heart going into a donation box).
* Changed: the footer's site name and tagline use the masthead's Bell MT; the footer's About heading reads "About Bismika Allahuma" and its text is justified.
* Fixed: on phones, DONATE, CONTRIBUTE and CONTACT are equal icon buttons (DONATE no longer breaks into "DONAT / E"), icons no longer stay tilted after a tap, the search button is boxed like its neighbours, the breadcrumb leaves out the page title that sits right below it, and the footer's buttons and back-to-top dome share one row.
* Fixed: no wide gap after a word ending in "f" ("of  Islam"); the Bell MT files carried a kerning pair that added a quarter of an em after "f".
* Fixed: "Anti-Islam" no longer breaks at its hyphen; the footer lists split at the same point; the blue footer ends in the scalloped fringe; the back-to-top arrow shows on the dome; the site name reads "Muslim Responses to Anti-Islam Polemics" everywhere.

= 3.0.29 =
* Fixed: "The Death of Muhammad" quotes al-Firuzabadi's actual entry for al-abhar (al-Qamus al-Muhit, p. 355) in place of his entry for al-niyat. Site Setup applies it once (revisions batch 4); Undo restores the old text. Also quotes Shoemaker (2012) on the poisoning tradition.

= 3.0.28 =
* Changed: FAQ sections (the heading and its questions) are left out of the table of contents (Theme Options, Articles).

= 3.0.27 =
* Changed: the al Faruqi portrait is credited as public domain in its caption and its image data.

= 3.0.26 =
* Added: a photograph from Pexels or Pixabay, with its credit and licence, for each of the 227 articles that showed only the logo.
* Added: salutations and honorifics as their Arabic ligatures (ﷺ, ﵇, ﵍, ﵈, ﵁, ﵂, ﷾ and more), chosen by the name before them and shown as WebP pictures in the colour of the text.
* Added: eleven subject guides at /responses/, each gathering the articles on one subject under a neutral title.
* Changed: new titles for 21 articles; their addresses stay.
* Fixed: the article header shows "Updated" only when the article changed on a later day than it was published.

= 3.0.25 =
* Changed: the theme's own articles quote the English Standard Version and link every Bible reference to its verse; Site Setup updates the copies already on the site.

= 3.0.24 =
* Added: a new article, "Mariyah al-Qibtiyyah: Was She The Wife Or The Concubine Of Muhammad?", with its Bible references linked to their verses.

= 3.0.23 =
* Fixed: subject pages (/christianity/, /bible/bible-commentary/ and the rest) no longer loop between two redirects.
* Changed: subject links never use /category/; Site Setup rewrites the menu and keeps Rank Math's Strip Category Base on.

= 3.0.22 =
* Added: a new article, "Deuteronomy 21:10-14: Was The Captive Bride Law Humane?", published by Site Setup.

= 3.0.21 =
* Added: a new article, "Deuteronomy 22:28-29: Must A Raped Virgin Marry Her Rapist?", published by Site Setup.

= 3.0.20 =
* Changed: the Contact page points writers to the submission form instead of asking for .html or .txt files by email.
* Changed: the Privacy Policy says what the submission form keeps, where, and for how long.

= 3.0.19 =
* Changed: the preferred-source buttons carry Google's G instead of a star.

= 3.0.18 =
* Added: a small starred "Google" chip in each article's share bar, to add the site as a preferred source (Theme Options, General, Google preferred source).
* Fixed: the share bar's buttons are all the same size.

= 3.0.17 =
* Added: "Add as a preferred source" on Google, after each article and on the home page, in the theme's colours (Theme Options, General, Google preferred source). Google's script loads only when a reader reaches for the button.
* Changed: Trending topics fit one row; tags named in Theme Options, Homepage are left out (default: Sam Shamoun).

= 3.0.16 =
* Fixed: the four debate articles name their writer, Mohd Elfie Nieshaem Juferi.
* Added: parallax on the large pictures (Theme Options, General, Motion: strong, gentle or off).
* Changed: card excerpts are at most 150 characters with a "Read on" link, and every card shows its date.
* Changed: the home page is arranged as a story: Opinions, Polemics, Editor's Picks, The Latest, the Topic Index, Watch, Start Here, Follow.
* Changed: Editor's Picks draws from the sticky posts and the Start here articles, shuffled on each visit.
* Changed: the footer bar has DONATE, CONTRIBUTE and CONTACT, like the masthead.
* Changed: on every title with a subtitle, only the title answers the hover; the Opinions feature headline's hover is a gold rule under the title.
* Changed: "Muslims Are Not Leaving Islam" leads with a photograph instead of one of its charts.
* Fixed: on wide screens the caption under an article's own picture sat at the far left instead of under the picture.

= 3.0.15 =
* Added: on the Contribute and Donate page, readers choose to write to the editor or to submit a response as a PDF, a Word (.docx) file or a Google Docs link. Files are checked by type and content (no scripts, no macros), capped in size, kept under random names in a folder closed to the web, and downloaded by the editor from Messages.
* Added: articles print like a journal article: running head, two justified columns, numbered figures, notes, the links listed at the end and "Cite this article"; menus, buttons, ads and comments are left out.
* Changed: picture captions are set like a journal's: a numbered figure label, the caption at the picture's width, the credit in small capitals.
* Changed: notes about the writer or the source (in 32 older articles) are set as a source line under the title or an author note after the text.
* Fixed: "al Faruqi on Christian Ethics" names its writer, Mohd Elfie Nieshaem Juferi.
* Changed: the masthead's logo, title and buttons sit together as one centred group on wide screens.
* Added: a Print / Save as PDF button on articles, using the journal print layout.
* Added: a portrait of Isma'il Raji al Faruqi on his article, and captions under articles' own pictures; a featured picture can keep its subject whole and centred in every frame.
* Changed: social links in the footer and the home page's Follow buttons use the Minimalist Social Icons Pack; Theme Options, Social offers nine more networks.

= 3.0.14 =
* Added: CONTRIBUTE (green, pen) and CONTACT (blue, envelope) buttons stacked below DONATE in the masthead; side by side in the menu bar on tablets, icons beside DONATE on phones.
* Added: a rollover for all three: the button lifts, its colour deepens and its icon nudges forward (no motion for readers who ask for less).
* Added: Theme Options settings for the two buttons' links, colours and visibility.

= 3.0.13 =
* Added: a new Op-Ed, "Muslims Are Not Leaving Islam: What Pew's 2026 Data Really Say About Conversion", with four charts (one the featured image), four tables, 43 footnotes, nine tags and a Rank Math title, description and focus keywords.
* Changed: Site Setup version 14; the articles step can ship pictures used inside an article's text.

= 3.0.12 =
* Added: four new articles, each over 2,500 words with full references: "Can God Die? The Immortal God Of The Bible And The Missionary Paradox Of The Cross", "Paul, Jesus And Meat Sacrificed To Idols: Whose Ruling Stands?", "Haman In The Qur'an: A Persian Courtier In Pharaoh's Egypt?" and "Did Abraham Call God "Father"? The Fatherhood Of God In The Bible And The Qur'an". Each has a Rank Math title, description and focus keyword, and a picture of its own.
* Changed: Site Setup version 13; the articles step can ship a picture with an article.

= 3.0.11 =
* Changed: the footer's copyright line reads "© 2003–2026", the second year following the calendar.

= 3.0.10 =
* Changed: the writer's name on article cards is larger (13px); on phones it wraps instead of being cut short.

= 3.0.9 =
* Changed: the foot of every article card: a hairline opening with the gold eight-point star, the writer in navy small capitals on the left, the reading time with a clock on the right.
* Fixed: a colon inside quotation marks no longer splits a title into a subtitle.

= 3.0.8 =
* Changed: the first mention of Isma’il Raji al Faruqi in an article's text, and his tag page heading, give his years (1921–1986).

= 3.0.7 =
* Changed: the drop cap sits in a gold eight-point star; the contents box opens with a navy band in the star lattice with the scalloped dome-drum edge, and marks the current section with a gold star; a gold star sits on the rule above the notes.

= 3.0.6 =
* Added: reading column (about 760px) for articles, with the table of contents beside it on wide screens and the current section marked.
* Added: "Title: Subtitle" set as a title and a subtitle line, on articles and cards.
* Added: share links (copy link, X, Facebook, WhatsApp, email) in the article's metadata bar.
* Added: diamond drop cap; notes set as a references section, in two columns on wide screens.
* Changed: the endmark (the Bismika seal) is the site icon and favicon.

= 3.0.5 =
* Fixed: the name is shown as Isma’il Raji al Faruqi (not Isma'il Ragi A. al Faruqi, al-Faruqi or other spellings) in articles, footnotes, titles, bylines, tags, citations and SEO text.

= 3.0.4 =
* Fixed: the reader paths in "New here? Start here." follow their articles with links to the reply indexes; rows tightened.
* Fixed: "Video Replies from The Muslim Apologist" links to the YouTube channel.

= 3.0.3 =
* Security: Additional head code (Theme Options, Advanced) can be changed only by users with the unfiltered_html capability; others see it read-only.
* Security: pages send Content-Security-Policy frame-ancestors 'self', so other sites cannot frame them (clickjacking); embed views stay frameable.
* Changed: the notice-page builder's loopback request follows WordPress's https_local_ssl_verify setting instead of always skipping certificate checks.

= 3.0.2 =
* Translations (hreflang), unlisted articles, cookie consent and a private sign-in address built in; the separate plugins are detected and their settings taken over.
* Hardening for CVE-2022-3590 (pingback SSRF) and CVE-2017-14990 (sign-up activation keys).
* 35 long addresses shortened with 301s through Rank Math; Rank Math's HTML sitemap redrawn in the theme's design; a 45-term Glossary; "al Faruqi on Christian Ethics".

= 3.0.1 =
* Content seed: the site's articles, pages, subjects, tags, image records, comments and menus as JSON; Site Setup imports only what the site lacks, then removes the seed.
* Branded 404, 500, 502 and 503 pages in the theme's own design, served even when PHP or the database fails; maintenance mode; Site Health checks for the faults found in the site's error logs.
* Thirteen new articles from the old forum's discussions, published two a week from activation.
* Design drawn from the Masjid Kapitan Keling: ivory, finial gold and roof terracotta; the eight-point star, scalloped dome drum, parapet crown, portal arch and onion dome as ornament.
* Citations built in: a citation box in twenty styles, six export files, [cite] and [cite_bibliography], the Citation block, Google Scholar, JSON-LD and Open Graph academic tags, and Citation Statistics.
* Justified article text with hyphenation, set in Theme Options, Articles.
* Closing mark after the last word of each article: the Bismika seal, drawn for this site. The hand-placed tombstone images become the same mark.
* Site Setup repairs broken images, links to old addresses and dead outside sources (Internet Archive copies), with Undo.
* No shortlink in the page head; images without alt text take the Media Library description.
* Site Setup takes over from the separate plugins that did these jobs, with Undo.
* Theme analytics steps aside when Site Kit places the Google tag.
* Images: renamed by subject, sorted into subject folders, served as WebP and AVIF; about a hundred pictures of Arabic, Hebrew and Greek words become text.
* schema.org graph on every page (articles, images with credits, quotations, citations, breadcrumbs, navigation), merged into Rank Math's; head tags when Rank Math is unconnected.
* Table of contents built in (WP TOC 1.1.0), recognised by Rank Math; the [toc] in 34 older articles now works.
* Wikipedia previews built in: links to Wikipedia open a card with the article's opening; loads only on articles with such links.
* Contact form built in (spam defences without outside services; Messages kept in the admin).
* Videos section: hub, topic pages, video pages, overlay player and a Watch carousel on the home page.
* Security scan twice a day with banner, Site Health and email alerts; linked with WP Perf Shield; the malicious-plugin layers now work from a theme.
* The home page has an h1.
* New article on the "Islamic Dilemma", published at activation.

= 3.0.0 =
* Rebuilt as a block theme: templates, template parts and PHP patterns from core blocks.
* New home page, article page, archive pages, reader guides and search overlay.
* Site Setup on the first admin visit, with a report and Undo.
* Colour schemes in Theme Options and as style variations.
* Ads keep away from verses, hadith and quotations; after-article slot only on short articles.
* Theme Options rebuilt in seven tabs; 2.x settings carry over.

= 2.16.0 =
* Added: fixed AdSense slots — inside the article (after paragraph N, optional repeat), after the article, sidebar, archive/blog grids (also on infinite-scroll pages) and the homepage. Theme Options → Ads.
* Added: uses Site Kit's publisher ID and script; loads the script itself only when Site Kit does not. Honours Site Kit's "Exclude from Ads" settings.
* Added: reserved ad space to prevent layout shift; unfilled or unloadable slots collapse.
* Added: "Hide ads on this post" option in the post editor; option to hide ads from logged-in editors.

= 2.15.0 =
* Fixed: "bismika-blocks-arabic-editor was enqueued with dependencies that are not registered: bismika-main" notice; the Arabic block styles now actually load in the editor.
* Fixed: "wp-editor script should not be enqueued together with the new widgets editor" notice.
* Fixed: Customizer Additional CSS and block-editor presets (palette colours, font sizes, Buttons/Columns layout) were dropped on the front end.
* Changed: parent theme integration via theme.json and WordPress's own hooks instead of dequeuing global styles, override CSS and a forced template router.
* Changed: block CSS is output in <head> (WordPress 6.9+), editor styles load inside the editor canvas, custom blocks use block API v3.
* Changed: Appearance → Editor now opens Patterns (filter bismika_limit_site_editor to restore).

= 2.14.0 =
* Added: inc/security-headers.php -- conservative security header fallbacks (X-Content-Type-Options, Referrer-Policy, Permissions-Policy). Skipped if upstream already sets the header.
* Added: inc/footnotes.php -- [fn]...[/fn] inline footnote shortcode and [footnotes] list shortcode with back-references.
* Added: inc/blocks-editorial.php and assets/js/blocks-editorial.js -- Gutenberg block-editor integrations: bismika/footnotes block, bismika/footnote rich-text format, and core/pullquote "Bismika" style variation.
* Added: inc/glossary-linker.php -- opt-in auto-linking of glossary terms in post content. Per-post opt-out in the editor sidebar.
* Added: bismika_mywot_integrity filter so the MyWOT badge can be pinned with Subresource Integrity.
* Added: audit log line in the PHP error log when Theme Options are saved (records user and changed keys).
* Added: SECURITY.md disclosure policy and runbook for security.php alerts.
* Added: phpcs.xml.dist for WordPress coding-standards linting.

= 2.13.1 =
* Security: Fixed feed redirect canonicalization so non-feed query variables are preserved during RSS/Atom feed redirects.
* Security: Fixed multisite network-active plugin filtering so the sitewide active plugins option keeps its associative structure.
* Fixed: Stopped removing the WordPress core posts sitemap provider when no SEO plugin is active.

= 2.13.0 =
* Added: inc/feed-redirector.php -- Bismika_Feed_Redirector singleton class
* Added: 301 redirect all feed URLs to canonical page equivalents
* Added: X-Robots-Tag: noindex, nofollow on any feed response
* Added: Disallow: /feed/ rules appended to dynamic robots.txt
* Added: feed autodiscovery links removed from <head>
* Added: feed link and robots.txt suppression while preserving WordPress core post sitemaps
* Changed: wp_redirect() corrected to wp_safe_redirect() per theme security conventions

= 2.12.0 =
* Added: KFGQPC Hafs Uthmanic Script woff2 font for Quranic text
* Added: Noto Naskh Arabic woff2 font (Regular/Medium/SemiBold/Bold) for hadith and citations
* Added: BismikaAyahMarker @font-face scoped to U+06DD, applied at body level site-wide
* Added: inc/arabic-fonts.php -- @font-face declarations, CSS classes, shortcodes, Gutenberg blocks
* Added: [quran ref=""], [hadith source=""], [citation source=""] shortcodes
* Added: bismika/quran-verse and bismika/hadith-text Gutenberg blocks (server-side rendered)
* Added: "Arabic Content" block category in the Gutenberg block inserter
* Added: assets/js/blocks-arabic.js and assets/css/blocks-arabic.css

= 2.11.0 =
* Fixed: opacity:0.85 on .bismika-post-meta composited to 3.81:1 contrast (WCAG AA fail)
* Fixed: opacity:0.9 on .bismika-date composited to 3.75:1 contrast (WCAG AA fail)
* Fixed: .bismika-cat-label a rendered at ~13px; raised to min-height:24px

= 2.10.0 =
* Fixed: sticky header aria-hidden with focusable descendants -- inert attribute added
* Fixed: footer copyright rgba(.35) at 3.16:1 and rgba(.45) at 4.33:1 on dark bg
* Fixed: front-page mini-card h4 under h2 section title -- corrected to h3
* Fixed: READ MORE links had no descriptive text -- aria-label="Read more: [title]" added
* Fixed: footer logo img missing width="64" attribute
* Changed: script defer migrated from script_loader_tag filter to WP 6.3 strategy API
* Added: dismissible admin notice for server-level performance actions


== Licence ==

Bismika Allahuma is licensed under the GNU General Public Licence v2 or later.

Bundled resources:

KFGQPC Hafs Uthmanic Script
  Licence:   SIL Open Font Licence 1.1 (per KFGQPC distribution terms)
  Source:    King Fahd Qur'an Printing Complex, Madinah
  Usage:     Quranic verse text; end-of-ayah marker (U+06DD)

Noto Naskh Arabic
  Licence:   SIL Open Font Licence 1.1
  Source:    https://fonts.google.com/noto/specimen/Noto+Naskh+Arabic
  Copyright: Copyright 2022 The Noto Project Authors
  Usage:     Hadith and Arabic citation text

Montserrat
  Licence:   SIL Open Font Licence 1.1
  Source:    https://fonts.google.com/specimen/Montserrat
  Copyright: Copyright 2011 The Montserrat Project Authors
  Usage:     UI and meta text (Latin subset, self-hosted, woff2)

WP TOC 1.1.0
  Licence:   GPL-3.0-or-later (based on work by Ikram Hawramani, MIT)
  Source:    https://github.com/menj/wp-toc
  Usage:     Table of contents in articles (inc/wp-toc/, needs PHP 8.4)

Wikipedia Preview library 1.12.5
  Licence:   MIT (notice in inc/wiki-preview/BUNDLED.txt)
  Source:    https://github.com/wikimedia/wikipedia-preview
  Copyright: Copyright (c) Wikimedia Foundation
  Usage:     Preview cards for Wikipedia links (assets/js/vendor/)

Noto Serif Hebrew (subset)
  Licence:   SIL Open Font Licence 1.1
  Source:    https://github.com/notofonts/hebrew
  Copyright: Copyright 2022 The Noto Project Authors
  Usage:     Hebrew set as text

Gentium Plus (Greek subset)
  Licence:   SIL Open Font Licence 1.1
  Source:    https://software.sil.org/gentium/
  Copyright: Copyright (c) 2003-2022 SIL International
  Usage:     Greek set as text
