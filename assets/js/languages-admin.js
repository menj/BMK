/**
 * assets/js/languages-admin.js: the Translations rows (3.0.2).
 * Adds and removes rows, counts them against the limit and flags a code
 * that is not one, or one listed twice. Markup: inc/languages/languages.php.
 */
( function () {
	'use strict';
	var t = window.bismikaAlt || {};
	var codeRe = /^(x-default|[a-z]{2,3}(-[a-z]{4})?(-([a-z]{2}|\d{3}))?)$/i;

	function update( box ) {
		var rows = box.querySelectorAll( '.bismika-alt__rows .bismika-alt__row' );
		var limit = parseInt( box.getAttribute( 'data-limit' ), 10 ) || 100;
		var seen = {};
		var filled = 0;
		rows.forEach( function ( row ) {
			var input = row.querySelector( '.bismika-alt__code' );
			var code = input.value.trim().replace( '_', '-' ).toLowerCase();
			var msg = '';
			if ( code ) {
				filled++;
				if ( ! codeRe.test( code ) ) {
					msg = t.bad || '';
				} else if ( seen[ code ] ) {
					msg = t.twice || '';
				}
				seen[ code ] = true;
			}
			input.setCustomValidity( msg );
			input.classList.toggle( 'is-invalid', !! msg );
			input.title = msg;
		} );
		var count = box.querySelector( '.bismika-alt__count' );
		if ( count ) {
			count.textContent = ( t.count || '%1$d of %2$d' ).replace( '%1$d', filled ).replace( '%2$d', limit ) + ( filled >= limit ? ' · ' + ( t.over || '' ) : '' );
			count.classList.toggle( 'is-over', filled >= limit );
		}
		var add = box.querySelector( '.bismika-alt__add' );
		if ( add ) {
			add.disabled = rows.length >= limit;
		}
	}

	function init( box ) {
		var list = box.querySelector( '.bismika-alt__rows' );
		var tpl = box.querySelector( '.bismika-alt__template' );
		box.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( '.bismika-alt__add' ) ) {
				e.preventDefault();
				list.appendChild( tpl.content.cloneNode( true ) );
				var rows = list.querySelectorAll( '.bismika-alt__code' );
				rows[ rows.length - 1 ].focus();
				update( box );
			}
			var rm = e.target.closest( '.bismika-alt__remove' );
			if ( rm ) {
				e.preventDefault();
				var row = rm.closest( '.bismika-alt__row' );
				if ( list.querySelectorAll( '.bismika-alt__row' ).length > 1 ) {
					row.remove();
				} else {
					row.querySelectorAll( 'input' ).forEach( function ( i ) {
						i.value = '';
					} );
				}
				update( box );
			}
		} );
		box.addEventListener( 'input', function () {
			update( box );
		} );
		update( box );
	}

	document.querySelectorAll( '.bismika-alt' ).forEach( init );

	/* The "Add New" subject form is cleared by WordPress after each save: start again with one empty row. */
	if ( window.jQuery ) {
		window.jQuery( document ).ajaxComplete( function ( e, xhr, settings ) {
			if ( settings && typeof settings.data === 'string' && settings.data.indexOf( 'action=add-tag' ) !== -1 ) {
				document.querySelectorAll( '#addtag .bismika-alt' ).forEach( function ( box ) {
					var rows = box.querySelectorAll( '.bismika-alt__row' );
					rows.forEach( function ( r, i ) {
						if ( i ) {
							r.remove();
						} else {
							r.querySelectorAll( 'input' ).forEach( function ( x ) {
								x.value = '';
							} );
						}
					} );
					update( box );
				} );
			}
		} );
	}
} )();
