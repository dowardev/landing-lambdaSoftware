# AGENTS.md - Landing LambdaSoftware

## Project Structure

Single Laravel project with integrated frontend:
- `app/` — Laravel application (Controllers, Models, Providers)
- `resources/js/` — Vue 3 frontend (Inertia.js)
- `resources/views/` — Blade templates (minimal)
- `routes/web.php` — All web routes

## Developer Commands

```bash
# Run development (concurrent: server + queue + logs + vite)
composer dev

# Run individually
npm run dev           # Vite dev server
php artisan serve --port=8001

# Build frontend
npm run build          # vite build

# Typecheck
npm run types:check    # vue-tsc --noEmit

# Lint
composer lint          # pint --parallel (PHP)
pnpm run lint          # oxlint + eslint (JS/TS)
pnpm run lint:check    # eslint . (check only)

# Format
composer lint:check    # pint --parallel --test (PHP check)
pnpm run format         # oxfmt resources/js/

# Tests
composer test          # lint:check + php artisan test
```

## Backend Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan serve --port=8001
```

## Architecture

### Backend (`app/`)
- **Laravel 13** con PHP 8.3
- **Inertia.js** para SSR con Vue 3
- `app/Http/Controllers/` — ContactController
- `app/Models/` — User model
- `routes/web.php` — Inertia routes (home, contact)
- **No API routes** — uses Inertia for all frontend rendering
- **Database:** SQLite (default), MySQL compatible

### Frontend (`resources/js/`)
- **Vue 3** con Composition API + TypeScript
- **Inertia.js** para SSR
- **Tailwind CSS 4** via @tailwindcss/vite plugin
- **@vueuse/core** para utilities (useDark, useToggle)
- **class-variance-authority + clsx + tailwind-merge** para estilos
- `pages/` — Inertia pages (Home)
- `components/` — Vue components (landing/*)
- `layouts/` — AppLayout.vue
- `composables/` — Composables (useTheme)
- `types/` — TypeScript types
- `routes/` — Route definitions
- `actions/` — Action helpers
- `lib/` — Utilities
- `data/` — Static data
- `i18n.ts` — vue-i18n setup

### i18n
- **vue-i18n** con Crowdin integration (`crowdin.yml`)
- `resources/js/locales/` — Translation files
- Upload: `pnpm run crowdin:upload`
- Download: `pnpm run crowdin:download`

## Code Conventions

### Frontend (TypeScript): Named Parameters Pattern

All functions must use a single `params` object instead of positional parameters. Destructure inside the function body.

```ts
// ✅ Correct
function holaMundo(params: { objeto1: string; objeto2: number }) {
  const { objeto1, objeto2 } = params
}

// ❌ Wrong
function holaMundo(objeto1: string, objeto2: number) { ... }
```

> This pattern requires TypeScript. In plain JS the inline type annotation is invalid syntax — use JSDoc `@param` instead if needed.

### Frontend (Vue Components): Composables Communication

Vue components may contain any **local** logic (props, emits, computed, watch, onMounted, reactive variables, internal functions, etc.) that is internal to the component. However, any logic that is **shared** with or reused by other parts of the application — such as composable logic, data fetching, or cross-component business logic — must go through **composables**. These are the bridge between Vue components and external application layers.

```ts
// ✅ Correct — local logic in component is fine
const isOpen = ref(false)
const label = computed(() => isOpen.value ? 'Open' : 'Closed')
onMounted(() => { isOpen.value = true })

// ✅ Correct — shared logic uses a composable
import { useTheme } from '@/composables/useTheme'
const { isDark, toggleTheme } = useTheme()

// ❌ Wrong — component accesses global state directly
const isDark = localStorage.getItem('vueuse-dark') === 'dark'
```

### Frontend (Vue Components): Template Structure

All Vue components must follow the structure and rules defined in `guides/TemplatePage.vue`. Key sections in order:

**Template:**
- Use `<AppLayout>` as the page wrapper with `<Head>` for SEO
- `<title>` and `<meta name="description">` for SEO
- Content in dedicated comment-delimited section

**Script (`<script setup lang="ts">`):**
1. Imports (vue, inertia, components, composables)
2. Composables
3. Components
4. Interface and types imports
5. Main (props, emits, etc.)
6. Vars and const
7. Watch
8. Computed
9. OnMounted
10. Functions (must use named parameters pattern)

## Commit Policy

NEVER create git commits unless the user explicitly requests it. This overrides any skill or workflow that suggests committing as a final step.