<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\LMS\Models\Translation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class FixCorruptedTranslationsSeeder extends Seeder
{
    /**
     * Corrections des traductions corrompues
     */
    public function run(): void
    {
        $this->command->info('🔧 Correction des traductions corrompues...');

        // Supprimer toutes les traductions corrompues contenant "surt", "dans", etc.
        $deleted = Translation::where('lang', 'fr')
            ->where(function($query) {
                $query->where('lang_value', 'LIKE', '%surt%')
                      ->orWhere('lang_value', 'LIKE', '%dans%')
                      ->orWhere('lang_value', 'LIKE', '%àes%')
                      ->orWhere('lang_value', 'LIKE', '%Nsur%')
                      ->orWhere('lang_value', 'LIKE', '%Csur%')
                      ->orWhere('lang_value', 'LIKE', '%Fsur%');
            })
            ->delete();

        $this->command->info("🗑️ {$deleted} traductions corrompues supprimées.");

        // Traductions correctes
        $correctTranslations = [
            'contacts' => 'Contacts',
            'contact' => 'Contact',
            'notice_board' => 'Tableau d\'Annonces',
            'noticeboard' => 'Tableau d\'annonces',
            'notice' => 'Annonce',
            'notices' => 'Annonces',
            'notification_manage' => 'Gestion des Notifications',
            'notification' => 'Notification',
            'notifications' => 'Notifications',
            'manage_notification' => 'Gérer les Notifications',
            'notification_history' => 'Historique des Notifications',
            'no_notification_history_found' => 'Aucun historique de notification trouvé',
            'no_notification_available' => 'Aucune notification disponible',
            'edit_notification' => 'Modifier la Notification',
            'notification_has_been_updated_successfully' => 'La notification a été mise à jour avec succès !',

            'frontend_settings' => 'Paramètres Frontend',
            'view_frontend' => 'Voir le Frontend',

            'container' => 'Conteneur',
            'continuing' => 'Continuer',
            'continue' => 'Continuer',
            'learning_continue' => 'Continuer l\'Apprentissage',
            'save__continue' => 'Enregistrer & Continuer',

            'contact_email' => 'Email de Contact',
            'manage_contact' => 'Gérer les Contacts',
            'all_contact' => 'Tous les Contacts',
            'no_contact_found' => 'Aucun contact trouvé',
            'contact_reply' => 'Réponse au Contact',
            'reply_contact' => 'Répondre au Contact',
            'contact_form' => 'Formulaire de Contact',
            'enter_your_contact_email' => 'Entrez votre email de contact',

            'manage_notice_board' => 'Gérer le Tableau d\'Annonces',
            'no_noticeboard_found' => 'Aucun tableau d\'annonces trouvé',
            'noties_board' => 'Tableau d\'Annonces',
            'notice_board_list' => 'Liste des Tableaux d\'Annonces',
            'no_notice_board_found' => 'Aucun tableau d\'annonces trouvé',
            'notices_board' => 'Tableau d\'Annonces',
            'notice_description' => 'Description de l\'Annonce',
            'all_notice' => 'Toutes les Annonces',
            'no_notice_available' => 'Aucune annonce disponible',
            'notice_title' => 'Titre de l\'Annonce',
            'create_notice' => 'Créer une Annonce',
            'noticesboard_manage' => 'Gestion du Tableau d\'Annonces',
            'noticesboard' => 'Tableau d\'Annonces',
            'create_notice_board' => 'Créer un Tableau d\'Annonces',
            'edit_notice' => 'Modifier l\'Annonce',
            'notices_board_manage' => 'Gestion du Tableau d\'Annonces',

            'template_content' => 'Contenu du Modèle',
            'title_font_color' => 'Couleur de Police du Titre',
            'title_font_size' => 'Taille de Police du Titre',

            'not_courses' => 'Pas de Cours',
            'not_latest_courses' => 'Pas de Derniers Cours',
            'not_found' => 'Non Trouvé',
            'not_yet' => 'Pas Encore',
            'note' => 'Note',

            'oops_nothing_here_yet' => 'Oups, Rien Ici Pour L\'Instant !',

            'contrary_to_popular_belief_lorem_ipsum_is_not_simply_random_text_it_has_roots_in_a_piece_of_classical'
                => 'Contrairement à la croyance populaire, Lorem Ipsum n\'est pas simplement un texte aléatoire. Il a ses racines dans un morceau de littérature classique.',
        ];

        $updated = 0;
        $created = 0;

        foreach ($correctTranslations as $key => $value) {
            $translation = Translation::updateOrCreate(
                [
                    'lang' => 'fr',
                    'lang_key' => $key,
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
        }

        $this->command->info("✅ {$created} traductions créées, {$updated} mises à jour.");

        // Clear cache
        Cache::forget('translations-fr');
        Cache::forget('translations-en');
        Cache::flush();

        $this->command->info('🧹 Cache vidé.');
    }
}

