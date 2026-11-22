<?php
/**
 * Title: Masthead
 * Slug: bismika/masthead
 * Categories: bismika, header
 * Block Types: core/template-part/header
 * Description: Original masthead: blue strip, tiled band with logo, title and tagline, DONATE, CONTRIBUTE and CONTACT, and the section menu.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$donate   = (string) bismika_opt( 'bismika_support_url' );
$seasonal = (string) bismika_opt( 'bismika_seasonal_icon' );

/* DONATE, then CONTRIBUTE and CONTACT (3.0.14): label, link, icon, class. */
$actions = array();
if ( $donate ) {
	$actions[] = array( __( 'Donate', 'bismika' ), $donate, 'donate', 'bismika-donate' );
}
if ( bismika_opt( 'bismika_masthead_more' ) ) {
	$contribute = (string) bismika_opt( 'bismika_contribute_url' );
	if ( '' === $contribute ) {
		$contribute = bismika_page_url( 'contribute-and-donate' );
	}
	if ( '' === $contribute ) {
		$contribute = bismika_contact_url();
	}
	$actions[] = array( __( 'Contribute', 'bismika' ), $contribute, 'contribute', 'bismika-action--contribute' );
	$actions[] = array( __( 'Contact', 'bismika' ), bismika_contact_url(), 'contact', 'bismika-action--contact' );
}
?>
<!-- wp:group {"tagName":"div","className":"bismika-masthead","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-masthead">
<!-- wp:group {"className":"bismika-masthead__band","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-masthead__band">
<!-- wp:group {"className":"bismika-masthead__brand","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-masthead__brand">
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"bismika-masthead__logo"} --><figure class="wp-block-image size-full bismika-masthead__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( BISMIKA_LOGO_URL ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"/></a></figure><!-- /wp:image -->
<!-- wp:group {"className":"bismika-masthead__titles","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-masthead__titles">
<!-- wp:site-title {"level":0,"className":"bismika-masthead__title"} /-->
<!-- wp:site-tagline {"className":"bismika-masthead__tagline"} /-->
</div>
<!-- /wp:group -->
<?php if ( $seasonal && file_exists( BISMIKA_DIR . '/assets/images/seasonal/' . sanitize_file_name( $seasonal ) . '.png' ) ) : ?>
<!-- wp:image {"sizeSlug":"full","className":"bismika-masthead__seasonal"} --><figure class="wp-block-image size-full bismika-masthead__seasonal"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/seasonal/' . sanitize_file_name( $seasonal ) . '.png' ) ); ?>" alt=""/></figure><!-- /wp:image -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<?php if ( $actions ) : ?>
<!-- wp:buttons {"className":"bismika-actions bismika-actions--band"} --><div class="wp-block-buttons bismika-actions bismika-actions--band">
<?php foreach ( $actions as $a ) : ?>
<!-- wp:button {"className":"bismika-action <?php echo esc_attr( $a[3] ); ?>"} --><div class="wp-block-button bismika-action <?php echo esc_attr( $a[3] ); ?>"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $a[1] ); ?>"<?php echo 'donate' === $a[2] ? ' rel="noopener"' : ''; ?>><span class="bismika-action__label"><?php echo esc_html( $a[0] ); ?></span><?php echo bismika_icon( $a[2], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></div><!-- /wp:button -->
<?php endforeach; ?>
</div><!-- /wp:buttons -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"tagName":"nav","className":"bismika-navband","ariaLabel":"<?php esc_attr_e( 'Sections', 'bismika' ); ?>","layout":{"type":"default"}} -->
<nav class="wp-block-group bismika-navband" aria-label="<?php esc_attr_e( 'Sections', 'bismika' ); ?>">
<!-- wp:navigation <?php echo bismika_nav_attrs( 'primary', array( 'className' => 'bismika-nav-primary', 'overlayMenu' => 'mobile', 'overlayBackgroundColor' => 'bismika-dark', 'overlayTextColor' => 'bismika-white', 'hasIcon' => true, 'icon' => 'menu', 'layout' => array( 'type' => 'flex', 'justifyContent' => 'center', 'flexWrap' => 'nowrap' ), 'ariaLabel' => __( 'Sections', 'bismika' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> /-->
<?php if ( $actions ) : ?>
<!-- wp:buttons {"className":"bismika-donate-wrap bismika-actions bismika-actions--bar"} --><div class="wp-block-buttons bismika-donate-wrap bismika-actions bismika-actions--bar">
<?php foreach ( $actions as $a ) : ?>
<!-- wp:button {"className":"bismika-action <?php echo esc_attr( $a[3] ); ?>"} --><div class="wp-block-button bismika-action <?php echo esc_attr( $a[3] ); ?>"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $a[1] ); ?>"<?php echo 'donate' === $a[2] ? ' rel="noopener"' : ''; ?>><span class="bismika-action__label"><?php echo esc_html( $a[0] ); ?></span><?php echo bismika_icon( $a[2], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></div><!-- /wp:button -->
<?php endforeach; ?>
</div><!-- /wp:buttons -->
<?php endif; ?>
<!-- wp:html -->
<a class="bismika-search-toggle" href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" aria-controls="bismika-search" aria-expanded="false"><span class="screen-reader-text"><?php esc_html_e( 'Search', 'bismika' ); ?></span><?php echo bismika_icon( 'search', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
<!-- /wp:html -->
</nav>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
