FROM php:8.2-fpm-bookworm

ARG WWWUSER=1000
ARG WWWGROUP=1000

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git curl unzip ca-certificates \
        libpq-dev libicu-dev libonig-dev libzip-dev libxml2-dev \
        nodejs npm \
    && docker-php-ext-install -j$(nproc) \
        pdo pdo_pgsql pgsql intl mbstring zip bcmath opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN groupadd --force -g ${WWWGROUP} sail \
    && useradd -ms /bin/bash --no-user-group -g ${WWWGROUP} -u ${WWWUSER} sail

WORKDIR /var/www/html

COPY --chown=sail:sail . /var/www/html

USER sail

EXPOSE 9000
CMD ["php-fpm"]
