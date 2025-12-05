FROM php:8.3.10-fpm

WORKDIR /var/www/app

COPY php-fpm/default.ini /usr/local/etc/php/conf.d/default.ini
COPY php-fpm/www.conf /usr/local/etc/php-fpm.d/www.conf

RUN apt-get update \
    && apt-get upgrade -y \
    && apt-get install apt-utils -y \
    && apt-get install -y \
        git \
        zip \
        vim \
        libzip-dev \
        libgmp-dev \
        libffi-dev \
        libssl-dev \
        libpq-dev \
        librabbitmq-dev \
        libssh-dev \
        libzip-dev \
        unzip \
        wget \
        ghostscript \
        libjpeg-dev \
        libpng-dev \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        bcmath \
        sockets \
        pdo_pgsql \
        pdo_mysql \
        pcntl \
        zip \
        gmp \
        ffi \
        gd

RUN docker-php-source delete \
    && apt-get autoremove --purge -y && apt-get autoclean -y && apt-get clean -y

RUN wget https://raw.githubusercontent.com/mlocati/docker-php-extension-installer/master/install-php-extensions \
    && chmod u+x ./install-php-extensions \
    && ./install-php-extensions xdebug-stable redis amqp

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/bin --filename=composer --quiet --version=2.6.6

ENV COMPOSER_ALLOW_SUPERUSER 1

RUN apt-get clean; rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* /usr/share/doc/*

WORKDIR /var/www/app
