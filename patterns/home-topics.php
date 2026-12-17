<?php
/**
 * Title: Home: Topic Index
 * Slug: bismika/home-topics
 * Categories: bismika
 * Description: Eight subject panels, each with its newest headlines.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$per   = max( 2, min( 6, (int) bismika_opt( 'bismika_topic_row_count' ) ) );
$stats = bismika_stats();
$desc  = sprintf(
	/* translators: 1: subjects, 2: articles */
	__( '%1$s subjects and %2$s articles.', 'bismika' ),
	ucfirst( number_format_i18n( $stats['subjects'] ) === '8' ? __( 'Eight', 'bismika' ) : number_format_i18n( $stats['subjects'] ) ),
	number_format_i18n( $stats['articles'] )
);
$browse = bismika_page_url( 'sitemap' );
?>
<!-- wp:group {"tagName":"section","anchor":"bismika-topics","className":"bismika-section bismika-topics","layout":{"type":"default"}} -->
<section id="bismika-topics" class="wp-block-group bismika-section bismika-topics">
<?php echo bismika_p_head( array( '05', __( 'The whole map', 'bismika' ) ), bismika_section_title( 'topics' ), $desc, $browse ? __( 'View all articles', 'bismika' ) : '', $browse ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- wp:group {"className":"bismika-topics__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-topics__grid">
<?php
foreach ( bismika_topic_keys() as $key ) :
	$term = bismika_section_term( $key );
	if ( ! $term ) {
		continue;
	}
	?>
<!-- wp:group {"className":"bismika-topic","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-topic">
<!-- wp:group {"className":"bismika-topic__head","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group bismika-topic__head"><!-- wp:heading {"level":3,"className":"bismika-topic__name"} --><h3 class="wp-block-heading bismika-topic__name"><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo bismika_duo( bismika_section_icon( $key ), 26 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( bismika_section_title( $key ) ); ?></span></a></h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"bismika-topic__all"} --><p class="bismika-topic__all"><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php esc_html_e( 'View all', 'bismika' ); ?> →</a></p><!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php echo bismika_p_query( array( 'perPage' => $per, 'bismikaExclude' => true, 'bismikaCollect' => true, 'taxQuery' => array( 'category' => array( (int) $term->term_id ) ) ), bismika_p_title( 4, 'bismika-topic__link' ), 'bismika-topic__list' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
