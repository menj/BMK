<?php
/**
 * inc/authors/authors.php: writers' names (3.0.1).
 *
 * Articles on this site are posted from one account; each article's Writer
 * field ("guest-author", or "BS_guest_author_name" from the plugin the site
 * used before) names who wrote it. Theme Options, Authors, controls all of
 * it: on or off, a writer for articles with none named, which content has
 * the field, how two or more writers are joined, whether lists and feeds
 * use it too, the writer in structured data, and a Writer column in the
 * Posts list.
 *
 * Where the name appears: the byline block, the_author() and every call
 * for an author's display name (feeds, templates, other code); structured
 * data and Rank Math's article. Author archive links lead to the About page
 * (inc/privacy.php). The editor sidebar has a Writer panel; the classic
 * editor a Writer box.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_AUTHOR_META = 'guest-author';

/** Whether the theme names writers on this request. */
function bismika_authors_on() {
	if ( ! bismika_opt( 'bismika_authors_on' ) ) {
		return false;
	}
	return ! ( function_exists( 'bismika_absorbed_loaded' ) && bismika_absorbed_loaded( 'guestauthors' ) );
}

/**
 * The writers named on a post, in order.
 *
 * @param int|WP_Post|null $post Post.
 * @return string[]
 */
function bismika_byline_names( $post = null ) {
	$post = get_post( $post );
	if ( ! $post || ! in_array( $post->post_type, (array) bismika_opt( 'bismika_authors_types' ), true ) ) {
		return array();
	}
	foreach ( array( BISMIKA_AUTHOR_META, 'BS_guest_author_name' ) as $key ) {
		$raw = (string) get_post_meta( $post->ID, $key, true );
		if ( '' !== trim( $raw ) ) {
			return array_values( array_filter( array_map( static function ( $n ) {
				$n = trim( sanitize_text_field( $n ) );
				return function_exists( 'bismika_faruqi_text' ) ? bismika_faruqi_text( $n ) : $n;
			}, explode( ',', $raw ) ) ) );
		}
	}
	return array();
}

/** Names joined as Theme Options says. */
function bismika_byline_join( array $names ) {
	if ( count( $names ) < 2 ) {
		return (string) reset( $names );
	}
	switch ( bismika_opt( 'bismika_authors_join' ) ) {
		case 'comma':
			return implode( ', ', $names );
		case 'ampersand':
			return implode( ' & ', $names );
	}
	$last = array_pop( $names );
	/* translators: 1: names before the last, 2: last name */
	return sprintf( __( '%1$s and %2$s', 'bismika' ), implode( ', ', $names ), $last );
}

/**
 * The byline for a post: its writers, else the default writer, else ''.
 *
 * @param int|WP_Post|null $post Post.
 * @return string
 */
function bismika_byline_name( $post = null ) {
	if ( ! bismika_authors_on() ) {
		return '';
	}
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$names = bismika_byline_names( $post );
	if ( $names && ( 'singular' !== bismika_opt( 'bismika_authors_where' ) || is_singular() || is_admin() ) ) {
		return bismika_byline_join( $names );
	}
	if ( in_array( $post->post_type, (array) bismika_opt( 'bismika_authors_types' ), true ) ) {
		return trim( (string) bismika_opt( 'bismika_authors_default' ) );
	}
	return '';
}

/* ------------------------------------------------------------------ */
/* Where names appear                                                   */
/* ------------------------------------------------------------------ */

/* The byline block reads the account's name: its text is replaced with the writer's. */
add_filter( 'render_block_core/post-author-name', static function ( $html, $block, $instance ) {
	$id   = isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : get_the_ID();
	$name = bismika_byline_name( $id );
	if ( '' === $name || '' === (string) $html ) {
		return $html;
	}
	$done = false;
	$out  = preg_replace_callback( '#(<a\b[^>]*>)(.*?)(</a>)#s', static function ( $m ) use ( $name, &$done ) {
		$done = true;
		return $m[1] . esc_html( $name ) . $m[3];
	}, $html, 1 );
	if ( ! $done ) {
		$out = preg_replace( '#(<div\b[^>]*>)(.*?)(</div>\s*)$#s', '$1' . str_replace( array( '\\', '$' ), array( '\\\\', '\$' ), esc_html( $name ) ) . '$3', $html, 1 );
	}
	return $out;
}, 10, 3 );

/** The post a name filter runs for: the loop's, else the article shown. */
function bismika_byline_context_post() {
	$id = get_the_ID();
	if ( ! $id ) {
		$q  = get_queried_object();
		$id = $q instanceof WP_Post ? $q->ID : 0;
	}
	return $id;
}

add_filter( 'the_author', static function ( $name ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $name;
	}
	$id    = bismika_byline_context_post();
	$guest = $id ? bismika_byline_name( $id ) : '';
	return '' !== $guest ? $guest : $name;
}, 20 );

add_filter( 'get_the_author_display_name', static function ( $value ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $value;
	}
	$id    = bismika_byline_context_post();
	$guest = $id ? bismika_byline_name( $id ) : '';
	return '' !== $guest ? $guest : $value;
}, 20 );

/* Structured data: the article names the writer, Rank Math's too. */
add_filter( 'rank_math/json_ld', static function ( $data ) {
	if ( ! is_array( $data ) || ! is_singular() || ! bismika_authors_on() || ! bismika_opt( 'bismika_authors_schema' ) ) {
		return $data;
	}
	$names = bismika_byline_names( get_queried_object_id() );
	if ( ! $names ) {
		$default = trim( (string) bismika_opt( 'bismika_authors_default' ) );
		$names   = '' !== $default ? array( $default ) : array();
	}
	if ( ! $names ) {
		return $data;
	}
	$people = array();
	foreach ( $names as $n ) {
		$people[] = array( '@type' => 'Person', '@id' => home_url( '/' ) . '#/schema/person/' . sanitize_title( $n ), 'name' => $n );
	}
	foreach ( $data as $key => $node ) {
		$types = (array) ( $node['@type'] ?? array() );
		if ( array_intersect( $types, array( 'Article', 'BlogPosting', 'NewsArticle', 'ScholarlyArticle' ) ) || 'richSnippet' === $key ) {
			$data[ $key ]['author'] = 1 === count( $people ) ? $people[0] : $people;
		}
	}
	/* Rank Math's Person node for the account is no longer the article's author. */
	foreach ( $data as $key => $node ) {
		if ( 'Person' === ( $node['@type'] ?? '' ) && false !== strpos( (string) ( $node['@id'] ?? '' ), '/author/' ) ) {
			unset( $data[ $key ] );
		}
	}
	return $data;
}, 30 );

/* ------------------------------------------------------------------ */
/* Editing                                                              */
/* ------------------------------------------------------------------ */

add_action( 'init', static function () {
	foreach ( (array) bismika_opt( 'bismika_authors_types' ) as $type ) {
		if ( post_type_exists( $type ) ) {
			add_post_type_support( $type, 'custom-fields' ); // The editor saves the Writer field through the REST API.
			register_post_meta( $type, BISMIKA_AUTHOR_META, array(
				'show_in_rest'      => true,
				'single'            => true,
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			) );
		}
	}
}, 20 );

/* Block editor: a Writer panel in the sidebar. */
add_action( 'enqueue_block_editor_assets', static function () {
	if ( ! bismika_authors_on() ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && ! in_array( $screen->post_type, (array) bismika_opt( 'bismika_authors_types' ), true ) ) {
		return;
	}
	wp_enqueue_script( 'bismika-authors-editor', BISMIKA_URI . '/assets/js/authors-editor.js', array( 'wp-plugins', 'wp-editor', 'wp-components', 'wp-data', 'wp-element', 'wp-i18n', 'wp-core-data' ), BISMIKA_VERSION, true );
	wp_localize_script( 'bismika-authors-editor', 'bismikaAuthors', array( 'key' => BISMIKA_AUTHOR_META, 'fallback' => (string) bismika_opt( 'bismika_authors_default' ) ) );
} );

/* Classic editor: a Writer box. */
add_action( 'add_meta_boxes', static function ( $type ) {
	if ( ! bismika_authors_on() || ! in_array( $type, (array) bismika_opt( 'bismika_authors_types' ), true ) ) {
		return;
	}
	add_meta_box( 'bismika-writer', __( 'Writer', 'bismika' ), static function ( $post ) {
		wp_nonce_field( 'bismika_writer', 'bismika_writer_nonce' );
		printf(
			'<p><label class="screen-reader-text" for="bismika-writer-field">%1$s</label><input type="text" class="widefat" id="bismika-writer-field" name="bismika_writer" value="%2$s" placeholder="%3$s"></p><p class="description">%4$s</p>',
			esc_html__( 'Writer', 'bismika' ),
			esc_attr( (string) get_post_meta( $post->ID, BISMIKA_AUTHOR_META, true ) ),
			esc_attr( (string) bismika_opt( 'bismika_authors_default' ) ),
			esc_html__( 'Separate two or more writers with commas. Empty: the writer set in Theme Options, Authors.', 'bismika' )
		);
	}, $type, 'side', 'high', array( '__back_compat_meta_box' => true ) );
} );
add_action( 'save_post', static function ( $post_id ) {
	if ( ! isset( $_POST['bismika_writer_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_writer_nonce'] ) ), 'bismika_writer' ) ) {
		return;
	}
	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$value = isset( $_POST['bismika_writer'] ) ? sanitize_text_field( wp_unslash( $_POST['bismika_writer'] ) ) : '';
	if ( '' === $value ) {
		delete_post_meta( $post_id, BISMIKA_AUTHOR_META );
	} else {
		update_post_meta( $post_id, BISMIKA_AUTHOR_META, $value );
	}
} );

/* A Writer column in the Posts list. */
add_action( 'admin_init', static function () {
	if ( ! bismika_authors_on() || ! bismika_opt( 'bismika_authors_column' ) ) {
		return;
	}
	foreach ( (array) bismika_opt( 'bismika_authors_types' ) as $type ) {
		add_filter( "manage_{$type}_posts_columns", static function ( $cols ) {
			$out = array();
			foreach ( $cols as $k => $v ) {
				$out[ $k ] = $v;
				if ( 'title' === $k ) {
					$out['bismika_writer'] = __( 'Writer', 'bismika' );
				}
			}
			return $out;
		} );
		add_action( "manage_{$type}_posts_custom_column", static function ( $col, $id ) {
			if ( 'bismika_writer' === $col ) {
				$names = bismika_byline_names( $id );
				echo $names ? esc_html( bismika_byline_join( $names ) ) : '<span aria-hidden="true">—</span>';
			}
		}, 10, 2 );
	}
} );

/**
 * A byline typed into the article itself, at its head: <div class="author">
 * Name</div>, <div id="author">Name</div>, or a bold name alone on the first
 * line ("<strong>Asif Iqbal</strong>"). Returns the name(s) and the
 * article without that line, or null when the article opens otherwise.
 * Site Setup (step `bylines`) moves such names into the Writer field.
 *
 * @param string $content Article HTML.
 * @param string $title   Article title (a bold first line equal to it is a heading, not a byline).
 * @return array{0:string,1:string}|null
 */
function bismika_byline_in_text( $content, $title = '' ) {
	$lead = '(\A(?:\s|<!--(?!\s*/?wp:).*?-->|<!--\s*wp:(?:paragraph|html|freeform)[^>]*-->)*)';
	$name = '([^<>\n]{3,90}?)';
	$is_name = static function ( $text ) use ( $title ) {
		$text = trim( html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' ) );
		if ( '' === $text || strcasecmp( $text, trim( wp_strip_all_tags( $title ) ) ) === 0 || preg_match( '/[:.?!]$|\d|^[IVXL]+\.\s/', $text ) || ( strtoupper( $text ) === $text && preg_match( '/[A-Z]{3}/', $text ) ) ) {
			return false;
		}
		$words = preg_split( '/\s+/', $text );
		if ( count( $words ) > 8 ) {
			return false;
		}
		foreach ( $words as $w ) {
			if ( ! preg_match( '/^(?:&|and|bin|binti|ibn|al-\S+|el-\S+|de|van|von|[A-Z][\p{L}\'’.\-]*|\'[A-Z][\p{L}\'’.\-]*)$/u', $w ) ) {
				return false;
			}
		}
		return true;
	};
	$tidy = static function ( $text ) {
		$text = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' ) ) );
		return preg_replace( '/\s*(?:&|\band\b)\s*/', ', ', $text );
	};

	/* <div class="author">Name</div> or <div id="author">Name</div>, perhaps with a source line after the name. */
	if ( preg_match( '#' . $lead . '<div (?:class|id)="author">\s*' . $name . '\s*(</div>|\R|<br\s*/?>)#su', $content, $m ) && $is_name( $m[2] ) ) {
		$rest = '</div>' === $m[3] ? '' : '<div class="author">';
		$out  = $m[1] . ( '' === $rest ? '' : $rest ) . substr( $content, strlen( $m[0] ) );
		$out  = preg_replace( '#<div class="author">\s*</div>#', '', $out );
		return array( $tidy( $m[2] ), ltrim( $out ) );
	}
	/* A bold name alone on the first line. */
	if ( preg_match( '#' . $lead . '(?:<p>\s*)?<(strong|b)>\s*' . $name . '\s*</\2>\s*(?:</p>)?\s*(?:<!--\s*/wp:paragraph\s*-->)?(?=\R\s*\R|\R?\s*<(?:p|em|div|h\d|blockquote|img)\b)#su', $content, $m ) && $is_name( $m[3] ) ) {
		return array( $tidy( $m[3] ), ltrim( $m[1] . substr( $content, strlen( $m[0] ) ) ) );
	}
	return null;
}
