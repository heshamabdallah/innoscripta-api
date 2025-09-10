# Use the official PHP 8.2 FPM image as the build stage
FROM php:8.2-fpm AS build-stage

# Env variables
ENV USER=innoscripta
ENV USER_UID=1000

# Install dependencies
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    zip \
    unzip \
    git \
    curl \
    libxml2-dev \
    libonig-dev \
    libcurl4-openssl-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libssl-dev \
    libzip-dev \
    libicu-dev \
    libgmp-dev \
    mariadb-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql zip mbstring exif pcntl bcmath gd curl intl xml gmp

# Install PECL extensions
RUN pecl install redis && docker-php-ext-enable redis

# Create and set the working directory
WORKDIR /app

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy the PHP FPM config
COPY deployment/local/www.conf /usr/local/etc/php-fpm.d/www.conf
RUN chown root:root /usr/local/etc/php-fpm.d/www.conf && \
    chmod 644 /usr/local/etc/php-fpm.d/www.conf

# Create system user to run Composer and Artisan Commands
RUN useradd -G www-data,root -u $USER_UID -d /home/$USER $USER
RUN mkdir -p /home/$USER/.composer && \
    chown -R $USER:$USER /home/$USER

# Copy existing application directory contents
COPY . .

# Set restrictive permissions for the entire application directory
RUN chown -R $USER:www-data /app
RUN chmod -R 750 /app

# Set permissions for Laravel directories
RUN chown -R $USER:www-data /app/storage /app/bootstrap/cache
RUN chmod -R 775 /app/storage /app/bootstrap/cache

# Check if the .env file exists, if not copy .env.example to .env
RUN if [ ! -f .env ]; then \
    cp .env.example .env; \
    fi

# Change current user to www
USER $USER

# Run the startup script
CMD ["php-fpm"]
