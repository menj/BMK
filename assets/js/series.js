/**
 * assets/js/series.js: the filter box on a response index (3.0.1).
 *
 * Typing narrows the list to responses whose title or summary holds every
 * word typed; sections with nothing left are hidden.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
( function () {
	'use strict';

	document.querySelectorAll( '[data-bismika-series]' ).forEach( function ( root ) {
		var input = root.querySelector( '[data-bismika-series-filter]' );
		var none = root.querySelector( '.bismika-series__none' );
		if ( ! input ) {
			return;
		}
		var items = Array.prototype.slice.call( root.querySelectorAll( '.bismika-series__item' ) );
		items.forEach( function ( li ) {
			li.setAttribute( 'data-text', li.textContent.toLowerCase().normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' ) );
		} );
		input.addEventListener( 'input', function () {
			var words = input.value.toLowerCase().normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' ).split( /\s+/ ).filter( Boolean );
			var shown = 0;
			items.forEach( function ( li ) {
				var text = li.getAttribute( 'data-text' );
				var hit = words.every( function ( w ) {
					return text.indexOf( w ) !== -1;
				} );
				li.hidden = ! hit;
				shown += hit ? 1 : 0;
			} );
			root.querySelectorAll( '.bismika-series__group' ).forEach( function ( g ) {
				g.hidden = ! g.querySelector( '.bismika-series__item:not([hidden])' );
			} );
			if ( none ) {
				none.hidden = shown > 0;
			}
		} );
	} );
}() );
