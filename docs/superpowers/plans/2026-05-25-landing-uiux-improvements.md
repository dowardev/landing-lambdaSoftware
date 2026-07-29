# Landing UI/UX Improvements — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Apply 11 approved UI/UX improvements to the LambdaSoftware landing page

**Architecture:** All changes are frontend-only. Two new composables (`useScrollY`, `useReveal`) using existing `@vueuse/core` dependency. Global CSS animations in `app.css`. Component-level class/template changes in each `.vue` file.

**Tech Stack:** Vue 3 (Composition API, `<script setup>`), Tailwind CSS 4 (CSS-based `@theme`), @vueuse/core, Catppuccin color palette

---

## File Structure

**New:**
- `resources/js/composables/useScrollY.ts` — reactive scroll Y tracking for navbar glassmorphism

**Modified:**
- `resources/css/app.css` — `@keyframes` for pulse glow, fadeInUp, `.reveal` classes
- `resources/js/components/landing/AppNavbar.vue` — glassmorphism + scroll spy
- `resources/js/layouts/AppLayout.vue` — global reveal observer
- `resources/js/components/landing/AppHero.vue` — glow opacity bump, staggered entrance
- `resources/js/components/landing/AppServicios.vue` — border-top accent, bg change
- `resources/js/components/landing/AppNosotros.vue` — Option C redesign
- `resources/js/components/landing/AppProceso.vue` — step numbers, gradient line, hover
- `resources/js/components/landing/AppPortafolio.vue` — card bg, border accent, tech tags
- `resources/js/components/landing/AppTestimonios.vue` — card bg, shadow, hover
- `resources/js/components/landing/AppContacto.vue` — full border inputs, focus ring
- `resources/js/components/landing/AppTecnologias.vue` — icon/label sizing
- `resources/js/components/landing/AppFooter.vue` — spacing, headings, logo

---

### Task 1: Create `useScrollY` composable

**Files:**
- Create: `resources/js/composables/useScrollY.ts`

- [ ] **Step 1: Write the composable**

```ts
import { ref, onMounted, onUnmounted } from 'vue'

const scrollY = ref(0)

export function useScrollY() {
  let ticking = false

  function update() {
    scrollY.value = window.scrollY
    ticking = false
  }

  function onScroll() {
    if (!ticking) {
      requestAnimationFrame(update)
      ticking = true
    }
  }

  onMounted(() => {
    scrollY.value = window.scrollY
    window.addEventListener('scroll', onScroll, { passive: true })
  })

  onUnmounted(() => {
    window.removeEventListener('scroll', onScroll)
  })

  return { scrollY }
}
```

---

### Task 2: Add global reveal observer in AppLayout

**Files:**
- Modify: `resources/js/layouts/AppLayout.vue`

- [ ] **Step 1: Read AppLayout to find insertion point**

- [ ] **Step 2: Add `onMounted` + IntersectionObserver in script**

```ts
import { onMounted } from 'vue'

onMounted(() => {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed')
          observer.unobserve(entry.target)
        }
      })
    },
    { threshold: 0.1 }
  )

  document.querySelectorAll('.reveal').forEach((el) => observer.observe(el))
})
```

---

### Task 3: Add global CSS animations

**Files:**
- Modify: `resources/css/app.css`

- [ ] **Step 1: Add keyframes at end of file**

```css
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes pulse-glow {
  0%, 100% {
    opacity: 0.18;
  }
  50% {
    opacity: 0.25;
  }
}

.reveal {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity 0.7s ease-out, transform 0.7s ease-out;
}

.reveal.revealed {
  opacity: 1;
  transform: translateY(0);
}
```

---

### Task 4: Update AppNavbar — glassmorphism + scroll spy

**Files:**
- Modify: `resources/js/components/landing/AppNavbar.vue`

- [ ] **Step 1: Add imports and scroll tracking**

In `<script setup>`, add imports:
```ts
import { computed } from 'vue'
import { useScrollY } from '@/composables/useScrollY'
```

Add after existing code:
```ts
const { scrollY } = useScrollY()

const isScrolled = computed(() => scrollY.value > 10)
```

- [ ] **Step 2: Add glassmorphism on scrolled state**

Change line 32 from:
```html
<nav class="fixed top-0 left-0 right-0 z-50 bg-ctp-base border-b border-ctp-surface0 overflow-x-clip max-w-[100vw]">
```
To:
```html
<nav
  class="fixed top-0 left-0 right-0 z-50 overflow-x-clip max-w-[100vw] transition-all duration-300"
  :class="isScrolled ? 'bg-ctp-base/80 backdrop-blur-lg border-b border-ctp-surface0/50' : 'bg-ctp-base border-b border-ctp-surface0'"
>
```

- [ ] **Step 3: Add scroll spy active state to nav links**

Change each nav link (line 48) from:
```html
<a :href="link.href" class="text-ctp-text text-sm hover:text-ctp-accent transition-colors cursor-pointer" @click.prevent="scrollTo(link.href)">
```
To:
```html
<a :href="link.href" class="text-sm transition-colors cursor-pointer" :class="activeSection === link.id ? 'text-ctp-accent font-semibold border-b-2 border-ctp-accent' : 'text-ctp-text hover:text-ctp-accent'" @click.prevent="scrollTo(link.href)">
```

Add reactive section tracking after `isScrolled`:
```ts
const sectionIds = ['hero', 'servicios', 'nosotros', 'proceso', 'portafolio', 'testimonios', 'stack', 'contacto']
const activeSection = ref('hero')

onMounted(() => {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          activeSection.value = entry.target.id
        }
      })
    },
    { rootMargin: '-50% 0px -50% 0px' }
  )
  sectionIds.forEach((id) => {
    const el = document.getElementById(id)
    if (el) observer.observe(el)
  })
})
```

Add `onMounted` to imports from `vue`:
```ts
import { ref, watch, onMounted } from 'vue'
```

---

### Task 5: Update AppHero — stronger glow + staggered entrance

**Files:**
- Modify: `resources/js/components/landing/AppHero.vue`

- [ ] **Step 1: Add fadeInUp classes to hero elements**

Add `reveal` class and animation with delays. Change line 13:
```html
<div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-ctp-surface0 bg-ctp-base/50 mb-4 sm:mb-8" style="animation:fadeInUp 0.6s both;">
```
Change line 18:
```html
<h1 class="font-[family-name:var(--font-heading)] text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold tracking-tight mb-4 sm:mb-6 text-ctp-text" style="animation:fadeInUp 0.6s both;animation-delay:0.15s;">
```
Change line 23:
```html
<p class="text-base sm:text-lg md:text-xl text-ctp-subtext1 max-w-2xl mx-auto mb-6 sm:mb-10" style="animation:fadeInUp 0.6s both;animation-delay:0.3s;">
```
Change line 27:
```html
<div class="flex flex-wrap justify-center gap-4" style="animation:fadeInUp 0.6s both;animation-delay:0.45s;">
```

- [ ] **Step 2: Increase glow opacity and add pulse animation**

In the `<style scoped>` block, change `.bg-glow`:
```css
.bg-glow {
  background: radial-gradient(ellipse 80% 60% at 50% 40%, var(--color-ctp-accent) 0%, transparent 70%);
  opacity: 0.18;
  animation: pulse-glow 4s ease-in-out infinite;
}
```

---

### Task 6: Update AppServicios — card border accent + background

**Files:**
- Modify: `resources/js/components/landing/AppServicios.vue`

- [ ] **Step 1: Add accent colors data**

In `<script setup>`, add a mapping:
```ts
const accentMap: Record<string, string> = {
  web: 'ctp-accent',
  mobile: 'ctp-mauve'
}
```

- [ ] **Step 2: Change card classes**

Replace line 27 classes. Old:
```
class="p-6 sm:p-10 rounded-xl border border-ctp-surface0 bg-ctp-surface0/30 hover:border-ctp-surface2 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 active:scale-[0.98] active:translate-y-0"
```
New:
```
class="p-6 sm:p-10 rounded-xl border border-ctp-surface0 bg-ctp-base hover:border-ctp-surface2 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 active:scale-[0.98] active:translate-y-0"
:style="{ borderTopColor: `var(--${accentMap[service.icon] || 'ctp-accent'})`, borderTopWidth: '3px' }"
```

- [ ] **Step 3: Color the icon containers to match**

Change line 30:
```
class="w-13 h-13 rounded-lg flex items-center justify-center mb-6"
:class="service.icon === 'mobile' ? 'bg-ctp-mauve/10' : 'bg-ctp-accent/10'"
```

---

### Task 7: Update AppNosotros — Option C redesign

**Files:**
- Modify: `resources/js/components/landing/AppNosotros.vue`

- [ ] **Step 1: Replace template with Option C**

Replace lines 22-55 entirely:
```html
<div
  class="flex flex-col md:flex-row gap-8 md:gap-12 items-start max-w-4xl mx-auto"
>
  <div
    class="w-12 h-12 md:w-14 md:h-14 rounded-2xl bg-ctp-accent/10 flex items-center justify-center shrink-0 mt-1"
  >
    <span class="text-ctp-accent font-bold text-xl md:text-2xl">λ</span>
  </div>

  <div class="text-ctp-subtext1 space-y-5">
    <div class="pl-4 border-l-3 border-l-ctp-accent">
      <p class="leading-loose italic text-ctp-text">
        {{ $t('nosotros.p1') }}
      </p>
    </div>
    <p class="leading-loose">
      {{ $t('nosotros.p2') }}
    </p>
    <p class="leading-loose">
      {{ $t('nosotros.p3') }}
    </p>
    <div class="flex flex-wrap gap-3 pt-2">
      <span class="text-xs text-ctp-subtext0 border border-ctp-surface0 px-3 py-1 rounded-full">
        Transformamos ideas en código
      </span>
    </div>
  </div>
</div>
```

---

### Task 8: Update AppProceso — step numbers + gradient connector + hover

**Files:**
- Modify: `resources/js/components/landing/AppProceso.vue`

- [ ] **Step 1: Add step numbers and update circle styling**

Change line 25 from:
```html
<div class="w-14 h-14 rounded-full border-2 border-ctp-accent bg-ctp-accent/10 flex items-center justify-center shrink-0 z-10 mb-5">
  <div class="w-6 h-6 text-ctp-accent">
```
To:
```html
<div class="w-14 h-14 rounded-full border-2 border-ctp-accent bg-ctp-base flex items-center justify-center shrink-0 z-10 mb-5 transition-transform duration-300 hover:scale-110 hover:border-ctp-accent">
  <span class="text-ctp-accent font-bold text-sm">{{ String(index + 1).padStart(2, '0') }}</span>
```

Remove all the SVG content inside (lines 27-39).

- [ ] **Step 2: Update connector line with gradient**

Change line 42 from:
```html
<div v-if="index < processSteps.length - 1" class="hidden lg:block absolute top-7 left-[calc(50%+1.75rem)] right-[calc(-50%-1.75rem)] h-0.5 bg-ctp-surface1" />
```
To:
```html
<div v-if="index < processSteps.length - 1" class="hidden lg:block absolute top-7 left-[calc(50%+1.75rem)] right-[calc(-50%-1.75rem)] h-1 bg-gradient-to-r from-ctp-accent to-ctp-mauve rounded-full" />
```

---

### Task 9: Update AppPortafolio — card contrast + tech tags

**Files:**
- Modify: `resources/js/components/landing/AppPortafolio.vue`

- [ ] **Step 1: Update card container**

Change line 23 from:
```
class="p-6 sm:p-8 rounded-xl border border-ctp-surface0 bg-ctp-crust hover:border-ctp-surface2 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 active:scale-[0.98] active:translate-y-0"
```
To:
```
class="p-6 sm:p-8 rounded-xl border border-ctp-surface0 border-t-2 border-t-ctp-accent/60 bg-ctp-base shadow-sm hover:border-ctp-surface2 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 active:scale-[0.98] active:translate-y-0"
```

- [ ] **Step 2: Update tech tags**

Change line 49:
```
class="px-2 py-1 text-xs rounded-full border border-ctp-surface1 text-ctp-subtext1"
```
To:
```
class="px-2 py-1 text-xs rounded-full bg-ctp-surface0/50 text-ctp-subtext0"
```

---

### Task 10: Update AppTestimonios — card elevation + hover

**Files:**
- Modify: `resources/js/components/landing/AppTestimonios.vue`

- [ ] **Step 1: Update card classes and section background**

Change section background on line 13 from `bg-ctp-mantle` to `bg-ctp-base`.

Change line 36 from:
```
class="p-6 sm:p-10 rounded-xl border border-ctp-surface0 bg-ctp-surface0/30"
```
To:
```
class="p-6 sm:p-10 rounded-xl border border-ctp-surface0 bg-ctp-base shadow-sm hover:-translate-y-1 hover:shadow-lg transition-all duration-300"
```

---

### Task 11: Update AppContacto — full border inputs

**Files:**
- Modify: `resources/js/components/landing/AppContacto.vue`

- [ ] **Step 1: Replace each input/text-area with full border style**

Change each `input`/`textarea` from (example for name):
```
class="peer w-full bg-transparent border-b border-ctp-surface2 text-ctp-text focus:border-ctp-accent outline-none pt-5 pb-2 transition-all"
```
To:
```
class="peer w-full bg-ctp-base/30 border border-ctp-surface1 rounded-lg text-ctp-text focus:border-ctp-accent focus:ring-2 focus:ring-ctp-accent/20 outline-none pt-6 pb-2 px-3 transition-all"
```

And adjust each label `top-5` → `top-3 left-3`, and `peer-focus:top-0` → `peer-focus:top-1 peer-focus:left-3`:
```
class="absolute left-3 top-3 text-ctp-subtext0 text-sm transition-all peer-focus:top-1 peer-focus:text-xs peer-focus:text-ctp-accent peer-[:not(:placeholder-shown)]:top-1 peer-[:not(:placeholder-shown)]:text-xs"
```

- [ ] **Step 2: Update submit button**

Change line 146:
```
class="w-full flex items-center justify-center px-6 py-3.5 rounded-lg bg-ctp-accent text-white hover:bg-ctp-accent-hover transition-all disabled:opacity-50"
```
To:
```
class="w-full flex items-center justify-center px-6 py-3.5 rounded-lg bg-ctp-accent text-white hover:bg-ctp-accent-hover hover:-translate-y-0.5 hover:shadow-lg shadow-ctp-accent/30 transition-all disabled:opacity-50"
```

---

### Task 12: Update AppTecnologias — larger icons and labels

**Files:**
- Modify: `resources/js/components/landing/AppTecnologias.vue`

- [ ] **Step 1: Enlarge icon and label**

Change line 29:
```
class="flex flex-col items-center gap-2 p-6 rounded-lg border border-ctp-surface0 bg-ctp-surface0/30 hover:border-ctp-accent hover:bg-ctp-accent/10 transition-all duration-300"
```
To:
```
class="flex flex-col items-center gap-3 p-6 rounded-lg border border-ctp-surface0 bg-ctp-surface0/30 hover:border-ctp-accent hover:bg-ctp-accent/10 transition-all duration-300"
```

Change line 33:
```
class="w-6 h-6 fill-ctp-accent"
```
To:
```
class="w-10 h-10 fill-ctp-accent"
```

Change line 37:
```
<span class="text-ctp-subtext1 text-xs text-center">{{ $t('tech.' + tech.id + '.name') }}</span>
```
To:
```
<span class="text-ctp-subtext1 text-sm text-center font-medium">{{ $t('tech.' + tech.id + '.name') }}</span>
```

---

### Task 13: Update AppFooter — spacing, headings, logo

**Files:**
- Modify: `resources/js/components/landing/AppFooter.vue`

- [ ] **Step 1: Adjust spacing and sizes**

Change line 28:
```html
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
```
To:
```html
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
```

Change line 29:
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
```
To:
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16">
```

Change line 34:
```
class="h-[120px] opacity-70 dark:invert dark:hue-rotate-180"
```
To:
```
class="h-16 opacity-70 dark:invert dark:hue-rotate-180"
```

Change line 42:
```html
<h3 class="text-ctp-text text-xs uppercase tracking-widest font-semibold mb-4">{{ $t('footer.navegacion') }}</h3>
```
To:
```html
<h3 class="text-ctp-text text-sm uppercase tracking-widest font-semibold mb-4">{{ $t('footer.navegacion') }}</h3>
```

Change line 56:
```html
<h3 class="text-ctp-text text-xs uppercase tracking-widest font-semibold mb-4">{{ $t('footer.servicios') }}</h3>
```
To:
```html
<h3 class="text-ctp-text text-sm uppercase tracking-widest font-semibold mb-4">{{ $t('footer.servicios') }}</h3>
```

Change line 70:
```html
<h3 class="text-ctp-text text-xs uppercase tracking-widest font-semibold mb-4">{{ $t('footer.siguenos') }}</h3>
```
To:
```html
<h3 class="text-ctp-text text-sm uppercase tracking-widest font-semibold mb-4">{{ $t('footer.siguenos') }}</h3>
```

---

### Task 14: Add `reveal` class to all section wrappers

**Files:** All component files with `<section>` elements

- [ ] **Step 1: Add `reveal` class to each section**

In each of these section elements, add `reveal` to the existing class list:

- `AppHero.vue` line 8: `class="... reveal"` (add `reveal`)
- `AppServicios.vue` line 6: add `reveal`
- `AppNosotros.vue` line 5: add `reveal`
- `AppProceso.vue` line 6: add `reveal`
- `AppPortafolio.vue` line 6: add `reveal`
- `AppTestimonios.vue` line 13: add `reveal`
- `AppTecnologias.vue` line 6: add `reveal`
- `AppContacto.vue` line 22: add `reveal`

Each `<section>` gets `reveal` appended to its existing class attribute:
```
class="... reveal"
```

---

### Task 15: Verify build

- [ ] **Step 1: Type check**

Run: `npm run types:check`
Expected: No errors

- [ ] **Step 2: Lint**

Run: `pnpm run lint:check`
Expected: No errors

- [ ] **Step 3: Build**

Run: `npm run build`
Expected: Build succeeds with no errors
