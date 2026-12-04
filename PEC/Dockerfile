# --- Etapa 1: Compilación de assets con Node.js ---
FROM node:20-alpine AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm install

COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

# --- Etapa 2: Producción Laravel (Nginx + PHP-FPM) ---
FROM php:8.3-fpm-alpine

WORKDIR /var/www/html

# Instalar Nginx, dependencias y extensiones de PHP (PostgreSQL y MySQL)
RUN apk add --no-cache \
    nginx \
    postgresql-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_pgsql \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache

# Obtener Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copiar el proyecto y los assets compilados desde Node.js
COPY . .
COPY --from=frontend /app/public/build ./public/build

# Instalar dependencias de Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Crear configuración de Nginx directamente dentro del contenedor
RUN printf 'server {\n\
    listen 10000;\n\
    server_name _;\n\
    root /var/www/html/public;\n\
    index index.php;\n\
    charset utf-8;\n\
    location / {\n\
        try_files $uri $uri/ /index.php?$query_string;\n\
    }\n\
    location ~ \\.php$ {\n\
        fastcgi_pass 127.0.0.1:9000;\n\
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;\n\
        include fastcgi_params;\n\
    }\n\
    location ~ /\\.(?!well-known).* {\n\
        deny all;\n\
    }\n\
}\n' > /etc/nginx/http.d/default.conf

# Crear script de arranque directamente dentro del contenedor
RUN printf '#!/bin/sh\n\
set -e\n\
if [ -n "$PORT" ]; then\n\
    sed -i "s/listen 10000;/listen $PORT;/g" /etc/nginx/http.d/default.conf\n\
fi\n\
php artisan config:cache\n\
php artisan route:cache\n\
php artisan view:cache\n\
php artisan migrate --force\n\
php-fpm -D\n\
nginx -g "daemon off;"\n' > /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

# Permisos para Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 10000

CMD ["/usr/local/bin/entrypoint.sh"]