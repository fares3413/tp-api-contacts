FROM php:8.4-apache
RUN apt-get update && apt-get install -y --no-install-recommends git libpq-dev libsqlite3-dev unzip && docker-php-ext-install pdo_pgsql pdo_sqlite && a2enmod rewrite && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-interaction --prefer-dist --optimize-autoloader
RUN chown -R www-data:www-data var
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
COPY docker/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint
ENTRYPOINT ["entrypoint"]
CMD ["apache2-foreground"]
