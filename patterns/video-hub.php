<?php
/**
 * Title: Videos: hub and topic pages
 * Slug: bismika/video-hub
 * Categories: bismika
 * Description: The Videos hub (theatre band with the lead video and Up next, a Shorts row, a row per topic) or, on a topic page and on later pages, a grid of every video.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'bismika_video_card' ) ) {
	return;
}
global $wp_query;
$cat_slug = (string) get_query_var( 'category_name' );
$topic    = $cat_slug ? get_category_by_slug( $cat_slug ) : null;
$title    = (string) bismika_opt( 'bismika_videos_title' );
$intro    = (string) bismika_opt( 'bismika_videos_intro' );
$hub_url  = get_post_type_archive_link( BISMIKA_VIDEO );

echo '<!-- wp:html -->';

if ( ! $topic && ! is_paged() ) :
	$lead = bismika_videos_lead();
	$seen = $lead ? array( $lead->ID ) : array();
	$next = $lead ? array_slice( array_values( array_filter( bismika_videos_by_format( bismika_videos_query( array( 'numberposts' => 12, 'exclude' => $seen ) ) )[0] ) ), 0, max( 0, (int) bismika_opt( 'bismika_videos_upnext' ) ) ) : array();
	?>
	<section class="bm-theatre bm-theatre--hub" aria-labelledby="bm-hub-title">
		<div class="bm-wrap">
			<header class="bm-theatre__head">
				<p class="bm-theatre__kicker"><?php esc_html_e( 'Bismika Allahuma', 'bismika' ); ?></p>
				<h1 class="bm-theatre__title" id="bm-hub-title"><?php echo esc_html( $title ); ?></h1>
				<?php if ( $intro ) : ?><p class="bm-theatre__intro"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
			</header>
			<?php if ( $lead ) : ?>
			<div class="bm-theatre__stage<?php echo $next ? ' has-next' : ''; ?>">
				<div class="bm-theatre__lead">
					<?php echo bismika_video_player( $lead, array( 'eager' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<h2 class="bm-theatre__name"><a href="<?php echo esc_url( get_permalink( $lead ) ); ?>"><?php echo esc_html( wp_strip_all_tags( get_the_title( $lead ) ) ); ?></a></h2>
					<?php if ( has_excerpt( $lead ) ) : ?><p class="bm-theatre__summary"><?php echo esc_html( get_the_excerpt( $lead ) ); ?></p><?php endif; ?>
				</div>
				<?php if ( $next ) : ?>
				<aside class="bm-upnext" aria-label="<?php esc_attr_e( 'Up next', 'bismika' ); ?>">
					<p class="bm-upnext__label"><?php esc_html_e( 'Up next', 'bismika' ); ?></p>
					<?php
					foreach ( $next as $p ) {
						$seen[] = $p->ID;
						echo bismika_video_card( $p, 'list' ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
				</aside>
				<?php endif; ?>
			</div>
			<?php else : ?>
			<p class="bm-theatre__empty"><?php esc_html_e( 'The first videos are on their way.', 'bismika' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<div class="bm-wrap bm-rails">
	<?php
	$per    = max( 4, min( 24, (int) bismika_opt( 'bismika_videos_rail' ) ) );
	$shorts = trim( (string) bismika_opt( 'bismika_videos_shorts' ) );
	$latest = bismika_videos_query( array( 'numberposts' => 40 ) );
	list( $wide, $tall ) = bismika_videos_by_format( $latest );
	if ( '' !== $shorts && $tall ) {
		echo bismika_video_rail( $shorts, array_slice( $tall, 0, $per ), '', 'portrait' ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	$fresh = array_values( array_filter( '' !== $shorts ? $wide : $latest, static function ( $p ) use ( $seen ) {
		return ! in_array( $p->ID, $seen, true );
	} ) );
	echo bismika_video_rail( __( 'Latest', 'bismika' ), array_slice( $fresh, 0, $per ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	foreach ( array_slice( bismika_videos_topics(), 0, max( 1, (int) bismika_opt( 'bismika_videos_topics' ) ) ) as $t ) {
		$posts = bismika_videos_query( array( 'numberposts' => $per, 'cat' => $t->term_id ) );
		if ( '' !== $shorts ) {
			$posts = bismika_videos_by_format( $posts )[0];
		}
		echo bismika_video_rail( html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' ), $posts, bismika_videos_topic_url( $t ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	?>
	</div>
	<?php
else :
	$total = (int) $wp_query->found_posts;
	?>
	<div class="bm-wrap bm-topic">
		<nav class="bm-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'bismika' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bismika' ); ?></a> › <a href="<?php echo esc_url( $hub_url ); ?>"><?php echo esc_html( $title ); ?></a><?php echo $topic ? ' › <span aria-current="page">' . esc_html( $topic->name ) . '</span>' : ''; ?></nav>
		<header class="bismika-archive-head">
			<p class="bismika-kicker"><?php echo esc_html( $title ); ?></p>
			<h1 class="bismika-archive-head__title"><?php echo esc_html( $topic ? $topic->name : $title ); ?></h1>
			<?php if ( $topic && $topic->description ) : ?><p class="bismika-archive-head__desc"><?php echo esc_html( $topic->description ); ?></p><?php endif; ?>
			<?php if ( $total ) : ?><p class="bismika-count-pill bismika-count-pill--dark"><?php echo esc_html( sprintf( /* translators: %s: number */ _n( '%s video', '%s videos', $total, 'bismika' ), number_format_i18n( $total ) ) ); ?></p><?php endif; ?>
		</header>
		<div class="bm-vgrid">
			<?php
			foreach ( (array) $wp_query->posts as $p ) {
				echo bismika_video_card( $p ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</div>
		<?php
		$links = paginate_links( array( 'total' => (int) $wp_query->max_num_pages, 'current' => max( 1, (int) get_query_var( 'paged' ) ), 'prev_text' => __( 'Newer', 'bismika' ), 'next_text' => __( 'Older', 'bismika' ), 'mid_size' => 1 ) );
		if ( $links ) {
			echo '<nav class="bismika-pagination bm-pagination" aria-label="' . esc_attr__( 'More videos', 'bismika' ) . '">' . wp_kses_post( $links ) . '</nav>';
		}
		?>
	</div>
	<?php
endif;

echo '<!-- /wp:html -->';
