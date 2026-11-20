<?php
/**
 * inc/citations/screen.php: Appearance, Citation Statistics.
 *
 * Totals for views, copies and exports, the most used styles and export
 * formats, the most cited articles, and a button that clears the record.
 * Settings for the statistics sit in Theme Options, Citations.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_theme_page( __( 'Citation Statistics', 'bismika' ), __( 'Citation Statistics', 'bismika' ), 'manage_options', 'bismika-citation-stats', 'bismika_cite_stats_screen' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'appearance_page_bismika-citation-stats' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'bismika-admin-options', BISMIKA_URI . '/assets/css/admin-options.css', array(), BISMIKA_VERSION );
	$c = bismika_colours();
	wp_add_inline_style( 'bismika-admin-options', sprintf( '.ba-options-wrap{--ba-deep:%1$s;--ba-accent:%2$s;--ba-light:%3$s;--ba-text:%4$s}', $c['dark'], $c['accent'], $c['light'], $c['text'] ) );
} );

/**
 * Aggregate figures, cached for five minutes.
 *
 * @return array|null Null when the table does not exist.
 */
function bismika_cite_stats_data() {
	global $wpdb;
	$tbl = preg_replace( '/[^A-Za-z0-9_]/', '', $wpdb->prefix . 'bismika_cite_analytics' );
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $tbl ) ) !== $tbl ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return null;
	}
	$cached = wp_cache_get( 'bismika_cite_analytics_stats', 'bismika' );
	if ( false !== $cached ) {
		return $cached;
	}
	// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery -- identifier constrained above; admin-only aggregate reads.
	$data = array(
		'views'   => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM `{$tbl}` WHERE action_type = %s", 'view' ) ),
		'copies'  => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM `{$tbl}` WHERE action_type = %s", 'copy' ) ),
		'exports' => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM `{$tbl}` WHERE action_type = %s", 'export' ) ),
		'styles'  => $wpdb->get_results( $wpdb->prepare( "SELECT citation_style AS label, COUNT(*) AS n FROM `{$tbl}` WHERE action_type IN (%s, %s) GROUP BY citation_style ORDER BY n DESC LIMIT 10", 'view', 'copy' ) ),
		'files'   => $wpdb->get_results( $wpdb->prepare( "SELECT citation_style AS label, COUNT(*) AS n FROM `{$tbl}` WHERE action_type = %s GROUP BY citation_style ORDER BY n DESC", 'export' ) ),
		'posts'   => $wpdb->get_results( $wpdb->prepare( "SELECT post_id, COUNT(*) AS n FROM `{$tbl}` WHERE action_type IN (%s, %s) GROUP BY post_id ORDER BY n DESC LIMIT 10", 'view', 'copy' ) ),
	);
	// phpcs:enable
	wp_cache_set( 'bismika_cite_analytics_stats', $data, 'bismika', 5 * MINUTE_IN_SECONDS );
	return $data;
}

/** A ranked list with proportional bars. */
function bismika_cite_stats_list( $rows, $label_cb ) {
	if ( ! $rows ) {
		echo '<p class="ba-field-hint">' . esc_html__( 'Nothing recorded yet.', 'bismika' ) . '</p>';
		return;
	}
	$max = max( 1, (int) $rows[0]->n );
	echo '<ol class="ba-rank">';
	foreach ( $rows as $row ) {
		printf(
			'<li><span class="ba-rank__label">%1$s</span><span class="ba-rank__bar"><span style="width:%2$d%%"></span></span><span class="ba-rank__n">%3$s</span></li>',
			wp_kses_post( call_user_func( $label_cb, $row ) ),
			(int) round( 100 * (int) $row->n / $max ),
			esc_html( number_format_i18n( (int) $row->n ) )
		);
	}
	echo '</ol>';
}

function bismika_cite_stats_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$on    = (bool) bismika_opt( 'bismika_cite_stats' );
	$data  = bismika_cite_stats_data();
	$meta  = bismika_cite_get_format_metadata();
	$files = bismika_cite_export_labels();
	?>
	<div class="wrap ba-options-wrap">
		<div class="ba-options-header">
			<div class="ba-options-brand">
				<img src="<?php echo esc_url( BISMIKA_LOGO_URL ); ?>" alt="" width="40" height="40">
				<div><h1><?php esc_html_e( 'Citation Statistics', 'bismika' ); ?></h1><p><?php esc_html_e( 'How readers use the citation boxes: views, copies and exports.', 'bismika' ); ?></p></div>
			</div>
			<span class="ba-options-version">v<?php echo esc_html( BISMIKA_VERSION ); ?></span>
		</div>
		<hr class="wp-header-end">
		<div class="ba-options-body ba-setup">
			<?php if ( isset( $_GET['bismika_cite_purged'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="ba-status ba-status--ok"><p><?php esc_html_e( 'The statistics record is now empty.', 'bismika' ); ?></p></div>
			<?php endif; ?>
			<?php if ( ! $on ) : ?>
				<div class="ba-card-link"><div><strong><?php esc_html_e( 'Statistics are off', 'bismika' ); ?></strong><p><?php esc_html_e( 'Nothing new is recorded until you switch them on. Figures already recorded stay below.', 'bismika' ); ?></p></div><a class="ba-btn-ghost" href="<?php echo esc_url( admin_url( 'themes.php?page=bismika-theme-options&tab=citations' ) ); ?>"><?php esc_html_e( 'Citation settings', 'bismika' ); ?></a></div>
			<?php endif; ?>
			<?php if ( null === $data ) : ?>
				<div class="ba-status ba-status--info"><p><?php esc_html_e( 'The statistics table is created the next time an administrator opens the Dashboard.', 'bismika' ); ?></p></div>
			<?php else : ?>
				<div class="ba-tiles">
					<div class="ba-tile"><strong><?php echo esc_html( number_format_i18n( $data['views'] ) ); ?></strong><span><?php esc_html_e( 'Box views', 'bismika' ); ?></span></div>
					<div class="ba-tile"><strong><?php echo esc_html( number_format_i18n( $data['copies'] ) ); ?></strong><span><?php esc_html_e( 'Copies', 'bismika' ); ?></span></div>
					<div class="ba-tile"><strong><?php echo esc_html( number_format_i18n( $data['exports'] ) ); ?></strong><span><?php esc_html_e( 'Exports', 'bismika' ); ?></span></div>
				</div>
				<div class="ba-grid ba-grid--stats">
					<fieldset class="ba-group">
						<legend class="ba-section-title"><?php esc_html_e( 'Most used styles', 'bismika' ); ?></legend>
						<?php bismika_cite_stats_list( $data['styles'], static function ( $row ) use ( $meta ) {
							return esc_html( isset( $meta[ $row->label ] ) ? $meta[ $row->label ]['name'] : strtoupper( $row->label ) );
						} ); ?>
					</fieldset>
					<fieldset class="ba-group">
						<legend class="ba-section-title"><?php esc_html_e( 'Export files', 'bismika' ); ?></legend>
						<?php bismika_cite_stats_list( $data['files'], static function ( $row ) use ( $files ) {
							return esc_html( $files[ $row->label ] ?? $row->label );
						} ); ?>
					</fieldset>
				</div>
				<fieldset class="ba-group">
					<legend class="ba-section-title"><?php esc_html_e( 'Most cited articles', 'bismika' ); ?></legend>
					<?php bismika_cite_stats_list( $data['posts'], static function ( $row ) {
						$title = get_the_title( (int) $row->post_id );
						$link  = get_permalink( (int) $row->post_id );
						return $link ? '<a href="' . esc_url( $link ) . '">' . esc_html( $title ? $title : '#' . $row->post_id ) . '</a>' : esc_html( '#' . $row->post_id );
					} ); ?>
				</fieldset>
				<form method="post" class="ba-setup__actions">
					<?php wp_nonce_field( 'bismika_cite_purge_analytics_action', 'bismika_cite_purge_nonce' ); ?>
					<input type="hidden" name="bismika_cite_purge_analytics" value="1">
					<button type="submit" class="ba-btn-danger" onclick="return confirm('<?php echo esc_js( __( 'Clear every recorded view, copy and export? This cannot be undone.', 'bismika' ) ); ?>');"><?php esc_html_e( 'Clear statistics', 'bismika' ); ?></button>
				</form>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
