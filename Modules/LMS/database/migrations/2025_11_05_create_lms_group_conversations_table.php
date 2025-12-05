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
        Schema::create('lms_group_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Titre du groupe
            $table->unsignedBigInteger('course_id'); // Cours associé
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->unsignedBigInteger('instructor_id'); // Créateur (instructor user_id)
            $table->foreign('instructor_id')->references('id')->on('users')->onDelete('cascade');
            $table->boolean('is_pinned')->default(false); // Épinglé ou non
            $table->unsignedBigInteger('last_message_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lms_group_conversations');
    }
};

