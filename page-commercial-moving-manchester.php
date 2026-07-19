<?php
/**
 * Template Name: Commercial Moving
 * The template for displaying the Commercial Moving page (page-commercial-moving.php)
 */

get_header(); ?>

<main class="flex-1 w-full">
    <div class="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="commercial-moving-page-root">
      
      <!-- Design-packed subtle blueprint background overlays -->
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none"></div>
      <div class="absolute bottom-1/3 right-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.01),transparent_50%)] pointer-events-none"></div>

      <!-- Hero Breadcrumb Header block -->
      <div class="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="commercial-hero-bar">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 class="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                Commercial Moving Manchester
              </h1>
              <p class="text-sm font-semibold text-slate-500 mt-2">
                Office Relocations & Commercial Fleet Transit mapped with precision
              </p>
            </div>
            <div class="flex items-center gap-2.5 text-xs font-bold text-slate-500">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#E53935] transition-colors cursor-pointer">
                Home
              </a>
              <span>/</span>
              <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="hover:text-[#E53935] transition-colors cursor-pointer">
                Services
              </a>
              <span>/</span>
              <span class="text-slate-950">Commercial Moving</span>
            </div>
          </div>
        </div>
      </div>

      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Lead Split Section: Title H1 & Interactive Side Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start mb-24" id="commercial-intro-grid">
          <div class="lg:col-span-7 space-y-6 text-left">
            <span class="inline-flex h-2 w-16 rounded-full bg-[#E53935]"></span>
            <h2 class="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-955 leading-tight uppercase mt-0">
              Office Removals with Minimal Downtime
            </h2>

            <p class="text-base sm:text-lg text-slate-900 font-bold leading-relaxed">
              When your business moves, every hour of downtime costs money. That’s the part most removal companies don’t really understand — but it’s the first thing we think about.
            </p>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              Next Removals provides commercial moving and office relocation services across Manchester and Greater Manchester. We work around your business hours, move over weekends where needed, and get your office operational in its new space as quickly as possible. To make sure all your delicate equipment and archives are secure, you can combine this with our <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">professional packing service Manchester</a>. If you're relocating a corporate outpost across Greater Manchester boroughs, check our active <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">areas we cover</a>.
            </p>

            <p class="text-slate-600 text-sm leading-relaxed font-sans">
              Whether you’re relocating a small team of 5 or a multi-floor office, we plan every stage around your schedule — not ours. We strictly adhere to corporate safety rules and encourage businesses to brief staff on the <a href="https://www.hse.gov.uk/pubns/indg143.pdf" target="_blank" rel="noopener noreferrer" class="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5">HSE guidelines on safe manual handling at work</a> during moving preparations.
            </p>

            <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 cursor-pointer">
                Get Free Quote
              </button>
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full border border-zinc-200 bg-zinc-50 hover:bg-zinc-100 text-slate-900 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2">
                <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
                <span>CALL US</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-5" id="commercial-hero-visual-card">
            <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md">
              <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                <img src="https://i.ibb.co/Y75bs8gx/66036.jpg" alt="Professional loaders relocating furniture and desktop IT equipment for corporate office move in Manchester" title="Commercial Office Moving Service - Next Removals" loading="lazy" class="w-full h-full object-cover" />
                <div class="absolute top-4 left-4 bg-[#E53935] text-white font-sans text-[9px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none">
                  LTD REMOVAL BUSINESS
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- What We Handle Section -->
        <div class="py-16 border-t border-zinc-200 mb-24" id="what-we-handle-section">
          <div class="max-w-3xl text-left mb-12">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              What We Handle
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2">
              We carry out a full range of commercial and office removal services across the North West.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left">
            <div class="p-6 rounded-2xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="text-[9px] font-mono font-black text-zinc-400 uppercase tracking-wider block font-sans">OPERATION 01</span>
                  <span class="text-[9px] font-mono font-black text-slate-950 uppercase tracking-wider px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-sans">Scale agnostic</span>
                </div>
                <h3 class="font-sans text-sm font-black text-slate-950 uppercase tracking-tight leading-snug">Office Removals</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Full office relocations of any size. Desks, chairs, filing cabinets, IT equipment, server hardware, meeting room furniture — all moved carefully, labelled, and set up in your new space ready to go.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="text-[9px] font-mono font-black text-zinc-400 uppercase tracking-wider block font-sans">OPERATION 02</span>
                  <span class="text-[9px] font-mono font-black text-slate-950 uppercase tracking-wider px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-sans">Zero friction</span>
                </div>
                <h3 class="font-sans text-sm font-black text-slate-955 uppercase tracking-tight leading-snug">Retail and Shop Moves</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Moving a retail unit, shop, or showroom across Manchester. We understand the urgency of getting you trading again and work to your timeline.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="text-[9px] font-mono font-black text-zinc-400 uppercase tracking-wider block font-sans">OPERATION 03</span>
                  <span class="text-[9px] font-mono font-black text-slate-950 uppercase tracking-wider px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-sans">Heavy transit</span>
                </div>
                <h3 class="font-sans text-sm font-black text-slate-950 uppercase tracking-tight leading-snug">Warehouse and Industrial Moves</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Racking, heavy equipment, workshop machinery, and stock. Larger commercial moves handled with the right vehicles and crew.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="text-[9px] font-mono font-black text-zinc-400 uppercase tracking-wider block font-sans">OPERATION 04</span>
                  <span class="text-[9px] font-mono font-black text-slate-950 uppercase tracking-wider px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-sans">Critical tech</span>
                </div>
                <h3 class="font-sans text-sm font-black text-slate-955 uppercase tracking-tight leading-snug">IT and Equipment Relocation</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Computers, monitors, printers, and server equipment handled with care. We use anti-static wrapping and padded transport crates for sensitive hardware.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="text-[9px] font-mono font-black text-zinc-400 uppercase tracking-wider block font-sans">OPERATION 05</span>
                  <span class="text-[9px] font-mono font-black text-slate-950 uppercase tracking-wider px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-sans">In-house shift</span>
                </div>
                <h3 class="font-sans text-sm font-black text-slate-955 uppercase tracking-tight leading-snug">Internal Office Moves</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Not moving premises — just reconfiguring? We can move furniture and equipment between floors or between rooms within your existing building.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="text-[9px] font-mono font-black text-zinc-400 uppercase tracking-wider block font-sans">OPERATION 06</span>
                  <span class="text-[9px] font-mono font-black text-slate-950 uppercase tracking-wider px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-sans">Anti-disruption</span>
                </div>
                <h3 class="font-sans text-sm font-black text-slate-950 uppercase tracking-tight leading-snug">Out-of-Hours and Weekend Moves</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">We carry out office moves overnight, at weekends, and on bank holidays so your team walks in Monday morning and gets straight to work.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Why Businesses Select Us Grid -->
        <div class="py-16 border-t border-zinc-200 mb-24 text-left" id="corporate-benefits-section">
          <div class="max-w-3xl mb-12">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              Why Businesses in Manchester Choose Next Removals
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2">
              We focus on structure, asset security, and timeline precision.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="p-6 rounded-2xl border border-zinc-200 hover:border-[#E53935]/40 transition-all space-y-4">
              <div class="h-9 w-9 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
              </div>
              <div class="space-y-2">
                <h3 class="font-sans text-sm font-black text-slate-950 uppercase mt-0 leading-tight">We work around your hours</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Evening, overnight, weekend, and bank holiday moves are standard for us. Your staff shouldn't arrive Monday to a half-moved office.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 hover:border-[#E53935]/40 transition-all space-y-4">
              <div class="h-9 w-9 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
              </div>
              <div class="space-y-2">
                <h3 class="font-sans text-sm font-black text-slate-955 uppercase mt-0 leading-tight">We understand IT moves</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Computers, monitors, and server hardware need more than bubble wrap. We use anti-static packaging and padded transport crates, and we coordinate with your IT team.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 hover:border-[#E53935]/40 transition-all space-y-4">
              <div class="h-9 w-9 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
              </div>
              <div class="space-y-2">
                <h3 class="font-sans text-sm font-black text-slate-950 uppercase mt-0 leading-tight">Fixed, written quotes</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">No hourly rates that inflate when the job takes longer than expected. You get a fixed price before the move, and that's what you pay.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 hover:border-[#E53935]/40 transition-all space-y-4">
              <div class="h-9 w-9 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
              </div>
              <div class="space-y-2">
                <h3 class="font-sans text-sm font-black text-slate-955 uppercase mt-0 leading-tight">Fully insured on every job</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Goods in transit insurance and public liability cover on all commercial moves. Your equipment and your premises are protected.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 hover:border-[#E53935]/40 transition-all space-y-4">
              <div class="h-9 w-9 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
              </div>
              <div class="space-y-2">
                <h3 class="font-sans text-sm font-black text-slate-950 uppercase mt-0 leading-tight">No subcontractors</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Our team, every time. Not agency staff brought in for the day. People who know how to handle an office move properly.</p>
              </div>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 hover:border-[#E53935]/40 transition-all space-y-4">
              <div class="h-9 w-9 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
              </div>
              <div class="space-y-2">
                <h3 class="font-sans text-sm font-black text-slate-955 uppercase mt-0 leading-tight">Discreet and professional</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">We understand that some business moves are commercially sensitive. Our team is briefed accordingly and conducts every move professionally.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Regional Geographic Coverage block -->
        <div class="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="commercial-areas-coverage">
          <h2 class="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0">
            Areas We Cover for Commercial Moves
          </h2>
          <p class="text-xs sm:text-sm text-slate-500 font-black leading-relaxed mt-2 mb-8 uppercase tracking-wide font-sans">
            We carry out office removals and commercial moves across Manchester and Greater Manchester, including:
          </p>

          <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-3 select-none">
            <?php 
            $comm_areas = array('Manchester City Centre', 'Salford Quays', 'MediaCityUK', 'Spinningfields', 'Deansgate', 'Ancoats', 'Piccadilly', 'Stockport', 'Trafford Park', 'Oldham', 'Bolton', 'Bury', 'Rochdale', 'Wigan');
            foreach ($comm_areas as $area) : ?>
              <div class="p-3 text-[10px] font-black uppercase text-slate-700 bg-zinc-50 border border-zinc-200 hover:border-[#E53935]/40 hover:bg-white rounded-xl transition-all cursor-default text-center">
                <?php echo esc_html($area); ?>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="mt-8 text-xs text-slate-500 font-semibold pl-1.5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 font-sans">
            <p>We also handle commercial moves across the wider North West — Preston, Liverpool, Leeds, and beyond.</p>
            <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="inline-flex items-center gap-1 text-xs font-black uppercase tracking-widest text-[#E53935] hover:text-red-700 whitespace-nowrap cursor-pointer shrink-0">
              <span>View General Area Coverage Maps</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
          </div>
        </div>

        <!-- FAQ Area -->
        <div class="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="commercial-faqs-section">
          <div class="max-w-2xl text-left mb-10">
            <h2 class="text-display text-xl sm:text-2xl font-black text-slate-955 uppercase mt-0">
              Frequently Asked Questions — Commercial Moving Manchester
            </h2>
          </div>

          <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-955 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q1:</span>
                  <span>Can you move our office over a weekend so we don't lose working days?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Yes. Weekend and out-of-hours moves are one of our most common commercial requests. We carry out the full move on Saturday and Sunday so your team arrives Monday morning to a fully operational office.
                </div>
              </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-950 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q2:</span>
                  <span>How far in advance should we book an office move?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  For most office moves, 4 to 6 weeks ahead gives us enough time to plan properly. For larger or more complex relocations — multiple floors, server rooms, large teams — 8 to 12 weeks is better. Contact us as soon as you have a confirmed move date.
                </div>
              </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-955 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q3:</span>
                  <span>Do you pack the office as well as move it?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Yes. We can handle the full pack, or supply labelled crates for your staff to pack their own desk contents. We take care of all furniture, IT equipment, and shared spaces ourselves.
                </div>
              </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-950 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q4:</span>
                  <span>Can you dismantle and reassemble office furniture?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Yes. Desks, workstations, shelving units, and modular furniture are all dismantled by our team before the move and reassembled in the new space.
                </div>
              </div>
            </div>

            <!-- FAQ 5 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-955 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q5:</span>
                  <span>Is our office equipment covered by insurance during the move?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Yes. All commercial moves are covered by our goods in transit insurance and public liability cover. We can provide details of cover when you request your quote.
                </div>
              </div>
            </div>

            <!-- FAQ 6 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-950 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q6:</span>
                  <span>We're moving sensitive documents and confidential files. How do you handle these?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Confidential documents are transported in sealed, labelled security boxes and handled only by our crew. We can also arrange shredding for any documents you want to dispose of before the move.
                </div>
              </div>
            </div>

            <!-- FAQ 7 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-955 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q7:</span>
                  <span>Can you move us if we only have a few days' notice?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  We'll do our best. Short-notice commercial moves are harder to plan well, but if we have availability we'll make it work. Call us directly so we can assess what's possible.
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- High impact commercial conversion banner -->
        <div class="p-10 sm:p-14 lg:p-16 rounded-3xl bg-slate-950 text-white relative overflow-hidden text-center" id="commercial-closing-cta">
          <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:16px_16px] pointer-events-none"></div>
          <div class="absolute h-96 w-96 -top-48 -right-48 rounded-full bg-[#E53935]/5 blur-3xl pointer-events-none"></div>
          
          <div class="relative z-10 max-w-2xl mx-auto space-y-6">
            <h2 class="text-display text-2xl sm:text-3xl lg:text-[38px] font-black text-white uppercase tracking-tight leading-none mt-0">
              Ready to Plan Your Manchester Office Move?
            </h2>
            <p class="text-zinc-400 text-xs sm:text-sm font-semibold leading-relaxed max-w-lg mx-auto font-sans">
              Tell us about your move — office size, location, timeline, and any specialist requirements. We'll come back to you with a detailed, fixed-price quote and a clear plan. No obligation. Fast response. Weekend slots available.
            </p>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-4">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 cursor-pointer">
                Get Free Quote
              </button>
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full border border-zinc-700 bg-slate-900 hover:bg-slate-800 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2">
                <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
                <span>CALL US</span>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
</main>

<?php get_footer(); ?>
