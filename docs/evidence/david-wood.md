# David Wood index: evidence note (PR 172)

Archive folder: `docs/evidence/david-wood/` (off the web by `docs/.htaccess`).

## Archived originals

| File | What it is | sha256 |
|---|---|---|
| `gofundme-screenshot-2024-original.png` | Unredacted screenshot (1437 x 723) from the May 2024 Wayback capture of the old page | `76db86378a5b8887d9b36b83b19998842eb43fbbf8970cf5933b94398150aee4` |
| `gofundme-enmkf-reid-wood-retrieved-2026-12-01.html.gz` | The fundraiser page as retrieved 1 December 2026 | see file |

Held by the owner, not copied into the repository: the two SingleFile captures of the old page (Nov 2023, sha256 `e995b9c1…264bff`; May 2024, sha256 `2a5f433a…ea4be7`) and two further images from them (`cross-dresser.jpg` `6dce0a1b…0e0`; `terencat-akal.png` `4b3cfd7e…ae4b7`; 1 and 2 below).

## Fundraiser, from the page itself (retrieved 1 December 2026)

- Title: In Memory of Reid Wood (David & Marie Wood's son). Created 19 April 2023.
- Organiser line: "Jonathon McCray is organizing this fundraiser on behalf of Marie Wood." Story: "Jon McCray is organizing this fundraiser on behalf of David and Marie Wood."
- Stated need: two cemetery plots; "the cost of the plots, with the funeral, is a little under $20,000"; the request is to cover "Reid's funeral, burial, marker, and all the related expenses".
- Goal $20,000. Raised $214,702 (2024 capture); $215,557 from 4,510 donations (1 December 2026). Updates posted: 0.

## Classification

- **Verified:** everything in the list above; that the 2023 text of the old page said Wood "solicited funds for 'funeral expenses'".
- **Documented but partial:** the fundraiser was organised by a third party on behalf of the family (the story names both parents). No document located shows Wood posting the appeal himself.
- **Unanswered:** how funds beyond the $20,000 target were used; whether any accounting was published. The page carries no update. The search (fundraiser page and its update count, web search for statements) found none. It could not reach social posts, videos or private communications, so this is a limit of the search and not a finding about the funds.
- **Not published as fact:** that Wood "never disclosed", that he took a "money grab" (the 2023 image name), or any misuse. No source located supports them.
- **Editorial commentary:** the old page's wording "eyebrow-raising", "leverage this tragedy for financial gain" and its image name "money grab" is not carried over (owner's rule: no commentary of our own; no source for the motive).

## Revised item-by-item decisions (second reconsideration)

Mandatory restrictions found: none apply to these items. The platform restriction on content targeting a *private* individual does not cover Wood, a public figure. Every exclusion below is therefore a privacy consideration, insufficient evidence, or a discretionary editorial judgment, and is labelled so.

| Item | Provenance / context | Decision | Basis |
|---|---|---|---|
| Lingerie photograph (`cross-dresser.jpg`) | The old page used it as its featured image titled "david wood the cross-dresser". Its original source (who published it, when, where) is not recorded and could not be verified from the image. | Not republished. No reference possible without a source. | **Discretionary editorial judgment**, with **insufficient evidence** of provenance. No statement on the page depends on it. If the owner supplies the original public source (for example a video URL published by Wood), a nofollow contextual link to that source, naming the event it documents, can be added; republication would then be a separate decision. |
| Two photographs of the child (`terencat-akal.png`) | Frames of the child; source not recorded; the old page labelled them with the Malay phrase for "mentally handicapped". | Not republished. The photograph the family itself published on the fundraiser page is linked through the fundraiser link and appears in the screenshot with the face covered. | **Privacy** (a disabled child, now deceased) and **discretionary editorial judgment**; relevance to any stated fact is nil. Not a mandatory restriction. |
| GoFundMe screenshot, child's face | Published by the organiser on a public fundraiser page. | Face covered on the public page; unredacted original archived. | **Privacy / discretionary.** The covering removes none of the evidential content (title, goal, raised, count, organiser, beneficiary). The live source is linked, so any reader can see the original publication. |
| GoFundMe screenshot, two donors' names | Private individuals who gave $100 and $5 on a public list. | Covered; amounts and relative dates kept. | **Privacy** of third parties with no role in the subject. |
| "Funeral expenses" claim | The old page's 2023 text. | Present as an attributed statement beside the documentary facts. | Supported as a statement the old page made; not supported as a documented act by Wood (the organiser is McCray, on behalf of the family). |
| Accountability observation | Target $20,000; raised more than ten times that; no update on the page; no public accounting located. | **Added**, as figures and a stated search limit. | Legitimate public-accountability question stated as fact, without charging misconduct. |
| "Money grab", "eyebrow-raising", "never disclosed", "leverage this tragedy" | Old page wording. | Not published. | **Insufficient evidence** for motive or non-disclosure; the search limits are stated instead. |

## Archive security check (1 December 2026)

- The repository is private.
- `docs/.htaccess` denies all web access to the folder, which now holds `docs/evidence/`. Live probes of `/wp-content/themes/BMK/docs/ssot.md` and `/wp-content/themes/BMK/docs/evidence/david-wood.md` both returned 403. The evidence files are not on the live site yet, so the probe tests the directory rule and not the files; after the upload, check that `.../docs/evidence/david-wood/gofundme-screenshot-2024-original.png` returns 403.
- The rule is an Apache `.htaccess` rule. On a server that ignores `.htaccess` (nginx) it does not apply; the owner's existing practice for the SSOT is the same control.
