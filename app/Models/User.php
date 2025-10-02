<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'userid',
        'name',
        'email',
        'password',
        'role',
        'profile_picture',
        'region_id',
        'school_id',
        'division_id',
        'district_id',
        'terms_accepted_at',
        'deactivated_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'terms_accepted_at' => 'datetime',
            'deactivated_at' => 'datetime',
        ];
    }

    /**
     * Get the school that the user belongs to.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the division that the user belongs to.
     */
    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    /**
     * Get the district that the user belongs to.
     */
    public function district()
    {
        return $this->belongsTo(District::class);
    }

    /**
     * Get the region through division.
     */
    public function region()
    {
        return $this->hasOneThrough(Region::class, Division::class, 'id', 'id', 'division_id', 'region_id');
    }

    /**
     * Check if user is CLMD coordinator (admin).
     */
    public function isAdmin()
    {
        return $this->role === 'clmd_coordinator';
    }

    /**
     * Check if user is a reading coordinator.
     */
    public function isReadingCoordinator()
    {
        return in_array($this->role, [
            'school_coordinator',
            'district_coordinator',
            'division_coordinator',
            'clmd_coordinator'
        ]);
    }

    /**
     * Check if user is school reading coordinator.
     */
    public function isSchoolReadingCoordinator()
    {
        return $this->role === 'school_coordinator';
    }

    /**
     * Check if user is district reading coordinator.
     */
    public function isDistrictReadingCoordinator()
    {
        return $this->role === 'district_coordinator';
    }

    /**
     * Check if user is division reading coordinator.
     */
    public function isDivisionReadingCoordinator()
    {
        return $this->role === 'division_coordinator';
    }

    /**
     * Check if user is CLMD reading coordinator.
     */
    public function isClmdReadingCoordinator()
    {
        return $this->role === 'clmd_coordinator';
    }

    /**
     * Check if user is teacher.
     */
    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    /**
     * Check if user is deactivated.
     */
    public function isDeactivated()
    {
        return !is_null($this->deactivated_at);
    }

    /**
     * Check if user is active (not deactivated).
     */
    public function isActive()
    {
        return is_null($this->deactivated_at);
    }

    /**
     * Deactivate the user.
     */
    public function deactivate()
    {
        $this->update(['deactivated_at' => now()]);
    }

    /**
     * Reactivate the user.
     */
    public function reactivate()
    {
        $this->update(['deactivated_at' => null]);
    }

    /**
     * Get accessible schools based on user role and location (Region 1 only).
     */
    public function getAccessibleSchools()
    {
        if ($this->isAdmin()) {
            return School::active()->whereHas('district.division', function($query) {
                $query->where('region_id', 1);
            })->with(['district.division.region'])->get();
        }

        if ($this->isClmdReadingCoordinator()) {
            return School::active()->whereHas('district.division', function($query) {
                $query->where('region_id', 1);
            })->with(['district.division.region'])->get();
        }

        if ($this->isDivisionReadingCoordinator()) {
            return School::active()
                ->whereHas('district.division', function($query) {
                    $query->where('region_id', 1);
                })
                ->whereHas('district', function ($query) {
                    $query->where('division_id', $this->division_id);
                })
                ->with(['district.division.region'])
                ->get();
        }

        if ($this->isDistrictReadingCoordinator()) {
            return School::active()
                ->whereHas('district.division', function($query) {
                    $query->where('region_id', 1);
                })
                ->whereHas('district', function ($query) {
                    $query->where('id', $this->district_id);
                })
                ->with(['district.division.region'])
                ->get();
        }

        if ($this->isSchoolReadingCoordinator()) {
            return School::where('id', $this->school_id)->with(['district.division.region'])->get();
        }

        if ($this->isTeacher()) {
            return School::where('id', $this->school_id)->with(['district.division.region'])->get();
        }

        return collect();
    }

    /**
     * Get accessible divisions based on user role and location (Region 1 only).
     */
    public function getAccessibleDivisions()
    {
        if ($this->isAdmin()) {
            return Division::active()->where('region_id', 1)->with('region')->get();
        }

        if ($this->isClmdReadingCoordinator()) {
            return Division::active()->where('region_id', 1)->with('region')->get();
        }

        if ($this->isDivisionReadingCoordinator()) {
            return Division::where('id', $this->division_id)->with('region')->get();
        }

        return collect();
    }

    /**
     * Get accessible districts based on user role and location (Region 1 only).
     */
    public function getAccessibleDistricts()
    {
        if ($this->isAdmin()) {
            return District::active()->whereHas('division', function($query) {
                $query->where('region_id', 1);
            })->with(['division.region'])->get();
        }

        if ($this->isClmdReadingCoordinator()) {
            return District::active()->whereHas('division', function($query) {
                $query->where('region_id', 1);
            })->with(['division.region'])->get();
        }

        if ($this->isDivisionReadingCoordinator()) {
            return District::active()
                ->where('division_id', $this->division_id)
                ->with(['division.region'])
                ->get();
        }

        if ($this->isDistrictReadingCoordinator()) {
            return District::where('id', $this->district_id)->with(['division.region'])->get();
        }

        return collect();
    }

    /**
     * Check if user can access a specific school.
     */
    public function canAccessSchool($schoolId)
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isClmdReadingCoordinator()) {
            return true;
        }

        if ($this->isDivisionReadingCoordinator()) {
            return School::where('id', $schoolId)
                ->whereHas('district', function ($query) {
                    $query->where('division_id', $this->division_id);
                })
                ->exists();
        }

        if ($this->isDistrictReadingCoordinator()) {
            return School::where('id', $schoolId)
                ->whereHas('district', function ($query) {
                    $query->where('id', $this->district_id);
                })
                ->exists();
        }

        if ($this->isSchoolReadingCoordinator() || $this->isTeacher()) {
            return $this->school_id == $schoolId;
        }

        return false;
    }

    /**
     * Get the full location hierarchy for the user.
     */
    public function getLocationHierarchy()
    {
        $hierarchy = [];

        if ($this->school) {
            $hierarchy['school'] = $this->school;
            $hierarchy['district'] = $this->school->district;
            $hierarchy['division'] = $this->school->district->division;
            $hierarchy['region'] = $this->school->district->division->region;
        } elseif ($this->division) {
            $hierarchy['division'] = $this->division;
            $hierarchy['region'] = $this->division->region;
        }

        return $hierarchy;
    }
}
