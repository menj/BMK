<?php
/**
 * Title: Source card
 * Slug: bismika/source-card
 * Categories: bismika
 * Keywords: source, document, archive, primary source, citation
 * Description: A card that points the reader to a primary source held in an archive: kind of document, title, author and date, and a link to read it.
 * Inserter: yes
 *
 * @package Bismika_Allahuma
 * @since   3.0.51
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-source","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-source">
<!-- wp:paragraph {"className":"bismika-source__kind"} -->
<p class="bismika-source__kind"><?php esc_html_e( 'Primary source', 'bismika' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bismika-source__title"} -->
<p class="bismika-source__title"><a href="#"><?php esc_html_e( 'Title of the document', 'bismika' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bismika-source__meta"} -->
<p class="bismika-source__meta"><?php esc_html_e( 'Author, year. Kind of document.', 'bismika' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
