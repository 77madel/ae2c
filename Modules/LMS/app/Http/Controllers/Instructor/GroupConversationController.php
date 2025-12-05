<?php

namespace Modules\LMS\Http\Controllers\Instructor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\LMS\Models\LmsGroupConversation;
use Modules\LMS\Models\LmsGroupMessage;
use Modules\LMS\Models\LmsGroupReadStatus;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Models\Purchase\PurchaseDetails;
use Modules\LMS\Enums\PurchaseType;
use App\Models\User;
use Modules\LMS\Notifications\GroupMessageReceived;
use Modules\LMS\Notifications\MessagePinned;

class GroupConversationController extends Controller
{
    /**
     * Afficher le formulaire de création de groupe
     */
    public function create()
    {
        $instructor = Auth::user();
        
        // Récupérer les cours de l'instructeur (instructor_id dans course_instructors est le User ID)
        $courses = Course::whereHas('instructors', function ($query) use ($instructor) {
            $query->where('instructor_id', $instructor->id);
        })
        ->where('status', 'approved')
        ->orderBy('title', 'asc')
        ->get();

        \Log::info('Instructor courses loaded', [
            'instructor_id' => $instructor->id,
            'courses_count' => $courses->count(),
            'courses' => $courses->pluck('title', 'id')
        ]);

        return view('lms::instructor.groups.create', compact('courses'));
    }

    /**
     * Récupérer les étudiants d'un cours (AJAX)
     */
    public function getStudentsByCourse($courseId)
    {
        // Récupérer les IDs des users inscrits au cours via purchase_details
        $enrolledUserIds = DB::table('purchase_details')
            ->where('course_id', $courseId)
            ->where('purchase_type', PurchaseType::COURSE)
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'pending');
            })
            ->pluck('user_id')
            ->toArray();

        // Récupérer les users avec leurs détails student
        $students = User::whereIn('id', $enrolledUserIds)
            ->where('userable_type', 'Modules\\LMS\\Models\\Auth\\Student')
            ->with('userable')
            ->orderBy('id', 'desc')
            ->get();

        \Log::info('Students for course loaded', [
            'course_id' => $courseId,
            'enrolled_ids' => $enrolledUserIds,
            'students_count' => $students->count(),
        ]);

        return response()->json([
            'students' => $students->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => ($user->userable->first_name ?? 'Prénom') . ' ' . ($user->userable->last_name ?? 'Nom'),
                    'email' => $user->email ?? 'email@example.com',
                ];
            })
        ]);
    }

    /**
     * Créer un groupe de discussion
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'students' => 'required|array|min:1',
            'students.*' => 'exists:users,id',
        ]);

        $instructor = Auth::user();

        // Créer le groupe
        $group = LmsGroupConversation::create([
            'title' => $request->title,
            'course_id' => $request->course_id,
            'instructor_id' => $instructor->id,
            'is_pinned' => false,
        ]);

        // Ajouter l'instructeur comme participant
        $group->participants()->attach($instructor->id);

        // Ajouter les étudiants sélectionnés
        $group->participants()->attach($request->students);

        // Initialiser le statut de lecture pour tous les participants
        foreach (array_merge([$instructor->id], $request->students) as $userId) {
            LmsGroupReadStatus::create([
                'group_id' => $group->id,
                'user_id' => $userId,
                'last_read_message_id' => null,
                'last_read_at' => null,
            ]);
        }

        toastr()->success(translate('Groupe créé avec succès!'));
        return redirect()->route('instructor.groups.show', $group->id);
    }

    /**
     * Afficher un groupe de discussion
     */
    public function show($id)
    {
        $instructor = Auth::user();
        
        $group = LmsGroupConversation::with(['course', 'participants.userable', 'messages.sender.userable'])
            ->findOrFail($id);

        // Vérifier que l'utilisateur est participant
        if (!$group->participants->contains($instructor->id)) {
            abort(403, 'Vous n\'avez pas accès à ce groupe.');
        }

        // Récupérer les messages épinglés séparément
        $pinnedMessages = $group->messages()
            ->with('sender.userable')
            ->where('is_pinned', true)
            ->orderBy('created_at', 'desc')
            ->get();

        // Récupérer les messages non épinglés
        $messages = $group->messages()
            ->with('sender.userable')
            ->where('is_pinned', false)
            ->orderBy('created_at', 'asc')
            ->get();

        // Marquer comme lu
        $readStatus = LmsGroupReadStatus::where('group_id', $group->id)
            ->where('user_id', $instructor->id)
            ->first();

        if ($readStatus && $messages->isNotEmpty()) {
            $readStatus->update([
                'last_read_message_id' => $messages->last()->id,
                'last_read_at' => now(),
            ]);
        }

        return view('lms::instructor.groups.show', compact('group', 'messages', 'pinnedMessages'));
    }

    /**
     * Envoyer un message dans un groupe
     */
    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
            'attachments.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);

        $instructor = Auth::user();
        $group = LmsGroupConversation::findOrFail($id);

        // Vérifier que l'utilisateur est participant
        if (!$group->participants->contains($instructor->id)) {
            abort(403);
        }

        // Gérer les fichiers
        $attachmentsPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $fileName = time() . '_' . uniqid() . '.' . $extension;
                
                $file->move(public_path('uploads/group_messages'), $fileName);
                $path = 'uploads/group_messages/' . $fileName;
                
                $fileSize = filesize(public_path($path));
                
                $attachmentsPaths[] = [
                    'name' => $originalName,
                    'path' => $path,
                    'size' => $fileSize,
                    'type' => mime_content_type(public_path($path)),
                ];
            }
        }

        // Créer le message
        $message = LmsGroupMessage::create([
            'group_id' => $group->id,
            'sender_id' => $instructor->id,
            'content' => $request->content,
            'attachments' => !empty($attachmentsPaths) ? $attachmentsPaths : null,
        ]);

        // Mettre à jour le dernier message
        $group->update(['last_message_id' => $message->id]);

        // Marquer comme lu pour l'expéditeur
        $readStatus = LmsGroupReadStatus::where('group_id', $group->id)
            ->where('user_id', $instructor->id)
            ->first();

        if ($readStatus) {
            $readStatus->update([
                'last_read_message_id' => $message->id,
                'last_read_at' => now(),
            ]);
        }

        // Notifier tous les participants SAUF l'expéditeur
        $participants = $group->participants()
            ->where('user_id', '!=', $instructor->id)
            ->get();

        \Log::info('🔔 Sending group message notifications', [
            'group_id' => $group->id,
            'group_title' => $group->title,
            'sender_id' => $instructor->id,
            'message_id' => $message->id,
            'total_participants' => $group->participants()->count(),
            'participants_to_notify' => $participants->count(),
            'participant_ids' => $participants->pluck('id')->toArray(),
        ]);

        foreach ($participants as $participant) {
            try {
                \Log::info('🔍 Before notify', [
                    'participant_id' => $participant->id,
                    'participant_class' => get_class($participant),
                    'participant_email' => $participant->email,
                ]);
                
                $participant->notify(new GroupMessageReceived($message, $group));
                
                // Vérifier directement dans la table notifications
                $dbNotifications = \DB::table('notifications')
                    ->where('notifiable_id', $participant->id)
                    ->where('notifiable_type', get_class($participant))
                    ->whereNull('read_at')
                    ->get();
                
                \Log::info('✅ Notification sent', [
                    'user_id' => $participant->id,
                    'user_class' => get_class($participant),
                    'db_notifications_count' => $dbNotifications->count(),
                    'unread_via_model' => $participant->unreadNotifications()->count(),
                ]);
            } catch (\Exception $e) {
                \Log::error('❌ Failed to send notification', [
                    'user_id' => $participant->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        \Log::info('🎯 All notifications processed');

        return back()->with('success', 'Message envoyé!');
    }

    /**
     * Épingler/désépingler un groupe
     */
    public function togglePin($id)
    {
        $instructor = Auth::user();
        $group = LmsGroupConversation::findOrFail($id);

        // Vérifier que c'est l'instructeur créateur
        if ($group->instructor_id !== $instructor->id) {
            abort(403);
        }

        $group->update(['is_pinned' => !$group->is_pinned]);

        $message = $group->is_pinned ? 'Groupe épinglé!' : 'Groupe désépinglé!';
        toastr()->success(translate($message));

        return back();
    }

    /**
     * Épingler/désépingler un message
     */
    public function togglePinMessage($groupId, $messageId)
    {
        $instructor = Auth::user();
        $group = LmsGroupConversation::findOrFail($groupId);

        // Vérifier que l'utilisateur est participant
        if (!$group->participants->contains($instructor->id)) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $message = LmsGroupMessage::where('group_id', $groupId)
            ->where('id', $messageId)
            ->firstOrFail();

        $wasPinned = $message->is_pinned;
        $message->update(['is_pinned' => !$message->is_pinned]);

        $statusText = $message->is_pinned ? 'épinglé' : 'désépinglé';
        toastr()->success("Message $statusText avec succès!");

        // Si le message vient d'être épinglé, notifier les autres participants
        if (!$wasPinned && $message->is_pinned) {
            $participants = $group->participants()
                ->where('user_id', '!=', $instructor->id)
                ->get();

            foreach ($participants as $participant) {
                $participant->notify(new MessagePinned($message, $group, $instructor));
            }
        }

        return back();
    }
}

