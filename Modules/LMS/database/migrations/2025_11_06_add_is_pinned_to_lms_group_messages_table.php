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
        Schema::table('lms_group_messages', function (Blueprint $table) {
            $table->boolean('is_pinned')->default(false)->after('attachments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lms_group_messages', function (Blueprint $table) {
            $table->dropColumn('is_pinned');
        });
    }
};

