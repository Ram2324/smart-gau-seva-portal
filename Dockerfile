FROM php:8.2-apache

# System dependencies install karo
RUN apt-get update && apt-get install -y \
    git curl zip unzip \
    libpng-dev libonig-dev libxml2-dev libzip-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd zip

# Apache mod_rewrite enable karo (Laravel ke liye zaroori)
RUN a2enmod rewrite

# Composer install karo
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Working directory set karo
WORKDIR /var/www/html

# Project files copy karo
COPY . .

# Apache ko public/ folder pe point karo
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Composer dependencies install karo
RUN composer install --no-dev --optimize-autoloader

# Permissions set karo
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Port expose karo
EXPOSE 80

# Startup script — migrations chalao aur server start karo
CMD php artisan migrate --force && php artisan storage:link && apache2-foreground