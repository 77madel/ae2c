# 🐳 Guide Docker MyLuc

## Prérequis
- Docker Desktop installé sur Windows
- Au moins 4GB RAM disponible pour Docker

## 🚀 Démarrage rapide

### 1. Préparer l'environnement

```bash
# Copier le fichier .env.example si vous n'avez pas de .env
copy .env.example .env
```

Modifier `.env` avec ces valeurs Docker :
```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=myluc
DB_USERNAME=myluc_user
DB_PASSWORD=myluc_secure_password

REDIS_HOST=redis
REDIS_PORT=6379
REDIS_PASSWORD=null

APP_URL=http://localhost
```

### 2. Build et lancement

```bash
# Build l'image (première fois)
docker compose build

# Démarrer tous les services
docker compose up -d

# Voir les logs
docker compose logs -f app
```

### 3. Initialiser l'application

```bash
# Entrer dans le conteneur
docker compose exec app bash

# Une fois dans le conteneur :
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Sortir du conteneur
exit
```

### 4. Accéder à l'application

- **Application** : http://localhost
- **PhpMyAdmin** : http://localhost:8080
  - Serveur : `db`
  - Utilisateur : `myluc_user`
  - Mot de passe : `myluc_secure_password`

## 📋 Commandes utiles

### Gestion des conteneurs

```bash
# Démarrer
docker compose up -d

# Arrêter
docker compose stop

# Redémarrer
docker compose restart

# Arrêter et supprimer
docker compose down

# Supprimer avec volumes (⚠️ supprime la BDD)
docker compose down -v
```

### Commandes Artisan

```bash
# Méthode 1 : Depuis l'hôte
docker compose exec app php artisan [commande]

# Méthode 2 : Entrer dans le conteneur
docker compose exec app bash
php artisan [commande]
exit
```

### Logs et débogage

```bash
# Logs de tous les services
docker compose logs -f

# Logs d'un service spécifique
docker compose logs -f app
docker compose logs -f db
docker compose logs -f queue

# Voir les processus
docker compose ps

# Inspecter un conteneur
docker compose exec app bash
```

### Base de données

```bash
# Backup de la BDD
docker compose exec db mysqldump -u myluc_user -pmyluc_secure_password myluc > backup.sql

# Restaurer une BDD
docker compose exec -T db mysql -u myluc_user -pmyluc_secure_password myluc < backup.sql

# Accès MySQL en ligne de commande
docker compose exec db mysql -u myluc_user -pmyluc_secure_password myluc
```

### Composer et NPM

```bash
# Composer
docker compose exec app composer install
docker compose exec app composer update

# NPM (si besoin)
docker compose exec app npm install
docker compose exec app npm run build
```

## 🔧 Configuration avancée

### Modifier les ressources

Éditez `docker-compose.yml` pour ajuster :
- Ports exposés
- Variables d'environnement
- Volumes
- Limites de ressources

### Performance Windows

Si Docker est lent sur Windows, ajoutez ceci dans `docker-compose.yml` :

```yaml
services:
  app:
    volumes:
      - ./:/var/www:cached  # Mode cached pour Windows
```

### Mode développement

Pour activer le mode debug, modifiez `.env` :
```env
APP_ENV=local
APP_DEBUG=true
```

Puis redémarrez :
```bash
docker compose restart app
```

## 🐛 Dépannage

### Erreur "port already in use"

```bash
# Trouver le processus utilisant le port 80
netstat -ano | findstr :80

# Arrêter le service (ou changer le port dans docker-compose.yml)
# Exemple pour changer le port :
services:
  app:
    ports:
      - "8000:80"  # Utiliser le port 8000 au lieu de 80
```

### Permissions sur storage/

```bash
docker compose exec app chmod -R 775 storage bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Erreur de connexion à la BDD

```bash
# Vérifier que le conteneur db est démarré
docker compose ps

# Attendre que MySQL soit prêt (peut prendre 30s au premier démarrage)
docker compose logs db

# Tester la connexion
docker compose exec db mysql -u myluc_user -pmyluc_secure_password -e "SELECT 1"
```

### Réinitialiser complètement

```bash
# Arrêter et supprimer tout (⚠️ perte de données)
docker compose down -v
docker compose build --no-cache
docker compose up -d

# Réinstaller
docker compose exec app php artisan migrate:fresh --seed
```

## 📦 Services inclus

| Service | Port | Description |
|---------|------|-------------|
| **app** | 80 | Application Laravel + Nginx + PHP-FPM |
| **db** | 3306 | MySQL 8.0 |
| **redis** | 6379 | Cache Redis |
| **phpmyadmin** | 8080 | Interface de gestion MySQL |
| **queue** | - | Worker Laravel pour les files d'attente |
| **scheduler** | - | Cron Laravel pour les tâches planifiées |

## 🌐 Déploiement en production

Pour le serveur Ubuntu :

1. Installer Docker et Docker Compose sur le serveur
2. Copier les fichiers du projet
3. Modifier `.env` avec les vrais paramètres de production
4. Lancer avec `docker compose up -d`
5. Configurer un reverse proxy (Nginx) pour HTTPS avec Let's Encrypt

## 💡 Astuces

### Alias utiles (PowerShell)

Ajoutez dans votre profil PowerShell (`$PROFILE`) :

```powershell
function dce { docker compose exec app $args }
function dcl { docker compose logs -f $args }
function dcr { docker compose restart $args }

# Exemples d'utilisation :
# dce php artisan migrate
# dcl app
# dcr app
```

### Garder les données entre les redémarrages

Les volumes Docker persistent automatiquement :
- `mysql-data` : Base de données
- `redis-data` : Cache Redis

Pour les supprimer :
```bash
docker compose down -v
```

## ✅ Checklist de démarrage

- [ ] Docker Desktop installé et démarré
- [ ] Fichier `.env` configuré
- [ ] `docker compose build` exécuté
- [ ] `docker compose up -d` exécuté
- [ ] Migrations lancées
- [ ] Storage linked
- [ ] Application accessible sur http://localhost
- [ ] PhpMyAdmin accessible sur http://localhost:8080

## 📞 Support

En cas de problème, vérifiez :
1. Docker Desktop est bien lancé
2. Les logs : `docker compose logs -f`
3. L'état des conteneurs : `docker compose ps`
4. Les variables d'environnement dans `.env`



