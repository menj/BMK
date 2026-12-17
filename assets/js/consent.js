/**
 * assets/js/consent.js: cookie consent in the browser (3.0.2).
 *
 * 1. The shared consent interface's browser functions, under their
 *    standard names so plugins written for it work unchanged:
 *    wp_has_consent(), wp_set_consent(), wp_has_service_consent(),
 *    wp_set_service_consent(), wp_is_service_denied(),
 *    wp_get_service_category(), with the events
 *    wp_listen_for_consent_change and wp_consent_api_status_change_service.
 * 2. When the site asks for consent (window.bismikaConsent), the bar at the
 *    foot of the page, the panel of categories, the footer's "Cookie
 *    settings" link, and Google consent mode updates.
 *
 * Settings come from inc/consent/consent.php (window.consent_api).
 */
/* eslint-disable camelcase -- the interface's own names. */
( function () {
	'use strict';

	var api = window.consent_api || { consent_type: '', cookie_prefix: 'wp_consent', cookie_expiration: 180, services: [] };

	window.wp_fallback_consent_type = api.consent_type;
	window.waitfor_consent_hook = api.waitfor_consent_hook;

	function getCookie( name ) {
		var parts = document.cookie.split( ';' );
		name += '=';
		for ( var i = 0; i < parts.length; i++ ) {
			var c = parts[ i ].trim();
			if ( c.indexOf( name ) === 0 ) {
				return decodeURIComponent( c.substring( name.length ) );
			}
		}
		return '';
	}

	function setCookie( name, value ) {
		var date = new Date();
		date.setTime( date.getTime() + api.cookie_expiration * 864e5 );
		document.cookie = name + '=' + encodeURIComponent( value ) + ';expires=' + date.toUTCString() + ';path=/;SameSite=Lax' + ( location.protocol === 'https:' ? ';secure' : '' );
	}

	function services() {
		try {
			var s = JSON.parse( getCookie( api.cookie_prefix + '_consented_services' ) || '{}' );
			return s && typeof s === 'object' ? s : {};
		} catch ( e ) {
			return {};
		}
	}

	function fire( name, detail ) {
		var ev;
		try {
			ev = new CustomEvent( name, { detail: detail } );
		} catch ( e ) {
			ev = document.createEvent( 'Event' );
			ev.initEvent( name, true, true );
			ev.detail = detail;
		}
		document.dispatchEvent( ev );
	}

	window.consent_api_get_cookie = getCookie;
	window.consent_api_set_cookie = setCookie;

	window.wp_get_service_category = function ( service ) {
		var list = Array.isArray( api.services ) ? api.services : [];
		for ( var i = 0; i < list.length; i++ ) {
			if ( list[ i ] && list[ i ].name === service && list[ i ].category ) {
				return list[ i ].category;
			}
		}
		return 'marketing';
	};

	window.wp_has_consent = function ( category ) {
		var type = typeof window.wp_consent_type !== 'undefined' ? window.wp_consent_type : window.wp_fallback_consent_type;
		var value = getCookie( api.cookie_prefix + '_' + category );
		if ( ! type ) {
			return true;
		}
		if ( type.indexOf( 'optout' ) !== -1 && value === '' ) {
			return true;
		}
		return value === 'allow';
	};

	window.wp_set_consent = function ( category, value ) {
		if ( value !== 'allow' && value !== 'deny' ) {
			return;
		}
		var before = getCookie( api.cookie_prefix + '_' + category );
		setCookie( api.cookie_prefix + '_' + category, value );
		if ( before === value ) {
			return;
		}
		var changed = {};
		changed[ category ] = value;
		fire( 'wp_listen_for_consent_change', changed );
	};

	window.wp_has_service_consent = function ( service ) {
		var s = services();
		return Object.prototype.hasOwnProperty.call( s, service ) ? !! s[ service ] : window.wp_has_consent( window.wp_get_service_category( service ) );
	};

	window.wp_is_service_denied = function ( service ) {
		var s = services();
		return Object.prototype.hasOwnProperty.call( s, service ) ? ! s[ service ] : false;
	};

	window.wp_set_service_consent = function ( service, consented ) {
		var s = services();
		s[ service ] = !! consented;
		setCookie( api.cookie_prefix + '_consented_services', JSON.stringify( s ) );
		fire( 'wp_consent_api_status_change_service', { service: service, value: !! consented } );
	};

	/* ---- The reader's side ---- */

	var ui = window.bismikaConsent;
	if ( ! ui ) {
		return;
	}
	var cats = [ 'preferences', 'statistics', 'marketing' ];
	var google = { ad_storage: 'marketing', ad_user_data: 'marketing', ad_personalization: 'marketing', analytics_storage: 'statistics' };

	function chosen() {
		return getCookie( api.cookie_prefix + '_statistics' ) !== '' || getCookie( api.cookie_prefix + '_marketing' ) !== '';
	}

	function toGoogle() {
		if ( typeof window.gtag !== 'function' ) {
			return;
		}
		var u = {};
		Object.keys( google ).forEach( function ( k ) {
			u[ k ] = window.wp_has_consent( google[ k ] ) ? 'granted' : 'denied';
		} );
		window.gtag( 'consent', 'update', u );
	}
	document.addEventListener( 'wp_listen_for_consent_change', toGoogle );

	function apply( values ) {
		window.wp_set_consent( 'functional', 'allow' );
		cats.forEach( function ( c ) {
			window.wp_set_consent( c, values[ c ] ? 'allow' : 'deny' );
		} );
		window.wp_set_consent( 'statistics-anonymous', values.statistics ? 'allow' : 'deny' );
		close();
	}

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

	var root;
	var lastFocus;

	function close() {
		if ( root ) {
			root.remove();
			root = null;
		}
		if ( lastFocus && lastFocus.focus ) {
			lastFocus.focus();
		}
		lastFocus = null;
	}

	function open( withPanel ) {
		close();
		lastFocus = withPanel ? document.activeElement : null;
		root = el( 'section', 'bismika-consent' + ( withPanel ? ' is-open' : '' ) );
		root.setAttribute( 'role', 'dialog' );
		root.setAttribute( 'aria-labelledby', 'bismika-consent-title' );
		root.setAttribute( 'aria-live', 'polite' );

		var card = el( 'div', 'bismika-consent__card' );
		var head = el( 'h2', 'bismika-consent__title', ui.title );
		head.id = 'bismika-consent-title';
		var text = el( 'p', 'bismika-consent__text', ui.text );
		if ( ui.policyUrl ) {
			var a = el( 'a', '', ui.policyText );
			a.href = ui.policyUrl;
			text.appendChild( document.createTextNode( ' ' ) );
			text.appendChild( a );
		}
		card.appendChild( head );
		card.appendChild( text );

		var panel = el( 'fieldset', 'bismika-consent__panel' );
		panel.hidden = ! withPanel;
		Object.keys( ui.categories ).forEach( function ( c ) {
			var row = el( 'label', 'bismika-consent__row' );
			var box = el( 'input' );
			box.type = 'checkbox';
			box.name = c;
			box.checked = c === 'functional' ? true : ( chosen() ? window.wp_has_consent( c ) : false );
			box.disabled = c === 'functional';
			var words = el( 'span', 'bismika-consent__words' );
			words.appendChild( el( 'strong', '', ui.categories[ c ][ 0 ] ) );
			words.appendChild( el( 'span', '', ui.categories[ c ][ 1 ] ) );
			row.appendChild( box );
			row.appendChild( words );
			panel.appendChild( row );
		} );
		card.appendChild( panel );

		var actions = el( 'div', 'bismika-consent__actions' );
		var reject = el( 'button', 'bismika-consent__btn is-quiet', ui.reject );
		var choose = el( 'button', 'bismika-consent__btn is-quiet', withPanel ? ui.save : ui.choose );
		var accept = el( 'button', 'bismika-consent__btn is-primary', ui.accept );
		[ reject, choose, accept ].forEach( function ( b ) {
			b.type = 'button';
			actions.appendChild( b );
		} );
		card.appendChild( actions );
		root.appendChild( card );
		document.body.appendChild( root );

		reject.addEventListener( 'click', function () {
			apply( {} );
		} );
		accept.addEventListener( 'click', function () {
			apply( { preferences: 1, statistics: 1, marketing: 1 } );
		} );
		choose.addEventListener( 'click', function () {
			if ( panel.hidden ) {
				panel.hidden = false;
				root.classList.add( 'is-open' );
				choose.textContent = ui.save;
				panel.querySelector( 'input:not([disabled])' ).focus();
				return;
			}
			var v = {};
			cats.forEach( function ( c ) {
				var b = panel.querySelector( 'input[name="' + c + '"]' );
				v[ c ] = b && b.checked;
			} );
			apply( v );
		} );
		root.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && chosen() ) {
				close();
			}
		} );
		// A first visit should start at the top of the page, not on Accept.
		if ( withPanel ) {
			panel.querySelector( 'input:not([disabled])' ).focus();
		}
	}

	document.addEventListener( 'click', function ( e ) {
		var t = e.target.closest && e.target.closest( '[data-bismika-consent-open]' );
		if ( t ) {
			e.preventDefault();
			open( true );
		}
	} );

	function start() {
		if ( location.hash === '#cookie-settings' ) {
			open( true );
		} else if ( ! chosen() ) {
			open( false );
		}
	}
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
} )();
