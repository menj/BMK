<?php
/**
 * Title: Search overlay
 * Slug: bismika/search-overlay
 * Categories: bismika
 * Description: Full-screen search dialog opened by the masthead search button or the / key.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$chips = '';
foreach ( array( 'islam', 'muhammad', 'quran', 'hadith', 'christianity', 'jesus', 'bible', 'polemics', 'history', 'opinions' ) as $key ) {
	$term = bismika_section_term( $key );
	if ( $term ) {
		$label  = 'opinions' === $key ? __( 'Op-Ed', 'bismika' ) : bismika_section_title( $key );
		$chips .= '<!-- wp:list-item --><li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $label ) . '</a></li><!-- /wp:list-item -->';
	}
}
$card  = '<!-- wp:group {"tagName":"article","className":"bismika-overlay-card","layout":{"type":"default"}} --><article class="wp-block-group bismika-overlay-card">';
$card .= bismika_p_pill( 'bismika-kicker-term' );
$card .= bismika_p_title( 3, 'bismika-overlay-card__title' );
$card .= bismika_p_byline( 'date-reading' );
$card .= '</article><!-- /wp:group -->';
?>
<!-- wp:group {"anchor":"bismika-search","className":"bismika-overlay","layout":{"type":"default"}} -->
<div id="bismika-search" class="wp-block-group bismika-overlay">
<!-- wp:group {"className":"bismika-overlay__top","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group bismika-overlay__top">
<!-- wp:paragraph {"className":"bismika-overlay__brand"} --><p class="bismika-overlay__brand"><img src="<?php echo esc_url( BISMIKA_LOGO_CIRCLE_URL ); ?>" alt="" width="52" height="52" loading="lazy" decoding="async"/><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></p><!-- /wp:paragraph -->
<!-- wp:html --><button type="button" class="bismika-overlay__close" data-bismika-close><span class="screen-reader-text"><?php esc_html_e( 'Close search', 'bismika' ); ?></span><?php echo bismika_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button><!-- /wp:html -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-overlay__body","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-overlay__body">
<!-- wp:heading {"className":"bismika-overlay__title"} --><h2 class="wp-block-heading bismika-overlay__title"><?php esc_html_e( 'Search the Archive', 'bismika' ); ?></h2><!-- /wp:heading -->
<!-- wp:search {"label":"<?php esc_attr_e( 'Search the archive', 'bismika' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search by claim, verse, title or critic…', 'bismika' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'bismika' ); ?>","className":"bismika-search-pill bismika-overlay__search"} /-->
<!-- wp:paragraph {"className":"bismika-overlay__hint"} --><p class="bismika-overlay__hint"><?php esc_html_e( 'Press Esc to close. Press / to open search from any page.', 'bismika' ); ?></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bismika-overlay__label"} --><p class="bismika-overlay__label"><?php esc_html_e( 'Browse a subject', 'bismika' ); ?></p><!-- /wp:paragraph -->
<!-- wp:list {"className":"bismika-chips"} --><ul class="wp-block-list bismika-chips"><?php echo $chips; // phpcs:ignore WordPress.Security.EscapeOutput ?></ul><!-- /wp:list -->
<!-- wp:paragraph {"className":"bismika-overlay__label"} --><p class="bismika-overlay__label"><?php esc_html_e( 'Latest responses', 'bismika' ); ?></p><!-- /wp:paragraph -->
<?php echo bismika_p_query( array( 'perPage' => 4 ), $card, 'bismika-overlay__grid' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
