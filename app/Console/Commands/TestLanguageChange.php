<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\LMS\Models\Language;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TestLanguageChange extends Command
{
    protected $signature = 'test:language {locale?}';
    protected $description = 'Tester le changement de langue et afficher les informations de débogage';

    public function handle()
    {
        $locale = $this->argument('locale');

        $this->info('🔍 Diagnostic du Système de Langue');
        $this->newLine();

        // 1. Vérifier les langues disponibles
        $this->info('📚 Langues Disponibles :');
        $languages = Language::where('status', 1)->get(['id', 'code', 'name', 'status', 'active']);
        $this->table(['ID', 'Code', 'Nom', 'Status', 'Active'], $languages->map(function($lang) {
            return [
                $lang->id,
                $lang->code,
                $lang->name,
                $lang->status ? '✅ Actif' : '❌ Inactif',
                $lang->active ? '⭐ Défaut' : ''
            ];
        }));

        // 2. Vérifier la configuration
        $this->newLine();
        $this->info('⚙️ Configuration :');
        $this->line('App Locale (config): ' . config('app.locale'));
        $this->line('App Locale (actuel): ' . app()->getLocale());
        $this->line('DEFAULT_LANGUAGE (.env): ' . env('DEFAULT_LANGUAGE'));
        $this->line('APP_LOCALE (.env): ' . env('APP_LOCALE'));

        // 3. Vérifier le cache
        $this->newLine();
        $this->info('💾 État du Cache :');
        $this->line('Cache driver: ' . config('cache.default'));
        $this->line('Session driver: ' . config('session.driver'));

        // 4. Compter les traductions
        $this->newLine();
        $this->info('📝 Traductions Disponibles :');
        $frCount = DB::table('translations')->where('lang', 'fr')->count();
        $enCount = DB::table('translations')->where('lang', 'en')->count();
        $arCount = DB::table('translations')->where('lang', 'ar')->count();

        $this->table(['Langue', 'Nombre de Traductions'], [
            ['🇫🇷 Français (fr)', $frCount],
            ['🇬🇧 English (en)', $enCount],
            ['🇸🇦 Arabic (ar)', $arCount],
        ]);

        // 5. Si locale fournie, tester le changement
        if ($locale) {
            $this->newLine();
            $this->info("🔄 Test du changement vers: {$locale}");

            $language = Language::where('code', $locale)->first();
            if (!$language) {
                $this->error("❌ Langue '{$locale}' non trouvée !");
                return 1;
            }

            $this->line('✅ Langue trouvée : ' . $language->name);

            // Tester quelques traductions
            $testKeys = ['dashboard', 'courses', 'students', 'settings'];
            $this->newLine();
            $this->info('🧪 Test de Traductions :');

            foreach ($testKeys as $key) {
                $translation = DB::table('translations')
                    ->where('lang', $locale)
                    ->where('lang_key', $key)
                    ->value('lang_value');

                $this->line("  {$key} → " . ($translation ?? '❌ Manquant'));
            }
        }

        // 6. Recommandations
        $this->newLine();
        $this->info('💡 Recommandations :');
        $this->line('1. Vider tous les caches : php artisan cache:clear');
        $this->line('2. Vider les vues : php artisan view:clear');
        $this->line('3. Vider le cache DB : php artisan tinker → DB::table(\'cache\')->truncate()');
        $this->line('4. Fermer complètement le navigateur');
        $this->line('5. Vider les cookies du navigateur (Ctrl+Shift+Delete)');

        return 0;
    }
}

