/**
 * Recent-work gallery lightbox (homepage #recent-work-grid .gallery-item).
 * Enqueued on the front page only (functions.php).
 */
document.addEventListener('DOMContentLoaded', function() {
    const nrSite = (typeof nextRemovalsSettings !== 'undefined') ? nextRemovalsSettings : {};
    const nrBusinessName = nrSite.businessName || '';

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
                const captionText = this.getAttribute('title') || img.alt || nrBusinessName;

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
});
