FROM node:22 AS assets
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM php:8.4-apache
RUN apt-get update && apt-get install -y git unzip && rm -rf /var/lib/apt/lists/* \
 && a2enmod rewrite \
 && sed -i 's!/var/www/html!/var/www/html/public!' /etc/apache2/sites-available/000-default.conf \
 && sed -i 's/80/10000/' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build public/build
RUN composer install --no-dev --optimize-autoloader --no-interaction \
 && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 10000
