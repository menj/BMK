/**
 * blocks-editorial.js — Gutenberg integrations for Bismika editorial features.
 *
 * Registered in this file
 * ───────────────────────
 *   1. core/pullquote "Bismika" block style variation
 *      Cosmetic UX marker — the front-end CSS already styles every
 *      .wp-block-pullquote identically to .bismika-pullquote, so this
 *      variation is purely an editorial signal that says "yes, this is
 *      the intended Bismika look."
 *
 *   2. bismika/footnote rich-text Format API
 *      Adds a "Wrap as footnote" toolbar button to the rich-text editor.
 *      Selection becomes [fn]selected text[/fn] — the existing footnote
 *      shortcode in inc/footnotes.php handles the rest.
 *
 *   3. bismika/footnotes server-aware block
 *      Static block whose save() returns the literal "[footnotes]" string.
 *      The block delimiters are stripped at render time and the bare
 *      [footnotes] shortcode is then expanded by do_shortcode (which runs
 *      AFTER do_blocks on the_content, so the [fn] counters are already
 *      populated). Editor preview is a dashed-border placeholder.
 *
 * @package Bismika_Allahuma
 * @since   2.14.0
 */

( function () {
	'use strict';

	if ( typeof wp === 'undefined' ) {
		return;
	}

	var blocks      = wp.blocks;
	var richText    = wp.richText;
	var element     = wp.element;
	var blockEditor = wp.blockEditor;
	var i18n        = wp.i18n;
	var __          = ( i18n && i18n.__ ) ? i18n.__ : function ( s ) { return s; };

	/* ── 1. Pullquote "Bismika" style variation ────────────────────────── */
	if ( blocks && typeof blocks.registerBlockStyle === 'function' ) {
		blocks.registerBlockStyle( 'core/pullquote', {
			name:  'bismika',
			label: __( 'Bismika', 'bismika' ),
		} );
	}

	/* ── 2. Footnote inline format ─────────────────────────────────────── */
	if (
		richText && typeof richText.registerFormatType === 'function' &&
		richText.insert && richText.create &&
		blockEditor && blockEditor.RichTextToolbarButton &&
		element
	) {
		richText.registerFormatType( 'bismika/footnote', {
			title:     __( 'Wrap as footnote', 'bismika' ),
			/*
			 * tagName/className are required by Format API but the format
			 * is never actually toggled-on — the click handler inserts the
			 * shortcode markers directly and lets the rendered output
			 * happen server-side. So this format never decorates content.
			 */
			tagName:   'span',
			className: 'bismika-fn-pending',
			edit: function ( props ) {
				var value    = props.value;
				var onChange = props.onChange;

				return element.createElement( blockEditor.RichTextToolbarButton, {
					icon:  'editor-customchar',
					title: __( 'Wrap selection as footnote', 'bismika' ),
					onClick: function () {
						var start = value.start;
						var end   = value.end;
						if ( start === undefined || end === undefined || start === end ) {
							return; // require non-empty selection
						}
						/*
						 * Insert the closing token first so the start index
						 * does not shift; then insert the opening token at
						 * the original start.
						 */
						var withClose = richText.insert(
							value,
							richText.create( { text: '[/fn]' } ),
							end,
							end
						);
						var withBoth = richText.insert(
							withClose,
							richText.create( { text: '[fn]' } ),
							start,
							start
						);
						onChange( withBoth );
					},
				} );
			},
		} );
	}

	/* ── 3. bismika/footnotes block ────────────────────────────────────── */
	if ( blocks && typeof blocks.registerBlockType === 'function' && element ) {
		blocks.registerBlockType( 'bismika/footnotes', {
			apiVersion:  3,
			title:       __( 'Footnotes List', 'bismika' ),
			description: __( 'Renders the accumulated [fn] footnotes for this post. Place once near the end of the article.', 'bismika' ),
			category:    'text',
			icon:        'editor-ol',
			keywords:    [ 'footnote', 'footnotes', 'references', 'fn' ],
			supports: {
				html:     false,
				multiple: false,
				reusable: false
			},
			edit: function () {
				// API v3 (iframed editor) requires block wrapper props on the root element.
				var wrapperProps = {
						className: 'bismika-footnotes-placeholder',
						style: {
							padding:      '14px 16px',
							border:       '1px dashed #aaa',
							background:   '#fafafa',
							color:        '#555',
							fontStyle:    'italic',
							textAlign:    'center',
							borderRadius: '3px'
						}
				};
				if ( blockEditor && typeof blockEditor.useBlockProps === 'function' ) {
					wrapperProps = blockEditor.useBlockProps( wrapperProps );
				}
				return element.createElement(
					'div',
					wrapperProps,
					__( 'Footnotes will appear here on the published post.', 'bismika' )
				);
			},
			save: function () {
				/*
				 * Returning RawHTML with the literal shortcode means the
				 * block's saved content is exactly "[footnotes]" with no
				 * wrapping element. do_blocks strips the block delimiters
				 * and emits "[footnotes]" into the filtered the_content
				 * stream, where do_shortcode (priority 11, after do_blocks
				 * at 9) expands it once the per-post [fn] storage has
				 * been populated by earlier shortcodes in the same pass.
				 *
				 * RawHTML is the same primitive WordPress core's
				 * core/shortcode block uses for the same purpose.
				 */
				return element.createElement( element.RawHTML, null, '[footnotes]' );
			},
		} );
	}

} )();
