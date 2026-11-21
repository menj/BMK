<?php
/**
 * inc/icons.php: the site's duotone icons (3.0.1).
 *
 * Every icon is drawn for this theme on a 24-pixel grid in two layers: a
 * soft tinted shape behind (--bm-icon-tint, the scheme's pale blue) and a
 * 1.75-pixel outline in front (--bm-icon-line, the scheme's navy). Both
 * follow the colour scheme, and dark bands switch them to white outlines
 * on a translucent tint (assets/css/icons.css).
 *
 * Where they appear: section heads on the home page, the Topic Index, the
 * Start Here paths, the Never Miss a Response list, subject pages, the
 * masthead menu and the Videos section.
 *
 * Interface glyphs (search, close, arrows, social) stay single-line in
 * bismika_icon(), inc/patterns.php.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icon drawings: name => [ tint shapes, outline paths ].
 *
 * @return array<string, array{0:string,1:string}>
 */
function bismika_duo_icons() {
	return array(
		/* Subjects */
		'islam'        => array(
			'<path d="M15 4.2a8 8 0 1 0 4.4 14.1A6.6 6.6 0 1 1 15 4.2z"/>',
			'<path d="M15 4.2a8 8 0 1 0 4.4 14.1A6.6 6.6 0 1 1 15 4.2z"/><path d="m18.2 7.6.8 1.6 1.7.3-1.2 1.2.3 1.7-1.6-.8-1.5.8.3-1.7-1.3-1.2 1.8-.3z"/>',
		),
		'quran'        => array(
			'<path d="M3.5 6.2c3-1.4 5.8-1 8.5 1.1 2.7-2.1 5.5-2.5 8.5-1.1v10.3c-3-1.3-5.8-.9-8.5 1.2-2.7-2.1-5.5-2.5-8.5-1.2z"/>',
			'<path d="M3.5 6.2c3-1.4 5.8-1 8.5 1.1 2.7-2.1 5.5-2.5 8.5-1.1v10.3c-3-1.3-5.8-.9-8.5 1.2-2.7-2.1-5.5-2.5-8.5-1.2z"/><path d="M12 7.3v10.4"/><path d="m6.5 21.5 5.5-3.8 5.5 3.8"/>',
		),
		'bible'        => array(
			'<path d="M5.5 3h13v15.5h-12A1.5 1.5 0 0 0 5 20V4.5z"/>',
			'<path d="M5 19.5V4.6A1.6 1.6 0 0 1 6.6 3h12v15.5H6.6A1.6 1.6 0 0 0 5 20.1a1.6 1.6 0 0 0 1.6 1.4h12"/><path d="M12 7v6M9.5 9.2h5"/>',
		),
		'christianity' => array(
			'<path d="M6 21v-8.5l6-5 6 5V21z"/>',
			'<path d="M6 21v-8.5l6-5 6 5V21"/><path d="M3.5 21h17"/><path d="M12 7.5V2.5M10.2 4.2h3.6"/><path d="M10.4 21v-3.2a1.6 1.6 0 0 1 3.2 0V21"/>',
		),
		'jesus'        => array(
			'<path d="M3.5 12c3.2-4.6 9.2-5.6 14 0-4.8 5.6-10.8 4.6-14 0z"/>',
			'<path d="M3.5 12c3.2-4.6 9.2-5.6 14 0-4.8 5.6-10.8 4.6-14 0z"/><path d="M17.5 12 21 8.3M17.5 12 21 15.7"/><path d="M7.6 11.3h.01"/>',
		),
		'muhammad'     => array(
			'<path d="M5 20v-6a7 7 0 0 1 14 0v6z"/>',
			'<path d="M5 20v-6a7 7 0 0 1 14 0v6"/><path d="M2.5 20h19"/><path d="M12 7V4.6"/><path d="M12.9 2.2a1.3 1.3 0 1 0 0 2.4 1.6 1.6 0 0 1 0-2.4z"/><path d="M10 20v-2.8a2 2 0 0 1 4 0V20"/>',
		),
		'history'      => array(
			'<path d="M7.5 3.5h9v2.8L12 11 7.5 6.3zM8.5 20.5h7L12 17z"/>',
			'<path d="M5.5 3h13M5.5 21h13"/><path d="M7 3v3.4l5 5.6 5-5.6V3M7 21v-3.4l5-5.6 5 5.6V21"/>',
		),
		'hadith'       => array(
			'<rect x="2.6" y="10.6" width="10.5" height="6.6" rx="3.3" transform="rotate(-45 7.85 13.9)"/>',
			'<path d="M10.6 13.4a3.8 3.8 0 0 1 0-5.4l2.4-2.4a3.8 3.8 0 0 1 5.4 5.4l-1.3 1.3"/><path d="M13.4 10.6a3.8 3.8 0 0 1 0 5.4L11 18.4a3.8 3.8 0 0 1-5.4-5.4l1.3-1.3"/>',
		),
		'oped'         => array(
			'<path d="M20 3.5c-6.4 0-11.3 4.4-12.6 11L7 17l2.6-.5C16.1 15.2 20 10 20 3.5z"/>',
			'<path d="M20 3.5c-6.4 0-11.3 4.4-12.6 11L7 17l2.6-.5C16.1 15.2 20 10 20 3.5z"/><path d="m3.5 20.5 7-7"/><path d="M10.5 11.5h4"/>',
		),
		'polemics'     => array(
			'<path d="M12 2.8 19.2 6v5.2c0 4.8-3.1 8.4-7.2 10-4.1-1.6-7.2-5.2-7.2-10V6z"/>',
			'<path d="M12 2.8 19.2 6v5.2c0 4.8-3.1 8.4-7.2 10-4.1-1.6-7.2-5.2-7.2-10V6z"/><path d="m8.8 12 2.2 2.2 4.2-4.4"/>',
		),
		/* Home page sections and paths */
		'latest'       => array(
			'<rect x="3" y="4" width="14" height="16" rx="2"/>',
			'<path d="M17 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v12a2 2 0 0 0 4 0v-8h-4"/><path d="M7 8.5h6M7 12h6M7 15.5h3.5"/>',
		),
		'picks'        => array(
			'<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
			'<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		),
		'topics'       => array(
			'<rect x="3.5" y="3.5" width="7" height="7" rx="1.8"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.8"/>',
			'<rect x="3.5" y="3.5" width="7" height="7" rx="1.8"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.8"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.8"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.8"/>',
		),
		'start'        => array(
			'<circle cx="12" cy="12" r="9"/>',
			'<circle cx="12" cy="12" r="9"/><path d="m15.6 8.4-2.1 5.1-5.1 2.1 2.1-5.1z"/><path d="M12 3v1.6M12 19.4V21M3 12h1.6M19.4 12H21"/>',
		),
		'question'     => array(
			'<circle cx="12" cy="12" r="9"/>',
			'<circle cx="12" cy="12" r="9"/><path d="M9.6 9.4a2.5 2.5 0 1 1 3.5 2.3c-.7.3-1.1.9-1.1 1.6v.6"/><path d="M12 17h.01"/>',
		),
		'scales'       => array(
			'<path d="M2 14.5a3 3 0 0 0 6 0zM16 14.5a3 3 0 0 0 6 0z"/>',
			'<path d="M12 3.5V20.5M7.5 20.5h9M5 7h14"/><path d="M5 7 2 14.5a3 3 0 0 0 6 0zM19 7l-3 7.5a3 3 0 0 0 6 0z"/>',
		),
		'video'        => array(
			'<rect x="2.5" y="5" width="19" height="14" rx="3.5"/>',
			'<rect x="2.5" y="5" width="19" height="14" rx="3.5"/><path d="M10 9.3v5.4l4.6-2.7z"/>',
		),
		'bell'         => array(
			'<path d="M6 16.5V11a6 6 0 0 1 12 0v5.5l1.6 2h-15.2z"/>',
			'<path d="M6 16.5V11a6 6 0 0 1 12 0v5.5l1.6 2h-15.2z"/><path d="M10 21a2 2 0 0 0 4 0"/>',
		),
		'megaphone'    => array(
			'<path d="M4 10v4h3.5l8 5V5l-8 5z"/>',
			'<path d="M4 10v4h3.5l8 5V5l-8 5z"/><path d="m7.5 14 1.2 5.5h2.6l-1-4.6"/><path d="M18.5 9.5a3.5 3.5 0 0 1 0 5"/>',
		),
	);
}

/**
 * A duotone icon.
 *
 * @param string $name  Icon from bismika_duo_icons().
 * @param int    $size  Pixels.
 * @param string $class Extra classes.
 * @return string Inline SVG, decorative (aria-hidden), or ''.
 */
function bismika_duo( $name, $size = 28, $class = '' ) {
	$icons = bismika_duo_icons();
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="bismika-duo bismika-duo--' . esc_attr( $name ) . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">'
		. '<g class="bismika-duo__tint">' . $icons[ $name ][0] . '</g>'
		. '<g class="bismika-duo__line">' . $icons[ $name ][1] . '</g></svg>';
}

/** Icon for a home page section or subject key (bismika_sections()). */
function bismika_section_icon( $key ) {
	$map = array(
		'opinions' => 'oped',
		'polemics' => 'polemics',
		'latest'   => 'latest',
		'picks'    => 'picks',
		'topics'   => 'topics',
	);
	return $map[ $key ] ?? $key;
}

/**
 * Icon for a category: its own subject, else its nearest subject ancestor.
 *
 * @param WP_Term|int $term Category.
 * @return string Icon name, or ''.
 */
function bismika_term_icon( $term ) {
	static $by_id = null;
	if ( null === $by_id ) {
		$by_id = array();
		foreach ( array_keys( bismika_sections() ) as $key ) {
			$t = bismika_section_term( $key );
			if ( $t ) {
				$by_id[ (int) $t->term_id ] = bismika_section_icon( $key );
			}
		}
	}
	$term = is_object( $term ) ? $term : get_term( (int) $term, 'category' );
	if ( ! $term || is_wp_error( $term ) || 'category' !== $term->taxonomy ) {
		return '';
	}
	foreach ( array_merge( array( (int) $term->term_id ), get_ancestors( $term->term_id, 'category' ) ) as $id ) {
		if ( isset( $by_id[ $id ] ) ) {
			return $by_id[ $id ];
		}
	}
	return '';
}

/* The masthead and footer menus: a subject's icon before its name (top items and subjects only). */
add_filter( 'render_block', static function ( $html, $block ) {
	if ( ! in_array( $block['blockName'], array( 'core/navigation-link', 'core/navigation-submenu' ), true ) ) {
		return $html;
	}
	$attrs = $block['attrs'] ?? array();
	$icon  = '';
	if ( ( $attrs['type'] ?? '' ) === 'category' && ! empty( $attrs['id'] ) ) {
		$term = get_term( (int) $attrs['id'], 'category' );
		$keys = array();
		foreach ( array_keys( bismika_sections() ) as $key ) {
			$t = bismika_section_term( $key );
			if ( $t && $term && (int) $t->term_id === (int) $term->term_id ) {
				$icon = bismika_section_icon( $key );
			}
		}
	} elseif ( false !== strpos( (string) ( $attrs['className'] ?? '' ), 'bismika-nav-videos' ) ) {
		$icon = 'video';
	}
	if ( '' === $icon ) {
		return $html;
	}
	$svg = bismika_duo( $icon, 18, 'bismika-nav-icon' );
	$pos = strpos( $html, '<span class="wp-block-navigation-item__label">' );
	return false === $pos ? $html : substr_replace( $html, $svg, $pos, 0 );
}, 10, 2 );

add_action( 'wp_enqueue_scripts', static function () {
	wp_enqueue_style( 'bismika-icons', BISMIKA_URI . '/assets/css/icons.css', array( 'bismika-base' ), BISMIKA_VERSION );
}, 21 );
add_action( 'after_setup_theme', static function () {
	add_editor_style( 'assets/css/icons.css' );
}, 20 );
