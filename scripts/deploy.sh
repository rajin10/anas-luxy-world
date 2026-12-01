#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."
APP_ROOT="$(pwd -P)"

if [[ ! -f .env ]]; then
    echo "[deploy] Missing production .env; refusing to continue." >&2
    exit 1
fi

read_env_value() {
    local line value
    line="$(grep -m1 "^$1=" .env || true)"
    value="${line#*=}"
    value="${value%$'\r'}"
    value="${value#\"}"
    value="${value%\"}"
    value="${value#\'}"
    value="${value%\'}"
    printf '%s' "$value"
}

if [[ "$(read_env_value APP_ENV)" != "production" ]]; then
    echo "[deploy] APP_ENV must be production." >&2
    exit 1
fi

if [[ "$(read_env_value APP_DEBUG)" != "false" ]]; then
    echo "[deploy] APP_DEBUG must be false." >&2
    exit 1
fi

if [[ "$(read_env_value APP_URL)" != "https://rajin.deshmaya.com" ]]; then
    echo "[deploy] APP_URL must be https://rajin.deshmaya.com." >&2
    exit 1
fi

if [[ -z "$(read_env_value APP_KEY)" ]]; then
    echo "[deploy] APP_KEY must be generated and set in the production .env." >&2
    exit 1
fi

if [[ "$(read_env_value DB_CONNECTION)" != "sqlite" ]]; then
    echo "[deploy] DB_CONNECTION must be sqlite for this deployment." >&2
    exit 1
fi

DB_PATH="$(read_env_value DB_DATABASE)"
if [[ "$DB_PATH" != /* || "$DB_PATH" == "$APP_ROOT"/* ]]; then
    echo "[deploy] DB_DATABASE must be an absolute path outside public_html." >&2
    exit 1
fi

SEED_FLYER_CATALOG="${SEED_FLYER_CATALOG:-false}"
if [[ "$SEED_FLYER_CATALOG" != "true" && "$SEED_FLYER_CATALOG" != "false" ]]; then
    echo "[deploy] SEED_FLYER_CATALOG must be true or false." >&2
    exit 1
fi

if [[ ! -s "$DB_PATH" ]]; then
    echo "[deploy] The preserved SQLite database file is missing or empty." >&2
    exit 1
fi

PHP="${PHP_BINARY:-/opt/alt/php85/usr/bin/php}"
if [[ ! -x "$PHP" ]]; then
    PHP="$(command -v php || true)"
fi
if [[ -z "$PHP" || ! -x "$PHP" ]]; then
    echo "[deploy] Could not find the Hostinger PHP CLI." >&2
    exit 1
fi

if ! "$PHP" -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);'; then
    echo "[deploy] PHP 8.2 or newer is required." >&2
    exit 1
fi

if ! "$PHP" -r 'exit(extension_loaded("pdo_sqlite") ? 0 : 1);'; then
    echo "[deploy] The Hostinger PHP CLI must have pdo_sqlite enabled." >&2
    exit 1
fi

COMPOSER="$(command -v composer || true)"
if [[ -z "$COMPOSER" ]]; then
    echo "[deploy] Could not find Composer on Hostinger." >&2
    exit 1
fi

export PATH="$(dirname "$PHP"):$PATH"
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

echo "[deploy] Installing PHP dependencies..."
"$PHP" "$COMPOSER" install --no-dev --no-interaction --prefer-dist --optimize-autoloader

if [[ "$SEED_FLYER_CATALOG" == "true" ]]; then
    BACKUP_PATH="${DB_PATH}.pre-flyer-catalog-$(date -u +%Y%m%dT%H%M%SZ).bak"
    if [[ -e "$BACKUP_PATH" ]]; then
        echo "[deploy] Refusing to overwrite an existing catalog backup." >&2
        exit 1
    fi

    echo "[deploy] Creating a consistent production SQLite backup..."
    (
        umask 077
        "$PHP" -r '$pdo = new PDO("sqlite:".$argv[1]); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->exec("VACUUM INTO ".$pdo->quote($argv[2]));' "$DB_PATH" "$BACKUP_PATH"
    )
    chmod 600 "$BACKUP_PATH"
    "$PHP" -r '$pdo = new PDO("sqlite:".$argv[1]); $result = $pdo->query("PRAGMA integrity_check")->fetchColumn(); if ($result !== "ok") { fwrite(STDERR, "SQLite backup integrity check failed.\n"); exit(1); }' "$BACKUP_PATH"
fi

echo "[deploy] Applying non-destructive pending migrations..."
"$PHP" artisan migrate --force

if [[ "$SEED_FLYER_CATALOG" == "true" ]]; then
    echo "[deploy] Backup verified; seeding the approved flyer catalog..."
    "$PHP" artisan db:seed --class='Database\Seeders\FlyerProductsSeeder' --force
fi

echo "[deploy] Refreshing Laravel caches..."
"$PHP" artisan config:clear
"$PHP" artisan route:clear
"$PHP" artisan view:clear
"$PHP" artisan event:clear
"$PHP" artisan config:cache
"$PHP" artisan route:cache
"$PHP" artisan view:cache
"$PHP" artisan event:cache

echo "[deploy] Ensuring public storage link..."
if [[ -L public/storage ]]; then
    if [[ "$(readlink -f public/storage)" != "$(readlink -f storage/app/public)" ]]; then
        echo "[deploy] public/storage points to an unexpected location." >&2
        exit 1
    fi
elif [[ -e public/storage ]]; then
    echo "[deploy] public/storage exists but is not a symlink; refusing to replace it." >&2
    exit 1
else
    "$PHP" artisan storage:link
fi

"$PHP" artisan queue:restart

echo "[deploy] Deployment checks completed."
