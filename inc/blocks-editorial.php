<?php
/**
 * inc/blocks-editorial.php — Gutenberg integrations for editorial shortcodes.
 *
 * Wires up the editor-side JavaScript that registers:
 *
 *   1. core/pullquote "Bismika" block style variation
 *   2. bismika/footnote rich-text Format API toolbar button
 *   3. bismika/footnotes block (renders [footnotes] on the front end)
 *
 * The bismika/footnotes block is intentionally a STATIC block: its save()
 * returns the literal string "[footnotes]". The block delimiters are
 * stripped at render time and the bare shortcode is then expanded by
 * do_shortcode, which runs at a LATER the_content priority than do_blocks.
 * This ordering is important — when the_content is filtered, do_blocks
 * runs first (priority 9) and emits "[footnotes]" into the stream;
 * do_shortcode runs next (priority 11) and the [fn] markers earlier in
 * the post have already populated the per-post footnote storage by the
 * time [footnotes] is expanded.
 *
 * Editor JS lives in assets/js/blocks-editorial.js.
 *
 * @package Bismika_Allahuma
 * @since   2.14.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Enqueue the editor JS in the block editor only.
 *
 * Dependencies:
 *   wp-blocks       — registerBlockType, registerBlockStyle
 *   wp-element      — createElement
 *   wp-block-editor — RichTextToolbarButton
 *   wp-rich-text    — registerFormatType, insert, create
 *   wp-i18n         — __()
 *   wp-dom-ready    — defers registration until DOM is ready
 */
add_action( 'enqueue_block_editor_assets', 'bismika_enqueue_editorial_block_assets' );

function bismika_enqueue_editorial_block_assets() {
	wp_enqueue_script(
		'bismika-blocks-editorial',
		BISMIKA_URI . '/assets/js/blocks-editorial.js',
		[ 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-rich-text', 'wp-i18n', 'wp-dom-ready' ],
		BISMIKA_VERSION,
		true
	);
}

/*
 * Server-side block registration so the bismika/footnotes block is known
 * to PHP. Without this, the block parser would treat the static save()
 * output as plain text but Gutenberg would not recognise the block in
 * existing posts during editor rehydration. Static block, no
 * render_callback — its save() output is the rendered output.
 */
add_action( 'init', 'bismika_register_footnotes_block' );

function bismika_register_footnotes_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	register_block_type( 'bismika/footnotes', [
		'api_version' => 3,
		'editor_script' => 'bismika-blocks-editorial',
	] );
}
