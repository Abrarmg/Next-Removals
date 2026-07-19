<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'antialiased bg-[#f8fafc] text-slate-950 font-sans' ); ?>>
<?php wp_body_open(); ?>

<!-- Premium accent colored bar at the very top -->
<div class="bg-slate-950 text-[10px] font-black text-white py-1.5 px-4 text-center tracking-widest uppercase flex items-center justify-center gap-1.5 sm:gap-3 select-none">
    <span class="inline-flex h-1.5 w-1.5 rounded-full bg-[#E53935] animate-pulse shrink-0"></span>
    <span>SAME-DAY HOUSE REMOVALS ACROSS GREATER MANCHESTER</span>
    <span class="hidden sm:inline text-zinc-500">•</span>
    <span class="hidden sm:inline">FULLY INSURED & TRUSTED BY LOCAL FAMILIES</span>
</div>

<header class="site-header-custom sticky top-0 z-50 w-full border-b border-zinc-100 bg-white/90 backdrop-blur-md transition-shadow duration-300 shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 md:h-24 items-center justify-between">
            <div class="flex items-center gap-3 nav-logo-reveal">
                <?php
                if ( has_custom_logo() ) {
                    $custom_logo_id = get_theme_mod( 'custom_logo' );
                    $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                    $logo_url = $logo[0];
                } else {
                    $logo_url = 'https://i.ibb.co/DHXZttNq/Whats-App-Image-2026-05-20-at-2-08-33-PM.jpg';
                }
                ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3">
                    <img 
                        src="<?php echo esc_url( $logo_url ); ?>" 
                        alt="<?php bloginfo( 'name' ); ?> logo - premium reliable home movers in Manchester" 
                        title="<?php bloginfo( 'name' ); ?> - Trusted Manchester Removal Company"
                        width="100"
                        height="80"
                        class="h-14 sm:h-16 md:h-18 lg:h-20 w-auto object-contain py-1"
                    />
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="hidden lg:flex items-center gap-7 nav-links-reveal">
                <?php if ( has_nav_menu( 'primary' ) ) : ?>
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'flex items-center gap-7 list-none m-0 p-0',
                        'walker'         => new Next_Removals_Header_Menu_Walker(),
                        'fallback_cb'    => false,
                    ) );
                    ?>
                <?php else : ?>
                    <!-- Default Beautiful Fallback Menu matching Navigation.tsx -->
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="font-sans text-xs font-black uppercase tracking-widest text-slate-800 hover:text-[#E53935] transition-colors relative py-1.5">Home</a>
                    <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="font-sans text-xs font-black uppercase tracking-widest text-slate-800 hover:text-[#E53935] transition-colors relative py-1.5">About Us</a>
                    
                    <!-- Services Dropdown -->
                    <div class="relative group py-1.5">
                        <button class="font-sans text-xs font-black transition-all duration-200 cursor-pointer uppercase tracking-widest relative select-none flex items-center gap-1 text-slate-800 hover:text-[#E53935]">
                            <span>Our Services</span>
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-current stroke-[3] transition-transform duration-200 group-hover:rotate-180"></i>
                        </button>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-56 rounded-xl border border-zinc-200 bg-white p-2 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 scale-95 group-hover:scale-100 origin-top z-50">
                            <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="truck" class="h-4 w-4 stroke-[2.5]"></i>House Removals
                            </a>
                            <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="layers" class="h-4 w-4 stroke-[2.5]"></i>Packing Services
                            </a>
                            <a href="<?php echo esc_url( home_url( '/commercial-moving-manchester/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="briefcase" class="h-4 w-4 stroke-[2.5]"></i>Commercial Moving
                            </a>
                            <a href="<?php echo esc_url( home_url( '/furniture-moving-manchester/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="armchair" class="h-4 w-4 stroke-[2.5]"></i>Furniture Moving
                            </a>
                            <a href="<?php echo esc_url( home_url( '/same-day-removals-manchester/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="zap" class="h-4 w-4 stroke-[2.5] text-[#E53935]"></i>Same Day Removal
                            </a>
                            <a href="<?php echo esc_url( home_url( '/man-and-van-manchester/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="truck" class="h-4 w-4 stroke-[2.5]"></i>Man & Van Manchester
                            </a>
                            <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-zinc-50 text-slate-700 hover:text-slate-900 transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>All Services
                            </a>
                        </div>
                    </div>

                    <!-- Service Areas Dropdown -->
                    <div class="relative group py-1.5">
                        <button class="font-sans text-xs font-black transition-all duration-200 cursor-pointer uppercase tracking-widest relative select-none flex items-center gap-1 text-slate-800 hover:text-[#E53935]">
                            <span>Service Areas</span>
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-current stroke-[3] transition-transform duration-200 group-hover:rotate-180"></i>
                        </button>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-56 rounded-xl border border-zinc-200 bg-white p-2 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 scale-95 group-hover:scale-100 origin-top z-50">
                            <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-4 w-4 stroke-[2.5]"></i>All Service Areas
                            </a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-salford/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-4 w-4 stroke-[2.5] text-[#E53935]"></i>Salford Removals
                            </a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-stockport/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-4 w-4 stroke-[2.5] text-[#E53935]"></i>Stockport Removals
                            </a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-altrincham/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-4 w-4 stroke-[2.5] text-[#E53935]"></i>Altrincham Removals
                            </a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-bolton/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-4 w-4 stroke-[2.5] text-[#E53935]"></i>Bolton Removals
                            </a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-oldham/' ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-4 w-4 stroke-[2.5] text-[#E53935]"></i>Oldham Removals
                            </a>
                        </div>
                    </div>

                    <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="font-sans text-xs font-black uppercase tracking-widest text-slate-800 hover:text-[#E53935] transition-colors relative py-1.5">Blog</a>
                    <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="font-sans text-xs font-black uppercase tracking-widest text-slate-800 hover:text-[#E53935] transition-colors relative py-1.5">FAQ's</a>
                <?php endif; ?>
            </nav>

            <!-- Desktop Actions -->
            <div class="hidden lg:flex items-center gap-5 nav-links-reveal">

                <a href="tel:+447345889207" class="flex items-center gap-2 font-sans text-xs font-black text-slate-800 hover:text-[#E53935] uppercase tracking-wider transition-all duration-250 hover:scale-[1.02]">
                    <div class="p-1.5 rounded-full bg-slate-50 border border-zinc-200">
                        <i data-lucide="phone" class="h-3.5 w-3.5 text-[#E53935] shrink-0 fill-current"></i>
                    </div>
                    <span>+44 7345 889207</span>
                </a>

                <button class="quote-trigger-btn rounded-full bg-[#E53935] px-6 py-2.5 text-center text-xs font-extrabold text-white tracking-widest uppercase hover:bg-red-700 transition-all duration-250 shadow-md shadow-red-500/15 hover:shadow-lg hover:shadow-red-500/25 active:scale-[0.98] cursor-pointer">
                    Get Free Quote
                </button>
            </div>

            <!-- Mobile Hamburger Toggle -->
            <div class="flex items-center gap-2 lg:hidden">
                <button id="mobile-menu-toggle" class="flex h-10 w-10 items-center justify-center rounded-full border border-zinc-200 text-slate-800 hover:border-[#E53935] bg-white transition-colors cursor-pointer" aria-label="Toggle Menu">
                    <i data-lucide="menu" id="menu-icon" class="h-5 w-5"></i>
                    <i data-lucide="x" id="close-icon" class="h-5 w-5 hidden"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Panel -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-zinc-200 bg-white px-4 py-6 shadow-inner">
        <div class="flex flex-col gap-4">
            <!-- Mobile Links fallback -->
            <?php if ( has_nav_menu( 'primary' ) ) : ?>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'flex flex-col gap-4 list-none m-0 p-0',
                    'walker'         => new Next_Removals_Header_Menu_Walker(),
                    'fallback_cb'    => false,
                ) );
                ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="w-full text-left font-sans text-sm font-black text-slate-900 hover:text-[#E53935] py-2.5 border-b border-zinc-100 uppercase tracking-wider">Home</a>
                <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="w-full text-left font-sans text-sm font-black text-slate-900 hover:text-[#E53935] py-2.5 border-b border-zinc-100 uppercase tracking-wider">About Us</a>
                
                <!-- Services Mob -->
                <div class="border-b border-zinc-100 pb-2.5">
                    <div class="w-full text-left font-sans text-sm font-black text-slate-900 py-2.5 uppercase tracking-wider">Our Services</div>
                    <div class="pl-4 flex flex-col gap-2">
                        <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>House Removals
                        </a>
                        <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Packing Services
                        </a>
                        <a href="<?php echo esc_url( home_url( '/commercial-moving-manchester/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Commercial Moving
                        </a>
                        <a href="<?php echo esc_url( home_url( '/furniture-moving-manchester/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Furniture Moving
                        </a>
                        <a href="<?php echo esc_url( home_url( '/same-day-removals-manchester/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Same Day Removal
                        </a>
                        <a href="<?php echo esc_url( home_url( '/man-and-van-manchester/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Man & Van Manchester
                        </a>
                    </div>
                </div>

                <!-- Areas Mob -->
                <div class="border-b border-zinc-100 pb-2.5">
                    <div class="w-full text-left font-sans text-sm font-black text-slate-900 py-2.5 uppercase tracking-wider">Service Areas</div>
                    <div class="pl-4 flex flex-col gap-2">
                        <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>All Service Areas
                        </a>
                        <a href="<?php echo esc_url( home_url( '/house-removals-salford/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Salford Removals
                        </a>
                        <a href="<?php echo esc_url( home_url( '/house-removals-stockport/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Stockport Removals
                        </a>
                        <a href="<?php echo esc_url( home_url( '/house-removals-altrincham/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Altrincham Removals
                        </a>
                        <a href="<?php echo esc_url( home_url( '/house-removals-bolton/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Bolton Removals
                        </a>
                        <a href="<?php echo esc_url( home_url( '/house-removals-oldham/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>Oldham Removals
                        </a>
                    </div>
                </div>

                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="w-full text-left font-sans text-sm font-black text-slate-900 hover:text-[#E53935] py-2.5 border-b border-zinc-100 uppercase tracking-wider">Blog</a>
                <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="w-full text-left font-sans text-sm font-black text-slate-900 hover:text-[#E53935] py-2.5 border-b border-zinc-100 uppercase tracking-wider">FAQ's</a>
            <?php endif; ?>

            <div class="pt-4 flex flex-col gap-3">
                <a href="tel:+447345889207" class="flex items-center justify-center gap-3 rounded-full border border-zinc-200 bg-white py-3 text-center text-xs font-black uppercase tracking-widest text-slate-800 hover:bg-slate-50 transition-colors">
                    <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
                    <span>Call +44 7345 889207</span>
                </a>
                <button class="quote-trigger-btn w-full rounded-full bg-[#E53935] hover:bg-[#c62828] active:scale-[0.99] py-3 text-center text-xs font-black uppercase tracking-widest text-white transition-all shadow-sm">
                    Get Your Free Quote
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Estimates Sidebar (Persistence Drawer) -->
<div id="quotes-panel" class="hidden fixed inset-0 overflow-hidden" style="z-index: 99999;" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
    <div class="absolute inset-0 overflow-hidden">
        <!-- Backdrop -->
        <div id="quotes-panel-backdrop" class="absolute inset-0 bg-slate-900/60 transition-opacity backdrop-blur-sm"></div>

        <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
            <div class="pointer-events-auto w-screen max-w-md">
                <div class="flex h-full flex-col overflow-y-auto bg-white py-6 shadow-2xl">
                    <!-- Drawer Header -->
                    <div class="px-4 sm:px-6 border-b border-zinc-150 pb-5">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-2">
                                <i data-lucide="clipboard-check" class="h-5 w-5 text-[#E53935]"></i>
                                <h2 class="text-display text-lg font-bold text-slate-950" id="slide-over-title">
                                    My Requested Quotes
                                </h2>
                            </div>
                            <div class="ml-3 flex h-7 items-center">
                                <button type="button" id="close-quotes-panel" class="rounded-full h-8 w-8 inline-flex items-center justify-center bg-slate-50 text-slate-400 hover:text-slate-500 border border-zinc-200 cursor-pointer focus:outline-none">
                                    <span class="sr-only">Close panel</span>
                                    <i data-lucide="x" class="h-5 w-5"></i>
                                </button>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            These estimates are saved locally on your device based on Manchester average rates. Call to finalize your booking!
                        </p>
                    </div>

                    <!-- Drawer Body -->
                    <div class="relative mt-6 flex-1 px-4 sm:px-6">
                        <div id="quotes-list-container" class="space-y-4">
                            <!-- Injected dynamically via JS -->
                        </div>
                    </div>

                    <!-- Drawer Footer -->
                    <div class="border-t border-zinc-150 px-4 sm:px-6 pt-5">
                        <a href="tel:+447345889207" class="flex items-center justify-center gap-2 rounded-full bg-[#E53935] hover:bg-[#c62828] px-4 py-3.5 text-center text-xs font-black uppercase tracking-widest text-white transition-colors">
                            <i data-lucide="phone" class="h-4 w-4"></i>
                            <span>Instantly Speak with Dispatch: +44 7345 889207</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
