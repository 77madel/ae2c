<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\LMS\Models\Slider\Slider;
use Modules\LMS\Models\DynamicContentTranslation;
use Illuminate\Support\Facades\Cache;

class TranslateSlidersToFrenchSeeder extends Seeder
{
    /**
     * Traductions des sliders
     */
    private $sliderTranslations = [
        1 => [
            'sub_title' => 'Meilleur Tuteur d\'Éducation',
            'title' => 'Voici votre plan de cours pour le',
            'highlight_text' => 'Succès',
            'description' => 'Découvrez des cours expertement conçus pour développer vos compétences et transformer votre carrière. Commencez à apprendre dès aujourd\'hui !',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
        2 => [
            'sub_title' => 'Apprendre Grandir Réussir',
            'title' => 'Votre Porte d\'Entrée vers l\'Apprentissage',
            'highlight_text' => 'Illimité',
            'description' => 'Découvrez des cours expertement conçus pour développer vos compétences et transformer votre carrière. Commencez à apprendre dès aujourd\'hui !',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
        3 => [
            'sub_title' => '',
            'title' => 'Ressources d\'Apprentissage pour Chaque Étudiant',
            'highlight_text' => '',
            'description' => 'Accédez à des cours et connaissances de pointe conçus pour vous aider à réaliser vos rêves.',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
        4 => [
            'sub_title' => '',
            'title' => 'Valoriser les Esprits avec un Apprentissage Sans Fin',
            'highlight_text' => '',
            'description' => 'Inscrivez-vous à des cours qui inspirent, motivent et vous préparent aux défis de demain.',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
        5 => [
            'sub_title' => 'Bienvenue à MyLuc',
            'title' => 'Découvrez Votre Potentiel par l\'Apprentissage',
            'highlight_text' => '',
            'description' => 'MyLuc se consacre à fournir une éducation en ligne de premier ordre aux apprenants du monde entier. Notre mission est de rendre l\'apprentissage de haute qualité accessible et engageant, avec une large gamme de cours dispensés par des experts du secteur.',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
        6 => [
            'sub_title' => 'Bienvenue à MyLuc',
            'title' => 'Découvrez des Connaissances qui Inspirent la Croissance',
            'highlight_text' => '',
            'description' => 'Apprenez à votre rythme et atteignez vos objectifs avec des cours qui vous mettent en premier. Embarquez dans un voyage pour améliorer vos compétences et prenez en main votre avenir.',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
        7 => [
            'sub_title' => 'Meilleure Éducation Numérique',
            'title' => 'Innovation pour Chaque Plateforme',
            'highlight_text' => 'Éducation',
            'description' => 'Inscrivez-vous à des cours qui inspirent, motivent et vous préparent aux défis de demain. Découvrez une nouvelle ère d\'apprentissage avec des outils intuitifs et du contenu guidé par des experts.',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
        8 => [
            'sub_title' => 'Défiez Vos Limites',
            'title' => 'Renforcez-Vous par le',
            'highlight_text' => 'Savoir',
            'description' => 'Transformez vos ambitions en réalité avec des cours en ligne qui s\'adaptent à votre style de vie. Rejoignez une communauté d\'apprenants dédiés à la croissance personnelle et professionnelle.',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
        9 => [
            'sub_title' => '',
            'title' => 'Un Voyage de Découverte et de Joie dans',
            'highlight_text' => 'Notre École',
            'description' => 'Construisez votre carrière avec des expériences d\'apprentissage flexibles et sur mesure dirigées par des instructeurs de classe mondiale.',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
        10 => [
            'sub_title' => '',
            'title' => 'Valorisez les Esprits Brillants dans un Monde d\'',
            'highlight_text' => 'Apprentissage',
            'description' => 'Explorez une variété de cours expertement sélectionnés pour porter votre croissance personnelle et professionnelle vers de nouveaux sommets.',
            'buttons' => ['name' => 'Commencer Maintenant']
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🇫🇷 Traduction des sliders en français...');

        $locale = 'fr';
        $updated = 0;

        foreach ($this->sliderTranslations as $sliderId => $translations) {
            $slider = Slider::find($sliderId);

            if (!$slider) {
                $this->command->warn("Slider ID {$sliderId} non trouvé, ignoré.");
                continue;
            }

            // Mettre à jour ou créer la traduction
            DynamicContentTranslation::updateOrCreate(
                [
                    'translationable_type' => get_class($slider),
                    'translationable_id' => $slider->id,
                    'locale' => $locale,
                ],
                [
                    'data' => $translations,
                    'updated_at' => now(),
                ]
            );

            $updated++;
            $this->command->info("✓ Slider {$sliderId} traduit");
        }

        $this->command->info("✅ Terminé ! {$updated} sliders traduits en français.");

        // Clear cache
        Cache::flush();
        $this->command->info('Cache vidé.');
    }
}

