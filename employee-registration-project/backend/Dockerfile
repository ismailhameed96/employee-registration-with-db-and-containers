FROM ubuntu:24.04

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y \
    apache2 \
    php \
    libapache2-mod-php \
    php-mysql \
    && rm -rf /var/lib/apt/lists/*

RUN echo "log_errors=On" > /etc/php/*/apache2/conf.d/99-errors.ini && echo "error_log=/dev/stderr" >> /etc/php/*/apache2/conf.d/99-errors.ini
COPY db.php /var/www/html/db.php
COPY api.php /var/www/html/api.php

EXPOSE 80

CMD ["apachectl", "-D", "FOREGROUND"]