<?php
/**
 * inc/template-tags.php — Reusable template output functions.
 *
 * These functions produce HTML output for common UI elements:
 *   - bismika_image_fallback()   — Filter: serve best available crop when originals are missing
 *   - bismika_get_thumbnail()    — Post thumbnail with placeholder fallback
 *   - bismika_thumbnail_filter() — Filter: inject onerror on all thumbnails
 *   - bismika_section_title()    — Section heading with blue underline accent
 *   - bismika_post_meta()        — Inline meta: category · author · date
 *   - bismika_post_card()        — Full post card (image + meta + title)
 *   - bismika_sidebar_latest()   — "Latest Articles" sidebar widget
 *
 * @package Bismika_Allahuma
 * @since   1.0.0
 * @since   1.5.1   Full annotation pass
 * @since   1.5.5 Added bismika_image_fallback() for missing full-size originals
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =============================================================
   IMAGE FALLBACK — Serve best available crop when originals are missing
   =============================================================
   The original installation generated cropped thumbnails
   (e.g. -600x400.png) but some full-size originals were not preserved
   during migration. WordPress falls back to the full-size URL when a
   requested size isn't found — if that file is also missing, the <img>
   tag 404s silently.

   This filter intercepts wp_get_attachment_image_src() and checks whether
   the returned file actually exists on disk. If not, it tries two
   recovery strategies:

     Strategy 1: Scan attachment metadata ['sizes'] for the largest
                 crop that exists on disk.

     Strategy 2: If metadata is empty/corrupt (common with legacy
                 imports), do a filesystem glob for files matching
                 {basename}-*.{ext} in the same directory and pick
                 the largest by filesize.

   @since 1.5.5  Fixes broken featured images on posts migrated from legacy system.
   ============================================================= */
add_filter( 'wp_get_attachment_image_src', 'bismika_image_fallback', 10, 4 );
function bismika_image_fallback( $image, $attachment_id, $size, $icon ) {
    if ( ! $image || ! is_array( $image ) ) {
        return $image;
    }

    // Convert URL to local file path and check existence.
    $upload_dir = wp_get_upload_dir();
    $base_url   = $upload_dir['baseurl'];
    $base_path  = $upload_dir['basedir'];
    $url        = $image[0];

    // Only handle images inside wp-content/uploads.
    if ( strpos( $url, $base_url ) === false ) {
        return $image;
    }

    $relative = str_replace( $base_url . '/', '', $url );
    $filepath = $base_path . '/' . $relative;

    // File exists — nothing to fix.
    if ( file_exists( $filepath ) ) {
        return $image;
    }

    // ── Strategy 1: Scan attachment metadata for available crops ──
    $meta = wp_get_attachment_metadata( $attachment_id );
    if ( $meta && ! empty( $meta['sizes'] ) ) {
        // Build directory path from metadata's 'file' field.
        $file_dir = '';
        if ( ! empty( $meta['file'] ) ) {
            $d = dirname( $meta['file'] );
            if ( $d && $d !== '.' ) {
                $file_dir = $d;
            }
        }
        // If metadata didn't give a directory, derive from the URL.
        if ( ! $file_dir ) {
            $file_dir = dirname( $relative );
            if ( $file_dir === '.' ) $file_dir = '';
        }

        // Sort sizes by pixel area (largest first).
        $sizes = $meta['sizes'];
        uasort( $sizes, function( $a, $b ) {
            return ( $b['width'] * $b['height'] ) - ( $a['width'] * $a['height'] );
        } );

        $dir_prefix = $file_dir ? $file_dir . '/' : '';
        foreach ( $sizes as $size_data ) {
            $crop_path = $base_path . '/' . $dir_prefix . $size_data['file'];
            if ( file_exists( $crop_path ) ) {
                return [
                    $base_url . '/' . $dir_prefix . $size_data['file'],
                    $size_data['width'],
                    $size_data['height'],
                    true,
                ];
            }
        }
    }

    // ── Strategy 2: Filesystem glob (metadata empty or all crops missing) ──
    // Derive the directory and base filename from the URL path.
    $dir      = dirname( $filepath );
    $info     = pathinfo( $filepath );
    $basename = $info['filename'];  // e.g. "brokeback-missionaries"
    $ext      = isset( $info['extension'] ) ? $info['extension'] : '';

    // Glob for {basename}-*.{ext}  (matches -600x400, -300x200, etc.)
    $pattern = $dir . '/' . $basename . '-*';
    if ( $ext ) {
        $pattern .= '.' . $ext;
    }

    $matches = glob( $pattern );
    if ( $matches && count( $matches ) > 0 ) {
        // Sort by filesize descending — largest crop = best quality.
        usort( $matches, function( $a, $b ) {
            return filesize( $b ) - filesize( $a );
        } );

        $best = $matches[0];
        // Convert path back to URL.
        $best_relative = str_replace( $base_path . '/', '', $best );
        $best_url      = $base_url . '/' . $best_relative;

        // Try to extract dimensions from filename (e.g. -600x400).
        $w = $image[1]; // fallback to original declared width
        $h = $image[2]; // fallback to original declared height
        if ( preg_match( '/-(\d+)x(\d+)\.[a-z]+$/i', $best, $dims ) ) {
            $w = (int) $dims[1];
            $h = (int) $dims[2];
        }

        return [ $best_url, $w, $h, true ];
    }

    // Nothing found — return original (will still 404, but we exhausted all options).
    return $image;
}


/**
 * Return post thumbnail HTML, falling back to placeholder.svg.
 *
 * If the post has a featured image, it's returned with an onerror handler
 * that swaps to the placeholder if the image 404s. If no featured image exists,
 * the placeholder is returned directly.
 *
 * @param string $size Image size name (registered in setup.php).
 * @param array  $attr Additional <img> attributes.
 * @return string HTML <img> tag.
 */
function bismika_get_thumbnail( $size = 'bismika-card', $attr = [] ) {
    // JavaScript fallback: if the image fails to load, swap to placeholder
    $onerror = "this.onerror=null;this.src='" . esc_js( BISMIKA_PLACEHOLDER ) . "';this.classList.add('bismika-placeholder');";

    if ( has_post_thumbnail() ) {
        $attr = wp_parse_args( $attr, [ 'onerror' => $onerror ] );
        return get_the_post_thumbnail( null, $size, $attr );
    }

    // No featured image — return placeholder directly
    $alt = esc_attr( wp_strip_all_tags( get_the_title() ) );
    $cls = 'attachment-' . $size . ' size-' . $size . ' bismika-placeholder';
    return '<img src="' . esc_url( BISMIKA_PLACEHOLDER ) . '" alt="' . $alt . '" class="' . esc_attr( $cls ) . '" loading="lazy" width="600" height="400">';
}

/**
 * Filter: inject onerror fallback on all post thumbnail output.
 *
 * Also strips HTML entities from alt text to prevent double-encoding.
 * If the thumbnail HTML is empty, returns a placeholder.
 *
 * Hooked to 'post_thumbnail_html' filter.
 */
add_filter( 'post_thumbnail_html', 'bismika_thumbnail_filter', 10, 5 );
function bismika_thumbnail_filter( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
    $onerror = "this.onerror=null;this.src='" . esc_js( BISMIKA_PLACEHOLDER ) . "';this.classList.add('bismika-placeholder');";

    if ( $html ) {
        // Clean up alt text — strip HTML tags that sometimes leak in
        $html = preg_replace_callback(
            '/alt=["\']([^"\']*)["\']/',
            fn( $m ) => 'alt="' . esc_attr( wp_strip_all_tags( html_entity_decode( $m[1] ) ) ) . '"',
            $html
        );
        $html = str_replace( '<img ', '<img onerror="' . $onerror . '" ', $html );

        /*
         * Phase 6 — Correct `sizes` attribute for card image grids.
         *
         * WordPress infers sizes='(max-width: 600px) 100vw, 600px' for bismika-card
         * which tells the browser every card is 600px wide or full-width, even on a
         * 375px phone where the grid stacks to 1 column. This is already correct for
         * mobile (1-col = full-width = 100vw), but the intermediate tablet breakpoint
         * is wrong (2-col grid at 480–767px).
         *
         * The bismiaka-thumb size (300×200) is used in sidebar contexts where the
         * container is always narrower — a more accurate sizes string avoids
         * loading a 300px crop when 120px is sufficient.
         *
         * The bismika-featured-large size is used for hero images that genuinely
         * need to be full-width on any screen, so no override is needed.
         */
        $sizes_map = [
            // 3-col grid: mobile = 1-col (full vw), tablet = 2-col, desktop = 3-col
            'bismika-card'  => '(max-width: 479px) calc(100vw - 40px), (max-width: 767px) calc(50vw - 32px), 600px',
            // Sidebar thumb: always narrow (sidebar is ~280px on desktop, full-width stacked on mobile)
            'bismika-thumb' => '(max-width: 767px) calc(100vw - 40px), 300px',
        ];

        if ( is_string( $size ) && isset( $sizes_map[ $size ] ) ) {
            // Replace any existing sizes attribute, or inject one
            if ( strpos( $html, ' sizes=' ) !== false ) {
                $html = preg_replace( '/sizes=["\'][^"\']*["\']/', 'sizes="' . esc_attr( $sizes_map[ $size ] ) . '"', $html );
            } else {
                $html = str_replace( '<img ', '<img sizes="' . esc_attr( $sizes_map[ $size ] ) . '" ', $html );
            }
        }

        return $html;
    }

    // Empty thumbnail HTML — return placeholder
    $cls = 'attachment-' . ( is_string( $size ) ? $size : 'thumbnail' ) . ' bismika-placeholder';
    return '<img src="' . esc_url( BISMIKA_PLACEHOLDER ) . '" alt="' . esc_attr( wp_strip_all_tags( get_the_title( $post_id ) ) ) . '" class="' . esc_attr( $cls ) . '" loading="lazy" width="600" height="400">';
}

/**
 * Print a section heading with the blue underline accent bar.
 *
 * Professional section heading styling with full-width grey line and
 * blue accent overlay for visual hierarchy.
 *
 * @param string $title       Heading text.
 * @param string $tag         HTML tag (default 'h2').
 * @param string $extra_class Additional CSS class(es).
 */
function bismika_section_title( $title, $tag = 'h2', $extra_class = '' ) {
    printf(
        '<%1$s class="bismika-section-title %3$s">%2$s</%1$s>',
        esc_attr( $tag ),
        esc_html( $title ),
        esc_attr( $extra_class )
    );
}

/**
 * Get the display author name for FRONT PAGE contexts.
 * Uses custom guest-author post meta if available, falls back to WordPress author.
 * This preserves the existing front page custom guest author behavior.
 *
 * @param int|null $post_id Post ID (null = current post).
 * @return string Author name to display.
 */
function bismika_get_author_name_front_page( $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    $guest = get_post_meta( $post_id, 'guest-author', true );
    // NOTE: Return value is NOT escaped — callers MUST apply esc_html() before output.
    return $guest ? $guest : get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) );
}

/**
 * Get the display author name for STANDARD contexts (single posts, archives, etc.).
 * Uses standard WordPress author without checking custom guest-author meta.
 * This ensures CGA and standard author management plugins work correctly.
 *
 * @param int|null $post_id Post ID (null = current post).
 * @return string Author name to display.
 */
function bismika_get_author_name( $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    return get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) );
}

/**
 * Legacy function - kept for backward compatibility with front page and cards.
 * This is an alias for bismika_get_author_name_front_page().
 *
 * @deprecated Use bismika_get_author_name_front_page() for front page, bismika_get_author_name() for other contexts.
 * @param int|null $post_id Post ID (null = current post).
 * @return string Author name to display.
 */
function bismika_get_author_name_with_guest( $post_id = null ) {
    return bismika_get_author_name_front_page( $post_id );
}

/**
 * Print inline post meta: category + author + date.
 *
 * Each element can be individually toggled. Used in post cards,
 * featured layouts, and single post headers.
 *
 * @param array $args {
 *     @type bool $show_cat              Show category link. Default true.
 *     @type bool $show_author            Show author name. Default true.
 *     @type bool $show_date             Show publication date. Default true.
 *     @type bool $use_front_page_author Use front page guest author logic. Default false.
 * }
 */
function bismika_post_meta( $args = [] ) {
    $args = wp_parse_args( $args, [
        'show_cat'              => true,
        'show_author'           => true,
        'show_date'             => true,
        'use_front_page_author' => false,
    ] );
    $cats = get_the_category();
    // Choose author function based on context
    $author_func = $args['use_front_page_author'] ? 'bismika_get_author_name_front_page' : 'bismika_get_author_name';
    ?>
    <div class="bismika-post-meta">
        <?php if ( $args['show_cat'] && ! empty( $cats ) ) : ?>
        <span class="bismika-meta-cat">
            <a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>">
                <?php echo esc_html( $cats[0]->name ); ?>
            </a>
        </span>
        <?php endif; ?>
        <?php if ( $args['show_author'] ) : ?>
        <span class="bismika-meta-author"><?php echo esc_html( call_user_func( $author_func ) ); ?></span>
        <?php endif; ?>
        <?php if ( $args['show_date'] ) : ?>
        <time class="bismika-meta-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Print a post card — featured or compact variant.
 *
 * Flexible card component used in grids, featured slots, and related articles.
 * Supports configurable image size, excerpt display, title tag, and CSS class.
 *
 * @param int|null $post_id Post ID (null = current post in the loop).
 * @param array    $args    Configuration options.
 */
function bismika_post_card( $post_id = null, $args = [] ) {
    $args = wp_parse_args( $args, [
        'show_image'            => true,
        'show_excerpt'          => false,
        'show_author'           => true,
        'use_front_page_author' => false,
        'image_size'            => 'bismika-card',
        'title_tag'             => 'h3',
        'extra_class'           => '',
        'featured'              => false,
    ] );

    if ( $post_id ) { global $post; $post = get_post( $post_id ); setup_postdata( $post ); }

    $cats = get_the_category();
    $cls  = 'bismika-post-card' . ( $args['featured'] ? ' bismika-post-card--featured' : '' );
    if ( $args['extra_class'] ) $cls .= ' ' . $args['extra_class'];
    ?>
    <article class="<?php echo esc_attr( $cls ); ?>">
        <?php if ( $args['show_image'] ) : ?>
        <a class="bismika-card-image" href="<?php the_permalink(); ?>">
            <?php echo bismika_get_thumbnail( $args['image_size'] ); ?>
        </a>
        <?php endif; ?>
        <?php if ( $cats ) : ?>
        <div class="bismika-cat-labels">
            <?php foreach ( $cats as $cat ) : ?>
            <span class="bismika-cat-label">
                <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
                    <?php echo esc_html( $cat->name ); ?>
                </a>
            </span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <<?php echo esc_attr( $args['title_tag'] ); ?> class="bismika-card-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </<?php echo esc_attr( $args['title_tag'] ); ?>>
        <?php if ( $args['show_excerpt'] ) : ?>
        <p class="bismika-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
        <?php endif; ?>
        <?php bismika_post_meta( [ 
            'show_author'           => $args['show_author'],
            'use_front_page_author' => $args['use_front_page_author'],
        ] ); ?>
    </article>
    <?php
    if ( $post_id ) wp_reset_postdata();
}

/**
 * Render the "Latest Articles" sidebar list.
 *
 * Shows a simple title + ordered list of recent post links with dates.
 * Used as a fallback when no widgets are assigned to sidebar areas.
 *
 * @param int $count Number of posts to show.
 */
function bismika_sidebar_latest( $count = 10 ) {
    $q = new WP_Query( [ 'posts_per_page' => $count, 'no_found_rows' => true, 'post_status' => 'publish' ] );
    if ( ! $q->have_posts() ) return;
    ?>
    <div class="bismika-sidebar-widget">
        <h3 class="bismika-sidebar-title"><?php esc_html_e( 'Latest Articles', 'bismika' ); ?></h3>
        <ul class="bismika-sidebar-list">
        <?php while ( $q->have_posts() ) : $q->the_post(); ?>
            <li>
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                <span class="bismika-sidebar-date"><?php echo esc_html( get_the_date() ); ?></span>
            </li>
        <?php endwhile; wp_reset_postdata(); ?>
        </ul>
    </div>
    <?php
}

/**
 * Return estimated reading time for a post.
 *
 * Counts words in the post content and divides by 200 WPM.
 * Returns a translated string like "4 min read".
 *
 * @since 1.5.7
 * @param int|null $post_id Post ID (null = current post in the loop).
 * @return string Reading time string.
 */
function bismika_reading_time( $post_id = null ) {
    $content = get_post_field( 'post_content', $post_id ?: get_the_ID() );
    $text    = wp_strip_all_tags( $content );
    // str_word_count() only counts Latin words — it returns 0 for Arabic text.
    // preg_match_all on any whitespace-separated token works across all scripts.
    $words   = preg_match_all( '/\S+/u', $text, $m ) ? count( $m[0] ) : 0;
    $minutes = max( 1, (int) ceil( $words / 200 ) );
    /* translators: %d: number of minutes */
    return sprintf( _n( '%d min read', '%d min read', $minutes, 'bismika' ), $minutes );
}

/**
 * Custom comment callback — outputs a single comment with bismika styling.
 * Includes schema.org Comment markup for SEO and author badges for team members.
 *
 * @since 1.0.0
 * @param WP_Comment $comment The comment object.
 * @param array      $args    Arguments for the comment walker.
 * @param int        $depth   Depth of the comment.
 */
function bismika_comment_callback( $comment, $args, $depth ) {
    $tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
    $comment_permalink = get_comment_link( $comment );
    $comment_date = get_comment_date( 'c', $comment );
    $comment_author_name = get_comment_author( $comment );
    
    // Check if comment author is the site admin/team member
    $is_author = $comment->user_id && user_can( $comment->user_id, 'edit_posts' );
    $avatar_class = $is_author ? 'bismika-comment-avatar bismika-comment-avatar--author' : 'bismika-comment-avatar';
    ?>
    <<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'bismika-comment', $comment ); ?> itemscope itemtype="https://schema.org/Comment">

        <article class="bismika-comment-body">
            <header class="bismika-comment-meta">
                <div class="<?php echo esc_attr( $avatar_class ); ?>">
                    <?php echo get_avatar( $comment, 48, '', '', [ 'extra_attr' => 'itemprop="image"' ] ); ?>
                </div>
                <div class="bismika-comment-info">
                    <span class="bismika-comment-author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                        <span itemprop="name"><?php comment_author_link( $comment ); ?></span>
                    </span>
                    <?php if ( $is_author ) : ?>
                    <span class="bismika-comment-author-badge"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Author', 'bismika' ); ?></span>
                    <?php endif; ?>
                    <span class="bismika-comment-meta-sep">·</span>
                    <time class="bismika-comment-date" datetime="<?php echo esc_attr( $comment_date ); ?>" itemprop="datePublished">
                        <a href="<?php echo esc_url( $comment_permalink ); ?>" itemprop="url">
                            <?php
                            printf(
                                /* translators: 1: date, 2: time */
                                __( '%1$s at %2$s', 'bismika' ),
                                get_comment_date( '', $comment ),
                                get_comment_time()
                            );
                            ?>
                        </a>
                    </time>
                    <?php if ( '0' === $comment->comment_approved ) : ?>
                    <span class="bismika-comment-awaiting">
                        <?php esc_html_e( 'Your comment is awaiting moderation.', 'bismika' ); ?>
                    </span>
                    <?php endif; ?>
                </div>
                
                <div class="bismika-comment-actions">
                    <?php
                    // Reply button with icon
                    comment_reply_link( array_merge( $args, [
                        'add_below' => 'comment',
                        'depth'     => $depth,
                        'max_depth' => $args['max_depth'],
                        'before'    => '<span class="bismika-comment-action-btn bismika-comment-action-btn--reply" title="' . esc_attr__( 'Reply', 'bismika' ) . '"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>',
                        'after'     => '</span>',
                    ] ) );
                    
                    // Edit button with icon (only for authorized users)
                    if ( current_user_can( 'edit_comment', $comment->comment_ID ) ) :
                        edit_comment_link(
                            '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>',
                            '<span class="bismika-comment-action-btn bismika-comment-action-btn--edit" title="' . esc_attr__( 'Edit', 'bismika' ) . '">',
                            '</span>'
                        );
                    endif;
                    ?>
                </div>
            </header>

            <div class="bismika-comment-content" itemprop="text">
                <?php comment_text(); ?>
            </div>
        </article>
    <?php
    // Note: closing tag is handled by wp_list_comments
}
