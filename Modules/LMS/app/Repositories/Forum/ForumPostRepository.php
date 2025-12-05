<?php

namespace Modules\LMS\Repositories\Forum;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\LMS\Models\Forum\ForumPost;
use Modules\LMS\Repositories\BaseRepository;
use Modules\LMS\Repositories\Forum\Concerns\HandlesForumAttachments;

class ForumPostRepository extends BaseRepository
{
    use HandlesForumAttachments;

    protected static $model = ForumPost::class;

    public function storeReply($request)
    {
        Log::debug('ForumPostRepository::storeReply called', [
            'forum_id' => $request->forum_id,
            'sub_forum_id' => $request->sub_forum_id,
            'has_attachments' => $request->hasFile('attachments'),
            'attachments_count' => $request->hasFile('attachments') ? count($request->file('attachments')) : 0,
            'external_links' => $request->filled('external_links'),
        ]);

        $slugBase = 'reply-' . Str::slug(now()->format('Y-m-d-His'));
        $slug = $slugBase;

        while (ForumPost::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . Str::random(6);
        }

        $postPayload = [
            'forum_id' => $request->forum_id,
            'sub_forum_id' => $request->sub_forum_id,
            'author_id' => Auth::id(),
            'description' => $request->description,
            'title' => 'Reply - ' . now()->toDateTimeString(),
            'slug' => $slug,
        ];

        DB::beginTransaction();

        try {
            $post = ForumPost::create($postPayload);

            $this->storeAttachments($post, $request);
            $this->storeExternalLinks($post, $request);

            DB::commit();

            Log::info('Forum reply created', [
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

            Log::error('Forum reply creation failed', [
                'error' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            return [
                'status' => 'error',
                'message' => translate('Unable to save reply right now. Please try again later.'),
            ];
        }
    }

    /**
     * Toggle like sur un post
     */
    public function toggleLike($id)
    {
        $post = static::$model::find($id);

        if (!$post) {
            return ['status' => 'error', 'message' => 'Post not found'];
        }

        // Stocker dans session (simple, pas besoin de table pivot)
        $likedPosts = session()->get('liked_forum_posts', []);

        if (in_array($id, $likedPosts)) {
            // Retirer like
            $post->decrement('likes');
            $likedPosts = array_diff($likedPosts, [$id]);
            session()->put('liked_forum_posts', array_values($likedPosts));
            $message = 'Like retiré';
        } else {
            // Ajouter like
            $post->increment('likes');
            $likedPosts[] = $id;
            session()->put('liked_forum_posts', $likedPosts);
            $message = 'Post liké !';
        }

        return ['status' => 'success', 'message' => $message];
    }

    /**
     * Marquer un post comme solution
     */
    public function markAsSolution($id)
    {
        $post = static::$model::find($id);

        if (!$post) {
            return ['status' => 'error', 'message' => 'Post not found'];
        }

        // Récupérer le topic (SubForum)
        $topic = \Modules\LMS\Models\Forum\SubForum::find($post->sub_forum_id);

        if (!$topic) {
            return ['status' => 'error', 'message' => 'Topic not found'];
        }

        // Vérifier permissions
        $isAuthor = Auth::id() === $topic->author_id;
        $isInstructor = Auth::user()->userable_type === 'Modules\LMS\Models\Auth\Instructor';

        if (!$isAuthor && !$isInstructor) {
            return ['status' => 'error', 'message' => 'Unauthorized'];
        }

        // Retirer anciennes solutions
        static::$model::where('sub_forum_id', $post->sub_forum_id)
            ->update(['is_solution' => false]);

        // Marquer comme solution
        $post->update(['is_solution' => true]);

        return ['status' => 'success', 'message' => 'Marked as solution'];
    }

    /**
     * Trouver un post par ID
     */
    public function findById($id)
    {
        $post = static::$model::with(['subForum', 'tags', 'attachments', 'user.userable'])->find($id);

        if (!$post) {
            return [
                'status' => 'error',
                'data' => null
            ];
        }

        return [
            'status' => 'success',
            'data' => $post
        ];
    }

    /**
     * Mettre à jour un post
     */
    public function updatePost($id, $request)
    {
        $post = static::$model::find($id);

        if (!$post) {
            return ['status' => 'error', 'message' => 'Post not found'];
        }

        // Vérifier permissions
        if (Auth::id() !== $post->author_id) {
            return ['status' => 'error', 'message' => 'Unauthorized'];
        }

        // Mise à jour
        $post->update([
            'description' => $request->description,
            'is_edited' => true,
            'edited_at' => now()
        ]);

        return ['status' => 'success', 'message' => 'Post updated'];
    }

    /**
     * Supprimer un post
     */
    public function deletePost($id)
    {
        $post = static::$model::find($id);

        if (!$post) {
            return ['status' => 'error', 'message' => 'Post not found'];
        }

        // Vérifier permissions
        $isAuthor = Auth::id() === $post->author_id;
        $isAdmin = Auth::user()->hasRole('admin');

        if (!$isAuthor && !$isAdmin) {
            return ['status' => 'error', 'message' => 'Unauthorized'];
        }

        // Supprimer (soft delete si configuré)
        $post->delete();

        return ['status' => 'success', 'message' => 'Post deleted'];
    }
}
