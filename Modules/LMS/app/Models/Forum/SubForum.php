<?php

namespace Modules\LMS\Models\Forum;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\LMS\Models\Forum\Forum;
use Modules\LMS\Models\Forum\ForumPost;
use App\Models\User;

class SubForum extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = ['id'];

    public function forumPosts(): HasMany
    {
        return $this->hasMany(ForumPost::class, 'sub_forum_id');
    }

    public function forum(): BelongsTo
    {
        return $this->belongsTo(Forum::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Tags associés au sous-forum
     */
    public function tags()
    {
        return $this->belongsToMany(
            \Modules\LMS\Models\Forum\ForumTag::class,
            'forum_post_tags',
            'forum_post_id',
            'forum_tag_id'
        )->withTimestamps();
    }

    /**
     * Pièces jointes (documents, images, liens)
     */
    public function attachments()
    {
        return $this->morphMany(\Modules\LMS\Models\Forum\ForumAttachment::class, 'attachable');
    }
}
