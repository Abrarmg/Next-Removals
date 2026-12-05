<?php
/**
 * Service pages: the "Service Page" template (templates/service-page.php) and
 * its native meta box. Service pages stay ordinary WordPress Pages, so their
 * URLs never change. Longer copy lives in the normal page editor (the_content);
 * the structured parts live in one post meta array, `_nr_service`.
 *
 * Uses the shared helpers in inc/area-pages.php (repeater, row sanitising).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const NR_SERVICE_TEMPLATE = 'templates/service-page.php';
const NR_SERVICE_META     = '_nr_service';

function nr_is_service_page( $post_id = null ) {
    $post_id = $post_id ? $post_id : get_queried_object_id();
    return $post_id && NR_SERVICE_TEMPLATE === get_page_template_slug( $post_id );
}

/** All service fields for a page, every key present. */
function nr_service_data( $post_id = null ) {
    $post_id = $post_id ? $post_id : get_the_ID();
    $data    = get_post_meta( $post_id, NR_SERVICE_META, true );
    return array_merge(
        array(
            'h1'               => '',
            'intro'            => '',
            'whats_included'   => array(),
            'price_rows'       => array(),
            'how_it_works'     => array(),
            'faqs'             => array(),
            'related_services' => array(),
            'featured_areas'   => array(),
            'testimonials'     => array(),
        ),
        is_array( $data ) ? $data : array()
    );
}

function nr_service( $key, $post_id = null ) {
    $data = nr_service_data( $post_id );
    return isset( $data[ $key ] ) ? $data[ $key ] : '';
}

/** Service name without the location, e.g. "House Removals Manchester" -> "House Removals". */
function nr_service_name( $post_id = null ) {
    $h1 = nr_service( 'h1', $post_id );
    $h1 = '' !== $h1 ? $h1 : get_the_title( $post_id );
    return trim( preg_replace( '/\s+Manchester$/i', '', $h1 ) );
}

/** Published page IDs from a posted list, optionally limited to one template. */
function nr_clean_page_ids( $ids, $template = '' ) {
    $ids = is_array( $ids ) ? array_map( 'absint', $ids ) : array();
    return array_values( array_filter( array_unique( $ids ), function ( $id ) use ( $template ) {
        return $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id )
            && ( '' === $template || $template === get_page_template_slug( $id ) );
    } ) );
}

function nr_service_sanitize( $raw ) {
    $raw = is_array( $raw ) ? $raw : array();
    $get = function ( $key ) use ( $raw ) {
        return isset( $raw[ $key ] ) ? wp_unslash( $raw[ $key ] ) : '';
    };
    $rows = function ( $key ) use ( $raw ) {
        return isset( $raw[ $key ] ) ? $raw[ $key ] : array();
    };
    $included = nr_area_clean_rows( $rows( 'whats_included' ), array( 'item' => 'sanitize_text_field' ) );

    return array(
        'h1'               => sanitize_text_field( $get( 'h1' ) ),
        'intro'            => wp_kses_post( $get( 'intro' ) ),
        'whats_included'   => array_column( $included, 'item' ),
        'price_rows'       => nr_area_clean_rows( $rows( 'price_rows' ), array(
            'size' => 'sanitize_text_field',
            'from' => 'nr_area_clean_price',
            'to'   => 'nr_area_clean_price',
        ) ),
        'how_it_works'     => nr_area_clean_rows( $rows( 'how_it_works' ), array(
            'title' => 'sanitize_text_field',
            'text'  => 'sanitize_textarea_field',
        ) ),
        'faqs'             => nr_area_clean_rows( $rows( 'faqs' ), array(
            'q' => 'sanitize_text_field',
            'a' => 'sanitize_textarea_field',
        ) ),
        'related_services' => nr_clean_page_ids( $rows( 'related_services' ), NR_SERVICE_TEMPLATE ),
        'featured_areas'   => nr_clean_page_ids( $rows( 'featured_areas' ), defined( 'NR_AREA_TEMPLATE' ) ? NR_AREA_TEMPLATE : '' ),
        'testimonials'     => nr_area_clean_rows( $rows( 'testimonials' ), array(
            'name'   => 'sanitize_text_field',
            'area'   => 'sanitize_text_field',
            'text'   => 'sanitize_textarea_field',
            'source' => 'sanitize_text_field',
        ) ),
    );
}

/* -------------------------------------------------------------------------
 * Meta box
 * ---------------------------------------------------------------------- */

function nr_service_add_meta_box( $post_type, $post ) {
    if ( 'page' !== $post_type || ! nr_is_service_page( $post->ID ) ) {
        return;
    }
    add_meta_box( 'nr-service-fields', 'Service Page Content', 'nr_service_render_meta_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'nr_service_add_meta_box', 10, 2 );

/** Checkbox list of pages using $template. */
function nr_service_page_picker( $name, $selected, $template, $exclude ) {
    $pages = get_pages( array(
        'sort_column' => 'post_title',
        'post_status' => 'publish',
        'exclude'     => array( $exclude ),
        'meta_key'    => '_wp_page_template',
        'meta_value'  => $template,
    ) );
    if ( ! $pages ) {
        echo '<p class="description">' . esc_html( 'No pages use this template yet.' ) . '</p>';
        return;
    }
    echo '<div class="nr-pages">';
    foreach ( $pages as $page ) {
        printf(
            '<label><input type="checkbox" name="%1$s[]" value="%2$d" %3$s> %4$s <code>/%5$s/</code></label>',
            esc_attr( $name ),
            (int) $page->ID,
            checked( in_array( (int) $page->ID, $selected, true ), true, false ),
            esc_html( get_the_title( $page ) ),
            esc_html( $page->post_name )
        );
    }
    echo '</div>';
}

function nr_service_render_meta_box( $post ) {
    $d = nr_service_data( $post->ID );
    wp_nonce_field( 'nr_service_save', 'nr_service_nonce' );
    ?>
    <style>
        #nr-service-fields h4 { margin: 22px 0 6px; padding-top: 14px; border-top: 1px solid #dcdcde; }
        #nr-service-fields h4:first-of-type { border-top: 0; padding-top: 0; margin-top: 6px; }
        #nr-service-fields .nr-repeater td { vertical-align: top; }
        #nr-service-fields .nr-repeater-remove { color: #b32d2e; font-size: 20px; text-decoration: none; }
        #nr-service-fields .nr-pages { max-height: 180px; overflow: auto; border: 1px solid #dcdcde; padding: 8px; background: #fff; }
        #nr-service-fields .nr-pages label { display: block; margin: 2px 0; }
    </style>
    <p class="description">Any section left empty is hidden. Longer copy goes in the main page editor above; it appears under "What's included".</p>

    <h4>H1</h4>
    <?php nr_area_input( 'nr_service[h1]', $d['h1'], 'text', 'e.g. House Removals Manchester' ); ?>

    <h4>Intro</h4>
    <?php
    wp_editor( $d['intro'], 'nr_service_intro', array(
        'textarea_name' => 'nr_service[intro]',
        'textarea_rows' => 8,
        'media_buttons' => false,
    ) );
    ?>

    <h4>What's included</h4>
    <?php nr_area_repeater( 'whats_included', array_map( function ( $i ) { return array( 'item' => $i ); }, $d['whats_included'] ), array(
        'item' => array( 'Item (optional "Title: description")', 'text', 'e.g. Furniture blankets for all large items' ),
    ), 'Add item', 'nr_service' ); ?>

    <h4>Price guide</h4>
    <?php nr_area_repeater( 'price_rows', $d['price_rows'], array(
        'size' => array( 'Property size / option', 'text', 'e.g. 2-bedroom house' ),
        'from' => array( 'From (£)', 'number', '400' ),
        'to'   => array( 'To (£, optional)', 'number', '700' ),
    ), 'Add price row', 'nr_service' ); ?>

    <h4>How it works</h4>
    <?php nr_area_repeater( 'how_it_works', $d['how_it_works'], array(
        'title' => array( 'Step', 'text', 'e.g. Get your quote' ),
        'text'  => array( 'Description', 'textarea', '' ),
    ), 'Add step', 'nr_service' ); ?>

    <h4>FAQs</h4>
    <?php nr_area_repeater( 'faqs', $d['faqs'], array(
        'q' => array( 'Question', 'text', '' ),
        'a' => array( 'Answer', 'textarea', '' ),
    ), 'Add FAQ', 'nr_service' ); ?>

    <h4>Testimonials</h4>
    <?php nr_area_repeater( 'testimonials', $d['testimonials'], array(
        'name'   => array( 'Name', 'text', '' ),
        'area'   => array( 'Area', 'text', 'e.g. Didsbury' ),
        'text'   => array( 'Testimonial', 'textarea', '' ),
        'source' => array( 'Source', 'text', 'e.g. Google' ),
    ), 'Add testimonial', 'nr_service' ); ?>

    <h4>Related services</h4>
    <?php nr_service_page_picker( 'nr_service[related_services]', $d['related_services'], NR_SERVICE_TEMPLATE, $post->ID ); ?>

    <h4>Featured areas</h4>
    <?php nr_service_page_picker( 'nr_service[featured_areas]', $d['featured_areas'], NR_AREA_TEMPLATE, $post->ID ); ?>
    <p class="description">The page's featured image is used as this service's hero image.</p>
    <?php
}

function nr_service_save( $post_id, $post ) {
    if ( ! isset( $_POST['nr_service_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nr_service_nonce'] ) ), 'nr_service_save' ) ) {
        return;
    }
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
        return;
    }
    if ( 'page' !== $post->post_type || ! current_user_can( 'edit_page', $post_id ) ) {
        return;
    }
    $raw = isset( $_POST['nr_service'] ) && is_array( $_POST['nr_service'] ) ? $_POST['nr_service'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised in nr_service_sanitize().
    update_post_meta( $post_id, NR_SERVICE_META, wp_slash( nr_service_sanitize( $raw ) ) );
}
add_action( 'save_post', 'nr_service_save', 10, 2 );

/* -------------------------------------------------------------------------
 * Menu helpers (header): built from the templates, so new pages appear
 * automatically.
 * ---------------------------------------------------------------------- */

/** Published pages using $template, ordered by menu order then title. */
function nr_pages_with_template( $template ) {
    return get_pages( array(
        'sort_column' => 'menu_order,post_title',
        'post_status' => 'publish',
        'meta_key'    => '_wp_page_template',
        'meta_value'  => $template,
    ) );
}

/** Menu label for a service page: its H1 without "Manchester". */
function nr_menu_service_label( $page ) {
    return nr_service_name( $page->ID );
}

/** Menu label for an area page: the area name. */
function nr_menu_area_label( $page ) {
    $name = function_exists( 'nr_area' ) ? nr_area( 'area_name', $page->ID ) : '';
    return '' !== $name ? $name : get_the_title( $page );
}
