import React, { useState, useMemo } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { 
  MapPin, 
  Search, 
  Phone, 
  Truck, 
  ArrowRight, 
  ShieldCheck, 
  Route, 
  Clock, 
  HelpCircle, 
  ChevronRight, 
  Sparkles,
  Award,
  Calendar,
  Building,
  Home,
  Navigation,
  CheckCircle2,
  Info
} from 'lucide-react';
import { regionalAreas } from '../data';

interface AreasPageProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

interface AreaDetail {
  name: string;
  heading: string;
  key: string;
  active: boolean;
  description: string;
  highlights: string[];
  transitTime: string;
}

export default function AreasPage({ onQuoteTrigger, onNavigateToSection }: AreasPageProps) {
  const [searchQuery, setSearchQuery] = useState('');
  const [activeTab, setActiveTab] = useState<'all' | 'mcr-central' | 'suburbs' | 'outer'>('all');
  const [hoveredCard, setHoveredCard] = useState<string | null>(null);

  // Elite level detailed content cards for each area in Greater Manchester
  // Reusing the source data from regionalAreas and expanding it with customized local characteristics
  const areasList = useMemo<AreaDetail[]>(() => {
    const customDetails: Record<string, { description: string; highlights: string[]; transitTime: string }> = {
      'Manchester': {
        description: 'Our primary headquarters, serving the heart of the city, dense apartment developments, and residential townhouses with absolute precision. We handle tight loading times, narrow staircase configurations, and access constraints daily.',
        highlights: ['City Centre & Ancoats specialists', 'Apartment block lift logic expert loaders', 'Didsbury, Chorlton & Fallowfield coverage'],
        transitTime: 'Immediate Dispatch: 15–30 mins'
      },
      'Salford': {
        description: 'From modern Chapel Street and MediaCityUK high-rises to traditional residential streets in Eccles, Swinton, and Worsley. Our specialist crews navigate Salford street layouts effortlessly.',
        highlights: ['MediaCityUK & Quays specialists', 'Chapel Street high-rise removals', 'Eccles & Swinton local crews'],
        transitTime: 'Immediate Dispatch: 20–35 mins'
      },
      'Stockport': {
        description: 'Servicing Stockport, Bramhall, Hazel Grove, Marple, and Heaton Moor. Our heavy removals vehicles are highly seasoned navigating steep, narrow suburban lanes and large multi-story Victorian residential layouts.',
        highlights: ['Heaton Moor Victorian houses', 'Steep lane and narrow driveway transit', 'Bramhall & Cheadle moving vans'],
        transitTime: 'Immediate Dispatch: 25–45 mins'
      },
      'Trafford': {
        description: 'Unlocking high-quality house removals for Altrincham, Sale, Stretford, and Urmston. Fully equipped box vans, premium double-walled cartons, and elite levels of transit protection insurance are standard.',
        highlights: ['Sale & Altrincham family moves', 'Urmston & Stretford local routes', 'Hale & Hale Barns luxury packing'],
        transitTime: 'Immediate Dispatch: 20–40 mins'
      },
      'Oldham': {
        description: 'Navigating Oldham, Chadderton, Royton, and Saddleworth with ease. With steep Pennine slopes and unique country access constraints, our specialized drivers ensure secure item packing and steady grade ascents.',
        highlights: ['Saddleworth rural access handling', 'Chadderton & Royton residential removals', 'Hillside secure cargo stabilization'],
        transitTime: 'Immediate Dispatch: 30–50 mins'
      },
      'Bolton': {
        description: 'Professional removals in Bolton, Horwich, Farnworth, and Westhoughton. Our large Luton vans and skilled loaders make moving from multi-bedroom detached family homes a seamless and stress-free single-day operation.',
        highlights: ['Horwich & Westhoughton detached moves', 'Farnworth terrace house specialists', 'Office and business commercial moves'],
        transitTime: 'Immediate Dispatch: 30–55 mins'
      },
      'Rochdale': {
        description: 'Catering to Rochdale, Littleborough, and Middleton. High-performance packing service utilizing heavy-load double-walled cartons, heavy protective blankets, and structural furniture dismantling.',
        highlights: ['Middleton suburban moves', 'Littleborough lakeside routing', 'Dismantling and reassembly services'],
        transitTime: 'Immediate Dispatch: 35–60 mins'
      },
      'Bury': {
        description: 'Covering Bury, Prestwich, Radcliffe, and Ramsbottom. Our local team knows the East Lancashire road systems intimately, ensuring on-time arrival, rapid loading, and organized drop-offs.',
        highlights: ['Prestwich high-density residential moves', 'Radcliffe & Ramsbottom family homes', 'Local market-town removals experience'],
        transitTime: 'Immediate Dispatch: 25–45 mins'
      },
      'Wigan': {
        description: 'Comprehensive packing, sorting, and removals in Wigan, Leigh, Ashton-in-Makerfield, and Standish. Reliable and efficient services featuring fixed-price upfront quotes and comprehensive insurance.',
        highlights: ['Standish & Leigh family house moves', 'Ashton-in-Makerfield logistics', 'Compact terrace specialist equipment'],
        transitTime: 'Immediate Dispatch: 40–65 mins'
      },
      'Tameside': {
        description: 'Serving Ashton-under-Lyne, Hyde, Denton, and Stalybridge. Fully tailored removals with premium bubble wrap, professional packing sheets, and dedicated moving crews.',
        highlights: ['Denton & Hyde local links', 'Stalybridge hilly landscape packing', 'Premium industrial grade materials'],
        transitTime: 'Immediate Dispatch: 30–50 mins'
      },
      'Altrincham': {
        description: 'Delivering exceptional, high-end white-glove house removals for Altrincham, Bowdon, and Hale. Our premium teams handle designer furniture, expensive artwork, and sensitive electronic displays with maximum care.',
        highlights: ['Bowdon & Hale luxury estate moving', 'Expert piano and heavy safe logistics', 'Dedicated full unpacking services'],
        transitTime: 'Immediate Dispatch: 20–35 mins'
      },
      'Preston': {
        description: 'Covering Preston, Fulwood, and Penwortham for strategic mid-distance commuter relocations to or from Manchester. Providing high-density transit coverage and long-distance moving security.',
        highlights: ['Fulwood suburban moving', 'Mid-distance North West transit systems', 'Strategic multi-stop loading options'],
        transitTime: 'Scheduled Booking Only'
      },
      'Liverpool': {
        description: 'Connecting Liverpool and Manchester for career relocations, student departures, and commercial transitions. We offer full-service packing and high-capacity Luton trucks for seamless inter-city relocations.',
        highlights: ['Inter-city motorway relocations', 'Liverpool city docks apartment moves', 'Full student packing specials'],
        transitTime: 'Scheduled Booking Only'
      }
    };

    // Map existing data structure to beautiful rich rendering format
    return regionalAreas.map(area => {
      const details = customDetails[area.name] || {
        description: `Serving ${area.name} and surrounding communities with professional, insured house removals, packing services, and expert furniture protection.`,
        highlights: [`${area.name} neighborhood specialist loaders`, 'Fully insured transit coverage', 'Fixed upfront prices'],
        transitTime: 'Dispatch available within 45 mins'
      };

      return {
        name: area.name,
        heading: `House Removals ${area.name}`,
        key: area.key,
        active: area.active,
        ...details
      };
    });
  }, []);

  // Filter based on search query (by area name)
  const filteredAreas = useMemo(() => {
    return areasList.filter(area => {
      const query = searchQuery.trim().toLowerCase();
      if (!query) return true;

      // Match area name, heading name
      const matchName = area.name.toLowerCase().includes(query) || area.heading.toLowerCase().includes(query);

      return matchName;
    });
  }, [areasList, searchQuery]);

  // Breakdown regions for navigation sub-tabs
  const categorizedAreas = useMemo(() => {
    if (activeTab === 'all') return filteredAreas;
    
    return filteredAreas.filter(area => {
      if (activeTab === 'mcr-central') {
        return area.name === 'Manchester' || area.name === 'Salford';
      }
      if (activeTab === 'suburbs') {
        return area.name === 'Trafford' || area.name === 'Altrincham' || area.name === 'Stockport' || area.name === 'Bury';
      }
      if (activeTab === 'outer') {
        return ['Oldham', 'Bolton', 'Rochdale', 'Wigan', 'Tameside', 'Preston', 'Liverpool'].includes(area.name);
      }
      return true;
    });
  }, [filteredAreas, activeTab]);

  return (
    <div className="bg-white min-h-screen pb-20 relative overflow-hidden font-sans" id="areas-page-root">
      
      {/* Decorative premium elements */}
      <div className="absolute top-0 right-0 w-[500px] h-[500px] bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.05),transparent_50%)] pointer-events-none" />
      <div className="absolute top-1/2 left-0 w-96 h-96 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.03),transparent_50%)] pointer-events-none" />

      {/* Hero Header block with professional editorial design ($10k feel) */}
      <motion.div 
        initial={{ opacity: 0, y: -20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6, ease: [0.16, 1, 0.3, 1] }}
        className="bg-zinc-50 border-b border-zinc-200 py-16 md:py-24 mb-16"
        id="areas-hero-header"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div className="lg:col-span-7 text-left space-y-5">
              <div className="flex items-center gap-1.5 text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest mb-2 bg-red-50 border border-red-100 rounded-full px-3 py-1 w-fit">
                <Navigation className="h-4 w-4 stroke-[2.5]" />
                <span>Greater Manchester Coverage Network</span>
              </div>
              <h1 className="text-display text-4xl sm:text-5xl lg:text-6xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
                AREAS WE COVER
              </h1>
              <p className="mt-4 text-slate-600 text-sm sm:text-base font-semibold max-w-2xl leading-relaxed m-0">
                We carry out professional house removals, office relocations, and man and van services across the whole of Greater Manchester and beyond. Check your area below to see our local crews in action.
              </p>

              {/* Instant Search Bar inside Hero */}
              <div className="pt-4 max-w-lg">
                <div className="relative">
                  <Search className="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 stroke-[2.5]" />
                  <input
                    type="text"
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    placeholder="Search by area name (e.g., Salford, Stockport, Altrincham)..."
                    className="w-full bg-white border-2 border-zinc-200 rounded-2xl pl-12 pr-4 py-4 text-xs sm:text-sm font-semibold text-slate-950 focus:outline-none focus:border-[#E53935] focus:ring-4 focus:ring-red-100 placeholder-slate-450 shadow-sm transition-all"
                  />
                  {searchQuery && (
                    <button 
                      onClick={() => setSearchQuery('')}
                      className="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 hover:text-slate-900 bg-zinc-100 px-2 py-1 rounded"
                    >
                      Clear
                    </button>
                  )}
                </div>
              </div>
            </div>

            {/* Quick trust metrics panel */}
            <div className="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
              <div className="bg-white border border-zinc-200 rounded-3xl p-5 shadow-xs">
                <div className="h-9 w-9 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] mb-3">
                  <ShieldCheck className="h-5 w-5 stroke-[2.5]" />
                </div>
                <h3 className="font-sans text-xs font-black text-slate-950 uppercase mb-0.5">100% Insured</h3>
                <p className="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">Goods in Transit and Public Liability covered on every single route.</p>
              </div>

              <div className="bg-white border border-zinc-200 rounded-3xl p-5 shadow-xs">
                <div className="h-9 w-9 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] mb-3">
                  <Route className="h-5 w-5 stroke-[2.5]" />
                </div>
                <h3 className="font-sans text-xs font-black text-slate-950 uppercase mb-0.5">Local Experts</h3>
                <p className="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">Experienced with complex layouts, city centre lifts, and narrow terraced lanes.</p>
              </div>

              <div className="bg-white border border-zinc-200 rounded-3xl p-5 shadow-xs">
                <div className="h-9 w-9 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] mb-3">
                  <Clock className="h-5 w-5 stroke-[2.5]" />
                </div>
                <h3 className="font-sans text-xs font-black text-slate-950 uppercase mb-0.5">On-Time Guarantee</h3>
                <p className="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">We track the traffic live and maintain high punctuality across all areas.</p>
              </div>

              <div className="bg-white border border-zinc-200 rounded-3xl p-5 shadow-xs">
                <div className="h-9 w-9 rounded-xl bg-red-50 flex items-center justify-center text-[#E53935] mb-3">
                  <Award className="h-5 w-5 stroke-[2.5]" />
                </div>
                <h3 className="font-sans text-xs font-black text-slate-950 uppercase mb-0.5">No Hidden Fees</h3>
                <p className="text-[11px] text-slate-500 font-semibold leading-relaxed m-0">All logistics rates are fixed and clearly itemized upfront.</p>
              </div>
            </div>

          </div>
        </div>
      </motion.div>

      {/* Main Grid Area Content */}
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10" id="areas-grid-container">
        
        {/* Navigation Filters */}
        <div className="flex flex-col sm:flex-row items-center justify-between border-b border-zinc-200 pb-5 mb-10 gap-4 text-left">
          
          <div className="flex flex-wrap items-center gap-1.5 w-full sm:w-auto">
            <button
              onClick={() => setActiveTab('all')}
              className={`rounded-full px-4 py-2 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer ${
                activeTab === 'all'
                  ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                  : 'bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300'
              }`}
            >
              All Regions ({filteredAreas.length})
            </button>
            <button
              onClick={() => setActiveTab('mcr-central')}
              className={`rounded-full px-4 py-2 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer ${
                activeTab === 'mcr-central'
                  ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                  : 'bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300'
              }`}
            >
              Central (Mcr & Salford)
            </button>
            <button
              onClick={() => setActiveTab('suburbs')}
              className={`rounded-full px-4 py-2 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer ${
                activeTab === 'suburbs'
                  ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                  : 'bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300'
              }`}
            >
              Major Suburbs
            </button>
            <button
              onClick={() => setActiveTab('outer')}
              className={`rounded-full px-4 py-2 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer ${
                activeTab === 'outer'
                  ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                  : 'bg-white border-zinc-200 text-slate-650 hover:text-slate-900 hover:border-zinc-300'
              }`}
            >
              Outer Zones & Inter-city
            </button>
          </div>

          <div className="text-[11px] text-slate-450 font-black uppercase tracking-widest shrink-0">
            Active Operating Grid
          </div>

        </div>

        {/* Areas Cards Grid List */}
        {categorizedAreas.length === 0 ? (
          <div className="p-20 border-2 border-dashed border-zinc-200 rounded-[32px] text-center space-y-4 max-w-xl mx-auto">
            <div className="h-12 w-12 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center text-[#E53935] mx-auto">
              <Info className="h-6 w-6" />
            </div>
            <div className="space-y-1">
              <h3 className="font-sans text-sm font-black text-slate-950 uppercase m-0">No operating areas match your search</h3>
              <p className="text-xs text-slate-500 font-semibold leading-relaxed">We may still be able to coordinate external moves or long-distance logistics. Get in touch with our dispatch office directly.</p>
            </div>
            <div className="flex justify-center gap-3 pt-2">
              <button 
                onClick={() => setSearchQuery('')}
                className="rounded-full bg-slate-950 hover:bg-slate-800 text-white font-sans text-[10px] font-black uppercase tracking-widest py-2.5 px-6"
              >
                Reset Search Filter
              </button>
              <a 
                href="tel:+447345889207"
                className="rounded-full border border-zinc-300 hover:bg-zinc-50 text-slate-800 font-sans text-[10px] font-black uppercase tracking-widest py-2.5 px-6 block"
              >
                Call Office
              </a>
            </div>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left">
            {categorizedAreas.map((area) => (
              <motion.div
                key={area.name}
                layoutId={`area-card-${area.name}`}
                onMouseEnter={() => setHoveredCard(area.name)}
                onMouseLeave={() => setHoveredCard(null)}
                className="group flex flex-col justify-between bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/45 hover:shadow-xl rounded-3xl p-6 md:p-8 cursor-default transition-all duration-300 relative overflow-hidden"
              >
                
                {/* Visual Accent Badge */}
                <div className="absolute top-0 right-0 w-24 h-24 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.02),transparent_60%)] pointer-events-none group-hover:bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.06),transparent_60%)] transition-colors duration-300" />
                
                <div className="space-y-5 relative z-10">
                  <div className="flex items-center justify-between">
                    <div className="h-10 w-10 bg-red-50 text-[#E53935] border border-red-100 rounded-xl flex items-center justify-center shrink-0">
                      <MapPin className="h-5 w-5" />
                    </div>
                    
                    {/* Active Route Indicator */}
                    <span className="flex items-center gap-1 bg-white border border-zinc-200 rounded-full px-2.5 py-1 text-[9px] font-mono font-black tracking-wider uppercase text-slate-50s">
                      <span className="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse" />
                      {area.active ? 'ACTIVE TRUCKS' : 'OUTER ROUTE'}
                    </span>
                  </div>

                  {/* Mandated Format Area Title Heading */}
                  <div className="space-y-1">
                    <h3 className="font-sans text-xl sm:text-2xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight group-hover:text-[#E53935] transition-colors">
                      {area.heading}
                    </h3>
                  </div>

                  <p className="text-slate-600 text-xs sm:text-sm font-semibold leading-relaxed">
                    {area.description}
                  </p>

                  {/* Highlights Bullet Rows */}
                  <div className="space-y-2 pt-2">
                    <span className="text-[9px] font-mono font-black text-slate-450 uppercase tracking-wider block">Key Logistics Advantages:</span>
                    {area.highlights.map((highlight, hIdx) => (
                      <div key={hIdx} className="flex items-start gap-2 text-xs font-semibold text-slate-700">
                        <CheckCircle2 className="h-4.5 w-4.5 text-[#E53935] shrink-0 mt-0.5" />
                        <span>{highlight}</span>
                      </div>
                    ))}
                  </div>

                </div>

                {/* Card footer block, CTA only */}
                <div className="pt-6 mt-8 border-t border-zinc-200 relative z-10 space-y-2.5">
                  <button
                    onClick={onQuoteTrigger}
                    className="w-full rounded-full bg-slate-950 hover:bg-[#E53935] hover:text-white text-white font-sans text-[10px] font-black uppercase tracking-widest py-3 px-6 text-center transition-all flex items-center justify-center gap-1.5 transform hover:scale-102 cursor-pointer"
                  >
                    <span>Get Free Quote</span>
                    <ArrowRight className="h-3.5 w-3.5" />
                  </button>
                  {['Salford', 'Stockport', 'Altrincham', 'Bolton', 'Oldham'].includes(area.name) && (
                    <button
                      onClick={() => onNavigateToSection(`removals-${area.name.toLowerCase()}`)}
                      className="w-full rounded-full bg-white hover:bg-zinc-100 text-slate-950 border border-zinc-300 font-sans text-[10px] font-black uppercase tracking-widest py-2.5 px-6 text-center transition-all flex items-center justify-center gap-1 cursor-pointer"
                    >
                      <span>Explore {area.name} Removals Service</span>
                      <ChevronRight className="h-3.5 w-3.5 text-[#E53935]" />
                    </button>
                  )}
                </div>

              </motion.div>
            ))}
          </div>
        )}

        {/* HIGH-IMPACT QUOTE CTA FOOTER BAR */}
        <div className="mt-20 p-8 sm:p-14 border-2 border-slate-950 bg-slate-950 rounded-[36px] text-center space-y-6 relative overflow-hidden" id="areas-quote-cta">
          <div className="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(229,57,53,0.15),transparent_50%)] pointer-events-none animate-pulse" />
          
          <div className="max-w-2xl mx-auto relative z-10 space-y-4">
            <span className="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-500/10 border border-[#E53935]/30 px-3.5 py-1.5 rounded-full inline-block select-none">
              SECURE YOUR DEDICATED SLOT TODAY
            </span>
            <h3 className="text-display text-3xl sm:text-4xl lg:text-5xl font-black text-white uppercase tracking-tight leading-tight m-0">
              Moving Anywhere in Manchester?
            </h3>
            <p className="text-zinc-400 text-xs sm:text-sm leading-relaxed font-semibold">
              Get an instant, transparent, fixed-price removals estimate within 2 minutes. Our local crews operate round-the-clock, fully equipped with premium packaging, wardrobe boxes, and heavy furniture blankets.
            </p>
            
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
              <button
                onClick={onQuoteTrigger}
                className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-white hover:text-slate-950 text-white font-sans text-xs font-black uppercase tracking-widest py-4 px-8 text-center transition-all shadow-lg flex items-center justify-center gap-2 transform hover:scale-105"
              >
                <Truck className="h-4.5 w-4.5" />
                <span>Get Free Quote</span>
              </button>
              <a
                href="tel:+447345889207"
                className="w-full sm:w-auto rounded-full border-2 border-zinc-700 bg-transparent hover:bg-zinc-800 text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 text-center transition-all inline-flex items-center justify-center gap-2 cursor-pointer"
              >
                <Phone className="h-4 w-4 text-[#E53935]" />
                <span>Call Main Dispatch</span>
              </a>
            </div>
            
            <p className="text-[10px] text-slate-500 font-semibold uppercase tracking-wider">
              No obligation • 100% Secure • Greater Manchester Highest Rated Move Crew
            </p>
          </div>
        </div>

      </div>

    </div>
  );
}
