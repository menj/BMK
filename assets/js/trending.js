/**
 * assets/js/trending.js: the Trending topics row on one line (3.0.17).
 *
 * On wide screens the tags that would not fit are hidden, so the row ends
 * on a whole tag; on phones (under 700px) the row scrolls instead and every
 * tag stays. Re-measured when the window changes size.
 */
( function () {
	'use strict';
	var row = document.querySelector( '.bismika-trending__tags' );
	if ( ! row ) {
		return;
	}
	function fit() {
		var tags = row.querySelectorAll( 'a' );
		tags.forEach( function ( a ) {
			a.classList.remove( 'is-off' );
		} );
		if ( window.innerWidth < 700 ) {
			return;
		}
		var right = row.getBoundingClientRect().right + 0.5;
		tags.forEach( function ( a ) {
			if ( a.getBoundingClientRect().right > right ) {
				a.classList.add( 'is-off' );
			}
		} );
	}
	var t;
	window.addEventListener( 'resize', function () {
		clearTimeout( t );
		t = setTimeout( fit, 120 );
	} );
	if ( document.fonts && document.fonts.ready ) {
		document.fonts.ready.then( fit );
	}
	fit();
}() );
