/* Counts one view per visit, from the browser, so a cached page still counts. */
( function () {
	'use strict';
	if ( ! window.bismikaViews || ! window.fetch || navigator.webdriver ) { return; }
	var key = 'bm_viewed:' + window.bismikaViews.url;
	try { if ( sessionStorage.getItem( key ) ) { return; } sessionStorage.setItem( key, '1' ); } catch ( e ) {}
	var go = function () { fetch( window.bismikaViews.url, { method: 'POST', keepalive: true, credentials: 'omit' } ).catch( function () {} ); };
	/* A person scrolls or moves; a script that only loads the page does not. */
	var done = false;
	var once = function () { if ( done ) { return; } done = true; go(); };
	[ 'scroll', 'pointermove', 'keydown', 'touchstart' ].forEach( function ( ev ) { window.addEventListener( ev, once, { once: true, passive: true } ); } );
	setTimeout( function () { if ( document.visibilityState === 'visible' ) { once(); } }, 4000 );
} )();
