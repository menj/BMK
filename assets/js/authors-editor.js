/**
 * assets/js/authors-editor.js: the Writer panel in the editor sidebar (3.0.1).
 *
 * Reads and saves the article's Writer field through the REST API.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
( function ( wp, cfg ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var Panel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	if ( ! Panel || ! wp.coreData || ! wp.coreData.useEntityProp ) {
		return;
	}

	function Writer() {
		var type = wp.data.useSelect( function ( select ) {
			return select( 'core/editor' ).getCurrentPostType();
		} );
		var prop = wp.coreData.useEntityProp( 'postType', type || '', 'meta' );
		if ( ! type || ! prop[ 0 ] || ! Object.prototype.hasOwnProperty.call( prop[ 0 ], cfg.key ) ) {
			return null;
		}
		var meta = prop[ 0 ];
		return el( Panel, { name: 'bismika-writer', title: __( 'Writer', 'bismika' ) },
			el( wp.components.TextControl, {
				label: __( 'Written by', 'bismika' ),
				value: meta[ cfg.key ] || '',
				placeholder: cfg.fallback || '',
				help: __( 'Separate two or more writers with commas. Empty: the writer set in Theme Options, Authors.', 'bismika' ),
				onChange: function ( v ) {
					var next = {};
					next[ cfg.key ] = v;
					prop[ 1 ]( next );
				},
				__nextHasNoMarginBottom: true
			} )
		);
	}

	wp.plugins.registerPlugin( 'bismika-writer', { render: Writer, icon: null } );
}( window.wp, window.bismikaAuthors || { key: 'guest-author' } ) );
