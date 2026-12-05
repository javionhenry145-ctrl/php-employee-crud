# ---------------------------------------------------------------------------
# Employee Directory - production container
# ---------------------------------------------------------------------------
FROM php:8.3-apache

# Install the PDO MySQL driver and enable the Apache modules used by the app.
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers expires deflate

# Serve only the public directory; application code stays outside the docroot.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri \
    -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf \
    && printf 'ServerName localhost\n' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

COPY --chown=www-data:www-data . /var/www/html

WORKDIR /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]
