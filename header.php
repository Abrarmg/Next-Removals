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
                <?php $nr_logo_id = get_theme_mod( 'custom_logo' ) ? (int) get_theme_mod( 'custom_logo' ) : nr_image_id( 'logo' ); ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3">
                        <?php
                        if ( $nr_logo_id ) {
                            echo wp_get_attachment_image( $nr_logo_id, 'full', false, array(
                                'class'    => 'h-14 sm:h-16 md:h-18 lg:h-20 w-auto object-contain py-1',
                                'alt'      => nr_business_name() . ' logo',
                                'sizes'    => nr_image_sizes( 'logo' ),
                                'loading'       => false,   // above the fold
                                'fetchpriority' => 'auto',  // keep "high" for the page's hero image only
                                'decoding'      => 'async',
                            ) );
                        } else {
                            echo esc_html( nr_business_name() );
                        }
                        ?>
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
                            <?php
                            // All pages using the Service Page template, in menu order.
                            $nr_svc_icons = array( 'house-removals-manchester' => 'home', 'man-and-van-manchester' => 'truck', 'same-day-removals-manchester' => 'zap', 'packing-services-manchester' => 'package', 'furniture-moving-manchester' => 'armchair', 'commercial-moving-manchester' => 'briefcase' );
                            foreach ( nr_pages_with_template( NR_SERVICE_TEMPLATE ) as $nr_menu_page ) :
                                ?>
                                <a href="<?php echo esc_url( get_permalink( $nr_menu_page ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                    <i data-lucide="<?php echo esc_attr( isset( $nr_svc_icons[ $nr_menu_page->post_name ] ) ? $nr_svc_icons[ $nr_menu_page->post_name ] : 'truck' ); ?>" class="h-4 w-4 stroke-[2.5]"></i><?php echo esc_html( nr_menu_service_label( $nr_menu_page ) ); ?>
                                </a>
                            <?php endforeach; ?>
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
                            <?php foreach ( nr_pages_with_template( NR_AREA_TEMPLATE ) as $nr_menu_page ) : // All area pages ?>
                                <a href="<?php echo esc_url( get_permalink( $nr_menu_page ) ); ?>" class="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2">
                                    <i data-lucide="map-pin" class="h-4 w-4 stroke-[2.5] text-[#E53935]"></i><?php echo esc_html( nr_menu_area_label( $nr_menu_page ) . ' Removals' ); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="font-sans text-xs font-black uppercase tracking-widest text-slate-800 hover:text-[#E53935] transition-colors relative py-1.5">Blog</a>
                    <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="font-sans text-xs font-black uppercase tracking-widest text-slate-800 hover:text-[#E53935] transition-colors relative py-1.5">FAQ</a>
                <?php endif; ?>
            </nav>

            <!-- Desktop Actions -->
            <div class="hidden lg:flex items-center gap-5 nav-links-reveal">

                <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="flex items-center gap-2 font-sans text-xs font-black text-slate-800 hover:text-[#E53935] uppercase tracking-wider transition-all duration-250 hover:scale-[1.02]">
                    <div class="p-1.5 rounded-full bg-slate-50 border border-zinc-200">
                        <i data-lucide="phone" class="h-3.5 w-3.5 text-[#E53935] shrink-0 fill-current"></i>
                    </div>
                    <span><?php echo esc_html( nr_setting( 'phone_display' ) ); ?></span>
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
                        <?php foreach ( nr_pages_with_template( NR_SERVICE_TEMPLATE ) as $nr_menu_page ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $nr_menu_page ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span><?php echo esc_html( nr_menu_service_label( $nr_menu_page ) ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Areas Mob -->
                <div class="border-b border-zinc-100 pb-2.5">
                    <div class="w-full text-left font-sans text-sm font-black text-slate-900 py-2.5 uppercase tracking-wider">Service Areas</div>
                    <div class="pl-4 flex flex-col gap-2">
                        <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span>All Service Areas
                        </a>
                        <?php foreach ( nr_pages_with_template( NR_AREA_TEMPLATE ) as $nr_menu_page ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $nr_menu_page ) ); ?>" class="w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 text-slate-500 hover:text-[#E53935]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#E53935]"></span><?php echo esc_html( nr_menu_area_label( $nr_menu_page ) . ' Removals' ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="w-full text-left font-sans text-sm font-black text-slate-900 hover:text-[#E53935] py-2.5 border-b border-zinc-100 uppercase tracking-wider">Blog</a>
                <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="w-full text-left font-sans text-sm font-black text-slate-900 hover:text-[#E53935] py-2.5 border-b border-zinc-100 uppercase tracking-wider">FAQ</a>
            <?php endif; ?>

            <div class="pt-4 flex flex-col gap-3">
                <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="flex items-center justify-center gap-3 rounded-full border border-zinc-200 bg-white py-3 text-center text-xs font-black uppercase tracking-widest text-slate-800 hover:bg-slate-50 transition-colors">
                    <i data-lucide="phone" class="h-4 w-4 text-[#E53935]"></i>
                    <span>Call <?php echo esc_html( nr_setting( 'phone_display' ) ); ?></span>
                </a>
                <button class="quote-trigger-btn w-full rounded-full bg-[#E53935] hover:bg-[#c62828] active:scale-[0.99] py-3 text-center text-xs font-black uppercase tracking-widest text-white transition-all shadow-sm">
                    Get Your Free Quote
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Estimates Sidebar (Persistence Drawer) -->

