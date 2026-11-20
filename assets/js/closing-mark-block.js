/**
 * Closing mark block: places the mark where the author wants it.
 * The site renders the mark from Theme Options.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var sign = ( window.bismikaMark && window.bismikaMark.sign ) || '∎';

	wp.blocks.registerBlockType( 'bismika/closing-mark', {
		apiVersion: 3,
		title: __( 'Closing mark', 'bismika' ),
		description: __( 'Ends the article with the closing mark set in Theme Options. Articles with this block get no automatic mark.', 'bismika' ),
		category: 'text',
		icon: 'editor-paragraph',
		keywords: [ __( 'end', 'bismika' ), __( 'tombstone', 'bismika' ), __( 'finis', 'bismika' ) ],
		supports: { html: false, multiple: false, reusable: false },
		edit: function () {
			return el( 'p', useBlockProps( { style: { textAlign: 'right', color: 'var(--wp--preset--color--bismika-accent, #4267b2)' } } ), sign );
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp );
