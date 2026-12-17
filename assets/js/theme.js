/**
 * Bismika Allahuma: theme.js
 *
 * 1. Search overlay. The masthead search button, any .bismika-search-toggle
 *    link and the "/" key open #bismika-search; Esc, the close button or a
 *    click on the backdrop close it. Focus moves to the field on open, is
 *    trapped inside while open, and returns to the opener on close.
 *    Without JavaScript the button is a link to the search page.
 * 2. The language switcher on phones and tablets.
 * 3. Back to top. Smooth scroll unless the reader prefers reduced motion.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */
( function () {
	'use strict';

	var overlay = document.getElementById( 'bismika-search' );
	var opener = null;

	function focusables() {
		var items = overlay.querySelectorAll( 'a[href], button:enabled, input:enabled' );
		return Array.prototype.filter.call( items, function ( el ) {
			return el.tabIndex >= 0 && el.getClientRects().length && window.getComputedStyle( el ).visibility !== 'hidden';
		} );
	}

	function setExpanded( value ) {
		document.querySelectorAll( '.bismika-search-toggle[aria-controls]' ).forEach( function ( el ) {
			el.setAttribute( 'aria-expanded', value ? 'true' : 'false' );
		} );
	}

	function open( trigger ) {
		if ( ! overlay || overlay.classList.contains( 'is-open' ) ) {
			return;
		}
		opener = trigger || document.activeElement;
		overlay.classList.add( 'is-open' );
		overlay.setAttribute( 'role', 'dialog' );
		overlay.setAttribute( 'aria-modal', 'true' );
		overlay.setAttribute( 'aria-label', overlay.querySelector( 'h2' ) ? overlay.querySelector( 'h2' ).textContent : 'Search' );
		document.documentElement.classList.add( 'bismika-noscroll' );
		setExpanded( true );
		var field = overlay.querySelector( 'input[type="search"]' );
		if ( field ) {
			overlay.scrollTop = 0;
			field.focus();
		}
	}

	function close() {
		if ( ! overlay || ! overlay.classList.contains( 'is-open' ) ) {
			return;
		}
		overlay.classList.remove( 'is-open' );
		document.documentElement.classList.remove( 'bismika-noscroll' );
		setExpanded( false );
		if ( opener && typeof opener.focus === 'function' ) {
			opener.focus();
		}
	}

	if ( overlay ) {
		document.addEventListener( 'click', function ( e ) {
			var toggle = e.target.closest( '.bismika-search-toggle, .bismika-search-link' );
			if ( toggle ) {
				e.preventDefault();
				open( toggle );
				return;
			}
			if ( e.target.closest( '[data-bismika-close]' ) || e.target === overlay ) {
				e.preventDefault();
				close();
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			var tag = ( e.target.tagName || '' ).toLowerCase();
			var typing = tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable;

			if ( e.key === '/' && ! typing && ! document.querySelector( '.is-menu-open, dialog[open]' ) && ! e.metaKey && ! e.ctrlKey && ! e.altKey ) {
				e.preventDefault();
				open( null );
				return;
			}
			if ( ! overlay.classList.contains( 'is-open' ) ) {
				return;
			}
			if ( e.key === 'Escape' ) {
				e.preventDefault();
				close();
				return;
			}
			if ( e.key === 'Tab' ) {
				var items = focusables();
				if ( ! items.length ) {
					return;
				}
				var first = items[ 0 ];
				var last = items[ items.length - 1 ];
				if ( e.shiftKey && document.activeElement === first ) {
					e.preventDefault();
					last.focus();
				} else if ( ! e.shiftKey && document.activeElement === last ) {
					e.preventDefault();
					first.focus();
				}
			}
		} );
	}

	/*
	 * An auto ad that Google drops straight into a list leaves a div among
	 * the items, which screen readers announce badly (PageSpeed, 1 December
	 * 2026). It is given the role of a list item instead of being moved.
	 */
	if ( 'MutationObserver' in window ) {
		var noAds = '.bismika-polemics, [data-bismika-no-ads]';
		var dropAds = function ( n ) {
			/* 3.0.148: no auto ad in an area marked for none; removed before it fills. */
			if ( n.closest && n.closest( noAds ) && ( ( n.classList && n.classList.contains( 'google-auto-placed' ) ) || 'INS' === n.nodeName ) ) {
				n.parentNode && n.parentNode.removeChild( n );
				return true;
			}
			return false;
		};
		var fixAds = function ( root ) {
			var ads = root.querySelectorAll ? root.querySelectorAll( 'ul > .google-auto-placed, ol > .google-auto-placed' ) : [];
			for ( var i = 0; i < ads.length; i++ ) {
				ads[ i ].setAttribute( 'role', 'listitem' );
			}
		};
		new MutationObserver( function ( list ) {
			for ( var i = 0; i < list.length; i++ ) {
				for ( var j = 0; j < list[ i ].addedNodes.length; j++ ) {
					var n = list[ i ].addedNodes[ j ];
					if ( 1 === n.nodeType ) {
						if ( dropAds( n ) ) {
							continue;
						}
						if ( n.classList && n.classList.contains( 'google-auto-placed' ) && n.parentNode && /^(UL|OL)$/.test( n.parentNode.nodeName ) ) {
							n.setAttribute( 'role', 'listitem' );
						}
						fixAds( n );
					}
				}
			}
		} ).observe( document.documentElement, { childList: true, subtree: true } );
		fixAds( document );
	}

	/* Put the floating language control in the menu on narrow screens.
	 * Keep the plugin's own links and its original placement on desktop. */
	var switcher = document.querySelector( 'body > universally-switcher' );
	var menuContent = document.querySelector( '.bismika-nav-primary .wp-block-navigation__responsive-container-content' );
	if ( switcher && menuContent && window.matchMedia ) {
		var narrow = window.matchMedia( '(max-width: 1099px)' );
		var marker = document.createComment( 'Language switcher' );
		switcher.parentNode.insertBefore( marker, switcher );
		/* Some pages have a flag alone. Use the language names supplied by
		 * the plugin for unnamed controls, including after it reconnects. */
		var nameFlags = function () {
			var root = switcher.shadowRoot;
			if ( ! root ) {
				return;
			}
			var languages;
			try {
				languages = JSON.parse( switcher.getAttribute( 'data-config' ) ).languages;
			} catch ( err ) {
				return;
			}
			if ( ! Array.isArray( languages ) ) {
				return;
			}
			root.querySelectorAll( 'button, a[hreflang]' ).forEach( function ( control ) {
				if ( control.textContent.trim() || control.hasAttribute( 'aria-label' ) || control.hasAttribute( 'aria-labelledby' ) ) {
					return;
				}
				var code = control.getAttribute( 'hreflang' );
				var lang = languages.find( function ( item ) {
					return code ? ( item.hreflang || item.region || item.variant ) === code : item.isCurrent;
				} );
				if ( lang && ( lang.originalName || lang.name ) ) {
					control.setAttribute( 'aria-label', lang.originalName || lang.name );
				}
			} );
		};
		var placeSwitcher = function () {
			if ( narrow.matches ) {
				menuContent.before( switcher );
			} else if ( switcher.parentNode !== marker.parentNode ) {
				marker.after( switcher );
			}
			nameFlags();
		};
		placeSwitcher();
		if ( ! switcher.shadowRoot && window.customElements ) {
			window.customElements.whenDefined( 'universally-switcher' ).then( nameFlags );
		}
		if ( narrow.addEventListener ) {
			narrow.addEventListener( 'change', placeSwitcher );
		} else {
			narrow.addListener( placeSwitcher );
		}
	}

	/* Back to top */
	document.addEventListener( 'click', function ( e ) {
		var link = e.target.closest( '.bismika-totop' );
		if ( ! link ) {
			return;
		}
		e.preventDefault();
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );
		var target = document.getElementById( 'wp--skip-link--target' ) || document.querySelector( 'main' );
		if ( target ) {
			target.setAttribute( 'tabindex', '-1' );
			target.focus( { preventScroll: true } );
		}
	} );
}() );
