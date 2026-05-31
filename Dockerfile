FROM php:8.3-apache

# Aktifkan mod_rewrite (untuk RewriteEngine di .htaccess)
RUN a2enmod rewrite

# Izinkan .htaccess dibaca (AllowOverride All) di folder web
RUN sed -ri 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
