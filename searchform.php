<?php
/**
 * Custom search form — styled to match bismika design.
 * Overrides the default WP get_search_form() output.
 */
$unique_id = esc_attr( uniqid( 'search-form-' ) );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label for="<?php echo esc_attr( $unique_id ); ?>" class="screen-reader-text">
        <?php esc_html_e( 'Search for:', 'bismika' ); ?>
    </label>
    <input
        type="search"
        id="<?php echo esc_attr( $unique_id ); ?>"
        class="search-field"
        placeholder="<?php esc_attr_e( 'Search&hellip;', 'bismika' ); ?>"
        value="<?php echo esc_attr( get_search_query() ); ?>"
        name="s"
    >
    <button type="submit" class="search-submit">
        <?php esc_html_e( 'Search', 'bismika' ); ?>
    </button>
</form>
