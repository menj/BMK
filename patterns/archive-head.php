<?php
/**
 * Title: Archive header
 * Slug: bismika/archive-head
 * Categories: bismika
 * Description: Subject panel: kicker, name, description, sub-subjects and article count.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$kicker = __( 'Archive', 'bismika' );
if ( is_category() ) {
	$kicker = __( 'Subject', 'bismika' );
} elseif ( is_tag() ) {
	$kicker = __( 'Topic', 'bismika' );
} elseif ( is_author() ) {
	$kicker = __( 'Writer', 'bismika' );
} elseif ( is_search() ) {
	$kicker = __( 'Search', 'bismika' );
} elseif ( is_date() ) {
	$kicker = __( 'By year', 'bismika' );
}
$children = '';
if ( is_category() ) {
	$kids = get_categories( array( 'parent' => get_queried_object_id(), 'hide_empty' => true ) );
	foreach ( $kids as $kid ) {
		$children .= '<!-- wp:list-item --><li><a href="' . esc_url( get_term_link( $kid ) ) . '">' . esc_html( html_entity_decode( $kid->name, ENT_QUOTES, 'UTF-8' ) ) . ' <span class="bismika-chips__count">' . (int) $kid->count . '</span></a></li><!-- /wp:list-item -->';
	}
}
global $wp_query;
$total = (int) $wp_query->found_posts;
?>
<!-- wp:group {"className":"bismika-archive-head","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-archive-head">
<?php $bm_icon = is_category() && function_exists( 'bismika_term_icon' ) ? bismika_term_icon( get_queried_object() ) : ''; if ( $bm_icon ) : ?>
<!-- wp:html --><span class="bismika-archive-head__icon"><?php echo bismika_duo( $bm_icon, 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><!-- /wp:html -->
<?php endif; ?>
<!-- wp:paragraph {"className":"bismika-kicker"} --><p class="bismika-kicker"><?php echo esc_html( $kicker ); ?></p><!-- /wp:paragraph -->
<?php if ( is_search() ) : ?>
<!-- wp:query-title {"type":"search","showSearchTerm":true,"className":"bismika-archive-head__title"} /-->
<!-- wp:search {"label":"<?php esc_attr_e( 'Search the archive', 'bismika' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search by claim, verse, title or critic…', 'bismika' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'bismika' ); ?>","className":"bismika-search-pill"} /-->
<?php
if ( ! $total ) {
	$browse = bismika_page_url( 'sitemap' );
	if ( $browse ) {
		echo bismika_p_button( __( 'View all articles', 'bismika' ), $browse, 'is-style-view-all' ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
?>
<?php else : ?>
<!-- wp:query-title {"type":"archive","showPrefix":false,"className":"bismika-archive-head__title"} /-->
<!-- wp:term-description {"className":"bismika-archive-head__desc"} /-->
<!-- wp:shortcode -->[bismika_seo_hub_links]<!-- /wp:shortcode -->
<?php endif; ?>
<?php if ( $children ) : ?>
<!-- wp:list {"className":"bismika-chips bismika-chips--light"} --><ul class="wp-block-list bismika-chips bismika-chips--light"><?php echo $children; // phpcs:ignore WordPress.Security.EscapeOutput ?></ul><!-- /wp:list -->
<?php endif; ?>
<?php if ( $total ) : ?>
<!-- wp:paragraph {"className":"bismika-count-pill bismika-count-pill--dark"} --><p class="bismika-count-pill bismika-count-pill--dark"><?php echo esc_html( sprintf( /* translators: %s: number */ _n( '%s article', '%s articles', $total, 'bismika' ), number_format_i18n( $total ) ) ); ?></p><!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
