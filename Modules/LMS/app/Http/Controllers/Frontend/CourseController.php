<?php

namespace Modules\LMS\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Modules\LMS\Enums\TopicTypes;
use Modules\LMS\Enums\PurchaseType;
use App\Http\Controllers\Controller;
use Modules\LMS\Repositories\Courses\CourseRepository;
use Modules\LMS\Repositories\Purchase\PurchaseRepository;
use Modules\LMS\Repositories\Courses\Topics\TopicRepository;
use Modules\LMS\Models\Purchase\PurchaseDetails;
use Modules\LMS\Models\Courses\Bundle\CourseBundle;
use Modules\LMS\Repositories\Order\OrderRepository;

class  CourseController extends Controller
{
    public function __construct(protected CourseRepository $course) {}

    /**
     * Display a listing of the resource.
     */
    public function courseList(Request $request)
    {
        $courses = $this->course->courseList($request);

        if ($request->ajax()) {
            $result = view('theme::course.ajax-course-list', compact('courses'))->render();
            return response()->json(
                [
                    'status' => true,
                    'data' => $result,
                    'total' => $courses->total(),
                    'first_item' => $courses->firstItem(),
                    'last_item' => $courses->lastItem(),
                ]
            );
        }

        return view('theme::course.course-list', compact('courses'));
    }

    /**
     * courseDetail
     *
     * @param  string  $slug
     */
    public function courseDetail($slug)
    {
        $course = $this->course->courseDetail($slug);
        $hasPurchase =  $course->hasUserPurchased(user: null);
        $request = Request()->merge([
            'course_id' => $course->id,
            'categories' => $course->category_id
        ]);
        $relatedCourses =  $this->course->courseList($request);
        return view('theme::course.course-detail', compact('course', 'relatedCourses', 'hasPurchase'));
    }

    /**
     * courseBundleDetail
     *
     * @param  string  $slug
     */
    public function courseBundleDetail($slug)
    {
        $bundle = $this->course->courseBundleDetail($slug);
        return view('theme::course.bundle', compact('bundles'));
    }
    /**
     * courseVideoPlayer
     *
     * @param  string  $slug
     */
    public function courseVideoPlayer($slug, Request $request)
    {
        \Log::info('🎬 [courseVideoPlayer] Accès demandé', [
            'slug' => $slug,
            'user_guard' => auth()->check() ? auth()->user()->guard : 'guest',
            'isAdmin' => isAdmin(),
            'isInstructor' => isInstructor(),
            'isStudent' => isStudent()
        ]);
        
        $course = $this->course->courseDetail($slug);
        
        // ✅ ACCÈS LIBRE POUR ADMIN ET INSTRUCTEUR
        if (isAdmin() || isInstructor()) {
            \Log::info('✅ [courseVideoPlayer] Admin/Instructeur détecté - Accès libre');
            
            $data = [
                'type' => $request->type ?? null,
                'topic_id' => $request->topic_id ?? null,
                'chapter_id' => $request->chapter_id ?? null,
            ];
            
            $assignments = TopicRepository::getTopicByCourse($course->id,  TopicTypes::ASSIGNMENT);
            
            return view('theme::course.course-video', compact('course', 'assignments', 'data'));
        }
        
        // ✅ VÉRIFICATION D'ACCÈS POUR LES STUDENTS
        // On cherche d'abord une inscription valide (non expirée), sinon on prend la plus récente
        $purchaseDetails = PurchaseDetails::where('user_id', authCheck()->id)
            ->where('course_id', $course->id)
            ->whereIn('type', [PurchaseType::ENROLLED, PurchaseType::PURCHASE])
            ->where(function($q){
                $q->whereNull('enrollment_status')
                  ->orWhereIn('enrollment_status', ['in_progress','grace']);
            })
            ->where(function($q){
                $q->whereNull('grace_due_at')
                  ->orWhere('grace_due_at', '>', now());
            })
            ->orderByDesc('id')
            ->first();

        if (!$purchaseDetails) {
            $purchaseDetails = PurchaseDetails::where('user_id', authCheck()->id)
                ->where('course_id', $course->id)
                ->whereIn('type', [PurchaseType::ENROLLED, PurchaseType::PURCHASE])
                ->orderByDesc('id')
                ->first();
        }

        if (!$purchaseDetails && isStudent()) {
            $bundlePurchases = PurchaseDetails::where('user_id', authCheck()->id)
                ->whereNotNull('bundle_id')
                ->where('purchase_type', PurchaseType::BUNDLE)
                ->orderByDesc('id')
                ->get();

            foreach ($bundlePurchases as $bundlePurchase) {
                $bundle = CourseBundle::with('courses')->find($bundlePurchase->bundle_id);
                if (! $bundle) {
                    continue;
                }

                if (! $bundle->courses->contains('id', $course->id)) {
                    continue;
                }

                OrderRepository::enrollBundleCourses(
                    $bundle,
                    $bundlePurchase->purchase_id,
                    authCheck()->id,
                    'online',
                    $course->id
                );

                $purchaseDetails = PurchaseDetails::where('user_id', authCheck()->id)
                    ->where('course_id', $course->id)
                    ->whereIn('type', [PurchaseType::ENROLLED, PurchaseType::PURCHASE])
                    ->orderByDesc('id')
                    ->first();

                if ($purchaseDetails) {
                    break;
                }
            }
        }

        $data = [
            'type' => $request->type ?? null,
            'topic_id' => $request->topic_id ?? null,
            'chapter_id' => $request->chapter_id ?? null,
        ];

        $assignments = TopicRepository::getTopicByCourse($course->id,  TopicTypes::ASSIGNMENT);

        if (isStudent()) {
            if (!$purchaseDetails) {
                // Vérifier si l'étudiant a obtenu un certificat pour ce cours
                $hasCertificate = \Modules\LMS\Models\Certificate\UserCertificate::where('user_id', authCheck()->id)
                    ->where('course_id', $course->id)
                    ->where('type', 'course')
                    ->exists();

                if ($hasCertificate) {
                    return redirect()->route('student.dashboard')
                        ->with('warning', 'Vous avez déjà obtenu le certificat pour ce cours. Contactez un administrateur pour une réinscription si nécessaire.');
                }
                
                return redirect()->back()->with('error', 'Vous n\'êtes pas inscrit à ce cours. Veuillez l\'acheter ou demander un accès.');
            } else {
                $enrollmentStatus = $purchaseDetails->enrollment_status ?? null;

                if ($enrollmentStatus === 'completed') {
                    return redirect()->route('student.dashboard')
                        ->with('info', 'Ce cours est déjà terminé. Consultez votre certificat dans la section Certificats.');
                }

                // Bloquer si expiré
                if ($enrollmentStatus === 'expired') {
                    return redirect()->route('student.dashboard')->with('error', 'Votre accès à ce cours a expiré.');
                }
                // Si dates présentes, vérifier
                if ($purchaseDetails->grace_due_at && now()->greaterThanOrEqualTo($purchaseDetails->grace_due_at)) {
                    return redirect()->route('student.dashboard')->with('error', 'Votre accès à ce cours a expiré.');
                }
            }
        }

        return view('theme::course.course-video', compact('course', 'assignments', 'data'));
    }
    /**
     *  leanCourseTopic
     */
    public function leanCourseTopic(Request $request)
    {
        return $this->course->getCourseTopicByType($request);
    }
    /**
     * Review
     */
    public function review(Request $request)
    {
        return $this->course->review($request);
    }
}
