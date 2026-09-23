<?php
/**
 * template-parts/post-card.php
 * Standard compact post card for grids and related articles.
 */
$cats = get_the_category();
?>
<article class="bismika-post-card">
    <a class="bismika-card-image" href="<?php the_permalink(); ?>">
        <?php echo bismika_get_thumbnail( 'bismika-card' ); ?>
    </a>
    <div class="bismika-card-body">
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
        <h3 class="bismika-card-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        <?php bismika_post_meta( [ 'show_cat' => false ] ); ?>
    </div>
</article>
