/*
 * Site Setup progress screen (3.0.192; fallbacks 3.0.193).
 * Starts the run, polls its state and reports the result. The run finishes on
 * the server whatever happens to this page: a dropped connection, a proxy
 * timeout or a closed tab. This script only watches, retries and reports.
 */
( function () {
	'use strict';
	var cfg = window.bismikaSetupProgress;
	if ( ! cfg ) { return; }
	var body = document.body,
		msg = document.getElementById( 'bsp-msg' ),
		time = document.getElementById( 'bsp-time' ),
		actions = document.getElementById( 'bsp-actions' ),
		later = document.getElementById( 'bsp-later' ),
		started = Date.now(),
		finished = false,
		polling = false,
		tries = 0,
		idle = 0,
		MAX_TRIES = 3,
		clock;

	/* A request that gives up after `ms` milliseconds (0: never). */
	function post( action, ms ) {
		var data = new FormData(), ctl = window.AbortController ? new AbortController() : null, t;
		data.append( 'action', action );
		data.append( 'nonce', cfg.nonce );
		if ( ctl && ms ) { t = setTimeout( function () { ctl.abort(); }, ms ); }
		return fetch( cfg.ajax, { method: 'POST', body: data, credentials: 'same-origin', signal: ctl ? ctl.signal : undefined } ).then( function ( r ) {
			clearTimeout( t );
			if ( ! r.ok ) { throw new Error( r.status ); }
			return r.json();
		}, function ( e ) { clearTimeout( t ); throw e; } );
	}
	function say( text, state ) {
		msg.textContent = text;
		body.classList.toggle( 'is-failed', 'failed' === state );
	}
	function tick() {
		var s = Math.floor( ( Date.now() - started ) / 1000 );
		time.textContent = Math.floor( s / 60 ) + ':' + ( '0' + ( s % 60 ) ).slice( -2 );
	}
	function done( st ) {
		if ( finished ) { return; }
		finished = true;
		clearInterval( clock );
		body.classList.remove( 'is-failed' );
		body.classList.add( 'is-done' );
		say( cfg.text.done + ( st && st.changes ? ' ' + cfg.text.changes.replace( '%d', st.changes ) : '' ) );
		actions.hidden = false;
		if ( later ) { later.hidden = true; }
	}
	function run() {
		tries++;
		post( 'bismika_setup_run', 0 ).then( function ( r ) {
			var st = r && r.data;
			if ( st && ! st.pending ) { done( st ); }
		} ).catch( function () {
			/* A timeout or a cut connection: the server goes on. Keep polling. */
			if ( ! finished ) { say( navigator.onLine === false ? cfg.text.offline : cfg.text.failed, 'failed' ); }
		} );
		startPoll();
	}
	function startPoll() {
		if ( polling ) { return; }
		polling = true;
		setTimeout( poll, 4000 );
	}
	function poll() {
		if ( finished ) { return; }
		if ( navigator.onLine === false ) {
			say( cfg.text.offline, 'failed' );
			return; /* resumed by the "online" event */
		}
		post( 'bismika_setup_status', 20000 ).then( function ( r ) {
			var st = r && r.data;
			if ( st && ! st.pending ) { done( st ); return; }
			if ( st && st.running ) {
				idle = 0;
				if ( body.classList.contains( 'is-failed' ) ) { say( cfg.text.running ); }
			} else if ( st && ++idle >= 3 && tries < MAX_TRIES ) {
				/* Pending, nothing running, three checks in a row: the last run died. */
				idle = 0;
				say( cfg.text.retry );
				run();
				return;
			}
			setTimeout( poll, 4000 );
		} ).catch( function () {
			say( navigator.onLine === false ? cfg.text.offline : cfg.text.failed, 'failed' );
			setTimeout( poll, 8000 );
		} );
	}

	window.addEventListener( 'online', function () {
		if ( ! finished ) { say( cfg.text.running ); poll(); }
	} );
	window.addEventListener( 'offline', function () {
		if ( ! finished ) { say( cfg.text.offline, 'failed' ); }
	} );

	clock = setInterval( tick, 1000 );
	tick();
	post( 'bismika_setup_status', 20000 ).then( function ( r ) {
		var st = r && r.data;
		if ( st && ! st.pending ) { done( st ); return; }
		if ( st && st.running ) { say( cfg.text.waiting ); startPoll(); return; }
		run();
	} ).catch( function () {
		say( navigator.onLine === false ? cfg.text.offline : cfg.text.failed, 'failed' );
		startPoll();
	} );
} )();
