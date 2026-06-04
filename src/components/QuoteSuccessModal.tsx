import { Sparkles, Phone, MessageSquare, Check, X } from 'lucide-react';
import { QuoteRequest } from '../types';

interface QuoteSuccessModalProps {
  quote: QuoteRequest | null;
  onClose: () => void;
}

export default function QuoteSuccessModal({ quote, onClose }: QuoteSuccessModalProps) {
  if (!quote) return null;

  const encodedWhatsAppText = encodeURIComponent(
    `Hello Next Removals! I have submitted a free moving quote request. Reference: ${quote.id}. Move details: ${quote.homeSize}, moving from ${quote.fromPostcode} to ${quote.toPostcode} on ${new Date(quote.moveDate).toLocaleDateString('en-GB')}. Could I confirm the booking please?`
  );

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" aria-modal="true" role="dialog">
      {/* Backdrop */}
      <div 
        className="fixed inset-0 bg-slate-900/65 backdrop-blur-md transition-opacity duration-300"
        onClick={onClose}
      />

      {/* Main Content Modal Container */}
      <div className="relative w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl transition-all duration-300 border border-zinc-200 flex flex-col max-h-[90vh]">
        
        {/* Progress or Accented Header Graphics */}
        <div className="bg-white p-6 text-slate-800 relative border-b border-zinc-150">
          <button 
            onClick={onClose}
            className="absolute top-4 right-4 h-8 w-8 rounded-full bg-slate-50 text-slate-500 hover:text-slate-800 hover:bg-slate-100 border border-zinc-200 transition-colors flex items-center justify-center cursor-pointer"
            aria-label="Close modal"
          >
            <X className="h-4 w-4" />
          </button>
          
          <div className="flex items-center gap-3">
            <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-[#E53935] border border-red-150">
              <Sparkles className="h-5 w-5 animate-pulse text-[#E53935]" />
            </div>
            <div>
              <span className="font-mono text-[9px] font-black text-[#E53935] uppercase tracking-widest block mb-0.5">Estimate Generated Successfully</span>
              <h3 className="text-display text-lg font-extrabold tracking-tight text-slate-950 uppercase">Your Moving Blueprint</h3>
            </div>
          </div>
        </div>

        {/* Modal Inner Scroll Area */}
        <div className="flex-1 overflow-y-auto p-6 space-y-6">
          {/* Estimated Price Block */}
          <div className="rounded-2xl bg-red-50/10 border-2 border-dashed border-red-155 p-5 text-center relative">
            <p className="text-[10px] font-black text-slate-500 uppercase tracking-widest">Estimated Price range</p>
            <div className="mt-1 flex items-baseline justify-center gap-2">
              <span className="text-display text-4xl font-black text-[#E53935] tracking-tight">
                £{quote.estimatedPriceMin} - £{quote.estimatedPriceMax}
              </span>
            </div>
            <p className="mt-2 text-[10px] text-slate-500 font-bold uppercase">
              *Includes fully insured transport, basic dismantling, and fuel.
            </p>
          </div>

          {/* Reference and core summary details */}
          <div className="space-y-3 pt-2">
            <div className="flex justify-between items-center text-xs pb-2.5 border-b border-zinc-150">
              <span className="text-slate-500 font-black uppercase tracking-wider font-mono">Reference Code:</span>
              <span className="font-mono font-black text-slate-950">{quote.id}</span>
            </div>
            <div className="flex justify-between items-center text-xs pb-2.5 border-b border-zinc-150">
              <span className="text-slate-500 font-black uppercase tracking-wider">Home Size:</span>
              <span className="font-extrabold text-slate-950 uppercase">{quote.homeSize}</span>
            </div>
            <div className="flex justify-between items-center text-xs pb-2.5 border-b border-zinc-150">
              <span className="text-slate-500 font-black uppercase tracking-wider">Move Date:</span>
              <span className="font-extrabold text-slate-950 uppercase">
                {new Date(quote.moveDate).toLocaleDateString('en-GB', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
              </span>
            </div>
            <div className="flex justify-between items-center text-xs pb-2.5 border-b border-zinc-150">
              <span className="text-slate-500 font-black uppercase tracking-wider">Route:</span>
              <span className="font-mono font-black text-[#E53935] bg-red-50 px-2.5 py-1 rounded-full border border-red-100 flex items-center gap-1.5 text-[11px]">
                {quote.fromPostcode} <ArrowIcon className="h-3 w-3 inline text-slate-400 shrink-0" /> {quote.toPostcode}
              </span>
            </div>
            <div className="flex justify-between items-center text-xs pb-2.5 border-b border-zinc-150">
              <span className="text-slate-500 font-black uppercase tracking-wider">Packing Included?</span>
              <span className="font-extrabold text-slate-950 uppercase flex items-center gap-1.5">
                {quote.packingService ? (
                  <>
                    <span className="h-2 w-2 rounded-full bg-emerald-600 animate-pulse"></span>
                    Yes (Full Pack)
                  </>
                ) : (
                  <>
                    <span className="h-2 w-2 rounded-full bg-slate-400"></span>
                    No (Transport Only)
                  </>
                )}
              </span>
            </div>
          </div>

          {/* What happens next checklist */}
          <div className="rounded-2xl border border-zinc-200 bg-slate-50 p-4 space-y-3">
            <h4 className="text-xs font-black text-slate-900 uppercase tracking-wider">What happens next?</h4>
            <ul className="text-xs text-slate-650 space-y-2.5">
              <li className="flex items-start gap-2.5 font-semibold text-slate-700 leading-normal">
                <span className="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-red-50 text-[#E53935] border border-red-100/50 mt-0.5">
                  <Check className="h-3 w-3 stroke-[3]" />
                </span>
                <span>Our team will contact you shortly on <strong className="text-slate-950 font-extrabold">{quote.phone}</strong> to confirm parameters & issue a <strong className="text-[#E53935] font-extrabold">fixed single rate guarantee</strong>.</span>
              </li>
              <li className="flex items-start gap-2.5 font-semibold text-slate-700 leading-normal">
                <span className="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-red-50 text-[#E53935] border border-red-100/50 mt-0.5">
                  <Check className="h-3 w-3 stroke-[3]" />
                </span>
                <span>No booking deposit is required. Same day and next day emergency slots are secured dynamically.</span>
              </li>
            </ul>
          </div>

          {/* Action Row Buttons */}
          <div className="space-y-2.5 pt-2">
            <a
              href="tel:+447345889207"
              className="flex w-full items-center justify-center gap-3 rounded-full bg-[#E53935] py-3.5 text-center text-xs font-black uppercase tracking-widest text-white hover:bg-[#c62828] shadow-sm transition-all hover:scale-[1.01] active:scale-[0.99]"
            >
              <Phone className="h-4 w-4 fill-white" />
              <span>Call Dispatch: +44 7345 889207</span>
            </a>

            <a
              href={`https://wa.me/447345889207?text=${encodedWhatsAppText}`}
              target="_blank"
              rel="noopener noreferrer"
              className="flex w-full items-center justify-center gap-3 rounded-full bg-slate-950 py-3.5 text-center text-xs font-black uppercase tracking-widest text-white hover:bg-zinc-800 transition-all hover:scale-[1.01] active:scale-[0.99]"
            >
              <MessageSquare className="h-4 w-4 text-emerald-500 fill-emerald-500 shrink-0" />
              <span>Confirm via WhatsApp Support</span>
            </a>
            
            <button
              onClick={onClose}
              className="w-full text-center text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-800 transition-colors py-2 cursor-pointer"
            >
              Modify Details & Search Again
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}

// Arrow icon helper
function ArrowIcon({ className }: { className?: string }) {
  return (
    <svg 
      xmlns="http://www.w3.org/2000/svg" 
      fill="none" 
      viewBox="0 0 24 24" 
      strokeWidth={2.5} 
      stroke="currentColor" 
      className={className}
    >
      <path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
    </svg>
  );
}
