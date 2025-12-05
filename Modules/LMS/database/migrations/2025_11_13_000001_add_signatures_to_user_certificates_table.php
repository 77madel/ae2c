<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_certificates', function (Blueprint $table) {
            if (! Schema::hasColumn('user_certificates', 'signatures')) {
                $table->json('signatures')->nullable()->after('certificate_content');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_certificates', function (Blueprint $table) {
            if (Schema::hasColumn('user_certificates', 'signatures')) {
                $table->dropColumn('signatures');
            }
        });
    }
};

