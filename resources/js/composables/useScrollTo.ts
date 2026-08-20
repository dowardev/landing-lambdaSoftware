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

const NAVBAR_OFFSET = 56 // matches the fixed navbar height (h-14)

export function useScrollTo() {
  const scrollTo = (params: { href: string; afterScroll?: () => void }) => {
    const { href, afterScroll } = params
    const id = href.replace('#', '')
    const el = document.getElementById(id)

    if (el) {
      const top = el.getBoundingClientRect().top + window.scrollY - NAVBAR_OFFSET
      window.scrollTo({ top, behavior: 'smooth' })
    }

    afterScroll?.()
  }

  return { scrollTo }
}
