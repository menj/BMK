/**
 * Bismika Allahuma: article.js (3.0.6)
 *
 * 1. The contents beside the article (inc/article.php) marks the section
 *    being read, and keeps that line in view inside its own box.
 * 2. The copy-link button in the share links.
 * 3. The share menu (3.0.93): opens and closes, closes on Escape or a
 *    click elsewhere, and offers the device's own share sheet where the
 *    browser has one (navigator.share).
 */
( function () {
	'use strict';

	/* 1. The section being read */
	function railCurrent() {
		var rail = document.querySelector( '.bismika-rail' );
		if ( ! rail || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var links = Array.prototype.slice.call( rail.querySelectorAll( 'a[href^="#"]' ) );
		var heads = [];
		links.forEach( function ( a ) {
			var id = decodeURIComponent( a.getAttribute( 'href' ).slice( 1 ) );
			var h = id && document.getElementById( id );
			if ( h ) {
				heads.push( { el: h, link: a } );
			}
		} );
		if ( ! heads.length ) {
			return;
		}
		var current = null;
		function mark( item ) {
			if ( current === item ) {
				return;
			}
			if ( current ) {
				current.link.classList.remove( 'is-current' );
				current.link.removeAttribute( 'aria-current' );
			}
			current = item;
			if ( ! item ) {
				return;
			}
			item.link.classList.add( 'is-current' );
			item.link.setAttribute( 'aria-current', 'location' );
			/* Keep the line visible in a long list, without moving the page. */
			var box = rail;
			var top = item.link.offsetTop;
			if ( top < box.scrollTop + 40 || top > box.scrollTop + box.clientHeight - 60 ) {
				box.scrollTo( { top: Math.max( 0, top - box.clientHeight / 3 ), behavior: 'smooth' } );
			}
		}
		function update() {
			var line = window.innerHeight * 0.3;
			var found = null;
			for ( var i = 0; i < heads.length; i++ ) {
				if ( heads[ i ].el.getBoundingClientRect().top <= line ) {
					found = heads[ i ];
				} else {
					break;
				}
			}
			mark( found || heads[ 0 ] );
		}
		var ticking = false;
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( function () {
					ticking = false;
					update();
				} );
			}
		}, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
	}

	/* 2. Copy the link */
	function copyLink() {
		document.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest && e.target.closest( '.bismika-share__copy' );
			if ( ! btn ) {
				return;
			}
			var url = btn.getAttribute( 'data-url' ) || window.location.href;
			var done = function () {
				var label = btn.getAttribute( 'aria-label' );
				btn.classList.add( 'is-done' );
				btn.setAttribute( 'aria-label', btn.getAttribute( 'data-done' ) || 'Link copied' );
				btn.setAttribute( 'title', btn.getAttribute( 'data-done' ) || 'Link copied' );
				window.setTimeout( function () {
					btn.classList.remove( 'is-done' );
					btn.setAttribute( 'aria-label', label );
					btn.setAttribute( 'title', label );
				}, 2000 );
			};
			if ( navigator.clipboard && window.isSecureContext ) {
				navigator.clipboard.writeText( url ).then( done, function () {} );
			} else {
				var t = document.createElement( 'textarea' );
				t.value = url;
				t.setAttribute( 'readonly', '' );
				t.style.position = 'fixed';
				t.style.opacity = '0';
				document.body.appendChild( t );
				t.select();
				try {
					document.execCommand( 'copy' );
					done();
				} catch ( err ) {}
				document.body.removeChild( t );
			}
		} );
	}

	/* 3. The share menu */
	function shareMenu() {
		var menus = document.querySelectorAll( '.bismika-share__menu' );
		if ( ! menus.length ) {
			return;
		}
		function close( menu, focus ) {
			var btn = menu.querySelector( '.bismika-share__toggle' );
			menu.classList.remove( 'is-open' );
			btn.setAttribute( 'aria-expanded', 'false' );
			if ( focus ) {
				btn.focus();
			}
		}
		Array.prototype.forEach.call( menus, function ( menu ) {
			var btn = menu.querySelector( '.bismika-share__toggle' );
			var device = menu.querySelector( '.bismika-share__device' );
			menu.classList.add( 'is-ready' );
			btn.addEventListener( 'click', function ( e ) {
				var open = ! menu.classList.contains( 'is-open' );
				menu.classList.toggle( 'is-open', open );
				btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				if ( open && 0 === e.detail ) { // opened from the keyboard: move into the menu
					var first = menu.querySelector( '.bismika-share__item' );
					if ( first ) {
						first.focus();
					}
				}
			} );
			if ( device && navigator.share ) {
				device.hidden = false;
				device.addEventListener( 'click', function () {
					navigator.share( { title: device.getAttribute( 'data-title' ), url: device.getAttribute( 'data-url' ) } ).catch( function () {} );
				} );
			}
			menu.addEventListener( 'keydown', function ( e ) {
				if ( 'Escape' === e.key && menu.classList.contains( 'is-open' ) ) {
					close( menu, true );
				}
			} );
		} );
		document.addEventListener( 'click', function ( e ) {
			Array.prototype.forEach.call( menus, function ( menu ) {
				if ( menu.classList.contains( 'is-open' ) && ! menu.contains( e.target ) ) {
					close( menu, false );
				}
			} );
		} );
	}

	function init() {
		railCurrent();
		copyLink();
		shareMenu();
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );

/* Phones (3.0.391): the contents start closed, and a button brings the reader back to them. */
( function () {
	'use strict';
	var box = document.querySelector( '.bismika-prose .wp-toc details' );
	if ( ! box || ! window.matchMedia( '(max-width: 699px)' ).matches || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	box.open = false;
	var btn = document.createElement( 'button' );
	btn.type = 'button';
	btn.className = 'bismika-toc-back';
	btn.textContent = ( box.querySelector( '.wp-toc-title' ) || {} ).textContent || 'Contents';
	btn.hidden = true;
	btn.addEventListener( 'click', function () {
		box.open = true;
		box.scrollIntoView( { block: 'start' } );
		box.querySelector( 'summary' ).focus( { preventScroll: true } );
	} );
	document.body.appendChild( btn );
	new IntersectionObserver( function ( entries ) {
		var e = entries[ 0 ];
		btn.hidden = e.isIntersecting || e.boundingClientRect.top > 0;
	} ).observe( box );
}() );
