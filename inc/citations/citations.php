<?php
/**
 * inc/citations/citations.php: academic citations for articles.
 *
 * A citation box readers can copy in twenty styles and export in six file
 * formats, inline and bibliography modes, the Citation block, Google
 * Scholar, JSON-LD and Open Graph academic tags, and optional statistics.
 *
 * Settings: Appearance, Theme Options, Citations.
 * Statistics: Appearance, Citation Statistics.
 * Shortcodes: [cite] and [cite_bibliography]. Block: bismika/citation.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/* Shared state for the shortcodes, filled once Theme Options can be read. */
global $bismika_cite_setting, $bismika_cite_citation_data, $bismika_cite_cited_posts,
	$bismika_cite_ref_counter, $bismika_cite_bibliography_mode, $bismika_cite_instance_counter;
$bismika_cite_setting           = array();
$bismika_cite_citation_data     = array();
$bismika_cite_cited_posts       = array();
$bismika_cite_ref_counter       = 0;
$bismika_cite_bibliography_mode = false;
$bismika_cite_instance_counter  = 0;

add_action( 'init', function () {
	$GLOBALS['bismika_cite_setting'] = bismika_cite_settings();
}, 1 );

require __DIR__ . '/formats.php';
require __DIR__ . '/metadata.php';
require __DIR__ . '/statistics.php';
require __DIR__ . '/screen.php';

/* -------------------------------------------------------------
 * Front-end assets: only on pages that carry a citation.
 * ----------------------------------------------------------- */

/** Whether the current singular page shows a citation box or bibliography. */
function bismika_cite_page_has_citation() {
	if ( ! is_singular() ) {
		return false;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return false;
	}
	$s = $GLOBALS['bismika_cite_setting'] ? $GLOBALS['bismika_cite_setting'] : bismika_cite_settings();
	if ( 'yes' === $s['auto_display'] && in_array( $post->post_type, (array) $s['post_types'], true ) ) {
		return true;
	}
	return has_shortcode( $post->post_content, 'cite' )
		|| has_shortcode( $post->post_content, 'cite_bibliography' )
		|| has_block( 'bismika/citation', $post );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! bismika_cite_page_has_citation() ) {
		return;
	}
	wp_enqueue_style( 'bismika-citations', BISMIKA_URI . '/assets/css/citations.css', array( 'bismika-base' ), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-citations', BISMIKA_URI . '/assets/js/citations.js', array( 'jquery' ), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 25 );

/* Citation data for the boxes on the page: shared values once, then one entry per box. */
add_action( 'wp_footer', function () {
	global $bismika_cite_citation_data, $bismika_cite_setting;
	if ( empty( $bismika_cite_citation_data ) ) {
		return;
	}
	$shared = array(
		'styles'          => bismika_cite_get_citation_styles(),
		'ajaxUrl'         => esc_url( admin_url( 'admin-ajax.php' ) ),
		'enableAnalytics' => 'yes' === ( $bismika_cite_setting['enable_analytics'] ?? 'no' ),
		'requireConsent'  => 'yes' === ( $bismika_cite_setting['require_consent_for_analytics'] ?? 'yes' ),
	);
	echo '<script>window.bismikaCiteSharedData=' . wp_json_encode( $shared ) . ';window.bismikaCiteCitationData=' . wp_json_encode( $bismika_cite_citation_data ) . ';</script>' . "\n";
}, 5 );

/* -------------------------------------------------------------
 * Citation block
 * ----------------------------------------------------------- */
add_action( 'init', function () {
	wp_register_script( 'bismika-citation-block', BISMIKA_URI . '/assets/js/citations-block.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-data' ), BISMIKA_VERSION, true );
	wp_register_style( 'bismika-citation-block', BISMIKA_URI . '/assets/css/citations-editor.css', array( 'wp-edit-blocks' ), BISMIKA_VERSION );
	register_block_type( 'bismika/citation', array(
		'editor_script'   => 'bismika-citation-block',
		'editor_style'    => 'bismika-citation-block',
		'attributes'      => array(
			'citationStyle'  => array( 'type' => 'string', 'default' => 'apa' ),
			'mode'           => array( 'type' => 'string', 'default' => 'box' ),
			'showExport'     => array( 'type' => 'boolean', 'default' => true ),
			'showToggle'     => array( 'type' => 'boolean', 'default' => true ),
			'showCopy'       => array( 'type' => 'boolean', 'default' => true ),
			'showLink'       => array( 'type' => 'boolean', 'default' => true ),
			'customAuthor'   => array( 'type' => 'string', 'default' => '' ),
			'formats'        => array( 'type' => 'string', 'default' => '' ),
			'excludeFormats' => array( 'type' => 'string', 'default' => '' ),
			'page'           => array( 'type' => 'string', 'default' => '' ),
		),
		'render_callback' => 'bismika_cite_render_block',
	) );
} );

add_action( 'enqueue_block_editor_assets', function () {
	$formats = array();
	foreach ( bismika_cite_get_format_metadata() as $key => $meta ) {
		$formats[] = array( 'label' => $meta['name'], 'value' => $key );
	}
	$user = wp_get_current_user();
	wp_localize_script( 'bismika-citation-block', 'bismikaCiteBlockData', array(
		'formats'         => $formats,
		'styles'          => bismika_cite_get_citation_styles(),
		'siteName'        => html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
		'siteUrl'         => home_url( '/' ),
		'language'        => bismika_cite_get_language_code(),
		'currentUserName' => $user->display_name ? $user->display_name : __( 'Author', 'bismika' ),
	) );
} );

/**
 * Server-side render for the Citation block: block attributes become
 * [cite] attributes.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function bismika_cite_render_block( $attributes ) {
	$on = static function ( $key ) use ( $attributes ) {
		return ( ! isset( $attributes[ $key ] ) || $attributes[ $key ] ) ? 'true' : 'false';
	};
	return bismika_cite_display_citation( array(
		'style'           => $attributes['citationStyle'] ?? 'apa',
		'mode'            => $attributes['mode'] ?? 'box',
		'show_copy'       => $on( 'showCopy' ),
		'show_export'     => $on( 'showExport' ),
		'show_toggle'     => $on( 'showToggle' ),
		'link'            => $on( 'showLink' ),
		'custom_author'   => $attributes['customAuthor'] ?? '',
		'formats'         => $attributes['formats'] ?? '',
		'exclude_formats' => $attributes['excludeFormats'] ?? '',
		'page'            => $attributes['page'] ?? '',
	) );
}
