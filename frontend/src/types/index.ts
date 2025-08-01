export interface User {
  id: number
  employee_id: string
  first_name: string
  last_name: string
  email: string
  department?: string
  position?: string
  phone?: string
  bio?: string
  avatar?: string
  role: 'employee' | 'admin'
  is_active: boolean
  created_at: string
  updated_at: string
}

export interface Category {
  id: number
  name: string
  slug: string
  description?: string
  icon?: string
  color: string
  is_active: boolean
  sort_order: number
  created_at: string
  updated_at: string
}

export interface Campaign {
  id: number
  user_id: number
  category_id: number
  title: string
  slug: string
  description: string
  short_description?: string
  featured_image?: string
  goal_amount: number
  current_amount: number
  status: 'draft' | 'active' | 'paused' | 'completed'
  visibility: 'public' | 'private'
  start_date: string
  end_date: string
  beneficiary_info?: string
  tags?: string[]
  is_featured: boolean
  requires_approval: boolean
  is_approved: boolean
  approved_at?: string
  approved_by?: number
  created_at: string
  updated_at: string
  user?: User
  category?: Category
  donations?: Donation[]
  progress_percentage?: number
  remaining_amount?: number
  donors_count?: number
  donations_count?: number
  average_donation?: number
}

export interface Donation {
  id: number
  user_id: number
  campaign_id: number
  amount: number
  currency: string
  status: 'pending' | 'completed' | 'failed' | 'refunded'
  payment_method?: string
  transaction_id?: string
  payment_gateway: string
  payment_details?: any
  message?: string
  is_anonymous: boolean
  is_company_match: boolean
  company_match_amount: number
  processed_at?: string
  created_at: string
  updated_at: string
  user?: User
  campaign?: Campaign
  donor_name?: string
  total_amount?: number
  formatted_amount?: string
  formatted_total_amount?: string
}

export interface PaginationMeta {
  current_page: number
  from: number
  last_page: number
  per_page: number
  to: number
  total: number
}

export interface PaginatedResponse<T> {
  data: T[]
  links: {
    first: string
    last: string
    prev?: string
    next?: string
  }
  meta: PaginationMeta
}

export interface LoginCredentials {
  email: string
  password: string
}

export interface CampaignForm {
  title: string
  category_id: number
  description: string
  short_description?: string
  goal_amount: number
  start_date: string
  end_date: string
  beneficiary_info?: string
  tags?: string[]
  visibility: 'public' | 'private'
}

export interface DonationForm {
  campaign_id: number
  amount: number
  currency: string
  payment_method: string
  message?: string
  is_anonymous: boolean
}

export interface AdminDashboard {
  total_users: number
  total_campaigns: number
  total_donations: number
  total_amount_raised: number
  active_campaigns: number
  pending_campaigns: number
  recent_donations: Donation[]
  top_campaigns: Campaign[]
  monthly_donations: any[]
  category_stats: any[]
}

export interface DonationStatistics {
  total_donated: number
  total_donated_this_year: number
  total_donations: number
  donations_this_year: number
  favorite_cause?: string
} 