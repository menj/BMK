/**
 * assets/js/footnotes.js: a note's text over its number (3.0.1).
 *
 * Pointer over, or keyboard focus on, a note number shows the note; on a
 * touch screen the number still jumps to the list of notes.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
( function () {
	'use strict';

	var tip = null;

	function show( a ) {
		var text = a.getAttribute( 'data-note' );
		if ( ! text ) {
			return;
		}
		if ( ! tip ) {
			tip = document.createElement( 'div' );
			tip.className = 'bismika-fn-tip';
			tip.setAttribute( 'role', 'tooltip' );
			document.body.appendChild( tip );
		}
		tip.textContent = text;
		tip.hidden = false;
		var r = a.getBoundingClientRect();
		var w = tip.offsetWidth;
		var left = Math.max( 16, Math.min( window.scrollX + r.left - w / 2, window.scrollX + document.documentElement.clientWidth - w - 16 ) );
		var top = window.scrollY + r.top - tip.offsetHeight - 10;
		if ( top < window.scrollY + 8 ) {
			top = window.scrollY + r.bottom + 10;
		}
		tip.style.left = left + 'px';
		tip.style.top = top + 'px';
	}

	function hide() {
		if ( tip ) {
			tip.hidden = true;
		}
	}

	if ( window.matchMedia && ! window.matchMedia( '(hover: hover)' ).matches ) {
		return;
	}
	document.addEventListener( 'mouseover', function ( e ) {
		var a = e.target.closest && e.target.closest( '.bismika-fn-ref' );
		if ( a ) {
			show( a );
		}
	} );
	document.addEventListener( 'mouseout', function ( e ) {
		if ( e.target.closest && e.target.closest( '.bismika-fn-ref' ) ) {
			hide();
		}
	} );
	document.addEventListener( 'focusin', function ( e ) {
		if ( e.target.classList && e.target.classList.contains( 'bismika-fn-ref' ) ) {
			show( e.target );
		}
	} );
	document.addEventListener( 'focusout', hide );
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key ) {
			hide();
		}
	} );
	window.addEventListener( 'scroll', hide, { passive: true } );
}() );
