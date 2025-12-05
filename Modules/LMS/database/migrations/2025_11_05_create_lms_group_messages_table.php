<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lms_group_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_id');
            $table->foreign('group_id')->references('id')->on('lms_group_conversations')->onDelete('cascade');
            $table->unsignedBigInteger('sender_id'); // User ID (instructor ou student)
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');
            $table->text('content');
            $table->json('attachments')->nullable();
            $table->timestamps();
        });

        // Ajouter la clé étrangère pour last_message_id dans lms_group_conversations
        Schema::table('lms_group_conversations', function (Blueprint $table) {
            $table->foreign('last_message_id')->references('id')->on('lms_group_messages')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lms_group_conversations', function (Blueprint $table) {
            $table->dropForeign(['last_message_id']);
        });
        
        Schema::dropIfExists('lms_group_messages');
    }
};

