<?php
/**
 * Template Name: Popular Topics
 * page-popular-topics.php
 *
 * Displays categories sorted by post count (most popular first)
 * Shows category name, description, and post count
 *
 * @package Bismika_Allahuma
 * @since   1.9.14
 */

get_header();
?>

<main id="primary" class="site-main bismika-popular-topics-page">

    <div class="bismika-container">

        <header class="page-header">
            <h1 class="page-title"><?php echo esc_html( get_the_title() ); ?></h1>
            <?php if ( has_excerpt() ) : ?>
            <div class="page-description"><?php the_excerpt(); ?></div>
            <?php endif; ?>
        </header>

        <div class="bismika-topics-grid">
            <?php
            $args = [
                'orderby'    => 'count',
                'order'      => 'DESC',
                'hide_empty' => true,
            ];
            $categories = get_categories( $args );

            if ( ! empty( $categories ) ) :
                foreach ( $categories as $category ) :
            ?>
            <article class="bismika-topic-card">
                <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="topic-link">
                    <h2 class="topic-title"><?php echo esc_html( $category->name ); ?></h2>
                    <?php if ( ! empty( $category->description ) ) : ?>
                    <p class="topic-description"><?php echo esc_html( wp_trim_words( $category->description, 15 ) ); ?></p>
                    <?php endif; ?>
                    <span class="topic-count">
                        <?php
                        printf(
                            /* translators: %d: number of posts */
                            _n( '%d Article', '%d Articles', $category->count, 'bismika' ),
                            number_format_i18n( $category->count )
                        );
                        ?>
                    </span>
                </a>
            </article>
            <?php
                endforeach;
            else :
            ?>
            <p class="no-topics"><?php esc_html_e( 'No topics found.', 'bismika' ); ?></p>
            <?php endif; ?>
        </div>

    </div>

</main>

<?php
// Breadcrumb Schema for SEO (output before footer to stay inside <body>)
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
if ( bismika_should_output_schema() ) :
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $breadcrumb_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ); ?>
</script>
<?php endif; ?>

<?php get_footer(); ?>
