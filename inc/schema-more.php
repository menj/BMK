<?php
/**
 * inc/schema-more.php: the schema.org types the base graph leaves out (3.0.358).
 *
 * Added through the bismika_schema_nodes filter, so the rule in inc/schema.php
 * holds for every node here: where Rank Math prints a node of the same type,
 * Rank Math's stands and ours is dropped; where Rank Math has nothing, ours is
 * printed. Rank Math's own FAQPage, for one, wins over the one built below.
 *
 *   FAQPage      every Rank Math FAQ block: Question and Answer
 *   abstract     the Abstract box, as the article's abstract property
 *   Table        each table in the text, as a WebPageElement of type Table
 *   DefinedTerm  a glossary entry, inside a DefinedTermSet (the Glossary)
 *   DefinedTermSet  the Glossary page, listing its terms
 *   ItemList     the articles of a response index or subject guide
 *   ContactPoint on the Organization
 *
 * @package Bismika_Allahuma
 * @since   3.0.358
 */

defined( 'ABSPATH' ) || exit;

/** Every block of one name in a post, nested ones included. */
function bismika_schema_blocks( array $blocks, $name, array &$out = array() ) {
	foreach ( $blocks as $b ) {
		if ( ( $b['blockName'] ?? '' ) === $name ) {
			$out[] = $b;
		}
		if ( ! empty( $b['innerBlocks'] ) ) {
			bismika_schema_blocks( $b['innerBlocks'], $name, $out );
		}
	}
	return $out;
}

/** FAQPage from Rank Math's FAQ blocks. */
function bismika_schema_faq( $post, $url ) {
	$qs = array();
	foreach ( bismika_schema_blocks( parse_blocks( $post->post_content ), 'rank-math/faq-block' ) as $b ) {
		foreach ( (array) ( $b['attrs']['questions'] ?? array() ) as $q ) {
			if ( isset( $q['visible'] ) && ! $q['visible'] ) {
				continue;
			}
			$name = trim( wp_strip_all_tags( (string) ( $q['title'] ?? '' ) ) );
			$text = trim( wp_kses( (string) ( $q['content'] ?? '' ), array( 'a' => array( 'href' => true ), 'p' => array(), 'br' => array(), 'b' => array(), 'strong' => array(), 'i' => array(), 'em' => array(), 'ul' => array(), 'ol' => array(), 'li' => array() ) ) );
			if ( '' === $name || '' === $text ) {
				continue;
			}
			$qs[] = array(
				'@type'          => 'Question',
				'name'           => $name,
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $text ),
			);
		}
	}
	if ( ! $qs ) {
		return null;
	}
	return array(
		'@type'      => 'FAQPage',
		'@id'        => $url . '#faq',
		'url'        => $url,
		'name'       => wp_strip_all_tags( get_the_title( $post ) ),
		'isPartOf'   => array( '@id' => $url . '#webpage' ),
		'inLanguage' => get_bloginfo( 'language' ),
		'mainEntity' => $qs,
	);
}

/** The text of the Abstract box, if the article has one. */
function bismika_schema_abstract( $post ) {
	foreach ( bismika_schema_blocks( parse_blocks( $post->post_content ), 'bismika/abstract' ) as $b ) {
		$html = (string) ( $b['innerHTML'] ?? '' );
		foreach ( (array) ( $b['innerBlocks'] ?? array() ) as $in ) {
			$html .= ' ' . ( $in['innerHTML'] ?? '' );
		}
		$text = trim( preg_replace( '~\s+~', ' ', wp_strip_all_tags( $html ) ) );
		if ( '' !== $text ) {
			return $text;
		}
	}
	if ( preg_match( '~\[abstract[^\]]*\](.*?)\[/abstract\]~s', $post->post_content, $m ) ) {
		$text = trim( preg_replace( '~\s+~', ' ', wp_strip_all_tags( $m[1] ) ) );
		return '' === $text ? null : $text;
	}
	return null;
}

add_filter( 'bismika_schema_nodes', static function ( $nodes ) {
	$url = bismika_schema_url();
	$url = is_wp_error( $url ) ? bismika_schema_home() : $url;
	$home = bismika_schema_home();

	/* Organization: a way to reach the editor. */
	if ( isset( $nodes['Organization'] ) && function_exists( 'bismika_contact_url' ) && bismika_contact_url() ) {
		$nodes['Organization']['contactPoint'] = array(
			'@type'       => 'ContactPoint',
			'contactType' => 'editorial',
			'url'         => bismika_contact_url(),
			'availableLanguage' => get_bloginfo( 'language' ),
		);
	}

	if ( is_singular() ) {
		$post = get_post();

		$faq = bismika_schema_faq( $post, $url );
		if ( $faq ) {
			$nodes['FAQPage'] = $faq;
		}

		if ( isset( $nodes['Article'] ) ) {
			$abs = bismika_schema_abstract( $post );
			if ( $abs ) {
				$nodes['Article']['abstract'] = $abs;
			}
		}

		if ( preg_match_all( '~<table\b.*?</table>~is', $post->post_content, $tables ) ) {
			$parts = array();
			foreach ( $tables[0] as $i => $t ) {
				$cap = preg_match( '~<caption[^>]*>(.*?)</caption>~is', $t, $c ) ? trim( wp_strip_all_tags( $c[1] ) ) : '';
				$id  = $url . '#table-' . ( $i + 1 );
				$nodes[ 'Table' . $i ] = array_filter( array(
					'@type'    => array( 'WebPageElement', 'Table' ),
					'@id'      => $id,
					'name'     => $cap,
					'isPartOf' => array( '@id' => $url . '#webpage' ),
				) );
				$parts[] = array( '@id' => $id );
			}
			if ( isset( $nodes['Article'] ) ) {
				$nodes['Article']['hasPart'] = array_merge( (array) ( $nodes['Article']['hasPart'] ?? array() ), $parts );
			}
		}

		if ( 'glossary' === get_post_type( $post ) ) {
			$set  = get_post_type_archive_link( 'glossary' );
			$term = array_filter( array(
				'@type'            => 'DefinedTerm',
				'@id'              => $url . '#term',
				'name'             => wp_strip_all_tags( get_the_title( $post ) ),
				'description'      => has_excerpt( $post ) ? wp_strip_all_tags( get_the_excerpt( $post ) ) : null,
				'url'              => $url,
				'inLanguage'       => get_bloginfo( 'language' ),
				'inDefinedTermSet' => $set ? array( '@id' => trailingslashit( $set ) . '#termset' ) : null,
			) );
			$nodes['DefinedTerm'] = $term;
			if ( isset( $nodes['WebPage'] ) ) {
				$nodes['WebPage']['mainEntity'] = array( '@id' => $term['@id'] );
			}
			if ( $set ) {
				$nodes['DefinedTermSet'] = array(
					'@type' => 'DefinedTermSet',
					'@id'   => trailingslashit( $set ) . '#termset',
					'name'  => __( 'Glossary', 'bismika' ),
					'url'   => $set,
					'publisher' => array( '@id' => $home . '#organization' ),
				);
			}
		}

		/* A response index or subject guide: the articles it lists. */
		if ( is_page() && function_exists( 'bismika_series_posts' ) && preg_match( '~\[bismika_series[^\]]*key="([a-z0-9_-]+)"~i', $post->post_content, $m ) ) {
			$i     = 0;
			$items = array();
			foreach ( bismika_series_posts( sanitize_key( $m[1] ) ) as $id ) {
				$items[] = array( '@type' => 'ListItem', 'position' => ++$i, 'url' => get_permalink( $id ), 'name' => wp_strip_all_tags( get_the_title( $id ) ) );
			}
			if ( $items ) {
				$nodes['ItemList'] = array( '@type' => 'ItemList', '@id' => $url . '#itemlist', 'name' => wp_strip_all_tags( get_the_title( $post ) ), 'numberOfItems' => count( $items ), 'itemListElement' => $items );
			}
		}
	}

	/* The Glossary page: its terms. */
	if ( is_post_type_archive( 'glossary' ) ) {
		global $wp_query;
		$terms = array();
		foreach ( (array) $wp_query->posts as $p ) {
			$terms[] = array( '@type' => 'DefinedTerm', 'name' => wp_strip_all_tags( get_the_title( $p ) ), 'url' => get_permalink( $p ) );
		}
		$nodes['DefinedTermSet'] = array_filter( array(
			'@type'          => 'DefinedTermSet',
			'@id'            => trailingslashit( $url ) . '#termset',
			'name'           => __( 'Glossary', 'bismika' ),
			'url'            => $url,
			'publisher'      => array( '@id' => $home . '#organization' ),
			'hasDefinedTerm' => $terms ? $terms : null,
		) );
	}
	return $nodes;
} );
