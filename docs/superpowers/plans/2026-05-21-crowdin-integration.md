# Crowdin + vue-i18n Integration Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add full i18n support (es/en/pt-BR) via vue-i18n with Crowdin sync capability.

**Architecture:** Flat JSON locale files imported statically, vue-i18n plugin registered in app.ts, locale detection from navigator.language with localStorage persistence. Components replace hardcoded strings with `$t()` calls.

**Tech Stack:** vue-i18n v10, Crowdin CLI v4, Vue 3, TypeScript

---

### Task 1: Install vue-i18n and create i18n infrastructure

**Files:**
- Modify: `package.json` — add vue-i18n dependency
- Create: `resources/js/locales/es.json` — all Spanish strings
- Create: `resources/js/i18n.ts` — vue-i18n setup + locale detection
- Modify: `resources/js/app.ts` — register i18n plugin
- Modify: `resources/views/app.blade.php` — dynamic lang attribute

- [ ] **Step 1: Install vue-i18n**

Run: `npm install vue-i18n`

Expected: Added to package.json dependencies

- [ ] **Step 2: Create resources/js/locales/es.json**

```json
{
  "hero.badge": "Lambda Software",
  "hero.title": "Creamos el software que",
  "hero.title_accent": "tu negocio necesita",
  "hero.subtitle": "Somos una agencia de desarrollo de software especializada en crear soluciones digitales que impulsan el crecimiento de tu negocio.",
  "hero.cta_primary": "Contáctanos",
  "hero.cta_secondary": "Ver portafolio",
  "nav.inicio": "Inicio",
  "nav.servicios": "Servicios",
  "nav.nosotros": "Nosotros",
  "nav.proceso": "Proceso",
  "nav.portafolio": "Portafolio",
  "nav.stack": "Stack",
  "nav.contacto": "Contacto",
  "nav.contactanos": "Contáctanos",
  "nav.cambiar_tema": "Cambiar tema",
  "sections.proceso.badge": "Proceso",
  "sections.proceso.title": "¿Cómo trabajamos?",
  "sections.proceso.subtitle": "Un metodología probada que garantiza resultados óptimos en cada proyecto.",
  "sections.servicios.badge": "Servicios",
  "sections.servicios.title": "Soluciones Digitales a la Medida",
  "sections.servicios.subtitle": "Transformamos tus ideas en productos digitales funcionales y de alto rendimiento.",
  "sections.nosotros.badge": "Nosotros",
  "sections.nosotros.title": "¿Quiénes Somos?",
  "sections.nosotros.subtitle": "Creamos soluciones digitales que impulsan el crecimiento de tu negocio.",
  "sections.portafolio.badge": "Portafolio",
  "sections.portafolio.title": "Proyectos que hablan por nosotros",
  "sections.portafolio.subtitle": "Cada proyecto refleja nuestro compromiso con la calidad y los resultados.",
  "sections.testimonios.badge": "Testimonios",
  "sections.testimonios.title": "Lo que dicen nuestros clientes",
  "sections.testimonios.subtitle": "Estos son algunos comentarios de clientes con los que hemos trabajado en diferentes proyectos.",
  "sections.stack.badge": "Stack",
  "sections.stack.title": "Tecnologías",
  "sections.stack.subtitle": "Herramientas y tecnologías que usamos para crear soluciones robustas.",
  "sections.contacto.badge": "Contacto",
  "sections.contacto.title": "Hablemos de tu Proyecto",
  "sections.contacto.subtitle": "Elige el canal que te sea más cómodo.",
  "services.1.title": "Desarrollo Web",
  "services.1.description": "Sitios web, landing pages, eCommerce y aplicaciones web a la medida con Vue o Angular. Responsive, optimizado para SEO y con alto rendimiento.",
  "services.1.bullet.0": "Sitios y landing pages",
  "services.1.bullet.1": "eCommerce y tiendas online",
  "services.1.bullet.2": "Apps web a la medida",
  "services.1.bullet.3": "Progressive Web Apps (PWA)",
  "services.1.bullet.4": "Integraciones y APIs",
  "services.2.title": "Apps Android & Desktop",
  "services.2.description": "Apps para Android con Ionic (Vue o Angular) y Capacitor, y apps de escritorio con Electron. Desde prototipos hasta publicación en Google Play.",
  "services.2.bullet.0": "Android con Ionic/Vue o Ionic/Angular",
  "services.2.bullet.1": "Apps de escritorio con Electron",
  "services.2.bullet.2": "Publicación en Google Play",
  "services.2.bullet.3": "Mantenimiento y soporte",
  "portfolio.1.title": "Moneyflap",
  "portfolio.1.client": "PengyiLabs",
  "portfolio.1.description": "MoneyFlap es una plataforma financiera global que ofrece cuentas de ahorro, transferencias sin comisiones, tarjetas virtuales y cashback de hasta el 35%, facilitando la gestión financiera.",
  "portfolio.1.result": "Plataforma financiera global en producción",
  "portfolio.2.title": "LifeLine",
  "portfolio.2.client": "DowarDev",
  "portfolio.2.description": "Plataforma que ofrece una variedad de herramientas para la organización personal.",
  "portfolio.2.result": "App de productividad personal",
  "portfolio.3.title": "Blog",
  "portfolio.3.client": "DowarDev",
  "portfolio.3.description": "Plataforma que permite compartir contenido en formato escrito con las herramientas necesarias para su gestión.",
  "portfolio.3.result": "Plataforma de blogging con CMS propio",
  "portfolio.4.title": "Ionic extra components",
  "portfolio.4.client": "DowarDev",
  "portfolio.4.description": "Conjunto de componentes mejorados para proyectos de Ionic Framework.",
  "portfolio.4.result": "Paquete NPM publicado",
  "portfolio.5.title": "Plants.id",
  "portfolio.5.client": "DowarDev",
  "portfolio.5.description": "Aplicación que emplea la API de Plants.id para identificar las plantas de una imagen.",
  "portfolio.5.result": "App de identificación botánica",
  "portfolio.ver_proyecto": "Ver proyecto →",
  "process.1.title": "Descubrimiento",
  "process.1.description": "Entendemos tu idea, requerimientos y objetivos de negocio.",
  "process.2.title": "Diseño",
  "process.2.description": "Definimos la arquitectura, UX y diseño visual.",
  "process.3.title": "Desarrollo",
  "process.3.description": "Construcción iterativa con entregas parciales y retroalimentación continua.",
  "process.4.title": "Lanzamiento",
  "process.4.description": "Deploy, pruebas exhaustivas y soporte continuo.",
  "testimonials.1.quote": "Excelente, es una persona muy dedicada en lo que hace. Muy atento y siempre tiene los trabajos a tiempo. Recomendadisimo.",
  "testimonials.1.client": "Sistema de inventario para Ciclopartes Avila - Upwork",
  "testimonials.2.quote": "Good Worker",
  "testimonials.2.client": "Modificación sistema y creación app web - Upwork",
  "testimonials.3.quote": "Excelente profesional y comunicación.",
  "testimonials.3.client": "Landing Page - Workana",
  "testimonials.6.quote": "Muy buena profesional y sabes lo que está haciendo.",
  "testimonials.6.client": "Pagina web Fcm - Workana",
  "testimonials.7.quote": "excelente en su trabajo, siempre atento y buena comunicación, cumple con todo lo establecido en el trabajo, 100 % recomendado",
  "testimonials.7.client": "pagina web ecommerce tradicional dry beef - Upwork",
  "testimonials.8.quote": "El desempeño es excelente, es muy atento a las necesidades del cliente, súper recomendado.",
  "testimonials.8.client": "login laravel telegram - Upwork",
  "testimonials.cliente_verificado": "Cliente verificado via",
  "testimonials.verificado": "Verificado",
  "testimonials.ver_todos": "Ver todos los testimonios",
  "testimonials.ver_menos": "Ver menos",
  "tech.1.name": "Vue",
  "tech.2.name": "TypeScript",
  "tech.3.name": "Ionic",
  "tech.4.name": "Capacitor",
  "tech.5.name": "Electron",
  "tech.6.name": "Laravel",
  "tech.7.name": "MySQL",
  "tech.8.name": "cPanel",
  "tech.9.name": "Angular",
  "tech.10.name": "PWA",
  "contacto.agendar_cita": "Agendar cita",
  "contacto.agendar_desc": "Reserva un espacio en nuestro calendario.",
  "contacto.agendar_btn": "Agendar",
  "contacto.whatsapp": "WhatsApp",
  "contacto.whatsapp_desc": "Escríbenos y cuéntanos tu proyecto.",
  "contacto.whatsapp_btn": "WhatsApp",
  "contacto.formulario": "Formulario",
  "contacto.formulario_desc": "Cuéntanos sobre tu proyecto y te responderemos en menos de 24 horas.",
  "contacto.nombre": "Nombre",
  "contacto.email": "Email",
  "contacto.mensaje": "Mensaje",
  "contacto.enviar": "Enviar mensaje",
  "contacto.exito": "Mensaje enviado correctamente. Nos pondremos en contacto pronto.",
  "nosotros.p1": "Somos una agencia de desarrollo web y móvil enfocada en crear software a la medida. Creemos que cada proyecto es único, por eso no usamos soluciones genéricas: construimos exactamente lo que tu negocio necesita.",
  "nosotros.p2": "Nuestro enfoque combina tecnología moderna con un proceso claro y transparente. Desde la primera reunión hasta el lanzamiento, trabajas con nosotros directamente — sin intermediarios ni capas de gestión.",
  "nosotros.p3": "Nos especializamos en Vue.js, Ionic, Electron y Laravel, tecnologías que nos permiten crear desde sitios web responsivos hasta aplicaciones móviles y de escritorio con una experiencia de usuario consistente.",
  "footer.descripcion": "Desarrollo web y móvil a la medida. Transformamos tus ideas en soluciones digitales.",
  "footer.navegacion": "Navegación",
  "footer.servicios": "Servicios",
  "footer.siguenos": "Síguenos",
  "footer.copyright": "Lambda Software",
  "footer_services.desarrollo_web": "Desarrollo Web",
  "footer_services.apps_moviles": "Aplicaciones Móviles",
  "footer_services.consultoria": "Consultoría",
  "home.title": "Desarrollo de Software Personalizado | Lambda Software",
  "home.meta_description": "Lambda Software - Desarrollo de software personalizado, aplicaciones web y móviles. Transformamos ideas en soluciones digitales innovadoras."
}
```

- [ ] **Step 3: Create resources/js/i18n.ts**

```typescript
import { createI18n } from 'vue-i18n'
import es from './locales/es.json'
import en from './locales/en.json'
import ptBR from './locales/pt-BR.json'

function getInitialLocale(): string {
  const stored = localStorage.getItem('locale')
  if (stored) return stored

  const navLang = navigator.language?.slice(0, 2)
  if (navLang === 'en') return 'en'
  if (navLang === 'pt') return 'pt-BR'
  return 'es'
}

export const supportedLocales = ['es', 'en', 'pt-BR'] as const
export type Locale = (typeof supportedLocales)[number]

export function setLocale(locale: Locale) {
  i18n.global.locale.value = locale
  localStorage.setItem('locale', locale)
  document.documentElement.lang = locale
}

const messages = {
  es,
  en,
  ['pt-BR']: ptBR,
}

const i18n = createI18n({
  legacy: false,
  locale: getInitialLocale(),
  fallbackLocale: 'es',
  messages,
})

export default i18n
```

Note: vue-i18n flattens keys with `_` separator for nested imports, so `ptBR` becomes the key for `pt-BR.json`.

- [ ] **Step 4: Register i18n in resources/js/app.ts**

Edit `app.ts`:
```typescript
import { createInertiaApp } from '@inertiajs/vue3';
import i18n from './i18n';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    progress: {
        color: '#4B5563',
    },
    setup({ app, el, plugin }) {
        app.use(plugin)
            .use(i18n)
            .mount(el)
    },
});
```

- [ ] **Step 5: Update resources/views/app.blade.php lang attribute**

Change `<html lang="es">` to `<html lang="{{ app()->getLocale() }}">` — keep Laravel default. The actual lang is set client-side by i18n.ts `setLocale()` on first load.

Wait — reconsider. The `lang` attribute will be set client-side by JavaScript, so the static `lang="es"` is fine as a fallback. No change needed in blade.php for now.

- [ ] **Step 6: Verify build**

Run: `npm run build`

Expected: No errors. Files compile successfully.

---

### Task 2: Refactor AppHero.vue and AppNavbar.vue

**Files:**
- Modify: `resources/js/components/landing/AppHero.vue`
- Modify: `resources/js/components/landing/AppNavbar.vue`

- [ ] **Step 1: Update AppHero.vue**

Replace hardcoded strings with `$t()`:

```vue
{{ $t('hero.badge') }}
```

```vue
<h1>...</h1>
Creamos el software que<br />
<span class="text-ctp-accent">tu negocio necesita</span>
```
→
```vue
<h1>...</h1>
{{ $t('hero.title') }}<br />
<span class="text-ctp-accent">{{ $t('hero.title_accent') }}</span>
```

```vue
<p>{{ $t('hero.subtitle') }}</p>
```

```vue
<a> {{ $t('hero.cta_primary') }} </a>
<a> {{ $t('hero.cta_secondary') }} </a>
```

- [ ] **Step 2: Update AppNavbar.vue**

Replace `{{ link.label }}` with `{{ $t('nav.' + link.id) }}` in both desktop (line 50) and mobile (line 109) menu sections.

Replace `Contáctanos` button text with `{{ $t('nav.contactanos') }}` (lines 72, 129).

Replace `Cambiar tema` span text with `{{ $t('nav.cambiar_tema') }}` (line 122).

- [ ] **Step 3: Verify build**

Run: `npm run build`

Expected: No errors.

---

### Task 3: Refactor AppServicios.vue and AppProceso.vue

**Files:**
- Modify: `resources/js/components/landing/AppServicios.vue`
- Modify: `resources/js/components/landing/AppProceso.vue`

- [ ] **Step 1: Update AppServicios.vue**

Replace section texts:
- Badge: `{{ $t('sections.servicios.badge') }}`
- Title: `{{ $t('sections.servicios.title') }}`
- Subtitle: `{{ $t('sections.servicios.subtitle') }}`

Replace dynamic data:
- `{{ service.title }}` → `{{ $t('services.' + service.id + '.title') }}`
- `{{ service.description }}` → `{{ $t('services.' + service.id + '.description') }}`
- `{{ bullet }}` → `{{ $t('services.' + service.id + '.bullet.' + index) }}`

- [ ] **Step 2: Update AppProceso.vue**

Replace section texts:
- Badge: `{{ $t('sections.proceso.badge') }}`
- Title: `{{ $t('sections.proceso.title') }}`
- Subtitle: `{{ $t('sections.proceso.subtitle') }}`

Replace dynamic data:
- `{{ step.title }}` → `{{ $t('process.' + step.id + '.title') }}`
- `{{ step.description }}` → `{{ $t('process.' + step.id + '.description') }}`

- [ ] **Step 3: Verify build**

Run: `npm run build`

Expected: No errors.

---

### Task 4: Refactor AppNosotros.vue and AppTecnologias.vue

**Files:**
- Modify: `resources/js/components/landing/AppNosotros.vue`
- Modify: `resources/js/components/landing/AppTecnologias.vue`

- [ ] **Step 1: Update AppNosotros.vue**

Replace:
- Badge: `{{ $t('sections.nosotros.badge') }}`
- Title: `{{ $t('sections.nosotros.title') }}`
- Subtitle: `{{ $t('sections.nosotros.subtitle') }}`
- p1: `{{ $t('nosotros.p1') }}`
- p2: `{{ $t('nosotros.p2') }}`
- p3: `{{ $t('nosotros.p3') }}`

- [ ] **Step 2: Update AppTecnologias.vue**

Replace:
- Badge: `{{ $t('sections.stack.badge') }}`
- Title: `{{ $t('sections.stack.title') }}`
- Subtitle: `{{ $t('sections.stack.subtitle') }}`
- `{{ tech.name }}` → `{{ $t('tech.' + tech.id + '.name') }}`

- [ ] **Step 3: Verify build**

Run: `npm run build`

Expected: No errors.

---

### Task 5: Refactor AppPortafolio.vue and AppTestimonios.vue

**Files:**
- Modify: `resources/js/components/landing/AppPortafolio.vue`
- Modify: `resources/js/components/landing/AppTestimonios.vue`

- [ ] **Step 1: Update AppPortafolio.vue**

Replace:
- Badge: `{{ $t('sections.portafolio.badge') }}`
- Title: `{{ $t('sections.portafolio.title') }}`
- Subtitle: `{{ $t('sections.portafolio.subtitle') }}`

Replace dynamic data:
- `{{ item.client }}` → `{{ $t('portfolio.' + item.id + '.client') }}`
- `{{ item.title }}` → `{{ $t('portfolio.' + item.id + '.title') }}`
- `{{ item.description }}` → `{{ $t('portfolio.' + item.id + '.description') }}`
- `{{ item.result }}` → `{{ $t('portfolio.' + item.id + '.result') }}`
- Ver proyecto → `{{ $t('portfolio.ver_proyecto') }}`

- [ ] **Step 2: Update AppTestimonios.vue**

Replace:
- Badge: `{{ $t('sections.testimonios.badge') }}`
- Title: `{{ $t('sections.testimonios.title') }}`
- Subtitle: `{{ $t('sections.testimonios.subtitle') }}`

Replace dynamic data:
- `{{ testimonial.quote }}` → `{{ $t('testimonials.' + testimonial.id + '.quote') }}`
- `{{ testimonial.client }}` → `{{ $t('testimonials.' + testimonial.id + '.client') }}`
- `Cliente verificado via {{ testimonial.source === 'upwork' ? 'Upwork' : 'Workana' }}` → use `$t('testimonials.cliente_verificado') + (testimonial.source === 'upwork' ? ' Upwork' : ' Workana')`
- `Verificado` → `{{ $t('testimonials.verificado') }}`
- `Ver todos los testimonios` → `{{ $t('testimonials.ver_todos') }}`
- `Ver menos` → `{{ $t('testimonials.ver_menos') }}`

- [ ] **Step 3: Verify build**

Run: `npm run build`

Expected: No errors.

---

### Task 6: Refactor AppContacto.vue

**Files:**
- Modify: `resources/js/components/landing/AppContacto.vue`

- [ ] **Step 1: Update AppContacto.vue**

Replace all hardcoded strings with `$t()`:

- Badge: `{{ $t('sections.contacto.badge') }}`
- Title: `{{ $t('sections.contacto.title') }}`
- Subtitle: `{{ $t('sections.contacto.subtitle') }}`
- Agendar cita card: title → `$t('contacto.agendar_cita')`, desc → `$t('contacto.agendar_desc')`, btn → `$t('contacto.agendar_btn')`
- WhatsApp card: title → `$t('contacto.whatsapp')`, desc → `$t('contacto.whatsapp_desc')`, btn → `$t('contacto.whatsapp_btn')`
- Formulario card: title → `$t('contacto.formulario')`, desc → `$t('contacto.formulario_desc')`
- Placeholders: name → `$t('contacto.nombre')`, email → `$t('contacto.email')`, message → `$t('contacto.mensaje')`
- Submit button: `{{ $t('contacto.enviar') }}`
- Success message: `{{ $t('contacto.exito') }}`
- Labels (sr-only): `Nombre` → `{{ $t('contacto.nombre') }}`, `Email` → `{{ $t('contacto.email') }}`, `Mensaje` → `{{ $t('contacto.mensaje') }}`

- [ ] **Step 2: Verify build**

Run: `npm run build`

Expected: No errors.

---

### Task 7: Refactor AppFooter.vue

**Files:**
- Modify: `resources/js/components/landing/AppFooter.vue`

- [ ] **Step 1: Update AppFooter.vue**

Replace:
- `footer.descripcion` for the description paragraph
- `footer.navegacion` for "Navegación" header
- `footer.servicios` for "Servicios" header
- `footer.siguenos` for "Síguenos" header

Replace nav links in `navegacionLinks`:
- Change `label` values to use `$t('navegacion.' + link.id)` — but since these are in a JS array, use the translated keys directly or construct them in the template.

Actually, the `navegacionLinks` and `serviciosLinks` arrays in AppFooter.vue are local arrays. The simplest approach: keep the arrays but use `$t()` for labels.

Replace `{{ link.label }}` with:
- For `navegacionLinks`: `{{ $t('nav.' + link.id) }}` (uses the same keys as navbar navLinks)
- For `serviciosLinks`: rename ids to match translation keys, then use `{{ $t('footer_services.' + link.id) }}`

Change `serviciosLinks` ids from hyphenated to underscored:
```typescript
const serviciosLinks = [
  { id: 'desarrollo_web', label: 'Desarrollo Web', href: '#servicios' },
  { id: 'apps_moviles', label: 'Aplicaciones Móviles', href: '#servicios' },
  { id: 'consultoria', label: 'Consultoría', href: '#contacto' },
]
```

Replace `© {{ currentYear }} Lambda Software` → use just brand name from `$t('footer.copyright')`.

- [ ] **Step 2: Verify build**

Run: `npm run build`

Expected: No errors.

---

### Task 8: Refactor Home.vue and clean up landing.ts

**Files:**
- Modify: `resources/js/pages/Home.vue`
- Modify: `resources/js/data/landing.ts`
- Modify: `resources/js/types/landing.ts`

- [ ] **Step 1: Update Home.vue**

Replace title and meta description with `$t()`:

```vue
<Head>
  <title>{{ $t('home.title') }}</title>
  <meta name="description" :content="$t('home.meta_description')" />
</Head>
```

- [ ] **Step 2: Remove label from NavLink type (optional)**

In `resources/js/types/landing.ts`, `NavLink` has a `label` field that is no longer used. Remove it:

```typescript
export interface NavLink {
  id: string
  href: string
}
```

And in `resources/js/data/landing.ts`, remove `label` from each `navLinks` entry:

```typescript
export const navLinks: NavLink[] = [
  { id: 'hero', href: '#hero' },
  { id: 'servicios', href: '#servicios' },
  { id: 'nosotros', href: '#nosotros' },
  { id: 'proceso', href: '#proceso' },
  { id: 'portafolio', href: '#portafolio' },
  { id: 'stack', href: '#stack' },
  { id: 'contacto', href: '#contacto' },
]
```

- [ ] **Step 3: Verify build**

Run: `npm run build`

Expected: No errors.

---

### Task 9: Generate en.json and pt-BR.json + verify end-to-end

**Files:**
- Create: `resources/js/locales/en.json`
- Create: `resources/js/locales/pt-BR.json`

- [ ] **Step 1: Create en.json**

Copy `es.json` and translate all values to English. Example:

```json
{
  "hero.badge": "Lambda Software",
  "hero.title": "We create the software",
  "hero.title_accent": "your business needs",
  "hero.subtitle": "We are a software development agency specialized in creating digital solutions that drive your business growth.",
  ...
}
```

> Note: The user will provide polished translations later via Crowdin. This is a working initial set.

- [ ] **Step 2: Create pt-BR.json**

Copy `es.json` and translate all values to Portuguese (Brazilian). Example:

```json
{
  "hero.badge": "Lambda Software",
  "hero.title": "Criamos o software que",
  "hero.title_accent": "seu negócio precisa",
  ...
}
```

- [ ] **Step 3: Verify full build**

Run: `npm run build`

Expected: No errors. All three locale files are bundled.

- [ ] **Step 4: Start dev server and visually verify**

Run: `npm run dev`

Expected: Open browser, landing page renders in Spanish with all strings showing correctly.

---

### Task 10: Crowdin CLI setup

**Files:**
- Create: `crowdin.yml`
- Modify: `package.json` — add crowdin script
- Create: `.crowdinignore` or add to `.gitignore`
- Create: `.env.example` crowdin variables

- [ ] **Step 1: Create crowdin.yml**

```yaml
project_id: '<project-id>'
api_token: '<api-token>'
base_path: '.'
preserve_hierarchy: false
files:
  - source: /resources/js/locales/es.json
    translation: /resources/js/locales/%locale%.json
    languages_mapping:
      locale:
        es: es
        en: en
        pt-BR: pt-BR
```

- [ ] **Step 2: Add crowdin.yml to .gitignore**

Add to `.gitignore`:
```
crowdin.yml
```

Since it contains the API token, it must not be committed. Keep the file locally.

- [ ] **Step 3: Add scripts to package.json**

```json
"crowdin:upload": "crowdin upload sources",
"crowdin:download": "crowdin download"
```

- [ ] **Step 4: Install @crowdin/cli**

Run: `npm install -D @crowdin/cli`

Expected: Added to devDependencies.

- [ ] **Step 5: Verify Crowdin CLI works**

Run: `npx crowdin --version`

Expected: Shows version number.
