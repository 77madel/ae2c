<?php

namespace Modules\LMS\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\LMS\Models\User;
use Modules\LMS\Repositories\Student\StudentRepository;

class StudentController extends Controller
{
    protected $studentRepository;

    public function __construct(StudentRepository $student)
    {
        $this->studentRepository = $student;
    }

    public function create()
    {
        return view('portal::organization.student.create');
    }

    protected function resolveOrganizationId(): ?int
    {
        $user = authCheck();
        if (! $user) {
            return null;
        }

        return $user->userable_id
            ?? $user->organization?->id
            ?? $user->organization_id
            ?? $user->id;
    }

    public function store(Request $request)
    {
        $request->merge(['organization_id' => $this->resolveOrganizationId()]);

        $response = $this->studentRepository->save($request);

        if ($response['status'] !== 'success') {
            return response()->json($response);
        }

        return $this->jsonSuccess(
            translate('Student has been saved successfully.'),
            route('organization.students.index')
        );
    }

    public function edit($id, Request $request)
    {
        $locale = $request->input('locale', app()->getLocale());

        $organizationId = $this->resolveOrganizationId();

        $student = User::with(['userable.translations' => function ($query) use ($locale) {
            $query->where('locale', $locale);
        }])
            ->where('id', $id)
            ->where('organization_id', $organizationId)
            ->firstOrFail();

        return view('portal::organization.student.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $organizationId = $this->resolveOrganizationId();

        User::where('id', $id)
            ->where('organization_id', $organizationId)
            ->firstOrFail();

        $request->merge(['organization_id' => $organizationId]);

        $response = $this->studentRepository->update($id, $request);

        if ($response['status'] !== 'success') {
            return response()->json($response);
        }

        return $this->jsonSuccess(
            translate('Student has been update successfully.'),
            route('organization.students.index')
        );
    }
}

