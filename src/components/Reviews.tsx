import { motion } from 'motion/react';
import { Star, CheckCircle2 } from 'lucide-react';

export default function Reviews() {
  const brandName = "Next Removals";

  // Enriched, highly realistic review records
  const refinedReviews = [
    {
      id: 'rev-1',
      name: 'Sarah Townsend',
      location: 'Stockport, Manchester',
      rating: 5,
      platform: 'google',
      tag: 'Local Guide • 14 reviews',
      text: "Next Removals made our house move so easy. They arrived on time, wrapped everything carefully, and were done faster than we expected. Would 100% recommend to anyone moving in Manchester.",
      date: '2 days ago',
      initials: 'ST',
      avatarBg: 'bg-rose-500'
    },
    {
      id: 'rev-2',
      name: 'James McArthur',
      location: 'Salford, Manchester',
      rating: 5,
      platform: 'trustpilot',
      tag: 'Verified customer',
      text: "Had to book a same day removal at short notice. The team were brilliant. Very professional, very quick. Great price too.",
      date: '1 week ago',
      initials: 'JM',
      avatarBg: 'bg-emerald-600'
    },
    {
      id: 'rev-3',
      name: 'David Koris',
      location: 'Manchester City Centre',
      rating: 5,
      platform: 'google',
      tag: 'Business Owner',
      text: "Used them for our office move in Manchester city centre. Everything arrived in perfect condition and there was zero disruption to our business. Will use again.",
      date: '2 weeks ago',
      initials: 'DK',
      avatarBg: 'bg-amber-600'
    },
    {
      id: 'rev-4',
      name: 'Emma Leigh',
      location: 'Bury, Manchester',
      rating: 5,
      platform: 'google',
      tag: 'Verified customer',
      text: "Absolute lifesavers for our move across Greater Manchester! They handled our bulky furniture effortlessly and structural setup was transparent. Fair pricing and brilliant communication.",
      date: '3 weeks ago',
      initials: 'EL',
      avatarBg: 'bg-sky-600'
    }
  ];

  return (
    <section className="py-24 md:py-32 bg-zinc-50 border-y border-zinc-200 scroll-mt-12 overflow-hidden" id="reviews">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        {/* Section Header at the Top */}
        <div className="mx-auto max-w-3xl text-center space-y-4 mb-16" id="reviews-header">
          <span className="text-[10px] font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 px-3 py-1.5 rounded-full inline-block select-none">
            VERIFIED FAMILY BUSINESS
          </span>
          <h2 className="text-display text-2xl sm:text-3xl lg:text-[34px] font-black tracking-tight text-slate-950 leading-[1.15] uppercase">
            What Our Manchester Customers Say
          </h2>
          <div className="h-1.5 w-16 bg-[#E53935] mx-auto" />
          <p className="text-xs sm:text-sm text-slate-500 font-semibold leading-relaxed max-w-md mx-auto pt-2">
            Read honest reviews from homeowners, renters, and commercial businesses who moved stress-free with our local team.
          </p>
        </div>

        {/* Full-width responsive 4-column feed of reviews */}
        <div className="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4" id="reviews-cards-feed">
          {refinedReviews.map((rev, idx) => (
            <motion.div
              key={rev.id}
              initial={{ opacity: 0, y: 30 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.5, delay: idx * 0.05 }}
              className="flex flex-col justify-between rounded-2xl border border-zinc-150 bg-white p-6 shadow-sm hover:shadow-md hover:border-zinc-350 transition-all duration-200 relative group"
              id={`customer-testimonial-card-${rev.id}`}
            >
              {/* Star rating block */}
              <div>
                <div className="flex items-center justify-between mb-4 pb-4 border-b border-zinc-100" id={`card-header-${rev.id}`}>
                  <div className="flex items-center gap-0.5">
                    {[...Array(rev.rating)].map((_, i) => (
                      <Star 
                        key={i} 
                        className="h-4 w-4 fill-amber-400 text-amber-400"
                      />
                    ))}
                  </div>
                </div>

                {/* Testimonial Core text */}
                <blockquote className="text-xs sm:text-[13px] text-slate-700 leading-relaxed font-semibold italic select-text mb-4" id={`quote-text-${rev.id}`}>
                  "{rev.text}"
                </blockquote>
              </div>

              {/* Bottom Profile Details */}
              <div className="mt-4 pt-4 border-t border-zinc-100 flex items-center justify-between" id={`profile-block-${rev.id}`}>
                <div className="flex items-center gap-3">
                  {/* Initials Avatar */}
                  <div className={`h-9 w-9 rounded-full ${rev.avatarBg} text-white font-extrabold text-xs flex items-center justify-center shadow-inner uppercase tracking-wider select-none shrink-0`}>
                    {rev.initials}
                  </div>
                  <div>
                    <span className="text-sm font-black text-slate-900 uppercase tracking-tight block">
                      {rev.name}
                    </span>
                    <span className="text-[10px] text-slate-400 font-bold block">
                      {rev.location}
                    </span>
                  </div>
                </div>

                <div className="text-right flex flex-col items-end shrink-0" id={`right-verification-${rev.id}`}>
                  <div className="flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-100 px-2 py-0.5 rounded-full" title="Verified review">
                    <CheckCircle2 className="h-3 w-3 text-emerald-600 shrink-0" />
                    <span className="text-[9px] font-black uppercase tracking-wider font-sans select-none">
                      Verified
                    </span>
                  </div>
                  <span className="text-[9px] text-slate-400 font-bold mt-1.5 block">
                    {rev.date}
                  </span>
                </div>
              </div>
            </motion.div>
          ))}
        </div>

      </div>
    </section>
  );
}

