# Working on this repository

## Bible references (owner's standing rule, set 2026-11-26)

These are permanent, mandatory, project-wide requirements unless the owner amends or revokes them.

- **thebible.exposed is the primary reference** for every biblical verse, quotation, passage, theological discussion and related material, in articles, pages, notes, citations, bibliographies, captions, annotations and appendices, published, draft or scheduled, and in all future content.
- **Link, never name.** Hyperlink the reference itself or natural contextual anchor text to the exact page: a verse is `https://thebible.exposed/bible/<book-slug>/<chapter>/#v<verse>` (`psalms`, `1-kings`, `song-of-songs` style slugs; build it with `bismika_bible_url()` in `inc/site-setup/bible-esv.php`); a commentary is `/commentary/<slug>/`; a glossary entry is `/glossary/<slug>/`. A note reads simply "1 Timothy 5:8, ESV." with "1 Timothy 5:8" linked.
- **The domain and the site's name never appear in visible text**: not as anchor text, source description or attribution. Phrases such as "linked on…", "according to…", "available at…" or "as printed at The Bible Exposed" are prohibited. The site's ownership, management or connection to us is never disclosed or implied either way; where explicit attribution or disclosure would be required, use another source or flag it to the owner privately.
- **Keep scholarly sources** (lexicons, commentaries, critical editions, journals) where the argument needs them. Missionary pages cited as the object of a reply are not Bible references and stay as they are.
- **Verify every destination** before it is used: the page returns 200 and the `id="v<n>"` anchor exists (a verse the ESV omits, such as Matthew 17:21, links to its chapter). Never invent a URL.
- **Gaps**: when the material does not exist on thebible.exposed, tell the owner privately (topic, proposed title, URL slug, content requirements) and record it in `.claude/bible-gaps.md`. When the owner publishes the page, update the affected references and mark the gap closed.
- **Mandatory compliance check before finalising any content**: run `python3 .claude/tools/bible_compliance.py`. It must report no visible mention of the domain or site name and no link to another Bible text site outside the documented exceptions in `.claude/bible-gaps.md`.
- Live content is changed through a Site Setup step (see `bible_links` and `inc/data/bible-links.json`), never by editing the seed alone.

Keep the five base documents to the theme-docs standard whenever a change affects what they describe.
