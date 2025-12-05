<?php

namespace Modules\LMS\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\LMS\Models\LmsGroupConversation;
use Modules\LMS\Models\LmsGroupMessage;
use Modules\LMS\Models\LmsGroupReadStatus;
use Modules\LMS\Notifications\GroupMessageReceived;
use Modules\LMS\Notifications\MessagePinned;

class GroupConversationController extends Controller
{
    /**
     * Afficher un groupe de discussion
     */
    public function show($id)
    {
        $student = Auth::user();
        
        $group = LmsGroupConversation::with(['course', 'participants.userable', 'messages.sender.userable'])
            ->findOrFail($id);

        // Vérifier que l'utilisateur est participant
        if (!$group->participants->contains($student->id)) {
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
            ->where('user_id', $student->id)
            ->first();

        if ($readStatus && $messages->isNotEmpty()) {
            $readStatus->update([
                'last_read_message_id' => $messages->last()->id,
                'last_read_at' => now(),
            ]);
        }

        return view('lms::student.groups.show', compact('group', 'messages', 'pinnedMessages'));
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

        $student = Auth::user();
        $group = LmsGroupConversation::findOrFail($id);

        // Vérifier que l'utilisateur est participant
        if (!$group->participants->contains($student->id)) {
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
            'sender_id' => $student->id,
            'content' => $request->content,
            'attachments' => !empty($attachmentsPaths) ? $attachmentsPaths : null,
        ]);

        // Mettre à jour le dernier message
        $group->update(['last_message_id' => $message->id]);

        // Marquer comme lu pour l'expéditeur
        $readStatus = LmsGroupReadStatus::where('group_id', $group->id)
            ->where('user_id', $student->id)
            ->first();

        if ($readStatus) {
            $readStatus->update([
                'last_read_message_id' => $message->id,
                'last_read_at' => now(),
            ]);
        }

        // Notifier tous les participants SAUF l'expéditeur
        $participants = $group->participants()
            ->where('user_id', '!=', $student->id)
            ->get();

        foreach ($participants as $participant) {
            $participant->notify(new GroupMessageReceived($message, $group));
        }

        return back()->with('success', 'Message envoyé!');
    }

    /**
     * Épingler/désépingler un message (pour les étudiants aussi)
     */
    public function togglePinMessage($groupId, $messageId)
    {
        $student = Auth::user();
        $group = LmsGroupConversation::findOrFail($groupId);

        // Vérifier que l'utilisateur est participant du groupe
        if (!$group->participants->contains($student->id)) {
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
                ->where('user_id', '!=', $student->id)
                ->get();

            foreach ($participants as $participant) {
                $participant->notify(new MessagePinned($message, $group, $student));
            }
        }

        return back();
    }
}
