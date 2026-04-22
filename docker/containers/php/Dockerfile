FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    unzip \
    wget \
    zip \
    git \
    libcurl4-openssl-dev

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions \
    zip \
    bcmath \
    gd \
    opcache \
    pdo_mysql \
    curl

ARG vendorsFolder
WORKDIR $vendorsFolder

COPY composer.json composer.json
RUN composer config --no-plugins allow-plugins.yiisoft/yii2-composer true
RUN composer install

ARG projectDir
WORKDIR $projectDir