<?php
/**
 * Sticky mobile contact bar (screens under 768px): Call · WhatsApp · Get Quote.
 *
 * - Rendered in wp_footer, so it knows whether the page has a quote form
 *   (Get Quote scrolls to it, otherwise goes to the contact page's form).
 * - Not rendered on the thank-you page.
 * - Space is reserved with body padding (body class has-mobile-bar) from the
 *   first paint, so showing/hiding it never moves the page (no layout shift).
 * - assets/js/quote-form.js hides it while the form is in view or a cookie
 *   banner is open. Styles: style.css (.nr-mobile-bar).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function nr_show_mobile_bar() {
    if ( is_admin() || is_feed() || is_embed() ) {
        return false;
    }
    return ! ( function_exists( 'nr_is_thank_you_page' ) && nr_is_thank_you_page() );
}

/** Reserve the space (CSS applies it below 768px only). */
add_filter( 'body_class', function ( $classes ) {
    if ( nr_show_mobile_bar() ) {
        $classes[] = 'has-mobile-bar';
    }
    return $classes;
} );

add_action( 'wp_footer', function () {
    if ( nr_show_mobile_bar() ) {
        get_template_part( 'partials/mobile-bar' );
    }
}, 5 );
