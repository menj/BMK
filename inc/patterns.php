<?php
/**
 * inc/patterns.php: builders for the block markup that the PHP patterns in
 * patterns/ share (section heads, article cards, query wrappers).
 *
 * Patterns run when they render, so the markup they return always reflects
 * the current categories, Theme Options and published posts.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

/** Escape text for block markup (HTML context). */
function bismika_t( $text ) {
	return esc_html( $text );
}

/**
 * Section head: caps title, descriptor and a "view all" pill.
 *
 * @param string $num   Unused since 3.0.1 (section numbers were removed); kept so older calls still work.
 * @param string $title Section title.
 * @param string|array $num Chapter: array( '01', 'The debate today' ), or '' for none.
 * @param string $desc  One-line descriptor, or ''.
 * @param string $label Pill label, or '' for no pill.
 * @param string $url   Pill URL.
 * @param int    $level Heading level.
 * @return string
 */
function bismika_p_head( $num, $title, $desc = '', $label = '', $url = '', $level = 2, $icon = '' ) {
	$h   = 'h' . (int) $level;
	$icon_html = ( '' !== $icon && function_exists( 'bismika_duo' ) ) ? '<span class="bismika-head__icon">' . bismika_duo( $icon, 32 ) . '</span>' : '';
	$out = '<!-- wp:group {"className":"bismika-head","layout":{"type":"default"}} --><div class="wp-block-group bismika-head">';
	if ( is_array( $num ) && 2 === count( $num ) ) {
		$out .= '<!-- wp:paragraph {"className":"bismika-head__kicker"} --><p class="bismika-head__kicker" data-num="' . esc_attr( $num[0] ) . '"><span class="bismika-head__no">' . esc_html( $num[0] ) . '</span><span class="bismika-head__line">' . bismika_t( $num[1] ) . '</span></p><!-- /wp:paragraph -->';
	}
	$out .= '<!-- wp:heading {"level":' . (int) $level . ',"className":"bismika-head__title"} --><' . $h . ' class="wp-block-heading bismika-head__title">' . $icon_html . '<span class="bismika-head__text">' . bismika_t( $title ) . '</span></' . $h . '><!-- /wp:heading -->';
	if ( '' !== $desc || '' !== $label ) {
		$out .= '<!-- wp:group {"className":"bismika-head__aside","layout":{"type":"default"}} --><div class="wp-block-group bismika-head__aside">';
		if ( '' !== $desc ) {
			$out .= '<!-- wp:paragraph {"className":"bismika-head__desc"} --><p class="bismika-head__desc">' . bismika_t( $desc ) . '</p><!-- /wp:paragraph -->';
		}
		if ( '' !== $label ) {
			$out .= bismika_p_button( $label, $url, 'is-style-view-all' );
		}
		$out .= '</div><!-- /wp:group -->';
	}
	$out .= '</div><!-- /wp:group -->';
	return $out;
}

/**
 * A single button inside a Buttons block.
 *
 * @param string $label Text.
 * @param string $url   Link.
 * @param string $class Extra class on the button (style variation etc.).
 * @return string
 */
function bismika_p_button( $label, $url, $class = '' ) {
	$attrs = $class ? '{"className":"' . esc_attr( $class ) . '"}' : '';
	return '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button ' . $attrs . ' --><div class="wp-block-button ' . esc_attr( $class ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . bismika_t( $label ) . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
}

/** Several buttons in one Buttons block. Each item: [label, url, class]. */
function bismika_p_buttons( array $items, $class = '' ) {
	$out = '<!-- wp:buttons {"className":"' . esc_attr( $class ) . '"} --><div class="wp-block-buttons ' . esc_attr( $class ) . '">';
	foreach ( $items as $item ) {
		list( $label, $url, $cls ) = array_pad( $item, 3, '' );
		if ( '' === (string) $url ) {
			continue;
		}
		$attrs = $cls ? '{"className":"' . esc_attr( $cls ) . '"}' : '';
		$out  .= '<!-- wp:button ' . $attrs . ' --><div class="wp-block-button ' . esc_attr( $cls ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . $label . '</a></div><!-- /wp:button -->';
	}
	return $out . '</div><!-- /wp:buttons -->';
}

/**
 * Query Loop with a Post Template.
 *
 * @param array  $query          Query attribute overrides (taxQuery, perPage...).
 * @param string $inner          Markup inside each post.
 * @param string $template_class Class on the post template (layout is CSS).
 * @param string $query_class    Class on the query wrapper.
 * @param string $after          Markup after the post template (pagination, no-results).
 * @return string
 */
function bismika_p_query( array $query, $inner, $template_class, $query_class = '', $after = '' ) {
	$extra = $query_class ? array( 'className' => $query_class ) : array();
	return bismika_query_open( $query, $extra )
		. '<div class="wp-block-query ' . esc_attr( $query_class ) . '">'
		. '<!-- wp:post-template {"className":"' . esc_attr( $template_class ) . '","layout":{"type":"default"}} -->'
		. $inner
		. '<!-- /wp:post-template -->'
		. $after
		. '</div><!-- /wp:query -->';
}

/** Category taxQuery for a section key, or [] when it has no category. */
function bismika_p_tax( $key ) {
	$id = bismika_section_id( $key );
	return $id ? array( 'taxQuery' => array( 'category' => array( $id ) ) ) : array();
}

/** Primary category pill. */
function bismika_p_pill( $class = '' ) {
	$cls = trim( 'is-style-primary ' . $class );
	return '<!-- wp:post-terms {"term":"category","className":"' . esc_attr( $cls ) . '"} /-->';
}

/** Featured image with the logo fallback. */
function bismika_p_image( $ratio = '16/10', $class = 'bismika-card__img', $size = 'bismika-card' ) {
	return '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"' . esc_attr( $ratio ) . '","sizeSlug":"' . esc_attr( $size ) . '","className":"' . esc_attr( $class . ' has-fallback' ) . '"} /-->';
}

/** Post title. */
function bismika_p_title( $level = 3, $class = 'bismika-card__title' ) {
	return '<!-- wp:post-title {"level":' . (int) $level . ',"isLink":true,"className":"' . esc_attr( $class ) . '"} /-->';
}

/** Excerpt. */
/**
 * DONATE, CONTRIBUTE and CONTACT, for the masthead and the footer
 * (3.0.14; shared from 3.0.16). Each: label, address, icon, class.
 *
 * @return array[]
 */
function bismika_action_links() {
	$out    = array();
	$donate = (string) bismika_opt( 'bismika_support_url' );
	if ( '' !== $donate ) {
		$out[] = array( __( 'Donate', 'bismika' ), $donate, 'donate', 'bismika-donate' );
	}
	if ( bismika_opt( 'bismika_masthead_more' ) ) {
		$contribute = (string) bismika_opt( 'bismika_contribute_url' );
		if ( '' === $contribute ) {
			$contribute = bismika_page_url( 'contribute-and-donate' );
		}
		if ( '' === $contribute ) {
			$contribute = bismika_contact_url();
		}
		$out[] = array( __( 'Contribute', 'bismika' ), $contribute, 'contribute', 'bismika-action--contribute' );
		$out[] = array( __( 'Contact', 'bismika' ), bismika_contact_url(), 'contact', 'bismika-action--contact' );
	}
	return $out;
}

/** Longest excerpt on a card, in characters, "Read on" included (3.0.16). */
const BISMIKA_EXCERPT_CHARS = 150;

/**
 * A card's excerpt. From 3.0.16 every card excerpt is cut to 150
 * characters (Theme Options, Homepage, `bismika_excerpt_chars`; the old
 * word count `bismika_excerpt_length` is no longer read) at a whole word, "Read on" link
 * included, by bismika_card_excerpt() in inc/content-fixes.php; the block
 * only fetches enough words for that. $words is kept for older callers.
 */
function bismika_p_excerpt( $words = 26, $class = 'bismika-card__excerpt' ) {
	return '<!-- wp:post-excerpt {"excerptLength":60,"className":"' . esc_attr( trim( $class . ' bismika-excerpt' ) ) . '"} /-->';
}

/** Reading time paragraph bound to bismika/post. */
function bismika_p_reading( $class = 'bismika-meta-time' ) {
	return '<!-- wp:paragraph {"className":"' . esc_attr( $class ) . '","metadata":{"bindings":{"content":{"source":"bismika/post","args":{"key":"reading_time"}}}}} --><p class="' . esc_attr( $class ) . '"></p><!-- /wp:paragraph -->';
}

/**
 * "Author, Date" or "Author, N min read" meta line.
 *
 * @param string $second date | reading | both | date-reading.
 * @return string
 */
function bismika_p_byline( $second = 'date', $class = 'bismika-byline' ) {
	$out = '<!-- wp:group {"className":"' . esc_attr( $class ) . '","layout":{"type":"flex","flexWrap":"wrap"}} --><div class="wp-block-group ' . esc_attr( $class ) . '">';
	if ( 'date-reading' !== $second ) {
		$out .= '<!-- wp:post-author-name {"className":"bismika-byline__author"} /-->';
	}
	if ( in_array( $second, array( 'date', 'both', 'date-reading' ), true ) ) {
		$out .= 'both' === $second ? '<!-- wp:post-date {"format":"j M Y","className":"bismika-byline__date"} /-->' : '<!-- wp:post-date {"className":"bismika-byline__date"} /-->';
	}
	if ( in_array( $second, array( 'reading', 'both', 'date-reading' ), true ) ) {
		$out .= bismika_p_reading( 'bismika-byline__time' );
	}
	return $out . '</div><!-- /wp:group -->';
}

/**
 * Standard article card (The Latest, archives, guides, related).
 *
 * @param string $meta 'icons' (pen and clock row) or 'byline' (Author, N min read).
 * @return string
 */
function bismika_p_card( $meta = 'icons', $words = 26 ) {
	$out  = '<!-- wp:group {"tagName":"article","className":"bismika-card","layout":{"type":"default"}} --><article class="wp-block-group bismika-card">';
	$out .= bismika_p_pill( 'bismika-card__pill' );
	$out .= bismika_p_image();
	$out .= bismika_p_title();
	$out .= bismika_p_excerpt( $words );
	if ( 'icons' === $meta ) {
		$out .= '<!-- wp:group {"className":"bismika-card__meta","layout":{"type":"flex","flexWrap":"wrap"}} --><div class="wp-block-group bismika-card__meta">'
			. '<!-- wp:post-author-name {"className":"bismika-meta-author"} /-->'
			. '<!-- wp:post-date {"format":"j M Y","className":"bismika-meta-date"} /-->'
			. bismika_p_reading( 'bismika-meta-time' )
			. '</div><!-- /wp:group -->';
	} else {
		$out .= bismika_p_byline( 'both', 'bismika-byline bismika-card__byline' );
	}
	return $out . '</article><!-- /wp:group -->';
}

/** Archive card: a card whose first instance the grid shows as the wide lead. */
function bismika_p_archive_card() {
	$out  = '<!-- wp:group {"tagName":"article","className":"bismika-card bismika-card--archive","layout":{"type":"default"}} --><article class="wp-block-group bismika-card bismika-card--archive">';
	$out .= bismika_p_image( '16/10', 'bismika-card__img', 'bismika-featured-large' );
	$out .= '<!-- wp:group {"className":"bismika-card__body","layout":{"type":"default"}} --><div class="wp-block-group bismika-card__body">';
	$out .= bismika_p_pill( 'bismika-card__pill' );
	$out .= '<!-- wp:paragraph {"className":"bismika-kicker bismika-card__lead-kicker"} --><p class="bismika-kicker bismika-card__lead-kicker">' . esc_html__( 'Newest here', 'bismika' ) . '</p><!-- /wp:paragraph -->';
	$out .= bismika_p_title();
	$out .= bismika_p_excerpt( 26 );
	$out .= bismika_p_byline( 'both', 'bismika-byline bismika-card__byline' );
	$out .= '</div><!-- /wp:group -->';
	return $out . '</article><!-- /wp:group -->';
}

/** No-results message for a query. */
function bismika_p_no_results( $text ) {
	return '<!-- wp:query-no-results --><!-- wp:paragraph {"className":"bismika-empty"} --><p class="bismika-empty">' . bismika_t( $text ) . '</p><!-- /wp:paragraph --><!-- /wp:query-no-results -->';
}

/** Page link by path, or ''. */
function bismika_page_url( $path ) {
	$page = function_exists( 'bismika_page_by_slug' ) ? bismika_page_by_slug( $path ) : get_page_by_path( $path );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}

/** Contact URL: Theme Options, else the Contact page, else the home page. */
function bismika_contact_url() {
	$url = (string) bismika_opt( 'bismika_contact_url' );
	if ( '' === $url ) {
		$url = bismika_page_url( 'contact' );
	}
	return '' !== $url ? $url : home_url( '/' );
}

/** Inline SVG icons used by patterns. */
/**
 * A brand mark from assets/images/social/ (the Minimalist Social Icons
 * Pack, GPL; LinkedIn and Scribd from Font Awesome Free, CC BY 4.0: see the
 * README there), inlined so it takes the colour of the text around it.
 *
 * @param string $name Network key, as in Theme Options, Social ("twitter" is X).
 * @param int    $size Pixels.
 * @return string SVG, or "" when the pack has no mark for it.
 * @since 3.0.15
 */
function bismika_brand_icon( $name, $size = 20 ) {
	static $cache = array();
	$name = 'twitter' === $name ? 'x' : sanitize_key( $name );
	if ( ! isset( $cache[ $name ] ) ) {
		$file = BISMIKA_DIR . '/assets/images/social/' . $name . '.svg';
		$svg  = is_readable( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		$svg  = preg_replace( array( '~<title>.*?</title>~s', '~\s(fill|role|width|height|class|aria-[a-z]+)="[^"]*"~' ), '', $svg );
		$cache[ $name ] = preg_match( '~^<svg\b~', (string) $svg ) ? (string) $svg : '';
	}
	if ( '' === $cache[ $name ] ) {
		return '';
	}
	return preg_replace( '~^<svg\b~', '<svg class="bismika-icon bismika-brand bismika-brand--' . esc_attr( $name ) . '" width="' . (int) $size . '" height="' . (int) $size . '" fill="currentColor" aria-hidden="true" focusable="false"', $cache[ $name ], 1 );
}

/** Whether a network's mark needs the Font Awesome credit (CC BY 4.0). */
function bismika_brand_needs_credit( $name ) {
	return in_array( $name, array( 'linkedin', 'scribd' ), true );
}

function bismika_icon( $name, $size = 20 ) {
	$paths = array(
		'arrow-ne' => '<path d="M7 17 17 7M9 7h8v8"/>',
		'arrow-r'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'search'   => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.7-4.7"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
		'up'       => '<path d="m6 15 6-6 6 6"/>',
		'donate'   => '<g stroke-width="1.7"><path d="M12 11.2 7.1 6.3a2.9 2.9 0 1 1 4.1-4.1l.8.8.8-.8a2.9 2.9 0 1 1 4.1 4.1Z"/><path d="M6.2 7.8H4.5L1.2 15.45h21.6L19.5 7.8h-1.7"/><path d="M8.7 11.55h6.6"/><path d="M3.5 15.45l.6 7.35h15.8l.6-7.35"/><path d="M7.1 19.95h5.8M15.3 19.95H17"/></g>', // A heart going into a donation box (3.0.30).
		'contribute' => '<path d="M4 20h4L19 9a2.1 2.1 0 0 0-3-3L5 17z"/><path d="m14 8 3 3"/><path d="M13 20h7"/>',
		'contact'  => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="m3.5 7 8.5 6.5L20.5 7"/>',
		'about'    => '<circle cx="9" cy="7" r="4"/><path d="M2 21v-1a6 6 0 0 1 9-5.2"/><circle cx="17.5" cy="17.5" r="4.5"/><path d="M17.5 15.5v.01M17.5 17.5v2"/>',
		'telegram' => '<path d="m21 4-18 7 6 2 2 6 3-4 5 4z"/><path d="m9 13 8-6"/>',
		'youtube'  => '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3z"/>',
		'whatsapp' => '<path d="M3 21l1.6-4.8A8.5 8.5 0 1 1 8 19.5z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="bismika-icon bismika-icon--' . esc_attr( $name ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Keeps hyphenated words whole (3.0.30): "Anti-Islam" no longer breaks
 * into "Anti-" and "Islam" on narrow screens. Works on the text between
 * tags of already-escaped HTML.
 *
 * @param string $html Escaped HTML.
 * @return string
 */
function bismika_keep_hyphenated( $html ) {
	$parts = preg_split( '~(<[^>]*>)~', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( (array) $parts as $i => $part ) {
		if ( '' !== $part && '<' !== $part[0] ) {
			$parts[ $i ] = preg_replace( '~(?<![\w-])(\w+(?:-\w+)+)~u', '<span class="bismika-nowrap">$1</span>', $part );
		}
	}
	return implode( '', (array) $parts );
}
add_filter( 'render_block_core/site-tagline', 'bismika_keep_hyphenated' );

/*
 * Section numbers were removed in 3.0.1. Pages and templates saved before
 * then still carry them in their headings, so they are taken out as the
 * heading is drawn.
 */
add_filter( 'render_block_core/heading', static function ( $html ) {
	if ( false === strpos( (string) $html, 'bismika-head__num' ) ) {
		return $html;
	}
	return preg_replace( '#<span class="bismika-head__num">.*?</span>\s*#s', '', (string) $html );
} );

/**
 * Polemics rows: the excerpt shown as whole sentences, never cut mid-word.
 * The first sentence is kept; a second is added while the total stays
 * within 160 characters. The Read on link is dropped.
 */
add_filter( 'render_block_core/post-excerpt', static function ( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'bismika-pf-row__dek' ) && false === strpos( $class, 'bismika-pf-dek' ) ) {
		return $html;
	}
	$id   = get_the_ID();
	$text = $id ? trim( wp_strip_all_tags( has_excerpt( $id ) ? get_the_excerpt( $id ) : wp_trim_words( get_post_field( 'post_content', $id ), 60, '' ) ) ) : '';
	if ( '' === $text ) {
		return $html;
	}
	$parts = preg_split( '/(?<=[.?!])\s+(?=[A-Z“"‘\'])/u', $text );
	$out   = (string) array_shift( $parts );
	foreach ( $parts as $p ) {
		if ( mb_strlen( $out . ' ' . $p ) > 160 ) {
			break;
		}
		$out .= ' ' . $p;
	}
	if ( ! preg_match( '/[.?!…”"’]$/u', $out ) ) {
		$out .= '.';
	}
	return '<div class="wp-block-post-excerpt ' . esc_attr( $class ) . '"><p class="wp-block-post-excerpt__excerpt">' . esc_html( $out ) . '</p></div>';
}, 20, 2 );
