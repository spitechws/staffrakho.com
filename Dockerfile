# syntax=docker/dockerfile:1

###########################
# Stage 1: Composer for dependency installation
###########################
FROM composer:2.7 AS composer-stage

###########################
# Stage 2: Base PHP image with extensions
###########################
FROM php:8.3-fpm AS base

# Set working directory
WORKDIR /var/www

# Install system dependencies and PHP extensions in optimized layers
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpng-dev \
        libjpeg-dev \
        libfreetype6-dev \
        libzip-dev \
        libonig-dev \
        libxml2-dev \
        curl \
        git \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# Copy Composer from composer stage
COPY --from=composer-stage /usr/bin/composer /usr/bin/composer

###########################
# Stage 3: Install dependencies (better caching)
###########################
FROM base AS dependencies

# Copy only dependency files first for better Docker layer caching
COPY composer.json composer.lock* ./

# Copy required files for autoload (referenced in composer.json)
COPY app/Helpers/AppHelper.php ./app/Helpers/AppHelper.php
COPY constants.php ./constants.php

# Install PHP dependencies
# Note: Remove --no-dev if you need dev dependencies for development
# Using --no-scripts to skip post-install scripts (artisan commands) until all files are copied
RUN composer install \
        --no-interaction \
        --prefer-dist \
        --optimize-autoloader \
        --no-dev \
        --no-scripts \
    && composer clear-cache

###########################
# Stage 4: Production image
###########################
FROM base AS production

# Copy installed dependencies from dependencies stage
COPY --from=dependencies /var/www/vendor ./vendor

# Copy application files with proper ownership
COPY --chown=www-data:www-data . .

# Set build-time environment variables to prevent database connection during build
# These are only used during build, runtime env vars come from docker-compose/.env.production
ENV APP_ENV=local
ENV DB_CONNECTION=sqlite
ENV DB_DATABASE=/tmp/build.db

# Create a minimal .env file for build-time to prevent database connection errors
# This will be overridden by .env.production at runtime via docker-compose
RUN echo "APP_ENV=local" > .env && \
    echo "DB_CONNECTION=sqlite" >> .env && \
    echo "DB_DATABASE=/tmp/build.db" >> .env

# Run composer dump-autoload (autoloader already optimized in dependencies stage)
# Skip scripts to avoid package:discover which tries to connect to database
# package:discover will run automatically on first container start with proper DB config
RUN composer dump-autoload --optimize --no-interaction --no-scripts

# Set proper permissions for Laravel directories
RUN chmod -R 755 storage bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Switch to non-root user for better security
USER www-data

# Expose PHP-FPM port (nginx will proxy to this)
EXPOSE 9000

# Health check for PHP-FPM (checks if process is running)
HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD ps aux | grep -q '[p]hp-fpm: master process' || exit 1

# Start PHP-FPM (nginx will handle HTTP requests on port 80/8000)
CMD ["php-fpm"]
