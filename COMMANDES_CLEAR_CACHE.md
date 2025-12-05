# Commandes pour Effacer les Caches Laravel

## Commandes Individuelles

### Sur le serveur Linux/Mac (SSH)

```bash
# Cache de configuration
php artisan config:clear

# Cache de l'application
php artisan cache:clear

# Cache des routes
php artisan route:clear

# Cache des vues (Blade)
php artisan view:clear

# Cache des événements
php artisan event:clear
```

### En Une Seule Commande (Toutes les commandes)

```bash
php artisan config:clear && php artisan cache:clear && php artisan route:clear && php artisan view:clear && php artisan event:clear
```

### Sur Windows (PowerShell/CMD)

```cmd
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan event:clear
```

## Script Automatique

### Option 1 : Utiliser le script fourni

Sur Linux/Mac :
```bash
chmod +x clear-all-cache.sh
./clear-all-cache.sh
```

Sur Windows :
```cmd
clear-all-cache.bat
```

### Option 2 : Créer un alias (Linux/Mac)

Ajoutez cette ligne à votre `~/.bashrc` ou `~/.zshrc` :

```bash
alias clear-cache='php artisan config:clear && php artisan cache:clear && php artisan route:clear && php artisan view:clear && php artisan event:clear'
```

Puis rechargez votre shell :
```bash
source ~/.bashrc
# ou
source ~/.zshrc
```

Maintenant vous pouvez simplement taper :
```bash
clear-cache
```

## Après Effacement (Production)

En **production**, après avoir effacé les caches, vous devriez les **régénérer** pour de meilleures performances :

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Autres Commandes Utiles

### Vider le cache Opcache (si activé)

Si vous utilisez PHP-FPM avec Opcache, vous devrez peut-être redémarrer PHP-FPM :

```bash
sudo systemctl restart php8.1-fpm
# ou selon votre version PHP
sudo systemctl restart php-fpm
```

### Vider le cache du navigateur

Après les modifications, les utilisateurs devront vider le cache de leur navigateur ou faire un hard refresh :
- **Chrome/Firefox** : `Ctrl + Shift + R` (Windows) ou `Cmd + Shift + R` (Mac)
- **Ou** : Ouvrir les outils de développement (F12) → Clic droit sur le bouton de rafraîchissement → "Vider le cache et actualiser"

## Quand Effacer les Caches

Effacez les caches quand vous :

1. ✅ **Modifiez les fichiers de configuration** (`config/*.php`)
2. ✅ **Modifiez les routes** (`routes/*.php`)
3. ✅ **Modifiez les vues Blade** (`.blade.php`)
4. ✅ **Modifiez les classes d'événements** ou listeners
5. ✅ **Mettez à jour le code** (déploiement)
6. ✅ **Modifiez les providers** ou services

## Vérification

Pour vérifier que les caches ont été effacés, vous pouvez vérifier les dossiers :

```bash
# Vérifier les fichiers de cache
ls -la bootstrap/cache/
ls -la storage/framework/cache/
ls -la storage/framework/views/
```

Ces dossiers devraient être **vides** ou contenir uniquement des fichiers `.gitkeep`.

## Attention ⚠️

En **production**, après avoir effacé les caches, **régénérez-les immédiatement** pour éviter les problèmes de performances :

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Ces commandes optimisent les performances en créant des versions compilées des fichiers.

## Dépannage

Si vous obtenez des erreurs après avoir effacé les caches :

1. **Vérifiez les permissions** :
   ```bash
   chmod -R 775 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

2. **Vérifiez l'espace disque** :
   ```bash
   df -h
   ```

3. **Vérifiez les logs** :
   ```bash
   tail -f storage/logs/laravel.log
   ```






