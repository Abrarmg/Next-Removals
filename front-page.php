<?php
/**
 * Template Name: Home Page
 * The template for displaying the homepage (front-page.php)
 */

get_header(); ?>

<main class="flex-1 w-full">
    <section id="home" class="relative overflow-hidden py-20 text-white md:py-28 bg-slate-950 border-b border-slate-900">
        <div class="absolute inset-0 z-0 pointer-events-none">
            <?php echo nr_image( 'hero', array( 'class' => 'hero-bg-img absolute inset-0 h-full w-full object-cover pointer-events-none opacity-90', 'sizes' => 'hero', 'hero' => true ) ); ?>
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/50 to-transparent pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/10 via-transparent to-slate-950 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,rgba(229,57,53,0.06),transparent_60%)] pointer-events-none"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                
                <!-- Left Column -->
                <div class="space-y-8 lg:col-span-7">
                    <div class="space-y-4">
                        <h1 class="hero-h1 text-display text-4xl sm:text-5xl md:text-6xl font-black tracking-tight text-white leading-[1.08] uppercase">
                            <?php $nr_front_h1 = nr_page_h1( '' ); ?>
                            <?php if ( '' !== $nr_front_h1 ) : // H1 set in Pages > Home > Page Heading ?>
                                <?php echo esc_html( $nr_front_h1 ); ?>
                            <?php else : ?>
                                Removals Company<br class="sm:block hidden" />
                                Manchester<span class="text-[#E53935] inline-block ml-0.5 select-none">.</span>
                            <?php endif; ?>
                        </h1>
                        <div class="h-1.5 w-16 bg-[#E53935]"></div>
                        <h2 class="hero-subheadline text-lg sm:text-xl md:text-2xl font-bold text-slate-200 tracking-tight">
                            Professional & Reliable Moving Company
                        </h2>
                    </div>

                    <p class="max-w-xl text-sm sm:text-base leading-relaxed font-semibold text-slate-300">
                        Fast, stress-free house and business relocations across Greater Manchester. Fully insured, fixed-price and on-time service from your trusted local removal experts.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <button class="hero-cta-btn quote-trigger-btn group/btnQuote relative inline-flex items-center justify-center gap-2 rounded-full bg-[#E53935] px-8 py-4 text-xs font-black uppercase tracking-widest text-white shadow-sm transition-all duration-200 hover:bg-[#c62828] hover:scale-[1.01] active:scale-[0.99] cursor-pointer">
                            <span>Get Free Quote</span>
                            <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-white transition-all duration-300 group-hover/btnQuote:w-full"></span>
                        </button>
                        <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="hero-cta-btn group/btnCall inline-flex items-center justify-center gap-2 rounded-full border-2 border-slate-700 px-8 py-[14px] text-xs font-black uppercase tracking-widest text-white hover:bg-white hover:text-slate-950 transition-all duration-200 cursor-pointer">
                            <i data-lucide="phone" class="h-4 w-4 shrink-0 transition-transform group-hover/btnCall:scale-110"></i>
                            <span>Call Us</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Hero Estimate Form -->
                <div class="lg:col-span-5 lg:col-start-8" id="quote-widget-box">
                    <?php get_template_part( 'partials/trust-strip', null, array( 'variant' => 'dark' ) ); ?>
                    <?php get_template_part( 'partials/quote-form', null, array( 'wrap' => 'none', 'heading_level' => 'h2' ) ); ?>
                </div>

            </div>
        </div>
    </section>

    <?php get_template_part( 'partials/price-strip' ); // guide prices from Business Settings ?>

    <!-- Why Choose Us Section -->
    <section id="why-choose" class="py-20 md:py-26 bg-zinc-50 scroll-mt-32 border-b border-zinc-200 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-16 lg:items-start">
                
                <!-- Left Column -->
                <div class="lg:col-span-5 space-y-8 lg:sticky lg:top-24 reveal-fade-up">
                    <div class="space-y-4">
                        <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-[1.2] uppercase">
                            Why Choose Our <br class="hidden sm:inline" />
                            Manchester Removal <br class="hidden sm:inline" />
                            Team
                        </h2>
                        <div class="h-1.5 w-16 bg-[#E53935]"></div>
                    </div>

                    <div class="space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
                        <p>
                            Moving house is stressful enough. The last thing you need is a removal company that shows up late, rushes your belongings, or hits you with surprise fees on the day.
                        </p>
                        <p>
                            At <?php echo esc_html( nr_business_name() ); ?>, we do things differently. We're a local Manchester team, and we treat every move like it's our own. From the moment you get in touch to the last box carried through your door, you'll know exactly what's happening and who to call.
                        </p>
                    </div>

                    <div class="p-5 border-l-4 border-[#E53935] bg-white rounded-r-2xl border border-zinc-200 border-l-0 shadow-sm">
                        <p class="font-bold text-slate-900 text-sm leading-none uppercase tracking-wide">
                            Here's what you get when you book with us:
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-zinc-200">
                        <div class="p-4 bg-white border border-zinc-200 rounded-2xl shadow-xs hero-trust-item">
                            <p class="text-2xl font-black text-[#E53935] tracking-tight">5.0 &#9733;</p>
                            <p class="mt-1 text-[9px] font-black text-slate-500 uppercase tracking-widest leading-none">From 169 Reviews</p>
                        </div>
                        <div class="p-4 bg-white border border-zinc-200 rounded-2xl shadow-xs hero-trust-item">
                            <p class="text-2xl font-black text-slate-955 tracking-tight">2,400+</p>
                            <p class="mt-1 text-[9px] font-black text-slate-500 uppercase tracking-widest leading-none">Houses Relocated</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column Bento Grid -->
                <div class="lg:col-span-7">
                    <div class="grid grid-cols-1 md:grid-cols-6 gap-6">
                        <div class="col-span-1 md:col-span-4 group rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 transition-all duration-300 ease-out shadow-xs hover:border-[#E53935]/60 hover:-translate-y-0.5 hover:shadow-md reveal-fade-up">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-zinc-200 bg-zinc-50 text-[#E53935] transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-[#E53935]/10 group-hover:border-[#E53935]/30 mb-5 shrink-0 shadow-2xs">
                                <i data-lucide="zap" class="h-5 w-5"></i>
                            </div>
                            <h3 class="text-slate-955 font-bold tracking-tight text-lg leading-tight mb-2 uppercase">Same Day Moving</h3>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Need to move today? We can often help, even on short notice.</p>
                        </div>

                        <div class="col-span-1 md:col-span-2 group rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 transition-all duration-300 ease-out shadow-xs hover:border-[#E53935]/60 hover:-translate-y-0.5 hover:shadow-md reveal-fade-up delay-100">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-zinc-200 bg-zinc-50 text-[#E53935] transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-[#E53935]/10 group-hover:border-[#E53935]/30 mb-5 shrink-0 shadow-2xs">
                                <i data-lucide="shield" class="h-5 w-5"></i>
                            </div>
                            <h3 class="text-slate-955 font-bold tracking-tight text-lg leading-tight mb-2 uppercase">Fully Insured</h3>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Your belongings are covered from the moment we lift them.</p>
                        </div>

                        <div class="col-span-1 md:col-span-3 group rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 transition-all duration-300 ease-out shadow-xs hover:border-[#E53935]/60 hover:-translate-y-0.5 hover:shadow-md reveal-fade-up delay-200">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-zinc-200 bg-zinc-50 text-[#E53935] transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-[#E53935]/10 group-hover:border-[#E53935]/30 mb-5 shrink-0 shadow-2xs">
                                <i data-lucide="package" class="h-5 w-5"></i>
                            </div>
                            <h3 class="text-slate-955 font-bold tracking-tight text-lg leading-tight mb-2 uppercase">Packing Available</h3>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">We'll handle the boxes so you don't have to.</p>
                        </div>

                        <div class="col-span-1 md:col-span-3 group rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 transition-all duration-300 ease-out shadow-xs hover:border-[#E53935]/60 hover:-translate-y-0.5 hover:shadow-md reveal-fade-up delay-300">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-zinc-200 bg-zinc-50 text-[#E53935] transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-[#E53935]/10 group-hover:border-[#E53935]/30 mb-5 shrink-0 shadow-2xs">
                                <i data-lucide="truck" class="h-5 w-5"></i>
                            </div>
                            <h3 class="text-slate-955 font-bold tracking-tight text-lg leading-tight mb-2 uppercase">Furniture Protection</h3>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">We wrap and protect your furniture before it moves an inch.</p>
                        </div>

                        <div class="col-span-1 md:col-span-2 group rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 transition-all duration-300 ease-out shadow-xs hover:border-[#E53935]/60 hover:-translate-y-0.5 hover:shadow-md reveal-fade-up delay-400">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-zinc-200 bg-zinc-50 text-[#E53935] transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-[#E53935]/10 group-hover:border-[#E53935]/30 mb-5 shrink-0 shadow-2xs">
                                <i data-lucide="phone" class="h-5 w-5"></i>
                            </div>
                            <h3 class="text-slate-955 font-bold tracking-tight text-lg leading-tight mb-2 uppercase">Fast Response</h3>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Reach us by phone or WhatsApp. We get back to you quickly.</p>
                        </div>

                        <div class="col-span-1 md:col-span-4 group rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 transition-all duration-300 ease-out shadow-xs hover:border-[#E53935]/60 hover:-translate-y-0.5 hover:shadow-md reveal-fade-up delay-500">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-zinc-200 bg-zinc-50 text-[#E53935] transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-[#E53935]/10 group-hover:border-[#E53935]/30 mb-5 shrink-0 shadow-2xs">
                                <i data-lucide="map-pin" class="h-5 w-5"></i>
                            </div>
                            <h3 class="text-slate-955 font-bold tracking-tight text-lg leading-tight mb-2 uppercase">Local Manchester Team</h3>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">We know the streets, the traffic, and the tricks to make your move faster.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid Section -->
    <section id="services" class="py-20 md:py-28 bg-white border-y border-zinc-200 scroll-mt-32 relative overflow-hidden">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center space-y-4 mb-16 md:mb-20 reveal-fade-up">
                <h2 class="text-display text-3xl sm:text-4xl lg:text-[40px] font-black text-slate-950 tracking-tight leading-[1.12]">
                    Our Removal Services in Manchester
                </h2>
                <div class="h-1.5 w-20 bg-[#E53935] mx-auto"></div>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto font-semibold">
                    We offer a full range of moving services across Manchester and Greater Manchester. Whether you're moving a one-bed flat or a five-bedroom house, we've got the right team and equipment for the job.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1: House Removals -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <?php echo nr_image( 'movers-wrapping-sofa', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all group-hover:scale-105 group-hover:bg-red-100">
                                    <i data-lucide="home" class="h-5 w-5 text-[#E53935]"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 tracking-tight leading-snug">House Removals</h3>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Full house moves handled from start to finish with comprehensive planning.</p>
                        </div>
                        <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                            <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>See House Removals</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Service 2: Packing Services -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up delay-100 hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <?php echo nr_image( 'couple-packing', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all group-hover:scale-105 group-hover:bg-red-100">
                                    <i data-lucide="package" class="h-5 w-5 text-[#E53935]"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 tracking-tight leading-snug">Packing Services</h3>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Professional packing so nothing gets damaged in transit using premium supplies.</p>
                        </div>
                        <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                            <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>See Packing Services</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Service 3: Office Removals -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up delay-200 hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <?php echo nr_image( 'office-move', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all group-hover:scale-105 group-hover:bg-red-100">
                                    <i data-lucide="briefcase" class="h-5 w-5 text-[#E53935]"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 tracking-tight leading-snug">Office Removals</h3>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Office and business relocations executed efficiently with minimal operational downtime.</p>
                        </div>
                        <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                            <a href="<?php echo esc_url( home_url( '/commercial-moving-manchester/' ) ); ?>" class="inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>See Office Removals</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Service 4: Furniture Moving -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <?php echo nr_image( 'movers-wrapping-sofa', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all group-hover:scale-105 group-hover:bg-red-100">
                                    <i data-lucide="armchair" class="h-5 w-5 text-[#E53935]"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 tracking-tight leading-snug">Furniture Moving</h3>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Single items, delicate objects, or entire rooms, handled with extreme care.</p>
                        </div>
                        <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                            <a href="<?php echo esc_url( home_url( '/furniture-moving-manchester/' ) ); ?>" class="inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>See Furniture Moving</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Service 5: Same Day Removals -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up delay-100 hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <?php echo nr_image( 'couple-unloading-van', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all group-hover:scale-105 group-hover:bg-red-100">
                                    <i data-lucide="zap" class="h-5 w-5 text-[#E53935]"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 tracking-tight leading-snug">Same Day Removal</h3>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Urgent move? We offer rapid response same day removals across Manchester.</p>
                        </div>
                        <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                            <a href="<?php echo esc_url( home_url( '/same-day-removals-manchester/' ) ); ?>" class="inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>See Same Day Removal</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Service 6: Man and Van Manchester -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up delay-200 hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <?php echo nr_image( 'van-driver', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all group-hover:scale-105 group-hover:bg-red-100">
                                    <i data-lucide="truck" class="h-5 w-5 text-[#E53935]"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-955 tracking-tight leading-snug">Man and Van Manchester</h3>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Cost-effective option for smaller home relocations or single items delivery.</p>
                        </div>
                        <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                            <a href="<?php echo esc_url( home_url( '/man-and-van-manchester/' ) ); ?>" class="inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>See Man and Van Manchester</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-24 md:py-32 bg-white border-b border-zinc-200 scroll-mt-32 overflow-hidden relative">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center relative select-none pointer-events-none mb-4 reveal-fade-up" id="how-it-works-header-container">
                <p class="block text-4xl sm:text-6xl md:text-7xl lg:text-[84px] font-black tracking-[0.15em] text-transparent leading-none uppercase select-none" style="WebkitTextStroke: 2px rgba(15, 23, 42, 0.08); WebkitTextFillColor: transparent; fontFamily: 'Inter, system-ui, sans-serif';" id="how-it-works-backdrop-text">3 STEP PROCESS</p>
                <div class="mt-4 md:mt-2 flex flex-col items-center justify-center pointer-events-auto" id="how-it-works-headings">
                    <div class="flex items-center justify-center gap-2.5 mb-3" id="how-it-works-badge">
                        <div class="w-8 h-[2px] bg-[#E53935]"></div>
                        <p class="text-[10px] sm:text-xs font-black tracking-widest text-slate-500 uppercase">THE SIMPLE SOLUTION TO MOVING</p>
                    </div>
                    <h2 class="text-display text-2xl sm:text-3xl md:text-[36px] font-black tracking-tight text-slate-955 max-w-2xl mx-auto leading-tight uppercase" id="how-it-works-main-title">When You Use <?php echo esc_html( nr_business_name() ); ?>, Moving Is Easy.</h2>
                </div>
            </div>

            <div class="relative mt-20 md:mt-24 isolate" id="how-it-works-steps-container">
                <div class="absolute top-[80px] sm:top-[90px] md:top-[96px] left-[18%] right-[18%] hidden md:block z-0 h-16 pointer-events-none" id="how-it-works-connector-line">
                    <svg class="w-full h-full" viewBox="0 0 100 20" fill="none" preserveAspectRatio="none">
                        <path d="M 5,10 Q 27.5,22 50,10 T 95,10" stroke="#CBD5E1" strokeWidth="2" strokeDasharray="6 6" fill="none" />
                    </svg>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-16 md:gap-8 lg:gap-12 relative z-10" id="how-it-works-grid">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center text-center group reveal-fade-up" id="how-it-works-step-1">
                        <div class="relative w-40 h-40 sm:w-44 sm:h-44 md:w-48 md:h-48 rounded-full bg-white shadow-[0_20px_45px_-12px_rgba(0,0,0,0.06),0_1px_4px_0_rgba(0,0,0,0.01)] border-2 border-zinc-100/90 flex items-center justify-center transition-transform duration-300 group-hover:scale-[1.03] z-10" id="how-it-works-circle-1">
                            <div class="absolute -top-1 -left-1 sm:-top-2 sm:-left-2 h-10 w-10 sm:h-11 sm:w-11 rounded-full text-white font-extrabold text-xs sm:text-sm flex items-center justify-center shadow-lg bg-[#FF9800] shadow-orange-500/20 select-none" id="how-it-works-number-1">1</div>
                            <div class="flex items-center justify-center" id="how-it-works-icon-wrapper-1">
                                <i data-lucide="phone-call" class="h-10 w-10 text-[#800000]" strokeWidth="1.5"></i>
                            </div>
                        </div>
                        <div class="mt-8 px-4" id="how-it-works-content-1">
                            <p class="text-slate-700 text-xs sm:text-sm font-semibold leading-relaxed tracking-tight max-w-[245px] mx-auto uppercase font-sans">Get in touch with us by calling or via our request a quote form</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center text-center group reveal-fade-up delay-150" id="how-it-works-step-2">
                        <div class="relative w-40 h-40 sm:w-44 sm:h-44 md:w-48 md:h-48 rounded-full bg-white shadow-[0_20px_45px_-12px_rgba(0,0,0,0.06),0_1px_4px_0_rgba(0,0,0,0.01)] border-2 border-zinc-100/90 flex items-center justify-center transition-transform duration-300 group-hover:scale-[1.03] z-10" id="how-it-works-circle-2">
                            <div class="absolute -top-1 -left-1 sm:-top-2 sm:-left-2 h-10 w-10 sm:h-11 sm:w-11 rounded-full text-white font-extrabold text-xs sm:text-sm flex items-center justify-center shadow-lg bg-[#00BCD4] shadow-cyan-500/20 select-none" id="how-it-works-number-2">2</div>
                            <div class="flex items-center justify-center" id="how-it-works-icon-wrapper-2">
                                <i data-lucide="laptop" class="h-10 w-10 text-[#800000]" strokeWidth="1.5"></i>
                            </div>
                        </div>
                        <div class="mt-8 px-4" id="how-it-works-content-2">
                            <p class="text-slate-700 text-xs sm:text-sm font-semibold leading-relaxed tracking-tight max-w-[245px] mx-auto uppercase font-sans">Home visit or video call to discuss your move</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center text-center group reveal-fade-up delay-300" id="how-it-works-step-3">
                        <div class="relative w-40 h-40 sm:w-44 sm:h-44 md:w-48 md:h-48 rounded-full bg-white shadow-[0_20px_45px_-12px_rgba(0,0,0,0.06),0_1px_4px_0_rgba(0,0,0,0.01)] border-2 border-zinc-100/90 flex items-center justify-center transition-transform duration-300 group-hover:scale-[1.03] z-10" id="how-it-works-circle-3">
                            <div class="absolute -top-1 -left-1 sm:-top-2 sm:-left-2 h-10 w-10 sm:h-11 sm:w-11 rounded-full text-white font-extrabold text-xs sm:text-sm flex items-center justify-center shadow-lg bg-[#9C27B0] shadow-purple-500/20 select-none" id="how-it-works-number-3">3</div>
                            <div class="flex items-center justify-center" id="how-it-works-icon-wrapper-3">
                                <i data-lucide="armchair" class="h-10 w-10 text-[#800000]" strokeWidth="1.5"></i>
                            </div>
                        </div>
                        <div class="mt-8 px-4" id="how-it-works-content-3">
                            <p class="text-slate-700 text-xs sm:text-sm font-semibold leading-relaxed tracking-tight max-w-[245px] mx-auto uppercase font-sans">Sit back and relax while our expert movers take care of all the heavy lifting for you</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Areas Covered Section -->
    <section id="areas-covered" class="py-20 md:py-28 bg-white border-y border-zinc-200 scroll-mt-32 overflow-hidden relative">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none"></div>

        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="space-y-8 text-center reveal-fade-up">
                <div class="space-y-4">
                    <h2 class="text-display text-3xl font-extrabold tracking-tight sm:text-4xl text-slate-955 uppercase">
                        Covering Manchester and Greater Manchester
                    </h2>
                    <p class="text-sm text-slate-650 leading-relaxed font-semibold max-w-2xl mx-auto">
                        We carry out house removals across the whole of Greater Manchester and beyond. If you're searching for a removal company near me, chances are we cover your area. Whether you're moving within Manchester city centre or relocating from one side of Greater Manchester to the other, our local team knows the roads and gets there on time.
                    </p>
                </div>

                <!-- Region Badges Cloud -->
                <div class="pt-2">
                    <p class="text-[10px] uppercase font-black text-slate-500 tracking-wider mb-4">
                        Select your area to check coverage and request a quote:
                    </p>
                    
                    <?php get_template_part( 'partials/areas-we-cover', null, array( 'variant' => 'pills' ) ); // every area page, automatically ?>

                    <div class="flex flex-wrap justify-center gap-2.5 max-w-3xl mx-auto mt-2.5">
                        <?php
                        // Other places we cover that have no page of their own yet (a page
                        // at /house-removals-{name}/ hides its badge; it is listed above).
                        $badge_areas = array( 'Manchester', 'Trafford', 'Rochdale', 'Bury', 'Wigan', 'Tameside', 'Preston', 'Liverpool' );
                        foreach ( $badge_areas as $area ) :
                            if ( get_page_by_path( 'house-removals-' . sanitize_title( $area ) ) ) {
                                continue;
                            }
                            ?>
                            <button
                                type="button"
                                class="quote-trigger-btn inline-flex items-center gap-1.5 rounded-full bg-zinc-50 px-4 py-2.5 text-xs font-bold text-slate-700 border border-zinc-200 hover:border-[#E53935] hover:text-white hover:bg-[#E53935] transition-all cursor-pointer hover:scale-[1.01]"
                            >
                                <i data-lucide="map-pin" class="h-3 w-3 text-[#E53935] shrink-0"></i>
                                <span><?php echo esc_html( $area ); ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Link to areas-we-cover -->
                <div class="pt-4">
                    <a
                        href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>"
                        class="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-[#E53935] hover:text-[#E53935] transition-colors cursor-pointer"
                    >
                        <span>See all removal areas across Greater Manchester</span>
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Work Gallery Section -->
    <section id="recent-work" class="py-20 md:py-28 bg-white border-b border-zinc-200 scroll-mt-32 overflow-hidden relative">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.015),transparent_50%)] pointer-events-none"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-12 sm:mb-18 reveal-fade-up" id="recent-work-header-container">
                <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 max-w-2xl mx-auto leading-tight uppercase" id="recent-work-main-title">Reliable House Removal In Manchester</h2>
                <div class="h-1.5 w-16 bg-[#E53935] mt-4 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="recent-work-grid">
                <!-- Image 1 -->
                <a href="<?php echo esc_url( nr_image_url( 'van-loaded-boxes' ) ); ?>" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <?php echo nr_image( 'van-loaded-boxes', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Manchester City Centre</p>
                        <p class="text-sm font-black text-slate-900 leading-tight uppercase">Professional Packing & Loaded Removals</p>
                    </div>
                </a>

                <!-- Image 2 -->
                <a href="<?php echo esc_url( nr_image_url( 'pallet-loading-lorry' ) ); ?>" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up delay-100 hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <?php echo nr_image( 'pallet-loading-lorry', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Altrincham, Greater Manchester</p>
                        <p class="text-sm font-black text-slate-900 leading-tight uppercase">Expert Heavy-Duty Strapping & Furniture Protection</p>
                    </div>
                </a>

                <!-- Image 3 -->
                <a href="<?php echo esc_url( nr_image_url( 'black-pallet-van' ) ); ?>" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up delay-200 hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <?php echo nr_image( 'black-pallet-van', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Didsbury, Manchester</p>
                        <p class="text-sm font-black text-slate-900 leading-tight uppercase">Luton Van Interior With Secure Layout Wrapping</p>
                    </div>
                </a>

                <!-- Image 4 -->
                <a href="<?php echo esc_url( nr_image_url( 'crate-tail-lift' ) ); ?>" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <?php echo nr_image( 'crate-tail-lift', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Salford Quays, Manchester</p>
                        <p class="text-sm font-black text-slate-900 leading-tight uppercase">Transit Blankets & Secure Straps Loading</p>
                    </div>
                </a>

                <!-- Image 6 -->
                <a href="<?php echo esc_url( nr_image_url( 'wrapped-pallet-warehouse' ) ); ?>" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up delay-200 hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <?php echo nr_image( 'wrapped-pallet-warehouse', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-102', 'sizes' => 'card' ) ); ?>
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Bury, Manchester</p>
                        <p class="text-sm font-black text-slate-900 leading-tight uppercase">Delicate Bubble Wrapping & Box Organising</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Reviews: review widget from Business Settings; typed testimonials only as a fallback -->
    <?php
    get_template_part( 'partials/reviews', null, array(
        'heading'  => 'What Our Manchester Customers Say',
        'intro'    => 'Reviews from homeowners, renters and businesses we have moved across Greater Manchester.',
        'fallback' => array(
            array( 'name' => 'Sarah Townsend', 'area' => 'Stockport, Manchester', 'text' => 'Next Removals made our house move so easy. They arrived on time, wrapped everything carefully, and were done faster than we expected. Would 100% recommend to anyone moving in Manchester.' ),
            array( 'name' => 'James McArthur', 'area' => 'Salford, Manchester', 'text' => 'Had to book a same day removal at short notice. The team were brilliant. Very professional, very quick. Great price too.' ),
            array( 'name' => 'David Koris', 'area' => 'Manchester City Centre', 'text' => 'Used them for our office move in Manchester city centre. Everything arrived in perfect condition and there was zero disruption to our business. Will use again.' ),
            array( 'name' => 'Emma Leigh', 'area' => 'Bury, Manchester', 'text' => 'Absolute lifesavers for our move across Greater Manchester! They handled our bulky furniture effortlessly and structural setup was transparent. Fair pricing and brilliant communication.' ),
        ),
    ) );
    ?>

    <?php
    // Editable homepage section: the Home page's main editor content (e.g. the
    // Manchester house removals copy). Hidden while the editor is empty.
    $nr_front_content = trim( (string) get_post_field( 'post_content', get_queried_object_id() ) );
    if ( '' !== $nr_front_content ) :
        ?>
        <section id="manchester-removals" class="py-20 md:py-28 bg-white border-t border-zinc-200 scroll-mt-32">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 nr-area-prose space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
                <?php echo apply_filters( 'the_content', $nr_front_content ); // phpcs:ignore WordPress.Security.EscapeOutput -- post content, filtered by WordPress ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- FAQs Section -->
    <section id="faqs" class="py-20 md:py-28 bg-[#fcfdfd] border-t border-zinc-200 scroll-mt-32 overflow-hidden">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center space-y-3 mb-16 reveal-fade-up">
                <h2 class="text-display text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl text-slate-900 uppercase">Frequently Asked Questions</h2>
                <div class="h-1.5 w-16 bg-[#E53935] mx-auto"></div>
                <p class="text-sm text-slate-500 leading-relaxed font-semibold">Find answers to common questions about house moves, pricing structures, packing boxes, and insurance arrangements.</p>
            </div>

            <div class="space-y-4">
                <?php
                // Pages > Home > Page Heading > Homepage FAQs replaces these defaults when filled in.
                get_template_part( 'partials/faq', null, array( 'items' => nr_home_faqs( array(
                    array( 'q' => 'How do I get a fixed price for my move?', 'a' => 'Send us your move details using the quote form, or call or WhatsApp us. We check your property size, access and any packing you need, then give you one fixed written price, so there are no hidden charges and no surprises on the day.' ),
                    array( 'q' => 'Do you provide a packing service?', 'a' => 'Yes. Our team can pack your full home or just the rooms you\'d rather not deal with yourself. We use proper removal boxes, bubble wrap, and packing paper to make sure everything arrives safely. Just let us know when you get in touch and we\'ll include it in your quote.' ),
                    array( 'q' => 'Can you move us same day?', 'a' => 'In many cases, yes. We offer same day removals across Manchester when our schedule allows. The sooner you call, the better your chances of getting a slot. We\'d recommend calling before midday for same day bookings.' ),
                    array( 'q' => 'Are you fully insured?', 'a' => 'Yes. ' . esc_html( nr_business_name() ) . ' is fully insured, so your belongings are covered throughout the move. We carry goods in transit insurance and public liability cover on every job.' ),
                    array( 'q' => 'Do you cover areas outside Manchester?', 'a' => 'We cover all of Greater Manchester including Salford, Stockport, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, and Trafford. We also carry out moves to and from Preston, Liverpool, and other parts of the North West.' ),
                    array( 'q' => 'What happens if something gets damaged?', 'a' => 'It rarely happens because we take great care with every move. But if it does, our insurance covers it. We\'ll sort it out without fuss.' ),
                ) ) ) );
                ?>
            </div>

            <div class="mt-12 text-center rounded-2xl border border-zinc-200 p-6 bg-slate-50 reveal-fade-up">
                <p class="text-xs text-slate-600 font-extrabold flex items-center justify-center gap-2 uppercase tracking-wide">
                    <i data-lucide="message-circle-question" class="h-4.5 w-4.5 text-[#E53935] shrink-0"></i>
                    <span>Have a specific removal concern or booking date query?</span>
                </p>
                <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="inline-block mt-3 text-sm font-black text-[#E53935] hover:text-[#c62828] uppercase tracking-wider">Call <?php echo esc_html( nr_setting( 'phone_display' ) ); ?> for direct advice from our Manchester dispatch team →</a>
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="relative overflow-hidden bg-white py-20 text-slate-900 md:py-28 font-sans border-t border-zinc-200">
        <div class="absolute inset-x-0 bottom-0 h-1/2 bg-[radial-gradient(ellipse_at_bottom,rgba(229,57,53,0.02),transparent_70%)]"></div>
        <div class="relative mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center space-y-8 z-10">
            <div class="space-y-4 reveal-fade-up">
                <h2 class="text-display text-3xl font-black tracking-tight sm:text-5xl text-slate-955 uppercase leading-snug">Ready to Move? Get Your Free Quote Today</h2>
                <p class="mx-auto max-w-3xl text-sm leading-relaxed text-slate-600 font-semibold opacity-95">Don't leave your move to chance. <?php echo esc_html( nr_business_name() ); ?> is Manchester's trusted house removal company, and we're ready when you are. Call us now or fill in the quick quote form and we'll get back to you fast. Same day bookings welcome.</p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 max-w-xl mx-auto pt-4 relative reveal-fade-up delay-150">
                <button class="quote-trigger-btn w-full sm:w-64 h-12 rounded-full bg-[#E53935] px-8 text-center text-xs font-black text-white hover:bg-[#c62828] shadow-md hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer uppercase tracking-widest flex items-center justify-center">Get Free Quote</button>
                <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="w-full sm:w-64 h-12 inline-flex items-center justify-center gap-2.5 rounded-full border-2 border-zinc-200 bg-white px-8 text-xs font-black text-slate-800 hover:bg-slate-50 transition-all uppercase tracking-widest cursor-pointer">
                    <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
                    <span>Call Now: <?php echo esc_html( nr_setting( 'phone_display' ) ); ?></span>
                </a>
            </div>

            <div class="flex flex-wrap justify-center gap-x-8 gap-y-3 font-mono text-[9px] tracking-widest text-slate-400 font-bold uppercase pt-8 border-t border-zinc-200 reveal-fade-up delay-300">
                <span>✓ NO BOOKING DEPOSITS</span>
                <span>✓ GOODS-IN-TRANSIT INSURED</span>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
