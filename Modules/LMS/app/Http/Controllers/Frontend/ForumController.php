<?php

namespace Modules\LMS\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\LMS\Repositories\Forum\ForumRepository;
use Modules\LMS\Repositories\Forum\SubForumRepository;
use Modules\LMS\Repositories\Forum\ForumPostRepository;

class ForumController extends Controller
{
    public function __construct(protected ForumRepository $forum, protected SubForumRepository $subForum, protected ForumPostRepository $forumPost) {}

    /**
     * Display a listing of the resource.
     */
    public function forumsList()
    {
        // Si l'utilisateur est connecté et est un étudiant, afficher uniquement ses forums
        if (Auth::check()) {
            $userType = Auth::user()->userable_type;

            // Si c'est un étudiant, afficher uniquement les forums des cours où il est inscrit
            if ($userType === 'Modules\LMS\Models\Auth\Student') {
                $data = $this->forum->forumsForStudent(Auth::id());
                return view('portal::frontend.forum.index', $data);
            }
        }

        // Pour les instructeurs, admins ou visiteurs non connectés: tous les forums
        $data = $this->forum->forumsList();
        return view('portal::frontend.forum.index', $data);
    }

    /**
     * Afficher uniquement les forums liés aux cours où l'étudiant est inscrit
     */
    public function myForums()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $data = $this->forum->forumsForStudent(Auth::id());
        return view('portal::frontend.forum.index', $data);
    }

    public function forumDetail($slug)
    {
        $data = $this->forum->forumDetail($slug);
        return view('portal::frontend.forum.detail', $data);
    }

    public function topicDetail($slug)
    {
        $data = $this->subForum->findTopicBySlug($slug);

        $isInstructor = false;
        if (Auth::check()) {
            if (Auth::user()->userable_type === 'Modules\\LMS\\Models\\Auth\\Instructor') {
                $isInstructor = true;
            }
        }

        return view('portal::frontend.forum.topic-detail', array_merge($data, compact('isInstructor')));
    }

    public function createTopic($forum_slug)
    {
        $forum = $this->forum->findBySlug($forum_slug);
        return view('portal::frontend.forum.create-topic', compact('forum'));
    }

    public function storeTopic(Request $request, $forum_slug)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'forum_id' => 'required|exists:forums,id',
        ]);

        $response = $this->subForum->storeTopic($request);

        if ($response['status'] === 'success') {
            toastr()->success(translate('Topic created successfully!'));
            return redirect()->route('forum.detail', $forum_slug);
        } else {
            toastr()->error(translate('Failed to create topic.'));
            return back()->withInput()->withErrors($response['data']); // Pass validation errors back
        }
    }

    public function storeReply(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'forum_id' => 'required|exists:forums,id',
            'sub_forum_id' => 'required|exists:sub_forums,id',
            'attachments.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,svg,zip',
            'external_links' => 'nullable|string',
        ]);

        $response = $this->forumPost->storeReply($request);

        if (! isset($response['status']) || $response['status'] !== 'success') {
            toastr()->error($response['message'] ?? translate('Failed to publish reply.'));
            return back()->withInput();
        }

        return back()->with('success', 'Reply posted successfully!');
    }

    public function forumPost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_forum_id' => 'required|exists:sub_forums,id',
            'description' => 'required|string',
            'attachments.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,svg,zip',
            'external_links' => 'nullable|string',
        ]);

        $forumPost = $this->forum->forumPost($request);
        if ($forumPost['status'] !== 'success') {
            return response()->json($forumPost);
        }
        toastr()->success(translate('Post has been saved successfully!'));

        return response()->json(['status' => $forumPost['status']]);
    }

    /**
     * Recherche dans les forums
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $forumId = $request->input('forum_id');

        if (empty($query)) {
            toastr()->error(translate('Please enter a search term'));
            return redirect()->route('forumsList');
        }

        // Recherche via le repository
        $results = $this->forum->searchForums($query, $forumId);

        return view('portal::frontend.forum.search-results', [
            'query' => $query,
            'results' => $results,
            'forumId' => $forumId
        ]);
    }

    /**
     * Filtrer par tag
     */
    public function showByTag($slug)
    {
        $data = $this->forum->filterByTag($slug);

        return view('portal::frontend.forum.tag', $data);
    }

    /**
     * Toggle like sur un post
     */
    public function toggleLike($id)
    {
        $response = $this->forumPost->toggleLike($id);

        if ($response['status'] === 'success') {
            toastr()->success($response['message'] ?? translate('Action completed'));
        } else {
            toastr()->error($response['message'] ?? translate('Action failed'));
        }

        return back();
    }

    /**
     * Marquer un post comme solution
     */
    public function markAsSolution($id)
    {
        $response = $this->forumPost->markAsSolution($id);

        if ($response['status'] === 'success') {
            toastr()->success(translate('Reply marked as solution!'));
        } else {
            toastr()->error($response['message'] ?? translate('Unable to mark as solution'));
        }

        return back();
    }

    /**
     * Éditer un post
     */
    public function editPost($id)
    {
        $post = $this->forumPost->findById($id);

        if (!$post || $post['status'] !== 'success') {
            toastr()->error(translate('Post not found'));
            return redirect()->route('forumsList');
        }

        $postModel = $post['data'] ?? null;

        if (! $postModel) {
            toastr()->error(translate('Post not found'));
            return redirect()->route('forumsList');
        }

        // Vérifier que l'utilisateur est l'auteur
        if (Auth::id() !== $postModel->author_id) {
            toastr()->error(translate('You can only edit your own posts'));
            return back();
        }

        return view('portal::frontend.forum.edit-post', $post);
    }

    /**
     * Mettre à jour un post
     */
    public function updatePost(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string',
            'tags' => 'nullable|string',
            'attachments.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif,svg,zip'
        ]);

        // Récupérer le post pour obtenir le slug du topic
        $postData = $this->forumPost->findById($id);
        $postModel = $postData['data'] ?? null;
        $topicSlug = null;

        if ($postModel && $postModel->subForum) {
            $topicSlug = $postModel->subForum->slug;
        }

        $response = $this->forumPost->updatePost($id, $request);

        if ($response['status'] === 'success') {
            toastr()->success(translate('Post updated successfully!'));

            // Rediriger vers le topic d'origine
            if ($topicSlug) {
                return redirect()->route('forum.topic.detail', $topicSlug);
            }
            return redirect()->back();
        } else {
            toastr()->error($response['message'] ?? translate('Failed to update post'));
            return back()->withInput();
        }
    }

    /**
     * Supprimer un post
     */
    public function destroyPost($id)
    {
        $response = $this->forumPost->deletePost($id);

        if ($response['status'] === 'success') {
            toastr()->success(translate('Post deleted successfully!'));
        } else {
            toastr()->error($response['message'] ?? translate('Failed to delete post'));
        }

        return back();
    }
}
