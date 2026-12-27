ARG PHP_VERSION=_mandatory_
FROM php:${PHP_VERSION}-apache

COPY python-cgi.conf /etc/apache2/conf-available/python-cgi.conf

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

RUN apt update && apt install -y python3 \
    && install-php-extensions mysqli exif gd intl mbstring \
    && a2enmod rewrite headers cgi \
    && a2enconf python-cgi \
    && apt clean \
    && apt autoremove -y \
    && rm -rf /var/lib/apt/lists/*

COPY php-overrides.ini /usr/local/etc/php/conf.d/php-overrides.ini