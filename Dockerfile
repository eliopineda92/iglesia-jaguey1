# Stage 1: Builder
FROM php:8.2-fpm-alpine as builder

RUN apk add --no-cache \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    nodejs \
    npm

RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install pdo pdo_mysql bcmath gd xml exif

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY composer.json composer.lock* ./
COPY package.json package-lock.json* ./

RUN composer install --no-dev --optimize-autoloader --no-interaction && \
    npm install

COPY . .
RUN npm run build 2>/dev/null || echo "Build skipped"

# Stage 2: Runtime
FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    libpng \
    libjpeg-turbo \
    freetype \
    libxml2 \
    curl \
    supervisor \
    nginx \
    netcat-openbsd \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libxml2-dev

RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install pdo pdo_mysql bcmath gd xml exif

COPY docker/php.ini /usr/local/etc/php/php.ini
COPY docker/www.conf /usr/local/etc/php-fpm.d/www.conf

COPY --chown=www-data:www-data --from=builder /app /app

WORKDIR /app

RUN mkdir -p storage/framework/cache storage/logs bootstrap/cache public/storage && \
    chmod -R 775 storage bootstrap/cache public && \
    chown -R www-data:www-data /app

COPY docker/supervisor.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 8000 3000
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
