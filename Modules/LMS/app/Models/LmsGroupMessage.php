<?php

namespace Modules\LMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class LmsGroupMessage extends Model
{
    use HasFactory;

    protected $table = 'lms_group_messages';

    protected $fillable = [
        'group_id',
        'sender_id',
        'content',
        'attachments',
        'is_pinned',
    ];

    protected $casts = [
        'attachments' => 'array',
        'is_pinned' => 'boolean',
    ];

    /**
     * Le groupe auquel appartient le message
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(LmsGroupConversation::class, 'group_id');
    }

    /**
     * L'expéditeur du message
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}

