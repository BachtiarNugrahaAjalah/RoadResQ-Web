# Build Frontend Assets (Vite + Tailwind v4 + Leaflet)
FROM node:22-alpine AS assets
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY app ./app
COPY resources ./resources
RUN npm run build

# PHP 8.3-FPM Application (dipakai oleh 'app' dan 'worker')
FROM php:8.3-fpm-alpine AS app
WORKDIR /var/www/html

# Install system libs & PHP extensions untuk PostgreSQL, GD (JPEG+WebP), EXIF, ZIP (XLSX), Intl
RUN apk add --no-cache \
    postgresql-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    freetype-dev \
    libzip-dev \
    icu-dev \
    oniguruma-dev \
    libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_pgsql \
        pgsql \
        gd \
        exif \
        zip \
        intl \
        bcmath \
        mbstring \
        xml \
        opcache

# Ambil binary Composer resmi
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install dependencies PHP terlebih dahulu (memanfaatkan Docker Layer Cache)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# Salin seluruh source code aplikasi + hasil build Vite dari Stage 1
COPY . .
COPY --from=assets /app/public/build ./public/build

# Regenerasi autoloader setelah seluruh file app/ & database/ disalin
RUN composer dump-autoload --optimize

# Konfigurasi PHP upload & entrypoint (hapus CRLF Windows agar aman di Alpine)
COPY docker/php/uploads.ini /usr/local/etc/php/conf.d/uploads.ini
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]


# Nginx Web Server
FROM nginx:1.27-alpine AS nginx
WORKDIR /var/www/html

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public
RUN ln -sfn /var/www/html/storage/app/public /var/www/html/public/storage
