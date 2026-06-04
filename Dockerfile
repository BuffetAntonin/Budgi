FROM ubuntu:22.04

# Empêche les invites interactives (comme tzdata)
ENV DEBIAN_FRONTEND=noninteractive

# Met à jour et installe Apache + PHP + extensions + CURL
RUN apt-get update && \
    apt-get install -y apache2 php libapache2-mod-php \
    php-mysql php-xml php-mbstring php-curl php-zip php-bcmath php-tokenizer php-json php-common unzip git tzdata curl && \
    rm -rf /var/lib/apt/lists/*

# Télécharger et installer Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Active mod_rewrite pour Laravel
RUN a2enmod rewrite
# Autorise la lecture des fichiers .htaccess pour le routage Laravel
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Configure Apache pour que Laravel serve le dossier public/
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier et rendre exécutable le script de démarrage
COPY entrypoint.sh /entrypoint.sh

# Cette ligne supprime tous les caractères invisibles de Windows (CRLF) !
RUN sed -i 's/\r$//' /entrypoint.sh

RUN chmod +x /entrypoint.sh

# Exposer le port 80
EXPOSE 80

# Lancer le script de démarrage (qui lance Apache à la fin)
CMD ["/entrypoint.sh"]