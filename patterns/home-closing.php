<?php
/**
 * Title: Home: Search and book
 * Slug: bismika/home-closing
 * Categories: bismika
 * Description: Archive search panel beside the editor's book (Theme Options, Homepage).
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$book_on = (int) bismika_opt( 'bismika_book_on' );
$cover   = (string) bismika_opt( 'bismika_book_cover' );
$cover   = '' !== $cover ? $cover : get_theme_file_uri( 'assets/images/book-cover.webp' );
?>
<!-- wp:group {"tagName":"section","className":"bismika-closing<?php echo $book_on ? '' : ' is-search-only'; ?>","layout":{"type":"default"}} -->
<section class="wp-block-group bismika-closing<?php echo $book_on ? '' : ' is-search-only'; ?>">
<!-- wp:group {"className":"bismika-closing__inner","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-closing__inner">
<!-- wp:group {"className":"bismika-searchpanel","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-searchpanel">
<!-- wp:heading {"className":"bismika-searchpanel__title"} --><h2 class="wp-block-heading bismika-searchpanel__title"><?php esc_html_e( 'Search the Archive', 'bismika' ); ?></h2><!-- /wp:heading -->
<!-- wp:search {"label":"<?php esc_attr_e( 'Search the archive', 'bismika' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the archive…', 'bismika' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'bismika' ); ?>","className":"bismika-search-pill"} /-->
<!-- wp:paragraph {"className":"bismika-searchpanel__hint"} --><p class="bismika-searchpanel__hint"><?php echo esc_html( sprintf( /* translators: %d: year */ __( 'Every response since %d, by keyword, title, verse or the name of a critic.', 'bismika' ), bismika_founded_year() ) ); ?></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php if ( $book_on ) : ?>
<!-- wp:group {"className":"bismika-book","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-book">
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"bismika-book__cover"} --><figure class="wp-block-image size-full bismika-book__cover"><a href="<?php echo esc_url( bismika_opt( 'bismika_book_url' ) ); ?>"><img src="<?php echo esc_url( $cover ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: %s: book title */ __( 'Cover of %s', 'bismika' ), bismika_opt( 'bismika_book_title' ) ) ); ?>"/></a></figure><!-- /wp:image -->
<!-- wp:group {"className":"bismika-book__body","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-book__body">
<!-- wp:paragraph {"className":"bismika-kicker"} --><p class="bismika-kicker"><?php esc_html_e( 'A book by the site’s editor', 'bismika' ); ?></p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"bismika-book__title"} --><h3 class="wp-block-heading bismika-book__title"><?php echo esc_html( bismika_opt( 'bismika_book_title' ) ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"bismika-book__subtitle"} --><p class="bismika-book__subtitle"><em><?php echo esc_html( bismika_opt( 'bismika_book_subtitle' ) ); ?></em></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bismika-book__details"} --><p class="bismika-book__details"><?php echo esc_html( bismika_opt( 'bismika_book_details' ) ); ?></p><!-- /wp:paragraph -->
<!-- wp:group {"className":"bismika-book__buy","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group bismika-book__buy"><!-- wp:paragraph {"className":"bismika-book__price"} --><p class="bismika-book__price"><?php echo esc_html( bismika_opt( 'bismika_book_price' ) ); ?></p><!-- /wp:paragraph -->
<?php
echo bismika_p_buttons( array( // phpcs:ignore WordPress.Security.EscapeOutput
	array( esc_html__( 'Order the Book', 'bismika' ), bismika_opt( 'bismika_book_url' ), 'is-style-pill-white' ),
	array( esc_html( bismika_opt( 'bismika_book_link2_label' ) ), bismika_opt( 'bismika_book_link2_url' ), 'is-style-pill-outline' ),
), 'bismika-book__buttons' );
?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<?php endif; ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
