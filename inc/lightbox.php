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
	if ( null !== $map ) {
		return $map;
	}
	$map  = array();
	$read = static function ( $name ) {
		$file = BISMIKA_DIR . '/inc/data/' . $name;
		return file_exists( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
	};
	/* 3.0.87: the photographs chosen as featured images carry a written title; it is their caption. */
	foreach ( array( 'featured-images.json', 'featured.json' ) as $name ) {
		foreach ( $read( $name ) as $row ) {
			if ( is_array( $row ) && ! empty( $row['file'] ) && ( ! empty( $row['caption'] ) || ! empty( $row['title'] ) ) ) {
				$map[ bismika_caption_key( $row['file'] ) ] = (string) ( ! empty( $row['caption'] ) ? $row['caption'] : $row['title'] );
			}
		}
	}
	/* Captions written for pictures in articles, by file; these win. */
	foreach ( $read( 'captions.json' ) as $path => $c ) {
		if ( is_array( $c ) && ! empty( $c['caption'] ) ) {
			$map[ bismika_caption_key( $path ) ] = (string) $c['caption'];
		}
	}
	return $map;
}

/** A file's key in the written captions: its name without folder, size suffix or extension (3.0.87). */
function bismika_caption_key( $path ) {
	$name = basename( (string) wp_parse_url( (string) $path, PHP_URL_PATH ) );
	$name = preg_replace( '/(?:-\d+x\d+|-scaled|-e\d{10,})(?=\.\w+$)/', '', $name );
	return strtolower( preg_replace( '/\.\w+$/', '', $name ) );
}

/** The written caption for an attachment, or ''. */
function bismika_written_caption_for( $attachment_id ) {
	$file = (string) get_post_meta( (int) $attachment_id, '_wp_attached_file', true );
	$map  = bismika_written_captions();
	$key  = bismika_caption_key( $file );
	return '' !== $file && isset( $map[ $key ] ) ? $map[ $key ] : '';
}

/**
 * A caption with its words. A Media Library caption that is only a credit
 * ("Photo by … on Pixabay") gains the written caption before it, so a
 * picture never shows a credit alone (3.0.87).
 *
 * @param string $library The Media Library caption (may be '').
 * @param string $written The written caption (may be '').
 */
function bismika_caption_compose( $library, $written ) {
	$library = trim( (string) $library );
	$written = trim( (string) $written );
	if ( '' === $library ) {
		return $written;
	}
	$split = bismika_caption_credits( '<figcaption class="wp-element-caption">' . $library . '</figcaption>' );
	$words = trim( wp_strip_all_tags( preg_replace( '~<span class="bismika-fig__credit">.*?</span>~s', '', $split ) ) );
	if ( '' !== $words || '' === $written ) {
		return $library;
	}
	return rtrim( $written, ' .' ) . '. ' . $library;
}

/**
 * The caption for a picture that has none in the article: the Media
 * Library caption, then a written caption for its file, then its
 * description when that reads as a title.
 */
function bismika_caption_for( $html ) {
	$written = '';
	if ( preg_match( '/<img\b[^>]*\bsrc=(["\'])(.*?)\1/is', $html, $m ) ) {
		$map = bismika_written_captions();
		$key = bismika_caption_key( $m[2] );
		if ( isset( $map[ $key ] ) ) {
			$written = $map[ $key ];
		}
	}
	if ( preg_match( '/\bwp-image-(\d+)\b/', $html, $m ) ) {
		if ( '' === $written ) {
			$written = bismika_written_caption_for( (int) $m[1] );
		}
		$lib = trim( wp_kses_post( (string) wp_get_attachment_caption( (int) $m[1] ) ) );
		if ( '' !== $lib ) {
			return bismika_caption_compose( $lib, $written );
		}
	}
	return '' !== $written ? $written : bismika_caption_from_alt( bismika_alt_of( $html ) );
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
		return '<figcaption class="wp-element-caption bismika-autocaption">' . wp_kses_post( $text ) . '</figcaption>';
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
			return $m[1] . $m[3] . '<figcaption class="' . $class . '">' . wp_kses_post( $text ) . '</figcaption>' . $m[4];
		},
		$html
	);
}

/**
 * Pictures the first pass cannot reach (3.0.87). It runs once the older
 * markup has been rewritten (bismika_legacy_markup, 98), so <center> is
 * already div.bismika-center:
 * - a picture opening a paragraph with attributes, a centred block or a
 *   list it was dropped into, with any note marker after it; words set
 *   under it after a line break were its caption and become the caption;
 * - a bare <figure> holding only a picture;
 * - a picture floated left or right inside a paragraph of text, which
 *   becomes a floated figure set just before that paragraph.
 * Words drawn as pictures inside a sentence (Arabic, Hebrew or Syriac
 * script) stay in the sentence.
 */
add_filter( 'the_content', 'bismika_auto_captions_late', 99 );
function bismika_auto_captions_late( $html ) {
	if ( is_admin() || ! bismika_opt( 'bismika_captions_alt' ) || false === stripos( $html, '<img' ) || ! in_the_loop() ) {
		return $html;
	}
	$min  = max( 40, (int) bismika_opt( 'bismika_lightbox_min' ) );
	$unit = '(?:<a\b[^>]*>\s*)?(?:<picture\b.*?</picture>|<img\b[^>]*>)(?:\s*</a>)?';
	$fn   = '(?:\s*<sup\b[^>]*class="[^"]*bismika-fn[^"]*"[^>]*>.*?</sup>)*';
	$skip = '~bismika-tombstone|closing-mark|class="[^"]*(?:emoji|bismika-honorific|wp-smiley|avatar|bismika-salutation)~i';

	$figure = static function ( $img, $text, $align = '', $notes = '' ) {
		$img = preg_replace( '~(<img\b[^>]*?)\s+align=(["\']?)\w+\2~i', '$1', $img );
		$img = preg_replace( '~(<img\b[^>]*\bclass="[^"]*?)\s*\balign(?:left|right|center|none)\b~i', '$1', $img );
		$cap = '<figcaption class="wp-element-caption bismika-autocaption">' . wp_kses_post( $text ) . $notes . '</figcaption>';
		if ( function_exists( 'bismika_caption_credits' ) ) {
			$cap = bismika_caption_credits( $cap );
		}
		return '<figure class="wp-block-image bismika-figure' . ( $align ? ' align' . $align : '' ) . '">' . $img . $cap . '</figure>';
	};
	$side = static function ( $tag ) {
		if ( preg_match( '~\balign=(["\']?)(left|right)\1~i', $tag, $a ) || preg_match( '~\bclass="[^"]*\balign(left|right)\b~i', $tag, $a ) ) {
			return strtolower( end( $a ) );
		}
		return '';
	};

	/* A bare figure with only a picture in it. */
	$html = preg_replace_callback(
		'~(<figure\b[^>]*>)(\s*' . $unit . '\s*)(</figure>)~is',
		static function ( $m ) use ( $min, $skip ) {
			$text = bismika_caption_for( $m[2] );
			$w    = bismika_img_width( $m[2] );
			if ( '' === $text || ( $w && $w < $min ) || preg_match( $skip, $m[2] ) ) {
				return $m[0];
			}
			return $m[1] . $m[2] . '<figcaption class="wp-element-caption bismika-autocaption">' . wp_kses_post( $text ) . '</figcaption>' . $m[3];
		},
		$html
	);

	/* A picture opening a paragraph, a centred block or a list. */
	$html = preg_replace_callback(
		'~<(p|div|ul)(\s[^>]*)?>\s*(' . $unit . ')(' . $fn . ')\s*((?:<br\s*/?>\s*)*)((?:(?!<(?:img|div|p|figure|ul|ol)\b|</(?:div|p|ul)>).)*?)\s*</\1>~is',
		static function ( $m ) use ( $min, $skip, $figure, $side ) {
			list( , $tag, $attrs, $img, $notes, $br, $rest ) = $m;
			$tag   = strtolower( $tag );
			$attrs = (string) $attrs;
			if ( preg_match( $skip, $img ) || ( 'div' === $tag && ! preg_match( '~class="[^"]*\b(?:bismika-center|pullquoteb?)\b~i', $attrs ) ) || ( 'ul' === $tag && '' !== trim( $rest ) && '' === trim( $br ) ) ) {
				return $m[0];
			}
			$w     = bismika_img_width( $img );
			$align = $side( $img );
			$words = trim( wp_strip_all_tags( $rest ) );
			if ( $w && $w < $min ) {
				return $m[0];
			}
			/* Running text straight after the picture, with no line break: only a floated or a wide picture stands apart from it. */
			if ( '' !== $words && '' === trim( $br ) && '' === $align && $w < 200 ) {
				return $m[0];
			}
			$own = '' !== trim( $br ) && '' !== $words && mb_strlen( $words ) <= 300;
			$text = $own ? trim( preg_replace( '~^(?:\s*<br\s*/?>)+|(?:<br\s*/?>\s*)+$~i', '', $rest ) ) : bismika_caption_for( $img );
			/* "Figure 3" set under a picture: the figure label already numbers it, so the written caption takes its place. */
			if ( $own && preg_match( '~^(?:<(?:em|i|strong|b)>)*\s*Fig(?:ure|\.)?\s*\d+[.:]?\s*(?:</(?:em|i|strong|b)>)*\s*(.*)$~is', $text, $f ) ) {
				$written = bismika_caption_for( $img );
				$text    = trim( ( '' !== $written ? rtrim( $written ) . ' ' : '' ) . $f[1] );
			}
			if ( '' === trim( wp_strip_all_tags( $text ) ) ) {
				return $m[0];
			}
			$out = $figure( $img, $text, $align, $notes );
			if ( ! $own && '' !== $words ) {
				$wrap = 'ul' === $tag ? 'p' : $tag;
				$out .= '<' . $wrap . ( 'ul' === $tag ? '' : $attrs ) . '>' . $rest . '</' . $wrap . '>';
			}
			return $out;
		},
		$html
	);

	/* A picture floated beside the words of a paragraph. */
	return preg_replace_callback(
		'~<p(\s[^>]*)?>((?:(?!</p>).)*?)</p>~is',
		static function ( $m ) use ( $min, $skip, $figure, $side, $unit ) {
			if ( false === stripos( $m[2], '<img' ) ) {
				return $m[0];
			}
			$before = '';
			$inner  = preg_replace_callback(
				'~' . $unit . '~is',
				static function ( $i ) use ( &$before, $min, $skip, $figure, $side ) {
					$align = $side( $i[0] );
					$w     = bismika_img_width( $i[0] );
					if ( '' === $align || preg_match( $skip, $i[0] ) || ( $w && $w < $min ) ) {
						return $i[0];
					}
					$text = bismika_caption_for( $i[0] );
					if ( '' === $text ) {
						return $i[0];
					}
					$before .= $figure( $i[0], $text, $align );
					return '';
				},
				$m[2]
			);
			if ( '' === $before ) {
				return $m[0];
			}
			return $before . ( '' !== trim( wp_strip_all_tags( $inner, true ) ) || false !== stripos( $inner, '<img' ) ? '<p' . $m[1] . '>' . trim( $inner ) . '</p>' : '' );
		},
		$html
	);
}
