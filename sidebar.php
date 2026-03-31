<?php
/**
 * Sidebar — shared across archive templates.
 * Original: "Latest articles" + "In This Category" widgets.
 */
?>
<aside id="secondary" class="bismika-sidebar">

    <?php if ( is_active_sidebar( 'sidebar-main' ) ) : ?>
        <?php dynamic_sidebar( 'sidebar-main' ); ?>
    <?php else : ?>
        <?php bismika_sidebar_latest( 10 ); ?>
    <?php endif; ?>

</aside><!-- #secondary -->
