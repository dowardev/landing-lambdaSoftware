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

// Reads the fixed navbar height from the --nav-height CSS variable (app.css),
// the single source of truth shared with scroll-mt utilities and section offsets.
// Evaluated lazily at call time (not module load) so it is SSR-safe: on the
// server there is no `document`, so we fall back to the known navbar height (h-14).
const NAVBAR_OFFSET = 56 // matches the fixed navbar height (h-14), also the SSR fallback

function getNavbarOffset(): number {
  if (typeof document === 'undefined') {
    return NAVBAR_OFFSET
  }

  const value = getComputedStyle(document.documentElement).getPropertyValue('--nav-height')
  const parsed = Number.parseInt(value, 10)

  return Number.isNaN(parsed) ? NAVBAR_OFFSET : parsed
}

export function useScrollTo() {
  const scrollTo = (params: { href: string; afterScroll?: () => void }) => {
    const { href, afterScroll } = params
    const id = href.replace('#', '')
    const el = document.getElementById(id)

    if (el) {
      const top = el.getBoundingClientRect().top + window.scrollY - getNavbarOffset()
      window.scrollTo({ top, behavior: 'smooth' })
    }

    afterScroll?.()
  }

  return { scrollTo }
}
