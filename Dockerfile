FROM php:8.3-apache

# PHP extensions and tools: PDO MySQL for the database, unzip so Composer can install PHPMailer.
RUN apt-get update && apt-get install -y --no-install-recommends unzip \
 && rm -rf /var/lib/apt/lists/* \
 && docker-php-ext-install pdo_mysql \
 && a2enmod rewrite headers
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Production PHP settings: errors are logged, never displayed to users.
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && { echo 'upload_max_filesize=4M'; echo 'post_max_size=8M'; echo 'expose_php=Off'; } > "$PHP_INI_DIR/conf.d/jtams.ini"

# Only /public is reachable from the web; app/, storage/ and vendor/ are outside the document root.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
 && echo 'ServerTokens Prod' >> /etc/apache2/conf-available/security.conf

WORKDIR /var/www/html
COPY composer.json ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
COPY app ./app
COPY public ./public
COPY storage ./storage
RUN chown -R www-data:www-data storage && chmod -R 750 storage
