<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingAssessment extends Model
{
    protected $fillable = [
        'user_id',
        'student_id',
        'class_room_id',
        'library_id',
        'student_name',
        'grade_level',
        'assessment_type',
        'test_type',
        'score',
        'max_score',
        'percentage',
        'level',
        'notes',
        'assessment_date',
    ];

    protected $casts = [
        'assessment_date' => 'date',
        'percentage' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function library(): BelongsTo
    {
        return $this->belongsTo(Library::class);
    }
}
