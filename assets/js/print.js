/**
 * assets/js/print.js: before an article is printed (3.0.15).
 *
 * Numbers each outside link in the text and lists the addresses at the end,
 * as a journal lists its references, instead of printing every address in
 * the middle of a sentence; and loads every picture, so none prints blank.
 * Runs once; the list is shown only in print (assets/css/print.css).
 *
 * 3.0.336: on load it also sets out the page for the house journal format:
 * the writer, the site and the dates go under the title, the keywords under
 * the abstract, and the sections take numbers (1., 1.1) unless the writer
 * numbered them already. All of it shows in print only.
 */
( function () {
	'use strict';
	var done = false;

	function layout() {
		var prose = document.querySelector( '.bismika-prose' );
		if ( ! prose ) {
			return;
		}
		var front = prose.querySelector( '.bismika-print-front' );
		var head = document.querySelector( '.bismika-article__head' );
		if ( front && head ) {
			var after = head.querySelector( '.bismika-article__dek' ) || head.querySelector( '.bismika-article__title' );
			if ( after && after.parentNode ) {
				after.parentNode.insertBefore( front, after.nextSibling );
			}
		}
		var keys = prose.querySelector( '.bismika-print-keywords' );
		var abs = prose.querySelector( '.bismika-abstract' );
		if ( keys && abs ) {
			abs.appendChild( keys );
		}
		var skip = '.bismika-further, .no-toc, #frequently-asked-questions, .bismika-notes__title';
		var heads = Array.prototype.filter.call( prose.querySelectorAll( ':scope > h2, :scope > h3' ), function ( h ) {
			return ! h.matches( skip ) && ! ( h.nextElementSibling && h.nextElementSibling.matches( '.wp-block-rank-math-faq-block, .rank-math-block' ) );
		} );
		var numbered = heads.some( function ( h ) {
			return /^\s*(?:[IVXLCDM]+|\d+)[.:)]\s/.test( h.textContent );
		} );
		if ( numbered ) {
			return;
		}
		var n = 0;
		var m = 0;
		heads.forEach( function ( h ) {
			var label;
			if ( 'H2' === h.tagName ) {
				n++;
				m = 0;
				label = n + '.';
			} else if ( n ) {
				m++;
				label = n + '.' + m;
			}
			if ( label ) {
				var s = document.createElement( 'span' );
				s.className = 'bismika-print-only bismika-print-num';
				s.setAttribute( 'aria-hidden', 'true' );
				s.textContent = label;
				h.insertBefore( s, h.firstChild );
			}
		} );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', layout );
	} else {
		layout();
	}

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
			if ( a.closest( '.wp-block-footnotes, .footnotes, .bismika-notes, .bismika-print-cite, sup, figure, figcaption, .wp-caption, .bismika-fig__credit, .bismika-note-card, .wp-block-rank-math-faq-block, .rank-math-block, .bm-faq' ) ) {
				return;
			}
			var host = a.hostname.replace( /^www\./, '' );
			var text = a.textContent.trim();
			// Bible references print as their chapter and verse alone: the site
			// they link to is never named in visible text (owner's rule).
			if ( host === here || host === 'thebible.exposed' || ! text || /^https?:\/\//.test( text ) ) {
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
