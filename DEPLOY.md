# Guía de Despliegue

## Resumen

Pipeline GitLab CI/CD configurado para deploy automático mediante **version tags** (`vX.Y.Z`, con prereleases opcionales `-alpha.N | -beta.N | -rc.N`).

El pipeline ejecuta lint, build, test, deploy, healthcheck y rollback manual solo cuando se crea un tag semver en el repositorio.

---

## Pipeline (`.gitlab-ci.yml`)

### Stages

| Stage | Jobs | Trigger |
| ------ | --------------------------------- | -------------------- |
| `lint` | `php_lint`, `frontend_checks` | Tag `v*.*.*[-prerelease]` |
| `build` | `frontend_build` | Tag `v*.*.*[-prerelease]` |
| `test` | `php_test` | Tag `v*.*.*[-prerelease]` |
| `deploy` | `deploy` | Tag `v*.*.*[-prerelease]` |
| `post-deploy` | `post-deploy` (healthcheck) | Tag `v*.*.*[-prerelease]` |
| `rollback` | `rollback` (manual) | Tag `v*.*.*[-prerelease]` |

> **Orden `lint → build → test → deploy`:** `build` va antes que `test` porque
> `php_test` necesita el manifest `public/build/` generado por Vite. Al no usar
> `needs` en `php_test`, hereda los artifacts de los stages anteriores.

### Detalle por Job

#### `php_lint` (composer:2.8)

```bash
composer install --prefer-dist --no-progress --no-scripts --no-interaction
vendor/bin/pint --test
```

Verifica el estilo del código PHP con Laravel Pint.

#### `frontend_checks` (node:24.4-alpine)

```bash
corepack enable
pnpm install --frozen-lockfile
pnpm run lint:oxlint
pnpm run types:check
```

Ejecuta oxlint y TypeScript type checking sobre el frontend Vue 3.

#### `frontend_build` (node:24.4-alpine)

```bash
corepack enable
pnpm install --frozen-lockfile
npm run build:ssr
```

Compila la aplicación (client + SSR). Se usa `VITE_SKIP_WAYFINDER=1` para saltar
el plugin Wayfinder en CI (no hay rutas generadas antes del build).
Los artifacts (`public/build/`, `bootstrap/ssr/`) se consumen en el deploy.

#### `php_test` (composer:2.8)

```bash
apk add --no-cache sqlite-dev
docker-php-ext-install pdo_sqlite
cp .env.testing.example .env
composer install --prefer-dist --no-progress --no-interaction
php artisan test
```

Ejecuta la suite de tests de Laravel con SQLite `:memory:`. `APP_KEY` se inyecta
desde la variable CI **masked** `APP_KEY` (nunca hardcodeada en el yml).

#### `deploy` (alpine + SSH)

```bash
tar -czf /tmp/deploy.tar.gz --exclude=... .
scp -P "$SSH_PORT" /tmp/deploy.tar.gz "$SSH_USER@$SSH_HOST:/tmp/deploy.tar.gz"
ssh -p "$SSH_PORT" "$SSH_USER@$SSH_HOST" "
    mkdir -p $DEPLOY_PATH &&
    tar -xzf /tmp/deploy.tar.gz -C $DEPLOY_PATH &&
    cd $DEPLOY_PATH &&
    composer install --no-dev --optimize-autoloader &&
    php artisan migrate --force &&
    php artisan config:cache &&
    php artisan route:cache &&
    rm /tmp/deploy.tar.gz
"
```

Empaqueta el código (excluyendo `.git`, `node_modules`, `vendor`, `.env`,
`storage/*`, `bootstrap/cache/*.php`), lo sube por `scp` y en el servidor
instala dependencias de producción, migra y cachea config/route.
**No requiere git ni node en el servidor** — el build ya viene en el tar.

Requiere que todos los jobs anteriores hayan pasado (`needs`).

#### `post-deploy` (healthcheck)

```bash
wget -q -S --spider "$HEALTHCHECK_URL"
```

Falla si la URL pública no responde tras el deploy.

#### `rollback` (manual)

Redepliega el tag semver anterior (`git checkout` del tag previo + build + tar + scp).
Se ejecuta a mano desde el pipeline del tag actual (`when: manual`).

---

## Variables Requeridas

Configurar en GitLab → Settings → CI/CD → Variables:

| Variable | Descripción | Ejemplo |
| ----------------- | ------------------------------------- | ----------------------------------------- |
| `SSH_PRIVATE_KEY` | Clave privada SSH (sin passphrase) | `-----BEGIN OPENSSH PRIVATE KEY-----…` |
| `SSH_KNOWN_HOSTS` | Fingerprint del host (línea `known_hosts`) | `|1|abc… ssh-ed25519 AAAA…` |
| `SSH_HOST` | IP o hostname del servidor | `192.168.1.100` |
| `SSH_PORT` | Puerto SSH | `22` |
| `SSH_USER` | Usuario SSH para conexión | `deploy` |
| `DEPLOY_PATH` | Ruta absoluta del proyecto en servidor | `/var/www/landing-lambda` |
| `HEALTHCHECK_URL` | URL pública de la app | `https://landing.dowar.xyz` |
| `APP_KEY` | Clave de cifrado Laravel | `base64:…` |

> Marcar `SSH_PRIVATE_KEY`, `SSH_KNOWN_HOSTS` y `APP_KEY` como **Masked**.
> `APP_KEY` además como **Protected**.
> `SSH_KNOWN_HOSTS` se obtiene una vez con `ssh-keyscan -p <port> <host>` localmente.

---

## Cómo Desplegar

```bash
# 1. Asegurarse de tener todo commiteado
git status

# 2. Crear tag versionado (formato vX.Y.Z con prerelease opcional)
git tag v0.12.1          # estable
git tag v0.13.0-rc.1     # prerelease

# 3. Subir el tag a GitLab
git push origin v0.12.1
```

El pipeline se ejecuta **solo** cuando el tag coincide con el patrón
`^v\d+\.\d+\.\d+(-(alpha|beta|rc)\.\d+)?$`.

---

## Requisitos del Servidor

- **PHP 8.3** con extensiones: `pdo_sqlite`, `mbstring`, `xml`, `curl`, `zip`
- **Composer** 2.x (para `composer install --no-dev` en el deploy)
- **Sin Node.js ni git** — el código llega compilado en el tar

---

## Rollback

```bash
# Desde GitLab: pipeline del tag problemático → job `rollback` → Run.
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

## Troubleshooting

| Error | Solución |
| --------------------------------------- | ----------------------------------------------------------- |
| `pdo_sqlite` not found en CI | El job `php_test` lo instala vía `docker-php-ext-install`; verificar si falló ese paso |
| `SSH Permission denied` | Verificar `SSH_PRIVATE_KEY` y `SSH_KNOWN_HOSTS` |
| `composer: command not found` en deploy | Instalar Composer globalmente en el servidor |
| `wget: not found` en `post-deploy` | El job instala `wget` vía apk; verificar conectividad a la URL |
| Migraciones fallan | Verificar credenciales en `.env` del servidor |
| Build SSR falla | Verificar `VITE_SKIP_WAYFINDER=1` presente en CI |

---

## Archivos Relacionados

```text
.gitlab-ci.yml              # Definición del pipeline CI/CD
.env.testing.example        # Template de variables de entorno de testing
DEPLOY.md                   # Este archivo
```
