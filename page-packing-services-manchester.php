<?php
/**
 * Template Name: Packing Services
 * The template for displaying the Packing Services page (page-packing-services.php)
 */

get_header(); ?>

<main class="flex-1 w-full">
    <div class="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="packing-services-page-root">
      
      <!-- Background radial overlays -->
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.02),transparent_50%)] pointer-events-none"></div>
      <div class="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.01),transparent_50%)] pointer-events-none"></div>

      <!-- Hero Breadcrumb Area -->
      <div class="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="service-hero-bar">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 class="text-display text-2xl sm:text-3xl md:text-[40px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                Packing Services Manchester
              </h1>
              <p class="text-sm font-semibold text-slate-500 mt-2">
                Professional, Fully Insured Residential Packing Specialists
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
              <span class="text-slate-950">Packing Services</span>
            </div>
          </div>
        </div>
      </div>

      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- H1 Heading Block & Content -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start mb-24" id="service-intro-grid">
          
          <div class="lg:col-span-7 space-y-6 text-left">
            <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-955 leading-tight uppercase">
              Professional, Fully Insured House Packing
            </h2>

            <div class="h-1 bg-[#E53935] w-20 rounded-full animate-pulse"></div>

            <p class="text-base sm:text-lg text-slate-900 font-bold leading-relaxed">
              Packing is the part most people dread. It takes far longer than you expect, one wrong box means broken plates, and it has to happen while you're still living in the house.
            </p>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              Our professional packing service takes all of that off your plate. Next Removals provides full and partial packing services across Manchester and Greater Manchester. We bring everything — the boxes, the bubble wrap, the tape, the paper — and we pack your home properly so nothing gets damaged when we execute your <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">house removals in Manchester</a>.
            </p>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-sans">
              Add packing to your removal booking or book it as a standalone service. If you're currently preparing for a move, check out our full list of <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">areas we serve</a>. To keep your mail organized during the move, we also suggest setting up the <a href="https://www.royalmail.com/personal/receiving-mail/redirection" target="_blank" rel="noopener noreferrer" class="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5">Royal Mail Change of Address redirection service</a> prior to your moving day.
            </p>

            <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15">
                Get Free Quote
              </button>
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full border border-zinc-200 bg-zinc-50 hover:bg-zinc-100 text-slate-900 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2">
                <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
                <span>Call +44 7345 889207</span>
              </a>
            </div>
          </div>

          <!-- High Context Visual Column -->
          <div class="lg:col-span-5" id="service-side-card">
            <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md">
              <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                <img src="https://i.ibb.co/sd1qywtN/18194.jpg" alt="Stack of cardboard moving boxes professionally packed and taped for Manchester residential moves" title="Professional Packing and Secure Storage Boxes - Next Removals" loading="lazy" class="w-full h-full object-cover" />
                <div class="absolute top-4 left-4 bg-slate-955 text-white font-sans text-[9px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none">
                  MANCHESTER SERVICE
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Packing Service Levels Grid -->
        <div class="py-16 border-t border-zinc-200 mb-24" id="packing-options-section">
          <div class="max-w-3xl text-left mb-12">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              Our Packing Service Options
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2.5">
              We offer three levels of packing service depending on how much help you need, plus a standalone materials supply option.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
            <div class="p-6 sm:p-8 rounded-3xl border border-zinc-200 bg-white hover:border-[#E53935]/60 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-4">
                <div class="flex items-start justify-between">
                  <div>
                    <h3 class="font-sans text-lg sm:text-xl font-black text-slate-950 uppercase leading-tight">Full Packing Service</h3>
                    <p class="text-xs text-[#E53935] font-black tracking-wide uppercase mt-1">Effortless, seamless moving day experience</p>
                  </div>
                  <span class="text-xs font-mono font-bold bg-zinc-100 text-slate-900 px-3 py-1.5 rounded-lg shrink-0">From £249</span>
                </div>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">We pack everything. Every room, every shelf, every drawer. You carry on with your day while our team works through your home methodically. We label every box clearly by room so unpacking at the other end is straightforward. This is the option if you want moving day to feel effortless.</p>
              </div>
            </div>

            <div class="p-6 sm:p-8 rounded-3xl border border-zinc-200 bg-white hover:border-[#E53935]/60 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-4">
                <div class="flex items-start justify-between">
                  <div>
                    <h3 class="font-sans text-lg sm:text-xl font-black text-slate-955 uppercase leading-tight">Part Packing Service</h3>
                    <p class="text-xs text-[#E53935] font-black tracking-wide uppercase mt-1">A balanced blend of saving money & structural safety</p>
                  </div>
                  <span class="text-xs font-mono font-bold bg-zinc-100 text-slate-900 px-3 py-1.5 rounded-lg shrink-0">From £149</span>
                </div>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">You handle the easy stuff — clothes, books, bedding — and we take care of the items that need proper attention. Kitchen contents, glassware, china, artwork, electronics. The things that are most likely to get damaged if they're not packed correctly. A popular choice that saves money while protecting what matters most.</p>
              </div>
            </div>

            <div class="p-6 sm:p-8 rounded-3xl border border-zinc-200 bg-white hover:border-[#E53935]/60 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-4">
                <div class="flex items-start justify-between">
                  <div>
                    <h3 class="font-sans text-lg sm:text-xl font-black text-slate-950 uppercase leading-tight">Fragile-Only Packing</h3>
                    <p class="text-xs text-[#E53935] font-black tracking-wide uppercase mt-1">Dedicated security for your delicate valuables</p>
                  </div>
                  <span class="text-xs font-mono font-bold bg-zinc-100 text-slate-900 px-3 py-1.5 rounded-lg shrink-0">From £99</span>
                </div>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">Just the breakables. We come in and wrap and pack everything fragile — ornaments, wine glasses, mirrors, picture frames — and leave everything else for you. Ideal if you're mostly packed but worried about the delicate items.</p>
              </div>
            </div>

            <div class="p-6 sm:p-8 rounded-3xl border border-zinc-200 bg-white hover:border-[#E53935]/60 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-4">
                <div class="flex items-start justify-between">
                  <div>
                    <h3 class="font-sans text-lg sm:text-xl font-black text-slate-955 uppercase leading-tight">Packing Materials Supply</h3>
                    <p class="text-xs text-[#E53935] font-black tracking-wide uppercase mt-1">Premium industry-grade moving supplies delivered hot</p>
                  </div>
                  <span class="text-xs font-mono font-bold bg-zinc-100 text-slate-900 px-3 py-1.5 rounded-lg shrink-0">Ask for quote</span>
                </div>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">Prefer to pack yourself? We supply professional-grade boxes, bubble wrap, packing paper, and tape — delivered directly to your door before your move.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- What We Pack and How Section -->
        <div class="mb-24 py-16 border-t border-zinc-200 text-left" id="what-we-pack-section">
          <div class="max-w-3xl mb-12">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              What We Pack and How We Do It
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2.5">
              Our team is trained in professional packing methods. That means more than putting things in boxes.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="p-6 rounded-2xl bg-zinc-50 border border-zinc-200 space-y-4 flex flex-col justify-between">
              <div class="space-y-2">
                <span class="text-[10px] font-mono font-black text-zinc-400 uppercase tracking-widest block">MODULE 01</span>
                <h3 class="font-sans text-sm font-black text-slate-950 uppercase tracking-tight leading-snug">Kitchen and Glassware</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Glasses and crockery get individually wrapped in packing paper and cushioned in double-walled boxes. Plates are packed vertically, not flat.</p>
              </div>
              <div class="pt-3 border-t border-zinc-200/60 flex items-start gap-1.5 text-[10px] text-zinc-500 font-bold italic">
                <i data-lucide="info" class="h-3.5 w-3.5 text-[#E53935] shrink-0 mt-0.5"></i>
                <span>Vertically supported plates distributes impact better than flat-stacking.</span>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 border border-zinc-200 space-y-4 flex flex-col justify-between">
              <div class="space-y-2">
                <span class="text-[10px] font-mono font-black text-zinc-400 uppercase tracking-widest block">MODULE 02</span>
                <h3 class="font-sans text-sm font-black text-slate-955 uppercase tracking-tight leading-snug">Fragile Ornaments and Artwork</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Wrapped in bubble wrap, boxed securely, clearly labelled FRAGILE. Nothing loose, nothing rattling.</p>
              </div>
              <div class="pt-3 border-t border-zinc-200/60 flex items-start gap-1.5 text-[10px] text-zinc-500 font-bold italic">
                <i data-lucide="info" class="h-3.5 w-3.5 text-[#E53935] shrink-0 mt-0.5"></i>
                <span>We use thick-grade paper lining to fill empty spaces.</span>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 border border-zinc-200 space-y-4 flex flex-col justify-between">
              <div class="space-y-2">
                <span class="text-[10px] font-mono font-black text-zinc-400 uppercase tracking-widest block">MODULE 03</span>
                <h3 class="font-sans text-sm font-black text-slate-950 uppercase tracking-tight leading-snug">Electronics</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Screens and devices wrapped in anti-static bubble wrap. Where original boxes are unavailable, we use purpose-sized cartons.</p>
              </div>
              <div class="pt-3 border-t border-zinc-200/60 flex items-start gap-1.5 text-[10px] text-zinc-500 font-bold italic">
                <i data-lucide="info" class="h-3.5 w-3.5 text-[#E53935] shrink-0 mt-0.5"></i>
                <span>Static discharges can damage high-end components in transit.</span>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 border border-zinc-200 space-y-4 flex flex-col justify-between">
              <div class="space-y-2">
                <span class="text-[10px] font-mono font-black text-zinc-400 uppercase tracking-widest block">MODULE 04</span>
                <h3 class="font-sans text-sm font-black text-slate-955 uppercase tracking-tight leading-snug">Clothing and Soft Furnishings</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Wardrobe boxes for hanging clothes so they travel wrinkle-free. Bedding in large, sealed bags.</p>
              </div>
              <div class="pt-3 border-t border-zinc-200/60 flex items-start gap-1.5 text-[10px] text-zinc-500 font-bold italic">
                <i data-lucide="info" class="h-3.5 w-3.5 text-[#E53935] shrink-0 mt-0.5"></i>
                <span>We seal fabrics to block outer storage dust.</span>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 border border-zinc-200 space-y-4 flex flex-col justify-between">
              <div class="space-y-2">
                <span class="text-[10px] font-mono font-black text-zinc-400 uppercase tracking-widest block">MODULE 05</span>
                <h3 class="font-sans text-sm font-black text-slate-950 uppercase tracking-tight leading-snug">Furniture Protection</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Wrapped in furniture blankets before it moves. Flat-pack items dismantled and re-wrapped for transit if needed.</p>
              </div>
              <div class="pt-3 border-t border-zinc-200/60 flex items-start gap-1.5 text-[10px] text-zinc-500 font-bold italic">
                <i data-lucide="info" class="h-3.5 w-3.5 text-[#E53935] shrink-0 mt-0.5"></i>
                <span>Blanket wrapping prevents cosmetic frame chipping.</span>
              </div>
            </div>

            <div class="p-6 rounded-2xl bg-zinc-50 border border-zinc-200 space-y-4 flex flex-col justify-between">
              <div class="space-y-2">
                <span class="text-[10px] font-mono font-black text-zinc-400 uppercase tracking-widest block">MODULE 06</span>
                <h3 class="font-sans text-sm font-black text-slate-955 uppercase tracking-tight leading-snug">Books and Heavy Items</h3>
                <p class="text-xs text-slate-600 font-semibold leading-relaxed">Small, sturdy boxes only. Properly filled and sealed to prevent collapse.</p>
              </div>
              <div class="pt-3 border-t border-zinc-200/60 flex items-start gap-1.5 text-[10px] text-zinc-500 font-bold italic">
                <i data-lucide="info" class="h-3.5 w-3.5 text-[#E53935] shrink-0 mt-0.5"></i>
                <span>Never overfill large cartons with heavy paperbacks.</span>
              </div>
            </div>
          </div>
          <p class="mt-8 text-xs text-slate-500 font-semibold max-w-2xl text-left bg-zinc-50 border border-zinc-200 p-4 rounded-xl leading-relaxed font-sans">
            Every box we pack gets labelled with its contents and its destination room. That makes the unpack at your new home far faster and less chaotic.
          </p>
        </div>

        <!-- Pricing Cost Detail section -->
        <div class="max-w-4xl mx-auto mb-24 py-16 border-t border-b border-zinc-200 text-left" id="packing-pricing-section">
          <div class="space-y-6">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              How Much Does a Packing Service Cost in Manchester?
            </h2>
            <p class="text-slate-600 text-sm leading-relaxed font-semibold">
              Packing is charged in addition to your removal. The cost depends on the size of your home and which level of packing you choose.
            </p>
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <div class="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                  <i data-lucide="check" class="h-4 w-4 stroke-[3]"></i>
                </div>
                <p class="text-xs sm:text-sm text-slate-700 font-semibold">
                  <strong>All materials included:</strong> There are no separate charges for boxes, tape, or bubble wrap — it's all in your quote.
                </p>
              </div>
              <div class="flex items-start gap-3">
                <div class="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                  <i data-lucide="check" class="h-4 w-4 stroke-[3]"></i>
                </div>
                <p class="text-xs sm:text-sm text-slate-700 font-semibold">
                  <strong>Locked-in upfront rate:</strong> We give you a fixed price before we start, so you know exactly what you're paying.
                </p>
              </div>
            </div>

            <div class="pt-4">
              <button class="quote-trigger-btn rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 cursor-pointer">
                Get Free Quote
              </button>
            </div>
          </div>
        </div>

        <!-- Why Professional Packing is Worth It Section -->
        <div class="mb-24 py-16 text-left" id="service-value-section">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-7 space-y-6">
              <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-955 uppercase mt-0">
                Why Professional Packing is Worth It
              </h2>
              
              <div class="h-1 bg-[#E53935] w-20 rounded-full"></div>

              <p class="text-slate-700 text-sm sm:text-base font-semibold leading-relaxed">
                Most people underestimate how long packing takes. A three-bedroom house can take 15 to 20 hours to pack properly if you're doing it yourself — spread across evenings and weekends while you're still living in it.
              </p>

              <p class="text-slate-600 text-sm leading-relaxed">
                Our professional team can pack the same home in a fraction of the time. And because we do this every day, we pack more securely than most people would themselves.
              </p>

              <p class="text-slate-600 text-sm leading-relaxed">
                There's also an insurance angle worth knowing: if items are professionally packed by the removal company, they're covered under our goods in transit insurance. If you pack your own items and something breaks, that coverage can be limited. Packing with us gives your belongings proper protection from start to finish.
              </p>
            </div>

            <div class="lg:col-span-5 bg-[#E53935]/5 border border-red-150 rounded-3xl p-6 sm:p-8 text-left space-y-6">
              <h3 class="font-sans text-sm font-black text-slate-950 uppercase tracking-tight flex items-center gap-2">
                <i data-lucide="shield-alert" class="h-5 w-5 text-[#E53935]"></i>
                Risks of Self-Packing
              </h3>
              <p class="text-xs text-slate-600 font-semibold leading-relaxed">
                A few other things that are easy to get wrong when packing yourself, completely avoided by choosing our professional pack team:
              </p>
              <ul class="space-y-3 font-semibold text-xs text-slate-700">
                <li class="flex items-start gap-2.5">
                  <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E53935] text-white text-[9px] font-black">1</span>
                  <span class="leading-normal">Boxes too heavy to lift safely</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E53935] text-white text-[9px] font-black">2</span>
                  <span class="leading-normal">Fragile items packed flat or without enough cushioning</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E53935] text-white text-[9px] font-black">3</span>
                  <span class="leading-normal">Unlabelled boxes that make unpacking a nightmare</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E53935] text-white text-[9px] font-black">4</span>
                  <span class="leading-normal">Items that should be dismantled left assembled — and damaged in transit</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E53935] text-white text-[9px] font-black">5</span>
                  <span class="leading-normal">Running out of materials on the night before the move</span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Regional Coverage section -->
        <div class="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="packing-coverage-section">
          <h2 class="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0">
            Areas We Cover for Professional Packing
          </h2>
          <p class="text-xs sm:text-sm text-slate-500 font-black leading-relaxed mt-2.5 max-w-2xl mb-8 font-sans">
            We provide packing services across Manchester and Greater Manchester, including:
          </p>

          <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 select-none">
            <?php 
            $areas = array('Manchester', 'Salford', 'Stockport', 'Trafford', 'Oldham', 'Bolton', 'Rochdale', 'Bury', 'Wigan', 'Tameside', 'Altrincham', 'Chorlton', 'Didsbury', 'Fallowfield', 'Ancoats', 'Sale', 'Stretford');
            foreach ($areas as $area) : ?>
              <div class="p-3 text-xs font-black uppercase text-slate-700 bg-zinc-50 border border-zinc-200 hover:border-[#E53935]/40 hover:bg-white rounded-xl transition-all cursor-default text-center">
                <?php echo esc_html($area); ?>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="mt-8 pt-6 border-t border-zinc-200 text-left font-sans">
            <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-[#E53935] hover:text-red-700 transition-colors cursor-pointer">
              <span>View All Greater Manchester Coverage</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
          </div>
        </div>

        <!-- Related Services links -->
        <div class="mb-24 text-left" id="service-related-packing">
          <h2 class="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0 mb-8">
            Related Removals Services
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="p-6 text-left border border-zinc-200 hover:border-[#E53935] duration-250 transition-colors rounded-2xl group w-full bg-white flex flex-col justify-between items-start gap-4">
              <div class="space-y-1.5">
                <h3 class="font-sans text-xs font-black uppercase tracking-wider text-slate-955 group-hover:text-[#E53935] transition-colors">House Removals</h3>
                <p class="text-xs text-slate-500 font-semibold">Full house moves handled from start to finish.</p>
              </div>
              <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase text-slate-950 group-hover:text-[#E53935]">
                <span>View Details</span>
                <i data-lucide="arrow-right" class="h-3 w-3 group-hover:translate-x-1 duration-200 transition-transform"></i>
              </a>
            </div>

            <div class="p-6 text-left border border-zinc-200 hover:border-[#E53935] duration-250 transition-colors rounded-2xl group w-full bg-white flex flex-col justify-between items-start gap-4">
              <div class="space-y-1.5">
                <h3 class="font-sans text-xs font-black uppercase tracking-wider text-slate-950 group-hover:text-[#E53935] transition-colors">Same Day Removals</h3>
                <p class="text-xs text-slate-500 font-semibold">Urgent or last-minute moves across Manchester.</p>
              </div>
              <a href="<?php echo esc_url( home_url( '/same-day-removals-manchester/' ) ); ?>" class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase text-slate-955 group-hover:text-[#E53935]">
                <span>View Details</span>
                <i data-lucide="arrow-right" class="h-3 w-3 group-hover:translate-x-1 duration-200 transition-transform"></i>
              </a>
            </div>

            <div class="p-6 text-left border border-zinc-200 hover:border-[#E53935] duration-250 transition-colors rounded-2xl group w-full bg-white flex flex-col justify-between items-start gap-4">
              <div class="space-y-1.5">
                <h3 class="font-sans text-xs font-black uppercase tracking-wider text-slate-950 group-hover:text-[#E53935] transition-colors">Man & Van</h3>
                <p class="text-xs text-slate-500 font-semibold">Smaller moves and single-item collections.</p>
              </div>
              <a href="<?php echo esc_url( home_url( '/man-and-van-manchester/' ) ); ?>" class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase text-slate-950 group-hover:text-[#E53935]">
                <span>View Details</span>
                <i data-lucide="arrow-right" class="h-3 w-3 group-hover:translate-x-1 duration-200 transition-transform"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- FAQ Accordions for Packing -->
        <div class="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="packing-service-faqs">
          <div class="max-w-2xl text-left mb-10">
            <h2 class="text-display text-xl sm:text-2xl font-black text-slate-955 uppercase mt-0">
              Frequently Asked Questions — Packing Services Manchester
            </h2>
          </div>

          <div class="space-y-4">
            <!-- FAQ Item 1 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-950 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q1:</span>
                  <span>How long does professional packing take?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  It depends on the size of your home and what we're packing. A full pack of a 2-bedroom home takes approximately 4 hours with our team. A 3-bedroom takes around 6 to 7 hours. A 4-bedroom home typically requires a full day. We'll schedule packing the day before your move where possible so moving day itself runs smoothly.
                </div>
              </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-955 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q2:</span>
                  <span>Do I need to be home while you pack?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Someone needs to let us in and be available to answer any questions. You don't need to supervise the whole process — many customers carry on working or take the kids out while we pack. We'll check in if anything needs a decision.
                </div>
              </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-950 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q3:</span>
                  <span>What do I need to do before the packing team arrives?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Not much. We recommend going through your home beforehand and removing anything you don't want packed — items going to charity, things you're selling, anything you plan to take personally. Clear the decks and we'll handle the rest.
                </div>
              </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-955 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q4:</span>
                  <span>Will my items be covered by insurance if you pack them?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Yes. Items professionally packed by our team are covered under our goods in transit insurance. This is one of the key advantages of using a professional packing service over packing yourself.
                </div>
              </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-950 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q5:</span>
                  <span>Can you also unpack at the other end?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Yes. We offer an unpacking service where we empty boxes, arrange items on flat surfaces, and remove all packing materials. It means you walk into a home that's already taking shape rather than a sea of boxes. Ask about this when you request your quote.
                </div>
              </div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="border-b border-zinc-200 pb-4 last:border-0 last:pb-0 faq-accordion">
              <button class="faq-accordion-btn w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group">
                <span class="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-955 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                  <span class="text-[#E53935] font-mono">Q6:</span>
                  <span>Do you supply boxes if I want to pack myself?</span>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                  Yes. We supply professional-grade moving boxes in various sizes, plus bubble wrap, packing paper, tape, and wardrobe boxes. Delivered to you before your move date.
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- High-end pro custom final CTA banner -->
        <div class="p-10 sm:p-14 lg:p-16 rounded-3xl bg-slate-950 text-white relative overflow-hidden text-center" id="packing-closing-cta">
          <!-- Blueprint logistics grid background decoration -->
          <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:16px_16px] pointer-events-none"></div>
          <div class="absolute h-96 w-96 -top-48 -right-48 rounded-full bg-[#E53935]/5 blur-3xl pointer-events-none"></div>
          
          <div class="relative z-10 max-w-2xl mx-auto space-y-6">
            <h2 class="text-display text-2xl sm:text-3xl lg:text-[38px] font-black text-white uppercase tracking-tight leading-none mt-0">
              Book Your Manchester Packing Service Today
            </h2>
            <p class="text-zinc-400 text-xs sm:text-sm font-semibold leading-relaxed max-w-lg mx-auto font-sans">
              Stop dreading the boxes. Our professional packing team will take care of it — properly, quickly, and with everything included in one fixed price. Get your free quote today. Same day available on some bookings.
            </p>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-4">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 cursor-pointer">
                Get Free Quote
              </button>
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full border border-zinc-700 bg-slate-900 hover:bg-slate-800 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2">
                <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
                <span>Call Now (+44 7345 889207)</span>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
</main>

<?php get_footer(); ?>
