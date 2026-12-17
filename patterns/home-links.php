<?php
/**
 * Title: Home page links
 * Slug: bismika/home-links
 * Categories: bismika
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$links = array(
	'start'  => __( 'Start here', 'bismika' ),
	'latest' => bismika_section_title( 'latest' ),
	'topics' => bismika_section_title( 'topics' ),
);
?>
<!-- wp:html -->
<nav class="bismika-home-links" aria-label="<?php esc_attr_e( 'On this page', 'bismika' ); ?>">
<?php foreach ( $links as $key => $label ) : ?>
	<a href="#bismika-<?php echo esc_attr( $key ); ?>">
		<?php echo bismika_duo( $key, 21 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<span><?php echo esc_html( $label ); ?></span>
	</a>
<?php endforeach; ?>
</nav>
<!-- /wp:html -->
