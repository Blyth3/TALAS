<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingAssessmentQuestion extends Model
{
    protected $fillable = [
        'library_id',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
        'explanation',
        'question_order',
    ];

    protected $casts = [
        'question_order' => 'integer',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'id';
    }

    public function library(): BelongsTo
    {
        return $this->belongsTo(Library::class);
    }
}
