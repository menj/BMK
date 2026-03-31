<?php
get_header();
?>
<?php bismika_breadcrumbs(); ?>
<main id="primary" class="bismika-main">
<div class="bismika-container">
    <?php bismika_archive_header(); ?>
    <?php get_search_form(); ?>
    <div class="bismika-archive-layout">
        <div class="bismika-archive-main">
            <?php get_template_part( 'template-parts/archive-grid' ); ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</div>
</main>
<?php get_footer(); ?>
