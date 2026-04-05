FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git curl zip unzip libicu-dev libonig-dev libzip-dev libpq-dev \
    && docker-php-ext-install intl mbstring zip pdo pdo_mysql opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first (better layer caching)
COPY composer.json composer.lock symfony.lock ./

RUN composer install --no-scripts --no-autoloader --prefer-dist

# Copy the rest of the project
COPY . .

RUN composer dump-autoload --optimize \
    && composer run-script post-install-cmd --no-dev 2>/dev/null || true \
    && chown -R www-data:www-data var/

EXPOSE 9000
