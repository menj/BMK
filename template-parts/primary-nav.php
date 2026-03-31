<?php
/**
 * template-parts/primary-nav.php — Primary navigation row
 *
 * Used inside header.php (Row 3: white nav bar).
 * Contains:
 *   1. wp_nav_menu() — Primary Navigation menu
 *   2. Search icon toggle — opens desktop search dropdown
 *   3. Desktop search dropdown — absolute-positioned form
 *   4. Mobile search bar — full-width form visible when burger menu is open
 *   5. Mobile hamburger toggle — 3-bar button for small screens
 *
 * The search icon toggle and mobile menu toggle are handled by
 * theme.js event listeners — no inline onclick attributes.
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.4.0 Added search icon + dropdown
 * @since   1.4.2 Added mobile search bar, removed inline onclick
 * @since   1.5.1 Full annotation; confirmed JS-only toggle
 */
?>
<nav id="primary-navigation" class="bismika-primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'bismika' ); ?>">

    <?php
    /* Primary menu — theme_location 'primary' assigned in inc/setup.php.
     * Falls back to wp_page_menu() if no menu is assigned. */
    wp_nav_menu( [
        'theme_location' => 'primary',
        'menu_id'        => 'primary-menu',
        'menu_class'     => 'bismika-menu bismika-primary-menu',
        'container'      => false,
        'fallback_cb'    => 'wp_page_menu',
    ] );
    ?>

    <!-- Desktop: search icon toggle (opens dropdown below nav bar) -->
    <!-- NOTE: No inline onclick — toggling handled by theme.js -->
    <button type="button" class="bismika-nav-search-toggle" aria-label="<?php esc_attr_e( 'Search', 'bismika' ); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    </button>

      <!-- Light/dark mode toggle — default: moon shown (click to switch to dark) -->
      <button type="button" class="bismika-theme-toggle" aria-label="<?php esc_attr_e( 'Switch to dark mode', 'bismika' ); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      </button>

    <!-- Full-Screen Search Overlay (Modernist-Minimalist) -->
    <div id="bismika-search-overlay" class="bismika-search-overlay" aria-hidden="true">
        <button type="button" class="bismika-search-close" aria-label="<?php esc_attr_e( 'Close search', 'bismika' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="bismika-search-overlay__content">
            <form role="search" method="get" class="bismika-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <label class="screen-reader-text"><?php esc_html_e( 'Search for articles...', 'bismika' ); ?></label>
                <input type="search" class="bismika-search-input" 
                       placeholder="<?php esc_attr_e( 'Type your search and press enter...', 'bismika' ); ?>" 
                       value="<?php echo esc_attr( get_search_query() ); ?>" name="s" autocomplete="off">
                <p class="bismika-search-hint"><?php esc_html_e( 'Press ESC to close', 'bismika' ); ?></p>
            </form>
        </div>
    </div>

    <!-- Mobile: hamburger toggle (3-bar icon) -->
    <button class="bismika-menu-toggle" aria-controls="primary-menu" aria-expanded="false">
        <span class="bismika-burger"></span>
        <span class="bismika-burger"></span>
        <span class="bismika-burger"></span>
        <span class="screen-reader-text"><?php esc_html_e( 'Menu', 'bismika' ); ?></span>
    </button>

    <!-- Mobile: full-width search bar (visible when burger menu is open, hidden on desktop) -->
    <div class="bismika-mobile-search">
        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="search" placeholder="<?php esc_attr_e( 'Search articles&hellip;', 'bismika' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" class="bismika-mobile-search-field">
            <button type="submit" class="bismika-mobile-search-btn" aria-label="<?php esc_attr_e( 'Search', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
        </form>
    </div>

</nav>
