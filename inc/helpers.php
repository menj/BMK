<?php
/**
 * inc/helpers.php: shared lookups used by patterns, blocks and setup.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Home page sections and the eight Topic Index subjects.
 * key => [ default slug, default label ].
 *
 * @return array<string, array{0:string,1:string}>
 */
function bismika_sections() {
	return array(
		'opinions'     => array( 'op-ed', __( 'Opinions | Editorial', 'bismika' ) ),
		'polemics'     => array( 'polemical-rebuttals', __( 'Polemics', 'bismika' ) ),
		'islam'        => array( 'islam', __( 'Islam', 'bismika' ) ),
		'christianity' => array( 'christianity', __( 'Christianity', 'bismika' ) ),
		'history'      => array( 'history', __( 'History', 'bismika' ) ),
		'bible'        => array( 'bible', __( 'Bible', 'bismika' ) ),
		'muhammad'     => array( 'muhammad', __( 'Muhammad', 'bismika' ) ),
		'quran'        => array( 'quran', __( 'Qur’an', 'bismika' ) ),
		'hadith'       => array( 'hadith', __( 'Hadith', 'bismika' ) ),
		'jesus'        => array( 'jesus', __( 'Jesus', 'bismika' ) ),
	);
}

/** The eight Topic Index keys, in display order. */
function bismika_topic_keys() {
	return array( 'islam', 'christianity', 'history', 'bible', 'muhammad', 'quran', 'hadith', 'jesus' );
}

/**
 * Category term for a section. A category chosen in Theme Options wins;
 * otherwise the category with the section's default slug.
 *
 * @param string $key Section key from bismika_sections().
 * @return WP_Term|null
 */
function bismika_section_term( $key ) {
	static $cache = array();
	if ( array_key_exists( $key, $cache ) ) {
		return $cache[ $key ];
	}
	$sections = bismika_sections();
	$term     = null;
	$chosen   = (int) get_theme_mod( 'bismika_cat_' . $key, 0 );
	if ( $chosen > 0 ) {
		$t = get_term( $chosen, 'category' );
		if ( $t instanceof WP_Term ) {
			$term = $t;
		}
	}
	if ( ! $term && isset( $sections[ $key ] ) ) {
		$t = get_term_by( 'slug', $sections[ $key ][0], 'category' );
		if ( $t instanceof WP_Term ) {
			$term = $t;
		}
	}
	$cache[ $key ] = $term;
	return $term;
}

/** Term ID for a section, or 0. */
function bismika_section_id( $key ) {
	$term = bismika_section_term( $key );
	return $term ? (int) $term->term_id : 0;
}

/** Link to a section's archive, or the home URL. */
function bismika_section_url( $key ) {
	$term = bismika_section_term( $key );
	return $term ? get_term_link( $term ) : home_url( '/' );
}

/** Display title for a section: Theme Options override, else default label. */
function bismika_section_title( $key ) {
	$override = trim( (string) get_theme_mod( 'bismika_title_' . $key, '' ) );
	if ( '' !== $override ) {
		return $override;
	}
	$sections = bismika_sections();
	$extra    = array(
		'latest' => __( 'The Latest', 'bismika' ),
		'picks'  => __( 'Editor’s Picks', 'bismika' ),
		'topics' => __( 'Topic Index', 'bismika' ),
	);
	if ( isset( $extra[ $key ] ) ) {
		return $extra[ $key ];
	}
	return isset( $sections[ $key ] ) ? $sections[ $key ][1] : '';
}

/**
 * The one category that best describes a post: Rank Math's primary
 * category, else the deepest assigned category (ties go to the smaller one).
 *
 * @param int $post_id Post ID.
 * @return WP_Term|null
 */
function bismika_primary_category( $post_id ) {
	$primary = (int) get_post_meta( $post_id, 'rank_math_primary_category', true );
	if ( $primary ) {
		$t = get_term( $primary, 'category' );
		if ( $t instanceof WP_Term ) {
			return $t;
		}
	}
	$terms = get_the_category( $post_id );
	if ( ! $terms ) {
		return null;
	}
	usort( $terms, static function ( $a, $b ) {
		$da = count( get_ancestors( $a->term_id, 'category' ) );
		$db = count( get_ancestors( $b->term_id, 'category' ) );
		if ( $da !== $db ) {
			return $db - $da;
		}
		return $a->count - $b->count;
	} );
	return $terms[0];
}

/**
 * Whole minutes to read a post, at least 1. The speed is Theme Options, Articles,
 * Reading (230 words a minute by default); with "Add time for images" each image
 * adds 12 seconds for the first, 11 for the second, down to 3 from the tenth (3.0.285).
 */
function bismika_reading_minutes( $post_id ) {
	$raw   = (string) get_post_field( 'post_content', $post_id );
	$wpm   = max( 100, min( 500, (int) bismika_opt( 'bismika_rt_wpm' ) ) );
	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( $raw ) ) );
	if ( bismika_opt( 'bismika_rt_images' ) ) {
		$images = (int) max( substr_count( strtolower( $raw ), '<img ' ), 0 );
		for ( $i = 1; $i <= $images; $i++ ) {
			$words += ( $i >= 10 ? 3 : 13 - $i ) * $wpm / 60;
		}
	}
	return max( 1, (int) round( $words / $wpm ) );
}

/**
 * Archive figures for the guide headers and the Topic Index descriptor.
 *
 * @return array{articles:int,subjects:int,first_year:int}
 */
function bismika_stats() {
	$stats = get_transient( 'bismika_stats' );
	if ( is_array( $stats ) ) {
		return $stats;
	}
	$first = get_posts( array( 'post_type' => 'post', 'posts_per_page' => 1, 'order' => 'ASC', 'orderby' => 'date', 'fields' => 'ids', 'no_found_rows' => true ) );
	$stats = array(
		'articles'   => (int) wp_count_posts( 'post' )->publish,
		'subjects'   => count( bismika_topic_keys() ),
		'first_year' => $first ? (int) get_the_date( 'Y', $first[0] ) : (int) gmdate( 'Y' ),
	);
	set_transient( 'bismika_stats', $stats, DAY_IN_SECONDS );
	return $stats;
}
add_action( 'save_post_post', function () {
	delete_transient( 'bismika_stats' );
} );

/**
 * Year the site's first response appeared. The archive opens in 2005 but
 * the site has answered claims since 2003, so Theme Options may override.
 */
function bismika_founded_year() {
	$year = (int) bismika_opt( 'bismika_founded_year' );
	return $year > 1990 ? $year : bismika_stats()['first_year'];
}

/** Escape a string for use inside a block comment attribute JSON value. */
function bismika_block_json( $data ) {
	return wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP );
}

/**
 * Query block opening comment for a category (or none) with theme extensions.
 *
 * @param array $query Query attribute overrides.
 * @param array $extra Extra block attributes (className, etc.).
 * @return string
 */
function bismika_query_open( array $query, array $extra = array() ) {
	static $id = 100;
	$id++;
	$defaults = array(
		'perPage'  => 3,
		'pages'    => 0,
		'offset'   => 0,
		'postType' => 'post',
		'order'    => 'desc',
		'orderBy'  => 'date',
		'author'   => '',
		'search'   => '',
		'exclude'  => array(),
		'sticky'   => '',
		'inherit'  => false,
	);
	$attrs = array_merge( array( 'queryId' => $id, 'query' => array_merge( $defaults, $query ) ), $extra );
	return '<!-- wp:query ' . bismika_block_json( $attrs ) . ' -->';
}

/**
 * The slug an article has now, for one named by its archive slug: Site
 * Setup step `slugs` shortened the long ones (inc/data/slugs.json). Used
 * where theme data names articles by slug (subject guides, titles,
 * photographs), so a renamed article is still found. 3.0.26.
 *
 * @param string $slug Archive slug.
 * @return string
 */
function bismika_slug_now( $slug ) {
	static $map = null;
	if ( null === $map ) {
		$file = BISMIKA_DIR . '/inc/data/slugs.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$map  = isset( $data['slugs'] ) && is_array( $data['slugs'] ) ? $data['slugs'] : array();
	}
	/* 3.0.76: follow a chain of renames (archive slug, then a later one). */
	$seen = array();
	$slug = (string) $slug;
	while ( isset( $map[ $slug ] ) && ! isset( $seen[ $slug ] ) ) {
		$seen[ $slug ] = true;
		$slug          = (string) $map[ $slug ];
	}
	return $slug;
}

/**
 * 3.0.298: the addresses article seeds claim with 'own_slug'
 * (inc/data/articles/*.json). Each belongs to its own article, so no
 * other post's old slug is ever redirected from it.
 *
 * @return array Slugs.
 */
function bismika_claimed_slugs() {
	static $claimed = null;
	if ( null === $claimed ) {
		$claimed = array();
		foreach ( (array) glob( BISMIKA_DIR . '/inc/data/articles/*.json' ) as $file ) {
			$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			foreach ( (array) ( $data['posts'] ?? array() ) as $r ) {
				if ( ! empty( $r['slug'] ) && ! empty( $r['own_slug'] ) ) {
					$claimed[] = sanitize_title( (string) $r['slug'] );
				}
			}
		}
		$claimed = array_values( array_unique( $claimed ) );
	}
	return $claimed;
}

/**
 * The post an archive slug names: under its slug now, under the slug it
 * had in the archive, or under any old slug WordPress keeps for it.
 *
 * @param string       $slug  Archive slug.
 * @param string|array $types Post types to look in.
 * @return WP_Post|null
 */
function bismika_post_by_slug( $slug, $types = 'post' ) {
	/* 3.0.179: the exact address first; a post that holds it is the one meant, even if an older article once had it. */
	foreach ( array_unique( array( (string) $slug, bismika_slug_now( $slug ) ) ) as $s ) {
		$post = get_page_by_path( $s, OBJECT, $types );
		if ( $post ) {
			return $post;
		}
	}
	global $wpdb;
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_old_slug' AND meta_value = %s", (string) $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $ids as $id ) {
		$post = get_post( (int) $id );
		if ( $post && 'trash' !== $post->post_status && in_array( $post->post_type, (array) $types, true ) ) {
			return $post;
		}
	}
	return null;
}

/**
 * 3.0.78: a page by its path as the theme names it, under that path, or
 * under the slug it has had since a rename (inc/data/slugs.json or
 * WordPress's old slugs).
 *
 * @param string $path Page path, e.g. "contact".
 * @return WP_Post|null
 */
function bismika_page_by_slug( $path ) {
	$page = get_page_by_path( (string) $path, OBJECT, 'page' );
	if ( $page || false !== strpos( (string) $path, '/' ) ) {
		return $page;
	}
	return bismika_post_by_slug( (string) $path, 'page' );
}

/**
 * 3.0.80: PDF files renamed to descriptive names, old name => new name.
 *
 * @return array
 */
function bismika_document_renames() {
	static $map = null;
	if ( null === $map ) {
		$file = BISMIKA_DIR . '/inc/data/documents.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$map  = isset( $data['renamed'] ) && is_array( $data['renamed'] ) ? $data['renamed'] : array();
	}
	return $map;
}

/**
 * 3.0.81: the [bismika_documents] list of the site's PDF files, from
 * inc/data/documents.json. Each file is listed only if it is in uploads.
 */
function bismika_documents_render() {
	$file = BISMIKA_DIR . '/inc/data/documents.json';
	$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$list = isset( $data['list'] ) && is_array( $data['list'] ) ? $data['list'] : array();
	$dir  = wp_get_upload_dir();
	$out  = '';
	foreach ( $list as $d ) {
		$path = trailingslashit( $dir['basedir'] ) . $d['file'];
		if ( ! file_exists( $path ) ) {
			continue;
		}
		$meta = array_filter( array( (string) $d['by'], ! empty( $d['pages'] ) ? sprintf( _n( '%d page', '%d pages', (int) $d['pages'], 'bismika' ), (int) $d['pages'] ) : '', 'PDF, ' . size_format( (int) filesize( $path ), 0 ) ) );
		$post = ! empty( $d['article'] ) ? bismika_post_by_slug( (string) $d['article'] ) : null;
		$read = $post && 'publish' === $post->post_status ? ' <a class="bismika-documents__read" href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html__( 'Read the article', 'bismika' ) . '</a>' : '';
		$out .= '<li class="bismika-documents__item"><a class="bismika-documents__title" href="' . esc_url( trailingslashit( $dir['baseurl'] ) . $d['file'] ) . '" download>' . esc_html( $d['title'] ) . '</a>'
			. '<p class="bismika-documents__about">' . esc_html( $d['about'] ) . '</p>'
			. '<p class="bismika-documents__meta">' . esc_html( implode( ' · ', $meta ) ) . $read . '</p></li>';
	}
	return '' === $out ? '' : '<ul class="bismika-documents">' . $out . '</ul>';
}
add_shortcode( 'bismika_documents', 'bismika_documents_render' );
