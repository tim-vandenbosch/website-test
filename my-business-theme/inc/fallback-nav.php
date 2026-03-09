<?php
/**
 * Fallback nav — shown when no menu is assigned to the primary location.
 * Renders a flat list of all published top-level pages.
 */
function mbt_fallback_nav() {
    echo '<ul class="primary-nav">';

    $pages = get_pages( [ 'parent' => 0, 'sort_column' => 'menu_order', 'post_status' => 'publish' ] );
    foreach ( $pages as $page ) {
        $is_current = ( get_the_ID() === $page->ID ) ? ' class="current_page_item"' : '';
        printf(
            '<li%s><a href="%s">%s</a></li>',
            $is_current,
            esc_url( get_permalink( $page->ID ) ),
            esc_html( $page->post_title )
        );
    }

    echo '</ul>';
}
