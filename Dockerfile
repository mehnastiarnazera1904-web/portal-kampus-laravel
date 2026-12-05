FROM php:8.2-cli

RUN apt-get update && apt-get install -y git unzip libzip-dev libsqlite3-dev && docker-php-ext-install zip pdo pdo_sqlite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --no-interaction --no-scripts --optimize-autoloader && php artisan package:discover --ansi || true

RUN mkdir -p database && touch database/database.sqlite

EXPOSE 3000

CMD php artisan config:clear && php artisan cache:clear && php artisan migrate --force && php artisan storage:link || true && php artisan serve --host=0.0.0.0 --port=${PORT:-3000}
