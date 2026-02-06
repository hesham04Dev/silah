<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Comment;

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
}
