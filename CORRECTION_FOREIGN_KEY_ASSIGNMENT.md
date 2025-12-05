# Correction de la Contrainte de Clé Étrangère - Assignment

## Problème

L'erreur suivante se produisait lors de la soumission de devoirs :

```
SQLSTATE[23000]: Integrity constraint violation: 1452 Cannot add or update a child row: 
a foreign key constraint fails (`myluc`.`user_course_exams`, 
CONSTRAINT `user_course_exams_assignment_id_foreign` FOREIGN KEY (`assignment_id`) 
REFERENCES `quizzes` (`id`) ON DELETE CASCADE)
```

## Cause

Dans la migration `2024_09_22_094844_create_user_course_exams_table.php`, la contrainte de clé étrangère pour `assignment_id` référençait incorrectement la table `quizzes` au lieu de la table `assignments`.

**Ligne incorrecte (ligne 27)** :
```php
$table->foreign('assignment_id')->references('id')->on('quizzes')->onDelete('cascade');
```

## Solution

### 1. Migration de correction créée

Une migration de correction a été créée : `2025_11_21_122932_fix_user_course_exams_assignment_foreign_key.php`

Cette migration :
- ✅ Supprime l'ancienne contrainte incorrecte
- ✅ Crée la nouvelle contrainte qui référence correctement la table `assignments`

### 2. Migration d'origine corrigée

La migration d'origine `2024_09_22_094844_create_user_course_exams_table.php` a été corrigée pour les futures installations :
- ✅ La contrainte référence maintenant `assignments` au lieu de `quizzes`

## Application de la correction

### Sur un serveur existant

Exécutez la migration de correction :

```bash
php artisan migrate --path=Modules/LMS/database/migrations/2025_11_21_122932_fix_user_course_exams_assignment_foreign_key.php
```

Ou exécutez toutes les migrations :

```bash
php artisan migrate
```

### Si la migration échoue (contrainte existante)

Si vous obtenez une erreur indiquant que la contrainte existe déjà, vous pouvez la supprimer manuellement et réexécuter la migration :

**Pour MySQL/MariaDB** :
```sql
ALTER TABLE `user_course_exams` 
DROP FOREIGN KEY `user_course_exams_assignment_id_foreign`;

ALTER TABLE `user_course_exams` 
ADD CONSTRAINT `user_course_exams_assignment_id_foreign` 
FOREIGN KEY (`assignment_id`) 
REFERENCES `assignments` (`id`) 
ON DELETE CASCADE;
```

**Pour PostgreSQL** :
```sql
ALTER TABLE user_course_exams 
DROP CONSTRAINT user_course_exams_assignment_id_foreign;

ALTER TABLE user_course_exams 
ADD CONSTRAINT user_course_exams_assignment_id_foreign 
FOREIGN KEY (assignment_id) 
REFERENCES assignments (id) 
ON DELETE CASCADE;
```

## Vérification

Pour vérifier que la correction est appliquée :

**MySQL/MariaDB** :
```sql
SELECT 
    CONSTRAINT_NAME,
    TABLE_NAME,
    REFERENCED_TABLE_NAME,
    REFERENCED_COLUMN_NAME
FROM 
    INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE 
    TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user_course_exams'
    AND COLUMN_NAME = 'assignment_id';
```

La colonne `REFERENCED_TABLE_NAME` doit afficher `assignments` (pas `quizzes`).

## Résultat

Après correction :
- ✅ Les assignments peuvent être correctement enregistrés dans `user_course_exams`
- ✅ La contrainte de clé étrangère référence la bonne table (`assignments`)
- ✅ Les soumissions de devoirs fonctionnent correctement

---

**Note** : Cette correction a été appliquée automatiquement via la migration `2025_11_21_122932_fix_user_course_exams_assignment_foreign_key.php`.

