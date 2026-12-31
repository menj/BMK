/* Graphic pictures: nothing loads until the reader opens an item; closing it unloads it. */
( function () {
	'use strict';
	document.querySelectorAll( '.bismika-graphic__item' ).forEach( function ( item ) {
		var frame = item.querySelector( '.bismika-graphic__frame' );
		item.addEventListener( 'toggle', function () {
			frame.textContent = '';
			if ( ! item.open ) {
				return;
			}
			var picture = document.createElement( 'picture' );
			var source = document.createElement( 'source' );
			var img = document.createElement( 'img' );
			source.type = 'image/webp';
			source.srcset = item.dataset.webp;
			img.alt = item.dataset.alt;
			img.width = Number( item.dataset.width );
			img.height = Number( item.dataset.height );
			img.decoding = 'async';
			picture.appendChild( source );
			picture.appendChild( img );
			img.src = item.dataset.fallback; // after the source is in place, so only one file loads
			frame.appendChild( picture );
		} );
	} );
}() );
