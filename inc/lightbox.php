<?php
/**
 * inc/lightbox.php: pictures in articles open full size over the page (3.0.1).
 *
 * A press (or Enter) on a picture in an article opens it in a viewer over
 * the page: the full-size file, its caption, and arrows to step through
 * the article's other pictures. Esc, the close button or a press outside
 * the picture returns to the article where it was.
 *
 * The full-size address comes from the Media Library where the picture has
 * a record (data-bm-full, added here), else from a link to the file, else
 * from the largest file in srcset. Pictures that link to another page keep
 * their link; pictures narrower than the set minimum (icons, badges) stay
 * as they are.
 *
 * Pictures without a caption take one: the Media Library caption, a
 * written caption (inc/data/captions.json), or the description (alt text)
 * when it reads as a title: a picture standing alone in a
 * paragraph becomes a figure, a block image or gallery picture gains a
 * caption under it. Descriptions written as search keywords, file names or
 * numbers are passed over. Stored articles are not changed.
 *
 * Settings: Theme Options, Articles, Pictures.
 * Files: assets/css/lightbox.css, assets/js/lightbox.js.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/** Whether the viewer runs on this request. */
function bismika_lightbox_active() {
	return ! is_admin() && bismika_opt( 'bismika_lightbox_on' ) && is_singular() && ! is_singular( 'bismika_video' );
}

/*
 * Pictures with a library record carry their full-size address, so the
 * viewer never has to guess it from a resized file name.
 */
add_filter( 'wp_content_img_tag', static function ( $tag, $context, $attachment_id ) {
	if ( ! $attachment_id || is_admin() || false !== strpos( $tag, 'data-bm-full' ) ) {
		return $tag;
	}
	$full = wp_get_attachment_image_src( $attachment_id, 'full' );
	if ( ! $full ) {
		return $tag;
	}
	return preg_replace( '/<img\b/i', '<img data-bm-full="' . esc_url( $full[0] ) . '" data-bm-w="' . (int) $full[1] . '"', $tag, 1 );
}, 30, 3 );

/* Gallery pictures, which do not pass through the filter above. */
add_filter( 'wp_get_attachment_image_attributes', static function ( $attr, $attachment ) {
	if ( is_admin() || ! ( $attachment instanceof WP_Post ) ) {
		return $attr;
	}
	$full = wp_get_attachment_image_src( $attachment->ID, 'full' );
	if ( $full ) {
		$attr['data-bm-full'] = $full[0];
		$attr['data-bm-w']    = (int) $full[1];
	}
	return $attr;
}, 10, 2 );

/*
 * [gallery] without a size asked for 150-pixel thumbnails. Galleries show
 * whole pictures at the article's column count, so they ask for the large
 * size; WordPress picks the nearest file it has.
 */
add_filter( 'shortcode_atts_gallery', static function ( $out, $pairs, $atts ) {
	if ( empty( $atts['size'] ) ) {
		$out['size'] = 'large';
	}
	if ( empty( $atts['link'] ) ) {
		$out['link'] = 'file';
	}
	return $out;
}, 10, 3 );

/* Galleries print their own style block; the theme styles them (single.css). */
add_filter( 'use_default_gallery_style', '__return_false' );

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! bismika_lightbox_active() ) {
		return;
	}
	wp_enqueue_style( 'bismika-lightbox', BISMIKA_URI . '/assets/css/lightbox.css', array( 'bismika-base' ), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-lightbox', BISMIKA_URI . '/assets/js/lightbox.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	$config = array(
		'min'      => max( 40, min( 1200, (int) bismika_opt( 'bismika_lightbox_min' ) ) ),
		'browse'   => (bool) bismika_opt( 'bismika_lightbox_browse' ),
		'featured' => (bool) bismika_opt( 'bismika_lightbox_featured' ),
		'backdrop' => sanitize_key( (string) bismika_opt( 'bismika_lightbox_backdrop' ) ),
		'i18n'     => array(
			'open'   => __( 'Enlarge picture', 'bismika' ),
			'close'  => __( 'Close', 'bismika' ),
			'prev'   => __( 'Previous picture', 'bismika' ),
			'next'   => __( 'Next picture', 'bismika' ),
			'viewer' => __( 'Picture viewer', 'bismika' ),
			'of'     => __( '%1$d of %2$d', 'bismika' ),
		),
	);
	wp_add_inline_script( 'bismika-lightbox', 'window.bismikaLightbox=' . wp_json_encode( $config ) . ';', 'before' );
}, 30 );

/**
 * Whether a description reads as a caption: three words or more, opening
 * with a capital, and not a file name or a camera number. Descriptions
 * written as search keywords (all lower case) are passed over.
 *
 * @since 3.0.1
 */
function bismika_caption_from_alt( $alt ) {
	$alt = trim( html_entity_decode( wp_strip_all_tags( (string) $alt ), ENT_QUOTES, 'UTF-8' ) );
	if ( '' === $alt || str_word_count( $alt ) < 3 || ! preg_match( '/^[\p{Lu}\x{201C}"]/u', $alt ) ) {
		return '';
	}
	if ( preg_match( '/\.(jpe?g|png|gif|webp|avif)$/i', $alt ) || preg_match( '/^(img|image|dsc|pic|photo|screenshot)[\s_\-]*\d+/i', $alt ) ) {
		return '';
	}
	return $alt;
}

/** Written captions, by uploads-relative file (inc/data/captions.json). */
function bismika_written_captions() {
	static $map = null;
	if ( null === $map ) {
		$file = BISMIKA_DIR . '/inc/data/captions.json';
		$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$map  = array();
		foreach ( (array) $data as $path => $c ) {
			if ( ! empty( $c['caption'] ) ) {
				$map[ basename( $path ) ] = (string) $c['caption'];
			}
		}
	}
	return $map;
}

/**
 * The caption for a picture that has none in the article: the Media
 * Library caption, then a written caption for its file, then its
 * description when that reads as a title.
 */
function bismika_caption_for( $html ) {
	if ( preg_match( '/\bwp-image-(\d+)\b/', $html, $m ) ) {
		$lib = trim( wp_strip_all_tags( (string) wp_get_attachment_caption( (int) $m[1] ) ) );
		if ( '' !== $lib ) {
			return $lib;
		}
	}
	if ( preg_match( '/<img\b[^>]*\bsrc=(["\'])(.*?)\1/is', $html, $m ) ) {
		$name    = basename( (string) wp_parse_url( $m[2], PHP_URL_PATH ) );
		$written = bismika_written_captions();
		$plain   = preg_replace( '/-\d+x\d+(?=\.\w+$)/', '', $name );
		foreach ( array( $name, $plain ) as $n ) {
			if ( isset( $written[ $n ] ) ) {
				return $written[ $n ];
			}
		}
	}
	return bismika_caption_from_alt( bismika_alt_of( $html ) );
}

/** The description of the first picture in a piece of markup. */
function bismika_alt_of( $html ) {
	return preg_match( '/<img\b[^>]*\balt=(["\'])(.*?)\1/is', $html, $m ) ? $m[2] : '';
}

/** Width the picture is shown at, from its attributes; 0 when not given. */
function bismika_img_width( $html ) {
	if ( preg_match( '/<img\b[^>]*\bdata-bm-w=["\']?(\d+)/i', $html, $m ) || preg_match( '/<img\b[^>]*\bwidth=["\']?(\d+)/i', $html, $m ) ) {
		return (int) $m[1];
	}
	return 0;
}

add_filter( 'the_content', 'bismika_auto_captions', 13 );
function bismika_auto_captions( $html ) {
	if ( is_admin() || ! bismika_opt( 'bismika_captions_alt' ) || false === stripos( $html, '<img' ) || ! in_the_loop() ) {
		return $html;
	}
	$min = max( 40, (int) bismika_opt( 'bismika_lightbox_min' ) );
	$cap = static function ( $text ) {
		return '<figcaption class="wp-element-caption bismika-autocaption">' . esc_html( $text ) . '</figcaption>';
	};

	/* A picture alone in its paragraph (optionally inside a link) becomes a figure. */
	$html = preg_replace_callback(
		'~<p>\s*((?:<a\b[^>]*>\s*)?(?:<picture\b.*?</picture>|<img\b[^>]*>)(?:\s*</a>)?)\s*</p>~is',
		static function ( $m ) use ( $cap, $min ) {
			$text = bismika_caption_for( $m[1] );
			$w    = bismika_img_width( $m[1] );
			if ( '' === $text || ( $w && $w < $min ) ) {
				return $m[0];
			}
			$align = preg_match( '/\balign(left|right|center)\b/', $m[1], $a ) ? ' align' . $a[1] : '';
			return '<figure class="wp-block-image bismika-figure' . $align . '">' . $m[1] . $cap( $text ) . '</figure>';
		},
		$html
	);

	/* Block images and gallery pictures with no caption of their own. */
	return preg_replace_callback(
		'~(<figure\b[^>]*class=(["\'])[^"\']*\b(?:wp-block-image|gallery-item)\b[^"\']*\2[^>]*>)(.*?)(</figure>)~is',
		static function ( $m ) use ( $cap, $min ) {
			if ( false !== stripos( $m[3], '<figcaption' ) || false !== stripos( $m[3], '<figure' ) ) {
				return $m[0];
			}
			$text = bismika_caption_for( $m[3] );
			$w    = bismika_img_width( $m[3] );
			if ( '' === $text || ( $w && $w < $min && false === strpos( $m[1], 'gallery-item' ) ) ) {
				return $m[0];
			}
			$class = false !== strpos( $m[1], 'gallery-item' ) ? 'wp-caption-text gallery-caption bismika-autocaption' : 'wp-element-caption bismika-autocaption';
			return $m[1] . $m[3] . '<figcaption class="' . $class . '">' . esc_html( $text ) . '</figcaption>' . $m[4];
		},
		$html
	);
}
