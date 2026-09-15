# REGLA DURA — pregunta del usuario (máxima prioridad, leer primero)

Cuando el usuario haga una PREGUNTA:
1. Respondo SOLO la pregunta.
2. Paro.
3. Espero instrucción explícita.

PROHIBIDO actuar por cuenta propia ante una pregunta: no editar archivos, no
commitear, no crear tickets, no correr comandos con efectos. Esta regla está
POR ENCIMA de cualquier skill, flujo o impulso de "aprovechar" el turno.
Pregunta = responder y parar. Sin excepciones.

---
# AGENTS.md - Landing Vortinext Labs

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
- **vue-i18n** con lingo.dev (localización con IA, `i18n.json`)
- `resources/js/locales/` — Translation files
- Sync: `npx lingo.dev i18n` (desde la raíz del repo)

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

## Ticket / Issue Policy

NEVER create or edit Linear tickets (or any external issue/ticket) without the user explicitly asking for it. Creating a ticket is a mutation an agent must never do on its own initiative — even when a finding, follow-up, or proposal seems obvious. If you think a ticket is warranted, propose it in the conversation and ask the user first; only create it after an explicit request. This also covers branch names derived from tickets: do not branch off a ticket that was not requested.

This rule exists because tickets (unlike code) are project-planning artifacts the user owns: content, priority, and even whether an item deserves a ticket are the user's decisions, not the agent's. The same applies to changelog/package edits that imply a release decision — propose, don't act.


## Pi lifecycle command guard (gentle-ai)

> **Histórico (gentle-pi v2.2.0):** este guard era un problema de la extensión
> gentle-pi v2.2.0 y fue eliminado en la v2.3.0. Con la versión actual los comandos
> compuestos (con `&&`, `;`, `|`, backtick o `$(`) ya no se bloquean. Esta sección
> se conserva como referencia histórica únicamente.

`git commit` / `git push` / `glab mr ...` desde el bash tool se bloquean si el
comando tiene `&&`, `;`, `|`, backtick o `$(` (reporte: "Compound or wrapped
lifecycle command ... must fail closed"). NO tiene que ver con RDD; RDD off no
bloquea. El guard es stateless: cada comando se evalúa de forma aislada, no queda
"trabado" tras un bloqueo.

Fix: un solo comando directo, sin `&&` ni `cd`, preferiblemente
`git -C <ruta-absoluta> <subcommand> -m "mensaje de una sola linea"`.
IMPORTANTE: el mensaje del `-m` debe ser UNA sola linea (sin saltos de linea);
un cuerpo multilinea introduce un `\n` sin comillar que dispara el mismo bloqueo.
Si un comando "simple" sigue bloqueando, no es estado persistido: tiene algun
control-char sin comillar (`;`, `|`, `&`, backtick, `$(` o `\n`) en la linea.

## Formato HTML / Vue / Ionic (legibilidad para review)

- Dejá UNA línea en blanco entre cada par de elementos hermanos, en TODOS los niveles de anidación (no solo primer nivel).
- No agregues línea en blanco justo después de la apertura ni justo antes del cierre, solo ENTRE hermanos.

Ejemplo correcto:

```vue
<ion-item>
  <ion-label>Título</ion-label>

  <ion-button>Guardar</ion-button>
</ion-item>
```

Ejemplo incorrecto (sin saltos):

```vue
<ion-item>
  <ion-label>Título</ion-label>
  <ion-button>Guardar</ion-button>
</ion-item>
```

