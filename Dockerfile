# Image untuk demo online di Render (PHP 8.4 + Apache, SQLite).
FROM php:8.4-apache

# Paket yang dibutuhkan Composer untuk mengunduh dependensi.
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Document root diarahkan ke folder public agar file lain (.env, database) tidak bisa diakses.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
# AllowOverride All supaya public/.htaccess bawaan Laravel (rewrite ke index.php) aktif.
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
    && sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && a2enmod rewrite

WORKDIR /var/www/html

# Install dependensi dulu (lebih cepat saat build ulang), lalu salin kode.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist --no-autoloader

COPY . .
RUN composer dump-autoload --no-dev --optimize \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod +x docker/start.sh

# Batasi proses Apache agar muat di RAM kecil (paket gratis 256-512 MB).
RUN printf '<IfModule mpm_prefork_module>\n  StartServers 2\n  MinSpareServers 1\n  MaxSpareServers 3\n  MaxRequestWorkers 6\n</IfModule>\n' > /etc/apache2/conf-available/low-memory.conf \
    && a2enconf low-memory

EXPOSE 80
CMD ["docker/start.sh"]
