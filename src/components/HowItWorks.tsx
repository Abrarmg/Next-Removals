import React from 'react';
import { motion } from 'motion/react';
import { PhoneCall, Laptop, Armchair } from 'lucide-react';

export default function HowItWorks() {
  const brandName = "Next Removals";

  const steps = [
    {
      num: '1',
      bgColor: 'bg-[#FF9800]',
      shadowColor: 'shadow-orange-500/20',
      icon: <PhoneCall className="h-10 w-10 text-[#800000]" strokeWidth={1.5} />,
      text: "Get in touch with us by calling or via our request a quote form"
    },
    {
      num: '2',
      bgColor: 'bg-[#00BCD4]',
      shadowColor: 'shadow-cyan-500/20',
      icon: <Laptop className="h-10 w-10 text-[#800000]" strokeWidth={1.5} />,
      text: "Home visit or video call to discuss your move"
    },
    {
      num: '3',
      bgColor: 'bg-[#9C27B0]',
      shadowColor: 'shadow-purple-500/20',
      icon: <Armchair className="h-10 w-10 text-[#800000]" strokeWidth={1.5} />,
      text: "Sit back and relax while our expert movers take care of all the heavy lifting for you"
    }
  ];

  return (
    <section id="how-it-works" className="py-24 md:py-32 bg-white border-b border-zinc-200 scroll-mt-12 overflow-hidden relative">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
        
        {/* 1. Header Structure & Typography */}
        <div className="text-center relative select-none pointer-events-none mb-4" id="how-it-works-header-container">
          {/* Top Layer: Outline-style backdrop heading */}
          <span 
            className="block text-4xl sm:text-6xl md:text-7xl lg:text-[84px] font-black tracking-[0.15em] text-transparent leading-none uppercase select-none"
            style={{ 
              WebkitTextStroke: '2px rgba(15, 23, 42, 0.08)', 
              WebkitTextFillColor: 'transparent',
              fontFamily: 'Inter, system-ui, sans-serif'
            }}
            id="how-it-works-backdrop-text"
          >
            3 STEP PROCESS
          </span>

          {/* Sub-badge Accent & Main Heading Row */}
          <div className="mt-4 md:mt-2 flex flex-col items-center justify-center pointer-events-auto" id="how-it-works-headings">
            <div className="flex items-center justify-center gap-2.5 mb-3" id="how-it-works-badge">
              <div className="w-8 h-[2px] bg-[#E53935]" />
              <span className="text-[10px] sm:text-xs font-black tracking-widest text-slate-500 uppercase">
                THE SIMPLE SOLUTION TO MOVING
              </span>
            </div>

            <h2 className="text-display text-2xl sm:text-3xl md:text-[36px] font-black tracking-tight text-slate-950 max-w-2xl mx-auto leading-tight uppercase" id="how-it-works-main-title">
              When You Use {brandName}, Moving Is Easy.
            </h2>
          </div>
        </div>

        {/* 2 & 3. 3-Step Process Layout with Curved Connector Line */}
        <div className="relative mt-20 md:mt-24 isolate" id="how-it-works-steps-container">
          
          {/* Subtle connecting curved dashed line (behind cards, hidden on mobile) */}
          <div className="absolute top-[80px] sm:top-[90px] md:top-[96px] left-[18%] right-[18%] hidden md:block z-0 h-16 pointer-events-none" id="how-it-works-connector-line">
            <svg className="w-full h-full" viewBox="0 0 100 20" fill="none" preserveAspectRatio="none">
              <path 
                d="M 5,10 Q 27.5,22 50,10 T 95,10" 
                stroke="#CBD5E1" 
                strokeWidth="2" 
                strokeDasharray="6 6" 
                fill="none" 
              />
            </svg>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-16 md:gap-8 lg:gap-12 relative z-10" id="how-it-works-grid">
            {steps.map((step, idx) => (
              <motion.div 
                key={step.num}
                initial={{ opacity: 0, y: 30 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.5, delay: idx * 0.15 }}
                className="flex flex-col items-center text-center group"
                id={`how-it-works-step-${step.num}`}
              >
                {/* Circle Container element */}
                <div 
                  className="relative w-40 h-40 sm:w-44 sm:h-44 md:w-48 md:h-48 rounded-full bg-white shadow-[0_20px_45px_-12px_rgba(0,0,0,0.06),0_1px_4px_0_rgba(0,0,0,0.01)] border-2 border-zinc-100/90 flex items-center justify-center transition-transform duration-300 group-hover:scale-[1.03] z-10"
                  id={`how-it-works-circle-${step.num}`}
                >
                  {/* Overlapping Numbered Badge at top-left edge */}
                  <div 
                    className={`absolute -top-1 -left-1 sm:-top-2 sm:-left-2 h-10 w-10 sm:h-11 sm:w-11 rounded-full text-white font-extrabold text-xs sm:text-sm flex items-center justify-center shadow-lg ${step.bgColor} ${step.shadowColor} select-none`}
                    id={`how-it-works-number-${step.num}`}
                  >
                    {step.num}
                  </div>

                  {/* Clean line-art icon centered */}
                  <div className="flex items-center justify-center" id={`how-it-works-icon-wrapper-${step.num}`}>
                    {step.icon}
                  </div>
                </div>

                {/* 4. Step Text & Content Alignment */}
                <div className="mt-8 px-4" id={`how-it-works-content-${step.num}`}>
                  <p className="text-slate-700 text-xs sm:text-sm font-semibold leading-relaxed tracking-tight max-w-[245px] mx-auto uppercase font-sans">
                    {step.text}
                  </p>
                </div>
              </motion.div>
            ))}
          </div>

        </div>

      </div>
    </section>
  );
}
