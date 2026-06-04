import React, { useState } from 'react';
import { motion } from 'motion/react';
import { MapPin, ChevronRight, X } from 'lucide-react';
import { regionalAreas } from '../data';

interface AreasCoveredProps {
  onAreaBadgeClick: (tag: string) => void;
  onViewAllClick: () => void;
}

export default function AreasCovered({ onAreaBadgeClick, onViewAllClick }: AreasCoveredProps) {
  const [expandedShowAll, setExpandedShowAll] = useState(false);

  return (
    <section id="areas-covered" className="py-20 md:py-28 bg-white border-y border-zinc-200 scroll-mt-12 overflow-hidden relative">
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none" />

      <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 relative z-10">
        <motion.div 
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.5 }}
          className="space-y-8 text-center"
        >
          <div className="space-y-4">
            <h2 className="text-display text-3xl font-extrabold tracking-tight sm:text-4xl text-slate-950 uppercase">
              Covering Manchester and Greater Manchester
            </h2>
            <p className="text-sm text-slate-650 leading-relaxed font-semibold max-w-2xl mx-auto">
              We carry out house removals across the whole of Greater Manchester and beyond. If you're searching for a removal company near me, chances are we cover your area. Whether you're moving within Manchester city centre or relocating from one side of Greater Manchester to the other, our local team knows the roads and gets there on time.
            </p>
          </div>

          {/* Region Badges Cloud */}
          <div className="pt-2">
            <p className="text-[10px] uppercase font-black text-slate-500 tracking-wider mb-4">
              Select your area to check coverage and request a quote:
            </p>
            
            <div className="flex flex-wrap justify-center gap-2.5 max-w-3xl mx-auto">
              {regionalAreas.map((area) => (
                <button
                  key={area.name}
                  onClick={() => {
                    onAreaBadgeClick(area.name);
                  }}
                  className="inline-flex items-center gap-1.5 rounded-full bg-zinc-50 px-4 py-2.5 text-xs font-bold text-slate-700 border border-zinc-200 hover:border-[#E53935] hover:text-white hover:bg-[#E53935] transition-all cursor-pointer hover:scale-[1.01]"
                >
                  <MapPin className="h-3 w-3 text-[#E53935] shrink-0 group-hover:text-white" />
                  <span>{area.name}</span>
                </button>
              ))}
            </div>
          </div>

          {/* Mandated explicit link to '/areas-we-cover' */}
          <div className="pt-4">
            <button
              onClick={() => {
                setExpandedShowAll(true);
                onViewAllClick();
              }}
              className="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-[#E53935] hover:text-red-500 transition-colors cursor-pointer"
            >
              <span>View all areas we serve</span>
              <ChevronRight className="h-3.5 w-3.5" />
            </button>
          </div>
        </motion.div>
      </div>

      {/* Auxiliary Region details drawer/popup when View All is clicked */}
      {expandedShowAll && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" role="dialog" aria-modal="true">
          <div className="fixed inset-0 bg-slate-950/70 backdrop-blur-md" onClick={() => setExpandedShowAll(false)} />
          <div className="relative w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl transition-all border border-zinc-300 p-6 flex flex-col z-10">
            <div className="flex justify-between items-center border-b border-zinc-200 pb-4">
              <div>
                <h3 className="text-display text-lg font-black text-slate-950 uppercase">Next Removals • Coverage Index</h3>
                <p className="text-[10px] text-slate-500 font-bold">Comprehensive list of physical Greater Manchester sectors we service</p>
              </div>
              <button 
                onClick={() => setExpandedShowAll(false)} 
                className="rounded-full p-2 text-slate-400 hover:text-slate-950 hover:bg-slate-50 border border-transparent hover:border-zinc-200 transition-colors cursor-pointer"
                aria-label="Close"
              >
                <X className="h-5 w-5" />
              </button>
            </div>

            <div className="py-6 overflow-y-auto max-h-[50vh] grid grid-cols-2 gap-4">
              {regionalAreas.map((area) => (
                <div key={area.name} className="p-4 bg-slate-50 border border-zinc-200 rounded-2xl flex items-center gap-2">
                  <div className="h-2 w-2 rounded-full bg-[#E53935]" />
                  <span className="font-black text-xs text-slate-900 uppercase">{area.name}</span>
                </div>
              ))}
            </div>

            <div className="border-t border-zinc-200 pt-4 flex gap-3">
              <button onClick={() => setExpandedShowAll(false)} className="flex-1 rounded-full border border-slate-300 text-center text-xs font-black uppercase tracking-wider py-2.5 text-slate-700 hover:bg-slate-50 cursor-pointer">
                Close
              </button>
              <a href="tel:+447345889207" className="flex-1 rounded-full bg-[#E53935] hover:bg-[#c62828] text-center text-xs font-black uppercase tracking-wider py-2.5 text-white">
                Call: +44 7345 889207
              </a>
            </div>
          </div>
        </div>
      )}
    </section>
  );
}
