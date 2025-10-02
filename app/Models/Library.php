<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Library extends Model
{
    protected $fillable = [
        'title',
        'description',
        'file_path',
        'file_name',
        'file_size',
        'file_type',
        'category',
        'test_type',
        'grade_level',
        'uploaded_by',
        'is_active',
        'reading_passage',
    ];

    protected $attributes = [
        'category' => 'comprehension',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'file_size' => 'integer',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function questions()
    {
        return $this->hasMany(ReadingAssessmentQuestion::class);
    }
}
