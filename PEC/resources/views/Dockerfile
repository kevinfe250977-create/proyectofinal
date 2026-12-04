# --- Etapa 1: Compilación de assets (Vite / Tailwind / JS) ---
FROM node:20-alpine AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

# --- Etapa 2: Entorno PHP-FPM para producción ---
FROM php:8.3-fpm-alpine

WORKDIR /var/www/html

# Instalar dependencias del sistema y extensiones PHP necesarias para Laravel
RUN apk add --no-cache \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache

# Obtener Composer desde su imagen oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copiar todo el código del proyecto
COPY . .

# Copiar los assets compilados desde la etapa 1
COPY --from=frontend /app/public/build ./public/build

# Instalar dependencias de PHP sin paquetes de desarrollo y optimizar autoload
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Asignar permisos correctos al usuario del servidor web (www-data)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Cambiar al usuario sin privilegios de root
USER www-data

EXPOSE 9000

CMD ["php-fpm"]