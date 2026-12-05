<?php
/**
 * Theme images from the Media Library.
 *
 * scripts/import-images.php imports the images and stores their attachment IDs
 * in the `nr_image_ids` option (key => ID). Templates refer to images by key:
 *
 *   echo nr_image( 'luton-van', array( 'class' => 'w-full h-full object-cover', 'sizes' => 'half' ) );
 *
 * Alt text comes from the Media Library (edit it there, not in templates).
 * Images are lazy-loaded unless 'hero' => true, which loads eagerly with
 * fetchpriority="high" (use once per page, for the LCP image).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Attachment ID for an image key, or 0 if it has not been imported. */
function nr_image_id( $key ) {
    $ids = get_option( 'nr_image_ids', array() );
    $id  = ( is_array( $ids ) && isset( $ids[ $key ] ) ) ? (int) $ids[ $key ] : 0;
    return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/** URL of an image key at a given size, or '' if not imported. */
function nr_image_url( $key, $size = 'full' ) {
    $id = nr_image_id( $key );
    return $id ? (string) wp_get_attachment_image_url( $id, $size ) : '';
}

/**
 * Named `sizes` values for the layouts the theme uses.
 * The source images are at most 640px wide, so these mainly decide when the
 * browser can use the 300px version instead.
 */
function nr_image_sizes( $preset ) {
    $presets = array(
        'hero'  => '100vw',
        'card'  => '(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw',  // 3-column grids
        'half'  => '(min-width: 1024px) 42vw, 100vw',                           // image beside text
        'thumb' => '(min-width: 1024px) 20vw, 50vw',                            // 2-up collage in a side column
        'logo'  => '120px',
    );
    return isset( $presets[ $preset ] ) ? $presets[ $preset ] : $preset;
}

/**
 * <img> markup for an image key via wp_get_attachment_image().
 *
 * @param string $key  Key from scripts/import-images.php.
 * @param array  $args class, sizes (preset name or a sizes string), size, hero (bool), alt (override).
 * @return string HTML, or '' if the image has not been imported.
 */
function nr_image( $key, $args = array() ) {
    $id = nr_image_id( $key );
    if ( ! $id ) {
        return '';
    }
    $args = wp_parse_args( $args, array(
        'class' => '',
        'sizes' => 'half',
        'size'  => 'full',
        'hero'  => false,
    ) );

    $attr = array(
        'class'    => $args['class'],
        'sizes'    => nr_image_sizes( $args['sizes'] ),
        'decoding' => 'async',
    );
    if ( $args['hero'] ) {
        $attr['loading']       = false;   // never lazy-load the hero
        $attr['fetchpriority'] = 'high';
    } else {
        $attr['loading']       = 'lazy';
        $attr['fetchpriority'] = 'auto';
    }
    if ( isset( $args['alt'] ) ) {
        $attr['alt'] = $args['alt'];
    }
    return wp_get_attachment_image( $id, $args['size'], false, $attr );
}

/**
 * Official BAR (British Association of Removers) logo shipped with the theme:
 * assets/img/bar-logo.svg or .png. Returns '' if neither file exists.
 */
function nr_bar_logo_url() {
    $file = nr_bar_logo_file();
    return $file ? get_template_directory_uri() . '/assets/img/' . basename( $file ) : '';
}

/** Path of the BAR logo file, or '' if it is not in assets/img. */
function nr_bar_logo_file() {
    foreach ( array( 'svg', 'png' ) as $ext ) {
        $file = get_template_directory() . '/assets/img/bar-logo.' . $ext;
        if ( file_exists( $file ) ) {
            return $file;
        }
    }
    return '';
}

/**
 * width/height attributes for the BAR logo <img> at a given display height,
 * so the browser reserves its space (no layout shift). '' if unknown.
 */
function nr_bar_logo_dimensions( $height ) {
    $file = nr_bar_logo_file();
    $w = $h = 0;
    if ( $file && '.svg' === substr( $file, -4 ) ) {
        $svg = (string) file_get_contents( $file, false, null, 0, 4096 );
        if ( preg_match( '/viewBox="\s*[-\d.]+[\s,]+[-\d.]+[\s,]+([\d.]+)[\s,]+([\d.]+)/i', $svg, $m ) ) {
            $w = (float) $m[1];
            $h = (float) $m[2];
        }
    } elseif ( $file ) {
        $size = getimagesize( $file );
        if ( $size ) {
            list( $w, $h ) = $size;
        }
    }
    if ( $w <= 0 || $h <= 0 ) {
        return '';
    }
    return sprintf( ' width="%d" height="%d"', (int) round( $w * $height / $h ), (int) $height );
}

