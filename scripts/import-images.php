<?php
/**
 * Import the theme's externally hosted images (i.ibb.co) into the Media Library.
 *
 * For each image: download, convert to WebP, rename, import with alt text.
 * Writes a CSV of old URL -> attachment ID and stores the IDs in the
 * `nr_image_ids` option, which nr_image() (inc/images.php) reads.
 * Also sets the imported logo as the site's Custom Logo.
 *
 * Safe to re-run: images already imported (matched by their source URL) are
 * reused, and their alt text is refreshed.
 *
 * Usage (from the WordPress root):
 *   wp eval-file wp-content/themes/next-removals/scripts/import-images.php
 *   wp eval-file wp-content/themes/next-removals/scripts/import-images.php /path/to/output.csv
 *
 * Default CSV location: wp-content/uploads/nr-image-import.csv
 */

// Only run under WP-CLI or from Appearance > Theme Setup (inc/setup.php).
if ( ! ( defined( 'WP_CLI' ) && WP_CLI ) && ! defined( 'NR_SETUP_RUNNING' ) ) {
    if ( ! headers_sent() ) {
        http_response_code( 404 );
    }
    exit;
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/**
 * Mapping approved for AUDIT.md section 3.
 * key => array( source URL, new filename, alt text ).
 * The ChatGPT-edited van image is deliberately not imported.
 */
$nr_images = array(
    'hero'                    => array( 'https://i.ibb.co/Nn6hx3kZ/Whats-App-Image-2026-05-29-at-4-54-44-PM.jpg', 'next-removals-luton-van-manchester.webp', 'Next Removals Luton van parked on a residential street' ),
    'logo'                    => array( 'https://i.ibb.co/DHXZttNq/Whats-App-Image-2026-05-20-at-2-08-33-PM.jpg', 'next-removals-logo.webp', 'Next Removals logo' ),
    'van-loaded-boxes'        => array( 'https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg', 'removal-van-loaded-with-boxes.webp', 'Inside a removal van loaded with stacked boxes and a pallet truck' ),
    'luton-van'               => array( 'https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg', 'luton-box-van-manchester.webp', 'White Luton box van used for removals' ),
    'crate-tail-lift'         => array( 'https://i.ibb.co/21NDny0N/Whats-App-Image-2026-05-20-at-3-04-22-PM.jpg', 'wooden-crate-on-van-tail-lift.webp', "Wooden crate being unloaded on a lorry's tail lift" ),
    'pallet-loading-lorry'    => array( 'https://i.ibb.co/GQMssZNQ/Whats-App-Image-2026-05-20-at-3-04-25-PM.jpg', 'pallet-of-boxes-loading-lorry.webp', 'Shrink-wrapped pallet of boxes on a pallet truck, ready to load' ),
    'wrapped-pallet-warehouse'=> array( 'https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg', 'wrapped-pallet-of-boxes-warehouse.webp', 'Pallet stacked high with wrapped boxes in a warehouse' ),
    'black-pallet-van'        => array( 'https://i.ibb.co/jZDMnfGB/Whats-App-Image-2026-05-20-at-3-04-23-PM.jpg', 'black-wrapped-pallet-beside-van.webp', 'Pallet wrapped in black stretch film next to a white van' ),
    'movers-wrapping-sofa'    => array( 'https://i.ibb.co/qF3b2Qwk/12404.jpg', 'movers-wrapping-sofa-house-move.webp', 'Two movers wrapping a sofa in protective plastic before a house move' ),
    'couple-packing'          => array( 'https://i.ibb.co/sd1qywtN/18194.jpg', 'couple-packing-boxes-house-move.webp', 'Couple packing moving boxes at home while their dog watches' ),
    'office-move'             => array( 'https://i.ibb.co/Y75bs8gx/66036.jpg', 'office-move-boxes-commercial-removal.webp', 'Staff organising boxes during an office move' ),
    'couple-unloading-van'    => array( 'https://i.ibb.co/RVLgMGn/23769.jpg', 'couple-unloading-van-new-home.webp', 'Couple unloading a moving box from a van outside their new home' ),
    'van-driver'              => array( 'https://i.ibb.co/vCxFqRKf/image.png', 'van-driver-phone-clipboard.webp', 'Van driver on the phone with a clipboard beside a white van' ),
);

/** Old URLs that are not imported, recorded in the CSV for the record. */
$nr_not_imported = array(
    'https://i.ibb.co/35z0dCWm/Chat-GPT-Image-May-31-2026-12-22-26-PM.png' => array( 'luton-van', 'AI-edited image: not imported; removed from homepage gallery, About Us now uses luton-van' ),
);

$nr_csv_path = ! empty( $args[0] ) ? $args[0] : trailingslashit( wp_upload_dir()['basedir'] ) . 'nr-image-import.csv';

/** Find an attachment previously imported from $url. */
$nr_find_existing = function ( $url ) {
    $found = get_posts( array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'meta_key'       => '_nr_source_url',
        'meta_value'     => $url,
        'fields'         => 'ids',
        'posts_per_page' => 1,
    ) );
    return $found ? (int) $found[0] : 0;
};

$nr_ids   = get_option( 'nr_image_ids', array() );
$nr_ids   = is_array( $nr_ids ) ? $nr_ids : array();
$nr_rows  = array();
$nr_fails = 0;

foreach ( $nr_images as $key => $image ) {
    list( $url, $filename, $alt ) = $image;
    $title = ucwords( str_replace( '-', ' ', preg_replace( '/\.webp$/', '', $filename ) ) );

    $id = $nr_find_existing( $url );
    if ( $id ) {
        NR_Setup_Log::log( sprintf( '%-26s already imported as #%d', $key, $id ) );
    } else {
        // 1. Download.
        $tmp = download_url( $url, 60 );
        if ( is_wp_error( $tmp ) ) {
            NR_Setup_Log::warning( "$key: download failed: " . $tmp->get_error_message() );
            $nr_fails++;
            continue;
        }

        // 2. Convert to WebP under the new filename.
        $editor = wp_get_image_editor( $tmp );
        if ( is_wp_error( $editor ) ) {
            @unlink( $tmp );
            NR_Setup_Log::warning( "$key: cannot open image: " . $editor->get_error_message() );
            $nr_fails++;
            continue;
        }
        $editor->set_quality( 82 );
        $webp_path = trailingslashit( get_temp_dir() ) . wp_unique_filename( get_temp_dir(), $filename );
        $saved     = $editor->save( $webp_path, 'image/webp' );
        @unlink( $tmp );
        if ( is_wp_error( $saved ) ) {
            NR_Setup_Log::warning( "$key: WebP conversion failed: " . $saved->get_error_message() );
            $nr_fails++;
            continue;
        }

        // 3. Import into the Media Library (moves the temp file into uploads).
        $id = media_handle_sideload(
            array( 'name' => $filename, 'tmp_name' => $saved['path'] ),
            0,
            $title
        );
        if ( is_wp_error( $id ) ) {
            @unlink( $saved['path'] );
            NR_Setup_Log::warning( "$key: import failed: " . $id->get_error_message() );
            $nr_fails++;
            continue;
        }
        update_post_meta( $id, '_nr_source_url', esc_url_raw( $url ) );
        update_post_meta( $id, '_nr_image_key', $key );
        NR_Setup_Log::log( sprintf( '%-26s imported as #%d (%s)', $key, $id, $filename ) );
    }

    // Alt text (set on every run so edits to the mapping are applied).
    update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $alt ) );

    $nr_ids[ $key ] = (int) $id;
    $nr_rows[]      = array( $url, $id, $key, basename( get_attached_file( $id ) ), '' );
}

foreach ( $nr_not_imported as $url => $info ) {
    $nr_rows[] = array( $url, isset( $nr_ids[ $info[0] ] ) ? $nr_ids[ $info[0] ] : '', $info[0], '', $info[1] );
}

// Store IDs for nr_image() and set the Custom Logo.
update_option( 'nr_image_ids', $nr_ids, false );
if ( ! empty( $nr_ids['logo'] ) ) {
    set_theme_mod( 'custom_logo', $nr_ids['logo'] );
    NR_Setup_Log::log( 'Custom Logo set to #' . $nr_ids['logo'] );
}

// 4. CSV: old URL -> attachment ID.
$fh = fopen( $nr_csv_path, 'w' );
if ( ! $fh ) {
    NR_Setup_Log::error( "Cannot write CSV to $nr_csv_path" );
}
fputcsv( $fh, array( 'old_url', 'attachment_id', 'key', 'new_file', 'note' ), ',', '"', '\\' );
foreach ( $nr_rows as $row ) {
    fputcsv( $fh, $row, ',', '"', '\\' );
}
fclose( $fh );
NR_Setup_Log::log( "CSV written: $nr_csv_path" );

if ( $nr_fails ) {
    NR_Setup_Log::error( "$nr_fails image(s) failed. Fix the warnings above and re-run; imported images are skipped.", false );
} else {
    NR_Setup_Log::success( count( $nr_ids ) . ' images ready.' );
}
