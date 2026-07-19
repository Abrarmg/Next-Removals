<?php
/**
 * Template Name: FAQ Page
 * The template for displaying the FAQ page (page-faq.php)
 */

get_header(); ?>

<main class="flex-1 w-full font-sans">
    <div class="bg-white min-h-screen pb-20 relative overflow-hidden font-sans" id="faq-page-root">
      
      <!-- Decorative gradient accents -->
      <div class="absolute top-0 left-0 w-[600px] h-[600px] bg-[radial-gradient(ellipse_at_top_left,rgba(229,57,53,0.04),transparent_60%)] pointer-events-none"></div>
      <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(ellipse_at_bottom_right,rgba(229,57,53,0.03),transparent_60%)] pointer-events-none"></div>

      <!-- Hero Header block -->
      <div class="bg-zinc-50 border-b border-zinc-200 py-16 md:py-24 mb-16" id="faq-hero">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-12 text-center space-y-5">
              <h1 class="text-display text-4xl sm:text-5xl lg:text-6xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
                FREQUENTLY ASKED QUESTIONS
              </h1>
              <p class="mt-4 text-slate-600 text-sm sm:text-base font-semibold max-w-3xl leading-relaxed m-0 mx-auto">
                Got a question about booking your Manchester house move, our comprehensive packing services, transit insurance coverage, or office removals schedules? Find clear, expert answers compiled by our operational team.
              </p>

              <!-- Central Search bar -->
              <div class="pt-6 max-w-xl mx-auto">
                <div class="relative">
                  <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 stroke-[2.5]"></i>
                  <input
                    type="text"
                    id="faq-search-input"
                    placeholder="Search standard questions, keywords, or pricing help..."
                    class="w-full bg-white border-2 border-zinc-200 rounded-2xl pl-12 pr-4 py-4 text-xs sm:text-sm font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] focus:ring-4 focus:ring-red-100 placeholder-slate-400 shadow-sm transition-all text-center sm:text-left"
                  />
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Main Content Layout Container -->
      <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 relative z-10" id="faq-main-content">
        
        <h2 class="text-display text-xl sm:text-2xl font-black text-slate-955 uppercase tracking-tight mb-6 text-center sm:text-left">
          Browse Answers By Category
        </h2>

        <!-- Category Filter Pills -->
        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-1.5 border-b border-zinc-200 pb-6 mb-12" id="faq-filter-tabs">
          <button data-category="all" class="faq-tab-btn rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer bg-slate-950 border-slate-950 text-white shadow-xs">
            All FAQs
          </button>
          <button data-category="general" class="faq-tab-btn rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300">
            Removals & Timing
          </button>
          <button data-category="packing" class="faq-tab-btn rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300">
            Packing & Boxes
          </button>
          <button data-category="commercial" class="faq-tab-btn rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300">
            Office & Business
          </button>
          <button data-category="safety" class="faq-tab-btn rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300">
            Safety & Insurance
          </button>
        </div>

        <!-- Dynamic Accordion list -->
        <div class="space-y-4" id="faq-list-container">
          <?php
          $faqs = array(
            // General
            array(
              'id' => 'faq-1',
              'cat' => 'general',
              'q' => 'How much do house removals cost in Manchester?',
              'a' => 'The cost depends on the size of your home, how far you\'re moving, and whether you need any extras like packing. Every move is different, so we always assess your specific requirements and give you a fixed quote upfront — no hidden charges and no surprises on the day.'
            ),
            array(
              'id' => 'faq-2',
              'cat' => 'general',
              'q' => 'How far in advance should I book my house move?',
              'a' => 'We highly recommend booking as early as possible—ideally 2 to 4 weeks before your scheduled moving date. Fridays and end-of-month dates are highly requested in Manchester and fill up quickly. However, we also have dedicated slot capacities reserved for same-day and short-notice bookings when schedules permit.'
            ),
            array(
              'id' => 'faq-3',
              'cat' => 'general',
              'q' => 'What happens if my property chain collapses or completion is delayed?',
              'a' => 'We understand that property moves are complex and Completion Day delays are common. Next Removals does not charge immediate penalty fees. We keep our schedules agile and do our absolute best to hold your team, store your items temporarily if needed, and adjust the slot to match your updated exchange timetables.'
            ),
            array(
              'id' => 'faq-4',
              'cat' => 'general',
              'q' => 'Do you dismantle and reassemble bulky household furniture?',
              'a' => 'Yes, our team handles basic dismantling and reassembling as part of our removals offering. We regular dismantle beds, wardrobes, dining tables, and desks to ensure safe transit, then rebuild them carefully at your new home destination.'
            ),
            // Packing
            array(
              'id' => 'faq-5',
              'cat' => 'packing',
              'q' => 'Do you provide professional packing services?',
              'a' => 'Yes. Our team can pack your full home or just specific complex rooms (like kitchens, delicate glassware cabinets, or home office files). We use proper removal boxes, bubble wrap, and packing paper to make sure everything arrives safely.'
            ),
            array(
              'id' => 'faq-6',
              'cat' => 'packing',
              'q' => 'Can I pack my own boxes and have you just handle the loading?',
              'a' => 'Absolutely! If you prefer to pack yourself, we will handle the loading, transit, and unloading. We recommend packing your boxes securely, taping them top and bottom with strong packing tape, and writing descriptive labels.'
            ),
            array(
              'id' => 'faq-7',
              'cat' => 'packing',
              'q' => 'What premium packing materials do you supply?',
              'a' => 'When you book our packing service, we supply heavy-duty, double-walled boxes, thick bubble wrap, acid-free packing paper, protective mattress covers, sofa covers, and specialized wardrobe clothes boxes with hanging rails.'
            ),
            // Commercial
            array(
              'id' => 'faq-8',
              'cat' => 'commercial',
              'q' => 'Can you carry out office moves outside of normal business hours?',
              'a' => 'Yes, we understand downtime is highly costly for local Manchester businesses. We offer completely flexible schedules, including evening, overnight, and full weekend removals. Our crews operate efficiently to get your desks, filing systems, and furniture set up.'
            ),
            array(
              'id' => 'faq-9',
              'cat' => 'commercial',
              'q' => 'Do you handle heavy IT systems, desktop computers and secure filing?',
              'a' => 'Yes. We relocate desktop systems, monitors, network equipment, and servers with specialized protective tech crates and anti-static wrapping. Our commercial logistics coordinators also monitor the transit of secure office files.'
            ),
            // Safety
            array(
              'id' => 'faq-10',
              'cat' => 'safety',
              'q' => 'Are my household items fully insured during the move?',
              'a' => 'Yes. Next Removals is fully insured, so your belongings are covered throughout the entire journey. Every job features robust Goods in Transit insurance and up to £10 Million public liability cover.'
            ),
            array(
              'id' => 'faq-11',
              'cat' => 'safety',
              'q' => 'What happens if something gets damaged during transport?',
              'a' => 'It rarely happens because we wrap, strap, and protect every item with high-grade moving blankets inside our modern carpeted Luton vans. However, in the unlikely event of damage, our responsive insurance claim procedure handles repairs or replacements.'
            ),
            array(
              'id' => 'faq-12',
              'cat' => 'safety',
              'q' => 'Do you move highly valuable artwork, mirrors, or pianos?',
              'a' => 'Yes, our team is trained to lift and secure heavy, delicate, and high-value pieces. We use specific heavy-duty webbing straps, custom transit cases, and specialized load-spreading techniques to secure your high-value cargo.'
            )
          );
          foreach ($faqs as $f) : ?>
            <div data-cat="<?php echo esc_attr($f['cat']); ?>" data-q="<?php echo esc_attr(strtolower($f['q'])); ?>" data-a="<?php echo esc_attr(strtolower($f['a'])); ?>" class="faq-page-card overflow-hidden rounded-2xl border border-zinc-200 bg-white hover:border-zinc-300 shadow-xs transition-all duration-300 faq-accordion">
              <button class="faq-accordion-btn flex w-full items-center justify-between gap-4 p-6 text-left transition-colors hover:bg-slate-50/40 select-none cursor-pointer">
                <span class="text-display text-sm font-black text-slate-950 md:text-base m-0 leading-tight uppercase tracking-normal">
                  <?php echo esc_html($f['q']); ?>
                </span>
                
                <span class="faq-accordion-icon flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-600 border border-zinc-200 transition-all duration-300">
                  <i data-lucide="chevron-down" class="h-4 w-4"></i>
                </span>
              </button>

              <div class="faq-accordion-content hidden">
                <div class="p-6 text-xs sm:text-sm text-slate-650 leading-relaxed border-t border-zinc-150 font-semibold bg-slate-50/40">
                  <?php echo esc_html($f['a']); ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        
        <!-- Empty state -->
        <div id="faq-empty-state" class="hidden p-16 border-2 border-dashed border-zinc-200 rounded-[30px] text-center space-y-4">
          <div class="h-12 w-12 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center text-[#E53935] mx-auto">
            <i data-lucide="info" class="h-6 w-6"></i>
          </div>
          <div class="space-y-1">
            <h3 class="font-sans text-sm font-black text-slate-950 uppercase m-0">No matching questions found</h3>
            <p class="text-xs text-slate-500 font-semibold leading-relaxed">Try typing a simplified query (e.g. "quote", "insurance") or clearing the search filter.</p>
          </div>
          <button id="faq-reset-btn" class="rounded-full bg-slate-950 hover:bg-slate-800 text-white font-sans text-[10px] font-black uppercase tracking-widest py-3 px-6 mt-2 cursor-pointer">
            Reset Help Filter
          </button>
        </div>

        <!-- Contact Alternative card below -->
        <div class="mt-16 p-8 border border-zinc-200 bg-zinc-50 rounded-3xl text-left flex flex-col sm:flex-row items-center justify-between gap-6 font-sans" id="faq-help-desk">
          <div class="space-y-1.5">
            <h2 class="font-sans text-sm font-black text-slate-950 uppercase m-0 flex items-center gap-2">
              <i data-lucide="message-square" class="h-4.5 w-4.5 text-[#E53935]"></i>
              Still have questions about your Manchester move?
            </h2>
            <p class="text-xs text-slate-500 font-semibold leading-relaxed m-0">
              Our professional logistics coordinators are on hand directly to answer any bespoke moving requests or parking questions.
            </p>
          </div>
          <div class="flex gap-3 w-full sm:w-auto shrink-0 flex-col sm:flex-row">
            <a href="tel:+447345889207" class="rounded-full bg-white border border-zinc-250 hover:bg-zinc-50 text-slate-850 font-sans text-xs font-black uppercase tracking-widest py-3 px-6 text-center transition-all inline-flex items-center justify-center gap-2">
              <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
              <span>Call 07345 889207</span>
            </a>
          </div>
        </div>

        <!-- PROMINENT HIGH-IMPACT ESTIMATOR BANNER -->
        <div class="mt-16 p-8 sm:p-14 border-2 border-slate-950 bg-slate-950 rounded-[36px] text-center space-y-6 relative overflow-hidden font-sans" id="faq-quote-banner">
          <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.12),transparent_50%)] pointer-events-none animate-pulse"></div>
          
          <div class="max-w-2xl mx-auto relative z-10 space-y-4">
            <h2 class="text-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight leading-tight m-0">
              Ready to Book Your Free Quote?
            </h2>
            <p class="text-zinc-400 text-xs sm:text-sm leading-relaxed font-semibold font-sans">
              Fill in our 2-minute request form to lock in a completely fixed, transparent moving estimate for your Manchester removals slot. No hidden fees, no obligation.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-white hover:text-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-105">
                <i data-lucide="truck" class="h-4.5 w-4.5"></i>
                <span>Get Free Quote</span>
              </button>
              <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full border-2 border-zinc-700 bg-transparent hover:bg-zinc-800 text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 text-center transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
                <i data-lucide="phone" class="h-4.5 w-4.5 text-[#E53935]"></i>
                <span>Contact Dispatch</span>
              </a>
            </div>
            
            <p class="text-[10px] text-slate-500 font-semibold uppercase tracking-wider">
              99.8% Punctual Delivery • Elite Packing standards • Up to £10M Insurance Included
            </p>
          </div>
        </div>

      </div>
    </div>
</main>

<?php get_footer(); ?>
