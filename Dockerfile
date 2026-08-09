# Multi-stage build untuk Railway
# =================================
# Stage 1: Builder - install composer deps
# Stage 2: Assets - build assets (Vite)
# Stage 3: Runtime - PHP 8.1 dengan extension yang dibutuhkan, jalankan php artisan serve

# ---------- STAGE 1: BUILDER ----------
FROM php:8.1-fpm-alpine AS builder

# Install PHP extensions yang dibutuhkan untuk composer & runtime
RUN docker-php-ext-install pdo pdo_mysql sockets

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy seluruh source
COPY . .

# Install composer dependencies (tanpa dev untuk produksi)
RUN composer install --no-dev --no-scripts --no-autoloader

# Generate autoloader & jalankan package discovery (tanpa env dulu)
RUN composer dump-autoload --no-dev --optimize

# ---------- STAGE 2: ASSETS ----------
FROM node:18-alpine AS assets

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm install

COPY resources ./resources
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY public ./public
RUN npm run build

# ---------- STAGE 2: RUNTIME ----------
FROM php:8.1-fpm-alpine

# Install PHP extensions yang dibutuhkan oleh Laravel & Jetstream
RUN docker-php-ext-install pdo pdo_mysql sockets \
    && apk add --no-cache \
        libzip-dev \
        zip \
        unzip \
        oniguruma-dev \
        icu-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd zip intl bcmath mbstring

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy vendor dari builder
COPY --from=builder /app/vendor /app/vendor

# Copy seluruh source
COPY . .

# Copy hasil build assets dari stage assets
COPY --from=assets /app/public/build /app/public/build

# Buat direktori storage & pastikan writable
RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Install entrypoint
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Railway mengirim traffic ke port $PORT (default 3000). EXPOSE hanya dokumentasi,
# port sebenarnya diatur oleh env PORT di entrypoint.
EXPOSE 3000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
