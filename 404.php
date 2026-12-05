<?php
/**
 * The template for displaying 404 pages (Not Found)
 */

get_header(); ?>

<main class="flex-1 w-full font-sans flex items-center justify-center min-h-[70vh] bg-white relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.04),transparent_50%)] pointer-events-none"></div>
    
    <div class="mx-auto max-w-xl px-4 text-center space-y-6 relative z-10 font-sans">
        <div class="h-20 w-20 rounded-3xl bg-red-50 text-[#E53935] flex items-center justify-center mx-auto border border-red-100">
            <i data-lucide="help-circle" class="h-10 w-10"></i>
        </div>
        
        <div class="space-y-2">
            <h1 class="text-display text-6xl sm:text-7xl font-black text-slate-950 uppercase tracking-tight m-0 leading-none">
                404
            </h1>
            <h2 class="text-xl font-black text-slate-955 uppercase tracking-wide m-0">
                Page Not Found
            </h2>
            <p class="text-slate-500 text-sm font-semibold leading-relaxed max-w-sm mx-auto">
                Sorry, the page you are looking for does not exist or has been relocated to another address in the <?php echo esc_html( nr_business_name() ); ?> network.
            </p>
        </div>
        
        <div class="flex flex-col sm:flex-row justify-center gap-3 pt-4">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="rounded-full bg-slate-950 hover:bg-[#E53935] text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 transition-all">
                Return Home
            </a>
            <a href="<?php echo esc_url(home_url('/services/')); ?>" class="rounded-full bg-white border border-zinc-300 hover:bg-zinc-50 text-slate-800 font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 transition-all">
                Browse Services
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>
