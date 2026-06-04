import React from 'react';
import { motion } from 'motion/react';
import { Zap, Shield, Package, Truck, Phone, MapPin } from 'lucide-react';

export default function WhyChooseUs() {
  const pillars = [
    {
      id: 'same-day',
      icon: <Zap className="h-5 w-5" />,
      title: 'Same Day Moving',
      desc: 'Need to move today? We can often help, even on short notice.',
      gridSpan: 'md:col-span-4'
    },
    {
      id: 'fully-insured',
      icon: <Shield className="h-5 w-5" />,
      title: 'Fully Insured',
      desc: 'Your belongings are covered from the moment we lift them.',
      gridSpan: 'md:col-span-2'
    },
    {
      id: 'packing-available',
      icon: <Package className="h-5 w-5" />,
      title: 'Packing Available',
      desc: "We'll handle the boxes so you don't have to.",
      gridSpan: 'md:col-span-3'
    },
    {
      id: 'furniture-protection',
      icon: <Truck className="h-5 w-5" />,
      title: 'Furniture Protection',
      desc: 'We wrap and protect your furniture before it moves an inch.',
      gridSpan: 'md:col-span-3'
    },
    {
      id: 'fast-response',
      icon: <Phone className="h-5 w-5" />,
      title: 'Fast Response',
      desc: 'Reach us by phone or WhatsApp. We get back to you quickly.',
      gridSpan: 'md:col-span-2'
    },
    {
      id: 'local-team',
      icon: <MapPin className="h-5 w-5" />,
      title: 'Local Manchester Team',
      desc: 'We know the streets, the traffic, and the tricks to make your move faster.',
      gridSpan: 'md:col-span-4'
    }
  ];

  return (
    <section id="why-choose" className="py-20 md:py-26 bg-zinc-50 scroll-mt-12 border-b border-zinc-200 relative overflow-hidden">
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none" />
      
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">
        
        {/* Split Layout */}
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16 lg:items-start">
          
          {/* Left Column: Narrative Copy & Statistics */}
          <motion.div 
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.5 }}
            className="lg:col-span-5 space-y-8 lg:sticky lg:top-24"
          >
            <div className="space-y-4">
              <h2 className="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-[1.2] uppercase">
                We Are The Best <br className="hidden sm:inline" />
                House Removal Company <br className="hidden sm:inline" />
                In Manchester
              </h2>
              <div className="h-1.5 w-16 bg-[#E53935]" />
            </div>

            {/* Core exact requested body text copy */}
            <div className="space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed font-semibold">
              <p>
                Moving house is stressful enough. The last thing you need is a removal company that shows up late, rushes your belongings, or hits you with surprise fees on the day.
              </p>
              <p>
                At Next Removals, we do things differently. We're a local Manchester team, and we treat every move like it's our own. From the moment you get in touch to the last box carried through your door, you'll know exactly what's happening and who to call.
              </p>
            </div>

            {/* Clean structural secondary checklist pointer */}
            <div className="p-5 border-l-4 border-[#E53935] bg-white rounded-r-2xl border border-zinc-200 border-l-0 shadow-sm">
              <p className="font-bold text-slate-900 text-sm leading-none uppercase tracking-wide">
                Here's what you get when you book with us:
              </p>
            </div>

            {/* Simple elegant statistics display with clean negative space */}
            <div className="grid grid-cols-2 gap-4 pt-4 border-t border-zinc-200">
              <div className="p-4 bg-white border border-zinc-200 rounded-2xl shadow-xs">
                <p className="text-2xl font-black text-[#E53935] tracking-tight">100%</p>
                <p className="mt-1 text-[9px] font-black text-slate-500 uppercase tracking-widest leading-none">Satisfaction Guaranteed</p>
              </div>
              <div className="p-4 bg-white border border-zinc-200 rounded-2xl shadow-xs">
                <p className="text-2xl font-black text-slate-950 tracking-tight">2,400+</p>
                <p className="mt-1 text-[9px] font-black text-slate-500 uppercase tracking-widest leading-none">Houses Relocated</p>
              </div>
            </div>
          </motion.div>

          {/* Right Column: Premium Engineered Bento Grid of value pillars */}
          <div className="lg:col-span-7">
            <div className="grid grid-cols-1 md:grid-cols-6 gap-6">
              {pillars.map((pillar, idx) => (
                <motion.div 
                  key={pillar.id}
                  initial={{ opacity: 0, y: 30 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.5, delay: idx * 0.05 }}
                  className={`col-span-1 ${pillar.gridSpan} group rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 transition-all duration-300 ease-out shadow-xs hover:border-[#E53935]/60 hover:-translate-y-0.5 hover:shadow-md`}
                >
                  {/* Icon with rigid, small geometric container */}
                  <div className="flex h-12 w-12 items-center justify-center rounded-2xl border border-zinc-200 bg-zinc-50 text-[#E53935] transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-[#E53935]/10 group-hover:border-[#E53935]/30 mb-5 shrink-0 shadow-2xs">
                    {pillar.icon}
                  </div>

                  <h3 className="text-slate-950 font-bold tracking-tight text-lg leading-tight mb-2 uppercase">
                    {pillar.title}
                  </h3>
                  
                  <p className="text-slate-600 text-sm leading-relaxed font-semibold">
                    {pillar.desc}
                  </p>
                </motion.div>
              ))}
            </div>
          </div>

        </div>
      </div>
    </section>
  );
}
