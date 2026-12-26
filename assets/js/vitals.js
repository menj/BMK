/**
 * assets/js/vitals.js: the browser side of the Web Vitals feature (inc/web-vitals/web-vitals.php).
 * Collects the figures, and sends them once to the site when the page is hidden;
 * to Google Analytics as well where that is switched on.
 *
 * @package Bismika_Allahuma
 */
( function () {
	'use strict';
	var cfg = window.bismikaVitals;
	if ( ! cfg || ! window.webVitals ) {
		return;
	}
	var pending = {};
	var sent = {}; // Each measure counts once a visit.
	function analytics( m ) {
		var data = {
			value: Math.round( 'CLS' === m.name ? m.delta * 1000 : m.delta ),
			metric_id: m.id,
			metric_value: m.value,
			metric_rating: m.rating,
			non_interaction: true
		};
		if ( 'function' === typeof window.gtag ) {
			window.gtag( 'event', m.name, data );
		} else if ( window.dataLayer ) {
			data.event = m.name;
			window.dataLayer.push( data );
		}
	}
	function take( m ) {
		if ( ! sent[ m.name ] ) {
			pending[ m.name ] = m.value;
		}
		if ( cfg.analytics ) {
			analytics( m );
		}
	}
	[ 'onCLS', 'onINP', 'onLCP', 'onFCP', 'onTTFB' ].forEach( function ( f ) {
		window.webVitals[ f ]( take );
	} );
	/* Registered after the library's own listeners, so the last figures are in. */
	function flush() {
		if ( 'hidden' !== document.visibilityState || ! Object.keys( pending ).length ) {
			return;
		}
		var body = JSON.stringify( { d: window.matchMedia( '(max-width: 699px)' ).matches ? 'phone' : 'computer', m: pending } );
		Object.keys( pending ).forEach( function ( n ) {
			sent[ n ] = true;
		} );
		pending = {};
		if ( navigator.sendBeacon ) {
			navigator.sendBeacon( cfg.url, body );
		}
	}
	document.addEventListener( 'visibilitychange', function () {
		setTimeout( flush, 0 );
	} );
}() );
