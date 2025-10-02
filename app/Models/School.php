<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $fillable = [
        'district_id',
        'name',
        'code',
        'school_type',
        'address',
        'phone',
        'email',
        'principal_name',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the district that owns the school.
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    /**
     * Get the division through district.
     */
    public function division()
    {
        return $this->hasOneThrough(Division::class, District::class, 'id', 'id', 'district_id', 'division_id');
    }

    /**
     * Get the region through district and division.
     */
    public function region()
    {
        return $this->hasOneThrough(Region::class, District::class, 'id', 'id', 'district_id', 'division_id')
            ->join('divisions', 'districts.division_id', '=', 'divisions.id')
            ->where('divisions.region_id', 'regions.id');
    }

    /**
     * Get the users for the school.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the students for the school.
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the class rooms for the school.
     */
    public function classRooms(): HasMany
    {
        return $this->hasMany(ClassRoom::class);
    }

    /**
     * Scope a query to only include active schools.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to filter by school type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('school_type', $type);
    }
}
