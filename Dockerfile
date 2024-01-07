# Use an official PHP runtime as a parent image
FROM php:8.2-apache

ENV MYSQL_ROOT_USER=root

# Set the working directory in the container
WORKDIR /var/www/html

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy Apache configuration file allowing .htaccess files
COPY ./docker/apache2 /etc/

# Install Composer
RUN apt-get update && \
    apt-get install -y --no-install-recommends unzip && \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# Copy the rest of the application files
COPY . /var/www/html

# Set file permissions
#RUN chmod -R 755 /var/www/html

# install dependencies
RUN composer install --no-scripts --no-autoloader

# Expose port 80 for web traffic
EXPOSE 80

# Run composer install again to include scripts and autoloader
CMD ["composer", "install"]
