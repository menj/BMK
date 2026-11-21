<?php
/**
 * inc/contact/contact.php: the contact form, built in (3.0.1).
 *
 * Replaces Contact Form 7 and the older Pirate Forms. The form posts to the
 * page it sits on and works without JavaScript. Every message is emailed to
 * the editor and, if Theme Options say so, kept in Messages in the admin
 * menu for a set number of days.
 *
 * Defences, without a third-party service:
 *   - a hidden field that people never fill (honeypot);
 *   - a signed timestamp: a form sent back in under four seconds, or more
 *     than a day after it was shown, is refused;
 *   - three messages per ten minutes from one address (hashed, never
 *     stored in plain form);
 *   - no file uploads, no HTML: every field is plain text, the email is
 *     plain text, and links in the message are counted (more than three is
 *     refused as spam);
 *   - Akismet, when its plugin is active with a key: each message is
 *     checked like a comment (type contact-form). Spam is kept under
 *     Messages, Spam, and not emailed; Akismet's "discard" answer drops it.
 *     "Not spam" and "Spam" on a message teach Akismet and, for "Not spam",
 *     email it on. The sender is shown the same thanks either way.
 *
 * Placing it: the [contact_form] shortcode, or the Contact Form block.
 * [pirate_forms] and [contact-form-7 …] already in articles and pages show
 * this form too, so no page needs editing.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_MSG = 'bismika_message';

/** Topics offered in the form, from Theme Options (one per line). */
function bismika_contact_topics() {
	$lines = preg_split( '/\r\n|\r|\n/', (string) bismika_opt( 'bismika_contact_topics' ) );
	return array_values( array_filter( array_map( 'trim', (array) $lines ) ) );
}

/** Where messages go. */
function bismika_contact_to() {
	$to = sanitize_email( (string) bismika_opt( 'bismika_contact_email' ) );
	return is_email( $to ) ? $to : get_option( 'admin_email' );
}

/** Signed token: time shown, checked on return. */
function bismika_contact_token( $time = null ) {
	$time = null === $time ? time() : (int) $time;
	return $time . '.' . substr( hash_hmac( 'sha256', 'bismika-contact|' . $time, wp_salt( 'nonce' ) ), 0, 20 );
}

/** Hashed address of the sender, for the rate limit. */
function bismika_contact_ip_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'bismika_cf_' . substr( hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) ), 0, 24 );
}

/** Whether messages are checked with Akismet (plugin active, key set, option on). */
function bismika_contact_akismet_ready() {
	return bismika_opt( 'bismika_contact_akismet' ) && class_exists( 'Akismet' ) && is_callable( array( 'Akismet', 'get_api_key' ) ) && Akismet::get_api_key();
}

/**
 * Ask Akismet about a message, or teach it.
 *
 * @param array  $args   Akismet fields (comment_author, comment_content …).
 * @param string $action comment-check, submit-spam or submit-ham.
 * @return string spam, discard, ham, or unchecked (Akismet unreachable).
 */
function bismika_contact_akismet( array $args, $action = 'comment-check' ) {
	if ( ! bismika_contact_akismet_ready() ) {
		return 'unchecked';
	}
	$args = array_merge(
		array(
			'blog'         => get_option( 'home' ),
			'blog_lang'    => get_locale(),
			'blog_charset' => get_option( 'blog_charset' ),
			'comment_type' => 'contact-form',
		),
		$args
	);
	$args     = apply_filters( 'akismet_request_args', $args, $action );
	$response = Akismet::http_post( Akismet::build_query( $args ), $action );
	if ( 'comment-check' !== $action ) {
		return 'ham';
	}
	if ( empty( $response[1] ) || ! in_array( $response[1], array( 'true', 'false' ), true ) ) {
		return 'unchecked';
	}
	if ( 'true' === $response[1] ) {
		$tip = isset( $response[0]['x-akismet-pro-tip'] ) ? $response[0]['x-akismet-pro-tip'] : '';
		return 'discard' === $tip ? 'discard' : 'spam';
	}
	return 'ham';
}

/* Messages: a private content type the editor reads in the admin. */
add_action( 'init', static function () {
	register_post_type( BISMIKA_MSG, array(
		'labels'          => array(
			'name'          => __( 'Messages', 'bismika' ),
			'singular_name' => __( 'Message', 'bismika' ),
			'all_items'     => __( 'Messages', 'bismika' ),
			'edit_item'     => __( 'Message', 'bismika' ),
			'search_items'  => __( 'Search messages', 'bismika' ),
			'not_found'     => __( 'No messages.', 'bismika' ),
		),
		'public'          => false,
		'show_ui'         => (bool) bismika_opt( 'bismika_contact_store' ),
		'show_in_menu'    => true,
		'menu_position'   => 26,
		'menu_icon'       => 'dashicons-email-alt',
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
		'supports'        => array( 'title', 'editor' ),
		'rewrite'         => false,
		'query_var'       => false,
	) );
	add_shortcode( 'contact_form', 'bismika_contact_form' );
	foreach ( array( 'pirate_forms', 'contact-form-7', 'contact-form' ) as $old ) {
		if ( ! shortcode_exists( $old ) ) {
			add_shortcode( $old, 'bismika_contact_form' );
		}
	}
	register_block_type( 'bismika/contact-form', array(
		'api_version'     => 3,
		'title'           => __( 'Contact Form', 'bismika' ),
		'category'        => 'widgets',
		'icon'            => 'email-alt',
		'description'     => __( 'The site’s contact form. Settings are in Theme Options, Contact.', 'bismika' ),
		'render_callback' => static function () {
			return bismika_contact_form();
		},
		'supports'        => array( 'html' => false, 'multiple' => false ),
	) );
} );

/**
 * Handle a sent form, then send the reader back to the page (POST, redirect, GET).
 */
add_action( 'template_redirect', static function () {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['bismika_contact'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'sent', 'cf_error' ), $back );
	$fail = static function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'cf_error', $code, $back ) . '#contact-form' );
		exit;
	};

	// phpcs:disable WordPress.Security.NonceVerification -- signed timestamp below stands in for a nonce, which page caches would break.
	if ( ! empty( $_POST['bm_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' ); // Bots are told it worked.
		exit;
	}
	$token = isset( $_POST['bm_t'] ) ? sanitize_text_field( wp_unslash( $_POST['bm_t'] ) ) : '';
	$time  = (int) strtok( $token, '.' );
	if ( ! $time || ! hash_equals( bismika_contact_token( $time ), $token ) || time() - $time < 4 || time() - $time > DAY_IN_SECONDS ) {
		$fail( 'expired' );
	}
	$key  = bismika_contact_ip_key();
	$sent = (int) get_transient( $key );
	if ( $sent >= 3 ) {
		$fail( 'busy' );
	}

	$name    = isset( $_POST['bm_name'] ) ? sanitize_text_field( wp_unslash( $_POST['bm_name'] ) ) : '';
	$email   = isset( $_POST['bm_email'] ) ? sanitize_email( wp_unslash( $_POST['bm_email'] ) ) : '';
	$topic   = isset( $_POST['bm_topic'] ) ? sanitize_text_field( wp_unslash( $_POST['bm_topic'] ) ) : '';
	$link    = isset( $_POST['bm_link'] ) ? esc_url_raw( wp_unslash( $_POST['bm_link'] ), array( 'http', 'https' ) ) : '';
	$message = isset( $_POST['bm_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bm_message'] ) ) : '';
	$consent = ! empty( $_POST['bm_consent'] );
	// phpcs:enable

	if ( '' === $name || ! is_email( $email ) || mb_strlen( $message ) < 20 ) {
		$fail( 'fields' );
	}
	if ( mb_strlen( $message ) > 8000 || mb_strlen( $name ) > 120 ) {
		$fail( 'long' );
	}
	if ( preg_match_all( '~https?://~i', $message ) > 3 ) {
		$fail( 'links' );
	}
	if ( bismika_opt( 'bismika_contact_consent' ) && ! $consent ) {
		$fail( 'consent' );
	}
	$topics = bismika_contact_topics();
	if ( $topics && ! in_array( $topic, $topics, true ) ) {
		$topic = $topics[0];
	}

	/* Akismet. The fields it needs are kept with the message so "Not spam" can teach it later. */
	$akismet_args = array(
		'user_ip'              => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
		'user_agent'           => isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 255 ) : '',
		'referrer'             => isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '',
		'permalink'            => $back,
		'comment_author'       => $name,
		'comment_author_email' => $email,
		'comment_author_url'   => $link,
		'comment_content'      => $message,
		'comment_date_gmt'     => gmdate( 'c' ),
	);
	$verdict = bismika_contact_akismet( $akismet_args );
	if ( 'discard' === $verdict ) {
		set_transient( $key, $sent + 1, 10 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' );
		exit;
	}

	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$subject = sprintf( '[%1$s] %2$s: %3$s', $site, $topic ? $topic : __( 'Message', 'bismika' ), $name );
	$body    = implode( "\n", array_filter( array(
		/* translators: %s: name */
		sprintf( __( 'From: %s', 'bismika' ), $name ),
		/* translators: %s: email */
		sprintf( __( 'Email: %s', 'bismika' ), $email ),
		$topic ? sprintf( /* translators: %s: topic */ __( 'Topic: %s', 'bismika' ), $topic ) : null,
		$link ? sprintf( /* translators: %s: address */ __( 'About: %s', 'bismika' ), $link ) : null,
		'',
		$message,
		'',
		'--',
		/* translators: %s: page address */
		sprintf( __( 'Sent from the contact form at %s', 'bismika' ), $back ),
	), static function ( $l ) {
		return null !== $l;
	} ) );
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>' ), '', $name ) . ' <' . $email . '>' );
	$mailed  = 'spam' === $verdict ? false : wp_mail( bismika_contact_to(), $subject, $body, $headers );

	if ( bismika_opt( 'bismika_contact_store' ) || 'spam' === $verdict ) {
		$id = wp_insert_post( wp_slash( array(
			'post_type'    => BISMIKA_MSG,
			'post_status'  => 'private',
			'post_title'   => wp_trim_words( ( $topic ? $topic . ': ' : '' ) . $name, 12, '…' ),
			'post_content' => $body,
		) ) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_bismika_msg_email', $email );
			update_post_meta( $id, '_bismika_msg_mailed', $mailed ? '1' : '0' );
			update_post_meta( $id, '_bismika_msg_akismet', $verdict );
			update_post_meta( $id, '_bismika_msg_mail', array( 'subject' => $subject, 'headers' => $headers ) );
			if ( 'unchecked' !== $verdict ) {
				update_post_meta( $id, '_bismika_msg_akismet_args', $akismet_args );
			}
		}
	} elseif ( ! $mailed ) {
		$fail( 'mail' );
	}

	set_transient( $key, $sent + 1, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' );
	exit;
} );

/** The form. */
function bismika_contact_form() {
	wp_enqueue_style( 'bismika-contact', BISMIKA_URI . '/assets/css/contact.css', array( 'bismika-base' ), BISMIKA_VERSION );
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- reading the result flags only.
	$sent  = ! empty( $_GET['sent'] );
	$error = isset( $_GET['cf_error'] ) ? sanitize_key( wp_unslash( $_GET['cf_error'] ) ) : '';
	// phpcs:enable
	$errors = array(
		'fields'  => __( 'Please give your name, a working email address and a message of at least a few words.', 'bismika' ),
		'long'    => __( 'That message is longer than the form takes. Please shorten it, or send it by email.', 'bismika' ),
		'links'   => __( 'Please keep to three links or fewer; messages with many links are taken for spam.', 'bismika' ),
		'consent' => __( 'Please tick the box to agree to how we handle your message.', 'bismika' ),
		'expired' => __( 'The form had been open too long, or was sent too quickly. Please send it again.', 'bismika' ),
		'busy'    => __( 'Several messages have just come from your connection. Please wait ten minutes and try again.', 'bismika' ),
		'mail'    => __( 'The message could not be delivered just now. Please try again later.', 'bismika' ),
	);
	$privacy = get_privacy_policy_url();

	ob_start();
	?>
	<div class="bismika-contact" id="contact-form">
		<?php if ( $sent ) : ?>
			<p class="bismika-contact__notice is-ok" role="status"><?php echo esc_html( (string) bismika_opt( 'bismika_contact_thanks' ) ); ?></p>
		<?php elseif ( isset( $errors[ $error ] ) ) : ?>
			<p class="bismika-contact__notice is-error" role="alert"><?php echo esc_html( $errors[ $error ] ); ?></p>
		<?php endif; ?>
		<form class="bismika-contact__form" method="post" action="<?php echo esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ); ?>" novalidate>
			<input type="hidden" name="bismika_contact" value="1">
			<input type="hidden" name="bm_t" value="<?php echo esc_attr( bismika_contact_token() ); ?>">
			<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( remove_query_arg( array( 'sent', 'cf_error' ), wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput ?>">
			<p class="bismika-contact__trap" aria-hidden="true"><label>Website <input type="text" name="bm_website" tabindex="-1" autocomplete="off"></label></p>
			<p class="bismika-contact__field bismika-contact__field--half">
				<label for="bm-name"><?php esc_html_e( 'Your name', 'bismika' ); ?></label>
				<input id="bm-name" type="text" name="bm_name" required maxlength="120" autocomplete="name">
			</p>
			<p class="bismika-contact__field bismika-contact__field--half">
				<label for="bm-email"><?php esc_html_e( 'Your email', 'bismika' ); ?></label>
				<input id="bm-email" type="email" name="bm_email" required autocomplete="email">
			</p>
			<?php $topics = bismika_contact_topics(); if ( $topics ) : ?>
			<p class="bismika-contact__field bismika-contact__field--half">
				<label for="bm-topic"><?php esc_html_e( 'About', 'bismika' ); ?></label>
				<select id="bm-topic" name="bm_topic">
					<?php foreach ( $topics as $t ) : ?><option><?php echo esc_html( $t ); ?></option><?php endforeach; ?>
				</select>
			</p>
			<?php endif; ?>
			<p class="bismika-contact__field bismika-contact__field--half">
				<label for="bm-link"><?php esc_html_e( 'Article or page it concerns (optional)', 'bismika' ); ?></label>
				<input id="bm-link" type="url" name="bm_link" placeholder="https://" inputmode="url">
			</p>
			<p class="bismika-contact__field">
				<label for="bm-message"><?php esc_html_e( 'Message', 'bismika' ); ?></label>
				<textarea id="bm-message" name="bm_message" required minlength="20" maxlength="8000" rows="8"></textarea>
			</p>
			<?php if ( bismika_opt( 'bismika_contact_consent' ) ) : ?>
			<p class="bismika-contact__consent">
				<input id="bm-consent" type="checkbox" name="bm_consent" value="1" required>
				<label for="bm-consent"><?php
				if ( $privacy ) {
					/* translators: %s: privacy policy link */
					printf( esc_html__( 'I agree that my name, email and message are kept to answer me, as the %s explains.', 'bismika' ), '<a href="' . esc_url( $privacy ) . '">' . esc_html__( 'privacy policy', 'bismika' ) . '</a>' );
				} else {
					esc_html_e( 'I agree that my name, email and message are kept to answer me.', 'bismika' );
				}
				?></label>
			</p>
			<?php endif; ?>
			<p class="bismika-contact__send"><button type="submit"><?php esc_html_e( 'Send message', 'bismika' ); ?></button></p>
		</form>
	</div>
	<?php
	return (string) ob_get_clean();
}

/* Messages are not cached pages: the form carries a fresh timestamp. */
add_action( 'template_redirect', static function () {
	if ( ! is_singular() ) {
		return;
	}
	$text = (string) get_post_field( 'post_content', get_queried_object_id() );
	foreach ( array( 'contact_form', 'pirate_forms', 'contact-form-7', 'contact-form' ) as $tag ) {
		if ( has_shortcode( $text, $tag ) || false !== strpos( $text, 'wp:bismika/contact-form' ) ) {
			nocache_headers();
			return;
		}
	}
}, 20 );

/* Old messages go after the number of days set in Theme Options. */
add_action( 'bismika_contact_purge', static function () {
	$days = (int) bismika_opt( 'bismika_contact_keep' );
	if ( $days < 1 ) {
		return;
	}
	$old = get_posts( array( 'post_type' => BISMIKA_MSG, 'post_status' => 'any', 'numberposts' => 200, 'fields' => 'ids', 'date_query' => array( array( 'before' => $days . ' days ago' ) ) ) );
	foreach ( $old as $id ) {
		wp_delete_post( $id, true );
	}
} );
add_action( 'init', static function () {
	if ( ! wp_next_scheduled( 'bismika_contact_purge' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'bismika_contact_purge' );
	}
} );

/* Messages list: spam is kept apart (Messages, Spam). */
add_action( 'pre_get_posts', static function ( $q ) {
	if ( ! is_admin() || ! $q->is_main_query() || BISMIKA_MSG !== $q->get( 'post_type' ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$spam = ! empty( $_GET['bm_spam'] );
	$q->set( 'meta_query', array( $spam
		? array( 'key' => '_bismika_msg_akismet', 'value' => 'spam' )
		: array( 'relation' => 'OR', array( 'key' => '_bismika_msg_akismet', 'compare' => 'NOT EXISTS' ), array( 'key' => '_bismika_msg_akismet', 'value' => 'spam', 'compare' => '!=' ) ) ) );
} );

add_filter( 'views_edit-' . BISMIKA_MSG, static function ( $views ) {
	$n = count( get_posts( array( 'post_type' => BISMIKA_MSG, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_bismika_msg_akismet', 'meta_value' => 'spam' ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$on = ! empty( $_GET['bm_spam'] );
	/* translators: %s: number of messages */
	$views['bm_spam'] = '<a href="' . esc_url( add_query_arg( array( 'post_type' => BISMIKA_MSG, 'bm_spam' => 1 ), admin_url( 'edit.php' ) ) ) . '"' . ( $on ? ' class="current" aria-current="page"' : '' ) . '>' . sprintf( esc_html__( 'Spam %s', 'bismika' ), '<span class="count">(' . (int) $n . ')</span>' ) . '</a>';
	return $views;
} );

add_filter( 'post_row_actions', static function ( $actions, $post ) {
	if ( BISMIKA_MSG !== $post->post_type || ! current_user_can( 'edit_post', $post->ID ) ) {
		return $actions;
	}
	$spam = 'spam' === get_post_meta( $post->ID, '_bismika_msg_akismet', true );
	$url  = wp_nonce_url( add_query_arg( array( 'action' => 'bismika_msg_mark', 'id' => $post->ID, 'as' => $spam ? 'ham' : 'spam' ), admin_url( 'admin-post.php' ) ), 'bismika_msg_mark_' . $post->ID );
	$actions['bm_mark'] = '<a href="' . esc_url( $url ) . '">' . ( $spam ? esc_html__( 'Not spam: email it to me', 'bismika' ) : esc_html__( 'Spam', 'bismika' ) ) . '</a>';
	return $actions;
}, 10, 2 );

/* "Not spam" or "Spam": tell Akismet, and email a message that was held back. */
add_action( 'admin_post_bismika_msg_mark', static function () {
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	$as = isset( $_GET['as'] ) && 'ham' === $_GET['as'] ? 'ham' : 'spam';
	check_admin_referer( 'bismika_msg_mark_' . $id );
	if ( ! $id || BISMIKA_MSG !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		wp_die( esc_html__( 'You cannot change this message.', 'bismika' ) );
	}
	$args = get_post_meta( $id, '_bismika_msg_akismet_args', true );
	if ( is_array( $args ) ) {
		bismika_contact_akismet( $args, 'ham' === $as ? 'submit-ham' : 'submit-spam' );
	}
	update_post_meta( $id, '_bismika_msg_akismet', $as );
	if ( 'ham' === $as && ! get_post_meta( $id, '_bismika_msg_mailed', true ) ) {
		$mail = (array) get_post_meta( $id, '_bismika_msg_mail', true );
		$sent = wp_mail( bismika_contact_to(), (string) ( $mail['subject'] ?? get_the_title( $id ) ), (string) get_post_field( 'post_content', $id ), (array) ( $mail['headers'] ?? array() ) );
		update_post_meta( $id, '_bismika_msg_mailed', $sent ? '1' : '0' );
	}
	wp_safe_redirect( add_query_arg( array( 'post_type' => BISMIKA_MSG ), admin_url( 'edit.php' ) ) );
	exit;
} );

/* Messages list: sender and whether the email went. */
add_filter( 'manage_' . BISMIKA_MSG . '_posts_columns', static function ( $cols ) {
	return array( 'cb' => $cols['cb'] ?? '', 'title' => __( 'From', 'bismika' ), 'bismika_email' => __( 'Email', 'bismika' ), 'bismika_akismet' => __( 'Akismet', 'bismika' ), 'bismika_mailed' => __( 'Emailed to you', 'bismika' ), 'date' => __( 'Received', 'bismika' ) );
} );
add_action( 'manage_' . BISMIKA_MSG . '_posts_custom_column', static function ( $col, $id ) {
	if ( 'bismika_email' === $col ) {
		$e = (string) get_post_meta( $id, '_bismika_msg_email', true );
		echo '<a href="mailto:' . esc_attr( $e ) . '">' . esc_html( $e ) . '</a>';
	} elseif ( 'bismika_akismet' === $col ) {
		$v     = (string) get_post_meta( $id, '_bismika_msg_akismet', true );
		$label = array( 'spam' => __( 'Spam', 'bismika' ), 'ham' => __( 'Clear', 'bismika' ), 'unchecked' => __( 'Not checked', 'bismika' ) );
		echo esc_html( $label[ $v ] ?? '—' );
	} elseif ( 'bismika_mailed' === $col ) {
		echo get_post_meta( $id, '_bismika_msg_mailed', true ) ? esc_html__( 'Yes', 'bismika' ) : '<span style="color:#b32d2e">' . esc_html__( 'No: check the site’s email', 'bismika' ) . '</span>';
	}
}, 10, 2 );
