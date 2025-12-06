<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('organization_enrollment_links', function (Blueprint $table) {
            if (!Schema::hasColumn('organization_enrollment_links', 'is_default')) {
                $table->boolean('is_default')->default(false)->after('status');
            }
            $table->unique(['organization_id', 'course_id', 'is_default'], 'org_course_default_unique');
        });
    }

    public function down(): void
    {
        Schema::table('organization_enrollment_links', function (Blueprint $table) {
            $table->dropUnique('org_course_default_unique');
            if (Schema::hasColumn('organization_enrollment_links', 'is_default')) {
                $table->dropColumn('is_default');
            }
        });
    }
};

