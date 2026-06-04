import { ServiceItem, ReviewItem, FAQItem } from './types';

export const servicesData: ServiceItem[] = [
  {
    id: 'house-removals',
    name: 'House Removals',
    description: 'Full house moves handled from start to finish.',
    details: [
      'Full packing and unpacking assistance available',
      'High-quality protective wraps for all electronics and appliances',
      'Dismantling and reassembling furniture (wardrobes, beds, etc.)',
      'Goods in transit insurance included automatically'
    ],
    priceStart: '£250',
    iconName: 'Home',
    link: '/house-removals-manchester'
  },
  {
    id: 'packing-services',
    name: 'Packing Services',
    description: 'Professional packing so nothing gets damaged in transit.',
    details: [
      'Premium double-walled removal boxes and heavy-duty tape',
      'Bubble-wrapping of delicate glassware and chinaware',
      'Labelling of every box by room for rapid unpacking',
      'Eco-friendly bubble wrap and protective packing paper'
    ],
    priceStart: '£99',
    iconName: 'Package',
    link: '/packing-services-manchester'
  },
  {
    id: 'commercial-moving',
    name: 'Commercial Moving',
    description: 'Office and business relocations with minimal downtime.',
    details: [
      'Flexible moving times including evenings and weekends',
      'IT equipment, servers, and sensitive file relocation with full audit trail',
      'Compliant heavy furniture lifting and safety rigging',
      'Efficient logistics planning to avoid business disruptions'
    ],
    priceStart: '£450',
    iconName: 'Briefcase',
    link: '/commercial-moving-manchester'
  },
  {
    id: 'furniture-moving',
    name: 'Furniture Moving',
    description: 'Single items or entire rooms, handled with care.',
    details: [
      'Furniture hoist or specialist lifting straps for bulky items',
      'Sack barrows and padded transit blankets on all vehicles',
      'Disassembly of complex flat-pack systems',
      'Protective floor runners to prevent scuffed floorboards'
    ],
    priceStart: '£65',
    iconName: 'Armchair',
    link: '/furniture-moving-manchester'
  },
  {
    id: 'same-day-removals',
    name: 'Same Day Removals',
    description: 'Urgent move? We offer same day removal services across Manchester.',
    details: [
      'Rapid response fleet stationed around Manchester outer-ring',
      'Quick digital estimate in under 15 minutes',
      'Highly flexible slots (best to call before midday)',
      'No supplementary peak-hour surcharge for emergencies'
    ],
    priceStart: '£180',
    iconName: 'Zap',
    link: '/same-day-removals-manchester'
  },
  {
    id: 'man-and-van',
    name: 'Man & Van',
    description: 'Cost-effective option for smaller moves and single-item collections.',
    details: [
      'Flexible hourly rates or clean single-item flat fees',
      'Driver assists with loading, strapping, and unloading',
      'Ideal for student relocations, Facebook Marketplace collections, or Ikea runs',
      'Equipped with heavy-duty ties and drop-hinge tailgates'
    ],
    priceStart: '£45/hr',
    iconName: 'Truck',
    link: '/man-and-van-manchester'
  }
];

export const reviewsData: ReviewItem[] = [
  {
    id: 'rev-1',
    name: 'Sarah T.',
    location: 'Stockport',
    rating: 5,
    text: "Next Removals made our house move so easy. They arrived on time, wrapped everything carefully, and were done faster than we expected. Would 100% recommend to anyone moving in Manchester.",
    date: '2026-05-18'
  },
  {
    id: 'rev-2',
    name: 'James M.',
    location: 'Salford',
    rating: 5,
    text: "Had to book a same day removal at short notice. The team were brilliant. Very professional, very quick. Great price too.",
    date: '2026-05-20'
  },
  {
    id: 'rev-3',
    name: 'David K.',
    location: 'Manchester city centre',
    rating: 5,
    text: "Used them for our office move in Manchester city centre. Everything arrived in perfect condition and there was zero disruption to our business. Will use again.",
    date: '2026-05-14'
  },
  {
    id: 'rev-4',
    name: 'Emma L.',
    location: 'Bury',
    rating: 5,
    text: "Absolute lifesavers for our move across Greater Manchester! They handled our bulky furniture effortlessly and structural setup was transparent. Fair pricing and brilliant communication.",
    date: '2026-05-22'
  }
];

export const fagsData: FAQItem[] = [
  {
    id: 'faq-1',
    question: 'How much do house removals cost in Manchester?',
    answer: "The cost depends on the size of your home, how far you're moving, and whether you need packing. A one-bedroom flat within Manchester typically starts from around £200 to £350. A three-bedroom house move can range from £500 to £900. We always give you a fixed quote upfront so there are no surprises on the day."
  },
  {
    id: 'faq-2',
    question: 'Do you provide a packing service?',
    answer: "Yes. Our team can pack your full home or just the rooms you'd rather not deal with yourself. We use proper removal boxes, bubble wrap, and packing paper to make sure everything arrives safely. Just let us know when you get in touch and we'll include it in your quote."
  },
  {
    id: 'faq-3',
    question: 'Can you move us same day?',
    answer: "In many cases, yes. We offer same day removals across Manchester when our schedule allows. The sooner you call, the better your chances of getting a slot. We'd recommend calling before midday for same day bookings."
  },
  {
    id: 'faq-4',
    question: 'Are you fully insured?',
    answer: "Yes. Next Removals is fully insured, so your belongings are covered throughout the move. We carry goods in transit insurance and public liability cover on every job."
  },
  {
    id: 'faq-5',
    question: 'Do you cover areas outside Manchester?',
    answer: "We cover all of Greater Manchester including Salford, Stockport, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, and Trafford. We also carry out moves to and from Preston, Liverpool, and other parts of the North West."
  },
  {
    id: 'faq-6',
    question: 'What happens if something gets damaged?',
    answer: "It rarely happens because we take great care with every move. But if it does, our insurance covers it. We'll sort it out without fuss."
  }
];

export const regionalAreas = [
  { name: 'Manchester', key: 'M', active: true, postcodes: ['M1', 'M2', 'M3', 'M4', 'M8', 'M9', 'M11', 'M12', 'M13', 'M14', 'M15', 'M16', 'M18', 'M19', 'M20', 'M21', 'M22', 'M23', 'M25', 'M40', 'M50'] },
  { name: 'Salford', key: 'M5', active: true, postcodes: ['M3', 'M5', 'M6', 'M7', 'M27', 'M28', 'M30', 'M50'] },
  { name: 'Stockport', key: 'SK', active: true, postcodes: ['SK1', 'SK2', 'SK3', 'SK4', 'SK5', 'SK6', 'SK7', 'SK8', 'SK12'] },
  { name: 'Trafford', key: 'WA', active: true, postcodes: ['M16', 'M32', 'M33', 'WA14', 'WA15'] },
  { name: 'Oldham', key: 'OL', active: true, postcodes: ['OL1', 'OL2', 'OL3', 'OL4', 'OL8', 'OL9'] },
  { name: 'Bolton', key: 'BL', active: true, postcodes: ['BL1', 'BL2', 'BL3', 'BL4', 'BL5', 'BL6', 'BL7'] },
  { name: 'Rochdale', key: 'OL10', active: true, postcodes: ['OL11', 'OL12', 'OL15', 'OL16'] },
  { name: 'Bury', key: 'BL9', active: true, postcodes: ['BL0', 'BL8', 'BL9', 'M25', 'M26', 'M45'] },
  { name: 'Wigan', key: 'WN', active: true, postcodes: ['WN1', 'WN2', 'WN3', 'WN4', 'WN5', 'WN6', 'WN7', 'WN8'] },
  { name: 'Tameside', key: 'OL5', active: true, postcodes: ['OL5', 'OL6', 'OL7', 'SK14', 'SK15', 'SK16', 'M34', 'M43'] },
  { name: 'Altrincham', key: 'WA14', active: true, postcodes: ['WA14', 'WA15'] },
  { name: 'Preston', key: 'PR', active: false, postcodes: ['PR1', 'PR2', 'PR3', 'PR4', 'PR5'] },
  { name: 'Liverpool', key: 'L', active: false, postcodes: ['L1', 'L2', 'L3', 'L4', 'L5', 'L8'] }
];
