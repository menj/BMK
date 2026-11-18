<?php
/**
 * inc/site-setup/class-bismika-journal.php: records what Site Setup changes
 * and puts it back on Undo.
 *
 * Each entry stores the state from before the first change to that item,
 * so a second change to the same item does not overwrite the original.
 *
 * Undo runs in three passes, because order matters:
 *   1. restore options, post meta, terms and deleted terms;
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
		$this->entries = $entries;
		foreach ( $entries as $e ) {
			$this->seen[ $this->id_of( $e ) ] = true;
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
			case 'post':
				return 'post:' . $e['id'];
			case 'term':
				return 'term:' . $e['id'];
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

	public function created_post( $post_id ) {
		$this->entries[] = array( 'op' => 'post_created', 'id' => (int) $post_id );
	}

	public function created_term( $term_id, $taxonomy ) {
		$this->entries[] = array( 'op' => 'term_created', 'id' => (int) $term_id, 'tax' => $taxonomy );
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
