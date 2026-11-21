/**
 * assets/js/unlisted-admin.js: Quick Edit shows the row's "Unlisted" state (3.0.2).
 * The state is read from the list's own column (inc/unlisted/unlisted.php).
 */
( function () {
	'use strict';
	if ( typeof window.inlineEditPost === 'undefined' ) {
		return;
	}
	var edit = window.inlineEditPost.edit;
	window.inlineEditPost.edit = function ( id ) {
		edit.apply( this, arguments );
		var postId = typeof id === 'object' ? parseInt( this.getId( id ), 10 ) : parseInt( id, 10 );
		if ( ! postId ) {
			return;
		}
		var flag = document.querySelector( '#post-' + postId + ' .bismika-unlisted-flag' );
		var box  = document.querySelector( '#edit-' + postId + ' input[type="checkbox"][name="bismika_unlisted_qe"]' );
		if ( flag && box ) {
			box.checked = flag.getAttribute( 'data-unlisted' ) === '1';
		}
	};
} )();
