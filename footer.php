<?php
/**
 * footer.php — Site footer and closing HTML.
 *
 * Structure:
 *   1. Footer main — 2-column grid (brand + about)
 *   2. Footer pages nav — standalone pages bar above legal notice
 *   3. Footer copyright bar — dark navy, split left/right
 *   4. Closing #page div, wp_footer(), </body>, </html>
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.5.3 Redesigned to 2-column grid; secondary pages nav bar added
 * @since   1.8.0 Merged 3-column footer from v1.7.0
 */
?>
</div><!-- #content .bismika-content-area -->

<footer id="colophon" class="bismika-footer">

    <!-- Footer main: 2-column grid (logo/social + about) -->
    <div class="bismika-footer-main">
        <div class="bismika-container">
            <?php get_template_part( 'template-parts/footer-widgets' ); ?>
        </div>
    </div>

    <!-- Footer pages nav bar: standalone pages links above legal -->
    <nav class="bismika-footer-pages-nav" aria-label="<?php esc_attr_e( 'Pages navigation', 'bismika' ); ?>">
        <div class="bismika-container bismika-footer-pages-nav__inner">
            <?php
            wp_nav_menu( [
                'theme_location' => 'footer_secondary',
                'menu_class'     => 'bismika-footer-pages-nav__list',
                'container'      => false,
                'depth'          => 1,
                'fallback_cb'    => false,
            ] );
            ?>
        </div>
    </nav>

    <!-- Footer copyright bar: dark background, split left/right -->
    <div class="bismika-footer-copyright">
        <div class="bismika-container">
            <p>
                <?php
                $copyright = bismika_opt( 'bismika_copyright' );
                if ( $copyright ) {
                    echo wp_kses_post( $copyright );
                } else {
                    echo '&copy; 2003&ndash;' . gmdate( 'Y' ) . ' ' . esc_html( get_bloginfo( 'name' ) ) . ': Muslim Responses to Anti-Islam Polemics. ' . esc_html__( 'All rights reserved.', 'bismika' );
                }
                ?>
            </p>
            <?php
            $legal = bismika_opt( 'bismika_legal_notice' );
            $legal_text = $legal ? wp_kses_post( $legal ) : esc_html__( 'Independent &amp; Non-Sponsored', 'bismika' );
            ?>
            <p class="bismika-footer-copyright__legal"><?php echo $legal_text; // phpcs:ignore ?></p>
        </div>
    </div>

</footer>

</div><!-- #page .bismika-site -->
<?php wp_footer(); ?>
</body>
</html>
