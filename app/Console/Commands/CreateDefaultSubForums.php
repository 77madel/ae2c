<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Modules\LMS\Models\Forum\Forum;
use Modules\LMS\Models\Forum\SubForum;

class CreateDefaultSubForums extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'forum:create-subforums {--forum= : ID du forum spécifique}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer des sous-forums par défaut pour les forums';

    /**
     * Sous-forums par défaut à créer
     */
    protected $defaultSubForums = [
        [
            'name' => 'Questions Générales',
            'description' => 'Posez toutes vos questions générales sur le cours',
            'icon' => '❓'
        ],
        [
            'name' => 'Ressources et Partage',
            'description' => 'Partagez des ressources utiles, liens, documents complémentaires',
            'icon' => '📚'
        ],
        [
            'name' => 'Exercices et Pratique',
            'description' => 'Discussions autour des exercices pratiques et des projets',
            'icon' => '💻'
        ],
        [
            'name' => 'Entraide entre Étudiants',
            'description' => 'Espace d\'entraide et de collaboration entre participants',
            'icon' => '🤝'
        ],
        [
            'name' => 'Problèmes Techniques',
            'description' => 'Bugs, erreurs, problèmes d\'installation ou de configuration',
            'icon' => '🐛'
        ],
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Création des sous-forums par défaut...');
        $this->newLine();

        // Trouver un utilisateur admin existant
        $adminUser = \Modules\LMS\Models\User::whereHas('roles', function($q) {
            $q->where('name', 'admin');
        })->first();
        
        if (!$adminUser) {
            // Fallback: prendre le premier utilisateur
            $adminUser = \Modules\LMS\Models\User::first();
        }
        
        if (!$adminUser) {
            $this->error('❌ Aucun utilisateur trouvé dans la base de données.');
            $this->line('💡 Créez d\'abord un utilisateur admin.');
            return 1;
        }
        
        $this->info("👤 Utilisation de l'utilisateur : {$adminUser->email} (ID: {$adminUser->id})");
        $this->newLine();

        // Récupérer les forums
        if ($this->option('forum')) {
            $forums = Forum::where('id', $this->option('forum'))->get();
            if ($forums->count() === 0) {
                $this->error("❌ Forum #{$this->option('forum')} non trouvé.");
                return 1;
            }
        } else {
            $forums = Forum::all();
        }

        if ($forums->count() === 0) {
            $this->error('❌ Aucun forum trouvé. Créez d\'abord des forums avec : php artisan forum:create-for-courses');
            return 1;
        }

        $this->info("📂 {$forums->count()} forum(s) trouvé(s).");
        $this->newLine();

        $totalCreated = 0;
        $totalSkipped = 0;

        foreach ($forums as $forum) {
            $this->line("📁 Forum : {$forum->title}");
            
            foreach ($this->defaultSubForums as $subForumData) {
                // Vérifier si existe déjà
                $exists = SubForum::where('forum_id', $forum->id)
                    ->where('name', $subForumData['name'])
                    ->exists();

                if ($exists) {
                    $this->line("   ⏭️  {$subForumData['name']} (existe déjà)");
                    $totalSkipped++;
                    continue;
                }

                // Créer le sous-forum
                try {
                    SubForum::create([
                        'forum_id' => $forum->id,
                        'name' => $subForumData['name'],
                        'slug' => Str::slug($subForumData['name'] . '-' . $forum->id),
                        'description' => $subForumData['description'],
                        'icon' => $subForumData['icon'],
                        'author_id' => $adminUser->id,
                    ]);

                    $this->line("   ✅ {$subForumData['icon']} {$subForumData['name']}");
                    $totalCreated++;
                } catch (\Exception $e) {
                    $this->line("   ❌ Erreur : {$e->getMessage()}");
                }
            }
            
            $this->newLine();
        }

        // Résumé
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📊 RÉSUMÉ');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line("✅ Sous-forums créés   : {$totalCreated}");
        $this->line("⏭️  Déjà existants     : {$totalSkipped}");
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->newLine();

        $this->info('🎉 Terminé !');

        return 0;
    }
}

