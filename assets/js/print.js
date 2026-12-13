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

	/* 3.0.328: anything fixed or sticky to the window (an anchor ad with its fold-away tab, a chat or consent panel) printed as a blank box at the foot of every page. Each is hidden for the print and shown again afterwards. */
	var hidden = [];
	function hideFixed() {
		hidden = [];
		document.querySelectorAll( 'body *' ).forEach( function ( el ) {
			if ( el.closest( '.bismika-prose, .bismika-article, .bismika-print-head, script, style' ) ) { return; }
			var pos = window.getComputedStyle( el ).position;
			if ( ( 'fixed' === pos || 'sticky' === pos ) && 'none' !== window.getComputedStyle( el ).display ) {
				hidden.push( [ el, el.style.getPropertyValue( 'display' ), el.style.getPropertyPriority( 'display' ) ] );
				el.style.setProperty( 'display', 'none', 'important' );
			}
		} );
	}
	function showFixed() {
		hidden.forEach( function ( h ) {
			if ( h[1] ) { h[0].style.setProperty( 'display', h[1], h[2] ); } else { h[0].style.removeProperty( 'display' ); }
		} );
		hidden = [];
	}
	window.addEventListener( 'beforeprint', hideFixed );
	window.addEventListener( 'afterprint', showFixed );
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
