<?php
/**
 * Site Setup progress screen (3.0.192).
 *
 * While a setup version is pending, an administrator's first admin page is
 * replaced by a small screen that says the theme is updating, starts the run
 * over admin-ajax, polls its state and then opens the Site Setup report.
 *
 * Fallbacks (3.0.193), for a slow, broken or hung connection:
 * - the run request ignores a dropped connection and finishes on the server;
 * - a WP-Cron event, queued when the screen first shows, runs the setup on the
 *   next page view if no browser request ever reached the server;
 * - the ten-minute lock expires if a run dies, and the screen starts it again
 *   (three tries) when it sees the setup pending and nothing running;
 * - "Finish in the background" lets the administrator into the Dashboard for
 *   30 minutes while cron completes it; a notice links back to the screen.
 *
 * @package Bismika
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
	if ( wp_doing_ajax() || wp_doing_cron() || ! current_user_can( 'manage_options' ) || ! bismika_setup_pending() ) {
		return;
	}
	if ( isset( $_POST['bismika_setup_action'] ) || 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
		return; // never interrupt a form that is being saved
	}
	$uid = get_current_user_id();
	if ( isset( $_GET['bismika_setup_later'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_GET['bismika_setup_later'] ) ), 'bismika_setup_later' ) ) {
		set_transient( 'bismika_setup_later_' . $uid, 1, 30 * MINUTE_IN_SECONDS );
		bismika_setup_queue_cron( 5 );
		wp_safe_redirect( remove_query_arg( 'bismika_setup_later' ) );
		exit;
	}
	if ( isset( $_GET['bismika_setup_now'] ) ) {
		delete_transient( 'bismika_setup_later_' . $uid );
	} elseif ( get_transient( 'bismika_setup_later_' . $uid ) ) {
		return; // the administrator chose to carry on; cron finishes the run
	}
	bismika_setup_queue_cron( 90 );
	bismika_setup_progress_screen();
	exit;
}, 20 );

/** Queue the background run once; it does nothing if the screen's run got there first. */
function bismika_setup_queue_cron( $delay ) {
	if ( ! wp_next_scheduled( 'bismika_setup_cron_run' ) ) {
		wp_schedule_single_event( time() + (int) $delay, 'bismika_setup_cron_run' );
	}
}
add_action( 'bismika_setup_cron_run', function () {
	if ( bismika_setup_pending() && ! bismika_setup_running() ) {
		bismika_setup_maybe_run();
	}
	if ( bismika_setup_pending() ) {
		bismika_setup_queue_cron( 120 ); // still pending (another run held the lock): look again
	}
} );

/** While the administrator works in the background, say so, with a way back. */
add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) || ! bismika_setup_pending() || ! get_transient( 'bismika_setup_later_' . get_current_user_id() ) ) {
		return;
	}
	echo '<div class="notice notice-info"><p>' . esc_html( sprintf( /* translators: %s: setup version */ __( 'Site Setup %s is finishing in the background.', 'bismika' ), BISMIKA_SETUP_VERSION ) ) . ' <a href="' . esc_url( add_query_arg( 'bismika_setup_now', 1, admin_url() ) ) . '">' . esc_html__( 'Watch its progress', 'bismika' ) . '</a></p></div>';
} );

/** Start the run (the request may take minutes; the screen polls meanwhile). */
add_action( 'wp_ajax_bismika_setup_run', function () {
	check_ajax_referer( 'bismika_setup_progress', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( null, 403 );
	}
	bismika_setup_maybe_run();
	wp_send_json_success( bismika_setup_status() );
} );

/** Report where the run stands. */
add_action( 'wp_ajax_bismika_setup_status', function () {
	check_ajax_referer( 'bismika_setup_progress', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( null, 403 );
	}
	wp_send_json_success( bismika_setup_status() );
} );

function bismika_setup_status() {
	$report = (array) get_option( Bismika_Setup::REPORT, array() );
	return array(
		'pending' => bismika_setup_pending(),
		'running' => bismika_setup_running(),
		'version' => BISMIKA_SETUP_VERSION,
		'changes' => isset( $report['rows'] ) ? count( (array) $report['rows'] ) : 0,
		'report'  => admin_url( 'themes.php?page=bismika-site-setup' ),
		'progress' => (array) get_option( 'bismika_setup_progress', array() ),
	);
}

function bismika_setup_progress_screen() {
	$css = BISMIKA_URI . '/assets/css/site-setup-progress.css';
	$js  = BISMIKA_URI . '/assets/js/site-setup-progress.js';
	$cfg = array(
		'ajax'  => admin_url( 'admin-ajax.php' ),
		'nonce' => wp_create_nonce( 'bismika_setup_progress' ),
		'version' => BISMIKA_SETUP_VERSION,
		'next'  => esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ?? admin_url() ) ),
		'steps' => array_map( 'bismika_setup_step_label', Bismika_Setup::STEPS ),
		'text'  => array(
			'step'    => __( 'Step %1$d of %2$d', 'bismika' ),
			'left'    => __( 'About %s left', 'bismika' ),
			'start'   => __( 'Starting', 'bismika' ),
			'complete' => __( 'Complete', 'bismika' ),
			'updated' => __( 'The site is up to date', 'bismika' ),
			'running' => __( 'This can take a few minutes. It finishes on the server even if this page is closed.', 'bismika' ),
			'waiting' => __( 'An update is already running in another window. Waiting for it to finish.', 'bismika' ),
			'done'    => __( 'Site Setup has finished.', 'bismika' ),
			'changes' => __( '%d changes recorded.', 'bismika' ),
			'failed'  => __( 'The update did not report back. It is still finishing on the server; this page keeps checking.', 'bismika' ),
			'offline' => __( 'Your connection dropped. The update carries on on the server; this page will check again when you are back online.', 'bismika' ),
			'retry'   => __( 'The last run stopped before it finished. Starting it again.', 'bismika' ),
		),
	);
	nocache_headers();
	header( 'Content-Type: text/html; charset=utf-8' );
	?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?php esc_html_e( 'Updating Bismika Allahuma', 'bismika' ); ?></title>
<link rel="icon" href="<?php echo esc_url( BISMIKA_URI . '/assets/images/logo-512.png' ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( $css . '?ver=' . BISMIKA_VERSION ); ?>">
<style><?php echo bismika_setup_progress_vars(); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped URLs and hex colours ?></style>
</head>
<body class="bsp">
<main class="bsp-card" role="status" aria-live="polite">
	<header class="bsp-mast">
		<img class="bsp-logo" src="<?php echo esc_url( BISMIKA_LOGO_URL ); ?>" alt="" width="132" height="132">
		<p class="bsp-name">Bismika Allahuma</p>
		<p class="bsp-tag"><?php esc_html_e( 'Muslim Responses to Anti‑Islam Polemics', 'bismika' ); ?></p>
	</header>
	<div class="bsp-body">
		<p class="bsp-meta"><?php echo esc_html( sprintf( /* translators: 1: theme version, 2: setup version */ __( 'Theme %1$s · Site Setup %2$s', 'bismika' ), BISMIKA_VERSION, BISMIKA_SETUP_VERSION ) ); ?></p>
		<h1 class="bsp-title" id="bsp-title"><?php esc_html_e( 'Updating the site', 'bismika' ); ?></h1>
		<div class="bsp-dial">
			<p class="bsp-pct" id="bsp-pct" aria-hidden="true">0<span>%</span></p>
			<div class="bsp-now">
				<p class="bsp-count" id="bsp-count"><?php echo esc_html( $cfg['text']['start'] ); ?></p>
				<p class="bsp-step" id="bsp-step">&nbsp;</p>
			</div>
		</div>
		<div class="bsp-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="bsp-bar"><span id="bsp-fill"></span></div>
		<ol class="bsp-grid" id="bsp-grid" aria-hidden="true"><?php foreach ( $cfg['steps'] as $label ) { echo '<li title="' . esc_attr( $label ) . '"></li>'; } ?></ol>
		<div class="bsp-foot">
			<span id="bsp-time">0:00</span>
			<span id="bsp-left"></span>
		</div>
		<p class="bsp-msg" id="bsp-msg"><?php echo esc_html( $cfg['text']['running'] ); ?></p>
		<p class="bsp-actions" id="bsp-actions" hidden>
			<a class="bsp-btn" id="bsp-report" href="<?php echo esc_url( admin_url( 'themes.php?page=bismika-site-setup' ) ); ?>"><?php esc_html_e( 'See what changed', 'bismika' ); ?></a>
			<a class="bsp-link" id="bsp-next" href="<?php echo esc_url( $cfg['next'] ); ?>"><?php esc_html_e( 'Continue to the Dashboard', 'bismika' ); ?></a>
		</p>
		<p class="bsp-later" id="bsp-later"><a href="<?php echo esc_url( add_query_arg( 'bismika_setup_later', wp_create_nonce( 'bismika_setup_later' ) ) ); ?>"><?php esc_html_e( 'Finish in the background', 'bismika' ); ?></a></p>
		<noscript><p class="bsp-msg"><?php esc_html_e( 'Turn on JavaScript to run the update, or use Appearance, Site Setup, Run again.', 'bismika' ); ?></p></noscript>
	</div>
</main>
<script>window.bismikaSetupProgress = <?php echo wp_json_encode( $cfg ); ?>;</script>
<script src="<?php echo esc_url( $js . '?ver=' . BISMIKA_VERSION ); ?>"></script>
</body>
</html>
	<?php
}

/** The active colour scheme, the logo, the band and the fonts, as on the sign-in screen (inc/login.php). */
function bismika_setup_progress_vars() {
	$c = function_exists( 'bismika_colours' ) ? bismika_colours() : array( 'accent' => '#4267b2', 'dark' => '#15274c', 'light' => '#f0f3f9', 'text' => '#333333' );
	$f = BISMIKA_URI . '/assets/fonts';
	$css = '@font-face{font-family:"Bell MT";src:url(' . esc_url( $f . '/bell-mt-grassetto.woff' ) . ') format("woff");font-weight:700;font-display:swap}'
		. '@font-face{font-family:"Bell MT";src:url(' . esc_url( $f . '/bell-mt.woff' ) . ') format("woff");font-weight:400;font-display:swap}';
	foreach ( array( 400 => 'regular', 600 => 'semibold' ) as $w => $file ) {
		$css .= '@font-face{font-family:Montserrat;src:url(' . esc_url( $f . '/montserrat-' . $file . '.woff2' ) . ') format("woff2");font-weight:' . $w . ';font-display:swap}';
	}
	foreach ( array( 'accent', 'dark', 'light', 'text' ) as $k ) {
		$c[ $k ] = sanitize_hex_color( $c[ $k ] ?? '' ) ?: '#4267b2';
	}
	return $css . ':root{--bsp-accent:' . $c['accent'] . ';--bsp-deep:' . $c['dark'] . ';--bsp-light:' . $c['light'] . ';--bsp-text:' . $c['text'] . ';--bsp-bg:url(' . esc_url( BISMIKA_URI . '/assets/images/bg-site.avif' ) . ')}';
}

/** A step's name as a reader sees it: "article_fixes" becomes "Article fixes". */
function bismika_setup_step_label( $step ) {
	$map = array( 'seo_titles' => 'SEO titles', 'article_categories' => 'Article categories', 'faq_blocks' => 'FAQ blocks', 'series_faqs' => 'Series FAQs', 'bible_esv' => 'Bible (ESV)', 'html_sitemap' => 'HTML sitemap', 'title_case' => 'Titles as written', 'yoast' => 'Yoast clean-up', 'god_honorifics' => 'Honorifics for God', 'faq_new' => 'FAQ added', 'faq_last' => 'FAQ after the Conclusion', 'keyword_density' => 'Keyword share' );
	return $map[ $step ] ?? ucfirst( str_replace( '_', ' ', $step ) );
}
