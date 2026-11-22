<?php
/**
 * Title: Glossary index
 * Slug: bismika/glossary-index
 * Categories: bismika
 * Description: The glossary (3.0.2): every term A to Z with its definition and further reading, grouped by kind, with a filter and a letter bar.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$bismika_terms = get_posts( array( 'post_type' => 'glossary', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC', 'suppress_filters' => false ) );
$bismika_kinds = array(
	'doctrine'  => __( 'Christian doctrine', 'bismika' ),
	'scripture' => __( 'The Bible and its text', 'bismika' ),
	'mission'   => __( 'Missions and polemic', 'bismika' ),
	'islam'     => __( 'The Islamic answer', 'bismika' ),
);
$bismika_sort = static function ( $t ) {
	return strtolower( preg_replace( '/^[^a-z0-9]+/i', '', remove_accents( html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) ) ) );
};
usort( $bismika_terms, static function ( $a, $b ) use ( $bismika_sort ) {
	return strnatcmp( $bismika_sort( $a->post_title ), $bismika_sort( $b->post_title ) );
} );
$bismika_groups = array();
foreach ( $bismika_terms as $bismika_t ) {
	$bismika_l = strtoupper( substr( $bismika_sort( $bismika_t->post_title ), 0, 1 ) );
	$bismika_groups[ ctype_alpha( $bismika_l ) ? $bismika_l : '#' ][] = $bismika_t;
}
wp_enqueue_script( 'bismika-sitemap', BISMIKA_URI . '/assets/js/sitemap.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
$bismika_count = array_fill_keys( array_keys( $bismika_kinds ), 0 );
foreach ( $bismika_terms as $bismika_t ) {
	$bismika_k = (string) get_post_meta( $bismika_t->ID, '_bismika_gloss_group', true );
	if ( isset( $bismika_count[ $bismika_k ] ) ) {
		$bismika_count[ $bismika_k ]++;
	}
}
?>
<!-- wp:group {"className":"bismika-page__head","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-page__head"><!-- wp:heading {"level":1,"className":"bismika-page__title"} --><h1 class="wp-block-heading bismika-page__title"><?php esc_html_e( 'Glossary', 'bismika' ); ?></h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"bismika-page__lead"} --><p class="bismika-page__lead"><?php esc_html_e( 'The words of the debate: what the churches teach, how missionaries argue, and the Islamic terms the answers rest on. Each entry leads to the responses that argue the point.', 'bismika' ); ?></p><!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="bismika-prose bm-index bm-gloss">
<?php if ( ! $bismika_terms ) : ?>
<p class="bm-index__none"><?php esc_html_e( 'The glossary is being written. Come back soon.', 'bismika' ); ?></p>
<?php else : ?>
<div class="bm-index__head">
<div class="bm-index__figures">
<?php foreach ( $bismika_kinds as $bismika_k => $bismika_name ) : ?>
<button type="button" class="bm-index__figure bm-gloss__kind" data-kind="<?php echo esc_attr( $bismika_k ); ?>" aria-pressed="false"><span class="bm-index__num"><?php echo (int) $bismika_count[ $bismika_k ]; ?></span><span class="bm-index__label"><?php echo esc_html( $bismika_name ); ?></span></button>
<?php endforeach; ?>
</div>
<div class="bm-index__find"><label class="screen-reader-text" for="bm-index-q"><?php esc_html_e( 'Find a term', 'bismika' ); ?></label><input id="bm-index-q" class="bm-index__q" type="search" placeholder="<?php esc_attr_e( 'Find a term: Trinity, tahrif, Nicaea…', 'bismika' ); ?>" autocomplete="off"><p class="bm-index__none" hidden><?php esc_html_e( 'No term matches.', 'bismika' ); ?></p></div>
</div>
<section class="bm-index__section">
<nav class="bm-index__letters" aria-label="<?php esc_attr_e( 'Terms by letter', 'bismika' ); ?>">
<?php foreach ( range( 'A', 'Z' ) as $bismika_l ) : ?>
<?php if ( isset( $bismika_groups[ $bismika_l ] ) ) : ?><a href="#glossary-<?php echo esc_attr( strtolower( $bismika_l ) ); ?>"><?php echo esc_html( $bismika_l ); ?></a><?php else : ?><span aria-hidden="true"><?php echo esc_html( $bismika_l ); ?></span><?php endif; ?>
<?php endforeach; ?>
</nav>
<?php foreach ( $bismika_groups as $bismika_l => $bismika_list ) : ?>
<div class="bm-index__group" id="glossary-<?php echo esc_attr( strtolower( $bismika_l ) ); ?>"><span class="bm-index__letter" aria-hidden="true"><?php echo esc_html( $bismika_l ); ?></span>
<dl class="bm-gloss__list">
<?php foreach ( $bismika_list as $bismika_t ) : $bismika_k = (string) get_post_meta( $bismika_t->ID, '_bismika_gloss_group', true ); ?>
<div class="bm-index__item bm-gloss__entry" id="<?php echo esc_attr( $bismika_t->post_name ); ?>" data-kind="<?php echo esc_attr( $bismika_k ); ?>" data-title="<?php echo esc_attr( strtolower( remove_accents( wp_strip_all_tags( $bismika_t->post_title . ' ' . $bismika_t->post_content ) ) ) ); ?>">
<dt class="bm-gloss__term"><a href="<?php echo esc_url( get_permalink( $bismika_t ) ); ?>"><?php echo esc_html( get_the_title( $bismika_t ) ); ?></a><?php if ( isset( $bismika_kinds[ $bismika_k ] ) ) : ?> <span class="bm-gloss__kindtag"><?php echo esc_html( $bismika_kinds[ $bismika_k ] ); ?></span><?php endif; ?></dt>
<dd class="bm-gloss__def"><?php echo wp_kses_post( do_blocks( $bismika_t->post_content ) ); ?></dd>
</div>
<?php endforeach; ?>
</dl>
</div>
<?php endforeach; ?>
</section>
<?php endif; ?>
</div>
<!-- /wp:html -->
