/**
 * assets/js/contact.js: the Contribute form's file field (3.0.15).
 *
 * Shows the chosen file's name, checks its type and size before sending
 * (the server checks again), lights the drop area while a file is dragged
 * over it, and marks the title as required only for a submission.
 * Settings come from inc/contact/contact.php (bismikaContact).
 */
( function () {
	'use strict';
	var cfg = window.bismikaContact || { maxBytes: 10485760, tooBig: '', badType: '' };
	var form = document.querySelector( '.bismika-contact--contribute form' );
	if ( ! form ) {
		return;
	}
	var input = form.querySelector( '#bm-file' );
	var drop = input ? input.closest( '.bismika-contact__drop' ) : null;
	var label = drop ? drop.querySelector( '[data-empty]' ) : null;
	var title = form.querySelector( '#bm-title' );
	var error = null;

	function say( text ) {
		if ( ! error ) {
			error = document.createElement( 'p' );
			error.className = 'bismika-contact__file-error';
			error.setAttribute( 'role', 'alert' );
			drop.parentNode.insertBefore( error, drop.nextSibling );
		}
		error.textContent = text;
		error.hidden = ! text;
	}

	function check() {
		var f = input.files && input.files[ 0 ];
		drop.classList.remove( 'has-file', 'is-bad' );
		say( '' );
		if ( ! f ) {
			label.textContent = label.getAttribute( 'data-empty' );
			return true;
		}
		label.textContent = f.name;
		if ( ! /\.(pdf|docx)$/i.test( f.name ) ) {
			drop.classList.add( 'is-bad' );
			say( cfg.badType );
			return false;
		}
		if ( f.size > cfg.maxBytes ) {
			drop.classList.add( 'is-bad' );
			say( cfg.tooBig );
			return false;
		}
		drop.classList.add( 'has-file' );
		return true;
	}

	function kind() {
		var k = form.querySelector( 'input[name="bm_kind"]:checked' );
		var submit = k && 'submit' === k.value;
		if ( title ) {
			title.required = submit;
		}
		return submit;
	}

	if ( input && drop && label ) {
		input.addEventListener( 'change', check );
		[ 'dragenter', 'dragover' ].forEach( function ( e ) {
			drop.addEventListener( e, function () {
				drop.classList.add( 'is-over' );
			} );
		} );
		[ 'dragleave', 'drop' ].forEach( function ( e ) {
			drop.addEventListener( e, function () {
				drop.classList.remove( 'is-over' );
			} );
		} );
	}
	form.addEventListener( 'change', function ( e ) {
		if ( e.target && 'bm_kind' === e.target.name ) {
			kind();
		}
	} );
	form.addEventListener( 'submit', function ( e ) {
		if ( kind() && input && ! check() ) {
			e.preventDefault();
			input.focus();
		}
	} );
	kind();
}() );
