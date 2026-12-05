<?php
/**
 * Price strip: "1-bed flat from £X · 3-bed house from £Y · Man and van from £Z/hr"
 * plus one line on what "fixed price" includes.
 *
 *   get_template_part( 'partials/price-strip' );
 *
 * Prices come from Settings > Business Settings > Prices. An item with no price
 * is left out; with no prices at all the strip is not shown.
 */

$nr_prices = array();
if ( '' !== nr_setting( 'price_1bed_from' ) ) {
    $nr_prices[] = '1-bed flat from £' . number_format_i18n( (int) nr_setting( 'price_1bed_from' ) );
}
if ( '' !== nr_setting( 'price_3bed_from' ) ) {
    $nr_prices[] = '3-bed house from £' . number_format_i18n( (int) nr_setting( 'price_3bed_from' ) );
}
if ( '' !== nr_setting( 'price_mv_hour_from' ) ) {
    $nr_prices[] = 'Man and van from £' . number_format_i18n( (int) nr_setting( 'price_mv_hour_from' ) ) . '/hr';
}
if ( ! $nr_prices ) {
    return;
}

$nr_note = nr_setting(
    'fixed_price_note',
    'Fixed price means one written price for your crew, van, furniture blankets and wrapping, loading and unloading, and goods-in-transit cover. No extra charges on the day.'
);
?>
<section class="nr-price-strip bg-slate-950 text-white" aria-label="<?php echo esc_attr( 'Guide prices' ); ?>">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 text-center font-sans space-y-2">
        <p class="text-sm sm:text-base font-black uppercase tracking-wide m-0">
            <?php echo esc_html( implode( ' · ', $nr_prices ) ); ?>
        </p>
        <p class="text-xs text-slate-400 font-semibold m-0 max-w-3xl mx-auto"><?php echo esc_html( $nr_note ); ?></p>
    </div>
</section>
