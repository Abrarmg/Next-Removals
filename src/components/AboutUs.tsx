import React from 'react';
import { motion } from 'motion/react';
import { 
  Users, 
  MapPin, 
  ShieldCheck, 
  Sparkles, 
  Phone, 
  ArrowRight, 
  ThumbsUp, 
  CheckCircle, 
  Heart, 
  Check, 
  MessageSquare,
  Truck,
  FileCheck
} from 'lucide-react';

interface AboutUsProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

export default function AboutUs({ onQuoteTrigger, onNavigateToSection }: AboutUsProps) {
  const values = [
    {
      icon: ThumbsUp,
      title: "Honesty First",
      text: "We give you a real quote. No bait-and-switch pricing. No surprises on moving day. What we quote is what you pay."
    },
    {
      icon: Heart,
      title: "We Treat Your Home Like Ours",
      text: "Furniture gets wrapped. Floors get protected. Nothing gets rushed just to finish the job faster. We care about what we're moving."
    },
    {
      icon: MessageSquare,
      title: "We Respond Fast",
      text: "You can reach us by phone or WhatsApp and you'll hear back quickly. If you're dealing with a last-minute move, that matters."
    },
    {
      icon: Truck,
      title: "Same Day When You Need It",
      text: "Sometimes life doesn't give you two weeks' notice. We offer same day removals across Manchester when we have availability, because we know urgent moves are real."
    }
  ];

  const trustFactors = [
    {
      title: "Fully Insured Protection",
      description: "We are fully insured on every single job. This cover spans your valuable belongings in transit as well as our team while performing physical movements inside your property limits. No shortcuts, ever."
    },
    {
      title: "Zero Subcontractors",
      description: "When you book with Next Removals, our core team turns up. The same dedicated, experienced specialists you consult with on day one are the ones securing your belongings safely."
    },
    {
      title: "A Reputation Built on Merit",
      description: "Every review and recommendation was earned one move at a time from real families and local business owners across Greater Manchester. Our reputation travels by word of mouth."
    }
  ];

  const mainCities = [
    "Manchester", "Salford", "Stockport", "Trafford", 
    "Oldham", "Bolton", "Rochdale", "Bury", 
    "Wigan", "Tameside", "Altrincham", "Preston"
  ];

  // Selected WhatsApp/user images for a stunning photo grid
  const galleryImages = [
    {
      url: "https://i.ibb.co/4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg",
      label: "Our Team in Action"
    },
    {
      url: "https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg",
      label: "Safe Van Packing Layout"
    },
    {
      url: "https://i.ibb.co/jZDMnfGB/Whats-App-Image-2026-05-20-at-3-04-23-PM.jpg",
      label: "Secure Luton Interior"
    },
    {
      url: "https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg",
      label: "Delicate Bubble Wrapping"
    }
  ];

  return (
    <div className="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="about-us-page-root">
      
      {/* Background Decorative Gradient Blobs */}
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,rgba(229,57,53,0.025),transparent_50%)] pointer-events-none" />
      <div className="absolute top-1/3 right-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.015),transparent_50%)] pointer-events-none" />

      {/* Hero Breadcrumb Area */}
      <div className="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" id="about-hero-bar">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <span className="text-[10px] uppercase font-black tracking-widest text-[#E53935] bg-red-50 px-3 py-1.5 rounded-full border border-red-100">
                Who We Are
              </span>
              <h1 className="text-display text-3xl sm:text-4xl md:text-[44px] font-black tracking-tight text-slate-950 uppercase mt-4 leading-none">
                About Next Removals
              </h1>
              <p className="text-sm font-semibold text-slate-500 mt-2">
                Manchester's Trusted Local Family Movers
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
              <span className="text-slate-950">About Us</span>
            </div>
          </div>
        </div>
      </div>

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        {/* Section 1: H1 Title Statement and Text Grid */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24" id="about-intro-section">
          
          <div className="lg:col-span-7 space-y-6 text-left">
            <div className="inline-flex items-center gap-1.5 text-xs font-black uppercase text-[#E53935] tracking-widest">
              <Sparkles className="h-4.5 w-4.5 text-[#E53935] fill-current animate-pulse shrink-0" />
              <span>Proudly Independent & Local</span>
            </div>
            
            <h2 className="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-tight uppercase">
              Manchester's Local Moving Company
            </h2>

            <div className="h-1 bg-[#E53935] w-20 rounded-full" />

            <p className="text-base sm:text-lg text-slate-900 font-bold leading-relaxed">
              We're not a national call centre. We're not a faceless booking platform. We're a local Manchester removal company, and we're proud of it.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed">
              Every move we do is handled by our own team. Real people, local to the area, who show up on time and take care of your stuff like it's their own. That's always been the way we work, and that won't change.
            </p>

            {/* Quick trust metrics row */}
            <div className="grid grid-cols-3 gap-4 pt-4 border-t border-zinc-150">
              <div className="text-left">
                <span className="block text-xl sm:text-2xl font-black text-[#E53935]">100%</span>
                <span className="text-[10px] font-black uppercase text-slate-500 tracking-wider">Local Team</span>
              </div>
              <div className="text-left">
                <span className="block text-xl sm:text-2xl font-black text-slate-950">Fully</span>
                <span className="text-[10px] font-black uppercase text-slate-500 tracking-wider">Insured Cover</span>
              </div>
              <div className="text-left">
                <span className="block text-xl sm:text-2xl font-black text-slate-950">5 ★★★★★</span>
                <span className="text-[10px] font-black uppercase text-slate-500 tracking-wider">Direct Reviews</span>
              </div>
            </div>
          </div>

          {/* Visual Collaged Layout */}
          <div className="lg:col-span-5 relative" id="about-visual-collage">
            <div className="grid grid-cols-2 gap-4">
              {galleryImages.map((img, index) => (
                <div 
                  key={index} 
                  className={`overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50 shadow-sm relative group aspect-square ${
                    index === 1 ? 'translate-y-4' : index === 2 ? '-translate-y-4' : ''
                  }`}
                >
                  <img 
                    src={img.url} 
                    alt={`Next Removals - ${img.label}`} 
                    title={`About Next Removals: ${img.label}`}
                    loading="lazy"
                    width="300"
                    height="300"
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                  <div className="absolute inset-0 bg-slate-950/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-2.5">
                    <span className="text-[9px] font-black uppercase tracking-wider text-white bg-slate-950/80 px-2 py-1 rounded-md">
                      {img.label}
                    </span>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>


        {/* Section 2: Who We Are & Story narrative block */}
        <div className="py-16 border-t border-b border-zinc-200 bg-zinc-50/50 rounded-3xl p-6 sm:p-10 md:p-14 lg:p-16 mb-24 text-left" id="about-who-we-are">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14">
            <div className="lg:col-span-4">
              <span className="text-[10px] font-black tracking-widest uppercase text-[#E53935] block mb-2">
                Origin Story
              </span>
              <h3 className="text-display text-xl sm:text-2xl lg:text-[28px] font-black text-slate-950 uppercase leading-tight">
                Who We Are
              </h3>
              <p className="text-xs text-slate-500 font-bold tracking-wider uppercase mt-2">
                Built on reliable family values
              </p>
            </div>
            
            <div className="lg:col-span-8 space-y-6 text-slate-600 text-sm sm:text-base leading-relaxed">
              <p className="font-bold text-slate-950 text-base">
                Next Removals was built on a simple idea: moving house shouldn't be a nightmare.
              </p>
              
              <p>
                We've seen how stressful it gets. The last-minute changes. The chain that falls through. The removal firm that cancels on moving day. We started Next Removals because we knew there was a better way to do this.
              </p>

              <p>
                Our team is based right here in Manchester. We know Greater Manchester's roads, its neighbourhoods, its traffic. That local knowledge matters more than people realise. It means we plan better, arrive faster, and handle the awkward parts of a move that out-of-town companies don't always anticipate.
              </p>

              <div className="p-4 bg-white rounded-xl border border-zinc-200/80 flex items-start gap-3 mt-4">
                <MapPin className="h-5 w-5 text-[#E53935] shrink-0 mt-0.5" />
                <p className="text-xs text-slate-600 font-medium">
                  We carry out house removals across Manchester, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, and beyond. Whether you're moving a one-bed flat in the city centre or a five-bedroom family home across Greater Manchester, we've done it before and we know how to get it right.
                </p>
              </div>
            </div>
          </div>
        </div>


        {/* Section 3: What We Stand For */}
        <div className="mb-24 text-center" id="about-stand-for">
          <div className="max-w-2xl mx-auto mb-16">
            <span className="text-[10px] font-black tracking-widest text-[#E53935] uppercase bg-red-50 border border-red-100 px-3 py-1 rounded-full">
              What We Stand For
            </span>
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-4">
              Core Principles in Action
            </h2>
            <p className="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-2">
              A lot of removal companies say the same things. We'd rather show you.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
            {values.map((v, i) => {
              const Icon = v.icon;
              return (
                <motion.div 
                  key={i} 
                  initial={{ opacity: 0, y: 20 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.4, delay: i * 0.1 }}
                  className="rounded-2xl border border-slate-200/80 p-6 text-left flex gap-4 bg-white hover:shadow-md hover:border-[#E53935]/40 transition-all group"
                >
                  <div className="h-10 w-10 sm:h-12 sm:w-12 rounded-full bg-red-50 text-[#E53935] border border-red-100 flex items-center justify-center shrink-0 group-hover:bg-[#E53935] group-hover:text-white transition-colors duration-300">
                    <Icon className="h-5 w-5" />
                  </div>
                  <div>
                    <h3 className="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-tight">
                      {v.title}
                    </h3>
                    <p className="text-xs text-slate-500 leading-relaxed font-semibold mt-1.5">
                      {v.text}
                    </p>
                  </div>
                </motion.div>
              );
            })}
          </div>
        </div>


        {/* Section 4: Why Manchester Families & Businesses Trust Us */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24 py-16 px-6 sm:px-10 bg-slate-950 text-white rounded-3xl relative overflow-hidden" id="about-trust">
          <div className="absolute top-0 right-0 w-80 h-80 bg-[#E53935]/5 rounded-full filter blur-2xl pointer-events-none" />
          
          <div className="lg:col-span-5 text-left">
            <div className="inline-flex items-center gap-1.5 text-[9px] font-black uppercase text-[#E53935] tracking-widest bg-[#E53935]/10 border border-[#E53935]/30 px-2.5 py-1 rounded-full mb-4">
              <ShieldCheck className="h-4 w-4" />
              <span>Full Carrier Governance</span>
            </div>
            
            <h2 className="text-display text-2xl sm:text-3xl font-black uppercase leading-tight tracking-tight">
              Why Families & Businesses Trust Us
            </h2>
            
            <p className="text-xs text-zinc-400 font-bold tracking-wider uppercase mt-2.5 leading-relaxed">
              We focus on building long-term local trust across Greater Manchester districts.
            </p>
            
            <div className="mt-8 overflow-hidden rounded-2xl border border-white/10 bg-zinc-900/40">
              <img 
                src="https://i.ibb.co/35z0dCWm/Chat-GPT-Image-May-31-2026-12-22-26-PM.png" 
                alt="Families and businesses trusting professional removals in Manchester" 
                title="Trusted Next Removals Manchester Customer Logistics Service"
                loading="lazy"
                width="600"
                height="450"
                referrerPolicy="no-referrer"
                className="w-full h-auto object-cover opacity-90"
              />
            </div>
          </div>

          <div className="lg:col-span-7 space-y-6 text-left">
            {trustFactors.map((f, idx) => (
              <div 
                key={idx} 
                className="p-5 sm:p-6 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.04] transition-all flex items-start gap-4"
              >
                <div className="bg-[#E53935] text-white p-2 sm:p-2.5 rounded-xl shrink-0 mt-0.5">
                  <CheckCircle className="h-4 w-4 sm:h-5 sm:w-5" />
                </div>
                <div>
                  <h3 className="font-sans text-xs sm:text-sm font-black text-white uppercase tracking-tight">
                    {f.title}
                  </h3>
                  <p className="text-[11px] sm:text-xs text-zinc-400 leading-relaxed font-semibold mt-2">
                    {f.description}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>


        {/* Section 5: Areas We Cover */}
        <div className="mb-24 text-left p-6 sm:p-10 p-12 border border-zinc-200 rounded-3xl relative overflow-hidden" id="about-areas">
          <div className="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
              <span className="text-[10px] font-black tracking-widest text-[#E53935] uppercase bg-red-50 border border-red-100 px-3 py-1 rounded-full">
                Regional Logistics
              </span>
              <h2 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase mt-4">
                Areas We Cover
              </h2>
              <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2.5 max-w-xl">
                We carry out physical removals across the whole of Greater Manchester, as well as Liverpool and the wider North West of England.
              </p>
            </div>
            
            <button 
              onClick={() => onNavigateToSection('areas-covered')}
              className="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-slate-950 text-white hover:bg-zinc-800 transition-colors text-xs font-black uppercase tracking-widest shrink-0 w-fit cursor-pointer"
            >
              <span>View Interactive Map</span>
              <ArrowRight className="h-4 w-4 text-[#E53935]" />
            </button>
          </div>

          <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            {mainCities.map((city) => (
              <div 
                key={city}
                className="p-3.5 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center gap-2 hover:border-[#E53935] hover:bg-white transition-colors capitalize text-xs sm:text-sm font-bold text-slate-800"
              >
                <div className="h-2 w-2 rounded-full bg-[#E53935]" />
                <span>{city}</span>
              </div>
            ))}
          </div>

          <p className="text-xs text-slate-500 font-semibold leading-relaxed mt-8 bg-zinc-50 rounded-xl p-4 border border-zinc-150 inline-block">
            Not sure whether we cover your location? If you are moving anywhere in the North West, just give us a call! We regularly carry out same-day cross-region transits.
          </p>
        </div>


        {/* Section 6: Ready to Book? Block */}
        <div className="rounded-3xl border border-zinc-200 p-8 sm:p-12 md:p-16 text-center bg-radial from-red-50/20 via-white to-white relative" id="about-cta">
          <div className="absolute inset-0 bg--[radial-gradient(ellipse_at_bottom,rgba(229,57,53,0.02),transparent_60%)] pointer-events-none" />
          
          <div className="max-w-2xl mx-auto space-y-6">
            <span className="text-[10px] font-black tracking-widest text-[#E53935] uppercase bg-[#E53935]/10 border border-[#E53935]/30 px-3 py-1 rounded-full">
              Get Started Today
            </span>
            
            <h2 className="text-display text-2xl sm:text-3xl lg:text-[34px] font-black text-slate-950 uppercase leading-tight tracking-tight">
              Ready to Book Your Move?
            </h2>
            
            <p className="text-sm sm:text-base text-slate-600 font-semibold leading-relaxed max-w-xl mx-auto">
              If you're planning a house move in Manchester, we'd love to help. Get in touch for a free quote with no obligation. We'll give you a clear price and answer any questions you have.
            </p>

            <div className="bg-[#E53935]/5 border border-[#E53935]/25 p-3.5 rounded-xl inline-block text-[11px] sm:text-xs text-[#E53935] font-black uppercase tracking-widest max-w-xs mx-auto">
              🔥 Same day bookings welcome. We respond fast.
            </div>

            <div className="pt-6 flex flex-col sm:flex-row items-center justify-center gap-4">
              <button
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-750 px-8 py-4 text-center text-xs font-black text-white uppercase tracking-widest transition-all shadow-md shadow-red-500/15 hover:shadow-lg active:scale-[0.98] cursor-pointer flex items-center justify-center gap-2"
              >
                <span>Get Free Quote</span>
                <ArrowRight className="h-4 w-4" />
              </button>
              
              <a
                href="tel:+447345889207"
                className="w-full sm:w-auto rounded-full bg-slate-950 hover:bg-zinc-800 px-8 py-4 text-center text-xs font-black text-white uppercase tracking-widest transition-all flex items-center justify-center gap-2 cursor-pointer"
              >
                <Phone className="h-3.5 w-3.5 text-[#E53935] fill-[#E53935]" />
                <span>Call Now (+44 7345 889207)</span>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  );
}
