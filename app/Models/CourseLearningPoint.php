<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseLearningPoint extends Model
{
    protected $fillable = ['course_id', 'point', 'order'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
