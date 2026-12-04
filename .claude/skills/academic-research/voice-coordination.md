# Voice Coordination: De-confliction Contract

This file exists because the source material for `academic-research` shipped with
its own writing-style rules, and several of them contradict
`anti-ai-writing-style` and `menj-voice-profile`. This skill resolves every
conflict in favour of the voice skills. None of the source's prose rules survive
into this skill. This file records what was dropped, what was overridden, and
what was kept and folded upward as a genuine enhancement.

---

## 1. The one rule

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

## 2. Direct conflicts and how they resolve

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

## 3. Em-dash carve-out for set typography

`anti-ai-writing-style` bans em dashes in *Claude-generated* prose. It does not
touch the writer's own set typography. *Polis Raja Di Malaysia* uses em dashes as
an accepted design choice. When this skill reviews or audits a document that is
already set, it does not flag the writer's own em-dash usage. The zero-em-dash
rule applies only to prose this skill or the voice skills generate.

---

## 4. Citation micro-style

This skill carries the mechanical citation switcher (APA, Chicago, MLA, IEEE,
Vancouver) in `citation-formats.md`. The writer's apologetics work uses
MLA-strict footnotes with Latin academic terms (*ibid.*, *cf.*, *et al.*, *ff.*,
*op. cit.*). That micro-style, and the decision of which format a given piece
uses, belongs to `menj-voice-profile`. This skill supplies the format mechanics;
the voice skill decides the convention and polices laundering.

---

## 5. Enhancements folded upward

The source material brought three things the voice skills do not currently cover.
They are kept here because they are method, not voice, and they strengthen the
writer's existing commitments rather than competing with them.

### 5.1 Empirical citation-integrity, alongside the rhetorical citation crimes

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

### 5.2 The logical-fallacy catalogue for the devil's-advocate pass

`logical-fallacies.md` gives a working catalogue of formal, informal, causal, and
statistical fallacies. It serves the peer-review devil's-advocate pass, and it
serves *radd* rebuttal work directly: naming the precise fallacy in an opponent's
argument is sharper than gesturing at "bad logic". This is method that feeds the
voice, not voice itself.

### 5.3 Source grading and predatory-source detection

`research-methodology.md` carries the evidence pyramid and predatory-publication
indicators. Useful whenever the writer cites empirical or scientific claims, which
his standard for "Pauline scientific errors" and similar work requires to be
factually and scientifically grounded.

---

## 6. Offered, not imposed

These enhancements live inside `academic-research`. They do not edit the voice
skills. If the writer wants the citation-integrity layer or the fallacy catalogue
folded directly into `menj-voice-profile` as standing rules, that is a separate,
opt-in change to those skills, made by the writer, never automatically. This skill
respects the ownership boundary: it offers method upward; it never rewrites the
voice.
