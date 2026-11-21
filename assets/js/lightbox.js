/**
 * Bismika Allahuma: lightbox.js (3.0.1)
 *
 * Pictures in an article open full size over the page (inc/lightbox.php).
 * A press, Enter or Space opens; Esc, the close button or a press outside
 * the picture closes and puts focus back on the picture. The arrows, the
 * arrow keys and a swipe step through the article's pictures. A press on
 * a picture larger than the screen shows it at actual size.
 */
( function () {
	'use strict';

	var cfg = window.bismikaLightbox || {};
	var t = cfg.i18n || {};
	var MIN = cfg.min || 200;
	var IMG_FILE = /\.(jpe?g|png|gif|webp|avif|bmp|tiff?)(\?.*)?$/i;
	var SKIP = '.no-lightbox, [data-no-lightbox], .bismika-ad, .bm-vcard, .wp-block-embed, .avatar, .bismika-closing-mark, .bismika-noticebox, [data-wp-interactive*="core/image"]';

	var UPSCALE = 2.5; // small originals grow to fill the screen, up to this much
	var items = [];
	var dialog, stage, view, caption, count, prev, next;
	var index = -1;
	var opener = null;

	function svg( d ) {
		return '<svg viewBox="0 0 24 24" aria-hidden="true">' + d + '</svg>';
	}

	function button( cls, label, icon ) {
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.className = 'bm-zoom__btn ' + cls;
		b.setAttribute( 'aria-label', label );
		b.innerHTML = svg( icon );
		return b;
	}

	/* The largest file named in srcset, if any. */
	function largestSrcset( img ) {
		var set = img.getAttribute( 'srcset' ) || '';
		var best = '', bestW = 0;
		set.split( ',' ).forEach( function ( part ) {
			var bits = part.trim().split( /\s+/ );
			var w = parseInt( bits[ 1 ], 10 ) || 0;
			if ( bits[ 0 ] && w > bestW ) {
				bestW = w;
				best = bits[ 0 ];
			}
		} );
		return best;
	}

	function linkTo( img ) {
		var a = img.closest( 'a[href]' );
		return a && IMG_FILE.test( a.getAttribute( 'href' ) ) ? a : null;
	}

	function fullSrc( img ) {
		var a = linkTo( img );
		return img.getAttribute( 'data-bm-full' ) || ( a && a.href ) || largestSrcset( img ) || img.currentSrc || img.src;
	}

	function captionOf( img ) {
		var fig = img.closest( 'figure, .wp-caption, .gallery-item' );
		var cap = fig && fig.querySelector( 'figcaption, .wp-caption-text, .gallery-caption' );
		var text = cap ? cap.textContent.trim() : '';
		return text || ( img.getAttribute( 'alt' ) || '' ).trim();
	}

	function build() {
		dialog = document.createElement( 'dialog' );
		dialog.className = 'bm-zoom bm-zoom--' + ( cfg.backdrop || 'navy' );
		dialog.setAttribute( 'aria-label', t.viewer || 'Picture viewer' );

		stage = document.createElement( 'div' );
		stage.className = 'bm-zoom__stage';
		view = document.createElement( 'img' );
		view.className = 'bm-zoom__img';
		view.alt = '';
		view.decoding = 'async';
		view.addEventListener( 'load', fit );
		window.addEventListener( 'resize', function () {
			if ( index > -1 ) {
				fit();
			}
		} );
		stage.appendChild( view );

		var foot = document.createElement( 'div' );
		foot.className = 'bm-zoom__foot';
		caption = document.createElement( 'p' );
		caption.className = 'bm-zoom__caption';
		count = document.createElement( 'p' );
		count.className = 'bm-zoom__count';
		count.setAttribute( 'aria-live', 'polite' );
		foot.appendChild( caption );
		foot.appendChild( count );

		var close = button( 'bm-zoom__close', t.close || 'Close', '<path d="M6 6l12 12M18 6 6 18"/>' );
		prev = button( 'bm-zoom__prev', t.prev || 'Previous picture', '<path d="m15 5-7 7 7 7"/>' );
		next = button( 'bm-zoom__next', t.next || 'Next picture', '<path d="m9 5 7 7-7 7"/>' );

		dialog.appendChild( stage );
		dialog.appendChild( foot );
		dialog.appendChild( close );
		dialog.appendChild( prev );
		dialog.appendChild( next );
		document.body.appendChild( dialog );

		close.addEventListener( 'click', hide );
		prev.addEventListener( 'click', function () { step( -1 ); } );
		next.addEventListener( 'click', function () { step( 1 ); } );

		/* A press outside the picture closes; on the picture, actual size. */
		dialog.addEventListener( 'click', function ( e ) {
			if ( e.target === view ) {
				if ( view.naturalWidth > stage.clientWidth || view.naturalHeight > stage.clientHeight || dialog.classList.contains( 'is-actual' ) ) {
					dialog.classList.toggle( 'is-actual' );
					fit();
				} else {
					hide();
				}
				return;
			}
			if ( e.target === dialog || e.target === stage || e.target.classList.contains( 'bm-zoom__foot' ) ) {
				hide();
			}
		} );
		dialog.addEventListener( 'keydown', function ( e ) {
			if ( 'ArrowLeft' === e.key ) {
				e.preventDefault();
				step( -1 );
			} else if ( 'ArrowRight' === e.key ) {
				e.preventDefault();
				step( 1 );
			} else if ( 'Escape' === e.key && dialog.classList.contains( 'is-fallback' ) ) {
				hide();
			}
		} );
		dialog.addEventListener( 'close', cleanup );

		/* Swipe left or right to step. */
		var x0 = null, y0 = null;
		stage.addEventListener( 'touchstart', function ( e ) {
			if ( 1 === e.touches.length && ! dialog.classList.contains( 'is-actual' ) ) {
				x0 = e.touches[ 0 ].clientX;
				y0 = e.touches[ 0 ].clientY;
			}
		}, { passive: true } );
		stage.addEventListener( 'touchend', function ( e ) {
			if ( null === x0 ) {
				return;
			}
			var dx = e.changedTouches[ 0 ].clientX - x0;
			var dy = e.changedTouches[ 0 ].clientY - y0;
			x0 = y0 = null;
			if ( Math.abs( dx ) > 50 && Math.abs( dx ) > Math.abs( dy ) * 1.5 ) {
				step( dx < 0 ? 1 : -1 );
			}
		}, { passive: true } );
	}

	/* Size the picture to the stage: as large as fits, small files enlarged. */
	function fit() {
		var nw = view.naturalWidth, nh = view.naturalHeight;
		if ( ! nw || ! nh || dialog.classList.contains( 'is-actual' ) ) {
			return;
		}
		var cs = getComputedStyle( stage );
		var w = stage.clientWidth - parseFloat( cs.paddingLeft ) - parseFloat( cs.paddingRight );
		var h = stage.clientHeight - parseFloat( cs.paddingTop ) - parseFloat( cs.paddingBottom );
		var known = parseInt( items[ index ] && items[ index ].getAttribute( 'data-bm-w' ), 10 ) || 0;
		var base = Math.max( nw, known ); // the full file, even while the smaller one shows
		var k = Math.min( w / nw, h / nh, ( base * UPSCALE ) / nw );
		view.style.width = Math.round( nw * k ) + 'px';
		view.style.height = Math.round( nh * k ) + 'px';
	}

	function preload( i ) {
		if ( items[ i ] ) {
			( new Image() ).src = fullSrc( items[ i ] );
		}
	}

	function show( i ) {
		var img = items[ i ];
		if ( ! img ) {
			return;
		}
		index = i;
		dialog.classList.remove( 'is-actual' );
		dialog.classList.add( 'is-loading' );

		/* The picture already on the page shows at once; the full file replaces it. */
		var full = fullSrc( img );
		view.removeAttribute( 'srcset' );
		view.style.width = view.style.height = '';
		view.src = img.currentSrc || img.src;
		view.alt = img.getAttribute( 'alt' ) || '';
		var loader = new Image();
		loader.onload = function () {
			if ( index === i ) {
				view.src = full;
				dialog.classList.remove( 'is-loading' );
			}
		};
		loader.onerror = function () {
			if ( index === i ) {
				dialog.classList.remove( 'is-loading' );
			}
		};
		loader.src = full;

		caption.textContent = captionOf( img );
		var many = cfg.browse && items.length > 1;
		dialog.classList.toggle( 'is-single', ! many );
		if ( many ) {
			count.textContent = ( t.of || '%1$d of %2$d' ).replace( '%1$d', i + 1 ).replace( '%2$d', items.length );
			preload( ( i + 1 ) % items.length );
			preload( ( i - 1 + items.length ) % items.length );
		}
	}

	function step( d ) {
		if ( cfg.browse && items.length > 1 ) {
			show( ( index + d + items.length ) % items.length );
		}
	}

	function open( img ) {
		if ( ! dialog ) {
			build();
		}
		/* Pictures in page order, however they became ready. */
		items.sort( function ( a, b ) {
			return a.compareDocumentPosition( b ) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
		} );
		opener = img;
		document.documentElement.classList.add( 'bm-zoom-open' );
		if ( 'function' === typeof dialog.showModal ) {
			dialog.showModal();
		} else {
			dialog.classList.add( 'is-fallback' );
			dialog.setAttribute( 'open', '' );
		}
		show( items.indexOf( img ) );
		dialog.querySelector( '.bm-zoom__close' ).focus( { preventScroll: true } );
	}

	function hide() {
		if ( 'function' === typeof dialog.close && ! dialog.classList.contains( 'is-fallback' ) ) {
			dialog.close();
		} else {
			dialog.removeAttribute( 'open' );
			cleanup();
		}
	}

	function cleanup() {
		document.documentElement.classList.remove( 'bm-zoom-open' );
		dialog.classList.remove( 'is-actual', 'is-loading' );
		view.removeAttribute( 'src' );
		index = -1;
		if ( opener ) {
			opener.focus( { preventScroll: true } );
			opener = null;
		}
	}

	function enable( img ) {
		if ( img.classList.contains( 'bm-zoomable' ) ) {
			return;
		}
		img.classList.add( 'bm-zoomable' );
		items.push( img );
		var a = linkTo( img );
		var label = ( t.open || 'Enlarge picture' ) + ( img.alt ? ': ' + img.alt : '' );
		if ( a ) {
			a.setAttribute( 'aria-label', label );
			a.addEventListener( 'click', function ( e ) {
				if ( e.metaKey || e.ctrlKey || e.shiftKey || 1 === e.button ) {
					return;
				}
				e.preventDefault();
				open( img );
			} );
			return;
		}
		img.setAttribute( 'tabindex', '0' );
		img.setAttribute( 'role', 'button' );
		img.setAttribute( 'aria-label', label );
		img.addEventListener( 'click', function () {
			open( img );
		} );
		img.addEventListener( 'keydown', function ( e ) {
			if ( 'Enter' === e.key || ' ' === e.key ) {
				e.preventDefault();
				open( img );
			}
		} );
	}

	function consider( img ) {
		if ( img.closest( SKIP ) ) {
			return;
		}
		var a = img.closest( 'a[href]' );
		if ( a && ! linkTo( img ) ) {
			return; // the picture links to a page; keep the link
		}
		var test = function () {
			var w = Math.max( img.naturalWidth || 0, parseInt( img.getAttribute( 'data-bm-w' ), 10 ) || 0, parseInt( img.getAttribute( 'width' ), 10 ) || 0 );
			if ( w >= MIN || linkTo( img ) ) {
				enable( img );
			}
		};
		if ( img.complete && img.naturalWidth ) {
			test();
		} else {
			test();
			img.addEventListener( 'load', test, { once: true } );
		}
	}

	function init() {
		var scopes = '.wp-block-post-content img, .bismika-prose img';
		if ( cfg.featured ) {
			scopes += ', .wp-block-post-featured-image img';
		}
		Array.prototype.forEach.call( document.querySelectorAll( scopes ), consider );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
