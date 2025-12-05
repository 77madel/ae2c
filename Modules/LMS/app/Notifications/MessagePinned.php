<?php

namespace Modules\LMS\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Modules\LMS\Models\LmsGroupMessage;
use Modules\LMS\Models\LmsGroupConversation;

class MessagePinned extends Notification
{
    use Queueable;

    protected $message;
    protected $group;
    protected $pinnedBy;

    /**
     * Create a new notification instance.
     */
    public function __construct(LmsGroupMessage $message, LmsGroupConversation $group, $pinnedBy)
    {
        $this->message = $message;
        $this->group = $group;
        $this->pinnedBy = $pinnedBy;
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
        $pinnerName = $this->pinnedBy->userable->first_name ?? $this->pinnedBy->name ?? 'Quelqu\'un';
        $pinnerLastName = $this->pinnedBy->userable->last_name ?? '';
        $fullName = trim($pinnerName . ' ' . $pinnerLastName);

        return [
            'type' => 'message_pinned',
            'title' => '📌 Message épinglé dans ' . $this->group->title,
            'message' => $fullName . ' a épinglé un message : "' . substr($this->message->content, 0, 100) . (strlen($this->message->content) > 100 ? '...' : '') . '"',
            'group_id' => $this->group->id,
            'group_title' => $this->group->title,
            'message_id' => $this->message->id,
            'pinned_by' => $this->pinnedBy->id,
            'pinner_name' => $fullName,
            'content' => $this->message->content,
            'action_url' => $notifiable->hasRole('Student') 
                ? route('student.groups.show', $this->group->id)
                : route('instructor.groups.show', $this->group->id),
            'icon' => '📌'
        ];
    }
}

