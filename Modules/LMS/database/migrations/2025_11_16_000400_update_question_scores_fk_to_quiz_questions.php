<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('question_scores') || ! Schema::hasTable('quiz_questions')) {
            return;
        }

        if (Schema::hasColumn('question_scores', 'question_id')) {
            // Drop the existing foreign key (toward questions table)
            Schema::table('question_scores', function (Blueprint $table) {
                $table->dropForeign('question_scores_question_id_foreign');
            });

            // Map existing question_ids to quiz_questions.id
            DB::table('question_scores')
                ->leftJoin('quiz_questions', 'quiz_questions.question_id', '=', 'question_scores.question_id')
                ->select('question_scores.id', 'quiz_questions.id as quiz_question_id')
                ->orderBy('question_scores.id')
                ->chunkById(100, function ($rows) {
                    foreach ($rows as $row) {
                        if ($row->quiz_question_id) {
                            DB::table('question_scores')
                                ->where('id', $row->id)
                                ->update(['question_id' => $row->quiz_question_id]);
                        }
                    }
                });

            // Recreate FK toward quiz_questions
            Schema::table('question_scores', function (Blueprint $table) {
                $table->foreign('question_id')
                    ->references('id')
                    ->on('quiz_questions')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('question_scores') || ! Schema::hasTable('questions')) {
            return;
        }

        if (Schema::hasColumn('question_scores', 'question_id')) {
            Schema::table('question_scores', function (Blueprint $table) {
                $table->dropForeign('question_scores_question_id_foreign');
            });

            // Map back to questions.id using quiz_questions.question_id
            DB::table('question_scores')
                ->leftJoin('quiz_questions', 'quiz_questions.id', '=', 'question_scores.question_id')
                ->select('question_scores.id', 'quiz_questions.question_id')
                ->orderBy('question_scores.id')
                ->chunkById(100, function ($rows) {
                    foreach ($rows as $row) {
                        if ($row->question_id) {
                            DB::table('question_scores')
                                ->where('id', $row->id)
                                ->update(['question_id' => $row->question_id]);
                        }
                    }
                });

            Schema::table('question_scores', function (Blueprint $table) {
                $table->foreign('question_id')
                    ->references('id')
                    ->on('questions')
                    ->onDelete('cascade');
            });
        }
    }
};

