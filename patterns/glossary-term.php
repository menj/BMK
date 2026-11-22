<?php
/**
 * Title: Glossary term
 * Slug: bismika/glossary-term
 * Categories: bismika
 * Description: One glossary term (3.0.2): its kind, the term, the definition and further reading, and the way back to the glossary.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$bismika_kinds = array(
	'doctrine'  => __( 'Christian doctrine', 'bismika' ),
	'scripture' => __( 'The Bible and its text', 'bismika' ),
	'mission'   => __( 'Missions and polemic', 'bismika' ),
	'islam'     => __( 'The Islamic answer', 'bismika' ),
);
$bismika_k    = (string) get_post_meta( get_the_ID(), '_bismika_gloss_group', true );
$bismika_back = get_post_type_archive_link( 'glossary' );
?>
<!-- wp:group {"className":"bismika-page__head bismika-gloss-term__head","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-page__head bismika-gloss-term__head">
<?php if ( isset( $bismika_kinds[ $bismika_k ] ) ) : ?>
<!-- wp:paragraph {"className":"bismika-kicker"} --><p class="bismika-kicker"><?php echo esc_html( $bismika_kinds[ $bismika_k ] ); ?></p><!-- /wp:paragraph -->
<?php endif; ?>
<!-- wp:post-title {"level":1,"className":"bismika-page__title"} /-->
</div>
<!-- /wp:group -->
<!-- wp:post-content {"className":"bismika-prose bismika-page__content bismika-gloss-term__body","layout":{"type":"default"}} /-->
<!-- wp:paragraph {"className":"bismika-gloss-term__back"} --><p class="bismika-gloss-term__back"><a href="<?php echo esc_url( $bismika_back . '#' . get_post_field( 'post_name' ) ); ?>">← <?php esc_html_e( 'Every term in the glossary', 'bismika' ); ?></a></p><!-- /wp:paragraph -->
