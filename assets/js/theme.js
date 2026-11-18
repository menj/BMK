/**
 * Bismika Allahuma: theme.js
 *
 * 1. Search overlay. The masthead search button, any .bismika-search-toggle
 *    link and the "/" key open #bismika-search; Esc, the close button or a
 *    click on the backdrop close it. Focus moves to the field on open, is
 *    trapped inside while open, and returns to the opener on close.
 *    Without JavaScript the button is a link to the search page.
 * 2. Back to top. Smooth scroll unless the reader prefers reduced motion.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */
( function () {
	'use strict';

	var overlay = document.getElementById( 'bismika-search' );
	var opener = null;

	function focusables() {
		return overlay.querySelectorAll( 'a[href], button:not([disabled]), input:not([disabled])' );
	}

	function setExpanded( value ) {
		document.querySelectorAll( '.bismika-search-toggle[aria-controls]' ).forEach( function ( el ) {
			el.setAttribute( 'aria-expanded', value ? 'true' : 'false' );
		} );
	}

	function open( trigger ) {
		if ( ! overlay || overlay.classList.contains( 'is-open' ) ) {
			return;
		}
		opener = trigger || document.activeElement;
		overlay.classList.add( 'is-open' );
		overlay.setAttribute( 'role', 'dialog' );
		overlay.setAttribute( 'aria-modal', 'true' );
		overlay.setAttribute( 'aria-label', overlay.querySelector( 'h2' ) ? overlay.querySelector( 'h2' ).textContent : 'Search' );
		document.documentElement.classList.add( 'bismika-noscroll' );
		setExpanded( true );
		var field = overlay.querySelector( 'input[type="search"]' );
		if ( field ) {
			window.setTimeout( function () { field.focus(); }, 30 );
		}
	}

	function close() {
		if ( ! overlay || ! overlay.classList.contains( 'is-open' ) ) {
			return;
		}
		overlay.classList.remove( 'is-open' );
		document.documentElement.classList.remove( 'bismika-noscroll' );
		setExpanded( false );
		if ( opener && typeof opener.focus === 'function' ) {
			opener.focus();
		}
	}

	if ( overlay ) {
		document.addEventListener( 'click', function ( e ) {
			var toggle = e.target.closest( '.bismika-search-toggle, .bismika-search-link' );
			if ( toggle ) {
				e.preventDefault();
				open( toggle );
				return;
			}
			if ( e.target.closest( '[data-bismika-close]' ) || e.target === overlay ) {
				e.preventDefault();
				close();
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			var tag = ( e.target.tagName || '' ).toLowerCase();
			var typing = tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable;

			if ( e.key === '/' && ! typing && ! e.metaKey && ! e.ctrlKey && ! e.altKey ) {
				e.preventDefault();
				open( null );
				return;
			}
			if ( ! overlay.classList.contains( 'is-open' ) ) {
				return;
			}
			if ( e.key === 'Escape' ) {
				e.preventDefault();
				close();
				return;
			}
			if ( e.key === 'Tab' ) {
				var items = focusables();
				if ( ! items.length ) {
					return;
				}
				var first = items[ 0 ];
				var last = items[ items.length - 1 ];
				if ( e.shiftKey && document.activeElement === first ) {
					e.preventDefault();
					last.focus();
				} else if ( ! e.shiftKey && document.activeElement === last ) {
					e.preventDefault();
					first.focus();
				}
			}
		} );
	}

	/* Back to top */
	document.addEventListener( 'click', function ( e ) {
		var link = e.target.closest( '.bismika-totop' );
		if ( ! link ) {
			return;
		}
		e.preventDefault();
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );
		var target = document.getElementById( 'wp--skip-link--target' ) || document.querySelector( 'main' );
		if ( target ) {
			target.setAttribute( 'tabindex', '-1' );
			target.focus( { preventScroll: true } );
		}
	} );
}() );
