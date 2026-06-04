export interface QuoteRequest {
  id: string;
  name: string;
  phone: string;
  email?: string;
  fromPostcode: string;
  toPostcode: string;
  homeSize: string;
  moveDate: string;
  packingService: boolean;
  notes?: string;
  estimatedPriceMin: number;
  estimatedPriceMax: number;
  status: 'pending' | 'reviewed';
  createdAt: string;
}

export interface ServiceItem {
  id: string;
  name: string;
  description: string;
  details: string[];
  priceStart: string;
  iconName: string;
  link: string;
}

export interface ReviewItem {
  id: string;
  name: string;
  role?: string;
  location: string;
  text: string;
  rating: number;
  date: string;
}

export interface FAQItem {
  id: string;
  question: string;
  answer: string;
}

export interface AreaItem {
  name: string;
  postcodes: string[];
  tag: string;
}
