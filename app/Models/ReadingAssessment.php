<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingAssessment extends Model
{
    protected $fillable = [
        'library_id',
        'student_id',
        'class_room_id',
        'teacher_id',
        'student_name',
        'grade_level',
        'assessment_type',
        'test_type',
        'reading_level',
        'score',
        'max_score',
        'percentage',
        'level',
        'assessment_level',
        'evaluation_notes',
        'assessment_date',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'assessment_date' => 'date',
        'percentage' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($assessment) {
            if (empty($assessment->completed_at)) {
                $assessment->completed_at = now();
            }
        });
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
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

    /**
     * Check if a student has already taken a specific test type for a library
     */
    public static function hasStudentTakenTest($studentId, $libraryId, $testType)
    {
        return self::where('student_id', $studentId)
                   ->where('library_id', $libraryId)
                   ->where('test_type', $testType)
                   ->exists();
    }

    /**
     * Get all assessments for a student and library
     */
    public static function getStudentAssessmentsForLibrary($studentId, $libraryId)
    {
        return self::where('student_id', $studentId)
                   ->where('library_id', $libraryId)
                   ->orderBy('created_at', 'desc')
                   ->get();
    }
}
