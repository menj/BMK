/**
 * Bismika Allahuma: videos.js (3.0.1)
 *
 * The player: pressing the poster puts the host's player in its place, so
 * nothing loads from YouTube or Vimeo until a reader asks for it. Only one
 * video plays at a time on a page.
 *
 * The overlay: pressing a video card plays the video over the page in a
 * dialog (Esc, the close button or a press outside closes it, and focus
 * returns to the card). Ctrl, Cmd or Shift with a press, or the middle
 * button, still opens the video's own page.
 *
 * The rows: arrow buttons on wide screens scroll a row by most of its
 * width and switch off at either end. Phones swipe.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
( function () {
	'use strict';

	var playing = null;

	function stop( box ) {
		if ( ! box || ! box._poster ) {
			return;
		}
		box.innerHTML = '';
		box.appendChild( box._poster );
		box.classList.remove( 'is-playing' );
	}

	function play( box ) {
		var src = box.getAttribute( 'data-src' );
		var title = box.getAttribute( 'data-title' ) || '';
		var media;
		if ( ! src ) {
			return;
		}
		if ( playing && playing !== box ) {
			stop( playing );
		}
		box._poster = box.querySelector( '.bm-player__poster' );
		if ( 'file' === box.getAttribute( 'data-kind' ) ) {
			media = document.createElement( 'video' );
			media.src = src;
			media.controls = true;
			media.autoplay = true;
			media.playsInline = true;
		} else {
			media = document.createElement( 'iframe' );
			media.src = src;
			media.title = title;
			media.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen; clipboard-write';
			media.allowFullscreen = true;
			media.referrerPolicy = 'strict-origin-when-cross-origin';
			media.loading = 'eager';
		}
		box.replaceChild( media, box._poster );
		box.classList.add( 'is-playing' );
		playing = box;
		media.focus();
	}

	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest ? e.target.closest( '.bm-player__poster' ) : null;
		if ( btn ) {
			e.preventDefault();
			play( btn.closest( '[data-bm-player]' ) );
		}
	} );


	/* Overlay */
	var L10N = window.bismikaVideos || { close: 'Close', page: 'Video page', article: 'Read the article', label: 'Video player' };
	var dialog = null;
	var opener = null;

	function el( tag, cls, text ) {
		var n = document.createElement( tag );
		if ( cls ) {
			n.className = cls;
		}
		if ( text ) {
			n.textContent = text;
		}
		return n;
	}

	function closeBox() {
		if ( ! dialog ) {
			return;
		}
		dialog.querySelector( '.bm-lightbox__screen' ).innerHTML = '';
		if ( dialog.open && dialog.close ) {
			dialog.close();
		}
		dialog.removeAttribute( 'open' );
		document.documentElement.classList.remove( 'bismika-noscroll' );
		if ( opener ) {
			opener.focus();
		}
	}

	function build() {
		dialog = el( 'dialog', 'bm-lightbox' );
		dialog.setAttribute( 'aria-label', L10N.label );
		var inner = el( 'div', 'bm-lightbox__inner' );
		var close = el( 'button', 'bm-lightbox__close' );
		close.type = 'button';
		close.setAttribute( 'aria-label', L10N.close );
		close.innerHTML = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>';
		close.addEventListener( 'click', closeBox );
		var screen = el( 'div', 'bm-lightbox__screen' );
		var bar = el( 'div', 'bm-lightbox__bar' );
		bar.appendChild( el( 'p', 'bm-lightbox__title' ) );
		var links = el( 'p', 'bm-lightbox__links' );
		bar.appendChild( links );
		inner.appendChild( close );
		inner.appendChild( screen );
		inner.appendChild( bar );
		dialog.appendChild( inner );
		dialog.addEventListener( 'cancel', function ( e ) {
			e.preventDefault();
			closeBox();
		} );
		dialog.addEventListener( 'click', function ( e ) {
			if ( e.target === dialog ) {
				closeBox();
			}
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && dialog.hasAttribute( 'open' ) ) {
				closeBox();
			}
		} );
		document.body.appendChild( dialog );
	}

	function openBox( card ) {
		if ( ! dialog ) {
			build();
		}
		if ( playing ) {
			stop( playing );
		}
		opener = card.querySelector( '.bm-vcard__title a' );
		var screen = dialog.querySelector( '.bm-lightbox__screen' );
		var title = card.querySelector( '.bm-vcard__title' );
		var media;
		dialog.classList.toggle( 'is-portrait', 'portrait' === card.getAttribute( 'data-format' ) );
		if ( 'file' === card.getAttribute( 'data-kind' ) ) {
			media = document.createElement( 'video' );
			media.controls = true;
			media.autoplay = true;
			media.playsInline = true;
		} else {
			media = document.createElement( 'iframe' );
			media.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen; clipboard-write';
			media.allowFullscreen = true;
			media.referrerPolicy = 'strict-origin-when-cross-origin';
		}
		media.src = card.getAttribute( 'data-src' );
		media.title = title ? title.textContent : '';
		screen.innerHTML = '';
		screen.appendChild( media );
		dialog.querySelector( '.bm-lightbox__title' ).textContent = media.title;
		var links = dialog.querySelector( '.bm-lightbox__links' );
		links.innerHTML = '';
		var page = el( 'a', '', L10N.page );
		page.href = card.getAttribute( 'data-page' );
		links.appendChild( page );
		if ( card.getAttribute( 'data-article' ) ) {
			var art = el( 'a', 'bm-btn', L10N.article );
			art.href = card.getAttribute( 'data-article' );
			links.appendChild( art );
		}
		document.documentElement.classList.add( 'bismika-noscroll' );
		if ( dialog.showModal ) {
			dialog.showModal();
		} else {
			dialog.classList.add( 'is-fallback' );
			dialog.setAttribute( 'open', '' );
		}
		dialog.querySelector( '.bm-lightbox__close' ).focus();
	}

	document.addEventListener( 'click', function ( e ) {
		if ( e.defaultPrevented || e.button || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || ! e.target.closest ) {
			return;
		}
		var card = e.target.closest( '[data-bm-video]' );
		if ( card ) {
			e.preventDefault();
			openBox( card );
		}
	} );

	/* Rows */
	function setup( rail ) {
		var track = rail.querySelector( '.bm-rail__track' );
		var nav = rail.querySelector( '.bm-rail__nav' );
		if ( ! track || ! nav ) {
			return;
		}
		var back = nav.querySelector( '[data-dir="-1"]' );
		var on = nav.querySelector( '[data-dir="1"]' );
		function update() {
			var max = track.scrollWidth - track.clientWidth;
			nav.hidden = max < 4;
			back.disabled = track.scrollLeft < 4;
			on.disabled = track.scrollLeft > max - 4;
		}
		nav.addEventListener( 'click', function ( e ) {
			var b = e.target.closest( '.bm-rail__btn' );
			if ( ! b ) {
				return;
			}
			var dir = parseInt( b.getAttribute( 'data-dir' ), 10 ) || 1;
			if ( 'rtl' === getComputedStyle( track ).direction ) {
				dir = -dir;
			}
			var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			track.scrollBy( { left: dir * track.clientWidth * 0.85, behavior: reduce ? 'auto' : 'smooth' } );
		} );
		track.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '.bm-rail' ), setup );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
