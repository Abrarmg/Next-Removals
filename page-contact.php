<?php
/**
 * Template Name: Contact Page
 * The template for displaying the Contact page (page-contact.php)
 */

get_header(); ?>

<main class="flex-1 w-full font-sans">
    <!-- Hero Header -->
    <div class="bg-zinc-50 border-b border-zinc-200 py-16 md:py-24 relative overflow-hidden" id="contact-hero">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.05),transparent_50%)] pointer-events-none"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
            <div class="flex items-center gap-1.5 text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 rounded-full px-3 py-1 w-fit mx-auto">
                <i data-lucide="phone" class="h-4 w-4 stroke-[2.5]"></i>
                <p>Get In Touch With <?php echo esc_html( nr_business_name() ); ?></p>
            </div>
            <h1 class="text-display text-4xl sm:text-5xl lg:text-6xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
                <?php echo esc_html( nr_page_h1( 'Contact Next Removals Manchester' ) ); ?>
            </h1>
            <p class="mt-4 text-slate-650 text-sm sm:text-base font-semibold max-w-3xl leading-relaxed m-0 mx-auto font-sans">
                Have a bespoke removals requirement, an office relocation enquiry, or need to discuss an upcoming move? Our team is available 7 days a week to support you.
            </p>
        </div>
    </div>

    <!-- Main Contact Area -->
    <section class="py-20 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Contact info panel -->
                <div class="lg:col-span-5 space-y-8 text-left font-sans">
                    <div class="space-y-4">
                        <h2 class="text-display text-2xl font-black text-slate-955 uppercase tracking-tight m-0">
                            Immediate Support Channels
                        </h2>
                        <p class="text-slate-600 text-sm font-semibold leading-relaxed m-0">
                            Reach out to our logistics coordinators directly. We respond to emails within 2 hours during normal business operating hours.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <!-- Phone card -->
                        <div class="flex items-start gap-4 p-5 rounded-2xl border border-zinc-200 bg-zinc-50/50">
                            <div class="h-10 w-10 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center border border-red-100 shrink-0">
                                <i data-lucide="phone" class="h-5 w-5"></i>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[9px] font-mono font-black text-slate-500 uppercase tracking-wider block">Call Main Dispatch</span>
                                <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="text-lg font-black text-slate-955 hover:text-[#E53935] transition-colors">
                                    <?php echo esc_html( nr_setting( 'phone_display' ) ); ?>
                                </a>
                                <p class="text-xs text-slate-500 font-semibold m-0">Available <?php echo esc_html( implode( '; ', nr_opening_hours_display() ) ); ?></p>
                            </div>
                        </div>

                        <!-- Email card -->
                        <div class="flex items-start gap-4 p-5 rounded-2xl border border-zinc-200 bg-zinc-50/50">
                            <div class="h-10 w-10 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center border border-red-100 shrink-0">
                                <i data-lucide="mail" class="h-5 w-5"></i>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[9px] font-mono font-black text-slate-500 uppercase tracking-wider block">Email Support Desk</span>
                                <a href="<?php echo esc_url( nr_mailto_url() ); ?>" class="text-base font-black text-slate-955 hover:text-[#E53935] transition-colors break-all">
                                    <?php echo esc_html( nr_setting( 'email' ) ); ?>
                                </a>
                                <p class="text-xs text-slate-500 font-semibold m-0">General bookings, invoicing and insurance enquiries.</p>
                            </div>
                        </div>

                        <!-- WhatsApp card -->
                        <div class="flex items-start gap-4 p-5 rounded-2xl border border-[#25D366]/30 bg-red-50/20">
                            <div class="h-10 w-10 rounded-xl bg-red-50 text-[#25D366] flex items-center justify-center border border-[#25D366]/20 shrink-0">
                                <i data-lucide="message-square" class="h-5 w-5"></i>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[9px] font-mono font-black text-[#25D366] uppercase tracking-wider block">WhatsApp Direct Chat</span>
                                <a href="<?php echo esc_url( nr_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="text-base font-black text-slate-955 hover:text-[#25D366] transition-colors flex items-center gap-1">
                                    Send Live Message <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                                <p class="text-xs text-slate-500 font-semibold m-0">Send us photos of your bulky furniture or items for rapid pricing.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Coverage Areas summary -->
                    <div class="p-6 rounded-3xl border border-zinc-200 bg-zinc-50 space-y-4">
                        <h3 class="text-sm font-black text-slate-955 uppercase m-0 flex items-center gap-2">
                            <i data-lucide="map-pin" class="h-4.5 w-4.5 text-[#E53935]"></i>
                            Coverage Zone
                        </h3>
                        <p class="text-xs text-slate-655 font-semibold leading-relaxed m-0">
                            Our central depot is located strategically in Manchester, enabling rapid transit to Altrincham, Salford, Stockport, Bolton, Oldham, Bury, and all surrounding areas.
                        </p>
                        <a href="<?php echo esc_url(home_url('/service-areas/')); ?>" class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider text-[#E53935] hover:text-[#c62828] transition-colors">
                            Removal areas across Greater Manchester <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                <!-- Contact form block -->
                <div class="lg:col-span-7 font-sans">
                    <?php
                    get_template_part( 'partials/quote-form', null, array(
                        'wrap'          => 'none',
                        'heading_level' => 'h2',
                        'heading'       => 'Send Us Your Move Details',
                        'intro'         => 'Tell us where you are moving from and to, and we will call you back with a fixed price.',
                        'show_notes'    => true,
                    ) );
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Map representation Section -->
    <section class="h-96 w-full relative bg-zinc-100 overflow-hidden border-t border-zinc-200">
        <!-- Visual map overlay / design feel instead of empty space -->
        <div class="absolute inset-0 bg-slate-900 flex flex-col items-center justify-center text-center p-6">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:24px_24px] pointer-events-none"></div>
            <div class="absolute h-64 w-64 rounded-full bg-[#E53935]/15 blur-3xl pointer-events-none animate-pulse"></div>
            
            <div class="relative z-10 space-y-4 max-w-lg">
                <div class="h-12 w-12 rounded-full bg-white/10 text-[#E53935] border border-white/20 flex items-center justify-center mx-auto">
                    <i data-lucide="map" class="h-6 w-6"></i>
                </div>
                <h3 class="text-xl font-bold text-white uppercase tracking-tight m-0">GREATER MANCHESTER DESPATCH CENTRE</h3>
                <p class="text-xs text-zinc-400 leading-relaxed font-semibold">
                    We coordinate vehicle routes live across Manchester City Centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan and Tameside.
                </p>
                <div class="flex items-center justify-center gap-2 text-[10px] font-mono font-bold text-[#E53935] uppercase tracking-widest">
                    <span class="h-2 w-2 rounded-full bg-red-500 animate-ping"></span>
                    <span>12 vehicles active in network</span>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
