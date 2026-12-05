<?php
/**
 * GA4 (gtag.js), loaded only when Settings > Business Settings > GA4
 * measurement ID is filled in. If you use Google Tag Manager instead, leave
 * that field empty: quote-form.js always pushes its events (form_start,
 * generate_lead) to window.dataLayer for GTM to pick up.
 *
 * DebugView: add ?ga_debug=1 to any URL; debug mode stays on for that browser
 * session (add ?ga_debug=0 to turn it off).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function nr_analytics_head() {
    $id = nr_setting( 'ga4_id' );
    if ( '' === $id || is_admin() || is_preview() ) {
        return;
    }
    ?>
    <script async src="<?php echo esc_url( 'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $id ) ); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        window.nrGa4Direct = true; // quote-form.js also sends its events via gtag()
        (function () {
            var q = new URLSearchParams(location.search).get('ga_debug');
            try {
                if (q === '1') { sessionStorage.setItem('nr_ga_debug', '1'); }
                if (q === '0') { sessionStorage.removeItem('nr_ga_debug'); }
            } catch (e) {}
            var debug = false;
            try { debug = sessionStorage.getItem('nr_ga_debug') === '1'; } catch (e) {}
            gtag('js', new Date());
            gtag('config', <?php echo wp_json_encode( $id ); ?>, debug ? { debug_mode: true } : {});
        })();
    </script>
    <?php
}
add_action( 'wp_head', 'nr_analytics_head', 1 );
