FROM php:7.4-fpm

ARG user
ARG uid

# Use the default production configuration
RUN mv $PHP_INI_DIR/php.ini-production $PHP_INI_DIR/php.ini

RUN apt-get update && \
    apt-get install -y --no-install-recommends libssl-dev zlib1g-dev curl git unzip netcat libxml2-dev libpq-dev libzip-dev && \
    pecl install apcu && \
    echo "extension=apcu.so" >> $PHP_INI_DIR/php.ini && \

    pecl install mongodb-1.10.0alpha1 && \
    echo "extension=mongodb.so" >> $PHP_INI_DIR/php.ini && \
    #docker-php-ext-configure apcu && \
    #docker-php-ext-configure pdo_mysql && \
    docker-php-ext-install -j$(nproc) zip opcache intl pdo_mysql && \
    docker-php-ext-enable apcu pdo_mysql sodium mongodb && \
    apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

COPY --from=composer /usr/bin/composer /usr/bin/composer

RUN useradd -G www-data,root -u $uid -d /home/$user $user

RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user

RUN chown -R www-data:www-data /var/www

WORKDIR /var/www

CMD composer i -o ; php-fpm

EXPOSE 9000

USER $user