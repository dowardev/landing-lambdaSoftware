# Vortinext Labs — Rebranding

## Project Context

Rebranding the landing page from Lambda Software to Vortinext Labs. Includes name change, logo replacement, color palette update, and all supporting assets.

## Scope

Update every occurrence of the brand name, logo, and accent color across the full stack. No structural or functional changes.

## Changes

### 1. Brand Identity

| Item | Before | After |
|------|--------|-------|
| Brand name | Lambda Software | Vortinext Labs |
| Legal/copyright name | Lambda Software | Vortinext Labs |
| Email sender | noreply@lambasoftware.com | noreply@vortinextlabs.com (TODO: confirm domain exists) |

### 2. Logo Usage

- **Navbar:** Isotipo (V+vórtice SVG inline) + "Vortinext Labs" text in cyan
- **Hero:** Isotipo replacing the λ symbol in the badge
- **Footer:** Isotipo (no text), replacing lambda_soft_v1.svg
- **Favicon:** New SVG isolate from the isotipo
- **Apple touch icon:** New PNG based on the isotipo

### 3. Color Palette

Based on Catppuccin Macchiato with modified accent colors.

**New accent values:**

| Variable | Light | Hex | Dark | Hex |
|----------|-------|-----|------|-----|
| `--ctp-accent` | Cyan-600 | `#0891b2` | Cyan (logo) | `#00f2fe` |
| `--ctp-accent-hover` | Cyan-700 | `#067a94` | Cyan-dark | `#00c8d4` |
| `--ctp-mauve` | Violet (logo) | `#7f00ff` | Mauve (Catppuccin) | `#c6a0f6` |

All other Catppuccin Macchiato variables remain unchanged.

### 4. Files to Modify

**Environment & Config:**
- `.env`: APP_NAME, DB_DATABASE, MAIL_FROM_ADDRESS, VITE_APP_NAME

**Backend:**
- `app/Mail/ContactMessage.php`: email subject line
- `resources/views/emails/contact.blade.php`: footer brand text

**Frontend — Components:**
- `AppNavbar.vue`: λ symbol → isotipo SVG, "Lambda Software" → "Vortinext Labs"
- `AppHero.vue`: λ → isotipo SVG
- `AppFooter.vue`: src + alt attributes

**Frontend — Styles:**
- `resources/css/app.css`: --ctp-accent and --ctp-accent-hover values (light + dark)
- `resources/js/app.ts`: Inertia progress bar color

**Frontend — i18n:**
- `resources/js/locales/es.json`: 4 keys (hero.badge, footer.copyright, home.title, home.meta_description)
- `resources/js/locales/en-US.json`: same 4 keys
- `resources/js/locales/pt-BR.json`: same 4 keys

**Public assets:**
- `public/lambda_soft_v1.svg`: replace with new logo SVG (renamed)
- `public/favicon.svg`: new favicon from isotipo
- `public/favicon.ico`: regenerate
- `public/apple-touch-icon.png`: regenerate

**Documentation:**
- `AGENTS.md`: header line

### 5. Out of Scope

- Historical docs in `docs/superpowers/` and `CHANGELOG.md` — not modified
- Old logo files — removed after replacement

## Implementation Order

1. Prepare logo assets (isotipo SVG, favicon SVG, favicon ICO, apple-touch-icon)
2. Update colors in `app.css`
3. Update `.env` and backend files
4. Update frontend components (Navbar, Hero, Footer)
5. Update i18n translation files
6. Update remaining files (app.ts, AGENTS.md)
7. Verify with build + typecheck
