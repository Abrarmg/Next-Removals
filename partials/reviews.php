<?php
/**
 * Reviews section.
 *
 *   get_template_part( 'partials/reviews', null, array(
 *       'heading'  => 'What Our Manchester Customers Say',
 *       'intro'    => '...',
 *       'fallback' => array( array( 'name' => '', 'area' => '', 'text' => '', 'source' => '' ), ... ),
 *       'id'       => 'reviews',
 *   ) );
 *
 * Shows the review widget from Settings > Business Settings > Reviews widget
 * (a plugin shortcode or embed code). Only when no widget is set does it show
 * the typed testimonials passed as 'fallback'. No "Verified" badges or fake dates.
 * With neither, the section is not shown.
 */

$nr_args = wp_parse_args( isset( $args ) && is_array( $args ) ? $args : array(), array(
    'heading'  => 'What Our Customers Say',
    'intro'    => '',
    'fallback' => array(),
    'id'       => 'reviews',
) );

$nr_widget = nr_setting( 'reviews_widget' );
$nr_items  = array_filter( (array) $nr_args['fallback'], function ( $r ) {
    return ! empty( $r['text'] ) && ! empty( $r['name'] );
} );
if ( '' === $nr_widget && ! $nr_items ) {
    return;
}

$nr_google = nr_setting( 'google_review_url' );
?>
<section class="py-24 md:py-32 bg-zinc-50 border-y border-zinc-200 scroll-mt-32 overflow-hidden" id="<?php echo esc_attr( $nr_args['id'] ); ?>">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center space-y-4 mb-12">
            <p class="text-[10px] font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 px-3 py-1.5 rounded-full inline-block">Customer reviews</p>
            <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-[1.15] uppercase"><?php echo esc_html( $nr_args['heading'] ); ?></h2>
            <?php if ( '' !== $nr_args['intro'] ) : ?>
                <p class="text-xs sm:text-sm text-slate-500 font-semibold leading-relaxed max-w-md mx-auto"><?php echo esc_html( $nr_args['intro'] ); ?></p>
            <?php endif; ?>
        </div>

        <?php if ( '' !== $nr_widget ) : ?>
            <div class="nr-reviews-widget">
                <?php
                // A plugin shortcode is run; anything else is the embed code an admin pasted
                // in Business Settings (saved raw only for users with unfiltered_html).
                if ( preg_match( '/^\[[a-z0-9_-]+[^\]]*\]$/i', $nr_widget ) ) {
                    echo do_shortcode( $nr_widget ); // phpcs:ignore WordPress.Security.EscapeOutput -- plugin output
                } else {
                    echo $nr_widget; // phpcs:ignore WordPress.Security.EscapeOutput -- trusted admin embed code
                }
                ?>
            </div>
        <?php else : ?>
            <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
                <?php foreach ( $nr_items as $nr_r ) : ?>
                    <figure class="m-0 flex flex-col justify-between rounded-2xl border border-zinc-200 bg-white p-6 shadow-xs">
                        <blockquote class="m-0 text-xs sm:text-[13px] text-slate-700 leading-relaxed font-semibold italic">&ldquo;<?php echo esc_html( $nr_r['text'] ); ?>&rdquo;</blockquote>
                        <figcaption class="mt-4 pt-4 border-t border-zinc-100">
                            <span class="text-sm font-black text-slate-900 uppercase block"><?php echo esc_html( $nr_r['name'] ); ?></span>
                            <?php if ( ! empty( $nr_r['area'] ) ) : ?>
                                <span class="text-[10px] text-slate-400 font-bold block"><?php echo esc_html( $nr_r['area'] ); ?></span>
                            <?php endif; ?>
                            <?php if ( ! empty( $nr_r['source'] ) ) : ?>
                                <span class="text-[10px] text-slate-400 font-bold block">via <?php echo esc_html( $nr_r['source'] ); ?></span>
                            <?php endif; ?>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ( '' !== $nr_google ) : ?>
            <p class="mt-10 text-center">
                <a href="<?php echo esc_url( $nr_google ); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-zinc-300 bg-white px-6 py-3 text-xs font-black uppercase tracking-widest text-slate-950 hover:border-[#E53935] hover:text-[#E53935] transition-colors">
                    Read all our reviews on Google <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </p>
        <?php endif; ?>
    </div>
</section>
