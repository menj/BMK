<?php
/**
 * Static page template.
 * Uses the single-post content hierarchy: full-width 85% max-width,
 * justified content, bell-mt typography — professional editorial layout.
 */

get_header();
?>

<?php bismika_breadcrumbs(); ?>
<main id="primary" class="bismika-main">
<div class="bismika-container">

    <?php while ( have_posts() ) : the_post(); ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class( 'bismika-page-article' ); ?>>

        <header class="bismika-page-header">
            <h1 class="bismika-single-title"><?php the_title(); ?></h1>
            <div class="bismika-accent-bar"></div>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
        <div class="bismika-single-image">
            <?php echo bismika_get_thumbnail( 'bismika-featured-large' ); ?>
        </div>
        <?php endif; ?>

        <div class="bismika-single-content entry-content">
            <?php
            the_content();
            wp_link_pages( [
                'before' => '<div class="bismika-page-links">' . __( 'Pages:', 'bismika' ),
                'after'  => '</div>',
            ] );
            ?>
        </div>

    </article>

    <?php
        if ( comments_open() || get_comments_number() ) {
            comments_template();
        }
    ?>

    <?php endwhile; ?>

</div>
</main>

<?php
// WebPage and Breadcrumb Schema for SEO
$webpage_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => get_the_title(),
    'description' => get_the_excerpt() ?: wp_trim_words( get_the_content(), 30 ),
    'url' => get_permalink(),
    'datePublished' => get_the_date( 'c' ),
    'dateModified' => get_the_modified_date( 'c' ),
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
            'name' => get_the_title(),
            'item' => get_permalink(),
        ],
    ],
];
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $webpage_schema, JSON_PRETTY_PRINT ); ?>
</script>
<script type="application/ld+json">
<?php echo wp_json_encode( $breadcrumb_schema, JSON_PRETTY_PRINT ); ?>
</script>

<?php get_footer(); ?>
