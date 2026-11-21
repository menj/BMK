<?php
/**
 * inc/abstract/abstract.php: the abstract box (3.0.1).
 *
 * A boxed summary at the head of an article: the "Abstract" block in the
 * editor, or [abstract title="…" subtitle="…"]…[/abstract] in text. Its
 * text also goes into the article's structured data as "abstract".
 *
 * Theme Options, Articles, Abstract box: on or off, the look (panel,
 * card or ruled; the earlier add-on's other looks map onto these), the default title, corner radius, the lift on hover, and the
 * structured data. Each box can set its own title, subtitle and look.
 * Colours are always the site's colour scheme: colours saved in boxes made
 * with the earlier add-on are ignored.
 *
 * Boxes saved under the earlier add-on's block name render the same; Site
 * Setup renames them to bismika/abstract.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

/** Whether the theme draws abstract boxes on this request. */
function bismika_abstract_on() {
	if ( ! bismika_opt( 'bismika_abstract_on' ) ) {
		return false;
	}
	return ! ( function_exists( 'bismika_absorbed_loaded' ) && bismika_absorbed_loaded( 'abstract' ) );
}

/**
 * The box.
 *
 * @param array  $atts    title, subtitle, title_tag, style, bg_color, bg_color_end, text_color, title_color, accent_color.
 * @param string $content Inner HTML.
 * @return string
 */
function bismika_abstract_render( $atts, $content ) {
	if ( ! bismika_abstract_on() ) {
		return (string) $content;
	}
	$atts = shortcode_atts(
		array(
			'title'        => (string) bismika_opt( 'bismika_abstract_title' ),
			'subtitle'     => '',
			'title_tag'    => 'div',
			'style'        => '',
			'bg_color'     => '',
			'bg_color_end' => '',
			'text_color'   => '',
			'title_color'  => '',
			'accent_color' => '',
		),
		(array) $atts,
		'abstract'
	);
	$tag    = in_array( strtolower( (string) $atts['title_tag'] ), array( 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' ), true ) ? strtolower( $atts['title_tag'] ) : 'div';
	$styles = bismika_abstract_styles();
	/* Looks the earlier add-on offered, mapped to the three that fit the theme. */
	$older  = array( 'modern' => 'ruled', 'academic' => 'ruled', 'minimal' => 'ruled', 'custom' => 'ruled', 'default' => 'ruled', 'editorial' => 'card', 'bulletin' => 'card' );
	$style  = (string) $atts['style'];
	$style  = $older[ $style ] ?? $style;
	if ( ! isset( $styles[ $style ] ) ) {
		$style = (string) bismika_opt( 'bismika_abstract_style' );
	}
	$class = 'bismika-abstract bismika-abstract--' . ( isset( $styles[ $style ] ) ? $style : 'summary' );
	if ( bismika_opt( 'bismika_abstract_hover' ) ) {
		$class .= ' bismika-abstract--hover';
	}
	$html  = '<div class="' . esc_attr( $class ) . '" id="abstract">';
	$html .= '<' . $tag . ' class="bismika-abstract__title no-toc">' . esc_html( (string) $atts['title'] ) . '</' . $tag . '>';
	if ( '' !== trim( (string) $atts['subtitle'] ) ) {
		$html .= '<div class="bismika-abstract__subtitle">' . esc_html( (string) $atts['subtitle'] ) . '</div>';
	}
	$html .= '<div class="bismika-abstract__content">' . bismika_abstract_paragraph( do_shortcode( (string) $content ) ) . '</div></div>';
	return $html;
}

/**
 * An abstract is one paragraph: boxes saved with two or more paragraphs (or
 * a list) are drawn as one, their sentences run together in order.
 *
 * @param string $html Inner HTML of the box.
 * @return string One <p>.
 */
function bismika_abstract_paragraph( $html ) {
	$html   = (string) $html;
	$inline = array(
		'a'      => array( 'href' => true, 'title' => true, 'rel' => true, 'target' => true ),
		'em'     => array(),
		'i'      => array(),
		'strong' => array(),
		'b'      => array(),
		'sup'    => array( 'class' => true ),
		'sub'    => array(),
		'span'   => array( 'class' => true, 'lang' => true, 'dir' => true ),
		'abbr'   => array( 'title' => true ),
		'cite'   => array(),
		'br'     => array(),
	);
	$parts = preg_match_all( '#<(p|li|h[1-6]|blockquote)\b[^>]*>(.*?)</\1>#is', $html, $m ) ? $m[2] : array( $html );
	$parts = array_filter( array_map( static function ( $part ) use ( $inline ) {
		return trim( preg_replace( '/\s+/u', ' ', wp_kses( $part, $inline ) ) );
	}, $parts ), 'strlen' );
	return '<p>' . implode( ' ', $parts ) . '</p>';
}

/** Words in a piece of text, counted the way the editor counts them. */
function bismika_abstract_words( $text ) {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $text, true ) ) );
	return '' === $text ? 0 : count( preg_split( '/\s+/u', $text ) );
}

/* Shortcode. The earlier add-on registers the same one while it runs. */
add_action( 'init', static function () {
	if ( ! shortcode_exists( 'abstract' ) ) {
		add_shortcode( 'abstract', 'bismika_abstract_render' );
	}
}, 20 );

/* Block, and the earlier add-on's block name for boxes saved under it. */
add_action( 'init', static function () {
	wp_register_script( 'bismika-abstract-editor', BISMIKA_URI . '/assets/js/abstract-editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ), BISMIKA_VERSION, true );
	wp_localize_script( 'bismika-abstract-editor', 'bismikaAbstract', array(
		'title'  => (string) bismika_opt( 'bismika_abstract_title' ),
		'styles' => bismika_abstract_styles(),
		'look'   => (string) bismika_opt( 'bismika_abstract_style' ),
		'words'  => (int) bismika_opt( 'bismika_abstract_words' ),
	) );
	wp_register_style( 'bismika-abstract-editor', BISMIKA_URI . '/assets/css/abstract-editor.css', array( 'bismika-abstract' ), BISMIKA_VERSION );
	wp_register_style( 'bismika-abstract', BISMIKA_URI . '/assets/css/abstract.css', array(), BISMIKA_VERSION );

	$attributes = array(
		'title'       => array( 'type' => 'string', 'default' => '' ),
		'subtitle'    => array( 'type' => 'string', 'default' => '' ),
		'titleTag'    => array( 'type' => 'string', 'default' => 'div' ),
		'style'       => array( 'type' => 'string', 'default' => '' ),
		'bgColor'     => array( 'type' => 'string', 'default' => '' ),
		'bgColorEnd'  => array( 'type' => 'string', 'default' => '' ),
		'textColor'   => array( 'type' => 'string', 'default' => '' ),
		'titleColor'  => array( 'type' => 'string', 'default' => '' ),
		'accentColor' => array( 'type' => 'string', 'default' => '' ),
	);
	$render = static function ( $a, $content ) {
		return bismika_abstract_render( array(
			'title'        => '' !== (string) ( $a['title'] ?? '' ) ? $a['title'] : (string) bismika_opt( 'bismika_abstract_title' ),
			'subtitle'     => $a['subtitle'] ?? '',
			'title_tag'    => $a['titleTag'] ?? 'div',
			'style'        => $a['style'] ?? '',
			'bg_color'     => $a['bgColor'] ?? '',
			'bg_color_end' => $a['bgColorEnd'] ?? '',
			'text_color'   => $a['textColor'] ?? '',
			'title_color'  => $a['titleColor'] ?? '',
			'accent_color' => $a['accentColor'] ?? '',
		), $content );
	};
	register_block_type( 'bismika/abstract', array(
		'api_version'     => 3,
		'title'           => __( 'Abstract', 'bismika' ),
		'category'        => 'text',
		'editor_script'   => 'bismika-abstract-editor',
		'editor_style'    => 'bismika-abstract-editor',
		'attributes'      => $attributes,
		'render_callback' => $render,
	) );
	$legacy = 'abstract-box/abstract';
	if ( ! WP_Block_Type_Registry::get_instance()->is_registered( $legacy ) ) {
		register_block_type( $legacy, array(
			'api_version'     => 3,
			'title'           => __( 'Abstract', 'bismika' ),
			'category'        => 'text',
			'supports'        => array( 'inserter' => false ),
			'attributes'      => $attributes,
			'render_callback' => $render,
		) );
	}
}, 20 );

/* Styles on articles that have a box. */
add_action( 'wp_enqueue_scripts', static function () {
	if ( ! bismika_abstract_on() || ! is_singular() ) {
		return;
	}
	$post = get_post();
	if ( ! $post || ( ! has_shortcode( $post->post_content, 'abstract' ) && ! has_block( 'bismika/abstract', $post ) && ! has_block( 'abstract-box/abstract', $post ) ) ) {
		return;
	}
	wp_enqueue_style( 'bismika-abstract' );
	wp_add_inline_style( 'bismika-abstract', bismika_abstract_css_vars() );
} );
add_action( 'enqueue_block_assets', static function () {
	if ( is_admin() ) {
		wp_enqueue_style( 'bismika-abstract' );
		wp_add_inline_style( 'bismika-abstract', bismika_abstract_css_vars() );
	}
} );

/** The corner radius from Theme Options. Colours are always the colour scheme's. */
function bismika_abstract_css_vars() {
	return ':root{--bma-border-radius:' . min( 40, absint( bismika_opt( 'bismika_abstract_radius' ) ) ) . 'px;}';
}

/** The text of an article's first abstract box, or ''. */
function bismika_abstract_text( $post ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$html = '';
	foreach ( parse_blocks( $post->post_content ) as $block ) {
		if ( in_array( $block['blockName'], array( 'bismika/abstract', 'abstract-box/abstract' ), true ) ) {
			$html = render_block( array( 'blockName' => 'core/group', 'attrs' => array(), 'innerBlocks' => $block['innerBlocks'], 'innerHTML' => $block['innerHTML'], 'innerContent' => $block['innerContent'] ) );
			break;
		}
	}
	if ( '' === $html && has_shortcode( $post->post_content, 'abstract' ) && preg_match( '/' . get_shortcode_regex( array( 'abstract' ) ) . '/s', $post->post_content, $m ) ) {
		$html = $m[5];
	}
	return trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $html, true ) ) );
}

/* The abstract in the article's structured data (and in Rank Math's article, which takes what it lacks). */
add_filter( 'bismika_schema_nodes', static function ( $nodes ) {
	if ( ! bismika_abstract_on() || ! bismika_opt( 'bismika_abstract_schema' ) || ! is_singular() || empty( $nodes['Article'] ) ) {
		return $nodes;
	}
	$text = bismika_abstract_text( get_queried_object_id() );
	if ( '' !== $text ) {
		$nodes['Article']['abstract'] = $text;
	}
	return $nodes;
} );
