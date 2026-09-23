/**
 * Bismika Allahuma — theme.js
 *
 * Core front-end JavaScript for the Bismika Allahuma child theme.
 * This file handles all interactive functionality and user interface enhancements.
 *
 * Features:
 *   0. DARK MODE TOGGLE
 *      - Reads saved preference from localStorage on load
 *      - Toggle button (.bismika-theme-toggle) switches between themes
 *      - Updates data-theme attribute on <html> element
 *      - Falls back to OS preference when no stored preference exists
 *      - Icon switching between sun/moon based on current state
 *
 *   1. STICKY HEADER
 *      - Shows sticky header when scrolling past main header
 *      - Smooth slide-down animation via CSS transitions
 *      - ARIA attributes for accessibility
 *
 *   2. MOBILE MENU TOGGLE
 *      - Hamburger menu button for mobile navigation
 *      - Toggle .is-open class on primary menu
 *      - Close on outside click and Escape key (WCAG 2.1)
 *
 *   3. NAV SEARCH DROPDOWN
 *      - Desktop search icon toggles dropdown
 *      - Close on outside click and Escape key
 *      - Focus management for accessibility
 *
 *   4. CATEGORY-INTO-META-ROW
 *      - Moves category labels inside post meta rows
 *      - Replicates Newspaper theme's layout pattern
 *
 *   5. SECTION TITLE ANIMATIONS
 *      - Adds ready class for CSS entrance animations
 *
 *   6. READING PROGRESS BAR (single posts only)
 *      - Thin bar at top showing scroll progress
 *      - Proportional filling based on article content
 *      - ARIA attributes for screen readers
 *
 *   7. BACK TO TOP BUTTON
 *      - Floating button appears after 1vh scroll
 *      - Smooth scroll to top animation
 *
 *   8. SHARE BAR COPY LINK
 *      - Copy article URL to clipboard
 *      - Visual feedback with success state
 *
 *   9. SHARE BAR MASTODON SHARE HANDLER
 *      - Prompt for Mastodon instance
 *      - Opens share dialog with custom URL
 *
 *  10. GLOSSARY MODAL
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.4.0 Added sticky header, mobile nav, search dropdown
 * @since   1.5.7 Added progress bar, back-to-top, share copy
 * @since   1.8.0 Added dark mode toggle, enhanced accessibility
 * @since   1.8.3 Fixed dark mode default to light, removed OS preference auto-detection
 */

  /* ── DARK MODE: Theme preference is applied in header.php inline script
   * (before first paint). The toggle handler below manages runtime switching.
   * ──────────────────────────────────────────────────────────────────────── */

  (function () {
      'use strict';

  /* ── i18n helper — use PHP-localised strings when available ── */
  var _i18n = (typeof bismikaI18n !== 'undefined') ? bismikaI18n : {};
  function _t(key, fallback) { return _i18n[key] || fallback; }

      function bismikaInit() {

          /* ─────────────────────────────────────────────────────
           * 0. DARK MODE — handled by inline script in header.php
           *    (event delegation on document, immune to DOM changes)
           *    Update icons on load to match current theme state.
           * ───────────────────────────────────────────────────── */
          var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
          document.querySelectorAll('.bismika-theme-toggle').forEach(function(toggle) {
              toggle.innerHTML = isDark
                  ? '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>'
                  : '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
          });

          /* ─────────────────────────────────────────────────────
         * 1. STICKY HEADER
         * The sticky header slides down from top: -80px to top: 0
         * via CSS transition when .is-sticky is added.
         * ───────────────────────────────────────────────────── */
        var header       = document.getElementById('masthead');
        var stickyHeader = document.getElementById('bismika-sticky-header');

        if (header && stickyHeader) {
            var headerHeight = header.offsetHeight;

            window.addEventListener('scroll', function () {
                if (window.scrollY > headerHeight) {
                    stickyHeader.classList.add('is-sticky');
                    stickyHeader.removeAttribute('aria-hidden');
                    stickyHeader.removeAttribute('inert');
                } else {
                    stickyHeader.classList.remove('is-sticky');
                    stickyHeader.setAttribute('aria-hidden', 'true');
                    stickyHeader.setAttribute('inert', '');
                }
            }, { passive: true });

            // Recalculate on resize (tablet rotation, window resize)
            window.addEventListener('resize', function () {
                headerHeight = header.offsetHeight;
            }, { passive: true });
        }

        /* ─────────────────────────────────────────────────────
         * 2. MOBILE MENU TOGGLE
         * Toggles .is-open on #primary-menu and updates
         * aria-expanded on the button. Also closes on outside click.
         * ───────────────────────────────────────────────────── */
        var toggle = document.querySelector('.bismika-menu-toggle');
        var menu   = document.getElementById('primary-menu');
        // The sticky header has a second .bismika-menu-toggle — keep both in sync.
        var allToggles = document.querySelectorAll('.bismika-menu-toggle');

        function setMenuState( open ) {
            allToggles.forEach(function(t) {
                t.setAttribute('aria-expanded', String(open));
            });
            if (open) {
                menu.classList.add('is-open');
            } else {
                menu.classList.remove('is-open');
            }
        }

        if (toggle && menu) {
            allToggles.forEach(function(t) {
                t.addEventListener('click', function () {
                    var expanded = menu.classList.contains('is-open');
                    var opening  = !expanded;
                    setMenuState(opening);

                    // WCAG 2.1 SC 2.1.1 — move focus to first menu item on open
                    if (opening) {
                        var firstLink = menu.querySelector('a, button');
                        if (firstLink) { setTimeout(function() { firstLink.focus(); }, 50); }
                    }
                });
            });

            // Close mobile menu on outside click
            document.addEventListener('click', function (e) {
                var clickedToggle = Array.from(allToggles).some(function(t) { return t.contains(e.target); });
                if (!clickedToggle && !menu.contains(e.target)) {
                    setMenuState(false);
                }
            });

            // Close mobile menu on Escape key (WCAG 2.1)
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && menu.classList.contains('is-open')) {
                    setMenuState(false);
                    toggle.focus(); // Return focus to main (non-sticky) toggle
                }
            });

            // Focus trap: keep Tab cycling within open menu on mobile
            menu.addEventListener('keydown', function (e) {
                if (e.key !== 'Tab' || !menu.classList.contains('is-open')) return;
                var focusable = Array.from(menu.querySelectorAll('a, button, input, [tabindex="0"]'))
                    .filter(function(el) { return !el.disabled && el.offsetParent !== null; });
                if (!focusable.length) return;
                var first = focusable[0];
                var last  = focusable[focusable.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            });
        }

        /* ─────────────────────────────────────────────────────
         * 3. SEARCH OVERLAY — keyboard shortcuts only
         * Click handlers are in header.php inline script (event delegation).
         * This section handles Escape to close and '/' to open.
         * ───────────────────────────────────────────────────── */
        var searchOverlay = document.getElementById('bismika-search-overlay');
        var searchInput   = document.querySelector('.bismika-search-input');

        function openSearch() {
            if (searchOverlay) {
                searchOverlay.classList.add('is-open');
                searchOverlay.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                setTimeout(function() { if (searchInput) searchInput.focus(); }, 100);
            }
        }

        function closeSearch() {
            if (searchOverlay) {
                searchOverlay.classList.remove('is-open');
                searchOverlay.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && searchOverlay && searchOverlay.classList.contains('is-open')) {
                closeSearch();
            }
            if (e.key === '/' && searchOverlay && !searchOverlay.classList.contains('is-open')) {
                if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    openSearch();
                }
            }
        });

        /* ─────────────────────────────────────────────────────
         * 3B. NAV SUB-MENU TOUCH SUPPORT
         * Standard :hover fails on mobile/tablets. This adds a
         * tap-to-open toggle for parent menu items.
         * ───────────────────────────────────────────────────── */
        var parentItems = document.querySelectorAll('.bismika-menu .menu-item-has-children > a');
        parentItems.forEach(function(item) {
            item.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024) { // Touch/Mobile breakpoint
                    var parent = item.parentElement;
                    if (!parent.classList.contains('is-submenu-open')) {
                        e.preventDefault();
                        // Close other open sub-menus first
                        document.querySelectorAll('.is-submenu-open').forEach(function(open) {
                            if (open !== parent) open.classList.remove('is-submenu-open');
                        });
                        parent.classList.add('is-submenu-open');
                    }
                }
            });
        });

        /* ─────────────────────────────────────────────────────
         * 4. CATEGORY-INTO-META-ROW
         * Original script (decoded from vc_raw_html base64 in
         * tdb_template_5173 of the Newspaper theme):
         *
         *   document.querySelectorAll(".td-editor-date").forEach(function (container) {
         *     const category = container.querySelector(".td-post-category");
         *     const authorDate = container.querySelector(".td-author-date");
         *     if (category && authorDate) {
         *       authorDate.appendChild(category);
         *     }
         *   });
         *
         * Adapted for classical PHP theme class names.
         * Moves .bismika-cat-label inside .bismika-post-meta.
         * ───────────────────────────────────────────────────── */
        document.querySelectorAll('.bismika-post-card').forEach(function (card) {
            var catLabel = card.querySelector('.bismika-cat-label');
            var metaRow  = card.querySelector('.bismika-post-meta');

            if (catLabel && metaRow && !metaRow.contains(catLabel)) {
                metaRow.insertBefore(catLabel, metaRow.firstChild);
            }
        });

        /* ─────────────────────────────────────────────────────
         * 5. SECTION TITLE UNDERLINE — mark as ready
         * Adds a class that CSS can use for entrance animations.
         * ───────────────────────────────────────────────────── */
        document.querySelectorAll('.bismika-section-title').forEach(function (el) {
            el.classList.add('bismika-section-title--ready');
        });

        /* ─────────────────────────────────────────────────────
         * 6. READING PROGRESS BAR (single posts only)
         * Injects a thin bar at the top of the viewport that
         * fills proportionally as the user scrolls the article.
         * ───────────────────────────────────────────────────── */
        if (document.body.classList.contains('bismika-single')) {
            var progressBar = document.createElement('div');
            progressBar.className = 'bismika-progress-bar';
            progressBar.setAttribute('role', 'progressbar');
            progressBar.setAttribute('aria-valuemin', '0');
            progressBar.setAttribute('aria-valuemax', '100');
            progressBar.setAttribute('aria-label', 'Reading progress');
            document.body.appendChild(progressBar);

            var articleContent = document.querySelector('.bismika-single-content');
            if (articleContent) {
                window.addEventListener('scroll', function () {
                    var rect = articleContent.getBoundingClientRect();
                    var articleTop = rect.top + window.scrollY;
                    var articleHeight = articleContent.offsetHeight;
                    var scrolled = window.scrollY - articleTop;
                    var pct = Math.min(100, Math.max(0, (scrolled / articleHeight) * 100));
                    progressBar.style.width = pct + '%';
                    progressBar.setAttribute('aria-valuenow', Math.round(pct));
                }, { passive: true });
            }
        }

        /* ─────────────────────────────────────────────────────
         * 7. BACK TO TOP BUTTON
         * Appears after scrolling past one viewport height.
         * ───────────────────────────────────────────────────── */
        var btt = document.createElement('button');
        btt.className = 'bismika-back-to-top';
        btt.setAttribute('aria-label', _t('backToTop', 'Back to top'));
        btt.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="18 15 12 9 6 15"/></svg>';
        document.body.appendChild(btt);

        window.addEventListener('scroll', function () {
            if (window.scrollY > window.innerHeight) {
                btt.classList.add('is-visible');
            } else {
                btt.classList.remove('is-visible');
            }
        }, { passive: true });

        btt.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        /* ─────────────────────────────────────────────────────
         * 8. SHARE BAR — COPY LINK HANDLER
         * ───────────────────────────────────────────────────── */
        var copyBtn = document.querySelector('.bismika-share-btn--copy');
        if (copyBtn) {
            copyBtn.addEventListener('click', function () {
                var url = copyBtn.getAttribute('data-url');
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(url).then(function () {
                        copyBtn.classList.add('is-copied');
                        setTimeout(function () { copyBtn.classList.remove('is-copied'); }, 2000);
                    });
                }
            });
        }

        /* ─────────────────────────────────────────────────────
         * 9. SHARE BAR — MASTODON SHARE HANDLER
         * ───────────────────────────────────────────────────── */
        var mastodonBtn = document.querySelector('.bismika-share-btn--mastodon');
        if (mastodonBtn) {
            mastodonBtn.addEventListener('click', function (e) {
                e.preventDefault();
                var url = mastodonBtn.getAttribute('data-mastodon-share');
                var title = mastodonBtn.getAttribute('data-mastodon-title');
                var instance = prompt(_t('mastodonPrompt', 'Enter your Mastodon instance (e.g., mastodon.social):'));
                if (instance) {
                    // Strip anything that is not a valid hostname character
                    // (letters, digits, hyphens, dots) before constructing the URL.
                    var safeInstance = instance.trim().replace(/[^a-zA-Z0-9.\-]/g, '');
                    if (!safeInstance) return;
                    var shareUrl = 'https://' + safeInstance + '/share?text=' + encodeURIComponent(title + ' ' + url);
                    window.open(shareUrl, '_blank', 'noopener,noreferrer');
                }
            });
        }

        /* ─────────────────────────────────────────────────────
         * 10. GLOSSARY MODAL
         * Opens glossary in modal overlay similar to search.
         * ───────────────────────────────────────────────────── */
        var glossaryTrigger = document.querySelector('.bismika-glossary-trigger');
        var glossaryUrl = glossaryTrigger ? glossaryTrigger.getAttribute('data-glossary-url') : '';

        if (glossaryTrigger && glossaryUrl) {
            // Create modal HTML structure
            var glossaryModal = document.createElement('div');
            glossaryModal.id = 'bismika-glossary-modal';
            glossaryModal.className = 'bismika-modal bismika-glossary-modal';
            glossaryModal.setAttribute('aria-hidden', 'true');
            glossaryModal.innerHTML = '<div class="bismika-modal__overlay"></div><div class="bismika-modal__content"><button type="button" class="bismika-modal__close" aria-label="Close glossary"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button><div class="bismika-modal__body"></div></div>';
            document.body.appendChild(glossaryModal);

            var modalBody = glossaryModal.querySelector('.bismika-modal__body');
            var closeBtn = glossaryModal.querySelector('.bismika-modal__close');
            var overlay = glossaryModal.querySelector('.bismika-modal__overlay');

            function openGlossaryModal() {
                glossaryModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                if (!modalBody.hasChildNodes()) {
                    var loadingP = document.createElement('p');
                    loadingP.className = 'loading';
                    loadingP.textContent = 'Loading glossary\u2026';
                    modalBody.appendChild(loadingP);
                    fetch(glossaryUrl + '?modal=1')
                        .then(function(response) { return response.text(); })
                        .then(function(html) {
                            var parser = new DOMParser();
                            var doc = parser.parseFromString(html, 'text/html');
                            var source = doc.querySelector('.bismika-glossary-page');
                            // Clear loading placeholder
                            while (modalBody.firstChild) { modalBody.removeChild(modalBody.firstChild); }
                            if (source) {
                                // Selectively import only known safe child nodes —
                                // avoids injecting arbitrary innerHTML from the fetched document.
                                var allowed = source.querySelectorAll('h1,h2,h3,h4,p,ul,ol,li,dl,dt,dd,a,strong,em,abbr,blockquote,table,thead,tbody,tr,th,td,div,span,section,article');
                                allowed.forEach(function(node) {
                                    if (node.parentNode === source) {
                                        modalBody.appendChild(document.importNode(node, true));
                                    }
                                });
                                if (!modalBody.hasChildNodes()) {
                                    modalBody.appendChild(document.importNode(source, true));
                                }
                            } else {
                                var errP = document.createElement('p');
                                errP.textContent = _t('errorGlossary', 'Error loading glossary.');
                                modalBody.appendChild(errP);
                            }
                        })
                        .catch(function() {
                            while (modalBody.firstChild) { modalBody.removeChild(modalBody.firstChild); }
                            var errP = document.createElement('p');
                            errP.textContent = 'Error loading glossary. ';
                            var link = document.createElement('a');
                            link.href = glossaryUrl;
                            link.textContent = _t('viewFullPage', 'View full page');
                            errP.appendChild(link);
                            modalBody.appendChild(errP);
                        });
                }
            }

            function closeGlossaryModal() {
                glossaryModal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            glossaryTrigger.addEventListener('click', function(e) {
                e.preventDefault();
                openGlossaryModal();
            });

            closeBtn.addEventListener('click', closeGlossaryModal);
            overlay.addEventListener('click', closeGlossaryModal);

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && glossaryModal.getAttribute('aria-hidden') === 'false') {
                    closeGlossaryModal();
                }
            });
        }

        /* ─────────────────────────────────────────────────────
         * 11. TOC MOBILE COLLAPSE
         * On screens ≤767px, the Table of Contents can occupy
         * 30-40% of the viewport on long articles. Mark it as
         * collapsible and collapsed by default; tapping the title
         * expands it. The CSS in mobile-fixes.css handles the
         * visual state via .is-collapsible and .is-open classes.
         * On desktop nothing changes — is-collapsible has no effect
         * above the 767px breakpoint in CSS.
         * ───────────────────────────────────────────────────── */
        var toc = document.querySelector('.bismika-toc');
        if (toc) {
            var tocTitle = toc.querySelector('.bismika-toc-title');
            var tocList  = toc.querySelector('.bismika-toc-list');

            if (tocTitle && tocList && window.innerWidth <= 767) {
                // Mark as collapsible and start collapsed
                toc.classList.add('is-collapsible');

                // Accessibility: wire up ARIA on the title
                var tocId = 'bismika-toc-list';
                tocList.id = tocId;
                tocTitle.setAttribute('role', 'button');
                tocTitle.setAttribute('tabindex', '0');
                tocTitle.setAttribute('aria-expanded', 'false');
                tocTitle.setAttribute('aria-controls', tocId);

                function toggleToc() {
                    var isOpen = toc.classList.toggle('is-open');
                    tocTitle.setAttribute('aria-expanded', String(isOpen));
                }

                tocTitle.addEventListener('click', toggleToc);
                tocTitle.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggleToc();
                    }
                });
            }
        }

      } // end bismikaInit

      // Run immediately if DOM already ready, otherwise wait for it
      if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', bismikaInit);
      } else {
          bismikaInit();
      }

}());
