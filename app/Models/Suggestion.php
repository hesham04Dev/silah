<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Suggestion extends Model
{
    use LogsActivity;

    protected $fillable = [
        'title',
        'content',
        'user_id',
        'status',
        'position',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    // Helper to check if the current user already liked it
    public function isLikedBy($user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'content', 'status', 'user_id']) // Only log these fields
            ->logOnlyDirty() // Only save to DB if something actually changed
            ->dontSubmitEmptyLogs()
            ->useLogName('suggestion');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
