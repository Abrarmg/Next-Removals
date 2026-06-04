import React, { useState } from 'react';
import { motion } from 'motion/react';
import { ShieldCheck, MapPin, Phone, Truck, User, Mail } from 'lucide-react';
import { QuoteRequest } from '../types';

interface HeroProps {
  onQuoteGenerated: (quote: QuoteRequest) => void;
  formRef: React.RefObject<HTMLFormElement | null>;
  onQuoteTrigger: () => void;
}

export default function Hero({ onQuoteGenerated, formRef, onQuoteTrigger }: HeroProps) {
  const [formData, setFormData] = useState({
    name: '',
    phone: '',
    email: '',
    fromPostcode: '',
    toPostcode: '',
    homeSize: 'Standard Relocation',
    moveDate: new Date().toISOString().split('T')[0],
    packingService: false,
    notes: ''
  });

  const [errors, setErrors] = useState<Record<string, string>>({});
  const [isSubmitting, setIsSubmitting] = useState(false);

  const validate = () => {
    const tempErrors: Record<string, string> = {};
    if (!formData.name.trim()) tempErrors.name = 'Please enter your name';
    
    if (!formData.phone.trim()) {
      tempErrors.phone = 'Please enter your phone number';
    } else if (formData.phone.replace(/[^0-9]/g, '').length < 9) {
      tempErrors.phone = 'Please enter a valid UK phone number';
    }

    if (!formData.email.trim()) {
      tempErrors.email = 'Please enter your email address';
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email.trim())) {
      tempErrors.email = 'Please enter a valid email address';
    }
    
    const fromPost = formData.fromPostcode.trim();
    const toPost = formData.toPostcode.trim();
    
    if (!fromPost) {
      tempErrors.fromPostcode = 'Required';
    } else if (fromPost.length < 2) {
      tempErrors.fromPostcode = 'Invalid';
    }
    
    if (!toPost) {
      tempErrors.toPostcode = 'Required';
    } else if (toPost.length < 2) {
      tempErrors.toPostcode = 'Invalid';
    }

    setErrors(tempErrors);
    return Object.keys(tempErrors).length === 0;
  };

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement>) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
    if (errors[name]) {
      setErrors(prev => {
        const copy = { ...prev };
        delete copy[name];
        return copy;
      });
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!validate()) return;

    setIsSubmitting(true);

    // Simulate reliable industrial response rate
    setTimeout(() => {
      const baseMin = 180;
      const baseMax = 295;
      const randomSuffix = Math.random().toString(36).substring(2, 6).toUpperCase();
      const quoteId = `NXT-MCR-${randomSuffix}`;

      const newQuote: QuoteRequest = {
        id: quoteId,
        name: formData.name,
        phone: formData.phone,
        email: formData.email,
        fromPostcode: formData.fromPostcode.toUpperCase(),
        toPostcode: formData.toPostcode.toUpperCase(),
        homeSize: 'Standard Relocation',
        moveDate: formData.moveDate || new Date().toISOString().split('T')[0],
        packingService: false,
        estimatedPriceMin: baseMin,
        estimatedPriceMax: baseMax,
        status: 'pending',
        createdAt: new Date().toISOString()
      };

      try {
        const storedQuotes = JSON.parse(localStorage.getItem('next_removals_quotes') || '[]');
        storedQuotes.unshift(newQuote);
        localStorage.setItem('next_removals_quotes', JSON.stringify(storedQuotes));
      } catch (err) {
        console.error(err);
      }

      onQuoteGenerated(newQuote);
      setIsSubmitting(false);

      // Reset fields upon successful calculation
      setFormData({
        name: '',
        phone: '',
        email: '',
        fromPostcode: '',
        toPostcode: '',
        homeSize: 'Standard Relocation',
        moveDate: new Date().toISOString().split('T')[0],
        packingService: false,
        notes: ''
      });
    }, 950);
  };

  const handleScrollToForm = () => {
    formRef.current?.scrollIntoView({ behavior: 'smooth' });
    const firstInput = formRef.current?.querySelector('input');
    if (firstInput) {
      (firstInput as HTMLInputElement).focus();
    }
  };

  return (
    <section id="home" className="relative overflow-hidden py-20 text-[#0A0E17] md:py-28 bg-[#f8fafc] border-b border-zinc-200">
      {/* Heavy Machinery Logistics Background Overlay */}
      <div className="absolute inset-0 z-0 pointer-events-none">
        <img 
          src="https://i.ibb.co/Nn6hx3kZ/Whats-App-Image-2026-05-29-at-4-54-44-PM.jpg"
          alt="Next Removals van and truck fleet preparing for house removals in Manchester"
          title="Manchester House Removals Truck Fleet - Next Removals"
          width="1920"
          height="1280"
          className="absolute inset-0 h-full w-full object-cover object-right pointer-events-none opacity-70 sm:opacity-75"
        />
        {/* Authoritative Gradient Scrim to guarantee exact contrast and elite typography presentation */}
        <div className="absolute inset-0 bg-gradient-to-r from-[#f8fafc] via-[#f8fafc]/98 sm:via-[#f8fafc]/92 md:via-[#f8fafc]/80 to-transparent pointer-events-none" />
        <div className="absolute inset-0 bg-gradient-to-b from-[#f8fafc]/20 via-transparent to-[#f8fafc] pointer-events-none" />
        <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,rgba(229,57,53,0.035),transparent_60%)] pointer-events-none" />
      </div>

      <div className="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="grid gap-12 lg:grid-cols-12 lg:items-center">
          
          {/* Left Column: Premium Industrial Slogan & Copywriting */}
          <motion.div 
            initial={{ opacity: 0, y: 30 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            className="space-y-8 lg:col-span-7"
          >
            <div className="space-y-4">
              <h1 className="text-display text-4xl sm:text-5xl md:text-6xl font-black tracking-tight text-slate-950 leading-[1.08] uppercase">
                House Removals<br className="sm:block hidden" />
                Manchester<span className="text-[#E53935] inline-block ml-0.5 select-none">.</span>
              </h1>
              
              <div className="h-1.5 w-16 bg-[#E53935]" />
              
              <h2 className="text-lg sm:text-xl md:text-2xl font-bold text-slate-800 tracking-tight">
                Professional & Reliable Moving Company
              </h2>
            </div>

            <p className="max-w-xl text-sm sm:text-base leading-relaxed font-semibold text-slate-600">
              Fast, stress-free house and business relocations across Greater Manchester. Fully licensed, comprehensive insurance, and on-time service from your trusted local removal experts.
            </p>

            {/* Micro-interaction CTA triggers */}
            <div className="flex flex-wrap items-center gap-4 pt-2">
              <button
                onClick={onQuoteTrigger}
                className="group/btnQuote relative inline-flex items-center justify-center gap-2 rounded-full bg-[#E53935] px-8 py-4 text-xs font-black uppercase tracking-widest text-white shadow-sm transition-all duration-200 hover:bg-[#c62828] hover:scale-[1.01] active:scale-[0.99] cursor-pointer"
              >
                <span>Get Free Quote</span>
                <span className="absolute bottom-0 left-0 h-0.5 w-0 bg-white transition-all duration-300 group-hover/btnQuote:w-full" />
              </button>
              
              <a
                href="tel:+447345889207"
                className="group/btnCall inline-flex items-center justify-center gap-2 rounded-full border-2 border-slate-950 px-8 py-[14px] text-xs font-black uppercase tracking-widest text-slate-950 hover:bg-slate-950 hover:text-white transition-all duration-200 cursor-pointer"
              >
                <Phone className="h-4 w-4 shrink-0 transition-transform group-hover/btnCall:scale-110" />
                <span>Call Us</span>
              </a>
            </div>
          </motion.div>

          {/* Right Column: Industrial Authority Interactive Form */}
          <motion.div 
            initial={{ opacity: 0, y: 30 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6, delay: 0.15 }}
            className="lg:col-span-12 lg:col-start-8 xl:col-span-5" 
            id="quote-widget-box"
          >
            <div className="relative rounded-2xl border-2 border-zinc-200/90 bg-white p-8 md:p-10 shadow-xl overflow-hidden">
              
              {/* Tight Grid Aligned Header Row */}
              <div className="mb-4">
                <div className="space-y-1">
                  <h3 className="font-sans text-xl font-black text-slate-950 uppercase tracking-tight flex items-center gap-2">
                    <Truck className="h-5 w-5 text-[#E53935] shrink-0" />
                    Get Free Quote
                  </h3>
                  <p className="text-[11px] text-slate-500 font-bold leading-relaxed">
                    Fill out the below form to get the free quote from our expert team.
                  </p>
                </div>
              </div>

              {/* Form division line */}
              <div className="h-px bg-zinc-200 my-5" />

              <form ref={formRef} onSubmit={handleSubmit} className="space-y-4">
                
                {/* Name Technical Input */}
                <div>
                  <label htmlFor="name-input" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                    Your Name <span className="text-[#E53935] font-bold">*</span>
                  </label>
                  <div className="relative">
                    <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                      <User className="h-4 w-4 text-slate-400" />
                    </div>
                    <input
                      id="name-input"
                      type="text"
                      name="name"
                      required
                      value={formData.name}
                      onChange={handleInputChange}
                      placeholder="e.g. Sarah Taylor"
                      className={`w-full rounded-full border bg-white pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 font-medium transition-all duration-150 focus:outline-none focus:ring-2 ${
                        errors.name 
                          ? 'border-red-500 focus:border-red-600 focus:ring-red-100' 
                          : 'border-slate-300 focus:border-slate-900 focus:ring-slate-900/10'
                      }`}
                    />
                  </div>
                  {errors.name && <p className="mt-1 text-[10px] font-bold text-red-600">⚠ {errors.name}</p>}
                </div>

                {/* Contact Phone Technical Input */}
                <div>
                  <label htmlFor="phone-input" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                    Contact Phone <span className="text-[#E53935] font-bold">*</span>
                  </label>
                  <div className="relative">
                    <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                      <Phone className="h-4 w-4 text-slate-400" />
                    </div>
                    <input
                      id="phone-input"
                      type="tel"
                      name="phone"
                      required
                      value={formData.phone}
                      onChange={handleInputChange}
                      placeholder="e.g. 07700 900077"
                      className={`w-full rounded-full border bg-white pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 font-medium transition-all duration-150 focus:outline-none focus:ring-2 ${
                        errors.phone 
                          ? 'border-red-500 focus:border-red-600 focus:ring-red-100' 
                          : 'border-slate-300 focus:border-slate-900 focus:ring-slate-900/10'
                      }`}
                    />
                  </div>
                  {errors.phone && <p className="mt-1 text-[10px] font-bold text-red-600">⚠ {errors.phone}</p>}
                </div>

                {/* Email Address Technical Input */}
                <div>
                  <label htmlFor="email-input" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                    Email Address <span className="text-[#E53935] font-bold">*</span>
                  </label>
                  <div className="relative">
                    <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                      <Mail className="h-4 w-4 text-slate-400" />
                    </div>
                    <input
                      id="email-input"
                      type="email"
                      name="email"
                      required
                      value={formData.email}
                      onChange={handleInputChange}
                      placeholder="sarah.taylor@example.com"
                      className={`w-full rounded-full border bg-white pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 font-medium transition-all duration-150 focus:outline-none focus:ring-2 ${
                        errors.email 
                          ? 'border-red-500 focus:border-red-600 focus:ring-red-100' 
                          : 'border-slate-300 focus:border-slate-900 focus:ring-slate-900/10'
                      }`}
                    />
                  </div>
                  {errors.email && <p className="mt-1 text-[10px] font-bold text-red-600">⚠ {errors.email}</p>}
                </div>

                {/* From / To Postcodes Balanced Symmetrical 2-Column Grid */}
                <div className="grid grid-cols-2 gap-4">
                  <div>
                    <label htmlFor="from-postcode" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                      From (Postcode) <span className="text-[#E53935] font-bold">*</span>
                    </label>
                    <div className="relative">
                      <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <MapPin className="h-3.5 w-3.5 text-[#E53935]" />
                      </div>
                      <input
                        id="from-postcode"
                        type="text"
                        name="fromPostcode"
                        required
                        value={formData.fromPostcode}
                        onChange={handleInputChange}
                        placeholder="M1 1AD"
                        className={`w-full rounded-full border bg-white pl-9 pr-3 py-2.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 uppercase font-mono transition-all duration-150 focus:outline-none focus:ring-2 ${
                          errors.fromPostcode 
                            ? 'border-red-500 focus:border-red-600 focus:ring-red-100' 
                            : 'border-slate-300 focus:border-slate-900 focus:ring-slate-900/10'
                        }`}
                      />
                    </div>
                    {errors.fromPostcode && <p className="mt-1 text-[9px] font-bold text-red-500">⚠ {errors.fromPostcode}</p>}
                  </div>

                  <div>
                    <label htmlFor="to-postcode" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                      To (Postcode) <span className="text-[#E53935] font-bold">*</span>
                    </label>
                    <div className="relative">
                      <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <MapPin className="h-3.5 w-3.5 text-emerald-600" />
                      </div>
                      <input
                        id="to-postcode"
                        type="text"
                        name="toPostcode"
                        required
                        value={formData.toPostcode}
                        onChange={handleInputChange}
                        placeholder="SK4 3AQ"
                        className={`w-full rounded-full border bg-white pl-9 pr-3 py-2.5 text-xs sm:text-sm text-slate-950 placeholder-slate-400 uppercase font-mono transition-all duration-150 focus:outline-none focus:ring-2 ${
                          errors.toPostcode 
                            ? 'border-red-500 focus:border-red-600 focus:ring-red-100' 
                            : 'border-slate-300 focus:border-slate-900 focus:ring-slate-900/10'
                        }`}
                      />
                    </div>
                    {errors.toPostcode && <p className="mt-1 text-[9px] font-bold text-red-500">⚠ {errors.toPostcode}</p>}
                  </div>
                </div>

                {/* Submitting button with highly satisfying scale & interaction */}
                <button
                  type="submit"
                  disabled={isSubmitting}
                  className="w-full rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.01] active:scale-[0.99] transition-all duration-200 py-3.5 text-center text-xs sm:text-sm font-black uppercase tracking-widest text-white shadow-md flex items-center justify-center gap-2 cursor-pointer mt-6"
                >
                  {isSubmitting ? (
                    <>
                      <svg className="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                      </svg>
                      <span>Formulating Logistics Range...</span>
                    </>
                  ) : (
                    <span>Get My Free Quote</span>
                  )}
                </button>
              </form>

              <p className="mt-4 text-center text-[10px] text-slate-500 font-bold tracking-tight">
                🔒 GDPR Secure. We safeguard your contact details & never spam.
              </p>
            </div>
          </motion.div>

        </div>
      </div>
    </section>
  );
}
