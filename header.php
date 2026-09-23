<?php
/**
 * header.php — Site <head>, opening body, and full header structure.
 *
 * The header consists of three visual rows:
 *   Row 1: Topbar strip (#4267b2 blue) — topbar menu + optional Support button
 *   Row 2: Branding row — bg-site.avif tiling pattern, logo, site name, search
 *   Row 3: Primary navigation — white bar with menu, search icon, mobile toggle
 *
 * Below the header is the sticky header (#151515 dark) which appears on scroll.
 * Sticky behaviour is handled by theme.js.
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.4.0 Added Support button, search icon in nav
 * @since   1.5.1 Full annotation pass
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<script>
/* Apply saved dark/light preference BEFORE first paint — prevents flash */
(function(){try{var s=localStorage.getItem('bismika-theme');if(s==='dark'){document.documentElement.setAttribute('data-theme','dark')}}catch(e){}})();

/* Bulletproof event delegation — works even if TT25 rebuilds the DOM */
document.addEventListener('click', function(e) {
    /* Dark mode toggle */
    var toggle = e.target.closest('.bismika-theme-toggle');
    if (toggle) {
        e.preventDefault();
        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        var newTheme = isDark ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', newTheme);
        try { localStorage.setItem('bismika-theme', newTheme); } catch(ex) {}
        /* Update ALL toggle icons on page */
        document.querySelectorAll('.bismika-theme-toggle').forEach(function(t) {
            t.setAttribute('aria-label', newTheme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
            t.innerHTML = newTheme === 'dark'
                ? '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>'
                : '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
        });
        return;
    }
    /* Search toggle */
    var searchBtn = e.target.closest('.bismika-nav-search-toggle');
    if (searchBtn) {
        e.preventDefault();
        var overlay = document.getElementById('bismika-search-overlay');
        if (overlay) {
            overlay.classList.add('is-open');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            var input = overlay.querySelector('.bismika-search-input');
            if (input) setTimeout(function(){ input.focus(); }, 100);
        }
        return;
    }
    /* Search close */
    var closeBtn = e.target.closest('.bismika-search-close');
    if (closeBtn) {
        var ov = document.getElementById('bismika-search-overlay');
        if (ov) { ov.classList.remove('is-open'); ov.setAttribute('aria-hidden','true'); document.body.style.overflow=''; }
        return;
    }
});
</script>
<?php wp_head(); ?>

<!-- Organization + WebSite Schema for SEO -->
<?php
if ( bismika_should_output_schema() ) :
    $social_urls = bismika_get_social_urls();
    $org_schema = [
        '@context'     => 'https://schema.org',
        '@type'        => 'Organization',
        'name'         => get_bloginfo( 'name' ),
        'url'          => home_url( '/' ),
        'logo'         => BISMIKA_LOGO_URL,
        'description'  => get_bloginfo( 'description' ),
        'foundingDate' => '2003',
        'knowsAbout'   => [ 'Muslim Apologetics', 'Comparative Religion', 'Muslim-Christian Dialogue', 'Biblical Studies', 'Quranic Studies' ],
    ];
    if ( ! empty( $social_urls ) ) {
        $org_schema['sameAs'] = $social_urls;
    }
    $website_schema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'WebSite',
        'name'            => get_bloginfo( 'name' ),
        'url'             => home_url( '/' ),
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => home_url( '/?s={search_term_string}' ),
            'query-input' => 'required name=search_term_string',
        ],
    ];
    ?>
    <script type="application/ld+json">
    <?php echo wp_json_encode( $org_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
    
    </script>
    <script type="application/ld+json">
    <?php echo wp_json_encode( $website_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); ?>
    
    </script>
<?php endif; ?>

</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip to content link — accessibility best practice -->
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'bismika' ); ?></a>

<div id="page" class="bismika-site">

<header id="masthead" class="bismika-header">

    <!-- ── Row 1: Topbar strip (#4267b2) ───────────────────────
         Left: topbar menu (theme_location = 'topbar') -->
    <div class="bismika-topbar">
        <div class="bismika-container bismika-topbar-inner">
            <span class="bismika-topbar-left">
                <?php wp_nav_menu( [ 'theme_location' => 'topbar', 'menu_class' => 'bismika-topbar-menu', 'container' => false, 'depth' => 1, 'fallback_cb' => false ] ); ?>
            </span>
        </div>
    </div>

    <!-- ── Row 2: Branding ─────────────────────────────────────
         Background: bg-site.avif bundled in assets/images/
         Content: logo (site-branding.php), site name, header search -->
    <?php $bg = esc_url( BISMIKA_HEADER_BG ); ?>
    <div class="bismika-branding-row" style="background-image:url('<?php echo esc_url( $bg ); ?>');background-repeat:repeat;">
        <div class="bismika-container">
            <?php get_template_part( 'template-parts/site-branding' ); ?>
        </div>
    </div>

    <!-- ── Row 3: Primary navigation (white, uppercase) ────────
         Contains: wp_nav_menu, search icon, search dropdown, mobile toggle -->
    <div class="bismika-nav-row">
        <div class="bismika-container">
            <?php get_template_part( 'template-parts/primary-nav' ); ?>
        </div>
    </div>

</header>

<!-- ── Sticky header (#151515 dark, appears on scroll) ──────────
     Uses the 'sticky' menu location (original menu ID 1261).
     Visibility controlled by theme.js: adds .is-sticky class on scroll. -->
<div id="bismika-sticky-header" class="bismika-sticky-header" aria-hidden="true" inert>
    <div class="bismika-container bismika-sticky-inner">
        <a class="bismika-sticky-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
        <nav class="bismika-sticky-nav">
            <?php wp_nav_menu( [ 'theme_location' => 'sticky', 'menu_class' => 'bismika-menu bismika-menu--sticky', 'container' => false, 'fallback_cb' => false ] ); ?>
        </nav>
        <?php /* Mobile-only burger toggle in sticky header — gives scrolled users
                 access to navigation. Hidden on desktop via CSS. */ ?>
        <button class="bismika-sticky-burger bismika-menu-toggle"
                aria-controls="primary-menu"
                aria-expanded="false"
                aria-label="<?php esc_attr_e( 'Toggle navigation', 'bismika' ); ?>">
            <span class="bismika-burger-bar"></span>
            <span class="bismika-burger-bar"></span>
            <span class="bismika-burger-bar"></span>
        </button>
    </div>
</div>

<!-- Main content area begins -->
<div id="content" class="bismika-content-area">
