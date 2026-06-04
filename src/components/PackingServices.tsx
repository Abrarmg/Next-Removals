import React, { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { 
  Phone, 
  ArrowRight, 
  Check, 
  ChevronDown, 
  Info, 
  Package,
  ShieldAlert,
  ShieldCheck,
  Zap,
  Box,
  Truck,
  Layers,
  Sparkles,
  HelpCircle
} from 'lucide-react';

interface PackingServicesProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

export default function PackingServices({ onQuoteTrigger, onNavigateToSection }: PackingServicesProps) {
  const [openFaq, setOpenFaq] = useState<number | null>(null);

  const packingLevels = [
    {
      title: "Full Packing Service",
      subtitle: "Effortless, seamless moving day experience",
      price: "From £249",
      desc: "We pack everything. Every room, every shelf, every drawer. You carry on with your day while our team works through your home methodically. We label every box clearly by room so unpacking at the other end is straightforward. This is the option if you want moving day to feel effortless."
    },
    {
      title: "Part Packing Service",
      subtitle: "A balanced blend of saving money & structural safety",
      price: "From £149",
      desc: "You handle the easy stuff — clothes, books, bedding — and we take care of the items that need proper attention. Kitchen contents, glassware, china, artwork, electronics. The things that are most likely to get damaged if they're not packed correctly. A popular choice that saves money while protecting what matters most."
    },
    {
      title: "Fragile-Only Packing",
      subtitle: "Dedicated security for your delicate valuables",
      price: "From £99",
      desc: "Just the breakables. We come in and wrap and pack everything fragile — ornaments, wine glasses, mirrors, picture frames — and leave everything else for you. Ideal if you're mostly packed but worried about the delicate items."
    },
    {
      title: "Packing Materials Supply",
      subtitle: "Premium industry-grade moving supplies delivered hot",
      price: "Ask for quote",
      desc: "Prefer to pack yourself? We supply professional-grade boxes, bubble wrap, packing paper, and tape — delivered directly to your door before your move."
    }
  ];

  const whatWePack = [
    {
      item: "Kitchen and Glassware",
      detail: "Glasses and crockery get individually wrapped in packing paper and cushioned in double-walled boxes. Plates are packed vertically, not flat.",
      tip: "Vertically supported plates distributes impact better than flat-stacking."
    },
    {
      item: "Fragile Ornaments and Artwork",
      detail: "Wrapped in bubble wrap, boxed securely, clearly labelled FRAGILE. Nothing loose, nothing rattling.",
      tip: "We use thick-grade paper lining to fill empty spaces."
    },
    {
      item: "Electronics",
      detail: "Screens and devices wrapped in anti-static bubble wrap. Where original boxes are unavailable, we use purpose-sized cartons.",
      tip: "Static discharges can damage high-end components in transit."
    },
    {
      item: "Clothing and Soft Furnishings",
      detail: "Wardrobe boxes for hanging clothes so they travel wrinkle-free. Bedding in large, sealed bags.",
      tip: "We seal fabrics to block outer storage dust."
    },
    {
      item: "Furniture Protection",
      detail: "Wrapped in furniture blankets before it moves. Flat-pack items dismantled and re-wrapped for transit if needed.",
      tip: "Blanket wrapping prevents cosmetic frame chipping."
    },
    {
      item: "Books and Heavy Items",
      detail: "Small, sturdy boxes only. Properly filled and sealed to prevent collapse.",
      tip: "Never overfill large cartons with heavy paperbacks."
    }
  ];

  const selfPackingRisks = [
    { text: "Boxes too heavy to lift safely" },
    { text: "Fragile items packed flat or without enough cushioning" },
    { text: "Unlabelled boxes that make unpacking a nightmare" },
    { text: "Items that should be dismantled left assembled — and damaged in transit" },
    { text: "Running out of materials on the night before the move" }
  ];

  const faqs = [
    {
      q: "How long does professional packing take?",
      a: "It depends on the size of your home and what we're packing. A full pack of a 2-bedroom home takes approximately 4 hours with our team. A 3-bedroom takes around 6 to 7 hours. A 4-bedroom home typically requires a full day. We'll schedule packing the day before your move where possible so moving day itself runs smoothly."
    },
    {
      q: "Do I need to be home while you pack?",
      a: "Someone needs to let us in and be available to answer any questions. You don't need to supervise the whole process — many customers carry on working or take the kids out while we pack. We'll check in if anything needs a decision."
    },
    {
      q: "What do I need to do before the packing team arrives?",
      a: "Not much. We recommend going through your home beforehand and removing anything you don't want packed — items going to charity, things you're selling, anything you plan to take personally. Clear the decks and we'll handle the rest."
    },
    {
      q: "Will my items be covered by insurance if you pack them?",
      a: "Yes. Items professionally packed by our team are covered under our goods in transit insurance. This is one of the key advantages of using a professional packing service over packing yourself."
    },
    {
      q: "Can you also unpack at the other end?",
      a: "Yes. We offer an unpacking service where we empty boxes, arrange items on flat surfaces, and remove all packing materials. It means you walk into a home that's already taking shape rather than a sea of boxes. Ask about this when you request your quote."
    },
    {
      q: "Do you supply boxes if I want to pack myself?",
      a: "Yes. We supply professional-grade moving boxes in various sizes, plus bubble wrap, packing paper, tape, and wardrobe boxes. Delivered to you before your move date."
    }
  ];

  const relatedServices = [
    { title: "House Removals", link: "house-removals", desc: "Full house moves handled from start to finish." },
    { title: "Same Day Removals", link: "same-day-removals", desc: "Urgent or last-minute moves across Manchester." },
    { title: "Man & Van", link: "man-and-van", desc: "Smaller moves and single-item collections." },
    { title: "Furniture Moving", link: "furniture-moving", desc: "Moving one piece or a full room." },
    { title: "Commercial Moving", link: "commercial-moving", desc: "Office and business relocations." }
  ];

  return (
    <div className="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="packing-services-page-root">
      
      {/* Background radial overlays */}
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.02),transparent_50%)] pointer-events-none" />
      <div className="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.01),transparent_50%)] pointer-events-none" />

      {/* Hero Breadcrumb Area */}
      <div className="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="service-hero-bar">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 className="text-display text-2xl sm:text-3xl md:text-[40px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                Packing Services Manchester
              </h1>
              <p className="text-sm font-semibold text-slate-500 mt-2">
                Professional, Fully Insured Residential Packing Specialists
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
              <span className="text-slate-950">Packing Services</span>
            </div>
          </div>
        </div>
      </div>

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        {/* H1 Heading Block & Content */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start mb-24" id="service-intro-grid">
          
          <div className="lg:col-span-7 space-y-6 text-left">
            <h2 className="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-tight uppercase">
              Professional, Fully Insured House Packing
            </h2>

            <div className="h-1 bg-[#E53935] w-20 rounded-full animate-pulse" />

             <p className="text-base sm:text-lg text-slate-900 font-bold leading-relaxed">
              Packing is the part most people dread. It takes far longer than you expect, one wrong box means broken plates, and it has to happen while you're still living in the house.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              Our professional packing service takes all of that off your plate. Next Removals provides full and partial packing services across Manchester and Greater Manchester. We bring everything — the boxes, the bubble wrap, the tape, the paper — and we pack your home properly so nothing gets damaged when we execute your <button onClick={() => onNavigateToSection('house-removals')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">house removals in Manchester</button>.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed">
              Add packing to your removal booking or book it as a standalone service. If you're currently preparing for a move, check out our full list of <button onClick={() => onNavigateToSection('areas-covered')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">areas we serve</button>. To keep your mail organized during the move, we also suggest setting up the <a href="https://www.royalmail.com/personal/receiving-mail/redirection" target="_blank" rel="noopener noreferrer" className="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5">Royal Mail Change of Address redirection service</a> prior to your moving day.
            </p>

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
                <span>Call +44 7345 889207</span>
              </a>
            </div>
          </div>

          {/* High Context Visual Column */}
          <div className="lg:col-span-5" id="service-side-card">
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                <img 
                  src="https://i.ibb.co/sd1qywtN/18194.jpg" 
                  alt="Stack of cardboard moving boxes professionally packed and taped for Manchester residential moves" 
                  title="Professional Packing and Secure Storage Boxes - Next Removals"
                  loading="lazy"
                  width="500"
                  height="375"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
                <div className="absolute top-4 left-4 bg-slate-950/85 text-white font-sans text-[9px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none">
                  MANCHESTER SERVICE
                </div>
              </div>
            </div>
          </div>
        </div>

        {/* Packing Service Levels Grid */}
        <div className="py-16 border-t border-zinc-200 mb-24" id="packing-options-section">
          <div className="max-w-3xl text-left mb-12">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              Our Packing Service Options
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2.5">
              We offer three levels of packing service depending on how much help you need, plus a standalone materials supply option.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
            {packingLevels.map((lvl, index) => (
              <div 
                key={index}
                className="p-6 sm:p-8 rounded-3xl border border-zinc-200 bg-white hover:border-[#E53935]/60 hover:shadow-md transition-all duration-300 flex flex-col justify-between"
              >
                <div className="space-y-4">
                  <div className="flex items-start justify-between">
                    <div>
                      <h3 className="font-sans text-lg sm:text-xl font-black text-slate-950 uppercase leading-tight">
                        {lvl.title}
                      </h3>
                      <p className="text-xs text-[#E53935] font-black tracking-wide uppercase mt-1">
                        {lvl.subtitle}
                      </p>
                    </div>
                    <span className="text-xs font-mono font-bold bg-zinc-100 text-slate-900 px-3 py-1.5 rounded-lg shrink-0">
                      {lvl.price}
                    </span>
                  </div>
                  <p className="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">
                    {lvl.desc}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* What We Pack and How Section */}
        <div className="mb-24 py-16 border-t border-zinc-200 text-left" id="what-we-pack-section">
          <div className="max-w-3xl mb-12">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              What We Pack and How We Do It
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2.5">
              Our team is trained in professional packing methods. That means more than putting things in boxes.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {whatWePack.map((item, idx) => (
              <div key={idx} className="p-6 rounded-2xl bg-zinc-50 border border-zinc-200 space-y-4 flex flex-col justify-between">
                <div className="space-y-2">
                  <span className="text-[10px] font-mono font-black text-zinc-400 uppercase tracking-widest block">
                    MODULE 0{idx + 1}
                  </span>
                  <h3 className="font-sans text-sm font-black text-slate-950 uppercase tracking-tight leading-snug">
                    {item.item}
                  </h3>
                  <p className="text-xs text-slate-600 font-semibold leading-relaxed">
                    {item.detail}
                  </p>
                </div>
                <div className="pt-3 border-t border-zinc-200/60 flex items-start gap-1.5 text-[10px] text-zinc-500 font-bold italic">
                  <Info className="h-3.5 w-3.5 text-[#E53935] shrink-0 mt-0.5" />
                  <span>{item.tip}</span>
                </div>
              </div>
            ))}
          </div>
          <p className="mt-8 text-xs text-slate-500 font-semibold max-w-2xl text-left bg-zinc-50 border border-zinc-200 p-4 rounded-xl leading-relaxed">
            Every box we pack gets labelled with its contents and its destination room. That makes the unpack at your new home far faster and less chaotic.
          </p>
        </div>

        {/* Pricing Cost Detail section */}
        <div className="max-w-4xl mx-auto mb-24 py-16 border-t border-b border-zinc-200 text-left" id="packing-pricing-section">
          <div className="space-y-6">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              How Much Does a Packing Service Cost in Manchester?
            </h2>
            <p className="text-slate-600 text-sm leading-relaxed font-semibold">
              Packing is charged in addition to your removal. The cost depends on the size of your home and which level of packing you choose.
            </p>
            <div className="space-y-4">
              <div className="flex items-start gap-3">
                <div className="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                  <Check className="h-4 w-4 stroke-[3]" />
                </div>
                <p className="text-xs sm:text-sm text-slate-700 font-semibold">
                  <strong>All materials included:</strong> There are no separate charges for boxes, tape, or bubble wrap — it's all in your quote.
                </p>
              </div>
              <div className="flex items-start gap-3">
                <div className="p-1.5 rounded-full bg-red-50 text-[#E53935] shrink-0 mt-0.5">
                  <Check className="h-4 w-4 stroke-[3]" />
                </div>
                <p className="text-xs sm:text-sm text-slate-700 font-semibold">
                  <strong>Locked-in upfront rate:</strong> We give you a fixed price before we start, so you know exactly what you're paying.
                </p>
              </div>
            </div>

            <div className="pt-4">
              <button 
                onClick={onQuoteTrigger}
                className="rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 cursor-pointer"
              >
                Get Free Quote
              </button>
            </div>
          </div>
        </div>

        {/* Why Professional Packing is Worth It Section */}
        <div className="mb-24 py-16 text-left" id="service-value-section">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div className="lg:col-span-7 space-y-6">
              <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
                Why Professional Packing is Worth It
              </h2>
              
              <div className="h-1 bg-[#E53935] w-20 rounded-full" />

              <p className="text-slate-700 text-sm sm:text-base font-semibold leading-relaxed">
                Most people underestimate how long packing takes. A three-bedroom house can take 15 to 20 hours to pack properly if you're doing it yourself — spread across evenings and weekends while you're still living in it.
              </p>

              <p className="text-slate-600 text-sm leading-relaxed">
                Our professional team can pack the same home in a fraction of the time. And because we do this every day, we pack more securely than most people would themselves.
              </p>

              <p className="text-slate-600 text-sm leading-relaxed">
                There's also an insurance angle worth knowing: if items are professionally packed by the removal company, they're covered under our goods in transit insurance. If you pack your own items and something breaks, that coverage can be limited. Packing with us gives your belongings proper protection from start to finish.
              </p>
            </div>

            <div className="lg:col-span-5 bg-[#E53935]/5 border border-red-150 rounded-3xl p-6 sm:p-8 text-left space-y-6">
              <h3 className="font-sans text-sm font-black text-slate-950 uppercase tracking-tight flex items-center gap-2">
                <ShieldAlert className="h-5 w-5 text-[#E53935]" />
                Risks of Self-Packing
              </h3>
              <p className="text-xs text-slate-600 font-semibold leading-relaxed">
                A few other things that are easy to get wrong when packing yourself, completely avoided by choosing our professional pack team:
              </p>
              <ul className="space-y-3 font-semibold text-xs text-slate-700">
                {selfPackingRisks.map((risk, idx) => (
                  <li key={idx} className="flex items-start gap-2.5">
                    <span className="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E53935] text-white text-[9px] font-black">
                      {idx + 1}
                    </span>
                    <span className="leading-normal">{risk.text}</span>
                  </li>
                ))}
              </ul>
            </div>
          </div>
        </div>

        {/* Regional Coverage section */}
        <div className="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="packing-coverage-section">
          <h2 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0">
            Areas We Cover for Professional Packing
          </h2>
          <p className="text-xs sm:text-sm text-slate-500 font-black leading-relaxed mt-2.5 max-w-2xl mb-8">
            We provide packing services across Manchester and Greater Manchester, including:
          </p>

          <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 select-none">
            {['Manchester', 'Salford', 'Stockport', 'Trafford', 'Oldham', 'Bolton', 'Rochdale', 'Bury', 'Wigan', 'Tameside', 'Altrincham', 'Chorlton', 'Didsbury', 'Fallowfield', 'Ancoats', 'Sale', 'Stretford'].map((area, key) => (
              <div 
                key={key} 
                className="p-3 text-xs font-black uppercase text-slate-700 bg-zinc-50 border border-zinc-200 hover:border-[#E53935]/40 hover:bg-white rounded-xl transition-all cursor-default text-center"
              >
                {area}
              </div>
            ))}
          </div>

          <div className="mt-8 pt-6 border-t border-zinc-200 text-left">
            <button 
              onClick={() => onNavigateToSection('areas-covered')}
              className="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-[#E53935] hover:text-red-700 transition-colors cursor-pointer"
            >
              <span>View All Greater Manchester Coverage</span>
              <ArrowRight className="h-4 w-4" />
            </button>
          </div>
        </div>

        {/* Related Services links */}
        <div className="mb-24 text-left" id="service-related-packing">
          <h2 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0 mb-8">
            Related Removals Services
          </h2>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {relatedServices.map((el, i) => (
              <button 
                key={i} 
                onClick={() => onNavigateToSection(el.link)}
                className="p-6 text-left border border-zinc-200 hover:border-[#E53935] duration-250 transition-colors rounded-2xl group cursor-pointer w-full bg-white flex flex-col justify-between items-start gap-4"
              >
                <div className="space-y-1.5">
                  <h3 className="font-sans text-xs font-black uppercase tracking-wider text-slate-950 group-hover:text-[#E53935] transition-colors">
                    {el.title}
                  </h3>
                  <p className="text-xs text-slate-500 font-semibold">
                    {el.desc}
                  </p>
                </div>
                <div className="inline-flex items-center gap-1.5 text-[10px] font-black uppercase text-slate-950 group-hover:text-[#E53935]">
                  <span>View Details</span>
                  <ArrowRight className="h-3 w-3 group-hover:translate-x-1 duration-200 transition-transform" />
                </div>
              </button>
            ))}
          </div>
        </div>

        {/* FAQ Accordions for Packing */}
        <div className="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="packing-service-faqs">
          <div className="max-w-2xl text-left mb-10">
            <h2 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0">
              Frequently Asked Questions — Packing Services Manchester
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

        {/* High-end pro custom final CTA banner */}
        <div className="p-10 sm:p-14 lg:p-16 rounded-3xl bg-slate-950 text-white relative overflow-hidden text-center" id="packing-closing-cta">
          {/* Blueprint logistics grid background decoration */}
          <div className="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:16px_16px] pointer-events-none" />
          <div className="absolute h-96 w-96 -top-48 -right-48 rounded-full bg-[#E53935]/5 blur-3xl pointer-events-none" />
          
          <div className="relative z-10 max-w-2xl mx-auto space-y-6">
            <h2 className="text-display text-2xl sm:text-3xl lg:text-[38px] font-black text-white uppercase tracking-tight leading-none mt-0">
              Book Your Manchester Packing Service Today
            </h2>
            <p className="text-zinc-400 text-xs sm:text-sm font-semibold leading-relaxed max-w-lg mx-auto">
              Stop dreading the boxes. Our professional packing team will take care of it — properly, quickly, and with everything included in one fixed price. Get your free quote today. Same day available on some bookings.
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
                <span>Call Now (+44 7345 889207)</span>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  );
}
