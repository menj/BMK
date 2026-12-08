/**
 * Bismika Allahuma: reader.js (3.0.282)
 * A reading progress bar, and text-size buttons whose choice stays in the browser.
 */
( function () {
	'use strict';
	var cfg = window.bismikaReader || {};
	var root = document.documentElement;
	var store = {
		get: function ( k ) { try { return window.localStorage.getItem( k ); } catch ( e ) { return null; } },
		set: function ( k, v ) { try { window.localStorage.setItem( k, v ); } catch ( e ) {} }
	};

	if ( cfg.progress ) {
		var bar = document.createElement( 'div' );
		bar.className = 'bismika-progress';
		bar.setAttribute( 'aria-hidden', 'true' );
		document.body.appendChild( bar );
		var art = document.querySelector( '.bismika-article, article' ) || document.body;
		var tick = false;
		var draw = function () {
			tick = false;
			var r = art.getBoundingClientRect();
			var span = r.height - window.innerHeight;
			var p = span > 0 ? Math.min( 1, Math.max( 0, -r.top / span ) ) : 0;
			bar.style.transform = 'scaleX(' + p + ')';
		};
		var req = function () { if ( ! tick ) { tick = true; window.requestAnimationFrame( draw ); } };
		window.addEventListener( 'scroll', req, { passive: true } );
		window.addEventListener( 'resize', req );
		draw();
	}

	if ( cfg.size ) {
		var head = document.querySelector( '.bismika-metabar' );
		if ( ! head ) { return; }
		var base = parseInt( window.getComputedStyle( document.querySelector( '.bismika-article__body, .entry-content, article' ) || document.body ).fontSize, 10 ) || 20;
		var min = 16, max = 28;
		var saved = parseInt( store.get( 'bismikaTextSize' ), 10 );
		var cur = saved >= min && saved <= max ? saved : base;
		var apply = function ( n ) {
			cur = Math.max( min, Math.min( max, n ) );
			root.style.setProperty( '--bismika-article-size', cur + 'px' );
			store.set( 'bismikaTextSize', String( cur ) );
		};
		if ( saved ) { apply( saved ); }
		var wrap = document.createElement( 'div' );
		wrap.className = 'bismika-textsize';
		wrap.setAttribute( 'role', 'group' );
		wrap.setAttribute( 'aria-label', cfg.label || 'Text size' );
		[ [ -2, 'A−', cfg.smaller ], [ 2, 'A+', cfg.larger ] ].forEach( function ( d ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.textContent = d[ 1 ];
			b.setAttribute( 'aria-label', d[ 2 ] || d[ 1 ] );
			b.addEventListener( 'click', function () { apply( cur + d[ 0 ] ); } );
			wrap.appendChild( b );
		} );
		head.parentNode.insertBefore( wrap, head.nextSibling );
	}
}() );
