# Build frontend assets
FROM node:20-alpine AS frontend
WORKDIR /app
COPY package.json vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm install --no-audit --no-fund && npm run build

# Laravel runtime
FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev libzip-dev libicu-dev libxml2-dev libonig-dev unzip \
    && docker-php-ext-install pdo_pgsql mbstring bcmath intl zip opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY composer.json ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --optimize-autoloader
COPY . .
RUN composer dump-autoload --no-dev --optimize \
    && php artisan package:discover --ansi \
    && chown -R www-data:www-data storage bootstrap/cache

COPY --from=frontend /app/public/build ./public/build
COPY deployment/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
RUN echo 'Listen 10000' > /etc/apache2/ports.conf \
    && echo 'ServerName localhost' >> /etc/apache2/apache2.conf

EXPOSE 10000
# Database migrations are managed separately; never block web startup on a DB operation.
CMD ["sh", "-c", "php artisan config:cache && php artisan view:cache && apache2-foreground"]
