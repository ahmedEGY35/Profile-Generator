FROM node:22-bookworm-slim AS node
FROM php:8.3-cli

# Install system libraries and required PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libzip-dev \
    libicu-dev \
    && docker-php-ext-install zip intl bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Copy Node.js 22 and npm from the official Node image
COPY --from=node /usr/local/bin /usr/local/bin
COPY --from=node /usr/local/lib/node_modules /usr/local/lib/node_modules

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project files
COPY . .

# Prepare Laravel storage folders and remove any local Vite hot file
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && rm -f public/hot \
    && chmod -R 775 storage bootstrap/cache

# Install PHP dependencies and build frontend assets
RUN composer install --no-interaction --optimize-autoloader
RUN npm install
RUN npm run build

EXPOSE 8080

CMD sh -c "php artisan optimize:clear && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"
