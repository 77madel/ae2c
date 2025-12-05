<?php

namespace Modules\LMS\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\LMS\Models\Certificate\UserCertificate;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Scopes\CourseVisibilityScope;

class CertificateSignatureController extends Controller
{
    public function sign(Request $request, UserCertificate $certificate): JsonResponse
    {
        $signer = $this->resolveSigner();

        if (! $signer) {
            abort(403, translate('Action non autorisée.'));
        }

        $course = $certificate->course;

        if (! $course && $certificate->course_id) {
            $course = Course::withoutGlobalScope(CourseVisibilityScope::class)
                ->with('instructors')
                ->find($certificate->course_id);

            if ($course) {
                $certificate->setRelation('course', $course);
            }
        } elseif ($course) {
            $course->loadMissing('instructors');
        }

        if ($signer['role'] === 'instructor') {
            $allowed = $course && $course->instructors
                ? $course->instructors->contains('id', $signer['id'])
                : false;

            if (! $allowed) {
                abort(403, translate('Vous ne pouvez pas signer un certificat pour un cours qui ne vous appartient pas.'));
            }
        }

        if ($certificate->hasSignatureForRole($signer['role'])) {
            return response()->json([
                'status' => 'error',
                'message' => translate('Vous avez déjà signé ce certificat.'),
            ], 409);
        }

        $request->validate([
            'signature' => 'nullable|image|max:2048',
        ]);

        $uploadedPath = null;
        if ($request->hasFile('signature')) {
            $uploadedPath = $request->file('signature')->store('lms/certificates/signatures', 'public');
        }

        $signaturePayload = [
            'role' => $signer['role'],
            'label' => $signer['label'],
            'user_id' => $signer['id'],
            'name' => $signer['name'],
            'signed_at' => now()->toIso8601String(),
            'signature_path' => $uploadedPath,
        ];

        $certificate->addSignature($signaturePayload);

        $signatures = $certificate->signatureCollection()->map(function ($signature) {
            $signature['signed_at_human'] = \Illuminate\Support\Carbon::parse($signature['signed_at'] ?? now())->translatedFormat('d/m/Y à H:i');
            $signature['signature_url'] = !empty($signature['signature_path'])
                ? Storage::disk('public')->url($signature['signature_path'])
                : null;
            return $signature;
        })->values();

        return response()->json([
            'status' => 'success',
            'message' => translate('Signature enregistrée avec succès.'),
            'signatures' => $signatures,
        ]);
    }

    protected function resolveSigner(): ?array
    {
        $guards = array_keys(config('auth.guards', []));

        if (in_array('admin', $guards, true)) {
            try {
                if (Auth::guard('admin')->check()) {
                    $admin = Auth::guard('admin')->user();
                    $roleName = $this->matchRole($admin->getRoleNames()->toArray(), ['Super Admin', 'Admin']);

                    if (! $roleName) {
                        return null;
                    }

                    return [
                        'guard' => 'admin',
                        'id' => $admin->getKey(),
                        'name' => $admin->name,
                        'role' => $this->normalizeRole($roleName),
                        'label' => $roleName,
                    ];
                }
            } catch (\Throwable $e) {
                // ignore guard issues
            }
        }

        if (auth()->check()) {
            $user = auth()->user();
            $roleName = $this->matchRole($user->getRoleNames()->toArray(), ['Super Admin', 'Admin', 'Instructor']);

            if (! $roleName) {
                return null;
            }

            $userable = $user->userable ?? null;
            $name = $userable?->full_name
                ?? trim(($userable->first_name ?? '') . ' ' . ($userable->last_name ?? ''));
            $name = $name !== '' ? $name : ($user->name ?? $user->email);

            return [
                'guard' => 'web',
                'id' => $user->getKey(),
                'name' => $name,
                'role' => $this->normalizeRole($roleName),
                'label' => $roleName,
            ];
        }

        return null;
    }

    protected function matchRole(array $roles, array $priorities): ?string
    {
        foreach ($priorities as $role) {
            if (in_array($role, $roles, true)) {
                return $role;
            }
        }

        return null;
    }

    protected function normalizeRole(string $role): string
    {
        return match (Str::lower($role)) {
            'super admin' => 'super_admin',
            'admin' => 'admin',
            'instructor' => 'instructor',
            default => Str::slug($role, '_'),
        };
    }
}

