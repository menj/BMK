<?php
/**
 * Title: Home: The Latest
 * Slug: bismika/home-latest
 * Categories: bismika
 * Description: The newest articles across every subject, skipping those already shown above.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$count = max( 3, min( 12, (int) bismika_opt( 'bismika_count_latest' ) ) );
$blog  = (int) get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : bismika_page_url( 'sitemap' );
?>
<!-- wp:group {"tagName":"section","anchor":"bismika-latest","className":"bismika-section bismika-latest","layout":{"type":"default"}} -->
<section id="bismika-latest" class="wp-block-group bismika-section bismika-latest">
<?php
echo bismika_p_head( array( '04', __( 'Fresh from the desk', 'bismika' ) ), bismika_section_title( 'latest' ), bismika_opt( 'bismika_desc_latest' ), $blog ? __( 'View all articles', 'bismika' ) : '', $blog ); // phpcs:ignore WordPress.Security.EscapeOutput
echo bismika_p_query( array( 'perPage' => $count, 'bismikaExclude' => true, 'bismikaCollect' => true ), bismika_p_card( 'icons', 26 ), 'bismika-grid bismika-grid--3' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
</section>
<!-- /wp:group -->
