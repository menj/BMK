# Source Verification and Claim Faithfulness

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

## 1. The anti-hallucination mandate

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

## 2. The five-type citation-hallucination taxonomy

Scan every reference for all five.

| Type | Code | What it is | How to detect |
|---|---|---|---|
| Total Fabrication | TF | The whole work is invented: title, authors, venue all fake | Search title plus author. No results means TF. |
| Plausible Author or Conference | PAC | A real, active scholar attributed to a paper they never wrote | Check the named author's actual publication list |
| Incomplete Hallucination | IH | Missing verifiable detail: no DOI, vague pages, no volume | Flag any reference lacking DOI plus volume plus pages for deep check |
| Partial Hallucination | PH | A mashup of real elements from different sources | Cross-verify every field against ONE publication: title, venue, authors, pages must all match the same record |
| Subtle Hallucination | SH | A minor distortion of a real paper: wrong year, expanded initials, swapped venue | Compare each field individually against the publisher page |

### Compound deception patterns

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

### Why mashups escape review

A worked example from the source material: a citation kept the real authors of one
chapter, borrowed a subtitle from a second author's different chapter, took the
book title from an unrelated volume, and invented the page numbers. It survived
three rounds of integrity checking because it was filed as "difficult to verify",
never actually searched, and read as semantically coherent. The lesson is rule 2
above: the gray-zone verdict is the failure. Resolve every reference.

---

## 3. The integrity check procedure (`citation-check`)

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

## 4. The claim-faithfulness audit (`claim-audit`)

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

### Severity and the gate

- UNSUPPORTED with a substantive defect is high-severity. The gate refuses output
  until it is fixed: correct the claim, change the citation, or cut the sentence.
- AMBIGUOUS is a low-severity advisory. Note it; do not block on it.
- RETRIEVAL_FAILED is surfaced honestly so the writer decides whether the source
  can be confirmed another way.

### Why this is the apologetics safeguard

The writer's method stacks hostile witnesses: Christian scholars whose own words
contradict Christian claims, classical authorities, primary texts. The strength of
that method is that the witness cannot be dismissed as partisan. Its single point
of failure is misattribution. If a hostile witness is quoted for something they
did not say, or their qualifier is dropped, the opponent gets a clean rebuttal and
the whole stack is tainted. The claim-faithfulness audit is the check that keeps
the stack honest. Run it on every hostile-witness citation before the verdict
drops.

---

## 5. Sampling, when the reference list is large

When a manuscript carries more cited claims than is practical to audit one by one,
audit a stratified sample rather than skipping the audit:

1. Divide the citation list into roughly equal buckets.
2. Audit the first claim in each bucket.
3. Disclose that the audit was sampled, stating how many of how many claims were
   checked.

A sampled audit is disclosed as sampled. It never reads as a full audit.
