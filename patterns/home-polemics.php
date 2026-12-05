<?php
/**
 * Title: Home: Polemics
 * Slug: bismika/home-polemics
 * Categories: bismika
 * Description: The newest polemical rebuttal beside a list of four with square thumbnails.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$tax   = bismika_p_tax( 'polemics' );
$url   = bismika_section_url( 'polemics' );

$lead  = '<!-- wp:group {"tagName":"article","className":"bismika-pf-lead","layout":{"type":"default"}} --><article class="wp-block-group bismika-pf-lead">';
$lead .= '<!-- wp:group {"className":"bismika-pf-media","layout":{"type":"default"}} --><div class="wp-block-group bismika-pf-media">' . bismika_p_image( '16/9', 'bismika-pf-img', 'bismika-featured-large' ) . bismika_p_pill( 'bismika-pf-tag' ) . '</div><!-- /wp:group -->';
$lead .= bismika_p_title( 3, 'bismika-pf-lead__title' );
$lead .= bismika_p_excerpt( 26, 'bismika-pf-dek' );
$lead .= '<!-- wp:group {"className":"bismika-pf-by","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group bismika-pf-by"><!-- wp:post-date {"format":"j F Y"} /-->' . bismika_p_reading( 'bismika-pf-time' ) . '</div><!-- /wp:group -->';
$lead .= '</article><!-- /wp:group -->';

$item  = '<!-- wp:group {"tagName":"article","className":"bismika-pf-row","layout":{"type":"default"}} --><article class="wp-block-group bismika-pf-row">';
$item .= bismika_p_image( '4/3', 'bismika-pf-thumb', 'bismika-card' );
$item .= '<!-- wp:group {"className":"bismika-pf-row__text","layout":{"type":"default"}} --><div class="wp-block-group bismika-pf-row__text">' . bismika_p_pill( 'bismika-pf-label' ) . bismika_p_title( 3, 'bismika-pf-row__title' ) . bismika_p_excerpt( 16, 'bismika-pf-row__dek' );
$item .= '<!-- wp:group {"className":"bismika-pf-by","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group bismika-pf-by"><!-- wp:post-date {"format":"j F Y"} /--></div><!-- /wp:group --></div><!-- /wp:group -->';
$item .= '</article><!-- /wp:group -->';
?>
<!-- wp:group {"tagName":"section","className":"bismika-section bismika-polemics bismika-pf google-anno-skip","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-section bismika-polemics bismika-pf google-anno-skip">
<?php echo bismika_p_head( array( '02', __( 'The claims, answered', 'bismika' ) ), bismika_section_title( 'polemics' ), __( 'Each charge against Islam, taken up and answered from the sources.', 'bismika' ), __( 'All rebuttals', 'bismika' ), $url ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- wp:group {"className":"bismika-pf-body","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-pf-body">
<?php
echo bismika_p_query( array_merge( $tax, array( 'perPage' => 1, 'bismikaCollect' => true ) ), $lead, 'bismika-pf-leadlist' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
<!-- wp:group {"className":"bismika-pf-side","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-pf-side">
<?php
echo bismika_p_query( array_merge( $tax, array( 'perPage' => 4, 'offset' => 1, 'bismikaCollect' => true ) ), $item, 'bismika-pf-list' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
