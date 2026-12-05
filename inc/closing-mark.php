<?php
/**
 * inc/closing-mark.php: the closing mark at the end of an article.
 *
 * A small typographic sign placed after the last word of an article, the
 * way printed journals close a piece. It sits inside the last paragraph,
 * ahead of any footnotes, and stays clear of lists, tables, quotations,
 * code and the FAQ or HowTo blocks of SEO plugins.
 *
 * Settings: Appearance, Theme Options, Articles, Closing mark.
 * Manual placement: [closing_mark] or the Closing mark block; an article
 * that places its own mark gets no second one.
 * Per article: "Hide the closing mark" in the editor sidebar.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_MARK_META  = BISMIKA_MARK_META_KEY;
const BISMIKA_MARK_TOKEN = '<!-- bismika:mark -->';

/**
 * The Bismika seal, drawn for this site: the square B tile of the old
 * tombstone image, lettered in the straight-edged Kufic of the emblem and
 * held in the emblem's crescent. Takes the colour of the mark.
 */
function bismika_mark_seal_svg() {
	return '<svg class="bismika-mark__seal" viewBox="0 0 24 24" width="1em" height="1em" fill="currentColor" fill-rule="evenodd" focusable="false" aria-hidden="true"><path d="M8.69 0.99A11.5 11.5 0 1 0 23.01 15.31A10.8 10.8 0 1 1 8.69 0.99Z M8.7 3H19.3Q21 3 21 4.7V15.3Q21 17 19.3 17H8.7Q7 17 7 15.3V4.7Q7 3 8.7 3Z M9.6 5H16.5V9.6H19V15H9.6Z M11.5 6.9H14.6V8.4H11.5Z M11.5 10.3H17.1V13.1H11.5Z"/></svg>';
}

/** The sign or image markup, wrapped and tagged so it is never placed twice. */
function bismika_mark_html() {
	$type  = bismika_opt( 'bismika_mark_type' );
	$inner = '';
	if ( 'seal' === $type ) {
		$inner = bismika_mark_seal_svg();
	} elseif ( 'logo' === $type ) {
		$inner = '<img class="bismika-mark__img" src="' . esc_url( BISMIKA_LOGO_NAVY_URL ) . '" alt="" width="16" height="16" loading="lazy" decoding="async">';
	} elseif ( 'image' === $type && bismika_opt( 'bismika_mark_image' ) ) {
		$size  = (int) bismika_opt( 'bismika_mark_size' );
		$inner = sprintf( '<img class="bismika-mark__img" src="%1$s" alt="" width="%2$d" height="%2$d" loading="lazy" decoding="async">', esc_url( bismika_opt( 'bismika_mark_image' ) ), $size );
	}
	if ( '' === $inner ) {
		$sign = bismika_opt( 'bismika_mark_symbol' );
		if ( 'custom' === $sign ) {
			$sign = trim( (string) bismika_opt( 'bismika_mark_custom' ) );
		}
		$inner = '<span class="bismika-mark__sign">' . esc_html( '' !== $sign ? $sign : '∎' ) . '</span>';
	}
	return '<span class="bismika-mark" aria-hidden="true">' . $inner . '</span>' . BISMIKA_MARK_TOKEN;
}

/** Whether the article being shown takes the automatic mark. */
function bismika_mark_applies( $content ) {
	if ( ! bismika_opt( 'bismika_mark_on' ) || ! is_singular() || ! in_the_loop() || ! is_main_query() || is_feed() ) {
		return false;
	}
	$id = get_the_ID();
	if ( ! in_array( get_post_type( $id ), (array) bismika_opt( 'bismika_mark_post_types' ), true ) ) {
		return false;
	}
	if ( get_post_meta( $id, BISMIKA_MARK_META, true ) ) {
		return false;
	}
	$ids = static function ( $key ) {
		return array_filter( array_map( 'absint', explode( ',', (string) bismika_opt( $key ) ) ) );
	};
	if ( in_array( $id, $ids( 'bismika_mark_excluded' ), true ) ) {
		return false;
	}
	if ( array_intersect( wp_get_post_categories( $id ), $ids( 'bismika_mark_exclude_cats' ) ) ) {
		return false;
	}
	if ( array_intersect( wp_get_post_tags( $id, array( 'fields' => 'ids' ) ), $ids( 'bismika_mark_exclude_tags' ) ) ) {
		return false;
	}
	$min = (int) bismika_opt( 'bismika_mark_min_words' );
	if ( $min && str_word_count( wp_strip_all_tags( $content ) ) < $min ) {
		return false;
	}
	if ( function_exists( 'amp_is_request' ) && amp_is_request() ) {
		return false;
	}
	/* Placed by hand already. */
	return ! ( has_shortcode( $content, 'closing_mark' )
		|| has_block( 'bismika/closing-mark', $id )
		|| false !== strpos( $content, BISMIKA_MARK_TOKEN )
		|| false !== strpos( $content, 'class="bismika-mark"' )
		|| false !== strpos( $content, 'bismika-tombstone.' ) );
}

/**
 * Ranges the mark must stay out of: FAQ, HowTo, Q&A, recipe, review and
 * product markup, and the matching SEO plugin blocks.
 *
 * @return array[] Each [start, end) in bytes.
 */
function bismika_mark_protected( $content ) {
	$ranges = array();
	if ( preg_match_all( '/<([a-z0-9]+)\b[^>]*itemtype=["\']https?:\/\/schema\.org\/(?:FAQPage|HowTo|HowToStep|QAPage|Question|Answer|Recipe|Review|Product)["\'][^>]*>/i', $content, $m, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m[0] as $i => $open ) {
			$end = bismika_mark_closing_tag( $content, $m[1][ $i ][0], $open[1] );
			if ( false !== $end ) {
				$ranges[] = array( $open[1], $end );
			}
		}
	}
	foreach ( array( 'yoast/faq-block', 'yoast/how-to-block', 'rank-math/faq-block', 'rank-math/howto-block', 'aioseo/faq', 'seopress/faq-block', 'schema/' ) as $block ) {
		$from = 0;
		while ( false !== ( $s = strpos( $content, '<!-- wp:' . $block, $from ) ) ) {
			$close = strpos( $content, '<!-- /wp:' . $block, $s );
			if ( false === $close ) {
				break;
			}
			$e        = strpos( $content, '-->', $close ) + 3;
			$ranges[] = array( $s, $e );
			$from     = $e;
		}
	}
	return $ranges;
}

/** End of the element opened at $start, counting nested tags of the same name. */
function bismika_mark_closing_tag( $content, $tag, $start ) {
	$depth = 0;
	if ( ! preg_match_all( '/<(\/?)' . preg_quote( $tag, '/' ) . '\b[^>]*>/i', $content, $m, PREG_OFFSET_CAPTURE, $start ) ) {
		return false;
	}
	foreach ( $m[0] as $i => $t ) {
		if ( '/' === $m[1][ $i ][0] ) {
			$depth--;
			if ( 0 === $depth ) {
				return $t[1] + strlen( $t[0] );
			}
		} elseif ( '/' !== substr( $t[0], -2, 1 ) ) {
			$depth++;
		}
	}
	return false;
}

function bismika_mark_in( $pos, $ranges ) {
	foreach ( $ranges as $r ) {
		if ( $pos >= $r[0] && $pos < $r[1] ) {
			return true;
		}
	}
	return false;
}

/** Where the notes begin, if the article has any. */
function bismika_mark_footnotes_at( $content ) {
	$best = false;
	foreach ( array( 'class="bismika-notes"', 'class="footnotes', 'class="wp-block-footnotes', 'class="easy-footnotes-wrapper', 'class="modern-footnotes-list', 'class="footnote-list', 'class="simple-footnotes', 'id="footnotes"', 'id="notes"', '>Notes</h2>', '>Notes</h3>' ) as $needle ) {
		$p = stripos( $content, $needle );
		if ( false !== $p ) {
			$p    = (int) strrpos( substr( $content, 0, $p ), '<' );
			$best = false === $best ? $p : min( $best, $p );
		}
	}
	return $best;
}

/**
 * Where the matter after the article begins (3.0.40): the first heading,
 * outside boxes, that opens an appendix, a bibliography or list of
 * references, the questions and answers, further reading, a note about
 * the author, or the notes. The article proper ends before it, and so
 * does the mark.
 */
function bismika_mark_back_matter_at( $content ) {
	/* Headings that may run on ("Appendix: ...", "Further reading on ..."), and headings that are the word alone ("Sources", not "Sources of the Qur'an"). */
	$open  = 'Appendix|Appendices|Annex|Further\s+reading|Suggested\s+reading|Recommended\s+reading|Frequently[\s-]+asked|FAQs?\b';
	$whole = 'Bibliography|Works\s+cited|References?|Sources|Notes|End\s?notes|Foot\s?notes|About\s+the\s+authors?|Acknowledge?ments|Read\s+more';
	$heads = array();
	/* A heading, or in older articles a paragraph that is one bold line. */
	foreach ( array( '~<h[2-4]\b[^>]*>\s*(?:<[^>]+>\s*)*(?:(?:' . $open . ')|(?:' . $whole . ')\s*:?\s*(?:</[^>]+>\s*)*</h[2-4]>)~i', '~<p\b[^>]*>\s*<(?:strong|b)\b[^>]*>\s*(?:(?:' . $open . ')[^<]*|(?:' . $whole . ')\s*:?\s*)</(?:strong|b)>\s*</p>~i' ) as $re ) {
		if ( preg_match_all( $re, $content, $m, PREG_OFFSET_CAPTURE ) ) {
			$heads = array_merge( $heads, $m[0] );
		}
	}
	usort( $heads, static function ( $a, $b ) {
		return $a[1] - $b[1];
	} );
	foreach ( $heads as $h ) {
		/* Not the article's first heading, and not inside a box. */
		if ( ! preg_match( '~<p\b[^>]*>\s*(?:<[^>]+>\s*)*[\p{L}\p{N}]~u', substr( $content, 0, $h[1] ) ) || bismika_mark_inside_container( $content, $h[1] ) ) {
			continue;
		}
		/* 3.0.253: questions and answers set mid-article, with a section of the article (a Conclusion) after them, are not back matter. */
		if ( preg_match_all( '~<h2\b[^>]*>(.*?)</h2>~is', substr( $content, $h[1] + 4 ), $later ) ) {
			$more = false;
			foreach ( $later[1] as $t ) {
				$t = trim( wp_strip_all_tags( $t ) );
				if ( '' !== $t && ! preg_match( '~^(?:' . $open . ')|^(?:' . $whole . ')\s*:?$~i', $t ) ) {
					$more = true;
					break;
				}
			}
			if ( $more ) {
				continue;
			}
		}
		return $h[1];
	}
	return false;
}

/**
 * Just after the last words of the article: inside the closing tag of the
 * last paragraph, or (3.0.40) of the last item of a list or the last line
 * of a quotation that ends it, before the notes and the matter after the
 * article. Tables, figures, code and asides are passed over.
 */
function bismika_mark_last_paragraph( $content, $notes, $protected ) {
	$stop = $notes;
	$back = bismika_mark_back_matter_at( $content );
	if ( false !== $back && ( false === $stop || $back < $stop ) ) {
		$stop = $back;
	}
	$blocks = array();
	/* A paragraph ends at its </p>, never past the start of the next block: older articles leave some unclosed. */
	if ( preg_match_all( '/<p\b[^>]*>((?:(?!<(?:p|ul|ol|li|h[1-6]|blockquote|div|table|figure|section)\b).)*?)<\/p>/is', $content, $m, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m[0] as $i => $p ) {
			$start = $p[1];
			if ( bismika_mark_inside_container( $content, $start ) ) {
				continue;
			}
			/* 3.0.2: a "Further reading" line follows the article; the mark ends the article itself. */
			if ( false !== strpos( substr( $p[0], 0, (int) strpos( $p[0], '>' ) ), 'bismika-further-line' ) ) {
				continue;
			}
			$blocks[] = array( $start, $start + strlen( $p[0] ), $m[1][ $i ][0] );
		}
	}
	/* Lists and quotations that stand in the article's own flow. */
	if ( preg_match_all( '/<(ul|ol|blockquote)\b[^>]*>/i', $content, $c, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $c[0] as $i => $open ) {
			$start = $open[1];
			if ( bismika_mark_inside_container( $content, $start ) || preg_match( '/class=["\'][^"\']*(?:footnotes|bismika-notes|wp-block-latest|bismika-further|toc|bm-index)/i', $open[0] ) ) {
				continue;
			}
			$end = bismika_mark_closing_tag( $content, $c[1][ $i ][0], $start );
			if ( false !== $end ) {
				$blocks[] = array( $start, $end, substr( $content, $start, $end - $start ) );
			}
		}
	}
	$found = false;
	$last  = -1;
	foreach ( $blocks as $bl ) {
		list( $start, $end, $inner ) = $bl;
		if ( ( false !== $stop && $end > $stop ) || bismika_mark_in( $start, $protected ) || $end <= $last ) {
			continue;
		}
		if ( '' === trim( wp_strip_all_tags( str_replace( '&nbsp;', '', preg_replace( '/<br\s*\/?>/i', '', $inner ) ) ) ) ) {
			continue;
		}
		$last  = $end;
		$found = bismika_mark_after_words( $content, $start, $end );
	}
	/* Older articles carry text outside any paragraph; when it runs on after the last block, the mark follows it. */
	$bare = bismika_mark_last_bare_text( $content, false === $stop ? strlen( $content ) : $stop );
	if ( false !== $bare && ( false === $found || $bare > $last ) ) {
		$found = $bare;
	}
	return $found;
}

/**
 * End of the last run of words that stands outside any block (only inline
 * tags around it), before $stop. False where there is none or the markup
 * cannot be followed.
 */
function bismika_mark_last_bare_text( $content, $stop ) {
	$inline = array( 'a', 'abbr', 'b', 'bdi', 'bdo', 'cite', 'code', 'del', 'dfn', 'em', 'font', 'i', 'ins', 'kbd', 'mark', 'q', 's', 'samp', 'small', 'span', 'strong', 'sub', 'sup', 'time', 'u', 'var' );
	$void   = array( 'br', 'img', 'hr', 'input', 'meta', 'link', 'source', 'wbr', 'col', 'area', 'embed', 'track', 'path', 'rect', 'circle', 'line', 'polyline', 'polygon', 'use' );
	$stack  = array();
	$found  = false;
	if ( ! preg_match_all( '~<!--.*?-->|<(/?)([a-z][a-z0-9]*)\b[^>]*?(/?)>~is', substr( $content, 0, $stop ), $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		return false;
	}
	$pos = 0;
	foreach ( $tags as $t ) {
		$text = substr( $content, $pos, $t[0][1] - $pos );
		if ( preg_match( '~[\p{L}\p{N}]~u', $text ) && ! array_diff( $stack, $inline ) ) {
			$found = $pos + strlen( rtrim( $text ) );
		}
		$pos = $t[0][1] + strlen( $t[0][0] );
		if ( ! isset( $t[2] ) || '' === $t[2][0] ) {
			continue; // a comment
		}
		$name = strtolower( $t[2][0] );
		if ( '/' === $t[1][0] ) {
			$i = array_search( $name, array_reverse( $stack, true ), true );
			if ( false === $i ) {
				continue;
			}
			$stack = array_slice( $stack, 0, $i );
			/* Inline tags closed after the words keep the mark outside them. */
			if ( false !== $found && $found >= $t[0][1] - 1 && in_array( $name, $inline, true ) && ! array_diff( $stack, $inline ) ) {
				$found = $pos;
			}
		} elseif ( '/' !== $t[3][0] && ! in_array( $name, $void, true ) ) {
			/* As browsers read it: a block closes a paragraph left open. */
			if ( ! in_array( $name, $inline, true ) ) {
				$i = array_search( 'p', array_reverse( $stack, true ), true );
				if ( false !== $i ) {
					$stack = array_slice( $stack, 0, $i );
				}
			}
			$stack[] = $name;
		}
	}
	$text = substr( $content, $pos, $stop - $pos );
	if ( preg_match( '~[\p{L}\p{N}]~u', $text ) && ! array_diff( $stack, $inline ) ) {
		$found = $pos + strlen( rtrim( $text ) );
	}
	return $found;
}

/** Inside the closing tags at the end of a block, after its last words. */
function bismika_mark_after_words( $content, $start, $end ) {
	$at = $end;
	while ( $at > $start ) {
		$chunk = substr( $content, $start, $at - $start );
		if ( preg_match( '~(</(?:p|li|ul|ol|blockquote|div|footer)>|<br\s*/?>)\s*$~i', $chunk, $t ) ) {
			$at -= strlen( $t[0] );
			continue;
		}
		if ( preg_match( '~\s+$~', $chunk, $t ) ) {
			$at -= strlen( $t[0] );
			continue;
		}
		break;
	}
	return $at;
}

/** Inside a list, table, quotation, figure or code? */
function bismika_mark_inside_container( $content, $pos ) {
	$before = substr( $content, 0, $pos );
	foreach ( array( 'table', 'ul', 'ol', 'blockquote', 'figure', 'pre', 'code', 'aside' ) as $tag ) {
		if ( preg_match_all( '/<' . $tag . '\b/i', $before ) > preg_match_all( '/<\/' . $tag . '>/i', $before ) ) {
			return true;
		}
	}
	return false;
}

/** One mark per article, however many were placed: the first one stays. */
function bismika_mark_single( $content ) {
	$re = '#(?:<p class="wp-block-bismika-closing-mark"[^>]*>)?<span class="bismika-mark"[^>]*>.*?</span></span>' . preg_quote( BISMIKA_MARK_TOKEN, '#' ) . '(?:</p>)?#s';
	$n  = preg_match_all( $re, $content );
	if ( $n > 1 ) {
		$i       = 0;
		$content = preg_replace_callback( $re, static function ( $m ) use ( &$i, $n ) {
			return 1 === ++$i ? $m[0] : '';
		}, $content );
	}
	return $content;
}

add_filter( 'the_content', function ( $content ) {
	$content = bismika_mark_single( $content );
	if ( ! bismika_mark_applies( $content ) ) {
		return $content;
	}
	$mark      = bismika_mark_html();
	$content   = preg_replace( array( '/(<p[^>]*>\s*(&nbsp;|\s)*<\/p>\s*)+$/i', '/(<br\s*\/?>\s*){2,}$/i' ), '', rtrim( $content ) );
	$protected = bismika_mark_protected( $content );
	$notes     = bismika_mark_footnotes_at( $content );
	$mode      = bismika_opt( 'bismika_mark_placement' );
	$at        = false;

	if ( 'selector' === $mode ) {
		$sel = trim( (string) bismika_opt( 'bismika_mark_selector' ) );
		if ( preg_match( '/^([.#])([A-Za-z0-9_-]+)$/', $sel, $s ) ) {
			$re = '.' === $s[1]
				? '/<[^>]*\bclass\s*=\s*["\'][^"\']*\b' . preg_quote( $s[2], '/' ) . '\b[^"\']*["\'][^>]*>/i'
				: '/<[^>]*\bid\s*=\s*["\']' . preg_quote( $s[2], '/' ) . '["\'][^>]*>/i';
			if ( preg_match( $re, $content, $hit, PREG_OFFSET_CAPTURE ) && ! bismika_mark_in( $hit[0][1], $protected ) ) {
				$at = $hit[0][1];
			}
		}
	} elseif ( 'before_notes' === $mode ) {
		if ( false !== $notes && ! bismika_mark_in( $notes, $protected ) ) {
			$at = $notes;
		} else {
			$at = bismika_mark_last_paragraph( $content, $notes, $protected );
		}
	} elseif ( 'last_paragraph' === $mode ) {
		$at = bismika_mark_last_paragraph( $content, $notes, $protected );
		if ( false === $at && false !== $notes && ! bismika_mark_in( $notes, $protected ) ) {
			$at = $notes;
		}
	}
	$GLOBALS['bismika_mark_shown'] = true;
	return false === $at ? $content . $mark : substr_replace( $content, $mark, $at, 0 );
}, 9999 );

/* Manual placement. The article's "Hide the closing mark" switch wins. */
function bismika_mark_manual() {
	$id = get_the_ID();
	if ( ! bismika_opt( 'bismika_mark_on' ) || ( $id && get_post_meta( $id, BISMIKA_MARK_META, true ) ) || is_feed() ) {
		return '';
	}
	$GLOBALS['bismika_mark_shown'] = true;
	return bismika_mark_html();
}
add_shortcode( 'closing_mark', 'bismika_mark_manual' );

add_action( 'init', function () {
	wp_register_script( 'bismika-closing-mark-block', BISMIKA_URI . '/assets/js/closing-mark-block.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-i18n' ), BISMIKA_VERSION, true );
	register_block_type( 'bismika/closing-mark', array(
		'editor_script'   => 'bismika-closing-mark-block',
		'render_callback' => static function () {
			$mark = bismika_mark_manual();
			return '' === $mark ? '' : '<p ' . get_block_wrapper_attributes() . '>' . $mark . '</p>';
		},
	) );
	foreach ( (array) bismika_opt( 'bismika_mark_post_types' ) as $type ) {
		register_post_meta( $type, BISMIKA_MARK_META, array(
			'type'              => 'boolean',
			'single'            => true,
			'default'           => false,
			'show_in_rest'      => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		) );
	}
} );

add_action( 'enqueue_block_editor_assets', function () {
	$sign = bismika_opt( 'bismika_mark_symbol' );
	wp_localize_script( 'bismika-closing-mark-block', 'bismikaMark', array(
		'sign' => 'custom' === $sign ? (string) bismika_opt( 'bismika_mark_custom' ) : $sign,
		'seal' => 'seal' === bismika_opt( 'bismika_mark_type' ) ? bismika_mark_seal_svg() : '',
	) );
} );

/* Styles: the static file, then the colour, size and spacing from Theme Options. */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_singular() ) {
		return;
	}
	wp_enqueue_style( 'bismika-closing-mark', BISMIKA_URI . '/assets/css/closing-mark.css', array( 'bismika-base' ), BISMIKA_VERSION );
	$colours = array( 'accent' => 'var(--bm-accent)', 'navy' => 'var(--bm-navy)', 'text' => 'currentColor' );
	$gap     = preg_match( '/^\d*\.?\d+(em|rem|px)$/', (string) bismika_opt( 'bismika_mark_gap' ) ) ? bismika_opt( 'bismika_mark_gap' ) : '.3em';
	$css     = sprintf(
		'.bismika-mark{--bm-mark-gap:%1$s;--bm-mark-colour:%2$s;--bm-mark-size:%3$dpx}',
		$gap,
		$colours[ bismika_opt( 'bismika_mark_colour' ) ] ?? $colours['accent'],
		(int) bismika_opt( 'bismika_mark_size' )
	);
	if ( bismika_opt( 'bismika_mark_hide_mobile' ) ) {
		$css .= '@media(max-width:699px){.bismika-mark{display:none}}';
	}
	wp_add_inline_style( 'bismika-closing-mark', $css );
} );

/* Optional structured data for the mark. Off by default. */
add_action( 'wp_footer', function () {
	if ( ! bismika_opt( 'bismika_mark_schema' ) || empty( $GLOBALS['bismika_mark_shown'] ) || ! is_singular() ) {
		return;
	}
	$url = get_permalink();
	$type = 'CreativeWork' === bismika_opt( 'bismika_mark_schema_type' ) ? 'CreativeWork' : 'WebPageElement';
	echo '<script type="application/ld+json">' . wp_json_encode( array(
		'@context'    => 'https://schema.org',
		'@type'       => $type,
		'@id'         => $url . '#closing-mark',
		'name'        => __( 'Closing mark', 'bismika' ),
		'description' => __( 'End-of-article marker', 'bismika' ),
		'isPartOf'    => array( '@id' => $url ),
	), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
} );

/* Per-article switch in the editor sidebar. */
add_action( 'add_meta_boxes', function () {
	if ( ! bismika_opt( 'bismika_mark_on' ) ) {
		return;
	}
	add_meta_box( 'bismika_mark', __( 'Closing mark', 'bismika' ), function ( $post ) {
		wp_nonce_field( 'bismika_mark_' . $post->ID, 'bismika_mark_nonce' );
		printf(
			'<label><input type="checkbox" name="bismika_mark_off" value="1" %s> %s</label>',
			checked( (bool) get_post_meta( $post->ID, BISMIKA_MARK_META, true ), true, false ),
			esc_html__( 'Hide the closing mark on this article', 'bismika' )
		);
	}, (array) bismika_opt( 'bismika_mark_post_types' ), 'side', 'low' );
} );

add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['bismika_mark_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_mark_nonce'] ) ), 'bismika_mark_' . $post_id )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! empty( $_POST['bismika_mark_off'] ) ) {
		update_post_meta( $post_id, BISMIKA_MARK_META, true );
	} else {
		delete_post_meta( $post_id, BISMIKA_MARK_META );
	}
} );

/*
 * 3.0.6: the endmark is the site icon. WordPress prints the PNG sizes from
 * the site icon (Site Setup sets it); this adds the drawn SVG, sharp at any
 * size and lighter in a dark browser theme. Only while the site icon is the
 * endmark, so an icon chosen in the Customiser is left alone.
 */
add_action( 'wp_head', 'bismika_endmark_favicon', 100 );
add_action( 'login_head', 'bismika_endmark_favicon', 100 );
add_action( 'admin_head', 'bismika_endmark_favicon', 100 );
function bismika_endmark_favicon() {
	if ( ! bismika_opt( 'bismika_endmark_icon' ) ) {
		return;
	}
	$icon = (int) get_option( 'site_icon' );
	if ( $icon && 'endmark' !== get_post_meta( $icon, '_bismika_icon', true ) ) {
		return;
	}
	if ( ! $icon ) {
		printf( '<link rel="icon" href="%s" sizes="512x512">' . "\n", esc_url( BISMIKA_URI . '/assets/images/site-icon.png' ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( BISMIKA_URI . '/assets/images/site-icon.png' ) );
	}
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( BISMIKA_URI . '/assets/images/favicon.svg?v=' . BISMIKA_VERSION ) );
}

/* Home-screen icons from the theme's PNG: uploads may be converted to WebP, which iOS does not take for this. */
add_filter( 'site_icon_meta_tags', static function ( $tags ) {
	$icon = (int) get_option( 'site_icon' );
	if ( ! bismika_opt( 'bismika_endmark_icon' ) || ! $icon || 'endmark' !== get_post_meta( $icon, '_bismika_icon', true ) ) {
		return $tags;
	}
	$png = esc_url( BISMIKA_URI . '/assets/images/site-icon.png' );
	return array_map( static function ( $tag ) use ( $png ) {
		return false !== strpos( $tag, 'apple-touch-icon' ) ? '<link rel="apple-touch-icon" href="' . $png . '" />' : $tag;
	}, (array) $tags );
} );
