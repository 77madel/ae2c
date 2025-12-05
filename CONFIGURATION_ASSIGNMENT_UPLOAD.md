# Configuration pour la Soumission de Devoirs (Assignments)

## Problème Résolu

L'erreur lors de la soumission de fichiers de devoir par les étudiants a été corrigée en ajoutant :
- ✅ Validation de taille de fichier (50 MB maximum par fichier)
- ✅ Validation de type de fichier (formats autorisés)
- ✅ Gestion d'erreurs améliorée avec logs
- ✅ Affichage des limites dans le formulaire

## Modifications Effectuées

### 1. Validation dans ExamRepository (`ExamRepository.php`)

**Ajout de la validation pour les fichiers de devoir** :
```php
'source' => 'required|array',
'source.*' => 'required|file|mimes:pdf,txt,csv,zip,doc,docx,xls,xlsx,ppt,pptx,odt,ods,odp|max:51200' // 50 MB max
```

### 2. Formats de Fichiers Autorisés (`AssignmentRepository.php`)

**Formats supportés** :
- Documents : PDF, DOC, DOCX, TXT, ODT
- Feuilles de calcul : XLS, XLSX, CSV, ODS
- Présentations : PPT, PPTX, ODP
- Archives : ZIP

### 3. Amélioration de la Validation (`AssignmentRepository.php`)

**Vérifications ajoutées** :
- Vérification que le fichier est valide (`isValid()`)
- Vérification de l'extension (case-insensitive)
- Gestion d'erreurs avec logs détaillés

### 4. Formulaire Amélioré (`assignment/index.blade.php`)

**Améliorations** :
- Attribut `accept` pour filtrer les fichiers
- Attribut `multiple` pour permettre plusieurs fichiers
- Message indiquant les formats acceptés et la limite de taille (50 MB)

## Limites Configurées

| Type de Limite | Valeur |
|----------------|--------|
| **Taille max par fichier** | 50 MB (51200 KB) |
| **Taille max PHP** | 100 MB (`upload_max_filesize`) |
| **Taille max requête** | 100 MB (`post_max_size`) |

## Vérification des Configurations

### 1. Configuration PHP

Vérifiez que votre `php.ini` contient :
```ini
upload_max_filesize = 100M
post_max_size = 100M
max_execution_time = 300
max_input_time = 300
```

### 2. Configuration Nginx

Si vous utilisez Nginx, ajoutez dans votre configuration :
```nginx
client_max_body_size 100M;
client_body_timeout 300s;
```

### 3. Configuration Apache

Si vous utilisez Apache avec mod_php, le `.htaccess` est déjà configuré :
```apache
php_value upload_max_filesize 64M
php_value post_max_size 64M
php_value max_execution_time 300
php_value max_input_time 300
```

## Utilisation pour les Étudiants

### Comment Soumettre un Devoir :

1. **Accéder au devoir** : Dans le cours, cliquer sur la leçon de type "Devoir"

2. **Voir les instructions** :
   - Description du devoir
   - Date limite de soumission
   - Formats acceptés
   - Taille maximale (50 MB par fichier)

3. **Soumettre les fichiers** :
   - Cliquer sur "Choisir des fichiers"
   - Sélectionner un ou plusieurs fichiers (formats autorisés)
   - Chaque fichier ne doit pas dépasser 50 MB

4. **Soumettre** :
   - Cliquer sur "Submit" ou "Soumettre"
   - Attendre la confirmation de soumission
   - Les fichiers sont enregistrés automatiquement

### Formats Acceptés

- **Documents** : PDF, DOC, DOCX, TXT, ODT
- **Feuilles de calcul** : XLS, XLSX, CSV, ODS
- **Présentations** : PPT, PPTX, ODP
- **Archives** : ZIP

## Résolution des Problèmes

### Erreur "413 Content Too Large"

Si vous obtenez cette erreur :

1. **Vérifiez la taille du fichier** :
   - Chaque fichier ne doit pas dépasser 50 MB
   - Utilisez la compression si nécessaire (ZIP)

2. **Vérifiez la configuration du serveur** :
   - Nginx : `client_max_body_size` doit être ≥ 100M
   - Apache : `upload_max_filesize` et `post_max_size` doivent être ≥ 100M

3. **Vérifiez les logs** :
   ```bash
   # Laravel
   tail -f storage/logs/laravel.log
   
   # Nginx
   sudo tail -f /var/log/nginx/error.log
   
   # PHP-FPM
   sudo tail -f /var/log/php8.1-fpm.log
   ```

### Fichier Rejeté (Extension Non Autorisée)

Si un fichier est rejeté :

1. **Vérifiez le format** :
   - Le format doit être dans la liste des formats autorisés
   - Les formats sont case-insensitive

2. **Solution** :
   - Convertir le fichier vers un format autorisé
   - Ou compresser dans un ZIP

### Fichier Non Enregistré

Si le fichier n'est pas enregistré :

1. **Vérifiez les permissions** :
   ```bash
   # Vérifier les permissions du dossier
   ls -la storage/app/public/lms/courses/topics/assignments/
   
   # Donner les permissions nécessaires
   chmod -R 755 storage/app/public/lms/courses/topics/assignments/
   chown -R www-data:www-data storage/app/public/lms/courses/topics/assignments/
   ```

2. **Vérifiez l'espace disque** :
   ```bash
   df -h
   ```

3. **Vérifiez les logs Laravel** :
   ```bash
   tail -f storage/logs/laravel.log
   ```
   Les logs indiquent maintenant précisément où l'erreur se produit.

## Support

Si le problème persiste après avoir suivi ces étapes :

1. Consultez les logs Laravel pour les détails de l'erreur
2. Vérifiez que toutes les configurations sont appliquées
3. Contactez votre hébergeur si nécessaire pour augmenter les limites

---

**Note** : Les modifications ont été appliquées dans le code. Vous devez seulement vous assurer que la configuration de votre serveur web (nginx ou apache) est correcte selon les instructions ci-dessus.
