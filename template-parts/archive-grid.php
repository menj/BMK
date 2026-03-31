<?php
/**
 * template-parts/archive-grid.php
 * Reusable 3-column archive grid used by archive.php, tag.php, author.php, etc.
 */
if ( have_posts() ) : ?>
<div class="bismika-grid bismika-grid--3col">
    <?php 
    while ( have_posts() ) : 
        the_post(); 
        
        // Skip the first post if it's already shown as Featured
        global $wp_query;
        if ( get_query_var( 'bismika_skip_featured' ) && 0 === $wp_query->current_post ) {
            continue;
        }
        
        get_template_part( 'template-parts/post-card' ); 
    endwhile; 
    ?>
</div>
<?php bismika_pagination(); ?>
<?php else : ?>
<p class="bismika-no-posts"><?php esc_html_e( 'No posts found.', 'bismika' ); ?></p>
<?php endif; ?>
