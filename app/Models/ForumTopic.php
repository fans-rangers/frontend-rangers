<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForumTopic extends Model
{
    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'body',
        'fief_origin',
        'book_ref',
        'is_pinned',
        'is_locked',
        'has_spoiler',
        'is_canon_research',
        'is_fanwork',
        'attachments',
        'views_count',
        'likes_count',
        'last_replied_at',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_locked' => 'boolean',
            'has_spoiler' => 'boolean',
            'is_canon_research' => 'boolean',
            'is_fanwork' => 'boolean',
            'attachments' => 'array',
            'last_replied_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ForumCategory::class, 'category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ForumReply::class, 'topic_id');
    }

    public function likedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'forum_topic_likes', 'topic_id', 'user_id')
            ->withTimestamps();
    }
}
