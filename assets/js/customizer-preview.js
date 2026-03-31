/**
 * Bismika Allahuma — customizer-preview.js
 * Live-preview bindings for wp.customize postMessage transport.
 */
( function( $ ) {
    'use strict';

    var root = document.documentElement;

    function bindColor( settingId, cssVar ) {
        wp.customize( settingId, function( value ) {
            value.bind( function( newVal ) {
                root.style.setProperty( cssVar, newVal );
            } );
        } );
    }

    bindColor( 'bismika_color_primary',  '--bm-primary'  );
    bindColor( 'bismika_color_dark',     '--bm-dark'     );
    bindColor( 'bismika_color_light_bg', '--bm-light-bg' );
    bindColor( 'bismika_color_text',     '--bm-text'     );
    bindColor( 'bismika_color_border',   '--bm-border'   );

    wp.customize( 'bismika_body_font_size', function( value ) {
        value.bind( function( newVal ) {
            document.body.style.fontSize = newVal + 'px';
        } );
    } );

    wp.customize( 'bismika_single_font_size', function( value ) {
        value.bind( function( newVal ) {
            document.querySelectorAll( '.bismika-single-content' ).forEach( function( el ) {
                el.style.fontSize = newVal + 'px';
            } );
        } );
    } );

    wp.customize( 'bismika_show_topbar', function( value ) {
        value.bind( function( show ) {
            var topbar = document.querySelector( '.bismika-topbar' );
            if ( topbar ) topbar.style.display = show ? '' : 'none';
        } );
    } );

} )( jQuery );
