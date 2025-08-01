<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CommentLike extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'comment_id',
        'user_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Relations
     */
    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Events
     */
    protected static function booted()
    {
        static::created(function ($like) {
            $like->comment->incrementLikes();
        });

        static::deleted(function ($like) {
            $like->comment->decrementLikes();
        });
    }
}