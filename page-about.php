<?php
/**
 * Template Name: About Us
 * The template for displaying the About Us page (page-about.php)
 */

get_header(); ?>

<main class="flex-1 w-full">
    <div class="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="about-us-page-root">
      <!-- Background Decorative Gradient Blobs -->
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,rgba(229,57,53,0.025),transparent_50%)] pointer-events-none"></div>
      <div class="absolute top-1/3 right-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.015),transparent_50%)] pointer-events-none"></div>

      <!-- Hero Breadcrumb Area -->
      <div class="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="about-hero-bar">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <span class="text-[10px] uppercase font-black tracking-widest text-[#E53935] bg-red-50 px-3 py-1.5 rounded-full border border-red-100">
                Who We Are
              </span>
              <h1 class="text-display text-3xl sm:text-4xl md:text-[44px] font-black tracking-tight text-slate-950 uppercase mt-4 leading-none">
                About Next Removals
              </h1>
              <p class="text-sm font-semibold text-slate-500 mt-2">
                Manchester's Trusted Local Family Movers
              </p>
            </div>
            <div class="flex items-center gap-2.5 text-xs font-bold text-slate-500">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#E53935] transition-colors cursor-pointer">
                Home
              </a>
              <span>/</span>
              <span class="text-slate-950">About Us</span>
            </div>
          </div>
        </div>
      </div>

      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Section 1: Introduction and Text Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24" id="about-intro-section">
          <div class="lg:col-span-7 space-y-6 text-left">
            <div class="inline-flex items-center gap-1.5 text-xs font-black uppercase text-[#E53935] tracking-widest">
              <i data-lucide="sparkles" class="h-4.5 w-4.5 text-[#E53935] fill-current animate-pulse shrink-0"></i>
              <span>Proudly Independent & Local</span>
            </div>
            
            <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-tight uppercase">
              Manchester's Local Moving Company
            </h2>

            <div class="h-1 bg-[#E53935] w-20 rounded-full"></div>

            <p class="text-base sm:text-lg text-slate-900 font-bold leading-relaxed">
              We're not a national call centre. We're not a faceless booking platform. We're a local Manchester removal company, and we're proud of it.
            </p>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
              Every move we do is handled by our own team. Real people, local to the area, who show up on time and take care of your stuff like it's their own. That's always been the way we work, and that won't change.
            </p>

            <div class="grid grid-cols-3 gap-4 pt-4 border-t border-zinc-150" id="about-metrics-grid" data-delay-step="0.1">
              <div class="text-left trust-scale-item">
                <span class="block text-xl sm:text-2xl font-black text-[#E53935] counter-up" data-target="100" data-suffix="%">0%</span>
                <span class="text-[10px] font-black uppercase text-slate-500 tracking-wider">Local Team</span>
              </div>
              <div class="text-left trust-scale-item">
                <span class="block text-xl sm:text-2xl font-black text-slate-950">Fully</span>
                <span class="text-[10px] font-black uppercase text-slate-500 tracking-wider">Insured Cover</span>
              </div>
              <div class="text-left trust-scale-item">
                <span class="block text-xl sm:text-2xl font-black text-slate-950"><span class="counter-up inline-block" data-target="5">0</span> ★★★★★</span>
                <span class="text-[10px] font-black uppercase text-slate-500 tracking-wider">Direct Reviews</span>
              </div>
            </div>
          </div>

          <!-- Visual Collaged Layout -->
          <div class="lg:col-span-5 relative" id="about-visual-collage">
            <div class="grid grid-cols-2 gap-4">
              <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50 shadow-sm relative group aspect-square">
                <img src="https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg" alt="Next Removals - Our Team in Action" title="About Next Removals: Our Team in Action" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                <div class="absolute inset-0 bg-slate-950/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-2.5">
                  <span class="text-[9px] font-black uppercase tracking-wider text-white bg-slate-950/80 px-2 py-1 rounded-md">Our Team in Action</span>
                </div>
              </div>

              <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50 shadow-sm relative group aspect-square translate-y-4">
                <img src="https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg" alt="Next Removals - Safe Van Packing Layout" title="About Next Removals: Safe Van Packing Layout" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                <div class="absolute inset-0 bg-slate-950/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-2.5">
                  <span class="text-[9px] font-black uppercase tracking-wider text-white bg-slate-950/80 px-2 py-1 rounded-md">Safe Van Packing Layout</span>
                </div>
              </div>

              <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50 shadow-sm relative group aspect-square -translate-y-4">
                <img src="https://i.ibb.co/jZDMnfGB/Whats-App-Image-2026-05-20-at-3-04-23-PM.jpg" alt="Next Removals - Secure Luton Interior" title="About Next Removals: Secure Luton Interior" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                <div class="absolute inset-0 bg-slate-950/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-2.5">
                  <span class="text-[9px] font-black uppercase tracking-wider text-white bg-slate-950/80 px-2 py-1 rounded-md">Secure Luton Interior</span>
                </div>
              </div>

              <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50 shadow-sm relative group aspect-square">
                <img src="https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg" alt="Next Removals - Delicate Bubble Wrapping" title="About Next Removals: Delicate Bubble Wrapping" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                <div class="absolute inset-0 bg-slate-950/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-2.5">
                  <span class="text-[9px] font-black uppercase tracking-wider text-white bg-slate-950/80 px-2 py-1 rounded-md">Delicate Bubble Wrapping</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Section 2: Who We Are Story -->
        <div class="py-16 border-t border-b border-zinc-200 bg-zinc-50/50 rounded-3xl p-6 sm:p-10 md:p-14 lg:p-16 mb-24 text-left" id="about-who-we-are">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14">
            <div class="lg:col-span-4">
              <span class="text-[10px] font-black tracking-widest uppercase text-[#E53935] block mb-2">
                Origin Story
              </span>
              <h3 class="text-display text-xl sm:text-2xl lg:text-[28px] font-black text-slate-950 uppercase leading-tight">
                Who We Are
              </h3>
              <p class="text-xs text-slate-500 font-bold tracking-wider uppercase mt-2">
                Built on reliable family values
              </p>
            </div>
            
            <div class="lg:col-span-8 space-y-6 text-slate-600 text-sm sm:text-base leading-relaxed">
              <p class="font-bold text-slate-955 text-base">
                Next Removals was built on a simple idea: moving house shouldn't be a nightmare.
              </p>
              
              <p>
                We've seen how stressful it gets. The last-minute changes. The chain that falls through. The removal firm that cancels on moving day. We started Next Removals because we knew there was a better way to do this.
              </p>

              <p>
                Our team is based right here in Manchester. We know Greater Manchester's roads, its neighbourhoods, its traffic. That local knowledge matters more than people realise. It means we plan better, arrive faster, and handle the awkward parts of a move that out-of-town companies don't always anticipate.
              </p>

              <div class="p-4 bg-white rounded-xl border border-zinc-200/80 flex items-start gap-3 mt-4">
                <i data-lucide="map-pin" class="h-5 w-5 text-[#E53935] shrink-0 mt-0.5"></i>
                <p class="text-xs text-slate-600 font-medium">
                  We carry out house removals across Manchester, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, and beyond. Whether you're moving a one-bed flat in the city centre or a five-bedroom family home across Greater Manchester, we've done it before and we know how to get it right.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Section 3: What We Stand For -->
        <div class="mb-24 text-center" id="about-stand-for">
          <div class="max-w-2xl mx-auto mb-16">
            <span class="text-[10px] font-black tracking-widest text-[#E53935] uppercase bg-red-50 border border-red-100 px-3 py-1 rounded-full">
              What We Stand For
            </span>
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-955 uppercase mt-4">
              Core Principles in Action
            </h2>
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-2">
              A lot of removal companies say the same things. We'd rather show you.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="rounded-2xl border border-slate-200/80 p-6 text-left flex gap-4 bg-white hover:shadow-md hover:border-[#E53935]/40 transition-all group">
              <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-full bg-red-50 text-[#E53935] border border-red-100 flex items-center justify-center shrink-0 group-hover:bg-[#E53935] group-hover:text-white transition-colors duration-300">
                <i data-lucide="thumbs-up" class="h-5 w-5"></i>
              </div>
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight">Honesty First</h3>
                <p class="text-xs text-slate-500 leading-relaxed font-semibold mt-1.5">We give you a real quote. No bait-and-switch pricing. No surprises on moving day. What we quote is what you pay.</p>
              </div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 p-6 text-left flex gap-4 bg-white hover:shadow-md hover:border-[#E53935]/40 transition-all group">
              <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-full bg-red-50 text-[#E53935] border border-red-100 flex items-center justify-center shrink-0 group-hover:bg-[#E53935] group-hover:text-white transition-colors duration-300">
                <i data-lucide="heart" class="h-5 w-5"></i>
              </div>
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight">We Treat Your Home Like Ours</h3>
                <p class="text-xs text-slate-500 leading-relaxed font-semibold mt-1.5">Furniture gets wrapped. Floors get protected. Nothing gets rushed just to finish the job faster. We care about what we're moving.</p>
              </div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 p-6 text-left flex gap-4 bg-white hover:shadow-md hover:border-[#E53935]/40 transition-all group">
              <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-full bg-red-50 text-[#E53935] border border-red-100 flex items-center justify-center shrink-0 group-hover:bg-[#E53935] group-hover:text-white transition-colors duration-300">
                <i data-lucide="message-square" class="h-5 w-5"></i>
              </div>
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-slate-955 uppercase tracking-tight">We Respond Fast</h3>
                <p class="text-xs text-slate-500 leading-relaxed font-semibold mt-1.5">You can reach us by phone or WhatsApp and you'll hear back quickly. If you're dealing with a last-minute move, that matters.</p>
              </div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 p-6 text-left flex gap-4 bg-white hover:shadow-md hover:border-[#E53935]/40 transition-all group">
              <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-full bg-red-50 text-[#E53935] border border-red-100 flex items-center justify-center shrink-0 group-hover:bg-[#E53935] group-hover:text-white transition-colors duration-300">
                <i data-lucide="truck" class="h-5 w-5"></i>
              </div>
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight">Same Day When You Need It</h3>
                <p class="text-xs text-slate-500 leading-relaxed font-semibold mt-1.5">Sometimes life doesn't give you two weeks' notice. We offer same day removals across Manchester when we have availability, because we know urgent moves are real.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Section 4: Why Families and Businesses Trust Us -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24 py-16 px-6 sm:px-10 bg-slate-950 text-white rounded-3xl relative overflow-hidden" id="about-trust">
          <div class="absolute top-0 right-0 w-80 h-80 bg-[#E53935]/5 rounded-full filter blur-2xl pointer-events-none"></div>
          
          <div class="lg:col-span-5 text-left">
            <div class="inline-flex items-center gap-1.5 text-[9px] font-black uppercase text-[#E53935] tracking-widest bg-[#E53935]/10 border border-[#E53935]/30 px-2.5 py-1 rounded-full mb-4">
              <i data-lucide="shield-check" class="h-4 w-4"></i>
              <span>Full Carrier Governance</span>
            </div>
            
            <h2 class="text-display text-2xl sm:text-3xl font-black uppercase leading-tight tracking-tight">
              Why Families & Businesses Trust Us
            </h2>
            
            <p class="text-xs text-zinc-400 font-bold tracking-wider uppercase mt-2.5 leading-relaxed">
              We focus on building long-term local trust across Greater Manchester districts.
            </p>
            
            <div class="mt-8 overflow-hidden rounded-2xl border border-white/10 bg-zinc-900/40">
              <img src="https://i.ibb.co/35z0dCWm/Chat-GPT-Image-May-31-2026-12-22-26-PM.png" alt="Families and businesses trusting professional removals in Manchester" title="Trusted Next Removals Manchester Customer Logistics Service" loading="lazy" class="w-full h-auto object-cover opacity-90" />
            </div>
          </div>

          <div class="lg:col-span-7 space-y-6 text-left">
            <div class="p-5 sm:p-6 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.04] transition-all flex items-start gap-4">
              <div class="bg-[#E53935] text-white p-2 sm:p-2.5 rounded-xl shrink-0 mt-0.5">
                <i data-lucide="check-circle" class="h-4 w-4 sm:h-5 sm:w-5"></i>
              </div>
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-white uppercase tracking-tight">Fully Insured Protection</h3>
                <p class="text-[11px] sm:text-xs text-zinc-400 leading-relaxed font-semibold mt-2">We are fully insured on every single job. This cover spans your valuable belongings in transit as well as our team while performing physical movements inside your property limits. No shortcuts, ever.</p>
              </div>
            </div>

            <div class="p-5 sm:p-6 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.04] transition-all flex items-start gap-4">
              <div class="bg-[#E53935] text-white p-2 sm:p-2.5 rounded-xl shrink-0 mt-0.5">
                <i data-lucide="check-circle" class="h-4 w-4 sm:h-5 sm:w-5"></i>
              </div>
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-white uppercase tracking-tight">Zero Subcontractors</h3>
                <p class="text-[11px] sm:text-xs text-zinc-400 leading-relaxed font-semibold mt-2">When you book with Next Removals, our core team turns up. The same dedicated, experienced specialists you consult with on day one are the ones securing your belongings safely.</p>
              </div>
            </div>

            <div class="p-5 sm:p-6 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.04] transition-all flex items-start gap-4">
              <div class="bg-[#E53935] text-white p-2 sm:p-2.5 rounded-xl shrink-0 mt-0.5">
                <i data-lucide="check-circle" class="h-4 w-4 sm:h-5 sm:w-5"></i>
              </div>
              <div>
                <h3 class="font-sans text-xs sm:text-sm font-black text-white uppercase tracking-tight">A Reputation Built on Merit</h3>
                <p class="text-[11px] sm:text-xs text-zinc-400 leading-relaxed font-semibold mt-2">Every review and recommendation was earned one move at a time from real families and local business owners across Greater Manchester. Our reputation travels by word of mouth.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Section 5: Areas Covered -->
        <div class="mb-24 text-left p-6 sm:p-10 p-12 border border-zinc-200 rounded-3xl relative overflow-hidden" id="about-areas">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
              <span class="text-[10px] font-black tracking-widest text-[#E53935] uppercase bg-red-50 border border-red-100 px-3 py-1 rounded-full">
                Regional Logistics
              </span>
              <h2 class="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-4">
                Areas We Cover
              </h2>
              <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2.5 max-w-xl">
                We carry out physical removals across the whole of Greater Manchester, as well as Liverpool and the wider North West of England.
              </p>
            </div>
            
            <a href="<?php echo esc_url( home_url( '/areas-covered/' ) ); ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-slate-955 text-white hover:bg-zinc-800 transition-colors text-xs font-black uppercase tracking-widest shrink-0 w-fit cursor-pointer">
              <span>View Interactive Map</span>
              <i data-lucide="arrow-right" class="h-4 w-4 text-[#E53935]"></i>
            </a>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Manchester</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Salford</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Stockport</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Trafford</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Oldham</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Bolton</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Rochdale</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Bury</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Wigan</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Tameside</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Altrincham</span>
            </div>
            <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800">
              <div class="h-2 w-2 rounded-full bg-[#E53935]"></div>
              <span>Preston</span>
            </div>
          </div>

          <p class="text-xs text-slate-500 font-semibold leading-relaxed mt-8 bg-zinc-50 rounded-xl p-4 border border-zinc-150 inline-block font-sans">
            Not sure whether we cover your location? If you are moving anywhere in the North West, just give us a call! We regularly carry out same-day cross-region transits.
          </p>
        </div>

        <!-- Section 6: Ready to Book? -->
        <div class="rounded-3xl border border-zinc-200 p-8 sm:p-12 md:p-16 text-center bg-radial from-red-50/20 via-white to-white relative" id="about-cta">
          <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom,rgba(229,57,53,0.02),transparent_60%)] pointer-events-none"></div>
          
          <div class="max-w-2xl mx-auto space-y-6">
            <span class="text-[10px] font-black tracking-widest text-[#E53935] uppercase bg-[#E53935]/10 border border-[#E53935]/30 px-3 py-1 rounded-full">
              Get Started Today
            </span>
            
            <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black text-slate-950 uppercase leading-tight tracking-tight">
              Ready to Book Your Move?
            </h2>
            
            <p class="text-sm sm:text-base text-slate-600 font-semibold leading-relaxed max-w-xl mx-auto">
              If you're planning a house move in Manchester, we'd love to help. Get in touch for a free quote with no obligation. We'll give you a clear price and answer any questions you have.
            </p>

            <div class="bg-[#E53935]/5 border border-[#E53935]/25 p-3.5 rounded-xl inline-block text-[11px] sm:text-xs text-[#E53935] font-black uppercase tracking-widest max-w-xs mx-auto">
              🔥 Same day bookings welcome. We respond fast.
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-center gap-4">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-750 px-8 py-4 text-center text-xs font-black text-white uppercase tracking-widest transition-all shadow-md shadow-red-500/15 hover:shadow-lg active:scale-[0.98] cursor-pointer flex items-center justify-center gap-2">
                <span>Get Free Quote</span>
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
              </button>
              
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full bg-slate-950 hover:bg-zinc-800 px-8 py-4 text-center text-xs font-black text-white uppercase tracking-widest transition-all flex items-center justify-center gap-2 cursor-pointer">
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
