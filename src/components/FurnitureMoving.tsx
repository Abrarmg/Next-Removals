import React, { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { 
  Phone, 
  ArrowRight, 
  ChevronDown, 
  Info, 
  Armchair, 
  Sparkles,
  Bed,
  Archive,
  Utensils,
  WashingMachine,
  Monitor,
  Gem,
  Wrench,
  Sun
} from 'lucide-react';

interface FurnitureMovingProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

export default function FurnitureMoving({ onQuoteTrigger, onNavigateToSection }: FurnitureMovingProps) {
  const [openFaq, setOpenFaq] = useState<number | null>(null);

  const whatWeMove = [
    {
      title: "Sofas and armchairs",
      desc: "Including three-seaters, corner sofas, sofa beds, and recliners. We dismantle where needed to get them through tight doorways.",
      badge: "Living room",
      icon: Armchair
    },
    {
      title: "Beds and mattresses",
      desc: "Single, double, king, and super king frames. Flat-pack and divan bases, headboards, and mattress-only moves.",
      badge: "Bedrooms",
      icon: Bed
    },
    {
      title: "Wardrobes & bedroom items",
      desc: "Free-standing wardrobes, chest of drawers, bedside tables, dressing tables. Flat-pack wardrobes dismantled & reassembled.",
      badge: "Storage",
      icon: Archive
    },
    {
      title: "Dining tables and chairs",
      desc: "Extendable and fixed dining sets, kitchen tables, barstools, and benches.",
      badge: "Dining room",
      icon: Utensils
    },
    {
      title: "White goods & appliances",
      desc: "Washing machines, tumble dryers, fridges, freezers, and dishwashers moved safely with proper strapping and floor protection.",
      badge: "Kitchen",
      icon: WashingMachine
    },
    {
      title: "Desks and office setup",
      desc: "Work-from-home setups, bookcases, filing cabinets, and office chairs moved with absolute precision.",
      badge: "Home Office",
      icon: Monitor
    },
    {
      title: "Antiques & specialist",
      desc: "Fragile, valuable, or oversized items handled with extra care. We use specialist wrapping and premium blankets.",
      badge: "Fragile Care",
      icon: Gem
    },
    {
      title: "Flatpack furniture",
      desc: "Bought from IKEA or another retailer? We collect it, deliver it, and assemble it seamlessly.",
      badge: "Full Assembly",
      icon: Wrench
    },
    {
      title: "Garden & outdoor items",
      desc: "Rattan sets, garden benches, parasol bases, and outdoor storage systems safely secured.",
      badge: "Outdoor",
      icon: Sun
    }
  ];

  const faqs = [
    {
      q: "Can you move just one piece of furniture?",
      a: "Yes. Single item furniture moves are one of our most common requests. Sofa, wardrobe, bed, fridge — whatever it is. No job is too small for us."
    },
    {
      q: "Do you collect furniture from shops or private sellers?",
      a: "Yes. We collect from commercial retailers, self-storage units, private sellers, Facebook Marketplace, Gumtree, and anywhere else you've purchased furniture in Greater Manchester. Just give us the pickup details and we handle the rest."
    },
    {
      q: "Can you move furniture on the same day?",
      a: "Often, yes! We offer same day furniture moves across Manchester whenever we have vehicle and crew availability. Call us directly for rapid booking."
    },
    {
      q: "What if the furniture doesn't fit through the door?",
      a: "We assess access dimensions beforehand. If disassembly is required, our crew can handle it immediately. If there's an alternative route — like through a ground floor window or back patio entrance — we will map and execute it safely."
    },
    {
      q: "Do you protect floors and walls during the move?",
      a: "Absolutely. We lay down high-grade protective floor runners and use heavy padded furniture blankets on all items as standard. We safeguard your property just as much as your goods."
    },
    {
      q: "Is my furniture insured during the transit?",
      a: "Yes, fully. Every item we lift is covered under our goods in transit insurance and public liability policies from the second we lift it until it is perfectly placed."
    },
    {
      q: "Can you assemble my flat-pack furniture once delivered?",
      a: "Yes! Furniture assembly is available as a highly affordable add-on. Just let us know what you want assembled when you enquire, and we will build it on-site."
    }
  ];

  return (
    <div className="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="furniture-moving-page-root">
      
      {/* Design-packed blueprint background overlays */}
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.035),transparent_50%)] pointer-events-none" />
      <div className="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.015),transparent_50%)] pointer-events-none" />

      {/* Hero Breadcrumb Header block */}
      <div className="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="furniture-hero-bar">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 className="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                Furniture Moving Manchester
              </h1>
              <p className="text-sm font-semibold text-slate-500 mt-2">
                Single Items to Full Rooms, Handled with Ultimate Care & Security
              </p>
            </div>
            <div className="flex items-center gap-2.5 text-xs font-bold text-slate-500">
              <button 
                onClick={() => onNavigateToSection('home')}
                className="hover:text-[#E53935] transition-colors cursor-pointer"
              >
                Home
              </button>
              <span>/</span>
              <button 
                onClick={() => onNavigateToSection('services')}
                className="hover:text-[#E53935] transition-colors cursor-pointer"
              >
                Services
              </button>
              <span>/</span>
              <span className="text-slate-950 font-bold">Furniture Moving</span>
            </div>
          </div>
        </div>
      </div>

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        {/* Lead Split Section: Title H1 & Left Side Content / Right Image */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start mb-24" id="furniture-intro-grid">
          <div className="lg:col-span-7 space-y-6 text-left animate-fade-in">
            <span className="inline-flex h-2 w-16 rounded-full bg-[#E53935]" />
            <h2 className="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-950 leading-tight uppercase mt-0">
              Single Items to Full Rooms, Handled with Care
            </h2>

            <p className="text-base sm:text-lg text-slate-950 font-bold leading-relaxed">
              Not every move is a full house. Sometimes you just need one thing moved — a sofa that won’t fit in a car, a wardrobe that needs two people to lift, or a heavy dining table picked up from a Facebook Marketplace seller across town.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              Next Removals provides professional furniture moving services across Manchester and Greater Manchester. A trained two-man team, proper Transit van, protective furniture blankets, and full insurance coverage. Whether it’s a single antique piece or a full room shift, we look after it as if it were our own.
            </p>

            <div className="p-4 bg-zinc-50 border border-zinc-200 rounded-2xl flex items-center gap-2.5 max-w-xl text-xs font-bold text-[#E53935] select-none uppercase tracking-wider">
              <Sparkles className="h-4 w-4 text-[#E53935] shrink-0" />
              <span>Same day available on most furniture moves. No job is too small!</span>
            </div>

            <div className="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <button
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 cursor-pointer"
              >
                Get Free Quote
              </button>
              <a
                href="tel:+447345889207"
                className="w-full sm:w-auto rounded-full border border-zinc-200 bg-zinc-50 hover:bg-zinc-100 text-slate-900 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2"
              >
                <Phone className="h-4 w-4 text-[#E53935]" />
                <span>CALL US</span>
              </a>
            </div>
          </div>

          <div className="lg:col-span-5" id="furniture-hero-visual-card">
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                <img 
                  src="https://i.ibb.co/qF3b2Qwk/12404.jpg" 
                  alt="Professional movers wrapping and loading expensive furniture into modern transit van in Manchester" 
                  title="Professional Furniture Moving Service - Next Removals"
                  loading="lazy"
                  width="500"
                  height="375"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
                <div className="absolute top-4 left-4 bg-slate-950 text-white font-sans text-[9px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none">
                  FURNITURE SPECIALISTS
                </div>
              </div>
            </div>
          </div>
        </div>

        {/* What We Move Grid Section */}
        <div className="py-20 border-t border-zinc-200 mb-24 relative" id="what-we-move-section">
          {/* Subtle design grid pattern behind this section */}
          <div className="absolute inset-0 bg-[linear-gradient(to_bottom,transparent,rgba(229,57,53,0.01),transparent)] pointer-events-none" />

          <div className="max-w-3xl text-left mb-16 relative">
            <span className="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100/60 px-3 py-1 rounded-full inline-block mb-3.5 select-none">
              MANCHESTER CARGO RANGE
            </span>
            <h2 className="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-950 uppercase tracking-tight mt-0">
              What We Move
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2 uppercase tracking-wide">
              We move all types of furniture across Manchester — from single star items to complete room sets.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 text-left relative z-10">
            {whatWeMove.map((item, idx) => {
              const IconComp = item.icon;
              return (
                <div 
                  key={idx} 
                  className="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/50 hover:shadow-xl hover:shadow-red-500/5 transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[220px]"
                >
                  {/* Absolute watermark number card backdrop */}
                  <span className="text-7xl text-slate-200/25 group-hover:text-red-500/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">
                    {String(idx + 1).padStart(2, '0')}
                  </span>

                  <div className="space-y-4">
                    <div className="flex items-center justify-between">
                      {/* Premium Circle Icon Holder */}
                      <div className="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-sm group-hover:shadow-md group-hover:shadow-red-500/15 duration-300 transition-all transform group-hover:scale-105">
                        <IconComp className="h-5 w-5 stroke-[2] shrink-0" />
                      </div>

                      {/* Pill Badge */}
                      <span className="text-[9px] font-mono font-black text-[#E53935] uppercase tracking-widest px-3 py-1.5 rounded-full bg-red-50 border border-red-100/40 shadow-sm group-hover:bg-red-100 duration-300 transition-colors">
                        {item.badge}
                      </span>
                    </div>

                    <div className="space-y-2">
                      <h3 className="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight leading-normal group-hover:text-red-700 transition-colors">
                        {item.title}
                      </h3>
                      <p className="text-xs text-slate-600 font-semibold leading-relaxed max-w-[90%]">
                        {item.desc}
                      </p>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>

          <div className="mt-10 p-5 bg-zinc-50 border border-zinc-200 rounded-2xl inline-flex items-center gap-3 text-xs text-slate-600 text-left font-semibold relative z-10 max-w-4xl shadow-sm">
            <div className="h-7 w-7 rounded-lg bg-red-50 border border-red-100 flex items-center justify-center shrink-0">
              <Info className="h-4 w-4 text-[#E53935]" />
            </div>
            <p className="leading-relaxed">
              If it’s furniture and it’s in Manchester, we can move it. If you’re not sure of layout/sizes,{" "}
              <strong 
                className="text-slate-950 hover:text-[#E53935] underline cursor-pointer transition-colors" 
                onClick={onQuoteTrigger}
              >
                just ask for a free query response!
              </strong>
            </p>
          </div>
        </div>

        {/* Pricing Estimate Widget */}
        <div className="p-8 sm:p-12 border border-zinc-200 rounded-3xl bg-zinc-50 mb-24 text-left" id="pricing-cost-block">
          <div className="max-w-2xl text-left space-y-4 mb-8">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              How Much Does Furniture Moving Cost in Manchester?
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed">
              The cost depends on what you need moved, how far it needs to travel, and whether there are any access challenges — such as flights of stairs, no lift, or restricted parking.
            </p>
          </div>

          <div className="flex flex-col sm:flex-row items-center gap-6 justify-between border-t border-zinc-200 pt-8">
            <div className="space-y-1">
              <span className="text-[9px] uppercase tracking-widest text-[#E53935] font-mono font-black block">Flexible Booking Rates</span>
              <p className="text-xl font-black text-slate-950 uppercase">Transparent Single Item to Full Room Quotes</p>
            </div>
            <div className="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
              <button 
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all cursor-pointer shadow-md"
              >
                Get Free Quote
              </button>
            </div>
          </div>
        </div>

        {/* Regional Geographic Coverage block */}
        <div className="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="furniture-areas-coverage">
          <h2 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0">
            Areas We Cover
          </h2>
          <p className="text-xs sm:text-sm text-slate-500 font-black leading-relaxed mt-2 mb-8 uppercase tracking-wide">
            We move furniture and heavy items safely across Manchester and Greater Manchester, including:
          </p>

          <div className="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-3 select-none">
            {[
              'Manchester Centre', 'Salford', 'Stockport', 'Trafford', 'Oldham', 
              'Bolton', 'Rochdale', 'Bury', 'Wigan', 'Tameside', 'Altrincham', 
              'Chorlton', 'Didsbury', 'Fallowfield', 'Ancoats', 'Sale', 'Stretford', 
              'Eccles', 'Withington'
            ].map((area, key) => (
              <div 
                key={key} 
                className="p-3 text-[10px] font-black uppercase text-slate-700 bg-zinc-50 border border-zinc-200 hover:border-[#E53935]/45 hover:bg-white rounded-xl transition-all cursor-default text-center"
              >
                {area}
              </div>
            ))}
          </div>

          <div className="mt-8 text-xs text-slate-500 font-semibold pl-1.5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <p>We also collect and deliver furniture on longer distances across the wider North West — Preston, Liverpool, and beyond.</p>
            <button
              onClick={() => onNavigateToSection('areas-covered')}
              className="inline-flex items-center gap-1 text-xs font-black uppercase tracking-widest text-[#E53935] hover:text-red-700 whitespace-nowrap cursor-pointer shrink-0"
            >
              <span>View General Area Maps</span>
              <ArrowRight className="h-4 w-4" />
            </button>
          </div>
        </div>

        {/* FAQ Area */}
        <div className="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="furniture-faqs-section">
          <div className="max-w-2xl text-left mb-10">
            <h2 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0">
              Frequently Asked Questions — Furniture Moving Manchester
            </h2>
          </div>

          <div className="space-y-4">
            {faqs.map((faq, idx) => {
              const isOpen = openFaq === idx;

              return (
                <div 
                  key={idx}
                  className="border-b border-zinc-200 pb-4 last:border-0 last:pb-0"
                >
                  <button
                    onClick={() => setOpenFaq(isOpen ? null : idx)}
                    className="w-full flex items-center justify-between text-left py-3 focus:outline-none cursor-pointer group"
                  >
                    <span className="font-sans text-xs sm:text-sm font-black uppercase tracking-tight text-slate-950 group-hover:text-[#E53935] transition-colors leading-normal flex gap-3 pr-4">
                      <span className="text-[#E53935] font-mono">Q{idx + 1}:</span>
                      <span>{faq.q}</span>
                    </span>
                    <ChevronDown className={`h-4.5 w-4.5 text-zinc-500 group-hover:text-[#E53935] shrink-0 transition-transform duration-300 ${isOpen ? 'rotate-180' : ''}`} />
                  </button>

                  <AnimatePresence initial={false}>
                    {isOpen && (
                      <motion.div
                        initial={{ height: 0, opacity: 0 }}
                        animate={{ height: "auto", opacity: 1 }}
                        exit={{ height: 0, opacity: 0 }}
                        transition={{ duration: 0.25, ease: "easeInOut" }}
                        className="overflow-hidden"
                      >
                        <div className="pt-2 pb-3 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed pl-7 max-w-3xl">
                          {faq.a}
                        </div>
                      </motion.div>
                    )}
                  </AnimatePresence>
                </div>
              );
            })}
          </div>
        </div>

        {/* Closing CTA */}
        <div className="p-10 sm:p-14 lg:p-16 rounded-3xl bg-slate-950 text-white relative overflow-hidden text-center" id="furniture-closing-cta">
          <div className="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.025)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.025)_1px,transparent_1px)] bg-[size:16px_16px] pointer-events-none" />
          <div className="absolute h-96 w-96 -top-48 -right-48 rounded-full bg-[#E53935]/5 blur-3xl pointer-events-none" />
          
          <div className="relative z-10 max-w-2xl mx-auto space-y-6">
            <h2 className="text-display text-2xl sm:text-3xl lg:text-[38px] font-black text-white uppercase tracking-tight leading-none mt-0">
              Need Furniture Moved in Manchester? Get a Quote Today
            </h2>
            <p className="text-zinc-400 text-xs sm:text-sm font-semibold leading-relaxed max-w-lg mx-auto">
              One item or a whole room — we move it carefully, protect it properly, and get it exactly where you need it. Fixed price, fully insured, same day often available.
            </p>

            <div className="flex flex-col sm:flex-row justify-center items-center gap-4 pt-4">
              <button
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 cursor-pointer"
              >
                Get Free Quote
              </button>
              <a
                href="tel:+447345889207"
                className="w-full sm:w-auto rounded-full border border-zinc-700 bg-slate-900 hover:bg-slate-800 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2"
              >
                <Phone className="h-4 w-4 text-[#E53935]" />
                <span>CALL US</span>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  );
}
