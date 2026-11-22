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
	return preg_replace( '~&lt;(/?)(em|strong|i|b|u|sup|sub)&gt;~i', '<$1$2>', (string) $html );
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
 */
function bismika_balance_inline( $html ) {
	if ( ! preg_match( '~<(?:em|i|strong|b|u)\b~i', (string) $html ) ) {
		return $html;
	}
	return preg_replace_callback(
		'~(<(p|li|h[1-6]|td|th|figcaption|dd|dt)\b[^>]*>)(.*?)(</\2>)~is',
		static function ( $m ) {
			$inner = $m[3];
			foreach ( array( 'em', 'i', 'strong', 'b', 'u' ) as $tag ) {
				if ( preg_match_all( '~<' . $tag . '(?:\s[^>]*)?>~i', $inner ) !== preg_match_all( '~</' . $tag . '>~i', $inner ) ) {
					return $m[1] . force_balance_tags( $inner ) . $m[4];
				}
			}
			return $m[0];
		},
		(string) $html
	);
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

/** The description for a library image: its alt, a readable title, or its file's name. */
function bismika_alt_for_attachment( $id ) {
	$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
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
		if ( preg_match( '~\balt=(["\'])\s*([^"\']*\S[^"\']*)\1~i', $tag, $has ) && ! bismika_alt_is_filename( html_entity_decode( $has[2] ) ) ) {
			return $tag;
		}
		$alt = '';
		if ( preg_match( '~wp-image-(\d+)~', $tag, $id ) ) {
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
