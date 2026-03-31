<?php
/**
 * home.php — Posts index (shown when WordPress is set to display latest posts).
 */
get_header();
?>
<main id="primary" class="bismika-main">
<div class="bismika-container">
    <div class="bismika-archive-title-row">
        <h1 class="bismika-archive-title"><?php esc_html_e( 'Latest Posts', 'bismika' ); ?></h1>
    </div>
    <div class="bismika-archive-layout">
        <div class="bismika-archive-main">
            <?php get_template_part( 'template-parts/archive-grid' ); ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</div>
</main>
<?php get_footer(); ?>
