<?php

namespace Modules\LMS\Repositories\Forum;

use Illuminate\Support\Str;
use Modules\LMS\Models\Forum\Forum;
use Modules\LMS\Models\Forum\ForumPost;
use Modules\LMS\Models\Forum\SubForum;
use Modules\LMS\Repositories\BaseRepository;
use Modules\LMS\Repositories\Forum\Concerns\HandlesForumAttachments;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ForumRepository extends BaseRepository
{
    use HandlesForumAttachments;

    protected static $model = Forum::class;

    protected static $exactSearchFields = [];

    protected static $excludedFields = [
        'save' => ['_token',  'forum_img'],
        'update' => ['_token', '_method', 'forum_img'],
    ];

    protected static $rules = [
        'save' => [
            'title' => 'required|unique:forums,title',
            'slug' => 'nullable|unique:forums,slug',
            'description' => 'required',
            'course_id' => 'required|exists:courses,id',
        ],
        'update' => [],
    ];

    /**
     * @param  mixed  $request
     */
    public static function save($data): array
    {
        // Convertir en array si c'est un objet Request
        $dataArray = is_object($data) && method_exists($data, 'all') ? $data->all() : (array) $data;

        // Générer automatiquement le slug si non fourni
        if (empty($dataArray['slug']) && !empty($dataArray['title'])) {
            $dataArray['slug'] = Str::slug($dataArray['title']);
        }

        // Gérer l'upload de l'image si présent
        if (is_object($data) && $data->hasFile('forum_img')) {
            $image = parent::upload($data, fieldname: 'forum_img', file: '', folder: 'lms/forums');
            $dataArray['image'] = $image;
        }

        return parent::save($dataArray);
    }

    /**
     * Create a new forum for a specific course.
     */
    public function createForCourse(\Modules\LMS\Models\Courses\Course $course): array
    {
        $forumData = [
            'title' => 'Forum for course: ' . $course->title,
            'slug' => Str::slug('Forum for course ' . $course->title . ' ' . uniqid()), // Ensure unique slug
            'description' => 'This is the discussion forum for the course "' . $course->title . '".',
            'course_id' => $course->id,
        ];

        // We call the parent save method directly to bypass the validation rules in the local save method.
        return parent::save($forumData);
    }

    /**
     * @param  int  $id
     * @param  array  $data
     */
    public static function update($id, $request): array
    {
        static::$rules['update'] = [
            'title' => 'required|unique:forums,title,' . $id,
            'description' => 'required',
            'course_id' => 'required|exists:courses,id',
        ];
        if ($request->hasFile('forum_img')) {
            $forum = parent::first($request->id);
            $forum = $forum['data'];
            $image = parent::upload($request, fieldname: 'forum_img', file: $forum->image ?? '', folder: 'lms/forums');
            $request->request->add(['image' => $image ? $image : $forum->image]);
        }

        $request->request->add(['slug' => Str::slug($request->title)]);

        return parent::update($id, $request->all());
    }

    /**
     *  delete
     *
     * @param  $id  $id
     */
    public static function delete($id, $data = [], $options = [], $relations = []): array
    {
        $forum = parent::first($id);
        if ($forum['status'] == 'success') {
            parent::fileDelete(folder: 'lms/forum', file: $forum['data']->image);
            $forum['data']->delete();
        }

        return $forum;
    }

    /**
     * statusChange
     *
     * @param int id
     */
    public function statusChange($id): array
    {
        $forum = parent::first($id);
        $forum = $forum['data'];
        $forum->status = ! $forum->status;
        $forum->update();

        return [
            'status' => 'success',
            'message' => translate('Status Change Successfully')
        ];
    }

    /**
     * forumsList
     */
    public function forumsList()
    {
        $data['forums'] = static::$model::withCount('forumPosts')
            ->withCount('subForums as topics')
            ->with('course.instructors.userable')
            ->where('status', 1)
            ->get();

        $data['posts'] = static::$model::with('forumPosts');

        // Tags populaires
        $data['popularTags'] = \Modules\LMS\Models\Forum\ForumTag::orderBy('usage_count', 'desc')
            ->take(8)
            ->get();

        return $data;
    }

    /**
     * Forums visibles pour un étudiant: forums des cours où il est inscrit
     */
    public function forumsForStudent(int $userId)
    {
        // Récupérer les IDs des cours où l'étudiant est inscrit
        // Via purchase_details liés à des cours (peu importe le mode : achat direct ou inscription manuelle)
        $enrolledCourseIds = \Modules\LMS\Models\Purchase\PurchaseDetails::where('user_id', $userId)
            ->where('purchase_type', \Modules\LMS\Enums\PurchaseType::COURSE)
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'pending');
            })
            ->pluck('course_id')
            ->toArray();

        // Si l'étudiant n'est inscrit à aucun cours, retourner vide
        if (empty($enrolledCourseIds)) {
            $data['forums'] = collect([]);
            $data['posts'] = collect([]);
            $data['popularTags'] = \Modules\LMS\Models\Forum\ForumTag::orderBy('usage_count', 'desc')->take(8)->get();
            return $data;
        }

        // Récupérer les forums de ces cours uniquement
        $query = static::$model::query()
            ->withCount('forumPosts')
            ->withCount('subForums as topics')
            ->with('course.instructors.userable')
            ->where('status', 1)
            ->whereIn('course_id', $enrolledCourseIds);

        $data['forums'] = $query->get();
        $data['posts'] = static::$model::with('forumPosts');
        $data['popularTags'] = \Modules\LMS\Models\Forum\ForumTag::orderBy('usage_count', 'desc')->take(8)->get();

        return $data;
    }

    public function forumDetail($slug)
    {
        $forum = static::$model::where('slug', $slug)
            ->with(['subForums' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }])
            ->firstOrFail();

        return ['forum' => $forum];
    }

    public function findBySlug($slug)
    {
        return static::$model::where('slug', $slug)->firstOrFail();
    }

    /**
     * forumPost
     *
     * @param  mixed  $request
     * @return array
     */
    public function forumPost($request)
    {
        Log::debug('ForumRepository::forumPost called', [
            'sub_forum_id' => $request->sub_forum_id,
            'forum_id' => $request->input('forum_id'),
            'has_attachments' => $request->hasFile('attachments'),
            'attachments_count' => $request->hasFile('attachments') ? count($request->file('attachments')) : 0,
            'external_links' => $request->filled('external_links'),
        ]);

        $subForum = SubForum::select(['id', 'forum_id'])->find($request->sub_forum_id);

        if (! $subForum) {
            return [
                'status' => 'error',
                'message' => translate('Selected topic does not exist anymore. Please refresh the page.'),
            ];
        }

        $slugBase = Str::slug($request->title);
        $slug = $slugBase;

        while (ForumPost::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . Str::random(6);
        }

        $postPayload = [
            'forum_id' => $request->input('forum_id', $subForum->forum_id),
            'sub_forum_id' => $subForum->id,
            'author_id' => $request->user()->id,
            'title' => $request->title,
            'slug' => $slug,
            'description' => $request->description,
        ];

        DB::beginTransaction();

        try {
            $post = ForumPost::create($postPayload);

            $this->storeAttachments($post, $request);
            $this->storeExternalLinks($post, $request);

            DB::commit();

            Log::info('Forum post created', [
                'post_id' => $post->id,
                'author_id' => $post->author_id,
                'has_attachments' => $request->hasFile('attachments'),
            ]);

            return [
                'status' => 'success',
                'data' => $post,
            ];
        } catch (\Throwable $exception) {
            DB::rollBack();

            Log::error('Forum post creation failed', [
                'error' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            return [
                'status' => 'error',
                'message' => translate('Unable to create forum post right now. Please try again later.'),
            ];
        }
    }

    public function getInstructorForums($instructorId)
    {
        // Optimisé : récupération directe des cours de l'instructeur
        $courseIds = DB::table('course_instructors')
            ->where('instructor_id', $instructorId)
            ->pluck('course_id');

        return static::$model::select(['id', 'title', 'slug', 'description', 'course_id', 'status', 'created_at'])
            ->whereIn('course_id', $courseIds)
            ->with(['course:id,title'])
            ->withCount(['subForums', 'forumPosts'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Recherche dans les forums
     */
    public function searchForums($query, $forumId = null)
    {
        $searchIndex = \Modules\LMS\Models\Forum\ForumSearchIndex::query();

        // Recherche full-text si disponible
        if (DB::getDriverName() === 'mysql') {
            $searchIndex->whereRaw(
                'MATCH(keywords) AGAINST(? IN NATURAL LANGUAGE MODE)',
                [$query]
            );
        } else {
            // Fallback pour autres databases
            $searchIndex->where('keywords', 'LIKE', "%{$query}%");
        }

        $results = $searchIndex->with('searchable')->get();

        // Filtrer par forum si spécifié
        if ($forumId) {
            $results = $results->filter(function($result) use ($forumId) {
                if ($result->searchable) {
                    return $result->searchable->forum_id == $forumId;
                }
                return false;
            });
        }

        return $results;
    }

    /**
     * Filtrer par tag
     */
    public function filterByTag($slug)
    {
        $tag = \Modules\LMS\Models\Forum\ForumTag::where('slug', $slug)->firstOrFail();

        // Récupérer posts avec ce tag (via SubForum qui peut avoir des tags)
        $posts = \Modules\LMS\Models\Forum\SubForum::whereHas('tags', function($q) use ($tag) {
            $q->where('forum_tag_id', $tag->id);
        })->with(['forum', 'user.userable', 'tags', 'forumPosts'])
          ->latest()
          ->paginate(20);

        return [
            'tag' => $tag,
            'posts' => $posts
        ];
    }
}
