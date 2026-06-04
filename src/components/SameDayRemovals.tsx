import React, { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { 
  Phone, 
  ArrowRight, 
  ChevronDown, 
  Info, 
  Sparkles,
  Zap, 
  AlertTriangle,
  Clock, 
  ShieldCheck, 
  Check, 
  CheckCheck, 
  MapPin, 
  HelpCircle, 
  Activity, 
  DollarSign,
  Undo2,
  CalendarDays,
  Flame,
  Frown,
  GraduationCap,
  Key,
  Home,
  MessageSquare,
  Heart
} from 'lucide-react';

interface SameDayRemovalsProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

export default function SameDayRemovals({ onQuoteTrigger, onNavigateToSection }: SameDayRemovalsProps) {
  const [openFaq, setOpenFaq] = useState<number | null>(null);

  const emergencySituations = [
    {
      title: "Removal company let you down",
      desc: "You had it booked. They cancelled this morning. You still need to move today. We'll do our best to step in.",
      icon: Frown
    },
    {
      title: "Chain collapse or completion date change",
      desc: "Property sales move unpredictably. When your solicitor calls with a new date, we respond fast.",
      icon: Activity
    },
    {
      title: "End of tenancy at short notice",
      desc: "Landlord needs the property back urgently, or you've found somewhere new and need to move immediately.",
      icon: CalendarDays
    },
    {
      title: "Emergency housing situation",
      desc: "Flooding, fire damage, heating failure, domestic circumstances. When a home becomes uninhabitable without warning, we help people move fast.",
      icon: Flame
    },
    {
      title: "Bought furniture you can't transport",
      desc: "Sofa, wardrobe, or appliance collected today and needs delivering to your home.",
      icon: Sparkles
    },
    {
      title: "Student emergency move",
      desc: "Eviction, flat issues, or a last-minute switch in student accommodation.",
      icon: GraduationCap
    },
    {
      title: "Got the keys earlier than expected",
      desc: "Great news, but now you need to move in sooner than planned.",
      icon: Key
    }
  ];

  const compareItems = [
    "We can't always guarantee the exact team size you might get with a planned booking",
    "Van size is based on what's available — for very large moves, this can sometimes mean two runs",
    "Availability is not guaranteed — if we're fully booked, we'll tell you honestly and help you find alternatives"
  ];

  const whyChooseSameDay = [
    {
      title: "We answer the phone",
      desc: "When you're in a stressful situation and you need help today, the last thing you need is voicemail. Call or WhatsApp us and you'll get a real response, fast.",
      icon: Phone
    },
    {
      title: "We're honest about availability",
      desc: "If we can't do it today, we'll tell you straight rather than stringing you along. We'd rather help you find an alternative than waste your time.",
      icon: CheckCheck
    },
    {
      title: "Fixed price, always",
      desc: "Even for same day and emergency moves, we quote a fixed price before we come out. No hourly rate that runs away. No invoice surprises at the end.",
      icon: DollarSign
    },
    {
      title: "Fully insured on every job",
      desc: "The urgency of a same day move doesn't change our insurance cover. Your belongings are protected the same as any standard removal.",
      icon: ShieldCheck
    },
    {
      title: "Local Manchester team",
      desc: "We know the streets, the traffic patterns, and the access quirks of Greater Manchester. That matters when speed is everything.",
      icon: MapPin
    },
    {
      title: "No judgment",
      desc: "Whatever the circumstances that led to a same day move, we're here to help — not to ask questions.",
      icon: Heart
    }
  ];

  const faqs = [
    {
      q: "How early do I need to call to get a same day removal?",
      a: "The earlier the better. We recommend calling before midday for same day slots. Morning calls give us the best chance of fitting you in. That said, if it's afternoon and you're in a genuine emergency, call anyway — we'll do what we can."
    },
    {
      q: "Can you move a full house the same day?",
      a: "Yes, in most cases. For very large homes — four or five bedrooms — same day moves can be harder to resource at short notice, but we've done it. Call us and describe what you have. We'll tell you what's possible today."
    },
    {
      q: "Do you charge more for same day removals?",
      a: "Yes, same day removals carry a small premium — typically 25 to 40% more than a standard booking. This reflects the cost of reorganising our schedule and prioritising your move. We'll always be upfront about the price before we come out."
    },
    {
      q: "What if I'm not fully packed when you arrive?",
      a: "We can still help. If you need packing assistance on the day, let us know when you call. We carry some boxes and materials, but for a full pack we'd need to factor in extra time and cost. The more you can pack before we arrive, the faster and cheaper the job will be."
    },
    {
      q: "Can you do same day moves at the weekend?",
      a: "Yes. We operate seven days a week including weekends. Weekend same day availability may be more limited, so call as early as possible."
    },
    {
      q: "What if you're fully booked?",
      a: "We'll tell you honestly and immediately. We won't keep you on hold hoping something frees up. If we can't help today, we'll try to suggest alternatives so you're not left without options."
    },
    {
      q: "Is a same day move fully insured?",
      a: "Yes. Goods in transit insurance and public liability cover applies on every same day job, exactly as it does on standard bookings. There is no reduction in cover for urgent moves."
    }
  ];

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.1,
        delayChildren: 0.1
      }
    }
  };

  const itemVariants = {
    hidden: { opacity: 0, y: 30 },
    visible: {
      opacity: 1,
      y: 0,
      transition: {
        type: "spring",
        stiffness: 90,
        damping: 15
      }
    },
    hover: { 
      y: -8, 
      scale: 1.02,
      borderColor: "rgba(229, 57, 53, 0.4)",
      boxShadow: "0 20px 25px -5px rgba(229, 57, 53, 0.08), 0 10px 10px -5px rgba(229, 57, 53, 0.04)"
    }
  };

  return (
    <div className="bg-white min-h-screen pt-4 pb-20 relative overflow-hidden" id="same-day-removals-page-root">
      
      {/* Design-packed blueprint background overlays */}
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.04),transparent_50%)] pointer-events-none" />
      <div className="absolute bottom-1/4 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.02),transparent_50%)] pointer-events-none" />

      {/* Hero Breadcrumb Header block with slide-down fade animation */}
      <motion.div 
        initial={{ opacity: 0, y: -20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6, ease: [0.16, 1, 0.3, 1] }}
        className="bg-zinc-50 border-b border-zinc-200 py-10 md:py-14 mb-16" 
        id="same-day-hero-bar"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 className="text-display text-2xl sm:text-3xl md:text-[38px] font-black tracking-tight text-slate-950 uppercase mt-0 leading-none">
                Same Day Removals Manchester
              </h1>
              <p className="text-sm font-semibold text-slate-500 mt-2">
                Fast, Reliable, Fully Insured Emergency Moving Support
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
              <span className="text-slate-950 font-bold">Same Day Removals</span>
            </div>
          </div>
        </div>
      </motion.div>

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        {/* Lead Split Section: Title H1 & Left Side Content / Right Image */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center mb-24" id="same-day-intro-grid">
          <motion.div 
            initial={{ opacity: 0, x: -30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.7, ease: [0.16, 1, 0.3, 1] }}
            className="lg:col-span-7 space-y-6 text-left"
          >
            <span className="inline-flex h-2 w-16 rounded-full bg-[#E53935]" />
            <h2 className="text-display text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-slate-950 leading-tight uppercase mt-0">
              Sometimes You Don't Have Two Weeks to Plan
            </h2>

            <p className="text-base sm:text-lg text-slate-950 font-bold leading-relaxed">
              Sometimes you don't even have two days. A chain collapses and your completion date moves forward overnight. A landlord issues notice with less notice than they should. A relationship ends and you need to be out now. A removal company cancels on you the morning of the move.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed font-semibold">
              These things happen in Manchester every day. When they happen to you, you need a removal team that answers the phone, moves quickly, and gets the job done properly — today. Whether you are dealing with an unexpected tenancy shift or rapid relocation, we are here to support you.
            </p>

            <p className="text-slate-600 text-sm sm:text-base leading-relaxed">
              That's what Next Removals is here for. We offer same day removals as well as standard <button onClick={() => onNavigateToSection('house-removals')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">house removals in Manchester</button>. If you have no time left to pack your own household items, you can combine this with our <button onClick={() => onNavigateToSection('packing-services')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">professional packing service Manchester</button> to secure everything prior to loading. To check if our rapid response trucks are available near you today, view our comprehensive <button onClick={() => onNavigateToSection('areas-covered')} className="text-[#E53935] hover:text-slate-950 underline font-black inline cursor-pointer border-none bg-transparent p-0">areas we serve</button>. For legal advice or tenancy updates during stressful household departures, you can review <a href="https://www.citizensadvice.org.uk/housing/renting-a-home/tenancy-agreements/" target="_blank" rel="noopener noreferrer" className="text-[#E53935] hover:text-[#E53935]/80 underline font-black inline-flex items-center gap-0.5">Citizens Advice guidelines on tenancy agreements and emergency situations</a>.
            </p>

            <div className="p-4 bg-red-50/60 border border-red-100 rounded-2xl flex items-center gap-3 max-w-xl text-xs font-semibold text-slate-800">
              <Zap className="h-5 w-5 text-[#E53935] shrink-0 animate-bounce" />
              <span><strong>Need quick help?</strong> Emergency vehicles are stationed across Greater Manchester right now.</span>
            </div>

            <div className="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <a
                href="tel:+447345889207"
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 transform hover:scale-105 active:scale-95 duration-200"
              >
                <Phone className="h-4.5 w-4.5" />
                <span>Call Now</span>
              </a>
              <a
                href="https://wa.link/um3ucf"
                target="_blank"
                rel="noopener noreferrer"
                className="w-full sm:w-auto rounded-full border border-green-500 bg-white hover:bg-green-50 text-green-600 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2 hover:shadow-md hover:shadow-green-500/5 transform hover:scale-105 active:scale-95 duration-200"
              >
                <MessageSquare className="h-4.5 w-4.5" />
                <span>WhatsApp Us</span>
              </a>
            </div>
          </motion.div>

          <motion.div 
            initial={{ opacity: 0, x: 30, scale: 0.95 }}
            whileInView={{ opacity: 1, x: 0, scale: 1 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.7, ease: [0.16, 1, 0.3, 1] }}
            className="lg:col-span-5" 
            id="same-day-hero-visual-card"
          >
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:rotate-1 hover:scale-[1.01] transition-all duration-300">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img 
                  src="https://i.ibb.co/RVLgMGn/23769.jpg" 
                  alt="Next Removals same-day rapid response removal transit van parked in Manchester" 
                  title="Same Day Removals Transit Van - Next Removals"
                  loading="lazy"
                  width="500"
                  height="375"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                />
                <div className="absolute top-4 left-4 bg-[#E53935] text-white font-sans text-[9px] font-black tracking-widest uppercase px-3.5 py-1.5 rounded-full select-none shadow-sm flex items-center gap-1.5 animate-pulse">
                  <span className="h-1.5 w-1.5 rounded-full bg-white block animate-ping" />
                  EMERGENCY DISPATCH ON-CALL
                </div>
              </div>
            </div>
          </motion.div>
        </div>

        {/* When You Need Same Day Removals Section */}
        <div className="py-20 border-t border-zinc-200 mb-24 relative" id="when-you-need-section">
          <div className="max-w-3xl text-left mb-16 relative">
            <h2 className="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-950 uppercase tracking-tight mt-0">
              When You Need Same Day Removals
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2 uppercase tracking-wide">
              People book same day removals for all kinds of reasons. Here are the situations we deal with most across Greater Manchester:
            </p>
          </div>

          <motion.div 
            variants={containerVariants}
            initial="hidden"
            whileInView="visible"
            viewport={{ once: true, margin: "-100px" }}
            className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 text-left z-10 relative"
          >
            {emergencySituations.map((item, idx) => {
              const IconComp = item.icon;
              return (
                <motion.div 
                  key={idx} 
                  variants={itemVariants}
                  whileHover="hover"
                  className="group relative p-8 rounded-3xl bg-zinc-50 hover:bg-white border border-zinc-200 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden cursor-default min-h-[220px]"
                >
                  <span className="text-7xl text-slate-200/20 group-hover:text-red-500/5 select-none absolute right-6 bottom-4 font-mono font-black pointer-events-none transition-colors duration-300">
                    {String(idx + 1).padStart(2, '0')}
                  </span>

                  <div className="space-y-4 relative z-10">
                    <div className="flex items-center justify-between">
                      <div className="h-12 w-12 rounded-2xl bg-white border border-zinc-200 group-hover:border-[#E53935] text-slate-900 group-hover:text-white group-hover:bg-[#E53935] flex items-center justify-center shadow-sm group-hover:shadow-md group-hover:shadow-red-500/15 duration-350 transition-all transform group-hover:scale-110">
                        <IconComp className="h-5 w-5 stroke-[2] shrink-0" />
                      </div>
                    </div>

                    <div className="space-y-2">
                      <h3 className="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight leading-normal group-hover:text-red-700 transition-colors">
                        {item.title}
                      </h3>
                      <p className="text-xs text-slate-600 font-semibold leading-relaxed max-w-[95%]">
                        {item.desc}
                      </p>
                    </div>
                  </div>
                </motion.div>
              );
            })}
          </motion.div>

          <motion.div 
            initial={{ opacity: 0, y: 15 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.5 }}
            className="mt-12 p-5 bg-zinc-50 border border-zinc-200 rounded-3xl text-left font-semibold relative z-10 max-w-4xl shadow-xs"
          >
            <p className="text-slate-800 text-sm leading-relaxed flex items-center gap-3">
              <span className="flex h-5 w-5 rounded-full bg-red-100 text-[#E53935] items-center justify-center text-xs shrink-0 font-bold font-mono">!</span>
              <span><strong>Whatever your situation, call us.</strong> We won't judge how it happened. We'll just focus on whether we can help you today.</span>
            </p>
          </motion.div>
        </div>

        {/* Pricing Estimator & Premium Costs Section */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center py-20 border-t border-zinc-200 mb-24" id="same-day-cost-details">
          <motion.div 
            initial={{ opacity: 0, x: -30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.6 }}
            className="lg:col-span-7 text-left space-y-6"
          >
            <span className="inline-flex h-2 w-16 bg-[#E53935] rounded-full" />
            <h2 className="text-display text-2xl sm:text-3xl md:text-3xl font-black text-slate-950 uppercase mt-0 lg:leading-tight">
              How Much Do Same Day Removals Cost in Manchester?
            </h2>
            
            <p className="text-slate-900 text-sm sm:text-base font-bold leading-relaxed">
              Same day removals cost slightly more than planned bookings. That's honest and it's the reality across all removal companies — last-minute availability has a premium because it means reorganising schedules and prioritising your job above others.
            </p>

            <p className="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">
              Same day moves typically run <strong>25 to 40% more</strong> than the equivalent standard booking. The exact premium depends on timing, availability, and how much notice we have.
            </p>

            <p className="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">
              To support you fully in a stressful event, we arrange complete packaging and loading helpers, ensuring even the physical burden of putting fragile pieces inside boxes is fully handled.
            </p>

            <p className="text-slate-600 text-xs sm:text-sm leading-relaxed">
              What we always give you is a <strong>fixed price</strong> over the phone before we come out. You won't get to the end of the job and find a different number on the invoice.
            </p>

            <div className="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <a
                href="tel:+447345889207"
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 cursor-pointer transform hover:scale-105 active:scale-95 duration-200"
              >
                <Phone className="h-4.5 w-4.5" />
                <span>Call Now</span>
              </a>
            </div>
          </motion.div>

          <motion.div 
            initial={{ opacity: 0, x: 30, scale: 0.95 }}
            whileInView={{ opacity: 1, x: 0, scale: 1 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.6 }}
            className="lg:col-span-5"
          >
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:scale-[1.01] transition-all duration-300">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img 
                  src="https://i.ibb.co/sd1qywtN/18194.jpg" 
                  alt="Professional packing boxes and wrapping materials ready for same-day emergency removal loading" 
                  title="Packaging and Protection Equipment - Next Removals"
                  loading="lazy"
                  width="500"
                  height="375"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                />
                <div className="absolute top-4 right-4 bg-emerald-500 text-white font-sans text-[9px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full select-none shadow-sm flex items-center gap-1">
                  <span>PACKING EQUIPMENT INCLUDED</span>
                </div>
              </div>
            </div>
          </motion.div>
        </div>

        {/* Same Day Removals vs Standard Removals with beautiful split images */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center py-20 border-t border-zinc-200 mb-24" id="comparison-section">
          <motion.div 
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.6 }}
            className="lg:col-span-7 text-left space-y-6"
          >
            <h2 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase mt-0">
              Same Day vs Standard Removals
            </h2>
            
            <p className="text-slate-900 text-sm font-bold leading-relaxed">
              The service itself is identical. Same team, same van, same furniture blankets and protection, same fully insured job.
            </p>

            <p className="text-slate-600 text-xs sm:text-sm font-semibold leading-relaxed">
              The difference is timing. A standard removal is planned days or weeks in advance, giving us time to arrange the optimal crew and vehicle for your specific move. A same day removal works with whoever is available today and whatever we can rearrange in our schedule.
            </p>

            <p className="text-slate-600 text-xs sm:text-sm leading-relaxed">
              If there's any chance you can give us even 24 to 48 hours' notice, that improves everything — availability, price, and team size. But if today is what you need, call us and we'll see what we can do.
            </p>
          </motion.div>

          <motion.div 
            initial={{ opacity: 0, scale: 0.95 }}
            whileInView={{ opacity: 1, scale: 1 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.6 }}
            className="lg:col-span-5"
          >
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:scale-[1.01] transition-all duration-300">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img 
                  src="https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg" 
                  alt="Next Removals loaders lifting heavy items and organizing the transit unit with packing blankets" 
                  title="Rapid Move Operations Van - Next Removals"
                  loading="lazy"
                  width="500"
                  height="375"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                />
              </div>
            </div>
          </motion.div>
        </div>

        {/* Why Call Next Removals for Same Day Section with hover pop animations */}
        <div className="py-20 border-t border-zinc-200 mb-24 relative overflow-hidden" id="why-choose-same-day-section">
          <div className="max-w-3xl text-left mb-16">
            <h2 className="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-950 uppercase tracking-tight mt-0">
              Why Call Next Removals for Same Day?
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed mt-2 uppercase tracking-wide">
              We stand apart during last-minute emergencies. Here is how we safeguard your move:
            </p>
          </div>

          <motion.div 
            variants={containerVariants}
            initial="hidden"
            whileInView="visible"
            viewport={{ once: true, margin: "-100px" }}
            className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"
          >
            {whyChooseSameDay.map((item, key) => {
              const IconComponent = item.icon;
              return (
                <motion.div 
                  key={key} 
                  variants={itemVariants}
                  whileHover="hover"
                  className="p-8 border border-zinc-200 rounded-3xl bg-white hover:shadow-lg transition-all duration-200 text-left space-y-4"
                >
                  <div className="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] border border-red-100 group-hover:bg-[#E53935] group-hover:text-white transition-colors duration-300">
                    <IconComponent className="h-5 w-5 stroke-[2]" />
                  </div>
                  <h3 className="font-sans text-sm sm:text-base font-black text-slate-950 uppercase tracking-tight m-0">
                    {item.title}
                  </h3>
                  <p className="text-xs text-slate-500 font-semibold leading-relaxed">
                    {item.desc}
                  </p>
                </motion.div>
              );
            })}
          </motion.div>
        </div>

        {/* Areas We Cover for Same Day Removals as an elegant split container */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center py-20 border-t border-zinc-200 mb-24" id="areas-covered-same-day">
          <motion.div 
            initial={{ opacity: 0, x: -30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.6 }}
            className="lg:col-span-7 text-left space-y-4"
          >
            <span className="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 px-3 py-1.5 rounded-full inline-block select-none">
              RAPID DEPLOYMENT GEOGRAPHY
            </span>
            <h2 className="text-display text-2xl sm:text-3xl md:text-3xl font-black text-slate-950 uppercase mt-0">
              Areas We Cover for Same Day Removals
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 font-bold leading-relaxed uppercase tracking-tight">
              We respond to same day removal requests across Manchester and Greater Manchester, including:
            </p>

            <div className="p-8 border border-zinc-250 bg-zinc-50 rounded-3xl space-y-4">
              <p className="text-slate-850 text-xs sm:text-sm font-bold leading-relaxed m-0">
                Manchester city centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, Chorlton, Didsbury, Fallowfield, Ancoats, Sale, Stretford, Eccles, Withington, and surrounding areas.
              </p>
              <p className="text-slate-600 text-xs font-semibold leading-relaxed m-0">
                The closer you are to central Manchester, the faster we can reach you. If you're in outer Greater Manchester, call us — we'll give you an honest timeframe.
              </p>

              <button 
                onClick={() => onNavigateToSection('areas-covered')}
                className="inline-flex items-center gap-2 text-xs font-black uppercase text-[#E53935] hover:text-red-700 tracking-widest transition-all cursor-pointer pt-2 group"
              >
                <span>View Interactive Coverage Map</span>
                <ArrowRight className="h-4 w-4 transform group-hover:translate-x-1.5 duration-200" />
              </button>
            </div>
          </motion.div>

          <motion.div 
            initial={{ opacity: 0, x: 30, scale: 0.95 }}
            whileInView={{ opacity: 1, x: 0, scale: 1 }}
            viewport={{ once: true, margin: "-100px" }}
            transition={{ duration: 0.6 }}
            className="lg:col-span-5"
          >
            <div className="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-3 shadow-md transform hover:scale-[1.01] transition-all duration-300">
              <div className="relative overflow-hidden rounded-2xl aspect-[4/3] bg-zinc-150">
                <img 
                  src="https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg" 
                  alt="Movers packing transit crates and secure logistics on the ground in Greater Manchester" 
                  title="Loaders Packing Boxes Carefully - Next Removals"
                  loading="lazy"
                  width="500"
                  height="375"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                />
              </div>
            </div>
          </motion.div>
        </div>

        {/* CLOSING CTA SECTION with a responsive scaling transition */}
        <motion.div 
          initial={{ opacity: 0, scale: 0.98 }}
          whileInView={{ opacity: 1, scale: 1 }}
          viewport={{ once: true, margin: "-100px" }}
          transition={{ duration: 0.6 }}
          className="p-8 sm:p-14 border border-zinc-200 rounded-3xl bg-zinc-50 mb-12 text-left relative overflow-hidden" 
          id="final-closing-block"
        >
          <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,rgba(229,57,53,0.04),transparent_55%)] pointer-events-none" />
          
          <div className="max-w-3xl text-left space-y-6 relative z-10">
            <span className="inline-flex h-2 w-16 bg-[#E53935] rounded-full" />
            <h2 className="text-display text-2xl sm:text-3xl md:text-4xl font-black text-slate-950 uppercase mt-0">
              Need to Move Today in Manchester? Call Us Now
            </h2>
            <p className="text-slate-600 text-xs sm:text-sm font-semibold leading-relaxed">
              Don't spend time searching. Call Next Removals and find out in minutes whether we have availability today. We're honest, fast, and fully insured — and if we can help you today, we will.
            </p>

            <div className="flex flex-col sm:flex-row items-center gap-4 pt-4">
              <a
                href="tel:+447345889207"
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 cursor-pointer transform hover:scale-105 active:scale-95 duration-200"
              >
                <Phone className="h-4.5 w-4.5 animate-pulse" />
                <span>Call Now</span>
              </a>
              <a
                href="https://wa.link/um3ucf"
                target="_blank"
                rel="noopener noreferrer"
                className="w-full sm:w-auto rounded-full border border-green-500 bg-white hover:bg-green-50 text-green-600 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2 hover:shadow-md hover:shadow-green-500/5 cursor-pointer transform hover:scale-105 active:scale-95 duration-200"
              >
                <MessageSquare className="h-4.5 w-4.5" />
                <span>WhatsApp Us</span>
              </a>
              <button
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full border border-zinc-200 bg-white hover:bg-zinc-50 text-slate-900 font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all flex items-center justify-center gap-2 cursor-pointer shadow-sm transform hover:scale-105 active:scale-95 duration-200"
              >
                <CheckCheck className="h-4 w-4 text-[#E53935]" />
                <span>Get Free Quote</span>
              </button>
            </div>
          </div>
        </motion.div>

      </div>
    </div>
  );
}
