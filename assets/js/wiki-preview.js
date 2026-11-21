/**
 * Bismika Allahuma: wiki-preview.js (3.0.1)
 *
 * Starts the bundled preview library on the article, with the settings from
 * Theme Options (bismikaWiki): links to Wikipedia and words marked with
 * data-wikipedia-preview open a preview card.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
( function () {
	'use strict';
	function start() {
		var o = window.bismikaWiki || {};
		var root = document.querySelector( '.bismika-prose' ) || document;
		if ( ! window.wikipediaPreview ) {
			return;
		}
		window.wikipediaPreview.init( {
			root: root,
			detectLinks: !! o.detectLinks,
			lang: o.lang || 'en',
			prefersColorScheme: o.scheme || 'light'
		} );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
}() );
