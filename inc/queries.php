<?php
/**
 * inc/queries.php — Custom WP_Query helpers for homepage sections.
 *
 * Provides reusable query and rendering functions for the portal-style
 * homepage (front-page.php):
 *
 *   - bismika_cat_query()        — Simple category query with offset support
 *   - bismika_render_section()   — Full section: title + featured post + grid
 *   - bismika_render_topic_row() — Compact 4-column topic grid (title + links)
 *
 * All queries use no_found_rows=true for performance (no pagination needed
 * on homepage sections).
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.5.0 Category IDs from Theme Options instead of hardcoded
 * @since   1.5.1 Full annotation pass
 * @since   1.5.2 Fixed: topic row now shows author+category+thumbnail per AI mockup
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Return a WP_Query for a given category ID with optional offset.
 *
 * Used for sidebar panels and split-layout sections on the homepage.
 *
 * @param int $cat_id  Category term ID.
 * @param int $count   Number of posts to fetch.
 * @param int $offset  Number of posts to skip (for "remaining" queries).
 * @return WP_Query
 */
function bismika_cat_query( $cat_id, $count = 4, $offset = 0 ) {
    return new WP_Query( [
        'cat'                 => $cat_id,
        'posts_per_page'      => $count,
        'offset'              => $offset,
        'no_found_rows'       => true,   // Skip pagination counting — perf optimization
        'post_status'         => 'publish',
        'ignore_sticky_posts' => true,   // Don't let stickies break section layout
    ] );
}

/**
 * Render a complete homepage section: title + featured post + grid.
 *
 * Layout:
 *   [Section Title with blue underline]
 *   [Featured first post — large image, excerpt, READ MORE]
 *   [Grid of remaining posts — compact cards]
 *
 * @param string $title     Section heading text.
 * @param int    $cat_id    Category term ID. 0 = any category.
 * @param int    $count     Total posts to show (1 featured + rest in grid).
 * @param int    $grid_cols CSS grid columns class suffix (2 or 3).
 */
function bismika_render_section( $title, $cat_id = 0, $count = 4, $grid_cols = 3 ) {
    $query_args = [
        'posts_per_page'      => $count,
        'no_found_rows'       => true,
        'post_status'         => 'publish',
        'ignore_sticky_posts' => true,
    ];
    if ( $cat_id > 0 ) $query_args['cat'] = $cat_id;

    $q = new WP_Query( $query_args );
    if ( ! $q->have_posts() ) return;

    /* Section title with blue underline accent */
    bismika_section_title( $title );

    $is_first = true;
    $grid_items = [];

    while ( $q->have_posts() ) :
        $q->the_post();
        if ( $is_first ) {
            // First post: featured card (large image + excerpt)
            get_template_part( 'template-parts/post-card-featured' );
            $is_first = false;
        } else {
            // Remaining posts: collect for grid output
            ob_start();
            bismika_post_card( null, [ 'show_excerpt' => false ] );
            $grid_items[] = ob_get_clean();
        }
    endwhile;
    wp_reset_postdata();

    /* Output grid of remaining posts */
    if ( ! empty( $grid_items ) ) {
        echo '<div class="bismika-grid bismika-grid--' . (int) $grid_cols . 'col">';
        echo implode( '', $grid_items );
        echo '</div>';
    }
}

/**
 * Render a compact 4-column topic section (no featured post — just title + links).
 *
 * Used for the homepage topic rows (Row 1: Islam / Christianity / History / Bible;
 * Row 2: Allah (God) / Muhammad / Qur'an / Hadith).
 * Each column shows a section title and a list of post titles with dates.
 *
 * @param array $sections Array of [ 'title' => string, 'cat_id' => int, 'count' => int ]
 */
function bismika_render_topic_row( $sections, $columns = 4 ) {
    $col_class = $columns === 5 ? 'bismika-topic-grid--5col' : 'bismika-topic-grid--4col';
    echo '<div class="bismika-topic-grid ' . esc_attr( $col_class ) . '">';
    foreach ( $sections as $sec ) {
        $q = bismika_cat_query( $sec['cat_id'], $sec['count'] ?? 5 );
        if ( ! $q->have_posts() ) { echo '<div class="bismika-topic-col"></div>'; continue; }
        echo '<div class="bismika-topic-col">';
        bismika_section_title( $sec['title'], 'h4', 'bismika-section-title--sm' );
        $total_posts = $q->post_count;
        $i = 0;
        while ( $q->have_posts() ) : $q->the_post();
            $i++;
            // Last item gets the featured template with large thumbnail
            if ( $i === $total_posts ) {
                get_template_part( 'template-parts/topic-item-featured' );
            } else {
                get_template_part( 'template-parts/topic-item' );
            }
        endwhile;
        wp_reset_postdata();
        echo '</div>';
    }
    echo '</div>';
}
