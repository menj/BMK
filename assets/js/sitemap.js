/**
 * assets/js/sitemap.js: the filter box on the Sitemap page (3.0.2).
 * Hides titles that do not contain every word typed, and letters and
 * sections left empty. Markup: bismika_tidy_rm_sitemap() in inc/content-fixes.php.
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
	function run() {
		var words = norm( box.value ).split( /\s+/ ).filter( Boolean );
		var shown = 0;
		root.classList.toggle( 'is-filtering', words.length > 0 );
		items.forEach( function ( li ) {
			var t = li.getAttribute( 'data-title' );
			var ok = words.every( function ( w ) {
				return t.indexOf( w ) !== -1;
			} );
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
			g.hidden = words.length > 0 && ! g.querySelector( '.bm-index__item:not([hidden]), .bm-index__subitem:not([hidden])' );
		} );
		none.hidden = shown > 0 || ! words.length;
	}
	box.addEventListener( 'input', function () {
		clearTimeout( timer );
		timer = setTimeout( run, 120 );
	} );
} )();
