# 🧪 Test de Changement de Langue - Guide Complet

## 📋 Préparation

### 1. Vider TOUS les caches
```bash
php artisan cache:flush
php artisan view:clear
php artisan config:clear
php artisan route:clear
```

### 2. Vider le cache de la base de données
```bash
php artisan tinker
>>> use Illuminate\Support\Facades\DB;
>>> DB::table('cache')->truncate();
>>> exit
```

### 3. Vider les sessions
```bash
Remove-Item storage/framework/sessions/* -Force
```

### 4. Vider le cache du navigateur
- **Chrome/Edge** : `Ctrl + Shift + Delete`
- Cocher "Cookies et données de sites"
- Cliquer sur "Effacer les données"

---

## 🧪 Procédure de Test

### Étape 1 : Fermer complètement le navigateur
- ❌ Ne pas juste fermer l'onglet
- ✅ Fermer toutes les fenêtres du navigateur
- ✅ Attendre 5 secondes
- ✅ Rouvrir le navigateur

### Étape 2 : Visiter le site
1. Ouvrir : `http://localhost` (ou ton URL)
2. Le site devrait charger en **français** par défaut

### Étape 3 : Changer la langue
1. Trouver le sélecteur de langue en haut (icône 🌐)
2. Cliquer dessus
3. Sélectionner **العربية (Arabic)**
4. La page va se recharger

### Étape 4 : Vérifier
- ✅ La page devrait être en arabe
- ✅ Le menu devrait être en arabe (de droite à gauche)
- ✅ Rafraîchir la page (F5) - devrait rester en arabe

### Étape 5 : Tester d'autres langues
1. Changer vers **English**
2. Vérifier que ça reste en anglais
3. Revenir au **Français**
4. Vérifier que ça reste en français

---

## ⚠️ Si ça ne fonctionne TOUJOURS pas

### Diagnostic 1 : Vérifier la session
```bash
php artisan tinker
>>> session()->put('test_locale', 'ar')
>>> session()->save()
>>> echo session()->get('test_locale')
# Devrait afficher: ar
```

### Diagnostic 2 : Vérifier les langues
```bash
php artisan tinker
>>> use Modules\LMS\Models\Language;
>>> Language::all(['code', 'name', 'status'])->toArray()
# Toutes devraient avoir status = 1
```

### Diagnostic 3 : Tester la route directement
Visiter dans le navigateur :
```
http://localhost/language?locale=ar
```
La page devrait se recharger en arabe.

---

## 🔍 Modifications Effectuées

### 1. `LocalizationController.php` (Lignes 30-31)
```php
session()->put('locale', $locale);
session()->save();  // ← FORCE LA SAUVEGARDE
```

### 2. `BootstrapMiddleware.php` (Ligne 44)
```php
if (session()->has('locale')) {
    $locale = session()->get('locale');  // ← PRIORITÉ À LA SESSION
}
```

### 3. `LocalizationMiddleware.php` (Ligne 32)
```php
if (session()->has('locale')) {
    $locale = session()->get('locale');  // ← PRIORITÉ À LA SESSION
}
```

---

## 🐛 Débogage Avancé

### Activer les logs de session
Dans `.env` :
```env
SESSION_DRIVER=file
SESSION_LIFETIME=120
LOG_LEVEL=debug
```

### Vérifier les fichiers de session
```bash
dir storage/framework/sessions
# Devrait montrer les fichiers de session
```

### Tester manuellement avec cURL
```bash
curl -c cookies.txt http://localhost/language?locale=ar
curl -b cookies.txt http://localhost
# Devrait retourner la page en arabe
```

---

## 📝 Checklist Finale

Avant de tester, assure-toi que :
- [ ] Tous les caches sont vidés
- [ ] Les sessions sont vidées
- [ ] Le cache du navigateur est vidé
- [ ] Le navigateur est complètement fermé et rouvert
- [ ] Les modifications sont appliquées (pas d'erreurs PHP)

---

## 🎯 Comportement Attendu

### Français (fr)
- ✅ Menu : "Accueil, Cours, Forums"
- ✅ Sélecteur : "🌐 Français"
- ✅ Texte : de gauche à droite

### Arabe (ar)
- ✅ Menu : "الرئيسية، الدورات، المنتديات"  (si traduit)
- ✅ Sélecteur : "🌐 العربية"
- ✅ Texte : de droite à gauche (RTL)

### Anglais (en)
- ✅ Menu : "Home, Courses, Forums"
- ✅ Sélecteur : "🌐 English"
- ✅ Texte : de gauche à droite

---

*Si après tout ça, ça ne fonctionne toujours pas, il y a peut-être un problème avec la configuration du serveur ou des permissions de fichiers.*

