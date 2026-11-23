/**
 * assets/js/parallax.js: depth for the large pictures (3.0.16).
 *
 * As the page scrolls, the Opinions feature photo, an article's own picture
 * and cover pictures move more slowly than the page around them. The
 * picture is drawn a little larger than its frame and shifted by up to
 * `strength` of the frame's height (Theme Options, General, Motion:
 * bismikaParallax.strength); half that on narrow screens. A picture shown
 * whole on a flat background (object-fit: contain) stays still, and nothing
 * moves for readers who ask for reduced motion.
 */
( function () {
	'use strict';
	var cfg = window.bismikaParallax || { strength: 0.16 };
	if ( ! cfg.strength || ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) ) {
		return;
	}
	var sel = '.bismika-hero .wp-block-cover__image-background, .bismika-article__image img, .wp-block-cover.is-style-parallax .wp-block-cover__image-background, .bismika-parallax img';
	var items = [];
	document.querySelectorAll( sel ).forEach( function ( img ) {
		if ( 'contain' === getComputedStyle( img ).objectFit ) {
			return;
		}
		var frame = img.closest( '.wp-block-cover, figure, .bismika-parallax' ) || img.parentElement;
		frame.classList.add( 'bismika-has-parallax' );
		img.classList.add( 'bismika-parallax__img' );
		items.push( { img: img, frame: frame } );
	} );
	if ( ! items.length ) {
		return;
	}
	var ticking = false;
	function update() {
		ticking = false;
		var vh = window.innerHeight;
		var k = cfg.strength * ( window.innerWidth < 700 ? 0.5 : 1 );
		items.forEach( function ( it ) {
			var r = it.frame.getBoundingClientRect();
			if ( r.bottom < -100 || r.top > vh + 100 ) {
				return;
			}
			/* -1 when the frame's centre is at the bottom of the window, 1 at the top. */
			var p = ( vh / 2 - ( r.top + r.height / 2 ) ) / ( vh / 2 + r.height / 2 );
			p = Math.max( -1, Math.min( 1, p ) );
			it.img.style.setProperty( '--bm-py', ( p * k * r.height ).toFixed( 1 ) + 'px' );
			it.img.style.setProperty( '--bm-ps', ( 1 + 2 * k ).toFixed( 3 ) );
		} );
	}
	function ask() {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( update );
		}
	}
	window.addEventListener( 'scroll', ask, { passive: true } );
	window.addEventListener( 'resize', ask );
	update();
}() );
