# Landing Migration Fixes Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Fix 11 migration differences between the pre-migration Vue SFC and the current Laravel+Inertia+Tailwind version, restoring original content where decided while keeping new improvements.

**Architecture:** Each task modifies a specific component file or data file. No architectural changes needed — only content, layout, and structural tweaks within existing Vue SFC components.

**Tech Stack:** Laravel, Inertia.js, Vue 3, Tailwind CSS v4, TypeScript

---

## File Structure

| File | Action | Responsibility |
|------|--------|---------------|
| `resources/js/types/landing.ts` | Modify | Add `url` field to `Testimonial` interface |
| `resources/js/data/landing.ts` | Modify | Add `url` to testimonial data, add `Stack` nav link |
| `resources/js/components/landing/AppProceso.vue` | Modify | Fix layout: vertical (icon above text) instead of horizontal |
| `resources/js/components/landing/AppContacto.vue` | Modify | Translate English texts to Spanish, revert agenda link |
| `resources/js/components/landing/AppNosotros.vue` | Modify | Revert content text to original specific wording |
| `resources/js/components/landing/AppPortafolio.vue` | Modify | Revert title to "Proyectos que hablan por nosotros" |
| `resources/js/components/landing/AppTestimonios.vue` | Modify | Revert title to "nuestros clientes", add subtitle, add client URL links |
| `resources/js/components/landing/AppTecnologias.vue` | Modify | Change section id from "tecnologias" to "stack" |
| `resources/js/components/landing/AppFooter.vue` | Modify | Revert to 4-column structure: Brand | Navegacion | Servicios | Siguenos |
| `resources/js/components/landing/AppNavbar.vue` | Modify | Increase logo size from h-8 to h-12 |

---

### Task 1: Add `url` field to Testimonial type

**Files:**
- Modify: `resources/js/types/landing.ts:32-38`

- [ ] **Step 1: Add `url` field to Testimonial interface**

Change the Testimonial interface from:

```ts
export interface Testimonial {
  id: number
  quote: string
  client: string
  source: 'upwork' | 'workana'
  rating: number
}
```

To:

```ts
export interface Testimonial {
  id: number
  quote: string
  client: string
  source: 'upwork' | 'workana'
  url?: string
  rating: number
}
```

- [ ] **Step 2: Commit**

```bash
git add resources/js/types/landing.ts
git commit -m "fix: add url field to Testimonial type"
```

---

### Task 2: Add `url` to testimonial data and add Stack nav link

**Files:**
- Modify: `resources/js/data/landing.ts:85-143` (testimonials)
- Modify: `resources/js/data/landing.ts:248-255` (navLinks)

- [ ] **Step 1: Add `url` field to each testimonial entry**

Replace the testimonials array with the original URLs:

```ts
export const testimonials: Testimonial[] = [
  {
    id: 1,
    quote:
      'Excelente, es una persona muy dedicada en lo que hace. Muy atento y siempre tiene los trabajos a tiempo. Recomendadisimo.',
    client: 'Sistema de inventario para Ciclopartes Avila - Upwork',
    source: 'upwork',
    url: 'https://www.upwork.com/freelancers/~0162303a78d7d448db',
    rating: 5.0,
  },
  {
    id: 2,
    quote: 'Good Worker',
    client: 'Modificación sistema y creación app web - Upwork',
    source: 'upwork',
    url: 'https://www.upwork.com/freelancers/~0162303a78d7d448db',
    rating: 5.0,
  },
  {
    id: 3,
    quote: 'Excelente profesional y comunicación.',
    client: 'Landing Page - Workana',
    source: 'workana',
    url: 'https://www.workana.com/freelancer/9d94c3955c99290d9311a2aef1da7f4c',
    rating: 5.0,
  },
  {
    id: 4,
    quote: 'App iOS & Android Venta de productos para mascotas',
    client: 'Workana',
    source: 'workana',
    url: 'https://www.workana.com/freelancer/9d94c3955c99290d9311a2aef1da7f4c',
    rating: 5.0,
  },
  {
    id: 5,
    quote: 'Agregar E-learning plugin y pasarela de pago local',
    client: 'Workana',
    source: 'workana',
    url: 'https://www.workana.com/freelancer/9d94c3955c99290d9311a2aef1da7f4c',
    rating: 5.0,
  },
  {
    id: 6,
    quote: 'Muy buena profesional y sabes lo que está haciendo.',
    client: 'Pagina web Fcm - Workana',
    source: 'workana',
    url: 'https://www.workana.com/freelancer/9d94c3955c99290d9311a2aef1da7f4c',
    rating: 5.0,
  },
  {
    id: 7,
    quote: 'excelente en su trabajo, siempre atento y buena comunicación, cumple con todo lo establecido en el trabajo, 100 % recomendado',
    client: 'pagina web ecommerce tradicional dry beef - Upwork',
    source: 'upwork',
    url: 'https://www.upwork.com/freelancers/~0162303a78d7d448db',
    rating: 5.0,
  },
  {
    id: 8,
    quote: 'El desempeño es excelente, es muy atento a las necesidades del cliente, súper recomendado.',
    client: 'login laravel telegram - Upwork',
    source: 'upwork',
    url: 'https://www.upwork.com/freelancers/~0162303a78d7d448db',
    rating: 5.0,
  },
]
```

- [ ] **Step 2: Add "Stack" nav link to navLinks**

Change the navLinks array from:

```ts
export const navLinks: NavLink[] = [
  { id: 'hero', label: 'Inicio', href: '#hero' },
  { id: 'servicios', label: 'Servicios', href: '#servicios' },
  { id: 'nosotros', label: 'Nosotros', href: '#nosotros' },
  { id: 'proceso', label: 'Proceso', href: '#proceso' },
  { id: 'portafolio', label: 'Portafolio', href: '#portafolio' },
  { id: 'contacto', label: 'Contacto', href: '#contacto' },
]
```

To:

```ts
export const navLinks: NavLink[] = [
  { id: 'hero', label: 'Inicio', href: '#hero' },
  { id: 'servicios', label: 'Servicios', href: '#servicios' },
  { id: 'nosotros', label: 'Nosotros', href: '#nosotros' },
  { id: 'proceso', label: 'Proceso', href: '#proceso' },
  { id: 'portafolio', label: 'Portafolio', href: '#portafolio' },
  { id: 'stack', label: 'Stack', href: '#stack' },
  { id: 'contacto', label: 'Contacto', href: '#contacto' },
]
```

- [ ] **Step 3: Commit**

```bash
git add resources/js/data/landing.ts
git commit -m "fix: add url to testimonials and Stack nav link"
```

---

### Task 3: Fix Proceso layout - vertical (icon above, text below)

**Files:**
- Modify: `resources/js/components/landing/AppProceso.vue:19-52`

The current layout uses `flex-col md:flex-row` on each step, placing icon and text side-by-side on desktop. The original used `flex-direction: column; align-items: center; text-align: center` on each step.

- [ ] **Step 1: Change the step layout from horizontal to vertical**

Replace the inner step div and its contents (lines 19-52).

Current outer wrapper:
```html
<div class="flex flex-col md:flex-row justify-center items-start gap-8 md:gap-4 max-w-5xl mx-auto">
```

Replace with:
```html
<div class="flex justify-center gap-8 max-w-5xl mx-auto">
```

Current each step div:
```html
<div
  v-for="(step, index) in processSteps"
  :key="step.id"
  class="flex flex-col md:flex-row items-center gap-6 md:gap-4 relative"
>
```

Replace with:
```html
<div
  v-for="(step, index) in processSteps"
  :key="step.id"
  class="flex flex-col items-center text-center relative flex-1 max-w-[200px]"
>
```

Current icon div (line 25):
```html
<div class="w-14 h-14 rounded-full border-2 border-ctp-accent bg-ctp-accent/10 flex items-center justify-center shrink-0 z-10">
```

Replace with (add `mb-5`):
```html
<div class="w-14 h-14 rounded-full border-2 border-ctp-accent bg-ctp-accent/10 flex items-center justify-center shrink-0 z-10 mb-5">
```

Current connector line (line 42):
```html
<div v-if="index < processSteps.length - 1" class="hidden md:block absolute top-7 left-14 right-0 h-0.5 bg-ctp-surface1 w-[calc(100%-3.5rem)] -left-[calc(50%+1.75rem)]" />
```

Replace with:
```html
<div v-if="index < processSteps.length - 1" class="hidden md:block absolute top-7 left-[calc(50%+1.75rem)] right-[calc(-50%-1.75rem)] h-0.5 bg-ctp-surface1" />
```

Current text wrapper (line 44):
```html
<div class="text-center md:text-left">
  <h3 class="font-[family-name:var(--font-heading)] font-semibold text-lg">
    {{ step.title }}
  </h3>
  <p class="text-ctp-subtext0 text-sm mt-1">
    {{ step.description }}
  </p>
</div>
```

Replace with (remove wrapper div, text always centered):
```html
<h3 class="font-[family-name:var(--font-heading)] font-semibold text-lg mb-2">
  {{ step.title }}
</h3>
<p class="text-ctp-subtext0 text-sm leading-relaxed">
  {{ step.description }}
</p>
```

- [ ] **Step 2: Verify visually in browser**

Run `npm run dev` and navigate to the Proceso section. Confirm:
- Icon circle appears above title text (vertical layout)
- Text is centered under the icon
- Connector line still connects icons horizontally on desktop
- On mobile, steps stack vertically

- [ ] **Step 3: Commit**

```bash
git add resources/js/components/landing/AppProceso.vue
git commit -m "fix: restore proceso vertical layout with icon above text"
```

---

### Task 4: Fix Contacto - translate English to Spanish and revert agenda link

**Files:**
- Modify: `resources/js/components/landing/AppContacto.vue`

- [ ] **Step 1: Translate all English texts to Spanish and fix agenda link**

Specific string replacements:

| Line | Current (English) | Replacement (Spanish) |
|------|-------------------|----------------------|
| 59 | `Schedule Meeting` | `Agendar cita` |
| 62 | `Book a time slot that works for you` | `Reserva un espacio en nuestro calendario.` |
| 65 | `href="https://calendly.com/lambda-software"` | `href="https://cloud.disroot.org/apps/calendar/appointment/t5bGmzAt9MX7"` |
| 69 | `Schedule` | `Agendar` |
| 94 | `Chat with us directly` | `Escríbenos y cuéntanos tu proyecto.` |
| 101 | `Message` | `WhatsApp` |
| 127 | `Contact Form` | `Formulario` |
| 130 | `Send us a message` | `Cuéntanos sobre tu proyecto y te responderemos en menos de 24 horas.` |
| 161 | `Send Message` | `Enviar mensaje` |

- [ ] **Step 2: Verify visually**

Run `npm run dev`, navigate to Contacto section. Confirm:
- All text is in Spanish
- "Agendar cita" link points to `cloud.disroot.org`
- Button text says "Agendar", "WhatsApp", "Enviar mensaje"

- [ ] **Step 3: Commit**

```bash
git add resources/js/components/landing/AppContacto.vue
git commit -m "fix: translate contacto to spanish and revert agenda link"
```

---

### Task 5: Revert Nosotros content text

**Files:**
- Modify: `resources/js/components/landing/AppNosotros.vue:42-57`

- [ ] **Step 1: Replace the three paragraph texts with the original wording**

Current (lines 42-57):
```html
<p class="leading-relaxed">
  En Lambda Software transformamos ideas en soluciones digitales
  innovadoras. Somos un equipo apasionado por la tecnología que trabaja
  contigo para construir aplicaciones web y móviles que potencian tu
  negocio.
</p>
<p class="leading-relaxed">
  Nos especializamos en desarrollo personalizado, adaptándonos a tus
  necesidades específicas. No usamos plantillas vacías; cada proyecto es
  único y diseñado para resolver problemas reales.
</p>
<p class="leading-relaxed">
  Nuestra metodología ágil garantiza transparencia, flexibilidad y
  resultados medibles. Desde la concepción hasta el lanzamiento,
  acompañamos cada paso del desarrollo.
</p>
```

Replace with:
```html
<p class="leading-relaxed">
  Somos una agencia de desarrollo web y móvil enfocada en crear software a la medida. Creemos que cada proyecto es único, por eso no usamos soluciones genéricas: construimos exactamente lo que tu negocio necesita.
</p>
<p class="leading-relaxed">
  Nuestro enfoque combina tecnología moderna con un proceso claro y transparente. Desde la primera reunión hasta el lanzamiento, trabajas con nosotros directamente — sin intermediarios ni capas de gestión.
</p>
<p class="leading-relaxed">
  Nos especializamos en Vue.js, Ionic, Electron y Laravel, tecnologías que nos permiten crear desde sitios web responsivos hasta aplicaciones móviles y de escritorio con una experiencia de usuario consistente.
</p>
```

- [ ] **Step 2: Commit**

```bash
git add resources/js/components/landing/AppNosotros.vue
git commit -m "fix: revert nosotros content to original specific wording"
```

---

### Task 6: Revert Portafolio title

**Files:**
- Modify: `resources/js/components/landing/AppPortafolio.vue:12-16`

- [ ] **Step 1: Change title and subtitle**

Replace line 12:
```html
Proyectos realizados
```
With:
```html
Proyectos que hablan por nosotros
```

Replace lines 14-16:
```html
<p class="text-ctp-subtext1 text-lg max-w-xl mt-4 mx-auto">
  Algunos de los proyectos en los que hemos trabajado con clientes de todo el mundo.
</p>
```
With:
```html
<p class="text-ctp-subtext1 text-lg max-w-xl mt-4 mx-auto">
  Cada proyecto refleja nuestro compromiso con la calidad y los resultados.
</p>
```

- [ ] **Step 2: Commit**

```bash
git add resources/js/components/landing/AppPortafolio.vue
git commit -m "fix: revert portafolio title to original"
```

---

### Task 7: Fix Testimonios - title, subtitle, and client URL links

**Files:**
- Modify: `resources/js/components/landing/AppTestimonios.vue:23-24` (title)
- Modify: `resources/js/components/landing/AppTestimonios.vue:25` (add subtitle)
- Modify: `resources/js/components/landing/AppTestimonios.vue:67-75` (client footer)

- [ ] **Step 1: Change title and add subtitle**

Replace line 23:
```html
Lo que dicen mis clientes
```
With:
```html
Lo que dicen nuestros clientes
```

After the `</h2>` closing tag on line 24, add a subtitle paragraph:
```html
<p class="text-ctp-subtext1 text-lg max-w-xl mt-4 mx-auto">
  Reseñas verificadas de clientes en Upwork.
</p>
```

- [ ] **Step 2: Update client footer to include URL link and dynamic source**

Replace lines 67-75:
```html
<div class="flex items-center gap-2 text-sm">
  <span class="text-ctp-subtext1">{{ testimonial.client }}</span>
  <span class="text-ctp-green text-xs flex items-center gap-1">
    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
    </svg>
    Verificado
  </span>
</div>
```

With:
```html
<div class="flex flex-col gap-1 text-sm">
  <a
    v-if="testimonial.url"
    :href="testimonial.url"
    class="text-ctp-subtext1 font-semibold hover:text-ctp-accent transition-colors"
    target="_blank"
    rel="noopener"
  >
    {{ testimonial.client }}
  </a>
  <span v-else class="text-ctp-subtext1 font-semibold">{{ testimonial.client }}</span>
  <span class="text-ctp-green text-xs flex items-center gap-1">
    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
    </svg>
    Cliente verificado via {{ testimonial.source === 'upwork' ? 'Upwork' : 'Workana' }}
  </span>
</div>
```

- [ ] **Step 3: Verify visually**

Run `npm run dev`, navigate to Testimonios. Confirm:
- Title says "nuestros clientes" (not "mis clientes")
- Subtitle "Reseñas verificadas de clientes en Upwork." appears
- Client names are clickable links pointing to Upwork/Workana profiles
- "Cliente verificado via Upwork/Workana" text appears dynamically based on source

- [ ] **Step 4: Commit**

```bash
git add resources/js/components/landing/AppTestimonios.vue
git commit -m "fix: revert testimonios title, add subtitle and client links"
```

---

### Task 8: Change Tecnologias section ID to "stack"

**Files:**
- Modify: `resources/js/components/landing/AppTecnologias.vue:6`

- [ ] **Step 1: Change section id**

Replace line 6:
```html
<section id="tecnologias" class="bg-ctp-base py-24 px-8">
```
With:
```html
<section id="stack" class="bg-ctp-base py-24 px-8">
```

- [ ] **Step 2: Commit**

```bash
git add resources/js/components/landing/AppTecnologias.vue
git commit -m "fix: change tecnologias section id to stack"
```

---

### Task 9: Revert Footer to 4-column structure (Brand | Navegacion | Servicios | Siguenos)

**Files:**
- Modify: `resources/js/components/landing/AppFooter.vue`

- [ ] **Step 1: Rewrite footer script and template**

Replace the entire `<script setup>` content:

Current:
```ts
import { navLinks } from '@/data/landing'

const currentYear = new Date().getFullYear()

const serviciosLinks = navLinks.filter(l => ['servicios'].includes(l.id))
const empresaLinks = navLinks.filter(l => ['nosotros', 'proceso', 'portafolio'].includes(l.id))
const legalesLinks = [
  { id: 'privacidad', label: 'Política de Privacidad', href: '#' },
  { id: 'terminos', label: 'Términos de Servicio', href: '#' },
]
```

Replace with:
```ts
import { navLinks } from '@/data/landing'

const currentYear = new Date().getFullYear()

const navegacionLinks = navLinks.filter(l => ['hero', 'servicios', 'portafolio', 'nosotros', 'proceso', 'stack', 'contacto'].includes(l.id))
```

Replace the entire `<template>` content. Key structural changes from current footer:
- 4 columns: Brand (logo only) | Navegacion (all nav links) | Servicios (3 manual links) | Siguenos (social icons in column, not bottom bar)
- Removed: "Empresa" column, "Legales" column, description text under brand, bottom-bar social row
- Section headings use `text-xs uppercase tracking-wider` matching original style
- Bottom bar simplified: just copyright, no social icons

Replace template with:
```html
<footer class="bg-ctp-crust border-t border-ctp-surface0">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 pb-8 border-b border-ctp-surface0">
      <div>
        <img
          src="/lambda_soft_v1.svg"
          alt="Lambda Software"
          class="h-[120px] opacity-70 dark:invert dark:hue-rotate-180"
        />
      </div>

      <div>
        <h3 class="text-ctp-text font-semibold mb-4 text-xs uppercase tracking-wider">Navegación</h3>
        <ul class="space-y-2">
          <li v-for="link in navegacionLinks" :key="link.id">
            <a
              :href="link.href"
              class="text-ctp-subtext1 text-sm hover:text-ctp-accent transition-colors"
            >
              {{ link.label }}
            </a>
          </li>
        </ul>
      </div>

      <div>
        <h3 class="text-ctp-text font-semibold mb-4 text-xs uppercase tracking-wider">Servicios</h3>
        <ul class="space-y-2">
          <li>
            <a href="#servicios" class="text-ctp-subtext1 text-sm hover:text-ctp-accent transition-colors">Desarrollo Web</a>
          </li>
          <li>
            <a href="#servicios" class="text-ctp-subtext1 text-sm hover:text-ctp-accent transition-colors">Aplicaciones Móviles</a>
          </li>
          <li>
            <a href="#contacto" class="text-ctp-subtext1 text-sm hover:text-ctp-accent transition-colors">Consultoría</a>
          </li>
        </ul>
      </div>

      <div>
        <h3 class="text-ctp-text font-semibold mb-4 text-xs uppercase tracking-wider">Síguenos</h3>
        <div class="flex gap-2">
          <a
            href="https://github.com"
            target="_blank"
            rel="noopener noreferrer"
            class="w-9 h-9 flex items-center justify-center border border-ctp-surface1 rounded-lg hover:border-ctp-accent hover:text-ctp-accent transition-colors"
            aria-label="GitHub"
          >
            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
            </svg>
          </a>
          <a
            href="https://twitter.com"
            target="_blank"
            rel="noopener noreferrer"
            class="w-9 h-9 flex items-center justify-center border border-ctp-surface1 rounded-lg hover:border-ctp-accent hover:text-ctp-accent transition-colors"
            aria-label="X (Twitter)"
          >
            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
            </svg>
          </a>
          <a
            href="https://linkedin.com"
            target="_blank"
            rel="noopener noreferrer"
            class="w-9 h-9 flex items-center justify-center border border-ctp-surface1 rounded-lg hover:border-ctp-accent hover:text-ctp-accent transition-colors"
            aria-label="LinkedIn"
          >
            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="pt-6">
      <p class="text-ctp-subtext0 text-xs">
        © {{ currentYear }} Lambda Software. Todos los derechos reservados.
      </p>
    </div>
  </div>
</footer>
```

- [ ] **Step 2: Commit**

```bash
git add resources/js/components/landing/AppFooter.vue
git commit -m "fix: revert footer to 4-column brand/navegacion/servicios/siguenos"
```

---

### Task 10: Increase Navbar logo size

**Files:**
- Modify: `resources/js/components/landing/AppNavbar.vue:26`

- [ ] **Step 1: Change logo height from h-8 to h-12**

Replace line 26:
```html
class="h-8 dark:invert dark:hue-rotate-180"
```
With:
```html
class="h-12 dark:invert dark:hue-rotate-180"
```

This changes the logo from 32px to 48px. The original was 50px, but h-12 (48px) is a standard Tailwind size that works well with the navbar height.

- [ ] **Step 2: Commit**

```bash
git add resources/js/components/landing/AppNavbar.vue
git commit -m "fix: increase navbar logo size from h-8 to h-12"
```

---

### Task 11: Final verification

- [ ] **Step 1: Build and verify no TypeScript errors**

```bash
npm run build
```

Expected: Build succeeds with no errors.

- [ ] **Step 2: Run dev server and do visual check of all sections**

```bash
npm run dev
```

Manually verify in browser:
1. **Navbar**: Logo is larger (~48px), "Hablemos" CTA matches hero, "Stack" appears in nav
2. **Proceso**: Icon above text, centered vertically
3. **Nosotros**: Text mentions Vue.js, Ionic, Electron, Laravel, "sin intermediarios"
4. **Portafolio**: Title says "Proyectos que hablan por nosotros"
5. **Testimonios**: Title says "nuestros clientes", subtitle visible, client names are clickable links, "Cliente verificado via Upwork/Workana" text
6. **Tecnologias**: Section has `id="stack"`, clicking "Stack" in nav scrolls there
7. **Contacto**: All Spanish text, "Agendar cita" with disroot link, "WhatsApp" button, "Formulario", "Enviar mensaje"
8. **Footer**: 4 columns (Brand | Navegacion | Servicios | Siguenos), social icons in Siguenos column

- [ ] **Step 3: Final commit if any fixes needed**

```bash
git add -A
git commit -m "fix: final landing migration adjustments"
```

---

## Self-Review Checklist

- [x] **Spec coverage:** Each of the 11 differences has a corresponding task
- [x] **Placeholder scan:** No TBDs, TODOs, or vague instructions - all changes have exact code
- [x] **Type consistency:** Testimonial `url` field added to type (Task 1) before used in data (Task 2) and component (Task 7)
- [x] **Nav link consistency:** Stack nav link added in Task 2, section id changed in Task 8, footer navigation filter updated in Task 9 - all reference `id: 'stack'` / `href: '#stack'`
