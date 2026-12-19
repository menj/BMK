<?php
/**
 * inc/schema.php: schema.org structured data for every page and element.
 *
 * 3.0.1. One JSON-LD @graph per page, built for answer engines and AI search
 * (AEO, AIO, GEO) as much as for Google's rich results:
 *
 *   WebSite (+ SearchAction), Organization (logo, sameAs, founder),
 *   WebPage of the right subtype (WebPage, CollectionPage, SearchResultsPage,
 *   ProfilePage, AboutPage, ContactPage), BreadcrumbList, WPHeader,
 *   WPFooter, SiteNavigationElement (each menu item), and on articles an
 *   Article with author Person, every image as an ImageObject, every Qur'an,
 *   hadith, Hebrew and Greek passage as a Quotation, every footnote as a
 *   citation, subjects and tags as about/mentions, word count, speakable
 *   parts and the article's comments. Archives and the home page carry an
 *   ItemList of the articles shown.
 *
 * With Rank Math printing its own graph, the theme adds what Rank Math left
 * out and enriches Rank Math's article node through the rank_math/json_ld
 * filter, so the page carries one graph and no duplicate entity. Without an
 * SEO plugin the theme prints the whole graph itself.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/** Whether Rank Math is active and printing (an unconnected install prints nothing). */
function bismika_rank_math_prints() {
	if ( ! defined( 'RANK_MATH_VERSION' ) ) {
		return false;
	}
	if ( class_exists( '\RankMath\Helper' ) && method_exists( '\RankMath\Helper', 'is_invalid_registration' ) ) {
		return ! \RankMath\Helper::is_invalid_registration();
	}
	return true;
}

/** Whether another SEO plugin prints the head tags and a graph. */
function bismika_seo_plugin_prints() {
	return bismika_rank_math_prints() || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

function bismika_schema_home() {
	return trailingslashit( home_url( '/' ) );
}

/** The site-wide nodes: WebSite, Organization, WPHeader, WPFooter, navigation. */
function bismika_schema_site_nodes() {
	$home  = bismika_schema_home();
	$name  = get_bloginfo( 'name' );
	$logo  = BISMIKA_URI . '/assets/images/logo-512.png'; // The emblem names the organisation; the site icon is the endmark (3.0.6).
	$same  = array();
	foreach ( array( 'youtube', 'telegram', 'whatsapp', 'reddit', 'linkedin', 'facebook', 'twitter', 'threads', 'mastodon', 'pinterest' ) as $net ) {
		$url = function_exists( 'bismika_opt' ) ? (string) bismika_opt( 'bismika_social_' . $net ) : '';
		if ( $url && wp_http_validate_url( $url ) ) {
			$same[] = esc_url_raw( $url );
		}
	}
	$editor = function_exists( 'bismika_opt' ) ? (string) bismika_opt( 'bismika_editor_name' ) : '';
	$editor_site = function_exists( 'bismika_opt' ) ? (string) bismika_opt( 'bismika_editor_site' ) : '';
	$nodes  = array();

	$nodes['Organization'] = array_filter( array(
		'@type'        => array( 'Organization', 'NewsMediaOrganization' ),
		'@id'          => $home . '#organization',
		'name'         => $name,
		'url'          => $home,
		'description'  => get_bloginfo( 'description' ),
		'logo'         => array(
			'@type'      => 'ImageObject',
			'@id'        => $home . '#logo',
			'url'        => $logo,
			'contentUrl' => $logo,
			'caption'    => $name,
			'width'      => 512,
			'height'     => 512,
		),
		'image'        => array( '@id' => $home . '#logo' ),
		'foundingDate' => function_exists( 'bismika_opt' ) ? (string) bismika_opt( 'bismika_founded_year' ) : '',
		'founder'      => $editor ? array_filter( array( '@type' => 'Person', 'name' => $editor, 'url' => $editor_site ? esc_url_raw( $editor_site ) : null ) ) : null,
		'sameAs'       => $same,
		'publishingPrinciples' => function_exists( 'bismika_contact_url' ) ? bismika_contact_url() : null,
		'knowsAbout'   => array( 'Islam', "Qur'an", 'Hadith', 'Christianity', 'Bible', 'Comparative religion', 'Islamic apologetics' ),
	) );

	$nodes['WebSite'] = array(
		'@type'           => 'WebSite',
		'@id'             => $home . '#website',
		'url'             => $home,
		'name'            => $name,
		'description'     => get_bloginfo( 'description' ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'publisher'       => array( '@id' => $home . '#organization' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array( '@type' => 'EntryPoint', 'urlTemplate' => $home . '?s={search_term_string}' ),
			'query-input' => 'required name=search_term_string',
		),
	);

	$nodes['WPHeader'] = array( '@type' => 'WPHeader', '@id' => $home . '#header', 'cssSelector' => '.bismika-masthead', 'isPartOf' => array( '@id' => $home . '#website' ) );
	$nodes['WPFooter'] = array( '@type' => 'WPFooter', '@id' => $home . '#footer', 'cssSelector' => '.bismika-footer', 'isPartOf' => array( '@id' => $home . '#website' ) );

	$items = bismika_schema_menu_items();
	if ( $items ) {
		$nodes['SiteNavigationElement'] = array(
			'@type'    => 'ItemList',
			'@id'      => $home . '#navigation',
			'name'     => __( 'Main navigation', 'bismika' ),
			'itemListElement' => array_map( function ( $it, $i ) use ( $home ) {
				return array(
					'@type'    => 'SiteNavigationElement',
					'position' => $i + 1,
					'name'     => $it['name'],
					'url'      => $it['url'],
				);
			}, $items, array_keys( $items ) ),
		);
	}
	return $nodes;
}

/** The masthead's menu items, from the Site Setup navigation or the primary location. */
function bismika_schema_menu_items() {
	$items = array();
	$refs  = (array) get_option( 'bismika_nav_refs', array() );
	$ref   = $refs['primary'] ?? 0;
	if ( $ref && ( $nav = get_post( (int) $ref ) ) && 'wp_navigation' === $nav->post_type ) {
		foreach ( parse_blocks( $nav->post_content ) as $b ) {
			if ( ! empty( $b['attrs']['label'] ) && ! empty( $b['attrs']['url'] ) ) {
				$items[] = array( 'name' => wp_strip_all_tags( $b['attrs']['label'] ), 'url' => esc_url_raw( $b['attrs']['url'] ) );
			}
		}
	}
	if ( ! $items ) {
		foreach ( (array) get_nav_menu_locations() as $menu_id ) {
			foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $it ) {
				if ( empty( $it->menu_item_parent ) ) {
					$items[] = array( 'name' => wp_strip_all_tags( $it->title ), 'url' => esc_url_raw( $it->url ) );
				}
			}
			break;
		}
	}
	return array_slice( $items, 0, 20 );
}

/** The URL of the page being shown. */
function bismika_schema_url() {
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return get_term_link( get_queried_object() );
	}
	if ( is_author() ) {
		return get_author_posts_url( get_queried_object_id() );
	}
	if ( is_search() ) {
		return get_search_link();
	}
	return bismika_schema_home();
}

/** WebPage node of the right subtype, with breadcrumb and speakable parts. */
function bismika_schema_webpage( $url ) {
	$type = 'WebPage';
	if ( is_front_page() || is_home() || is_archive() ) {
		$type = is_author() ? 'ProfilePage' : 'CollectionPage';
	} elseif ( is_search() ) {
		$type = 'SearchResultsPage';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( preg_match( '/^(about|who-we-are)/', $slug ) ) {
			$type = 'AboutPage';
		} elseif ( preg_match( '/^contact/', $slug ) ) {
			$type = 'ContactPage';
		}
	}
	$page = array(
		'@type'      => $type,
		'@id'        => $url . '#webpage',
		'url'        => $url,
		'name'       => wp_get_document_title(),
		'isPartOf'   => array( '@id' => bismika_schema_home() . '#website' ),
		'inLanguage' => get_bloginfo( 'language' ),
		'breadcrumb' => array( '@id' => $url . '#breadcrumb' ),
		'speakable'  => array(
			'@type'       => 'SpeakableSpecification',
			'cssSelector' => is_singular( 'post' ) ? array( 'h1', '.bismika-article-head__summary', '.wp-block-post-content > p:first-of-type' ) : array( 'h1', '.bismika-archive-head p' ),
		),
	);
	if ( is_singular() ) {
		$page['datePublished'] = get_the_date( 'c' );
		$page['dateModified']  = get_the_modified_date( 'c' );
		$desc                  = has_excerpt() ? get_the_excerpt() : '';
		if ( $desc ) {
			$page['description'] = wp_strip_all_tags( $desc );
		}
		if ( has_post_thumbnail() ) {
			$page['primaryImageOfPage'] = array( '@id' => wp_get_attachment_url( get_post_thumbnail_id() ) . '#image' );
		}
	}
	return $page;
}

/** BreadcrumbList: home, subject (and parent subject), page. */
function bismika_schema_breadcrumb( $url ) {
	$trail = array( array( __( 'Home', 'bismika' ), bismika_schema_home() ) );
	if ( is_singular( 'post' ) ) {
		$cat = function_exists( 'bismika_primary_category' ) ? bismika_primary_category( get_the_ID() ) : null;
		if ( $cat ) {
			foreach ( array_reverse( get_ancestors( $cat->term_id, 'category' ) ) as $anc ) {
				$t       = get_term( $anc, 'category' );
				$trail[] = array( $t->name, get_term_link( $t ) );
			}
			$trail[] = array( $cat->name, get_term_link( $cat ) );
		}
		$trail[] = array( get_the_title(), $url );
	} elseif ( is_singular() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $anc ) {
			$trail[] = array( get_the_title( $anc ), get_permalink( $anc ) );
		}
		$trail[] = array( get_the_title(), $url );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$t = get_queried_object();
		foreach ( array_reverse( get_ancestors( $t->term_id, $t->taxonomy ) ) as $anc ) {
			$a       = get_term( $anc, $t->taxonomy );
			$trail[] = array( $a->name, get_term_link( $a ) );
		}
		$trail[] = array( $t->name, $url );
	} elseif ( is_search() ) {
		/* translators: %s: search terms */
		$trail[] = array( sprintf( __( 'Search: %s', 'bismika' ), get_search_query() ), $url );
	} elseif ( is_author() ) {
		$trail[] = array( get_the_author_meta( 'display_name', get_queried_object_id() ), $url );
	}
	$items = array();
	foreach ( $trail as $i => $t ) {
		$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => wp_strip_all_tags( $t[0] ), 'item' => is_wp_error( $t[1] ) ? $url : $t[1] );
	}
	return array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $items );
}

/** ImageObject nodes: the featured image and every image in the content. */
function bismika_schema_images( $post, $html ) {
	$nodes = array();
	$seen  = array();
	$add   = function ( $src, $alt, $id = 0, $rep = false ) use ( &$nodes, &$seen ) {
		$src = preg_replace( '/-\d+x\d+(?=\.[a-z]+$)/i', '', html_entity_decode( $src ) );
		if ( 0 === strpos( $src, '/' ) && 0 !== strpos( $src, '//' ) ) {
			$src = set_url_scheme( untrailingslashit( preg_replace( '~^(https?://[^/]+).*$~', '$1', home_url() ) ) . $src );
		}
		if ( isset( $seen[ $src ] ) || ! wp_http_validate_url( $src ) ) {
			return;
		}
		$seen[ $src ] = true;
		$id           = $id ? $id : attachment_url_to_postid( $src );
		$meta         = $id ? wp_get_attachment_metadata( $id ) : array();
		$node         = array_filter( array(
			'@type'              => 'ImageObject',
			'@id'                => $src . '#image',
			'url'                => $src,
			'contentUrl'         => $src,
			'caption'            => $alt ? $alt : ( $id ? wp_get_attachment_caption( $id ) : '' ),
			'name'               => $id ? get_the_title( $id ) : '',
			'width'              => $meta['width'] ?? null,
			'height'             => $meta['height'] ?? null,
			'encodingFormat'     => $id ? get_post_mime_type( $id ) : null,
			'representativeOfPage' => $rep ? true : null,
			'creditText'         => $id ? (string) get_post_meta( $id, '_bismika_credit', true ) : '',
			'license'            => $id ? (string) get_post_meta( $id, '_bismika_license', true ) : '',
			'acquireLicensePage' => $id ? (string) get_post_meta( $id, '_bismika_source', true ) : '',
			'creator'            => ( $id && get_post_meta( $id, '_bismika_creator', true ) ) ? array( '@type' => 'Person', 'name' => (string) get_post_meta( $id, '_bismika_creator', true ) ) : null,
			'copyrightNotice'    => $id ? (string) get_post_meta( $id, '_bismika_credit', true ) : '',
		) );
		$nodes[] = $node;
	};
	if ( has_post_thumbnail( $post ) ) {
		$tid = get_post_thumbnail_id( $post );
		$add( wp_get_attachment_url( $tid ), (string) get_post_meta( $tid, '_wp_attachment_image_alt', true ), $tid, true );
	}
	if ( preg_match_all( '~<img\b[^>]*>~i', $html, $m ) ) {
		foreach ( $m[0] as $tag ) {
			if ( ! preg_match( '~\bsrc\s*=\s*(["\'])(.*?)\1~i', $tag, $s ) || false !== strpos( $s[2], 'tombstone' ) ) {
				continue;
			}
			$alt = preg_match( '~\balt\s*=\s*(["\'])(.*?)\1~i', $tag, $a ) ? html_entity_decode( $a[2] ) : '';
			$id  = preg_match( '~wp-image-(\d+)~', $tag, $w ) ? (int) $w[1] : 0;
			$add( $s[2], $alt, $id );
		}
	}
	return $nodes;
}

/** Quotation nodes for the Qur'an, hadith, Hebrew and Greek passages set as text. */
function bismika_schema_quotations( $html, $url ) {
	$out = array();
	if ( ! preg_match_all( '~<(blockquote|p|span)\b[^>]*class="([^"]*(?:bismika-quran-verse|bismika-hadith-text|bismika-hebrew|bismika-greek|bismika-quran|bismika-citation)[^"]*)"[^>]*>(.*?)</\1>~is', $html, $m, PREG_SET_ORDER ) ) {
		return $out;
	}
	$n = 0;
	foreach ( $m as $q ) {
		$text = trim( wp_strip_all_tags( $q[3] ) );
		if ( '' === $text || mb_strlen( $text ) < 2 ) {
			continue;
		}
		$lang = preg_match( '~\blang="([^"]+)"~', $q[0], $l ) ? $l[1] : '';
		$ref  = preg_match( '~\bdata-ref="([^"]+)"~', $q[0], $r ) ? html_entity_decode( $r[1] ) : '';
		$node = array_filter( array(
			'@type'      => 'Quotation',
			'@id'        => $url . '#quotation-' . ( ++$n ),
			'text'       => $text,
			'inLanguage' => $lang,
			'citation'   => $ref,
		) );
		if ( false !== strpos( $q[2], 'quran' ) ) {
			$node['isPartOf'] = array( '@type' => 'Book', 'name' => "The Qur'an", 'inLanguage' => 'ar' );
			if ( $ref ) {
				$node['citation'] = "Qur'an " . $ref;
			}
		} elseif ( $ref && preg_match( '/^(Genesis|Exodus|Psalm|Psalms|Daniel|[12] Samuel|Matthew|Mark|Luke|John)\b/', $ref ) ) {
			$node['isPartOf'] = array( '@type' => 'Book', 'name' => 'The Bible' );
		}
		$out[] = $node;
		if ( $n >= 40 ) {
			break;
		}
	}
	return $out;
}

/** Footnotes and inline citations as CreativeWork entries. */
function bismika_schema_citations( $post ) {
	$texts = array();
	$fn    = json_decode( (string) get_post_meta( $post->ID, 'footnotes', true ), true );
	foreach ( (array) $fn as $f ) {
		if ( ! empty( $f['content'] ) ) {
			$texts[] = $f['content'];
		}
	}
	if ( preg_match_all( '~<footnote>(.*?)</footnote>|\{\{(.*?)\}\}~is', $post->post_content, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $x ) {
			$texts[] = '' !== $x[1] ? $x[1] : ( $x[2] ?? '' );
		}
	}
	$out = array();
	foreach ( array_unique( array_map( function ( $t ) {
		return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( html_entity_decode( $t ) ) ) );
	}, $texts ) ) as $t ) {
		if ( mb_strlen( $t ) >= 8 ) {
			$c = array( '@type' => 'CreativeWork', 'name' => mb_substr( $t, 0, 300 ) );
			if ( preg_match( '~https?://[^\s<>"]+~', $t, $u ) ) {
				$c['url'] = rtrim( $u[0], '.,;)' );
			}
			$out[] = $c;
		}
		if ( count( $out ) >= 60 ) {
			break;
		}
	}
	return $out;
}

/** The article's author as a Person (a guest author where the article names one). */
function bismika_schema_author( $post ) {
	$guest = function_exists( 'bismika_byline_name' ) ? bismika_byline_name( $post ) : '';
	if ( '' !== $guest ) {
		return array( '@type' => 'Person', '@id' => bismika_schema_home() . '#/schema/person/' . sanitize_title( $guest ), 'name' => $guest );
	}
	$uid = (int) $post->post_author;
	return array_filter( array(
		'@type'       => 'Person',
		'@id'         => bismika_schema_home() . '#/schema/person/' . $uid,
		'name'        => get_the_author_meta( 'display_name', $uid ),
		'url'         => get_author_posts_url( $uid ),
		'description' => wp_strip_all_tags( (string) get_the_author_meta( 'description', $uid ) ),
		'sameAs'      => array_values( array_filter( array( (string) get_the_author_meta( 'user_url', $uid ) ) ) ),
		'worksFor'    => array( '@id' => bismika_schema_home() . '#organization' ),
	) );
}

/** The Article node and the nodes it points to, for a single post. */
function bismika_schema_article( $post, $url ) {
	$html   = $post->post_content; // stored markup: images and text blocks are literal; footnotes come from meta
	$images = bismika_schema_images( $post, $html );
	$quotes = bismika_schema_quotations( $html, $url );
	$author = bismika_schema_author( $post );
	$cats   = get_the_category( $post->ID );
	$tags   = get_the_tags( $post->ID );
	$words  = str_word_count( wp_strip_all_tags( $post->post_content ) );
	$videos = bismika_schema_videos( $post, $html, $url );

	$article = array_filter( array(
		'@type'            => bismika_schema_citations( $post ) ? array( 'Article', 'ScholarlyArticle' ) : 'Article',
		'@id'              => $url . '#article',
		'headline'         => mb_substr( wp_strip_all_tags( get_the_title( $post ) ), 0, 110 ),
		'name'             => wp_strip_all_tags( get_the_title( $post ) ),
		'description'      => has_excerpt( $post ) ? wp_strip_all_tags( get_the_excerpt( $post ) ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( preg_replace( '~<footnote>.*?</footnote>|\{\{.*?\}\}~s', '', $post->post_content ) ) ), 30, '…' ),
		'url'              => $url,
		'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
		'isPartOf'         => array( '@id' => $url . '#webpage' ),
		'datePublished'    => get_the_date( 'c', $post ),
		'dateModified'     => get_the_modified_date( 'c', $post ),
		'author'           => array( '@id' => $author['@id'] ),
		'publisher'        => array( '@id' => bismika_schema_home() . '#organization' ),
		'inLanguage'       => get_bloginfo( 'language' ),
		'wordCount'        => $words,
		'articleSection'   => $cats ? wp_list_pluck( $cats, 'name' ) : null,
		'about'            => $cats ? array_map( function ( $c ) {
			return array( '@type' => 'Thing', 'name' => $c->name, 'url' => get_term_link( $c ) );
		}, $cats ) : null,
		'keywords'         => $tags ? implode( ', ', wp_list_pluck( $tags, 'name' ) ) : null,
		'mentions'         => $tags ? array_map( function ( $t ) {
			return array( '@type' => 'DefinedTerm', 'name' => $t->name, 'url' => get_term_link( $t ) );
		}, array_slice( $tags, 0, 20 ) ) : null,
		'image'            => $images ? array_map( function ( $i ) {
			return array( '@id' => $i['@id'] );
		}, $images ) : null,
		'thumbnailUrl'     => has_post_thumbnail( $post ) ? get_the_post_thumbnail_url( $post, 'bismika-card' ) : null,
		'citation'         => bismika_schema_citations( $post ),
		'hasPart'          => $quotes ? array_map( function ( $q ) {
			return array( '@id' => $q['@id'] );
		}, $quotes ) : null,
		'video'            => $videos ? array_map( function ( $v ) {
			return array( '@id' => $v['@id'] );
		}, $videos ) : null,
		'isAccessibleForFree' => true,
		'copyrightHolder'  => array( '@id' => bismika_schema_home() . '#organization' ),
		'copyrightYear'    => (int) get_the_date( 'Y', $post ),
		'commentCount'     => (int) get_comments_number( $post ),
		'comment'          => bismika_schema_comments( $post, $url ),
		'speakable'        => array( '@type' => 'SpeakableSpecification', 'cssSelector' => array( 'h1', '.wp-block-post-content > p:first-of-type' ) ),
	) );
	return array( 'article' => $article, 'author' => $author, 'images' => $images, 'quotes' => $quotes, 'videos' => $videos );
}

/**
 * VideoObject for each YouTube video embedded in an article (3.0.1). Only
 * what the page holds: the video's addresses and YouTube's standard
 * thumbnail. No upload date or duration is guessed.
 */
function bismika_schema_videos( $post, $html, $url ) {
	if ( ! preg_match_all( '~(?:youtube(?:-nocookie)?\.com/(?:watch\?v=|embed/|v/)|youtu\.be/)([\w-]{11})~i', (string) $html, $m ) ) {
		return array();
	}
	$out   = array();
	$ids   = array_values( array_unique( $m[1] ) );
	$title = wp_strip_all_tags( get_the_title( $post ) );
	foreach ( $ids as $i => $id ) {
		$out[] = array(
			'@type'        => 'VideoObject',
			'@id'          => $url . '#video-' . ( $i + 1 ),
			'name'         => count( $ids ) > 1 ? sprintf( 'Video %1$d in “%2$s”', $i + 1, $title ) : sprintf( 'Video in “%s”', $title ),
			'description'  => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'contentUrl'   => 'https://www.youtube.com/watch?v=' . $id,
			'embedUrl'     => 'https://www.youtube.com/embed/' . $id,
			'thumbnailUrl' => 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg',
			'isPartOf'     => array( '@id' => $url . '#article' ),
		);
	}
	return $out;
}

/**
 * The book in the home page's book panel (3.0.1), from Theme Options.
 * ISBN, format and price are read from the panel's own text.
 */
function bismika_schema_book() {
	if ( ! bismika_opt( 'bismika_book_on' ) || '' === trim( (string) bismika_opt( 'bismika_book_title' ) ) ) {
		return array();
	}
	$details = (string) bismika_opt( 'bismika_book_details' );
	$price   = (string) bismika_opt( 'bismika_book_price' );
	$book    = array(
		'@type'         => 'Book',
		'@id'           => bismika_schema_home() . '#book',
		'name'          => (string) bismika_opt( 'bismika_book_title' ),
		'alternativeName' => (string) bismika_opt( 'bismika_book_subtitle' ),
		'author'        => array( '@type' => 'Person', 'name' => (string) bismika_opt( 'bismika_editor_name' ) ),
		'url'           => (string) bismika_opt( 'bismika_book_url' ),
		'image'         => BISMIKA_URI . '/assets/images/book-cover.webp',
		'description'   => $details,
	);
	if ( preg_match( '/ISBN[:\s]*([\d-]{10,17})/i', $details, $m ) ) {
		$book['isbn'] = $m[1];
	}
	if ( preg_match( '/\b(paperback|hardcover|hardback|e-?book)\b/i', $details, $m ) ) {
		$map                = array( 'paperback' => 'Paperback', 'hardcover' => 'Hardcover', 'hardback' => 'Hardcover' );
		$book['bookFormat'] = 'https://schema.org/' . ( $map[ strtolower( $m[1] ) ] ?? 'EBook' );
	}
	if ( preg_match( '/^\s*(RM|MYR)\s*([\d.,]+)/i', $price, $m ) && ! empty( $book['url'] ) ) {
		$book['offers'] = array(
			'@type'         => 'Offer',
			'price'         => str_replace( ',', '', $m[2] ),
			'priceCurrency' => 'MYR',
			'url'           => $book['url'],
		);
	}
	return array_filter( $book );
}

/** Up to ten approved comments; names only, nothing that identifies a commenter further. */
function bismika_schema_comments( $post, $url ) {
	$out = array();
	foreach ( get_comments( array( 'post_id' => $post->ID, 'status' => 'approve', 'number' => 10, 'order' => 'ASC', 'type' => 'comment' ) ) as $c ) {
		$out[] = array(
			'@type'       => 'Comment',
			'@id'         => $url . '#comment-' . $c->comment_ID,
			'dateCreated' => mysql2date( 'c', $c->comment_date_gmt . ' +0000' ),
			'text'        => mb_substr( wp_strip_all_tags( $c->comment_content ), 0, 500 ),
			'author'      => array( '@type' => 'Person', 'name' => $c->comment_author ),
			'url'         => get_comment_link( $c ),
		);
	}
	return $out;
}

/** ItemList of the articles a listing page shows. */
function bismika_schema_itemlist( $url ) {
	global $wp_query;
	$items = array();
	$i     = 0;
	foreach ( (array) $wp_query->posts as $p ) {
		$items[] = array( '@type' => 'ListItem', 'position' => ++$i, 'url' => get_permalink( $p ), 'name' => wp_strip_all_tags( get_the_title( $p ) ) );
	}
	if ( is_front_page() && ! $items ) {
		foreach ( get_posts( array( 'numberposts' => 12, 'post_status' => 'publish' ) ) as $p ) {
			$items[] = array( '@type' => 'ListItem', 'position' => ++$i, 'url' => get_permalink( $p ), 'name' => wp_strip_all_tags( get_the_title( $p ) ) );
		}
	}
	return $items ? array( '@type' => 'ItemList', '@id' => $url . '#itemlist', 'numberOfItems' => count( $items ), 'itemListElement' => $items ) : null;
}

/**
 * The theme's graph for this page, keyed by role so Rank Math's nodes can
 * take precedence where they exist.
 */
function bismika_schema_build() {
	if ( is_feed() || is_404() || is_robots() || is_embed() ) {
		return array();
	}
	$url   = bismika_schema_url();
	$url   = is_wp_error( $url ) ? bismika_schema_home() : $url;
	$nodes = bismika_schema_site_nodes();
	$nodes['WebPage']        = bismika_schema_webpage( $url );
	$nodes['BreadcrumbList'] = bismika_schema_breadcrumb( $url );
	if ( is_front_page() ) {
		$book = bismika_schema_book();
		if ( $book ) {
			$nodes['Book'] = $book;
		}
	}
	if ( is_singular( 'post' ) ) {
		$a                    = bismika_schema_article( get_post(), $url );
		$nodes['Article']     = $a['article'];
		$nodes['Person']      = $a['author'];
		foreach ( $a['images'] as $i => $img ) {
			$nodes[ 'ImageObject' . $i ] = $img;
		}
		foreach ( $a['quotes'] as $i => $q ) {
			$nodes[ 'Quotation' . $i ] = $q;
		}
		foreach ( $a['videos'] as $i => $v ) {
			$nodes[ 'VideoObject' . $i ] = $v;
		}
	} elseif ( is_singular() ) {
		$p = get_post();
		foreach ( bismika_schema_images( $p, $p->post_content ) as $i => $img ) {
			$nodes[ 'ImageObject' . $i ] = $img;
		}
	} else {
		$list = bismika_schema_itemlist( $url );
		if ( $list ) {
			$nodes['ItemList']            = $list;
			$nodes['WebPage']['mainEntity'] = array( '@id' => $list['@id'] );
		}
	}
	return apply_filters( 'bismika_schema_nodes', $nodes );
}

/* Rank Math prints a graph: add what it lacks, enrich its article node. */
add_filter( 'rank_math/json_ld', function ( $data, $jsonld = null ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	$ours = bismika_schema_build();
	if ( ! $ours ) {
		return $data;
	}
	// A graph entry must be one node. Rank Math's TOC block adds its anchors as a
	// bare list; spread any such list into single entries.
	foreach ( $data as $key => $node ) {
		if ( is_array( $node ) && $node && array_keys( $node ) === range( 0, count( $node ) - 1 ) ) {
			unset( $data[ $key ] );
			foreach ( $node as $i => $one ) {
				if ( is_array( $one ) && isset( $one['@type'] ) ) {
					unset( $one['@context'] );
					$data[ $key . '_' . $i ] = $one;
				}
			}
		}
	}
	$have = array();
	foreach ( $data as $key => $node ) {
		foreach ( (array) ( $node['@type'] ?? array() ) as $t ) {
			$have[ $t ] = $key;
		}
	}
	// The rule: where Rank Math prints a schema, Rank Math's stands. The theme
	// adds only the properties and the nodes that Rank Math does not have.
	// Rank Math's article node ("richSnippet") is the article: fill its gaps.
	$article_key = null;
	foreach ( array( 'Article', 'BlogPosting', 'NewsArticle', 'ScholarlyArticle' ) as $t ) {
		if ( isset( $have[ $t ] ) ) {
			$article_key = $have[ $t ];
			break;
		}
	}
	if ( null === $article_key && isset( $data['richSnippet'] ) ) {
		$article_key = 'richSnippet';
	}
	if ( null !== $article_key && isset( $ours['Article'] ) ) {
		$rm = $data[ $article_key ];
		foreach ( $ours['Article'] as $k => $v ) {
			if ( '@type' === $k || '@id' === $k ) {
				continue;
			}
			if ( ! isset( $rm[ $k ] ) || array() === $rm[ $k ] || '' === $rm[ $k ] ) {
				$rm[ $k ] = $v;
			}
		}
		if ( empty( $rm['@type'] ) ) {
			$rm['@type'] = $ours['Article']['@type'];
		}
		$data[ $article_key ] = $rm;
		unset( $ours['Article'] );
	}
	// Rank Math's own ImageObject for the featured image takes our credit and licence.
	foreach ( $data as $key => $node ) {
		if ( 'ImageObject' !== ( $node['@type'] ?? '' ) || empty( $node['url'] ) ) {
			continue;
		}
		foreach ( $ours as $role => $mine ) {
			if ( 0 === strpos( $role, 'ImageObject' ) && ( $mine['url'] ?? '' ) === $node['url'] ) {
				foreach ( $mine as $k => $v ) {
					if ( '@id' !== $k && ! isset( $node[ $k ] ) ) {
						$node[ $k ] = $v;
					}
				}
				$data[ $key ] = $node;
				unset( $ours[ $role ] );
			}
		}
	}
	// What Rank Math already describes, by type and by the thing described.
	$subjects = array();
	foreach ( $data as $node ) {
		foreach ( array( 'url', 'contentUrl', 'embedUrl', 'isbn' ) as $k ) {
			if ( ! empty( $node[ $k ] ) && is_string( $node[ $k ] ) ) {
				$subjects[] = preg_replace( '~^https?://(www\.)?~', '', untrailingslashit( $node[ $k ] ) );
			}
		}
	}
	// Every type is one-of-a-kind except these, which a page repeats (3.0.358):
	// where Rank Math prints a node of any other type, Rank Math's stands.
	$repeats = array( 'ImageObject', 'Quotation', 'VideoObject', 'Comment', 'DefinedTerm', 'ListItem', 'Question', 'Answer', 'WebPageElement', 'Table', 'Person' );
	foreach ( $ours as $role => $node ) {
		$types = (array) $node['@type'];
		$dupe  = false;
		foreach ( $types as $t ) {
			if ( ! in_array( $t, $repeats, true ) && isset( $have[ $t ] ) ) {
				$dupe = true;
			}
		}
		if ( 'Person' === $role && isset( $have['Person'] ) ) {
			$dupe = true;
		}
		// A node of a type Rank Math prints, about the same thing (same address), is Rank Math's.
		if ( ! $dupe && array_intersect( $types, array_keys( $have ) ) ) {
			foreach ( array( 'url', 'contentUrl', 'embedUrl', 'isbn' ) as $k ) {
				if ( ! empty( $node[ $k ] ) && in_array( preg_replace( '~^https?://(www\.)?~', '', untrailingslashit( (string) $node[ $k ] ) ), $subjects, true ) ) {
					$dupe = true;
				}
			}
		}
		if ( ! $dupe ) {
			$data[ 'bismika_' . $role ] = $node;
		}
	}
	return $data;
}, 999, 2 );

/* No SEO plugin printing: the theme prints the whole graph. */
add_action( 'wp_head', function () {
	if ( bismika_seo_plugin_prints() ) {
		return;
	}
	$nodes = bismika_schema_build();
	if ( ! $nodes ) {
		return;
	}
	echo '<script type="application/ld+json" class="bismika-schema">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => array_values( $nodes ) ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 30 );

/* The citations module's separate ScholarlyArticle block is folded into the graph above. */
add_filter( 'bismika_cite_output_jsonld', '__return_false' );
add_action( 'wp', function () {
	remove_action( 'wp_head', 'bismika_cite_add_jsonld_structured_data', 10 );
} );
