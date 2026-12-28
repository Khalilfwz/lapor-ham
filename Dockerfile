# syntax=docker/dockerfile:1

# ==============================================================================
# Stage 1: Frontend assets (Vite 8 + Tailwind CSS v4 + bundled fonts/icons)
# ==============================================================================
FROM node:22-slim AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.* ./
COPY resources ./resources
COPY public ./public

RUN npm run build

# ==============================================================================
# Stage 2: Shared PHP 8.5-FPM base (extensions compiled once, -dev purged)
# ==============================================================================
FROM php:8.5-fpm AS php-base

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        ca-certificates \
        nginx \
        gettext-base; \
    update-ca-certificates; \
    savedAptMark="$(apt-mark showmanual)"; \
    apt-get install -y --no-install-recommends \
        libpq-dev \
        libicu-dev \
        libzip-dev \
        libonig-dev; \
    missing_exts=""; \
    for ext in pdo_pgsql pgsql bcmath intl zip mbstring; do \
        if ! php -m | grep -iq "^${ext}$"; then \
            missing_exts="${missing_exts} ${ext}"; \
        fi; \
    done; \
    if [ -n "${missing_exts}" ]; then \
        docker-php-ext-install -j"$(nproc)" ${missing_exts}; \
    fi; \
    if ! php -m | grep -iq "opcache"; then \
        docker-php-ext-install -j"$(nproc)" opcache || true; \
    fi; \
    apt-mark auto '.*' > /dev/null; \
    if [ -n "${savedAptMark}" ]; then \
        apt-mark manual ${savedAptMark}; \
    fi; \
    find /usr/local -type f -executable -exec ldd '{}' ';' \
        | awk '/=>/ { so = $(NF-1); if (index(so, "/usr/local/") == 1) { next }; gsub("^/(usr/)?", "", so); printf "*%s\n", so }' \
        | sort -u \
        | xargs -r dpkg-query --search \
        | grep -E '^[a-z0-9][a-z0-9.+-]*:' \
        | cut -d: -f1 \
        | sort -u \
        | xargs -r apt-mark manual; \
    apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false; \
    rm -rf /var/lib/apt/lists/*

# ==============================================================================
# Stage 3: Composer dependencies (runs on PHP 8.5 to match lock platform)
# ==============================================================================
FROM php-base AS vendor

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-scripts \
    --optimize-autoloader

# ==============================================================================
# Stage 4: Production runtime (Nginx + PHP-FPM, non-root www-data, no Composer)
# ==============================================================================
FROM php-base AS runtime

WORKDIR /var/www/html

# Copy application source (filtered by .dockerignore)
COPY . .

# Copy built vendor dependencies and Vite assets
COPY --from=vendor /var/www/html/vendor ./vendor
COPY --from=frontend /app/public/build ./public/build

# Install container configs and entrypoint
COPY docker/nginx.conf /etc/nginx/nginx.conf.template
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/99-laporham.ini
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN set -eux; \
    rm -rf /var/www/html/docker; \
    chmod 755 /usr/local/bin/entrypoint.sh; \
    mkdir -p \
        storage/app/private/evidence \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache; \
    chown -R www-data:www-data storage bootstrap/cache; \
    find storage bootstrap/cache -type d -exec chmod 775 {} +; \
    chmod 770 storage/app/private storage/app/private/evidence; \
    chmod -R go-w public/build

USER www-data

# Discover packages only (DO NOT run config:cache, route:cache, or view:cache at build time)
RUN php artisan package:discover --ansi --no-interaction

EXPOSE 10000

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD php -r '$p = getenv("PORT") ?: "10000"; $c = @file_get_contents("http://127.0.0.1:" . $p . "/up"); exit($c === false ? 1 : 0);'

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]