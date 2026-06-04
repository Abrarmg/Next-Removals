import React, { useState } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { Phone, Truck, User, Mail, MapPin, X } from 'lucide-react';
import { QuoteRequest } from '../types';

interface LeadPopupProps {
  isOpen: boolean;
  onClose: () => void;
  onQuoteGenerated: (quote: QuoteRequest) => void;
}

export default function LeadPopup({ isOpen, onClose, onQuoteGenerated }: LeadPopupProps) {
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

    // Simulate satisfying industrial calculation feedback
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
      onClose();

      // Reset form fields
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

  return (
    <AnimatePresence>
      {isOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" id="lead-popup-container">
          {/* Backdrop glass overlay */}
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            onClick={onClose}
            className="absolute inset-0 bg-slate-900/65 backdrop-blur-xs transition-opacity"
            id="lead-popup-backdrop"
          />

          {/* Modal Container */}
          <motion.div
            initial={{ opacity: 0, scale: 0.95, y: 15 }}
            animate={{ opacity: 1, scale: 1, y: 0 }}
            exit={{ opacity: 0, scale: 0.95, y: 15 }}
            transition={{ type: "spring", duration: 0.4 }}
            className="relative w-full max-w-lg overflow-hidden rounded-2xl border-2 border-zinc-200 bg-white p-6 sm:p-8 md:p-10 shadow-2xl z-10"
            id="lead-popup-content"
          >
            {/* Close Button element */}
            <button
              onClick={onClose}
              className="absolute top-4 right-4 h-8 w-8 flex items-center justify-center rounded-full border border-zinc-200 text-slate-400 hover:text-slate-700 hover:border-slate-350 bg-white transition-colors cursor-pointer"
              aria-label="Close popup"
              id="lead-popup-close-btn"
            >
              <X className="h-4 w-4" />
            </button>

            {/* Form Header */}
            <div className="mb-4 pr-6">
              <div className="space-y-1">
                <h3 className="font-sans text-xl font-black text-slate-950 uppercase tracking-tight flex items-center gap-2" id="lead-popup-title">
                  <Truck className="h-5 w-5 text-[#E53935] shrink-0" />
                  Get Free Quote
                </h3>
                <p className="text-[11px] text-slate-500 font-bold leading-relaxed" id="lead-popup-subtitle">
                  Fill out the below form to get the free quote from our expert team.
                </p>
              </div>
            </div>

            {/* Division Accent line */}
            <div className="h-px bg-zinc-200 my-4" />

            {/* Input Form Fields */}
            <form onSubmit={handleSubmit} className="space-y-4" id="lead-popup-form">
              
              {/* Name field */}
              <div>
                <label htmlFor="popup-name-input" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                  Your Name <span className="text-[#E53935] font-bold">*</span>
                </label>
                <div className="relative">
                  <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <User className="h-4 w-4 text-slate-400" />
                  </div>
                  <input
                    id="popup-name-input"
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

              {/* Contact Phone field */}
              <div>
                <label htmlFor="popup-phone-input" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                  Contact Phone <span className="text-[#E53935] font-bold">*</span>
                </label>
                <div className="relative">
                  <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <Phone className="h-4 w-4 text-slate-400" />
                  </div>
                  <input
                    id="popup-phone-input"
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

              {/* Email Address field */}
              <div>
                <label htmlFor="popup-email-input" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                  Email Address <span className="text-[#E53935] font-bold">*</span>
                </label>
                <div className="relative">
                  <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <Mail className="h-4 w-4 text-slate-400" />
                  </div>
                  <input
                    id="popup-email-input"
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

              {/* Postcodes */}
              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label htmlFor="popup-from-postcode" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                    From (Postcode) <span className="text-[#E53935] font-bold">*</span>
                  </label>
                  <div className="relative">
                    <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                      <MapPin className="h-3.5 w-3.5 text-[#E53935]" />
                    </div>
                    <input
                      id="popup-from-postcode"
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
                  <label htmlFor="popup-to-postcode" className="block text-[10px] font-black text-slate-700 tracking-wider uppercase mb-1">
                    To (Postcode) <span className="text-[#E53935] font-bold">*</span>
                  </label>
                  <div className="relative">
                    <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                      <MapPin className="h-3.5 w-3.5 text-emerald-600" />
                    </div>
                    <input
                      id="popup-to-postcode"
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

              {/* Action Button */}
              <button
                type="submit"
                disabled={isSubmitting}
                className="w-full rounded-full bg-[#E53935] hover:bg-[#c62828] hover:scale-[1.01] active:scale-[0.99] transition-all duration-200 py-3.5 text-center text-xs sm:text-sm font-black uppercase tracking-widest text-white shadow-md flex items-center justify-center gap-2 cursor-pointer mt-6"
                id="lead-popup-submit-btn"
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
          </motion.div>
        </div>
      )}
    </AnimatePresence>
  );
}
