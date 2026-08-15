FROM php:8.2-apache

# System dependencies install karo
RUN apt-get update && apt-get install -y \
    git curl zip unzip \
    libpng-dev libonig-dev libxml2-dev libzip-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd zip

# Node.js install karo (npm build ke liye)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Apache mod_rewrite enable karo
RUN a2enmod rewrite

# Composer install karo
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Composer dependencies install karo
RUN composer install --no-dev --optimize-autoloader

# NPM dependencies install karo aur build karo
RUN npm install
RUN npm run build
RUN npm run dev


# Permissions set karo
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80

CMD php artisan migrate --force && php artisan storage:link && apache2-foreground