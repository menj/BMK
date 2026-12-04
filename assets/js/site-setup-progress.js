/* Site Setup progress screen (3.0.192): start the run, poll its state, report the result. */
( function () {
	'use strict';
	var cfg = window.bismikaSetupProgress;
	if ( ! cfg ) { return; }
	var body = document.body,
		msg = document.getElementById( 'bsp-msg' ),
		time = document.getElementById( 'bsp-time' ),
		actions = document.getElementById( 'bsp-actions' ),
		started = Date.now(),
		finished = false,
		polling = false,
		clock;

	function post( action ) {
		var data = new FormData();
		data.append( 'action', action );
		data.append( 'nonce', cfg.nonce );
		return fetch( cfg.ajax, { method: 'POST', body: data, credentials: 'same-origin' } ).then( function ( r ) {
			if ( ! r.ok ) { throw new Error( r.status ); }
			return r.json();
		} );
	}
	function tick() {
		var s = Math.floor( ( Date.now() - started ) / 1000 );
		time.textContent = Math.floor( s / 60 ) + ':' + ( '0' + ( s % 60 ) ).slice( -2 );
	}
	function done( st ) {
		if ( finished ) { return; }
		finished = true;
		clearInterval( clock );
		body.classList.add( 'is-done' );
		msg.textContent = cfg.text.done + ( st && st.changes ? ' ' + cfg.text.changes.replace( '%d', st.changes ) : '' );
		actions.hidden = false;
	}
	function fail() {
		if ( finished ) { return; }
		body.classList.add( 'is-failed' );
		msg.textContent = cfg.text.failed;
	}
	function startPoll() {
		if ( polling ) { return; }
		polling = true;
		poll();
	}
	function poll() {
		if ( finished ) { return; }
		post( 'bismika_setup_status' ).then( function ( r ) {
			var st = r && r.data;
			if ( st && ! st.pending ) { done( st ); return; }
			if ( st && st.running ) { body.classList.remove( 'is-failed' ); }
			setTimeout( poll, 4000 );
		} ).catch( function () { setTimeout( poll, 8000 ); } );
	}

	clock = setInterval( tick, 1000 );
	tick();
	post( 'bismika_setup_status' ).then( function ( r ) {
		var st = r && r.data;
		if ( st && ! st.pending ) { done( st ); return; }
		if ( st && st.running ) { msg.textContent = cfg.text.waiting; startPoll(); return; }
		post( 'bismika_setup_run' ).then( function ( r2 ) {
			var s2 = r2 && r2.data;
			if ( s2 && ! s2.pending ) { done( s2 ); } else { startPoll(); }
		} ).catch( function () { fail(); startPoll(); } ); // a proxy timeout: the run goes on server-side
		setTimeout( startPoll, 5000 );
	} ).catch( fail );
} )();
