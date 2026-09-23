<?php
/**
 * template-parts/post-meta.php
 * Inline meta strip: category · author · date
 * Spec: builder_behavior_mapping.md — "post meta strip"
 */
$cats = get_the_category();
?>
<div class="bismika-post-meta">
    <?php if ( $cats ) : ?>
    <span class="bismika-meta-cat">
        <a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>">
            <?php echo esc_html( $cats[0]->name ); ?>
        </a>
    </span>
    <?php endif; ?>
    <span class="bismika-meta-author"><?php echo esc_html( bismika_get_author_name_front_page() ); ?></span>
    <span class="bismika-meta-date"><?php echo esc_html( get_the_date() ); ?></span>
</div>
