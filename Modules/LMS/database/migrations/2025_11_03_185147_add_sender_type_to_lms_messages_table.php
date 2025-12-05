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
        Schema::table('lms_messages', function (Blueprint $table) {
            $table->string('sender_type')->default('student')->after('sender_id'); // 'student' ou 'instructor'
            $table->string('receiver_type')->default('instructor')->after('receiver_id'); // 'student' ou 'instructor'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lms_messages', function (Blueprint $table) {
            $table->dropColumn(['sender_type', 'receiver_type']);
        });
    }
};
