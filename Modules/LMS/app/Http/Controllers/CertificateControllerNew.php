<?php

namespace Modules\LMS\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\LMS\Models\Certificate\UserCertificate;
use Illuminate\Routing\Controller;

class CertificateControllerNew extends Controller
{
    /**
     * Télécharger le certificat en PDF
     */
    public function downloadPdf($certificateId)
    {
        // Augmenter la limite mémoire pour la génération PDF
        ini_set('memory_limit', '1024M');
        
        try {
            // Récupérer le certificat avec ses relations
            $certificate = UserCertificate::with(['course.instructors.userable'])->findOrFail($certificateId);
            
            // Vérifier que l'utilisateur a le droit de télécharger ce certificat
            if (authCheck()->id !== $certificate->user_id) {
                abort(403, 'Vous n\'avez pas le droit de télécharger ce certificat.');
            }
            
            // Préparer les données pour le PDF
            $user = authCheck();
            $completion_date = $certificate->certificated_date ? $certificate->certificated_date->format('d/m/Y') : date('d/m/Y');
            
            // Récupérer l'instructeur du cours - COMMENCER PAR LA RELATION DIRECTE COURSE
            $instructor_name = 'Instructeur';
            
            // Essayer d'abord directement via la relation course du certificat (déjà chargée à la ligne 22)
            if ($certificate->course) {
                try {
                    $certificate->course->loadMissing('instructors.userable');
                    $instructors = $certificate->course->instructors;
                    if ($instructors && $instructors->count() > 0) {
                        $instructor = $instructors->first();
                        if ($instructor && $instructor->userable) {
                            $instructor_name = trim(($instructor->userable->first_name ?? '') . ' ' . ($instructor->userable->last_name ?? ''));
                            \Log::info('✅ Instructeur trouvé via course direct (downloadPdf):', ['instructor_name' => $instructor_name]);
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Erreur via course direct (downloadPdf):', ['error' => $e->getMessage()]);
                }
            }
            
            // Si pas trouvé, essayer via le quiz si disponible
            if ($instructor_name === 'Instructeur' && $certificate->quiz_id) {
                \Log::info('Debug certificat - quiz_id:', ['quiz_id' => $certificate->quiz_id]);
                try {
                    $quiz = \Modules\LMS\Models\Courses\Topics\Quiz::find($certificate->quiz_id);
                    \Log::info('Debug certificat - quiz trouvé:', ['quiz' => $quiz ? 'oui' : 'non']);
                    
                    if ($quiz && $quiz->chapter && $quiz->chapter->course) {
                        $course = $quiz->chapter->course;
                        \Log::info('Debug certificat - cours trouvé via quiz:', ['course_id' => $course->id, 'course_title' => $course->title]);
                        
                        // Charger les instructeurs avec leurs relations userable
                        $instructors = $course->instructors()->with('userable')->get();
                        \Log::info('Debug certificat - instructeurs trouvés:', ['count' => $instructors->count()]);
                        
                        if ($instructors->count() > 0) {
                            $instructor = $instructors->first();
                            \Log::info('Debug certificat - instructeur:', ['instructor_id' => $instructor->id, 'userable_type' => $instructor->userable_type]);
                            
                            if ($instructor && $instructor->userable) {
                                $instructor_name = trim(($instructor->userable->first_name ?? '') . ' ' . ($instructor->userable->last_name ?? ''));
                                \Log::info('Debug certificat - nom instructeur via quiz:', ['instructor_name' => $instructor_name]);
                            } else {
                                \Log::warning('Debug certificat - userable null:', ['instructor' => $instructor ? 'exists' : 'null']);
                            }
                        } else {
                            \Log::warning('Debug certificat - aucun instructeur trouvé pour le cours');
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Erreur lors de la récupération de l\'instructeur via quiz', ['error' => $e->getMessage()]);
                }
            }
            
            // Si toujours pas trouvé, essayer via UserCourseExam
            if ($instructor_name === 'Instructeur') {
                \Log::info('Debug certificat - recherche via UserCourseExam');
                
                try {
                    // Chercher via UserCourseExam qui a le même user_id et un cours
                    $userExam = \Modules\LMS\Models\Auth\UserCourseExam::where('user_id', $certificate->user_id)
                        ->with(['course.instructors.userable'])
                        ->first();
                    
                    \Log::info('Debug certificat - UserCourseExam trouvé:', [
                        'exam_id' => $userExam ? $userExam->id : 'null',
                        'course_id' => $userExam && $userExam->course ? $userExam->course->id : 'null',
                        'course_title' => $userExam && $userExam->course ? $userExam->course->title : 'null'
                    ]);
                    
                    if ($userExam && $userExam->course) {
                        $course = $userExam->course;
                        $instructors = $course->instructors;
                        \Log::info('Debug certificat - instructeurs trouvés via UserCourseExam:', ['count' => $instructors->count()]);
                        
                        if ($instructors->count() > 0) {
                            $instructor = $instructors->first();
                            \Log::info('Debug certificat - instructeur via UserCourseExam:', [
                                'instructor_id' => $instructor->id, 
                                'userable_type' => $instructor->userable_type,
                                'userable_id' => $instructor->userable_id
                            ]);
                            
                            if ($instructor && $instructor->userable) {
                                $instructor_name = trim(($instructor->userable->first_name ?? '') . ' ' . ($instructor->userable->last_name ?? ''));
                                \Log::info('Debug certificat - nom instructeur via UserCourseExam:', ['instructor_name' => $instructor_name]);
                            } else {
                                \Log::warning('Debug certificat - userable null via UserCourseExam:', ['instructor' => $instructor ? 'exists' : 'null']);
                            }
                        } else {
                            \Log::warning('Debug certificat - aucun instructeur trouvé via UserCourseExam');
                        }
                    } else {
                        \Log::warning('Debug certificat - aucun UserCourseExam trouvé pour user_id:', ['user_id' => $certificate->user_id]);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Erreur lors de la récupération de l\'instructeur via UserCourseExam', ['error' => $e->getMessage()]);
                }
            }
            
            \Log::info('🔍 Nom instructeur final (downloadPdf):', ['instructor_name' => $instructor_name]);
            
            // Charger les signatures statiques AVANT de générer le HTML
            // Utiliser le même chemin que l'image de fond du certificat (Modules/LMS/storage)
            $bertinImageSrc = '';
            $leoImageSrc = '';
            
            // Chemin dans Modules/LMS/storage (comme l'image de fond)
            $bertinPath = base_path('Modules/LMS/storage/app/public/lms/certificates/signatures/signatureBertin.png');
            $leoPath = base_path('Modules/LMS/storage/app/public/lms/certificates/signatures/leoSignature.png');
            
            // Fallback vers storage/app/public si pas trouvé
            if (!file_exists($bertinPath)) {
                $bertinPath = base_path('storage/app/public/lms/certificates/signatures/signatureBertin.png');
            }
            if (!file_exists($leoPath)) {
                $leoPath = base_path('storage/app/public/lms/certificates/signatures/leoSignature.png');
            }
            
            // Utiliser base64 comme l'image de fond
            if (file_exists($bertinPath)) {
                $bertinContent = file_get_contents($bertinPath);
                $bertinImageSrc = "data:image/png;base64," . base64_encode($bertinContent);
                \Log::info('✅ Bertin signature chargée depuis: ' . $bertinPath);
            } else {
                \Log::warning('❌ Bertin signature non trouvée');
            }
            
            if (file_exists($leoPath)) {
                $leoContent = file_get_contents($leoPath);
                $leoImageSrc = "data:image/png;base64," . base64_encode($leoContent);
                \Log::info('✅ Leo signature chargée depuis: ' . $leoPath);
            } else {
                \Log::warning('❌ Leo signature non trouvée');
            }
            
            // Utiliser la vue pdf-template.blade.php
            $html = view('portal::certificate.pdf-template', compact('certificate', 'user', 'instructor_name', 'completion_date', 'bertinImageSrc', 'leoImageSrc'))->render();
            
            // Debug: vérifier si les signatures sont dans le HTML
            $hasBertin = strpos($html, 'Signature Bertin') !== false || strpos($html, 'data:image/png;base64,') !== false;
            $hasLeo = strpos($html, 'Signature Leo') !== false || strpos($html, 'data:image/png;base64,') !== false;
            
            \Log::info('Debug PDF - Bertin dans HTML: ' . ($hasBertin ? 'OUI' : 'NON'));
            \Log::info('Debug PDF - Leo dans HTML: ' . ($hasLeo ? 'OUI' : 'NON'));
            \Log::info('Debug PDF - Nombre de data:image/png;base64 dans HTML: ' . substr_count($html, 'data:image/png;base64,'));
            
            // Utiliser DomPDF pour convertir le HTML en PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
            $pdf->setPaper('A4', 'landscape');
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
                'enable-local-file-access' => true,
                'isPhpEnabled' => true,
                'debugKeepTemp' => true,
                'chroot' => base_path(),
            ]);
            
            // Debug: vérifier si les signatures sont dans le HTML
            $bertinInHtml = strpos($html, 'data:image/png;base64,') !== false && strpos($html, 'Signature Bertin') !== false;
            $leoInHtml = strpos($html, 'data:image/png;base64,') !== false && strpos($html, 'Signature Leo') !== false;
            \Log::info('Debug PDF - Bertin dans HTML: ' . ($bertinInHtml ? 'OUI' : 'NON'));
            \Log::info('Debug PDF - Leo dans HTML: ' . ($leoInHtml ? 'OUI' : 'NON'));
            \Log::info('Debug PDF - Nombre total de data:image dans HTML: ' . substr_count($html, 'data:image'));
            
            // Générer le PDF
            $pdfOutput = $pdf->output();
            
            // Nom du fichier
            $filename = 'Certificat_' . $certificate->certificate_id . '_' . date('Y-m-d') . '.pdf';
            
            // Forcer le téléchargement avec les bons headers
            return response($pdfOutput, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la génération du PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la génération du certificat PDF.');
        }
    }
    
    /**
     * Afficher le certificat en PDF dans le navigateur
     */
    public function viewPdf($certificateId)
    {
        // Augmenter la limite mémoire pour la génération PDF
        ini_set('memory_limit', '1024M');
        
        try {
            // Récupérer le certificat avec la relation course
            $certificate = UserCertificate::with(['course.instructors.userable'])->findOrFail($certificateId);
            
            // Vérifier que l'utilisateur a le droit de voir ce certificat
            if (authCheck()->id !== $certificate->user_id) {
                abort(403, 'Vous n\'avez pas le droit de voir ce certificat.');
            }
            
            // Préparer les données pour le PDF
            $user = authCheck();
            $completion_date = $certificate->certificated_date ? $certificate->certificated_date->format('d/m/Y') : date('d/m/Y');
            
            // Récupérer l'instructeur du cours - COMMENCER PAR LA RELATION DIRECTE COURSE
            $instructor_name = 'Instructeur';
            
            // Essayer d'abord directement via la relation course du certificat
            if ($certificate->course) {
                try {
                    $certificate->course->loadMissing('instructors.userable');
                    $instructors = $certificate->course->instructors;
                    if ($instructors && $instructors->count() > 0) {
                        $instructor = $instructors->first();
                        if ($instructor && $instructor->userable) {
                            $instructor_name = trim(($instructor->userable->first_name ?? '') . ' ' . ($instructor->userable->last_name ?? ''));
                            \Log::info('✅ Instructeur trouvé via course direct (viewPdf):', ['instructor_name' => $instructor_name]);
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Erreur via course direct (viewPdf):', ['error' => $e->getMessage()]);
                }
            }
            
            // Si pas trouvé, essayer via le quiz si disponible
            if ($instructor_name === 'Instructeur' && $certificate->quiz_id) {
                \Log::info('Debug certificat - quiz_id:', ['quiz_id' => $certificate->quiz_id]);
                try {
                    $quiz = \Modules\LMS\Models\Courses\Topics\Quiz::find($certificate->quiz_id);
                    \Log::info('Debug certificat - quiz trouvé:', ['quiz' => $quiz ? 'oui' : 'non']);
                    
                    if ($quiz && $quiz->chapter && $quiz->chapter->course) {
                        $course = $quiz->chapter->course;
                        \Log::info('Debug certificat - cours trouvé via quiz:', ['course_id' => $course->id, 'course_title' => $course->title]);
                        
                        // Charger les instructeurs avec leurs relations userable
                        $instructors = $course->instructors()->with('userable')->get();
                        \Log::info('Debug certificat - instructeurs trouvés:', ['count' => $instructors->count()]);
                        
                        if ($instructors->count() > 0) {
                            $instructor = $instructors->first();
                            \Log::info('Debug certificat - instructeur:', ['instructor_id' => $instructor->id, 'userable_type' => $instructor->userable_type]);
                            
                            if ($instructor && $instructor->userable) {
                                $instructor_name = trim(($instructor->userable->first_name ?? '') . ' ' . ($instructor->userable->last_name ?? ''));
                                \Log::info('Debug certificat - nom instructeur via quiz:', ['instructor_name' => $instructor_name]);
                            } else {
                                \Log::warning('Debug certificat - userable null:', ['instructor' => $instructor ? 'exists' : 'null']);
                            }
                        } else {
                            \Log::warning('Debug certificat - aucun instructeur trouvé pour le cours');
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Erreur lors de la récupération de l\'instructeur via quiz', ['error' => $e->getMessage()]);
                }
            }
            
            // Si toujours pas trouvé, essayer via UserCourseExam
            if ($instructor_name === 'Instructeur') {
                \Log::info('Debug certificat - recherche via UserCourseExam');
                
                try {
                    // Chercher via UserCourseExam qui a le même user_id et un cours
                    $userExam = \Modules\LMS\Models\Auth\UserCourseExam::where('user_id', $certificate->user_id)
                        ->with(['course.instructors.userable'])
                        ->first();
                    
                    \Log::info('Debug certificat - UserCourseExam trouvé:', [
                        'exam_id' => $userExam ? $userExam->id : 'null',
                        'course_id' => $userExam && $userExam->course ? $userExam->course->id : 'null',
                        'course_title' => $userExam && $userExam->course ? $userExam->course->title : 'null'
                    ]);
                    
                    if ($userExam && $userExam->course) {
                        $course = $userExam->course;
                        $instructors = $course->instructors;
                        \Log::info('Debug certificat - instructeurs trouvés via UserCourseExam:', ['count' => $instructors->count()]);
                        
                        if ($instructors->count() > 0) {
                            $instructor = $instructors->first();
                            \Log::info('Debug certificat - instructeur via UserCourseExam:', [
                                'instructor_id' => $instructor->id, 
                                'userable_type' => $instructor->userable_type,
                                'userable_id' => $instructor->userable_id
                            ]);
                            
                            if ($instructor && $instructor->userable) {
                                $instructor_name = trim(($instructor->userable->first_name ?? '') . ' ' . ($instructor->userable->last_name ?? ''));
                                \Log::info('Debug certificat - nom instructeur via UserCourseExam:', ['instructor_name' => $instructor_name]);
                            } else {
                                \Log::warning('Debug certificat - userable null via UserCourseExam:', ['instructor' => $instructor ? 'exists' : 'null']);
                            }
                        } else {
                            \Log::warning('Debug certificat - aucun instructeur trouvé via UserCourseExam');
                        }
                    } else {
                        \Log::warning('Debug certificat - aucun UserCourseExam trouvé pour user_id:', ['user_id' => $certificate->user_id]);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Erreur lors de la récupération de l\'instructeur via UserCourseExam', ['error' => $e->getMessage()]);
                }
            }
            
            \Log::info('🔍 Nom instructeur final (viewPdf):', ['instructor_name' => $instructor_name]);
            
            // Utiliser la vue pdf-template.blade.php
            $html = view('portal::certificate.pdf-template', compact('certificate', 'user', 'instructor_name', 'completion_date'))->render();
            
            // Utiliser DomPDF pour convertir le HTML en PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
            $pdf->setPaper('A4', 'landscape');
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
            ]);
            
            // Afficher le PDF dans le navigateur
            return $pdf->stream('certificat.pdf');
            
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'affichage du PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de l\'affichage du certificat PDF.');
        }
    }
}
