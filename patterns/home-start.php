<?php
/**
 * Title: Home: New here? Start here.
 * Slug: bismika/home-start
 * Categories: bismika
 * Description: Three reader paths and the editor's card. Article lists follow the Start Here tags; each path then links to its reply indexes (/responses/), so the cards fill to the editor card's height.
 * Inserter: no
 */
defined( 'ABSPATH' ) || exit;

$paths = array(
	array(
		'title' => __( 'I Am a Muslim with Questions', 'bismika' ),
		'text'  => __( 'Answers to the doubts raised against the Qur’an, the Prophet and the hadith, starting with the claims heard most often.', 'bismika' ),
		'tag'   => 'start-muslims',
		'page'  => 'for-muslims',
		'cta'   => __( 'Open the guide for Muslims', 'bismika' ),
		'icon'  => 'islam',
		'more'  => array(
			'responses/quran-errors' => __( 'Alleged errors in the Qur’an, answered', 'bismika' ),
			'responses'              => __( 'Replies to Sam Shamoun, David Wood and other critics', 'bismika' ),
		),
	),
	array(
		'title' => __( 'I Am a Christian, or Simply Curious', 'bismika' ),
		'text'  => __( 'How Muslims read Jesus, Paul and the Bible, with the sources quoted and examined in full.', 'bismika' ),
		'tag'   => 'start-christians',
		'page'  => 'for-christians',
		'cta'   => __( 'Open the guide for Christians', 'bismika' ),
		'icon'  => 'question',
		'more'  => array(
			'responses/bible-contradictions' => __( 'Contradictions in the Bible', 'bismika' ),
			'responses/christian-deception'  => __( 'Missionary deception, documented', 'bismika' ),
			'responses/answering-islam'      => __( 'Replies to Answering Islam', 'bismika' ),
		),
	),
	array(
		'title' => __( 'I Study Comparative Religion', 'bismika' ),
		'text'  => __( 'Search the archive by claim, verse or critic, or browse it by subject and by year.', 'bismika' ),
		'tag'   => '',
		'page'  => 'for-researchers',
		'cta'   => __( 'Open the guide for researchers', 'bismika' ),
		'icon'  => 'scales',
		'more'  => array(
			'responses'              => __( 'Every reply, by subject and by critic', 'bismika' ),
			'responses/book-reviews' => __( 'Book reviews', 'bismika' ),
			'responses/luxenberg'    => __( 'Luxenberg’s Syriac reading of the Qur’an, examined', 'bismika' ),
		),
	),
);
$portrait = get_theme_file_uri( 'assets/images/editor-portrait.webp' );
?>
<!-- wp:group {"tagName":"section","anchor":"bismika-start","className":"bismika-section bismika-start","layout":{"type":"default"}} -->
<section id="bismika-start" class="wp-block-group bismika-section bismika-start">
<?php echo bismika_p_head( array( '07', __( 'Your way in', 'bismika' ) ), __( 'New Here? Start Here.', 'bismika' ), __( 'The archive is large. Pick the path that fits you.', 'bismika' )); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- wp:group {"className":"bismika-start__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-start__grid">
<?php foreach ( $paths as $path ) : $guide = bismika_page_url( $path['page'] ); ?>
<!-- wp:group {"className":"bismika-path","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-path">
<!-- wp:html --><span class="bismika-path__icon"><?php echo bismika_duo( $path['icon'], 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><!-- /wp:html -->
<!-- wp:heading {"level":3,"className":"bismika-path__title"} --><h3 class="wp-block-heading bismika-path__title"><?php echo esc_html( $path['title'] ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"bismika-path__text"} --><p class="bismika-path__text"><?php echo esc_html( $path['text'] ); ?></p><!-- /wp:paragraph -->
<?php
if ( $path['tag'] && get_term_by( 'slug', $path['tag'], 'post_tag' ) ) {
	echo bismika_p_query( array( 'perPage' => 2, 'bismikaTagSlug' => $path['tag'], 'bismikaExclude' => true, 'bismikaCollect' => true ), bismika_p_title( 4, 'bismika-path__link' ), 'bismika-path__list' ); // phpcs:ignore WordPress.Security.EscapeOutput
}
/* Fixed links: search and the year list for researchers, then the reply indexes that exist. */
$links = array();
if ( ! $path['tag'] ) {
	$links[] = array( home_url( '/?s=' ), __( 'Search by claim, verse or critic', 'bismika' ), 'bismika-search-link' );
}
foreach ( $path['more'] as $slug => $label ) {
	$url = bismika_page_url( $slug );
	if ( $url ) {
		$links[] = array( $url, $label, '' );
	}
}
if ( ! $path['tag'] ) {
	$links[] = array( $guide ? $guide . '#browse-by-year' : home_url( '/' ), __( 'Browse the archive by year', 'bismika' ), '' );
}
if ( $links ) :
	?>
<!-- wp:list {"className":"bismika-path__list bismika-path__static"} -->
<ul class="wp-block-list bismika-path__list bismika-path__static"><?php foreach ( $links as $l ) : ?><!-- wp:list-item --><li><a href="<?php echo esc_url( $l[0] ); ?>"<?php echo $l[2] ? ' class="' . esc_attr( $l[2] ) . '"' : ''; ?>><?php echo esc_html( $l[1] ); ?></a></li><!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list -->
	<?php
endif;
if ( $guide ) :
	?>
<!-- wp:paragraph {"className":"bismika-path__cta"} --><p class="bismika-path__cta"><a href="<?php echo esc_url( $guide ); ?>"><?php echo esc_html( $path['cta'] ); ?> →</a></p><!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<?php endforeach; ?>
<!-- wp:group {"className":"bismika-editor","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-editor">
<!-- wp:group {"className":"bismika-editor__id","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group bismika-editor__id">
<!-- wp:image {"sizeSlug":"full","className":"bismika-editor__photo is-style-rounded"} --><figure class="wp-block-image size-full bismika-editor__photo is-style-rounded"><img src="<?php echo esc_url( $portrait ); ?>" width="64" height="64" loading="lazy" decoding="async" alt="<?php echo esc_attr( bismika_opt( 'bismika_editor_name' ) ); ?>"/></figure><!-- /wp:image -->
<!-- wp:group {"className":"bismika-editor__who","layout":{"type":"default"}} -->
<div class="wp-block-group bismika-editor__who"><!-- wp:paragraph {"className":"bismika-kicker"} --><p class="bismika-kicker"><?php esc_html_e( 'From the Managing Editor', 'bismika' ); ?></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"bismika-editor__name"} --><p class="bismika-editor__name"><?php echo esc_html( bismika_opt( 'bismika_editor_name' ) ); ?></p><!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<?php foreach ( array_filter( array_map( 'trim', preg_split( '/\R{2,}/', (string) bismika_opt( 'bismika_editor_text' ) ) ) ) as $bismika_para ) : ?>
<!-- wp:paragraph {"className":"bismika-editor__text"} --><p class="bismika-editor__text"><?php echo wp_kses_post( $bismika_para ); ?></p><!-- /wp:paragraph -->
<?php endforeach; ?>
<!-- wp:list {"className":"bismika-editor__ways"} -->
<ul class="wp-block-list bismika-editor__ways"><!-- wp:list-item --><li><?php esc_html_e( 'Answer a claim not yet answered', 'bismika' ); ?></li><!-- /wp:list-item --><!-- wp:list-item --><li><?php esc_html_e( 'Correct or strengthen an article', 'bismika' ); ?></li><!-- /wp:list-item --><!-- wp:list-item --><li><?php esc_html_e( 'Translate a response for your community', 'bismika' ); ?></li><!-- /wp:list-item --></ul>
<!-- /wp:list -->
<?php
echo bismika_p_buttons( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		array( __( 'Contribute a Response', 'bismika' ), bismika_page_url( 'contribute-and-donate' ) ? bismika_page_url( 'contribute-and-donate' ) : bismika_contact_url(), 'is-style-pill-white' ),
		array( __( 'Write to the Editor', 'bismika' ), bismika_contact_url(), 'is-style-pill-outline bismika-editor__secondary' ),
	),
	'bismika-editor__actions'
);
?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
