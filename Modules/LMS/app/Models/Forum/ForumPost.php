<?php

namespace Modules\LMS\Models\Forum;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForumPost extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ForumPost::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ForumPost::class, 'parent_id');
    }

    /**
     * Relation vers le sub-forum (topic)
     */
    public function subForum(): BelongsTo
    {
        return $this->belongsTo(SubForum::class, 'sub_forum_id');
    }

    /**
     * Relation vers le forum
     */
    public function forum(): BelongsTo
    {
        return $this->belongsTo(Forum::class, 'forum_id');
    }

    /**
     * Tags associés au post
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
     * Pièces jointes
     */
    public function attachments()
    {
        return $this->morphMany(\Modules\LMS\Models\Forum\ForumAttachment::class, 'attachable');
    }

    /**
     * Vérifier si liké par l'utilisateur actuel
     */
    public function getIsLikedByUserAttribute()
    {
        $likedPosts = session()->get('liked_forum_posts', []);
        return in_array($this->id, $likedPosts);
    }
}
