# Ethics, Disclosure, and Systematic-Review Apparatus

Covers research ethics, AI-usage disclosure, the PRISMA apparatus for systematic
reviews, and preregistration.

---

## 1. Research-ethics checklist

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

## 2. AI-usage disclosure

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

## 3. PRISMA apparatus for systematic reviews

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

### AI disclosure within systematic reviews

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

## 4. Preregistration

For confirmatory empirical work, preregister the hypotheses, the design, the
sample size and stopping rule, and the analysis plan before collecting data. The
value is that it separates confirmatory tests from exploratory ones, which is the
defence against the Texas-sharpshooter and the goalpost-moving failures in
`logical-fallacies.md`. Exploratory analysis is legitimate; it is labelled
exploratory.
