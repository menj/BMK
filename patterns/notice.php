<?php
/**
 * Title: Notice page
 * Slug: bismika/notice
 * Categories: bismika
 * Description: Error and maintenance notice in the Kapitan portal: 404 on the live site; 400, 401, 403, 500, 502 and 503 in the saved notice pages.
 * Inserter: no
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */
defined( 'ABSPATH' ) || exit;

$code   = function_exists( 'bismika_notice_current' ) ? bismika_notice_current() : '404';
$notice = bismika_notice_text( $code );
$live   = '404' === $code && ! bismika_notice_capturing();
?>
<!-- wp:html -->
<section class="bismika-notice bismika-notice--<?php echo esc_attr( $notice['family'] ); ?>" aria-labelledby="bismika-notice-title">
	<div class="bismika-notice__portal">
		<div class="bismika-notice__crest">
			<img class="bismika-notice__seal" src="<?php echo esc_url( BISMIKA_URI . '/assets/images/closing-mark.svg' ); ?>" alt="" width="54" height="54">
			<p class="bismika-notice__code"><span><?php echo esc_html( $notice['label'] ); ?></span> <?php echo esc_html( $notice['number'] ); ?></p>
		</div>
		<div class="bismika-notice__body">
			<p class="bismika-kicker bismika-notice__kicker"><?php echo esc_html( $notice['kicker'] ); ?></p>
			<?php
			$pick = bismika_notice_capturing() ? 0 : wp_rand( 0, count( $notice['quips'] ) - 1 );
			foreach ( $notice['quips'] as $i => $quip ) :
				?>
				<div class="bismika-notice__quip" data-quip<?php echo $i === $pick ? '' : ' hidden'; ?>>
					<<?php echo $i === $pick ? 'h1 id="bismika-notice-title"' : 'h2'; ?> class="bismika-notice__title"><?php echo esc_html( $quip[0] ); ?></<?php echo $i === $pick ? 'h1' : 'h2'; ?>>
					<p class="bismika-notice__text"><?php echo esc_html( $quip[1] ); ?></p>
				</div>
			<?php endforeach; ?>
			<?php if ( '' !== $notice['when'] ) : ?>
				<p class="bismika-notice__when"><?php echo esc_html( $notice['when'] ); ?></p>
			<?php endif; ?>
			<?php if ( $notice['ref'] ) : ?>
				<p class="bismika-notice__ref" data-bismika-ref><?php esc_html_e( 'Reference', 'bismika' ); ?> <code>{{BISMIKA_REF}}</code></p>
			<?php endif; ?>
			<?php if ( $notice['search'] ) : ?>
				<form class="bismika-notice__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="bismika-notice-s"><?php esc_html_e( 'Search the archive', 'bismika' ); ?></label>
					<input id="bismika-notice-s" type="search" name="s" placeholder="<?php esc_attr_e( 'Search by claim, verse, title or critic…', 'bismika' ); ?>">
					<button type="submit"><?php esc_html_e( 'Search', 'bismika' ); ?></button>
				</form>
			<?php endif; ?>
			<div class="bismika-notice__actions">
				<?php foreach ( $notice['actions'] as $action ) : ?>
					<a class="bismika-notice__btn<?php echo $action[2] ? ' is-primary' : ''; ?>" href="<?php echo '' === $action[1] ? '' : esc_url( $action[1] ); ?>"><?php echo esc_html( $action[0] ); ?></a>
				<?php endforeach; ?>
			</div>
			<?php if ( $notice['follow'] ) : ?>
				<p class="bismika-notice__follow"><?php esc_html_e( 'Updates while the site is away:', 'bismika' ); ?>
					<?php foreach ( $notice['follow'] as $label => $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" rel="noopener"><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
<!-- /wp:html -->
<?php if ( $live ) : ?>
<!-- wp:shortcode -->[bismika_more_writer]<!-- /wp:shortcode -->
<!-- wp:pattern {"slug":"bismika/related"} /-->
<?php endif; ?>
