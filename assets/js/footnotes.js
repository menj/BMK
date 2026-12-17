/**
 * assets/js/footnotes.js: a note opens in a card under its number (3.0.1; 3.0.336).
 *
 * On a desktop, a click on a note number opens the note, with its links, in a card
 * that points at the number; a second click, Escape or a click elsewhere closes
 * it. The card also opens on hover and stays while the pointer is on it. Phones
 * and tablets keep the number as a link to the list. The note is read from the list of notes, so the card and the list always
 * agree; the number still leads to the list when scripts are off.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
( function () {
	'use strict';

	var pop = null;
	var body = null;
	var label = null;
	var current = null;
	var pinned = false;
	var openTimer = 0;
	var closeTimer = 0;

	/* Desktops only (owner's ruling, 2026-12-17): on a phone or a tablet the number still leads to the list. */
	if ( ! window.matchMedia || ! window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) {
		return;
	}

	function refFrom( el ) {
		return el && el.closest ? el.closest( 'a.bismika-fn-ref' ) : null;
	}

	/* The note's own text from the list, without its links back to the text. */
	function noteFor( a ) {
		var href = a.getAttribute( 'href' ) || '';
		var li = '#' === href.charAt( 0 ) ? document.getElementById( decodeURIComponent( href.slice( 1 ) ) ) : null;
		var frag = document.createElement( 'div' );
		if ( li ) {
			frag.innerHTML = li.innerHTML;
			frag.querySelectorAll( '.bismika-fn-back-wrap, .bismika-fn-back, a[href^="#fnref"], a[href$="-link"]' ).forEach( function ( n ) {
				n.remove();
			} );
			frag.querySelectorAll( '[id]' ).forEach( function ( n ) {
				n.removeAttribute( 'id' );
			} );
		}
		if ( ! frag.textContent.trim() ) {
			frag.textContent = a.getAttribute( 'data-note' ) || '';
		}
		return frag.textContent.trim() ? frag : null;
	}

	function build() {
		pop = document.createElement( 'div' );
		pop.className = 'bismika-fn-pop';
		pop.id = 'bismika-fn-pop';
		pop.setAttribute( 'role', 'dialog' );
		pop.hidden = true;
		label = document.createElement( 'div' );
		label.className = 'bismika-fn-pop__label';
		pop.appendChild( label );
		body = document.createElement( 'div' );
		body.className = 'bismika-fn-pop__body';
		pop.appendChild( body );
		document.body.appendChild( pop );
		pop.addEventListener( 'mouseenter', function () {
			clearTimeout( closeTimer );
		} );
		pop.addEventListener( 'mouseleave', function () {
			if ( ! pinned ) {
				later( close );
			}
		} );
	}

	function place() {
		if ( ! current || pop.hidden ) {
			return;
		}
		var r = current.getBoundingClientRect();
		var vw = document.documentElement.clientWidth;
		var w = pop.offsetWidth;
		var h = pop.offsetHeight;
		var mid = r.left + r.width / 2;
		var left = Math.max( 12, Math.min( mid - w / 2, vw - w - 12 ) );
		var below = r.bottom + 12 + h <= window.innerHeight || r.top - 12 - h < 0;
		var top = below ? r.bottom + 12 : r.top - 12 - h;
		pop.classList.toggle( 'is-above', ! below );
		pop.style.left = ( window.scrollX + left ) + 'px';
		pop.style.top = ( window.scrollY + top ) + 'px';
		pop.style.setProperty( '--bm-fn-caret', Math.max( 16, Math.min( mid - left, w - 16 ) ) + 'px' );
	}

	function open( a, pin ) {
		clearTimeout( closeTimer );
		var note = noteFor( a );
		if ( ! note ) {
			return;
		}
		if ( ! pop ) {
			build();
		}
		if ( current && current !== a ) {
			current.classList.remove( 'is-open' );
			current.setAttribute( 'aria-expanded', 'false' );
		}
		current = a;
		pinned = !! pin;
		body.innerHTML = '';
		body.appendChild( note );
		var num = ( a.textContent || '' ).replace( /[\[\]]/g, '' ).trim();
		label.textContent = num ? 'Note ' + num : 'Note';
		pop.setAttribute( 'aria-label', label.textContent );
		pop.hidden = false;
		a.classList.add( 'is-open' );
		a.setAttribute( 'aria-expanded', 'true' );
		a.setAttribute( 'aria-controls', 'bismika-fn-pop' );
		place();
	}

	function close() {
		clearTimeout( openTimer );
		if ( ! pop || pop.hidden ) {
			return;
		}
		pop.hidden = true;
		pinned = false;
		if ( current ) {
			current.classList.remove( 'is-open' );
			current.setAttribute( 'aria-expanded', 'false' );
		}
		current = null;
	}

	function later( fn ) {
		clearTimeout( closeTimer );
		closeTimer = setTimeout( fn, 220 );
	}

	document.addEventListener( 'click', function ( e ) {
		var a = refFrom( e.target );
		if ( a ) {
			e.preventDefault();
			if ( current === a && pinned ) {
				close();
			} else {
				open( a, true );
			}
			return;
		}
		if ( pop && ! pop.hidden && ! pop.contains( e.target ) ) {
			close();
		}
	} );

	document.addEventListener( 'mouseover', function ( e ) {
		var a = refFrom( e.target );
		if ( a && ! pinned ) {
			clearTimeout( openTimer );
			openTimer = setTimeout( function () {
				open( a, false );
			}, 120 );
		}
	} );
	document.addEventListener( 'mouseout', function ( e ) {
		if ( refFrom( e.target ) ) {
			clearTimeout( openTimer );
			if ( ! pinned ) {
				later( close );
			}
		}
	} );

	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && pop && ! pop.hidden ) {
			var back = current;
			close();
			if ( back ) {
				back.focus();
			}
		}
	} );

	window.addEventListener( 'resize', place, { passive: true } );
}() );
