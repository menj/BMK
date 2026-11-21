<?php
/**
 * inc/start-here/content.php: what the reader guides contain.
 *
 * Starter tags and their articles (named by slug, so the lists survive an
 * export and re-import), and the three guide pages. Pages are written as
 * core blocks; their Query Loops update by themselves as articles appear.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0 Moved into the theme from the bismika-start-here plugin.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Starter tags and the articles they go on.
 *
 * @return array<string, array{name:string, posts:string[]}>
 */
function bismika_sh_tags() {
	return array(
		'start-muslims'    => array(
			'name'  => 'Start here: Muslims',
			'posts' => array( 'death-of-muhammad', 'al-zutt-riding-allegation', 'marriage-of-aisha', 'kaab-ibn-al-ashraf', 'lies-about-muhammad', 'ishmael-father-muhammad-revisited', 'allah-hazor-statue', 'ahadun', 'straight-path', 'quran-text-divine-origin', 'were-she-monkeys-stoned-for-adultery', 'tawhid-in-islam' ),
		),
		'start-christians' => array(
			'name'  => 'Start here: Christians',
			'posts' => array( 'state-of-flux', 'historical-development-trinity-analysis', 'trinitarian-ontology-coherent', 'paul-in-islam', 'the-authentic-gospel-of-jesus', 'the-three-different-jesuses', 'the-descent-of-jesus-son-of-mary-as-portrayed-in-the-quran', 'resurrection-in-mark', 'contradictions-jesus-alleged-trials-death-resurrection', 'to-do-good-works-or-saved-by-the-blood-of-christ', 'luke-as-a-historian' ),
		),
	);
}

/**
 * The guide pages. The For Muslims page replaces an older page at the same
 * address; that page is renamed first so the two do not collide.
 *
 * @return array<string, array>
 */
function bismika_sh_pages() {
	return array(
		'muslims'     => array(
			'title'    => 'For Muslims',
			'slug'     => 'for-muslims',
			'rename'   => array( 'title' => 'Contribute and Donate', 'slug' => 'contribute-and-donate' ),
			'excerpt'  => 'Bismika Allahuma has answered the claims made against Islam since 2003. This page gathers the responses a Muslim reader should meet first: the objections raised most often against the Qur’an, the Prophet Muhammad and the hadith literature, each answered from the sources.',
			'sections' => array(
				array( 'tag', 'Start with these', 'start-muslims', 'The editors add to this selection over time.' ),
				array( 'category', 'The Qur’an', 'quran' ),
				array( 'category', 'Hadith', 'hadith' ),
				array( 'category', 'The Prophet Muhammad', 'muhammad' ),
			),
		),
		'christians'  => array(
			'title'    => 'For Christians',
			'slug'     => 'for-christians',
			'excerpt'  => 'Muslims honour Jesus, the son of Mary, as a prophet of God. The articles gathered here explain how Muslims read his life and message, and they test the history of the Bible and the teaching of Paul of Tarsus against the sources.',
			'sections' => array(
				array( 'tag', 'Start with these', 'start-christians', 'The sections after the selection carry the newest writing in each subject.' ),
				array( 'category', 'Jesus', 'jesus' ),
				array( 'category', 'Paul of Tarsus', 'paul-of-tarsus' ),
				array( 'category', 'The Bible', 'bible' ),
				array( 'category', 'Christian Doctrine', 'christian-doctrines' ),
			),
		),
		'researchers' => array(
			'title'    => 'For Researchers',
			'slug'     => 'for-researchers',
			'excerpt'  => 'More than twenty years of responses are open to you. Three short steps help you find your way in.',
			'sections' => array(
				array( 'kinds', 'Know the three kinds of writing' ),
				array( 'topics', 'Choose one subject and start with one article' ),
				array( 'find', 'Search, or browse by year' ),
			),
		),
	);
}

/** A Start Here section heading ($n is unused since 3.0.1, when section numbers were removed). */
function bismika_sh_head( $n, $title, $desc = '' ) {
	return bismika_p_head( '', $title, $desc );
}

/** Three-column card grid for a taxonomy term. */
function bismika_sh_grid( $taxonomy, $term_id, $count ) {
	$query = array( 'perPage' => $count );
	if ( $term_id ) {
		$query['taxQuery'] = array( $taxonomy => array( (int) $term_id ) );
	}
	return bismika_p_query( $query, bismika_p_card( 'byline', 24 ), 'bismika-grid bismika-grid--3' );
}

/**
 * One numbered step panel for the researchers' guide.
 */
function bismika_sh_step( $n, $title, $inner ) {
	return '<!-- wp:group {"className":"bismika-step","layout":{"type":"default"}} --><div class="wp-block-group bismika-step">'
		. '<!-- wp:heading {"className":"bismika-step__title"} --><h2 class="wp-block-heading bismika-step__title"><span class="bismika-step__num">' . (int) $n . '</span> ' . esc_html( $title ) . '</h2><!-- /wp:heading -->'
		. $inner . '</div><!-- /wp:group -->';
}

/**
 * Block markup for one guide page.
 *
 * @param array $page     Definition from bismika_sh_pages().
 * @param array $problems Collects anything that could not be resolved.
 * @return string
 */
function bismika_sh_page_content( array $page, array &$problems ) {
	$out = array();
	$n   = 0;
	foreach ( $page['sections'] as $section ) {
		switch ( $section[0] ) {
			case 'tag':
				$term  = get_term_by( 'slug', $section[2], 'post_tag' );
				$out[] = '<!-- wp:group {"tagName":"section","className":"bismika-section","layout":{"type":"default"}} --><section class="wp-block-group bismika-section">'
					. bismika_sh_head( ++$n, $section[1], $section[3] ?? '' )
					. bismika_sh_grid( 'post_tag', $term ? $term->term_id : 0, 12 )
					. '</section><!-- /wp:group -->';
				if ( ! $term ) {
					$problems[] = sprintf( 'Tag "%s" does not exist yet, so "%s" shows the newest articles until it does.', $section[2], $section[1] );
				}
				break;

			case 'category':
				$term = get_term_by( 'slug', $section[2], 'category' );
				if ( ! $term ) {
					$problems[] = sprintf( 'Category "%s" was not found, so the "%s" section was left out.', $section[2], $section[1] );
					break;
				}
				$out[] = '<!-- wp:group {"tagName":"section","className":"bismika-section","layout":{"type":"default"}} --><section class="wp-block-group bismika-section">'
					. bismika_sh_head( ++$n, $section[1] )
					. bismika_sh_grid( 'category', $term->term_id, 3 )
					. bismika_p_button( 'More in ' . $section[1], get_term_link( $term ), 'is-style-pill-outline' )
					. '</section><!-- /wp:group -->';
				break;

			case 'kinds':
				$kinds = array(
					array( 'Opinions', 'op-ed', 'Commentary on news and on what is said about Islam and Muslims.' ),
					array( 'Polemics', 'polemical-rebuttals', 'Detailed answers to specific arguments made against Islam, with sources.' ),
					array( 'The Latest', '', 'Whatever was published most recently, across every section.' ),
				);
				$inner = '<!-- wp:group {"className":"bismika-kinds","layout":{"type":"default"}} --><div class="wp-block-group bismika-kinds">';
				foreach ( $kinds as $kind ) {
					$term = $kind[1] ? get_term_by( 'slug', $kind[1], 'category' ) : null;
					$url  = $term ? get_term_link( $term ) : home_url( '/' );
					$inner .= '<!-- wp:group {"className":"bismika-kind","layout":{"type":"default"}} --><div class="wp-block-group bismika-kind">'
						. '<!-- wp:heading {"level":3,"className":"bismika-kind__title"} --><h3 class="wp-block-heading bismika-kind__title"><a href="' . esc_url( $url ) . '">' . esc_html( $kind[0] ) . '</a></h3><!-- /wp:heading -->'
						. '<!-- wp:paragraph --><p>' . esc_html( $kind[2] ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->';
				}
				$inner .= '</div><!-- /wp:group -->';
				$out[]  = bismika_sh_step( ++$n, $section[1], $inner );
				break;

			case 'topics':
				$inner = '<!-- wp:group {"className":"bismika-topic-rows","layout":{"type":"default"}} --><div class="wp-block-group bismika-topic-rows">';
				foreach ( bismika_topic_keys() as $key ) {
					$term = bismika_section_term( $key );
					if ( ! $term ) {
						continue;
					}
					$inner .= '<!-- wp:group {"className":"bismika-topic-row","layout":{"type":"default"}} --><div class="wp-block-group bismika-topic-row">'
						. '<!-- wp:paragraph {"className":"bismika-topic-row__name"} --><p class="bismika-topic-row__name"><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( bismika_section_title( $key ) ) . '</a></p><!-- /wp:paragraph -->'
						. bismika_p_query( array( 'perPage' => 1, 'taxQuery' => array( 'category' => array( (int) $term->term_id ) ) ), bismika_p_title( 3, 'bismika-topic-row__post' ), 'bismika-topic-row__list' )
						. '</div><!-- /wp:group -->';
				}
				$inner .= '</div><!-- /wp:group -->';
				$out[]  = bismika_sh_step( ++$n, $section[1], $inner );
				break;

			case 'find':
				$inner = '<!-- wp:group {"anchor":"browse-by-year","className":"bismika-find","layout":{"type":"default"}} --><div id="browse-by-year" class="wp-block-group bismika-find">'
					. '<!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Type a word, name or verse","buttonText":"Search","className":"bismika-search-pill"} /-->'
					. '<!-- wp:archives {"type":"yearly","className":"bismika-years"} /-->'
					. '</div><!-- /wp:group -->';
				$out[] = bismika_sh_step( ++$n, $section[1], $inner );
				break;
		}
	}
	return implode( "\n\n", $out );
}
