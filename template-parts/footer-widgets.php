<?php
/**
 * template-parts/footer-widgets.php
 * Footer — Three-column layout:
 *   Column 1: Logo + site name + tagline
 *   Column 2: About / mission statement
 *   Column 3: Social icons + secondary nav
 *
 * @package Bismika_Allahuma
 * @since   1.5.3
 * @since   1.7.0 Redesigned to 3-column grid
 * @since   1.8.0 Merged SVG social icons from 1.5.x
 */
$logo_url    = BISMIKA_FOOTER_LOGO_URL;
$site_name   = get_bloginfo( 'name' );
$site_desc   = get_bloginfo( 'description' );
$description = bismika_opt( 'bismika_footer_description' );

$socials = [
    'youtube'  => [ bismika_opt( 'bismika_social_youtube' ),  'YouTube',  '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.5 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>' ],
    'facebook' => [ bismika_opt( 'bismika_social_facebook' ), 'Facebook', '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12c0-6.6-5.4-12-12-12S0 5.4 0 12c0 6 4.4 11 10.1 11.9v-8.4H7.1V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.3l-.5 3.5h-2.8v8.4C19.6 23 24 18 24 12z"/></svg>' ],
    'twitter'  => [ bismika_opt( 'bismika_social_twitter' ),  'X',        '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.2 2.25h3.5l-7.6 8.7 9 11.8h-7l-5.5-7.2-6.3 7.2H.8l8.1-9.3L.3 2.25h7.2l5 6.6 5.7-6.6zm-1.2 18.4h1.9L7.1 4.2H5.1l11.9 16.4z"/></svg>' ],
    'telegram' => [ bismika_opt( 'bismika_social_telegram' ), 'Telegram', '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M11.9 0C5.3 0 0 5.4 0 12s5.3 12 11.9 12c6.7 0 12.1-5.4 12.1-12S18.6 0 11.9 0zm5.6 8.2l-1.8 8.7c-.1.6-.5.7-1 .5l-2.8-2.1-1.4 1.3c-.1.2-.3.3-.6.3l.2-2.9 5.2-4.7c.2-.2 0-.3-.3-.1L8.8 13.4l-2.7-.9c-.6-.2-.6-.6.1-.8l10.6-4.1c.5-.2.9.1.7.6z"/></svg>' ],
    'whatsapp' => [ bismika_opt( 'bismika_social_whatsapp' ), 'WhatsApp', '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4l-2-1c-.3-.1-.5-.2-.7.2l-.9 1.1c-.2.2-.3.3-.6.1-.3-.1-1.2-.4-2.2-1.4-.8-.7-1.4-1.6-1.5-1.9-.2-.3 0-.4.1-.6l.4-.4c.1-.1.2-.3.3-.5.1-.2 0-.3 0-.5l-1-2.3c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.1 1.1-1.1 2.7s1.2 3.1 1.3 3.3c.1.2 2.3 3.5 5.5 4.9.8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 2-.8 2.2-1.6.3-.8.3-1.5.2-1.6-.1-.2-.3-.3-.6-.4zM12 21.8c-1.8 0-3.5-.5-5-1.3l-.4-.2-3.6 1 1-3.5-.2-.4A9.8 9.8 0 0 1 12 2.2c5.4 0 9.8 4.4 9.8 9.8 0 5.4-4.4 9.8-9.8 9.8zM12 0C5.4 0 0 5.4 0 12c0 2.1.5 4.1 1.6 5.9L0 24l6.3-1.6C8 23.4 10 24 12 24c6.6 0 12-5.4 12-12S18.6 0 12 0z"/></svg>' ],
    'linkedin' => [ bismika_opt( 'bismika_social_linkedin' ), 'LinkedIn', '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20.4 20.5h-3.6v-5.6c0-1.3 0-3-1.9-3-1.8 0-2.1 1.4-2.1 2.9v5.7H9.4V9h3.4v1.6h.1c.5-.9 1.6-1.9 3.4-1.9 3.6 0 4.3 2.4 4.3 5.5v6.3zM5.3 7.4a2.1 2.1 0 1 1 0-4.2 2.1 2.1 0 0 1 0 4.2zM7.1 20.5H3.5V9h3.6v11.5zM22.2 0H1.8C.8 0 0 .8 0 1.8v20.4c0 1 .8 1.8 1.8 1.8h20.4c1 0 1.8-.8 1.8-1.8V1.8c0-1-.8-1.8-1.8-1.8z"/></svg>' ],
    'reddit'   => [ bismika_opt( 'bismika_social_reddit' ),   'Reddit',   '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0A12 12 0 0 0 12a12 12 0 0 0 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0zm5.01 4.74c.69 0 1.25.56 1.25 1.25a1.25 1.25 0 0 1-1.25 1.25c-.34 0-.65-.14-.87-.37l-2.48.85a.55.55 0 0 0-.02.18c0 .83.42 1.56 1.07 2l-.01.05c0 2.78-3.23 5.03-7.21 5.03S.3 12.72.3 9.95l-.01-.05c.65-.44 1.07-1.17 1.07-2 0-.06 0-.12-.02-.18L3.82 6.87a1.24 1.24 0 0 1-.87.37A1.25 1.25 0 0 1 1.7 5.99c0-.69.56-1.25 1.25-1.25s1.25.56 1.25 1.25c0 .12-.02.24-.06.35l2.3.79C7.24 6 8.52 5.28 10 5.03l.73-2.53a1.5 1.5 0 0 1-.48-1.1c0-.83.67-1.5 1.5-1.5s1.5.67 1.5 1.5a1.5 1.5 0 0 1-1.5 1.5l-.07-.01L11 5.29c1.22.3 2.3.89 3.07 1.68l2.12-.73a1.24 1.24 0 0 1-.06-.35c0-.69.56-1.25 1.25-1.25zM7.27 10.5a1 1 0 0 0-1 1 1 1 0 0 0 1 1 1 1 0 0 0 1-1 1 1 0 0 0-1-1zm5.46 0a1 1 0 0 0-1 1 1 1 0 0 0 1 1 1 0 0 0 1-1zm-4.78 3.37c1.24.89 3.86.89 5.1 0a.24.24 0 0 0-.34-.34c-1.02.73-3.4.73-4.42 0a.24.24 0 0 0-.34.34z"/></svg>' ],
    'pinterest'=> [ bismika_opt( 'bismika_social_pinterest' ), 'Pinterest', '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5C7.5 2.5 2.5 7.5c0 5.2 4.2 9.5 4.2 9.5s4.2-4.2 9.5-9.5c0 2.6-2.1 4.9-4.9 4.9s4.9 2.1 4.9 4.9c0 3.4 2.8 5.3 4.2 5.3 2.8 5.3 1.5 1.5 2.8 3.2 3.2 1.5 1.5-.8 0-1.5-1.5-1.5zm-2.5 0h-1c-.3 0-.5.2-.5.2-.8h2c.3 0 .5-.2.5-.2.8v11c0 .3-.2.5-.2.5-.2.8h2c.3 0 .5-.2.5-.2.8v-11c0-.3 0-.5-.2-.5-.2.8h-2c-.3 0-.5-.2-.5-.2.8v11c0 .3 0 .5-.2.5-.2.8h2c.3 0 .5-.2.5.2.8v-11c0-.3 0-.5-.2-.5-.2.8z"/></svg>' ],
    'threads'  => [ bismika_opt( 'bismika_social_threads' ),   'Threads',   '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c5.5 0 10 4.5 10 4.5S6.5 2 1 2s-4.5 4.5 4.5 4.5S17 10 12 10 10zm0 1.5c0 1.4.1 2.5.3 3.5.3 0 .6-.1 1-.3.2-.6.1-.3 0-1.1-.3-.2-.6-.1-.3 0 1.1.3.2.6.1.3 0zm0 3.5c0 1.9-.1 3.5-.4.4-.6.6-.6 0-.2.4-.8.2-.8 0 0 .2.4.8.2.8 0zm0 6c0 1.1-.9 2-2 .9-2 0 .9-1.9 2-2 2zm-2 0c-1.1 0-2 .9-2 2 0 0 0 1.1.9 2 2zm4 0c0 1.1.9 2 2 2s-.9 2-2 2-2zm0 2c0 1.1.9 2 2 2s-.9 2-2 2-2zm0 2c0 1.1.9 2 2 2s-.9 2-2 2-2zm0 2c0 1.1.9 2 2 2s-.9 2-2 2-2zm0 2c0 1.1.9 2 2 2s-.9 2-2 2-2z"/></svg>' ],
    'mastodon' => [ bismika_opt( 'bismika_social_mastodon' ),  'Mastodon', '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M11.2 2.1c-2.8 0-5.1 2.3-5.1 2.3 0 0 0 2.3-2.3 2.3-2.3 0 0 0 2.3-2.3 2.3-2.3zm2.4 0c1.4 0 2.5 1.1 2.5 1.1 0 0 0 1.1-1.1 1.1-1.1zm0 3.2c0 1.3-.1 2.4-1.1 2.4-1.1 0 0 0 1.1-1.1 1.1-1.1zm0 3.2c0 1.3-.1 2.4-1.1 2.4-1.1 0 0 0 1.1-1.1 1.1-1.1zm0 3.2c0 1.3-.1 2.4-1.1 2.4-1.1 0 0 0 1.1-1.1 1.1-1.1zm8.5 16.1c-1.4 0-2.5 1.2-2.5 1.2 0 0 0 1.2-1.2 1.2-1.2zm0 3.2c0 1.3-.1 2.4-1.1 2.4-1.1 0 0 0 1.1-1.1 1.1-1.1zm0 3.2c0 1.3-.1 2.4-1.1 2.4-1.1 0 0 0 1.1-1.1 1.1-1.1zm0 3.2c0 1.3-.1 2.4-1.1 2.4-1.1 0 0 0 1.1-1.1 1.1-1.1zm0 3.2c0 1.3-.1 2.4-1.1 2.4-1.1 0 0 0 1.1-1.1 1.1-1.1z"/></svg>' ],
    'truth'    => [ bismika_opt( 'bismika_social_truth' ),    'Truth',    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.5 2 2 6.5S2 11 2 11s4 4.5 9 9.5 9.5 4.5 9.5 9.5 4.5 9.5 11 2 11 2s4.5-4.5 9-4.5 9.5-4.5zm0 4c0 1.1-.9 2-2 .9-2 0 .9-1.9 2-2 2zm-2 0c-1.1 0-2 .9-2 2 0 0 0 1.1.9 2 2zm4 0c0 1.1.9 2 2 2s-.9 2-2 2-2zm0 2c0 1.1.9 2 2 2s-.9 2-2 2-2zm0 2c0 1.1.9 2 2 2s-.9 2-2 2-2zm0 2c0 1.1.9 2 2 2s-.9 2-2 2-2zm0 2c0 1.1.9 2 2 2s-.9 2-2 2-2z"/></svg>' ],
];
$has_social = array_filter( $socials, fn( $s ) => ! empty( $s[0] ) );
?>

<div class="bismika-footer-grid bismika-footer-grid--3col">

    <!-- ── Column 1: Branding ── -->
    <div class="bismika-footer-col bismika-footer-col--brand">
        <a class="bismika-footer-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <img src="<?php echo esc_url( $logo_url ); ?>"
                 alt="<?php echo esc_attr( $site_name ); ?>"
                 class="bismika-footer-logo-img"
                 height="64" loading="lazy">
        </a>
        <div class="bismika-footer-brand-text">
            <span class="bismika-footer-site-name"><?php echo esc_html( $site_name ); ?></span>
            <?php if ( $site_desc ) : ?>
            <span class="bismika-footer-site-tagline"><?php echo esc_html( $site_desc ); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- ── Column 2: About / Mission ── -->
    <div class="bismika-footer-col bismika-footer-col--about">
        <h4 class="bismika-footer-col-title"><?php esc_html_e( 'About Bismika Allahuma', 'bismika' ); ?></h4>
        <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
            <?php dynamic_sidebar( 'footer-2' ); ?>
        <?php elseif ( $description ) : ?>
            <p><?php echo wp_kses_post( $description ); ?></p>
        <?php endif; ?>
    </div>

    <!-- ── Column 3: Connect ── -->
    <div class="bismika-footer-col bismika-footer-col--connect">

        <div class="bismika-footer-links-grid">
            <div class="bismika-footer-links-col">
                <h4 class="bismika-footer-links-title"><?php esc_html_e( 'Discover More', 'bismika' ); ?></h4>
                <ul class="bismika-footer-nav-list">
                    <li><a href="<?php echo esc_url( home_url( '/?random=1' ) ); ?>"><?php esc_html_e( 'Random Article', 'bismika' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/?sort=most-commented' ) ); ?>"><?php esc_html_e( 'Most Discussed', 'bismika' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'popular-topics' ) ) ); ?>"><?php esc_html_e( 'Popular Topics', 'bismika' ); ?></a></li>
                    <li><a href="#" class="bismika-glossary-trigger" data-glossary-url="<?php echo esc_url( get_permalink( get_page_by_path( 'glossary' ) ) ); ?>"><?php esc_html_e( 'Glossary', 'bismika' ); ?></a></li>
                </ul>
            </div>
            <div class="bismika-footer-links-col bismika-footer-links-col--bordered">
                <h4 class="bismika-footer-links-title bismika-footer-links-title--quick"><?php esc_html_e( 'Quick Links', 'bismika' ); ?></h4>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer_pages',
                    'menu_class'     => 'bismika-footer-nav-list',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ] );
                ?>
            </div>
        </div>

        <?php if ( $has_social ) : ?>
        <ul class="bismika-footer-social">
            <?php foreach ( $socials as $key => [ $url, $label, $icon ] ) : ?>
                <?php if ( $url ) : ?>
                <li>
                    <a href="<?php echo esc_url( $url ); ?>"
                       aria-label="<?php echo esc_attr( $label ); ?>"
                       target="_blank" rel="noopener noreferrer">
                        <?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?>
                    </a>
                </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

    </div>

</div>
