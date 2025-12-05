<?php

namespace Modules\LMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class LmsGroupReadStatus extends Model
{
    use HasFactory;

    protected $table = 'lms_group_read_status';

    protected $fillable = [
        'group_id',
        'user_id',
        'last_read_message_id',
        'last_read_at',
    ];

    protected $casts = [
        'last_read_at' => 'datetime',
    ];

    /**
     * Le groupe
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(LmsGroupConversation::class, 'group_id');
    }

    /**
     * L'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Le dernier message lu
     */
    public function lastReadMessage(): BelongsTo
    {
        return $this->belongsTo(LmsGroupMessage::class, 'last_read_message_id');
    }
}

