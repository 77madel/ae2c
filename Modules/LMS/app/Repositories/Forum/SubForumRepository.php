<?php

namespace Modules\LMS\Repositories\Forum;

use Illuminate\Support\Str;
use Modules\LMS\Models\Forum\SubForum;
use Modules\LMS\Repositories\BaseRepository;

class SubForumRepository extends BaseRepository
{
    protected static $model = SubForum::class;

    protected static $exactSearchFields = [];

    protected static $excludedFields = [
        'save' => ['_token',  'sub_forum_img'],
        'update' => ['_token', '_method', 'sub_forum_img'],
    ];

    protected static $rules = [
        'save' => [
            'name' => 'required|unique:sub_forums,name',
            'forum_id' => 'required',
            'description' => 'required',
        ],
        'update' => [],
    ];

    /**
     * @param  mixed  $request
     */
    public static function save($request): array
    {
        $data = $request->all();
        
        // Récupérer le bon author_id selon le guard
        // Pour admin: mettre null car author_id référence la table 'users', pas 'admins'
        // Pour web (instructor/student): utiliser l'ID de l'utilisateur connecté
        if (auth()->guard('admin')->check()) {
            $data['author_id'] = null;
        } elseif (auth()->guard('web')->check()) {
            $data['author_id'] = auth()->guard('web')->id();
        } else {
            // Fallback: essayer de récupérer l'ID de l'utilisateur connecté
            $data['author_id'] = auth()->check() ? auth()->id() : null;
        }
        
        $data['slug'] = Str::slug($request->name);

        // Gérer l'upload de l'image si présent
        if ($request->hasFile('sub_forum_img')) {
            $icon = parent::upload($request, fieldname: 'sub_forum_img', file: '', folder: 'lms/forums/icons');
            $data['icon'] = $icon;
        }

        return parent::save($data);
    }

    /**
     * @param  int  $id
     * @param  array  $data
     */
    public static function update($id, $request): array
    {
        // Define validation rules for updating a sub-forum.

        static::$rules['update'] = [
            'name' => 'required|unique:sub_forums,name,' . $id,
            'description' => 'required',
            'forum_id' => 'required',
        ];

        // Handle the image upload if a new file is provided.
        if ($request->hasFile('sub_forum_img')) {
            $response = parent::first($request->id);
            $subForum = $response['data'];
            $icon = parent::upload($request, fieldname: 'sub_forum_img', file: $subForum->icon ?? '', folder: 'lms/forums/icons');
            $request->request->add(['icon' => $icon ? $icon : $subForum->icon]);
        }

        $request->request->add(['slug' => Str::slug($request->name)]);
        return parent::update($id, $request->all());
    }

    /**
     *  delete
     *
     * @param  $id  $id
     */
    public static function delete($id, $data = [], $options = [], $relations = []): array
    {
        $response = parent::first($id);
        if ($response['status'] !== 'success') {
            return $response;
        }
        parent::fileDelete(folder: 'lms/forums/icons', file: $response['data']->icon);
        $response['data']->delete();

        return [
            'status' => 'success',
            'message' => translate('Delete Successfully'),
        ];
    }

    public function findTopicBySlug($slug)
    {
        $topic = static::$model::where('slug', $slug)
            ->with([
                'forumPosts' => function ($query) {
                $query->orderBy('created_at', 'desc');
                },
                'forumPosts.user.userable',
                'forumPosts.attachments',
                'forumPosts.tags',
                'forumPosts.replies',
                'forum',
                'user.userable',
                'tags',
                'attachments'
            ])
            ->firstOrFail();

        return ['topic' => $topic];
    }

    public function storeTopic($request)
    {
        $topicData = [
            'forum_id' => $request->forum_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'author_id' => auth()->id(),
        ];

        try {
            $subForum = SubForum::create($topicData);
            return ['status' => 'success', 'data' => $subForum];
        } catch (\Exception $e) {
            // Log the error
            \Log::error($e);
            return ['status' => 'error', 'data' => 'Could not create topic.'];
        }
    }
}
