# Stage 1: Builder - Menginstal dependensi dan membangun aset
FROM php:8.1-fpm as builder

# Set working directory
WORKDIR /var/www/html

# Instalasi library sistem yang dibutuhkan untuk ekstensi PHP
RUN apt-get update && apt-get install -y 
    build-essential 
    libpng-dev 
    libjpeg62-turbo-dev 
    libfreetype6-dev 
    locales 
    zip 
    jpegoptim optipng pngquant gifsicle 
    vim 
    unzip 
    git 
    curl 
    libonig-dev 
    libxml2-dev 
    libzip-dev

# Instalasi ekstensi PHP yang dibutuhkan Laravel
RUN docker-php-ext-install mbstring exif pcntl bcmath gd zip

# Instalasi Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Instalasi Node.js dan npm
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash -
RUN apt-get install -y nodejs

# Salin file-file dependensi
COPY composer.json composer.lock ./
COPY package.json package-lock.json ./

# Instal dependensi Composer (tanpa skrip untuk caching yang lebih baik)
RUN composer install --no-interaction --no-plugins --no-scripts --prefer-dist --optimize-autoloader

# Instal dependensi NPM
RUN npm install

# Salin sisa kode aplikasi
COPY . .

# Jalankan build process
RUN npm run build
RUN composer dump-autoload --optimize
RUN php artisan config:cache
RUN php artisan route:cache
RUN php artisan view:cache

# Atur kepemilikan file agar sesuai dengan user server web
RUN chown -R www-data:www-data storage bootstrap/cache

# ---
# Stage 2: Production Image - Menggunakan server Apache
FROM php:8.1-apache

# Set working directory
WORKDIR /var/www/html

# Salin file aplikasi yang sudah di-build dari stage builder
COPY --from=builder /var/www/html .

# Konfigurasi Apache untuk menunjuk ke direktori public Laravel
COPY <<EOF /etc/apache2/sites-available/000-default.conf
<VirtualHost *:80>
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

# Aktifkan mod_rewrite Apache untuk URL yang bersih
RUN a2enmod rewrite

# Atur kepemilikan file sekali lagi di environment produksi
RUN chown -R www-data:www-data storage bootstrap/cache

# Expose port 80 untuk traffic web
EXPOSE 80
