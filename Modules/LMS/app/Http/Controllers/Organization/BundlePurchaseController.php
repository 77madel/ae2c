<?php

namespace Modules\LMS\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\LMS\Models\Courses\Bundle\CourseBundle;
use Modules\LMS\Services\OrganizationEnrollmentService;
use Modules\LMS\Services\Payment\PaydunyaService;
use Modules\LMS\Models\Auth\OrganizationCoursePurchase;

class BundlePurchaseController extends Controller
{
    public function __construct(protected OrganizationEnrollmentService $enrollmentService)
    {
        //
    }

    /**
     * Liste des bundles disponibles pour l'organisation
     */
    public function index()
    {
        $bundles = CourseBundle::withCount('courses')
            ->with(['category'])
            ->where('status', 1)
            ->latest()
            ->paginate(12);

        return view('portal::organization.bundles.index', compact('bundles'));
    }

    /**
     * Afficher les détails d'un bundle
     */
    public function show(CourseBundle $bundle)
    {
        abort_if($bundle->status !== 1, 404);

        $bundle->load(['courses.coursePrice', 'courses.instructors.userable', 'category']);

        return view('portal::organization.bundles.show', compact('bundle'));
    }

    /**
     * Initier l'achat d'un bundle
     */
    public function purchase(Request $request, CourseBundle $bundle)
    {
        $organization = Auth::user()->organization;

        if (! $organization) {
            return back()->with('error', translate('Organisation introuvable.'));
        }

        $validated = $request->validate([
            'max_enrollments' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ]);

        $maxEnrollments = $validated['max_enrollments'] ?? null;
        $amount = $bundle->price;

        if ($amount <= 0) {
            return back()->with('error', translate('Ce bundle n\'est pas disponible à l\'achat.'));
        }

        try {
            session([
                'type' => 'bundle_purchase',
                'bundle_id' => $bundle->id,
                'organization_id' => $organization->id,
                'amount' => $amount,
                'bundle_title' => $bundle->title,
                'max_enrollments' => $maxEnrollments,
            ]);

            $paymentResult = PaydunyaService::makePayment();

            if ($paymentResult['status'] === 'success') {
                return redirect($paymentResult['checkout_url']);
            }

            return back()->with('error', 'Erreur Paydunya: ' . ($paymentResult['message'] ?? 'Erreur inconnue'));
        } catch (\Exception $e) {
            \Log::error('Paydunya Bundle Error: ' . $e->getMessage());

            return back()->with('error', translate('Erreur lors du traitement du paiement: :msg', ['msg' => $e->getMessage()]));
        }
    }

    /**
     * Retour de succès Paydunya
     */
    public function purchaseSuccess(Request $request, CourseBundle $bundle)
    {
        $amount = session('amount');
        $organizationId = session('organization_id');
        $bundleId = session('bundle_id');
        $maxEnrollments = session('max_enrollments');

        if (! $amount || ! $organizationId || (int) $bundleId !== $bundle->id) {
            return redirect()->route('organization.bundles.index')
                ->with('error', translate('Données de transaction manquantes.'));
        }

        try {
            DB::beginTransaction();

            $organization = Auth::user()->organization;

            $existingPurchase = OrganizationCoursePurchase::where('organization_id', $organization->id)
                ->where('bundle_id', $bundle->id)
                ->where('status', 'completed')
                ->first();

            if ($existingPurchase) {
                DB::rollBack();
                $this->clearPurchaseSession();

                return redirect()->route('organization.enrollment-links.index')
                    ->with('info', translate('Ce bundle a déjà été acheté.'));
            }

            $existingLink = \Modules\LMS\Models\Auth\OrganizationEnrollmentLink::where('organization_id', $organization->id)
                ->where('bundle_id', $bundle->id)
                ->where('status', 'active')
                ->first();

            if ($existingLink) {
                if ($maxEnrollments) {
                    $existingLink->update([
                        'max_enrollments' => $maxEnrollments,
                    ]);
                }

                $enrollmentLink = $existingLink->fresh();
            } else {
                $enrollmentLink = $this->enrollmentService->createEnrollmentLink(
                    $organization,
                    "Bundle: {$bundle->title}",
                    [
                        'description' => translate('Lien d\'inscription pour le bundle: :title', ['title' => $bundle->title]),
                        'valid_until' => now()->addYear(),
                        'bundle_id' => $bundle->id,
                        'max_enrollments' => $maxEnrollments,
                    ]
                );
            }

            OrganizationCoursePurchase::create([
                'organization_id' => $organization->id,
                'bundle_id' => $bundle->id,
                'amount' => $amount,
                'purchase_date' => now(),
                'enrollment_link_id' => $enrollmentLink->id,
                'status' => 'completed',
            ]);

            DB::commit();
            $this->clearPurchaseSession();

            return redirect()->route('organization.enrollment-links.index')
                ->with('success', translate('Bundle acheté avec succès. Un lien a été généré automatiquement.'));
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('organization.bundles.index')
                ->with('error', translate('Erreur lors de l\'enregistrement de l\'achat: :msg', ['msg' => $e->getMessage()]));
        }
    }

    /**
     * Annulation Paydunya
     */
    public function purchaseCancel(Request $request, CourseBundle $bundle)
    {
        $this->clearPurchaseSession();

        return redirect()->route('organization.bundles.show', $bundle)
            ->with('error', translate('Paiement annulé.'));
    }

    /**
     * Callback Paydunya (info)
     */
    public function purchaseCallback(Request $request, CourseBundle $bundle)
    {
        \Log::info('📞 Paydunya Bundle Callback received', [
            'bundle_id' => $bundle->id,
            'request_data' => $request->all(),
        ]);

        return response()->json(['status' => 'success']);
    }

    /**
     * Nettoyer les données de session Paydunya bundle
     */
    protected function clearPurchaseSession(): void
    {
        session()->forget([
            'type',
            'bundle_id',
            'organization_id',
            'amount',
            'bundle_title',
            'max_enrollments',
        ]);
    }
}

