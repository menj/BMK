# Citation Integrity (Operational)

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

## 1. Why this matters most for the hostile-witness method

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

## 2. The two checks

**Existence and metadata.** Does the source exist, and is the reference correct?
**Faithfulness.** Given that it exists, does it actually say what the prose claims?

Neither substitutes for the other. A real source can be cited for a claim it never
makes (that is crime 3.1). A faithful paraphrase can rest on a source that was
never opened (that is crime 3.4 hiding crime 3.2).

---

## 3. The standing rules

1. **Never verify a citation from memory.** Check it against the live source, no
   matter how familiar. Familiarity is the trap that lets a plausible-but-false
   attribution pass.
2. **"Difficult to verify" is not a verdict.** Every reference resolves to verified
   or not-found. Not-found is suspected fabrication, never a quiet pass.
3. **Never simulate having read a source.** If the source cannot be retrieved, say
   so and flag the gap. A faked retrieval is itself a citation crime.

These three are the operational form of the defensive-scholarship ethic.

---

## 4. The mapping: each crime, and the check that catches it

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

## 5. The five empirical hallucination types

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

## 6. Procedure, in order

1. Build the citation stack as usual (menj-voice-profile §5.2).
2. Before the verdict, list every citation, marking hostile-witness citations.
3. For each: existence and metadata check, then faithfulness audit. Hostile
   witnesses get the surrounding-context check (crime 3.3) without exception.
4. Resolve every not-found and every UNSUPPORTED: correct the claim, change the
   source, or cut the sentence. No high-severity failure stands under the verdict.
5. If retrieval failed for a source the argument leans on, do not let it carry
   weight until it is confirmed another way.

The verdict drops only after the stack underneath it has survived this.
