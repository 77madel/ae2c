<?php

namespace Modules\LMS\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Modules\LMS\Models\LmsConversation;
use Modules\LMS\Models\LmsMessage;
use Illuminate\Support\Facades\Auth;
use Modules\LMS\Models\Auth\Instructor;

class StudentMessageController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        // Récupérer tous les instructeurs
        $instructors = Instructor::get();
        
        // Récupérer les conversations existantes de l'étudiant
        $conversations = LmsConversation::where(function ($query) use ($student) {
            $query->where('user1_id', $student->id)
                ->orWhere('user2_id', $student->id);
        })->with(['user1', 'user2', 'lastMessage'])->get();

        // Récupérer les groupes de discussion auxquels l'étudiant participe
        $groups = \Modules\LMS\Models\LmsGroupConversation::whereHas('participants', function ($query) use ($student) {
                $query->where('user_id', $student->id);
            })
            ->with(['course', 'lastMessage', 'participants', 'instructor'])
            ->withCount('participants')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($group) use ($student) {
                $group->unread_count = $group->unreadCountForUser($student->id);
                return $group;
            });

        return view('lms::student.messages.index', compact('instructors', 'conversations', 'groups'));
    }

    public function show($id)
    {
        $student = Auth::user();
        $instructor = Instructor::find($id); // L'utilisateur passé est l'instructeur
        // Trouver ou créer la conversation
        $conversation = LmsConversation::where(function ($query) use ($student, $instructor) {
            $query->where('user1_id', $student->id)
                ->where('user2_id', $instructor->id);
        })->orWhere(function ($query) use ($student, $instructor) {
            $query->where('user1_id', $instructor->id)
                ->where('user2_id', $student->id);
        })->first();

        if (!$conversation) {
            $conversation = LmsConversation::create([
                'user1_id' => $student->id,
                'user2_id' => $instructor->id,
            ]);
        }

        // Récupérer les messages de la conversation
        $messages = LmsMessage::where('conversation_id', $conversation->id)
            ->orderBy('created_at', 'asc')
            ->get();

        // Marquer les messages non lus de l'instructeur comme lus
        // Le student est le receiver_id pour les messages de l'instructor
        LmsMessage::where('conversation_id', $conversation->id)
            ->where('receiver_id', $student->id) // Messages reçus par le student
            ->whereNull('read_at')
            ->update(['read_at' => now()]);


        return view('lms::student.messages.show', compact('conversation', 'messages', 'instructor'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
            'attachments.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);

        $student = Auth::user();
        $instructor = Instructor::find($id);

        $conversation = LmsConversation::where(function ($query) use ($student, $instructor) {
            $query->where('user1_id', $student->id)
                ->where('user2_id', $instructor->id);
        })->orWhere(function ($query) use ($student, $instructor) {
            $query->where('user1_id', $instructor->id)
                ->where('user2_id', $student->id);
        })->first();

        if (!$conversation) {
            $conversation = LmsConversation::create([
                'user1_id' => $student->id,
                'user2_id' => $instructor->id,
            ]);
        }

        // Gérer les fichiers uploadés - Stocker directement dans public/uploads
        $attachmentsPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $fileName = time() . '_' . uniqid() . '.' . $extension;
                
                // Déplacer le fichier avant de lire ses infos
                $file->move(public_path('uploads/messages'), $fileName);
                $path = 'uploads/messages/' . $fileName;
                
                // Récupérer la taille après le déplacement
                $fileSize = filesize(public_path($path));
                
                $attachmentsPaths[] = [
                    'name' => $originalName,
                    'path' => $path,
                    'size' => $fileSize,
                    'type' => mime_content_type(public_path($path)),
                ];
            }
        }

        $message = LmsMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $student->id,
            'receiver_id' => $instructor->user->id,  // ID du User de l'instructor, pas l'ID dans instructors
            'content' => $request->input('content'),
            'attachments' => !empty($attachmentsPaths) ? $attachmentsPaths : null,
        ]);

        \Log::info('Student Message Created with Attachments', [
            'message_id' => $message->id,
            'has_attachments' => !empty($attachmentsPaths),
            'attachments_count' => count($attachmentsPaths),
            'attachments_data' => $attachmentsPaths,
        ]);

        $conversation->update(['last_message_id' => $message->id]);

        // Notifier l'instructeur - utiliser la relation user() au lieu de userable
        $instructorUser = $instructor->user;
        if ($instructorUser) {
            $instructorUser->notify(new \Modules\LMS\Notifications\MessageReplied($message, $conversation));
        }

        return back()->with('success', 'Message envoyé !');
    }

    public function startConversation(Request $request)
    {
        $otherUserId = $request->input('user_id');
        $user = Auth::user();

        // Check if a conversation already exists
        $conversation = LmsConversation::where(function ($query) use ($user, $otherUserId) {
            $query->where('user1_id', $user->id)->where('user2_id', $otherUserId);
        })->orWhere(function ($query) use ($user, $otherUserId) {
            $query->where('user1_id', $otherUserId)->where('user2_id', $user->id);
        })->first();

        if (!$conversation) {
            $conversation = LmsConversation::create([
                'user1_id' => $user->id,
                'user2_id' => $otherUserId,
            ]);
        }

        return redirect()->route('student.messages.show', $conversation->id);
    }
}
