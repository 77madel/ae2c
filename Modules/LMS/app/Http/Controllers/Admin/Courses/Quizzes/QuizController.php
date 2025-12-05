<?php

namespace Modules\LMS\Http\Controllers\Admin\Courses\Quizzes;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\LMS\Repositories\Courses\CourseRepository;
use Modules\LMS\Repositories\Courses\Topics\TopicRepository;
use Modules\LMS\Repositories\Courses\Topics\Quizzes\QuizRepository;
use Modules\LMS\Scopes\CourseVisibilityScope;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(protected QuizRepository $quiz, protected TopicRepository $topic, protected CourseRepository $course,) {}

    /**
     * Liste des quiz (fallback pour les routes RESTful).
     */
    public function index(Request $request)
    {
        return $this->quizList($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {

        $quiz = $this->quiz->save($request->all());
        return response()->json($quiz);
    }

    /**
     * Show the specified resource.
     */
    public function show($id): JsonResponse
    {
        $quiz = $this->quiz->first($id);

        return response()->json($quiz);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request): JsonResponse
    {
        $quiz = $this->quiz->update($id, $request->all());

        return response()->json($quiz);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $quiz = $this->quiz->delete(id: $id);

        return response()->json($quiz);
    }

    /**
     *  quizStoreResult
     *
     * @param int $id
     * @param Request $request
     *
     */
    public function quizStoreResult($id, Request $request)
    {
        $this->quiz->finalSubmit($id, $request);

        return redirect()->route('student.quiz.result');
    }

    /**
     * submitQuizAnswer
     *
     * @param  int  $quizId
     * @param  string  $type
     */
    public function submitQuizAnswer($quizId, $type, Request $request)
    {
        return $this->quiz->submitQuizAnswer($quizId, $type, $request);
    }

    /**
     * Récupérer le score actuel du quiz pour l'utilisateur
     */
    public function getQuizScore($quizId)
    {
        try {
            $userQuiz = \Modules\LMS\Models\Auth\UserCourseExam::where('quiz_id', $quizId)
                ->where('user_id', authCheck()->id)
                ->first();

            if ($userQuiz) {
                return response()->json([
                    'status' => 'success',
                    'score' => $userQuiz->score ?? 0
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Quiz non trouvé'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la récupération du score'
            ]);
        }
    }

    /**
     * studentQuizzes
     *
     * @param int $id
     */
    public function quizList(Request $request)
    {
        $request = $request->merge(['instructors' => [authCheck()->id]]);
        $quizzes = $this->topic->getTopicByCourse(coursesId: $this->course->getCoursesId($request), type: 'quiz');
        
        // Charger les étudiants pour chaque quiz depuis user_course_exams
        foreach ($quizzes as $topic) {
            // Forcer le chargement de la relation course si elle n'est pas déjà chargée
            if (!$topic->relationLoaded('course') && $topic->course_id) {
                $topic->load(['course' => function($query) {
                    $query->withoutGlobalScope(CourseVisibilityScope::class)->withTrashed();
                }]);
            }
            
            $quiz = $topic->topicable ?? null;
            
            if ($quiz && $quiz instanceof \Modules\LMS\Models\Courses\Topics\Quiz) {
                // Utiliser le course_id du topic directement
                $courseId = $topic->course_id ?? null;
                
                if ($courseId) {
                    // Charger uniquement les étudiants qui ont fait ce quiz pour ce cours depuis user_course_exams
                    $studentQuizzes = \Modules\LMS\Models\Auth\UserCourseExam::where('quiz_id', $quiz->id)
                        ->where('course_id', $courseId)
                        ->where('exam_type', 'quiz')
                        ->with(['user.userable', 'course'])
                        ->get();
                    
                    $topic->studentQuizzes = $studentQuizzes;
                } else {
                    // Si pas de course_id, collection vide
                    $topic->studentQuizzes = collect([]);
                }
            } else {
                $topic->studentQuizzes = collect([]);
            }
        }
        
        return view('portal::instructor.quiz.index', compact('quizzes'));
    }

    /**
     * studentQuizzes
     *
     * @param  int  $id
     */
    public function studentQuizzes($id, Request $request)
    {
        $request = $request->merge(['instructors' => [$request->user()->id]]);
        $coursesId = $this->course->getCoursesId($request);
        $quiz = $this->quiz->quizById(id: $id, coursesId: $coursesId);
        
        if ($quiz) {
            $studentQuizzes = $quiz->studentQuizzes()
                ->with(['user.userable', 'course'])
                ->paginate(10);
        } else {
            $studentQuizzes = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]),
                0,
                10,
                1,
                ['path' => request()->url(), 'query' => request()->query()]
            );
        }
        
        return view('portal::instructor.quiz.student-quiz', compact('quiz', 'studentQuizzes'));
    }
}
