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
        // Solution simple: supprimer tous les messages existants et recréer les contraintes
        DB::table('lms_conversations')->update(['last_message_id' => null]);
        DB::table('lms_messages')->delete();
        
        // Supprimer les anciennes contraintes
        try {
            Schema::table('lms_messages', function (Blueprint $table) {
                $table->dropForeign(['sender_id']);
            });
        } catch (\Exception $e) {
            // Ignore si la contrainte n'existe pas
        }
        
        try {
            Schema::table('lms_messages', function (Blueprint $table) {
                $table->dropForeign(['receiver_id']);
            });
        } catch (\Exception $e) {
            // Ignore si la contrainte n'existe pas
        }
        
        // Recréer les contraintes pointant vers users
        Schema::table('lms_messages', function (Blueprint $table) {
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('receiver_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lms_messages', function (Blueprint $table) {
            $table->dropForeign(['sender_id']);
            $table->dropForeign(['receiver_id']);
            
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('receiver_id')->references('id')->on('instructors')->onDelete('cascade');
        });
    }
};
