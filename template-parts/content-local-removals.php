<?php
/**
 * Template part for rendering localized area landing pages.
 */

// Safely extract variables with defaults
$area_name         = isset($args['area_name']) ? $args['area_name'] : '';
$hero_subtitle     = isset($args['hero_subtitle']) ? $args['hero_subtitle'] : '';
$intro_h2          = isset($args['intro_h2']) ? $args['intro_h2'] : '';
$intro_paragraph_1 = isset($args['intro_paragraph_1']) ? $args['intro_paragraph_1'] : '';
$intro_paragraph_2 = isset($args['intro_paragraph_2']) ? $args['intro_paragraph_2'] : '';
$intro_paragraph_3 = isset($args['intro_paragraph_3']) ? $args['intro_paragraph_3'] : '';
$permit_text       = isset($args['permit_text']) ? $args['permit_text'] : '';
$permit_url        = isset($args['permit_url']) ? $args['permit_url'] : '';
$permit_anchor     = isset($args['permit_anchor']) ? $args['permit_anchor'] : '';
$section2_h2       = isset($args['section2_h2']) ? $args['section2_h2'] : '';
$section2_p1       = isset($args['section2_p1']) ? $args['section2_p1'] : '';
$section2_p2       = isset($args['section2_p2']) ? $args['section2_p2'] : '';
$neighborhoods     = isset($args['neighborhoods']) ? $args['neighborhoods'] : array();
$why_choose        = isset($args['why_choose']) ? $args['why_choose'] : array();
$faqs              = isset($args['faqs']) ? $args['faqs'] : array();
$closing_h3        = isset($args['closing_h3']) ? $args['closing_h3'] : '';
$closing_p         = isset($args['closing_p']) ? $args['closing_p'] : '';
$image_intro       = isset($args['image_intro']) ? $args['image_intro'] : 'https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg';
$image_sec2        = isset($args['image_sec2']) ? $args['image_sec2'] : 'https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg';
?>

<div class="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="removals-<?php echo esc_attr(strtolower($area_name)); ?>-page-root">
  
  <!-- Visual Accent Blueprint Overlay -->
  <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none"></div>
  <div class="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.02),transparent_50%)] pointer-events-none"></div>

  <!-- Hero Breadcrumb Header block -->
  <div class="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="<?php echo esc_attr(strtolower($area_name)); ?>-hero-breadcrumb-bar">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 font-sans">
        <div>
          <h1 class="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
            House Removals <?php echo esc_html($area_name); ?>
          </h1>
          <p class="text-sm font-semibold text-slate-500 mt-2">
            <?php echo esc_html($hero_subtitle); ?>
          </p>
        </div>
        <div class="flex items-center gap-2.5 text-xs font-bold text-slate-500">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-[#E53935] transition-colors">
            Home
          </a>
          <span>/</span>
          <a href="<?php echo esc_url(home_url('/service-areas/')); ?>" class="hover:text-[#E53935] transition-colors">
            Service Areas
          </a>
          <span>/</span>
          <span class="text-slate-950 font-bold"><?php echo esc_html($area_name); ?> Removals</span>
        </div>
      </div>
    </div>
  </div>

  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10 font-sans">

    <!-- Section 1: H1 Title & Split Layout Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24" id="<?php echo esc_attr(strtolower($area_name)); ?>-intro-grid">
      <div class="lg:col-span-7 space-y-6 text-left">
        <span class="inline-flex h-2 w-16 rounded-full bg-[#E53935]"></span>
        <h2 class="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-950 leading-tight uppercase mt-0">
          <?php echo esc_html($intro_h2); ?>
        </h2>

        <p class="text-base sm:text-lg text-slate-955 font-bold leading-relaxed">
          <?php echo $intro_paragraph_1; // HTML links are passed inside ?>
        </p>

        <p class="text-slate-655 text-sm sm:text-base leading-relaxed font-semibold">
          <?php echo $intro_paragraph_2; ?>
        </p>

        <p class="text-slate-655 text-sm sm:text-base leading-relaxed">
          <?php echo $intro_paragraph_3; ?>
          <?php if (!empty($permit_url)) : ?>
            Learn more and <a href="<?php echo esc_url($permit_url); ?>" target="_blank" rel="noopener noreferrer" class="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5"><?php echo esc_html($permit_anchor); ?></a> directly with the local council.
          <?php endif; ?>
        </p>

        <div class="pt-4 flex flex-col sm:flex-row gap-4">
          <button class="quote-trigger-btn rounded-full bg-[#E53935] hover:bg-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md flex items-center justify-center gap-2 transform hover:scale-102 cursor-pointer">
            <i data-lucide="truck" class="h-4.5 w-4.5"></i>
            <span>Get a Free <?php echo esc_html($area_name); ?> Quote</span>
          </button>
        </div>
      </div>

      <!-- High Context Visual Image Panel -->
      <div class="lg:col-span-5" id="<?php echo esc_attr(strtolower($area_name)); ?>-side-illustration">
        <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-lg">
          <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
            <img 
              src="<?php echo esc_url($image_intro); ?>" 
              alt="Next Removals team loading packing van for house moves in <?php echo esc_attr($area_name); ?>" 
              loading="lazy"
              width="500"
              height="375"
              class="w-full h-full object-cover"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Section 2: Specialty / Property Mix -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24 lg:flex-row-reverse" id="<?php echo esc_attr(strtolower($area_name)); ?>-quays-specialists">
      <div class="lg:col-span-7 order-first lg:order-last space-y-6 text-left">
        <div class="flex items-center gap-2.5">
          <div class="h-8 w-8 bg-red-50 text-[#E53935] rounded-lg flex items-center justify-center font-bold">
            <i data-lucide="building-2" class="h-4.5 w-4.5"></i>
          </div>
          <h2 class="text-display text-2xl sm:text-3xl font-black tracking-tight text-slate-950 uppercase m-0">
            <?php echo esc_html($section2_h2); ?>
          </h2>
        </div>

        <p class="text-sm sm:text-base text-slate-655 leading-relaxed font-semibold">
          <?php echo esc_html($section2_p1); ?>
        </p>

        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
          <?php echo esc_html($section2_p2); ?>
        </p>

        <?php if (!empty($permit_text)) : ?>
          <div class="p-5 bg-red-50/50 border border-red-100 rounded-3xl text-xs text-slate-705 leading-relaxed text-left space-y-1.5 font-semibold">
            <span class="font-sans font-black text-[#E53935] uppercase tracking-wider block">⚠️ Local Council Permit Advisory:</span>
            <p class="m-0"><?php echo esc_html($permit_text); ?></p>
          </div>
        <?php endif; ?>
      </div>

      <div class="lg:col-span-5">
        <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-lg">
          <div class="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
            <img 
              src="<?php echo esc_url($image_sec2); ?>" 
              alt="Boxes and furniture loaded inside Next Removals transit van in <?php echo esc_attr($area_name); ?>" 
              loading="lazy"
              width="500"
              height="375"
              class="w-full h-full object-cover"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Section 3: Areas We Cover - Grid Layout -->
    <?php if (!empty($neighborhoods)) : ?>
      <div class="bg-slate-50 border border-zinc-200 rounded-[32px] p-8 md:p-12 mb-24 text-left" id="<?php echo esc_attr(strtolower($area_name)); ?>-areas-we-cover">
        <div class="max-w-3xl space-y-4 mb-8 font-sans">
          <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
            Local Locations Covered in <?php echo esc_html($area_name); ?>
          </h2>
          <p class="text-xs sm:text-sm text-slate-655 font-semibold leading-relaxed">
            We carry out prompt, professional home removals and commercial relocation services across the entire <?php echo esc_html($area_name); ?> borough, including:
          </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
          <?php foreach ($neighborhoods as $nb) : ?>
            <div class="bg-white border border-zinc-200 hover:border-[#E53935] hover:shadow-md rounded-2xl p-4.5 flex items-center gap-3 transition-all duration-200 select-none">
              <div class="h-2 w-2 rounded-full bg-[#E53935] shrink-0"></div>
              <span class="font-black text-xs text-slate-955 uppercase tracking-wide"><?php echo esc_html($nb); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Section 4: Why Choose Next Removals -->
    <?php if (!empty($why_choose)) : ?>
      <div class="space-y-12 mb-24" id="<?php echo esc_attr(strtolower($area_name)); ?>-why-choose-us">
        <div class="text-center max-w-2xl mx-auto space-y-4 font-sans">
          <h2 class="text-display text-2xl sm:text-3xl lg:text-4xl font-black text-slate-950 uppercase tracking-tight m-0">
            Why Choose Next Removals in <?php echo esc_html($area_name); ?>
          </h2>
          <p class="text-xs sm:text-sm text-slate-500 font-semibold">
            Delivering high-performance transit protection, item care, and fixed pricing to <?php echo esc_html($area_name); ?> residents.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
          <?php foreach ($why_choose as $item) : ?>
            <div class="bg-zinc-50 border border-zinc-200 rounded-3xl p-6.5 hover:bg-white hover:border-[#E53935]/40 hover:shadow-xl transition-all duration-300">
              <div class="h-10 w-10 rounded-xl bg-red-50 text-[#E53935] border border-red-100 flex items-center justify-center mb-4.5">
                <i data-lucide="<?php echo esc_attr($item['icon']); ?>" class="h-5 w-5 stroke-[2.5]"></i>
              </div>
              <h3 class="font-sans text-xs font-black text-slate-950 uppercase tracking-wider mb-2"><?php echo esc_html($item['title']); ?></h3>
              <p class="text-[11px] text-slate-500 font-semibold leading-relaxed m-0"><?php echo esc_html($item['desc']); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Section 5: FAQs Accordion -->
    <?php if (!empty($faqs)) : ?>
      <div class="max-w-3xl mx-auto mb-24" id="<?php echo esc_attr(strtolower($area_name)); ?>-faq-section">
        <div class="text-center space-y-4 mb-10 font-sans">
          <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-955 uppercase tracking-tight m-0">
            Frequently Asked Questions
          </h2>
          <p class="text-xs sm:text-sm text-slate-500 font-semibold">
            Got queries about moving in <?php echo esc_html($area_name); ?>? Here are quick, straight-to-the-point answers.
          </p>
        </div>

        <div class="space-y-4 text-left">
          <?php foreach ($faqs as $index => $faq) : ?>
            <div class="bg-white border-2 border-zinc-200 rounded-3xl overflow-hidden transition-all duration-300 faq-accordion">
              <button class="faq-accordion-btn w-full text-left p-6 flex justify-between items-center gap-4 hover:bg-zinc-50 transition-colors select-none cursor-pointer">
                <span class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-wide flex items-center gap-2.5">
                  <i data-lucide="help-circle" class="h-4 w-4 text-[#E53935] shrink-0"></i>
                  <?php echo esc_html($faq['q']); ?>
                </span>
                <i data-lucide="chevron-down" class="h-4.5 w-4.5 text-slate-650 transition-transform duration-350 shrink-0"></i>
              </button>

              <div class="faq-accordion-content hidden">
                <div class="p-6 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed m-0 border-t border-zinc-150 bg-slate-50/60">
                  <?php echo esc_html($faq['a']); ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Closing CTA -->
    <div class="p-8 sm:p-14 border-2 border-slate-950 bg-slate-950 rounded-[36px] text-center space-y-6 relative overflow-hidden" id="<?php echo esc_attr(strtolower($area_name)); ?>-closing-cta">
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.15),transparent_50%)] pointer-events-none animate-pulse"></div>
      
      <div class="max-w-2xl mx-auto relative z-10 space-y-4">
        <span class="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-500/10 border border-[#E53935]/30 px-3.5 py-1.5 rounded-full inline-block">
          GET IN TOUCH FOR <?php echo esc_html(strtoupper($area_name)); ?> AREA MOVES
        </span>
        <h3 class="text-display text-3xl sm:text-4xl lg:text-5xl font-black text-white uppercase tracking-tight leading-tight m-0">
          <?php echo esc_html($closing_h3); ?>
        </h3>
        <p class="text-zinc-400 text-xs sm:text-sm leading-relaxed font-semibold">
          <?php echo esc_html($closing_p); ?>
        </p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
          <button class="quote-trigger-btn w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-white hover:text-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-[1.03]">
            <i data-lucide="truck" class="h-4.5 w-4.5"></i>
            <span>Get a Free <?php echo esc_html($area_name); ?> Quote</span>
          </button>
          <a href="tel:+447345889207" class="w-full sm:w-auto rounded-full border-2 border-zinc-700 bg-transparent hover:bg-zinc-800 text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 text-center transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
            <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
            <span>Call Now (+44 7345 889207)</span>
          </a>
        </div>
      </div>
    </div>

  </div>

</div>
