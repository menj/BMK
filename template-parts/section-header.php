<?php
/**
 * template-parts/section-header.php
 * Section title with blue underline accent bar.
 * Usage: get_template_part( 'template-parts/section-header', null, [ 'title' => 'Islam', 'tag' => 'h2' ] );
 */
$title = $args['title'] ?? '';
$tag   = $args['tag']   ?? 'h2';
$extra = $args['class'] ?? '';
if ( $title ) bismika_section_title( $title, $tag, $extra );
