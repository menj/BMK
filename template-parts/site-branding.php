<?php
/**
 * template-parts/site-branding.php
 * Logo + site name + tagline.
 * Header logo: assets/images/logo-header.avif (bundled)
 *
 * @since 1.8.2 Removed header search (consolidated to nav bar search icon)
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
            <img src="<?php echo esc_url( BISMIKA_URI . '/assets/images/seasonal/ramadan.png' ); ?>" alt="" aria-hidden="true" class="bismika-seasonal-icon" width="64" height="64">
            <?php elseif ( 'eid-fitri' === $seasonal ) : ?>
            <img src="<?php echo esc_url( BISMIKA_URI . '/assets/images/seasonal/eid-fitri.png' ); ?>" alt="" aria-hidden="true" class="bismika-seasonal-icon" width="64" height="64">
            <?php elseif ( 'hijri' === $seasonal ) : ?>
            <img src="<?php echo esc_url( BISMIKA_URI . '/assets/images/seasonal/hijri.png' ); ?>" alt="" aria-hidden="true" class="bismika-seasonal-icon" width="64" height="64">
            <?php endif; ?>
        </div>
        <?php if ( $site_desc ) : ?>
        <span class="bismika-site-tagline"><?php echo esc_html( $site_desc ); ?></span>
        <?php endif; ?>
    </div>

</div>
