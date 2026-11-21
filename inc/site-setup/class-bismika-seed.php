<?php
/**
 * inc/site-setup/class-bismika-seed.php: brings the site's content in from
 * the JSON files in the theme's seed/ folder.
 *
 * Runs once, as the first Site Setup step. It adds only what the site lacks:
 * a category, tag, article, page, image, comment or menu already present
 * (matched by its address name, its file, or its date and author) stays as
 * it is. Pages that exist with no title or text receive them. When the import
 * succeeds the seed/ folder is deleted and the option bismika_seed_done
 * keeps it from running again, even if a later theme update brings the
 * folder back. Seeded content stays; Undo leaves it in place.
 *
 * Images (3.0.1): the files ship in the theme's media/ folder as WebP and
 * AVIF and are copied into uploads/images/ first. An image record is created only when its file is in the uploads
 * folder. Records whose files are missing wait in bismika_seed_media_pending
 * and are added, with the featured images that use them, as soon as the
 * files arrive (checked hourly while any wait).
 *
 * The seed holds no users, passwords, email or IP addresses. Articles go to
 * the user whose display name matches the seed's author, or to the
 * administrator running Site Setup.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

class Bismika_Seed {

	const DONE    = 'bismika_seed_done';
	const PENDING = 'bismika_seed_media_pending';

	/** Source ID to new ID, by kind. */
	private $map = array( 'term' => array(), 'post' => array(), 'media' => array(), 'comment' => array() );

	/** Counts for the report. */
	public $counts = array();

	/** Featured images waiting for their files: source post ID => source media ID. */
	private $waiting_thumbs = array();

	private $dir;
	private $authors = array();

	public function __construct( $dir = null ) {
		$this->dir = $dir ? $dir : get_stylesheet_directory() . '/seed';
	}

	/** Whether there is a seed to import. */
	public static function available() {
		return ! get_option( self::DONE ) && is_readable( get_stylesheet_directory() . '/seed/manifest.json' );
	}

	private function read( $file ) {
		$path = $this->dir . '/' . $file;
		if ( ! is_readable( $path ) ) {
			return array();
		}
		$data = json_decode( (string) file_get_contents( $path ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		return is_array( $data ) ? $data : array();
	}

	private function bump( $key, $n = 1 ) {
		$this->counts[ $key ] = ( $this->counts[ $key ] ?? 0 ) + $n;
	}

	/**
	 * Import everything the site lacks.
	 *
	 * @return bool True when the import finished.
	 */
	public function run() {
		$manifest = $this->read( 'manifest.json' );
		if ( empty( $manifest['format'] ) ) {
			return false;
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		wp_defer_term_counting( true );
		wp_defer_comment_counting( true );
		kses_remove_filters();

		$this->terms( $this->read( 'terms.json' ) );
		$media = $this->read( 'media.json' );
		if ( class_exists( 'Bismika_Images' ) ) {
			Bismika_Images::install_files(); // 3.0.1: the image files ship in the theme's media/ folder
		}
		$this->media( $media );
		$this->posts( $this->read( 'pages.json' ) );
		$this->posts( $this->read( 'posts.json' ) );
		$this->parents_and_thumbs( $media );
		$this->comments( $this->read( 'comments.json' ) );
		$this->menus( $this->read( 'menus.json' ) );

		kses_init_filters();
		wp_defer_term_counting( false );
		wp_defer_comment_counting( false );

		update_option( self::DONE, array( 'at' => time(), 'source' => $manifest['generated'] ?? '', 'counts' => $this->counts ), false );
		$this->remove_folder();
		return true;
	}

	/* ------------------------------------------------------------------ */

	private function terms( array $terms ) {
		foreach ( $terms as $t ) {
			$found = get_term_by( 'slug', $t['slug'], $t['taxonomy'] );
			if ( $found ) {
				$this->map['term'][ $t['id'] ] = (int) $found->term_id;
				continue;
			}
			$args = array( 'slug' => $t['slug'], 'description' => (string) $t['description'] );
			if ( ! empty( $t['parent'] ) && isset( $this->map['term'][ $t['parent'] ] ) ) {
				$args['parent'] = $this->map['term'][ $t['parent'] ];
			}
			$made = wp_insert_term( wp_slash( $t['name'] ), $t['taxonomy'], wp_slash( $args ) );
			if ( ! is_wp_error( $made ) ) {
				$this->map['term'][ $t['id'] ] = (int) $made['term_id'];
				$this->bump( 'category' === $t['taxonomy'] ? 'categories' : 'tags' );
			} elseif ( $made->get_error_data( 'term_exists' ) ) {
				$this->map['term'][ $t['id'] ] = (int) $made->get_error_data( 'term_exists' );
			}
		}
	}

	/** Attachment ID for an uploads-relative file, if one exists. */
	private function attachment_for( $file ) {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value = %s LIMIT 1", $file ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	private function media( array $media ) {
		$uploads = wp_get_upload_dir();
		$pending = array();
		foreach ( $media as $m ) {
			$id = $this->attachment_for( $m['file'] );
			if ( ! $id && ! empty( $m['old_file'] ) ) {
				// 3.0.1: the site already has this image under its old name;
				// Site Setup's images step moves the record to the new file.
				$id = class_exists( 'Bismika_Images' ) ? Bismika_Images::old_attachment( $m ) : $this->attachment_for( $m['old_file'] );
			}
			if ( $id ) {
				$this->map['media'][ $m['id'] ] = $id;
				continue;
			}
			if ( ! file_exists( trailingslashit( $uploads['basedir'] ) . $m['file'] ) ) {
				$pending[ $m['id'] ] = $m;
				continue;
			}
			$id = $this->insert_media( $m );
			if ( $id ) {
				$this->map['media'][ $m['id'] ] = $id;
				$this->bump( 'images' );
			}
		}
		$this->pending = $pending;
	}

	/** @var array Image records whose files are not here yet. */
	private $pending = array();

	private function insert_media( array $m ) {
		$uploads = wp_get_upload_dir();
		$args    = array(
			'post_title'     => $m['title'],
			'post_name'      => $m['slug'],
			'post_excerpt'   => $m['caption'],
			'post_content'   => $m['description'],
			'post_mime_type' => $m['mime'],
			'post_date'      => $m['date'],
			'post_date_gmt'  => $m['date_gmt'],
			'post_status'    => 'inherit',
			'guid'           => trailingslashit( $uploads['baseurl'] ) . $m['file'],
		);
		if ( $m['id'] < 1000000 && ! get_post( $m['id'] ) ) {
			$args['import_id'] = $m['id'];
		}
		$id = wp_insert_attachment( wp_slash( $args ), false, 0, true );
		if ( is_wp_error( $id ) ) {
			return 0;
		}
		update_post_meta( $id, '_wp_attached_file', $m['file'] );
		if ( is_array( $m['metadata'] ) ) {
			update_post_meta( $id, '_wp_attachment_metadata', $m['metadata'] );
		}
		if ( '' !== (string) $m['alt'] ) {
			update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $m['alt'] ) );
		}
		// Credit and licence of a sourced image (3.0.1), read by inc/schema.php for ImageObject.
		foreach ( (array) ( $m['meta'] ?? array() ) as $key => $value ) {
			if ( 0 === strpos( (string) $key, '_bismika_' ) && is_scalar( $value ) && '' !== (string) $value ) {
				update_post_meta( $id, $key, wp_slash( (string) $value ) );
			}
		}
		return (int) $id;
	}

	/**
	 * When a new article appears (3.0.1). "release" in the seed record is
	 * {"after_days": N, "time": "09:00"}: N days after Site Setup imports it,
	 * at that time in the site's time zone. 0 publishes it at once; a later
	 * date schedules it, and WordPress publishes it then.
	 *
	 * @param array $release The seed record's release field.
	 * @return array post_status, post_date and post_date_gmt.
	 */
	public static function release_dates( array $release ) {
		$days = max( 0, (int) ( $release['after_days'] ?? 0 ) );
		$now  = new DateTimeImmutable( 'now', wp_timezone() );
		if ( 0 === $days ) {
			$when = $now;
		} else {
			$hm   = preg_match( '/^(\d{1,2}):(\d{2})$/', (string) ( $release['time'] ?? '09:00' ), $m ) ? array( (int) $m[1], (int) $m[2] ) : array( 9, 0 );
			$when = $now->modify( '+' . $days . ' days' )->setTime( $hm[0], $hm[1] );
		}
		return array(
			'post_status'   => $when > $now ? 'future' : 'publish',
			'post_date'     => $when->format( 'Y-m-d H:i:s' ),
			'post_date_gmt' => $when->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i:s' ),
		);
	}

	/**
	 * Seed media with an id of 1,000,000 or more gets a new id on insert, so the
	 * image blocks that name it ("id":N and wp-image-N) are pointed at the new one.
	 */
	private function remap_media_ids( $content ) {
		if ( empty( $this->map['media'] ) || false === strpos( (string) $content, 'wp-image-' ) ) {
			return $content;
		}
		$map     = $this->map['media'];
		$content = preg_replace_callback(
			'~(wp-image-|"id":)(\d{7,})\b~',
			static function ( $m ) use ( $map ) {
				$old = (int) $m[2];
				return isset( $map[ $old ] ) ? $m[1] . $map[ $old ] : $m[0];
			},
			(string) $content
		);
		// A root-relative upload path breaks on a site installed in a subfolder.
		$base = trailingslashit( wp_get_upload_dir()['baseurl'] );
		return str_replace( array( 'src="/wp-content/uploads/', 'href="/wp-content/uploads/' ), array( 'src="' . $base, 'href="' . $base ), $content );
	}

	private function author_for( $name ) {
		if ( isset( $this->authors[ $name ] ) ) {
			return $this->authors[ $name ];
		}
		$id = 0;
		if ( '' !== $name ) {
			$users = get_users( array( 'search' => $name, 'search_columns' => array( 'display_name' ), 'number' => 1, 'fields' => 'ID' ) );
			$id    = $users ? (int) $users[0] : 0;
		}
		if ( ! $id ) {
			$id = get_current_user_id();
		}
		if ( ! $id ) {
			$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
			$id     = $admins ? (int) $admins[0] : 1;
		}
		$this->authors[ $name ] = $id;
		return $id;
	}

	private function existing( $slug, $type ) {
		global $wpdb;
		if ( '' === (string) $slug ) {
			return 0;
		}
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_name = %s AND post_type = %s AND post_status NOT IN ('auto-draft','inherit') ORDER BY post_status = 'trash' LIMIT 1", $slug, $type ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	private function posts( array $posts ) {
		foreach ( $posts as $p ) {
			$have = $this->existing( $p['slug'], $p['type'] );
			if ( $have ) {
				$this->map['post'][ $p['id'] ] = $have;
				/* A page that lost its title or text gets them back. */
				$fix = array();
				if ( '' === trim( (string) get_post_field( 'post_content', $have ) ) && '' !== trim( (string) $p['content'] ) ) {
					$fix['post_content'] = $p['content'];
				}
				if ( '' === trim( (string) get_post_field( 'post_title', $have ) ) && '' !== trim( (string) $p['title'] ) ) {
					$fix['post_title'] = $p['title'];
				}
				if ( $fix ) {
					wp_update_post( wp_slash( array( 'ID' => $have ) + $fix ) );
					$this->bump( 'restored' );
				}
				continue;
			}
			$args = array(
				'post_type'         => $p['type'],
				'post_status'       => $p['status'],
				'post_title'        => $p['title'],
				'post_name'         => $p['slug'],
				'post_content'      => $this->remap_media_ids( $p['content'] ),
				'post_excerpt'      => $p['excerpt'],
				'post_date'         => $p['date'],
				'post_date_gmt'     => $p['date_gmt'],
				'comment_status'    => $p['comment_status'],
				'ping_status'       => $p['ping_status'],
				'menu_order'        => $p['menu_order'],
				'post_author'       => $this->author_for( $p['author'] ),
			);
			if ( $p['id'] < 1000000 && ! get_post( $p['id'] ) ) {
				$args['import_id'] = $p['id'];
			}
			if ( isset( $p['release'] ) && is_array( $p['release'] ) ) {
				$args = array_merge( $args, self::release_dates( $p['release'] ) );
			}
			$id = wp_insert_post( wp_slash( $args ), true, false );
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			$this->map['post'][ $p['id'] ] = (int) $id;
			$this->bump( 'page' === $p['type'] ? 'pages' : 'articles' );

			foreach ( (array) $p['terms'] as $tax => $ids ) {
				$new = array_values( array_filter( array_map( function ( $t ) {
					return $this->map['term'][ $t ] ?? 0;
				}, (array) $ids ) ) );
				if ( $new ) {
					wp_set_object_terms( $id, $new, $tax );
				}
			}
			foreach ( (array) $p['meta'] as $key => $value ) {
				if ( '_thumbnail_id' === $key ) {
					$this->waiting_thumbs[ $p['id'] ] = (int) $value;
					continue;
				}
				if ( 'rank_math_primary_category' === $key ) {
					$value = $this->map['term'][ (int) $value ] ?? 0;
					if ( ! $value ) {
						continue;
					}
				}
				if ( '_wp_old_slug' === $key ) {
					foreach ( (array) $value as $old ) {
						add_post_meta( $id, '_wp_old_slug', wp_slash( $old ) );
					}
					continue;
				}
				update_post_meta( $id, $key, is_string( $value ) ? wp_slash( $value ) : $value );
			}
			/* The date the article was last changed, as it was. */
			global $wpdb;
			$wpdb->update( $wpdb->posts, array( 'post_modified' => $p['modified'], 'post_modified_gmt' => $p['modified_gmt'] ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$this->new_posts[ $p['id'] ] = true;
		}
	}

	/** @var array Source IDs of posts this run created. */
	private $new_posts = array();

	/** Page parents, image parents and featured images, once everything has an ID. */
	private function parents_and_thumbs( array $media ) {
		foreach ( array_merge( $this->read( 'pages.json' ) ) as $p ) {
			if ( ! empty( $p['parent'] ) && isset( $this->new_posts[ $p['id'] ], $this->map['post'][ $p['parent'] ] ) ) {
				wp_update_post( array( 'ID' => $this->map['post'][ $p['id'] ], 'post_parent' => $this->map['post'][ $p['parent'] ] ) );
			}
		}
		foreach ( $media as $m ) {
			if ( ! empty( $m['parent'] ) && isset( $this->map['media'][ $m['id'] ], $this->map['post'][ $m['parent'] ] ) && ! wp_get_post_parent_id( $this->map['media'][ $m['id'] ] ) ) {
				wp_update_post( array( 'ID' => $this->map['media'][ $m['id'] ], 'post_parent' => $this->map['post'][ $m['parent'] ] ) );
			}
		}
		$still = array();
		foreach ( $this->waiting_thumbs as $src_post => $src_media ) {
			$post = $this->map['post'][ $src_post ] ?? 0;
			if ( ! $post ) {
				continue;
			}
			if ( isset( $this->map['media'][ $src_media ] ) ) {
				set_post_thumbnail( $post, $this->map['media'][ $src_media ] );
			} elseif ( isset( $this->pending[ $src_media ] ) ) {
				$still[ $post ] = $src_media;
			}
		}
		if ( $this->pending ) {
			update_option( self::PENDING, array( 'media' => $this->pending, 'thumbs' => $still, 'posts' => $this->map['post'] ), false );
			$this->counts['images_waiting'] = count( $this->pending );
		}
	}

	private function comments( array $comments ) {
		usort( $comments, static function ( $a, $b ) {
			return $a['id'] <=> $b['id'];
		} );
		foreach ( $comments as $c ) {
			if ( ! isset( $this->new_posts[ $c['post'] ] ) ) {
				continue;
			}
			$post = $this->map['post'][ $c['post'] ];
			$id   = wp_insert_comment( wp_slash( array(
				'comment_post_ID'      => $post,
				'comment_author'       => $c['author'],
				'comment_author_url'   => $c['author_url'],
				'comment_author_email' => '',
				'comment_author_IP'    => '',
				'comment_agent'        => '',
				'comment_date'         => $c['date'],
				'comment_date_gmt'     => $c['date_gmt'],
				'comment_content'      => $c['content'],
				'comment_type'         => $c['type'],
				'comment_parent'       => $this->map['comment'][ $c['parent'] ] ?? 0,
				'comment_approved'     => 1,
				'user_id'              => 0,
			) ) );
			if ( $id ) {
				$this->map['comment'][ $c['id'] ] = (int) $id;
				$this->bump( 'comments' );
			}
		}
	}

	private function menus( array $menus ) {
		foreach ( $menus as $menu ) {
			if ( wp_get_nav_menu_object( $menu['slug'] ) ) {
				continue;
			}
			$menu_id = wp_create_nav_menu( $menu['name'] );
			if ( is_wp_error( $menu_id ) ) {
				continue;
			}
			$items = array();
			foreach ( $menu['items'] as $item ) {
				$args = array(
					'menu-item-title'     => $item['title'],
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $item['order'],
					'menu-item-parent-id' => $items[ $item['parent'] ] ?? 0,
				);
				if ( 'post_type' === $item['type'] && isset( $this->map['post'][ $item['object_id'] ] ) ) {
					$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => $item['object'], 'menu-item-object-id' => $this->map['post'][ $item['object_id'] ] );
				} elseif ( 'taxonomy' === $item['type'] && isset( $this->map['term'][ $item['object_id'] ] ) ) {
					$args += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => $item['object'], 'menu-item-object-id' => $this->map['term'][ $item['object_id'] ] );
				} elseif ( '' !== (string) $item['url'] ) {
					$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => $item['url'] );
				} else {
					continue;
				}
				$made = wp_update_nav_menu_item( $menu_id, 0, wp_slash( $args ) );
				if ( ! is_wp_error( $made ) ) {
					$items[ $item['id'] ] = (int) $made;
				}
			}
			$this->bump( 'menus' );
		}
	}

	/** Delete the seed folder; the done flag stops a re-run either way. */
	private function remove_folder() {
		if ( ! is_dir( $this->dir ) ) {
			return;
		}
		foreach ( (array) glob( $this->dir . '/*' ) as $file ) {
			if ( is_file( $file ) ) {
				wp_delete_file( $file );
			}
		}
		@rmdir( $this->dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
	}

	/**
	 * Add the image records whose files have arrived, and the featured
	 * images that wait for them.
	 *
	 * @return int Images added.
	 */
	public static function retry_media() {
		$state = get_option( self::PENDING );
		if ( ! is_array( $state ) || empty( $state['media'] ) ) {
			return 0;
		}
		$seed    = new self();
		$uploads = wp_get_upload_dir();
		$added   = 0;
		foreach ( $state['media'] as $src => $m ) {
			$id = $seed->attachment_for( $m['file'] );
			if ( ! $id && file_exists( trailingslashit( $uploads['basedir'] ) . $m['file'] ) ) {
				$id = $seed->insert_media( $m );
				if ( $id && ! empty( $m['parent'] ) && isset( $state['posts'][ $m['parent'] ] ) ) {
					wp_update_post( array( 'ID' => $id, 'post_parent' => $state['posts'][ $m['parent'] ] ) );
				}
				$added += $id ? 1 : 0;
			}
			if ( $id ) {
				foreach ( $state['thumbs'] as $post => $want ) {
					if ( (int) $want === (int) $src && ! has_post_thumbnail( $post ) ) {
						set_post_thumbnail( $post, $id );
						unset( $state['thumbs'][ $post ] );
					}
				}
				unset( $state['media'][ $src ] );
			}
		}
		if ( $state['media'] ) {
			update_option( self::PENDING, $state, false );
		} else {
			delete_option( self::PENDING );
		}
		return $added;
	}
}

/* While image records wait for their files, look for them once an hour. */
add_action( 'admin_init', function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! get_option( Bismika_Seed::PENDING ) || get_transient( 'bismika_seed_media_check' ) ) {
		return;
	}
	set_transient( 'bismika_seed_media_check', 1, HOUR_IN_SECONDS );
	Bismika_Seed::retry_media();
}, 30 );
