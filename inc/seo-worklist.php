<?php
/**
 * Search worklist: curated subject navigation using actual published permalinks.
 *
 * @package Bismika_Allahuma
 */
defined( 'ABSPATH' ) || exit;

/** Only the named public, listed article may become a curated link. */
function bismika_seo_link_target( $slug ) {
	$post = get_page_by_path( $slug, OBJECT, 'post' );
	if ( ! $post || 'publish' !== $post->post_status || '' !== $post->post_password ) {
		return null;
	}
	if ( function_exists( 'bismika_is_unlisted' ) && bismika_is_unlisted( $post->ID ) ) {
		return null;
	}
	$robots = get_post_meta( $post->ID, 'rank_math_robots', true );
	if ( in_array( 'noindex', (array) $robots, true ) ) {
		return null;
	}
	return $post;
}

/** The editorially selected Muhammad subject pages (not every tagged post). */
function bismika_seo_muhammad_topics() {
	return array(
		'life-of-muhammad',
		'death-of-muhammad',
		'before-prophethood',
		'mariyah-al-qibtiyyah',
		'jewish-acceptance-of-muhammad',
		'hans-kung-on-muhammad',
		'ali-sina-understanding-muhammad',
		'al-zutt-riding-allegation',
	);
}

add_shortcode( 'bismika_seo_hub_links', static function () {
	if ( ! is_category( 'muhammad' ) || is_paged() ) {
		return '';
	}
	$items = array();
	foreach ( bismika_seo_muhammad_topics() as $slug ) {
		$post = bismika_seo_link_target( $slug );
		if ( $post ) {
			$items[] = '<li><a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></li>';
		}
	}
	if ( ! $items ) {
		return '';
	}
	return '<nav class="bismika-seo-hub" aria-label="' . esc_attr__( 'Featured articles on Muhammad', 'bismika' ) . '"><h2>' . esc_html__( 'The life of Muhammad and responses to allegations', 'bismika' ) . '</h2><ul class="wp-block-list">' . implode( '', $items ) . '</ul></nav>';
} );

add_shortcode( 'bismika_seo_related_links', static function () {
	if ( ! is_singular( 'post' ) || is_preview() ) {
		return '';
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post || ! bismika_seo_link_target( $post->post_name ) ) {
		return '';
	}
	$items = array();
	$slug = $post->post_name;
	if ( in_array( $slug, bismika_seo_muhammad_topics(), true ) ) {
		$term = get_term_by( 'slug', 'muhammad', 'category' );
		$url = $term ? get_term_link( $term ) : null;
		if ( $url && ! is_wp_error( $url ) ) {
			$items[] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Muhammad: subject index', 'bismika' ) . '</a>';
		}
	}
	$groups = array(
		array( 'life-of-muhammad', 'death-of-muhammad', 'before-prophethood' ),
		array( 'black-stone-kaaba', 'five-pillars-of-islam' ),
		array( 'story-of-creation', 'quran-abraham-and-the-idols' ),
		array( 'epimenides-paradox', 'epimenides-paradox-revisited' ),
	);
	foreach ( $groups as $group ) {
		if ( ! in_array( $slug, $group, true ) ) {
			continue;
		}
		foreach ( $group as $other ) {
			if ( $slug === $other ) {
				continue;
			}
			$related = bismika_seo_link_target( $other );
			if ( $related && (int) $related->ID !== (int) $post->ID ) {
				$items[] = '<a href="' . esc_url( get_permalink( $related ) ) . '">' . esc_html( get_the_title( $related ) ) . '</a>';
			}
		}
	}
	if ( ! $items ) {
		return '';
	}
	return '<p class="bismika-seo-related"><strong>' . esc_html__( 'Related reading:', 'bismika' ) . '</strong> ' . implode( ' &middot; ', array_unique( $items ) ) . '</p>';
} );
