<?php
/**
 * inc/citations/settings.php: citation style list, export formats and the
 * settings array the citation code reads. Loaded on every request, because
 * Theme Options lists these choices even while the citation features wait
 * for Site Setup to take over from an older add-on.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'BISMIKA_CITE_DB_VERSION' ) ) {
	define( 'BISMIKA_CITE_DB_VERSION', '1.1' );
}

/** Every style key, in display order. */
function bismika_cite_style_keys() {
	return array( 'apa', 'mla', 'ieee', 'harvard', 'chicago', 'vancouver', 'ama', 'asa', 'turabian', 'wikipedia', 'acs', 'aip', 'nlm', 'aaa', 'apsa', 'oscola', 'nature', 'acm', 'bluebook', 'iso690' );
}

/** Export formats: key => label. */
function bismika_cite_export_labels() {
	return array(
		'bibtex'      => 'BibTeX',
		'ris'         => 'RIS',
		'endnote'     => 'EndNote',
		'csl-json'    => 'CSL-JSON',
		'cff'         => 'CFF',
		'dublin-core' => 'Dublin Core',
	);
}

/**
 * Citation settings in the shape the citation code reads ('yes' or 'no'
 * for switches), built from the Theme Options values.
 *
 * @return array
 */
function bismika_cite_settings() {
	$yn = static function ( $key ) {
		return bismika_opt( $key ) ? 'yes' : 'no';
	};
	$formats = array_values( array_intersect( bismika_cite_style_keys(), (array) bismika_opt( 'bismika_cite_formats' ) ) );
	$exports = array_values( array_intersect( array_keys( bismika_cite_export_labels() ), (array) bismika_opt( 'bismika_cite_exports' ) ) );
	return apply_filters( 'bismika_cite_settings', array(
		'auto_display'                  => $yn( 'bismika_cite_auto' ),
		'display_position'              => (string) bismika_opt( 'bismika_cite_position' ),
		'show_toggle'                   => $yn( 'bismika_cite_toggle' ),
		'enable_analytics'              => $yn( 'bismika_cite_stats' ),
		'require_consent_for_analytics' => $yn( 'bismika_cite_consent' ),
		'analytics_cooldown_mode'       => (string) bismika_opt( 'bismika_cite_cooldown' ),
		'analytics_retention_days'      => (string) bismika_opt( 'bismika_cite_retention' ),
		'post_types'                    => (array) bismika_opt( 'bismika_cite_post_types' ),
		'excluded_posts'                => (string) bismika_opt( 'bismika_cite_excluded' ),
		'show_google_scholar'           => $yn( 'bismika_cite_scholar' ),
		'show_jsonld'                   => $yn( 'bismika_cite_jsonld' ),
		'show_og_academic'              => $yn( 'bismika_cite_og' ),
		'et_al_threshold'               => (string) bismika_opt( 'bismika_cite_et_al' ),
		'format_display_mode'           => (string) bismika_opt( 'bismika_cite_switcher' ),
		'box_style'                     => (string) bismika_opt( 'bismika_cite_box_style' ),
		'sharp_corners'                 => $yn( 'bismika_cite_sharp' ),
		'color_scheme'                  => (string) bismika_opt( 'bismika_cite_scheme' ),
		'enabled_export_formats'        => $exports ? $exports : array( 'bibtex' ),
		'enabled_formats'               => $formats ? $formats : array( 'apa' ),
	) );
}

/**
 * Create the citation statistics table, or add what an older copy lacks.
 *
 * @param string $table Full table name; the theme's own table by default.
 */
function bismika_cite_create_analytics_table( $table = '' ) {
	global $wpdb;
	$table = preg_replace( '/[^A-Za-z0-9_]/', '', $table ? $table : $wpdb->prefix . 'bismika_cite_analytics' );
	$sql   = "CREATE TABLE `{$table}` (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		post_id bigint(20) NOT NULL,
		citation_style varchar(50) NOT NULL,
		action_type varchar(20) NOT NULL,
		timestamp datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
		PRIMARY KEY  (id),
		KEY post_id (post_id),
		KEY citation_style (citation_style),
		KEY action_type (action_type)
	) " . $wpdb->get_charset_collate() . ';';
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );
}
