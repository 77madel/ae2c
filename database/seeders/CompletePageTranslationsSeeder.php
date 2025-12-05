<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\LMS\Models\Translation;
use Illuminate\Support\Facades\Cache;

class CompletePageTranslationsSeeder extends Seeder
{
    /**
     * Traductions complètes pour toutes les sections de la page
     */
    private $translations = [
        // Page d'accueil - Sections principales
        'Top Category' => 'Catégories Principales',
        'Optimize Your Brain for Peak' => 'Optimisez Votre Cerveau pour des',
        'Performance' => 'Performances Optimales',
        'View All Category' => 'Voir Toutes les Catégories',
        'View all category' => 'Voir toutes les catégories',
        'Add Category' => 'Ajouter une Catégorie',

        'Popular Course' => 'Cours Populaires',
        'See Our Popular' => 'Découvrez Nos',
        'Courses' => 'Cours',
        'View all course' => 'Voir tous les cours',
        'Add Course' => 'Ajouter un Cours',

        // Counter Section
        'Course' => 'Cours',
        'Courses' => 'Cours',
        'Expert Tutors' => 'Tuteurs Experts',
        'Expert Tutor' => 'Tuteur Expert',
        'Satisfied Students' => 'Étudiants Satisfaits',
        'Satisfied Student' => 'Étudiant Satisfait',
        'Years Experience' => 'Années d\'Expérience',

        // Join Us Section
        'Intro' => 'Introduction',
        'Become an ' => 'Devenez un ',
        'Become a' => 'Devenez un',
        'Student' => 'Étudiant',

        // Testimonials
        'Testimonial' => 'Témoignages',
        'What Our' => 'Ce Que Nos',
        'Students Say' => 'Étudiants Disent',
        'Students' => 'Étudiants',

        // Blog Section
        'Our Blog' => 'Notre Blog',
        'Latest Blog' => 'Derniers Articles',
        'Recent Blog' => 'Articles Récents',
        'Explore Our' => 'Explorez Notre',
        'Latest News' => 'Dernières Actualités',
        'Read More' => 'Lire Plus',
        'Read all' => 'Lire tout',

        // Upcoming Courses
        'Upcoming Courses' => 'Cours À Venir',
        'Discover Upcoming' => 'Découvrez les Cours',
        'Learning Opportunities' => 'Opportunités d\'Apprentissage à Venir',

        // Instructor Section
        'Our Instructors' => 'Nos Instructeurs',
        'Expert' => 'Expert',
        'Instructors' => 'Instructeurs',
        'Meet Our' => 'Rencontrez Nos',
        'Expert Instructors' => 'Instructeurs Experts',
        'View all instructors' => 'Voir tous les instructeurs',

        // Subscribe Section
        'Subscribe' => 'S\'Abonner',
        'Newsletter' => 'Newsletter',
        'Subscribe to our newsletter' => 'Abonnez-vous à notre newsletter',
        'Get the latest updates' => 'Recevez les dernières mises à jour',
        'Your email address' => 'Votre adresse email',
        'Enter your email' => 'Entrez votre email',

        // Common Buttons & Actions
        'Browse All' => 'Parcourir Tout',
        'Explore All' => 'Explorer Tout',
        'Show More' => 'Afficher Plus',
        'Show Less' => 'Afficher Moins',
        'Load More' => 'Charger Plus',
        'View Details' => 'Voir les Détails',
        'Learn More' => 'En Savoir Plus',
        'Get Started' => 'Commencer',
        'Get Started Now' => 'Commencer Maintenant',
        'Start Learning' => 'Commencer à Apprendre',
        'Enroll Now' => 'S\'Inscrire Maintenant',
        'Join Now' => 'Rejoindre Maintenant',
        'Apply Now' => 'Postuler Maintenant',

        // Course Related
        'All Courses' => 'Tous les Cours',
        'Featured Courses' => 'Cours en Vedette',
        'Top Rated' => 'Mieux Notés',
        'Best Selling' => 'Meilleures Ventes',
        'New Courses' => 'Nouveaux Cours',
        'Free Courses' => 'Cours Gratuits',
        'Course Details' => 'Détails du Cours',
        'Course Overview' => 'Aperçu du Cours',
        'Course Curriculum' => 'Programme du Cours',
        'Course Content' => 'Contenu du Cours',
        'What you will learn' => 'Ce que vous apprendrez',
        'Requirements' => 'Prérequis',
        'Who this course is for' => 'À qui s\'adresse ce cours',

        // Ratings & Reviews
        'Reviews' => 'Avis',
        'Rating' => 'Note',
        'Reviews' => 'Avis',
        'Student Reviews' => 'Avis des Étudiants',
        'Course Rating' => 'Note du Cours',
        'Write a Review' => 'Écrire un Avis',

        // Duration & Level
        'Duration' => 'Durée',
        'Level' => 'Niveau',
        'Beginner' => 'Débutant',
        'Intermediate' => 'Intermédiaire',
        'Advanced' => 'Avancé',
        'All Levels' => 'Tous Niveaux',

        // Enrollment
        'Enrolled' => 'Inscrits',
        'Students Enrolled' => 'Étudiants Inscrits',
        'Total Enrollment' => 'Inscriptions Totales',

        // Category
        'Category' => 'Catégorie',
        'Categories' => 'Catégories',
        'All Categories' => 'Toutes les Catégories',
        'Browse by Category' => 'Parcourir par Catégorie',

        // Search & Filter
        'Search' => 'Rechercher',
        'Search for courses' => 'Rechercher des cours',
        'Filter' => 'Filtrer',
        'Sort by' => 'Trier par',
        'Filter by' => 'Filtrer par',
        'Clear Filter' => 'Effacer le Filtre',
        'Clear All' => 'Tout Effacer',

        // Pagination
        'Showing' => 'Affichage',
        'of' => 'sur',
        'results' => 'résultats',
        'Previous' => 'Précédent',
        'Next' => 'Suivant',
        'First' => 'Premier',
        'Last' => 'Dernier',

        // About Section
        'About Us' => 'À Propos de Nous',
        'About' => 'À Propos',
        'Our Story' => 'Notre Histoire',
        'Our Mission' => 'Notre Mission',
        'Our Vision' => 'Notre Vision',
        'Why Choose Us' => 'Pourquoi Nous Choisir',

        // Contact
        'Contact Us' => 'Contactez-Nous',
        'Get in Touch' => 'Contactez-Nous',
        'Send Message' => 'Envoyer un Message',
        'Your Message' => 'Votre Message',
        'Subject' => 'Sujet',

        // FAQ
        'FAQ' => 'FAQ',
        'Frequently Asked Questions' => 'Questions Fréquemment Posées',
        'Have a Question' => 'Vous Avez une Question',

        // Features
        'Features' => 'Fonctionnalités',
        'Key Features' => 'Fonctionnalités Clés',
        'What We Offer' => 'Ce Que Nous Offrons',

        // Statistics
        'Statistics' => 'Statistiques',
        'Our Achievement' => 'Nos Réalisations',
        'Success Rate' => 'Taux de Réussite',

        // Footer
        'Quick Links' => 'Liens Rapides',
        'Useful Links' => 'Liens Utiles',
        'Follow Us' => 'Suivez-Nous',
        'Social Media' => 'Réseaux Sociaux',
        'Copyright' => 'Droits d\'Auteur',
        'All Rights Reserved' => 'Tous Droits Réservés',
        'Privacy Policy' => 'Politique de Confidentialité',
        'Terms of Service' => 'Conditions d\'Utilisation',
        'Terms & Conditions' => 'Termes et Conditions',

        // Webinars
        'Webinar' => 'Webinaire',
        'Webinars' => 'Webinaires',
        'Upcoming Webinar' => 'Webinaire À Venir',
        'Upcoming Webinars' => 'Webinaires À Venir',
        'Live Webinar' => 'Webinaire en Direct',
        'Join Webinar' => 'Rejoindre le Webinaire',
        'Register for Webinar' => 'S\'Inscrire au Webinaire',

        // Bundle
        'Bundle' => 'Pack',
        'Bundles' => 'Packs',
        'Course Bundle' => 'Pack de Cours',
        'Course Bundles' => 'Packs de Cours',
        'View Bundle' => 'Voir le Pack',

        // Organization
        'Organization' => 'Organisation',
        'Organizations' => 'Organisations',
        'Partner Organizations' => 'Organisations Partenaires',

        // Time Related
        'Today' => 'Aujourd\'hui',
        'Yesterday' => 'Hier',
        'This Week' => 'Cette Semaine',
        'This Month' => 'Ce Mois',
        'Last Month' => 'Mois Dernier',
        'ago' => 'il y a',

        // Common Phrases
        'No data available' => 'Aucune donnée disponible',
        'No courses found' => 'Aucun cours trouvé',
        'No results found' => 'Aucun résultat trouvé',
        'Coming Soon' => 'Bientôt Disponible',
        'Under Construction' => 'En Construction',
        'Page Not Found' => 'Page Non Trouvée',

        // Prices
        'Free' => 'Gratuit',
        'Paid' => 'Payant',
        'Price' => 'Prix',
        'Original Price' => 'Prix Original',
        'Discount' => 'Réduction',
        'Sale' => 'Promotion',

        // Cart & Checkout
        'Cart' => 'Panier',
        'Wishlist' => 'Liste de Souhaits',
        'Add to Cart' => 'Ajouter au Panier',
        'Add to Wishlist' => 'Ajouter aux Favoris',
        'Checkout' => 'Passer Commande',
        'Buy Now' => 'Acheter Maintenant',

        // Certificate
        'Certificate' => 'Certificat',
        'Get Certificate' => 'Obtenir le Certificat',
        'Download Certificate' => 'Télécharger le Certificat',
        'Certificate of Completion' => 'Certificat d\'Achèvement',

        // Progress
        'Progress' => 'Progression',
        'Course Progress' => 'Progression du Cours',
        'Completed' => 'Terminé',
        'In Progress' => 'En Cours',
        'Not Started' => 'Non Commencé',

        // Quiz & Assignment
        'Quiz' => 'Quiz',
        'Quizzes' => 'Quiz',
        'Assignment' => 'Devoir',
        'Assignments' => 'Devoirs',
        'Take Quiz' => 'Passer le Quiz',
        'Submit Assignment' => 'Soumettre le Devoir',
        'Score' => 'Score',
        'Pass' => 'Réussi',
        'Fail' => 'Échoué',

        // Video & Lecture
        'Video' => 'Vidéo',
        'Lecture' => 'Cours',
        'Lectures' => 'Cours',
        'Watch Video' => 'Regarder la Vidéo',
        'Play' => 'Lecture',
        'Pause' => 'Pause',

        // Forum & Discussion
        'Forum' => 'Forum',
        'Forums' => 'Forums',
        'Discussion' => 'Discussion',
        'Discussions' => 'Discussions',
        'Topic' => 'Sujet',
        'Topics' => 'Sujets',
        'Reply' => 'Répondre',
        'Post' => 'Publier',

        // Notification
        'Notification' => 'Notification',
        'Notifications' => 'Notifications',
        'Mark as Read' => 'Marquer comme Lu',
        'Clear All' => 'Tout Effacer',

        // Language & Settings
        'Language' => 'Langue',
        'Settings' => 'Paramètres',
        'Account Settings' => 'Paramètres du Compte',
        'Profile Settings' => 'Paramètres du Profil',

        // Support
        'Support' => 'Support',
        'Help Center' => 'Centre d\'Aide',
        'Customer Support' => 'Support Client',
        'Need Help' => 'Besoin d\'Aide',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🇫🇷 Importation des traductions complètes des pages...');

        $updated = 0;
        $created = 0;
        $total = count($this->translations);

        foreach ($this->translations as $key => $value) {
            // Normaliser la clé
            $lang_key = preg_replace('/[^A-Za-z0-9\_]/', '', str_replace(' ', '_', strtolower($key)));

            $translation = Translation::updateOrCreate(
                [
                    'lang' => 'fr',
                    'lang_key' => $lang_key,
                ],
                [
                    'lang_value' => $value,
                    'updated_at' => now(),
                ]
            );

            if ($translation->wasRecentlyCreated) {
                $created++;
            } else {
                $updated++;
            }

            if (($created + $updated) % 50 == 0) {
                $this->command->info("Traité " . ($created + $updated) . "/{$total} traductions...");
            }
        }

        // Ajouter aussi les traductions anglaises si elles n'existent pas
        $this->command->info('Ajout des traductions anglaises de référence...');
        $enCreated = 0;

        foreach ($this->translations as $key => $value) {
            $lang_key = preg_replace('/[^A-Za-z0-9\_]/', '', str_replace(' ', '_', strtolower($key)));

            $exists = Translation::where('lang', 'en')->where('lang_key', $lang_key)->exists();
            if (!$exists) {
                Translation::create([
                    'lang' => 'en',
                    'lang_key' => $lang_key,
                    'lang_value' => $key,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $enCreated++;
            }
        }

        $this->command->info("✅ Terminé ! Français: {$created} créées, {$updated} mises à jour. Anglais: {$enCreated} créées.");

        // Clear cache
        Cache::forget('translations-fr');
        Cache::forget('translations-en');
        $this->command->info('Cache des traductions vidé.');
    }
}

