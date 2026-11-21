<?php
/**
 * inc/videos/admin.php: the Video box in the editor and the Videos list.
 *
 * The editor pastes a link or embed code into the Video box (or simply puts
 * the video in the text as an embed; the first one is then taken). On save
 * the theme reads the address, asks the host once for its title and poster,
 * fills an empty title, and sets the poster as the featured image when the
 * video has none. Nothing is fetched again until the address changes.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes_' . BISMIKA_VIDEO, static function () {
	add_meta_box( 'bismika-video', __( 'Video', 'bismika' ), 'bismika_video_box', BISMIKA_VIDEO, 'normal', 'high' );
} );

/** The Video box. */
function bismika_video_box( $post ) {
	wp_nonce_field( 'bismika_video_save', 'bismika_video_nonce' );
	$url     = (string) get_post_meta( $post->ID, '_bismika_video_url', true );
	$len     = (string) get_post_meta( $post->ID, '_bismika_video_length', true );
	$article = (int) get_post_meta( $post->ID, '_bismika_video_article', true );
	$lead    = (bool) get_post_meta( $post->ID, '_bismika_video_lead', true );
	$src     = bismika_video_source( $post );
	$error   = get_post_meta( $post->ID, '_bismika_video_error', true );
	?>
	<div class="bismika-video-box">
		<p>
			<label for="bismika-video-input"><strong><?php esc_html_e( 'Link or embed code', 'bismika' ); ?></strong></label><br>
			<textarea id="bismika-video-input" name="bismika_video_input" rows="2" class="large-text code" placeholder="https://www.youtube.com/watch?v=…"><?php echo esc_textarea( $url ); ?></textarea>
			<span class="description"><?php esc_html_e( 'Paste the video’s address or the embed code from its Share button. YouTube (Shorts too), Vimeo, Dailymotion, Facebook, TikTok, Rumble, the Internet Archive, Odysee, BitChute, or a video file in the Media Library. Only the address is kept; the theme builds the player. Leave empty to use the first video in the text below.', 'bismika' ); ?></span>
		</p>
		<?php if ( $error ) : ?>
			<p class="notice notice-warning inline" style="padding:6px 10px"><?php echo esc_html( $error ); ?></p>
		<?php elseif ( $src ) : ?>
			<p><?php
			/* translators: 1: host, 2: landscape or portrait */
			printf( esc_html__( 'Plays from %1$s, %2$s.', 'bismika' ), esc_html( $src['provider'] ? $src['provider'] : __( 'this site', 'bismika' ) ), 'portrait' === $src['format'] ? esc_html__( 'upright (shown in the Shorts row)', 'bismika' ) : esc_html__( 'widescreen', 'bismika' ) );
			?> <a href="<?php echo esc_url( $src['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Check the link', 'bismika' ); ?></a></p>
		<?php endif; ?>
		<p style="display:flex;gap:24px;flex-wrap:wrap">
			<label><?php esc_html_e( 'Length', 'bismika' ); ?><br>
				<input type="text" name="bismika_video_length" value="<?php echo esc_attr( $len ); ?>" size="9" placeholder="12:34" pattern="(\d{1,2}:)?\d{1,2}:\d{2}"></label>
			<label><?php esc_html_e( 'Goes with the article (ID or address)', 'bismika' ); ?><br>
				<input type="text" name="bismika_video_article" value="<?php echo $article ? esc_attr( $article ) : ''; ?>" size="40"></label>
			<label style="align-self:end"><input type="checkbox" name="bismika_video_lead" value="1" <?php checked( $lead ); ?>> <?php esc_html_e( 'Lead the Videos page', 'bismika' ); ?></label>
		</p>
		<?php if ( $article && get_post( $article ) ) : ?>
			<p class="description"><?php
			/* translators: %s: article title */
			printf( esc_html__( 'Linked to “%s”. Its page shows a “Watch the video” panel.', 'bismika' ), esc_html( get_the_title( $article ) ) );
			?></p>
		<?php endif; ?>
		<p class="description"><?php esc_html_e( 'The excerpt is the summary shown under the player and in search results. The text below is for notes, chapters or a transcript.', 'bismika' ); ?></p>
	</div>
	<?php
}

add_action( 'save_post_' . BISMIKA_VIDEO, 'bismika_video_save', 10, 2 );
function bismika_video_save( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
		return;
	}
	$from_box = isset( $_POST['bismika_video_nonce'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_POST['bismika_video_nonce'] ) ), 'bismika_video_save' );
	if ( $from_box ) {
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		// Pasted embed code is read for its address only, never stored.
		$raw = isset( $_POST['bismika_video_input'] ) ? trim( (string) wp_unslash( $_POST['bismika_video_input'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$len = isset( $_POST['bismika_video_length'] ) ? sanitize_text_field( wp_unslash( $_POST['bismika_video_length'] ) ) : '';
		update_post_meta( $post_id, '_bismika_video_length', preg_match( '/^(\d{1,2}:)?\d{1,2}:\d{2}$/', $len ) ? $len : '' );
		$art = isset( $_POST['bismika_video_article'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['bismika_video_article'] ) ) ) : '';
		$aid = ctype_digit( $art ) ? (int) $art : ( $art ? url_to_postid( $art ) : 0 );
		update_post_meta( $post_id, '_bismika_video_article', ( $aid && 'post' === get_post_type( $aid ) ) ? $aid : 0 );
		update_post_meta( $post_id, '_bismika_video_lead', empty( $_POST['bismika_video_lead'] ) ? '' : '1' );
	} else {
		$raw = (string) get_post_meta( $post_id, '_bismika_video_url', true );
	}
	bismika_video_refresh( $post_id, $raw );
}

/**
 * Read the video's address and store its source; ask the host once for the
 * title and poster when the address is new.
 *
 * @param int    $post_id Video.
 * @param string $raw     Pasted link or code; '' takes the first video in the text.
 * @return array|null The source.
 */
function bismika_video_refresh( $post_id, $raw ) {
	$post = get_post( $post_id );
	if ( '' === $raw ) {
		$raw = bismika_video_first_in( $post->post_content );
	}
	$src = bismika_video_parse( $raw );
	if ( ! $src ) {
		update_post_meta( $post_id, '_bismika_video_url', '' );
		delete_post_meta( $post_id, '_bismika_video' );
		if ( '' !== $raw ) {
			update_post_meta( $post_id, '_bismika_video_error', __( 'This address is not from one of the supported video sites, so no player can be built. Paste the link from the video’s own page.', 'bismika' ) );
		} else {
			delete_post_meta( $post_id, '_bismika_video_error' );
		}
		return null;
	}
	delete_post_meta( $post_id, '_bismika_video_error' );
	$old = get_post_meta( $post_id, '_bismika_video', true );
	update_post_meta( $post_id, '_bismika_video_url', esc_url_raw( $src['url'] ) );

	if ( is_array( $old ) && ( $old['embed'] ?? '' ) === $src['embed'] ) {
		$src = array_merge( $src, array_intersect_key( $old, array_flip( array( 'thumb', 'host_title', 'author', 'gone' ) ) ) );
	} elseif ( 'File' !== $src['provider'] ) {
		$data = bismika_video_oembed( $src['url'] );
		// YouTube and Vimeo answer oEmbed for every playable video; no answer means removed or private.
		$src['gone'] = ! $data && in_array( $src['provider'], array( 'YouTube', 'Vimeo' ), true );
		if ( $data ) {
			if ( ! empty( $data['thumbnail_url'] ) && empty( $src['thumb'] ) ) {
				$src['thumb'] = esc_url_raw( $data['thumbnail_url'] );
			}
			$src['host_title'] = isset( $data['title'] ) ? sanitize_text_field( $data['title'] ) : '';
			$src['author']     = isset( $data['author_name'] ) ? sanitize_text_field( $data['author_name'] ) : '';
		}
		if ( 'YouTube' === $src['provider'] ) {
			// The large poster exists for nearly every video; the oEmbed one is small.
			$max = 'https://i.ytimg.com/vi/' . $src['id'] . '/maxresdefault.jpg';
			$res = wp_safe_remote_head( $max, array( 'timeout' => 5 ) );
			if ( 200 === wp_remote_retrieve_response_code( $res ) ) {
				$src['thumb'] = $max;
			}
		}
	}
	update_post_meta( $post_id, '_bismika_video', $src );
	if ( ! empty( $src['gone'] ) ) {
		update_post_meta( $post_id, '_bismika_video_gone', '1' );
		update_post_meta( $post_id, '_bismika_video_error', __( 'The host says this video is no longer available (removed or made private). It is kept out of the Videos page and rows until a working link is pasted.', 'bismika' ) );
	} else {
		delete_post_meta( $post_id, '_bismika_video_gone' );
	}

	/* An empty title takes the host's. */
	$title = trim( (string) $post->post_title );
	if ( ( '' === $title || __( 'Auto Draft' ) === $title ) && ! empty( $src['host_title'] ) ) {
		remove_action( 'save_post_' . BISMIKA_VIDEO, 'bismika_video_save', 10 );
		wp_update_post( array( 'ID' => $post_id, 'post_title' => $src['host_title'] ) );
		add_action( 'save_post_' . BISMIKA_VIDEO, 'bismika_video_save', 10, 2 );
	}

	/* No poster image yet: keep a copy of the host's, so cards never wait on the host. */
	if ( ! has_post_thumbnail( $post_id ) && ! empty( $src['thumb'] ) ) {
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$alt = wp_strip_all_tags( get_the_title( $post_id ) );
		$id  = media_sideload_image( $src['thumb'], $post_id, $alt, 'id' );
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $alt );
			set_post_thumbnail( $post_id, $id );
		}
	}
	return $src;
}

/* The Videos list: poster, source and length. */
add_filter( 'manage_' . BISMIKA_VIDEO . '_posts_columns', static function ( $cols ) {
	$out = array();
	foreach ( $cols as $k => $v ) {
		if ( 'title' === $k ) {
			$out['bismika_poster'] = __( 'Poster', 'bismika' );
		}
		$out[ $k ] = $v;
		if ( 'title' === $k ) {
			$out['bismika_source'] = __( 'Plays from', 'bismika' );
			$out['bismika_length'] = __( 'Length', 'bismika' );
		}
	}
	return $out;
} );

add_action( 'manage_' . BISMIKA_VIDEO . '_posts_custom_column', static function ( $col, $post_id ) {
	if ( 'bismika_poster' === $col ) {
		echo '<img src="' . esc_url( bismika_video_poster( $post_id, 'bismika-thumb' ) ) . '" alt="" width="96" style="aspect-ratio:16/9;object-fit:cover;border-radius:4px">';
	} elseif ( 'bismika_source' === $col ) {
		$src = bismika_video_source( $post_id );
		echo $src ? esc_html( $src['provider'] . ( 'portrait' === $src['format'] ? ' · ' . __( 'upright', 'bismika' ) : '' ) ) : '<span style="color:#b32d2e">' . esc_html__( 'No video', 'bismika' ) . '</span>';
		if ( get_post_meta( $post_id, '_bismika_video_gone', true ) ) {
			echo '<br><span style="color:#b32d2e">' . esc_html__( 'Unavailable at the host', 'bismika' ) . '</span>';
		}
	} elseif ( 'bismika_length' === $col ) {
		echo esc_html( bismika_video_length( $post_id ) );
	}
}, 10, 2 );
