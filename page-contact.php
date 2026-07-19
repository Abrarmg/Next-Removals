<?php
/**
 * Template Name: Contact Page
 * The template for displaying the Contact page (page-contact.php)
 */

get_header(); ?>

<main class="flex-1 w-full font-sans">
    <!-- Hero Header -->
    <div class="bg-zinc-50 border-b border-zinc-200 py-16 md:py-24 relative overflow-hidden" id="contact-hero">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.05),transparent_50%)] pointer-events-none"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
            <div class="flex items-center gap-1.5 text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 rounded-full px-3 py-1 w-fit mx-auto">
                <i data-lucide="phone" class="h-4 w-4 stroke-[2.5]"></i>
                <span>Get In Touch With Next Removals</span>
            </div>
            <h1 class="text-display text-4xl sm:text-5xl lg:text-6xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
                CONTACT OUR MANCHESTER OFFICE
            </h1>
            <p class="mt-4 text-slate-650 text-sm sm:text-base font-semibold max-w-3xl leading-relaxed m-0 mx-auto font-sans">
                Have a bespoke removals requirement, an office relocation enquiry, or need to discuss an upcoming move? Our team is available 7 days a week to support you.
            </p>
        </div>
    </div>

    <!-- Main Contact Area -->
    <section class="py-20 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Contact info panel -->
                <div class="lg:col-span-5 space-y-8 text-left font-sans">
                    <div class="space-y-4">
                        <h2 class="text-display text-2xl font-black text-slate-955 uppercase tracking-tight m-0">
                            Immediate Support Channels
                        </h2>
                        <p class="text-slate-600 text-sm font-semibold leading-relaxed m-0">
                            Reach out to our logistics coordinators directly. We respond to emails within 2 hours during normal business operating hours.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <!-- Phone card -->
                        <div class="flex items-start gap-4 p-5 rounded-2xl border border-zinc-200 bg-zinc-50/50">
                            <div class="h-10 w-10 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center border border-red-100 shrink-0">
                                <i data-lucide="phone" class="h-5 w-5"></i>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[9px] font-mono font-black text-slate-400 uppercase tracking-wider block">Call Main Dispatch</span>
                                <a href="tel:+447345889207" class="text-lg font-black text-slate-955 hover:text-[#E53935] transition-colors">
                                    07345 889207
                                </a>
                                <p class="text-xs text-slate-500 font-semibold m-0">Available 7 days a week: 8am – 8pm</p>
                            </div>
                        </div>

                        <!-- Email card -->
                        <div class="flex items-start gap-4 p-5 rounded-2xl border border-zinc-200 bg-zinc-50/50">
                            <div class="h-10 w-10 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center border border-red-100 shrink-0">
                                <i data-lucide="mail" class="h-5 w-5"></i>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[9px] font-mono font-black text-slate-400 uppercase tracking-wider block">Email Support Desk</span>
                                <a href="mailto:info@nextremovals.com" class="text-base font-black text-slate-955 hover:text-[#E53935] transition-colors break-all">
                                    info@nextremovals.com
                                </a>
                                <p class="text-xs text-slate-500 font-semibold m-0">General bookings, invoicing and insurance enquiries.</p>
                            </div>
                        </div>

                        <!-- WhatsApp card -->
                        <div class="flex items-start gap-4 p-5 rounded-2xl border border-[#25D366]/30 bg-red-50/20">
                            <div class="h-10 w-10 rounded-xl bg-red-50 text-[#25D366] flex items-center justify-center border border-[#25D366]/20 shrink-0">
                                <i data-lucide="message-square" class="h-5 w-5"></i>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[9px] font-mono font-black text-[#25D366] uppercase tracking-wider block">WhatsApp Direct Chat</span>
                                <a href="https://wa.me/447345889207" target="_blank" rel="noopener" class="text-base font-black text-slate-955 hover:text-[#25D366] transition-colors flex items-center gap-1">
                                    Send Live Message <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                                <p class="text-xs text-slate-500 font-semibold m-0">Send us photos of your bulky furniture or items for rapid pricing.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Coverage Areas summary -->
                    <div class="p-6 rounded-3xl border border-zinc-200 bg-zinc-50 space-y-4">
                        <h3 class="text-sm font-black text-slate-955 uppercase m-0 flex items-center gap-2">
                            <i data-lucide="map-pin" class="h-4.5 w-4.5 text-[#E53935]"></i>
                            Coverage Zone
                        </h3>
                        <p class="text-xs text-slate-655 font-semibold leading-relaxed m-0">
                            Our central depot is located strategically in Manchester, enabling rapid transit to Altrincham, Salford, Stockport, Bolton, Oldham, Bury, and all surrounding areas.
                        </p>
                        <a href="<?php echo esc_url(home_url('/service-areas/')); ?>" class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider text-[#E53935] hover:text-[#c62828] transition-colors">
                            View Greater Manchester Coverage Network <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                <!-- Contact form block -->
                <div class="lg:col-span-7 font-sans">
                    <div class="bg-zinc-50 border border-zinc-200 rounded-[32px] p-6 sm:p-10 text-left space-y-6">
                        <div class="space-y-2">
                            <h3 class="text-xl font-black text-slate-955 uppercase m-0">
                                Send a Secure Message
                            </h3>
                            <p class="text-xs text-slate-500 font-semibold leading-relaxed m-0">
                                Fill out our quick form below to request custom services or request a call back.
                            </p>
                        </div>

                        <!-- We use our global Lead submission format or simulated AJAX handling in main.js -->
                        <form id="contact-page-form" class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <label class="text-[10px] font-mono font-black text-slate-500 uppercase tracking-wider block">Your Name *</label>
                                    <input type="text" name="name" required class="w-full bg-white border border-zinc-200 rounded-xl px-4 py-3 text-xs font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] placeholder-slate-400" placeholder="e.g. John Doe">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[10px] font-mono font-black text-slate-500 uppercase tracking-wider block">Phone Number *</label>
                                    <input type="tel" name="phone" required class="w-full bg-white border border-zinc-200 rounded-xl px-4 py-3 text-xs font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] placeholder-slate-400" placeholder="e.g. 07123 456789">
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label class="text-[10px] font-mono font-black text-slate-500 uppercase tracking-wider block">Email Address *</label>
                                <input type="email" name="email" required class="w-full bg-white border border-zinc-200 rounded-xl px-4 py-3 text-xs font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] placeholder-slate-400" placeholder="e.g. john@example.com">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <label class="text-[10px] font-mono font-black text-slate-500 uppercase tracking-wider block">Moving From (Postcode/Area)</label>
                                    <input type="text" name="fromPostcode" class="w-full bg-white border border-zinc-200 rounded-xl px-4 py-3 text-xs font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] placeholder-slate-400" placeholder="e.g. M1">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[10px] font-mono font-black text-slate-500 uppercase tracking-wider block">Moving To (Postcode/Area)</label>
                                    <input type="text" name="toPostcode" class="w-full bg-white border border-zinc-200 rounded-xl px-4 py-3 text-xs font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] placeholder-slate-400" placeholder="e.g. M20">
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label class="text-[10px] font-mono font-black text-slate-500 uppercase tracking-wider block">How can we help? *</label>
                                <textarea name="notes" rows="4" required class="w-full bg-white border border-zinc-200 rounded-xl p-4 text-xs font-semibold text-slate-955 focus:outline-none focus:border-[#E53935] placeholder-slate-400" placeholder="Please describe your moving details, furniture items, or requested date..."></textarea>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="w-full rounded-full bg-slate-950 hover:bg-[#E53935] text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-xs flex items-center justify-center gap-2 cursor-pointer">
                                    <span>Send Message</span>
                                    <i data-lucide="arrow-right" class="h-4.5 w-4.5"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map representation Section -->
    <section class="h-96 w-full relative bg-zinc-100 overflow-hidden border-t border-zinc-200">
        <!-- Visual map overlay / design feel instead of empty space -->
        <div class="absolute inset-0 bg-slate-900 flex flex-col items-center justify-center text-center p-6">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:24px_24px] pointer-events-none"></div>
            <div class="absolute h-64 w-64 rounded-full bg-[#E53935]/15 blur-3xl pointer-events-none animate-pulse"></div>
            
            <div class="relative z-10 space-y-4 max-w-lg">
                <div class="h-12 w-12 rounded-full bg-white/10 text-[#E53935] border border-white/20 flex items-center justify-center mx-auto">
                    <i data-lucide="map" class="h-6 w-6"></i>
                </div>
                <h3 class="text-xl font-bold text-white uppercase tracking-tight m-0">GREATER MANCHESTER DESPATCH CENTRE</h3>
                <p class="text-xs text-zinc-400 leading-relaxed font-semibold">
                    We coordinate vehicle routes live across Manchester City Centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan and Tameside.
                </p>
                <div class="flex items-center justify-center gap-2 text-[10px] font-mono font-bold text-[#E53935] uppercase tracking-widest">
                    <span class="h-2 w-2 rounded-full bg-red-500 animate-ping"></span>
                    <span>12 vehicles active in network</span>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contact-page-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span>Sending Message...</span>';
            }

            // Extract values
            const nameVal = contactForm.querySelector('[name="name"]').value;
            const phoneVal = contactForm.querySelector('[name="phone"]').value;
            const emailVal = contactForm.querySelector('[name="email"]').value;
            const fromPostVal = contactForm.querySelector('[name="fromPostcode"]').value;
            const toPostVal = contactForm.querySelector('[name="toPostcode"]').value;
            const notesVal = contactForm.querySelector('[name="notes"]').value;

            // Send real AJAX post if settings exist
            if (typeof nextRemovalsSettings !== 'undefined' && nextRemovalsSettings.ajaxUrl) {
                const ajaxForm = new FormData();
                ajaxForm.append('action', 'next_removals_submit_quote');
                ajaxForm.append('name', nameVal);
                ajaxForm.append('phone', phoneVal);
                ajaxForm.append('email', emailVal);
                ajaxForm.append('fromPostcode', fromPostVal);
                ajaxForm.append('toPostcode', toPostVal);
                ajaxForm.append('homeSize', 'Contact Form Query');
                ajaxForm.append('moveDate', new Date().toISOString().split('T')[0]);
                ajaxForm.append('notes', notesVal);

                fetch(nextRemovalsSettings.ajaxUrl, {
                    method: 'POST',
                    body: ajaxForm
                })
                .then(r => r.json())
                .then(res => {
                    console.log('Contact form logged:', res);
                })
                .catch(err => {
                    console.error('Contact form AJAX failed:', err);
                });
            }

            setTimeout(function() {
                // Open global Success Modal (handled by main.js if included)
                const successModal = document.getElementById('quote-success-modal');
                if (successModal) {
                    // Pre-fill dummy success ref
                    const successRef = document.getElementById('success-ref');
                    if (successRef) successRef.textContent = 'MSG-' + Math.random().toString(36).substring(2, 6).toUpperCase();
                    
                    const successSize = document.getElementById('success-size');
                    if (successSize) successSize.textContent = 'Custom Query';
                    
                    const successDate = document.getElementById('success-date');
                    if (successDate) successDate.textContent = 'Immediate Call Back';

                    successModal.classList.remove('hidden');
                    successModal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                } else {
                    alert('Thank you! Your message has been received.');
                }
                
                contactForm.reset();
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>Send Message</span> <i data-lucide="arrow-right" class="h-4.5 w-4.5"></i>';
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            }, 800);
        });
    }
});
</script>

<?php get_footer(); ?>
