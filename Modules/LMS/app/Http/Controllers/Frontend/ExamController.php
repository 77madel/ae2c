<?php

namespace Modules\LMS\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\LMS\Repositories\Exam\ExamRepository;

class ExamController extends Controller
{
    public function examStart($type, $exam_type_id, $courseId, Request $request)
    {


        $result = ExamRepository::startExam($type, $exam_type_id, $courseId, $request);

        if ($result['status'] != 'success') {
            return redirect()->route('home.index');
        }
        if ($type == "assignment") {
            $data = $result['data'];
            return view('theme::exam.assignment.index', compact('data', 'type', 'exam_type_id'));
        } elseif ($type == "quiz") {
            $data = $result['data'];
            $again = isset($request->status) && $request->status === 'try';
            $start = isset($request->status) && $request->status === 'start';
            return view('theme::exam.quiz.index', compact('data', 'type', 'exam_type_id', 'start', 'again'));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $exam = ExamRepository::save($request);
            
            if ($exam['status'] == 'success') {
                return response()->json([
                    'status' => 'success',
                    'message' => translate('Devoir soumis avec succès.'),
                    'type' => true
                ]);
            } else {
                // Gérer les erreurs de validation ou autres erreurs
                $message = $exam['message'] ?? translate('Erreur lors de la soumission du devoir.');
                $errorData = $exam['data'] ?? [];
                
                \Log::warning('Submission de devoir - Erreur', [
                    'status' => $exam['status'] ?? 'unknown',
                    'message' => $message,
                    'data' => $errorData
                ]);

                // Si c'est un tableau d'erreurs de validation (format Laravel)
                if (is_array($errorData) && !empty($errorData)) {
                    // Formater les erreurs de validation pour l'affichage
                    $formattedErrors = [];
                    foreach ($errorData as $field => $errors) {
                        if (is_array($errors)) {
                            $formattedErrors[$field] = is_array($errors) ? implode(', ', $errors) : $errors;
                        } else {
                            $formattedErrors[$field] = $errors;
                        }
                    }
                    
                    return response()->json([
                        'status' => 'error',
                        'message' => translate('Veuillez corriger les erreurs ci-dessous.'),
                        'data' => $formattedErrors
                    ], 422);
                }
                
                // Message d'erreur simple
                if (is_string($errorData)) {
                    $message = $errorData;
                }
                
                return response()->json([
                    'status' => 'error',
                    'message' => $message
                ], 422);
            }
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la soumission du devoir: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'status' => 'error',
                'message' => translate('Une erreur est survenue lors de la soumission du devoir. Veuillez réessayer.')
            ]);
        }
    }
}
