/**
 * assets/js/search-address.js: the search form opens /search/term/ (3.0.339).
 *
 * A form whose only filled field is the search box goes straight to the
 * search address, so the site never redirects ?s=term: every 301 goes
 * through Rank Math. A term with a slash, or a form with other fields,
 * is submitted as it is.
 *
 * @package Bismika_Allahuma
 */
( function () {
	'use strict';
	var cfg = window.bismikaSearch;
	if ( ! cfg || ! cfg.base ) {
		return;
	}
	document.addEventListener( 'submit', function ( event ) {
		var form = event.target;
		if ( ! form || 'FORM' !== form.nodeName || ( form.method || 'get' ).toLowerCase() !== 'get' ) {
			return;
		}
		var box = form.querySelector( 'input[name="s"]' );
		if ( ! box ) {
			return;
		}
		var term = box.value.trim();
		if ( '' === term || -1 !== term.indexOf( '/' ) ) {
			return;
		}
		var others = Array.prototype.some.call( form.elements, function ( el ) {
			return el !== box && el.name && ! el.disabled && el.type !== 'submit' && el.type !== 'button' && '' !== el.value;
		} );
		if ( others ) {
			return;
		}
		event.preventDefault();
		window.location.assign( cfg.base + encodeURIComponent( term ) + '/' );
	} );
}() );
