<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Rule extends Model
{
    use LogsActivity;

    protected $fillable = ['title', 'content', 'is_enabled','user_id'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'content', 'is_enabled', 'user_id']) // Only log these fields
            ->logOnlyDirty() // Only save to DB if something actually changed
            ->dontSubmitEmptyLogs();
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

     public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function isLikedBy($user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}
