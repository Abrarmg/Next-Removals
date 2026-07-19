document.addEventListener('DOMContentLoaded', function() {
    // 1. Initialize Lucide Icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // 2. Load & Sync Quotes/Estimates
    function getQuotes() {
        try {
            return JSON.parse(localStorage.getItem('next_removals_quotes') || '[]');
        } catch (e) {
            console.error('Error reading quotes from localStorage', e);
            return [];
        }
    }

    function saveQuotes(quotes) {
        try {
            localStorage.setItem('next_removals_quotes', JSON.stringify(quotes));
            syncEstimatesBadge();
            renderEstimatesDrawer();
        } catch (e) {
            console.error('Error saving quotes to localStorage', e);
        }
    }

    // Update estimates badge indicator
    function syncEstimatesBadge() {
        const quotes = getQuotes();
        const count = quotes.length;

        const countElements = document.querySelectorAll('.quotes-count-val');
        const badgeBtn = document.getElementById('estimates-btn');
        const mobBadgeBtn = document.getElementById('mobile-estimates-btn');
        const mobTrigger = document.getElementById('mobile-saved-estimates-trigger');

        // Update count texts
        countElements.forEach(el => {
            el.textContent = count;
        });

        // Toggle badge buttons visibility
        if (count > 0) {
            if (badgeBtn) badgeBtn.classList.remove('hidden');
            if (mobBadgeBtn) mobBadgeBtn.classList.remove('hidden');
            if (mobTrigger) mobTrigger.classList.remove('hidden');
        } else {
            if (badgeBtn) badgeBtn.classList.add('hidden');
            if (mobBadgeBtn) mobBadgeBtn.classList.add('hidden');
            if (mobTrigger) mobTrigger.classList.add('hidden');
        }
    }

    // Render list inside estimates drawer panel
    function renderEstimatesDrawer() {
        const container = document.getElementById('quotes-list-container');
        if (!container) return;

        const quotes = getQuotes();

        if (quotes.length === 0) {
            container.innerHTML = `
                <div class="flex h-96 flex-col items-center justify-center text-center">
                    <div class="rounded-full bg-slate-50 p-4 text-slate-400">
                        <i data-lucide="clipboard-check" class="h-10 w-10"></i>
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-slate-900">No active quotes yet</h3>
                    <p class="mt-2 text-xs text-slate-500 max-w-xs">
                        Fill out the Instant Quote form in our hero section to calculate real-time estimated ranges and save them here.
                    </p>
                    <button class="quote-trigger-btn mt-6 rounded-full bg-[#E53935] hover:bg-[#c62828] px-5 py-2.5 text-xs font-black text-white transition-all uppercase tracking-widest cursor-pointer">
                        Calculate New Quote Now
                    </button>
                </div>
            `;
            // Re-bind trigger buttons just in case
            bindQuoteModalTriggers();
            if (typeof lucide !== 'undefined') lucide.createIcons();
            return;
        }

        let html = '';
        quotes.forEach(quote => {
            const dateStr = new Date(quote.moveDate).toLocaleDateString('en-GB');
            const createdStr = new Date(quote.createdAt).toLocaleDateString();
            html += `
                <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center justify-between border-b border-zinc-100 pb-2.5 mb-2.5">
                        <div>
                            <span class="font-mono text-[10px] font-bold text-[#E53935] px-2.5 py-1 rounded-full bg-red-50 uppercase border border-red-100/40">
                                Ref: ${quote.id}
                            </span>
                            <p class="mt-2 font-mono text-[9px] text-slate-400 flex items-center gap-1">
                                <i data-lucide="clock" class="h-3 w-3 inline-block"></i>
                                ${createdStr}
                            </p>
                        </div>
                        <button class="delete-quote-btn rounded-full p-2 text-slate-400 hover:bg-red-50 hover:text-[#c62828] transition-colors cursor-pointer" data-id="${quote.id}" title="Remove Quote">
                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-x-2 gap-y-1.5 text-xs text-slate-650 font-semibold">
                        <div>
                            <span class="text-[9px] text-slate-400 block uppercase font-black tracking-wider">Moving From</span>
                            <span class="font-bold text-slate-800">${quote.fromPostcode}</span>
                        </div>
                        <div>
                            <span class="text-[9px] text-slate-400 block uppercase font-black tracking-wider">Moving To</span>
                            <span class="font-bold text-slate-800">${quote.toPostcode}</span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-[9px] text-slate-400 block uppercase font-black tracking-wider">Size & Moving Date</span>
                            <span class="font-bold text-slate-800">
                                ${quote.homeSize} • ${dateStr}
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-zinc-155 flex items-center justify-between">
                        <div>
                            <span class="text-[9px] text-slate-400 block uppercase font-black tracking-wider">Estimate Price Range</span>
                            <span class="text-base font-black text-slate-950">
                                £${quote.estimatedPriceMin} - £${quote.estimatedPriceMax}
                            </span>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-[9px] font-black text-amber-800 ring-1 ring-inset ring-amber-600/10 uppercase tracking-wide">
                            Call to Lock In
                        </span>
                    </div>

                    <div class="mt-3 flex gap-2">
                        <a href="tel:+447345889207" class="flex-1 rounded-full bg-[#E53935] hover:bg-[#c62828] py-2 px-4 text-center text-xs font-black text-white transition-all flex items-center justify-center gap-1 uppercase tracking-wider">
                            <i data-lucide="phone" class="h-3.5 w-3.5 fill-white text-white"></i>
                            <span>Lock In Online</span>
                        </a>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;

        // Bind delete events
        container.querySelectorAll('.delete-quote-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const id = this.getAttribute('data-id');
                const updatedQuotes = getQuotes().filter(q => q.id !== id);
                saveQuotes(updatedQuotes);
            });
        });

        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    // 3. Drawer Visibility Management
    const quotesPanel = document.getElementById('quotes-panel');
    const backdrop = document.getElementById('quotes-panel-backdrop');
    const closeDrawerBtn = document.getElementById('close-quotes-panel');
    const openDrawerBtns = ['estimates-btn', 'mobile-estimates-btn', 'mobile-saved-estimates-trigger'];

    function toggleQuotesPanel(show) {
        if (!quotesPanel) return;
        if (show) {
            quotesPanel.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            renderEstimatesDrawer();
        } else {
            quotesPanel.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    openDrawerBtns.forEach(id => {
        const btn = document.getElementById(id);
        if (btn) {
            btn.addEventListener('click', () => toggleQuotesPanel(true));
        }
    });

    if (backdrop) backdrop.addEventListener('click', () => toggleQuotesPanel(false));
    if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', () => toggleQuotesPanel(false));


    // 4. Mobile Menu Navigation Panel Toggle
    const mobToggle = document.getElementById('mobile-menu-toggle');
    const mobMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const closeIcon = document.getElementById('close-icon');

    if (mobToggle && mobMenu) {
        mobToggle.addEventListener('click', function() {
            const isHidden = mobMenu.classList.contains('hidden');
            if (isHidden) {
                mobMenu.classList.remove('hidden');
                if (menuIcon) menuIcon.classList.add('hidden');
                if (closeIcon) closeIcon.classList.remove('hidden');
            } else {
                mobMenu.classList.add('hidden');
                if (menuIcon) menuIcon.classList.remove('hidden');
                if (closeIcon) closeIcon.classList.add('hidden');
            }
        });
    }


    // 5. Global Lead Popup Modal Trigger & Controls
    const leadPopup = document.getElementById('lead-popup-modal');
    const closePopupBtn = document.getElementById('close-lead-popup');
    const popupBackdrop = document.getElementById('lead-popup-backdrop');

    function toggleLeadPopup(show) {
        if (!leadPopup) return;
        if (show) {
            leadPopup.classList.remove('hidden');
            leadPopup.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        } else {
            leadPopup.classList.add('hidden');
            leadPopup.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
            // Clear errors and inputs
            const form = document.getElementById('global-quote-form');
            if (form) {
                form.reset();
                form.querySelectorAll('p[id^="error-"]').forEach(errEl => {
                    errEl.classList.add('hidden');
                    errEl.textContent = '';
                });
            }
        }
    }

    function bindQuoteModalTriggers() {
        document.querySelectorAll('.quote-trigger-btn').forEach(btn => {
            btn.removeEventListener('click', openQuotePopup);
            btn.addEventListener('click', openQuotePopup);
        });
    }

    function openQuotePopup(e) {
        e.preventDefault();
        toggleLeadPopup(true);
    }

    if (closePopupBtn) closePopupBtn.addEventListener('click', () => toggleLeadPopup(false));
    if (popupBackdrop) popupBackdrop.addEventListener('click', () => toggleLeadPopup(false));


    // 6. Success Modal Controls
    const successModal = document.getElementById('quote-success-modal');
    const closeSuccessBtn = document.getElementById('close-success-modal');
    const successBackdrop = document.getElementById('quote-success-backdrop');
    const successCloseBottom = document.getElementById('success-close-bottom');

    function toggleSuccessModal(show) {
        if (!successModal) return;
        if (show) {
            successModal.classList.remove('hidden');
            successModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        } else {
            successModal.classList.add('hidden');
            successModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }
    }

    if (closeSuccessBtn) closeSuccessBtn.addEventListener('click', () => toggleSuccessModal(false));
    if (successBackdrop) successBackdrop.addEventListener('click', () => toggleSuccessModal(false));
    if (successCloseBottom) successCloseBottom.addEventListener('click', () => toggleSuccessModal(false));


    // 7. Form Validation & Submission Handler
    function validateForm(formData, errorElements) {
        let isValid = true;
        
        // Reset errors
        Object.keys(errorElements).forEach(key => {
            if (errorElements[key]) {
                errorElements[key].classList.add('hidden');
                errorElements[key].textContent = '';
            }
        });

        // Name Validation
        if (!formData.name || !formData.name.trim()) {
            if (errorElements.name) {
                errorElements.name.textContent = 'Please enter your name';
                errorElements.name.classList.remove('hidden');
            }
            isValid = false;
        }

        // Phone Validation
        const cleanPhone = (formData.phone || '').replace(/[^0-9]/g, '');
        if (!formData.phone || !formData.phone.trim()) {
            if (errorElements.phone) {
                errorElements.phone.textContent = 'Please enter your phone number';
                errorElements.phone.classList.remove('hidden');
            }
            isValid = false;
        } else if (cleanPhone.length < 9) {
            if (errorElements.phone) {
                errorElements.phone.textContent = 'Please enter a valid UK phone number';
                errorElements.phone.classList.remove('hidden');
            }
            isValid = false;
        }

        // Email Validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!formData.email || !formData.email.trim()) {
            if (errorElements.email) {
                errorElements.email.textContent = 'Please enter your email address';
                errorElements.email.classList.remove('hidden');
            }
            isValid = false;
        } else if (!emailRegex.test(formData.email.trim())) {
            if (errorElements.email) {
                errorElements.email.textContent = 'Please enter a valid email address';
                errorElements.email.classList.remove('hidden');
            }
            isValid = false;
        }

        // From Postcode Validation
        if (!formData.fromPostcode || !formData.fromPostcode.trim()) {
            if (errorElements.fromPostcode) {
                errorElements.fromPostcode.textContent = 'Required';
                errorElements.fromPostcode.classList.remove('hidden');
            }
            isValid = false;
        } else if (formData.fromPostcode.trim().length < 2) {
            if (errorElements.fromPostcode) {
                errorElements.fromPostcode.textContent = 'Invalid';
                errorElements.fromPostcode.classList.remove('hidden');
            }
            isValid = false;
        }

        // To Postcode Validation
        if (!formData.toPostcode || !formData.toPostcode.trim()) {
            if (errorElements.toPostcode) {
                errorElements.toPostcode.textContent = 'Required';
                errorElements.toPostcode.classList.remove('hidden');
            }
            isValid = false;
        } else if (formData.toPostcode.trim().length < 2) {
            if (errorElements.toPostcode) {
                errorElements.toPostcode.textContent = 'Invalid';
                errorElements.toPostcode.classList.remove('hidden');
            }
            isValid = false;
        }

        return isValid;
    }

    function handleQuoteFormSubmission(form, formType) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Extract values
            const nameVal = form.querySelector('[name="name"]').value;
            const phoneVal = form.querySelector('[name="phone"]').value;
            const emailVal = form.querySelector('[name="email"]').value;
            const fromPostVal = form.querySelector('[name="fromPostcode"]').value;
            const toPostVal = form.querySelector('[name="toPostcode"]').value;
            const sizeVal = form.querySelector('[name="homeSize"]')?.value || 'Standard Relocation';
            const dateVal = form.querySelector('[name="moveDate"]')?.value || new Date().toISOString().split('T')[0];
            const notesVal = form.querySelector('[name="notes"]')?.value || '';

            const data = {
                name: nameVal,
                phone: phoneVal,
                email: emailVal,
                fromPostcode: fromPostVal,
                toPostcode: toPostVal,
                homeSize: sizeVal,
                moveDate: dateVal,
                notes: notesVal
            };

            // Setup error elements
            const errorElements = {
                name: form.querySelector('#error-name') || form.querySelector('.error-name-hero'),
                phone: form.querySelector('#error-phone') || form.querySelector('.error-phone-hero'),
                email: form.querySelector('#error-email') || form.querySelector('.error-email-hero'),
                fromPostcode: form.querySelector('#error-fromPostcode') || form.querySelector('.error-from-hero'),
                toPostcode: form.querySelector('#error-toPostcode') || form.querySelector('.error-to-hero')
            };

            if (!validateForm(data, errorElements)) return;

            // Submit loading visual toggle
            const normalStateText = form.querySelector('.normal-state') || form.querySelector('button[type="submit"] span');
            const loadingStateText = form.querySelector('.loading-state');
            const submitBtn = form.querySelector('button[type="submit"]');

            if (normalStateText) normalStateText.classList.add('hidden');
            if (loadingStateText) loadingStateText.classList.remove('hidden');
            if (submitBtn) submitBtn.disabled = true;

            // Simulate industrial response calculation latency
            setTimeout(() => {
                const baseMin = 180;
                const baseMax = 295;
                const randomSuffix = Math.random().toString(36).substring(2, 6).toUpperCase();
                const quoteId = `NXT-MCR-${randomSuffix}`;

                const newQuote = {
                    id: quoteId,
                    name: data.name,
                    phone: data.phone,
                    email: data.email,
                    fromPostcode: data.fromPostcode.toUpperCase(),
                    toPostcode: data.toPostcode.toUpperCase(),
                    homeSize: data.homeSize,
                    moveDate: data.moveDate,
                    packingService: false,
                    estimatedPriceMin: baseMin,
                    estimatedPriceMax: baseMax,
                    status: 'pending',
                    createdAt: new Date().toISOString()
                };

                // Send real AJAX post if settings exist
                if (typeof nextRemovalsSettings !== 'undefined' && nextRemovalsSettings.ajaxUrl) {
                    const ajaxForm = new FormData();
                    ajaxForm.append('action', 'next_removals_submit_quote');
                    ajaxForm.append('name', data.name);
                    ajaxForm.append('phone', data.phone);
                    ajaxForm.append('email', data.email);
                    ajaxForm.append('fromPostcode', data.fromPostcode);
                    ajaxForm.append('toPostcode', data.toPostcode);
                    ajaxForm.append('homeSize', data.homeSize);
                    ajaxForm.append('moveDate', data.moveDate);
                    ajaxForm.append('notes', data.notes);

                    fetch(nextRemovalsSettings.ajaxUrl, {
                        method: 'POST',
                        body: ajaxForm
                    })
                    .then(r => r.json())
                    .then(response => {
                        console.log('Quote logged via AJAX:', response);
                    })
                    .catch(err => {
                        console.error('AJAX logging failed:', err);
                    });
                }

                // Add to localStorage
                const storedQuotes = getQuotes();
                storedQuotes.unshift(newQuote);
                saveQuotes(storedQuotes);

                // Update Success Modal Data & Open
                const successRef = document.getElementById('success-ref');
                const successSize = document.getElementById('success-size');
                const successDate = document.getElementById('success-date');
                const successFrom = document.getElementById('success-from');
                const successTo = document.getElementById('success-to');
                const successPhone = document.getElementById('success-phone');
                const successPriceMin = document.getElementById('success-price-min');
                const successPriceMax = document.getElementById('success-price-max');
                const successWhatsAppLink = document.getElementById('success-whatsapp-link');

                if (successRef) successRef.textContent = newQuote.id;
                if (successSize) successSize.textContent = newQuote.homeSize;
                if (successDate) {
                    successDate.textContent = new Date(newQuote.moveDate).toLocaleDateString('en-GB', { 
                        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' 
                    });
                }
                if (successFrom) successFrom.textContent = newQuote.fromPostcode;
                if (successTo) successTo.textContent = newQuote.toPostcode;
                if (successPhone) successPhone.textContent = newQuote.phone;
                if (successPriceMin) successPriceMin.textContent = newQuote.estimatedPriceMin;
                if (successPriceMax) successPriceMax.textContent = newQuote.estimatedPriceMax;

                // WhatsApp Confirmation link
                if (successWhatsAppLink) {
                    const encodedWhatsAppText = encodeURIComponent(
                        `Hello Next Removals! I have submitted a free moving quote request. Reference: ${newQuote.id}. Move details: ${newQuote.homeSize}, moving from ${newQuote.fromPostcode} to ${newQuote.toPostcode} on ${new Date(newQuote.moveDate).toLocaleDateString('en-GB')}. Could I confirm the booking please?`
                    );
                    successWhatsAppLink.href = `https://wa.me/447345889207?text=${encodedWhatsAppText}`;
                }

                // Reset forms
                form.reset();

                // Close Popup Modal if open
                toggleLeadPopup(false);

                // Toggle loading visuals back
                if (normalStateText) normalStateText.classList.remove('hidden');
                if (loadingStateText) loadingStateText.classList.add('hidden');
                if (submitBtn) submitBtn.disabled = false;

                // Open Success Modal
                toggleSuccessModal(true);

            }, 950);
        });
    }

    const globalForm = document.getElementById('global-quote-form');
    if (globalForm) handleQuoteFormSubmission(globalForm, 'popup');

    const heroForm = document.getElementById('hero-quote-form');
    if (heroForm) handleQuoteFormSubmission(heroForm, 'hero');


    // 8. FAQ Accordion Click Handlers
    const accordionTriggers = document.querySelectorAll('.accordion-trigger, #salford-faq-section button, .faq-accordion-btn');
    accordionTriggers.forEach(trigger => {
        trigger.addEventListener('click', function() {
            // General accordion logic
            const container = this.closest('.border-2') || this.closest('.border') || this.closest('.faq-accordion');
            if (!container) return;

            const content = container.querySelector('.accordion-content, .faq-accordion-content, div[class*="transition-all"]');
            const chevron = container.querySelector('svg[class*="chevron-down"], svg[class*="rotate-"], i[data-lucide="chevron-down"]');
            
            if (!content) return;

            // Handle toggle using hidden class
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                if (chevron) {
                    chevron.classList.add('rotate-180', 'text-[#E53935]');
                }
            } else if (content.classList.contains('max-h-0') || content.classList.contains('open')) {
                const isOpen = content.classList.contains('open') || !content.classList.contains('max-h-0');
                if (isOpen) {
                    content.style.maxHeight = '0px';
                    content.classList.add('max-h-0', 'opacity-0');
                    content.classList.remove('open');
                    if (chevron) {
                        chevron.classList.remove('rotate-180', 'text-[#E53935]');
                    }
                } else {
                    content.classList.remove('max-h-0', 'opacity-0');
                    content.classList.add('open');
                    content.style.maxHeight = content.scrollHeight + 'px';
                    if (chevron) {
                        chevron.classList.add('rotate-180', 'text-[#E53935]');
                    }
                }
            } else {
                content.classList.add('hidden');
                if (chevron) {
                    chevron.classList.remove('rotate-180', 'text-[#E53935]');
                }
            }
        });
    });


    // 9. Recent Work Lightbox Modal Handler
    const galleryItems = document.querySelectorAll('.gallery-item');
    if (galleryItems.length > 0) {
        // Build Lightbox container dynamic insertion
        const lightbox = document.createElement('div');
        lightbox.id = 'gallery-lightbox';
        lightbox.className = 'hidden fixed inset-0 z-[99999] items-center justify-center p-4 bg-slate-950/90 backdrop-blur-md animate-in fade-in duration-250';
        lightbox.innerHTML = `
            <button id="close-lightbox" class="absolute top-4 right-4 h-10 w-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors cursor-pointer" aria-label="Close Lightbox">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
            <div class="relative max-w-4xl max-h-[85vh] overflow-hidden rounded-2xl border border-white/10 shadow-2xl p-2 bg-slate-900/50">
                <img id="lightbox-img" src="" alt="High resolution removals showcase" class="max-w-full max-h-[80vh] object-contain rounded-xl" />
                <p id="lightbox-caption" class="text-white text-center text-xs font-bold uppercase tracking-wider mt-3 mb-1"></p>
            </div>
        `;
        document.body.appendChild(lightbox);

        const lightboxImg = lightbox.querySelector('#lightbox-img');
        const lightboxCap = lightbox.querySelector('#lightbox-caption');
        const closeLightbox = lightbox.querySelector('#close-lightbox');

        galleryItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const img = this.querySelector('img');
                const fullSrc = this.getAttribute('href') || img.src;
                const captionText = this.getAttribute('title') || img.alt || 'Next Removals Showroom';

                if (lightboxImg) lightboxImg.src = fullSrc;
                if (lightboxCap) lightboxCap.textContent = captionText;

                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                if (typeof lucide !== 'undefined') lucide.createIcons();
            });
        });

        if (closeLightbox) {
            closeLightbox.addEventListener('click', () => {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            });
        }
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox || e.target === lightbox.querySelector('.relative').parentNode) {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        });
    }

    // 10. Areas Covered Page Live Search & Filter Logic
    const areasSearchInput = document.getElementById('areas-search-input');
    const areasTabButtons = document.querySelectorAll('.areas-tab-btn');
    const areaCards = document.querySelectorAll('.area-card');
    const areasNoResults = document.getElementById('areas-no-results');
    const areasResetBtn = document.getElementById('areas-reset-search');

    if (areaCards.length > 0) {
        let currentTab = 'all';
        let searchQuery = '';

        function filterAreas() {
            let visibleCount = 0;
            areaCards.forEach(card => {
                const name = card.getAttribute('data-name') || '';
                const region = card.getAttribute('data-region') || '';
                
                const matchesSearch = name.includes(searchQuery);
                const matchesTab = (currentTab === 'all' || region === currentTab);

                if (matchesSearch && matchesTab) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (areasNoResults) {
                if (visibleCount === 0) {
                    areasNoResults.classList.remove('hidden');
                } else {
                    areasNoResults.classList.add('hidden');
                }
            }
        }

        if (areasSearchInput) {
            areasSearchInput.addEventListener('input', function() {
                searchQuery = this.value.trim().toLowerCase();
                filterAreas();
            });
        }

        areasTabButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                areasTabButtons.forEach(b => {
                    b.classList.remove('bg-slate-950', 'border-slate-950', 'text-white', 'shadow-xs');
                    b.classList.add('bg-white', 'border-zinc-200', 'text-slate-650', 'hover:text-slate-900', 'hover:border-zinc-300');
                });
                this.classList.remove('bg-white', 'border-zinc-200', 'text-slate-650', 'hover:text-slate-900', 'hover:border-zinc-300');
                this.classList.add('bg-slate-950', 'border-slate-950', 'text-white', 'shadow-xs');

                currentTab = this.getAttribute('data-tab') || 'all';
                filterAreas();
            });
        });

        if (areasResetBtn) {
            areasResetBtn.addEventListener('click', function() {
                if (areasSearchInput) areasSearchInput.value = '';
                searchQuery = '';
                filterAreas();
            });
        }
    }

    // 11. FAQ Page Live Search & Filter Logic
    const faqSearchInput = document.getElementById('faq-search-input');
    const faqTabButtons = document.querySelectorAll('.faq-tab-btn');
    const faqCards = document.querySelectorAll('.faq-page-card');
    const faqEmptyState = document.getElementById('faq-empty-state');
    const faqResetBtn = document.getElementById('faq-reset-btn');

    if (faqCards.length > 0) {
        let currentCategory = 'all';
        let searchQuery = '';

        function filterFAQs() {
            let visibleCount = 0;
            faqCards.forEach(card => {
                const questionText = card.getAttribute('data-q') || '';
                const answerText = card.getAttribute('data-a') || '';
                const category = card.getAttribute('data-cat') || '';
                
                const matchesSearch = questionText.includes(searchQuery) || answerText.includes(searchQuery);
                const matchesCategory = (currentCategory === 'all' || category === currentCategory);

                if (matchesSearch && matchesCategory) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (faqEmptyState) {
                if (visibleCount === 0) {
                    faqEmptyState.classList.remove('hidden');
                } else {
                    faqEmptyState.classList.add('hidden');
                }
            }
        }

        if (faqSearchInput) {
            faqSearchInput.addEventListener('input', function() {
                searchQuery = this.value.trim().toLowerCase();
                filterFAQs();
            });
        }

        faqTabButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                faqTabButtons.forEach(b => {
                    b.classList.remove('bg-slate-950', 'border-slate-950', 'text-white', 'shadow-xs');
                    b.classList.add('bg-white', 'border-zinc-200', 'text-slate-650', 'hover:text-slate-900', 'hover:border-zinc-300');
                });
                this.classList.remove('bg-white', 'border-zinc-200', 'text-slate-650', 'hover:text-slate-900', 'hover:border-zinc-300');
                this.classList.add('bg-slate-950', 'border-slate-950', 'text-white', 'shadow-xs');

                currentCategory = this.getAttribute('data-category') || 'all';
                filterFAQs();
            });
        });

        if (faqResetBtn) {
            faqResetBtn.addEventListener('click', function() {
                if (faqSearchInput) faqSearchInput.value = '';
                searchQuery = '';
                filterFAQs();
            });
        }
    }

    // 12. Initial Calls
    syncEstimatesBadge();
    bindQuoteModalTriggers();

    // 13. Next Removals Motion Design Suite Engine
    document.body.classList.add('animate-ready');
    
    // Page load hero fade/slide reveals
    setTimeout(() => {
        document.body.classList.add('hero-animated');
    }, 100);
    
    setTimeout(() => {
        document.body.classList.add('nav-animated');
    }, 300);

    // Sticky / Scrolled Header
    const header = document.querySelector('.site-header-custom');
    function handleHeaderScroll() {
        if (!header) return;
        if (window.scrollY > 80) {
            header.classList.add('nav-scrolled');
        } else {
            header.classList.remove('nav-scrolled');
        }
    }
    window.addEventListener('scroll', handleHeaderScroll, { passive: true });
    handleHeaderScroll();

    // Stats Count Up Animation
    function countUp(el) {
        if (el.classList.contains('counted')) return;
        el.classList.add('counted');
        
        const target = parseInt(el.getAttribute('data-target'), 10);
        if (isNaN(target)) return;
        
        const suffix = el.getAttribute('data-suffix') || '';
        const prefix = el.getAttribute('data-prefix') || '';
        const duration = 1500; // 1.5s
        const startTime = performance.now();
        
        function easeOutQuart(t) {
            return 1 - (--t) * t * t * t;
        }
        
        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easedProgress = easeOutQuart(progress);
            const currentValue = Math.floor(easedProgress * target);
            
            const formattedValue = currentValue >= 1000 ? currentValue.toLocaleString('en-US') : currentValue;
            el.textContent = `${prefix}${formattedValue}${suffix}`;
            
            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                const finalFormatted = target >= 1000 ? target.toLocaleString('en-US') : target;
                el.textContent = `${prefix}${finalFormatted}${suffix}`;
            }
        }
        requestAnimationFrame(update);
    }

    // Scroll Reveal Observers
    if ('IntersectionObserver' in window) {
        // 1. General Sections
        const sectionObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        // Add scroll-reveal class to all sections and observe
        document.querySelectorAll('section, .section-scroll-reveal').forEach(sec => {
            sec.classList.add('scroll-reveal');
            sectionObserver.observe(sec);
        });

        // Observe custom reveal elements (.reveal-fade-up, .reveal-fade-in, .reveal-zoom-in)
        document.querySelectorAll('.reveal-fade-up, .reveal-fade-in, .reveal-zoom-in').forEach(el => {
            sectionObserver.observe(el);
        });

        // 2. Grids and Parent Stagger Containers
        const gridObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const grid = entry.target;
                    const delayStep = parseFloat(grid.getAttribute('data-delay-step') || '0.08');
                    const items = grid.querySelectorAll('.grid-reveal-item, .pill-reveal-item, .trust-scale-item');
                    
                    items.forEach((item, index) => {
                        setTimeout(() => {
                            item.classList.add('revealed');
                            // If the item itself is a counter or contains one, trigger countUp
                            const counter = item.querySelector('.counter-up') || (item.classList.contains('counter-up') ? item : null);
                            if (counter) {
                                countUp(counter);
                            }
                        }, index * delayStep * 1000);
                    });
                    observer.unobserve(grid);
                }
            });
        }, { threshold: 0.15 });

        // Setup stagger containers (Grids, Pill filters, Why Choose Us, How it Works)
        const staggers = [
            { selector: '#services .grid', delay: '0.08', child: '.group' },
            { selector: '#why-choose .grid-cols-2', delay: '0.1', child: '.hero-trust-item' },
            { selector: '#why-choose .grid-cols-1.md\\:grid-cols-6', delay: '0.08', child: '.group' },
            { selector: '#how-it-works-grid', delay: '0.08', child: '.group' },
            { selector: '#recent-work-grid', delay: '0.08', child: '.group' },
            { selector: '#reviews-cards-feed', delay: '0.08', child: '.group' },
            { selector: '#about-metrics-grid', delay: '0.1', child: '.trust-scale-item' },
            { selector: '#areas-filter-tabs', delay: '0.04', child: '.areas-tab-btn' },
            { selector: '#areas-cards-grid', delay: '0.08', child: '.area-card' }
        ];

        staggers.forEach(st => {
            const container = document.querySelector(st.selector);
            if (container) {
                container.setAttribute('data-delay-step', st.delay);
                const children = container.querySelectorAll(st.child);
                children.forEach(c => {
                    if (st.selector.includes('tabs') || c.classList.contains('areas-tab-btn')) {
                        c.classList.add('pill-reveal-item');
                    } else if (st.selector.includes('metrics') || c.classList.contains('hero-trust-item')) {
                        c.classList.add('trust-scale-item');
                    } else {
                        c.classList.add('grid-reveal-item');
                    }
                });
                gridObserver.observe(container);
            }
        });
        
        // Single counter-up elements outside grids observed with 50% threshold
        const statsObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    countUp(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        document.querySelectorAll('.counter-up:not(.trust-scale-item):not(.grid-reveal-item)').forEach(stat => {
            statsObserver.observe(stat);
        });
    }
});
