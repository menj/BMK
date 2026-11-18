<?php
/**
 * inc/glossary-linker.php — Auto-link glossary terms inside post content.
 *
 * Scans single-post content and links the first occurrence of each
 * glossary CPT term to its glossary entry. Skips matches inside
 * existing <a> tags and headings (h1-h6) to avoid nested links and
 * visual noise in titles.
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

	// Tokenise content so we can skip text inside <a> and <h1-6>.
	$tokens = preg_split(
		'/(<\/?(?:a|h[1-6])\b[^>]*>)/i',
		$content,
		-1,
		PREG_SPLIT_DELIM_CAPTURE
	);

	$skip_depth = 0;
	$linked     = [];

	foreach ( $tokens as $i => $token ) {
		if ( '' === $token ) {
			continue;
		}

		if ( preg_match( '/^<(\/?)(a|h[1-6])\b/i', $token, $m ) ) {
			if ( '/' === $m[1] ) {
				$skip_depth = max( 0, $skip_depth - 1 );
			} else {
				$skip_depth++;
			}
			continue;
		}

		if ( $skip_depth > 0 ) {
			continue;
		}

		foreach ( $terms as $key => $term ) {
			if ( isset( $linked[ $key ] ) ) {
				continue;
			}
			$pattern = '/\b' . preg_quote( $term['title'], '/' ) . '\b/u';
			$count   = 0;
			$new     = preg_replace(
				$pattern,
				'<a class="bismika-glossary-link" href="' . esc_url( $term['url'] ) . '">$0</a>',
				$token,
				1,
				$count
			);
			if ( $count > 0 && null !== $new ) {
				$tokens[ $i ] = $new;
				$linked[ $key ] = true;
				$token          = $new; // continue scanning the same chunk for other terms
			}
		}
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
