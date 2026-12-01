# Guía de Despliegue

## Resumen

Pipeline de GitHub Actions configurado para deploy automático mediante **version tags** (`vX.Y.Z`, con prereleases opcionales `-alpha.N | -beta.N | -rc.N`).

El pipeline ejecuta lint, build, test, deploy y rollback manual solo cuando se crea un tag semver en el repositorio.

> **Vía oficial de entrega:** el pipeline, disparado por un tag semver.
> `scripts/deploy/deploy.sh` es un atajo local para probar un fix en producción
> sin esperar al pipeline del tag: lo que se pruebe por esa vía tiene que pasar
> después por el pipeline.

---

## Pipeline (`.github/workflows/release.yml`)

### Jobs

| Job | Qué hace | Cuándo corre |
| ---- | -------- | ------------ |
| `release_gate` | Valida el tag contra la regla semver | siempre |
| `backend_lint` | `vendor/bin/pint --test` | pull request y tag |
| `frontend_lint` | `pnpm run lint:oxlint` + `pnpm run types:check` | pull request y tag |
| `frontend_build` | `pnpm run build:ssr`, sube `public/build/` y `bootstrap/ssr/` | pull request y tag |
| `backend_test` | `php artisan test` | pull request y tag |
| `ssh_preflight` | Verifica la llave de deploy contra el servidor | tag y dispatch manual |
| `workflow_scripts` | Corre la suite de tests del script de preflight | tag y dispatch manual |
| `deploy` | Sube la app al servidor y laMigra | solo tag |
| `rollback` | Re-despliega el tag anterior | solo dispatch manual |

> **Orden `lint → build → test → deploy`:** `build` va antes que `test` porque
> `backend_test` necesita el manifest `public/build/` generado por Vite. La
> suite de Laravel arranca la aplicación, y sin el manifest no arranca. Es una
> dependencia real, no un antipatrón.

El artifact del build (`public/build/`, `bootstrap/ssr/`) fluye de
`frontend_build` a `backend_test` y a `deploy`: el manifest se compila una sola
vez y se reutiliza, así que lo que los tests validaron es lo que se despliega.

### Detalle por Job

#### `backend_lint`

`shivammathur/setup-php` con PHP 8.4, `composer install --prefer-dist
--no-progress --no-scripts --no-interaction` y `vendor/bin/pint --test`.

#### `frontend_lint`

`pnpm/action-setup` + `actions/setup-node` con Node 24, `pnpm install
--frozen-lockfile`, `pnpm run lint:oxlint` y `pnpm run types:check`.

#### `frontend_build`

Compila el frontend y el bundle SSR: `pnpm run build:ssr`, con
`VITE_SKIP_WAYFINDER=1` para que la generación de rutas sea determinista.
Sube `public/build/` y `bootstrap/ssr/` como artifact.

#### `backend_test`

`php artisan test` sobre SQLite en memoria. Recibe `APP_KEY` desde el secret
(nunca hardcodeada en el workflow) y descarga el manifest del job de build.

#### `ssh_preflight`

Verifica que la llave de deploy esté autorizada en el servidor **antes** de
construir nada: una llave caída se detecta en segundos en lugar de al final
del deploy, y el error dice exactamente qué corregir. Corre en paralelo con
los builds.

#### `workflow_scripts`

Corre `.github/scripts/ssh-preflight.test.sh`, que ejercita el preflight contra
un `ssh` stub que reproduce cada falla posible del servidor. Un cambio en el
diagnóstico o en los reintentos no llega al release.

#### `deploy`

Empaqueta la aplicación con `tar` (excluyendo `.env`, `vendor`, `node_modules`,
el contenido de `storage/` y la cache de bootstrap), la sube con `scp` y en el
servidor corre `composer install --no-dev --optimize-autoloader`,
`php artisan migrate --force`, `php artisan config:cache` y
`php artisan route:cache`.

#### `rollback`

Re-despliega el tag semver anterior (`git checkout` del tag previo + build + tar + scp).
Se ejecuta a mano desde **Actions → workflow_dispatch** (`Run workflow`),
con el input `tag` opcional: vacío significa "el tag anterior".

---

## Variables Requeridas

Configurar en GitHub → **Settings → Secrets and variables → Actions**.

Los nombres exactos y el tipo de cada valor están en
[`CI_TEMPLATE.md`](CI_TEMPLATE.md). Los secretos van en la pestaña **Secrets**
y las variables en la pestaña **Variables**.

> `SSH_KNOWN_HOSTS` se obtiene una vez con `ssh-keyscan -p <port> <host>`
> localmente y se guarda la línea completa. Nunca llamar a `ssh-keyscan` dentro
> del pipeline (riesgo MITM).

---

## Cómo Desplegar

```bash
# 1. Asegurarse de tener todo commiteado
git status

# 2. Crear tag versionado (formato vX.Y.Z con prerelease opcional)
git tag v0.12.1          # estable
git tag v0.13.0-rc.1     # prerelease

# 3. Subir el tag a GitHub
git push origin v0.12.1
```

El pipeline se ejecuta **solo** cuando el tag coincide con el patrón
`^v\d+\.\d+\.\d+(-(alpha|beta|rc|dryrun)\.\d+)?$`.

El run aparece en **GitHub → Actions**. Cada job tiene que quedar en verde.
---

### Deploys de validación (dryrun)

Para ejercitar el pipeline end-to-end contra el servidor real sin ensuciar
el historial de releases, pusheá un tag con el sufijo `-dryrun.N`:

```bash
git tag -a v0.0.0-dryrun.1 -m "dryrun: validate CI changes against server"
git push origin v0.0.0-dryrun.1
# ... mirá el pipeline, verificá comportamiento ...
git tag -d v0.0.0-dryrun.1
git push origin :refs/tags/v0.0.0-dryrun.1
```

El pipeline acepta `vX.Y.Z`, `vX.Y.Z-alpha.N`, `vX.Y.Z-beta.N`,
`vX.Y.Z-rc.N` y `vX.Y.Z-dryrun.N`. Cualquier otro tag se ignora.

---

## Requisitos del Servidor

- **PHP 8.3** con extensiones: `pdo_sqlite`, `mbstring`, `xml`, `curl`, `zip`
- **Composer** 2.x (para `composer install --no-dev` en el deploy)
- **Sin Node.js ni git** — el código llega compilado en el tar

---

## Rollback

```bash
# Desde GitHub: Actions → workflow_dispatch → Run workflow.
# El job busca el tag anterior con:
git tag --list "v*" --sort=-version:refname | sed -n '2p'
```

Alternativa manual en el servidor:

```bash
cd $DEPLOY_PATH
git tag -l "v*" | sort -V | tail -5    # ver últimas versiones
```

> Nota: el rollback manual en servidor solo es válido si el servidor mantiene
> un clon git del repositorio; el flujo estándar es el job `rollback` de CI.

---

## 🌐 i18n workflow (lingo.dev)

El sitio se traduce con [lingo.dev](https://lingo.dev). Las cadenas fuente viven
en **Español** (`resources/js/locales/es.json`) y el motor de localización con IA
las traduce al resto de idiomas (`en-US.json`, `pt-BR.json`, …).

### Config

| Archivo | Propósito |
|---|---|
| [`i18n.json`](i18n.json) | Config de lingo.dev (commiteada). Source `es`, targets `en-US`/`pt-BR`, bucket `resources/js/locales/[locale].json` |
| `.env` / `.env.example` | Secretos locales (gitignore) / template. Contiene `LINGODOTDEV_API_KEY` |
| `i18n.lock` | Checksums generados por lingo.dev para rastrear qué cadenas ya están traducidas |

La config está **commiteada** pero la API key **nunca** se guarda en el repo:
el CLI lee `LINGODOTDEV_API_KEY` desde el `.env` local (gitignored).

### Setup inicial

1. **Cuenta**: crear cuenta gratis en [lingo.dev](https://lingo.dev) (el plan
   Sandbox es suficiente para este proyecto).
2. **API key**: Lingo.dev → Settings → API keys → Create. Copiar la key.
3. **Setear la key localmente**:
   ```bash
   cp .env.example .env
   # editar .env y setear LINGODOTDEV_API_KEY=tu_key_aqui
   ```
   El CLI lee `.env` automáticamente. Nunca pegar la key en el repo ni en chat.
4. **Crear un engine** en el dashboard (Engines → Create) con source `es` y los
   idiomas objetivo, y dejarlo **enabled**.

### Sincronización

```bash
# Desde la raíz del repo — traducir cadenas nuevas/cambiadas (es → en-US, pt-BR, …)
npx lingo.dev i18n

# Si falta/queda vacía alguna traducción, forzar reproceso completo
npx lingo.dev i18n --force
```

El CLI solo procesa las cadenas que cambiaron desde la última corrida (trackeado
en `i18n.lock`); usá `--force` para re-traducir todo.

### Agregar una cadena nueva

1. Agregar la clave + texto en Español a `resources/js/locales/es.json`.
2. Correr `npx lingo.dev i18n` desde la raíz — la IA la traduce a todos los
   idiomas objetivo automáticamente.
3. Opcionalmente revisar las cadenas generadas en `en-US.json` / `pt-BR.json`.

### Agregar un idioma nuevo

1. Agregar el locale a `i18n.json` → `locale.targets` (ej. `"fr"`).
2. Correr `npx lingo.dev i18n` — lingo.dev crea el archivo del locale nuevo
   (`fr.json`).
3. Para servirlo en la app, registrarlo en el setup de vue-i18n
   (`resources/js/i18n.ts`) y en el selector de idioma.

> Los commits no deben contener nunca el valor de la API key. Vive solo en el
> `.env` gitignored como `LINGODOTDEV_API_KEY`.

---

## Troubleshooting

| Error | Solución |
| --------------------------------------- | ----------------------------------------------------------- |
| `pdo_sqlite` not found en CI | El job `php_test` lo instala vía `docker-php-ext-install`; verificar si falló ese paso |
| `SSH Permission denied` | Verificar `SSH_PRIVATE_KEY` y `SSH_KNOWN_HOSTS` |
| `composer: command not found` en deploy | Instalar Composer globalmente en el servidor |
| Migraciones fallan | Verificar credenciales en `.env` del servidor |
| Build SSR falla | Verificar `VITE_SKIP_WAYFINDER=1` presente en CI |

---

## Archivos Relacionados

```text
.github/workflows/release.yml # Definición del pipeline CI/CD
.env.example                # Template de variables de entorno (incluye LINGODOTDEV_API_KEY)
DEPLOY.md                   # Este archivo
i18n.json                   # Config de traducciones lingo.dev (ver sección i18n)
```
