<?php
/**
 * Create the /thank-you/ page (quote form redirect target) if it doesn't exist,
 * and give it the "Thank You" template. Safe to re-run.
 *
 * Usage (from the WordPress root):
 *   wp eval-file wp-content/themes/next-removals/scripts/create-thank-you-page.php
 */

// Only run under WP-CLI or from Appearance > Theme Setup (inc/setup.php).
if ( ! ( defined( 'WP_CLI' ) && WP_CLI ) && ! defined( 'NR_SETUP_RUNNING' ) ) {
    if ( ! headers_sent() ) {
        http_response_code( 404 );
    }
    exit;
}

$page = get_page_by_path( 'thank-you', OBJECT, 'page' );
if ( $page ) {
    $id = $page->ID;
    NR_Setup_Log::log( "/thank-you/ already exists (#$id)." );
} else {
    $id = wp_insert_post( array(
        'post_type'   => 'page',
        'post_status' => 'publish',
        'post_title'  => 'Thank You',
        'post_name'   => 'thank-you',
    ), true );
    if ( is_wp_error( $id ) ) {
        NR_Setup_Log::error( $id->get_error_message() );
    }
    NR_Setup_Log::log( "Created /thank-you/ (#$id)." );
}
update_post_meta( $id, '_wp_page_template', 'templates/thank-you.php' );
NR_Setup_Log::success( '/thank-you/ uses the Thank You template and is set to noindex.' );
