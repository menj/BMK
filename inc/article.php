<?php
/**
 * inc/article.php: the article page as a reading page (3.0.6).
 *
 * Four additions, none of which changes stored content:
 *
 * 1. Title and subtitle. A title written "Title: Subtitle" is marked up as
 *    two parts. By default the parts read as before; the article header,
 *    and the cards Theme Options names, set the subtitle on its own line
 *    in a lighter face.
 * 2. Reading column. The article text runs in a column of about 760
 *    pixels. On wide screens the table of contents moves beside it, kept
 *    in view while reading, with the current section marked
 *    (assets/js/article.js). Narrower screens keep it in the text.
 * 3. Share links in the metadata bar: copy link, X, Facebook, WhatsApp,
 *    email. Plain links; no third-party scripts.
 * 4. The diamond drop cap (inc/blocks.php marks the letter; single.css).
 *
 * Settings: Theme Options, Articles, Reading.
 * Files: assets/css/article.css, assets/js/article.js.
 *
 * @package Bismika_Allahuma
 * @since   3.0.6
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------
   1. Title and subtitle
   --------------------------------------------------------------- */

/**
 * Split "Title: Subtitle" markup. Leaves the title alone when the colon
 * sits inside quotation marks, after a number (Matthew 19:12 has no
 * space), or when either part is too short to stand alone.
 *
 * @param string $html Title markup (the heading, possibly with a link).
 */
function bismika_title_parts( $html ) {
	if ( ( false === strpos( $html, ': ' ) && false === strpos( $html, '? ' ) && false === strpos( $html, '! ' ) ) || false !== strpos( $html, 'bismika-title__sub' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'/>([^<>]*?\S)([:?!])\s+([^<>]+)</u',
		static function ( $m ) {
			$main = $m[1];
			$sub  = $m[3];
			$open = preg_match_all( '/["“”]/u', html_entity_decode( $main, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) % 2; // wptexturize writes the marks as entities.
			if ( $open || str_word_count( wp_strip_all_tags( $sub ) ) < 2 || mb_strlen( trim( $main ) ) < 3 ) {
				return $m[0];
			}
			// A question or an exclamation keeps its mark on the main title; a colon is set apart so the stylesheet can hide it.
			$mark = ':' !== $m[2] ? $m[2] : '<span class="bismika-title__colon">:</span>';
			return '><span class="bismika-title__main">' . $main . $mark . '</span> <span class="bismika-title__sub">' . $sub . '</span><';
		},
		$html,
		1
	);
}

add_filter( 'render_block_core/post-title', static function ( $html, $block ) {
	if ( is_admin() || ! bismika_opt( 'bismika_title_split' ) ) {
		return $html;
	}
	return bismika_title_parts( $html );
}, 20, 2 );

/* ---------------------------------------------------------------
   2. Reading column and the contents beside it
   --------------------------------------------------------------- */

/**
 * Wrap the article text in the reading column. With a table of contents
 * and the rail switched on, a copy of the table goes beside the text; the
 * one in the text stays for narrower screens, and CSS shows one of the
 * two. The copy's IDs are suffixed and its schema attributes dropped, so
 * the page keeps one table in its structured data.
 */
add_filter( 'render_block_core/post-content', static function ( $html, $block ) {
	if ( is_admin() || ! is_singular( 'post' ) || ! bismika_opt( 'bismika_reading_column' ) ) {
		return $html;
	}
	$class = (string) ( $block['attrs']['className'] ?? '' );
	if ( false === strpos( $class, 'bismika-prose' ) || (int) get_the_ID() !== (int) get_queried_object_id() ) {
		return $html;
	}
	$rail = '';
	if ( bismika_opt( 'bismika_toc_rail' ) && preg_match( '#<nav\b[^>]*class="[^"]*\bwp-toc\b[^"]*"[^>]*>.*?</nav>#is', $html, $m ) ) {
		$copy = $m[0];
		$copy = preg_replace( '#<link\b[^>]*itemprop[^>]*>#i', '', $copy );
		$copy = preg_replace( '#\s(?:itemscope|itemprop|itemtype|itemid)(?:="[^"]*")?#i', '', $copy );
		$copy = preg_replace( '#\b(id|aria-labelledby|aria-controls)="([^"]+)"#i', '$1="$2-rail"', $copy );
		$rail = '<aside class="bismika-rail" aria-label="' . esc_attr__( 'Contents', 'bismika' ) . '">' . $copy . '</aside>';
	}
	$mod = ( $rail ? ' has-rail' : '' ) . ( bismika_opt( 'bismika_rail_fill' ) ? ' is-fill' : '' );
	return '<div class="bismika-reading' . $mod . '">' . $rail . $html . '</div>';
}, 20, 2 );

/* ---------------------------------------------------------------
   3. Share links
   --------------------------------------------------------------- */

/**
 * The share links' icons. Networks use the owner's Minimalist Social Icons
 * Pack (assets/images/social/), as in the footer; copy link, email, print
 * and the device's own share sheet, which the pack has no mark for, are
 * small line icons drawn to sit with them.
 */
function bismika_share_icon( $name ) {
	if ( function_exists( 'bismika_brand_icon' ) && ! in_array( $name, array( 'link', 'email', 'print', 'more', 'device' ), true ) ) {
		$mark = bismika_brand_icon( $name, 16 );
		if ( '' !== $mark ) {
			return $mark;
		}
	}
	$paths = array(
		'link'   => '<path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1 1"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1-1"/>',
		'email'  => '<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>',
		'print'  => '<path d="M7 9V3.5h10V9"/><rect x="3.5" y="9" width="17" height="7.5" rx="1.5"/><path d="M7 14h10v6.5H7z"/><path d="M17 11.5h.01"/>',
		'more'   => '<path d="M12 5v14M5 12h14"/>',
		'device' => '<path d="M12 3v12"/><path d="m7.5 7.5 4.5-4.5 4.5 4.5"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7"/>',
	);
	return '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . ( $paths[ $name ] ?? '' ) . '</svg>';
}

/** The address that shares the article on one network. */
function bismika_share_url( $net, $url, $title, $image = '' ) {
	$u  = rawurlencode( $url );
	$t  = rawurlencode( $title );
	$ut = rawurlencode( $title . ' ' . $url );
	switch ( $net ) {
		case 'x':         return 'https://x.com/intent/post?url=' . $u . '&text=' . $t;
		case 'facebook':  return 'https://www.facebook.com/sharer/sharer.php?u=' . $u;
		case 'whatsapp':  return 'https://wa.me/?text=' . $ut;
		case 'telegram':  return 'https://t.me/share/url?url=' . $u . '&text=' . $t;
		case 'linkedin':  return 'https://www.linkedin.com/sharing/share-offsite/?url=' . $u;
		case 'reddit':    return 'https://www.reddit.com/submit?url=' . $u . '&title=' . $t;
		case 'bluesky':   return 'https://bsky.app/intent/compose?text=' . $ut;
		case 'threads':   return 'https://www.threads.net/intent/post?text=' . $ut;
		case 'pinterest': return 'https://www.pinterest.com/pin/create/button/?url=' . $u . '&description=' . $t . ( $image ? '&media=' . rawurlencode( $image ) : '' );
		case 'tumblr':    return 'https://www.tumblr.com/widgets/share/tool?canonicalUrl=' . $u . '&title=' . $t;
		case 'line':      return 'https://social-plugins.line.me/lineit/share?url=' . $u;
		case 'email':     return 'mailto:?subject=' . $t . '&body=' . $u;
	}
	return '';
}

/*
 * The share links (3.0.6; 3.0.93 a fuller menu). The row keeps copy link
 * and the four networks the site's readers use most; "More" opens a menu
 * with every network switched on in Theme Options, email, print, and the
 * device's own share sheet where the browser offers one. Plain links: no
 * third-party scripts or tracking.
 */
add_shortcode( 'bismika_share', static function ( $atts = array() ) {
	if ( ! bismika_opt( 'bismika_share_on' ) || ! is_singular() ) {
		return '';
	}
	static $nth = 0;
	$nth++;
	$panel_id = 'bismika-share-panel' . ( $nth > 1 ? '-' . $nth : '' );
	/* 3.0.95: [bismika_share place="end"] closes the article with the same links under a label. */
	$end = is_array( $atts ) && isset( $atts['place'] ) && 'end' === $atts['place'];
	if ( $end && ! bismika_opt( 'bismika_share_end' ) ) {
		return '';
	}
	$url   = get_permalink();
	$title = wp_strip_all_tags( get_the_title() );
	$image = (string) get_the_post_thumbnail_url( null, 'large' );
	$on    = array_intersect( array_keys( bismika_share_networks() ), (array) bismika_opt( 'bismika_share_networks' ) );
	$names = bismika_share_networks();
	$link  = static function ( $net, $class, $with_label ) use ( $url, $title, $image, $names ) {
		/* translators: %s: a social network, such as Telegram */
		$aria = 'email' === $net ? __( 'Share by email', 'bismika' ) : sprintf( __( 'Share on %s', 'bismika' ), $names[ $net ] );
		return '<a class="' . $class . ' bismika-share--' . $net . '" href="' . esc_url( bismika_share_url( $net, $url, $title, $image ) ) . '"' . ( 'email' === $net ? '' : ' target="_blank" rel="noopener nofollow"' ) . ( $with_label ? '' : ' aria-label="' . esc_attr( $aria ) . '" title="' . esc_attr( $aria ) . '"' ) . '>' . bismika_share_icon( $net ) . ( $with_label ? '<span>' . esc_html( $names[ $net ] ) . '</span>' : '' ) . '</a>';
	};

	$out  = '<span class="bismika-share">';
	$out .= '<button type="button" class="bismika-share__btn bismika-share__copy" data-url="' . esc_attr( $url ) . '" data-done="' . esc_attr__( 'Link copied', 'bismika' ) . '" aria-label="' . esc_attr__( 'Copy the link', 'bismika' ) . '" title="' . esc_attr__( 'Copy the link', 'bismika' ) . '">' . bismika_share_icon( 'link' ) . '</button>';
	foreach ( array_slice( array_values( array_intersect( array( 'x', 'facebook', 'whatsapp', 'telegram' ), $on ) ), 0, 4 ) as $net ) {
		$out .= $link( $net, 'bismika-share__btn', false );
	}

	/* The menu: every network, email, print, the device's share sheet. */
	$menu = '';
	foreach ( $on as $net ) {
		$menu .= $link( $net, 'bismika-share__item', true );
	}
	$menu .= '<button type="button" class="bismika-share__item bismika-share__print" data-bismika-print>' . bismika_share_icon( 'print' ) . '<span>' . esc_html__( 'Print or PDF', 'bismika' ) . '</span></button>';
	$menu .= '<button type="button" class="bismika-share__item bismika-share__device" data-title="' . esc_attr( $title ) . '" data-url="' . esc_attr( $url ) . '" hidden>' . bismika_share_icon( 'device' ) . '<span>' . esc_html__( 'More apps', 'bismika' ) . '</span></button>';
	$out .= '<span class="bismika-share__menu">'
		. '<button type="button" class="bismika-share__btn bismika-share__toggle" aria-expanded="false" aria-controls="' . esc_attr( $panel_id ) . '" aria-label="' . esc_attr__( 'More ways to share', 'bismika' ) . '" title="' . esc_attr__( 'More ways to share', 'bismika' ) . '">' . bismika_share_icon( 'more' ) . '</button>'
		. '<span class="bismika-share__panel" id="' . esc_attr( $panel_id ) . '" role="group" aria-label="' . esc_attr__( 'Share this article', 'bismika' ) . '">'
		. '<span class="bismika-share__head">' . esc_html__( 'Share this article', 'bismika' ) . '</span>'
		. '<span class="bismika-share__grid">' . $menu . '</span></span></span>';

	/* Add as a preferred source on Google: the icon and one word (3.0.18, inc/preferred-source.php). */
	if ( ! $end && is_singular( 'post' ) && function_exists( 'bismika_gps_on' ) && bismika_gps_on( 'share' ) ) { // the end row sits under the Google panel already
		$out .= bismika_gps_chip();
	}
	$out .= '</span>';
	if ( $end ) {
		/* One run of inline content: the block's wpautop wraps it in a single paragraph, which the stylesheet lays out as a row. */
		return '<div class="bismika-share-end"><span class="bismika-share-end__label">' . esc_html__( 'Share this response', 'bismika' ) . '</span>' . $out . '</div>';
	}
	return $out;
} );

/* ---------------------------------------------------------------
   4. A related article inside the text (3.0.95)
   --------------------------------------------------------------- */

/**
 * One article on the same ground, for the "Related" line inside the text:
 * the newest published article sharing the most tags, else the newest in
 * the primary subject. Cached per article for a day.
 *
 * @param int $post_id Article.
 * @return WP_Post|null
 */
function bismika_inline_related_pick( $post_id ) {
	$key  = 'bismika_inrel_' . (int) $post_id;
	$have = get_transient( $key );
	if ( false !== $have ) {
		$p = $have ? get_post( (int) $have ) : null;
		return ( $p && 'publish' === $p->post_status ) ? $p : null;
	}
	$pick = 0;
	$tags = wp_get_post_terms( $post_id, 'post_tag', array( 'fields' => 'ids' ) );
	if ( $tags && ! is_wp_error( $tags ) ) {
		$cands = get_posts( array( 'tag__in' => $tags, 'post__not_in' => array( $post_id ), 'numberposts' => 20, 'fields' => 'ids', 'no_found_rows' => true ) );
		$best  = -1;
		foreach ( $cands as $id ) { // newest first, so the first with the most shared tags wins
			$shared = count( array_intersect( $tags, (array) wp_get_post_terms( $id, 'post_tag', array( 'fields' => 'ids' ) ) ) );
			if ( $shared > $best ) {
				$best = $shared;
				$pick = (int) $id;
			}
		}
	}
	if ( ! $pick && function_exists( 'bismika_primary_category' ) ) {
		$cat = bismika_primary_category( $post_id );
		$cat = is_object( $cat ) ? (int) $cat->term_id : (int) $cat;
		if ( $cat ) {
			$ids  = get_posts( array( 'cat' => $cat, 'post__not_in' => array( $post_id ), 'numberposts' => 1, 'fields' => 'ids', 'no_found_rows' => true ) );
			$pick = $ids ? (int) $ids[0] : 0;
		}
	}
	set_transient( $key, $pick, DAY_IN_SECONDS );
	return $pick ? get_post( $pick ) : null;
}

/**
 * The Related card (3.0.96): the article's picture, its subject as a
 * kicker, the title in the serif, its summary in one or two lines and a
 * "Read the response" cue. The whole card is the link.
 *
 * @param WP_Post $rel Article to show.
 */
function bismika_inline_related_card( $rel ) {
	$url   = get_permalink( $rel );
	$title = wp_strip_all_tags( get_the_title( $rel ) );
	$sum   = trim( (string) $rel->post_excerpt );
	$sum   = '' !== $sum ? wp_trim_words( wp_strip_all_tags( $sum ), 24, '…' ) : '';
	$cat   = function_exists( 'bismika_primary_category' ) ? bismika_primary_category( $rel->ID ) : null;
	$cat   = is_object( $cat ) ? $cat->name : '';
	$thumb = has_post_thumbnail( $rel ) ? get_the_post_thumbnail( $rel, 'medium', array( 'class' => 'bismika-relcard__img', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ) : '';
	if ( '' === $thumb ) {
		$thumb = '<img class="bismika-relcard__img is-fallback" src="' . esc_url( BISMIKA_LOGO_NAVY_URL ) . '" alt="" loading="lazy" decoding="async">';
	}
	return '<aside class="bismika-relcard" aria-label="' . esc_attr__( 'Related response', 'bismika' ) . '">'
		. '<a class="bismika-relcard__link" href="' . esc_url( $url ) . '">'
		. '<span class="bismika-relcard__media">' . $thumb . '</span>'
		. '<span class="bismika-relcard__body">'
		. '<span class="bismika-relcard__kicker">' . esc_html__( 'Related', 'bismika' ) . ( '' !== $cat ? '<span class="bismika-relcard__cat">' . esc_html( $cat ) . '</span>' : '' ) . '</span>'
		. '<span class="bismika-relcard__title">' . esc_html( $title ) . '</span>'
		. ( '' !== $sum ? '<span class="bismika-relcard__sum">' . esc_html( $sum ) . '</span>' : '' )
		. '<span class="bismika-relcard__cue">' . esc_html__( 'Read the response', 'bismika' ) . '<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>'
		. '</span></a></aside>';
}

/*
 * The "Related" line goes after paragraph N (Theme Options), only between
 * two plain paragraphs (never beside a verse, hadith or quotation), never
 * where an in-article ad will stand, and only when at least three
 * paragraphs follow. It is an <aside>, so the ad slots count past it.
 */
add_filter( 'the_content', static function ( $content ) {
	if ( ! bismika_opt( 'bismika_related_inline' ) || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! function_exists( 'bismika_ads_paragraph_ends' ) ) {
		return $content;
	}
	$post = get_post();
	$rel  = $post ? bismika_inline_related_pick( $post->ID ) : null;
	if ( ! $rel ) {
		return $content;
	}
	$ends  = bismika_ads_paragraph_ends( $content );
	$total = count( $ends );
	$from  = max( 2, (int) bismika_opt( 'bismika_related_inline_after' ) );
	$ad_at = array();
	if ( function_exists( 'bismika_get_ad' ) && '' !== bismika_get_ad( 'in_content' ) ) {
		$a = max( 1, (int) bismika_opt( 'bismika_ads_incontent_after' ) );
		$r = max( 0, (int) bismika_opt( 'bismika_ads_incontent_repeat' ) );
		for ( $i = 0; $i < 5; $i++ ) {
			$ad_at[] = $a + $i * $r;
			$ad_at[] = $a + $i * $r + 1; // a line on either side of an ad would crowd it
			if ( ! $r ) {
				break;
			}
		}
	}
	for ( $n = $from; $n <= $total - 3; $n++ ) {
		if ( empty( $ends[ $n - 1 ]['between'] ) || in_array( $n, $ad_at, true ) ) {
			continue;
		}
		$line = bismika_inline_related_card( $rel );
		return substr_replace( $content, $line, $ends[ $n - 1 ]['offset'], 0 );
	}
	return $content;
}, 24 );

/* ---------------------------------------------------------------
   Files
   --------------------------------------------------------------- */

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-article', BISMIKA_URI . '/assets/css/article.css', array( 'bismika-single' ), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-article', BISMIKA_URI . '/assets/js/article.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 25 );

/* 3.0.33: text fills the width of the page (Theme Options, Articles, Reading): articles, pages and video notes. */
add_filter( 'body_class', static function ( $classes ) {
	if ( bismika_opt( 'bismika_rail_fill' ) ) {
		$classes[] = 'bismika-fill';
	}
	return $classes;
} );

/* The subtitle on its own line where Theme Options asks for it. */
add_filter( 'body_class', static function ( $classes ) {
	if ( bismika_opt( 'bismika_title_split' ) && bismika_opt( 'bismika_title_split_cards' ) ) {
		$classes[] = 'bismika-split-cards';
	}
	return $classes;
} );

/*
 * Shortcode blocks inside patterns: WordPress runs a template's shortcodes
 * before it expands its patterns, so [bismika_share] in the article header
 * pattern would print as text. Run it when the block renders.
 */
add_filter( 'render_block_core/shortcode', static function ( $html ) {
	/* 3.0.84: every theme shortcode, [bismika_meta] in the header included. */
	if ( ! preg_match( '/\[bismika_[a-z_]+/', $html ) ) {
		return $html;
	}
	$html = do_shortcode( $html );
	/* 3.0.93: the block wraps its text in <p>; a theme part that is a block of its own (a cell, the facts line) is unwrapped, so no empty paragraphs open gaps around it. */
	return preg_replace( '~^\s*<p>\s*(<div\b.*</div>)\s*</p>\s*$~s', '$1', $html );
}, 10 );

/**
 * Remove repeats of an "Updated" note (div.bismika-note) already in the
 * markup, keeping the first, with the HTML block comments around a repeat
 * (3.0.84). Used by Site Setup's note_dupes step and when pages are shown.
 *
 * @param string $html Article markup.
 */
function bismika_note_dupes( $html ) {
	if ( substr_count( (string) $html, 'bismika-note' ) < 2 ) {
		return $html;
	}
	$seen = array();
	return preg_replace_callback(
		'#(?:<!-- wp:html -->\s*)?(<div class="bismika-note">.*?</div>)(?:\s*<!-- /wp:html -->)?\s*#s',
		static function ( $m ) use ( &$seen ) {
			$key = preg_replace( '/\s+/', ' ', $m[1] );
			if ( isset( $seen[ $key ] ) ) {
				return '';
			}
			$seen[ $key ] = true;
			return $m[0];
		},
		(string) $html
	);
}
add_filter( 'the_content', 'bismika_note_dupes', 8 );

/**
 * Plain text for comparing two copies of a passage: no tags, no
 * honorific in any of its forms, single spaces (3.0.86).
 *
 * @param string $html Markup.
 */
function bismika_compare_text( $html ) {
	$t = html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	if ( function_exists( 'mb_check_encoding' ) && ! mb_check_encoding( $t, 'UTF-8' ) ) { // 3.0.97: a stray byte in an old article made the /u patterns return null
		$t = mb_convert_encoding( $t, 'UTF-8', 'UTF-8' );
	}
	$t = (string) preg_replace( '/\x{FDFA}|\((?:P|p|pbuh|PBUH|SAW|saw|SAWS|s\.a\.w\.)\)|\(peace be upon him\)|peace be upon him/u', '', $t );
	return trim( (string) preg_replace( '/\s+/u', ' ', $t ) );
}

/** Whether markup already holds a passage, compared as text (3.0.86). */
function bismika_text_contains( $html, $passage ) {
	$needle = bismika_compare_text( $passage );
	if ( '' === $needle ) {
		return false;
	}
	/* The opening of the passage is enough, and survives later edits further in. */
	$needle = mb_substr( $needle, 0, 160 );
	return false !== mb_strpos( bismika_compare_text( $html ), $needle );
}

/**
 * Remove a second copy of an inserted passage that follows the first and
 * reads the same (3.0.86). The passage is found by its opening markup up
 * to the first link or line break; the copies are compared as text.
 *
 * @param string $html  Article markup.
 * @param string $added The inserted passage as the data file has it.
 */
function bismika_insert_dupes( $html, $added ) {
	$marker = preg_split( '/href=|\r|\n/', (string) $added )[0];
	$marker = trim( mb_substr( $marker, 0, 160 ) );
	if ( mb_strlen( $marker ) < 12 ) {
		return $html;
	}
	$a = strpos( $html, $marker );
	while ( false !== $a ) {
		$b = strpos( $html, $marker, $a + strlen( $marker ) );
		if ( false === $b ) {
			break;
		}
		$first  = substr( $html, $a, $b - $a );
		$second = substr( $html, $b, strlen( $first ) );
		/* The second copy may differ in length (honorific forms): take it up to where the first's ending text recurs. */
		$tail = mb_substr( bismika_compare_text( $first ), -60 );
		if ( bismika_compare_text( $second ) !== bismika_compare_text( $first ) ) {
			$len = strlen( $first );
			$found = false;
			for ( $d = -12; $d <= 12; $d++ ) {
				$try = substr( $html, $b, $len + $d );
				if ( bismika_compare_text( $try ) === bismika_compare_text( $first ) ) {
					$second = $try;
					$found  = true;
					break;
				}
			}
			if ( ! $found ) {
				$a = $b;
				continue;
			}
		}
		unset( $tail );
		$html = substr( $html, 0, $b ) . substr( $html, $b + strlen( $second ) );
		$a    = strpos( $html, $marker );
		$a    = false === $a ? false : $a; // look again from the first copy for a third
		if ( false !== $a && false === strpos( $html, $marker, $a + strlen( $marker ) ) ) {
			break;
		}
	}
	return $html;
}
