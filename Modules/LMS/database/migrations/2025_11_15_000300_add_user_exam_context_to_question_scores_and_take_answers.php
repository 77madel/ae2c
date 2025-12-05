<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('question_scores', function (Blueprint $table) {
            $table->foreignId('user_course_exam_id')
                ->nullable()
                ->after('question_id')
                ->constrained('user_course_exams')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->after('user_course_exam_id')
                ->constrained('users')
                ->cascadeOnDelete();
        });

        Schema::table('take_answers', function (Blueprint $table) {
            $table->foreignId('user_course_exam_id')
                ->nullable()
                ->change();
            $table->foreignId('user_id')
                ->nullable()
                ->after('user_course_exam_id')
                ->constrained('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('take_answers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->foreignId('user_course_exam_id')
                ->nullable(false)
                ->change();
        });

        Schema::table('question_scores', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('user_course_exam_id');
        });
    }
};

