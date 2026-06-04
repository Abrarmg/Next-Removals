import React, { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { 
  Phone, 
  ArrowRight, 
  Check, 
  ChevronDown, 
  Info, 
  Briefcase, 
  Calendar, 
  FileText, 
  Layers, 
  Locate, 
  Monitor, 
  ShieldCheck, 
  Smartphone, 
  Undo2, 
  Users, 
  Sparkles, 
  Building2, 
  Lock, 
  ArrowUpRight 
} from 'lucide-react';

interface CommercialMovingProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

export default function CommercialMoving({ onQuoteTrigger, onNavigateToSection }: CommercialMovingProps) {
  const [openFaq, setOpenFaq] = useState<number | null>(null);

  const whatWeHandle = [
    {
      title: "Office Removals",
      desc: "Full office relocations of any size. Desks, chairs, filing cabinets, IT equipment, server hardware, meeting room furniture — all moved carefully, labelled, and set up in your new space ready to go.",
      badge: "Scale agnostic"
    },
    {
      title: "Retail and Shop Moves",
      desc: "Moving a retail unit, shop, or showroom across Manchester. We understand the urgency of getting you trading again and work to your timeline.",
      badge: "Zero friction"
    },
    {
      title: "Warehouse and Industrial Moves",
      desc: "Racking, heavy equipment, workshop machinery, and stock. Larger commercial moves handled with the right vehicles and crew.",
      badge: "Heavy transit"
    },
    {
      title: "IT and Equipment Relocation",
      desc: "Computers, monitors, printers, and server equipment handled with care. We use anti-static wrapping and padded transport crates for sensitive hardware.",
      badge: "Critical tech"
    },
    {
      title: "Internal Office Moves",
      desc: "Not moving premises — just reconfiguring? We can move furniture and equipment between floors or between rooms within your existing building.",
      badge: "In-house shift"
    },
    {
      title: "Out-of-Hours and Weekend Moves",
      desc: "We carry out office moves overnight, at weekends, and on bank holidays so your team walks in Monday morning and gets straight to work.",
      badge: "Anti-disruption"
    }
  ];

  const whyBusinessesChooseUs = [
    {
      title: "We work around your hours",
      desc: "Evening, overnight, weekend, and bank holiday moves are standard for us. Your staff shouldn't arrive Monday to a half-moved office."
    },
    {
      title: "We understand IT moves",
      desc: "Computers, monitors, and server hardware need more than bubble wrap. We use anti-static packaging and padded transport crates, and we coordinate with your IT team."
    },
    {
      title: "Fixed, written quotes",
      desc: "No hourly rates that inflate when the job takes longer than expected. You get a fixed price before the move, and that's what you pay."
    },
    {
      title: "Fully insured on every job",
      desc: "Goods in transit insurance and public liability cover on all commercial moves. Your equipment and your premises are protected."
    },
    {
      title: "No subcontractors",
      desc: "Our team, every time. Not agency staff brought in for the day. People who know how to handle an office move properly."
    },
    {
      title: "Discreet and professional",
      desc: "We understand that some business moves are commercially sensitive. Our team is briefed accordingly and conducts every move professionally."
    }
  ];

  const faqs = [
    {
      q: "Can you move our office over a weekend so we don't lose working days?",
      a: "Yes. Weekend and out-of-hours moves are one of our most common commercial requests. We carry out the full move on Saturday and Sunday so your team arrives Monday morning to a fully operational office."
    },
    {
      q: "How far in advance should we book an office move?",
      a: "For most office moves, 4 to 6 weeks ahead gives us enough time to plan properly. For larger or more complex relocations — multiple floors, server rooms, large teams — 8 to 12 weeks is better. Contact us as soon as you have a confirmed move date."
    },
    {
      q: "Do you pack the office as well as move it?",
      a: "Yes. We can handle the full pack, or supply labelled crates for your staff to pack their own desk contents. We take care of all furniture, IT equipment, and shared spaces ourselves."
    },
    {
      q: "Can you dismantle and reassemble office furniture?",
      a: "Yes. Desks, workstations, shelving units, and modular furniture are all dismantled by our team before the move and reassembled in the new space."
    },
    {
      q: "Is our office equipment covered by insurance during the move?",
      a: "Yes. All commercial moves are covered by our goods in transit insurance and public liability cover. We can provide details of cover when you request your quote."
    },
    {
      q: "We're moving sensitive documents and confidential files. How do you handle these?",
      a: "Confidential documents are transported in sealed, labelled security boxes and handled only by our crew. We can also arrange shredding for any documents you want to dispose of before the move."
    },
    {
      q: "Can you move us if we only have a few days' notice?",
      a: "We'll do our best. Short-notice commercial moves are harder to plan well, but if we have availability we'll make it work. Call us directly so we can assess what's possible."
    }
  ];

  return (
    <div className="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="commercial-moving-page-root">
      
      {/* Design-packed subtle blueprint background overlays */}
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none" />
      <div className="absolute bottom-1/3 right-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.01),transparent_50%)] pointer-events-none" />

      {/* Hero Breadcrumb Header block */}
      <div className="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="commercial-hero-bar">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 className="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                Commercial Moving Manchester
              </h1>
              <p className="text-sm font-semibold text-slate-500 mt-2">
                Office Relocations & Commercial Fleet Transit mapped with precision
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
              <span className="text-slate-950">Commercial Moving</span>
            </div>
          </div>
        </div>
      </div>

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        {/* Lead Split Section: Title H1 & Interactive Side Card */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start mb-24" id="commercial-intro-grid">
          <div className="lg:col-span-7 space-y-6 text-left">
            <span className="inline-flex h-2 w-16 rounded-full bg-[#E53935]" />
            <h2 className="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-950 leading-tight uppercase mt-0">
              Office Removals with Minimal Downtime
            </h2>

            <p className="text-base sm:text-lg text-slate-900 font-bold leading-relaxed">
              When your business moves, every hour of downtime costs money. That’s the part most removal companies don’t really understand — but it’s the first thing we think about.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              Next Removals provides commercial moving and office relocation services across Manchester and Greater Manchester. We work around your business hours, move over weekends where needed, and get your office operational in its new space as quickly as possible. To make sure all your delicate equipment and archives are secure, you can combine this with our <button onClick={() => onNavigateToSection('packing-services')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">professional packing service Manchester</button>. If you're relocating a corporate outpost across Greater Manchester boroughs, check our active <button onClick={() => onNavigateToSection('areas-covered')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">areas we cover</button>.
            </p>

            <p className="text-slate-600 text-sm leading-relaxed">
              Whether you’re relocating a small team of 5 or a multi-floor office, we plan every stage around your schedule — not ours. We strictly adhere to corporate safety rules and encourage businesses to brief staff on the <a href="https://www.hse.gov.uk/pubns/indg143.pdf" target="_blank" rel="noopener noreferrer" className="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5">HSE guidelines on safe manual handling at work</a> during moving preparations.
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
                <span>CALL US</span>
              </a>
            </div>
          </div>

          <div className="lg:col-span-5" id="commercial-hero-visual-card">
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                <img 
                  src="https://i.ibb.co/Y75bs8gx/66036.jpg" 
                  alt="Professional loaders relocating furniture and desktop IT equipment for corporate office move in Manchester" 
                  title="Commercial Office Moving Service - Next Removals"
                  loading="lazy"
                  width="500"
                  height="375"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
                <div className="absolute top-4 left-4 bg-[#E53935] text-white font-sans text-[9px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none">
                  LTD REMOVAL BUSINESS
                </div>
              </div>
            </div>
          </div>
        </div>

        {/* What We Handle Section */}
        <div className="py-16 border-t border-zinc-200 mb-24" id="what-we-handle-section">
          <div className="max-w-3xl text-left mb-12">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              What We Handle
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2">
              We carry out a full range of commercial and office removal services across the North West.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left">
            {whatWeHandle.map((h, i) => (
              <div 
                key={i} 
                className="p-6 rounded-2xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between"
              >
                <div className="space-y-3">
                  <div className="flex items-center justify-between">
                    <span className="text-[9px] font-mono font-black text-zinc-400 uppercase tracking-wider block">
                      OPERATION 0{i + 1}
                    </span>
                    <span className="text-[9px] font-mono font-black text-slate-950 uppercase tracking-wider px-2 py-0.5 roundedbg-zinc-100 border border-zinc-200">
                      {h.badge}
                    </span>
                  </div>
                  <h3 className="font-sans text-sm font-black text-slate-950 uppercase tracking-tight leading-snug">
                    {h.title}
                  </h3>
                  <p className="text-xs text-slate-600 font-semibold leading-relaxed">
                    {h.desc}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Why Businesses Select Us Grid */}
        <div className="py-16 border-t border-zinc-200 mb-24 text-left" id="corporate-benefits-section">
          <div className="max-w-3xl mb-12">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              Why Businesses in Manchester Choose Next Removals
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2">
              We focus on structure, asset security, and timeline precision.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {whyBusinessesChooseUs.map((benefit, bIdx) => (
              <div 
                key={bIdx}
                className="p-6 rounded-2xl border border-zinc-200 hover:border-[#E53935]/40 transition-all space-y-4"
              >
                <div className="h-9 w-9 rounded-xl bg-red-50 text-[#E53935] flex items-center justify-center">
                  <ShieldCheck className="h-5 w-5" />
                </div>
                <div className="space-y-2">
                  <h3 className="font-sans text-sm font-black text-slate-950 uppercase mt-0 leading-tight">
                    {benefit.title}
                  </h3>
                  <p className="text-xs text-slate-600 font-semibold leading-relaxed">
                    {benefit.desc}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Regional Geographic Coverage block */}
        <div className="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="commercial-areas-coverage">
          <h2 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0">
            Areas We Cover for Commercial Moves
          </h2>
          <p className="text-xs sm:text-sm text-slate-500 font-black leading-relaxed mt-2 mb-8 uppercase tracking-wide">
            We carry out office removals and commercial moves across Manchester and Greater Manchester, including:
          </p>

          <div className="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-3 select-none">
            {[
              'Manchester City Centre', 'Salford Quays', 'MediaCityUK', 'Spinningfields', 'Deansgate', 
              'Ancoats', 'Piccadilly', 'Stockport', 'Trafford Park', 'Oldham', 'Bolton', 'Bury', 
              'Rochdale', 'Wigan'
            ].map((area, key) => (
              <div 
                key={key} 
                className="p-3 text-[10px] font-black uppercase text-slate-700 bg-zinc-50 border border-zinc-200 hover:border-[#E53935]/40 hover:bg-white rounded-xl transition-all cursor-default text-center"
              >
                {area}
              </div>
            ))}
          </div>

          <div className="mt-8 text-xs text-slate-500 font-semibold pl-1.5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <p>We also handle commercial moves across the wider North West — Preston, Liverpool, Leeds, and beyond.</p>
            <button
              onClick={() => onNavigateToSection('areas-covered')}
              className="inline-flex items-center gap-1 text-xs font-black uppercase tracking-widest text-[#E53935] hover:text-red-700 whitespace-nowrap cursor-pointer shrink-0"
            >
              <span>View General Area Coverage Maps</span>
              <ArrowRight className="h-4 w-4" />
            </button>
          </div>
        </div>

        {/* FAQ Area */}
        <div className="mb-24 p-6 sm:p-10 border border-zinc-200 rounded-3xl text-left" id="commercial-faqs-section">
          <div className="max-w-2xl text-left mb-10">
            <h2 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-0">
              Frequently Asked Questions — Commercial Moving Manchester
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

        {/* High impact commercial conversion banner */}
        <div className="p-10 sm:p-14 lg:p-16 rounded-3xl bg-slate-950 text-white relative overflow-hidden text-center" id="commercial-closing-cta">
          <div className="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:16px_16px] pointer-events-none" />
          <div className="absolute h-96 w-96 -top-48 -right-48 rounded-full bg-[#E53935]/5 blur-3xl pointer-events-none" />
          
          <div className="relative z-10 max-w-2xl mx-auto space-y-6">
            <h2 className="text-display text-2xl sm:text-3xl lg:text-[38px] font-black text-white uppercase tracking-tight leading-none mt-0">
              Ready to Plan Your Manchester Office Move?
            </h2>
            <p className="text-zinc-400 text-xs sm:text-sm font-semibold leading-relaxed max-w-lg mx-auto">
              Tell us about your move — office size, location, timeline, and any specialist requirements. We&apos;ll come back to you with a detailed, fixed-price quote and a clear plan. No obligation. Fast response. Weekend slots available.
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
