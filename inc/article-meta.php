<?php
/**
 * inc/article-meta.php: extra article metadata (3.0.82).
 *
 *  - difficulty_level taxonomy (Introductory, Intermediate, Technical)
 *  - scripture_verse and critic_addressed taxonomies
 *  - video_reply_url and references_count post meta (the count shown comes from the notes, 3.0.406)
 *  - post_views_count, counted from the browser through a REST route, so a
 *    cached page still counts and bots do not
 *  - [bismika_meta part="updated|facts|pills"], placed in the article header
 *
 * @package Bismika
 */

defined( 'ABSPATH' ) || exit;

/** Fewer views than this and the counter stays hidden. */
const BISMIKA_VIEWS_MIN = 100;

/* ---------------------------------------------------------------- Taxonomies */

add_action( 'init', function () {
	$common = array(
		'public'            => true,
		'hierarchical'      => false,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'show_in_nav_menus' => false,
	);
	register_taxonomy( 'difficulty_level', 'post', $common + array(
		'labels'  => array( 'name' => __( 'Difficulty levels', 'bismika' ), 'singular_name' => __( 'Difficulty level', 'bismika' ) ),
		'rewrite' => array( 'slug' => 'level' ),
	) );
	register_taxonomy( 'scripture_verse', 'post', $common + array(
		'labels'  => array( 'name' => __( 'Scripture verses', 'bismika' ), 'singular_name' => __( 'Scripture verse', 'bismika' ) ),
		'rewrite' => array( 'slug' => 'verse' ),
	) );
	register_taxonomy( 'critic_addressed', 'post', $common + array(
		'labels'  => array( 'name' => __( 'Critics addressed', 'bismika' ), 'singular_name' => __( 'Critic addressed', 'bismika' ) ),
		'rewrite' => array( 'slug' => 'critic' ),
	) );

	register_post_meta( 'post', 'video_reply_url', array(
		'type' => 'string', 'single' => true, 'show_in_rest' => true, 'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'auth_callback'     => static function () { return current_user_can( 'edit_posts' ); },
	) );
	register_post_meta( 'post', 'references_count', array(
		'type' => 'integer', 'single' => true, 'show_in_rest' => true, 'default' => 0,
		'sanitize_callback' => 'absint',
		'auth_callback'     => static function () { return current_user_can( 'edit_posts' ); },
	) );
	register_post_meta( 'post', 'post_views_count', array(
		'type' => 'integer', 'single' => true, 'show_in_rest' => false, 'default' => 0,
		'sanitize_callback' => 'absint',
		'auth_callback'     => static function () { return current_user_can( 'manage_options' ); },
	) );
} );

/** 3.0.85: the top level was first called "Academic / Technical"; a site that created it keeps its articles under the new name. */
add_action( 'init', function () {
	if ( get_option( 'bismika_difficulty_renamed' ) || ! taxonomy_exists( 'difficulty_level' ) ) {
		return;
	}
	$old = get_term_by( 'name', 'Academic / Technical', 'difficulty_level' );
	if ( $old && ! term_exists( 'Technical', 'difficulty_level' ) ) {
		wp_update_term( (int) $old->term_id, 'difficulty_level', array( 'name' => 'Technical', 'slug' => 'technical' ) );
	}
	update_option( 'bismika_difficulty_renamed', 1, false );
}, 15 );

/** The three difficulty terms, created once and never renamed behind the editor's back. */
add_action( 'init', function () {
	if ( get_option( 'bismika_difficulty_terms' ) || ! taxonomy_exists( 'difficulty_level' ) ) {
		return;
	}
	foreach ( array( 'Introductory', 'Intermediate', 'Technical' ) as $name ) {
		if ( ! term_exists( $name, 'difficulty_level' ) ) {
			wp_insert_term( $name, 'difficulty_level', array( 'slug' => sanitize_title( $name ) ) );
		}
	}
	update_option( 'bismika_difficulty_terms', 1, false );
}, 20 );

/** The new archive addresses (/level/, /verse/, /critic/) need the rewrite rules flushed once. */
add_action( 'init', function () {
	if ( get_option( 'bismika_meta_rewrite' ) !== BISMIKA_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'bismika_meta_rewrite', BISMIKA_VERSION, false );
	}
}, 99 );

/* --------------------------------------------------------------- View counts */

/** Format 1234 as 1.2K, 1500000 as 1.5M. */
function bismika_format_count( $n ) {
	$n = (int) $n;
	if ( $n >= 999950 ) {
		return rtrim( rtrim( number_format( $n / 1000000, 1 ), '0' ), '.' ) . 'M';
	}
	if ( $n >= 1000 ) {
		return rtrim( rtrim( number_format( $n / 1000, 1 ), '0' ), '.' ) . 'K';
	}
	return number_format_i18n( $n );
}

/** A visitor that identifies itself as a crawler, fetcher or script. */
function bismika_is_bot_request() {
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- matched, never printed.
	if ( '' === $ua ) {
		return true;
	}
	return (bool) preg_match( '/bot|crawl|spider|slurp|fetch|scan|monitor|preview|facebookexternalhit|embedly|curl|wget|python|java\/|go-http|headless|lighthouse|pingdom|uptime|archive|httpclient|okhttp|axios|node-fetch/i', $ua );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'bismika/v1', '/views/(?P<id>\d+)', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'args'                => array( 'id' => array( 'sanitize_callback' => 'absint' ) ),
		'callback'            => static function ( WP_REST_Request $req ) {
			$id   = (int) $req['id'];
			$post = get_post( $id );
			$none = new WP_REST_Response( null, 204 );
			if ( ! $post || 'post' !== $post->post_type || 'publish' !== $post->post_status || post_password_required( $post ) ) {
				return $none;
			}
			if ( bismika_is_bot_request() || current_user_can( 'edit_post', $id ) ) {
				return $none;
			}
			/* One count per visitor per article per six hours. The key is a hash; nothing about the visitor is stored. */
			$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$ua  = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$key = 'bm_v_' . md5( $id . '|' . $ip . '|' . $ua . '|' . wp_salt() );
			if ( get_transient( $key ) ) {
				return $none;
			}
			set_transient( $key, 1, 6 * HOUR_IN_SECONDS );
			global $wpdb;
			$has = metadata_exists( 'post', $id, 'post_views_count' );
			if ( $has ) {
				$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->postmeta} SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = 'post_views_count'", $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				wp_cache_delete( $id, 'post_meta' );
			} else {
				add_post_meta( $id, 'post_views_count', 1, true );
			}
			return $none;
		},
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	wp_enqueue_script( 'bismika-views', BISMIKA_URI . '/assets/js/views.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'bismika-views', 'bismikaViews', array(
		'url' => esc_url_raw( rest_url( 'bismika/v1/views/' . get_queried_object_id() ) ),
	) );
} );

/* -------------------------------------------------------------- References */

/**
 * 3.0.406: the references line takes its number from the notes the page in
 * fact shows, once the article is built, and links to them. Counted from
 * the stored text it took the [cite] box for a reference ("1 reference" on
 * 37 articles with none), missed notes written by hand, and pointed at an
 * address no page had. An article without notes shows no such line.
 *
 * @param string $html The article's <main>, header and text.
 */
function bismika_references_line( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, 'bismika-metafacts' ) ) {
		return $html;
	}
	$n = 0;
	if ( preg_match_all( '~<ol\b[^>]*\bbismika-notes__list\b[^>]*>(.*?)</ol>~s', $html, $lists ) ) {
		foreach ( $lists[1] as $list ) {
			$n += preg_match_all( '~<li\b~', $list );
		}
	}
	$line = $n ? bismika_references_link( $n ) : '';
	$html = str_replace( '<!--bm-refs--><!--/bm-refs-->', $line, $html );
	if ( $n && false === strpos( $html, 'id="footnotes"' ) ) {
		$html = preg_replace( '~<(section|ol)(?=[^>]*\bclass="[^"]*\bbismika-notes)(?![^>]*\bid=)~', '<$1 id="footnotes"', $html, 1 ) ?? $html;
	}
	return str_replace( '<div class="bismika-metafacts"></div>', '', $html );
}
add_filter( 'render_block_core/group', static function ( $html, $block ) {
	return false !== strpos( (string) ( $block['attrs']['className'] ?? '' ), 'bismika-main bismika-article' ) ? bismika_references_line( $html ) : $html;
}, 20, 2 );

/** "26 references", linked to the notes. */
function bismika_references_link( $n ) {
	/* translators: %s: number of references */
	return '<a class="bismika-fact bismika-fact--refs" href="#footnotes"><b>' . esc_html( number_format_i18n( $n ) ) . '</b> ' . esc_html( _n( 'reference', 'references', $n, 'bismika' ) ) . '<span class="bismika-fact__arrow" aria-hidden="true">&darr;</span></a>';
}

/* ---------------------------------------------------------- Header rendering */

function bismika_meta_updated() {
	$post = get_post();
	if ( ! $post || (int) get_the_modified_time( 'U', $post ) - (int) get_the_time( 'U', $post ) <= DAY_IN_SECONDS ) {
		return '';
	}
	return '<div class="wp-block-group bismika-metabar__cell"><p class="bismika-metabar__label">' . esc_html__( 'Updated', 'bismika' ) . '</p>'
		. '<p class="bismika-metabar__value"><time datetime="' . esc_attr( get_the_modified_date( 'c', $post ) ) . '">' . esc_html( get_the_modified_date( '', $post ) ) . '</time></p></div>';
}

/**
 * The facts line under the metadata bar (3.0.93): the level with a
 * three-step meter, the number of references (a link to the notes), the
 * views once they pass the threshold, and the video reply. Set in the
 * metadata bar's small capitals, joined by gold diamonds, so it reads as
 * the bar's last line.
 */
function bismika_meta_facts() {
	$post = get_post();
	if ( ! $post ) {
		return '';
	}
	$out   = array();
	$level = get_the_terms( $post, 'difficulty_level' );
	if ( $level && ! is_wp_error( $level ) ) {
		$t    = reset( $level );
		$step = array( 'introductory' => 1, 'intermediate' => 2, 'technical' => 3 );
		$n    = $step[ $t->slug ] ?? 0;
		$out[] = '<a class="bismika-fact bismika-fact--level" href="' . esc_url( get_term_link( $t ) ) . '" title="' . esc_attr__( 'More articles at this level', 'bismika' ) . '">'
			. ( $n ? '<span class="bismika-fact__meter is-' . $n . '" aria-hidden="true"><i></i><i></i><i></i></span>' : '' )
			. '<span class="screen-reader-text">' . esc_html__( 'Level:', 'bismika' ) . ' </span>' . esc_html( $t->name ) . '</a>';
	}
	/* Filled in, or taken out, by bismika_references_line() once the notes are known. */
	$out[] = '<!--bm-refs--><!--/bm-refs-->';
	$views = (int) get_post_meta( $post->ID, 'post_views_count', true );
	if ( $views >= BISMIKA_VIEWS_MIN ) {
		$out[] = '<span class="bismika-fact bismika-fact--views"><b>' . esc_html( bismika_format_count( $views ) ) . '</b> ' . esc_html( _n( 'view', 'views', $views, 'bismika' ) ) . '</span>';
	}
	$video = (string) get_post_meta( $post->ID, 'video_reply_url', true );
	if ( '' !== $video ) {
		$out[] = '<a class="bismika-fact bismika-fact--video" href="' . esc_url( $video ) . '" rel="noopener"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="currentColor" opacity=".18"/><path d="m10 8 6 4-6 4z" fill="currentColor"/></svg>' . esc_html__( 'Video reply', 'bismika' ) . '</a>';
	}
	return $out ? '<div class="bismika-metafacts">' . implode( '', $out ) . '</div>' : '';
}

function bismika_meta_pills() {
	$post = get_post();
	if ( ! $post ) {
		return '';
	}
	$out = '';
	foreach ( array( 'scripture_verse' => __( 'Verses', 'bismika' ), 'critic_addressed' => __( 'Responds to', 'bismika' ) ) as $tax => $label ) {
		$terms = get_the_terms( $post, $tax );
		if ( ! $terms || is_wp_error( $terms ) ) {
			continue;
		}
		$pills = '';
		foreach ( $terms as $t ) {
			$pills .= '<a class="bismika-pill-soft" href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
		}
		$out .= '<div class="bismika-metapills"><span class="bismika-metapills__label">' . esc_html( $label ) . '</span>' . $pills . '</div>';
	}
	return $out;
}

add_shortcode( 'bismika_meta', static function ( $atts ) {
	$part = shortcode_atts( array( 'part' => '' ), $atts )['part'];
	switch ( $part ) {
		case 'updated':
			return bismika_meta_updated();
		case 'facts':
			return bismika_meta_facts();
		case 'pills':
			return bismika_meta_pills();
	}
	return '';
} );
