# Use the official PHP 8.2 image with Apache
FROM php:8.2-apache

# Install and enable the mysqli extension for MySQL database connectivity
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copy the application files into Apache's web root
# Note: If your files are inside a "final project" subfolder in your repo, change "." to ["final project/", "/var/www/html/"]
COPY . /var/www/html/

# Set the working directory
WORKDIR /var/www/html

# Make home.html the default landing page when visiting the root URL
RUN echo "DirectoryIndex home.html index.php index.html" >> /etc/apache2/apache2.conf

# Set proper ownership and permissions for Apache
RUN chown -R www-data:www-data /var/www/html

# Expose port 80 for HTTP web traffic
EXPOSE 80

# Start Apache in the foreground
CMD ["apache2-foreground"]
