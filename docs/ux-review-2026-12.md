# Bismika Allahuma UI and reading experience

17 December 2026 · [Public site](https://bismikaallahuma.org/) · [Repository baseline](https://github.com/remotive-man/BMK/commit/c20087f2eaeb1c9d02563e5c2b404354dbe9d97a)

## What matters most

On a first visit from a phone, the language selector covered the cookie choices. On an article, the text controls appeared to work while the text stayed the same size. Both problems affected basic tasks. The next priority was finding a starting point among the 400 articles listed on the day of review.

The masthead, geometric pattern, serif type and navy and gold palette give the site a recognisable identity. The changes keep them, along with the editorial order, bylines and the three reader guides.

## Findings and changes in this branch

| Priority | What a reader encountered | Change |
| --- | --- | --- |
| High | At 320 and 390 px, tapping **Choose** could open the language list. The expanded preferences could exceed the screen height. | Put language selection at the top of the mobile menu. Keep the cookie panel scrollable, underline the policy link and focus the first adjustable setting on request. A new visit no longer focuses **Accept all**. |
| High | On the [Ahmed Deedat article](https://bismikaallahuma.org/ahmed-deedat/), two presses of **A+** left mobile prose at 18 px. | Use the actual article font size. Display the value, preserve the choice on reload and disable the buttons at 16 and 28 px. Reading progress ends with the prose, ahead of related links. |
| High | The [Bible archive](https://bismikaallahuma.org/bible/) and a long search term both forced sideways scrolling. | Wrap long category links and query headings inside the available width. Preserve the full names. |
| High | On mobile, Shift+Tab from the search close button targeted a fourth result that CSS hid. | Cycle through visible controls. Escape returns to the opener. Give flag-only language controls the names the translation plugin supplies. |
| Medium | At 390 px, the guides began about 9,860 px down the [homepage](https://bismikaallahuma.org/). | Add **Start here**, **The Latest** and **Topic Index** under the masthead. Each uses a native link to its section. |
| Medium | The header and section introduction occupied much of the first screen. Long summaries in the side column pushed the main headline below the viewport on smaller laptops. | Tighten the masthead and heading, improve contrast over the cover image and remove redundant links. At 1100 to 1359 px the side cards lead with headlines and bylines. |
| Medium | The mobile menu centred three levels of links. Some nested items showed arrows even though the links were already visible. | Align links to the left, indent subtopics, enlarge touch targets and keep the close control available while scrolling. |
| Medium | Search labelled the first match “Newest here”. A failed search gave advice without a direct route to the full list. | Show the subject of the first match. Offer **View all articles** when the [alphabetical index](https://bismikaallahuma.org/sitemap/) exists. Use the same label for that destination on the homepage. |
| Medium | Small dates and labels in Polemics, citation panels and reading recommendations had low contrast. | Darken the text and keep gold for decoration. |

## Measurements

The figures below compare the same captured content in Chromium. They measure layout and interaction.

| Check | Before | Revised preview |
| --- | ---: | ---: |
| Lead headline, distance from top at 390 px | 618 px | 504 px |
| Lead headline, distance from top at 1100 px | 1,138 px | 641 px |
| Lead headline, distance from top at 1440 px | 767 px | 716 px |
| Width of a no-results page on a 320 px screen | 460 px | 320 px |
| Width of the Bible archive on a 320 px screen | 382 px | 320 px |
| Article text after two presses of A+ at 390 px | 18 px | 22 px |

## Further recommendations

1. **Make guide addresses predictable.** The [For Muslims link](https://bismikaallahuma.org/for-muslims/) redirects to a URL about contributions. The page itself is the correct guide. Check the page ID, canonical URL, existing redirects and inbound links before changing that address. Keep the donation and contribution destinations separate.
2. **Test the long mobile menu with readers.** Ask a first-time visitor to find Qur’an Manuscripts and a returning reader to find the newest article. Record first taps, wrong turns and completion. If readers struggle with the subject list, try collapsible subtopics while retaining a separate link to each parent subject.
3. **Review unsuccessful searches.** Use aggregate search data if available. Check frequent spelling and transliteration variants against the archive before adding aliases. Compare zero-result rates and visits to articles from search.
4. **Check translations and ads on staging.** Confirm the Malay layout, the language control after plugin updates and the available space with real ad placements. Check whether readers can find the language option inside Menu.

## Verification and release

The review used public WordPress pages and local previews with the proposed CSS, JavaScript and pattern changes. The samples covered the homepage, an article, the Bible archive, the [Christian reader guide](https://bismikaallahuma.org/for-christians/), [search results](https://bismikaallahuma.org/search/jesus/), an empty result and the sitemap. The width sweep covered 26 sizes from 320 to 1920 px. The revised pages fit without horizontal page scrolling.

Keyboard checks covered forward and reverse tab order in search, Escape and focus return. Other checks covered section links, language selection, scrolling to the last menu entry, saving individual cookie choices and retaining the article size after a reload. Targeted axe checks covered sample pages and open menus, search and consent states. PHP 8.4 lint and JavaScript syntax checks passed. The WordPress block parser read the front-page template and seven changed patterns rendered with test data.

The site served assets marked **3.0.335**. GitHub main identified the theme as **3.0.333**. The original 11 stylesheets matched their live bundle entries after minification, and the three original scripts matched the live files. The server-side theme files still need comparison. This branch makes no database changes and leaves release numbers alone.

Before deployment, reconcile the production theme with GitHub, check any Site Editor overrides and preview the updated patterns on WordPress staging. Test iOS Safari and Android Chrome with the keyboard open. Use a fresh asset version for the release, refresh the integrity manifest after integration and purge the page cache. Production remains unchanged. Reader testing is still pending.
