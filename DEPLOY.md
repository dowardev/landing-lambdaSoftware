# Guía de Despliegue

## Resumen

Pipeline GitLab CI/CD configurado para deploy automático mediante **version tags** (`vX.Y.Z`).

El pipeline ejecuta lint, tests, build y deploy solo cuando se crea un tag semver en el repositorio.

---

## Pipeline (`.gitlab-ci.yml`)

### Stages

| Stage  | Jobs                              | Trigger              |
| ------ | --------------------------------- | -------------------- |
| `lint` | `php_lint`, `frontend_checks`     | Tag `v*.*.*`         |
| `test` | `php_test`                        | Tag `v*.*.*`         |
| `build` | `frontend_build`                  | Tag `v*.*.*`         |
| `deploy` | `deploy`                          | Tag `v*.*.*`         |

### Detalle por Job

#### `php_lint` (php:8.3-cli)

```bash
composer install --prefer-dist --no-progress
composer lint:check
```

Ejecuta PHP CS Fixer (Pint) para verificar el estilo del código PHP.

#### `frontend_checks` (node:lts)

```bash
pnpm install --frozen-lockfile
pnpm run lint:oxlint
pnpm run types:check
```

Ejecuta oxlint y TypeScript type checking sobre el frontend Vue 3.

#### `php_test` (php:8.3-cli)

```bash
cp .env.testing.example .env
php artisan key:generate
composer install --prefer-dist --no-progress
php artisan test
```

Ejecuta la suite de tests de Laravel con SQLite `:memory:`.

#### `frontend_build` (node:lts)

```bash
pnpm install --frozen-lockfile
npm run build:ssr
```

Compila la aplicación (client + SSR). Los artifacts (`public/build/`, `bootstrap/ssr/`) se almacenan para posible uso posterior.

#### `deploy` (alpine + SSH)

```bash
ssh -p "$SSH_PORT" "$SSH_USER@$SSH_HOST" "
    cd $DEPLOY_PATH &&
    git pull &&
    composer install --no-dev --optimize-autoloader &&
    php artisan migrate --force &&
    npm install -g pnpm &&
    pnpm install --frozen-lockfile &&
    npm run build:ssr
"
```

Conecta por SSH al servidor, actualiza el código, instala dependencias de producción, ejecuta migraciones y construye el frontend.

Requiere que todos los jobs anteriores hayan pasado (`needs`).

---

## Variables Requeridas

Configurar en GitLab → Settings → CI/CD → Variables:

| Variable          | Descripción                           | Ejemplo                                   |
| ----------------- | ------------------------------------- | ----------------------------------------- |
| `SSH_PRIVATE_KEY` | Clave privada SSH (sin passphrase)    | `-----BEGIN OPENSSH PRIVATE KEY-----…`    |
| `SSH_HOST`        | IP o hostname del servidor            | `192.168.1.100`                           |
| `SSH_PORT`        | Puerto SSH                            | `22`                                      |
| `SSH_USER`        | Usuario SSH para conexión             | `deploy`                                  |
| `DEPLOY_PATH`     | Ruta absoluta del proyecto en servidor | `/var/www/landing-lambda`                |

> Marcar todas como **Protected** y **Masked** cuando aplique.

---

## Cómo Desplegar

```bash
# 1. Asegurarse de tener todo commiteado
git status

# 2. Crear tag versionado (formato vX.Y.Z)
git tag v0.12.1

# 3. Subir el tag a GitLab
git push origin v0.12.1
```

El pipeline se ejecuta **solo** cuando el tag coincide con el patrón `^v\d+\.\d+\.\d+$`.

---

## Requisitos del Servidor

- **PHP 8.3** con extensiones:
  - `pdo_mysql`, `pdo_sqlite`, `mbstring`, `xml`, `curl`, `zip`, `gd`, `bcmath`
- **Composer** 2.x
- **Node.js** 20+ (LTS)
- **pnpm** (instalado globalmente)
- **MySQL** 8+ o MariaDB 10+
- **Git**

---

## Rollback

```bash
# En el servidor
cd $DEPLOY_PATH
git tag -l "v*" | sort -V | tail -5    # ver últimas versiones
git checkout v0.12.0                     # volver a versión anterior
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm run build:ssr
```

---

## Troubleshooting

| Error                                   | Solución                                                    |
| --------------------------------------- | ----------------------------------------------------------- |
| `pdo_sqlite` not found                 | Instalar `php8.3-sqlite3` en el servidor                    |
| `SSH Permission denied`                | Verificar `SSH_PRIVATE_KEY` y `known_hosts`                 |
| `composer: command not found`          | Instalar Composer globalmente                               |
| Build falla en SSR                     | Verificar Node.js 20+ y memoria suficiente en el servidor   |
| Migraciones fallan                     | Verificar credenciales MySQL en `.env` del servidor         |
| `pnpm: command not found`              | Instalar pnpm globalmente: `npm install -g pnpm`            |

---

## Archivos Relacionados

```text
.gitlab-ci.yml              # Definición del pipeline CI/CD
.env.production.example      # Template de variables de entorno de producción
DEPLOY.md                    # Este archivo
```
