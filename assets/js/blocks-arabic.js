/**
 * assets/js/blocks-arabic.js
 *
 * Gutenberg block definitions for Bismika Arabic content blocks.
 * Uses the WordPress global wp.* APIs — no build step required.
 *
 * Blocks registered:
 *   bismika/quran-verse  — Quranic verse in KFGQPC Hafs Uthmanic Script
 *   bismika/hadith-text  — Hadith / Arabic citation in Noto Naskh Arabic
 *
 * Rendering is server-side (PHP render_callback). This file handles
 * the block editor UI only: attributes, inspector controls, live preview.
 *
 * @package Bismika_Allahuma
 * @since   2.12.0
 */

( function( blocks, element, blockEditor, components, i18n ) {
    'use strict';

    var el          = element.createElement;
    var Fragment    = element.Fragment;
    var useState    = element.useState;
    var __          = i18n.__;

    var RichText        = blockEditor.RichText;
    var InspectorControls = blockEditor.InspectorControls;
    var useBlockProps   = blockEditor.useBlockProps;

    var PanelBody    = components.PanelBody;
    var TextControl  = components.TextControl;
    var RangeControl = components.RangeControl;
    var SelectControl = components.SelectControl;

    /* Font family strings passed from PHP via wp_localize_script */
    var fonts = window.bismikaArabicFonts || {};
    var t     = fonts.i18n || {};

    /* ================================================================
       BLOCK 1 — bismika/quran-verse
       ================================================================ */
    blocks.registerBlockType( 'bismika/quran-verse', {
        apiVersion: 3,
        title:       __( 'Quranic Verse', 'bismika' ),
        description: __( 'A Quranic verse in the KFGQPC Hafs Uthmanic Script font.', 'bismika' ),
        category:    'bismika-arabic',
        icon:        'format-quote',
        keywords:    [ 'quran', 'arabic', 'verse', 'ayah', 'uthmanic' ],

        attributes: {
            arabicText: { type: 'string', default: '' },
            verseRef:   { type: 'string', default: '' },
            fontSize:   { type: 'number', default: 1.8 },
        },

        edit: function( props ) {
            var attrs    = props.attributes;
            var setAttrs = props.setAttributes;

            var blockProps = useBlockProps( {
                className: 'bismika-quran-verse',
                dir: 'rtl',
                lang: 'ar',
            } );

            var textStyle = {
                fontFamily: fonts.quranFont || 'serif',
                fontSize:   ( attrs.fontSize || 1.8 ) + 'em',
                lineHeight: '2.4',
                direction:  'rtl',
                textAlign:  'right',
                display:    'block',
            };

            return el( Fragment, null,
                /* Inspector sidebar controls */
                el( InspectorControls, null,
                    el( PanelBody, { title: __( 'Verse settings', 'bismika' ), initialOpen: true },
                        el( TextControl, {
                            label:    t.verseRefLabel  || __( 'Verse reference', 'bismika' ),
                            value:    attrs.verseRef,
                            placeholder: t.verseRefPlacehold || 'e.g. Al-Baqarah 2:255',
                            onChange: function( val ) { setAttrs( { verseRef: val } ); },
                        } ),
                        el( RangeControl, {
                            label:    t.fontSizeLabel || __( 'Font size (em)', 'bismika' ),
                            value:    attrs.fontSize,
                            min:      1.2,
                            max:      3.0,
                            step:     0.1,
                            onChange: function( val ) { setAttrs( { fontSize: val } ); },
                        } )
                    )
                ),

                /* Block canvas */
                el( 'blockquote', blockProps,
                    el( RichText, {
                        tagName:     'p',
                        className:   'bismika-quran-verse__text',
                        style:       textStyle,
                        value:       attrs.arabicText,
                        placeholder: t.quranPlaceholder || __( 'Enter Quranic Arabic text\u2026', 'bismika' ),
                        onChange:    function( val ) { setAttrs( { arabicText: val } ); },
                        dir:         'rtl',
                        lang:        'ar',
                        allowedFormats: [ 'core/bold', 'core/italic' ],
                    } ),
                    attrs.verseRef && el( 'span', {
                        className: 'bismika-quran-verse__ref',
                        style:     { fontFamily: fonts.hadithFont || 'serif', direction: 'rtl', textAlign: 'right', display: 'block' },
                    }, attrs.verseRef )
                )
            );
        },

        /* save: null — server-side rendered */
        save: function() { return null; },
    } );


    /* ================================================================
       BLOCK 2 — bismika/hadith-text
       ================================================================ */
    blocks.registerBlockType( 'bismika/hadith-text', {
        apiVersion: 3,
        title:       __( 'Hadith / Arabic Citation', 'bismika' ),
        description: __( 'A hadith or scholarly Arabic citation in Noto Naskh Arabic.', 'bismika' ),
        category:    'bismika-arabic',
        icon:        'book',
        keywords:    [ 'hadith', 'arabic', 'citation', 'naskh' ],

        attributes: {
            arabicText: { type: 'string', default: '' },
            sourceText: { type: 'string', default: '' },
            fontWeight: { type: 'string', default: '400', enum: [ '400', '500', '600', '700' ] },
        },

        edit: function( props ) {
            var attrs    = props.attributes;
            var setAttrs = props.setAttributes;

            var blockProps = useBlockProps( {
                className: 'bismika-hadith-text',
                dir:  'rtl',
                lang: 'ar',
            } );

            var textStyle = {
                fontFamily: fonts.hadithFont || 'serif',
                fontSize:   '1.3em',
                lineHeight: '2.0',
                direction:  'rtl',
                textAlign:  'right',
                fontWeight: attrs.fontWeight || '400',
                display:    'block',
            };

            var weightOptions = [
                { label: __( 'Regular (400)', 'bismika' ),  value: '400' },
                { label: __( 'Medium (500)', 'bismika' ),   value: '500' },
                { label: __( 'SemiBold (600)', 'bismika' ), value: '600' },
                { label: __( 'Bold (700)', 'bismika' ),     value: '700' },
            ];

            return el( Fragment, null,
                /* Inspector sidebar */
                el( InspectorControls, null,
                    el( PanelBody, { title: __( 'Citation settings', 'bismika' ), initialOpen: true },
                        el( TextControl, {
                            label:    t.sourceLabel    || __( 'Source / Isnad', 'bismika' ),
                            value:    attrs.sourceText,
                            placeholder: t.sourcePlacehold || 'e.g. Sahih al-Bukhari, hadith 1',
                            onChange: function( val ) { setAttrs( { sourceText: val } ); },
                        } ),
                        el( SelectControl, {
                            label:    t.fontWeightLabel || __( 'Font weight', 'bismika' ),
                            value:    attrs.fontWeight,
                            options:  weightOptions,
                            onChange: function( val ) { setAttrs( { fontWeight: val } ); },
                        } )
                    )
                ),

                /* Block canvas */
                el( 'blockquote', blockProps,
                    el( RichText, {
                        tagName:     'p',
                        className:   'bismika-hadith-text__arabic bismika-hadith',
                        style:       textStyle,
                        value:       attrs.arabicText,
                        placeholder: t.hadithPlaceholder || __( 'Enter Arabic hadith or citation text\u2026', 'bismika' ),
                        onChange:    function( val ) { setAttrs( { arabicText: val } ); },
                        dir:         'rtl',
                        lang:        'ar',
                        allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
                    } ),
                    attrs.sourceText && el( 'cite', {
                        className: 'bismika-hadith-text__source',
                        style:     { direction: 'ltr', textAlign: 'left', display: 'block', fontStyle: 'italic' },
                    }, attrs.sourceText )
                )
            );
        },

        save: function() { return null; },
    } );

} )(
    window.wp.blocks,
    window.wp.element,
    window.wp.blockEditor,
    window.wp.components,
    window.wp.i18n
);
