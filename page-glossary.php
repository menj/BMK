<?php
/**
 * Template Name: Glossary
 * page-glossary.php
 *
 * Displays glossary terms in A-Z alphabetical order
 * Supports both full page view and modal loading
 *
 * @package Bismika_Allahuma
 * @since   1.9.14
 */

get_header();
?>

<main id="primary" class="site-main bismika-glossary-page">

    <div class="bismika-container">

        <header class="page-header">
            <h1 class="page-title"><?php echo esc_html( get_the_title() ); ?></h1>
            <?php if ( has_excerpt() ) : ?>
            <div class="page-description"><?php the_excerpt(); ?></div>
            <?php endif; ?>
        </header>

        <?php
        $args = [
            'post_type'      => 'glossary',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'post_status'    => 'publish',
        ];
        $glossary_query = new WP_Query( $args );

        if ( $glossary_query->have_posts() ) :

            // Group terms by first letter
            $terms_by_letter = [];
            while ( $glossary_query->have_posts() ) : $glossary_query->the_post();
                $first_letter = strtoupper( substr( get_the_title(), 0, 1 ) );
                $terms_by_letter[ $first_letter ][] = [
                    'id'      => get_the_ID(),
                    'title'   => get_the_title(),
                    'content' => get_the_content(),
                    'link'    => get_permalink(),
                ];
            endwhile;
            wp_reset_postdata();

            // Get all unique first letters
            $letters = array_keys( $terms_by_letter );
            sort( $letters );
        ?>

        <!-- Alphabet Navigation -->
        <nav class="glossary-alpha-nav" aria-label="Glossary alphabetical navigation">
            <ul class="alpha-list">
                <?php foreach ( $letters as $letter ) : ?>
                <li><a href="#letter-<?php echo esc_attr( $letter ); ?>" class="alpha-link"><?php echo esc_html( $letter ); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <!-- Glossary Terms by Letter -->
        <div class="glossary-terms-container" itemscope itemtype="https://schema.org/DefinedTermSet">
            <meta itemprop="name" content="<?php echo esc_attr( get_the_title() ); ?>" />
            <meta itemprop="description" content="A glossary of technical and scholarly terms used in Islamic apologetics articles." />
            <?php foreach ( $terms_by_letter as $letter => $terms ) : ?>
            <section id="letter-<?php echo esc_attr( $letter ); ?>" class="glossary-section">
                <h2 class="section-letter"><?php echo esc_html( $letter ); ?></h2>
                <ul class="terms-list">
                    <?php foreach ( $terms as $term ) : ?>
                    <li class="term-item" data-term-id="<?php echo esc_attr( $term['id'] ); ?>" itemscope itemtype="https://schema.org/DefinedTerm">
                        <h3 class="term-title" itemprop="name"><?php echo esc_html( $term['title'] ); ?></h3>
                        <div class="term-content" itemprop="description"><?php echo wp_kses_post( $term['content'] ); ?></div>
                        <meta itemprop="inDefinedTermSet" content="<?php echo esc_url( get_permalink() ); ?>" />
                    </li>
                    <?php endforeach; ?>
                </ul>
            </section>
            <?php endforeach; ?>
        </div>

        <?php else : ?>
        <p class="no-terms"><?php esc_html_e( 'No glossary terms found. Please add terms via the WordPress admin.', 'bismika' ); ?></p>
        <?php endif; ?>

    </div>

</main>

<?php
get_footer();

// Output JSON-LD structured data for SEO
if ( $glossary_query->have_posts() ) :
    $structured_data = [
        '@context' => 'https://schema.org',
        '@type' => 'DefinedTermSet',
        'name' => get_the_title(),
        'description' => 'A glossary of technical and scholarly terms used in Islamic apologetics articles.',
        'inLanguage' => get_bloginfo( 'language' ),
        'hasDefinedTerm' => [],
    ];
    
    $glossary_query->rewind_posts();
    while ( $glossary_query->have_posts() ) : $glossary_query->the_post();
        $structured_data['hasDefinedTerm'][] = [
            '@type' => 'DefinedTerm',
            'name' => get_the_title(),
            'description' => wp_strip_all_tags( get_the_content() ),
            'url' => get_permalink(),
            'inDefinedTermSet' => get_permalink( get_the_ID() ),
        ];
    endwhile;
    wp_reset_postdata();
    ?>
<script type="application/ld+json">
<?php echo wp_json_encode( $structured_data, JSON_PRETTY_PRINT ); ?>
</script>
<?php endif; ?>

<?php
// Breadcrumb Schema for SEO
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
<?php echo wp_json_encode( $breadcrumb_schema, JSON_PRETTY_PRINT ); ?>
</script>
