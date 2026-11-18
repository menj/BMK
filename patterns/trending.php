<?php
/**
 * Title: Trending topics strip
 * Slug: bismika/trending
 * Categories: bismika
 * Description: The most used tags as # pills, updated as articles are tagged.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"bismika-trending","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-trending">
<!-- wp:paragraph {"className":"bismika-trending__label"} --><p class="bismika-trending__label"><?php esc_html_e( 'Trending topics', 'bismika' ); ?></p><!-- /wp:paragraph -->
<!-- wp:tag-cloud {"numberOfTags":<?php echo (int) bismika_opt( 'bismika_trending_count' ); ?>,"smallestFontSize":"15px","largestFontSize":"15px","className":"bismika-trending__tags"} /-->
</div>
<!-- /wp:group -->
