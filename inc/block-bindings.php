<?php
/**
 * inc/block-bindings.php: Block Bindings sources.
 *
 * bismika/post   per-post values for Query Loop and single templates:
 *                reading_time ("21 min read"), reading_minutes ("21 min"),
 *                primary_category (name).
 * bismika/option Theme Options values: support_url, editor_name,
 *                editor_text, contact_url, footer_description, copyright,
 *                stat_articles, stat_subjects, stat_founded.
 *
 * Usage in block markup:
 *   <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bismika/post","args":{"key":"reading_time"}}}}} -->
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source( 'bismika/post', array(
		'label'              => __( 'Bismika article data', 'bismika' ),
		'uses_context'       => array( 'postId' ),
		'get_value_callback' => function ( array $args, $block_instance ) {
			$post_id = isset( $block_instance->context['postId'] ) ? (int) $block_instance->context['postId'] : get_the_ID();
			if ( ! $post_id ) {
				return null;
			}
			switch ( $args['key'] ?? '' ) {
				case 'reading_time':
					/* translators: %d: minutes */
					return esc_html( sprintf( __( '%d min read', 'bismika' ), bismika_reading_minutes( $post_id ) ) );
				case 'reading_minutes':
					/* translators: %d: minutes */
					return esc_html( sprintf( __( '%d min', 'bismika' ), bismika_reading_minutes( $post_id ) ) );
				case 'comments_count':
					$n = (int) get_comments_number( $post_id );
					/* translators: %s: number of comments */
					return esc_html( sprintf( _n( '%s comment', '%s comments', $n, 'bismika' ), number_format_i18n( $n ) ) );
				case 'primary_category':
					$term = bismika_primary_category( $post_id );
					return $term ? esc_html( html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ) ) : '';
			}
			return null;
		},
	) );

	register_block_bindings_source( 'bismika/option', array(
		'label'              => __( 'Bismika Theme Options', 'bismika' ),
		'get_value_callback' => function ( array $args ) {
			$key   = $args['key'] ?? '';
			$stats = bismika_stats();
			switch ( $key ) {
				case 'support_url':
					return esc_url( bismika_opt( 'bismika_support_url' ) );
				case 'contact_url':
					return esc_url( bismika_opt( 'bismika_contact_url' ) );
				case 'editor_name':
					return esc_html( bismika_opt( 'bismika_editor_name' ) );
				case 'editor_text':
					return wp_kses_post( bismika_opt( 'bismika_editor_text' ) );
				case 'footer_description':
					return wp_kses_post( bismika_opt( 'bismika_footer_description' ) );
				case 'copyright':
					return wp_kses_post( bismika_opt( 'bismika_copyright' ) );
				case 'stat_articles':
					return esc_html( number_format_i18n( $stats['articles'] ) );
				case 'stat_subjects':
					return esc_html( (string) $stats['subjects'] );
				case 'stat_founded':
					return esc_html( (string) bismika_founded_year() );
			}
			return null;
		},
	) );
} );
