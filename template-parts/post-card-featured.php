<?php
/**
 * template-parts/post-card-featured.php
 * Featured post card — large image, title, excerpt, meta.
 * Spec: builder_behavior_mapping.md "featured block → post-card-featured.php"
 */
$cats = get_the_category();
?>
<article class="bismika-post-card bismika-post-card--featured">
    <a class="bismika-card-image bismika-card-image--full" href="<?php the_permalink(); ?>">
        <?php echo bismika_get_thumbnail( 'bismika-featured-large' ); ?>
    </a>
    <?php if ( $cats ) : ?>
    <div class="bismika-cat-labels">
        <?php foreach ( $cats as $cat ) : ?>
        <span class="bismika-cat-label">
            <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
                <?php echo esc_html( $cat->name ); ?>
            </a>
        </span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <h2 class="bismika-card-title bismika-card-title--large">
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>
    <p class="bismika-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?></p>
    <?php bismika_post_meta( [ 'show_cat' => false ] ); ?>
    <a class="bismika-read-more" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: post title */ __( 'Read more: %s', 'bismika' ), get_the_title() ) ); ?>"><?php esc_html_e( 'Read more', 'bismika' ); ?></a>
</article>
