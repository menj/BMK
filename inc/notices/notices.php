<?php
/**
 * Notice pages: 404 on the live site, and saved pages for the moments when
 * WordPress cannot draw one (400, 401, 403, 500, 502, 503 and a database
 * outage).
 *
 * The saved pages are the theme itself: the site renders each notice through
 * the real header, footer and stylesheets, and the result is written to
 * wp-content/bismika-notices/. Three WordPress drop-ins (maintenance.php,
 * php-error.php, db-error.php) and, where the server reads .htaccess, a set of
 * ErrorDocument lines serve those files with the right status code. None of
 * them needs PHP, the database or the theme to be working at that moment.
 *
 * Drop-ins carry the marker below. Files without it belong to someone else and
 * are left alone. Switching to another theme removes everything written here.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_NOTICE_MARK = 'Bismika notice page';

/** Codes saved as files: key => [ file, HTTP status, family ]. */
function bismika_notice_files() {
	return array(
		'400' => array( '400.html', 400, 'request' ),
		'401' => array( '401.html', 401, 'request' ),
		'403' => array( '403.html', 403, 'request' ),
		'404' => array( '404.html', 404, 'request' ),
		'500' => array( '500.html', 500, 'server' ),
		'502' => array( '502.html', 502, 'server' ),
		'503' => array( '503.html', 503, 'maintenance' ),
		'db'  => array( 'db.html', 503, 'server' ),
	);
}

/** Folder for the saved pages. */
function bismika_notice_dir() {
	return trailingslashit( WP_CONTENT_DIR ) . 'bismika-notices';
}

/**
 * Words for one notice, with Theme Options applied.
 *
 * @param string $code Key from bismika_notice_files().
 * @return array{number:string,label:string,family:string,kicker:string,title:string,text:string,when:string,ref:bool,search:bool,actions:array,follow:array}
 */
function bismika_notice_text( $code ) {
	$home    = home_url( '/' );
	$contact = function_exists( 'bismika_contact_url' ) ? bismika_contact_url() : $home;
	$retry   = array( __( 'Try again', 'bismika' ), '', true ); // An empty link reloads the page that failed.
	$go_home = array( __( 'Return to the front page', 'bismika' ), $home, false );
	$write   = array( __( 'Write to the editor', 'bismika' ), $contact, false );

	$d = array(
		'400' => array( __( 'Request not understood', 'bismika' ), __( 'Garbled beyond recovery', 'bismika' ), __( 'The server could not make sense of this request. We have read Answering Islam for years, so that is quite an achievement. Check the address, or begin again from the front page.', 'bismika' ), array( array( __( 'Return to the front page', 'bismika' ), $home, true ), $write ), false, false ),
		'401' => array( __( 'Sign-in required', 'bismika' ), __( 'Invitation only, like Nicaea', 'bismika' ), __( 'This room is open only to the editors of Bismika Allahuma. Unlike the bishops of 325, we publish every decision we reach, and every response on this site remains free to read.', 'bismika' ), array( array( __( 'Return to the front page', 'bismika' ), $home, true ), $write ), false, false ),
		'403' => array( __( 'Access refused', 'bismika' ), __( 'Shouting will not open this door', 'bismika' ), __( 'Our security rules stopped this request. Sam Shamoun has tested the shouting method on our arguments for years, with the same result. If a link on our own site brought you here, tell the editor and we will put it right.', 'bismika' ), array( array( __( 'Return to the front page', 'bismika' ), $home, true ), $write ), false, false ),
		'404' => array( __( 'Missing page', 'bismika' ), (string) bismika_opt( 'bismika_notice_404_title' ), (string) bismika_opt( 'bismika_notice_404_text' ), array( array( __( 'Return to the front page', 'bismika' ), $home, true ), array( __( 'New here? Start Here', 'bismika' ), function_exists( 'bismika_page_url' ) && bismika_page_url( 'start-here' ) ? bismika_page_url( 'start-here' ) : $home, false ) ), false, true ),
		'500' => array( __( 'Server error', 'bismika' ), (string) bismika_opt( 'bismika_notice_500_title' ), (string) bismika_opt( 'bismika_notice_500_text' ), array( $retry, $go_home ), true, false ),
		'502' => array( __( 'Server error', 'bismika' ), __( 'Still waiting for the return', 'bismika' ), __( 'The part of the server that builds our pages has gone quiet. Christians have waited two thousand years for a promised return within their generation; this one usually takes a minute or two. Please try again shortly.', 'bismika' ), array( $retry, $go_home ), false, false ),
		'503' => array( __( 'Scheduled maintenance', 'bismika' ), (string) bismika_opt( 'bismika_maint_title' ), (string) bismika_opt( 'bismika_maint_text' ), array( $retry ), false, false ),
		'db'  => array( __( 'Archive unavailable', 'bismika' ), (string) bismika_opt( 'bismika_notice_db_title' ), (string) bismika_opt( 'bismika_notice_db_text' ), array( $retry ), true, false ),
	);
	$code = isset( $d[ $code ] ) ? $code : '404';
	$row  = $d[ $code ];
	$file = bismika_notice_files()[ $code ];

	$follow = array();
	if ( 'request' !== $file[2] ) {
		foreach ( array( 'telegram' => 'Telegram', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp' ) as $net => $label ) {
			$url = (string) bismika_opt( 'bismika_social_' . $net );
			if ( '' !== $url ) {
				$follow[ $label ] = $url;
			}
		}
	}
	$quips = array_merge( array( array( $row[1], $row[2] ) ), bismika_notice_quips( $code ) );
	return array(
		'quips'   => $quips,
		'number'  => 'db' === $code ? '503' : $code,
		'label'   => '503' === $code ? __( 'Maintenance', 'bismika' ) : __( 'Error', 'bismika' ),
		'family'  => $file[2],
		'kicker'  => $row[0],
		'title'   => $row[1],
		'text'    => $row[2],
		'when'    => '503' === $code ? (string) bismika_opt( 'bismika_maint_when' ) : '',
		'ref'     => $row[4],
		'search'  => $row[5],
		'actions' => $row[3],
		'follow'  => $follow,
	);
}

/**
 * More lines for each notice. One is picked at random on every visit, by
 * notice.js on the saved pages and by PHP on the live 404. The heading and
 * message set in Theme Options always join the pool. The lines jab at
 * Christian doctrine, Paul and the polemicists the site answers, never at
 * the disciples of Jesus (restored in 3.0.91 after 3.0.1's plain wording).
 *
 * @param string $code Key from bismika_notice_files().
 * @return array<int, array{0:string,1:string}>
 */
function bismika_notice_quips( $code ) {
	$q = array(
		'400' => array(
			array( __( 'This request reads like Ali Sina’s Arabic', 'bismika' ), __( 'The server could not parse a single word of it. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Edited by Jochen Katz', 'bismika' ), __( 'This request arrived so mangled that we assumed it had passed through the Answering Islam editorial desk. Check the address and try again.', 'bismika' ) ),
			array( __( 'Lost in translation', 'bismika' ), __( 'Somewhere between the link and the server, the meaning slipped, much as it did between Aramaic, Greek and the King James. Check the address and try again.', 'bismika' ) ),
		),
		'401' => array(
			array( __( 'Closed, like the canon', 'bismika' ), __( 'Some books were voted out of the Bible by councils. This page is simply locked to the editors, and every published response remains free to read.', 'bismika' ) ),
			array( __( 'Clergy only', 'bismika' ), __( 'For a thousand years the Church kept scripture from the laity. We keep only this back room from you, and the whole archive stays open.', 'bismika' ) ),
		),
		'403' => array(
			array( __( 'Quoted out of context', 'bismika' ), __( 'Robert Spencer’s quotations of the Qur’an have a habit of stopping one verse too early. Our firewall stopped this request at the first line. If our own link brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Volume is no password', 'bismika' ), __( 'Sam Shamoun has spent years treating volume as an argument. Our firewall is unmoved by either. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Excommunicated, briefly', 'bismika' ), __( 'Our security rules turned this request away. Unlike a council anathema, it lapses on its own. If a link on our site brought you here, tell the editor.', 'bismika' ) ),
		),
		'404' => array(
			array( __( 'Three persons, still no page', 'bismika' ), __( 'We searched the Father, the Son and the Holy Spirit, and the page is in none of them. Try the search box below, which is only one.', 'bismika' ) ),
			array( __( 'Missing, like the ending of Mark', 'bismika' ), __( 'Mark’s Gospel lost its last verses, and later scribes wrote new ones for it. We prefer to tell you plainly that this page is gone. Search the archive instead.', 'bismika' ) ),
			array( __( 'You sought a page and found nothing', 'bismika' ), __( 'Nabeel Qureshi went seeking one thing and announced he had found another. Your search at least ends honestly. Try the search box below, which finds what you actually typed.', 'bismika' ) ),
			array( __( 'Silas could not find it either', 'bismika' ), __( 'Silas wrote about the Prophet for years under a name no one can verify. This page has a perfectly good address and still cannot be found. Search the archive below.', 'bismika' ) ),
			array( __( 'Never met, still quoted', 'bismika' ), __( 'Paul never met Jesus in the flesh, yet he wrote most of the letters that define Christianity. This page never existed, yet someone linked to it. Search the archive below.', 'bismika' ) ),
			array( __( 'Gone the way of the Comma Johanneum', 'bismika' ), __( 'The Church kept that verse for centuries before conceding no apostle wrote it. We concede at once that this page does not exist. The search box is below.', 'bismika' ) ),
			array( __( 'Not on Jay Smith’s map', 'bismika' ), __( 'Jay Smith could not find Makkah on a map older than the Qur’an, so he decided the city never existed. This page is the only thing here that is missing. Search the archive below.', 'bismika' ) ),
			array( __( 'Facing the wrong way', 'bismika' ), __( 'Dan Gibson turned the first mosques towards Petra to save his theory. Whoever linked you here turned the address the wrong way too. Search the archive below.', 'bismika' ) ),
		),
		'500' => array(
			array( __( 'A contradiction in our code', 'bismika' ), __( 'Unlike the two genealogies of Jesus, this one gets fixed, with no harmonising. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Calmer than a Shamoun livestream', 'bismika' ), __( 'Our server failed, though it kept its temper, which puts it ahead of Sam Shamoun on most evenings. The fault is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'No inherited sin here', 'bismika' ), __( 'We hold that no fault passes from father to son, so this error ends with this page. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'A conversion story with gaps', 'bismika' ), __( 'This page broke halfway through its own narrative, like the “ex-Muslim” memoir that learned its Islam in an Ahmadi household and sold it to evangelicals as Sunni orthodoxy. Recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'A fall on the Damascus road', 'bismika' ), __( 'Paul fell to the ground in a blinding light and rose preaching a gospel the disciples never taught. Our server fell too, and it will rise with nothing new. Recorded under the reference below. Try again in a moment.', 'bismika' ) ),
		),
		'502' => array(
			array( __( 'Running on Paul’s timetable', 'bismika' ), __( 'Paul expected to be alive at the return. Our server expects to answer within a minute or two, and its record is better. Please try again shortly.', 'bismika' ) ),
			array( __( 'Waiting on Answering Islam’s corrections', 'bismika' ), __( 'Jochen Katz has had decades to correct the errors we documented, and the wait goes on. Our server needs only a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( 'Silence from on high', 'bismika' ), __( 'The server that builds our pages has stopped answering, like a prayer to the third person of the Trinity. Please try again shortly.', 'bismika' ) ),
		),
		'503' => array(
			array( __( 'Closed for revision', 'bismika' ), __( 'The Bible passed through centuries of revision by committee. Ours takes an hour, and we will show you every change we made.', 'bismika' ) ),
			array( __( 'Back soon, no dreams required', 'bismika' ), __( 'Nabeel Qureshi waited on dreams to settle his faith. We settled on a time instead: the site reopens within the hour, with every response where you left it.', 'bismika' ) ),
			array( __( 'Gone to the upper room', 'bismika' ), __( 'The editors have withdrawn to work on the site. A little time is all it takes. Every response will be back where you left it.', 'bismika' ) ),
		),
		'db'  => array(
			array( __( 'The manuscripts are unavailable', 'bismika' ), __( 'Our database is out of reach for now. Unlike the autographs of the New Testament, it will turn up again. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Harder to find than Silas', 'bismika' ), __( 'Our database is as hard to locate as the man behind the name Silas. Unlike him, it will turn up in a few minutes. Please try again shortly.', 'bismika' ) ),
			array( __( 'Sources temporarily missing', 'bismika' ), __( 'David Wood manages this on purpose. We managed it by accident, and our sources will be back in a few minutes. Please try again shortly.', 'bismika' ) ),
		),
	);
	return (array) apply_filters( 'bismika_notice_quips', $q[ $code ] ?? array(), $code );
}

/* ---------------------------------------------------------------
   Rendering: which notice this request draws
   --------------------------------------------------------------- */

/** The notice the 404 template draws on this request. */
function bismika_notice_current() {
	return isset( $GLOBALS['bismika_notice'] ) ? (string) $GLOBALS['bismika_notice'] : '404';
}

/** True while the site renders a notice to save it as a file. */
function bismika_notice_capturing() {
	return ! empty( $GLOBALS['bismika_notice_capture'] );
}

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'bismika_notice';
	$vars[] = 'bismika_notice_key';
	return $vars;
} );

add_action( 'template_redirect', 'bismika_notice_route', 0 );
function bismika_notice_route() {
	$code = (string) get_query_var( 'bismika_notice' );
	$key  = (string) get_query_var( 'bismika_notice_key' );

	if ( '' !== $code && '' !== $key && hash_equals( (string) get_option( 'bismika_notice_key', '' ), $key ) && isset( bismika_notice_files()[ $code ] ) ) {
		$GLOBALS['bismika_notice']         = $code;
		$GLOBALS['bismika_notice_capture'] = true;
		bismika_notice_force_template();
		status_header( 200 );
		nocache_headers();
		return;
	}

	/* Maintenance mode from Theme Options: visitors get the 503 page, editors the site. */
	if ( bismika_opt( 'bismika_maint_on' ) && ! current_user_can( 'edit_posts' ) && ! is_admin() && ! wp_doing_cron() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		$file = bismika_notice_dir() . '/503.html';
		status_header( 503 );
		header( 'Retry-After: 3600' );
		nocache_headers();
		if ( is_readable( $file ) ) {
			readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			exit;
		}
		$GLOBALS['bismika_notice'] = '503';
		bismika_notice_force_template();
	}
}

/** Draw this request with the 404 template, which holds the notice pattern. */
function bismika_notice_force_template() {
	global $wp_query;
	$wp_query->set_404();
	add_filter( 'pre_get_document_title', function () {
		$n = bismika_notice_text( bismika_notice_current() );
		return ( '503' === bismika_notice_current() ? '503' : $n['label'] . ' ' . $n['number'] ) . ': ' . $n['title'] . ' | ' . get_bloginfo( 'name' );
	}, 99 );
}

/* Notice pages tell search engines to keep away. */
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_404() || bismika_notice_capturing() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( is_404() ) {
		bismika_style( 'notice', 'notice.css', array( 'bismika-base', 'bismika-kapitan' ) );
		wp_enqueue_script( 'bismika-notice', BISMIKA_URI . '/assets/js/notice.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
	if ( bismika_notice_capturing() ) {
		/* A saved page should not carry ads or reader statistics. */
		add_filter( 'bismika_ads_active', '__return_false' );
	}
}, 30 );

/* ---------------------------------------------------------------
   Building the saved pages
   --------------------------------------------------------------- */

/**
 * Render every notice through the site and save it, then write the drop-ins
 * and the ErrorDocument lines.
 *
 * @return array{ok:int,failed:array<string,string>,dropins:array<string,string>,htaccess:string}
 */
function bismika_notice_build() {
	$report = array( 'ok' => 0, 'failed' => array(), 'dropins' => array(), 'htaccess' => '', 'time' => time() );
	if ( ! bismika_opt( 'bismika_notice_on' ) ) {
		bismika_notice_remove();
		$report['htaccess'] = 'off';
		update_option( 'bismika_notice_report', $report, false );
		return $report;
	}

	$dir = bismika_notice_dir();
	if ( ! wp_mkdir_p( $dir ) ) {
		$report['failed']['folder'] = __( 'wp-content is not writable.', 'bismika' );
		update_option( 'bismika_notice_report', $report, false );
		return $report;
	}
	if ( ! file_exists( $dir . '/index.php' ) ) {
		file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}

	$key = wp_generate_password( 32, false );
	update_option( 'bismika_notice_key', $key, false );

	foreach ( bismika_notice_files() as $code => $file ) {
		$code = (string) $code; // PHP turns the numeric keys into integers.
		$url  = add_query_arg( array( 'bismika_notice' => $code, 'bismika_notice_key' => $key ), home_url( '/' ) );
		$resp = wp_remote_get( $url, array( 'timeout' => 20, 'redirection' => 2, 'sslverify' => apply_filters( 'https_local_ssl_verify', false ), /* Loopback, as WordPress's own. */ 'headers' => array( 'Cache-Control' => 'no-cache' ) ) );
		if ( is_wp_error( $resp ) ) {
			$report['failed'][ $code ] = $resp->get_error_message();
			continue;
		}
		$html = (string) wp_remote_retrieve_body( $resp );
		if ( false === strpos( $html, 'bismika-notice__portal' ) ) {
			$report['failed'][ $code ] = sprintf( /* translators: %d: HTTP status */ __( 'The site answered with status %d and no notice.', 'bismika' ), (int) wp_remote_retrieve_response_code( $resp ) );
			continue;
		}
		$html = bismika_notice_clean( $html );
		if ( '500' === $code || 'db' === $code ) {
			/* Kept with the placeholder for the drop-in, which fills in a reference. */
			file_put_contents( $dir . '/' . $code . '.tpl.html', $html ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
		$static = preg_replace( '#<p class="bismika-notice__ref"[^>]*>.*?</p>#s', '', $html );
		$static = str_replace( 'under the reference below', 'in our error log', $static ); // No reference without the drop-in.
		file_put_contents( $dir . '/' . $file[0], $static ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		++$report['ok'];
	}
	delete_option( 'bismika_notice_key' );

	bismika_notice_record_hashes();
	$report['dropins']  = bismika_notice_write_dropins();
	$report['htaccess'] = bismika_notice_write_htaccess();
	update_option( 'bismika_notice_report', $report, false );
	update_option( 'bismika_notice_built', bismika_notice_signature(), false );
	return $report;
}

/**
 * Make a captured page safe to serve on its own: no inline scripts, no
 * third-party scripts, no canonical or structured data. Scripts the theme and
 * WordPress load from this site stay, so the menu and the search overlay work.
 */
function bismika_notice_clean( $html ) {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$html = preg_replace_callback( '#<script\b([^>]*)>(.*?)</script>#is', function ( $m ) use ( $host ) {
		$attrs = $m[1];
		if ( preg_match( '#\bsrc=["\']([^"\']+)#i', $attrs, $src ) ) {
			$h = wp_parse_url( $src[1], PHP_URL_HOST );
			return ( ! $h || $h === $host ) && false === stripos( $src[1], 'adsbygoogle' ) ? $m[0] : '';
		}
		if ( preg_match( '#type=["\'](importmap|application/json)["\']#i', $attrs ) && false === stripos( $attrs, 'ld+json' ) ) {
			return $m[0];
		}
		return '';
	}, $html );
	$html = preg_replace( '#<link[^>]+rel=["\'](canonical|shortlink|alternate|EditURI|https://api\.w\.org/|pingback)["\'][^>]*>\s*#i', '', $html );
	$html = preg_replace( '#<link[^>]+(googlesyndication|googletagmanager|google-analytics)[^>]*>\s*#i', '', $html );
	$html = preg_replace( '#<meta[^>]+(property|name)=["\'](og:|twitter:|article:|description)[^>]*>\s*#i', '', $html );
	$html = str_replace( '<head>', "<head>\n<!-- " . BISMIKA_NOTICE_MARK . ', saved ' . gmdate( 'Y-m-d H:i' ) . " UTC -->", $html );
	return $html;
}

/** Drop-in files and what each serves. */
function bismika_notice_dropins() {
	return array(
		'maintenance.php' => array( '503.html', 503, 600, false ),
		'php-error.php'   => array( '500.tpl.html', 500, 0, true ),
		'db-error.php'    => array( 'db.tpl.html', 503, 300, true ),
	);
}

/** Is this drop-in ours (or absent)? */
function bismika_notice_dropin_is_ours( $path ) {
	if ( ! file_exists( $path ) ) {
		return true;
	}
	$head = (string) file_get_contents( $path, false, null, 0, 400 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return false !== strpos( $head, BISMIKA_NOTICE_MARK );
}

/**
 * The exact PHP a drop-in carries. Deterministic, so the theme can later prove
 * a drop-in is still the one it wrote (bismika_notice_tampered) and vouch for
 * it to WP Perf Shield by hash (bismika_notice_vouchers).
 */
function bismika_notice_dropin_code( $name ) {
	$all = bismika_notice_dropins();
	if ( ! isset( $all[ $name ] ) ) {
		return '';
	}
	$d = $all[ $name ];
	$status = array( 500 => 'Internal Server Error', 503 => 'Service Unavailable' );
	$code   = "<?php\n"
		. '/* ' . BISMIKA_NOTICE_MARK . ": written by the Bismika Allahuma theme (BMK). Switching to another theme removes this file. */\n"
		. "defined( 'ABSPATH' ) || exit;\n"
		. '$bismika_file = __DIR__ . ' . var_export( '/bismika-notices/' . $d[0], true ) . ";\n"
		. ( $d[3] ? "\$bismika_ref = strtoupper( bin2hex( random_bytes( 4 ) ) );\n" : '' )
		. ( 'php-error.php' === $name ? "if ( isset( \$error ) && is_array( \$error ) ) {\n\terror_log( sprintf( '[Bismika notice] ref %s: %s in %s on line %d', \$bismika_ref, isset( \$error['message'] ) ? \$error['message'] : '', isset( \$error['file'] ) ? \$error['file'] : '', isset( \$error['line'] ) ? (int) \$error['line'] : 0 ) );\n}\n" : '' )
		. ( 'db-error.php' === $name ? "error_log( '[Bismika notice] ref ' . \$bismika_ref . ': database connection failed' );\n" : '' )
		. "if ( ! headers_sent() ) {\n"
		. "\theader( ( isset( \$_SERVER['SERVER_PROTOCOL'] ) ? \$_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.1' ) . ' " . $d[1] . ' ' . $status[ $d[1] ] . "', true, " . $d[1] . " );\n"
		. "\theader( 'Content-Type: text/html; charset=utf-8' );\n"
		. "\theader( 'Cache-Control: no-store, max-age=0' );\n"
		. ( $d[2] ? "\theader( 'Retry-After: " . $d[2] . "' );\n" : '' )
		. "}\n"
		. "if ( is_readable( \$bismika_file ) ) {\n"
		. ( $d[3] ? "\techo str_replace( '{{BISMIKA_REF}}', \$bismika_ref, file_get_contents( \$bismika_file ) );\n" : "\treadfile( \$bismika_file );\n" )
		. "} else {\n"
		. "\techo '<!doctype html><meta charset=\"utf-8\"><title>Bismika Allahuma</title><p style=\"font:18px Georgia,serif;margin:4em auto;max-width:34em\">The site is unavailable for a moment. Please try again shortly.</p>';\n"
		. "}\n";
	return $code;
}

/** Write the three drop-ins, skipping any that belong to someone else. */
function bismika_notice_write_dropins() {
	$out = array();
	foreach ( array_keys( bismika_notice_dropins() ) as $name ) {
		$path = trailingslashit( WP_CONTENT_DIR ) . $name;
		if ( ! bismika_notice_dropin_is_ours( $path ) ) {
			$out[ $name ] = 'foreign';
			continue;
		}
		$out[ $name ] = false !== file_put_contents( $path, bismika_notice_dropin_code( $name ) ) ? 'written' : 'failed'; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $out;
}

/** sha256 of every saved page, recorded at build time. */
function bismika_notice_record_hashes() {
	$dir    = bismika_notice_dir();
	$hashes = array();
	foreach ( (array) glob( $dir . '/*.html' ) as $f ) {
		$hashes[ basename( $f ) ] = hash_file( 'sha256', $f );
	}
	update_option( 'bismika_notice_hashes', $hashes, false );
	return $hashes;
}

/**
 * Notice files that are no longer what the theme wrote: a drop-in carrying
 * our marker with different code, or a saved page whose hash moved.
 *
 * @return array<string,string> absolute path => reason
 */
function bismika_notice_tampered() {
	$out = array();
	if ( ! bismika_opt( 'bismika_notice_on' ) || ! get_option( 'bismika_notice_built' ) ) {
		return $out;
	}
	foreach ( array_keys( bismika_notice_dropins() ) as $name ) {
		$path = trailingslashit( WP_CONTENT_DIR ) . $name;
		if ( file_exists( $path ) && bismika_notice_dropin_is_ours( $path ) && (string) file_get_contents( $path ) !== bismika_notice_dropin_code( $name ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			$out[ $path ] = __( 'Notice drop-in carries the theme marker but its code has been changed', 'bismika' );
		}
	}
	$dir = bismika_notice_dir();
	foreach ( (array) get_option( 'bismika_notice_hashes', array() ) as $file => $hash ) {
		$path = $dir . '/' . basename( $file );
		if ( file_exists( $path ) && ! hash_equals( (string) $hash, (string) hash_file( 'sha256', $path ) ) ) {
			$out[ $path ] = __( 'Saved notice page changed after the theme built it; rebuild the notice pages', 'bismika' );
		}
	}
	foreach ( (array) glob( $dir . '/*' ) as $f ) {
		if ( 'index.php' !== basename( $f ) && ! preg_match( '/\.html$/', $f ) ) {
			$out[ $f ] = __( 'Unexpected file in the notice folder', 'bismika' );
		}
	}
	return $out;
}

/**
 * What WP Perf Shield needs to accept the drop-ins as this theme's: the hash of
 * each drop-in's code and of the page it reads. Only drop-ins that are present,
 * ours and unchanged are vouched for.
 *
 * @return array<string,array{sha256:string,source:string,reads:array<string,string>}>
 */
function bismika_notice_vouchers() {
	$out = array();
	if ( ! bismika_opt( 'bismika_notice_on' ) ) {
		return $out;
	}
	$hashes = (array) get_option( 'bismika_notice_hashes', array() );
	$dir    = bismika_notice_dir();
	foreach ( bismika_notice_dropins() as $name => $d ) {
		$path = trailingslashit( WP_CONTENT_DIR ) . $name;
		$code = bismika_notice_dropin_code( $name );
		if ( ! file_exists( $path ) || ! bismika_notice_dropin_is_ours( $path ) || ! isset( $hashes[ $d[0] ] ) ) {
			continue;
		}
		$out[ $name ] = array(
			'sha256' => hash( 'sha256', $code ),
			'source' => 'BMK theme',
			'reads'  => array( $dir . '/' . $d[0] => (string) $hashes[ $d[0] ] ),
		);
	}
	return $out;
}
add_filter( 'wps_vouched_drop_ins', function ( $list ) {
	return array_merge( is_array( $list ) ? $list : array(), bismika_notice_vouchers() );
} );

/** Add or remove the ErrorDocument block in .htaccess. */
function bismika_notice_write_htaccess( $remove = false ) {
	if ( ! function_exists( 'insert_with_markers' ) ) {
		require_once ABSPATH . 'wp-admin/includes/misc.php';
	}
	if ( ! function_exists( 'get_home_path' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}
	$file = get_home_path() . '.htaccess';
	if ( ! file_exists( $file ) || ! wp_is_writable( $file ) ) {
		return 'unavailable';
	}
	$lines = array();
	if ( ! $remove && bismika_opt( 'bismika_notice_htaccess' ) ) {
		$base = wp_parse_url( content_url( 'bismika-notices/' ), PHP_URL_PATH );
		foreach ( array( '400', '401', '403', '404', '500', '502', '503' ) as $code ) {
			$lines[] = 'ErrorDocument ' . $code . ' ' . $base . bismika_notice_files()[ $code ][0];
		}
	}
	return insert_with_markers( $file, 'Bismika notice pages', $lines ) ? ( $lines ? 'written' : 'removed' ) : 'failed';
}

/** Remove the drop-ins, the ErrorDocument lines and the saved pages. */
function bismika_notice_remove() {
	foreach ( array_keys( bismika_notice_dropins() ) as $name ) {
		$path = trailingslashit( WP_CONTENT_DIR ) . $name;
		if ( file_exists( $path ) && bismika_notice_dropin_is_ours( $path ) ) {
			wp_delete_file( $path );
		}
	}
	bismika_notice_write_htaccess( true );
	$dir = bismika_notice_dir();
	if ( is_dir( $dir ) ) {
		foreach ( (array) glob( $dir . '/*' ) as $f ) {
			wp_delete_file( $f );
		}
		@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions
	}
	delete_option( 'bismika_notice_built' );
	delete_option( 'bismika_notice_hashes' );
}

/** What the saved pages depend on: theme version, colours, wording, menus. */
function bismika_notice_signature() {
	$keys = array( 'bismika_color_scheme', 'bismika_color_primary', 'bismika_color_dark', 'bismika_color_light_bg', 'bismika_color_text', 'bismika_color_donate', 'bismika_support_url', 'bismika_seasonal_icon', 'bismika_footer_description', 'bismika_copyright', 'bismika_contact_url', 'bismika_social_telegram', 'bismika_social_youtube', 'bismika_social_whatsapp', 'bismika_notice_on', 'bismika_notice_htaccess', 'bismika_maint_title', 'bismika_maint_text', 'bismika_maint_when', 'bismika_notice_404_title', 'bismika_notice_404_text', 'bismika_notice_500_title', 'bismika_notice_500_text', 'bismika_notice_db_title', 'bismika_notice_db_text' );
	$vals = array( BISMIKA_VERSION, get_bloginfo( 'name' ), get_bloginfo( 'description' ), get_option( 'bismika_nav_refs' ) );
	foreach ( $keys as $k ) {
		$vals[] = bismika_opt( $k );
	}
	return md5( wp_json_encode( $vals ) );
}

/** Ask for a rebuild in the background, once. */
function bismika_notice_schedule() {
	if ( ! wp_next_scheduled( 'bismika_notice_build' ) ) {
		wp_schedule_single_event( time() + 5, 'bismika_notice_build' );
	}
}
add_action( 'bismika_notice_build', 'bismika_notice_build' );

add_action( 'after_switch_theme', 'bismika_notice_schedule' );
add_action( 'bismika_options_saved', 'bismika_notice_schedule' );
add_action( 'wp_update_nav_menu', 'bismika_notice_schedule' );
add_action( 'admin_init', function () {
	if ( current_user_can( 'manage_options' ) && ! wp_doing_ajax() && get_option( 'bismika_notice_built' ) !== bismika_notice_signature() ) {
		bismika_notice_schedule();
	}
} );
add_action( 'switch_theme', 'bismika_notice_remove' );

/* Rebuild now, from the Notice Pages tab. */
add_action( 'admin_post_bismika_notice_rebuild', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'bismika_notice_rebuild' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'bismika' ) );
	}
	bismika_notice_build();
	wp_safe_redirect( add_query_arg( array( 'page' => 'bismika-theme-options', 'tab' => 'notices' ), admin_url( 'themes.php' ) ) );
	exit;
} );

/* Status panel at the top of the Notice Pages tab. */
add_action( 'bismika_options_tab_top', function ( $tab ) {
	if ( 'notices' !== $tab ) {
		return;
	}
	$r     = (array) get_option( 'bismika_notice_report', array() );
	$base  = content_url( 'bismika-notices/' );
	$names = array( '404' => '404', '400' => '400', '401' => '401', '403' => '403', '500' => '500', '502' => '502', '503' => __( '503 maintenance', 'bismika' ), 'db' => __( '503 database', 'bismika' ) );
	$type  = empty( $r ) ? 'warning' : ( empty( $r['failed'] ) ? 'success' : 'warning' );
	echo '<div class="ba-status ba-status--' . esc_attr( $type ) . '"><p>';
	if ( empty( $r ) ) {
		esc_html_e( 'The notice pages have not been saved yet. They are built a few seconds after this screen loads, or now with the button below.', 'bismika' );
	} else {
		/* translators: 1: pages saved, 2: date */
		printf( esc_html__( '%1$d of 8 pages saved, %2$s.', 'bismika' ), (int) $r['ok'], esc_html( wp_date( 'j F Y, H:i', (int) $r['time'] ) ) );
		foreach ( (array) $r['failed'] as $code => $why ) {
			echo '<br>' . esc_html( $code . ': ' . $why );
		}
		foreach ( (array) $r['dropins'] as $name => $state ) {
			if ( 'foreign' === $state ) {
				/* translators: %s: file name */
				echo '<br>' . esc_html( sprintf( __( 'wp-content/%s belongs to another plugin and was left alone.', 'bismika' ), $name ) );
			}
		}
		if ( 'unavailable' === $r['htaccess'] ) {
			echo '<br>' . esc_html__( '.htaccess is missing or read-only, so the server keeps its own pages for 400, 401, 403, 500, 502 and 503.', 'bismika' );
		}
	}
	echo '</p></div>';
	echo '<div class="ba-card-link"><div><strong>' . esc_html__( 'Preview', 'bismika' ) . '</strong><p>';
	$links = array();
	foreach ( $names as $code => $label ) {
		$links[] = '404' === $code
			? '<a href="' . esc_url( home_url( '/bismika-page-that-does-not-exist/' ) ) . '" target="_blank">' . esc_html( $label ) . '</a>'
			: ( file_exists( bismika_notice_dir() . '/' . bismika_notice_files()[ $code ][0] ) ? '<a href="' . esc_url( $base . bismika_notice_files()[ $code ][0] ) . '" target="_blank">' . esc_html( $label ) . '</a>' : esc_html( $label ) );
	}
	echo implode( ' · ', $links ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</p></div><a class="ba-btn-ghost" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bismika_notice_rebuild' ), 'bismika_notice_rebuild' ) ) . '">' . esc_html__( 'Rebuild now', 'bismika' ) . '</a></div>';
} );

/* ---------------------------------------------------------------
   Site Health: faults seen in this site's own error logs
   --------------------------------------------------------------- */

add_filter( 'site_status_tests', function ( $tests ) {
	$tests['direct']['bismika_session_gc'] = array( 'label' => __( 'PHP session clean-up setting', 'bismika' ), 'test' => 'bismika_health_session_gc' );
	$tests['direct']['bismika_memory']     = array( 'label' => __( 'PHP memory for WordPress', 'bismika' ), 'test' => 'bismika_health_memory' );
	$tests['direct']['bismika_notices']    = array( 'label' => __( 'Branded error and maintenance pages', 'bismika' ), 'test' => 'bismika_health_notices' );
	return $tests;
} );

/** session.gc_divisor = 0 writes a warning on every PHP start. */
function bismika_health_session_gc() {
	$div = (int) ini_get( 'session.gc_divisor' );
	$ok  = $div > 0;
	return array(
		'label'       => $ok ? __( 'The PHP session clean-up setting is valid', 'bismika' ) : __( 'session.gc_divisor is 0, so PHP logs a warning every time it starts', 'bismika' ),
		'status'      => $ok ? 'good' : 'recommended',
		'badge'       => array( 'label' => __( 'Performance', 'bismika' ), 'color' => 'blue' ),
		'description' => '<p>' . ( $ok ? esc_html__( 'session.gc_divisor is above zero.', 'bismika' ) : esc_html__( 'Each start of PHP adds "session.gc_divisor must be greater than 0" to error_log, and old session files are never cleared. In cPanel, open MultiPHP INI Editor and set session.gc_probability = 1 and session.gc_divisor = 1000. If the warning persists, the cron job runs a different PHP binary: ask the host to correct its php.ini.', 'bismika' ) ) . '</p>',
		'test'        => 'bismika_session_gc',
	);
}

/** The live error log recorded fatal errors at a 128 MB limit. */
function bismika_health_memory() {
	$limit = wp_convert_hr_to_bytes( (string) ini_get( 'memory_limit' ) );
	$ok    = -1 === $limit || $limit >= 256 * MB_IN_BYTES;
	return array(
		'label'       => $ok ? __( 'PHP has enough memory', 'bismika' ) : __( 'PHP memory is below 256 MB', 'bismika' ),
		'status'      => $ok ? 'good' : 'recommended',
		'badge'       => array( 'label' => __( 'Performance', 'bismika' ), 'color' => 'blue' ),
		'description' => '<p>' . esc_html( sprintf( /* translators: %s: memory limit */ __( 'memory_limit is %s. This site has run out of memory at 128 MB while building pages, which visitors see as a server error. Set memory_limit = 256M in MultiPHP INI Editor and define WP_MEMORY_LIMIT as 256M in wp-config.php.', 'bismika' ), (string) ini_get( 'memory_limit' ) ) ) . '</p>',
		'test'        => 'bismika_memory',
	);
}

function bismika_health_notices() {
	$r  = (array) get_option( 'bismika_notice_report', array() );
	$ok = ! empty( $r['ok'] ) && empty( $r['failed'] );
	return array(
		'label'       => $ok ? __( 'Branded error and maintenance pages are in place', 'bismika' ) : __( 'Branded error and maintenance pages are not fully in place', 'bismika' ),
		'status'      => $ok ? 'good' : 'recommended',
		'badge'       => array( 'label' => __( 'Bismika Allahuma', 'bismika' ), 'color' => 'blue' ),
		'description' => '<p>' . esc_html__( 'Appearance, Theme Options, Notice Pages shows each page and what failed.', 'bismika' ) . '</p>',
		'test'        => 'bismika_notices',
	);
}
