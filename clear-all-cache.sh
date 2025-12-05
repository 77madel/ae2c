#!/bin/bash

# Script pour effacer tous les caches Laravel sur le serveur

echo "🧹 Nettoyage des caches Laravel..."

# Cache de configuration
php artisan config:clear
echo "✅ Cache de configuration effacé"

# Cache de l'application
php artisan cache:clear
echo "✅ Cache de l'application effacé"

# Cache des routes
php artisan route:clear
echo "✅ Cache des routes effacé"

# Cache des vues
php artisan view:clear
echo "✅ Cache des vues effacé"

# Cache des événements
php artisan event:clear
echo "✅ Cache des événements effacé"

# Optimisation (optionnel - pour la production)
# php artisan config:cache
# php artisan route:cache
# php artisan view:cache

echo ""
echo "✨ Tous les caches ont été effacés avec succès !"
echo ""
echo "Pour optimiser les performances en production, exécutez :"
echo "  php artisan config:cache"
echo "  php artisan route:cache"
echo "  php artisan view:cache"






