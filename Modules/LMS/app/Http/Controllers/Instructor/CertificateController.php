<?php

namespace Modules\LMS\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Modules\LMS\Models\Certificate\UserCertificate;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Scopes\CourseVisibilityScope;

class CertificateController extends Controller
{
    /**
     * Liste des certificats rattachés aux cours de l'instructeur.
     */
    public function index(): View
    {
        $instructor = Auth::user();

        $courseIds = Course::withoutGlobalScope(CourseVisibilityScope::class)
            ->whereHas('instructors', function ($query) use ($instructor) {
                $query->where('users.id', $instructor->getKey());
            })
            ->pluck('id');

        $certificates = UserCertificate::query()
            ->with(['user.userable', 'course'])
            ->whereIn('course_id', $courseIds)
            ->latest('certificated_date')
            ->paginate(20);

        return view('portal::instructor.certificates.index', compact('certificates'));
    }
}


