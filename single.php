<?php
/**
 * single.php — Single post template
 *
 * Displays individual blog posts with full editorial layout.
 * Professional single post template with comprehensive features.
 *
 * Layout flow:
 *   1. Article header with title and metadata
 *   2. Accent bar (decorative blue line)
 *   3. Featured image with category pill overlay
 *   4. Article content with full styling
 *   5. Content divider (decorative separator)
 *   6. Tags footer (if tags exist)
 *   7. Social share buttons
 *   8. Post navigation (previous/next)
 *   9. Related articles section
 *   10. Comments template
 *
 * Features:
 *   - Guest author support via custom field
 *   - Reading time calculation
 *   - Published/last updated dates
 *   - Category badge overlay on featured image
 *   - Social sharing (X, Facebook, WhatsApp, Telegram, Copy link)
 *   - Related posts by category
 *   - JSON-LD structured data (via functions.php)
 *   - Reading progress bar (via theme.js)
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.5.7 Added social share buttons, reading time
 * @since   1.8.0 Enhanced with structured data, progress bar
 */
get_header();
?>
<?php bismika_breadcrumbs(); ?>
<main id="primary" class="bismika-main">
<div class="bismika-container">
<div class="bismika-single-wrap">
<?php while ( have_posts() ) : the_post();
$cats = get_the_category(); // MUST be after the_post()
?>

    <article id="post-<?php the_ID(); ?>" <?php post_class( 'bismika-single-article' ); ?>>

        <header class="bismika-single-header">

            <h1 class="bismika-single-title"><?php echo esc_html( get_the_title() ); ?></h1>

            <div class="bismika-single-byline">
                <span class="bismika-byline-prefix"><?php esc_html_e( 'By', 'bismika' ); ?></span>
                <span class="bismika-byline-author"><?php echo esc_html( bismika_get_author_name() ); ?></span>
            </div>

            <div class="bismika-single-meta">
                <?php if ( $cats ) : ?>
                <span class="bismika-meta-icon bismika-meta-icon--cat" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </span>
                <span class="bismika-meta-cat">
                    <a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>">
                        <?php echo esc_html( $cats[0]->name ); ?>
                    </a>
                </span>
                <span class="bismika-meta-sep">|</span>
                <?php endif; ?>
                <span class="bismika-meta-icon bismika-meta-icon--date" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <time class="bismika-meta-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php printf( __( 'Published: %s', 'bismika' ), get_the_date() ); ?></time>
                <?php if ( get_the_date() !== get_the_modified_date() ) : ?>
                <span class="bismika-meta-sep">|</span>
                <span class="bismika-meta-icon bismika-meta-icon--updated" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                </span>
                <time class="bismika-meta-date bismika-meta-date--updated" datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php printf( __( 'Last Updated: %s', 'bismika' ), get_the_modified_date() ); ?></time>
                <?php endif; ?>
                <span class="bismika-meta-sep">|</span>
                <span class="bismika-meta-icon bismika-meta-icon--time" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </span>
                <span class="bismika-meta-reading-time"><?php echo esc_html( bismika_reading_time() ); ?></span>
            </div>

            <div class="bismika-accent-bar"></div>

        </header>

        <div class="bismika-single-image">
            <?php if ( $cats ) : ?>
            <a class="bismika-single-cat-pill" href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>">
                <?php echo esc_html( $cats[0]->name ); ?>
            </a>
            <?php endif; ?>
            <?php echo bismika_get_thumbnail( 'bismika-featured-large', [
                'fetchpriority' => 'high',
                'loading'       => 'eager',
            ] ); ?>
            <?php if ( get_the_post_thumbnail_caption() ) : ?>
            <figcaption class="bismika-image-caption"><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption>
            <?php endif; ?>
        </div>

        <div class="bismika-single-content entry-content">
            <?php
            // Capture content to generate TOC from headings (IDs injected by the_content filter)
            ob_start();
            the_content( __( 'Continue reading', 'bismika' ) );
            $rendered_content = ob_get_clean();

            // Insert TOC before content if article has 3+ headings
            $toc = bismika_generate_toc( $rendered_content );
            if ( $toc ) {
                echo wp_kses_post( $toc );
            }

            echo $rendered_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of the_content(), already sanitized by WP core content pipeline (wp_kses_post, wpautop, etc.)
            ?>
            <?php wp_link_pages( [ 'before' => '<div class="bismika-page-links">' . __( 'Pages:', 'bismika' ), 'after' => '</div>' ] ); ?>
        </div>

        <hr class="bismika-content-divider">

        <?php $tags = get_the_tags(); if ( $tags ) : ?>
        <footer class="bismika-single-footer">
            <span class="bismika-tags-label"><?php esc_html_e( 'Tags:', 'bismika' ); ?></span>
            <ul class="bismika-tags-list">
                <?php foreach ( $tags as $tag ) : ?>
                <li><a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </footer>
        <?php endif; ?>

        <?php /* Social share buttons — @since 1.5.7 */ ?>
        <div class="bismika-share-bar">
            <span class="bismika-share-label"><?php esc_html_e( 'Share:', 'bismika' ); ?></span>
            <?php
            $share_url   = urlencode( get_permalink() );
            $share_title = urlencode( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
            ?>
            <a class="bismika-share-btn bismika-share-btn--x" href="<?php echo esc_url( 'https://x.com/intent/tweet?url=' . $share_url . '&text=' . $share_title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.2 2.25h3.5l-7.6 8.7 9 11.8h-7l-5.5-7.2-6.3 7.2H.8l8.1-9.3L.3 2.25h7.2l5 6.6 5.7-6.6zm-1.2 18.4h1.9L7.1 4.2H5.1l11.9 16.4z"/></svg>
            </a>
            <a class="bismika-share-btn bismika-share-btn--fb" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12c0-6.6-5.4-12-12-12S0 5.4 0 12c0 6 4.4 11 10.1 11.9v-8.4H7.1V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.3l-.5 3.5h-2.8v8.4C19.6 23 24 18 24 12z"/></svg>
            </a>
            <a class="bismika-share-btn bismika-share-btn--wa" href="<?php echo esc_url( 'https://wa.me/?text=' . $share_title . '%20' . $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4l-2-1c-.3-.1-.5-.2-.7.2l-.9 1.1c-.2.2-.3.3-.6.1-.3-.1-1.2-.4-2.2-1.4-.8-.7-1.4-1.6-1.5-1.9-.2-.3 0-.4.1-.6l.4-.4c.1-.1.2-.3.3-.5.1-.2 0-.3 0-.5l-1-2.3c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.1 1.1-1.1 2.7s1.2 3.1 1.3 3.3c.1.2 2.3 3.5 5.5 4.9.8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 2-.8 2.2-1.6.3-.8.3-1.5.2-1.6-.1-.2-.3-.3-.6-.4zM12 21.8c-1.8 0-3.5-.5-5-1.3l-.4-.2-3.6 1 1-3.5-.2-.4A9.8 9.8 0 0 1 12 2.2c5.4 0 9.8 4.4 9.8 9.8 0 5.4-4.4 9.8-9.8 9.8zM12 0C5.4 0 0 5.4 0 12c0 2.1.5 4.1 1.6 5.9L0 24l6.3-1.6C8 23.4 10 24 12 24c6.6 0 12-5.4 12-12S18.6 0 12 0z"/></svg>
            </a>
            <a class="bismika-share-btn bismika-share-btn--tg" href="<?php echo esc_url( 'https://t.me/share/url?url=' . $share_url . '&text=' . $share_title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Telegram', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.9 0C5.3 0 0 5.4 0 12s5.3 12 11.9 12c6.7 0 12.1-5.4 12.1-12S18.6 0 11.9 0zm5.6 8.2l-1.8 8.7c-.1.6-.5.7-1 .5l-2.8-2.1-1.4 1.3c-.1.2-.3.3-.6.3l.2-2.9 5.2-4.7c.2-.2 0-.3-.3-.1L8.8 13.4l-2.7-.9c-.6-.2-.6-.6.1-.8l10.6-4.1c.5-.2.9.1.7.6z"/></svg>
            </a>
            <a class="bismika-share-btn bismika-share-btn--reddit" href="<?php echo esc_url( 'https://www.reddit.com/submit?url=' . $share_url . '&title=' . $share_title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Reddit', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#ff4500"/><g fill="#fff"><path d="M12 16.5c-2.5 0-4.5-1.5-4.5-3.5 0-.5.1-1 .3-1.4-.2-.1-.5-.2-.7-.2-1.1 0-2 .9-2 2s.9 2 2 2c.4 0 .8-.1 1.1-.3.8 1.2 2.3 2 3.8 2s3-.8 3.8-2c.3.2.7.3 1.1.3 1.1 0 2-.9 2-2s-.9-2-2-2c-.2 0-.5.1-.7.2.2.4.3.9.3 1.4 0 2-2 3.5-4.5 3.5z"/><circle cx="9.5" cy="11" r="1"/><circle cx="14.5" cy="11" r="1"/><path d="M12 8c-1.7 0-3.1.8-3.8 2 .4-.1.8-.2 1.3-.2 1.4 0 2.7.6 3.5 1.5.8-.9 2.1-1.5 3.5-1.5.5 0 .9.1 1.3.2-.7-1.2-2.1-2-3.8-2zm3.5-3c0 .8.7 1.5 1.5 1.5s1.5-.7 1.5-1.5-.7-1.5-1.5-1.5-1.5.7-1.5 1.5zm-1.3 1c-.3.1-.6.2-.8.4l2.1 2.1c.2.2.5.2.7 0 .2-.2.2-.5 0-.7l-2-2c.2-.1.5-.2.7-.2.1 0 .2 0 .3-.1-.4-.3-.9-.6-1.5-.6-.2 0-.3 0-.5.1z"/></g></svg>
            </a>
            <a class="bismika-share-btn bismika-share-btn--pinterest" href="<?php echo esc_url( 'https://pinterest.com/pin/create/button/?url=' . $share_url . '&description=' . $share_title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Pinterest', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.6 0 12 0zm0 21.8c-5.4 0-9.8-4.4-9.8-9.8S6.6 2.2 12 2.2s9.8 4.4 9.8 9.8-4.4 9.8-9.8 9.8zm4.2-14.4c0-1.4-1.1-2.5-2.5-2.5S11.2 6 11.2 7.4s1.1 2.5 2.5 2.5 2.5-1.1 2.5-2.5zm-6.7 4.5c-.8 0-1.5.7-1.5 1.5s.7 1.5 1.5 1.5 1.5-.7 1.5-1.5-.7-1.5-1.5-1.5zm5.2 0c-.8 0-1.5.7-1.5 1.5s.7 1.5 1.5 1.5 1.5-.7 1.5-1.5-.7-1.5-1.5-1.5z"/></svg>
            </a>
            <a class="bismika-share-btn bismika-share-btn--threads" href="<?php echo esc_url( 'https://threads.net/intent/post?text=' . $share_title . '%20' . $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Threads', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm3.5 7.5c0 1.9-1.6 3.5-3.5 3.5s-3.5-1.6-3.5-3.5 1.6-3.5 3.5-3.5 3.5 1.6 3.5 3.5zm-3.5 5c-2.8 0-5-2.2-5-5s2.2-5 5-5 5 2.2 5 5-2.2 5-5 5z"/></svg>
            </a>
            <a class="bismika-share-btn bismika-share-btn--mastodon" href="#" data-mastodon-share="<?php echo esc_attr( $share_url ); ?>" data-mastodon-title="<?php echo esc_attr( $share_title ); ?>" aria-label="<?php esc_attr_e( 'Share on Mastodon', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.2 2.1c-2.8 0-5.1 2.3-5.1 5.1v8.5c0 2.8 2.3 5.1 5.1 5.1h1.6c2.8 0 5.1-2.3 5.1-5.1v-8.5c0-2.8-2.3-5.1-5.1-5.1h-1.6zm2.4 3.2c0 1.3-.1 2.4-1.1 2.4s-1.1-1.1-1.1-2.4.1-2.4 1.1-2.4 1.1 1.1 1.1 2.4zm0 3.2c0 1.3-.1 2.4-1.1 2.4s-1.1-1.1-1.1-2.4.1-2.4 1.1-2.4 1.1 1.1 1.1 2.4zm0 3.2c0 1.3-.1 2.4-1.1 2.4s-1.1-1.1-1.1-2.4.1-2.4 1.1-2.4 1.1 1.1 1.1 2.4z"/></svg>
            </a>
            <a class="bismika-share-btn bismika-share-btn--truth" href="<?php echo esc_url( 'https://truthsocial.com/share?url=' . $share_url . '&text=' . $share_title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Truth Social', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm3.5 7.5c0 1.9-1.6 3.5-3.5 3.5s-3.5-1.6-3.5-3.5 1.6-3.5 3.5-3.5 3.5 1.6 3.5 3.5zm-3.5 5c-2.8 0-5-2.2-5-5s2.2-5 5-5 5 2.2 5 5-2.2 5-5 5z"/></svg>
            </a>
            <button type="button" class="bismika-share-btn bismika-share-btn--copy" data-url="<?php echo esc_attr( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Copy link', 'bismika' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            </button>
        </div>

        <?php if ( bismika_opt( 'bismika_show_post_nav' ) ) :
            the_post_navigation( [
                'prev_text' => '&larr; <span class="nav-subtitle">%title</span>',
                'next_text' => '<span class="nav-subtitle">%title</span> &rarr;',
            ] );
        endif; ?>

        <?php if ( bismika_opt( 'bismika_show_related' ) ) :
            $related_count = max( 2, min( 6, (int) bismika_opt( 'bismika_related_count' ) ) );
            $current_id    = get_the_ID();
            $cache_key     = 'bismika_related_' . $current_id . '_' . $related_count;
            $related_ids   = get_transient( $cache_key );

            if ( false === $related_ids ) {
                // Seed RAND() with the post ID so each post gets a stable-but-varied
                // selection. Much cheaper than unseeded ORDER BY RAND() on large tables.
                $related_raw = new WP_Query( [
                    'cat'            => $cats ? $cats[0]->term_id : 0,
                    'posts_per_page' => $related_count,
                    'post__not_in'   => [ $current_id ],
                    'no_found_rows'  => true,
                    'orderby'        => 'RAND(' . $current_id . ')',
                    'fields'         => 'ids',
                ] );
                $related_ids = $related_raw->posts ?: [];
                // Cache for 12 hours — invalidated automatically when post is updated
                set_transient( $cache_key, $related_ids, 12 * HOUR_IN_SECONDS );
            }

            $related = new WP_Query( [
                'post__in'       => $related_ids ?: [ 0 ],
                'posts_per_page' => $related_count,
                'no_found_rows'  => true,
                'orderby'        => 'post__in',
            ] );
            if ( $related->have_posts() ) : ?>
            <div class="bismika-related">
                <?php bismika_section_title( __( 'Related Articles', 'bismika' ), 'h3' ); ?>
                <div class="bismika-grid bismika-grid--3col">
                    <?php while ( $related->have_posts() ) : $related->the_post(); ?>
                        <?php get_template_part( 'template-parts/post-card' ); ?>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        <?php endif; endif; ?>

    </article>

    <!-- Print source - only visible when printing -->
    <div class="bismika-print-source">
        <p><strong>Source:</strong> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
        <p><strong>URL:</strong> <?php echo esc_url( get_permalink() ); ?></p>
        <p><strong>Published:</strong> <?php echo esc_html( get_the_date() ); ?></p>
        <?php if ( get_the_date() !== get_the_modified_date() ) : ?>
        <p><strong>Last Updated:</strong> <?php echo esc_html( get_the_modified_date() ); ?></p>
        <?php endif; ?>
    </div>

    <?php comments_template(); ?>

<?php endwhile; ?>
</div><!-- .bismika-single-wrap -->
</div><!-- .bismika-container -->
</main>

<?php
// Enriched ScholarlyArticle Schema for SEO (breadcrumbs handled by bismika_breadcrumbs() Microdata)
if ( bismika_should_output_schema() ) :
    $categories = get_the_category();
    $category_names = array_map( function( $c ) { return $c->name; }, $categories );
    $tags = get_the_tags();
    $tag_names = $tags ? array_map( function( $t ) { return $t->name; }, $tags ) : [];
    $content_raw = get_post_field( 'post_content', get_the_ID() );
    $word_count = str_word_count( wp_strip_all_tags( $content_raw ) );

    $article_schema = [
        '@context'           => 'https://schema.org',
        '@type'              => 'ScholarlyArticle',
        'headline'           => get_the_title(),
        'abstract'           => wp_trim_words( wp_strip_all_tags( get_the_excerpt() ?: $content_raw ), 50 ),
        'description'        => get_the_excerpt() ?: wp_trim_words( wp_strip_all_tags( $content_raw ), 30 ),
        'url'                => get_permalink(),
        'datePublished'      => get_the_date( 'c' ),
        'dateModified'       => get_the_modified_date( 'c' ),
        'wordCount'          => $word_count,
        'inLanguage'         => get_bloginfo( 'language' ),
        'isAccessibleForFree' => true,
        'genre'              => 'Muslim Apologetics',
        'author'             => [
            '@type' => 'Person',
            'name'  => bismika_get_author_name(),
            // If this post uses the guest-author meta field, we can't link to
            // a WordPress author archive (there isn't one). Fall back to the
            // post URL itself as the author entity anchor, which is valid schema.
            'url'   => get_post_meta( get_the_ID(), 'guest-author', true )
                       ? get_permalink()
                       : get_author_posts_url( get_the_author_meta( 'ID' ) ),
        ],
        'publisher'          => [
            '@type' => 'Organization',
            'name'  => get_bloginfo( 'name' ),
            'logo'  => [
                '@type' => 'ImageObject',
                'url'   => BISMIKA_LOGO_URL,
            ],
        ],
        'image'              => get_the_post_thumbnail_url( null, 'full' ) ?: BISMIKA_LOGO_URL,
        'mainEntityOfPage'   => [
            '@type' => 'WebPage',
            '@id'   => get_permalink(),
        ],
        'speakable'          => [
            '@type'       => 'SpeakableSpecification',
            'cssSelector' => [
                '.bismika-single-title',
                '.bismika-single-content',
            ],
        ],
    ];

    if ( ! empty( $category_names ) ) {
        $article_schema['articleSection'] = $category_names;
    }
    if ( ! empty( $tag_names ) ) {
        $article_schema['keywords'] = implode( ', ', $tag_names );
    }
    ?>
    <script type="application/ld+json">
    <?php echo wp_json_encode( $article_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>
    </script>
<?php endif; ?>

<?php get_footer(); ?>
