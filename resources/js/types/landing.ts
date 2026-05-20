export interface NavLink {
  id: string
  label: string
  href: string
}

export interface Service {
  id: number
  title: string
  description: string
  icon: 'web' | 'mobile'
  bullets: string[]
}

export interface ProcessStep {
  id: number
  title: string
  description: string
  icon: string
}

export interface PortfolioItem {
  id: number
  title: string
  client: string
  description: string
  technologies: string[]
  result?: string
  link?: string
}

export interface Testimonial {
  id: number
  quote: string
  client: string
  source: 'upwork' | 'workana'
  url?: string
  rating: number
}

export interface Technology {
  id: number
  name: string
  svgPath: string
}

export interface ContactForm {
  name: string
  email: string
  message: string
}