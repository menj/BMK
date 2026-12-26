/**
 * assets/js/vitals.js: sends Core Web Vitals from real visits to Google Analytics (3.0.388).
 * One event per metric, named CLS, INP, LCP, FCP or TTFB. CLS is sent times 1000, as a whole number.
 *
 * @package Bismika_Allahuma
 */
( function () {
	'use strict';
	if ( ! window.webVitals ) {
		return;
	}
	function send( m ) {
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
	[ 'onCLS', 'onINP', 'onLCP', 'onFCP', 'onTTFB' ].forEach( function ( f ) {
		window.webVitals[ f ]( send );
	} );
}() );
