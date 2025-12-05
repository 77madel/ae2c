<?php

namespace Modules\LMS\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\LMS\Models\LmsGroupMessage;
use Modules\LMS\Models\LmsGroupConversation;

class GroupMessageReceived extends Notification
{
    use Queueable;

    protected $message;
    protected $group;

    /**
     * Create a new notification instance.
     */
    public function __construct(LmsGroupMessage $message, LmsGroupConversation $group)
    {
        $this->message = $message;
        $this->group = $group;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $senderName = $this->message->sender->userable->first_name ?? 'Quelqu\'un';
        $senderLastName = $this->message->sender->userable->last_name ?? '';
        $fullName = trim($senderName . ' ' . $senderLastName);
        
        $groupUrl = $this->getGroupUrl($notifiable);

        \Log::info('📬 Creating notification data', [
            'notifiable_id' => $notifiable->id,
            'notifiable_type' => $notifiable->userable_type,
            'group_url' => $groupUrl,
            'sender_name' => $fullName,
        ]);

        return [
            'type' => 'group_message',
            'title' => '💬 Nouveau message dans le groupe',
            'message' => $fullName . ' dans "' . $this->group->title . '" : "' . $this->message->content . '"',
            'group_id' => $this->group->id,
            'group_title' => $this->group->title,
            'message_id' => $this->message->id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $fullName,
            'content' => $this->message->content,
            'group_url' => $groupUrl,
            'icon' => '👥',
        ];
    }

    /**
     * Obtenir l'URL du groupe selon le type d'utilisateur
     */
    protected function getGroupUrl($notifiable)
    {
        // Vérifier si c'est un instructeur ou un étudiant
        if ($notifiable->userable_type === 'Modules\\LMS\\Models\\Auth\\Instructor') {
            return route('instructor.groups.show', $this->group->id);
        } else {
            return route('student.groups.show', $this->group->id);
        }
    }
}
