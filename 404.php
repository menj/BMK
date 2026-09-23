<?php
/**
 * 404 — Professional 404 error page template.
 * "Page not found" title, helper text, search form, back-home button, latest articles.
 */

get_header();
?>

<?php bismika_breadcrumbs(); ?>
<main id="primary" class="bismika-main bismika-404">
<div class="bismika-container bismika-404-inner">

    <h1 class="bismika-404-title"><?php esc_html_e( 'Page not found', 'bismika' ); ?></h1>

    <p class="bismika-404-text">
        <?php esc_html_e(
            'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.',
            'bismika'
        ); ?>
    </p>

    <?php get_search_form(); ?>

    <a class="bismika-btn bismika-btn--primary bismika-404-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        &larr; <?php esc_html_e( 'Back to Home', 'bismika' ); ?>
    </a>

    <hr class="bismika-section-divider">

    <?php bismika_sidebar_latest( 10 ); ?>

</div><!-- .bismika-container -->
</main>

<?php get_footer(); ?>
