<?php
/**
 * Title: Footer
 * Slug: bismika/footer
 * Categories: bismika, footer
 * Block Types: core/template-part/footer
 * Description: Original footer: logo and social, About, section links, page bar, copyright. Includes the search overlay.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$networks = array(
	'youtube'   => 'youtube',
	'telegram'  => 'telegram',
	'whatsapp'  => 'whatsapp',
	'reddit'    => 'reddit',
	'linkedin'  => 'linkedin',
	'facebook'  => 'facebook',
	'twitter'   => 'x',
	'threads'   => 'threads',
	'mastodon'  => 'mastodon',
	'pinterest' => 'pinterest',
);
$links = '';
foreach ( $networks as $key => $service ) {
	$url = (string) bismika_opt( 'bismika_social_' . $key );
	if ( '' !== $url ) {
		$links .= '<!-- wp:social-link {"url":"' . esc_url( $url ) . '","service":"' . $service . '"} /-->';
	}
}
$donate = (string) bismika_opt( 'bismika_support_url' );
?>
<!-- wp:group {"tagName":"div","className":"bismika-footer","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer">
<!-- wp:group {"className":"bismika-footer__main","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__main">
<!-- wp:group {"className":"bismika-footer__brand","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__brand">
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"bismika-footer__logo"} --><figure class="wp-block-image size-full bismika-footer__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( BISMIKA_LOGO_CIRCLE_URL ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"/></a></figure><!-- /wp:image -->
<?php if ( $links ) : ?>
<!-- wp:paragraph {"className":"bismika-footer__follow"} --><p class="bismika-footer__follow"><?php esc_html_e( 'Follow us on:', 'bismika' ); ?></p><!-- /wp:paragraph -->
<!-- wp:social-links {"iconColor":"bismika-white","iconColorValue":"#ffffff","openInNewTab":true,"size":"has-normal-icon-size","className":"is-style-logos-only bismika-footer__social"} --><ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only bismika-footer__social"><?php echo $links; // phpcs:ignore WordPress.Security.EscapeOutput ?></ul><!-- /wp:social-links -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-footer__about","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__about">
<!-- wp:heading {"level":2,"className":"bismika-footer__heading"} --><h2 class="wp-block-heading bismika-footer__heading"><?php echo bismika_icon( 'about', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( sprintf( /* translators: %s: site name */ __( 'About %s', 'bismika' ), get_bloginfo( 'name' ) ) ); ?></span></h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"bismika-footer__text"} --><p class="bismika-footer__text"><?php echo wp_kses_post( bismika_opt( 'bismika_footer_description' ) ); ?></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:navigation <?php echo bismika_nav_attrs( 'sections', array( 'className' => 'bismika-nav-sections bismika-footer__sections', 'overlayMenu' => 'never', 'layout' => array( 'type' => 'flex', 'orientation' => 'vertical' ), 'ariaLabel' => __( 'Subjects', 'bismika' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__bar">
<!-- wp:navigation <?php echo bismika_nav_attrs( 'pages', array( 'className' => 'bismika-nav-pages bismika-footer__pages', 'overlayMenu' => 'never', 'layout' => array( 'type' => 'flex', 'justifyContent' => 'space-between', 'flexWrap' => 'wrap' ), 'ariaLabel' => __( 'Site pages', 'bismika' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> /-->
<?php if ( $donate ) : ?>
<!-- wp:html -->
<a class="bismika-footer__donate" href="<?php echo esc_url( $donate ); ?>" rel="noopener"><?php esc_html_e( 'Donate', 'bismika' ); ?><?php echo bismika_icon( 'donate', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
<!-- /wp:html -->
<?php endif; ?>
<!-- wp:html -->
<a class="bismika-totop" href="#wp--skip-link--target"><span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'bismika' ); ?></span><?php echo bismika_icon( 'up', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-footer__legal","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__legal">
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><?php echo wp_kses_post( bismika_opt( 'bismika_copyright' ) ); ?><?php if ( function_exists( 'bismika_consent_mode' ) && '' !== bismika_consent_mode() ) : ?> <span class="bismika-footer__sep" aria-hidden="true">·</span> <a class="bismika-consent-link" href="#cookie-settings" data-bismika-consent-open><?php esc_html_e( 'Cookie settings', 'bismika' ); ?></a><?php endif; ?></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"bismika/search-overlay"} /-->
