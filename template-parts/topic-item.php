<?php
/**
 * template-parts/topic-item.php
 * Standard topic item for category columns (text-only, no thumbnail).
 *
 * Used in topic grid columns showing Islam, Christianity, History, etc.
 *
 * @package Bismika_Allahuma
 * @since   1.5.3
 */
$cats = get_the_category();
?>
<article class="bismika-topic-item">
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
