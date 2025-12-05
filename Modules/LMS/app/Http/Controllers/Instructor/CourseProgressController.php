<?php

namespace Modules\LMS\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Models\TopicProgress;
use Modules\LMS\Models\ChapterProgress;
use Modules\LMS\Models\Purchase\PurchaseDetails;
use Modules\LMS\Enums\PurchaseType;
use Modules\LMS\Models\Certificate\UserCertificate;

class CourseProgressController extends Controller
{
    /**
     * Vue globale: étudiants qui suivent les cours de l'instructeur et progression agrégée.
     */
    public function myStudents(Request $request)
    {
        $instructorId = Auth::id();
        \Log::info('🔍 [CourseProgressController::myStudents] Début', [
            'instructor_id' => $instructorId,
            'instructor_email' => Auth::user()->email,
        ]);
        
        // Récupérer tous les cours de l'instructeur via la table pivot course_instructors
        $courseIds = \DB::table('course_instructors')
            ->where('instructor_id', $instructorId)
            ->pluck('course_id');
        
        \Log::info('🔍 [CourseProgressController::myStudents] Cours trouvés', [
            'instructor_id' => $instructorId,
            'course_ids' => $courseIds->toArray(),
            'count' => $courseIds->count(),
        ]);

        if ($courseIds->isEmpty()) {
            $students = collect();
            return view('portal::instructor.students-progress', [
                'students' => $students,
                'rows' => collect(),
            ]);
        }

        // Récupérer TOUS les étudiants enrollés dans les cours de l'instructeur (pas seulement ceux avec progression)
        $studentIds = PurchaseDetails::whereIn('course_id', $courseIds)
            ->where(function($query) {
                $query->where('type', 'enrolled')
                      ->orWhere('type', PurchaseType::ENROLLED);
            })
            ->whereNull('deleted_at')
            ->distinct()
            ->pluck('user_id');
        
        \Log::info('🔍 [CourseProgressController::myStudents] Étudiants enrollés trouvés', [
            'instructor_id' => $instructorId,
            'student_ids' => $studentIds->toArray(),
            'count' => $studentIds->count(),
        ]);

        $students = \Modules\LMS\Models\User::whereIn('id', $studentIds)
            ->where('guard', 'student')
            ->with('userable')
            ->paginate(15);

        $rows = $students->map(function ($student) use ($courseIds) {
            $totalTopics = \Modules\LMS\Models\Courses\Topic::whereHas('chapter', function($q) use ($courseIds){
                $q->whereIn('course_id', $courseIds);
            })->count();

            $completedTopics = TopicProgress::where('user_id', $student->id)
                ->whereIn('course_id', $courseIds)
                ->where('status', 'completed')
                ->count();

            $timeSpent = ChapterProgress::where('user_id', $student->id)
                ->whereIn('course_id', $courseIds)
                ->sum('time_spent');

            $progressPct = $totalTopics > 0 ? round(($completedTopics / $totalTopics) * 100, 2) : 0;

            // Top course by completed topics for this student
            $topCourseId = TopicProgress::where('user_id', $student->id)
                ->whereIn('course_id', $courseIds)
                ->where('status', 'completed')
                ->selectRaw('course_id, COUNT(*) as c')
                ->groupBy('course_id')
                ->orderByDesc('c')
                ->limit(1)
                ->value('course_id');
            $topCourseTitle = $topCourseId ? Course::where('id', $topCourseId)->value('title') : null;

            return [
                'student' => $student,
                'completed_topics' => $completedTopics,
                'total_topics' => $totalTopics,
                'avg_progress' => $progressPct,
                'time_spent' => $timeSpent,
                'course_title' => $topCourseTitle,
            ];
        });

        return view('portal::instructor.students-progress', [
            'students' => $students,
            'rows' => $rows,
        ]);
    }
    /**
     * Liste des étudiants inscrits à un cours avec progression.
     */
    public function students(Course $course, Request $request)
    {
        \Log::info('🔍 [CourseProgressController::students] MÉTHODE APPELÉE', [
            'course_id' => $course->id,
            'course_title' => $course->title,
            'instructor_id' => Auth::id(),
            'instructor_email' => Auth::user()->email ?? 'N/A',
            'request_url' => $request->fullUrl(),
        ]);
        
        // Vérifier que l'instructeur est bien associé à ce cours
        $instructorId = Auth::id();
        $instructorEmail = Auth::user()->email;
        
        // Vérifier via la table pivot course_instructors (plus directe)
        $courseInstructors = \DB::table('course_instructors')
            ->where('course_id', $course->id)
            ->get();
        
        $isOwnerViaPivot = $courseInstructors->contains('instructor_id', $instructorId);
        
        // Vérifier via la relation Eloquent
        $isOwnerViaRelation = $course->instructors()->where('users.id', $instructorId)->exists();
        
        \Log::info('🔍 [CourseProgressController::students] Vérification propriétaire', [
            'course_id' => $course->id,
            'course_title' => $course->title,
            'instructor_id' => $instructorId,
            'instructor_email' => $instructorEmail,
            'is_owner_via_pivot' => $isOwnerViaPivot,
            'is_owner_via_relation' => $isOwnerViaRelation,
            'course_instructors_table' => $courseInstructors->toArray(),
            'instructors_linked_via_relation' => $course->instructors()->pluck('users.id')->toArray(),
            'instructors_emails' => $course->instructors()->pluck('email')->toArray(),
        ]);
        
        // Utiliser la vérification via pivot qui est plus directe
        if (!$isOwnerViaPivot && !$isOwnerViaRelation) {
            \Log::warning('❌ [CourseProgressController::students] Accès refusé - Instructeur non associé au cours', [
                'course_id' => $course->id,
                'instructor_id' => $instructorId,
                'instructor_email' => $instructorEmail,
            ]);
            abort(403, 'Vous n\'êtes pas autorisé à voir les étudiants de ce cours.');
        }

        \Log::info('🔍 [CourseProgressController::students] Début récupération étudiants', [
            'course_id' => $course->id,
            'course_title' => $course->title,
            'instructor_id' => Auth::id(),
        ]);

        // Méthode 1: Utiliser la relation enrollments du modèle Course (plus fiable)
        $enrolledStudentsViaRelation = $course->enrollments()
            ->where('guard', 'student')
            ->get();

        \Log::info('🔍 [CourseProgressController::students] Étudiants via relation enrollments', [
            'course_id' => $course->id,
            'count' => $enrolledStudentsViaRelation->count(),
            'student_ids' => $enrolledStudentsViaRelation->pluck('id')->toArray(),
        ]);

        // Méthode 2: Utiliser PurchaseDetails directement (fallback)
        $allEnrollments = PurchaseDetails::withTrashed()
            ->where('course_id', $course->id)
            ->get();

        \Log::info('🔍 [CourseProgressController::students] Tous les PurchaseDetails pour ce cours', [
            'course_id' => $course->id,
            'total_enrollments' => $allEnrollments->count(),
            'enrollments' => $allEnrollments->map(function($e) {
                return [
                    'id' => $e->id,
                    'user_id' => $e->user_id,
                    'type' => $e->type,
                    'enrolled_at' => $e->enrolled_at,
                    'deleted_at' => $e->deleted_at,
                ];
            })->toArray(),
        ]);

        // Utiliser directement PurchaseDetails pour être sûr de récupérer tous les enrollments
        // La relation enrollments peut avoir des problèmes avec wherePivot
        // Essayer d'abord avec 'enrolled' (string) comme dans la base de données
        $studentIds = PurchaseDetails::where('course_id', $course->id)
            ->where('type', 'enrolled') // Utiliser directement 'enrolled' comme dans la DB
            ->whereNull('deleted_at') // Exclure les enrollments supprimés
            ->distinct()
            ->pluck('user_id');

        \Log::info('✅ [CourseProgressController::students] IDs étudiants récupérés via PurchaseDetails (type=enrolled)', [
            'course_id' => $course->id,
            'student_ids' => $studentIds->toArray(),
            'count' => $studentIds->count(),
        ]);

        // Si toujours aucun résultat, essayer avec PurchaseType::ENROLLED
        if ($studentIds->isEmpty()) {
            \Log::info('⚠️ [CourseProgressController::students] Essai avec PurchaseType::ENROLLED');
            $studentIds = PurchaseDetails::where('course_id', $course->id)
                ->where('type', PurchaseType::ENROLLED)
                ->whereNull('deleted_at')
                ->distinct()
                ->pluck('user_id');
            
            \Log::info('✅ [CourseProgressController::students] IDs étudiants récupérés (PurchaseType::ENROLLED)', [
                'course_id' => $course->id,
                'student_ids' => $studentIds->toArray(),
                'count' => $studentIds->count(),
            ]);
        }

        // Si toujours aucun résultat, essayer sans filtre sur type (dernier recours)
        if ($studentIds->isEmpty()) {
            \Log::warning('⚠️ [CourseProgressController::students] Aucun étudiant trouvé, essai sans filtre type');
            $studentIds = PurchaseDetails::where('course_id', $course->id)
                ->whereNull('deleted_at')
                ->whereNotNull('user_id')
                ->distinct()
                ->pluck('user_id');
            
            \Log::info('✅ [CourseProgressController::students] IDs étudiants récupérés sans filtre type', [
                'course_id' => $course->id,
                'student_ids' => $studentIds->toArray(),
                'count' => $studentIds->count(),
            ]);
        }

        \Log::info('🔍 [CourseProgressController::students] IDs étudiants trouvés', [
            'course_id' => $course->id,
            'student_ids' => $studentIds->toArray(),
            'count' => $studentIds->count(),
        ]);

        // Si aucun étudiant trouvé, retourner une collection vide paginée
        if ($studentIds->isEmpty()) {
            \Log::warning('⚠️ [CourseProgressController::students] Aucun étudiant enrollé trouvé pour ce cours', [
                'course_id' => $course->id,
            ]);
            $students = \Modules\LMS\Models\User::where('id', 0) // Requête qui retourne toujours 0 résultat
                ->where('guard', 'student')
                ->paginate(15);
        } else {
            $students = \Modules\LMS\Models\User::whereIn('id', $studentIds)
                ->where('guard', 'student')
                ->with('userable')
                ->paginate(15);
        }

        \Log::info('🔍 [CourseProgressController::students] Étudiants récupérés', [
            'course_id' => $course->id,
            'students_count' => $students->count(),
            'students_ids' => $students->pluck('id')->toArray(),
            'students_emails' => $students->pluck('email')->toArray(),
        ]);

        // Récupérer les certificats pour tous les étudiants de cette page
        $studentIdsForCertificates = $students->pluck('id');
        $certificates = collect();
        if ($studentIdsForCertificates->isNotEmpty()) {
            $certificates = UserCertificate::where('course_id', $course->id)
                ->whereIn('user_id', $studentIdsForCertificates)
                ->get()
                ->keyBy('user_id');
        }

        $rows = $students->map(function ($student) use ($course, $certificates) {
            $totalTopics = \Modules\LMS\Models\Courses\Topic::whereHas('chapter', function($q) use ($course){
                $q->where('course_id', $course->id);
            })->count();

            $completedTopics = TopicProgress::where('user_id', $student->id)
                ->where('course_id', $course->id)
                ->where('status', 'completed')
                ->count();

            $timeSpent = ChapterProgress::where('user_id', $student->id)
                ->where('course_id', $course->id)
                ->sum('time_spent');

            $progressPct = $totalTopics > 0 ? round(($completedTopics / $totalTopics) * 100, 2) : 0;

            // Récupérer le certificat de cet étudiant pour ce cours
            $certificate = $certificates->get($student->id);

            return [
                'student' => $student,
                'completed_topics' => $completedTopics,
                'total_topics' => $totalTopics,
                'avg_progress' => $progressPct,
                'time_spent' => $timeSpent,
                'certificate' => $certificate,
            ];
        });

        \Log::info('✅ [CourseProgressController::students] Retour de la vue', [
            'course_id' => $course->id,
            'students_count' => $students->count(),
            'rows_count' => $rows->count(),
            'students_total' => $students->total(),
        ]);

        return view('portal::instructor.course.students', [
            'course' => $course,
            'students' => $students,
            'rows' => $rows,
            'certificates' => $certificates,
        ]);
    }

    /**
     * Détail de progression d'un étudiant sur un cours.
     */
    public function studentProgress(Course $course, int $studentId)
    {
        // Vérifier que l'instructeur est bien associé à ce cours
        $isOwner = $course->instructors()->where('users.id', Auth::id())->exists();
        if (!$isOwner) {
            abort(403);
        }

        $student = \Modules\LMS\Models\User::with('userable')->findOrFail($studentId);

        $topicProgress = TopicProgress::where('user_id', $studentId)
            ->where('course_id', $course->id)
            ->get();

        $completedTopics = $topicProgress->where('status', 'completed')->count();
        $totalTopics = \Modules\LMS\Models\Courses\Topic::whereHas('chapter', function($q) use ($course){
            $q->where('course_id', $course->id);
        })->count();

        $chapterProgressDetails = ChapterProgress::where('user_id', $studentId)
            ->where('course_id', $course->id)
            ->with('chapter')
            ->orderBy('chapter_id')
            ->get();

        $totalTimeSpent = $chapterProgressDetails->sum('time_spent');
        $progressPct = $totalTopics > 0 ? round(($completedTopics / $totalTopics) * 100, 2) : 0;

        // Récupérer le certificat de l'étudiant pour ce cours
        $certificate = UserCertificate::where('user_id', $studentId)
            ->where('course_id', $course->id)
            ->first();

        return view('portal::instructor.course.student-progress', [
            'course' => $course,
            'student' => $student,
            'topic_progress' => $topicProgress,
            'completed_topics' => $completedTopics,
            'total_topics' => $totalTopics,
            'chapter_progress_details' => $chapterProgressDetails,
            'total_time_spent' => $totalTimeSpent,
            'progress_pct' => $progressPct,
            'certificate' => $certificate,
        ]);
    }
}


