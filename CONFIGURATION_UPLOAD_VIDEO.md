# Configuration pour Résoudre l'Erreur "413 Content Too Large"

L'erreur **413 Content Too Large** se produit lorsqu'on essaie d'uploader une vidéo de démo locale pour un cours. Cette erreur indique que le fichier dépasse les limites configurées sur le serveur.

## Solutions Implémentées

### ✅ 1. Validation Laravel

Une validation a été ajoutée dans `CourseRequest.php` pour :
- Vérifier que le fichier est bien un fichier vidéo
- Limiter la taille à **50 MB** (51200 KB)
- Accepter les formats : MP4, MOV, OGG, QT, FLV, MKV, WEBM

### ✅ 2. Configuration PHP

Le fichier `docker/php/php.ini` a été mis à jour avec :
- `upload_max_filesize = 100M` (fichiers jusqu'à 100 MB)
- `post_max_size = 100M` (requêtes jusqu'à 100 MB)
- `max_execution_time = 300` (5 minutes)
- `max_input_time = 300` (5 minutes)

### ✅ 3. Configuration Apache (.htaccess)

Le fichier `public/.htaccess` a été mis à jour pour augmenter les limites.

## Configuration du Serveur Web

### Pour Nginx

1. **Éditez votre fichier de configuration nginx** (généralement `/etc/nginx/sites-available/votre-site`)

2. **Ajoutez ou modifiez ces directives** :

```nginx
server {
    # Augmenter la taille maximale du body de la requête
    client_max_body_size 100M;
    
    # Augmenter les timeouts
    client_body_timeout 300s;
    client_header_timeout 300s;
    
    # Buffer pour les requêtes
    client_body_buffer_size 128k;
    
    # Timeouts pour PHP-FPM
    fastcgi_read_timeout 300s;
    fastcgi_send_timeout 300s;
    
    location ~ \.php$ {
        # ... autres configurations ...
        fastcgi_read_timeout 300s;
        fastcgi_send_timeout 300s;
    }
}
```

3. **Testez la configuration** :
```bash
sudo nginx -t
```

4. **Rechargez nginx** :
```bash
sudo systemctl reload nginx
# ou
sudo service nginx reload
```

### Pour Apache

1. **Si vous utilisez mod_php** : Le `.htaccess` est déjà configuré

2. **Si vous utilisez PHP-FPM** : Vous devez modifier la configuration PHP-FPM

3. **Vérifiez les limites dans `php.ini`** :
```ini
upload_max_filesize = 100M
post_max_size = 100M
max_execution_time = 300
max_input_time = 300
```

4. **Redémarrez Apache et PHP-FPM** :
```bash
sudo systemctl restart apache2
sudo systemctl restart php8.1-fpm  # Remplacez par votre version PHP
```

## Vérification des Limites

### Vérifier les limites PHP

Créez un fichier `info.php` dans `public/` :

```php
<?php
phpinfo();
```

Puis visitez `https://votresite.com/info.php` et cherchez :
- `upload_max_filesize`
- `post_max_size`
- `max_execution_time`

**⚠️ Supprimez ce fichier après vérification pour des raisons de sécurité !**

### Tester l'Upload

1. Connectez-vous en tant qu'admin/instructeur
2. Allez dans "Créer un cours"
3. Sélectionnez "Local" comme source de vidéo de démo
4. Essayez d'uploader une vidéo de **moins de 50 MB**

## Résolution des Problèmes

### Erreur 413 persiste

1. **Vérifiez la limite nginx** :
   - La directive `client_max_body_size` doit être **supérieure** à la taille de votre fichier
   - Redémarrez nginx après modification

2. **Vérifiez la limite PHP** :
   - `post_max_size` doit être **supérieure ou égale** à `upload_max_filesize`
   - Redémarrez PHP-FPM après modification

3. **Vérifiez les logs** :
   ```bash
   # Nginx
   sudo tail -f /var/log/nginx/error.log
   
   # PHP-FPM
   sudo tail -f /var/log/php8.1-fpm.log
   
   # Laravel
   tail -f storage/logs/laravel.log
   ```

### Le fichier est trop gros

**Recommandation** : Utilisez **YouTube** ou **Vimeo** pour les vidéos de démo :

1. Uploader votre vidéo sur YouTube ou Vimeo
2. Copier l'URL de la vidéo
3. Sélectionner "YouTube" ou "Vimeo" comme source
4. Coller l'URL dans le champ "Video url"

**Avantages** :
- Pas de limite de taille
- Chargement plus rapide pour les utilisateurs
- Pas de consommation de bande passante serveur
- Streaming optimisé

## Limites Recommandées

| Type de Fichier | Taille Maximale | Configuration |
|----------------|-----------------|---------------|
| **Vidéo de démo** | 50 MB | Laravel validation |
| **Vidéo de leçon** | 20 MB | Laravel validation |
| **Images** | 2 MB | Laravel validation |
| **Documents** | 10 MB | Laravel validation |

## Support

Si le problème persiste après avoir suivi ces étapes :

1. Vérifiez les logs du serveur
2. Contactez votre hébergeur pour augmenter les limites
3. Envisagez d'utiliser un service d'hébergement vidéo (YouTube, Vimeo, Cloudflare Stream, etc.)

---

**Note** : Les modifications du `.htaccess` et du `php.ini` ont déjà été appliquées dans le code. Vous devez seulement configurer votre serveur web (nginx ou apache) selon les instructions ci-dessus.
