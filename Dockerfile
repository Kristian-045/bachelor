FROM php:8.4-fpm-alpine

# Install system dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    nodejs \
    npm \
    curl \
    zip \
    unzip \
    postgresql-dev \
    sqlite \
    sqlite-dev \
    chromium \
    nss \
    freetype \
    harfbuzz \
    ca-certificates \
    ttf-freefont \
    dbus \
    udev

# Install PHP extensions using the optimized installer
ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

RUN install-php-extensions \
    gd \
    pdo_mysql \
    pdo_pgsql \
    zip \
    bcmath \
    mbstring \
    pcntl \
    opcache \
    pdo_sqlite \
    sockets \
    redis

# Install Composer
COPY --from=composer:2.9 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Leverage Docker cache for PHP dependencies
COPY composer.json composer.lock ./

ARG APP_ENV=production

RUN if [ "$APP_ENV" = "production" ]; then \
        composer install --no-dev --optimize-autoloader --no-interaction --no-scripts; \
    else \
        composer install --optimize-autoloader --no-interaction --no-scripts; \
    fi

# Copy application files
COPY . .

# Create required directories
RUN mkdir -p bootstrap/cache \
    storage/logs \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/app/public \
    && chmod -R 777 storage bootstrap/cache

# Build JS assets
RUN npm ci && npm run build

# ONLY remove node_modules if we are in production
RUN if [ "$APP_ENV" = "production" ]; then \
        rm -rf node_modules; \
    fi

# Remove test files in production
RUN if [ "$APP_ENV" = "production" ]; then \
        rm -rf tests/ phpunit.xml; \
    fi

# Create fake Playwright cache for Chromium on Alpine
# We create a wrapper script to report the version Playwright expects
# We also match the exact directory structure Playwright 1.59.1 expects for linux-x64
RUN if [ "$APP_ENV" != "production" ]; then \
        printf '#!/bin/sh\nif [ "$1" = "--version" ] || [ "$1" = "-v" ]; then\n  echo "Version 147.0.7727.15"\nelse\n  exec /usr/bin/chromium-browser "$@"\nfi' > /usr/bin/playwright-chromium && \
        chmod +x /usr/bin/playwright-chromium && \
        mkdir -p /root/.cache/ms-playwright/chromium-1217/chrome-linux64 && \
        ln -s /usr/bin/playwright-chromium /root/.cache/ms-playwright/chromium-1217/chrome-linux64/chrome && \
        mkdir -p /root/.cache/ms-playwright/chromium_headless_shell-1217/chrome-headless-shell-linux64 && \
        ln -s /usr/bin/playwright-chromium /root/.cache/ms-playwright/chromium_headless_shell-1217/chrome-headless-shell-linux64/chrome-headless-shell && \
        touch .env; \
    fi

# Final permissions and config
RUN chown -R www-data:www-data /var/www/html \
    && chown -R www-data:www-data /var/lib/nginx \
    && chown -R www-data:www-data /var/log/nginx \
    && chmod -R 755 storage bootstrap/cache

COPY docker/nginx.conf        /etc/nginx/nginx.conf
COPY docker/supervisord.conf  /etc/supervisor/conf.d/supervisord.conf
COPY entrypoint.sh            /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Environment variables to help Playwright find Chromium on Alpine
ENV PLAYWRIGHT_SKIP_BROWSER_DOWNLOAD=1
ENV PLAYWRIGHT_CHROMIUM_EXECUTABLE_PATH=/usr/bin/playwright-chromium
ENV PLAYWRIGHT_SKIP_BROWSER_CHECK=1

EXPOSE 80
ENTRYPOINT ["/entrypoint.sh"]
