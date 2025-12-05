<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organization_enrollment_links', function (Blueprint $table) {
            $table->foreignId('bundle_id')
                ->nullable()
                ->after('course_id')
                ->constrained('course_bundles')
                ->nullOnDelete();
        });

        Schema::table('organization_course_purchases', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
        });

        DB::statement('ALTER TABLE organization_course_purchases MODIFY course_id BIGINT UNSIGNED NULL');

        Schema::table('organization_course_purchases', function (Blueprint $table) {
            $table->foreign('course_id')
                ->references('id')
                ->on('courses')
                ->onDelete('cascade');

            $table->foreignId('bundle_id')
                ->nullable()
                ->after('course_id')
                ->constrained('course_bundles')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('organization_course_purchases', function (Blueprint $table) {
            $table->dropForeign(['bundle_id']);
            $table->dropForeign(['course_id']);
            $table->dropColumn('bundle_id');
        });

        DB::statement('ALTER TABLE organization_course_purchases MODIFY course_id BIGINT UNSIGNED NOT NULL');

        Schema::table('organization_course_purchases', function (Blueprint $table) {
            $table->foreign('course_id')
                ->references('id')
                ->on('courses')
                ->onDelete('cascade');
        });

        Schema::table('organization_enrollment_links', function (Blueprint $table) {
            $table->dropForeign(['bundle_id']);
            $table->dropColumn('bundle_id');
        });
    }
};

