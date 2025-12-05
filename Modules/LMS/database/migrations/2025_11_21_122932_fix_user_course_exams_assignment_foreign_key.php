<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Supprimer la contrainte de clé étrangère incorrecte si elle existe
        Schema::table('user_course_exams', function (Blueprint $table) {
            // Essayer de supprimer la contrainte existante
            try {
                $table->dropForeign(['assignment_id']);
            } catch (\Exception $e) {
                // La contrainte n'existe peut-être pas ou a un nom différent
                // On va essayer avec les noms possibles
                try {
                    DB::statement('ALTER TABLE `user_course_exams` DROP FOREIGN KEY `user_course_exams_assignment_id_foreign`');
                } catch (\Exception $e2) {
                    // Ignorer si la contrainte n'existe pas
                }
            }
        });

        // Ajouter la bonne contrainte de clé étrangère qui référence 'assignments'
        Schema::table('user_course_exams', function (Blueprint $table) {
            $table->foreign('assignment_id')
                  ->references('id')
                  ->on('assignments')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer la contrainte corrigée
        Schema::table('user_course_exams', function (Blueprint $table) {
            try {
                $table->dropForeign(['assignment_id']);
            } catch (\Exception $e) {
                // Ignorer si la contrainte n'existe pas
            }
        });

        // Restaurer l'ancienne contrainte (incorrecte) si nécessaire
        Schema::table('user_course_exams', function (Blueprint $table) {
            $table->foreign('assignment_id')
                  ->references('id')
                  ->on('quizzes')
                  ->onDelete('cascade');
        });
    }
};

