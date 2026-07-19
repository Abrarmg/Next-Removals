<?php
/**
 * Template Name: Home Page
 * The template for displaying the homepage (front-page.php)
 */

get_header(); ?>

<main class="flex-1 w-full">
    <!-- Structured Schema.org JSON-LD LocalBusiness Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Next Removals",
        "description": "Professional house removals company serving Manchester and Greater Manchester. Fully insured, same day available.",
        "url": "<?php echo esc_url( home_url( '/' ) ); ?>",
        "telephone": "+447345889207",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Manchester",
            "addressRegion": "Greater Manchester",
            "addressCountry": "GB"
        },
        "areaServed": [
            "Manchester", "Salford", "Stockport", "Trafford", "Oldham",
            "Bolton", "Rochdale", "Bury", "Wigan", "Tameside",
            "Altrincham", "Preston", "Liverpool"
        ],
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "5",
            "reviewCount": "169"
        },
        "openingHours": "Mo-Su 07:00-21:00",
        "priceRange": "££"
    }
    </script>

    <!-- Structured Schema.org JSON-LD FAQPage Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "How much do house removals cost in Manchester?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "The cost depends on the size of your home, how far you're moving, and whether you need any extras like packing. Every move is different, so we always assess your specific requirements and give you a fixed quote upfront — no hidden charges and no surprises on the day."
                }
            },
            {
                "@type": "Question",
                "name": "Do you provide a packing service?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Yes. Our team can pack your full home or just the rooms you'd rather not deal with yourself. We use proper removal boxes, bubble wrap, and packing paper to make sure everything arrives safely. Just let us know when you get in touch and we'll include it in your quote."
                }
            },
            {
                "@type": "Question",
                "name": "Can you move us same day?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "In many cases, yes. We offer same day removals across Manchester when our schedule allows. The sooner you call, the better your chances of getting a slot. We'd recommend calling before midday for same day bookings."
                }
            },
            {
                "@type": "Question",
                "name": "Are you fully insured?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Yes. Next Removals is fully insured, so your belongings are covered throughout the move. We carry goods in transit insurance and public liability cover on every job."
                }
            }
        ]
    }
    </script>

    <section id="home" class="relative overflow-hidden py-20 text-white md:py-28 bg-slate-950 border-b border-slate-900">
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img 
                src="https://i.ibb.co/Nn6hx3kZ/Whats-App-Image-2026-05-29-at-4-54-44-PM.jpg"
                alt="Next Removals van and truck fleet preparing for house removals in Manchester"
                title="Manchester House Removals Truck Fleet - Next Removals"
                width="1920"
                height="1280"
                fetchpriority="high"
                loading="eager"
                class="hero-bg-img absolute inset-0 h-full w-full object-cover pointer-events-none opacity-90"
            />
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
                            House Removals<br class="sm:block hidden" />
                            Manchester<span class="text-[#E53935] inline-block ml-0.5 select-none">.</span>
                        </h1>
                        <div class="h-1.5 w-16 bg-[#E53935]"></div>
                        <h2 class="hero-subheadline text-lg sm:text-xl md:text-2xl font-bold text-slate-200 tracking-tight">
                            Professional & Reliable Moving Company
                        </h2>
                    </div>

                    <p class="max-w-xl text-sm sm:text-base leading-relaxed font-semibold text-slate-300">
                        Fast, stress-free house and business relocations across Greater Manchester. Fully licensed, comprehensive insurance, and on-time service from your trusted local removal experts.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <button class="hero-cta-btn quote-trigger-btn group/btnQuote relative inline-flex items-center justify-center gap-2 rounded-full bg-[#E53935] px-8 py-4 text-xs font-black uppercase tracking-widest text-white shadow-sm transition-all duration-200 hover:bg-[#c62828] hover:scale-[1.01] active:scale-[0.99] cursor-pointer">
                            <span>Get Free Quote</span>
                            <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-white transition-all duration-300 group-hover/btnQuote:w-full"></span>
                        </button>
                        <a href="tel:+447345889207" class="hero-cta-btn group/btnCall inline-flex items-center justify-center gap-2 rounded-full border-2 border-slate-700 px-8 py-[14px] text-xs font-black uppercase tracking-widest text-white hover:bg-white hover:text-slate-950 transition-all duration-200 cursor-pointer">
                            <i data-lucide="phone" class="h-4 w-4 shrink-0 transition-transform group-hover/btnCall:scale-110"></i>
                            <span>Call Us</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Hero Estimate Form -->
                <div class="lg:col-span-5 lg:col-start-8" id="quote-widget-box">
                    <div class="relative rounded-2xl border border-slate-800 bg-slate-950 p-8 md:p-10 shadow-2xl overflow-hidden">
                        <div class="mb-4">
                            <div class="space-y-1">
                                <h3 class="font-sans text-xl font-black text-white uppercase tracking-tight flex items-center gap-2">
                                    <i data-lucide="truck" class="h-5 w-5 text-[#E53935] shrink-0"></i>
                                    Get Free Quote
                                </h3>
                                <p class="text-[11px] text-slate-400 font-bold leading-relaxed">
                                    Fill out the below form to get the free quote from our expert team.
                                </p>
                            </div>
                        </div>

                        <div class="h-px bg-slate-800 my-5"></div>

                        <form id="hero-quote-form" class="space-y-4">
                            <div>
                                <label for="name-input" class="block text-[10px] font-black text-slate-300 tracking-wider uppercase mb-1">
                                    Your Name <span class="text-[#E53935] font-bold">*</span>
                                </label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                        <i data-lucide="user" class="h-4 w-4 text-slate-500"></i>
                                    </div>
                                    <input id="name-input" type="text" name="name" required placeholder="e.g. Sarah Taylor" class="w-full rounded-full border border-slate-800 bg-slate-950/40 pl-10 pr-4 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 font-medium transition-all focus:outline-none focus:ring-2 focus:border-[#E53935] focus:ring-[#E53935]/15" />
                                </div>
                                <p class="error-name-hero hidden mt-1 text-[10px] font-bold text-red-450"></p>
                            </div>

                            <div>
                                <label for="phone-input" class="block text-[10px] font-black text-slate-300 tracking-wider uppercase mb-1">
                                    Contact Phone <span class="text-[#E53935] font-bold">*</span>
                                </label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                        <i data-lucide="phone" class="h-4 w-4 text-slate-500"></i>
                                    </div>
                                    <input id="phone-input" type="tel" name="phone" required placeholder="e.g. 07700 900077" class="w-full rounded-full border border-slate-800 bg-slate-950/40 pl-10 pr-4 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 font-medium transition-all focus:outline-none focus:ring-2 focus:border-[#E53935] focus:ring-[#E53935]/15" />
                                </div>
                                <p class="error-phone-hero hidden mt-1 text-[10px] font-bold text-red-450"></p>
                            </div>

                            <div>
                                <label for="email-input" class="block text-[10px] font-black text-slate-300 tracking-wider uppercase mb-1">
                                    Email Address <span class="text-[#E53935] font-bold">*</span>
                                </label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                        <i data-lucide="mail" class="h-4 w-4 text-slate-500"></i>
                                    </div>
                                    <input id="email-input" type="email" name="email" required placeholder="sarah.taylor@example.com" class="w-full rounded-full border border-slate-800 bg-slate-950/40 pl-10 pr-4 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 font-medium transition-all focus:outline-none focus:ring-2 focus:border-[#E53935] focus:ring-[#E53935]/15" />
                                </div>
                                <p class="error-email-hero hidden mt-1 text-[10px] font-bold text-red-450"></p>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="from-postcode" class="block text-[10px] font-black text-slate-300 tracking-wider uppercase mb-1">
                                        From (Postcode) <span class="text-[#E53935] font-bold">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                            <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#E53935]"></i>
                                        </div>
                                        <input id="from-postcode" type="text" name="fromPostcode" required placeholder="M1 1AD" class="w-full rounded-full border border-slate-800 bg-slate-955/40 pl-9 pr-3 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 uppercase font-mono transition-all focus:outline-none focus:ring-2 focus:border-[#E53935] focus:ring-[#E53935]/15" />
                                    </div>
                                    <p class="error-from-hero hidden mt-1 text-[9px] font-bold text-red-450"></p>
                                </div>

                                <div>
                                    <label for="to-postcode" class="block text-[10px] font-black text-slate-300 tracking-wider uppercase mb-1">
                                        To (Postcode) <span class="text-[#E53935] font-bold">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                            <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#E53935]"></i>
                                        </div>
                                        <input id="to-postcode" type="text" name="toPostcode" required placeholder="SK4 3AQ" class="w-full rounded-full border border-slate-800 bg-slate-955/40 pl-9 pr-3 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 uppercase font-mono transition-all focus:outline-none focus:ring-2 focus:border-[#E53935] focus:ring-[#E53935]/15" />
                                    </div>
                                    <p class="error-to-hero hidden mt-1 text-[9px] font-bold text-red-450"></p>
                                </div>
                            </div>

                            <button type="submit" class="w-full rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.01] active:scale-[0.99] transition-all duration-200 py-3.5 text-center text-xs sm:text-sm font-black uppercase tracking-widest text-white shadow-md flex items-center justify-center gap-2 cursor-pointer mt-6">
                                <span class="normal-state">Get My Free Quote</span>
                                <span class="loading-state hidden flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>Formulating Logistics Range...</span>
                                </span>
                            </button>
                        </form>

                        <p class="mt-4 text-center text-[10px] text-slate-400 font-bold tracking-tight">
                            🔒 GDPR Secure. We safeguard your contact details & never spam.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section id="why-choose" class="py-20 md:py-26 bg-zinc-50 scroll-mt-32 border-b border-zinc-200 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-16 lg:items-start">
                
                <!-- Left Column -->
                <div class="lg:col-span-5 space-y-8 lg:sticky lg:top-24 reveal-fade-up">
                    <div class="space-y-4">
                        <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-[1.2] uppercase">
                            We Are The Best <br class="hidden sm:inline" />
                            House Removal Company <br class="hidden sm:inline" />
                            In Manchester
                        </h2>
                        <div class="h-1.5 w-16 bg-[#E53935]"></div>
                    </div>

                    <div class="space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
                        <p>
                            Moving house is stressful enough. The last thing you need is a removal company that shows up late, rushes your belongings, or hits you with surprise fees on the day.
                        </p>
                        <p>
                            At Next Removals, we do things differently. We're a local Manchester team, and we treat every move like it's our own. From the moment you get in touch to the last box carried through your door, you'll know exactly what's happening and who to call.
                        </p>
                    </div>

                    <div class="p-5 border-l-4 border-[#E53935] bg-white rounded-r-2xl border border-zinc-200 border-l-0 shadow-sm">
                        <p class="font-bold text-slate-900 text-sm leading-none uppercase tracking-wide">
                            Here's what you get when you book with us:
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-zinc-200">
                        <div class="p-4 bg-white border border-zinc-200 rounded-2xl shadow-xs hero-trust-item">
                            <p class="text-2xl font-black text-[#E53935] tracking-tight counter-up" data-target="100" data-suffix="%">0%</p>
                            <p class="mt-1 text-[9px] font-black text-slate-500 uppercase tracking-widest leading-none">Satisfaction Guaranteed</p>
                        </div>
                        <div class="p-4 bg-white border border-zinc-200 rounded-2xl shadow-xs hero-trust-item">
                            <p class="text-2xl font-black text-slate-955 tracking-tight counter-up" data-target="2400" data-suffix="+">0+</p>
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
                        <img src="https://i.ibb.co/qF3b2Qwk/12404.jpg" alt="Next Removals professional House Removals team in Manchester" title="Professional House Removals - Next Removals" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102" />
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
                            <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="group/btnLink inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-slate-955 hover:text-[#E53935] transition-colors duration-200 cursor-pointer">
                                <span>Learn More</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1 text-[#E53935]"></i>
                            </a>
                            <button class="quote-trigger-btn inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>Book Now</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Service 2: Packing Services -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up delay-100 hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <img src="https://i.ibb.co/sd1qywtN/18194.jpg" alt="Next Removals professional Packing Services team in Manchester" title="Professional Packing Services - Next Removals" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102" />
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
                            <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="group/btnLink inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-slate-955 hover:text-[#E53935] transition-colors duration-200 cursor-pointer">
                                <span>Learn More</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1 text-[#E53935]"></i>
                            </a>
                            <button class="quote-trigger-btn inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>Book Now</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Service 3: Commercial Moving -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up delay-200 hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <img src="https://i.ibb.co/Y75bs8gx/66036.jpg" alt="Next Removals professional Commercial Moving team in Manchester" title="Professional Commercial Moving - Next Removals" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102" />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all group-hover:scale-105 group-hover:bg-red-100">
                                    <i data-lucide="briefcase" class="h-5 w-5 text-[#E53935]"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900 tracking-tight leading-snug">Commercial Moving</h3>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Office and business relocations executed efficiently with minimal operational downtime.</p>
                        </div>
                        <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                            <a href="<?php echo esc_url( home_url( '/commercial-moving-manchester/' ) ); ?>" class="group/btnLink inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-slate-955 hover:text-[#E53935] transition-colors duration-200 cursor-pointer">
                                <span>Learn More</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1 text-[#E53935]"></i>
                            </a>
                            <button class="quote-trigger-btn inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>Book Now</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Service 4: Furniture Moving -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <img src="https://i.ibb.co/qF3b2Qwk/12404.jpg" alt="Next Removals professional Furniture Moving team in Manchester" title="Professional Furniture Moving - Next Removals" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102" />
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
                            <a href="<?php echo esc_url( home_url( '/furniture-moving-manchester/' ) ); ?>" class="group/btnLink inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-slate-955 hover:text-[#E53935] transition-colors duration-200 cursor-pointer">
                                <span>Learn More</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1 text-[#E53935]"></i>
                            </a>
                            <button class="quote-trigger-btn inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>Book Now</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Service 5: Same Day Removals -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up delay-100 hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <img src="https://i.ibb.co/RVLgMGn/23769.jpg" alt="Next Removals professional Same Day Removals team in Manchester" title="Professional Same Day Removals - Next Removals" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102" />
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
                            <a href="<?php echo esc_url( home_url( '/same-day-removals-manchester/' ) ); ?>" class="group/btnLink inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-slate-955 hover:text-[#E53935] transition-colors duration-200 cursor-pointer">
                                <span>Learn More</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1 text-[#E53935]"></i>
                            </a>
                            <button class="quote-trigger-btn inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>Book Now</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Service 6: Man & Van Manchester -->
                <div class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full reveal-fade-up delay-200 hover-lift">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                        <img src="https://i.ibb.co/vCxFqRKf/image.png" alt="Next Removals professional Man and Van team in Manchester" title="Professional Man and Van - Next Removals" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-102" />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all group-hover:scale-105 group-hover:bg-red-100">
                                    <i data-lucide="truck" class="h-5 w-5 text-[#E53935]"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-955 tracking-tight leading-snug">Man & Van Manchester</h3>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed font-semibold">Cost-effective option for smaller home relocations or single items delivery.</p>
                        </div>
                        <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                            <a href="<?php echo esc_url( home_url( '/man-and-van-manchester/' ) ); ?>" class="group/btnLink inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-slate-955 hover:text-[#E53935] transition-colors duration-200 cursor-pointer">
                                <span>Learn More</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1 text-[#E53935]"></i>
                            </a>
                            <button class="quote-trigger-btn inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer">
                                <span>Book Now</span>
                            </button>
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
                <span class="block text-4xl sm:text-6xl md:text-7xl lg:text-[84px] font-black tracking-[0.15em] text-transparent leading-none uppercase select-none" style="WebkitTextStroke: 2px rgba(15, 23, 42, 0.08); WebkitTextFillColor: transparent; fontFamily: 'Inter, system-ui, sans-serif';" id="how-it-works-backdrop-text">3 STEP PROCESS</span>
                <div class="mt-4 md:mt-2 flex flex-col items-center justify-center pointer-events-auto" id="how-it-works-headings">
                    <div class="flex items-center justify-center gap-2.5 mb-3" id="how-it-works-badge">
                        <div class="w-8 h-[2px] bg-[#E53935]"></div>
                        <span class="text-[10px] sm:text-xs font-black tracking-widest text-slate-500 uppercase">THE SIMPLE SOLUTION TO MOVING</span>
                    </div>
                    <h2 class="text-display text-2xl sm:text-3xl md:text-[36px] font-black tracking-tight text-slate-955 max-w-2xl mx-auto leading-tight uppercase" id="how-it-works-main-title">When You Use Next Removals, Moving Is Easy.</h2>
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
                    
                    <div class="flex flex-wrap justify-center gap-2.5 max-w-3xl mx-auto">
                        <?php
                        $badge_areas = array(
                            'Manchester', 'Salford', 'Stockport', 'Trafford', 'Oldham',
                            'Bolton', 'Rochdale', 'Bury', 'Wigan', 'Tameside',
                            'Altrincham', 'Preston', 'Liverpool'
                        );
                        foreach ($badge_areas as $area) : ?>
                            <button
                                class="quote-trigger-btn inline-flex items-center gap-1.5 rounded-full bg-zinc-50 px-4 py-2.5 text-xs font-bold text-slate-700 border border-zinc-200 hover:border-[#E53935] hover:text-white hover:bg-[#E53935] transition-all cursor-pointer hover:scale-[1.01]"
                            >
                                <i data-lucide="map-pin" class="h-3 w-3 text-[#E53935] shrink-0"></i>
                                <span><?php echo esc_html($area); ?></span>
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
                        <span>View all areas we serve</span>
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
                <a href="https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg" title="Professional Packing & Secure Loaded Removals Layout" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <img src="https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg" alt="Professional Packing & Secure Loaded Removals Layout" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-102" />
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Manchester City Centre</p>
                        <h4 class="text-sm font-black text-slate-900 leading-tight uppercase">Professional Packing & Loaded Removals</h4>
                    </div>
                </a>

                <!-- Image 2 -->
                <a href="https://i.ibb.co/GQMssZNQ/Whats-App-Image-2026-05-20-at-3-04-25-PM.jpg" title="Expert Heavy-Duty Strapping & Furniture Protection" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up delay-100 hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <img src="https://i.ibb.co/GQMssZNQ/Whats-App-Image-2026-05-20-at-3-04-25-PM.jpg" alt="Expert Heavy-Duty Strapping & Furniture Protection" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-102" />
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Altrincham, Greater Manchester</p>
                        <h4 class="text-sm font-black text-slate-900 leading-tight uppercase">Expert Heavy-Duty Strapping & Furniture Protection</h4>
                    </div>
                </a>

                <!-- Image 3 -->
                <a href="https://i.ibb.co/jZDMnfGB/Whats-App-Image-2026-05-20-at-3-04-23-PM.jpg" title="Luton Van Interior With Secure Layout Wrapping" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up delay-200 hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <img src="https://i.ibb.co/jZDMnfGB/Whats-App-Image-2026-05-20-at-3-04-23-PM.jpg" alt="Luton Van Interior With Secure Layout Wrapping" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-102" />
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Didsbury, Manchester</p>
                        <h4 class="text-sm font-black text-slate-900 leading-tight uppercase">Luton Van Interior With Secure Layout Wrapping</h4>
                    </div>
                </a>

                <!-- Image 4 -->
                <a href="https://i.ibb.co/21NDny0N/Whats-App-Image-2026-05-20-at-3-04-22-PM.jpg" title="Specialist Loading Transit Blankets & Secure Straps" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <img src="https://i.ibb.co/21NDny0N/Whats-App-Image-2026-05-20-at-3-04-22-PM.jpg" alt="Specialist Loading Transit Blankets & Secure Straps" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-102" />
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Salford Quays, Manchester</p>
                        <h4 class="text-sm font-black text-slate-900 leading-tight uppercase">Transit Blankets & Secure Straps Loading</h4>
                    </div>
                </a>

                <!-- Image 5 -->
                <a href="https://i.ibb.co/35z0dCWm/Chat-GPT-Image-May-31-2026-12-22-26-PM.png" title="Full Home Packing & Safe Moving Container Layout" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up delay-100 hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <img src="https://i.ibb.co/35z0dCWm/Chat-GPT-Image-May-31-2026-12-22-26-PM.png" alt="Full Home Packing & Safe Moving Container Layout" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-102" />
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Sale, Greater Manchester</p>
                        <h4 class="text-sm font-black text-slate-900 leading-tight uppercase">Full Home Packing & Safe Moving Layout</h4>
                    </div>
                </a>

                <!-- Image 6 -->
                <a href="https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg" title="Delicate Bubble Wrapping & Box Organising" class="gallery-item group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-sm hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative reveal-fade-up delay-200 hover-lift">
                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10">
                        <img src="https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg" alt="Delicate Bubble Wrapping & Box Organising" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-102" />
                        <div class="absolute top-4 right-4 h-9 w-9 rounded-full bg-slate-950/70 border border-white/20 text-white flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>
                    </div>
                    <div class="mt-4 px-2 pb-1 space-y-1 relative z-10">
                        <p class="font-sans text-[10px] font-black text-[#E53935] tracking-widest uppercase">Bury, Manchester</p>
                        <h4 class="text-sm font-black text-slate-900 leading-tight uppercase">Delicate Bubble Wrapping & Box Organising</h4>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="py-24 md:py-32 bg-zinc-50 border-y border-zinc-200 scroll-mt-32 overflow-hidden" id="reviews">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center space-y-4 mb-16 reveal-fade-up" id="reviews-header">
                <span class="text-[10px] font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 px-3 py-1.5 rounded-full inline-block select-none">VERIFIED FAMILY BUSINESS</span>
                <h2 class="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-[1.15] uppercase">What Our Manchester Customers Say</h2>
                <div class="h-1.5 w-16 bg-[#E53935] mx-auto"></div>
                <p class="text-xs sm:text-sm text-slate-500 font-semibold leading-relaxed max-w-md mx-auto pt-2">Read honest reviews from homeowners, renters, and commercial businesses who moved stress-free with our local team.</p>
            </div>

            <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4" id="reviews-cards-feed">
                <!-- Review 1 -->
                <div class="flex flex-col justify-between rounded-2xl border border-zinc-150 bg-white p-6 shadow-sm hover:shadow-md hover:border-zinc-350 transition-all duration-200 relative group reveal-fade-up" id="customer-testimonial-card-rev-1">
                    <div>
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-zinc-100">
                            <div class="flex items-center gap-0.5">
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                            </div>
                        </div>
                        <blockquote class="text-xs sm:text-[13px] text-slate-700 leading-relaxed font-semibold italic mb-4">"Next Removals made our house move so easy. They arrived on time, wrapped everything carefully, and were done faster than we expected. Would 100% recommend to anyone moving in Manchester."</blockquote>
                    </div>
                    <div class="mt-4 pt-4 border-t border-zinc-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-full bg-rose-500 text-white font-extrabold text-xs flex items-center justify-center shadow-inner uppercase tracking-wider select-none shrink-0">ST</div>
                            <div>
                                <span class="text-sm font-black text-slate-900 uppercase tracking-tight block">Sarah Townsend</span>
                                <span class="text-[10px] text-slate-400 font-bold block">Stockport, Manchester</span>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end shrink-0">
                            <div class="flex items-center gap-1.5 bg-red-50 text-red-700 border border-red-100 px-2 py-0.5 rounded-full">
                                <i data-lucide="check-circle-2" class="h-3 w-3 text-[#E53935] shrink-0"></i>
                                <span class="text-[9px] font-black uppercase tracking-wider select-none">Verified</span>
                            </div>
                            <span class="text-[9px] text-slate-400 font-bold mt-1.5 block">2 days ago</span>
                        </div>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="flex flex-col justify-between rounded-2xl border border-zinc-150 bg-white p-6 shadow-sm hover:shadow-md hover:border-zinc-350 transition-all duration-200 relative group reveal-fade-up delay-100" id="customer-testimonial-card-rev-2">
                    <div>
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-zinc-100">
                            <div class="flex items-center gap-0.5">
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                            </div>
                        </div>
                        <blockquote class="text-xs sm:text-[13px] text-slate-700 leading-relaxed font-semibold italic mb-4">"Had to book a same day removal at short notice. The team were brilliant. Very professional, very quick. Great price too."</blockquote>
                    </div>
                    <div class="mt-4 pt-4 border-t border-zinc-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-full bg-[#E53935] text-white font-extrabold text-xs flex items-center justify-center shadow-inner uppercase tracking-wider select-none shrink-0">JM</div>
                            <div>
                                <span class="text-sm font-black text-slate-900 uppercase tracking-tight block">James McArthur</span>
                                <span class="text-[10px] text-slate-400 font-bold block">Salford, Manchester</span>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end shrink-0">
                            <div class="flex items-center gap-1.5 bg-red-50 text-red-700 border border-red-100 px-2 py-0.5 rounded-full">
                                <i data-lucide="check-circle-2" class="h-3 w-3 text-[#E53935] shrink-0"></i>
                                <span class="text-[9px] font-black uppercase tracking-wider select-none">Verified</span>
                            </div>
                            <span class="text-[9px] text-slate-400 font-bold mt-1.5 block">1 week ago</span>
                        </div>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="flex flex-col justify-between rounded-2xl border border-zinc-150 bg-white p-6 shadow-sm hover:shadow-md hover:border-zinc-350 transition-all duration-200 relative group reveal-fade-up delay-200" id="customer-testimonial-card-rev-3">
                    <div>
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-zinc-100">
                            <div class="flex items-center gap-0.5">
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                            </div>
                        </div>
                        <blockquote class="text-xs sm:text-[13px] text-slate-700 leading-relaxed font-semibold italic mb-4">"Used them for our office move in Manchester city centre. Everything arrived in perfect condition and there was zero disruption to our business. Will use again."</blockquote>
                    </div>
                    <div class="mt-4 pt-4 border-t border-zinc-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-full bg-amber-600 text-white font-extrabold text-xs flex items-center justify-center shadow-inner uppercase tracking-wider select-none shrink-0">DK</div>
                            <div>
                                <span class="text-sm font-black text-slate-900 uppercase tracking-tight block">David Koris</span>
                                <span class="text-[10px] text-slate-400 font-bold block">Manchester City Centre</span>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end shrink-0">
                            <div class="flex items-center gap-1.5 bg-red-50 text-red-700 border border-red-100 px-2 py-0.5 rounded-full">
                                <i data-lucide="check-circle-2" class="h-3 w-3 text-[#E53935] shrink-0"></i>
                                <span class="text-[9px] font-black uppercase tracking-wider select-none">Verified</span>
                            </div>
                            <span class="text-[9px] text-slate-400 font-bold mt-1.5 block">2 weeks ago</span>
                        </div>
                    </div>
                </div>

                <!-- Review 4 -->
                <div class="flex flex-col justify-between rounded-2xl border border-zinc-150 bg-white p-6 shadow-sm hover:shadow-md hover:border-zinc-350 transition-all duration-200 relative group reveal-fade-up delay-300" id="customer-testimonial-card-rev-4">
                    <div>
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-zinc-100">
                            <div class="flex items-center gap-0.5">
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                                <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400"></i>
                            </div>
                        </div>
                        <blockquote class="text-xs sm:text-[13px] text-slate-700 leading-relaxed font-semibold italic mb-4">"Absolute lifesavers for our move across Greater Manchester! They handled our bulky furniture effortlessly and structural setup was transparent. Fair pricing and brilliant communication."</blockquote>
                    </div>
                    <div class="mt-4 pt-4 border-t border-zinc-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-full bg-sky-600 text-white font-extrabold text-xs flex items-center justify-center shadow-inner uppercase tracking-wider select-none shrink-0">EL</div>
                            <div>
                                <span class="text-sm font-black text-slate-900 uppercase tracking-tight block">Emma Leigh</span>
                                <span class="text-[10px] text-slate-400 font-bold block">Bury, Manchester</span>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end shrink-0">
                            <div class="flex items-center gap-1.5 bg-red-50 text-red-700 border border-red-100 px-2 py-0.5 rounded-full">
                                <i data-lucide="check-circle-2" class="h-3 w-3 text-[#E53935] shrink-0"></i>
                                <span class="text-[9px] font-black uppercase tracking-wider select-none">Verified</span>
                            </div>
                            <span class="text-[9px] text-slate-400 font-bold mt-1.5 block">3 weeks ago</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQs Section -->
    <section id="faqs" class="py-20 md:py-28 bg-[#fcfdfd] border-t border-zinc-200 scroll-mt-32 overflow-hidden">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center space-y-3 mb-16 reveal-fade-up">
                <h2 class="text-display text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl text-slate-900 uppercase">Frequently Asked Questions</h2>
                <div class="h-1.5 w-16 bg-[#E53935] mx-auto"></div>
                <p class="text-sm text-slate-500 leading-relaxed font-semibold">Find answers to common questions about house moves, pricing structures, packing boxes, and insurance arrangements.</p>
            </div>

            <div class="space-y-4">
                <!-- FAQ 1 -->
                <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xs transition-all duration-300 reveal-fade-up">
                    <button class="accordion-trigger flex w-full items-center justify-between gap-4 p-6 text-left transition-colors hover:bg-slate-50/50 cursor-pointer">
                        <span class="text-display text-sm font-black text-slate-900 md:text-base pr-4 uppercase tracking-normal">How much do house removals cost in Manchester?</span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-650 border border-zinc-200 transition-all duration-300">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                    </button>
                    <div class="accordion-content max-h-0 opacity-0 overflow-hidden border-t border-zinc-150 transition-all duration-300">
                        <div class="p-6 text-xs text-slate-650 leading-relaxed font-semibold bg-slate-50/40">The cost depends on the size of your home, how far you're moving, and whether you need any extras like packing. Every move is different, so we always assess your specific requirements and give you a fixed quote upfront — no hidden charges and no surprises on the day.</div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xs transition-all duration-300 reveal-fade-up delay-75">
                    <button class="accordion-trigger flex w-full items-center justify-between gap-4 p-6 text-left transition-colors hover:bg-slate-50/50 cursor-pointer">
                        <span class="text-display text-sm font-black text-slate-900 md:text-base pr-4 uppercase tracking-normal">Do you provide a packing service?</span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-650 border border-zinc-200 transition-all duration-300">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                    </button>
                    <div class="accordion-content max-h-0 opacity-0 overflow-hidden border-t border-zinc-150 transition-all duration-300">
                        <div class="p-6 text-xs text-slate-650 leading-relaxed font-semibold bg-slate-50/40">Yes. Our team can pack your full home or just the rooms you'd rather not deal with yourself. We use proper removal boxes, bubble wrap, and packing paper to make sure everything arrives safely. Just let us know when you get in touch and we'll include it in your quote.</div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xs transition-all duration-300 reveal-fade-up delay-150">
                    <button class="accordion-trigger flex w-full items-center justify-between gap-4 p-6 text-left transition-colors hover:bg-slate-50/50 cursor-pointer">
                        <span class="text-display text-sm font-black text-slate-900 md:text-base pr-4 uppercase tracking-normal">Can you move us same day?</span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-650 border border-zinc-200 transition-all duration-300">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                    </button>
                    <div class="accordion-content max-h-0 opacity-0 overflow-hidden border-t border-zinc-150 transition-all duration-300">
                        <div class="p-6 text-xs text-slate-650 leading-relaxed font-semibold bg-slate-50/40">In many cases, yes. We offer same day removals across Manchester when our schedule allows. The sooner you call, the better your chances of getting a slot. We'd recommend calling before midday for same day bookings.</div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xs transition-all duration-300 reveal-fade-up delay-225">
                    <button class="accordion-trigger flex w-full items-center justify-between gap-4 p-6 text-left transition-colors hover:bg-slate-50/50 cursor-pointer">
                        <span class="text-display text-sm font-black text-slate-900 md:text-base pr-4 uppercase tracking-normal">Are you fully insured?</span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-650 border border-zinc-200 transition-all duration-300">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                    </button>
                    <div class="accordion-content max-h-0 opacity-0 overflow-hidden border-t border-zinc-150 transition-all duration-300">
                        <div class="p-6 text-xs text-slate-650 leading-relaxed font-semibold bg-slate-50/40">Yes. Next Removals is fully insured, so your belongings are covered throughout the move. We carry goods in transit insurance and public liability cover on every job.</div>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xs transition-all duration-300 reveal-fade-up delay-300">
                    <button class="accordion-trigger flex w-full items-center justify-between gap-4 p-6 text-left transition-colors hover:bg-slate-50/50 cursor-pointer">
                        <span class="text-display text-sm font-black text-slate-900 md:text-base pr-4 uppercase tracking-normal">Do you cover areas outside Manchester?</span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-650 border border-zinc-200 transition-all duration-300">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                    </button>
                    <div class="accordion-content max-h-0 opacity-0 overflow-hidden border-t border-zinc-150 transition-all duration-300">
                        <div class="p-6 text-xs text-slate-650 leading-relaxed font-semibold bg-slate-50/40">We cover all of Greater Manchester including Salford, Stockport, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, and Trafford. We also carry out moves to and from Preston, Liverpool, and other parts of the North West.</div>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xs transition-all duration-300 reveal-fade-up delay-375">
                    <button class="accordion-trigger flex w-full items-center justify-between gap-4 p-6 text-left transition-colors hover:bg-slate-50/50 cursor-pointer">
                        <span class="text-display text-sm font-black text-slate-900 md:text-base pr-4 uppercase tracking-normal">What happens if something gets damaged?</span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-650 border border-zinc-200 transition-all duration-300">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                    </button>
                    <div class="accordion-content max-h-0 opacity-0 overflow-hidden border-t border-zinc-150 transition-all duration-300">
                        <div class="p-6 text-xs text-slate-650 leading-relaxed font-semibold bg-slate-50/40">It rarely happens because we take great care with every move. But if it does, our insurance covers it. We'll sort it out without fuss.</div>
                    </div>
                </div>
            </div>

            <div class="mt-12 text-center rounded-2xl border border-zinc-200 p-6 bg-slate-50 reveal-fade-up">
                <p class="text-xs text-slate-600 font-extrabold flex items-center justify-center gap-2 uppercase tracking-wide">
                    <i data-lucide="message-circle-question" class="h-4.5 w-4.5 text-[#E53935] shrink-0"></i>
                    <span>Have a specific removal concern or booking date query?</span>
                </p>
                <a href="tel:+447345889207" class="inline-block mt-3 text-sm font-black text-[#E53935] hover:text-[#c62828] uppercase tracking-wider">Call +44 7345 889207 for direct advice from our Manchester dispatch team →</a>
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="relative overflow-hidden bg-white py-20 text-slate-900 md:py-28 font-sans border-t border-zinc-200">
        <div class="absolute inset-x-0 bottom-0 h-1/2 bg-[radial-gradient(ellipse_at_bottom,rgba(229,57,53,0.02),transparent_70%)]"></div>
        <div class="relative mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center space-y-8 z-10">
            <div class="space-y-4 reveal-fade-up">
                <h2 class="text-display text-3xl font-black tracking-tight sm:text-5xl text-slate-955 uppercase leading-snug">Ready to Move? Get Your Free Quote Today</h2>
                <p class="mx-auto max-w-3xl text-sm leading-relaxed text-slate-600 font-semibold opacity-95">Don't leave your move to chance. Next Removals is Manchester's trusted house removal company, and we're ready when you are. Call us now or fill in the quick quote form and we'll get back to you fast. Same day bookings welcome.</p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 max-w-xl mx-auto pt-4 relative reveal-fade-up delay-150">
                <button class="quote-trigger-btn w-full sm:w-64 h-12 rounded-full bg-[#E53935] px-8 text-center text-xs font-black text-white hover:bg-[#c62828] shadow-md hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer uppercase tracking-widest flex items-center justify-center">Get Free Quote</button>
                <a href="tel:+447345889207" class="w-full sm:w-64 h-12 inline-flex items-center justify-center gap-2.5 rounded-full border-2 border-zinc-200 bg-white px-8 text-xs font-black text-slate-800 hover:bg-slate-50 transition-all uppercase tracking-widest cursor-pointer">
                    <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
                    <span>Call Now: +44 7345 889207</span>
                </a>
            </div>

            <div class="flex flex-wrap justify-center gap-x-8 gap-y-3 font-mono text-[9px] tracking-widest text-slate-400 font-bold uppercase pt-8 border-t border-zinc-200 reveal-fade-up delay-300">
                <span>✓ NO BOOKING DEPOSITS</span>
                <span>✓ FULL ALL-RISK ASSURANCES</span>
                <span>✓ PICCADILLY MCR LOCATION</span>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
