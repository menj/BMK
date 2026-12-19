<?php
/**
 * inc/reader.php: reader tools (3.0.282).
 *
 *  1. Application passwords are off unless Theme Options, Advanced turns them on.
 *  2. A reading progress bar and text-size buttons on articles (assets/js/reader.js).
 *  3. Search addresses read /search/term/: the search form goes there itself (3.0.339).
 *  4. [bismika_contributors]: every writer named in the Writer field, with the articles.
 *  5. [bismika_whats_new]: articles an editor changed, from their own updated date,
 *     so a Site Setup bulk edit never fills the list.
 *
 * @package Bismika_Allahuma
 * @since   3.0.282
 */

defined( 'ABSPATH' ) || exit;

/* 1. Application passwords */
add_filter( 'wp_is_application_passwords_available', static function ( $available ) {
	return bismika_opt( 'bismika_app_passwords' ) ? $available : false;
}, 20 );

/* 2. Files */
add_action( 'wp_enqueue_scripts', static function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-reader', BISMIKA_URI . '/assets/css/reader.css', array( 'bismika-single' ), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-reader', BISMIKA_URI . '/assets/js/reader.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'bismika-reader', 'bismikaReader', array(
		'progress' => (bool) bismika_opt( 'bismika_reader_progress' ),
		'size'     => (bool) bismika_opt( 'bismika_reader_size' ),
		'top'      => (bool) bismika_opt( 'bismika_reader_top' ),
		'toc'      => (bool) bismika_opt( 'bismika_toc_float' ),
		'tocLabel' => __( 'Contents', 'bismika' ),
		'topLabel' => __( 'Back to top', 'bismika' ),
		'smaller'  => __( 'Smaller text', 'bismika' ),
		'larger'   => __( 'Larger text', 'bismika' ),
		'label'    => __( 'Text size', 'bismika' ),
	) );
}, 26 );

/*
 * 3. Search addresses. The search form goes straight to /search/term/
 * (assets/js/search-address.js), so no redirect is needed: every 301 goes
 * through Rank Math (owner's rule, 2026-12-17; 3.0.339). Without the script,
 * ?s=term still answers with the results.
 */
add_action( 'wp_enqueue_scripts', static function () {
	if ( ! get_option( 'permalink_structure' ) ) {
		return;
	}
	global $wp_rewrite;
	wp_enqueue_script( 'bismika-search-address', BISMIKA_URI . '/assets/js/search-address.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'bismika-search-address', 'bismikaSearch', array(
		'base' => trailingslashit( home_url( '/' . $wp_rewrite->search_base ) ),
	) );
} );

/* 5. The editors' updated date */
add_action( 'save_post_post', static function ( $id, $post ) {
	if ( wp_is_post_revision( $id ) || 'publish' !== $post->post_status ) {
		return;
	}
	$hash = md5( $post->post_content . '|' . $post->post_title );
	$old  = get_post_meta( $id, '_bismika_hash', true );
	if ( $old === $hash ) {
		return;
	}
	update_post_meta( $id, '_bismika_hash', $hash );
	$by_editor = ( isset( $_POST['action'] ) && 'editpost' === $_POST['action'] ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( $old && $by_editor ) {
		update_post_meta( $id, 'bismika_updated', time() );
	}
	delete_transient( 'bismika_contributors' );
}, 20, 2 );

/** Written by the editor to set the date by hand: custom field bismika_updated (a date). */
function bismika_updated_time( $id ) {
	$v = get_post_meta( $id, 'bismika_updated', true );
	return is_numeric( $v ) ? (int) $v : (int) strtotime( (string) $v );
}

add_shortcode( 'bismika_whats_new', static function () {
	$ids = get_posts( array(
		'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 30, 'fields' => 'ids',
		'meta_key' => 'bismika_updated', 'orderby' => 'meta_value_num', 'order' => 'DESC', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key
	) );
	$new = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 10, 'fields' => 'ids' ) );
	$row = static function ( $id, $ts, $label ) {
		return '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a> <span class="bismika-new__date">' . esc_html( $label . ' ' . wp_date( get_option( 'date_format' ), $ts ) ) . '</span></li>';
	};
	$out = '<div class="bismika-new"><h2>' . esc_html__( 'Updated', 'bismika' ) . '</h2>';
	$out .= $ids ? '<ul>' . implode( '', array_map( static function ( $id ) use ( $row ) {
		return $row( $id, bismika_updated_time( $id ), __( 'Updated', 'bismika' ) );
	}, $ids ) ) . '</ul>' : '<p>' . esc_html__( 'No article has been revised yet.', 'bismika' ) . '</p>';
	$out .= '<h2>' . esc_html__( 'Newest', 'bismika' ) . '</h2><ul>' . implode( '', array_map( static function ( $id ) use ( $row ) {
		return $row( $id, (int) get_post_time( 'U', true, $id ), __( 'Published', 'bismika' ) );
	}, $new ) ) . '</ul></div>';
	return $out;
} );

/* 4. Contributors */
add_shortcode( 'bismika_contributors', static function () {
	$by = get_transient( 'bismika_contributors' );
	if ( ! is_array( $by ) ) {
		$by = array();
		foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids' ) ) as $id ) {
			foreach ( bismika_byline_names( $id ) as $name ) {
				$by[ $name ][] = $id;
			}
		}
		uasort( $by, static function ( $a, $b ) {
			return count( $b ) <=> count( $a );
		} );
		set_transient( 'bismika_contributors', $by, 12 * HOUR_IN_SECONDS );
	}
	$out = '<div class="bismika-contributors">';
	foreach ( $by as $name => $ids ) {
		$out .= '<details><summary><strong>' . esc_html( $name ) . '</strong> <span class="bismika-new__date">' . esc_html( sprintf( _n( '%d article', '%d articles', count( $ids ), 'bismika' ), count( $ids ) ) ) . '</span></summary><ul>';
		foreach ( $ids as $id ) {
			$out .= '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></li>';
		}
		$out .= '</ul></details>';
	}
	return $out . '</div>';
} );

/*
 * 8. [bismika_more_writer]: up to three other articles by the writer of this one (3.0.356).
 * Shown only where the Writer field names someone; the heading names the writer.
 */
add_shortcode( 'bismika_more_writer', static function () {
	if ( ! is_singular( 'post' ) || ! bismika_opt( 'bismika_more_writer' ) ) {
		return '';
	}
	$id    = (int) get_the_ID();
	$names = bismika_byline_names( $id );
	if ( ! $names ) {
		return '';
	}
	$name  = $names[0];
	$found = array();
	foreach ( get_posts( array(
		'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 12, 'post__not_in' => array( $id ),
		'ignore_sticky_posts' => true, 'no_found_rows' => true,
		'meta_query' => array( array( 'key' => BISMIKA_AUTHOR_META, 'value' => $name, 'compare' => 'LIKE' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_query
	) ) as $p ) {
		if ( in_array( $name, bismika_byline_names( $p ), true ) ) {
			$found[] = $p;
		}
		if ( count( $found ) >= 3 ) {
			break;
		}
	}
	if ( ! $found ) {
		return '';
	}
	$out = '<section class="bismika-section bismika-morewriter"><h2 class="bismika-morewriter__title">' . esc_html( sprintf( /* translators: %s: writer */ __( 'More from %s', 'bismika' ), $name ) ) . '</h2><ul class="bismika-morewriter__list">';
	foreach ( $found as $p ) {
		$out .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a><span class="bismika-new__date">' . esc_html( get_the_date( '', $p ) ) . '</span></li>';
	}
	return $out . '</ul></section>';
} );

/* 6. The search address word (Theme Options, Advanced); the permalinks refresh once when it changes */
function bismika_search_base() {
	$base = sanitize_key( (string) bismika_opt( 'bismika_search_base' ) );
	return '' === $base ? 'search' : $base;
}
add_action( 'init', static function () {
	global $wp_rewrite;
	$wp_rewrite->search_base = bismika_search_base();
}, 1 );
add_action( 'init', static function () {
	if ( get_option( 'bismika_search_base_applied', 'search' ) !== bismika_search_base() ) {
		update_option( 'bismika_search_base_applied', bismika_search_base(), false );
		flush_rewrite_rules( false );
	}
}, 99 );

/* 7. [bismika_reading_time]: the reading time of the current article (or post_id), for any page or block */
add_shortcode( 'bismika_reading_time', static function ( $atts ) {
	$a  = shortcode_atts( array( 'post_id' => 0, 'before' => '', 'after' => __( 'min read', 'bismika' ) ), $atts, 'bismika_reading_time' );
	$id = (int) $a['post_id'] ? (int) $a['post_id'] : (int) get_the_ID();
	if ( ! $id ) {
		return '';
	}
	return '<span class="bismika-reading-time">' . esc_html( trim( $a['before'] . ' ' . bismika_reading_minutes( $id ) . ' ' . $a['after'] ) ) . '</span>';
} );
