<?php
/**
 * Title: Home: Polemics
 * Slug: bismika/home-polemics
 * Categories: bismika
 * Description: The newest polemical rebuttal in a panel, with a numbered list of the ones before it.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$tax   = bismika_p_tax( 'polemics' );
$url   = bismika_section_url( 'polemics' );
$count = max( 3, min( 10, (int) bismika_opt( 'bismika_count_polemics' ) ) );

$lead  = '<!-- wp:group {"tagName":"article","className":"bismika-lead","layout":{"type":"default"}} --><article class="wp-block-group bismika-lead">';
$lead .= bismika_p_image( '16/9', 'bismika-lead__img', 'bismika-featured-large' );
$lead .= bismika_p_title( 3, 'bismika-lead__title' );
$lead .= bismika_p_excerpt( 26, 'bismika-lead__excerpt' );
$lead .= '<!-- wp:group {"className":"bismika-byline bismika-lead__meta","layout":{"type":"flex","flexWrap":"wrap"}} --><div class="wp-block-group bismika-byline bismika-lead__meta"><!-- wp:post-date {"className":"bismika-byline__date"} /-->' . bismika_p_pill( 'bismika-byline__term' ) . bismika_p_reading( 'bismika-byline__time' ) . '</div><!-- /wp:group -->';
$lead .= '</article><!-- /wp:group -->';

$item  = '<!-- wp:group {"tagName":"article","className":"bismika-numbered__item","layout":{"type":"default"}} --><article class="wp-block-group bismika-numbered__item">';
$item .= bismika_p_title( 3, 'bismika-numbered__title' );
$item .= bismika_p_byline( 'date' );
$item .= '</article><!-- /wp:group -->';
?>
<!-- wp:group {"tagName":"section","className":"bismika-section bismika-polemics google-anno-skip","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-section bismika-polemics google-anno-skip">
<!-- wp:group {"className":"bismika-polemics__panel","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-polemics__panel">
<?php
echo bismika_p_head( '', bismika_section_title( 'polemics' )); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_p_query( array_merge( $tax, array( 'perPage' => 1, 'bismikaCollect' => true ) ), $lead, 'bismika-polemics__lead' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-polemics__list","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-polemics__list">
<?php
echo bismika_p_query( array_merge( $tax, array( 'perPage' => $count, 'offset' => 1, 'bismikaCollect' => true ) ), $item, 'bismika-numbered' ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_p_button( __( 'All polemical rebuttals', 'bismika' ), $url, 'is-style-pill-outline' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
