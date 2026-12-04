# Peer Review

The `peer-review` mode simulates a complete journal review: identify the field,
configure the panel, run independent reviews from non-overlapping angles, then
issue an editorial decision and a revision roadmap.

---

## 1. The panel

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

## 2. The five scoring dimensions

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

## 3. Output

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

## 4. Re-review

After revision, `re-review` does not repeat the full review. It checks, point by
point, whether each roadmap item was actually addressed, and flags any residual or
newly introduced issue. It re-runs the integrity and claim-faithfulness gates on
any changed passage, since revision is a common place for new fabrications to
enter.

---

## 5. Quick and methodology-focused variants

- **Quick**: the Editor-in-Chief's assessment plus a key-issues list, when a fast
  read is enough.
- **Methodology-focused**: Reviewer 1's remit in depth, when the question is
  specifically whether the design holds.
