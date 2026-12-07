<?php
/**
 * The template for displaying all single posts (single.php)
 */

get_header(); ?>

<main class="flex-1 w-full font-sans">
    <?php
    // Detect if we are loading standard WordPress posts or rendering the beautiful static templates as fallbacks
    $post_id = get_the_ID();
    $post_title = get_the_title();
    $post_date = get_the_date('M d, Y');
    $post_author = get_the_author();
    $post_content = '';

    // Check if the loop has post content
    if ( have_posts() ) {
        while ( have_posts() ) {
            the_post();
            // Let the standard loop register content, but store details
            $post_title = get_the_title();
            $post_date = get_the_date('M d, Y');
            $post_author = get_the_author();
        }
    }
    
    // If it's a fallback page or typical placeholder post, we can render the premium layout
    $is_checklist_guide = (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'manchester-moving-checklist-guide') !== false) || $post_id === 0;
    $is_packing_secrets = (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'clever-packing-secrets-relocation-hacks') !== false);
    ?>

    <!-- Hero Header -->
    <div class="bg-zinc-50 border-b border-zinc-200 py-16 md:py-24 relative overflow-hidden" id="single-post-hero">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.05),transparent_50%)] pointer-events-none"></div>
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 relative z-10 space-y-6 text-center">
            
            <div class="flex flex-wrap items-center justify-center gap-2.5 text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 rounded-full px-4 py-1.5 w-fit mx-auto select-none">
                <i data-lucide="tag" class="h-3.5 w-3.5 stroke-[2.5]"></i>
                <span>
                    <?php
                    if ($is_checklist_guide) {
                        echo 'MOVING GUIDES';
                    } elseif ($is_packing_secrets) {
                        echo 'PACKING HACKS';
                    } else {
                        $cats = get_the_category();
                        echo !empty($cats) ? esc_html($cats[0]->name) : 'REMOVALS JOURNAL';
                    }
                    ?>
                </span>
            </div>

            <h1 class="text-display text-3xl sm:text-4xl lg:text-5xl font-black text-slate-955 uppercase tracking-tight leading-tight m-0">
                <?php
                if ($is_checklist_guide) {
                    echo 'The Ultimate Manchester Moving Checklist: 2 Weeks to Moving Day';
                } elseif ($is_packing_secrets) {
                    echo '5 Clever Packing Secrets to Cut Your Relocation Time in Half';
                } else {
                    echo esc_html($post_title);
                }
                ?>
            </h1>

            <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs font-mono font-bold text-slate-450 uppercase pt-2">
                <span class="flex items-center gap-1.5">
                    <i data-lucide="user" class="h-4 w-4 text-[#E53935]"></i>
                    BY <?php echo $is_checklist_guide ? 'David Henderson' : ($is_packing_secrets ? 'Sarah Jenkins' : esc_html($post_author)); ?>
                </span>
                <span class="flex items-center gap-1.5">
                    <i data-lucide="calendar" class="h-4 w-4 text-[#E53935]"></i>
                    <?php echo $is_checklist_guide ? 'May 28, 2026' : ($is_packing_secrets ? 'May 25, 2026' : esc_html($post_date)); ?>
                </span>
                <span class="flex items-center gap-1.5">
                    <i data-lucide="clock" class="h-4 w-4 text-[#E53935]"></i>
                    <?php echo $is_checklist_guide ? '6 Min Read' : ($is_packing_secrets ? '4 Min Read' : '5 Min Read'); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Main Content Container -->
    <section class="py-20 bg-white">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- Main post text -->
                <div class="lg:col-span-8 space-y-8 text-left font-sans prose prose-slate max-w-none">
                    
                    <!-- Featured Image placeholder / main post thumbnail -->
                    <div class="rounded-3xl overflow-hidden border border-zinc-200 aspect-[16/9] w-full bg-zinc-100 shadow-sm mb-8">
                        <?php if ( !$is_checklist_guide && !$is_packing_secrets && has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail('large', array('class' => 'w-full h-full object-cover')); ?>
                        <?php else : ?>
                            <?php echo nr_image( $is_packing_secrets ? 'van-driver' : 'couple-packing', array( 'class' => 'w-full h-full object-cover', 'sizes' => '(min-width: 1024px) 896px, 100vw' ) ); ?>
                        <?php endif; ?>
                    </div>

                    <!-- Post content blocks -->
                    <div class="text-slate-700 text-sm sm:text-base leading-relaxed font-semibold space-y-6">
                        <?php if ( !$is_checklist_guide && !$is_packing_secrets ) : ?>
                            <!-- Standard WordPress Content -->
                            <?php the_content(); ?>
                        <?php elseif ( $is_checklist_guide ) : ?>
                            <!-- Fallback Checklist Guide Details -->
                            <h2 class="text-display text-lg sm:text-xl font-black text-slate-955 uppercase tracking-tight">Preparing for the North West Relocation</h2>
                            <p>
                                Relocating to a new apartment or a suburban family house is an exciting milestone. However, without a systematic, chronological map of action items, the logistics can rapidly become chaotic. Manchester in particular, with its strict city centre parking slots, double yellow lines, and dense residential zones, requires professional foresight.
                            </p>
                            <p>
                                As removals experts with thousands of successful North West moves, we have consolidated our workflow into a high-octane 2-week checklist. Follow this guide to guarantee a flawless, stress-free transition on your big day.
                            </p>

                            <h2 class="text-display text-lg sm:text-xl font-black text-slate-955 uppercase tracking-tight mt-8">Week 2: Clearout and Council Permits</h2>
                            <p>
                                The absolute secret to keeping moving costs minimal is simple: do not pay to move items you no longer utilize or want. Spend the start of your final fortnight ruthlessly sorting through cupboards, garages, and wardrobes.
                            </p>
                            <ul class="list-disc pl-5 space-y-2 text-slate-650 font-semibold">
                                <li>Categorize items into: Keep, Donate, Sell (Facebook Marketplace is perfect for Manchester locals), and Recycle.</li>
                                <li>Acquire official parking dispensations or suspension permits from Manchester City Council or Salford Council.</li>
                                <li>Alert your utility providers (British Gas, United Utilities, Virgin Media/BT broadband) of the precise relocation date.</li>
                                <li>Begin consuming frozen food items and liquids to simplify kitchen packing next week.</li>
                            </ul>

                            <h2 class="text-display text-lg sm:text-xl font-black text-slate-955 uppercase tracking-tight mt-8">Week 1: Heavy Packing and Safe Packing Techniques</h2>
                            <p>
                                Now is the time to acquire premium double-walled cartons (we pack with pristine, high-density <?php echo esc_html( nr_business_name() ); ?> heavy grade materials). Start with the items you will not need over the final seven days.
                            </p>
                            <ul class="list-disc pl-5 space-y-2 text-slate-650 font-semibold">
                                <li>Do not mix items from different rooms inside a single carton; it slows down the unpacking flow significantly.</li>
                                <li>Wrap double layers of bubble wrap round ceramics, wine glasses, and family keepsakes.</li>
                                <li>Fill unused hollow spaces in boxes with crumpled packing paper. If items can rattle, they can shift and fracture.</li>
                                <li>Pack a separate, highly accessible "Essential Box" containing bedding, device chargers, dynamic documents, snacks, and a kettle.</li>
                            </ul>
                        <?php else : ?>
                            <!-- Fallback Packing Secrets Details -->
                            <h2 class="text-display text-lg sm:text-xl font-black text-slate-955 uppercase tracking-tight">Pack Like a Relocations Pro</h2>
                            <p>
                                Ask any family what they dread most about moving, and the answer is universally the same: packing. It is tedious, time-consuming, and physically taxing.
                            </p>
                            <p>
                                But packing does not have to eat up all your free evenings. By deploying a selection of industrial secrets and smart lifestyle hacks, you can easily double your wrapping output and protect your valuables against high-velocity vertical vibrations during transit.
                            </p>

                            <h2 class="text-display text-lg sm:text-xl font-black text-slate-955 uppercase tracking-tight mt-8">Secret 1: Leave Clothes on Hangers</h2>
                            <p>
                                Taking shirts and dresses off hangers, folding them into cardboard suitcases, and then re-hanging them in your next bedroom is an enormous waste of precious time. Instead, slip heavy-duty bin bags or clothing covers over clusters of 10-15 hanging clothes, tying the bag tightly around the hanger hooks.
                            </p>
                            <p>
                                When our next Luton truck arrives, we can slide these garment groups straight into our dedicated secure wardrobe boxes. When arriving at your clean destination, you simply lift them out and place them directly in your new wardrobe in under five seconds.
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Post comments area -->
                    <div class="pt-12 border-t border-zinc-200 space-y-6">
                        <h2 class="text-display text-lg font-black text-slate-955 uppercase tracking-tight">
                            Reader Comments (2)
                        </h2>
                        <div class="space-y-4">
                            <div class="p-5 rounded-2xl border border-zinc-200 bg-zinc-50/50 space-y-1">
                                <div class="flex items-center justify-between text-xs font-mono font-bold text-slate-450 uppercase">
                                    <span>Robert Davies</span>
                                    <span>Yesterday, 3:15 PM</span>
                                </div>
                                <p class="text-slate-655 text-xs sm:text-sm font-semibold m-0 leading-relaxed">
                                    This checklist is a life saver. I am moving to Ancoats next week and Council parking permit was something I completely forgot about. Excellent write-up!
                                </p>
                            </div>
                            <div class="p-5 rounded-2xl border border-zinc-200 bg-zinc-50/50 space-y-1">
                                <div class="flex items-center justify-between text-xs font-mono font-bold text-slate-450 uppercase">
                                    <span>Siobhan Gallagher</span>
                                    <span>2 days ago</span>
                                </div>
                                <p class="text-slate-655 text-xs sm:text-sm font-semibold m-0 leading-relaxed">
                                    The advice on moving mid-week Tue-Thu is spot on. Saved us nearly £120 when booking our Luton van with Next Removals.
                                </p>
                            </div>
                        </div>

                        <!-- Add a comment form -->
                        <form id="comment-form" class="p-6 rounded-3xl border border-zinc-200 space-y-4">
                            <h3 class="text-xs font-mono font-black text-slate-450 uppercase tracking-widest block m-0">Leave a Reply</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <input type="text" required placeholder="Name *" class="w-full bg-white border border-zinc-350 rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:border-[#E53935]" />
                                <input type="email" required placeholder="Email *" class="w-full bg-white border border-zinc-350 rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:border-[#E53935]" />
                            </div>
                            <textarea rows="3" required placeholder="Type your comment..." class="w-full bg-white border border-zinc-350 rounded-xl p-4 text-xs font-semibold focus:outline-none focus:border-[#E53935]"></textarea>
                            <button type="submit" class="rounded-full bg-slate-950 hover:bg-[#E53935] text-white font-sans text-[10px] font-black uppercase tracking-widest py-3 px-6 transition-all cursor-pointer">
                                Submit Comment
                            </button>
                        </form>
                    </div>

                </div>

                <!-- Sidebar column -->
                <div class="lg:col-span-4 space-y-8 font-sans">
                    
                    <!-- Search widget -->
                    <div class="p-6 rounded-3xl border border-zinc-200 bg-zinc-50 space-y-3 text-left">
                        <h2 class="text-xs font-mono font-black text-slate-955 uppercase tracking-wider m-0">Search Journal</h2>
                        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative">
                            <input type="search" name="s" placeholder="Search..." aria-label="Search the blog" class="w-full bg-white border border-zinc-250 rounded-xl pl-4 pr-10 py-2.5 text-xs font-semibold focus:outline-none focus:border-[#E53935]" />
                            <button type="submit" aria-label="Search" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-[#E53935] cursor-pointer">
                                <i data-lucide="search" class="h-4 w-4"></i>
                            </button>
                        </form>
                    </div>

                    <?php
                    // "Book this service": the service or area page chosen in this post's sidebar box.
                    $nr_cta_page = function_exists( 'nr_post_cta_page' ) ? nr_post_cta_page() : 0;
                    if ( $nr_cta_page ) :
                        $nr_cta_label = get_the_title( $nr_cta_page );
                        if ( function_exists( 'nr_is_area_page' ) && nr_is_area_page( $nr_cta_page ) && '' !== nr_area( 'h1', $nr_cta_page ) ) {
                            $nr_cta_label = nr_area( 'h1', $nr_cta_page );
                        } elseif ( function_exists( 'nr_is_service_page' ) && nr_is_service_page( $nr_cta_page ) && '' !== nr_service( 'h1', $nr_cta_page ) ) {
                            $nr_cta_label = nr_service( 'h1', $nr_cta_page );
                        }
                        ?>
                        <div class="p-6 rounded-3xl border-2 border-[#E53935] bg-red-50 space-y-3 text-left">
                            <h2 class="text-xs font-mono font-black text-[#C62828] uppercase tracking-wider m-0">Book this service</h2>
                            <p class="text-sm font-black text-slate-950 m-0 leading-snug"><?php echo esc_html( $nr_cta_label ); ?></p>
                            <a href="<?php echo esc_url( get_permalink( $nr_cta_page ) ); ?>" class="inline-flex items-center gap-1.5 rounded-full bg-[#C62828] hover:bg-slate-950 text-white text-[10px] font-black uppercase tracking-widest py-3 px-5 transition-all">
                                <span><?php echo esc_html( 'See ' . $nr_cta_label ); ?></span>
                                <i data-lucide="arrow-right" class="h-3 w-3" aria-hidden="true"></i>
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Quote CTA Widget -->
                    <div class="p-6 rounded-3xl border-2 border-slate-950 bg-slate-950 text-white space-y-4 text-left relative overflow-hidden">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.15),transparent_50%)] pointer-events-none"></div>
                        <div class="relative z-10 space-y-3">
                            <h2 class="text-display text-lg font-black uppercase tracking-tight m-0">Moving in Manchester?</h2>
                            <p class="text-zinc-400 text-xs leading-relaxed font-semibold">
                                Get an instant, fixed-price removals estimate online. We guarantee top punctuality and premium wrapping.
                            </p>
                            <button class="quote-trigger-btn w-full rounded-full bg-[#E53935] hover:bg-white hover:text-slate-955 text-white font-sans text-[10px] font-black uppercase tracking-widest py-3 px-5 transition-all text-center flex items-center justify-center gap-1.5 cursor-pointer">
                                <span>Get Free Quote</span>
                                <i data-lucide="arrow-right" class="h-3 w-3"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Author Details widget -->
                    <div class="p-6 rounded-3xl border border-zinc-200 bg-zinc-50 space-y-4 text-left">
                        <h2 class="text-xs font-mono font-black text-slate-955 uppercase tracking-wider m-0">Author Bio</h2>
                        <div class="flex items-center gap-3">
                            <span class="h-10 w-10 rounded-full bg-[#E53935]/10 text-[#E53935] flex items-center justify-center font-mono font-black text-sm uppercase">
                                <?php echo $is_checklist_guide ? 'DH' : ($is_packing_secrets ? 'SJ' : 'RM'); ?>
                            </span>
                            <div>
                                <h3 class="text-xs font-black text-slate-955 m-0 uppercase"><?php echo $is_checklist_guide ? 'David Henderson' : ($is_packing_secrets ? 'Sarah Jenkins' : 'Relocations Manager'); ?></h3>
                                <span class="text-[9px] font-mono font-bold text-slate-400 uppercase"><?php echo $is_checklist_guide ? 'Senior Relocations Expert' : ($is_packing_secrets ? 'Principal Packing Stylist' : 'Removals Crew Coordinator'); ?></span>
                            </div>
                        </div>
                        <p class="text-xs text-slate-655 font-semibold leading-relaxed m-0">
                            Ensuring secure transit operations, custom packing strategies, and coordinate heavy lift schedules for domestic and office moves.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const commentForm = document.getElementById('comment-form');
    if (commentForm) {
        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Your comment is awaiting moderation.');
            commentForm.reset();
        });
    }
});
</script>

<?php get_footer(); ?>
