FROM php:8.4-cli

# Extension MySQL pour PHP, et unzip pour que Composer décompresse les paquets
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

CMD ["sh", "docker/start.sh"]
