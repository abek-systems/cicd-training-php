FROM php:8.6-apache
RUN a2enmod rewrite
COPY src /var/www/src
COPY public /var/www/html
RUN printf '<Directory /var/www/html>\nAllowOverride All\nRequire all granted\n</Directory>\n' > /etc/apache2/conf-enabled/training.conf
ARG BUILD_COMMIT=local-uncommitted
ARG BUILD_ID=local
ENV BUILD_COMMIT=$BUILD_COMMIT BUILD_ID=$BUILD_ID
EXPOSE 80
