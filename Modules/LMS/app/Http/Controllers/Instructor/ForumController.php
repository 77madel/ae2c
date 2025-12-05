<?php

namespace Modules\LMS\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\LMS\Repositories\Forum\ForumRepository;
use Modules\LMS\Repositories\Courses\CourseRepository;
use Modules\LMS\Repositories\Forum\ForumPostRepository;
use Modules\LMS\Models\Forum\ForumPost;
use Modules\LMS\Models\Forum\Forum;
use Illuminate\Support\Str;
use App\Notifications\InstructorRepliedToTopicNotification;

class ForumController extends Controller
{
    public function __construct(protected ForumRepository $forum, protected CourseRepository $course, protected ForumPostRepository $forumPost) {}

    public function create()
    {
        $courses = $this->course->getInstructorCourses(auth()->id());
        return view('portal::instructor.forum.create', compact('courses'));
    }

    public function index()
    {
        // Récupérer les forums liés aux cours de l'instructeur
        $forums = $this->forum->getInstructorForums(auth()->id());
        return view('portal::instructor.forum.index', compact('forums'));
    }

    public function store(Request $request)
    {
        \Log::info('🎯 Forum creation attempt', [
            'user_id' => auth()->id(),
            'title' => $request->title,
            'course_id' => $request->course_id,
        ]);

        try {
            // Validation simple et rapide
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'course_id' => 'required|exists:courses,id',
            ]);

            \Log::info('✅ Validation passed');

            // Vérifier que le cours appartient à l'instructeur
            $course = \Modules\LMS\Models\Courses\Course::find($request->course_id);
            if (!$course || !$course->instructors()->where('instructor_id', auth()->id())->exists()) {
                \Log::warning('❌ Course access denied', ['course_id' => $request->course_id]);
                toastr()->error(translate('Vous n\'avez pas accès à ce cours.'));
                return back()->withInput();
            }

            \Log::info('✅ Course access verified');

            // Préparer les données avec slug unique
            $slug = Str::slug($request->title . '-' . uniqid());
            
            $forumData = [
                'title' => $request->title,
                'slug' => $slug,
                'description' => $request->description,
                'course_id' => $request->course_id,
                'status' => 1,
            ];

            // Handle image upload if any
            if ($request->hasFile('forum_img')) {
                $image = $this->forum->upload($request, fieldname: 'forum_img', file: '', folder: 'lms/forums');
                $forumData['image'] = $image;
            }

            \Log::info('📝 Creating forum with data', $forumData);

            // Créer directement sans passer par save() qui re-valide
            $forum = \Modules\LMS\Models\Forum\Forum::create($forumData);

            \Log::info('✅ Forum created successfully', ['forum_id' => $forum->id]);

            if ($forum) {
                toastr()->success(translate('Forum créé avec succès!'));
                return redirect()->route('instructor.forum.index');
            } else {
                \Log::error('❌ Forum creation returned null');
                toastr()->error(translate('Échec de création du forum.'));
                return back()->withInput();
            }
        } catch (\Exception $e) {
            \Log::error('❌ Forum creation error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            toastr()->error(translate('Une erreur est survenue: ' . $e->getMessage()));
            return back()->withInput();
        }
    }

    public function postsIndex(Forum $forum)
    {
        // Explicitly fetch the forum with its relationships
        $forum = Forum::with(['subForums.forumPosts.user'])->find($forum->id);

        if (!$forum) {
            abort(404); // Or handle the case where forum is not found
        }

        return view('portal::instructor.forum.posts_index', compact('forum'));
    }

    public function show(ForumPost $post)
    {
        $post->load('replies.user'); // Load replies and their authors
        return view('portal::instructor.forum.show', compact('post'));
    }

    public function reply(Request $request, ForumPost $post)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        $replyData = [
            'forum_id' => $post->forum_id,
            'sub_forum_id' => $post->sub_forum_id,
            'author_id' => auth()->id(),
            'title' => 'Re: ' . $post->title,
            'description' => $request->input('description'),
            'parent_id' => $post->id,
        ];

        $response = $this->forumPost->save($replyData);

        if ($response['status'] === 'success') {
            // Send notification to the original topic author
            $originalTopicAuthor = $post->user; // $post is the original topic
            if ($originalTopicAuthor) {
                $originalTopicAuthor->notify(new InstructorRepliedToTopicNotification($response['data'], $post));
            }

            toastr()->success(translate('Reply posted successfully!'));
            return back();
        } else {
            toastr()->error(translate('Failed to post reply.'));
            return back()->withInput();
        }
    }

    /**
     * Afficher le formulaire de création de topic (sub-forum)
     */
    public function createTopic($forumId)
    {
        $forum = \Modules\LMS\Models\Forum\Forum::with('course')->findOrFail($forumId);
        
        // Vérifier que l'instructor a accès à ce forum
        $hasAccess = $forum->course && $forum->course->instructors()
            ->where('instructor_id', auth()->id())
            ->exists();
        
        if (!$hasAccess) {
            toastr()->error(translate('Vous n\'avez pas accès à ce forum.'));
            return redirect()->route('instructor.forum.index');
        }
        
        return view('portal::instructor.forum.create-topic', compact('forum'));
    }

    /**
     * Enregistrer un nouveau topic (sub-forum)
     */
    public function storeTopic(Request $request, $forumId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'forum_id' => 'required|exists:forums,id',
        ]);

        $forum = \Modules\LMS\Models\Forum\Forum::with('course')->findOrFail($forumId);
        
        // Vérifier que l'instructor a accès à ce forum
        $hasAccess = $forum->course && $forum->course->instructors()
            ->where('instructor_id', auth()->id())
            ->exists();
        
        if (!$hasAccess) {
            return response()->json([
                'status' => 'error',
                'message' => translate('Vous n\'avez pas accès à ce forum.')
            ]);
        }

        // Utiliser le SubForumRepository pour enregistrer
        $subForumRepo = new \Modules\LMS\Repositories\Forum\SubForumRepository();
        $response = $subForumRepo->save($request);

        if ($response['status'] === 'success') {
            return $this->jsonSuccess('Topic créé avec succès!', route('instructor.forum.index'));
        } else {
            return response()->json($response);
        }
    }
}
