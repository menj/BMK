<?php
/**
 * inc/languages/languages.php: translations of an article, told to search
 * engines (hreflang), built in (3.0.2).
 *
 * When an article has a translation elsewhere (a Malay, Arabic or Urdu
 * version on this site or on a partner's), the editor lists it in the
 * article's "Translations" box: a language code and the address. The page
 * then carries <link rel="alternate" hreflang="…"> for each, plus itself,
 * so search engines send each reader to the version in their language.
 * x-default names the version for everyone else.
 *
 * - Articles, pages and any post type chosen in Theme Options, Languages;
 *   subjects and tags (their edit screens); the front page.
 * - An article's own language can differ from the site's (<html lang>),
 *   set in the same box.
 * - The same alternates go into Rank Math's XML sitemaps as <xhtml:link>.
 * - The Posts and Pages lists show how many translations each item has.
 * - Theme Options, Languages checks every listed address (codes, x-default,
 *   the 100-alternate limit, an address claimed by two items, a translation
 *   on this site that does not point back) and exports or imports the
 *   whole list as CSV.
 *
 * Stored as _bismika_alternates (code => URL) on posts and terms, and
 * _bismika_html_lang on posts.
 *
 * If a separate plugin with the same job is active, the theme waits and
 * inc/compat/absorbed.php takes over from it.
 *
 * Script: assets/js/languages-admin.js. Styles: assets/css/languages-admin.css.
 *
 * @package Bismika_Allahuma
 * @since   3.0.2
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_ALT_META  = '_bismika_alternates';
const BISMIKA_LANG_META = '_bismika_html_lang';
const BISMIKA_ALT_LIMIT = 100;

/** Whether the theme's translations feature runs on this request. */
function bismika_alt_on() {
	return ! ( function_exists( 'bismika_absorbed_loaded' ) && bismika_absorbed_loaded( 'languages' ) );
}

/** Post types with a Translations box. */
function bismika_alt_types() {
	$types = (array) bismika_opt( 'bismika_alt_post_types', array( 'post', 'page' ) );
	return array_values( array_filter( $types, 'post_type_exists' ) );
}

/** Taxonomies with translation fields. */
function bismika_alt_taxonomies() {
	return array_values( array_filter( (array) apply_filters( 'bismika_alt_taxonomies', array( 'category', 'post_tag' ) ), 'taxonomy_exists' ) );
}

/**
 * A language code as hreflang writes it (en, en-GB, zh-Hant, es-419,
 * x-default), or '' when it is not one.
 */
function bismika_alt_code( $code ) {
	$code = str_replace( '_', '-', trim( (string) $code ) );
	if ( 'x-default' === strtolower( $code ) ) {
		return 'x-default';
	}
	if ( ! preg_match( '/^([a-zA-Z]{2,3})(?:-([a-zA-Z]{4}))?(?:-([a-zA-Z]{2}|\d{3}))?$/', $code, $m ) ) {
		return '';
	}
	return strtolower( $m[1] ) . ( ! empty( $m[2] ) ? '-' . ucfirst( strtolower( $m[2] ) ) : '' ) . ( ! empty( $m[3] ) ? '-' . strtoupper( $m[3] ) : '' );
}

/** Languages offered in the code field (any valid code may still be typed). */
function bismika_alt_suggestions() {
	return array(
		'x-default' => __( 'Everyone else (x-default)', 'bismika' ),
		'en'        => 'English', 'en-GB' => 'English (UK)', 'en-US' => 'English (US)',
		'ms'        => 'Bahasa Melayu', 'id' => 'Bahasa Indonesia', 'ar' => 'العربية', 'ur' => 'اردو',
		'fa'        => 'فارسی', 'tr' => 'Türkçe', 'bn' => 'বাংলা', 'hi' => 'हिन्दी', 'sw' => 'Kiswahili',
		'ha'        => 'Hausa', 'so' => 'Soomaali', 'bs' => 'Bosanski', 'sq' => 'Shqip', 'fr' => 'Français',
		'de'        => 'Deutsch', 'es' => 'Español', 'pt' => 'Português', 'it' => 'Italiano', 'nl' => 'Nederlands',
		'ru'        => 'Русский', 'zh-Hans' => '中文（简体）', 'zh-Hant' => '中文（繁體）', 'ja' => '日本語', 'ko' => '한국어',
		'he'        => 'עברית', 'el' => 'Ελληνικά', 'ta' => 'தமிழ்', 'tl' => 'Filipino',
	);
}

/** Clean a submitted list into code => URL, deduplicated, at most the limit. */
function bismika_alt_clean( $codes, $urls ) {
	$out = array();
	foreach ( array_values( (array) $codes ) as $i => $code ) {
		$code = bismika_alt_code( $code );
		$url  = esc_url_raw( trim( (string) ( array_values( (array) $urls )[ $i ] ?? '' ) ), array( 'http', 'https' ) );
		if ( '' === $code || '' === $url || isset( $out[ $code ] ) ) {
			continue;
		}
		$out[ $code ] = $url;
		if ( count( $out ) >= BISMIKA_ALT_LIMIT ) {
			break;
		}
	}
	return $out;
}

/** An item's alternates. */
function bismika_alt_get( $id, $kind = 'post' ) {
	$v = 'term' === $kind ? get_term_meta( $id, BISMIKA_ALT_META, true ) : get_post_meta( $id, BISMIKA_ALT_META, true );
	return is_array( $v ) ? $v : array();
}

/** The language an item is written in, as hreflang writes it. */
function bismika_alt_self_code( $post_id = 0 ) {
	$own = $post_id ? bismika_alt_code( (string) get_post_meta( $post_id, BISMIKA_LANG_META, true ) ) : '';
	return '' !== $own ? $own : ( bismika_alt_code( get_bloginfo( 'language' ) ) ?: 'en' );
}

/** Normalised address for comparing. */
function bismika_alt_norm( $url ) {
	return untrailingslashit( strtolower( preg_replace( '~^https?://(www\.)?~i', '', trim( (string) $url ) ) ) );
}

/** The full set for one page: its alternates plus itself, code => URL. */
function bismika_alt_set( array $alts, $self_url, $self_code ) {
	if ( ! $alts ) {
		return array();
	}
	$self = bismika_alt_norm( $self_url );
	foreach ( $alts as $code => $url ) {
		/* x-default may be this page too; the page still names its own language. */
		if ( 'x-default' !== $code && bismika_alt_norm( $url ) === $self ) {
			return $alts;
		}
	}
	if ( $self_url && ! isset( $alts[ $self_code ] ) ) {
		$alts = array( $self_code => $self_url ) + $alts;
	}
	return $alts;
}

/** The set for the page being shown, or array(). */
function bismika_alt_current() {
	if ( is_front_page() ) {
		$front = (int) get_option( 'page_on_front' );
		if ( $front ) {
			return bismika_alt_set( bismika_alt_get( $front ), home_url( '/' ), bismika_alt_self_code( $front ) );
		}
		return bismika_alt_set( bismika_alt_front(), home_url( '/' ), bismika_alt_self_code() );
	}
	if ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );
		return $blog ? bismika_alt_set( bismika_alt_get( $blog ), get_permalink( $blog ), bismika_alt_self_code( $blog ) ) : array();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( ! $term instanceof WP_Term || ! in_array( $term->taxonomy, bismika_alt_taxonomies(), true ) ) {
			return array();
		}
		$link = get_term_link( $term );
		return is_wp_error( $link ) ? array() : bismika_alt_set( bismika_alt_get( $term->term_id, 'term' ), $link, bismika_alt_self_code() );
	}
	if ( is_singular( bismika_alt_types() ) ) {
		$id = get_queried_object_id();
		return bismika_alt_set( bismika_alt_get( $id ), get_permalink( $id ), bismika_alt_self_code( $id ) );
	}
	return array();
}

/** The front page's list (Theme Options, Languages), when the front page is not a page. */
function bismika_alt_front() {
	$out = array();
	foreach ( preg_split( '/\R/', (string) bismika_opt( 'bismika_alt_front', '' ) ) as $line ) {
		$parts = preg_split( '/[\s|,]+/', trim( $line ), 2 );
		if ( 2 === count( $parts ) ) {
			$code = bismika_alt_code( $parts[0] );
			$url  = esc_url_raw( $parts[1], array( 'http', 'https' ) );
			if ( '' !== $code && '' !== $url ) {
				$out[ $code ] = $url;
			}
		}
	}
	return $out;
}

/* <head>: the alternates. */
add_action( 'wp_head', static function () {
	if ( ! bismika_alt_on() || is_search() || is_404() || is_author() || is_paged() ) {
		return;
	}
	foreach ( bismika_alt_current() as $code => $url ) {
		printf( '<link rel="alternate" hreflang="%1$s" href="%2$s">' . "\n", esc_attr( $code ), esc_url( $url ) );
	}
}, 2 );

/* <html lang>: an article in another language says so. */
add_filter( 'language_attributes', static function ( $out ) {
	if ( ! bismika_alt_on() || ! bismika_opt( 'bismika_alt_html_lang', 1 ) || is_admin() || ! is_singular() ) {
		return $out;
	}
	$own = bismika_alt_code( (string) get_post_meta( get_queried_object_id(), BISMIKA_LANG_META, true ) );
	if ( '' === $own || 'x-default' === $own ) {
		return $out;
	}
	$out = preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $own ) . '"', (string) $out );
	return in_array( strtok( $own, '-' ), array( 'ar', 'ur', 'fa', 'he', 'ps', 'sd', 'ug', 'yi' ), true ) ? preg_replace( '/dir="[^"]*"/', '', $out ) . ' dir="rtl"' : $out;
} );

/* Rank Math's XML sitemaps carry the same alternates. */
add_action( 'init', static function () {
	if ( ! bismika_alt_on() || ! bismika_opt( 'bismika_alt_sitemap', 1 ) || ! class_exists( '\RankMath\Helper' ) ) {
		return;
	}
	$ns = static function ( $urlset ) {
		return false !== strpos( (string) $urlset, 'xmlns:xhtml' ) ? $urlset : str_replace( 'xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', 'xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml"', (string) $urlset );
	};
	foreach ( array_merge( bismika_alt_types(), bismika_alt_taxonomies() ) as $type ) {
		add_filter( "rank_math/sitemap/{$type}_urlset", $ns );
	}
	add_filter( 'rank_math/sitemap/url', static function ( $xml, $url ) {
		static $map = null;
		if ( null === $map ) {
			$map = array();
			foreach ( bismika_alt_items() as $item ) {
				$map[ bismika_alt_norm( $item['url'] ) ] = bismika_alt_set( $item['alts'], $item['url'], $item['code'] );
			}
		}
		$key = bismika_alt_norm( $url['loc'] ?? '' );
		if ( empty( $map[ $key ] ) ) {
			return $xml;
		}
		$links = '';
		foreach ( $map[ $key ] as $code => $href ) {
			$links .= sprintf( "\t\t<xhtml:link rel=\"alternate\" hreflang=\"%s\" href=\"%s\" />\n", esc_attr( $code ), esc_url( $href ) );
		}
		return str_replace( "\t</url>", $links . "\t</url>", (string) $xml );
	}, 10, 2 );
} );

/**
 * Every item with alternates: kind, id, title, url, code, alts, edit link.
 *
 * @return array[]
 */
function bismika_alt_items() {
	global $wpdb;
	$items = array();
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT m.post_id AS id, m.meta_value AS v FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = %s AND p.post_status = 'publish'", BISMIKA_ALT_META ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $rows as $r ) {
		$alts = maybe_unserialize( $r->v );
		if ( is_array( $alts ) && $alts ) {
			$items[] = array( 'kind' => 'post', 'id' => (int) $r->id, 'title' => get_the_title( (int) $r->id ), 'url' => (string) get_permalink( (int) $r->id ), 'code' => bismika_alt_self_code( (int) $r->id ), 'alts' => $alts, 'edit' => (string) get_edit_post_link( (int) $r->id, 'raw' ) );
		}
	}
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT term_id AS id, meta_value AS v FROM {$wpdb->termmeta} WHERE meta_key = %s", BISMIKA_ALT_META ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $rows as $r ) {
		$alts = maybe_unserialize( $r->v );
		$term = get_term( (int) $r->id );
		$link = $term instanceof WP_Term ? get_term_link( $term ) : '';
		if ( is_array( $alts ) && $alts && $term instanceof WP_Term && ! is_wp_error( $link ) ) {
			$items[] = array( 'kind' => 'term', 'id' => (int) $term->term_id, 'title' => $term->name, 'url' => (string) $link, 'code' => bismika_alt_self_code(), 'alts' => $alts, 'edit' => (string) get_edit_term_link( $term ) );
		}
	}
	return $items;
}

/* ---------------------------------------------------------------
   Editing: the Translations box, subject and tag fields, list column
   --------------------------------------------------------------- */

/** The rows editor, shared by posts and terms. */
function bismika_alt_editor( array $alts, $own = null ) {
	echo '<div class="bismika-alt" data-limit="' . (int) BISMIKA_ALT_LIMIT . '">';
	echo '<datalist id="bismika-alt-codes">';
	foreach ( bismika_alt_suggestions() as $code => $name ) {
		printf( '<option value="%1$s">%2$s</option>', esc_attr( $code ), esc_html( $name ) );
	}
	echo '</datalist>';
	if ( null !== $own ) {
		printf(
			'<p class="bismika-alt__own"><label for="bismika_alt_own">%1$s</label> <input type="text" id="bismika_alt_own" name="bismika_alt_own" list="bismika-alt-codes" value="%2$s" placeholder="%3$s" size="10" autocomplete="off" spellcheck="false"></p>',
			esc_html__( 'This page is written in', 'bismika' ),
			esc_attr( $own ),
			esc_attr( bismika_alt_code( get_bloginfo( 'language' ) ) ?: 'en' )
		);
	}
	echo '<p class="bismika-alt__lead">' . esc_html__( 'Versions of this page in other languages:', 'bismika' ) . '</p>';
	echo '<div class="bismika-alt__rows">';
	$alts = $alts ? $alts : array( '' => '' );
	foreach ( $alts as $code => $url ) {
		bismika_alt_row( (string) $code, (string) $url );
	}
	echo '</div>';
	echo '<template class="bismika-alt__template">';
	bismika_alt_row( '', '' );
	echo '</template>';
	printf(
		'<p class="bismika-alt__foot"><button type="button" class="button bismika-alt__add">%1$s</button> <span class="bismika-alt__count" aria-live="polite"></span></p>',
		esc_html__( 'Add a language', 'bismika' )
	);
	echo '</div>';
}

/** One row. */
function bismika_alt_row( $code, $url ) {
	printf(
		'<div class="bismika-alt__row"><input type="text" name="bismika_alt_code[]" list="bismika-alt-codes" value="%1$s" placeholder="%2$s" aria-label="%3$s" class="bismika-alt__code" autocomplete="off" spellcheck="false"><input type="url" name="bismika_alt_url[]" value="%4$s" placeholder="https://" aria-label="%5$s" class="bismika-alt__url"><button type="button" class="button-link bismika-alt__remove" aria-label="%6$s">&times;</button></div>',
		esc_attr( $code ),
		esc_attr__( 'ms', 'bismika' ),
		esc_attr__( 'Language code', 'bismika' ),
		esc_attr( $url ),
		esc_attr__( 'Address of that version', 'bismika' ),
		esc_attr__( 'Remove this language', 'bismika' )
	);
}

add_action( 'add_meta_boxes', static function () {
	if ( ! bismika_alt_on() ) {
		return;
	}
	add_meta_box( 'bismika_alternates', __( 'Translations', 'bismika' ), static function ( $post ) {
		wp_nonce_field( 'bismika_alt_' . $post->ID, 'bismika_alt_nonce' );
		bismika_alt_editor( bismika_alt_get( $post->ID ), bismika_opt( 'bismika_alt_html_lang', 1 ) ? (string) get_post_meta( $post->ID, BISMIKA_LANG_META, true ) : null );
	}, bismika_alt_types(), 'normal', 'low' );
} );

add_action( 'save_post', static function ( $post_id ) {
	// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned by bismika_alt_clean().
	if ( ! isset( $_POST['bismika_alt_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_alt_nonce'] ) ), 'bismika_alt_' . $post_id )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$alts = bismika_alt_clean( wp_unslash( $_POST['bismika_alt_code'] ?? array() ), wp_unslash( $_POST['bismika_alt_url'] ?? array() ) );
	// phpcs:enable
	$alts ? update_post_meta( $post_id, BISMIKA_ALT_META, $alts ) : delete_post_meta( $post_id, BISMIKA_ALT_META );
	if ( isset( $_POST['bismika_alt_own'] ) ) {
		$own = bismika_alt_code( sanitize_text_field( wp_unslash( $_POST['bismika_alt_own'] ) ) );
		( '' !== $own && 'x-default' !== $own ) ? update_post_meta( $post_id, BISMIKA_LANG_META, $own ) : delete_post_meta( $post_id, BISMIKA_LANG_META );
	}
} );

add_action( 'admin_init', static function () {
	if ( ! bismika_alt_on() ) {
		return;
	}
	foreach ( bismika_alt_taxonomies() as $tax ) {
		add_action( "{$tax}_add_form_fields", static function () {
			wp_nonce_field( 'bismika_alt_term', 'bismika_alt_term_nonce' );
			echo '<div class="form-field"><label>' . esc_html__( 'Translations', 'bismika' ) . '</label>';
			bismika_alt_editor( array() );
			echo '</div>';
		} );
		add_action( "{$tax}_edit_form_fields", static function ( $term ) {
			wp_nonce_field( 'bismika_alt_term', 'bismika_alt_term_nonce' );
			echo '<tr class="form-field"><th scope="row">' . esc_html__( 'Translations', 'bismika' ) . '</th><td>';
			bismika_alt_editor( bismika_alt_get( $term->term_id, 'term' ) );
			echo '</td></tr>';
		} );
	}
	foreach ( bismika_alt_types() as $type ) {
		add_filter( "manage_{$type}_posts_columns", static function ( $cols ) {
			$cols['bismika_alt'] = '<span class="dashicons dashicons-translation" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Translations', 'bismika' ) . '</span>';
			return $cols;
		} );
		add_action( "manage_{$type}_posts_custom_column", static function ( $col, $id ) {
			if ( 'bismika_alt' === $col ) {
				$n = count( bismika_alt_get( $id ) );
				echo $n ? '<span class="bismika-alt-count" title="' . esc_attr( implode( ', ', array_keys( bismika_alt_get( $id ) ) ) ) . '">' . (int) $n . '</span>' : '<span aria-hidden="true">&mdash;</span>';
			}
		}, 10, 2 );
	}
} );

$bismika_alt_save_term = static function ( $term_id ) {
	// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned by bismika_alt_clean().
	if ( ! isset( $_POST['bismika_alt_term_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bismika_alt_term_nonce'] ) ), 'bismika_alt_term' ) || ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}
	$alts = bismika_alt_clean( wp_unslash( $_POST['bismika_alt_code'] ?? array() ), wp_unslash( $_POST['bismika_alt_url'] ?? array() ) );
	// phpcs:enable
	$alts ? update_term_meta( $term_id, BISMIKA_ALT_META, $alts ) : delete_term_meta( $term_id, BISMIKA_ALT_META );
};
add_action( 'created_term', $bismika_alt_save_term );
add_action( 'edited_term', $bismika_alt_save_term );
unset( $bismika_alt_save_term );

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php', 'term.php', 'edit-tags.php', 'edit.php' ), true ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-languages-admin', BISMIKA_URI . '/assets/css/languages-admin.css', array(), BISMIKA_VERSION );
	if ( 'edit.php' === $hook ) {
		return;
	}
	wp_enqueue_script( 'bismika-languages-admin', BISMIKA_URI . '/assets/js/languages-admin.js', array(), BISMIKA_VERSION, true );
	wp_localize_script( 'bismika-languages-admin', 'bismikaAlt', array(
		/* translators: 1: number of languages, 2: the limit */
		'count' => __( '%1$d of %2$d', 'bismika' ),
		'over'  => __( 'Search engines read at most 100 alternates per page.', 'bismika' ),
		'bad'   => __( 'Not a language code (e.g. ms, ar, en-GB, x-default).', 'bismika' ),
		'twice' => __( 'This language is listed twice.', 'bismika' ),
	) );
} );

/* ---------------------------------------------------------------
   Theme Options, Languages: the check, export and import
   --------------------------------------------------------------- */

/**
 * Problems across every listed address.
 *
 * @return array[] Each: item, level (error|warning), message.
 */
function bismika_alt_check() {
	$items  = bismika_alt_items();
	$issues = array();
	$claims = array();
	$own    = array();
	foreach ( $items as $item ) {
		$own[ bismika_alt_norm( $item['url'] ) ] = $item;
	}
	foreach ( $items as $item ) {
		$set = bismika_alt_set( $item['alts'], $item['url'], $item['code'] );
		if ( ! isset( $set['x-default'] ) ) {
			$issues[] = array( $item, 'warning', __( 'No x-default: readers whose language is not listed get no suggestion.', 'bismika' ) );
		}
		if ( count( $set ) > BISMIKA_ALT_LIMIT ) {
			$issues[] = array( $item, 'error', __( 'More than 100 alternates; search engines ignore the rest.', 'bismika' ) );
		}
		foreach ( $item['alts'] as $code => $url ) {
			if ( '' === bismika_alt_code( $code ) ) {
				/* translators: %s: code */
				$issues[] = array( $item, 'error', sprintf( __( '“%s” is not a language code.', 'bismika' ), $code ) );
			}
			$n = bismika_alt_norm( $url );
			if ( $n !== bismika_alt_norm( $item['url'] ) ) {
				$claims[ $n ][] = $item['title'];
			}
			/* A translation on this site should list this page in return. */
			if ( isset( $own[ $n ] ) && $n !== bismika_alt_norm( $item['url'] ) ) {
				$back = array_map( 'bismika_alt_norm', bismika_alt_set( $own[ $n ]['alts'], $own[ $n ]['url'], $own[ $n ]['code'] ) );
				if ( ! in_array( bismika_alt_norm( $item['url'] ), $back, true ) ) {
					/* translators: %s: title */
					$issues[] = array( $item, 'error', sprintf( __( '“%s” is listed as a translation but does not list this page back. Search engines ignore one-way pairs.', 'bismika' ), $own[ $n ]['title'] ) );
				}
			} elseif ( ! isset( $own[ $n ] ) && 0 === strpos( $n, bismika_alt_norm( home_url() ) ) && ! url_to_postid( $url ) && 'x-default' !== $code ) {
				/* translators: %s: URL */
				$issues[] = array( $item, 'error', sprintf( __( '%s is on this site but is not a page here.', 'bismika' ), $url ) );
			}
		}
	}
	foreach ( $claims as $url => $titles ) {
		$titles = array_unique( $titles );
		if ( count( $titles ) > 1 ) {
			/* translators: 1: URL, 2: titles */
			$issues[] = array( array( 'title' => $url, 'edit' => '' ), 'warning', sprintf( __( '%1$s is claimed as a translation by %2$s.', 'bismika' ), $url, implode( '; ', $titles ) ) );
		}
	}
	return $issues;
}

add_action( 'bismika_options_tab_top', static function ( $tab ) {
	if ( 'languages' !== $tab ) {
		return;
	}
	$items = bismika_alt_items();
	echo '<div class="ba-callout">';
	echo '<h3>' . esc_html__( 'Translations listed', 'bismika' ) . '</h3>';
	if ( ! $items ) {
		echo '<p>' . esc_html__( 'None yet. Add one in the “Translations” box under an article, or on a subject’s edit screen.', 'bismika' ) . '</p></div>';
		return;
	}
	$issues = bismika_alt_check();
	/* translators: 1: items, 2: problems */
	echo '<p>' . esc_html( sprintf( _n( '%1$d item has translations; %2$d problem found.', '%1$d items have translations; %2$d problems found.', count( $items ), 'bismika' ), count( $items ), count( $issues ) ) ) . '</p>';
	if ( $issues ) {
		echo '<ul class="ba-list ba-issues">';
		foreach ( array_slice( $issues, 0, 50 ) as $i ) {
			printf(
				'<li class="is-%1$s"><strong>%2$s</strong> %3$s</li>',
				esc_attr( $i[1] ),
				$i[0]['edit'] ? '<a href="' . esc_url( $i[0]['edit'] ) . '">' . esc_html( $i[0]['title'] ) . '</a>' : esc_html( $i[0]['title'] ),
				esc_html( $i[2] )
			);
		}
		echo '</ul>';
	}
	printf(
		'<p><a class="button" href="%1$s">%2$s</a></p>',
		esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bismika_alt_export' ), 'bismika_alt_export' ) ),
		esc_html__( 'Download every translation as CSV', 'bismika' )
	);
	echo '</div>';
} );

/* CSV: kind, id, address, language, translation address. */
add_action( 'admin_post_bismika_alt_export', static function () {
	check_admin_referer( 'bismika_alt_export' );
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'bismika' ), 403 );
	}
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="translations-' . gmdate( 'Y-m-d' ) . '.csv"' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fputcsv( $out, array( 'kind', 'id', 'page', 'language', 'translation' ) );
	foreach ( bismika_alt_items() as $item ) {
		foreach ( $item['alts'] as $code => $url ) {
			fputcsv( $out, array( $item['kind'], $item['id'], $item['url'], $code, $url ) );
		}
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
} );

/**
 * Import pasted CSV (same columns as the export). Rows for one item replace
 * that item's list; items not named are left alone.
 *
 * @return array{items:int,rows:int,skipped:int}
 */
function bismika_alt_import( $csv ) {
	$by      = array();
	$skipped = 0;
	foreach ( preg_split( '/\R/', trim( (string) $csv ) ) as $n => $line ) {
		$row = str_getcsv( $line );
		if ( 0 === $n && isset( $row[0] ) && 'kind' === strtolower( trim( $row[0] ) ) ) {
			continue;
		}
		if ( count( $row ) < 5 ) {
			$skipped++;
			continue;
		}
		list( $kind, $id, , $code, $url ) = array_map( 'trim', $row );
		$kind = 'term' === $kind ? 'term' : 'post';
		$id   = absint( $id );
		$ok   = 'term' === $kind ? ( get_term( $id ) instanceof WP_Term && current_user_can( 'edit_term', $id ) ) : ( get_post( $id ) && current_user_can( 'edit_post', $id ) );
		if ( ! $ok ) {
			$skipped++;
			continue;
		}
		$by[ $kind . ':' . $id ]['code'][] = $code;
		$by[ $kind . ':' . $id ]['url'][]  = $url;
	}
	$rows = 0;
	foreach ( $by as $key => $list ) {
		list( $kind, $id ) = explode( ':', $key );
		$alts              = bismika_alt_clean( $list['code'], $list['url'] );
		$rows             += count( $alts );
		$skipped          += count( $list['code'] ) - count( $alts );
		'term' === $kind ? update_term_meta( (int) $id, BISMIKA_ALT_META, $alts ) : update_post_meta( (int) $id, BISMIKA_ALT_META, $alts );
	}
	return array( 'items' => count( $by ), 'rows' => $rows, 'skipped' => $skipped );
}

/* The import field is a one-time action: read on save, then emptied. */
add_action( 'bismika_options_saved', static function ( $changed ) {
	if ( ! in_array( 'bismika_alt_import', (array) $changed, true ) ) {
		return;
	}
	$csv = (string) get_theme_mod( 'bismika_alt_import', '' );
	set_theme_mod( 'bismika_alt_import', '' );
	if ( '' === trim( $csv ) ) {
		return;
	}
	$r = bismika_alt_import( $csv );
	/* translators: 1: rows, 2: items, 3: skipped */
	set_transient( 'bismika_alt_import_' . get_current_user_id(), sprintf( __( 'Imported %1$d translations for %2$d items; %3$d rows skipped.', 'bismika' ), $r['rows'], $r['items'], $r['skipped'] ), 60 );
} );
add_action( 'admin_notices', static function () {
	$msg = get_transient( 'bismika_alt_import_' . get_current_user_id() );
	if ( $msg ) {
		delete_transient( 'bismika_alt_import_' . get_current_user_id() );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
	}
} );
