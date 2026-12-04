<?php
/**
 * Title: Home: Never miss a response
 * Slug: bismika/home-follow
 * Categories: bismika
 * Description: Channel buttons (from Theme Options, Social) and three promises.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$buttons = array(
	array( bismika_brand_icon( 'telegram', 18 ) . esc_html__( 'Join on Telegram', 'bismika' ), bismika_opt( 'bismika_social_telegram' ), 'is-style-pill-navy' ),
	array( bismika_brand_icon( 'youtube', 18 ) . esc_html__( 'Watch on YouTube', 'bismika' ), bismika_opt( 'bismika_social_youtube' ), 'is-style-pill-red' ),
	array( bismika_brand_icon( 'whatsapp', 18 ) . esc_html__( 'Follow on WhatsApp', 'bismika' ), bismika_opt( 'bismika_social_whatsapp' ), '' ),
);
/* Add as a preferred source on Google (3.0.17, inc/preferred-source.php). */
if ( function_exists( 'bismika_gps_on' ) && bismika_gps_on( 'home' ) ) {
	$buttons[] = array( bismika_gps_g( 14 ) . esc_html__( 'Prefer us on Google', 'bismika' ), bismika_gps_url(), 'is-style-pill-gps' );
}
$has = array_filter( wp_list_pluck( $buttons, 1 ) );
if ( ! $has ) {
	return;
}
// 3.0.227: each promise leads somewhere: the newest rebuttals, the index of
// critics answered, and the editor's channel.
$bm_cat  = get_category_by_slug( 'polemical-rebuttals' );
$bm_hub  = get_page_by_path( 'responses' );
$promises = array(
	array( __( 'New Responses As They Appear', 'bismika' ), __( 'Each new article reaches the channels on the day it is published.', 'bismika' ), 'bell', $bm_cat ? (string) get_category_link( $bm_cat ) : '' ),
	array( __( 'Answers to the Claims in Circulation', 'bismika' ), __( 'When a polemic spreads, the response follows it to the same places.', 'bismika' ), 'megaphone', $bm_hub ? (string) get_permalink( $bm_hub ) : '' ),
	array( __( 'Video Replies from The Muslim Apologist', 'bismika' ), __( 'The editor’s YouTube channel carries the arguments in spoken form.', 'bismika' ), 'video', (string) ( bismika_opt( 'bismika_social_youtube' ) ?: bismika_opt( 'bismika_editor_site' ) ) ),
);
?>
<!-- wp:group {"tagName":"section","className":"bismika-section bismika-follow","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-section bismika-follow">
<!-- wp:group {"className":"bismika-follow__intro","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-follow__intro">
<!-- wp:paragraph {"className":"bismika-kicker"} --><p class="bismika-kicker"><?php esc_html_e( 'Stay with the archive', 'bismika' ); ?></p><!-- /wp:paragraph -->
<!-- wp:heading {"className":"bismika-follow__title"} --><h2 class="wp-block-heading bismika-follow__title"><?php esc_html_e( 'Never Miss a Response.', 'bismika' ); ?></h2><!-- /wp:heading -->
<?php echo bismika_p_buttons( $buttons, 'bismika-follow__buttons' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
<!-- wp:list {"ordered":true,"className":"bismika-follow__list"} -->
<ol class="wp-block-list bismika-follow__list">
<?php foreach ( $promises as $p ) : ?>
<!-- wp:list-item --><li><strong><?php echo empty( $p[3] ) ? esc_html( $p[0] ) : '<a href="' . esc_url( $p[3] ) . '">' . esc_html( $p[0] ) . '</a>'; ?></strong> <span><?php echo esc_html( $p[1] ); ?></span></li><!-- /wp:list-item -->
<?php endforeach; ?>
</ol>
<!-- /wp:list -->
</section>
<!-- /wp:group -->
