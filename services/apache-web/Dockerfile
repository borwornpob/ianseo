FROM php:8.2-apache

# Initial package installs
ENV DEBIAN_FRONTEND=noninteractive
RUN apt-get update && apt-get -y upgrade
RUN apt-get update && apt-get install -y \
        supervisor \
        git \
        curl \
        wget \
        unzip

# Setup startup scripts and supervisor settings
COPY ./services/apache-web/src/start-apache2.sh /opt/start-apache2.sh
COPY ./services/apache-web/src/start.sh /opt/start.sh
RUN chmod 755 /opt/*.sh
COPY ./services/apache-web/src/supervisord.conf /etc/supervisor/supervisord.conf
COPY ./services/apache-web/src/supervisord-apache2.conf /etc/supervisor/conf.d/supervisord-apache2.conf

########################################################
# Setup PHP
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions && sync
# Install IANSEO php plugins
RUN apt install -y imagemagick
RUN install-php-extensions mbstring gd curl mysqli xml zip imagick intl
# Optional PHP INFO to be used for checking settings (Comment out COPY if not needed)
COPY --chown=www-data:www-data ./services/apache-web/src/info.php /var/www/html/info.php
# Configure PHP settings
RUN cp /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini
RUN sed -i 's/upload_max_filesize = 2M/upload_max_filesize = 16M/g' /usr/local/etc/php/php.ini
RUN sed -i 's/max_execution_time = 30/max_execution_time = 120/g' /usr/local/etc/php/php.ini
RUN sed -i 's/post_max_size = 8M/post_max_size = 16M/g' /usr/local/etc/php/php.ini

# Config for default apache website
COPY ./services/apache-web/src/apache_default /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

########################################################
# Setup IANSEO - Copy directly to web root
# Cache bust: v4 - Protected Thai fonts from update deletion
COPY --chown=www-data:www-data ./Ianseo_20250210 /var/www/html/ianseo
RUN chmod -R 755 /var/www/html/ianseo

########################################################
##Cleanup
RUN apt-get -y autoremove && apt-get clean all

EXPOSE 80

# Start services via supervisord
CMD ["/opt/start.sh"]
