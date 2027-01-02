<?php
/**
 * inc/glossary-linker.php — Auto-link glossary terms inside post content.
 *
 * Scans single-post content and links the first occurrence of each
 * glossary CPT term to its glossary entry. Skips matches inside
 * existing <a> tags and headings (h1-h6), in the notes and in the
 * titles of books.
 *
 * OPT-IN by design: disabled unless the Theme Options toggle
 * 'bismika_glossary_autolink' is enabled. Per-post opt-out via the
 * '_bismika_disable_glossary_links' post meta key.
 *
 * Term list cached as a transient and invalidated when any glossary
 * post is created, updated, or deleted.
 *
 * @package Bismika_Allahuma
 * @since   2.14.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BISMIKA_GLOSSARY_CACHE_KEY', 'bismika_glossary_terms_v1' );

add_filter( 'the_content', 'bismika_glossary_link_terms', 12 );

/**
 * Replace first occurrence of each glossary term with a link.
 *
 * Runs at priority 12 so it executes after wpautop (10) and after the
 * heading-ID injection (15 in functions.php) — wait, wpautop is 10
 * and heading-IDs is 15; we want to run after wpautop but before
 * heading-IDs so we don't perturb the IDs. Priority 12 satisfies both.
 */
function bismika_glossary_link_terms( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( ! function_exists( 'bismika_opt' ) || ! bismika_opt( 'bismika_glossary_autolink' ) ) {
		return $content;
	}

	$post_id = get_the_ID();
	if ( $post_id && get_post_meta( $post_id, '_bismika_disable_glossary_links', true ) ) {
		return $content;
	}

	$terms = bismika_glossary_get_terms();
	if ( empty( $terms ) ) {
		return $content;
	}

	/*
	 * 3.0.42: every tag is its own token, so a term is only ever looked for
	 * in text, never inside an attribute (an image's alt text, an abbr's
	 * title), and never inside a link, a heading, code or a script. Within
	 * a run of text the earliest match is linked first and the search goes
	 * on after the new link, so one term is never linked inside another.
	 */
	$tokens = preg_split( '/(<!--.*?-->|<[^>]+>)/s', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	$skip   = 0;
	$notes  = 0;     // Open lists, counted from the Footnotes block down.
	$list   = false; // Under a heading such as Notes or References.
	$head   = null;  // The text of the heading being read.
	$italic = 0;     // Inside italics: a book's title, or a foreign word.
	$linked = [];
	$todo   = count( $terms );

	foreach ( $tokens as $i => $token ) {
		if ( '' === $token ) {
			continue;
		}
		if ( '<' === $token[0] ) {
			if ( preg_match( '/^<(\/?)(a|h[1-6]|script|style|code|pre|button|label|textarea|select)\b/i', $token, $m ) ) {
				$skip = '/' === $m[1] ? max( 0, $skip - 1 ) : $skip + 1;
			}
			/* 3.0.409: never in the notes, and in italics only where the term is the whole phrase, so a word of a book's title is left alone. */
			if ( preg_match( '/^<(\/?)h[1-6]\b/i', $token, $m ) ) {
				if ( '/' !== $m[1] ) {
					$head = '';
				} elseif ( null !== $head ) {
					$list = (bool) preg_match( '/^\s*(?:end|foot)?(?:notes|references|bibliography|works cited|sources)(?:\s+and\s+\p{L}+)?\s*:?\s*$/iu', $head );
					$head = null;
				}
			} elseif ( preg_match( '/^<(\/?)[ou]l\b/i', $token, $m ) ) {
				if ( '/' === $m[1] ) {
					$notes = max( 0, $notes - 1 );
				} elseif ( $notes || false !== strpos( $token, 'wp-block-footnotes' ) ) {
					$notes++;
				}
			} elseif ( preg_match( '/^<(\/?)(?:em|i|cite)\b/i', $token, $m ) ) {
				$italic = '/' === $m[1] ? max( 0, $italic - 1 ) : $italic + 1;
			}
			continue;
		}
		if ( null !== $head ) {
			$head .= $token;
		}
		if ( $notes || $list ) {
			continue;
		}
		if ( $skip > 0 || $todo <= 0 || ! preg_match( '/[\p{L}]/u', $token ) ) {
			continue;
		}
		$out = '';
		$pos = 0;
		while ( $todo > 0 ) {
			$best = null;
			foreach ( $terms as $key => $term ) {
				if ( isset( $linked[ $key ] ) ) {
					continue;
				}
				if ( $italic && trim( $token ) !== $term['title'] ) {
					continue;
				}
				$re = '/(?<![\p{L}\p{N}_])' . preg_quote( $term['title'], '/' ) . '(?![\p{L}\p{N}_])/u';
				if ( preg_match( $re, $token, $hit, PREG_OFFSET_CAPTURE, $pos ) && ( null === $best || $hit[0][1] < $best[1] ) ) {
					$best = array( $key, $hit[0][1], $hit[0][0] ); // longest first, so a tie keeps the longer term
				}
			}
			if ( null === $best ) {
				break;
			}
			list( $key, $at, $word ) = $best;
			$out           .= substr( $token, $pos, $at - $pos ) . '<a class="bismika-glossary-link" href="' . esc_url( $terms[ $key ]['url'] ) . '">' . $word . '</a>';
			$pos            = $at + strlen( $word );
			$linked[ $key ] = true;
			$todo--;
		}
		$tokens[ $i ] = $out . substr( $token, $pos );
	}

	return implode( '', $tokens );
}

/**
 * Get the cached glossary term list.
 *
 * Returns array of [ 'title' => ..., 'url' => ... ] entries, sorted
 * longest title first so multi-word terms win over single-word prefixes.
 */
function bismika_glossary_get_terms() {
	$cached = get_transient( BISMIKA_GLOSSARY_CACHE_KEY );
	if ( false !== $cached && is_array( $cached ) ) {
		return $cached;
	}

	$posts = get_posts( [
		'post_type'      => 'glossary',
		'post_status'    => 'publish',
		'posts_per_page' => 500,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	] );

	$terms = [];
	foreach ( $posts as $p ) {
		$title = trim( wp_strip_all_tags( $p->post_title ) );
		if ( $title === '' ) {
			continue;
		}
		$terms[] = [
			'title' => $title,
			'url'   => get_permalink( $p ),
		];
	}

	// Longest first — prevents "Allah" from claiming the slot before "Allah's Apostle".
	usort( $terms, static function ( $a, $b ) {
		return mb_strlen( $b['title'] ) - mb_strlen( $a['title'] );
	} );

	set_transient( BISMIKA_GLOSSARY_CACHE_KEY, $terms, HOUR_IN_SECONDS );
	return $terms;
}

/* Cache invalidation on glossary changes. */
add_action( 'save_post_glossary', 'bismika_glossary_flush_cache' );
add_action( 'deleted_post',       'bismika_glossary_flush_on_delete' );

function bismika_glossary_flush_cache() {
	delete_transient( BISMIKA_GLOSSARY_CACHE_KEY );
}

function bismika_glossary_flush_on_delete( $post_id ) {
	if ( 'glossary' === get_post_type( $post_id ) ) {
		delete_transient( BISMIKA_GLOSSARY_CACHE_KEY );
	}
}

/* Per-post toggle in the editor sidebar. */
add_action( 'add_meta_boxes_post', 'bismika_glossary_register_meta_box' );

function bismika_glossary_register_meta_box() {
	add_meta_box(
		'bismika_glossary_links',
		__( 'Glossary Linking', 'bismika' ),
		'bismika_glossary_meta_box_render',
		'post',
		'side',
		'low'
	);
}

function bismika_glossary_meta_box_render( $post ) {
	wp_nonce_field( 'bismika_glossary_meta_' . $post->ID, 'bismika_glossary_meta_nonce' );
	$disabled = (bool) get_post_meta( $post->ID, '_bismika_disable_glossary_links', true );
	?>
	<label>
		<input type="checkbox" name="bismika_disable_glossary_links" value="1" <?php checked( $disabled ); ?>>
		<?php esc_html_e( 'Do not auto-link glossary terms in this post.', 'bismika' ); ?>
	</label>
	<p class="description">
		<?php esc_html_e( 'Site-wide auto-linking is controlled in Theme Options → Advanced.', 'bismika' ); ?>
	</p>
	<?php
}

add_action( 'save_post_post', 'bismika_glossary_save_meta', 10, 2 );

function bismika_glossary_save_meta( $post_id, $post ) {
	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['bismika_glossary_meta_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_glossary_meta_nonce'] ) ), 'bismika_glossary_meta_' . $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( ! empty( $_POST['bismika_disable_glossary_links'] ) ) {
		update_post_meta( $post_id, '_bismika_disable_glossary_links', 1 );
	} else {
		delete_post_meta( $post_id, '_bismika_disable_glossary_links' );
	}
}

/* Front-end style — minimal, scoped, dark-mode aware. */
add_action( 'wp_enqueue_scripts', 'bismika_glossary_inline_style' );

function bismika_glossary_inline_style() {
	$css = '
.bismika-glossary-link{
	border-bottom:1px dotted var(--bm-primary,#4267b2);
	text-decoration:none;
	color:inherit;
}
.bismika-glossary-link:hover,
.bismika-glossary-link:focus{
	border-bottom-style:solid;
	color:var(--bm-primary,#4267b2);
}';
	wp_add_inline_style( 'bismika-base', $css );
}
