<?php

namespace Modules\LMS\Models\Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Modules\LMS\Enums\PurchaseType;
use Modules\LMS\Models\Courses\Bundle\CourseBundle;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Models\Purchase\PurchaseDetails;
use Modules\LMS\Models\User;
use Modules\LMS\Traits\BelongsToOrganization;

class OrganizationEnrollmentLink extends Model
{
    // Ne pas utiliser BelongsToOrganization pour les liens d'inscription
    // car ils doivent être accessibles publiquement

    protected $fillable = [
        'organization_id',
        'name',
        'slug',
        'description',
        'valid_until',
        'max_enrollments',
        'course_id',
        'bundle_id',
        'status',
        'is_default',
        'current_enrollments',
        'quota_locked',
    ];

    protected $casts = [
        'valid_until' => 'datetime',
        'max_enrollments' => 'integer',
        'current_enrollments' => 'integer',
        'quota_locked' => 'boolean',
    ];

    /**
     * Relation avec l'organisation
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Relation avec le cours
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(\Modules\LMS\Models\Courses\Course::class);
    }

    /**
     * Relation avec le bundle
     */
    public function bundle(): BelongsTo
    {
        return $this->belongsTo(CourseBundle::class, 'bundle_id');
    }

    /**
     * Relation avec les participants inscrits via ce lien (système unifié)
     */
    public function participants(): HasMany
    {
        return $this->hasMany(\Modules\LMS\Models\User::class, 'organization_id')
            ->where('userable_type', 'Modules\LMS\Models\Auth\Student');
    }

    /**
     * Scope pour les liens actifs
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope pour les liens non pleins
     */
    public function scopeNotFull($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('max_enrollments')
              ->orWhereRaw('current_enrollments < max_enrollments');
        });
    }

    /**
     * Vérifier si le lien est valide
     */
    public function isValid(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if (! $this->course_id && ! $this->bundle_id) {
            return false;
        }

        if ($this->course_id) {
            $courseOrgId = Course::withoutGlobalScopes()
                ->where('id', $this->course_id)
                ->value('organization_id');

            if ($courseOrgId && $courseOrgId !== $this->organization_id) {
                return false;
            }
        }

        if ($this->valid_until && $this->valid_until < now()) {
            return false;
        }

        if ($this->max_enrollments && $this->current_enrollments >= $this->max_enrollments) {
            return false;
        }

        return true;
    }

    /**
     * Incrémenter le nombre d'inscriptions
     */
    public function incrementEnrollments(): void
    {
        $this->increment('current_enrollments');
    }

    /**
     * Décrémenter le nombre d'inscriptions
     */
    public function decrementEnrollments(): void
    {
        if ($this->current_enrollments > 0) {
            $this->decrement('current_enrollments');
        }
    }

    /**
     * Déterminer si le lien cible un bundle
     */
    public function targetsBundle(): bool
    {
        return ! is_null($this->bundle_id);
    }

    /**
     * Récupérer les cours ciblés par ce lien (cours unique ou bundle)
     */
    public function targetCourses(): Collection
    {
        if ($this->targetsBundle()) {
            $bundle = $this->relationLoaded('bundle')
                ? $this->bundle
                : CourseBundle::withoutGlobalScopes()
                    ->with(['courses' => function ($query) {
                        $query->withoutGlobalScopes();
                    }])
                    ->find($this->bundle_id);
            if ($bundle && ! $this->relationLoaded('bundle')) {
                $this->setRelation('bundle', $bundle);
            }

            return $bundle ? $bundle->courses : collect();
        }

        if ($this->course_id) {
            // Si la relation est chargée mais vide (à cause des global scopes), on la recharge sans scopes
            $course = null;
            if ($this->relationLoaded('course') && $this->course) {
                $course = $this->course;
            } else {
                // Recharger sans global scopes pour garantir qu'on trouve le cours
                $course = Course::withoutGlobalScopes()->find($this->course_id);
                if ($course) {
                    $this->setRelation('course', $course);
                }
            }

            return $course ? collect([$course]) : collect();
        }

        return collect();
    }

    /**
     * Inscrire un utilisateur à tous les cours ciblés par ce lien
     *
     * @return array{created:int,total:int}
     */
    public function enrollUserCourses(User $user): array
    {
        $courses = $this->targetCourses();
        if ($courses->isEmpty()) {
            return ['created' => 0, 'total' => 0];
        }

        $created = 0;
        foreach ($courses as $course) {
            $alreadyEnrolled = PurchaseDetails::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->where('purchase_type', PurchaseType::COURSE)
                ->where(function ($query) {
                    $query->whereNull('status')
                        ->orWhere('status', '!=', 'pending');
                })
                ->exists();

            if ($alreadyEnrolled) {
                continue;
            }

            $enrolledAt = now();
            $courseDue = $enrolledAt->copy()->addDays(config('lms.course_duration_days', 5));
            $graceDue = $enrolledAt->copy()->addDays(
                config('lms.course_duration_days', 5) + config('lms.grace_period_days', 30)
            );

            PurchaseDetails::create([
                'purchase_number' => 'ORG-' . $enrolledAt->timestamp . '-' . $user->id . '-C' . $course->id,
                'purchase_id' => 0,
                'user_id' => $user->id,
                'course_id' => $course->id,
                'bundle_id' => $this->bundle_id,
                'price' => 0,
                'platform_fee' => 0,
                'discount_price' => 0,
                'details' => [
                    'enrollment_type' => 'organization',
                    'enrollment_link_id' => $this->id,
                    'organization_id' => $this->organization_id,
                    'course_title' => $course->title,
                    'bundle_id' => $this->bundle_id,
                    'bundle_title' => $this->bundle?->title,
                    'enrollment_date' => $enrolledAt->toIsoString(),
                ],
                'type' => PurchaseType::ENROLLED,
                'purchase_type' => PurchaseType::COURSE,
                'status' => 'completed',
                'organization_id' => $this->organization_id,
                'enrollment_link_id' => $this->id,
                'enrolled_at' => $enrolledAt,
                'course_due_at' => $courseDue,
                'grace_due_at' => $graceDue,
                'enrollment_status' => 'in_progress',
            ]);

            $created++;
        }

        if ($created > 0) {
            $this->incrementEnrollments();
        }

        return ['created' => $created, 'total' => $courses->count()];
    }
}
