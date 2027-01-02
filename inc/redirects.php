<?php
/**
 * inc/redirects.php: every permanent redirect goes through Rank Math (3.0.1).
 *
 * The theme decides which old addresses lead where; Rank Math's
 * Redirections module serves them. bismika_redirect_rules() lists them:
 *
 *   - feed addresses, to the page they belong to (feeds are switched off);
 *   - the old Multimedia category and articles that became videos;
 *   - every article's earlier slugs (_wp_old_slug);
 *   - the old /{category}/{article}/ addresses of the 2005 to 2025 site;
 *   - Yoast SEO Premium's redirects, kept when Yoast was removed.
 *
 * With the module on, bismika_redirects_sync() writes them into Rank Math
 * (Site Setup step "redirects", and again whenever the list changes), and
 * the theme and WordPress stop redirecting by themselves: WordPress's
 * old-slug redirect and its guess at a missing address are switched off.
 * A redirect an editor deletes in Rank Math stays deleted, and one an editor
 * already made for the same address is left as it is, while Rank Math
 * still answers the address; an address no redirect answers is redirected
 * again (3.0.310).
 *
 * Every 301 goes through Rank Math (owner's rule, 2026-12-17). With Rank
 * Math or its module off, no one redirects: the theme serves none of the
 * list itself, WordPress's own old-slug redirect and its guess at a missing
 * address stay off, and the dashboard says the redirects are paused (3.0.339).
 * The one exception (owner's ruling, 2026-12-17): WordPress core's canonical
 * redirects (the trailing slash, ?p=N, the host) stay on.
 *
 * Spam addresses are not redirected: a request that finds nothing and
 * looks like the 2026 casino spam answers 410 Gone, which clears it from
 * search engines faster than 404.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/** Whether Rank Math's Redirections module is running. */
function bismika_rm_redirects_on() {
	return class_exists( '\RankMath\Helper' ) && class_exists( '\RankMath\Redirections\Redirection' )
		&& \RankMath\Helper::is_module_active( 'redirections' );
}

/**
 * Whether subject pages live without the /category/ base (3.0.23): Rank
 * Math's "Strip Category Base", or term links that already lack the base.
 * The site's subject pages are /christianity/, /bible/bible-commentary/.
 */
function bismika_category_base_stripped() {
	if ( class_exists( '\RankMath\Helper' ) && in_array( \RankMath\Helper::get_settings( 'general.strip_category_base' ), array( true, 'on', 1, '1' ), true ) ) {
		return true;
	}
	$cat = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false, 'number' => 1 ) );
	if ( ! $cat || is_wp_error( $cat ) ) {
		return false;
	}
	$link = get_term_link( $cat[0] );
	$base = trim( (string) get_option( 'category_base' ), '/' );
	$base = '' !== $base ? $base : 'category';
	return ! is_wp_error( $link ) && false === strpos( (string) wp_parse_url( $link, PHP_URL_PATH ), '/' . $base . '/' );
}

/** A site address as Rank Math stores a destination: the path after the home URL, from its "/". */
function bismika_redirect_path( $url ) {
	$home = untrailingslashit( (string) wp_parse_url( home_url(), PHP_URL_PATH ) );
	$path = (string) wp_parse_url( (string) $url, PHP_URL_PATH );
	if ( '' !== $home && 0 === strpos( $path, $home . '/' ) ) {
		$path = substr( $path, strlen( $home ) );
	}
	return '' === $path ? '/' : $path;
}

/** The request's path after the home URL, without slashes at either end. */
function bismika_request_path() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared, never printed.
	$base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	$path = trim( rawurldecode( (string) wp_parse_url( $uri, PHP_URL_PATH ) ), '/' );
	if ( '' !== $base && ( $path === $base || 0 === strpos( $path, $base . '/' ) ) ) {
		$path = trim( substr( $path, strlen( $base ) ), '/' );
	}
	return $path;
}

/**
 * The theme's redirects, keyed so each keeps its Rank Math record.
 *
 * @return array[] key => array( sources => array( array( pattern, comparison ) ), to => path, code => 301 )
 */
function bismika_redirect_rules() {
	$rules = array();
	$add   = static function ( $key, array $sources, $to ) use ( &$rules ) {
		$rules[ $key ] = array( 'sources' => $sources, 'to' => $to, 'code' => 301 );
	};

	/* Feeds. */
	$add( 'feed:home', array(
		array( 'feed', 'exact' ), array( 'feed/rss', 'exact' ), array( 'feed/rss2', 'exact' ), array( 'feed/atom', 'exact' ),
		array( 'feed/rdf', 'exact' ), array( 'comments/feed', 'exact' ),
	), '/' );
	$add( 'feed:path', array( array( '^(.+?)/(?:comments/)?feed(?:/(?:rss|rss2|atom|rdf))?$', 'regex' ) ), '/$1/' );

	/* 3.0.141: any article's comment pages ("/slug/comment-page-2") go to the article. */
	$add( 'comments:pages', array( array( '^(.+?)/comment-page-[0-9]+$', 'regex' ) ), '/$1/' );

	/* Videos. */
	if ( function_exists( 'bismika_videos_on' ) && bismika_videos_on() && post_type_exists( 'bismika_video' ) ) {
		$hub = bismika_redirect_path( get_post_type_archive_link( 'bismika_video' ) );
		$add( 'videos:multimedia', array( array( '^category/multimedia(?:/.*)?$', 'regex' ) ), $hub );
		foreach ( (array) get_option( 'bismika_videos_gone', array() ) as $gone ) {
			$gone = trim( (string) $gone, '/' );
			if ( '' !== $gone ) {
				$add( 'videos:gone:' . $gone, array( array( $gone, 'exact' ) ), $hub );
			}
		}
		foreach ( get_posts( array( 'post_type' => 'bismika_video', 'post_status' => 'publish', 'numberposts' => -1 ) ) as $v ) {
			$add( 'videos:moved:' . $v->post_name, array( array( $v->post_name, 'exact' ) ), bismika_redirect_path( get_permalink( $v ) ) );
		}
	}

	/* 3.0.80: PDFs renamed to descriptive names. */
	if ( function_exists( 'bismika_document_renames' ) ) {
		foreach ( bismika_document_renames() as $from => $to ) {
			$add( 'documents:' . $from, array( array( 'wp-content/uploads/' . $from, 'exact' ) ), '/wp-content/uploads/' . $to );
		}
	}

	/* Pages that older articles link to under an earlier address. */
	$about = bismika_page_by_slug( 'about-bismikaallahuma' );
	if ( $about && 'publish' === $about->post_status && ! get_page_by_path( 'about' ) ) {
		$add( 'pages:about', array( array( 'about', 'exact' ) ), bismika_redirect_path( get_permalink( $about ) ) );
	}

	/* The old David Wood rebuttal page now lives on the critic's index. */
	$wood = get_page_by_path( 'responses/david-wood' );
	if ( $wood && 'publish' === $wood->post_status ) {
		$add( 'pages:david-wood', array( array( 'david-wood', 'exact' ), array( 'polemical-rebuttals/david-wood', 'exact' ) ), bismika_redirect_path( get_permalink( $wood ) ) );
	}

	/* Earlier slugs of each article. */
	global $wpdb;
	$old = $wpdb->get_results( "SELECT m.post_id, m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_wp_old_slug' AND p.post_status = 'publish' AND p.post_type IN ('post','page','bismika_video')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$by      = array();
	$claimed = function_exists( 'bismika_claimed_slugs' ) ? bismika_claimed_slugs() : array();
	/* 3.0.379: every earlier name in slugs.json too, so an address never depends on _wp_old_slug alone. */
	$ids  = array();
	foreach ( $wpdb->get_results( "SELECT ID, post_name FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type IN ('post','page')" ) as $row ) {
		$ids[ $row->post_name ] = (int) $row->ID;
	}
	$have = array_map( static function ( $o ) {
		return $o->post_id . '|' . sanitize_title( (string) $o->meta_value );
	}, (array) $old );
	$map = json_decode( (string) file_get_contents( BISMIKA_DIR . '/inc/data/slugs.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	foreach ( array_keys( (array) ( $map['slugs'] ?? array() ) ) as $from ) {
		$from = sanitize_title( (string) $from );
		$now  = bismika_slug_now( $from );
		$id   = $ids[ $now ] ?? 0;
		if ( $id && $now !== $from && ! in_array( $id . '|' . $from, $have, true ) ) {
			$old[] = (object) array( 'post_id' => $id, 'meta_value' => $from );
		}
	}
	foreach ( $old as $o ) {
		$slug = sanitize_title( (string) $o->meta_value );
		$own = '' === $slug ? null : get_page_by_path( $slug, OBJECT, array( 'post', 'page', 'bismika_video' ) );
		if ( '' === $slug || ( $own && 'publish' === $own->post_status ) ) {
			continue; // A live address of its own: never redirected. 3.0.179: a draft or scheduled post there keeps the redirect until it is published.
		}
		if ( in_array( $slug, $claimed, true ) ) {
			continue; // 3.0.298: an address an article seed claims (own_slug) is that article's, published or not; never sent to another post.
		}
		$by[ (int) $o->post_id ][] = array( $slug, 'exact' );
		/* 3.0.141: an earlier address with a comment page ("/old-slug/comment-page-1") goes straight to the article. */
		$by[ (int) $o->post_id ][] = array( '^' . preg_quote( $slug, '~' ) . '/comment-page-[0-9]+$', 'regex' );
	}
	foreach ( $by as $id => $sources ) {
		$add( 'slug:' . $id, $sources, bismika_redirect_path( get_permalink( $id ) ) );
	}

	/*
	 * 3.0.45: the addresses of the first site (/Bible/Contra/Internal/egypt.htm,
	 * /archives/2005/...), still linked from other sites, each to the article
	 * that replaced it (inc/data/legacy-urls.json, old path => slug). A slug
	 * no longer published is skipped.
	 */
	$legacy = json_decode( (string) file_get_contents( BISMIKA_DIR . '/inc/data/legacy-urls.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	foreach ( (array) $legacy as $from => $slug ) {
		$post = bismika_post_by_slug( (string) $slug, array( 'post', 'page' ) );
		if ( $post && 'publish' === $post->post_status ) {
			$add( 'legacy:' . $from, array( array( trim( (string) $from, '/' ), 'exact' ) ), bismika_redirect_path( get_permalink( $post ) ) );
		}
	}

	/*
	 * 3.0.407: every article of the first two sites, /articles/slug and
	 * /archives/2005/slug, with or without an /amp or language ending, goes
	 * to /slug/. A slug renamed since is carried on by its own rule. The
	 * addresses named exactly above are left out.
	 */
	if ( '/%postname%/' === (string) get_option( 'permalink_structure' ) ) {
		$named = array();
		foreach ( $rules as $rule ) {
			foreach ( $rule['sources'] as $src ) {
				if ( 'exact' === $src[1] && preg_match( '@^/?(?:articles|archives/\d{4})/@', $src[0] ) ) {
					$named[] = preg_quote( trim( $src[0], '/' ), '@' );
				}
			}
		}
		$add( 'old-article-paths', array( array( '^' . ( $named ? '(?!(?:' . implode( '|', $named ) . ')$)' : '' ) . '(?:articles|archives/[0-9]{4})/([a-z0-9-]{3,})(?:/(?:amp|feed|embed|[a-z]{2}))?$', 'regex' ) ), '/$1/' );
	}

	/* 3.0.408: the AMP copies of the old site (/bible/slug/amp, /slug/amp), gone for years, each to its article. */
	if ( '/%postname%/' === (string) get_option( 'permalink_structure' ) ) {
		$add( 'amp-paths', array( array( '^(?!(?:articles|archives|tag|category|glossary|videos|responses|ms|page|author)/)(?:[a-z0-9-]+/)*([a-z0-9-]{3,})/amp$', 'regex' ) ), '/$1/' );
	}

	/* Yoast SEO Premium's redirects, saved when Yoast was removed. */
	foreach ( (array) get_option( 'bismika_yoast_redirects', array() ) as $r ) {
		$gone = in_array( (int) ( $r['code'] ?? 301 ), array( 410, 451 ), true );
		if ( ! empty( $r['from'] ) && ( $gone || ! empty( $r['to'] ) ) ) {
			$add( 'yoast:' . $r['from'], array( array( $r['from'], ! empty( $r['regex'] ) ? 'regex' : 'exact' ) ), $r['to'] );
			$rules[ 'yoast:' . $r['from'] ]['code'] = (int) ( $r['code'] ?? 301 );
		}
	}

	/*
	 * Old /{category}/{article}/ addresses (the site's permalinks until 2025).
	 * Addresses another rule names exactly are left out of the pattern, so
	 * Rank Math, which tries matching rules in no fixed order, always uses
	 * the exact one.
	 */
	if ( '/%postname%/' === (string) get_option( 'permalink_structure' ) ) {
		$cats = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false, 'fields' => 'slugs' ) );
		if ( $cats && ! is_wp_error( $cats ) ) {
			$alt     = implode( '|', array_map( static function ( $s ) {
				return preg_quote( $s, '@' );
			}, $cats ) );
			$pattern = '(?:' . $alt . ')(?:/(?:' . $alt . '))*/(?!(?:' . $alt . ')$)([^/]+)$';
			$taken   = array();
			foreach ( $rules as $rule ) {
				foreach ( $rule['sources'] as $src ) {
					if ( 'exact' === $src[1] && preg_match( '@^' . $pattern . '@', trim( $src[0], '/' ) ) ) {
						$taken[] = preg_quote( trim( $src[0], '/' ), '@' );
					}
				}
			}
			$skip = $taken ? '(?!(?:' . implode( '|', $taken ) . ')$)' : '';
			$add( 'category-paths', array( array( '^' . $skip . $pattern, 'regex' ) ), '/$1/' );

			/*
			 * Old subject pages without the /category/ base (Yoast stripped it):
			 * /quran/quran-sources/ to /category/quran/quran-sources/. A subject
			 * whose name is also an article's or a page's address is left out.
			 * Not when the base is stripped (3.0.23): /christianity/ is then the
			 * subject page itself, and Rank Math sends /category/christianity/
			 * to it, so this rule made every subject page a redirect loop.
			 */
			if ( bismika_category_base_stripped() ) {
				return apply_filters( 'bismika_redirect_rules', $rules );
			}
			$live = array();
			foreach ( $cats as $slug ) {
				if ( get_page_by_path( $slug, OBJECT, array( 'post', 'page', 'bismika_video' ) ) ) {
					$live[] = preg_quote( $slug, '@' );
				}
			}
			$own = $live ? '(?!(?:' . implode( '|', $live ) . ')$)' : '';
			$add( 'category-bases', array( array( '^' . $own . '((?:' . $alt . ')(?:/(?:' . $alt . '))*)$', 'regex' ) ), '/category/$1/' );
		}
	}

	return apply_filters( 'bismika_redirect_rules', $rules );
}

/**
 * 3.0.310: empty Rank Math's sitemap cache. Site Setup writes addresses and
 * statuses straight into the posts table, which Rank Math does not see, so
 * its sitemap went on listing 114 old addresses (73 redirects, 41 pages not
 * found) and none of the new ones.
 */
function bismika_rm_sitemap_flush() {
	if ( class_exists( '\RankMath\Sitemap\Cache' ) && method_exists( '\RankMath\Sitemap\Cache', 'invalidate_storage' ) ) {
		\RankMath\Sitemap\Cache::invalidate_storage();
	}
}

/** The rules, kept for twelve hours and rebuilt when articles, videos or subjects change. */
function bismika_redirect_rules_cached() {
	$rules = get_transient( 'bismika_redirect_rules' );
	if ( ! is_array( $rules ) ) {
		$rules = bismika_redirect_rules();
		set_transient( 'bismika_redirect_rules', $rules, 12 * HOUR_IN_SECONDS );
	}
	return $rules;
}

/**
 * Whether an active Rank Math redirect answers this exact address. Rank
 * Math's own look-up finds any redirect whose sources contain the text, so
 * "archives/2006/old-slug" passed for "old-slug" and the redirect was never
 * written (12 old addresses returned 404; 3.0.379).
 *
 * @param string $pattern Address, without the site's own.
 */
function bismika_rm_answers( $pattern ) {
	global $wpdb;
	$want = strtolower( trim( (string) $pattern, '/' ) );
	$rows = $wpdb->get_col( $wpdb->prepare( "SELECT sources FROM {$wpdb->prefix}rank_math_redirections WHERE status = 'active' AND sources LIKE %s", '%' . $wpdb->esc_like( $want ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $rows as $row ) {
		foreach ( (array) maybe_unserialize( $row ) as $s ) {
			if ( 'exact' === ( $s['comparison'] ?? '' ) && strtolower( trim( (string) ( $s['pattern'] ?? '' ), '/' ) ) === $want ) {
				return true;
			}
		}
	}
	return false;
}

/**
 * Write the rules into Rank Math. Returns counts, or null when the module is off.
 *
 * @param Bismika_Journal|null $journal Records what a Site Setup run creates.
 * @return array|null
 */
function bismika_redirects_sync( $journal = null ) {
	if ( ! bismika_rm_redirects_on() ) {
		return null;
	}
	$rules = bismika_redirect_rules();
	$owned = (array) get_option( 'bismika_rm_redirects', array() );
	$count = array( 'added' => 0, 'updated' => 0, 'kept' => 0, 'removed' => 0, 'restored' => 0 );
	if ( $journal ) {
		$journal->record_option( 'bismika_rm_redirects' );
	}

	foreach ( $rules as $key => $rule ) {
		$data = array(
			'sources'     => array_map( static function ( $s ) {
				return array( 'pattern' => $s[0], 'comparison' => $s[1] );
			}, $rule['sources'] ),
			'url_to'      => in_array( (int) $rule['code'], array( 410, 451 ), true ) ? '' : $rule['to'],
			'header_code' => (string) $rule['code'],
			'status'      => 'active',
		);
		$first = $data['sources'][0];
		if ( ! isset( $owned[ $key ] ) && 'exact' === $first['comparison'] && bismika_rm_answers( $first['pattern'] ) ) {
			$owned[ $key ] = 0; // An editor's own redirect for this address: left as it is. The article's other old addresses are written below.
			$count['kept']++;
		}
		if ( isset( $owned[ $key ] ) ) {
			if ( $owned[ $key ] && \RankMath\Redirections\DB::get_redirection_by_id( (int) $owned[ $key ] ) ) {
				\RankMath\Redirections\Redirection::from( array( 'id' => (int) $owned[ $key ] ) + $data )->save();
				$count['updated']++;
				continue;
			}
			/*
			 * 3.0.310: a rule left to an editor's redirect, or deleted in Rank
			 * Math, stays as the editor left it only while Rank Math still
			 * answers its addresses. An exact address that no redirect matches
			 * any more (41 renamed articles' old slugs returned 404 on the live
			 * site) is redirected again, with its comment-page form.
			 */
			$lost = array();
			foreach ( $data['sources'] as $s ) {
				if ( 'exact' === $s['comparison'] && ! bismika_rm_answers( $s['pattern'] ) ) {
					$lost[] = $s['pattern'];
				}
			}
			if ( ! $lost ) {
				continue;
			}
			$data['sources'] = array_values( array_filter( $data['sources'], static function ( $s ) use ( $lost ) {
				if ( 'exact' === $s['comparison'] ) {
					return in_array( $s['pattern'], $lost, true );
				}
				foreach ( $lost as $l ) {
					if ( 0 === strpos( $s['pattern'], '^' . preg_quote( trim( $l, '/' ), '~' ) . '/comment-page' ) ) {
						return true;
					}
				}
				return false;
			} ) );
			$id = (int) \RankMath\Redirections\Redirection::from( $data )->save();
			if ( $id ) {
				$owned[ $key ] = $id;
				$count['restored']++;
				if ( $journal ) {
					$journal->created_rm_redirect( $id );
				}
			}
			continue;
		}
		$id = (int) \RankMath\Redirections\Redirection::from( $data )->save();
		if ( $id ) {
			$owned[ $key ] = $id;
			$count['added']++;
			if ( $journal ) {
				$journal->created_rm_redirect( $id );
			}
		}
	}

	/* Rules the theme no longer makes (a video unpublished, say). */
	foreach ( array_diff_key( $owned, $rules ) as $key => $id ) {
		if ( $id && \RankMath\Redirections\DB::get_redirection_by_id( (int) $id ) ) {
			\RankMath\Redirections\DB::delete( array( (int) $id ) );
			$count['removed']++;
		}
		unset( $owned[ $key ] );
	}

	update_option( 'bismika_rm_redirects', $owned, false );
	update_option( 'bismika_rm_redirects_sig', md5( wp_json_encode( $rules ) ), false );
	return $count;
}

/* Keep Rank Math in step when the list changes (a video published, an article renamed, Rank Math switched on). */
add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! bismika_rm_redirects_on() ) {
		return;
	}
	if ( get_transient( 'bismika_rm_redirects_check' ) ) {
		return;
	}
	set_transient( 'bismika_rm_redirects_check', 1, HOUR_IN_SECONDS );
	if ( get_option( 'bismika_rm_redirects_sig' ) !== md5( wp_json_encode( bismika_redirect_rules() ) ) ) {
		bismika_redirects_sync();
	}
}, 30 );
foreach ( array( 'save_post_post', 'save_post_bismika_video', 'created_category', 'edited_category' ) as $bismika_hook ) {
	add_action( $bismika_hook, static function () {
		delete_transient( 'bismika_rm_redirects_check' );
		delete_transient( 'bismika_redirect_rules' );
	} );
}
unset( $bismika_hook );

/* WordPress never redirects an old or missing address on its own: Rank Math holds every 301 (3.0.339). */
add_action( 'init', static function () {
	remove_action( 'template_redirect', 'wp_old_slug_redirect' );
	add_filter( 'do_redirect_guess_404_permalink', '__return_false' );
} );

/* Dashboard notice while Rank Math's redirects are off. */
add_action( 'admin_notices', static function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'appearance_page_bismika-site-setup' ), true ) || ! current_user_can( 'manage_options' ) || bismika_rm_redirects_on() ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html( sprintf(
			/* translators: %d: number of redirects */
			__( 'Rank Math, or its Redirections module, is off, so the site\'s %d redirects are paused: every 301 goes through Rank Math. Turn the module on to restore them.', 'bismika' ),
			count( bismika_redirect_rules_cached() )
		) )
	);
} );

/* ------------------------------------------------------------------ */
/* Spam: gone for good                                                 */
/* ------------------------------------------------------------------ */

/** Whether a missing address is one of the 2026 spam pages. */
function bismika_is_spam_address( $path, $query ) {
	if ( preg_match( '~^(?:items|shop)(?:/|$)~i', $path ) ) {
		return true;
	}
	$words = '(?:casino|casinos|kasyno|kasino|kaszino|kadyno|betting|bet365|gg-bet|aams|slots?|jackpot|spins?|spiny|bonus(?:es)?|gambl\w*|bookmakers?|vavada|roulette|ruletka|poker|pokies|blackjack|lott(?:o|ery|eria)\w*|loteri\w*|totalizator\w*|zdrapki|hazard\w*|depozyt\w*|paysafecard|aviator|rtp|automaty|paris-sportifs|jeux-dargent|lucky8|chicken-road|rofus|totalxasino)';
	if ( preg_match( '~(?:^|[/-])' . $words . '(?:$|[/-])~i', $path ) ) {
		return true;
	}
	/* ?p=N for a post that is not there: the spam was published under such numbers. */
	if ( '' === $path && preg_match( '~^p=(\d+)$~', $query, $m ) ) {
		return ! get_post( (int) $m[1] );
	}
	return false;
}

add_action( 'template_redirect', static function () {
	if ( ! is_404() ) {
		return;
	}
	$uri   = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared, never printed.
	$path  = bismika_request_path();
	$query = (string) wp_parse_url( $uri, PHP_URL_QUERY );
	if ( bismika_is_spam_address( $path, $query ) ) {
		status_header( 410 );
		nocache_headers();
		header( 'X-Robots-Tag: noindex', true );
	}
}, 99 );

/* ------------------------------------------------------------------ */
/* Rank Math is the only SEO plugin                                    */
/* ------------------------------------------------------------------ */

/* Yoast SEO switched back on is switched off again, with a notice. */
add_action( 'admin_init', static function () {
	if ( ! current_user_can( 'activate_plugins' ) || wp_doing_ajax() ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	$off = array();
	foreach ( array( 'wordpress-seo/wp-seo.php', 'wordpress-seo-premium/wp-seo-premium.php' ) as $file ) {
		if ( is_plugin_active( $file ) ) {
			deactivate_plugins( $file, true );
			$off[] = $file;
		}
	}
	if ( $off ) {
		set_transient( 'bismika_yoast_off', 1, MINUTE_IN_SECONDS * 5 );
	}
}, 2 );
add_action( 'admin_notices', static function () {
	if ( get_transient( 'bismika_yoast_off' ) && current_user_can( 'activate_plugins' ) ) {
		delete_transient( 'bismika_yoast_off' );
		echo '<div class="notice notice-info is-dismissible"><p>' . esc_html__( 'Yoast SEO was switched off: Rank Math is this site\'s SEO plugin. Yoast\'s leftover data is removed by Site Setup.', 'bismika' ) . '</p></div>';
	}
} );
