<?php
/**
 * Template Name: Area Page
 * Template Post Type: page
 *
 * Local area landing page (e.g. /house-removals-stockport/). Content comes
 * from the "Area Page Content" meta box (inc/area-pages.php). Every section
 * is hidden when its fields are empty.
 */

get_header();

$nr_d    = nr_area_data();
$nr_area = '' !== $nr_d['area_name'] ? $nr_d['area_name'] : get_the_title();
$nr_h1   = '' !== $nr_d['h1'] ? $nr_d['h1'] : 'House Removals ' . $nr_area;
$nr_slug = sanitize_title( $nr_area );

/** Format whole pounds, e.g. 1250 -> £1,250. */
$nr_money = function ( $value ) {
    return '' === $value ? '' : '£' . number_format_i18n( (int) $value );
};
?>

<main class="flex-1 w-full" id="area-<?php echo esc_attr( $nr_slug ); ?>">

    <!-- Hero: H1 + breadcrumb -->
    <div class="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 font-sans">
                <h1 class="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-950 uppercase m-0 leading-none">
                    <?php echo esc_html( $nr_h1 ); ?>
                </h1>
                <nav aria-label="<?php echo esc_attr( 'Breadcrumb' ); ?>" class="flex items-center gap-2.5 text-xs font-bold text-slate-500">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#E53935] transition-colors">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="hover:text-[#E53935] transition-colors">Service Areas</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-slate-950" aria-current="page"><?php echo esc_html( $nr_area ); ?></span>
                </nav>
            </div>
        </div>
    </div>

    <?php get_template_part( 'partials/trust-strip' ); // under the hero, above the quote form ?>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 space-y-16 font-sans">

        <?php if ( '' !== trim( wp_strip_all_tags( $nr_d['intro'] ) ) ) : ?>
            <!-- Intro -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <div class="<?php echo esc_attr( has_post_thumbnail() ? 'lg:col-span-7' : 'lg:col-span-12' ); ?> nr-area-prose space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
                    <?php echo wp_kses_post( wpautop( $nr_d['intro'] ) ); ?>
                    <div class="pt-2">
                        <a href="#get-quote" class="quote-trigger-btn inline-flex items-center justify-center gap-2 rounded-full bg-[#E53935] hover:bg-slate-950 text-white text-xs font-black uppercase tracking-widest py-4 px-8 transition-all shadow-md">
                            <i data-lucide="truck" class="h-4 w-4" aria-hidden="true"></i>
                            <span>Get a Free <?php echo esc_html( $nr_area ); ?> Quote</span>
                        </a>
                    </div>
                </div>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="lg:col-span-5">
                        <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-lg">
                            <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                                <?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-full object-cover', 'sizes' => nr_image_sizes( 'half' ), 'loading' => 'eager' ) ); // near the top: never lazy ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <?php if ( $nr_d['price_rows'] ) : ?>
            <!-- Price guide -->
            <section class="max-w-3xl">
                <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-3">
                    House removal prices in <?php echo esc_html( $nr_area ); ?>
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 font-semibold mb-6">Typical guide prices. Every move gets a fixed written quote before we start.</p>
                <div class="overflow-hidden rounded-2xl border border-zinc-200">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-950 text-white">
                            <tr>
                                <th scope="col" class="px-5 py-3 text-xs font-black uppercase tracking-wider">Property size</th>
                                <th scope="col" class="px-5 py-3 text-xs font-black uppercase tracking-wider">From</th>
                                <th scope="col" class="px-5 py-3 text-xs font-black uppercase tracking-wider">To</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $nr_d['price_rows'] as $nr_row ) : ?>
                                <tr class="border-t border-zinc-200 bg-white">
                                    <th scope="row" class="px-5 py-3 font-black text-slate-950"><?php echo esc_html( $nr_row['size'] ); ?></th>
                                    <td class="px-5 py-3 font-semibold text-slate-600"><?php echo esc_html( $nr_money( $nr_row['from'] ) ); ?></td>
                                    <td class="px-5 py-3 font-semibold text-slate-600"><?php echo esc_html( $nr_money( $nr_row['to'] ) ); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( $nr_d['neighbourhoods'] || '' !== $nr_d['housing_notes'] || '' !== $nr_d['parking_info'] || '' !== $nr_d['map_embed'] ) : ?>
            <!-- Neighbourhoods + local knowledge -->
            <section class="bg-slate-50 border border-zinc-200 rounded-[32px] p-8 md:p-12 space-y-10">
                <?php if ( $nr_d['neighbourhoods'] ) : ?>
                    <div>
                        <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-3">
                            Areas of <?php echo esc_html( $nr_area ); ?> we cover
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 font-semibold mb-6">House removals and man and van moves across the whole of <?php echo esc_html( $nr_area ); ?>, including:</p>
                        <ul class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 nr-plain-list p-0 m-0">
                            <?php foreach ( $nr_d['neighbourhoods'] as $nr_nb ) : ?>
                                <li class="bg-white border border-zinc-200 rounded-2xl p-4 flex items-center gap-3">
                                    <span class="h-2 w-2 rounded-full bg-[#E53935] shrink-0" aria-hidden="true"></span>
                                    <span class="font-black text-xs text-slate-950 uppercase tracking-wide">
                                        <?php echo esc_html( $nr_nb['name'] ); ?>
                                        <?php if ( '' !== $nr_nb['postcode'] ) : ?>
                                            <span class="text-slate-500 font-semibold">(<?php echo esc_html( $nr_nb['postcode'] ); ?>)</span>
                                        <?php endif; ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ( '' !== $nr_d['housing_notes'] || '' !== $nr_d['parking_info'] ) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php if ( '' !== $nr_d['housing_notes'] ) : ?>
                            <div>
                                <h3 class="font-sans text-sm font-black text-slate-950 uppercase tracking-wider m-0 mb-3">Homes in <?php echo esc_html( $nr_area ); ?>: what to expect</h3>
                                <div class="space-y-3 text-sm text-slate-600 leading-relaxed font-semibold"><?php echo wp_kses_post( wpautop( esc_html( $nr_d['housing_notes'] ) ) ); ?></div>
                            </div>
                        <?php endif; ?>
                        <?php if ( '' !== $nr_d['parking_info'] ) : ?>
                            <div class="p-6 bg-white border border-red-100 rounded-3xl">
                                <h3 class="font-sans text-sm font-black text-[#E53935] uppercase tracking-wider m-0 mb-3">Parking and permits in <?php echo esc_html( $nr_area ); ?></h3>
                                <div class="space-y-3 text-sm text-slate-600 leading-relaxed font-semibold"><?php echo wp_kses_post( wpautop( esc_html( $nr_d['parking_info'] ) ) ); ?></div>
                                <?php if ( '' !== $nr_d['council_url'] ) : ?>
                                    <p class="mt-3 text-sm font-black">
                                        <a href="<?php echo esc_url( $nr_d['council_url'] ); ?>" target="_blank" rel="noopener" class="text-[#E53935] hover:text-slate-950 underline">
                                            <?php echo esc_html( $nr_area ); ?> Council parking suspensions and permits
                                        </a>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ( '' !== $nr_d['map_embed'] ) : ?>
                    <div class="overflow-hidden rounded-2xl border border-zinc-200 aspect-[16/9] bg-zinc-100">
                        <iframe src="<?php echo esc_url( $nr_d['map_embed'] ); ?>" title="<?php echo esc_attr( 'Map of ' . $nr_area ); ?>" class="w-full h-full" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <?php if ( '' !== trim( (string) get_post_field( 'post_content' ) ) ) : ?>
            <!-- Local sections from the page editor (e.g. "House removals in Lostock") -->
            <section class="nr-area-prose max-w-4xl space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
                <?php the_content(); ?>
            </section>
        <?php endif; ?>

        <?php
        $nr_case = $nr_d['case_study'];
        if ( '' !== $nr_case['title'] || '' !== $nr_case['text'] ) :
            ?>
            <!-- Local case study -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="<?php echo esc_attr( $nr_case['image_ids'] ? 'lg:col-span-6' : 'lg:col-span-12 max-w-3xl' ); ?>">
                    <p class="text-[10px] font-black text-[#E53935] uppercase tracking-widest m-0 mb-2">Local case study</p>
                    <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-4">
                        <?php echo esc_html( '' !== $nr_case['title'] ? $nr_case['title'] : 'A recent move in ' . $nr_area ); ?>
                    </h2>
                    <div class="space-y-3 text-sm sm:text-base text-slate-600 leading-relaxed font-semibold"><?php echo wp_kses_post( wpautop( esc_html( $nr_case['text'] ) ) ); ?></div>
                </div>
                <?php if ( $nr_case['image_ids'] ) : ?>
                    <div class="lg:col-span-6 grid grid-cols-2 gap-4">
                        <?php foreach ( $nr_case['image_ids'] as $nr_i => $nr_img ) : ?>
                            <div class="<?php echo esc_attr( 0 === $nr_i && count( $nr_case['image_ids'] ) % 2 ? 'col-span-2 aspect-[16/9]' : 'aspect-square' ); ?> overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-100">
                                <?php echo wp_get_attachment_image( $nr_img, 'full', false, array( 'class' => 'w-full h-full object-cover', 'sizes' => nr_image_sizes( 'thumb' ), 'loading' => 'lazy' ) ); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <?php
        // Review widget (Business Settings) if set; this page's typed area reviews only as a fallback.
        get_template_part( 'partials/reviews', null, array( 'heading' => 'What ' . $nr_area . ' customers say', 'fallback' => $nr_d['area_reviews'], 'id' => 'reviews' ) );
        ?>

        <?php if ( $nr_d['faqs'] ) : ?>
            <!-- FAQs (partials/faq.php also feeds the FAQPage schema) -->
            <section class="max-w-3xl mx-auto">
                <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-8 text-center">
                    House removals in <?php echo esc_html( $nr_area ); ?>: your questions
                </h2>
                <?php get_template_part( 'partials/faq', null, array( 'items' => $nr_d['faqs'] ) ); ?>
            </section>
        <?php endif; ?>

        <?php get_template_part( 'partials/related-links', null, array( 'type' => 'area' ) ); // nearby areas + main services ?>

    </div>

    <?php
    get_template_part( 'partials/quote-form', null, array(
        'heading' => 'Get a Free ' . $nr_area . ' Removal Quote',
        'intro'   => 'Tell us about your move in ' . $nr_area . ' and we will call you back with a fixed price.',
    ) );
    ?>
</main>

<?php get_footer(); ?>
