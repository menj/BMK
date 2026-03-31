<?php
/**
 * inc/helpers.php — Miscellaneous helper functions.
 *
 * Contains utility functions used across multiple template files:
 *   - bismika_pagination()     — Archive pagination links
 *   - bismika_archive_header() — Archive title + description row
 *   - bismika_archive_layout() — Standard 2/3 + 1/3 archive layout wrapper
 *   - bismika_section_label()  — Homepage section title with option override
 *
 * These are kept separate from template-tags.php (which handles post-level
 * output) and queries.php (which handles WP_Query logic).
 *
 * @package Bismika_Allahuma
 * @since   1.3.0
 * @since   1.5.1 Full annotation pass
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Print archive pagination links.
 *
 * Uses WordPress's the_posts_pagination() with mid_size=2 for compact display.
 * Styled by main.css .page-numbers rules.
 */
function bismika_pagination() {
    the_posts_pagination( [
        'mid_size'  => 2,
        'prev_text' => '&larr; ' . __( 'Previous', 'bismika' ),
        'next_text' => __( 'Next', 'bismika' ) . ' &rarr;',
    ] );
}

/**
 * Print the archive title row (h1 + optional description).
 *
 * Handles all archive types: search, tag, author, date, and generic.
 * Used by archive.php, tag.php, date.php, search.php.
 */
function bismika_archive_header() {
    ?>
    <div class="bismika-archive-title-row">
        <h1 class="bismika-archive-title">
            <?php
            if ( is_search() ) {
                printf( __( 'Search: %s', 'bismika' ), '<span>' . get_search_query() . '</span>' );
            } elseif ( is_tag() ) {
                single_tag_title( __( 'Tag: ', 'bismika' ) );
            } elseif ( is_author() ) {
                $author = get_queried_object();
                echo esc_html( $author->display_name );
            } elseif ( is_day() ) {
                echo get_the_date();
            } elseif ( is_month() ) {
                echo get_the_date( 'F Y' );
            } elseif ( is_year() ) {
                echo get_the_date( 'Y' );
            } else {
                the_archive_title();
            }
            ?>
        </h1>
        <?php
        $desc = get_the_archive_description();
        if ( $desc ) echo '<div class="bismika-archive-desc">' . wp_kses_post( $desc ) . '</div>';
        ?>
    </div>
    <?php
}

/**
 * Print a standard 2/3 + 1/3 archive layout with sidebar.
 *
 * Wraps $main_callback output in the archive-main column and
 * includes get_sidebar() for the right column.
 * Used by archive.php, tag.php, author.php, date.php, search.php.
 *
 * @param callable $main_callback Function that outputs the main content area.
 */
function bismika_archive_layout( $main_callback ) {
    ?>
    <div class="bismika-archive-layout">
        <div class="bismika-archive-main">
            <?php $main_callback(); ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
    <?php
}

/**
 * Get homepage section title — option override or default label.
 *
 * Checks Theme Options for a custom title; falls back to the default.
 * Defined here (not in front-page.php) to avoid redeclaration if the
 * template loads more than once.
 *
 * @param string $key     Section key (e.g., 'opinions', 'islam').
 * @param string $default Default label if no override is set.
 * @return string The section title to display.
 */
function bismika_section_label( $key, $default ) {
    $override = bismika_opt( 'bismika_title_' . $key );
    return $override ?: $default;
}

/**
 * Print Schema.org compliant breadcrumbs.
 *
 * Outputs a breadcrumb trail with JSON-LD markup for search engines.
 * Structure: Home > [Category/Parent] > [Current Page]
 * Used on single posts and archives.
 *
 * @since 1.8.4
 */
function bismika_breadcrumbs() {
    if ( is_front_page() || is_home() ) return;

    $sep = '<span class="bismika-breadcrumb-sep">&rsaquo;</span>';
    $home = __( 'Home', 'bismika' );

    echo '<nav class="bismika-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'bismika' ) . '">';
    echo '<div class="bismika-container">';
    echo '<ul itemscope itemtype="https://schema.org/BreadcrumbList">';

    // Item 1: Home
    echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
    echo '<a itemprop="item" href="' . esc_url( home_url( '/' ) ) . '">';
    echo '<span itemprop="name">' . esc_html( $home ) . '</span></a>';
    echo '<meta itemprop="position" content="1" /></li>';

    echo $sep;

    $pos = 2;

    if ( is_category() || is_singular( 'post' ) ) {
        $cats = get_the_category();
        if ( $cats ) {
            $cat = $cats[0];
            echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<a itemprop="item" href="' . esc_url( get_category_link( $cat->term_id ) ) . '">';
            echo '<span itemprop="name">' . esc_html( $cat->name ) . '</span></a>';
            echo '<meta itemprop="position" content="' . $pos . '" /></li>';
            echo $sep;
            $pos++;
        }
    }

    if ( is_singular() ) {
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name" class="bismika-breadcrumb-current">' . get_the_title() . '</span>';
        echo '<meta itemprop="position" content="' . $pos . '" /></li>';
    } elseif ( is_tag() ) {
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name" class="bismika-breadcrumb-current">' . single_tag_title( '', false ) . '</span>';
        echo '<meta itemprop="position" content="' . $pos . '" /></li>';
    } elseif ( is_author() ) {
        $author = get_queried_object();
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name" class="bismika-breadcrumb-current">' . esc_html( $author->display_name ) . '</span>';
        echo '<meta itemprop="position" content="' . $pos . '" /></li>';
    } elseif ( is_date() ) {
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name" class="bismika-breadcrumb-current">' . get_the_archive_title() . '</span>';
        echo '<meta itemprop="position" content="' . $pos . '" /></li>';
    } elseif ( is_search() ) {
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name" class="bismika-breadcrumb-current">' . sprintf( __( 'Search: %s', 'bismika' ), get_search_query() ) . '</span>';
        echo '<meta itemprop="position" content="' . $pos . '" /></li>';
    }

    echo '</ul>';
    echo '</div>';
    echo '</nav>';
}
