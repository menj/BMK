<?php
/**
 * inc/unlisted/unlisted.php: articles and pages kept off every list (3.0.2).
 *
 * An unlisted article stays published and opens at its own address, but
 * no list on the site shows it: the home page sections, subject, tag and
 * search pages, related articles, "Next in", previous/next links, page
 * lists and the XML sitemap. Search engines are asked not to index it.
 * It is for a page you share by link only (a draft for review, a reply
 * written for one correspondent, an old article kept for its links).
 *
 * Set it with "Unlisted" in the article's sidebar, in Quick Edit or in
 * Bulk Edit. The Posts and Pages screens show an "Unlisted" state and a
 * view of just those items. Theme Options, Articles lists every unlisted
 * item.
 *
 * Stored as the post field _bismika_unlisted, with the list of IDs kept in
 * the option bismika_unlisted_ids so a front-end query needs no join.
 *
 * If a separate plugin with the same job is active, the theme waits and
 * inc/compat/absorbed.php takes over from it.
 *
 * @package Bismika_Allahuma
 * @since   3.0.2
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_UNLISTED_META   = '_bismika_unlisted';
const BISMIKA_UNLISTED_OPTION = 'bismika_unlisted_ids';

/** Post types that can be unlisted. */
function bismika_unlisted_types() {
	$types = get_post_types( array( 'public' => true ), 'names' );
	unset( $types['attachment'] );
	return array_values( (array) apply_filters( 'bismika_unlisted_types', $types ) );
}

/** Whether the theme's unlisting runs on this request. */
function bismika_unlisted_on() {
	return ! ( function_exists( 'bismika_absorbed_loaded' ) && bismika_absorbed_loaded( 'unlisted' ) );
}

/** IDs of unlisted items. */
function bismika_unlisted_ids() {
	$ids = get_option( BISMIKA_UNLISTED_OPTION, array() );
	return array_values( array_filter( array_map( 'absint', is_array( $ids ) ? $ids : array() ) ) );
}

/** Whether one item is unlisted. */
function bismika_is_unlisted( $post_id ) {
	return in_array( (int) $post_id, bismika_unlisted_ids(), true );
}

/** Unlist or list one item. */
function bismika_set_unlisted( $post_id, $unlisted ) {
	$post_id = (int) $post_id;
	$ids     = bismika_unlisted_ids();
	if ( $unlisted ) {
		update_post_meta( $post_id, BISMIKA_UNLISTED_META, 1 );
		$ids[] = $post_id;
	} else {
		delete_post_meta( $post_id, BISMIKA_UNLISTED_META );
		$ids = array_diff( $ids, array( $post_id ) );
	}
	update_option( BISMIKA_UNLISTED_OPTION, array_values( array_unique( $ids ) ), true );
}

/** Rebuild the ID list from the post fields (Site Setup, and if the option is lost). */
function bismika_unlisted_rebuild() {
	global $wpdb;
	$ids = array_map( 'absint', $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value <> ''", BISMIKA_UNLISTED_META ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	update_option( BISMIKA_UNLISTED_OPTION, array_values( array_unique( $ids ) ), true );
	return $ids;
}

/**
 * Whether lists on this request leave unlisted items out: every front-end
 * list, and requests from the block editor's own previews are left whole
 * so editors still find their pages.
 */
function bismika_unlisted_filters_request() {
	if ( ! bismika_unlisted_on() || ! bismika_unlisted_ids() ) {
		return false;
	}
	if ( is_admin() && ! wp_doing_ajax() ) {
		return false;
	}
	if ( ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) && current_user_can( 'edit_posts' ) ) {
		$ref = (string) wp_get_referer();
		if ( '' !== $ref && 0 === strpos( $ref, admin_url() ) ) {
			return false;
		}
	}
	return (bool) apply_filters( 'bismika_unlisted_filters_request', true );
}

/*
 * Lists: every query that is not the item's own page. pre_get_posts runs
 * for get_posts() too, whose suppress_filters would skip a posts_where
 * filter, so the theme's own home sections and related lists are covered.
 */
add_action( 'pre_get_posts', static function ( $query ) {
	if ( $query->is_singular() || $query->get( 'bismika_include_unlisted' ) || ! bismika_unlisted_filters_request() ) {
		return;
	}
	$types = (array) $query->get( 'post_type' );
	if ( array_intersect( $types, array( 'nav_menu_item', 'attachment', 'revision', 'wp_template', 'wp_template_part', 'wp_block', 'wp_navigation', 'wp_global_styles' ) ) ) {
		return;
	}
	$query->set( 'post__not_in', array_values( array_unique( array_merge( array_map( 'absint', (array) $query->get( 'post__not_in' ) ), bismika_unlisted_ids() ) ) ) );
}, 20 );

/* Previous and next links. */
$bismika_unlisted_nav = static function ( $where ) {
	if ( ! bismika_unlisted_filters_request() ) {
		return $where;
	}
	return $where . ' AND p.ID NOT IN (' . implode( ',', bismika_unlisted_ids() ) . ')';
};
add_filter( 'get_next_post_where', $bismika_unlisted_nav, 20 );
add_filter( 'get_previous_post_where', $bismika_unlisted_nav, 20 );
unset( $bismika_unlisted_nav );

/* Page lists. */
add_filter( 'wp_list_pages_excludes', static function ( $exclude ) {
	return bismika_unlisted_on() ? array_merge( (array) $exclude, bismika_unlisted_ids() ) : $exclude;
} );

/* Search engines: noindex on the item's own page, and out of the sitemaps. */
add_filter( 'wp_robots', static function ( $robots ) {
	if ( bismika_unlisted_on() && is_singular() && bismika_is_unlisted( get_queried_object_id() ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['index'], $robots['max-image-preview'] );
	}
	return $robots;
}, 99 );
add_filter( 'rank_math/frontend/robots', static function ( $robots ) {
	if ( bismika_unlisted_on() && is_singular() && bismika_is_unlisted( get_queried_object_id() ) ) {
		$robots['index'] = 'noindex';
	}
	return $robots;
} );
add_filter( 'rank_math/sitemap/posts_to_exclude', static function ( $ids ) {
	return bismika_unlisted_on() ? array_merge( (array) $ids, bismika_unlisted_ids() ) : $ids;
} );
/* Rank Math's HTML sitemap runs its own query; this is its WHERE hook. */
add_filter( 'rank_math/html_sitemap/get_posts/where', static function ( $where ) {
	$ids = bismika_unlisted_on() ? bismika_unlisted_ids() : array();
	return $ids ? $where . ' AND p.ID NOT IN (' . implode( ',', array_map( 'absint', $ids ) ) . ')' : $where;
} );
add_filter( 'wp_sitemaps_posts_query_args', static function ( $args ) {
	if ( bismika_unlisted_on() && bismika_unlisted_ids() ) {
		$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), bismika_unlisted_ids() );
	}
	return $args;
} );

/* The ID list follows the items: a deleted item leaves it. */
add_action( 'deleted_post', static function ( $post_id ) {
	if ( bismika_is_unlisted( $post_id ) ) {
		update_option( BISMIKA_UNLISTED_OPTION, array_values( array_diff( bismika_unlisted_ids(), array( (int) $post_id ) ) ), true );
	}
} );

/* ---------------------------------------------------------------
   Editor: sidebar box, Quick Edit, Bulk Edit, list state and view
   --------------------------------------------------------------- */

add_action( 'add_meta_boxes', static function () {
	add_meta_box( 'bismika_unlisted', __( 'Visibility in lists', 'bismika' ), static function ( $post ) {
		wp_nonce_field( 'bismika_unlisted_' . $post->ID, 'bismika_unlisted_nonce' );
		printf(
			'<label><input type="checkbox" name="bismika_unlisted" value="1" %1$s> %2$s</label><p class="description">%3$s</p>',
			checked( bismika_is_unlisted( $post->ID ), true, false ),
			esc_html__( 'Unlisted', 'bismika' ),
			esc_html__( 'Opens at its own address but appears in no list, search or sitemap, and asks search engines not to index it.', 'bismika' )
		);
	}, bismika_unlisted_types(), 'side', 'default' );
} );

add_action( 'save_post', static function ( $post_id ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified below for each form.
	if ( isset( $_POST['bismika_unlisted_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_unlisted_nonce'] ) ), 'bismika_unlisted_' . $post_id ) ) {
		bismika_set_unlisted( $post_id, ! empty( $_POST['bismika_unlisted'] ) );
		return;
	}
	/* Quick Edit carries WordPress's inline-save nonce. */
	if ( isset( $_POST['_inline_edit'], $_POST['bismika_unlisted_qe'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_inline_edit'] ) ), 'inlineeditnonce' ) ) {
		bismika_set_unlisted( $post_id, '1' === $_POST['bismika_unlisted_qe'] );
	}
	// phpcs:enable
} );

/* Bulk Edit: "No change", "Unlisted", "Listed". */
add_action( 'bulk_edit_posts', static function ( $updated ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- WordPress checked bulk-posts before this action.
	$choice = isset( $_REQUEST['bismika_unlisted_bulk'] ) ? sanitize_key( wp_unslash( $_REQUEST['bismika_unlisted_bulk'] ) ) : '';
	if ( ! in_array( $choice, array( 'unlist', 'list' ), true ) ) {
		return;
	}
	foreach ( (array) $updated as $id ) {
		if ( current_user_can( 'edit_post', $id ) ) {
			bismika_set_unlisted( $id, 'unlist' === $choice );
		}
	}
} );

add_action( 'admin_init', static function () {
	foreach ( bismika_unlisted_types() as $type ) {
		add_filter( "manage_{$type}_posts_columns", static function ( $cols ) {
			$cols['bismika_unlisted'] = '<span class="screen-reader-text">' . esc_html__( 'Unlisted', 'bismika' ) . '</span>';
			return $cols;
		} );
		add_action( "manage_{$type}_posts_custom_column", static function ( $col, $id ) {
			if ( 'bismika_unlisted' === $col ) {
				printf( '<span class="bismika-unlisted-flag" data-unlisted="%d"></span>', bismika_is_unlisted( $id ) ? 1 : 0 );
			}
		}, 10, 2 );
		add_filter( "views_edit-{$type}", static function ( $views ) use ( $type ) {
			$ids = bismika_unlisted_ids();
			$n   = $ids ? count( get_posts( array( 'post_type' => $type, 'post__in' => $ids, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true, 'suppress_filters' => true ) ) ) : 0;
			if ( $n ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$current             = ! empty( $_GET['bismika_unlisted'] );
				$views['unlisted']   = sprintf( '<a href="%1$s"%2$s>%3$s <span class="count">(%4$d)</span></a>', esc_url( add_query_arg( array( 'post_type' => $type, 'bismika_unlisted' => 1 ), admin_url( 'edit.php' ) ) ), $current ? ' class="current" aria-current="page"' : '', esc_html__( 'Unlisted', 'bismika' ), $n );
			}
			return $views;
		} );
	}
} );

add_filter( 'display_post_states', static function ( $states, $post ) {
	if ( bismika_is_unlisted( $post->ID ) ) {
		$states['bismika_unlisted'] = __( 'Unlisted', 'bismika' );
	}
	return $states;
}, 10, 2 );

add_action( 'pre_get_posts', static function ( $query ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( is_admin() && $query->is_main_query() && ! empty( $_GET['bismika_unlisted'] ) ) {
		$ids = bismika_unlisted_ids();
		$query->set( 'post__in', $ids ? $ids : array( 0 ) );
	}
} );

/* Quick Edit and Bulk Edit fields. */
add_action( 'quick_edit_custom_box', static function ( $column ) {
	if ( 'bismika_unlisted' !== $column ) {
		return;
	}
	printf(
		'<fieldset class="inline-edit-col-right bismika-unlisted-qe"><div class="inline-edit-col"><label class="alignleft"><input type="hidden" name="bismika_unlisted_qe" value="0"><input type="checkbox" name="bismika_unlisted_qe" value="1"> <span class="checkbox-title">%s</span></label></div></fieldset>',
		esc_html__( 'Unlisted', 'bismika' )
	);
} );
add_action( 'bulk_edit_custom_box', static function ( $column ) {
	if ( 'bismika_unlisted' !== $column ) {
		return;
	}
	printf(
		'<fieldset class="inline-edit-col-right"><div class="inline-edit-col"><label class="inline-edit-status alignleft"><span class="title">%1$s</span><select name="bismika_unlisted_bulk"><option value="">%2$s</option><option value="unlist">%3$s</option><option value="list">%4$s</option></select></label></div></fieldset>',
		esc_html__( 'Lists', 'bismika' ),
		esc_html__( '— No change —', 'bismika' ),
		esc_html__( 'Unlisted', 'bismika' ),
		esc_html__( 'Listed', 'bismika' )
	);
} );

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
	if ( 'edit.php' !== $hook ) {
		return;
	}
	wp_enqueue_script( 'bismika-unlisted-admin', BISMIKA_URI . '/assets/js/unlisted-admin.js', array( 'inline-edit-post' ), BISMIKA_VERSION, true );
	wp_enqueue_style( 'bismika-unlisted-admin', BISMIKA_URI . '/assets/css/unlisted-admin.css', array(), BISMIKA_VERSION );
} );

/* Theme Options, Articles: every unlisted item, with a link to edit it. */
add_action( 'bismika_options_tab_top', static function ( $tab ) {
	if ( 'single' !== $tab ) {
		return;
	}
	$ids = bismika_unlisted_ids();
	echo '<div class="ba-callout"><h3>' . esc_html__( 'Unlisted articles and pages', 'bismika' ) . '</h3>';
	if ( ! $ids ) {
		echo '<p>' . esc_html__( 'None. Tick “Unlisted” in an article’s sidebar, or in Quick Edit, to keep it off every list while it stays at its own address.', 'bismika' ) . '</p></div>';
		return;
	}
	echo '<ul class="ba-list">';
	foreach ( get_posts( array( 'post_type' => 'any', 'post__in' => $ids, 'numberposts' => -1, 'post_status' => 'any', 'orderby' => 'title', 'order' => 'ASC', 'suppress_filters' => true ) ) as $p ) {
		printf( '<li><a href="%1$s">%2$s</a> <span class="ba-muted">%3$s</span></li>', esc_url( (string) get_edit_post_link( $p->ID ) ), esc_html( get_the_title( $p ) ), esc_html( get_post_type_object( $p->post_type )->labels->singular_name ) );
	}
	echo '</ul></div>';
} );
