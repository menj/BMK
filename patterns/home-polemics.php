<?php
/**
 * Title: Home: Polemics
 * Slug: bismika/home-polemics
 * Categories: bismika
 * Description: The newest polemical rebuttal as a full-width lead with its headline on the picture, and three cards below.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$tax   = bismika_p_tax( 'polemics' );
$url   = bismika_section_url( 'polemics' );

$lead  = '<!-- wp:group {"tagName":"article","className":"bismika-vg-hero","layout":{"type":"default"}} --><article class="wp-block-group bismika-vg-hero">';
$lead .= bismika_p_image( '21/9', 'bismika-vg-hero__img', 'bismika-featured-large' );
$lead .= '<!-- wp:group {"className":"bismika-vg-hero__text","layout":{"type":"default"}} --><div class="wp-block-group bismika-vg-hero__text">';
$lead .= bismika_p_pill( 'bismika-vg-tags' );
$lead .= bismika_p_title( 3, 'bismika-vg-hero__title' );
$lead .= bismika_p_excerpt( 24, 'bismika-vg-hero__dek' );
$lead .= '<!-- wp:post-author-name {"className":"bismika-vg-by"} /-->';
$lead .= '</div><!-- /wp:group --></article><!-- /wp:group -->';

$item  = '<!-- wp:group {"tagName":"article","className":"bismika-vg-card","layout":{"type":"default"}} --><article class="wp-block-group bismika-vg-card">';
$item .= '<!-- wp:group {"className":"bismika-vg-card__media","layout":{"type":"default"}} --><div class="wp-block-group bismika-vg-card__media">' . bismika_p_image( '16/9', 'bismika-vg-card__img', 'bismika-card' ) . bismika_p_pill( 'bismika-vg-tags' ) . '</div><!-- /wp:group -->';
$item .= bismika_p_title( 3, 'bismika-vg-card__title' );
$item .= bismika_p_excerpt( 18, 'bismika-vg-card__dek' );
$item .= '<!-- wp:post-author-name {"className":"bismika-vg-by"} /-->';
$item .= '</article><!-- /wp:group -->';
?>
<!-- wp:group {"tagName":"section","className":"bismika-section bismika-polemics bismika-vg google-anno-skip","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-section bismika-polemics bismika-vg google-anno-skip">
<!-- wp:group {"className":"bismika-vg-head","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-vg-head"><!-- wp:heading {"className":"bismika-vg-head__title"} --><h2 class="wp-block-heading bismika-vg-head__title"><?php echo esc_html( bismika_section_title( 'polemics' ) ); ?></h2><!-- /wp:heading --></div>
<!-- /wp:group -->
<?php
echo bismika_p_query( array_merge( $tax, array( 'perPage' => 1, 'bismikaCollect' => true ) ), $lead, 'bismika-vg-lead' ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_p_query( array_merge( $tax, array( 'perPage' => 3, 'offset' => 1, 'bismikaCollect' => true ) ), $item, 'bismika-vg-grid' ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_p_button( __( 'All polemical rebuttals', 'bismika' ), $url, 'is-style-pill-outline' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</section>
<!-- /wp:group -->
