<?php
/**
 * front-page.php — Homepage portal layout
 *
 * Portal-style homepage with editorial sections. Each section can be
 * assigned specific categories and post counts via Theme Options.
 *
 * Section Structure (in order):
 *   1. Opinions/Editorial — 4-col grid (permanent section)
 *   2. Polemics — Featured article + sidebar list (permanent section)
 *   3. The Latest — Recent posts in 4-col grid with excerpts (permanent section)
 *   4. Row 1: Islam, Christianity, History, Bible — Category topic columns
 *   5. Row 2: Allah (God), Muhammad, Qur'an, Hadith — Category topic columns
 *
 * Note: A "Jesus" category section was present in earlier builds. It was
 * removed from the homepage layout and its orphaned option keys were cleaned
 * up in v2.5.0. The category itself (ID 17) still exists in the database.
 *
 * Configuration via Theme Options → Homepage:
 *   - Category assignments per section
 *   - Per-section post counts
 *   - Custom section titles
 *   - Excerpt length (words)
 *
 * Layout Patterns:
 *   - Featured Editorial: Large image + content side-by-side
 *   - Grid Sections: 3-column responsive grid
 *   - Split Sections: Main feature + sidebar list
 *
 * @package Bismika_Allahuma
 * @since   1.3.0
 * @since   1.5.0 Category IDs from Theme Options, dynamic configuration
 * @since   1.5.2 Fixed Latest excerpts, Polemics meta, topic counts
 * @since   1.8.0 Enhanced responsive design, accessibility improvements
 */
get_header();
?>

<main id="primary" class="bismika-main bismika-homepage">
<div class="bismika-container">

<?php
/**
 * OPINIONS | EDITORIAL (Op-Ed) - First permanent section
 * Featured side-by-side layout (first post) + 3-col grid (remaining posts)
 * Post count controlled via Theme Options
 */
$cat_opinions = (int) bismika_opt( 'bismika_cat_opinions' );
$count_opinions = (int) bismika_opt( 'bismika_count_opinions', 4 );
if ( $cat_opinions > 0 ) :
    $q_opinions = bismika_cat_query( $cat_opinions, $count_opinions + 1 );
    if ( $q_opinions->have_posts() ) :
        // First post: featured side-by-side layout.
        $q_opinions->the_post();
?>
<?php bismika_section_title( bismika_section_label( 'opinions', __( 'Opinions | Editorial', 'bismika' ) ) ); ?>
<div class="bismika-featured-editorial">
    <a class="bismika-card-image bismika-card-image--left" href="<?php the_permalink(); ?>">
        <?php echo bismika_get_thumbnail( 'bismika-featured-large' ); ?>
    </a>
    <div class="bismika-featured-body">
        <h2 class="bismika-card-title bismika-card-title--large">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        <?php bismika_post_meta( [ 'show_cat' => false, 'use_front_page_author' => true ] ); ?>
        <p class="bismika-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
        <a class="bismika-read-more" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: post title */ __( 'Read more: %s', 'bismika' ), get_the_title() ) ); ?>"><?php esc_html_e( 'Read more', 'bismika' ); ?></a>
    </div>
</div>
<?php
    // Remaining posts: 3-col grid with excerpts.
    $grid_items = [];
    while ( $q_opinions->have_posts() ) : $q_opinions->the_post();
        ob_start();
        bismika_post_card( null, [ 'show_excerpt' => true ] );
        $grid_items[] = ob_get_clean();
    endwhile;
    wp_reset_postdata();
    if ( ! empty( $grid_items ) ) :
?>
<div class="bismika-grid bismika-grid--3col">
    <?php echo implode( '', $grid_items ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
<?php endif; endif; endif; ?>

<?php
/**
 * POLEMICS - Second permanent section
 * Featured article (left) + sidebar mini-card list (right)
 * Sidebar count controlled via Theme Options
 */
$cat_polemics = (int) bismika_opt( 'bismika_cat_polemics' );
if ( $cat_polemics > 0 ) : ?>
<?php bismika_section_title( bismika_section_label( 'polemics', __( 'Polemics', 'bismika' ) ) ); ?>
<div class="bismika-split bismika-split--featured-list">
    <div class="bismika-split-main">
    <?php
    $q_pol = bismika_cat_query( $cat_polemics, 1 );
    if ( $q_pol->have_posts() ) : $q_pol->the_post();
        get_template_part( 'template-parts/post-card-featured' );
    wp_reset_postdata(); endif;
    ?>
    </div>
    <div class="bismika-split-aside">
    <?php
    $count_polemics = max( 1, (int) bismika_opt( 'bismika_count_polemics', 3 ) );
    $q_pol_side = bismika_cat_query( $cat_polemics, $count_polemics, 1 );
    while ( $q_pol_side->have_posts() ) : $q_pol_side->the_post(); ?>
        <article class="bismika-post-card bismika-post-card--mini">
            <a class="bismika-card-image bismika-card-image--thumb" href="<?php the_permalink(); ?>">
                <?php echo bismika_get_thumbnail( 'bismika-thumb' ); ?>
            </a>
            <div class="bismika-mini-body">
                <h3 class="bismika-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <?php bismika_post_meta( [ 'use_front_page_author' => true ] ); ?>
            </div>
        </article>
    <?php endwhile; wp_reset_postdata(); ?>
    </div>
</div>
<?php endif; ?>

<?php
/**
 * THE LATEST - Third permanent section
 * Recent posts from all categories, with excerpts
 */
$per = max( 2, min( 8, (int) bismika_opt( 'bismika_posts_per_section' ) ) );
?>
<?php
bismika_section_title( bismika_section_label( 'latest', __( 'The Latest', 'bismika' ) ) );
$q_latest = new WP_Query( [ 'posts_per_page' => $per + 2, 'post_status' => 'publish', 'no_found_rows' => true, 'ignore_sticky_posts' => true ] );
if ( $q_latest->have_posts() ) :
?>
<div class="bismika-grid bismika-grid--3col">
<?php while ( $q_latest->have_posts() ) : $q_latest->the_post(); ?>
    <?php bismika_post_card( null, [ 'show_excerpt' => true ] ); ?>
<?php endwhile; wp_reset_postdata(); ?>
</div>
<?php endif; ?>

<?php
/**
 * CATEGORY SECTIONS - Row 1 (4 sections)
 * Always visible when category is assigned
 */
$row1 = [];
$cat_islam        = (int) bismika_opt( 'bismika_cat_islam' );
$cat_christianity = (int) bismika_opt( 'bismika_cat_christianity' );
$cat_history      = (int) bismika_opt( 'bismika_cat_history' );
$cat_bible        = (int) bismika_opt( 'bismika_cat_bible' );

if ( $cat_islam > 0 ) {
    $row1[] = [
        'title' => bismika_section_label( 'islam', __( 'Islam', 'bismika' ) ),
        'cat_id' => $cat_islam,
        'count'  => (int) bismika_opt( 'bismika_count_islam', 5 )
    ];
}
if ( $cat_christianity > 0 ) {
    $row1[] = [
        'title' => bismika_section_label( 'christianity', __( 'Christianity', 'bismika' ) ),
        'cat_id' => $cat_christianity,
        'count'  => (int) bismika_opt( 'bismika_count_christianity', 5 )
    ];
}
if ( $cat_history > 0 ) {
    $row1[] = [
        'title' => bismika_section_label( 'history', __( 'History', 'bismika' ) ),
        'cat_id' => $cat_history,
        'count'  => (int) bismika_opt( 'bismika_count_history', 5 )
    ];
}
if ( $cat_bible > 0 ) {
    $row1[] = [
        'title' => bismika_section_label( 'bible', __( 'Bible', 'bismika' ) ),
        'cat_id' => $cat_bible,
        'count'  => (int) bismika_opt( 'bismika_count_bible', 5 )
    ];
}

if ( ! empty( $row1 ) ) :
?>
<hr class="bismika-section-divider">
<?php bismika_render_topic_row( $row1 ); ?>
<?php endif; ?>

<?php
/**
 * CATEGORY SECTIONS - Row 2 (4 sections)
 * Always visible when category is assigned
 */
$row2 = [];
$cat_allah    = (int) bismika_opt( 'bismika_cat_allah' );
$cat_muhammad = (int) bismika_opt( 'bismika_cat_muhammad' );
$cat_quran    = (int) bismika_opt( 'bismika_cat_quran' );
$cat_hadith   = (int) bismika_opt( 'bismika_cat_hadith' );

if ( $cat_allah > 0 ) {
    $row2[] = [
        'title' => bismika_section_label( 'allah', __( 'Allah (God)', 'bismika' ) ),
        'cat_id' => $cat_allah,
        'count'  => (int) bismika_opt( 'bismika_count_allah', 5 )
    ];
}
if ( $cat_muhammad > 0 ) {
    $row2[] = [
        'title' => bismika_section_label( 'muhammad', __( 'Muhammad', 'bismika' ) ),
        'cat_id' => $cat_muhammad,
        'count'  => (int) bismika_opt( 'bismika_count_muhammad', 5 )
    ];
}
if ( $cat_quran > 0 ) {
    $row2[] = [
        'title' => bismika_section_label( 'quran', __( "Qur'an", 'bismika' ) ),
        'cat_id' => $cat_quran,
        'count'  => (int) bismika_opt( 'bismika_count_quran', 5 )
    ];
}
if ( $cat_hadith > 0 ) {
    $row2[] = [
        'title' => bismika_section_label( 'hadith', __( 'Hadith', 'bismika' ) ),
        'cat_id' => $cat_hadith,
        'count'  => (int) bismika_opt( 'bismika_count_hadith', 5 )
    ];
}

if ( ! empty( $row2 ) ) :
?>
<hr class="bismika-section-divider">
<?php bismika_render_topic_row( $row2 ); ?>
<?php endif; ?>

</div><!-- .bismika-container -->
</main>

<?php
// CollectionPage Schema for the homepage
$homepage_schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'CollectionPage',
    'name'        => get_bloginfo( 'name' ),
    'description' => get_bloginfo( 'description' ),
    'url'         => home_url( '/' ),
    'publisher'   => [
        '@type' => 'Organization',
        'name'  => get_bloginfo( 'name' ),
    ],
    'mainEntity'  => [
        '@type' => 'ItemList',
        'name'  => 'Editorial Sections',
        'numberOfItems' => 10,
    ],
];
if ( bismika_should_output_schema() ) :
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $homepage_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ); ?>
</script>
<?php endif; ?>

<?php get_footer(); ?>
