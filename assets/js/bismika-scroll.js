/**
 * bismika-scroll.js
 *
 * Infinite scroll on archive pages and homepage grids.
 * Uses InfiniteScroll v5 + imagesLoaded v5 (both bundled in assets/js/).
 *
 * Selectors match the theme's PHP output:
 *   Container:  .bismika-grid, .bismika-archive-main
 *   Items:      .bismika-post-card
 *   Next link:  .bismika-pagination .next  (rendered by bismika_pagination())
 *
 * imagesLoaded fires after each page append to prevent grid layout
 * jumping before images have sized themselves.
 */

( function () {
    'use strict';

    // ── Helpers ────────────────────────────────────────────────────────────

    /**
     * Show a subtle loading indicator appended to the grid container.
     */
    function showLoader( container ) {
        var el = container.querySelector( '.bismika-scroll-loader' );
        if ( ! el ) {
            el = document.createElement( 'div' );
            el.className = 'bismika-scroll-loader';
            el.innerHTML = '<span></span><span></span><span></span>';
            container.appendChild( el );
        }
        el.style.display = 'flex';
    }

    function hideLoader( container ) {
        var el = container.querySelector( '.bismika-scroll-loader' );
        if ( el ) el.style.display = 'none';
    }

    /**
     * Re-run the category-into-meta-row script on newly appended cards.
     * Mirrors the logic in theme.js for posts loaded after the initial page.
     */
    function applyMetaRow( items ) {
        if ( ! items ) return;
        items.forEach( function ( card ) {
            var catLabel = card.querySelector( '.bismika-cat-label' );
            var metaRow  = card.querySelector( '.bismika-post-meta' );
            if ( catLabel && metaRow && ! metaRow.contains( catLabel ) ) {
                metaRow.insertBefore( catLabel, metaRow.firstChild );
            }
        } );
    }

    // ── Init on each grid ──────────────────────────────────────────────────

    function initGrid( grid ) {
        // Require InfiniteScroll and a visible "next page" link
        if ( typeof InfiniteScroll === 'undefined' ) return;

        var nextLink = document.querySelector( '.bismika-pagination .next' );
        if ( ! nextLink ) return;   // single-page result — nothing to scroll

        showLoader( grid );

        var infScroll = new InfiniteScroll( grid, {
            // Path: href of the pagination "next" link
            path:      '.bismika-pagination .next',
            // Selector for the items to append from each loaded page
            append:    '.bismika-post-card',
            // Don't use InfiniteScroll's built-in history (keeps URL clean)
            history:   false,
            // Status elements managed manually below
            status:    false,
            // Scroll threshold — load next page when N px from bottom.
            // Mobile connections are slower and the virtual keyboard can obscure
            // the bottom of the screen, so we load earlier on narrow viewports.
            scrollThreshold: window.innerWidth <= 767 ? 600 : 400,
        } );

        // ── After each page appends ──────────────────────────────────────

        infScroll.on( 'append', function ( response, path, items ) {
            hideLoader( grid );

            // Use imagesLoaded to wait for images before any layout shift
            if ( typeof imagesLoaded !== 'undefined' ) {
                imagesLoaded( grid, function () {
                    // Grid has re-laid itself — nothing extra needed for
                    // flexbox/CSS-grid layouts, but hook is here if needed
                } );
            }

            // Apply meta-row transform to new cards
            applyMetaRow( Array.from( items ) );
        } );

        // ── Loading states ───────────────────────────────────────────────

        infScroll.on( 'request', function () {
            showLoader( grid );
        } );

        infScroll.on( 'error', function () {
            hideLoader( grid );
        } );

        // ── Last page reached ────────────────────────────────────────────

        infScroll.on( 'last', function () {
            hideLoader( grid );
            // Add a subtle "end of results" note
            var end = document.createElement( 'p' );
            end.className = 'bismika-scroll-end';
            end.textContent = '\u2022 End of results \u2022';
            grid.parentNode.insertBefore( end, grid.nextSibling );
        } );

        // Hide the static pagination once InfiniteScroll is active
        var pagination = document.querySelector( '.bismika-pagination' );
        if ( pagination ) pagination.style.display = 'none';
    }

    // ── Entry point ────────────────────────────────────────────────────────

    document.addEventListener( 'DOMContentLoaded', function () {

        // Archive pages — the 3-col grid inside .bismika-archive-main
        var archiveGrid = document.querySelector(
            '.bismika-archive .bismika-archive-main .bismika-grid'
        );
        if ( archiveGrid ) {
            initGrid( archiveGrid );
            return;
        }

        // Homepage — Latest Rebuttals grid (second .bismika-grid on front-page)
        // Only activate on the homepage, not other templates
        if ( document.body.classList.contains( 'bismika-home' ) ) {
            var homeGrids = document.querySelectorAll( '.bismika-homepage .bismika-grid' );
            // Latest Rebuttals is the second grid (index 1) — first is editorial cards
            if ( homeGrids.length > 1 ) {
                initGrid( homeGrids[1] );
            }
        }

    } );

} )();
