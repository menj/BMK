<?php
/**
 * Title: Home: Watch
 * Slug: bismika/home-videos
 * Categories: bismika
 * Description: A row of the newest videos, linking to the Videos hub. Hidden while there are none.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'bismika_videos_query' ) || ! bismika_videos_on() || ! bismika_opt( 'bismika_videos_home' ) ) {
	return;
}
$videos = bismika_videos_query( array( 'numberposts' => max( 3, min( 16, (int) bismika_opt( 'bismika_videos_home_count' ) ) ) ) );
if ( ! $videos ) {
	return;
}
$hub = get_post_type_archive_link( BISMIKA_VIDEO );
?>
<!-- wp:group {"tagName":"section","className":"bismika-section bismika-home-videos","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-section bismika-home-videos">
<?php
echo bismika_p_head( array( '06', __( 'Heard, not only read', 'bismika' ) ), (string) bismika_opt( 'bismika_videos_home_title' ), (string) bismika_opt( 'bismika_videos_intro' ), __( 'All videos', 'bismika' ), $hub ); // phpcs:ignore WordPress.Security.EscapeOutput
echo '<!-- wp:html -->' . bismika_video_rail( __( 'Newest videos', 'bismika' ), $videos ) . '<!-- /wp:html -->'; // phpcs:ignore WordPress.Security.EscapeOutput
?>
</section>
<!-- /wp:group -->
