# Service Plans Section — Design Doc

## Overview

Add a "Planes de servicio" pricing section between existing sections on the landing page. Shows 2 plan cards in a responsive grid, with Plan 2 highlighted as recommended.

## Placement

Insert into `Home.vue` between `<AppTestimonios />` and `<AppTecnologias />`.

**Background:** `bg-ctp-mantle` (alternates with base to match the landing's alternating pattern).

## Section Header

Same pattern as all other sections:

```html
<div class="text-center mb-8 sm:mb-12 md:mb-16 reveal">
  <span class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-ctp-accent text-ctp-accent">
    {{ $t('sections.planes.badge') }}
  </span>
  <h2 class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6">
    {{ $t('sections.planes.title') }}
  </h2>
  <p class="text-ctp-subtext1 text-lg max-w-xl mt-4 mx-auto">
    {{ $t('sections.planes.subtitle') }}
  </p>
</div>
```

## Plan Cards Grid

Two cards in a responsive grid (`grid-cols-1 md:grid-cols-2`) with `max-w-4xl mx-auto`. Each card follows the existing card pattern: `rounded-xl border bg-ctp-base shadow-sm`.

### Plan 1 — "Continuidad Digital"
- **Border:** `border-ctp-surface0`
- **Price:** $2,500 – $3,500 MXN/mes
- **Tagline:** Mantenimiento de sistemas existentes
- **Features:**
  - 6 hrs/mes
  - Tiempo de respuesta: 24 hrs hábiles
  - Actualizaciones de seguridad (Laravel, Capacitor, Electron)
  - Optimización de queries MySQL y limpieza de logs
  - Soporte reactivo ante fallas (bugs, caídas, errores)
  - Hora adicional: $350 MXN/hr
- **Ideal para:** Empresas con sistemas funcionando que necesitan que todo siga estable
- **CTA:** Botón outline (borde accent) "Agendar llamada"

### Plan 2 — "Evolución de Producto"
- **Border:** `border-ctp-accent` (highlighted)
- **Badge:** "Más popular" pill positioned at top center, overlapping the card border
  - Styling: `bg-ctp-accent text-white text-xs font-semibold px-4 py-1 rounded-full`
- **Price:** $7,000 – $10,000 MXN/mes
- **Tagline:** Desarrollo activo de nuevas funcionalidades
- **Features:**
  - 20 hrs/mes
  - Tiempo de respuesta: 8 hrs hábiles
  - Todo lo del Plan 1
  - Desarrollo de nuevos módulos en Laravel + Vue/Ionic
  - Despliegue de nuevas versiones (Play Store, App Store, Windows/Mac/Linux)
  - Reunión quincenal de seguimiento por videollamada
  - Gestión de tareas priorizada
  - Hora adicional: $300 MXN/hr
- **Ideal para:** Negocios que necesitan evolucionar su software constantemente
- **CTA:** Botón filled accent background "Agendar llamada"
- **Card scale:** Slightly elevated via `shadow-lg` and `md:scale-105` on medium+ screens

## Features List

Each feature is a list item with a checkmark icon and text. Use the existing accent color for checkmarks.

## Footer Line

After the cards grid:

```html
<p class="text-center text-ctp-subtext0 text-sm mt-12 reveal">
  ¿Necesitas un sistema desde cero? Contáctanos para una cotización personalizada.
</p>
```

The "Contáctanos" links to the contact section via `href="#contacto"`.

## Translations

Add to all 3 locale files (`es.json`, `en.json`, `pt-BR.json`):

```json
{
  "sections": {
    "planes": {
      "badge": "...",
      "title": "...",
      "subtitle": "..."
    }
  },
  "planes": {
    "plan1": {
      "name": "...",
      "tagline": "...",
      "price_low": "...",
      "price_high": "...",
      "ideal_for": "...",
      "features": ["...", "..."],
      "cta": "..."
    },
    "plan2": {
      "name": "...",
      "tagline": "...",
      "price_low": "...",
      "price_high": "...",
      "ideal_for": "...",
      "features": ["...", "..."],
      "cta": "...",
      "badge": "..."
    },
    "includes": {
      "plan1_extra": "...",
      "additional_hour": "..."
    },
    "footer": "..."
  }
}
```

## Component

Create `resources/js/components/landing/AppPlanes.vue` following the existing component patterns:

1. Template: same structure as other sections (`<section id="planes">`, reveal class, same padding)
2. Script: `<script setup lang="ts">` with i18n
3. No scoped styles, pure Tailwind
4. CTA button scrolls to contact section or opens WhatsApp

## Responsive Behavior

- **Mobile (<768px):** Cards stack vertically, full width
- **Tablet/Desktop (>=768px):** Two columns, Plan 2 slightly scaled up
- All text sizes are responsive with `sm:`, `md:` variants

## No New Dependencies

Use only existing: Tailwind CSS 4, vue-i18n, clsx/tailwind-merge (optional), Catppuccin theme colors.
