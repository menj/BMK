<?php
/**
 * inc/start-here/class-bismika-start-here.php: builds the reader guides.
 *
 * Creates the starter tags, tags their articles, renames the old page that
 * sits at /for-muslims/, and writes the three guide pages with the Reader
 * guide template. Safe to run again: existing tags are reused, tagged
 * articles are skipped, and guide pages made earlier are left alone unless
 * a rebuild is asked for. Every change is written to the setup journal
 * (when one is given) so Site Setup can undo it.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

class Bismika_Start_Here {

	const META_KEY = '_bismika_guide';

	/**
	 * Run the build.
	 *
	 * @param array                $args    apply (bool), rebuild (bool).
	 * @param Bismika_Journal|null $journal Records changes for Undo.
	 * @return array Report rows: [ step, item, result ].
	 */
	public static function run( array $args = array(), $journal = null ) {
		$args   = wp_parse_args( $args, array( 'apply' => true, 'rebuild' => false ) );
		$report = array();
		self::tags( $args, $report, $journal );
		self::pages( $args, $report, $journal );
		return $report;
	}

	private static function tags( array $args, array &$report, $journal ) {
		foreach ( bismika_sh_tags() as $slug => $tag ) {
			$term = get_term_by( 'slug', $slug, 'post_tag' );
			if ( ! $term ) {
				if ( ! $args['apply'] ) {
					$report[] = array( 'Starter tag', $tag['name'], 'will be created' );
				} else {
					$made = wp_insert_term( $tag['name'], 'post_tag', array( 'slug' => $slug ) );
					if ( is_wp_error( $made ) ) {
						$report[] = array( 'Starter tag', $tag['name'], 'error: ' . $made->get_error_message() );
						continue;
					}
					$term = get_term( $made['term_id'], 'post_tag' );
					if ( $journal ) {
						$journal->created_term( $term->term_id, 'post_tag' );
					}
					$report[] = array( 'Starter tag', $tag['name'], 'created' );
				}
			}
			$tagged = 0;
			foreach ( $tag['posts'] as $post_slug ) {
				$post = function_exists( 'bismika_post_by_slug' ) ? bismika_post_by_slug( (string) $post_slug ) : get_page_by_path( $post_slug, OBJECT, 'post' );
				if ( ! $post || 'publish' !== $post->post_status ) {
					$report[] = array( 'Starter tag', $post_slug, 'article not found, skipped' );
					continue;
				}
				if ( $term && has_term( $term->term_id, 'post_tag', $post ) ) {
					continue;
				}
				if ( $args['apply'] && $term ) {
					wp_set_post_terms( $post->ID, array( (int) $term->term_id ), 'post_tag', true );
				}
				$tagged++;
			}
			if ( $tagged ) {
				/* translators: 1: count, 2: tag */
				$report[] = array( 'Starter tag', $tag['name'], sprintf( $args['apply'] ? '%1$d articles tagged' : '%1$d articles will be tagged', $tagged ) );
			}
		}
	}

	private static function pages( array $args, array &$report, $journal ) {
		foreach ( bismika_sh_pages() as $key => $page ) {
			$problems = array();
			$content  = bismika_sh_page_content( $page, $problems );
			foreach ( $problems as $problem ) {
				$report[] = array( 'Guide page', $page['title'], 'note: ' . $problem );
			}

			$ours = self::find_ours( $key );
			if ( $ours ) {
				if ( ! $args['rebuild'] ) {
					$report[] = array( 'Guide page', $page['title'], 'already set up: ' . wp_make_link_relative( get_permalink( $ours ) ) );
					continue;
				}
				if ( $journal ) {
					$journal->record_post( $ours->ID );
				}
				self::write( $args, $report, $key, $page, $content, $ours->ID, $journal );
				continue;
			}

			$existing = function_exists( 'bismika_page_by_slug' ) ? bismika_page_by_slug( $page['slug'] ) : get_page_by_path( $page['slug'], OBJECT, 'page' );
			if ( $existing ) {
				if ( ! empty( $page['rename'] ) ) {
					self::rename( $args, $report, $existing, $page['rename'], $journal );
				} else {
					$page['slug'] = 'start-here-' . $page['slug'];
				}
			}
			self::write( $args, $report, $key, $page, $content, 0, $journal );
			if ( $existing && ! empty( $page['rename'] ) && $args['apply'] ) {
				self::repoint_menus( $existing->ID, self::find_ours( $key ), $journal );
			}
		}
	}

	/** Move an older page off the address the guide needs. */
	private static function rename( array $args, array &$report, WP_Post $existing, array $to, $journal ) {
		$from = wp_make_link_relative( get_permalink( $existing ) );
		if ( ! $args['apply'] ) {
			$report[] = array( 'Renamed page', $existing->post_title, 'will become "' . $to['title'] . '" at /' . $to['slug'] . '/' );
			return;
		}
		if ( $journal ) {
			$journal->record_post( $existing->ID );
		}
		$done = wp_update_post( wp_slash( array(
			'ID'            => $existing->ID,
			'post_title'    => $to['title'],
			/* 3.0.78: a page already renamed past this slug keeps its address. */
			'post_name'     => ( function_exists( 'bismika_slug_now' ) && bismika_slug_now( $to['slug'] ) === $existing->post_name ) ? $existing->post_name : wp_unique_post_slug( $to['slug'], $existing->ID, $existing->post_status, 'page', $existing->post_parent ),
			'page_template' => 'default',
		) ), true );
		if ( is_wp_error( $done ) ) {
			$report[] = array( 'Renamed page', $existing->post_title, 'error: ' . $done->get_error_message() );
			return;
		}
		update_post_meta( $existing->ID, '_bismika_renamed_from', $from );
		$report[] = array( 'Renamed page', html_entity_decode( $existing->post_title, ENT_QUOTES, 'UTF-8' ), 'now "' . $to['title'] . '" at ' . wp_make_link_relative( get_permalink( $existing->ID ) ) );
	}

	private static function write( array $args, array &$report, $key, array $page, $content, $id, $journal ) {
		if ( ! $args['apply'] ) {
			$report[] = array( 'Guide page', $page['title'], ( $id ? 'will be rebuilt' : 'will be created' ) . ' at /' . $page['slug'] . '/' );
			return;
		}
		$data = array(
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'post_title'    => $page['title'],
			'post_excerpt'  => $page['excerpt'],
			'post_content'  => $content,
			'page_template' => 'page-guide',
		);
		if ( $id ) {
			$data['ID'] = $id;
			$result     = wp_update_post( wp_slash( $data ), true );
		} else {
			$data['post_name']   = $page['slug'];
			$data['post_author'] = self::author();
			$result              = wp_insert_post( wp_slash( $data ), true );
		}
		if ( is_wp_error( $result ) ) {
			$report[] = array( 'Guide page', $page['title'], 'error: ' . $result->get_error_message() );
			return;
		}
		update_post_meta( $result, self::META_KEY, $key );
		if ( ! $id && $journal ) {
			$journal->created_post( $result );
		}
		$report[] = array( 'Guide page', $page['title'], ( $id ? 'rebuilt' : 'created' ) . ' at ' . wp_make_link_relative( get_permalink( $result ) ) );
	}

	/** Menu items that pointed at the renamed page now point at the guide. */
	private static function repoint_menus( $old_id, $new, $journal ) {
		if ( ! $new ) {
			return;
		}
		$items = get_posts( array(
			'post_type'      => 'nav_menu_item',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_query
				array( 'key' => '_menu_item_object_id', 'value' => (string) $old_id ),
				array( 'key' => '_menu_item_object', 'value' => 'page' ),
			),
		) );
		foreach ( $items as $item ) {
			if ( $journal ) {
				$journal->record_meta( $item, '_menu_item_object_id' );
			}
			update_post_meta( $item, '_menu_item_object_id', (string) $new->ID );
		}
	}

	/** The current user when they can publish pages, else the first administrator. */
	private static function author() {
		if ( current_user_can( 'publish_pages' ) ) {
			return get_current_user_id();
		}
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID' ) );
		return $admins ? (int) $admins[0] : 0;
	}

	/** The guide page made for a key, if any. */
	public static function find_ours( $key ) {
		$found = get_posts( array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'private' ),
			'meta_key'       => self::META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key
			'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value
			'posts_per_page' => 1,
		) );
		return $found ? $found[0] : null;
	}
}
