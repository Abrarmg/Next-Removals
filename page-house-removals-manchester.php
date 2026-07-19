<?php
/**
 * Template Name: House Removals
 * The template for displaying the House Removals page (page-house-removals.php)
 */

get_header(); ?>

<main class="flex-1 w-full">
    <div class="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="house-removals-page-root">
      
      <!-- Background radial effects -->
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.025),transparent_50%)] pointer-events-none"></div>
      <div class="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.012),transparent_50%)] pointer-events-none"></div>

      <!-- Hero Breadcrumb Area -->
      <div class="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="service-hero-bar">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 class="text-display text-2xl sm:text-3xl md:text-[40px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                House Removals Manchester
              </h1>
              <p class="text-sm font-semibold text-slate-500 mt-2">
                Professional, Fully Insured Residential Moving Service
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
              <span class="text-slate-950">House Removals</span>
            </div>
          </div>
        </div>
      </div>

      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- H1 Heading Block & Content -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start mb-24" id="service-intro-grid">
          
          <div class="lg:col-span-7 space-y-6 text-left">
            <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-tight uppercase">
              Professional, Fully Insured Moving Service
            </h2>

            <div class="h-1 bg-[#E53935] w-20 rounded-full animate-pulse"></div>

            <p class="text-base sm:text-lg text-slate-900 font-bold leading-relaxed">
              Moving house is one of the most stressful things you'll ever do. We can't change that. But we can make the actual moving day a lot easier.
            </p>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
              Next Removals is a local house removal company based in Manchester. We carry out <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">house removals in Manchester</a> every day — from one-bed city centre flats to large five-bedroom family homes. If you need assistance with packing your items securely, we also offer a <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">professional packing service Manchester</a> to protect your fragile belongings. Our team is fully insured, arrives on time, and treats your belongings with absolute care.
            </p>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
              If you're looking for a reliable house removal company in Manchester, check out our full list of <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="text-[#E53935] hover:text-slate-950 underline font-black inline">areas we serve</a> across Greater Manchester. Each move is customized based on your location and requirements. You can also view official <a href="https://www.gov.uk/apply-parking-bay-suspension" target="_blank" rel="noopener noreferrer" class="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5">GOV.UK guidance on applying for parking bay suspension</a> to prepare for the arrival of our removals vans.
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
                <img src="https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg" alt="Next Removals professional team loading packing van for house moves in Manchester" title="Packing and Loading Van Manchester - Next Removals" loading="lazy" class="w-full h-full object-cover" />
                <div class="absolute top-4 left-4 bg-slate-950/85 text-white font-sans text-[9px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none">
                  Live Dispatch
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Standards Grid Content - What's Included -->
        <div class="py-16 border-t border-b border-zinc-200 mb-24" id="service-included-section">
          <div class="max-w-3xl text-left mb-12">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              What's Included in Your House Removal
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2.5">
              When you book a house removal with Next Removals, here is what is included automatically on moving day:
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left">
            <div class="p-5 rounded-2xl border border-zinc-150 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-colors flex items-start gap-3.5">
              <div class="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                <i data-lucide="check" class="h-4 w-4 stroke-[3]"></i>
              </div>
              <p class="text-xs sm:text-sm text-slate-700 font-semibold leading-relaxed">
                A dedicated removal team (2 or 3 people depending on the size of your move)
              </p>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-150 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-colors flex items-start gap-3.5">
              <div class="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                <i data-lucide="check" class="h-4 w-4 stroke-[3]"></i>
              </div>
              <p class="text-xs sm:text-sm text-slate-700 font-semibold leading-relaxed">
                A fully equipped removal van, sized to your job
              </p>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-150 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-colors flex items-start gap-3.5">
              <div class="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                <i data-lucide="check" class="h-4 w-4 stroke-[3]"></i>
              </div>
              <p class="text-xs sm:text-sm text-slate-700 font-semibold leading-relaxed">
                Furniture blankets and protective wrapping for all large items
              </p>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-150 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-colors flex items-start gap-3.5">
              <div class="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                <i data-lucide="check" class="h-4 w-4 stroke-[3]"></i>
              </div>
              <p class="text-xs sm:text-sm text-slate-700 font-semibold leading-relaxed">
                Careful loading and unloading, with full attention to fragile items
              </p>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-150 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-colors flex items-start gap-3.5">
              <div class="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                <i data-lucide="check" class="h-4 w-4 stroke-[3]"></i>
              </div>
              <p class="text-xs sm:text-sm text-slate-700 font-semibold leading-relaxed">
                Goods in transit insurance on everything we carry
              </p>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-150 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-colors flex items-start gap-3.5">
              <div class="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                <i data-lucide="check" class="h-4 w-4 stroke-[3]"></i>
              </div>
              <p class="text-xs sm:text-sm text-slate-700 font-semibold leading-relaxed">
                A fixed price with no hidden extras on moving day
              </p>
            </div>
          </div>

          <!-- Core Internal Link Option Banner -->
          <div class="mt-8 p-5 rounded-2xl bg-zinc-50 border border-dashed border-zinc-300 text-left flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <i data-lucide="package" class="h-5 w-5 text-[#E53935] shrink-0"></i>
              <p class="text-xs text-slate-600 font-semibold">
                Want us to pack everything for you? We also offer packing as an add-on. Our team packs properly — wrapped, padded, and labelled carefully.
              </p>
            </div>
            <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="text-[#E53935] hover:text-red-700 text-xs font-black uppercase tracking-widest flex items-center gap-1.5 shrink-0 select-none cursor-pointer">
              <span>Explore Packing Services</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
          </div>
        </div>

        <!-- Estimated Rates Guide Table -->
        <div class="max-w-4xl mx-auto space-y-6 mb-24" id="service-pricing-interactive">
          <div class="text-left space-y-4">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              How Much Do House Removals Cost in Manchester?
            </h2>
            
            <p class="text-slate-600 text-sm leading-relaxed">
              Based on current Manchester removal price indices, here is a breakdown. Your actual cost depends on the size of your property, your moving distance, and whether packing extras are applied:
            </p>

            <!-- Static Table representing the structured ranges -->
            <div class="overflow-hidden rounded-2xl border border-zinc-200">
              <table class="min-w-full divide-y divide-zinc-200">
                <thead class="bg-zinc-50">
                  <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-black uppercase tracking-wider text-slate-500">Property Size</th>
                    <th scope="col" class="px-4 py-3 text-right text-xs font-black uppercase tracking-wider text-slate-500">Typical Local Cost</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 bg-white text-xs sm:text-sm font-semibold text-slate-700">
                  <tr>
                    <td class="px-4 py-3 text-slate-900 font-bold">1-bedroom flat</td>
                    <td class="px-4 py-3 text-right font-mono font-black text-slate-950">£250 to £450</td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 text-slate-900 font-bold">2-bedroom house</td>
                    <td class="px-4 py-3 text-right font-mono font-black text-slate-950">£400 to £700</td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 text-slate-900 font-bold">3-bedroom house</td>
                    <td class="px-4 py-3 text-right font-mono font-black text-slate-950">£700 to £1,200</td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 text-slate-900 font-bold">4-bedroom house</td>
                    <td class="px-4 py-3 text-right font-mono font-black text-slate-950">£1,400 to £2,500+</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <p class="text-xs text-slate-500 font-semibold leading-relaxed flex items-start gap-1.5">
              <i data-lucide="info" class="h-4.5 w-4.5 text-slate-400 shrink-0 mt-0.5"></i>
              <span>These are approximate ranges. Your actual quote will depend on parking access, lift presence, distance, and item volume. A ground-floor terrace in Salford is a different job to a fourth-floor flat in Ancoats — and we price accordingly.</span>
            </p>
          </div>
        </div>

        <!-- Why home owners choose next removals -->
        <div class="mb-24 text-center" id="service-why-choose-us">
          <div class="max-w-3xl mx-auto mb-16">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-955 uppercase mt-0">
              Why Manchester Homeowners Choose Next Removals
            </h2>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-2">
              There are a lot of removal companies in Manchester. Here is why we deserve your trust.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left">
            <div class="p-6 rounded-2xl border border-zinc-200 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-all relative">
              <div class="h-2 w-10 bg-[#E53935] rounded-full mb-4"></div>
              <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight mb-2">We're a local team</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">Not a franchise. Not a booking platform that sends whoever's available. Our own crew, based in Manchester, who know Greater Manchester's roads and get to you on time.</p>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-all relative">
              <div class="h-2 w-10 bg-[#E53935] rounded-full mb-4"></div>
              <h3 class="font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight mb-2">Fixed pricing, always</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">The price we quote is the price you pay. We've heard too many stories of removal companies adding charges on the day. We don't do that.</p>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-all relative">
              <div class="h-2 w-10 bg-[#E53935] rounded-full mb-4"></div>
              <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight mb-2">No subcontractors</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">The people you speak to are the people who turn up. Same team, same faces, same level of care.</p>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-all relative">
              <div class="h-2 w-10 bg-[#E53935] rounded-full mb-4"></div>
              <h3 class="font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight mb-2">Fully insured on every job</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">Goods in transit cover and public liability insurance on every single move, no exceptions.</p>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-all relative">
              <div class="h-2 w-10 bg-[#E53935] rounded-full mb-4"></div>
              <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight mb-2">Same day available</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">If your move is urgent, call us. We offer same day house removals across Manchester when we have availability.</p>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 bg-white hover:border-[#E53935]/40 hover:shadow-xs transition-all relative">
              <div class="h-2 w-10 bg-[#E53935] rounded-full mb-4"></div>
              <h3 class="font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight mb-2">We respond fast</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">Phone or WhatsApp, you'll get a reply quickly. On moving day, that responsiveness matters.</p>
            </div>
          </div>
        </div>

        <!-- Types of House Moves We Handle -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center mb-24" id="service-types-section">
          
          <div class="lg:col-span-5 relative">
            <div class="overflow-hidden rounded-3xl border border-zinc-200 p-2.5 bg-zinc-50">
              <img src="https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg" alt="Boxes and furniture expertly loaded and secured inside Next Removals transit van" title="Securely Secured Box Load - Next Removals" loading="lazy" class="w-full h-auto object-cover rounded-2xl" />
            </div>
            <!-- Visual Callout Badge overlay -->
            <div class="absolute -bottom-6 -right-6 bg-slate-955 border border-zinc-800 text-white p-5 rounded-2xl text-left hidden sm:block max-w-xs shadow-xl">
              <span class="text-[11px] font-black uppercase text-[#E53935] tracking-widest block mb-1">UK & Local Movers</span>
              <p class="text-[10px] text-zinc-400 font-semibold leading-relaxed">
                Whether you are moving next door or relocating down south, our active transit units keep things guarded.
              </p>
            </div>
          </div>

          <div class="lg:col-span-7 text-left space-y-6">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              Types of House Moves We Handle
            </h2>
            <p class="text-slate-600 text-sm leading-relaxed">
              We carry out all kinds of residential moves across Greater Manchester on a daily basis:
            </p>

            <div class="space-y-4">
              <div class="p-4 rounded-xl border border-zinc-150 bg-zinc-50/50 flex gap-3.5 items-start">
                <div class="h-6 w-6 rounded-full bg-red-100 border border-red-200 text-[#E53935] flex items-center justify-center shrink-0 mt-0.5">
                  <i data-lucide="check" class="h-3.5 w-3.5 stroke-[2.5]"></i>
                </div>
                <div>
                  <h3 class="font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight">Studio & 1-Bed Flat Moves</h3>
                  <p class="text-[11px] sm:text-xs text-slate-500 font-bold leading-relaxed mt-1">Quick, efficient, often same day. Great for first-time movers or students relocating between terms.</p>
                </div>
              </div>

              <div class="p-4 rounded-xl border border-zinc-150 bg-zinc-50/50 flex gap-3.5 items-start">
                <div class="h-6 w-6 rounded-full bg-red-100 border border-red-200 text-[#E53935] flex items-center justify-center shrink-0 mt-0.5">
                  <i data-lucide="check" class="h-3.5 w-3.5 stroke-[2.5]"></i>
                </div>
                <div>
                  <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight">2 & 3 Bedroom Family Homes</h3>
                  <p class="text-[11px] sm:text-xs text-slate-500 font-bold leading-relaxed mt-1">Our most common job. We plan the load carefully and work through the home systematically so nothing gets missed.</p>
                </div>
              </div>

              <div class="p-4 rounded-xl border border-zinc-150 bg-zinc-50/50 flex gap-3.5 items-start">
                <div class="h-6 w-6 rounded-full bg-red-100 border border-red-200 text-[#E53935] flex items-center justify-center shrink-0 mt-0.5">
                  <i data-lucide="check" class="h-3.5 w-3.5 stroke-[2.5]"></i>
                </div>
                <div>
                  <h3 class="font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight">Large 4 & 5-Bedroom Homes</h3>
                  <p class="text-[11px] sm:text-xs text-slate-500 font-bold leading-relaxed mt-1">We'll arrange a larger team and the right size van. For big moves, we can do a pre-move survey so there are no surprises.</p>
                </div>
              </div>

              <div class="p-4 rounded-xl border border-zinc-150 bg-zinc-50/50 flex gap-3.5 items-start">
                <div class="h-6 w-6 rounded-full bg-red-100 border border-red-200 text-[#E53935] flex items-center justify-center shrink-0 mt-0.5">
                  <i data-lucide="check" class="h-3.5 w-3.5 stroke-[2.5]"></i>
                </div>
                <div>
                  <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight">Flat & Apartment Moves</h3>
                  <p class="text-[11px] sm:text-xs text-slate-500 font-bold leading-relaxed mt-1">We know the Manchester flat stock. Lifts, narrow corridors, restricted parking. We deal with all of it.</p>
                </div>
              </div>

              <div class="p-4 rounded-xl border border-zinc-150 bg-zinc-50/50 flex gap-3.5 items-start">
                <div class="h-6 w-6 rounded-full bg-red-100 border border-red-200 text-[#E53935] flex items-center justify-center shrink-0 mt-0.5">
                  <i data-lucide="check" class="h-3.5 w-3.5 stroke-[2.5]"></i>
                </div>
                <div>
                  <h3 class="font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight">Long-Distance Moves</h3>
                  <p class="text-[11px] sm:text-xs text-slate-500 font-bold leading-relaxed mt-1">Moving out of Greater Manchester entirely? We cover the whole of the UK.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Regional coverage details -->
        <div class="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="service-areas-coverage">
          <h2 class="text-display text-xl sm:text-2xl font-black text-slate-955 uppercase mt-0">
            Areas We Cover for House Removals
          </h2>
          <p class="text-xs sm:text-sm text-slate-500 font-black leading-relaxed mt-2.5 max-w-2xl mb-8 font-sans">
            We carry out house removals across all of Greater Manchester including Manchester City Centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, Stretford, Eccles, Sale, Didsbury, Chorlton, Fallowfield, Withington, Ancoats, and more.
          </p>

          <div class="p-4 bg-zinc-50 border border-zinc-200 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 font-sans">
            <p class="text-xs text-slate-600 font-semibold leading-relaxed">
              We also cover Preston, Liverpool, and offer long-distance moves across the UK.
            </p>
            <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="rounded-full bg-slate-955 hover:bg-zinc-800 text-white text-[10px] font-black uppercase tracking-wider px-4 py-2.5 transition-colors cursor-pointer whitespace-nowrap select-none">
              Verify Your Area Code
            </a>
          </div>
        </div>

        <!-- Related Services Links -->
        <div class="mb-24 text-left" id="service-related-removals">
          <h2 class="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0 mb-8">
            Related Removals Services
          </h2>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="p-5 rounded-2xl border border-zinc-150 bg-white hover:border-[#E53935] hover:shadow-md transition-all flex flex-col justify-between group">
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight group-hover:text-[#E53935] transition-colors">Packing Services</h3>
                <p class="text-[11px] text-slate-500 font-bold mt-1.5 leading-relaxed">We pack your home so you don't have to.</p>
              </div>
              <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="text-xs font-black uppercase tracking-widest text-[#E53935] hover:text-red-700 flex items-center gap-1.5 mt-4 select-none cursor-pointer">
                <span>Request Quote</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
              </a>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-150 bg-white hover:border-[#E53935] hover:shadow-md transition-all flex flex-col justify-between group">
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight group-hover:text-[#E53935] transition-colors">Same Day Removals</h3>
                <p class="text-[11px] text-slate-500 font-bold mt-1.5 leading-relaxed">Urgent or last-minute moves across Manchester.</p>
              </div>
              <a href="<?php echo esc_url( home_url( '/same-day-removals-manchester/' ) ); ?>" class="text-xs font-black uppercase tracking-widest text-[#E53935] hover:text-red-700 flex items-center gap-1.5 mt-4 select-none cursor-pointer">
                <span>Request Quote</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
              </a>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-150 bg-white hover:border-[#E53935] hover:shadow-md transition-all flex flex-col justify-between group">
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight group-hover:text-[#E53935] transition-colors">Man & Van</h3>
                <p class="text-[11px] text-slate-500 font-bold mt-1.5 leading-relaxed">Smaller moves and single-item collections.</p>
              </div>
              <a href="<?php echo esc_url( home_url( '/man-and-van-manchester/' ) ); ?>" class="text-xs font-black uppercase tracking-widest text-[#E53935] hover:text-red-700 flex items-center gap-1.5 mt-4 select-none cursor-pointer">
                <span>Request Quote</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- FAQ Accordion Section -->
        <div class="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="service-faqs">
          <div class="max-w-2xl text-left mb-10">
            <h2 class="text-display text-xl sm:text-2xl font-black text-slate-955 uppercase mt-0">
              Frequently Asked Questions — House Removals Manchester
            </h2>
          </div>

          <div class="space-y-4">
            <!-- FAQ Item 1 -->
            <div class="rounded-xl border border-zinc-200 overflow-hidden bg-white faq-accordion">
              <button class="faq-accordion-btn w-full text-left p-4 sm:p-5 flex items-center justify-between gap-4 font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight hover:text-[#E53935] transition-colors cursor-pointer select-none">
                <span>How far in advance should I book a house removal in Manchester?</span>
                <i data-lucide="chevron-down" class="h-4 w-4 text-[#E53935] shrink-0 transition-transform duration-350"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="px-4 pb-5 sm:px-5 sm:pb-6 text-xs text-slate-500 font-semibold leading-relaxed border-t border-zinc-100 pt-3">
                  <p>For a planned move, 4 to 6 weeks ahead is ideal. June, July, and end-of-month Fridays fill up fast. If your date is tied to an exchange, contact us as soon as you have it and we'll hold the slot. For urgent or same day moves, call us directly and we'll do our best.</p>
                </div>
              </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="rounded-xl border border-zinc-200 overflow-hidden bg-white faq-accordion">
              <button class="faq-accordion-btn w-full text-left p-4 sm:p-5 flex items-center justify-between gap-4 font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight hover:text-[#E53935] transition-colors cursor-pointer select-none">
                <span>Do you dismantle and reassemble furniture?</span>
                <i data-lucide="chevron-down" class="h-4 w-4 text-[#E53935] shrink-0 transition-transform duration-350"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="px-4 pb-5 sm:px-5 sm:pb-6 text-xs text-slate-500 font-semibold leading-relaxed border-t border-zinc-100 pt-3">
                  <p>Yes. We can dismantle beds, wardrobes, and flat-pack furniture as part of your removal, and reassemble them at the new property. Just let us know when you book and we'll factor it into your quote.</p>
                </div>
              </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="rounded-xl border border-zinc-200 overflow-hidden bg-white faq-accordion">
              <button class="faq-accordion-btn w-full text-left p-4 sm:p-5 flex items-center justify-between gap-4 font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight hover:text-[#E53935] transition-colors cursor-pointer select-none">
                <span>What if my move date changes?</span>
                <i data-lucide="chevron-down" class="h-4 w-4 text-[#E53935] shrink-0 transition-transform duration-350"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="px-4 pb-5 sm:px-5 sm:pb-6 text-xs text-slate-500 font-semibold leading-relaxed border-t border-zinc-100 pt-3">
                  <p>It happens. As long as you give us reasonable notice, we'll rearrange at no extra charge. We know moving dates shift, especially when chains are involved.</p>
                </div>
              </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="rounded-xl border border-zinc-200 overflow-hidden bg-white faq-accordion">
              <button class="faq-accordion-btn w-full text-left p-4 sm:p-5 flex items-center justify-between gap-4 font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight hover:text-[#E53935] transition-colors cursor-pointer select-none">
                <span>Do I need to be present during the move?</span>
                <i data-lucide="chevron-down" class="h-4 w-4 text-[#E53935] shrink-0 transition-transform duration-350"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="px-4 pb-5 sm:px-5 sm:pb-6 text-xs text-slate-500 font-semibold leading-relaxed border-t border-zinc-100 pt-3">
                  <p>Someone needs to be available at both ends to grant access and confirm where things go. It doesn't have to be the same person throughout, but we do need a point of contact.</p>
                </div>
              </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="rounded-xl border border-zinc-200 overflow-hidden bg-white faq-accordion">
              <button class="faq-accordion-btn w-full text-left p-4 sm:p-5 flex items-center justify-between gap-4 font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight hover:text-[#E53935] transition-colors cursor-pointer select-none">
                <span>Do you move pianos or specialist items?</span>
                <i data-lucide="chevron-down" class="h-4 w-4 text-[#E53935] shrink-0 transition-transform duration-350"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="px-4 pb-5 sm:px-5 sm:pb-6 text-xs text-slate-500 font-semibold leading-relaxed border-t border-zinc-100 pt-3">
                  <p>Get in touch and tell us what you have. We handle most specialist items, but we'll want to know in advance so we can bring the right equipment.</p>
                </div>
              </div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="rounded-xl border border-zinc-200 overflow-hidden bg-white faq-accordion">
              <button class="faq-accordion-btn w-full text-left p-4 sm:p-5 flex items-center justify-between gap-4 font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight hover:text-[#E53935] transition-colors cursor-pointer select-none">
                <span>Can you provide packing materials?</span>
                <i data-lucide="chevron-down" class="h-4 w-4 text-[#E53935] shrink-0 transition-transform duration-350"></i>
              </button>
              <div class="faq-accordion-content hidden">
                <div class="px-4 pb-5 sm:px-5 sm:pb-6 text-xs text-slate-500 font-semibold leading-relaxed border-t border-zinc-100 pt-3">
                  <p>Yes. If you're packing yourself, we can supply boxes, tape, bubble wrap, and packing paper. Ask about this when you get your quote.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Closing CTA block -->
        <div class="rounded-3xl border border-zinc-200 p-8 sm:p-12 md:p-16 text-center bg-radial from-red-50/20 via-white to-white relative" id="service-final-cta">
          <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom,rgba(229,57,53,0.02),transparent_60%)] pointer-events-none"></div>
          
          <div class="max-w-2xl mx-auto space-y-6">
            <span class="text-[10px] font-black tracking-widest text-[#E53935] uppercase bg-[#E53935]/10 border border-[#E53935]/30 px-3 py-1 rounded-full">
              Get Started Today
            </span>
            
            <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black text-slate-950 uppercase leading-tight tracking-tight">
              Ready to Book Your Manchester House Removal?
            </h2>
            
            <p class="text-sm sm:text-base text-slate-600 font-semibold leading-relaxed max-w-xl mx-auto">
              Get a free, fixed-price quote today. We'll get back to you fast, answer your questions, and make sure you know exactly what to expect.
            </p>

            <div class="bg-[#E53935]/5 border border-[#E53935]/25 p-3.5 rounded-xl inline-block text-[11px] sm:text-xs text-[#E53935] font-black uppercase tracking-widest max-w-xs mx-auto">
              🔥 Same day bookings welcome. No obligation.
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-center gap-4">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-750 px-8 py-4 text-center text-xs font-black text-white uppercase tracking-widest transition-all shadow-md shadow-red-500/15 hover:shadow-lg active:scale-[0.98] cursor-pointer flex items-center justify-center gap-2">
                <span>Get Free Quote</span>
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
              </button>
              
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full bg-slate-955 hover:bg-zinc-800 px-8 py-4 text-center text-xs font-black text-white uppercase tracking-widest transition-all flex items-center justify-center gap-2 cursor-pointer">
                <i data-lucide="phone" class="h-3.5 w-3.5 text-[#E53935] fill-[#E53935]"></i>
                <span>Call Now (+44 7345 889207)</span>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
</main>

<?php get_footer(); ?>
