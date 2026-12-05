FROM php:8.4-cli

RUN apt-get update && apt-get install -y git unzip libzip-dev libsqlite3-dev \
    && docker-php-ext-install zip pdo pdo_sqlite pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN git config --global --add safe.directory /var/www/html \
    && composer install --no-dev --no-interaction --no-scripts --ignore-platform-reqs --optimize-autoloader \
    && php artisan package:discover --ansi || true

RUN mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache \
    && touch database/database.sqlite \
    && chmod -R 777 storage bootstrap/cache database

RUN printf "upload_max_filesize=12M\npost_max_size=12M\nmemory_limit=256M\n" > /usr/local/etc/php/conf.d/uploads.ini

EXPOSE 3000

CMD ["sh", "-c", "php artisan config:cache || true; php artisan route:cache || true; php artisan view:cache || true; php artisan migrate --force || true; php artisan storage:link || true; exec php -S 0.0.0.0:${PORT:-3000} -t public"]