<?php
/**
 * template-parts/site-branding.php
 * Logo + site name + tagline.
 * Header logo: assets/images/logo-header.avif (bundled)
 *
 * @since 1.8.2 Removed header search (consolidated to nav bar search icon)
 * @since 2.4.4 Added Donate / Support button with heartbeat animation
 */
$site_name = get_bloginfo( 'name' );
$site_desc = get_bloginfo( 'description' );
?>
<div class="bismika-branding-inner">

    <div class="bismika-logo">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="bismika-logo-link">
            <img
                src="<?php echo esc_url( BISMIKA_LOGO_URL ); ?>"
                alt="<?php echo esc_attr( $site_name ); ?>"
                class="bismika-logo-img"
                height="110"
                width="110"
                fetchpriority="high"
            >
        </a>
    </div>

    <div class="bismika-branding-text">
        <div class="bismika-site-name-wrap">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="bismika-branding-link">
                <span class="bismika-site-name"><?php echo esc_html( $site_name ); ?></span>
            </a>
            <?php $seasonal = bismika_opt( 'bismika_seasonal_icon' ); ?>
            <?php if ( 'ramadan' === $seasonal ) : ?>
            <img src="<?php echo esc_url( BISMIKA_URI . '/assets/images/seasonal/ramadan.png' ); ?>" alt="" aria-hidden="true" class="bismika-seasonal-icon" width="64" height="64" loading="eager">
            <?php elseif ( 'eid-fitri' === $seasonal ) : ?>
            <img src="<?php echo esc_url( BISMIKA_URI . '/assets/images/seasonal/eid-fitri.png' ); ?>" alt="" aria-hidden="true" class="bismika-seasonal-icon" width="64" height="64" loading="eager">
            <?php elseif ( 'hijri' === $seasonal ) : ?>
            <img src="<?php echo esc_url( BISMIKA_URI . '/assets/images/seasonal/hijri.png' ); ?>" alt="" aria-hidden="true" class="bismika-seasonal-icon" width="64" height="64" loading="eager">
            <?php endif; ?>
        </div>
        <?php if ( $site_desc ) : ?>
        <span class="bismika-site-tagline"><?php echo esc_html( $site_desc ); ?></span>
        <?php endif; ?>
    </div>

      <?php
      /* Support button — URL set in Appearance → Theme Options → Header.
       * Shows nothing when no URL is configured. */
      $branding_support_url = bismika_opt( 'bismika_support_url' );
      if ( $branding_support_url ) : ?>
      <div class="bismika-branding-donate">
          <a class="bismika-support-btn"
             href="<?php echo esc_url( $branding_support_url ); ?>"
             target="_blank"
             rel="noopener noreferrer">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
              <?php esc_html_e( 'Support', 'bismika' ); ?>
          </a>
      </div>
      <?php endif; ?>
  
</div>
