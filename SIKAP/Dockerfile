# Menggunakan image resmi PHP 8.3 dengan Apache
FROM php:8.3-apache

# Mengaktifkan mod_rewrite Apache (wajib untuk Laravel/CodeIgniter/routing modern)
RUN a2enmod rewrite

# Instalasi dependensi sistem & ekstensi PHP yang umum dipakai
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_mysql mysqli mbstring zip exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Menyalin Composer resmi langsung dari image Composer terbaru
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Mengatur direktori kerja di dalam container
WORKDIR /var/www/html

# Menyalin seluruh file project dari GitHub/lokal ke container
COPY . /var/www/html

# Menginstal dependensi PHP langsung di lingkungan PHP 8.3 (abaikan jika tidak pakai Composer)
RUN if [ -f "composer.json" ]; then composer install --no-dev --optimize-autoloader; fi

# Mengatur hak akses folder agar web server bisa menulis cache/upload
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

# Membuka port 80 untuk akses HTTP
EXPOSE 80
