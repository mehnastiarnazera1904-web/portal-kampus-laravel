FROM dunglas/frankenphp:1-php8.4

RUN install-php-extensions zip pdo pdo_sqlite pdo_mysql

WORKDIR /app

COPY . .

RUN git config --global --add safe.directory /app \
    && composer install --no-dev --no-interaction --no-scripts --ignore-platform-reqs --optimize-autoloader \
    && php artisan package:discover --ansi || true

RUN mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache \
    && touch database/database.sqlite \
    && chmod -R 777 storage bootstrap/cache database

RUN printf "upload_max_filesize=12M\npost_max_size=12M\nmemory_limit=256M\n" > /usr/local/etc/php/conf.d/uploads.ini

ENV SERVER_NAME=:3000
ENV FRANKENPHP_CONFIG="worker ./public/index.php"

EXPOSE 3000

CMD ["sh", "-c", "php artisan config:cache || true; php artisan route:cache || true; php artisan view:cache || true; php artisan migrate --force || true; php artisan storage:link || true; exec frankenphp run --config /etc/caddy/Caddyfile"]