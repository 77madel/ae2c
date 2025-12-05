<?php

declare(strict_types=1);

/**
 * Script de preload OPcache simplifié pour Laravel.
 *
 * ⚠️ Charge uniquement les classes qui n'ont pas de dépendances non résolues.
 * Ajustez $coreFiles / $appFiles selon vos besoins.
 */

$appPath = __DIR__;

// Charger l'autoloader Composer pour éviter les "Unknown parent/interface"
require $appPath . '/vendor/autoload.php';

// Liste de fichiers cœur Laravel à précharger (trier parents -> enfants)
$coreFiles = [
    '/vendor/laravel/framework/src/Illuminate/Contracts/Support/Arrayable.php',
    '/vendor/laravel/framework/src/Illuminate/Support/Enumerable.php',
    '/vendor/laravel/framework/src/Illuminate/Support/Traits/EnumeratesValues.php',
    '/vendor/laravel/framework/src/Illuminate/Collections/Collection.php',
    '/vendor/laravel/framework/src/Illuminate/Support/Facades/Facade.php',
    '/vendor/laravel/framework/src/Illuminate/Foundation/Auth/User.php',
    '/vendor/laravel/framework/src/Illuminate/Container/Container.php',
    '/vendor/laravel/framework/src/Illuminate/Foundation/Application.php',
    '/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasAttributes.php',
    '/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php',
];

// Fichiers application à précharger (optionnels)
$appFiles = [
    '/app/Models/User.php',
    '/app/Models/Instructor.php',
    '/app/Models/Webinar.php',
    '/app/Models/WebinarPlatformIntegration.php',
    '/app/Models/WebinarRegistration.php',
];

/**
 * Compile de façon silencieuse un fichier.
 */
function preloadFile(string $file): void
{
    if (is_file($file)) {
        try {
            opcache_compile_file($file);
        } catch (\Throwable $e) {
            // Ignorer les erreurs silencieusement pour éviter d'inonder les logs
        }
    }
}

foreach ($coreFiles as $file) {
    preloadFile($appPath . $file);
}

foreach ($appFiles as $file) {
    preloadFile($appPath . $file);
}

echo "Preload completed!\n";


