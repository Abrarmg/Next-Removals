import { useState } from 'react';
import { motion } from 'motion/react';
import { Home, Package, Briefcase, Armchair, Zap, Truck, ArrowRight, X, Shield, CheckCheck, Clock } from 'lucide-react';
import { servicesData } from '../data';
import { ServiceItem } from '../types';

interface ServicesGridProps {
  onQuoteTrigger: () => void;
  onNavigateToSection?: (sectId: string) => void;
}

// Highly stylized Unsplash assets that fit the Manchester logistics aesthetic perfectly
const serviceImages: Record<string, string> = {
  'house-removals': 'https://i.ibb.co/qF3b2Qwk/12404.jpg',
  'packing-services': 'https://i.ibb.co/sd1qywtN/18194.jpg',
  'commercial-moving': 'https://i.ibb.co/Y75bs8gx/66036.jpg',
  'furniture-moving': 'https://i.ibb.co/qF3b2Qwk/12404.jpg',
  'same-day-removals': 'https://i.ibb.co/RVLgMGn/23769.jpg',
  'man-and-van': 'https://i.ibb.co/vCxFqRKf/image.png'
};

export default function ServicesGrid({ onQuoteTrigger, onNavigateToSection }: ServicesGridProps) {
  const [selectedService, setSelectedService] = useState<ServiceItem | null>(null);

  const renderIcon = (iconName: string, customClass = 'h-5 w-5 text-[#E53935]') => {
    switch (iconName) {
      case 'Home': return <Home className={customClass} />;
      case 'Package': return <Package className={customClass} />;
      case 'Briefcase': return <Briefcase className={customClass} />;
      case 'Armchair': return <Armchair className={customClass} />;
      case 'Zap': return <Zap className={customClass} />;
      case 'Truck': return <Truck className={customClass} />;
      default: return <Home className={customClass} />;
    }
  };

  return (
    <section id="services" className="py-20 md:py-28 bg-white border-y border-zinc-200 scroll-mt-12 relative overflow-hidden">
      
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">
        
        {/* Main Section Header with Solid Red Pillar Accent */}
        <div className="text-center space-y-4 mb-16 md:mb-20">
          <h2 className="text-display text-3xl sm:text-4xl lg:text-[40px] font-black text-slate-950 tracking-tight leading-[1.12]">
            Our Removal Services in Manchester
          </h2>
          <div className="h-1.5 w-20 bg-[#E53935] mx-auto" />
          <p className="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto font-semibold">
            We offer a full range of moving services across Manchester and Greater Manchester. Whether you're moving a one-bed flat or a five-bedroom house, we've got the right team and equipment for the job.
          </p>
        </div>

        {/* Cohesive 3-Column Cargo Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {servicesData.map((service, idx) => {
            const isFallbackImage = serviceImages[service.id] === 'FALLBACK_GEOMETRIC_SLATE_CONTAINER';

            return (
              <motion.div
                key={service.id}
                initial={{ opacity: 0, y: 30 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.5, delay: idx * 0.05 }}
                className="group flex flex-col justify-between border border-zinc-200 bg-white rounded-2xl overflow-hidden shadow-xs hover:border-[#E53935] transition-all duration-250 h-full"
              >
                {/* Image Section or Custom Slate Fallback Container */}
                {isFallbackImage ? (
                  <div className="relative aspect-[16/10] w-full overflow-hidden bg-slate-900 flex flex-col items-center justify-center border-b border-zinc-200">
                    {/* Blueprints / logistics lines overlay */}
                    <div className="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:16px_16px] pointer-events-none" />
                    <div className="absolute h-36 w-36 rounded-full bg-[#E53935]/10 blur-2xl pointer-events-none" />
                    
                    <div className="relative z-10 flex flex-col items-center justify-center space-y-3 p-4 text-center">
                      <div className="flex h-14 w-14 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-[#E53935] backdrop-blur-md shadow-inner transition-transform duration-300 group-hover:scale-105">
                        <Package className="h-7 w-7 text-white" />
                      </div>
                      <div>
                        <span className="text-[9px] font-mono font-black tracking-[0.2em] text-[#E53935] uppercase">SECURE MOVEMENT OPERATIONS</span>
                        <p className="text-[12px] text-zinc-300 font-bold mt-1">Premium Packing & Fragile Wrapping</p>
                      </div>
                    </div>
                  </div>
                ) : (
                  <div className="relative aspect-[16/10] w-full overflow-hidden bg-zinc-100 border-b border-zinc-200">
                    <img 
                      src={serviceImages[service.id]}
                      alt={`Next Removals professional ${service.name} team in Manchester`}
                      title={`Professional ${service.name} - Next Removals`}
                      loading="lazy"
                      width="640"
                      height="400"
                      className="w-full h-full object-cover pointer-events-none transition-transform duration-500 ease-out group-hover:scale-102"
                      referrerPolicy="no-referrer"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-slate-950/15 to-transparent pointer-events-none" />
                  </div>
                )}

                {/* Text Content Compartment */}
                <div className="p-6 flex flex-col flex-1 justify-between gap-6">
                  <div className="space-y-3">
                    {/* Title and inline Red Line Icon Alignment */}
                    <div className="flex items-center gap-3">
                      <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 border border-red-100/60 text-[#E53935] transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-red-100">
                        {renderIcon(service.iconName, 'h-5 w-5 text-[#E53935]')}
                      </div>
                      <h3 className="text-xl font-bold text-slate-900 tracking-tight leading-snug">
                        {service.name}
                      </h3>
                    </div>

                    <p className="text-slate-600 text-sm leading-relaxed font-semibold">
                      {service.description}
                    </p>
                  </div>

                  {/* Redesigned Dual-Action Consolidated Area */}
                  <div className="pt-4 border-t border-zinc-200 flex items-center justify-between">
                    {/* Learn More: Accent text link with micro-arrow */}
                    <button
                      onClick={() => {
                        if (service.id === 'house-removals' && onNavigateToSection) {
                          onNavigateToSection('house-removals');
                        } else if (service.id === 'packing-services' && onNavigateToSection) {
                          onNavigateToSection('packing-services');
                        } else if (service.id === 'commercial-moving' && onNavigateToSection) {
                          onNavigateToSection('commercial-moving');
                        } else if (service.id === 'furniture-moving' && onNavigateToSection) {
                          onNavigateToSection('furniture-moving');
                        } else if (service.id === 'same-day-removals' && onNavigateToSection) {
                          onNavigateToSection('same-day-removals');
                        } else if (service.id === 'man-and-van' && onNavigateToSection) {
                          onNavigateToSection('man-and-van');
                        } else {
                          setSelectedService(service);
                        }
                      }}
                      className="group/btnLink inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-slate-950 hover:text-[#E53935] transition-colors duration-200 cursor-pointer"
                    >
                      <span>Learn More</span>
                      <ArrowRight className="h-3.5 w-3.5 transition-transform duration-200 group-hover/btnLink:translate-x-1 text-[#E53935]" />
                    </button>

                    {/* Book Now: Sleek high-visibility red button */}
                    <button
                      onClick={onQuoteTrigger}
                      className="inline-flex items-center justify-center rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 px-5 py-2.5 text-[11px] font-black uppercase tracking-widest text-white shadow-xs cursor-pointer"
                    >
                      <span>Book Now</span>
                    </button>
                  </div>
                </div>
              </motion.div>
            );
          })}
        </div>
      </div>

      {/* Services Detail Sub-Modal */}
      {selectedService && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" aria-modal="true" role="dialog">
          {/* Backdrop */}
          <div 
            className="fixed inset-0 bg-slate-950/60 backdrop-blur-xs transition-opacity duration-300"
            onClick={() => setSelectedService(null)}
          />

          {/* Modal Card */}
          <div className="relative w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl transition-all duration-300 border border-zinc-200 flex flex-col z-10">
            {/* Header */}
            <div className="bg-white border-b border-zinc-150 p-6 text-slate-900 relative">
              <button 
                onClick={() => setSelectedService(null)}
                className="absolute top-4 right-4 text-slate-400 hover:text-slate-950 transition-colors p-1.5 hover:bg-slate-50 border border-transparent hover:border-zinc-200 rounded-full cursor-pointer"
                aria-label="Close"
              >
                <X className="h-5 w-5" />
              </button>
              
              <div className="flex items-center gap-4">
                <div className="flex h-12 w-12 items-center justify-center rounded-2xl border border-red-100 bg-red-50 text-[#E53935]">
                  {renderIcon(selectedService.iconName, 'h-5 w-5 text-[#E53935]')}
                </div>
                <div>
                  <span className="font-mono text-[9px] font-bold text-[#E53935] uppercase tracking-widest block mb-0.5">SERVICE Specifications</span>
                  <h3 className="font-sans text-xl font-bold tracking-tight text-slate-950 uppercase leading-none">{selectedService.name} Specification</h3>
                </div>
              </div>
            </div>

            {/* In-depth details */}
            <div className="p-6 space-y-6">
              <p className="text-slate-600 text-sm leading-relaxed font-semibold">
                {selectedService.description} Below is what is standard for our Manchester {selectedService.name.toLowerCase()} operations:
              </p>

              {/* Checklist */}
              <div className="space-y-3">
                <p className="font-mono text-[9px] font-black text-slate-400 uppercase tracking-widest">Included Features & Standards:</p>
                <ul className="space-y-2.5">
                  {selectedService.details.map((detail, index) => (
                    <li key={index} className="flex items-start gap-2.5 text-xs text-slate-700 leading-normal font-semibold">
                      <span className="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-red-50 text-[#E53935] border border-red-100/30 mt-0.5">
                        <CheckCheck className="h-3 w-3 stroke-[2.5]" />
                      </span>
                      <span>{detail}</span>
                    </li>
                  ))}
                </ul>
              </div>

              {/* Cover/Guarantees box */}
              <div className="rounded-2xl border border-zinc-200 p-4 flex items-center justify-between gap-4 bg-slate-50">
                <div className="flex items-center gap-2">
                  <Shield className="h-4.5 w-4.5 text-[#E53935] shrink-0" />
                  <div>
                    <p className="text-[11px] font-black text-slate-900 uppercase">Transit Cover</p>
                    <p className="text-[9px] text-slate-500 font-mono font-bold">£50K INDEMNITY</p>
                  </div>
                </div>
                <div className="h-8 w-px bg-zinc-200" />
                <div className="flex items-center gap-2">
                  <Clock className="h-4.5 w-4.5 text-[#E53935] shrink-0" />
                  <div>
                    <p className="text-[11px] font-black text-slate-900 uppercase">Fixed Rates</p>
                    <p className="text-[9px] text-slate-500 font-mono font-bold">NO SURCHARGES</p>
                  </div>
                </div>
              </div>

              {/* Bottom footer button */}
              <div className="grid grid-cols-2 gap-4 items-center border-t border-zinc-250 pt-5">
                <div>
                  <span className="block text-[9px] uppercase text-slate-400 font-mono font-black tracking-widest">Base Estimate</span>
                  <span className="text-xl font-black text-[#E53935]">
                    Starting {selectedService.priceStart}
                  </span>
                </div>
                
                <button
                  onClick={() => {
                    setSelectedService(null);
                    onQuoteTrigger();
                  }}
                  className="rounded-full bg-[#E53935] hover:bg-[#c62828] py-3 text-center text-xs font-black text-white shadow-xs transition-all duration-150 cursor-pointer uppercase tracking-widest hover:scale-[1.01] active:scale-[0.99]"
                >
                  Get Free Quote
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </section>
  );
}
