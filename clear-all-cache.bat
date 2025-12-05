@echo off
REM Script pour effacer tous les caches Laravel sur Windows

echo 🧹 Nettoyage des caches Laravel...

REM Cache de configuration
php artisan config:clear
echo ✅ Cache de configuration effacé

REM Cache de l'application
php artisan cache:clear
echo ✅ Cache de l'application effacé

REM Cache des routes
php artisan route:clear
echo ✅ Cache des routes effacé

REM Cache des vues
php artisan view:clear
echo ✅ Cache des vues effacé

REM Cache des événements
php artisan event:clear
echo ✅ Cache des événements effacé

echo.
echo ✨ Tous les caches ont été effacés avec succès !
echo.
echo Pour optimiser les performances en production, exécutez :
echo   php artisan config:cache
echo   php artisan route:cache
echo   php artisan view:cache

pause






