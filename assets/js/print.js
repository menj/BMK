/**
 * assets/js/print.js: before an article is printed (3.0.15).
 *
 * Numbers each outside link in the text and lists the addresses at the end,
 * as a journal lists its references, instead of printing every address in
 * the middle of a sentence; and loads every picture, so none prints blank.
 * Runs once; the list is shown only in print (assets/css/print.css).
 */
( function () {
	'use strict';
	var done = false;

	function prepare() {
		document.querySelectorAll( 'img[loading="lazy"]' ).forEach( function ( img ) {
			img.loading = 'eager';
		} );
		if ( done ) {
			return;
		}
		done = true;
		var prose = document.querySelector( '.bismika-prose' );
		if ( ! prose ) {
			return;
		}
		var here = location.hostname.replace( /^www\./, '' );
		var seen = {};
		var list = [];
		prose.querySelectorAll( 'a[href^="http"]' ).forEach( function ( a ) {
			if ( a.closest( '.wp-block-footnotes, .footnotes, .bismika-print-cite, sup, .bismika-fig__credit, .bismika-note-card' ) ) {
				return;
			}
			var host = a.hostname.replace( /^www\./, '' );
			var text = a.textContent.trim();
			if ( host === here || ! text || /^https?:\/\//.test( text ) ) {
				return;
			}
			var href = a.href;
			if ( ! seen[ href ] ) {
				list.push( href );
				seen[ href ] = list.length;
			}
			var mark = document.createElement( 'sup' );
			mark.className = 'bismika-print-only bismika-print-ref';
			mark.textContent = '[' + seen[ href ] + ']';
			a.after( mark );
		} );
		if ( ! list.length ) {
			return;
		}
		var box = document.createElement( 'div' );
		box.className = 'bismika-print-only bismika-print-links';
		var h = document.createElement( 'p' );
		h.className = 'bismika-print-links__label';
		h.textContent = ( window.bismikaPrint && window.bismikaPrint.links ) || 'Links';
		var ol = document.createElement( 'ol' );
		list.forEach( function ( href ) {
			var li = document.createElement( 'li' );
			li.textContent = href;
			ol.appendChild( li );
		} );
		box.appendChild( h );
		box.appendChild( ol );
		var cite = prose.querySelector( '.bismika-print-cite' );
		prose.insertBefore( box, cite || null );
	}

	window.addEventListener( 'beforeprint', prepare );
	/* The Print button in the share bar (inc/article.php): the browser's dialog offers Save as PDF. */
	document.addEventListener( 'click', function ( e ) {
		var b = e.target.closest && e.target.closest( '[data-bismika-print]' );
		if ( b ) {
			e.preventDefault();
			prepare();
			window.print();
		}
	} );
	if ( window.matchMedia ) {
		var mq = window.matchMedia( 'print' );
		var on = function ( e ) {
			if ( e.matches ) {
				prepare();
			}
		};
		if ( mq.addEventListener ) {
			mq.addEventListener( 'change', on );
		} else if ( mq.addListener ) {
			mq.addListener( on );
		}
	}
}() );
