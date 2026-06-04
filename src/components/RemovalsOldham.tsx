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

interface RemovalsOldhamProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

export default function RemovalsOldham({ onQuoteTrigger, onNavigateToSection }: RemovalsOldhamProps) {
  const [openFaq, setOpenFaq] = useState<number | null>(null);

  const areasOfOldham = [
    "Oldham town centre", "Chadderton", "Royton", "Shaw", 
    "Lees", "Failsworth", "Hollinwood", "Saddleworth", 
    "Uppermill", "Delph", "Greenfield", "Springhead", 
    "Grotton"
  ];

  const whyChooseOldham = [
    {
      title: "Fixed Pricing",
      desc: "Clear written quote before we start. What we quote is what you pay, no surprises or extra fees on your moving day.",
      icon: Award
    },
    {
      title: "Fully Insured",
      desc: "Goods in transit and public liability cover on every Oldham removal. Rest assured your belongings are fully secure.",
      icon: ShieldCheck
    },
    {
      title: "Same Day Available",
      desc: "Need to move at short notice? Call us before midday and our local team will check immediate availability.",
      icon: Clock
    },
    {
      title: "Local Manchester Team",
      desc: "Our own dedicated crew with real, expert knowledge of Oldham's streets, roads, and key route configurations.",
      icon: MapPin
    }
  ];

  const faqs = [
    {
      q: "How much do house removals in Oldham cost?",
      a: "A one-bedroom flat typically starts from £200 to £350. A three-bedroom house move ranges from £500 to £900. Prices vary depending on access, distance, and whether packing services are included. We always provide you with a fixed, comprehensive quote upfront before the move."
    },
    {
      q: "Do you cover Chadderton, Shaw, and Saddleworth?",
      a: "Yes. We cover all of the Oldham borough including Chadderton, Royton, Shaw, Lees, Failsworth, Hollinwood, and the spectacular Saddleworth villages."
    },
    {
      q: "Can you do same day removals in Oldham?",
      a: "Often, yes. Call us in the morning and we'll check our availability. We take short-notice bookings regularly across Oldham and Greater Manchester."
    }
  ];

  return (
    <div className="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="removals-oldham-page-root">
      
      {/* Visual Accent Blueprint Overlay */}
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none" />
      <div className="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.02),transparent_50%)] pointer-events-none" />

      {/* Hero Breadcrumb Header block with subtle fade-in */}
      <motion.div 
        initial={{ opacity: 0, y: -20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
        className="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" 
        id="oldham-hero-breadcrumb-bar"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 className="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                House Removals Oldham
              </h1>
              <p className="text-sm font-semibold text-slate-500 mt-2">
                Professional Local Moving Company — Chadderton, Royton & Saddleworth Specialist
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
              <span className="text-slate-950 font-bold">Oldham Removals</span>
            </div>
          </div>
        </div>
      </motion.div>

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        {/* Section 1: H1 Title & Split Layout Content */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24" id="oldham-intro-grid">
          <motion.div 
            initial={{ opacity: 0, x: -30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.7 }}
            className="lg:col-span-7 space-y-6 text-left"
          >
            <span className="inline-flex h-2 w-16 rounded-full bg-[#E53935]" />
            <h2 className="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-950 leading-tight uppercase mt-0">
              House Removals Oldham — Professional Local Moving Company
            </h2>

            <p className="text-base sm:text-lg text-slate-950 font-bold leading-relaxed">
              Oldham sits on the eastern edge of Greater Manchester, close to the beautiful Pennine fringe, and it's one of our regular areas for professional house removals. The borough boasts a wide mix of property types — from urban terraced housing in the town centre and Royton to modern suburban semis in Chadderton and Shaw, and the distinctive stone cottages and village properties out towards Saddleworth. We carry out dependable <button onClick={() => onNavigateToSection('house-removals')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">house removals in Oldham</button> right across the borough every single week.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              We carry out removals right across Oldham and its surrounding areas every single week. Every job is planned carefully around the specific property layout and street access requirements before we arrive — so absolutely nothing gets left to work out on the day. If you need short notice dispatch, call us to secure <button onClick={() => onNavigateToSection('same-day-removals')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">same day removals in Oldham</button>. For small flats or quick single item deliveries, consider using our reliable <button onClick={() => onNavigateToSection('man-and-van')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">man and van in Oldham</button>.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed">
              All of it gets planned and organized properly long before we arrive. Learn more about neighboring municipalities on our <button onClick={() => onNavigateToSection('areas-covered')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">areas we cover</button> list. You can also review specific guidance and <a href="https://www.oldham.gov.uk/info/200350/parking/2280/dispensations_suspensions_and_exemptions" target="_blank" rel="noopener noreferrer" className="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5">apply for a parking bay suspension in Oldham</a> through Oldham Council's official page.
            </p>

            <div className="pt-4 flex flex-col sm:flex-row gap-4">
              <button
                onClick={onQuoteTrigger}
                className="rounded-full bg-[#E53935] hover:bg-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md flex items-center justify-center gap-2 transform hover:scale-102 cursor-pointer"
                id="oldham-quote-cta-btn"
              >
                <Truck className="h-4.5 w-4.5" />
                <span>Get a Free Oldham Quote</span>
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
            id="oldham-side-illustration"
          >
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-lg">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                <img 
                  src="https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg" 
                  alt="Next Removals professional team unloading boxes and vans in Oldham" 
                  title="Professional Oldham Removal Service - Next Removals"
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

        {/* Section 2: Oldham's Property Mix — Why It Matters */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24 lg:flex-row-reverse" id="oldham-mix-specialists">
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
                Oldham's Property Mix — Why It Matters
              </h2>
            </div>

            <p className="text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
              Oldham has one of the highest proportions of terraced housing in Greater Manchester — around 38% of the borough's homes are terraces, with semi-detached making up another 36%. That means tight suburban streets, on-street parking, and access layouts that need proper, experienced planning on most jobs.
            </p>

            <p className="text-xs sm:text-sm text-slate-500 leading-relaxed">
              Chadderton represents a massive suburban footprint with a wide range of property layouts, from pre-war semi-detached houses to newer residential estates. Shaw and Royton to the north have predominantly semi-detached and traditional terraced housing with good road accessibility guidelines. Failsworth and Hollinwood sit directly on the Oldham-Manchester border—vibrant commuter lanes that see constant moving traffic on both sides.
            </p>

            <p className="text-xs sm:text-sm text-slate-500 leading-relaxed">
              The Saddleworth villages — Uppermill, Delph, Dobcross, Diggle, and Greenfield — are a distinct kind of relocation task altogether. While the area is incredibly scenic, the narrow lanes, steep hills, and awkward stone cottage driveway access require precision, the absolute right size vehicle, and a team that knows these routes intimately. We cover the entire Saddleworth district regularly with outstanding results.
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
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100 animate-pulse-slow">
                <img 
                  src="https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg" 
                  alt="Furniture experts securing box load in Oldham removals" 
                  title="Next Removals Secure Moving Van Loading Oldham"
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

        {/* Section 3: Areas of Oldham We Cover */}
        <motion.div 
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true, margin: "-100px" }}
          transition={{ duration: 0.7 }}
          className="bg-slate-50 border border-zinc-200 rounded-[32px] p-8 md:p-12 mb-24 text-left"
          id="oldham-areas-we-cover"
        >
          <div className="max-w-3xl space-y-4 mb-8">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
              Areas of Oldham We Cover
            </h2>
            <p className="text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed">
              We carry out prompt, professional home removals and commercial relocation services across the entire Oldham borough, including:
            </p>
          </div>

          <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            {areasOfOldham.map((area, index) => (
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

        {/* Section 4: Why Choose Next Removals in Oldham */}
        <div className="space-y-12 mb-24" id="oldham-why-choose-us">
          <div className="text-center max-w-2xl mx-auto space-y-4">
            <h2 className="text-display text-2xl sm:text-3xl lg:text-4xl font-black text-slate-950 uppercase tracking-tight m-0">
              Why Choose Next Removals in Oldham
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-semibold">
              Delivering secure transport, professional loading, and premium care to Oldham households and village properties.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
            {whyChooseOldham.map((item, index) => {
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
          id="oldham-internal-links-box"
        >
          <span className="text-[9px] font-mono font-black text-[#E53935] uppercase tracking-widest block">Explore Our Core Relocation Services</span>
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
        <div className="max-w-3xl mx-auto mb-24" id="oldham-faq-section">
          <div className="text-center space-y-4 mb-10">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
              Frequently Asked Questions
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-semibold">
              Got questions about moving across Oldham or Saddleworth? Here are direct, plain-English answers.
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
        <div className="p-8 sm:p-14 border-2 border-slate-950 bg-slate-950 rounded-[36px] text-center space-y-6 relative overflow-hidden" id="oldham-closing-cta">
          <div className="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.15),transparent_50%)] pointer-events-none animate-pulse-slow" />
          
          <div className="max-w-2xl mx-auto relative z-10 space-y-4">
            <span className="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-500/10 border border-[#E53935]/30 px-3.5 py-1.5 rounded-full inline-block">
              GET IN TOUCH FOR OLDHAM AREA REMOVALS
            </span>
            <h3 className="text-display text-3xl sm:text-4xl lg:text-5xl font-black text-white uppercase tracking-tight leading-tight m-0">
              Moving Home in Oldham?
            </h3>
            <p className="text-zinc-400 text-xs sm:text-sm leading-relaxed font-semibold">
              Town centre terrace or Saddleworth village cottage — get a clear fixed price quote from a friendly, local team that knows exactly what your Oldham move involves.
            </p>
            
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
              <button
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-white hover:text-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-[1.03]"
              >
                <Truck className="h-4.5 w-4.5" />
                <span>Get a Free Oldham Quote</span>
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
