<?php
/**
 * Editable headings and content for pages that do not use the Area Page or
 * Service Page templates (those have their own meta boxes), plus the
 * "Book this service" link on blog posts.
 *
 *   Pages (homepage, About, Services, Service Areas, FAQ, Contact, Blog):
 *     _nr_h1    H1 text. Empty = the template's built-in H1.
 *   Homepage only:
 *     _nr_faqs  FAQ rows (q, a). Empty = the built-in FAQs.
 *     The normal page editor content is shown as a section above the FAQs
 *     (e.g. the Manchester house removals copy).
 *   Posts:
 *     _nr_cta_page  Page the "Book this service" box links to.
 *
 * Read with nr_page_h1(), nr_home_faqs(), nr_post_cta_page().
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** H1 for a page: the saved override, or $default. */
function nr_page_h1( $default, $post_id = null ) {
    $post_id = $post_id ? $post_id : get_queried_object_id();
    $h1      = $post_id ? trim( (string) get_post_meta( $post_id, '_nr_h1', true ) ) : '';
    return '' !== $h1 ? $h1 : $default;
}

/** Homepage FAQs: saved rows, or $default. */
function nr_home_faqs( $default ) {
    $rows = get_post_meta( (int) get_option( 'page_on_front' ), '_nr_faqs', true );
    return is_array( $rows ) && $rows ? $rows : $default;
}

/** Page ID chosen for a post's "Book this service" box (0 if none). */
function nr_post_cta_page( $post_id = null ) {
    $page_id = absint( get_post_meta( $post_id ? $post_id : get_the_ID(), '_nr_cta_page', true ) );
    return $page_id && 'publish' === get_post_status( $page_id ) ? $page_id : 0;
}

/** Does this page get the generic box (i.e. not an Area or Service page)? */
function nr_page_fields_apply( $post ) {
    if ( 'page' !== $post->post_type ) {
        return false;
    }
    if ( function_exists( 'nr_is_area_page' ) && nr_is_area_page( $post->ID ) ) {
        return false;
    }
    if ( function_exists( 'nr_is_service_page' ) && nr_is_service_page( $post->ID ) ) {
        return false;
    }
    return true;
}

function nr_page_fields_add_meta_box( $post_type, $post ) {
    if ( 'page' === $post_type && nr_page_fields_apply( $post ) ) {
        add_meta_box( 'nr-page-fields', 'Page Heading (theme)', 'nr_page_fields_render', 'page', 'normal', 'high' );
    }
    if ( 'post' === $post_type ) {
        add_meta_box( 'nr-post-cta', 'Book this service (theme)', 'nr_post_cta_render', 'post', 'side', 'default' );
    }
}
add_action( 'add_meta_boxes', 'nr_page_fields_add_meta_box', 10, 2 );

function nr_page_fields_render( $post ) {
    wp_nonce_field( 'nr_page_fields_save', 'nr_page_fields_nonce' );
    $h1       = (string) get_post_meta( $post->ID, '_nr_h1', true );
    $is_front = (int) get_option( 'page_on_front' ) === (int) $post->ID;
    ?>
    <p><label><strong>H1</strong> (leave empty to keep the built-in heading)<br>
    <?php nr_area_input( 'nr_page[h1]', $h1, 'text', 'e.g. House Removals Manchester' ); ?></label></p>
    <?php if ( $is_front ) : ?>
        <p class="description">Homepage: text in the main editor above is shown as its own section above the FAQs (use it for the Manchester house removals content). Empty editor = no section.</p>
        <h4 style="margin:18px 0 6px">Homepage FAQs</h4>
        <p class="description">Leave empty to keep the built-in FAQs. These rows also feed the FAQPage schema.</p>
        <?php
        $faqs = get_post_meta( $post->ID, '_nr_faqs', true );
        nr_area_repeater( 'faqs', is_array( $faqs ) ? $faqs : array(), array(
            'q' => array( 'Question', 'text', '' ),
            'a' => array( 'Answer', 'textarea', '' ),
        ), 'Add FAQ', 'nr_page' );
        ?>
    <?php endif; ?>
    <?php
}

function nr_post_cta_render( $post ) {
    wp_nonce_field( 'nr_post_cta_save', 'nr_post_cta_nonce' );
    $current = absint( get_post_meta( $post->ID, '_nr_cta_page', true ) );
    echo '<p><label for="nr-cta-page">' . esc_html( 'Service or area page this post promotes:' ) . '</label></p>';
    wp_dropdown_pages( array(
        'name'              => 'nr_cta_page',
        'id'                => 'nr-cta-page',
        'selected'          => $current, // phpcs:ignore
        'show_option_none'  => '— None (generic quote box) —',
        'option_none_value' => '0',
        'post_status'       => 'publish',
    ) );
}

function nr_page_fields_save( $post_id, $post ) {
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
        return;
    }

    if ( 'page' === $post->post_type && isset( $_POST['nr_page_fields_nonce'] )
        && wp_verify_nonce( sanitize_key( $_POST['nr_page_fields_nonce'] ), 'nr_page_fields_save' )
        && current_user_can( 'edit_page', $post_id ) ) {
        $raw = isset( $_POST['nr_page'] ) && is_array( $_POST['nr_page'] ) ? $_POST['nr_page'] : array(); // phpcs:ignore -- sanitised below

        $h1 = isset( $raw['h1'] ) ? sanitize_text_field( wp_unslash( $raw['h1'] ) ) : '';
        if ( '' === $h1 ) {
            delete_post_meta( $post_id, '_nr_h1' );
        } else {
            update_post_meta( $post_id, '_nr_h1', $h1 );
        }

        if ( (int) get_option( 'page_on_front' ) === (int) $post_id ) {
            $faqs = nr_area_clean_rows( isset( $raw['faqs'] ) ? $raw['faqs'] : array(), array(
                'q' => 'sanitize_text_field',
                'a' => 'wp_kses_post',
            ) );
            if ( $faqs ) {
                update_post_meta( $post_id, '_nr_faqs', $faqs );
            } else {
                delete_post_meta( $post_id, '_nr_faqs' );
            }
        }
    }

    if ( 'post' === $post->post_type && isset( $_POST['nr_post_cta_nonce'] )
        && wp_verify_nonce( sanitize_key( $_POST['nr_post_cta_nonce'] ), 'nr_post_cta_save' )
        && current_user_can( 'edit_post', $post_id ) ) {
        $page_id = isset( $_POST['nr_cta_page'] ) ? absint( $_POST['nr_cta_page'] ) : 0;
        if ( $page_id && 'page' === get_post_type( $page_id ) ) {
            update_post_meta( $post_id, '_nr_cta_page', $page_id );
        } else {
            delete_post_meta( $post_id, '_nr_cta_page' );
        }
    }
}
add_action( 'save_post', 'nr_page_fields_save', 10, 2 );
