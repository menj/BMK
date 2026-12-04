<?php
/**
 * Title: Home: Opinions | Editorial (hero)
 * Slug: bismika/home-oped
 * Categories: bismika
 * Description: The newest opinion piece as a full-bleed hero, with the next three beside it.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$tax  = bismika_p_tax( 'opinions' );
$url  = bismika_section_url( 'opinions' );
$side = max( 1, min( 6, (int) bismika_opt( 'bismika_count_opinions' ) ) );
$term = bismika_section_term( 'opinions' );

/* Every piece here is an opinion piece, so the pill names the section. */
$label_pill = static function ( $class ) use ( $term, $url ) {
	$name = $term ? html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ) : __( 'Op-Ed', 'bismika' );
	return '<!-- wp:paragraph {"className":"wp-block-post-terms is-style-primary ' . esc_attr( $class ) . '"} --><p class="wp-block-post-terms is-style-primary ' . esc_attr( $class ) . '"><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></p><!-- /wp:paragraph -->';
};

$hero  = '<!-- wp:cover {"useFeaturedImage":true,"dimRatio":0,"isUserOverlayColor":true,"minHeight":560,"contentPosition":"bottom left","className":"bismika-hero","layout":{"type":"default"}} -->';
$hero .= '<div class="wp-block-cover has-custom-content-position is-position-bottom-left bismika-hero" style="min-height:560px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">';
$hero .= $label_pill( 'bismika-hero__pill' );
$hero .= bismika_p_title( 3, 'bismika-hero__title' );
$hero .= bismika_p_excerpt( 26, 'bismika-hero__excerpt' );
$hero .= '<!-- wp:group {"className":"bismika-hero__actions","layout":{"type":"flex","flexWrap":"wrap"}} --><div class="wp-block-group bismika-hero__actions">';
$hero .= '<!-- wp:read-more {"content":"' . esc_attr__( 'Read the Article', 'bismika' ) . '","className":"bismika-hero__read"} /-->';
$hero .= bismika_p_button( __( 'More Opinions', 'bismika' ), $url, 'is-style-pill-outline bismika-hero__more' );
$hero .= bismika_p_byline( 'date-reading', 'bismika-byline bismika-hero__meta' );
$hero .= '</div><!-- /wp:group -->';
$hero .= '</div></div><!-- /wp:cover -->';

$row  = '<!-- wp:group {"tagName":"article","className":"bismika-row","layout":{"type":"default"}} --><article class="wp-block-group bismika-row">';
$row .= bismika_p_image( '1/1', 'bismika-row__img', 'bismika-thumb' );
$row .= '<!-- wp:group {"className":"bismika-row__body","layout":{"type":"default"}} --><div class="wp-block-group bismika-row__body">';
$row .= $label_pill( 'bismika-kicker-term' );
$row .= bismika_p_title( 3, 'bismika-row__title' );
$row .= bismika_p_excerpt( 16, 'bismika-row__excerpt' );
$row .= bismika_p_byline( 'date' );
$row .= '</div><!-- /wp:group --></article><!-- /wp:group -->';
?>
<!-- wp:group {"tagName":"section","className":"bismika-section bismika-oped","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-section bismika-oped">
<?php echo bismika_p_head( array( '01', __( 'The debate today', 'bismika' ) ), bismika_section_title( 'opinions' ), bismika_opt( 'bismika_desc_opinions' ), __( 'All opinions', 'bismika' ), $url ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- wp:group {"className":"bismika-oped__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-oped__grid">
<?php
echo bismika_p_query( array_merge( $tax, array( 'perPage' => 1, 'bismikaCollect' => true ) ), $hero, 'bismika-oped__lead' ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_p_query( array_merge( $tax, array( 'perPage' => $side, 'offset' => 1, 'bismikaCollect' => true ) ), $row, 'bismika-oped__side' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
