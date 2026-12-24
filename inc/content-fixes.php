<?php
/**
 * inc/content-fixes.php: repairs to how older articles display (3.0.1).
 *
 * Nothing here changes what is stored: each fix runs as the article is
 * drawn, so the original text stays as it was written.
 *
 * - Dates read BCE and CE: "AD 70", "70 AD", "A.D. 638", "325AD" become
 *   "70 CE", "638 CE", "325 CE"; "1000 BC", "B.C." become "BCE"; "2nd
 *   century AD" becomes "2nd century CE". Quotations (blockquote, q) are
 *   left as their authors wrote them.
 * - Inline tags stored as text ("&lt;em&gt;Tauhid&lt;/em&gt;") show as the
 *   italics or bold they were meant to be.
 * - A backtick typed for the Arabic letter ʿayn (`Umar, Mu`adh) was turned
 *   into <code> spans when the archive passed through a Markdown
 *   converter; those spans become the ʿ they stood for.
 * - Code blocks (<pre><code>) hold quotations, not code, on this site:
 *   they are drawn as quotations. The site publishes no program code, so
 *   every inline <code> left in an article is one of those ʿayn spans.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/**
 * BC/AD to BCE/CE in a run of text.
 *
 * @param string $text Plain text (no tags).
 * @return string
 */
function bismika_bce_ce( $text ) {
	/* Dotted forms first: "B.C." that also ends a sentence keeps its stop. */
	$text = preg_replace( '/\bB\.\s?C\.(?:\s?E\.)?(?=\s+[A-Z“"‘])/u', 'BC.', (string) $text );
	$text = preg_replace( '/\bA\.\s?D\.(?=\s+[A-Z“"‘])/u', 'AD.', $text );
	$text = preg_replace( array( '/\bB\.\s?C\.\s?E\./u', '/\bB\.\s?C\./u', '/\bA\.\s?D\./u' ), array( 'BCE', 'BC', 'AD' ), $text );

	$y   = '(\d{1,4}(?:\s*(?:-|–|&#8211;|to)\s*\d{1,4})?)';
	$end = '(?=[\s,;:.)\]]|$)';
	$r   = array(
		'/\bAD\s*' . $y . '(?![\d])/u'                                  => '$1 CE',
		'/' . $y . '\s*AD' . $end . '/u'                                  => '$1 CE',
		'/' . $y . '\s*BCE?' . $end . '/u'                                => '$1 BCE',
		'/\b(centur(?:y|ies)|millenni(?:um|a))\s+AD' . $end . '/iu'      => '$1 CE',
		'/\b(centur(?:y|ies)|millenni(?:um|a))\s+BCE?' . $end . '/iu'    => '$1 BCE',
	);
	return preg_replace( array_keys( $r ), array_values( $r ), $text );
}

/**
 * Apply bismika_bce_ce() to the text of some HTML, outside quotations,
 * scripts, styles and tag attributes.
 */
function bismika_bce_ce_html( $html ) {
	$html = (string) $html;
	if ( ! preg_match( '/\b(?:A\.\s?D\.|AD|B\.\s?C\.|BC)|\d(?:AD|BC)\b/', $html ) ) {
		return $html;
	}
	$parts = preg_split( '~(<(?:blockquote|q|script|style|pre|code)\b.*?</(?:blockquote|q|script|style|pre|code)>|<[^>]+>)~is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $i => $part ) {
		if ( 0 === $i % 2 ) {
			$parts[ $i ] = bismika_bce_ce( $part );
		}
	}
	return implode( '', $parts );
}

/** Inline tags stored as text become tags again. */
function bismika_unescape_inline( $html ) {
	if ( false === strpos( (string) $html, '&lt;' ) ) {
		return $html;
	}
	/* 3.0.380: in the text only. Inside a tag (a note kept in data-note) it broke the tag, and the note's number vanished. */
	$parts = preg_split( '~(<[^>]+>)~', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $i => $part ) {
		if ( 0 === $i % 2 ) {
			$parts[ $i ] = preg_replace( '~&lt;(/?)(em|strong|i|b|u|sup|sub)&gt;~i', '<$1$2>', $part );
		}
	}
	return implode( '', $parts );
}

/**
 * Backticks for ʿayn: inline <code> outside <pre>, whose text is prose,
 * becomes "ʿ…ʿ" (each backtick was one ʿayn).
 */
function bismika_ayn_backticks( $html ) {
	if ( false === strpos( (string) $html, '<code>' ) ) {
		return $html;
	}
	$parts = preg_split( '~(<pre\b.*?</pre>)~is', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 ) {
			continue;
		}
		$parts[ $i ] = preg_replace_callback(
			'~<code>(.*?)</code>~s',
			static function ( $m ) {
				return 'ʿ' . $m[1] . 'ʿ';
			},
			$part
		);
	}
	return implode( '', $parts );
}

/** A code block on this site is a quotation: draw it as one. */
function bismika_code_as_quote( $html ) {
	if ( false === stripos( (string) $html, '<pre' ) ) {
		return $html;
	}
	return preg_replace_callback( '~<pre\b[^>]*>\s*(?:<code[^>]*>)?(.*?)(?:</code>)?\s*</pre>~is', static function ( $m ) {
		$text = trim( $m[1] );
		if ( '' === $text ) {
			return $m[0];
		}
		$paras = array_filter( array_map( 'trim', preg_split( '/\R{2,}/', $text ) ), 'strlen' );
		return '<blockquote class="wp-block-quote bismika-was-code"><p>' . implode( '</p><p>', array_map( 'nl2br', $paras ) ) . '</p></blockquote>';
	}, (string) $html );
}

add_filter( 'the_content', static function ( $html ) {
	return bismika_bce_ce_html( bismika_ayn_backticks( bismika_code_as_quote( bismika_unescape_inline( $html ) ) ) );
}, 15 );
add_filter( 'get_the_excerpt', static function ( $text ) {
	return bismika_bce_ce( bismika_unescape_inline( $text ) );
}, 20 );
add_filter( 'the_title', static function ( $title, $id = 0 ) {
	return is_admin() ? $title : bismika_bce_ce_html( $title );
}, 20, 2 );

/**
 * The Sitemap page is Rank Math's HTML sitemap ([rank_math_html_sitemap];
 * Site Setup step "html_sitemap" switches it on and puts the shortcode on
 * the page). The shortcode of the SEO plugin used before Rank Math
 * ([wpseo_html_sitemap]) draws Rank Math's map too. Only while Rank Math,
 * its Sitemap module or its HTML sitemap is off does the theme draw its own
 * list (pages, then every subject with its articles, A to Z), so the page
 * is never empty. 3.0.2.
 */
function bismika_html_sitemap() {
	if ( shortcode_exists( 'rank_math_html_sitemap' ) ) {
		$rm = do_shortcode( '[rank_math_html_sitemap]' );
		if ( '' !== trim( wp_strip_all_tags( $rm ) ) ) {
			return $rm;
		}
	}
	$out   = '<div class="bismika-sitemap">';
	$pages = get_pages( array( 'sort_column' => 'menu_order,post_title' ) );
	if ( $pages ) {
		$out .= '<h2 class="no-toc">' . esc_html__( 'Pages', 'bismika' ) . '</h2><ul class="bismika-sitemap__list">';
		foreach ( $pages as $p ) {
			$out .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
		}
		$out .= '</ul>';
	}
	foreach ( get_categories( array( 'hide_empty' => true, 'orderby' => 'name' ) ) as $cat ) {
		$ids = get_posts( array( 'category__in' => array( $cat->term_id ), 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC', 'fields' => 'ids', 'no_found_rows' => true ) );
		if ( ! $ids ) {
			continue;
		}
		$out .= '<h2 class="no-toc"><a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></h2><ul class="bismika-sitemap__list">';
		foreach ( $ids as $id ) {
			$out .= '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></li>';
		}
		$out .= '</ul>';
	}
	return $out . '</div>';
}
add_action( 'init', static function () {
	/* Rank Math answers [wpseo_html_sitemap] with an empty box when its HTML sitemap is off; ours asks Rank Math first. */
	remove_shortcode( 'wpseo_html_sitemap' );
	add_shortcode( 'wpseo_html_sitemap', 'bismika_html_sitemap' );
	add_shortcode( 'bismika_sitemap', 'bismika_html_sitemap' );
}, 99 );

/*
 * Tags the reader guides use to pick their articles ("start here:
 * muslims") are working labels: they stay off the article's tag list and
 * the tag clouds.
 */
function bismika_is_working_tag( $term ) {
	return $term instanceof WP_Term && 'post_tag' === $term->taxonomy && 0 === stripos( $term->name, 'start here' );
}
add_filter( 'get_the_terms', static function ( $terms, $post_id, $taxonomy ) {
	if ( is_admin() || 'post_tag' !== $taxonomy || ! is_array( $terms ) ) {
		return $terms;
	}
	return array_values( array_filter( $terms, static function ( $t ) {
		return ! bismika_is_working_tag( $t );
	} ) );
}, 10, 3 );
add_filter( 'get_terms', static function ( $terms, $taxonomies, $args = array() ) {
	/* A lookup by slug, name or id (the guides find their tag this way) is left alone. */
	if ( is_admin() || ! is_array( $terms ) || ! in_array( 'post_tag', (array) $taxonomies, true ) || ! empty( $args['slug'] ) || ! empty( $args['name'] ) || ! empty( $args['include'] ) || ! empty( $args['term_taxonomy_id'] ) ) {
		return $terms;
	}
	return array_values( array_filter( $terms, static function ( $t ) {
		return ! bismika_is_working_tag( $t );
	} ) );
}, 10, 3 );

/*
 * Akismet's privacy line ("This site uses Akismet to reduce spam…") prints
 * after the comment form, outside its card. It moves inside the form, under
 * the Post Comment button, as a quiet note with a shield; the wording and
 * link stay Akismet's own.
 */
add_action( 'wp', static function () {
	if ( ! class_exists( 'Akismet' ) || ! has_action( 'comment_form_after', array( 'Akismet', 'display_comment_form_privacy_notice' ) ) ) {
		return;
	}
	remove_action( 'comment_form_after', array( 'Akismet', 'display_comment_form_privacy_notice' ) );
	add_filter( 'comment_form_submit_field', static function ( $field ) {
		ob_start();
		Akismet::display_comment_form_privacy_notice();
		$note = trim( (string) ob_get_clean() );
		if ( '' === $note ) {
			return $field;
		}
		$note = preg_replace( '/^<p class="akismet_comment_form_privacy_notice">/', '<p class="akismet_comment_form_privacy_notice bismika-spam-note">', $note );
		return $field . $note;
	} );
} );

/*
 * Italics or bold left open in an older article ran on to its end: an
 * <em> opened in one paragraph and never closed carried into every
 * paragraph after it. Each paragraph, list item, heading, cell and caption
 * now closes what it opens, and a closing tag with nothing to close is
 * dropped.
 *
 * 3.0.41: only the inline tags are touched (force_balance_tags() also
 * dropped the </ul> or </blockquote> it found unmatched), and a paragraph
 * is never read past the start or end of a block. Older articles indent a
 * quotation with <ul><em>...</em></ul> across several paragraphs; wpautop
 * leaves the last one open, and the match used to run into the next
 * paragraph and throw away the </em></ul>, so the rest of the article sat
 * inside the list ("The Authentic Gospel of Jesus", "The Historical
 * Development of the Trinity").
 */
function bismika_balance_inline( $html ) {
	if ( ! preg_match( '~<(?:em|i|strong|b|u)\b~i', (string) $html ) ) {
		return $html;
	}
	return preg_replace_callback(
		'~(<(p|li|h[1-6]|td|th|figcaption|dd|dt)\b[^>]*>)((?:(?!</?(?:p|li|ul|ol|blockquote|div|h[1-6]|table|tr|td|th|figure|figcaption|section|dl|dd|dt|pre)\b).)*?)(</\2>)~is',
		static function ( $m ) {
			return $m[1] . bismika_balance_inline_tags( $m[3] ) . $m[4];
		},
		(string) $html
	);
}

/** Close the italics, bold and underline a run of text opens, and drop the closings with nothing to close. */
function bismika_balance_inline_tags( $inner ) {
	if ( ! preg_match( '~</?(?:em|i|strong|b|u)\b~i', $inner ) ) {
		return $inner;
	}
	$stack = array();
	$out   = preg_replace_callback( '~<(/?)(em|i|strong|b|u)(\s[^>]*)?>~i', static function ( $t ) use ( &$stack ) {
		$name = strtolower( $t[2] );
		if ( '' === $t[1] ) {
			$stack[] = $name;
			return $t[0];
		}
		$at = array_search( $name, array_reverse( $stack, true ), true );
		if ( false === $at ) {
			return ''; // nothing to close
		}
		/* Close what was opened inside it first, as a browser would. */
		$close = '';
		for ( $i = count( $stack ) - 1; $i > $at; $i-- ) {
			$close .= '</' . $stack[ $i ] . '>';
		}
		$stack = array_slice( $stack, 0, $at );
		return $close . $t[0];
	}, $inner );
	foreach ( array_reverse( $stack ) as $name ) {
		$out .= '</' . $name . '>';
	}
	return $out;
}
add_filter( 'the_content', 'bismika_balance_inline', 99 );

/*
 * Older articles wrote logic and Greek with the Windows "Symbol" font
 * (<font face=Symbol>É</font> for ⊃). Browsers without that font show the
 * plain letter, so the text is turned into the Unicode characters meant.
 */
function bismika_symbol_font( $html ) {
	if ( false === stripos( (string) $html, 'symbol' ) ) {
		return $html;
	}
	/* The same article names the sign in its running text: "the so-called horseshoe 'É'". */
	$html = preg_replace( '~(horseshoe["”]?\s*[\'‘]?)(?:&Eacute;|É)~u', '$1⊃', (string) $html );
	static $map = null;
	if ( null === $map ) {
		$map = array(
			'É' => '⊃', 'Ì' => '⊂', 'Ê' => '⊇', 'Í' => '⊆', 'Î' => '∈', 'Ï' => '∉', 'Ç' => '∩', 'È' => '∪',
			'Ø' => '¬', 'Ù' => '∧', 'Ú' => '∨', 'Û' => '⇔', 'Ü' => '⇐', 'Ý' => '⇑', 'Þ' => '⇒', 'ß' => '⇓',
			'®' => '→', '¬' => '←', '«' => '↔', '­' => '↑', '¯' => '↓', 'º' => '≡', '»' => '≈', '¹' => '≠',
			'£' => '≤', '³' => '≥', '¥' => '∞', '±' => '±', '´' => '×', '¸' => '÷', '\\' => '∴', '"' => '∀', '$' => '∃',
			'Æ' => '∅', 'Ñ' => '∇', 'Ð' => '∠', 'Ö' => '√', 'å' => '∑', 'Õ' => '∏', 'ò' => '∫',
		);
		$greek = array_combine( str_split( 'abgdezhqiklmnxoprstufcywjvJ' ), preg_split( '//u', 'αβγδεζηθικλμνξοπρστυφχψωϕϖϑ', -1, PREG_SPLIT_NO_EMPTY ) );
		$upper = array_combine( str_split( 'ABGDEZHQIKLMNXOPRSTUFCYW' ), preg_split( '//u', 'ΑΒΓΔΕΖΗΘΙΚΛΜΝΞΟΠΡΣΤΥΦΧΨΩ', -1, PREG_SPLIT_NO_EMPTY ) );
		$map  += $greek + $upper;
	}
	return preg_replace_callback( '~<font\s+face=["\']?symbol["\']?\s*>(.*?)</font>~is', static function ( $m ) use ( $map ) {
		$text = html_entity_decode( $m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$out  = '';
		foreach ( preg_split( '//u', $text, -1, PREG_SPLIT_NO_EMPTY ) as $ch ) {
			$out .= isset( $map[ $ch ] ) ? $map[ $ch ] : $ch;
		}
		return '<span class="bismika-symbol">' . esc_html( $out ) . '</span>';
	}, (string) $html );
}
add_filter( 'the_content', 'bismika_symbol_font', 9 );

/*
 * A picture shown twice (3.0.2). When an article's own picture also stands
 * in its text (a book review's cover, a portrait of the person written
 * about), the article page shows it once, where the author placed it, and
 * the frame at the top is left out. Cards, the home page and social
 * previews keep the picture.
 */
function bismika_featured_in_text( $post_id ) {
	$thumb = (int) get_post_thumbnail_id( $post_id );
	if ( ! $thumb ) {
		return false;
	}
	$file = (string) get_post_meta( $thumb, '_wp_attached_file', true );
	if ( '' === $file ) {
		return false;
	}
	$stem    = preg_replace( '/\.(webp|avif|jpe?g|png|gif)$/i', '', basename( $file ) );
	$content = (string) get_post_field( 'post_content', $post_id, 'raw' );
	return false !== strpos( $content, 'wp-image-' . $thumb . '"' )
		|| false !== strpos( $content, '"id":' . $thumb . ',' ) || false !== strpos( $content, '"id":' . $thumb . '}' )
		|| (bool) preg_match( '~/' . preg_quote( $stem, '~' ) . '(?:-\d+x\d+)?\.(?:webp|avif|jpe?g|png|gif)~i', $content );
}
add_filter( 'render_block_core/post-featured-image', static function ( $html, $block, $instance = null ) {
	if ( is_admin() || ! is_singular( 'post' ) || false === strpos( (string) ( $block['attrs']['className'] ?? '' ), 'bismika-article__image' ) ) {
		return $html;
	}
	$id = ( $instance instanceof WP_Block && ! empty( $instance->context['postId'] ) ) ? (int) $instance->context['postId'] : get_queried_object_id();
	return ( $id === get_queried_object_id() && bismika_featured_in_text( $id ) ) ? '' : $html;
}, 10, 3 );

/*
 * Pictures without a description (3.0.2). Screen readers and search
 * engines read an image's alt text; 179 articles had pictures with none.
 * The library record's own text is used first, then its title when the
 * title reads as words, then the file's name, which 3.0.1 made
 * descriptive ("thoracic-aorta-viewed-from-the-left"). Site Setup step
 * "alts" writes the same into the library so cards and previews have it.
 */
function bismika_alt_words_from_file( $file ) {
	$stem = preg_replace( '/\.(webp|avif|jpe?g|png|gif|svg)$/i', '', basename( (string) $file ) );
	$stem = preg_replace( '/-(?:\d+x\d+|scaled|\d{1,2})$/', '', $stem );
	$stem = preg_replace( '/-(?:\d+x\d+|scaled|\d{1,2})$/', '', $stem );
	$text = trim( preg_replace( '/[\s_-]+/', ' ', $stem ) );
	if ( '' === $text || ! preg_match( '/[a-z]{3}/i', $text ) || preg_match( '/^(?:img|dsc|image|screenshot|photo|maxresdefault|untitled)\b/i', $text ) ) {
		return '';
	}
	return ucfirst( $text );
}

/** Whether a description is only a file name ("sura-fatiha.png", "rp_aqsa1"). */
function bismika_alt_is_filename( $alt ) {
	$alt = trim( (string) $alt );
	return (bool) preg_match( '/\.(?:jpe?g|png|gif|webp|avif|svg)$/i', $alt ) || (bool) preg_match( '/^(?:rp_|img_|dsc_?|image\d|screenshot)/i', $alt ) || false !== strpos( $alt, '_' ) || ( false === strpos( $alt, ' ' ) && (bool) preg_match( '/[-\d]/', $alt ) );
}

/** Whether a library title reads as words rather than a file name. */
function bismika_alt_title_usable( $title ) {
	$title = trim( wp_strip_all_tags( (string) $title ) );
	return '' !== $title && false !== strpos( $title, ' ' ) && false === strpos( $title, '_' ) && ! preg_match( '/\.(?:jpe?g|png|gif|webp|avif)$/i', $title ) && ! preg_match( '/^(?:rp_|img|dsc|image|screenshot|cropped)/i', $title );
}

/**
 * 3.0.173: the written description of a picture, by its file's name
 * (inc/data/image-alts.json), for pictures whose alt was empty, a file name
 * or a single word.
 */
function bismika_alt_from_map( $path ) {
	static $map = null;
	if ( null === $map ) {
		$file = BISMIKA_DIR . '/inc/data/image-alts.json';
		$map  = is_readable( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	$base = basename( (string) wp_parse_url( (string) $path, PHP_URL_PATH ) );
	return isset( $map[ $base ] ) ? (string) $map[ $base ] : '';
}

/** Whether an alt describes the picture: three words or more, not a file name. */
function bismika_alt_is_poor( $alt ) {
	$alt = trim( html_entity_decode( (string) $alt, ENT_QUOTES, 'UTF-8' ) );
	return '' === $alt || bismika_alt_is_filename( $alt ) || str_word_count( $alt ) < 3 || (bool) preg_match( '/^(?:figure|image|photo|picture)\s*\d*$/i', $alt );
}

/** The description for a library image: its alt, the written description, a readable title, or its file's name. */
function bismika_alt_for_attachment( $id ) {
	$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	if ( '' !== $alt && ! bismika_alt_is_poor( $alt ) ) {
		return $alt;
	}
	$mapped = bismika_alt_from_map( (string) get_post_meta( $id, '_wp_attached_file', true ) );
	if ( '' !== $mapped ) {
		return $mapped;
	}
	if ( '' !== $alt && ! bismika_alt_is_filename( $alt ) ) {
		return $alt;
	}
	$title = get_the_title( $id );
	if ( bismika_alt_title_usable( $title ) ) {
		return trim( wp_strip_all_tags( $title ) );
	}
	return bismika_alt_words_from_file( (string) get_post_meta( $id, '_wp_attached_file', true ) );
}

add_filter( 'wp_get_attachment_image_attributes', static function ( $attr, $attachment ) {
	if ( ( ! isset( $attr['alt'] ) || '' === trim( (string) $attr['alt'] ) ) && $attachment instanceof WP_Post ) {
		$alt = bismika_alt_for_attachment( $attachment->ID );
		if ( '' !== $alt ) {
			$attr['alt'] = $alt;
		}
	}
	return $attr;
}, 20, 2 );

add_filter( 'the_content', static function ( $html ) {
	if ( false === stripos( (string) $html, '<img' ) ) {
		return $html;
	}
	return preg_replace_callback( '~<img\b[^>]*>~i', static function ( $m ) {
		$tag = $m[0];
		if ( false !== strpos( $tag, 'tombstone' ) ) {
			return $tag; // The end mark is decorative: its empty alt is correct.
		}
		$has = preg_match( '~\balt=(["\'])\s*([^"\']*\S[^"\']*)\1~i', $tag, $h ) ? $h[2] : '';
		if ( '' !== $has && ! bismika_alt_is_poor( $has ) ) {
			return $tag;
		}
		$alt = preg_match( '~\bsrc=(["\'])([^"\']+)\1~i', $tag, $s0 ) ? bismika_alt_from_map( $s0[2] ) : '';
		if ( '' === $alt && '' !== $has && ! bismika_alt_is_filename( html_entity_decode( $has ) ) ) {
			return $tag;
		}
		if ( '' === $alt && preg_match( '~wp-image-(\d+)~', $tag, $id ) ) {
			$alt = bismika_alt_for_attachment( (int) $id[1] );
		}
		if ( '' === $alt && preg_match( '~\bsrc=(["\'])([^"\']+)\1~i', $tag, $src ) ) {
			$alt = bismika_alt_words_from_file( wp_parse_url( $src[2], PHP_URL_PATH ) );
		}
		if ( '' === $alt ) {
			return $tag;
		}
		$tag = preg_replace( '~\s+alt=(["\'])[^"\']*\1~i', '', $tag );
		return preg_replace( '~^<img\b~i', '<img alt="' . esc_attr( $alt ) . '"', $tag );
	}, (string) $html );
}, 999 ); // Last: the image and lightbox filters rebuild tags.

/*
 * Markup from the 1990s site (3.0.2), rewritten as the article is drawn:
 * - <font face="Courier New"> marked a critic's words: the theme's critic
 *   face (Special Elite), as span.bismika-critic;
 * - <font size=-1> is <small>; other <font> tags (size, colour) are dropped
 *   and their words kept (Symbol was handled by bismika_symbol_font());
 * - <center> is div.bismika-center, and the paragraph wrapped around it
 *   by the old editor is opened and closed around it instead;
 * - empty paragraphs and empty list items (left by converters) go, and a
 *   list left with no items goes with them.
 */
function bismika_legacy_markup( $html ) {
	$html = (string) $html;
	if ( false !== stripos( $html, '<font' ) ) {
		$html = preg_replace_callback( '~<font\b([^>]*)>(.*?)</font>~is', static function ( $m ) {
			$attrs = $m[1];
			if ( preg_match( '~face\s*=\s*["\']?[^"\'>]*courier~i', $attrs ) ) {
				return '<span class="bismika-critic">' . $m[2] . '</span>';
			}
			if ( preg_match( '~size\s*=\s*["\']?-\d~i', $attrs ) ) {
				return '<small>' . $m[2] . '</small>';
			}
			return $m[2];
		}, $html );
		/* Nested or unclosed tags left over. */
		$html = preg_replace( '~</?font\b[^>]*>~i', '', $html );
	}
	if ( false !== stripos( $html, '<center' ) ) {
		$html = preg_replace( '~<p\b[^>]*>\s*(<center\b)~i', '$1', $html );
		$html = preg_replace( '~(</center>)\s*</p>~i', '$1', $html );
		$html = preg_replace( '~<center\b[^>]*>~i', '<div class="bismika-center">', $html );
		$html = str_ireplace( '</center>', '</div>', $html );
		$html = preg_replace( '~(<div class="bismika-center">)\s*(?:</p>|<br\s*/?>)+~i', '$1', $html );
	}
	$blank = '(?:\s|&nbsp;|&#160;|&#xA0;|<br\s*/?>|\x{00A0})*';
	/* Repeated: a nested list emptied in one pass leaves its parent item empty for the next. */
	for ( $i = 0; $i < 4; $i++ ) {
		$before = $html;
		$html   = preg_replace( '~<p\b[^>]*>' . $blank . '</p>~iu', '', $html );
		$html   = preg_replace( '~<li\b[^>]*>' . $blank . '</li>~iu', '', $html );
		$html   = preg_replace( '~<(ul|ol)\b[^>]*>\s*</\1>~i', '', $html );
		if ( $before === $html ) {
			break;
		}
	}
	return $html;
}
add_filter( 'the_content', 'bismika_legacy_markup', 98 ); // After the other repairs, which can leave a paragraph or item empty.

/*
 * Rank Math's HTML sitemap, drawn as the site's index (3.0.2). Rank Math
 * supplies the entries (its settings decide what is listed); the theme
 * arranges them: figures for each kind, a filter box, the articles A to Z
 * under a letter bar, pages and videos as tiles, and each subject as a card
 * with its sub-subjects. Styles: assets/css/single.css; filter:
 * assets/js/sitemap.js.
 */

/** Entries of one Rank Math section: url, title, date. */
function bismika_rm_sitemap_items( $html ) {
	$items = array();
	preg_match_all( '~<a href="([^"]+)" class="rank-math-html-sitemap__link">(.*?)</a>(?:\s*<span class="rank-math-html-sitemap__date">\s*\(?(.*?)\)?\s*</span>)?~s', (string) $html, $m, PREG_SET_ORDER );
	foreach ( $m as $x ) {
		$items[] = array( 'url' => html_entity_decode( $x[1], ENT_QUOTES, 'UTF-8' ), 'title' => trim( $x[2] ), 'date' => isset( $x[3] ) ? trim( $x[3] ) : '' );
	}
	return $items;
}

/** The letter a title files under: its first letter, ignoring quotes and marks; digits under #. */
function bismika_rm_sitemap_letter( $title ) {
	$plain = remove_accents( html_entity_decode( wp_strip_all_tags( $title ), ENT_QUOTES, 'UTF-8' ) );
	if ( preg_match( '/[A-Za-z0-9]/', $plain, $c ) ) {
		return ctype_digit( $c[0] ) ? '#' : strtoupper( $c[0] );
	}
	return '#';
}

function bismika_rm_sitemap_entry( array $it, $with_date = true ) {
	return '<li class="bm-index__item" data-title="' . esc_attr( strtolower( remove_accents( html_entity_decode( wp_strip_all_tags( $it['title'] ), ENT_QUOTES, 'UTF-8' ) ) ) ) . '"><a class="bm-index__link" href="' . esc_url( $it['url'] ) . '">' . wp_kses( $it['title'], array() ) . '</a>'
		. ( $with_date && '' !== $it['date'] ? '<span class="bm-index__date">' . esc_html( $it['date'] ) . '</span>' : '' ) . '</li>';
}

function bismika_tidy_rm_sitemap( $html ) {
	$html = (string) $html;
	if ( false === strpos( $html, 'rank-math-html-sitemap__section' ) ) {
		return $html;
	}
	preg_match_all( '~<div class="rank-math-html-sitemap__section ([^"]*)">\s*<h2 class="rank-math-html-sitemap__title">(.*?)</h2>(.*?)(?=<div class="rank-math-html-sitemap__section|</div>\s*$)~s', $html, $secs, PREG_SET_ORDER );
	if ( ! $secs ) {
		return $html;
	}
	$names = array(
		'post'     => __( 'Articles', 'bismika' ),
		'page'     => __( 'Pages', 'bismika' ),
		'category' => __( 'Subjects', 'bismika' ),
		'post_tag' => __( 'Tags', 'bismika' ),
	);
	$figures = '';
	$body    = '';
	foreach ( $secs as $sec ) {
		$kind = preg_match( '~rank-math-html-sitemap__section--(?!post-type|taxonomy)([a-z0-9_-]+)~', $sec[1], $k ) ? $k[1] : sanitize_title( wp_strip_all_tags( $sec[2] ) );
		$tax  = false !== strpos( $sec[1], '--taxonomy' );
		$name = $names[ $kind ] ?? trim( wp_strip_all_tags( $sec[2] ) );
		$id   = 'sitemap-' . sanitize_title( $name );
		$n    = substr_count( $sec[3], 'rank-math-html-sitemap__item' );
		/*
		 * 3.0.34: the Glossary has an index of its own (/glossary/, A to Z with
		 * its kinds), linked in the footer's site pages; the Sitemap neither
		 * lists its terms nor shows a card for it.
		 */
		if ( ! $tax && 'glossary' === $kind ) {
			continue;
		}
		$figures .= '<a class="bm-index__figure" href="#' . esc_attr( $id ) . '"><span class="bm-index__num">' . number_format_i18n( $n ) . '</span><span class="bm-index__label">' . esc_html( $name ) . '</span></a>';

		$body .= '<section class="bm-index__section bm-index__section--' . esc_attr( $kind ) . '" id="' . esc_attr( $id ) . '"><h2 class="bm-index__title">' . esc_html( $name ) . '</h2>';
		if ( $tax ) {
			/* Subjects: each top-level item, with its sub-subjects, is a card. */
			$tree = preg_replace( '~^\s*<ul class="rank-math-html-sitemap__list">|</ul>\s*$~', '', trim( $sec[3] ) );
			$tree = str_replace( array( 'rank-math-html-sitemap__list', 'rank-math-html-sitemap__item', 'rank-math-html-sitemap__link' ), array( 'bm-index__sub', 'bm-index__subitem', 'bm-index__sublink' ), $tree );
			$body .= '<ul class="bm-index__cards">' . $tree . '</ul>';
		} elseif ( 'post' === $kind || $n > 40 ) {
			$items = bismika_rm_sitemap_items( $sec[3] );
			usort( $items, static function ( $a, $b ) {
				$clean = static function ( $t ) {
					return strtolower( preg_replace( '/^[^a-z0-9]+/i', '', remove_accents( html_entity_decode( wp_strip_all_tags( $t ), ENT_QUOTES, 'UTF-8' ) ) ) );
				};
				return strnatcmp( $clean( $a['title'] ), $clean( $b['title'] ) );
			} );
			$groups = array();
			foreach ( $items as $it ) {
				$groups[ bismika_rm_sitemap_letter( $it['title'] ) ][] = $it;
			}
			$letters = '<nav class="bm-index__letters" aria-label="' . esc_attr__( 'Titles by letter', 'bismika' ) . '">';
			foreach ( array_merge( array( '#' ), range( 'A', 'Z' ) ) as $l ) {
				$slug     = '#' === $l ? 'num' : strtolower( $l );
				$letters .= isset( $groups[ $l ] ) ? '<a href="#' . esc_attr( $id . '-' . $slug ) . '">' . esc_html( $l ) . '</a>' : '<span aria-hidden="true">' . esc_html( $l ) . '</span>';
			}
			$body .= $letters . '</nav>';
			if ( isset( $groups['#'] ) ) {
				$groups = array( '#' => $groups['#'] ) + array_diff_key( $groups, array( '#' => 1 ) );
			}
			foreach ( $groups as $l => $list ) {
				$body .= '<div class="bm-index__group" id="' . esc_attr( $id . '-' . ( '#' === $l ? 'num' : strtolower( $l ) ) ) . '"><span class="bm-index__letter" aria-hidden="true">' . esc_html( $l ) . '</span><ul class="bm-index__list">';
				foreach ( $list as $it ) {
					$body .= bismika_rm_sitemap_entry( $it );
				}
				$body .= '</ul></div>';
			}
		} else {
			$body .= '<ul class="bm-index__tiles">';
			foreach ( bismika_rm_sitemap_items( $sec[3] ) as $it ) {
				$body .= bismika_rm_sitemap_entry( $it, false );
			}
			$body .= '</ul>';
		}
		$body .= '</section>';
	}
	wp_enqueue_script( 'bismika-sitemap', BISMIKA_URI . '/assets/js/sitemap.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	$find = '<div class="bm-index__find"><label class="screen-reader-text" for="bm-index-q">' . esc_html__( 'Find a title', 'bismika' ) . '</label>'
		. '<input id="bm-index-q" class="bm-index__q" type="search" placeholder="' . esc_attr__( 'Find a title, a verse, a critic…', 'bismika' ) . '" autocomplete="off">'
		. '<p class="bm-index__none" hidden>' . esc_html__( 'No title matches. Try fewer words, or search the whole site.', 'bismika' ) . '</p></div>';
	return '<div class="rank-math-html-sitemap bm-index"><div class="bm-index__head"><div class="bm-index__figures">' . $figures . '</div>' . $find . '</div>' . $body . '</div>';
}
add_filter( 'do_shortcode_tag', static function ( $out, $tag ) {
	return in_array( $tag, array( 'rank_math_html_sitemap', 'wpseo_html_sitemap', 'bismika_sitemap' ), true ) ? bismika_tidy_rm_sitemap( $out ) : $out;
}, 20, 2 );

/**
 * Captions set like a journal's (3.0.15): the credit ("Photo by …",
 * "Source: …", "Courtesy of …") is split from the caption so it can be set
 * on its own line in small capitals (assets/css/single.css). Works on block
 * captions and on the classic [caption] markup.
 *
 * @param string $html Article HTML.
 * @return string
 */
function bismika_caption_credits( $html ) {
	if ( false === stripos( (string) $html, 'caption' ) ) {
		return $html;
	}
	$credit = '~(?<=^|[\s>(.;:,\x{2014}\x{2013}|-])((?:Photo(?:graph)?|Image|Picture|Illustration|Map|Painting|Engraving|Drawing)(?:\s+by\b|\s*:)|Source\s*:|Credit\s*:|Courtesy(?:\s+of)?\b|Public domain\b|CC\s+BY\b)~iu';
	return preg_replace_callback(
		'~(<(figcaption|p|dd)\b[^>]*class="[^"]*(?:wp-element-caption|wp-caption-text|gallery-caption)[^"]*"[^>]*>|<figcaption\b[^>]*>)(.*?)(</\2>|</figcaption>)~is',
		static function ( $m ) use ( $credit ) {
			$inner = $m[3];
			if ( false !== strpos( $inner, 'bismika-fig__credit' ) ) {
				return $m[0];
			}
			if ( preg_match( $credit, $inner, $c, PREG_OFFSET_CAPTURE ) ) {
				$at = $c[1][1];
			} elseif ( preg_match( '~\b(CC0|CC[ -]BY(?:-[A-Z]{2})*|Public domain|PD-[A-Za-z]+)\b~u', wp_strip_all_tags( $inner ) ) && preg_match( '~\b(CC0|CC[ -]BY|Public domain|PD-)~u', $inner, $l, PREG_OFFSET_CAPTURE ) ) {
				/* A licence with no "Photo by": the credit is the sentence that carries it. */
				$head = substr( $inner, 0, $l[1][1] );
				$dot  = max( strrpos( $head, '. ' ), strrpos( $head, '.<' ) );
				$at   = false === $dot || 0 === $dot ? 0 : $dot + 1;
				while ( $at < strlen( $inner ) && ' ' === $inner[ $at ] ) {
					$at++;
				}
			} else {
				return $m[0];
			}
			$before = substr( $inner, 0, $at );
			/* Never split inside a tag or a link. */
			if ( substr_count( $before, '<' ) !== substr_count( $before, '>' ) || preg_match_all( '~<a\b~i', $before ) !== preg_match_all( '~</a>~i', $before ) ) {
				return $m[0];
			}
			$text = rtrim( $before, " \t\n\x0B\xC2\xA0|-—–(;,:" );
			$text = preg_replace( '~\(\s*$~', '', $text );
			$cred = rtrim( substr( $inner, $at ), ' )' );
			$cred = bismika_credit_source( $cred );
			$out  = ( '' !== trim( wp_strip_all_tags( $text ) ) ? '<span class="bismika-fig__text">' . $text . '</span>' : '' ) . '<span class="bismika-fig__credit">' . $cred . '</span>';
			return $m[1] . $out . $m[4];
		},
		(string) $html
	);
}
/**
 * 3.0.174: a credit names the source, not the photographer (owner's order):
 * "Photo by Maor Attias on Pexels" and "Photo: Maor Attias / Pexels" read
 * "Pexels"; a Commons credit keeps its licence ("Wikimedia Commons, CC BY-SA
 * 4.0"). The link to the photograph's own page, which names its author, stays.
 *
 * @param string $cred The credit (may hold a link).
 * @return string
 */
function bismika_credit_source( $cred ) {
	$src = 'Pexels|Pixabay|Unsplash|Flickr|Wikimedia Commons|Wikipedia Commons|Wikimedia|Wikipedia';
	return (string) preg_replace_callback(
		'~(?:Photo(?:graph)?|Image|Picture|Illustration|Painting|Map|Drawing|Engraving)(?:\s+by\s+[^<]*?\s+(?:on|from|via|at)\s+|\s*:\s*[^<]*?\s*(?:/|,|\x{2013}|-|\bon\b|\bvia\b|\bfrom\b)\s*)(' . $src . ')\b~iu',
		static function ( $m ) {
			$name = strtolower( $m[1] );
			return 0 === strpos( $name, 'wiki' ) ? 'Wikimedia Commons' : $m[1];
		},
		(string) $cred
	);
}

add_filter( 'the_content', 'bismika_caption_credits', 30 ); // After do_shortcode (11) builds the classic captions.

/**
 * 3.0.173: a figure whose caption is only a credit ("Photo by … on Pixabay")
 * gains the picture's own description before it: the written caption for
 * its file, else its alt text, so a caption always says what is shown.
 *
 * @param string $html Article HTML.
 * @return string
 */
function bismika_caption_describe( $html ) {
	if ( false === stripos( (string) $html, '<figcaption' ) ) {
		return $html;
	}
	$credit = '~^\s*(?:<a\b[^>]*>\s*)?(?:Photo(?:graph)?|Image|Picture|Illustration)\s+by\b.*?(?:</a>)?\s*\.?\s*$~is';
	return preg_replace_callback(
		'~(<figure\b[^>]*>)((?:(?!</figure>).)*?<img\b[^>]*>(?:(?!</figure>).)*?)(<figcaption\b[^>]*>)(.*?)(</figcaption>)~is',
		static function ( $m ) use ( $credit ) {
			if ( ! preg_match( $credit, $m[4] ) || false !== strpos( $m[4], 'bismika-fig__text' ) ) {
				return $m[0];
			}
			$text = '';
			if ( preg_match( '/<img\b[^>]*\bsrc=(["\'])(.*?)\1/is', $m[2], $src ) && function_exists( 'bismika_written_captions' ) ) {
				$map  = bismika_written_captions();
				$key  = bismika_caption_key( $src[2] );
				$text = isset( $map[ $key ] ) ? (string) $map[ $key ] : '';
			}
			if ( '' === $text && preg_match( '/<img\b[^>]*\balt=(["\'])(.*?)\1/is', $m[2], $alt ) ) {
				$text = trim( html_entity_decode( wp_strip_all_tags( $alt[2] ), ENT_QUOTES, 'UTF-8' ) );
			}
			if ( '' === $text ) {
				return $m[0];
			}
			return $m[1] . $m[2] . $m[3] . esc_html( rtrim( $text, ' .' ) ) . '. ' . $m[4] . $m[5];
		},
		(string) $html
	);
}
add_filter( 'the_content', 'bismika_caption_describe', 29 ); // Before the credit is split off (30).

/**
 * Notes about the writer and the source, set like a journal's (3.0.15).
 *
 * Older articles carry them in <div class="author"> (31 articles) or, once,
 * as an italic line after the closing mark. At the top of an article such a
 * note says where the piece comes from (a source note under the title); at
 * the end it says who wrote it or where it first appeared (an author note).
 * Each becomes an <aside> with a small-capitals label; the styles are in
 * assets/css/single.css and print.css. Nothing is stored: it is drawn so.
 *
 * @param string $html Article HTML, before shortcodes and paragraphs (priority 8).
 * @return string
 */
function bismika_author_notes( $html ) {
	$html = (string) $html;
	if ( false === stripos( $html, 'class="author' ) && false === strpos( $html, '[closing_mark]' ) ) {
		return $html;
	}
	$label = static function ( $text, $top ) {
		$t = wp_strip_all_tags( $text );
		if ( $top && preg_match( '~\b(pp?\.\s*\d|vol\.\s*\d|ISBN|the muslim world|journal of)~i', $t ) ) {
			return __( 'Source', 'bismika' );
		}
		if ( preg_match( '~\b(this is the text|speech|delivered|presented (?:this|the|a) (?:paper|lecture|talk)|address(?:ed)? (?:to|at|delivered))\b~i', $t ) ) {
			return __( 'Note', 'bismika' );
		}
		if ( preg_match( '~\b(first published|originally published|was published|published (?:in|at|on)|reproduced from|reprinted|taken from|excerpt(?:ed)? from|chapter \d|journal of|based on|the muslim world|islamic studies|review of)\b~i', $t ) || preg_match( '~\b(pp?\.\s*\d|vol\.\s*\d|ISBN)|\bin:\s~i', $t ) ) {
			return $top ? __( 'Source', 'bismika' ) : __( 'First published', 'bismika' );
		}
		return __( 'About the author', 'bismika' );
	};
	$aside = static function ( $inner, $top ) use ( $label ) {
		$kind = $top ? 'source' : 'author';
		return "\n\n" . '<aside class="bismika-note-card bismika-note-card--' . $kind . '"><div class="bismika-note-card__label">' . esc_html( $label( $inner, $top ) ) . '</div><div class="bismika-note-card__text">' . trim( $inner ) . '</div></aside>' . "\n\n";
	};
	$html = preg_replace_callback(
		'~<div\b[^>]*class="(?:[^"]*\s)?author(?:\s[^"]*)?"[^>]*>(.*?)</div>~is',
		static function ( $m ) use ( $html, $aside ) {
			$at     = strpos( $html, $m[0] );
			$before = trim( preg_replace( '~\[[^\]]+\]~', '', wp_strip_all_tags( substr( $html, 0, (int) $at ) ) ) );
			return $aside( $m[1], mb_strlen( $before ) < 40 );
		},
		$html
	);
	/* An italic line about the writer straight after the closing mark. */
	$html = preg_replace_callback(
		'~(\[closing_mark\]\s*(?:</p>)?\s*)(?:<p>\s*)?<(em|i)>\s*((?:The author|The writer|This (?:article|paper|essay|speech)|First published|Originally published|Reproduced|[A-Z][\w.\'’-]+(?:\s+[A-Z][\w.\'’-]+){0,4}\s+(?:is|was)\s+(?:a|an|the)\b)[^<]{10,600})</\2>\s*(?:</p>)?~u',
		static function ( $m ) use ( $aside ) {
			return $m[1] . $aside( $m[3], false );
		},
		$html
	);
	return $html;
}
add_filter( 'the_content', 'bismika_author_notes', 8 );

/**
 * How a featured picture sits in the theme's frames (3.0.15). An attachment
 * may carry _bismika_frame: fit ("cover" or "contain"), position (CSS
 * object-position, such as "50% 100%") and background (a hex colour shown
 * around a contained picture). A portrait on a flat background, for
 * instance, is shown whole and centred in the wide frames instead of being
 * cut. Set by Site Setup from inc/data/featured.json.
 *
 * @param array $f Raw frame.
 * @return array Clean frame, or empty.
 */
function bismika_frame_clean( $f ) {
	$f   = (array) $f;
	$out = array();
	if ( isset( $f['fit'] ) && in_array( $f['fit'], array( 'cover', 'contain' ), true ) ) {
		$out['fit'] = $f['fit'];
	}
	if ( isset( $f['position'] ) && preg_match( '~^\d{1,3}% \d{1,3}%$~', (string) $f['position'] ) ) {
		$out['position'] = (string) $f['position'];
	}
	if ( isset( $f['background'] ) && sanitize_hex_color( (string) $f['background'] ) ) {
		$out['background'] = sanitize_hex_color( (string) $f['background'] );
	}
	return $out;
}

/** The inline style for an attachment's frame, or "". */
function bismika_frame_style( $attachment_id ) {
	$f = bismika_frame_clean( get_post_meta( (int) $attachment_id, '_bismika_frame', true ) );
	$s = '';
	if ( isset( $f['fit'] ) ) {
		$s .= 'object-fit:' . $f['fit'] . ';';
	}
	if ( isset( $f['position'] ) ) {
		$s .= 'object-position:' . $f['position'] . ';';
	}
	if ( isset( $f['background'] ) ) {
		$s .= 'background-color:' . $f['background'] . ';';
	}
	return $s;
}

/* Featured pictures: the frame on the <img>; under the article's own picture, its caption. */
add_filter( 'render_block_core/post-featured-image', static function ( $html, $block, $instance = null ) {
	$post_id = ( $instance instanceof WP_Block && ! empty( $instance->context['postId'] ) ) ? (int) $instance->context['postId'] : (int) get_the_ID();
	$att     = $post_id ? (int) get_post_thumbnail_id( $post_id ) : 0;
	if ( ! $att || '' === (string) $html ) {
		return $html;
	}
	$style = bismika_frame_style( $att );
	if ( '' !== $style ) {
		$html = preg_replace_callback( '~<img\b([^>]*)>~i', static function ( $m ) use ( $style ) {
			$a = $m[1];
			if ( preg_match( '~\sstyle="([^"]*)"~i', $a ) ) {
				$a = preg_replace( '~\sstyle="([^"]*)"~i', ' style="$1;' . esc_attr( $style ) . '"', $a, 1 );
			} else {
				$a .= ' style="' . esc_attr( $style ) . '"';
			}
			return '<img' . $a . '>';
		}, $html );
		$bg = bismika_frame_clean( get_post_meta( $att, '_bismika_frame', true ) );
		if ( ! empty( $bg['background'] ) ) {
			$html = preg_replace( '~^(<figure\b[^>]*?)(\sstyle="([^"]*)")?>~i', '$1 style="$3;background-color:' . esc_attr( $bg['background'] ) . '">', $html, 1 );
		}
	}
	$class = (string) ( $block['attrs']['className'] ?? '' );
	if ( false !== strpos( $class, 'bismika-article__image' ) && is_singular() && $post_id === get_queried_object_id() ) {
		$caption = trim( (string) wp_get_attachment_caption( $att ) );
		/* 3.0.87: a caption that is only a credit, or none, takes the written caption; else a description that reads as a title. */
		if ( function_exists( 'bismika_caption_compose' ) ) {
			$written = bismika_written_caption_for( $att );
			if ( '' === $written && function_exists( 'bismika_caption_from_alt' ) ) {
				$written = bismika_caption_from_alt( (string) get_post_meta( $att, '_wp_attachment_image_alt', true ) );
				/* 3.0.173: never a credit alone: the description as written, then the picture's title. */
				if ( '' === $written ) {
					$written = trim( wp_strip_all_tags( (string) get_post_meta( $att, '_wp_attachment_image_alt', true ) ) );
				}
				if ( '' === $written && ! preg_match( '~^(?:img|image|dsc|photo|pexels|pixabay)[\s_-]*\d|\.(?:jpe?g|png|webp|avif)$~i', (string) get_the_title( $att ) ) ) {
					$written = trim( wp_strip_all_tags( (string) get_the_title( $att ) ) );
				}
			}
			$caption = bismika_caption_compose( $caption, $written );
		}
		if ( '' !== $caption ) {
			/* After the frame, which has a fixed shape: a caption inside it would be cut. */
			$cap  = bismika_caption_credits( '<figcaption class="wp-element-caption">' . wp_kses_post( $caption ) . '</figcaption>' );
			$cap  = preg_replace( '~^<figcaption class="wp-element-caption">(.*)</figcaption>$~s', '<p class="bismika-article__caption">$1</p>', $cap );
			$html = $html . $cap;
		}
	}
	return $html;
}, 10, 3 );

/**
 * Card excerpts (3.0.16): at most 150 characters (Theme Options, Homepage,
 * 80 to 150), the "Read on" link included, cut at a whole word with an
 * ellipsis. Applies to every excerpt drawn by bismika_p_excerpt() (cards,
 * rows, the Opinions feature, the Polemics lead, archives, search, related
 * articles); the summary under an article's own title is left whole.
 *
 * @param string $text  Plain text of the excerpt.
 * @param string $more  The link text.
 * @param int    $limit Characters in all.
 * @return string Plain text, cut to fit with the link (no ellipsis when it already fits).
 */
function bismika_excerpt_cut( $text, $more, $limit ) {
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );
	$room = $limit - mb_strlen( ' ' . $more );
	if ( mb_strlen( $text ) <= $room ) {
		return $text;
	}
	$room -= 1; // The ellipsis.
	$cut   = mb_substr( $text, 0, $room + 1 );
	$cut   = preg_replace( '/\s+\S*$/u', '', $cut ); // Back to the last whole word.
	$cut   = rtrim( $cut, " ,;:—–-" );
	return $cut . '…';
}

add_filter( 'render_block_core/post-excerpt', static function ( $html, $block, $instance = null ) {
	$class = (string) ( $block['attrs']['className'] ?? '' );
	if ( false === strpos( $class, 'bismika-excerpt' ) ) {
		return $html;
	}
	$post_id = ( $instance instanceof WP_Block && ! empty( $instance->context['postId'] ) ) ? (int) $instance->context['postId'] : (int) get_the_ID();
	if ( ! $post_id || ! preg_match( '~<p class="wp-block-post-excerpt__excerpt">(.*?)</p>~s', $html, $m ) ) {
		return $html;
	}
	$limit = max( 80, min( BISMIKA_EXCERPT_CHARS, (int) bismika_opt( 'bismika_excerpt_chars' ) ?: BISMIKA_EXCERPT_CHARS ) );
	$more  = __( 'Read on', 'bismika' );
	$text  = html_entity_decode( wp_strip_all_tags( preg_replace( '~<a\b[^>]*class="wp-block-post-excerpt__more-link"[^>]*>.*?</a>~s', '', $m[1] ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text  = rtrim( preg_replace( '/(\s*(\[…\]|\[&hellip;\]|&hellip;|…|\.\.\.))+$/u', '', $text ) );
	if ( '' === $text ) {
		return $html;
	}
	$cut  = bismika_excerpt_cut( $text, $more, $limit );
	$link = '<a class="bismika-readon" href="' . esc_url( get_permalink( $post_id ) ) . '" aria-label="' . esc_attr( sprintf( /* translators: %s: article title */ __( 'Read on: %s', 'bismika' ), wp_strip_all_tags( get_the_title( $post_id ) ) ) ) . '">' . esc_html( $more ) . '</a>';
	return str_replace( $m[0], '<p class="wp-block-post-excerpt__excerpt">' . wptexturize( esc_html( $cut ) ) . ' ' . $link . '</p>', $html );
}, 10, 3 );
