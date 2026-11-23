/**
 * assets/js/preferred-source.js: "Add as a preferred source" (3.0.17).
 *
 * Each button is a link to Google's preferences page for this site
 * (inc/preferred-source.php). Google's library is fetched only when a
 * reader points at, touches or focuses a button, in "manual" mode so it
 * draws nothing of its own; once it is ready, a click opens Google's
 * in-page flow instead of following the link. If the library has not
 * loaded, the link simply opens Google's page in a new tab.
 */
( function () {
	'use strict';
	var cfg = window.bismikaGps || { theme: 'light', lang: '' };
	var buttons = document.querySelectorAll( 'a[data-bismika-gps], a[href^="https://www.google.com/preferences/source"]' );
	if ( ! buttons.length ) {
		return;
	}
	var api = null;
	var asked = false;

	function load() {
		if ( asked ) {
			return;
		}
		asked = true;
		( self.PREFERRED_SOURCE = self.PREFERRED_SOURCE || [] ).push( function ( ps ) {
			var opts = { theme: cfg.theme };
			if ( cfg.lang ) {
				opts.lang = cfg.lang;
			}
			ps.init( opts );
			api = ps;
		} );
		var s = document.createElement( 'script' );
		s.async = true;
		s.src = 'https://news.google.com/swg/js/v1/publisher.js';
		s.setAttribute( 'preferred-sources-control', 'manual' );
		document.head.appendChild( s );
	}

	buttons.forEach( function ( a ) {
		[ 'pointerenter', 'touchstart', 'focus' ].forEach( function ( ev ) {
			a.addEventListener( ev, load, { once: true, passive: true } );
		} );
		a.addEventListener( 'click', function ( e ) {
			if ( api && 'function' === typeof api.addPreferredSource ) {
				e.preventDefault();
				api.addPreferredSource();
			}
		} );
	} );
}() );
