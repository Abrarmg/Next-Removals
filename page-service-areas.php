<?php
/**
 * Template Name: Areas Covered
 * The template for displaying the Areas Covered page (page-areas-covered.php)
 */

get_header(); ?>

<main class="flex-1 w-full font-sans">
    <div class="bg-white min-h-screen pb-20 relative overflow-hidden font-sans" id="areas-page-root">
      
      <!-- Decorative premium elements -->
      <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.05),transparent_50%)] pointer-events-none"></div>
      <div class="absolute top-1/2 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none"></div>

      <!-- Hero Header block -->
      <div class="bg-zinc-50 border-b border-zinc-200 py-16 md:py-24 mb-16" id="areas-hero-header">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 text-left space-y-5">
              <div class="flex items-center gap-1.5 text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest mb-2 bg-red-50 border border-red-100 rounded-full px-3 py-1 w-fit">
                <i data-lucide="navigation" class="h-4 w-4 stroke-[2.5]"></i>
                <p>Greater Manchester Coverage Network</p>
              </div>
              <h1 class="text-display text-4xl sm:text-5xl lg:text-6xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
                <?php echo esc_html( nr_page_h1( 'Areas We Cover in Greater Manchester' ) ); ?>
              </h1>
              <p class="mt-4 text-slate-600 text-sm sm:text-base font-semibold max-w-2xl leading-relaxed m-0">
                We carry out professional house removals, office relocations, and man and van services across the whole of Greater Manchester and beyond. Check your area below to see our local crews in action.
              </p>

              <!-- Instant Search Bar inside Hero -->
              <div class="pt-4 max-w-lg">
                <div class="relative">
                  <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 stroke-[2.5]"></i>
                  <input
                    type="text"
                    id="areas-search-input"
                    placeholder="Search by area name (e.g., Salford, Stockport, Altrincham)..."
                    class="w-full bg-white border-2 border-zinc-200 rounded-2xl pl-12 pr-4 py-4 text-xs sm:text-sm font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] focus:ring-4 focus:ring-red-100 placeholder-slate-400 shadow-sm transition-all"
                  />
                </div>
              </div>
            </div>

            <!-- Quick trust metrics panel -->
            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-left font-sans">
              <div class="bg-white border border-zinc-200 rounded-3xl p-5 shadow-xs">
                <div class="h-9 w-9 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] mb-3">
                  <i data-lucide="shield-check" class="h-5 w-5"></i>
                </div>
                <p class="font-sans text-xs font-black text-slate-955 uppercase mb-0.5">100% Insured</p>
                <p class="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">Goods in Transit and Public Liability covered on every single route.</p>
              </div>

              <div class="bg-white border border-zinc-200 rounded-3xl p-5 shadow-xs">
                <div class="h-9 w-9 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] mb-3">
                  <i data-lucide="route" class="h-5 w-5"></i>
                </div>
                <p class="font-sans text-xs font-black text-slate-955 uppercase mb-0.5">Local Experts</p>
                <p class="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">Experienced with complex layouts, city centre lifts, and narrow terraced lanes.</p>
              </div>

              <div class="bg-white border border-zinc-200 rounded-3xl p-5 shadow-xs">
                <div class="h-9 w-9 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] mb-3">
                  <i data-lucide="clock" class="h-5 w-5"></i>
                </div>
                <p class="font-sans text-xs font-black text-slate-955 uppercase mb-0.5">On-Time Guarantee</p>
                <p class="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">We track the traffic live and maintain high punctuality across all areas.</p>
              </div>

              <div class="bg-white border border-zinc-200 rounded-3xl p-5 shadow-xs">
                <div class="h-9 w-9 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] mb-3">
                  <i data-lucide="award" class="h-5 w-5"></i>
                </div>
                <p class="font-sans text-xs font-black text-slate-955 uppercase mb-0.5">No Hidden Fees</p>
                <p class="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">All logistics rates are fixed and clearly itemized upfront.</p>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Main Grid Area Content -->
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10" id="areas-grid-container">
        
        <!-- Navigation Filters -->
        <div class="flex flex-col sm:flex-row items-center justify-between border-b border-zinc-200 pb-5 mb-10 gap-4 text-left font-sans">
          
          <div class="flex flex-wrap items-center gap-1.5 w-full sm:w-auto" id="areas-filter-tabs">
            <button data-tab="all" class="areas-tab-btn rounded-full px-4 py-2 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer bg-slate-950 border-slate-950 text-white shadow-xs">
              All Regions
            </button>
            <button data-tab="mcr-central" class="areas-tab-btn rounded-full px-4 py-2 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300">
              Central (Mcr & Salford)
            </button>
            <button data-tab="suburbs" class="areas-tab-btn rounded-full px-4 py-2 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300">
              Major Suburbs
            </button>
            <button data-tab="outer" class="areas-tab-btn rounded-full px-4 py-2 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300">
              Outer Zones & Inter-city
            </button>
          </div>

          <div class="text-[11px] text-slate-450 font-black uppercase tracking-widest shrink-0">
            Active Operating Grid
          </div>

        </div>

        <!-- Areas Cards Grid List -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left font-sans" id="areas-cards-grid">
          <?php
          $areas = array(
            array(
              'name' => 'Manchester',
              'heading' => 'House Removals Manchester',
              'active' => true,
              'region' => 'mcr-central',
              'desc' => 'Our primary headquarters, serving the heart of the city, dense apartment developments, and residential townhouses with absolute precision. We handle tight loading times, narrow staircase configurations, and access constraints daily.',
              'highlights' => array('City Centre & Ancoats specialists', 'Apartment block lift logic expert loaders', 'Didsbury, Chorlton & Fallowfield coverage')
            ),
            array(
              'name' => 'Salford',
              'heading' => 'House Removals Salford',
              'active' => true,
              'region' => 'mcr-central',
              'desc' => 'From modern Chapel Street and MediaCityUK high-rises to traditional residential streets in Eccles, Swinton, and Worsley. Our specialist crews navigate Salford street layouts effortlessly.',
              'highlights' => array('MediaCityUK & Quays specialists', 'Chapel Street high-rise removals', 'Eccles & Swinton local crews')
            ),
            array(
              'name' => 'Stockport',
              'heading' => 'House Removals Stockport',
              'active' => true,
              'region' => 'suburbs',
              'desc' => 'Servicing Stockport, Bramhall, Hazel Grove, Marple, and Heaton Moor. Our heavy removals vehicles are highly seasoned navigating steep, narrow suburban lanes and large multi-story Victorian residential layouts.',
              'highlights' => array('Heaton Moor Victorian houses', 'Steep lane and narrow driveway transit', 'Bramhall & Cheadle moving vans')
            ),
            array(
              'name' => 'Trafford',
              'heading' => 'House Removals Trafford',
              'active' => true,
              'region' => 'suburbs',
              'desc' => 'Unlocking high-quality house removals for Altrincham, Sale, Stretford, and Urmston. Fully equipped box vans, premium double-walled cartons, and elite levels of transit protection insurance are standard.',
              'highlights' => array('Sale & Altrincham family moves', 'Urmston & Stretford local routes', 'Hale & Hale Barns luxury packing')
            ),
            array(
              'name' => 'Oldham',
              'heading' => 'House Removals Oldham',
              'active' => true,
              'region' => 'outer',
              'desc' => 'Navigating Oldham, Chadderton, Royton, and Saddleworth with ease. With steep Pennine slopes and unique country access constraints, our specialized drivers ensure secure item packing and steady grade ascents.',
              'highlights' => array('Saddleworth rural access handling', 'Chadderton & Royton residential removals', 'Hillside secure cargo stabilization')
            ),
            array(
              'name' => 'Bolton',
              'heading' => 'House Removals Bolton',
              'active' => true,
              'region' => 'outer',
              'desc' => 'Professional removals in Bolton, Horwich, Farnworth, and Westhoughton. Our large Luton vans and skilled loaders make moving from multi-bedroom detached family homes a seamless and stress-free single-day operation.',
              'highlights' => array('Horwich & Westhoughton detached moves', 'Farnworth terrace house specialists', 'Office and business commercial moves')
            ),
            array(
              'name' => 'Rochdale',
              'heading' => 'House Removals Rochdale',
              'active' => true,
              'region' => 'outer',
              'desc' => 'Catering to Rochdale, Littleborough, and Middleton. High-performance packing service utilizing heavy-load double-walled cartons, heavy protective blankets, and structural furniture dismantling.',
              'highlights' => array('Middleton suburban moves', 'Littleborough lakeside routing', 'Dismantling and reassembly services')
            ),
            array(
              'name' => 'Bury',
              'heading' => 'House Removals Bury',
              'active' => true,
              'region' => 'suburbs',
              'desc' => 'Covering Bury, Prestwich, Radcliffe, and Ramsbottom. Our local team knows the East Lancashire road systems intimately, ensuring on-time arrival, rapid loading, and organized drop-offs.',
              'highlights' => array('Prestwich high-density residential moves', 'Radcliffe & Ramsbottom family homes', 'Local market-town removals experience')
            ),
            array(
              'name' => 'Wigan',
              'heading' => 'House Removals Wigan',
              'active' => true,
              'region' => 'outer',
              'desc' => 'Comprehensive packing, sorting, and removals in Wigan, Leigh, Ashton-in-Makerfield, and Standish. Reliable and efficient services featuring fixed-price upfront quotes and comprehensive insurance.',
              'highlights' => array('Standish & Leigh family house moves', 'Ashton-in-Makerfield logistics', 'Compact terrace specialist equipment')
            ),
            array(
              'name' => 'Tameside',
              'heading' => 'House Removals Tameside',
              'active' => true,
              'region' => 'outer',
              'desc' => 'Serving Ashton-under-Lyne, Hyde, Denton, and Stalybridge. Fully tailored removals with premium bubble wrap, professional packing sheets, and dedicated moving crews.',
              'highlights' => array('Denton & Hyde local links', 'Stalybridge hilly landscape packing', 'Premium industrial grade materials')
            ),
            array(
              'name' => 'Altrincham',
              'heading' => 'House Removals Altrincham',
              'active' => true,
              'region' => 'suburbs',
              'desc' => 'Delivering exceptional, high-end white-glove house removals for Altrincham, Bowdon, and Hale. Our premium teams handle designer furniture, expensive artwork, and sensitive electronic displays with maximum care.',
              'highlights' => array('Bowdon & Hale luxury estate moving', 'Expert piano and heavy safe logistics', 'Dedicated full unpacking services')
            ),
            array(
              'name' => 'Preston',
              'heading' => 'House Removals Preston',
              'active' => false,
              'region' => 'outer',
              'desc' => 'Covering Preston, Fulwood, and Penwortham for strategic mid-distance commuter relocations to or from Manchester. Providing high-density transit coverage and long-distance moving security.',
              'highlights' => array('Fulwood suburban moving', 'Mid-distance North West transit systems', 'Strategic multi-stop loading options')
            ),
            array(
              'name' => 'Liverpool',
              'heading' => 'House Removals Liverpool',
              'active' => false,
              'region' => 'outer',
              'desc' => 'Connecting Liverpool and Manchester for career relocations, student departures, and commercial transitions. We offer full-service packing and high-capacity Luton trucks for seamless inter-city relocations.',
              'highlights' => array('Inter-city motorway relocations', 'Liverpool city docks apartment moves', 'Full student packing specials')
            )
          );
          foreach ($areas as $area) : ?>
            <div data-name="<?php echo esc_attr(strtolower($area['name'])); ?>" data-region="<?php echo esc_attr($area['region']); ?>" class="area-card group flex flex-col justify-between bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/45 hover:shadow-xl rounded-3xl p-6 md:p-8 transition-all duration-300 relative overflow-hidden">
              <div class="absolute top-0 right-0 w-24 h-24 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.02),transparent_60%)] pointer-events-none group-hover:bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.06),transparent_60%)] transition-colors duration-300"></div>
              
              <div class="space-y-5 relative z-10">
                <div class="flex items-center justify-between">
                  <div class="h-10 w-10 bg-red-50 text-[#E53935] border border-red-100 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="map-pin" class="h-5 w-5"></i>
                  </div>
                  
                  <span class="flex items-center gap-1 bg-white border border-zinc-200 rounded-full px-2.5 py-1 text-[9px] font-mono font-black tracking-wider uppercase text-slate-500">
                    <span class="h-1.5 w-1.5 rounded-full bg-red-500 <?php echo $area['active'] ? 'animate-pulse' : ''; ?>"></span>
                    <?php echo $area['active'] ? 'ACTIVE TRUCKS' : 'OUTER ROUTE'; ?>
                  </span>
                </div>

                <div class="space-y-1">
                  <h2 class="font-sans text-xl sm:text-2xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight group-hover:text-[#E53935] transition-colors">
                    <?php echo esc_html($area['heading']); ?>
                  </h2>
                </div>

                <p class="text-slate-600 text-xs sm:text-sm font-semibold leading-relaxed">
                  <?php echo esc_html($area['desc']); ?>
                </p>

                <div class="space-y-2 pt-2">
                  <span class="text-[9px] font-mono font-black text-slate-450 uppercase tracking-wider block">Key Logistics Advantages:</span>
                  <?php foreach ($area['highlights'] as $hl) : ?>
                    <div class="flex items-start gap-2 text-xs font-semibold text-slate-700">
                      <i data-lucide="check-circle" class="h-4.5 w-4.5 text-[#E53935] shrink-0 mt-0.5"></i>
                      <span><?php echo esc_html($hl); ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="pt-6 mt-8 border-t border-zinc-200 relative z-10 space-y-2.5">
                <button class="quote-trigger-btn w-full rounded-full bg-slate-950 hover:bg-[#E53935] hover:text-white text-white font-sans text-[10px] font-black uppercase tracking-widest py-3 px-6 text-center transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                  <span>Get Free Quote</span>
                  <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </button>
                <?php
                $local_slugs = array(
                  'Salford' => 'house-removals-salford',
                  'Stockport' => 'house-removals-stockport',
                  'Altrincham' => 'house-removals-altrincham',
                  'Bolton' => 'house-removals-bolton',
                  'Oldham' => 'house-removals-oldham'
                );
                if (isset($local_slugs[$area['name']])) : ?>
                  <a href="<?php echo esc_url( home_url( '/' . $local_slugs[$area['name']] . '/' ) ); ?>" class="w-full rounded-full bg-white hover:bg-zinc-100 text-slate-955 border border-zinc-300 font-sans text-[10px] font-black uppercase tracking-widest py-2.5 px-6 text-center transition-all flex items-center justify-center gap-1">
                    <span>House removals in <?php echo esc_html($area['name']); ?></span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-[#E53935]"></i>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        
        <!-- No Results state -->
        <div id="areas-no-results" class="hidden p-20 border-2 border-dashed border-zinc-200 rounded-[32px] text-center space-y-4 max-w-xl mx-auto">
          <div class="h-12 w-12 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center text-[#E53935] mx-auto">
            <i data-lucide="info" class="h-6 w-6"></i>
          </div>
          <div class="space-y-1">
            <p class="font-sans text-sm font-black text-slate-955 uppercase m-0">No operating areas match your search</p>
            <p class="text-xs text-slate-500 font-semibold leading-relaxed">We may still be able to coordinate external moves or long-distance logistics. Get in touch with our dispatch office directly.</p>
          </div>
          <div class="flex justify-center gap-3 pt-2">
            <button id="areas-reset-search" class="rounded-full bg-slate-950 hover:bg-slate-800 text-white font-sans text-[10px] font-black uppercase tracking-widest py-2.5 px-6 cursor-pointer">
              Reset Search Filter
            </button>
            <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="rounded-full border border-zinc-300 hover:bg-zinc-50 text-slate-800 font-sans text-[10px] font-black uppercase tracking-widest py-2.5 px-6 block">
              Call Office
            </a>
          </div>
        </div>

        <!-- HIGH-IMPACT QUOTE CTA FOOTER BAR -->
        <div class="mt-20 p-8 sm:p-14 border-2 border-slate-950 bg-slate-955 rounded-[36px] bg-slate-950 text-center space-y-6 relative overflow-hidden" id="areas-quote-cta">
          <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.15),transparent_50%)] pointer-events-none animate-pulse"></div>
          
          <div class="max-w-2xl mx-auto relative z-10 space-y-4">
            <p class="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-500/10 border border-[#E53935]/30 px-3.5 py-1.5 rounded-full inline-block select-none">
              SECURE YOUR DEDICATED SLOT TODAY
            </p>
            <h2 class="text-display text-3xl sm:text-4xl lg:text-5xl font-black text-white uppercase tracking-tight leading-tight m-0">
              Moving Anywhere in Manchester?
            </h2>
            <p class="text-zinc-400 text-xs sm:text-sm leading-relaxed font-semibold">
              Get an instant, transparent, fixed-price removals estimate within 2 minutes. Our local crews operate round-the-clock, fully equipped with premium packaging, wardrobe boxes, and heavy furniture blankets.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
              <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-white hover:text-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-105">
                <i data-lucide="truck" class="h-4.5 w-4.5"></i>
                <span>Get Free Quote</span>
              </button>
              <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="w-full sm:w-auto rounded-full border-2 border-zinc-700 bg-transparent hover:bg-zinc-800 text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 text-center transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
                <i data-lucide="phone" class="h-4.5 w-4.5 text-[#E53935]"></i>
                <span>Call Main Dispatch</span>
              </a>
            </div>
            
            <p class="text-[10px] text-slate-500 font-semibold uppercase tracking-wider">
              No obligation • 100% Secure • Greater Manchester Highest Rated Move Crew
            </p>
          </div>
        </div>

      </div>
    </div>
    <?php get_template_part( 'partials/quote-form' ); ?>
</main>

<?php get_footer(); ?>
