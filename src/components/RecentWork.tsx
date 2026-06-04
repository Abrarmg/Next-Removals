import React, { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { Maximize2, X, ChevronLeft, ChevronRight, Check } from 'lucide-react';

export default function RecentWork() {
  const [selectedPhotoIndex, setSelectedPhotoIndex] = useState<number | null>(null);

  const photos = [
    {
      id: 1,
      url: "https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg",
      caption: "Professional Packing & Secure Loaded Removals Layout",
      location: "Manchester City Centre"
    },
    {
      id: 2,
      url: "https://i.ibb.co/GQMssZNQ/Whats-App-Image-2026-05-20-at-3-04-25-PM.jpg",
      caption: "Expert Heavy-Duty Strapping & Furniture Protection",
      location: "Altrincham, Greater Manchester"
    },
    {
      id: 3,
      url: "https://i.ibb.co/jZDMnfGB/Whats-App-Image-2026-05-20-at-3-04-23-PM.jpg",
      caption: "Luton Van Interior With Secure Layout Wrapping",
      location: "Didsbury, Manchester"
    },
    {
      id: 4,
      url: "https://i.ibb.co/21NDny0N/Whats-App-Image-2026-05-20-at-3-04-22-PM.jpg",
      caption: "Specialist Loading Transit Blankets & Secure Straps",
      location: "Salford Quays, Manchester"
    },
    {
      id: 5,
      url: "https://i.ibb.co/35z0dCWm/Chat-GPT-Image-May-31-2026-12-22-26-PM.png",
      caption: "Full Home Packing & Safe Moving Container Layout",
      location: "Sale, Greater Manchester"
    },
    {
      id: 6,
      url: "https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg",
      caption: "Delicate Bubble Wrapping & Box Organising",
      location: "Bury, Manchester"
    }
  ];

  const openLightbox = (index: number) => {
    setSelectedPhotoIndex(index);
  };

  const closeLightbox = () => {
    setSelectedPhotoIndex(null);
  };

  const navigateNext = (e: React.MouseEvent) => {
    e.stopPropagation();
    if (selectedPhotoIndex !== null) {
      setSelectedPhotoIndex((selectedPhotoIndex + 1) % photos.length);
    }
  };

  const navigatePrev = (e: React.MouseEvent) => {
    e.stopPropagation();
    if (selectedPhotoIndex !== null) {
      setSelectedPhotoIndex((selectedPhotoIndex - 1 + photos.length) % photos.length);
    }
  };

  return (
    <section id="recent-work" className="py-20 md:py-28 bg-white border-b border-zinc-200 scroll-mt-12 overflow-hidden relative">
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.015),transparent_50%)] pointer-events-none" />

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
        
        {/* Section Header */}
        <div className="text-center mb-12 sm:mb-18" id="recent-work-header-container">
          <h2 className="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 max-w-2xl mx-auto leading-tight uppercase" id="recent-work-main-title">
            Reliable House Removal In Manchester
          </h2>
          <div className="h-1.5 w-16 bg-[#E53935] mt-4 mx-auto" />
        </div>

        {/* Dynamic Interactive Gallery Image Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="recent-work-grid">
          {photos.map((photo, idx) => (
            <motion.div
              key={photo.id}
              initial={{ opacity: 0, y: 30 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.6, delay: idx * 0.08, ease: [0.16, 1, 0.3, 1] }}
              onClick={() => openLightbox(idx)}
              className="group cursor-zoom-in overflow-hidden rounded-3xl bg-white border border-slate-200/80 p-3 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.03),0_1px_2px_0_rgba(0,0,0,0.02)] hover:shadow-[0_24px_50px_-16px_rgba(229,57,53,0.12),0_1px_4px_0_rgba(229,57,53,0.02)] hover:border-[#E53935]/60 transition-all duration-500 ease-out relative"
              id={`recent-work-card-${photo.id}`}
            >
              {/* Image viewport container with dual border accents */}
              <div className="relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-zinc-100 z-10" id={`recent-work-img-wrapper-${photo.id}`}>
                <img 
                  src={photo.url} 
                  alt={photo.caption} 
                  title={`Recent Removal Work: ${photo.caption} - Next Removals`}
                  loading="lazy"
                  width="480"
                  height="360"
                  className="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.06]"
                  referrerPolicy="no-referrer"
                  id={`recent-work-img-${photo.id}`}
                />

                {/* Styled modern overlay inside the card with red brand accent and zoom lens circle */}
                <div className="absolute inset-0 bg-slate-950/25 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center z-20" id={`recent-work-overlay-${photo.id}`}>
                  <div className="bg-white text-slate-950 rounded-full h-12 w-12 shadow-lg transform scale-90 group-hover:scale-100 transition-transform duration-300 flex items-center justify-center">
                    <Maximize2 className="h-5 w-5 text-[#E53935]" strokeWidth={2.5} />
                  </div>
                </div>

                {/* Subtle visual brand alignment - corner red accent indicator visible only on hover */}
                <div className="absolute top-4 right-4 w-6 h-6 border-t-2 border-r-2 border-[#E53935] opacity-0 group-hover:opacity-100 transition-all duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 z-20 pointer-events-none" />
                <div className="absolute bottom-4 left-4 w-6 h-6 border-b-2 border-l-2 border-[#E53935] opacity-0 group-hover:opacity-100 transition-all duration-300 group-hover:-translate-x-0.5 group-hover:translate-y-0.5 z-20 pointer-events-none" />

                {/* Fine dual white outline ring inside the core image card */}
                <div className="absolute inset-2 border border-white/20 rounded-xl pointer-events-none select-none z-10" />
              </div>
            </motion.div>
          ))}
        </div>

        {/* Lightbox Modal overlay for realistic interactive presentation */}
        <AnimatePresence>
          {selectedPhotoIndex !== null && (
            <motion.div
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              onClick={closeLightbox}
              className="fixed inset-0 z-50 bg-slate-950/95 backdrop-blur-md flex flex-col items-center justify-center p-4 sm:p-6"
              id="recent-work-lightbox"
            >
              {/* Close Button top corner */}
              <button 
                onClick={closeLightbox}
                className="absolute top-4 right-4 sm:top-6 sm:right-6 bg-white/10 hover:bg-white/20 text-white rounded-full p-2.5 sm:p-3 transition-colors cursor-pointer select-none"
                id="lightbox-close-btn"
                aria-label="Close Gallery Image"
              >
                <X className="h-5 w-5 sm:h-6 sm:w-6" />
              </button>

              {/* Navigation Arrows Left */}
              <button 
                onClick={navigatePrev}
                className="absolute left-4 sm:left-6 bg-white/10 hover:bg-white/20 text-white rounded-full p-2.5 sm:p-3 transition-colors cursor-pointer select-none hidden sm:flex items-center justify-center z-10"
                id="lightbox-prev-btn"
                aria-label="Previous Image"
              >
                <ChevronLeft className="h-5 w-5 sm:h-6 sm:w-6" />
              </button>

              {/* Navigation Arrows Right */}
              <button 
                onClick={navigateNext}
                className="absolute right-4 sm:right-6 bg-white/10 hover:bg-white/20 text-white rounded-full p-2.5 sm:p-3 transition-colors cursor-pointer select-none hidden sm:flex items-center justify-center z-10"
                id="lightbox-next-btn"
                aria-label="Next Image"
              >
                <ChevronRight className="h-5 w-5 sm:h-6 sm:w-6" />
              </button>

              {/* Image Showcase Container */}
              <div 
                onClick={(e) => e.stopPropagation()} 
                className="relative max-w-4xl max-h-[75vh] w-full h-full flex items-center justify-center pointer-events-auto"
                id="lightbox-content-box"
              >
                <motion.img 
                  key={selectedPhotoIndex}
                  initial={{ scale: 0.95, opacity: 0 }}
                  animate={{ scale: 1, opacity: 1 }}
                  exit={{ scale: 0.95, opacity: 0 }}
                  transition={{ duration: 0.25 }}
                  src={photos[selectedPhotoIndex].url} 
                  alt={photos[selectedPhotoIndex].caption} 
                  title={`Full Size View: ${photos[selectedPhotoIndex].caption} - Next Removals`}
                  width="1200"
                  height="900"
                  className="max-w-full max-h-full object-contain rounded-xl border-2 border-white/10 shadow-2xl"
                  referrerPolicy="no-referrer"
                  id="lightbox-main-img"
                />
              </div>

              {/* Minimal caption details bottom */}
              <div 
                onClick={(e) => e.stopPropagation()}
                className="mt-6 text-center select-text" 
                id="lightbox-caption-box"
              >
                <p className="text-white text-base sm:text-lg font-black tracking-tight uppercase">
                  {photos[selectedPhotoIndex].caption}
                </p>
                <p className="text-[#E53935] text-xs sm:text-sm font-bold uppercase tracking-widest mt-1 flex items-center justify-center gap-1.5">
                  <Check className="h-4 w-4 stroke-[3]" />
                  <span>{photos[selectedPhotoIndex].location}</span>
                </p>
              </div>
            </motion.div>
          )}
        </AnimatePresence>

      </div>
    </section>
  );
}
