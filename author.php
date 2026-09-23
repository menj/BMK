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

<?php
// ProfilePage + Person Schema for E-E-A-T (breadcrumbs handled by bismika_breadcrumbs() Microdata)
$profile_schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'ProfilePage',
    'name'        => sprintf( 'Articles by %s', $author->display_name ),
    'url'         => get_author_posts_url( $author->ID ),
    'mainEntity'  => [
        '@type'       => 'Person',
        'name'        => $author->display_name,
        'url'         => get_author_posts_url( $author->ID ),
        'description' => $author->description ?: '',
        'image'       => get_avatar_url( $author->ID, [ 'size' => 200 ] ),
        'worksFor'    => [
            '@type' => 'Organization',
            'name'  => get_bloginfo( 'name' ),
        ],
    ],
];
if ( bismika_should_output_schema() ) :
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $profile_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>
</script>
<?php endif; ?>

<?php get_footer(); ?>
