<?php

namespace Modules\LMS\Http\Controllers\Admin\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\LMS\Repositories\Courses\ChapterRepository;

class ChapterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(protected ChapterRepository $chapter) {}

    public function index(): JsonResponse
    {
        //
        $chapters = $this->chapter::get();
        return response()->json($chapters);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        // Vérifier que le cours appartient à l'organisation si on est dans le contexte organisation
        if (isOrganization() && $request->has('course_id')) {
            $course = \Modules\LMS\Models\Courses\Course::withoutGlobalScopes()
                ->find($request->course_id);

            if (!$course) {
                return response()->json([
                    'status' => 'error',
                    'data' => translate('Course not found')
                ], 404);
            }

            $organizationId = authCheck()->userable_id ?? authCheck()->organization_id ?? authCheck()->id;
            if ($course->organization_id !== $organizationId) {
                return response()->json([
                    'status' => 'error',
                    'data' => translate('You do not have permission to add chapters to this course')
                ], 403);
            }
        }

        $chapter = $this->chapter->save($request);
        if ($chapter['status'] != 'success') {
            return response()->json($chapter);
        }
        toastr()->success(translate('Chapter has been saved successfully!'));
        return response()->json([
            'status' => $chapter['status'],
            'type' => 'course',
            'modal_hide' => 'yes',
            'message' => translate('Chapter has been saved successfully!')
        ]);
    }

    /**
     * edit the specified resource.
     */
    public function edit($id): JsonResponse
    {
        //
        $chapter = $this->chapter->first($id);

        return response()->json($chapter);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request): JsonResponse
    {
        //
        $chapter = $this->chapter->update($id, $request->all());

        return response()->json($chapter);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        //
        $chapter = $this->chapter->delete(id: $id);

        return response()->json($chapter);
    }

    /**
     *  chapterSorted
     *
     * @param  int  $request
     */
    public function chapterSorted(Request $request)
    {
        $chapter = $this->chapter->chapterSorted($request);

        return response()->json($chapter);
    }
}
