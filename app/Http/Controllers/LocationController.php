<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Region;
use App\Models\Division;
use App\Models\District;
use App\Models\School;

class LocationController extends Controller
{
    /**
     * Get all regions
     */
    public function getRegions()
    {
        $regions = Region::orderBy('name')
            ->get(['id', 'name']);
        
        return response()->json($regions);
    }

    /**
     * Get divisions for a specific region
     */
    public function getDivisions($regionId)
    {
        $divisions = Division::where('region_id', $regionId)
            ->orderBy('name')
            ->get(['id', 'name']);
        
        return response()->json($divisions);
    }

    /**
     * Get districts for a specific division
     */
    public function getDistricts($divisionId)
    {
        $districts = District::where('division_id', $divisionId)
            ->orderBy('name')
            ->get(['id', 'name']);
        
        return response()->json($districts);
    }

    /**
     * Get schools for a specific district
     */
    public function getSchools($districtId)
    {
        $schools = School::where('district_id', $districtId)
            ->orderBy('name')
            ->get(['id', 'name']);
        
        return response()->json($schools);
    }
}
