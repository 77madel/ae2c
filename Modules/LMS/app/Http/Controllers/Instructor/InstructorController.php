<?php

namespace Modules\LMS\Http\Controllers\Instructor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Modules\LMS\Repositories\Auth\UserRepository;
use Modules\LMS\Repositories\Exam\ExamRepository;
use Modules\LMS\Repositories\Courses\CourseRepository;
use Modules\LMS\Repositories\SearchSuggestionRepository;
use Modules\LMS\Repositories\Courses\Topics\TopicRepository;
use Modules\LMS\Repositories\Courses\Topics\Quizzes\QuizRepository;
use Modules\LMS\Repositories\Courses\Topics\Assignment\AssignmentRepository;
use Modules\LMS\Models\Webinar;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Scopes\CourseVisibilityScope;
use Modules\LMS\Models\TopicProgress;
use Modules\LMS\Models\ChapterProgress;

class InstructorController extends Controller
{
    public function __construct(
        protected SearchSuggestionRepository $suggestion,
        protected UserRepository $user,
        protected AssignmentRepository $assignment,
        protected ExamRepository $exam,
        protected TopicRepository $topic,
        protected CourseRepository $course,
        protected QuizRepository $quiz
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = $this->user->dashboardInfoInstructor();

        // Add webinar statistics
        $webinars = Webinar::where('instructor_id', Auth::id())->get();
        $data['webinar_stats'] = [
            'total' => $webinars->count(),
            'published' => $webinars->where('is_published', true)->count(),
            'drafts' => $webinars->where('is_published', false)->count(),
            'participants' => $webinars->sum('current_participants')
        ];

        // Récupérer les étudiants et leur progression
        $instructorId = Auth::id();
        $studentsProgress = [];
        $enrolledStudents = collect();

        // 1. Récupérer tous les cours de l'instructeur avec les relations nécessaires
        $courses = Course::withoutGlobalScope(CourseVisibilityScope::class)
        ->whereHas('instructors', function ($query) use ($instructorId) {
            $query->where('instructor_id', $instructorId);
        })
        ->with(['enrollments.userable', 'chapters.topics'])
        ->get();

        // 2. Créer une collection unique d'étudiants enrôlés
        $enrolledStudents = $courses->flatMap(function ($course) {
            return $course->enrollments;
        })->unique('id');

        // 3. Préparer les données de progression
        if ($courses->isNotEmpty()) {
            // Itérer sur les cours pour calculer la progression de chaque étudiant par cours
            foreach ($courses as $course) {
                $totalTopics = $course->chapters->flatMap(function ($chapter) {
                    return $chapter->topics;
                })->count();

                if ($totalTopics > 0) {
                    foreach ($course->enrollments as $student) {
                        $completedTopics = TopicProgress::where('user_id', $student->id)
                            ->where('course_id', $course->id)
                            ->where('status', 'completed')
                            ->count();
                        
                        $timeSpent = ChapterProgress::where('user_id', $student->id)
                            ->where('course_id', $course->id)
                            ->sum('time_spent');

                        $progressPct = round(($completedTopics / $totalTopics) * 100, 2);

                        $studentsProgress[] = [
                            'student' => $student,
                            'course' => $course, // Ajout de l'info du cours
                            'completed_topics' => $completedTopics,
                            'total_topics' => $totalTopics,
                            'progress' => $progressPct,
                            'time_spent' => $timeSpent,
                        ];
                    }
                }
            }
        }
        
        // Trier les étudiants par progression (plus élevée en premier) et ne prendre que les 10 premiers
        $studentsProgress = collect($studentsProgress)->sortByDesc('progress')->take(10);
        
        $data['enrolled_students'] = $enrolledStudents;
        $data['students_progress'] = $studentsProgress;
        $data['total_enrolled_students'] = $enrolledStudents->count();

        return view('portal::instructor.index', compact('data'));
    }

    /**
     * searchingSuggestion
     *
     * @param  mixed  $request
     */
    public function searchingSuggestion(Request $request)
    {
        $results = $this->suggestion->searchSuggestion($request);
        return response()->json($results);
    }

    /**
     * logout
     */
    public function logout()
    {
        Auth::logout();
        Session::flush();
        return redirect('/');
    }

    /**
     * students
     */
    public function students()
    {
        $students = $this->user->enrolledStudents();
        return view('portal::instructor.student.student-list', compact('students'));
    }

    /**
     *  View Student Profile.
     */
    public function profile($id)
    {
        $user = $this->user->studentProfileView($id);

        return view('portal::admin.student.profile', compact('user'));
    }

    /**
     * courseAssignments
     */
    public function courseAssignments(Request $request)
    {
        $request = $request->merge(['instructors' => [authCheck()->id]]);
        $assignments = $this->topic->getTopicByCourse(coursesId: $this->course->getCoursesId($request), type: 'assignment', item: 10);
        return view('portal::instructor.assignment.index', compact('assignments'));
    }

    /**
     * Method studentAssignments
     *
     * @param  int  $assignmentId
     */
    public function studentAssignments($assignmentId)
    {
        $assignment = $this->assignment->first($assignmentId, relations: ['userAssignments']);
        
        if ($assignment['data']) {
            $studentAssignments = $assignment['data']->userAssignments()
                ->with(['user.userable', 'course'])
                ->paginate(10);
        } else {
            $studentAssignments = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]),
                0,
                10,
                1,
                ['path' => request()->url(), 'query' => request()->query()]
            );
        }
        
        $assignment = $assignment['data'];

        return view('portal::instructor.assignment.student-assignment', compact('assignment', 'studentAssignments'));
    }

    /**
     *  assignmentMark
     *
     * @param  int  $id
     */
    public function assignmentMark($id, Request $request)
    {
        $result = $this->exam->scoreUpdate($id, $request);
        if ($result['status'] !== 'success') {
            return $result;
        }
        return response()->json([
            'status' => $result['status'],
            'url' => route('instructor.assignments')
        ]);
    }

    public function wishlists()
    {
        $response =  UserRepository::wishlist();
        $wishlists = $response['data'] ?? [];
        return view('portal::instructor.wishlist.index', compact('wishlists'));
    }
    public function removeWishlist($id)
    {
        $response =  UserRepository::removeWishlist($id);
        $response['url'] = route('instructor.wishlist');
        return  response()->json($response);
    }
}
