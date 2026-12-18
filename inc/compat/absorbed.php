<?php
/**
 * inc/compat/absorbed.php: detection of the separate add-ons whose work
 * the theme now does itself (citations, justified text, closing mark,
 * Wikipedia previews, the contact form, the abstract box, writers' names,
 * footnotes; and from 3.0.2 translations (hreflang), unlisted articles,
 * cookie consent and the private sign-in address; from 3.0.345 the order
 * of articles within a subject).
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

/* The theme's per-article field for the closing mark (also defined in inc/closing-mark.php). */
if ( ! defined( 'BISMIKA_MARK_META_KEY' ) ) {
	define( 'BISMIKA_MARK_META_KEY', '_bismika_mark_off' );
}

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
			'prefix'   => 'citepress_',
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
			'prefix'   => 'ajc_',
			'table'    => '',
			'cron'     => '',
		),
		'wikipedia' => array(
			'label'    => __( 'Wikipedia previews', 'bismika' ),
			'basename' => 'wikipediapreview.php',
			'loaded'   => static function () {
				return defined( 'WIKIPEDIA_PREVIEW_PLUGIN_VERSION' ) || function_exists( 'wikipediapreview_enqueue_scripts' );
			},
			'options'  => array( 'wikipediapreview_options_detect_links', 'wikipediapreview_banner_dismissed', 'wikipediapreview_init_timestamp' ),
			'prefix'   => 'wikipediapreview_',
			'table'    => '',
			'cron'     => '',
		),
		'contact'   => array(
			'label'    => __( 'Contact form', 'bismika' ),
			'basename' => 'wp-contact-form-7.php',
			'loaded'   => static function () {
				return defined( 'WPCF7_VERSION' );
			},
			'options'  => array( 'wpcf7' ),
			'prefix'   => '',
			'table'    => '',
			'cron'     => '',
		),
		'pirate'    => array(
			'label'    => __( 'Contact form (Pirate Forms)', 'bismika' ),
			'basename' => 'pirate-forms.php',
			'loaded'   => static function () {
				return defined( 'PIRATE_FORMS_VERSION' ) || class_exists( 'PirateForms', false );
			},
			'options'  => array( 'pirate_forms_settings_array' ),
			'prefix'   => 'pirate_forms',
			'table'    => '',
			'cron'     => '',
		),
		'mark'      => array(
			'label'    => __( 'Closing mark', 'bismika' ),
			'basename' => 'endmark.php',
			'loaded'   => static function () {
				return class_exists( 'Endmark_Plugin', false ) || defined( 'ENDMARK_PLUGIN_FILE' );
			},
			'prefix'   => 'endmark_',
			'options'  => array( 'endmark_settings', 'endmark_network_settings', 'endmark_presets', 'endmark_version', 'endmark_type', 'endmark_symbol', 'endmark_image', 'endmark_where' ),
			'table'    => '',
			'cron'     => '',
		),
		'abstract'     => array(
			'label'    => __( 'Abstract box', 'bismika' ),
			'basename' => 'abstract-box.php',
			'loaded'   => static function () {
				return defined( 'ABSTRACT_BOX_VERSION' );
			},
			'options'  => array( 'abstract_box_options' ),
			'prefix'   => '',
			'table'    => '',
			'cron'     => '',
		),
		'guestauthors' => array(
			'label'    => __( 'Writers’ names', 'bismika' ),
			'basename' => 'custom-guest-authors.php',
			'loaded'   => static function () {
				return defined( 'CGA_VERSION' );
			},
			'options'  => array( 'cga_default_guest_author', 'cga_enabled_post_types', 'cga_join_style', 'cga_apply_on', 'cga_cache_ttl', 'cga_suppress_schema', 'cga_cache_version' ),
			'prefix'   => 'cga_',
			'table'    => '',
			'cron'     => '',
		),
		'footnotes'    => array(
			'label'    => __( 'Footnotes', 'bismika' ),
			'basename' => 'footnotes-made-easy.php',
			'loaded'   => static function () {
				return defined( 'FME_VERSION' ) || class_exists( 'swas_wp_footnotes', false );
			},
			'options'  => array( 'swas_footnote_options', 'fme_preserve_settings_on_uninstall', 'fme_welcome_shown_version', 'fme_orphan_cleanup_version' ),
			'prefix'   => 'fme_',
			'table'    => '',
			'cron'     => '',
		),
		'languages'    => array(
			'label'    => __( 'Translations (hreflang)', 'bismika' ),
			'basename' => 'hrefmaster.php',
			'loaded'   => static function () {
				return defined( 'HREFMASTER_VERSION' ) || function_exists( 'hrefmaster_output_tags' );
			},
			'options'  => array( 'hrefmaster_post_types', 'hrefmaster_enable_admin_bar', 'hrefmaster_enable_html_lang', 'hrefmaster_woo_shop_page', 'hrefmaster_color_scheme', 'hrefmaster_front_page_tags', 'hrefmaster_rankmath_sitemap', 'hrefmaster_bulk_per_page', 'hrefmaster_meta_key_migrated', 'hreflang_post_types', 'hreflang-enable-admin-menu' ),
			'prefix'   => 'hrefmaster_',
			'table'    => '',
			'cron'     => '',
		),
		'unlisted'     => array(
			'label'    => __( 'Unlisted articles', 'bismika' ),
			'basename' => 'unlist-posts.php',
			'loaded'   => static function () {
				return defined( 'UNLIST_POSTS_VER' ) || class_exists( 'Unlist_Posts', false );
			},
			'options'  => array( 'unlist_posts' ),
			'prefix'   => '',
			'table'    => '',
			'cron'     => '',
		),
		'consent'      => array(
			'label'    => __( 'Cookie consent', 'bismika' ),
			'basename' => 'wp-consent-api.php',
			'loaded'   => static function () {
				/* WP_CONSENT_API_VERSION alone is not the plugin: the theme defines it too. */
				return defined( 'WP_CONSENT_API_PLUGIN' ) || class_exists( 'WP_Consent_API', false );
			},
			'options'  => array(),
			'prefix'   => '',
			'table'    => '',
			'cron'     => '',
		),
		'postorder'    => array(
			'label'    => __( 'Order in subjects', 'bismika' ),
			'basename' => 'reorder-post-within-categories.php',
			'loaded'   => static function () {
				return defined( 'REORDER_POST_WITHIN_CATEGORIES_VERSION' ) || class_exists( 'Reorder_Post_Within_Categories', false );
			},
			'options'  => array( '_rpwc2_sort_options', '_rpwc2_settings', 'deefuse_ReOrderSettingAdminOptions', 'deefuse_ReOrderOrderedCategoriesOptions' ),
			'prefix'   => '_rpwc2',
			'table'    => '',
			'cron'     => '',
		),
		'signin'       => array(
			'label'    => __( 'Sign-in address', 'bismika' ),
			'basename' => 'wps-hide-login.php',
			'loaded'   => 'bismika_absorbed_signin_running',
			'options'  => array( 'whl_page', 'whl_redirect_admin', 'whl_redirect' ),
			'prefix'   => 'whl_',
			'table'    => '',
			'cron'     => '',
		),
	);
}

/**
 * Whether the separate sign-in plugin runs. Named on its own because
 * inc/sign-in/sign-in.php asks while the theme loads, before translations
 * may be read (the definitions carry translated labels).
 */
function bismika_absorbed_signin_running() {
	return defined( 'WPS_HIDE_LOGIN_BASENAME' ) || class_exists( '\\WPS\\WPS_Hide_Login\\Plugin', false );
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
	if ( 'languages' === $key ) {
		$types = get_option( 'hrefmaster_post_types', get_option( 'hreflang_post_types', false ) );
		if ( is_array( $types ) ) {
			$types = array_values( array_filter( $types, 'post_type_exists' ) );
			if ( $types ) {
				set_theme_mod( 'bismika_alt_post_types', $types );
				$n++;
			}
		}
		foreach ( array( 'hrefmaster_enable_html_lang' => 'bismika_alt_html_lang', 'hrefmaster_rankmath_sitemap' => 'bismika_alt_sitemap' ) as $from => $to ) {
			$v = get_option( $from, null );
			if ( null !== $v ) {
				set_theme_mod( $to, 'true' === (string) $v || true === $v || '1' === (string) $v ? 1 : 0 );
				$n++;
			}
		}
		$front = get_option( 'hrefmaster_front_page_tags', array() );
		if ( is_array( $front ) && $front ) {
			$lines = array();
			foreach ( $front as $code => $url ) {
				$code = function_exists( 'bismika_alt_code' ) ? bismika_alt_code( $code ) : sanitize_text_field( $code );
				if ( '' !== $code && '' !== (string) $url ) {
					$lines[] = $code . ' ' . esc_url_raw( (string) $url );
				}
			}
			if ( $lines ) {
				set_theme_mod( 'bismika_alt_front', implode( "\n", $lines ) );
				$n++;
			}
		}
		return $n;
	}
	if ( 'postorder' === $key ) {
		/* The kinds of term it ordered for articles become the theme's (3.0.345). */
		$old = get_option( 'deefuse_ReOrderSettingAdminOptions', array() );
		$tax = is_array( $old ) && isset( $old['categories_checked']['post'] ) ? array_map( 'sanitize_key', (array) $old['categories_checked']['post'] ) : array();
		$tax = array_values( array_intersect( $tax, array_keys( bismika_order_available_taxonomies() ) ) );
		if ( $tax ) {
			$settings    = bismika_order_settings();
			$settings['taxonomies'] = array_values( array_unique( array_merge( $settings['taxonomies'], $tax ) ) );
			update_option( BISMIKA_ORDER_OPTION, $settings, false );
			$n++;
		}
		return $n;
	}
	if ( 'signin' === $key ) {
		$slug = sanitize_title( (string) get_option( 'whl_page', '' ) );
		if ( '' !== $slug ) {
			set_theme_mod( 'bismika_signin_slug', $slug );
			$n++;
		}
		$away = sanitize_title( (string) get_option( 'whl_redirect_admin', '' ) );
		if ( '' !== $away ) {
			set_theme_mod( 'bismika_signin_away', '404' === $away ? '' : $away );
			$n++;
		}
		return $n;
	}
	if ( 'abstract' === $key ) {
		$old = get_option( 'abstract_box_options' );
		if ( ! is_array( $old ) ) {
			return 0;
		}
		$looks = array( 'summary' => 'summary', 'card' => 'card', 'editorial' => 'card', 'bulletin' => 'card' );
		set_theme_mod( 'bismika_abstract_style', $looks[ $old['style'] ?? '' ] ?? 'ruled' );
		$n++;
		if ( isset( $old['hover_effect'] ) ) {
			set_theme_mod( 'bismika_abstract_hover', $old['hover_effect'] ? 1 : 0 );
			$n++;
		}
		if ( isset( $old['enable_schema'] ) ) {
			set_theme_mod( 'bismika_abstract_schema', $old['enable_schema'] ? 1 : 0 );
			$n++;
		}
		/* Its colours are not carried over: the box takes the colour scheme's. */
		return $n;
	}
	if ( 'guestauthors' === $key ) {
		$default = get_option( 'cga_default_guest_author', false );
		if ( false !== $default ) {
			set_theme_mod( 'bismika_authors_default', sanitize_text_field( (string) $default ) );
			$n++;
		}
		$types = get_option( 'cga_enabled_post_types', false );
		if ( is_array( $types ) && $types ) {
			set_theme_mod( 'bismika_authors_types', array_values( array_map( 'sanitize_key', $types ) ) );
			$n++;
		}
		$join = get_option( 'cga_join_style', false );
		if ( in_array( $join, array( 'natural', 'comma', 'ampersand' ), true ) ) {
			set_theme_mod( 'bismika_authors_join', $join );
			$n++;
		}
		$where = get_option( 'cga_apply_on', false );
		if ( in_array( $where, array( 'all', 'singular' ), true ) ) {
			set_theme_mod( 'bismika_authors_where', $where );
			$n++;
		}
		return $n;
	}
	if ( 'footnotes' === $key ) {
		$old = get_option( 'swas_footnote_options' );
		if ( ! is_array( $old ) ) {
			return 0;
		}
		$text = static function ( $v ) {
			return trim( wp_strip_all_tags( html_entity_decode( (string) $v, ENT_QUOTES, 'UTF-8' ) ) );
		};
		$map = array(
			'superscript'             => array( 'bismika_fn_superscript', 'bool' ),
			'pretty_tooltips'         => array( 'bismika_fn_tooltips', 'bool' ),
			'pre_footnotes'           => array( 'bismika_fn_heading', 'text' ),
			'backlink'                => array( 'bismika_fn_backlink', 'text' ),
			'backlink_position'       => array( 'bismika_fn_backlink_at', 'text' ),
			'footnotes_open'          => array( 'bismika_fn_open', 'raw' ),
			'footnotes_close'         => array( 'bismika_fn_close', 'raw' ),
			'exclude_urls'            => null,
		);
		foreach ( $map as $from => $to ) {
			if ( ! $to || ! array_key_exists( $from, $old ) ) {
				continue;
			}
			$v = $old[ $from ];
			$v = 'bool' === $to[1] ? ( $v ? 1 : 0 ) : ( 'raw' === $to[1] ? trim( (string) $v ) : $text( $v ) );
			if ( 'bismika_fn_backlink_at' === $to[0] && ! in_array( $v, array( 'start', 'end' ), true ) ) {
				continue;
			}
			set_theme_mod( $to[0], $v );
			$n++;
		}
		if ( isset( $old['pre_backlink'], $old['post_backlink'] ) ) {
			set_theme_mod( 'bismika_fn_brackets', ( '[' === trim( (string) $old['pre_backlink'] ) && ']' === trim( (string) $old['post_backlink'] ) ) ? 1 : 0 );
			$n++;
		}
		$styles = array( 'decimal', 'lower-roman', 'lower-alpha', 'symbol' );
		if ( isset( $old['list_style_type'] ) ) {
			set_theme_mod( 'bismika_fn_style', in_array( $old['list_style_type'], $styles, true ) ? $old['list_style_type'] : ( false !== strpos( (string) $old['list_style_type'], 'roman' ) ? 'lower-roman' : ( false !== strpos( (string) $old['list_style_type'], 'alpha' ) ? 'lower-alpha' : 'decimal' ) ) );
			$n++;
		}
		$hide = array();
		foreach ( array( 'no_display_home' => 'home', 'no_display_archive' => 'archive', 'no_display_category' => 'archive', 'no_display_date' => 'archive', 'no_display_search' => 'search', 'no_display_feed' => 'feed', 'no_display_preview' => 'preview' ) as $from => $where ) {
			if ( ! empty( $old[ $from ] ) ) {
				$hide[] = $where;
			}
		}
		set_theme_mod( 'bismika_fn_hide', array_values( array_unique( $hide ) ) );
		return $n + 1;
	}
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
	if ( 'mark' === $key ) {
		$old = get_option( 'endmark_settings' );
		if ( ! is_array( $old ) ) {
			$old = array();
			foreach ( array( 'type' => 'endmark_type', 'symbol' => 'endmark_symbol', 'image_url' => 'endmark_image' ) as $k => $opt ) {
				if ( false !== get_option( $opt, false ) ) {
					$old[ $k ] = get_option( $opt );
				}
			}
			$where = get_option( 'endmark_where', false );
			if ( false !== $where ) {
				$old['post_types'] = in_array( $where, array( 'both' ), true ) ? array( 'post', 'page' ) : array( in_array( $where, array( 'page', 'pages' ), true ) ? 'page' : 'post' );
			}
		}
		if ( ! $old ) {
			return 0;
		}
		$set = static function ( $mod, $value ) use ( &$n ) {
			$fields = bismika_option_fields();
			set_theme_mod( $mod, bismika_sanitize_field( $fields[ $mod ], 'checkbox' === $fields[ $mod ][2] ? ( $value ? 1 : null ) : $value ) );
			$n++;
		};
		$ids = static function ( $v ) {
			return implode( ',', array_filter( array_map( 'absint', is_array( $v ) ? $v : explode( ',', (string) $v ) ) ) );
		};
		if ( isset( $old['enabled'] ) ) {
			$set( 'bismika_mark_on', ! empty( $old['enabled'] ) );
		}
		if ( isset( $old['post_types'] ) ) {
			$set( 'bismika_mark_post_types', (array) $old['post_types'] );
		}
		/* The Bismika seal, drawn from the site's emblem and old tombstone, replaces the old mark. The old sign and image stay saved under "A sign" and "An image of my own". */
		$set( 'bismika_mark_type', 'seal' );
		if ( isset( $old['symbol'] ) && '' !== trim( (string) $old['symbol'] ) ) {
			$sign = trim( (string) $old['symbol'] );
			if ( array_key_exists( $sign, bismika_mark_symbols() ) ) {
				$set( 'bismika_mark_symbol', $sign );
			} else {
				$set( 'bismika_mark_symbol', 'custom' );
				$set( 'bismika_mark_custom', $sign );
			}
		}
		if ( ! empty( $old['image_url'] ) ) {
			$set( 'bismika_mark_image', $old['image_url'] );
		}
		if ( isset( $old['image_size_px'] ) ) {
			$set( 'bismika_mark_size', (int) $old['image_size_px'] );
		}
		if ( isset( $old['placement_mode'] ) ) {
			$modes = array( 'last_paragraph' => 'last_paragraph', 'before_footnotes' => 'before_notes', 'after_footnotes' => 'append', 'append' => 'append', 'selector' => 'selector' );
			$set( 'bismika_mark_placement', $modes[ $old['placement_mode'] ] ?? 'last_paragraph' );
		}
		if ( ! empty( $old['placement_selector'] ) ) {
			$set( 'bismika_mark_selector', $old['placement_selector'] );
		}
		if ( isset( $old['min_word_count'] ) ) {
			$set( 'bismika_mark_min_words', (int) $old['min_word_count'] );
		}
		foreach ( array( 'exclude_categories' => 'bismika_mark_exclude_cats', 'exclude_tags' => 'bismika_mark_exclude_tags', 'exclude_post_ids' => 'bismika_mark_excluded' ) as $from => $to ) {
			if ( ! empty( $old[ $from ] ) ) {
				$set( $to, $ids( $old[ $from ] ) );
			}
		}
		if ( isset( $old['hide_on_mobile'] ) ) {
			$set( 'bismika_mark_hide_mobile', ! empty( $old['hide_on_mobile'] ) );
		}
		if ( ! empty( $old['margin_left'] ) && preg_match( '/^\d*\.?\d+(em|rem|px)$/', (string) $old['margin_left'] ) ) {
			$set( 'bismika_mark_gap', $old['margin_left'] );
		}
		if ( isset( $old['schema_enabled'] ) ) {
			$set( 'bismika_mark_schema', ! empty( $old['schema_enabled'] ) );
		}
		if ( ! empty( $old['schema_mode'] ) ) {
			$set( 'bismika_mark_schema_type', $old['schema_mode'] );
		}
	}
	return $n;
}

/**
 * Article content and per-article switches that name an add-on: rewritten
 * to the theme's own shortcode, block and field. Every change is journaled.
 *
 * @param string          $key     Add-on key.
 * @param Bismika_Journal $journal Records changes for Undo.
 * @return int Articles changed.
 */
function bismika_absorbed_content( $key, $journal ) {
	global $wpdb;
	if ( 'abstract' === $key ) {
		/* Abstract boxes saved under the add-on's block name take the theme's. */
		$n   = 0;
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_content LIKE %s AND post_type NOT IN ('revision')", '%' . $wpdb->esc_like( 'wp:abstract-box/abstract' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $ids as $id ) {
			$post = get_post( (int) $id );
			if ( ! $post ) {
				continue;
			}
			$journal->record_post_raw( (int) $id, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => str_replace( array( '<!-- wp:abstract-box/abstract', '<!-- /wp:abstract-box/abstract' ), array( '<!-- wp:bismika/abstract', '<!-- /wp:bismika/abstract' ), $post->post_content ) ), array( 'ID' => (int) $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( (int) $id );
			$n++;
		}
		return $n;
	}
	if ( 'languages' === $key ) {
		/* Per-item translations (hreflang-{code}) and an article's own language. */
		$n    = 0;
		$rows = $wpdb->get_results( "SELECT post_id AS id, meta_key AS k, meta_value AS v FROM {$wpdb->postmeta} WHERE meta_key LIKE 'hreflang-%' OR meta_key = '_hrefmaster_html_lang'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$by   = array();
		foreach ( $rows as $r ) {
			$by[ (int) $r->id ][ $r->k ] = $r->v;
		}
		foreach ( $by as $id => $meta ) {
			$alts = array();
			foreach ( $meta as $k => $v ) {
				if ( 0 === strpos( $k, 'hreflang-' ) ) {
					$code = bismika_alt_code( substr( $k, 9 ) );
					$url  = esc_url_raw( (string) $v, array( 'http', 'https' ) );
					if ( '' !== $code && '' !== $url ) {
						$alts[ $code ] = $url;
					}
					$journal->record_meta( $id, $k );
					delete_post_meta( $id, $k );
				}
			}
			if ( $alts ) {
				$journal->record_meta( $id, BISMIKA_ALT_META );
				update_post_meta( $id, BISMIKA_ALT_META, array_merge( bismika_alt_get( $id ), $alts ) );
			}
			if ( isset( $meta['_hrefmaster_html_lang'] ) ) {
				$own = bismika_alt_code( (string) $meta['_hrefmaster_html_lang'] );
				$journal->record_meta( $id, '_hrefmaster_html_lang' );
				$journal->record_meta( $id, BISMIKA_LANG_META );
				if ( '' !== $own && 'x-default' !== $own ) {
					update_post_meta( $id, BISMIKA_LANG_META, $own );
				}
				delete_post_meta( $id, '_hrefmaster_html_lang' );
			}
			$n++;
		}
		$rows = $wpdb->get_results( "SELECT term_id AS id, meta_key AS k, meta_value AS v FROM {$wpdb->termmeta} WHERE meta_key LIKE 'hreflang-%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$by   = array();
		foreach ( $rows as $r ) {
			$by[ (int) $r->id ][ $r->k ] = $r->v;
		}
		foreach ( $by as $id => $meta ) {
			$alts = array();
			foreach ( $meta as $k => $v ) {
				$code = bismika_alt_code( substr( $k, 9 ) );
				$url  = esc_url_raw( (string) $v, array( 'http', 'https' ) );
				if ( '' !== $code && '' !== $url ) {
					$alts[ $code ] = $url;
				}
				$journal->record_term_meta( $id, $k );
				delete_term_meta( $id, $k );
			}
			if ( $alts ) {
				$journal->record_term_meta( $id, BISMIKA_ALT_META );
				update_term_meta( $id, BISMIKA_ALT_META, array_merge( bismika_alt_get( $id, 'term' ), $alts ) );
			}
			$n++;
		}
		return $n;
	}
	if ( 'postorder' === $key ) {
		/*
		 * Each ordered term: the plugin kept one _rpwc2 row per article and
		 * term, in order of the row's ID. The order becomes the term's
		 * _bismika_order, shown if the plugin showed it. The plugin's rows
		 * stay, so Undo and the plugin switched on again find them.
		 */
		$opts = get_option( '_rpwc2_sort_options', array() );
		$on   = is_array( $opts ) && isset( $opts['post'] ) && is_array( $opts['post'] ) ? $opts['post'] : array();
		$n    = 0;
		$rows = $wpdb->get_results( "SELECT pm.meta_value AS term, pm.post_id AS id FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_rpwc2' AND p.post_type = 'post' ORDER BY pm.meta_id ASC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$by   = array();
		foreach ( $rows as $r ) {
			$by[ (int) $r->term ][] = (int) $r->id;
		}
		foreach ( $by as $term_id => $ids ) {
			if ( ! $term_id || ! get_term( $term_id ) instanceof WP_Term || bismika_order_ids( $term_id ) ) {
				continue;
			}
			$journal->record_term_meta( $term_id, BISMIKA_ORDER_META );
			$journal->record_term_meta( $term_id, BISMIKA_ORDER_ON );
			bismika_order_store( $term_id, $ids );
			if ( ! empty( $on[ $term_id ]['order'] ) ) {
				update_term_meta( $term_id, BISMIKA_ORDER_ON, 1 );
			}
			$n++;
		}
		return $n;
	}
	if ( 'unlisted' === $key ) {
		/* The add-on kept one list of IDs; each item gets the theme's field. */
		$ids = array_filter( array_map( 'absint', (array) maybe_unserialize( get_option( 'unlist_posts', array() ) ) ) );
		if ( ! $ids ) {
			return 0;
		}
		$journal->record_option( BISMIKA_UNLISTED_OPTION );
		foreach ( $ids as $id ) {
			if ( get_post( $id ) ) {
				$journal->record_meta( $id, BISMIKA_UNLISTED_META );
				update_post_meta( $id, BISMIKA_UNLISTED_META, 1 );
			}
		}
		return count( bismika_unlisted_rebuild() );
	}
	if ( 'wikipedia' === $key ) {
		$n = 0;
		/* Words the add-on's editor button marked carry its class: they get the theme's (3.0.2). */
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_content LIKE %s AND post_type NOT IN ('revision')", '%' . $wpdb->esc_like( 'wmf-wp-with-preview' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $ids as $id ) {
			$journal->record_post_raw( (int) $id, array( 'post_content' ) );
			$wpdb->update( $wpdb->posts, array( 'post_content' => str_replace( 'wmf-wp-with-preview', 'bismika-wiki-word', (string) get_post_field( 'post_content', (int) $id, 'raw' ) ) ), array( 'ID' => (int) $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( (int) $id );
			$n++;
		}
		/* Articles where the add-on's per-article switch turned link previews off. */
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s", 'wikipediapreview_detectlinks' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $ids as $id ) {
			$journal->record_meta( $id, 'wikipediapreview_detectlinks' );
			$journal->record_meta( $id, '_bismika_wiki_off' );
			$on = get_post_meta( $id, 'wikipediapreview_detectlinks', true );
			if ( '' !== $on && ! filter_var( $on, FILTER_VALIDATE_BOOLEAN ) ) {
				update_post_meta( $id, '_bismika_wiki_off', true );
			}
			delete_post_meta( $id, 'wikipediapreview_detectlinks' );
			$n++;
		}
		return $n;
	}
	if ( 'mark' !== $key ) {
		return 0;
	}
	$n = 0;
	/* Per-article "no mark" switch. */
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s", '_endmark_disable' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $ids as $id ) {
		$journal->record_meta( $id, '_endmark_disable' );
		$journal->record_meta( $id, BISMIKA_MARK_META_KEY );
		if ( get_post_meta( $id, '_endmark_disable', true ) ) {
			update_post_meta( $id, BISMIKA_MARK_META_KEY, true );
		}
		delete_post_meta( $id, '_endmark_disable' );
		$n++;
	}
	/* Shortcodes and blocks placed by hand. */
	$like  = '%' . $wpdb->esc_like( '[endmark' ) . '%';
	$like2 = '%' . $wpdb->esc_like( 'wp:endmark/endmark' ) . '%';
	$posts = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type NOT IN ('revision') AND (post_content LIKE %s OR post_content LIKE %s)", $like, $like2 ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $posts as $id ) {
		$post    = get_post( $id );
		$content = preg_replace( '/\[endmark(\s[^\]]*)?\]/i', '[closing_mark]', $post->post_content );
		$content = preg_replace( '#<!-- wp:endmark/endmark(\s+\{[^}]*\})?\s*/-->#', '<!-- wp:bismika/closing-mark /-->', $content );
		if ( $content !== $post->post_content ) {
			$journal->record_post( $id );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $id );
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
		if ( ! $has_data && ! empty( $def['prefix'] ) ) {
			$has_data = (bool) $wpdb->get_var( $wpdb->prepare( "SELECT 1 FROM {$wpdb->options} WHERE option_name LIKE %s LIMIT 1", $wpdb->esc_like( $def['prefix'] ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
		$old_table = $def['table'] ? $wpdb->prefix . $def['table'] : '';
		$has_table = $old_table && $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $old_table ) ) ) === $old_table; // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( ! $files && ! $has_data && ! $has_table ) {
			continue;
		}

		/* 1. Settings into Theme Options. */
		$journal->record_option( 'theme_mods_' . get_stylesheet() );
		if ( 'postorder' === $key ) {
			$journal->record_option( BISMIKA_ORDER_OPTION );
		}
		$copied = bismika_absorbed_copy_settings( $key );

		/* 1b. Articles that name the add-on. */
		$edited = bismika_absorbed_content( $key, $journal );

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
		$opts = $def['options'];
		if ( ! empty( $def['prefix'] ) ) {
			/* Later releases of the add-on stored more settings under the same prefix. */
			$opts = array_unique( array_merge( $opts, $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( $def['prefix'] ) . '%' ) ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
		foreach ( $opts as $opt ) {
			if ( false !== get_option( $opt, false ) ) {
				$journal->record_option( $opt );
				delete_option( $opt );
			}
		}
		if ( is_multisite() && 'mark' === $key ) {
			delete_site_option( 'endmark_network_settings' );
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
		if ( $edited ) {
			$parts[] = sprintf( 'postorder' === $key ? '%d subject orders copied' : '%d articles updated', $edited );
		}
		if ( $files ) {
			$parts[] = 'the separate plugin switched off';
		}
		$rows[] = array( 'Built-in features', $def['label'], $parts ? implode( '; ', $parts ) : 'old settings removed' );
	}
	return $rows;
}

/*
 * An add-on switched on after Site Setup has run (or installed again by an
 * update) is taken over at once on the next administrator page: its
 * settings move into Theme Options and it is switched off, journaled like
 * the first run, so Undo in Appearance, Site Setup still reverses it.
 */
add_action( 'admin_init', function () {
	if ( wp_doing_ajax() || wp_doing_cron() || ! current_user_can( 'activate_plugins' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! defined( 'BISMIKA_SETUP_VERSION' ) || BISMIKA_SETUP_VERSION !== get_option( 'bismika_setup_state', '' ) || get_transient( 'bismika_absorb_lock' ) ) {
		return;
	}
	$found = array();
	foreach ( bismika_absorbed_definitions() as $key => $def ) {
		if ( bismika_absorbed_active_files( $def['basename'] ) ) {
			$found[] = $def['label'];
		}
	}
	if ( ! $found || ! class_exists( 'Bismika_Setup' ) ) {
		return;
	}
	set_transient( 'bismika_absorb_lock', 1, 5 * MINUTE_IN_SECONDS );
	Bismika_Setup::run( array( 'absorbed' ) );
	set_transient( 'bismika_absorbed_notice', $found, HOUR_IN_SECONDS );
	delete_transient( 'bismika_absorb_lock' );
	/* The plugin's own hooks are still attached for this request (some redirect to a welcome page): start a clean one. */
	if ( ! defined( 'WP_CLI' ) && ! headers_sent() ) {
		wp_safe_redirect( admin_url( 'plugins.php' ) );
		exit;
	}
}, 1 );

add_action( 'admin_notices', function () {
	$names = get_transient( 'bismika_absorbed_notice' );
	if ( ! $names || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	delete_transient( 'bismika_absorbed_notice' );
	echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html( sprintf(
		/* translators: %s: feature names */
		__( 'A separate plugin for %s was switched on. The theme does this itself, so it has moved the plugin’s settings into Theme Options and switched the plugin off. Undo is in Appearance, Site Setup; you may delete the plugin.', 'bismika' ),
		implode( ' and ', (array) $names )
	) ) . '</p></div>';
} );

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
