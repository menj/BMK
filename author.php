<?php
/**
 * author.php — Author archive
 * Professional author archive template with comprehensive author information.
 */
get_header();
$author = get_queried_object();
?>
<?php bismika_breadcrumbs(); ?>
<main id="primary" class="bismika-main">
<div class="bismika-container">
    <div class="bismika-author-box">
        <?php echo get_avatar( $author->ID, 80, '', '', [ 'class' => 'bismika-author-avatar' ] ); ?>
        <div class="bismika-author-info">
            <h1 class="bismika-author-name"><?php echo esc_html( $author->display_name ); ?></h1>
            <?php if ( $author->description ) : ?>
            <p class="bismika-author-bio"><?php echo esc_html( $author->description ); ?></p>
            <?php endif; ?>
        </div>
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
