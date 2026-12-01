/**
 * Ad slots — fills theme-placed AdSense units (see inc/ads.php).
 *
 * Fills each .bismika-ad only when the AdSense script is actually on the
 * page. Site Kit leaves it out on 404s, outside production, for excluded
 * users, or when consent blocks it (type="text/plain"); in those cases the
 * reserved slots are removed so no empty boxes remain. Slots hidden at the
 * current viewport (zero width) are removed too, since AdSense cannot size
 * them. Exposes window.bismikaAds.fill( root ) for infinite scroll.
 *
 * @since 2.16.0
 */
( function () {
	'use strict';

	var SRC = 'pagead2.googlesyndication.com/pagead/js/adsbygoogle.js';

	function scriptIsLive() {
		/* 3.0.146: the library may be held back until the first interaction (inc/ads-delay.php). */
		if ( document.querySelector( 'script[type="text/bm-delayed"][data-bm-src*="' + SRC + '"]' ) ) {
			return true;
		}
		var s = document.querySelector( 'script[src*="' + SRC + '"]' );
		if ( ! s ) {
			return false;
		}
		var type = ( s.getAttribute( 'type' ) || '' ).toLowerCase();
		return '' === type || 'text/javascript' === type || 'application/javascript' === type;
	}

	function fill( root ) {
		var slots = ( root || document ).querySelectorAll( '.bismika-ad:not([data-ad-ready])' );
		if ( ! slots.length ) {
			return;
		}
		var live = scriptIsLive();

		Array.prototype.forEach.call( slots, function ( slot ) {
			if ( ! live || 0 === slot.offsetWidth ) {
				slot.parentNode.removeChild( slot );
				return;
			}
			slot.setAttribute( 'data-ad-ready', '' );
			try {
				( window.adsbygoogle = window.adsbygoogle || [] ).push( {} );
			} catch ( e ) {
				slot.parentNode.removeChild( slot );
			}
		} );
	}

	window.bismikaAds = { fill: fill };

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', function () { fill(); } );
	} else {
		fill();
	}
} )();
