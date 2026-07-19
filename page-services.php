<?php
/**
 * Template Name: Services Page
 * The template for displaying the Services listing page (page-services.php)
 */

get_header(); ?>

<main class="flex-1 w-full font-sans">
    <!-- Hero Header -->
    <div class="bg-zinc-50 border-b border-zinc-200 py-16 md:py-24 relative overflow-hidden" id="services-hero">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.05),transparent_50%)] pointer-events-none"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
            <div class="flex items-center gap-1.5 text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 rounded-full px-3 py-1 w-fit mx-auto">
                <i data-lucide="truck" class="h-4 w-4 stroke-[2.5]"></i>
                <span>Next Removals Logistics Network</span>
            </div>
            <h1 class="text-display text-4xl sm:text-5xl lg:text-6xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
                OUR REMOVALS & LOGISTICS SERVICES
            </h1>
            <p class="mt-4 text-slate-650 text-sm sm:text-base font-semibold max-w-3xl leading-relaxed m-0 mx-auto">
                Providing standard-setting house moving, commercial relocation, professional packing, and same-day delivery services throughout Greater Manchester. Choose a service below to lock in your expert local crew.
            </p>
        </div>
    </div>

    <!-- Services Grid section -->
    <section class="py-20 md:py-28 bg-white border-b border-zinc-200">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $services = array(
                    array(
                        'id' => 'house-removals',
                        'name' => 'House Removals',
                        'icon' => 'home',
                        'image' => 'https://i.ibb.co/qF3b2Qwk/12404.jpg',
                        'desc' => 'Complete home relocations with expert packing options, heavy-duty protective covers, and dynamic route coordination. Fully insured and reliable.',
                        'link' => home_url('/house-removals-manchester/')
                    ),
                    array(
                        'id' => 'packing-services',
                        'name' => 'Packing Services',
                        'icon' => 'package',
                        'image' => 'https://i.ibb.co/sd1qywtN/18194.jpg',
                        'desc' => 'Professional full-home packing or delicate fragile-only packing. We supply double-walled cartons, bubble wrap, and built-in wardrobe hanging rails.',
                        'link' => home_url('/packing-services-manchester/')
                    ),
                    array(
                        'id' => 'commercial-moving',
                        'name' => 'Commercial Moving',
                        'icon' => 'briefcase',
                        'image' => 'https://i.ibb.co/Y75bs8gx/66036.jpg',
                        'desc' => 'Tailored business and office relocations scheduled overnight or over weekends to guarantee zero business downtime. Includes secure server crates.',
                        'link' => home_url('/commercial-moving-manchester/')
                    ),
                    array(
                        'id' => 'furniture-moving',
                        'name' => 'Furniture Removals',
                        'icon' => 'armchair',
                        'image' => 'https://i.ibb.co/qF3b2Qwk/12404.jpg',
                        'desc' => 'Specialist transport for pianos, heavy artwork, sofas, and wardrobes. Includes structural dismantling and reassembly with specialized tooling.',
                        'link' => home_url('/furniture-moving-manchester/')
                    ),
                    array(
                        'id' => 'same-day-removals',
                        'name' => 'Same Day Removals',
                        'icon' => 'zap',
                        'image' => 'https://i.ibb.co/RVLgMGn/23769.jpg',
                        'desc' => 'Rapid response, short-notice, and emergency relocation slots. Dedicated crews and vans standing by for direct immediate dispatch in Manchester.',
                        'link' => home_url('/same-day-removals-manchester/')
                    ),
                    array(
                        'id' => 'man-and-van',
                        'name' => 'Man & Van Service',
                        'icon' => 'truck',
                        'image' => 'https://i.ibb.co/vCxFqRKf/image.png',
                        'desc' => 'Affordable and flexible moving vans for smaller flats, student relocations, single item pickups, and commercial freight distribution networks.',
                        'link' => home_url('/man-and-van-manchester/')
                    )
                );
                foreach ($services as $srv) : ?>
                    <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] hover:shadow-lg transition-all duration-250 h-full">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                            <img 
                              src="<?php echo esc_url($srv['image']); ?>"
                              alt="Professional <?php echo esc_attr($srv['name']); ?> in Manchester"
                              class="w-full h-full object-cover pointer-events-none transition-transform duration-500 ease-out group-hover:scale-105"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none"></div>
                        </div>

                        <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                            <div class="space-y-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all duration-300 group-hover:scale-105 group-hover:bg-red-100">
                                        <i data-lucide="<?php echo esc_attr($srv['icon']); ?>" class="h-5 w-5"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-950 tracking-tight leading-snug uppercase">
                                        <?php echo esc_html($srv['name']); ?>
                                    </h3>
                                </div>
                                <p class="text-slate-600 text-sm leading-relaxed font-semibold">
                                    <?php echo esc_html($srv['desc']); ?>
                                </p>
                            </div>

                            <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                                <a href="<?php echo esc_url($srv['link']); ?>" class="group/btnLink inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-slate-950 hover:text-[#E53935] transition-colors duration-200">
                                    <span>Learn More</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1 text-[#E53935]"></i>
                                </a>
                                <button class="quote-trigger-btn inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                    <span>Book Now</span>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Trust indicators section -->
    <section class="py-20 bg-zinc-50 border-b border-zinc-200">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                <div class="space-y-3">
                    <div class="h-12 w-12 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center border border-red-100">
                        <i data-lucide="shield-check" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-950 uppercase">£10M Public Liability</h3>
                    <p class="text-slate-600 text-sm font-semibold leading-relaxed">
                        Comprehensive Goods in Transit protection and public liability insurances are active on every single removal route we operate.
                    </p>
                </div>
                <div class="space-y-3">
                    <div class="h-12 w-12 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center border border-red-100">
                        <i data-lucide="star" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-950 uppercase">5-Star Customer Rating</h3>
                    <p class="text-slate-600 text-sm font-semibold leading-relaxed">
                        Highly recommended by families and businesses across Greater Manchester for our extreme care, punctuality, and hard work.
                    </p>
                </div>
                <div class="space-y-3">
                    <div class="h-12 w-12 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center border border-red-100">
                        <i data-lucide="badge-pound-sign" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-950 uppercase">No Hidden Surcharges</h3>
                    <p class="text-slate-600 text-sm font-semibold leading-relaxed">
                        The price we estimate and confirm is the exact price you pay. We don't sneak in fuel surcharges, stairs fees, or key wait delays.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom high impact CTA -->
    <section class="py-20 bg-white">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="p-8 sm:p-14 border-2 border-slate-950 bg-slate-950 rounded-[36px] text-center space-y-6 relative overflow-hidden" id="services-quote-cta">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.15),transparent_50%)] pointer-events-none animate-pulse"></div>
                
                <div class="max-w-2xl mx-auto relative z-10 space-y-4">
                    <span class="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-500/10 border border-[#E53935]/30 px-3.5 py-1.5 rounded-full inline-block select-none">
                        GET YOUR FREE FIXED ESTIMATE
                    </span>
                    <h2 class="text-display text-3xl sm:text-4xl lg:text-5xl font-black text-white uppercase tracking-tight leading-tight m-0">
                        Ready to Schedule Your Move?
                    </h2>
                    <p class="text-zinc-400 text-xs sm:text-sm leading-relaxed font-semibold">
                        Lock in a transparent, fixed-price removals estimate in less than 2 minutes. Our professional crews are fully equipped, insured, and ready to make your moving day stress-free.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                        <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-white hover:text-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-105">
                            <i data-lucide="truck" class="h-4.5 w-4.5"></i>
                            <span>Get Free Quote</span>
                        </button>
                        <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full border-2 border-zinc-700 bg-transparent hover:bg-zinc-800 text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 text-center transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
                            <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
                            <span>Call Main Dispatch</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
