import React, { useState, useMemo } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { 
  Search, 
  HelpCircle, 
  ChevronDown, 
  Phone, 
  MessageSquare, 
  Truck, 
  ShieldCheck, 
  Sparkles,
  Info,
  Calendar,
  Layers,
  Building2,
  Package,
  ArrowRight
} from 'lucide-react';
import { fagsData } from '../data';

interface FaqPageProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

interface ExpandedFAQItem {
  id: string;
  category: 'general' | 'packing' | 'commercial' | 'safety';
  categoryLabel: string;
  question: string;
  answer: string;
}

export default function FaqPage({ onQuoteTrigger, onNavigateToSection }: FaqPageProps) {
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedCategory, setSelectedCategory] = useState<'all' | 'general' | 'packing' | 'commercial' | 'safety'>('all');
  const [openId, setOpenId] = useState<string | null>('faq-general-1');

  // Comprehensive Compiled FAQ Content across all removal services
  const compiledFAQs = useMemo<ExpandedFAQItem[]>(() => {
    return [
      // General & House Removals
      {
        id: 'faq-general-1',
        category: 'general',
        categoryLabel: 'Home Removals & Costs',
        question: 'How much do house removals cost in Manchester?',
        answer: "The cost depends on the size of your home, how far you're moving, and whether you need packing. A one-bedroom flat within Manchester typically starts from around £200 to £350. A three-bedroom house move can range from £500 to £900. We always give you a fixed quote upfront so there are no surprises on the day."
      },
      {
        id: 'faq-general-2',
        category: 'general',
        categoryLabel: 'Home Removals & Costs',
        question: 'How far in advance should I book my house move?',
        answer: "We highly recommend booking as early as possible—ideally 2 to 4 weeks before your scheduled moving date. Fridays and end-of-month dates are highly requested in Manchester and fill up quickly. However, we also have dedicated slot capacities reserved for same-day and short-notice bookings when schedules permit."
      },
      {
        id: 'faq-general-3',
        category: 'general',
        categoryLabel: 'Home Removals & Costs',
        question: 'What happens if my property chain collapses or completion is delayed?',
        answer: "We understand that property moves are complex and Completion Day delays are common. Unlike rigid corporate entities, Next Removals does not charge immediate penalty fees. We keep our schedules agile and do our absolute best to hold your team, store your items temporarily if needed, and adjust the slot to match your updated exchange timetables."
      },
      {
        id: 'faq-general-4',
        category: 'general',
        categoryLabel: 'Home Removals & Costs',
        question: 'Do you dismantle and reassemble bulky household furniture?',
        answer: "Yes, our team handles basic dismantling and reassembling as part of our removals offering. We regular dismantle beds, wardrobes, dining tables, and desks to ensure safe transit, then rebuild them carefully at your new home destination. Make sure to specify any complex items in your booking details so we allocate correct tools."
      },

      // Packing & Boxes
      {
        id: 'faq-packing-1',
        category: 'packing',
        categoryLabel: 'Packing & Boxes',
        question: 'Do you provide professional packing services?',
        answer: "Yes. Our team can pack your full home or just specific complex rooms (like kitchens, delicate glassware cabinets, or home offices) that you'd rather not deal with yourself. We use proper removal boxes, bubble wrap, and packing paper to make sure everything arrives safely. Just let us know when you get in touch and we'll include it in your quote."
      },
      {
        id: 'faq-packing-2',
        category: 'packing',
        categoryLabel: 'Packing & Boxes',
        question: 'Can I pack my own boxes and have you just handle the loading?',
        answer: "Absolutely! If you prefer to pack yourself, we will handle the loading, transit, and unloading. We recommend packing your boxes securely, taping them top and bottom with strong packing tape, and writing descriptive labels of the rooms they belong to so we can position them perfectly at your new home."
      },
      {
        id: 'faq-packing-3',
        category: 'packing',
        categoryLabel: 'Packing & Boxes',
        question: 'What premium packing materials do you supply?',
        answer: "When you book our packing service, we supply heavy-duty, double-walled boxes (specifically sized for books, china, and general household items), thick bubble wrap, acid-free packing paper, protective mattress covers, sofa covers, and specialized wardrobe clothes boxes with built-in metal hanging rails so your clothes don't crease."
      },

      // Office & Commercial Removals
      {
        id: 'faq-commercial-1',
        category: 'commercial',
        categoryLabel: 'Commercial & Office Moves',
        question: 'Can you carry out office moves outside of normal business hours?',
        answer: "Yes, we understand downtime is highly costly for local Manchester businesses. We offer completely flexible schedules, including evening, overnight, and full weekend removals. Our crews operate efficiently to get your desks, filing systems, and furniture set up at your new premises before your employees arrive on Monday morning."
      },
      {
        id: 'faq-commercial-2',
        category: 'commercial',
        categoryLabel: 'Commercial & Office Moves',
        question: 'Do you handle heavy IT systems, desktop computers and secure filing?',
        answer: "Yes. We relocate desktop systems, monitors, network equipment, and servers with specialized protective tech crates and anti-static wrapping. Our commercial logistics coordinators also monitor the transit of private business files and confidential archives to keep your data safe and complete throughout."
      },

      // Insurance & Safety
      {
        id: 'faq-safety-1',
        category: 'safety',
        categoryLabel: 'Insurance & Safety',
        question: 'Are my household items fully insured during the move?',
        answer: "Yes. Next Removals is fully insured, so your belongings are covered throughout the entire journey. Every job features robust Goods in Transit insurance and up to £10 Million public liability cover. Our insurance remains active during loading, road transport, and unloading processes."
      },
      {
        id: 'faq-safety-2',
        category: 'safety',
        categoryLabel: 'Insurance & Safety',
        question: 'What happens if something gets damaged during transport?',
        answer: "It rarely happens because we wrap, strap, and protect every item with high-grade moving blankets inside our modern carpeted Luton vans. However, in the highly unlikely event of damage, our responsive insurance claim procedure handles repairs or professional replacements without any fuss or delays."
      },
      {
        id: 'faq-safety-3',
        category: 'safety',
        categoryLabel: 'Insurance & Safety',
        question: 'Do you move highly valuable artwork, mirrors, or pianos?',
        answer: "Yes, our team is trained to lift and secure heavy, delicate, and high-value pieces. We regularly transport large mirrors, delicate antiques, expensive artwork frames, and upright pianos. We use specific heavy-duty webbing straps, custom transit cases, and specialized load-spreading techniques to secure your high-value cargo."
      }
    ];
  }, []);

  // Filter based on search query and category filters
  const filteredFAQs = useMemo(() => {
    return compiledFAQs.filter(faq => {
      const matchCategory = selectedCategory === 'all' || faq.category === selectedCategory;
      const query = searchQuery.trim().toLowerCase();
      if (!query) return matchCategory;

      const matchText = faq.question.toLowerCase().includes(query) || faq.answer.toLowerCase().includes(query);
      return matchCategory && matchText;
    });
  }, [compiledFAQs, searchQuery, selectedCategory]);

  const toggleFAQ = (id: string) => {
    setOpenId(openId === id ? null : id);
  };

  return (
    <div className="bg-white min-h-screen pb-20 relative overflow-hidden font-sans" id="faq-page-root">
      
      {/* Decorative gradient accents */}
      <div className="absolute top-0 left-0 w-[600px] h-[600px] bg-[radial-gradient(ellipse_at_top_left,rgba(229,57,53,0.04),transparent_60%)] pointer-events-none" />
      <div className="absolute bottom-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(ellipse_at_bottom_right,rgba(229,57,53,0.03),transparent_60%)] pointer-events-none" />

      {/* Elegant Editorial Hero Block */}
      <motion.div 
        initial={{ opacity: 0, y: -15 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6, ease: [0.16, 1, 0.3, 1] }}
        className="bg-zinc-50 border-b border-zinc-200 py-16 md:py-24 mb-16"
        id="faq-hero"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div className="lg:col-span-12 text-center space-y-5">

              <h1 className="text-display text-4xl sm:text-5xl lg:text-6xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
                FREQUENTLY ASKED QUESTIONS
              </h1>
              <p className="mt-4 text-slate-600 text-sm sm:text-base font-semibold max-w-3xl leading-relaxed m-0 mx-auto">
                Got a question about booking your Manchester house move, our comprehensive packing services, transit insurance coverage, or office removals schedules? Find clear, expert answers compiled by our operational team.
              </p>

              {/* Central Search bar */}
              <div className="pt-6 max-w-xl mx-auto">
                <div className="relative">
                  <Search className="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 stroke-[2.5]" />
                  <input
                    type="text"
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    placeholder="Search standard questions, keywords, or pricing help..."
                    className="w-full bg-white border-2 border-zinc-200 rounded-2xl pl-12 pr-4 py-4 text-xs sm:text-sm font-semibold text-slate-950 focus:outline-none focus:border-[#E53935] focus:ring-4 focus:ring-red-100 placeholder-slate-450 shadow-sm transition-all text-center sm:text-left"
                  />
                  {searchQuery && (
                    <button 
                      onClick={() => setSearchQuery('')}
                      className="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 hover:text-slate-900 bg-zinc-100 px-2.5 py-1 rounded"
                    >
                      Clear
                    </button>
                  )}
                </div>
              </div>

            </div>

          </div>
        </div>
      </motion.div>

      {/* Main Content Layout Container */}
      <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 relative z-10" id="faq-main-content">
        
        {/* Category Header H2 to prevent skipped levels */}
        <h2 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase tracking-tight mb-6 text-center sm:text-left">
          Browse Answers By Category
        </h2>

        {/* Category Filter Pills */}
        <div className="flex flex-wrap items-center justify-center sm:justify-start gap-1.5 border-b border-zinc-200 pb-6 mb-12">
          <button
            onClick={() => setSelectedCategory('all')}
            className={`rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer ${
              selectedCategory === 'all'
                ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                : 'bg-white border-zinc-200 text-slate-650 hover:text-slate-900 status hover:border-zinc-300'
            }`}
          >
            All FAQs ({compiledFAQs.length})
          </button>
          <button
            onClick={() => setSelectedCategory('general')}
            className={`rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer flex items-center gap-1.5 ${
              selectedCategory === 'general'
                ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                : 'bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300'
            }`}
          >
            <Truck className="h-3.5 w-3.5" />
            Removals & Timing
          </button>
          <button
            onClick={() => setSelectedCategory('packing')}
            className={`rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer flex items-center gap-1.5 ${
              selectedCategory === 'packing'
                ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                : 'bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300'
            }`}
          >
            <Package className="h-3.5 w-3.5" />
            Packing & Boxes
          </button>
          <button
            onClick={() => setSelectedCategory('commercial')}
            className={`rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer flex items-center gap-1.5 ${
              selectedCategory === 'commercial'
                ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                : 'bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300'
            }`}
          >
            <Building2 className="h-3.5 w-3.5" />
            Office & Business
          </button>
          <button
            onClick={() => setSelectedCategory('safety')}
            className={`rounded-full px-4 py-2.5 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer flex items-center gap-1.5 ${
              selectedCategory === 'safety'
                ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                : 'bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300'
            }`}
          >
            <ShieldCheck className="h-3.5 w-3.5" />
            Safety & Insurance
          </button>
        </div>

        {/* Dynamic Accordion list with beautiful design animations */}
        <div className="space-y-4" id="faq-accordions-container">
          {filteredFAQs.length === 0 ? (
            <div className="p-16 border-2 border-dashed border-zinc-200 rounded-[30px] text-center space-y-4" id="faq-empty-state">
              <div className="h-12 w-12 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center text-[#E53935] mx-auto">
                <Info className="h-6 w-6" />
              </div>
              <div className="space-y-1">
                <h3 className="font-sans text-sm font-black text-slate-950 uppercase m-0">No matching questions found</h3>
                <p className="text-xs text-slate-500 font-semibold leading-relaxed">Try typing a simplified query (e.g. "quote", "insurance") or clearing the search filter.</p>
              </div>
              <button 
                onClick={() => { setSearchQuery(''); setSelectedCategory('all'); }}
                className="rounded-full bg-slate-950 hover:bg-slate-800 text-white font-sans text-[10px] font-black uppercase tracking-widest py-3 px-6 mt-2 cursor-pointer"
              >
                Reset Help Filter
              </button>
            </div>
          ) : (
            filteredFAQs.map((faq, idx) => {
              const isOpen = openId === faq.id;
              return (
                <motion.div
                  key={faq.id}
                  initial={{ opacity: 0, y: 15 }}
                  animate={{ opacity: 1, y: 0 }}
                  transition={{ duration: 0.4, delay: idx * 0.03 }}
                  className="overflow-hidden rounded-2xl border border-zinc-200 bg-white hover:border-zinc-300 shadow-xs transition-all duration-300"
                >
                  {/* Trigger Row */}
                  <button
                    onClick={() => toggleFAQ(faq.id)}
                    aria-expanded={isOpen}
                    className="flex w-full items-center justify-between gap-4 p-6 text-left transition-colors hover:bg-slate-50/40 cursor-pointer"
                  >
                    <div className="space-y-1.5 pr-4">
                      <h3 className="text-display text-sm font-black text-slate-950 md:text-base m-0 leading-tight uppercase tracking-normal">
                        {faq.question}
                      </h3>
                    </div>
                    
                    <span className={`flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-600 border border-zinc-200 transition-all duration-300 ${
                      isOpen ? 'rotate-180 bg-[#E53935] text-white border-[#E53935]' : ''
                    }`}>
                      <ChevronDown className="h-4 w-4" />
                    </span>
                  </button>

                  {/* Expanding body with height limits */}
                  <AnimatePresence initial={false}>
                    {isOpen && (
                      <motion.div 
                        initial={{ height: 0, opacity: 0 }}
                        animate={{ height: 'auto', opacity: 1 }}
                        exit={{ height: 0, opacity: 0 }}
                        transition={{ duration: 0.25 }}
                        className="border-t border-zinc-150 overflow-hidden"
                      >
                        <div className="p-6 text-xs sm:text-sm text-slate-650 leading-relaxed font-semibold bg-slate-50/40">
                          {faq.answer}
                        </div>
                      </motion.div>
                    )}
                  </AnimatePresence>
                </motion.div>
              );
            })
          )}
        </div>

        {/* Contact Alternative card below */}
        <div className="mt-16 p-8 border border-zinc-200 bg-zinc-50 rounded-3xl text-left flex flex-col sm:flex-row items-center justify-between gap-6" id="faq-help-desk">
          <div className="space-y-1.5">
            <h2 className="font-sans text-sm font-black text-slate-950 uppercase m-0 flex items-center gap-2">
              <MessageSquare className="h-4.5 w-4.5 text-[#E53935]" />
              Still have questions about your Manchester move?
            </h2>
            <p className="text-xs text-slate-500 font-semibold leading-relaxed m-0">
              Our professional logistics coordinators are on hand directly to answer any bespoke moving requests or parking questions.
            </p>
          </div>
          <div className="flex gap-3 w-full sm:w-auto shrink-0 flex-col sm:flex-row">
            <a 
              href="tel:+447345889207"
              className="rounded-full bg-white border border-zinc-250 hover:bg-zinc-50 text-slate-800 font-sans text-xs font-black uppercase tracking-widest py-3 px-6 text-center transition-all inline-flex items-center justify-center gap-2"
            >
              <Phone className="h-4 w-4 text-[#E53935]" />
              <span>Call 07345 889207</span>
            </a>
          </div>
        </div>

        {/* PROMINENT HIGH-IMPACT ESTIMATOR BANNER */}
        <div className="mt-16 p-8 sm:p-14 border-2 border-slate-950 bg-slate-950 rounded-[36px] text-center space-y-6 relative overflow-hidden" id="faq-quote-banner">
          <div className="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.12),transparent_50%)] pointer-events-none animate-pulse" />
          
          <div className="max-w-2xl mx-auto relative z-10 space-y-4">
            <h2 className="text-display text-3xl sm:text-4xl font-black text-white uppercase tracking-tight leading-tight m-0">
              Ready to Book Your Free Quote?
            </h2>
            <p className="text-zinc-400 text-xs sm:text-sm leading-relaxed font-semibold">
              Fill in our 2-minute request form to lock in a completely fixed, transparent moving estimate for your Manchester removals slot. No hidden fees, no obligation.
            </p>
            
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
              <button
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-white hover:text-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-105"
              >
                <Truck className="h-4.5 w-4.5 animate-bounce" />
                <span>Get Free Quote</span>
              </button>
              <a
                href="tel:+447345889207"
                className="w-full sm:w-auto rounded-full border-2 border-zinc-700 bg-transparent hover:bg-zinc-800 text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 text-center transition-all inline-flex items-center justify-center gap-2 cursor-pointer"
              >
                <Phone className="h-4 w-4 text-[#E53935]" />
                <span>Contact Dispatch</span>
              </a>
            </div>
            
            <p className="text-[10px] text-slate-500 font-semibold uppercase tracking-wider">
              99.8% Punctual Delivery • Elite Packing standards • Up to £10M Insurance Included
            </p>
          </div>
        </div>

      </div>

    </div>
  );
}
