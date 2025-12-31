FROM php:8.2-fpm

ARG user
ARG uid
ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /var/www

RUN apt update && apt install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    iputils-ping \
    telnet \
    libzip-dev \
    libjpeg-dev \
    libxpm-dev \
    libfreetype6-dev \
    libwebp-dev \
    default-mysql-client \
    cron \
    libcurl4-openssl-dev \
    net-tools

RUN docker-php-ext-configure gd --enable-gd --with-freetype --with-jpeg --with-webp
RUN docker-php-ext-configure pcntl

RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    sockets
RUN docker-php-ext-enable opcache
RUN mkdir -p /var/lib/php/sessions
RUN chown -R www-data:www-data /var/lib/php/sessions
RUN chmod 700 /var/lib/php/sessions
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user

COPY . /var/www/

USER $user
