<?php
/**
 * Title: Latest articles (after an article)
 * Slug: bismika/related
 * Categories: bismika
 * Description: Three newest articles, excluding the one being read. Theme Options, Single Posts.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

if ( ! bismika_opt( 'bismika_show_related' ) ) {
	return;
}
$count = max( 2, min( 6, (int) bismika_opt( 'bismika_related_count' ) ) );
?>
<!-- wp:group {"tagName":"section","className":"bismika-section bismika-related","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-section bismika-related">
<?php
echo bismika_p_head( '', __( 'Latest Articles', 'bismika' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_p_query( array( 'perPage' => $count, 'bismikaExcludeCurrent' => true ), bismika_p_card( 'byline', 24 ), 'bismika-grid bismika-grid--3' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</section>
<!-- /wp:group -->
