<?php
get_header();
?>
<?php bismika_breadcrumbs(); ?>
<main id="primary" class="bismika-main">
<div class="bismika-container">
    <?php bismika_archive_header(); ?>
    <div class="bismika-archive-layout">
        <div class="bismika-archive-main">
            <?php 
            /* Newspaper-style: On the first page of archives, show the latest post 
               as a large 'Featured' article before the grid starts. */
            if ( have_posts() && ! is_paged() ) : 
                the_post();
                echo '<div class="bismika-archive-featured">';
                get_template_part( 'template-parts/post-card-featured' ); 
                echo '</div>';
            endif; 
            
            /* Pass the 'skip_featured' flag to the grid part */
            set_query_var( 'bismika_skip_featured', ! is_paged() );
            get_template_part( 'template-parts/archive-grid' ); 
            ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</div>
</main>

<?php
// CollectionPage and Breadcrumb Schema for SEO
$archive_title = get_the_archive_title();
$archive_description = get_the_archive_description();

$collection_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => wp_strip_all_tags( $archive_title ),
    'description' => $archive_description ?: 'Archive of articles',
    'url' => get_archive_link(),
    'publisher' => [
        '@type' => 'Organization',
        'name' => get_bloginfo( 'name' ),
    ],
];

$breadcrumb_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => home_url( '/' ),
        ],
        [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => wp_strip_all_tags( $archive_title ),
            'item' => get_archive_link(),
        ],
    ],
];

function get_archive_link() {
    if ( is_date() ) {
        return get_year_link( get_query_var( 'year' ) );
    }
    return home_url( '/' );
}
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $collection_schema, JSON_PRETTY_PRINT ); ?>
</script>
<script type="application/ld+json">
<?php echo wp_json_encode( $breadcrumb_schema, JSON_PRETTY_PRINT ); ?>
</script>

<?php get_footer(); ?>
