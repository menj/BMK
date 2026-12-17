<?php
/**
 * inc/performance.php: loading order for the largest picture (3.0.100).
 *
 * PageSpeed Insights (mobile, 27 November 2026) measured a Largest Contentful
 * Paint of 11.4 s on the home page: the picture was the cover image of the
 * Opinions block, marked loading="lazy". The first cover image a page renders
 * now loads at once and with high priority.
 *
 * @package Bismika_Allahuma
 * @since   3.0.100
 */

defined( 'ABSPATH' ) || exit;

/*
 * Block themes render the template before wp_head. Use the selected story's
 * actual source, including responsive candidates, without a second query.
 * Preload only one format. Browsers without AVIF use the normal img fallback.
 */
function bismika_preload_lead_image( $html, $media = '' ) {
	if ( did_action( 'wp_head' ) ) {
		return;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	$hint = array( 'as' => 'image', 'fetchpriority' => 'high' );
	if ( $media ) {
		$hint['media'] = $media;
	}
	if ( $tags->next_tag( 'PICTURE' ) ) {
		if ( ! $tags->has_class( 'bismika-picture' ) || ! $tags->next_tag( 'SOURCE' ) || 'image/avif' !== $tags->get_attribute( 'type' ) ) {
			return;
		}
		$hint['type'] = 'image/avif';
	} else {
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( ! $tags->next_tag( 'IMG' ) ) {
			return;
		}
	}

	$set = $tags->get_attribute( 'srcset' );
	if ( $set ) {
		$hint['imagesrcset'] = $set;
		$sizes = $tags->get_attribute( 'sizes' );
		if ( $sizes ) {
			$hint['imagesizes'] = preg_replace( '/^auto\s*,\s*/i', '', $sizes );
		}
	} elseif ( $tags->get_attribute( 'src' ) ) {
		$hint['href'] = $tags->get_attribute( 'src' );
	} else {
		return;
	}
	add_filter( 'wp_preload_resources', static function ( $resources ) use ( $hint ) {
		$resources[] = $hint;
		return $resources;
	} );
}

add_filter( 'render_block_core/cover', static function ( $html ) {
	static $done = false;
	if ( $done || is_admin() || false === strpos( (string) $html, '<img' ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag( array( 'tag_name' => 'IMG', 'class_name' => 'wp-block-cover__image-background' ) ) ) {
		return $html;
	}
	$done = true;
	$tags->set_attribute( 'loading', 'eager' );
	$tags->set_attribute( 'fetchpriority', 'high' );
	$html = $tags->get_updated_html();
	if ( is_front_page() && false !== strpos( $html, 'bismika-hero' ) ) {
		bismika_preload_lead_image( $html );
	}
	return $html;
}, 20 );

// On a phone the article summary usually fills the first screen.
add_filter( 'render_block_core/post-featured-image', static function ( $html ) {
	if ( ! is_admin() && is_singular( 'post' ) && false !== strpos( $html, 'bismika-article__image' ) ) {
		bismika_preload_lead_image( $html, '(min-width: 1100px)' );
	}
	return $html;
}, 20 );

/* ------------------------------------------------------------------ */

/*
 * 3.0.102: one stylesheet request. The theme's own stylesheets for a page
 * (assets/css/*.css, media all) are joined, in their dependency order, into
 * one file in uploads/bismika-cache/, named by a hash of the handles and
 * their file times, and loaded in their place. Each old handle stays
 * registered without a file, depending on the bundle, so anything that
 * depends on it still loads and its inline styles still print. Relative
 * url() paths are made absolute. Print and other media stay separate. If the
 * folder cannot be written, the stylesheets load as before.
 */
add_action( 'wp_enqueue_scripts', 'bismika_bundle_styles', PHP_INT_MAX );
function bismika_bundle_styles() {
	if ( is_admin() || is_customize_preview() || ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) || ! apply_filters( 'bismika_bundle_styles', true ) ) {
		return;
	}
	$styles = wp_styles();
	$base   = BISMIKA_URI . '/assets/css/';
	$styles->all_deps( $styles->queue );
	$order        = $styles->to_do;
	$styles->to_do = array();
	$styles->done  = array();

	$take = array();
	$deps = array();
	foreach ( $order as $h ) {
		$r = $styles->registered[ $h ] ?? null;
		if ( ! $r || ! is_string( $r->src ) || 0 !== strpos( $r->src, $base ) || ( $r->args && 'all' !== $r->args ) || ! empty( $r->extra['conditional'] ) || ! empty( $r->extra['alt'] ) ) {
			continue;
		}
		$file = BISMIKA_DIR . '/assets/css/' . substr( $r->src, strlen( $base ) );
		if ( ! is_readable( $file ) ) {
			continue;
		}
		$take[ $h ] = $file;
	}
	if ( count( $take ) < 2 ) {
		return;
	}
	foreach ( array_keys( $take ) as $h ) {
		foreach ( (array) $styles->registered[ $h ]->deps as $dep ) {
			if ( ! isset( $take[ $dep ] ) ) {
				$deps[ $dep ] = $dep;
			}
		}
	}

	$key = '';
	foreach ( $take as $h => $file ) {
		$key .= $h . ':' . filemtime( $file ) . ';';
	}
	$name    = 'bundle-' . substr( md5( $key . BISMIKA_VERSION ), 0, 12 ) . '.css';
	$uploads = wp_get_upload_dir();
	$dir     = trailingslashit( $uploads['basedir'] ) . 'bismika-cache';
	$path    = $dir . '/' . $name;
	if ( ! file_exists( $path ) ) {
		if ( ! wp_mkdir_p( $dir ) || ! wp_is_writable( $dir ) ) {
			return;
		}
		$css = '';
		foreach ( $take as $h => $file ) {
			$url = trailingslashit( dirname( $styles->registered[ $h ]->src ) );
			$raw = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			$raw = preg_replace_callback( '~url\(\s*([\'"]?)(?!data:|https?:|//|/|#)([^\'")]+)\1\s*\)~i', static function ( $m ) use ( $url ) {
				return 'url(' . $m[1] . $url . $m[2] . $m[1] . ')';
			}, $raw );
			/* Comments and spare whitespace out; the rules unchanged. */
			$raw  = preg_replace( '~/\*.*?\*/~s', '', $raw );
			$raw  = preg_replace( '~\s+~', ' ', $raw );
			$raw  = preg_replace( '~\s*([{};,>])\s*~', '$1', $raw );
			$css .= "/*{$h}*/" . trim( $raw ) . "\n";
		}
		$tmp = $path . '.' . wp_generate_password( 6, false ) . '.tmp';
		if ( false === file_put_contents( $tmp, $css ) || ! rename( $tmp, $path ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			return;
		}
	}

	wp_register_style( 'bismika-bundle', trailingslashit( $uploads['baseurl'] ) . 'bismika-cache/' . $name, array_values( $deps ), null );
	foreach ( array_keys( $take ) as $h ) {
		$after = $styles->get_data( $h, 'after' );
		$styles->remove( $h );
		$styles->add( $h, false, array( 'bismika-bundle' ) );
		if ( $after ) {
			$styles->add_data( $h, 'after', $after );
		}
	}
	wp_enqueue_style( 'bismika-bundle' );
}

/* Bundles from earlier versions are removed when the theme is updated or switched. */
add_action( 'after_switch_theme', 'bismika_bundle_clear' );
add_action( 'upgrader_process_complete', 'bismika_bundle_clear' );
function bismika_bundle_clear() {
	$dir = trailingslashit( wp_get_upload_dir()['basedir'] ) . 'bismika-cache';
	foreach ( (array) glob( $dir . '/bundle-*.css' ) as $f ) {
		@unlink( $f ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
}

/* ------------------------------------------------------------------ */

/*
 * 3.0.102: smaller copies of large pictures. A 1,400-pixel featured image was
 * being sent to a 600-pixel card. Proportional copies 600, 900 and 1,200
 * pixels wide are made for every WebP, JPEG or PNG in the library wider than
 * that, in the background (a few each minute), and added to the image's
 * metadata, so WordPress offers them in srcset. New uploads get them at once.
 */
add_action( 'after_setup_theme', static function () {
	add_image_size( 'bismika-w600', 600, 0, false );
	add_image_size( 'bismika-w900', 900, 0, false );
	add_image_size( 'bismika-w1200', 1200, 0, false );
}, 20 );

const BISMIKA_RESIZE_HOOK = 'bismika_resize_images';
add_action( BISMIKA_RESIZE_HOOK, 'bismika_resize_batch' );

/** Queue every image that lacks the copies; the Site Setup step calls this. */
function bismika_resize_queue() {
	global $wpdb;
	$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_mime_type IN ('image/webp','image/jpeg','image/png')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	update_option( 'bismika_resize_queue', array_map( 'intval', $ids ), false );
	if ( ! wp_next_scheduled( BISMIKA_RESIZE_HOOK ) ) {
		wp_schedule_event( time() + 60, 'bismika_minute', BISMIKA_RESIZE_HOOK );
	}
	return count( $ids );
}

/** Make the copies for the next few images in the queue. */
function bismika_resize_batch() {
	$queue = (array) get_option( 'bismika_resize_queue', array() );
	if ( ! $queue ) {
		wp_clear_scheduled_hook( BISMIKA_RESIZE_HOOK );
		return;
	}
	$widths = array( 'bismika-w400' => 400, 'bismika-w600' => 600, 'bismika-w900' => 900, 'bismika-w1200' => 1200 );
	$start  = microtime( true );
	while ( $queue && microtime( true ) - $start < 20 ) {
		$id   = (int) array_shift( $queue );
		$meta = wp_get_attachment_metadata( $id );
		$file = get_attached_file( $id );
		if ( ! is_array( $meta ) || ! $file || ! file_exists( $file ) || empty( $meta['width'] ) ) {
			continue;
		}
		$meta['sizes'] = isset( $meta['sizes'] ) && is_array( $meta['sizes'] ) ? $meta['sizes'] : array();
		$need          = array();
		foreach ( $widths as $name => $w ) {
			if ( (int) $meta['width'] > $w + 50 && empty( $meta['sizes'][ $name ] ) ) {
				$need[ $name ] = $w;
			}
		}
		/* 3.0.321: the cropped card and thumbnail copies, where an image has none (the home-page pictures were served whole). */
		$crops = array( 'bismika-card' => array( 800, 450 ), 'bismika-thumb' => array( 300, 200 ) );
		$cneed = array();
		foreach ( $crops as $name => $wh ) {
			if ( empty( $meta['sizes'][ $name ] ) && (int) $meta['width'] > $wh[0] && (int) $meta['height'] > $wh[1] ) {
				$cneed[ $name ] = array( 'width' => $wh[0], 'height' => $wh[1], 'crop' => true );
			}
		}
		if ( ! $need && ! $cneed ) {
			/* 3.0.145: sizes already made still need their AVIF copies. */
			if ( function_exists( 'bismika_avif_siblings' ) ) {
				bismika_avif_siblings( $meta, $id );
			}
			continue;
		}
		$editor = wp_get_image_editor( $file );
		if ( is_wp_error( $editor ) ) {
			continue;
		}
		$made = $editor->multi_resize( array_merge( array_map( static function ( $w ) {
			return array( 'width' => $w, 'height' => 0, 'crop' => false );
		}, $need ), $cneed ) );
		if ( is_array( $made ) ) {
			foreach ( $made as $name => $info ) {
				$meta['sizes'][ $name ] = $info;
			}
			wp_update_attachment_metadata( $id, $meta );
			/* 3.0.145: an AVIF copy of each new size, so the picture's AVIF source offers small candidates too. */
			if ( function_exists( 'bismika_avif_siblings' ) ) {
				bismika_avif_siblings( $meta, $id );
			}
		}
	}
	update_option( 'bismika_resize_queue', array_values( $queue ), false );
	if ( ! $queue ) {
		wp_clear_scheduled_hook( BISMIKA_RESIZE_HOOK );
	}
}

/* The large featured picture is shown at most about 760 pixels wide. */
add_filter( 'wp_calculate_image_sizes', static function ( $sizes, $size ) {
	if ( is_array( $size ) && ! empty( $size[0] ) && (int) $size[0] > 760 ) {
		return '(max-width: 760px) 100vw, 760px';
	}
	return $sizes;
}, 10, 2 );

/* ------------------------------------------------------------------ */

/*
 * 3.0.145 (PageSpeed, 1 December 2026): the theme's small block stylesheets
 * (cover, navigation) are printed inline, not fetched, so they no longer
 * hold up the first paint.
 */
add_filter( 'styles_inline_size_limit', static function ( $limit ) {
	return max( (int) $limit, 12000 );
} );

/* 3.0.145: smaller WebP and AVIF copies; the default of 82 is more than a photograph at card size needs. */
add_filter( 'wp_editor_set_quality', static function ( $quality, $mime ) {
	return in_array( $mime, array( 'image/webp', 'image/avif' ), true ) ? min( (int) $quality, 72 ) : $quality;
}, 10, 2 );

/*
 * 3.0.145: long browser caching for files that never change under the same
 * name (images, fonts, stylesheets and scripts carry a version or a hash in
 * the address). PageSpeed reported a 4-hour lifetime on every file, which on
 * this site is what Cloudflare adds when the server sends none. The rules go
 * into the WordPress block of .htaccess, written whenever permalinks are
 * saved, and only where the server reads .htaccess.
 */
add_filter( 'mod_rewrite_rules', static function ( $rules ) {
	if ( false !== strpos( (string) $rules, 'BISMIKA cache' ) ) {
		return $rules;
	}
	$block  = "# BEGIN BISMIKA cache\n";
	$block .= "<IfModule mod_expires.c>\nExpiresActive On\n";
	foreach ( array( 'image/avif', 'image/webp', 'image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/x-icon', 'font/woff2', 'font/woff', 'application/font-woff2', 'text/css', 'application/javascript', 'text/javascript' ) as $type ) {
		$block .= 'ExpiresByType ' . $type . " \"access plus 1 year\"\n";
	}
	$block .= "</IfModule>\n";
	$block .= "<IfModule mod_headers.c>\n<FilesMatch \"\\.(avif|webp|jpe?g|png|gif|svg|ico|woff2?)$\">\nHeader set Cache-Control \"public, max-age=31536000, immutable\"\n</FilesMatch>\n<FilesMatch \"\\.(css|js)$\">\nHeader set Cache-Control \"public, max-age=31536000\"\n</FilesMatch>\n</IfModule>\n";
	$block .= "# END BISMIKA cache\n";
	return $block . $rules;
} );

/*
 * 3.0.321 (PageSpeed, 13 December 2026): jquery-migrate is dropped from the
 * front end (nothing in the theme uses removed jQuery APIs), a preconnect
 * for the analytics beacon host is printed, and cards and thumbnails get a
 * sizes attribute so the browser picks the smallest candidate that fits.
 */
add_action( 'wp_default_scripts', static function ( $scripts ) {
	if ( is_admin() || ! isset( $scripts->registered['jquery'] ) || ! apply_filters( 'bismika_drop_jquery_migrate', true ) ) {
		return;
	}
	$scripts->registered['jquery']->deps = array_diff( (array) $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
} );

add_filter( 'wp_get_attachment_image_attributes', static function ( $attr, $att, $size ) {
	if ( is_admin() || ! is_string( $size ) ) {
		return $attr;
	}
	if ( 'bismika-thumb' === $size ) {
		$attr['sizes'] = '(max-width: 600px) 120px, 300px';
	} elseif ( 'bismika-card' === $size ) {
		$attr['sizes'] = '(max-width: 600px) 92vw, (max-width: 1000px) 46vw, 400px';
	}
	return $attr;
}, 30, 3 );
