<?php
/**
 * Title: Videos: more to watch
 * Slug: bismika/video-more
 * Categories: bismika
 * Description: Rows after a video: more in its topic, then the latest videos.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'bismika_video_rail' ) || ! is_singular( BISMIKA_VIDEO ) ) {
	return;
}
$id   = get_the_ID();
$per  = max( 4, min( 24, (int) bismika_opt( 'bismika_videos_rail' ) ) );
$cat  = function_exists( 'bismika_primary_category' ) ? bismika_primary_category( $id ) : null;
$seen = array( $id );
$out  = '';
if ( $cat ) {
	$same = bismika_videos_query( array( 'numberposts' => $per, 'cat' => $cat->term_id, 'exclude' => $seen ) );
	foreach ( $same as $p ) {
		$seen[] = $p->ID;
	}
	/* translators: %s: topic */
	$out .= bismika_video_rail( sprintf( __( 'More in %s', 'bismika' ), html_entity_decode( $cat->name, ENT_QUOTES, 'UTF-8' ) ), $same, bismika_videos_topic_url( $cat ) );
}
$out .= bismika_video_rail( __( 'Latest videos', 'bismika' ), bismika_videos_query( array( 'numberposts' => $per, 'exclude' => $seen ) ), get_post_type_archive_link( BISMIKA_VIDEO ) );
if ( $out ) {
	echo '<!-- wp:html --><div class="bm-wrap bm-rails bm-rails--after">' . $out . '</div><!-- /wp:html -->'; // phpcs:ignore WordPress.Security.EscapeOutput
}
