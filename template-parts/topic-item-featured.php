<?php
/**
 * template-parts/topic-item-featured.php
 * Featured topic item with larger thumbnail for the last item in category columns.
 *
 * Used as the last item in topic grid columns (Islam, Christianity, History, etc.)
 * Shows a larger 4:3 thumbnail image at the TOP for consistent alignment.
 *
 * @package Bismika_Allahuma
 * @since   1.5.3
 */
$cats = get_the_category();
?>
<article class="bismika-topic-item bismika-topic-item--featured">
    <a class="bismika-topic-thumb bismika-topic-thumb--large" href="<?php the_permalink(); ?>">
        <?php echo bismika_get_thumbnail( 'bismika-card' ); ?>
    </a>
    <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
    <div class="bismika-post-meta">
        <span class="bismika-meta-author"><?php echo esc_html( bismika_get_author_name_front_page() ); ?></span>
        <span class="bismika-meta-date"><?php echo esc_html( get_the_date() ); ?></span>
        <?php if ( $cats ) : ?>
        <span class="bismika-meta-cat">
            <a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
        </span>
        <?php endif; ?>
    </div>
</article>
