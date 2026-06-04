import { useState, useRef, useEffect } from 'react';
import Navigation from './components/Navigation';
import Hero from './components/Hero';
import WhyChooseUs from './components/WhyChooseUs';
import ServicesGrid from './components/ServicesGrid';
import HowItWorks from './components/HowItWorks';
import AreasCovered from './components/AreasCovered';
import RecentWork from './components/RecentWork';
import Reviews from './components/Reviews';
import FAQs from './components/FAQs';
import FinalCTA from './components/FinalCTA';
import Footer from './components/Footer';
import AboutUs from './components/AboutUs';
import HouseRemovals from './components/HouseRemovals';
import PackingServices from './components/PackingServices';
import CommercialMoving from './components/CommercialMoving';
import FurnitureMoving from './components/FurnitureMoving';
import SameDayRemovals from './components/SameDayRemovals';
import ManAndVan from './components/ManAndVan';
import BlogPage from './components/BlogPage';
import AreasPage from './components/AreasPage';
import FaqPage from './components/FaqPage';
import RemovalsSalford from './components/RemovalsSalford';
import RemovalsStockport from './components/RemovalsStockport';
import RemovalsAltrincham from './components/RemovalsAltrincham';
import RemovalsBolton from './components/RemovalsBolton';
import RemovalsOldham from './components/RemovalsOldham';
import QuoteSuccessModal from './components/QuoteSuccessModal';
import LeadPopup from './components/LeadPopup';
import { QuoteRequest } from './types';

export default function App() {
  const [currentPage, setCurrentPage] = useState<'home' | 'about' | 'house-removals' | 'packing-services' | 'commercial-moving' | 'furniture-moving' | 'same-day-removals' | 'man-and-van' | 'blog' | 'areas-covered' | 'faqs' | 'removals-salford' | 'removals-stockport' | 'removals-altrincham' | 'removals-bolton' | 'removals-oldham'>('home');
  const [activeQuote, setActiveQuote] = useState<QuoteRequest | null>(null);
  const [quoteSubmissionsTrigger, setQuoteSubmissionsTrigger] = useState(0);
  const [isLeadPopupOpen, setIsLeadPopupOpen] = useState(false);

  // Focus reference for the quote form container
  const quoteFormRef = useRef<HTMLFormElement | null>(null);

  // Page title setup based on current layout view
  useEffect(() => {
    if (currentPage === 'about') {
      document.title = "About Us | Next Removals Manchester";
    } else if (currentPage === 'house-removals') {
      document.title = "House Removals Manchester — Professional Moving Service | Next Removals";
    } else if (currentPage === 'packing-services') {
      document.title = "Packing Services Manchester — Professional House Packing | Next Removals";
    } else if (currentPage === 'commercial-moving') {
      document.title = "Commercial Moving Manchester — Office Removals | Next Removals";
    } else if (currentPage === 'furniture-moving') {
      document.title = "Furniture Moving Manchester — Single Items to Full Rooms | Next Removals";
    } else if (currentPage === 'same-day-removals') {
      document.title = "Same Day Removals Manchester — Fast, Reliable, Fully Insured | Next Removals";
    } else if (currentPage === 'man-and-van') {
      document.title = "Man and Van Manchester — Affordable, Fully Insured Moving | Next Removals";
    } else if (currentPage === 'blog') {
      document.title = "The North West Moving Journal — Industry Articles & Tips | Next Removals";
    } else if (currentPage === 'areas-covered') {
      document.title = "Service Areas Covered — Greater Manchester Coverage | Next Removals";
    } else if (currentPage === 'faqs') {
      document.title = "Frequently Asked Questions — Removals & Packing FAQs | Next Removals";
    } else if (currentPage === 'removals-salford') {
      document.title = "House Removals Salford | Next Removals";
    } else if (currentPage === 'removals-stockport') {
      document.title = "House Removals Stockport | Next Removals";
    } else if (currentPage === 'removals-altrincham') {
      document.title = "House Removals Altrincham | Next Removals";
    } else if (currentPage === 'removals-bolton') {
      document.title = "House Removals Bolton | Next Removals";
    } else if (currentPage === 'removals-oldham') {
      document.title = "House Removals Oldham | Next Removals";
    } else {
      document.title = "House Removals Manchester | Next Removals";
    }
  }, [currentPage]);

  // First-time landing logic (appears 1 second after landing once per session)
  useEffect(() => {
    const hasShown = sessionStorage.getItem('next_removals_popup_shown');
    if (!hasShown) {
      const timer = setTimeout(() => {
        setIsLeadPopupOpen(true);
        sessionStorage.setItem('next_removals_popup_shown', 'true');
      }, 1000);
      return () => clearTimeout(timer);
    }
  }, []);

  const handleQuoteGenerated = (quote: QuoteRequest) => {
    setActiveQuote(quote);
    setQuoteSubmissionsTrigger(prev => prev + 1);
  };

  const handleScrollToSection = (sectionId: string) => {
    if (sectionId === 'about') {
      setCurrentPage('about');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'house-removals') {
      setCurrentPage('house-removals');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'packing-services') {
      setCurrentPage('packing-services');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'commercial-moving') {
      setCurrentPage('commercial-moving');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'furniture-moving') {
      setCurrentPage('furniture-moving');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'same-day-removals') {
      setCurrentPage('same-day-removals');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'man-and-van') {
      setCurrentPage('man-and-van');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'blog') {
      setCurrentPage('blog');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'areas-covered') {
      setCurrentPage('areas-covered');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'removals-salford') {
      setCurrentPage('removals-salford');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'removals-stockport') {
      setCurrentPage('removals-stockport');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'removals-altrincham') {
      setCurrentPage('removals-altrincham');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'removals-bolton') {
      setCurrentPage('removals-bolton');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'removals-oldham') {
      setCurrentPage('removals-oldham');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (sectionId === 'faqs') {
      setCurrentPage('faqs');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (currentPage !== 'home') {
      setCurrentPage('home');
      // Delay slightly for the homepage modules to mount in DOM before navigating/scrolling
      setTimeout(() => {
        const el = document.getElementById(sectionId);
        if (el) {
          el.scrollIntoView({ behavior: 'smooth' });
        } else {
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      }, 150);
    } else {
      if (sectionId === 'home') {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else {
        const el = document.getElementById(sectionId);
        if (el) {
          el.scrollIntoView({ behavior: 'smooth' });
        }
      }
    }
  };

  const handleTriggerQuoteFormFocus = () => {
    setIsLeadPopupOpen(true);
  };

  const handleAreaBadgeSelect = (name: string) => {
    setIsLeadPopupOpen(true);
  };

  return (
    <div className="min-h-screen flex flex-col bg-slate-50 relative selection:bg-[#E53935] selection:text-white">
      {/* Sticky header controls with active page context */}
      <Navigation 
        onNavClick={handleScrollToSection}
        onSubmitQuoteClick={handleTriggerQuoteFormFocus}
        quoteSubmissionsUpdatedTrigger={quoteSubmissionsTrigger}
        currentPage={currentPage}
      />

      {/* Main landing contents */}
      <main className="flex-1 w-full">
        {currentPage === 'home' ? (
          <>
            {/* Structured Schema.org JSON-LD LocalBusiness Data */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "LocalBusiness",
                  "name": "Next Removals",
                  "description": "Professional house removals company serving Manchester and Greater Manchester. Fully insured, same day available.",
                  "url": "https://nextremovals.com",
                  "telephone": "+447345889207",
                  "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "Manchester",
                    "addressRegion": "Greater Manchester",
                    "addressCountry": "GB"
                  },
                  "areaServed": [
                    "Manchester", "Salford", "Stockport", "Trafford", "Oldham",
                    "Bolton", "Rochdale", "Bury", "Wigan", "Tameside",
                    "Altrincham", "Preston", "Liverpool"
                  ],
                  "aggregateRating": {
                    "@type": "AggregateRating",
                    "ratingValue": "5",
                    "reviewCount": "169"
                  },
                  "openingHours": "Mo-Su 07:00-20:00",
                  "priceRange": "££"
                })
              }}
            />

            {/* Structured Schema.org JSON-LD FAQPage Data */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "FAQPage",
                  "mainEntity": [
                    {
                      "@type": "Question",
                      "name": "How much do house removals cost in Manchester?",
                      "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "The cost depends on the size of your home, how far you're moving, and whether you need packing. A one-bedroom flat within Manchester typically starts from around £200 to £350. A three-bedroom house move can range from £500 to £900. We always give you a fixed quote upfront so there are no surprises on the day."
                      }
                    },
                    {
                      "@type": "Question",
                      "name": "Do you provide a packing service?",
                      "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. Our team can pack your full home or just the rooms you'd rather not deal with yourself. We use proper removal boxes, bubble wrap, and packing paper to make sure everything arrives safely. Just let us know when you get in touch and we'll include it in your quote."
                      }
                    },
                    {
                      "@type": "Question",
                      "name": "Can you move us same day?",
                      "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "In many cases, yes. We offer same day removals across Manchester when our schedule allows. The sooner you call, the better your chances of getting a slot. We'd recommend calling before midday for same day bookings."
                      }
                    },
                    {
                      "@type": "Question",
                      "name": "Are you fully insured?",
                      "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. Next Removals is fully insured, so your belongings are covered throughout the move. We carry goods in transit insurance and public liability cover on every job."
                      }
                    },
                    {
                      "@type": "Question",
                      "name": "Do you cover areas outside Manchester?",
                      "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "We cover all of Greater Manchester including Salford, Stockport, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, and Trafford. We also carry out moves to and from Preston, Liverpool, and other parts of the North West."
                      }
                    },
                    {
                      "@type": "Question",
                      "name": "What happens if something gets damaged?",
                      "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "It rarely happens because we take great care with every move. But if it does, our insurance covers it. We'll sort it out without fuss."
                      }
                    }
                  ]
                })
              }}
            />

            {/* Hero Section containing instant Quote Form Request Widget */}
            <Hero 
              onQuoteGenerated={handleQuoteGenerated}
              formRef={quoteFormRef}
              onQuoteTrigger={handleTriggerQuoteFormFocus}
            />

            {/* Narrative & pillars description */}
            <WhyChooseUs />

            {/* Grid description maps 6 clean service cards */}
            <ServicesGrid 
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />

            {/* 3 Step Moving Progression Line Flow */}
            <HowItWorks />

            {/* Regional covering clouds & postcode search checking widget */}
            <AreasCovered 
              onAreaBadgeClick={handleAreaBadgeSelect}
              onViewAllClick={() => handleScrollToSection('areas-covered')}
            />

            {/* Real work photos and trust signals */}
            <RecentWork />

            {/* 4 Cards and Schema aggregators */}
            <Reviews />

            {/* Accordions list */}
            <FAQs />

            {/* High impact Conversion footer banner */}
            <FinalCTA 
              onQuoteTrigger={handleTriggerQuoteFormFocus}
            />
          </>
        ) : currentPage === 'about' ? (
          <>
            {/* Structured Schema.org JSON-LD AboutPage Data */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "AboutPage",
                  "name": "About Next Removals",
                  "description": "Next Removals is a local Manchester house removal company offering fully insured, same day removals across Greater Manchester.",
                  "url": "https://nextremovals.com/about",
                  "mainEntity": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  }
                })
              }}
            />
            <AboutUs 
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'house-removals' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for House Removals */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "House Removals Manchester",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": "Greater Manchester",
                  "description": "Professional, fully insured house removals across Manchester and Greater Manchester. Fixed pricing, same day available.",
                  "url": "https://nextremovals.com/house-removals-manchester"
                })
              }}
            />
            <HouseRemovals 
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'packing-services' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Packing Services */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "Packing Services Manchester",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": "Greater Manchester",
                  "description": "Professional full, part, and fragile-only packing services in Manchester. All materials included. Fixed pricing, fully insured.",
                  "url": "https://nextremovals.com/packing-services-manchester"
                })
              }}
            />
            <PackingServices 
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'commercial-moving' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Commercial Moving */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "Commercial Moving Manchester",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": "Greater Manchester",
                  "description": "Professional office removals and commercial moving services across Manchester. Minimal downtime, weekend moves available, fully insured.",
                  "url": "https://nextremovals.com/commercial-moving-manchester"
                })
              }}
            />
            <CommercialMoving 
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'furniture-moving' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Furniture Moving */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "Furniture Moving Manchester",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": "Greater Manchester",
                  "description": "Professional furniture moving across Manchester. Single items, full rooms, awkward pieces — two-man team, fully insured, same day available.",
                  "url": "https://nextremovals.com/furniture-moving-manchester"
                })
              }}
            />
            <FurnitureMoving 
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'same-day-removals' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Same Day Removals */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "Same Day Removals Manchester",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": "Greater Manchester",
                  "description": "Same day and emergency removals across Manchester and Greater Manchester. Fast response, fully insured, fixed price. Available 7 days a week.",
                  "url": "https://nextremovals.com/same-day-removals-manchester"
                })
              }}
            />
            <SameDayRemovals
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'man-and-van' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Man and Van */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "Man and Van Manchester",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": "Greater Manchester",
                  "description": "Affordable man and van service across Manchester and Greater Manchester. Hourly rates from £50/hr, fixed quotes available, fully insured, same day available.",
                  "url": "https://nextremovals.com/man-and-van-manchester"
                })
              }}
            />
            <ManAndVan
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'areas-covered' ? (
          <>
            {/* Structured Schema.org JSON-LD LocalBusiness Data for Areas Covered */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "LocalBusiness",
                  "name": "Next Removals",
                  "description": "Professional removals company serving Manchester, Greater Manchester, and surrounding areas. Fully insured, same day available.",
                  "url": "https://nextremovals.com/areas-covered",
                  "telephone": "+447345889207",
                  "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "Manchester",
                    "addressRegion": "Greater Manchester",
                    "addressCountry": "GB"
                  },
                  "areaServed": [
                    "Manchester", "Salford", "Stockport", "Trafford", "Oldham", "Bolton",
                    "Rochdale", "Bury", "Wigan", "Tameside", "Altrincham", "Stretford",
                    "Sale", "Eccles", "Chorlton", "Didsbury", "Fallowfield", "Withington",
                    "Rusholme", "Ancoats", "Levenshulme", "Wythenshawe", "Cheadle",
                    "Bramhall", "Hazel Grove", "Marple", "Preston", "Liverpool", "Leeds"
                  ]
                })
              }}
            />
            <AreasPage
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'removals-salford' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Salford Removals */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "House Removals Salford",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": { "@type": "City", "name": "Salford" },
                  "description": "Professional house removals across Salford. Salford Quays apartment specialists. Fully insured, fixed pricing, same day available.",
                  "url": "https://nextremovals.com/removals-salford"
                })
              }}
            />
            <RemovalsSalford
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'removals-stockport' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Stockport Removals */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "House Removals Stockport",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": { "@type": "City", "name": "Stockport" },
                  "description": "Professional house removals across Stockport and surrounding areas. Fully insured, fixed pricing, same day available.",
                  "url": "https://nextremovals.com/removals-stockport"
                })
              }}
            />
            <RemovalsStockport
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'removals-altrincham' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Altrincham Removals */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "House Removals Altrincham",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": { "@type": "City", "name": "Altrincham" },
                  "description": "Professional house removals across Altrincham, Hale, Bowdon, Timperley and surrounding areas. Fully insured, fixed pricing, same day available.",
                  "url": "https://nextremovals.com/removals-altrincham"
                })
              }}
            />
            <RemovalsAltrincham
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'removals-bolton' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Bolton Removals */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "House Removals Bolton",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": { "@type": "City", "name": "Bolton" },
                  "description": "Professional house removals across Bolton, Horwich, Farnworth, Westhoughton and surrounding areas. Fully insured, fixed pricing, same day available.",
                  "url": "https://nextremovals.com/removals-bolton"
                })
              }}
            />
            <RemovalsBolton
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'removals-oldham' ? (
          <>
            {/* Structured Schema.org JSON-LD Service Data for Oldham Removals */}
            <script
              type="application/ld+json"
              dangerouslySetInnerHTML={{
                __html: JSON.stringify({
                  "@context": "https://schema.org",
                  "@type": "Service",
                  "name": "House Removals Oldham",
                  "provider": {
                    "@type": "LocalBusiness",
                    "name": "Next Removals",
                    "address": {
                      "@type": "PostalAddress",
                      "addressLocality": "Manchester",
                      "addressRegion": "Greater Manchester",
                      "addressCountry": "GB"
                    }
                  },
                  "areaServed": { "@type": "City", "name": "Oldham" },
                  "description": "Professional house removals across Oldham, Chadderton, Royton, Shaw, Saddleworth and surrounding areas. Fully insured, fixed pricing, same day available.",
                  "url": "https://nextremovals.com/removals-oldham"
                })
              }}
            />
            <RemovalsOldham
              onQuoteTrigger={handleTriggerQuoteFormFocus}
              onNavigateToSection={handleScrollToSection}
            />
          </>
        ) : currentPage === 'faqs' ? (
          <FaqPage
            onQuoteTrigger={handleTriggerQuoteFormFocus}
            onNavigateToSection={handleScrollToSection}
          />
        ) : (
          <BlogPage
            onQuoteTrigger={handleTriggerQuoteFormFocus}
            onNavigateToSection={handleScrollToSection}
          />
        )}
      </main>

      {/* Multi-column index mapping, operational times & licensing */}
      <Footer onNavClick={handleScrollToSection} />

      {/* Lead Form Pop-up */}
      <LeadPopup 
        isOpen={isLeadPopupOpen}
        onClose={() => setIsLeadPopupOpen(false)}
        onQuoteGenerated={handleQuoteGenerated}
      />

      {/* Success generated pop-up estimate modal overlay code */}
      {activeQuote && (
        <QuoteSuccessModal 
          quote={activeQuote}
          onClose={() => setActiveQuote(null)}
        />
      )}
    </div>
  );
}
