FROM php:8.2-cli

RUN apt-get update && apt-get install -y git unzip libzip-dev libsqlite3-dev && docker-php-ext-install zip pdo pdo_sqlite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache && touch database/database.sqlite && chmod -R 775 storage bootstrap/cache database

EXPOSE 3000

CMD composer install --no-dev --no-interaction --no-scripts --ignore-platform-reqs --optimize-autoloader; php artisan package:discover --ansi || true; php artisan migrate --force || true; php artisan storage:link || true; php artisan config:clear || true; php artisan cache:clear || true; php artisan serve --host=0.0.0.0 --port=${PORT:-3000}
