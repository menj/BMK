<?php
/**
 * inc/series/series.php: response indexes (3.0.1) and subject guides (3.0.26).
 *
 * One page per running argument or named critic, listing every response
 * the site has published on it: Bible contradictions, alleged errors in the
 * Qur'an, missionary deception, and the replies to Sam Shamoun, Answering
 * Islam, David Wood and others. A hub page lists the indexes.
 *
 * The pages carry [bismika_series key="…"] and [bismika_series_hub]; Site
 * Setup (step `series`) creates them under /responses/. An index fills
 * itself: a subject index from its category and the categories under it, a
 * critic's index from articles tagged with the name, carrying it in the
 * title, or naming the critic at least twice in the text.
 * Styles: assets/css/series.css; the filter box: assets/js/series.js.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/**
 * The indexes.
 *
 * @return array<string,array> key => title, kind (subject|critic), intro, cats and slugs
 *                             (subject) or names (critic); guide (bool) for a subject guide
 */
function bismika_series_defs() {
	$defs = array(
		'bible-contradictions' => array(
			'title' => 'Bible Contradictions',
			'kind'  => 'subject',
			'intro' => 'Passages of the Bible that disagree with one another or with the historical record, each set out with the texts side by side.',
			'cats'  => array( 'bible-contradictions' ),
		),
		'quran-errors'         => array(
			'title' => 'Alleged Errors in the Qur’an, Answered',
			'kind'  => 'subject',
			'intro' => 'Claims that the Qur’an contradicts itself, history or science, each answered from the text and the classical commentaries.',
			'cats'  => array( 'quran-contradictions' ),
		),
		'christian-deception'  => array(
			'title' => 'Missionary Deception',
			'kind'  => 'subject',
			'intro' => 'Misquotation, forged sources and staged “conversions” in missionary literature, documented from the missionaries’ own pages.',
			'cats'  => array( 'christian-deception' ),
			'slugs' => array(
				'answering-islam-preaching-what-they-do-not-practise',
				'missionary-vs-terrorist',
				'nabeel-qureshi',
				'on-revising-bigotry',
				'some-notes-on-sam-shamouns-lowly-character',
				'splitting-hairs-jochen-katz',
				'wood-chopped-down',
			),
		),
		'book-reviews'         => array(
			'title' => 'Book Reviews',
			'kind'  => 'subject',
			'intro' => 'Reviews of the books most often cited against Islam, and of the scholarship that answers them.',
			'cats'  => array( 'book-reviews' ),
		),
		/*
		 * 3.0.26: subject guides. One page per subject the site's critics write
		 * on, titled by the subject, never by the critic. Each holds the
		 * articles of its categories plus those listed by slug, so every
		 * article in a critic's index is also found under its subject.
		 */
		'quran-preservation' => array(
			'title' => 'How the Qur’an Was Preserved',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'The written and recited transmission of the Qur’an: the codices, the seven aḥruf, the readings and the early manuscripts, set out from the sources.',
			'cats'  => array( 'quran-textual-integrity', 'quran-manuscripts' ),
			'slugs' => array(
				'the-ahruf-of-the-quraan',
				'the-qiraaat-of-the-quran',
				'early-preservation-transmission-of-the-quran',
				'criticism-arthur-jefferys-materials-history-text-quran-codices',
				'review-collection-quran-john-burton',
				'geschichte-des-qorans-theodore-noeldeke',
			),
		),
		'quran-and-earlier-scripture' => array(
			'title' => 'The Qur’an and the Earlier Scriptures',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'Where the Qur’an’s stories meet those of the Bible and the apocrypha, and why shared material is not borrowing.',
			'cats'  => array( 'quran-sources' ),
			'slugs' => array(
				'bible-borrowing-theory-quran-revisited',
				'sources-of-the-quran-question-for-the-critics',
				'response-to-is-the-quran-corrupted-biblical-characters-in-the-quran',
				'response-to-jay-smith-biblical-characters-in-the-quran',
				'hagarism-story-book-written-infidels',
				'ibn-warraq-origins-of-the-koran-critical-analysis',
				'ibn-warraq-the-origins-of-the-koran',
				'in-the-fog-of-history',
			),
		),
		'quran-arabic' => array(
			'title' => 'The Arabic of the Qur’an',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'The Qur’an’s words, grammar and style read in its own language: the readings proposed from Syriac and Aramaic, disputed verses and the claim of eloquence.',
			'cats'  => array(  ),
			'slugs' => array(
				'response-claims-eloquence-quran',
				'understanding-arabic-grammar',
				'musiun-expanding',
				'review-of-christoph-luxenberg-die-syro-aramaische-lesart-des-koran-ein-beitrag-zur-entschlusselung-der-koransprache',
				'simon-hopkins-review-christoph-luxenberg-die-syro-aramaiche-lesart-des-koran',
				'luxenberg-on-houris',
				'christoph-hegers-problematic-reconstruction-quranic-sura-96',
				'quran-4125-and-christoph-hegers-ignorance',
				'the-furqan-the-warner-correcting-christoph-hegers-misinterpretation-of-quran-251',
				'furqaan-commentary-on-the-zaman-heger-debate',
				'the-quranic-etymologies-of-nazarene-and-gospel-and-their-historical-implications',
				'maalik-vs-molech-the-missionary-name-game',
				'sabaan-mina-al-mathani-repeated',
			),
		),
		'quran-natural-world' => array(
			'title' => 'The Qur’an and the Natural World',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'What the Qur’an says of creation, the heavens and living things, read in the language of its first hearers and the classical commentaries.',
			'cats'  => array( 'miraculous-features' ),
			'slugs' => array(
				'six-or-eight-days-of-creation',
				'six-or-eight-days-of-creation-revisited',
				'days-creation-revisited-collection-major-commentaries-quran-4110',
				'cosmology-and-the-holy-quran-a-response-to-richard-carrier',
				'prostrating-sun-shooting-star-language-of-appearance',
				'talking-ants-in-the-quran',
				'surah-al-anbiyaa30-and-the-missionary-felix-culpa',
				'modern-science-finds-god',
				'hadiths-of-the-fly-bacteriophages',
				'hadith-of-the-fly-two-wings-critics-limits',
				'were-men-really-60-cubits-tall',
				'camel-milk-and-urine-hadiths',
			),
		),
		'prophethood-of-muhammad' => array(
			'title' => 'The Evidence for Muhammad’s Prophethood',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'How a claim to prophethood is tested, and how the life, the revelation experience and the character of the Prophet meet the test.',
			'cats'  => array(  ),
			'slugs' => array(
				'genuineness-prophet-similarity-experiences-biblical-prophets',
				'psychological-impact-of-the-fatrah',
				'the-subjective-consciousness-of-muhammad',
				'biblical-prophets-epileptic-symptoms',
				'demon-possessed-prophet',
				'before-prophethood',
				'the-illiterate-prophet',
				'refutation-of-arthur-jefferys-was-muhammad-a-prophet-from-his-infancy',
				'the-prophet-muhammads-miracles',
				'hans-kung-on-muhammad',
				'kung-controversy-analysis-jochen-katzs-tirade',
				'evaluation-of-common-missionary-allegations-about-the-personality-of-muhammad',
				'lies-about-muhammad',
				'ishmael-father-muhammad',
				'ishmael-father-muhammad-revisited',
				'buddhist-indictment-of-muhammad-re-examined',
				'peace-be-upon-him',
				'waraqa-ibn-naufal-and-the-christian-polemics',
			),
		),
		'difficult-reports' => array(
			'title' => 'Difficult Reports in the Life of the Prophet',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'The reports most often quoted against the Prophet, each read with its chains, its context and the judgement of the hadith scholars.',
			'cats'  => array( 'jews-of-arabia' ),
			'slugs' => array(
				'killing-abu-afak-asma-bint-marwan',
				'narratives-marriage-zaynab-prophet',
				'qadi-iyad-on-the-story-of-zayd-and-zaynab',
				'the-muslim-scholars-regarding-the-bewitchment-of-the-prophet-muhammad',
				'those-are-their-high-flying-lies-indeed',
				'those-are-the-high-flying-cranes',
				'story-of-the-cranes-or-satanic-verses',
				'marriage-of-aisha',
				'safiyyah-jewish-wife',
				'death-of-muhammad',
				'allegations-of-atrocities',
				'nursing-of-adults',
				'al-zutt-riding-allegation',
			),
		),
		'god-in-islam' => array(
			'title' => 'God in Islam',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'The one God of the Qur’an, His names, and the claims that Allah is a moon god, a Syrian idol or a deity other than the God of Abraham.',
			'cats'  => array( 'allah-god' ),
			'slugs' => array(
				'islamic-monotheism',
				'worshipping-the-same-or-a-different-god',
				'hubal-worship',
				'allah-hazor-statue',
			),
		),
		'jesus-and-the-trinity' => array(
			'title' => 'Jesus and the Trinity',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'Who Jesus was in the gospels and in the Qur’an, and how the doctrines of his deity and of the Trinity came to be.',
			'cats'  => array( 'jesus', 'christian-doctrines' ),
			'slugs' => array(
				'the-conception-of-jesus-the-perverted-missionary-claims',
				'observation-of-answering-islam-response-to-i-am-what-i-am-a-bible-commentary',
				'i-am-what-i-am-a-bible-commentary',
				'bible-commentary-on-john-1036',
				'son-mother-father-responding-banal-missionary-logic',
				'trinity-water-analogy-problem-of-rank',
				'the-descent-of-jesus-son-of-mary-as-portrayed-in-the-quran',
			),
		),
		'paul-of-tarsus' => array(
			'title' => 'Paul of Tarsus',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'Paul’s letters against the teaching of Jesus: his sources, his claim to inspiration and his place in Islam.',
			'cats'  => array( 'paul-of-tarsus' ),
			'slugs' => array(
				'the-problem-of-paul',
				'the-problem-of-paul-regarding-esau',
				'epimenides-paradox-was-paul-inspired',
				'epimenides-paradox-revisited',
				'pauls-dependency-on-talmudic-writings-evidence-of-new-testament-borrowing',
				'the-apocryphal-books-of-elijah-paul',
				'paul-and-the-inspiration-of-scripture',
				'paul-of-tarsus-the-clear-cut-hypocrite',
				'the-spuriousness-of-so-called-pauline-epistles-exemplified-by-the-epistle-to-the-galatians',
			),
		),
		'law-and-society' => array(
			'title' => 'Law, War and Society in Islam',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'Jihad and the spread of Islam, apostasy, marriage and divorce, and the moral law, compared with the Bible where the charge invites it.',
			'cats'  => array( 'women-in-islam' ),
			'slugs' => array(
				'islam-spread-sword',
				'jihad-by-sir-thomas-w-arnold',
				'legislation-beginning-jihad',
				'dar-al-islam-and-dar-al-harb-its-definition-and-significance',
				'christians-killed-apostates-too',
				'homosexuality-in-islam-is-haraam',
				'homosexuality-in-the-bible',
				'divorce-reconciliation-marriage-islam',
				'the-bible-and-its-divorce-contradiction',
				'racism-and-slavery-in-the-bible',
				'consensus-homosexuality-illiteracy-christian-polemicists',
			),
		),
		'bible-text-and-canon' => array(
			'title' => 'How the Bible Came Together',
			'kind'  => 'subject',
			'guide' => true,
			'intro' => 'The books of the Bible, their sources and their copies: the canon lists, the manuscripts and the passages added along the way.',
			'cats'  => array( 'bible-textual-integrity', 'sources-of-the-bible' ),
			'slugs' => array(
				'diatessaron-conflict',
				'how-we-got-the-new-testament-historicity-of-its-canonization',
				'early-christian-church-scripture',
				'chapter-3-the-canon-of-the-new-testament',
				'books-mentioned-in-the-bible-but-is-missing-from-todays-text',
			),
		),
	);
	$critics = array(
		'sam-shamoun'     => array( 'Sam Shamoun', array( 'Sam Shamoun', 'Shamoun' ) ),
		'answering-islam' => array( 'Answering Islam and Jochen Katz', array( 'Answering Islam', 'Jochen Katz', 'answering-islam.org' ) ),
		'david-wood'      => array( 'David Wood', array( 'David Wood', 'Acts17', 'Acts 17 Apologetics' ), 1 ),
		'robert-spencer'  => array( 'Robert Spencer and Jihad Watch', array( 'Robert Spencer', 'Jihad Watch' ) ),
		'ali-sina'        => array( 'Ali Sina', array( 'Ali Sina', 'Faith Freedom', 'faithfreedom' ) ),
		'robert-morey'    => array( 'Robert Morey', array( 'Robert Morey', 'Morey' ) ),
		'nabeel-qureshi'  => array( 'Nabeel Qureshi', array( 'Nabeel Qureshi', 'Qureshi' ) ),
		'christoph-heger' => array( 'Christoph Heger', array( 'Christoph Heger', 'Heger' ) ),
		'luxenberg'       => array( 'Christoph Luxenberg', array( 'Luxenberg' ) ),
		'ibn-warraq'      => array( 'Ibn Warraq', array( 'Ibn Warraq' ) ),
		'craig-winn'      => array( 'Craig Winn', array( 'Craig Winn' ) ),
		'apostate-prophet' => array( 'Apostate Prophet (Ridvan Aydemir)', array( 'Apostate Prophet', 'Ridvan Aydemir' ), 0, 'Apostate Prophet (Ridvan Aydemir)' ),
		'charlie-kirk'    => array( 'Charlie Kirk', array( 'Charlie Kirk' ), 3, 'Charlie Kirk' ),
	);
	foreach ( $critics as $key => $c ) {
		$defs[ $key ] = array(
			'title' => isset( $c[3] ) ? $c[3] : 'Replies to ' . $c[0],
			'name'  => $c[0],
			'kind'  => 'critic',
			'intro' => sprintf( 'Every response on this site to the writing and claims of %s, gathered in one place.', $c[0] ),
			'names' => $c[1],
			'min'   => isset( $c[2] ) ? (int) $c[2] : 3,
		);
	}
	return (array) apply_filters( 'bismika_series_defs', $defs );
}

/**
 * The articles of one index, newest first, cached for twelve hours.
 *
 * @param string $key Index key.
 * @return int[]
 */
function bismika_series_posts( $key ) {
	$defs = bismika_series_defs();
	if ( ! isset( $defs[ $key ] ) ) {
		return array();
	}
	$cache = 'bismika_series_' . md5( $key . '|' . (string) get_option( 'bismika_series_rev', '1' ) . '|' . (string) wp_count_posts()->publish );
	$ids   = get_transient( $cache );
	if ( is_array( $ids ) ) {
		return $ids;
	}
	$def = $defs[ $key ];
	if ( 'subject' === $def['kind'] ) {
		$terms = array();
		foreach ( $def['cats'] as $slug ) {
			$t = get_category_by_slug( $slug );
			if ( $t ) {
				$terms[] = (int) $t->term_id;
			}
		}
		$ids = $terms ? get_posts( array( 'category__in' => array_merge( $terms, array_merge( ...array_map( static function ( $id ) {
			return array_map( 'intval', get_term_children( $id, 'category' ) );
		}, $terms ) ) ), 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true ) ) : array();
		if ( ! empty( $def['slugs'] ) ) {
			$names = array_values( $def['slugs'] );
			if ( function_exists( 'bismika_slug_now' ) ) {
				$names = array_values( array_unique( array_merge( $names, array_map( 'bismika_slug_now', $names ) ) ) ); // the shortened slugs too
			}
			$more = get_posts( array( 'post_name__in' => $names, 'post_type' => 'post', 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true ) );
			$ids  = array_unique( array_merge( array_map( 'intval', (array) $ids ), array_map( 'intval', (array) $more ) ) );
			$ids  = $ids ? get_posts( array( 'post__in' => $ids, 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true ) ) : array();
		}
	} else {
		global $wpdb;
		$ids  = array();
		$like = array();
		foreach ( $def['names'] as $n ) {
			$like[] = $wpdb->prepare( 'post_content LIKE %s OR post_title LIKE %s', '%' . $wpdb->esc_like( $n ) . '%', '%' . $wpdb->esc_like( $n ) . '%' );
		}
		$rows = $wpdb->get_results( "SELECT ID, post_title, post_content FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND (" . implode( ' OR ', $like ) . ')' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		foreach ( $rows as $row ) {
			$hits = 0;
			foreach ( $def['names'] as $n ) {
				if ( false !== stripos( $row->post_title, $n ) ) {
					$hits += 2;
				}
				$hits += substr_count( strtolower( wp_strip_all_tags( $row->post_content ) ), strtolower( $n ) );
			}
			if ( $hits >= ( isset( $def['min'] ) && 1 === $def['min'] ? 1 : 2 ) ) {
				$ids[] = (int) $row->ID;
			}
		}
		foreach ( $def['names'] as $n ) {
			$tag = get_term_by( 'name', $n, 'post_tag' );
			if ( $tag ) {
				$ids = array_merge( $ids, get_posts( array( 'tag_id' => $tag->term_id, 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true ) ) );
			}
		}
		$ids = $ids ? get_posts( array( 'post__in' => array_unique( $ids ), 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true ) ) : array();
	}
	$ids = array_map( 'intval', (array) $ids );
	set_transient( $cache, $ids, 12 * HOUR_IN_SECONDS );
	return $ids;
}

/** Group an index's articles under the subject each belongs to. */
function bismika_series_groups( $key, array $ids ) {
	$def    = bismika_series_defs()[ $key ];
	$groups = array();
	$root   = 'subject' === $def['kind'] ? array_filter( array_map( 'get_category_by_slug', $def['cats'] ) ) : array();
	$root   = $root ? reset( $root ) : null;
	foreach ( $ids as $id ) {
		$label = '';
		if ( $root ) {
			foreach ( get_the_category( $id ) as $c ) {
				if ( (int) $c->parent === (int) $root->term_id ) {
					$label = $c->name;
					break;
				}
			}
			$label = '' === $label ? $root->name : $label;
		} else {
			$c     = function_exists( 'bismika_primary_category' ) ? bismika_primary_category( $id ) : null;
			$c     = $c ? get_term( is_object( $c ) ? $c->term_id : (int) $c, 'category' ) : null;
			$top   = $c && ! is_wp_error( $c ) ? $c : null;
			while ( $top && $top->parent ) {
				$top = get_term( $top->parent, 'category' );
			}
			$label = $top && ! is_wp_error( $top ) ? $top->name : __( 'Other', 'bismika' );
		}
		$groups[ $label ][] = $id;
	}
	uksort( $groups, static function ( $a, $b ) use ( $groups ) {
		return count( $groups[ $b ] ) <=> count( $groups[ $a ] ) ?: strcmp( $a, $b );
	} );
	return $groups;
}

/**
 * 3.0.97: a preamble above an index, from inc/data/series-preambles/<key>.html
 * (the Sam Shamoun index: who he is, from the Illinois court record).
 *
 * @param string $key Index key.
 * @return string
 */
function bismika_series_preamble( $key ) {
	$file = BISMIKA_DIR . '/inc/data/series-preambles/' . sanitize_key( $key ) . '.html';
	if ( ! is_readable( $file ) ) {
		return '';
	}
	$html = str_replace( '{theme}', esc_url( BISMIKA_URI ), (string) file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$html = wp_kses_post( $html );
	/* 3.0.399: graphic pictures, closed behind a warning, under the paragraph that tells of the event. */
	$set = bismika_graphic_set( 'series', $key );
	$end = $set ? strpos( $html, '</p>' ) : false;
	if ( false !== $end ) {
		$html = substr_replace( $html, bismika_graphic_html( $set ), $end + 4, 0 );
	}
	/* The index is a shortcode (priority 11), after the_content draws the ligatures (10); draw them here. */
	return function_exists( 'bismika_honorifics_render' ) ? bismika_honorifics_render( $html ) : $html;
}

/** The index page body: [bismika_series key="sam-shamoun"]. */
function bismika_series_render( $atts ) {
	$atts = shortcode_atts( array( 'key' => '' ), $atts, 'bismika_series' );
	$key  = sanitize_key( $atts['key'] );
	$defs = bismika_series_defs();
	if ( ! isset( $defs[ $key ] ) ) {
		return '';
	}
	bismika_series_assets();
	$def    = $defs[ $key ];
	$ids    = bismika_series_posts( $key );
	$groups = bismika_series_groups( $key, $ids );
	$hub    = get_page_by_path( 'responses' );
	$guide  = ! empty( $def['guide'] );
	/* translators: %s: number of articles or responses */
	$noun   = $guide ? _n( '%s article', '%s articles', count( $ids ), 'bismika' ) : _n( '%s response', '%s responses', count( $ids ), 'bismika' );

	$out  = '<div class="bismika-series" data-bismika-series>';
	$out .= '<header class="bismika-series__head">';
	$kick = $guide ? __( 'Subject guide', 'bismika' ) : ( $hub ? __( 'Response indexes', 'bismika' ) : __( 'Response index', 'bismika' ) );
	$out .= '<p class="bismika-series__kicker">' . ( $hub ? '<a href="' . esc_url( get_permalink( $hub ) ) . '">' . esc_html( $kick ) . '</a>' : esc_html( $kick ) ) . '</p>';
	$out .= '<p class="bismika-series__intro">' . esc_html( $def['intro'] ) . '</p>';
	$out .= '<div class="bismika-series__tools"><span class="bismika-series__count">' . esc_html( sprintf( $noun, number_format_i18n( count( $ids ) ) ) ) . '</span>';
	$out .= '<label class="bismika-series__filter"><span class="screen-reader-text">' . esc_html__( 'Filter this index', 'bismika' ) . '</span><input type="search" placeholder="' . esc_attr__( 'Filter by title or word…', 'bismika' ) . '" data-bismika-series-filter></label></div>';
	$out .= '</header>';
	$out .= bismika_series_preamble( $key );
	if ( count( $groups ) > 1 ) {
		$out .= '<nav class="bismika-series__jump" aria-label="' . esc_attr__( 'Sections of this index', 'bismika' ) . '">';
		foreach ( $groups as $label => $list ) {
			$out .= '<a href="#' . esc_attr( sanitize_title( $label ) ) . '">' . esc_html( $label ) . ' <span>' . count( $list ) . '</span></a>';
		}
		$out .= '</nav>';
	}
	foreach ( $groups as $label => $list ) {
		$out .= '<section class="bismika-series__group" id="' . esc_attr( sanitize_title( $label ) ) . '">';
		$out .= '<h2 class="bismika-series__group-title no-toc">' . esc_html( $label ) . '</h2><ol class="bismika-series__list" role="list">';
		foreach ( $list as $id ) {
			$excerpt = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $id ) ), 28, '…' );
			$writer  = function_exists( 'bismika_byline_name' ) ? bismika_byline_name( $id ) : get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $id ) );
			$mins    = function_exists( 'bismika_reading_minutes' ) ? bismika_reading_minutes( $id ) : 0;
			$out    .= '<li class="bismika-series__item"><a class="bismika-series__link" href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a>';
			$out    .= $excerpt ? '<p class="bismika-series__excerpt">' . esc_html( $excerpt ) . '</p>' : '';
			$out    .= '<p class="bismika-series__meta">' . esc_html( $writer ) . ( $mins ? ' · ' . esc_html( sprintf( __( '%d min read', 'bismika' ), $mins ) ) : '' ) . '</p></li>';
		}
		$out .= '</ol></section>';
	}
	if ( ! $ids ) {
		$out .= '<p class="bismika-series__empty">' . esc_html( $guide ? __( 'No articles are filed here yet.', 'bismika' ) : __( 'No responses are filed here yet.', 'bismika' ) ) . '</p>';
	}
	$out .= '<p class="bismika-series__none" hidden>' . esc_html__( 'Nothing in this index matches. Try another word, or search the whole archive.', 'bismika' ) . '</p>';
	return $out . '</div>';
}

/** The hub: [bismika_series_hub]. Indexes with fewer than three responses stay off it. */
function bismika_series_hub() {
	bismika_series_assets();
	$out = '<div class="bismika-series-hub">';
	foreach ( array( 'guide' => __( 'Subjects', 'bismika' ), 'subject' => __( 'Arguments answered', 'bismika' ), 'critic' => __( 'Critics answered', 'bismika' ) ) as $kind => $heading ) {
		$cards = '';
		foreach ( bismika_series_defs() as $key => $def ) {
			$group = ! empty( $def['guide'] ) ? 'guide' : $def['kind'];
			if ( $group !== $kind ) {
				continue;
			}
			$page  = get_page_by_path( 'responses/' . $key );
			$count = count( bismika_series_posts( $key ) );
			if ( ! $page || 'publish' !== $page->post_status || $count < ( $def['min'] ?? 3 ) ) {
				continue;
			}
			$cards .= '<li class="bismika-series-card"><a href="' . esc_url( get_permalink( $page ) ) . '"><span class="bismika-series-card__title">' . esc_html( 'critic' === $kind ? $def['name'] : $def['title'] ) . '</span>';
			$cards .= '<span class="bismika-series-card__intro">' . esc_html( $def['intro'] ) . '</span>';
			/* translators: %s: number of articles or responses */
			$noun   = 'guide' === $kind ? _n( '%s article', '%s articles', $count, 'bismika' ) : _n( '%s response', '%s responses', $count, 'bismika' );
			$cards .= '<span class="bismika-series-card__count">' . esc_html( sprintf( $noun, number_format_i18n( $count ) ) ) . '</span></a></li>';
		}
		if ( $cards ) {
			$out .= '<section class="bismika-series-hub__group"><h2 class="bismika-series-hub__title no-toc">' . esc_html( $heading ) . '</h2><ul class="bismika-series-hub__grid" role="list">' . $cards . '</ul></section>';
		}
	}
	return $out . '</div>';
}

/** Styles and the filter script, on the pages that show an index. */
function bismika_series_assets() {
	wp_enqueue_style( 'bismika-series', BISMIKA_URI . '/assets/css/series.css', array(), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-series', BISMIKA_URI . '/assets/js/series.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}

add_shortcode( 'bismika_series', 'bismika_series_render' );
add_shortcode( 'bismika_series_hub', 'bismika_series_hub' );

/* Styles load in the head when the page carries an index. */
add_action( 'wp_enqueue_scripts', static function () {
	$post = is_singular() ? get_post() : null;
	if ( $post && ( has_shortcode( $post->post_content, 'bismika_series' ) || has_shortcode( $post->post_content, 'bismika_series_hub' ) ) ) {
		bismika_series_assets();
	}
} );

/* A new or changed article refreshes the indexes. */
add_action( 'save_post_post', static function () {
	update_option( 'bismika_series_rev', (string) time(), false );
} );

/*
 * 3.0.335: an article WordPress publishes on its date (a scheduled post, by
 * cron) can complete an index after Site Setup has run, as the last three
 * Charlie Kirk replies did on 12 Dec. The missing index page is made then.
 */
add_action( 'transition_post_status', static function ( $new, $old, $post ) {
	if ( 'publish' === $new && 'publish' !== $old && $post instanceof WP_Post && 'post' === $post->post_type && ! wp_next_scheduled( 'bismika_series_pages' ) ) {
		wp_schedule_single_event( time() + 60, 'bismika_series_pages' );
	}
}, 10, 3 );

/** Make the index pages that are complete and missing, under the hub. */
function bismika_series_make_pages() {
	$hub = get_page_by_path( 'responses' );
	if ( ! $hub || 'publish' !== $hub->post_status ) {
		return;
	}
	update_option( 'bismika_series_rev', (string) time(), false );
	foreach ( bismika_series_defs() as $key => $def ) {
		if ( get_page_by_path( 'responses/' . $key ) || count( bismika_series_posts( $key ) ) < ( $def['min'] ?? 3 ) ) {
			continue;
		}
		wp_insert_post( wp_slash( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_parent'  => $hub->ID,
			'post_title'   => $def['title'],
			'post_name'    => $key,
			'post_excerpt' => $def['intro'],
			'post_content' => "<!-- wp:shortcode -->\n[bismika_series key=\"" . $key . "\"]\n<!-- /wp:shortcode -->",
			'post_author'  => (int) $hub->post_author,
		) ) );
	}
}
add_action( 'bismika_series_pages', 'bismika_series_make_pages' );
