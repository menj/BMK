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
 *   - no HTML: every field is plain text, the email is plain text, and
 *     links in the message are counted (more than three is refused as spam);
 *   - submissions (3.0.15, [contact_form mode="contribute"] on the Contribute
 *     and Donate page): a PDF or Word (.docx) file, or a Google Docs or Drive
 *     link. Files go through wp_handle_upload() with only those two types
 *     allowed, are checked by content (a PDF must start %PDF- and carry no
 *     JavaScript or launch actions; a .docx must be a Word package without
 *     macros), are capped in size (Theme Options, Contact), and are saved
 *     under a random name in uploads/bismika-submissions/, which refuses web
 *     access. The editor downloads them from the message in the admin
 *     (capability and nonce checked); deleting the message deletes the file
 *     (inc/contact/submissions.php);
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

require __DIR__ . '/submissions.php';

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
		'attributes'      => array( 'mode' => array( 'type' => 'string', 'default' => '' ) ),
		'render_callback' => static function ( $attrs ) {
			return bismika_contact_form( array( 'mode' => $attrs['mode'] ?? '' ) );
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
	$submit  = bismika_contact_files_on() && isset( $_POST['bm_kind'] ) && 'submit' === $_POST['bm_kind'];
	$title   = $submit && isset( $_POST['bm_title'] ) ? sanitize_text_field( wp_unslash( $_POST['bm_title'] ) ) : '';
	$doc     = $submit && isset( $_POST['bm_doc'] ) ? trim( (string) esc_url_raw( wp_unslash( $_POST['bm_doc'] ), array( 'https' ) ) ) : '';
	$author  = $submit && ! empty( $_POST['bm_author_ok'] );
	$has_doc = $submit && ! empty( $_POST['bm_doc'] );
	$has_up  = $submit && isset( $_FILES['bm_file']['error'] ) && UPLOAD_ERR_NO_FILE !== (int) $_FILES['bm_file']['error'];
	// phpcs:enable
	if ( $submit ) {
		$back = add_query_arg( 'cf_kind', 'submit', $back );
	}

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

	/* A submission: a title, permission to publish, and a file or a Google link. */
	$file = null;
	if ( $submit ) {
		if ( '' === $title || mb_strlen( $title ) > 200 ) {
			$fail( 'title' );
		}
		if ( ! $author ) {
			$fail( 'author' );
		}
		if ( ! $has_up && ! $has_doc ) {
			$fail( 'nothing' );
		}
		if ( $has_doc && ! bismika_contact_google_link( $doc ) ) {
			$fail( 'doc' );
		}
		if ( $has_up ) {
			$file = bismika_contact_take_file();
			if ( is_string( $file ) ) {
				$fail( $file );
			}
		}
		$topic = __( 'Submitted response', 'bismika' );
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
		'comment_content'      => ( '' !== $title ? $title . "\n\n" : '' ) . $message,
		'comment_date_gmt'     => gmdate( 'c' ),
	);
	$verdict = bismika_contact_akismet( $akismet_args );
	if ( 'discard' === $verdict ) {
		if ( $file ) {
			wp_delete_file( $file['path'] );
		}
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
		'' !== $title ? sprintf( /* translators: %s: title of the submitted response */ __( 'Title: %s', 'bismika' ), $title ) : null,
		$link ? sprintf( /* translators: %s: address */ __( 'About: %s', 'bismika' ), $link ) : null,
		$file ? sprintf( /* translators: 1: file name, 2: size */ __( 'File: %1$s (%2$s)', 'bismika' ), $file['name'], size_format( $file['size'] ) ) : null,
		'' !== $doc ? sprintf( /* translators: %s: Google Docs address */ __( 'Google Docs: %s', 'bismika' ), $doc ) : null,
		$submit ? __( 'The sender confirmed the work is theirs and may be edited and published under their name.', 'bismika' ) : null,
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
	$attach  = ( $file && 'spam' !== $verdict && bismika_opt( 'bismika_contact_attach' ) ) ? bismika_contact_named_copy( $file ) : '';
	$mailed  = 'spam' === $verdict ? false : wp_mail( bismika_contact_to(), $subject, $body, $headers, $attach ? array( $attach ) : array() );
	if ( $attach ) {
		wp_delete_file( $attach );
		@rmdir( dirname( $attach ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions
	}
	$kept = false;

	if ( bismika_opt( 'bismika_contact_store' ) || 'spam' === $verdict ) {
		$id = wp_insert_post( wp_slash( array(
			'post_type'    => BISMIKA_MSG,
			'post_status'  => 'private',
			'post_title'   => wp_trim_words( ( $submit ? $title . ' (' . $name . ')' : ( $topic ? $topic . ': ' : '' ) . $name ), 16, '…' ),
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
			update_post_meta( $id, '_bismika_msg_kind', $submit ? 'submit' : 'message' );
			if ( '' !== $doc ) {
				update_post_meta( $id, '_bismika_msg_doc', $doc );
			}
			if ( $file ) {
				update_post_meta( $id, '_bismika_msg_file', array( 'file' => $file['file'], 'name' => $file['name'], 'type' => $file['type'], 'size' => $file['size'] ) );
				$kept = true;
			}
		}
	} elseif ( ! $mailed ) {
		if ( $file ) {
			wp_delete_file( $file['path'] );
		}
		$fail( 'mail' );
	}
	/* Not kept in Messages: the email carried it, so the stored file goes. */
	if ( $file && ! $kept ) {
		wp_delete_file( $file['path'] );
	}

	set_transient( $key, $sent + 1, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' );
	exit;
} );

/**
 * The form.
 *
 * @param array|string $atts mode: "" (a message) or "contribute" (a message
 *                           or a submitted response, chosen by the reader).
 * @return string
 */
function bismika_contact_form( $atts = array() ) {
	$atts       = shortcode_atts( array( 'mode' => '' ), (array) $atts, 'contact_form' );
	$contribute = 'contribute' === $atts['mode'] && bismika_contact_files_on();
	wp_enqueue_style( 'bismika-contact', BISMIKA_URI . '/assets/css/contact.css', array( 'bismika-base' ), BISMIKA_VERSION );
	if ( $contribute ) {
		wp_enqueue_script( 'bismika-contact', BISMIKA_URI . '/assets/js/contact.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_localize_script( 'bismika-contact', 'bismikaContact', array(
			'maxBytes' => bismika_contact_max_bytes(),
			'tooBig'   => __( 'That file is larger than the form takes. Please send a smaller file, or share it as a Google Docs link.', 'bismika' ),
			'badType'  => __( 'Please choose a PDF or a Word (.docx) file.', 'bismika' ),
		) );
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- reading the result flags only.
	$sent  = ! empty( $_GET['sent'] );
	$error = isset( $_GET['cf_error'] ) ? sanitize_key( wp_unslash( $_GET['cf_error'] ) ) : '';
	$kind  = $contribute && ( ! isset( $_GET['cf_kind'] ) || 'submit' === $_GET['cf_kind'] ) ? 'submit' : 'message';
	// phpcs:enable
	$max    = size_format( bismika_contact_max_bytes() );
	$errors = array(
		'fields'  => __( 'Please give your name, a working email address and a message of at least a few words.', 'bismika' ),
		'long'    => __( 'That message is longer than the form takes. Please shorten it, or send it by email.', 'bismika' ),
		'links'   => __( 'Please keep to three links or fewer; messages with many links are taken for spam.', 'bismika' ),
		'consent' => __( 'Please tick the box to agree to how we handle your message.', 'bismika' ),
		'expired' => __( 'The form had been open too long, or was sent too quickly. Please send it again.', 'bismika' ),
		'busy'    => __( 'Several messages have just come from your connection. Please wait ten minutes and try again.', 'bismika' ),
		'mail'    => __( 'The message could not be delivered just now. Please try again later.', 'bismika' ),
		'title'   => __( 'Please give your response a title.', 'bismika' ),
		'author'  => __( 'Please confirm that the work is yours and may be published under your name.', 'bismika' ),
		'nothing' => __( 'Please attach your response as a PDF or Word file, or give a Google Docs link to it.', 'bismika' ),
		'doc'     => __( 'That link is not a Google Docs or Google Drive address. Please copy the link from the Share button in Google Docs.', 'bismika' ),
		/* translators: %s: largest file size, such as 10 MB */
		'size'    => sprintf( __( 'That file is larger than %s. Please send a smaller file, or share it as a Google Docs link.', 'bismika' ), $max ),
		'type'    => __( 'Only PDF and Word (.docx) files can be sent. Older .doc files, and Word files with macros, are not accepted: please save it as .docx or PDF.', 'bismika' ),
		'unsafe'  => __( 'That file contains scripts or actions that we do not accept. Please save it again as a plain PDF or .docx.', 'bismika' ),
		'upload'  => __( 'The file did not arrive. Please try again, or share it as a Google Docs link.', 'bismika' ),
	);
	$privacy = get_privacy_policy_url();

	ob_start();
	?>
	<div class="bismika-contact<?php echo $contribute ? ' bismika-contact--contribute' : ''; ?>" id="contact-form">
		<?php if ( $sent ) : ?>
			<p class="bismika-contact__notice is-ok" role="status"><?php echo esc_html( (string) bismika_opt( 'bismika_contact_thanks' ) ); ?></p>
		<?php elseif ( isset( $errors[ $error ] ) ) : ?>
			<p class="bismika-contact__notice is-error" role="alert"><?php echo esc_html( $errors[ $error ] ); ?></p>
		<?php endif; ?>
		<form class="bismika-contact__form" method="post" action="<?php echo esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ); ?>"<?php echo $contribute ? ' enctype="multipart/form-data"' : ''; ?> novalidate>
			<input type="hidden" name="bismika_contact" value="1">
			<input type="hidden" name="bm_t" value="<?php echo esc_attr( bismika_contact_token() ); ?>">
			<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( remove_query_arg( array( 'sent', 'cf_error', 'cf_kind' ), wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput ?>">
			<p class="bismika-contact__trap" aria-hidden="true"><label>Website <input type="text" name="bm_website" tabindex="-1" autocomplete="off"></label></p>
			<?php if ( $contribute ) : ?>
			<fieldset class="bismika-contact__kinds">
				<legend><?php esc_html_e( 'What would you like to do?', 'bismika' ); ?></legend>
				<label class="bismika-contact__kind">
					<input type="radio" name="bm_kind" value="submit"<?php checked( 'submit', $kind ); ?>>
					<span class="bismika-contact__kind-box">
						<?php echo bismika_icon( 'contribute', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<strong><?php esc_html_e( 'Submit a response', 'bismika' ); ?></strong>
						<small><?php esc_html_e( 'Send your article as a PDF or Word file, or a Google Docs link.', 'bismika' ); ?></small>
					</span>
				</label>
				<label class="bismika-contact__kind">
					<input type="radio" name="bm_kind" value="message"<?php checked( 'message', $kind ); ?>>
					<span class="bismika-contact__kind-box">
						<?php echo bismika_icon( 'contact', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<strong><?php esc_html_e( 'Write to the editor', 'bismika' ); ?></strong>
						<small><?php esc_html_e( 'A question, a correction, or a claim you would like answered.', 'bismika' ); ?></small>
					</span>
				</label>
			</fieldset>
			<?php endif; ?>
			<p class="bismika-contact__field bismika-contact__field--half">
				<label for="bm-name"><?php esc_html_e( 'Your name', 'bismika' ); ?></label>
				<input id="bm-name" type="text" name="bm_name" required maxlength="120" autocomplete="name">
			</p>
			<p class="bismika-contact__field bismika-contact__field--half">
				<label for="bm-email"><?php esc_html_e( 'Your email', 'bismika' ); ?></label>
				<input id="bm-email" type="email" name="bm_email" required autocomplete="email">
			</p>
			<?php if ( $contribute ) : ?>
			<div class="bismika-contact__submit-only">
				<p class="bismika-contact__field">
					<label for="bm-title"><?php esc_html_e( 'Title of your response', 'bismika' ); ?></label>
					<input id="bm-title" type="text" name="bm_title" maxlength="200">
				</p>
				<div class="bismika-contact__field bismika-contact__file">
					<label for="bm-file"><?php esc_html_e( 'Your file', 'bismika' ); ?></label>
					<span class="bismika-contact__drop">
						<input id="bm-file" type="file" name="bm_file" accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document" aria-describedby="bm-file-help">
						<span class="bismika-contact__drop-text" aria-hidden="true"><?php echo bismika_icon( 'arrow-ne', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span data-empty="<?php esc_attr_e( 'Choose a PDF or Word file', 'bismika' ); ?>"><?php esc_html_e( 'Choose a PDF or Word file', 'bismika' ); ?></span></span>
					</span>
					<?php /* translators: %s: largest file size, such as 10 MB */ ?>
					<small id="bm-file-help" class="bismika-contact__help"><?php echo esc_html( sprintf( __( 'PDF or .docx, up to %s.', 'bismika' ), $max ) ); ?></small>
				</div>
				<p class="bismika-contact__or"><span><?php esc_html_e( 'or', 'bismika' ); ?></span></p>
				<p class="bismika-contact__field">
					<label for="bm-doc"><?php esc_html_e( 'Google Docs link', 'bismika' ); ?></label>
					<input id="bm-doc" type="url" name="bm_doc" placeholder="https://docs.google.com/document/d/…" inputmode="url" aria-describedby="bm-doc-help">
					<small id="bm-doc-help" class="bismika-contact__help"><?php esc_html_e( 'In Google Docs, press Share, set it so anyone with the link can view, and copy the link here.', 'bismika' ); ?></small>
				</p>
			</div>
			<?php endif; ?>
			<?php $topics = bismika_contact_topics(); if ( $topics ) : ?>
			<p class="bismika-contact__field bismika-contact__field--half bismika-contact__message-only">
				<label for="bm-topic"><?php esc_html_e( 'About', 'bismika' ); ?></label>
				<select id="bm-topic" name="bm_topic">
					<?php foreach ( $topics as $t ) : ?><option><?php echo esc_html( $t ); ?></option><?php endforeach; ?>
				</select>
			</p>
			<?php endif; ?>
			<p class="bismika-contact__field bismika-contact__field--half">
				<label for="bm-link"><span class="bismika-contact__message-only"><?php esc_html_e( 'Article or page it concerns (optional)', 'bismika' ); ?></span><?php if ( $contribute ) : ?><span class="bismika-contact__submit-only"><?php esc_html_e( 'Article or claim it answers (optional)', 'bismika' ); ?></span><?php endif; ?></label>
				<input id="bm-link" type="url" name="bm_link" placeholder="https://" inputmode="url">
			</p>
			<p class="bismika-contact__field">
				<label for="bm-message"><span class="bismika-contact__message-only"><?php esc_html_e( 'Message', 'bismika' ); ?></span><?php if ( $contribute ) : ?><span class="bismika-contact__submit-only"><?php esc_html_e( 'A few words about your response', 'bismika' ); ?></span><?php endif; ?></label>
				<textarea id="bm-message" name="bm_message" required minlength="20" maxlength="8000" rows="<?php echo $contribute ? 5 : 8; ?>"></textarea>
			</p>
			<?php if ( $contribute ) : ?>
			<p class="bismika-contact__consent bismika-contact__submit-only">
				<input id="bm-author-ok" type="checkbox" name="bm_author_ok" value="1">
				<label for="bm-author-ok"><?php esc_html_e( 'This is my own work, and Bismika Allahuma may edit it and publish it under my name.', 'bismika' ); ?></label>
			</p>
			<?php endif; ?>
			<?php if ( bismika_opt( 'bismika_contact_consent' ) ) : ?>
			<p class="bismika-contact__consent">
				<input id="bm-consent" type="checkbox" name="bm_consent" value="1" required>
				<label for="bm-consent"><?php
				$what = $contribute ? __( 'my name, email, message and any file I send', 'bismika' ) : __( 'my name, email and message', 'bismika' );
				if ( $privacy ) {
					/* translators: 1: what is kept, 2: privacy policy link */
					printf( esc_html__( 'I agree that %1$s are kept to answer me, as the %2$s explains.', 'bismika' ), esc_html( $what ), '<a href="' . esc_url( $privacy ) . '">' . esc_html__( 'privacy policy', 'bismika' ) . '</a>' );
				} else {
					/* translators: %s: what is kept */
					printf( esc_html__( 'I agree that %s are kept to answer me.', 'bismika' ), esc_html( $what ) );
				}
				?></label>
			</p>
			<?php endif; ?>
			<p class="bismika-contact__send"><button type="submit"><span class="bismika-contact__message-only"><?php esc_html_e( 'Send message', 'bismika' ); ?></span><?php if ( $contribute ) : ?><span class="bismika-contact__submit-only"><?php esc_html_e( 'Send my response', 'bismika' ); ?></span><?php endif; ?></button></p>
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
