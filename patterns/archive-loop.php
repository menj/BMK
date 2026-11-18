<?php
/**
 * Title: Archive grid
 * Slug: bismika/archive-loop
 * Categories: bismika
 * Description: The page's articles: a wide lead card, then a three-column grid, then page numbers.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$after  = '<!-- wp:query-pagination {"className":"bismika-pagination","layout":{"type":"flex","justifyContent":"center"}} -->';
$after .= '<!-- wp:query-pagination-previous {"label":"' . esc_attr__( 'Newer', 'bismika' ) . '"} /--><!-- wp:query-pagination-numbers {"midSize":1} /--><!-- wp:query-pagination-next {"label":"' . esc_attr__( 'Older', 'bismika' ) . '"} /-->';
$after .= '<!-- /wp:query-pagination -->';
$after .= bismika_p_no_results( is_search() ? __( 'Nothing in the archive matches that search. Try a shorter phrase, a verse reference or the name of a critic.', 'bismika' ) : __( 'No articles here yet.', 'bismika' ) );

echo bismika_p_query( array( 'inherit' => true, 'perPage' => 13 ), bismika_p_archive_card(), 'bismika-archive-grid', 'bismika-archive', $after ); // phpcs:ignore WordPress.Security.EscapeOutput
