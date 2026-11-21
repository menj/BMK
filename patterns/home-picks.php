<?php
/**
 * Title: Home: Editor's Picks
 * Slug: bismika/home-picks
 * Categories: bismika
 * Description: Sticky posts on a dark band with outlined numerals. Stick a post to add it.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

if ( ! get_option( 'sticky_posts' ) ) {
	return;
}
$count = max( 3, min( 9, (int) bismika_opt( 'bismika_count_picks' ) ) );
$about = (string) bismika_opt( 'bismika_picks_url' );

$item  = '<!-- wp:group {"tagName":"article","className":"bismika-pick","layout":{"type":"default"}} --><article class="wp-block-group bismika-pick">';
$item .= bismika_p_title( 3, 'bismika-pick__title' );
$item .= bismika_p_byline( 'reading' );
$item .= '</article><!-- /wp:group -->';
?>
<!-- wp:group {"tagName":"section","className":"bismika-section bismika-picks","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-section bismika-picks">
<!-- wp:group {"className":"bismika-picks__band","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-picks__band">
<?php
echo bismika_p_head( '04', bismika_section_title( 'picks' ), bismika_opt( 'bismika_desc_picks' ), $about ? __( 'About the picks', 'bismika' ) : '', $about, 2, 'picks' ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_p_query( array( 'perPage' => $count, 'sticky' => 'only' ), $item, 'bismika-picks__grid' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
