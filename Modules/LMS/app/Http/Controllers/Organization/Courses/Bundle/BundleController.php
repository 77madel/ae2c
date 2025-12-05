<?php

namespace Modules\LMS\Http\Controllers\Organization\Courses\Bundle;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\LMS\Enums\PurchaseStatus;
use Modules\LMS\Enums\PurchaseType;
use Modules\LMS\Models\Purchase\PurchaseDetails;

class BundleController extends Controller
{
    public function index(Request $request): View
    {
        $organization = Auth::user()->organization;

        if (! $organization) {
            abort(403);
        }

        $userId = Auth::id();

        $bundles = PurchaseDetails::with(['courseBundle', 'purchase'])
            ->whereNotNull('bundle_id')
            ->where('purchase_type', PurchaseType::BUNDLE)
            ->where('status', '!=', PurchaseStatus::PENDING)
            ->where(function ($query) use ($organization, $userId) {
                $query->where('organization_id', $organization->id)
                    ->orWhere('user_id', $userId);
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('portal::organization.course.bundle.index', compact('bundles'));
    }

    /**
     * create
     */
    public function create(): View
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BundleRequest $request): JsonResponse
    {
        return response()->json(['message' => translate('Action non autorisée')], 403);
    }

    /**
     * Show the specified resource.
     */
    public function edit($id, Request $request): View
    {
        abort(404);
    }




    /**
     * Show the specified resource.
     */
    public function translate($id, Request $request)
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        return response()->json(['message' => translate('Action non autorisée')], 403);
    }


    public function thumbnailDelete($id)
    {
        return response()->json(['message' => translate('Action non autorisée')], 403);
    }

    /**
     * restore the specified bundle from storage.
     *
     * @param int $id
     * @param Request $request
     * @return JsonResponse
     */
    public function restore(int $id)
    {
        return response()->json(['message' => translate('Action non autorisée')], 403);
    }
}
