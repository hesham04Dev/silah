<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Perk extends Model
{
    use LogsActivity;
    protected $fillable = ["is_enabled","category","title","content","user_id"];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(["is_enabled","category","title","content"]) // Only log these fields
            ->logOnlyDirty() // Only save to DB if something actually changed
            ->dontSubmitEmptyLogs();
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function isLikedBy($user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
