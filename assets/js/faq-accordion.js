/**
 * assets/js/faq-accordion.js: the Rank Math FAQ as an accordion (3.0.100).
 * One answer open at a time; each question is a button with aria-expanded
 * and aria-controls. No jQuery.
 */
( function () {
	'use strict';
	var faq = document.getElementById( 'rank-math-faq' );
	if ( ! faq ) {
		return;
	}
	var items = faq.querySelectorAll( '.rank-math-list-item' );
	items.forEach( function ( item, n ) {
		var q = item.querySelector( '.rank-math-question' );
		var a = item.querySelector( '.rank-math-answer' );
		if ( ! q || ! a ) {
			return;
		}
		var id = 'bm-faq-' + ( n + 1 );
		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'bm-faq__btn';
		btn.id = id;
		btn.setAttribute( 'aria-controls', id + '-panel' );
		btn.setAttribute( 'aria-expanded', 'false' );
		while ( q.firstChild ) {
			btn.appendChild( q.firstChild );
		}
		q.appendChild( btn );
		a.id = id + '-panel';
		a.setAttribute( 'role', 'region' );
		a.setAttribute( 'aria-labelledby', id );
		a.hidden = true;
		btn.addEventListener( 'click', function () {
			var open = 'true' === btn.getAttribute( 'aria-expanded' );
			faq.querySelectorAll( '.bm-faq__btn[aria-expanded="true"]' ).forEach( function ( other ) {
				other.setAttribute( 'aria-expanded', 'false' );
				other.closest( '.rank-math-question' ).classList.remove( 'is-open' );
				document.getElementById( other.getAttribute( 'aria-controls' ) ).hidden = true;
			} );
			if ( ! open ) {
				btn.setAttribute( 'aria-expanded', 'true' );
				q.classList.add( 'is-open' );
				a.hidden = false;
			}
		} );
	} );
	faq.classList.add( 'bm-faq--ready' );
}() );
