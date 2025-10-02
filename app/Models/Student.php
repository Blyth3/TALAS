<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'class_room_id',
        'grade_level',
        'is_active',
        'school_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_room_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(ReadingAssessment::class, 'student_id');
    }

    /**
     * Get the school that the student belongs to.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function strand(): BelongsTo
    {
        return $this->belongsTo(Strand::class);
    }

    /**
     * Get the district through school.
     */
    public function district()
    {
        return $this->hasOneThrough(District::class, School::class, 'id', 'id', 'school_id', 'district_id');
    }

    /**
     * Get the division through school and district.
     */
    public function division()
    {
        return $this->hasOneThrough(Division::class, School::class, 'id', 'id', 'school_id', 'district_id')
            ->join('districts', 'schools.district_id', '=', 'districts.id')
            ->where('districts.division_id', 'divisions.id');
    }

    /**
     * Get the region through school, district, and division.
     */
    public function region()
    {
        return $this->hasOneThrough(Region::class, School::class, 'id', 'id', 'school_id', 'district_id')
            ->join('districts', 'schools.district_id', '=', 'districts.id')
            ->join('divisions', 'districts.division_id', '=', 'divisions.id')
            ->where('divisions.region_id', 'regions.id');
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Check if student has taken a specific test type for a library
     */
    public function hasTakenTest($libraryId, $testType)
    {
        return $this->assessments()
                   ->where('library_id', $libraryId)
                   ->where('test_type', $testType)
                   ->exists();
    }

    /**
     * Get assessment history for a specific library
     */
    public function getAssessmentHistory($libraryId)
    {
        return $this->assessments()
                   ->where('library_id', $libraryId)
                   ->orderBy('created_at', 'desc')
                   ->get();
    }
}