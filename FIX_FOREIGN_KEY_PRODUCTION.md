# Correction de la Contrainte de Clé Étrangère - Production

## Problème

La contrainte de clé étrangère `assignment_id` dans la table `user_course_exams` référence incorrectement la table `quizzes` au lieu de `assignments`.

## Solution SQL Directe

Puisque le fichier de migration n'est pas encore sur le serveur de production, vous pouvez appliquer la correction directement via SQL.

### Option 1 : Via MySQL en ligne de commande

```bash
mysql -u votre_utilisateur -p votre_base_de_donnees < fix_assignment_foreign_key.sql
```

### Option 2 : Via phpMyAdmin ou autre interface MySQL

1. Connectez-vous à votre base de données MySQL
2. Sélectionnez votre base de données
3. Ouvrez l'onglet SQL
4. Exécutez les commandes suivantes :

```sql
-- Étape 1: Trouver le nom exact de la contrainte existante
SHOW CREATE TABLE `user_course_exams`;
```

Cela affichera la structure complète de la table. Cherchez une ligne comme :
```
CONSTRAINT `user_course_exams_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
```

5. Supprimez l'ancienne contrainte :

```sql
ALTER TABLE `user_course_exams` 
DROP FOREIGN KEY `user_course_exams_assignment_id_foreign`;
```

**Note** : Si le nom de la contrainte est différent, utilisez le nom trouvé à l'étape 1.

6. Ajoutez la nouvelle contrainte correcte :

```sql
ALTER TABLE `user_course_exams` 
ADD CONSTRAINT `user_course_exams_assignment_id_foreign` 
FOREIGN KEY (`assignment_id`) 
REFERENCES `assignments` (`id`) 
ON DELETE CASCADE;
```

### Option 3 : Script SQL Automatique

Le fichier `fix_assignment_foreign_key.sql` contient toutes les commandes nécessaires. Téléchargez-le sur votre serveur et exécutez-le.

## Vérification

Pour vérifier que la correction est appliquée :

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

La colonne `REFERENCED_TABLE_NAME` doit maintenant afficher **`assignments`** (et non `quizzes`).

## Si la contrainte n'existe pas encore

Si vous obtenez une erreur indiquant que la contrainte n'existe pas, vous pouvez simplement créer la nouvelle contrainte :

```sql
ALTER TABLE `user_course_exams` 
ADD CONSTRAINT `user_course_exams_assignment_id_foreign` 
FOREIGN KEY (`assignment_id`) 
REFERENCES `assignments` (`id`) 
ON DELETE CASCADE;
```

## Note Importante

⚠️ **Sauvegardez votre base de données avant d'appliquer cette correction !**

```bash
mysqldump -u votre_utilisateur -p votre_base_de_donnees > backup_avant_correction_$(date +%Y%m%d_%H%M%S).sql
```

## Résultat Attendu

Après correction :
- ✅ La contrainte `assignment_id` référence correctement la table `assignments`
- ✅ Les soumissions de devoirs fonctionnent sans erreur de contrainte de clé étrangère
- ✅ Les enregistrements peuvent être créés dans `user_course_exams` avec un `assignment_id` valide

