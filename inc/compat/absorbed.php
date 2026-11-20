<?php
/**
 * inc/compat/absorbed.php: detection of the separate add-ons whose work
 * the theme now does itself (citations, justified text).
 *
 * This is the only file that knows the add-ons' own names, options and
 * table. It does three things:
 *
 *   1. While an add-on is still running, the matching theme feature waits,
 *      so a page never carries two citation boxes or two sets of tags.
 *   2. Site Setup (step "Built-in features") copies the add-on's settings
 *      into Theme Options, moves the citation statistics table to the
 *      theme's name, removes the add-on's options and switches it off. Every
 *      change is journaled, so Undo puts it all back.
 *   3. If an add-on is switched on again later, the check in (1) applies
 *      again and the next Site Setup run takes over once more.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/**
 * The add-ons the theme replaces.
 *
 * @return array<string, array>
 */
function bismika_absorbed_definitions() {
	return array(
		'citations' => array(
			'label'    => __( 'Citations', 'bismika' ),
			'basename' => 'citepress.php',
			'loaded'   => static function () {
				return defined( 'CITEPRESS_VERSION' ) || function_exists( 'citepress_display_citation' );
			},
			'options'  => array( 'citepress_setting', 'citepress_db_version' ),
			'table'    => 'citepress_analytics',
			'cron'     => 'citepress_daily_purge_event',
		),
		'justify'   => array(
			'label'    => __( 'Justified text', 'bismika' ),
			'basename' => 'auto-justify-content.php',
			'loaded'   => static function () {
				return class_exists( 'AutoJustifyContent', false );
			},
			'options'  => array( 'ajc_enabled', 'ajc_scope', 'ajc_hyphen', 'ajc_mobile', 'ajc_fallback', 'ajc_exclude' ),
			'table'    => '',
			'cron'     => '',
		),
	);
}

/**
 * Whether an add-on is running on this request.
 *
 * @param string $key citations or justify.
 * @return bool
 */
function bismika_absorbed_loaded( $key ) {
	$defs = bismika_absorbed_definitions();
	return isset( $defs[ $key ] ) && call_user_func( $defs[ $key ]['loaded'] );
}

/**
 * Active plugin files (site and network) whose file name matches an add-on.
 *
 * @param string $basename Main file name, for example citepress.php.
 * @return string[] Plugin paths relative to the plugins folder.
 */
function bismika_absorbed_active_files( $basename ) {
	$active = (array) get_option( 'active_plugins', array() );
	if ( is_multisite() ) {
		$active = array_merge( $active, array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
	}
	return array_values( array_filter( $active, static function ( $file ) use ( $basename ) {
		return basename( $file ) === $basename;
	} ) );
}

/**
 * Copy an add-on's settings into Theme Options (theme mods).
 *
 * @param string $key citations or justify.
 * @return int Settings copied.
 */
function bismika_absorbed_copy_settings( $key ) {
	$n = 0;
	if ( 'citations' === $key ) {
		$old = get_option( 'citepress_setting' );
		if ( ! is_array( $old ) ) {
			return 0;
		}
		$yes  = static function ( $v ) {
			return 'yes' === $v ? 1 : 0;
		};
		$map  = array(
			'auto_display'                  => array( 'bismika_cite_auto', $yes ),
			'display_position'              => array( 'bismika_cite_position', null ),
			'show_toggle'                   => array( 'bismika_cite_toggle', $yes ),
			'enable_analytics'              => array( 'bismika_cite_stats', $yes ),
			'require_consent_for_analytics' => array( 'bismika_cite_consent', $yes ),
			'analytics_cooldown_mode'       => array( 'bismika_cite_cooldown', null ),
			'analytics_retention_days'      => array( 'bismika_cite_retention', 'strval' ),
			'post_types'                    => array( 'bismika_cite_post_types', null ),
			'excluded_posts'                => array( 'bismika_cite_excluded', 'strval' ),
			'show_google_scholar'           => array( 'bismika_cite_scholar', $yes ),
			'show_jsonld'                   => array( 'bismika_cite_jsonld', $yes ),
			'show_og_academic'              => array( 'bismika_cite_og', $yes ),
			'et_al_threshold'               => array( 'bismika_cite_et_al', 'intval' ),
			'format_display_mode'           => array( 'bismika_cite_switcher', null ),
			'box_style'                     => array( 'bismika_cite_box_style', null ),
			'sharp_corners'                 => array( 'bismika_cite_sharp', $yes ),
			'color_scheme'                  => array( 'bismika_cite_scheme', null ),
			'enabled_export_formats'        => array( 'bismika_cite_exports', null ),
			'enabled_formats'               => array( 'bismika_cite_formats', null ),
		);
		$fields = bismika_option_fields();
		foreach ( $map as $from => $to ) {
			if ( ! array_key_exists( $from, $old ) || ! isset( $fields[ $to[0] ] ) ) {
				continue;
			}
			$value = $to[1] ? call_user_func( $to[1], $old[ $from ] ) : $old[ $from ];
			set_theme_mod( $to[0], bismika_sanitize_field( $fields[ $to[0] ], 'checkbox' === $fields[ $to[0] ][2] ? ( $value ? 1 : null ) : $value ) );
			$n++;
		}
		return $n;
	}
	if ( 'justify' === $key ) {
		$map = array(
			'ajc_enabled'  => 'bismika_justify_on',
			'ajc_hyphen'   => 'bismika_justify_hyphens',
			'ajc_mobile'   => 'bismika_justify_desktop_only',
			'ajc_fallback' => 'bismika_justify_broad',
		);
		foreach ( $map as $from => $to ) {
			$v = get_option( $from, null );
			if ( null !== $v ) {
				set_theme_mod( $to, rest_sanitize_boolean( $v ) ? 1 : 0 );
				$n++;
			}
		}
		$scope = get_option( 'ajc_scope', null );
		if ( null !== $scope ) {
			set_theme_mod( 'bismika_justify_scope', 'entire_site' === $scope ? 'site' : 'articles' );
			$n++;
		}
		$exclude = get_option( 'ajc_exclude', null );
		if ( null !== $exclude ) {
			/* The add-on's default excluded a page-builder widget this site does not use. */
			$keep = '.elementor-testimonial' === trim( (string) $exclude ) ? '' : bismika_sanitize_selectors( $exclude );
			set_theme_mod( 'bismika_justify_exclude', $keep );
			$n++;
		}
	}
	return $n;
}

/**
 * Site Setup step: take over from every add-on found.
 *
 * @param Bismika_Journal $journal Records changes for Undo.
 * @return array Report rows.
 */
function bismika_absorbed_take_over( $journal ) {
	global $wpdb;
	$rows = array();
	require_once ABSPATH . 'wp-admin/includes/plugin.php';

	foreach ( bismika_absorbed_definitions() as $key => $def ) {
		$files    = bismika_absorbed_active_files( $def['basename'] );
		$has_data = false;
		foreach ( $def['options'] as $opt ) {
			if ( false !== get_option( $opt, false ) ) {
				$has_data = true;
			}
		}
		$old_table = $def['table'] ? $wpdb->prefix . $def['table'] : '';
		$has_table = $old_table && $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $old_table ) ) ) === $old_table; // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( ! $files && ! $has_data && ! $has_table ) {
			continue;
		}

		/* 1. Settings into Theme Options. */
		$journal->record_option( 'theme_mods_' . get_stylesheet() );
		$copied = bismika_absorbed_copy_settings( $key );

		/* 2. Statistics table under the theme's name. */
		$moved = false;
		if ( $has_table ) {
			$new_table = $wpdb->prefix . 'bismika_cite_analytics';
			$exists    = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $new_table ) ) ) === $new_table; // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			if ( $exists && 0 === (int) $wpdb->get_var( "SELECT COUNT(*) FROM `{$new_table}`" ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$wpdb->query( "DROP TABLE `{$new_table}`" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$exists = false;
			}
			if ( ! $exists && Bismika_Journal::move_table( $old_table, $new_table, 'bismika_cite_create_analytics_table' ) ) {
				$journal->renamed_table( $old_table, $new_table, 'bismika_cite_create_analytics_table' );
				$journal->record_option( 'bismika_cite_db_version' );
				update_option( 'bismika_cite_db_version', BISMIKA_CITE_DB_VERSION );
				$moved = true;
			}
		}

		/* 3. Its options and scheduled job go. */
		foreach ( $def['options'] as $opt ) {
			if ( false !== get_option( $opt, false ) ) {
				$journal->record_option( $opt );
				delete_option( $opt );
			}
		}
		if ( $def['cron'] ) {
			wp_clear_scheduled_hook( $def['cron'] );
		}

		/* 4. Switched off. */
		foreach ( $files as $file ) {
			deactivate_plugins( $file, true, is_plugin_active_for_network( $file ) );
			$journal->deactivated_plugin( $file );
		}

		$parts = array();
		if ( $copied ) {
			$parts[] = sprintf( '%d settings copied into Theme Options', $copied );
		}
		if ( $moved ) {
			$parts[] = 'statistics kept';
		}
		if ( $files ) {
			$parts[] = 'the separate plugin switched off';
		}
		$rows[] = array( 'Built-in features', $def['label'], $parts ? implode( '; ', $parts ) : 'old settings removed' );
	}
	return $rows;
}

/* While an add-on still runs, tell administrators that Site Setup will take over. */
add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	$names = array();
	foreach ( bismika_absorbed_definitions() as $key => $def ) {
		if ( bismika_absorbed_loaded( $key ) ) {
			$names[] = $def['label'];
		}
	}
	if ( ! $names ) {
		return;
	}
	echo '<div class="notice notice-info"><p>' . esc_html( sprintf(
		/* translators: %s: feature names */
		__( 'The theme now provides %s itself. A separate plugin still does the same job, so the theme’s version waits. Run Site Setup (Appearance, Site Setup) to move its settings into Theme Options and switch the plugin off.', 'bismika' ),
		implode( ' and ', $names )
	) ) . '</p></div>';
} );
