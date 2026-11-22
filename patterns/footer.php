<?php
/**
 * Title: Footer
 * Slug: bismika/footer
 * Categories: bismika, footer
 * Block Types: core/template-part/footer
 * Description: Footer (3.0.2): brand and social, About, Subjects, The site; then one bar with the copyright, Donate and back to top. Includes the search overlay.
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
<!-- wp:paragraph {"className":"bismika-footer__name"} --><p class="bismika-footer__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?><span><?php echo esc_html( get_bloginfo( 'description' ) ); ?></span></p><!-- /wp:paragraph -->
<?php if ( $links ) : ?>
<!-- wp:social-links {"iconColor":"bismika-white","iconColorValue":"#ffffff","openInNewTab":true,"size":"has-normal-icon-size","className":"is-style-logos-only bismika-footer__social"} --><ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only bismika-footer__social" aria-label="<?php esc_attr_e( 'Follow us', 'bismika' ); ?>"><?php echo $links; // phpcs:ignore WordPress.Security.EscapeOutput ?></ul><!-- /wp:social-links -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-footer__about","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__about">
<!-- wp:heading {"level":2,"className":"bismika-footer__heading"} --><h2 class="wp-block-heading bismika-footer__heading"><?php esc_html_e( 'About', 'bismika' ); ?></h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"bismika-footer__text"} --><p class="bismika-footer__text"><?php echo wp_kses_post( bismika_opt( 'bismika_footer_description' ) ); ?></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-footer__col bismika-footer__col--subjects","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__col bismika-footer__col--subjects">
<!-- wp:heading {"level":2,"className":"bismika-footer__heading"} --><h2 class="wp-block-heading bismika-footer__heading"><?php esc_html_e( 'Subjects', 'bismika' ); ?></h2><!-- /wp:heading -->
<!-- wp:navigation <?php echo bismika_nav_attrs( 'sections', array( 'className' => 'bismika-nav-sections bismika-footer__sections', 'overlayMenu' => 'never', 'layout' => array( 'type' => 'flex', 'orientation' => 'vertical' ), 'ariaLabel' => __( 'Subjects', 'bismika' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-footer__col bismika-footer__col--site","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__col bismika-footer__col--site">
<!-- wp:heading {"level":2,"className":"bismika-footer__heading"} --><h2 class="wp-block-heading bismika-footer__heading"><?php esc_html_e( 'The site', 'bismika' ); ?></h2><!-- /wp:heading -->
<!-- wp:navigation <?php echo bismika_nav_attrs( 'pages', array( 'className' => 'bismika-nav-pages bismika-footer__pages', 'overlayMenu' => 'never', 'layout' => array( 'type' => 'flex', 'orientation' => 'vertical' ), 'ariaLabel' => __( 'Site pages', 'bismika' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-footer__legal","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__legal">
<!-- wp:paragraph --><p class="bismika-footer__copy"><?php echo wp_kses_post( bismika_opt( 'bismika_copyright' ) ); ?><?php if ( function_exists( 'bismika_consent_mode' ) && '' !== bismika_consent_mode() ) : ?> <span class="bismika-footer__sep" aria-hidden="true">·</span> <a class="bismika-consent-link" href="#cookie-settings" data-bismika-consent-open><?php esc_html_e( 'Cookie settings', 'bismika' ); ?></a><?php endif; ?></p><!-- /wp:paragraph -->
<!-- wp:html -->
<div class="bismika-footer__actions">
<?php if ( $donate ) : ?><a class="bismika-footer__donate" href="<?php echo esc_url( $donate ); ?>" rel="noopener"><?php esc_html_e( 'Donate', 'bismika' ); ?><?php echo bismika_icon( 'donate', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a><?php endif; ?>
<a class="bismika-totop" href="#wp--skip-link--target"><span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'bismika' ); ?></span><?php echo bismika_icon( 'up', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
</div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"bismika/search-overlay"} /-->
