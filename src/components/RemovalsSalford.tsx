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

interface RemovalsSalfordProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

export default function RemovalsSalford({ onQuoteTrigger, onNavigateToSection }: RemovalsSalfordProps) {
  const [openFaq, setOpenFaq] = useState<number | null>(null);

  const areasOfSalford = [
    "Salford Quays", "MediaCityUK", "Eccles", "Worsley", 
    "Boothstown", "Swinton", "Pendlebury", "Irlam", 
    "Cadishead", "Broughton", "Pendleton", "Ordsall", 
    "Walkden", "Little Hulton", "Weaste", "Winton"
  ];

  const whyChooseSalford = [
    {
      title: "Fully Insured",
      desc: "Goods in transit and public liability cover on every single job. Complete insurance documents available instantly for high-rises that require them.",
      icon: ShieldCheck
    },
    {
      title: "Fixed Pricing",
      desc: "Clear written quote before we start. No hidden expenses, hourly rate runaways, or surprise surcharges on the day.",
      icon: Award
    },
    {
      title: "Same Day Available",
      desc: "Emergency slots available across Salford. Call us before midday and our local fleet is highly likely to secure your slot today.",
      icon: Clock
    },
    {
      title: "Local Salford Crew",
      desc: "Not a national platform or subcontractor network. Our actual local teams know Salford's direct routes, high-rise lift layouts, and loading restrictions.",
      icon: MapPin
    }
  ];

  const faqs = [
    {
      q: "Do you specialise in Salford Quays apartment moves?",
      a: "Yes. Loading bay bookings, lift access restrictions, concierge guidelines, and insurance documentation — we handle all of it as part of your booking."
    },
    {
      q: "How much do removals in Salford cost?",
      a: "A one-bedroom flat typically starts from £200 to £350. A three-bedroom house move ranges from £500 to £900. We always provide you with a fixed, comprehensive quote upfront."
    },
    {
      q: "Do you offer same day removals in Salford?",
      a: "Yes, frequently. Call us in the morning and we'll check layout schedules and truck availability across Salford to fit you in."
    }
  ];

  return (
    <div className="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="removals-salford-page-root">
      
      {/* Visual Accent Blueprint Overlay */}
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none" />
      <div className="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.02),transparent_50%)] pointer-events-none" />

      {/* Hero Breadcrumb Header block with subtle fade-in */}
      <motion.div 
        initial={{ opacity: 0, y: -20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
        className="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" 
        id="salford-hero-breadcrumb-bar"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 className="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                House Removals Salford
              </h1>
              <p className="text-sm font-semibold text-slate-500 mt-2">
                Trusted Local Moving Company — Premium Salford Quays & Home Removals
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
              <span className="text-slate-950 font-bold">Salford Removals</span>
            </div>
          </div>
        </div>
      </motion.div>

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        {/* Section 1: H1 Title & Split Layout Content */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24" id="salford-intro-grid">
          <motion.div 
            initial={{ opacity: 0, x: -30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.7 }}
            className="lg:col-span-7 space-y-6 text-left"
          >
            <span className="inline-flex h-2 w-16 rounded-full bg-[#E53935]" />
            <h2 className="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-950 leading-tight uppercase mt-0">
              House Removals Salford — Trusted Local Moving Company
            </h2>

            <p className="text-base sm:text-lg text-slate-950 font-bold leading-relaxed">
              Salford is one of our busiest areas. From the premium apartment towers at Salford Quays and MediaCityUK to the gorgeous family homes of Worsley and the terraced streets of Eccles and Swinton, we carry out outstanding <button onClick={() => onNavigateToSection('house-removals')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">house removals in Salford</button> right across the borough every single week.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              We know Salford intimately. The strict loading bay regulations at the Quays. The specific parking permit rules under Salford City Council guidelines. The tight, historic streets in Pendleton and the access challenges in older residential domains. If you are experiencing a last minute booking change, our crew also facilitates emergency <button onClick={() => onNavigateToSection('same-day-removals')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">same day removals in Salford</button>. For small items or quick loads, you can book our reliable <button onClick={() => onNavigateToSection('man-and-van')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">man and van in Salford</button>.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed">
              All of it gets planned and organized properly long before we arrive. To check rules in other boroughs, feel free to explore our list of <button onClick={() => onNavigateToSection('areas-covered')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">areas we cover</button>. You can also find out more and <a href="https://www.salford.gov.uk/parking-roads-and-travel/parking/apply-for-a-parking-dispensation-or-suspension/" target="_blank" rel="noopener noreferrer" className="text-[#E53935] hover:text-slate-950 underline font-black inline-flex items-center gap-0.5">apply for a parking bay suspension in Salford</a> directly with Salford City Council.
            </p>

            <div className="pt-4 flex flex-col sm:flex-row gap-4">
              <button
                onClick={onQuoteTrigger}
                className="rounded-full bg-[#E53935] hover:bg-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md flex items-center justify-center gap-2 transform hover:scale-102 cursor-pointer"
                id="salford-quote-cta-btn"
              >
                <Truck className="h-4.5 w-4.5" />
                <span>Get a Free Salford Removal Quote</span>
              </button>
            </div>
          </motion.div>

          {/* High Context Visual Image Panel */}
          <motion.div 
            initial={{ opacity: 0, x: 30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.7 }}
            className="lg:col-span-5"
            id="salford-side-illustration"
          >
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-lg">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-100">
                <img 
                  src="https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg" 
                  alt="Next Removals professional team loading packing van for house moves in Salford" 
                  title="Professional Salford Removal Team - Next Removals"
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

        {/* Section 2: Salford Quays and MediaCityUK Specialists */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24 lg:flex-row-reverse" id="salford-quays-specialists">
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
                Salford Quays and MediaCityUK Specialists
              </h2>
            </div>

            <p className="text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
              Moving from a Salford Quays apartment is not the same as a standard family house move. Buildings like X1 Media City, Leftbank, and Erie Basin have highly strict loading bay booking requirements, timed lift access windows, and many require certified proof of insurance before confirming your moving slot.
            </p>

            <p className="text-xs sm:text-sm text-slate-500 leading-relaxed">
              We handle all of that for you. Lift bookings, loading bay reservations, comprehensive insurance documentation — completely sorted before moving day so absolutely nothing causes an unexpected delay on the day.
            </p>

            <div className="p-5 bg-red-50/50 border border-red-100 rounded-3xl text-xs text-slate-700 leading-relaxed text-left space-y-1.5 font-semibold">
              <span className="font-sans font-black text-[#E53935] uppercase tracking-wider block">⚠️ Local Council Permit Advisory:</span>
              <p className="m-0">
                Salford City Council parking bay suspensions often take slightly longer to process than Manchester's. We strongly guide booking your moving date and applying for permits early. We'll tell you exactly what you need when you get in touch.
              </p>
            </div>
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
                  alt="Boxes and furniture expertly loaded and secured inside Next Removals transit van" 
                  title="Next Removals Secure Apartment Loading Salford"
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

        {/* Section 3: Areas of Salford We Cover - Grid Layout */}
        <motion.div 
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true, margin: "-100px" }}
          transition={{ duration: 0.7 }}
          className="bg-slate-50 border border-zinc-200 rounded-[32px] p-8 md:p-12 mb-24 text-left"
          id="salford-areas-we-cover"
        >
          <div className="max-w-3xl space-y-4 mb-8">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
              Areas of Salford We Cover
            </h2>
            <p className="text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed">
              We carry out prompt, professional home removals and commercial relocation services across the entire Salford borough, including:
            </p>
          </div>

          <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            {areasOfSalford.map((area, index) => (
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

        {/* Section 4: Why Choose Next Removals in Salford */}
        <div className="space-y-12 mb-24" id="salford-why-choose-us">
          <div className="text-center max-w-2xl mx-auto space-y-4">
            <h2 className="text-display text-2xl sm:text-3xl lg:text-4xl font-black text-slate-950 uppercase tracking-tight m-0">
              Why Choose Next Removals in Salford
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-semibold">
              Delivering high-performance transit protection, item care, and fixed pricing to Salford residents.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
            {whyChooseSalford.map((item, index) => {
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
          id="salford-internal-links-box"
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
        <div className="max-w-3xl mx-auto mb-24" id="salford-faq-section">
          <div className="text-center space-y-4 mb-10">
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0">
              Frequently Asked Questions
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-semibold">
              Got questions about moving in Salford? Here are quick, straight-to-the-point answers.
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
        <div className="p-8 sm:p-14 border-2 border-slate-950 bg-slate-950 rounded-[36px] text-center space-y-6 relative overflow-hidden" id="salford-closing-cta">
          <div className="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.15),transparent_50%)] pointer-events-none animate-pulse-slow" />
          
          <div className="max-w-2xl mx-auto relative z-10 space-y-4">
            <span className="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-500/10 border border-[#E53935]/30 px-3.5 py-1.5 rounded-full inline-block">
              GET IN TOUCH FOR SALFORD AREA MOVES
            </span>
            <h3 className="text-display text-3xl sm:text-4xl lg:text-5xl font-black text-white uppercase tracking-tight leading-tight m-0">
              Moving Home in Salford?
            </h3>
            <p className="text-zinc-400 text-xs sm:text-sm leading-relaxed font-semibold">
              Whether you're in a modern Quays apartment or a Worsley family home, get a clear fixed price from a local expert team that knows exactly what your Salford move involves.
            </p>
            
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
              <button
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-white hover:text-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-[1.03]"
              >
                <Truck className="h-4.5 w-4.5" />
                <span>Get a Free Salford Quote</span>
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
