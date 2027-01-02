<?php
/**
 * inc/seo-defaults.php: the theme's search defaults, after Google's Search
 * Engine Optimization Starter Guide.
 *
 * Rank Math decides wherever it has a value. A title or description filled
 * in on the article (or term) is never touched. The defaults below apply
 * only where Rank Math offers nothing or has nothing filled in yet:
 *
 *   - a page title brief enough for the results page (60 characters),
 *     cut at the colon or at a word, with the site name kept;
 *   - a description of 155 characters or fewer, unique to the page, taken
 *     from the excerpt or the first paragraph, on every page that has none;
 *   - alt text on every content picture that lacks it;
 *   - robots.txt keeps search-result pages out of the crawl.
 *
 * @package Bismika_Allahuma
 * @since   3.0.317
 */

defined( 'ABSPATH' ) || exit;

/** The longest page title shown whole on a results page. */
const BISMIKA_SEO_TITLE_MAX = 60;
/** The longest description shown whole on a results page. */
const BISMIKA_SEO_DESC_MAX = 155;

/** Text cut at a word, with an ellipsis, to at most $max characters. */
function bismika_seo_cut( $text, $max, $ellipsis = '…' ) {
	$text = trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut   = mb_substr( $text, 0, $max - mb_strlen( $ellipsis ) );
	$space = mb_strrpos( $cut, ' ' );
	if ( false !== $space && $space > $max * 0.5 ) {
		$cut = mb_substr( $cut, 0, $space );
	}
	return rtrim( $cut, " \t,;:-–—·" ) . $ellipsis;
}

/** What Rank Math holds for this singular post, or '' (also '' when Rank Math is off). */
function bismika_seo_post_meta( $post_id, $key ) {
	return trim( (string) get_post_meta( (int) $post_id, $key, true ) );
}

/** The first paragraph of an article or page: the excerpt when one was written. */
function bismika_seo_post_summary( $post ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( '' !== trim( (string) $post->post_excerpt ) ) {
		return bismika_seo_cut( $post->post_excerpt, BISMIKA_SEO_DESC_MAX );
	}
	$html = strip_shortcodes( (string) $post->post_content );
	$html = preg_replace( '~<(sup|figure|table|style|script|nav)\b.*?</\1>~is', ' ', $html );
	$html = preg_replace( '~<h[1-6]\b.*?</h[1-6]>~is', ' ', (string) $html );
	if ( preg_match_all( '~<p\b[^>]*>(.*?)</p>~is', (string) $html, $m ) ) {
		foreach ( $m[1] as $p ) {
			$t = trim( wp_strip_all_tags( $p ) );
			if ( mb_strlen( $t ) >= 60 ) {
				return bismika_seo_cut( $t, BISMIKA_SEO_DESC_MAX );
			}
		}
	}
	return bismika_seo_cut( $html, BISMIKA_SEO_DESC_MAX );
}

/** The description for the page being shown, or '' when there is nothing to say. */
function bismika_seo_page_description() {
	if ( is_singular() ) {
		$own = bismika_seo_post_summary( get_queried_object() );
		if ( '' === $own && is_page() ) {
			/* 3.0.406: these pages are a shortcode alone, with no paragraph to take a summary from. */
			$lists = array(
				'whats-new'    => __( 'The newest and most recently revised articles on Bismika Allahuma, each with the date it was published or updated.', 'bismika' ),
				'contributors' => __( 'The writers published on Bismika Allahuma, with the number of articles by each and a link to every one of them.', 'bismika' ),
				'sitemap'      => __( 'The articles, pages and subjects of Bismika Allahuma on one page, for readers who want to browse the whole archive.', 'bismika' ),
			);
			$own = $lists[ (string) get_post_field( 'post_name', get_queried_object_id() ) ] ?? '';
		}
		return $own;
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && ! empty( $term->description ) ) {
			return bismika_seo_cut( $term->description, BISMIKA_SEO_DESC_MAX );
		}
		return $term ? bismika_seo_cut( sprintf( /* translators: 1: term, 2: site */ __( 'Articles on %1$s from %2$s.', 'bismika' ), $term->name, get_bloginfo( 'name' ) ), BISMIKA_SEO_DESC_MAX ) : '';
	}
	if ( is_post_type_archive() ) {
		$obj = get_queried_object();
		$d   = get_the_archive_description();
		return $d ? bismika_seo_cut( $d, BISMIKA_SEO_DESC_MAX ) : ( $obj && ! empty( $obj->label ) ? bismika_seo_cut( sprintf( __( '%1$s on %2$s.', 'bismika' ), $obj->label, get_bloginfo( 'name' ) ), BISMIKA_SEO_DESC_MAX ) : '' );
	}
	if ( is_author() ) {
		$a = get_queried_object();
		return $a ? bismika_seo_cut( $a->description ?: sprintf( __( 'Articles by %1$s on %2$s.', 'bismika' ), $a->display_name, get_bloginfo( 'name' ) ), BISMIKA_SEO_DESC_MAX ) : '';
	}
	if ( is_front_page() || is_home() ) {
		return bismika_seo_cut( get_bloginfo( 'description' ), BISMIKA_SEO_DESC_MAX );
	}
	return '';
}

/** Whether Rank Math holds a value for the page's own title or description. */
function bismika_seo_rm_has( $field ) {
	$key = 'title' === $field ? 'rank_math_title' : 'rank_math_description';
	if ( is_singular() ) {
		return '' !== bismika_seo_post_meta( get_queried_object_id(), $key );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return '' !== trim( (string) get_term_meta( get_queried_object_id(), $key, true ) );
	}
	return true; // The home page and other archives: what Rank Math prints stands.
}

/**
 * A title cut to the length of a results line. The part after a colon is
 * the subtitle and goes first; a title still too long is cut at a word.
 * $suffix is the separator and site name, kept whole.
 */
function bismika_seo_fit_title( $base, $suffix ) {
	$room = BISMIKA_SEO_TITLE_MAX - mb_strlen( $suffix );
	$base = trim( (string) $base );
	if ( mb_strlen( $base ) <= $room ) {
		return $base . $suffix;
	}
	$pos = mb_strpos( $base, ':' );
	if ( false !== $pos && $pos > 8 && $pos <= $room ) {
		return rtrim( mb_substr( $base, 0, $pos ), " ,;" ) . $suffix;
	}
	return bismika_seo_cut( $base, $room ) . $suffix;
}

/* With Rank Math: its title stands when filled; otherwise the brief form. */
add_filter( 'rank_math/frontend/title', static function ( $title ) {
	if ( ! is_singular() && ! is_category() && ! is_tag() && ! is_tax() ) {
		return $title;
	}
	if ( bismika_seo_rm_has( 'title' ) || mb_strlen( (string) $title ) <= BISMIKA_SEO_TITLE_MAX ) {
		return $title;
	}
	$site = get_bloginfo( 'name' );
	if ( preg_match( '/^(.*?)(\s+\S{1,3}\s+' . preg_quote( $site, '/' ) . ')$/u', (string) $title, $m ) ) {
		return bismika_seo_fit_title( $m[1], $m[2] );
	}
	return bismika_seo_cut( $title, BISMIKA_SEO_TITLE_MAX );
}, 20 );

/* Without an SEO plugin: the same brief form through WordPress. */
add_filter( 'document_title_parts', static function ( $parts ) {
	if ( bismika_seo_plugin_prints() || ! is_singular() || empty( $parts['title'] ) ) {
		return $parts;
	}
	$sep = apply_filters( 'document_title_separator', '-' );
	$suf = ! empty( $parts['site'] ) ? ' ' . $sep . ' ' . $parts['site'] : '';
	$full = bismika_seo_fit_title( $parts['title'], $suf );
	$parts['title'] = '' === $suf ? $full : mb_substr( $full, 0, mb_strlen( $full ) - mb_strlen( $suf ) );
	return $parts;
}, 20 );

/* With Rank Math: its description stands when filled; otherwise the page's own summary. */
add_filter( 'rank_math/frontend/description', static function ( $desc ) {
	if ( bismika_seo_rm_has( 'description' ) ) {
		return $desc;
	}
	$own = bismika_seo_page_description();
	return '' !== $own ? $own : $desc;
}, 20 );

/* A page with no title and no alt on its pictures: alt text from the picture's own record. */
function bismika_seo_alt_for( $id, $src = '' ) {
	$alt = trim( (string) get_post_meta( (int) $id, '_wp_attachment_image_alt', true ) );
	if ( '' !== $alt ) {
		return $alt;
	}
	$att = $id ? get_post( (int) $id ) : null;
	if ( $att ) {
		foreach ( array( $att->post_excerpt, $att->post_title ) as $t ) {
			$t = trim( wp_strip_all_tags( (string) $t ) );
			if ( '' !== $t && ! preg_match( '/^(img|image|pic|photo|dsc|screenshot)[\s_-]*\d*$/i', $t ) ) {
				return bismika_seo_cut( $t, 120, '' );
			}
		}
	}
	$file = $src ? pathinfo( (string) wp_parse_url( $src, PHP_URL_PATH ), PATHINFO_FILENAME ) : '';
	$file = trim( (string) preg_replace( '/[-_]+/', ' ', preg_replace( '/-\d+x\d+$/', '', $file ) ) );
	if ( '' !== $file && ! preg_match( '/^\d*$/', $file ) ) {
		return bismika_seo_cut( ucfirst( $file ), 120, '' );
	}
	return bismika_seo_cut( get_the_title(), 120, '' );
}

add_filter( 'the_content', static function ( $content ) {
	if ( ! is_singular() || ! in_the_loop() || false === stripos( $content, '<img' ) ) {
		return $content;
	}
	return preg_replace_callback( '~<img\b[^>]*>~i', static function ( $m ) {
		$tag = $m[0];
		if ( preg_match( '/\balt="[^"]+"/i', $tag ) || preg_match( '/\b(role="(presentation|none)"|aria-hidden="true")/i', $tag ) ) {
			return $tag;
		}
		if ( false !== strpos( $tag, '/assets/images/' ) ) { // The theme's own marks are decoration.
			return $tag;
		}
		$id  = preg_match( '/wp-image-(\d+)/', $tag, $i ) ? (int) $i[1] : 0;
		$src = preg_match( '/\bsrc="([^"]*)"/i', $tag, $s ) ? $s[1] : '';
		$alt = esc_attr( bismika_seo_alt_for( $id, $src ) );
		if ( '' === $alt ) {
			return $tag;
		}
		if ( preg_match( '/\balt=""/i', $tag ) ) {
			return preg_replace( '/\balt=""/i', 'alt="' . $alt . '"', $tag, 1 );
		}
		return preg_replace( '/<img\b/i', '<img alt="' . $alt . '"', $tag, 1 );
	}, $content );
}, 30 );

add_filter( 'wp_get_attachment_image_attributes', static function ( $attr, $attachment ) {
	if ( isset( $attr['alt'] ) && '' !== trim( $attr['alt'] ) ) {
		return $attr;
	}
	if ( ! empty( $attr['role'] ) || ! empty( $attr['aria-hidden'] ) ) {
		return $attr;
	}
	$attr['alt'] = bismika_seo_alt_for( $attachment ? $attachment->ID : 0, $attr['src'] ?? '' );
	return $attr;
}, 20, 2 );

/* robots.txt: search-result pages are not worth a crawl (Google: avoid search-like pages being crawled). */
add_filter( 'robots_txt', static function ( $output, $public ) {
	if ( ! $public || false !== strpos( $output, '# Search results' ) ) {
		return $output;
	}
	$base = function_exists( 'bismika_search_base' ) ? bismika_search_base() : 'search';
	return $output . "\n# Search results\nDisallow: /" . $base . "/\nDisallow: /*?s=\nDisallow: /*&s=\n";
}, 20, 2 );

/*
 * One <title>. Rank Math prints the page title in its own block; WordPress
 * core prints a second one at priority 1 of wp_head. With Rank Math
 * printing, core's is taken off (Google: one unique title per page).
 * 3.0.406: on a block template core swaps its function for
 * _block_template_render_title_tag(), so every page still had two.
 */
add_action( 'wp_head', static function () {
	if ( function_exists( 'bismika_rank_math_prints' ) && bismika_rank_math_prints() ) {
		remove_action( 'wp_head', '_wp_render_title_tag', 1 );
		remove_action( 'wp_head', '_block_template_render_title_tag', 1 );
	}
}, 0 );
