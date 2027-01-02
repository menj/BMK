<?php
/**
 * inc/site-setup/class-bismika-setup.php: the first-visit reorganisation.
 *
 * Steps, in order:
 *   seed              content from the theme's seed/ folder, only what the site lacks
 *   spam              casino and betting spam posts, and the page-speed records of their addresses, deleted
 *   absorbed          settings of add-ons the theme now replaces, then the add-ons off
 *   closing_marks     hand-placed tombstone images become the theme's closing mark
 *   links             broken images, old internal addresses and dead outside links repaired
 *   images            images to WebP and AVIF in subject folders; pictures of words become text
 *   start_here        starter tags, reader guides, old /for-muslims/ renamed
 *   pages             orphaned page templates reset, Sitemap page, privacy page
 *   menus             wp_navigation menus for the masthead and footer
 *   settings          threaded comments, site icon, Editor's Picks
 *   stored_templates  Site Editor copies of this theme's templates set to draft
 *   categories        empty "Featured" removed, three moves, descriptions
 *   tags              unused tags removed
 *   posts             one primary category each, featured images, old meta
 *
 * Every change goes through Bismika_Journal, so Undo puts it all back.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

class Bismika_Setup {

	const JOURNAL = 'bismika_setup_journal';
	const REPORT  = 'bismika_setup_report';
	const NAVS    = 'bismika_nav_refs';
	const QUEUE   = 'bismika_setup_image_queue';
	const FAILED  = 'bismika_setup_image_failed';

	/** @var Bismika_Journal */
	private static $journal;

	/** @var array[] */
	private static $report = array();

	const STEPS = array( 'permalinks', 'seed', 'spam', 'absorbed', 'closing_marks', 'start_here', 'pages', 'menus', 'settings', 'site_icon', 'stored_templates', 'categories', 'tags', 'tag_case', 'links', 'documents', 'images', 'image_dupes', 'captions', 'garbled', 'bylines', 'revisions', 'dates', 'videos', 'posts', 'optimise', 'abstracts', 'series', 'featured', 'alts', 'privacy', 'domains', 'glossary', 'slugs', 'own_addresses', 'articles', 'writers', 'contribute_form', 'contact_pages', 'bible_esv', 'footer_glossary', 'salutations', 'retitles', 'seo_titles', 'link_wording', 'note_dupes', 'photos', 'nav_links', 'category_base', 'yoast', 'staging', 'newspaper', 'html_sitemap', 'title_case', 'merges', 'redirects', 'withdrawn', 'documents_page', 'difficulty', 'ledes', 'article_fixes', 'article_categories', 'bible_links', 'image_sizes', 'schedule', 'source_names', 'modern_years', 'cache_rules', 'stream_source', 'long_paragraphs', 'article_images', 'reference_links', 'heading_cues', 'source_links', 'hadith_grades', 'faq_blocks', 'faq_new', 'notes_repair', 'series_faqs', 'note_marks', 'god_honorifics', 'faq_last', 'keyword_density', 'glossary_expand', 'glossary_fixes', 'article_tags', 'note_style', 'footnote_order', 'avif_prune' );

	/**
	 * Run every step, or only the steps named.
	 *
	 * @param string[]|null $only Steps to run; null runs all. A partial run
	 *                            adds its rows to the last report.
	 * @return array Report rows.
	 */
	public static function run( $only = null ) {
		self::$journal = new Bismika_Journal( (array) get_option( self::JOURNAL, array() ) );
		self::$report  = array();
		/*
		 * 3.0.260: each run reports only what it did. The last report moves to
		 * the history (newest first, 300 rows at most), shown folded away
		 * under it, instead of every run since the import piling up in one table.
		 */

		$steps = array_values( $only ? array_intersect( self::STEPS, $only ) : self::STEPS );
		$begun = time();
		if ( function_exists( 'wp_raise_memory_limit' ) ) {
			wp_raise_memory_limit( 'admin' );
		}
		/*
		 * 3.0.254: a run the host cut short (time limit, memory) resumes where
		 * it stopped instead of starting again, and a step that has been cut
		 * short twice is passed over with an error row, so the run always ends.
		 */
		$key    = md5( BISMIKA_SETUP_VERSION . '|' . implode( ',', $steps ) );
		$resume = (array) get_option( 'bismika_setup_resume', array() );
		$last = (array) get_option( self::REPORT, array() );
		if ( ! empty( $last['rows'] ) && ( ( $resume['key'] ?? '' ) !== $key || empty( $resume['report'] ) ) ) {
			$hist = (array) get_option( 'bismika_setup_history', array() );
			array_unshift( $hist, array( 'time' => (int) ( $last['time'] ?? 0 ), 'rows' => array_slice( (array) $last['rows'], 0, 300 ) ) );
			$rows = 0;
			foreach ( $hist as $k => $h ) {
				$rows += count( (array) $h['rows'] );
				if ( $rows > 300 && $k > 0 ) {
					$hist = array_slice( $hist, 0, $k );
					break;
				}
			}
			update_option( 'bismika_setup_history', $hist, false );
		}
		if ( ( $resume['key'] ?? '' ) !== $key ) {
			$resume = array( 'key' => $key, 'done' => array(), 'tries' => array() );
		} elseif ( ! empty( $resume['report'] ) ) {
			self::$report = (array) $resume['report'];
			$begun        = (int) ( $resume['start'] ?? $begun );
		}
		$resume['start'] = $begun;
		/* 3.0.259: a fresh record at once, so the screen never shows the last run's 100%. */
		update_option( 'bismika_setup_progress', array( 'v' => BISMIKA_SETUP_VERSION, 'i' => count( (array) $resume['done'] ), 'n' => count( $steps ), 'step' => '', 'steps' => array_map( 'bismika_setup_step_label', $steps ), 'sub' => 0, 'start' => $begun, 'rows' => count( self::$report ) ), false );
		/*
		 * 3.0.397: a run finished by cron has no signed-in user, so WordPress
		 * filtered the theme's own articles as if a stranger had written them.
		 */
		$kses = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
		if ( $kses ) {
			kses_remove_filters();
		}
		foreach ( $steps as $i => $step ) {
			if ( in_array( $step, (array) $resume['done'], true ) ) {
				continue;
			}
			$tries = (int) ( $resume['tries'][ $step ] ?? 0 );
			if ( $tries >= 2 ) {
				self::row( 'Error', $step, __( 'Stopped twice by the server before it finished; passed over. Run Site Setup again later to retry it.', 'bismika' ) );
				$resume['done'][] = $step;
				continue;
			}
			$resume['tries'][ $step ] = $tries + 1;
			$resume['report']         = self::$report;
			update_option( 'bismika_setup_resume', $resume, false );
			// 3.0.224: where the run stands, for the progress screen; 3.0.255: with the run's own step list.
			self::$sub = array();
			update_option( 'bismika_setup_progress', array( 'v' => BISMIKA_SETUP_VERSION, 'i' => $i, 'n' => count( $steps ), 'step' => $step, 'steps' => array_map( 'bismika_setup_step_label', $steps ), 'sub' => 0, 'start' => $begun, 'rows' => count( self::$report ) ), false );
			try {
				self::$step();
			} catch ( Throwable $e ) {
				self::row( 'Error', $step, $e->getMessage() );
			}
			$resume['done'][] = $step;
			$resume['report'] = self::$report;
			update_option( 'bismika_setup_resume', $resume, false );
			update_option( self::JOURNAL, self::$journal->entries(), false );
		}
		if ( $kses ) {
			kses_init_filters();
		}
		delete_option( 'bismika_setup_resume' );

		update_option( 'bismika_setup_progress', array( 'v' => BISMIKA_SETUP_VERSION, 'i' => count( $steps ), 'n' => count( $steps ), 'step' => '', 'start' => $begun, 'rows' => count( self::$report ) ), false );
		update_option( self::JOURNAL, self::$journal->entries(), false );
		update_option( self::REPORT, array( 'time' => time(), 'rows' => self::$report ), false );
		self::log_run();
		delete_transient( 'bismika_stats' );
		flush_rewrite_rules( false );
		return self::$report;
	}

	/** @var array Progress within the current step: items done, last write. */
	private static $sub = array();

	/**
	 * 3.0.255: one item of a long step done, out of $total. Writes the share
	 * done to the progress record at most every two seconds, so the screen
	 * moves during the long steps instead of standing still at one number.
	 */
	private static function sub( $total ) {
		$k = ( self::$sub['k'] ?? 0 ) + 1;
		self::$sub['k'] = $k;
		if ( $k < $total && time() - ( self::$sub['t'] ?? 0 ) < 2 ) {
			return;
		}
		self::$sub['t'] = time();
		$p = (array) get_option( 'bismika_setup_progress', array() );
		$p['sub'] = min( 1, $k / max( 1, (int) $total ) );
		update_option( 'bismika_setup_progress', $p, false );
	}

	/**
	 * 3.0.262: the site log, written by the site itself after every run
	 * (owner's rule): the date, the setup version, one short line per kind
	 * of change with its count, and any errors by name. Newest first, the
	 * last 100 runs. Shown and downloadable on Appearance, Site Setup.
	 */
	private static function log_run() {
		$groups = array();
		$errors = array();
		foreach ( self::$report as $r ) {
			if ( 'Error' === $r[0] ) {
				$errors[] = $r[1] . ': ' . $r[2];
				continue;
			}
			$k = $r[0] . ' / ' . $r[1];
			$groups[ $k ] = ( $groups[ $k ] ?? 0 ) + 1;
		}
		$lines = array();
		foreach ( $groups as $k => $n ) {
			$lines[] = $n > 1 ? sprintf( '%s (%d)', $k, $n ) : $k;
		}
		$log = (array) get_option( 'bismika_site_log', array() );
		array_unshift( $log, array( 'time' => time(), 'v' => BISMIKA_SETUP_VERSION, 'theme' => BISMIKA_VERSION, 'changes' => count( self::$report ) - count( $errors ), 'lines' => array_slice( $lines, 0, 12 ), 'more' => max( 0, count( $lines ) - 12 ), 'errors' => array_slice( $errors, 0, 10 ) ) );
		update_option( 'bismika_site_log', array_slice( $log, 0, 100 ), false );
	}

	/** The site log as Markdown, for the download. */
	public static function site_log_md() {
		$out = "# Site log\n\nWhat Site Setup did on " . home_url() . ", newest first.\n";
		foreach ( (array) get_option( 'bismika_site_log', array() ) as $e ) {
			$out .= sprintf( "\n## %s, Site Setup %s (theme %s)\n\n- %d changes\n", wp_date( 'j F Y H:i', (int) $e['time'] ), $e['v'], $e['theme'], (int) $e['changes'] );
			foreach ( (array) $e['lines'] as $l ) {
				$out .= '- ' . $l . "\n";
			}
			if ( ! empty( $e['more'] ) ) {
				$out .= sprintf( "- and %d more kinds of change\n", (int) $e['more'] );
			}
			foreach ( (array) $e['errors'] as $l ) {
				$out .= '- **Error:** ' . $l . "\n";
			}
		}
		return $out;
	}

	private static function row( $step, $item, $result ) {
		/* 3.0.261: brief rows (owner's rule): a long list keeps its first three items and a count. */
		$result = (string) $result;
		if ( strlen( $result ) > 160 && preg_match( '/^(.*?:\s*)?(.+)$/s', $result, $m ) ) {
			$items = preg_split( '/;\s+/', $m[2] );
			if ( count( $items ) > 3 ) {
				$result = $m[1] . implode( '; ', array_slice( $items, 0, 3 ) ) . sprintf( '; and %d more', count( $items ) - 3 );
			}
		}
		self::$report[] = array( $step, html_entity_decode( (string) $item, ENT_QUOTES, 'UTF-8' ), $result );
	}

	/* ---------------------------------------------------------------- */

	/**
	 * Casino and betting spam planted on the site in 2026: the posts (in any
	 * state, the trash included) and the page-speed records kept for their
	 * addresses. Deleted for good; Undo does not bring spam back. Articles
	 * before August 2026 are never touched, so the site's own writing on
	 * gambling in Islam stays.
	 */
	private static function spam() {
		global $wpdb;
		$re   = '/\\b(casino|casinos|kazino|betting|aams|slots?|jackpot|spins?|bonus(es)?|gambl\\w*|bookmakers?|vavada|roulette|poker|blackjack|bet365|rofus)\\b/i';
		$rows = $wpdb->get_results( "SELECT ID, post_type, post_title, post_name, post_date FROM {$wpdb->posts} WHERE post_type IN ('post','page','od_url_metrics') AND post_status <> 'inherit'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$posts = 0;
		$metrics = 0;
		foreach ( $rows as $r ) {
			$text = str_replace( '-', ' ', $r->post_title . ' ' . $r->post_name );
			if ( ! preg_match( $re, $text ) ) {
				continue;
			}
			if ( 'od_url_metrics' === $r->post_type ) {
				wp_delete_post( (int) $r->ID, true );
				$metrics++;
			} elseif ( $r->post_date >= '2026-08-01' ) {
				wp_delete_post( (int) $r->ID, true );
				$posts++;
			}
		}
		if ( $posts ) {
			self::row( 'Spam', 'Casino and betting posts', sprintf( '%d deleted for good', $posts ) );
		}
		if ( $metrics ) {
			self::row( 'Spam', 'Page-speed records of spam addresses', sprintf( '%d deleted', $metrics ) );
		}

		/*
		 * WordPress's own samples: the "Hello world!" post, the Sample Page and the
		 * comment from "A WordPress Commenter". A post or page goes only while it
		 * has never been edited, so one someone has written into stays.
		 */
		$samples = array();
		foreach ( array( 'post' => 'hello-world', 'page' => 'sample-page' ) as $type => $slug ) {
			$p = get_page_by_path( $slug, OBJECT, $type );
			if ( $p && $p->post_modified_gmt === $p->post_date_gmt && wp_delete_post( $p->ID, true ) ) {
				$samples[] = '"' . $p->post_title . '"';
			}
		}
		$ids = $wpdb->get_col( "SELECT comment_ID FROM {$wpdb->comments} WHERE comment_author_email = 'wapuu@wordpress.example' OR ( comment_author IN ('A WordPress Commenter','Mr WordPress') AND comment_author_url LIKE '%wordpress.org%' )" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$gone = 0;
		foreach ( $ids as $cid ) {
			$gone += wp_delete_comment( (int) $cid, true ) ? 1 : 0;
		}
		if ( $gone ) {
			$samples[] = _n( 'the sample comment', 'the sample comments', $gone, 'bismika' );
		}
		if ( $samples ) {
			self::row( 'Spam', 'WordPress samples', 'Deleted: ' . implode( ', ', $samples ) );
		}
	}

	/** Content from the seed folder: only what the site lacks. Not undone. */
	private static function seed() {
		if ( ! Bismika_Seed::available() ) {
			return;
		}
		$seed = new Bismika_Seed();
		if ( ! $seed->run() ) {
			self::row( 'Content', 'Seed', 'The seed files could not be read; nothing was imported' );
			return;
		}
		$labels = array(
			'articles'       => array( 'Articles', '%d articles added' ),
			'pages'          => array( 'Pages', '%d pages added' ),
			'restored'       => array( 'Pages', '%d pages that had lost their title and text have them back' ),
			'categories'     => array( 'Subjects', '%d categories added' ),
			'tags'           => array( 'Tags', '%d tags added' ),
			'images'         => array( 'Images', '%d image records added' ),
			'images_waiting' => array( 'Images', '%d image records wait for their files in the uploads folder' ),
			'comments'       => array( 'Comments', '%d comments added' ),
			'menus'          => array( 'Menus', '%d menus added' ),
		);
		$any = false;
		foreach ( $labels as $k => $l ) {
			if ( ! empty( $seed->counts[ $k ] ) ) {
				self::row( 'Content', $l[0], sprintf( $l[1], $seed->counts[ $k ] ) );
				$any = true;
			}
		}
		if ( ! $any ) {
			self::row( 'Content', 'Seed', 'The site already holds every item in the seed; nothing was added' );
		}
		self::row( 'Content', 'Seed folder', 'Removed after the import; the import does not run again' );
	}

	/**
	 * Articles that end with the old hand-placed tombstone image take the
	 * theme's closing mark instead, so every article closes the same way.
	 */
	private static function closing_marks() {
		global $wpdb;
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','draft','pending','private','future') AND post_content LIKE %s", '%' . $wpdb->esc_like( 'bismika-tombstone.' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$n   = 0;
		foreach ( $ids as $id ) {
			$post    = get_post( $id );
			$content = preg_replace( '/<img\b[^>]*bismika-tombstone\.[a-z]+[^>]*>/i', '[closing_mark]', $post->post_content );
			/* One mark per article: keep the last. */
			$count = substr_count( $content, '[closing_mark]' );
			if ( $count > 1 ) {
				$parts   = explode( '[closing_mark]', $content );
				$last    = array_pop( $parts );
				$content = implode( '', $parts ) . '[closing_mark]' . $last;
			}
			if ( $content !== $post->post_content ) {
				self::$journal->record_post( $id );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$n++;
			}
		}
		if ( $n ) {
			self::row( 'Closing mark', 'Hand-placed tombstone images', sprintf( '%d articles now end with the closing mark from Theme Options', $n ) );
		}
	}

	/** Broken images, internal links to old addresses, dead outside links. */
	private static function links() {
		global $wpdb;
		require_once __DIR__ . '/repairs.php';
		$ids   = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','draft','pending','private','future')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$stats = array();
		$posts = 0;
		foreach ( $ids as $id ) {
			$post    = get_post( $id );
			$content = bismika_repair_content( $post->post_content, $post, $stats );
			if ( $content !== $post->post_content ) {
				self::$journal->record_post( $id );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$posts++;
			}
		}
		$labels = array(
			'proxy'    => array( 'Broken images', 'images moved off the old Jetpack image proxy' ),
			'moved'    => array( 'Old addresses', 'links to old addresses now point straight at the article' ),
			'own'      => array( 'Site address', 'links and images to this site now use its current address' ),
			'archived' => array( 'Dead outside links', 'dead outside links now open the Internet Archive copy' ),
			'slip'     => array( 'Typing slips', 'outside links with typing slips corrected' ),
			'search'   => array( 'Old search links', 'Google Custom Search links now open the site search' ),
			'video'    => array( 'Old video players', 'Flash YouTube players replaced with the YouTube embed' ),
		);
		foreach ( $labels as $k => $label ) {
			if ( ! empty( $stats[ $k ] ) ) {
				self::row( 'Links and images', $label[0], sprintf( '%d %s', $stats[ $k ], $label[1] ) );
			}
		}
		if ( $posts ) {
			self::row( 'Links and images', 'Articles', sprintf( '%d articles repaired', $posts ) );
		}
	}

	/**
	 * 3.0.1: the site's images, renamed and converted, in their subject
	 * folders; pictures of Arabic, Hebrew and Greek become text. Files are
	 * copied from the theme; library records and articles go through the
	 * journal, so Undo puts the old names back (the new files stay).
	 */
	/**
	 * Revised articles (3.0.1). Each file in inc/data/revisions/ is a batch,
	 * applied once (option bismika_revisions_applied). A revision lands only
	 * on an article still as the export left it: its post_modified_gmt must
	 * match the record's base_modified_gmt. The theme's own steps write
	 * without touching that column, so a later edit by a person shows, and
	 * that article is left alone and named in the report. Columns, meta,
	 * terms and new images are journaled; Undo puts the article back as it was.
	 */
	/**
	 * 3.0.1: the Videos section. The Multimedia articles that still play
	 * become videos (same ID and text, address /videos/{slug}/, the old one
	 * redirects). Every other YouTube video inside an article gets a draft
	 * video of its own, linked to the article, for an editor to title,
	 * summarise and publish. A Videos link joins the masthead and footer
	 * menus made by an earlier run.
	 */
	private static function videos() {
		if ( ! function_exists( 'bismika_videos_on' ) || ! bismika_videos_on() ) {
			return;
		}
		if ( ! post_type_exists( BISMIKA_VIDEO ) ) {
			bismika_videos_register();
		}
		global $wpdb;
		$mm    = get_term_by( 'slug', 'multimedia', 'category' );
		$moved = 0;
		$kept  = array();
		$left  = array();
		if ( $mm ) {
			$ids = get_objects_in_term( (int) $mm->term_id, 'category' );
			foreach ( array_map( 'intval', (array) $ids ) as $id ) {
				$p = get_post( $id );
				if ( ! $p || 'post' !== $p->post_type || 'publish' !== $p->post_status ) {
					continue;
				}
				if ( ! bismika_video_parse( bismika_video_first_in( $p->post_content ) ) ) {
					if ( false === stripos( $p->post_content, 'Google Video' ) ) {
						$left[] = $p->post_title;
						continue;
					}
					// Its videos were on Google Video, closed in 2012: nothing is left to show.
					self::$journal->record_post( $id );
					self::$journal->record_option( 'bismika_videos_gone' );
					$gone   = (array) get_option( 'bismika_videos_gone', array() );
					$gone[] = $p->post_name;
					update_option( 'bismika_videos_gone', array_values( array_unique( $gone ) ), false );
					wp_trash_post( $id );
					$kept[] = $p->post_title;
					continue;
				}
				self::$journal->record_post_raw( $id, array( 'post_type' ) );
				self::$journal->record_post_terms( $id, array( 'category' ) );
				foreach ( array( '_bismika_video_url', '_bismika_video', '_bismika_video_error', '_thumbnail_id' ) as $k ) {
					self::$journal->record_meta( $id, $k );
				}
				$wpdb->update( $wpdb->posts, array( 'post_type' => BISMIKA_VIDEO ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$cats = array_diff( wp_get_object_terms( $id, 'category', array( 'fields' => 'ids' ) ), array( (int) $mm->term_id ) );
				if ( $cats ) {
					wp_set_object_terms( $id, array_map( 'intval', $cats ), 'category' );
				}
				$had = (int) get_post_thumbnail_id( $id );
				bismika_video_refresh( $id, '' );
				$now = (int) get_post_thumbnail_id( $id );
				if ( $now && $now !== $had ) {
					self::$journal->created_post( $now );
				}
				$moved++;
			}
		}
		self::row( 'Videos', __( 'Multimedia articles', 'bismika' ), sprintf( '%d moved to Videos; their old addresses redirect', $moved ) );
		if ( $kept ) {
			self::row( 'Videos', __( 'Multimedia articles whose videos were on Google Video', 'bismika' ), implode( '; ', $kept ) . ': moved to the bin, address redirects to Videos' );
		}
		if ( $left ) {
			self::row( 'Videos', __( 'Multimedia articles with no video the theme can play', 'bismika' ), implode( '; ', $left ) . ': left as articles' );
		}

		/* Drafts for the videos inside other articles, once each. */
		$have = array();
		foreach ( get_posts( array( 'post_type' => BISMIKA_VIDEO, 'post_status' => 'any', 'numberposts' => -1 ) ) as $v ) {
			$s = bismika_video_source( $v );
			if ( $s && $s['id'] ) {
				$have[ $s['id'] ] = true;
			}
		}
		$made = 0;
		$rows = $wpdb->get_results( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND ( post_content LIKE '%youtube.com%' OR post_content LIKE '%youtu.be%' )" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( (array) $rows as $r ) {
			$art = get_post( (int) $r->ID );
			if ( ! preg_match_all( '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#"\s]*&)?v=|embed/|v/|shorts/)|youtu\.be/)([\w-]{11})~i', $art->post_content, $m ) ) {
				continue;
			}
			$vids = array_values( array_unique( $m[1] ) );
			foreach ( $vids as $n => $vid ) {
				if ( isset( $have[ $vid ] ) ) {
					continue;
				}
				$title = count( $vids ) > 1 ? sprintf( '%1$s (part %2$d)', $art->post_title, $n + 1 ) : $art->post_title;
				$new   = wp_insert_post( wp_slash( array(
					'post_type'    => BISMIKA_VIDEO,
					'post_status'  => 'draft',
					'post_title'   => $title,
					'post_excerpt' => '',
					'post_content' => '',
					'post_author'  => (int) $art->post_author,
					'post_date'     => $art->post_date,
					'post_date_gmt' => $art->post_date_gmt,
				) ), true );
				if ( is_wp_error( $new ) ) {
					continue;
				}
				self::$journal->created_post( $new );
				update_post_meta( $new, '_bismika_video_article', (int) $art->ID );
				wp_set_object_terms( $new, wp_get_object_terms( $art->ID, 'category', array( 'fields' => 'ids' ) ), 'category' );
				$src = bismika_video_refresh( $new, 'https://www.youtube.com/watch?v=' . $vid );
				if ( $src && ! empty( $src['host_title'] ) ) {
					wp_update_post( wp_slash( array( 'ID' => $new, 'post_title' => $src['host_title'] ) ) );
				}
				$thumb = (int) get_post_thumbnail_id( $new );
				if ( $thumb ) {
					self::$journal->created_post( $thumb );
				}
				$have[ $vid ] = true;
				$made++;
			}
		}
		self::row( 'Videos', __( 'Videos inside articles', 'bismika' ), sprintf( '%d drafts made in Videos, each linked to its article; give each a summary and publish', $made ) );

		/* Menus from an earlier run gain the Videos link. */
		foreach ( array( 'sections' ) as $slot ) {
			$ref = function_exists( 'bismika_nav_ref' ) ? bismika_nav_ref( $slot ) : 0;
			if ( ! $ref ) {
				continue;
			}
			$nav = get_post( $ref );
			if ( false !== strpos( $nav->post_content, 'bismika-nav-videos' ) ) {
				continue;
			}
			$link = bismika_nav_markup( array( array( __( 'Videos', 'bismika' ), 'videos', '' ) ) );
			if ( '' !== $link ) {
				self::$journal->record_post( $ref );
				wp_update_post( wp_slash( array( 'ID' => $ref, 'post_content' => $nav->post_content . $link ) ) );
				self::row( 'Videos', __( 'Footer subjects', 'bismika' ), 'Videos link added' );
			}
		}
		flush_rewrite_rules( false );
	}

	/** @var string[]|null Slugs a forced run applies whatever the live text holds; null on an ordinary run. */
	private static $force = null;

	/** Articles the last run left alone because of the edited-after-export checks: slug => title. */
	const WAITING = 'bismika_revisions_waiting';

	/**
	 * 3.0.55: apply the newest revised text for each article the last run left
	 * alone, without the edited-after-the-export checks. WordPress keeps the
	 * text it replaces as a revision.
	 *
	 * @return int Articles revised.
	 */
	public static function force_revisions() {
		$waiting = (array) get_option( self::WAITING, array() );
		if ( ! $waiting ) {
			return 0;
		}
		self::$force = array_map( 'strval', array_keys( $waiting ) );
		self::run( array( 'revisions', 'salutations' ) );
		self::$force = null;
		return max( 0, count( $waiting ) - count( (array) get_option( self::WAITING, array() ) ) );
	}

	private static function revisions() {
		global $wpdb;
		$dir   = BISMIKA_DIR . '/inc/data/revisions';
		$files = is_dir( $dir ) ? glob( $dir . '/*.json' ) : array();
		if ( ! $files ) {
			return;
		}
		sort( $files );
		$applied = (array) get_option( 'bismika_revisions_applied', array() );
		self::$journal->record_option( 'bismika_revisions_applied' );
		self::$journal->record_option( self::WAITING );
		$waiting = (array) get_option( self::WAITING, array() );
		/* A forced run takes the newest record for each slug only. */
		$latest = array();
		if ( null !== self::$force ) {
			foreach ( $files as $f ) {
				$d = json_decode( (string) file_get_contents( $f ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
				foreach ( (array) ( $d['posts'] ?? array() ) as $rec ) {
					$latest[ (string) $rec['slug'] ] = basename( $f, '.json' );
				}
			}
		}
		$base_url = trailingslashit( wp_get_upload_dir()['baseurl'] );
		$base_dir = trailingslashit( wp_get_upload_dir()['basedir'] );

		foreach ( $files as $file ) {
			$batch = basename( $file, '.json' );
			if ( null === self::$force && in_array( $batch, $applied, true ) ) {
				continue;
			}
			$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( ! is_array( $data ) || empty( $data['posts'] ) ) {
				continue;
			}
			$done    = 0;
			$kept    = array();
			$missing = array();
			foreach ( $data['posts'] as $r ) {
				if ( null !== self::$force ) {
					if ( ! in_array( (string) $r['slug'], self::$force, true ) || ( $latest[ (string) $r['slug'] ] ?? '' ) !== $batch ) {
						continue;
					}
					unset( $r['only_if_status'], $r['skip_if_contains'], $r['base_contains'], $r['base_modified_gmt'] );
					$r['keep_title'] = true;
				}
				$post = get_post( (int) $r['id'] );
				if ( ! $post || $post->post_name !== $r['slug'] ) {
					$post = bismika_post_by_slug( (string) $r['slug'] );
				}
				if ( ! $post ) {
					$missing[] = $r['title'];
					continue;
				}
				if ( ! empty( $r['only_if_status'] ) ) {
					/* 3.0.2: applied while the article is still in this state (a draft); WordPress keeps the draft's text as a revision. */
					if ( $post->post_status !== $r['only_if_status'] ) {
						$kept[] = get_the_title( $post );
						continue;
					}
				} elseif ( ! empty( $r['skip_if_contains'] ) ) {
					/* 3.0.52: applied unless the live text already holds this phrase from the new version. */
					if ( false !== strpos( $post->post_content, (string) $r['skip_if_contains'] ) ) {
						$kept[] = get_the_title( $post );
						continue;
					}
				} elseif ( ! empty( $r['base_contains'] ) ) {
					/* 3.0.49: applied while the live text still holds this phrase (the earlier version), whatever its modified time. */
					if ( false === strpos( str_replace( array( "\xC2\xAD", '&shy;' ), '', $post->post_content ), (string) $r['base_contains'] ) ) {
						$kept[]                      = get_the_title( $post );
						$waiting[ $post->post_name ] = get_the_title( $post );
						continue;
					}
				} elseif ( ! empty( $r['base_modified_gmt'] ) && $post->post_modified_gmt !== $r['base_modified_gmt'] ) {
					$kept[]                      = get_the_title( $post );
					$waiting[ $post->post_name ] = get_the_title( $post );
					continue;
				}

				// Images first, so the content can name them.
				$map = array();
				foreach ( (array) ( $r['media'] ?? array() ) as $m ) {
					$path = $base_dir . $m['file'];
					/* 3.0.2: a picture not yet in uploads is copied from the theme's media/ folder. */
					foreach ( array( $m['file'], preg_replace( '/\.webp$/', '.avif', $m['file'] ) ) as $rel ) {
						if ( ! file_exists( $base_dir . $rel ) && file_exists( BISMIKA_DIR . '/media/' . $rel ) ) {
							wp_mkdir_p( dirname( $base_dir . $rel ) );
							@copy( BISMIKA_DIR . '/media/' . $rel, $base_dir . $rel ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
						}
					}
					if ( ! file_exists( $path ) ) {
						continue;
					}
					$have = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value = %s LIMIT 1", $m['file'] ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					if ( $have ) {
						$map[ (int) $m['id'] ] = $have;
						continue;
					}
					$size = wp_getimagesize( $path );
					$id   = wp_insert_attachment( wp_slash( array(
						'post_title'     => $m['title'],
						'post_name'      => $m['slug'],
						'post_excerpt'   => $m['caption'] ?? '',
						'post_mime_type' => 'image/webp',
						'post_status'    => 'inherit',
						'guid'           => $base_url . $m['file'],
					) ), false, $post->ID, true );
					if ( is_wp_error( $id ) || ! $id ) {
						continue;
					}
					self::$journal->created_post( $id );
					update_post_meta( $id, '_wp_attached_file', $m['file'] );
					update_post_meta( $id, '_wp_attachment_metadata', array(
						'width'  => $size ? (int) $size[0] : 0,
						'height' => $size ? (int) $size[1] : 0,
						'file'   => $m['file'],
						'sizes'  => array(),
					) );
					update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( (string) $m['alt'] ) );
					foreach ( (array) ( $m['meta'] ?? array() ) as $key => $value ) {
						if ( 0 === strpos( (string) $key, '_bismika_' ) && is_scalar( $value ) ) {
							update_post_meta( $id, $key, wp_slash( (string) $value ) );
						}
					}
					$map[ (int) $m['id'] ] = (int) $id;
					if ( class_exists( 'Bismika_Images' ) ) {
						$queue        = (array) get_option( Bismika_Images::QUEUE, array() );
						$queue[ $id ] = $id;
						update_option( Bismika_Images::QUEUE, $queue, false );
						if ( ! wp_next_scheduled( Bismika_Images::HOOK ) ) {
							wp_schedule_event( time() + 30, 'bismika_minute', Bismika_Images::HOOK );
						}
					}
				}
				$content = preg_replace_callback(
					'~(wp-image-|"id":)(\d{7,})\b~',
					static function ( $m ) use ( $map ) {
						return isset( $map[ (int) $m[2] ] ) ? $m[1] . $map[ (int) $m[2] ] : $m[0];
					},
					(string) $r['content']
				);
				$content = str_replace( array( 'src="/wp-content/uploads/', 'href="/wp-content/uploads/' ), array( 'src="' . $base_url, 'href="' . $base_url ), $content );
				/* 3.0.40: a picture named as it was before step images renamed it points at the new file. */
				if ( class_exists( 'Bismika_Images' ) ) {
					$img_stats = array();
					$content   = Bismika_Images::rewrite( $content, array(), $img_stats );
				}

				// The columns as they were, then the new ones.
				self::$journal->record_post_raw( $post->ID, array( 'post_title', 'post_content', 'post_excerpt', 'post_status', 'post_date', 'post_date_gmt', 'post_modified', 'post_modified_gmt' ) );
				/* 3.0.2: what was there stays in the article's revisions, so no draft text is lost. */
				if ( wp_revisions_enabled( $post ) ) {
					wp_save_post_revision( $post->ID );
				}
				$args = array(
					'ID'           => $post->ID,
					'post_title'   => ! empty( $r['keep_title'] ) ? $post->post_title : $r['title'], /* 3.0.57: keep_title leaves the title as the site has it. */
					'post_content' => $content,
					'post_excerpt' => $r['excerpt'],
				);
				if ( isset( $r['release'] ) && is_array( $r['release'] ) && class_exists( 'Bismika_Seed' ) ) {
					$args = array_merge( $args, Bismika_Seed::release_dates( $r['release'] ) );
				} elseif ( ! empty( $r['status'] ) ) {
					$args['post_status'] = $r['status'];
				}
				/* An article that existed before keeps the date it was written; WordPress would date a published draft today. */
				if ( ! empty( $r['date'] ) && empty( $r['release'] ) ) {
					$args['post_date']     = $r['date'];
					$args['post_date_gmt'] = ! empty( $r['date_gmt'] ) ? $r['date_gmt'] : get_gmt_from_date( $r['date'] );
				}
				$saved = wp_update_post( wp_slash( $args ), true, false );
				if ( is_wp_error( $saved ) ) {
					$missing[] = $r['title'];
					continue;
				}

				foreach ( (array) ( $r['meta'] ?? array() ) as $key => $value ) {
					/* A featured image already on the site, named by its slug. */
					if ( '_bismika_thumb_slug' === $key ) {
						$att = get_posts( array( 'post_type' => 'attachment', 'name' => sanitize_title( (string) $value ), 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids' ) );
						if ( $att ) {
							self::$journal->record_meta( $post->ID, '_thumbnail_id' );
							update_post_meta( $post->ID, '_thumbnail_id', (int) $att[0] );
						}
						continue;
					}
					self::$journal->record_meta( $post->ID, $key );
					if ( '_thumbnail_id' === $key ) {
						$value = $map[ (int) $value ] ?? (int) $value;
					}
					update_post_meta( $post->ID, $key, wp_slash( $value ) );
				}

				if ( ! empty( $r['terms'] ) ) {
					self::$journal->record_post_terms( $post->ID, array_keys( $r['terms'] ) );
					foreach ( $r['terms'] as $tax => $names ) {
						$ids = array();
						foreach ( (array) $names as $name ) {
							$term = 'category' === $tax ? get_term_by( 'slug', $name, $tax ) : get_term_by( 'name', $name, $tax );
							if ( ! $term && 'post_tag' === $tax ) {
								$made = wp_insert_term( $name, $tax );
								if ( ! is_wp_error( $made ) ) {
									self::$journal->created_term( (int) $made['term_id'], $tax );
									$term = get_term( (int) $made['term_id'], $tax );
								}
							}
							if ( $term && ! is_wp_error( $term ) ) {
								$ids[] = (int) $term->term_id;
							}
						}
						if ( $ids ) {
							wp_set_object_terms( $post->ID, $ids, $tax );
							/* The first category listed is the article's main subject (Rank Math's primary category, used for the pill and the breadcrumb). */
							if ( 'category' === $tax ) {
								self::$journal->record_meta( $post->ID, 'rank_math_primary_category' );
								update_post_meta( $post->ID, 'rank_math_primary_category', $ids[0] );
							}
						}
					}
				}
				unset( $waiting[ $post->post_name ] );
				$done++;
			}

			if ( null === self::$force ) {
				$applied[] = $batch;
			}
			$label = ( $data['label'] ?? $batch ) . ( null !== self::$force ? ' (forced)' : '' );
			if ( $done ) {
				self::row( 'Revisions', $label, sprintf( _n( '%d article revised and set to appear as planned', '%d articles revised and set to appear as planned', $done, 'bismika' ), $done ) );
			}
			if ( $kept ) {
				self::row( 'Revisions', $label, sprintf( 'Left alone because they were edited after the export: %s', implode( '; ', $kept ) ) );
			}
			if ( $missing ) {
				self::row( 'Revisions', $label, sprintf( 'Not found or not saved: %s', implode( '; ', $missing ) ) );
			}
		}
		update_option( 'bismika_revisions_applied', array_values( array_unique( $applied ) ), false );
		update_option( self::WAITING, $waiting, false );
	}

	/**
	 * Rank Math batches from inc/data/optimise/: the focus keyword, SEO title
	 * and description an article is judged by, its paragraphs over 120 words
	 * divided at a sentence end, and a "Further reading" list at the end.
	 * No word of the article changes. An article edited since the export is
	 * left alone, and each batch runs once.
	 */
	private static function optimise() {
		$dir   = BISMIKA_DIR . '/inc/data/optimise';
		$files = is_dir( $dir ) ? glob( $dir . '/*.json' ) : array();
		if ( ! $files ) {
			return;
		}
		require_once __DIR__ . '/optimise.php';
		sort( $files );
		$applied = (array) get_option( 'bismika_optimise_applied', array() );
		self::$journal->record_option( 'bismika_optimise_applied' );
		global $wpdb;

		foreach ( $files as $file ) {
			$batch = basename( $file, '.json' );
			if ( in_array( $batch, $applied, true ) ) {
				continue;
			}
			$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( ! is_array( $data ) || empty( $data['posts'] ) ) {
				continue;
			}
			$done    = 0;
			$split   = 0;
			$lists   = 0;
			$kept    = array();
			$missing = array();
			foreach ( $data['posts'] as $r ) {
				$post = get_post( (int) $r['id'] );
				if ( ! $post || $post->post_name !== $r['slug'] ) {
					$post = bismika_post_by_slug( (string) $r['slug'], defined( 'BISMIKA_VIDEO' ) ? array( 'post', BISMIKA_VIDEO ) : 'post' );
				}
				if ( ! $post ) {
					$missing[] = $r['title'];
					continue;
				}
				if ( ! empty( $r['base_modified_gmt'] ) && $post->post_modified_gmt !== $r['base_modified_gmt'] ) {
					$kept[] = get_the_title( $post );
					continue;
				}

				$n       = 0;
				$content = bismika_opt_split_paragraphs( $post->post_content, $n );
				$split  += $n;
				if ( ! bismika_opt_has_further( $content ) ) {
					$links = array();
					foreach ( (array) ( $r['links'] ?? array() ) as $id ) {
						$q = get_post( (int) $id );
						if ( $q && 'publish' === $q->post_status && $q->ID !== $post->ID ) {
							$links[] = array( get_permalink( $q ), html_entity_decode( $q->post_title, ENT_QUOTES, 'UTF-8' ) );
						}
					}
					$more = bismika_opt_further_html( (string) $r['heading'], $links, (array) ( $r['external'] ?? array() ), has_blocks( $content ) );
					if ( '' !== $more ) {
						$content = rtrim( $content ) . $more;
						$lists++;
					}
				}
				if ( $content !== $post->post_content ) {
					/* Written and restored straight in the table, so the article keeps its "updated" date both ways. */
					self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
					$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( $post->ID );
				}
				foreach ( (array) ( $r['meta'] ?? array() ) as $key => $value ) {
					if ( 0 !== strpos( (string) $key, 'rank_math_' ) ) {
						continue;
					}
					self::$journal->record_meta( $post->ID, $key );
					update_post_meta( $post->ID, $key, wp_slash( (string) $value ) );
				}
				$done++;
			}

			$applied[] = $batch;
			$label     = $data['label'] ?? $batch;
			if ( $done ) {
				self::row( 'Rank Math', $label, sprintf( '%1$d articles set; %2$d long paragraphs divided; %3$d Further reading lists added', $done, $split, $lists ) );
			}
			if ( $kept ) {
				self::row( 'Rank Math', $label, sprintf( 'Left alone because they were edited after the export: %s', implode( '; ', $kept ) ) );
			}
			if ( $missing ) {
				self::row( 'Rank Math', $label, sprintf( 'Not found: %s', implode( '; ', $missing ) ) );
			}
		}
		update_option( 'bismika_optimise_applied', array_values( array_unique( $applied ) ), false );
	}

	/**
	 * Permalinks first: on a new install they are plain, and every menu link,
	 * list and redirect built after would carry ?cat= and ?page_id= addresses.
	 * Only a site on plain permalinks is changed, to /%postname%/.
	 */
	private static function permalinks() {
		if ( '' !== (string) get_option( 'permalink_structure' ) ) {
			return;
		}
		self::$journal->record_option( 'permalink_structure' );
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		flush_rewrite_rules( false );
		self::row( 'Settings', 'Permalinks', 'Plain addresses changed to /article-name/' );
	}

	/**
	 * Menus, templates and patterns saved while permalinks were plain keep
	 * links such as ?cat=9; each becomes the item's permalink. The theme also
	 * rewrites them as pages render (inc/links.php), so this keeps the editor
	 * showing the same addresses as the site.
	 */
	private static function nav_links() {
		if ( '' === (string) get_option( 'permalink_structure' ) || ! function_exists( 'bismika_pretty_links' ) ) {
			return;
		}
		global $wpdb;
		$fixed = array();
		$rows  = $wpdb->get_results( "SELECT ID, post_title, post_type, post_content FROM {$wpdb->posts} WHERE post_type IN ('wp_navigation','wp_template','wp_template_part','wp_block') AND post_status <> 'trash'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $rows as $r ) {
			$new = bismika_pretty_links( $r->post_content );
			if ( $new === $r->post_content ) {
				continue;
			}
			self::$journal->record_post_raw( (int) $r->ID, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $r->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( (int) $r->ID );
			$fixed[] = '' !== $r->post_title ? $r->post_title : $r->post_type . ' ' . $r->ID;
		}
		if ( $fixed ) {
			self::row( 'Menus', 'Links on plain addresses', 'Now on permalinks: ' . implode( '; ', $fixed ) );
		}
	}

	/**
	 * 3.0.23: subject pages without the /category/ base. Rank Math's "Strip
	 * Category Base" stays on; menus, templates, template parts and patterns
	 * that still link to /category/… are rewritten to the stripped address
	 * (inc/links.php does the same as pages render); and the redirects step
	 * that follows drops the old rule that sent /christianity/ back to
	 * /category/christianity/, which made every subject page a loop.
	 * Journaled.
	 */
	private static function category_base() {
		if ( class_exists( '\RankMath\Helper' ) ) {
			$opts = get_option( 'rank-math-options-general', array() );
			$opts = is_array( $opts ) ? $opts : array();
			if ( 'on' !== ( $opts['strip_category_base'] ?? '' ) ) {
				self::$journal->record_option( 'rank-math-options-general' );
				$opts['strip_category_base'] = 'on';
				update_option( 'rank-math-options-general', $opts );
				self::row( 'Rank Math', __( 'Strip Category Base', 'bismika' ), 'Switched on: subject pages at /christianity/ rather than /category/christianity/' );
			}
		}
		if ( ! function_exists( 'bismika_category_base_links' ) || ! bismika_category_base_stripped() ) {
			self::row( 'Settings', __( 'Category base', 'bismika' ), 'Not stripped (Rank Math is off): subject pages stay under /category/' );
			return;
		}
		global $wpdb;
		$fixed = array();
		$rows  = $wpdb->get_results( "SELECT ID, post_title, post_type, post_content FROM {$wpdb->posts} WHERE post_type IN ('wp_navigation','wp_template','wp_template_part','wp_block') AND post_status <> 'trash'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $rows as $r ) {
			$new = bismika_category_base_links( $r->post_content );
			if ( $new === $r->post_content ) {
				continue;
			}
			self::$journal->record_post_raw( (int) $r->ID, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $r->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( (int) $r->ID );
			$fixed[] = '' !== $r->post_title ? $r->post_title : $r->post_type . ' ' . $r->ID;
		}
		/* Classic menu items with a typed address. */
		$items = $wpdb->get_results( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_menu_item_url' AND meta_value LIKE '%/category/%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $items as $i ) {
			$new = bismika_category_base_links( 'href="' . $i->meta_value . '"' );
			$new = substr( $new, 6, -1 );
			if ( $new !== $i->meta_value ) {
				self::$journal->record_meta( (int) $i->post_id, '_menu_item_url' );
				update_post_meta( (int) $i->post_id, '_menu_item_url', $new );
				$fixed[] = 'menu item ' . $i->post_id;
			}
		}
		delete_transient( 'bismika_redirect_rules' );
		self::row( 'Menus', __( 'Subject links', 'bismika' ), $fixed ? 'Without /category/: ' . implode( '; ', $fixed ) : 'Already without /category/' );
	}

	/**
	 * Yoast SEO out, for good: Rank Math is the site's only SEO plugin.
	 * First what Rank Math lacks is carried over: each article's SEO title,
	 * description, focus keyword and main category, the subjects' titles and
	 * descriptions, and Yoast Premium's redirects (kept for the "redirects"
	 * step). Then Yoast is switched off and its tables, options, metadata
	 * and scheduled jobs are deleted. Undo restores what was carried over to
	 * Rank Math, not Yoast.
	 */
	private static function yoast() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		$off = array();
		foreach ( array( 'wordpress-seo/wp-seo.php', 'wordpress-seo-premium/wp-seo-premium.php' ) as $file ) {
			if ( is_plugin_active( $file ) ) {
				deactivate_plugins( $file, true );
				$off[] = $file;
			}
		}
		$tables = $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $wpdb->prefix . 'yoast_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$opts   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE 'wpseo%' OR option_name LIKE 'yoast%' OR option_name LIKE '\_transient\_%wpseo%' OR option_name LIKE '\_transient\_%yoast%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$metas  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key LIKE '\_yoast\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( ! $off && ! $tables && ! $opts && ! $metas ) {
			return;
		}
		$vars = static function ( $text ) {
			$text = strtr( (string) $text, array( '%%title%%' => '%title%', '%%sitename%%' => '%sitename%', '%%sep%%' => '%sep%', '%%excerpt%%' => '%excerpt%', '%%primary_category%%' => '%category%', '%%category%%' => '%category%', '%%page%%' => '%page%', '%%term_title%%' => '%term%', '%%sitedesc%%' => '%sitedesc%' ) );
			return trim( preg_replace( '/\s{2,}/', ' ', preg_replace( '/%%[a-z0-9_]+%%/i', '', $text ) ) );
		};

		/* 1. Redirects. */
		$moved = 0;
		$keep  = (array) get_option( 'bismika_yoast_redirects', array() );
		foreach ( (array) get_option( 'wpseo-premium-redirects-base', array() ) as $r ) {
			if ( empty( $r['origin'] ) ) {
				continue;
			}
			$code = (int) ( $r['type'] ?? 301 );
			$to   = (string) ( $r['url'] ?? '' );
			if ( '' !== $to && ! preg_match( '#^https?://#i', $to ) ) {
				$seg  = basename( trim( $to, '/' ) );
				$post = '' !== $seg ? get_page_by_path( $seg, OBJECT, array( 'post', 'page', 'bismika_video' ) ) : null;
				$to   = ( $post && 'publish' === $post->post_status ) ? bismika_redirect_path( get_permalink( $post ) ) : '/' . trim( $to, '/' ) . '/';
			}
			$from          = trim( (string) $r['origin'], '/' );
			$keep[ $from ] = array( 'from' => $from, 'to' => $to, 'code' => $code ? $code : 301, 'regex' => 'regex' === ( $r['format'] ?? '' ) );
			$moved++;
		}
		if ( $moved ) {
			self::$journal->record_option( 'bismika_yoast_redirects' );
			update_option( 'bismika_yoast_redirects', $keep, false );
		}

		/* 2. Article and subject settings Rank Math does not have. */
		$carried = 0;
		$map     = array( '_yoast_wpseo_title' => 'rank_math_title', '_yoast_wpseo_metadesc' => 'rank_math_description', '_yoast_wpseo_focuskw' => 'rank_math_focus_keyword', '_yoast_wpseo_primary_category' => 'rank_math_primary_category' );
		$rows    = $wpdb->get_results( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key IN ('" . implode( "','", array_keys( $map ) ) . "') AND meta_value <> ''" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		foreach ( $rows as $r ) {
			$key = $map[ $r->meta_key ];
			if ( '' !== (string) get_post_meta( (int) $r->post_id, $key, true ) ) {
				continue;
			}
			$value = 'rank_math_primary_category' === $key ? (int) $r->meta_value : $vars( $r->meta_value );
			if ( '' === (string) $value || 0 === $value ) {
				continue;
			}
			self::$journal->record_meta( (int) $r->post_id, $key );
			update_post_meta( (int) $r->post_id, $key, wp_slash( $value ) );
			$carried++;
		}
		foreach ( (array) get_option( 'wpseo_taxonomy_meta', array() ) as $tax => $terms ) {
			foreach ( (array) $terms as $term_id => $m ) {
				if ( ! get_term( (int) $term_id, (string) $tax ) ) {
					continue;
				}
				foreach ( array( 'wpseo_title' => 'rank_math_title', 'wpseo_desc' => 'rank_math_description', 'wpseo_focuskw' => 'rank_math_focus_keyword' ) as $from => $key ) {
					$value = isset( $m[ $from ] ) ? $vars( $m[ $from ] ) : '';
					if ( '' !== $value && '' === (string) get_term_meta( (int) $term_id, $key, true ) ) {
						update_term_meta( (int) $term_id, $key, wp_slash( $value ) );
						$carried++;
					}
				}
			}
		}

		/* 3. Yoast's own data, deleted for good. */
		// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- table names come from SHOW TABLES under the site prefix.
		foreach ( $tables as $t ) {
			if ( 0 === strpos( $t, $wpdb->prefix . 'yoast_' ) && preg_match( '/^[A-Za-z0-9_]+$/', $t ) ) {
				$wpdb->query( "DROP TABLE IF EXISTS `{$t}`" );
			}
		}
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE 'wpseo%' OR option_name LIKE 'yoast%' OR option_name LIKE '\_transient\_%wpseo%' OR option_name LIKE '\_transient\_%yoast%' OR option_name LIKE '\_site\_transient\_%wpseo%'" );
		$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '\_yoast\_%'" );
		$wpdb->query( "DELETE FROM {$wpdb->termmeta} WHERE meta_key LIKE '\_yoast\_%' OR meta_key LIKE 'wpseo%'" );
		$wpdb->query( "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE '\_yoast\_%' OR meta_key LIKE 'wpseo%' OR meta_key LIKE '%yoast\_%'" );
		// phpcs:enable
		$crons = _get_cron_array();
		foreach ( (array) $crons as $time => $hooks ) {
			foreach ( array_keys( (array) $hooks ) as $hook ) {
				if ( preg_match( '/^(wpseo|yoast)/i', (string) $hook ) ) {
					wp_clear_scheduled_hook( $hook );
				}
			}
		}
		wp_cache_flush();

		$done = array();
		if ( $off ) {
			$done[] = 'Yoast switched off';
		}
		if ( $carried ) {
			$done[] = sprintf( '%d settings carried over to Rank Math', $carried );
		}
		if ( $moved ) {
			$done[] = sprintf( '%d redirects kept for Rank Math', $moved );
		}
		$done[] = sprintf( 'deleted for good: %d tables, %d options, %d article settings', count( $tables ), $opts, $metas );
		self::row( 'Rank Math', 'Yoast SEO removed', implode( '; ', $done ) );
	}

	/** The theme's redirects, written into Rank Math's Redirections (inc/redirects.php). */
	/**
	 * 3.0.336: an article merged into another (inc/data/merges.json). The
	 * merged post goes to the Trash, its address becomes an old slug of the
	 * main article, which the redirects step (run next) sends there with a
	 * 301, and links to it in other posts point to the main article. Journaled.
	 */
	private static function merges() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/merges.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$done = 0;
		$links = 0;
		foreach ( (array) ( $data['posts'] ?? array() ) as $from => $to ) {
			$from   = sanitize_title( (string) $from );
			$target = bismika_post_by_slug( (string) $to );
			if ( '' === $from || ! $target || 'publish' !== $target->post_status ) {
				continue;
			}
			$source = get_page_by_path( $from, OBJECT, 'post' );
			if ( $source && (int) $source->ID !== (int) $target->ID && 'trash' !== $source->post_status ) {
				self::$journal->record_post( $source->ID );
				self::$journal->record_post_raw( $source->ID, array( 'post_name', 'post_status' ) );
				wp_trash_post( $source->ID );
				$done++;
			}
			if ( ! in_array( $from, (array) get_post_meta( $target->ID, '_wp_old_slug' ), true ) ) {
				self::$journal->record_meta( $target->ID, '_wp_old_slug' );
				add_post_meta( $target->ID, '_wp_old_slug', $from );
			}
			$new  = wp_make_link_relative( get_permalink( $target ) );
			$q    = preg_quote( $from, '#' );
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_content FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status <> 'trash' AND post_content LIKE %s", '%' . $wpdb->esc_like( '/' . $from . '/' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			foreach ( $rows as $r ) {
				$c = (string) preg_replace( '#href=(\\\\?["\'])(?:https?://[^"\'/]+)?/' . $q . '/(\#[^"\']*)?\1#', 'href=$1' . $new . '$2$1', (string) $r->post_content );
				if ( $c !== $r->post_content ) {
					self::$journal->record_post_raw( (int) $r->ID, array( 'post_content' ) );
					$wpdb->update( $wpdb->posts, array( 'post_content' => $c ), array( 'ID' => (int) $r->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( (int) $r->ID );
					$links++;
				}
			}
		}
		if ( $done || $links ) {
			delete_transient( 'bismika_redirect_rules' );
			update_option( 'bismika_series_rev', (string) time(), false );
			self::row( 'Articles', __( 'Merged', 'bismika' ), sprintf( '%1$d merged into the main article and moved to the Trash; links in %2$d posts point to the main article', $done, $links ) );
		}
	}

	private static function redirects() {
		if ( ! function_exists( 'bismika_redirects_sync' ) ) {
			return;
		}
		delete_transient( 'bismika_redirect_rules' );
		$n = bismika_redirects_sync( self::$journal );
		if ( null === $n ) {
			self::row( 'Rank Math', 'Redirects', sprintf( 'Rank Math or its Redirections module is off: the %d redirects are paused until it is on, as every 301 goes through Rank Math', count( bismika_redirect_rules() ) ) );
			return;
		}
		self::row( 'Rank Math', 'Redirects', sprintf( '%1$d added, %2$d updated, %3$d left to redirects an editor made, %4$d removed, %5$d restored', $n['added'], $n['updated'], $n['kept'], $n['removed'], $n['restored'] ) );
		bismika_rm_sitemap_flush();
	}

	/**
	 * Articles that were scheduled for later by an earlier 3.0.1 build go out
	 * now, under the dates they were written: the forum articles (2003 to
	 * 2009) and the revised drafts. "The Gospel of Barnabas Reconsidered" is
	 * withdrawn and moved to the Trash. Only posts still waiting (scheduled),
	 * or published by that build with a November 2026 date, are touched.
	 */
	private static function dates() {
		$want = array();
		$seed = BISMIKA_DIR . '/seed/posts.json';
		if ( is_readable( $seed ) ) {
			foreach ( (array) json_decode( (string) file_get_contents( $seed ), true ) as $p ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
				if ( isset( $p['id'], $p['slug'], $p['date'] ) && $p['id'] >= 3000001 && $p['id'] <= 3000013 && 'publish' === ( $p['status'] ?? '' ) ) {
					$want[ $p['slug'] ] = array( $p['date'], $p['date_gmt'] ?? '' );
				}
			}
		}
		foreach ( glob( BISMIKA_DIR . '/inc/data/revisions/*.json' ) ?: array() as $file ) {
			$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			foreach ( (array) ( $data['posts'] ?? array() ) as $r ) {
				if ( ! empty( $r['slug'] ) && ! empty( $r['date'] ) && 'publish' === ( $r['status'] ?? '' ) ) {
					$want[ $r['slug'] ] = array( $r['date'], $r['date_gmt'] ?? '' );
				}
			}
		}

		global $wpdb;
		$fixed = array();
		foreach ( $want as $slug => $when ) {
			$post = get_page_by_path( $slug, OBJECT, 'post' );
			if ( ! $post ) {
				/* Renamed by the slugs step on an earlier run. */
				$id   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_old_slug' AND meta_value = %s LIMIT 1", $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$post = $id ? get_post( $id ) : null;
			}
			if ( ! $post ) {
				continue;
			}
			$waiting = 'future' === $post->post_status;
			$dated   = 'publish' === $post->post_status && $post->post_date >= '2026-11-01' && $post->post_date !== $when[0];
			if ( ! $waiting && ! $dated ) {
				continue;
			}
			self::$journal->record_post_raw( $post->ID, array( 'post_status', 'post_date', 'post_date_gmt' ) );
			$wpdb->update( $wpdb->posts, array( 'post_status' => 'publish', 'post_date' => $when[0], 'post_date_gmt' => '' !== $when[1] ? $when[1] : get_gmt_from_date( $when[0] ) ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			wp_clear_scheduled_hook( 'publish_future_post', array( $post->ID ) );
			clean_post_cache( $post->ID );
			$fixed[] = $post->post_title . ' (' . mysql2date( 'j M Y', $when[0] ) . ')';
		}
		if ( $fixed ) {
			self::row( 'Articles', 'Published under the dates they were written', implode( '; ', $fixed ) );
		}

		/* The Islamic Dilemma article went out without its writer's name. */
		$dilemma = get_page_by_path( 'islamic-dilemma', OBJECT, 'post' );
		if ( $dilemma && '' === (string) get_post_meta( $dilemma->ID, 'guest-author', true ) ) {
			self::$journal->record_meta( $dilemma->ID, 'guest-author' );
			update_post_meta( $dilemma->ID, 'guest-author', 'Mohd Elfie Nieshaem Juferi' );
			self::row( 'Articles', $dilemma->post_title, 'Byline set to Mohd Elfie Nieshaem Juferi' );
		}

		$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status NOT IN ('trash','inherit','auto-draft') AND post_name REGEXP '^gospel-of-barnabas-reconsidered(-[0-9]+)?$'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $ids as $id ) {
			$post = get_post( (int) $id );
			if ( $post ) {
				self::$journal->record_post_raw( $post->ID, array( 'post_status' ) );
				wp_clear_scheduled_hook( 'publish_future_post', array( $post->ID ) );
				wp_trash_post( $post->ID );
				self::row( 'Articles', $post->post_title, 'Withdrawn and moved to the Trash' );
			}
		}
	}

	/**
	 * The site's PDF files, which articles and pages link to at
	 * /wp-content/uploads/{name}.pdf: they ship in the theme's
	 * media/documents/ folder and are copied there when missing. A file
	 * already in uploads is left as it is. Runs before `images`, which
	 * removes the media/ folder once its files are in place.
	 */
	private static function documents() {
		$src = BISMIKA_DIR . '/media/documents';
		if ( ! is_dir( $src ) ) {
			return;
		}
		$base   = trailingslashit( wp_get_upload_dir()['basedir'] );
		$copied = array();
		$failed = array();
		foreach ( glob( $src . '/*.pdf' ) ?: array() as $file ) {
			$dest = $base . basename( $file );
			if ( file_exists( $dest ) ) {
				continue;
			}
			wp_mkdir_p( $base );
			if ( @copy( $file, $dest ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
				$copied[] = basename( $file );
			} else {
				$failed[] = basename( $file );
			}
		}
		if ( $copied ) {
			self::row( 'Documents', __( 'PDF files', 'bismika' ), sprintf( 'Restored to uploads: %s', implode( ', ', $copied ) ) );
		}

		/* 3.0.80: PDFs under descriptive names (inc/data/documents.json). Links move to the new file, the old file goes, and redirects.php sends the old address on. */
		$map = bismika_document_renames();
		if ( $map ) {
			global $wpdb;
			$moved = array();
			foreach ( $map as $from => $to ) {
				if ( ! file_exists( $base . $to ) ) {
					continue;
				}
				$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page','bismika_video') AND post_content LIKE %s", '%' . $wpdb->esc_like( $from ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				foreach ( $ids as $id ) {
					$c   = (string) get_post_field( 'post_content', (int) $id );
					$new = (string) preg_replace( '~(/wp-content/uploads/)' . preg_quote( $from, '~' ) . '~i', '${1}' . $to, $c );
					if ( $new !== $c ) {
						self::$journal->record_post_raw( (int) $id, array( 'post_content' ) );
						$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
						clean_post_cache( (int) $id );
					}
				}
				if ( file_exists( $base . $from ) ) {
					@unlink( $base . $from ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
				}
				$moved[] = $from . ' → ' . $to;
			}
			if ( $moved ) {
				self::row( 'Documents', __( 'PDF names', 'bismika' ), sprintf( 'Renamed, links updated and the old address redirected: %s', implode( '; ', $moved ) ) );
			}
		}
		if ( $failed ) {
			self::row( 'Documents', __( 'PDF files', 'bismika' ), sprintf( 'Could not be copied (check that wp-content/uploads is writable, then run Site Setup again): %s', implode( ', ', $failed ) ) );
		}
	}

	/**
	 * Garbled letters from an old character-set conversion: each letter the
	 * conversion could not carry (ā, ī, ū, ʿ, ’, ö, ü, a soft hyphen) became
	 * "?", as in "All?h", "had?th", "Prophet?s", "N?ldeke". The words in
	 * inc/data/garbled.json are put right in each article's text, title and
	 * excerpt, outside tags and addresses. Written straight in the table, so
	 * the articles keep their "updated" dates; journaled.
	 */
	/**
	 * 3.0.26: honorifics as their Arabic ligatures. "(P)", (PBUH), (SAW),
	 * (AS), (RA), "Allah Subhana Wa Ta'ala" and the like become ﷺ, ﵇, ﵍,
	 * ﵈, ﵁, ﵂ or ﷾ by the name before them (inc/honorifics.php); one with no
	 * name before it is left. Titles, content, excerpts and the Rank Math
	 * title and description. Runs after `garbled` (so "Muhammad?s" reads
	 * "Muhammad’s" first) and after the steps that write article text. Journaled.
	 */
	private static function salutations() {
		global $wpdb;
		if ( ! function_exists( 'bismika_honorifics_convert' ) ) {
			return;
		}
		$like  = "( post_content LIKE '%(%' OR post_title LIKE '%(%' OR post_excerpt LIKE '%(%' OR post_content LIKE '%Ta\\'ala%' OR post_content LIKE '%SWT%' )";
		$rows  = $wpdb->get_results( "SELECT ID, post_title, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_type IN ('post','page','bismika_video') AND post_status NOT IN ('trash','auto-draft','inherit') AND {$like}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$stats = array( 'done' => 0, 'left' => 0 );
		$posts = 0;
		foreach ( $rows as $row ) {
			self::sub( count( $rows ) );
			/* 3.0.172: every article, guest articles included (owner's rule). */
			$new = array();
			foreach ( array( 'post_title', 'post_content', 'post_excerpt' ) as $field ) {
				$value = bismika_honorifics_convert( $row->$field, $stats );
				if ( $value !== $row->$field ) {
					$new[ $field ] = $value;
				}
			}
			foreach ( array( 'rank_math_title', 'rank_math_description' ) as $key ) {
				$meta = (string) get_post_meta( (int) $row->ID, $key, true );
				if ( '' !== $meta ) {
					$value = bismika_honorifics_convert( $meta, $stats );
					if ( $value !== $meta ) {
						self::$journal->record_meta( (int) $row->ID, $key );
						update_post_meta( (int) $row->ID, $key, wp_slash( $value ) );
					}
				}
			}
			if ( $new ) {
				self::$journal->record_post_raw( (int) $row->ID, array_keys( $new ) );
				$wpdb->update( $wpdb->posts, $new, array( 'ID' => (int) $row->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( (int) $row->ID );
				$posts++;
			}
		}
		/* 3.0.406: the notes too; they are kept apart from the text, and "(P)" stayed in them. */
		$metas = $wpdb->get_results( "SELECT m.post_id, m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = 'footnotes' AND m.meta_value LIKE '%(%' AND p.post_type IN ('post','page') AND p.post_status NOT IN ('trash','auto-draft','inherit')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $metas as $meta ) {
			$notes = json_decode( (string) $meta->meta_value, true );
			if ( ! is_array( $notes ) ) {
				continue;
			}
			$hit = false;
			foreach ( $notes as $i => $note ) {
				$was = (string) ( $note['content'] ?? '' );
				$now = '' !== $was ? bismika_honorifics_convert( str_replace( 'Prophets of God (P)', 'Prophets of God ﵈', $was ), $stats ) : '';
				if ( '' !== $now && $now !== $was ) {
					$notes[ $i ]['content'] = $now;
					$hit                    = true;
				}
			}
			if ( $hit ) {
				self::$journal->record_meta( (int) $meta->post_id, 'footnotes' );
				update_post_meta( (int) $meta->post_id, 'footnotes', wp_slash( wp_json_encode( $notes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
				clean_post_cache( (int) $meta->post_id );
				$posts++;
			}
		}
		if ( $posts ) {
			self::row( 'Articles', __( 'Salutations', 'bismika' ), sprintf( '%1$d salutations and honorifics now their Arabic ligatures, shown as pictures, in %2$d articles and pages; %3$d with no name before them left as written', $stats['done'], $posts, $stats['left'] ) );
		}
	}

	/**
	 * 3.0.46: links worked into the sentence (inc/data/link-wording.json:
	 * slug, from, to). Older drafts pointed readers on with "Our articles ...
	 * take this further" or "Readers who want ... a useful next step"; each
	 * such sentence is replaced where it still reads as written. An address
	 * may carry the site's domain. Journaled.
	 */
	private static function link_wording() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/link-wording.json';
		$list = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$done = 0;
		foreach ( (array) $list as $r ) {
			$post = bismika_post_by_slug( (string) $r['slug'] );
			if ( ! $post ) {
				continue;
			}
			/*
			 * 3.0.84: an entry that adds text before or after its "from" (an
			 * "Updated" note before the abstract) is done once. The step runs on
			 * every upgrade, and "from" still matches after the first run, so
			 * each upgrade added the note again.
			 */
			$added = trim( str_replace( (string) $r['from'], '', (string) $r['to'] ) );
			/* 3.0.86: matched as text, since the stored copy differs in links, line breaks and honorifics. */
			if ( '' !== $added && false !== strpos( (string) $r['to'], (string) $r['from'] ) && bismika_text_contains( $post->post_content, $added ) ) {
				continue;
			}
			$re = '~' . preg_replace_callback( '~href\\\\="(/[^"]*?)"~', static function ( $m ) { // preg_quote() wrote href\="...".
				return 'href="(?:https?://[^/"]+)?' . $m[1] . '"';
			}, preg_quote( (string) $r['from'], '~' ) ) . '~u';
			/* 3.0.97: "all" replaces every match (a form of address dropped through an article). */
			$new = preg_replace( $re, (string) $r['to'], $post->post_content, empty( $r['all'] ) ? 1 : -1, $n );
			if ( $n && null !== $new ) {
				self::$journal->record_post_raw( (int) $post->ID, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( (int) $post->ID );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Links', 'bismika' ), sprintf( '%d passages that pointed readers to another article now carry the link in the sentence', $done ) );
		}
	}

	/**
	 * 3.0.84: one "Updated" note per article. link_wording added its notes
	 * again on each upgrade; repeats of a note already in the article are
	 * removed, the first kept. Journaled.
	 */
	private static function note_dupes() {
		global $wpdb;
		$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_content LIKE '%bismika-note%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = 0;
		foreach ( $ids as $id ) {
			$old = (string) get_post_field( 'post_content', (int) $id, 'raw' );
			$new = bismika_note_dupes( $old );
			if ( $new !== $old ) {
				self::$journal->record_post_raw( (int) $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( (int) $id );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Update notes', 'bismika' ), sprintf( 1 === $done ? '%d article showed the same "Updated" note more than once; it now shows it once' : '%d articles showed the same "Updated" note more than once; each now shows it once', $done ) );
		}

		/*
		 * 3.0.86: whole sections added by link_wording (the "What the classical
		 * lexicons say" sections, among others) were repeated the same way.
		 * A second copy that follows the first and reads the same, ignoring
		 * links, spacing and the form of the honorific, is removed.
		 */
		$file = BISMIKA_DIR . '/inc/data/link-wording.json';
		$rows = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$sections = 0;
		$names    = array();
		foreach ( (array) $rows as $r ) {
			if ( empty( $r['slug'] ) || empty( $r['from'] ) || empty( $r['to'] ) || false === strpos( (string) $r['to'], (string) $r['from'] ) || $r['to'] === $r['from'] ) {
				continue;
			}
			$post = bismika_post_by_slug( (string) $r['slug'] );
			if ( ! $post ) {
				continue;
			}
			$old = (string) get_post_field( 'post_content', $post->ID, 'raw' );
			$new = bismika_insert_dupes( $old, trim( str_replace( (string) $r['from'], '', (string) $r['to'] ) ) );
			if ( $new !== $old ) {
				self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $post->ID );
				$sections++;
				$names[ $post->ID ] = get_the_title( $post );
			}
		}
		if ( $sections ) {
			self::row( 'Articles', __( 'Repeated sections', 'bismika' ), sprintf( '%d added sections appeared twice; the second copy is removed: %s', $sections, implode( '; ', array_unique( $names ) ) ) );
		}
	}

	/**
	 * 3.0.26: approved new titles for 21 articles (inc/data/retitles.json:
	 * slug => from, to). A title changes only while it still reads as the
	 * archive had it ("from", after the salutations step), so a title
	 * someone edited since is kept and named in the report. Slugs stay.
	 * Journaled.
	 */
	/**
	 * 3.0.75: articles withdrawn for good. Each is named only by the
	 * SHA-256 of its address, so nothing in the theme names it. The article
	 * is deleted permanently with its comments and pictures, and links to it
	 * in other articles are taken out (a "Further reading" item goes; a link
	 * in running text keeps its words). Not recorded for Undo.
	 */
	const WITHDRAWN = array( 'a416015fbccc8471e8488cfdac0b86a77de428866014f3eade763a8273616852' );

	private static function withdrawn() {
		global $wpdb;
		$rows = $wpdb->get_results( "SELECT ID, post_name FROM {$wpdb->posts} WHERE post_type NOT IN ('revision','nav_menu_item','attachment') AND post_name <> ''" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = 0;
		$fixed = 0;
		foreach ( $rows as $r ) {
			if ( ! in_array( hash( 'sha256', (string) $r->post_name ), self::WITHDRAWN, true ) ) {
				continue;
			}
			$id   = (int) $r->ID;
			$path = '/' . $r->post_name . '/';
			$q    = preg_quote( $path, '#' );
			$like = '%' . $wpdb->esc_like( $path ) . '%';
			$others = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_content FROM {$wpdb->posts} WHERE ID <> %d AND post_type <> 'revision' AND post_content LIKE %s", $id, $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			foreach ( $others as $o ) {
				$c = (string) $o->post_content;
				$c = (string) preg_replace( '#<!-- wp:list-item -->\s*<li><a href="[^"]*' . $q . '"[^>]*>.*?</a></li>\s*<!-- /wp:list-item -->#s', '', $c );
				$c = (string) preg_replace( '#\n?<li><a href="[^"]*' . $q . '"[^>]*>.*?</a></li>#s', '', $c );
				$c = (string) preg_replace( '#<a href="[^"]*' . $q . '"[^>]*>(.*?)</a>#s', '$1', $c );
				if ( $c !== $o->post_content ) {
					$wpdb->update( $wpdb->posts, array( 'post_content' => $c ), array( 'ID' => (int) $o->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( (int) $o->ID );
					$fixed++;
				}
			}
			$pics  = get_children( array( 'post_parent' => $id, 'post_type' => 'attachment', 'fields' => 'ids' ) );
			$thumb = (int) get_post_thumbnail_id( $id );
			if ( $thumb ) {
				$users = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_thumbnail_id' AND meta_value = %d AND post_id <> %d", $thumb, $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				if ( ! $users ) {
					$pics[] = $thumb;
				}
			}
			foreach ( array_unique( array_map( 'intval', (array) $pics ) ) as $a ) {
				wp_delete_attachment( $a, true );
			}
			wp_delete_post( $id, true );
			$done++;
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Withdrawn', 'bismika' ), sprintf( '%1$d article deleted for good, with its comments and pictures; links to it removed from %2$d other articles', $done, $fixed ) );
		}
	}

	/**
	 * 3.0.78: Rank Math titles follow the article titles
	 * (inc/data/seo-titles.json: slug => from, to). A title changes only
	 * while it still reads as one of the earlier titles the theme set;
	 * one edited on the site is kept and listed.
	 */
	private static function seo_titles() {
		$file = BISMIKA_DIR . '/inc/data/seo-titles.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['titles'] ) || ! is_array( $data['titles'] ) ) {
			return;
		}
		$norm = static function ( $t ) {
			$t = html_entity_decode( (string) $t, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			if ( function_exists( 'bismika_honorifics_convert' ) ) {
				$st = array();
				$t  = bismika_honorifics_convert( $t, $st );
			}
			return trim( (string) preg_replace( '/\s+/u', ' ', $t ) );
		};
		$done = 0;
		$kept = array();
		/* 3.0.319: "responses/sam-shamoun" names a page by its path (the response indexes). */
		$find = static function ( $slug ) {
			return false !== strpos( (string) $slug, '/' ) ? get_page_by_path( (string) $slug ) : bismika_post_by_slug( (string) $slug );
		};
		foreach ( $data['titles'] as $slug => $r ) {
			$post = $find( $slug );
			if ( ! $post || empty( $r['to'] ) ) {
				continue;
			}
			$now = (string) get_post_meta( $post->ID, 'rank_math_title', true );
			$to  = $norm( $r['to'] );
			if ( $norm( $now ) === $to ) {
				continue;
			}
			if ( '' !== $now && ! in_array( $norm( $now ), array_map( $norm, (array) $r['from'] ), true ) ) {
				$kept[] = $post->post_title;
				continue;
			}
			self::$journal->record_meta( (int) $post->ID, 'rank_math_title' );
			update_post_meta( (int) $post->ID, 'rank_math_title', wp_slash( $to ) );
			$done++;
		}
		if ( $done ) {
			self::row( 'Rank Math', __( 'Titles', 'bismika' ), sprintf( '%d search titles now follow the article titles', $done ) );
		}
		if ( $kept ) {
			self::row( 'Rank Math', __( 'Titles', 'bismika' ), sprintf( 'Kept as edited on the site: %s', implode( '; ', $kept ) ) );
		}

		/* 3.0.317: descriptions cut to a results line (155 characters); same rule, an edit made on the site is kept. */
		$described = 0;
		foreach ( (array) ( $data['descriptions'] ?? array() ) as $slug => $r ) {
			$post = $find( $slug );
			if ( ! $post || empty( $r['to'] ) ) {
				continue;
			}
			$now = (string) get_post_meta( $post->ID, 'rank_math_description', true );
			$to  = $norm( $r['to'] );
			if ( $norm( $now ) === $to || ( '' !== $now && ! in_array( $norm( $now ), array_map( $norm, (array) $r['from'] ), true ) ) ) {
				continue;
			}
			self::$journal->record_meta( (int) $post->ID, 'rank_math_description' );
			update_post_meta( (int) $post->ID, 'rank_math_description', wp_slash( $to ) );
			$described++;
		}
		if ( $described ) {
			self::row( 'Rank Math', __( 'Descriptions', 'bismika' ), sprintf( '%d search descriptions cut to one results line', $described ) );
		}
		/* Search-intent answers use the existing excerpt immediately after the H1.
		 * Preserve custom editorial changes and keep every write undoable. */
		global $wpdb;
		$answered = 0;
		$review = array();
		foreach ( (array) ( $data['answers'] ?? array() ) as $slug => $r ) {
			$post = $find( $slug );
			if ( ! $post || 'post' !== $post->post_type || 'publish' !== $post->post_status || empty( $r['to'] ) ) {
				$review[] = (string) $slug;
				continue;
			}
			$now = $norm( $post->post_excerpt );
			$to = $norm( $r['to'] );
			if ( $now === $to ) {
				continue;
			}
			if ( '' !== $now && ! in_array( $now, array_map( $norm, (array) ( $r['from'] ?? array() ) ), true ) ) {
				$review[] = $post->post_title;
				continue;
			}
			self::$journal->record_post_raw( (int) $post->ID, array( 'post_excerpt' ) );
			if ( false !== $wpdb->update( $wpdb->posts, array( 'post_excerpt' => $to ), array( 'ID' => (int) $post->ID ) ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( (int) $post->ID );
				$answered++;
			} else {
				$review[] = $post->post_title;
			}
		}
		if ( $answered ) {
			self::row( 'Articles', __( 'Direct answers', 'bismika' ), sprintf( '%d article summaries updated', $answered ) );
		}
		if ( $review ) {
			self::row( 'Articles', __( 'Direct answers: review', 'bismika' ), implode( '; ', $review ) );
		}
	}

	private static function retitles() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/retitles.json';
		$map  = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! is_array( $map ) || ! $map ) {
			return;
		}
		$norm = static function ( $t ) {
			$t = html_entity_decode( (string) $t, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			if ( function_exists( 'bismika_honorifics_convert' ) ) {
				$st = array();
				$t  = bismika_honorifics_convert( $t, $st );
			}
			return trim( (string) preg_replace( '/\s+/u', ' ', str_replace( array( '‘', '’', '“', '”' ), array( "'", "'", '"', '"' ), $t ) ) );
		};
		$done = 0;
		$kept = array();
		foreach ( $map as $slug => $r ) {
			$post = bismika_post_by_slug( (string) $slug );
			if ( ! $post || empty( $r['to'] ) ) {
				continue;
			}
			if ( $norm( $post->post_title ) === $norm( $r['to'] ) ) {
				continue; // already done
			}
			// 'from' may list every earlier title the article has carried (archive, then a later retitle).
			$from = array_map( $norm, (array) $r['from'] );
			if ( ! in_array( $norm( $post->post_title ), $from, true ) ) {
				$kept[] = $post->post_title;
				continue;
			}
			$to = (string) $r['to'];
			if ( function_exists( 'bismika_honorifics_convert' ) ) {
				$st = array();
				$to = (string) bismika_honorifics_convert( $to, $st ); // the salutations step has already run on titles
			}
			self::$journal->record_post_raw( (int) $post->ID, array( 'post_title' ) );
			$wpdb->update( $wpdb->posts, array( 'post_title' => $to ), array( 'ID' => (int) $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( (int) $post->ID );
			$done++;
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Titles', 'bismika' ), sprintf( '%d articles have their new titles; their addresses are unchanged', $done ) );
		}
		if ( $kept ) {
			self::row( 'Articles', __( 'Titles', 'bismika' ), sprintf( 'Kept as edited since the archive: %s', implode( '; ', $kept ) ) );
		}
	}

	private static function garbled() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/garbled.json';
		$map  = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! $map ) {
			return;
		}
		$alts = implode( '|', array_map( static function ( $k ) {
			return preg_quote( $k, '/' );
		}, array_keys( $map ) ) );
		$re   = '/(?<![\w?’\'ʿʾ\-])(' . $alts . ')(?![\w’\'ʿʾ\-])/u';
		$fix  = static function ( $text, &$n ) use ( $re, $map ) {
			$parts = preg_split( '/(<[^>]*>|https?:\/\/[^\s"<]+)/', (string) $text, -1, PREG_SPLIT_DELIM_CAPTURE );
			foreach ( $parts as $i => $part ) {
				if ( 0 === $i % 2 && false !== strpos( $part, '?' ) ) {
					$parts[ $i ] = preg_replace_callback( $re, static function ( $m ) use ( $map, &$n ) {
						$n++;
						return $map[ $m[1] ];
					}, $part );
				}
			}
			return implode( '', $parts );
		};
		$rows  = $wpdb->get_results( "SELECT ID, post_title, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_type IN ('post','page','bismika_video') AND post_status NOT IN ('trash','auto-draft','inherit') AND ( post_content LIKE '%?%' OR post_title LIKE '%?%' OR post_excerpt LIKE '%?%' )" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$words = 0;
		$posts = 0;
		foreach ( $rows as $row ) {
			$n   = 0;
			$new = array();
			foreach ( array( 'post_title', 'post_content', 'post_excerpt' ) as $field ) {
				$value = $fix( $row->$field, $n );
				if ( $value !== $row->$field ) {
					$new[ $field ] = $value;
				}
			}
			if ( $new ) {
				self::$journal->record_post_raw( (int) $row->ID, array_keys( $new ) );
				$wpdb->update( $wpdb->posts, $new, array( 'ID' => (int) $row->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( (int) $row->ID );
				$words += $n;
				$posts++;
			}
		}
		if ( $posts ) {
			self::row( 'Articles', __( 'Garbled letters', 'bismika' ), sprintf( '%1$d words put right in %2$d articles and pages (Allāh, hadīth, Nöldeke, Prophet’s and the like)', $words, $posts ) );
		}
	}

	/**
	 * Bylines typed into the text of older articles ("<div class=\"author\">
	 * Asif Iqbal</div>", a bold name alone on the first line) move into the
	 * Writer field, and the line leaves the text (bismika_byline_in_text()).
	 * A Writer already set to someone else is kept, and that article is left
	 * as it is. Journaled; the article keeps its "updated" date.
	 */
	private static function bylines() {
		global $wpdb;
		if ( ! function_exists( 'bismika_byline_in_text' ) ) {
			return;
		}
		$key   = defined( 'BISMIKA_AUTHOR_META' ) ? BISMIKA_AUTHOR_META : 'guest-author';
		$moved = array();
		$kept  = array();
		foreach ( get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ), 'numberposts' => -1 ) ) as $post ) {
			$found = bismika_byline_in_text( $post->post_content, $post->post_title );
			if ( ! $found ) {
				continue;
			}
			list( $name, $content ) = $found;
			$now = trim( (string) get_post_meta( $post->ID, $key, true ) );
			if ( '' !== $now && 'Bismika Allahuma Team' !== $now && 0 !== strcasecmp( $now, $name ) ) {
				$kept[] = get_the_title( $post );
				continue;
			}
			self::$journal->record_meta( $post->ID, $key );
			update_post_meta( $post->ID, $key, $name );
			self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $post->ID );
			$moved[] = $name;
		}
		if ( $moved ) {
			self::row( 'Articles', __( 'Bylines', 'bismika' ), sprintf( '%d names moved from the article text into the Writer field', count( $moved ) ) );
		}
		if ( $kept ) {
			self::row( 'Articles', __( 'Bylines', 'bismika' ), sprintf( 'Left as they are (the Writer field names someone else): %s', implode( '; ', $kept ) ) );
		}
	}

	/**
	 * Response indexes (inc/series/series.php): a hub page at /responses/
	 * and, under it, one page per argument or critic with at least three
	 * responses. A page that already exists keeps the editor's wording; one
	 * left as a draft is published once its index is complete (3.0.335).
	 */
	private static function series() {
		if ( ! function_exists( 'bismika_series_defs' ) ) {
			return;
		}
		update_option( 'bismika_series_rev', (string) time(), false ); // new or changed definitions take effect at once
		$hub = get_page_by_path( 'responses' );
		if ( ! $hub ) {
			$id = wp_insert_post( wp_slash( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Response Indexes',
				'post_name'    => 'responses',
				'post_excerpt' => 'Every running argument and every critic the site has answered, each with its own index of responses.',
				'post_content' => "<!-- wp:paragraph -->\n<p>Each index gathers every response on one argument or to one critic, grouped by subject, with a filter to find a single reply.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[bismika_series_hub]\n<!-- /wp:shortcode -->",
				'post_author'  => get_current_user_id(),
			) ), true );
			if ( is_wp_error( $id ) ) {
				return;
			}
			self::$journal->created_post( $id );
			$hub = get_post( $id );
		}
		$made = array();
		foreach ( bismika_series_defs() as $key => $def ) {
			if ( count( bismika_series_posts( $key ) ) < ( $def['min'] ?? 3 ) ) {
				continue;
			}
			$page = get_page_by_path( 'responses/' . $key );
			if ( $page ) {
				/* 3.0.335: a complete index left unpublished (draft, pending) is published; one in the bin or private stays. */
				if ( in_array( $page->post_status, array( 'draft', 'pending', 'auto-draft' ), true ) ) {
					self::$journal->record_post( $page->ID );
					wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish', 'post_parent' => $hub->ID ) );
					$made[] = $def['title'];
				}
				continue;
			}
			$id = wp_insert_post( wp_slash( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_parent'  => $hub->ID,
				'post_title'   => $def['title'],
				'post_name'    => $key,
				'post_excerpt' => $def['intro'],
				'post_content' => "<!-- wp:shortcode -->\n[bismika_series key=\"" . $key . "\"]\n<!-- /wp:shortcode -->",
				'post_author'  => get_current_user_id(),
			) ), true );
			if ( ! is_wp_error( $id ) ) {
				self::$journal->created_post( $id );
				$made[] = $def['title'];
			}
		}
		if ( $made ) {
			self::row( 'Pages', __( 'Response indexes', 'bismika' ), sprintf( 'Published at %1$s: %2$s', wp_make_link_relative( get_permalink( $hub ) ), implode( '; ', $made ) ) );
		}
	}

	/**
	 * Featured images chosen by the editor: an article whose figure is part
	 * of its argument does not lead with that figure. Journaled.
	 */
	private static function featured() {
		/*
		 * 3.0.2: the choices are in inc/data/featured.json. An article whose
		 * picture is evidence in its argument (a tract, a chart, a lexicon
		 * entry) leads with a neutral picture instead: The Death of Muhammad
		 * with the Green Dome over the Prophet's grave, six others with
		 * photographs from Pexels, credited in the caption. The State of Flux,
		 * which had none, gets one. Pictures ship in media/ and are given a
		 * library record here when they have none.
		 */
		$data = json_decode( (string) file_get_contents( BISMIKA_DIR . '/inc/data/featured.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$want = isset( $data['posts'] ) && is_array( $data['posts'] ) ? $data['posts'] : array();
		foreach ( $want as $slug => $w ) {
			$post = bismika_post_by_slug( (string) $slug );
			if ( ! $post ) {
				continue;
			}
			$att = self::picture( $w, (int) $post->ID );
			if ( ! $att || (int) get_post_thumbnail_id( $post ) === $att ) {
				continue;
			}
			self::$journal->record_meta( $post->ID, '_thumbnail_id' );
			set_post_thumbnail( $post, $att );
			self::row( 'Articles', __( 'Featured image', 'bismika' ), sprintf( '%1$s: now “%2$s”', get_the_title( $post ), $w['title'] ) );
		}

		/*
		 * 3.0.31: an article the theme wrote (inc/data/articles/) that is on
		 * the site without a featured image gets the picture it was written
		 * with. The articles step sets it once, when it publishes the
		 * article; if the picture could not be copied into uploads then
		 * ("Mariyah al-Qibtiyyah"), nothing tried again. An article with any
		 * featured image, the editor's own included, keeps it.
		 */
		foreach ( glob( BISMIKA_DIR . '/inc/data/articles/*.json' ) ?: array() as $file ) {
			$batch = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			foreach ( (array) ( $batch['posts'] ?? array() ) as $r ) {
				if ( empty( $r['slug'] ) || empty( $r['featured']['file'] ) ) {
					continue;
				}
				$post = bismika_post_by_slug( (string) $r['slug'] );
				if ( ! $post || 'publish' !== $post->post_status || has_post_thumbnail( $post ) ) {
					continue;
				}
				$att = self::picture( $r['featured'], (int) $post->ID );
				if ( ! $att ) {
					self::row( 'Articles', __( 'Featured image', 'bismika' ), sprintf( '%1$s: the picture %2$s could not be copied into uploads; check that the folder is writable', get_the_title( $post ), $r['featured']['file'] ) );
					continue;
				}
				self::$journal->record_meta( $post->ID, '_thumbnail_id' );
				set_post_thumbnail( $post, $att );
				self::row( 'Articles', __( 'Featured image', 'bismika' ), sprintf( '%1$s: now “%2$s”, the picture it was written with', get_the_title( $post ), $r['featured']['title'] ) );
			}
		}
	}

	/** 3.0.26: step `photos`, a photograph for every article that has no featured image. */
	private static function photos() {
		self::featured_photographs();
	}

	/**
	 * 3.0.26: a photograph for every article that had none
	 * (inc/data/featured-images.json, keyed by article slug). Each file ships
	 * under media/images/{subject}/, is added to the library once with its
	 * credit, creator, source and licence, and becomes the featured image of
	 * an article that still has none. An image an editor chose is never
	 * replaced. Journaled.
	 */
	private static function featured_photographs() {
		$path = BISMIKA_DIR . '/inc/data/featured-images.json';
		$data = file_exists( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! is_array( $data ) || ! $data || ! class_exists( 'Bismika_Images' ) ) {
			return;
		}
		$files = is_dir( Bismika_Images::source_dir() ) ? Bismika_Images::install_files() : array( 'copied' => 0, 'failed' => 0 );
		$base  = trailingslashit( wp_get_upload_dir()['basedir'] );
		$queue = (array) get_option( Bismika_Images::QUEUE, array() );
		$added = 0;
		$set   = 0;
		foreach ( $data as $slug => $img ) {
			$post = bismika_post_by_slug( (string) $slug );
			if ( ! $post || has_post_thumbnail( $post ) || empty( $img['file'] ) ) {
				continue;
			}
			$att = Bismika_Images::attachment_for( $img['file'] );
			if ( ! $att && file_exists( $base . $img['file'] ) ) {
				$att = wp_insert_attachment(
					wp_slash( array(
						'post_title'     => (string) $img['title'],
						'post_name'      => sanitize_title( $slug . '-featured' ),
						'post_excerpt'   => (string) $img['credit'],
						'post_mime_type' => 'image/webp',
						'post_status'    => 'inherit',
						'guid'           => Bismika_Images::url( $img['file'] ),
					) ),
					false,
					$post->ID,
					true
				);
				if ( is_wp_error( $att ) ) {
					continue;
				}
				$att = (int) $att;
				self::$journal->created_post( $att );
				update_post_meta( $att, '_wp_attached_file', $img['file'] );
				update_post_meta( $att, '_wp_attachment_metadata', array( 'width' => (int) $img['width'], 'height' => (int) $img['height'], 'file' => $img['file'], 'sizes' => array(), 'image_meta' => array() ) );
				update_post_meta( $att, '_wp_attachment_image_alt', wp_slash( (string) $img['alt'] ) );
				foreach ( array( 'credit', 'creator', 'source', 'license' ) as $k ) {
					update_post_meta( $att, '_bismika_' . $k, wp_slash( (string) ( $img[ $k ] ?? '' ) ) );
				}
				$queue[ $att ] = $att;
				$added++;
			}
			if ( $att ) {
				self::$journal->record_meta( $post->ID, '_thumbnail_id' );
				set_post_thumbnail( $post, $att );
				$set++;
			}
		}
		if ( $queue ) {
			update_option( Bismika_Images::QUEUE, $queue, false );
			if ( ! wp_next_scheduled( Bismika_Images::HOOK ) ) {
				wp_schedule_event( time() + 30, 'bismika_minute', Bismika_Images::HOOK );
			}
		}
		if ( $set ) {
			self::row( 'Articles', __( 'Featured image', 'bismika' ), sprintf( '%d articles that showed only the logo now open with a photograph (%d added to the library, each with its credit and licence)', $set, $added ) );
		}
		if ( $files['copied'] && ! $files['failed'] ) {
			Bismika_Images::remove_source();
		}
	}

	/**
	 * A picture shipped in media/ (WebP with an AVIF twin): copied into
	 * uploads when missing, and given a library record when it has none.
	 * Used by "featured" and, from 3.0.3, by "articles". Journaled.
	 *
	 * @param array $w      file (relative to media/), title, alt, caption.
	 * @param int   $parent Post a new record is attached to.
	 * @return int Attachment ID; 0 when the file is missing.
	 */
	/**
	 * 3.0.336: an article's text with its pictures in place. Each picture
	 * names the placeholder id its image block carries ("id":N, wp-image-N);
	 * the block is pointed at the attachment made for it from media/, and its
	 * address at the site's uploads folder. Used for a new article and for a
	 * refreshed one, so the refresh compares like with like.
	 */
	private static function with_pictures( $content, array $r, $post_id ) {
		if ( empty( $r['pictures'] ) ) {
			return (string) $content;
		}
		$baseurl = trailingslashit( wp_get_upload_dir()['baseurl'] );
		foreach ( (array) $r['pictures'] as $w ) {
			if ( empty( $w['file'] ) || empty( $w['id'] ) ) {
				continue;
			}
			$att = self::picture( $w, (int) $post_id );
			if ( ! $att ) {
				continue;
			}
			$old     = (int) $w['id'];
			$content = str_replace(
				array( '"id":' . $old . ',', 'wp-image-' . $old . '"', '/wp-content/uploads/' . $w['file'] ),
				array( '"id":' . $att . ',', 'wp-image-' . $att . '"', $baseurl . $w['file'] ),
				(string) $content
			);
		}
		return (string) $content;
	}

	private static function picture( array $w, $parent ) {
		global $wpdb;
		$base = trailingslashit( wp_get_upload_dir()['basedir'] );
		foreach ( array( $w['file'], preg_replace( '/\.webp$/', '.avif', $w['file'] ) ) as $rel ) {
			$from = BISMIKA_DIR . '/media/' . $rel;
			if ( ! file_exists( $base . $rel ) && file_exists( $from ) ) {
				wp_mkdir_p( dirname( $base . $rel ) );
				@copy( $from, $base . $rel ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			}
		}
		$att = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value = %s LIMIT 1", $w['file'] ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( ! $att && file_exists( $base . $w['file'] ) ) {
			$size = wp_getimagesize( $base . $w['file'] );
			$att  = (int) wp_insert_attachment( wp_slash( array(
				'post_title'     => $w['title'],
				'post_excerpt'   => $w['caption'] ?? '',
				'post_name'      => sanitize_title( basename( $w['file'], '.webp' ) ),
				'post_mime_type' => 'image/webp',
				'post_status'    => 'inherit',
				'guid'           => trailingslashit( wp_get_upload_dir()['baseurl'] ) . $w['file'],
			) ), false, (int) $parent, false );
			if ( $att ) {
				self::$journal->created_post( $att );
				update_post_meta( $att, '_wp_attached_file', $w['file'] );
				update_post_meta( $att, '_wp_attachment_image_alt', wp_slash( $w['alt'] ) );
				update_post_meta( $att, '_wp_attachment_metadata', array(
					'width'  => $size ? (int) $size[0] : 0,
					'height' => $size ? (int) $size[1] : 0,
					'file'   => $w['file'],
					'sizes'  => array(),
				) );
			}
		}
		/* 3.0.15: how the picture sits in the theme's frames (fit, focus, background). */
		if ( $att && ! empty( $w['frame'] ) && is_array( $w['frame'] ) ) {
			$frame = function_exists( 'bismika_frame_clean' ) ? bismika_frame_clean( $w['frame'] ) : array();
			if ( $frame && get_post_meta( $att, '_bismika_frame', true ) !== $frame ) {
				self::$journal->record_meta( $att, '_bismika_frame' );
				update_post_meta( $att, '_bismika_frame', $frame );
			}
		}
		/*
		 * 3.0.27: the picture's credit, licence, source and creator (shown in
		 * the caption and the ImageObject), and a caption corrected since the
		 * picture was added: changed only while it still reads as one of the
		 * captions listed in caption_was, so an editor's own caption stays.
		 */
		if ( $att ) {
			foreach ( array( 'credit' => '_bismika_credit', 'license' => '_bismika_license', 'source' => '_bismika_source', 'creator' => '_bismika_creator' ) as $key => $meta ) {
				if ( isset( $w[ $key ] ) && '' !== (string) $w[ $key ] && (string) get_post_meta( $att, $meta, true ) !== (string) $w[ $key ] ) {
					self::$journal->record_meta( $att, $meta );
					update_post_meta( $att, $meta, wp_slash( (string) $w[ $key ] ) );
				}
			}
			if ( ! empty( $w['caption_was'] ) && isset( $w['caption'] ) ) {
				$now = (string) get_post_field( 'post_excerpt', $att );
				if ( $now !== (string) $w['caption'] && in_array( $now, (array) $w['caption_was'], true ) ) {
					global $wpdb;
					self::$journal->record_post_raw( $att, array( 'post_excerpt' ) );
					$wpdb->update( $wpdb->posts, array( 'post_excerpt' => (string) $w['caption'] ), array( 'ID' => $att ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( $att );
					self::row( 'Pictures', __( 'Caption', 'bismika' ), sprintf( '%1$s: “%2$s”', $w['title'], $w['caption'] ) );
				}
			}
		}
		return $att;
	}

	/**
	 * 3.0.2: article addresses over 60 characters are shortened to the
	 * names in inc/data/slugs.json. WordPress keeps each old name as
	 * _wp_old_slug, from which the "redirects" step (run after this one)
	 * writes a 301 into Rank Math. Links to the old addresses inside other
	 * articles are pointed at the new ones, so readers and search engines
	 * never pass through a redirect from the site's own pages. Journaled.
	 */
	/** An address cut to its keywords: leading a, an, the and small words dropped, whole words, 35 characters or fewer. */
	private static function short_slug( $slug ) {
		$stop = array( 'a', 'an', 'the', 'of', 'and', 'to', 'in', 'for', 'is', 'are', 'was', 'were', 'be', 'that', 'this', 'with', 'by', 'on', 'at', 'as', 'its', 'their', 'his', 'her' );
		$out  = '';
		foreach ( explode( '-', $slug ) as $i => $w ) {
			if ( '' === $w || in_array( $w, $stop, true ) ) {
				continue;
			}
			if ( strlen( $out ) + strlen( $w ) + ( '' === $out ? 0 : 1 ) > 35 ) {
				break;
			}
			$out .= ( '' === $out ? '' : '-' ) . $w;
		}
		return '' === $out ? substr( $slug, 0, 35 ) : $out;
	}

	private static function slugs() {
		$file = BISMIKA_DIR . '/inc/data/slugs.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['slugs'] ) || ! is_array( $data['slugs'] ) ) {
			return;
		}
		global $wpdb;
		$types   = defined( 'BISMIKA_VIDEO' ) ? array( 'post', 'page', BISMIKA_VIDEO ) : array( 'post', 'page' );
		$renamed = array();
		$taken   = array();
		/* 3.0.177: a chain (a → b, b → c) goes straight to its last address, so a post left at b still reaches c. */
		$map = array();
		foreach ( $data['slugs'] as $o => $n ) {
			$map[ sanitize_title( $o ) ] = sanitize_title( $n );
		}
		foreach ( $map as $o => $n ) {
			$hops = 0;
			while ( isset( $map[ $n ] ) && $map[ $n ] !== $n && $hops++ < 10 ) {
				$n = $map[ $n ];
			}
			$map[ $o ] = $n;
		}
		/* 3.0.258: an address that begins with a, an or the loses that word (owner's rule), whether or not slugs.json names it. */
		$lead = $wpdb->get_col( "SELECT post_name FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','future','draft','pending','private') AND post_name REGEXP '^(a|an|the)-[a-z0-9]'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( (array) $lead as $o ) {
			$n = isset( $map[ $o ] ) ? $map[ $o ] : $o;
			if ( preg_match( '/^(?:a|an|the)-(.+)$/', $n, $m ) ) {
				$map[ $o ] = $m[1];
			}
		}
		/* 3.0.283: no address stays over 60 characters; one slugs.json does not name is cut to its keywords (35 characters or fewer). */
		$over = $wpdb->get_col( "SELECT post_name FROM {$wpdb->posts} WHERE post_type IN ('post','page','bismika_video') AND post_status IN ('publish','future','draft','pending','private') AND CHAR_LENGTH(post_name) > 60" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( (array) $over as $o ) {
			if ( ! isset( $map[ $o ] ) || strlen( $map[ $o ] ) > 60 ) {
				$map[ $o ] = self::short_slug( $o );
			}
		}
		/* 3.0.179: an address an article seed claims (inc/data/articles/) belongs to that article and is never renamed away. */
		$seeded = array();
		foreach ( (array) glob( BISMIKA_DIR . '/inc/data/articles/*.json' ) as $seed ) {
			$sd = json_decode( (string) file_get_contents( $seed ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			foreach ( (array) ( $sd['posts'] ?? array() ) as $r ) {
				if ( ! empty( $r['slug'] ) && ! empty( $r['own_slug'] ) ) {
					$seeded[ sanitize_title( (string) $r['slug'] ) ] = (string) ( $r['title'] ?? '' );
				}
			}
		}
		foreach ( $map as $old => $new ) {
			if ( isset( $seeded[ $old ] ) ) {
				$p = get_page_by_path( $old, OBJECT, $types );
				if ( $p && get_the_title( $p ) === $seeded[ $old ] ) {
					continue;
				}
			}
			$post = get_page_by_path( $old, OBJECT, $types );
			if ( ! $post || $old === $new || strlen( $new ) > 60 ) {
				continue;
			}
			$other = get_page_by_path( $new, OBJECT, $types );
			if ( $other && (int) $other->ID !== (int) $post->ID ) {
				$taken[] = $new;
				continue;
			}
			self::$journal->record_post( $post->ID );
			self::$journal->record_meta( $post->ID, '_wp_old_slug' );
			/* Straight in the table, so the article keeps its "updated" date; the old name is kept as WordPress would. */
			$wpdb->update( $wpdb->posts, array( 'post_name' => $new ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			if ( ! in_array( $old, (array) get_post_meta( $post->ID, '_wp_old_slug' ), true ) ) {
				add_post_meta( $post->ID, '_wp_old_slug', $old );
			}
			delete_post_meta( $post->ID, '_wp_old_slug', $new );
			clean_post_cache( $post->ID );
			$renamed[ $old ] = $new;
		}

		/* Links to the old addresses in other articles and pages. */
		if ( $renamed ) {
			$home = preg_quote( untrailingslashit( preg_replace( '~^https?:~', '', home_url() ) ), '~' );
			$alt  = implode( '|', array_map( static function ( $s ) {
				return preg_quote( $s, '~' );
			}, array_keys( $renamed ) ) );
			$re   = '~(href=["\'](?:(?:https?:)?' . $home . ')?/(?:[a-z0-9-]+/)*)(' . $alt . ')(/?["\'#?])~i';
			$like = array_map( static function ( $s ) use ( $wpdb ) {
				return $wpdb->prepare( 'post_content LIKE %s', '%' . $wpdb->esc_like( $s ) . '%' );
			}, array_keys( $renamed ) );
			$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page','bismika_video') AND post_status IN ('publish','future','draft','private') AND (" . implode( ' OR ', $like ) . ')' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
			foreach ( $ids as $id ) {
				$content = (string) get_post_field( 'post_content', $id, 'raw' );
				$n       = 0;
				$fixed   = preg_replace_callback( $re, static function ( $m ) use ( $renamed, &$n ) {
					$n++;
					return $m[1] . $renamed[ strtolower( $m[2] ) ] . $m[3];
				}, $content );
				if ( $n && $fixed !== $content ) {
					self::$journal->record_post_raw( (int) $id, array( 'post_content' ) );
					$wpdb->update( $wpdb->posts, array( 'post_content' => $fixed ), array( 'ID' => (int) $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( (int) $id );
					$links += $n;
				}
			}
			delete_transient( 'bismika_redirect_rules' );
		}
		self::row( 'Articles', __( 'Addresses', 'bismika' ), sprintf( '%1$d addresses shortened, each with a 301 from the old one; %2$d links in articles updated', count( $renamed ), $links ) );
		if ( $taken ) {
			self::row( 'Articles', __( 'Addresses', 'bismika' ), sprintf( 'Left as they were, the shorter name being in use: %s', implode( ', ', $taken ) ) );
		}
		if ( $renamed ) {
			bismika_rm_sitemap_flush(); // 3.0.310: the sitemap lists the new addresses.
		}
	}

	/**
	 * 3.0.2: new articles from inc/data/articles/*.json, each file once.
	 * An article whose address is already taken is left alone. Its subjects
	 * and tags are set (a "Start here" tag puts it in a reader guide), its
	 * featured image is one already in the library, and a short "Further
	 * reading" line pointing to it is added to the related articles named
	 * in "crosslinks". Journaled.
	 */
	/**
	 * 3.0.299: Wood Chopped Down and Missionary Belligerence, each at its own
	 * address and published (owner's order, 11 December 2026). Each post is
	 * found by its seed's title, whatever its status or address: one in the
	 * Trash is restored, Wood Chopped Down leaves /missionary-belligerence/
	 * if it still holds it, and Missionary Belligerence, if missing, is made
	 * again by the articles step that runs next. Journaled.
	 */
	private static function own_addresses() {
		global $wpdb;
		$want = array(
			'wood-chopped-down'       => array( 'file' => '2026-12-wood-chopped-down.json', 'date' => '' ),
			'missionary-belligerence' => array( 'file' => '2026-12-missionary-belligerence.json', 'date' => '2026-12-08 00:00:00' ),
		);
		$done = array();
		foreach ( $want as $slug => $w ) {
			$seed  = json_decode( (string) file_get_contents( BISMIKA_DIR . '/inc/data/articles/' . $w['file'] ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			$title = (string) ( $seed['posts'][0]['title'] ?? '' );
			if ( '' === $title ) {
				continue;
			}
			/* The post of that title, a published one first, one in the Trash last; failing that, the one at the address or under it as an old slug. */
			$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_title = %s ORDER BY ( post_status = 'publish' ) DESC, ( post_status = 'trash' ) ASC, ID ASC LIMIT 1", $title ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			if ( ! $id ) {
				$head = strtok( $title, ':' );
				$id   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT p.ID FROM {$wpdb->posts} p LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_wp_old_slug' WHERE p.post_type = 'post' AND p.post_title LIKE %s AND ( p.post_name IN ( %s, %s ) OR m.meta_value = %s ) ORDER BY ( p.post_status = 'publish' ) DESC, p.ID ASC LIMIT 1", $wpdb->esc_like( $head ) . '%', $slug, $slug . '__trashed', $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			}
			if ( ! $id ) {
				/* Not on the site: the articles step makes it from its seed. */
				$applied = (array) get_option( 'bismika_articles_applied', array() );
				$batch   = basename( $w['file'], '.json' );
				if ( in_array( $batch, $applied, true ) ) {
					self::$journal->record_option( 'bismika_articles_applied' );
					update_option( 'bismika_articles_applied', array_values( array_diff( $applied, array( $batch ) ) ), false );
				}
				continue;
			}
			$post = get_post( $id );
			self::$journal->record_post( $id );
			self::$journal->record_post_raw( $id, array( 'post_name', 'post_status', 'post_date', 'post_date_gmt' ) );
			self::$journal->record_meta( $id, '_wp_old_slug' );
			if ( 'trash' === $post->post_status ) {
				wp_untrash_post( $id );
				$post = get_post( $id );
			}
			/* Wood Chopped Down goes first, so it has left /missionary-belligerence/ before that article is placed. */
			$holder = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_name = %s AND post_type IN ('post','page') AND post_status <> 'trash' AND ID <> %d LIMIT 1", $slug, $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			if ( $holder ) {
				self::row( 'Error', $title, sprintf( 'Left as it is: /%1$s/ is held by post %2$d', $slug, $holder ) );
				continue;
			}
			$set = array( 'post_name' => $slug, 'post_status' => 'publish' );
			if ( '' !== $w['date'] && 'publish' !== $post->post_status ) {
				$set['post_date']     = $w['date'];
				$set['post_date_gmt'] = get_gmt_from_date( $w['date'] );
			}
			if ( $post->post_name !== $slug && '' !== $post->post_name && false === strpos( $post->post_name, '__trashed' ) && ! in_array( $post->post_name, (array) get_post_meta( $id, '_wp_old_slug' ), true ) ) {
				add_post_meta( $id, '_wp_old_slug', $post->post_name );
			}
			/* Straight in the table, so the article keeps its "updated" date. */
			$wpdb->update( $wpdb->posts, $set, array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			delete_post_meta( $id, '_wp_old_slug', $slug );
			/* Wood Chopped Down no longer claims the other article's address. */
			delete_post_meta( $id, '_wp_old_slug', 'wood-chopped-down' === $slug ? 'missionary-belligerence' : 'wood-chopped-down' );
			clean_post_cache( $id );
			$done[] = '/' . $slug . '/';
		}
		delete_transient( 'bismika_redirect_rules' );
		if ( $done ) {
			self::row( 'Articles', __( 'Own addresses', 'bismika' ), sprintf( '%1$d published at their own addresses: %2$s', count( $done ), implode( ', ', $done ) ) );
			bismika_rm_sitemap_flush(); // 3.0.310.
		}
	}

	private static function articles() {
		global $wpdb;
		$dir   = BISMIKA_DIR . '/inc/data/articles';
		$files = is_dir( $dir ) ? glob( $dir . '/*.json' ) : array();
		if ( ! $files ) {
			return;
		}
		sort( $files );
		global $wpdb;
		$applied = (array) get_option( 'bismika_articles_applied', array() );
		self::$journal->record_option( 'bismika_articles_applied' );
		$find = static function ( $slug ) use ( $wpdb ) {
			$post = get_page_by_path( $slug, OBJECT, 'post' );
			if ( ! $post ) {
				$id   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_old_slug' AND meta_value = %s LIMIT 1", $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$post = $id ? get_post( $id ) : null;
			}
			return ( $post && 'publish' === $post->post_status ) ? $post : null;
		};
		/* 3.0.310: articles that schedule.json dates are published by the `schedule` step, not here. */
		$sched     = json_decode( (string) file_get_contents( BISMIKA_DIR . '/inc/data/schedule.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$scheduled = array_keys( (array) ( $sched['posts'] ?? array() ) );
		$published = array();
		foreach ( $files as $file ) {
			self::sub( count( $files ) );
			$batch = basename( $file, '.json' );
			$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( empty( $data['posts'] ) ) {
				continue;
			}
			/* 3.0.229: a batch already applied is read again only for posts marked 'refresh'. */
			if ( in_array( $batch, $applied, true ) ) {
				$data['posts'] = array_values( array_filter( $data['posts'], function ( $r ) { return ! empty( $r['refresh'] ); } ) );
				if ( ! $data['posts'] ) {
					continue;
				}
			}
			foreach ( $data['posts'] as $r ) {
				/* 3.0.179: 'own_slug' claims the address exactly, even one an older article once had (slugs.json, _wp_old_slug). */
				$own_slug = ! empty( $r['own_slug'] );
				$found = $own_slug ? get_page_by_path( (string) $r['slug'], OBJECT, array( 'post', 'page' ) ) : bismika_post_by_slug( (string) $r['slug'], array( 'post', 'page' ) );
				/* 3.0.180: a seed draft never published is refreshed from the seed when the seed's text has changed. */
				if ( $found && $own_slug && 'draft' === get_post_status( $found ) && ( $r['status'] ?? '' ) === 'draft' && $found->post_title === $r['title'] && $found->post_content !== $r['content'] ) {
					wp_update_post( wp_slash( array( 'ID' => $found->ID, 'post_content' => $r['content'], 'post_excerpt' => (string) ( $r['excerpt'] ?? '' ) ) ) );
					foreach ( (array) ( $r['meta'] ?? array() ) as $mk => $mv ) {
						update_post_meta( $found->ID, $mk, wp_slash( $mv ) );
					}
					self::row( 'Articles', $r['title'], 'Draft refreshed from the seed' );
					continue;
				}
				/* 3.0.229: a post marked 'refresh' takes the file's revised text, title and meta, whatever its status. */
				if ( $found && $own_slug && ! empty( $r['refresh'] ) && 'trash' !== get_post_status( $found ) ) {
					/* 3.0.336: the refreshed text carries its pictures too, as a new article's does. */
					$text = self::with_pictures( (string) $r['content'], $r, $found->ID );
					if ( $found->post_content !== $text || $found->post_title !== $r['title'] ) {
						self::$journal->record_post( $found->ID );
						wp_update_post( wp_slash( array( 'ID' => $found->ID, 'post_title' => $r['title'], 'post_content' => $text, 'post_excerpt' => (string) ( $r['excerpt'] ?? '' ) ) ) );
						self::row( 'Articles', $r['title'], 'Revised text applied' );
					}
					/*
					 * 3.0.266: the meta is written slashed, as WordPress unslashes it;
					 * unslashed, the backslashes in the notes' JSON were stripped and the
					 * notes vanished from the page. A stored value that differs from the
					 * file's (a broken one included) is put right on every run.
					 */
					foreach ( (array) ( $r['meta'] ?? array() ) as $mk => $mv ) {
						if ( get_post_meta( $found->ID, $mk, true ) !== $mv ) {
							self::$journal->record_meta( $found->ID, $mk );
							update_post_meta( $found->ID, $mk, wp_slash( $mv ) );
							if ( 'footnotes' === $mk ) {
								self::row( 'Articles', $r['title'], 'Notes restored' );
							}
						}
					}
					/*
					 * 3.0.310: a seed marked 'publish' publishes the draft or pending
					 * post it finds at its address. The text alone was refreshed, so
					 * Wood Chopped Down stayed a draft and /wood-chopped-down/ was not
					 * found. A seed dated ahead, or dated by schedule.json, is left to
					 * WordPress and the `schedule` step.
					 */
					$when = (string) ( $r['date'] ?? '' );
					if ( 'publish' === ( $r['status'] ?? 'publish' ) && in_array( get_post_status( $found ), array( 'draft', 'pending' ), true )
						&& ! in_array( (string) $r['slug'], $scheduled, true )
						&& ( '' === $when || strtotime( get_gmt_from_date( $when ) . ' UTC' ) <= time() ) ) {
						self::$journal->record_post_raw( $found->ID, array( 'post_status', 'post_date', 'post_date_gmt' ) );
						$set = array( 'ID' => $found->ID, 'post_status' => 'publish' );
						if ( '' !== $when ) {
							$set['post_date']     = $when;
							$set['post_date_gmt'] = get_gmt_from_date( $when );
							$set['edit_date']     = true;
						}
						wp_update_post( $set );
						$published[] = '/' . $found->post_name . '/';
					}
					continue;
				}
				if ( $found ) {
					self::row( 'Articles', $r['title'], 'Already on the site; left as it is' );
					continue;
				}
				$args = array(
					'post_type'      => 'post',
					'post_status'    => in_array( $r['status'] ?? 'publish', array( 'publish', 'draft', 'pending' ), true ) ? ( $r['status'] ?? 'publish' ) : 'draft',
					'post_title'     => $r['title'],
					'post_name'      => $own_slug ? sanitize_title( (string) $r['slug'] ) : bismika_slug_now( (string) $r['slug'] ),
					'post_excerpt'   => $r['excerpt'],
					'post_content'   => $r['content'],
					'post_author'    => (int) ( get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID' ) )[0] ?? 1 ),
					'comment_status' => 'open',
					'ping_status'    => 'closed',
				);
				/*
				 * 3.0.38: an article may be dated ahead, so a series appears on its own
				 * calendar. `date` (site time) with `date_gmt` publishes on that day;
				 * `release` counts days from the moment Site Setup runs, as the seed does.
				 * A date already past publishes at once.
				 */
				if ( ! empty( $r['date'] ) ) {
					$gmt  = ! empty( $r['date_gmt'] ) ? $r['date_gmt'] : get_gmt_from_date( (string) $r['date'] );
					$args = array_merge( $args, array(
						/* 3.0.106: a file marked as a draft stays a draft, whatever its date. */
						'post_status'   => 'draft' === ( $r['status'] ?? '' ) ? 'draft' : ( strtotime( $gmt . ' UTC' ) > time() ? 'future' : 'publish' ),
						'post_date'     => $r['date'],
						'post_date_gmt' => $gmt,
					) );
				} elseif ( isset( $r['release'] ) && is_array( $r['release'] ) && class_exists( 'Bismika_Seed' ) ) {
					$args = array_merge( $args, Bismika_Seed::release_dates( $r['release'] ) );
				}
				$id = wp_insert_post( wp_slash( $args ), true );
				if ( is_wp_error( $id ) || ! $id ) {
					self::row( 'Articles', $r['title'], 'Not saved: ' . ( is_wp_error( $id ) ? $id->get_error_message() : 'unknown error' ) );
					continue;
				}
				self::$journal->created_post( $id );
				/*
				 * 3.0.47: an older article republished, revised: `date` is the day it
				 * first appeared and `modified` ("now", or a date in site time) the
				 * day of this revision. WordPress would otherwise give a backdated
				 * post the same day for both.
				 */
				if ( ! empty( $r['modified'] ) ) {
					$mod = 'now' === $r['modified'] ? current_time( 'mysql' ) : (string) $r['modified'];
					$wpdb->update( $wpdb->posts, array( 'post_modified' => $mod, 'post_modified_gmt' => get_gmt_from_date( $mod ) ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( $id );
				}

				foreach ( (array) ( $r['terms'] ?? array() ) as $tax => $names ) {
					$ids = array();
					foreach ( (array) $names as $name ) {
						$term = 'category' === $tax ? get_term_by( 'slug', $name, $tax ) : get_term_by( 'name', $name, $tax );
						if ( ! $term && 'post_tag' === $tax ) {
							$made = wp_insert_term( $name, $tax );
							if ( ! is_wp_error( $made ) ) {
								self::$journal->created_term( (int) $made['term_id'], $tax );
								$term = get_term( (int) $made['term_id'], $tax );
							} elseif ( 'term_exists' === $made->get_error_code() ) {
								/* The same tag under another case or spelling of its quote marks. */
								$term = get_term( (int) $made->get_error_data(), $tax );
							}
						}
						if ( $term && ! is_wp_error( $term ) ) {
							$ids[] = (int) $term->term_id;
						}
					}
					if ( $ids ) {
						wp_set_object_terms( $id, $ids, $tax );
						if ( 'category' === $tax ) {
							update_post_meta( $id, 'rank_math_primary_category', $ids[0] );
						}
					}
				}
				foreach ( (array) ( $r['meta'] ?? array() ) as $key => $value ) {
					if ( '_bismika_thumb_slug' === $key ) {
						$att = get_posts( array( 'post_type' => 'attachment', 'name' => sanitize_title( (string) $value ), 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids' ) );
						if ( $att ) {
							set_post_thumbnail( $id, (int) $att[0] );
						}
						continue;
					}
					if ( '' !== $value ) {
						update_post_meta( $id, $key, wp_slash( $value ) );
					}
				}

				/* 3.0.3: a picture of its own, shipped in media/. */
				if ( ! empty( $r['featured']['file'] ) ) {
					$att = self::picture( $r['featured'], (int) $id );
					if ( $att ) {
						set_post_thumbnail( $id, $att );
					}
				}

				/*
				 * 3.0.13: pictures inside the text, shipped in media/. Each
				 * names the placeholder id its image block carries ("id":N,
				 * wp-image-N); the block is pointed at the attachment made
				 * for it, and its address at the site's uploads folder.
				 */
				if ( ! empty( $r['pictures'] ) ) {
					$content = self::with_pictures( (string) get_post_field( 'post_content', $id ), $r, $id );
					$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( $id );
				}

				/* "Further reading" in the related articles, before their notes. */
				$linked = 0;
				$url    = (string) get_permalink( $id );
				foreach ( (array) ( $r['crosslinks'] ?? array() ) as $slug => $line ) {
					$other = $find( $slug );
					if ( ! $other || false !== strpos( $other->post_content, '/' . $r['slug'] . '/' ) ) {
						continue;
					}
					$content = (string) $other->post_content;
					$list_at = strrpos( $content, 'bismika-further-list' );
					$list_end = false !== $list_at ? strpos( $content, '</ul>', $list_at ) : false;
					if ( false !== $list_end ) {
						/* The article already ends with a "Further reading" list: the new article joins it. */
						$item    = '<a href="' . esc_url( $url ) . '">' . esc_html( $r['title'] ) . '</a>';
						$item    = false !== strpos( substr( $content, $list_at, $list_end - $list_at ), '<!-- wp:list-item' ) ? "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->" : '<li>' . $item . "</li>\n";
						$content = substr( $content, 0, $list_end ) . $item . substr( $content, $list_end );
					} else {
						/* 3.0.49: no list yet, so the new article starts one: a plain title, no announced line. */
						require_once __DIR__ . '/optimise.php'; // 3.0.86: loaded by another step only, so this failed when run alone.
						$block   = bismika_opt_further_html( __( 'Further reading', 'bismika' ), array( array( $url, $r['title'] ) ), array(), has_blocks( $content ) ) . "\n\n";
						$at      = strrpos( $content, '<!-- wp:footnotes' );
						$content = false !== $at ? substr( $content, 0, $at ) . $block . substr( $content, $at ) : rtrim( $content ) . "\n\n" . $block;
					}
					self::$journal->record_post_raw( $other->ID, array( 'post_content' ) );
					$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $other->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( $other->ID );
					$linked++;
				}
				self::row( 'Articles', $r['title'], sprintf( 'Published at %1$s; linked from %2$d related articles', $url, $linked ) );
			}
			$applied[] = $batch;
		}
		update_option( 'bismika_articles_applied', array_values( array_unique( $applied ) ), false );
		if ( $published ) {
			delete_transient( 'bismika_redirect_rules' );
			self::row( 'Articles', __( 'Drafts published', 'bismika' ), sprintf( '%1$d published from their seeds: %2$s', count( $published ), implode( ', ', $published ) ) );
			bismika_rm_sitemap_flush();
		}
	}

	/**
	 * 3.0.2: every library image gets a description (alt text) when it has
	 * none or only a file name: a title that reads as words, or the file's
	 * descriptive name
	 * (bismika_alt_for_attachment()). Journaled.
	 */
	private static function alts() {
		global $wpdb;
		$rows = $wpdb->get_results( "SELECT p.ID AS id, m.meta_value AS alt FROM {$wpdb->posts} p LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_wp_attachment_image_alt' WHERE p.post_type = 'attachment' AND p.post_mime_type LIKE 'image/%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$ids  = array();
		foreach ( $rows as $r ) {
			/* None, or only a file name ("sura-fatiha.png"). */
			if ( null === $r->alt || '' === trim( (string) $r->alt ) || ( function_exists( 'bismika_alt_is_poor' ) && bismika_alt_is_poor( $r->alt ) ) ) {
				$ids[] = (int) $r->id;
			}
		}
		$n = 0;
		foreach ( $ids as $id ) {
			$alt = function_exists( 'bismika_alt_for_attachment' ) ? bismika_alt_for_attachment( (int) $id ) : '';
			if ( '' === $alt ) {
				continue;
			}
			self::$journal->record_meta( (int) $id, '_wp_attachment_image_alt' );
			update_post_meta( (int) $id, '_wp_attachment_image_alt', wp_slash( $alt ) );
			$n++;
		}
		self::row( 'Images', __( 'Descriptions', 'bismika' ), sprintf( '%1$d pictures given a description (alt text); %2$d left without one', $n, count( $ids ) - $n ) );
		/* 3.0.173: pictures inside articles, every article (owner's order): inc/data/image-alts.json, by file name, replaces an empty, file-name or one-word alt. */
		$posts = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','future','draft','private') AND post_content LIKE '%<img%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$imgs  = 0;
		$arts  = 0;
		foreach ( array_map( 'intval', $posts ) as $id ) {
			$c = (string) get_post_field( 'post_content', $id, 'raw' );
			$k = 0;
			$x = preg_replace_callback( '~<img\b[^>]*>~i', static function ( $m ) use ( &$k ) {
				$tag = $m[0];
				$alt = preg_match( '~\bsrc=(["\'])([^"\']+)\1~i', $tag, $src ) ? bismika_alt_from_map( $src[2] ) : '';
				$has = preg_match( '~\balt=(["\'])(.*?)\1~is', $tag, $h ) ? $h[2] : '';
				if ( '' === $alt || ! bismika_alt_is_poor( $has ) ) {
					return $tag;
				}
				$k++;
				$tag = preg_replace( '~\s+alt=(["\']).*?\1~is', '', $tag );
				return preg_replace( '~^<img\b~i', '<img alt="' . esc_attr( $alt ) . '"', $tag );
			}, $c );
			if ( $k && $x !== $c ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $x ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$imgs += $k;
				$arts++;
			}
		}
		if ( $imgs ) {
			self::row( 'Images', __( 'Descriptions', 'bismika' ), sprintf( '%1$d pictures in %2$d articles given a written description', $imgs, $arts ) );
		}
	}

	/**
	 * 3.0.2: the Privacy Policy page (inc/data/pages/privacy-policy.json).
	 * The live site had only WordPress's unpublished template, so the
	 * footer and the cookie bar had nothing to link to. A missing page is
	 * created; a draft, or WordPress's own template, is replaced. A policy
	 * already published is left as it is. The page is set as the site's
	 * policy (Settings, Privacy). Journaled.
	 */
	/**
	 * 3.0.81: the Documents page (inc/data/pages/documents.json), an index of
	 * the site's PDF files. Created when missing, then left as the editor
	 * has it. Journaled.
	 */
	private static function documents_page() {
		$file = BISMIKA_DIR . '/inc/data/pages/documents.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['content'] ) || bismika_page_by_slug( (string) $data['slug'] ) ) {
			return;
		}
		$saved = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $data['title'], 'post_name' => $data['slug'], 'post_excerpt' => $data['excerpt'] ?? '', 'post_content' => $data['content'] ) ), true );
		if ( is_wp_error( $saved ) || ! $saved ) {
			self::row( 'Pages', __( 'Documents', 'bismika' ), 'Not saved' );
			return;
		}
		self::$journal->created_post( (int) $saved );
		self::row( 'Pages', __( 'Documents', 'bismika' ), sprintf( 'Published at %s: an index of the PDF files', get_permalink( (int) $saved ) ) );
	}

	/**
	 * 3.0.185: note numbers an article lacks in its text, placed after the
	 * sentence each note supports (inc/data/note-marks.json). The theme links
	 * a plain "[n]" to its note. Once per mark. Journaled.
	 */
	/**
	 * 3.0.200: the four honorifics for God in turn after "Allah" in the own
	 * prose of the articles written by Mohd Elfie Nieshaem Juferi or the
	 * Bismika Allahuma Team (inc/site-setup/god-honorifics.php), and hadith
	 * references linked whole, like a Bible reference. Guest articles are
	 * left as written (owner's rule). Content and notes; journaled; the
	 * articles keep their "updated" dates.
	 */
	private static function god_honorifics() {
		global $wpdb;
		if ( ! function_exists( 'bismika_god_honorifics_content' ) ) {
			return;
		}
		/* 3.0.246: every writer but the non-Muslims listed in honorific-writers.json (owner's rule, 2026-12-04). */
		$hw    = json_decode( (string) @file_get_contents( BISMIKA_DIR . '/inc/data/honorific-writers.json' ), true ); // phpcs:ignore
		$skipw = array_map( 'strtolower', (array) ( $hw['non_muslim_writers'] ?? array() ) );
		$skips = (array) ( $hw['non_muslim_slugs'] ?? array() );
		$ids   = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status NOT IN ('trash','auto-draft','inherit')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$marks = 0;
		$links = 0;
		$posts = 0;
		$lig   = '/[' . implode( '', bismika_god_ligatures() ) . ']/u';
		foreach ( $ids as $id ) {
			self::sub( count( $ids ) );
			$id    = (int) $id;
			$names = array_filter( array_map( 'trim', preg_split( '/,|&/', strtolower( (string) get_post_meta( $id, BISMIKA_AUTHOR_META, true ) ) ) ) );
			$old = (string) get_post_field( 'post_content', $id, 'raw' );
			if ( array_intersect( $names, $skipw ) || in_array( get_post_field( 'post_name', $id ), $skips, true ) ) {
				/* Marks put on a non-Muslim writer's text by an earlier run come off. */
				$clean = preg_replace( '/ ?[' . implode( '', bismika_god_ligatures() ) . ']/u', '', $old );
				if ( $clean !== $old ) {
					self::$journal->record_post_raw( $id, array( 'post_content' ) );
					$wpdb->update( $wpdb->posts, array( 'post_content' => $clean ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( $id );
				}
				continue;
			}
			$new = bismika_reference_links_content( bismika_god_honorifics_content( $old ) );
			if ( $new !== $old ) {
				$marks += max( 0, preg_match_all( $lig, $new ) - preg_match_all( $lig, $old ) );
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$posts++;
			}
			$notes = (string) get_post_meta( $id, 'footnotes', true );
			if ( '' !== $notes && false !== strpos( $notes, 'shamela' ) ) {
				$list = json_decode( $notes, true );
				if ( is_array( $list ) ) {
					$changed = false;
					foreach ( $list as &$n ) {
						if ( isset( $n['content'] ) && is_string( $n['content'] ) ) {
							$w = bismika_reference_links_whole( $n['content'] );
							if ( $w !== $n['content'] ) {
								$n['content'] = $w;
								$changed      = true;
							}
						}
					}
					unset( $n );
					if ( $changed ) {
						self::$journal->record_meta( $id, 'footnotes' );
						update_post_meta( $id, 'footnotes', wp_slash( wp_json_encode( $list, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
					}
				}
			}
		}
		if ( $posts ) {
			self::row( 'Articles', __( 'Honorifics for God', 'bismika' ), sprintf( '%1$d honorifics for God added in turn in %2$d articles by the site\'s own writers; references to hadith linked whole', $marks, $posts ) );
		}
	}

	private static function note_marks() {
		$file = BISMIKA_DIR . '/inc/data/note-marks.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		global $wpdb;
		$done = 0;
		foreach ( (array) ( $data['marks'] ?? array() ) as $m ) {
			$post = bismika_post_by_slug( (string) $m['slug'], array( 'post', 'page' ) );
			if ( ! $post ) {
				continue;
			}
			$c     = (string) $post->post_content;
			$after = (string) $m['after'];
			$mark  = (string) $m['mark'];
			$at    = strpos( $c, $after );
			if ( false === $at || substr( $c, $at + strlen( $after ), strlen( $mark ) ) === $mark ) {
				continue;
			}
			$n = substr( $c, 0, $at + strlen( $after ) ) . $mark . substr( $c, $at + strlen( $after ) );
			self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $post->ID );
			$done++;
		}
		self::row( 'Note numbers', 'Articles', $done ? sprintf( '%d placed', $done ) : 'Nothing to place' );
	}

	/**
	 * 3.0.169: every hadith outside al-Bukhari and Muslim carries its
	 * grading (owner's rule). inc/data/hadith-grades.json lists, per
	 * article, the citation and the grading checked against the
	 * collection; this adds "(grading)" after the citation in the text
	 * and the footnotes, once. An entry with `from` and `to` instead
	 * rewrites a note whose grading is given in words. Articles and pages
	 * only. Journaled.
	 */
	public static function hadith_grade_apply( $t, array $g ) {
		if ( isset( $g['from'], $g['to'] ) ) {
			return ( false === strpos( $t, (string) $g['to'] ) ) ? str_replace( (string) $g['from'], (string) $g['to'], $t ) : $t;
		}
		$tag   = '(?:<[^>]+>)*';
		$parts = preg_split( '~(\s+|,)~u', (string) $g['coll'], -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
		$coll  = '';
		foreach ( $parts as $w ) {
			if ( ',' === $w ) {
				$coll .= ',';
			} elseif ( '' === trim( $w ) ) {
				$coll .= '\s*';
			} else {
				$coll .= $tag . preg_quote( $w, '~' ) . $tag;
			}
		}
		$re = '~((?>' . $coll . ',?\s' . $tag . '(?:<a [^>]*>)?(?:hadith |ḥadīth )?nos?\.\s(?:<a [^>]*>)?' . preg_quote( (string) $g['num'], '~' ) . '(?:</a>)?(?:[–-](?:<a [^>]*>)?\d+(?:</a>)?)?(?:</a>)?))(?!(?:</a>)?\s\((?:al-|the <em>Musnad))~u';
		return (string) preg_replace( $re, '$1 (' . $g['grade'] . ')', (string) $t, 1 );
	}

	private static function hadith_grades() {
		$file = BISMIKA_DIR . '/inc/data/hadith-grades.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['grades'] ) ) {
			return;
		}
		global $wpdb;
		$done = 0;
		foreach ( (array) $data['grades'] as $g ) {
			$post = bismika_post_by_slug( (string) $g['slug'], array( 'post', 'page' ) );
			if ( ! $post ) {
				continue;
			}
			// Guest articles are left as their writers gave them (owner's rule).
			$names = array_filter( array_map( 'trim', preg_split( '/,|&/', strtolower( (string) get_post_meta( $post->ID, BISMIKA_AUTHOR_META, true ) ) ) ) );
			if ( $names && array_diff( $names, array( 'mohd elfie nieshaem juferi', 'bismika allahuma team' ) ) ) {
				continue;
			}
			$c = (string) $post->post_content;
			$n = self::hadith_grade_apply( $c, $g );
			if ( $n !== $c ) {
				self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $post->ID );
				$done++;
				continue;
			}
			$f     = (string) get_post_meta( $post->ID, 'footnotes', true );
			$notes = '' !== $f ? json_decode( $f, true ) : null;
			if ( ! is_array( $notes ) ) {
				continue;
			}
			foreach ( $notes as $k => $note ) {
				$x = self::hadith_grade_apply( (string) ( $note['content'] ?? '' ), $g );
				if ( $x !== ( $note['content'] ?? '' ) ) {
					$notes[ $k ]['content'] = $x;
					self::$journal->record_meta( $post->ID, 'footnotes' );
					update_post_meta( $post->ID, 'footnotes', wp_slash( wp_json_encode( $notes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
					clean_post_cache( $post->ID );
					$done++;
					break;
				}
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Hadith', 'bismika' ), sprintf( '%d hadith citations given their grading', $done ) );
		}
	}

	/**
	 * 3.0.119: the library or hadith site a source was read on is linked,
	 * never named (owner's rule). In every article's text and footnotes,
	 * "…, via <a>sunnah.com</a>" becomes a link on the cited words, a link
	 * whose text is a site's address takes the citation before it as its
	 * text, and "Hadith numbers follow sunnah.com" reads "Hadith are cited
	 * by their standard numbers". Journaled.
	 */
	public static function source_names_clean( $t ) {
		if ( '' === (string) $t || ! preg_match( '~shamela\.ws|sunnah\.com|quran\.com|dorar\.net~i', (string) $t ) ) {
			return $t;
		}
		$d = '(?:[a-z]+\.)?(?:shamela\.ws|sunnah\.com|quran\.com|surahquran\.com|dorar\.net)[^<]*';
		$t = preg_replace_callback( '~([^,;.()<>]+?)[,;] (?:via )?<a href="([^"]+)"( rel="[^"]*")?>' . $d . '</a>~u', static function ( $m ) {
			return '<a href="' . $m[2] . '"' . ( '' !== $m[3] ? $m[3] : ' rel="noopener"' ) . '>' . trim( $m[1] ) . '</a>';
		}, $t );
		$t = preg_replace( '~(?:Arabic text at|Arabic at) <a href="([^"]+)"( rel="[^"]*")?>' . $d . '</a>~u', '<a href="$1"$2>Arabic</a>', $t );
		$t = preg_replace( '~English abridgement as published by <a href="([^"]+)"( rel="[^"]*")?>' . $d . '</a>~u', '<a href="$1"$2>English abridgement</a>', $t );
		while ( preg_match( '~[,;] via <a href="([^"]+)"[^>]*>' . $d . '</a>~u', $t, $m, PREG_OFFSET_CAPTURE ) ) {
			$head = substr( $t, 0, $m[0][1] );
			$tail = substr( $t, $m[0][1] + strlen( $m[0][0] ) );
			if ( preg_match_all( '~no\. (\d+[a-z]?)~u', $head, $nn, PREG_OFFSET_CAPTURE ) ) {
				$last = end( $nn[0] );
				$head = substr( $head, 0, $last[1] ) . '<a href="' . $m[1][0] . '" rel="noopener">' . $last[0] . '</a>' . substr( $head, $last[1] + strlen( $last[0] ) );
			}
			$t = $head . $tail;
		}
		$t = preg_replace( '~Hadith numbers follow (?:the numbering of )?sunnah\.com:~u', 'Hadith are cited by their standard numbers:', $t );
		$t = preg_replace( '~[,;] via (?:sunnah\.com|shamela\.ws|quran\.com)(?=[.;,)])~u', '', $t );
		$t = str_replace( ' as published by quran.com', '', $t );
		$t = preg_replace( '~, at (?:Quran|Sunnah|Shamela)\.(?:com|ws)(?=</a>)~u', '', $t );
		return $t;
	}

	private static function source_names() {
		global $wpdb;
		$like = "(post_content LIKE '%shamela.ws%' OR post_content LIKE '%sunnah.com%' OR post_content LIKE '%quran.com%')";
		$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','future','draft','private') AND {$like}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		/* Articles and pages only: update_post_meta() on a stored revision writes to its parent, which would put old notes back. */
		$meta = $wpdb->get_col( "SELECT m.post_id FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = 'footnotes' AND p.post_type IN ('post','page') AND p.post_status IN ('publish','future','draft','private') AND (m.meta_value LIKE '%shamela.ws%' OR m.meta_value LIKE '%sunnah.com%' OR m.meta_value LIKE '%quran.com%')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = 0;
		foreach ( array_unique( array_map( 'intval', array_merge( $ids, $meta ) ) ) as $id ) {
			$changed = false;
			$c       = (string) get_post_field( 'post_content', $id, 'raw' );
			$n       = self::source_names_clean( $c );
			if ( $n !== $c ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$changed = true;
			}
			$f     = (string) get_post_meta( $id, 'footnotes', true );
			$notes = '' !== $f ? json_decode( $f, true ) : null;
			if ( is_array( $notes ) ) {
				$touched = false;
				foreach ( $notes as $k => $note ) {
					if ( isset( $note['content'] ) ) {
						$x = self::source_names_clean( (string) $note['content'] );
						if ( $x !== $note['content'] ) {
							$notes[ $k ]['content'] = $x;
							$touched                = true;
						}
					}
				}
				if ( $touched ) {
					self::$journal->record_meta( $id, 'footnotes' );
					update_post_meta( $id, 'footnotes', wp_slash( wp_json_encode( $notes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
					$changed = true;
				}
			}
			if ( $changed ) {
				clean_post_cache( $id );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Sources', 'bismika' ), sprintf( '%d articles: source sites linked, not named', $done ) );
		}
	}

	/**
	 * 3.0.133: a modern year is written plain ("November 2026", not "November
	 * 2026 CE"). CE stays on ancient years, where a bare number is unclear.
	 */
	public static function modern_years_clean( $t ) {
		return ( '' === (string) $t || ! preg_match( '~\b20\d\d CE\b~', (string) $t ) ) ? $t : preg_replace( '~\b(20\d\d) CE\b~', '$1', (string) $t );
	}

	/**
	 * 3.0.168: paragraphs of more than 120 words are cut at a sentence end
	 * near the middle (Rank Math's limit, and easier to read). The site's own
	 * articles only: an article whose Writer field names someone other than
	 * the editor or the team is a guest article and is left as written. The
	 * words are unchanged. Journaled.
	 */
	private static function long_paragraphs() {
		global $wpdb;
		require_once __DIR__ . '/paragraphs.php';
		$own  = array( 'mohd elfie nieshaem juferi', 'bismika allahuma team' );
		$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status IN ('publish','future','draft','private')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = 0;
		foreach ( array_unique( array_map( 'intval', $ids ) ) as $id ) {
			$writer = strtolower( trim( (string) get_post_meta( $id, BISMIKA_AUTHOR_META, true ) ) );
			$names  = array_filter( array_map( 'trim', preg_split( '/,|&/', $writer ) ) );
			if ( $names && array_diff( $names, $own ) ) {
				continue;
			}
			$c = (string) get_post_field( 'post_content', $id, 'raw' );
			$n = bismika_split_long_paragraphs( $c );
			if ( $n !== $c ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Paragraphs', 'bismika' ), sprintf( '%d articles: paragraphs over 120 words cut at a sentence end', $done ) );
		}
	}

	/**
	 * 3.0.170: a plain "Frequently asked questions" section (bold question,
	 * answer, one paragraph each) becomes Rank Math's FAQ block, so it shows
	 * as the theme's accordion and gives the FAQPage schema. The site's own
	 * articles only; guest articles are left as written. Journaled.
	 */
	private static function faq_blocks() {
		global $wpdb;
		require_once __DIR__ . '/faq-blocks.php';
		$own  = array( 'mohd elfie nieshaem juferi', 'bismika allahuma team' );
		$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status IN ('publish','future','draft','private') AND ( post_content LIKE '%questions</h%' OR post_content LIKE '%FAQ%' ) AND post_content NOT LIKE '%wp:rank-math/faq-block%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		/* 3.0.171: inc/data/faq-edits.json brings each FAQ block to 6 to 8 questions (owner's rule). */
		$file  = BISMIKA_DIR . '/inc/data/faq-edits.json';
		$edits = is_readable( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		foreach ( array_keys( $edits ) as $slug ) {
			$post = bismika_post_by_slug( (string) $slug, array( 'post' ) );
			if ( $post ) {
				$ids[] = $post->ID;
			}
		}
		$done = 0;
		foreach ( array_unique( array_map( 'intval', $ids ) ) as $id ) {
			$names = array_filter( array_map( 'trim', preg_split( '/,|&/', strtolower( (string) get_post_meta( $id, BISMIKA_AUTHOR_META, true ) ) ) ) );
			if ( $names && array_diff( $names, $own ) ) {
				continue;
			}
			$c    = (string) get_post_field( 'post_content', $id, 'raw' );
			$slug = (string) get_post_field( 'post_name', $id, 'raw' );
			$n    = bismika_faq_from_seed( bismika_faq_to_block( $c, $slug ), $slug );
			if ( isset( $edits[ $slug ] ) ) {
				$n = bismika_faq_edit( $n, (array) $edits[ $slug ], $slug );
			}
			if ( $n !== $c ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'FAQ', 'bismika' ), sprintf( '%d articles: questions and answers set as the FAQ accordion', $done ) );
		}
	}

	/**
	 * 3.0.279: a Rank Math FAQ block added to each own article that has none,
	 * from inc/data/faq-new.json ({ slug: [ [question, answer], … ] }, 6 to 8
	 * questions). The block goes after the text under a "Frequently asked
	 * questions" heading; an article that already has a block is left as it
	 * is. Guest articles are never touched, except those the owner has approved by name (3.0.291). Journaled.
	 */
	private static function faq_new() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/faq-new.json';
		$data = is_readable( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$own  = array( 'mohd elfie nieshaem juferi', 'bismika allahuma team' );
		$approved = array( 'insights-into-sura-at-tauba' ); // Guest article the owner approved for a FAQ, 2026-12-09.
		$done = 0;
		foreach ( $data as $slug => $faq ) {
			$post = bismika_post_by_slug( (string) $slug, array( 'post' ) );
			$n    = count( (array) $faq );
			if ( ! $post || $n < 6 || $n > 8 ) {
				continue;
			}
			$names = array_filter( array_map( 'trim', preg_split( '/,|&/', strtolower( (string) get_post_meta( $post->ID, BISMIKA_AUTHOR_META, true ) ) ) ) );
			if ( $names && array_diff( $names, $own ) && ! in_array( (string) $slug, $approved, true ) ) {
				continue;
			}
			$c = (string) get_post_field( 'post_content', $post->ID, 'raw' );
			if ( false !== strpos( $c, 'wp:rank-math/faq-block' ) ) {
				continue;
			}
			$attrs = array();
			$html  = '';
			foreach ( array_values( (array) $faq ) as $i => $qa ) {
				$id      = 'faq-question-' . sanitize_title( (string) $slug ) . '-' . ( $i + 1 );
				$attrs[] = array( 'id' => $id, 'title' => (string) $qa[0], 'content' => (string) $qa[1], 'visible' => true );
				$html   .= '<div id="' . esc_attr( $id ) . '" class="rank-math-faq-item"><h3 class="rank-math-question">' . esc_html( (string) $qa[0] ) . '</h3><div class="rank-math-answer">' . wp_kses_post( (string) $qa[1] ) . '</div></div>';
			}
			$block = "<!-- wp:heading {\"anchor\":\"frequently-asked-questions\"} -->\n<h2 class=\"wp-block-heading\" id=\"frequently-asked-questions\">Frequently asked questions</h2>\n<!-- /wp:heading -->\n\n"
				. '<!-- wp:rank-math/faq-block ' . wp_json_encode( array( 'questions' => $attrs ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . " -->\n"
				. '<div class="wp-block-rank-math-faq-block">' . $html . "</div>\n<!-- /wp:rank-math/faq-block -->";
			self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => rtrim( $c ) . "\n\n" . $block ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $post->ID );
			$done++;
		}
		if ( $done ) {
			self::row( 'Articles', __( 'FAQ', 'bismika' ), sprintf( '%d articles: a FAQ accordion added', $done ) );
		}
	}

	/**
	 * 3.0.281: a stable UUID-shaped id from a string, for notes added by article_fixes.
	 */
	private static function wp_generate_uuid4_from_( $seed ) {
		$h = md5( (string) $seed );
		return substr( $h, 0, 8 ) . '-' . substr( $h, 8, 4 ) . '-5' . substr( $h, 13, 3 ) . '-a' . substr( $h, 17, 3 ) . '-' . substr( $h, 20, 12 );
	}

	/**
	 * 3.0.336: notes in every article set in MLA form (inc/data/note-style.json).
	 * Only the notes change: a block note or a <footnote> whose text still reads as
	 * the old form takes the new one; a note edited since is left alone. Guest
	 * articles are included (owner's ruling, 2026-12-17). A 'fixes' pair repairs
	 * the text, and an 'add' note joins the list once its number is in the text,
	 * so a source named in a sentence becomes a footnote. Journaled.
	 */
	private static function note_style() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/note-style.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['posts'] ) ) {
			return;
		}
		$norm  = static function ( $t ) {
			$t = html_entity_decode( (string) $t, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			$t = str_replace( array( "\u{2018}", "\u{2019}", "\u{201C}", "\u{201D}", "\u{00A0}" ), array( "'", "'", '"', '"', ' ' ), $t );
			return trim( (string) preg_replace( '~\s+~u', ' ', $t ) );
		};
		$posts = 0;
		$notes = 0;
		foreach ( $data['posts'] as $slug => $set ) {
			$post = get_page_by_path( (string) $slug, OBJECT, 'post' );
			if ( ! $post ) {
				$id   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_old_slug' AND meta_value = %s LIMIT 1", $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$post = $id ? get_post( $id ) : null;
			}
			if ( ! $post ) {
				continue;
			}
			/* The same old note may stand twice: the first takes the full citation, later ones the short form. */
			$map = array();
			foreach ( (array) ( $set['notes'] ?? array() ) as $pair ) {
				$map[ $norm( $pair[0] ) ][] = (string) $pair[1];
			}
			$take = static function ( $k ) use ( &$map ) {
				if ( ! isset( $map[ $k ] ) ) {
					return null;
				}
				return count( $map[ $k ] ) > 1 ? array_shift( $map[ $k ] ) : $map[ $k ][0];
			};
			$id      = (int) $post->ID;
			$c       = (string) get_post_field( 'post_content', $id, 'raw' );
			$c2      = $c;
			$changed = 0;
			foreach ( (array) ( $set['fixes'] ?? array() ) as $fix ) {
				$c2 = str_replace( (string) $fix[0], (string) $fix[1], $c2 );
			}
			$c2 = (string) preg_replace_callback(
				'~<footnote>(.*?)</footnote>~s',
				static function ( $m ) use ( $take, $norm, &$changed ) {
					$new = $take( $norm( $m[1] ) );
					if ( null === $new ) {
						return $m[0];
					}
					$changed++;
					return '<footnote>' . $new . '</footnote>';
				},
				$c2
			);
			$raw   = (string) get_post_meta( $id, 'footnotes', true );
			$list  = json_decode( $raw, true );
			$meta  = false;
			/* A note whose number a fix has put in the text joins the list (footnote_order then numbers it). */
			foreach ( (array) ( $set['add'] ?? array() ) as $add ) {
				$list = is_array( $list ) ? $list : array();
				if ( false !== strpos( $c2, 'data-fn="' . $add['id'] . '"' ) && ! in_array( (string) $add['id'], array_column( $list, 'id' ), true ) ) {
					$list[] = array( 'content' => (string) $add['content'], 'id' => (string) $add['id'] );
					$meta   = true;
					$changed++;
				}
			}
			if ( is_array( $list ) ) {
				/* Block notes are taken in the order their numbers stand in the text. */
				preg_match_all( '~data-fn="([^"]+)"~', $c2, $refs );
				$at = array_flip( array_unique( $refs[1] ) );
				$ix = array_keys( $list );
				usort(
					$ix,
					static function ( $a, $b ) use ( $list, $at ) {
						return ( $at[ $list[ $a ]['id'] ?? '' ] ?? PHP_INT_MAX ) <=> ( $at[ $list[ $b ]['id'] ?? '' ] ?? PHP_INT_MAX );
					}
				);
				foreach ( $ix as $i ) {
					$new = $take( $norm( $list[ $i ]['content'] ?? '' ) );
					if ( null !== $new ) {
						$list[ $i ]['content'] = $new;
						$meta                  = true;
						$changed++;
					}
				}
			}
			if ( $c2 !== $c ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $c2 ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			}
			if ( $meta ) {
				self::$journal->record_meta( $id, 'footnotes' );
				update_post_meta( $id, 'footnotes', wp_slash( wp_json_encode( $list, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
			}
			if ( $c2 !== $c || $meta ) {
				clean_post_cache( $id );
				$posts++;
				$notes += $changed;
			}
		}
		if ( $posts ) {
			self::row( 'Articles', __( 'Notes', 'bismika' ), sprintf( '%d notes set in MLA form in %d articles', $notes, $posts ) );
		}
	}

	/**
	 * 3.0.312: footnote numbers in order, one per statement (owner's rule,
	 * 2026-12-12), in every article and page, guest articles included.
	 * Numbers that stand together become one number with the notes joined;
	 * the numbers run 1, 2, 3 ... as they appear and the notes list follows.
	 * Journaled.
	 */
	/**
	 * 3.0.343: AVIF copies that are no smaller than their WebP are taken out
	 * of uploads, so the browser is given the WebP (inc/data/avif-prune.json,
	 * paths relative to uploads). The WebP stays, and an editor's own files
	 * elsewhere are never touched.
	 */
	private static function avif_prune() {
		$path = BISMIKA_DIR . '/inc/data/avif-prune.json';
		$list = file_exists( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! is_array( $list ) || ! $list ) {
			return;
		}
		$base = trailingslashit( wp_get_upload_dir()['basedir'] );
		$gone = 0;
		foreach ( $list as $rel ) {
			$rel = ltrim( (string) $rel, '/' );
			if ( ! preg_match( '~^images/[a-z0-9/_-]+\.avif$~', $rel ) ) {
				continue;
			}
			$webp = $base . substr( $rel, 0, -5 ) . '.webp';
			if ( file_exists( $base . $rel ) && file_exists( $webp ) ) {
				wp_delete_file( $base . $rel );
				$gone += file_exists( $base . $rel ) ? 0 : 1;
			}
		}
		if ( $gone ) {
			self::row( 'Images', __( 'AVIF copies', 'bismika' ), sprintf( '%d AVIF copies no smaller than their WebP removed; the WebP is served', $gone ) );
		}
	}

	private static function footnote_order() {
		global $wpdb;
		$ids    = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','future','draft','private') AND post_content LIKE '%<sup data-fn=%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$fixed  = 0;
		$merged = 0;
		foreach ( array_map( 'intval', $ids ) as $id ) {
			$c     = (string) get_post_field( 'post_content', $id, 'raw' );
			$raw   = (string) get_post_meta( $id, 'footnotes', true );
			$notes = json_decode( $raw, true );
			$notes = is_array( $notes ) ? $notes : array();
			list( $n2, $notes2, $m ) = bismika_footnote_order( $c, $notes );
			/* 3.0.378: notes with no Footnotes block had no list on the page. */
			if ( $notes2 && false === strpos( $n2, '<!-- wp:footnotes' ) ) {
				$n2 = rtrim( $n2 ) . "\n\n<!-- wp:footnotes /-->";
			}
			$new_raw = wp_json_encode( $notes2, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
			if ( $n2 === $c && $notes2 === $notes ) {
				continue;
			}
			self::$journal->record_post_raw( $id, array( 'post_content' ) );
			self::$journal->record_meta( $id, 'footnotes' );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $n2 ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			update_post_meta( $id, 'footnotes', wp_slash( $new_raw ) );
			clean_post_cache( $id );
			$fixed++;
			$merged += $m;
		}
		if ( $fixed ) {
			self::row( 'Articles', __( 'Footnotes', 'bismika' ), sprintf( '%d articles renumbered in order; %d joined numbers merged', $fixed, $merged ) );
		}
	}

	/**
	 * 3.0.320: glossary entries written out at length (inc/data/glossary-expand.json):
	 * the entry's text, a Rank Math FAQ block of 6 to 8 questions, the search
	 * title, description and focus keywords. An entry still holding the first
	 * words of its short form is replaced once; an entry an editor changed is
	 * kept. Journaled.
	 */
	private static function glossary_expand() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/glossary-expand.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['terms'] ) || ! post_type_exists( 'glossary' ) ) {
			return;
		}
		$done = 0;
		foreach ( $data['terms'] as $slug => $t ) {
			$post    = get_page_by_path( (string) $slug, OBJECT, 'glossary' );
			$created = false;
			/* 3.0.323: an entry with a title and a group that does not exist yet is made, with its text and FAQ, in one go. */
			if ( ! $post && ! empty( $t['title'] ) && ! empty( $t['group'] ) ) {
				$new = wp_insert_post( wp_slash( array( 'post_type' => 'glossary', 'post_status' => 'publish', 'post_title' => (string) $t['title'], 'post_name' => (string) $slug, 'post_content' => '' ) ), true );
				if ( ! is_wp_error( $new ) && $new ) {
					self::$journal->created_post( (int) $new );
					update_post_meta( (int) $new, '_bismika_gloss_group', sanitize_key( (string) $t['group'] ) );
					$post    = get_post( (int) $new );
					$created = true;
				}
			}
			if ( ! $post || get_post_meta( $post->ID, '_bismika_gloss_expanded', true ) ) {
				continue;
			}
			$raw = (string) get_post_field( 'post_content', $post->ID, 'raw' );
			if ( ! $created && false === strpos( wp_strip_all_tags( $raw ), (string) $t['guard'] ) ) {
				continue;
			}
			$faq   = array_values( (array) ( $t['faq'] ?? array() ) );
			$block = '';
			if ( count( $faq ) >= 6 && count( $faq ) <= 8 ) {
				$attrs = array();
				$html  = '';
				foreach ( $faq as $i => $qa ) {
					$id      = 'faq-question-' . sanitize_title( (string) $slug ) . '-' . ( $i + 1 );
					$attrs[] = array( 'id' => $id, 'title' => (string) $qa[0], 'content' => (string) $qa[1], 'visible' => true );
					$html   .= '<div id="' . esc_attr( $id ) . '" class="rank-math-faq-item"><h3 class="rank-math-question">' . esc_html( (string) $qa[0] ) . '</h3><div class="rank-math-answer">' . wp_kses_post( (string) $qa[1] ) . '</div></div>';
				}
				$block = "\n\n<!-- wp:heading {\"anchor\":\"frequently-asked-questions\"} -->\n<h2 class=\"wp-block-heading\" id=\"frequently-asked-questions\">Frequently asked questions</h2>\n<!-- /wp:heading -->\n\n"
					. '<!-- wp:rank-math/faq-block ' . wp_json_encode( array( 'questions' => $attrs ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . " -->\n"
					. '<div class="wp-block-rank-math-faq-block">' . $html . "</div>\n<!-- /wp:rank-math/faq-block -->";
			}
			self::$journal->record_post_raw( (int) $post->ID, array( 'post_content', 'post_excerpt' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => (string) $t['content'] . $block, 'post_excerpt' => (string) ( $t['excerpt'] ?? $post->post_excerpt ) ), array( 'ID' => (int) $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			foreach ( (array) ( $t['meta'] ?? array() ) as $key => $value ) {
				self::$journal->record_meta( (int) $post->ID, (string) $key );
				update_post_meta( (int) $post->ID, (string) $key, wp_slash( (string) $value ) );
			}
			update_post_meta( (int) $post->ID, '_bismika_gloss_expanded', BISMIKA_VERSION );
			clean_post_cache( (int) $post->ID );
			$done++;
		}
		if ( $done ) {
			delete_transient( defined( 'BISMIKA_GLOSSARY_CACHE_KEY' ) ? BISMIKA_GLOSSARY_CACHE_KEY : 'bismika_glossary_terms_v1' );
			self::row( 'Glossary', __( 'Entries', 'bismika' ), sprintf( '%d entries written out at length, with a FAQ', $done ) );
		}
	}

	/**
	 * 3.0.351: an article carries six tags at most, all in lowercase, keyword
	 * first (owner's rule, 2026-12-19). The articles named in
	 * inc/data/article-tags.json take exactly those tags, and the tag set the
	 * start-here pages add stays. Any other article over six keeps the six
	 * tags that already hold the most articles. Journaled.
	 */
	private static function article_tags() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/article-tags.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$data = is_array( $data ) ? $data : array();
		$sh   = array();
		foreach ( bismika_sh_tags() as $slug => $info ) {
			$sh[ $slug ] = true;
		}
		$set  = 0;
		$cut  = 0;
		$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status IN ('publish','future','draft','pending','private')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( (array) $ids as $id ) {
			$id   = (int) $id;
			$post = get_post( $id );
			$have = wp_get_object_terms( $id, 'post_tag' );
			if ( is_wp_error( $have ) ) {
				continue;
			}
			$keep = array();
			foreach ( $have as $t ) {
				if ( isset( $sh[ $t->slug ] ) ) {
					$keep[] = (int) $t->term_id;
				}
			}
			if ( isset( $data[ $post->post_name ] ) ) {
				$want = array();
				foreach ( (array) $data[ $post->post_name ] as $name ) {
					$name = bismika_tag_name( $name );
					$term = get_term_by( 'name', $name, 'post_tag' );
					if ( ! $term ) {
						$made = wp_insert_term( $name, 'post_tag' );
						if ( is_wp_error( $made ) ) {
							$term = 'term_exists' === $made->get_error_code() ? get_term( (int) $made->get_error_data(), 'post_tag' ) : null;
						} else {
							self::$journal->created_term( (int) $made['term_id'], 'post_tag' );
							$term = get_term( (int) $made['term_id'], 'post_tag' );
						}
					}
					if ( $term && ! is_wp_error( $term ) && ! in_array( (int) $term->term_id, $keep, true ) ) {
						$want[] = (int) $term->term_id;
					}
				}
				$want = array_slice( $want, 0, max( 0, 6 - count( $keep ) ) );
				$all  = array_merge( $keep, $want );
				$cur  = wp_list_pluck( $have, 'term_id' );
				sort( $cur );
				$cmp = $all;
				sort( $cmp );
				if ( $all && $cur !== $cmp ) {
					self::$journal->record_post_terms( $id, array( 'post_tag' ) );
					wp_set_object_terms( $id, $all, 'post_tag' );
					$set++;
				}
			} elseif ( count( $have ) > 6 ) {
				usort( $have, static function ( $a, $b ) {
					return (int) $b->count <=> (int) $a->count;
				} );
				$all = $keep;
				foreach ( $have as $t ) {
					if ( count( $all ) >= 6 ) {
						break;
					}
					if ( ! in_array( (int) $t->term_id, $all, true ) ) {
						$all[] = (int) $t->term_id;
					}
				}
				self::$journal->record_post_terms( $id, array( 'post_tag' ) );
				wp_set_object_terms( $id, $all, 'post_tag' );
				$cut++;
			}
		}
		if ( $set || $cut ) {
			self::row( 'Tags', __( 'Six tags at most', 'bismika' ), sprintf( '%1$d articles set from the list, %2$d others cut to six', $set, $cut ) );
		}
	}

	/**
	 * 3.0.348: glossary entries already on the live site are corrected from
	 * inc/data/glossary-fixes.json: exact phrases, each replaced wherever the
	 * entry still holds it (in the text and in the FAQ block's stored copy).
	 * The excerpt takes the plain words, never the link. An entry an editor
	 * changed past recognition simply keeps its text. Journaled.
	 */
	private static function glossary_fixes() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/glossary-fixes.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['entries'] ) || ! post_type_exists( 'glossary' ) ) {
			return;
		}
		$flags   = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG;
		$entries = 0;
		$phrases = 0;
		foreach ( (array) $data['entries'] as $slug => $pairs ) {
			$post = get_page_by_path( (string) $slug, OBJECT, 'glossary' );
			if ( ! $post ) {
				continue;
			}
			$content = (string) get_post_field( 'post_content', $post->ID, 'raw' );
			$excerpt = (string) get_post_field( 'post_excerpt', $post->ID, 'raw' );
			$c0      = $content;
			$e0      = $excerpt;
			foreach ( (array) $pairs as $pair ) {
				if ( ! is_array( $pair ) || 2 !== count( $pair ) || '' === (string) $pair[0] || $pair[0] === $pair[1] ) {
					continue;
				}
				$forms = array(
					array( (string) $pair[0], (string) $pair[1] ),
					array( substr( wp_json_encode( (string) $pair[0], $flags ), 1, -1 ), substr( wp_json_encode( (string) $pair[1], $flags ), 1, -1 ) ),
				);
				foreach ( $forms as $f ) {
					$content = str_replace( $f[0], $f[1], $content, $hit );
					$phrases += $hit;
				}
				$excerpt = str_replace( (string) $pair[0], wp_strip_all_tags( (string) $pair[1] ), $excerpt );
			}
			if ( $content === $c0 && $excerpt === $e0 ) {
				continue;
			}
			self::$journal->record_post_raw( (int) $post->ID, array( 'post_content', 'post_excerpt' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $content, 'post_excerpt' => $excerpt ), array( 'ID' => (int) $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( (int) $post->ID );
			$entries++;
		}
		if ( $entries ) {
			delete_transient( defined( 'BISMIKA_GLOSSARY_CACHE_KEY' ) ? BISMIKA_GLOSSARY_CACHE_KEY : 'bismika_glossary_terms_v1' );
			self::row( 'Glossary', __( 'Corrections', 'bismika' ), sprintf( '%d entries corrected (%d phrases)', $entries, $phrases ) );
		}
	}

	/**
	 * 3.0.301: focus keywords at 1–3% of an article's words (owner's rule,
	 * 2026-12-11). Sets each listed article's Rank Math focus keywords, then
	 * makes the listed replacements, in order, outside quotations, until the
	 * keywords reach the floor; a replacement that would pass the ceiling is
	 * left out. Guest articles get their focus keywords only: their text stays
	 * as written (owner's rule).
	 */
	private static function keyword_density() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/keyword-density.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! is_array( $data ) || empty( $data['posts'] ) ) {
			return;
		}
		$min    = (float) ( $data['min'] ?? 1 );
		$max    = (float) ( $data['max'] ?? 3 );
		$keys   = 0;
		$raised = 0;
		$low    = array();
		foreach ( (array) $data['posts'] as $slug => $e ) {
			self::sub( count( $data['posts'] ) );
			$post = bismika_post_by_slug( (string) $slug );
			$kw   = array_values( array_filter( array_map( 'strval', (array) ( $e['keywords'] ?? array() ) ) ) );
			if ( ! $post || ! $kw ) {
				continue;
			}
			$fk = implode( ',', $kw );
			if ( (string) get_post_meta( $post->ID, 'rank_math_focus_keyword', true ) !== $fk ) {
				self::$journal->record_meta( $post->ID, 'rank_math_focus_keyword' );
				update_post_meta( $post->ID, 'rank_math_focus_keyword', $fk );
				$keys++;
			}
			$names = array_filter( array_map( 'trim', preg_split( '/,|&/', strtolower( (string) get_post_meta( $post->ID, BISMIKA_AUTHOR_META, true ) ) ) ) );
			$guest = ! empty( $e['guest'] ) || ( $names && array_diff( $names, array( 'mohd elfie nieshaem juferi', 'bismika allahuma team' ) ) );
			$content = (string) $post->post_content;
			$d       = self::keyword_share( $content, $kw );
			if ( ! $guest ) {
				foreach ( (array) ( $e['replace'] ?? array() ) as $pair ) {
					if ( $d >= $min ) {
						break;
					}
					if ( ! is_array( $pair ) || 2 !== count( $pair ) ) {
						continue;
					}
					foreach ( array( "'", '’', '&#8217;' ) as $ap ) {
						$from = str_replace( "'", $ap, (string) $pair[0] );
						if ( false === strpos( $content, $from ) ) {
							continue;
						}
						$to    = str_replace( "'", $ap, (string) $pair[1] );
						$parts = preg_split( '~(<blockquote\b.*?</blockquote>)~s', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
						foreach ( $parts as $i => $part ) {
							if ( 0 === $i % 2 ) {
								$parts[ $i ] = str_replace( $from, $to, $part );
							}
						}
						$next = implode( '', $parts );
						$nd   = self::keyword_share( $next, $kw );
						if ( $nd <= $max ) {
							$content = $next;
							$d       = $nd;
						}
						break;
					}
				}
				if ( $content !== (string) $post->post_content ) {
					self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
					$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( $post->ID );
					$raised++;
				}
			}
			if ( $d < $min || $d > $max ) {
				$low[] = $post->post_title . ' (' . number_format( $d, 1 ) . '%' . ( $guest ? ', guest' : '' ) . ')';
			}
		}
		if ( $keys ) {
			self::row( 'Keywords', __( 'Focus keywords', 'bismika' ), sprintf( _n( 'Set on %d article', 'Set on %d articles', $keys, 'bismika' ), $keys ) );
		}
		if ( $raised ) {
			self::row( 'Keywords', __( 'Keyword share', 'bismika' ), sprintf( _n( 'Raised to 1–3%% in %d article', 'Raised to 1–3%% in %d articles', $raised, 'bismika' ), $raised ) );
		}
		if ( $low ) {
			self::row( 'Keywords', __( 'Outside 1–3%', 'bismika' ), implode( '; ', $low ) );
		}
	}

	/**
	 * 3.0.301: the share of an article's words taken by its focus keywords, in
	 * per cent: each keyword's uses times its length in words, over the words of
	 * the text. Longer keywords are counted first, so a use is counted once.
	 *
	 * @param string   $html     Post content.
	 * @param string[] $keywords Focus keywords.
	 * @return float
	 */
	private static function keyword_share( $html, array $keywords ) {
		$text = preg_replace( '~<!--.*?-->~s', ' ', (string) $html );
		$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' );
		$text = str_replace( array( "\u{00AD}", '’', '‘' ), array( '', "'", "'" ), $text );
		/* The honorific ligatures (U+FD40 to U+FDFF) are not words and do not break a keyword: "Allah ﷻ and Yahweh" counts as "Allah and Yahweh". */
		$text = preg_replace( '/\s*[\x{FD40}-\x{FDFF}]/u', '', $text );
		$text = mb_strtolower( $text, 'UTF-8' );
		$words = preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );
		$n     = count( $words );
		if ( ! $n ) {
			return 0.0;
		}
		usort( $keywords, static function ( $a, $b ) { return mb_strlen( $b ) - mb_strlen( $a ); } );
		$used = 0;
		foreach ( $keywords as $k ) {
			$k = mb_strtolower( str_replace( '’', "'", trim( $k ) ), 'UTF-8' );
			if ( '' === $k ) {
				continue;
			}
			$re   = '/(?<![\p{L}\p{N}])' . preg_quote( $k, '/' ) . '(?![\p{L}\p{N}])/u';
			$hits = preg_match_all( $re, $text );
			if ( $hits ) {
				$text  = preg_replace( $re, ' ', $text );
				$used += $hits * count( preg_split( '/\s+/u', $k ) );
			}
		}
		return 100 * $used / $n;
	}

	/**
	 * 3.0.254: every article's FAQ moves after its Conclusion, to the end of
	 * the text (owner's decision, 2026-12-05). Journaled.
	 */
	private static function faq_last() {
		global $wpdb;
		require_once __DIR__ . '/faq-blocks.php';
		$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','future','draft','private','pending') AND post_content LIKE '%wp:rank-math/faq-block%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = 0;
		foreach ( array_map( 'intval', $ids ) as $id ) {
			self::sub( count( $ids ) );
			$c = (string) get_post_field( 'post_content', $id, 'raw' );
			$n = bismika_faq_last( $c );
			if ( $n !== $c ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'FAQ', 'bismika' ), sprintf( '%d articles: the FAQ moved after the Conclusion', $done ) );
		}
	}

	/**
	 * 3.0.177: a Rank Math FAQ block on each response index page, from
	 * inc/data/series-faqs.json ({ key: [ [question, answer], … ] }). The
	 * block follows the index after a heading; a later run replaces it.
	 * Journaled.
	 */
	private static function series_faqs() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/series-faqs.json';
		$data = is_readable( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$done = array();
		foreach ( $data as $key => $faq ) {
			$page = get_page_by_path( 'responses/' . sanitize_title( (string) $key ) );
			if ( ! $page || count( (array) $faq ) < 6 ) {
				continue;
			}
			$attrs = array();
			$html  = '';
			foreach ( array_values( (array) $faq ) as $i => $qa ) {
				$id      = 'faq-question-series-' . sanitize_title( (string) $key ) . '-' . ( $i + 1 );
				$attrs[] = array( 'id' => $id, 'title' => (string) $qa[0], 'content' => (string) $qa[1], 'visible' => true );
				$html   .= '<div id="' . esc_attr( $id ) . '" class="rank-math-faq-item"><h3 class="rank-math-question">' . esc_html( (string) $qa[0] ) . '</h3><div class="rank-math-answer">' . wp_kses_post( (string) $qa[1] ) . '</div></div>';
			}
			$block = "<!-- bm:series-faq -->\n<!-- wp:heading {\"anchor\":\"frequently-asked-questions\"} -->\n<h2 class=\"wp-block-heading\" id=\"frequently-asked-questions\">Frequently asked questions</h2>\n<!-- /wp:heading -->\n\n"
				. '<!-- wp:rank-math/faq-block ' . wp_json_encode( array( 'questions' => $attrs ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . " -->\n"
				. '<div class="wp-block-rank-math-faq-block">' . $html . "</div>\n<!-- /wp:rank-math/faq-block -->\n<!-- /bm:series-faq -->";
			$c   = (string) get_post_field( 'post_content', $page->ID, 'raw' );
			$old = preg_replace( '~\s*<!-- bm:series-faq -->.*?<!-- /bm:series-faq -->~s', '', $c );
			$n   = rtrim( $old ) . "\n\n" . $block;
			if ( $n !== $c ) {
				self::$journal->record_post_raw( $page->ID, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $page->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $page->ID );
				$done[] = get_the_title( $page );
			}
		}
		if ( $done ) {
			self::row( 'Pages', __( 'Index FAQs', 'bismika' ), 'FAQ block set on: ' . implode( '; ', $done ) );
		}
	}

	/**
	 * 3.0.177: puts back the notes an article cites but no longer lists.
	 *
	 * Before 3.0.177 an article with several inserts in
	 * inc/data/article-fixes.json kept only the last insert's notes, so
	 * the text cited numbers the Notes list did not hold (cousin-marriage
	 * cited 32 and listed 24). For every article whose text cites a note
	 * missing from its footnotes, the note is restored from the inserts,
	 * then notes and numbers are set in the order they appear. Journaled.
	 */
	private static function notes_repair() {
		global $wpdb;
		$file  = BISMIKA_DIR . '/inc/data/article-fixes.json';
		$data  = is_readable( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$known = array();
		foreach ( (array) ( $data['inserts'] ?? array() ) as $ins ) {
			$list = ( is_array( $ins ) && isset( $ins[0] ) ) ? $ins : array( $ins );
			foreach ( $list as $one ) {
				foreach ( (array) ( $one['notes'] ?? array() ) as $n ) {
					if ( ! empty( $n['id'] ) ) {
						$known[ (string) $n['id'] ] = (string) $n['content'];
					}
				}
			}
		}
		foreach ( (array) glob( BISMIKA_DIR . '/inc/data/articles/*.json' ) as $seed ) {
			$sd = json_decode( (string) file_get_contents( $seed ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			foreach ( (array) ( $sd['posts'] ?? array() ) as $r ) {
				$fn = $r['meta']['footnotes'] ?? ( $r['footnotes'] ?? array() );
				$fn = is_string( $fn ) ? json_decode( $fn, true ) : $fn;
				foreach ( (array) $fn as $n ) {
					if ( ! empty( $n['id'] ) && ! isset( $known[ (string) $n['id'] ] ) ) {
						$known[ (string) $n['id'] ] = (string) $n['content'];
					}
				}
			}
		}
		$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','future','draft','private') AND post_content LIKE '%<sup data-fn=%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = array();
		foreach ( array_map( 'intval', $ids ) as $id ) {
			$c = (string) get_post_field( 'post_content', $id, 'raw' );
			if ( ! preg_match_all( '~<sup data-fn="([^"]+)"~', $c, $m ) ) {
				continue;
			}
			$order = array_values( array_unique( $m[1] ) );
			$notes = json_decode( (string) get_post_meta( $id, 'footnotes', true ), true );
			$notes = is_array( $notes ) ? $notes : array();
			$by    = array();
			foreach ( $notes as $n ) {
				if ( isset( $n['id'] ) ) {
					$by[ (string) $n['id'] ] = $n;
				}
			}
			$added = 0;
			foreach ( $order as $ref ) {
				if ( ! isset( $by[ $ref ] ) && isset( $known[ $ref ] ) ) {
					$by[ $ref ] = array( 'content' => $known[ $ref ], 'id' => $ref );
					$added++;
				}
			}
			if ( ! $added ) {
				continue;
			}
			$seen = array();
			$n2   = preg_replace_callback(
				'~(<sup data-fn="([^"]+)"[^>]*><a href="#\2"[^>]*>)\d+(</a></sup>)~',
				static function ( $x ) use ( &$seen ) {
					if ( ! in_array( $x[2], $seen, true ) ) {
						$seen[] = $x[2];
					}
					return $x[1] . ( array_search( $x[2], $seen, true ) + 1 ) . $x[3];
				},
				$c
			);
			$sorted = array();
			foreach ( $order as $ref ) {
				if ( isset( $by[ $ref ] ) ) {
					$sorted[] = $by[ $ref ];
					unset( $by[ $ref ] );
				}
			}
			self::$journal->record_meta( $id, 'footnotes' );
			update_post_meta( $id, 'footnotes', wp_slash( wp_json_encode( array_merge( $sorted, array_values( $by ) ), JSON_UNESCAPED_UNICODE ) ) );
			if ( $n2 !== $c ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n2 ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			}
			clean_post_cache( $id );
			$done[] = get_the_title( $id ) . ' (' . $added . ')';
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Notes', 'bismika' ), 'Notes restored: ' . implode( '; ', $done ) );
		}
	}

	/**
	 * 3.0.269: a second picture in the text of the site's own articles
	 * (inc/data/article-images.json, files in media/images/): set between
	 * sections by bismika_insert_figure(), with its credit as the caption.
	 * An article that already carries the file is left alone. Journaled.
	 */
	private static function article_images() {
		global $wpdb;
		$path = BISMIKA_DIR . '/inc/data/article-images.json';
		$data = file_exists( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! is_array( $data ) || ! $data ) {
			return;
		}
		require_once __DIR__ . '/figure.php';
		$done = 0;
		foreach ( $data as $slug => $img ) {
			$post = bismika_post_by_slug( (string) $slug );
			if ( ! $post || empty( $img['file'] ) ) {
				continue;
			}
			$name = basename( (string) $img['file'], '.webp' );
			if ( false !== strpos( (string) $post->post_content, $name ) ) {
				continue;
			}
			$att = self::picture( array(
				'file'    => (string) $img['file'],
				'title'   => (string) $img['title'],
				'alt'     => (string) $img['alt'],
				'caption' => (string) $img['credit'],
				'credit'  => (string) $img['credit'],
				'creator' => (string) $img['creator'],
				'source'  => (string) $img['source'],
				'license' => (string) $img['license'],
			), $post->ID );
			if ( ! $att ) {
				continue;
			}
			$src     = '/wp-content/uploads/' . $img['file'];
			$alt     = esc_attr( (string) $img['alt'] );
			$credit  = '<a href="' . esc_url( (string) $img['source'] ) . '" rel="nofollow noopener" target="_blank">' . esc_html( (string) $img['credit'] ) . '</a>';
			$imgtag  = '<img src="' . esc_url( $src ) . '" alt="' . $alt . '" class="wp-image-' . (int) $att . '" width="' . (int) $img['width'] . '" height="' . (int) $img['height'] . '"/>';
			$block   = '<!-- wp:image {"id":' . (int) $att . ',"sizeSlug":"large","linkDestination":"none","align":"center"} -->' . "\n" . '<figure class="wp-block-image aligncenter size-large">' . $imgtag . '<figcaption class="wp-element-caption">' . $credit . '</figcaption></figure>' . "\n" . '<!-- /wp:image -->';
			$plain   = '<figure class="wp-block-image aligncenter size-large">' . $imgtag . '<figcaption class="wp-element-caption">' . $credit . '</figcaption></figure>';
			$content = (string) $post->post_content;
			$new     = bismika_insert_figure( $content, $block, $plain );
			if ( $new !== $content ) {
				self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $post->ID );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Pictures', 'bismika' ), sprintf( '%d articles: a second picture set in the text', $done ) );
		}
	}

	/**
	 * 3.0.133: strips CE from modern years in the text and the footnotes of
	 * every article and page. Journaled.
	 */
	/**
	 * 3.0.270: Qur'an and Bible references in the text and the notes of the articles
	 * listed in inc/data/reference-links.json linked to their verses (reference-links.php).
	 */
	private static function reference_links() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/reference-links.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['slugs'] ) && empty( $data['all'] ) ) {
			return;
		}
		require_once __DIR__ . '/reference-links.php';
		$changed = 0;
		/*
		 * 3.0.303: 'all' runs over every post and page (owner's rule: every Bible verse on the
		 * site links to its page). Only links are added; no word of any article is changed.
		 */
		$posts = array();
		if ( ! empty( $data['all'] ) ) {
			$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','future','draft','pending','private')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			foreach ( $ids as $id ) {
				$posts[] = get_post( (int) $id );
			}
		} else {
			foreach ( (array) $data['slugs'] as $slug ) {
				$posts[] = bismika_post_by_slug( (string) $slug );
			}
		}
		foreach ( $posts as $post ) {
			if ( ! $post ) {
				continue;
			}
			$content = bismika_reference_links( (string) $post->post_content );
			$raw     = (string) get_post_meta( $post->ID, 'footnotes', true );
			$notes   = '' !== $raw ? json_decode( $raw, true ) : array();
			$notes   = is_array( $notes ) ? $notes : array();
			$before  = $notes;
			foreach ( $notes as $k => $n ) {
				if ( isset( $n['content'] ) ) {
					$notes[ $k ]['content'] = bismika_reference_links( (string) $n['content'] );
				}
			}
			if ( $content === (string) $post->post_content && $notes === $before ) {
				continue;
			}
			if ( $content !== (string) $post->post_content ) {
				self::$journal->record_post_raw( (int) $post->ID, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => (int) $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			}
			if ( $notes !== $before ) {
				self::$journal->record_meta( (int) $post->ID, 'footnotes' );
				update_post_meta( (int) $post->ID, 'footnotes', wp_slash( wp_json_encode( $notes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
			}
			clean_post_cache( (int) $post->ID );
			$changed++;
		}
		if ( $changed ) {
			self::row( 'Articles', __( 'Verse references', 'bismika' ), sprintf( '%d articles: Qur’an and Bible references linked to their verses', $changed ) );
		}
	}

	/**
	 * 3.0.273: links to polemical material carry rel="nofollow" (owner's rule, 2026-12-04),
	 * links to dead hosts point to their archived copy, and the edits in
	 * inc/data/source-links.json are applied. The site's own articles only: an article whose
	 * Writer field names someone other than the editor or the team is left as written.
	 * Content and notes; journaled.
	 */
	private static function source_links() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/source-links.json';
		$cfg  = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! is_array( $cfg ) ) {
			return;
		}
		require_once __DIR__ . '/source-links.php';
		$own  = array( 'mohd elfie nieshaem juferi', 'bismika allahuma team' );
		$ids  = $wpdb->get_results( "SELECT ID, post_name, post_content FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status IN ('publish','future','draft','private')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = 0;
		foreach ( (array) $ids as $row ) {
			$id     = (int) $row->ID;
			$writer = strtolower( trim( (string) get_post_meta( $id, BISMIKA_AUTHOR_META, true ) ) );
			$names  = array_filter( array_map( 'trim', preg_split( '/,|&/', $writer ) ) );
			if ( $names && array_diff( $names, $own ) ) {
				continue;
			}
			$changed = false;
			$n       = bismika_source_links( (string) $row->post_content, $cfg, (string) $row->post_name );
			if ( $n !== (string) $row->post_content ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$changed = true;
			}
			$f     = (string) get_post_meta( $id, 'footnotes', true );
			$notes = '' !== $f ? json_decode( $f, true ) : null;
			if ( is_array( $notes ) ) {
				$touched = false;
				foreach ( $notes as $k => $note ) {
					if ( isset( $note['content'] ) ) {
						$x = bismika_source_links( (string) $note['content'], $cfg, (string) $row->post_name );
						if ( $x !== $note['content'] ) {
							$notes[ $k ]['content'] = $x;
							$touched                = true;
						}
					}
				}
				if ( $touched ) {
					self::$journal->record_meta( $id, 'footnotes' );
					update_post_meta( $id, 'footnotes', wp_slash( wp_json_encode( $notes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
					$changed = true;
				}
			}
			if ( $changed ) {
				clean_post_cache( $id );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Source links', 'bismika' ), sprintf( '%d articles: polemical links set to nofollow, dead links pointed to archive copies', $done ) );
		}
	}

	/**
	 * 3.0.270: lines an article already sets apart as section titles become subheadings
	 * (inc/data/heading-cues.json).
	 */
	private static function heading_cues() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/heading-cues.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['cues'] ) ) {
			return;
		}
		require_once __DIR__ . '/heading-cues.php';
		$made  = 0;
		$posts = 0;
		foreach ( (array) $data['cues'] as $slug => $texts ) {
			$post = bismika_post_by_slug( (string) $slug );
			if ( ! $post ) {
				continue;
			}
			$n       = 0;
			$content = bismika_heading_cues( (string) $post->post_content, (array) $texts, $n );
			if ( ! $n ) {
				continue;
			}
			self::$journal->record_post_raw( (int) $post->ID, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => (int) $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( (int) $post->ID );
			$made += $n;
			$posts++;
		}
		if ( $posts ) {
			self::row( 'Articles', __( 'Subheadings', 'bismika' ), sprintf( '%1$d articles: %2$d section titles made subheadings', $posts, $made ) );
		}
	}

	private static function modern_years() {
		global $wpdb;
		$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','future','draft','private') AND post_content REGEXP '20[0-9][0-9] CE'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$meta = $wpdb->get_col( "SELECT m.post_id FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = 'footnotes' AND p.post_type IN ('post','page') AND p.post_status IN ('publish','future','draft','private') AND m.meta_value REGEXP '20[0-9][0-9] CE'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = 0;
		foreach ( array_unique( array_map( 'intval', array_merge( $ids, $meta ) ) ) as $id ) {
			$changed = false;
			$c       = (string) get_post_field( 'post_content', $id, 'raw' );
			$n       = self::modern_years_clean( $c );
			if ( $n !== $c ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$changed = true;
			}
			$f     = (string) get_post_meta( $id, 'footnotes', true );
			$notes = '' !== $f ? json_decode( $f, true ) : null;
			if ( is_array( $notes ) ) {
				$touched = false;
				foreach ( $notes as $k => $note ) {
					if ( isset( $note['content'] ) ) {
						$x = self::modern_years_clean( (string) $note['content'] );
						if ( $x !== $note['content'] ) {
							$notes[ $k ]['content'] = $x;
							$touched                = true;
						}
					}
				}
				if ( $touched ) {
					self::$journal->record_meta( $id, 'footnotes' );
					update_post_meta( $id, 'footnotes', wp_slash( wp_json_encode( $notes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
					$changed = true;
				}
			}
			if ( $changed ) {
				clean_post_cache( $id );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Years', 'bismika' ), sprintf( '%d articles: modern years written without CE', $done ) );
		}
	}

	/**
	 * 3.0.107: recent articles redated (inc/data/schedule.json, slug =>
	 * site-time date), once each, so they do not all carry the same week.
	 * A past date keeps the article published; a date ahead makes it
	 * Scheduled. One in the Trash is left alone. Journaled.
	 */
	private static function schedule() {
		$file = BISMIKA_DIR . '/inc/data/schedule.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['posts'] ) || ! is_array( $data['posts'] ) ) {
			return;
		}
		$done = (array) get_option( 'bismika_schedule_applied', array() );
		self::$journal->record_option( 'bismika_schedule_applied' );
		$set  = array();
		foreach ( $data['posts'] as $slug => $when ) {
			// 3.0.223: a date changed after the first run is applied once more.
			$post = bismika_post_by_slug( (string) $slug );
			if ( ! $post ) {
				$post = get_posts( array( 'name' => bismika_slug_now( (string) $slug ), 'post_type' => 'post', 'post_status' => array( 'draft', 'future', 'pending', 'private' ), 'numberposts' => 1 ) );
				$post = $post ? $post[0] : null;
			}
			if ( ! $post || 'trash' === $post->post_status ) {
				continue;
			}
			// 3.0.229: an article left as a draft is always given its date, on every run.
			$is_draft = in_array( $post->post_status, array( 'draft', 'pending', 'auto-draft' ), true );
			if ( ! $is_draft && ( in_array( $slug . '|' . $when, $done, true ) || ( in_array( $slug, $done, true ) && ! in_array( $slug, (array) ( $data['redate'] ?? array() ), true ) ) ) ) {
				continue;
			}
			// 3.0.381: these are dated only while a draft; one published or scheduled by hand keeps its date.
			if ( ! $is_draft && in_array( $slug, (array) ( $data['drafts'] ?? array() ), true ) ) {
				continue;
			}
			$gmt = get_gmt_from_date( (string) $when );
			self::$journal->record_post( $post->ID );
			wp_update_post( array(
				'ID'            => $post->ID,
				'post_status'   => strtotime( $gmt . ' UTC' ) > time() ? 'future' : 'publish',
				'post_date'     => $when,
				'post_date_gmt' => $gmt,
				'edit_date'     => true,
			) );
			$done[] = $slug;
			$done[] = $slug . '|' . $when;
			$set[]  = html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ) . ' (' . mysql2date( 'j M Y', $when ) . ')';
		}
		update_option( 'bismika_schedule_applied', array_values( array_unique( $done ) ), false );
		/* 3.0.397: articles WordPress left scheduled past their time, then any that are due and still not public. */
		$missed = bismika_publish_missed();
		/*
		 * 3.0.398: "publish" names articles the owner has ordered public, whatever
		 * status holds them back (Private included), once each and on their date.
		 * One in the Trash stays there and is reported below.
		 */
		global $wpdb;
		$ordered = (array) get_option( 'bismika_publish_ordered', array() );
		self::$journal->record_option( 'bismika_publish_ordered' );
		foreach ( (array) ( $data['publish'] ?? array() ) as $slug ) {
			$when = (string) ( $data['posts'][ $slug ] ?? '' );
			if ( '' === $when || in_array( $slug, $ordered, true ) || strtotime( get_gmt_from_date( $when ) . ' UTC' ) > time() ) {
				continue;
			}
			$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_name = %s AND post_status NOT IN ('trash','inherit') ORDER BY post_status = 'publish' DESC, ID LIMIT 1", $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			if ( ! $id ) {
				continue;
			}
			if ( 'publish' !== get_post_status( $id ) ) {
				self::$journal->record_post( $id );
				wp_clear_scheduled_hook( 'publish_future_post', array( $id ) );
				$ok = wp_update_post( array( 'ID' => $id, 'post_status' => 'publish', 'post_date' => $when, 'post_date_gmt' => get_gmt_from_date( $when ), 'edit_date' => true ), true );
				if ( is_wp_error( $ok ) ) {
					self::row( 'Error', $slug, $ok->get_error_message() );
					continue;
				}
				$missed[] = $id;
			}
			$ordered[] = $slug;
		}
		update_option( 'bismika_publish_ordered', array_values( array_unique( $ordered ) ), false );
		if ( $missed ) {
			self::row( 'Articles', __( 'Due articles', 'bismika' ), sprintf( '%1$d published: %2$s', count( $missed ), implode( '; ', array_map( 'get_the_title', $missed ) ) ) );
			self::series();
			bismika_rm_sitemap_flush();
		}
		$late = array();
		foreach ( $data['posts'] as $slug => $when ) {
			$post  = bismika_post_by_slug( (string) $slug );
			$state = $post ? $post->post_status : 'not found';
			$ahead = strtotime( get_gmt_from_date( (string) $when ) . ' UTC' ) > time();
			/* 3.0.398: one dated ahead is named too when it is not in fact scheduled. */
			if ( 'publish' !== $state && ! ( $ahead && 'future' === $state ) ) {
				$late[] = $slug . ' (' . $state . ( $ahead ? ', due ' . mysql2date( 'j M', $when ) : '' ) . ')';
			}
		}
		if ( $late ) {
			self::row( 'Articles', __( 'Not public or not scheduled', 'bismika' ), 'ACTION NEEDED: ' . implode( ', ', $late ) );
		}
		if ( $set ) {
			delete_transient( 'bismika_redirect_rules' );
			self::row( 'Articles', __( 'Schedule', 'bismika' ), sprintf( '%1$d redated: %2$s', count( $set ), implode( '; ', $set ) ) );
			/* 3.0.299: articles just published may complete a response index (three on Charlie Kirk); `series` runs before this step. */
			self::series();
			bismika_rm_sitemap_flush(); // 3.0.310.
		}
	}

	/**
	 * 3.0.83: a difficulty level for each article (inc/data/difficulty.json).
	 * An article that already has a level keeps it. Journaled.
	 */
	private static function difficulty() {
		$file = BISMIKA_DIR . '/inc/data/difficulty.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['levels'] ) || ! taxonomy_exists( 'difficulty_level' ) ) {
			return;
		}
		$set = 0;
		foreach ( $data['levels'] as $slug => $level ) {
			$post = bismika_post_by_slug( (string) $slug );
			if ( ! $post || has_term( '', 'difficulty_level', $post ) ) {
				continue;
			}
			$term = term_exists( $level, 'difficulty_level' ) ?: wp_insert_term( $level, 'difficulty_level' );
			if ( is_wp_error( $term ) ) {
				continue;
			}
			self::$journal->record_post_terms( (int) $post->ID, array( 'difficulty_level' ) );
			wp_set_object_terms( (int) $post->ID, (int) ( is_array( $term ) ? $term['term_id'] : $term ), 'difficulty_level' );
			$set++;
		}
		if ( $set ) {
			self::row( 'Articles', __( 'Difficulty levels', 'bismika' ), sprintf( '%d articles given a level (Introductory, Intermediate or Technical). It is a first pass, scored on length, notes, Arabic and Greek text and technical vocabulary; change any of them in the post editor.', $set ) );
		}
	}

	/**
	 * 3.0.88: a summary under the title for every article. The articles with
	 * no excerpt of their own take the one written for them in
	 * inc/data/ledes.json (by slug); an excerpt already on the site is kept.
	 */
	/**
	 * 3.0.97: what the content rules require and some articles lacked, from
	 * inc/data/article-fixes.json: an Abstract box at the head of the text,
	 * an excerpt within 150 characters, and added sections (with their notes)
	 * for the two articles under 2,500 words. Only what is missing is added,
	 * so a later edit of the article is kept; notes are renumbered in the
	 * order they appear. Journaled.
	 */
	/**
	 * 3.0.149: the note on David Wood's live stream "Farid Responds to the
	 * Quran's Alexander the Great Blunder" names its channel and date and
	 * links the stream, rel="nofollow noopener". Text and footnotes of every
	 * article; a note already linked is left. Journaled.
	 */
	public static function stream_source_clean( $t ) {
		if ( '' === (string) $t || false === strpos( (string) $t, 'Alexander the Great Blunder' ) ) {
			return $t;
		}
		/* 3.0.181: the full citation, linked or not, with or without channel, day and "CE", becomes one form naming Apostate Prophet. */
		$q   = '(?:“|&\#8220;|")';
		$qe  = '(?:”|&\#8221;|")';
		$re  = '~David Wood, with the co-hosts he introduces as Mary and AP, live stream ' . $q . '(?:<a [^>]*>)?Farid Responds to the Quran(?:’|&\#8217;|\')s Alexander the Great Blunder!?(?:</a>)?' . $qe . ',(?: Apologetics Roadshow,)?(?: 29)? November 2026(?: CE)?,~u';
		$new = 'David Wood, with Apostate Prophet (Ridvan Aydemir) and Mary, &#8220;<a href="https://www.youtube.com/watch?v=mEPirxUkypE" rel="nofollow noopener">Farid Responds to the Quran&#8217;s Alexander the Great Blunder!</a>&#8221;, live stream, <em>Apologetics Roadshow</em>, 29 November 2026,';
		$t   = preg_replace( $re, $new, (string) $t );
		$re  = '~live stream (?:“|&\#8220;)Farid Responds to the Quran(?:’|&\#8217;)s Alexander the Great Blunder(?:”|&\#8221;), November 2026(?: CE)?,~u';
		$new = 'live stream &#8220;<a href="https://www.youtube.com/watch?v=mEPirxUkypE" rel="nofollow noopener">Farid Responds to the Quran&#8217;s Alexander the Great Blunder!</a>&#8221;, <em>Apologetics Roadshow</em>, 29 November 2026,';
		return preg_replace( $re, $new, (string) $t );
	}

	private static function stream_source() {
		global $wpdb;
		$like = "LIKE '%Alexander the Great Blunder%'";
		$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','future','draft','private') AND post_content {$like}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$meta = $wpdb->get_col( "SELECT m.post_id FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = 'footnotes' AND p.post_type IN ('post','page') AND p.post_status IN ('publish','future','draft','private') AND m.meta_value {$like}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$done = 0;
		foreach ( array_unique( array_map( 'intval', array_merge( $ids, $meta ) ) ) as $id ) {
			$changed = false;
			$c       = (string) get_post_field( 'post_content', $id, 'raw' );
			$n       = self::stream_source_clean( $c );
			if ( $n !== $c ) {
				self::$journal->record_post_raw( $id, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $n ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$changed = true;
			}
			$f     = (string) get_post_meta( $id, 'footnotes', true );
			$notes = '' !== $f ? json_decode( $f, true ) : null;
			if ( is_array( $notes ) ) {
				$touched = false;
				foreach ( $notes as $k => $note ) {
					if ( isset( $note['content'] ) ) {
						$x = self::stream_source_clean( (string) $note['content'] );
						if ( $x !== $note['content'] ) {
							$notes[ $k ]['content'] = $x;
							$touched                = true;
						}
					}
				}
				if ( $touched ) {
					self::$journal->record_meta( $id, 'footnotes' );
					update_post_meta( $id, 'footnotes', wp_slash( wp_json_encode( $notes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
					$changed = true;
				}
			}
			if ( $changed ) {
				clean_post_cache( $id );
				$done++;
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Sources', 'bismika' ), sprintf( '%d articles: the live stream note links its source, nofollow', $done ) );
		}
	}

	/**
	 * 3.0.145: long browser caching written into .htaccess (inc/performance.php,
	 * the mod_rewrite_rules filter) by saving the rewrite rules once.
	 */
	private static function cache_rules() {
		flush_rewrite_rules( true );
		self::row( 'Performance', __( 'Browser caching', 'bismika' ), 'Images, fonts, stylesheets and scripts are served with a one-year cache lifetime where the server reads .htaccess' );
	}

	/** 3.0.102: queue the library for its 600, 900 and 1,200-pixel copies (inc/performance.php), made in the background. */
	private static function image_sizes() {
		if ( function_exists( 'bismika_resize_queue' ) ) {
			$n = bismika_resize_queue();
			self::row( 'Images', __( 'Smaller copies', 'bismika' ), sprintf( '%d images queued for 400, 600, 900 and 1,200-pixel copies, card and thumbnail crops and their AVIF copies, made a few each minute', $n ) );
		}
	}

	/**
	 * 3.0.409: every article under its own subjects (inc/data/article-categories.json,
	 * slug => category slugs, the main one first). An entry is applied once, so a
	 * later change in the editor stays; a new entry is applied on its next run.
	 */
	private static function article_categories() {
		$file = BISMIKA_DIR . '/inc/data/article-categories.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! is_array( $data ) ) {
			return;
		}
		$terms = array();
		foreach ( get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) ) as $term ) {
			$terms[ $term->slug ] = (int) $term->term_id;
		}
		$applied = (array) get_option( 'bismika_article_categories', array() );
		self::$journal->record_option( 'bismika_article_categories' );
		$moved   = 0;
		$missing = array();
		foreach ( $data as $slug => $wanted ) {
			$mark = implode( ',', (array) $wanted );
			if ( ( $applied[ $slug ] ?? '' ) === $mark ) {
				continue;
			}
			$post = bismika_post_by_slug( $slug );
			if ( ! $post || 'trash' === $post->post_status ) {
				continue;
			}
			$lost = array_diff( (array) $wanted, array_keys( $terms ) );
			if ( $lost ) {
				$missing = array_merge( $missing, $lost );
				continue;
			}
			$ids = array_map( static function ( $s ) use ( $terms ) {
				return $terms[ $s ];
			}, array_values( (array) $wanted ) );
			$now = array_map( 'intval', wp_get_object_terms( $post->ID, 'category', array( 'fields' => 'ids' ) ) );
			if ( array_diff( $now, $ids ) || array_diff( $ids, $now ) ) {
				self::$journal->record_post_terms( $post->ID, array( 'category' ) );
				wp_set_object_terms( $post->ID, $ids, 'category' );
				$moved++;
			}
			/* The main subject: the label on cards, the breadcrumb and Rank Math. */
			if ( (int) get_post_meta( $post->ID, 'rank_math_primary_category', true ) !== $ids[0] ) {
				self::$journal->record_meta( $post->ID, 'rank_math_primary_category' );
				update_post_meta( $post->ID, 'rank_math_primary_category', $ids[0] );
			}
			$applied[ $slug ] = $mark;
		}
		update_option( 'bismika_article_categories', $applied, false );
		if ( $moved ) {
			self::row( 'Articles', __( 'Categories', 'bismika' ), sprintf( '%d articles refiled', $moved ) );
		}
		if ( $missing ) {
			self::row( 'Articles', __( 'Categories', 'bismika' ), 'Error: no category ' . implode( ', ', array_unique( $missing ) ) );
		}
	}

	private static function article_fixes() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/article-fixes.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! is_array( $data ) ) {
			return;
		}
		$slugs = array_unique( array_merge( array_keys( (array) ( $data['abstracts'] ?? array() ) ), array_keys( (array) ( $data['excerpts'] ?? array() ) ), array_keys( (array) ( $data['inserts'] ?? array() ) ), array_keys( (array) ( $data['replace'] ?? array() ) ), array_keys( (array) ( $data['tables'] ?? array() ) ), array_keys( (array) ( $data['order'] ?? array() ) ) ) );
		$done  = array();
		foreach ( $slugs as $slug ) {
			self::sub( count( $slugs ) );
			$post = bismika_post_by_slug( $slug );
			if ( ! $post ) {
				continue;
			}
			$content = (string) $post->post_content;
			$excerpt = (string) $post->post_excerpt;
			$changed = array();
			$notes   = null;

			$abstract = (string) ( $data['abstracts'][ $slug ] ?? '' );
			if ( '' !== $abstract && ! preg_match( '~<!-- wp:(?:abstract-box/abstract|bismika/abstract)\b~', $content ) ) {
				$content   = "<!-- wp:abstract-box/abstract {\"title\":\"Abstract\",\"titleTag\":\"h2\"} -->\n<!-- wp:paragraph -->\n<p>" . wp_kses_post( $abstract ) . "</p>\n<!-- /wp:paragraph -->\n<!-- /wp:abstract-box/abstract -->\n\n" . ltrim( $content );
				$changed[] = 'Abstract';
			}

			/* 3.0.211: exact phrases replaced, each once, wherever the live text still holds them (straight or curly apostrophe). */
			foreach ( (array) ( $data['replace'][ $slug ] ?? array() ) as $pair ) {
				if ( ! is_array( $pair ) || count( $pair ) < 2 || count( $pair ) > 3 ) {
					continue;
				}
				/* 3.0.281: a third element is a note added after the replacement, in the article's own note form; it is added once. */
				$note   = isset( $pair[2] ) ? (string) $pair[2] : '';
				$nid    = '' !== $note ? self::wp_generate_uuid4_from_( $slug . '|' . $note ) : '';
				$blocks = false !== strpos( $content, 'data-fn=' ) || false !== strpos( $content, '<!-- wp:footnotes' );
				if ( '' !== $note && ( $blocks ? false !== strpos( $content, $nid ) : false !== strpos( $content, $note ) ) ) {
					continue;
				}
				foreach ( array( "'", '’', '&#8217;' ) as $ap ) {
					$from = str_replace( "'", $ap, (string) $pair[0] );
					if ( false !== strpos( $content, $from ) ) {
						$to = str_replace( "'", $ap, (string) $pair[1] );
						if ( '' !== $note ) {
							if ( $blocks ) {
								$to .= '<sup data-fn="' . $nid . '" class="fn"><a href="#' . $nid . '" id="' . $nid . '-link">0</a></sup>';
								if ( null === $notes ) {
									$notes = json_decode( (string) get_post_meta( $post->ID, 'footnotes', true ), true );
									$notes = is_array( $notes ) ? $notes : array();
								}
								$notes[] = array( 'content' => $note, 'id' => $nid );
								if ( false === strpos( $content, '<!-- wp:footnotes' ) ) {
									$content = rtrim( $content ) . "\n\n<!-- wp:footnotes /-->";
								}
							} else {
								$to .= '<footnote>' . $note . '</footnote>';
							}
						}
						$content   = str_replace( $from, $to, $content );
						$changed[] = 'wording';
						break;
					}
				}
			}

			/* 3.0.150: one insert, or a list of them, for an article. */
			$inserts = $data['inserts'][ $slug ] ?? array();
			$inserts = ( is_array( $inserts ) && isset( $inserts[0] ) ) ? $inserts : array( $inserts );
			foreach ( $inserts as $ins ) {
			/*
			 * 3.0.152: an insert may replace an earlier version of itself: the
			 * old section, from its marker comment to the next heading after
			 * its own, is removed first, and the new one is added below.
			 */
			if ( is_array( $ins ) && ! empty( $ins['supersedes'] ) && ! empty( $ins['marker'] ) && false === strpos( $content, (string) $ins['marker'] ) ) {
				/* 3.0.185: 'supersedes' may name several earlier versions; the first found is replaced. */
				$old = false;
				foreach ( (array) $ins['supersedes'] as $sup ) {
					$old = strpos( $content, '<!-- ' . $sup . ' -->' );
					if ( false !== $old ) {
						break;
					}
				}
				if ( false !== $old ) {
					$own = strpos( $content, '<!-- wp:heading', $old );
					$end = false !== $own ? strpos( $content, '<!-- wp:heading', $own + 10 ) : false;
					/* 3.0.184: a section with sub-headings is cut up to the heading that holds 'supersedes_until'. */
					if ( ! empty( $ins['supersedes_until'] ) ) {
						$u   = strpos( $content, (string) $ins['supersedes_until'], $old );
						$end = false !== $u ? strrpos( substr( $content, 0, $u ), '<!-- wp:heading' ) : false;
						$end = ( false !== $end && $end > $old ) ? $end : false;
					}
					if ( false !== $end ) {
						$content   = substr( $content, 0, $old ) . substr( $content, $end );
						$changed[] = 'section replaced';
					}
				}
			}
			if ( is_array( $ins ) && ! empty( $ins['marker'] ) && false === strpos( $content, (string) $ins['marker'] ) ) {
				/* 3.0.103: 'raw' places the insert straight before the last occurrence of 'before' (e.g. "[cite]"). */
				if ( 'raw' === ( $ins['at'] ?? '' ) ) {
					$at = strrpos( $content, (string) $ins['before'] );
				} else {
					$at = strpos( $content, (string) $ins['before'] );
					$at = false !== $at ? strrpos( substr( $content, 0, $at ), '<!-- wp:heading' ) : false;
				}
				if ( false === $at ) {
					$at = strrpos( $content, '<!-- wp:footnotes' );
				}
				if ( false !== $at ) {
					/* 3.0.213: {{theme_uri}} in an insert names the theme's own folder (its media/ pictures). */
					$content = substr( $content, 0, $at ) . str_replace( '{{theme_uri}}', BISMIKA_URI, (string) $ins['html'] ) . substr( $content, $at );
					$changed[] = 'added section';
					if ( empty( $ins['notes'] ) ) {
						$ins = null; // Notes in the article's own inline form; the Footnotes block is left alone.
					}
				}
				if ( is_array( $ins ) && false !== $at ) {
					/* 3.0.177: notes accumulate across several inserts; each used to overwrite the last. */
					if ( null === $notes ) {
						$notes = json_decode( (string) get_post_meta( $post->ID, 'footnotes', true ), true );
						$notes = is_array( $notes ) ? $notes : array();
					}
					/* 3.0.184: the notes of a superseded version go with it. */
					if ( ! empty( $ins['drop_notes'] ) ) {
						$drop  = array_map( 'strval', (array) $ins['drop_notes'] );
						$notes = array_values( array_filter( $notes, static function ( $n ) use ( $drop ) { return ! in_array( (string) ( $n['id'] ?? '' ), $drop, true ); } ) );
					}
					foreach ( (array) ( $ins['notes'] ?? array() ) as $n ) {
						if ( in_array( (string) $n['id'], array_column( $notes, 'id' ), true ) ) {
							continue;
						}
						$notes[] = array( 'content' => (string) $n['content'], 'id' => (string) $n['id'] );
					}
					if ( false === strpos( $content, '<!-- wp:footnotes' ) ) {
						$content = rtrim( $content ) . "\n\n<!-- wp:footnotes /-->";
					}
				}
			}
			}

			/*
			 * 3.0.296: tables and diagrams where a list or a run of figures reads
			 * better as one (owner's request, 2026-12-09). Each entry has a marker
			 * (placed once), a heading, and a mode: "replace_list" swaps the first
			 * list after the heading (or after the paragraph in "after") for the
			 * new HTML, "section_end" places it at the end of the section. In
			 * "replace_list", [[n0]], [[n1]]... stand for the note marks of the
			 * list's items, kept in place.
			 */
			foreach ( (array) ( $data['tables'][ $slug ] ?? array() ) as $tb ) {
				if ( ! is_array( $tb ) || empty( $tb['marker'] ) || empty( $tb['heading'] ) || empty( $tb['html'] ) || false !== strpos( $content, (string) $tb['marker'] ) ) {
					continue;
				}
				/* 3.0.304: notes in the new HTML ([[note:0]], [[note:1]]...) are added to the article's notes; "supersedes" takes an earlier version out, from its marker to the text in "supersedes_end", and puts this one in its place. */
				$tb_html = (string) $tb['html'];
				foreach ( (array) ( $tb['notes'] ?? array() ) as $ni => $nc ) {
					$nid = self::wp_generate_uuid4_from_( $slug . '|' . $nc );
					if ( null === $notes ) {
						$notes = json_decode( (string) get_post_meta( $post->ID, 'footnotes', true ), true );
						$notes = is_array( $notes ) ? $notes : array();
					}
					if ( ! in_array( $nid, array_column( $notes, 'id' ), true ) ) {
						$notes[] = array( 'content' => (string) $nc, 'id' => $nid );
					}
					$tb_html = str_replace( '[[note:' . $ni . ']]', '<sup data-fn="' . $nid . '" class="fn"><a href="#' . $nid . '" id="' . $nid . '-link">0</a></sup>', $tb_html );
				}
				if ( ! empty( $tb['notes'] ) && false === strpos( $content, '<!-- wp:footnotes' ) ) {
					$content = rtrim( $content ) . "\n\n<!-- wp:footnotes /-->";
				}
				$tb['html'] = $tb_html;
				if ( ! empty( $tb['supersedes'] ) && ! empty( $tb['supersedes_end'] ) ) {
					$sp = strpos( $content, '<!-- ' . $tb['supersedes'] . ' -->' );
					$sq = false === $sp ? false : strpos( $content, (string) $tb['supersedes_end'], $sp );
					if ( false !== $sp && false !== $sq ) {
						$content   = substr( $content, 0, $sp ) . $tb_html . substr( $content, $sq + strlen( (string) $tb['supersedes_end'] ) );
						$changed[] = 'table';
						continue;
					}
				}
				$norm = static function ( $s ) {
					return str_replace( array( '’', '‘', '&#8217;', '&#039;' ), "'", html_entity_decode( wp_strip_all_tags( (string) $s ), ENT_QUOTES, 'UTF-8' ) );
				};
				if ( ! preg_match_all( '~(?:<!-- wp:heading[^>]*-->\s*)?<h[1-6][^>]*>(.*?)</h[1-6]>(?:\s*<!-- /wp:heading -->)?~s', $content, $hm, PREG_OFFSET_CAPTURE | PREG_SET_ORDER ) ) {
					continue;
				}
				$from = -1;
				$hend = 0;
				$next = strlen( $content );
				foreach ( $hm as $k => $h ) {
					if ( false !== strpos( $norm( $h[1][0] ), $norm( $tb['heading'] ) ) ) {
						$from = $h[0][1];
						$hend = $h[0][1] + strlen( $h[0][0] );
						$next = isset( $hm[ $k + 1 ] ) ? $hm[ $k + 1 ][0][1] : strlen( $content );
						break;
					}
				}
				if ( $from < 0 ) {
					continue;
				}
				if ( 'section_end' === ( $tb['mode'] ?? '' ) ) {
					$content   = rtrim( substr( $content, 0, $next ) ) . "\n\n" . $tb['html'] . "\n\n" . substr( $content, $next );
					$changed[] = 'table';
					continue;
				}
				$scan = $hend;
				if ( ! empty( $tb['after'] ) ) {
					$ap = strpos( $content, (string) $tb['after'], $hend );
					if ( false === $ap || $ap > $next ) {
						continue;
					}
					$scan = $ap;
				}
				if ( ! preg_match( '~<!-- wp:list(?: \{[^}]*\})? -->.*?<!-- /wp:list -->~s', $content, $lm, PREG_OFFSET_CAPTURE, $scan ) || $lm[0][1] > $next ) {
					continue;
				}
				$marks = array();
				if ( preg_match_all( '~<!-- wp:list-item -->(.*?)<!-- /wp:list-item -->~s', $lm[0][0], $items ) ) {
					foreach ( $items[1] as $ix => $item ) {
						$marks[ $ix ] = preg_match_all( '~<sup data-fn="[^"]+" class="fn">.*?</sup>~s', $item, $sm ) ? implode( '', $sm[0] ) : '';
					}
				}
				$html = (string) $tb['html'];
				foreach ( $marks as $ix => $m ) {
					$html = str_replace( '[[n' . $ix . ']]', $m, $html );
				}
				$html      = preg_replace( '~\[\[n\d+\]\]~', '', $html );
				$content   = substr( $content, 0, $lm[0][1] ) . $html . substr( $content, $lm[0][1] + strlen( $lm[0][0] ) );
				$changed[] = 'table';
			}

			/*
			 * 3.0.296: sections arranged as one argument (owner's request,
			 * 2026-12-09). "moves" take a section (a heading and the deeper
			 * headings under it) to stand before another, at a new level if
			 * "level" is given; "bridges" place a short paragraph after a
			 * heading. Placed once, by the marker. The notes are renumbered
			 * in the order they now appear.
			 */
			foreach ( (array) ( $data['order'][ $slug ] ?? array() ) as $od ) {
				if ( ! is_array( $od ) || empty( $od['marker'] ) || false !== strpos( $content, (string) $od['marker'] ) ) {
					continue;
				}
				$norm = static function ( $s ) {
					return str_replace( array( '’', '‘', '&#8217;', '&#039;' ), "'", html_entity_decode( wp_strip_all_tags( (string) $s ), ENT_QUOTES, 'UTF-8' ) );
				};
				$hre = '~(?:<!-- wp:heading(?: (\{.*?\}))? -->\s*)?<h([1-6])[^>]*>(.*?)</h[1-6]>(?:\s*<!-- /wp:heading -->)?~s';
				if ( ! preg_match_all( $hre, $content, $hm, PREG_OFFSET_CAPTURE | PREG_SET_ORDER ) ) {
					continue;
				}
				$chunks = array( array( 'lv' => 0, 'name' => '', 'text' => substr( $content, 0, $hm[0][0][1] ) ) );
				foreach ( $hm as $k => $h ) {
					$end      = isset( $hm[ $k + 1 ] ) ? $hm[ $k + 1 ][0][1] : strlen( $content );
					$chunks[] = array( 'lv' => (int) $h[2][0], 'name' => $norm( $h[3][0] ), 'text' => substr( $content, $h[0][1], $end - $h[0][1] ) );
				}
				$find = static function ( $name ) use ( &$chunks, $norm ) {
					foreach ( $chunks as $i => $c ) {
						if ( $i && $c['name'] === $norm( $name ) ) {
							return $i;
						}
					}
					return -1;
				};
				$ok = true;
				foreach ( (array) ( $od['moves'] ?? array() ) as $mv ) {
					$a = $find( $mv['heading'] ?? '' );
					$b = $find( $mv['before'] ?? '' );
					if ( $a < 0 || $b < 0 ) {
						$ok = false;
						break;
					}
					$z = $a + 1;
					while ( $z < count( $chunks ) && $chunks[ $z ]['lv'] > $chunks[ $a ]['lv'] ) {
						$z++;
					}
					$sub   = array_splice( $chunks, $a, $z - $a );
					$delta = isset( $mv['level'] ) ? (int) $mv['level'] - $sub[0]['lv'] : 0;
					if ( $delta ) {
						foreach ( $sub as &$sc ) {
							$lv       = $sc['lv'] + $delta;
							$sc['lv'] = $lv;
							$sc['text'] = preg_replace_callback(
								'~^(?:<!-- wp:heading(?: (\{.*?\}))? -->)?(\s*)<h[1-6]([^>]*)>(.*?)</h[1-6]>~s',
								static function ( $m ) use ( $lv ) {
									$at = '' !== $m[1] ? json_decode( $m[1], true ) : array();
									$at = is_array( $at ) ? $at : array();
									unset( $at['level'] );
									if ( 2 !== $lv ) {
										$at = array_merge( array( 'level' => $lv ), $at );
									}
									return ( false !== strpos( $m[0], '<!-- wp:heading' ) ? '<!-- wp:heading' . ( $at ? ' ' . wp_json_encode( $at, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '' ) . ' -->' : '' ) . $m[2] . '<h' . $lv . $m[3] . '>' . $m[4] . '</h' . $lv . '>';
								},
								$sc['text'],
								1
							);
						}
						unset( $sc );
					}
					$b = $find( $mv['before'] );
					array_splice( $chunks, $b, 0, $sub );
				}
				if ( ! $ok ) {
					continue;
				}
				foreach ( (array) ( $od['bridges'] ?? array() ) as $br ) {
					$a = $find( $br['after_heading'] ?? '' );
					if ( $a < 0 ) {
						continue;
					}
					$cut = strpos( $chunks[ $a ]['text'], '<!-- /wp:heading -->' );
					if ( false === $cut ) {
						$cut = preg_match( '~</h[1-6]>~', $chunks[ $a ]['text'], $em, PREG_OFFSET_CAPTURE ) ? $em[0][1] + strlen( $em[0][0] ) : false;
						if ( false === $cut ) {
							continue;
						}
					} else {
						$cut += strlen( '<!-- /wp:heading -->' );
					}
					$chunks[ $a ]['text'] = substr( $chunks[ $a ]['text'], 0, $cut ) . "\n\n" . $br['html'] . "\n" . ltrim( substr( $chunks[ $a ]['text'], $cut ), "\n" ) ;
				}
				$new = '';
				foreach ( $chunks as $c ) {
					$new .= $c['text'];
				}
				$content   = ( false === strpos( $new, (string) $od['marker'] ) ) ? "<!-- " . $od['marker'] . " -->\n" . $new : $new;
				$changed[] = 'order';
				if ( null === $notes ) {
					$notes = json_decode( (string) get_post_meta( $post->ID, 'footnotes', true ), true );
					$notes = is_array( $notes ) ? $notes : array();
				}
			}

			if ( null !== $notes ) {
				/* Numbers and notes in the order they now appear. */
				$order   = array();
				$content = preg_replace_callback(
					'~<sup data-fn="([^"]+)" class="fn"><a href="#\1" id="\1-link">\d+</a></sup>~',
					static function ( $m ) use ( &$order ) {
						if ( ! in_array( $m[1], $order, true ) ) {
							$order[] = $m[1];
						}
						$n = array_search( $m[1], $order, true ) + 1;
						return '<sup data-fn="' . $m[1] . '" class="fn"><a href="#' . $m[1] . '" id="' . $m[1] . '-link">' . $n . '</a></sup>';
					},
					$content
				);
				$by = array();
				foreach ( $notes as $n ) {
					$by[ $n['id'] ] = $n;
				}
				$sorted = array();
				foreach ( $order as $id ) {
					if ( isset( $by[ $id ] ) ) {
						$sorted[] = $by[ $id ];
						unset( $by[ $id ] );
					}
				}
				self::$journal->record_meta( $post->ID, 'footnotes' );
				update_post_meta( $post->ID, 'footnotes', wp_slash( wp_json_encode( array_merge( $sorted, array_values( $by ) ), JSON_UNESCAPED_UNICODE ) ) );
			}

			$new_ex = (string) ( $data['excerpts'][ $slug ] ?? '' );
			if ( '' !== $new_ex && mb_strlen( $excerpt ) > 150 ) {
				$excerpt   = $new_ex;
				$changed[] = 'excerpt';
			}

			if ( $changed ) {
				self::$journal->record_post_raw( $post->ID, array( 'post_content', 'post_excerpt' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $content, 'post_excerpt' => $excerpt ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $post->ID );
				$done[] = get_the_title( $post ) . ' (' . implode( ', ', array_unique( $changed ) ) . ')';
			}
		}
		if ( $done ) {
			self::row( 'Articles', __( 'Content rules', 'bismika' ), implode( '; ', $done ) );
		}
	}

	/**
	 * 3.0.98: links to other Bible sites point to the verse on the primary
	 * Bible reference instead (inc/data/bible-links.json, each target
	 * verified). In the text and in the notes; journaled.
	 */
	private static function bible_links() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/bible-links.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$from = array();
		$to   = array();
		foreach ( (array) ( $data['links'] ?? array() ) as $pair ) {
			foreach ( array_unique( array( $pair[0], str_replace( '&', '&amp;', $pair[0] ), str_replace( '/', '\/', $pair[0] ), str_replace( array( '/', '&' ), array( '\/', '&amp;' ), $pair[0] ) ) ) as $f ) {
				$from[] = 'href="' . $f . '"';
				$to[]   = 'href="' . $pair[1] . '"';
				$from[] = 'href=\"' . $f . '\"';
				$to[]   = 'href=\"' . str_replace( '/', '\/', $pair[1] ) . '\"';
			}
		}
		$absent = (array) ( $data['absent'] ?? array() );
		/* Any esv.org verse address, and the visible "at ESV.org" after it. */
		$esv = static function ( $text ) use ( $absent ) {
			$text = preg_replace_callback(
				'~https?:(\\\\?/)\\\\?/(?:www\.)?esv\.org\\\\?/verses\\\\?/([1-3]?\+?[A-Za-z]+)\+(\d+):(\d+)\\\\?/~',
				static function ( $m ) use ( $absent ) {
					$book = str_replace( '+', ' ', $m[2] );
					$url  = bismika_bible_url( $book, $m[3], $m[4] );
					if ( in_array( $book . ' ' . $m[3] . ':' . $m[4], $absent, true ) ) {
						$url = preg_replace( '~#v\d+$~', '', $url );
					}
					return '\\' === substr( $m[1], 0, 1 ) ? str_replace( '/', '\\/', $url ) : $url;
				},
				$text
			);
			return str_replace( array( ', at ESV.org', ' at ESV.org' ), '', $text );
		};
		$n = 0;
		$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','draft','pending','private','future')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $ids as $id ) {
			$post = get_post( (int) $id );
			$new  = $esv( str_replace( $from, $to, (string) $post->post_content ) );
			if ( $new !== $post->post_content ) {
				self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $post->ID );
				$n++;
			}
			$notes = (string) get_post_meta( $post->ID, 'footnotes', true );
			if ( '' !== $notes ) {
				$fixed = $esv( str_replace( $from, $to, $notes ) );
				if ( $fixed !== $notes ) {
					self::$journal->record_meta( $post->ID, 'footnotes' );
					update_post_meta( $post->ID, 'footnotes', wp_slash( $fixed ) );
					$n++;
				}
			}
		}
		if ( $n ) {
			self::row( 'Articles', __( 'Bible links', 'bismika' ), sprintf( '%d texts or notes now link to the verse itself', $n ) );
		}
	}

	private static function ledes() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/ledes.json';
		$map  = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! is_array( $map ) || ! $map ) {
			return;
		}
		$set = 0;
		foreach ( $map as $slug => $lede ) {
			$post = bismika_post_by_slug( (string) $slug );
			if ( ! $post || '' === trim( (string) $lede ) || '' !== trim( (string) $post->post_excerpt ) ) {
				continue;
			}
			$text = (string) $lede;
			if ( function_exists( 'bismika_honorifics_convert' ) ) {
				$st   = array();
				$text = (string) bismika_honorifics_convert( $text, $st );
			}
			self::$journal->record_post_raw( (int) $post->ID, array( 'post_excerpt' ) );
			$wpdb->update( $wpdb->posts, array( 'post_excerpt' => $text ), array( 'ID' => (int) $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( (int) $post->ID );
			$set++;
		}
		if ( $set ) {
			self::row( 'Articles', __( 'Summaries', 'bismika' ), sprintf( '%d articles that had no summary under the title now have one. Edit any of them in the Excerpt box of the post editor.', $set ) );
		}
	}

	private static function privacy() {
		$file = BISMIKA_DIR . '/inc/data/pages/privacy-policy.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['content'] ) ) {
			return;
		}
		$id   = (int) get_option( 'wp_page_for_privacy_policy' );
		$page = $id ? get_post( $id ) : null;
		if ( ! $page || 'page' !== $page->post_type || 'trash' === $page->post_status ) {
			$page = bismika_page_by_slug( (string) $data['slug'] );
		}
		$template = $page && false !== strpos( (string) $page->post_content, 'wp-block-privacy-policy-guide' ) || ( $page && false !== strpos( (string) $page->post_content, 'Suggested text:' ) );
		if ( $page && 'publish' === $page->post_status && ! $template ) {
			if ( (int) get_option( 'wp_page_for_privacy_policy' ) !== (int) $page->ID ) {
				self::$journal->record_option( 'wp_page_for_privacy_policy' );
				update_option( 'wp_page_for_privacy_policy', (int) $page->ID );
			}
			self::row( 'Pages', __( 'Privacy Policy', 'bismika' ), 'Already published; left as it is' );
			return;
		}
		$args = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $data['title'],
			'post_name'    => $data['slug'],
			'post_excerpt' => $data['excerpt'] ?? '',
			'post_content' => $data['content'],
		);
		if ( $page ) {
			self::$journal->record_post( $page->ID );
			$args['ID'] = $page->ID;
			$saved      = wp_update_post( wp_slash( $args ), true );
		} else {
			$saved = wp_insert_post( wp_slash( $args ), true );
			if ( ! is_wp_error( $saved ) && $saved ) {
				self::$journal->created_post( (int) $saved );
			}
		}
		if ( is_wp_error( $saved ) || ! $saved ) {
			self::row( 'Pages', __( 'Privacy Policy', 'bismika' ), 'Not saved' );
			return;
		}
		self::$journal->record_option( 'wp_page_for_privacy_policy' );
		update_option( 'wp_page_for_privacy_policy', (int) $saved );
		self::row( 'Pages', __( 'Privacy Policy', 'bismika' ), sprintf( 'Published at %s: what the site collects (comments, the contact form, cookies, Google, Akismet, Cloudflare), for how long, and readers\' rights. Read it and adjust it to your hosting.', get_permalink( (int) $saved ) ) );
	}

	/**
	 * 3.0.2: the Sitemap page uses Rank Math's HTML sitemap. Rank Math draws
	 * one only when "HTML Sitemap" is on (Sitemap Settings, HTML Sitemap),
	 * and the live site had it off, so the page showed the code of the SEO
	 * plugin used before Rank Math. This step switches it on in shortcode
	 * mode with articles, pages, videos and subjects, A to Z with dates,
	 * and puts [rank_math_html_sitemap] on the Sitemap page. Rank Math reads
	 * its settings as it loads, so the map appears from the next page view.
	 * Journaled.
	 */
	/**
	 * 3.0.15: writers named in inc/data/writers.json (slug => name) are set
	 * in each article's Writer field, so the byline is the person, not the
	 * account that published it. Journaled.
	 */
	private static function writers() {
		$file = BISMIKA_DIR . '/inc/data/writers.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['writers'] ) || ! is_array( $data['writers'] ) ) {
			return;
		}
		global $wpdb;
		foreach ( $data['writers'] as $slug => $name ) {
			self::sub( count( $data['writers'] ) );
			$post = get_page_by_path( (string) $slug, OBJECT, 'post' );
			if ( ! $post ) {
				$id   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_old_slug' AND meta_value = %s LIMIT 1", $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$post = $id ? get_post( $id ) : null;
			}
			$name = sanitize_text_field( (string) $name );
			if ( ! $post || '' === $name || get_post_meta( $post->ID, BISMIKA_AUTHOR_META, true ) === $name ) {
				continue;
			}
			self::$journal->record_meta( $post->ID, BISMIKA_AUTHOR_META );
			update_post_meta( $post->ID, BISMIKA_AUTHOR_META, $name );
			self::row( 'Articles', __( 'Writer', 'bismika' ), sprintf( '%1$s: %2$s', get_the_title( $post ), $name ) );
		}
		/* 3.0.256: a bare name line at the head of the text goes once the Writer field shows it. */
		foreach ( (array) ( $data['strip'] ?? array() ) as $slug => $re ) {
			$post = get_page_by_path( (string) $slug, OBJECT, 'post' );
			if ( ! $post || ! get_post_meta( $post->ID, BISMIKA_AUTHOR_META, true ) ) {
				continue;
			}
			$new = preg_replace( (string) $re, '', $post->post_content, 1 );
			if ( null === $new || $new === $post->post_content ) {
				continue;
			}
			self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $post->ID );
			self::row( 'Articles', __( 'Writer', 'bismika' ), sprintf( '%s: name line removed from the text', get_the_title( $post ) ) );
		}
	}

	/**
	 * 3.0.15: the Contribute and Donate page gets the form that takes a
	 * message or a submitted response ([contact_form mode="contribute"]),
	 * under "Contributing Articles", and its pointer to the Contact page
	 * now points to the form. A page that already has a form is left alone.
	 * Journaled.
	 */
	private static function contribute_form() {
		$page = bismika_page_by_slug( 'contribute-and-donate' );
		if ( ! $page ) {
			self::row( 'Pages', __( 'Contribute and Donate', 'bismika' ), 'No page at /contribute-and-donate/: add [contact_form mode="contribute"] where readers should find it' );
			return;
		}
		$content = (string) $page->post_content;
		if ( has_shortcode( $content, 'contact_form' ) || false !== strpos( $content, 'wp:bismika/contact-form' ) ) {
			self::row( 'Pages', __( 'Contribute and Donate', 'bismika' ), 'Already has a form; left as it is' );
			return;
		}
		$blocks = false !== strpos( $content, '<!-- wp:' );
		$form   = $blocks
			? "\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Send us your response</h3>\n<!-- /wp:heading -->\n\n<!-- wp:shortcode -->\n[contact_form mode=\"contribute\"]\n<!-- /wp:shortcode -->\n\n"
			: "\n\n<h3>Send us your response</h3>\n\n[contact_form mode=\"contribute\"]\n\n";
		$new    = preg_replace( '~Details on how to submit articles are available\s*<a href="[^"]*">here</a>\.~i', 'Use the form below to send us your response as a PDF, a Word (.docx) file or a Google Docs link, or to write to the editor.', $content, 1 );
		/* After the referencing guide, else before "Donations", else at the end. */
		if ( preg_match( '~(?:harvard_referencing|harvard-referencing-guide-for-article-submissions)\.pdf[^\n]*\n~i', $new, $m, PREG_OFFSET_CAPTURE ) ) {
			$at = $m[0][1] + strlen( $m[0][0] );
			if ( $blocks && false !== ( $end = strpos( $new, '<!-- /wp:', $at - 1 ) ) ) {
				$at = strpos( $new, '-->', $end ) + 3;
			}
			$new = substr( $new, 0, $at ) . $form . ltrim( substr( $new, $at ) );
		} elseif ( preg_match( '~<h3[^>]*>\s*Donations~i', $new, $m, PREG_OFFSET_CAPTURE ) ) {
			$new = substr( $new, 0, $m[0][1] ) . ltrim( $form ) . substr( $new, $m[0][1] );
		} else {
			$new = rtrim( $new ) . $form;
		}
		self::$journal->record_post_raw( (int) $page->ID, array( 'post_content' ) );
		global $wpdb;
		$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $page->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_post_cache( (int) $page->ID );
		self::row( 'Pages', __( 'Contribute and Donate', 'bismika' ), 'The form for messages and submitted responses (PDF, Word or Google Docs) is on the page, under Contributing Articles' );
	}

	/**
	 * 3.0.20: the Contact page and the Privacy Policy follow the submission
	 * form (3.0.15).
	 *
	 * Contact: "send your submission as an .html or .txt file to
	 * articles[at]..." becomes a pointer to the form on the Contribute and
	 * Donate page (PDF, Word or Google Docs); "Havard" is spelt Harvard; the
	 * empty "let us know" link goes to the form.
	 *
	 * Privacy Policy: the section "Sending us a response" from
	 * inc/data/pages/privacy-policy.json goes in after "Writing to us", and
	 * the date at the foot is today's. A policy that has the section is left
	 * as it is. Journaled.
	 */
	private static function contact_pages() {
		global $wpdb;

		$page = bismika_page_by_slug( 'contact' );
		if ( $page ) {
			$old    = (string) $page->post_content;
			$blocks = false !== strpos( $old, '<!-- wp:' );
			$cd     = bismika_page_by_slug( 'contribute-and-donate' );
			$cd     = $cd ? wp_make_link_relative( get_permalink( $cd ) ) : '/contribute-and-donate/';
			$say    = '<p>Send your article through the form on the <a href="' . esc_url( $cd ) . '#contact-form">Contribute and Donate</a> page, as a PDF, a Word (.docx) file or a Google Docs link.</p>';
			$say    = $blocks ? "<!-- wp:paragraph -->\n" . $say . "\n<!-- /wp:paragraph -->" : $say;
			$new    = preg_replace( '~(?:<!-- wp:paragraph[^>]*-->\s*)?<p[^>]*>\s*You may send your submission.*?difficulty in editing\.?\s*</p>(?:\s*<!-- /wp:paragraph -->)?~is', $say, $old, 1 );
			$new    = str_replace( 'Havard Referencing', 'Harvard Referencing', (string) $new );
			$new    = preg_replace( '~<a href="#">(let us know)</a>~i', '<a href="#contact-form">$1</a>', $new );
			if ( $new && $new !== $old ) {
				self::$journal->record_post_raw( (int) $page->ID, array( 'post_content' ) );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $page->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( (int) $page->ID );
				self::row( 'Pages', __( 'Contact', 'bismika' ), 'Contributing Articles points to the submission form (PDF, Word or Google Docs) instead of .html or .txt files by email' );
			} else {
				self::row( 'Pages', __( 'Contact', 'bismika' ), 'Nothing to change' );
			}
		}

		$file = BISMIKA_DIR . '/inc/data/pages/privacy-policy.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		$id   = (int) get_option( 'wp_page_for_privacy_policy' );
		$pol  = $id ? get_post( $id ) : null;
		if ( empty( $data['content'] ) || ! $pol || 'publish' !== $pol->post_status || ! preg_match( '~<!-- wp:heading \{"anchor":"sending-a-response"\} -->.*?(?=<!-- wp:heading)~s', $data['content'], $m ) ) {
			return;
		}
		$old = (string) $pol->post_content;
		if ( false !== strpos( $old, 'sending-a-response' ) ) {
			self::row( 'Pages', __( 'Privacy Policy', 'bismika' ), 'Already covers submitted responses; left as it is' );
			return;
		}
		$at = strpos( $old, '<!-- wp:heading {"anchor":"embedded-content"} -->' );
		if ( false === $at && preg_match( '~<h2[^>]*>\s*(?:Videos|Changes)~i', $old, $h, PREG_OFFSET_CAPTURE ) ) {
			$at = $h[0][1];
		}
		$add = false !== strpos( $old, '<!-- wp:' ) ? $m[0] : trim( preg_replace( '~<!-- /?wp:[^>]*-->\s*~', '', $m[0] ) ) . "\n\n";
		$new = false === $at ? rtrim( $old ) . "\n\n" . $add : substr( $old, 0, $at ) . $add . substr( $old, $at );
		$new = preg_replace( '~Last updated: [^<.]+~', 'Last updated: ' . wp_date( 'j F Y' ), $new, 1 );
		self::$journal->record_post_raw( (int) $pol->ID, array( 'post_content' ) );
		$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $pol->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_post_cache( (int) $pol->ID );
		self::row( 'Pages', __( 'Privacy Policy', 'bismika' ), 'Added "Sending us a response": what the submission form keeps, where, and for how long' );
	}

	/**
	 * 3.0.25: Bible quotations in the theme's own articles move from the
	 * King James Version to the English Standard Version, and each
	 * reference in their notes and quotation credits links to its verse
	 * (inc/site-setup/bible-esv.php). 3.0.36: inc/data/bible-esv-2.json
	 * takes out the lines that named the site the links lead to.
	 *
	 * inc/data/bible-esv.json lists, for each article, the exact passages to
	 * replace; each is replaced only where it is found, so an article edited
	 * since it was published keeps its edits, and the "Further reading"
	 * lines other articles added keep their place. Run once per article,
	 * journaled.
	 */
	private static function bible_esv() {
		if ( ! function_exists( 'bismika_bible_link_refs' ) ) {
			return;
		}
		/*
		 * 3.0.36: every inc/data/bible-esv*.json, in name order. Articles done
		 * by bible-esv.json are listed by slug; those done by a later file as
		 * "file:slug", so each file runs once per article.
		 */
		$batches = glob( BISMIKA_DIR . '/inc/data/bible-esv*.json' ) ?: array();
		sort( $batches );
		global $wpdb;
		$done = (array) get_option( 'bismika_bible_esv_applied', array() );
		self::$journal->record_option( 'bismika_bible_esv_applied' );
		$changed = array();
		foreach ( $batches as $file ) {
			$data   = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			$prefix = 'bible-esv' === basename( $file, '.json' ) ? '' : basename( $file, '.json' ) . ':';
			foreach ( (array) ( $data['posts'] ?? array() ) as $slug => $pairs ) {
				if ( in_array( $prefix . $slug, $done, true ) ) {
					continue;
				}
				$post = get_page_by_path( (string) $slug, OBJECT, 'post' );
				if ( ! $post ) {
					$id   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_old_slug' AND meta_value = %s LIMIT 1", $slug ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$post = $id ? get_post( $id ) : null;
				}
				if ( ! $post || 'publish' !== $post->post_status ) {
					continue; // Not on the site yet: tried again on a later run.
				}
				$content = (string) $post->post_content;
				$raw     = (string) get_post_meta( $post->ID, 'footnotes', true );
				$notes   = '' !== $raw ? json_decode( $raw, true ) : array();
				$notes   = is_array( $notes ) ? $notes : array();
				foreach ( (array) $pairs as $pair ) {
					if ( ! is_array( $pair ) || 2 !== count( $pair ) ) {
						continue;
					}
					$content = str_replace( (string) $pair[0], (string) $pair[1], $content );
					foreach ( $notes as $k => $n ) {
						if ( isset( $n['content'] ) ) {
							$notes[ $k ]['content'] = str_replace( (string) $pair[0], (string) $pair[1], (string) $n['content'] );
						}
					}
				}
				$content = bismika_bible_link_cites( $content );
				foreach ( $notes as $k => $n ) {
					if ( isset( $n['content'] ) ) {
						$notes[ $k ]['content'] = bismika_bible_link_refs( (string) $n['content'] );
					}
				}
				$new_notes = $notes ? wp_json_encode( $notes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : $raw;
				if ( $content !== (string) $post->post_content || ( $notes && json_decode( $raw, true ) !== $notes ) ) {
					self::$journal->record_post_raw( (int) $post->ID, array( 'post_content' ) );
					$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => (int) $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					if ( $notes && json_decode( $raw, true ) !== $notes ) {
						self::$journal->record_meta( (int) $post->ID, 'footnotes' );
						update_post_meta( (int) $post->ID, 'footnotes', wp_slash( $new_notes ) );
					}
					clean_post_cache( (int) $post->ID );
					$changed[] = get_the_title( $post );
				}
				$done[] = $prefix . (string) $slug;
			}
		}
		update_option( 'bismika_bible_esv_applied', array_values( array_unique( $done ) ), false );
		if ( $changed ) {
			self::row( 'Articles', __( 'Bible quotations', 'bismika' ), 'English Standard Version, each reference linked to its verse: ' . implode( '; ', array_unique( $changed ) ) );
		}
	}

	/**
	 * 3.0.406: Rank Math's "Capitalize Titles" is turned off. It put a capital
	 * on every word of a page title as printed ("Apostasy In Islam", "Al
	 * Faruqi"), over the titles as they are written. Journaled.
	 */
	private static function title_case() {
		$opts = get_option( 'rank-math-options-titles', array() );
		if ( is_array( $opts ) && 'on' === ( $opts['capitalize_titles'] ?? '' ) ) {
			self::$journal->record_option( 'rank-math-options-titles' );
			$opts['capitalize_titles'] = 'off';
			update_option( 'rank-math-options-titles', $opts );
			self::row( 'Rank Math', __( 'Titles', 'bismika' ), 'Capitalize Titles off: page titles print as written' );
		}
	}

	private static function html_sitemap() {
		if ( ! class_exists( '\RankMath\Helper' ) || ! \RankMath\Helper::is_module_active( 'sitemap', false ) ) {
			self::row( 'Rank Math', __( 'HTML sitemap', 'bismika' ), 'Rank Math or its Sitemap module is off: the Sitemap page shows the theme’s own list until it is on' );
			return;
		}
		$opts = get_option( 'rank-math-options-sitemap', array() );
		$opts = is_array( $opts ) ? $opts : array();
		$want = array(
			'html_sitemap'              => 'on',
			'html_sitemap_display'      => 'shortcode',
			'html_sitemap_sort'         => 'alphabetical',
			'html_sitemap_show_dates'   => 'on',
			'html_sitemap_seo_titles'   => 'titles',
			'pt_post_html_sitemap'      => 'on',
			'pt_page_html_sitemap'      => 'on',
			'tax_category_html_sitemap' => 'on',
			/* 940 tags would bury the subjects; one writer needs no author list. */
			'tax_post_tag_html_sitemap' => 'off',
			'authors_html_sitemap'      => 'off',
		);
		if ( post_type_exists( 'bismika_video' ) ) {
			$want['pt_bismika_video_html_sitemap'] = 'on';
		}
		$changed = array_diff_assoc( $want, array_intersect_key( $opts, $want ) );
		if ( $changed ) {
			self::$journal->record_option( 'rank-math-options-sitemap' );
			update_option( 'rank-math-options-sitemap', array_merge( $opts, $want ) );
		}

		/* The Sitemap page carries Rank Math's shortcode, in place of the older plugin's. */
		$page = bismika_page_by_slug( 'sitemap' );
		$done = '';
		if ( $page && false === strpos( (string) $page->post_content, '[rank_math_html_sitemap]' ) ) {
			$content = preg_replace( '~\[(?:wpseo_html_sitemap|bismika_sitemap|aioseo_html_sitemap)[^\]]*\]~', '[rank_math_html_sitemap]', (string) $page->post_content, -1, $n );
			if ( ! $n ) {
				$content = rtrim( $content ) . "\n\n<!-- wp:shortcode -->\n[rank_math_html_sitemap]\n<!-- /wp:shortcode -->";
			}
			self::$journal->record_post_raw( $page->ID, array( 'post_content' ) );
			global $wpdb;
			$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $page->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $page->ID );
			$done = '; the Sitemap page uses its shortcode';
		}
		self::row( 'Rank Math', __( 'HTML sitemap', 'bismika' ), ( $changed ? 'Switched on: articles, pages, videos and subjects, A to Z with dates' : 'Already set as the theme expects' ) . $done );
	}

	/**
	 * 3.0.2: links to sites that moved (inc/data/domains.json), rewritten
	 * everywhere the site stores them: article and page text and excerpts,
	 * custom fields (menu links included), subject and tag fields, comments
	 * and commenters' websites, and Theme Options. Every form of the old
	 * address (http or https, with or without www) becomes the new one;
	 * paths after it are kept. Serialised values are rewritten value by
	 * value. Journaled.
	 */
	private static function domains() {
		$file = BISMIKA_DIR . '/inc/data/domains.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['moves'] ) ) {
			return;
		}
		global $wpdb;
		foreach ( $data['moves'] as $move ) {
			$from = strtolower( trim( (string) $move['from'] ) );
			$to   = untrailingslashit( esc_url_raw( (string) $move['to'] ) );
			if ( '' === $from || '' === $to ) {
				continue;
			}
			$re   = '~(?:https?:)?//(?:www\.)?' . preg_quote( $from, '~' ) . '(?=[/?#"\'\s<)\]]|$)~i';
			$swap = static function ( $value ) use ( $re, $to, &$swap ) {
				if ( is_string( $value ) ) {
					return preg_replace( $re, $to, $value );
				}
				if ( is_array( $value ) ) {
					return array_map( $swap, $value );
				}
				return $value;
			};
			$like = '%' . $wpdb->esc_like( $from ) . '%';
			$n    = array( 'posts' => 0, 'meta' => 0, 'terms' => 0, 'comments' => 0, 'options' => 0 );

			foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_type <> 'revision' AND ( post_content LIKE %s OR post_excerpt LIKE %s )", $like, $like ) ) as $r ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$c = $swap( $r->post_content );
				$e = $swap( $r->post_excerpt );
				if ( $c !== $r->post_content || $e !== $r->post_excerpt ) {
					self::$journal->record_post_raw( (int) $r->ID, array( 'post_content', 'post_excerpt' ) );
					$wpdb->update( $wpdb->posts, array( 'post_content' => $c, 'post_excerpt' => $e ), array( 'ID' => (int) $r->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_post_cache( (int) $r->ID );
					$n['posts']++;
				}
			}
			foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_key FROM {$wpdb->postmeta} WHERE meta_value LIKE %s", $like ) ) as $r ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$old = get_post_meta( (int) $r->post_id, $r->meta_key, true );
				$new = $swap( $old );
				if ( $new !== $old ) {
					self::$journal->record_meta( (int) $r->post_id, $r->meta_key );
					update_post_meta( (int) $r->post_id, $r->meta_key, is_string( $new ) ? wp_slash( $new ) : $new );
					$n['meta']++;
				}
			}
			foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT term_id, meta_key FROM {$wpdb->termmeta} WHERE meta_value LIKE %s", $like ) ) as $r ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$old = get_term_meta( (int) $r->term_id, $r->meta_key, true );
				$new = $swap( $old );
				if ( $new !== $old ) {
					self::$journal->record_term_meta( (int) $r->term_id, $r->meta_key );
					update_term_meta( (int) $r->term_id, $r->meta_key, is_string( $new ) ? wp_slash( $new ) : $new );
					$n['terms']++;
				}
			}
			foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT term_taxonomy_id AS id, description FROM {$wpdb->term_taxonomy} WHERE description LIKE %s", $like ) ) as $r ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$tt = get_term_by( 'term_taxonomy_id', (int) $r->id );
				if ( $tt ) {
					self::$journal->record_term( $tt->term_id, $tt->taxonomy );
					wp_update_term( $tt->term_id, $tt->taxonomy, array( 'description' => $swap( $r->description ) ) );
					$n['terms']++;
				}
			}
			foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT comment_ID, comment_content, comment_author_url FROM {$wpdb->comments} WHERE comment_content LIKE %s OR comment_author_url LIKE %s", $like, $like ) ) as $r ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				self::$journal->record_comment_raw( (int) $r->comment_ID );
				$wpdb->update( $wpdb->comments, array( 'comment_content' => $swap( $r->comment_content ), 'comment_author_url' => $swap( $r->comment_author_url ) ), array( 'comment_ID' => (int) $r->comment_ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_comment_cache( (int) $r->comment_ID );
				$n['comments']++;
			}
			$mods = 'theme_mods_' . get_stylesheet();
			$old  = get_option( $mods );
			if ( is_array( $old ) ) {
				$new = $swap( $old );
				if ( $new !== $old ) {
					self::$journal->record_option( $mods );
					update_option( $mods, $new );
					$n['options']++;
				}
			}
			self::row( 'Links', $from, sprintf( 'Now %1$s: %2$d articles and pages, %3$d fields, %4$d subject or tag records, %5$d comments, Theme Options %6$s', $to, $n['posts'], $n['meta'], $n['terms'], $n['comments'], $n['options'] ? 'updated' : 'already right' ) );
		}
	}

	/**
	 * 3.0.2: the glossary (inc/data/glossary.json). The Glossary Terms type
	 * existed since 2.14 with no terms, so /glossary/ was an empty archive.
	 * Each term the site does not have yet is published, with its kind
	 * (_bismika_gloss_group); terms already there are left as they are.
	 * Journaled.
	 */
	private static function glossary() {
		$file = BISMIKA_DIR . '/inc/data/glossary.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $data['terms'] ) || ! post_type_exists( 'glossary' ) ) {
			return;
		}
		$made = 0;
		$kept = 0;
		foreach ( $data['terms'] as $t ) {
			if ( get_page_by_path( $t['slug'], OBJECT, 'glossary' ) ) {
				$kept++;
				continue;
			}
			$id = wp_insert_post( wp_slash( array(
				'post_type'    => 'glossary',
				'post_status'  => 'publish',
				'post_title'   => $t['title'],
				'post_name'    => $t['slug'],
				'post_excerpt' => $t['excerpt'] ?? '',
				'post_content' => $t['content'],
			) ), true );
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			self::$journal->created_post( (int) $id );
			update_post_meta( (int) $id, '_bismika_gloss_group', sanitize_key( $t['group'] ?? '' ) );
			$made++;
		}
		delete_transient( defined( 'BISMIKA_GLOSSARY_CACHE_KEY' ) ? BISMIKA_GLOSSARY_CACHE_KEY : 'bismika_glossary_terms_v1' );
		self::row( 'Glossary', __( 'Terms', 'bismika' ), sprintf( '%1$d terms published at /glossary/; %2$d already there', $made, $kept ) );
	}

	/**
	 * 3.0.1: one library record per picture. Records added twice by the
	 * images step (see Bismika_Images::old_attachment) are merged into the
	 * original. Journaled.
	 */
	private static function image_dupes() {
		if ( ! class_exists( 'Bismika_Images' ) ) {
			return;
		}
		$r = Bismika_Images::merge_duplicates( self::$journal );
		if ( $r['merged'] ) {
			self::row( 'Images', __( 'Media library', 'bismika' ), sprintf( '%d pictures that had two records now have one; galleries show each picture once', $r['merged'] ) );
		}
		if ( $r['posts'] ) {
			self::row( 'Images', __( 'Articles', 'bismika' ), sprintf( '%d articles and pages now name the remaining record', $r['posts'] ) );
		}
	}

	/**
	 * 3.0.1: written captions and descriptions for pictures that had none
	 * (inc/data/captions.json, keyed by file). A caption or description
	 * already in the library is kept. Journaled.
	 */
	private static function captions() {
		global $wpdb;
		$file = BISMIKA_DIR . '/inc/data/captions.json';
		$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$n    = 0;
		foreach ( (array) $data as $path => $c ) {
			$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value = %s LIMIT 1", $path ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			if ( ! $id ) {
				continue;
			}
			$did = false;
			if ( ! empty( $c['caption'] ) && '' === trim( (string) get_post_field( 'post_excerpt', $id ) ) ) {
				self::$journal->record_post_raw( $id, array( 'post_excerpt' ) );
				$wpdb->update( $wpdb->posts, array( 'post_excerpt' => $c['caption'] ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$did = true;
			}
			if ( ! empty( $c['alt'] ) && '' === trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) {
				self::$journal->record_meta( $id, '_wp_attachment_image_alt' );
				update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $c['alt'] ) );
				$did = true;
			}
			$n += $did ? 1 : 0;
		}
		if ( $n ) {
			self::row( 'Images', __( 'Captions', 'bismika' ), sprintf( '%d pictures have a caption and a description', $n ) );
		}
	}

	/**
	 * 3.0.6: the site icon is the endmark, the Bismika seal that closes every
	 * article (assets/images/site-icon.png). Replaces the icon set by an
	 * earlier setup or carried over from the old site; Undo puts it back.
	 * Switched off in Theme Options (General, Site icon) to keep an icon of
	 * your own.
	 */
	private static function site_icon() {
		if ( ! bismika_opt( 'bismika_endmark_icon' ) ) {
			return;
		}
		$current = (int) get_option( 'site_icon' );
		if ( $current && 'endmark-clear' === get_post_meta( $current, '_bismika_icon', true ) ) { // 3.0.52: the icon on a transparent ground; the white one is replaced.
			return;
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$tmp = wp_tempnam( 'bismika-endmark.png' );
		if ( ! $tmp || ! copy( BISMIKA_DIR . '/assets/images/site-icon.png', $tmp ) ) {
			return;
		}
		$att = media_handle_sideload( array( 'name' => 'bismika-endmark.png', 'tmp_name' => $tmp ), 0, 'Bismika Allahuma' );
		if ( is_wp_error( $att ) ) {
			return;
		}
		self::$journal->created_post( $att );
		update_post_meta( $att, '_bismika_icon', 'endmark-clear' );
		self::$journal->record_option( 'site_icon' );
		update_option( 'site_icon', $att );
		self::row( 'Settings', __( 'Site icon', 'bismika' ), 'set to the endmark, the Bismika seal' );
	}

	private static function images() {
		if ( ! class_exists( 'Bismika_Images' ) ) {
			return;
		}
		global $wpdb;
		$files = Bismika_Images::install_files();
		if ( $files['copied'] ) {
			self::row( 'Images', __( 'Image files', 'bismika' ), sprintf( '%d WebP and AVIF files copied into uploads/images/', $files['copied'] ) );
		}
		if ( $files['failed'] ) {
			self::row( 'Images', __( 'Image files', 'bismika' ), sprintf( '%d files could not be copied; check that wp-content/uploads is writable, then run Site Setup again', $files['failed'] ) );
		}
		$att = Bismika_Images::attachments( self::$journal );
		if ( $att['moved'] ) {
			self::row( 'Images', __( 'Media library', 'bismika' ), sprintf( '%d records now point at the renamed WebP files', $att['moved'] ) );
		}
		if ( $att['created'] ) {
			self::row( 'Images', __( 'Media library', 'bismika' ), sprintf( '%d images used in articles added to the library', $att['created'] ) );
		}

		$ids   = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','draft','pending','private','future')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$stats = array();
		$posts = 0;
		foreach ( $ids as $id ) {
			$post    = get_post( $id );
			$content = Bismika_Images::rewrite( $post->post_content, $att['ids'], $stats );
			if ( $content !== $post->post_content ) {
				self::$journal->record_post( $id );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
				$posts++;
			}
		}
		if ( ! empty( $stats['images'] ) ) {
			self::row( 'Images', __( 'Articles', 'bismika' ), sprintf( '%d images in %d articles and pages now use the new files', $stats['images'], $posts ) );
		}
		if ( ! empty( $stats['text'] ) ) {
			self::row( 'Images', __( 'Words shown as pictures', 'bismika' ), sprintf( '%d pictures of Arabic, Hebrew and Greek are now text', $stats['text'] ) );
		}
		$queued = count( (array) get_option( Bismika_Images::QUEUE, array() ) );
		if ( $queued ) {
			self::row( 'Images', __( 'Image sizes', 'bismika' ), sprintf( '%d images get their smaller sizes in the background, five a minute', $queued ) );
		}
		if ( ! $files['failed'] ) {
			Bismika_Images::remove_source();
		}
	}

	/** Add-ons whose work the theme now does: settings across, add-on off. */
	private static function absorbed() {
		foreach ( bismika_absorbed_take_over( self::$journal ) as $r ) {
			self::row( $r[0], $r[1], $r[2] );
		}
	}

	private static function start_here() {
		foreach ( Bismika_Start_Here::run( array( 'apply' => true ), self::$journal ) as $row ) {
			self::row( $row[0], $row[1], $row[2] );
		}
	}

	/** Slugs of the page templates this theme provides. */
	private static function theme_page_templates() {
		$slugs = array();
		foreach ( get_block_templates( array( 'post_type' => 'page' ) ) as $t ) {
			$slugs[] = $t->slug;
		}
		return array_merge( $slugs, array_keys( wp_get_theme()->get_page_templates() ) );
	}

	private static function pages() {
		$valid = self::theme_page_templates();
		$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'posts_per_page' => -1, 'meta_key' => '_wp_page_template' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key
		$reset = 0;
		foreach ( $pages as $page ) {
			$tpl = (string) get_post_meta( $page->ID, '_wp_page_template', true );
			if ( '' === $tpl || 'default' === $tpl || in_array( $tpl, $valid, true ) ) {
				continue;
			}
			self::$journal->record_meta( $page->ID, '_wp_page_template' );
			update_post_meta( $page->ID, '_wp_page_template', 'default' );
			$reset++;
		}
		if ( $reset ) {
			self::row( 'Pages', __( 'Old page templates', 'bismika' ), sprintf( '%d pages moved to the default page template', $reset ) );
		}

		$sitemap = bismika_page_by_slug( 'sitemap' );
		if ( ! $sitemap || 'publish' !== $sitemap->post_status ) {
			$id = wp_insert_post( wp_slash( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Sitemap',
				'post_name'    => 'sitemap',
				'post_content' => bismika_setup_sitemap_content(),
				'post_author'  => get_current_user_id(),
			) ), true );
			if ( ! is_wp_error( $id ) ) {
				self::$journal->created_post( $id );
				self::row( 'Pages', 'Sitemap', 'created at ' . wp_make_link_relative( get_permalink( $id ) ) );
			}
		}

		foreach ( array( 'contributors' => array( 'Contributors', '[bismika_contributors]' ), 'whats-new' => array( 'What’s New', '[bismika_whats_new]' ) ) as $slug => $def ) {
			$have = bismika_page_by_slug( $slug );
			if ( $have ) {
				continue;
			}
			$id = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $def[0], 'post_name' => $slug, 'post_content' => '<!-- wp:shortcode -->' . $def[1] . '<!-- /wp:shortcode -->', 'post_author' => get_current_user_id() ) ), true );
			if ( ! is_wp_error( $id ) ) {
				self::$journal->created_post( $id );
				self::row( 'Pages', $def[0], 'created at ' . wp_make_link_relative( get_permalink( $id ) ) );
			}
		}

		$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( ! $privacy_id ) {
			$found = bismika_page_by_slug( 'privacy-policy' );
			if ( $found ) {
				self::$journal->record_option( 'wp_page_for_privacy_policy' );
				update_option( 'wp_page_for_privacy_policy', $found->ID );
				$privacy_id = $found->ID;
				self::row( 'Pages', 'Privacy Policy', 'linked as the privacy page' );
			}
		}
		if ( $privacy_id && 'publish' !== get_post_status( $privacy_id ) ) {
			self::row( 'Pages', 'Privacy Policy', 'ACTION NEEDED: the page is not published, so the footer leaves it out' );
		}
	}

	private static function menus() {
		$refs  = (array) get_option( self::NAVS, array() );
		$names = array(
			'primary'  => __( 'Masthead sections', 'bismika' ),
			'sections' => __( 'Footer subjects', 'bismika' ),
			'pages'    => __( 'Footer pages', 'bismika' ),
		);
		self::$journal->record_option( self::NAVS );
		foreach ( bismika_nav_definitions() as $slot => $items ) {
			if ( ! empty( $refs[ $slot ] ) && 'publish' === get_post_status( (int) $refs[ $slot ] ) ) {
				self::row( 'Menus', $names[ $slot ], 'already set up' );
				continue;
			}
			$id = wp_insert_post( wp_slash( array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'publish',
				'post_title'   => $names[ $slot ],
				'post_content' => bismika_nav_markup( $items ),
			) ), true );
			if ( is_wp_error( $id ) ) {
				self::row( 'Menus', $names[ $slot ], 'error: ' . $id->get_error_message() );
				continue;
			}
			self::$journal->created_post( $id );
			$refs[ $slot ] = $id;
			self::row( 'Menus', $names[ $slot ], 'created (edit it in Appearance, Editor, Navigation)' );
		}
		update_option( self::NAVS, $refs );
	}

	/**
	 * 3.0.34: the Glossary in the footer's site pages, after Sitemap. The
	 * footer menu ("Footer pages") is made once and then belongs to the
	 * editor, so the link is added only when the menu has no link to the
	 * Glossary yet; everything else in it stays. Journaled.
	 */
	private static function footer_glossary() {
		$refs = (array) get_option( self::NAVS, array() );
		$id   = (int) ( $refs['pages'] ?? 0 );
		if ( ! $id || 'publish' !== get_post_status( $id ) || ! post_type_exists( 'glossary' ) ) {
			return;
		}
		$url     = (string) get_post_type_archive_link( 'glossary' );
		$content = (string) get_post_field( 'post_content', $id );
		$path    = (string) wp_parse_url( $url, PHP_URL_PATH );
		if ( '' === $url || ( '' !== $path && false !== strpos( str_replace( '\\/', '/', $content ), $path ) ) ) {
			return;
		}
		$link = bismika_nav_markup( array( array( 'Glossary', 'glossary', '' ) ) );
		if ( '' === trim( $link ) ) {
			return;
		}
		/* After the Sitemap link when there is one, else at the end. */
		$sitemap = bismika_page_by_slug( 'sitemap' );
		$at      = false;
		if ( preg_match_all( '~<!-- wp:navigation-link (\{.*?\}) /-->~s', $content, $m, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $m[1] as $i => $attrs ) {
				$a = json_decode( $attrs[0], true );
				if ( ( $sitemap && (int) ( $a['id'] ?? 0 ) === (int) $sitemap->ID ) || 'Sitemap' === ( $a['label'] ?? '' ) ) {
					$at = $m[0][ $i ][1] + strlen( $m[0][ $i ][0] );
				}
			}
		}
		$new = false === $at ? rtrim( $content ) . "\n" . trim( $link ) : substr( $content, 0, $at ) . "\n" . trim( $link ) . substr( $content, $at );
		self::$journal->record_post_raw( $id, array( 'post_content' ) );
		global $wpdb;
		$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_post_cache( $id );
		self::row( 'Menus', __( 'Footer pages', 'bismika' ), 'Glossary added after Sitemap: ' . $url );
	}

	private static function settings() {
		$set = array(
			'thread_comments'       => 1,
			'thread_comments_depth' => 5,
			'page_comments'         => 1,
			'comments_per_page'     => 50,
			'default_comments_page' => 'newest',
			'comment_order'         => 'asc',
		);
		foreach ( $set as $name => $value ) {
			if ( (string) get_option( $name ) !== (string) $value ) {
				self::$journal->record_option( $name );
				update_option( $name, $value );
			}
		}
		self::row( 'Settings', __( 'Comments', 'bismika' ), 'threaded replies five deep, fifty per page, oldest first' );

		$sticky = (array) get_option( 'sticky_posts', array() );
		$added  = 0;
		foreach ( bismika_setup_editors_picks() as $slug ) {
			$post = bismika_post_by_slug( $slug );
			if ( $post && ! in_array( $post->ID, $sticky, true ) ) {
				$sticky[] = $post->ID;
				$added++;
			}
		}
		if ( $added ) {
			self::$journal->record_option( 'sticky_posts' );
			update_option( 'sticky_posts', array_values( array_unique( array_map( 'intval', $sticky ) ) ) );
			self::row( 'Settings', __( 'Editor’s Picks', 'bismika' ), sprintf( '%d articles made sticky', $added ) );
		}
	}

	private static function stored_templates() {
		$stored = get_posts( array(
			'post_type'      => array( 'wp_template', 'wp_template_part' ),
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'tax_query'      => array( array( 'taxonomy' => 'wp_theme', 'field' => 'name', 'terms' => get_stylesheet() ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_tax_query
		) );
		foreach ( $stored as $tpl ) {
			self::$journal->record_post( $tpl->ID );
			wp_update_post( array( 'ID' => $tpl->ID, 'post_status' => 'draft' ) );
			self::row( 'Templates', $tpl->post_title, 'Site Editor copy set to draft, so the theme file applies' );
		}
	}

	private static function categories() {
		$featured = get_term_by( 'slug', 'featured', 'category' );
		if ( $featured && 0 === (int) $featured->count && ! get_objects_in_term( $featured->term_id, 'category' ) ) {
			self::$journal->deleted_term( $featured, array() );
			wp_delete_term( $featured->term_id, 'category' );
			self::row( 'Categories', 'Featured', 'removed (it held no articles)' );
		}

		foreach ( bismika_setup_category_moves() as $slug => $parent_slug ) {
			$term   = get_term_by( 'slug', $slug, 'category' );
			$parent = get_term_by( 'slug', $parent_slug, 'category' );
			if ( ! $term || ! $parent || (int) $term->parent === (int) $parent->term_id ) {
				continue;
			}
			self::$journal->record_term( $term->term_id, 'category' );
			wp_update_term( $term->term_id, 'category', array( 'parent' => $parent->term_id ) );
			self::row( 'Categories', $term->name, 'moved under ' . html_entity_decode( $parent->name, ENT_QUOTES, 'UTF-8' ) );
		}

		$written = 0;
		foreach ( bismika_setup_category_descriptions() as $slug => $text ) {
			$term = get_term_by( 'slug', $slug, 'category' );
			if ( ! $term ) {
				continue;
			}
			$now = trim( wp_strip_all_tags( $term->description ) );
			if ( '' !== $now && strlen( $now ) >= 35 && 0 !== strcasecmp( $now, $term->name ) && false === stripos( $now, 'blssed' ) ) {
				continue;
			}
			self::$journal->record_term( $term->term_id, 'category' );
			wp_update_term( $term->term_id, 'category', array( 'description' => $text ) );
			$written++;
		}
		if ( $written ) {
			self::row( 'Categories', __( 'Descriptions', 'bismika' ), sprintf( '%d written', $written ) );
		}
	}

	private static function tags() {
		$empty = get_terms( array( 'taxonomy' => 'post_tag', 'hide_empty' => false, 'count' => false, 'fields' => 'all' ) );
		$gone  = 0;
		foreach ( (array) $empty as $tag ) {
			if ( 0 !== (int) $tag->count || isset( bismika_sh_tags()[ $tag->slug ] ) ) {
				continue;
			}
			// A tag on a draft or private post counts zero but is still in use: keep it.
			if ( get_objects_in_term( $tag->term_id, 'post_tag' ) ) {
				continue;
			}
			self::$journal->deleted_term( $tag, array() );
			wp_delete_term( $tag->term_id, 'post_tag' );
			$gone++;
		}
		if ( $gone ) {
			self::row( 'Tags', __( 'Unused tags', 'bismika' ), sprintf( '%d removed', $gone ) );
		}
	}

	/**
	 * Tags in lowercase: "Jesus Christ" becomes "jesus christ" and
	 * "Religion_Belief" becomes "religion belief". Writers' names keep their
	 * capitals: "Sam Shamoun" stays (inc/data/author-tags.json, and every
	 * article's Writer name, saved in the option bismika_author_tags). Where
	 * the name is another tag's already, the two become one: its articles
	 * move to the tag that keeps the name. Journaled; inc/blocks.php names
	 * new tags the same way.
	 */
	private static function tag_case() {
		global $wpdb;
		$writers = array();
		foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value <> ''", defined( 'BISMIKA_AUTHOR_META' ) ? BISMIKA_AUTHOR_META : 'guest-author' ) ) as $names ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			foreach ( explode( ',', (string) $names ) as $name ) {
				$name = trim( preg_replace( '/\s+/', ' ', $name ) );
				if ( '' !== $name && strlen( $name ) <= 80 ) {
					$writers[ bismika_lower( $name ) ] = $name;
				}
			}
		}
		self::$journal->record_option( 'bismika_author_tags' );
		update_option( 'bismika_author_tags', array_values( $writers ), false );
		bismika_author_tag_names( true );
		$tags    = get_terms( array( 'taxonomy' => 'post_tag', 'hide_empty' => false ) );
		$renamed = 0;
		$merged  = 0;
		if ( ! $tags || is_wp_error( $tags ) ) {
			return;
		}
		$by_name = array();
		foreach ( $tags as $t ) {
			if ( bismika_tag_name( $t->name ) === $t->name ) {
				$by_name[ $t->name ] = $t;
			}
		}
		foreach ( $tags as $t ) {
			$want = bismika_tag_name( $t->name );
			if ( $want === $t->name ) {
				continue;
			}
			if ( isset( $by_name[ $want ] ) && (int) $by_name[ $want ]->term_id !== (int) $t->term_id ) {
				$keep = $by_name[ $want ];
				foreach ( get_objects_in_term( $t->term_id, 'post_tag' ) as $object ) {
					self::$journal->record_post_terms( (int) $object, array( 'post_tag' ) );
					wp_add_object_terms( (int) $object, (int) $keep->term_id, 'post_tag' );
				}
				self::$journal->deleted_term( $t, array() );
				wp_delete_term( $t->term_id, 'post_tag' );
				$merged++;
				continue;
			}
			self::$journal->record_term( $t->term_id, 'post_tag' );
			$done = wp_update_term( $t->term_id, 'post_tag', array( 'name' => $want ) );
			if ( ! is_wp_error( $done ) ) {
				$by_name[ $want ] = get_term( $t->term_id, 'post_tag' );
				$renamed++;
			}
		}
		if ( $renamed || $merged ) {
			self::row( 'Tags', __( 'Lowercase, writers capitalised', 'bismika' ), sprintf( '%1$d renamed, %2$d merged into a tag with the same name', $renamed, $merged ) );
		}
	}

	/**
	 * An abstract is one paragraph of at most the words set in Theme Options
	 * (100). A box over the limit, or in two or more paragraphs, takes the
	 * seed's text for that article where the seed has a shorter one in one
	 * paragraph. Written straight in the table, so the article keeps its
	 * "updated" date; journaled. Boxes with no such text are listed for the
	 * editor to shorten.
	 */
	private static function abstracts() {
		global $wpdb;
		$max  = max( 1, (int) bismika_opt( 'bismika_abstract_words' ) );
		$box  = '#(<!-- wp:(?:bismika/abstract|abstract-box/abstract)\b[^>]*-->)(.*?)(<!-- /wp:(?:bismika/abstract|abstract-box/abstract) -->)#s';
		$seed = array();
		$file = BISMIKA_DIR . '/seed/posts.json';
		if ( is_readable( $file ) ) {
			foreach ( (array) json_decode( (string) file_get_contents( $file ), true ) as $p ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
				if ( ! empty( $p['slug'] ) && preg_match( $box, (string) ( $p['content'] ?? '' ), $m ) ) {
					$seed[ $p['slug'] ] = trim( $m[2] );
				}
			}
		}
		$ids   = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status NOT IN ('trash','auto-draft','inherit') AND ( post_content LIKE '%wp:bismika/abstract%' OR post_content LIKE '%wp:abstract-box/abstract%' )" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$fixed = 0;
		$long  = array();
		foreach ( $ids as $id ) {
			$post = get_post( (int) $id );
			if ( ! $post || ! preg_match( $box, $post->post_content, $m ) ) {
				continue;
			}
			$paras = preg_match_all( '#<p[\s>]#i', $m[2] );
			$words = bismika_abstract_words( $m[2] );
			if ( $words <= $max && $paras <= 1 ) {
				continue;
			}
			$want = $seed[ $post->post_name ] ?? '';
			if ( '' === $want || $want === trim( $m[2] ) || bismika_abstract_words( $want ) > $max || preg_match_all( '#<p[\s>]#i', $want ) > 1 ) {
				$long[] = get_the_title( $post );
				continue;
			}
			$content = str_replace( $m[0], $m[1] . "\n" . $want . "\n" . $m[3], $post->post_content );
			self::$journal->record_post_raw( $post->ID, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $post->ID );
			$fixed++;
		}
		if ( $fixed ) {
			self::row( 'Abstracts', __( 'One paragraph', 'bismika' ), sprintf( '%1$d shortened to one paragraph of %2$d words or fewer', $fixed, $max ) );
		}
		if ( $long ) {
			self::row( 'Abstracts', __( 'Too long', 'bismika' ), sprintf( 'Shorten in the editor: %s', implode( '; ', $long ) ) );
		}
	}

	/**
	 * Abandoned WP Staging copies are deleted: the tables of a staging site
	 * whose folder no longer exists, kept in the live database under their
	 * own prefix (wpstg0_ and so on). On bismikaallahuma.org that is the July
	 * 2025 copy at /prometheus, 115 tables with its own accounts, comments
	 * and logs. A copy whose folder still holds a WordPress install is left
	 * alone, and so is the site's own prefix. Deleted for good: Undo cannot
	 * bring the tables back. The copy's entry in WP Staging's list goes too.
	 */
	private static function staging() {
		global $wpdb;
		$clones = get_option( 'wpstg_staging_sites', array() );
		$clones = is_array( $clones ) ? $clones : array();
		$want   = array(); // prefix => folder name.
		foreach ( $clones as $key => $clone ) {
			if ( is_array( $clone ) && ! empty( $clone['prefix'] ) ) {
				$want[ (string) $clone['prefix'] ] = (string) ( $clone['directoryName'] ?? '' );
			}
		}
		// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- table names come from SHOW TABLES and are checked against [A-Za-z0-9_].
		foreach ( (array) $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', 'wpstg%\_options' ) ) as $t ) {
			if ( preg_match( '/^(wpstg\d+_)options$/', (string) $t, $m ) && ! isset( $want[ $m[1] ] ) ) {
				$want[ $m[1] ] = '';
			}
		}
		$dropped = 0;
		$copies  = array();
		$kept    = array();
		foreach ( $want as $prefix => $folder ) {
			if ( ! preg_match( '/^[A-Za-z0-9_]+_$/', $prefix ) || $prefix === $wpdb->prefix || 0 === strpos( $wpdb->prefix, $prefix ) ) {
				continue;
			}
			$options = $prefix . 'options';
			if ( $options !== $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $options ) ) ) ) {
				continue;
			}
			/* Only a WP Staging copy: its own options say so. */
			if ( 'true' !== (string) $wpdb->get_var( "SELECT option_value FROM `{$options}` WHERE option_name = 'wpstg_is_staging_site' LIMIT 1" ) ) {
				continue;
			}
			if ( '' === $folder ) {
				$folder = trim( (string) wp_parse_url( (string) $wpdb->get_var( "SELECT option_value FROM `{$options}` WHERE option_name = 'siteurl' LIMIT 1" ), PHP_URL_PATH ), '/' );
			}
			$folder = basename( $folder );
			/* No folder to check, or a WordPress still in it: left alone. */
			if ( '' === $folder || file_exists( trailingslashit( ABSPATH ) . $folder . '/wp-config.php' ) ) {
				$kept[] = '' === $folder ? $prefix : '/' . $folder;
				continue;
			}
			$n = 0;
			foreach ( (array) $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $prefix ) . '%' ) ) as $t ) {
				if ( 0 === strpos( (string) $t, $prefix ) && preg_match( '/^[A-Za-z0-9_]+$/', (string) $t ) ) {
					$wpdb->query( "DROP TABLE IF EXISTS `{$t}`" );
					$n++;
				}
			}
			$dropped += $n;
			$copies[] = '/' . $folder . ' (' . $n . ' tables, ' . $prefix . ')';
			foreach ( $clones as $key => $clone ) {
				if ( is_array( $clone ) && (string) ( $clone['prefix'] ?? '' ) === $prefix ) {
					unset( $clones[ $key ] );
				}
			}
		}
		// phpcs:enable
		if ( $copies ) {
			self::$journal->record_option( 'wpstg_staging_sites' );
			update_option( 'wpstg_staging_sites', $clones );
			self::row( 'Database', __( 'Old staging copies', 'bismika' ), sprintf( 'Deleted for good: %s', implode( '; ', $copies ) ) );
		}
		if ( $kept ) {
			self::row( 'Database', __( 'Staging copies kept', 'bismika' ), sprintf( 'Still installed, or no address to check; left alone: %s', implode( '; ', $kept ) ) );
		}
	}

	/**
	 * What the Newspaper theme (tagDiv) left in the database, deleted for
	 * good: its tagDiv Composer templates (post type tdb_templates: header,
	 * footer, single post, category, author, tag, search, 404 and date) with
	 * their revisions and fields, the mega-menu fields on menu items, the
	 * Composer fields on articles, and its settings (td_011 and its log,
	 * generated CSS and settings, td_live_css_local_storage,
	 * theme_mods_Newspaper). Nothing of it works without Newspaper, and
	 * none of it is shown by this theme. Skipped while Newspaper is the
	 * active theme or its parent.
	 */
	private static function newspaper() {
		global $wpdb;
		if ( 'newspaper' === strtolower( (string) get_template() ) || 'newspaper' === strtolower( (string) get_stylesheet() ) ) {
			return;
		}
		// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders -- table names from $wpdb; ids are integers.
		$ids   = array_map( 'intval', (array) $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'tdb_templates'" ) );
		$posts = 0;
		if ( $ids ) {
			$in    = implode( ',', $ids );
			$all   = array_merge( $ids, array_map( 'intval', (array) $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_parent IN ({$in}) AND post_type = 'revision'" ) ) );
			$in    = implode( ',', $all );
			$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE post_id IN ({$in})" );
			$wpdb->query( "DELETE FROM {$wpdb->term_relationships} WHERE object_id IN ({$in})" );
			$posts = (int) $wpdb->query( "DELETE FROM {$wpdb->posts} WHERE ID IN ({$in})" );
			foreach ( $all as $id ) {
				clean_post_cache( $id );
			}
		}
		$meta = (int) $wpdb->query(
			"DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE 'tdc\\_%' OR meta_key LIKE 'tdb\\_%' OR meta_key LIKE 'td\\_mega\\_menu\\_%'"
			. " OR meta_key IN ('td_post_theme_settings','td_page','td_homepage_loop')"
		);
		$names = (array) $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name REGEXP '^td_[0-9]+(_|$)' OR option_name IN ('td_live_css_local_storage','theme_mods_Newspaper','theme_mods_newspaper')" );
		foreach ( $names as $name ) {
			delete_option( $name );
		}
		// phpcs:enable
		if ( $posts || $meta || $names ) {
			wp_cache_flush();
			self::row( 'Newspaper theme', __( 'Leftovers removed', 'bismika' ), sprintf( 'Deleted for good: %1$d templates and revisions, %2$d fields, %3$d settings', $posts, $meta, count( $names ) ) );
		}
	}

	private static function posts() {
		$ids     = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids' ) );
		$primary = 0;
		$images  = 0;
		$queue   = (array) get_option( self::QUEUE, array() );
		$cleaned = 0;

		foreach ( $ids as $id ) {
			/* Primary category for articles filed under several subjects. */
			$cats = get_the_category( $id );
			$tops = array();
			foreach ( $cats as $cat ) {
				$anc    = get_ancestors( $cat->term_id, 'category' );
				$tops[] = $anc ? end( $anc ) : $cat->term_id;
			}
			if ( count( array_unique( $tops ) ) > 1 && ! get_post_meta( $id, 'rank_math_primary_category', true ) ) {
				$best = bismika_primary_category( $id );
				if ( $best ) {
					self::$journal->record_meta( $id, 'rank_math_primary_category' );
					update_post_meta( $id, 'rank_math_primary_category', $best->term_id );
					$primary++;
				}
			}

			/* Featured image from the first image in the article. */
			if ( ! has_post_thumbnail( $id ) ) {
				$content = (string) get_post_field( 'post_content', $id );
				if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $m ) ) {
					$src = html_entity_decode( $m[1] );
					$att = attachment_url_to_postid( preg_replace( '/-\d+x\d+(?=\.[a-z]+$)/i', '', $src ) );
					if ( $att ) {
						self::$journal->record_meta( $id, '_thumbnail_id' );
						set_post_thumbnail( $id, $att );
						$images++;
					} elseif ( wp_http_validate_url( $src ) || 0 === strpos( $src, '/' ) ) {
						$queue[ $id ] = 0 === strpos( $src, '/' ) ? home_url( $src ) : $src;
					}
				}
			}

			/* Leftovers from the Newspaper theme. */
			foreach ( array( 'td_post_theme_settings', 'td_page', 'td_homepage_loop' ) as $key ) {
				if ( metadata_exists( 'post', $id, $key ) ) {
					self::$journal->record_meta( $id, $key );
					delete_post_meta( $id, $key );
					$cleaned++;
				}
			}
		}

		if ( $primary ) {
			self::row( 'Articles', __( 'Primary category', 'bismika' ), sprintf( '%d articles filed under several subjects now name one as primary', $primary ) );
		}
		if ( $images ) {
			self::row( 'Articles', __( 'Featured images', 'bismika' ), sprintf( '%d set from the first image already in the media library', $images ) );
		}
		if ( $queue ) {
			self::$journal->record_option( self::QUEUE );
			update_option( self::QUEUE, $queue, false );
			if ( ! wp_next_scheduled( 'bismika_setup_images' ) ) {
				wp_schedule_event( time() + 60, 'bismika_minute', 'bismika_setup_images' );
			}
			self::row( 'Articles', __( 'Featured images', 'bismika' ), sprintf( '%d more will be imported in the background, eight a minute', count( $queue ) ) );
		}
		if ( $cleaned ) {
			self::row( 'Articles', __( 'Old theme data', 'bismika' ), sprintf( '%d Newspaper theme fields removed', $cleaned ) );
		}
	}

	/**
	 * Background import of featured images: eight per run.
	 */
	public static function import_images() {
		$queue = (array) get_option( self::QUEUE, array() );
		if ( ! $queue ) {
			wp_clear_scheduled_hook( 'bismika_setup_images' );
			return;
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$journal = new Bismika_Journal( (array) get_option( self::JOURNAL, array() ) );
		$failed  = (int) get_option( self::FAILED, 0 );
		$batch   = array_slice( $queue, 0, 8, true );
		foreach ( $batch as $post_id => $url ) {
			unset( $queue[ $post_id ] );
			if ( has_post_thumbnail( $post_id ) ) {
				continue;
			}
			$att = media_sideload_image( $url, $post_id, null, 'id' );
			if ( is_wp_error( $att ) ) {
				$failed++;
				continue;
			}
			$journal->created_post( $att );
			$journal->record_meta( $post_id, '_thumbnail_id' );
			set_post_thumbnail( $post_id, $att );
		}
		update_option( self::QUEUE, $queue, false );
		update_option( self::FAILED, $failed, false );
		update_option( self::JOURNAL, $journal->entries(), false );
		if ( ! $queue ) {
			wp_clear_scheduled_hook( 'bismika_setup_images' );
		}
	}

	/**
	 * Undo everything the setup recorded.
	 *
	 * @return int Entries reversed.
	 */
	public static function undo() {
		wp_clear_scheduled_hook( 'bismika_setup_images' );
		$journal = new Bismika_Journal( (array) get_option( self::JOURNAL, array() ) );
		$count   = $journal->undo();
		delete_option( self::JOURNAL );
		delete_option( self::QUEUE );
		delete_option( self::FAILED );
		delete_transient( 'bismika_stats' );
		flush_rewrite_rules( false );
		return $count;
	}
}
