/**
 * assets/js/abstract-editor.js: the Abstract block in the editor (3.0.1).
 *
 * The box holds one paragraph of at most the number of words set in Theme
 * Options (100 unless changed). The count shows under the box; over the
 * limit, the article cannot be saved until the abstract is shortened. The
 * page draws the box on the server, so save() returns only the inner
 * content.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
( function ( wp, cfg ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;
	var styles = [ { label: __( 'As set in Theme Options', 'bismika' ), value: '' } ];
	Object.keys( cfg.styles || {} ).forEach( function ( k ) {
		styles.push( { label: cfg.styles[ k ], value: k } );
	} );
	var tags = [ 'div', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span' ].map( function ( t ) {
		return { label: t, value: t };
	} );

	wp.blocks.registerBlockType( 'bismika/abstract', {
		apiVersion: 3,
		title: __( 'Abstract', 'bismika' ),
		description: __( 'A boxed summary at the head of the article. Its text also goes into the article’s structured data.', 'bismika' ),
		icon: 'text-page',
		category: 'text',
		attributes: {
			title: { type: 'string', default: '' },
			subtitle: { type: 'string', default: '' },
			titleTag: { type: 'string', default: 'div' },
			style: { type: 'string', default: '' },
			bgColor: { type: 'string', default: '' },
			bgColorEnd: { type: 'string', default: '' },
			textColor: { type: 'string', default: '' },
			titleColor: { type: 'string', default: '' },
			accentColor: { type: 'string', default: '' }
		},
		edit: function ( props ) {
			var max = parseInt( cfg.words, 10 ) || 100;
			var lockKey = 'bismika-abstract-' + props.clientId;
			var count = wp.data.useSelect( function ( select ) {
				var text = select( 'core/block-editor' ).getBlocks( props.clientId ).map( function ( b ) {
					var c = b.attributes && b.attributes.content;
					c = c && c.toString ? c.toString() : String( c || '' );
					return c.replace( /<[^>]+>/g, ' ' );
				} ).join( ' ' ).trim();
				return text ? text.split( /\s+/ ).length : 0;
			}, [ props.clientId ] );
			var over = count > max;
			wp.element.useEffect( function () {
				var ed = wp.data.dispatch( 'core/editor' );
				if ( ! ed || ! ed.lockPostSaving ) {
					return;
				}
				if ( over ) {
					ed.lockPostSaving( lockKey );
				} else {
					ed.unlockPostSaving( lockKey );
				}
				return function () {
					ed.unlockPostSaving( lockKey );
				};
			}, [ over ] );
			var a = props.attributes;
			var set = props.setAttributes;
			var look = cfg.styles && cfg.styles[ a.style ] ? ' bismika-abstract--' + a.style : '';
			var props2 = be.useBlockProps( { className: 'bismika-abstract' + ( look || ' bismika-abstract--' + ( cfg.look || 'summary' ) ) } );

			return el( wp.element.Fragment, null,
				el( be.InspectorControls, null,
					el( c.PanelBody, { title: __( 'Box', 'bismika' ), initialOpen: true },
						el( c.TextControl, { label: __( 'Title', 'bismika' ), value: a.title, placeholder: cfg.title, onChange: function ( v ) { set( { title: v } ); } } ),
						el( c.TextControl, { label: __( 'Subtitle', 'bismika' ), value: a.subtitle, onChange: function ( v ) { set( { subtitle: v } ); } } ),
						el( c.SelectControl, { label: __( 'Title element', 'bismika' ), value: a.titleTag, options: tags, onChange: function ( v ) { set( { titleTag: v } ); } } ),
						el( c.SelectControl, { label: __( 'Look', 'bismika' ), value: a.style, options: styles, onChange: function ( v ) { set( { style: v } ); } } )
					)
				),
				el( 'div', props2,
					el( 'div', { className: 'bismika-abstract__title' }, a.title || cfg.title ),
					a.subtitle ? el( 'div', { className: 'bismika-abstract__subtitle' }, a.subtitle ) : null,
					el( 'div', { className: 'bismika-abstract__content' },
						el( be.InnerBlocks, {
							template: [ [ 'core/paragraph', { placeholder: __( 'Write the abstract: one paragraph…', 'bismika' ) } ] ],
							templateLock: 'insert',
							allowedBlocks: [ 'core/paragraph' ]
						} )
					),
					el( 'div', { className: 'bismika-abstract__count' + ( over ? ' is-over' : '' ), 'aria-live': 'polite' },
						over
							? wp.i18n.sprintf( __( '%1$d words: an abstract has at most %2$d. Shorten it to save the article.', 'bismika' ), count, max )
							: wp.i18n.sprintf( __( '%1$d of %2$d words', 'bismika' ), count, max )
					)
				)
			);
		},
		save: function () {
			return el( be.InnerBlocks.Content );
		}
	} );
}( window.wp, window.bismikaAbstract || {} ) );
