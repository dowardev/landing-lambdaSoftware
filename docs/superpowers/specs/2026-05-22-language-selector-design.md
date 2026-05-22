# Language Selector Component

## Summary

Add a language selector dropdown to allow users to switch between ES, EN, and PT-BR locales on the landing page. The selector appears in the navbar (desktop and mobile) and the footer.

## Component

### `AppLocaleSelector.vue`

A simple `<select>` element with:

- Icon: 🌐 (globe emoji) as a label prefix
- Options: `ES`, `EN`, `PT-BR` — values match locale file names
- Current locale pre-selected (from `useI18n().locale`)
- `onChange` calls `setLocale(newLocale)` from `i18n.ts`

```vue
<script setup lang="ts">
import { useI18n } from 'vue-i18n'
import { setLocale, type Locale } from '@/i18n'

const { locale } = useI18n()

function handleChange(event: Event) {
  const target = event.target as HTMLSelectElement
  setLocale(target.value as Locale)
}
</script>

<template>
  <div class="flex items-center gap-1">
    <span class="text-base">🌐</span>
    <select
      :value="locale"
      @change="handleChange"
      class="bg-transparent text-ctp-text text-sm border border-ctp-surface1 rounded px-2 py-1 cursor-pointer focus:outline-none focus:border-ctp-accent"
      :aria-label="$t('nav.idioma')"
    >
      <option value="es">ES</option>
      <option value="en">EN</option>
      <option value="pt-BR">PT-BR</option>
    </select>
  </div>
</template>
```

### Desktop Navbar (AppNavbar.vue)

Insert between theme toggle button and "Contáctanos" link (line 56-76):

```
[botón tema] [🌐 ES ▼] [Contáctanos]
```

### Mobile Navbar (AppNavbar.vue)

Insert between theme toggle button and "Contáctanos" link in the mobile drawer (line 113-133):

```
[🌐 ES ▼]    [botón tema]    [Contáctanos]
```

### Footer (AppFooter.vue)

Insert selector after the copyright text on line 119-123:

```
© 2026 Lambda Software | 🌐 [ES ▼]
```

## New Translation Keys

| Key          | es           | en       | pt-BR       |
|-------------|-------------|---------|------------|
| `nav.idioma` | Cambiar idioma | Change language | Mudar idioma |

## Files Changed

| File | Action |
|------|--------|
| `resources/js/components/landing/AppLocaleSelector.vue` | **Create** |
| `resources/js/components/landing/AppNavbar.vue` | Edit — import + insert (2 locations) |
| `resources/js/components/landing/AppFooter.vue` | Edit — import + insert |
| `resources/js/locales/es.json` | Edit — add `nav.idioma` |
| `resources/js/locales/en.json` | Edit — add `nav.idioma` |
| `resources/js/locales/pt-BR.json` | Edit — add `nav.idioma` |

## Not In Scope

- Fancy animations or transitions
- Server-side locale negotiation (handled by i18n.ts)
- Remembering locale preference on server side
