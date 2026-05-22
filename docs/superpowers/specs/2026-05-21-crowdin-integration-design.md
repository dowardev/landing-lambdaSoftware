# Crowdin Integration Design

## Stack

- **vue-i18n** (v10+) for Vue 3 frontend translations
- **Crowdin CLI** (v4+) for translation sync
- **Format:** Flat JSON locale files (`es.json`, `en.json`, `pt-BR.json`)
- **Locale detection:** `navigator.language` with fallback to `es`, persisted in localStorage
- **Project:** Laravel + Inertia + Vue 3 (landing page, 10 components + layout + page)

## Architecture

### File structure
```
resources/js/
  locales/
    es.json         ← Crowdin source file
    en.json         ← Crowdin output (gitignored)
    pt-BR.json      ← Crowdin output (gitignored)
  i18n.ts           ← vue-i18n config + locale detection
```

### No backend involvement
All strings are frontend-only. Laravel/Inertia is not part of the i18n pipeline. The translation system is purely client-side.

## Locale files format

Flat keys with section prefixes, no nesting:

```json
{
  "hero.badge": "Lambda Software",
  "hero.title_line1": "Creamos el software que",
  "hero.title_line2": "tu negocio necesita",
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
  ...
}
```

Data arrays use `{section}.{id}.{field}` pattern:
```
services.1.title
services.1.description
services.1.bullet.0
services.1.bullet.1
...
portfolio.1.title
portfolio.1.client
portfolio.1.description
...
process.1.title
process.1.description
...
testimonials.1.quote
testimonials.1.client
...
tech.1.name
...
```

This keeps a flat structure (Crowdin-friendly) while preserving organization.

## Component refactoring

Each component (`AppHero.vue`, `AppNavbar.vue`, etc.) replaces hardcoded Spanish text with `$t('key')` calls.

### Pattern for data-driven components
Components that currently loop over `landing.ts` arrays will construct translation keys dynamically:

```vue
{{ $t('services.' + service.id + '.title') }}
{{ $t('services.' + service.id + '.description') }}
```

For bullet/array items, pass the index:
```vue
v-for="(bullet, index) in service.bullets"
  {{ $t('services.' + service.id + '.bullet.' + index) }}
```

### Components status

| Component | Strings | Translation method |
|---|---|---|
| AppHero.vue | 6 | Direct `$t()` |
| AppNavbar.vue | `navLinks.*` + 2 | Direct `$t()` |
| AppServicios.vue | Section header + services data | Direct + dynamic keys |
| AppNosotros.vue | 5 | Direct `$t()` |
| AppProceso.vue | Section header + process data | Direct + dynamic keys |
| AppPortafolio.vue | Section header + portfolio data | Direct + dynamic keys |
| AppTestimonios.vue | Section header + testimonial data + 2 buttons | Direct + dynamic keys |
| AppTecnologias.vue | Section header + tech names | Direct + dynamic keys |
| AppContacto.vue | ~15 | Direct `$t()` + `:placeholder` |
| AppFooter.vue | ~15 | Direct `$t()` |
| Home.vue | 2 (title, meta) | Direct `$t()` |

### Types (landing.ts)
The `label` field in `NavLink` becomes unused (now in locale files). The other textual fields (`title`, `description`, `bullets`, `quote`, `client`, `result`, `name`) remain in the types for structure but values come from translations at runtime.

## Locale detection

In `i18n.ts`:
1. Check `localStorage.getItem('locale')`
2. Fallback to `navigator.language` (take first 2 chars)
3. Fallback to `'es'`
4. Save selection to localStorage on change

The `<html lang="...">` attribute is updated via a watcher.

No locale switcher UI in v1 — locale is determined automatically. The Crowdin In-Context translation feature can be added later for live editing.

## Crowdin setup

### Project creation (manual, one-time)
1. Create project at crowdin.com
2. Source language: Spanish
3. Target languages: English, Portuguese (Brazilian)
4. Add `es.json` as source file

### crowdin.yml (versioned, with token placeholder)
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

The crowdin.yml file is added to `.opencode/` or kept in `.gitignore` for the token. The project_id can be exposed, token must NOT be committed.

### CLI setup
```bash
npm install -D @crowdin/cli
# or use crowdin CLI via npx
```

### Workflow
```bash
# After editing es.json:
crowdin upload sources

# After translations are done in Crowdin:
crowdin download
```

## Packages to install

- `vue-i18n` — core i18n for Vue 3
- `@crowdin/cli` (devDependency) — CLI sync tool

## Out of scope (v1)

- Locale switcher UI component (user selects language manually)
- Crowdin In-Context translation
- Lazy-loading locale files (only 3 small files, static import is fine)
- Backend translation via Laravel
- CI/CD automation for Crowdin sync

## Implementation order

1. Install `vue-i18n` package
2. Create `locales/` folder with initial `es.json` (extract all strings)
3. Create `i18n.ts` with vue-i18n setup + locale detection
4. Register vue-i18n plugin in `app.ts`
5. Refactor `AppHero.vue` → test → refactor next component → test
   Repeat for: AppNavbar, AppServicios, AppNosotros, AppProceso, AppPortafolio, AppTestimonios, AppTecnologias, AppContacto, AppFooter, Home
6. Remove unused `label` from landing.ts navLinks
7. Generate `en.json` and `pt-BR.json` (initial via Google Translate or manual)
8. Install `@crowdin/cli`, create `crowdin.yml`
9. Create Crowdin project, upload `es.json`
10. Verify end-to-end
