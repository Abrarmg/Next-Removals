<?php
/**
 * Template Name: Thank You
 * Template Post Type: page
 *
 * Shown after a successful quote request (/thank-you/). Never indexed
 * (nr_thank_you_noindex() in inc/quote.php sets noindex for core and Rank Math).
 *
 * Moving checklist: assets/docs/moving-checklist.pdf (replace the file to update it;
 * the link is hidden if the file is missing).
 */

get_header();

$nr_checklist_path = get_template_directory() . '/assets/docs/moving-checklist.pdf';
$nr_checklist_url  = file_exists( $nr_checklist_path ) ? get_template_directory_uri() . '/assets/docs/moving-checklist.pdf' : '';
?>

<main class="flex-1 w-full">
    <section class="py-20 md:py-28 bg-zinc-50">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 text-center font-sans space-y-6">
            <div class="mx-auto h-16 w-16 rounded-full bg-red-50 border border-red-100 flex items-center justify-center text-[#E53935]">
                <i data-lucide="check" class="h-8 w-8" aria-hidden="true"></i>
            </div>

            <h1 class="text-display text-3xl sm:text-4xl font-black text-slate-950 uppercase tracking-tight m-0">Thanks, your quote request is in</h1>

            <p class="text-base sm:text-lg text-slate-950 font-black m-0">
                We'll call you within 15 minutes (7am–9pm).
            </p>
            <p class="text-sm text-slate-600 font-semibold leading-relaxed m-0">
                If you asked us to reply by WhatsApp or email, we'll use that instead. Outside those hours, we'll be in touch first thing the next morning.
                Can't wait? Call or message us now.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 justify-center pt-2">
                <a href="<?php echo esc_url( nr_tel_url() ); ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#E53935] hover:bg-slate-950 text-white text-xs font-black uppercase tracking-widest py-4 px-8 transition-all shadow-md">
                    <i data-lucide="phone" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Call <?php echo esc_html( nr_setting( 'phone_display' ) ); ?></span>
                </a>
                <a href="<?php echo esc_url( nr_whatsapp_url( 'Hi, I have just sent a quote request on your website.' ) ); ?>" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#25D366] hover:bg-slate-950 text-white text-xs font-black uppercase tracking-widest py-4 px-8 transition-all shadow-md">
                    <i data-lucide="message-circle" class="h-4 w-4" aria-hidden="true"></i>
                    <span>WhatsApp us</span>
                </a>
            </div>

            <?php if ( $nr_checklist_url ) : ?>
                <div class="mt-8 rounded-3xl border border-zinc-200 bg-white p-6 text-left flex flex-col sm:flex-row sm:items-center gap-4 shadow-sm">
                    <div class="h-12 w-12 shrink-0 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center text-[#E53935]">
                        <i data-lucide="file-text" class="h-6 w-6" aria-hidden="true"></i>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-sm font-black text-slate-950 uppercase tracking-wide m-0">While you wait: your moving checklist</h2>
                        <p class="text-xs text-slate-600 font-semibold leading-relaxed m-0 mt-1">What to do 8 weeks out, the week before and on moving day.</p>
                    </div>
                    <a href="<?php echo esc_url( $nr_checklist_url ); ?>" target="_blank" rel="noopener" class="nr-checklist-link shrink-0 inline-flex items-center justify-center gap-2 rounded-full border-2 border-slate-950 text-slate-950 hover:bg-slate-950 hover:text-white text-xs font-black uppercase tracking-widest py-3 px-6 transition-all">
                        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                        <span>Download PDF checklist</span>
                    </a>
                </div>
            <?php endif; ?>

            <p class="text-xs text-slate-500 font-semibold pt-4">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="underline hover:text-[#E53935]">Back to the <?php echo esc_html( nr_business_name() ); ?> homepage</a>
            </p>
        </div>
    </section>
</main>

<?php get_footer(); ?>
