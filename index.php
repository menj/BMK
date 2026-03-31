<?php get_header(); ?>

<main id="primary" class="bismika-main">
<div class="bismika-container">
<div class="bismika-archive-layout">
<div class="bismika-archive-main">

<?php if ( have_posts() ) : ?>
    <?php if ( is_home() && ! is_front_page() ) : ?>
    <div class="bismika-archive-title-row">
        <h1 class="bismika-archive-title"><?php esc_html_e( 'Latest Posts', 'bismika' ); ?></h1>
    </div>
    <?php endif; ?>
    <div class="bismika-grid bismika-grid--3col">
    <?php while ( have_posts() ) : the_post(); ?>
        <?php get_template_part( 'template-parts/post-card' ); ?>
    <?php endwhile; ?>
    </div>
    <?php the_posts_pagination( [
        'mid_size'  => 2,
        'prev_text' => '&larr; ' . __( 'Previous', 'bismika' ),
        'next_text' => __( 'Next', 'bismika' ) . ' &rarr;',
    ] ); ?>
<?php else : ?>
    <p><?php esc_html_e( 'No posts found.', 'bismika' ); ?></p>
<?php endif; ?>

</div>
<?php get_sidebar(); ?>
</div>
</div>
</main>

<?php get_footer(); ?>
