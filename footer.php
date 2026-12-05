<footer class="bg-zinc-50 border-t border-zinc-200 text-slate-600 relative overflow-hidden">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20 relative z-10">
        <!-- Three Column Grid Split -->
        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-3">
            
            <!-- Column 1: Branding and Trust -->
            <div class="space-y-6">
                <div class="flex items-center gap-3">
                    <?php $nr_logo_id = get_theme_mod( 'custom_logo' ) ? (int) get_theme_mod( 'custom_logo' ) : nr_image_id( 'logo' ); ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php
                        if ( $nr_logo_id ) {
                            echo wp_get_attachment_image( $nr_logo_id, 'full', false, array(
                                'class'    => 'h-20 sm:h-24 md:h-28 w-auto object-contain py-1',
                                'alt'      => nr_business_name() . ' logo',
                                'sizes'    => nr_image_sizes( 'logo' ),
                                'loading'  => 'lazy',
                                'decoding' => 'async',
                            ) );
                        } else {
                            echo esc_html( nr_business_name() );
                        }
                        ?>
                    </a>
                </div>

                <p class="text-xs text-slate-500 leading-relaxed font-semibold">
                    Manchester's leading local house movers. We deliver transparent pricing, same day availability, and expert packaging support to make your residential or business relocation hassle-free.
                </p>

                <a href="#get-quote" class="quote-trigger-btn inline-flex items-center justify-center gap-2 rounded-full bg-[#E53935] hover:bg-[#c62828] px-6 py-3 text-xs font-black uppercase tracking-widest text-white shadow-md transition-all">
                    <i data-lucide="calculator" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Get My Fixed Price</span>
                </a>

                <!-- Social channels -->
                <div class="space-y-4 pt-2">
                    <div class="flex gap-3.5">
                        <a href="<?php echo esc_url( nr_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="h-9 w-9 rounded-full bg-[#25D366] text-white hover:bg-[#20ba59] hover:scale-105 transition-all flex items-center justify-center shadow-xs" aria-label="WhatsApp">
                            <svg class="h-4.5 w-4.5 fill-white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.746.953 3.71 1.458 5.704 1.46h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/people/Next-Removals/61590075394842/" target="_blank" rel="noopener noreferrer" class="h-9 w-9 rounded-full bg-[#1877F2] text-white hover:bg-[#166fe5] hover:scale-105 transition-all flex items-center justify-center shadow-xs" aria-label="Facebook">
                            <svg class="h-4.5 w-4.5 fill-white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/nextremovals/" target="_blank" rel="noopener noreferrer" class="h-9 w-9 rounded-full bg-gradient-to-tr from-[#fdaf50] via-[#e1306c] to-[#5851db] text-white hover:scale-105 transition-all flex items-center justify-center shadow-xs" aria-label="Instagram">
                            <svg class="h-4.5 w-4.5 fill-white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 0C8.74 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.74 0 12s.014 3.667.072 4.947c.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.257 0 3.666-.014 4.947-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.257-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 110 12.324 6.162 6.162 0 010-12.324zM12 16a4 4 0 100-8 4 4 0 000 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Column 2: Sitemap Navigation Shortcuts -->
            <div class="space-y-6 lg:col-span-1">
                <p class="text-display text-xs font-black uppercase tracking-widest text-slate-950 border-l-2 border-[#E53935] pl-3">
                    Explore Our Site
                </p>
                
                <div class="grid grid-cols-2 gap-x-6 gap-y-4">
                    <div class="space-y-3">
                        <span class="text-[9px] font-mono font-black text-slate-400 block uppercase tracking-wider">Services</span>
                        <nav class="flex flex-col gap-2.5 text-xs font-bold uppercase tracking-wider">
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Home</a>
                            <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">About Us</a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-manchester/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">House Removals</a>
                            <a href="<?php echo esc_url( home_url( '/packing-services-manchester/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Packing Services</a>
                            <a href="<?php echo esc_url( home_url( '/commercial-moving-manchester/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Office Removals</a>
                            <a href="<?php echo esc_url( home_url( '/furniture-moving-manchester/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Furniture Moving</a>
                            <a href="<?php echo esc_url( home_url( '/same-day-removals-manchester/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Same Day Removal</a>
                            <a href="<?php echo esc_url( home_url( '/man-and-van-manchester/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Man and Van</a>
                        </nav>
                    </div>

                    <div class="space-y-3">
                        <span class="text-[9px] font-mono font-black text-slate-400 block uppercase tracking-wider">Coverage Areas</span>
                        <nav class="flex flex-col gap-2.5 text-xs font-bold uppercase tracking-wider">
                            <a href="<?php echo esc_url( home_url( '/service-areas/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Service Areas</a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-salford/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Salford Removals</a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-stockport/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Stockport Removals</a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-altrincham/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Altrincham Removals</a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-bolton/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Bolton Removals</a>
                            <a href="<?php echo esc_url( home_url( '/house-removals-oldham/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Oldham Removals</a>
                            <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">Our Blog</a>
                            <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit">FAQ's</a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Column 3: Communication pathways and Working Hours -->
            <div class="space-y-6">
                <p class="text-display text-xs font-black uppercase tracking-widest text-slate-950 border-l-2 border-[#E53935] pl-3">
                    Contact Dispatch
                </p>

                <div class="space-y-4 text-xs text-slate-650 font-semibold">
                    <?php $nr_address_lines = nr_address_lines(); ?>
                    <?php if ( $nr_address_lines ) : ?>
                        <address class="flex gap-3 text-slate-700" style="font-style: normal;">
                            <i data-lucide="map-pin" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5"></i>
                            <span class="font-extrabold text-slate-950 leading-relaxed">
                                <?php echo implode( '<br />', array_map( 'esc_html', $nr_address_lines ) ); ?>
                            </span>
                        </address>
                    <?php endif; ?>

                    <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="flex gap-3 text-slate-700 hover:text-[#E53935] transition-colors">
                        <i data-lucide="phone" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5"></i>
                        <span class="font-extrabold text-slate-950"><?php echo esc_html( nr_setting( 'phone_display' ) ); ?></span>
                    </a>

                    <a href="<?php echo esc_url( nr_mailto_url() ); ?>" class="flex gap-3 text-slate-700 hover:text-[#E53935] transition-colors">
                        <i data-lucide="mail" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5"></i>
                        <span class="font-extrabold text-slate-950"><?php echo esc_html( nr_setting( 'email' ) ); ?></span>
                    </a>

                    <div class="flex gap-3 pt-4 border-t border-zinc-200">
                        <i data-lucide="clock" class="h-4 w-4 text-[#E53935] shrink-0 mt-0.5"></i>
                        <div>
                            <span class="font-bold text-slate-950 block uppercase text-[10px] tracking-wider">Operating Hours:</span>
                            <span class="text-[11px] text-slate-500 block leading-relaxed mt-0.5">
                                <?php foreach ( nr_opening_hours_display() as $nr_hours_line ) : ?>
                                    <?php echo esc_html( $nr_hours_line ); ?><br />
                                <?php endforeach; ?>
                                (Emergency Same-Day Response Active)
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bottom copyright -->
        <div class="mt-16 pt-8 border-t border-zinc-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-[10px] text-slate-500 font-black uppercase tracking-wider">
            <div class="space-y-1.5">
                <p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( nr_business_name() ); ?>. All rights reserved.</p>
                <?php if ( '' !== nr_setting( 'companies_house_no' ) ) : ?>
                    <p>Registered in England &amp; Wales. Company no. <?php echo esc_html( nr_setting( 'companies_house_no' ) ); ?></p>
                <?php endif; ?>
                <?php
                $nr_cover = array();
                if ( '' !== nr_setting( 'insurance_git_amount' ) ) {
                    $nr_cover[] = 'Goods in transit cover: ' . nr_setting( 'insurance_git_amount' );
                }
                if ( '' !== nr_setting( 'insurance_pl_amount' ) ) {
                    $nr_cover[] = 'Public liability cover: ' . nr_setting( 'insurance_pl_amount' );
                }
                ?>
                <?php if ( $nr_cover ) : ?>
                    <p><?php echo esc_html( implode( ' · ', $nr_cover ) ); ?></p>
                <?php endif; ?>
            </div>

            <?php if ( nr_setting( 'bar_member' ) ) : ?>
                <?php
                $nr_bar_logo = nr_bar_logo_url(); // assets/img/bar-logo.svg or .png
                ?>
                <div class="shrink-0">
                    <?php if ( $nr_bar_logo ) : ?>
                        <img src="<?php echo esc_url( $nr_bar_logo ); ?>" alt="<?php echo esc_attr( 'Member of the British Association of Removers' ); ?>" class="h-12 w-auto"<?php echo nr_bar_logo_dimensions( 48 ); // phpcs:ignore WordPress.Security.EscapeOutput -- integers only ?> loading="lazy" decoding="async" />
                    <?php else : ?>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-white px-3 py-1.5 text-slate-700">
                            <i data-lucide="badge-check" class="h-3.5 w-3.5 text-[#E53935]"></i>
                            <?php echo esc_html( 'BAR Member · British Association of Removers' ); ?>
                        </span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</footer>



<!-- Floating WhatsApp Button -->
<a
  href="<?php echo esc_url( nr_whatsapp_url() ); ?>"
  target="_blank"
  rel="noopener noreferrer"
  class="hover:bg-[#22c35e] hover:scale-110 transition-all duration-300 select-none group"
  aria-label="Contact us on WhatsApp"
  id="whatsapp-floating-button"
  style="position: fixed; bottom: 24px; right: 24px; z-index: 99999; display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 9999px; background-color: #25D366; color: #fff; box-shadow: 0 4px 14px rgba(37, 211, 102, 0.4);"
>
  <span class="absolute right-full mr-3 bg-slate-950 text-white text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 pointer-events-none whitespace-nowrap shadow-md">
    Chat on WhatsApp
  </span>
  <!-- Pulsing Outer Ring -->
  <span class="animate-ping" style="position: absolute; inset: 0; border-radius: 9999px; background-color: #25D366; opacity: 0.4; pointer-events: none;"></span>
  <!-- SVG WhatsApp Brand Logo -->
  <svg 
    xmlns="http://www.w3.org/2000/svg" 
    viewBox="0 0 448 512" 
    fill="currentColor" 
    style="width: 24px; height: 24px; position: relative; z-index: 10;"
  >
    <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 512l148.4-38.9c32.7 17.9 69.5 27.3 107.4 27.3 122.4 0 222-99.6 222-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-88 23.1 23.5-85.8-4.4-7c-18.4-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.7-186.6 184.7zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
  </svg>
</a>

<?php wp_footer(); ?>
</body>
</html>
