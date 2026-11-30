<?php
/**
 * inc/wiki-preview/wiki-preview.php: previews of Wikipedia articles (3.0.1).
 *
 * A reader who hovers over (or, on a phone, taps) a link to Wikipedia in an
 * article sees a card with the opening of the Wikipedia article and its
 * picture, without leaving the page. Words an author has marked with
 * data-wikipedia-preview get the same card.
 *
 * The preview library (MIT licence) ships in assets/js/vendor/; its notice
 * is in inc/wiki-preview/BUNDLED.txt. The theme loads it only on articles
 * that contain a Wikipedia link or a marked word, so other pages carry none
 * of its weight. Colours come from the colour scheme; settings are in
 * Theme Options, Articles, Wikipedia previews.
 *
 * The cards show Wikipedia's own name and licence, as its content licence
 * (CC BY-SA) requires.
 *
 * Authors mark a word in the editor with the "Wikipedia preview" button in
 * the text toolbar (3.0.2): it searches Wikipedia and stores the article
 * chosen on the word (assets/js/wiki-preview-editor.js).
 *
 * If the separate preview plugin is still active, the theme's version waits
 * and inc/compat/absorbed.php takes over from it.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_WIKI_META = '_bismika_wiki_off';

/** Whether the article being shown gets previews. */
function bismika_wiki_applies() {
	if ( ! bismika_opt( 'bismika_wiki_on' ) || ! is_singular() || is_feed() ) {
		return false;
	}
	if ( function_exists( 'bismika_absorbed_loaded' ) && bismika_absorbed_loaded( 'wikipedia' ) ) {
		return false;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post || ! in_array( $post->post_type, (array) bismika_opt( 'bismika_wiki_post_types' ), true ) ) {
		return false;
	}
	if ( get_post_meta( $post->ID, BISMIKA_WIKI_META, true ) ) {
		return false;
	}
	$skip = array_filter( array_map( 'absint', explode( ',', (string) bismika_opt( 'bismika_wiki_excluded' ) ) ) );
	if ( in_array( (int) $post->ID, $skip, true ) ) {
		return false;
	}
	$text = (string) $post->post_content;
	$link = bismika_opt( 'bismika_wiki_detect' ) && preg_match( '~wikipedia\.org/wiki/~i', $text );
	return $link || false !== strpos( $text, 'data-wikipedia-preview' );
}

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! bismika_wiki_applies() ) {
		return;
	}
	wp_enqueue_script( 'bismika-wiki-lib', BISMIKA_URI . '/assets/js/vendor/wikipedia-preview.js', array(), '1.12.5', array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_enqueue_script( 'bismika-wiki', BISMIKA_URI . '/assets/js/wiki-preview.js', array( 'bismika-wiki-lib' ), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	$lang = sanitize_key( (string) bismika_opt( 'bismika_wiki_lang' ) );
	wp_localize_script( 'bismika-wiki', 'bismikaWiki', array(
		'detectLinks' => (bool) bismika_opt( 'bismika_wiki_detect' ),
		'scheme'      => in_array( bismika_opt( 'bismika_wiki_scheme' ), array( 'light', 'dark', 'detect' ), true ) ? bismika_opt( 'bismika_wiki_scheme' ) : 'light',
		'lang'        => '' !== $lang ? $lang : 'en',
	) );
	wp_enqueue_style( 'bismika-wiki', BISMIKA_URI . '/assets/css/wiki-preview.css', array( 'bismika-base' ), BISMIKA_VERSION );
	if ( 'plain' === bismika_opt( 'bismika_wiki_mark' ) ) {
		// "Like any other link": no dotted line and no tint on hover (3.0.125).
		wp_add_inline_style( 'bismika-wiki', '.bismika-prose a[href*="wikipedia.org/wiki/"],[data-wikipedia-preview],.bismika-prose a[href*="wikipedia.org/wiki/"]:hover,[data-wikipedia-preview]:hover{text-decoration:inherit;background-color:transparent}' );
	}
}, 30 );

/* Per-article switch in the editor sidebar, beside the closing mark's. */
add_action( 'add_meta_boxes', static function () {
	if ( ! bismika_opt( 'bismika_wiki_on' ) ) {
		return;
	}
	add_meta_box( 'bismika_wiki', __( 'Wikipedia previews', 'bismika' ), static function ( $post ) {
		wp_nonce_field( 'bismika_wiki_' . $post->ID, 'bismika_wiki_nonce' );
		printf(
			'<label><input type="checkbox" name="bismika_wiki_off" value="1" %s> %s</label>',
			checked( (bool) get_post_meta( $post->ID, BISMIKA_WIKI_META, true ), true, false ),
			esc_html__( 'No previews on this article', 'bismika' )
		);
	}, (array) bismika_opt( 'bismika_wiki_post_types' ), 'side', 'low' );
} );

add_action( 'save_post', static function ( $post_id ) {
	if ( ! isset( $_POST['bismika_wiki_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_wiki_nonce'] ) ), 'bismika_wiki_' . $post_id )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! empty( $_POST['bismika_wiki_off'] ) ) {
		update_post_meta( $post_id, BISMIKA_WIKI_META, true );
	} else {
		delete_post_meta( $post_id, BISMIKA_WIKI_META );
	}
} );

/* 3.0.2: the "Wikipedia preview" button in the editor's text toolbar. */
add_action( 'enqueue_block_editor_assets', static function () {
	if ( ! bismika_opt( 'bismika_wiki_on' ) || ( function_exists( 'bismika_absorbed_loaded' ) && bismika_absorbed_loaded( 'wikipedia' ) ) ) {
		return;
	}
	wp_enqueue_script( 'bismika-wiki-editor', BISMIKA_URI . '/assets/js/wiki-preview-editor.js', array( 'wp-rich-text', 'wp-block-editor', 'wp-element', 'wp-components', 'wp-i18n' ), BISMIKA_VERSION, true );
	$lang = sanitize_key( (string) bismika_opt( 'bismika_wiki_lang' ) );
	wp_localize_script( 'bismika-wiki-editor', 'bismikaWikiEditor', array( 'lang' => '' !== $lang ? $lang : 'en' ) );
	wp_enqueue_style( 'bismika-wiki-editor', BISMIKA_URI . '/assets/css/wiki-preview-editor.css', array(), BISMIKA_VERSION );
} );
