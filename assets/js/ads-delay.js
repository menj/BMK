/* assets/js/ads-delay.js: starts the held ad scripts (type="text/bm-delayed",
   see inc/ads-delay.php) at the first scroll, touch, key or pointer move,
   or after 20 seconds. */
( function () {
	var done = false, events = [ 'scroll', 'wheel', 'touchstart', 'pointerdown', 'keydown', 'mousemove' ];
	function go() {
		if ( done ) { return; }
		done = true;
		events.forEach( function ( e ) { window.removeEventListener( e, go, true ); } );
		Array.prototype.forEach.call( document.querySelectorAll( 'script[type="text/bm-delayed"]' ), function ( old ) {
			var s = document.createElement( 'script' );
			Array.prototype.forEach.call( old.attributes, function ( a ) {
				if ( 'type' !== a.name && 'data-bm-src' !== a.name ) { s.setAttribute( a.name, a.value ); }
			} );
			s.src = old.getAttribute( 'data-bm-src' );
			s.async = true;
			old.parentNode.replaceChild( s, old );
		} );
	}
	events.forEach( function ( e ) { window.addEventListener( e, go, { capture: true, passive: true } ); } );
	window.bismikaAdsStart = go;
	setTimeout( go, 20000 );
}() );
