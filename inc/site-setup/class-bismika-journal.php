<?php
/**
 * inc/site-setup/class-bismika-journal.php: records what Site Setup changes
 * and puts it back on Undo.
 *
 * Each entry stores the state from before the first change to that item,
 * so a second change to the same item does not overwrite the original.
 *
 * Undo runs in three passes, because order matters:
 *   1. restore options, post meta, terms, deleted terms, renamed tables
 *      and switched-off plugins;
 *   2. delete posts and terms the setup created (frees their slugs and
 *      menu links);
 *   3. restore post fields, so renamed pages take back their old slugs.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

class Bismika_Journal {

	/** @var array[] */
	private $entries = array();

	/** @var array<string,bool> */
	private $seen = array();

	public function __construct( array $entries = array() ) {
		foreach ( $entries as $e ) {
			if ( ! is_array( $e ) || ! isset( $e['op'] ) ) {
				continue;
			}
			$id = $this->id_of( $e );
			if ( isset( $this->seen[ $id ] ) ) {
				continue; // 3.0.254: duplicates from earlier runs are dropped, the earliest kept.
			}
			$this->seen[ $id ] = true;
			$this->entries[]   = $e;
		}
	}

	public function entries() {
		return $this->entries;
	}

	private function id_of( array $e ) {
		switch ( $e['op'] ) {
			case 'option':
				return 'option:' . $e['name'];
			case 'meta':
				return 'meta:' . $e['post'] . ':' . $e['key'];
			case 'term_meta':
				return 'term_meta:' . $e['term'] . ':' . $e['key'];
			case 'comment_raw':
				return 'comment_raw:' . $e['id'];
			case 'post':
				return 'post:' . $e['id'];
			case 'term':
				return 'term:' . $e['id'];
			case 'post_raw':
				/* 3.0.254: one copy per post and column set, the earliest, which is what Undo restores; later copies swelled the journal past what the server could load. */
				return 'post_raw:' . $e['id'] . ':' . implode( ',', array_keys( (array) ( $e['fields'] ?? array() ) ) );
			default:
				return $e['op'] . ':' . wp_json_encode( $e );
		}
	}

	private function add( array $e ) {
		$id = $this->id_of( $e );
		if ( isset( $this->seen[ $id ] ) ) {
			return;
		}
		$this->seen[ $id ] = true;
		$this->entries[]   = $e;
	}

	public function record_option( $name ) {
		$missing = new stdClass();
		$value   = get_option( $name, $missing );
		$this->add( array( 'op' => 'option', 'name' => $name, 'exists' => $value !== $missing, 'value' => $value === $missing ? null : $value ) );
	}

	public function record_meta( $post_id, $key ) {
		$exists = metadata_exists( 'post', $post_id, $key );
		$this->add( array( 'op' => 'meta', 'post' => (int) $post_id, 'key' => $key, 'exists' => $exists, 'value' => $exists ? get_post_meta( $post_id, $key, true ) : null ) );
	}

	/** 3.0.2: a comment's text and website, restored with a direct update. */
	public function record_comment_raw( $comment_id ) {
		$c = get_comment( $comment_id );
		if ( ! $c ) {
			return;
		}
		$this->add( array( 'op' => 'comment_raw', 'id' => (int) $c->comment_ID, 'fields' => array( 'comment_content' => $c->comment_content, 'comment_author_url' => $c->comment_author_url ) ) );
	}

	/** 3.0.2: a term's field (translations of subjects and tags). */
	public function record_term_meta( $term_id, $key ) {
		$exists = metadata_exists( 'term', $term_id, $key );
		$this->add( array( 'op' => 'term_meta', 'term' => (int) $term_id, 'key' => $key, 'exists' => $exists, 'value' => $exists ? get_term_meta( $term_id, $key, true ) : null ) );
	}

	public function record_post( $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post ) {
			return;
		}
		$this->add( array(
			'op'       => 'post',
			'id'       => (int) $post->ID,
			'fields'   => array(
				'post_title'   => $post->post_title,
				'post_name'    => $post->post_name,
				'post_status'  => $post->post_status,
				'post_content' => $post->post_content,
				'post_excerpt' => $post->post_excerpt,
				'post_parent'  => (int) $post->post_parent,
			),
			'template' => (string) get_post_meta( $post->ID, '_wp_page_template', true ),
		) );
	}

	/**
	 * 3.0.1: raw columns of a post that wp_update_post does not take (an
	 * attachment's file type and guid), restored with a direct update.
	 */
	public function record_post_raw( $post_id, array $columns ) {
		$post = get_post( $post_id );
		if ( ! $post ) {
			return;
		}
		$fields = array();
		foreach ( $columns as $c ) {
			$fields[ $c ] = $post->$c;
		}
		$this->add( array( 'op' => 'post_raw', 'id' => (int) $post->ID, 'fields' => $fields ) );
	}

	public function record_term( $term_id, $taxonomy ) {
		$term = get_term( $term_id, $taxonomy );
		if ( ! $term || is_wp_error( $term ) ) {
			return;
		}
		$this->add( array( 'op' => 'term', 'id' => (int) $term->term_id, 'tax' => $taxonomy, 'fields' => array( 'name' => $term->name, 'slug' => $term->slug, 'description' => $term->description, 'parent' => (int) $term->parent ) ) );
	}

	public function deleted_term( WP_Term $term, array $object_ids ) {
		$this->entries[] = array( 'op' => 'term_deleted', 'tax' => $term->taxonomy, 'fields' => array( 'name' => $term->name, 'slug' => $term->slug, 'description' => $term->description, 'parent' => (int) $term->parent ), 'objects' => array_map( 'intval', $object_ids ) );
	}

	/**
	 * 3.0.1: the terms a post has in each taxonomy, put back on Undo.
	 */
	public function record_post_terms( $post_id, array $taxonomies ) {
		$terms = array();
		foreach ( $taxonomies as $tax ) {
			$ids            = wp_get_object_terms( $post_id, $tax, array( 'fields' => 'ids' ) );
			$terms[ $tax ] = is_wp_error( $ids ) ? array() : array_map( 'intval', $ids );
		}
		$this->add( array( 'op' => 'post_terms', 'id' => (int) $post_id, 'terms' => $terms ) );
	}

	/**
	 * 3.0.1: a row removed straight from the database (a doubled image
	 * record), kept whole with its meta so Undo can put it back.
	 */
	public function deleted_post( $post_id ) {
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->posts} WHERE ID = %d", $post_id ), ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( ! $row ) {
			return;
		}
		$meta = $wpdb->get_results( $wpdb->prepare( "SELECT meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d", $post_id ), ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$this->entries[] = array( 'op' => 'post_deleted', 'row' => $row, 'meta' => $meta );
	}

	public function created_post( $post_id ) {
		$this->entries[] = array( 'op' => 'post_created', 'id' => (int) $post_id );
	}

	public function created_rm_redirect( $id ) {
		$this->entries[] = array( 'op' => 'rm_redirect_created', 'id' => (int) $id );
	}

	public function created_term( $term_id, $taxonomy ) {
		$this->entries[] = array( 'op' => 'term_created', 'id' => (int) $term_id, 'tax' => $taxonomy );
	}

	/** A database table moved to a new name; $create builds an empty copy by name. */
	public function renamed_table( $from, $to, $create = '' ) {
		$this->entries[] = array( 'op' => 'table_renamed', 'from' => $from, 'to' => $to, 'create' => $create );
	}

	/**
	 * Move a table to a new name. Where the database refuses a rename, the
	 * rows go into a fresh table built by $create and the old table is dropped.
	 *
	 * @param string $from   Current full name.
	 * @param string $to     New full name (must not exist).
	 * @param string $create Function that builds an empty table by full name.
	 * @return bool
	 */
	public static function move_table( $from, $to, $create = '' ) {
		global $wpdb;
		$from = preg_replace( '/[^A-Za-z0-9_]/', '', $from );
		$to   = preg_replace( '/[^A-Za-z0-9_]/', '', $to );
		$has  = static function ( $t ) use ( $wpdb ) {
			return $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $t ) ) ) === $t; // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		};
		if ( ! $has( $from ) || $has( $to ) ) {
			return false;
		}
		// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- names cleaned above.
		$wpdb->query( "ALTER TABLE `{$from}` RENAME TO `{$to}`" );
		if ( $has( $to ) && ! $has( $from ) ) {
			return true;
		}
		if ( ! $create || ! is_callable( $create ) ) {
			return false;
		}
		call_user_func( $create, $to );
		if ( ! $has( $to ) ) {
			return false;
		}
		$cols = array_intersect( $wpdb->get_col( "SHOW COLUMNS FROM `{$from}`" ), $wpdb->get_col( "SHOW COLUMNS FROM `{$to}`" ) );
		$list = '`' . implode( '`,`', $cols ) . '`';
		if ( false === $wpdb->query( "INSERT INTO `{$to}` ({$list}) SELECT {$list} FROM `{$from}`" ) ) {
			$wpdb->query( "DROP TABLE `{$to}`" );
			return false;
		}
		$wpdb->query( "DROP TABLE `{$from}`" );
		// phpcs:enable
		return true;
	}

	/** A plugin switched off (plugin path relative to the plugins folder). */
	public function deactivated_plugin( $file ) {
		$this->entries[] = array( 'op' => 'plugin_deactivated', 'file' => $file );
	}

	/**
	 * Put everything back.
	 *
	 * @return int Entries reversed.
	 */
	public function undo() {
		$done    = 0;
		$entries = array_reverse( $this->entries );

		foreach ( $entries as $e ) {
			switch ( $e['op'] ) {
				case 'option':
					if ( $e['exists'] ) {
						update_option( $e['name'], $e['value'] );
					} else {
						delete_option( $e['name'] );
					}
					$done++;
					break;
				case 'meta':
					if ( $e['exists'] ) {
						update_post_meta( $e['post'], $e['key'], wp_slash( $e['value'] ) );
					} else {
						delete_post_meta( $e['post'], $e['key'] );
					}
					$done++;
					break;
				case 'comment_raw':
					global $wpdb;
					$wpdb->update( $wpdb->comments, $e['fields'], array( 'comment_ID' => (int) $e['id'] ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					clean_comment_cache( (int) $e['id'] );
					$done++;
					break;
				case 'term_meta':
					if ( $e['exists'] ) {
						update_term_meta( $e['term'], $e['key'], wp_slash( $e['value'] ) );
					} else {
						delete_term_meta( $e['term'], $e['key'] );
					}
					$done++;
					break;
				case 'term':
					if ( term_exists( (int) $e['id'], $e['tax'] ) ) {
						wp_update_term( (int) $e['id'], $e['tax'], wp_slash( $e['fields'] ) );
					}
					$done++;
					break;
				case 'term_deleted':
					$made = wp_insert_term( $e['fields']['name'], $e['tax'], wp_slash( array( 'slug' => $e['fields']['slug'], 'description' => $e['fields']['description'], 'parent' => $e['fields']['parent'] ) ) );
					if ( ! is_wp_error( $made ) ) {
						foreach ( $e['objects'] as $object ) {
							wp_add_object_terms( $object, (int) $made['term_id'], $e['tax'] );
						}
					}
					$done++;
					break;
				case 'post_raw':
					global $wpdb;
					if ( get_post( $e['id'] ) ) {
						$wpdb->update( $wpdb->posts, $e['fields'], array( 'ID' => $e['id'] ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
						clean_post_cache( $e['id'] );
						if ( isset( $e['fields']['post_status'] ) && 'future' !== $e['fields']['post_status'] ) {
							wp_clear_scheduled_hook( 'publish_future_post', array( (int) $e['id'] ) );
						}
					}
					$done++;
					break;
				case 'post_deleted':
					global $wpdb;
					if ( ! get_post( (int) $e['row']['ID'] ) ) {
						$wpdb->insert( $wpdb->posts, $e['row'] ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
						foreach ( (array) $e['meta'] as $m ) {
							$wpdb->insert( $wpdb->postmeta, array( 'post_id' => (int) $e['row']['ID'], 'meta_key' => $m['meta_key'], 'meta_value' => $m['meta_value'] ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
						}
						clean_post_cache( (int) $e['row']['ID'] );
					}
					$done++;
					break;
				case 'post_terms':
					if ( get_post( $e['id'] ) ) {
						foreach ( (array) $e['terms'] as $tax => $ids ) {
							wp_set_object_terms( (int) $e['id'], array_map( 'intval', (array) $ids ), $tax );
						}
					}
					$done++;
					break;
				case 'rm_redirect_created':
					if ( class_exists( '\\RankMath\\Redirections\\DB' ) ) {
						\RankMath\Redirections\DB::delete( array( (int) $e['id'] ) );
					}
					$done++;
					break;
				case 'table_renamed':
					self::move_table( $e['to'], $e['from'], isset( $e['create'] ) ? $e['create'] : '' );
					$done++;
					break;
				case 'plugin_deactivated':
					require_once ABSPATH . 'wp-admin/includes/plugin.php';
					if ( file_exists( WP_PLUGIN_DIR . '/' . $e['file'] ) && ! is_plugin_active( $e['file'] ) ) {
						activate_plugin( $e['file'], '', false, true );
					}
					$done++;
					break;
			}
		}

		foreach ( $entries as $e ) {
			if ( 'post_created' === $e['op'] ) {
				wp_delete_post( $e['id'], true );
				$done++;
			} elseif ( 'term_created' === $e['op'] ) {
				wp_delete_term( $e['id'], $e['tax'] );
				$done++;
			}
		}

		foreach ( $entries as $e ) {
			if ( 'post' !== $e['op'] || ! get_post( $e['id'] ) ) {
				continue;
			}
			// WordPress refuses to save a page that names a template the theme lacks:
			// lift the template off for the save and put it back afterwards.
			delete_post_meta( $e['id'], '_wp_page_template' );
			wp_update_post( wp_slash( array_merge( array( 'ID' => $e['id'] ), $e['fields'] ) ) );
			if ( '' !== $e['template'] ) {
				update_post_meta( $e['id'], '_wp_page_template', $e['template'] );
			}
			$done++;
		}
		return $done;
	}
}
