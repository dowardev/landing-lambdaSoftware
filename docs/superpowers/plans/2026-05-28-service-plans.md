# Service Plans Section Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) for tracking.

**Goal:** Add a responsive pricing/plans section with 2 plan cards between AppTestimonios and AppTecnologias on the landing page.

**Architecture:** New component `AppPlanes.vue` follows existing landing section patterns (section header, grid, cards, reveal animation). Plan data is static (no backend needed) and fetched from i18n locale files.

**Tech Stack:** Vue 3 (Composition API), vue-i18n, Tailwind CSS 4, Catppuccin theme

**Files to modify:**
- Create: `resources/js/components/landing/AppPlanes.vue`
- Modify: `resources/js/pages/Home.vue` (add import + component)
- Modify: `resources/js/locales/es.json` (add translations)
- Modify: `resources/js/locales/en-US.json` (add translations)
- Modify: `resources/js/locales/pt-BR.json` (add translations)

---

### Task 1: Add translations to all locale files

**Files:**
- Modify: `resources/js/locales/es.json`
- Modify: `resources/js/locales/en-US.json`
- Modify: `resources/js/locales/pt-BR.json`

Add the following keys at the end of each file (before the closing `}`):

**es.json additions:**
```json
  "sections.planes.badge": "Planes",
  "sections.planes.title": "Planes de servicio",
  "sections.planes.subtitle": "Elige el plan que mejor se adapte a tus necesidades",
  "planes.plan1.name": "Continuidad Digital",
  "planes.plan1.tagline": "Mantenimiento de sistemas existentes",
  "planes.plan1.price": "$2,500 – $3,500",
  "planes.plan1.per": "MXN/mes",
  "planes.plan1.feature.0": "6 hrs/mes",
  "planes.plan1.feature.1": "Tiempo de respuesta: 24 hrs hábiles",
  "planes.plan1.feature.2": "Actualizaciones de seguridad (Laravel, Capacitor, Electron)",
  "planes.plan1.feature.3": "Optimización de queries MySQL y limpieza de logs",
  "planes.plan1.feature.4": "Soporte reactivo ante fallas (bugs, caídas, errores)",
  "planes.plan1.feature.5": "Hora adicional: $350 MXN/hr",
  "planes.plan1.ideal": "Empresas con sistemas funcionando que necesitan que todo siga estable",
  "planes.plan1.cta": "Agendar llamada",
  "planes.plan2.name": "Evolución de Producto",
  "planes.plan2.tagline": "Desarrollo activo de nuevas funcionalidades",
  "planes.plan2.price": "$7,000 – $10,000",
  "planes.plan2.per": "MXN/mes",
  "planes.plan2.badge": "Más popular",
  "planes.plan2.feature.0": "20 hrs/mes",
  "planes.plan2.feature.1": "Tiempo de respuesta: 8 hrs hábiles",
  "planes.plan2.feature.2": "Todo lo del Plan 1",
  "planes.plan2.feature.3": "Desarrollo de nuevos módulos en Laravel + Vue/Ionic",
  "planes.plan2.feature.4": "Despliegue de nuevas versiones (Play Store, App Store, Windows/Mac/Linux)",
  "planes.plan2.feature.5": "Reunión quincenal de seguimiento por videollamada",
  "planes.plan2.feature.6": "Gestión de tareas priorizada",
  "planes.plan2.feature.7": "Hora adicional: $300 MXN/hr",
  "planes.plan2.ideal": "Negocios que necesitan evolucionar su software constantemente",
  "planes.plan2.cta": "Agendar llamada",
  "planes.footer": "¿Necesitas un sistema desde cero? Contáctanos para una cotización personalizada."
```

**en-US.json additions:**
```json
  "sections.planes.badge": "Plans",
  "sections.planes.title": "Service Plans",
  "sections.planes.subtitle": "Choose the plan that best fits your needs",
  "planes.plan1.name": "Digital Continuity",
  "planes.plan1.tagline": "Maintenance of existing systems",
  "planes.plan1.price": "$2,500 – $3,500",
  "planes.plan1.per": "MXN/mo",
  "planes.plan1.feature.0": "6 hrs/month",
  "planes.plan1.feature.1": "Response time: 24 business hours",
  "planes.plan1.feature.2": "Security updates (Laravel, Capacitor, Electron)",
  "planes.plan1.feature.3": "MySQL query optimization and log cleanup",
  "planes.plan1.feature.4": "Reactive failure support (bugs, crashes, errors)",
  "planes.plan1.feature.5": "Additional hour: $350 MXN/hr",
  "planes.plan1.ideal": "Companies with running systems that need everything to stay stable",
  "planes.plan1.cta": "Schedule a call",
  "planes.plan2.name": "Product Evolution",
  "planes.plan2.tagline": "Active development of new features",
  "planes.plan2.price": "$7,000 – $10,000",
  "planes.plan2.per": "MXN/mo",
  "planes.plan2.badge": "Most popular",
  "planes.plan2.feature.0": "20 hrs/month",
  "planes.plan2.feature.1": "Response time: 8 business hours",
  "planes.plan2.feature.2": "Everything in Plan 1",
  "planes.plan2.feature.3": "New module development in Laravel + Vue/Ionic",
  "planes.plan2.feature.4": "New version deployment (Play Store, App Store, Windows/Mac/Linux)",
  "planes.plan2.feature.5": "Biweekly follow-up video call",
  "planes.plan2.feature.6": "Prioritized task management",
  "planes.plan2.feature.7": "Additional hour: $300 MXN/hr",
  "planes.plan2.ideal": "Businesses that need to constantly evolve their software",
  "planes.plan2.cta": "Schedule a call",
  "planes.footer": "Need a system from scratch? Contact us for a custom quote."
```

**pt-BR.json additions:**
```json
  "sections.planes.badge": "Planos",
  "sections.planes.title": "Planos de serviço",
  "sections.planes.subtitle": "Escolha o plano que melhor se adapta às suas necessidades",
  "planes.plan1.name": "Continuidade Digital",
  "planes.plan1.tagline": "Manutenção de sistemas existentes",
  "planes.plan1.price": "$2,500 – $3,500",
  "planes.plan1.per": "MXN/mês",
  "planes.plan1.feature.0": "6 hrs/mês",
  "planes.plan1.feature.1": "Tempo de resposta: 24 hrs úteis",
  "planes.plan1.feature.2": "Atualizações de segurança (Laravel, Capacitor, Electron)",
  "planes.plan1.feature.3": "Otimização de queries MySQL e limpeza de logs",
  "planes.plan1.feature.4": "Suporte reativo a falhas (bugs, quedas, erros)",
  "planes.plan1.feature.5": "Hora adicional: $350 MXN/hr",
  "planes.plan1.ideal": "Empresas com sistemas em funcionamento que precisam que tudo continue estável",
  "planes.plan1.cta": "Agendar chamada",
  "planes.plan2.name": "Evolução de Produto",
  "planes.plan2.tagline": "Desenvolvimento ativo de novas funcionalidades",
  "planes.plan2.price": "$7,000 – $10,000",
  "planes.plan2.per": "MXN/mês",
  "planes.plan2.badge": "Mais popular",
  "planes.plan2.feature.0": "20 hrs/mês",
  "planes.plan2.feature.1": "Tempo de resposta: 8 hrs úteis",
  "planes.plan2.feature.2": "Tudo do Plano 1",
  "planes.plan2.feature.3": "Desenvolvimento de novos módulos em Laravel + Vue/Ionic",
  "planes.plan2.feature.4": "Implantação de novas versões (Play Store, App Store, Windows/Mac/Linux)",
  "planes.plan2.feature.5": "Reunião quinzenal de acompanhamento por videochamada",
  "planes.plan2.feature.6": "Gerenciamento priorizado de tarefas",
  "planes.plan2.feature.7": "Hora adicional: $300 MXN/hr",
  "planes.plan2.ideal": "Negócios que precisam evoluir seu software constantemente",
  "planes.plan2.cta": "Agendar chamada",
  "planes.footer": "Precisa de um sistema do zero? Entre em contato para um orçamento personalizado."
```

- [ ] **Step 1: Edit es.json** — append the translation keys before the closing `}`
- [ ] **Step 2: Edit en-US.json** — append the translation keys
- [ ] **Step 3: Edit pt-BR.json** — append the translation keys

---

### Task 2: Create AppPlanes.vue component

**Files:**
- Create: `resources/js/components/landing/AppPlanes.vue`

```vue
<script setup lang="ts">
</script>

<template>
  <section id="planes" class="bg-ctp-mantle py-12 sm:py-16 md:py-20 lg:py-24 px-4 sm:px-8 reveal">
    <div class="text-center mb-8 sm:mb-12 md:mb-16">
      <span
        class="uppercase text-xs tracking-widest px-3 py-1 rounded-full border border-ctp-accent text-ctp-accent"
      >
        {{ $t('sections.planes.badge') }}
      </span>
      <h2
        class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl md:text-4xl lg:text-5xl tracking-tight mt-6"
      >
        {{ $t('sections.planes.title') }}
      </h2>
      <p class="text-ctp-subtext1 text-lg max-w-xl mt-4 mx-auto">
        {{ $t('sections.planes.subtitle') }}
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto items-stretch">
      <!-- Plan 1 -->
      <div
        class="p-6 sm:p-8 rounded-xl border border-ctp-surface0 bg-ctp-base shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg flex flex-col"
      >
        <span class="text-ctp-accent text-xs font-semibold uppercase tracking-wider">
          {{ $t('planes.plan1.name') }}
        </span>
        <h3
          class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl mt-3"
        >
          {{ $t('planes.plan1.name') }}
        </h3>

        <div class="mt-4">
          <span class="text-3xl sm:text-4xl font-bold">{{ $t('planes.plan1.price') }}</span>
          <span class="text-ctp-subtext0 text-sm ml-1">{{ $t('planes.plan1.per') }}</span>
        </div>

        <div class="mt-4 px-4 py-2 rounded-lg bg-ctp-mantle text-sm text-ctp-subtext0 font-medium">
          {{ $t('planes.plan1.tagline') }}
        </div>

        <ul class="mt-6 space-y-3 flex-1">
          <li
            v-for="i in 6"
            :key="i"
            class="flex items-start gap-2 text-sm text-ctp-subtext0"
          >
            <svg class="w-5 h-5 text-ctp-accent shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12" />
            </svg>
            {{ $t('planes.plan1.feature.' + (i - 1)) }}
          </li>
        </ul>

        <div class="mt-6 pt-4 border-t border-ctp-surface0">
          <p class="text-xs text-ctp-subtext0">
            <span class="font-semibold text-ctp-text">{{ $t('planes.plan1.ideal') }}</span>
          </p>
        </div>

        <a
          href="#contacto"
          class="mt-6 inline-flex items-center justify-center px-6 py-3 rounded-lg border border-ctp-accent text-ctp-accent font-medium text-sm hover:bg-ctp-accent hover:text-white transition-all duration-300 active:scale-[0.98]"
        >
          {{ $t('planes.plan1.cta') }}
          <svg class="w-4 h-4 ml-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
          </svg>
        </a>
      </div>

      <!-- Plan 2 (recomendado) -->
      <div
        class="p-6 sm:p-8 rounded-xl border-2 border-ctp-accent bg-ctp-base shadow-lg md:scale-105 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl flex flex-col relative"
      >
        <div
          class="absolute -top-3 left-1/2 -translate-x-1/2 bg-ctp-accent text-white text-xs font-semibold px-4 py-1 rounded-full whitespace-nowrap"
        >
          {{ $t('planes.plan2.badge') }}
        </div>

        <span class="text-ctp-accent text-xs font-semibold uppercase tracking-wider mt-2">
          {{ $t('planes.plan2.name') }}
        </span>
        <h3
          class="font-[family-name:var(--font-heading)] text-2xl sm:text-3xl mt-3"
        >
          {{ $t('planes.plan2.name') }}
        </h3>

        <div class="mt-4">
          <span class="text-3xl sm:text-4xl font-bold">{{ $t('planes.plan2.price') }}</span>
          <span class="text-ctp-subtext0 text-sm ml-1">{{ $t('planes.plan2.per') }}</span>
        </div>

        <div class="mt-4 px-4 py-2 rounded-lg bg-ctp-accent/10 text-sm text-ctp-accent font-medium">
          {{ $t('planes.plan2.tagline') }}
        </div>

        <ul class="mt-6 space-y-3 flex-1">
          <li
            v-for="i in 8"
            :key="i"
            class="flex items-start gap-2 text-sm text-ctp-subtext0"
          >
            <svg class="w-5 h-5 text-ctp-accent shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12" />
            </svg>
            {{ $t('planes.plan2.feature.' + (i - 1)) }}
          </li>
        </ul>

        <div class="mt-6 pt-4 border-t border-ctp-surface0">
          <p class="text-xs text-ctp-subtext0">
            <span class="font-semibold text-ctp-text">{{ $t('planes.plan2.ideal') }}</span>
          </p>
        </div>

        <a
          href="#contacto"
          class="mt-6 inline-flex items-center justify-center px-6 py-3 rounded-lg bg-ctp-accent text-white font-medium text-sm hover:bg-ctp-accent-hover transition-all duration-300 shadow-lg shadow-ctp-accent/30 active:scale-[0.98]"
        >
          {{ $t('planes.plan2.cta') }}
          <svg class="w-4 h-4 ml-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
          </svg>
        </a>
      </div>
    </div>

    <p class="text-center text-ctp-subtext0 text-sm mt-12 reveal">
      {{ $t('planes.footer') }}
    </p>
  </section>
</template>
```

- [ ] **Step 1: Create AppPlanes.vue** — write the component file

---

### Task 3: Register component in Home.vue

**Files:**
- Modify: `resources/js/pages/Home.vue`

Add import after line 10 (`import AppTestimonios`):
```ts
import AppPlanes from '@/components/landing/AppPlanes.vue'
```

Add component after `<AppTestimonios />` (between lines 26 and 27):
```html
    <AppPlanes />
```

- [ ] **Step 1: Add import and component to Home.vue**

---

### Task 4: Verify the build

- [ ] **Step 1: Run typecheck**

Run: `npm run types:check`
Expected: No type errors

- [ ] **Step 2: Run linter**

Run: `pnpm run lint:check`
Expected: No lint errors

- [ ] **Step 3: Run full test suite**

Run: `composer test`
Expected: All tests pass
