import React, { useState } from 'react';
import { motion } from 'motion/react';
import { 
  Phone, 
  ArrowRight, 
  ChevronRight, 
  MapPin, 
  ShieldCheck, 
  Clock, 
  Award, 
  HelpCircle, 
  CheckCircle2, 
  Truck, 
  Building2, 
  Layers, 
  Zap, 
  ChevronDown 
} from 'lucide-react';

interface RemovalsStockportProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

export default function RemovalsStockport({ onQuoteTrigger, onNavigateToSection }: RemovalsStockportProps) {
  const [openFaq, setOpenFaq] = useState<number | null>(null);

  const areasOfStockport = [
    "Stockport town centre", "Edgeley", "Heaton Norris", "Heaton Moor", 
    "Cheadle", "Cheadle Hulme", "Bramhall", "Hazel Grove", 
    "Marple", "Marple Bridge", "Woodsmoor", "Davenport", 
    "Romiley", "Bredbury"
  ];

  const whyChooseStockport = [
    {
      title: "Fixed Pricing",
      desc: "Clear written quote before we start. What we quote is what you pay, no unexpected hourly runaways or hidden fees on moving day.",
      icon: Award
    },
    {
      title: "Fully Insured",
      desc: "Goods in transit and public liability cover on every single Stockport move. Your belongings are completely protected.",
      icon: ShieldCheck
    },
    {
      title: "Same Day Available",
      desc: "Need to relocate at short notice? Call our team in the morning and we'll check layout schedules to secure you a prompt slot.",
      icon: Clock
    },
    {
      title: "Local Manchester Team",
      desc: "Our own experienced crew, not a national broker or subcontractor network, with deep familiar knowledge of Stockport's roads.",
      icon: MapPin
    }
  ];

  const faqs = [
    {
      q: "How much do house removals in Stockport cost?",
      a: "A one-bedroom flat typically starts from £200 to £380. A three-bedroom house move ranges from £550 to £950. Prices vary depending on distance, floor access, and whether packing is included. We always provide you with a fixed, comprehensive quote upfront before the move."
    },
    {
      q: "Do you cover Bramhall, Marple, and Cheadle?",
      a: "Yes. We cover all of Stockport's residential areas including Bramhall, Marple, Cheadle, Cheadle Hulme, Hazel Grove, Edgeley, and everywhere in between."
    },
    {
      q: "Can you do same day removals in Stockport?",
      a: "Often, yes. Call us in the morning and we'll check our availability. Same day slots are subject to schedule but we take short-notice bookings regularly across Stockport."
    }
  ];

  return (
    <div className="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="removals-stockport-page-root">
      
      {/* Visual Accent Blueprint Overlay */}
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none" />
      <div className="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.02),transparent_50%)] pointer-events-none" />

      {/* Hero Breadcrumb Header block with subtle fade-in */}
      <motion.div 
        initial={{ opacity: 0, y: -20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
        className="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" 
        id="stockport-hero-breadcrumb-bar"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 className="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                House Removals Stockport
              </h1>
              <p className="text-sm font-semibold text-slate-500 mt-2">
                Professional Local Moving Company — Bramhall, Marple, Cheadle Specialist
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
                onClick={() => onNavigateToSection('areas-covered')}
                className="hover:text-[#E53935] transition-colors cursor-pointer"
              >
                Service Areas
              </button>
              <span>/</span>
              <span className="text-slate-950 font-bold">Stockport Removals</span>
            </div>
          </div>
        </div>
      </motion.div>

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        {/* Section 1: H1 Title & Split Layout Content */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24" id="stockport-intro-grid">
          <motion.div 
            initial={{ opacity: 0, x: -30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.7 }}
            className="lg:col-span-7 space-y-6 text-left"
          >
            <span className="inline-flex h-2 w-16 rounded-full bg-[#E53935]" />
            <h2 className="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-950 leading-tight uppercase mt-0">
              House Removals Stockport — Professional Local Moving Company
            </h2>

            <p className="text-base sm:text-lg text-slate-950 font-bold leading-relaxed">
              Stockport sits at the southern edge of Greater Manchester with one of the most varied property mixes in the region. From terraced streets around the town centre and the Heatons to larger family homes in Bramhall, Marple, and Cheadle Hulme — every part of the borough comes with its own access guidelines and logistics. We provide outstanding <button onClick={() => onNavigateToSection('house-removals')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">house removals in Stockport</button> right across the borough every single week.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              We carry out house removals across Stockport regularly. We know where the narrow roads are, which streets need early parking suspensions, and how to handle high-value removals in Marple and Bramhall where extra care matters most. If your move is urgent, we can deploy vehicles for <button onClick={() => onNavigateToSection('same-day-removals')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">same day removals in Stockport</button>. For quick household transfers or single large items, consider booking our reliable <button onClick={() => onNavigateToSection('man-and-van')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">man and van in Stockport</button>.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed">
              All of it gets planned and organized properly long before we arrive. Learn more about neighboring municipalities on our <button onClick={() => onNavigateToSection('areas-covered')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">areas we cover</button> list. You can also view more information and <a href="https://www.stockport.gov.uk/parking-restrictions/parking-restrictions-and-exemptions" target="_blank" rel="noopener noreferrer" className="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5">apply for a parking bay suspension in Stockport</a> via Stockport Town Council.
            </p>

            <div className="pt-4 flex flex-col sm:flex-row gap-4">
              <button
                onClick={onQuoteTrigger}
                className="rounded-full bg-[#E53935] hover:bg-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md flex items-center justify-center gap-2 transform hover:scale-102 cursor-pointer"
                id="stockport-quote-cta-btn"
              >
                <Truck className="h-4.5 w-4.5" />
                <span>Get a Free Stockport Quote</span>
              </button>
            </div>
          </motion.div>

          {/* Side Illustration Image Panel */}
          <motion.div 
            initial={{ opacity: 0, x: 30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.7 }}
            className="lg:col-span-5"
            id="stockport-side-illustration"
          >
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-lg">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                <img 
                  src="https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg" 
                  alt="Next Removals professional team unloading packing van for house moves in Stockport" 
                  title="Professional Stockport Removal Team - Next Removals"
                  loading="lazy"
                  width="500"
                  height="375"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
              </div>
            </div>
          </motion.div>
        </div>

        {/* Section 2: Stockport's Property Mix — Why Local Knowledge Matters */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24 lg:flex-row-reverse" id="stockport-mix-specialists">
          <motion.div 
            initial={{ opacity: 0, x: 30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.7 }}
            className="lg:col-span-7 order-first lg:order-last space-y-6 text-left"
          >
            <div className="flex items-center gap-2.5">
              <div className="h-8 w-8 bg-red-50 text-[#E53935] rounded-lg flex items-center justify-center font-bold">
                <Building2 className="h-4.5 w-4.5" />
              </div>
              <h2 className="text-display text-2xl sm:text-3xl font-black tracking-tight text-slate-950 uppercase m-0">
                Stockport's Property Mix — Why Local Knowledge Matters
              </h2>
            </div>

            <p className="text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
              Stockport isn't one type of move. The traditional terraced housing around Edgeley, Heaton Norris, and the town centre involves tight suburban roads and complex on-street parking that needs smart pre-planning. Cheadle and Cheadle Hulme have a strong mix of semi-detached and detached homes where access is usually straightforward.
            </p>

            <p className="text-xs sm:text-sm text-slate-500 leading-relaxed">
              Bramhall and Marple sit closer on the picturesque Peak District fringe — highlighting larger, often higher-value properties where bespoke furniture protection and careful handling of premium fittings are especially critical. We plan every single job around the specific property and street layout details before we arrive. No surprise delays, no working things out on the spot.
            </p>
          </motion.div>

          <motion.div 
            initial={{ opacity: 0, x: -30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.7 }}
            className="lg:col-span-5"
          >
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-lg">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                <img 
                  src="https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg" 
                  alt="Boxes and furniture expertly loaded and secured inside Next Removals transit van" 
                  title="Next Removals Secure Moving Van Loading Stockport"
                  loading="lazy"
                  width="500"
                  height="375"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover"
                />
              </div>
            </div>
          </motion.div>
        </div>

        {/* Section 3: Areas of Stockport We Cover */}
        <motion.div 
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true, margin: "-100px" }}
          transition={{ duration: 0.7 }}
          className="bg-slate-50 border border-zinc-200 rounded-[32px] p-8 md:p-12 mb-24 text-left"
          id="stockport-areas-we-cover"
        >
          <div className="max-w-3xl space-y-4 mb-8">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
              Areas of Stockport We Cover
            </h2>
            <p className="text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed">
              We carry out professional home removals, packing, and courier solutions regularly across the whole borough, including:
            </p>
          </div>

          <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            {areasOfStockport.map((area, index) => (
              <div 
                key={index} 
                className="bg-white border border-zinc-200 hover:border-[#E53935] hover:shadow-md rounded-2xl p-4.5 flex items-center gap-3 transition-all duration-200 select-none"
              >
                <div className="h-2 w-2 rounded-full bg-[#E53935] shrink-0" />
                <span className="font-black text-xs text-slate-900 uppercase tracking-wide">{area}</span>
              </div>
            ))}
          </div>
        </motion.div>

        {/* Section 4: Why Choose Next Removals in Stockport */}
        <div className="space-y-12 mb-24" id="stockport-why-choose-us">
          <div className="text-center max-w-2xl mx-auto space-y-4">
            <h2 className="text-display text-2xl sm:text-3xl lg:text-4xl font-black text-slate-950 uppercase tracking-tight m-0">
              Why Choose Next Removals in Stockport
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-semibold">
              Delivering secure transport, professional loading, and premium care to Stockport households and offices.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
            {whyChooseStockport.map((item, index) => {
              const Icon = item.icon;
              return (
                <div 
                  key={index}
                  className="bg-zinc-50 border border-zinc-200 rounded-3xl p-6.5 hover:bg-white hover:border-[#E53935]/40 hover:shadow-xl transition-all duration-300"
                >
                  <div className="h-10 w-10 rounded-xl bg-red-50 text-[#E53935] border border-red-100 flex items-center justify-center mb-4.5">
                    <Icon className="h-5 w-5 stroke-[2.5]" />
                  </div>
                  <h3 className="font-sans text-xs font-black text-slate-950 uppercase tracking-wider mb-2">{item.title}</h3>
                  <p className="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">{item.desc}</p>
                </div>
              );
            })}
          </div>
        </div>

        {/* Section 5: Internal Navigation Links */}
        <motion.div 
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          className="border-y border-zinc-200 py-10 mb-24 max-w-4xl mx-auto text-center space-y-5"
          id="stockport-internal-links-box"
        >
          <span className="text-[9px] font-mono font-black text-[#E53935] uppercase tracking-widest block">Explore Our Professional Services</span>
          <div className="flex flex-wrap justify-center items-center gap-4">
            <button 
              onClick={() => onNavigateToSection('house-removals')}
              className="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-slate-800 hover:text-[#E53935] transition-colors cursor-pointer bg-slate-50 hover:bg-red-50/50 border border-zinc-200 hover:border-red-150 px-5 py-3 rounded-full"
            >
              <Truck className="h-3.5 w-3.5" />
              <span>House Removals Manchester</span>
            </button>
            <button 
              onClick={() => onNavigateToSection('packing-services')}
              className="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-slate-800 hover:text-[#E53935] transition-colors cursor-pointer bg-slate-50 hover:bg-red-50/50 border border-zinc-200 hover:border-red-150 px-5 py-3 rounded-full"
            >
              <Layers className="h-3.5 w-3.5 text-[#E53935]" />
              <span>Packing Services Manchester</span>
            </button>
            <button 
              onClick={() => onNavigateToSection('same-day-removals')}
              className="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-slate-800 hover:text-[#E53935] transition-colors cursor-pointer bg-slate-50 hover:bg-red-50/50 border border-zinc-200 hover:border-red-150 px-5 py-3 rounded-full"
            >
              <Zap className="h-3.5 w-3.5 text-[#E53935]" />
              <span>Same Day Removals</span>
            </button>
            <button 
              onClick={() => onNavigateToSection('man-and-van')}
              className="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-slate-800 hover:text-[#E53935] transition-colors cursor-pointer bg-slate-50 hover:bg-red-50/50 border border-zinc-200 hover:border-red-150 px-5 py-3 rounded-full"
            >
              <Layers className="h-3.5 w-3.5" />
              <span>Man & Van Service</span>
            </button>
          </div>
        </motion.div>

        {/* Section 6: Frequently Asked Questions Accordion */}
        <div className="max-w-3xl mx-auto mb-24" id="stockport-faq-section">
          <div className="text-center space-y-4 mb-10">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
              Frequently Asked Questions
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-semibold">
              Got queries about moving in the Stockport area? Find clear answers right here.
            </p>
          </div>

          <div className="space-y-4 text-left">
            {faqs.map((faq, index) => {
              const isOpen = openFaq === index;
              return (
                <div 
                  key={index}
                  className="bg-white border-2 border-zinc-200 rounded-3xl overflow-hidden transition-all duration-300"
                >
                  <button
                    onClick={() => setOpenFaq(isOpen ? null : index)}
                    className="w-full text-left p-6 flex justify-between items-center gap-4 hover:bg-zinc-50 transition-colors cursor-pointer"
                  >
                    <span className="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-wide flex items-center gap-2.5">
                      <HelpCircle className="h-4 w-4 text-[#E53935] shrink-0 fill-red-50" />
                      {faq.q}
                    </span>
                    <ChevronDown className={`h-4.5 w-4.5 text-slate-650 transition-transform duration-350 shrink-0 ${isOpen ? 'rotate-180 text-[#E53935]' : ''}`} />
                  </button>

                  <div 
                    className={`transition-all duration-300 ease-in-out border-zinc-150 overflow-hidden ${
                      isOpen ? 'max-h-96 border-t p-6 bg-slate-50/60' : 'max-h-0 opacity-0'
                    }`}
                  >
                    <p className="text-xs sm:text-sm text-slate-600 font-medium leading-relaxed m-0">
                      {faq.a}
                    </p>
                  </div>
                </div>
              );
            })}
          </div>
        </div>

        {/* Closing CTA */}
        <div className="p-8 sm:p-14 border-2 border-slate-950 bg-slate-950 rounded-[36px] text-center space-y-6 relative overflow-hidden" id="stockport-closing-cta">
          <div className="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.15),transparent_50%)] pointer-events-none animate-pulse-slow" />
          
          <div className="max-w-2xl mx-auto relative z-10 space-y-4">
            <span className="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-500/10 border border-[#E53935]/30 px-3.5 py-1.5 rounded-full inline-block">
              GET IN TOUCH FOR STOCKPORT AREA MOVES
            </span>
            <h3 className="text-display text-3xl sm:text-4xl lg:text-5xl font-black text-white uppercase tracking-tight leading-tight m-0">
              Moving Home in Stockport?
            </h3>
            <p className="text-zinc-400 text-xs sm:text-sm leading-relaxed font-semibold">
              Whether you're moving from a traditional town centre terrace or a Marple family home, we'll give you a clear fixed price and a helpful team ready to get it done efficiently.
            </p>
            
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
              <button
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-white hover:text-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-[1.03]"
              >
                <Truck className="h-4.5 w-4.5" />
                <span>Get a Free Stockport Quote</span>
              </button>
              <a
                href="tel:+447345889207"
                className="w-full sm:w-auto rounded-full border-2 border-zinc-700 bg-transparent hover:bg-zinc-800 text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 text-center transition-all inline-flex items-center justify-center gap-2 cursor-pointer"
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
