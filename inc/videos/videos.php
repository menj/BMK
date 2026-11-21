<?php
/**
 * inc/videos/videos.php: the Videos section (3.0.1).
 *
 * Videos are their own content type, kept apart from the articles, with a
 * hub at /videos/, a page for each topic at /videos/topic/{subject}/ and a
 * page for each video. An editor makes a video by pasting its link or its
 * embed code; nothing is fetched on a schedule.
 *
 * Supported sources: YouTube (Shorts included), Vimeo, Dailymotion,
 * Facebook, TikTok, Rumble, the Internet Archive, Odysee and BitChute, plus
 * any video file in the Media Library. Pasted embed code is never stored:
 * only the address inside it is kept, checked against the list of hosts
 * above, and the theme builds its own player from that address. A site
 * that was once infected through pasted code keeps no pasted HTML.
 *
 * The player loads nothing from the video host until the reader presses
 * Play (a poster image stands in), and YouTube plays from its
 * privacy-enhanced address. This keeps a page of twenty videos as light as
 * a page of twenty pictures.
 *
 * Files:
 *   inc/videos/videos.php  content type, sources, player, cards, schema
 *   inc/videos/admin.php   the Video box in the editor, list columns
 *   patterns/video-*.php   hub, theatre, rails, home row
 *   assets/css/videos.css  hub, rails, theatre and player
 *   assets/js/videos.js    the player and the rail arrows
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_VIDEO = 'bismika_video';

require __DIR__ . '/admin.php';

/** Address segment of the section, from Theme Options. */
function bismika_videos_base() {
	$slug = sanitize_title( (string) bismika_opt( 'bismika_videos_slug' ) );
	return '' !== $slug ? $slug : 'videos';
}

/** Whether the Videos section is switched on. */
function bismika_videos_on() {
	return (bool) bismika_opt( 'bismika_videos_on' );
}

add_action( 'init', 'bismika_videos_register', 5 );
function bismika_videos_register() {
	if ( ! bismika_videos_on() ) {
		return;
	}
	$base = bismika_videos_base();
	register_post_type(
		BISMIKA_VIDEO,
		array(
			'labels'        => array(
				'name'               => __( 'Videos', 'bismika' ),
				'singular_name'      => __( 'Video', 'bismika' ),
				'menu_name'          => __( 'Videos', 'bismika' ),
				'add_new'            => __( 'Add Video', 'bismika' ),
				'add_new_item'       => __( 'Add a video', 'bismika' ),
				'edit_item'          => __( 'Edit video', 'bismika' ),
				'new_item'           => __( 'New video', 'bismika' ),
				'view_item'          => __( 'View video', 'bismika' ),
				'view_items'         => __( 'View videos', 'bismika' ),
				'search_items'       => __( 'Search videos', 'bismika' ),
				'not_found'          => __( 'No videos yet.', 'bismika' ),
				'not_found_in_trash' => __( 'No videos in the bin.', 'bismika' ),
				'all_items'          => __( 'All Videos', 'bismika' ),
				'archives'           => __( 'Videos', 'bismika' ),
				'featured_image'     => __( 'Poster image', 'bismika' ),
				'set_featured_image' => __( 'Set poster image', 'bismika' ),
				'item_published'     => __( 'Video published.', 'bismika' ),
				'item_updated'       => __( 'Video updated.', 'bismika' ),
			),
			'description'   => (string) bismika_opt( 'bismika_videos_intro' ),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_position' => 6,
			'menu_icon'     => 'dashicons-video-alt3',
			'has_archive'   => $base,
			'rewrite'       => array( 'slug' => $base, 'with_front' => false ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'comments', 'revisions', 'custom-fields' ),
			'taxonomies'    => array( 'category', 'post_tag' ),
		)
	);

	$meta = array(
		'_bismika_video_url'     => 'string',  // The address the editor pasted, cleaned.
		'_bismika_video_length'  => 'string',  // Running time, as 12:34 or 1:02:03.
		'_bismika_video_article' => 'integer', // The article this video belongs with.
		'_bismika_video_lead'    => 'boolean', // Lead the hub.
	);
	foreach ( $meta as $key => $type ) {
		register_post_meta(
			BISMIKA_VIDEO,
			$key,
			array(
				'type'          => $type,
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	/* Topic pages: /videos/topic/{category}/ */
	add_rewrite_rule( '^' . $base . '/topic/([^/]+)/page/([0-9]+)/?$', 'index.php?post_type=' . BISMIKA_VIDEO . '&category_name=$matches[1]&paged=$matches[2]', 'top' );
	add_rewrite_rule( '^' . $base . '/topic/([^/]+)/?$', 'index.php?post_type=' . BISMIKA_VIDEO . '&category_name=$matches[1]', 'top' );

	/* A changed address segment, or the first run: rebuild the rules once. */
	if ( get_option( 'bismika_videos_rules' ) !== $base ) {
		update_option( 'bismika_videos_rules', $base, true );
		flush_rewrite_rules( false );
	}
}

add_action( 'after_switch_theme', static function () {
	delete_option( 'bismika_videos_rules' );
} );

/* Topic pages and the hub list videos only; subject pages keep listing articles only. */
add_action( 'pre_get_posts', static function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! bismika_videos_on() ) {
		return;
	}
	if ( $q->is_post_type_archive( BISMIKA_VIDEO ) ) {
		$q->set( 'posts_per_page', max( 6, min( 48, (int) bismika_opt( 'bismika_videos_per_page' ) ) ) );
		$q->set( 'ignore_sticky_posts', true );
		$q->set( 'meta_query', array( array( 'key' => '_bismika_video_gone', 'compare' => 'NOT EXISTS' ) ) );
	}
} );

/* ------------------------------------------------------------------ */
/* Sources                                                             */
/* ------------------------------------------------------------------ */

/**
 * Hosts a player may come from. Filterable: bismika_video_hosts.
 *
 * @return string[]
 */
function bismika_video_hosts() {
	return (array) apply_filters(
		'bismika_video_hosts',
		array( 'youtube.com', 'youtube-nocookie.com', 'youtu.be', 'vimeo.com', 'dailymotion.com', 'dai.ly', 'facebook.com', 'fb.watch', 'tiktok.com', 'rumble.com', 'archive.org', 'odysee.com', 'bitchute.com' )
	);
}

/** Whether an address belongs to one of the allowed hosts. */
function bismika_video_host_ok( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	if ( '' === $host ) {
		return false;
	}
	foreach ( bismika_video_hosts() as $ok ) {
		if ( $host === $ok || substr( $host, -strlen( '.' . $ok ) ) === '.' . $ok ) {
			return true;
		}
	}
	return false;
}

/**
 * Read what an editor pasted: a link, or embed code with an iframe.
 *
 * Returns the source, or null when nothing usable is found:
 *   provider  YouTube, Vimeo, …, or File
 *   id        the host's identifier, where it has one
 *   url       the address to link to (watch page)
 *   embed     the player address (iframe src, or the file for File)
 *   thumb     a poster image from the host, where one can be worked out
 *   format    landscape or portrait (Shorts, TikTok)
 *
 * @param string $input Pasted text.
 * @return array|null
 */
function bismika_video_parse( $input ) {
	$input = trim( (string) $input );
	if ( '' === $input ) {
		return null;
	}
	if ( preg_match( '~<iframe\b[^>]*\bsrc\s*=\s*["\']([^"\']+)~i', $input, $m ) ) {
		$input = html_entity_decode( $m[1], ENT_QUOTES );
	} elseif ( preg_match( '~<(?:video|source)\b[^>]*\bsrc\s*=\s*["\']([^"\']+)~i', $input, $m ) ) {
		$input = html_entity_decode( $m[1], ENT_QUOTES );
	} elseif ( preg_match( '~https?://\S+~i', $input, $m ) ) {
		$input = $m[0];
	}
	if ( 0 === strpos( $input, '//' ) ) {
		$input = 'https:' . $input;
	}
	$url = esc_url_raw( $input, array( 'https', 'http' ) );
	if ( '' === $url ) {
		return null;
	}

	/* A file in this site's Media Library, or any file on this site. */
	$home = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( preg_match( '~\.(mp4|m4v|webm|ogv|mov)(\?|$)~i', $url ) && wp_parse_url( $url, PHP_URL_HOST ) === $home ) {
		return array( 'provider' => 'File', 'id' => '', 'url' => $url, 'embed' => $url, 'thumb' => '', 'format' => 'landscape' );
	}
	if ( ! bismika_video_host_ok( $url ) ) {
		return null;
	}

	if ( preg_match( '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|v/|shorts/|live/)|youtu\.be/)([\w-]{11})~i', $url, $m ) ) {
		$short = (bool) preg_match( '~/shorts/~i', $url );
		return array(
			'provider' => 'YouTube',
			'id'       => $m[1],
			'url'      => 'https://www.youtube.com/' . ( $short ? 'shorts/' : 'watch?v=' ) . $m[1],
			'embed'    => 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0&modestbranding=1&playsinline=1',
			'thumb'    => 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg',
			'format'   => $short ? 'portrait' : 'landscape',
		);
	}
	if ( preg_match( '~vimeo\.com/(?:video/|channels/[^/]+/|groups/[^/]+/videos/|showcase/\d+/video/)?(\d{5,})~i', $url, $m ) ) {
		return array( 'provider' => 'Vimeo', 'id' => $m[1], 'url' => 'https://vimeo.com/' . $m[1], 'embed' => 'https://player.vimeo.com/video/' . $m[1] . '?dnt=1', 'thumb' => '', 'format' => 'landscape' );
	}
	if ( preg_match( '~(?:dailymotion\.com/(?:embed/)?video/|dai\.ly/)([a-z0-9]+)~i', $url, $m ) ) {
		return array( 'provider' => 'Dailymotion', 'id' => $m[1], 'url' => 'https://www.dailymotion.com/video/' . $m[1], 'embed' => 'https://www.dailymotion.com/embed/video/' . $m[1], 'thumb' => 'https://www.dailymotion.com/thumbnail/video/' . $m[1], 'format' => 'landscape' );
	}
	if ( preg_match( '~tiktok\.com/(?:@[\w.-]+/video/|embed/(?:v2/)?)(\d{8,})~i', $url, $m ) ) {
		return array( 'provider' => 'TikTok', 'id' => $m[1], 'url' => $url, 'embed' => 'https://www.tiktok.com/embed/v2/' . $m[1], 'thumb' => '', 'format' => 'portrait' );
	}
	if ( preg_match( '~archive\.org/(?:details|embed)/([^/?#]+)~i', $url, $m ) ) {
		return array( 'provider' => 'Internet Archive', 'id' => $m[1], 'url' => 'https://archive.org/details/' . $m[1], 'embed' => 'https://archive.org/embed/' . $m[1], 'thumb' => 'https://archive.org/services/img/' . $m[1], 'format' => 'landscape' );
	}
	if ( preg_match( '~(?:facebook\.com|fb\.watch)~i', $url ) ) {
		if ( preg_match( '~facebook\.com/plugins/video\.php\?[^#]*href=([^&#]+)~i', $url, $m ) ) {
			$url = esc_url_raw( rawurldecode( $m[1] ) );
		}
		return array( 'provider' => 'Facebook', 'id' => '', 'url' => $url, 'embed' => 'https://www.facebook.com/plugins/video.php?show_text=false&href=' . rawurlencode( $url ), 'thumb' => '', 'format' => preg_match( '~/reel/~i', $url ) ? 'portrait' : 'landscape' );
	}
	if ( preg_match( '~rumble\.com/embed/([\w]+)~i', $url, $m ) ) {
		return array( 'provider' => 'Rumble', 'id' => $m[1], 'url' => $url, 'embed' => 'https://rumble.com/embed/' . $m[1] . '/', 'thumb' => '', 'format' => 'landscape' );
	}
	if ( preg_match( '~odysee\.com/\$/embed/~i', $url ) || preg_match( '~bitchute\.com/embed/~i', $url ) ) {
		return array( 'provider' => false !== stripos( $url, 'odysee' ) ? 'Odysee' : 'BitChute', 'id' => '', 'url' => $url, 'embed' => $url, 'thumb' => '', 'format' => 'landscape' );
	}

	/* A watch page whose player address only the host knows (Rumble, Odysee, BitChute): ask its oEmbed. */
	$data = bismika_video_oembed( $url );
	if ( $data && ! empty( $data['html'] ) && preg_match( '~<iframe\b[^>]*\bsrc\s*=\s*["\']([^"\']+)~i', $data['html'], $m ) ) {
		$src = esc_url_raw( html_entity_decode( $m[1], ENT_QUOTES ) );
		if ( $src && bismika_video_host_ok( $src ) ) {
			return array( 'provider' => (string) ( $data['provider_name'] ?? '' ), 'id' => '', 'url' => $url, 'embed' => $src, 'thumb' => (string) ( $data['thumbnail_url'] ?? '' ), 'format' => ( (int) ( $data['height'] ?? 0 ) > (int) ( $data['width'] ?? 1 ) ) ? 'portrait' : 'landscape' );
		}
	}
	return null;
}

/**
 * The host's oEmbed answer for a watch page (title, author, poster), or null.
 * Asked once when the video is saved, never while a page is being served.
 */
function bismika_video_oembed( $url ) {
	if ( ! function_exists( '_wp_oembed_get_object' ) ) {
		require_once ABSPATH . WPINC . '/class-wp-oembed.php';
	}
	$data = _wp_oembed_get_object()->get_data( $url, array( 'discover' => false ) );
	return is_object( $data ) ? (array) $data : null;
}

/**
 * The stored source of a video: what bismika_video_parse() found when it was
 * saved, plus the host's title and poster.
 *
 * @param int|WP_Post $post Video.
 * @return array|null
 */
function bismika_video_source( $post ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$src = get_post_meta( $post->ID, '_bismika_video', true );
	if ( is_array( $src ) && ! empty( $src['embed'] ) ) {
		return $src;
	}
	$parsed = bismika_video_parse( (string) get_post_meta( $post->ID, '_bismika_video_url', true ) );
	return $parsed ? $parsed : null;
}

/**
 * The first video pasted into a body of text, as a link for bismika_video_parse().
 * Reads embed blocks, iframes and bare links on their own line.
 */
function bismika_video_first_in( $content ) {
	$content = (string) $content;
	if ( preg_match_all( '~<!--\s*wp:embed\s+(\{.*?\})\s*/?-->~s', $content, $m ) ) {
		foreach ( $m[1] as $json ) {
			$attrs = json_decode( $json, true );
			if ( ! empty( $attrs['url'] ) && bismika_video_parse( $attrs['url'] ) ) {
				return $attrs['url'];
			}
		}
	}
	if ( preg_match_all( '~<iframe\b[^>]*\bsrc\s*=\s*["\']([^"\']+)~i', $content, $m ) ) {
		foreach ( $m[1] as $src ) {
			if ( bismika_video_parse( $src ) ) {
				return html_entity_decode( $src, ENT_QUOTES );
			}
		}
	}
	/* Old Flash players: <embed src> and <param name="movie">. */
	if ( preg_match_all( '~<(?:embed\b[^>]*\bsrc|param\b[^>]*name\s*=\s*["\']movie["\'][^>]*\bvalue)\s*=\s*["\']([^"\']+)~i', $content, $m ) ) {
		foreach ( $m[1] as $src ) {
			if ( bismika_video_parse( $src ) ) {
				return html_entity_decode( $src, ENT_QUOTES );
			}
		}
	}
	if ( preg_match_all( '~^\s*(https?://\S+)\s*$~mi', wp_strip_all_tags( $content ), $m ) ) {
		foreach ( $m[1] as $u ) {
			if ( bismika_video_parse( $u ) ) {
				return $u;
			}
		}
	}
	return '';
}

/** How many videos a body of text carries besides the lead (Part 2, Part 3…). */
function bismika_video_more_parts( $content ) {
	$n = preg_match_all( '~<!--\s*wp:embed\s+\{[^}]*"url":"[^"]*(?:youtu|vimeo|dailymotion|tiktok|rumble|archive\.org|facebook)~i', (string) $content );
	return max( 0, (int) $n - 1 );
}

/** Running time for display ("12:34"), or ''. */
function bismika_video_length( $post ) {
	$len = trim( (string) get_post_meta( get_post( $post )->ID, '_bismika_video_length', true ) );
	return preg_match( '/^(\d{1,2}:)?\d{1,2}:\d{2}$/', $len ) ? $len : '';
}

/** Running time as ISO 8601 (PT12M34S), for structured data. */
function bismika_video_iso_length( $post ) {
	$len = bismika_video_length( $post );
	if ( '' === $len ) {
		return '';
	}
	$p = array_map( 'intval', explode( ':', $len ) );
	if ( 2 === count( $p ) ) {
		array_unshift( $p, 0 );
	}
	return 'PT' . ( $p[0] ? $p[0] . 'H' : '' ) . ( $p[1] ? $p[1] . 'M' : '' ) . $p[2] . 'S';
}

/** Poster address: the poster image set on the video, else the host's. */
function bismika_video_poster( $post, $size = 'bismika-card' ) {
	$post = get_post( $post );
	if ( has_post_thumbnail( $post ) ) {
		$img = wp_get_attachment_image_url( get_post_thumbnail_id( $post ), $size );
		if ( $img ) {
			return $img;
		}
	}
	$src = bismika_video_source( $post );
	return $src && ! empty( $src['thumb'] ) ? $src['thumb'] : BISMIKA_URI . '/assets/images/placeholder.svg';
}

/* ------------------------------------------------------------------ */
/* Player and cards                                                    */
/* ------------------------------------------------------------------ */

/**
 * The player: a poster and a Play button that becomes the host's player.
 *
 * @param int|WP_Post $post Video.
 * @param array       $args eager (bool) loads the poster at once.
 * @return string
 */
function bismika_video_player( $post, array $args = array() ) {
	$post = get_post( $post );
	$src  = $post ? bismika_video_source( $post ) : null;
	if ( ! $src ) {
		return '';
	}
	$title  = wp_strip_all_tags( get_the_title( $post ) );
	$len    = bismika_video_length( $post );
	$poster = bismika_video_poster( $post, 'portrait' === $src['format'] ? 'bismika-card' : 'bismika-featured-large' );
	$file   = 'File' === $src['provider'];
	$embed  = $src['embed'];
	if ( ! $file ) {
		$embed = add_query_arg( 'autoplay', '1', $embed );
	}
	/* translators: %s: video title */
	$label = sprintf( __( 'Play: %s', 'bismika' ), $title );

	$out  = '<div class="bm-player bm-player--' . esc_attr( $src['format'] ) . '" data-bm-player data-kind="' . ( $file ? 'file' : 'frame' ) . '" data-src="' . esc_url( $embed ) . '" data-title="' . esc_attr( $title ) . '">';
	$out .= '<button class="bm-player__poster" type="button" aria-label="' . esc_attr( $label ) . '">';
	$out .= '<img src="' . esc_url( $poster ) . '" alt="" ' . ( empty( $args['eager'] ) ? 'loading="lazy" ' : 'fetchpriority="high" ' ) . 'decoding="async">';
	$out .= '<span class="bm-player__play" aria-hidden="true"><svg viewBox="0 0 24 24" width="28" height="28"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>';
	if ( $len ) {
		$out .= '<span class="bm-player__len">' . esc_html( $len ) . '</span>';
	}
	$out .= '</button>';
	if ( ! $file && $src['provider'] ) {
		/* translators: %s: site the video plays from, e.g. YouTube */
		$out .= '<p class="bm-player__host">' . esc_html( sprintf( __( 'Plays from %s', 'bismika' ), $src['provider'] ) ) . ' · <a href="' . esc_url( $src['url'] ) . '" rel="noopener" target="_blank">' . esc_html__( 'Open there', 'bismika' ) . '</a></p>';
	}
	return $out . '</div>';
}

/**
 * A video card for the rails and grids. The card opens the video's page.
 *
 * @param int|WP_Post $post    Video.
 * @param string      $variant landscape, portrait or list.
 * @return string
 */
function bismika_video_card( $post, $variant = 'landscape' ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$src   = bismika_video_source( $post );
	$len   = bismika_video_length( $post );
	$parts = bismika_video_more_parts( $post->post_content );
	$cat   = function_exists( 'bismika_primary_category' ) ? bismika_primary_category( $post->ID ) : null;
	$link  = get_permalink( $post );
	$title = get_the_title( $post );

	$data = '';
	if ( $src && bismika_opt( 'bismika_videos_lightbox' ) ) {
		$art  = (int) get_post_meta( $post->ID, '_bismika_video_article', true );
		$art  = ( $art && 'publish' === get_post_status( $art ) && ! is_singular( 'post' ) ) ? $art : 0;
		$data = ' data-bm-video data-src="' . esc_url( 'File' === $src['provider'] ? $src['embed'] : add_query_arg( 'autoplay', '1', $src['embed'] ) ) . '"'
			. ' data-kind="' . ( 'File' === $src['provider'] ? 'file' : 'frame' ) . '" data-format="' . esc_attr( $src['format'] ) . '"'
			. ' data-page="' . esc_url( $link ) . '"'
			. ( $art ? ' data-article="' . esc_url( get_permalink( $art ) ) . '"' : '' );
	}
	$out  = '<article class="bm-vcard bm-vcard--' . esc_attr( $variant ) . '"' . $data . '>';
	$out .= '<a class="bm-vcard__media" href="' . esc_url( $link ) . '" tabindex="-1" aria-hidden="true">';
	$out .= '<img src="' . esc_url( bismika_video_poster( $post ) ) . '" alt="" loading="lazy" decoding="async">';
	$out .= '<span class="bm-vcard__play"><svg viewBox="0 0 24 24" width="18" height="18"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>';
	if ( $len ) {
		$out .= '<span class="bm-vcard__len">' . esc_html( $len ) . '</span>';
	}
	if ( $parts ) {
		/* translators: %d: number of parts */
		$out .= '<span class="bm-vcard__parts">' . esc_html( sprintf( _n( '%d part', '%d parts', $parts + 1, 'bismika' ), $parts + 1 ) ) . '</span>';
	}
	$out .= '</a><div class="bm-vcard__body">';
	if ( $cat && 'list' !== $variant ) {
		$out .= '<p class="bm-vcard__topic">' . esc_html( $cat->name ) . '</p>';
	}
	$out .= '<h3 class="bm-vcard__title"><a href="' . esc_url( $link ) . '">' . esc_html( wp_strip_all_tags( $title ) ) . '</a></h3>';
	$out .= '<p class="bm-vcard__meta"><time datetime="' . esc_attr( get_the_date( 'c', $post ) ) . '">' . esc_html( get_the_date( '', $post ) ) . '</time>';
	if ( $src && $src['provider'] && 'File' !== $src['provider'] ) {
		$out .= ' · ' . esc_html( $src['provider'] );
	}
	$out .= '</p></div></article>';
	return $out;
}

/**
 * A rail: a row of cards that scrolls sideways, with arrows on wide screens.
 *
 * @param string    $title   Heading.
 * @param WP_Post[] $posts   Videos.
 * @param string    $more    "See all" link, or ''.
 * @param string    $variant landscape or portrait.
 * @return string
 */
function bismika_video_rail( $title, array $posts, $more = '', $variant = 'landscape' ) {
	if ( ! $posts ) {
		return '';
	}
	$id   = 'bm-rail-' . substr( md5( $title . $variant ), 0, 8 );
	$out  = '<section class="bm-rail bm-rail--' . esc_attr( $variant ) . '" aria-labelledby="' . esc_attr( $id ) . '">';
	$out .= '<div class="bm-rail__head"><h2 class="bm-rail__title" id="' . esc_attr( $id ) . '">' . esc_html( $title ) . '</h2>';
	if ( $more ) {
		$out .= '<a class="bm-rail__more" href="' . esc_url( $more ) . '">' . esc_html__( 'See all', 'bismika' ) . '</a>';
	}
	$out .= '</div><div class="bm-rail__stage">';
	$chev = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	$out .= '<div class="bm-rail__nav" hidden><button type="button" class="bm-rail__btn bm-rail__btn--prev" data-dir="-1" aria-label="' . esc_attr__( 'Previous videos', 'bismika' ) . '">' . $chev . '</button><button type="button" class="bm-rail__btn bm-rail__btn--next" data-dir="1" aria-label="' . esc_attr__( 'More videos', 'bismika' ) . '">' . $chev . '</button></div>';
	$out .= '<div class="bm-rail__track" tabindex="0">';
	foreach ( $posts as $p ) {
		$out .= bismika_video_card( $p, $variant );
	}
	return $out . '</div></div></section>';
}

/** Published videos, newest first. */
function bismika_videos_query( array $args = array() ) {
	return get_posts(
		array_merge(
			array(
				'post_type'        => BISMIKA_VIDEO,
				'post_status'      => 'publish',
				'numberposts'      => 12,
				'suppress_filters' => false,
				'meta_query'       => array( array( 'key' => '_bismika_video_gone', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			),
			$args
		)
	);
}

/** Videos split by format: [ landscape[], portrait[] ]. */
function bismika_videos_by_format( array $posts ) {
	$wide = array();
	$tall = array();
	foreach ( $posts as $p ) {
		$src = bismika_video_source( $p );
		if ( $src && 'portrait' === $src['format'] ) {
			$tall[] = $p;
		} else {
			$wide[] = $p;
		}
	}
	return array( $wide, $tall );
}

/** The hub's lead: the newest video marked "Lead the hub", else the newest. */
function bismika_videos_lead() {
	$lead = bismika_videos_query( array( 'numberposts' => 1, 'meta_key' => '_bismika_video_lead', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( ! $lead ) {
		list( $wide ) = bismika_videos_by_format( bismika_videos_query( array( 'numberposts' => 8 ) ) );
		$lead         = array_slice( $wide, 0, 1 );
	}
	return $lead ? $lead[0] : null;
}

/** Topic page address for a category. */
function bismika_videos_topic_url( $term ) {
	return home_url( user_trailingslashit( bismika_videos_base() . '/topic/' . $term->slug ) );
}

/** Categories that hold published videos, the fullest first. */
function bismika_videos_topics() {
	global $wpdb;
	$rows = $wpdb->get_results( $wpdb->prepare( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		"SELECT tt.term_id, COUNT(*) AS n FROM {$wpdb->term_relationships} tr
		 JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.taxonomy = 'category'
		 JOIN {$wpdb->posts} p ON p.ID = tr.object_id AND p.post_type = %s AND p.post_status = 'publish'
		 LEFT JOIN {$wpdb->postmeta} g ON g.post_id = p.ID AND g.meta_key = '_bismika_video_gone'
		 WHERE g.post_id IS NULL
		 GROUP BY tt.term_id HAVING n >= 2 ORDER BY n DESC",
		BISMIKA_VIDEO
	) );
	$out = array();
	foreach ( (array) $rows as $r ) {
		$t = get_term( (int) $r->term_id, 'category' );
		if ( $t && ! is_wp_error( $t ) && 'uncategorized' !== $t->slug ) {
			$out[] = $t;
		}
	}
	return $out;
}

/* ------------------------------------------------------------------ */
/* The video page                                                      */
/* ------------------------------------------------------------------ */

/* The lead video plays in the theatre band, so its embed leaves the text below. */
add_filter( 'the_content', static function ( $content ) {
	if ( ! is_singular( BISMIKA_VIDEO ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$src = bismika_video_source( get_the_ID() );
	if ( ! $src || empty( $src['id'] ) ) {
		return $content;
	}
	$id = preg_quote( $src['id'], '~' );
	return (string) preg_replace( '~<figure[^>]*wp-block-embed[^>]*>(?:(?!</figure>).)*' . $id . '(?:(?!</figure>).)*</figure>~is', '', $content, 1 );
}, 9 );

/* Assets: on the hub, topic pages, video pages and the home page row. */
add_action( 'wp_enqueue_scripts', static function () {
	if ( ! bismika_videos_on() ) {
		return;
	}
	$hub  = is_post_type_archive( BISMIKA_VIDEO ) || is_singular( BISMIKA_VIDEO );
	$home = is_front_page() && bismika_opt( 'bismika_videos_home' );
	if ( ! $hub && ! $home ) {
		return;
	}
	wp_enqueue_style( 'bismika-videos', BISMIKA_URI . '/assets/css/videos.css', array( 'bismika-base' ), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-videos', BISMIKA_URI . '/assets/js/videos.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	bismika_videos_l10n();
	$band = (string) bismika_opt( 'bismika_videos_band' );
	$map  = array( 'deep' => 'var(--bm-navy)', 'black' => '#0b0d12', 'light' => 'var(--bm-light)' );
	wp_add_inline_style( 'bismika-videos', ':root{--bm-theatre:' . ( $map[ $band ] ?? $map['deep'] ) . ';--bm-theatre-ink:' . ( 'light' === $band ? 'var(--bm-ink)' : '#fff' ) . '}' );
}, 25 );

/* The archive's stylesheet carries the archive head and pagination used on topic pages. */
add_filter( 'body_class', static function ( $classes ) {
	if ( is_post_type_archive( BISMIKA_VIDEO ) || is_singular( BISMIKA_VIDEO ) ) {
		$classes[] = 'bismika-videos';
		$classes[] = 'bismika-videos--' . sanitize_html_class( (string) bismika_opt( 'bismika_videos_band' ) );
	}
	return $classes;
} );

/* A page title for the hub and the topic pages. */
add_filter( 'document_title_parts', static function ( $parts ) {
	if ( is_post_type_archive( BISMIKA_VIDEO ) ) {
		$parts['title'] = (string) bismika_opt( 'bismika_videos_title' );
		$cat            = get_query_var( 'category_name' ) ? get_category_by_slug( get_query_var( 'category_name' ) ) : null;
		if ( $cat ) {
			/* translators: 1: topic, 2: section title */
			$parts['title'] = sprintf( __( '%1$s: %2$s', 'bismika' ), $cat->name, $parts['title'] );
		}
	}
	return $parts;
} );

/* The old Multimedia addresses lead to the hub. */
add_action( 'template_redirect', static function () {
	if ( ! bismika_videos_on() ) {
		return;
	}
	if ( is_category( 'multimedia' ) ) {
		wp_safe_redirect( get_post_type_archive_link( BISMIKA_VIDEO ), 301 );
		exit;
	}
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
	if ( preg_match( '~^category/multimedia(?:/|$)~', $path ) ) {
		wp_safe_redirect( get_post_type_archive_link( BISMIKA_VIDEO ), 301 );
		exit;
	}
	/* A Multimedia article whose videos died with their host: its address leads to the hub. */
	if ( in_array( $path, (array) get_option( 'bismika_videos_gone', array() ), true ) ) {
		wp_safe_redirect( get_post_type_archive_link( BISMIKA_VIDEO ), 301 );
		exit;
	}
	/* A video that was an article keeps its old address: /{slug}/ to /videos/{slug}/. */
	if ( '' !== $path && false === strpos( $path, '/' ) ) {
		$moved = get_posts( array( 'post_type' => BISMIKA_VIDEO, 'name' => sanitize_title( $path ), 'post_status' => 'publish', 'numberposts' => 1 ) );
		if ( $moved ) {
			wp_safe_redirect( get_permalink( $moved[0] ), 301 );
			exit;
		}
	}
}, 5 );

/* ------------------------------------------------------------------ */
/* Structured data                                                     */
/* ------------------------------------------------------------------ */

/**
 * VideoObject for one video. Fields Google asks for: name, description,
 * thumbnailUrl, uploadDate; plus duration, embedUrl and contentUrl.
 */
function bismika_video_schema( $post ) {
	$post = get_post( $post );
	$src  = bismika_video_source( $post );
	if ( ! $src ) {
		return array();
	}
	$url  = get_permalink( $post );
	$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 40, '…' );
	$node = array(
		'@type'            => 'VideoObject',
		'@id'              => $url . '#video',
		'name'             => wp_strip_all_tags( get_the_title( $post ) ),
		'description'      => wp_strip_all_tags( $desc ? $desc : get_the_title( $post ) ),
		'thumbnailUrl'     => array( bismika_video_poster( $post, 'bismika-featured-large' ) ),
		'uploadDate'       => get_the_date( 'c', $post ),
		'duration'         => bismika_video_iso_length( $post ),
		'url'              => $url,
		'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
		'inLanguage'       => get_bloginfo( 'language' ),
		'publisher'        => array( '@id' => bismika_schema_home() . '#organization' ),
	);
	if ( 'File' === $src['provider'] ) {
		$node['contentUrl'] = $src['embed'];
	} else {
		$node['embedUrl']   = remove_query_arg( array( 'autoplay', 'rel', 'modestbranding', 'playsinline', 'dnt' ), $src['embed'] );
		$node['contentUrl'] = $src['url'];
	}
	$article = (int) get_post_meta( $post->ID, '_bismika_video_article', true );
	if ( $article && 'publish' === get_post_status( $article ) ) {
		$node['subjectOf'] = array( '@type' => 'Article', 'url' => get_permalink( $article ), 'headline' => wp_strip_all_tags( get_the_title( $article ) ) );
	}
	$tags = wp_get_post_terms( $post->ID, 'post_tag', array( 'fields' => 'names' ) );
	if ( $tags && ! is_wp_error( $tags ) ) {
		$node['keywords'] = implode( ', ', $tags );
	}
	return array_filter( $node );
}

add_filter( 'bismika_schema_nodes', static function ( $nodes ) {
	if ( ! bismika_videos_on() ) {
		return $nodes;
	}
	$home = bismika_schema_home();
	$hub  = get_post_type_archive_link( BISMIKA_VIDEO );
	if ( is_singular( BISMIKA_VIDEO ) ) {
		$v = bismika_video_schema( get_post() );
		if ( $v ) {
			$nodes['VideoObject']            = $v;
			$nodes['WebPage']['mainEntity']  = array( '@id' => $v['@id'] );
			$nodes['WebPage']['@type']       = 'WebPage';
		}
		$items = array(
			array( __( 'Home', 'bismika' ), $home ),
			array( (string) bismika_opt( 'bismika_videos_title' ), $hub ),
			array( get_the_title(), get_permalink() ),
		);
	} elseif ( is_post_type_archive( BISMIKA_VIDEO ) ) {
		global $wp_query;
		$url = bismika_videos_page_url();
		$nodes['WebPage']['@id'] = $url . '#webpage';
		$nodes['WebPage']['url'] = $url;
		$list                    = array();
		$i                       = 0;
		foreach ( (array) $wp_query->posts as $p ) {
			$list[] = array( '@type' => 'ListItem', 'position' => ++$i, 'url' => get_permalink( $p ), 'name' => wp_strip_all_tags( get_the_title( $p ) ) );
		}
		unset( $nodes['ItemList'] );
		if ( $list ) {
			$nodes['ItemList']                 = array( '@type' => 'ItemList', '@id' => $url . '#itemlist', 'numberOfItems' => count( $list ), 'itemListElement' => $list );
			$nodes['WebPage']['mainEntity']    = array( '@id' => $url . '#itemlist' );
		}
		$items = array( array( __( 'Home', 'bismika' ), $home ), array( (string) bismika_opt( 'bismika_videos_title' ), $hub ) );
		$cat   = get_query_var( 'category_name' ) ? get_category_by_slug( get_query_var( 'category_name' ) ) : null;
		if ( $cat ) {
			$items[] = array( $cat->name, $url );
		}
	} else {
		return $nodes;
	}
	$crumb = array();
	foreach ( $items as $n => $it ) {
		$crumb[] = array( '@type' => 'ListItem', 'position' => $n + 1, 'name' => wp_strip_all_tags( $it[0] ), 'item' => $it[1] );
	}
	$id                      = ( is_singular() ? get_permalink() : bismika_videos_page_url() ) . '#breadcrumb';
	$nodes['BreadcrumbList'] = array( '@type' => 'BreadcrumbList', '@id' => $id, 'itemListElement' => $crumb );
	$nodes['WebPage']['breadcrumb'] = array( '@id' => $id );
	return $nodes;
} );

/** Address of the hub or the topic page being shown. */
function bismika_videos_page_url() {
	$cat = get_query_var( 'category_name' ) ? get_category_by_slug( get_query_var( 'category_name' ) ) : null;
	$url = $cat ? bismika_videos_topic_url( $cat ) : get_post_type_archive_link( BISMIKA_VIDEO );
	$pg  = (int) get_query_var( 'paged' );
	return $pg > 1 ? user_trailingslashit( trailingslashit( $url ) . 'page/' . $pg ) : $url;
}

/*
 * Rank Math: where it describes the video itself (its Video schema, same
 * player address), its description stands and the theme only fills the
 * fields it left empty. Elsewhere the theme's VideoObject is added.
 */
add_filter( 'rank_math/json_ld', static function ( $data ) {
	if ( ! is_array( $data ) || ! is_singular( BISMIKA_VIDEO ) ) {
		return $data;
	}
	$ours = bismika_video_schema( get_post() );
	if ( ! $ours ) {
		return $data;
	}
	$norm = static function ( $u ) {
		return preg_replace( '~^https?://(www\.)?~', '', untrailingslashit( strtok( (string) $u, '?' ) ) );
	};
	$mine = array_filter( array( $norm( $ours['embedUrl'] ?? '' ), $norm( $ours['contentUrl'] ?? '' ) ) );
	foreach ( $data as $key => $node ) {
		if ( ! is_array( $node ) || ! in_array( 'VideoObject', (array) ( $node['@type'] ?? array() ), true ) ) {
			continue;
		}
		$theirs = array_filter( array( $norm( $node['embedUrl'] ?? '' ), $norm( $node['contentUrl'] ?? '' ) ) );
		if ( ! array_intersect( $mine, $theirs ) && $theirs ) {
			continue;
		}
		foreach ( $ours as $k => $v ) {
			if ( '@id' !== $k && ( ! isset( $node[ $k ] ) || '' === $node[ $k ] || array() === $node[ $k ] ) ) {
				$node[ $k ] = $v;
			}
		}
		$data[ $key ] = $node;
		foreach ( $data as $k2 => $n2 ) {
			if ( 0 === strpos( (string) $k2, 'bismika_VideoObject' ) ) {
				unset( $data[ $k2 ] );
			}
		}
	}
	return $data;
}, 1000 );

/* Rank Math reads the poster and the description like an article's. */
add_filter( 'rank_math/opengraph/type', static function ( $type ) {
	return is_singular( BISMIKA_VIDEO ) ? 'video.other' : $type;
} );

/* ------------------------------------------------------------------ */
/* On the article a video goes with                                    */
/* ------------------------------------------------------------------ */

/** Published videos that go with an article. */
function bismika_videos_for_article( $article_id ) {
	return bismika_videos_query( array( 'numberposts' => 3, 'meta_key' => '_bismika_video_article', 'meta_value' => (int) $article_id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
}

add_filter( 'the_content', static function ( $content ) {
	if ( ! bismika_videos_on() || ! bismika_opt( 'bismika_videos_in_article' ) || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$videos = bismika_videos_for_article( get_the_ID() );
	if ( ! $videos ) {
		return $content;
	}
	$out = '<aside class="bm-watch" aria-label="' . esc_attr__( 'Watch the video', 'bismika' ) . '"><p class="bm-watch__label">' . esc_html( _n( 'Watch the video', 'Watch the videos', count( $videos ), 'bismika' ) ) . '</p>';
	foreach ( $videos as $v ) {
		$out .= bismika_video_card( $v, 'list' );
	}
	$out .= '</aside>';
	return $content . $out;
}, 30 );

add_action( 'wp_enqueue_scripts', static function () {
	if ( bismika_videos_on() && bismika_opt( 'bismika_videos_in_article' ) && is_singular( 'post' ) && bismika_videos_for_article( get_queried_object_id() ) ) {
		wp_enqueue_style( 'bismika-videos', BISMIKA_URI . '/assets/css/videos.css', array( 'bismika-base' ), BISMIKA_VERSION );
		wp_enqueue_script( 'bismika-videos', BISMIKA_URI . '/assets/js/videos.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		bismika_videos_l10n();
	}
}, 26 );

/** Overlay labels for videos.js. */
function bismika_videos_l10n() {
	wp_localize_script( 'bismika-videos', 'bismikaVideos', array(
		'close'   => __( 'Close the video', 'bismika' ),
		'page'    => __( 'Video page', 'bismika' ),
		'article' => __( 'Read the article', 'bismika' ),
		'label'   => __( 'Video player', 'bismika' ),
	) );
}
