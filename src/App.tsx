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

      {/* Floating WhatsApp Button */}
      <a
        href="https://wa.me/447345889207"
        target="_blank"
        rel="noopener noreferrer"
        className="fixed bottom-6 right-6 z-50 flex items-center justify-center bg-[#25D366] hover:bg-[#22c35e] text-white p-3.5 sm:p-4 rounded-full shadow-[0_4px_14px_rgba(37,211,102,0.4)] hover:shadow-[0_6px_20px_rgba(37,211,102,0.6)] hover:scale-110 transition-all duration-300 select-none group"
        aria-label="Contact us on WhatsApp"
        id="whatsapp-floating-button"
      >
        <span className="absolute right-full mr-3 bg-slate-950 text-white text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 pointer-events-none whitespace-nowrap shadow-md">
          Chat on WhatsApp
        </span>
        {/* Pulsing Outer Ring */}
        <span className="absolute inset-0 rounded-full bg-[#25D366] opacity-40 animate-ping pointer-events-none" />
        {/* SVG WhatsApp Brand Logo */}
        <svg 
          xmlns="http://www.w3.org/2000/svg" 
          viewBox="0 0 448 512" 
          fill="currentColor" 
          className="h-6 w-6 relative z-10"
        >
          <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 512l148.4-38.9c32.7 17.9 69.5 27.3 107.4 27.3 122.4 0 222-99.6 222-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-88 23.1 23.5-85.8-4.4-7c-18.4-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.7-186.6 184.7zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
        </svg>
      </a>
    </div>
  );
}
