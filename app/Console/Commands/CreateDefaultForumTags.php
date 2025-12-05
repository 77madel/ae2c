<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Modules\LMS\Models\Forum\ForumTag;

class CreateDefaultForumTags extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'forum:create-tags';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer les tags par défaut pour les forums';

    /**
     * Tags par défaut
     */
    protected $defaultTags = [
        // Par niveau
        ['name' => 'débutant', 'color' => '#3B82F6'],      // Bleu
        ['name' => 'intermédiaire', 'color' => '#F97316'], // Orange
        ['name' => 'avancé', 'color' => '#8B5CF6'],        // Violet
        
        // Par type
        ['name' => 'question', 'color' => '#F59E0B'],      // Amber
        ['name' => 'astuce', 'color' => '#10B981'],        // Vert
        ['name' => 'ressource', 'color' => '#06B6D4'],     // Cyan
        ['name' => 'bug', 'color' => '#EF4444'],           // Rouge
        ['name' => 'résolu', 'color' => '#22C55E'],        // Vert clair
        
        // Par sujet technique
        ['name' => 'installation', 'color' => '#6366F1'],  // Indigo
        ['name' => 'configuration', 'color' => '#8B5CF6'], // Violet
        ['name' => 'performance', 'color' => '#EC4899'],   // Rose
        ['name' => 'sécurité', 'color' => '#DC2626'],      // Rouge foncé
        ['name' => 'database', 'color' => '#0891B2'],      // Cyan foncé
        ['name' => 'api', 'color' => '#7C3AED'],           // Violet foncé
        
        // Général
        ['name' => 'aide', 'color' => '#F59E0B'],          // Amber
        ['name' => 'discussion', 'color' => '#6B7280'],    // Gris
        ['name' => 'projet', 'color' => '#059669'],        // Vert émeraude
        ['name' => 'tuto', 'color' => '#2563EB'],          // Bleu foncé
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🏷️  Création des tags par défaut...');
        $this->newLine();

        $created = 0;
        $skipped = 0;

        foreach ($this->defaultTags as $tagData) {
            // Vérifier si existe déjà
            $exists = ForumTag::where('slug', Str::slug($tagData['name']))->exists();

            if ($exists) {
                $this->line("⏭️  {$tagData['name']} (existe déjà)");
                $skipped++;
                continue;
            }

            // Créer le tag
            try {
                ForumTag::create([
                    'name' => $tagData['name'],
                    'slug' => Str::slug($tagData['name']),
                    'color' => $tagData['color'],
                    'usage_count' => 0,
                ]);

                $this->line("✅ {$tagData['name']} (couleur: {$tagData['color']})");
                $created++;
            } catch (\Exception $e) {
                $this->error("❌ Erreur pour {$tagData['name']} : {$e->getMessage()}");
            }
        }

        $this->newLine();
        
        // Résumé
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📊 RÉSUMÉ');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line("✅ Tags créés      : {$created}");
        $this->line("⏭️  Déjà existants  : {$skipped}");
        $this->line("📦 Total tags      : " . ForumTag::count());
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->newLine();

        $this->info('🎉 Tags créés avec succès !');

        return 0;
    }
}


