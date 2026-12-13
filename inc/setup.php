<?php
/**
 * inc/setup.php: theme supports, image sizes, glossary post type,
 * excerpt length, body classes and two small reader conveniences.
 *
 * 3.0.0 is a block theme: templates, template parts and menus live in
 * templates/, parts/ and wp_navigation posts. The classic sidebars, menu
 * locations and Site Editor redirect of 2.x are gone.
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   3.0.0 Block theme supports; classic menus and sidebars removed.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'bismika_setup' );
function bismika_setup() {
	load_theme_textdomain( 'bismika', BISMIKA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	/* Patterns ship with the theme; remote core patterns add noise to the inserter. */
	remove_theme_support( 'core-block-patterns' );

	add_image_size( 'bismika-featured-large', 1920, 0, false );
	add_image_size( 'bismika-card', 800, 450, true );
	add_image_size( 'bismika-thumb', 300, 200, true );
	add_image_size( 'bismika-card-small', 400, 225, true );

	add_editor_style( 'assets/css/editor.css' );
}

/* The parent's own patterns describe a different site; keep the inserter to ours. */
add_action( 'init', function () {
	/* Read the parent's pattern headers only: asking the registry for every
	 * pattern would run each PHP pattern file (ours included) during init,
	 * before the page's query exists. */
	$registry = WP_Block_Patterns_Registry::get_instance();
	$parent   = wp_get_theme( get_template() );
	if ( ! method_exists( $parent, 'get_block_patterns' ) ) {
		return;
	}
	foreach ( (array) $parent->get_block_patterns() as $pattern ) {
		if ( ! empty( $pattern['slug'] ) && $registry->is_registered( $pattern['slug'] ) ) {
			unregister_block_pattern( $pattern['slug'] );
		}
	}
}, 20 );

/* Pattern category for the theme's sections. */
add_action( 'init', function () {
	register_block_pattern_category( 'bismika', array( 'label' => __( 'Bismika Allahuma', 'bismika' ) ) );
} );

/* Generated excerpts are long enough to be cut to characters on cards (3.0.16: bismika_card_excerpt()). */
add_filter( 'excerpt_length', function () {
	return 60;
}, 999 );

/* A plain ellipsis: every card links its title, so a second link is noise. */
add_filter( 'excerpt_more', function () {
	return '&hellip;';
} );

add_filter( 'document_title_separator', function () {
	return '·';
} );

add_filter( 'body_class', function ( $classes ) {
	if ( is_singular( 'post' ) ) {
		$classes[] = 'bismika-is-single';
	}
	if ( is_archive() || is_home() || is_search() ) {
		$classes[] = 'bismika-is-archive';
	}
	if ( is_front_page() ) {
		$classes[] = 'bismika-is-home';
	}
	return $classes;
} );

/* Glossary terms, used by inc/glossary-linker.php. */
add_action( 'init', function () {
	register_post_type( 'glossary', array(
		'labels'       => array(
			'name'          => __( 'Glossary', 'bismika' ),
			'singular_name' => __( 'Glossary Term', 'bismika' ),
			'add_new_item'  => __( 'Add New Term', 'bismika' ),
			'edit_item'     => __( 'Edit Term', 'bismika' ),
		),
		'public'       => true,
		'rewrite'      => array( 'slug' => 'glossary', 'with_front' => false ),
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-book-alt',
		'supports'     => array( 'title', 'editor', 'revisions' ),
		'show_in_rest' => true,
	) );
} );

/* ?random=1 sends the reader to a random published article. */
add_action( 'template_redirect', function () {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only redirect.
	if ( ! isset( $_GET['random'] ) || '1' !== sanitize_text_field( wp_unslash( $_GET['random'] ) ) ) {
		return;
	}
	$posts = get_posts( array( 'post_type' => 'post', 'posts_per_page' => 1, 'orderby' => 'rand', 'fields' => 'ids' ) );
	if ( $posts ) {
		wp_safe_redirect( get_permalink( $posts[0] ), 302 );
		exit;
	}
} );

/* ?sort=most-commented orders an archive by discussion. */
add_action( 'pre_get_posts', function ( $query ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only sort.
	if ( ! is_admin() && $query->is_main_query() && isset( $_GET['sort'] ) && 'most-commented' === sanitize_text_field( wp_unslash( $_GET['sort'] ) ) ) {
		$query->set( 'orderby', 'comment_count' );
		$query->set( 'order', 'DESC' );
	}
} );

/* Archive pages carry twelve cards: four rows of three. */
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_archive() || $query->is_search() || $query->is_home() ) ) {
		$query->set( 'posts_per_page', 13 );
	}
} );

/*
 * One-time move of 2.x settings to the 3.0.0 layout. Counts that still hold
 * the old defaults take the new ones (the home page sections changed shape),
 * and in-article ads repeat in long articles. Values someone chose keep.
 * @since 3.0.0
 */
add_action( 'admin_init', function () {
	if ( get_option( 'bismika_migrated_300' ) ) {
		return;
	}
	$moves = array(
		'bismika_count_opinions'       => array( 4, 3 ),
		'bismika_count_polemics'       => array( 4, 5 ),
		'bismika_count_latest'         => array( 4, 6 ),
		'bismika_topic_row_count'      => array( 5, 3 ),
		'bismika_ads_incontent_repeat' => array( 0, 8 ),
		'bismika_ads_archive_after'    => array( 4, 6 ),
	);
	foreach ( $moves as $key => $pair ) {
		$current = get_theme_mod( $key, null );
		if ( null !== $current && (int) $current === $pair[0] ) {
			set_theme_mod( $key, $pair[1] );
		}
	}
	if ( '' === (string) get_theme_mod( 'bismika_support_url', '' ) && null !== get_theme_mod( 'bismika_support_url', null ) ) {
		remove_theme_mod( 'bismika_support_url' ); // Empty in 2.x meant "not set": use the PayPal default.
	}
	update_option( 'bismika_migrated_300', 1, false );
}, 6 );

/*
 * WordPress keeps the theme's patterns in a cache keyed by the theme
 * version, so a pattern file added without a version bump (an update
 * copied over the old files) stays unregistered. Clear the cache when the
 * set of pattern files changes. @since 3.0.1
 */
add_action( 'init', static function () {
	$files = glob( BISMIKA_DIR . '/patterns/*.php' );
	$sig   = md5( BISMIKA_VERSION . '|' . implode( ',', array_map( 'basename', (array) $files ) ) );
	if ( get_option( 'bismika_patterns_sig' ) !== $sig ) {
		$theme = wp_get_theme();
		if ( method_exists( $theme, 'delete_pattern_cache' ) ) {
			$theme->delete_pattern_cache();
		}
		update_option( 'bismika_patterns_sig', $sig, true );
	}
}, 1 );
