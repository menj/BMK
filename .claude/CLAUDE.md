# Working on this repository

## Honorifics (owner's standing rule)

- **Honorifics in brackets are retired.** Never write (P), (PBUH), (SAW), (SAWS), (AS), (RA), "(peace be upon him)" or similar in any new or revised content, data file or preamble.
- **Use the Unicode ligature**, one space after the name, chosen by who is named (the scheme in `inc/honorifics.php`): the Prophet Muhammad ﷺ (U+FDFA); another prophet or an angel ؑ U+FD47 (﵇); Maryam, Hajar, Asiya U+FD4D (﵍); plurals, "the prophets", U+FD48 (﵈); a Companion U+FD41 (﵁); a woman Companion U+FD42 (﵂); the Companions together U+FD43 (﵃); a later scholar, raḥimahu Allāh, U+FD40 (﵀); God U+FDFE (﷾); "(T)", "(SWT)" and "Subhana wa Ta'ala" after Allah become ﷾, which the theme shows as its picture (`assets/images/honorifics/subhanahu-wa-taala.webp`, with azza-wa-jall, jalla-jalaluhu and tabaraka-wa-taala for the others). The theme shows each as its picture and handles repeats and possessives; do not add them by hand twice in one sentence.
- **All honorifics for God are ligatures, retroactively** (owner's ruling, 2026-11-27). There are four: ﷾ subḥānahu wa-taʿālā (U+FDFE), ﷿ ʿazza wa-jall (U+FDFF), ﷻ jalla jalāluhu (U+FDFB), ﵎ tabāraka wa-taʿālā (U+FD4E). A spelled-out formula keeps its own ligature; a mark that names none, such as (T), "(glory be to Him)" or "(the Glorious and Exalted)", takes the four in turn within a text. **Contextual, and sparing in FAQ** (owner's ruling, 2026-12-09): each ligature is chosen by the sense of its sentence (﷾ where a lack or likeness is denied; ﷿ for might, judgement, decree; ﷻ for majesty, oneness, transcendence; ﵎ for creation, mercy, revelation, provision), and an FAQ answer takes one at most, only where the sense calls for it. When writing new content, use them by context: after "Allah" in our own prose, once a sentence; never in "Messenger of Allah ﷺ" (only ﷺ follows), quotations, Arabic, headings, names such as ʿAbd Allah or Shah Wali Allah, or the word discussed as a word. The `god_honorifics` step applies this to published articles by every Muslim writer, guest writers included; non-Muslim writers listed in `inc/data/honorific-writers.json` are skipped (owner's rule, 2026-12-04).
- A ligature is never put in brackets: "(ﷺ)" is written ﷺ.
- **The ligature replacement covers ALL articles, guest articles included** (owner's rule, 2026-12-04). It is the one exception to leaving guest articles as written.
- Any Site Setup version that writes text (articles, revisions, inserts) also lists `salutations` in `BISMIKA_SETUP_ADDED`, so stray Latin forms are converted on the live site.
- Before finalising content, search it for `(P)` and the other bracketed forms; none may remain.

## Gospel and gospel (owner's rule, set 2026-12-13)

- **Capital G** when the word means the Gospel of Jesus or the Injil: the good news he proclaimed, the revelation the Qur'an says God gave him.
- **Small g** for the canonical gospels and any text Christians hold as canonical: "the gospel of Luke", "the four gospels", "the synoptic gospels", "the gospels record". Quotations and the titles of articles and books are left as written.

## Never concede (owner's hard rule, set 2026-11-29)

- **Never concede any point to Islamophobes, missionaries or other critics of Islam.** This rule must never be violated, in any article, section, note, caption, preamble or reply.
- No "the critics are right that…", "admittedly", "to be fair", "it must be granted", "whatever one thinks of…", "this argument does not survive examination", "Muslims need not use…", "slavery in Muslim lands remained an evil", or any wording that grants the opponent's frame.
- Where a Muslim argument is weaker, leave it out or state the stronger one; never mark a Muslim reading as failed or the critic's as sound. Where a report is weak, say so as a fact of the hadith science (the critics of hadith judged it weak), which is the Muslim tradition's own verdict, not a concession.
- Facts are never invented to avoid a concession; the case is made from the evidence.
- Before finalising content, search it for concessive wording; none may remain.

## Dates (owner's fixed rule, amended 2026-11-30)

- **BCE and CE are used only where the context requires them**: to tell a year before the Common Era from one after it ("the 4th century BCE", "in 30 BCE"), or where a year of the first centuries could be misread. A modern year is written plain ("November 2026", "2019"); never "2026 CE".
- Write "CE" and "BCE" when they are needed, never "AD", "A.D.", "BC" or "B.C.", and never before the number.
- Before finalising content, search it for AD and BC; none may remain.

## No commentary of our own (owner's fixed rule, set 2026-11-27)

Applies to ALL content: articles, sections, preambles, notes, summaries, captions, notices, and anything written for the site in future.

- **Never insert commentary of your own without the owner's instruction.** Write what the owner asked for and what the sources support, nothing more.

- **State the evidence and the argument; never narrate the writer.** No sentences in which "we" comment on what the text does or declines to do: "neither do we", "we leave them aside", "what concerns us is", "we do not claim that", "we claim only that", "honesty requires us to say", "we do not follow them", "we do not rest the case on it", "everything below is taken from", "this note asks", "taken alone, settles nothing", "answered on their merits".
- A caveat the evidence requires is stated as a fact about the evidence ("The reading is disputed.", "The dating of Joseph is contested."), never as the writer's disclaimer.
- The editorial "we" stays where it carries the argument or the verdict ("We know what came: …").
- Before finalising content, search it for these forms; none may remain.

## Bible references (owner's standing rule, set 2026-11-26)

These are permanent, mandatory, project-wide requirements unless the owner amends or revokes them.

- **thebible.exposed is the primary reference** for every biblical verse, quotation, passage, theological discussion and related material, in articles, pages, notes, citations, bibliographies, captions, annotations and appendices, published, draft or scheduled, and in all future content.
- **Link, never name.** Hyperlink the reference itself or natural contextual anchor text to the exact page: a verse is `https://thebible.exposed/bible/<book-slug>/<chapter>/#v<verse>` (`psalms`, `1-kings`, `song-of-solomon` style slugs; build it with `bismika_bible_url()` in `inc/site-setup/bible-esv.php`); a commentary is `/commentary/<slug>/`; a glossary entry is `/glossary/<slug>/`. A note reads simply "1 Timothy 5:8, ESV." with "1 Timothy 5:8" linked.
- **The domain and the site's name never appear in visible text**: not as anchor text, source description or attribution. Phrases such as "linked on…", "according to…", "available at…" or "as printed at The Bible Exposed" are prohibited. The site's ownership, management or connection to us is never disclosed or implied either way; where explicit attribution or disclosure would be required, use another source or flag it to the owner privately.
- **Keep scholarly sources** (lexicons, commentaries, critical editions, journals) where the argument needs them. Missionary pages cited as the object of a reply are not Bible references and stay as they are.
- **Verify every destination** before it is used: the page returns 200 and the `id="v<n>"` anchor exists (a verse the ESV omits, such as Matthew 17:21, links to its chapter). Never invent a URL.
- **Gaps**: when the material does not exist on thebible.exposed, tell the owner privately (topic, proposed title, URL slug, content requirements) and record it in `.claude/bible-gaps.md`. When the owner publishes the page, update the affected references and mark the gap closed.
- **Mandatory compliance check before finalising any content**: run `python3 .claude/tools/bible_compliance.py`. It must report no visible mention of the domain or site name and no link to another Bible text site outside the documented exceptions in `.claude/bible-gaps.md`.
- Live content is changed through a Site Setup step (see `bible_links` and `inc/data/bible-links.json`), never by editing the seed alone.

## Sources online (owner's fixed rule, set 2026-11-29)

- **Link the source, never name the site it was read on.** A hadith, tafsir or classical work read on shamela.ws, sunnah.com, dorar.net, quran.com or any such library is cited as the work itself ("al-Bukhari, no. 2739"; "Ibn Kathir, *Tafsir*, 2:30"), with the whole reference linked to the exact page, the way a Bible reference is: "<a>al-Bukhari, no. 2739</a>", never "al-Bukhari, no. <a>2739</a>" (owner's rule, 2026-12-04). Never write "via shamela.ws", "at Sunnah.com", "Hadith numbers follow sunnah.com", or a site's address as link text.
- The `source_names` Site Setup step enforces this on the live site; search new content for these site names before finalising.

## Polemical links (owner's rule, set 2026-12-04)

- **Every link to polemical or anti-Islam material is `rel="nofollow noopener"`**: missionary and critics' sites, their videos and streams, look-alike source sites, and any page cited as the object of a reply. Muslim sources, scholarship and Bible references keep `rel="noopener"`.
- Cite a video by its title, linked, with channel, date where known, and timestamps.
- Before finalising content, check every external link to such material carries `nofollow`.

## No Wikipedia (owner's rule, set 2026-12-04)

- **Wikipedia is never cited as a source**, in any article, note, preamble or FAQ. Cite the original reporting or scholarship it rests on, read and checked, and never quote Wikipedia's own wording as if it were the source's.
- **Linking to Wikipedia is allowed** (owner's clarification, 2026-12-04): a name, book title or term may link to its Wikipedia page for the reader's reference, as *Christian Ethics* does in the abstract of `al-faruqi-christian-ethics`. What is barred is resting a claim on it: no note, quotation or fact sourced to Wikipedia.
- Before finalising content, search it for `wikipedia`; every hit must be a reference link, never a source.

## Hadith (owner's fixed rule, set 2026-12-03)

- **Every hadith cited is checked against its collection and its grading is stated.** Al-Bukhari and Muslim are cited by number. Every other report (Abu Dawud, al-Tirmidhi, al-Nasa'i, Ibn Majah, Ahmad, al-Hakim, al-Tabarani and the rest) carries the judgment of the critics as the editions record it: the compiler's own grading where he gives one (al-Tirmidhi's *hasan*, *gharib*), al-Albani's, and the *Musnad* editors' for Ahmad, each linked to its page.
- Where the chain is disputed, name the narrator at issue and what the critics said of him (for example Bashir ibn al-Muhajir: Ibn Ma'in "reliable", Ahmad "*munkar al-hadith*"), and give the verdicts on both sides.
- A weak report is said to be weak as a fact of the hadith science, never hidden and never presented as sound.
- Gradings go in `inc/data/hadith-grades.json` (step `hadith_grades`). **Guest articles are never touched** (owner's rule): a post whose writer is anyone but Mohd Elfie Nieshaem Juferi or the Bismika Allahuma Team stays as written, except that bracketed honorifics are replaced by ligatures and the notes are set in MLA form and numbered in order in every article.

## FAQ sections (owner's rule, set 2026-12-04)

- **Every FAQ section is Rank Math's FAQ block** (`rank-math/faq-block`), which the theme shows as the accordion. Never write one as plain paragraphs; `bismika_faq_to_block()` in `inc/site-setup/faq-blocks.php` converts that form.
- **FAQ blocks defer to the plugin Convert Rank Math FAQ to Accordion** (owner's rule, 2026-12-04). The theme must not handle the block alone; its accordion (`inc/faq-accordion.php`) stands in only while the plugin is off or its script is tainted.
- **Each FAQ block has 6 to 8 questions** (owner's rule, set 2026-12-04). No fewer than six and no more than eight; every answer is sourced like the article.
- **FAQ questions are Socratic**: each asks for clarification, probes an assumption, asks for the evidence, or draws out what follows if the critic were right ("If X, why Y?"). Never a bare yes/no prompt; the answer starts with its argument, not "Yes." or "No." alone.
- **FAQ answers carry internal links** where most relevant: one link per answer at most, on natural words, to the site's own article on that subject; Bible references in answers are linked like any other (`links` in `inc/data/faq-edits.json`).

## Categories (owner's rule, set 2027-01-02)

- **The Polemics section shows only articles filed under Polemical Rebuttals**, and only an article that answers a charge against Islam is filed there, with that as its main category. An article about an event or an occasion (a death, an attack, a feast) is Op-Ed, whoever it concerns: `nabeel-qureshi` is Op-Ed (owner's ruling, 2027-01-02). Every other section of the home page likewise shows only articles that belong to its subject.
- **Each article has exactly one main category and every other category its subject belongs to**, decided by reading it (owner's rule, 2027-01-02).
- File each new article in `inc/data/article-categories.json` (category slugs, the main one first) as well as in its seed, by what it is about.

## Pull quotes (owner's rule, set 2026-12-24)

- **Every article shows at least one pull quote.** One without a Pullquote block of its own shows a sentence of its own text, drawn as the page is shown (`inc/pullquotes.php`); the stored article, guest articles included, is never changed.
- Choose the sentence for each new article in `inc/data/pull-quotes.json`, word for word from its text, with `**bold**` on the key phrase where the closing clause is not it. Never a critic's claim, never a concession.
- The design is the theme's own (gold hairline, scalloped corners, eight-point star, the headings' serif); keep to it.

## Images (owner's fixed rule, set 2026-11-27)

- **Every article has a featured image**, published, scheduled or draft, new or revised. None is released without one; see SSOT §9e-ii.
- Sources: Wikimedia Commons (no key), Pexels and Pixabay (their APIs), Flickr only where the photo's page shows a reusable Creative Commons licence. Record creator, source page and licence in `inc/data/featured-images.json`; 1280 px wide, in `media/images/<subject>/`. One format chosen for the picture: WebP always (social cards and older browsers need it), and an AVIF copy beside it only for a photograph where the AVIF is at least a tenth smaller; never for pictures of text, script, charts or logos.
- One photograph per article across the site (`photo_id` unique). No picture of a prophet, no devotional figure, nothing immodest, no alcohol.
- The Pexels and Pixabay keys are in SSOT §9e-ii (owner's order). `docs/.htaccess` keeps that folder off the web; check it still returns 403 after each upload.

## Addresses (owner's standing rule, set 2026-11-27)

- **Slugs are short and keyword-led**: a few words naming the subject a reader searches for (`mary-in-the-trinity`, `marriage-of-aisha`, `jizya-in-islam`), never a sentence or the full title. Aim for 35 characters or fewer. A slug never begins with "a", "an" or "the"; the `slugs` step drops it from any live address (3.0.258).
- Never lengthen an existing address for SEO. Change one only when it is vague, misspelt or long-winded, through `inc/data/slugs.json` and the `slugs` step.
- **Every 301 MUST go through Rank Math** (owner's rule, restated 2026-12-17). Every permanent redirect, of any kind, is a Rank Math redirection: the old slug stays as `_wp_old_slug` and the `redirects` step writes the redirect into Rank Math. Never send a 301 from .htaccess, another plugin, WordPress itself (its old-slug redirect and its guess at a missing address are off) or theme code, alone or as a stand-in. **If Rank Math is off, a 301 just does not exist** (owner's words, 2026-12-17): nothing takes its place. **The one exception is WordPress core's own canonical redirects** (owner's ruling, 2026-12-17): the trailing slash, `?p=N` to the address, the host; they stay on.

## Keyword share (owner's rule, set 2026-12-11)

- **An article's focus keywords take 1 to 3% of its words.** The share is each focus keyword's uses times its length in words, over the article's word count, counting the primary and secondary keywords together, a use counted once (`keyword_share()` in `class-bismika-setup.php`). Below 1% the keyword is used too little; above 3% it is stuffed.
- **The primary keyword is the search term** and appears in the title, the opening paragraph, at least one heading and the meta description.
- Raise the share by naming the subject where the text says "the doctrine", "the marriage" or "his death": in headings, FAQ questions, alt text and captions first. Never inside a quotation, and never by adding sentences that say nothing.
- Guest articles get focus keywords only; their text stays as written.
- New and revised articles meet the rule before they are finalised; existing ones are brought to it through `inc/data/keyword-density.json` and the `keyword_density` step.

## Footnotes (owner's rule, set 2026-12-12)

- **One statement, one footnote number.** Numbers that stand together ("1, 2", "12") are one number, with the notes' texts joined in that one note. A grading or similar detail of a source goes in the note, not in the sentence.
- **Footnotes run 1, 2, 3, 4 ... in the order they appear in the text**, and the notes list follows the same order; never 1, 3, 4, 2.
- **Notes are in MLA form** (owner's rule, 2026-12-17): the first citation of a source in full ("Surname, Given. *Title*. Publisher, Year, loc."), the short form after it ("Surname, *Short Title*, loc."), never before it. Every article is brought to it, guest articles included (owner's ruling, 2026-12-17), through `inc/data/note-style.json` and the `note_style` step, which changes the notes alone. A source is never cited in the sentence by a linked title: name it in plain words and give it a footnote, linked on the address.
- **Notes link on the address, never on the title** (owner's ruling, 2026-12-17): the title in plain text, the address linked at the end of that citation ("*Pew Research Center*, 29 Nov. 2017, <a>pewresearch.org/…</a>."). Exceptions, by the standing rules: Bible references (linked on the reference), hadith, tafsir and classical works read in online libraries (the whole reference linked, the library never named), Wikipedia reference links and the site's own cross-references.
- Applies to ALL articles and pages, guest articles included. The `footnote_order` step enforces it on the live site; list it in `BISMIKA_SETUP_ADDED` for any Setup version that writes text. Before finalising content, run `python3 .claude/tools/footnote_fix.py`; it must report 0 posts needing a fix.

## Search defaults (owner's rule, set 2026-12-12)

- **Every page follows Google's Search Engine Optimization Starter Guide**: a unique title of 60 characters or fewer, a unique description of 70 to 155 characters, a short keyword-led address, one h1 and headings in order, descriptive anchor text (never "here", "article" or "click here"), alt text on every content picture, search-result pages out of the crawl.
- **Rank Math decides wherever it holds a value.** The theme's defaults (`inc/seo-defaults.php`) apply only where Rank Math offers nothing or has nothing filled in for that page.
- Before finalising an article, run `python3 .claude/tools/seo_check.py <seed json>`; no finding may remain except a slug already live.

## Writing skills (owner's rule, set 2026-12-04)

- **Three skills in `.claude/skills/` are binding on all English content** (articles, sections, preambles, notes, FAQs, captions, excerpts, changelog and readme prose): `anti-ai-writing-style` (banned words, no "not X but Y" reframes, no contractions, no em dashes), `menj-voice-profile` (refuse the opponent's frame, evidence stack to verdict, citation integrity) and `academic-research` (source verification, claim faithfulness, citation format). Read each before drafting or revising, and apply every hard rule in it.
- Verbatim quotations are left as the source wrote them.
- Before finalising content, run `python3 .claude/tools/style_check.py <article json files>`; every hit outside a quotation must be rewritten.

Keep the five base documents to the theme-docs standard whenever a change affects what they describe.

## Names (owner's rule, set 2026-12-04)

- **"al Faruqi", always lower case and without a hyphen**, even at the start of a sentence or a title: never "Al Faruqi" or "al-Faruqi". The full name is "Isma’il Raji al Faruqi". `inc/names.php` applies this as pages are shown.

## Site Setup log (owner's rule, set 2026-12-05)

- **Keep the installation log brief.** A report row says what changed in a few words, with a count; never a list of every title (`row()` cuts a long list to three items and "and N more"). No row repeats another.
- **The site keeps its own log** (3.0.262): after every run, `log_run()` writes a short entry (date, version, one line per kind of change with its count, errors by name) to `bismika_site_log`, shown and downloadable on Appearance, Site Setup. `docs/site-log.md` holds only the summary up to Setup 148.
