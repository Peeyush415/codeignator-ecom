FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        libicu-dev \
        libonig-dev \
        libsqlite3-dev \
        libzip-dev \
        unzip \
        git \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install intl mbstring zip \
    && a2enmod rewrite \
    && for ext in sqlite3 mysqli pdo_mysql; do \
        php -r "exit(extension_loaded('$ext') ? 0 : 1);" || docker-php-ext-install "$ext"; \
    done

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist --optimize-autoloader

COPY . .

RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf \
    && printf '<Directory /var/www/html/public>\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n' > /etc/apache2/conf-available/ci4-public.conf \
    && a2enconf ci4-public \
    && chown -R www-data:www-data /var/www/html/writable

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
