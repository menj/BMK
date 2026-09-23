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
// CollectionPage Schema for SEO (breadcrumbs handled by bismika_breadcrumbs() Microdata)
$archive_title = wp_strip_all_tags( get_the_archive_title() );
$archive_description = get_the_archive_description();

// Resolve archive URL for all archive types
if ( is_tag() ) {
    $archive_url = get_tag_link( get_queried_object_id() );
} elseif ( is_author() ) {
    $archive_url = get_author_posts_url( get_queried_object_id() );
} elseif ( is_year() ) {
    $archive_url = get_year_link( get_query_var( 'year' ) );
} elseif ( is_month() ) {
    $archive_url = get_month_link( get_query_var( 'year' ), get_query_var( 'monthnum' ) );
} elseif ( is_day() ) {
    $archive_url = get_day_link( get_query_var( 'year' ), get_query_var( 'monthnum' ), get_query_var( 'day' ) );
} elseif ( is_post_type_archive() ) {
    $archive_url = get_post_type_archive_link( get_query_var( 'post_type' ) );
} else {
    $archive_url = home_url( add_query_arg( [] ) );
}

$collection_schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'CollectionPage',
    'name'        => $archive_title,
    'description' => $archive_description ?: 'Archive of articles',
    'url'         => $archive_url,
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
