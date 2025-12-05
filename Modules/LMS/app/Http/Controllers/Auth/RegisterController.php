<?php

namespace Modules\LMS\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\LMS\Repositories\Auth\RegisterRepository;
use Modules\LMS\Models\Auth\OrganizationEnrollmentLink;

class RegisterController extends Controller
{
    public function __construct(protected RegisterRepository $register) {}

    /**
     * Store a newly created resource in storage.
     */
    public function register(Request $request): JsonResponse
    {
        $enrollmentLink = null;

        if (! $request->filled('enrollment_link_id')) {
            // Détecter automatiquement si c'est une inscription via lien d'organisation
            $this->detectAndHandleOrganizationEnrollment($request);
        }

        if ($request->filled('enrollment_link_id')) {
            $enrollmentLink = OrganizationEnrollmentLink::find($request->enrollment_link_id);

            if (! $enrollmentLink) {
                return response()->json([
                    'status' => 'error',
                    'message' => translate("Lien d'inscription invalide."),
                ], 422);
            }

            if (! $enrollmentLink->isValid()) {
                return response()->json([
                    'status' => 'error',
                    'message' => translate('Le quota pour ce lien est déjà complet.'),
                ], 422);
            }

            $request->merge([
                'organization_id' => $enrollmentLink->organization_id,
            ]);
        }

        // Vérifier si c'est une inscription via lien d'organisation et si l'étudiant existe déjà
        if ($request->has('enrollment_link_id') && $request->has('organization_id')) {
            $existingUser = $this->checkExistingStudent($request);
            if ($existingUser && $enrollmentLink) {
                return response()->json([
                    'status' => 'success',
                    'message' => translate('Vous avez déjà un compte. Connectez-vous pour rejoindre ce cours.'),
                    'redirect' => route('login', [
                        'enroll' => $enrollmentLink->slug,
                        'email' => $request->email,
                    ]),
                ]);
            }
        }
        $user = $this->register->userRegister($request);
        if ($user['status'] !== 'success') {
            return response()->json($user);
        }

        $response = [
            'status' => $user['status'],
            'message' => translate('Merci pour votre inscription. Veuillez vérifier votre e-mail.'),
        ];

        if ($enrollmentLink && $request->has('enrollment_link_id')) {
            $response['redirect'] = route('organization.enrollment.success', $enrollmentLink->slug);
        }

        return response()->json($response);
    }

    public function registerForm()
    {
        return view('theme::register.register');
    }

    /**
     * Afficher la page de succès après enrollment
     */
    public function enrollmentSuccess($slug)
    {
        $enrollmentLink = OrganizationEnrollmentLink::where('slug', $slug)
            ->with(['organization', 'course', 'bundle.courses'])
            ->first();

        if (!$enrollmentLink) {
            abort(404, 'Lien d\'inscription non trouvé');
        }

        return view('theme::register.enrollment-success', compact('enrollmentLink'));
    }

    /**
     * Détecter et gérer automatiquement l'inscription via lien d'organisation
     */
    private function detectAndHandleOrganizationEnrollment(Request $request)
    {
        // Vérifier si l'URL contient un slug d'organisation (détection automatique)
        $currentUrl = $request->url();
        $path = parse_url($currentUrl, PHP_URL_PATH);

        // Détecter le pattern /enroll/{slug}
        if (preg_match('/\/enroll\/([a-zA-Z0-9]+)/', $path, $matches)) {
            $slug = $matches[1];

            // Récupérer le lien d'inscription
            $enrollmentLink = OrganizationEnrollmentLink::where('slug', $slug)
                ->first();

            if ($enrollmentLink) {
                $request->merge([
                    'organization_id' => $enrollmentLink->organization_id,
                    'enrollment_link_id' => $enrollmentLink->id,
                ]);
            }
        }
    }

    /**
     * Vérifier si l'étudiant existe déjà dans la base
     */
    private function checkExistingStudent(Request $request)
    {
        $email = $request->email;

        // Chercher un utilisateur avec cet email et type student
        $user = \Modules\LMS\Models\User::where('email', $email)
            ->where('userable_type', 'Modules\LMS\Models\Auth\Student')
            ->with('userable')
            ->first();

        return $user;
    }

}
