/**
 * assets/js/sitemap.js: the filter box on the Sitemap and Glossary pages (3.0.2).
 * Hides entries that do not contain every word typed (and, on the
 * glossary, that are not of the kind picked), and letters and sections
 * left empty. Markup: bismika_tidy_rm_sitemap() in inc/content-fixes.php
 * and patterns/glossary-index.php.
 */
( function () {
	'use strict';
	var box = document.querySelector( '.bm-index__q' );
	if ( ! box ) {
		return;
	}
	var root = box.closest( '.bm-index' );
	var none = root.querySelector( '.bm-index__none' );
	var items = Array.prototype.slice.call( root.querySelectorAll( '.bm-index__item, .bm-index__subitem' ) );
	var norm = function ( s ) {
		return ( s || '' ).toLowerCase().normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' );
	};
	items.forEach( function ( li ) {
		if ( ! li.hasAttribute( 'data-title' ) ) {
			var a = li.querySelector( 'a' );
			li.setAttribute( 'data-title', norm( a ? a.textContent : li.textContent ) );
		}
	} );
	var timer;
	var kind = '';
	function run() {
		var words = norm( box.value ).split( /\s+/ ).filter( Boolean );
		var shown = 0;
		var on = words.length > 0 || kind !== '';
		root.classList.toggle( 'is-filtering', on );
		items.forEach( function ( li ) {
			var t = li.getAttribute( 'data-title' );
			var ok = words.every( function ( w ) {
				return t.indexOf( w ) !== -1;
			} ) && ( ! kind || li.getAttribute( 'data-kind' ) === kind );
			li.hidden = ! ok;
			if ( ok ) {
				shown++;
			}
		} );
		/* A card stays while any of its sub-subjects matches. */
		root.querySelectorAll( '.bm-index__cards > .bm-index__subitem' ).forEach( function ( card ) {
			if ( card.querySelector( '.bm-index__subitem:not([hidden])' ) ) {
				card.hidden = false;
			}
		} );
		root.querySelectorAll( '.bm-index__group, .bm-index__section' ).forEach( function ( g ) {
			g.hidden = on && ! g.querySelector( '.bm-index__item:not([hidden]), .bm-index__subitem:not([hidden])' );
		} );
		none.hidden = shown > 0 || ! on;
	}
	/* Glossary: the figures pick one kind of term; a second press shows all again. */
	root.querySelectorAll( '.bm-gloss__kind' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			kind = kind === btn.getAttribute( 'data-kind' ) ? '' : btn.getAttribute( 'data-kind' );
			root.querySelectorAll( '.bm-gloss__kind' ).forEach( function ( b ) {
				b.setAttribute( 'aria-pressed', b.getAttribute( 'data-kind' ) === kind ? 'true' : 'false' );
			} );
			run();
		} );
	} );
	box.addEventListener( 'input', function () {
		clearTimeout( timer );
		timer = setTimeout( run, 120 );
	} );
} )();
