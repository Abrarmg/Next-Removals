<?php
/**
 * The template for displaying archive pages (archive.php)
 * Also serves as the main blog page template.
 */

get_header(); ?>

<main class="flex-1 w-full font-sans">
    <!-- Hero Header -->
    <div class="bg-zinc-50 border-b border-zinc-200 py-16 md:py-24 relative overflow-hidden" id="blog-hero">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.05),transparent_50%)] pointer-events-none"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
            <div class="flex items-center gap-1.5 text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 rounded-full px-3 py-1 w-fit mx-auto">
                <i data-lucide="book-open" class="h-4 w-4 stroke-[2.5]"></i>
                <p>The North West Moving Journal</p>
            </div>
            <h1 class="text-display text-4xl sm:text-5xl lg:text-6xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
                <?php
                if ( is_category() ) {
                    single_cat_title('CATEGORY: ');
                } elseif ( is_tag() ) {
                    single_tag_title('TAG: ');
                } elseif ( is_author() ) {
                    echo 'AUTHOR: ' . get_the_author();
                } else {
                    echo 'REMOVALS BLOG & ARTICLES';
                }
                ?>
            </h1>
            <p class="mt-4 text-slate-655 text-sm sm:text-base font-semibold max-w-3xl leading-relaxed m-0 mx-auto">
                Expert advice, checklists, packing hacks, and Manchester relocation guides curated by our logistics team to make your moving day 100% stress-free.
            </p>

            <!-- Search box -->
            <div class="pt-6 max-w-xl mx-auto">
                <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 stroke-[2.5]"></i>
                    <input
                        type="search"
                        name="s"
                        placeholder="Search articles and guides..."
                        value="<?php echo get_search_query(); ?>"
                        class="w-full bg-white border-2 border-zinc-200 rounded-2xl pl-12 pr-4 py-4 text-xs sm:text-sm font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] focus:ring-4 focus:ring-red-100 placeholder-slate-400 shadow-sm transition-all"
                    />
                </form>
            </div>
        </div>
    </div>

    <!-- Blog categories and cards -->
    <section class="py-20 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            
            <!-- Category navigation links -->
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-1.5 border-b border-zinc-200 pb-6 mb-12" id="blog-category-nav">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ? get_post_type_archive_link( 'post' ) : home_url( '/blog/' ) ); ?>" class="rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 bg-slate-950 border-slate-950 text-white shadow-xs">
                    All Articles
                </a>
                <?php
                $categories = get_categories();
                foreach ( $categories as $cat ) : ?>
                    <?php if ( is_category( $cat->term_id ) ) : // current filter: not a link to itself ?>
                        <span class="rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300" aria-current="page"><?php echo esc_html( $cat->name ); ?> (<?php echo (int) $cat->count; ?>)</span>
                    <?php else : ?>
                        <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300"><?php echo esc_html( $cat->name ); ?> (<?php echo (int) $cat->count; ?>)</a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- Loop -->
            <?php if ( have_posts() ) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left font-sans">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] hover:shadow-lg transition-all duration-250 h-full">
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover pointer-events-none transition-transform duration-500 ease-out group-hover:scale-105')); ?>
                                <?php else : ?>
                                    <!-- Fallback Unsplash image based on post ID -->
                                    <?php echo nr_image( 'couple-packing', array( 'class' => 'w-full h-full object-cover pointer-events-none transition-transform duration-500 ease-out group-hover:scale-105', 'sizes' => 'card' ) ); ?>
                                <?php endif; ?>
                                <span class="absolute top-4 left-4 bg-slate-950 text-white text-[9px] font-mono font-black uppercase tracking-wider px-2.5 py-1 rounded-full">
                                    <?php
                                    $cats = get_the_category();
                                    echo !empty($cats) ? esc_html($cats[0]->name) : 'LOGISTICS';
                                    ?>
                                </span>
                            </div>

                            <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                                <div class="space-y-3">
                                    <div class="flex items-center gap-4 text-[10px] font-mono font-bold text-slate-400 uppercase">
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="calendar" class="h-3 w-3 text-[#E53935]"></i>
                                            <?php echo get_the_date('M d, Y'); ?>
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="clock" class="h-3 w-3 text-[#E53935]"></i>
                                            5 min read
                                        </span>
                                    </div>

                                    <h2 class="text-lg font-black text-slate-955 uppercase tracking-tight leading-snug group-hover:text-[#E53935] transition-colors">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>

                                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold line-clamp-3">
                                        <?php echo wp_strip_all_tags( get_the_excerpt() ); ?>
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                                    <span class="flex items-center gap-2">
                                        <span class="h-6 w-6 rounded-full bg-zinc-200 flex items-center justify-center text-[10px] font-mono font-black text-slate-700">
                                            <?php echo esc_html(substr(get_the_author(), 0, 1)); ?>
                                        </span>
                                        <span class="text-[10px] font-bold text-slate-700 uppercase"><?php the_author(); ?></span>
                                    </span>

                                    <a href="<?php the_permalink(); ?>" class="group/btnLink inline-flex items-center gap-1 text-xs font-black uppercase tracking-widest text-[#E53935] hover:text-[#c62828] transition-colors">
                                        <span>Read post<span class="sr-only">: <?php the_title(); ?></span></span>
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <div class="mt-12 flex justify-center">
                    <?php
                    echo paginate_links( array(
                        'type' => 'list',
                        'prev_text' => '<span class="px-3 py-2 border rounded-full text-xs font-black uppercase tracking-widest">Prev</span>',
                        'next_text' => '<span class="px-3 py-2 border rounded-full text-xs font-black uppercase tracking-widest">Next</span>',
                        'class' => 'flex gap-2'
                    ) );
                    ?>
                </div>

            <?php else : ?>
                <!-- Fallback premium layout in case of zero database posts -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left font-sans" id="fallback-posts-grid">
                    <!-- Static post 1 -->
                    <article class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] hover:shadow-lg transition-all duration-250 h-full">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                            <?php echo nr_image( 'couple-packing', array( 'class' => 'w-full h-full object-cover pointer-events-none transition-transform duration-500 ease-out group-hover:scale-105', 'sizes' => 'card' ) ); ?>
                            <span class="absolute top-4 left-4 bg-slate-950 text-white text-[9px] font-mono font-black uppercase tracking-wider px-2.5 py-1 rounded-full">MOVING GUIDES</span>
                        </div>
                        <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                            <div class="space-y-3">
                                <div class="flex items-center gap-4 text-[10px] font-mono font-bold text-slate-400 uppercase">
                                    <span class="flex items-center gap-1"><i data-lucide="calendar" class="h-3 w-3 text-[#E53935]"></i>May 28, 2026</span>
                                    <span class="flex items-center gap-1"><i data-lucide="clock" class="h-3 w-3 text-[#E53935]"></i>6 min read</span>
                                </div>
                                <h2 class="text-lg font-black text-slate-955 uppercase tracking-tight leading-snug group-hover:text-[#E53935] transition-colors">
                                    The Ultimate Manchester Moving Checklist: 2 Weeks to Moving Day
                                </h2>
                                <p class="text-slate-650 text-xs sm:text-sm leading-relaxed font-semibold">
                                    Relocating to or within Manchester? This week-by-week timeline ensures absolutely zero packing emergencies, parking permit fines, or missed utilities.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                                <span class="flex items-center gap-2">
                                    <span class="h-6 w-6 rounded-full bg-zinc-200 flex items-center justify-center text-[10px] font-mono font-black text-slate-700">D</span>
                                    <span class="text-[10px] font-bold text-slate-700 uppercase">David Henderson</span>
                                </span>
                                <a href="<?php echo esc_url(home_url('/manchester-moving-checklist-guide/')); ?>" class="group/btnLink inline-flex items-center gap-1 text-xs font-black uppercase tracking-widest text-[#E53935]">
                                    <span>Read post<span class="sr-only">: The Ultimate Manchester Moving Checklist: 2 Weeks to Moving Day</span></span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>

                    <!-- Static post 2 -->
                    <article class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] hover:shadow-lg transition-all duration-250 h-full">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                            <?php echo nr_image( 'van-driver', array( 'class' => 'w-full h-full object-cover pointer-events-none transition-transform duration-500 ease-out group-hover:scale-105', 'sizes' => 'card' ) ); ?>
                            <span class="absolute top-4 left-4 bg-slate-950 text-white text-[9px] font-mono font-black uppercase tracking-wider px-2.5 py-1 rounded-full">PACKING HACKS</span>
                        </div>
                        <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                            <div class="space-y-3">
                                <div class="flex items-center gap-4 text-[10px] font-mono font-bold text-slate-400 uppercase">
                                    <span class="flex items-center gap-1"><i data-lucide="calendar" class="h-3 w-3 text-[#E53935]"></i>May 25, 2026</span>
                                    <span class="flex items-center gap-1"><i data-lucide="clock" class="h-3 w-3 text-[#E53935]"></i>4 min read</span>
                                </div>
                                <h2 class="text-lg font-black text-slate-955 uppercase tracking-tight leading-snug group-hover:text-[#E53935] transition-colors">
                                    5 Clever Packing Secrets to Cut Your Relocation Time in Half
                                </h2>
                                <p class="text-slate-655 text-xs sm:text-sm leading-relaxed font-semibold">
                                    Learn how professional packers protect delicate chinaware, wrap bulky wardrobes, and speed up the loading sequence using everyday household assets.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                                <span class="flex items-center gap-2">
                                    <span class="h-6 w-6 rounded-full bg-zinc-200 flex items-center justify-center text-[10px] font-mono font-black text-slate-700">S</span>
                                    <span class="text-[10px] font-bold text-slate-700 uppercase">Sarah Jenkins</span>
                                </span>
                                <a href="<?php echo esc_url(home_url('/clever-packing-secrets-relocation-hacks/')); ?>" class="group/btnLink inline-flex items-center gap-1 text-xs font-black uppercase tracking-widest text-[#E53935]">
                                    <span>Read post<span class="sr-only">: 5 Clever Packing Secrets to Cut Your Relocation Time in Half</span></span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>

                    <!-- Static post 3 -->
                    <article class="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] hover:shadow-lg transition-all duration-250 h-full">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                            <?php echo nr_image( 'couple-unloading-van', array( 'class' => 'w-full h-full object-cover pointer-events-none transition-transform duration-500 ease-out group-hover:scale-105', 'sizes' => 'card' ) ); ?>
                            <span class="absolute top-4 left-4 bg-slate-950 text-white text-[9px] font-mono font-black uppercase tracking-wider px-2.5 py-1 rounded-full">MANCHESTER INSIGHTS</span>
                        </div>
                        <div class="p-6 flex flex-col flex-1 justify-between gap-6">
                            <div class="space-y-3">
                                <div class="flex items-center gap-4 text-[10px] font-mono font-bold text-slate-400 uppercase">
                                    <span class="flex items-center gap-1"><i data-lucide="calendar" class="h-3 w-3 text-[#E53935]"></i>May 22, 2026</span>
                                    <span class="flex items-center gap-1"><i data-lucide="clock" class="h-3 w-3 text-[#E53935]"></i>5 min read</span>
                                </div>
                                <h2 class="text-lg font-black text-slate-955 uppercase tracking-tight leading-snug group-hover:text-[#E53935] transition-colors">
                                    Moving to Manchester: The 2026 Neighborhood Guide
                                </h2>
                                <p class="text-slate-655 text-xs sm:text-sm leading-relaxed font-semibold">
                                    From the trendy streets of Ancoats and the Northern Quarter to the leafier suburbs of Didsbury and Altrincham, find your perfect Manchester postcode.
                                </p>
                            </div>
                            <div class="pt-4 border-t border-zinc-200 flex items-center justify-between">
                                <span class="flex items-center gap-2">
                                    <span class="h-6 w-6 rounded-full bg-zinc-200 flex items-center justify-center text-[10px] font-mono font-black text-slate-700">M</span>
                                    <span class="text-[10px] font-bold text-slate-700 uppercase">Marcus Cole</span>
                                </span>
                                <a href="<?php echo esc_url(home_url('/manchester-neighborhood-moving-guide/')); ?>" class="group/btnLink inline-flex items-center gap-1 text-xs font-black uppercase tracking-widest text-[#E53935]">
                                    <span>Read post<span class="sr-only">: Moving to Manchester: The 2026 Neighborhood Guide</span></span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <!-- Newsletter high conversion panel -->
    <section class="py-20 bg-zinc-50 border-t border-b border-zinc-200">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 text-center space-y-6 font-sans">
            <div class="h-12 w-12 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center mx-auto border border-red-100">
                <i data-lucide="mail" class="h-6 w-6"></i>
            </div>
            <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
                Subscribe to Moving Guides & Tips
            </h2>
            <p class="text-slate-600 text-sm font-semibold max-w-lg mx-auto m-0 leading-relaxed">
                Join over 2,500 monthly readers and receive our exclusive packaging hack checklists and discount coupon promotions directly in your inbox.
            </p>
            
            <form id="newsletter-form" class="max-w-md mx-auto pt-2 flex flex-col sm:flex-row gap-3">
                <input 
                  type="email" 
                  required 
                  placeholder="Enter your email address..."
                  class="flex-1 bg-white border border-zinc-300 rounded-full px-5 py-3.5 text-xs font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] placeholder-slate-400"
                />
                <button type="submit" class="rounded-full bg-slate-950 hover:bg-[#E53935] text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-6 transition-all shrink-0">
                    Subscribe
                </button>
            </form>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const input = newsletterForm.querySelector('input');
            const submitBtn = newsletterForm.querySelector('button');
            if (input && submitBtn) {
                input.disabled = true;
                submitBtn.disabled = true;
                submitBtn.textContent = 'Subscribed!';
                submitBtn.className = 'rounded-full bg-[#E53935] text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-6 transition-all shrink-0';
            }
        });
    }
});
</script>

<?php get_footer(); ?>
