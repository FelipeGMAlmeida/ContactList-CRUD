FROM php:8.2-apache

# Habilita módulos do Apache se necessário (ex: reescrita de URL)
RUN a2enmod rewrite

# Instala extensões do PHP (exemplo: mysqli para banco de dados)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Define o diretório de trabalho padrão
WORKDIR /var/www/html