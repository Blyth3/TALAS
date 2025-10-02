<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the divisions for the region.
     */
    public function divisions(): HasMany
    {
        return $this->hasMany(Division::class);
    }

    /**
     * Get all districts through divisions.
     */
    public function districts()
    {
        return $this->hasManyThrough(District::class, Division::class);
    }

    /**
     * Get all schools through divisions and districts.
     */
    public function schools()
    {
        return $this->hasManyThrough(School::class, District::class, 'division_id', 'district_id', 'id', 'id')
            ->join('divisions', 'districts.division_id', '=', 'divisions.id')
            ->where('divisions.region_id', $this->id);
    }

    /**
     * Scope a query to only include active regions.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
