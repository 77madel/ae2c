-- Correction de la contrainte de clé étrangère pour assignment_id dans user_course_exams
-- Cette correction remplace la référence incorrecte vers 'quizzes' par 'assignments'

-- Étape 1: Supprimer l'ancienne contrainte incorrecte
-- Note: Le nom de la contrainte peut varier selon votre configuration
ALTER TABLE `user_course_exams` 
DROP FOREIGN KEY `user_course_exams_assignment_id_foreign`;

-- Si la commande ci-dessus échoue, essayez de trouver le nom exact de la contrainte :
-- SHOW CREATE TABLE `user_course_exams`;
-- Puis utilisez le nom exact trouvé dans la sortie

-- Étape 2: Ajouter la nouvelle contrainte correcte qui référence 'assignments'
ALTER TABLE `user_course_exams` 
ADD CONSTRAINT `user_course_exams_assignment_id_foreign` 
FOREIGN KEY (`assignment_id`) 
REFERENCES `assignments` (`id`) 
ON DELETE CASCADE;

-- Vérification : Pour vérifier que la contrainte est correctement appliquée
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

-- La colonne REFERENCED_TABLE_NAME doit maintenant afficher 'assignments' (et non 'quizzes')

