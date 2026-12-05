<?php
/**
 * Build the main menu and assign it to the "Primary Menu" location.
 *
 *   Home
 *   About Us
 *   Our Services   -> all 6 Service Page pages (in menu order)
 *   Service Areas  -> all Area Page pages
 *   Blog
 *   FAQ
 *
 * Non-destructive: creates a NEW menu called "Main Menu (theme)" (or rebuilds
 * that menu if this script made it before) and points the Primary location at
 * it. Any menu that was assigned before is left untouched, so you can switch
 * back in Appearance > Menus > Manage Locations.
 *
 * Run AFTER scripts/migrate-area-pages.php and scripts/migrate-service-pages.php.
 *
 * Usage (from the WordPress root):
 *   wp eval-file wp-content/themes/next-removals/scripts/rebuild-main-menu.php
 */

// Only run under WP-CLI or from Appearance > Theme Setup (inc/setup.php).
if ( ! ( defined( 'WP_CLI' ) && WP_CLI ) && ! defined( 'NR_SETUP_RUNNING' ) ) {
    if ( ! headers_sent() ) {
        http_response_code( 404 );
    }
    exit;
}

$nr_menu_name = 'Main Menu (theme)';
$nr_locations = get_nav_menu_locations();
$nr_previous  = isset( $nr_locations['primary'] ) ? wp_get_nav_menu_object( $nr_locations['primary'] ) : false;

// Create the menu, or empty it if this script created it before.
$nr_menu = wp_get_nav_menu_object( $nr_menu_name );
if ( $nr_menu ) {
    foreach ( (array) wp_get_nav_menu_items( $nr_menu->term_id, array( 'post_status' => 'any' ) ) as $item ) {
        wp_delete_post( $item->ID, true );
    }
    $nr_menu_id = $nr_menu->term_id;
} else {
    $nr_menu_id = wp_create_nav_menu( $nr_menu_name );
    if ( is_wp_error( $nr_menu_id ) ) {
        NR_Setup_Log::error( $nr_menu_id->get_error_message() );
    }
}

$nr_position = 0;
$nr_add      = function ( $title, $args, $parent = 0 ) use ( $nr_menu_id, &$nr_position ) {
    $nr_position++;
    $id = wp_update_nav_menu_item( $nr_menu_id, 0, array_merge( array(
        'menu-item-title'     => $title,
        'menu-item-status'    => 'publish',
        'menu-item-parent-id' => $parent,
        'menu-item-position'  => $nr_position,
    ), $args ) );
    if ( is_wp_error( $id ) ) {
        NR_Setup_Log::error( "$title: " . $id->get_error_message() );
    }
    return $id;
};
$nr_page_item = function ( $page ) {
    return array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID );
};
$nr_link_or_page = function ( $slug, $fallback_url ) use ( $nr_page_item ) {
    $page = get_page_by_path( $slug, OBJECT, 'page' );
    return $page ? $nr_page_item( $page ) : array( 'menu-item-type' => 'custom', 'menu-item-url' => $fallback_url );
};

$nr_add( 'Home', array( 'menu-item-type' => 'custom', 'menu-item-url' => home_url( '/' ) ) );
$nr_add( 'About Us', $nr_link_or_page( 'about-us', home_url( '/about-us/' ) ) );

$nr_services_parent = $nr_add( 'Our Services', $nr_link_or_page( 'services', home_url( '/services/' ) ) );
$nr_service_pages   = nr_pages_with_template( NR_SERVICE_TEMPLATE );
foreach ( $nr_service_pages as $page ) {
    $nr_add( nr_menu_service_label( $page ), $nr_page_item( $page ), $nr_services_parent );
}

$nr_areas_parent = $nr_add( 'Service Areas', $nr_link_or_page( 'service-areas', home_url( '/service-areas/' ) ) );
$nr_area_pages   = nr_pages_with_template( NR_AREA_TEMPLATE );
foreach ( $nr_area_pages as $page ) {
    $nr_add( nr_menu_area_label( $page ) . ' Removals', $nr_page_item( $page ), $nr_areas_parent );
}

$nr_add( 'Blog', $nr_link_or_page( 'blog', home_url( '/blog/' ) ) );
$nr_add( 'FAQ', $nr_link_or_page( 'faq', home_url( '/faq/' ) ) );

$nr_locations['primary'] = $nr_menu_id;
set_theme_mod( 'nav_menu_locations', $nr_locations );

NR_Setup_Log::log( sprintf( 'Services: %s', implode( ', ', array_map( 'nr_menu_service_label', $nr_service_pages ) ) ) );
NR_Setup_Log::log( sprintf( 'Areas: %s', implode( ', ', array_map( 'nr_menu_area_label', $nr_area_pages ) ) ) );
if ( $nr_previous && (int) $nr_previous->term_id !== (int) $nr_menu_id ) {
    NR_Setup_Log::log( "Previous primary menu \"{$nr_previous->name}\" was kept (no longer assigned)." );
}
NR_Setup_Log::success( "\"$nr_menu_name\" assigned to Primary Menu with $nr_position items." );
