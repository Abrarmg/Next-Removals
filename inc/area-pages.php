<?php
/**
 * Area pages: the "Area Page" template (templates/area-page.php) plus a native
 * meta box (no ACF) for its content. Area pages stay ordinary WordPress Pages,
 * so their URLs (e.g. /house-removals-stockport/) never change.
 *
 * All fields are stored together in one post meta array, `_nr_area`.
 * Read them with nr_area( 'field' ).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const NR_AREA_TEMPLATE = 'templates/area-page.php';
const NR_AREA_META     = '_nr_area';

/** Is this page (default: current) using the Area Page template? */
function nr_is_area_page( $post_id = null ) {
    $post_id = $post_id ? $post_id : get_queried_object_id();
    return $post_id && NR_AREA_TEMPLATE === get_page_template_slug( $post_id );
}

/** All saved area fields for a page, with every key present. */
function nr_area_data( $post_id = null ) {
    $post_id  = $post_id ? $post_id : get_the_ID();
    $data     = get_post_meta( $post_id, NR_AREA_META, true );
    $data     = is_array( $data ) ? $data : array();
    $defaults = array(
        'area_name'         => '',
        'h1'                => '',
        'intro'             => '',
        'neighbourhoods'    => array(),
        'housing_notes'     => '',
        'parking_info'      => '',
        'council_url'       => '',
        'price_rows'        => array(),
        'case_study'        => array( 'title' => '', 'text' => '', 'image_ids' => array() ),
        'area_reviews'      => array(),
        'faqs'              => array(),
        'nearby_area_pages' => array(),
        'map_embed'         => '',
    );
    $data               = array_merge( $defaults, $data );
    $data['case_study'] = array_merge( $defaults['case_study'], is_array( $data['case_study'] ) ? $data['case_study'] : array() );
    return $data;
}

/** One area field for a page. */
function nr_area( $key, $post_id = null ) {
    $data = nr_area_data( $post_id );
    return isset( $data[ $key ] ) ? $data[ $key ] : '';
}

/* -------------------------------------------------------------------------
 * Sanitising
 * ---------------------------------------------------------------------- */

/** Keep only rows where at least one of $keys is non-empty; sanitise each key with its callback. */
function nr_area_clean_rows( $rows, $schema ) {
    $clean = array();
    if ( ! is_array( $rows ) ) {
        return $clean;
    }
    foreach ( $rows as $row ) {
        if ( ! is_array( $row ) ) {
            continue;
        }
        $out = array();
        foreach ( $schema as $key => $callback ) {
            $out[ $key ] = call_user_func( $callback, isset( $row[ $key ] ) ? wp_unslash( $row[ $key ] ) : '' );
        }
        if ( implode( '', array_map( 'strval', $out ) ) !== '' ) {
            $clean[] = $out;
        }
    }
    return $clean;
}

/** Whole pounds from input like "£1,250" -> 1250; '' if empty. */
function nr_area_clean_price( $value ) {
    $digits = preg_replace( '/[^\d]/', '', (string) $value );
    return '' === $digits ? '' : absint( $digits );
}

/**
 * Google Maps embed: accepts the full <iframe> code or just its URL, stores
 * only the src URL, and only if it is a Google Maps embed URL.
 */
function nr_area_clean_map( $value ) {
    $value = trim( (string) $value );
    if ( preg_match( '/src=["\']([^"\']+)["\']/i', $value, $m ) ) {
        $value = html_entity_decode( $m[1] );
    }
    $url = esc_url_raw( $value, array( 'https' ) );
    if ( preg_match( '#^https://(www\.)?google\.[a-z.]+/maps/embed\?#i', $url ) ) {
        return $url;
    }
    return '';
}

/** Sanitise everything posted from the meta box. */
function nr_area_sanitize( $raw ) {
    $raw = is_array( $raw ) ? $raw : array();
    $get = function ( $key ) use ( $raw ) {
        return isset( $raw[ $key ] ) ? wp_unslash( $raw[ $key ] ) : '';
    };

    $case = isset( $raw['case_study'] ) && is_array( $raw['case_study'] ) ? wp_unslash( $raw['case_study'] ) : array();
    $ids  = array_filter( array_map( 'absint', preg_split( '/[\s,]+/', isset( $case['image_ids'] ) ? (string) $case['image_ids'] : '' ) ) );
    $ids  = array_values( array_filter( $ids, 'wp_attachment_is_image' ) );

    $nearby = isset( $raw['nearby_area_pages'] ) && is_array( $raw['nearby_area_pages'] ) ? array_map( 'absint', $raw['nearby_area_pages'] ) : array();
    $nearby = array_values( array_filter( array_unique( $nearby ), function ( $id ) {
        return $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id );
    } ) );

    return array(
        'area_name'         => sanitize_text_field( $get( 'area_name' ) ),
        'h1'                => sanitize_text_field( $get( 'h1' ) ),
        'intro'             => wp_kses_post( $get( 'intro' ) ),
        'neighbourhoods'    => nr_area_clean_rows( isset( $raw['neighbourhoods'] ) ? $raw['neighbourhoods'] : array(), array(
            'name'     => 'sanitize_text_field',
            'postcode' => function ( $v ) { return strtoupper( sanitize_text_field( $v ) ); },
        ) ),
        'housing_notes'     => sanitize_textarea_field( $get( 'housing_notes' ) ),
        'parking_info'      => sanitize_textarea_field( $get( 'parking_info' ) ),
        'council_url'       => esc_url_raw( $get( 'council_url' ), array( 'http', 'https' ) ),
        'price_rows'        => nr_area_clean_rows( isset( $raw['price_rows'] ) ? $raw['price_rows'] : array(), array(
            'size' => 'sanitize_text_field',
            'from' => 'nr_area_clean_price',
            'to'   => 'nr_area_clean_price',
        ) ),
        'case_study'        => array(
            'title'     => sanitize_text_field( isset( $case['title'] ) ? $case['title'] : '' ),
            'text'      => sanitize_textarea_field( isset( $case['text'] ) ? $case['text'] : '' ),
            'image_ids' => $ids,
        ),
        'area_reviews'      => nr_area_clean_rows( isset( $raw['area_reviews'] ) ? $raw['area_reviews'] : array(), array(
            'name'   => 'sanitize_text_field',
            'area'   => 'sanitize_text_field',
            'text'   => 'sanitize_textarea_field',
            'source' => 'sanitize_text_field',
        ) ),
        'faqs'              => nr_area_clean_rows( isset( $raw['faqs'] ) ? $raw['faqs'] : array(), array(
            'q' => 'sanitize_text_field',
            'a' => 'sanitize_textarea_field',
        ) ),
        'nearby_area_pages' => $nearby,
        'map_embed'         => nr_area_clean_map( $get( 'map_embed' ) ),
    );
}

/* -------------------------------------------------------------------------
 * Meta box
 * ---------------------------------------------------------------------- */

function nr_area_add_meta_box( $post_type, $post ) {
    if ( 'page' !== $post_type || ! nr_is_area_page( $post->ID ) ) {
        return;
    }
    add_meta_box( 'nr-area-fields', 'Area Page Content', 'nr_area_render_meta_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'nr_area_add_meta_box', 10, 2 );

/** Show a hint on pages that are not yet using the Area Page template. */
function nr_area_template_hint( $post ) {
    if ( 'page' === $post->post_type && ! nr_is_area_page( $post->ID ) ) {
        echo '<p class="description" style="margin:8px 0 0">' . esc_html( 'To edit area content, choose the "Area Page" template and click Update.' ) . '</p>';
    }
}
add_action( 'page_attributes_misc_attributes', 'nr_area_template_hint' );

/** Field row helpers (all output escaped). */
function nr_area_input( $name, $value, $type = 'text', $placeholder = '' ) {
    printf(
        '<input type="%1$s" name="%2$s" value="%3$s" placeholder="%4$s" class="widefat">',
        esc_attr( $type ),
        esc_attr( $name ),
        esc_attr( $value ),
        esc_attr( $placeholder )
    );
}
function nr_area_textarea( $name, $value, $rows = 3, $placeholder = '' ) {
    printf(
        '<textarea name="%1$s" rows="%2$d" placeholder="%3$s" class="widefat">%4$s</textarea>',
        esc_attr( $name ),
        (int) $rows,
        esc_attr( $placeholder ),
        esc_textarea( $value )
    );
}

/**
 * A repeater table. $columns: key => array( label, type: text|textarea|number, placeholder ).
 * Rows are posted as {$prefix}[ $field ][ index ][ key ] (prefix nr_area or nr_service).
 */
function nr_area_repeater( $field, $rows, $columns, $add_label, $prefix = 'nr_area' ) {
    $render_row = function ( $index, $row ) use ( $field, $columns, $prefix ) {
        echo '<tr class="nr-repeater-row">';
        foreach ( $columns as $key => $col ) {
            $name  = sprintf( '%s[%s][%s][%s]', $prefix, $field, $index, $key );
            $value = isset( $row[ $key ] ) ? $row[ $key ] : '';
            echo '<td>';
            if ( 'textarea' === $col[1] ) {
                nr_area_textarea( $name, $value, 2, $col[2] );
            } else {
                nr_area_input( $name, $value, $col[1], $col[2] );
            }
            echo '</td>';
        }
        echo '<td class="nr-repeater-actions"><button type="button" class="button-link nr-repeater-remove" aria-label="' . esc_attr( 'Remove row' ) . '">&times;</button></td>';
        echo '</tr>';
    };

    echo '<table class="widefat striped nr-repeater" data-field="' . esc_attr( $field ) . '"><thead><tr>';
    foreach ( $columns as $col ) {
        echo '<th>' . esc_html( $col[0] ) . '</th>';
    }
    echo '<th style="width:30px"></th></tr></thead><tbody>';
    foreach ( array_values( (array) $rows ) as $i => $row ) {
        $render_row( $i, $row );
    }
    echo '</tbody></table>';

    // Blank row template; JS replaces __i__ with a unique index.
    echo '<template class="nr-repeater-template" data-field="' . esc_attr( $field ) . '">';
    $render_row( '__i__', array() );
    echo '</template>';
    echo '<p><button type="button" class="button nr-repeater-add" data-field="' . esc_attr( $field ) . '">' . esc_html( $add_label ) . '</button></p>';
}

function nr_area_render_meta_box( $post ) {
    $d = nr_area_data( $post->ID );
    wp_nonce_field( 'nr_area_save', 'nr_area_nonce' );
    ?>
    <style>
        #nr-area-fields h4 { margin: 22px 0 6px; padding-top: 14px; border-top: 1px solid #dcdcde; }
        #nr-area-fields h4:first-child { border-top: 0; padding-top: 0; margin-top: 6px; }
        #nr-area-fields .nr-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        #nr-area-fields .nr-repeater td { vertical-align: top; }
        #nr-area-fields .nr-repeater-remove { color: #b32d2e; font-size: 20px; text-decoration: none; }
        #nr-area-fields .nr-pages { max-height: 180px; overflow: auto; border: 1px solid #dcdcde; padding: 8px; background: #fff; }
        #nr-area-fields .nr-pages label { display: block; margin: 2px 0; }
        #nr-area-fields .nr-case-thumbs img { width: 64px; height: 64px; object-fit: cover; margin: 4px 4px 0 0; }
    </style>
    <p class="description">Any section left empty is hidden on the page.</p>

    <h4>Basics</h4>
    <div class="nr-grid">
        <p><label><strong>Area name</strong><br><?php nr_area_input( 'nr_area[area_name]', $d['area_name'], 'text', 'e.g. Stockport' ); ?></label></p>
        <p><label><strong>H1</strong><br><?php nr_area_input( 'nr_area[h1]', $d['h1'], 'text', 'e.g. House Removals Stockport' ); ?></label></p>
    </div>

    <h4>Intro</h4>
    <?php
    wp_editor( $d['intro'], 'nr_area_intro', array(
        'textarea_name' => 'nr_area[intro]',
        'textarea_rows' => 10,
        'media_buttons' => false,
        'teeny'         => false,
    ) );
    ?>

    <h4>Neighbourhoods</h4>
    <?php nr_area_repeater( 'neighbourhoods', $d['neighbourhoods'], array(
        'name'     => array( 'Neighbourhood', 'text', 'e.g. Heaton Moor' ),
        'postcode' => array( 'Postcode district', 'text', 'e.g. SK4' ),
    ), 'Add neighbourhood' ); ?>

    <h4>Local knowledge</h4>
    <p><label><strong>Housing notes</strong> (property types, access, what to expect)<br><?php nr_area_textarea( 'nr_area[housing_notes]', $d['housing_notes'], 5 ); ?></label></p>
    <div class="nr-grid">
        <p><label><strong>Parking info</strong><br><?php nr_area_textarea( 'nr_area[parking_info]', $d['parking_info'], 3 ); ?></label></p>
        <p><label><strong>Council parking URL</strong><br><?php nr_area_input( 'nr_area[council_url]', $d['council_url'], 'url', 'https://www.stockport.gov.uk/...' ); ?></label></p>
    </div>

    <h4>Price guide</h4>
    <?php nr_area_repeater( 'price_rows', $d['price_rows'], array(
        'size' => array( 'Property size', 'text', 'e.g. 1-bedroom flat' ),
        'from' => array( 'From (£)', 'number', '200' ),
        'to'   => array( 'To (£)', 'number', '350' ),
    ), 'Add price row' ); ?>

    <h4>Local case study</h4>
    <p><label><strong>Title</strong><br><?php nr_area_input( 'nr_area[case_study][title]', $d['case_study']['title'] ); ?></label></p>
    <p><label><strong>Text</strong><br><?php nr_area_textarea( 'nr_area[case_study][text]', $d['case_study']['text'], 5 ); ?></label></p>
    <p>
        <label><strong>Image IDs</strong> (comma-separated)<br>
        <?php nr_area_input( 'nr_area[case_study][image_ids]', implode( ',', $d['case_study']['image_ids'] ), 'text', 'e.g. 25,26' ); ?></label>
        <button type="button" class="button nr-pick-images" style="margin-top:6px">Choose images</button>
    </p>
    <div class="nr-case-thumbs"><?php
    foreach ( $d['case_study']['image_ids'] as $nr_img_id ) {
        echo wp_get_attachment_image( $nr_img_id, 'thumbnail' );
    }
    ?></div>

    <h4>Reviews from this area</h4>
    <?php nr_area_repeater( 'area_reviews', $d['area_reviews'], array(
        'name'   => array( 'Name', 'text', 'e.g. Sarah T.' ),
        'area'   => array( 'Area', 'text', 'e.g. Bramhall' ),
        'text'   => array( 'Review', 'textarea', '' ),
        'source' => array( 'Source', 'text', 'e.g. Google' ),
    ), 'Add review' ); ?>

    <h4>FAQs</h4>
    <?php nr_area_repeater( 'faqs', $d['faqs'], array(
        'q' => array( 'Question', 'text', '' ),
        'a' => array( 'Answer', 'textarea', '' ),
    ), 'Add FAQ' ); ?>

    <h4>Nearby area pages</h4>
    <div class="nr-pages">
        <?php
        $nr_pages = get_pages( array( 'sort_column' => 'post_title', 'post_status' => 'publish', 'exclude' => array( $post->ID ) ) );
        foreach ( $nr_pages as $nr_page ) {
            printf(
                '<label><input type="checkbox" name="nr_area[nearby_area_pages][]" value="%1$d" %2$s> %3$s <code>/%4$s/</code></label>',
                (int) $nr_page->ID,
                checked( in_array( (int) $nr_page->ID, $d['nearby_area_pages'], true ), true, false ),
                esc_html( nr_is_area_page( $nr_page->ID ) && nr_area( 'area_name', $nr_page->ID ) ? nr_area( 'area_name', $nr_page->ID ) . ' (area page)' : get_the_title( $nr_page ) ),
                esc_html( $nr_page->post_name )
            );
        }
        ?>
    </div>

    <h4>Map</h4>
    <p><label><strong>Google Maps embed</strong> (paste the &lt;iframe&gt; code from Google Maps &rarr; Share &rarr; Embed a map, or just its URL)<br>
    <?php nr_area_textarea( 'nr_area[map_embed]', $d['map_embed'], 2 ); ?></label></p>
    <?php
}

/** Repeater add/remove and the case-study media picker. */
function nr_area_admin_assets( $hook ) {
    // Shared by the Area Page and Service Page meta boxes.
    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'page' !== get_post_type() ) {
        return;
    }
    wp_enqueue_media();
    $js = <<<'JS'
(function () {
    document.addEventListener('click', function (e) {
        var add = e.target.closest('.nr-repeater-add');
        if (add) {
            var field = add.getAttribute('data-field');
            var tpl = document.querySelector('template.nr-repeater-template[data-field="' + field + '"]');
            var body = document.querySelector('table.nr-repeater[data-field="' + field + '"] tbody');
            var html = tpl.innerHTML.replace(/__i__/g, 'n' + Date.now());
            body.insertAdjacentHTML('beforeend', html);
            return;
        }
        var rm = e.target.closest('.nr-repeater-remove');
        if (rm) { rm.closest('tr').remove(); return; }
        var pick = e.target.closest('.nr-pick-images');
        if (pick && window.wp && wp.media) {
            var input = document.querySelector('input[name="nr_area[case_study][image_ids]"]');
            var frame = wp.media({ title: 'Case study images', multiple: true, library: { type: 'image' } });
            frame.on('select', function () {
                input.value = frame.state().get('selection').map(function (a) { return a.id; }).join(',');
            });
            frame.open();
        }
    });
})();
JS;
    wp_add_inline_script( 'media-editor', $js );
}
add_action( 'admin_enqueue_scripts', 'nr_area_admin_assets' );

function nr_area_save( $post_id, $post ) {
    if ( ! isset( $_POST['nr_area_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nr_area_nonce'] ) ), 'nr_area_save' ) ) {
        return;
    }
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
        return;
    }
    if ( 'page' !== $post->post_type || ! current_user_can( 'edit_page', $post_id ) ) {
        return;
    }
    // Sanitised field by field in nr_area_sanitize().
    $raw = isset( $_POST['nr_area'] ) && is_array( $_POST['nr_area'] ) ? $_POST['nr_area'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    // update_post_meta() unslashes its value, so re-slash the clean data.
    update_post_meta( $post_id, NR_AREA_META, wp_slash( nr_area_sanitize( $raw ) ) );
}
add_action( 'save_post', 'nr_area_save', 10, 2 );
