<?php
/**
 * category.php — Category archive template
 *
 * Layout: featured first post + 3-column grid + sidebar
 * Professional category archive template with comprehensive layout.
 *
 * The sidebar shows either:
 *   - sidebar-category widget area (if populated), or
 *   - Auto-generated "In: [category]" list + latest articles
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.5.1 Fixed unescaped category_description() XSS risk
 */

get_header();
$current_cat = get_queried_object();
?>
<?php bismika_breadcrumbs(); ?>
<main id="primary" class="bismika-main">
<div class="bismika-container">

    <!-- Archive title + optional category description -->
    <div class="bismika-archive-title-row">
        <h1 class="bismika-archive-title"><?php single_cat_title(); ?></h1>
        <?php
        /* category_description() returns HTML with <p> tags.
         * Use wp_kses_post() to allow safe HTML but prevent XSS.
         * Fixed in v1.5.1 — was previously output unescaped. */
        $cat_desc = category_description();
        if ( $cat_desc ) {
            echo '<div class="bismika-archive-desc">' . wp_kses_post( $cat_desc ) . '</div>';
        }
        ?>
    </div>

    <div class="bismika-archive-layout">
        <div class="bismika-archive-main">
            <?php if ( have_posts() ) : ?>

                <!-- First post: featured card (large image + excerpt) -->
                <?php the_post(); ?>
                <?php get_template_part( 'template-parts/post-card-featured' ); ?>

                <!-- Remaining posts: 3-column grid -->
                <?php if ( have_posts() ) : ?>
                <div class="bismika-grid bismika-grid--3col">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php get_template_part( 'template-parts/post-card' ); ?>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>

                <?php wp_reset_postdata(); ?>
                <?php bismika_pagination(); ?>

            <?php else : ?>
                <p class="bismika-no-posts"><?php esc_html_e( 'No posts found in this category.', 'bismika' ); ?></p>
            <?php endif; ?>
        </div>

        <!-- Sidebar: widget area or auto-generated content -->
        <aside class="bismika-sidebar">
            <?php if ( is_active_sidebar( 'sidebar-category' ) ) : ?>
                <?php dynamic_sidebar( 'sidebar-category' ); ?>
            <?php else : ?>
                <?php if ( $current_cat ) : ?>
                <div class="bismika-sidebar-widget">
                    <h3 class="bismika-sidebar-title"><?php printf( __( 'In: %s', 'bismika' ), esc_html( $current_cat->name ) ); ?></h3>
                    <?php
                    // Reuse the already-executed main query posts instead of running
                    // a second WP_Query for the same category — eliminates a duplicate DB hit.
                    global $wp_query;
                    $sidebar_posts = $wp_query->posts;
                    if ( ! empty( $sidebar_posts ) ) : ?>
                    <ul class="bismika-sidebar-list">
                        <?php foreach ( array_slice( $sidebar_posts, 0, 8 ) as $sp ) : ?>
                        <li>
                            <a href="<?php echo esc_url( get_permalink( $sp->ID ) ); ?>"><?php echo esc_html( $sp->post_title ); ?></a>
                            <span class="bismika-sidebar-date"><?php echo esc_html( get_the_date( '', $sp->ID ) ); ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php bismika_sidebar_latest( 8 ); ?>
            <?php endif; ?>
        </aside>
    </div>

</div>
</main>

<?php
// CollectionPage Schema for SEO (breadcrumbs handled by bismika_breadcrumbs() Microdata)
$collection_schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'CollectionPage',
    'name'        => $current_cat->name,
    'description' => $current_cat->description ?: sprintf( 'Articles about %s', $current_cat->name ),
    'url'         => get_category_link( $current_cat->term_id ),
    'publisher'   => [
        '@type' => 'Organization',
        'name'  => get_bloginfo( 'name' ),
    ],
];
if ( bismika_should_output_schema() ) :
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $collection_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ); ?>
</script>
<?php endif; ?>

<?php get_footer(); ?>
