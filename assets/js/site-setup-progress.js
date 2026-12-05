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
		clock,
		pct = document.getElementById( 'bsp-pct' ),
		count = document.getElementById( 'bsp-count' ),
		stepEl = document.getElementById( 'bsp-step' ),
		bar = document.getElementById( 'bsp-bar' ),
		fill = document.getElementById( 'bsp-fill' ),
		left = document.getElementById( 'bsp-left' ),
		cells = document.querySelectorAll( '#bsp-grid li' ),
		steps = cfg.steps || [];

	function fmt( s ) { return Math.floor( s / 60 ) + ':' + ( '0' + ( s % 60 ) ).slice( -2 ); }
	/* Paint the run's position: percentage, bar, step name, grid, time left. */
	function show( p ) {
		/* 3.0.259: a record from an earlier version is the last run's, not this one's. */
		if ( ! p || ! p.n || String( p.v || '' ) !== String( cfg.version ) ) { return; }
		var i = Math.min( p.i, p.n ), sub = i < p.n ? Math.min( 1, Math.max( 0, +p.sub || 0 ) ) : 0,
			v = Math.min( 100, Math.floor( ( i + sub ) / p.n * 100 ) ), k, ran, rate, grid;
		/* 3.0.255: the run's own step list, which is usually a few steps, not all of them. */
		if ( p.steps && p.steps.length === p.n ) {
			steps = p.steps;
			if ( cells.length !== p.n ) {
				grid = document.getElementById( 'bsp-grid' );
				grid.textContent = '';
				for ( k = 0; k < p.n; k++ ) { grid.appendChild( document.createElement( 'li' ) ).title = steps[ k ]; }
				cells = grid.querySelectorAll( 'li' );
			}
		}
		pct.firstChild.nodeValue = v;
		fill.style.width = v + '%';
		bar.setAttribute( 'aria-valuenow', v );
		if ( i < p.n ) {
			count.textContent = cfg.text.step.replace( '%1$d', i + 1 ).replace( '%2$d', p.n );
			stepEl.textContent = steps.length === p.n ? steps[ i ] : String( p.step || '' ).replace( /_/g, ' ' );
		}
		for ( k = 0; k < cells.length; k++ ) {
			cells[ k ].className = k < i ? 'is-done' : ( k === i ? 'is-now' : '' );
		}
		ran = p.start ? Date.now() / 1000 - p.start : 0;
		if ( i + sub > 0.5 && ran > 5 && i < p.n ) {
			rate = ran / ( i + sub );
			left.textContent = cfg.text.left.replace( '%s', fmt( Math.max( 1, Math.round( rate * ( p.n - i - sub ) ) ) ) );
		}
	}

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
		time.textContent = fmt( s );
	}
	function done( st ) {
		if ( finished ) { return; }
		finished = true;
		clearInterval( clock );
		body.classList.remove( 'is-failed' );
		body.classList.add( 'is-done' );
		say( cfg.text.done + ( st && st.changes ? ' ' + cfg.text.changes.replace( '%d', st.changes ) : '' ) );
		show( { v: cfg.version, i: cells.length || 1, n: cells.length || 1 } );
		count.textContent = '';
		stepEl.textContent = cfg.text.complete;
		document.getElementById( 'bsp-title' ).textContent = cfg.text.updated;
		left.textContent = '';
		document.title = '\u2713 ' + cfg.text.complete;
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
		setTimeout( poll, 2000 );
	}
	function poll() {
		if ( finished ) { return; }
		if ( navigator.onLine === false ) {
			say( cfg.text.offline, 'failed' );
			return; /* resumed by the "online" event */
		}
		post( 'bismika_setup_status', 20000 ).then( function ( r ) {
			var st = r && r.data;
			if ( st ) { show( st.progress ); }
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
