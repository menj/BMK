/**
 * assets/js/wiki-preview-editor.js: "Wikipedia preview" in the editor's
 * text toolbar (3.0.2).
 *
 * Select a word, press the button, pick the Wikipedia article it means:
 * the word is marked (data-wikipedia-preview, data-wp-title, data-wp-lang)
 * and readers get the preview card on hover or tap. Press the button on a
 * marked word to see its article, change it or remove the mark.
 *
 * Search uses Wikipedia's public search (CORS, no key). Settings come from
 * inc/wiki-preview/wiki-preview.php (bismikaWikiEditor).
 */
( function ( wp ) {
	'use strict';
	if ( ! wp || ! wp.richText || ! wp.blockEditor || ! wp.element || ! wp.components ) {
		return;
	}
	var el = wp.element.createElement;
	var useState = wp.element.useState;
	var useEffect = wp.element.useEffect;
	var __ = wp.i18n ? wp.i18n.__ : function ( s ) {
		return s;
	};
	var cfg = window.bismikaWikiEditor || { lang: 'en' };
	var NAME = 'bismika/wiki-preview';

	function search( lang, term ) {
		var url = 'https://' + encodeURIComponent( lang ) + '.wikipedia.org/w/api.php?action=query&list=search&srlimit=6&srprop=snippet&format=json&origin=*&srsearch=' + encodeURIComponent( term );
		return window.fetch( url ).then( function ( r ) {
			return r.json();
		} ).then( function ( d ) {
			return ( d && d.query && d.query.search ) ? d.query.search.map( function ( s ) {
				return { title: s.title, text: String( s.snippet || '' ).replace( /<[^>]+>/g, '' ) };
			} ) : [];
		} );
	}

	function Panel( props ) {
		var active = props.activeAttributes || {};
		var selected = wp.richText.getTextContent( wp.richText.slice( props.value ) );
		var st = useState( active.title || selected );
		var term = st[ 0 ];
		var setTerm = st[ 1 ];
		var lg = useState( active.lang || cfg.lang || 'en' );
		var lang = lg[ 0 ];
		var setLang = lg[ 1 ];
		var rs = useState( [] );
		var results = rs[ 0 ];
		var setResults = rs[ 1 ];
		var ld = useState( false );
		var loading = ld[ 0 ];
		var setLoading = ld[ 1 ];

		useEffect( function () {
			if ( ! term || term.length < 2 ) {
				setResults( [] );
				return undefined;
			}
			var live = true;
			setLoading( true );
			var timer = setTimeout( function () {
				search( lang, term ).then( function ( r ) {
					if ( live ) {
						setResults( r );
						setLoading( false );
					}
				} ).catch( function () {
					if ( live ) {
						setResults( [] );
						setLoading( false );
					}
				} );
			}, 300 );
			return function () {
				live = false;
				clearTimeout( timer );
			};
		}, [ term, lang ] );

		function choose( title ) {
			props.onChange( wp.richText.applyFormat( props.value, {
				type: NAME,
				attributes: { preview: '', title: title, lang: lang }
			} ) );
			props.onClose();
		}

		return el( wp.components.Popover, {
			className: 'bismika-wiki-pop',
			anchor: props.anchor,
			placement: 'bottom',
			onClose: props.onClose,
			focusOnMount: 'firstElement'
		}, el( 'div', { className: 'bismika-wiki-pop__body' },
			el( 'div', { className: 'bismika-wiki-pop__search' },
				el( wp.components.TextControl, {
					label: __( 'Wikipedia article', 'bismika' ),
					value: term,
					onChange: setTerm,
					__nextHasNoMarginBottom: true
				} ),
				el( wp.components.TextControl, {
					label: __( 'Language', 'bismika' ),
					value: lang,
					className: 'bismika-wiki-pop__lang',
					onChange: function ( v ) {
						setLang( String( v ).toLowerCase().replace( /[^a-z-]/g, '' ).slice( 0, 12 ) || 'en' );
					},
					__nextHasNoMarginBottom: true
				} )
			),
			loading ? el( wp.components.Spinner ) : null,
			el( 'ul', { className: 'bismika-wiki-pop__list', role: 'listbox' }, results.map( function ( r ) {
				return el( 'li', { key: r.title },
					el( 'button', { type: 'button', className: 'bismika-wiki-pop__item' + ( r.title === active.title ? ' is-current' : '' ), onClick: function () {
						choose( r.title );
					} },
						el( 'strong', null, r.title ),
						el( 'span', null, r.text )
					)
				);
			} ) ),
			( ! loading && term && term.length > 1 && ! results.length ) ? el( 'p', { className: 'bismika-wiki-pop__none' }, __( 'No article found.', 'bismika' ) ) : null,
			props.isActive ? el( 'div', { className: 'bismika-wiki-pop__foot' },
				el( wp.components.ExternalLink, { href: 'https://' + ( active.lang || 'en' ) + '.wikipedia.org/wiki/' + encodeURIComponent( String( active.title || '' ).replace( / /g, '_' ) ) }, active.title ),
				el( wp.components.Button, { variant: 'tertiary', isDestructive: true, onClick: function () {
					props.onChange( wp.richText.removeFormat( props.value, NAME ) );
					props.onClose();
				} }, __( 'Remove preview', 'bismika' ) )
			) : null
		) );
	}

	function Edit( props ) {
		var o = useState( false );
		var open = o[ 0 ];
		var setOpen = o[ 1 ];
		var anchor = wp.richText.useAnchor ? wp.richText.useAnchor( { editableContentElement: props.contentRef && props.contentRef.current, settings: settings } ) : undefined;
		return el( wp.element.Fragment, null,
			el( wp.blockEditor.RichTextToolbarButton, {
				icon: 'info-outline',
				title: __( 'Wikipedia preview', 'bismika' ),
				isActive: props.isActive,
				onClick: function () {
					setOpen( true );
				}
			} ),
			open ? el( Panel, {
				value: props.value,
				onChange: props.onChange,
				isActive: props.isActive,
				activeAttributes: props.activeAttributes,
				anchor: anchor,
				onClose: function () {
					setOpen( false );
				}
			} ) : null
		);
	}

	var settings = {
		title: __( 'Wikipedia preview', 'bismika' ),
		tagName: 'span',
		className: 'wmf-wp-with-preview',
		attributes: { preview: 'data-wikipedia-preview', title: 'data-wp-title', lang: 'data-wp-lang' },
		edit: Edit
	};
	wp.richText.registerFormatType( NAME, settings );
}( window.wp ) );
