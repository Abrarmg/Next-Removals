document.addEventListener('DOMContentLoaded', function() {
    // Business details from Settings > Business Settings (see functions.php wp_localize_script).
    const nrSite = (typeof nextRemovalsSettings !== 'undefined') ? nextRemovalsSettings : {};

    // 1. Initialize Lucide Icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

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


    // 5. Quote buttons: scroll to the page's quote form (partials/quote-form.php).
    // Pages without a form send the visitor to the contact page's form instead.
    function openQuotePopup(e) {
        const target = document.getElementById('get-quote');
        if (!target) {
            if (nrSite.quoteUrl) {
                e.preventDefault();
                window.location.href = nrSite.quoteUrl;
            }
            return;
        }
        e.preventDefault();
        // Leave room for the sticky header so the form heading stays visible.
        const header = document.querySelector('header');
        const offset = (header ? header.getBoundingClientRect().height : 0) + 16;
        window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
        // First real field of the visible step (never the off-screen honeypot).
        const firstInput = target.querySelector('.nr-qf-step:not(.hidden) .nr-qf-control');
        if (firstInput) {
            setTimeout(() => firstInput.focus({ preventScroll: true }), 400);
        }
    }

    function bindQuoteModalTriggers() {
        document.querySelectorAll('.quote-trigger-btn').forEach(btn => {
            btn.removeEventListener('click', openQuotePopup);
            btn.addEventListener('click', openQuotePopup);
        });
    }


    // Quote form: assets/js/quote-form.js. Gallery lightbox: assets/js/gallery.js.
    // Areas / FAQ filters: assets/js/filters.js.

    // 12. Initial Calls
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
