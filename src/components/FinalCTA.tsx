import { motion } from 'motion/react';
import { Phone } from 'lucide-react';

interface FinalCTAProps {
  onQuoteTrigger: () => void;
}

export default function FinalCTA({ onQuoteTrigger }: FinalCTAProps) {
  return (
    <section className="relative overflow-hidden bg-white py-20 text-slate-900 md:py-28 font-sans border-t border-zinc-200">
      <div className="absolute inset-x-0 bottom-0 h-1/2 bg-[radial-gradient(ellipse_at_bottom,rgba(229,57,53,0.02),transparent_70%)]" />

      <motion.div 
        initial={{ opacity: 0, y: 25 }}
        whileInView={{ opacity: 1, y: 0 }}
        viewport={{ once: true }}
        transition={{ duration: 0.5 }}
        className="relative mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 text-center space-y-8 z-10"
      >
        


        <div className="space-y-4">
          <h2 className="text-display text-3xl font-black tracking-tight sm:text-5xl text-slate-950 uppercase leading-snug">
            Ready to Move? Get Your Free Quote Today
          </h2>
          <p className="mx-auto max-w-3xl text-sm leading-relaxed text-slate-600 font-semibold opacity-95">
            Don't leave your move to chance. Next Removals is Manchester's trusted house removal company, and we're ready when you are. Call us now or fill in the quick quote form and we'll get back to you fast. Same day bookings welcome.
          </p>
        </div>

        {/* Action Button Row */}
        <div className="flex flex-col sm:flex-row items-center justify-center gap-4 max-w-xl mx-auto pt-4 relative">
          <button
            onClick={onQuoteTrigger}
            className="w-full sm:w-64 h-12 rounded-full bg-[#E53935] px-8 text-center text-xs font-black text-white hover:bg-[#c62828] shadow-md hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer uppercase tracking-widest flex items-center justify-center"
          >
            Get Free Quote
          </button>

          <a
            href="tel:+447345889207"
            className="w-full sm:w-64 h-12 inline-flex items-center justify-center gap-2.5 rounded-full border-2 border-zinc-200 bg-white px-8 text-xs font-black text-slate-800 hover:bg-slate-50 transition-all uppercase tracking-widest cursor-pointer"
          >
            <Phone className="h-4 w-4 text-[#E53935]" />
            <span>Call Now: +44 7345 889207</span>
          </a>
        </div>

        {/* Trust summary markers */}
        <div className="flex flex-wrap justify-center gap-x-8 gap-y-3 font-mono text-[9px] tracking-widest text-slate-400 font-bold uppercase pt-8 border-t border-zinc-200">
          <span>✓ NO BOOKING DEPOSITS</span>
          <span>✓ FULL ALL-RISK ASSURANCES</span>
          <span>✓ PICCADILLY MCR LOCATION</span>
        </div>
      </motion.div>
    </section>
  );
}
