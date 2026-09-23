/**
 * editor.js — Block editor enhancements for Bismika Allahuma.
 *
 * Registers block style variations that appear in the block sidebar
 * under Styles → so editors can apply them with a single click,
 * without touching "Additional CSS class" or shortcodes.
 *
 * Currently registered styles
 * ───────────────────────────
 *   core/quote → "Polemical"
 *     Adds class `is-style-polemical` to the blockquote wrapper.
 *     Renders identical output to:
 *       • the `blockquote-polemical` Additional CSS Class (legacy)
 *       • the [polemical] shortcode
 *     Front-end CSS lives in assets/css/single.css and main.css.
 *     Editor preview CSS lives in assets/css/editor.css.
 *
 * @package Bismika_Allahuma
 * @since   2.4.7
 */

( function () {
    'use strict';

    /* Guard — wp.blocks must be available (it always is in the editor,
     * but this prevents JS errors if the file is somehow loaded outside it). */
    if ( typeof wp === 'undefined' || typeof wp.blocks === 'undefined' ) {
        return;
    }

    /**
     * Polemical block style — core/quote
     *
     * Marks a quotation as adversarial or disputed: red left border,
     * monospace font, warm pinkish background. Use it to present
     * a polemicist's claim before responding to it.
     *
     * How to apply in the editor:
     *   1. Insert or select a Quote block.
     *   2. Open the Block sidebar (right panel).
     *   3. Click the "Styles" tab.
     *   4. Click "Polemical".
     *
     * The block will immediately preview the style. On the front end
     * it renders identically to the [polemical] shortcode.
     */
    wp.blocks.registerBlockStyle( 'core/quote', {
        name:  'polemical',
        label: 'Polemical',
    } );

} )();
