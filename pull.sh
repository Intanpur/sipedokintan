#!/usr/bin/env bash
# pull.sh - tarik update terbaru SIPEDOK dari GitHub lalu siapkan ulang aplikasi.
#
# Pemakaian (cPanel / VPS), dari folder root project:
#   bash pull.sh
#
# Variabel opsional (diisi di depan perintah, contoh: PHP_BIN=... bash pull.sh):
#   PHP_BIN       binary PHP. Default: php. Di cPanel biasanya perlu path versi PHP,
#                 contoh: /opt/cpanel/ea-php84/root/usr/bin/php
#   COMPOSER_CMD  perintah composer. Default: composer, lalu composer.phar di root project.
#                 Contoh: COMPOSER_CMD="/opt/cpanel/ea-php84/root/usr/bin/php composer.phar"
#   BRANCH        branch yang ditarik. Default: branch yang sedang aktif.
#   RUN_MIGRATE   1 = jalankan migrasi database (default), 0 = lewati.
#   SEED_ROLES    1 = sinkronkan role & permission Spatie (default), 0 = lewati.
#   FORCE         1 = jalankan ulang semua langkah walau tidak ada commit baru.
#
# Langkah yang dijalankan:
#   1. git fetch + pull --ff-only (aman: gagal kalau ada konflik, tidak menimpa file)
#   2. composer install, HANYA jika composer.json / composer.lock berubah
#   3. php artisan migrate --force        (jika RUN_MIGRATE=1)
#   4. db:seed RolePermissionSeeder       (jika SEED_ROLES=1)
#   5. clear lalu cache ulang config, route, dan view
#
# Jika tidak ada commit baru, script berhenti setelah pengecekan (cepat).

set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$APP_DIR"

PHP_BIN="${PHP_BIN:-php}"
COMPOSER_CMD="${COMPOSER_CMD:-}"
RUN_MIGRATE="${RUN_MIGRATE:-1}"
SEED_ROLES="${SEED_ROLES:-1}"
FORCE="${FORCE:-0}"

log() { printf '\n==> %s\n' "$*"; }
die() { printf '\nERROR: %s\n' "$*" >&2; exit 1; }

# --- Prasyarat -------------------------------------------------------------
command -v git >/dev/null 2>&1 || die "git tidak ditemukan. Minta hosting mengaktifkan git atau pakai VPS."
[ -f artisan ] || die "artisan tidak ditemukan di $APP_DIR. Pastikan pull.sh ada di root project."
command -v "$PHP_BIN" >/dev/null 2>&1 || die "PHP tidak ditemukan: $PHP_BIN. Set PHP_BIN ke path php versi 8.2+."
"$PHP_BIN" -r 'exit(version_compare(PHP_VERSION, "8.2.0", ">=") ? 0 : 1);' \
    || die "Versi PHP terlalu lama ($("$PHP_BIN" -r 'echo PHP_VERSION;')). Laravel 12 butuh PHP 8.2+."

if [ -z "$COMPOSER_CMD" ]; then
    if command -v composer >/dev/null 2>&1; then
        COMPOSER_CMD="composer"
    elif [ -f composer.phar ]; then
        COMPOSER_CMD="$PHP_BIN composer.phar"
    fi
fi

CURRENT_BRANCH="$(git rev-parse --abbrev-ref HEAD)"
BRANCH="${BRANCH:-$CURRENT_BRANCH}"
[ "$BRANCH" = "$CURRENT_BRANCH" ] || die "Branch aktif '$CURRENT_BRANCH' berbeda dengan BRANCH='$BRANCH'. Jalankan: git checkout $BRANCH"

# --- 1. Tarik perubahan ----------------------------------------------------
OLD_HEAD="$(git rev-parse HEAD)"

log "Mengambil perubahan dari origin/$BRANCH"
git fetch --no-tags --prune --quiet origin "$BRANCH"
git pull --ff-only --quiet origin "$BRANCH" \
    || die "git pull gagal. Biasanya ada perubahan lokal yang bentrok. Cek dengan: git status"

NEW_HEAD="$(git rev-parse HEAD)"

if [ "$OLD_HEAD" = "$NEW_HEAD" ] && [ "$FORCE" != "1" ]; then
    log "Sudah paling baru ($(git rev-parse --short HEAD)). Tidak ada yang perlu diubah."
    exit 0
fi

if [ "$OLD_HEAD" = "$NEW_HEAD" ]; then
    CHANGED=""
else
    CHANGED="$(git diff --name-only "$OLD_HEAD" "$NEW_HEAD")"
    log "Update: $(git rev-parse --short "$OLD_HEAD") -> $(git rev-parse --short "$NEW_HEAD") ($(printf '%s\n' "$CHANGED" | grep -c . || true) file berubah)"
fi

changed() { grep -qE "$1" <<<"$CHANGED"; }

# --- 2. Dependency PHP (hanya bila lock/json berubah) -----------------------
if [ "$FORCE" = "1" ] || changed '^composer\.(json|lock)$'; then
    [ -n "$COMPOSER_CMD" ] || die "composer tidak ditemukan. Set COMPOSER_CMD, contoh: COMPOSER_CMD='$PHP_BIN /home/USER/composer.phar'"
    log "Install dependency PHP (composer, tanpa dev)"
    # COMPOSER_CMD sengaja tanpa tanda kutip agar bisa berisi lebih dari satu kata.
    # shellcheck disable=SC2086
    $COMPOSER_CMD install --no-dev --optimize-autoloader --no-interaction --prefer-dist --no-progress
else
    log "composer.json / composer.lock tidak berubah: composer install dilewati"
fi

# --- 3. Migrasi & sinkron role ---------------------------------------------
if [ "$RUN_MIGRATE" = "1" ]; then
    log "Migrasi database"
    "$PHP_BIN" artisan migrate --force
fi

if [ "$SEED_ROLES" = "1" ]; then
    log "Sinkron role & permission (RolePermissionSeeder)"
    "$PHP_BIN" artisan db:seed --class=RolePermissionSeeder --force
    "$PHP_BIN" artisan permission:cache-reset
fi

# --- 4. Cache ulang --------------------------------------------------------
log "Membersihkan dan membangun ulang cache"
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan config:cache
"$PHP_BIN" artisan route:cache
"$PHP_BIN" artisan view:cache

log "Selesai. Sekarang di commit $(git rev-parse --short HEAD)."
