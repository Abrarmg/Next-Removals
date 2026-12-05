<?php
/**
 * Sticky mobile contact bar. Output from inc/mobile-bar.php (wp_footer), so by
 * now we know whether this page rendered the quote form.
 */

$nr_quote_href = ! empty( $GLOBALS['nr_quote_form_rendered'] ) ? '#get-quote' : home_url( '/contact/#get-quote' );
?>
<nav class="nr-mobile-bar" aria-label="<?php echo esc_attr( 'Quick contact' ); ?>">
    <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="nr-mobile-bar__btn">
        <i data-lucide="phone" class="h-5 w-5" aria-hidden="true"></i>
        <span>Call</span>
    </a>
    <a href="<?php echo esc_url( nr_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="nr-mobile-bar__btn">
        <i data-lucide="message-circle" class="h-5 w-5" aria-hidden="true"></i>
        <span>WhatsApp</span>
    </a>
    <a href="<?php echo esc_url( $nr_quote_href ); ?>" class="nr-mobile-bar__btn nr-mobile-bar__btn--quote quote-trigger-btn">
        <i data-lucide="calculator" class="h-5 w-5" aria-hidden="true"></i>
        <span>Get Quote</span>
    </a>
</nav>
