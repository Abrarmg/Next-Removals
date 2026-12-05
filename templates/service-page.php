<?php
/**
 * Template Name: Service Page
 * Template Post Type: page
 *
 * Service landing page (e.g. /house-removals-manchester/). Structured content
 * comes from the "Service Page Content" meta box (inc/service-pages.php);
 * longer copy comes from the normal page editor. The page's featured image is
 * the hero image. Every section is hidden when its fields are empty.
 */

get_header();

$nr_s    = nr_service_data();
$nr_h1   = '' !== $nr_s['h1'] ? $nr_s['h1'] : get_the_title();
$nr_name = nr_service_name();

$nr_money = function ( $value ) {
    return '' === $value ? '' : '£' . number_format_i18n( (int) $value );
};
?>

<main class="flex-1 w-full" id="service-<?php echo esc_attr( get_post_field( 'post_name' ) ); ?>">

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
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="hover:text-[#E53935] transition-colors">Services</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-slate-950" aria-current="page"><?php echo esc_html( $nr_name ); ?></span>
                </nav>
            </div>
        </div>
    </div>

    <?php get_template_part( 'partials/trust-strip' ); // under the hero, above the quote form ?>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 space-y-16 font-sans">

        <!-- Intro + hero image (the page's featured image; this service's own photo) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="<?php echo esc_attr( has_post_thumbnail() ? 'lg:col-span-7' : 'lg:col-span-12' ); ?> nr-area-prose space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
                <?php echo wp_kses_post( wpautop( $nr_s['intro'] ) ); ?>
                <div class="pt-2 flex flex-col sm:flex-row gap-4">
                    <a href="#get-quote" class="quote-trigger-btn inline-flex items-center justify-center gap-2 rounded-full bg-[#E53935] hover:bg-slate-950 text-white text-xs font-black uppercase tracking-widest py-4 px-8 transition-all shadow-md">
                        <i data-lucide="truck" class="h-4 w-4" aria-hidden="true"></i>
                        <span>Get a Free <?php echo esc_html( $nr_name ); ?> Quote</span>
                    </a>
                    <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="inline-flex items-center justify-center gap-2 rounded-full border-2 border-slate-950 text-slate-950 text-xs font-black uppercase tracking-widest py-4 px-8 hover:bg-slate-950 hover:text-white transition-all">
                        <i data-lucide="phone" class="h-4 w-4" aria-hidden="true"></i>
                        <span>Call <?php echo esc_html( nr_setting( 'phone_display' ) ); ?></span>
                    </a>
                </div>
            </div>
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-lg">
                        <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                            <?php
                            the_post_thumbnail( 'full', array(
                                'class'         => 'w-full h-full object-cover',
                                'sizes'         => nr_image_sizes( 'half' ),
                                'loading'       => false,   // hero image: never lazy
                                'fetchpriority' => 'high',
                                'decoding'      => 'async',
                            ) );
                            ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <?php if ( $nr_s['whats_included'] ) : ?>
            <!-- What's included -->
            <section class="bg-slate-50 border border-zinc-200 rounded-[32px] p-8 md:p-12">
                <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-6">
                    What's included with our <?php echo esc_html( strtolower( $nr_name ) ); ?> service
                </h2>
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-4 nr-plain-list p-0 m-0">
                    <?php foreach ( $nr_s['whats_included'] as $nr_item ) : ?>
                        <?php $nr_parts = explode( ': ', $nr_item, 2 ); ?>
                        <li class="flex items-start gap-3 bg-white border border-zinc-200 rounded-2xl p-4 text-sm text-slate-600 font-semibold leading-relaxed">
                            <i data-lucide="check-circle" class="h-5 w-5 text-[#E53935] shrink-0 mt-0.5" aria-hidden="true"></i>
                            <span>
                                <?php if ( 2 === count( $nr_parts ) ) : ?>
                                    <strong class="text-slate-950"><?php echo esc_html( $nr_parts[0] ); ?>:</strong> <?php echo esc_html( $nr_parts[1] ); ?>
                                <?php else : ?>
                                    <?php echo esc_html( $nr_item ); ?>
                                <?php endif; ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php if ( $nr_s['price_rows'] ) : ?>
            <?php $nr_has_to = (bool) array_filter( array_column( $nr_s['price_rows'], 'to' ), 'strlen' ); ?>
            <!-- Price guide -->
            <section class="max-w-3xl">
                <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-3">
                    <?php echo esc_html( $nr_name ); ?> prices in Manchester
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 font-semibold mb-6">Typical guide prices. Every job gets a fixed written quote before we start.</p>
                <div class="overflow-hidden rounded-2xl border border-zinc-200">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-950 text-white">
                            <tr>
                                <th scope="col" class="px-5 py-3 text-xs font-black uppercase tracking-wider">Option</th>
                                <th scope="col" class="px-5 py-3 text-xs font-black uppercase tracking-wider">From</th>
                                <?php if ( $nr_has_to ) : ?>
                                    <th scope="col" class="px-5 py-3 text-xs font-black uppercase tracking-wider">To</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $nr_s['price_rows'] as $nr_row ) : ?>
                                <tr class="border-t border-zinc-200 bg-white">
                                    <th scope="row" class="px-5 py-3 font-black text-slate-950"><?php echo esc_html( $nr_row['size'] ); ?></th>
                                    <td class="px-5 py-3 font-semibold text-slate-600"><?php echo esc_html( $nr_money( $nr_row['from'] ) ); ?></td>
                                    <?php if ( $nr_has_to ) : ?>
                                        <td class="px-5 py-3 font-semibold text-slate-600"><?php echo esc_html( '' !== $nr_row['to'] ? $nr_money( $nr_row['to'] ) : '—' ); ?></td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( $nr_s['how_it_works'] ) : ?>
            <!-- How it works -->
            <section>
                <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-8 text-center">
                    How our <?php echo esc_html( strtolower( $nr_name ) ); ?> service works
                </h2>
                <ol class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 nr-plain-list p-0 m-0">
                    <?php foreach ( $nr_s['how_it_works'] as $nr_i => $nr_step ) : ?>
                        <li class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm">
                            <p class="text-[10px] font-black text-[#E53935] uppercase tracking-widest m-0 mb-2">Step <?php echo (int) $nr_i + 1; ?></p>
                            <h3 class="font-sans text-sm font-black text-slate-950 uppercase tracking-wide m-0 mb-2"><?php echo esc_html( $nr_step['title'] ); ?></h3>
                            <p class="text-xs text-slate-600 font-semibold leading-relaxed m-0"><?php echo esc_html( $nr_step['text'] ); ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>

        <?php if ( '' !== trim( get_post_field( 'post_content' ) ) ) : ?>
            <!-- Longer copy from the page editor -->
            <section class="nr-service-content max-w-4xl space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
                <?php the_content(); ?>
            </section>
        <?php endif; ?>

        <?php if ( $nr_s['faqs'] ) : ?>
            <section class="max-w-3xl mx-auto">
                <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-8 text-center">
                    <?php echo esc_html( $nr_name ); ?>: your questions
                </h2>
                <?php get_template_part( 'partials/faq', null, array( 'items' => $nr_s['faqs'] ) ); ?>
            </section>
        <?php endif; ?>

        <?php
        // Review widget (Business Settings) if set; this page's typed testimonials only as a fallback.
        get_template_part( 'partials/reviews', null, array( 'heading' => 'What our ' . strtolower( $nr_name ) . ' customers say', 'fallback' => $nr_s['testimonials'], 'id' => 'reviews' ) );
        ?>

        <?php
        // Related services: descriptive anchors from each page's own H1.
        $nr_related = array();
        foreach ( $nr_s['related_services'] as $nr_pid ) {
            if ( 'publish' === get_post_status( $nr_pid ) ) {
                $nr_rh1       = nr_service( 'h1', $nr_pid );
                $nr_related[] = array( get_permalink( $nr_pid ), '' !== $nr_rh1 ? $nr_rh1 : get_the_title( $nr_pid ) );
            }
        }
        if ( $nr_related ) :
            ?>
            <section>
                <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-6">Related removal services</h2>
                <ul class="flex flex-wrap gap-3 nr-plain-list p-0 m-0">
                    <?php foreach ( $nr_related as $nr_link ) : ?>
                        <li>
                            <a href="<?php echo esc_url( $nr_link[0] ); ?>" class="inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-white px-5 py-3 text-xs font-black uppercase tracking-wide text-slate-950 hover:border-[#E53935] hover:text-[#E53935] transition-colors">
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#E53935]" aria-hidden="true"></i>
                                <?php echo esc_html( $nr_link[1] ); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php get_template_part( 'partials/related-links', null, array( 'type' => 'service' ) ); // "[service] in [area]" links ?>

    </div>

    <?php
    get_template_part( 'partials/quote-form', null, array(
        'heading' => 'Get a Free ' . $nr_name . ' Quote',
        'intro'   => 'Tell us what you need moved and where, and we will call you back with a fixed price.',
    ) );
    ?>
</main>

<?php get_footer(); ?>
