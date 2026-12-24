<?php
/**
 * inc/post-order/post-order.php: articles in a hand-set order within a
 * subject or tag (3.0.345).
 *
 * The work the separate plugin "ReOrder Posts within Categories" did, done
 * by the theme. An editor sets the order on Posts, Order in subjects; the
 * subject's page then lists its articles in that order, and the "Next in"
 * panel under an article follows it.
 *
 *   - The order is stored on the term: _bismika_order holds the article IDs
 *     in order, _bismika_order_on says whether readers see it. An order can
 *     be prepared with the switch off and shown when it is ready.
 *   - Articles not in the list (published before the order was set, or in a
 *     sub-subject) follow the ordered ones, newest first.
 *   - A newly published article, or one newly filed under an ordered
 *     subject, joins the list at the top or the bottom (Settings tab).
 *   - A reader's own sort (?sort=most-commented) still wins, and feeds and
 *     search keep date order.
 *
 * While the separate plugin runs, the theme's ordering waits, so a page is
 * never sorted twice; inc/compat/absorbed.php copies its orders in and
 * switches it off.
 *
 * @package Bismika_Allahuma
 * @since   3.0.345
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_ORDER_META   = '_bismika_order';
const BISMIKA_ORDER_ON     = '_bismika_order_on';
const BISMIKA_ORDER_OPTION = 'bismika_post_order';

/**
 * Settings: which taxonomies can be ordered, and where a new article goes.
 *
 * @return array{taxonomies: string[], new: string}
 */
function bismika_order_settings() {
	$saved = get_option( BISMIKA_ORDER_OPTION, array() );
	$saved = is_array( $saved ) ? $saved : array();
	$out   = array(
		'taxonomies' => isset( $saved['taxonomies'] ) && is_array( $saved['taxonomies'] ) ? array_values( array_map( 'sanitize_key', $saved['taxonomies'] ) ) : array( 'category' ),
		'new'        => isset( $saved['new'] ) && 'last' === $saved['new'] ? 'last' : 'first',
	);
	return $out;
}

/**
 * Taxonomies of articles that can carry an order: public ones that exist.
 *
 * @return WP_Taxonomy[] Keyed by name.
 */
function bismika_order_available_taxonomies() {
	$out = array();
	foreach ( get_object_taxonomies( 'post', 'objects' ) as $name => $tax ) {
		if ( $tax->public && $tax->show_ui && 'post_format' !== $name ) {
			$out[ $name ] = $tax;
		}
	}
	return $out;
}

/**
 * Taxonomies switched on in Settings.
 *
 * @return string[]
 */
function bismika_order_taxonomies() {
	return array_values( array_intersect( bismika_order_settings()['taxonomies'], array_keys( bismika_order_available_taxonomies() ) ) );
}

/** Whether the theme's ordering runs on this request (it waits for the separate plugin). */
function bismika_order_enabled() {
	return ! ( function_exists( 'bismika_absorbed_loaded' ) && bismika_absorbed_loaded( 'postorder' ) );
}

/**
 * The stored order of a term.
 *
 * @param int $term_id Term.
 * @return int[]
 */
function bismika_order_ids( $term_id ) {
	$ids = get_term_meta( (int) $term_id, BISMIKA_ORDER_META, true );
	return is_array( $ids ) ? array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) ) : array();
}

/**
 * Store a term's order.
 *
 * @param int   $term_id Term.
 * @param int[] $ids     Article IDs, first to last.
 */
function bismika_order_store( $term_id, array $ids ) {
	$ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
	if ( $ids ) {
		update_term_meta( (int) $term_id, BISMIKA_ORDER_META, $ids );
	} else {
		delete_term_meta( (int) $term_id, BISMIKA_ORDER_META );
	}
	wp_cache_delete( 'bismika_order_seq_' . (int) $term_id, 'bismika' );
}

/** Whether readers see a term's order. */
function bismika_order_shown( $term_id ) {
	return (bool) get_term_meta( (int) $term_id, BISMIKA_ORDER_ON, true );
}

/**
 * Whether a term's page is listed in the hand-set order.
 *
 * @param WP_Term|int $term Term or ID.
 * @return bool
 */
function bismika_order_active( $term ) {
	$term = $term instanceof WP_Term ? $term : get_term( (int) $term );
	if ( ! $term instanceof WP_Term || ! bismika_order_enabled() ) {
		return false;
	}
	return in_array( $term->taxonomy, bismika_order_taxonomies(), true ) && bismika_order_shown( $term->term_id ) && bismika_order_ids( $term->term_id );
}

/**
 * Article statuses an order covers: published, scheduled and private, as the
 * plugin did, so a scheduled article can be placed before it appears.
 */
function bismika_order_statuses() {
	return array( 'publish', 'future', 'private' );
}

/**
 * Every article a term's page lists, in the order readers see: the stored
 * order first, then the rest newest first. Sub-subjects are included, as
 * on the subject's own page.
 *
 * @param WP_Term $term     Term.
 * @param array   $statuses Statuses to include.
 * @return int[]
 */
function bismika_order_sequence( WP_Term $term, array $statuses = array( 'publish' ) ) {
	$key    = 'bismika_order_seq_' . $term->term_id;
	$cached = wp_cache_get( $key, 'bismika' );
	$sig    = implode( ',', $statuses );
	if ( is_array( $cached ) && isset( $cached[ $sig ] ) ) {
		return $cached[ $sig ];
	}
	$all = get_posts( array(
		'post_type'        => 'post',
		'post_status'      => $statuses,
		'posts_per_page'   => -1,
		'fields'           => 'ids',
		'orderby'          => 'date',
		'order'            => 'DESC',
		'no_found_rows'    => true,
		'suppress_filters' => true,
		'tax_query'        => array( array( 'taxonomy' => $term->taxonomy, 'terms' => array( $term->term_id ), 'include_children' => is_taxonomy_hierarchical( $term->taxonomy ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	$all    = array_map( 'intval', $all );
	$ranked = array_values( array_intersect( bismika_order_ids( $term->term_id ), $all ) );
	$seq    = array_values( array_merge( $ranked, array_diff( $all, $ranked ) ) );
	$cached = is_array( $cached ) ? $cached : array();
	$cached[ $sig ] = $seq;
	wp_cache_set( $key, $cached, 'bismika', HOUR_IN_SECONDS );
	return $seq;
}

/**
 * The term whose page the main query lists in its hand-set order, if any.
 *
 * @param WP_Query|null $query Query; the main query when null.
 * @return WP_Term|null
 */
function bismika_order_query_term( $query = null ) {
	if ( null === $query ) {
		global $wp_query;
		$query = $wp_query;
	}
	if ( ! $query instanceof WP_Query || is_admin() || ! $query->is_main_query() || $query->is_feed() || $query->is_search() ) {
		return null;
	}
	if ( ! ( $query->is_category() || $query->is_tag() || $query->is_tax() ) ) {
		return null;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only sort chosen by the reader.
	if ( isset( $_GET['sort'] ) && '' !== $_GET['sort'] ) {
		return null;
	}
	/* One term of one taxonomy only: a page that crosses subjects keeps date order. */
	if ( (int) $query->is_category() + (int) $query->is_tag() + (int) $query->is_tax() > 1 ) {
		return null;
	}
	if ( $query->tax_query instanceof WP_Tax_Query ) {
		$n = 0;
		foreach ( $query->tax_query->queries as $clause ) {
			if ( is_array( $clause ) && isset( $clause['terms'] ) ) {
				$n += count( (array) $clause['terms'] );
			}
		}
		if ( $n > 1 ) {
			return null;
		}
	}
	$term = $query->get_queried_object();
	return $term instanceof WP_Term && bismika_order_active( $term ) ? $term : null;
}

/*
 * The subject's page: ordered articles first, in their order; the rest after
 * them, newest first. The article IDs are integers read back through absint.
 */
add_filter( 'posts_clauses', static function ( $clauses, $query ) {
	$term = bismika_order_query_term( $query );
	if ( ! $term ) {
		return $clauses;
	}
	global $wpdb;
	$ids = implode( ',', array_map( 'absint', bismika_order_ids( $term->term_id ) ) );
	if ( '' === $ids ) {
		return $clauses;
	}
	$field              = "FIELD({$wpdb->posts}.ID,{$ids})";
	$clauses['orderby'] = "{$field} = 0 ASC, {$field} ASC, {$wpdb->posts}.post_date DESC, {$wpdb->posts}.ID DESC";
	return $clauses;
}, 20, 2 );

/* "Newer" and "Older" describe date order: an ordered page reads "Previous" and "Next". */
add_filter( 'render_block_data', static function ( $block ) {
	$name = $block['blockName'] ?? '';
	if ( 'core/query-pagination-previous' !== $name && 'core/query-pagination-next' !== $name ) {
		return $block;
	}
	if ( ! bismika_order_query_term() ) {
		return $block;
	}
	$block['attrs']['label'] = 'core/query-pagination-previous' === $name ? __( 'Previous', 'bismika' ) : __( 'Next', 'bismika' );
	return $block;
} );

/**
 * The article after this one in a term's hand-set order, for the "Next in"
 * panel (inc/blocks.php). After the last comes the first.
 *
 * @param int     $post_id Current article.
 * @param WP_Term $term    Its subject.
 * @return WP_Post|null Null when the subject has no shown order.
 */
function bismika_order_next( $post_id, WP_Term $term ) {
	if ( ! bismika_order_active( $term ) ) {
		return null;
	}
	$seq = bismika_order_sequence( $term );
	if ( count( $seq ) < 2 ) {
		return null;
	}
	$at = array_search( (int) $post_id, $seq, true );
	foreach ( false === $at ? $seq : array_merge( array_slice( $seq, $at + 1 ), array_slice( $seq, 0, $at ) ) as $id ) {
		if ( (int) $id !== (int) $post_id && ( ! function_exists( 'bismika_is_unlisted' ) || ! bismika_is_unlisted( $id ) ) ) {
			return get_post( $id );
		}
	}
	return null;
}

/**
 * Place an article in every ordered term it is filed under and is missing
 * from: at the top or the bottom, by the Settings tab.
 *
 * @param int $post_id Article.
 * @return int Lists it joined.
 */
function bismika_order_place( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post || 'post' !== $post->post_type || ! in_array( $post->post_status, bismika_order_statuses(), true ) || ! bismika_order_enabled() ) {
		return 0;
	}
	$first = 'first' === bismika_order_settings()['new'];
	$n     = 0;
	foreach ( bismika_order_taxonomies() as $tax ) {
		$terms = wp_get_object_terms( $post->ID, $tax, array( 'fields' => 'ids' ) );
		if ( is_wp_error( $terms ) ) {
			continue;
		}
		foreach ( $terms as $term_id ) {
			$ids = bismika_order_ids( $term_id );
			if ( ! $ids || in_array( (int) $post->ID, $ids, true ) ) {
				continue;
			}
			if ( $first ) {
				array_unshift( $ids, (int) $post->ID );
			} else {
				$ids[] = (int) $post->ID;
			}
			bismika_order_store( $term_id, $ids );
			$n++;
		}
	}
	return $n;
}

/**
 * Forget the cached lists of every ordered term an article is filed under.
 *
 * @param int $post_id Article.
 */
function bismika_order_forget( $post_id ) {
	foreach ( bismika_order_taxonomies() as $tax ) {
		$terms = wp_get_object_terms( (int) $post_id, $tax, array( 'fields' => 'ids' ) );
		foreach ( is_wp_error( $terms ) ? array() : $terms as $term_id ) {
			wp_cache_delete( 'bismika_order_seq_' . (int) $term_id, 'bismika' );
		}
	}
}

/* Published (or scheduled) for the first time; any change of status refreshes the lists, so a trashed article leaves the Next in panel at once. */
add_action( 'transition_post_status', static function ( $new, $old, $post ) {
	if ( 'post' !== $post->post_type ) {
		return;
	}
	if ( in_array( $new, bismika_order_statuses(), true ) && ! in_array( $old, bismika_order_statuses(), true ) ) {
		bismika_order_place( $post->ID );
	}
	if ( $new !== $old ) {
		bismika_order_forget( $post->ID );
	}
}, 10, 3 );

/* Filed under an ordered subject after publication. */
add_action( 'set_object_terms', static function ( $object_id, $terms, $tt_ids, $taxonomy, $append, $old_tt_ids ) {
	if ( in_array( $taxonomy, bismika_order_taxonomies(), true ) && array_diff( array_map( 'intval', (array) $tt_ids ), array_map( 'intval', (array) $old_tt_ids ) ) ) {
		bismika_order_place( (int) $object_id );
	}
	foreach ( (array) $terms as $t ) {
		if ( is_numeric( $t ) ) {
			wp_cache_delete( 'bismika_order_seq_' . (int) $t, 'bismika' );
		}
	}
}, 10, 6 );

/* A deleted article leaves every list. */
add_action( 'deleted_post', static function ( $post_id ) {
	global $wpdb;
	$like  = '%' . $wpdb->esc_like( 'i:' . (int) $post_id . ';' ) . '%';
	$terms = $wpdb->get_col( $wpdb->prepare( "SELECT term_id FROM {$wpdb->termmeta} WHERE meta_key = %s AND meta_value LIKE %s", BISMIKA_ORDER_META, $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $terms as $term_id ) {
		bismika_order_store( (int) $term_id, array_diff( bismika_order_ids( (int) $term_id ), array( (int) $post_id ) ) );
	}
} );

if ( is_admin() ) {
	require __DIR__ . '/screen.php';
}
