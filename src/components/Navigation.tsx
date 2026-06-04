import React, { useState, useEffect } from 'react';
import { Phone, Menu, X, ArrowRight, ClipboardCheck, Clock, Trash2, BookOpen, Sparkles, ChevronDown, Layers, Truck, Briefcase, Armchair, Zap, MapPin } from 'lucide-react';
import { motion, AnimatePresence } from 'motion/react';
import { QuoteRequest } from '../types';

interface NavigationProps {
  onNavClick: (sectId: string) => void;
  onSubmitQuoteClick: () => void;
  quoteSubmissionsUpdatedTrigger: number;
  currentPage: 'home' | 'about' | 'house-removals' | 'packing-services' | 'commercial-moving' | 'furniture-moving' | 'same-day-removals' | 'man-and-van' | 'blog' | 'areas-covered' | 'faqs' | 'removals-salford' | 'removals-stockport' | 'removals-altrincham' | 'removals-bolton' | 'removals-oldham';
}

export default function Navigation({ onNavClick, onSubmitQuoteClick, quoteSubmissionsUpdatedTrigger, currentPage }: NavigationProps) {
  const [isOpen, setIsOpen] = useState(false);
  const [showQuotesPanel, setShowQuotesPanel] = useState(false);
  const [quotesList, setQuotesList] = useState<QuoteRequest[]>([]);

  // Load quotes from localStorage
  useEffect(() => {
    try {
      const stored = localStorage.getItem('next_removals_quotes');
      if (stored) {
        setQuotesList(JSON.parse(stored));
      } else {
        setQuotesList([]);
      }
    } catch (e) {
      console.error('Error fetching localStorage quotes', e);
    }
  }, [quoteSubmissionsUpdatedTrigger, showQuotesPanel]);

  const removeQuote = (id: string, e: React.MouseEvent) => {
    e.stopPropagation();
    try {
      const updated = quotesList.filter(q => q.id !== id);
      localStorage.setItem('next_removals_quotes', JSON.stringify(updated));
      setQuotesList(updated);
    } catch (err) {
      console.error(err);
    }
  };

  const navItems = [
    { name: 'Home', id: 'home' },
    { name: 'About Us', id: 'about' },
    { name: 'Our Services', id: 'services' },
    { name: 'Service Areas', id: 'areas-covered' },
    { name: 'Blog', id: 'blog' },
    { name: "FAQ's", id: 'faqs' }
  ];

  const handleLinkClick = (id: string) => {
    setIsOpen(false);
    onNavClick(id);
  };

  return (
    <>
      {/* Premium accent colored bar at the very top */}
      <div className="bg-slate-950 text-[10px] font-black text-white py-1.5 px-4 text-center tracking-widest uppercase flex items-center justify-center gap-1.5 sm:gap-3 select-none">
        <span className="inline-flex h-1.5 w-1.5 rounded-full bg-[#E53935] animate-pulse shrink-0" />
        <span>SAME-DAY HOUSE REMOVALS ACROSS GREATER MANCHESTER</span>
        <span className="hidden sm:inline text-zinc-500">•</span>
        <span className="hidden sm:inline">FULLY INSURED & TRUSTED BY LOCAL FAMILIES</span>
      </div>

      <header className="sticky top-0 z-50 w-full border-b border-zinc-100 bg-white/90 backdrop-blur-md transition-shadow duration-300 shadow-sm">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex h-20 md:h-24 items-center justify-between">
            {/* Logo */}
            <div className="flex items-center gap-3">
              <img 
                src="https://i.ibb.co/DHXZttNq/Whats-App-Image-2026-05-20-at-2-08-33-PM.jpg" 
                alt="Next Removals logo - premium reliable home movers in Manchester" 
                title="Next Removals - Trusted Manchester Removal Company"
                width="100"
                height="80"
                className="h-14 sm:h-16 md:h-18 lg:h-20 w-auto object-contain py-1"
                referrerPolicy="no-referrer"
              />
            </div>

            {/* Desktop Navigation Link Items with elegant hover underlines and active highlights */}
            <nav className="hidden lg:flex items-center gap-7">
              {navItems.map((item) => {
                if (item.id === 'services') {
                  const isActive = currentPage === 'house-removals' || currentPage === 'packing-services' || currentPage === 'commercial-moving' || currentPage === 'furniture-moving' || currentPage === 'same-day-removals' || currentPage === 'man-and-van';
                  return (
                    <div 
                      key={item.id} 
                      className="relative group py-1.5"
                    >
                      <button
                        className={`font-sans text-xs font-black transition-all duration-200 cursor-pointer uppercase tracking-widest relative select-none flex items-center gap-1 ${
                          isActive 
                            ? 'text-[#E53935] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:h-[3px] after:w-5/6 after:bg-[#E53935]' 
                            : 'text-slate-800 hover:text-[#E53935] group-hover:text-[#E53935] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:h-[3px] after:w-0 hover:after:w-5/6 group-hover:after:w-5/6 after:bg-[#E53935] after:transition-all after:duration-250'
                        }`}
                        onClick={() => handleLinkClick('services')}
                      >
                        <span>{item.name}</span>
                        <ChevronDown className="h-3.5 w-3.5 text-current stroke-[3] transition-transform duration-200 group-hover:rotate-180" />
                      </button>

                      {/* Dropdown Menu Container */}
                      <div className="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-56 rounded-xl border border-zinc-200 bg-white p-2 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 scale-95 group-hover:scale-100 origin-top">
                        <button
                          onClick={() => handleLinkClick('house-removals')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <Truck className="h-4 w-4 stroke-[2.5]" />
                          House Removals
                        </button>
                        <button
                          onClick={() => handleLinkClick('packing-services')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <Layers className="h-4 w-4 stroke-[2.5]" />
                          Packing Services
                        </button>
                        <button
                          onClick={() => handleLinkClick('commercial-moving')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <Briefcase className="h-4 w-4 stroke-[2.5]" />
                          Commercial Moving
                        </button>
                        <button
                          onClick={() => handleLinkClick('furniture-moving')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <Armchair className="h-4 w-4 stroke-[2.5]" />
                          Furniture Moving
                        </button>
                        <button
                          onClick={() => handleLinkClick('same-day-removals')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <Zap className="h-4 w-4 stroke-[2.5] text-[#E53935]" />
                          Same Day Removal
                        </button>
                        <button
                          onClick={() => handleLinkClick('man-and-van')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <Truck className="h-4 w-4 stroke-[2.5]" />
                          Man & Van Manchester
                        </button>
                        <button
                          onClick={() => handleLinkClick('services')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-zinc-50 text-slate-700 hover:text-slate-900 transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <ChevronDown className="h-4 w-4" />
                          All Services
                        </button>
                      </div>
                    </div>
                  );
                }

                if (item.id === 'areas-covered') {
                  const isActive = currentPage === 'areas-covered' || currentPage === 'removals-salford' || currentPage === 'removals-stockport' || currentPage === 'removals-altrincham' || currentPage === 'removals-bolton' || currentPage === 'removals-oldham';
                  return (
                    <div 
                      key={item.id} 
                      className="relative group py-1.5"
                    >
                      <button
                        className={`font-sans text-xs font-black transition-all duration-200 cursor-pointer uppercase tracking-widest relative select-none flex items-center gap-1 ${
                          isActive 
                            ? 'text-[#E53935] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:h-[3px] after:w-5/6 after:bg-[#E53935]' 
                            : 'text-slate-800 hover:text-[#E53935] group-hover:text-[#E53935] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:h-[3px] after:w-0 hover:after:w-5/6 group-hover:after:w-5/6 after:bg-[#E53935] after:transition-all after:duration-250'
                        }`}
                        onClick={() => handleLinkClick('areas-covered')}
                      >
                        <span>{item.name}</span>
                        <ChevronDown className="h-3.5 w-3.5 text-current stroke-[3] transition-transform duration-200 group-hover:rotate-180" />
                      </button>

                      {/* Dropdown Menu Container */}
                      <div className="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-56 rounded-xl border border-zinc-200 bg-white p-2 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 scale-95 group-hover:scale-100 origin-top">
                        <button
                          onClick={() => handleLinkClick('areas-covered')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <MapPin className="h-4 w-4 stroke-[2.5]" />
                          All Service Areas
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-salford')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <MapPin className="h-4 w-4 stroke-[2.5] text-[#E53935]" />
                          Salford Removals
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-stockport')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <MapPin className="h-4 w-4 stroke-[2.5] text-[#E53935]" />
                          Stockport Removals
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-altrincham')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <MapPin className="h-4 w-4 stroke-[2.5] text-[#E53935]" />
                          Altrincham Removals
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-bolton')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <MapPin className="h-4 w-4 stroke-[2.5] text-[#E53935]" />
                          Bolton Removals
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-oldham')}
                          className="w-full text-left rounded-lg p-2.5 hover:bg-red-50 text-slate-800 hover:text-[#E53935] transition-colors text-xs font-black uppercase tracking-wider flex items-center gap-2"
                        >
                          <MapPin className="h-4 w-4 stroke-[2.5] text-[#E53935]" />
                          Oldham Removals
                        </button>
                      </div>
                    </div>
                  );
                }

                const isActive = item.id === currentPage;
                return (
                  <button
                    key={item.id}
                    onClick={() => handleLinkClick(item.id)}
                    className={`font-sans text-xs font-black transition-all duration-200 cursor-pointer py-1.5 uppercase tracking-widest relative select-none ${
                      isActive 
                        ? 'text-[#E53935] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:h-[3px] after:w-5/6 after:bg-[#E53935] after:transition-all' 
                        : 'text-slate-800 hover:text-[#E53935] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:h-[3px] after:w-0 hover:after:w-5/6 after:bg-[#E53935] after:transition-all after:duration-250'
                    }`}
                  >
                    {item.name}
                  </button>
                );
              })}
            </nav>

            {/* Desktop Actions Section */}
            <div className="hidden lg:flex items-center gap-5">
              {quotesList.length > 0 && (
                <button
                  onClick={() => setShowQuotesPanel(true)}
                  className="relative group inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3.5 py-1.5 text-xs font-black text-[#E53935] border border-red-150 hover:bg-red-100 transition-all cursor-pointer uppercase tracking-wider"
                >
                  <ClipboardCheck className="h-4 w-4 text-[#E53935]" />
                  <span>My Estimates ({quotesList.length})</span>
                  <span className="absolute -top-1.5 -right-1.5 h-3.5 w-3.5 rounded-full bg-[#E53935] text-[8px] font-black text-white flex items-center justify-center animate-ping" />
                  <span className="absolute -top-1.5 -right-1.5 h-3.5 w-3.5 rounded-full bg-[#E53935] text-[8px] font-black text-white flex items-center justify-center">
                    {quotesList.length}
                  </span>
                </button>
              )}

              <a
                href="tel:+447345889207"
                className="flex items-center gap-2 font-sans text-xs font-black text-slate-800 hover:text-[#E53935] uppercase tracking-wider transition-all duration-250 hover:scale-[1.02]"
              >
                <div className="p-1.5 rounded-full bg-slate-50 border border-zinc-200 group-hover:border-red-200">
                  <Phone className="h-3.5 w-3.5 text-[#E53935] shrink-0 fill-current" />
                </div>
                <span>+44 7345 889207</span>
              </a>

              <button
                onClick={onSubmitQuoteClick}
                className="rounded-full bg-[#E53935] px-6 py-2.5 text-center text-xs font-extrabold text-white tracking-widest uppercase hover:bg-red-700 transition-all duration-250 shadow-md shadow-red-500/15 hover:shadow-lg hover:shadow-red-500/25 active:scale-[0.98] cursor-pointer"
              >
                Get Free Quote
              </button>
            </div>

            {/* Mobile Hamburger Block */}
            <div className="flex items-center gap-2 lg:hidden">
              {quotesList.length > 0 && (
                <button
                  onClick={() => setShowQuotesPanel(true)}
                  className="flex h-10 w-10 items-center justify-center rounded-full bg-red-50 text-[#E53935] border border-red-100"
                  aria-label="My Estimates"
                >
                  <ClipboardCheck className="h-5 w-5 animate-pulse" />
                </button>
              )}
              <button
                onClick={() => setIsOpen(!isOpen)}
                className="flex h-10 w-10 items-center justify-center rounded-full border border-zinc-200 text-slate-800 hover:border-[#E53935] bg-white transition-colors cursor-pointer"
                aria-label="Toggle Menu"
              >
                {isOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
              </button>
            </div>
          </div>
        </div>

        {/* Mobile Navigation Panel */}
        {isOpen && (
          <div className="lg:hidden border-t border-zinc-200 bg-white px-4 py-6 shadow-inner animate-in fade-in slide-in-from-top-4 duration-200">
            <div className="flex flex-col gap-4">
              {navItems.map((item) => {
                if (item.id === 'services') {
                  const isHouseActive = currentPage === 'house-removals';
                  const isPackingActive = currentPage === 'packing-services';
                  const isCommercialActive = currentPage === 'commercial-moving';
                  const isFurnitureActive = currentPage === 'furniture-moving';
                  const isSameDayActive = currentPage === 'same-day-removals';
                  const isManAndVanActive = currentPage === 'man-and-van';
                  return (
                    <div key={item.id} className="border-b border-zinc-100 pb-2.5">
                      <div className="w-full text-left font-sans text-sm font-black text-slate-900 py-2.5 uppercase tracking-wider">
                        {item.name}
                      </div>
                      <div className="pl-4 flex flex-col gap-2">
                        <button
                          onClick={() => handleLinkClick('house-removals')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isHouseActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          House Removals Page
                        </button>
                        <button
                          onClick={() => handleLinkClick('packing-services')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isPackingActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Packing Services Page
                        </button>
                        <button
                          onClick={() => handleLinkClick('commercial-moving')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isCommercialActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Commercial Moving Page
                        </button>
                        <button
                          onClick={() => handleLinkClick('furniture-moving')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isFurnitureActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Furniture Moving Page
                        </button>
                        <button
                          onClick={() => handleLinkClick('same-day-removals')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isSameDayActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Same Day Removal Page
                        </button>
                        <button
                          onClick={() => handleLinkClick('man-and-van')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isManAndVanActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Man & Van Manchester
                        </button>
                        <button
                          onClick={() => handleLinkClick('services')}
                          className="w-full text-left font-sans text-xs font-black text-slate-500 hover:text-slate-700 py-1.5 uppercase tracking-wider flex items-center gap-1.5"
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-slate-400" />
                          Our General Services
                        </button>
                      </div>
                    </div>
                  );
                }
                if (item.id === 'areas-covered') {
                  const isAllAreasActive = currentPage === 'areas-covered';
                  const isSalfordActive = currentPage === 'removals-salford';
                  const isStockportActive = currentPage === 'removals-stockport';
                  const isAltrinchamActive = currentPage === 'removals-altrincham';
                  const isBoltonActive = currentPage === 'removals-bolton';
                  const isOldhamActive = currentPage === 'removals-oldham';
                  return (
                    <div key={item.id} className="border-b border-zinc-100 pb-2.5">
                      <div className="w-full text-left font-sans text-sm font-black text-slate-900 py-2.5 uppercase tracking-wider">
                        {item.name}
                      </div>
                      <div className="pl-4 flex flex-col gap-2">
                        <button
                          onClick={() => handleLinkClick('areas-covered')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isAllAreasActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          All Service Areas
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-salford')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isSalfordActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Salford Removals Page
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-stockport')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isStockportActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Stockport Removals Page
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-altrincham')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isAltrinchamActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Altrincham Removals Page
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-bolton')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isBoltonActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Bolton Removals Page
                        </button>
                        <button
                          onClick={() => handleLinkClick('removals-oldham')}
                          className={`w-full text-left font-sans text-xs font-black py-1.5 uppercase tracking-wider flex items-center gap-1.5 ${
                            isOldhamActive ? 'text-[#E53935]' : 'text-slate-500 hover:text-[#E53935]'
                          }`}
                        >
                          <span className="h-1.5 w-1.5 rounded-full bg-[#E53935]" />
                          Oldham Removals Page
                        </button>
                      </div>
                    </div>
                  );
                }
                return (
                  <button
                    key={item.id}
                    onClick={() => handleLinkClick(item.id)}
                    className="w-full text-left font-sans text-sm font-black text-slate-900 hover:text-[#E53935] py-2.5 border-b border-zinc-100 uppercase tracking-wider"
                  >
                    {item.name}
                  </button>
                );
              })}

              <div className="pt-4 flex flex-col gap-3">
                {quotesList.length > 0 && (
                  <button
                    onClick={() => {
                      setIsOpen(false);
                      setShowQuotesPanel(true);
                    }}
                    className="w-full rounded-full bg-rose-50 border border-rose-150 py-3 text-center text-xs font-black uppercase tracking-widest text-[#E53935]"
                  >
                    Saved Estimates ({quotesList.length})
                  </button>
                )}

                <a
                  href="tel:+447345889207"
                  className="flex items-center justify-center gap-3 rounded-full border border-zinc-200 bg-white py-3 text-center text-xs font-black uppercase tracking-widest text-slate-800 hover:bg-slate-50 transition-colors"
                >
                  <Phone className="h-4 w-4 text-[#E53935]" />
                  <span>Call +44 7345 889207</span>
                </a>
                <button
                  onClick={() => {
                    setIsOpen(false);
                    onSubmitQuoteClick();
                  }}
                  className="w-full rounded-full bg-[#E53935] hover:bg-[#c62828] active:scale-[0.99] py-3 text-center text-xs font-black uppercase tracking-widest text-white transition-all shadow-sm"
                >
                  Get Your Free Quote
                </button>
              </div>
            </div>
          </div>
        )}
      </header>

      {/* Persistence Drawer: Saved Quotes List Dialog */}
      {showQuotesPanel && (
        <div className="fixed inset-0 z-50 overflow-hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
          <div className="absolute inset-0 overflow-hidden">
            {/* Background Backdrop Overlay */}
            <div
              className="absolute inset-0 bg-slate-900/60 transition-opacity backdrop-blur-sm"
              onClick={() => setShowQuotesPanel(false)}
            />

            <div className="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
              <div className="pointer-events-auto w-screen max-w-md">
                <div className="flex h-full flex-col overflow-y-auto bg-white py-6 shadow-2xl">
                  {/* Drawer Header */}
                  <div className="px-4 sm:px-6 border-b border-zinc-150 pb-5">
                    <div className="flex items-start justify-between">
                      <div className="flex items-center gap-2">
                        <ClipboardCheck className="h-5 w-5 text-[#E53935]" />
                        <h2 className="text-display text-lg font-bold text-slate-950" id="slide-over-title">
                          My Requested Quotes
                        </h2>
                      </div>
                      <div className="ml-3 flex h-7 items-center">
                        <button
                          type="button"
                          className="rounded-full h-8 w-8 inline-flex items-center justify-center bg-slate-50 text-slate-400 hover:text-slate-500 border border-zinc-200 cursor-pointer focus:outline-none"
                          onClick={() => setShowQuotesPanel(false)}
                        >
                          <span className="sr-only">Close panel</span>
                          <X className="h-5 w-5" aria-hidden="true" />
                        </button>
                      </div>
                    </div>
                    <p className="mt-1 text-xs text-slate-500">
                      These estimates are saved locally on your device based on Manchester average rates. Call to finalize your booking!
                    </p>
                  </div>

                  {/* Drawer Body Area */}
                  <div className="relative mt-6 flex-1 px-4 sm:px-6">
                    {quotesList.length === 0 ? (
                      <div className="flex h-96 flex-col items-center justify-center text-center">
                        <div className="rounded-full bg-slate-50 p-4 text-slate-400">
                          <ClipboardCheck className="h-10 w-10" />
                        </div>
                        <h3 className="mt-4 text-sm font-semibold text-slate-900">No active quotes yet</h3>
                        <p className="mt-2 text-xs text-slate-500 max-w-xs">
                          Fill out the Instant Quote form in our hero section to calculate real-time estimated ranges and save them here.
                        </p>
                        <button
                          onClick={() => {
                            setShowQuotesPanel(false);
                            onSubmitQuoteClick();
                          }}
                          className="mt-6 rounded-full bg-[#E53935] hover:bg-[#c62828] px-5 py-2.5 text-xs font-black text-white transition-all uppercase tracking-widest cursor-pointer"
                        >
                          Calculate New Quote Now
                        </button>
                      </div>
                    ) : (
                      <div className="space-y-4">
                        {quotesList.map((quote) => (
                          <div
                            key={quote.id}
                            className="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm hover:shadow-md transition-all"
                          >
                            <div className="flex items-center justify-between border-b border-zinc-100 pb-2.5 mb-2.5">
                              <div>
                                <span className="font-mono text-[10px] font-bold text-[#E53935] px-2.5 py-1 rounded-full bg-red-50 uppercase border border-red-100/40">
                                  Ref: {quote.id}
                                </span>
                                <p className="mt-2 font-mono text-[9px] text-slate-400 flex items-center gap-1">
                                  <Clock className="h-3 w-3" />
                                  {new Date(quote.createdAt).toLocaleDateString()}
                                </p>
                              </div>
                              <button
                                onClick={(e) => removeQuote(quote.id, e)}
                                className="rounded-full p-2 text-slate-400 hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
                                title="Remove Quote"
                              >
                                <Trash2 className="h-4 w-4" />
                              </button>
                            </div>

                            <div className="grid grid-cols-2 gap-x-2 gap-y-1.5 text-xs text-slate-600">
                              <div>
                                <span className="text-[10px] text-slate-400 block uppercase font-bold text-[9px]">Moving From</span>
                                <span className="font-bold text-slate-800">{quote.fromPostcode}</span>
                              </div>
                              <div>
                                <span className="text-[10px] text-slate-400 block uppercase font-bold text-[9px]">Moving To</span>
                                <span className="font-bold text-slate-800">{quote.toPostcode}</span>
                              </div>
                              <div className="col-span-2">
                                <span className="text-[10px] text-slate-400 block uppercase font-bold text-[9px]">Size & Moving Date</span>
                                <span className="font-semibold text-slate-800">
                                  {quote.homeSize} • {new Date(quote.moveDate).toLocaleDateString('en-GB')}
                                </span>
                              </div>
                            </div>

                            <div className="mt-4 pt-3 border-t border-zinc-155 flex items-center justify-between">
                              <div>
                                <span className="text-[10px] text-slate-400 block uppercase font-bold text-[9px]">Estimate Price Range</span>
                                <span className="text-base font-black text-slate-950">
                                  £{quote.estimatedPriceMin} - £{quote.estimatedPriceMax}
                                </span>
                              </div>
                              <span className="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-[9px] font-black text-amber-800 ring-1 ring-inset ring-amber-600/10 uppercase">
                                Call to Lock In
                              </span>
                            </div>

                            <div className="mt-3 flex gap-2">
                              <a
                                href={`tel:+447345889207`}
                                className="flex-1 rounded-full bg-[#E53935] hover:bg-[#c62828] py-2 px-4 text-center text-xs font-black text-white transition-all flex items-center justify-center gap-1 uppercase tracking-wider"
                              >
                                <Phone className="h-3.5 w-3.5 fill-white" />
                                <span>Lock In Online</span>
                              </a>
                            </div>
                          </div>
                        ))}
                      </div>
                    )}
                  </div>

                  {/* Drawer Footer Contact */}
                  <div className="border-t border-zinc-150 px-4 sm:px-6 pt-5">
                    <a
                      href="tel:+447345889207"
                      className="flex items-center justify-center gap-2 rounded-full bg-[#E53935] hover:bg-[#c62828] px-4 py-3.5 text-center text-xs font-black uppercase tracking-widest text-white transition-colors"
                    >
                      <Phone className="h-4 w-4" />
                      <span>Instantly Speak with Dispatch: +44 7345 889207</span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

    </>
  );
}
