<?php
/**
 * Title: Home: Editor's Picks
 * Slug: bismika/home-picks
 * Categories: bismika
 * Description: Editor's Picks on a dark band: sticky posts and the Start here articles, shuffled on each visit (3.0.16).
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'bismika_picks_ids' ) || ! bismika_picks_ids( 1 ) ) {
	return;
}
$count = max( 3, min( 9, (int) bismika_opt( 'bismika_count_picks' ) ) );
$about = (string) bismika_opt( 'bismika_picks_url' );

$item  = '<!-- wp:group {"tagName":"article","className":"bismika-pick","layout":{"type":"default"}} --><article class="wp-block-group bismika-pick">';
$item .= bismika_p_title( 3, 'bismika-pick__title' );
$item .= bismika_p_byline( 'both' );
$item .= '</article><!-- /wp:group -->';
?>
<!-- wp:group {"tagName":"section","className":"bismika-section bismika-picks","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-section bismika-picks">
<!-- wp:group {"className":"bismika-picks__band","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-picks__band">
<?php
echo bismika_p_head( array( '03', __( 'Where every reader begins', 'bismika' ) ), bismika_section_title( 'picks' ), bismika_opt( 'bismika_desc_picks' ), $about ? __( 'About the picks', 'bismika' ) : '', $about ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_p_query( array( 'perPage' => $count, 'bismikaPicks' => true ), $item, 'bismika-picks__grid' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
