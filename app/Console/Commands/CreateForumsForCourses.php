<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Models\Forum\Forum;

class CreateForumsForCourses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'forum:create-for-courses {--force : Créer même si un forum existe déjà}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer automatiquement un forum pour chaque cours existant';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Création des forums pour les cours existants...');
        $this->newLine();

        // Récupérer tous les cours
        $courses = Course::with('instructors.userable')->get();
        
        if ($courses->count() === 0) {
            $this->error('❌ Aucun cours trouvé dans la base de données.');
            return 1;
        }

        $this->info("📚 {$courses->count()} cours trouvés.");
        $this->newLine();

        $created = 0;
        $skipped = 0;
        $errors = 0;

        // Barre de progression
        $bar = $this->output->createProgressBar($courses->count());
        $bar->start();

        foreach ($courses as $course) {
            // Vérifier si un forum existe déjà
            $existingForum = Forum::where('course_id', $course->id)->first();

            if ($existingForum && !$this->option('force')) {
                $skipped++;
                $bar->advance();
                continue;
            }

            try {
                // Créer ou mettre à jour le forum
                if ($existingForum && $this->option('force')) {
                    // Mettre à jour
                    $existingForum->update([
                        'title' => "Forum - {$course->title}",
                        'slug' => Str::slug("forum-{$course->title}-{$course->id}"),
                        'description' => "Espace de discussion pour le cours \"{$course->title}\". Posez vos questions, partagez vos astuces et échangez avec les autres participants et les formateurs.",
                        'status' => 1,
                    ]);
                    
                    $this->line("\n✏️  Forum mis à jour pour : {$course->title}");
                } else {
                    // Créer nouveau forum
                    $forum = Forum::create([
                        'title' => "Forum - {$course->title}",
                        'slug' => Str::slug("forum-{$course->title}-{$course->id}"),
                        'description' => "Espace de discussion pour le cours \"{$course->title}\". Posez vos questions, partagez vos astuces et échangez avec les autres participants et les formateurs.",
                        'course_id' => $course->id,
                        'status' => 1,
                    ]);

                    $this->line("\n✅ Forum créé pour : {$course->title}");
                }

                $created++;
            } catch (\Exception $e) {
                $this->line("\n❌ Erreur pour {$course->title} : {$e->getMessage()}");
                $errors++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Résumé
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📊 RÉSUMÉ');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line("✅ Forums créés     : {$created}");
        $this->line("⏭️  Forums existants : {$skipped}");
        if ($errors > 0) {
            $this->line("❌ Erreurs          : {$errors}");
        }
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->newLine();

        if ($skipped > 0 && !$this->option('force')) {
            $this->comment('💡 Astuce : Utilisez --force pour mettre à jour les forums existants');
        }

        $this->info('🎉 Terminé !');

        return 0;
    }
}


