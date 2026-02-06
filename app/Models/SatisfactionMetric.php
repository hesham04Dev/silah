<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatisfactionMetric extends Model
{
    // only create no edits
    protected $fillable = ["user_id","enps_score","mood_score","feedback"];
}
