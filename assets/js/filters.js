/**
 * Live search + tab filters for the Service Areas page (.area-card) and the
 * FAQ page (.faq-page-card). Enqueued on those two pages only (functions.php).
 */
document.addEventListener('DOMContentLoaded', function() {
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
});
