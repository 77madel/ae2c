<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\LMS\Models\Translation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class FrenchTranslationsEnhancedSeeder extends Seeder
{
    /**
     * Traductions françaises complètes et précises
     */
    private $enhancedTranslations = [
        // Menu et navigation
        'menu' => 'Menu',
        'home' => 'Accueil',
        'dashboard' => 'Tableau de bord',
        'courses' => 'Cours',
        'course' => 'Cours',
        'my_courses' => 'Mes cours',
        'all_courses' => 'Tous les cours',
        'categories' => 'Catégories',
        'category' => 'Catégorie',
        'instructors' => 'Instructeurs',
        'instructor' => 'Instructeur',
        'students' => 'Étudiants',
        'student' => 'Étudiant',
        'about' => 'À propos',
        'about_us' => 'À propos de nous',
        'contact' => 'Contact',
        'contact_us' => 'Contactez-nous',

        // Actions communes
        'add' => 'Ajouter',
        'edit' => 'Modifier',
        'update' => 'Mettre à jour',
        'delete' => 'Supprimer',
        'remove' => 'Retirer',
        'save' => 'Enregistrer',
        'cancel' => 'Annuler',
        'close' => 'Fermer',
        'submit' => 'Soumettre',
        'send' => 'Envoyer',
        'search' => 'Rechercher',
        'filter' => 'Filtrer',
        'export' => 'Exporter',
        'import' => 'Importer',
        'download' => 'Télécharger',
        'upload' => 'Téléverser',
        'view' => 'Voir',
        'show' => 'Afficher',
        'hide' => 'Masquer',
        'details' => 'Détails',
        'more' => 'Plus',
        'less' => 'Moins',
        'back' => 'Retour',
        'next' => 'Suivant',
        'previous' => 'Précédent',
        'continue' => 'Continuer',
        'finish' => 'Terminer',
        'start' => 'Commencer',
        'go' => 'Aller',
        'select' => 'Sélectionner',
        'choose' => 'Choisir',
        'pick' => 'Choisir',

        // Dashboard
        'welcome' => 'Bienvenue',
        'welcome_back' => 'Bienvenue',
        'today_is' => 'Aujourd\'hui c\'est',
        'overview' => 'Aperçu',
        'statistics' => 'Statistiques',
        'analytics' => 'Analyses',
        'reports' => 'Rapports',
        'report' => 'Rapport',

        // Cours
        'add_new_course' => 'Ajouter un nouveau cours',
        'create_course' => 'Créer un cours',
        'edit_course' => 'Modifier le cours',
        'course_title' => 'Titre du cours',
        'course_description' => 'Description du cours',
        'course_content' => 'Contenu du cours',
        'course_details' => 'Détails du cours',
        'course_overview' => 'Aperçu du cours',
        'course_curriculum' => 'Programme du cours',
        'course_materials' => 'Matériel du cours',
        'course_duration' => 'Durée du cours',
        'course_level' => 'Niveau du cours',
        'course_language' => 'Langue du cours',
        'course_category' => 'Catégorie du cours',
        'course_price' => 'Prix du cours',
        'course_status' => 'Statut du cours',
        'total_courses' => 'Total des cours',
        'published_courses' => 'Cours publiés',
        'draft_courses' => 'Brouillons de cours',
        'pending_courses' => 'Cours en attente',
        'approved_courses' => 'Cours approuvés',
        'rejected_courses' => 'Cours rejetés',
        'featured_courses' => 'Cours en vedette',
        'popular_courses' => 'Cours populaires',
        'new_courses' => 'Nouveaux cours',
        'free_courses' => 'Cours gratuits',
        'paid_courses' => 'Cours payants',
        'online_courses' => 'Cours en ligne',
        'course_live' => 'Cours en direct',
        'bundle_course' => 'Pack de cours',
        'top_performing_courses' => 'Cours les plus performants',

        // Inscriptions
        'enrollment' => 'Inscription',
        'enrollments' => 'Inscriptions',
        'enrollments_manage' => 'Gestion des inscriptions',
        'total_enrollments' => 'Total des inscriptions',
        'enrolled' => 'Inscrit',
        'enroll' => 'S\'inscrire',
        'enroll_now' => 'S\'inscrire maintenant',
        'new_enrolled' => 'Nouvellement inscrit',
        'enrollment_date' => 'Date d\'inscription',
        'enrollment_status' => 'Statut d\'inscription',

        // Utilisateurs
        'users' => 'Utilisateurs',
        'user' => 'Utilisateur',
        'user_manage' => 'Gestion des utilisateurs',
        'total_users' => 'Total des utilisateurs',
        'total_students' => 'Total des étudiants',
        'total_instructors' => 'Total des instructeurs',
        'total_organization' => 'Total des organisations',
        'organization' => 'Organisation',
        'organizations' => 'Organisations',
        'admin' => 'Administrateur',
        'admins' => 'Administrateurs',
        'profile' => 'Profil',
        'my_profile' => 'Mon profil',
        'edit_profile' => 'Modifier le profil',
        'account' => 'Compte',
        'my_account' => 'Mon compte',
        'account_settings' => 'Paramètres du compte',

        // Informations personnelles
        'name' => 'Nom',
        'first_name' => 'Prénom',
        'last_name' => 'Nom de famille',
        'full_name' => 'Nom complet',
        'email' => 'Email',
        'email_address' => 'Adresse email',
        'phone' => 'Téléphone',
        'phone_number' => 'Numéro de téléphone',
        'mobile' => 'Mobile',
        'address' => 'Adresse',
        'city' => 'Ville',
        'state' => 'État',
        'country' => 'Pays',
        'zip_code' => 'Code postal',
        'postal_code' => 'Code postal',
        'website' => 'Site web',

        // Authentification
        'login' => 'Connexion',
        'log_in' => 'Se connecter',
        'logout' => 'Déconnexion',
        'log_out' => 'Se déconnecter',
        'sign_in' => 'Se connecter',
        'sign_out' => 'Se déconnecter',
        'sign_up' => 'S\'inscrire',
        'register' => 'S\'inscrire',
        'registration' => 'Inscription',
        'password' => 'Mot de passe',
        'current_password' => 'Mot de passe actuel',
        'new_password' => 'Nouveau mot de passe',
        'confirm_password' => 'Confirmer le mot de passe',
        'password_confirmation' => 'Confirmation du mot de passe',
        'forgot_password' => 'Mot de passe oublié',
        'reset_password' => 'Réinitialiser le mot de passe',
        'remember_me' => 'Se souvenir de moi',
        'forgot_your_password' => 'Mot de passe oublié ?',

        // Statuts
        'status' => 'Statut',
        'active' => 'Actif',
        'inactive' => 'Inactif',
        'enabled' => 'Activé',
        'disabled' => 'Désactivé',
        'published' => 'Publié',
        'unpublished' => 'Non publié',
        'draft' => 'Brouillon',
        'pending' => 'En attente',
        'approved' => 'Approuvé',
        'rejected' => 'Rejeté',
        'completed' => 'Terminé',
        'in_progress' => 'En cours',
        'not_started' => 'Non commencé',
        'cancelled' => 'Annulé',
        'suspended' => 'Suspendu',
        'archived' => 'Archivé',

        // Général
        'yes' => 'Oui',
        'no' => 'Non',
        'all' => 'Tous',
        'none' => 'Aucun',
        'other' => 'Autre',
        'others' => 'Autres',
        'new' => 'Nouveau',
        'old' => 'Ancien',
        'latest' => 'Dernier',
        'recent' => 'Récent',
        'popular' => 'Populaire',
        'featured' => 'En vedette',
        'trending' => 'Tendance',
        'recommended' => 'Recommandé',
        'suggested' => 'Suggéré',

        // Dates et temps
        'date' => 'Date',
        'time' => 'Heure',
        'datetime' => 'Date et heure',
        'date_time' => 'Date et heure',
        'start_date' => 'Date de début',
        'end_date' => 'Date de fin',
        'start_time' => 'Heure de début',
        'end_time' => 'Heure de fin',
        'duration' => 'Durée',
        'created_at' => 'Créé le',
        'updated_at' => 'Mis à jour le',
        'deleted_at' => 'Supprimé le',
        'published_at' => 'Publié le',
        'publish_on' => 'Publié le',
        'from' => 'De',
        'to' => 'À',
        'today' => 'Aujourd\'hui',
        'yesterday' => 'Hier',
        'tomorrow' => 'Demain',
        'this_week' => 'Cette semaine',
        'last_week' => 'Semaine dernière',
        'this_month' => 'Ce mois',
        'last_month' => 'Mois dernier',
        'this_year' => 'Cette année',
        'last_year' => 'Année dernière',

        // Contenu
        'title' => 'Titre',
        'description' => 'Description',
        'content' => 'Contenu',
        'text' => 'Texte',
        'body' => 'Corps',
        'excerpt' => 'Extrait',
        'summary' => 'Résumé',
        'notes' => 'Notes',
        'comment' => 'Commentaire',
        'comments' => 'Commentaires',
        'message' => 'Message',
        'messages' => 'Messages',
        'notification' => 'Notification',
        'notifications' => 'Notifications',
        'no_notification_available' => 'Aucune notification disponible',
        'alert' => 'Alerte',
        'alerts' => 'Alertes',

        // Fichiers et médias
        'file' => 'Fichier',
        'files' => 'Fichiers',
        'image' => 'Image',
        'images' => 'Images',
        'photo' => 'Photo',
        'photos' => 'Photos',
        'video' => 'Vidéo',
        'videos' => 'Vidéos',
        'audio' => 'Audio',
        'document' => 'Document',
        'documents' => 'Documents',
        'attachment' => 'Pièce jointe',
        'attachments' => 'Pièces jointes',
        'media' => 'Média',
        'gallery' => 'Galerie',

        // Paramètres
        'settings' => 'Paramètres',
        'configuration' => 'Configuration',
        'preferences' => 'Préférences',
        'options' => 'Options',
        'general' => 'Général',
        'general_settings' => 'Paramètres généraux',
        'advanced' => 'Avancé',
        'advanced_settings' => 'Paramètres avancés',
        'system' => 'Système',
        'system_settings' => 'Paramètres système',

        // Langue et localisation
        'language' => 'Langue',
        'languages' => 'Langues',
        'locale' => 'Locale',
        'localization' => 'Localisation',
        'localization_manage' => 'Gestion de la localisation',
        'time_zone' => 'Fuseau horaire',
        'timezone' => 'Fuseau horaire',
        'currency' => 'Devise',
        'currencies' => 'Devises',

        // Finance
        'price' => 'Prix',
        'cost' => 'Coût',
        'amount' => 'Montant',
        'total' => 'Total',
        'subtotal' => 'Sous-total',
        'discount' => 'Réduction',
        'tax' => 'Taxe',
        'fee' => 'Frais',
        'payment' => 'Paiement',
        'payments' => 'Paiements',
        'revenue' => 'Revenu',
        'total_revenue' => 'Revenu total',
        'income' => 'Revenu',
        'expense' => 'Dépense',
        'expenses' => 'Dépenses',
        'profit' => 'Bénéfice',
        'loss' => 'Perte',
        'balance' => 'Solde',
        'free' => 'Gratuit',
        'paid' => 'Payant',

        // Support
        'support' => 'Support',
        'help' => 'Aide',
        'faq' => 'FAQ',
        'support_ticket' => 'Ticket de support',
        'support_tickets' => 'Tickets de support',
        'support_requests' => 'Demandes de support',
        'ticket' => 'Ticket',
        'tickets' => 'Tickets',
        'question' => 'Question',
        'questions' => 'Questions',
        'answer' => 'Réponse',
        'answers' => 'Réponses',

        // Thème et apparence
        'theme' => 'Thème',
        'themes' => 'Thèmes',
        'all_themes' => 'Tous les thèmes',
        'theme_manage' => 'Gestion des thèmes',
        'appearance' => 'Apparence',
        'layout' => 'Mise en page',
        'color' => 'Couleur',
        'colors' => 'Couleurs',
        'icon' => 'Icône',
        'icons' => 'Icônes',
        'icon_provider_manage' => 'Gestion des fournisseurs d\'icônes',

        // Divers
        'action' => 'Action',
        'actions' => 'Actions',
        'type' => 'Type',
        'tags' => 'Étiquettes',
        'tag' => 'Étiquette',
        'level' => 'Niveau',
        'levels' => 'Niveaux',
        'subject' => 'Sujet',
        'subjects' => 'Sujets',
        'topic' => 'Thème',
        'topics' => 'Thèmes',
        'priority' => 'Priorité',
        'rating' => 'Note',
        'ratings' => 'Notes',
        'review' => 'Avis',
        'reviews' => 'Avis',
        'feedback' => 'Retour',
        'testimonial' => 'Témoignage',
        'testimonials' => 'Témoignages',
        'feature' => 'Fonctionnalité',
        'features' => 'Fonctionnalités',

        // Messages
        'success' => 'Succès',
        'error' => 'Erreur',
        'warning' => 'Avertissement',
        'info' => 'Information',
        'notice' => 'Avis',
        'success_message' => 'Opération réussie',
        'error_message' => 'Une erreur s\'est produite',
        'warning_message' => 'Attention',
        'info_message' => 'Information',
        'confirmation' => 'Confirmation',
        'are_you_sure' => 'Êtes-vous sûr ?',
        'please_confirm' => 'Veuillez confirmer',
        'no_data_available' => 'Aucune donnée disponible',
        'no_results_found' => 'Aucun résultat trouvé',
        'loading' => 'Chargement',
        'please_wait' => 'Veuillez patienter',
        'processing' => 'Traitement en cours',

        // Navigation
        'see_all' => 'Voir tout',
        'view_all' => 'Voir tout',
        'show_all' => 'Afficher tout',
        'show_more' => 'Afficher plus',
        'show_less' => 'Afficher moins',
        'read_more' => 'Lire plus',
        'learn_more' => 'En savoir plus',
        'get_started' => 'Commencer',
        'visit_frontend' => 'Visiter le site',

        // Pagination
        'per_page' => 'Par page',
        'showing' => 'Affichage',
        'of' => 'sur',
        'results' => 'résultats',
        'page' => 'Page',
        'pages' => 'Pages',
        'first_page' => 'Première page',
        'last_page' => 'Dernière page',
        'next_page' => 'Page suivante',
        'previous_page' => 'Page précédente',

        // Statistiques
        'total' => 'Total',
        'count' => 'Nombre',
        'quantity' => 'Quantité',
        'percentage' => 'Pourcentage',
        'average' => 'Moyenne',
        'minimum' => 'Minimum',
        'maximum' => 'Maximum',
        'sum' => 'Somme',

        // Autres éléments courants
        'trending_categories' => 'Catégories tendance',
        'statistical_register_of_students__instructors' => 'Registre statistique des étudiants et instructeurs',
        'meeting_provider' => 'Fournisseur de réunion',
        'course_manage' => 'Gestion des cours',
        'required' => 'Requis',
        'optional' => 'Optionnel',
        'enabled' => 'Activé',
        'disabled' => 'Désactivé',
        'public' => 'Public',
        'private' => 'Privé',
        'visible' => 'Visible',
        'hidden' => 'Caché',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🇫🇷 Mise à jour des traductions françaises améliorées...');

        $updated = 0;
        $total = count($this->enhancedTranslations);

        foreach ($this->enhancedTranslations as $key => $value) {
            Translation::updateOrCreate(
                [
                    'lang' => 'fr',
                    'lang_key' => $key,
                ],
                [
                    'lang_value' => $value,
                    'updated_at' => now(),
                ]
            );

            $updated++;

            if ($updated % 50 == 0) {
                $this->command->info("Mis à jour {$updated}/{$total} traductions...");
            }
        }

        $this->command->info("✅ Terminé ! {$updated} traductions améliorées.");

        // Clear cache
        Cache::forget('translations-fr');
        Cache::forget('translations-en');
        $this->command->info('Cache des traductions vidé.');
    }
}

