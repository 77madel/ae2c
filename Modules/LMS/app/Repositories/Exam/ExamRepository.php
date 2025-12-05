<?php

namespace Modules\LMS\Repositories\Exam;

use Modules\LMS\Models\Auth\UserCourseExam;
use Modules\LMS\Models\TopicProgress;
use Modules\LMS\Models\ChapterProgress;
use Modules\LMS\Services\CourseValidationService;
use Modules\LMS\Services\CertificateService;
use Modules\LMS\Repositories\BaseRepository;
use Modules\LMS\Repositories\Courses\Topics\Assignment\AssignmentRepository;
use Modules\LMS\Repositories\Courses\Topics\Quizzes\QuizRepository;

class ExamRepository extends BaseRepository
{
    protected static $model = UserCourseExam::class;

    protected static $assignment;
    protected static $quiz;

    protected static $exactSearchFields = [];

    protected static $excludedFields = [
        'save' => ['_token', 'type', 'source', 'file_title'],
        'update' => ['_token', 'type', 'source', 'file_title'],
    ];

    protected static $rules = [
        'save' => [
            'title' => 'required|string',
            'course_id' => 'required|int',
        ],
        'update' => [],
    ];

    /**
     * @param  mixed  $request
     */
    public static function save($request): array
    {
        try {
            switch ($request->type) {
                case 'assignment':
                    // Step 1: Préparer les données de la requête (inclut la génération du titre)
                    self::prepareRequestData($request);
                    
                    // Validation des fichiers de devoir AVANT traitement
                    if (!$request->hasFile('source')) {
                        \Log::warning('Assignment submission - No files provided', [
                            'assignment_id' => $request->assignment_id,
                            'user_id' => $request->user_id
                        ]);
                        return [
                            'status' => 'error',
                            'message' => translate('Veuillez sélectionner au moins un fichier.'),
                            'data' => ['source' => [translate('Le champ fichier est requis.')]]
                        ];
                    }

                    $sourceFiles = $request->file('source');
                    if (!is_array($sourceFiles)) {
                        $sourceFiles = [$sourceFiles];
                    }

                    // Validation des fichiers
                    $rules = [
                        'source' => 'required|array',
                        'source.*' => 'required|file|mimes:pdf,txt,csv,zip,doc,docx,xls,xlsx,ppt,pptx,odt,ods,odp|max:51200' // 50 MB max par fichier
                    ];

                    // Préparer les données pour la validation
                    $validationData = [
                        'source' => $sourceFiles
                    ];
                    
                    $validator = \Illuminate\Support\Facades\Validator::make($validationData, $rules);

                    if ($validator->fails()) {
                        \Log::warning('Assignment submission - Validation failed', [
                            'errors' => $validator->errors()->toArray()
                        ]);
                        return [
                            'status' => 'error',
                            'message' => translate('Veuillez corriger les erreurs ci-dessous.'),
                            'data' => $validator->errors()->toArray()
                        ];
                    }

                    // Step 2: Modifier les règles de validation pour les assignments (title non requis dans la table)
                    static::$rules['save'] = [
                        'course_id' => 'required|integer',
                        'assignment_id' => 'required|integer',
                        'exam_type' => 'required|string',
                        'user_id' => 'required|integer',
                    ];

                    // Step 3: Define options for fetching the user's course exam
                    $options = self::getExamOptions($request);

                    // Step 4: Handle existing exam scenario
                    if ($exam = self::userCourseExam($options)) {
                        self::handleExistingExam($exam, $request);
                        $result = self::update($exam->id, $request->all());
                        if ($result['status'] === 'success') {
                            \Log::info('Assignment updated successfully', ['exam_id' => $exam->id]);
                        }
                        return $result;
                    }
                    
                    // Step 5: Handle new exam scenario
                    $result = self::handleNewExam($request);
                    if ($result['status'] === 'success') {
                        \Log::info('Assignment created successfully', ['exam_id' => $result['data']->id ?? null]);
                    }
                    return $result;
                    
                default:
                    return [
                        'status' => 'error',
                        'message' => translate('Type d\'examen invalide.')
                    ];
            }
        } catch (\Exception $e) {
            \Log::error('Assignment submission exception: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return [
                'status' => 'error',
                'message' => translate('Une erreur est survenue lors de la soumission du devoir.'),
                'data' => $e->getMessage()
            ];
        }
    }

    /**
     * @param  int  $id
     * @param  array  $data
     */
    public static function update($id, $data): array
    {

        static::$rules['update'] = [
            'source' => 'required|array',
            'source.*' => 'required|file|mimes:pdf,txt,csv,zip,doc,docx,xls,xlsx,ppt,pptx,odt,ods,odp|max:51200' // 50 MB max par fichier
        ];
        $updateExam = parent::update($id, $data);

        if ($updateExam['status'] == 'success') {
            $updateExam['data']->update([
                'attempt_number' => $updateExam['data']->attempt_number + 1,
            ]);
        }

        return $updateExam;
    }

    /**
     *  userCourseExam
     *
     * @param  array  $options
     */
    public static function userCourseExam($options)
    {
        if ($userExam = static::$model::with('user', 'sourceFiles', 'assignment')->where($options)->first()) {
            return $userExam;
        }

        return false;
    }

    /**
     *  startExam
     *
     * @param string $type 
     * @param int $id 
     * @param int $courseId 
     * @param mixed $request 
     */
    public static function startExam($type, $id, $courseId, $request)
    {
        // Determine the user ID based on role and request
        $userId = !isInstructor() && !isset($request->student)
            ? authCheck()->id
            : $request->student;

        // Store user ID in session if provided
        if (isset($request->student)) {
            session()->put('user_id', $userId);
        }
        // Validate and process the type
        switch ($type) {
            case 'assignment':
                return self::handleAssignment($id, $courseId, $userId);

            case 'quiz':
                if (isset($request->status) && $request->status == 'start') {
                    static::$model::updateOrCreate(['quiz_id' => $id, 'user_id' => authCheck()->id], [
                        'course_id' => $courseId,
                        'quiz_id' => $id
                    ]);
                }
                return self::handleQuiz($id, $request, $courseId, $userId);

            default:
                return [
                    'status' => 'error',
                    'message' => translate('Invalid type provided')
                ];
        }
    }

    // Helper methods for cleaner logic
    private static function handleAssignment($id, $courseId, $userId)
    {
        $assignment = AssignmentRepository::getById($id, $courseId);

        if (!$assignment) {
            return [
                'status' => 'error',
                'message' => translate('Assignment not found or invalid')
            ];
        }
        $userExam = self::userCourseExam(['assignment_id' => $assignment->id, 'user_id' => $userId]);

        return [
            'status' => 'success',
            'data' => [
                'assignment' => $assignment,
                'userExam' => $userExam ?? null,
                'type' => 'assignment',
            ],
        ];
    }

    private static function handleQuiz($id, $request, $courseId, $userId)
    {
        $response = QuizRepository::first($id, relations: [
            'questions.question',
            'questions.questionScore',
            'questions.questionAnswers.answer',
            'questions.questionAnswers.takeAnswer',
            'topic.chapter.course' => function ($query) {
                $query->select('id', 'title', 'slug');
            }
        ]);
        $quiz = $response['data'] ?? null;

        if (!$quiz || !isset($quiz->questions)) {
            return [
                'status' => 'error',
                'message' => translate('Quiz not found or invalid')
            ];
        }


        $questions = array_chunk($quiz->questions->toArray(), 2, true);
        $userExam = self::userCourseExam(['quiz_id' => $quiz->id, 'user_id' => $userId]);
        return [
            'status' => 'success',
            'data' => [
                'questions' => $questions,
                'userExam' => $userExam ?? null,
                'type' => 'quiz',
                'quiz' => $quiz,
                'chapter_id' => $request->chapter_id ?? null,
                'topic_id' => $request->topic_id ?? null,
                'course_id' => $courseId,
            ],
        ];
    }

    /**
     *  scoreUpdate
     *
     * @param  int  $id  [exam id]
     * @param  mixed  $request
     */
    public function scoreUpdate($id, $request): array
    {
        $userId = session()->get('user_id') ?? authCheck()->id;

        $exam = static::$model::where([
            'id' => $id,
            'user_id' => $userId,
        ])->first();

        if (!$exam) {
            return ['status' => 'error'];
        }

        $exam->update([
            'score' => $request->score,
        ]);

        $exam->refresh();

        $assignment = $exam->assignment()->with('topic.chapter.course')->first();

        if ($assignment) {
            $markAsCompleted = self::hasAssignmentPassed($assignment, $request->score);
            $exam->setRelation('assignment', $assignment);
            self::syncAssignmentProgress($exam, $markAsCompleted);
        }

        session()->forget('user_id');

        return ['status' => 'success'];
    }

    private static function prepareRequestData(&$request)
    {
        // Add essential attributes to the request
        // Note: La table user_course_exams n'a pas de colonne 'title', donc on ne l'ajoute pas
        $request->merge([
            'exam_type' => 'assignment',
            'user_id' => authCheck()->id,
        ]);
        
        \Log::info('Request data prepared for assignment', [
            'assignment_id' => $request->assignment_id,
            'user_id' => $request->user_id,
            'course_id' => $request->course_id
        ]);
    }

    private static function getExamOptions($request)
    {
        // Create and return the options array for fetching user exams
        return [
            'user_id' => $request->user_id,
            'assignment_id' => $request->assignment_id,
        ];
    }

    private static function handleExistingExam($exam, $request)
    {
        // If a source file is uploaded, handle file updates
        if ($request->hasFile('source')) {
            self::updateSourceFiles($exam->id, $request->source,  $request->file_title);
        }
    }

    private static function handleNewExam($request)
    {
        try {
            // Add attempt number for the new exam and save
            $request->merge(['attempt_number' => 1]);

            $userExam = parent::save($request->all());

            if ($userExam['status'] === 'success') {
                // Sauvegarder les fichiers si présents
                if ($request->hasFile('source')) {
                    self::saveSourceFiles($request->source, $userExam['data']->id, $request->file_title);
                }
                self::syncAssignmentProgress($userExam['data'], false);
            }

            return $userExam;
        } catch (\Exception $e) {
            \Log::error('Erreur dans handleNewExam: ' . $e->getMessage());
            return [
                'status' => 'error',
                'message' => translate('Erreur lors de la sauvegarde du devoir.'),
                'data' => $e->getMessage()
            ];
        }
    }

    private static function updateSourceFiles($examId, $sourceFiles, $fileName)
    {
        // Delete existing source files and save the new ones
        AssignmentRepository::deleteSource($examId);
        self::saveSourceFiles($sourceFiles, $examId, $fileName);
    }

    private static function saveSourceFiles($sourceFiles, $examId, $fileName)
    {
        try {
            // Save source files to the repository
            AssignmentRepository::fileSave(
                assignmentId: null,
                sourceFiles: $sourceFiles,
                examId: $examId,
                fileTile: $fileName
            );
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la sauvegarde des fichiers de devoir: ' . $e->getMessage());
            throw $e;
        }
    }

    private static function syncAssignmentProgress(UserCourseExam $exam, bool $markAsCompleted): void
    {
        $exam->loadMissing('assignment.topic.chapter.course');

        $assignmentTopic = $exam->assignment?->topic;
        if (!$assignmentTopic) {
            return;
        }

        $progress = TopicProgress::firstOrNew([
            'user_id' => $exam->user_id,
            'topic_id' => $assignmentTopic->id,
        ]);

        if (!$progress->exists) {
            $progress->chapter_id = $assignmentTopic->chapter_id;
            $progress->course_id = $assignmentTopic->course_id;
            $progress->status = 'not_started';
        }

        if ($markAsCompleted) {
            if (!$progress->started_at) {
                $progress->started_at = now();
            }
            $progress->status = 'completed';
            $progress->completed_at = now();
            if ($progress->started_at) {
                $progress->time_spent = $progress->completed_at->diffInSeconds($progress->started_at);
            }
        } elseif ($progress->status === 'not_started') {
            $progress->status = 'in_progress';
            $progress->started_at = now();
        }

        $progress->save();

        $chapter = $assignmentTopic->chapter;
        if ($chapter) {
            $chapterProgress = ChapterProgress::firstOrNew([
                'user_id' => $exam->user_id,
                'chapter_id' => $chapter->id,
            ]);

            if (!$chapterProgress->exists) {
                $chapterProgress->course_id = $assignmentTopic->course_id;
                $chapterProgress->status = $markAsCompleted ? 'completed' : 'in_progress';
                $chapterProgress->started_at = now();
                if ($markAsCompleted) {
                    $chapterProgress->completed_at = now();
                }
                $chapterProgress->save();
            } else {
                if ($markAsCompleted) {
                    $chapterProgress->markAsCompleted();
                } elseif ($chapterProgress->status === 'not_started') {
                    $chapterProgress->markAsStarted();
                }
            }

            if ($markAsCompleted) {
                $courseValidationService = new CourseValidationService();
                $chapterValidation = $courseValidationService->validateChapter($exam->user_id, $chapter);

                if (isset($chapterValidation['is_completed']) && $chapterValidation['is_completed']) {
                    $chapterProgress->markAsCompleted();
                }

                // Vérifier que le course_id existe avant de valider
                if ($assignmentTopic->course_id) {
                    try {
                        $courseValidation = $courseValidationService->validateCourse($exam->user_id, $assignmentTopic->course_id);
                        
                        // Vérifier que la validation a réussi : pas d'erreur ET is_completed existe
                        $hasError = isset($courseValidation['status']) && $courseValidation['status'] === 'error';
                        
                        if (!$hasError && isset($courseValidation['is_completed'])) {
                            $completion = $courseValidationService->saveCourseCompletion($exam->user_id, $assignmentTopic->course_id, $courseValidation);
                            
                            // Ne générer le certificat que si la completion a été sauvegardée avec succès
                            if ($completion && $courseValidation['is_completed']) {
                                CertificateService::generateCertificate($exam->user_id, $assignmentTopic->course_id);
                            }
                        } else {
                            \Log::warning('CourseValidationService - Validation du cours échouée ou incomplète', [
                                'user_id' => $exam->user_id,
                                'course_id' => $assignmentTopic->course_id,
                                'has_error' => $hasError,
                                'has_is_completed' => isset($courseValidation['is_completed'])
                            ]);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Erreur lors de la validation du cours pour le devoir', [
                            'user_id' => $exam->user_id,
                            'course_id' => $assignmentTopic->course_id ?? null,
                            'error' => $e->getMessage()
                        ]);
                        // Continuer sans bloquer l'enregistrement de la note
                    }
                }
            }
        }
    }

    private static function hasAssignmentPassed($assignment, $score): bool
    {
        if (!$assignment) {
            return false;
        }

        if ($assignment->pass_mark > 0) {
            return is_numeric($score) && (int) $score >= $assignment->pass_mark;
        }

        return $score !== null;
    }
}
