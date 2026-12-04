---
name: academic-research
description: "Academic research method: question scoping, literature search and verification, systematic review, PRISMA, peer review, citation and claim auditing, paper structures, ethics. Defers prose voice."
---

# Academic Research: Method and Apparatus

The source of truth for Mohd Elfie Nieshaem Juferi's academic research workflow:
how to scope, search, verify, structure, review, audit, and finalise scholarly
work. Applied with judgment. Method over ceremony.

This skill governs **what the research process must do** and **what standards the
apparatus must meet**. It deliberately governs nothing about prose voice.

## When this triggers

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

## 0. Precedence and coordination (read first)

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

## 1. Modes

Pick the narrowest mode that fits. When ambiguous between a guided mode and a
full-execution mode, prefer the guided mode and confirm scope first.

### Research

| Mode | What it produces | Use when |
|---|---|---|
| `research` | Full research report with graded evidence and verified citations | A topic needs rigorous investigation from scratch |
| `quick-brief` | Short brief, 500 to 1,500 words | A fast, sourced orientation is enough |
| `lit-review` | Annotated bibliography plus thematic synthesis | The deliverable is a survey of existing work |
| `systematic-review` | PRISMA-structured review, optional meta-analysis | The question demands a reproducible, protocol-driven search |
| `fact-check` | Claim-by-claim verification report | A set of assertions needs checking against sources |
| `socratic` | Guided dialogue that helps fix the research question | The question itself is unsettled |

### Write

| Mode | What it produces | Use when |
|---|---|---|
| `write` | Full draft in the chosen structure | A paper needs drafting end to end |
| `outline` | Detailed outline plus evidence map | Structure and evidence allocation come first |
| `abstract` | Abstract plus keywords, bilingual on request | An abstract is needed alone |

### Review and audit

| Mode | What it produces | Use when |
|---|---|---|
| `peer-review` | Multi-reviewer report plus editorial decision and revision roadmap | A draft needs simulated peer review |
| `revision-coach` | Revision roadmap plus response-letter skeleton | Reviewer comments are in hand and need parsing |
| `citation-check` | Reference-existence and metadata verification report | Citations need confirming as real and correct |
| `claim-audit` | Claim-to-source faithfulness verdicts | The question is whether each source actually says what the prose claims |

### Finalise

| Mode | What it produces | Use when |
|---|---|---|
| `format-convert` | Reformatted document or converted citations | Output format or citation style must change |
| `disclosure` | AI-usage disclosure statement for a venue | A journal or venue requires it |
| `pipeline` | Orchestrated run across the stages below | The whole arc from question to finished manuscript is needed |

---

## 2. The pipeline (mode `pipeline`)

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

## 3. Reference files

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

## 4. What this skill refuses

Carried over from the source material, sharpened to fit:

1. **Verifying a citation from memory.** Every reference is checked against the live web. Familiarity is not verification. See `references/source-verification.md`.
2. **The verdict "difficult to verify".** Every reference resolves to verified or not-found. Not-found means suspected fabrication, not a pass.
3. **Simulating retrieval.** The skill never claims to have read a source the search did not actually return. If retrieval fails, it says so and surfaces the gap.
4. **Padding to length.** Word counts are allocations, not quotas. Shorter and verified beats longer and unsourced.
5. **Importing a competing prose voice.** This skill never overrides the voice skills on any sentence-level or strategic-voice decision.

---

## 5. If everything else is forgotten

Three things to keep:

1. **Method is owned here; voice is owned by the voice skills.** Never let this skill's source material override anti-ai-writing-style or menj-voice-profile on prose.
2. **Every citation is verified against the source, and every cited claim is checked for faithfulness to what the source actually says.** This is the load-bearing safeguard, and it serves the apologetics ethic directly: no laundering, no decorative scholarship, no misrepresented hostile witness.
3. **The three gates hold.** Integrity, then claim-faithfulness, before and after review. A manuscript does not ship past an unresolved high-severity failure.
