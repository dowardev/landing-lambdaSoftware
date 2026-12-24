# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

## [0.18.0] - 2026-12-24

### Added

- Matrix contact option: banner above the other channels with the official Matrix logo and a "Más rápido / Fastest / Mais rápido" badge, linked via `matrixUrl` in `data/landing.ts`; `contacto.matrix`, `contacto.matrix_desc`, `contacto.matrix_btn`, and `contacto.matrix_badge` i18n keys added (es, en-US, pt-BR)

### Fixed

- Booking button in the contact section now points to the Proton calendar booking page (`https://calendar.proton.me/bookings`), replacing the previous Nextcloud appointment link
- Moved the `.reveal` `noscript` fallback CSS out of `AppLayout.vue` (invalid `<style>` inside `<noscript>` in a Vue SFC) into the `<head>` of `app.blade.php`, removing the Vite build warning

## [0.17.0] - 2026-08-20

### Added

- `--nav-height` CSS variable as the single source of truth for navbar height across scroll offsets, hero min-height, and section scroll margins
- `aria-current="location"` on active desktop and mobile nav links (semantic improvement over `aria-current="true"`)
- Toast: `aria-live="polite"`, `role="status"`, and i18n-driven `toast.cerrar` close button
- Skip-to-content link with i18n keys (`nav.saltar_contenido`) and proper `sr-only` class
- Form: `autocomplete` attributes, `aria-invalid`, `aria-describedby` on validation error
- SVG decorative elements wrapped with `aria-hidden="true"` (hero background, proceso icons, plan checkmarks)
- Mobile menu: `aria-modal="true"`, `role="dialog"`, `inert` on background content when open
- Theme-color meta tags (light + dark) in `app.blade.php`
- OG and Twitter meta tags (`og:title`, `og:description`, `og:type`, `twitter:card`)
- `translate="no"` on brand name to prevent machine translation
- CSS: `cursor-pointer` global on buttons, `cursor-not-allowed` on disabled state, `touch-action: manipulation` on interactive elements, `text-rendering: geometricPrecision` on headings, `tabular-nums` on plan prices, `text-balance` on h1
- Safe-area insets on footer bottom bar (`env(safe-area-inset-bottom)`)
- Gradient text fallback for browsers without `background-clip: text`
- `noscript` fallback for `.reveal` animations
- `scroll-mt-[var(--nav-height)]` on all sections for correct scroll offset
- Hero `min-h-[calc(100vh-var(--nav-height))]` using the CSS variable

### Changed

- Scroll offset: `useScrollTo` now reads `--nav-height` lazily at call time via `getNavbarOffset()` with SSR-safe guard (`typeof document === 'undefined'`), falling back to 56px
- Toast dark mode: `dark:bg-brand-border-strong` → `dark:bg-brand-card` for better contrast
- Muted text light: `#64748b` → `#5b6b80` for WCAG AA compliance
- Muted text dark: `#64748b` → `#8495ab` for WCAG AA compliance
- Nav link transitions: `transition-all` → `transition-colors` (only animate what changes)

### Fixed

- SSR crash: removed module-level `getComputedStyle` IIFE in `useScrollTo` that broke server-side rendering (Node has no `document`)
- Scroll offset not applied: sections now use `scroll-mt-[var(--nav-height)]` instead of hardcoded `scroll-mt-14`
- VITE_APP_NAME missing in `.env` (local dev) — title showed "Laravel" instead of "Vortinext Labs"
- Disabled buttons still clickable: added `cursor-not-allowed` and `disabled` attribute enforcement
- Card hover effects on non-interactive elements removed (testimonials, process steps)

## [0.16.0] - 2026-08-19

### Added

- Production portfolio projects added to the portfolio section: OneSpend, HerdrateUI, and Sso (with es, en-US, pt-BR translations)
- AI-powered translations with lingo.dev (`i18n.json` config, `i18n.lock`, `LINGODOTDEV_API_KEY` in `.env`)
- lingo.dev CLI dependency and auto-translation of `en-US.json` and `pt-BR.json` from Spanish source
- Plan 3 "Landing Express": one-page landing plan at a single $8,000–$12,000 MXN payment, with es/en-US/pt-BR translations
- Add-on "Guardia 24/7": $2,000 MXN/mes 24/7 support with <2h response for critical incidents, 2h resolution included

### Changed

- Portfolio project links updated: LifeLine → lifeline.dowar.xyz, Blog → dowar.xyz, Sso → gitlab.com/dowardev/sso
- LifeLine stack now includes Capacitor; Ionic extra components stack now includes Angular and React
- DEPLOY.md and AGENTS.md i18n documentation rewritten from Crowdin to lingo.dev workflow
- Refreshed `en-US.json` (143/177) and `pt-BR.json` (139/177) translations via lingo.dev
- Plan rates restructured: Plan 1 $3,000–$3,500, Plan 2 $7,500–$8,500 at 15 hrs/mes; extra-hour rate unified to $700–$750 MXN/hr
- Plan 2 no longer promises App Store/Mac deployment (Play Store, Windows/Linux)
- Plans footer copy updated: custom quote by modules instead of generic personalized quote
- Contact confirmation email now embeds the real Vortinext logo instead of the placeholder inline SVG
- Contact flash messages now flow through i18n keys (`contacto.exito`, `contacto.error_envio`, `contacto.warning_confirmacion`) so the inline form message and the toast render in the user's locale (es, en-US, pt-BR)

### Fixed

- Contact form no longer reports false success when the confirmation email fails: admin email failure surfaces an `error`, confirmation email failure surfaces a `warning`, and only a fully successful send shows `success`
- Footer uses the official Bluesky brand icon

### Removed

- Plants.id project removed from the portfolio section
- Crowdin integration: `crowdin.yml`, `@crowdin/cli` dependency, and `crowdin:upload`/`crowdin:download` scripts

## [0.14.0] - 2026-08-10

### Fixed

- Deploy script glob expansion disabled while building tarball excludes, preventing local `.env` files from reaching the server
- Remote deploy creates `storage/framework/{views,cache/data,sessions}` before `artisan`, fixing "Please provide a valid cache path"

## [0.13.0] - 2026-08-09

### Added

- Unified hardened deploy script with safety checks, dry-run, and npm/composer version checks (`scripts/deploy/deploy.sh` + `deploy.conf`)
- Optional setup script upload to the server (`SETUP_SCRIPT`)

## [0.12.1] - 2026-07-29

### Fixed

- TypeScript errors blocking SSR: `InertiaAppProps` type cast + null-safe `mount(el!)` in app.ts
- Invalid `key` option in `useDark` config (useTheme.ts) → `storageKey` per @vueuse/core v12 API
- ESLint curly-brace and indentation errors in AppContacto.vue, AppNavbar.vue, useToast.ts

### Changed

- eslint.config.js: ignore `guides/**`, `analyze*.mjs`, `audit.mjs`, `verify.mjs` (non-production files)

## [0.12.0] - 2026-06-22

### Added

- Skip-to-content link for keyboard accessibility (AppLayout.vue)
- Focus trap for mobile navigation menu (Tab cycle, auto-focus, aria-modal, return focus on close)
- Loading spinner on contact form submit button during processing
- `contacto.enviando` translation key to all locales (en, es, pt-BR)

### Fixed

- SSR crash by guarding `localStorage`/`navigator` access with `typeof window !== 'undefined'` in i18n.ts
- Truncated SVG paths for Electron, MySQL, and cPanel technology icons
- Plan 2 card right border clipped by parent grid overflow with `overflow-x-clip`
- Focus-visible outline styles overridden by component styles

### Changed

- Replaced inline animation styles in AppHero.vue with reusable CSS classes (`anim-fade-up`, `anim-delay-*`)
- Plan 2 card scale effect moved from persistent `md:scale-[1.03]` to interactive `hover:scale-[1.03]`

## [0.11.0] - 2026-06-13

### Added

- Toast notification system (AppToast.vue, useToast.ts composable)
- Email confirmation functionality (ContactMessage Mailable, ContactConfirmation.php, email templates)
- Multilingual support for contact form emails (language files)

### Changed

- Modified contact form handling in ContactController.php
- Updated AppContacto.vue to integrate toast notifications and email confirmation
- Updated AppLayout.vue to include toast container
- Updated contact form validation and submission logic
- Updated language files for contacto (en, es, pt-BR) with new email-related strings

## [0.10.0] - 2026-06-11

### Changed

- Replaced placeholder social links (Twitter/X, LinkedIn) with Bluesky and updated Mastodon profile URL in AppFooter
- Removed unused `social.twitter` and `social.linkedin` i18n keys from all three locale files
- Added `social.bluesky` i18n key to all locale files (es, en-US, pt-BR)

## [0.9.0] - 2026-06-11

### Added

- New `--ctp-card` CSS token for card backgrounds (light: `#ffffff`, dark: `#161e2e`)
- New `--ctp-error` CSS token for validation error states (light: `#ef4444`, dark: `#f87171`)
- `color-scheme` CSS property scoped by theme class for native control theming

### Changed

- Unfied dark mode to a single mechanism: all `dark:` prefixed Tailwind classes removed from Vue components — theming now flows entirely through CSS custom properties redefined in `.dark {}`
- Refactored card backgrounds across 4 components (Contacto, Planes, Portafolio, Tecnologías) to use `bg-ctp-card` instead of `bg-ctp-mantle dark:bg-ctp-crust`
- Refactored validation error colors in Contacto form to use `text-ctp-error` / `border-ctp-error` instead of `text-red-500 dark:text-red-400`
- Dark mode palette: replaced experimental variables with refined Catppuccin-inspired abyssal palette (`#0b1121` base, `#121a29` mantle, `#161e2e` crust)
- Dark mode accent: raised to Blue 500 (`#3b82f6`) for legibility
- Dark mode glow effects added for accent hover, aurora, and card shadows
- Surface hierarchy fixed: cards on `mantle` sections use `crust` in dark mode via the new `--ctp-card` token
- Removed duplicate `bg-ctp-base` from `<body>` (handled by `AppLayout`)
- Made `toggleTheme` internal-only in `useTheme` composable

### Fixed

- Dark mode fog overlay caused by scoped CSS `:global(.dark)` rule in `AppHero.vue` compiling to bare `.dark { opacity: 0.1 }`
- Plan 1 tagline background (`bg-ctp-mantle`) nearly invisible on dark card (`#121a29` on `#161e2e`) — changed to `bg-ctp-base` for proper contrast

## [0.8.0] - 2026-05-27

### Added

- Client-side form validation with i18n error messages for contact form (name, email, message)
- History URL updates via scroll spy in navbar
- Theme transition using View Transitions API (`toggleThemeWithTransition`)
- CSS color variables: `--ctp-flamingo`, `--ctp-blue`, `--ctp-teal` (light + dark)

### Changed

- Floating labels: moved from Tailwind arbitrary variants (`peer-[:not(:placeholder-shown)]`) to scoped CSS for reliable rendering
- `useScrollTo` composable: migrated to named parameters pattern per project convention
- `useScrollY` composable: moved `scrollY` ref inside function scope + `shallowRef` to avoid singleton state
- Navbar logo: replaced SVG image with inline λ symbol + "Lambda Software" text
- Navbar desktop nav active indicator: `border-b-2` → `underline underline-offset-4 decoration-2`
- Navbar desktop nav gaps reduced (`gap-8` → `gap-4`) and right items gap reduced (`gap-3` → `gap-2`)
- Navbar mobile menu: theme button now uses icon only (no label), `AppLocaleSelector` moved inside
- NavLinks: removed `hero`, `proceso`, `stack` entries (not used as top-level nav items)
- Hero section: `lg:min-h` → `min-h` with `dvh` fallback for mobile browser address bar
- AppServicios `accentMap`: changed `mobile` from `ctp-mauve` to `ctp-flamingo` (matches icon background)
- AppServicios mobile icon color: changed from `text-ctp-accent` to `text-ctp-flamingo`
- AppProceso connector gradient: changed `to-ctp-mauve` → `to-ctp-flamingo`
- Contacto cards: removed `truncate` from description texts to prevent layout clipping
- `toggleTheme` → `toggleThemeWithTransition` in all navbar toggle buttons
- Navbar CTA "Contáctanos" link removed from both desktop and mobile menus

### Fixed

- Floating label position not updating on filled inputs without focus
- `useScrollY` shared mutable `ref` outside composable causing potential duplicate listeners
- `useScrollTo` wrong indentation on closing brace
- `AppLocaleSelector` import: removed trailing semicolon, added spacing around type import
- `AppLayout` IntersectionObserver fallback early return: added blank line for readability

## [0.7.0] - 2026-05-21

### Changed

- Reduce vertical padding on all sections (`py-24` → `py-12 sm:py-16 md:py-20 lg:py-24`) for better mobile landscape support
- Reduce section header margin (`mb-16` → `mb-8 sm:mb-12 md:mb-16`)
- Move navbar desktop links breakpoint from `md` to `lg` to prevent overflow on landscape phones
- Change hero min-height breakpoint from `md` to `lg` and reduce `md:py-32` to `md:py-16 lg:py-32`
- Widen hero max-width from `max-w-3xl` to `max-w-5xl` for ultra-wide screens
- Widen Nosotros max-width from `max-w-4xl` to `max-w-6xl` for ultra-wide screens
- Widen Tecnologías max-width from `max-w-5xl` to `max-w-6xl` so `xl:grid-cols-5` activates correctly

### Fixed

- Hero section forcing full viewport height on landscape tablets/phones
- Navbar links overflowing and being clipped on landscape mobile devices (844-846px wide)
- `xl:grid-cols-5` grid never activating in Tecnologías due to container being narrower than `xl` breakpoint

## [0.6.0] - 2026-05-21

### Changed

- Navbar: Rewrote mobile menu as inline dropdown with Teleport + v-if instead of fixed bottom sheet overlay
- Navbar: Added scroll lock (`useScrollLock`) and Escape key dismiss when mobile menu is open
- Navbar: Removed `backdrop-blur-xl` and transparency (`bg-ctp-base/80`) in favor of solid `bg-ctp-base`
- Layout: Added `overflow-x-clip` to root container to prevent horizontal overflow

### Fixed

- Navbar horizontal overflow caused by mobile menu positioning

## [0.5.0] - 2026-05-19

### Added

- Oxlint linter with `.oxlintrc.json` configuration (plugins: eslint, typescript, unicorn, oxc, vue)
- Oxfmt formatter with `.oxfmtrc.json` configuration (semi: false, singleQuote: true)
- `eslint-plugin-oxlint` integration to sync oxlint rules with ESLint via `buildFromOxlintConfigFile`
- `npm-run-all2` for running lint scripts sequentially
- `lint:oxlint` and `lint:eslint` scripts for granular lint control

### Changed

- Replaced Prettier with oxfmt for JavaScript/TypeScript formatting
- `format` and `format:check` scripts now target `resources/js/` with oxfmt
- `lint` script now runs oxlint and eslint sequentially via `run-s`
- ESLint now uses `--cache` flag for improved performance
- Simplified `paddingAroundControl` array in eslint config

## [0.4.0] - 2026-05-18

### Added

- Accessibility: `aria-expanded` attribute on mobile menu toggle button
- Accessibility: Screen reader labels for contact form inputs (sr-only)
- Accessibility: Global `prefers-reduced-motion` support to disable animations for users who prefer reduced motion
- Accessibility: Global `focus-visible` styles for keyboard navigation accessibility

### Changed

- UI: Added backdrop overlay to mobile menu (closes when clicking outside)
- UI: Added radial gradient mask to hero background grid for softer edges
- UI: Changed portfolio cards background to distinguish from section background
- UI: Changed Proceso section background to create alternating rhythm with adjacent sections
- UI: Unified section tag styling across all components (`text-xs tracking-widest`)

### Fixed

- Content: Removed duplicate testimonials that were project descriptions (kept authentic client feedback only)
- Spacing: Improved margins and paddings across multiple sections to match design specifications
- Types: Added optional `url` field to Testimonial type for client links

## [0.3.0] - 2026-05-17

### Added

- Contact form email notification: implemented full email workflow with ContactMessage Mailable and contact.blade.php template
- Reply-to functionality: contact form emails now include sender's email for direct replies
- Error handling: contact form now displays user-friendly error message if email fails to send

### Changed

- Refactored contact form success message from flash props to Inertia's `form.recentlySuccessful` state
- Added smooth scroll to contact section after successful form submission in AppContacto.vue

### Removed

- Unused `flash` prop sharing in HandleInertiaRequests middleware

## [0.2.0] - 2025-05-17

### Fix

- Fix dark/light theme toggle not working — Tailwind v4 `@theme inline` was generating hardcoded hex values instead of CSS variable references
- Fix incorrect CSS variable names in `AppHero.vue` (`--ctp-*` → `--color-ctp-*`)
- Fix undefined color class `bg-ctp-surface/30` → `bg-ctp-surface0/30` across 4 components
- Fix theme flash on page load by adding inline script in `app.blade.php` that reads `localStorage` before Vite loads
- Fix conflict between VueUse `useDark` (localStorage) and Inertia SSR (cookie) — unified to single source of truth via VueUse with explicit `key: 'vueuse-dark'`
- Fix `AppLayout.vue` syncing theme with non-existent `__INERTIA_PAGE__` API — removed unnecessary `onMounted`
- Fix `HandleInertiaRequests.php` sharing unused `appearance` prop — removed

### Changed

- Refactor `app.css` to use intermediate CSS variables (`--ctp-*`) in `:root`/`.dark` with `@theme inline` referencing them via `var()`, making all ctp utility classes reactive to theme changes
- Change `composer dev` to use `--port=8001` (port 8000 was occupied)
- Change `APP_URL` in `.env` to `http://localhost:8001`
