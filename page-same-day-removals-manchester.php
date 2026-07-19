<?php
/**
 * Template Name: Same Day Removals
 * The template for displaying the Same Day Removals page (page-same-day-removals.php)
 */

get_header(); ?>

<main class="flex-1 w-full">
    <div class="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="same-day-removals-page-root">
      
      <!-- Design-packed blueprint background overlays -->
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.04),transparent_50%)] pointer-events-none"></div>
      <div class="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.02),transparent_50%)] pointer-events-none"></div>

      <!-- Hero Breadcrumb Header block -->
      <div class="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="same-day-hero-bar">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 class="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-955 uppercase mt-0 leading-none">
                Same Day Removals Manchester
              </h1>
              <p class="text-sm font-semibold text-slate-500 mt-2">
                Fast, Reliable, Fully Insured Emergency Moving Support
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
              <span class="text-slate-950 font-bold">Same Day Removals</span>
            </div>
          </div>
        </div>
      </div>

      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Lead Split Section: Title H1 & Left Side Content / Right Image -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24" id="same-day-intro-grid">
          <div class="lg:col-span-7 space-y-6 text-left">
            <span class="inline-flex h-2 w-16 rounded-full bg-[#E53935]"></span>
            <h2 class="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-950 leading-tight uppercase mt-0">
              Sometimes You Don't Have Two Weeks to Plan
            </h2>

            <p class="text-base sm:text-lg text-slate-950 font-bold leading-relaxed">
              Sometimes you don't even have two days. A chain collapses and your completion date moves forward overnight. A landlord issues notice with less notice than they should. A relationship ends and you need to be out now. A removal company cancels on you the morning of the move.
            </p>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              These things happen in Manchester every day. When they happen to you, you need a removal team that answers the phone, moves quickly, and gets the job done properly — today. Whether you are dealing with an unexpected tenancy shift or rapid relocation, we are here to support you.
            </p>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-sans">
              That's what Next Removals is here for. We offer same day removals as well as standard <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="text-[#E53935] hover:text-slate-955 underline font-black inline">house removals in Manchester</a>. If you have no time left to pack your own household items, you can combine this with our <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="text-[#E53935] hover:text-slate-955 underline font-black inline">professional packing service Manchester</a> to secure everything prior to loading. To check if our rapid response trucks are available near you today, view our comprehensive <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="text-[#E53935] hover:text-slate-955 underline font-black inline">areas we serve</a>. For legal advice or tenancy updates during stressful household departures, you can review <a href="https://www.citizensadvice.org.uk/housing/renting-a-home/tenancy-agreements/" target="_blank" rel="noopener noreferrer" class="text-[#E53935] hover:text-[#E53935]/80 underline font-black inline-flex items-center gap-0.5">Citizens Advice guidelines on tenancy agreements and emergency situations</a>.
            </p>

            <div class="p-4 bg-red-50/60 border border-red-100 rounded-2xl flex items-center gap-3 max-w-xl text-xs font-semibold text-slate-800">
              <i data-lucide="zap" class="h-5 w-5 text-[#E53935] shrink-0 animate-bounce"></i>
              <span><strong>Need quick help?</strong> Emergency vehicles are stationed across Greater Manchester right now.</span>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-750 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 transform hover:scale-105 active:scale-95 duration-200">
                <i data-lucide="phone" class="h-4.5 w-4.5"></i>
                <span>Call Now (+44 7345 889207)</span>
              </a>
              <a href="https://wa.link/um3ucf" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto rounded-full border border-green-500 bg-white hover:bg-green-50 text-green-600 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2 hover:shadow-md hover:shadow-green-500/5 transform hover:scale-105 active:scale-95 duration-200">
                <i data-lucide="message-square" class="h-4.5 w-4.5"></i>
                <span>WhatsApp Us</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-5" id="same-day-hero-visual-card">
            <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:rotate-1 hover:scale-[1.01] transition-all duration-300">
              <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img src="https://i.ibb.co/RVLgMGn/23769.jpg" alt="Next Removals same-day rapid response removal transit van parked in Manchester" title="Same Day Removals Transit Van - Next Removals" loading="lazy" class="w-full h-full object-cover" />
                <div class="absolute top-4 left-4 bg-[#E53935] text-white font-sans text-[9px] font-black tracking-widest uppercase px-3.5 py-1.5 rounded-full select-none shadow-sm flex items-center gap-1.5 animate-pulse">
                  <span class="h-1.5 w-1.5 rounded-full bg-white block animate-ping"></span>
                  EMERGENCY DISPATCH ON-CALL
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- When You Need Same Day Removals Section -->
        <div class="py-20 border-t border-zinc-200 mb-24 relative" id="when-you-need-section">
          <div class="max-w-3xl text-left mb-16 relative">
            <h2 class="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-950 uppercase tracking-tight mt-0">
              When You Need Same Day Removals
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2 uppercase tracking-wide">
              People book same day removals for all kinds of reasons. Here are the situations we deal with most across Greater Manchester:
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 text-left z-10 relative font-sans">
            <!-- Item 1 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[220px]">
              <span class="text-7xl text-slate-200/20 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">01</span>
              <div class="space-y-4 relative z-10">
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-sm group-hover:shadow-md group-hover:shadow-red-500/15 duration-350 transition-all transform group-hover:scale-110">
                    <i data-lucide="frown" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="space-y-2">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight leading-normal group-hover:text-red-700 transition-colors">Removal company let you down</h3>
                  <p class="text-xs text-slate-600 font-semibold leading-relaxed max-w-[95%]">You had it booked. They cancelled this morning. You still need to move today. We'll do our best to step in.</p>
                </div>
              </div>
            </div>

            <!-- Item 2 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[220px]">
              <span class="text-7xl text-slate-200/20 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">02</span>
              <div class="space-y-4 relative z-10">
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-sm group-hover:shadow-md group-hover:shadow-red-500/15 duration-350 transition-all transform group-hover:scale-110">
                    <i data-lucide="activity" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="space-y-2">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-955 uppercase tracking-tight leading-normal group-hover:text-red-700 transition-colors">Chain collapse or completion date change</h3>
                  <p class="text-xs text-slate-600 font-semibold leading-relaxed max-w-[95%]">Property sales move unpredictably. When your solicitor calls with a new date, we respond fast.</p>
                </div>
              </div>
            </div>

            <!-- Item 3 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[220px]">
              <span class="text-7xl text-slate-200/20 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">03</span>
              <div class="space-y-4 relative z-10">
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-sm group-hover:shadow-md group-hover:shadow-red-500/15 duration-350 transition-all transform group-hover:scale-110">
                    <i data-lucide="calendar" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="space-y-2">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight leading-normal group-hover:text-red-700 transition-colors">End of tenancy at short notice</h3>
                  <p class="text-xs text-slate-600 font-semibold leading-relaxed max-w-[95%]">Landlord needs the property back urgently, or you've found somewhere new and need to move immediately.</p>
                </div>
              </div>
            </div>

            <!-- Item 4 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[220px]">
              <span class="text-7xl text-slate-200/20 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">04</span>
              <div class="space-y-4 relative z-10">
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-sm group-hover:shadow-md group-hover:shadow-red-500/15 duration-350 transition-all transform group-hover:scale-110">
                    <i data-lucide="flame" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="space-y-2">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-955 uppercase tracking-tight leading-normal group-hover:text-red-700 transition-colors">Emergency housing situation</h3>
                  <p class="text-xs text-slate-600 font-semibold leading-relaxed max-w-[95%]">Flooding, fire damage, heating failure, domestic circumstances. When a home becomes uninhabitable without warning, we help people move fast.</p>
                </div>
              </div>
            </div>

            <!-- Item 5 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[220px]">
              <span class="text-7xl text-slate-200/20 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">05</span>
              <div class="space-y-4 relative z-10">
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-sm group-hover:shadow-md group-hover:shadow-red-500/15 duration-350 transition-all transform group-hover:scale-110">
                    <i data-lucide="sparkles" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="space-y-2">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight leading-normal group-hover:text-red-700 transition-colors">Bought furniture you can't transport</h3>
                  <p class="text-xs text-slate-600 font-semibold leading-relaxed max-w-[95%]">Sofa, wardrobe, or appliance collected today and needs delivering to your home.</p>
                </div>
              </div>
            </div>

            <!-- Item 6 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[220px]">
              <span class="text-7xl text-slate-200/20 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">06</span>
              <div class="space-y-4 relative z-10">
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-sm group-hover:shadow-md group-hover:shadow-red-500/15 duration-350 transition-all transform group-hover:scale-110">
                    <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="space-y-2">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-955 uppercase tracking-tight leading-normal group-hover:text-red-700 transition-colors">Student emergency move</h3>
                  <p class="text-xs text-slate-600 font-semibold leading-relaxed max-w-[95%]">Eviction, flat issues, or a last-minute switch in student accommodation.</p>
                </div>
              </div>
            </div>

            <!-- Item 7 -->
            <div class="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[220px]">
              <span class="text-7xl text-slate-200/20 group-hover:text-[#E53935]/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">07</span>
              <div class="space-y-4 relative z-10">
                <div class="flex items-center justify-between">
                  <div class="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-sm group-hover:shadow-md group-hover:shadow-red-500/15 duration-350 transition-all transform group-hover:scale-110">
                    <i data-lucide="key" class="h-5 w-5"></i>
                  </div>
                </div>
                <div class="space-y-2">
                  <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight leading-normal group-hover:text-red-700 transition-colors">Got the keys earlier than expected</h3>
                  <p class="text-xs text-slate-600 font-semibold leading-relaxed max-w-[95%]">Great news, but now you need to move in sooner than planned.</p>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-12 p-5 bg-zinc-50 border border-zinc-200 rounded-3xl text-left font-semibold relative z-10 max-w-4xl shadow-xs">
            <p class="text-slate-800 text-sm leading-relaxed flex items-center gap-3">
              <span class="flex h-5 w-5 rounded-full bg-red-100 text-[#E53935] items-center justify-center text-xs shrink-0 font-bold font-mono">!</span>
              <span><strong>Whatever your situation, call us.</strong> We won't judge how it happened. We'll just focus on whether we can help you today.</span>
            </p>
          </div>
        </div>

        <!-- Pricing Estimator & Premium Costs Section -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center py-20 border-t border-zinc-200 mb-24" id="same-day-cost-details">
          <div class="lg:col-span-7 text-left space-y-6">
            <span class="inline-flex h-2 w-16 bg-[#E53935] rounded-full"></span>
            <h2 class="text-display text-2xl sm:text-3xl md:text-3xl font-black text-slate-955 uppercase mt-0 lg:leading-tight">
              How Much Do Same Day Removals Cost in Manchester?
            </h2>
            
            <p class="text-slate-900 text-sm sm:text-base font-bold leading-relaxed">
              Same day removals cost slightly more than planned bookings. That's honest and it's the reality across all removal companies — last-minute availability has a premium because it means reorganising schedules and prioritising your job above others.
            </p>

            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">
              Same day moves typically run <strong>25 to 40% more</strong> than the equivalent standard booking. The exact premium depends on timing, availability, and how much notice we have.
            </p>

            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">
              To support you fully in a stressful event, we arrange complete packaging and loading helpers, ensuring even the physical burden of putting fragile pieces inside boxes is fully handled.
            </p>

            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
              What we always give you is a <strong>fixed price</strong> over the phone before we come out. You won't get to the end of the job and find a different number on the invoice.
            </p>

            <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 cursor-pointer transform hover:scale-105 active:scale-95 duration-200">
                <i data-lucide="phone" class="h-4.5 w-4.5"></i>
                <span>Call Now (+44 7345 889207)</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:scale-[1.01] transition-all duration-300">
              <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img src="https://i.ibb.co/sd1qywtN/18194.jpg" alt="Professional packing boxes and wrapping materials ready for same-day emergency removal loading" title="Packaging and Protection Equipment - Next Removals" loading="lazy" class="w-full h-full object-cover" />
                <div class="absolute top-4 right-4 bg-red-500 text-white font-sans text-[9px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none shadow-sm flex items-center gap-1">
                  <span>PACKING EQUIPMENT INCLUDED</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Same Day Removals vs Standard Removals with beautiful split images -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center py-20 border-t border-zinc-200 mb-24" id="comparison-section">
          <div class="lg:col-span-7 text-left space-y-6">
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              Same Day vs Standard Removals
            </h2>
            
            <p class="text-slate-900 text-sm font-bold leading-relaxed">
              The service itself is identical. Same team, same van, same furniture blankets and protection, same fully insured job.
            </p>

            <p class="text-slate-600 text-xs sm:text-sm font-semibold leading-relaxed">
              The difference is timing. A standard removal is planned days or weeks in advance, giving us time to arrange the optimal crew and vehicle for your specific move. A same day removal works with whoever is available today and whatever we can rearrange in our schedule.
            </p>

            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
              If there's any chance you can give us even 24 to 48 hours' notice, that improves everything — availability, price, and team size. But if today is what you need, call us and we'll see what we can do.
            </p>
          </div>

          <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:scale-[1.01] transition-all duration-300">
              <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img src="https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg" alt="Next Removals loaders lifting heavy items and organizing the transit unit with packing blankets" title="Rapid Move Operations Van - Next Removals" loading="lazy" class="w-full h-full object-cover" />
              </div>
            </div>
          </div>
        </div>

        <!-- Why Call Next Removals for Same Day Section -->
        <div class="py-20 border-t border-zinc-200 mb-24 relative overflow-hidden" id="why-choose-same-day-section">
          <div class="max-w-3xl text-left mb-16">
            <h2 class="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-950 uppercase tracking-tight mt-0">
              Why Call Next Removals for Same Day?
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2 uppercase tracking-wide">
              We stand apart during last-minute emergencies. Here is how we safeguard your move:
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left font-sans">
            <!-- Pillar 1 -->
            <div class="p-8 border border-zinc-200 rounded-3xl bg-white hover:shadow-lg transition-all duration-200 space-y-4">
              <div class="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] border border-red-100">
                <i data-lucide="phone" class="h-5 w-5"></i>
              </div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">We answer the phone</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">When you're in a stressful situation and you need help today, the last thing you need is voicemail. Call or WhatsApp us and you'll get a real response, fast.</p>
            </div>

            <!-- Pillar 2 -->
            <div class="p-8 border border-zinc-200 rounded-3xl bg-white hover:shadow-lg transition-all duration-200 space-y-4">
              <div class="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] border border-red-100">
                <i data-lucide="check-check" class="h-5 w-5"></i>
              </div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">We're honest about availability</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">If we can't do it today, we'll tell you straight rather than stringing you along. We'd rather help you find an alternative than waste your time.</p>
            </div>

            <!-- Pillar 3 -->
            <div class="p-8 border border-zinc-200 rounded-3xl bg-white hover:shadow-lg transition-all duration-200 space-y-4">
              <div class="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] border border-red-100">
                <i data-lucide="dollar-sign" class="h-5 w-5"></i>
              </div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-955 uppercase tracking-tight m-0">Fixed price, always</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">Even for same day and emergency moves, we quote a fixed price before we come out. No hourly rate that runs away. No invoice surprises at the end.</p>
            </div>

            <!-- Pillar 4 -->
            <div class="p-8 border border-zinc-200 rounded-3xl bg-white hover:shadow-lg transition-all duration-200 space-y-4">
              <div class="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] border border-red-100">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
              </div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">Fully insured on every job</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">The urgency of a same day move doesn't change our insurance cover. Your belongings are protected the same as any standard removal.</p>
            </div>

            <!-- Pillar 5 -->
            <div class="p-8 border border-zinc-200 rounded-3xl bg-white hover:shadow-lg transition-all duration-200 space-y-4">
              <div class="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] border border-red-100">
                <i data-lucide="map-pin" class="h-5 w-5"></i>
              </div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-955 uppercase tracking-tight m-0">Local Manchester team</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">We know the streets, the traffic patterns, and the access quirks of Greater Manchester. That matters when speed is everything.</p>
            </div>

            <!-- Pillar 6 -->
            <div class="p-8 border border-zinc-200 rounded-3xl bg-white hover:shadow-lg transition-all duration-200 space-y-4">
              <div class="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] border border-red-100">
                <i data-lucide="heart" class="h-5 w-5"></i>
              </div>
              <h3 class="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">No judgment</h3>
              <p class="text-xs text-slate-500 font-semibold leading-relaxed">Whatever the circumstances that led to a same day move, we're here to help — not to ask questions.</p>
            </div>
          </div>
        </div>

        <!-- Areas We Cover for Same Day Removals -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center py-20 border-t border-zinc-200 mb-24" id="areas-covered-same-day">
          <div class="lg:col-span-7 text-left space-y-4">
            <span class="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 px-3 py-1.5 rounded-full inline-block select-none">
              RAPID DEPLOYMENT GEOGRAPHY
            </span>
            <h2 class="text-display text-2xl sm:text-3xl md:text-3xl font-black text-slate-950 uppercase mt-0">
              Areas We Cover for Same Day Removals
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed uppercase tracking-tight">
              We respond to same day removal requests across Manchester and Greater Manchester, including:
            </p>

            <div class="p-8 border border-zinc-250 bg-zinc-50 rounded-3xl space-y-4 font-sans">
              <p class="text-slate-850 text-xs sm:text-sm font-bold leading-relaxed m-0">
                Manchester city centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, Chorlton, Didsbury, Fallowfield, Ancoats, Sale, Stretford, Eccles, Withington, and surrounding areas.
              </p>
              <p class="text-slate-600 text-xs font-semibold leading-relaxed m-0">
                The closer you are to central Manchester, the faster we can reach you. If you're in outer Greater Manchester, call us — we'll give you an honest timeframe.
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
                <img src="https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg" alt="Movers packing transit crates and secure logistics on the ground in Greater Manchester" title="Loaders Packing Boxes Carefully - Next Removals" loading="lazy" class="w-full h-full object-cover" />
              </div>
            </div>
          </div>
        </div>

        <!-- CLOSING CTA SECTION -->
        <div class="p-8 sm:p-14 border border-zinc-200 rounded-3xl bg-zinc-50 mb-12 text-left relative overflow-hidden" id="final-closing-block">
          <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,rgba(229,57,53,0.04),transparent_55%)] pointer-events-none"></div>
          
          <div class="max-w-3xl text-left space-y-6 relative z-10 font-sans">
            <span class="inline-flex h-2 w-16 bg-[#E53935] rounded-full"></span>
            <h2 class="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-955 uppercase mt-0">
              Need to Move Today in Manchester? Call Us Now
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm font-semibold leading-relaxed font-sans">
              Don't spend time searching. Call Next Removals and find out in minutes whether we have availability today. We're honest, fast, and fully insured — and if we can help you today, we will.
            </p>

            <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 cursor-pointer transform hover:scale-105 active:scale-95 duration-200">
                <i data-lucide="phone" class="h-4.5 w-4.5 animate-pulse"></i>
                <span>Call Now (+44 7345 889207)</span>
              </a>
              <a href="https://wa.link/um3ucf" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto rounded-full border border-green-500 bg-white hover:bg-green-50 text-green-600 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2 hover:shadow-md hover:shadow-green-500/5 cursor-pointer transform hover:scale-105 active:scale-95 duration-200">
                <i data-lucide="message-square" class="h-4.5 w-4.5"></i>
                <span>WhatsApp Us</span>
              </a>
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full border border-zinc-200 bg-white hover:bg-zinc-50 text-slate-900 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2 cursor-pointer shadow-sm transform hover:scale-105 active:scale-95 duration-200">
                <i data-lucide="check" class="h-4 w-4 text-[#E53935]"></i>
                <span>Get Free Quote</span>
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
</main>

<?php get_footer(); ?>
