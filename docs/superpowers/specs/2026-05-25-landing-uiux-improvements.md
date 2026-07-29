# Landing LambdaSoftware — UI/UX Improvements

Date: 2026-05-25
Project: LambdaSoftware Landing Page (Laravel + Vue 3 + Tailwind CSS 4)

## Overview

Eleven UI/UX improvements to the existing landing page, focused on visual hierarchy,
contrast, interactivity, and polish. All changes are purely frontend — no backend,
no new dependencies required.

## Sections

### 1. Navbar — Glassmorphism on Scroll

- **File:** `resources/js/components/landing/AppNavbar.vue`
- **Change:** Add scroll detection to toggle between `bg-ctp-base` (at top) and `bg-ctp-base/80 backdrop-blur-lg border-b border-ctp-surface0/50` (scrolled).
- **Implementation:** New composable `useScrollY` tracking `window.scrollY > 10`. No extra dependencies (VueUse `useWindowScroll` is available).
- **Scroll Spy:** Add active section detection via `useIntersectionObserver` (VueUse) — the navbar link of the currently visible section gets `text-ctp-accent font-semibold` and a bottom border indicator.

### 2. Hero — Stronger Glow + Staggered Entrance Animation

- **File:** `resources/js/components/landing/AppHero.vue`
- **Glow:** Change opacity from `0.12` to `0.18`. Add `@keyframes pulse-glow` for a slow breathe (4s cycle).
- **Fade-in:** CSS `@keyframes fadeInUp` — translateY(20px) → translateY(0), opacity 0 → 1.
- **Staggering:** Badge (0s), h1 (150ms), subtitle (300ms), CTA buttons (450ms). Use `animation-delay` on each element.
- All animations respect `prefers-reduced-motion`.

### 3. Servicios — Card Border Accent + Background Differentiation

- **File:** `resources/js/components/landing/AppServicios.vue`
- **Change:** Cards get `border-t-3 border-t-ctp-accent` (Web card) and `border-t-3 border-t-ctp-mauve` (Mobile card) for visual differentiation.
- Background changes from `bg-ctp-surface0/30` to `bg-ctp-base` to create contrast against section background.

### 4. Nosotros — Minimal Redesign with Accent Sidebar

- **File:** `resources/js/components/landing/AppNosotros.vue`
- **Change:** Redesign to "Option C" — maintain single-column layout with:
  - Lambda icon on the left, text on the right
  - `border-l-3 border-l-ctp-accent` with `pl-4` on the text block
  - First paragraph as italic blockquote with subtle decoration
  - Removed the large standalone icon block in favor of a compact inline icon

### 5. Proceso — Step Numbers + Gradient Connector + Hover

- **File:** `resources/js/components/landing/AppProceso.vue`
- **Step circles:** Add numbers inside (01, 02, 03, 04) as `font-bold text-sm`.
- **Connector line:** Change from `bg-ctp-surface1 h-0.5` to `bg-gradient-to-r from-ctp-accent to-ctp-mauve h-1`.
- **Hover:** `hover:scale-110 hover:border-ctp-accent transition-transform` on step circles.
- Circle background: `bg-ctp-base` (solid) instead of translucent.

### 6. Portafolio — Card Contrast + Tech Tags

- **File:** `resources/js/components/landing/AppPortafolio.vue`
- **Card background:** Change from `bg-ctp-crust` to `bg-ctp-base` with `shadow-sm`.
- **Border accent:** Add `border-t-2 border-t-ctp-accent/60`.
- **Tech tags:** Change from `border border-ctp-surface1` to `bg-ctp-surface0/50 text-ctp-subtext0`.

### 7. Testimonios — Card Elevation + Hover

- **File:** `resources/js/components/landing/AppTestimonios.vue`
- **Card background:** Change from `bg-ctp-surface0/30` to `bg-ctp-base` with `shadow-sm`.
- **Hover:** Add `hover:-translate-y-1 hover:shadow-lg transition-all duration-300`.

### 8. Contacto Form — Full Border Inputs

- **File:** `resources/js/components/landing/AppContacto.vue`
- **Input styling:** Change from `border-b only` to `border rounded-lg` with `bg-ctp-base/50`.
- **Focus state:** Add `focus:ring-2 focus:ring-ctp-accent/20`.
- **Submit button:** Add `hover:-translate-y-0.5 hover:shadow-lg shadow-ctp-accent/30` matching hero CTA.
- Keep floating label pattern but adjust positioning for full border.

### 9. Tecnologías — Larger Icons and Labels

- **File:** `resources/js/components/landing/AppTecnologias.vue`
- **Icon size:** SVG from `w-6 h-6` to `w-10 h-10`.
- **Label:** From `text-xs` to `text-sm`.
- **Card padding:** Adjust to accommodate larger icons.

### 10. Footer — Spacing and Readability

- **File:** `resources/js/components/landing/AppFooter.vue`
- **Padding:** Section padding from `py-16` to `py-20`.
- **Headings:** From `text-xs` to `text-sm`.
- **Logo:** Reduce from `h-[120px]` to `h-16`.
- **Grid gap:** From `gap-12` to `gap-16`.

### 11. Global — Animations + Background Alternation

- **Scroll-triggered animations:** New composable `useReveal` using `useIntersectionObserver` (VueUse). Adds `opacity-0 translate-y-8 transition-all duration-700` on initial state, transitions to `opacity-100 translate-y-0` when intersecting.
- **Section background alternation:** Change Testimonios from `bg-ctp-mantle` to `bg-ctp-base` to properly alternate with Portafolio.

## Files Changed

| # | File | Type |
|---|---|---|
| 1 | `resources/js/components/landing/AppNavbar.vue` | Edit |
| 2 | `resources/js/components/landing/AppHero.vue` | Edit |
| 3 | `resources/js/components/landing/AppServicios.vue` | Edit |
| 4 | `resources/js/components/landing/AppNosotros.vue` | Edit |
| 5 | `resources/js/components/landing/AppProceso.vue` | Edit |
| 6 | `resources/js/components/landing/AppPortafolio.vue` | Edit |
| 7 | `resources/js/components/landing/AppTestimonios.vue` | Edit |
| 8 | `resources/js/components/landing/AppContacto.vue` | Edit |
| 9 | `resources/js/components/landing/AppTecnologias.vue` | Edit |
| 10 | `resources/js/components/landing/AppFooter.vue` | Edit |
| — | `resources/js/composables/useReveal.ts` | New |
| — | `resources/js/composables/useScrollY.ts` | New |

## Dependencies

All use existing dependencies (`@vueuse/core` provides `useIntersectionObserver` and `useWindowScroll`). No new packages needed.
