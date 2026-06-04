import React, { useState, useMemo } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { 
  ArrowLeft, 
  Search, 
  Calendar, 
  Clock, 
  User, 
  Tag, 
  ChevronRight, 
  Sparkles, 
  CheckCheck,
  Share2, 
  Bookmark, 
  ThumbsUp, 
  ArrowRight,
  BookOpen,
  MessageSquare,
  HelpCircle,
  TrendingUp,
  MapPin,
  ClipboardCheck,
  Send
} from 'lucide-react';

interface BlogPageProps {
  onQuoteTrigger: () => void;
  onNavigateToSection: (sectId: string) => void;
}

interface BlogPost {
  id: string;
  title: string;
  slug: string;
  category: 'Moving Guides' | 'Packing Hacks' | 'Manchester Insights' | 'Student Living';
  readTime: string;
  date: string;
  author: string;
  authorRole: string;
  authorAvatar: string;
  summary: string;
  image: string;
  featured?: boolean;
  content: {
    sectionTitle: string;
    paragraphs: string[];
    bulletPoints?: string[];
  }[];
}

export default function BlogPage({ onQuoteTrigger, onNavigateToSection }: BlogPageProps) {
  const [selectedPost, setSelectedPost] = useState<BlogPost | null>(null);
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedCategory, setSelectedCategory] = useState<string>('All');
  const [bookmarkedIds, setBookmarkedIds] = useState<string[]>([]);
  const [likedIds, setLikedIds] = useState<string[]>([]);
  const [newsletterEmail, setNewsletterEmail] = useState('');
  const [newsletterSubscribed, setNewsletterSubscribed] = useState(false);
  const [commentName, setCommentName] = useState('');
  const [commentText, setCommentText] = useState('');
  const [commentsList, setCommentsList] = useState<{name: string, date: string, text: string}[]>([
    { name: "Robert Davies", date: "Yesterday, 3:15 PM", text: "This checklist is a life saver. I am moving to Ancoats next week and Council parking permit was something I completely forgot about. Excellent write-up!" },
    { name: "Siobhan Gallagher", date: "2 days ago", text: "The advice on moving mid-week Tue-Thu is spot on. Saved us nearly £120 when booking our Luton van with Next Removals." }
  ]);

  const blogPosts = useMemo<BlogPost[]>(() => [
    {
      id: 'post-1',
      title: 'The Ultimate Manchester Moving Checklist: 2 Weeks to Moving Day',
      slug: 'manchester-moving-checklist-guide',
      category: 'Moving Guides',
      readTime: '6 min read',
      date: 'May 28, 2026',
      author: 'David Henderson',
      authorRole: 'Senior Relocations Expert',
      authorAvatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200',
      summary: 'Relocating to or within Manchester? This week-by-week timeline ensures absolutely zero packing emergencies, parking permit fines, or missed utilities.',
      image: 'https://i.ibb.co/sd1qywtN/18194.jpg',
      featured: true,
      content: [
        {
          sectionTitle: 'Preparing for the North West Relocation',
          paragraphs: [
            'Relocating to a new apartment or a suburban family house is an exciting milestone. However, without a systematic, chronological map of action items, the logistics can rapidly become chaotic. Manchester in particular, with its strict city centre parking slots, double yellow lines, and dense residential zones, requires professional foresight.',
            'As removals experts with thousands of successful North West moves, we have consolidated our workflow into a high-octane 2-week checklist. Follow this guide to guarantee a flawless, stress-free transition on your big day.'
          ]
        },
        {
          sectionTitle: 'Week 2: Clearout and Council Permits',
          paragraphs: [
            'The absolute secret to keeping moving costs minimal is simple: do not pay to move items you no longer utilize or want. Spend the start of your final fortnight ruthlessly sorting through cupboards, garages, and wardrobes.',
            'Additionally, if you are transitioning to or from high-density spots like Ancoats, Green Quarter, Deansgate, or Castlefield, you must immediately coordinate parking permits. Fail to do this, and you run the risk of holding up the team or getting hit with heavy local parking penalties.'
          ],
          bulletPoints: [
            'Categorize items into: Keep, Donate, Sell (Facebook Marketplace is perfect for Manchester locals), and Recycle.',
            'Acquire official parking dispensations or suspension permits from Manchester City Council or Salford Council.',
            'Alert your utility providers (British Gas, United Utilities, Virgin Media/BT broadband) of the precise relocation date.',
            'Begin consuming frozen food items and liquids to simplify kitchen packing next week.'
          ]
        },
        {
          sectionTitle: 'Week 1: Heavy Packing and Safe Packing Techniques',
          paragraphs: [
            'Now is the time to acquire premium double-walled cartons (we pack with pristine, high-density Next Removals heavy grade materials). Start with the items you will not need over the final seven days.',
            'Make sure you label every carton clearly on multiple sides, indicating both the items inside and the destination room. This is the difference between finding your kettle in 5 seconds and ripping open 15 unlabelled boxes in a panic.'
          ],
          bulletPoints: [
            'Do not mix items from different rooms inside a single carton; it slows down the unpacking flow significantly.',
            'Wrap double layers of bubble wrap round ceramics, wine glasses, and family keepsakes.',
            'Fill unused hollow spaces in boxes with crumpled packing paper. If items can rattle, they can shift and fracture.',
            'Pack a separate, highly accessible "Essential Box" containing bedding, device chargers, dynamic documents, snacks, and a kettle.'
          ]
        },
        {
          sectionTitle: 'Moving Eve & Relocation Day',
          paragraphs: [
            'Defrost your refrigerator at least 18 hours prior to our vehicle arriving. If we are running an early morning schedule, ensure your stairs and entrance corridors are totally clear of loose shoes, bikes, and delivery boxes.',
            'When our Next Removals driver and helpers pull up, we will perform a brief walk-through of your premises. Relax, grab a cup of coffee, and let our highly-trained loaders handle all heavy lifting, wrapping, and secure door-to-door transit.'
          ]
        }
      ]
    },
    {
      id: 'post-2',
      title: '5 Clever Packing Secrets to Cut Your Relocation Time in Half',
      slug: 'clever-packing-secrets-relocation-hacks',
      category: 'Packing Hacks',
      readTime: '4 min read',
      date: 'May 25, 2026',
      author: 'Sarah Jenkins',
      authorRole: 'Principal Packing Stylist',
      authorAvatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=200',
      summary: 'Learn how professional packers protect delicate chinaware, wrap bulky wardrobes, and speed up the loading sequence using everyday household assets.',
      image: 'https://i.ibb.co/vCxFqRKf/image.png',
      content: [
        {
          sectionTitle: 'Pack Like a Relocations Pro',
          paragraphs: [
            'Ask any family what they dread most about moving, and the answer is universally the same: packing. It is tedious, time-consuming, and physically taxing.',
            'But packing does not have to eat up all your free evenings. By deploying a selection of industrial secrets and smart lifestyle hacks, you can easily double your wrapping output and protect your valuables against high-velocity vertical vibrations during transit.'
          ]
        },
        {
          sectionTitle: 'Secret 1: Leave Clothes on Hangers',
          paragraphs: [
            'Taking shirts and dresses off hangers, folding them into cardboard suitcases, and then re-hanging them in your next bedroom is an enormous waste of precious time. Instead, slip heavy-duty bin bags or clothing covers over clusters of 10-15 hanging clothes, tying the bag tightly around the hanger hooks.',
            'When our next Luton truck arrives, we can slide these garment groups straight into our dedicated secure wardrobe boxes. When arriving at your clean destination, you simply lift them out and place them directly in your new wardrobe in under five seconds.'
          ]
        },
        {
          sectionTitle: 'Secret 2: Use Plastic Wrap for Dresser Drawers',
          paragraphs: [
            'Why spend hours taking socks, t-shirts, and bed sheets out of chest drawers when they are already perfectly folded and contained? Keep items inside the drawers, and wrap the entire drawer frame with a few layers of professional cling-wrap stretch film.',
            'This holds the internal goods completely in place, keeps dust out, and allows our heavy lifters to carry the drawer unit safely without losing small valuables.'
          ]
        },
        {
          sectionTitle: 'Secret 3: The Plate Stacking Revelation',
          paragraphs: [
            'Most people wrap ceramic plates individually and stack them flat. This is actually high-risk, as ceramic tableware cannot take heavy vertical loads when laid flat. Instead, wrap them and place them standing up vertically on their edges inside heavy cartons, like records or files.',
            'Plate edges are engineered to withstand significantly higher impacts, dramatically decreasing the rate of breaks during rapid stops.'
          ]
        }
      ]
    },
    {
      id: 'post-3',
      title: 'Student Moving in Manchester: How to Avoid Deposit Deductions and Fine Traps',
      slug: 'student-moving-manchester-tenancy-checklist',
      category: 'Student Living',
      readTime: '5 min read',
      date: 'May 21, 2026',
      author: 'Marcus Vance',
      authorRole: 'Student Logistics Lead',
      authorAvatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=200',
      summary: 'A survival handbook for students relocating across Fallowfield, Rusholme, or Withington. Secure your deposit with our professional packing and checkout checklist.',
      image: 'https://i.ibb.co/qF3b2Qwk/12404.jpg',
      content: [
        {
          sectionTitle: 'The Manchester Academic Move Cycle',
          paragraphs: [
            'With over 100,000 active students navigating Manchester Metropolitan, University of Manchester, and Salford, the summer student relocation window is incredibly fast-paced. Thousands of students transition out of halls and shared HMO housing in Fallowfield, Rusholme, Withington, and Hulme simultaneously.',
            'In the rush to pack bags and catch terminal transport, many students leave property rooms in less-than-perfect conditions. This leads to heavy tenancy deposit subtractions or unexpected clean-up fees. Our guide outlines exactly how to leave your rental safely and move your belongings smoothly.'
          ]
        },
        {
          sectionTitle: '1. Photograph Everything Before & After',
          paragraphs: [
            'The absolute rule of tenant protection is documentation. Clean the room thoroughly, patch small blue-tac tears, and capture high-resolution imagery of all carpets, skirting boards, door frames, and kitchen appliances.',
            'Having timestamped photographic proof stops letting agencies from charging you for pre-existing damage or wear-and-tear.'
          ]
        },
        {
          sectionTitle: '2. Book Off-Peak Student Specials Early',
          paragraphs: [
            'Because student leases usually end on the exact same days at the end of semesters, booking a man and van at the last minute is extremely difficult and expensive.',
            'We run dedicated student vans in areas near Rusholme and Withington. Booking just two weeks ahead saves you up to 30% on transport rates and guarantees your time slot so you don\'t miss your train home.'
          ]
        }
      ]
    },
    {
      id: 'post-4',
      title: 'How to Plan a Seamless Commercial Move with Zero Staff Downtime',
      slug: 'commercial-office-move-manchester-it-guide',
      category: 'Moving Guides',
      readTime: '5 min read',
      date: 'May 16, 2026',
      author: 'David Henderson',
      authorRole: 'Senior Relocations Expert',
      authorAvatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200',
      summary: 'A step-by-step masterclass for Manchester business relocations. How to coordinate server decommissioning, workstation setups, and minimize customer interruptions.',
      image: 'https://i.ibb.co/hJ18LQJv/Whats-App-Image-2026-05-20-at-3-04-26-PM.jpg',
      content: [
        {
          sectionTitle: 'Maximizing Office Operational Efficiency',
          paragraphs: [
            'Relocating a functioning office is an exercise in meticulous logistical planning. Unlike residential moves, an office relocation impacts active workflows, client hotlines, server architectures, and employee schedules.',
            'For a business, every hour spent loading trucks during normal weekday operating hours translates directly to lost revenue. Here is how we execute seamless commercial moves across Manchester Business parks, MediaCityUK, and Spinnyfields with zero system downtime.'
          ]
        },
        {
          sectionTitle: 'Coordinate Weekend & Evening Sequences',
          paragraphs: [
            'The easiest way to prevent office operational disruptions is to complete the entire transit outside normal office hours. Next Removals coordinates premium weekend and late-night office relocation shifts.',
            'By packing on Friday afternoon, relocating workstations over Saturday, and setting up IT networks and chairs on Sunday, your staff can unlock their new office doors on Monday morning and resume work instantly.'
          ]
        }
      ]
    },
    {
      id: 'post-5',
      title: 'Man and Van vs Large Removal Truck: Which Actually Saves More Money?',
      slug: 'man-and-van-vs-removal-truck-costs',
      category: 'Manchester Insights',
      readTime: '4 min read',
      date: 'May 10, 2026',
      author: 'Sarah Jenkins',
      authorRole: 'Principal Packing Stylist',
      authorAvatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=200',
      summary: 'Demystifying relocations math. When is a simpler, hourly professional man and van helper a smarter financial call than booking a full multi-truck layout?',
      image: 'https://i.ibb.co/Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg',
      content: [
        {
          sectionTitle: 'Resolving the Moving Dilemma',
          paragraphs: [
            'When evaluating moving options, many people struggle to choose between booking a smaller, ultra-flexible Man and Van vs. committing to a full-service household removals booking.',
            'Understanding the cost parameters, transit variables, and lifting scopes of both services can save you hundreds of pounds.'
          ]
        },
        {
          sectionTitle: 'Calculate the Volume & Distance',
          paragraphs: [
            'If you are relocating a studio flat or a 1-bed apartment with fewer than 15 total cartons and no massive heavy furniture wardrobes, a Man and Van is significantly more cost-effective. You pay a clear, transparent hourly rate (typically from £50/hr), and have complete control over of the schedule.',
            'However, for a 3-bedroom suburban family house, opting for a smaller van is a classic error. The multiple return journeys required will accumulate hours of transit time on the road, ending up costing much more than booking a single, large, flat-fee Luton removals truck.'
          ]
        }
      ]
    }
  ], []);

  // Filter posts based on search query and category
  const filteredPosts = useMemo(() => {
    return blogPosts.filter(post => {
      const matchSearch = 
        post.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
        post.summary.toLowerCase().includes(searchQuery.toLowerCase()) ||
        post.author.toLowerCase().includes(searchQuery.toLowerCase());
      
      const matchCategory = selectedCategory === 'All' || post.category === selectedCategory;
      return matchSearch && matchCategory;
    });
  }, [blogPosts, searchQuery, selectedCategory]);

  const categories = ['All', 'Moving Guides', 'Packing Hacks', 'Manchester Insights', 'Student Living'];

  // Featured post is typically the first featured item
  const featuredPost = useMemo(() => {
    return blogPosts.find(p => p.featured) || blogPosts[0];
  }, [blogPosts]);

  const handleToggleBookmark = (id: string, e: React.MouseEvent) => {
    e.stopPropagation();
    setBookmarkedIds(prev => 
      prev.includes(id) ? prev.filter(bId => bId !== id) : [...prev, id]
    );
  };

  const handleToggleLike = (id: string, e: React.MouseEvent) => {
    e.stopPropagation();
    setLikedIds(prev => 
      prev.includes(id) ? prev.filter(lId => lId !== id) : [...prev, id]
    );
  };

  const handleNewsletterSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (newsletterEmail) {
      setNewsletterEmail('');
      setNewsletterSubscribed(true);
      setTimeout(() => setNewsletterSubscribed(false), 5000);
    }
  };

  const handleAddComment = (e: React.FormEvent) => {
    e.preventDefault();
    if (commentName && commentText) {
      setCommentsList(prev => [
        {
          name: commentName,
          date: "Just now",
          text: commentText
        },
        ...prev
      ]);
      setCommentText('');
      setCommentName('');
    }
  };

  return (
    <div className="bg-white min-h-screen pb-20 relative overflow-hidden" id="blog-page-root">
      
      {/* Decorative ambient background spots */}
      <div className="absolute top-0 right-0 w-96 h-96 bg-[radial-gradient(ellipse_at_top_right,rgba(229,57,53,0.04),transparent_50%)] pointer-events-none" />
      <div className="absolute top-1/2 left-0 w-80 h-80 bg-[radial-gradient(ellipse_at_center,rgba(229,57,53,0.02),transparent_50%)] pointer-events-none" />      {/* Hero Header block with professional editorial feel */}
      <motion.div 
        initial={{ opacity: 0, y: -15 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6, ease: [0.16, 1, 0.3, 1] }}
        className="bg-zinc-50 border-b border-zinc-200 py-12 md:py-16 mb-16"
        id="blog-hero-header"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="max-w-3xl mx-auto text-center">
            <h1 className="text-display text-4xl sm:text-5xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight">
              Moving Tips, Guides & Advice from Next Removals
            </h1>
            <p className="mt-4 text-slate-600 text-xs sm:text-sm font-semibold max-w-2xl mx-auto leading-relaxed m-0">
              Planning a house move in Manchester? You're in the right place. Our blog covers everything you need to know — from how much removals cost and when to book, to packing room by room and what to do if your move chain collapses. Real advice from a local Manchester removal company that does this every day.
            </p>
          </div>
        </div>
      </motion.div>

      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">
        
        <AnimatePresence mode="wait">
          {!selectedPost ? (
            <motion.div 
              key="list-view"
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              className="space-y-16"
            >
              
              {/* FEATURED POST HERO (Visually stunning $10k layout) */}
              {featuredPost && !selectedCategory && !searchQuery && (
                <div className="bg-zinc-50 border border-zinc-200 rounded-[36px] overflow-hidden p-4 sm:p-6 md:p-8 hover:shadow-xl transition-all duration-300" id="blog-featured-card">
                  <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    
                    <div className="lg:col-span-6 relative overflow-hidden rounded-[24px] aspect-[4/3] lg:aspect-[1.1] bg-zinc-200 group">
                      <img 
                        src={featuredPost.image} 
                        alt={featuredPost.title + " - Featured House Removals Resource"} 
                        title={featuredPost.title + " - Next Removals"}
                        loading="lazy"
                        width="600"
                        height="450"
                        referrerPolicy="no-referrer"
                        className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                      />
                      <div className="absolute top-4 left-4 bg-slate-950/90 text-white font-sans text-[8px] font-black tracking-widest uppercase px-3.5 py-1.5 rounded-full select-none shadow-sm flex items-center gap-1.5">
                        <Sparkles className="h-3 w-3 text-[#E53935] fill-current" />
                        FEATURED MASTERCLASS
                      </div>
                    </div>

                    <div className="lg:col-span-6 text-left space-y-6">
                      <div className="flex items-center gap-2">
                        <span className="bg-red-50 border border-red-150 text-[#E53935] text-[9px] font-sans font-black tracking-widest uppercase px-3.5 py-1.5 rounded-full">
                          {featuredPost.category}
                        </span>
                        <span className="text-zinc-400 text-xs font-semibold flex items-center gap-1.5">
                          <Clock className="h-3.5 w-3.5" />
                          {featuredPost.readTime}
                        </span>
                      </div>

                      <h3 className="text-display text-2xl sm:text-3xl md:text-3.5xl font-black text-slate-950 uppercase tracking-tight m-0 leading-tight hover:text-[#E53935] transition-colors cursor-pointer" onClick={() => setSelectedPost(featuredPost)}>
                        {featuredPost.title}
                      </h3>

                      <p className="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">
                        {featuredPost.summary}
                      </p>

                      <div className="flex items-center justify-between pt-2 border-t border-zinc-200">
                        <div className="flex items-center gap-3">
                          <img 
                            src={featuredPost.authorAvatar} 
                            alt={featuredPost.author + " - logistics consultant"} 
                            title={featuredPost.author + " - next removals advisor"}
                            loading="lazy"
                            width="40"
                            height="40"
                            className="h-10 w-10 rounded-full border border-zinc-200 object-cover"
                          />
                          <div>
                            <span className="text-xs font-black text-slate-950 uppercase block">{featuredPost.author}</span>
                            <span className="text-[10px] text-slate-400 font-bold uppercase">{featuredPost.authorRole}</span>
                          </div>
                        </div>

                        <div className="flex items-center gap-2">
                          <button 
                            onClick={(e) => handleToggleBookmark(featuredPost.id, e)}
                            className={`p-2.5 rounded-xl border transition-all duration-200 cursor-pointer ${
                              bookmarkedIds.includes(featuredPost.id) 
                                ? 'bg-red-50 border-[#E53935] text-[#E53935]' 
                                : 'bg-white border-zinc-200 text-zinc-400 hover:text-slate-800'
                            }`}
                            title="Bookmark post"
                          >
                            <Bookmark className="h-4 w-4" />
                          </button>
                          <button 
                            onClick={() => setSelectedPost(featuredPost)}
                            className="rounded-full bg-slate-950 hover:bg-slate-800 text-white font-sans text-[10px] font-black uppercase tracking-widest py-3 px-6 text-center transition-all flex items-center gap-1.5 transform hover:scale-105"
                          >
                            <span>Read Article</span>
                            <ChevronRight className="h-4 w-4" />
                          </button>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              )}

              {/* SEARCH & FILTER BAR */}
              <div className="bg-zinc-50 border border-zinc-200 rounded-[28px] p-4 sm:p-6" id="blog-filter-section">
                <div className="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                  
                  {/* Category filters */}
                  <div className="flex flex-wrap items-center gap-1.5">
                    {categories.map((cat) => (
                      <button
                        key={cat}
                        onClick={() => setSelectedCategory(cat)}
                        className={`rounded-full px-4 py-2 text-[10px] font-sans font-black uppercase tracking-wider border transition-all duration-200 cursor-pointer ${
                          selectedCategory === cat
                            ? 'bg-slate-950 border-slate-950 text-white shadow-xs'
                            : 'bg-white border-zinc-250 text-slate-600 hover:text-slate-900 hover:border-zinc-400'
                        }`}
                      >
                        {cat}
                      </button>
                    ))}
                  </div>

                  {/* Search box input */}
                  <div className="relative w-full lg:max-w-xs shrink-0">
                    <Search className="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400 stroke-[2.5]" />
                    <input
                      type="text"
                      placeholder="Search articles, topics, authors..."
                      value={searchQuery}
                      onChange={(e) => setSearchQuery(e.target.value)}
                      className="w-full bg-white border border-zinc-250 rounded-full pl-10 pr-4 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#E53935] focus:ring-2 focus:ring-red-100 placeholder-slate-400"
                    />
                  </div>

                </div>
              </div>

              {/* BLOG GRID LISTINGS */}
              <div className="space-y-4 text-left">
                <div className="flex items-center justify-between mb-8">
                  <div>
                    <h4 className="text-display text-xl sm:text-2xl font-black text-slate-950 uppercase tracking-tight m-0">
                      {selectedCategory === 'All' ? 'Latest Publications' : `${selectedCategory} Articles`}
                    </h4>
                    <p className="text-[11px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">
                      Showing {filteredPosts.length} matches
                    </p>
                  </div>
                </div>

                {filteredPosts.length === 0 ? (
                  <div className="p-16 border border-dashed border-zinc-200 rounded-3xl text-center space-y-4">
                    <div className="h-12 w-12 rounded-xl bg-zinc-50 border border-zinc-150 flex items-center justify-center text-zinc-400 mx-auto">
                      <HelpCircle className="h-6 w-6" />
                    </div>
                    <div className="space-y-1">
                      <h5 className="font-sans text-sm font-black text-slate-950 uppercase m-0">No matching articles found</h5>
                      <p className="text-xs text-slate-500 font-semibold max-w-sm mx-auto">Try altering your keywords, choosing an alternative post category, or clearing filters.</p>
                    </div>
                    <button 
                      onClick={() => { setSearchQuery(''); setSelectedCategory('All'); }}
                      className="rounded-full bg-slate-950 hover:bg-slate-800 text-white font-sans text-[10px] font-black uppercase tracking-widest py-2.5 px-6"
                    >
                      Reset Filters
                    </button>
                  </div>
                ) : (
                  <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {filteredPosts.map((post) => (
                      <motion.div
                        key={post.id}
                        layoutId={`post-card-${post.id}`}
                        onClick={() => setSelectedPost(post)}
                        className="group flex flex-col justify-between bg-zinc-50 hover:bg-white border border-zinc-200 hover:border-[#E53935]/45 hover:shadow-xl rounded-3xl p-4 cursor-pointer transition-all duration-300 min-h-[460px]"
                      >
                        <div className="space-y-4">
                          {/* Image box */}
                          <div className="overflow-hidden rounded-2xl aspect-[1.5] w-full bg-zinc-100 relative">
                            <img 
                              src={post.image} 
                              alt={post.title + " - moving tips article thumbnail"} 
                              title={post.title + " - Next Removals Guide"}
                              loading="lazy"
                              width="400"
                              height="267"
                              referrerPolicy="no-referrer"
                              className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />
                            <div className="absolute top-3 left-3 bg-white border border-zinc-200 text-[#E53935] text-[8px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full">
                              {post.category}
                            </div>
                          </div>

                          {/* Post Meta */}
                          <div className="flex items-center gap-3 text-[10px] font-semibold text-slate-400">
                            <span className="flex items-center gap-1">
                              <Calendar className="h-3.5 w-3.5" />
                              {post.date}
                            </span>
                            <span>•</span>
                            <span className="flex items-center gap-1 text-[#E53935]">
                              <Clock className="h-3.5 w-3.5" />
                              {post.readTime}
                            </span>
                          </div>

                          {/* Post Title & Text */}
                          <div className="space-y-2">
                            <h4 className="font-sans text-base sm:text-lg font-black text-slate-950 uppercase tracking-tight m-0 leading-tight group-hover:text-[#E53935] transition-colors line-clamp-2">
                              {post.title}
                            </h4>
                            <p className="text-slate-500 text-xs font-semibold leading-relaxed line-clamp-3">
                              {post.summary}
                            </p>
                          </div>
                        </div>

                        {/* Author line at bottom */}
                        <div className="flex items-center justify-between pt-4 mt-6 border-t border-zinc-150">
                          <div className="flex items-center gap-2">
                            <img 
                              src={post.authorAvatar} 
                              alt={post.author + " - relocation expert"} 
                              title={post.author + " - content writer at next removals"}
                              loading="lazy"
                              width="32"
                              height="32"
                              className="h-8 w-8 rounded-full border border-zinc-200 object-cover"
                            />
                            <div>
                              <span className="text-[10px] font-black text-slate-900 uppercase block leading-tight">{post.author}</span>
                              <span className="text-[9px] text-slate-400 font-bold uppercase block leading-none">{post.authorRole}</span>
                            </div>
                          </div>

                          {/* Action circles */}
                          <div className="flex items-center gap-1.5">
                            <button
                              onClick={(e) => { handleToggleBookmark(post.id, e); }}
                              className={`p-2 rounded-xl border transition-all duration-200 ${
                                bookmarkedIds.includes(post.id)
                                  ? 'bg-red-50 border-[#E53935] text-[#E53935]'
                                  : 'bg-white border-zinc-200 text-slate-400 hover:text-slate-800'
                              }`}
                            >
                              <Bookmark className="h-3.5 w-3.5" />
                            </button>
                            <button
                              onClick={(e) => { handleToggleLike(post.id, e); }}
                              className={`p-2 rounded-xl border transition-all duration-200 ${
                                likedIds.includes(post.id)
                                  ? 'bg-red-50 border-[#E53935] text-[#E53935]'
                                  : 'bg-white border-zinc-200 text-slate-400 hover:text-slate-850'
                              }`}
                            >
                              <ThumbsUp className="h-3.5 w-3.5" />
                            </button>
                          </div>
                        </div>

                      </motion.div>
                    ))}
                  </div>
                )}
              </div>



            </motion.div>
          ) : (
            
            /* ARTICLE DETAIL VIEW (Highly detailed editorial view with reading progress bar) */
            <motion.div
              key="detail-view"
              initial={{ opacity: 0, y: 15 }}
              animate={{ opacity: 1, y: 0 }}
              exit={{ opacity: 0 }}
              className="max-w-4xl mx-auto text-left"
            >
              
              {/* Back Button */}
              <button
                onClick={() => setSelectedPost(null)}
                className="inline-flex items-center gap-2 text-xs font-black uppercase text-slate-500 hover:text-slate-900 tracking-widest mb-10 transition-colors group cursor-pointer"
              >
                <ArrowLeft className="h-4 w-4 transform group-hover:-translate-x-1 duration-200" />
                <span>Back to Logistics Journal</span>
              </button>

              <div className="space-y-10" id="blog-post-full-content">
                
                {/* Header Meta info */}
                <div className="space-y-6">
                  <div className="flex flex-wrap items-center gap-3">
                    <span className="bg-red-50 border border-red-150 text-[#E53935] text-[10px] font-black uppercase tracking-widest px-3.5 py-1.5 rounded-full">
                      {selectedPost.category}
                    </span>
                    <span className="text-slate-400 text-xs font-semibold flex items-center gap-1.5">
                      <Calendar className="h-4 w-4" />
                      {selectedPost.date}
                    </span>
                    <span className="text-zinc-300">•</span>
                    <span className="text-[#E53935] text-xs font-semibold flex items-center gap-1.5">
                      <Clock className="h-4 w-4" />
                      {selectedPost.readTime}
                    </span>
                  </div>

                  <h2 className="text-display text-3xl sm:text-4xl md:text-5xl font-black text-slate-950 uppercase tracking-tight leading-tight m-0">
                    {selectedPost.title}
                  </h2>

                  {/* Author Line */}
                  <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 py-6 border-y border-zinc-200">
                    <div className="flex items-center gap-3.5">
                      <img 
                        src={selectedPost.authorAvatar} 
                        alt={selectedPost.author + " - removals professional avatar"} 
                        title={selectedPost.author + " - author profile Next Removals"}
                        loading="lazy"
                        width="48"
                        height="48"
                        className="h-12 w-12 rounded-full border border-zinc-250 object-cover"
                      />
                      <div>
                        <span className="text-sm font-black text-slate-950 uppercase block">{selectedPost.author}</span>
                        <span className="text-xs text-slate-400 font-bold uppercase block mt-0.5">{selectedPost.authorRole}</span>
                      </div>
                    </div>

                    {/* Social interaction block */}
                    <div className="flex items-center gap-2.5">
                      <button
                        onClick={(e) => handleToggleLike(selectedPost.id, e)}
                        className={`inline-flex items-center gap-2 px-4 py-2.5 rounded-full border text-xs font-sans font-black uppercase tracking-wider transition-all duration-200 cursor-pointer ${
                          likedIds.includes(selectedPost.id)
                            ? 'bg-red-50 border-[#E53935] text-[#E53935] shadow-xs'
                            : 'bg-white border-zinc-250 text-slate-600 hover:text-slate-900'
                        }`}
                      >
                        <ThumbsUp className="h-4 w-4" />
                        <span>{likedIds.includes(selectedPost.id) ? 'Liked' : 'Like'}</span>
                      </button>

                      <button
                        onClick={(e) => handleToggleBookmark(selectedPost.id, e)}
                        className={`p-2.5 rounded-full border transition-all duration-200 cursor-pointer ${
                          bookmarkedIds.includes(selectedPost.id)
                            ? 'bg-red-50 border-[#E53935] text-[#E53935]'
                            : 'bg-white border-zinc-250 text-slate-400 hover:text-slate-900'
                        }`}
                      >
                        <Bookmark className="h-4 w-4" />
                      </button>

                      <button
                        onClick={() => {
                          navigator.clipboard.writeText(window.location.href);
                          alert('Article URL copied to your clipboard!');
                        }}
                        className="p-2.5 rounded-full border border-zinc-250 bg-white hover:bg-zinc-50 text-slate-400 hover:text-slate-900 transition-all cursor-pointer"
                        title="Copy Article URL"
                      >
                        <Share2 className="h-4 w-4" />
                      </button>
                    </div>
                  </div>
                </div>

                {/* Main Featured Image */}
                <div className="overflow-hidden rounded-[32px] border border-zinc-200 p-3 bg-white shadow-lg">
                  <img 
                    src={selectedPost.image} 
                    alt={selectedPost.title + " - high-definition blog imagery"} 
                    title={selectedPost.title + " - Next Removals Featured Image"}
                    loading="lazy"
                    width="1000"
                    height="562"
                    referrerPolicy="no-referrer"
                    className="w-full aspect-[16/9] object-cover rounded-[20px]"
                  />
                </div>

                {/* Sub-Checklist summary box */}
                <div className="p-6 bg-red-50/50 border border-red-100 rounded-3xl flex items-start gap-4">
                  <div className="h-8 w-8 rounded-full bg-red-100 text-[#E53935] flex items-center justify-center shrink-0">
                    <Sparkles className="h-4 w-4 stroke-[2]" />
                  </div>
                  <div className="space-y-1">
                    <span className="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest block">EXECUTIVE CHECKSUM</span>
                    <p className="text-xs text-slate-700 leading-relaxed font-semibold m-0">{selectedPost.summary}</p>
                  </div>
                </div>

                {/* Article Copy Block */}
                <article className="prose max-w-none text-slate-700 space-y-10">
                  {selectedPost.content.map((sec, idx) => (
                    <div key={idx} className="space-y-4">
                      
                      <h3 className="font-sans text-xl sm:text-2xl font-black text-slate-950 uppercase tracking-tight leading-tight m-0 pt-4">
                        {sec.sectionTitle}
                      </h3>

                      {sec.paragraphs.map((p, pIdx) => (
                        <p key={pIdx} className="text-sm sm:text-base text-slate-600 leading-relaxed font-medium">
                          {p}
                        </p>
                      ))}

                      {sec.bulletPoints && (
                        <ul className="space-y-3 pt-2 text-left pl-0">
                          {sec.bulletPoints.map((bp, bpIdx) => (
                            <li key={bpIdx} className="flex items-start gap-3 text-xs sm:text-sm text-slate-600 font-semibold lists-none">
                              <span className="h-5 w-5 rounded-full bg-emerald-50 text-emerald-500 border border-emerald-150 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                                <CheckCheck className="h-3 w-3 stroke-[3]" />
                              </span>
                              <span className="leading-relaxed">{bp}</span>
                            </li>
                          ))}
                        </ul>
                      )}

                    </div>
                  ))}
                </article>

                {/* MID-ARTICLE PROMPT CTA BLOCK */}
                <div className="p-8 sm:p-12 border border-zinc-200 bg-zinc-50 rounded-[32px] text-left space-y-6 relative overflow-hidden mt-16">
                  <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,rgba(229,57,53,0.03),transparent_55%)] pointer-events-none" />
                  
                  <div className="max-w-2xl relative z-10 space-y-4">
                    <span className="text-[9px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-100/50 border border-red-100 px-3.5 py-1.5 rounded-full inline-block select-none">
                      PLANNING YOUR NORTH WEST MOVE?
                    </span>
                    <h3 className="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase m-0 tracking-tight leading-tight">
                      Get a Fully Insured Fixed Removal Quotation
                    </h3>
                    <p className="text-slate-600 text-xs sm:text-sm leading-relaxed font-semibold">
                      Whether you require simple packing assistance, high-density student man and van drop-offs, or total house relocations, handle it comfortably with Greater Manchester's highest rated logistics movers.
                    </p>

                    <div className="flex flex-col sm:flex-row items-center gap-3.5 pt-2">
                      <button
                        onClick={onQuoteTrigger}
                        className="w-full sm:w-auto rounded-full bg-[#E53935] hover:bg-red-700 text-white font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 text-center transition-all shadow-md shadow-red-500/15 flex items-center justify-center gap-2 transform hover:scale-105 active:scale-95 duration-200 cursor-pointer"
                      >
                        <ClipboardCheck className="h-4.5 w-4.5" />
                        <span>Build Free Relocation Estimation</span>
                      </button>
                      <button
                        onClick={() => setSelectedPost(null)}
                        className="w-full sm:w-auto rounded-full border border-zinc-300 bg-white hover:bg-zinc-50 text-slate-700 font-sans text-xs font-black uppercase tracking-widest py-3.5 px-8 text-center transition-all cursor-pointer"
                      >
                        <span>Read More Articles</span>
                      </button>
                    </div>
                  </div>
                </div>

                {/* COMMENTS SECTION */}
                <div className="py-12 border-t border-zinc-200 space-y-8" id="blog-comments-container">
                  <div>
                    <h3 className="font-sans text-lg sm:text-xl font-black text-slate-950 uppercase tracking-tight leading-none m-0">
                      Community Insights ({commentsList.length})
                    </h3>
                    <p className="text-xs text-slate-400 font-bold uppercase tracking-wider mt-2.5">
                      Join the dialogue regarding North West relocate techniques
                    </p>
                  </div>

                  {/* Add comment Form */}
                  <form onSubmit={handleAddComment} className="bg-zinc-50 border border-zinc-200 rounded-3xl p-6 text-left space-y-4">
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                      <div>
                        <label className="text-[10px] font-sans font-black text-slate-400 uppercase tracking-widest block mb-2">Display Name</label>
                        <input
                          type="text"
                          required
                          value={commentName}
                          onChange={(e) => setCommentName(e.target.value)}
                          placeholder="e.g. Liam Gallagher"
                          className="w-full bg-white border border-zinc-250 rounded-xl px-3.5 py-3 text-xs font-semibold focus:outline-none focus:border-[#E53935]"
                        />
                      </div>
                    </div>
                    <div>
                      <label className="text-[10px] font-sans font-black text-slate-400 uppercase tracking-widest block mb-2">Comment Message</label>
                      <textarea
                        required
                        rows={3}
                        value={commentText}
                        onChange={(e) => setCommentText(e.target.value)}
                        placeholder="Share your experience, ask a relocations question or supply coordinates..."
                        className="w-full bg-white border border-zinc-250 rounded-xl px-3.5 py-3 text-xs font-semibold focus:outline-none focus:border-[#E53935]"
                      />
                    </div>
                    <button
                      type="submit"
                      className="rounded-full bg-slate-950 hover:bg-slate-800 text-white font-sans text-[10px] font-black uppercase tracking-widest py-3 px-6 text-center transition-all"
                    >
                      Post Comment
                    </button>
                  </form>

                  {/* Comments list display */}
                  <div className="space-y-4">
                    {commentsList.map((comm, cIndex) => (
                      <div key={cIndex} className="p-6 bg-white border border-zinc-200 rounded-3xl flex gap-4">
                        <div className="h-10 w-10 rounded-xl bg-zinc-150 text-slate-600 flex items-center justify-center shrink-0 font-sans font-black text-base select-none">
                          {comm.name.charAt(0)}
                        </div>
                        <div>
                          <div className="flex items-center gap-2">
                            <span className="text-xs font-black text-slate-900 uppercase">{comm.name}</span>
                            <span className="text-[10px] text-slate-400 font-semibold">{comm.date}</span>
                          </div>
                          <p className="text-slate-600 text-xs sm:text-xs font-medium leading-relaxed mt-2 m-0">
                            {comm.text}
                          </p>
                        </div>
                      </div>
                    ))}
                  </div>

                </div>

              </div>

            </motion.div>
          )}
        </AnimatePresence>

      </div>
    </div>
  );
}
