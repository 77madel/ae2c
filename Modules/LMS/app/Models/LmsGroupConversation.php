<?php

namespace Modules\LMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LMS\Models\Courses\Course;
use App\Models\User;

class LmsGroupConversation extends Model
{
    use HasFactory;

    protected $table = 'lms_group_conversations';

    protected $fillable = [
        'title',
        'course_id',
        'instructor_id',
        'is_pinned',
        'last_message_id',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    /**
     * Le cours associé au groupe
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * L'instructeur créateur du groupe
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Les participants du groupe (étudiants + instructeur)
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lms_group_participants', 'group_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Les messages du groupe
     */
    public function messages(): HasMany
    {
        return $this->hasMany(LmsGroupMessage::class, 'group_id');
    }

    /**
     * Le dernier message du groupe
     */
    public function lastMessage(): BelongsTo
    {
        return $this->belongsTo(LmsGroupMessage::class, 'last_message_id');
    }

    /**
     * Statut de lecture pour un utilisateur
     */
    public function readStatus(): HasMany
    {
        return $this->hasMany(LmsGroupReadStatus::class, 'group_id');
    }

    /**
     * Nombre de messages non lus pour un utilisateur
     */
    public function unreadCountForUser($userId)
    {
        $readStatus = $this->readStatus()->where('user_id', $userId)->first();
        
        if (!$readStatus || !$readStatus->last_read_message_id) {
            return $this->messages()->count();
        }

        return $this->messages()
            ->where('id', '>', $readStatus->last_read_message_id)
            ->count();
    }
}

