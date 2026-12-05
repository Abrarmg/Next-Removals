<?php
/**
 * Trust strip. Everything comes from Settings > Business Settings, so it only
 * says what is true; an item whose setting is empty is not shown.
 *
 *   get_template_part( 'partials/trust-strip' );                                  // light, full width
 *   get_template_part( 'partials/trust-strip', null, array( 'variant' => 'dark' ) ); // on dark backgrounds
 *
 * Items: Google rating + review count (linked to the Google reviews URL),
 * "No booking deposit", goods-in-transit cover, public liability cover,
 * BAR logo (only if BAR member is ticked).
 */

$nr_dark = isset( $args['variant'] ) && 'dark' === $args['variant'];
$nr_items = array();

// Google rating: only when both the rating and the review count are set.
$nr_rating = nr_setting( 'google_rating' );
$nr_count  = nr_setting( 'google_review_count' );
if ( '' !== $nr_rating && '' !== $nr_count ) {
    $nr_items[] = array(
        'icon' => 'star',
        'text' => sprintf( '%s★ on Google · %s reviews', $nr_rating, number_format_i18n( (int) $nr_count ) ),
        'url'  => nr_setting( 'google_review_url' ),
    );
}

$nr_items[] = array( 'icon' => 'badge-pound-sterling', 'text' => 'No booking deposit' );

if ( '' !== nr_setting( 'insurance_git_amount' ) ) {
    $nr_items[] = array( 'icon' => 'package-check', 'text' => nr_setting( 'insurance_git_amount' ) . ' goods-in-transit cover' );
}
if ( '' !== nr_setting( 'insurance_pl_amount' ) ) {
    $nr_items[] = array( 'icon' => 'shield-check', 'text' => nr_setting( 'insurance_pl_amount' ) . ' public liability' );
}

$nr_bar = nr_setting( 'bar_member' );

$nr_text  = $nr_dark ? 'text-slate-200' : 'text-slate-700';
$nr_wrap  = $nr_dark ? 'nr-trust-strip nr-trust-strip--dark mb-4' : 'nr-trust-strip bg-white border-b border-zinc-200';
?>
<div class="<?php echo esc_attr( $nr_wrap ); ?>" role="list" aria-label="<?php echo esc_attr( 'Why customers trust us' ); ?>">
    <div class="<?php echo esc_attr( $nr_dark ? 'flex flex-wrap items-center gap-x-4 gap-y-2' : 'mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-center gap-x-6 gap-y-2' ); ?>">
        <?php foreach ( $nr_items as $nr_item ) : ?>
            <div role="listitem" class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-black uppercase tracking-wide <?php echo esc_attr( $nr_text ); ?>">
                <i data-lucide="<?php echo esc_attr( $nr_item['icon'] ); ?>" class="h-4 w-4 text-[#E53935] shrink-0" aria-hidden="true"></i>
                <?php if ( ! empty( $nr_item['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $nr_item['url'] ); ?>" target="_blank" rel="noopener" class="underline hover:text-[#E53935]"><?php echo esc_html( $nr_item['text'] ); ?></a>
                <?php else : ?>
                    <span><?php echo esc_html( $nr_item['text'] ); ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <?php if ( $nr_bar ) : ?>
            <div role="listitem" class="inline-flex items-center">
                <?php $nr_bar_logo = nr_bar_logo_url(); ?>
                <?php if ( $nr_bar_logo ) : ?>
                    <img src="<?php echo esc_url( $nr_bar_logo ); ?>" alt="<?php echo esc_attr( 'Member of the British Association of Removers' ); ?>" class="h-8 w-auto"<?php echo nr_bar_logo_dimensions( 32 ); // phpcs:ignore WordPress.Security.EscapeOutput -- integers only ?> loading="lazy" decoding="async">
                <?php else : ?>
                    <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-black uppercase tracking-wide <?php echo esc_attr( $nr_text ); ?>">
                        <i data-lucide="badge-check" class="h-4 w-4 text-[#E53935] shrink-0" aria-hidden="true"></i>BAR member
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
