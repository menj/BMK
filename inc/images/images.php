<?php
/**
 * inc/images/images.php: the site's images in WebP and AVIF, with descriptive
 * names in subject folders, and words once shown as pictures shown as text.
 *
 * 3.0.1. The theme ships each image it serves once, at full size, under
 * media/images/{subject}/ (WebP always; AVIF beside it where AVIF is the
 * smaller file). Site Setup's "images" step (and the seed, on a fresh site)
 * copies them into wp-content/uploads/images/, points the media library and
 * every article at them, and turns the 90 pictures of Arabic, Hebrew and
 * Greek words and passages into real text. WordPress then makes the smaller
 * sizes on the server, in the background, a few images a minute.
 *
 * inc/data/image-map.json holds the mapping, built from the uploads archive
 * of November 2026:
 *   files      old uploads-relative path (lower case) => new path
 *   urls       other old addresses (dead /upload/ folder, hotlinks) => new path
 *   text_keys  old path or address => text id;  text  id => {kind, lang, text|html, ref}
 *   records    media library records: old file, new file, title, alt, parent, metadata
 *
 * Front end: an image with an AVIF copy is served in <picture>, AVIF first,
 * WebP as the fallback, through the content, featured image and
 * wp_get_attachment_image filters.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

class Bismika_Images {

	const QUEUE = 'bismika_images_subsizes';
	const HOOK  = 'bismika_images_subsizes';

	private static $map = null;

	/** The mapping file, read once. */
	public static function map() {
		if ( null === self::$map ) {
			$file      = BISMIKA_DIR . '/inc/data/image-map.json';
			$data      = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
			self::$map = is_array( $data ) ? $data : array( 'files' => array(), 'urls' => array(), 'text' => array(), 'text_keys' => array(), 'records' => array() );
		}
		return self::$map;
	}

	/** The folder in the theme that carries the image files. */
	public static function source_dir() {
		return BISMIKA_DIR . '/media';
	}

	/**
	 * Copy the shipped images into the uploads folder. Files already there
	 * are left alone.
	 *
	 * @return array{copied:int,present:int,failed:int}
	 */
	public static function install_files() {
		$out = array( 'copied' => 0, 'present' => 0, 'failed' => 0 );
		$src = self::source_dir();
		if ( ! is_dir( $src ) ) {
			return $out;
		}
		$base = trailingslashit( wp_get_upload_dir()['basedir'] );
		$it   = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $src, FilesystemIterator::SKIP_DOTS ) );
		foreach ( $it as $f ) {
			if ( ! $f->isFile() || ! preg_match( '/\.(webp|avif)$/i', $f->getFilename() ) ) {
				continue;
			}
			$rel  = ltrim( str_replace( '\\', '/', substr( $f->getPathname(), strlen( $src ) ) ), '/' );
			$dest = $base . $rel;
			if ( file_exists( $dest ) ) {
				$out['present']++;
				continue;
			}
			wp_mkdir_p( dirname( $dest ) );
			if ( @copy( $f->getPathname(), $dest ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
				$out['copied']++;
			} else {
				$out['failed']++;
			}
		}
		return $out;
	}

	/** Delete the theme's media/ folder once every file is in uploads. */
	public static function remove_source() {
		$src = self::source_dir();
		/* 3.0.179: never inside a git checkout (a development copy linked as the theme); deleting there removed media/ from the repository in 3.0.173. */
		if ( ! is_dir( $src ) || file_exists( BISMIKA_DIR . '/.git' ) ) {
			return;
		}
		$it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $src, FilesystemIterator::SKIP_DOTS ), RecursiveIteratorIterator::CHILD_FIRST );
		foreach ( $it as $f ) {
			$f->isDir() ? @rmdir( $f->getPathname() ) : wp_delete_file( $f->getPathname() ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions
		}
		@rmdir( $src ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions
	}

	/**
	 * What an old image address now is.
	 *
	 * @return array|null ['file', new uploads-relative path] or ['text', id].
	 */
	public static function resolve( $url ) {
		$map = self::map();
		$url = trim( html_entity_decode( (string) $url, ENT_QUOTES, 'UTF-8' ), " \t\n\r\\" );
		$url = preg_replace( '/[?#].*$/', '', $url );
		if ( '' === $url ) {
			return null;
		}
		$keys = array();
		if ( preg_match( '~(?:^|/)wp-content/uploads?/(.+)$~i', $url, $m ) ) {
			$keys[] = strtolower( rawurldecode( $m[1] ) );
			$keys[] = strtolower( basename( rawurldecode( $m[1] ) ) ); // an old copy in a dated folder
		} else {
			$keys[] = strtolower( $url );
		}
		foreach ( array_unique( $keys ) as $key ) {
			if ( isset( $map['text_keys'][ $key ] ) ) {
				return array( 'text', (string) $map['text_keys'][ $key ] );
			}
			if ( isset( $map['files'][ $key ] ) ) {
				return array( 'file', $map['files'][ $key ] );
			}
			if ( isset( $map['urls'][ $key ] ) ) {
				return array( 'file', $map['urls'][ $key ] );
			}
		}
		return null;
	}

	/** Absolute address of an uploads-relative path. */
	public static function url( $rel ) {
		return trailingslashit( wp_get_upload_dir()['baseurl'] ) . ltrim( $rel, '/' );
	}

	/**
	 * Markup for a text that replaces a picture.
	 *
	 * @param string $id   Text id.
	 * @param string $mode block, line (a span set on its own line) or inline.
	 */
	public static function text_html( $id, $mode ) {
		$map = self::map();
		if ( empty( $map['text'][ $id ] ) ) {
			return '';
		}
		$t    = $map['text'][ $id ];
		$lang = esc_attr( $t['lang'] );
		if ( 'html' === $t['kind'] ) {
			$html = $t['html'];
			if ( 'block' !== $mode ) {
				// Inside a paragraph or list item a <p> or <table> would break the markup.
				$html = preg_replace( '~<p\b([^>]*)>~i', '<span$1 data-bismika-p>', $html );
				$html = preg_replace( '~</p>~i', '</span>', $html );
				$html = '<span class="bismika-script is-line">' . $html . '</span>';
			}
			return $html;
		}
		$text = nl2br( esc_html( $t['text'] ), false );
		$ref  = ! empty( $t['ref'] ) ? ' data-ref="' . esc_attr( $t['ref'] ) . '"' : '';
		$dir  = in_array( $t['lang'], array( 'ar', 'he', 'arc' ), true ) ? ' dir="rtl"' : '';
		$cls  = array(
			'quran'          => 'bismika-quran',
			'arabic'         => 'bismika-citation',
			'arabic-passage' => 'bismika-citation',
			'hebrew'         => 'bismika-hebrew',
			'greek'          => 'bismika-greek',
		);
		$c = $cls[ $t['kind'] ] ?? 'bismika-script';
		if ( 'block' === $mode ) {
			if ( 'quran' === $t['kind'] ) {
				return '<blockquote class="bismika-quran-verse" lang="' . $lang . '"' . $dir . $ref . '><p class="bismika-quran-verse__text">' . $text . '</p></blockquote>';
			}
			if ( 'arabic-passage' === $t['kind'] ) {
				return '<blockquote class="bismika-hadith-text" lang="' . $lang . '"' . $dir . $ref . '><p class="bismika-hadith-text__arabic bismika-hadith">' . $text . '</p></blockquote>';
			}
			return '<p class="' . $c . ' bismika-script" lang="' . $lang . '"' . $dir . $ref . '>' . $text . '</p>';
		}
		return '<span class="' . $c . ' bismika-script' . ( 'line' === $mode ? ' is-line' : '' ) . '" lang="' . $lang . '"' . $dir . $ref . '>' . $text . '</span>';
	}

	/**
	 * Rewrite one article: pictures of text become text, old image addresses
	 * become the new files.
	 *
	 * @param string $html  Post content.
	 * @param array  $ids   New uploads-relative path => attachment ID.
	 * @param array  $stats Counts, by reference.
	 */
	public static function rewrite( $html, array $ids, array &$stats ) {
		$html = self::replace_text_images( $html, $stats );
		$html = self::replace_addresses( $html, $ids, $stats );
		return $html;
	}

	private static function replace_text_images( $html, array &$stats ) {
		if ( ! preg_match_all( '~<img\b[^>]*>~i', $html, $all, PREG_OFFSET_CAPTURE ) ) {
			return $html;
		}
		foreach ( array_reverse( $all[0] ) as $m ) {
			list( $tag, $start ) = $m;
			if ( ! preg_match( '~\bsrc\s*=\s*\\\\?(["\'])(.*?)\\\\?\1~is', $tag, $s ) ) {
				continue;
			}
			$hit = self::resolve( $s[2] );
			if ( ! $hit || 'text' !== $hit[0] ) {
				continue;
			}
			$end = $start + strlen( $tag );
			// A link around the picture goes with it.
			$pre = substr( $html, 0, $start );
			if ( preg_match( '~<a\b[^>]*>\s*$~i', $pre, $a ) && preg_match( '~^\s*</a>~i', substr( $html, $end ), $z ) ) {
				$start -= strlen( $a[0] );
				$end   += strlen( $z[0] );
			}
			$before = substr( $html, 0, $start );
			$after  = substr( $html, $end );

			// A whole image block becomes an HTML block.
			if ( preg_match( '~<!--\s*wp:image\b[^>]*-->\s*<figure\b[^>]*>\s*$~i', $before, $b )
				&& preg_match( '~^\s*(?:<figcaption\b.*?</figcaption>\s*)?</figure>\s*<!--\s*/wp:image\s*-->~is', $after, $e ) ) {
				$html = substr( $before, 0, -strlen( $b[0] ) ) . "<!-- wp:html -->\n" . self::text_html( $hit[1], 'block' ) . "\n<!-- /wp:html -->" . substr( $after, strlen( $e[0] ) );
				$stats['text'] = ( $stats['text'] ?? 0 ) + 1;
				continue;
			}
			$own_line = preg_match( '~(^|\n|<br\s*/?>|<p\b[^>]*>|<ul\b[^>]*>|<li\b[^>]*>|<center>|<div\b[^>]*>|<figure\b[^>]*>)\s*$~i', $before )
				&& preg_match( '~^\s*(\r?\n|<br|</p>|</ul>|</li>|</center>|</div>|</figure>|<footnote|$)~i', $after );
			$mode = 'inline';
			if ( $own_line ) {
				$mode = self::inside_open( $before, array( 'p', 'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'a', 'em', 'strong', 'span' ) ) ? 'line' : 'block';
			}
			$html          = $before . self::text_html( $hit[1], $mode ) . $after;
			$stats['text'] = ( $stats['text'] ?? 0 ) + 1;
		}
		return $html;
	}

	/** Whether the text before a point leaves one of these elements open. */
	private static function inside_open( $before, array $tags ) {
		foreach ( $tags as $t ) {
			$open  = strripos( $before, '<' . $t . '>' );
			$open2 = preg_match_all( '~<' . $t . '\b[^>]*>~i', $before, $o, PREG_OFFSET_CAPTURE ) ? end( $o[0] )[1] : false;
			$open  = max( false === $open ? -1 : $open, false === $open2 ? -1 : $open2 );
			if ( $open < 0 ) {
				continue;
			}
			$close = strripos( $before, '</' . $t . '>' );
			if ( false === $close || $close < $open ) {
				return true;
			}
		}
		return false;
	}

	private static function replace_addresses( $html, array $ids, array &$stats ) {
		// Every <img> first: new address, the attachment class, no stale srcset.
		$html = preg_replace_callback(
			'~<img\b[^>]*>~i',
			static function ( $m ) use ( $ids, &$stats ) {
				$tag = $m[0];
				if ( ! preg_match( '~\bsrc\s*=\s*\\\\?(["\'])(.*?)\\\\?\1~is', $tag, $s ) ) {
					return $tag;
				}
				$hit = self::resolve( $s[2] );
				if ( ! $hit || 'file' !== $hit[0] ) {
					return $tag;
				}
				$new = self::url( $hit[1] );
				$tag = str_replace( $s[0], 'src=' . $s[1] . esc_url( $new ) . $s[1], $tag );
				$tag = preg_replace( '~\s(srcset|sizes|data-orig-file|data-medium-file|data-large-file|data-lazy-src|data-src)\s*=\s*(["\']).*?\2~is', '', $tag );
				$id  = $ids[ $hit[1] ] ?? 0;
				if ( $id && ! preg_match( '~\bwp-image-\d+\b~', $tag ) ) {
					$tag = preg_match( '~\bclass\s*=\s*(["\'])~i', $tag )
						? preg_replace( '~\bclass\s*=\s*(["\'])~i', 'class=$1wp-image-' . $id . ' ', $tag, 1 )
						: preg_replace( '~^<img\b~i', '<img class="wp-image-' . $id . '"', $tag );
				}
				$stats['images'] = ( $stats['images'] ?? 0 ) + 1;
				return $tag;
			},
			$html
		);
		// Links to image files and Gutenberg block attributes.
		$html = preg_replace_callback(
			'~(\bhref\s*=\s*|"url"\s*:\s*)(["\'])((?:https?:)?//[^"\']+?|/wp-content/[^"\']+?)\.(jpe?g|png|gif|webp|avif|bmp)\2~i',
			static function ( $m ) {
				$hit = self::resolve( $m[3] . '.' . $m[4] );
				if ( ! $hit || 'file' !== $hit[0] ) {
					return $m[0];
				}
				return $m[1] . $m[2] . esc_url( self::url( $hit[1] ) ) . $m[2];
			},
			$html
		);
		return $html;
	}

	/* ------------------------------------------------------------------ */

	/** Attachment ID for an uploads-relative file. */
	public static function attachment_for( $file ) {
		global $wpdb;
		return $file ? (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value = %s LIMIT 1", $file ) ) : 0; // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	/**
	 * The library record that still holds a record's original file.
	 *
	 * Most records in the image map name the old file with its year and
	 * month folder; 205 name it without one ("l001.jpg" for
	 * 2010/03/l001.jpg). Those are matched on the record's own ID first, then
	 * on the one file of that name in the library. Before 3.0.1's tenth
	 * setup they matched nothing, and the images step added a second record
	 * for the same picture (the doubled galleries).
	 *
	 * @since 3.0.1
	 */
	public static function old_attachment( array $r ) {
		global $wpdb;
		$old = isset( $r['old_file'] ) ? (string) $r['old_file'] : '';
		if ( '' === $old ) {
			return 0;
		}
		$id = self::attachment_for( $old );
		if ( $id || false !== strpos( $old, '/' ) ) {
			return $id;
		}
		$rid = isset( $r['id'] ) ? (int) $r['id'] : 0;
		if ( $rid && 'attachment' === get_post_type( $rid ) && basename( (string) get_post_meta( $rid, '_wp_attached_file', true ) ) === $old ) {
			return $rid;
		}
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 2", '%/' . $wpdb->esc_like( $old ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return 1 === count( $ids ) ? (int) $ids[0] : 0;
	}

	/**
	 * Merge the doubled library records into one.
	 *
	 * Where a picture has two records, the original (with its old ID, which
	 * old articles, galleries and featured images use) takes the new WebP
	 * file, everything that named the second record names the original, and
	 * the second record goes. Its file stays: both records shared it.
	 *
	 * @since 3.0.1
	 * @param Bismika_Journal|null $journal Records each change for Undo.
	 * @return array{merged:int,posts:int}
	 */
	public static function merge_duplicates( $journal = null ) {
		global $wpdb;
		$out   = array( 'merged' => 0, 'posts' => 0 );
		$base  = trailingslashit( wp_get_upload_dir()['basedir'] );
		$queue = (array) get_option( self::QUEUE, array() );
		$swap  = array(); // duplicate ID => original ID
		foreach ( self::map()['records'] as $r ) {
			$new = self::attachment_for( $r['file'] );
			$old = self::old_attachment( $r );
			if ( ! $new || ! $old || $new === $old || ! file_exists( $base . $r['file'] ) ) {
				continue;
			}
			if ( $journal ) {
				foreach ( array( '_wp_attached_file', '_wp_attachment_metadata', '_wp_attachment_image_alt' ) as $k ) {
					$journal->record_meta( $old, $k );
				}
				$journal->record_post_raw( $old, array( 'post_mime_type', 'guid', 'post_excerpt' ) );
			}
			$meta = wp_get_attachment_metadata( $new );
			self::point( $old, $r );
			if ( ! empty( $meta['sizes'] ) ) {
				update_post_meta( $old, '_wp_attachment_metadata', $meta );
			}
			$alt = (string) get_post_meta( $new, '_wp_attachment_image_alt', true );
			if ( '' !== $alt && '' === (string) get_post_meta( $old, '_wp_attachment_image_alt', true ) ) {
				update_post_meta( $old, '_wp_attachment_image_alt', wp_slash( $alt ) );
			}
			$caption = (string) get_post_field( 'post_excerpt', $new );
			if ( '' !== $caption && '' === (string) get_post_field( 'post_excerpt', $old ) ) {
				$wpdb->update( $wpdb->posts, array( 'post_excerpt' => $caption ), array( 'ID' => $old ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $old );
			}
			foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_thumbnail_id' AND meta_value = %s", (string) $new ) ) as $pid ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				if ( $journal ) {
					$journal->record_meta( (int) $pid, '_thumbnail_id' );
				}
				update_post_meta( (int) $pid, '_thumbnail_id', $old );
			}
			if ( $journal ) {
				$journal->deleted_post( $new );
			}
			$wpdb->delete( $wpdb->postmeta, array( 'post_id' => $new ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->delete( $wpdb->posts, array( 'ID' => $new ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $new );
			unset( $queue[ $new ] );
			if ( empty( $meta['sizes'] ) ) {
				$queue[ $old ] = $old;
			}
			$swap[ $new ] = $old;
			$out['merged']++;
		}
		if ( ! $swap ) {
			return $out;
		}
		update_option( self::QUEUE, $queue, false );

		/* Articles that name a removed record. */
		$like  = array();
		foreach ( array_keys( $swap ) as $n ) {
			$like[] = $wpdb->prepare( 'post_content LIKE %s', '%' . $n . '%' );
		}
		$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type NOT IN ('revision','attachment') AND (" . implode( ' OR ', $like ) . ')' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		foreach ( $ids as $id ) {
			$content = (string) get_post_field( 'post_content', $id, 'raw' );
			$fixed   = self::swap_ids( $content, $swap );
			if ( $fixed !== $content ) {
				if ( $journal ) {
					$journal->record_post( (int) $id );
				}
				$wpdb->update( $wpdb->posts, array( 'post_content' => $fixed ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( (int) $id );
				$out['posts']++;
			}
		}
		return $out;
	}

	/** Attachment IDs in article markup: image classes, block attributes, gallery lists. */
	public static function swap_ids( $html, array $swap ) {
		$one  = static function ( $n ) use ( $swap ) {
			return isset( $swap[ (int) $n ] ) ? $swap[ (int) $n ] : $n;
		};
		$list = static function ( $m ) use ( $one ) {
			return $m[1] . implode( ',', array_map( $one, preg_split( '/\s*,\s*/', $m[2] ) ) ) . $m[3];
		};
		$html = preg_replace_callback( '/\bwp-image-(\d+)\b/', static function ( $m ) use ( $one ) {
			return 'wp-image-' . $one( $m[1] );
		}, $html );
		$html = preg_replace_callback( '/\battachment_id=(\d+)\b/', static function ( $m ) use ( $one ) {
			return 'attachment_id=' . $one( $m[1] );
		}, $html );
		$html = preg_replace_callback( '/(\[gallery\b[^\]]*?\b(?:ids|include)=["\'])([\d,\s]+)(["\'])/i', $list, $html );
		return preg_replace_callback( '/<!-- wp:[a-z\/-]+ \{.*?\} \/?-->/s', static function ( $c ) use ( $one, $list ) {
			$b = preg_replace_callback( '/"id":(\d+)\b/', static function ( $m ) use ( $one ) {
				return '"id":' . $one( $m[1] );
			}, $c[0] );
			return preg_replace_callback( '/("ids":\[)([\d,\s]+)(\])/', $list, $b );
		}, $html );
	}

	/**
	 * Point existing library records at the new files, and create records for
	 * images that had none.
	 *
	 * @param Bismika_Journal|null $journal Records each change for Undo.
	 * @return array{moved:int,created:int,ids:array} ids: new path => ID.
	 */
	public static function attachments( $journal = null ) {
		$out   = array( 'moved' => 0, 'created' => 0, 'ids' => array() );
		$base  = trailingslashit( wp_get_upload_dir()['basedir'] );
		$queue = (array) get_option( self::QUEUE, array() );
		foreach ( self::map()['records'] as $r ) {
			$file = $r['file'];
			$id   = self::attachment_for( $file );
			if ( ! $id && ! empty( $r['old_file'] ) ) {
				$id = self::old_attachment( $r );
				if ( $id && file_exists( $base . $file ) ) {
					if ( $journal ) {
						foreach ( array( '_wp_attached_file', '_wp_attachment_metadata', '_wp_attachment_image_alt' ) as $k ) {
							$journal->record_meta( $id, $k );
						}
						$journal->record_post_raw( $id, array( 'post_mime_type', 'guid' ) );
					}
					self::point( $id, $r );
					$out['moved']++;
				} elseif ( $id ) {
					$id = 0; // the new file is not here yet
				}
			}
			if ( ! $id && file_exists( $base . $file ) ) {
				$id = self::create( $r );
				if ( $id ) {
					if ( $journal ) {
						$journal->created_post( $id );
					}
					$out['created']++;
				}
			}
			if ( $id ) {
				$out['ids'][ $file ] = $id;
				$meta = wp_get_attachment_metadata( $id );
				if ( empty( $meta['sizes'] ) ) {
					$queue[ $id ] = $id;
				}
			}
		}
		if ( $queue ) {
			update_option( self::QUEUE, $queue, false );
			if ( ! wp_next_scheduled( self::HOOK ) ) {
				wp_schedule_event( time() + 30, 'bismika_minute', self::HOOK );
			}
		}
		return $out;
	}

	private static function point( $id, array $r ) {
		global $wpdb;
		update_post_meta( $id, '_wp_attached_file', $r['file'] );
		update_post_meta( $id, '_wp_attachment_metadata', $r['metadata'] );
		if ( ! empty( $r['alt'] ) && '' === (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $r['alt'] ) );
		}
		$wpdb->update( $wpdb->posts, array( 'post_mime_type' => 'image/webp', 'guid' => self::url( $r['file'] ) ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_post_cache( $id );
	}

	private static function create( array $r ) {
		$parent = ( ! empty( $r['parent'] ) && get_post( (int) $r['parent'] ) && in_array( get_post_type( (int) $r['parent'] ), array( 'post', 'page' ), true ) ) ? (int) $r['parent'] : 0;
		$args   = array(
			'post_title'     => (string) $r['title'],
			'post_name'      => (string) $r['slug'],
			'post_mime_type' => 'image/webp',
			'post_status'    => 'inherit',
			'guid'           => self::url( $r['file'] ),
		);
		if ( ! empty( $r['date'] ) ) {
			$args['post_date']     = $r['date'];
			$args['post_date_gmt'] = $r['date_gmt'];
		}
		$id = wp_insert_attachment( wp_slash( $args ), false, $parent, true );
		if ( is_wp_error( $id ) ) {
			return 0;
		}
		update_post_meta( $id, '_wp_attached_file', $r['file'] );
		update_post_meta( $id, '_wp_attachment_metadata', $r['metadata'] );
		if ( ! empty( $r['alt'] ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $r['alt'] ) );
		}
		return (int) $id;
	}

	/**
	 * Background: WordPress makes the smaller sizes, five images a run.
	 * AVIF copies of the sizes follow through bismika_avif_siblings().
	 */
	public static function process_queue() {
		$queue = (array) get_option( self::QUEUE, array() );
		if ( ! $queue ) {
			wp_clear_scheduled_hook( self::HOOK );
			return;
		}
		require_once ABSPATH . 'wp-admin/includes/image.php';
		foreach ( array_slice( $queue, 0, 5, true ) as $k => $id ) {
			unset( $queue[ $k ] );
			$file = get_attached_file( $id );
			if ( ! $file || ! file_exists( $file ) ) {
				continue;
			}
			$meta = wp_generate_attachment_metadata( $id, $file );
			if ( $meta ) {
				wp_update_attachment_metadata( $id, $meta );
			}
		}
		update_option( self::QUEUE, $queue, false );
		if ( ! $queue ) {
			wp_clear_scheduled_hook( self::HOOK );
		}
	}
}

add_action( Bismika_Images::HOOK, array( 'Bismika_Images', 'process_queue' ) );

/* -------------------------------------------------------------------------
   Uploads from now on: lower-case names, WebP sizes, AVIF copies where the
   server can make them, and the subject folder of the article they belong to.
   ------------------------------------------------------------------------- */

/** Lower-case, hyphenated file names (Google SEO Starter Guide: brief, descriptive). */
add_filter( 'sanitize_file_name', function ( $name ) {
	$ext  = pathinfo( $name, PATHINFO_EXTENSION );
	$stem = $ext ? substr( $name, 0, -( strlen( $ext ) + 1 ) ) : $name;
	$stem = trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( remove_accents( $stem ) ) ), '-' );
	return ( '' !== $stem ? $stem : 'image' ) . ( $ext ? '.' . strtolower( $ext ) : '' );
}, 20 );

/** Sizes of JPEG, PNG and WebP uploads are written as AVIF (3.0.322), as WebP where the server cannot encode AVIF. */
add_filter( 'image_editor_output_format', function ( $formats ) {
	$to = bismika_avif_encodable() ? 'image/avif' : 'image/webp';
	$formats['image/jpeg'] = $to;
	$formats['image/png']  = $to;
	$formats['image/webp'] = $to;
	return $formats;
} );

/** New uploads to an article go to images/{subject}/, others to images/site/. */
add_filter( 'upload_dir', function ( $dirs ) {
	$post_id = isset( $_REQUEST['post_id'] ) ? absint( $_REQUEST['post_id'] ) : ( isset( $_REQUEST['post'] ) ? absint( $_REQUEST['post'] ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification
	$topic   = 'site';
	if ( $post_id && 'page' === get_post_type( $post_id ) ) {
		$topic = 'pages';
	} elseif ( $post_id && function_exists( 'bismika_primary_category' ) ) {
		$cat = bismika_primary_category( $post_id );
		if ( $cat ) {
			$anc   = get_ancestors( $cat->term_id, 'category' );
			$top   = $anc ? get_term( end( $anc ), 'category' ) : $cat;
			$topic = $top && ! is_wp_error( $top ) ? $top->slug : 'site';
		}
	}
	$sub            = '/images/' . sanitize_title( $topic );
	$dirs['path']   = $dirs['basedir'] . $sub;
	$dirs['url']    = $dirs['baseurl'] . $sub;
	$dirs['subdir'] = $sub;
	return $dirs;
} );

/**
 * AVIF copy of the full image and each size, kept only where smaller than
 * the WebP and only where the server's image library writes AVIF.
 */
/**
 * Whether this server can write AVIF. Some PHP builds report AVIF support in
 * GD while the encoder is missing, and imageavif() then warns on every call;
 * so a 1-pixel image is encoded once and the answer kept for a day.
 */
function bismika_avif_encodable() {
	static $ok = null;
	if ( null !== $ok ) {
		return $ok;
	}
	$cached = get_transient( 'bismika_avif_ok' );
	if ( false !== $cached ) {
		return $ok = ( 'yes' === $cached );
	}
	$ok = function_exists( 'wp_image_editor_supports' ) && wp_image_editor_supports( array( 'mime_type' => 'image/avif' ) );
	if ( $ok && ! ( class_exists( 'Imagick', false ) && in_array( 'AVIF', \Imagick::queryFormats( 'AVIF' ), true ) ) ) {
		$ok = false;
		if ( function_exists( 'imageavif' ) && function_exists( 'imagecreatetruecolor' ) ) {
			$img = imagecreatetruecolor( 1, 1 );
			ob_start();
			$ok = @imageavif( $img, null, 60 ) && ob_get_length() > 0; // phpcs:ignore WordPress.PHP.NoSilencedErrors
			ob_end_clean();
		}
	}
	set_transient( 'bismika_avif_ok', $ok ? 'yes' : 'no', DAY_IN_SECONDS );
	return $ok;
}

function bismika_avif_siblings( $meta, $id ) {
	if ( empty( $meta['file'] ) || ! bismika_avif_encodable() ) {
		return $meta;
	}
	$base  = trailingslashit( wp_get_upload_dir()['basedir'] );
	$dir   = trailingslashit( dirname( $base . $meta['file'] ) );
	$files = array( basename( $meta['file'] ) );
	foreach ( (array) ( $meta['sizes'] ?? array() ) as $s ) {
		$files[] = $s['file'];
	}
	foreach ( array_unique( $files ) as $f ) {
		$src  = $dir . $f;
		$avif = preg_replace( '/\.[a-z]+$/i', '.avif', $src );
		if ( file_exists( $avif ) || ! file_exists( $src ) ) {
			continue;
		}
		$ed = wp_get_image_editor( $src );
		if ( is_wp_error( $ed ) ) {
			continue;
		}
		$ed->set_quality( 55 );
		$saved = $ed->save( $avif, 'image/avif' );
		if ( ! is_wp_error( $saved ) && file_exists( $avif ) && filesize( $avif ) >= filesize( $src ) ) {
			wp_delete_file( $avif );
		}
	}
	return $meta;
}
add_filter( 'wp_generate_attachment_metadata', 'bismika_avif_siblings', 20, 2 );

/* -------------------------------------------------------------------------
   Front end: AVIF where it exists, WebP as the fallback, in <picture>.
   ------------------------------------------------------------------------- */

/** The .avif address beside an uploads .webp address, when that file exists. */
function bismika_avif_for( $url ) {
	static $seen = array();
	if ( isset( $seen[ $url ] ) ) {
		return $seen[ $url ];
	}
	$up = wp_get_upload_dir();
	$u  = preg_replace( '/[?#].*$/', '', $url );
	$rel = null;
	foreach ( array( $up['baseurl'], set_url_scheme( $up['baseurl'], 'http' ), set_url_scheme( $up['baseurl'], 'https' ), wp_make_link_relative( $up['baseurl'] ) ) as $b ) {
		if ( $b && 0 === strpos( $u, $b ) ) {
			$rel = substr( $u, strlen( $b ) );
			break;
		}
	}
	if ( null === $rel || ! preg_match( '/\.webp$/i', $rel ) ) {
		return $seen[ $url ] = '';
	}
	$avif_rel = preg_replace( '/\.webp$/i', '.avif', $rel );
	return $seen[ $url ] = file_exists( $up['basedir'] . $avif_rel ) ? preg_replace( '/\.webp(?=$|[?#])/i', '.avif', $url ) : '';
}

/** Wrap one <img> in <picture> with an AVIF source, when AVIF copies exist. */
function bismika_picture( $img ) {
	if ( false !== stripos( $img, 'data-bismika-picture' ) || ! preg_match( '~\bsrc\s*=\s*\\\\?(["\'])(.*?)\\\\?\1~is', $img, $s ) ) {
		return $img;
	}
	if ( preg_match( '/\.avif(?:[?#]|$)/i', $s[2] ) ) {
		return $img;
	}
	$set = array();
	if ( preg_match( '~\bsrcset\s*=\s*(["\'])(.*?)\1~is', $img, $ss ) ) {
		$candidates = explode( ',', $ss[2] );
		foreach ( $candidates as $cand ) {
			$parts = preg_split( '/\s+/', trim( $cand ), 2 );
			$avif  = preg_match( '/\.avif(?:[?#]|$)/i', $parts[0] ) ? $parts[0] : bismika_avif_for( $parts[0] );
			if ( $avif ) {
				$set[] = $avif . ( isset( $parts[1] ) ? ' ' . $parts[1] : '' );
			}
		}
		// A lone full-size AVIF would hide the smaller sizes in the img's srcset.
		if ( count( $candidates ) > 1 && count( $set ) < 2 ) {
			return $img;
		}
	}
	if ( ! $set ) {
		$avif = bismika_avif_for( $s[2] );
		if ( ! $avif ) {
			return $img;
		}
		$set[] = $avif;
	}
	$sizes = preg_match( '~\bsizes\s*=\s*(["\'])(.*?)\1~is', $img, $sz ) ? ' sizes="' . esc_attr( $sz[2] ) . '"' : '';
	// The final template pass filters the inner img alone. Keep the guard on it too.
	$img = preg_replace( '~<img\b~i', '<img data-bismika-picture', $img, 1 );
	return '<picture class="bismika-picture" data-bismika-picture><source type="image/avif" srcset="' . esc_attr( implode( ', ', $set ) ) . '"' . $sizes . '>' . $img . '</picture>';
}

add_filter( 'wp_content_img_tag', function ( $img ) {
	return is_admin() ? $img : bismika_picture( $img );
}, 20 );

add_filter( 'post_thumbnail_html', function ( $html ) {
	return ( is_admin() || '' === $html || false !== strpos( $html, 'data-bismika-picture' ) ) ? $html : preg_replace_callback( '~<img\b[^>]*>~i', function ( $m ) {
		return bismika_picture( $m[0] );
	}, $html );
}, 20 );

add_filter( 'wp_get_attachment_image', function ( $html ) {
	return ( is_admin() || wp_doing_ajax() || defined( 'REST_REQUEST' ) ) ? $html : bismika_picture( $html );
}, 20 );
