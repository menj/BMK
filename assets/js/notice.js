/**
 * Bismika Allahuma: notice.js
 *
 * Picks one line at random from the pool on a notice page, so the 404, 500
 * and 503 pages say something different on each visit. The chosen heading
 * becomes the page's h1; the others stay hidden h2s.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
( function () {
	var quips = document.querySelectorAll( '.bismika-notice [data-quip]' );
	if ( quips.length < 2 ) {
		return;
	}
	var pick = Math.floor( Math.random() * quips.length );
	quips.forEach( function ( el, i ) {
		var head = el.querySelector( '.bismika-notice__title' );
		el.hidden = i !== pick;
		if ( ! head ) {
			return;
		}
		var tag = i === pick ? 'H1' : 'H2';
		if ( head.tagName !== tag ) {
			var swap = document.createElement( tag );
			swap.className = head.className;
			swap.textContent = head.textContent;
			if ( i === pick ) {
				swap.id = 'bismika-notice-title';
			}
			head.replaceWith( swap );
		} else if ( i === pick ) {
			head.id = 'bismika-notice-title';
		} else {
			head.removeAttribute( 'id' );
		}
	} );
} )();
