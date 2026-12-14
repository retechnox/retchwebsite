FROM php:8.1-apache

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions including OPcache for fast PHP execution and lower CPU
RUN docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install pdo_mysql mysqli mbstring exif pcntl bcmath gd opcache

# Configure OPcache, realpath cache, and upload limits (tuned for 512MB Render free tier)
RUN printf "upload_max_filesize = 16M\npost_max_size = 20M\nmemory_limit = 128M\nrealpath_cache_size = 2048K\nrealpath_cache_ttl = 600\n" > /usr/local/etc/php/conf.d/uploads.ini \
    && printf "opcache.enable=1\nopcache.enable_cli=0\nopcache.memory_consumption=64\nopcache.interned_strings_buffer=8\nopcache.max_accelerated_files=1000\nopcache.validate_timestamps=0\nopcache.save_comments=0\n" > /usr/local/etc/php/conf.d/opcache.ini

# Enable Apache modules, cap mpm_prefork workers for 512MB RAM, and allow .htaccess rules
RUN a2enmod rewrite expires headers deflate \
    && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && printf "<IfModule mpm_prefork_module>\n\tStartServers 2\n\tMinSpareServers 1\n\tMaxSpareServers 3\n\tMaxRequestWorkers 12\n\tMaxConnectionsPerChild 400\n</IfModule>\n" > /etc/apache2/mods-available/mpm_prefork.conf

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html

# Expose port 80
EXPOSE 80

# Start Apache server
CMD ["apache2-foreground"]