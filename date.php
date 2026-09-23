<?php
get_header();
?>
<?php bismika_breadcrumbs(); ?>
<main id="primary" class="bismika-main">
<div class="bismika-container">
    <?php bismika_archive_header(); ?>
    <div class="bismika-archive-layout">
        <div class="bismika-archive-main">
            <?php get_template_part( 'template-parts/archive-grid' ); ?>
        </div>
        <aside class="bismika-sidebar">
            <p class="bismika-date-helper"><?php esc_html_e( 'Try searching for your interests:', 'bismika' ); ?></p>
            <?php get_search_form(); ?>
            <?php bismika_sidebar_latest( 10 ); ?>
        </aside>
    </div>
</div>
</main>
<?php get_footer(); ?>
