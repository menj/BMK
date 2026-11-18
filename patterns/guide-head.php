<?php
/**
 * Title: Reader guide header
 * Slug: bismika/guide-head
 * Categories: bismika
 * Description: Navy panel with START HERE kicker, page title, summary and archive figures.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$stats = bismika_stats();
$tiles = array(
	array( number_format_i18n( $stats['articles'] ), __( 'Articles', 'bismika' ) ),
	array( number_format_i18n( $stats['subjects'] ), __( 'Main subjects', 'bismika' ) ),
	array( (string) bismika_founded_year(), __( 'First response', 'bismika' ) ),
);
?>
<!-- wp:group {"className":"bismika-guide-head","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-guide-head">
<!-- wp:group {"className":"bismika-guide-head__text","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-guide-head__text">
<!-- wp:paragraph {"className":"bismika-kicker"} --><p class="bismika-kicker"><?php esc_html_e( 'Start here', 'bismika' ); ?></p><!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"className":"bismika-guide-head__title"} /-->
<!-- wp:post-excerpt {"className":"bismika-guide-head__intro","excerptLength":80} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-stats","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-stats">
<?php foreach ( $tiles as $tile ) : ?>
<!-- wp:paragraph {"className":"bismika-stat"} --><p class="bismika-stat"><strong><?php echo esc_html( $tile[0] ); ?></strong><span><?php echo esc_html( $tile[1] ); ?></span></p><!-- /wp:paragraph -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
