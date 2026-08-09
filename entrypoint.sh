#!/bin/sh

set -e

# ============================================
# Entrypoint untuk Laravel di Railway
#
# Mode WEB  : menjalankan php artisan serve
# Mode QUEUE: menjalankan php artisan queue:work
#
# Gunakan env ROLE=web (default) atau ROLE=queue
# ============================================

echo "=== Menjalankan setup Laravel ==="

# Catatan: Di Railway, variabel environment di-inject langsung oleh platform.
# Laravel membaca env vars langsung, jadi TIDAK perlu membuat file .env.
# (Membuat .env dari template justru bisa menimpa nilai Railway dengan default kosong.)

# Generate APP_KEY jika tidak diset
if [ -z "${APP_KEY}" ]; then
    echo "⚠️  APP_KEY belum diset, generate otomatis (tidak stabil antar redeploy)"
    php artisan key:generate --force
else
    echo "APP_KEY sudah diset."
fi

# Pastikan storage link ada
echo "Membuat storage:link..."
php artisan storage:link || true

# Migrate database (hanya dijalankan oleh web service untuk hindari race)
if [ "${ROLE}" = "web" ] || [ -z "${ROLE}" ]; then
    echo "Menjalankan migrasi database..."
    php artisan migrate --force

    # Seed hanya jika SEED=true (opsional, default jalan sekali)
    if [ "${SEED}" = "true" ]; then
        echo "Menjalankan db:seed..."
        php artisan db:seed --force
    fi

    # Cache config & route untuk performa
    echo "Meng-cache config & route..."
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

echo "=== Setup selesai ==="

# ============================================
# Jalankan berdasarkan role
# ============================================
if [ "${ROLE}" = "queue" ]; then
    echo "Menjalankan queue:work..."
    exec php artisan queue:work --sleep=3 --tries=3 --max-time=3600
else
    # Railway mengirim traffic ke port yang ditentukan env PORT (default 3000).
    # Gunakan $PORT agar aplikasi bisa diakses.
    PORT="${PORT:-3000}"
    echo "Menjalankan php artisan serve di port ${PORT}..."
    exec php artisan serve --host=0.0.0.0 --port=${PORT}
fi
