<?php
/**
 * Template Name: Man & Van
 * The template for displaying the Man and Van page (page-man-and-van.php)
 */

get_header(); ?>

<main class="flex-1 w-full font-sans">
    <div class="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="man-and-van-page-root">
      
      <!-- Dynamic Background Gradients -->
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none"></div>
      <div class="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.015),transparent_50%)] pointer-events-none"></div>

      <!-- Hero Breadcrumb Header block -->
      <div class="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="man-and-van-hero-bar">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <div class="flex items-center gap-2 text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest mb-3">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-slate-950 transition-colors cursor-pointer text-slate-500">Home</a>
                <span class="text-zinc-300">/</span>
                <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="hover:text-slate-950 transition-colors cursor-pointer text-slate-500">Services</a>
                <span class="text-zinc-300">/</span>
                <span class="text-[#E53935]">Man & Van Options</span>
              </div>
              <h1 class="text-display text-4xl sm:text-5xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
                MAN & VAN SERVICE
              </h1>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
              <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 border border-red-150 px-3.5 py-1.5 text-[10px] font-black text-[#E53935] uppercase tracking-wider">
                <span class="h-1.5 w-1.5 rounded-full bg-red-500 animate-pulse"></span>
                Fully Insured Coverage
              </span>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 border border-slate-200 px-3.5 py-1.5 text-[10px] font-black text-slate-700 uppercase tracking-wider">
                Manchester & Surrounds
              </span>
            </div>
          </div>
        </div>
      </div>

      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- SECTION 1: Dynamic Two-Column H1 Hero Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24" id="man-and-van-intro-grid">
          <div class="lg:col-span-7 space-y-6 text-left">
            <span class="inline-flex h-2 w-16 rounded-full bg-[#E53935]"></span>
            <h2 class="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-950 leading-tight uppercase mt-0">
              Affordable, Fully Insured Moving Service
            </h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              Not every move needs a massive team or multi-truck coordination. If you're relocating just a few rooms, clearing a flat, collecting a bulky Facebook Marketplace purchase, or moving student accommodation, a man and van is the smarter, simpler option compared to scheduling full-scale <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">house removals in Manchester</a>.
            </p>
            <p class="text-slate-500 text-xs sm:text-sm leading-relaxed font-sans">
              Next Removals provides a top-tier driver with a clean, secured transit vehicle across Greater Manchester. If you need help with short-notice situations, we can deploy immediate transport for <a href="<?php echo esc_url( home_url( '/same-day-removals-manchester/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">same day removals in Salford</a> and surrounding areas. To plan a move anywhere across the North West, consult our complete list of <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">areas we cover</a>. If you've recently moved or are preparing for transit day, we also suggest reviewing the official <a href="https://www.gov.uk/change-address-driving-licence" target="_blank" rel="noopener noreferrer" class="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5">GOV.UK guide to changing your driving licence address</a> online.
            </p>

            <div class="p-4 bg-red-50/60 border border-red-100 rounded-2xl flex items-center gap-3 max-w-xl text-xs font-semibold text-slate-800">
              <i data-lucide="sparkles" class="h-5 w-5 text-[#E53935] shrink-0"></i>
              <span><strong>Moving Today?</strong> Emergency next-hour vehicles are stationed on stand-by across Manchester.</span>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3.5 pt-2">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-750 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 cursor-pointer">
                <i data-lucide="clipboard-check" class="h-4.5 w-4.5"></i>
                <span>Get a Man and Van Quote</span>
              </button>
              <a href="https://wa.link/um3ucf" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto rounded-full border border-green-500 bg-white hover:bg-green-50 text-green-600 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2 hover:shadow-md hover:shadow-green-500/5 transform hover:scale-105 active:scale-95 duration-200">
                <i data-lucide="message-square" class="h-4.5 w-4.5"></i>
                <span>WhatsApp Us</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-5" id="man-and-van-hero-visual-card">
            <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:rotate-1 hover:scale-[1.01] transition-all duration-300">
              <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img src="https://i.ibb.co/vCxFqRKf/image.png" alt="Professional man and van crew standing by a modern transit vehicle in Manchester" title="Man and Van Service Vehicle - Next Removals" loading="lazy" class="w-full h-full object-cover" />
                <div class="absolute top-4 left-4 bg-slate-950/90 text-[#E53935] font-sans text-[9px] font-black tracking-widest uppercase px-3.5 py-1.5 rounded-full select-none shadow-sm flex items-center gap-1.5">
                  <span class="h-1.5 w-1.5 rounded-full bg-[#E53935] block animate-ping"></span>
                  EFFICIENT LOADS SELECTPOINT
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 2: What is a Man & Van Service? -->
        <div class="py-20 border-t border-zinc-200 mb-24" id="what-is-man-and-van">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <div class="lg:col-span-6 space-y-6 text-left">
              <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
                What is a Man and Van Service?
              </h2>
              <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
                Unlike our comprehensive house removal fleet which coordinates large multi-worker vehicles, a man and van is a compact, highly tailored service designed for smaller loads.
              </p>
              <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">
                You receive a professionally trained removals operator and an optimally sized utility transit van. He or she will assist in carefully carrying your goods, ensuring they are blanketed, strapped down, and transported safely. Think of it as a full-scale commercial removal, optimized purely for your specific needs, so you pay only for exactly what you use.
              </p>

              <div class="pt-2 font-sans">
                <h3 class="font-sans text-xs font-black text-slate-955 uppercase tracking-widest mb-3 text-slate-950">IDEAL WHEN:</h3>
                <ul class="space-y-2.5 text-xs text-slate-600 font-semibold">
                  <li class="flex items-center gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0"></i>
                    <span>Moving a studio, single flat, or small 1-2 room apartment</span>
                  </li>
                  <li class="flex items-center gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0"></i>
                    <span>Need single robust furniture items or white goods moved locally</span>
                  </li>
                  <li class="flex items-center gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0"></i>
                    <span>Relocating student rooms between campuses and halls</span>
                  </li>
                  <li class="flex items-center gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0"></i>
                    <span>You prefer a cost-effective, time-based option for local transit</span>
                  </li>
                </ul>
              </div>
            </div>

            <div class="lg:col-span-6">
              <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:scale-[1.01] transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                  <img src="https://i.ibb.co/qF3b2Qwk/12404.jpg" alt="Man and van movers carrying cargo and secure packages in Greater Manchester" title="Loaders carrying cargo and packages - Next Removals" loading="lazy" class="w-full h-full object-cover" />
                  <div class="absolute bottom-4 right-4 bg-red-500 text-white font-sans text-[8px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none shadow-sm flex items-center gap-1">
                    <span>AFFORDABLE HOURLY RATES</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 3: What's Included in Our Man and Van Service -->
        <div class="py-20 border-t border-zinc-200 mb-24 relative overflow-hidden" id="whats-included-section">
          <div class="max-w-3xl text-left mb-16">
            <span class="text-[9px] font-mono font-black text-[#E53935] bg-red-50 border border-red-150 rounded-full px-3 py-1.5 uppercase tracking-widest inline-block mb-3">
              NEXT REMOVALS COMMITMENT
            </span>
            <h2 class="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-955 uppercase tracking-tight mt-0">
              What's Included in Our Man and Van Service
            </h2>
            <p class="text-slate-500 text-xs sm:text-sm leading-relaxed max-w-xl font-semibold uppercase tracking-tight">
              A transparent, high-end list of logistics specifications. We never compromise on standard equipment just because the job size is smaller.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left font-sans">
            <!-- Inclusion 1 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[200px]">
              <span class="text-7xl text-slate-200/25 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">01</span>
              <div>
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-xs duration-300 transition-all transform group-hover:scale-110">
                    <i data-lucide="truck" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="mt-6">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">Vehicle & Driver Matching</h3>
                  <p class="mt-2 text-xs text-slate-500 font-semibold leading-relaxed">A professional driver and van, sized specifically to your moving job so you don't overpay.</p>
                </div>
              </div>
            </div>

            <!-- Inclusion 2 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[200px]">
              <span class="text-7xl text-slate-200/25 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">02</span>
              <div>
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-xs duration-300 transition-all transform group-hover:scale-110">
                    <i data-lucide="user-check" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="mt-6">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">Additional Muscle Included</h3>
                  <p class="mt-2 text-xs text-slate-500 font-semibold leading-relaxed">A second experienced loader on most jobs for safe, stress-free double lifting.</p>
                </div>
              </div>
            </div>

            <!-- Inclusion 3 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[200px]">
              <span class="text-7xl text-slate-200/25 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">03</span>
              <div>
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-xs duration-300 transition-all transform group-hover:scale-110">
                    <i data-lucide="shield" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="mt-6">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">Transit Protection Pack</h3>
                  <p class="mt-2 text-xs text-slate-500 font-semibold leading-relaxed">Heavy-duty furniture blankets and heavy-duty straps to lock down valuables in transit.</p>
                </div>
              </div>
            </div>

            <!-- Inclusion 4 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[200px]">
              <span class="text-7xl text-slate-200/25 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">04</span>
              <div>
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-xs duration-300 transition-all transform group-hover:scale-110">
                    <i data-lucide="gem" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="mt-6">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">Premium Security & Insurance</h3>
                  <p class="mt-2 text-xs text-slate-500 font-semibold leading-relaxed">Full goods in transit and public liability insurance included on every job automatically.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 4: How Much Does a Man and Van Cost in Manchester? -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center py-20 border-t border-zinc-200 mb-24" id="pricing-details">
          <div class="lg:col-span-6 text-left space-y-6">
            <span class="inline-flex h-2 w-16 bg-[#E53935] rounded-full"></span>
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0 lg:leading-tight">
              Man and Van Pricing in Manchester
            </h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold font-sans">
              Rates start from <strong class="text-[#E53935]">£50 per hour</strong> for 1 mover and van (two-hour minimum). A 2-person team option starts from <strong class="text-[#E53935]">£75 per hour</strong> (two-hour minimum).
            </p>
            <p class="text-slate-500 text-xs sm:text-sm leading-relaxed font-sans">
              For larger or multi-room moves, we recommend a fixed quote to provide certainty and peace of mind. No matter what, our quotes are guaranteed before we start loading—meaning you won't watch a ticking clock wondering about unexpected fees.
            </p>

            <div class="pt-2 font-sans">
              <h3 class="font-sans text-xs font-black text-slate-950 uppercase tracking-widest mb-3.5">WHAT AFFECTS THE FINAL PRICE:</h3>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <?php
                $costFactors = array(
                  array("name" => "Van Size Selection", "note" => "A Transit-sized van is cheaper; a Luton van with tail-lift costs slightly more."),
                  array("name" => "Mover Count", "note" => "One driver for solo lifting/assistance vs. a two-person crew for heavy pieces."),
                  array("name" => "Saturdays vs. Tuesdays", "note" => "Weekday bookings are always easier to book and much more cost-effective."),
                  array("name" => "Apartment Access", "note" => "Ground floor or lift access is quicker than taking heavy sofa sets up 4 flights of stairs.")
                );
                foreach ($costFactors as $f) : ?>
                  <div class="p-3 bg-zinc-50 border border-zinc-200 rounded-xl">
                    <span class="text-xs font-black text-slate-950 uppercase block mb-1"><?php echo esc_html($f["name"]); ?></span>
                    <span class="text-[11px] text-slate-500 font-semibold leading-relaxed"><?php echo esc_html($f["note"]); ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-4 pt-2">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 cursor-pointer">
                <i data-lucide="clipboard-check" class="h-4.5 w-4.5"></i>
                <span>Get Free Quote</span>
              </button>
            </div>
          </div>

          <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:scale-[1.01] transition-all duration-300">
              <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img src="https://i.ibb.co/sd1qywtN/18194.jpg" alt="Tough cardboard storage and packing boxes for man and van removals" title="Packaging materials catalog - Next Removals" loading="lazy" class="w-full h-full object-cover" />
                <div class="absolute top-4 right-4 bg-red-500 text-white font-sans text-[8px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none shadow-sm flex items-center gap-1">
                  <span>PACKING SUPPLIES AVAILABLE</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 5: Compare: Man and Van vs Full House Removals -->
        <div class="py-20 border-t border-zinc-200 mb-24" id="man-and-van-comparison">
          <div class="text-center space-y-4 mb-16 font-sans">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-955 uppercase tracking-tight m-0">
              Man and Van vs Full Removal — Which Do You Need?
            </h2>
            <p class="text-slate-600 text-sm max-w-2xl mx-auto leading-relaxed font-semibold">
              We offer both, meaning we would rather match you to the right option than oversell you on a service you don't need.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto font-sans">
            <!-- Man and Van Column -->
            <div class="p-8 border border-zinc-200 rounded-3xl bg-zinc-50/50 hover:bg-white hover:border-[#E53935] hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-6">
                <div class="flex items-center gap-3">
                  <div class="h-10 w-10 rounded-xl bg-red-100 flex items-center justify-center text-[#E53935]">
                    <i data-lucide="truck" class="h-5 w-5"></i>
                  </div>
                  <div>
                    <h3 class="font-sans text-base font-black text-slate-950 uppercase tracking-tight m-0">Choose Man & Van If:</h3>
                    <span class="text-[9px] font-mono font-black text-slate-400">SMALLER MOVES</span>
                  </div>
                </div>

                <ul class="space-y-3.5 text-xs text-slate-600 font-semibold text-left">
                  <li class="flex items-start gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5 animate-pulse"></i>
                    <span>Moving studio, flat, or rooms of belongings</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5 animate-pulse"></i>
                    <span>Student relocating campus room</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5 animate-pulse"></i>
                    <span>Need single item pickup / delivery</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5 animate-pulse"></i>
                    <span>You're happy to support light loading to speed up transit</span>
                  </li>
                </ul>
              </div>

              <div class="mt-8 pt-6 border-t border-zinc-150">
                <button class="quote-trigger-btn w-full rounded-full py-3 bg-[#E53935] text-white text-xs font-black uppercase tracking-widest text-center hover:bg-red-700 transition-all cursor-pointer">
                  Book Man and Van
                </button>
              </div>
            </div>

            <!-- Full Removal Column -->
            <div class="p-8 border border-zinc-200 rounded-3xl bg-zinc-50/50 hover:bg-white hover:border-[#E53935] hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
              <div class="space-y-6">
                <div class="flex items-center gap-3">
                  <div class="h-10 w-10 rounded-xl bg-[#E53935] flex items-center justify-center text-white">
                    <i data-lucide="sparkles" class="h-5 w-5"></i>
                  </div>
                  <div>
                    <h3 class="font-sans text-base font-black text-slate-955 uppercase tracking-tight m-0">Choose Full Removal If:</h3>
                    <span class="text-[9px] font-mono font-black text-slate-400">LARGE MOVES</span>
                  </div>
                </div>

                <ul class="space-y-3.5 text-xs text-slate-600 font-semibold text-left">
                  <li class="flex items-start gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5 animate-pulse"></i>
                    <span>Moving 2, 3, or 4+ bedroom houses with complete household items</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5 animate-pulse"></i>
                    <span>Require complete packing service, boxes, and wrapped fragile goods</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5 animate-pulse"></i>
                    <span>Have large volumes of heavy white goods & custom wardrobes</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <i data-lucide="check-check" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5 animate-pulse"></i>
                    <span>Want a dedicated moving crew managing every detail from start to end</span>
                  </li>
                </ul>
              </div>

              <div class="mt-8 pt-6 border-t border-zinc-150">
                <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="w-full block rounded-full py-3 bg-slate-955 text-white text-xs font-black uppercase tracking-widest text-center hover:bg-slate-800 transition-all cursor-pointer">
                  View House Removals Page
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 6: Who Uses Our Man and Van Service -->
        <div class="py-20 border-t border-zinc-200 mb-24 text-left font-sans animate-fade-in" id="who-uses-same-day">
          <div class="max-w-3xl space-y-4 mb-16">
            <span class="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 px-3 py-1.5 rounded-full inline-block select-none">
              WHO USES OUR SERVICES 
            </span>
            <h2 class="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-950 uppercase tracking-tight m-0">
              Who Uses Our Man and Van Service
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed uppercase tracking-tight">
              We serve a broad range of clients across the greater Manchester region.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <?php
            $users = array(
              array("title" => "Students", "sub" => "Relocation & Term-ends", "desc" => "Manchester has over 100,000 students. We move quickly and know areas like Fallowfield, Withington, and Rusholme inside out without premium rates.", "hl" => "Budget Friendly"),
              array("title" => "Single Professionals", "sub" => "Flat & Studio Moves", "desc" => "Bread-and-butter city centre studio moves. Clean, swift, done in a few hours so you don't miss work.", "hl" => "Highly Efficient"),
              array("title" => "Marketplace Shoppers", "sub" => "Facebook, gumtree, & eBay collections", "desc" => "Bought a sofa or a dining set but have no way to bring it home? Give us the pickup address and we'll collect and set it up.", "hl" => "On-Demand"),
              array("title" => "Landlords & Letting Agents", "sub" => "Quick Tenancy Turnovers", "desc" => "Clearing properties between tenancies, delivering new appliances, or moving furnishings quickly between units.", "hl" => "B2B Standard"),
              array("title" => "Downsizers", "sub" => "Storage & Charity runs", "desc" => "Shifting a collection of boxes, clothes, or small furniture to a self-storage unit, local charity shop, or relatives.", "hl" => "Care Oriented"),
              array("title" => "Small Businesses", "sub" => "Office removals & Equipment delivery", "desc" => "Relocating specialized workstations, IT units, or small offices. More than a car trunk but smaller than a huge truck load.", "hl" => "Zero Downtime")
            );
            foreach ($users as $u) : ?>
              <div class="p-8 border border-zinc-200 bg-zinc-50/50 hover:bg-white rounded-3xl hover:border-[#E53935] hover:shadow-lg transition-all duration-300 relative overflow-hidden">
                <div class="absolute top-4 right-4 bg-red-50 text-[#E53935] text-[9px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border border-red-100/50">
                  <?php echo esc_html($u["hl"]); ?>
                </div>
                <div class="space-y-4 pt-2">
                  <div>
                    <h3 class="font-sans text-base font-black text-slate-950 uppercase tracking-tight m-0"><?php echo esc_html($u["title"]); ?></h3>
                    <span class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider"><?php echo esc_html($u["sub"]); ?></span>
                  </div>
                  <p class="text-xs sm:text-xs text-slate-500 font-semibold leading-relaxed m-0">
                    <?php echo esc_html($u["desc"]); ?>
                  </p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- SECTION 7: How to Get the Best Value from a Man and Van -->
        <div class="py-20 border-t border-zinc-200 mb-24 text-left font-sans" id="best-value-guidelines">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <div class="lg:col-span-7 space-y-6">
              <span class="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 px-3 py-1.5 rounded-full inline-block select-none">
                PRO-TIPS FOR BETTER VALUE
              </span>
              <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-955 uppercase mt-0">
                How to Get the Best Value from a Man and Van
              </h2>
              <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
                An efficient move is a cheaper move. Here are some quick, simple strategies you can use to minimize total loading and transit hours:
              </p>

              <div class="space-y-4">
                <div class="p-4 bg-zinc-50 border border-zinc-200 rounded-2xl flex gap-3">
                  <div class="h-6 w-6 rounded-full bg-red-100/65 text-[#E53935] flex items-center justify-center shrink-0 font-bold text-xs font-mono">1</div>
                  <div>
                    <h3 class="text-xs font-black text-slate-955 uppercase m-0">Pack and seal ahead of booking</h3>
                    <p class="text-[11px] text-slate-500 font-semibold mt-1 leading-relaxed">Have all small items boxed, sealed, and neatly stacked near the ground entrance. Avoid sorting things out while the truck is sitting in your driveway.</p>
                  </div>
                </div>

                <div class="p-4 bg-zinc-50 border border-zinc-200 rounded-2xl flex gap-3">
                  <div class="h-6 w-6 rounded-full bg-red-100/65 text-[#E53935] flex items-center justify-center shrink-0 font-bold text-xs font-mono">2</div>
                  <div>
                    <h3 class="text-xs font-black text-slate-950 uppercase m-0">Choose the optimal van size</h3>
                    <p class="text-[11px] text-slate-500 font-semibold mt-1 leading-relaxed">Vans that are too small result in expensive return transit legs. Talk to us and describe your inventory correctly, we'll assign the perfect vehicle.</p>
                  </div>
                </div>

                <div class="p-4 bg-zinc-50 border border-zinc-200 rounded-2xl flex gap-3">
                  <div class="h-6 w-6 rounded-full bg-red-100/65 text-[#E53935] flex items-center justify-center shrink-0 font-bold text-xs font-mono">3</div>
                  <div>
                    <h3 class="text-xs font-black text-slate-955 uppercase m-0">Arrange parking authorization</h3>
                    <p class="text-[11px] text-slate-500 font-semibold mt-1 leading-relaxed">Ensure there are designated gaps or permits near both the collection and drop-off doors. Parking delays are the main reasons jobs stretch beyond estimates.</p>
                  </div>
                </div>

                <div class="p-4 bg-zinc-50 border border-zinc-200 rounded-2xl flex gap-3">
                  <div class="h-6 w-6 rounded-full bg-red-100/65 text-[#E53935] flex items-center justify-center shrink-0 font-bold text-xs font-mono">4</div>
                  <div>
                    <h3 class="text-xs font-black text-slate-950 uppercase m-0">Aim for Tuesday - Thursday slots</h3>
                    <p class="text-[11px] text-slate-500 font-semibold mt-1 leading-relaxed">Weekday bookings are always easier to book and much more cost-effective. Booking mid-week ensures better schedule flexibility and the cleanest price.</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="lg:col-span-5">
              <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:scale-[1.01] transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                  <img src="https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg" alt="Man and van crew moving boxes off high location with precision and safety" title="Movers guiding packing loading - Next Removals" loading="lazy" class="w-full h-full object-cover" />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 8: How It Works Flow (1-4 Timeline Layout) -->
        <div class="py-20 border-t border-zinc-200 mb-24 text-left" id="how-it-works-flow">
          <div class="max-w-3xl mb-16 font-sans">
            <h2 class="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-950 uppercase tracking-tight mt-0">
              How It Works
            </h2>
            <p class="text-slate-600 text-sm leading-relaxed mt-2 font-semibold font-sans">
              Four straightforward logical steps from your initial request to clean, secure delivery inside your new address.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative font-sans">
            <!-- Timeline connectors -->
            <div class="hidden lg:block absolute top-10 left-12 right-12 h-0.5 bg-zinc-200 z-0"></div>

            <!-- Step 1 -->
            <div class="relative z-10 space-y-4">
              <div class="h-14 w-14 rounded-full bg-slate-950 font-mono font-black text-[#E53935] flex items-center justify-center border-4 border-white shadow-md text-lg select-none">01</div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-955 uppercase tracking-tight m-0">Outline Your Job</h3>
              <p class="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">Call us or submit our short estimation webform. Tell us what items you're moving, from where, and on what date.</p>
            </div>

            <!-- Step 2 -->
            <div class="relative z-10 space-y-4">
              <div class="h-14 w-14 rounded-full bg-slate-950 font-mono font-black text-white flex items-center justify-center border-4 border-white shadow-md text-lg select-none">02</div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">Confirm Booking</h3>
              <p class="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">We'll recommend the ideal van frame and specify either an hourly rate or a fixed package. Same day slots are routinely available.</p>
            </div>

            <!-- Step 3 -->
            <div class="relative z-10 space-y-4">
              <div class="h-14 w-14 rounded-full bg-slate-950 font-mono font-black text-white flex items-center justify-center border-4 border-white shadow-md text-lg select-none">03</div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-955 uppercase tracking-tight m-0">Punctual Arrival</h3>
              <p class="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">We pull up right on schedule equipped with wrapping blankets, straps, loading barrows, and a clean, spacious van.</p>
            </div>

            <!-- Step 4 -->
            <div class="relative z-10 space-y-4">
              <div class="h-14 w-14 rounded-full bg-[#E53935] font-mono font-black text-white flex items-center justify-center border-4 border-white shadow-md text-lg select-none">04</div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">Safely Delivered</h3>
              <p class="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">We load carefully, tie everything down properly, and drive straight to your destination, placing items exactly in whichever room you desire.</p>
            </div>
          </div>
        </div>

        <!-- SECTION 9: Areas We Cover for Man and Van -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center py-20 border-t border-zinc-200 mb-24 font-sans" id="areas-covered-man-and-van">
          <div class="lg:col-span-7 text-left space-y-4 font-sans">
            <span class="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 px-3 py-1.5 rounded-full inline-block select-none">
              RAPID TRAVEL RADIUS
            </span>
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-955 uppercase tracking-tight m-0">
              Areas We Cover for Man and Van
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed uppercase tracking-tight">
              Our trucks are constantly in layout across Greater Manchester, providing rapid responses:
            </p>

            <div class="p-8 border border-zinc-250 bg-zinc-50 rounded-3xl space-y-4 font-sans">
              <p class="text-slate-850 text-xs sm:text-sm font-bold leading-relaxed m-0 font-sans">
                Manchester City Centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, Chorlton, Didsbury, Fallowfield, Withington, Rusholme, Ancoats, Sale, Stretford, Eccles, and all surrounding North-West territories.
              </p>
              <p class="text-slate-600 text-xs font-semibold leading-relaxed m-0 font-sans">
                We routinely support longer cross-country drops from Manchester down to London, Birmingham, Liverpool, Leeds, and beyond.
              </p>

              <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="inline-flex items-center gap-2 text-xs font-black uppercase text-[#E53935] hover:text-red-700 tracking-widest transition-all cursor-pointer pt-2 group">
                <span>View Interactive Coverage Map</span>
                <i data-lucide="arrow-right" class="h-4 w-4 transform group-hover:translate-x-1.5 duration-200"></i>
              </a>
            </div>
          </div>

          <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:scale-[1.01] transition-all duration-300">
              <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img src="https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg" alt="Friendly man and van handlers packing client boxes inside the transit unit in Manchester" title="Packing team on the ground - Next Removals" loading="lazy" class="w-full h-full object-cover" />
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 10: Frequently Asked Questions -->
        <div class="py-20 border-t border-zinc-200 mb-24" id="man-and-van-faqs font-sans">
          <div class="max-w-3xl text-left mb-14">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
              Frequently Asked Questions — Man and Van Manchester
            </h2>
            <p class="text-slate-600 text-sm leading-relaxed mt-2 font-semibold font-sans">
              Clear answers to the most common questions regarding booking limits, insurance, helpers, and van allocations.
            </p>
          </div>

          <div class="max-w-3xl mx-auto space-y-4">
            <?php
            $faqs = array(
              array("q" => "What's the difference between man and van and a removal company?", "a" => "A man and van is a flexible, scaled-down version of a full removal service — ideal for smaller loads, single items, and short moves. A full removal company brings a larger crew, bigger vans, and is set up for full household moves. We offer both, so if you're not sure which is right, just ask."),
              array("q" => "Do I need to help with the loading?", "a" => "No, but you're welcome to if you'd like to speed things up. Our driver and helper handle all loading and unloading. You just need to be there to let us in and direct us at the other end."),
              array("q" => "How long does a man and van job take?", "a" => "A studio flat move typically takes 2 to 3 hours. A 1-bedroom flat is usually 3 to 4 hours. For larger loads, we'd recommend a fixed quote rather than hourly. We'll give you a realistic time estimate when you call."),
              array("q" => "Can I get a same day man and van in Manchester?", "a" => "Yes, often. Same day availability depends on our schedule, but we take same day bookings regularly. Call us in the morning for the best chance of a same day slot."),
              array("q" => "What van sizes do you have?", "a" => "We have Transit-sized vans for smaller loads and LWB (Long Wheelbase) / Luton vans for larger flat moves. We'll recommend the right size based on what you're moving when you get in touch."),
              array("q" => "Is my stuff insured in the van?", "a" => "Yes. All goods are covered by our comprehensive Goods in Transit insurance from loading to delivery. That is standard on every single man and van booking with Next Removals."),
              array("q" => "Do you offer man and van for student moves in Manchester?", "a" => "Yes, this is one of our most common jobs. We know the student areas well — Fallowfield, Withington, Rusholme, Hulme — and we offer straightforward pricing for student moves.")
            );
            foreach ($faqs as $f) : ?>
              <div class="border border-zinc-200 rounded-2xl bg-zinc-50 overflow-hidden transition-all duration-200 faq-accordion">
                <button class="faq-accordion-btn w-full py-5 px-6 flex items-center justify-between text-left font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight hover:bg-zinc-100 transition-colors select-none cursor-pointer">
                  <span><?php echo esc_html($f["q"]); ?></span>
                  <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-slate-500 transition-transform duration-300 shrink-0"></i>
                </button>
                <div class="faq-accordion-content hidden">
                  <div class="px-6 pb-6 pt-1 text-slate-600 text-xs sm:text-sm leading-relaxed border-t border-zinc-200 font-semibold bg-white">
                    <?php echo esc_html($f["a"]); ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- SECTION 11: CLOSING CTA SECTION -->
        <div class="p-8 sm:p-14 border border-zinc-200 rounded-3xl bg-zinc-50 mb-12 text-left relative overflow-hidden font-sans" id="final-closing-block">
          <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,rgba(229,57,53,0.04),transparent_55%)] pointer-events-none"></div>
          
          <div class="max-w-3xl text-left space-y-6 relative z-10 font-sans">
            <h3 class="text-display text-2xl sm:text-3.5xl font-black text-slate-950 uppercase m-0 tracking-tight leading-tight">
              Book Your Man and Van in Manchester Today
            </h3>
            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">
              Small move, big item, or anything in between — we'll get it done. Fully insured, properly equipped, and priced fairly. Call us or fill in our short online form for a quick quote. Same day slots are often available immediately.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-750 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 cursor-pointer">
                <i data-lucide="clipboard-check" class="h-4.5 w-4.5"></i>
                <span>Get a Free Quote</span>
              </button>
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full border border-zinc-200 bg-white hover:bg-zinc-50 text-slate-900 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2 cursor-pointer shadow-sm">
                <i data-lucide="phone" class="h-4.5 w-4.5 animate-pulse"></i>
                <span>Call Now (+44 7345 889207)</span>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
</main>

<?php get_footer(); ?>
