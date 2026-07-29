# Vortinext Labs Rebranding Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rebrand the entire landing page from Lambda Software to Vortinext Labs, including name, colors, logo, and all assets.

**Architecture:** Pure find-and-replace rebranding — no structural changes. Update ~18 files across backend, frontend, i18n, and public assets. All changes are self-contained in their respective layers.

**Tech Stack:** Laravel 13, Vue 3, Inertia.js, Tailwind CSS 4, Catppuccin Macchiato

---

### Task 1: Prepare Logo Assets

**Files:**
- Create: `resources/js/components/icons/IsoVortinext.vue` — reusable isotipo inline SVG component
- Create: `public/favicon-vortinext.svg` — simplified favicon SVG
- Modify: `public/apple-touch-icon.png` — generated from SVG
- Modify: `public/favicon.ico` — generated from SVG

**Logo reference** (from `/home/dowardev/Imágenes/vortex_labs/gemini-svg.svg`):
- Gradient: `#00f2fe` (cyan) → `#7f00ff` (violet)
- Core circle: `#00f2fe` at center
- V-shape with 3 parallel lines, outermost thickest

- [ ] **Step 1: Check icons directory exists**

Run: `ls resources/js/components/icons/`
Expected: directory exists

- [ ] **Step 2: Create IsoVortinext.vue component**

Write to `resources/js/components/icons/IsoVortinext.vue`:

```vue
<script setup lang="ts">
interface Props {
  size?: number
  class?: string
}
withDefaults(defineProps<Props>(), {
  size: 28,
  class: '',
})
</script>

<template>
  <svg
    :width="size"
    :height="size"
    viewBox="0 0 100 100"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    :class="class"
  >
    <defs>
      <linearGradient id="isoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" stop-color="#00f2fe" />
        <stop offset="100%" stop-color="#7f00ff" />
      </linearGradient>
    </defs>
    <g stroke="url(#isoGrad)" stroke-width="4" fill="none" stroke-linecap="round">
      <path d="M 22 10 L 50 66 L 78 10" stroke-width="6" opacity="0.9" />
      <path d="M 30 22 L 50 52 L 70 22" opacity="0.7" />
      <path d="M 38 34 L 50 44 L 62 34" opacity="0.5" />
    </g>
    <circle cx="50" cy="38" r="2.5" fill="#00f2fe" />
  </svg>
</template>
```

- [ ] **Step 3: Create favicon SVG**

Write to `public/favicon-vortinext.svg`:

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
  <defs>
    <linearGradient id="fg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#00f2fe"/>
      <stop offset="100%" stop-color="#7f00ff"/>
    </linearGradient>
  </defs>
  <rect width="100" height="100" rx="16" fill="#181926"/>
  <g stroke="url(#fg)" fill="none" stroke-linecap="round" stroke-width="4">
    <path d="M 22 18 L 50 66 L 78 18" stroke-width="6" opacity="0.9"/>
    <path d="M 30 28 L 50 54 L 70 28" opacity="0.7"/>
    <path d="M 38 38 L 50 46 L 62 38" opacity="0.5"/>
  </g>
  <circle cx="50" cy="36" r="2.5" fill="#00f2fe"/>
</svg>
```

- [ ] **Step 4: Generate apple-touch-icon.png**

Run: `rsvg-convert -w 180 -h 180 /home/dowardev/Documentos/programacion/landing-lambdaSoftware/public/favicon-vortinext.svg -o /home/dowardev/Documentos/programacion/landing-lambdaSoftware/public/apple-touch-icon.png`

Expected: file created, ~180x180 PNG

- [ ] **Step 5: Generate favicon.ico**

Run: `convert /home/dowardev/Documentos/programacion/landing-lambdaSoftware/public/favicon-vortinext.svg -resize 32x32 /home/dowardev/Documentos/programacion/landing-lambdaSoftware/public/favicon.ico`

Expected: file created

---

### Task 2: Update Color Palette in CSS

**Files:**
- Modify: `resources/css/app.css`

- [ ] **Step 1: Replace light mode accent colors**

In `resources/css/app.css`, change light mode (`:root`):

```
--ctp-accent: #e64553 → --ctp-accent: #0891b2
--ctp-accent-hover: #d20f39 → --ctp-accent-hover: #067a94
```

Edit:

```
oldString: "--ctp-accent: #e64553;"
newString: "--ctp-accent: #0891b2;"
```

```
oldString: "--ctp-accent-hover: #d20f39;"
newString: "--ctp-accent-hover: #067a94;"
```

- [ ] **Step 2: Replace dark mode accent colors**

In `resources/css/app.css`, change dark mode (`.dark`):

```
--ctp-accent: #ee99a0 → --ctp-accent: #00f2fe
--ctp-accent-hover: #ed8796 → --ctp-accent-hover: #00c8d4
```

Edit:

```
oldString: "--ctp-accent: #ee99a0;"
newString: "--ctp-accent: #00f2fe;"
```

```
oldString: "--ctp-accent-hover: #ed8796;"
newString: "--ctp-accent-hover: #00c8d4;"
```

---

### Task 3: Update Environment Configuration

**Files:**
- Modify: `.env`

- [ ] **Step 1: Update APP_NAME**

Find: `APP_NAME="Lambda Software"` → `APP_NAME="Vortinext Labs"`

- [ ] **Step 2: Update DB_DATABASE**

Find: `DB_DATABASE=landing_lambda` → `DB_DATABASE=landing_vortinext`

- [ ] **Step 3: Update MAIL_FROM_ADDRESS**

Find: `MAIL_FROM_ADDRESS="noreply@lambasoftware.com"` → `MAIL_FROM_ADDRESS="noreply@vortinextlabs.com"`

(Note: VITE_APP_NAME uses ${APP_NAME}, so it updates automatically)

---

### Task 4: Update Backend Email Files

**Files:**
- Modify: `app/Mail/ContactMessage.php`
- Modify: `resources/views/emails/contact.blade.php`

- [ ] **Step 1: Update email subject in ContactMessage.php**

Find: `subject: 'Nuevo mensaje de contacto - Lambda Software',`
Replace: `subject: 'Nuevo mensaje de contacto - Vortinext Labs',`

- [ ] **Step 2: Update email footer in contact.blade.php**

Find: `Enviado desde el formulario de contacto de Lambda Software`
Replace: `Enviado desde el formulario de contacto de Vortinext Labs`

---

### Task 5: Update Navbar Component

**Files:**
- Modify: `resources/js/components/landing/AppNavbar.vue`

- [ ] **Step 1: Import IsoVortinext**

After last import line, add:

```ts
import IsoVortinext from '@/components/icons/IsoVortinext.vue'
```

- [ ] **Step 2: Replace λ symbol with IsoVortinext and update brand text**

Find the navbar brand section. Replace:

```html
<Link :href="route('home')" class="flex items-center gap-2">
  <span class="text-ctp-accent font-bold text-xl">λ</span>
  <span class="font-[family-name:var(--font-heading)] font-semibold text-sm whitespace-nowrap">Lambda Software</span>
</Link>
```

With:

```html
<Link :href="route('home')" class="flex items-center gap-2">
  <IsoVortinext :size="28" class="text-ctp-accent shrink-0" />
  <span class="font-[family-name:var(--font-heading)] font-semibold text-sm whitespace-nowrap">Vortinext Labs</span>
</Link>
```

---

### Task 6: Update Hero Component

**Files:**
- Modify: `resources/js/components/landing/AppHero.vue`

- [ ] **Step 1: Import IsoVortinext**

Add after last import:

```ts
import IsoVortinext from '@/components/icons/IsoVortinext.vue'
```

- [ ] **Step 2: Replace λ in hero badge**

Find: `<span class="text-ctp-accent font-semibold">λ</span>`
Replace: `<IsoVortinext :size="18" class="text-ctp-accent shrink-0" />`

---

### Task 7: Update Footer Component

**Files:**
- Modify: `resources/js/components/landing/AppFooter.vue`

- [ ] **Step 1: Import IsoVortinext**

Add after last import:

```ts
import IsoVortinext from '@/components/icons/IsoVortinext.vue'
```

- [ ] **Step 2: Replace logo image with isotipo**

Find:

```html
<img src="/lambda_soft_v1.svg" alt="Lambda Software" class="h-8 w-auto" />
```

Replace:

```html
<IsoVortinext :size="32" class="text-ctp-accent shrink-0" />
```

---

### Task 8: Update i18n Translation Files

**Files:**
- Modify: `resources/js/locales/es.json`
- Modify: `resources/js/locales/en-US.json`
- Modify: `resources/js/locales/pt-BR.json`

Each file has 4 keys to update:

| Key | Current | New |
|-----|---------|-----|
| `hero.badge` | `"Lambda Software"` | `"Vortinext Labs"` |
| `footer.copyright` | `"Lambda Software"` | `"Vortinext Labs"` |
| `home.title` | `"... \| Lambda Software"` | `"... \| Vortinext Labs"` |
| `home.meta_description` | `"Lambda Software - ..."` | `"Vortinext Labs - ..."` |

- [ ] **Step 1: Update es.json**

Replace all 4 instances of `Lambda Software` → `Vortinext Labs` in `resources/js/locales/es.json`

- [ ] **Step 2: Update en-US.json**

Replace all 4 instances in `resources/js/locales/en-US.json`

- [ ] **Step 3: Update pt-BR.json**

Replace all 4 instances in `resources/js/locales/pt-BR.json`

---

### Task 9: Update Remaining Files

**Files:**
- Modify: `resources/js/app.ts`
- Modify: `AGENTS.md`

- [ ] **Step 1: Update progress bar color in app.ts**

Find: `color: '#4B5563'`
Replace: `color: '#00f2fe'`

- [ ] **Step 2: Update AGENTS.md header**

Find: `# AGENTS.md - Landing LambdaSoftware`
Replace: `# AGENTS.md - Landing Vortinext Labs`

---

### Task 10: Clean Up Old Assets

**Files:**
- Delete: `public/lambda_soft_v1.svg`
- Delete: `public/favicon.svg`
- Modify: `resources/views/app.blade.php` — update favicon SVG reference

- [ ] **Step 1: Delete old logo SVG**

Run: `rm public/lambda_soft_v1.svg`

- [ ] **Step 2: Delete old favicon SVG**

Run: `rm public/favicon.svg`

- [ ] **Step 3: Update favicon link in app.blade.php**

Find: `<link rel="icon" href="/favicon.svg" type="image/svg+xml">`
Replace: `<link rel="icon" href="/favicon-vortinext.svg" type="image/svg+xml">`

---

### Task 11: Verify

- [ ] **Step 1: Run typecheck**

Run: `npm run types:check`
Expected: No type errors

- [ ] **Step 2: Run lint**

Run: `pnpm run lint:check`
Expected: No lint errors

- [ ] **Step 3: Run build**

Run: `npm run build`
Expected: Build succeeds
