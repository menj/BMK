<?php
/**
 * Title: Videos: theatre band
 * Slug: bismika/video-theatre
 * Categories: bismika
 * Description: The video page's player in a dark band, with the title, date, length, source, summary and the article the video goes with.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'bismika_video_player' ) || ! is_singular( BISMIKA_VIDEO ) ) {
	return;
}
$post    = get_post();
$src     = bismika_video_source( $post );
$len     = bismika_video_length( $post );
$cat     = function_exists( 'bismika_primary_category' ) ? bismika_primary_category( $post->ID ) : null;
$article = (int) get_post_meta( $post->ID, '_bismika_video_article', true );
$article = ( $article && 'publish' === get_post_status( $article ) ) ? $article : 0;
$hub     = get_post_type_archive_link( BISMIKA_VIDEO );
echo '<!-- wp:html -->';
?>
<section class="bm-theatre bm-theatre--single<?php echo ( $src && 'portrait' === $src['format'] ) ? ' is-portrait' : ''; ?>">
	<div class="bm-wrap">
		<nav class="bm-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'bismika' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bismika' ); ?></a> › <a href="<?php echo esc_url( $hub ); ?>"><?php echo esc_html( bismika_opt( 'bismika_videos_title' ) ); ?></a><?php if ( $cat ) : ?> › <a href="<?php echo esc_url( bismika_videos_topic_url( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php endif; ?></nav>
		<div class="bm-theatre__screen">
			<?php
			$player = ( $src && empty( $src['gone'] ) ) ? bismika_video_player( $post, array( 'eager' => true ) ) : '';
			echo $player ? $player : '<p class="bm-theatre__empty">' . esc_html__( 'This video is no longer available from its host.', 'bismika' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</div>
		<header class="bm-theatre__info">
			<?php if ( $cat ) : ?><p class="bm-theatre__kicker"><a href="<?php echo esc_url( bismika_videos_topic_url( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></p><?php endif; ?>
			<h1 class="bm-theatre__title"><?php echo esc_html( wp_strip_all_tags( get_the_title() ) ); ?></h1>
			<p class="bm-theatre__meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php if ( $len ) : ?> · <span><?php echo esc_html( $len ); ?></span><?php endif; ?>
				<?php if ( $src && ! empty( $src['author'] ) ) : ?> · <span><?php echo esc_html( $src['author'] ); ?></span><?php endif; ?>
			</p>
			<?php if ( has_excerpt() ) : ?><p class="bm-theatre__summary"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			<?php if ( $article ) : ?>
			<p class="bm-theatre__actions"><a class="bm-btn" href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php esc_html_e( 'Read the article', 'bismika' ); ?></a> <span class="bm-theatre__article"><?php echo esc_html( wp_strip_all_tags( get_the_title( $article ) ) ); ?></span></p>
			<?php endif; ?>
		</header>
	</div>
</section>
<?php
echo '<!-- /wp:html -->';
