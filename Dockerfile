FROM php:8.2-apache

# Installation des dépendances système et de l'extension PostgreSQL (pdo_pgsql)
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Copie des fichiers du projet vers le dossier web d'Apache
COPY . /var/www/html/

# Droits de lecture sur les fichiers
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80