<?php
/**
 * inc/blocks.php: small extensions to core blocks.
 *
 * Everything on the front end is a core block. These filters add the few
 * behaviours core does not offer:
 *
 *   1. Query Loop: optional de-duplication between home page sections
 *      (query attributes bismikaCollect and bismikaExclude).
 *   2. Post Terms: the "Primary category" style shows one category only.
 *   3. Navigation: blocks with class bismika-nav-{slot} use the menu the
 *      site setup created, or a built-in menu until setup has run.
 *   4. Post Template: the archive grid carries the archive ad after card N.
 *   5. Post Navigation Link: the "Next panel" style renders a rich panel.
 *   6. Avatars in comments: initials instead of remote Gravatar images.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------
 * Block styles shown in the editor
 * ----------------------------------------------------------- */
add_action( 'init', function () {
	register_block_style( 'core/post-terms', array( 'name' => 'primary', 'label' => __( 'Primary category pill', 'bismika' ) ) );
	register_block_style( 'core/post-navigation-link', array( 'name' => 'panel', 'label' => __( 'Next article panel', 'bismika' ) ) );
	register_block_style( 'core/quote', array( 'name' => 'polemical', 'label' => __( 'Polemical (cited claim)', 'bismika' ) ) );
	register_block_style( 'core/quote', array( 'name' => 'scripture', 'label' => __( 'Scripture panel', 'bismika' ) ) );
	register_block_style( 'core/group', array( 'name' => 'panel', 'label' => __( 'Rounded panel', 'bismika' ) ) );
	register_block_style( 'core/group', array( 'name' => 'card', 'label' => __( 'Card', 'bismika' ) ) );
	register_block_style( 'core/group', array( 'name' => 'source', 'label' => __( 'Source card', 'bismika' ) ) ); // 3.0.51
	register_block_style( 'core/button', array( 'name' => 'pill-outline', 'label' => __( 'Outline pill', 'bismika' ) ) );
} );

/* -------------------------------------------------------------
 * 1. Query Loop de-duplication
 * ----------------------------------------------------------- */

/** IDs already shown by sections that collect. */
function bismika_shown_ids( $add = null ) {
	static $ids = array();
	if ( is_array( $add ) ) {
		$ids = array_values( array_unique( array_merge( $ids, array_map( 'intval', $add ) ) ) );
	}
	return $ids;
}

/**
 * The articles Editor's Picks shows (3.0.16). The pool is the sticky posts,
 * with (Theme Options, Homepage) the articles of the Start here tags; those
 * already on the page are left out; the order is random on each visit or
 * newest first.
 *
 * @param int $count How many.
 * @return int[]
 */
function bismika_picks_ids( $count ) {
	$pool = array_map( 'intval', (array) get_option( 'sticky_posts', array() ) );
	if ( 'sticky' !== bismika_opt( 'bismika_picks_pool' ) ) {
		$pool = array_merge( $pool, get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'tag' => 'start-muslims,start-christians', 'numberposts' => 60, 'fields' => 'ids', 'no_found_rows' => true, 'ignore_sticky_posts' => true ) ) );
	}
	$pool  = array_values( array_diff( array_unique( $pool ), bismika_shown_ids() ) );
	$pool  = array_values( array_filter( $pool, static function ( $id ) {
		return 'publish' === get_post_status( $id ) && 'post' === get_post_type( $id );
	} ) );
	if ( 'newest' === bismika_opt( 'bismika_picks_order' ) ) {
		usort( $pool, static function ( $a, $b ) {
			return strcmp( (string) get_post_field( 'post_date', $b ), (string) get_post_field( 'post_date', $a ) );
		} );
	} else {
		shuffle( $pool );
	}
	return array_slice( $pool, 0, $count );
}

add_filter( 'query_loop_block_query_vars', function ( $query, $block ) {
	$ctx = isset( $block->context['query'] ) && is_array( $block->context['query'] ) ? $block->context['query'] : array();

	/* Sticky posts belong to Editor's Picks only; elsewhere keep date order. */
	if ( empty( $ctx['inherit'] ) && 'only' !== ( $ctx['sticky'] ?? '' ) ) {
		$query['ignore_sticky_posts'] = true;
	}

	if ( ! empty( $ctx['bismikaExclude'] ) && bismika_shown_ids() ) {
		$not_in                 = isset( $query['post__not_in'] ) ? (array) $query['post__not_in'] : array();
		$query['post__not_in']  = array_values( array_unique( array_merge( $not_in, bismika_shown_ids() ) ) );
	}
	if ( ! empty( $ctx['bismikaExcludeCurrent'] ) && is_singular() ) {
		$not_in                = isset( $query['post__not_in'] ) ? (array) $query['post__not_in'] : array();
		$not_in[]              = get_queried_object_id();
		$query['post__not_in'] = array_values( array_unique( array_map( 'intval', $not_in ) ) );
	}
	if ( ! empty( $ctx['bismikaTagSlug'] ) ) {
		$query['tag'] = sanitize_title( $ctx['bismikaTagSlug'] );
	}
	/* Editor's Picks (3.0.16): drawn from a pool, shuffled on each visit. */
	if ( ! empty( $ctx['bismikaPicks'] ) ) {
		$ids = bismika_picks_ids( max( 1, (int) ( $query['posts_per_page'] ?? 6 ) ) );
		bismika_shown_ids( $ids ); // Later sections (the Topic Index) leave them out.
		$query['post__in']            = $ids ? $ids : array( 0 );
		$query['orderby']             = 'post__in';
		$query['ignore_sticky_posts'] = true;
		unset( $query['offset'] );
	}
	if ( ! empty( $ctx['bismikaCollect'] ) ) {
		$peek = get_posts( array_merge( $query, array( 'fields' => 'ids', 'no_found_rows' => true, 'suppress_filters' => false ) ) );
		bismika_shown_ids( $peek );
	}
	return $query;
}, 10, 2 );

/* -------------------------------------------------------------
 * 1b. Trending topics: leave the Start Here tags out of the tag cloud
 * ----------------------------------------------------------- */
add_filter( 'render_block_data', function ( $parsed ) {
	if ( 'core/tag-cloud' === $parsed['blockName'] && false !== strpos( (string) ( $parsed['attrs']['className'] ?? '' ), 'bismika-trending__tags' ) ) {
		add_filter( 'get_terms_args', 'bismika_trending_exclude', 10, 2 );
	}
	return $parsed;
} );
add_filter( 'render_block_core/tag-cloud', function ( $html ) {
	remove_filter( 'get_terms_args', 'bismika_trending_exclude', 10 );
	return $html;
} );
function bismika_trending_exclude( $args, $taxonomies ) {
	if ( in_array( 'post_tag', (array) $taxonomies, true ) && function_exists( 'bismika_sh_tags' ) ) {
		remove_filter( 'get_terms_args', 'bismika_trending_exclude', 10 ); // get_term_by() below runs get_terms() too.
		$ids = array();
		foreach ( array_keys( bismika_sh_tags() ) as $slug ) {
			$t = get_term_by( 'slug', $slug, 'post_tag' );
			if ( $t ) {
				$ids[] = (int) $t->term_id;
			}
		}
		/* 3.0.17: tags the editor leaves out (Theme Options, Homepage), by name or slug. */
		foreach ( array_filter( array_map( 'trim', explode( ',', (string) bismika_opt( 'bismika_trending_hide' ) ) ) ) as $name ) {
			$t = get_term_by( 'slug', sanitize_title( $name ), 'post_tag' );
			if ( ! $t ) {
				$t = get_term_by( 'name', $name, 'post_tag' );
			}
			if ( $t ) {
				$ids[] = (int) $t->term_id;
			}
		}
		if ( $ids ) {
			$args['exclude'] = array_merge( (array) ( $args['exclude'] ?? array() ), $ids );
		}
	}
	return $args;
}

/* -------------------------------------------------------------
 * 2. Primary category pill
 * ----------------------------------------------------------- */
/*
 * At most N tags under an article (3.0.96, Theme Options, Articles, After
 * the article; 8 by default): the most used tags, so each leads to a page
 * with other articles on it. The article keeps all its tags; only the list
 * shown is shorter.
 */
add_filter( 'pre_render_block', static function ( $pre, $block ) {
	if ( 'core/post-terms' === ( $block['blockName'] ?? '' ) && 'post_tag' === ( $block['attrs']['term'] ?? '' ) && is_singular( 'post' ) ) {
		add_filter( 'get_the_terms', 'bismika_tags_shown', 10, 3 );
	}
	return $pre;
}, 10, 2 );
add_filter( 'render_block_core/post-terms', static function ( $html ) {
	remove_filter( 'get_the_terms', 'bismika_tags_shown', 10 );
	return $html;
}, 1 );
function bismika_tags_shown( $terms, $post_id, $taxonomy ) {
	$max = (int) bismika_opt( 'bismika_tags_max' );
	if ( 'post_tag' !== $taxonomy || ! is_array( $terms ) || $max < 1 || count( $terms ) <= $max ) {
		return $terms;
	}
	usort( $terms, static function ( $a, $b ) {
		return ( (int) $b->count <=> (int) $a->count ) ?: strcasecmp( $a->name, $b->name );
	} );
	$terms = array_slice( $terms, 0, $max );
	usort( $terms, static function ( $a, $b ) {
		return strcasecmp( $a->name, $b->name );
	} );
	return $terms;
}

add_filter( 'render_block_core/post-terms', function ( $html, $block, $instance ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'is-style-primary' ) ) {
		return $html;
	}
	$post_id = isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : get_the_ID();
	$term    = $post_id ? bismika_primary_category( $post_id ) : null;
	if ( ! $term ) {
		return '';
	}
	return sprintf(
		'<div class="wp-block-post-terms taxonomy-category %1$s"><a href="%2$s" rel="tag">%3$s</a></div>',
		esc_attr( $class ),
		esc_url( get_term_link( $term ) ),
		esc_html( html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ) )
	);
}, 10, 3 );

/* -------------------------------------------------------------
 * 3. Navigation menus
 * ----------------------------------------------------------- */

/**
 * The theme's menus. Each item is [ label, kind, slug or URL, children ].
 * kind: category, page, custom.
 *
 * @return array<string, array>
 */
function bismika_nav_definitions() {
	return array(
		'primary'  => array(
			array( 'Op-Ed', 'category', 'op-ed' ),
			array( 'Islam', 'category', 'islam', array(
				array( 'Introducing Islam', 'category', 'introducing-islam' ),
				array( 'Women in Islam', 'category', 'women-in-islam' ),
				array( 'Allah (God)', 'category', 'allah-god' ),
			) ),
			array( 'Muhammad', 'category', 'muhammad' ),
			array( 'Qur’an', 'category', 'quran', array(
				array( 'Textual Integrity', 'category', 'quran-textual-integrity', array(
					array( 'Qur’anic Studies', 'category', 'quran-studies' ),
					array( 'Qur’an Manuscripts', 'category', 'quran-manuscripts' ),
				) ),
				array( 'Miraculous Features', 'category', 'miraculous-features' ),
				array( 'Refutation of Qur’an Contradictions', 'category', 'quran-contradictions', array(
					array( 'Internal “Errors”', 'category', 'quran-internal-errors' ),
					array( 'External “Errors”', 'category', 'quran-external-errors' ),
				) ),
				array( 'Sources of the Qur’an', 'category', 'quran-sources' ),
				array( 'Qur’anic Commentary', 'category', 'quran-commentary' ),
				array( 'Hadith', 'category', 'hadith' ),
			) ),
			array( 'Christianity', 'category', 'christianity', array(
				array( 'Paul of Tarsus', 'category', 'paul-of-tarsus' ),
				array( 'Christian Doctrines', 'category', 'christian-doctrines' ),
			) ),
			array( 'Jesus', 'category', 'jesus' ),
			array( 'Bible', 'category', 'bible', array(
				array( 'Textual Integrity', 'category', 'bible-textual-integrity' ),
				array( 'Contradictions in the Bible', 'category', 'bible-contradictions', array(
					array( 'Internal Contradictions of the Bible', 'category', 'bible-internal-errors' ),
					array( 'External Contradictions of the Bible', 'category', 'bible-external-errors' ),
				) ),
				array( 'Sources of the Bible', 'category', 'sources-of-the-bible' ),
				array( 'Biblical Commentary', 'category', 'bible-commentary' ),
			) ),
			array( 'Polemics', 'category', 'polemical-rebuttals', array(
				array( 'Christian Deception', 'category', 'christian-deception' ),
				array( 'Book Reviews', 'category', 'book-reviews' ),
			) ),
			array( 'History', 'category', 'history', array(
				array( 'Makkah', 'category', 'makkah' ),
				array( 'Jerusalem', 'category', 'jerusalem' ),
				array( 'Jews of Arabia', 'category', 'jews-of-arabia' ),
			) ),
		),
		'sections' => array(
			array( 'Op-Ed', 'category', 'op-ed' ),
			array( 'Islam', 'category', 'islam' ),
			array( 'Muhammad', 'category', 'muhammad' ),
			array( 'Qur’an', 'category', 'quran' ),
			array( 'Christianity', 'category', 'christianity' ),
			array( 'Jesus', 'category', 'jesus' ),
			array( 'Bible', 'category', 'bible' ),
			array( 'Polemics', 'category', 'polemical-rebuttals' ),
			array( 'History', 'category', 'history' ),
			array( 'Videos', 'videos', '' ),
		),
		'pages'    => array(
			array( 'About Us', 'page', 'about-bismikaallahuma' ),
			array( 'For Muslims', 'page', 'for-muslims' ),
			array( 'Privacy Policy', 'page', 'privacy-policy' ),
			array( 'Sitemap', 'page', 'sitemap' ),
			array( 'Documents', 'page', 'pdf-documents-and-downloads-from-bismika-allahuma' ),
			array( 'Glossary', 'glossary', '' ),
			array( 'Links', 'page', 'external-links' ),
			array( 'Contact Us', 'page', 'contact' ),
		),
	);
}

/**
 * Resolve one definition item to navigation-link attributes, or null when
 * its category or page does not exist on this site.
 *
 * @param array $item Definition item.
 * @return array|null
 */
function bismika_nav_item_attrs( array $item ) {
	list( $label, $kind, $target ) = $item;
	if ( 'category' === $kind ) {
		$term = get_term_by( 'slug', $target, 'category' );
		if ( ! $term ) {
			return null;
		}
		return array( 'label' => $label, 'type' => 'category', 'kind' => 'taxonomy', 'id' => (int) $term->term_id, 'url' => get_term_link( $term ) );
	}
	if ( 'page' === $kind ) {
		$page = function_exists( 'bismika_page_by_slug' ) ? bismika_page_by_slug( $target ) : get_page_by_path( $target );
		if ( ! $page || 'publish' !== $page->post_status ) {
			if ( 'privacy-policy' === $target && (int) get_option( 'wp_page_for_privacy_policy' ) ) {
				$page = get_post( (int) get_option( 'wp_page_for_privacy_policy' ) );
			}
			if ( ! $page || 'publish' !== $page->post_status ) {
				return null;
			}
		}
		return array( 'label' => $label, 'type' => 'page', 'kind' => 'post-type', 'id' => (int) $page->ID, 'url' => get_permalink( $page ) );
	}
	if ( 'glossary' === $kind ) {
		/* 3.0.34: the Glossary's own index (A to Z, with its kinds), in the footer's site pages. */
		if ( ! post_type_exists( 'glossary' ) || ! get_post_type_archive_link( 'glossary' ) ) {
			return null;
		}
		return array( 'label' => $label, 'kind' => 'custom', 'url' => get_post_type_archive_link( 'glossary' ), 'className' => 'bismika-nav-glossary' );
	}
	if ( 'videos' === $kind ) {
		if ( ! function_exists( 'bismika_videos_on' ) || ! bismika_videos_on() || ! post_type_exists( 'bismika_video' ) ) {
			return null;
		}
		return array( 'label' => $label, 'kind' => 'custom', 'url' => get_post_type_archive_link( 'bismika_video' ), 'className' => 'bismika-nav-videos' );
	}
	return array( 'label' => $label, 'url' => $target, 'kind' => 'custom' );
}

/**
 * Serialized block markup for a menu definition (used by site setup to
 * create wp_navigation posts).
 *
 * @param array $items Definition items.
 * @return string
 */
function bismika_nav_markup( array $items ) {
	$out = '';
	foreach ( $items as $item ) {
		$attrs = bismika_nav_item_attrs( $item );
		if ( ! $attrs ) {
			continue;
		}
		$children = isset( $item[3] ) ? bismika_nav_markup( $item[3] ) : '';
		if ( '' !== $children ) {
			$out .= '<!-- wp:navigation-submenu ' . bismika_block_json( $attrs ) . ' -->' . $children . '<!-- /wp:navigation-submenu -->';
		} else {
			$out .= '<!-- wp:navigation-link ' . bismika_block_json( $attrs ) . ' /-->';
		}
	}
	return $out;
}

/**
 * The wp_navigation post Site Setup made for a slot, or 0.
 *
 * @param string $slot primary, sections or pages.
 * @return int
 */
function bismika_nav_ref( $slot ) {
	$refs = (array) get_option( 'bismika_nav_refs', array() );
	$ref  = isset( $refs[ $slot ] ) ? (int) $refs[ $slot ] : 0;
	return ( $ref && 'publish' === get_post_status( $ref ) ) ? $ref : 0;
}

/** Navigation block attributes JSON with the slot's menu, when there is one. */
function bismika_nav_attrs( $slot, array $attrs ) {
	$ref = bismika_nav_ref( $slot );
	if ( $ref ) {
		$attrs = array( 'ref' => $ref ) + $attrs;
	}
	return bismika_block_json( $attrs );
}

/**
 * Point theme navigation blocks at their menus. Before the site setup has
 * created the wp_navigation posts, use the built-in definition so core's
 * fallback never creates a menu on a visitor's request.
 */
add_filter( 'render_block_data', function ( $parsed ) {
	if ( 'core/navigation' !== $parsed['blockName'] || ! empty( $parsed['attrs']['ref'] ) ) {
		return $parsed;
	}
	$class = isset( $parsed['attrs']['className'] ) ? (string) $parsed['attrs']['className'] : '';
	if ( ! preg_match( '/\bbismika-nav-([a-z]+)\b/', $class, $m ) ) {
		return $parsed;
	}
	$refs = (array) get_option( 'bismika_nav_refs', array() );
	if ( ! empty( $refs[ $m[1] ] ) && 'publish' === get_post_status( (int) $refs[ $m[1] ] ) ) {
		$parsed['attrs']['ref'] = (int) $refs[ $m[1] ];
		return $parsed;
	}
	if ( empty( $parsed['innerBlocks'] ) ) {
		$defs = bismika_nav_definitions();
		if ( isset( $defs[ $m[1] ] ) ) {
			$parsed['innerBlocks'] = parse_blocks( bismika_nav_markup( $defs[ $m[1] ] ) );
			$parsed['innerContent'] = array_fill( 0, count( $parsed['innerBlocks'] ), null );
		}
	}
	return $parsed;
} );

/* -------------------------------------------------------------
 * 4. Archive ad inside the card grid
 * ----------------------------------------------------------- */
add_filter( 'render_block_core/post-template', function ( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'bismika-archive-grid' ) || ! function_exists( 'bismika_get_ad' ) ) {
		return $html;
	}
	$ad = bismika_get_ad( 'archive' );
	if ( '' === $ad ) {
		return $html;
	}
	$after = max( 1, (int) bismika_opt( 'bismika_ads_archive_after' ) ) + 1; // The lead card does not count.
	if ( ! preg_match_all( '/<li class="wp-block-post\b/', $html, $m, PREG_OFFSET_CAPTURE ) || count( $m[0] ) <= $after ) {
		return $html;
	}
	$offset = $m[0][ $after ][1];
	return substr_replace( $html, '<li class="bismika-ad-row">' . $ad . '</li>', $offset, 0 );
}, 10, 2 );

/* -------------------------------------------------------------
 * 5. "Next in {category}" panel
 * ----------------------------------------------------------- */
add_filter( 'render_block_core/post-navigation-link', function ( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'is-style-panel' ) || ! is_singular( 'post' ) ) {
		return $html;
	}
	if ( ! bismika_opt( 'bismika_show_post_nav' ) ) {
		return '';
	}
	$post    = get_queried_object();
	$primary = bismika_primary_category( $post->ID );
	$next    = null;
	if ( $primary && function_exists( 'bismika_order_next' ) ) {
		/* A subject in a hand-set order: the next article in that order (3.0.345). */
		$next = bismika_order_next( $post->ID, $primary );
	}
	if ( $primary && ! $next ) {
		$older = get_posts( array(
			'post_type'      => 'post',
			'posts_per_page' => 1,
			'cat'            => $primary->term_id,
			'date_query'     => array( array( 'before' => $post->post_date_gmt, 'column' => 'post_date_gmt' ) ),
			'post__not_in'   => array( $post->ID ),
			'no_found_rows'  => true,
		) );
		$next = $older ? $older[0] : null;
		if ( ! $next ) {
			$newest = get_posts( array( 'post_type' => 'post', 'posts_per_page' => 1, 'cat' => $primary->term_id, 'post__not_in' => array( $post->ID ), 'no_found_rows' => true ) );
			$next   = $newest ? $newest[0] : null;
		}
	}
	if ( ! $next ) {
		return '';
	}
	$image = get_the_post_thumbnail( $next, 'bismika-card', array( 'class' => 'bismika-next__img', 'loading' => 'lazy', 'alt' => '' ) );
	return sprintf(
		'<a class="bismika-next %1$s" href="%2$s"><span class="bismika-next__body"><span class="bismika-kicker">%3$s</span><span class="bismika-next__title">%4$s</span><span class="bismika-next__meta">%5$s</span></span>%6$s</a>',
		esc_attr( $class ),
		esc_url( get_permalink( $next ) ),
		/* translators: %s: category name */
		esc_html( sprintf( __( 'Next in %s', 'bismika' ), html_entity_decode( $primary->name, ENT_QUOTES, 'UTF-8' ) ) ),
		esc_html( get_the_title( $next ) ),
		/* translators: %d: minutes */
		esc_html( sprintf( __( '%d min read', 'bismika' ), bismika_reading_minutes( $next->ID ) ) ),
		$image ? '<span class="bismika-next__media">' . $image . '</span>' : ''
	);
}, 10, 2 );

/* -------------------------------------------------------------
 * 5b. Featured image fallback: the circle logo on a pale panel
 * ----------------------------------------------------------- */
/**
 * 3.0.285: the photograph listed for an article in inc/data/featured-images.json,
 * shown when the article has no featured image of its own yet (Site Setup, Photos,
 * has not run, or has not reached it). The file is taken from uploads, or from the
 * theme's media/ folder while that is still shipped.
 *
 * @param int $post_id Post ID.
 * @return array|null { url, alt, width, height }
 */
function bismika_data_image( $post_id ) {
	static $data = null, $rev = null;
	if ( null === $data ) {
		$f    = BISMIKA_DIR . '/inc/data/featured-images.json';
		$data = file_exists( $f ) ? (array) json_decode( (string) file_get_contents( $f ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$rev  = array();
		$sf   = BISMIKA_DIR . '/inc/data/slugs.json';
		$sj   = file_exists( $sf ) ? (array) json_decode( (string) file_get_contents( $sf ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		foreach ( (array) ( $sj['slugs'] ?? array() ) as $old => $new ) {
			$rev[ $new ][] = $old;
		}
	}
	$post = get_post( $post_id );
	if ( ! $post || ! $data ) {
		return null;
	}
	$keys = array_merge( array( $post->post_name ), (array) get_post_meta( $post->ID, '_wp_old_slug' ), (array) ( $rev[ $post->post_name ] ?? array() ) );
	foreach ( $keys as $k ) {
		if ( empty( $data[ $k ]['file'] ) ) {
			continue;
		}
		$img = $data[ $k ];
		$up  = wp_get_upload_dir();
		if ( file_exists( trailingslashit( $up['basedir'] ) . $img['file'] ) ) {
			$url = trailingslashit( $up['baseurl'] ) . $img['file'];
		} elseif ( file_exists( BISMIKA_DIR . '/media/' . $img['file'] ) ) {
			$url = BISMIKA_URI . '/media/' . $img['file'];
		} else {
			continue;
		}
		return array( 'url' => $url, 'alt' => (string) ( $img['alt'] ?? '' ), 'width' => (int) ( $img['width'] ?? 0 ), 'height' => (int) ( $img['height'] ?? 0 ) );
	}
	return null;
}

add_filter( 'render_block_core/post-featured-image', function ( $html, $block, $instance ) {
	if ( '' !== trim( $html ) ) {
		return $html;
	}
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	$post_id = isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : 0;
	$photo = $post_id ? bismika_data_image( $post_id ) : null;
	if ( $photo ) {
		$ratio = isset( $block['attrs']['aspectRatio'] ) ? (string) $block['attrs']['aspectRatio'] : '16/10';
		$img   = '<img src="' . esc_url( $photo['url'] ) . '" alt="' . esc_attr( $photo['alt'] ) . '"' . ( $photo['width'] ? ' width="' . (int) $photo['width'] . '" height="' . (int) $photo['height'] . '"' : '' ) . ' style="width:100%;height:100%;object-fit:cover" loading="lazy" decoding="async"/>';
		if ( ! empty( $block['attrs']['isLink'] ) ) {
			$img = '<a href="' . esc_url( get_permalink( $post_id ) ) . '">' . $img . '</a>';
		}
		return '<figure class="wp-block-post-featured-image ' . esc_attr( $class ) . '" style="aspect-ratio:' . esc_attr( $ratio ) . '">' . $img . '</figure>';
	}
	if ( false === strpos( $class, 'has-fallback' ) ) {
		return $html;
	}
	$ratio   = isset( $block['attrs']['aspectRatio'] ) ? (string) $block['attrs']['aspectRatio'] : '16/10';
	$img     = '<img src="' . esc_url( BISMIKA_LOGO_NAVY_URL ) . '" alt="" loading="lazy" decoding="async"/>';
	if ( ! empty( $block['attrs']['isLink'] ) && $post_id ) {
		$img = '<a href="' . esc_url( get_permalink( $post_id ) ) . '" tabindex="-1" aria-hidden="true">' . $img . '</a>';
	}
	return '<figure class="wp-block-post-featured-image is-fallback ' . esc_attr( $class ) . '" style="aspect-ratio:' . esc_attr( $ratio ) . '">' . $img . '</figure>';
}, 10, 3 );

/* -------------------------------------------------------------
 * 5c. Article header: "Updated" shows only when the article changed
 *     on a later day than it was published (3.0.26; before, a same-day
 *     date was filled in and repeated the published one), and the
 *     summary shows only a written excerpt (an automatic one would
 *     repeat the opening paragraph just below it).
 * ----------------------------------------------------------- */

/** Whether a post was modified on a later calendar day (site time) than it was published. */
function bismika_was_updated( $post_id ) {
	return $post_id && (string) get_post_modified_time( 'Y-m-d', false, $post_id ) > (string) get_post_time( 'Y-m-d', false, $post_id );
}

/* The metabar cell that holds the modified date goes, label and all, when there is no later day to show. */
add_filter( 'render_block_core/group', function ( $html, $block, $instance ) {
	if ( false === strpos( (string) ( $block['attrs']['className'] ?? '' ), 'bismika-metabar__cell' ) ) {
		return $html;
	}
	foreach ( (array) ( $block['innerBlocks'] ?? array() ) as $inner ) {
		if ( 'core/post-date' === ( $inner['blockName'] ?? '' ) && 'modified' === ( $inner['attrs']['displayType'] ?? '' ) ) {
			return bismika_was_updated( (int) ( $instance->context['postId'] ?? get_the_ID() ) ) ? $html : '';
		}
	}
	return $html;
}, 10, 3 );

add_filter( 'render_block_core/post-excerpt', function ( $html, $block, $instance ) {
	$class = (string) ( $block['attrs']['className'] ?? '' );
	if ( false === strpos( $class, 'bismika-article__dek' ) && false === strpos( $class, 'bismika-guide-head__intro' ) ) {
		return $html;
	}
	$post_id = (int) ( $instance->context['postId'] ?? 0 );
	return ( $post_id && has_excerpt( $post_id ) ) ? $html : '';
}, 10, 3 );

/* -------------------------------------------------------------
 * 6. Initials avatars for comments (no requests to Gravatar)
 * ----------------------------------------------------------- */
add_filter( 'pre_get_avatar', function ( $avatar, $id_or_email, $args ) {
	if ( is_admin() || ! ( $id_or_email instanceof WP_Comment ) ) {
		return $avatar;
	}
	$name     = trim( (string) $id_or_email->comment_author );
	$parts    = preg_split( '/\s+/', $name );
	$initials = '';
	foreach ( array_slice( (array) $parts, 0, 2 ) as $p ) {
		$initials .= function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $p, 0, 1 ) ) : strtoupper( substr( $p, 0, 1 ) );
	}
	$is_author = $id_or_email->user_id && (int) get_post_field( 'post_author', $id_or_email->comment_post_ID ) === (int) $id_or_email->user_id;
	$size      = isset( $args['size'] ) ? (int) $args['size'] : 48;
	return sprintf(
		'<span class="bismika-initials%1$s" style="width:%2$dpx;height:%2$dpx" aria-hidden="true">%3$s</span>',
		$is_author ? ' is-author' : '',
		$size,
		esc_html( '' !== $initials ? $initials : '?' )
	);
}, 10, 3 );

/* Mark the article author's comments for the AUTHOR badge. */
add_filter( 'render_block_core/comment-author-name', function ( $html, $block, $instance ) {
	$comment_id = isset( $instance->context['commentId'] ) ? (int) $instance->context['commentId'] : 0;
	$comment    = $comment_id ? get_comment( $comment_id ) : null;
	if ( $comment && $comment->user_id && (int) get_post_field( 'post_author', $comment->comment_post_ID ) === (int) $comment->user_id ) {
		$html = preg_replace( '/<\/div>\s*$/', ' <span class="bismika-badge">' . esc_html__( 'Author', 'bismika' ) . '</span></div>', $html, 1 );
	}
	return $html;
}, 10, 3 );

/*
 * Images in article text with no description take the one stored in the
 * Media Library (alt text, then caption). Images with neither stay as they
 * are, marked decorative.
 *
 * @since 3.0.1
 */
add_filter( 'wp_content_img_tag', function ( $tag, $context, $attachment_id ) {
	if ( preg_match( '/\salt=(["\'])\s*\S/', $tag ) ) {
		return $tag;
	}
	$alt = '';
	if ( $attachment_id ) {
		$alt = trim( (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) );
		if ( '' === $alt ) {
			$alt = trim( wp_strip_all_tags( (string) wp_get_attachment_caption( $attachment_id ) ) );
		}
	}
	if ( '' === $alt ) {
		return preg_match( '/\salt=/', $tag ) ? $tag : preg_replace( '/^<img\b/i', '<img alt=""', $tag );
	}
	$tag = preg_replace( '/\salt=(["\'])\s*\1/', '', $tag );
	return preg_replace( '/^<img\b/i', '<img alt="' . esc_attr( $alt ) . '"', $tag );
}, 10, 3 );


/*
 * Jetpack's image proxy cannot fetch files from the old /wp-content/upload/
 * folder and answers 400; those images load straight from this site.
 *
 * @since 3.0.1
 */
add_filter( 'jetpack_photon_skip_image', function ( $skip, $src ) {
	return $skip || false !== stripos( (string) $src, '/wp-content/upload/' );
}, 10, 2 );

/*
 * 3.0.1: the home page had no h1; every section title there is an h2. The
 * masthead's site title becomes the h1 on the front page only (elsewhere the
 * article or archive title is the h1). The class keeps the look the same.
 */
add_filter( 'render_block_data', function ( $parsed ) {
	if ( 'core/site-title' === ( $parsed['blockName'] ?? '' )
		&& false !== strpos( (string) ( $parsed['attrs']['className'] ?? '' ), 'bismika-masthead__title' )
		&& ( is_front_page() || ( is_home() && ! is_paged() ) ) ) {
		$parsed['attrs']['level'] = 1;
	}
	return $parsed;
} );

/* ------------------------------------------------------------------ */
/* Tags are lowercase, writers' names capitalised (3.0.1)               */
/* ------------------------------------------------------------------ */

/** Lowercase, in UTF-8 where the server can. */
function bismika_lower( $text ) {
	return function_exists( 'mb_strtolower' ) ? mb_strtolower( (string) $text, 'UTF-8' ) : strtolower( (string) $text );
}

/**
 * Writers whose names are tags keep their capitals: the list in
 * inc/data/author-tags.json and every article's Writer name. Keyed by the
 * lowercase name.
 *
 * @param bool $reset Read the list again (after Site Setup saves it).
 * @return array<string,string>
 */
function bismika_author_tag_names( $reset = false ) {
	static $map = null;
	if ( null !== $map && ! $reset ) {
		return $map;
	}
	$map  = array();
	$list = json_decode( (string) file_get_contents( BISMIKA_DIR . '/inc/data/author-tags.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$list = array_merge( is_array( $list ) ? $list : array(), (array) get_option( 'bismika_author_tags', array() ) );
	foreach ( $list as $name ) {
		$name = trim( preg_replace( '/\s+/', ' ', (string) $name ) );
		if ( '' !== $name ) {
			$map[ bismika_lower( $name ) ] = $name;
		}
	}
	return $map;
}

/** A tag's name as the site writes it: lowercase, spaces for underscores, writers' names capitalised. */
function bismika_tag_name( $name ) {
	$name  = trim( preg_replace( '/\s+/', ' ', str_replace( '_', ' ', (string) $name ) ) );
	$lower = bismika_lower( $name );
	$names = bismika_author_tag_names();
	return isset( $names[ $lower ] ) ? $names[ $lower ] : $lower;
}

/* New tags, and tags renamed in the admin, keep to it. */
add_filter( 'pre_insert_term', static function ( $term, $taxonomy ) {
	return 'post_tag' === $taxonomy && is_string( $term ) ? bismika_tag_name( $term ) : $term;
}, 10, 2 );
add_filter( 'wp_update_term_data', static function ( $data, $term_id, $taxonomy ) {
	if ( 'post_tag' === $taxonomy && isset( $data['name'] ) ) {
		$data['name'] = bismika_tag_name( $data['name'] );
	}
	return $data;
}, 10, 3 );


/* ------------------------------------------------------------------ */
/* Drop cap (3.0.1)                                                     */
/* ------------------------------------------------------------------ */

/**
 * Mark the paragraph that takes the large first letter: the article's first
 * paragraph of prose, outside quotations, lists, boxes and tables. A note
 * at the top (wholly in italics or bold, or opening with NB, Note, Editor's
 * note, Update or a bracket) and a line under six words are passed over.
 *
 * 3.0.40: the letter opens the article or nowhere. Once the opening has
 * had its prose (a paragraph or a list), the search stops at the next
 * heading: a short opening used to send the letter down to the first
 * paragraph after "Response" or "Introduction".
 *
 * @param string $html Article HTML.
 * @return string
 */
function bismika_dropcap( $html ) {
	if ( ! is_singular( 'post' ) || (int) get_the_ID() !== (int) get_queried_object_id() || ! bismika_opt( 'bismika_dropcap' ) || ! preg_match_all( '#<p(\s[^>]*)?>(.*?)</p>#is', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	$depth = static function ( $pos ) use ( $html ) {
		$before = substr( $html, 0, $pos );
		return preg_match_all( '#<(div|blockquote|figure|table|ul|ol|aside|nav|pre|section)\b#i', $before ) - preg_match_all( '#</(div|blockquote|figure|table|ul|ol|aside|nav|pre|section)>#i', $before );
	};
	/* Headings outside boxes: once the opening has had its prose, the next one ends the search (3.0.40). */
	$heads = array();
	if ( preg_match_all( '#<h[2-6]\b#i', $html, $hs, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $hs[0] as $h ) {
			if ( $depth( $h[1] ) <= 0 ) {
				$heads[] = $h[1];
			}
		}
	}
	$prose = false;
	$from  = 0;
	foreach ( $m[0] as $i => $p ) {
		foreach ( $heads as $h ) {
			if ( $h >= $from && $h < $p[1] ) {
				/* A list at the top counts as prose. */
				if ( ! $prose && preg_match_all( '#<(?:ul|ol)\b#i', substr( $html, $from, $h - $from ), $ls, PREG_OFFSET_CAPTURE ) ) {
					foreach ( $ls[0] as $l ) {
						if ( $depth( $from + $l[1] ) <= 0 ) {
							$prose = true;
						}
					}
				}
				if ( $prose ) {
					return $html;
				}
			}
		}
		$from = $p[1];
		if ( $depth( $p[1] ) > 0 ) {
			continue;
		}
		$inner = trim( $m[2][ $i ][0] );
		$text  = trim( html_entity_decode( wp_strip_all_tags( $inner ), ENT_QUOTES, 'UTF-8' ) );
		if ( '' === $text ) {
			continue;
		}
		$note = preg_match( '#^(?:N\.?\s?B\.?\b|Note\b|Editor|Update\b|\[|\()#i', $text )
			|| ( preg_match( '#^<(em|i|strong|b)\b[^>]*>.*</\1>[\s.,;:]*$#is', $inner ) && '' === trim( wp_strip_all_tags( preg_replace( '#<(em|i|strong|b)\b[^>]*>.*?</\1>#is', '', $inner ) ), " \t\n\r\0\x0B.,;:" ) )
			|| false !== strpos( (string) $m[1][ $i ][0], 'bismika-further-line' ); // 3.0.2: a "Further reading" line added by Site Setup.
		/* 3.0.162: a credit or byline line at the top is no prose (inc/credits.php). */
		$credit = function_exists( 'bismika_is_credit_line' ) && bismika_is_credit_line( $inner );
		if ( $note || $credit ) {
			continue;
		}
		$prose = true;
		if ( str_word_count( $text ) < 6 ) {
			continue;
		}
		$attrs = (string) $m[1][ $i ][0];
		/* 3.0.6: the diamond drop cap needs the letter in its own element; ::first-letter cannot be sized. */
		$cls     = 'bismika-dropcap';
		$style   = (string) bismika_opt( 'bismika_dropcap_style' );
		$letter  = in_array( $style, array( 'star', 'diamond' ), true ) && preg_match( '#^((?:\s|<(?!/)[^>]+>)*)([\p{L}\p{N}])#u', $inner );
		if ( $letter ) {
			$cls .= ' has-letter bismika-dropcap--' . $style;
		}
		if ( preg_match( '#class=(["\'])(.*?)\1#i', $attrs ) ) {
			$tag = '<p' . preg_replace( '#class=(["\'])(.*?)\1#i', 'class=$1$2 ' . $cls . '$1', $attrs, 1 ) . '>';
		} else {
			$tag = '<p class="' . $cls . '"' . $attrs . '>';
		}
		if ( $letter ) {
			$wrapped = preg_replace( '#^((?:\s|<(?!/)[^>]+>)*)([\p{L}\p{N}])#u', '$1<span class="bismika-dropcap__letter">$2</span>', $inner, 1 );
			return substr_replace( $html, $tag . $wrapped . '</p>', $p[1], strlen( $p[0] ) );
		}
		return substr_replace( $html, $tag, $p[1], strpos( $p[0], '>' ) + 1 );
	}
	return $html;
}
add_filter( 'the_content', 'bismika_dropcap', 30 );
