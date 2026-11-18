/**
 * Bismika Allahuma: admin-options.js
 *
 * Tabs (click and arrow keys), remembers the tab across saves, dims the
 * custom colour pickers unless "Custom" is the chosen scheme, and keeps
 * each colour's hex label in step with its picker.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */
( function () {
	'use strict';

	var tabs = Array.prototype.slice.call( document.querySelectorAll( '.ba-tab' ) );
	var hidden = document.getElementById( 'ba_active_tab' );

	function activate( tab, focus ) {
		tabs.forEach( function ( t ) {
			var on = t === tab;
			t.classList.toggle( 'is-active', on );
			t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			t.setAttribute( 'tabindex', on ? '0' : '-1' );
			var panel = document.getElementById( 'tab-' + t.getAttribute( 'data-tab' ) );
			if ( panel ) {
				panel.classList.toggle( 'is-active', on );
			}
		} );
		if ( hidden ) {
			hidden.value = tab.getAttribute( 'data-tab' );
		}
		if ( focus ) {
			tab.focus();
		}
		if ( window.history && window.history.replaceState ) {
			var url = new URL( window.location.href );
			url.searchParams.set( 'tab', tab.getAttribute( 'data-tab' ) );
			window.history.replaceState( null, '', url );
		}
	}

	tabs.forEach( function ( tab, i ) {
		tab.setAttribute( 'tabindex', tab.classList.contains( 'is-active' ) ? '0' : '-1' );
		tab.addEventListener( 'click', function () { activate( tab, false ); } );
		tab.addEventListener( 'keydown', function ( e ) {
			var next = null;
			if ( e.key === 'ArrowRight' ) { next = tabs[ ( i + 1 ) % tabs.length ]; }
			if ( e.key === 'ArrowLeft' ) { next = tabs[ ( i - 1 + tabs.length ) % tabs.length ]; }
			if ( e.key === 'Home' ) { next = tabs[ 0 ]; }
			if ( e.key === 'End' ) { next = tabs[ tabs.length - 1 ]; }
			if ( next ) {
				e.preventDefault();
				activate( next, true );
			}
		} );
	} );

	/* Colour scheme: custom pickers matter only for "Custom". */
	var panel = document.getElementById( 'tab-colours' );
	function syncScheme() {
		if ( ! panel ) {
			return;
		}
		var checked = panel.querySelector( 'input[name="bismika_color_scheme"]:checked' );
		panel.classList.toggle( 'ba-custom-off', ! checked || checked.value !== 'custom' );
	}
	if ( panel ) {
		panel.addEventListener( 'change', function ( e ) {
			if ( e.target.name === 'bismika_color_scheme' ) {
				syncScheme();
			}
		} );
		panel.querySelectorAll( 'input[type="color"]' ).forEach( function ( input ) {
			input.addEventListener( 'input', function () {
				var code = input.parentNode.querySelector( 'code' );
				if ( code ) {
					code.textContent = input.value;
				}
				var custom = panel.querySelector( 'input[name="bismika_color_scheme"][value="custom"]' );
				if ( custom && ! custom.checked ) {
					custom.checked = true;
					syncScheme();
				}
			} );
		} );
		syncScheme();
	}
}() );
