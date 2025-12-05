<?php

namespace Modules\LMS\Services;

use Illuminate\Support\Str;
use Modules\LMS\Models\Auth\OrganizationEnrollmentLink;
use Modules\LMS\Models\Courses\Course;

class OrganizationCourseLinkService
{
    public static function ensureForCourse(Course $course): ?OrganizationEnrollmentLink
    {
        // Recharger le cours pour s'assurer d'avoir l'organization_id à jour
        $course->refresh();

        if (! $course->organization_id) {
            return null;
        }

        return OrganizationEnrollmentLink::withoutGlobalScopes()->firstOrCreate(
            [
                'organization_id' => $course->organization_id,
                'course_id' => $course->id,
                'is_default' => true,
            ],
            [
                'name' => $course->title ?? 'Lien d\'inscription',
                'slug' => Str::random(12),
                'status' => 'active',
                'description' => "Lien d'inscription automatique pour le cours: " . ($course->title ?? ''),
            ]
        );
    }

    public static function getForCourse(?Course $course): ?OrganizationEnrollmentLink
    {
        if (! $course) {
            return null;
        }

        // Recharger le cours pour s'assurer d'avoir l'organization_id à jour
        $course->refresh();

        if (! $course->organization_id) {
            return null;
        }

        // Si aucun lien n'existe, en créer un automatiquement
        $link = OrganizationEnrollmentLink::withoutGlobalScopes()
            ->where('organization_id', $course->organization_id)
            ->where('course_id', $course->id)
            ->where('is_default', true)
            ->first();

        // Si aucun lien n'existe, en créer un
        if (! $link) {
            $link = self::ensureForCourse($course);
        }

        return $link;
    }
}

