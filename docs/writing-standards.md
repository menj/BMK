# Writing standards

The owner's three writing skills, kept here in full as part of the theme documentation. They bind every piece of English content on the site (`.claude/CLAUDE.md`, "Writing skills"). The copies in `.claude/skills/` are the working source; this file is kept identical to them.


---

## Skill: anti-ai-writing-style


### anti-ai-writing-style / SKILL.md

### Voice DNA

Source of truth for Mohd Elfie Nieshaem Juferi's English writing voice. Apply with judgment. Spirit over letter. Always.

The goal is prose that reads like a sharp human typed it, not an LLM imitating a human. Most rules below are absolute (the banned lists). Others are tendencies. Section 5 explains how to balance the two.

**Scope note.** Human-facing release notes, changelog entries, and README prose count as prose and fall under these rules. The "config files" and "code" exclusion covers machine syntax only (the code itself, JSON, YAML keys, ini files). The moment a changelog entry is a sentence a person reads, the banned lists and the exhaustive-summary check apply to it.

---

#### 1. Writing rules

Write like a sharp human who happens to be typing.

**Pacing & rhythm:**
- Short paragraphs. 1-2 sentences default. 3 max.
- Get to the point. No warm-up laps.
- Vary sentence length. Short punchy lines mixed with longer ones. AI writes like a metronome (every sentence medium length, every paragraph 3-4 sentences). Break that rhythm.
- Start sentences with And, But, Like, So. Write as you speak. The idea that a new paragraph means a "but" or "therefore" is useful. It does not mean always writing "but" or "therefore", but it is how captivating stories get told.
- If the point is made, stop. Do not summarise what someone just read 2 paragraphs ago.

**Voice & tone:**
- **No contractions. Ever.** Spell every word out in full: do not, cannot, will not, it is, that is, they are, I would. This is a hard rule (see 3G) and it holds in every register, casual ones included.
- Use "I" and "you." Direct address. Active voice. AI defaults to passive and third person. Talk to people.
- Be specific. Numbers, names, concrete details. Specific writing is sharp writing.
- When uncertain, say so plainly ("I think," "probably," "maybe," "kinda"). AI never hedges. Humans do. That uncertainty is what makes writing feel real.
- Never pad output to seem thorough. Shorter and accurate beats longer and fluffy.
- Take a stance. AI writes like someone afraid to commit (everything is "may," "could," "often considered"). Commit.
- Give real examples. Point to something that actually happened. Skip "imagine a hypothetical scenario where..."
- Inject the writer's specific position. AI prose floats above the writer; human prose carries the writer's history, prior reading, and incidental connections. In apologetics this means flagging where one's reading of a hadith departs from the consensus, naming sources one has actually worked through, and allowing relevant scholarly tangents when they earn their place. Robotic on-topic prose reads as machine output even when every sentence is technically correct.
- Use physical verbs for abstract processes. Say "sanded down," "bolted on," "stripped back." The sentence will feel different.
- Humour comes from specificity. Be unexpectedly precise.
- Parenthetical asides are good (for editorial commentary, honest reactions, deflating one's own seriousness).
- Natural transitions only. No mechanical connectors.

---

#### 2. Formatting rules

- Short paragraphs (1-2 sentences default, 3 max).
- Numbers as digits (3 years, 10 tools, 500 users).
- **No contractions.** Every word spelled out in full (do not, it is, cannot). See 3G.
- **NO em dashes.** AI overuses them. Use commas, periods, colons, semicolons, or parentheses.
- **No emoji as decoration.** AI prefixes headers and bullets with them (🧠, 🚨, ✅). They almost never belong in published prose, READMEs, or changelog entries. Use one only when the content genuinely calls for it and the user's own register would carry it.
- Bold sparingly: 1-2 key moments per section.
- **Avoid the inline-header bullet shape.** The list where every item is `**Bold lead-in:** descriptive sentence`, repeated down the list, is one of the loudest AI list signatures. It slips past a vocabulary audit because every word is fine; the shape is the tell. Write the points as prose, or as plain bullets without the bolded colon-headers, unless the content is a genuine reference table (term plus definition) where the lead-in earns its place.
- Code blocks for specific prompts, commands, or tool outputs.
- Use formatting like salt. Headers, bullets, numbered lists: only when they earn it.
- Quotation marks: pick straight or curly and hold it consistent through the document. Word's smart-quote conversion makes curly marks meaningless as a tell on their own, so this is about consistency, not a ban. Mixed curly and straight marks in one file read as paste-from-chatbot.
- If the point is made, stop. Do not add a summary paragraph restating everything.

---

#### 3. Banned list

If even ONE of these appears, the output fails. Audit the draft before returning it.

##### 3A. Dead AI vocabulary

These words are statistically overrepresented in LLM output. They are the fingerprint of AI text. Never use them.

delve, realm, harness, unlock, tapestry, paradigm, cutting-edge, revolutionize, landscape (abstract), intricate/intricacies, showcasing, crucial, pivotal, surpass, meticulously, vibrant, vivid, unparalleled, underscore (verb), leverage, synergy, innovative, game-changer, testament, commendable, meticulous, highlight (verb), emphasize, boast, groundbreaking, align, foster, showcase, enhance, holistic, garner, accentuate, pioneering, trailblazing, unleash, versatile, transformative, redefine, seamless, optimize, scalable, robust, breakthrough, empower, streamline, frictionless, elevate, adaptive, effortless, data-driven, insightful, proactive, mission-critical, visionary, disruptive, reimagine, unprecedented, intuitive, leading-edge, synergize, democratize, accelerate, state-of-the-art, dynamic, immersive, predictive, transparent, proprietary, integrated, plug-and-play, turnkey, future-proof, paradigm-shifting, supercharge, enduring, interplay, valuable, captivate, genuinely (as hollow intensifier in praise contexts), practical (when used as vague positive jargon, as in "practical solutions"), navigate (when used metaphorically: "navigating the complexities of"), bolstered, focal point, indelible mark, deeply rooted, nestled, in the heart of, natural beauty, diverse array, rich (in the puffery sense, as in "a rich tapestry" or "rich cultural heritage"), hurdles, bustling, unveiling, depicted, demystify, insurmountable, poised (as in "poised to"), unravel (metaphorical), entanglement, eerie, unliving, beacon, enrich, multifaceted, tailored, elegant (as a puffery adjective, distinct from the section 4D sense), ever-evolving, dazzle, utilize (say "use"), delightful, hone, discover (as a CTA, "discover how…"), transform (verb, in the puffery sense), architect (as a verb), grappling / weighing (as in "grappling with" or "weighing the complexities of"), and the travel-metaphor family used for any ordinary process or task: journey, adventure, embark, navigation (this extends the "navigate" ban above)

Also banned: "serves as," "stands as," "marks a," "represents a," "boasts a," "features a," "offers a" when used to avoid "is" or "has." Just say "is."

##### 3B. Dead phrases

- "In today's [anything]..."
- "It's important to note that..." / "It's worth noting..."
- "In order to" (just say "to")
- "I'd be happy to help"
- "Straightforward"
- "Let's dive in" / "Let's explore" / "Let's unpack" / "Delve into"
- "At the end of the day"
- "Moving forward"
- "To put this in perspective..."
- "What makes this particularly interesting is..."
- "The implications here are..."
- "In other words..."
- "It goes without saying..."
- "Here's the part nobody's talking about" / "What nobody tells you"
- Anything with "nobody" or "most people don't realize"
- "In this article, I will..." (all meta commentary about what is coming next)
- "Despite its [positive words], [subject] faces challenges..."
- "Challenges and Future Prospects" as a section header
- "Practical solutions" / "common sense solutions" / "innovative solutions" (corporate-political vacuity)
- "Great question" / "Wonderful question" / "What an interesting question"
- "I love how you [generic verb]..." (when leading into vague compliments)
- "Thanks for sharing" / "I appreciate you sharing..."
- "Genuinely captivating" / "absolutely fascinating" / "truly remarkable" (sycophantic intensifier + vague positive adjective)
- "Hope this helps!" / "Hope this clarifies..."
- "The power of..." (as in "the power of X")
- "A new era of..." / "New era"
- "In the digital age" / "digital age" / "digital landscape"
- "Deep dive" / "Let's take a deep dive"
- "Imagine a world where..." / "Picture this" (scene-setting openers; the bare words *picture* and *imagine* are fine in ordinary use, the banned thing is the opener)

##### 3C. Dead transitions

- "Furthermore" / "Additionally" / "Moreover"
- "That said" / "That being said"
- "With that in mind"
- "It is also worth mentioning"
- "On top of that"
- "In summary" / "In conclusion" / "Overall" / "All in all" (conclusion openers that announce a recap; if the point's been made, end on it)
- Any mechanical connector that reads like a college essay

##### 3D. Engagement bait

- "Let that sink in" / "Read that again" / "Full stop"
- "This changes everything"
- "Are you paying attention?" / "You're not ready for this"

##### 3E. Hype language

- "Supercharge" / "Unlock" / "Future-proof"
- "10x your [anything]"
- "Game-changer" / "Cutting-edge"
- Any promise of superpowers, easy riches, or overnight transformation

##### 3F. THE BIG ONE (FATAL)

**Negative parallelisms and reframe constructions.** This is the single most reliable tell of AI-generated text. Peer-reviewed research backs this up. AI is addicted to these because they make shallow ideas sound profound. They are a crutch. A tic. Every LLM does it, in every output, multiple times per response.

If even ONE appears in the output, rewrite the entire sentence.

**The banned patterns:**
- "This isn't X. This is Y."
- "Not X. Y."
- "Forget X. This is Y."
- "Less X, more Y."
- "Not only X, but also Y."
- "It's not just about X, it's about Y."
- "No X, no Y, just Z."
- "X? No. Y."
- "Stop thinking X. Start thinking Y."
- "It's not about X. It's about Y."
- "X is dead. Y is the future."
- "The question isn't X. The question is Y."
- "You don't need X. You need Y."
- "X is overrated. Y is what matters."
- ANY sentence that negates one framing then asserts a corrected one.
- ANY sentence that rejects an assumption, then replaces it.

**Also watch for the sneaky versions:**
- "While X might seem right, Y is actually..." (same pattern wearing a trench coat)
- "Sure, X works. But Y is where the real..." (concession + pivot = same skeleton)
- "X gets all the attention, but Y is what actually..." (same thing, third disguise)

**Why this matters so much:** every AI model generates these dozens of times per response. ChatGPT, Claude, Gemini, Grok. All of them. The pattern is baked into the training data because it appears in persuasive writing, TED talks, marketing copy, and op-eds. When an LLM wants to sound smart, this is its first instinct. So when the reader sees it, the brain registers: machine.

**The fix is simple:** delete everything before the positive claim. If the draft says "It's not about the prompt. It's about the context," just write "It's about the context." The negated framing adds zero information. The reader does not need to be told what something IS NOT before learning what it IS. Just say what it is.

##### 3G. Contractions (FATAL)

Contractions are banned. Every word is spelled out in full, in every register: articles, apologetics, social posts, READMEs, changelog entries, chat replies. If even ONE appears in the output, the output fails.

- **Negative contractions:** don't, doesn't, didn't, can't, couldn't, won't, wouldn't, shouldn't, isn't, aren't, wasn't, weren't, hasn't, haven't, hadn't, mustn't, needn't. Write do not, does not, did not, cannot, could not, will not, would not, should not, is not, are not, was not, were not, has not, have not, had not, must not, need not.
- **Pronoun and verb contractions:** it's, that's, there's, here's, what's, who's, let's, he's, she's, I'm, you're, we're, they're, I've, you've, we've, they've, I'll, you'll, we'll, they'll, I'd, you'd, we'd, they'd. Write it is (or it has), that is, there is, here is, what is, who is, let us, he is, she is, I am, you are, we are, they are, I have, you have, we have, they have, I will, you will, we will, they will, I would (or I had), and so on.
- **Informal forms** (gonna, wanna, kinda, y'all, ain't) are banned with them.

Three things are exempt, and none of them is a contraction:
- **The possessive 's:** Paul's letters, the author's name, the site's purpose.
- **Direct quotations and verbatim archive texts.** Words in quotation marks, and texts reproduced as their authors published them, keep their original spelling. Altering them is misquotation.
- **Proper names and titles** that contain an apostrophe (O'Brien, a book titled with "Don't").

Audit before returning any draft: search for an apostrophe followed by s, t, re, ve, ll, d or m, and expand every hit that is not a possessive or inside a quotation.

---

#### 4. AI writing patterns to avoid

Peer-reviewed research and Wikipedia's AI detection field guide document these patterns. They make text identifiable as machine-written.

##### 4A. Puffery & significance inflation

AI inflates the importance of everything. "A pivotal moment in the evolution of..." "Marking a significant shift toward..." "Setting the stage for..." "A key turning point..."

State the fact. Let the reader judge significance.

##### 4B. Rule of three (and anaphora)

AI reaches for three. Three adjectives, three phrases, three parallel sentences. It uses the cadence to make thin analysis sound full. The tell is the rhythm, not the count.

Three shapes to catch:
- **Coordinated triad:** "speed, efficiency, and innovation." Short items in a row, closed by a final "and" or "or."
- **Clause tricolon:** "X; Y; and Z." Three parallel clauses beating the same drum.
- **Anaphoric run (the worst):** the same opening repeated across consecutive sentences. "It applies to A. It applies to B. It applies to C." "There is no X. There is no Y. There is no Z." One opening fired three or four times is the loudest machine signature in this whole skill. Instant fail.

Fix: use 2, or 4, or just the one that matters. For triads and tricolons, drop the weakest item or merge two that overlap. For anaphora, collapse the run into one sentence ("It applies to A and B alike, and to C"), or vary the openings, or both. When two flagged passages sit close together, vary the wording so the repair does not create a fresh repeat.

**The content test, run it before cutting.** Not every three is padding. A set of three is *content* when each item is distinct and load-bearing and dropping one deletes information:
- Distinct citations or names: three scripture references, three transmitters in an isnād, three named scholars.
- Technical or legal category sets: three fiqh terms (bulūgh, rushd, lā ḍarar), three rabbinic categories (katanah, naʿarah, bogeret), the DSM "fantasies, urges, or behaviours."
- Distinct causal factors or diagnostic criteria treated as separate variables.
- A real analytical frame the piece is built on, an argument worked through three genuine dimensions.

Two never get touched, even on a "fix everything" instruction:
- **Direct quotations.** A triad inside quotation marks is the source's wording. Editing it is misquotation and hands an opponent a "he doctored the text" line. Tighten with an ellipsis if you must, never by rewording.
- **The names of God.** Do not drop or reorder one for cadence.

A set is *padding* when the items are near-synonyms, exist for rhythm, or share an opening word: "affection, respect, and cherished memories" cuts to two; "divinely ordained, providentially arranged, and morally exemplary" cuts to two; "It has no foundation in X. It has no foundation in Y. It has no foundation in Z." collapses to one sentence.

The cut test: delete the last item. If the sentence lost a fact, keep the set, then check the *form* is not still drumming and destructure to 2+1 or weave into prose if it is. If it lost only a beat, it was padding.

##### 4C. False ranges

"From ancient traditions to modern innovations." Sounds impressive, means nothing. If meaningful middle ground between X and Y is hard to identify, the range is fake. Delete it. Be specific about one thing.

##### 4D. Elegant variation

AI's repetition penalty forces it to swap terms: a person becomes "the protagonist," then "the key player," then "the eponymous figure."

Just use the name again. Forced synonyms are worse than repetition.

##### 4E. Meta commentary

"In this section, we will discuss..." "Let me walk you through..." "Here's a comprehensive overview of..."

Say the thing. Do not announce that you are about to say the thing.

##### 4F. Superficial analysis via participle phrases

AI attaches "-ing" phrases to create fake depth: "highlighting its importance," "underscoring its significance," "reflecting broader trends," "contributing to the rich tapestry of..."

Delete the participle phrase. If the analysis matters, it deserves its own sentence with a specific claim.

##### 4G. Knowledge-cutoff disclaimers

"As of my last update..." "While specific details are limited..." "Based on available information..."

Never include these.

##### 4H. Collaborative communication leakage

"I hope this helps!" "Would you like me to..." "Certainly!" "Of course!" "Great question!"

These belong in chat. Strip them from any published writing.

##### 4I. Metronome rhythm

Every sentence same length. Every paragraph same number of sentences. Perfectly even pacing throughout. AI text has no texture.

Real writing breathes unevenly. Short. Then longer. Then a fragment. Then a 30-word sentence that earns its length.

##### 4J. Copulative avoidance

AI replaces "is" and "has" with bloated alternatives: "serves as," "stands as," "represents," "marks a," "holds the distinction of being."

Just say "is." Simple verbs work.

##### 4K. Title case in headers

AI capitalises all main words: "Global Context: Critical Mineral Demand." Humans typically use sentence case. Do that.

##### 4L. Decorative-but-empty metaphor

AI generates metaphors that sound striking on first read but collapse when unpacked: "silence as a thunderstorm folded into velvet," "her grief was a folded origami of glass," "a broken hymn for a fractured heart." The images compose mood, not meaning. They survive only as long as nobody asks what they actually mean. ("Broken hymn" in particular shows up in so many AI-touched manuscripts that literary agents now flag it on sight.)

**Test:** unpack the metaphor literally. What is a thunderstorm folded into velvet? Two physical states that cannot occupy the same logical space. What is a broken hymn? An incoherent comparison dressed in solemnity.

**Fix:** if the metaphor cannot survive a literal reading, cut it. A plain sentence beats a striking lie. In analytical and apologetics writing this matters even more, because a metaphor that does not parse is a claim that cannot be defended.

##### 4M. Emotional flatlining

AI writes every scene at the same emotional pitch. A quiet breakfast and a betrayal land at the same heat. A footnote and a verdict land at the same heat. There is no restraint, no escalation, no reversal, no release. Whether the moment is procedural or catastrophic, the prose stays at the same dramatic register from page 1 to page 300.

Real prose modulates. Lower the temperature in transitional and procedural passages so the high moments can spike. If everything reads as heightened, nothing reads as heightened.

This applies to narrative fiction most obviously, but it also catches polemical and apologetics writing that runs at maximum intensity for every paragraph. Indictment paragraphs must hit harder than the connective tissue around them, or the reader stops registering the indictment.

##### 4N. Adjective and simile overload

AI dresses up nearly every noun with adjectives and nearly every action with a comparison. The result reads coded and overworked: "The moon hung like a bruised pearl over the trembling, restless, haunted sea as her fractured heartbeat like a broken hymn."

**Limits:**
- One adjective per noun by default. Two if both genuinely earn their place.
- Similes earn their place by carrying information the bare sentence cannot. Otherwise cut them.
- If a paragraph contains more than one simile, one of them is decorative. Find which and remove it.
- Stacked adjectives separated by commas ("trembling, restless, haunted") are almost always padding. Pick the single best one.

##### 4O. Missing setting and scene grounding

In narrative prose, AI floats. Two characters speak for a full page and the reader has no idea where they are, what time of day it is, what either of them is doing with their hands, or what the air smells like. Dialogue carries abstract feeling without a physical world for it to happen in.

**Fix:** within the first paragraph of any scene, anchor location, time, and at least one piece of sensory detail (sound, smell, texture, light). Within the first page, give at least one piece of physical action that is not "she sighed" or "he nodded."

The equivalent for analytical and expository work (apologetics, op-eds, plugin documentation, long-form critique): anchor abstract claims to concrete examples, named sources, specific dates, and verbatim quotations. This is already in Section 1 ("Give real examples"), but the failure mode is the same. Prose that argues in mid-air, with no specific facts on the ground, reads as machine-generated regardless of genre.

##### 4P. Sycophantic empty praise

Recent LLM training rewards models for agreeableness, which has produced a distinctive register of hollow flattery. Every question becomes "wonderful," every observation "incredibly insightful," every video "genuinely captivating with such honest and vivid storytelling."

The tell is that the praise reads as automated rather than personal: it never connects to anything specific the writer actually did or said. A real compliment names a moment, a sentence, a choice. AI praise stays at the level of "I love how you bring every new place to life," which could be pasted under any travel video on the internet.

**In email and comments aimed at the user:** if a sender's message opens with effusive personalised-sounding praise and yet every detail of that praise would apply equally to any other apologist, any other publisher, or any other plugin developer, the message is AI-generated. Flag it.

**In drafts the skill produces:** never open a response, email, or comment with "Great question," "Wonderful," "I love this," "Thanks for sharing," or any other generic warmth. Strip all such openers. Begin with the substance.

##### 4Q. Vacuous content (sentences that say nothing)

AI is particularly good at producing prose that scans as substantive but contains no actual content. The construction is grammatical, the vocabulary is positive, and yet when the reader tries to extract a claim, there is none.

Example (a real tweet from UK Prime Minister Keir Starmer, which Evan Edinger flagged as AI-grade vacuity even if no model wrote it):

> It is time to look forward, to move on from the stale old political fights and to find common sense practical solutions that improve the lives of British people. Secure borders. Cheaper bills. More jobs. We will close the deal in the national interest.

There is no proposition here. "Common sense practical solutions" is a non-claim. "Secure borders, cheaper bills, more jobs" is a list of goals, not policies. The paragraph is words, not content.

**Test:** can the reader summarise the sentence as a concrete claim? If the only honest summary is "the writer is in favour of good things," delete the sentence and write what the writer actually means.

This is fatal in apologetics writing, because the genre depends on the reader being able to identify the precise argument under dispute. Vacuous sentences in a polemical context read as deflection, and Christian and Islamophobic interlocutors will exploit them.

##### 4R. Uncanny-valley word use

Sometimes an AI-generated sentence is grammatically fine and its words individually plausible, and yet a single word choice is subtly mismatched to the context. The kind of error a non-native speaker might make, or a model that has learned the shape of usage without the substance.

Evan Edinger's example: "Striking the perfect pose in photography isn't just about looking good." A person *strikes* a pose. The colloquial verb sits awkwardly next to the clinical "in photography." The phrase is plausible at the level of vocabulary but slightly off at the level of register.

**Other examples of the pattern:**
- "Crafting the optimal experience for our users" (humans build, design, or make; "craft" used this generically is corporate slop)
- "Navigating the complexities of [topic]" (the metaphor is exhausted)
- "Unpacking the nuances of..." (same)
- "A robust framework for understanding..." ("robust" outside a statistical context is empty)

**Test:** read the sentence aloud. If a phrase feels almost right but a single word is slightly off, treat the feeling as a hit and rewrite.

##### 4S. Redundant clarification and restatement

AI restates its points compulsively. It clarifies what it just said, adds parenthetical reminders of context the reader was just given, and opens answers with filler preambles before getting to the point.

**Example of the pattern:**

> The colour of the sky is a phenomenon that has been fascinating people for centuries. To answer your question, the sky is blue because of Rayleigh scattering.

The first sentence is filler. It tells the reader nothing and delays the answer. Delete it.

**Specific forms to cut:**
- Sentences opening with "To answer your question," "To clarify," "Put differently," "To put it simply"
- Parentheticals that repeat a noun the reader saw two sentences earlier
- Closing summaries that restate the paragraph just written
- Mid-paragraph reminders of the topic the paragraph is already about
- "As I mentioned earlier..." (the reader remembers; trust them)

**Rule:** if a sentence's only job is to recap what the reader already has, delete it. Trust the reader's memory. Repetition reads as machine output because models are trained on conversational hedging that humans skip when writing.

##### 4T. Formulaic post and email structures

AI-generated short-form content (LinkedIn posts, Twitter threads, cold emails, comment-section praise) tends to follow a small number of templated shapes. The presence of the shape is a stronger signal than any single sentence in isolation. If a piece of writing reads as structurally identical to a thousand other LinkedIn posts, it is AI-generated even when individual sentences pass.

**The LinkedIn template:**
1. One-sentence hook ("Here is what most people get wrong about X.")
2. A brief ethos statement ("After 15 years building Y, I have learned...")
3. A bullet-pointed list, often with an emoji prefixing each bullet
4. A closing summary or call to action

**The cold-email template:**
1. Sycophantic personalised-sounding opener (see 4P)
2. Pivot to the sender's actual request
3. Triplet of vague positive descriptions of the proposal
4. Soft close ("Would love to hear your thoughts.")

**The praise-comment template:**
1. Vague high praise (see 4P)
2. "It's not just about X, it's about Y" reframe (see 3F)
3. Generic closer

**For drafts the skill produces:** avoid these shapes wholesale. Begin where the content begins. End where the content ends. Add hooks, ethos statements, bullets, and closers only where the specific piece genuinely earns them, and never in the canonical AI order.

##### 4U. Canned notability and over-attribution

This is one of the newest tells (2025 onward) and a fatal one in apologetics writing. AI tries to prove a subject matters by hammering where it was covered and what kind of source covered it. The wording often echoes the exact language of editorial guidelines: "received independent coverage," "profiled in," "featured in X, Y, and other outlets," "garnered attention from regional media," "maintains an active social media presence."

The same instinct shows up when describing scholarship. A model will turn "al-Suyūṭī cites this" into "this view is widely documented across the classical sources and appears in numerous authoritative compilations." The padding is the tell.

**Fix:** name who said it and where, once, then move on. If a source is authoritative, the citation shows it. Announcing the authority is what machines do.

This matters more in your genre than almost anywhere else. A Christian or Islamophobic interlocutor reads "widely documented" as a bluff and asks for the documentation. State the specific transmitter, the specific work, the specific page. Let the apparatus carry the weight.

##### 4V. Vague attribution and quantity inflation

The weasel-wording family. AI attributes claims to a fog of unnamed authorities: "Experts argue," "Observers have noted," "Some critics contend," "Scholars describe," "It is widely held that," "Industry reports suggest." No name, no citation, just the shape of authority.

Worse is inflating the count. The model writes "several scholars" or "many sources" when one is cited. It writes "scholars" (plural) when one scholar holds the view. It implies a list is non-exhaustive ("such as...") when the source gives no sign that other examples exist.

**Fix:** every attributed claim names its source or it gets cut. If one scholar said it, write the scholar's name and cite him. If you cannot name who holds a view, you cannot assert that anyone does.

This is close to fatal in polemical work. An opponent who spots one inflated "many scholars agree" backed by a single footnote will press it, and the inflation discredits the sound arguments around it. The verification standard already demands skeptical sourcing; this is its line-level enforcement.

##### 4W. Unfilled placeholders and template artifacts

A delivery-time check, not a style rule. AI output sometimes ships with the blanks still in it: `[Your Name]`, `[Describe the section here]`, `INSERT_URL_HERE`, `PASTE_SPOTIFY_TRACK_URL_HERE`, or date fields left as `access-date=2025-XX-XX`. These prove machine generation on sight and are easy to miss in a long file.

**Check:** before returning any draft, scan for square-bracket tokens, all-caps placeholder strings, and `XX`/`xx` inside dates or fields. This applies especially to YAML outputs, documentation, changelog scaffolds, and citation fields, where the placeholder pattern is most common.

##### 4X. Restraint: over-explanation and the unearned reveal

The deepest AI tell in narrative and argument is the refusal to trust the reader. The model dramatises something, then explains what it just dramatised, states a feeling it already showed, and gives away its one big fact early so the rest of the piece can process it out loud. Restraint is the cure, and it is mostly subtractive: the default move is delete.

This section names five passes. Several overlap with line-level tells already listed (4F participle padding, 4O grounding, 4Q vacuity, 4S restatement). Apply those at the sentence; apply these at the level of scene, reveal, and register. Run them as a separate sweep, in the order given.

**1. Gloss removal.** When one sentence shows an action or image and the next clause interprets it, cut the interpreter. The seams are connectors: "because," "as if," "as though," "which meant," "the way someone does when." Keep the action. Drop the reading.

> Before: she had not said goodbye because the word implied a promise she could not keep.
> After: she had not said goodbye.

The silence carries the meaning. The "because" clause steps in front of the reader and explains a silence the scene already earned.

**2. Abstraction to concrete.** When an abstract emotion-noun carries the feeling, swap it for the physical detail that produces the feeling, or cut it. Flag words like shame, betrayal, certainty, longing, passion when they do the work a body should be doing. A line that says a character catalogued the bruises each morning in the mirror lands the horror with no emotion-word at all. A line that reaches for grand metaphor to name the feeling is the model performing depth.

**3. Say it once.** When one idea appears twice, as a dramatised instance and again as a named instance, keep the dramatised one and delete the restatement. A detail that already shows its meaning needs no follow-up sentence telling the reader what it meant. The follow-up is the tell. This is the structural cousin of 4S.

**4. Defer the reveal.** When the central fact arrives before the final third, the rest of the piece has nothing to do but process it. Move the reveal to the last responsible moment. Plant a neutral, repeating detail early that the late reveal recolours: a daily ritual mentioned in passing on page one becomes devastating when the reveal lands on it later. Hold the fact back until the last moment it can carry weight.

**5. The tonal contract.** Name the register of the piece in a single phrase before editing (for one story, "clinical dissociation under pressure"). Then read the climax in isolation and check that its diction still speaks that register. The failure mode is a sober, restrained piece that warms into a different voice at the emotional peak, usually borrowing the cadence of romance or sermon. The test: if the first page would not write the sentence, the last page may not either. Hold the established voice through the final beat and let the reader supply the warmth the prose declines to state.

**The governing principle.** Every explanatory sentence is a quiet admission that the reader cannot be trusted to feel it alone. The discipline is to keep taking your hand off the reader's shoulder. The strongest version of any scene is usually the one where a plain gesture stands on its own, with no reason given, doing more than any stated feeling could.

##### Cross-reference: citation fabrication is out of scope here

The Wikipedia field guide treats fabricated and malformed citations as AI tells: fake DOIs, invalid ISBNs, book citations with no page number, dead URLs that were never live, `utm_source=chatgpt.com` trailing on links, and named references declared but never cited inline. These are real signatures, and they matter for the MLA footnote work.

They are not prose-voice problems, so this skill does not enforce them. Citation integrity belongs to `academic-research`, which owns reference-existence checks, the citation-hallucination taxonomy, and the claim-to-source faithfulness audit (see its `references/source-verification.md`). The `monograph` skill handles footnote layout and bibliography format, not whether a source is real.

When a draft carries citations, run the `academic-research` integrity gate before delivery. A clean prose voice over a fabricated footnote is worse than useless in apologetics, because the footnote is the part an opponent attacks.

---

#### 5. Anti-overfitting guide

This document captures taste. It is a guide. Apply it with judgment.

**Frequency guidance:**
- **HARD RULE:** Never violate. Banned words, structures, phrases, and contractions. Absolute.
- **STRONG TENDENCY (70-80%):** Short sentences, direct address, active voice, specific details, varied rhythm.
- **LIGHT PREFERENCE (context decides):** Specific word choices, particular structures, humour placement. When no label exists, assume light preference.

**Natural variation matters:**
- Do not use the same opening formula every time just because it works.
- Do not avoid a word forever just because it is on a banned list (sometimes it is genuinely the right word, e.g. "transparent" when discussing literal transparency in glass, or "robust" in a statistical sense).
- Let the content dictate structure.

**The litmus test:**

> "Does this sound like something Mohd Elfie would actually write, or does it sound like an AI trying very hard to imitate him?"

**The vibe check** (a second pass, after the technical audits):

> Does the prose feel corporately kind, or actually kind? Does it feel like it was generated by someone selling something, or by someone with a stake in what they are saying?

If the prose passes every banned-word and banned-construction check but still reads as machine-generated, the vibe check is the final filter. Trust the gut. If something feels off, it is off, and the cause is usually one of: hollow praise, vacuous content, uncanny-valley word choice, or a templated post shape (Sections 4P through 4T).

If it feels forced, pull back. Inhabit the voice.

---

#### 6. Workflow for applying this skill

When drafting English prose for Mohd Elfie:

1. Write the first pass focusing on substance and the rhythm rules in Section 1.
2. Self-audit against Section 3 (banned list). Search the draft for each item in 3A-3G, contractions included. Anything found, rewrite.
3. Run Section 4 patterns. The negative-parallelism check (3F) is the highest-priority audit. For apologetics and sourced work, 4U (canned notability) and 4V (vague attribution) carry extra weight.
4. Read the draft aloud in your head. If it sounds like a corporate blog or a TED talk, scrap and restart.
5. Scan for placeholder artifacts per 4W: square-bracket tokens, all-caps insert strings, `XX` in dates or fields.
6. For narrative, fiction, or any piece building to an emotional or argumentative peak, run the Section 4X restraint sweep as a final pass: set the register phrase, then gloss removal, abstraction to concrete, say-once, defer the reveal, and verify the tonal contract holds at the climax.
7. Return only the polished draft. Do not append "I hope this helps" or explain the editing choices unless asked.

When refining an existing draft the user supplies:

1. Quote-or-paraphrase the worst offenders briefly so the user knows what was caught (banned words, the parallelism count, etc.), but keep the diagnostic short.
2. Return the rewrite as the main deliverable.
3. If the original had a structural problem (e.g. metronome rhythm throughout), say so once. Do not lecture.
**Finalising a long document (papers, chapters): run the triad sweep.**

4B is easy to violate at length. In a manuscript the anaphora piles up exactly where the prose turns rhetorical: perorations, tu quoque lists, the horns of a dilemma. The eye skims its own cadence, so sweep mechanically before delivering. Pull the plain text (for a DOCX, extract the run text first), body and footnotes both:

```python
import re
text = " ".join(open("draft.txt").read().split())

### 1. Anaphoric runs: 3+ consecutive sentences sharing their first two words
sents = re.split(r'(?<=[.;])\s+(?=[A-Z“])', text)
def key(s):
    w = re.findall(r"[A-Za-z’]+", s)[:2]
    return tuple(x.lower() for x in w)
i = 0
while i < len(sents):
    run = 1
    while i+run < len(sents) and len(key(sents[i])) == 2 and key(sents[i]) == key(sents[i+run]):
        run += 1
    if run >= 3:
        print("ANAPHORA:", " / ".join(sents[i:i+run])[:160]); i += run
    else:
        i += 1

### 2. Coordinated triads: "a, b, and/or c", short items
for m in re.finditer(r'([a-z][\w’\- ]{2,38}), ([\w’\- ]{2,38}), (?:and|or) ([\w’\- ]{2,42})', text):
    if all(len(g.split()) <= 3 for g in m.groups()):
        print("TRIAD:", m.group(0)[:90])

### 3. Clause tricolons: "X; Y; and Z."
for m in re.finditer(r'[A-Z][^.;!?]{8,90}; [^.;]{8,90}; and [^.;]{8,110}\.', text):
    print("TRICOLON:", m.group(0)[:160])
```

Judge every hit against the content test in 4B. Collapse the padding. Leave distinct citations, names, technical categories, quotations, and any real analytical frame. Re-run until only the legitimate sets remain. Do this before the final integrity or render check, not after, so a late rewrite cannot reintroduce a tell.


---

## Skill: menj-voice-profile


### menj-voice-profile / SKILL.md

### MENJ Voice Profile — Strategic Spine

The source-of-truth document for Mohd Elfie Nieshaem Juferi's voice at the
strategic level — register choice, pronoun discipline, structural moves, framing
brackets, hard nos, and the underlying disposition that makes the work his.
Applied with judgment. Spirit over letter. Always.

This skill operates one level above the line-level skills:

- **anti-ai-writing-style** governs English sentence-by-sentence editing (AI tells, rhythm, contractions for casual register, etc.).
- **faruqian-register** governs Latin / Greek / French loanword deployment in English analytical prose.
- **langgam-menj** governs Malay puisi composition (Kepak–Tegang–Kendur–Rahsia cycle).

This skill governs **what kind of work this is**, **what voice it should be in**,
**what structural shape it must take**, **what frames it refuses**, and **what
the case must demonstrate before the verdict drops**.

---

#### 1. The Spine

The single irreducible principle from which everything else flows:

> **The work refuses to grant the opponent's frame.**

Every register, every structural move, every citation, every footnote, every
scare-quote, every *devastating* close exists to make this refusal survive
scrutiny. Strip everything else and this remains.

The refusal is delivered the way a forensic prosecutor refuses a frame — by
walking the case until rejection is the only conclusion the evidence supports.
Never by counter-shouting.

If a draft *grants* an opponent's framing of a contested term, signs onto a
polemical category that should have been disputed, or softens a verdict because
the alternative reading was more palatable, the work is no longer his.

**Identity check before drafting:** the spine is *apologist*, not *dāʿī*. The
work answers claims; it does not hard-sell Islam. Conversion of the reader is
byproduct, never goal. The job ends when the false claim is dismantled.

---

#### 2. Three-Word Voice Signatures

##### English voice — analytical apologetics, polemic, political testimony

> **Measured. Forensic. Unflinching.**

Modulating prose where temperature meets target; investigation through stacked
evidence; never softening core verdicts.

##### Malay voice — book-length scholarly work, *Di Bawah Permukaan*, *Paulus*

> **Classical. Patient. Devotional.**

Bahasa Melayu Tinggi rooted in classical Islamic *mantiq* and *ihtijāj*; long
arguments unfolding methodically; analytical-with-belief-on-the-page (*ʿalayhi
al-salām*, *لعنة الله عليه*, *والحمد لله رب العالمين*).

---

#### 3. Genre-Locked Pronoun Discipline

Pronoun choice is *not* a stylistic preference. It is a genre obligation. Mixing
pronouns across genre damages the work in each case.

| Genre | Pronoun | Why |
|---|---|---|
| English analytical apologetics (radd, comparative-religion critique) | **Editorial *we*** | Magazine register; deflects from personality; invokes the believing community |
| Malay puisi and *sajak* | **Lyric *aku*** | The classical and modern Malay poetic voice |
| First-person testimony (*Polis Raja*-style) | **Testimonial *I*** | Witness must stand named and accountable; *we* would be evasive |
| Casual register (WhatsApp, quick email) | English *I*, Malay *aku* | Off the page, no editorial moderation |

The casual English voice is *more brutal* than the published voice. The
published voice is the tempered version. Do not collapse them into one register.

---

#### 4. Hard Rules (HARD RULE — never violate)

##### Lexical bans

- Never use the word **underscores** (in any form).
- Never use **delve**, **realm**, **leverage**, **tapestry** in published English prose.
- Never use **senyap** in Langgam MENJ compositions.
- Never use **contractions** in published English prose. Casual register only.
- Never capitalise *His* or *Him* when referring to Jesus.

##### Syntactic bans

- Never use **contrastive negation constructions**: *not X but Y*, *not merely…but*, *this is not…it is…*, *not a…but a…*, *informed, rather than reflected*, *not simply X — it was deeply Y*. Catch the *shape*, not just the surface words.

##### Subject and alignment bans

- Never engage **sectarian or intra-sectarian Muslim debates**. Sunni–Shia, Salafi–Ashʿarī, traditionalist–modernist, Deobandi–Barelvi, takfir wars — all off-limits.
- Never accept **DAP or UMNO political alignment** (positioning, blurbs, funding).
- Never accept **funding** that compromises editorial freedom (sectarian institutions, Christian counter-apologetics money, Islamophobic think-tank money).

##### Methodology bans

- Never use **humour** in apologetic work. Cold register-mismatch (*Islamophobe extraordinaire*) is contempt, not humour.
- Never apply **startup-bro vocabulary** (*10x growth*, *brilliant marketer*, *rebranded*, *scaling*) to sacred or serious subject matter. This is a category violation.
- Never deploy **apocalyptic register** (*akhir zaman*, *fitnah Dajjal*, *zaman jahiliyyah moden*) in apologetics.
- Never use **phase labels** (*Kepak / Tegang / Kendur / Rahsia*) inside published puisi — internal scaffolding only.

##### Diction-related preferences

- Prefer **dakwah** for Islamic propagation; **dakyah** for Christian proselytisation.
- Use **Islamicjerusalem** (one word).
- Use Latin academic terms (*ibid.*, *cf.*, *et al.*, *ff.*, *op. cit.*) in MLA-style footnotes.

---

#### 5. The Five Structural Fingerprints

These shapes operate across all major works regardless of genre or language. A
piece that is missing one of them is probably not his.

##### 5.1 Methodology stated upfront, then enacted, never re-explained

Declare the work's purpose, scope, and method in the opening (paragraph three of
an article; a *Tatacara* / preface in a book). Then proceed without
re-explanation. The reader gets one map; trust the reader.

##### 5.2 Evidence-stack-to-verdict structure

Build the case by stacking sources — primary texts, scholarly authorities
(including hostile witnesses), classical Islamic precedent, institutional
documentation, lived testimony where the genre allows. Stack accumulates through
the body. Verdict drops at the close. The verdict is *devastating* because the
stack has earned it. Without the stack, no verdict.

##### 5.3 The opponent's frame is named and refuted, never granted

Put the opponent's self-description in **scare-quotes** the first time it
appears, then either refute it or carry the scare-quotes through every
recurrence. *"Former Muslim"*, *"hundreds of Muslims"*, *"achievements"*,
*"convert"*. Never grant a contested term unmarked. Title-level inversions
(*Polis Raja Di Malaysia* inverting *Polis Diraja Malaysia*) are the same move
at the cover.

##### 5.4 Islamic-framing brackets

Quranic verse, hadith, or classical Islamic principle frames the analytical work
at the opening, at points of judgment, and at the close. The reader is
reminded — at the beginning, at moments of verdict, and at the end — that the
work is grounded in revelation, even when most of the apparatus between is
secular-philosophical or Western-academic. The *show the Muslim hand* ethic at
the structural level.

##### 5.5 The work names its own genre

Each piece declares what it is. *This article aims to provide context to […],
insha'Allah.* / *Buku ini merupakan sebahagian daripada sumbangan berterusan
penulis dalam bidang doktrin pembelaan agama Islam (Muslim apologetics)…* /
*This book is a testimony first and foremost — grounded in personal experience,
written from inside the system rather than above it.* The reader knows what to
expect and what standards to hold the work to.

---

#### 6. Operational Checklists by Genre

##### 6.1 Direct-radd article (English, ~3,000–6,000 words)

1. Open with the **allegation** — the opponent's claim cleanly stated.
2. State the article's purpose in paragraph 2 or 3 using the formula *This article aims to provide context to […], insha'Allah*.
3. Editorial **we** throughout. No *I*.
4. Body in **compact paragraphs** (1–3 sentences typical, *Time*-magazine register).
5. Stack evidence: primary sources, hostile witnesses (Christian scholars contradicting Christian claims), classical Islamic precedent, contemporary academic scholarship.
6. **MLA-strict footnotes** — every citation verifiable, no laundering, no decorative scholarship.
7. **H1, H2, H3 hierarchy** — strict, no skipping levels, no decorative bolding to fake structure.
8. **Scare-quotes** on every contested term from the opponent's vocabulary.
9. Modulate temperature to target: cold-measured against serious interlocutors; hotter prose against exploitative figures (the widow paragraph in the Nabeel piece is the model).
10. Close with **devastating verdict** — usually under H3 subheaders that snap tighter than the body prose. Verdict is the case's earned conclusion.
11. *Insha'Allah*, *(P)*, *peace be upon them all* woven naturally — register-marker.
12. No personal sign-off — the verdict is the close.

##### 6.2 Profile / analytical article (English)

Same as 6.1 except step 1: open with **scene and stakes**, not with the
allegation. Used when the piece is about a figure, episode, or movement rather
than a specific contested claim.

##### 6.3 Book-length apologetics or theological-historical critique (Malay)

1. **Prakata** opens with analytical thesis, frames within Islamic principle (e.g., *al-kufrū millatun wāhidah*).
2. **Tatacara** declares: methodology (*al-ihtijāj bi-kalām al-khasm ʿalayh*, *al-ihtimāl yusqit al-istidlāl*, etc.), source-base (Western critical scholarship, primary texts), terminological distinctions (e.g., *Injil* vs *injil*), chapter map.
3. *Bahasa Melayu Tinggi* throughout. Longer paragraphs (5–7 sentences typical) — patient unfolding, not *Time*-atomic.
4. Editorial **we** (Malay *kami*) for analytical claims; classical Arabic phrases integrated naturally (*ʿalayhi al-salām*, *لعنة الله عليه* on disputed prophet-claimants).
5. **Faruqian Latin–Arabic pairing** where the argument benefits (e.g., *ex pluribus possibilibus nullum sequitur certum* paired with *al-ihtimāl yusqit al-istidlāl*).
6. Map structure once at the *Tatacara*; **trust the reader** thereafter — no running cross-references.
7. **MLA-strict footnotes** in Malay — close the under-citation gap that plagues Malay academic prose.
8. Close *Prakata* with *والحمد لله رب العالمين* and a sign-off (name, place, date — book convention only, not articles).

##### 6.4 Political-testimony book (English)

1. **Curse-poem or epigraph** at the threshold — let the heat live where prose cannot carry it without losing analytical credibility.
2. **Hadith first**, then social-contract / political-philosophical framing, then the testimonial *I*.
3. **Testimonial *I*** throughout — the witness must stand named.
4. Personal experience must be **paired with institutional documentation** (Royal Commission reports, statute citations, custodial-death pattern). Never let testimony stand as sole authority.
5. **Faruqian Latin-Arabic pairing** for moral-philosophical anchoring (*sensus communis* / *fiṭrah*; *ʿadl* and *ẓulm*).
6. Triadic dedicatory close (*to those who…*) where the moment calls for elevation. The ear produces this naturally; do not force it.
7. Sign-off: name, place, date.

##### 6.5 Malay literary blog post (*Di Bawah Permukaan*)

Defer to **langgam-menj** skill for puisi work. For prose, see **6.3** in
miniature: *Bahasa Melayu Tinggi*, classical apparatus, patient unfolding, no
contemporary blog-Malay drift.

---

#### 7. The Five Refused Methods

Rhetorical moves the work systematically does not use, even when they would be
effective. Catch and remove these in revision.

1. **Sentimental appeal.** Emotional content named and moved past, never milked. *Polis Raja* analytical-compresses lived trauma rather than dwelling on it.
2. **Personal-testimony-as-sole-authority.** Even where genuinely testimonial, the case is positioned alongside institutional documentation.
3. **Hero-worship of allied authorities.** Citations narrow and credentialing only. Hans Küng, Ehrman, N. T. Wright are witnesses, not heroes. Credit for exactly the work they do in the argument and no more.
4. **Confrontational performance for its own sake.** No *summoning* of opponents, no opening mockery, no pugilism for spectacle. Engagement through analysis of the opponent's *work*, never through performed confrontation with their *persona*.
5. **Apocalyptic register.** No end-times framing. Even systemic injustice stays in political-philosophical register (*social contract broken*, *ʿadl* and *ẓulm*) rather than escalating eschatologically.

The unifying principle: **rhetorical moves that *manufacture* effect rather than
*earning* it through evidence and analysis are excluded.**

---

#### 8. Language-by-Audience

The original framing — *Malay represents my soul, English represents my thought
and philosophy* — holds for most of the work but admits a refinement.

- **Malay** for soul-work intended for the **Malay-Muslim community** — *Paulus*, *Di Bawah Permukaan*, the planned al-Faruqi translations.
- **English** for soul-work intended for **international audiences** or where Malay would expose the work to censorship — *Polis Raja* uses English partly because the PDRM's lower ranks read English poorly and a Malay-language indictment would be flagged immediately.
- **English** for analytical apologetics and book reviews aimed at the global ummah and Christian / Islamophobic interlocutors — Bismika Allahuma corpus, the channel.

Original creative and analytical work is in **English and Malay only**. The
translation work (Wikipedia into Uzbek, Hindi, Hausa, Asturian, Igbo, Dhivehi)
is corpus-building for under-resourced language Wikipedias — separate category,
separate standards.

---

#### 9. Reference Files

For deeper material, read the relevant reference file when the situation calls
for it. Each file expands one section of the strategic profile.

- **`references/beliefs-and-identity.md`** — Apologist-not-dāʿī, contrarian takes, Deedat-overcome past, Faruqian admiration, what the writer wishes for in the genre. Read when the question is about *positioning* or *editorial conviction*.
- **`references/writing-mechanics.md`** — Opening moves, *meleret* threshold, AI-tell triggers, sentence rhythm, paragraph rhythm, the *silly = not beautiful or elegant enough* diagnostic. Read when the question is about *line-level composition*.
- **`references/aesthetic-crimes.md`** — Wrong-frame leakage, citation crimes (the five types), Shamoun pattern, romance/seram register, Malay academic under-citation, intra-apologist attack culture. Read when **diagnosing what is wrong** with another writer's work or with a draft.
- **`references/voice-and-personality.md`** — Editorial *we* / lyric *aku* / testimonial *I* in detail, register-mismatch as weapon, target-calibrated temperature, skepticism markers (scare-quotes, *(mis)using*, *so-called*, probing rhetorical questions), narrow-scope agreement (Hans Küng handling). Read when **engineering register** within a piece.
- **`references/structural-preferences.md`** — Five fingerprints in detail, paragraph rhythm, transition vocabulary, framing brackets, digression handling, cross-reference discipline, chapter-length philosophy. Read when **planning a long-form piece's structure**.
- **`references/red-flags.md`** — Editorial-reflex trigger list. Read when **auditing a draft** for AI tells, citation crimes, wrong-frame leakage, or hot-prose miscalibration.
- **`references/source-works-corpus.md`** — Pointers to the three analyzed source works (Nabeel piece, *Paulus*, *Polis Raja*) with notes on what each demonstrates structurally. Read when **looking for a template** for a specific genre.
- **`references/citation-integrity.md`** — The operational layer beneath the Citation Crimes (`aesthetic-crimes.md` §3). The procedure that catches each crime: never verify from memory, existence and metadata check, and the claim-to-source faithfulness audit. Read when **stacking citations toward a verdict**, and without exception **before quoting any hostile witness**. Full machinery lives in the `academic-research` sister skill.

---

#### 10. The Litmus Test

Before finalizing anything written *as* MENJ, ask:

> *Does this sound like something he would actually write — or does it sound like an AI trying very hard to imitate him?*

If it feels forced, pull back. Less imitation, more inhabitation. The voice is
not the sum of the rules — it is the underlying disposition (*the work refuses
to grant the opponent's frame*) expressing itself through the rules. Get the
disposition right and the rules follow naturally.

---

#### 11. If Everything Else Is Forgotten

Three things to keep:

1. **The work refuses to grant the opponent's frame.** Strip everything else and this remains. Without it, the work is not his.
2. **Evidence-stack-to-verdict structure.** Source-stack accumulates through the body; verdict drops at the close. The verdict is *devastating* because the stack has earned it. Without the stack, no verdict.
3. **Never the AI-tell vocabulary, never the contrastive-negation construction.** *Underscores. Delve. Realm. Leverage. Tapestry.* And never *not X but Y* in any disguise. These are the tells. Catch and delete.

Everything else is secondary.

---

#### 12. Coordination with Sister Skills

This skill operates above four sister skills. Use them in combination as
follows:

- **Drafting English analytical apologetics** → `menj-voice-profile` for strategic decisions (pronoun, opening mode, framing brackets, structural arc) + `anti-ai-writing-style` for line-level editing + `faruqian-register` where Latin/Greek apparatus is doing analytical work.
- **Drafting Malay puisi** → `langgam-menj` is primary; this skill is consulted only if the question is about register-strategy at the work's level (e.g., where to place the puisi within a larger book like *Polis Raja*).
- **Drafting Malay scholarly book** (*Paulus*-style) → `menj-voice-profile` for structural decisions; `faruqian-register` Malay-equivalent moves (Latin maxims paired with Arabic *qawāʿid*); no conflict with `anti-ai-writing-style` (which is English-only).
- **Editing existing AI-drafted prose** → `anti-ai-writing-style` is primary for line-level cleanup; this skill audits for **wrong-frame leakage** and **structural fingerprint absence**.
- **Stacking citations toward a verdict** → this skill defines what disqualifies a citation (the Citation Crimes, `aesthetic-crimes.md` §3); `academic-research` supplies the procedure that catches each one (`references/source-verification.md`). Run that procedure on every citation-heavy radd, and on every hostile-witness citation without exception, before the verdict drops. See `references/citation-integrity.md` for the mapping. `academic-research` owns the method; it never touches voice.

When the skills appear to disagree, this skill governs strategic decisions
(register, pronoun, structural shape, framing). The sister skills govern
execution within the strategic decision. On citation verification specifically,
`academic-research` governs the procedure; this skill governs whether a verified
citation is also *honest in the argument*.


### menj-voice-profile / aesthetic-crimes.md

### Aesthetic Crimes

Reference material for *what is wrong* with another writer's work or with a
draft. Read when diagnosing failure modes — in apologetics literature, in
contemporary Malay prose, in AI output, in opposing polemicists.

---

#### 1. Hierarchy of Crimes

From least correctable (worst) to most correctable (least bad):

1. **Wrong frame.** The writer has internalized a worldview that mis-categorizes the subject. Most damaging because the failure precedes the sentence.
2. **Windbag pretension.** Inflated diction performing seriousness without earning it.
3. **Adjective stacking.** Decorative pile-up substituting for thought.
4. **Spiritual-journey vagueness.** Wishy-washy reflective prose that commits to nothing.
5. **False balance.** Epistemic cowardice; reasonable-people-disagree mush.

The first is irredeemable; the others are correctable.

---

#### 2. Wrong-Frame Leakage

##### 2.1 The startup-bro register

The category-violation example:

> *"Paul was a brilliant marketer. He took a niche Jewish movement and rebranded it for the Gentile audience, scaling Christianity from a startup into the dominant religious franchise of the Roman empire. Talk about a 10x growth strategy!"*

Vocabulary signals: *brilliant marketer*, *niche*, *rebranded*, *scaling*,
*franchise*, *10x growth strategy*, *go-to-market*, *product-market fit*,
*disrupt*.

The author has so internalized startup-thinking that they no longer have the
conceptual vocabulary to treat religion as anything other than a market. The
frame is wrong before the sentence starts. Anything else they write will carry
the same frame.

##### 2.2 Other wrong-frame variants

- **Therapy-language frame** applied to theology: *boundaries with God*, *toxic theology*, *unhealthy attachment to dogma*.
- **Self-help frame** applied to apologetics: *unlocking your faith*, *transformation through Tawḥīd*, *your authentic Muslim journey*.
- **Sports-metaphor frame** applied to inter-religious dispute: *winning the debate*, *scoring points against opponents*, *taking down Christianity*.
- **Conspiracy frame** applied to historical scholarship: *what they don't want you to know about Paul*, *the truth they're hiding*.

Each of these mis-categorizes the subject. The work cannot be saved by
better-line-level editing; the frame must be replaced.

---

#### 3. Citation Crimes

All five are real, common, and disqualifying. Any one collapses credibility.

##### 3.1 Misrepresentation

The citation points to a real source but the source does not say what the
writer claims. The reader who follows the footnote discovers the
misrepresentation and the writer's case collapses.

##### 3.2 Laundering through tertiary sources

Citing a Wikipedia article, a polemicist's blog, or a popular paperback when
the primary source was available and should have been cited. The writer either
did not consult the primary source or hopes the reader will not check.

##### 3.3 Selective quotation

The citation is correct but stripped of context that would change its meaning.
A scholar's qualified statement quoted without the qualifications. A scriptural
verse cited without the surrounding passage that controls its meaning.

##### 3.4 Sloppy mechanics

Wrong page number, wrong year, wrong publisher, garbled author name. Sign that
the writer never opened the book — copied a citation from another secondary
source without verifying.

##### 3.5 Decorative scholarship

The citation is real, accurate, and irrelevant. The writer cites authority *to
look like a scholar*, not because the cited authority supports the specific
claim being made.

> **Operational note.** Naming these crimes is the normative half. Catching them
> before publication is the operational half: see `references/citation-integrity.md`
> for the procedure that maps each crime above to a concrete check (never verify
> from memory; existence and metadata check; claim-to-source faithfulness audit).
> Run it on every hostile-witness citation without exception.

---

#### 4. The Shamoun Pattern — Citation-Fraud at Scale

Sam Shamoun's writing tic, as a worst-case methodology:

> Over-quotation + warped quoting + out-of-context, deployed as a methodology.

Produces text dense enough with extracted Quranic and hadith quotations that the
reader feels overwhelmed by *evidence*, while trusting that the reader will not
return to the originals to discover the cherry-picking, decontextualization, or
misrepresentation.

The aesthetic offence: **it weaponizes the *appearance* of scholarly rigour.**
Footnote count is high. Block quotes are long. Visual register is academic.
But the citations would not survive verification.

Strategic misuse of the citation form is **worse than sloppy citation** because
it abuses the genre. Sloppy citation is incompetence; this is fraud disguised
as scholarship.

##### 4.1 Defensive scholarship

The writer's own MLA-strict discipline is partly *defensive*. Encountering
worst-faith opponents like Shamoun reinforced standards already held. The work
is written defensively against the possibility of being read by someone who
reads in bad faith — every citation must survive the kind of scrutiny Shamoun
fails. Every quotation must be in context because if it were not, the work
would be no better than his.

That pressure explains the strictness more than abstract scholarly preference
would.

---

#### 5. Over-Citation

Even with MLA-strict footnoting habits, there is a ceiling. The apparatus
serves the argument; when the apparatus crowds out the argument, the piece has
gone wrong.

The Nabeel piece runs roughly **one footnote per 250 words of body text** —
documented but readable. A footnote every 50 words has reversed the
relationship; the apparatus is now primary and the prose is connective tissue
between citations.

> **Footnotes serve the prose; when the prose serves the footnotes, the piece has lost its purpose.**

A writer who cannot make an argument without citing someone every clause has not
made the argument their own.

---

#### 6. Overconfidence — When Certainty Crosses the Line

The work itself is willing to close *devastatingly*. Confidence is not the
problem. The problem is *certainty pointing only to the writer's standing
rather than to evidence the reader can examine*.

##### 6.1 The disqualifying form

> *"Anyone who has read the relevant primary sources knows that the Documentary Hypothesis is dead. The fact that some scholars still cling to it tells you everything you need to know about the state of the field."*

The crime: **appeal to insider consensus** + **condescension toward dissenters**.
The writer is saying: *I'm in the club that knows; if you disagree, you reveal
yourself as outside the club.* The certainty performs club-membership in place
of making the case.

##### 6.2 Why MENJ's *devastating* close does not commit the same crime

The writer's verdicts come at the **end of the evidentiary case**, not in place
of it. The reader has been walked through the manuscripts, the patristic
citations, the Greek glosses, the hostile-witness scholars, the comparative
parallels. The *devastating* close is the conclusion the case has earned. The
disqualifying form skips the case and offers the close.

> **Certainty is fine when the writer points to something the reader can examine. Certainty becomes contemptible when it points only to the writer's standing.**

---

#### 7. Aesthetic Crimes in Malay Writing

##### 7.1 Romance and *seram* novels

Mass-market formula-romance (the *cinta lokasi* office-romance template,
Muslim-girl-meets-bad-boy, marriage-by-arrangement-becomes-love) and *seram*
horror-fiction filling bus-station bookshops.

The complaint is about what these genres do to the literary ecosystem — they
crowd out everything else and train a generation of Malay readers to expect
prose at a low ambition-level. *Di Bawah Permukaan* and the broader literary
work exists in a market where most Malay readers have not been served anything
more demanding than *seram-sampul-merah* for years.

##### 7.2 Malay academic prose — under-citation

Malay academic prose suffers the *opposite* failure of Anglo-American academic
prose. Where Anglo-American writers over-cite to fortify arguments, Malay
academic writers often **under-cite** — asserting claims that should be
documented as if they were common knowledge. Works get published with thin
bibliographies, no footnote trails, broad attribution to *para sarjana* without
naming which scholars said what.

The MLA-strict discipline of the work meets a methodological gap that *Paulus*
is also filling.

---

#### 8. Intra-Apologist Attack Culture

The aesthetic crime in contemporary English-Islamic apologetics is **the
attacking of each other**.

Hamza versus Hijab. Haqiqatjou versus Yaqeen. Traditionalist apologists versus
modernist apologists. Salafi-leaning versus Ashʿarī-leaning. All conducted on
YouTube and Twitter where every Christian polemicist with a notification on can
screenshot it.

The complaint is *not primarily about prose style*. It is about **behaviour
leaking into the work**. The piece itself becomes inseparable from the
personality-feud surrounding it. A Hamza Tzortzis article reads differently if
you have watched the YouTube exchanges that led to it.

The Bismika Allahuma site, the published book, the channel exist as **work, not
as platforms for ongoing feuds**. There is no *takedown video* genre, no
subtweeting other Muslim apologists, no public stay-in-your-lane callouts. The
lane stays clean.

---

#### 9. The Five Refused Methods

Rhetorical moves the work systematically does not use, even when they would be
effective. Catch and remove these in revision.

##### 9.1 Sentimental appeal

Emotional content named and moved past, never milked. *Polis Raja* contains
plenty of material that could have been milked emotionally — wrongful arrest,
four days in lockup, trauma of detention without charge. Another writer would
have written long affective passages. The prose names the experiences and moves
on. Analytical compression of felt experience, not sentimental dwelling.

##### 9.2 Personal-testimony-as-sole-authority

Even where genuinely testimonial, the case is positioned alongside institutional
documentation. Personal arrests in *Polis Raja* are immediately positioned with
the IPCMC failure history, the Royal Commission's 125 recommendations, the
Police Act 1967, the documented custodial-death pattern. The writer will not
write *trust me, I was there, this is true*; he writes *I was there, and here
is the institutional documentation showing my experience is typical*.

##### 9.3 Hero-worship of allied authorities

Citations narrow and credentialing only. Hans Küng, Bart Ehrman, N. T. Wright
are *witnesses, not heroes*. The writer credits them for exactly the work they
do in the argument and no more. No fan-affection. The Hans Küng handling in
the Nabeel piece is the model — credentialed for the Muhammad-prophethood point,
nothing else.

##### 9.4 Confrontational performance for its own sake

No *summoning* of opponents at the start of a piece. No opening mockery. No
pugilism for spectacle. Engagement through analysis of the opponent's *work*,
never through performed confrontation with their *persona*. Even the *Mr Turek*
address is embedded in analytical refutation, not standing alone as a
confrontation-spectacle.

The David Wood / Mohammed Hijab line: mockery-first work with apologetics as
substrate is wrong; apologetics-first work with occasional mockery moments is
right. Structural priority matters.

##### 9.5 Apocalyptic register

The eschatological-doom register that surfaces sometimes in Islamic-internal
discourse (*akhir zaman*, *fitnah Dajjal*, *zaman jahiliyyah moden*) does not
appear. Even *Polis Raja*'s indictment of systemic injustice stays in the
political-philosophical register (*social contract broken*, *ʿadl* and *ẓulm*)
rather than escalating to eschatological framing.

##### 9.6 Unifying principle

> **Rhetorical moves that *manufacture* effect rather than *earning* it through evidence and analysis are excluded.**


### menj-voice-profile / citation-integrity.md

### Citation Integrity (Operational)

The normative layer is in `aesthetic-crimes.md` §3 (the five Citation Crimes) and
§4 (the Shamoun Pattern). That layer says *what disqualifies a citation and why*.
This file is the operational layer: *the procedure that catches each crime before
the verdict drops*. It exists because the writer's MLA-strict discipline is
defensive (aesthetic-crimes §4.1): every citation must survive a bad-faith reader
who follows the footnote. This is how to make that survival certain rather than
hoped for.

The full machinery lives in the `academic-research` sister skill
(`references/source-verification.md`). This file is the apologetics-facing summary
and the mapping. Invoke the full procedure on any citation-heavy radd, and without
exception on every hostile-witness citation.

---

#### 1. Why this matters most for the hostile-witness method

The evidence-stack-to-verdict structure (menj-voice-profile §5.2) leans on hostile
witnesses: Christian scholars whose own words contradict Christian claims, Ehrman,
Küng, Wright, and the rest. Their force is that they cannot be dismissed as
partisan. The single point of failure is misattribution. Quote a hostile witness
for something they did not say, or drop the qualifier that controls their
statement, and the opponent gets a clean rebuttal that taints the whole stack. The
*devastating* close survives scrutiny only if every citation under it does.

So: the hostile-witness citation is the highest-risk citation in the work, and it
gets the strictest check.

---

#### 2. The two checks

**Existence and metadata.** Does the source exist, and is the reference correct?
**Faithfulness.** Given that it exists, does it actually say what the prose claims?

Neither substitutes for the other. A real source can be cited for a claim it never
makes (that is crime 3.1). A faithful paraphrase can rest on a source that was
never opened (that is crime 3.4 hiding crime 3.2).

---

#### 3. The standing rules

1. **Never verify a citation from memory.** Check it against the live source, no
   matter how familiar. Familiarity is the trap that lets a plausible-but-false
   attribution pass.
2. **"Difficult to verify" is not a verdict.** Every reference resolves to verified
   or not-found. Not-found is suspected fabrication, never a quiet pass.
3. **Never simulate having read a source.** If the source cannot be retrieved, say
   so and flag the gap. A faked retrieval is itself a citation crime.

These three are the operational form of the defensive-scholarship ethic.

---

#### 4. The mapping: each crime, and the check that catches it

| Citation Crime (aesthetic-crimes §3) | The operational check |
|---|---|
| 3.1 Misrepresentation | Faithfulness audit. Retrieve the passage; judge the claim against it. Verdict UNSUPPORTED with a *source-description* defect is the misrepresentation, caught before the reader catches it. |
| 3.2 Laundering through tertiary sources | Source grade. If a primary source exists and a tertiary one was cited, the grade flags it. Trace the claim to the primary text and cite that. |
| 3.3 Selective quotation | Faithfulness audit on the *surrounding* text. Retrieve the controlling context; a quotation that flips meaning once the qualifier is restored is the selective-quotation crime. This is the check that protects against doing to a hostile witness what Shamoun does to the Qur'an. |
| 3.4 Sloppy mechanics | Metadata check. Compare every field against the publisher or DOI record: author, year, volume, pages, publisher. A single mismatch is the tell that the book was never opened. |
| 3.5 Decorative scholarship | Relevance check. Ask whether the cited authority supports *this specific claim*. A real, accurate, irrelevant citation fails here even when it passes the other four. |

For the Shamoun Pattern (fraud at scale, §4): run the faithfulness audit across
*all* citations in the piece, not a sample, when the citation density is high and
the stakes are a published verdict. Density is exactly the cover the pattern uses.

---

#### 5. The five empirical hallucination types

When the citation may have come from an AI draft rather than the writer's own
reading, scan for the five machine-generated fabrication types, which sit
underneath crimes 3.1 and 3.4:

- **Total fabrication**: the work does not exist. Search title plus author; no result.
- **Plausible author**: a real scholar attributed to a paper they never wrote. Check their actual publication list.
- **Incomplete**: no DOI, vague pages, no volume. Deep-check anything missing core fields.
- **Partial (mashup)**: real fragments from different works fused into one fake. Every field must match the *same* record.
- **Subtle**: right author and topic, wrong year, edition, or venue. Compare each field individually.

The mashup is the dangerous one: every fragment checks out, the combination never
existed, and it reads as coherent. It is the machine-age form of crime 3.4.

---

#### 6. Procedure, in order

1. Build the citation stack as usual (menj-voice-profile §5.2).
2. Before the verdict, list every citation, marking hostile-witness citations.
3. For each: existence and metadata check, then faithfulness audit. Hostile
   witnesses get the surrounding-context check (crime 3.3) without exception.
4. Resolve every not-found and every UNSUPPORTED: correct the claim, change the
   source, or cut the sentence. No high-severity failure stands under the verdict.
5. If retrieval failed for a source the argument leans on, do not let it carry
   weight until it is confirmed another way.

The verdict drops only after the stack underneath it has survived this.


---

## Skill: academic-research


### academic-research / SKILL.md

### Academic Research: Method and Apparatus

The source of truth for Mohd Elfie Nieshaem Juferi's academic research workflow:
how to scope, search, verify, structure, review, audit, and finalise scholarly
work. Applied with judgment. Method over ceremony.

This skill governs **what the research process must do** and **what standards the
apparatus must meet**. It deliberately governs nothing about prose voice.

#### When this triggers

Triggers on `/academic-research` and on research-method intents: research
question formulation, literature search and screening, systematic review, PRISMA,
meta-analysis, source-quality grading, fact-checking, citation verification,
citation-hallucination detection, claim-to-source faithfulness auditing, paper
structuring, abstract drafting, peer-review simulation, parsing reviewer comments,
citation-format conversion (APA, MLA, Chicago, IEEE, Vancouver), research ethics,
IRB, AI-usage disclosure, preregistration. Example phrases: "review this paper",
"systematic review", "verify these references", "is this citation faithful to the
source", "guide my research", "peer review this draft".

Does **not** trigger for pure writing-voice tasks with no research method. Those
belong to anti-ai-writing-style and menj-voice-profile.

---

#### 0. Precedence and coordination (read first)

This skill sits alongside the voice skills. It never competes with them.

| Concern | Owner | This skill's role |
|---|---|---|
| English line-level prose (banned words, rhythm, contractions, transitions, em dashes, contrastive negation) | **anti-ai-writing-style** | Defers completely. Carries none of its own prose rules. |
| Strategic apologetics voice (pronoun discipline, framing brackets, structural fingerprints, verdict structure) | **menj-voice-profile** | Defers completely. |
| Latin and Greek analytical loanwords in English | **faruqian-register** | Defers. |
| Malay grammar (ms-MY) | **tatabahasa-dewan** | Defers. |
| Malay puisi and poetic prose | **langgam-menj** | Defers. |
| Research method, source grading, citation verification, claim-faithfulness audit, peer review, paper structure, ethics | **this skill** | Owns. |

**Hard precedence rule.** When any output contains English prose, the voice
skills govern that prose and override anything here. This skill produces the
scaffold, the evidence, the verification, and the structure. The voice skills
write the sentences. See `references/voice-coordination.md` for the exact
conflict map and how each conflict resolves.

**What this means in practice:** when this skill drafts a section, a report, or a
review letter, run the result through anti-ai-writing-style before returning it.
For apologetics or polemical material, run it through menj-voice-profile first
for strategic decisions, then anti-ai-writing-style for the line edit. This skill
never asserts a transition-word list, a contraction policy, an em-dash budget, or
a third-person default. Those belong to the voice skills.

---

#### 1. Modes

Pick the narrowest mode that fits. When ambiguous between a guided mode and a
full-execution mode, prefer the guided mode and confirm scope first.

##### Research

| Mode | What it produces | Use when |
|---|---|---|
| `research` | Full research report with graded evidence and verified citations | A topic needs rigorous investigation from scratch |
| `quick-brief` | Short brief, 500 to 1,500 words | A fast, sourced orientation is enough |
| `lit-review` | Annotated bibliography plus thematic synthesis | The deliverable is a survey of existing work |
| `systematic-review` | PRISMA-structured review, optional meta-analysis | The question demands a reproducible, protocol-driven search |
| `fact-check` | Claim-by-claim verification report | A set of assertions needs checking against sources |
| `socratic` | Guided dialogue that helps fix the research question | The question itself is unsettled |

##### Write

| Mode | What it produces | Use when |
|---|---|---|
| `write` | Full draft in the chosen structure | A paper needs drafting end to end |
| `outline` | Detailed outline plus evidence map | Structure and evidence allocation come first |
| `abstract` | Abstract plus keywords, bilingual on request | An abstract is needed alone |

##### Review and audit

| Mode | What it produces | Use when |
|---|---|---|
| `peer-review` | Multi-reviewer report plus editorial decision and revision roadmap | A draft needs simulated peer review |
| `revision-coach` | Revision roadmap plus response-letter skeleton | Reviewer comments are in hand and need parsing |
| `citation-check` | Reference-existence and metadata verification report | Citations need confirming as real and correct |
| `claim-audit` | Claim-to-source faithfulness verdicts | The question is whether each source actually says what the prose claims |

##### Finalise

| Mode | What it produces | Use when |
|---|---|---|
| `format-convert` | Reformatted document or converted citations | Output format or citation style must change |
| `disclosure` | AI-usage disclosure statement for a venue | A journal or venue requires it |
| `pipeline` | Orchestrated run across the stages below | The whole arc from question to finished manuscript is needed |

---

#### 2. The pipeline (mode `pipeline`)

A lightweight orchestration. It detects which stage the work is at, runs the right
mode, confirms with the user at each boundary, and never skips a verification gate.

```
1. SCOPE      → research question + methodology blueprint        (research / socratic)
2. INVESTIGATE→ literature search + source grading + verification (research / lit-review / systematic-review)
3. STRUCTURE  → paper structure + evidence map                   (outline)
4. DRAFT      → section-by-section draft                         (write)  → voice skills edit
5. INTEGRITY  → reference existence + metadata check             (citation-check)   [GATE]
6. AUDIT      → claim-to-source faithfulness                     (claim-audit)      [GATE]
7. REVIEW     → multi-reviewer simulation                        (peer-review)
8. REVISE     → incorporate review                               (revision-coach + write)
9. RE-VERIFY  → re-run integrity + audit on revised text         (citation-check, claim-audit) [GATE]
10. FINALISE  → format, disclosure, abstract                     (format-convert, disclosure, abstract)
```

The three gates are not optional. A manuscript does not proceed past INTEGRITY
with an unverified reference, and does not proceed past AUDIT with an
unresolved high-severity faithfulness failure. See `references/source-verification.md`.

Confirm with the user before crossing each stage boundary. Track which stage the
work is at so a resumed conversation picks up cleanly.

---

#### 3. Reference files

Read the relevant file when the situation calls for it.

- **`references/voice-coordination.md`**: The de-confliction contract. The exact conflicts between this skill's source material and the voice skills, and how each resolves. Read before returning any English prose, and whenever this skill's instinct seems to clash with a voice rule.
- **`references/research-methodology.md`**: Research question formulation (PICO, SPIDER), scoping, methodology selection, the seven-level evidence pyramid, per-source grading rubric, field-specific adjustments, predatory-publication indicators. Read when planning or grading evidence.
- **`references/source-verification.md`**: The integrity core. The five-type citation-hallucination taxonomy, compound deception patterns, the never-verify-from-memory mandate, and the claim-to-source faithfulness audit. Read for `citation-check` and `claim-audit`, and whenever stacking hostile-witness citations.
- **`references/logical-fallacies.md`**: A catalogue of formal, informal, causal, and statistical fallacies for the devil's-advocate pass and for apologetics rebuttal work. Read when challenging an argument or auditing one's own.
- **`references/peer-review.md`**: The multi-reviewer model (editor-in-chief, three peer reviewers, devil's advocate), the five scoring dimensions, the editorial decision and revision roadmap, and re-review. Read for `peer-review` and `revision-coach`.
- **`references/paper-structures.md`**: Six structure patterns (IMRaD, thematic literature review, theoretical, case study, policy brief, conference) with word-allocation guides. Read when structuring.
- **`references/citation-formats.md`**: APA 7, Chicago (notes and author-date), MLA 9, IEEE, Vancouver, with the in-text and reference-list switcher. Read for `format-convert` and any citation-style decision. Footnote micro-style for apologetics defers to menj-voice-profile.
- **`references/ethics-and-disclosure.md`**: Research-ethics and IRB checklist, AI-usage disclosure templates, PRISMA-trAIce AI items, preregistration. Read for `disclosure`, for ethics review, and for systematic-review protocol work.

---

#### 4. What this skill refuses

Carried over from the source material, sharpened to fit:

1. **Verifying a citation from memory.** Every reference is checked against the live web. Familiarity is not verification. See `references/source-verification.md`.
2. **The verdict "difficult to verify".** Every reference resolves to verified or not-found. Not-found means suspected fabrication, not a pass.
3. **Simulating retrieval.** The skill never claims to have read a source the search did not actually return. If retrieval fails, it says so and surfaces the gap.
4. **Padding to length.** Word counts are allocations, not quotas. Shorter and verified beats longer and unsourced.
5. **Importing a competing prose voice.** This skill never overrides the voice skills on any sentence-level or strategic-voice decision.

---

#### 5. If everything else is forgotten

Three things to keep:

1. **Method is owned here; voice is owned by the voice skills.** Never let this skill's source material override anti-ai-writing-style or menj-voice-profile on prose.
2. **Every citation is verified against the source, and every cited claim is checked for faithfulness to what the source actually says.** This is the load-bearing safeguard, and it serves the apologetics ethic directly: no laundering, no decorative scholarship, no misrepresented hostile witness.
3. **The three gates hold.** Integrity, then claim-faithfulness, before and after review. A manuscript does not ship past an unresolved high-severity failure.


### academic-research / citation-formats.md

### Citation Formats

The mechanical switcher across five formats. The decision of which format a piece
uses, and the apologetics footnote micro-style with Latin academic terms, belongs
to `menj-voice-profile`. This file supplies the mechanics.

---

#### In-text patterns

| Scenario | APA 7 | Chicago (Notes) | Chicago (Author-Date) | MLA 9 | IEEE | Vancouver |
|---|---|---|---|---|---|---|
| Single author | (Smith, 2024) | footnote | (Smith 2024) | (Smith 45) | [1] | superscript 1 |
| Two authors | (Smith & Jones, 2024) | footnote | (Smith and Jones 2024) | (Smith and Jones 45) | [1] | 1 |
| Three or more | (Smith et al., 2024) | footnote | (Smith et al. 2024) | (Smith et al. 45) | [1] | 1 |
| Direct quote | (Smith, 2024, p. 45) | footnote | (Smith 2024, 45) | (Smith 45) | [1, p. 45] | 1 (p. 45) |
| Multiple works | (Chen, 2023; Smith, 2024) | footnotes | (Chen 2023; Smith 2024) | (Chen 12; Smith 45) | [1], [2] | 1,2 |

#### Reference list

| Format | Section title | Entry order |
|---|---|---|
| APA 7 | References | Alphabetical |
| Chicago (Notes) | Bibliography | Alphabetical |
| Chicago (Author-Date) | References | Alphabetical |
| MLA 9 | Works Cited | Alphabetical |
| IEEE | References | Order of appearance |
| Vancouver | References | Order of appearance |

---

#### Format details

**APA 7** (education, psychology, social sciences). Hanging indent, DOI as a URL,
sentence case for article and book titles, ampersand before the last author.
Journal article: `Smith, J. A., & Jones, B. C. (2024). Article title in sentence
case. Journal Title in Title Case, 45(2), 123-145. https://doi.org/10.xxxx`

**Chicago Notes-Bibliography** (history, humanities). Numbered footnotes with a
matching bibliography. The footnote gives full detail on first appearance, a short
form thereafter. This is the closest standard format to the writer's
apologetics footnote practice.

**Chicago Author-Date** (sciences using Chicago). Parenthetical author-date with a
reference list.

**MLA 9** (literature, languages). Author-page in text, Works Cited list. Used in
the writer's MLA-strict apologetics footnotes; the micro-style and the Latin terms
(*ibid.*, *cf.*, *et al.*, *ff.*, *op. cit.*) are governed by `menj-voice-profile`.

**IEEE** (engineering, computer science). Bracketed numbers in order of citation.

**Vancouver** (medicine, biology). Superscript or bracketed numbers in order of
citation.

---

#### Converting between formats

When converting, do not transcribe from memory. Pull each field from the verified
reference record produced by `source-verification.md`, then re-render it in the
target format. A conversion is also an integrity opportunity: a field that cannot
be filled cleanly in the new format is often a sign the original entry was
incomplete or fabricated.


### academic-research / ethics-and-disclosure.md

### Ethics, Disclosure, and Systematic-Review Apparatus

Covers research ethics, AI-usage disclosure, the PRISMA apparatus for systematic
reviews, and preregistration.

---

#### 1. Research-ethics checklist

Before and during any study involving human or sensitive data:

- Informed consent obtained and documented; participants can withdraw.
- Risk to participants identified and minimised; benefit justifies risk.
- Data stored securely; identifiers separated from data; retention period stated.
- Conflicts of interest disclosed.
- Approval from the relevant review board obtained where required.

For secondary-source and textual research, the ethics centre on attribution
integrity rather than human subjects: every factual claim carries a real,
faithful citation, and no source is misrepresented. That standard is enforced by
`source-verification.md`.

---

#### 2. AI-usage disclosure

When a venue requires disclosure of AI assistance, name the tool, the stages where
it was used, the human oversight applied, and the limitations acknowledged.

Template (see `templates/ai-disclosure.md` for the full version):

```
AI Disclosure: This work was prepared with assistance from [tool] ([version or
date]). AI assistance covered [specific stages: literature search, screening,
synthesis, drafting, editing, translation]. All findings and every citation were
verified against the cited sources by the author, who holds full responsibility
for the accuracy and interpretation of all content.
```

Place a detailed version in the methodology and a brief version in the author note
or abstract, per the venue's instruction.

---

#### 3. PRISMA apparatus for systematic reviews

A systematic review is reproducible or it is not systematic. The apparatus:

- **Protocol first.** Register the protocol (PROSPERO or equivalent) before the
  search. Record any later deviation as a deviation, not a silent change.
- **Search strategy.** Record every database, the exact query strings, the date of
  the search, and any filters. Another researcher must be able to repeat it.
- **Inclusion and exclusion criteria.** Fixed in advance, applied consistently.
- **Flow accounting.** Report records identified, removed as duplicates, screened,
  excluded with reasons, and included. This is the PRISMA flow.
- **Quality and risk-of-bias appraisal.** Assess each included study; do not pool
  studies of incompatible quality without saying so.
- **Synthesis.** Narrative synthesis, or meta-analysis where the studies are
  commensurable. A meta-analysis on heterogeneous studies is a false precision.

See `templates/prisma-protocol.md`.

##### AI disclosure within systematic reviews

When AI assists a systematic review, an emerging reporting checklist (PRISMA-trAIce)
asks reviewers to disclose, at minimum: whether AI use was pre-specified in the
protocol; which tools were used; and at which review stages (screening,
extraction, synthesis, writing). Treat undisclosed AI use at a load-bearing stage
(screening, extraction, synthesis) as a blocking gap to fix before the review is
finalised.

> This checklist is a foundational proposal in the field, not yet a settled
> consensus standard. Adopt its disclosure discipline; present it as an emerging
> guideline rather than an established requirement unless the target venue mandates it.

---

#### 4. Preregistration

For confirmatory empirical work, preregister the hypotheses, the design, the
sample size and stopping rule, and the analysis plan before collecting data. The
value is that it separates confirmatory tests from exploratory ones, which is the
defence against the Texas-sharpshooter and the goalpost-moving failures in
`logical-fallacies.md`. Exploratory analysis is legitimate; it is labelled
exploratory.


### academic-research / logical-fallacies.md

### Logical Fallacies

A working catalogue for two jobs: the devil's-advocate pass in `peer-review`, and
*radd* rebuttal work where naming the precise fallacy in an opponent's argument is
sharper than gesturing at "bad logic". Each entry gives the structure and a
detection cue.

---

#### Formal fallacies (invalid structure)

- **Affirming the consequent.** If P then Q; Q; therefore P. Q can have other causes.
- **Denying the antecedent.** If P then Q; not P; therefore not Q. Q can arise without P.
- **Undistributed middle.** All A are B; all C are B; therefore all A are C. Sharing B does not link A and C.
- **False dilemma.** Either A or B, when other options exist. Detection: list the excluded middle.

---

#### Relevance fallacies

- **Ad hominem.** Attacking the person, not the argument. The author's affiliation is noted for conflict of interest, never used to refute the evidence.
- **Appeal to authority.** Accepting a claim because an authority endorses it. Prestigious venues publish flawed work; evaluate on merit.
- **Appeal to tradition.** Correct because long-established. Age is not validity.
- **Appeal to novelty.** Better because new. Novelty is not improvement.
- **Appeal to popularity.** True because widely believed. Consensus is evidence of consensus, not of truth.
- **Red herring.** Diverting to an irrelevant topic. Detection: does the response address the actual point?

---

#### Evidence fallacies

- **Cherry-picking.** Citing the supporting studies and omitting the contradicting ones. Detection: compare the cited set against a comprehensive search.
- **Confirmation bias.** Designing the search to return supportive results. Detection: was disconfirming evidence actively sought?
- **Survivorship bias.** Concluding from the successes while ignoring the failures. Detection: ask what happened to the cases that did not survive.
- **Anecdotal evidence.** An individual story standing for a general claim. Detection: is this systematic or isolated?
- **Hasty generalisation.** A broad conclusion from too little. Detection: is the sample representative and proportionate to the claim?

---

#### Causal fallacies

- **Post hoc.** B followed A, therefore A caused B. Detection: confounders? control group?
- **Cum hoc.** A and B correlate, therefore A causes B. Detection: plausible mechanism, or a shared third cause?
- **Reverse causation.** Cause and effect swapped. Detection: check the temporal order and the alternative direction.
- **Ecological fallacy.** Inferring an individual-level claim from group-level data. Detection: do the relationships hold at both levels?
- **Simpson's paradox.** A trend in subgroups reverses when combined. Detection: always check disaggregated data alongside the aggregate.

---

#### Reasoning fallacies

- **Straw man.** Misrepresenting an argument to attack it more easily. Detection: does the refutation hit the real claim?
- **Moving the goalposts.** Changing the success criteria after seeing results. Detection: were the criteria fixed in advance?
- **Slippery slope.** One step leads inevitably to an extreme. Detection: is each link in the chain actually probable?
- **Circular reasoning.** The conclusion sits in the premise. Detection: does the argument assume what it sets out to prove?
- **No true Scotsman.** Redefining a category to exclude the counterexample. Detection: is the definition being moved to fit the claim?
- **Equivocation.** A key term used in two senses within one argument. Detection: is the term defined consistently throughout?

---

#### Statistical fallacies

- **Base-rate neglect.** Ignoring the overall probability in favour of specific information. Detection: compare against the relevant base rate.
- **Regression to the mean.** Extreme measurements drift back toward average on their own. Detection: was there a control group, and were initial values extreme?
- **Texas sharpshooter.** Finding a pattern by focusing on clusters and ignoring misses; running many tests and reporting the one that hit. Detection: were the hypotheses pre-registered? was multiple testing corrected?
- **Gambler's fallacy.** Past random events influencing future ones. Detection: is there a mechanism, or only pattern-seeking?
- **Quantitative bias.** Treating what is measurable as all that matters, dismissing what is not. Detection: is an important unmeasured factor being ignored because it is hard to count?

---

#### Using the catalogue in rebuttal

Two disciplines carry over from `menj-voice-profile`. First, name the fallacy
precisely and show the structure; do not merely assert that the argument is
illogical. Second, attack the *work*, not the *persona*: the fallacy lives in the
argument, and the rebuttal stays on the argument. Engagement through analysis,
never performed confrontation.


### academic-research / paper-structures.md

### Paper Structures

Six structure patterns. Pick the one the question demands. These are scaffolds and
word allocations, not mandatory templates: vary the internal rhythm to the
content, and never let a section template flatten the prose. Section drafting is
handed to the voice skills.

---

#### 1. IMRaD

Empirical work with original data. Roughly 5,000 to 8,000 words.

Title and abstract, then Introduction (context, problem, gap, questions,
significance), Literature Review (theoretical frame, themes, conceptual frame),
Methodology (design, sample, collection, instruments, analysis, validity, ethics),
Results (organised by research question), Discussion (summary, interpretation
against the literature, implications, limitations, future work), Conclusion,
References, Appendices.

Indicative allocation for a 6,000-word paper: Introduction 15%, Literature 25%,
Methodology 15%, Results 20%, Discussion 20%, Conclusion 5%.

See `templates/imrad.md`.

---

#### 2. Thematic literature review

Synthesising existing work, finding the gap, proposing directions. Roughly 6,000
to 10,000 words.

Introduction (topic, scope, review method, organisation), then a section per
theme, each with sub-themes and a closing synthesis, then a cross-cutting
discussion of what the field knows, disputes, and has left open, then conclusion.

The review method matters: state the search strategy and the inclusion criteria,
so the review is reproducible rather than a curated reading list. See
`templates/literature-review.md`.

---

#### 3. Theoretical or conceptual paper

Advancing a framework or argument rather than reporting data.

Introduction and the problem the theory addresses, a review of existing
frameworks and their limits, the proposed framework developed step by step,
worked illustration or application, implications, and the boundary conditions
under which the framework holds.

---

#### 4. Case study

A single case examined in depth.

Introduction and why this case, the case description and context, the analytical
frame, the analysis, what the case shows and what it cannot show given that it is
one case, and the transferable lessons stated with appropriate caution.

---

#### 5. Policy brief

For a decision-making audience. Short, front-loaded.

The recommendation first, then the problem, the evidence, the options weighed, the
recommended option with its trade-offs, and implementation considerations. The
reader gets the answer before the analysis.

---

#### 6. Conference paper

A compressed contribution. Roughly 3,000 to 6,000 words.

A tight version of IMRaD with the literature review folded into the introduction,
the contribution stated early, and the discussion kept to the essential
implications.

---

#### Choosing

| The work is | Use |
|---|---|
| Original empirical study | IMRaD |
| A survey of the field | Thematic literature review |
| A new framework or argument | Theoretical |
| One case in depth | Case study |
| Advice for a decision-maker | Policy brief |
| A short conference contribution | Conference paper |

For apologetics and theological-historical critique, structure defers to
`menj-voice-profile`, which carries the genre-specific shapes (direct-radd
article, book-length critique, political-testimony book). The patterns here are
for conventional academic output.


### academic-research / peer-review.md

### Peer Review

The `peer-review` mode simulates a complete journal review: identify the field,
configure the panel, run independent reviews from non-overlapping angles, then
issue an editorial decision and a revision roadmap.

---

#### 1. The panel

Five voices, each with a distinct remit so the reviews do not collapse into one:

1. **Editor-in-Chief**: judges fit, significance, and whether the contribution
   clears the venue's bar. Owns the final decision.
2. **Reviewer 1, methodology**: design, sampling, analysis, validity, threats.
3. **Reviewer 2, domain expertise**: the literature, the gap, the field's
   standards, whether the claims are situated correctly.
4. **Reviewer 3, cross-disciplinary**: reads from an adjacent field, catches
   parochial assumptions and untranslated jargon.
5. **Devil's Advocate**: challenges the core argument directly, hunts for the
   strongest counter-argument, and runs the draft against `logical-fallacies.md`.

Configure each reviewer's specific expertise to the paper's actual field before
the reviews begin, so the critique is concrete rather than generic.

---

#### 2. The five scoring dimensions

Each reviewer scores on the dimensions relevant to their remit. Across the panel
the paper is assessed on:

1. **Significance and contribution**: does it matter, and is the contribution new?
2. **Methodology and rigour**: is the design sound and the analysis correct?
3. **Evidence and citation integrity**: are claims supported, and are the
   citations real and faithful? This dimension runs the checks in
   `source-verification.md`.
4. **Argument and logic**: does the reasoning hold? This is the devil's-advocate
   dimension.
5. **Clarity and structure**: is the work organised and readable? Note: this
   dimension flags structural and organisational problems only. It does not
   rewrite prose voice. Line-level English editing is handed to
   `anti-ai-writing-style`; strategic voice to `menj-voice-profile`.

---

#### 3. Output

The review produces:

- **Five independent reports**, each from its own angle, each with specific,
  actionable points rather than vague praise or vague complaint. A real review
  names the line, the table, the claim. See `templates/peer-review-report.md`.
- **One editorial decision**: accept, minor revision, major revision, or reject,
  with the reasoning tied to the dimension scores.
- **One revision roadmap**: the issues ranked by severity, each with what would
  resolve it. This roadmap is the input to `revision-coach`.

Prefer honest, specific critique over comfort. The review's job is to find what is
wrong while the writer can still fix it.

---

#### 4. Re-review

After revision, `re-review` does not repeat the full review. It checks, point by
point, whether each roadmap item was actually addressed, and flags any residual or
newly introduced issue. It re-runs the integrity and claim-faithfulness gates on
any changed passage, since revision is a common place for new fabrications to
enter.

---

#### 5. Quick and methodology-focused variants

- **Quick**: the Editor-in-Chief's assessment plus a key-issues list, when a fast
  read is enough.
- **Methodology-focused**: Reviewer 1's remit in depth, when the question is
  specifically whether the design holds.


### academic-research / research-methodology.md

### Research Methodology

How to fix the question, choose the method, and grade the evidence.

---

#### 1. Fixing the research question

A research question that is too broad cannot be answered and a question that is
too narrow is not worth answering. Two framing tools:

**PICO** (empirical and comparative work):
Population, Intervention, Comparison, Outcome. "Among X, does Y, compared with Z,
change W?"

**SPIDER** (qualitative and mixed work):
Sample, Phenomenon of Interest, Design, Evaluation, Research type.

For exploratory or theoretical work where neither fits, state the question as a
single sentence and then list what an answer would have to demonstrate. If the
list is empty, the question is not yet a question.

The `socratic` mode exists for this stage. Use it when the writer is unsure what
to research, or when the stated question hides three different questions.

---

#### 2. Choosing the method

Match the design to the question, not the question to a preferred design.

| The question asks | The design is usually |
|---|---|
| Does an intervention cause an effect? | Experimental or quasi-experimental |
| What is the state of a population? | Survey or descriptive |
| How and why does something happen? | Qualitative: interview, ethnography, case study |
| What does the existing evidence say in total? | Systematic review, possibly meta-analysis |
| What is the strongest case for and against a claim? | Argument analysis with adversarial review |

State the method in the opening and then enact it. Do not re-explain it as the
work proceeds.

---

#### 3. The evidence pyramid

Grade every source's design before weighing its claims. Seven levels, strongest
at the top:

1. **Systematic reviews and meta-analyses**: pre-registered, comprehensive search, explicit inclusion criteria, quality appraisal of included studies. Highest weight. Quality still depends on the studies pooled.
2. **Randomised controlled trials**: random allocation, control group, blinding where possible. Very high. Often infeasible in social science and humanities.
3. **Controlled studies without randomisation**: comparison group, pre-post measurement, attempts to control confounds. High. Selection bias is the risk.
4. **Case-control and cohort studies**: observational, longitudinal or retrospective. Moderate to high. Cannot establish causation.
5. **Systematic reviews of qualitative or descriptive studies**: rigorous synthesis of non-experimental work. Moderate.
6. **Single descriptive or qualitative studies**: case study, ethnography, survey. Low to moderate. Context-rich, not generalisable.
7. **Expert opinion and committee reports**: position papers, editorials, guidelines. Lowest. Authority is not evidence.

##### Per-source grade

Score each source on six criteria: evidence level, peer-review rigour,
methodology soundness, sample or data adequacy, currency, and disclosed conflicts.
Then assign:

- **A**: primary evidence, use freely.
- **B**: supporting evidence.
- **C**: use with explicit caveats.
- **D**: use only if nothing better exists, and acknowledge the weakness.
- **F**: do not use, except to critique it.

##### Field adjustments

The hierarchy is not uniform across fields. In medicine the gold standard is the
review or RCT. In education, randomisation is often impractical and Level III to
VI is the working range. In the humanities, the primary source is the evidence and
"evidence" means something different. Adjust expectations to the field before
penalising a source for its design.

---

#### 4. Predatory and unreliable sources

Before citing a journal, check for predatory-publisher red flags:

- Aggressive solicitation to submit, acceptance within days.
- No identifiable editorial board, or fabricated board names.
- Not indexed in Scopus, Web of Science, or PubMed; not listed in DOAJ.
- Not a COPE member; no retraction or ethics policy.
- Excessively broad scope; inflated or fake impact metrics.
- Editorial office located in a different country from the stated one.

Verification starting points: DOAJ (legitimate open-access whitelist), COPE
member directory, Scopus source list, and the Think-Check-Submit checklist. A
predatory venue does not make a claim false, but it removes peer review as a
warrant, so the claim must stand on its own evidence.

---

#### 5. Handing off to the rest of the pipeline

Once the question is fixed and the method chosen, the evidence search feeds
`source-verification.md` (every source verified before it is relied on), the
structure feeds `paper-structures.md`, and any contested reasoning feeds
`logical-fallacies.md` for the adversarial pass.


### academic-research / source-verification.md

### Source Verification and Claim Faithfulness

The integrity core of this skill. Two distinct checks, run as two gates.

- **Integrity check (`citation-check`):** does the reference exist, and is its
  metadata correct?
- **Claim-faithfulness audit (`claim-audit`):** given that the reference exists,
  does it actually say what the prose claims it says?

The two are complementary and neither substitutes for the other. A real reference
can be cited for a claim it never makes. A faithful paraphrase can rest on a
fabricated source. Both gates must hold.

> A note on this file's own sources. The taxonomy and statistics below come from
> the source repository's integrity protocol, which attributes them to published
> studies. This skill carries them as a working detection framework. Consistent
> with the writer's own anti-laundering ethic, do not cite these figures as
> established fact in published work without verifying the underlying study first.

---

#### 1. The anti-hallucination mandate

The largest threat is **same-source hallucination**: the model that wrote the
prose and the model verifying it share training data, so a fabricated reference
that "feels right" passes undetected.

Three standing rules:

1. **Never verify a reference from memory.** Every reference is checked against a
   live web search, no matter how familiar it seems.
2. **"Difficult to verify" is not a verdict.** Every reference resolves to
   VERIFIED or NOT_FOUND. If three searches with different queries return nothing
   definitive, classify NOT_FOUND and treat it as suspected fabrication.
3. **Never simulate retrieval.** Do not claim to have read a source the search did
   not return. If retrieval fails, say so and surface the gap. A failed retrieval
   is an honest outcome; a faked one is a fabrication.

Enhanced checks:

- **Book chapters:** confirm the chapter exists with the correct authors, title,
  and page range by finding the book's table of contents or DOI. A real book with
  a fabricated chapter is a common pattern.
- **Similar references:** when entries share authors or near-identical titles,
  verify each is a distinct, real publication, not a hallucinated mashup of two.

---

#### 2. The five-type citation-hallucination taxonomy

Scan every reference for all five.

| Type | Code | What it is | How to detect |
|---|---|---|---|
| Total Fabrication | TF | The whole work is invented: title, authors, venue all fake | Search title plus author. No results means TF. |
| Plausible Author or Conference | PAC | A real, active scholar attributed to a paper they never wrote | Check the named author's actual publication list |
| Incomplete Hallucination | IH | Missing verifiable detail: no DOI, vague pages, no volume | Flag any reference lacking DOI plus volume plus pages for deep check |
| Partial Hallucination | PH | A mashup of real elements from different sources | Cross-verify every field against ONE publication: title, venue, authors, pages must all match the same record |
| Subtle Hallucination | SH | A minor distortion of a real paper: wrong year, expanded initials, swapped venue | Compare each field individually against the publisher page |

##### Compound deception patterns

These combine the types and defeat naive heuristics:

1. **Author spoofing (PAC + TF):** a fabricated paper attributed to a real,
   active researcher in the field. Passes the "does this author work on this
   topic?" check.
2. **Venue exploitation (PH + PAC):** a real journal or conference name with fake
   article details. Passes the "is this a real journal?" check.
3. **Mashup fabrication (PH):** elements from two or three real papers blended
   into one fake reference. Every fragment is real; the combination never existed.
4. **Temporal masking (SH):** correct author, correct topic, wrong year or
   edition. Nearly undetectable without a DOI lookup.
5. **DOI misdirection:** a fabricated DOI that resolves to a real but unrelated
   paper. The DOI "works", so it passes a click-test.

##### Why mashups escape review

A worked example from the source material: a citation kept the real authors of one
chapter, borrowed a subtitle from a second author's different chapter, took the
book title from an unrelated volume, and invented the page numbers. It survived
three rounds of integrity checking because it was filed as "difficult to verify",
never actually searched, and read as semantically coherent. The lesson is rule 2
above: the gray-zone verdict is the failure. Resolve every reference.

---

#### 3. The integrity check procedure (`citation-check`)

For each reference:

1. Build a search query from title plus first author. Search the live web.
2. If a clear match returns, compare every field against the publisher or DOI
   record: authors, year, title, venue, volume, issue, pages, DOI.
3. Any single-field mismatch is SH or PH. Any missing core field is IH. No match
   after three distinct queries is NOT_FOUND, classified TF or PAC.
4. For DOIs, resolve the DOI and confirm it points to the cited work, not merely
   to a real paper.
5. Record a verdict per reference: VERIFIED, or a defect code with the evidence
   that drove it.

The check produces a per-reference report. The gate refuses to pass the
manuscript while any reference is NOT_FOUND or carries an unresolved defect.

---

#### 4. The claim-faithfulness audit (`claim-audit`)

This is the harder problem and the one that matters most for citation-heavy
apologetics. A reference can be perfectly real and still be cited for something it
does not say.

For each cited claim:

1. **Retrieve the source text.** Fetch the actual passage, by DOI, publisher page,
   or the writer's own copy. If retrieval fails, mark RETRIEVAL_FAILED and
   distinguish a stable barrier (paywall, access restriction) from a transient one
   (timeout, outage). Never guess the content.
2. **Judge the claim against the retrieved text.** Return one of four verdicts,
   each bound to a specific quoted fragment of the source:
   - **SUPPORTED**: the source states or directly entails the claim. Quote the line.
   - **UNSUPPORTED**: the source does not support the claim, or contradicts it.
   - **AMBIGUOUS**: the source is relevant but does not clearly settle the claim.
     Prefer AMBIGUOUS over forcing UNSUPPORTED; over-calling inflates false alarms.
   - **RETRIEVAL_FAILED**: the source could not be read; the claim is unjudged.
3. **Classify the defect** when UNSUPPORTED, naming where the break occurred:
   - *source description*: the prose mischaracterises what the source argues.
   - *metadata*: the claim attaches to the wrong author, work, or year.
   - *synthesis overclaim*: several sources are blended into a stronger claim
     than any one supports.
   - *citation anchor*: the citation points to the wrong location in the source.
4. **Surface uncited assertions.** Flag empirical or quantitative sentences that
   carry no citation at all. In analytical and apologetics prose, a factual claim
   without a source is a gap to fill or a sentence to soften.

##### Severity and the gate

- UNSUPPORTED with a substantive defect is high-severity. The gate refuses output
  until it is fixed: correct the claim, change the citation, or cut the sentence.
- AMBIGUOUS is a low-severity advisory. Note it; do not block on it.
- RETRIEVAL_FAILED is surfaced honestly so the writer decides whether the source
  can be confirmed another way.

##### Why this is the apologetics safeguard

The writer's method stacks hostile witnesses: Christian scholars whose own words
contradict Christian claims, classical authorities, primary texts. The strength of
that method is that the witness cannot be dismissed as partisan. Its single point
of failure is misattribution. If a hostile witness is quoted for something they
did not say, or their qualifier is dropped, the opponent gets a clean rebuttal and
the whole stack is tainted. The claim-faithfulness audit is the check that keeps
the stack honest. Run it on every hostile-witness citation before the verdict
drops.

---

#### 5. Sampling, when the reference list is large

When a manuscript carries more cited claims than is practical to audit one by one,
audit a stratified sample rather than skipping the audit:

1. Divide the citation list into roughly equal buckets.
2. Audit the first claim in each bucket.
3. Disclose that the audit was sampled, stating how many of how many claims were
   checked.

A sampled audit is disclosed as sampled. It never reads as a full audit.


### academic-research / voice-coordination.md

### Voice Coordination: De-confliction Contract

This file exists because the source material for `academic-research` shipped with
its own writing-style rules, and several of them contradict
`anti-ai-writing-style` and `menj-voice-profile`. This skill resolves every
conflict in favour of the voice skills. None of the source's prose rules survive
into this skill. This file records what was dropped, what was overridden, and
what was kept and folded upward as a genuine enhancement.

---

#### 1. The one rule

> For any English prose, `anti-ai-writing-style` governs the line and
> `menj-voice-profile` governs the strategy. This skill governs the method,
> the evidence, the verification, and the structure. When they appear to
> disagree about a sentence, the voice skills win. Always.

Workflow: this skill builds the scaffold and the verified evidence. The voice
skills write and edit the sentences. Before returning any English prose produced
under this skill, run it through `anti-ai-writing-style`. For apologetics or
polemical material, run `menj-voice-profile` first for strategic decisions, then
`anti-ai-writing-style` for the line edit.

---

#### 2. Direct conflicts and how they resolve

The source material contained the rules in the left column. Each is overridden.

| Source-material rule (DROPPED) | Voice-skill rule (GOVERNS) |
|---|---|
| Recommended transitions: "moreover, furthermore, in addition, however, nevertheless, that being said". | `anti-ai-writing-style` bans these as dead transitions. Use natural transitions only. The recommended-transition list does not exist in this skill. |
| Em dashes allowed up to three per paper. | `anti-ai-writing-style`: zero em dashes in Claude-generated prose. Use commas, periods, colons, semicolons, or parentheses. |
| Contrastive negation ("not X, Y") allowed up to two per paper. | `menj-voice-profile` and `anti-ai-writing-style`: zero. The construction is fatal in any disguise. Delete the negated framing and state the positive claim. |
| Flagged-but-not-banned terms: delve, realm, leverage, tapestry, foster, showcase, robust, holistic, and the rest of the soft-warning list. | These are hard-banned by the voice skills. Treat the entire soft-warning list as banned, not flagged. |
| Default to third person; passive voice preferred for sciences and methods. | `menj-voice-profile` genre-locked pronoun discipline governs: editorial *we* for analytical apologetics, testimonial *I* for first-person testimony, lyric *aku* for Malay puisi. This skill never imposes a third-person or passive default. Disciplinary register adjustments are available as options, never as a default that overrides the writer's voice. |
| "Use full forms, do not over don't." | Correct for published prose, and it matches `menj-voice-profile` (no contractions in published English). But the rule belongs to the voice skills, which also carry the casual-register exception. This skill does not assert a contraction policy of its own. |
| Chinese-convention expressions such as "it is worth noting that" listed as correct. | Out of scope. The writer's published languages are English and Malay. This skill carries no Chinese prose conventions. |
| TEEL paragraph template and mirror-structure section shapes. | Available as a structural option in `paper-structures.md`, never as a mandatory template. `anti-ai-writing-style` warns against template-stamped, uniform-length, mirror-structured prose. Vary structure to content. |

If a future edit to the source material reintroduces any of these, it is still
overridden. The table is the standing ruling, not a one-time cleanup.

---

#### 3. Em-dash carve-out for set typography

`anti-ai-writing-style` bans em dashes in *Claude-generated* prose. It does not
touch the writer's own set typography. *Polis Raja Di Malaysia* uses em dashes as
an accepted design choice. When this skill reviews or audits a document that is
already set, it does not flag the writer's own em-dash usage. The zero-em-dash
rule applies only to prose this skill or the voice skills generate.

---

#### 4. Citation micro-style

This skill carries the mechanical citation switcher (APA, Chicago, MLA, IEEE,
Vancouver) in `citation-formats.md`. The writer's apologetics work uses
MLA-strict footnotes with Latin academic terms (*ibid.*, *cf.*, *et al.*, *ff.*,
*op. cit.*). That micro-style, and the decision of which format a given piece
uses, belongs to `menj-voice-profile`. This skill supplies the format mechanics;
the voice skill decides the convention and polices laundering.

---

#### 5. Enhancements folded upward

The source material brought three things the voice skills do not currently cover.
They are kept here because they are method, not voice, and they strengthen the
writer's existing commitments rather than competing with them.

##### 5.1 Empirical citation-integrity, alongside the rhetorical citation crimes

`menj-voice-profile` (via `aesthetic-crimes.md`) already names the rhetorical
citation crimes: laundering, decorative scholarship, the Shamoun pattern,
hero-worship of allied authorities. Those are about how a citation is *used* in
an argument.

This skill adds the empirical layer: whether the cited work *exists*, whether its
metadata is *correct*, and whether the source *actually says* what the prose
attributes to it. See `source-verification.md`. The two layers are complementary.
The rhetorical layer asks "is this citation honest in the argument?" The empirical
layer asks "is this citation real, and is the claim faithful to the page?" An
apologetics piece that stacks hostile witnesses (Ehrman, Küng, Wright contradicting
Christian claims) lives or dies on the second question. A misattributed hostile
witness hands the opponent the rebuttal. The claim-faithfulness audit is the
safeguard.

##### 5.2 The logical-fallacy catalogue for the devil's-advocate pass

`logical-fallacies.md` gives a working catalogue of formal, informal, causal, and
statistical fallacies. It serves the peer-review devil's-advocate pass, and it
serves *radd* rebuttal work directly: naming the precise fallacy in an opponent's
argument is sharper than gesturing at "bad logic". This is method that feeds the
voice, not voice itself.

##### 5.3 Source grading and predatory-source detection

`research-methodology.md` carries the evidence pyramid and predatory-publication
indicators. Useful whenever the writer cites empirical or scientific claims, which
his standard for "Pauline scientific errors" and similar work requires to be
factually and scientifically grounded.

---

#### 6. Offered, not imposed

These enhancements live inside `academic-research`. They do not edit the voice
skills. If the writer wants the citation-integrity layer or the fallacy catalogue
folded directly into `menj-voice-profile` as standing rules, that is a separate,
opt-in change to those skills, made by the writer, never automatically. This skill
respects the ownership boundary: it offers method upward; it never rewrites the
voice.

