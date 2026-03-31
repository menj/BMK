/**
 * Bismika Allahuma — Theme Options tab switching
 * Runs directly (no DOMContentLoaded wrapper) because WordPress
 * loads this script in the footer — DOM is already ready.
 */
( function () {
    'use strict';

    var tabs   = document.querySelectorAll( '.ba-tab' );
    var panels = document.querySelectorAll( '.ba-tab-panel' );
    var hidden = document.getElementById( 'ba_active_tab' );

    if ( ! tabs.length ) return;

    tabs.forEach( function ( tab ) {
        tab.addEventListener( 'click', function () {
            var target = this.getAttribute( 'data-tab' );

            tabs.forEach( function ( t ) {
                t.classList.remove( 'is-active' );
                t.setAttribute( 'aria-selected', 'false' );
            } );
            panels.forEach( function ( p ) {
                p.classList.remove( 'is-active' );
            } );

            this.classList.add( 'is-active' );
            this.setAttribute( 'aria-selected', 'true' );

            var panel = document.getElementById( 'tab-' + target );
            if ( panel ) panel.classList.add( 'is-active' );

            if ( hidden ) hidden.value = target;
        } );
    } );

} )();
