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
        Schema::table('forum_posts', function (Blueprint $table) {
            $table->integer('likes')->default(0)->after('description');
            $table->boolean('is_solution')->default(false)->after('likes');
            $table->boolean('is_edited')->default(false)->after('is_solution');
            $table->timestamp('edited_at')->nullable()->after('is_edited');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forum_posts', function (Blueprint $table) {
            $table->dropColumn(['likes', 'is_solution', 'is_edited', 'edited_at']);
        });
    }
};
