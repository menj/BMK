<?php
/**
 * inc/contact/submissions.php: responses readers submit through the contact
 * form on the Contribute and Donate page (3.0.15).
 *
 * A reader sends a PDF or a Word (.docx) file, or a Google Docs or Drive
 * link. Uploaded files are untrusted, so each one:
 *
 *   - goes through wp_handle_upload() with only application/pdf and the
 *     .docx type allowed (WordPress checks the name against the content);
 *   - is checked again by its bytes: a PDF must begin %PDF- and may not carry
 *     JavaScript or launch actions; a .docx must be a Word package
 *     (word/document.xml) without macros (no vbaProject.bin, no
 *     macroEnabled content type);
 *   - is capped at the size set in Theme Options, Contact (and never above
 *     what PHP accepts);
 *   - is saved under a random name in uploads/bismika-submissions/, a folder
 *     with an index.php and an .htaccess that refuses every web request
 *     (Nginx sites add the rule shown in docs/upgrading.md);
 *   - is downloaded by the editor only through admin-post.php, which checks
 *     the capability to edit the message and a nonce, and sends the file as
 *     an attachment with nosniff;
 *   - is deleted with its message (by hand, or by the daily clean-up after
 *     the number of days set in Theme Options).
 *
 * @package Bismika_Allahuma
 * @since   3.0.15
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_SUBMIT_DIR = 'bismika-submissions';

/** The two file types a reader may send. */
function bismika_contact_file_types() {
	return array(
		'pdf'  => 'application/pdf',
		'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
	);
}

/** Whether readers may submit responses (Theme Options, Contact). */
function bismika_contact_files_on() {
	return (bool) bismika_opt( 'bismika_contact_files' );
}

/** The largest file taken, in bytes: the Theme Options limit, never above PHP's. */
function bismika_contact_max_bytes() {
	$mb  = max( 1, min( 20, (int) bismika_opt( 'bismika_contact_max_mb' ) ) );
	$cap = (int) wp_max_upload_size();
	return $cap > 0 ? min( $mb * MB_IN_BYTES, $cap ) : $mb * MB_IN_BYTES;
}

/** Whether an address is a Google Docs or Google Drive link. */
function bismika_contact_google_link( $url ) {
	$parts = wp_parse_url( (string) $url );
	if ( empty( $parts['scheme'] ) || 'https' !== strtolower( $parts['scheme'] ) || empty( $parts['host'] ) || ! empty( $parts['user'] ) || ! empty( $parts['port'] ) ) {
		return false;
	}
	return in_array( strtolower( $parts['host'] ), array( 'docs.google.com', 'drive.google.com' ), true ) && ! empty( $parts['path'] ) && '/' !== $parts['path'];
}

/** The private folder, made safe on first use. */
function bismika_contact_dir() {
	$base = trailingslashit( wp_get_upload_dir()['basedir'] ) . BISMIKA_SUBMIT_DIR;
	if ( ! is_dir( $base ) ) {
		wp_mkdir_p( $base );
	}
	$guards = array(
		'index.php' => "<?php\n// Silence is golden.\n",
		'.htaccess' => "# Bismika Allahuma: submitted files are served only through the admin.\n<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n\tOrder allow,deny\n\tDeny from all\n</IfModule>\n",
		'web.config' => "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<configuration><system.webServer><authorization><deny users=\"*\" /></authorization></system.webServer></configuration>\n",
	);
	foreach ( $guards as $name => $body ) {
		if ( ! file_exists( $base . '/' . $name ) ) {
			file_put_contents( $base . '/' . $name, $body ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
	}
	return $base;
}

/**
 * Take the uploaded file from $_FILES['bm_file'].
 *
 * @return array|string The stored file (path, file, name, type, size), or an
 *                      error code for the form: size, type, unsafe, upload.
 */
function bismika_contact_take_file() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- the form's signed timestamp was checked before this is called.
	$f = isset( $_FILES['bm_file'] ) && is_array( $_FILES['bm_file'] ) ? $_FILES['bm_file'] : null;
	if ( ! $f || ! isset( $f['error'], $f['tmp_name'], $f['name'], $f['size'] ) || is_array( $f['error'] ) ) {
		return 'upload';
	}
	$err = (int) $f['error'];
	if ( UPLOAD_ERR_INI_SIZE === $err || UPLOAD_ERR_FORM_SIZE === $err || (int) $f['size'] > bismika_contact_max_bytes() ) {
		return 'size';
	}
	if ( UPLOAD_ERR_OK !== $err || ! is_uploaded_file( $f['tmp_name'] ) || (int) $f['size'] < 1 ) {
		return 'upload';
	}
	$ext = strtolower( pathinfo( (string) $f['name'], PATHINFO_EXTENSION ) );
	if ( ! isset( bismika_contact_file_types()[ $ext ] ) ) {
		return 'type';
	}
	if ( ! bismika_contact_file_is_clean( $f['tmp_name'], $ext ) ) {
		return 'unsafe' === bismika_contact_file_problem( $f['tmp_name'], $ext ) ? 'unsafe' : 'type';
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	$dir = bismika_contact_dir();
	$to  = static function ( $u ) use ( $dir ) {
		$u['path']   = $dir;
		$u['url']    = trailingslashit( $u['baseurl'] ) . BISMIKA_SUBMIT_DIR;
		$u['subdir'] = '/' . BISMIKA_SUBMIT_DIR;
		return $u;
	};
	add_filter( 'upload_dir', $to );
	$done = wp_handle_upload( $f, array(
		'test_form'                => false,
		'test_size'                => true,
		'mimes'                    => bismika_contact_file_types(),
		'unique_filename_callback' => static function ( $d, $name, $e ) {
			return wp_generate_password( 32, false ) . strtolower( $e );
		},
	) );
	remove_filter( 'upload_dir', $to );
	if ( empty( $done['file'] ) || ! empty( $done['error'] ) ) {
		return 'type';
	}
	$path = (string) $done['file'];
	if ( 0 !== strpos( wp_normalize_path( (string) realpath( $path ) ), wp_normalize_path( (string) realpath( $dir ) ) . '/' ) ) {
		wp_delete_file( $path );
		return 'upload';
	}
	@chmod( $path, 0640 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions
	$name = sanitize_file_name( (string) $f['name'] );
	if ( strtolower( pathinfo( $name, PATHINFO_EXTENSION ) ) !== $ext ) {
		$name .= '.' . $ext;
	}
	return array(
		'path' => $path,
		'file' => basename( $path ),
		'name' => $name,
		'type' => bismika_contact_file_types()[ $ext ],
		'size' => (int) filesize( $path ),
	);
}

/** Whether a file passes the content checks for its type. */
function bismika_contact_file_is_clean( $path, $ext ) {
	return '' === bismika_contact_file_problem( $path, $ext );
}

/**
 * What is wrong with a file, by its bytes.
 *
 * @return string "" when clean, "type" when it is not what it claims, "unsafe" when it carries scripts or macros.
 */
function bismika_contact_file_problem( $path, $ext ) {
	$head = (string) file_get_contents( $path, false, null, 0, 8 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( 'pdf' === $ext ) {
		if ( 0 !== strpos( $head, '%PDF-' ) ) {
			return 'type';
		}
		$body = (string) file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- capped by the size limit.
		/* Names can be written with #xx escapes (/J#61vaScript): undo them before looking. */
		$body = preg_replace_callback( '~#([0-9A-Fa-f]{2})~', static function ( $m ) {
			return chr( hexdec( $m[1] ) );
		}, $body );
		return preg_match( '~/(JavaScript|JS|Launch|OpenAction\s*<<[^>]*/S\s*/JavaScript|RichMedia|XFA)\b~', $body ) ? 'unsafe' : '';
	}
	if ( 'docx' === $ext ) {
		if ( 0 !== strpos( $head, "PK\x03\x04" ) ) {
			return 'type';
		}
		if ( ! class_exists( 'ZipArchive' ) ) {
			return ''; // The extension check, the zip signature and WordPress's own type check still apply.
		}
		$zip = new ZipArchive();
		if ( true !== $zip->open( $path ) ) {
			return 'type';
		}
		$ok     = false !== $zip->locateName( 'word/document.xml' );
		$types  = (string) $zip->getFromName( '[Content_Types].xml' );
		$macros = false;
		for ( $i = 0; $i < $zip->numFiles; $i++ ) {
			$n = strtolower( (string) $zip->getNameIndex( $i ) );
			if ( false !== strpos( $n, 'vbaproject' ) || false !== strpos( $n, 'activex' ) || '.bin' === substr( $n, -4 ) ) {
				$macros = true;
				break;
			}
		}
		$zip->close();
		if ( ! $ok ) {
			return 'type';
		}
		return ( $macros || false !== stripos( $types, 'macroEnabled' ) ) ? 'unsafe' : '';
	}
	return 'type';
}

/** A copy of a stored file under its own name, for the email. Deleted after sending. */
function bismika_contact_named_copy( array $file ) {
	$dir = trailingslashit( get_temp_dir() ) . 'bismika-' . wp_generate_password( 12, false );
	if ( ! wp_mkdir_p( $dir ) ) {
		return '';
	}
	$to = $dir . '/' . $file['name'];
	return copy( $file['path'], $to ) ? $to : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
}

/** The stored file of a message, with its full path, or null. */
function bismika_contact_message_file( $id ) {
	$f = get_post_meta( (int) $id, '_bismika_msg_file', true );
	if ( ! is_array( $f ) || empty( $f['file'] ) || basename( (string) $f['file'] ) !== $f['file'] ) {
		return null;
	}
	$f['path'] = bismika_contact_dir() . '/' . $f['file'];
	return file_exists( $f['path'] ) ? $f : null;
}

/* The editor's download: capability and nonce, then the file as an attachment. */
add_action( 'admin_post_bismika_msg_file', static function () {
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	check_admin_referer( 'bismika_msg_file_' . $id );
	if ( ! $id || BISMIKA_MSG !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		wp_die( esc_html__( 'You cannot open this file.', 'bismika' ), 403 );
	}
	$f = bismika_contact_message_file( $id );
	if ( ! $f ) {
		wp_die( esc_html__( 'The file is no longer kept.', 'bismika' ), 404 );
	}
	nocache_headers();
	header( 'Content-Type: ' . ( in_array( $f['type'], bismika_contact_file_types(), true ) ? $f['type'] : 'application/octet-stream' ) );
	header( 'Content-Disposition: attachment; filename="' . str_replace( array( '"', "\r", "\n" ), '', sanitize_file_name( (string) $f['name'] ) ) . '"' );
	header( 'Content-Length: ' . (int) filesize( $f['path'] ) );
	header( 'X-Content-Type-Options: nosniff' );
	header( "Content-Security-Policy: default-src 'none'; sandbox" );
	readfile( $f['path'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
} );

/* A message's file goes with it. */
add_action( 'before_delete_post', static function ( $id ) {
	if ( BISMIKA_MSG !== get_post_type( $id ) ) {
		return;
	}
	$f = bismika_contact_message_file( $id );
	if ( $f ) {
		wp_delete_file( $f['path'] );
	}
} );

/* The submission on the message screen: title, file, Google link. */
add_action( 'add_meta_boxes_' . BISMIKA_MSG, static function ( $post ) {
	if ( 'submit' !== get_post_meta( $post->ID, '_bismika_msg_kind', true ) ) {
		return;
	}
	add_meta_box( 'bismika-submission', __( 'Submitted response', 'bismika' ), static function ( $post ) {
		$f   = bismika_contact_message_file( $post->ID );
		$doc = (string) get_post_meta( $post->ID, '_bismika_msg_doc', true );
		echo '<p>';
		if ( $f ) {
			$url = wp_nonce_url( add_query_arg( array( 'action' => 'bismika_msg_file', 'id' => $post->ID ), admin_url( 'admin-post.php' ) ), 'bismika_msg_file_' . $post->ID );
			echo '<a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Download', 'bismika' ) . '</a> ';
			echo esc_html( $f['name'] . ' (' . size_format( (int) $f['size'] ) . ')' );
		} elseif ( get_post_meta( $post->ID, '_bismika_msg_file', true ) ) {
			esc_html_e( 'The file is no longer kept.', 'bismika' );
		}
		echo '</p>';
		if ( '' !== $doc ) {
			echo '<p><a href="' . esc_url( $doc ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Open the Google Docs link', 'bismika' ) . '</a><br><code>' . esc_html( $doc ) . '</code></p>';
		}
		echo '<p class="description">' . esc_html__( 'Files from readers are checked for type, size, scripts and macros, but open them with the same care as any email attachment.', 'bismika' ) . '</p>';
	}, BISMIKA_MSG, 'side', 'high' );
} );

/* Messages list: a column saying which are submissions. */
add_filter( 'manage_' . BISMIKA_MSG . '_posts_columns', static function ( $cols ) {
	$out = array();
	foreach ( $cols as $k => $v ) {
		$out[ $k ] = $v;
		if ( 'title' === $k ) {
			$out['bismika_kind'] = __( 'Kind', 'bismika' );
		}
	}
	return $out;
}, 20 );
add_action( 'manage_' . BISMIKA_MSG . '_posts_custom_column', static function ( $col, $id ) {
	if ( 'bismika_kind' !== $col ) {
		return;
	}
	if ( 'submit' !== get_post_meta( $id, '_bismika_msg_kind', true ) ) {
		esc_html_e( 'Message', 'bismika' );
		return;
	}
	$f = bismika_contact_message_file( $id );
	if ( $f ) {
		$url = wp_nonce_url( add_query_arg( array( 'action' => 'bismika_msg_file', 'id' => $id ), admin_url( 'admin-post.php' ) ), 'bismika_msg_file_' . $id );
		/* translators: %s: file name */
		echo '<strong>' . esc_html__( 'Response', 'bismika' ) . '</strong><br><a href="' . esc_url( $url ) . '">' . esc_html( sprintf( __( 'Download %s', 'bismika' ), $f['name'] ) ) . '</a>';
	} else {
		$doc = (string) get_post_meta( $id, '_bismika_msg_doc', true );
		echo '<strong>' . esc_html__( 'Response', 'bismika' ) . '</strong>' . ( '' !== $doc ? '<br><a href="' . esc_url( $doc ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Google Docs', 'bismika' ) . '</a>' : '' );
	}
}, 10, 2 );
