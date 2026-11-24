<?php
/**
 * Title: Footer
 * Slug: bismika/footer
 * Categories: bismika, footer
 * Block Types: core/template-part/footer
 * Description: Footer (3.0.2; social marks 3.0.15): brand and social, About, Subjects, The site; then one bar with the copyright, Donate and back to top. Includes the search overlay.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

/* Profiles from Theme Options, Social, drawn with the theme's own marks (assets/images/social/, 3.0.15). */
$networks = array( 'youtube' => 'YouTube', 'telegram' => 'Telegram', 'whatsapp' => 'WhatsApp', 'reddit' => 'Reddit', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'twitter' => 'X', 'threads' => 'Threads', 'mastodon' => 'Mastodon', 'pinterest' => 'Pinterest', 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'bluesky' => 'Bluesky', 'substack' => 'Substack', 'medium' => 'Medium', 'discord' => 'Discord', 'spotify' => 'Spotify', 'soundcloud' => 'SoundCloud', 'academia' => 'Academia.edu' );
$links  = '';
$credit = false;
foreach ( $networks as $key => $label ) {
	$url  = (string) bismika_opt( 'bismika_social_' . $key );
	$mark = '' !== $url ? bismika_brand_icon( $key, 20 ) : '';
	if ( '' !== $mark ) {
		/* translators: %s: network name, such as YouTube */
		$links .= '<li class="wp-social-link bismika-social__item bismika-social__item--' . esc_attr( $key ) . '"><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener me" aria-label="' . esc_attr( sprintf( __( 'Bismika Allahuma on %s', 'bismika' ), $label ) ) . '" title="' . esc_attr( $label ) . '">' . $mark . '</a></li>';
		$credit = $credit || bismika_brand_needs_credit( $key );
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
<!-- wp:group {"className":"bismika-footer__mark","layout":{"type":"default"}} --><div class="wp-block-group bismika-footer__mark">
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"bismika-footer__logo"} --><figure class="wp-block-image size-full bismika-footer__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( BISMIKA_LOGO_URL ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"/></a></figure><!-- /wp:image -->
<!-- wp:paragraph {"className":"bismika-footer__name"} --><p class="bismika-footer__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?><span><?php echo bismika_keep_hyphenated( esc_html( get_bloginfo( 'description' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></span></p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
<?php if ( $links ) : ?>
<!-- wp:html --><ul class="bismika-footer__social bismika-social" aria-label="<?php esc_attr_e( 'Follow us', 'bismika' ); ?>"><?php echo $links; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts above. ?></ul><!-- /wp:html -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bismika-footer__about","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-footer__about">
<!-- wp:heading {"level":2,"className":"bismika-footer__heading"} --><h2 class="wp-block-heading bismika-footer__heading"><?php esc_html_e( 'About Bismika Allahuma', 'bismika' ); ?></h2><!-- /wp:heading -->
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
<!-- wp:paragraph --><p class="bismika-footer__copy"><?php echo bismika_keep_hyphenated( wp_kses_post( bismika_opt( 'bismika_copyright' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- kses above. ?><?php if ( function_exists( 'bismika_consent_mode' ) && '' !== bismika_consent_mode() ) : ?> <span class="bismika-footer__sep" aria-hidden="true">·</span> <a class="bismika-consent-link" href="#cookie-settings" data-bismika-consent-open><?php esc_html_e( 'Cookie settings', 'bismika' ); ?></a><?php endif; ?><?php if ( $credit ) : ?> <span class="bismika-footer__sep" aria-hidden="true">·</span> <span class="bismika-footer__credit"><?php esc_html_e( 'LinkedIn icon: Font Awesome, CC BY 4.0', 'bismika' ); ?></span><?php endif; ?></p><!-- /wp:paragraph -->
<!-- wp:html -->
<div class="bismika-footer__actions">
<?php foreach ( bismika_action_links() as $a ) : /* The masthead's three buttons (3.0.16). */ ?><a class="bismika-footer__donate bismika-footer__action bismika-footer__action--<?php echo esc_attr( $a[2] ); ?>" href="<?php echo esc_url( $a[1] ); ?>"<?php echo 'donate' === $a[2] ? ' rel="noopener"' : ''; ?>><?php echo esc_html( $a[0] ); ?><?php echo bismika_icon( $a[2], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a><?php endforeach; ?>
<a class="bismika-totop" href="#wp--skip-link--target"><span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'bismika' ); ?></span><?php echo bismika_icon( 'up', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
</div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"bismika/search-overlay"} /-->
