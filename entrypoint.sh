#!/bin/bash

# Aller dans le dossier Laravel
cd /var/www/html

# 1. Installer les dépendances PHP si le dossier vendor est absent
if [ ! -d "vendor" ]; then
    echo ">>> Installation des dépendances (composer install)..."
    composer install --no-interaction
fi

# 2. Générer la clé d'app si elle n'est pas définie dans .env
if grep -q "APP_KEY=$" .env 2>/dev/null || ! grep -q "APP_KEY=" .env 2>/dev/null; then
    echo ">>> Génération de la clé d'application..."
    php artisan key:generate --force
fi

# 3. Lancer les migrations (crée les tables si elles n'existent pas)
echo ">>> Lancement des migrations..."
#php artisan migrate --force

# 4. Démarrer Apache
echo ">>> Démarrage d'Apache..."
apachectl -D FOREGROUND
