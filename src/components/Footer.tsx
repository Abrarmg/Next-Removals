import { Facebook, Instagram, Phone, Mail, Clock, MessageCircle } from 'lucide-react';

interface FooterProps {
  onNavClick: (id: string) => void;
}

export default function Footer({ onNavClick }: FooterProps) {
  const currentYear = new Date().getFullYear();

  return (
    <footer className="bg-zinc-50 border-t border-zinc-200 text-slate-600 relative overflow-hidden">
      
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20 relative z-10">
        
        {/* Three Column Grid Split */}
        <div className="grid gap-12 md:grid-cols-2 lg:grid-cols-3">
          
          {/* Column 1: Branding and Trust */}
          <div className="space-y-6">
            <div className="flex items-center gap-3">
              <img 
                src="https://i.ibb.co/DHXZttNq/Whats-App-Image-2026-05-20-at-2-08-33-PM.jpg" 
                alt="Next Removals logo - premium reliable home movers in Manchester" 
                title="Next Removals - Trusted Manchester Removal Company"
                loading="lazy"
                width="120"
                height="112"
                className="h-20 sm:h-24 md:h-28 w-auto object-contain py-1"
                referrerPolicy="no-referrer"
              />
            </div>

            <p className="text-xs text-slate-500 leading-relaxed font-semibold">
              Manchester's leading local house movers. We deliver transparent pricing, same day availability, and expert packaging support to make your residential or business relocation hassle-free.
            </p>

            {/* Social channels and trust emblem statement */}
            <div className="space-y-4 pt-2">
              <div className="flex gap-3.5">
                <a 
                  href="https://wa.link/um3ucf" 
                  target="_blank" 
                  rel="noopener noreferrer" 
                  className="h-9 w-9 rounded-full bg-[#25D366] text-white hover:bg-[#20ba59] hover:scale-105 transition-all flex items-center justify-center shadow-xs" 
                  aria-label="WhatsApp"
                >
                  <MessageCircle className="h-5 w-5 fill-white text-[#25D366]" />
                </a>
                <a 
                  href="https://www.facebook.com/people/Next-Removals/61590075394842/" 
                  target="_blank" 
                  rel="noopener noreferrer" 
                  className="h-9 w-9 rounded-full bg-[#1877F2] text-white hover:bg-[#166fe5] hover:scale-105 transition-all flex items-center justify-center shadow-xs" 
                  aria-label="Facebook"
                >
                  <Facebook className="h-4.5 w-4.5 fill-white text-[#1877F2]" />
                </a>
                <a 
                  href="https://www.instagram.com/nextremovals/" 
                  target="_blank" 
                  rel="noopener noreferrer" 
                  className="h-9 w-9 rounded-full bg-gradient-to-tr from-[#fdaf50] via-[#e1306c] to-[#5851db] text-white hover:scale-105 transition-all flex items-center justify-center shadow-xs" 
                  aria-label="Instagram"
                >
                  <Instagram className="h-4.5 w-4.5" />
                </a>
              </div>
            </div>
          </div>

          {/* Column 2: Sitemap Navigation Shortcuts */}
          <div className="space-y-6 lg:col-span-1">
            <h3 className="text-display text-xs font-black uppercase tracking-widest text-slate-950 border-l-2 border-[#E53935] pl-3">
              Explore Our Site
            </h3>
            
            <div className="grid grid-cols-2 gap-x-6 gap-y-4">
              <div className="space-y-3">
                <span className="text-[9px] font-mono font-black text-slate-400 block uppercase tracking-wider">Services</span>
                <nav className="flex flex-col gap-2.5 text-xs font-bold uppercase tracking-wider">
                  <button 
                    onClick={() => onNavClick('home')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Home
                  </button>
                  <button 
                    onClick={() => onNavClick('about')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    About Us
                  </button>
                  <button 
                    onClick={() => onNavClick('house-removals')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    House Removals
                  </button>
                  <button 
                    onClick={() => onNavClick('packing-services')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Packing Services
                  </button>
                  <button 
                    onClick={() => onNavClick('commercial-moving')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Commercial Moving
                  </button>
                  <button 
                    onClick={() => onNavClick('furniture-moving')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Furniture Moving
                  </button>
                  <button 
                    onClick={() => onNavClick('same-day-removals')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Same Day Removal
                  </button>
                  <button 
                    onClick={() => onNavClick('man-and-van')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Man & Van
                  </button>
                </nav>
              </div>

              <div className="space-y-3">
                <span className="text-[9px] font-mono font-black text-slate-400 block uppercase tracking-wider">Coverage Areas</span>
                <nav className="flex flex-col gap-2.5 text-xs font-bold uppercase tracking-wider">
                  <button 
                    onClick={() => onNavClick('areas-covered')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Service Areas
                  </button>
                  <button 
                    onClick={() => onNavClick('removals-salford')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Salford Removals
                  </button>
                  <button 
                    onClick={() => onNavClick('removals-stockport')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Stockport Removals
                  </button>
                  <button 
                    onClick={() => onNavClick('removals-altrincham')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Altrincham Removals
                  </button>
                  <button 
                    onClick={() => onNavClick('removals-bolton')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Bolton Removals
                  </button>
                  <button 
                    onClick={() => onNavClick('removals-oldham')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Oldham Removals
                  </button>
                  <button 
                    onClick={() => onNavClick('blog')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    Our Blog
                  </button>
                  <button 
                    onClick={() => onNavClick('faqs')} 
                    className="text-left text-slate-500 hover:text-[#E53935] transition-colors cursor-pointer w-fit"
                  >
                    FAQ's
                  </button>
                </nav>
              </div>
            </div>
          </div>

          {/* Column 3: Communication pathways and Working Hours */}
          <div className="space-y-6">
            <h3 className="text-display text-xs font-black uppercase tracking-widest text-slate-950 border-l-2 border-[#E53935] pl-3">
              Contact Dispatch
            </h3>

            <div className="space-y-4 text-xs text-slate-600 font-semibold">
              <a href="tel:+447345889207" className="flex gap-3 text-slate-700 hover:text-[#E53935] transition-colors">
                <Phone className="h-4 w-4 text-[#E53935] shrink-0 mt-0.5" />
                <span className="font-extrabold text-slate-950">+44 7345 889207</span>
              </a>

              <a href="mailto:info@nextremovals.com" className="flex gap-3 text-slate-700 hover:text-[#E53935] transition-colors">
                <Mail className="h-4 w-4 text-[#E53935] shrink-0 mt-0.5" />
                <span className="font-extrabold text-slate-950">info@nextremovals.com</span>
              </a>

              <div className="flex gap-3 pt-4 border-t border-zinc-200">
                <Clock className="h-4 w-4 text-[#E53935] shrink-0 mt-0.5" />
                <div>
                  <span className="font-bold text-slate-950 block uppercase text-[10px] tracking-wider">Operating Hours:</span>
                  <span className="text-[11px] text-slate-500 block leading-relaxed mt-0.5">
                    Monday to Sunday: 7:00 AM - 9:00 PM <br />
                    (Emergency Same-Day Response Active)
                  </span>
                </div>
              </div>
            </div>
          </div>

        </div>

        {/* Bottom copyright and legal notices */}
        <div className="mt-16 pt-8 border-t border-zinc-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-[10px] text-slate-500 font-black uppercase tracking-wider">
          <p>© {currentYear} Next Removals Ltd. All rights reserved.</p>
          <div className="flex flex-wrap gap-x-6 gap-y-2">
          </div>
        </div>

      </div>
    </footer>
  );
}
