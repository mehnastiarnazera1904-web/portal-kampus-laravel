
FROM php:8.4-cli

# Install kebutuhan sistem dan driver PostgreSQL
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpq-dev \
    && docker-php-ext-install zip pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Folder aplikasi
WORKDIR /var/www/html

# Copy source Laravel
COPY . .

# Install dependency Laravel
RUN composer install \
    --no-dev \
    --no-interaction \
    --optimize-autoloader

# Siapkan folder Laravel
RUN mkdir -p \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache \
    storage/framework/testing \
    bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Konfigurasi upload PHP
RUN printf "upload_max_filesize=12M\npost_max_size=12M\nmemory_limit=256M\n" \
    > /usr/local/etc/php/conf.d/uploads.ini

# Port aplikasi
EXPOSE 8080

# Jalankan Laravel di port Railway
CMD ["sh", "-c", "php artisan storage:link || true; exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"]
