import { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { ChevronDown, MessageCircleQuestion } from 'lucide-react';
import { fagsData } from '../data';

export default function FAQs() {
  const [openId, setOpenId] = useState<string | null>('faq-1');

  const toggleFAQ = (id: string) => {
    setOpenId(openId === id ? null : id);
  };

  return (
    <section id="faqs" className="py-20 md:py-28 bg-[#fcfdfd] border-t border-zinc-200 scroll-mt-12 overflow-hidden">
      <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        
        {/* Header content block */}
        <div className="mx-auto max-w-2xl text-center space-y-3 mb-16">
          <h2 className="text-display text-3xl font-extrabold tracking-tight text-slate-1000 sm:text-4xl text-slate-900 uppercase">
            Frequently Asked Questions
          </h2>
          <div className="h-1.5 w-16 bg-[#E53935] mx-auto" />
          <p className="text-sm text-slate-500 leading-relaxed font-semibold">
            Find answers to common questions about house moves, pricing structures, packing boxes, and insurance arrangements.
          </p>
        </div>

        {/* Dynamic Accordion list */}
        <div className="space-y-4">
          {fagsData.map((faq, idx) => {
            const isOpen = openId === faq.id;
            return (
              <motion.div
                key={faq.id}
                initial={{ opacity: 0, y: 15 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.4, delay: idx * 0.05 }}
                className="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-s transition-all duration-300"
              >
                {/* Trigger Row */}
                <button
                  onClick={() => toggleFAQ(faq.id)}
                  aria-expanded={isOpen}
                  className="flex w-full items-center justify-between gap-4 p-6 text-left transition-colors hover:bg-slate-50/50 cursor-pointer"
                >
                  <span className="text-display text-sm font-black text-slate-900 md:text-base pr-4 uppercase tracking-normal">
                    {faq.question}
                  </span>
                  
                  <span className={`flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-600 border border-zinc-200 transition-all duration-300 ${
                    isOpen ? 'rotate-180 bg-red-50 text-[#E53935] border-[#E53935]/35' : ''
                  }`}>
                    <ChevronDown className="h-4 w-4" />
                  </span>
                </button>

                {/* Expanding body with height limits */}
                <AnimatePresence initial={false}>
                  {isOpen && (
                    <motion.div 
                      initial={{ height: 0, opacity: 0 }}
                      animate={{ height: 'auto', opacity: 1 }}
                      exit={{ height: 0, opacity: 0 }}
                      transition={{ duration: 0.25 }}
                      className="border-t border-zinc-150 overflow-hidden"
                    >
                      <div className="p-6 text-xs text-slate-650 leading-relaxed font-semibold bg-slate-50/40">
                        {faq.answer}
                      </div>
                    </motion.div>
                  )}
                </AnimatePresence>
              </motion.div>
            );
          })}
        </div>

        {/* Alternate reach-out info card */}
        <div className="mt-12 text-center rounded-2xl border border-zinc-200 p-6 bg-slate-50">
          <p className="text-xs text-slate-600 font-extrabold flex items-center justify-center gap-2 uppercase tracking-wide">
            <MessageCircleQuestion className="h-4.5 w-4.5 text-[#E53935] shrink-0" />
            <span>Have a specific removal concern or booking date query?</span>
          </p>
          <a
            href="tel:+447345889207"
            className="inline-block mt-3 text-sm font-black text-[#E53935] hover:text-[#c62828] uppercase tracking-wider"
          >
            Call +44 7345 889207 for direct advice from our Manchester dispatch team →
          </a>
        </div>

      </div>
    </section>
  );
}
