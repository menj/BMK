<?php
/**
 * inc/series/series.php: response indexes (3.0.1).
 *
 * One page per running argument or named critic, listing every response
 * the site has published on it: Bible contradictions, alleged errors in the
 * Qur'an, missionary deception, and the replies to Sam Shamoun, Answering
 * Islam, David Wood and others. A hub page lists the indexes.
 *
 * The pages carry [bismika_series key="…"] and [bismika_series_hub]; Site
 * Setup (step `series`) creates them under /responses/. An index fills
 * itself: a subject index from its category and the categories under it, a
 * critic's index from articles tagged with the name, carrying it in the
 * title, or naming the critic at least twice in the text.
 * Styles: assets/css/series.css; the filter box: assets/js/series.js.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/**
 * The indexes.
 *
 * @return array<string,array> key => title, kind (subject|critic), intro, cats or names
 */
function bismika_series_defs() {
	$defs = array(
		'bible-contradictions' => array(
			'title' => 'Bible Contradictions',
			'kind'  => 'subject',
			'intro' => 'Passages of the Bible that disagree with one another or with the historical record, each set out with the texts side by side.',
			'cats'  => array( 'bible-contradictions' ),
		),
		'quran-errors'         => array(
			'title' => 'Alleged Errors in the Qur’an, Answered',
			'kind'  => 'subject',
			'intro' => 'Claims that the Qur’an contradicts itself, history or science, each answered from the text and the classical commentaries.',
			'cats'  => array( 'quran-contradictions' ),
		),
		'christian-deception'  => array(
			'title' => 'Missionary Deception',
			'kind'  => 'subject',
			'intro' => 'Misquotation, forged sources and staged “conversions” in missionary literature, documented from the missionaries’ own pages.',
			'cats'  => array( 'christian-deception' ),
		),
		'book-reviews'         => array(
			'title' => 'Book Reviews',
			'kind'  => 'subject',
			'intro' => 'Reviews of the books most often cited against Islam, and of the scholarship that answers them.',
			'cats'  => array( 'book-reviews' ),
		),
	);
	$critics = array(
		'sam-shamoun'     => array( 'Sam Shamoun', array( 'Sam Shamoun', 'Shamoun' ) ),
		'answering-islam' => array( 'Answering Islam and Jochen Katz', array( 'Answering Islam', 'Jochen Katz', 'answering-islam.org' ) ),
		'david-wood'      => array( 'David Wood', array( 'David Wood', 'Acts17', 'Acts 17 Apologetics' ), 1 ),
		'robert-spencer'  => array( 'Robert Spencer and Jihad Watch', array( 'Robert Spencer', 'Jihad Watch' ) ),
		'ali-sina'        => array( 'Ali Sina', array( 'Ali Sina', 'Faith Freedom', 'faithfreedom' ) ),
		'robert-morey'    => array( 'Robert Morey', array( 'Robert Morey', 'Morey' ) ),
		'nabeel-qureshi'  => array( 'Nabeel Qureshi', array( 'Nabeel Qureshi', 'Qureshi' ) ),
		'christoph-heger' => array( 'Christoph Heger', array( 'Christoph Heger', 'Heger' ) ),
		'luxenberg'       => array( 'Christoph Luxenberg', array( 'Luxenberg' ) ),
		'ibn-warraq'      => array( 'Ibn Warraq', array( 'Ibn Warraq' ) ),
		'craig-winn'      => array( 'Craig Winn', array( 'Craig Winn' ) ),
	);
	foreach ( $critics as $key => $c ) {
		$defs[ $key ] = array(
			'title' => 'Replies to ' . $c[0],
			'name'  => $c[0],
			'kind'  => 'critic',
			'intro' => sprintf( 'Every response on this site to the writing and claims of %s, gathered in one place.', $c[0] ),
			'names' => $c[1],
			'min'   => isset( $c[2] ) ? (int) $c[2] : 3,
		);
	}
	return (array) apply_filters( 'bismika_series_defs', $defs );
}

/**
 * The articles of one index, newest first, cached for twelve hours.
 *
 * @param string $key Index key.
 * @return int[]
 */
function bismika_series_posts( $key ) {
	$defs = bismika_series_defs();
	if ( ! isset( $defs[ $key ] ) ) {
		return array();
	}
	$cache = 'bismika_series_' . md5( $key . '|' . (string) get_option( 'bismika_series_rev', '1' ) . '|' . (string) wp_count_posts()->publish );
	$ids   = get_transient( $cache );
	if ( is_array( $ids ) ) {
		return $ids;
	}
	$def = $defs[ $key ];
	if ( 'subject' === $def['kind'] ) {
		$terms = array();
		foreach ( $def['cats'] as $slug ) {
			$t = get_category_by_slug( $slug );
			if ( $t ) {
				$terms[] = (int) $t->term_id;
			}
		}
		$ids = $terms ? get_posts( array( 'category__in' => array_merge( $terms, array_merge( ...array_map( static function ( $id ) {
			return array_map( 'intval', get_term_children( $id, 'category' ) );
		}, $terms ) ) ), 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true ) ) : array();
	} else {
		global $wpdb;
		$ids  = array();
		$like = array();
		foreach ( $def['names'] as $n ) {
			$like[] = $wpdb->prepare( 'post_content LIKE %s OR post_title LIKE %s', '%' . $wpdb->esc_like( $n ) . '%', '%' . $wpdb->esc_like( $n ) . '%' );
		}
		$rows = $wpdb->get_results( "SELECT ID, post_title, post_content FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND (" . implode( ' OR ', $like ) . ')' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		foreach ( $rows as $row ) {
			$hits = 0;
			foreach ( $def['names'] as $n ) {
				if ( false !== stripos( $row->post_title, $n ) ) {
					$hits += 2;
				}
				$hits += substr_count( strtolower( wp_strip_all_tags( $row->post_content ) ), strtolower( $n ) );
			}
			if ( $hits >= ( isset( $def['min'] ) && 1 === $def['min'] ? 1 : 2 ) ) {
				$ids[] = (int) $row->ID;
			}
		}
		foreach ( $def['names'] as $n ) {
			$tag = get_term_by( 'name', $n, 'post_tag' );
			if ( $tag ) {
				$ids = array_merge( $ids, get_posts( array( 'tag_id' => $tag->term_id, 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true ) ) );
			}
		}
		$ids = $ids ? get_posts( array( 'post__in' => array_unique( $ids ), 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true ) ) : array();
	}
	$ids = array_map( 'intval', (array) $ids );
	set_transient( $cache, $ids, 12 * HOUR_IN_SECONDS );
	return $ids;
}

/** Group an index's articles under the subject each belongs to. */
function bismika_series_groups( $key, array $ids ) {
	$def    = bismika_series_defs()[ $key ];
	$groups = array();
	$root   = 'subject' === $def['kind'] ? array_filter( array_map( 'get_category_by_slug', $def['cats'] ) ) : array();
	$root   = $root ? reset( $root ) : null;
	foreach ( $ids as $id ) {
		$label = '';
		if ( $root ) {
			foreach ( get_the_category( $id ) as $c ) {
				if ( (int) $c->parent === (int) $root->term_id ) {
					$label = $c->name;
					break;
				}
			}
			$label = '' === $label ? $root->name : $label;
		} else {
			$c     = function_exists( 'bismika_primary_category' ) ? bismika_primary_category( $id ) : null;
			$c     = $c ? get_term( is_object( $c ) ? $c->term_id : (int) $c, 'category' ) : null;
			$top   = $c && ! is_wp_error( $c ) ? $c : null;
			while ( $top && $top->parent ) {
				$top = get_term( $top->parent, 'category' );
			}
			$label = $top && ! is_wp_error( $top ) ? $top->name : __( 'Other', 'bismika' );
		}
		$groups[ $label ][] = $id;
	}
	uksort( $groups, static function ( $a, $b ) use ( $groups ) {
		return count( $groups[ $b ] ) <=> count( $groups[ $a ] ) ?: strcmp( $a, $b );
	} );
	return $groups;
}

/** The index page body: [bismika_series key="sam-shamoun"]. */
function bismika_series_render( $atts ) {
	$atts = shortcode_atts( array( 'key' => '' ), $atts, 'bismika_series' );
	$key  = sanitize_key( $atts['key'] );
	$defs = bismika_series_defs();
	if ( ! isset( $defs[ $key ] ) ) {
		return '';
	}
	bismika_series_assets();
	$def    = $defs[ $key ];
	$ids    = bismika_series_posts( $key );
	$groups = bismika_series_groups( $key, $ids );
	$hub    = get_page_by_path( 'responses' );

	$out  = '<div class="bismika-series" data-bismika-series>';
	$out .= '<header class="bismika-series__head">';
	$out .= '<p class="bismika-series__kicker">' . ( $hub ? '<a href="' . esc_url( get_permalink( $hub ) ) . '">' . esc_html__( 'Response indexes', 'bismika' ) . '</a>' : esc_html__( 'Response index', 'bismika' ) ) . '</p>';
	$out .= '<p class="bismika-series__intro">' . esc_html( $def['intro'] ) . '</p>';
	$out .= '<div class="bismika-series__tools"><span class="bismika-series__count">' . esc_html( sprintf( _n( '%s response', '%s responses', count( $ids ), 'bismika' ), number_format_i18n( count( $ids ) ) ) ) . '</span>';
	$out .= '<label class="bismika-series__filter"><span class="screen-reader-text">' . esc_html__( 'Filter this index', 'bismika' ) . '</span><input type="search" placeholder="' . esc_attr__( 'Filter by title or word…', 'bismika' ) . '" data-bismika-series-filter></label></div>';
	$out .= '</header>';
	if ( count( $groups ) > 1 ) {
		$out .= '<nav class="bismika-series__jump" aria-label="' . esc_attr__( 'Sections of this index', 'bismika' ) . '">';
		foreach ( $groups as $label => $list ) {
			$out .= '<a href="#' . esc_attr( sanitize_title( $label ) ) . '">' . esc_html( $label ) . ' <span>' . count( $list ) . '</span></a>';
		}
		$out .= '</nav>';
	}
	foreach ( $groups as $label => $list ) {
		$out .= '<section class="bismika-series__group" id="' . esc_attr( sanitize_title( $label ) ) . '">';
		$out .= '<h2 class="bismika-series__group-title no-toc">' . esc_html( $label ) . '</h2><ol class="bismika-series__list" role="list">';
		foreach ( $list as $id ) {
			$excerpt = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $id ) ), 28, '…' );
			$writer  = function_exists( 'bismika_byline_name' ) ? bismika_byline_name( $id ) : get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $id ) );
			$mins    = function_exists( 'bismika_reading_minutes' ) ? bismika_reading_minutes( $id ) : 0;
			$out    .= '<li class="bismika-series__item"><a class="bismika-series__link" href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a>';
			$out    .= $excerpt ? '<p class="bismika-series__excerpt">' . esc_html( $excerpt ) . '</p>' : '';
			$out    .= '<p class="bismika-series__meta">' . esc_html( $writer ) . ( $mins ? ' · ' . esc_html( sprintf( __( '%d min read', 'bismika' ), $mins ) ) : '' ) . '</p></li>';
		}
		$out .= '</ol></section>';
	}
	if ( ! $ids ) {
		$out .= '<p class="bismika-series__empty">' . esc_html__( 'No responses are filed here yet.', 'bismika' ) . '</p>';
	}
	$out .= '<p class="bismika-series__none" hidden>' . esc_html__( 'Nothing in this index matches. Try another word, or search the whole archive.', 'bismika' ) . '</p>';
	return $out . '</div>';
}

/** The hub: [bismika_series_hub]. Indexes with fewer than three responses stay off it. */
function bismika_series_hub() {
	bismika_series_assets();
	$out = '<div class="bismika-series-hub">';
	foreach ( array( 'subject' => __( 'Arguments answered', 'bismika' ), 'critic' => __( 'Critics answered', 'bismika' ) ) as $kind => $heading ) {
		$cards = '';
		foreach ( bismika_series_defs() as $key => $def ) {
			if ( $def['kind'] !== $kind ) {
				continue;
			}
			$page  = get_page_by_path( 'responses/' . $key );
			$count = count( bismika_series_posts( $key ) );
			if ( ! $page || 'publish' !== $page->post_status || $count < ( $def['min'] ?? 3 ) ) {
				continue;
			}
			$cards .= '<li class="bismika-series-card"><a href="' . esc_url( get_permalink( $page ) ) . '"><span class="bismika-series-card__title">' . esc_html( 'critic' === $kind ? $def['name'] : $def['title'] ) . '</span>';
			$cards .= '<span class="bismika-series-card__intro">' . esc_html( $def['intro'] ) . '</span>';
			$cards .= '<span class="bismika-series-card__count">' . esc_html( sprintf( _n( '%s response', '%s responses', $count, 'bismika' ), number_format_i18n( $count ) ) ) . '</span></a></li>';
		}
		if ( $cards ) {
			$out .= '<section class="bismika-series-hub__group"><h2 class="bismika-series-hub__title no-toc">' . esc_html( $heading ) . '</h2><ul class="bismika-series-hub__grid" role="list">' . $cards . '</ul></section>';
		}
	}
	return $out . '</div>';
}

/** Styles and the filter script, on the pages that show an index. */
function bismika_series_assets() {
	wp_enqueue_style( 'bismika-series', BISMIKA_URI . '/assets/css/series.css', array(), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-series', BISMIKA_URI . '/assets/js/series.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}

add_shortcode( 'bismika_series', 'bismika_series_render' );
add_shortcode( 'bismika_series_hub', 'bismika_series_hub' );

/* Styles load in the head when the page carries an index. */
add_action( 'wp_enqueue_scripts', static function () {
	$post = is_singular() ? get_post() : null;
	if ( $post && ( has_shortcode( $post->post_content, 'bismika_series' ) || has_shortcode( $post->post_content, 'bismika_series_hub' ) ) ) {
		bismika_series_assets();
	}
} );

/* A new or changed article refreshes the indexes. */
add_action( 'save_post_post', static function () {
	update_option( 'bismika_series_rev', (string) time(), false );
} );
