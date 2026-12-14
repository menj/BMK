<?php
/**
 * Title: Article header
 * Slug: bismika/article-head
 * Categories: bismika
 * Description: Breadcrumbs, category pill, title, summary and the metadata bar. No author avatar.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'bismika_article_cell' ) ) {
function bismika_article_cell( $label, $inner ) {
	return '<!-- wp:group {"className":"bismika-metabar__cell","layout":{"type":"default"}} --><div class="wp-block-group bismika-metabar__cell"><!-- wp:paragraph {"className":"bismika-metabar__label"} --><p class="bismika-metabar__label">' . esc_html( $label ) . '</p><!-- /wp:paragraph -->' . $inner . '</div><!-- /wp:group -->';
}
}
?>
<!-- wp:group {"tagName":"header","className":"bismika-article__head","layout":{"type":"default"}} -->
<header class="wp-block-group bismika-article__head">
<!-- wp:breadcrumbs {"className":"bismika-crumbs"} /-->
<?php echo bismika_p_pill( 'bismika-pill-dark' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- wp:post-title {"level":1,"className":"bismika-article__title"} /-->
<!-- wp:post-excerpt {"className":"bismika-article__dek","excerptLength":60} /-->
<!-- wp:shortcode -->[bismika_seo_related_links]<!-- /wp:shortcode -->
<!-- wp:group {"className":"bismika-metabar","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-metabar">
<?php
echo bismika_article_cell( __( 'Written by', 'bismika' ), '<!-- wp:post-author-name {"isLink":true,"className":"bismika-metabar__value"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_article_cell( __( 'Published', 'bismika' ), '<!-- wp:post-date {"className":"bismika-metabar__value"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput
echo '<!-- wp:shortcode -->[bismika_meta part="updated"]<!-- /wp:shortcode -->'; // phpcs:ignore WordPress.Security.EscapeOutput -- 3.0.82: only when edited more than a day after publishing
echo bismika_article_cell( __( 'Reading time', 'bismika' ), bismika_p_reading( 'bismika-metabar__value' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_article_cell( __( 'Share', 'bismika' ), '<!-- wp:shortcode -->[bismika_share]<!-- /wp:shortcode -->' ); // phpcs:ignore WordPress.Security.EscapeOutput -- 3.0.6
?>
</div>
<!-- /wp:group -->
<!-- wp:shortcode -->[bismika_meta part="facts"]<!-- /wp:shortcode -->
<!-- wp:shortcode -->[bismika_meta part="pills"]<!-- /wp:shortcode -->
</header>
<!-- /wp:group -->
