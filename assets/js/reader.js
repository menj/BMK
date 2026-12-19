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
		var art = document.querySelector( '.bismika-article .bismika-prose' ) || document.querySelector( '.bismika-article, article' ) || document.body;
		var tick = false;
		var draw = function () {
			tick = false;
			var r = art.getBoundingClientRect();
			var span = r.height - window.innerHeight;
			var p = span > 0 ? Math.min( 1, Math.max( 0, -r.top / span ) ) : ( r.bottom <= window.innerHeight ? 1 : 0 );
			bar.style.transform = 'scaleX(' + p + ')';
		};
		var req = function () { if ( ! tick ) { tick = true; window.requestAnimationFrame( draw ); } };
		window.addEventListener( 'scroll', req, { passive: true } );
		window.addEventListener( 'resize', req );
		req();
	}

	if ( cfg.top ) {
		var up = document.createElement( 'button' );
		up.type = 'button';
		up.className = 'bismika-top';
		up.setAttribute( 'aria-label', cfg.topLabel || 'Back to top' );
		up.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M12 19V6M6 12l6-6 6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		document.body.appendChild( up );
		var shown = false;
		var watch = function () {
			var on = window.pageYOffset > window.innerHeight;
			if ( on !== shown ) { shown = on; up.classList.toggle( 'is-on', on ); }
		};
		window.addEventListener( 'scroll', watch, { passive: true } );
		up.addEventListener( 'click', function () {
			var calm = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			window.scrollTo( { top: 0, behavior: calm ? 'auto' : 'smooth' } );
		} );
		watch();
	}

	if ( cfg.size ) {
		var head = document.querySelector( '.bismika-metabar' );
		if ( ! head ) { return; }
		var prose = document.querySelector( '.bismika-prose' );
		if ( ! prose ) { return; }
		var min = 16, max = 28;
		var saved = parseInt( store.get( 'bismikaTextSize' ), 10 );
		var wrap = document.createElement( 'div' );
		wrap.className = 'bismika-textsize';
		wrap.setAttribute( 'role', 'group' );
		wrap.setAttribute( 'aria-label', cfg.label || 'Text size' );
		var label = document.createElement( 'span' );
		label.className = 'bismika-textsize__label';
		label.textContent = cfg.label || 'Text size';
		wrap.appendChild( label );
		var value = document.createElement( 'output' );
		/* 3.0.345: the size is not shown; it is spoken to screen readers as it changes. */
		value.className = 'screen-reader-text';
		value.setAttribute( 'aria-live', 'polite' );

		function currentSize() {
			return parseFloat( window.getComputedStyle( prose ).fontSize );
		}

		function update() {
			var size = currentSize();
			if ( value.textContent !== size + 'px' ) {
				value.textContent = size + 'px';
			}
			smaller.disabled = size <= min;
			larger.disabled = size >= max;
		}

		function button( delta, text, name ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.textContent = text;
			b.setAttribute( 'aria-label', name || text );
			b.addEventListener( 'click', function () {
				var size = Math.max( min, Math.min( max, currentSize() + delta ) );
				root.style.setProperty( '--bismika-reader-size', size + 'px' );
				store.set( 'bismikaTextSize', String( size ) );
				update();
				if ( cfg.progress ) { req(); }
			} );
			wrap.appendChild( b );
			return b;
		}

		if ( saved >= min && saved <= max ) {
			root.style.setProperty( '--bismika-reader-size', saved + 'px' );
		}
		var smaller = button( -2, 'A−', cfg.smaller );
		wrap.appendChild( value );
		var larger = button( 2, 'A+', cfg.larger );
		/* 3.0.345: the end of the facts line under the bar; alone under the bar where there is none. */
		var facts = head.parentNode.querySelector( '.bismika-metafacts' );
		if ( facts ) {
			facts.appendChild( wrap );
		} else {
			wrap.className += ' bismika-textsize--alone';
			head.parentNode.insertBefore( wrap, head.nextSibling );
		}
		update();
		window.addEventListener( 'resize', update );
	}
}() );
