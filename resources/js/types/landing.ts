/*
 * Vortinext Labs — Landing website
 * Copyright (C) 2026 Vortinext Labs
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

export interface NavLink {
  id: string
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