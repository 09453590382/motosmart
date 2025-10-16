FROM php:8.2-cli

WORKDIR /var/www/html

# Install dependencies
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev zip curl \
    && docker-php-ext-install pdo pdo_pgsql zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy project
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader

# Copy .env if not exists
RUN if [ ! -f .env ]; then cp .env.example .env; fi

# Generate key
RUN php artisan key:generate

# Ensure storage permissions
RUN mkdir -p storage/framework/{sessions,views,cache} storage/logs \
    && chown -R www-data:www-data storage bootstrap/cache

# Expose Render's port
EXPOSE $PORT

# Start app on the Render-assigned port
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT
