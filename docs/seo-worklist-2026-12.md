# December 2026 SEO implementation

Repository-side review of the 21-item owner-supplied worklist. This report does not publish the private Search Console export. Changes are staged for Site Setup 215 and must be checked against production after deployment.

| Item | Repository treatment / remaining verification |
| --- | --- |
| 1 | Guarded search titles, descriptions and direct-answer excerpts for the six priority reference articles. Review any editorially customised fields that Site Setup leaves untouched. |
| 2 | Al-Zutt title, description and summary cover the claim and spelling variants without sensational claims; featured in the Muhammad subject hub. Review the full article's existing links and variant coverage. |
| 3 | Deuteronomy: retain the established short slug; existing slug map handles the former long address. Test the actual 301 and final canonical. Do not merge distinct published posts automatically. |
| 4 | Sarah: retain /sister-of-abraham/ rather than restore the long historical slug. Test the alias. |
| 5 | Diatessaron: retain /diatessaron-and-the-gospels/; test the existing historical aliases and confirm only one indexable article. |
| 6 | Strip the specific answeringislam.blog referral from canonical values, without removing visit parameters or unrelated arguments. Avoid duplicate core/theme singular canonicals. |
| 7 | Targeted direct answers are journaled excerpts shown immediately below the existing H1. Unknown current excerpts are reported for editorial review. |
| 8 | Death of Muhammad remains a standalone article, linked to the subject hub and related biography pages. |
| 9 | Muhammad archive receives a curated first-page navigation list and article backlinks. Existing archive intro, heading and breadcrumb remain. Check term-level Rank Math index/sitemap settings on production; do not override global privacy settings. |
| 10 | Keep /life-of-muhammad/ and existing old-slug migration. Check the redirect. |
| 11 | Five pillars title, description and direct answer. |
| 12 | Banu Qurayza spelling and variants in title, description and excerpt; guarded H1 change. |
| 13 | Curated links resolve actual published permalinks and skip unlisted/password-protected/noindex content. Existing response indexes remain; verify relevance and add contextual editorial links to Sam Shamoun response pages where appropriate. |
| 14 | Existing homepage title and Organization graph retained. External sister-site links require changes on those sites. |
| 15 | Existing Rank Math/schema integration retained; verify Article, BreadcrumbList and actual author Person markup on production. No blanket FAQ schema or author replacement. |
| 16 | Meaning of Islam left unchanged pending a longer data period. |
| 17 | Existing author-archive 404/privacy and core users-sitemap suppression retained. Verify Rank Math sitemap output; do not suppress the glossary. |
| 18 | Field Core Web Vitals and PageSpeed testing require the deployed site. |
| 19 | Country-segmented CTR analysis belongs in Search Console; do not treat domestic clicks as self-clicks without evidence. |
| 20 | Crescent title/description/excerpt; existing heading IDs and body retained. Review H2 intent on the deployed article before making editorial changes. |
| 21 | Obtain a full three-month Search Console export before wider changes. |

## Deployment acceptance

1. Back up the database, deploy to staging, and run Appearance > Site Setup. Review the titles, descriptions and direct-answer report; manually approve unmatched editor values. Confirm Undo is available.
2. Verify titles and descriptions in rendered HTML; the selected titles omit the site-name suffix to fit the intended search snippet. Check that each page has one H1 and one canonical; test referral URLs and paginated archives.
3. Check old and current URLs with HTTP status and redirect-chain tests. Each valid historical URL should redirect directly to its intended published destination. Investigate any distinct published article rather than force a merge.
4. Check subject archive links, breadcrumbs, Rank Math category sitemap and indexing, actual author entities and noindex exclusions. Check the live theme has not overridden the updated block patterns with saved templates.
5. Run PHP lint, WordPress staging integration and visual checks; confirm no warnings. Compare Google Search Console by page/query/country over 28- and 90-day windows after indexing. No ranking increase is promised.
